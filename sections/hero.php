<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<section class="hero" id="<?php echo esc_attr( $sid ); ?>"><div class="wrap g">
	<div data-reveal>
		<?php echo mm_head( $d, 'h1' ); ?>
		<?php if ( ! empty( $d['lead'] ) ) : ?><p class="lead"><?php echo mm_txt( $d['lead'] ); ?></p><?php endif; ?>
		<?php echo mm_btn( $d['btn_label'] ?? '', $d['btn_url'] ?? '' ); ?>
	</div>
	<div data-reveal><?php echo mm_media( $d['media'] ?? 0, 'Hero-Bild', 'large', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?></div>
</div></section>
