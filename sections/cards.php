<?php if ( ! defined( 'ABSPATH' ) ) exit;
$dark = 'dark' === ( $d['style'] ?? 'light' ); $img = 'no' !== ( $d['images'] ?? 'yes' ); ?>
<section class="sec<?php echo $dark ? ' dark' : ''; ?>" id="<?php echo esc_attr( $sid ); ?>"><div class="wrap">
	<div data-reveal><?php echo mm_head( $d ); ?><?php if ( ! empty( $d['lead'] ) ) : ?><p class="lead"><?php echo mm_txt( $d['lead'] ); ?></p><?php endif; ?></div>
	<div class="cards<?php echo $dark ? '' : ' light'; ?>">
	<?php foreach ( (array) ( $d['items'] ?? array() ) as $it ) :
		$tag = ! empty( $it['url'] ) ? 'a href="' . esc_url( mm_url( $it['url'] ) ) . '"' : 'div'; ?>
		<<?php echo $tag; ?> class="card" data-reveal>
			<?php if ( $img ) echo mm_media( $it['media'] ?? 0, $it['title'] ?? '', 'medium_large' ); ?>
			<div class="b"><h3><?php echo mm_txt( $it['title'] ?? '' ); ?></h3><p><?php echo mm_txt( $it['text'] ?? '' ); ?></p>
			<?php if ( ! empty( $it['url'] ) ) : ?><span class="go"><?php echo esc_html( mm_fill( $it['button'] ?? '' ) ?: ( 'en' === mm_lang() ? 'Learn more' : 'Mehr erfahren' ) ); ?></span><?php endif; ?></div>
		</<?php echo ! empty( $it['url'] ) ? 'a' : 'div'; ?>>
	<?php endforeach; ?>
	</div>
</div></section>
