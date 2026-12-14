<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/** Alle Einstellungen: Schlüssel => [Gruppe, Bezeichnung, Typ, Standard] */
function mmc_settings_fields() {
	return array(
		'company'      => array( 'Company', 'Company name', 'text', 'Maarsen Media' ),
		'owner'        => array( 'Company', 'Owner', 'text', 'Ruben Maarsen' ),
		'core_de'      => array( 'Company', 'Core sentence (German) – use the same sentence everywhere (Google profile, LinkedIn, directories)', 'textarea', 'Maarsen Media aus Gerlafingen erstellt Websites und Content für KMU in der Region Solothurn und Bern.' ),
		'core_en'      => array( 'Company', 'Core sentence (English)', 'textarea', 'Maarsen Media from Gerlafingen, Switzerland, creates websites and content for small businesses in the Solothurn and Bern region.' ),
		'street'       => array( 'Company', 'Street', 'text', 'Artmattstrasse 24' ),
		'zip'          => array( 'Company', 'ZIP', 'text', '4563' ),
		'city'         => array( 'Company', 'City', 'text', 'Gerlafingen' ),
		'region'       => array( 'Company', 'Canton', 'text', 'SO' ),
		'email'        => array( 'Company', 'E-mail', 'text', '' ),
		'phone'        => array( 'Company', 'Phone', 'text', '' ),
		'same_as'      => array( 'Company', 'Profiles (one URL per line: Instagram, LinkedIn, Google profile, local.ch …)', 'textarea', "https://www.instagram.com/maarsen.media/" ),
		'logo'         => array( 'Company', 'Logo for Google (attachment ID)', 'text', '' ),
		'cta_label'    => array( 'Buttons', 'Header button (German)', 'text', 'Projekt anfragen' ),
		'cta_url'      => array( 'Buttons', 'Header button link (German)', 'text', '/kontakt/' ),
		'cta_label_en' => array( 'Buttons', 'Header button (English)', 'text', 'Start a project' ),
		'cta_url_en'   => array( 'Buttons', 'Header button link (English)', 'text', '/en/contact/' ),
		'about_url'    => array( 'Blog', 'Link "About me" in author box', 'text', '/ueber-mich/' ),
		'tpl_web'      => array( 'Cities', 'Template page: Webdesign city (German)', 'page', '' ),
		'tpl_social'   => array( 'Cities', 'Template page: Social media agency city (German)', 'page', '' ),
		'tpl_web_en'   => array( 'Cities', 'Template page: Web design city (English)', 'page', '' ),
		'tpl_social_en'=> array( 'Cities', 'Template page: Social media agency city (English)', 'page', '' ),
		'form_to'      => array( 'Forms', 'Form messages go to (e-mail)', 'text', get_option( 'admin_email' ) ),
		'gh_owner'     => array( 'Updates (GitHub)', 'GitHub account', 'text', 'Rubenswiss' ),
		'gh_repo_core' => array( 'Updates (GitHub)', 'Repository plugin', 'text', 'maarsenmedia-core' ),
		'gh_repo_theme'=> array( 'Updates (GitHub)', 'Repository theme', 'text', 'maarsenmedia-theme' ),
		'gh_token'     => array( 'Updates (GitHub)', 'Access token (fine-grained, read-only "Contents" for both repos)', 'password', '' ),
		'redirects'    => array( 'Redirects', 'Redirects (one per line: /old-path/ /new-path/ ) – always 301', 'textarea', mmc_default_redirects() ),
	);
}

function mmc_default_redirects() {
	return implode( "\n", array(
		'/ueber-uns/ /ueber-mich/',
		'/en/about-us/ /en/about-me/',
		'/ki-sichtbarkeit/ /seo-geo/',
		'/ki-anfrage/ /seo-geo/',
		'/en/ai-visibility/ /en/seo-geo/',
		'/en/ki-anfrage/ /en/seo-geo/',
		'/branding/ /websites/',
		'/branding/leistung-brand/ /websites/',
		'/branding/leistung-brand-vorhanden/ /websites/',
		'/en/branding/ /en/websites/',
		'/en/branding/performance-brand/ /en/websites/',
		'/en/branding/power-brand-available/ /en/websites/',
		'/onepager/ /websites/onepager/',
		'/individuelle-loesung/ /websites/individuelle-loesung/',
		'/unternehmenswebsite/ /websites/unternehmenswebsite/',
		'/unternehmenswebsite/individuelle-loesung/ /websites/individuelle-loesung/',
		'/unternehmenswebsite/leistung-unternehmen/ /websites/unternehmenswebsite/leistung-unternehmen/',
		'/en/unternehmenswebsite/individuelle-loesung/ /en/websites/individual-solution/',
		'/en/unternehmenswebsite/leistung-unternehmen/ /en/websites/company-website/performance-company/',
		'/social-media/ /social-media-content/',
		'/datenschutz/ /datenschutzerklaerung/',
		'/venture/datenschutz/ /datenschutzerklaerung/',
		'/en/datenschutz/ /en/privacy-policy/',
		'/en/venture/datenschutz/ /en/privacy-policy/',
	) );
}

function mmc_settings_defaults() {
	$cur = get_option( 'mmc_settings', array() );
	foreach ( mmc_settings_fields() as $k => $f ) {
		if ( ! isset( $cur[ $k ] ) ) $cur[ $k ] = $f[3];
	}
	update_option( 'mmc_settings', $cur );
}

add_action( 'admin_menu', function () {
	add_menu_page( 'Maarsen Media', 'Maarsen Media', 'manage_options', 'mmc-settings', 'mmc_settings_page', 'dashicons-admin-site-alt3', 3 );
} );

add_action( 'admin_init', function () {
	register_setting( 'mmc_settings', 'mmc_settings', array(
		'type' => 'array',
		'sanitize_callback' => function ( $in ) {
			$out = array();
			foreach ( mmc_settings_fields() as $k => $f ) {
				$v = $in[ $k ] ?? '';
				$out[ $k ] = 'textarea' === $f[2] ? sanitize_textarea_field( $v ) : sanitize_text_field( $v );
			}
			update_option( 'mmc_flush', 1 );
			return $out;
		},
	) );
} );

function mmc_settings_page() {
	$o = get_option( 'mmc_settings', array() );
	echo '<div class="wrap mmc-settings"><h1>Maarsen Media – Settings</h1>'; do_action( 'mmc_settings_top' );
	if ( ! empty( $_GET['settings-updated'] ) ) echo '<div class="notice notice-success"><p>Saved.</p></div>';
	echo '<form method="post" action="options.php">';
	settings_fields( 'mmc_settings' );
	$group = '';
	foreach ( mmc_settings_fields() as $k => $f ) {
		if ( $group !== $f[0] ) {
			if ( $group ) echo '</table>';
			$group = $f[0];
			echo '<h2>' . esc_html( $group ) . '</h2><table class="form-table">';
		}
		$v    = $o[ $k ] ?? $f[3];
		$name = 'mmc_settings[' . $k . ']';
		echo '<tr><th><label for="mmc-' . esc_attr( $k ) . '">' . esc_html( $f[1] ) . '</label></th><td>';
		if ( 'textarea' === $f[2] ) {
			echo '<textarea id="mmc-' . esc_attr( $k ) . '" name="' . esc_attr( $name ) . '" rows="' . ( 'redirects' === $k ? 16 : 3 ) . '" class="large-text code">' . esc_textarea( $v ) . '</textarea>';
		} elseif ( 'page' === $f[2] ) {
			wp_dropdown_pages( array( 'name' => $name, 'id' => 'mmc-' . $k, 'selected' => (int) $v, 'show_option_none' => '— choose —', 'option_none_value' => '', 'post_status' => array( 'publish', 'private', 'draft' ) ) );
		} elseif ( 'password' === $f[2] ) {
			echo '<input type="password" autocomplete="off" id="mmc-' . esc_attr( $k ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $v ) . '" class="regular-text">';
		} else {
			echo '<input id="mmc-' . esc_attr( $k ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $v ) . '" class="regular-text">';
		}
		echo '</td></tr>';
	}
	echo '</table>';
	submit_button();
	echo '</form></div>';
}
