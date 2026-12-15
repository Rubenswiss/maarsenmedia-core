<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/*
 * /llms.txt: kurze Beschreibung der Firma für KI-Tools (Format nach llmstxt.org),
 * automatisch aus den Einstellungen und den veröffentlichten Seiten.
 */
function mmc_llms_text() {
	$lines   = array();
	$company = mm_opt( 'company', 'Maarsen Media' );
	$lines[] = '# ' . $company;
	$lines[] = '';
	$lines[] = '> ' . trim( mm_opt( 'core_de' ) );
	if ( mm_opt( 'core_en' ) ) $lines[] = '> ' . trim( mm_opt( 'core_en' ) );
	$lines[] = '';
	$addr = trim( implode( ', ', array_filter( array( mm_opt( 'street' ), trim( mm_opt( 'zip' ) . ' ' . mm_opt( 'city' ) ), 'Schweiz / Switzerland' ) ) ) );
	if ( mm_opt( 'owner' ) ) $lines[] = '- Inhaber / Owner: ' . mm_opt( 'owner' );
	if ( $addr ) $lines[] = '- Adresse / Address: ' . $addr;
	if ( mm_opt( 'email' ) ) $lines[] = '- E-Mail: ' . mm_opt( 'email' );
	if ( mm_opt( 'phone' ) ) $lines[] = '- Telefon / Phone: ' . mm_opt( 'phone' );
	$lines[] = '- Website: ' . home_url( '/' );
	foreach ( preg_split( '/\s+/', trim( (string) mm_opt( 'same_as' ) ) ) as $p ) { if ( $p ) $lines[] = '- Profil / Profile: ' . esc_url_raw( $p ); }

	$skip  = array_filter( array( (int) mm_opt( 'tpl_web' ), (int) mm_opt( 'tpl_social' ), (int) mm_opt( 'tpl_web_en' ), (int) mm_opt( 'tpl_social_en' ) ) );
	$pages = get_posts( array( 'post_type' => 'page', 'post_status' => 'publish', 'numberposts' => 200, 'orderby' => 'menu_order title', 'order' => 'ASC', 'exclude' => $skip ) );
	$main = array(); $more = array();
	foreach ( $pages as $p ) {
		if ( get_post_meta( $p->ID, '_mm_noindex', true ) ) continue;
		$pl = get_post_meta( $p->ID, 'tf_i18n_lang', true );
		if ( $pl && function_exists( 'tf_i18n_get_default_language' ) && $pl !== tf_i18n_get_default_language() ) continue;
		$link = get_permalink( $p );
		if ( false !== strpos( $link, '/en/' ) ) continue;
		$desc = trim( (string) get_post_meta( $p->ID, '_mm_desc', true ) );
		$row  = '- [' . html_entity_decode( get_the_title( $p ), ENT_QUOTES, 'UTF-8' ) . '](' . $link . ')' . ( $desc ? ': ' . $desc : '' );
		if ( (int) get_option( 'page_on_front' ) === $p->ID ) { array_unshift( $main, $row ); continue; }
		if ( preg_match( '/^(agb|impressum|datenschutz|kontakt)/', $p->post_name ) || $p->post_parent ) $more[] = $row; else $main[] = $row;
	}
	if ( $main ) { $lines[] = ''; $lines[] = '## Leistungen und Seiten'; $lines[] = ''; $lines = array_merge( $lines, $main ); }

	if ( function_exists( 'mm_cities' ) ) {
		$c = array();
		foreach ( mm_cities() as $city ) $c[] = '- ' . $city['name'] . ': [Webdesign](' . mm_city_url( $city, 'web' ) . '), [Social Media](' . mm_city_url( $city, 'social' ) . ')';
		if ( $c ) { $lines[] = ''; $lines[] = '## Regionen'; $lines[] = ''; $lines = array_merge( $lines, $c ); }
	}
	$posts = get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 20 ) );
	if ( $posts ) {
		$lines[] = ''; $lines[] = '## Blog'; $lines[] = '';
		foreach ( $posts as $p ) $lines[] = '- [' . html_entity_decode( get_the_title( $p ), ENT_QUOTES, 'UTF-8' ) . '](' . get_permalink( $p ) . ')';
	}
	if ( $more ) { $lines[] = ''; $lines[] = '## Optional'; $lines[] = ''; $lines = array_merge( $lines, $more ); }
	return implode( "\n", $lines ) . "\n";
}

add_action( 'parse_request', function () {
	$path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
	$home = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
	if ( ( $home ? $home . '/' : '' ) . 'llms.txt' !== $path ) return;
	nocache_headers();
	header( 'Content-Type: text/plain; charset=utf-8' );
	header( 'X-Robots-Tag: noindex' );
	echo mmc_llms_text(); // phpcs:ignore
	exit;
}, 0 );
