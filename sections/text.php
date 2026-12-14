<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<section class="sec" id="<?php echo esc_attr( $sid ); ?>"><div class="wrap">
	<?php if ( ! empty( $d['title'] ) ) : ?><h2><?php echo mm_txt( $d['title'] ); ?></h2><?php endif; ?>
	<div class="prose"><?php echo mm_rich( $d['body'] ?? '' ); ?></div>
</div></section>
