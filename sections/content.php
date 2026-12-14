<?php if ( ! defined( 'ABSPATH' ) ) exit; $cpost = get_post(); if ( ! $cpost || ! trim( $cpost->post_content ) ) return; ?>
<section class="sec" id="<?php echo esc_attr( $sid ); ?>"><div class="wrap"><div class="prose"><?php echo apply_filters( 'the_content', $cpost->post_content ); ?></div></div></section>
