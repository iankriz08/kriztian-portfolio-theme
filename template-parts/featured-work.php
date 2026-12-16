<?php
/**
 * Featured Work section.
 *
 * @package KriztianPortfolio
 */

?>

<section id="work" class="featured-work" aria-labelledby="featured-work-title">
	<div class="featured-work__inner">
		<div class="featured-work__header">
			<h2 id="featured-work-title" class="featured-work__title">Explore My Work</h2>
		</div>

		<?php get_template_part( 'template-parts/work-library' ); ?>
		<?php if ( wp_count_terms( array( 'taxonomy' => 'work_category', 'hide_empty' => true ) ) > 6 ) : ?>
		<p class="work-library-link"><a class="hero-section__button hero-section__button--primary" href="<?php echo esc_url( get_post_type_archive_link( 'portfolio_project' ) ); ?>">View All Work</a></p>
		<?php endif; ?>
	</div>
</section>
