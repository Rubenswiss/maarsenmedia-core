<?php if ( ! defined( 'ABSPATH' ) ) exit; if ( empty( $d['items'] ) ) return; ?>
<section class="sec" id="<?php echo esc_attr( $sid ); ?>"><div class="wrap">
	<div data-reveal><?php echo mm_head( $d ); ?></div>
	<div class="refs"><?php foreach ( (array) $d['items'] as $it ) : $u = $it['url'] ?? ''; ?>
		<div data-reveal>
			<?php if ( $u ) echo '<a href="' . esc_url( mm_url( $u ) ) . '" style="text-decoration:none">'; ?>
			<?php echo mm_media( $it['media'] ?? 0, $it['title'] ?? 'Projekt', 'medium_large' ); ?>
			<h3><?php echo esc_html( mm_fill( $it['title'] ?? '' ) ); ?></h3><p><?php echo mm_txt( $it['text'] ?? '' ); ?></p>
			<?php if ( $u ) echo '</a>'; ?>
		</div>
	<?php endforeach; ?></div>
</div></section>
