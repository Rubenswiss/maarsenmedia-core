<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<section class="sec" id="<?php echo esc_attr( $sid ); ?>"><div class="wrap split">
	<div data-reveal><?php echo mm_head( $d ); ?><p class="lead"><?php echo mm_txt( $d['text'] ?? '' ); ?></p>
	<?php if ( ! empty( $d['btn_label'] ) ) : ?><button class="btn" type="button" data-gauge-btn="<?php echo esc_attr( $sid ); ?>-g"><?php echo esc_html( mm_fill( $d['btn_label'] ) ); ?></button><?php endif; ?></div>
	<div style="display:grid;place-items:center" data-reveal><div class="gauge" id="<?php echo esc_attr( $sid ); ?>-g" data-value="<?php echo (int) ( $d['value'] ?? 34 ); ?>" style="--v:0"><strong>0</strong></div></div>
</div></section>
