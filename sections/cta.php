<?php if ( ! defined( 'ABSPATH' ) ) exit;
$en = 'en' === mm_lang();
$url = ! empty( $d['btn_url'] ) ? $d['btn_url'] : mm_opt( $en ? 'cta_url_en' : 'cta_url', '/kontakt/' );
$label = ! empty( $d['btn_label'] ) ? $d['btn_label'] : mm_opt( $en ? 'cta_label_en' : 'cta_label', 'Projekt anfragen' ); ?>
<section class="sec" id="<?php echo esc_attr( $sid ); ?>"><div class="wrap">
	<a class="cta" href="<?php echo esc_url( mm_url( $url ) ); ?>" data-reveal>
		<h2><?php echo mm_txt( $d['title'] ?? '' ); ?></h2>
		<?php if ( ! empty( $d['text'] ) ) : ?><p><?php echo mm_txt( $d['text'] ); ?></p><?php endif; ?>
		<span class="btn"><?php echo esc_html( mm_fill( $label ) ); ?> →</span>
	</a>
</div></section>
