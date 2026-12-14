<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/* ---------- Überschriften bekommen Anker, daraus wird das Inhaltsverzeichnis ---------- */
function mm_heading_ids( $html, &$toc = null ) {
	$toc  = array();
	$used = array();
	return preg_replace_callback( '/<h([23])([^>]*)>(.*?)<\/h\1>/is', function ( $m ) use ( &$toc, &$used ) {
		$text = wp_strip_all_tags( $m[3] );
		if ( preg_match( '/id="([^"]+)"/', $m[2], $idm ) ) {
			$id = $idm[1];
			$attrs = $m[2];
		} else {
			$base = sanitize_title( $text ) ?: 'abschnitt';
			$id = $base; $n = 2;
			while ( isset( $used[ $id ] ) ) $id = $base . '-' . $n++;
			$attrs = $m[2] . ' id="' . esc_attr( $id ) . '"';
		}
		$used[ $id ] = true;
		$toc[] = array( 'level' => (int) $m[1], 'id' => $id, 'text' => $text );
		return '<h' . $m[1] . $attrs . '>' . $m[3] . '</h' . $m[1] . '>';
	}, $html );
}

add_filter( 'the_content', function ( $c ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() ) return $c;
	return mm_heading_ids( $c );
}, 20 );

function mm_toc( $post_id ) {
	$toc = array();
	mm_heading_ids( apply_filters( 'mmc_raw_content', do_blocks( get_post_field( 'post_content', $post_id ) ) ), $toc );
	if ( count( $toc ) < 3 ) return;
	echo '<nav class="toc" aria-label="Inhalt"><b>Inhalt</b>';
	foreach ( $toc as $t ) echo '<a class="l' . (int) $t['level'] . '" href="#' . esc_attr( $t['id'] ) . '">' . esc_html( $t['text'] ) . '</a>';
	echo '</nav>';
}

function mm_reading_time( $post_id ) {
	$words = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ) );
	return max( 1, (int) round( $words / 220 ) ) . ' Min. Lesezeit';
}

/* ---------- Autorenbox (wichtig für Google: wer schreibt das?) ---------- */
function mm_author_box() {
	$uid  = (int) get_post_field( 'post_author', get_the_ID() );
	$name = get_the_author_meta( 'display_name', $uid );
	$bio  = get_the_author_meta( 'description', $uid );
	$about = mm_url( mm_opt( 'about_url', '/ueber-mich/' ) );
	echo '<div class="author">' . get_avatar( $uid, 152, '', $name ) . '<div><b>' . esc_html( $name ) . '</b>';
	echo '<p>' . esc_html( $bio ?: mm_opt( 'core_de' ) ) . '</p>';
	echo '<p><a href="' . esc_url( $about ) . '">Mehr über mich →</a></p></div></div>';
}

/* ---------- Kasten unter dem Artikel: führt zur passenden Leistung ---------- */
function mmc_post_cta_options() {
	return array(
		''       => '— none —',
		'social' => 'Social media & content',
		'web'    => 'Website',
		'seo'    => 'SEO & GEO',
	);
}

add_action( 'add_meta_boxes_post', function () {
	add_meta_box( 'mmc-postcta', 'Box under the article', function ( $post ) {
		wp_nonce_field( 'mmc_postcta', 'mmc_postcta_nonce' );
		$cur  = get_post_meta( $post->ID, '_mm_cta', true );
		$city = (int) get_post_meta( $post->ID, '_mm_cta_city', true );
		echo '<p><label>Lead readers to<br><select name="mmc_cta" class="widefat">';
		foreach ( mmc_post_cta_options() as $k => $v ) echo '<option value="' . esc_attr( $k ) . '"' . selected( $cur, $k, false ) . '>' . esc_html( $v ) . '</option>';
		echo '</select></label></p><p><label>City (optional)<br><select name="mmc_cta_city" class="widefat"><option value="0">— none —</option>';
		foreach ( mm_cities() as $c ) echo '<option value="' . (int) $c['id'] . '"' . selected( $city, $c['id'], false ) . '>' . esc_html( $c['name'] ) . '</option>';
		echo '</select></label></p>';
	}, 'post', 'side' );
} );

add_action( 'save_post_post', function ( $id ) {
	if ( ! isset( $_POST['mmc_postcta_nonce'] ) || ! wp_verify_nonce( $_POST['mmc_postcta_nonce'], 'mmc_postcta' ) ) return;
	if ( ! current_user_can( 'edit_post', $id ) ) return;
	update_post_meta( $id, '_mm_cta', sanitize_key( $_POST['mmc_cta'] ?? '' ) );
	update_post_meta( $id, '_mm_cta_city', (int) ( $_POST['mmc_cta_city'] ?? 0 ) );
} );

function mm_post_cta( $post_id ) {
	$type = get_post_meta( $post_id, '_mm_cta', true );
	if ( ! $type ) return;
	$city = null;
	$cid  = (int) get_post_meta( $post_id, '_mm_cta_city', true );
	foreach ( mm_cities() as $c ) if ( $c['id'] === $cid ) $city = $c;
	$texts = array(
		'social' => array( 'Content, der Kunden bringt.', 'Ich plane, filme und schneide Reels und Posts für dein Unternehmen.', $city ? mm_city_url( $city, 'social' ) : home_url( '/social-media-content/' ) ),
		'web'    => array( 'Neue Website geplant?', 'Ich baue Websites, die bei Google und in KI-Antworten gefunden werden.', $city ? mm_city_url( $city, 'web' ) : home_url( '/websites/' ) ),
		'seo'    => array( 'Bei Google und ChatGPT gefunden werden.', 'Ich prüfe, wo du heute stehst, und zeige dir, was den grössten Unterschied macht.', home_url( '/seo-geo/' ) ),
	);
	if ( ! isset( $texts[ $type ] ) ) return;
	$t = $texts[ $type ];
	if ( $city ) $t[0] = rtrim( $t[0], '.' ) . ' in ' . $city['name'] . '.';
	echo '<div class="postcta"><h3>' . esc_html( $t[0] ) . '</h3><p>' . esc_html( $t[1] ) . '</p><a class="btn" href="' . esc_url( $t[2] ) . '">Mehr erfahren →</a></div>';
}

/* ---------- Ähnliche Beiträge ---------- */
function mm_related_posts( $post_id ) {
	$cats = wp_get_post_categories( $post_id );
	$q = new WP_Query( array( 'posts_per_page' => 3, 'post__not_in' => array( $post_id ), 'category__in' => $cats, 'ignore_sticky_posts' => true ) );
	if ( ! $q->have_posts() ) return;
	echo '<section class="sec" style="background:var(--surface)"><div class="wrap"><h2>Weiterlesen</h2><div class="posts">';
	while ( $q->have_posts() ) {
		$q->the_post();
		echo '<a href="' . esc_url( get_permalink() ) . '"><div class="media">' . get_the_post_thumbnail( null, 'medium_large' ) . '</div><h3>' . esc_html( get_the_title() ) . '</h3><p>' . esc_html( wp_trim_words( get_the_excerpt(), 18 ) ) . '</p></a>';
	}
	wp_reset_postdata();
	echo '</div></div></section>';
}
