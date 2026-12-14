<?php if ( ! defined( 'ABSPATH' ) ) exit; if ( empty( $d['items'] ) ) return; ?>
<section class="sec" id="<?php echo esc_attr( $sid ); ?>"><div class="wrap">
	<?php if ( ! empty( $d['title'] ) ) : ?><h2 data-reveal><?php echo mm_txt( $d['title'] ); ?></h2><?php endif; ?>
	<div class="faq"><?php foreach ( (array) $d['items'] as $it ) : if ( empty( $it['q'] ) ) continue; ?>
		<div class="q"><button type="button" aria-expanded="false"><?php echo esc_html( mm_fill( $it['q'] ) ); ?></button><div class="a"><div><p><?php echo mm_txt( $it['a'] ?? '' ); ?></p></div></div></div>
	<?php endforeach; ?></div>
</div></section>
