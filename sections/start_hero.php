<?php if ( ! defined( 'ABSPATH' ) ) exit;
$words = array_filter( array_map( 'trim', explode( "\n", (string) ( $d['words'] ?? '' ) ) ) );
$phones = array_slice( (array) ( $d['phones'] ?? array() ), 0, 3 );
?>
<section class="sh" id="<?php echo esc_attr( $sid ); ?>"><div class="wrap g">
	<div class="tx">
		<?php echo mm_head( $d, 'h1' ); ?>
		<?php if ( ! empty( $d['lead'] ) ) : ?><p class="lead"><?php echo mm_txt( $d['lead'] ); ?></p><?php endif; ?>
		<div class="bt"><?php echo mm_btn( $d['btn_label'] ?? '', $d['btn_url'] ?? '' ) . mm_btn( $d['btn2_label'] ?? '', $d['btn2_url'] ?? '', 'btn ghost' ); ?></div>
	</div>
	<?php if ( $phones ) : ?>
	<div class="phones" aria-hidden="true">
		<?php foreach ( $phones as $i => $p ) : ?>
			<div class="phone p<?php echo (int) $i; ?>"><div class="scr"><?php echo mm_media( $p['media'] ?? 0, $p['hint'] ?? 'Reel 9:16', 'large' ); ?><i class="pg"></i><i class="ui"></i></div></div>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>
</div>
<?php if ( $words ) : ?>
<div class="tick" aria-hidden="true"><i class="dark"></i><div><?php foreach ( $words as $w ) echo '<span>' . esc_html( $w ) . '</span>'; ?></div></div>
<?php endif; ?>
</section>
