<?php if ( ! defined( 'ABSPATH' ) ) exit; $items = (array) ( $d['items'] ?? array() ); if ( ! $items ) return; ?>
<section class="sec" id="<?php echo esc_attr( $sid ); ?>" data-tabs><div class="wrap">
	<div data-reveal><?php echo mm_head( $d ); ?></div>
	<div class="tabs"><?php foreach ( $items as $i => $it ) echo '<button type="button"' . ( $i ? '' : ' class="on"' ) . '>' . esc_html( mm_fill( $it['label'] ?? '' ) ) . '</button>'; ?></div>
	<div class="slider"><?php foreach ( $items as $i => $it ) echo str_replace( 'class="media"', 'class="media' . ( $i ? '' : ' on' ) . '"', str_replace( 'class="ph"', 'class="ph' . ( $i ? '' : ' on' ) . '"', mm_media( $it['media'] ?? 0, $it['label'] ?? 'Demo', 'large' ) ) ); ?></div>
</div></section>
