<?php if ( ! defined( 'ABSPATH' ) ) exit; $items = array_slice( (array) ( $d['items'] ?? array() ), 0, 3 ); ?>
<section class="sec" style="background:var(--surface)" id="<?php echo esc_attr( $sid ); ?>"><div class="wrap">
	<div data-reveal style="text-align:center"><?php echo mm_head( $d ); ?></div>
	<div class="stack3" data-reveal><?php foreach ( $items as $it ) echo mm_media( $it['media'] ?? 0, 'Mockup', 'medium_large' ); ?></div>
</div></section>
