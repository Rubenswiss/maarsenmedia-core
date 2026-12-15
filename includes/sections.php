<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Baustein-Register. Jeder Baustein = eine Datei in /sections/<typ>.php
 * Feldtypen: text, textarea, rich, media, url, select, number, items
 * Texte: *Wort* = blau markiert. Platzhalter auf Städteseiten: {stadt}
 */
function mmc_sections() {
	$btn = array(
		'btn_label' => array( 'text', 'Button text' ),
		'btn_url'   => array( 'url', 'Button link (e.g. /kontakt/)' ),
	);
	$head = array(
		'kicker' => array( 'text', 'Small line above (kicker)' ),
		'title'  => array( 'text', 'Title (*word* = highlighted)' ),
	);
	return array(
		'start_hero' => array( 'Start: Hero with phones', array_merge( $head, array(
			'lead'       => array( 'textarea', 'Lead text' ),
			'btn_label'  => array( 'text', 'Button 1 text' ),
			'btn_url'    => array( 'url', 'Button 1 link' ),
			'btn2_label' => array( 'text', 'Button 2 text' ),
			'btn2_url'   => array( 'url', 'Button 2 link' ),
			'phones'     => array( 'items', 'Phones (max. 3, video 9:16 or image)', array( 'media' => array( 'media', 'Video or image' ), 'hint' => array( 'text', 'Description (only if empty)' ) ) ),
			'words'      => array( 'textarea', 'Flashlight words (one per line)' ),
		) ) ),
		'hero' => array( 'Hero (text + image)', array_merge( $head, array(
			'lead'  => array( 'textarea', 'Lead text' ),
			'media' => array( 'media', 'Image' ),
		), $btn ) ),
		'city_hero' => array( 'City: Hero (fly-in + brush)', array(
			'kicker' => array( 'text', 'Kicker (e.g. Webdesign {stadt})' ),
			'title'  => array( 'text', 'Title – the city name gets the brush automatically. Use {stadt}' ),
			'lead'   => array( 'textarea', 'Lead text (empty = intro from city)' ),
		) + $btn ),
		'city_text' => array( 'City: local text (from city record)', array(
			'kicker' => array( 'text', 'Kicker' ),
			'title'  => array( 'text', 'Title (use {stadt})' ),
		) ),
		'city_faq' => array( 'City: local FAQ (from city record) + general FAQ', array(
			'title' => array( 'text', 'Title (use {stadt})' ),
			'items' => array( 'items', 'Additional general questions', array( 'q' => array( 'text', 'Question' ), 'a' => array( 'textarea', 'Answer' ) ) ),
		) ),
		'city_links' => array( 'City: links to other cities', array(
			'kicker' => array( 'text', 'Kicker' ),
		) ),
		'cards' => array( 'Cards', array_merge( $head, array(
			'lead'   => array( 'textarea', 'Lead text' ),
			'style'  => array( 'select', 'Style', array( 'light' => 'Light', 'dark' => 'Dark' ) ),
			'images' => array( 'select', 'Images', array( 'yes' => 'With images', 'no' => 'Without images' ) ),
			'items'  => array( 'items', 'Cards', array( 'title' => array( 'text', 'Title' ), 'text' => array( 'textarea', 'Text' ), 'url' => array( 'url', 'Link' ), 'button' => array( 'text', 'Button text' ), 'media' => array( 'media', 'Image' ) ) ),
		) ) ),
		'features' => array( 'Advantages grid', array_merge( $head, array(
			'items' => array( 'items', 'Items', array( 'title' => array( 'text', 'Title' ), 'text' => array( 'textarea', 'Text' ) ) ),
		) ) ),
		'split' => array( 'Text + image', array_merge( $head, array(
			'text'    => array( 'rich', 'Text' ),
			'media'   => array( 'media', 'Image' ),
			'reverse' => array( 'select', 'Image side', array( 'right' => 'Image right', 'left' => 'Image left' ) ),
		), $btn ) ),
		'stack' => array( 'Image stack (3 images)', array_merge( $head, array(
			'items' => array( 'items', 'Images (3)', array( 'media' => array( 'media', 'Image or video' ) ) ),
		) ) ),
		'review' => array( 'Customer quote', array(
			'kicker' => array( 'text', 'Kicker' ),
			'quote'  => array( 'textarea', 'Quote (real customer, with permission)' ),
			'name'   => array( 'text', 'Name, company' ),
		) ),
		'steps' => array( 'Process steps', array_merge( $head, array(
			'items' => array( 'items', 'Steps', array( 'title' => array( 'text', 'Title' ), 'text' => array( 'textarea', 'Text' ) ) ),
		) ) ),
		'refs' => array( 'References', array_merge( $head, array(
			'items' => array( 'items', 'Projects', array( 'media' => array( 'media', 'Image' ), 'title' => array( 'text', 'Project' ), 'text' => array( 'textarea', 'Short text' ), 'url' => array( 'url', 'Link (case study)' ) ) ),
		) ) ),
		'support' => array( 'Support (dark)', array_merge( $head, array(
			'text'  => array( 'textarea', 'Text' ),
			'items' => array( 'items', 'Included', array( 'title' => array( 'text', 'Item' ) ) ),
		) ) ),
		'cta' => array( 'Call to action', array(
			'title' => array( 'text', 'Title' ),
			'text'  => array( 'textarea', 'Text' ),
		) + $btn ),
		'faq' => array( 'FAQ (with Google FAQ data)', array(
			'title' => array( 'text', 'Title' ),
			'items' => array( 'items', 'Questions', array( 'q' => array( 'text', 'Question' ), 'a' => array( 'textarea', 'Answer' ) ) ),
		) ),
		'form' => array( 'Form', array_merge( $head, array(
			'text'    => array( 'textarea', 'Text left' ),
			'subject' => array( 'text', 'E-mail subject (e.g. Contact / Onepager request)' ),
			'fields'  => array( 'items', 'Fields', array(
				'label'    => array( 'text', 'Label' ),
				'type'     => array( 'select', 'Type', array( 'text' => 'Text', 'email' => 'E-mail', 'tel' => 'Phone', 'textarea' => 'Long text', 'select' => 'Dropdown' ) ),
				'options'  => array( 'text', 'Dropdown options (separated by |)' ),
				'required' => array( 'select', 'Required', array( 'no' => 'No', 'yes' => 'Yes' ) ),
			) ),
			'button'  => array( 'text', 'Send button text' ),
			'thanks'  => array( 'textarea', 'Thank-you message' ),
		) ) ),
		'demo_tabs' => array( 'Demo tabs (cross-fade)', array_merge( $head, array(
			'items' => array( 'items', 'Demos', array( 'label' => array( 'text', 'Tab label' ), 'media' => array( 'media', 'Screenshot' ) ) ),
		) ) ),
		'regions' => array( 'Regions list (all published cities)', array_merge( $head, array(
			'lead'   => array( 'textarea', 'Lead text' ),
			'type'   => array( 'select', 'Link to', array( 'web' => 'Webdesign pages', 'social' => 'Social media pages' ) ),
		) ) ),
		'check' => array( 'Visibility check (real website check)', array_merge( $head, array(
			'text'      => array( 'textarea', 'Text' ),
			'btn_label' => array( 'text', 'Button text' ),
			'note'      => array( 'textarea', 'Text under the result' ),
			'cta_label' => array( 'text', 'Button under the result' ),
			'cta_url'   => array( 'url', 'Link of that button' ),
		) ) ),
		'chat' => array( 'ChatGPT demo', array_merge( $head, array(
			'question' => array( 'text', 'Question' ),
			'answer'   => array( 'textarea', 'Answer' ),
		) ) ),
		'posts' => array( 'Latest blog posts', array_merge( $head, array(
			'count'    => array( 'number', 'Number of posts' ),
			'category' => array( 'text', 'Only category (slug, optional)' ),
		) ) ),
		'text' => array( 'Text block', array(
			'title' => array( 'text', 'Title' ),
			'body'  => array( 'rich', 'Text (HTML allowed)' ),
		) ),
		'content' => array( 'WordPress editor content', array() ),
	);
}

/* ---------- Backend: Meta-Box ---------- */
add_action( 'add_meta_boxes', function () {
	add_meta_box( 'mmc-sections', 'Sections (snippets)', 'mmc_sections_box', 'page', 'normal', 'high' );
} );

function mmc_sections_box( $post ) {
	wp_nonce_field( 'mmc_sections', 'mmc_sections_nonce' );
	$data = get_post_meta( $post->ID, '_mm_sections', true );
	$data = is_array( $data ) ? $data : array();
	$reg  = array();
	foreach ( mmc_sections() as $k => $s ) $reg[ $k ] = array( 'label' => $s[0], 'fields' => $s[1] );
	echo '<p class="description">Build the page from sections. Text tips: <code>*word*</code> = highlighted, <code>{stadt}</code> = city name (on city template pages). If no section is added, the normal editor content is shown.</p>';
	echo '<div id="mmc-builder"></div>';
	echo '<textarea name="mmc_sections_json" id="mmc-sections-json" hidden>' . esc_textarea( wp_json_encode( $data ) ) . '</textarea>';
	echo '<script>window.MMC_REG=' . wp_json_encode( $reg ) . ';</script>';
}

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) return;
	wp_enqueue_media();
	wp_enqueue_style( 'mmc-admin', MMC_URL . 'assets/admin.css', array(), MMC_VER );
	wp_enqueue_script( 'mmc-admin', MMC_URL . 'assets/admin.js', array( 'jquery' ), MMC_VER, true );
} );

add_action( 'save_post_page', function ( $id ) {
	if ( ! isset( $_POST['mmc_sections_nonce'] ) || ! wp_verify_nonce( $_POST['mmc_sections_nonce'], 'mmc_sections' ) ) return;
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
	if ( ! current_user_can( 'edit_page', $id ) ) return;
	$raw  = json_decode( wp_unslash( $_POST['mmc_sections_json'] ?? '[]' ), true );
	$clean = array();
	$reg  = mmc_sections();
	if ( is_array( $raw ) ) {
		foreach ( $raw as $sec ) {
			$t = $sec['type'] ?? '';
			if ( ! isset( $reg[ $t ] ) ) continue;
			$clean[] = array( 'type' => $t, 'data' => mmc_clean_fields( $reg[ $t ][1], $sec['data'] ?? array() ) );
		}
	}
	update_post_meta( $id, '_mm_sections', $clean );
} );

function mmc_clean_fields( $fields, $in ) {
	$out = array();
	foreach ( $fields as $k => $f ) {
		$v = $in[ $k ] ?? '';
		switch ( $f[0] ) {
			case 'items':
				$out[ $k ] = array();
				foreach ( (array) $v as $row ) $out[ $k ][] = mmc_clean_fields( $f[2], (array) $row );
				break;
			case 'media':
				$out[ $k ] = array( 'id' => (int) ( $v['id'] ?? 0 ), 'url' => esc_url_raw( $v['url'] ?? '' ) );
				break;
			case 'rich':
				$out[ $k ] = wp_kses_post( (string) $v );
				break;
			case 'textarea':
				$out[ $k ] = sanitize_textarea_field( (string) $v );
				break;
			case 'number':
				$out[ $k ] = (int) $v;
				break;
			case 'url':
				$out[ $k ] = sanitize_text_field( (string) $v );
				break;
			default:
				$out[ $k ] = sanitize_text_field( (string) $v );
		}
	}
	return $out;
}

/* ---------- Frontend ---------- */
function mm_get_sections( $post_id ) {
	$d = get_post_meta( $post_id, '_mm_sections', true );
	return is_array( $d ) ? $d : array();
}
function mm_has_sections( $post_id ) {
	return (bool) mm_get_sections( $post_id );
}
function mm_render_sections( $post_id ) {
	$reg = mmc_sections();
	foreach ( mm_get_sections( $post_id ) as $i => $sec ) {
		if ( ! isset( $reg[ $sec['type'] ] ) ) continue;
		$file = MMC_DIR . 'sections/' . $sec['type'] . '.php';
		if ( ! file_exists( $file ) ) continue;
		$d   = $sec['data'];
		$sid = 'mm-s' . $i;
		include $file;
	}
}

/** Gibt alle FAQ-Einträge einer Seite zurück (für Google FAQ-Daten) */
function mm_collect_faq( $post_id ) {
	$qa = array();
	foreach ( mm_get_sections( $post_id ) as $sec ) {
		if ( in_array( $sec['type'], array( 'faq', 'city_faq' ), true ) ) {
			if ( 'city_faq' === $sec['type'] ) $qa = array_merge( $qa, mm_city_faq_items() );
			foreach ( (array) ( $sec['data']['items'] ?? array() ) as $it ) {
				if ( ! empty( $it['q'] ) && ! empty( $it['a'] ) ) $qa[] = array( 'q' => mm_fill( $it['q'] ), 'a' => mm_fill( $it['a'] ) );
			}
		}
	}
	return $qa;
}

/** Kleiner Helfer für Buttons */
function mm_btn( $label, $url, $class = 'btn' ) {
	if ( ! $label ) return '';
	return '<a class="' . esc_attr( $class ) . '" href="' . esc_url( mm_url( $url ) ) . '">' . esc_html( mm_fill( $label ) ) . '</a>';
}
function mm_head( $d, $tag = 'h2' ) {
	$o = '';
	if ( ! empty( $d['kicker'] ) ) $o .= '<span class="kicker">' . esc_html( mm_fill( $d['kicker'] ) ) . '</span>';
	if ( ! empty( $d['title'] ) ) $o .= '<' . $tag . '>' . mm_txt( $d['title'] ) . '</' . $tag . '>';
	return $o;
}

/* Seiten werden mit Bausteinen gebaut: klassischer Editor, damit die Bausteine direkt sichtbar sind. Blogbeiträge behalten den Block-Editor. */
add_filter( 'use_block_editor_for_post_type', function ( $use, $type ) { return 'page' === $type ? false : $use; }, 10, 2 );
