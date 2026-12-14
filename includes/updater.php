<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/*
 * Updates aus GitHub (private Repos) für selbst gehostete WordPress-Seiten.
 * Neue Version veröffentlichen = Version im Plugin-Kopf erhöhen und auf GitHub einen Tag (z. B. v1.0.1) oder ein Release erstellen.
 * WordPress zeigt das Update dann unter Dashboard → Aktualisierungen an.
 */

function mmc_gh_sources() {
	$owner = trim( mm_opt( 'gh_owner', 'Rubenswiss' ) );
	return array(
		'plugin' => array( 'repo' => trim( mm_opt( 'gh_repo_core', 'maarsenmedia-core' ) ), 'owner' => $owner, 'slug' => 'maarsenmedia-core', 'file' => 'maarsenmedia-core/maarsenmedia-core.php', 'version' => MMC_VER ),
		'theme'  => array( 'repo' => trim( mm_opt( 'gh_repo_theme', 'maarsenmedia-theme' ) ), 'owner' => $owner, 'slug' => 'maarsenmedia', 'version' => wp_get_theme( 'maarsenmedia' )->exists() ? wp_get_theme( 'maarsenmedia' )->get( 'Version' ) : '0' ),
	);
}

/** Neuestes Release (6 Stunden zwischengespeichert) */
function mmc_gh_latest( $src, $force = false ) {
	if ( ! $src['owner'] || ! $src['repo'] ) return null;
	$key = 'mmc_gh_' . md5( $src['owner'] . '/' . $src['repo'] );
	$c = $force ? false : get_transient( $key );
	if ( false !== $c ) return $c ?: null;
	$res = wp_remote_get( 'https://api.github.com/repos/' . rawurlencode( $src['owner'] ) . '/' . rawurlencode( $src['repo'] ) . '/releases/latest', array( 'timeout' => 10, 'headers' => array( 'Accept' => 'application/vnd.github+json' ) ) );
	$out = '';
	if ( ! is_wp_error( $res ) && 200 === wp_remote_retrieve_response_code( $res ) ) {
		$j = json_decode( wp_remote_retrieve_body( $res ), true );
		if ( ! empty( $j['tag_name'] ) ) {
			$out = array( 'version' => ltrim( $j['tag_name'], 'vV' ), 'package' => $j['zipball_url'], 'url' => $j['html_url'], 'notes' => (string) ( $j['body'] ?? '' ) );
		}
	}
	// Ohne Release reicht auch ein Tag (z. B. v1.0.1)
	if ( ! $out ) {
		$res = wp_remote_get( 'https://api.github.com/repos/' . rawurlencode( $src['owner'] ) . '/' . rawurlencode( $src['repo'] ) . '/tags?per_page=100', array( 'timeout' => 10, 'headers' => array( 'Accept' => 'application/vnd.github+json' ) ) );
		if ( ! is_wp_error( $res ) && 200 === wp_remote_retrieve_response_code( $res ) ) {
			foreach ( (array) json_decode( wp_remote_retrieve_body( $res ), true ) as $tag ) {
				$v = ltrim( (string) ( $tag['name'] ?? '' ), 'vV' );
				if ( preg_match( '/^\d+(\.\d+)*$/', $v ) && ( ! $out || version_compare( $v, $out['version'], '>' ) ) ) {
					$out = array( 'version' => $v, 'package' => $tag['zipball_url'], 'url' => 'https://github.com/' . $src['owner'] . '/' . $src['repo'], 'notes' => '' );
				}
			}
		}
	}
	set_transient( $key, $out, 6 * HOUR_IN_SECONDS );
	return $out ?: null;
}

add_filter( 'pre_set_site_transient_update_plugins', function ( $t ) {
	if ( ! is_object( $t ) ) return $t;
	$s = mmc_gh_sources()['plugin'];
	$r = mmc_gh_latest( $s );
	if ( $r && version_compare( $r['version'], $s['version'], '>' ) ) {
		$t->response[ $s['file'] ] = (object) array( 'slug' => $s['slug'], 'plugin' => $s['file'], 'new_version' => $r['version'], 'package' => $r['package'], 'url' => $r['url'] );
	}
	return $t;
} );

add_filter( 'pre_set_site_transient_update_themes', function ( $t ) {
	if ( ! is_object( $t ) ) return $t;
	$s = mmc_gh_sources()['theme'];
	$r = mmc_gh_latest( $s );
	if ( $r && version_compare( $r['version'], $s['version'], '>' ) ) {
		$t->response[ $s['slug'] ] = array( 'theme' => $s['slug'], 'new_version' => $r['version'], 'package' => $r['package'], 'url' => $r['url'] );
	}
	return $t;
} );

/** Details-Fenster für das Plugin-Update */
add_filter( 'plugins_api', function ( $res, $action, $args ) {
	$s = mmc_gh_sources()['plugin'];
	if ( 'plugin_information' !== $action || ( $args->slug ?? '' ) !== $s['slug'] ) return $res;
	$r = mmc_gh_latest( $s );
	if ( ! $r ) return $res;
	return (object) array( 'name' => 'Maarsen Media Core', 'slug' => $s['slug'], 'version' => $r['version'], 'sections' => array( 'changelog' => wpautop( esc_html( $r['notes'] ?: 'Neue Version.' ) ) ) );
}, 10, 3 );

/** Token für private Repos mitschicken (nur an GitHub) */
add_filter( 'http_request_args', function ( $args, $url ) {
	$token = trim( mm_opt( 'gh_token' ) );
	if ( ! $token ) return $args;
	$host = wp_parse_url( $url, PHP_URL_HOST );
	if ( ! in_array( $host, array( 'api.github.com', 'codeload.github.com' ), true ) ) return $args;
	$owner = strtolower( trim( mm_opt( 'gh_owner', 'Rubenswiss' ) ) );
	if ( false === strpos( strtolower( $url ), '/' . $owner . '/' ) ) return $args;
	$args['headers'] = array_merge( (array) ( $args['headers'] ?? array() ), array( 'Authorization' => 'Bearer ' . $token ) );
	return $args;
}, 10, 2 );

/** GitHub-Archive heissen «owner-repo-abc123»: in den richtigen Ordnernamen umbenennen */
add_filter( 'upgrader_source_selection', function ( $source, $remote_source, $upgrader, $extra ) {
	global $wp_filesystem;
	$s = mmc_gh_sources();
	$target = '';
	if ( ( $extra['plugin'] ?? '' ) === $s['plugin']['file'] ) $target = $s['plugin']['slug'];
	if ( ( $extra['theme'] ?? '' ) === $s['theme']['slug'] ) $target = $s['theme']['slug'];
	if ( ! $target || basename( $source ) === $target ) return $source;
	$new = trailingslashit( $remote_source ) . $target . '/';
	if ( $wp_filesystem->move( $source, $new, true ) ) return $new;
	return new WP_Error( 'mmc_rename', 'Could not rename the update folder.' );
}, 10, 4 );

/** Nach dem Speichern der Einstellungen sofort neu prüfen */
add_action( 'update_option_mmc_settings', function () {
	foreach ( mmc_gh_sources() as $s ) delete_transient( 'mmc_gh_' . md5( $s['owner'] . '/' . $s['repo'] ) );
	delete_site_transient( 'update_plugins' );
	delete_site_transient( 'update_themes' );
} );
