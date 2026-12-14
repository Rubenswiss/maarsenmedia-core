<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<section class="sec dark" id="<?php echo esc_attr( $sid ); ?>"><div class="wrap split">
	<div data-reveal><?php echo mm_head( $d ); ?><p class="lead"><?php echo mm_txt( $d['text'] ?? '' ); ?></p></div>
	<div class="feat" style="margin:0" data-reveal><?php foreach ( (array) ( $d['items'] ?? array() ) as $it ) : ?>
		<div style="background:#0d0f12;color:#fff"><h3 style="font-size:17px;margin:0"><?php echo esc_html( mm_fill( $it['title'] ?? '' ) ); ?></h3></div>
	<?php endforeach; ?></div>
</div></section>
