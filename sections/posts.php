<?php if ( ! defined( 'ABSPATH' ) ) exit;
$args = array( 'posts_per_page' => max( 1, (int) ( $d['count'] ?? 3 ) ), 'ignore_sticky_posts' => true );
if ( ! empty( $d['category'] ) ) $args['category_name'] = $d['category'];
$args = array_merge( $args, mm_lang_query_args() );
$q = new WP_Query( $args ); if ( ! $q->have_posts() ) return; ?>
<section class="sec" id="<?php echo esc_attr( $sid ); ?>"><div class="wrap">
	<div data-reveal><?php echo mm_head( $d ); ?></div>
	<div class="posts"><?php while ( $q->have_posts() ) : $q->the_post(); ?>
		<a href="<?php the_permalink(); ?>" data-reveal>
			<div class="media"><?php if ( has_post_thumbnail() ) the_post_thumbnail( 'medium_large' ); ?></div>
			<small><?php $cat = get_the_category(); echo $cat ? esc_html( $cat[0]->name ) : ''; ?></small>
			<h3><?php the_title(); ?></h3><p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
		</a>
	<?php endwhile; wp_reset_postdata(); ?></div>
</div></section>
