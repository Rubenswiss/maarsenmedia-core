<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/*
 * Schnittstelle (WordPress Abilities API): Damit lassen sich Bausteine, Städte,
 * SEO und Einstellungen über Jetpack/WordPress.com von aussen bearbeiten,
 * z. B. durch Claude. Nur für angemeldete Admins bzw. Redakteure.
 */

if ( ! function_exists( 'wp_register_ability' ) ) return;

add_action( 'wp_abilities_api_categories_init', function () {
	if ( function_exists( 'wp_register_ability_category' ) ) {
		wp_register_ability_category( 'maarsenmedia', array(
			'label'       => 'Maarsen Media',
			'description' => 'Pages built from sections, cities, SEO and settings of maarsenmedia.ch.',
		) );
	}
} );

function mmc_ab_can_edit() { return current_user_can( 'edit_pages' ); }
function mmc_ab_can_manage() { return current_user_can( 'manage_options' ); }

function mmc_ab_page_summary( $p ) {
	return array(
		'id'       => $p->ID,
		'title'    => $p->post_title,
		'slug'     => $p->post_name,
		'status'   => $p->post_status,
		'parent'   => $p->post_parent,
		'url'      => get_permalink( $p ),
		'sections' => array_map( function ( $s ) { return $s['type']; }, mm_get_sections( $p->ID ) ),
		'seo'      => array( 'title' => get_post_meta( $p->ID, '_mm_title', true ), 'desc' => get_post_meta( $p->ID, '_mm_desc', true ) ),
	);
}

function mmc_ab_city( $p ) {
	$c = mm_city_from_post( $p );
	return array(
		'id' => $p->ID, 'slug' => $c['slug'], 'status' => $p->post_status, 'title' => $p->post_title,
		'urls' => array( 'web' => mm_city_url( $c, 'web' ), 'social' => mm_city_url( $c, 'social' ), 'web_en' => mm_city_url( $c, 'web', 'en' ), 'social_en' => mm_city_url( $c, 'social', 'en' ) ),
		'data' => $c['meta'],
	);
}

add_action( 'wp_abilities_api_init', function () {
	$read = array( 'readonly' => true, 'destructive' => false, 'idempotent' => true );
	$write = array( 'readonly' => false, 'destructive' => false, 'idempotent' => true );
	$meta = function ( $ann ) { return array( 'annotations' => $ann, 'show_in_rest' => true ); };

	wp_register_ability( 'maarsenmedia/get-overview', array(
		'label'       => 'Maarsen Media: overview',
		'description' => 'Returns the plugin settings (without secrets), all pages with their section types and SEO texts, all cities, and the section registry (every section type with its fields). Start here before editing.',
		'category'    => 'maarsenmedia',
		'input_schema'  => array( 'type' => 'object', 'properties' => new stdClass(), 'additionalProperties' => false ),
		'output_schema' => array( 'type' => 'object' ),
		'permission_callback' => 'mmc_ab_can_edit',
		'execute_callback'    => function () {
			$o = get_option( 'mmc_settings', array() );
			unset( $o['gh_token'] );
			$reg = array();
			foreach ( mmc_sections() as $k => $s ) $reg[ $k ] = array( 'label' => $s[0], 'fields' => $s[1] );
			return array(
				'settings' => $o,
				'pages'    => array_map( 'mmc_ab_page_summary', get_posts( array( 'post_type' => 'page', 'post_status' => array( 'publish', 'draft', 'private' ), 'numberposts' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC' ) ) ),
				'cities'   => array_map( 'mmc_ab_city', get_posts( array( 'post_type' => 'mm_city', 'post_status' => array( 'publish', 'draft' ), 'numberposts' => -1, 'orderby' => 'menu_order', 'order' => 'ASC' ) ) ),
				'section_types' => $reg,
				'city_fields'   => mmc_city_schema(),
				'text_tips'     => '*word* = highlighted; {stadt} = city name on city template pages; media fields are {id, url} with an attachment ID.',
			);
		},
		'meta' => $meta( $read ),
	) );

	wp_register_ability( 'maarsenmedia/get-sections', array(
		'label'       => 'Maarsen Media: get page sections',
		'description' => 'Returns the full sections (type + all field data) of one page.',
		'category'    => 'maarsenmedia',
		'input_schema'  => array( 'type' => 'object', 'properties' => array( 'page_id' => array( 'type' => 'integer' ) ), 'required' => array( 'page_id' ), 'additionalProperties' => false ),
		'output_schema' => array( 'type' => 'object' ),
		'permission_callback' => 'mmc_ab_can_edit',
		'execute_callback'    => function ( $in ) {
			$p = get_post( (int) $in['page_id'] );
			if ( ! $p || 'page' !== $p->post_type ) return new WP_Error( 'mmc_not_found', 'Page not found.' );
			return array( 'page' => mmc_ab_page_summary( $p ), 'sections' => mm_get_sections( $p->ID ) );
		},
		'meta' => $meta( $read ),
	) );

	wp_register_ability( 'maarsenmedia/update-sections', array(
		'label'       => 'Maarsen Media: replace page sections',
		'description' => 'Replaces all sections of one page with the given list (read them first with get-sections and send the whole edited list). Unknown section types are dropped, fields are cleaned like in the backend.',
		'category'    => 'maarsenmedia',
		'input_schema'  => array( 'type' => 'object', 'properties' => array(
			'page_id'  => array( 'type' => 'integer' ),
			'sections' => array( 'type' => 'array', 'items' => array( 'type' => 'object', 'properties' => array( 'type' => array( 'type' => 'string' ), 'data' => array( 'type' => 'object' ) ), 'required' => array( 'type' ) ) ),
		), 'required' => array( 'page_id', 'sections' ), 'additionalProperties' => false ),
		'output_schema' => array( 'type' => 'object' ),
		'permission_callback' => function ( $in ) { return current_user_can( 'edit_page', (int) ( $in['page_id'] ?? 0 ) ); },
		'execute_callback'    => function ( $in ) {
			$p = get_post( (int) $in['page_id'] );
			if ( ! $p || 'page' !== $p->post_type ) return new WP_Error( 'mmc_not_found', 'Page not found.' );
			$reg = mmc_sections(); $clean = array();
			foreach ( (array) $in['sections'] as $s ) {
				$t = $s['type'] ?? '';
				if ( isset( $reg[ $t ] ) ) $clean[] = array( 'type' => $t, 'data' => mmc_clean_fields( $reg[ $t ][1], (array) ( $s['data'] ?? array() ) ) );
			}
			update_post_meta( $p->ID, '_mm_sections', $clean );
			wp_update_post( array( 'ID' => $p->ID ) ); // Änderungsdatum, Synchronisation der Sprachversionen
			return array( 'saved' => count( $clean ), 'url' => get_permalink( $p ) );
		},
		'meta' => $meta( $write ),
	) );

	wp_register_ability( 'maarsenmedia/update-seo', array(
		'label'       => 'Maarsen Media: SEO title and description',
		'description' => 'Sets SEO title (max. 60 characters), meta description (max. 155 characters) and noindex for a page or post. Omitted fields stay unchanged.',
		'category'    => 'maarsenmedia',
		'input_schema'  => array( 'type' => 'object', 'properties' => array(
			'post_id' => array( 'type' => 'integer' ), 'title' => array( 'type' => 'string' ), 'description' => array( 'type' => 'string' ), 'noindex' => array( 'type' => 'boolean' ),
		), 'required' => array( 'post_id' ), 'additionalProperties' => false ),
		'output_schema' => array( 'type' => 'object' ),
		'permission_callback' => function ( $in ) { return current_user_can( 'edit_post', (int) ( $in['post_id'] ?? 0 ) ); },
		'execute_callback'    => function ( $in ) {
			$id = (int) $in['post_id'];
			if ( ! get_post( $id ) ) return new WP_Error( 'mmc_not_found', 'Post not found.' );
			if ( isset( $in['title'] ) ) update_post_meta( $id, '_mm_title', sanitize_text_field( $in['title'] ) );
			if ( isset( $in['description'] ) ) update_post_meta( $id, '_mm_desc', sanitize_textarea_field( $in['description'] ) );
			if ( isset( $in['noindex'] ) ) update_post_meta( $id, '_mm_noindex', $in['noindex'] ? '1' : '' );
			return array( 'title' => get_post_meta( $id, '_mm_title', true ), 'description' => get_post_meta( $id, '_mm_desc', true ), 'noindex' => (bool) get_post_meta( $id, '_mm_noindex', true ) );
		},
		'meta' => $meta( $write ),
	) );

	wp_register_ability( 'maarsenmedia/update-city', array(
		'label'       => 'Maarsen Media: update city',
		'description' => 'Updates a city record (by id or slug): merges the given fields (see city_fields in get-overview) and can set status publish or draft. Only published cities have pages.',
		'category'    => 'maarsenmedia',
		'input_schema'  => array( 'type' => 'object', 'properties' => array(
			'id' => array( 'type' => 'integer' ), 'slug' => array( 'type' => 'string' ), 'data' => array( 'type' => 'object' ), 'status' => array( 'type' => 'string', 'enum' => array( 'publish', 'draft' ) ),
		), 'additionalProperties' => false ),
		'output_schema' => array( 'type' => 'object' ),
		'permission_callback' => 'mmc_ab_can_edit',
		'execute_callback'    => function ( $in ) {
			$p = ! empty( $in['id'] ) ? get_post( (int) $in['id'] ) : null;
			if ( ! $p && ! empty( $in['slug'] ) ) {
				$f = get_posts( array( 'post_type' => 'mm_city', 'name' => sanitize_title( $in['slug'] ), 'post_status' => array( 'publish', 'draft' ), 'numberposts' => 1 ) );
				$p = $f ? $f[0] : null;
			}
			if ( ! $p || 'mm_city' !== $p->post_type ) return new WP_Error( 'mmc_not_found', 'City not found.' );
			if ( ! empty( $in['data'] ) ) {
				$schema = array_filter( mmc_city_schema(), function ( $f ) { return 'heading' !== $f[0]; } );
				$cur = get_post_meta( $p->ID, '_mm_city', true );
				$cur = is_array( $cur ) ? $cur : array();
				$merged = array_merge( $cur, array_intersect_key( (array) $in['data'], $schema ) );
				update_post_meta( $p->ID, '_mm_city', mmc_clean_fields( $schema, $merged ) );
			}
			if ( ! empty( $in['status'] ) ) wp_update_post( array( 'ID' => $p->ID, 'post_status' => $in['status'] ) );
			update_option( 'mmc_flush', 1 );
			return mmc_ab_city( get_post( $p->ID ) );
		},
		'meta' => $meta( $write ),
	) );

	wp_register_ability( 'maarsenmedia/update-settings', array(
		'label'       => 'Maarsen Media: update settings',
		'description' => 'Merges the given values into the Maarsen Media settings (company data, core sentence, profiles, buttons, city templates, form e-mail, redirects). Keys see get-overview. The GitHub token cannot be set here.',
		'category'    => 'maarsenmedia',
		'input_schema'  => array( 'type' => 'object', 'properties' => array( 'settings' => array( 'type' => 'object' ) ), 'required' => array( 'settings' ), 'additionalProperties' => false ),
		'output_schema' => array( 'type' => 'object' ),
		'permission_callback' => 'mmc_ab_can_manage',
		'execute_callback'    => function ( $in ) {
			$fields = mmc_settings_fields();
			$cur = get_option( 'mmc_settings', array() );
			foreach ( (array) $in['settings'] as $k => $v ) {
				if ( ! isset( $fields[ $k ] ) || 'gh_token' === $k ) continue;
				$cur[ $k ] = 'textarea' === $fields[ $k ][2] ? sanitize_textarea_field( (string) $v ) : sanitize_text_field( (string) $v );
			}
			update_option( 'mmc_settings', $cur );
			update_option( 'mmc_flush', 1 );
			unset( $cur['gh_token'] );
			return $cur;
		},
		'meta' => $meta( $write ),
	) );

	wp_register_ability( 'maarsenmedia/create-starter-pages', array(
		'label'       => 'Maarsen Media: create starter pages',
		'description' => 'Creates all missing pages with the previous addresses and example sections, sets front page, blog page and city templates. Existing pages are never overwritten. With MM Mehrsprachigkeit active only German pages are created.',
		'category'    => 'maarsenmedia',
		'input_schema'  => array( 'type' => 'object', 'properties' => new stdClass(), 'additionalProperties' => false ),
		'output_schema' => array( 'type' => 'object' ),
		'permission_callback' => 'mmc_ab_can_manage',
		'execute_callback'    => function () {
			return array( 'created' => mmc_create_starter_pages() );
		},
		'meta' => $meta( $write ),
	) );
} );
