<?php if ( ! defined( 'ABSPATH' ) ) exit;
$type = $d['type'] ?? 'web'; $lang = mm_lang(); $cities = mm_cities(); ?>
<section class="sec" id="<?php echo esc_attr( $sid ); ?>"><div class="wrap">
	<div data-reveal><?php echo mm_head( $d, 'h1' ); ?><?php if ( ! empty( $d['lead'] ) ) : ?><p class="lead"><?php echo mm_txt( $d['lead'] ); ?></p><?php endif; ?>
	<input class="search" id="rsearch" placeholder="<?php echo 'en' === $lang ? 'Search city …' : 'Stadt suchen …'; ?>" aria-label="<?php echo 'en' === $lang ? 'Search city' : 'Stadt suchen'; ?>"></div>
	<div class="regions" id="rlist"><?php foreach ( $cities as $c ) : $n = 'en' === $lang && $c['name_en'] ? $c['name_en'] : $c['name']; ?>
		<a href="<?php echo esc_url( mm_city_url( $c, $type, $lang ) ); ?>" data-n="<?php echo esc_attr( $n ); ?>" data-reveal>
			<?php echo mm_media( $c['photo'] ?: $c['landmark'], $n, 'medium' ); ?>
			<span><?php echo esc_html( ( 'social' === $type ? ( 'en' === $lang ? 'Social media agency ' : 'Social Media Agentur ' ) : ( 'en' === $lang ? 'Web design ' : 'Webdesign ' ) ) . $n ); ?></span>
		</a>
	<?php endforeach; ?></div>
</div></section>
