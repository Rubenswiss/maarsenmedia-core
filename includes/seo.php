<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/* ---------- Meta-Box SEO (Seiten & Beiträge) ---------- */
add_action( 'add_meta_boxes', function () {
	foreach ( array( 'page', 'post' ) as $pt ) {
		add_meta_box( 'mmc-seo', 'SEO', 'mmc_seo_box', $pt, 'normal', 'high' );
	}
} );

function mmc_seo_box( $post ) {
	wp_nonce_field( 'mmc_seo', 'mmc_seo_nonce' );
	$t = get_post_meta( $post->ID, '_mm_title', true );
	$d = get_post_meta( $post->ID, '_mm_desc', true );
	$n = get_post_meta( $post->ID, '_mm_noindex', true );
	echo '<p><label><b>SEO title</b> <span class="mmc-count" data-for="mmc-title" data-max="60"></span><br><input id="mmc-title" name="mmc_title" value="' . esc_attr( $t ) . '" class="widefat" placeholder="' . esc_attr( get_the_title( $post ) . ' | ' . mm_opt( 'company', 'Maarsen Media' ) ) . '"></label></p>';
	echo '<p><label><b>Meta description</b> <span class="mmc-count" data-for="mmc-desc" data-max="155"></span><br><textarea id="mmc-desc" name="mmc_desc" rows="3" class="widefat">' . esc_textarea( $d ) . '</textarea></label></p>';
	echo '<p class="description">Tip: name the topic and place, and terms people search together with it (price, duration, example).</p>';
	echo '<p><label><input type="checkbox" name="mmc_noindex" value="1"' . checked( $n, '1', false ) . '> Hide from Google (noindex)</label></p>';
}

add_action( 'save_post', function ( $id ) {
	if ( ! isset( $_POST['mmc_seo_nonce'] ) || ! wp_verify_nonce( $_POST['mmc_seo_nonce'], 'mmc_seo' ) ) return;
	if ( ! current_user_can( 'edit_post', $id ) ) return;
	update_post_meta( $id, '_mm_title', sanitize_text_field( wp_unslash( $_POST['mmc_title'] ?? '' ) ) );
	update_post_meta( $id, '_mm_desc', sanitize_textarea_field( wp_unslash( $_POST['mmc_desc'] ?? '' ) ) );
	update_post_meta( $id, '_mm_noindex', empty( $_POST['mmc_noindex'] ) ? '' : '1' );
} );

/* ---------- Titel & Beschreibung ---------- */
function mm_seo_title() {
	$brand = mm_opt( 'company', 'Maarsen Media' );
	if ( mm_is_city() ) {
		$c = mm_ctx();
		if ( $c['title'] ) return mm_fill( $c['title'] );
		$en = 'en' === $c['lang'];
		if ( 'web' === $c['type'] ) return mm_fill( $en ? 'Web design {stadt} – website for SMEs | ' : 'Webdesign {stadt} – Website erstellen lassen | ' ) . $brand;
		return mm_fill( $en ? 'Social media agency {stadt} – reels & content | ' : 'Social Media Agentur {stadt} – Reels & Content | ' ) . $brand;
	}
	if ( is_singular() ) {
		$t = get_post_meta( get_queried_object_id(), '_mm_title', true );
		if ( $t ) return $t;
	}
	return '';
}

function mm_seo_desc() {
	if ( mm_is_city() ) {
		$c = mm_ctx();
		if ( $c['desc'] ) return mm_fill( $c['desc'] );
		if ( $c['intro'] ) return wp_trim_words( mm_fill( $c['intro'] ), 26, '…' );
		return '';
	}
	if ( is_singular() ) {
		$id = get_queried_object_id();
		$d  = get_post_meta( $id, '_mm_desc', true );
		if ( $d ) return $d;
		if ( is_singular( 'post' ) ) return wp_trim_words( get_the_excerpt( $id ), 26, '…' );
	}
	if ( is_front_page() || is_home() ) return mm_opt( 'en' === mm_lang() ? 'core_en' : 'core_de' );
	if ( is_category() ) return wp_strip_all_tags( category_description() );
	return '';
}

add_filter( 'pre_get_document_title', function ( $t ) {
	$s = mm_seo_title();
	return $s ? $s : $t;
}, 20 );

add_filter( 'document_title_separator', function () { return '|'; } );

add_filter( 'wp_robots', function ( $r ) {
	if ( is_singular() ) {
		$id  = get_queried_object_id();
		$tpl = array_map( 'intval', array( mm_opt( 'tpl_web' ), mm_opt( 'tpl_social' ), mm_opt( 'tpl_web_en' ), mm_opt( 'tpl_social_en' ) ) );
		if ( get_post_meta( $id, '_mm_noindex', true ) || in_array( $id, $tpl, true ) ) {
			$r['noindex'] = true;
			$r['follow'] = true;
		}
	}
	if ( is_search() ) $r['noindex'] = true;
	if ( empty( $r['noindex'] ) ) $r['max-image-preview'] = 'large';
	return $r;
} );

add_filter( 'wp_sitemaps_posts_query_args', function ( $args ) {
	$ex = array_filter( array_map( 'intval', array( mm_opt( 'tpl_web' ), mm_opt( 'tpl_social' ), mm_opt( 'tpl_web_en' ), mm_opt( 'tpl_social_en' ) ) ) );
	$no = get_posts( array( 'post_type' => array( 'page', 'post' ), 'meta_key' => '_mm_noindex', 'meta_value' => '1', 'fields' => 'ids', 'numberposts' => -1 ) );
	$args['post__not_in'] = array_merge( $args['post__not_in'] ?? array(), $ex, $no );
	return $args;
} );
add_filter( 'wp_sitemaps_add_provider', function ( $p, $name ) { return 'users' === $name ? false : $p; }, 10, 2 );

/* ---------- Head: Beschreibung, Canonical, Open Graph, Schema ---------- */
add_action( 'wp_head', function () {
	$desc  = mm_seo_desc();
	$title = mm_seo_title() ?: wp_get_document_title();
	$url   = mm_is_city() ? mm_ctx()['url'] : ( is_singular() ? get_permalink( get_queried_object_id() ) : mm_current_url() );
	if ( is_front_page() ) $url = home_url( '/' );
	if ( $desc ) echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	if ( mm_is_city() ) echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
	$img = '';
	if ( is_singular() && has_post_thumbnail( get_queried_object_id() ) ) $img = get_the_post_thumbnail_url( get_queried_object_id(), 'large' );
	if ( ! $img && mm_is_city() && ! empty( mm_ctx()['city']['photo']['id'] ) ) $img = wp_get_attachment_image_url( mm_ctx()['city']['photo']['id'], 'large' );
	$og = array(
		'og:type'        => is_singular( 'post' ) ? 'article' : 'website',
		'og:title'       => $title,
		'og:description' => $desc,
		'og:url'         => $url,
		'og:site_name'   => mm_opt( 'company', 'Maarsen Media' ),
		'og:locale'      => 'en' === mm_lang() ? 'en_GB' : 'de_CH',
		'og:image'       => $img,
	);
	foreach ( $og as $k => $v ) if ( $v ) echo '<meta property="' . esc_attr( $k ) . '" content="' . esc_attr( $v ) . '">' . "\n";
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	echo '<script type="application/ld+json">' . wp_json_encode( mm_schema_graph( $url, $title, $desc ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}, 1 );

function mm_org_schema() {
	$home = home_url( '/' );
	$same = array_values( array_filter( array_map( 'trim', explode( "\n", mm_opt( 'same_as' ) ) ) ) );
	$org  = array(
		'@type'       => array( 'ProfessionalService', 'Organization' ),
		'@id'         => $home . '#org',
		'name'        => mm_opt( 'company', 'Maarsen Media' ),
		'url'         => $home,
		'description' => mm_opt( 'en' === mm_lang() ? 'core_en' : 'core_de' ),
		'founder'     => array( '@type' => 'Person', '@id' => $home . '#owner', 'name' => mm_opt( 'owner', 'Ruben Maarsen' ) ),
		'address'     => array(
			'@type' => 'PostalAddress', 'streetAddress' => mm_opt( 'street' ), 'postalCode' => mm_opt( 'zip' ),
			'addressLocality' => mm_opt( 'city' ), 'addressRegion' => mm_opt( 'region' ), 'addressCountry' => 'CH',
		),
		'areaServed'  => array_map( function ( $c ) { return array( '@type' => 'City', 'name' => $c['name'] ); }, mm_cities() ),
		'knowsAbout'  => array( 'Webdesign', 'Website erstellen lassen', 'Social Media Marketing', 'Content Creation', 'SEO', 'Generative Engine Optimization' ),
	);
	if ( $same ) $org['sameAs'] = $same;
	if ( mm_opt( 'email' ) ) $org['email'] = mm_opt( 'email' );
	if ( mm_opt( 'phone' ) ) $org['telephone'] = mm_opt( 'phone' );
	$logo = (int) mm_opt( 'logo' ) ?: (int) get_theme_mod( 'custom_logo' );
	if ( $logo ) $org['logo'] = wp_get_attachment_image_url( $logo, 'full' );
	return $org;
}

function mm_schema_graph( $url, $title, $desc ) {
	$home  = home_url( '/' );
	$graph = array( mm_org_schema() );
	$page  = array( '@type' => 'WebPage', '@id' => $url . '#page', 'url' => $url, 'name' => $title, 'isPartOf' => array( '@id' => $home . '#org' ), 'inLanguage' => 'en' === mm_lang() ? 'en' : 'de-CH' );
	if ( $desc ) $page['description'] = $desc;
	$graph[] = $page;

	$crumbs = mm_crumb_list();
	if ( count( $crumbs ) > 1 ) {
		$items = array();
		foreach ( $crumbs as $i => $c ) $items[] = array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $c[1] );
		$graph[] = array( '@type' => 'BreadcrumbList', 'itemListElement' => $items );
	}

	if ( mm_is_city() ) {
		$c = mm_ctx();
		$graph[] = array(
			'@type' => 'Service', 'name' => mm_fill( 'web' === $c['type'] ? 'Webdesign {stadt}' : 'Social Media & Content {stadt}' ),
			'serviceType' => 'web' === $c['type'] ? 'Webdesign' : 'Social Media Marketing',
			'provider' => array( '@id' => $home . '#org' ), 'areaServed' => array( '@type' => 'City', 'name' => $c['vars']['{stadt}'] ), 'url' => $url,
		);
		$faq = mm_city_faq_items();
		$tpl = mm_city_template_id();
		if ( $tpl ) $faq = mm_collect_faq( $tpl );
	} elseif ( is_page() ) {
		$faq = mm_collect_faq( get_queried_object_id() );
	} else {
		$faq = array();
	}
	if ( ! empty( $faq ) ) {
		$graph[] = array( '@type' => 'FAQPage', 'mainEntity' => array_map( function ( $q ) {
			return array( '@type' => 'Question', 'name' => mm_fill( $q['q'] ), 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => mm_fill( $q['a'] ) ) );
		}, $faq ) );
	}

	if ( is_singular( 'post' ) ) {
		$p = get_queried_object();
		$author = array( '@type' => 'Person', '@id' => $home . '#owner', 'name' => get_the_author_meta( 'display_name', $p->post_author ), 'url' => mm_url( mm_opt( 'about_url', '/ueber-mich/' ) ) );
		$same = array_values( array_filter( array_map( 'trim', explode( "\n", mm_opt( 'same_as' ) ) ) ) );
		if ( $same ) $author['sameAs'] = $same;
		$art = array(
			'@type' => 'BlogPosting', 'headline' => get_the_title( $p ), 'mainEntityOfPage' => array( '@id' => $url . '#page' ),
			'datePublished' => get_post_time( 'c', true, $p ), 'dateModified' => get_post_modified_time( 'c', true, $p ),
			'author' => $author, 'publisher' => array( '@id' => $home . '#org' ), 'inLanguage' => 'de-CH',
			'wordCount' => str_word_count( wp_strip_all_tags( $p->post_content ) ),
		);
		if ( has_post_thumbnail( $p ) ) $art['image'] = get_the_post_thumbnail_url( $p, 'large' );
		if ( $desc ) $art['description'] = $desc;
		$graph[] = $art;
	}
	return array( '@context' => 'https://schema.org', '@graph' => $graph );
}

/* ---------- Breadcrumbs ---------- */
function mm_crumb_list() {
	$en = 'en' === mm_lang();
	$list = array( array( $en ? 'Home' : 'Start', home_url( $en ? '/en/' : '/' ) ) );
	if ( mm_is_city() ) {
		$list[] = array( $en ? 'Regions' : 'Regionen', home_url( $en ? '/en/regions/' : '/regionen/' ) );
		$list[] = array( mm_seo_title(), mm_ctx()['url'] );
	} elseif ( is_singular( 'post' ) ) {
		$blog = (int) get_option( 'page_for_posts' );
		if ( $blog ) $list[] = array( get_the_title( $blog ), get_permalink( $blog ) );
		$cat = get_the_category( get_queried_object_id() );
		if ( $cat ) $list[] = array( $cat[0]->name, get_category_link( $cat[0] ) );
		$list[] = array( get_the_title(), get_permalink() );
	} elseif ( is_page() && ! is_front_page() ) {
		$id = get_queried_object_id();
		foreach ( array_reverse( get_post_ancestors( $id ) ) as $a ) {
			if ( 'en' === get_post_field( 'post_name', $a ) ) continue;
			$list[] = array( get_the_title( $a ), get_permalink( $a ) );
		}
		$list[] = array( get_the_title( $id ), get_permalink( $id ) );
	} elseif ( is_category() ) {
		$list[] = array( single_cat_title( '', false ), get_category_link( get_queried_object_id() ) );
	}
	return $list;
}

function mm_breadcrumbs() {
	$l = mm_crumb_list();
	if ( count( $l ) < 2 ) return;
	$out = array();
	foreach ( $l as $i => $c ) $out[] = $i === count( $l ) - 1 ? esc_html( $c[0] ) : '<a href="' . esc_url( $c[1] ) . '">' . esc_html( $c[0] ) . '</a>';
	echo '<nav class="crumbs" aria-label="Breadcrumb">' . implode( ' / ', $out ) . '</nav>';
}
