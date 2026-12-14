<?php if ( ! defined( 'ABSPATH' ) ) exit;
$c = mm_ctx(); if ( empty( $c['text'] ) ) return; ?>
<section class="sec" id="<?php echo esc_attr( $sid ); ?>"><div class="wrap split">
	<div data-reveal><?php echo mm_head( $d ); ?></div>
	<div class="prose" data-reveal><?php echo mm_rich( $c['text'] ); ?></div>
</div></section>
