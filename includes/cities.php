<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/*
 * Städte: Pro Stadt ein Datensatz. Daraus entstehen automatisch zwei Seiten:
 *   /webdesign-<slug>/              (Website erstellen lassen)
 *   /social-media-agentur-<slug>/   (Content & Social Media)
 * plus die englischen Gegenstücke unter /en/<pfad>/.
 * Nur veröffentlichte Städte haben Seiten.
 */

function mmc_register_city_cpt() {
	register_post_type( 'mm_city', array(
		'label'        => 'Cities',
		'labels'       => array( 'name' => 'Cities', 'singular_name' => 'City', 'add_new_item' => 'Add city', 'edit_item' => 'Edit city' ),
		'public'       => false,
		'show_ui'      => true,
		'show_in_menu' => 'mmc-settings',
		'supports'     => array( 'title', 'page-attributes' ),
		'menu_icon'    => 'dashicons-location',
	) );
}
add_action( 'init', 'mmc_register_city_cpt' );

function mmc_city_schema() {
	$block = function ( $p, $label ) {
		return array(
			$p . '_h'     => array( 'heading', $label ),
			$p . '_title' => array( 'text', 'SEO title (max. 60 characters, empty = automatic)' ),
			$p . '_desc'  => array( 'textarea', 'Meta description (max. 155 characters)' ),
			$p . '_intro' => array( 'textarea', 'Intro under the title (2–3 sentences, local!)' ),
			$p . '_text'  => array( 'rich', 'Local text: clients, projects, what is special about this city' ),
			$p . '_faq'   => array( 'items', 'Local questions', array( 'q' => array( 'text', 'Question' ), 'a' => array( 'textarea', 'Answer' ) ) ),
		);
	};
	return array_merge(
		array(
			'g_h'       => array( 'heading', 'General' ),
			'name'      => array( 'text', 'City name (German), e.g. Biel/Bienne' ),
			'name_en'   => array( 'text', 'City name (English), e.g. Biel/Bienne' ),
			'color'     => array( 'text', 'Brush colour (e.g. #e2001a)' ),
			'landmark'  => array( 'media', 'Landmark, cut out (PNG without background) – flies into the hero' ),
			'photo'     => array( 'media', 'Photo for the regions overview' ),
			'en_web'    => array( 'text', 'English URL web design (without /en/), e.g. web-design-biel-bienne' ),
			'en_social' => array( 'text', 'English URL social media, e.g. social-media-agency-biel' ),
		),
		$block( 'web', 'Webdesign page (German)' ),
		$block( 'social', 'Social media page (German)' ),
		$block( 'web_en', 'Web design page (English)' ),
		$block( 'social_en', 'Social media page (English)' )
	);
}

add_action( 'add_meta_boxes_mm_city', function () {
	add_meta_box( 'mmc-city', 'City data', function ( $post ) {
		wp_nonce_field( 'mmc_city', 'mmc_city_nonce' );
		$data = get_post_meta( $post->ID, '_mm_city', true );
		echo '<p class="description">The address part comes from the slug (e.g. <code>biel</code> → /webdesign-biel/ and /social-media-agentur-biel/). Write real local content for every city – near-identical city pages are rated as low quality by Google.</p>';
		echo '<div id="mmc-object"></div><textarea name="mmc_city_json" id="mmc-city-json" hidden>' . esc_textarea( wp_json_encode( is_array( $data ) ? $data : new stdClass() ) ) . '</textarea>';
		echo '<script>window.MMC_OBJ=' . wp_json_encode( mmc_city_schema() ) . ';</script>';
		if ( 'publish' === $post->post_status ) {
			$c = mm_city_from_post( $post );
			echo '<p><b>Pages:</b> ';
			foreach ( array( array( 'web', 'de' ), array( 'social', 'de' ), array( 'web', 'en' ), array( 'social', 'en' ) ) as $v ) {
				$u = mm_city_url( $c, $v[0], $v[1] );
				echo '<a href="' . esc_url( $u ) . '" target="_blank">' . esc_html( wp_parse_url( $u, PHP_URL_PATH ) ) . '</a> &nbsp; ';
			}
			echo '</p>';
		}
	}, 'mm_city', 'normal', 'high' );
} );

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	global $post_type;
	if ( 'mm_city' !== $post_type || ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) return;
	wp_enqueue_media();
	wp_enqueue_style( 'mmc-admin', MMC_URL . 'assets/admin.css', array(), MMC_VER );
	wp_enqueue_script( 'mmc-admin', MMC_URL . 'assets/admin.js', array( 'jquery' ), MMC_VER, true );
} );

add_action( 'save_post_mm_city', function ( $id ) {
	update_option( 'mmc_flush', 1 );
	if ( ! isset( $_POST['mmc_city_nonce'] ) || ! wp_verify_nonce( $_POST['mmc_city_nonce'], 'mmc_city' ) ) return;
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
	if ( ! current_user_can( 'edit_post', $id ) ) return;
	$raw = json_decode( wp_unslash( $_POST['mmc_city_json'] ?? '{}' ), true );
	$schema = array_filter( mmc_city_schema(), function ( $f ) { return 'heading' !== $f[0]; } );
	update_post_meta( $id, '_mm_city', mmc_clean_fields( $schema, is_array( $raw ) ? $raw : array() ) );
} );
add_action( 'trashed_post', function () { update_option( 'mmc_flush', 1 ); } );

/** Stadt als Array */
function mm_city_from_post( $p ) {
	$m = get_post_meta( $p->ID, '_mm_city', true );
	$m = is_array( $m ) ? $m : array();
	$slug = $p->post_name ?: sanitize_title( $p->post_title );
	return array(
		'id'        => $p->ID,
		'slug'      => $slug,
		'name'      => $m['name'] ?? '' ?: $p->post_title,
		'name_en'   => $m['name_en'] ?? '',
		'color'     => $m['color'] ?? '' ?: '#00abef',
		'landmark'  => $m['landmark'] ?? 0,
		'photo'     => $m['photo'] ?? 0,
		'en_web'    => trim( $m['en_web'] ?? '' ?: 'web-design-' . $slug, '/' ),
		'en_social' => trim( $m['en_social'] ?? '' ?: 'social-media-agency-' . $slug, '/' ),
		'meta'      => $m,
	);
}

/** Alle veröffentlichten Städte */
function mm_cities() {
	static $cache = null;
	if ( null !== $cache ) return $cache;
	$cache = array();
	foreach ( get_posts( array( 'post_type' => 'mm_city', 'post_status' => 'publish', 'numberposts' => -1, 'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ) ) ) as $p ) {
		$cache[] = mm_city_from_post( $p );
	}
	return $cache;
}

function mm_city_url( $c, $type = 'web', $lang = 'de' ) {
	if ( 'en' === $lang ) return home_url( '/en/' . ( 'social' === $type ? $c['en_social'] : $c['en_web'] ) . '/' );
	return home_url( '/' . ( 'social' === $type ? 'social-media-agentur-' : 'webdesign-' ) . $c['slug'] . '/' );
}

/* ---------- Adressen ---------- */
add_filter( 'query_vars', function ( $v ) { return array_merge( $v, array( 'mm_city_slug', 'mm_city_id', 'mm_ctype', 'mm_clang' ) ); } );

add_action( 'init', function () {
	add_rewrite_rule( '^webdesign-([^/]+)/?$', 'index.php?mm_city_slug=$matches[1]&mm_ctype=web', 'top' );
	add_rewrite_rule( '^social-media-agentur-([^/]+)/?$', 'index.php?mm_city_slug=$matches[1]&mm_ctype=social', 'top' );
	foreach ( mmc_city_en_rules() as $re => $q ) {
		add_rewrite_rule( $re, $q, 'top' );
	}
	if ( get_option( 'mmc_flush' ) ) {
		delete_option( 'mmc_flush' );
		flush_rewrite_rules( false );
	}
}, 20 );

/** Regeln für die englischen Stadtseiten */
function mmc_city_en_rules() {
	$out = array();
	foreach ( mm_cities() as $c ) {
		$out[ '^en/' . preg_quote( $c['en_web'], '#' ) . '/?$' ]    = 'index.php?mm_city_id=' . $c['id'] . '&mm_ctype=web&mm_clang=en';
		$out[ '^en/' . preg_quote( $c['en_social'], '#' ) . '/?$' ] = 'index.php?mm_city_id=' . $c['id'] . '&mm_ctype=social&mm_clang=en';
	}
	return $out;
}

/* MM Mehrsprachigkeit setzt eigene /en/-Regeln ganz nach vorne. Die englischen Stadtseiten müssen davor stehen. */
add_filter( 'rewrite_rules_array', function ( $rules ) {
	return mmc_city_en_rules() + array( '^webdesign-([^/]+)/?$' => 'index.php?mm_city_slug=$matches[1]&mm_ctype=web', '^social-media-agentur-([^/]+)/?$' => 'index.php?mm_city_slug=$matches[1]&mm_ctype=social' ) + (array) $rules;
}, 99 );

/** Stadt für die aktuelle Anfrage bestimmen und Kontext setzen */
add_action( 'parse_request', function ( $wp ) {
	$type = $wp->query_vars['mm_ctype'] ?? '';
	if ( ! $type ) return;
	$city = null;
	foreach ( mm_cities() as $c ) {
		if ( ( ! empty( $wp->query_vars['mm_city_id'] ) && (int) $wp->query_vars['mm_city_id'] === $c['id'] ) ||
			( ! empty( $wp->query_vars['mm_city_slug'] ) && $wp->query_vars['mm_city_slug'] === $c['slug'] ) ) {
			$city = $c;
		}
	}
	if ( ! $city ) {
		$wp->query_vars = array( 'error' => '404' );
		return;
	}
	$lang = 'en' === ( $wp->query_vars['mm_clang'] ?? '' ) ? 'en' : 'de';
	$key  = $type . ( 'en' === $lang ? '_en' : '' );
	$m    = $city['meta'];
	$name = 'en' === $lang && $city['name_en'] ? $city['name_en'] : $city['name'];
	mm_ctx( array(
		'city'  => $city,
		'type'  => $type,
		'lang'  => $lang,
		'key'   => $key,
		'vars'  => array( '{stadt}' => $name, '{city}' => $name ),
		'intro' => $m[ $key . '_intro' ] ?? '',
		'text'  => $m[ $key . '_text' ] ?? '',
		'faq'   => $m[ $key . '_faq' ] ?? array(),
		'title' => $m[ $key . '_title' ] ?? '',
		'desc'  => $m[ $key . '_desc' ] ?? '',
		'url'   => mm_city_url( $city, $type, $lang ),
	) );
	// Keine Beitragsliste laden
	$wp->query_vars = array( 'mm_ctype' => $type, 'page_id' => 0, 'post_type' => 'mm_none' );
} );

function mm_is_city() {
	$c = mm_ctx();
	return ! empty( $c['city'] );
}

add_filter( 'redirect_canonical', function ( $r ) { return mm_is_city() ? false : $r; } );

add_filter( 'template_include', function ( $t ) {
	if ( ! mm_is_city() ) return $t;
	global $wp_query;
	$wp_query->is_404 = false;
	$wp_query->is_home = false;
	$wp_query->is_archive = false;
	status_header( 200 );
	return MMC_DIR . 'templates/city.php';
}, 99 );

add_filter( 'body_class', function ( $c ) {
	if ( mm_is_city() ) {
		$c = array_diff( $c, array( 'error404', 'blog', 'home', 'archive' ) );
		$c[] = 'mm-city';
	}
	return $c;
} );

/** Vorlage für die Stadtseite (Einstellungen → Template page) oder Standard */
function mm_city_template_id() {
	$c = mm_ctx();
	$opt = 'tpl_' . $c['type'] . ( 'en' === $c['lang'] ? '_en' : '' );
	$id  = (int) mm_opt( $opt, 0 );
	// Mit MM Mehrsprachigkeit: englische Vorlage = Übersetzung der deutschen
	if ( ! $id && 'en' === $c['lang'] && function_exists( 'tf_i18n_get_translations' ) ) {
		$de = (int) mm_opt( 'tpl_' . $c['type'], 0 );
		$tr = $de ? tf_i18n_get_translations( $de ) : array();
		$id = (int) ( $tr['en'] ?? 0 );
	}
	return $id;
}

function mm_city_default_sections() {
	$en  = 'en' === mm_ctx()['lang'];
	$web = 'web' === mm_ctx()['type'];
	return array(
		array( 'type' => 'city_hero', 'data' => array(
			'kicker' => $web ? ( $en ? 'Web design {stadt}' : 'Website erstellen lassen in {stadt}' ) : ( $en ? 'Social media agency {stadt}' : 'Social Media Agentur {stadt}' ),
			'title'  => $web ? ( $en ? 'Web design {stadt}' : 'Webdesign {stadt}' ) : ( $en ? 'Content for {stadt}' : 'Content für {stadt}' ),
			'btn_label' => $en ? 'Free first call' : 'Kostenloses Erstgespräch',
			'btn_url'   => $en ? '/en/contact/' : '/kontakt/',
		) ),
		array( 'type' => 'city_text', 'data' => array( 'kicker' => '{stadt}', 'title' => $en ? 'Local, personal, close by.' : 'Lokal, persönlich, in der Nähe.' ) ),
		array( 'type' => 'city_faq', 'data' => array( 'title' => $en ? 'Questions about {stadt}' : 'Fragen zu {stadt}', 'items' => array() ) ),
		array( 'type' => 'cta', 'data' => array( 'title' => $en ? 'Let\'s talk about your project.' : 'Lass uns über dein Projekt reden.' ) ),
		array( 'type' => 'city_links', 'data' => array( 'kicker' => $en ? 'Other regions' : 'Andere Regionen' ) ),
	);
}

function mm_city_faq_items() {
	$out = array();
	foreach ( (array) ( mm_ctx()['faq'] ?? array() ) as $f ) {
		if ( ! empty( $f['q'] ) ) $out[] = array( 'q' => $f['q'], 'a' => $f['a'] ?? '' );
	}
	return $out;
}

/** Abschnittsliste direkt rendern */
function mm_render_section_list( $list ) {
	$reg = mmc_sections();
	foreach ( $list as $i => $sec ) {
		if ( ! isset( $reg[ $sec['type'] ] ) ) continue;
		$d = $sec['data']; $sid = 'mm-s' . $i;
		include MMC_DIR . 'sections/' . $sec['type'] . '.php';
	}
}

/** Vorlagenseiten selbst sind nicht öffentlich */
add_action( 'template_redirect', function () {
	if ( ! is_page() || current_user_can( 'edit_pages' ) ) return;
	$ids = array_map( 'intval', array( mm_opt( 'tpl_web' ), mm_opt( 'tpl_social' ), mm_opt( 'tpl_web_en' ), mm_opt( 'tpl_social_en' ) ) );
	if ( in_array( get_queried_object_id(), $ids, true ) ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
} );

/* ---------- Sitemap ---------- */
add_action( 'init', function () {
	if ( ! class_exists( 'WP_Sitemaps_Provider' ) ) return;
	class MMC_City_Sitemap extends WP_Sitemaps_Provider {
		public function __construct() { $this->name = 'cities'; $this->object_type = 'cities'; }
		public function get_url_list( $page_num, $subtype = '' ) {
			$out = array();
			foreach ( mm_cities() as $c ) {
				foreach ( array( array( 'web', 'de' ), array( 'social', 'de' ), array( 'web', 'en' ), array( 'social', 'en' ) ) as $v ) {
					$out[] = array( 'loc' => mm_city_url( $c, $v[0], $v[1] ), 'lastmod' => get_post_modified_time( 'c', true, $c['id'] ) );
				}
			}
			return $out;
		}
		public function get_max_num_pages( $subtype = '' ) { return 1; }
	}
	wp_register_sitemap_provider( 'cities', new MMC_City_Sitemap() );
}, 30 );

/* ---------- Footer-Spalte «Regionen» ---------- */
function mm_footer_regions() {
	$en = 'en' === mm_lang();
	$cities = array_slice( mm_cities(), 0, 6 );
	echo '<div><b>' . ( $en ? 'Regions' : 'Regionen' ) . '</b>';
	foreach ( $cities as $c ) {
		echo '<a href="' . esc_url( mm_city_url( $c, 'web', $en ? 'en' : 'de' ) ) . '">' . esc_html( ( $en ? 'Web design ' : 'Webdesign ' ) . ( $en && $c['name_en'] ? $c['name_en'] : $c['name'] ) ) . '</a>';
	}
	echo '<a href="' . esc_url( home_url( $en ? '/en/regions/' : '/regionen/' ) ) . '">' . ( $en ? 'All regions' : 'Alle Regionen' ) . '</a></div>';
}

/* ---------- Startdaten: 14 Städte mit den bisherigen englischen Adressen ---------- */
function mmc_seed_cities() {
	if ( get_option( 'mmc_seeded' ) ) return;
	$list = array(
		array( 'bern', 'Bern', 'Bern', '#e2001a', 'web-design-bern' ),
		array( 'zuerich', 'Zürich', 'Zurich', '#0f5ba7', 'web-design-zurich' ),
		array( 'solothurn', 'Solothurn', 'Solothurn', '#e2001a', 'web-design-solothurn' ),
		array( 'olten', 'Olten', 'Olten', '#c8102e', 'webdesign-olten' ),
		array( 'biel', 'Biel/Bienne', 'Biel/Bienne', '#e2001a', 'web-design-biel-bienne' ),
		array( 'thun', 'Thun', 'Thun', '#e2001a', 'web-design-thun' ),
		array( 'aarau', 'Aarau', 'Aarau', '#222222', 'webdesign-aarau' ),
		array( 'freiburg', 'Freiburg', 'Fribourg', '#222222', 'web-design-fribourg' ),
		array( 'basel', 'Basel', 'Basel', '#222222', 'web-design-basel' ),
		array( 'luzern', 'Luzern', 'Lucerne', '#2c7cc1', 'web-design-lucerne' ),
		array( 'st-gallen', 'St. Gallen', 'St. Gallen', '#00a651', 'webdesign-st-gallen' ),
		array( 'genf', 'Genf', 'Geneva', '#e2001a', 'web-design-geneva' ),
		array( 'lausanne', 'Lausanne', 'Lausanne', '#0a7a3d', 'webdesign-lausanne' ),
		array( 'wallis', 'Wallis', 'Valais', '#e2001a', 'web-design-valais' ),
	);
	foreach ( $list as $i => $c ) {
		$id = wp_insert_post( array( 'post_type' => 'mm_city', 'post_status' => 'draft', 'post_title' => $c[1], 'post_name' => $c[0], 'menu_order' => $i ) );
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_mm_city', array( 'name' => $c[1], 'name_en' => $c[2], 'color' => $c[3], 'en_web' => $c[4], 'en_social' => 'social-media-agency-' . $c[0] ) );
		}
	}
	update_option( 'mmc_seeded', 1 );
}

add_filter( 'pre_handle_404', function ( $pre ) { return mm_is_city() ? true : $pre; } );
