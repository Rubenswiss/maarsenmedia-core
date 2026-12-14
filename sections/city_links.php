<?php if ( ! defined( 'ABSPATH' ) ) exit;
$c = mm_ctx(); $others = mm_cities();
if ( ! $others ) return; ?>
<section class="sec" style="padding-top:0" id="<?php echo esc_attr( $sid ); ?>"><div class="wrap">
	<?php if ( ! empty( $d['kicker'] ) ) : ?><span class="kicker"><?php echo esc_html( mm_fill( $d['kicker'] ) ); ?></span><?php endif; ?>
	<div class="chips"><?php foreach ( $others as $o ) {
		if ( ! empty( $c['city']['id'] ) && $o['id'] === $c['city']['id'] ) continue;
		echo '<a href="' . esc_url( mm_city_url( $o, $c['type'] ?? 'web', $c['lang'] ?? 'de' ) ) . '">' . esc_html( 'en' === ( $c['lang'] ?? 'de' ) && $o['name_en'] ? $o['name_en'] : $o['name'] ) . '</a>';
	} ?></div>
</div></section>
