<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/*
 * Englisch: Englische Seiten liegen unter der Seite «en» (Adresse /en/…).
 * Jede Seite kann im Feld «Translation» mit ihrem Gegenstück verknüpft werden.
 * Daraus entstehen hreflang-Angaben und der Sprachumschalter.
 * Blogbeiträge sind vorerst nur Deutsch.
 */

/** Ist das Plugin «MM Mehrsprachigkeit» aktiv? Dann übernimmt es Englisch für Seiten und Blog. */
function mmc_ext_i18n() {
	return function_exists( 'tf_i18n_current_language' );
}

/* Bausteine, SEO-Titel und Beschreibung von MM Mehrsprachigkeit mitübersetzen lassen */
add_filter( 'tf_i18n_private_meta_translatable', function ( $keys ) {
	return array_merge( (array) $keys, array( '_mm_sections', '_mm_title', '_mm_desc' ) );
} );
/* Namen, die nie übersetzt werden: Firma, Inhaber, Ort, Städte (mit englischem Namen) */
add_filter( 'tf_i18n_extra_protected_terms', function ( $terms ) {
	foreach ( array( mm_opt( 'company', 'Maarsen Media' ), mm_opt( 'owner', 'Ruben Maarsen' ), mm_opt( 'city', 'Gerlafingen' ), mm_opt( 'street' ) ) as $t ) {
		if ( $t ) $terms[ $t ] = array();
	}
	foreach ( mm_cities() as $c ) {
		$terms[ $c['name'] ] = $c['name_en'] && $c['name_en'] !== $c['name'] ? array( 'en' => $c['name_en'] ) : array();
	}
	return $terms;
} );

/* Auf Stadtseiten gibt Maarsen Media Core die hreflang-Angaben selbst aus */
add_filter( 'tf_i18n_skip_hreflang', function ( $skip ) { return mm_is_city() ? true : $skip; } );

add_filter( 'tf_i18n_copy_skip_meta_keys', function ( $keys ) {
	return array_merge( (array) $keys, array( '_mm_tr' ) );
} );

add_filter( 'language_attributes', function ( $out ) {
	if ( mmc_ext_i18n() && ! mm_is_city() ) return $out;
	$lang = 'en' === mm_lang() ? 'en-GB' : 'de-CH';
	return preg_replace( '/lang="[^"]*"/', 'lang="' . $lang . '"', $out );
} );

add_action( 'add_meta_boxes_page', function () {
	if ( mmc_ext_i18n() ) return;
	add_meta_box( 'mmc-tr', 'Translation', function ( $post ) {
		wp_nonce_field( 'mmc_tr', 'mmc_tr_nonce' );
		$cur = (int) get_post_meta( $post->ID, '_mm_tr', true );
		echo '<p class="description">Link this page with its German or English counterpart.</p>';
		wp_dropdown_pages( array( 'name' => 'mmc_tr', 'selected' => $cur, 'show_option_none' => '— none —', 'option_none_value' => 0, 'exclude' => array( $post->ID ), 'post_status' => array( 'publish', 'draft', 'private' ) ) );
	}, 'page', 'side' );
} );

add_action( 'save_post_page', function ( $id ) {
	if ( ! isset( $_POST['mmc_tr_nonce'] ) || ! wp_verify_nonce( $_POST['mmc_tr_nonce'], 'mmc_tr' ) ) return;
	if ( ! current_user_can( 'edit_page', $id ) ) return;
	$old = (int) get_post_meta( $id, '_mm_tr', true );
	$new = (int) ( $_POST['mmc_tr'] ?? 0 );
	if ( $old && $old !== $new ) delete_post_meta( $old, '_mm_tr' );
	if ( $new ) {
		update_post_meta( $id, '_mm_tr', $new );
		update_post_meta( $new, '_mm_tr', $id );
	} else {
		delete_post_meta( $id, '_mm_tr' );
	}
}, 20 );

/** Adresse des Gegenstücks in der anderen Sprache (oder leer) */
function mm_translation_url() {
	if ( mm_is_city() ) {
		$c = mm_ctx();
		return mm_city_url( $c['city'], $c['type'], 'en' === $c['lang'] ? 'de' : 'en' );
	}
	if ( is_singular( 'page' ) || is_front_page() ) {
		$id = get_queried_object_id();
		$tr = (int) get_post_meta( $id, '_mm_tr', true );
		if ( $tr && 'publish' === get_post_status( $tr ) ) return get_permalink( $tr );
	}
	return '';
}

function mm_lang_switch() {
	if ( mmc_ext_i18n() && ! mm_is_city() ) {
		echo do_shortcode( '[sprachwahl show="code" icon="0" layout="inline"]' );
		return;
	}
	$en  = 'en' === mm_lang();
	$url = mm_translation_url();
	if ( ! $url ) {
		if ( is_singular( 'post' ) || is_home() || is_archive() ) return; // Blog ist Deutsch
		$url = home_url( $en ? '/' : '/en/' );
	}
	echo '<a class="lang" href="' . esc_url( $url ) . '" hreflang="' . ( $en ? 'de' : 'en' ) . '">' . ( $en ? 'DE' : 'EN' ) . '</a>';
}

add_action( 'wp_head', function () {
	if ( mmc_ext_i18n() && ! mm_is_city() ) return;
	$other = mm_translation_url();
	if ( ! $other ) return;
	$self = mm_is_city() ? mm_ctx()['url'] : get_permalink( get_queried_object_id() );
	$en   = 'en' === mm_lang();
	$de_url = $en ? $other : $self;
	$en_url = $en ? $self : $other;
	echo '<link rel="alternate" hreflang="de-CH" href="' . esc_url( $de_url ) . '">' . "\n";
	echo '<link rel="alternate" hreflang="en" href="' . esc_url( $en_url ) . '">' . "\n";
	echo '<link rel="alternate" hreflang="x-default" href="' . esc_url( $de_url ) . '">' . "\n";
}, 2 );

/** Für Beitragslisten (vorbereitet für spätere englische Beiträge) */
function mm_lang_query_args() {
	return array();
}
