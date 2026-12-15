<?php
/**
 * Work Category archive.
 *
 * @package KriztianPortfolio
 */

get_header();

$current_term = get_queried_object();
$archive_link = get_post_type_archive_link( 'portfolio_project' );
$project_count = isset( $wp_query->found_posts ) ? (int) $wp_query->found_posts : 0;
$grid_classes  = array( 'portfolio-grid' );

if ( 1 === $project_count ) {
	$grid_classes[] = 'portfolio-grid--single-result';
} elseif ( 2 === $project_count ) {
	$grid_classes[] = 'portfolio-grid--two-results';
}
?>

<main id="primary" class="portfolio-archive portfolio-archive--taxonomy">
	<section class="portfolio-archive__hero" aria-labelledby="portfolio-taxonomy-title">
		<div class="portfolio-archive__inner">
			<nav class="work-path" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> / <a href="<?php echo esc_url( $archive_link ); ?>">Work</a> / <?php single_term_title(); ?></nav>
			<h1 id="portfolio-taxonomy-title" class="portfolio-archive__title"><?php single_term_title(); ?></h1>

			<?php if ( ! empty( $current_term->description ) ) : ?>
				<p class="portfolio-archive__copy"><?php echo esc_html( $current_term->description ); ?></p>
			<?php endif; ?>

			<?php if ( $archive_link ) : ?>
				<a class="portfolio-archive__back-link" href="<?php echo esc_url( $archive_link ); ?>">
					<?php esc_html_e( 'Back to all work', 'kriztian-portfolio' ); ?>
				</a>
			<?php endif; ?>
		</div>
	</section>

	<section class="portfolio-archive__section" aria-label="<?php echo esc_attr( sprintf( __( '%s projects', 'kriztian-portfolio' ), single_term_title( '', false ) ) ); ?>">
		<div class="portfolio-archive__inner">
			<?php if ( have_posts() ) : ?>
				<div class="<?php echo esc_attr( implode( ' ', $grid_classes ) ); ?>">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/portfolio-card' );
					endwhile;
					?>
				</div>

				<?php the_posts_pagination(); ?>
			<?php else : ?>
				<div class="portfolio-empty">
					<h2><?php esc_html_e( 'No projects in this category yet.', 'kriztian-portfolio' ); ?></h2>
					<p><?php esc_html_e( 'Projects assigned to this work category will appear here automatically.', 'kriztian-portfolio' ); ?></p>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
