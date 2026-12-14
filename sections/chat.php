<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<section class="sec" style="background:var(--surface)" id="<?php echo esc_attr( $sid ); ?>"><div class="wrap">
	<div data-reveal><?php echo mm_head( $d ); ?></div>
	<div class="chat" style="margin-top:30px" data-reveal>
		<div class="u"><?php echo esc_html( mm_fill( $d['question'] ?? '' ) ); ?></div>
		<div class="k" style="animation-delay:.6s"><?php echo esc_html( mm_fill( $d['answer'] ?? '' ) ); ?></div>
	</div>
</div></section>
