<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/** Einstellung lesen */
function mm_opt( $key, $fallback = '' ) {
	$o = get_option( 'mmc_settings', array() );
	return isset( $o[ $key ] ) && '' !== $o[ $key ] ? $o[ $key ] : $fallback;
}

/** Kontext für Platzhalter wie {stadt} (wird auf Städteseiten gesetzt) */
function mm_ctx( $set = null ) {
	static $ctx = array();
	if ( is_array( $set ) ) $ctx = $set;
	return $ctx;
}

/** Aktuelle Sprache: Englisch, wenn die Adresse mit /en/ beginnt */
function mm_lang() {
	$c = mm_ctx();
	if ( ! empty( $c['lang'] ) ) return $c['lang'];
	if ( is_admin() ) return 'de';
	if ( function_exists( 'tf_i18n_current_language' ) ) return 'en' === tf_i18n_current_language() ? 'en' : 'de';
	$path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
	$home = trim( (string) wp_parse_url( home_url(), PHP_URL_PATH ), '/' );
	if ( $home && 0 === strpos( $path, $home ) ) $path = trim( substr( $path, strlen( $home ) ), '/' );
	return ( 'en' === $path || 0 === strpos( $path, 'en/' ) ) ? 'en' : 'de';
}

/** Platzhalter ersetzen */
function mm_fill( $s ) {
	$c = mm_ctx();
	if ( empty( $c['vars'] ) ) return (string) $s;
	return strtr( (string) $s, $c['vars'] );
}

/** Text ausgeben: *Wort* wird markiert, Zeilenumbrüche bleiben */
function mm_txt( $s ) {
	$s = esc_html( mm_fill( $s ) );
	$s = preg_replace( '/\*(.+?)\*/u', '<span class="mark">$1</span>', $s );
	return nl2br( $s, false );
}

/** Längerer Text mit Absätzen und einfachem HTML (Links, fett) */
function mm_rich( $s ) {
	return wpautop( wp_kses_post( mm_fill( $s ) ) );
}

/** Bild oder Video aus der Mediathek, sonst Foto-Platzhalter mit Hinweis */
function mm_media( $field, $hint = '', $size = 'large', $attrs = array() ) {
	$id = is_array( $field ) ? (int) ( $field['id'] ?? 0 ) : (int) $field;
	if ( $id && get_post( $id ) ) {
		$mime = get_post_mime_type( $id );
		if ( $mime && 0 === strpos( $mime, 'video/' ) ) {
			return '<div class="media"><video src="' . esc_url( wp_get_attachment_url( $id ) ) . '" muted loop playsinline preload="metadata" data-autoplay></video></div>';
		}
		$attrs = array_merge( array( 'loading' => 'lazy', 'decoding' => 'async' ), $attrs );
		return '<div class="media">' . wp_get_attachment_image( $id, $size, false, $attrs ) . '</div>';
	}
	if ( ! current_user_can( 'edit_pages' ) ) return '<div class="media"></div>';
	$cam = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 8h3l2-3h6l2 3h3v11H4z"/><circle cx="12" cy="13" r="3.5"/></svg>';
	return '<div class="ph"><div>' . $cam . '<b>Foto fehlt</b>' . esc_html( $hint ) . '<br><small>(nur für Admins sichtbar)</small></div></div>';
}

/** Link-Adresse: relative Pfade werden zur vollen Adresse */
function mm_url( $u ) {
	$u = trim( mm_fill( (string) $u ) );
	if ( '' === $u ) return '';
	if ( 0 === strpos( $u, '/' ) ) return home_url( $u );
	return $u;
}

function mm_reveal() { return ' data-reveal'; }

/** Aktuelle Adresse */
function mm_current_url() {
	return set_url_scheme( 'http://' . sanitize_text_field( $_SERVER['HTTP_HOST'] ?? '' ) . esc_url_raw( $_SERVER['REQUEST_URI'] ?? '/' ) );
}
