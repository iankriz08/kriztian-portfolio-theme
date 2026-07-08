<?php
/**
 * Portfolio project archive.
 *
 * @package KriztianPortfolio
 */

get_header();

$work_categories = get_terms(
	array(
		'taxonomy'   => 'work_category',
		'hide_empty' => false,
		'orderby'    => 'term_order',
	)
);
?>

<main id="primary" class="portfolio-archive">
	<section class="portfolio-archive__hero" aria-labelledby="portfolio-archive-title">
		<div class="portfolio-archive__inner">
			<p class="portfolio-archive__eyebrow"><?php esc_html_e( 'WORK', 'kriztian-portfolio' ); ?></p>
			<h1 id="portfolio-archive-title" class="portfolio-archive__title"><?php esc_html_e( 'Work', 'kriztian-portfolio' ); ?></h1>
			<p class="portfolio-archive__copy">
				<?php esc_html_e( 'Selected projects across websites, landing pages, branding, social media, print, and merchandise graphics.', 'kriztian-portfolio' ); ?>
			</p>

			<?php if ( ! empty( $work_categories ) && ! is_wp_error( $work_categories ) ) : ?>
				<nav class="portfolio-archive__categories" aria-label="<?php esc_attr_e( 'Work categories', 'kriztian-portfolio' ); ?>">
					<?php foreach ( $work_categories as $work_category ) : ?>
						<a href="<?php echo esc_url( get_term_link( $work_category ) ); ?>">
							<?php echo esc_html( $work_category->name ); ?>
						</a>
					<?php endforeach; ?>
				</nav>
			<?php endif; ?>
		</div>
	</section>

	<section class="portfolio-archive__section" aria-label="<?php esc_attr_e( 'Portfolio projects', 'kriztian-portfolio' ); ?>">
		<div class="portfolio-archive__inner">
			<?php if ( have_posts() ) : ?>
				<div class="portfolio-grid">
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
					<h2><?php esc_html_e( 'Projects are being prepared.', 'kriztian-portfolio' ); ?></h2>
					<p><?php esc_html_e( 'New portfolio projects can be added from WordPress Admin and will appear here automatically.', 'kriztian-portfolio' ); ?></p>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
