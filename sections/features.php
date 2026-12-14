<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<section class="sec" id="<?php echo esc_attr( $sid ); ?>"><div class="wrap">
	<div data-reveal><?php echo mm_head( $d ); ?></div>
	<div class="feat" data-reveal><?php foreach ( (array) ( $d['items'] ?? array() ) as $it ) : $t = mm_fill( $it['title'] ?? '' ); ?>
		<div><i><?php echo esc_html( mb_substr( $t, 0, 1 ) ); ?></i><h3><?php echo esc_html( $t ); ?></h3><p><?php echo mm_txt( $it['text'] ?? '' ); ?></p></div>
	<?php endforeach; ?></div>
</div></section>
