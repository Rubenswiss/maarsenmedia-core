<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<section class="sec" id="<?php echo esc_attr( $sid ); ?>"><div class="wrap split<?php echo 'left' === ( $d['reverse'] ?? '' ) ? ' rev' : ''; ?>">
	<div data-reveal><?php echo mm_head( $d ); ?><div class="lead"><?php echo mm_rich( $d['text'] ?? '' ); ?></div><?php echo mm_btn( $d['btn_label'] ?? '', $d['btn_url'] ?? '', 'btn ghost' ); ?></div>
	<div data-reveal><?php echo mm_media( $d['media'] ?? 0, $d['title'] ?? '', 'large' ); ?></div>
</div></section>
