<?php
$category = is_tax( 'work_category' ) ? get_queried_object() : ( $args['term'] ?? null );
$link = get_permalink();
if ( $category && count( get_the_terms( get_the_ID(), 'work_category' ) ?: array() ) > 1 ) {
	$link = add_query_arg( 'collection', $category->slug, $link );
}
?>
<a class="work-tile" href="<?php echo esc_url( $link ); ?>">
	<span class="work-art"><?php the_post_thumbnail( 'large', array( 'alt' => '', 'sizes' => '(min-width: 1024px) 440px, 100vw' ) ); ?></span>
	<h2><?php the_title(); ?></h2>
	<span class="work-action">View Project <span aria-hidden="true">&rarr;</span></span>
</a>
