<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/** Formular-Baustein: schickt die Anfrage per Mail (mit Spam-Schutz) */
function mmc_handle_form() {
	$back = esc_url_raw( wp_unslash( $_POST['mm_back'] ?? home_url( '/' ) ) );
	$back = wp_validate_redirect( remove_query_arg( array( 'mm_sent', 'mm_err' ), $back ), home_url( '/' ) );
	$sid  = sanitize_key( $_POST['mm_sid'] ?? '' );
	if ( ! isset( $_POST['mm_nonce'] ) || ! wp_verify_nonce( $_POST['mm_nonce'], 'mm_form' ) || ! empty( $_POST['mm_hp'] ) ) {
		wp_safe_redirect( $back ); exit;
	}
	// Felder anhand des Bausteins auslesen (Labels + Pflichtfelder)
	$page = (int) ( $_POST['mm_page'] ?? 0 );
	$fields = array();
	foreach ( mm_get_sections( $page ) as $i => $sec ) {
		if ( 'form' === $sec['type'] && 'mm-s' . $i === $sid ) $fields = (array) ( $sec['data']['fields'] ?? array() );
	}
	$in = (array) wp_unslash( $_POST['mm_f'] ?? array() );
	$lines = array(); $reply = '';
	foreach ( $fields as $i => $f ) {
		$v = sanitize_textarea_field( $in[ $i ] ?? '' );
		if ( 'yes' === ( $f['required'] ?? 'no' ) && '' === trim( $v ) ) {
			wp_safe_redirect( add_query_arg( 'mm_err', $sid, $back ) . '#' . $sid ); exit;
		}
		if ( 'email' === ( $f['type'] ?? '' ) && is_email( $v ) ) $reply = $v;
		$lines[] = ( $f['label'] ?? 'Feld' ) . ': ' . $v;
	}
	if ( ! $fields ) { wp_safe_redirect( $back ); exit; }
	$to = mm_opt( 'form_to', get_option( 'admin_email' ) );
	$subject = '[' . mm_opt( 'company', 'Maarsen Media' ) . '] ' . sanitize_text_field( wp_unslash( $_POST['mm_subject'] ?? 'Anfrage' ) );
	$body = implode( "\n", $lines ) . "\n\n— gesendet von " . $back;
	$headers = $reply ? array( 'Reply-To: ' . $reply ) : array();
	wp_mail( $to, $subject, $body, $headers );
	wp_safe_redirect( add_query_arg( 'mm_sent', $sid, $back ) . '#' . $sid );
	exit;
}
add_action( 'admin_post_mm_form', 'mmc_handle_form' );
add_action( 'admin_post_nopriv_mm_form', 'mmc_handle_form' );
