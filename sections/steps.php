<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<section class="sec" id="<?php echo esc_attr( $sid ); ?>"><div class="wrap">
	<div data-reveal><?php echo mm_head( $d ); ?></div>
	<div class="steps"><?php foreach ( (array) ( $d['items'] ?? array() ) as $it ) : ?>
		<div data-reveal><span><h3><?php echo mm_txt( $it['title'] ?? '' ); ?></h3><p><?php echo mm_txt( $it['text'] ?? '' ); ?></p></span></div>
	<?php endforeach; ?></div>
</div></section>
