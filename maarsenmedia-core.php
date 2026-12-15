<?php
/**
 * Plugin Name: Maarsen Media Core
 * Description: Bausteine (Snippets), Städte-Seiten, SEO & Schema, Blog-Extras, Englisch, Weiterleitungen und Formulare für maarsenmedia.ch.
 * Version: 1.2.0
 * Author: Maarsen Media
 * Requires at least: 6.4
 * Requires PHP: 8.0
 * Text Domain: maarsenmedia-core
 */
if ( ! defined( 'ABSPATH' ) ) exit;

define( 'MMC_VER', '1.2.0' );
define( 'MMC_DIR', plugin_dir_path( __FILE__ ) );
define( 'MMC_URL', plugin_dir_url( __FILE__ ) );

foreach ( array( 'helpers', 'settings', 'sections', 'cities', 'i18n', 'seo', 'blog', 'redirects', 'forms', 'starter', 'updater', 'abilities', 'check', 'llms' ) as $mmc_file ) {
	require_once MMC_DIR . 'includes/' . $mmc_file . '.php';
}

register_activation_hook( __FILE__, function () {
	mmc_settings_defaults();
	mmc_register_city_cpt();
	mmc_seed_cities();
	update_option( 'mmc_flush', 1 );
} );
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
