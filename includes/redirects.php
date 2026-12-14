<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/** 301-Weiterleitungen aus Maarsen Media → Settings → Redirects */
add_action( 'template_redirect', function () {
	$path = '/' . trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' ) . '/';
	$path = urldecode( strtolower( $path ) );
	foreach ( explode( "\n", (string) mm_opt( 'redirects' ) ) as $line ) {
		$parts = preg_split( '/\s+/', trim( $line ) );
		if ( count( $parts ) < 2 || '#' === $parts[0][0] ) continue;
		$from = '/' . trim( strtolower( $parts[0] ), '/' ) . '/';
		if ( $from === $path ) {
			$to = $parts[1];
			wp_redirect( 0 === strpos( $to, 'http' ) ? $to : home_url( $to ), 301, 'Maarsen Media' );
			exit;
		}
	}
}, 1 );
