<?php if ( ! defined( 'ABSPATH' ) ) exit; if ( empty( $d['quote'] ) ) return; ?>
<section class="sec" style="background:var(--surface)" id="<?php echo esc_attr( $sid ); ?>"><div class="wrap">
	<?php if ( ! empty( $d['kicker'] ) ) : ?><span class="kicker"><?php echo esc_html( mm_fill( $d['kicker'] ) ); ?></span><?php endif; ?>
	<blockquote class="quote" data-reveal style="margin:0"><?php echo mm_txt( $d['quote'] ); ?></blockquote>
	<?php if ( ! empty( $d['name'] ) ) : ?><p style="color:var(--muted);margin-top:16px"><?php echo esc_html( mm_fill( $d['name'] ) ); ?></p><?php endif; ?>
</div></section>
