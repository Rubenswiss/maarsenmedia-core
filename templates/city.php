<?php
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
$tpl = mm_city_template_id();
if ( $tpl && mm_has_sections( $tpl ) ) {
	mm_render_section_list( mm_get_sections( $tpl ) );
} else {
	mm_render_section_list( mm_city_default_sections() );
}
get_footer();
