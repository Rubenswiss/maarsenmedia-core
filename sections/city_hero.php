<?php if ( ! defined( 'ABSPATH' ) ) exit;
$c = mm_ctx();
$city = $c['city'] ?? array();
$name = $city['name'] ?? '{stadt}';
$title = esc_html( mm_fill( $d['title'] ?? 'Webdesign {stadt}' ) );
$title = str_replace( esc_html( $name ), '<span class="brush">' . esc_html( $name ) . '</span>', $title );
$lead = ! empty( $d['lead'] ) ? $d['lead'] : ( $c['intro'] ?? '' );
?>
<section class="city" id="<?php echo esc_attr( $sid ); ?>" style="--c:<?php echo esc_attr( $city['color'] ?? '#00abef' ); ?>"><div class="wrap g">
	<div class="art"><?php echo mm_media( $city['landmark'] ?? 0, 'Wahrzeichen ' . $name . ' (freigestellt, PNG)', 'large', array( 'loading' => 'eager' ) ); ?></div>
	<div class="copy">
		<?php if ( ! empty( $d['kicker'] ) ) : ?><span class="kicker"><?php echo esc_html( mm_fill( $d['kicker'] ) ); ?></span><?php endif; ?>
		<h1><?php echo $title; ?></h1>
		<?php if ( $lead ) : ?><p class="lead"><?php echo mm_txt( $lead ); ?></p><?php endif; ?>
		<?php echo mm_btn( $d['btn_label'] ?? '', $d['btn_url'] ?? '' ); ?>
	</div>
</div></section>
