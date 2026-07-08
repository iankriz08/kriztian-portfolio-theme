<?php
/**
 * Portfolio project card.
 *
 * @package KriztianPortfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$project_id        = get_the_ID();
$first_category   = kriztian_portfolio_get_first_work_category( $project_id );
$thumbnail_label  = kriztian_portfolio_get_project_field( 'thumbnail_label', $project_id );
$thumbnail_style  = kriztian_portfolio_get_project_field( 'thumbnail_style', $project_id, 'standard' );
$short_description = kriztian_portfolio_get_project_field( 'short_description', $project_id );

if ( ! $short_description ) {
	$short_description = get_the_excerpt();
}
?>

<article class="portfolio-card">
	<a class="portfolio-card__media-link" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'View project: %s', 'kriztian-portfolio' ), get_the_title() ) ); ?>">
		<div class="portfolio-card__media">
			<?php if ( has_post_thumbnail() ) : ?>
				<?php
				the_post_thumbnail(
					'large',
					array(
						'class'    => 'portfolio-card__image',
						'loading'  => 'lazy',
						'decoding' => 'async',
					)
				);
				?>
			<?php else : ?>
				<div class="portfolio-card__placeholder portfolio-card__placeholder--<?php echo esc_attr( sanitize_html_class( $thumbnail_style ) ); ?>" aria-hidden="true">
					<span class="portfolio-card__placeholder-line"></span>
					<span class="portfolio-card__placeholder-panel portfolio-card__placeholder-panel--primary"></span>
					<span class="portfolio-card__placeholder-panel portfolio-card__placeholder-panel--secondary"></span>
					<span class="portfolio-card__placeholder-dot"></span>
				</div>
			<?php endif; ?>
		</div>
	</a>

	<div class="portfolio-card__body">
		<div class="portfolio-card__meta">
			<?php if ( $first_category ) : ?>
				<a class="portfolio-card__category" href="<?php echo esc_url( get_term_link( $first_category ) ); ?>">
					<?php echo esc_html( $first_category->name ); ?>
				</a>
			<?php endif; ?>

			<?php if ( $thumbnail_label ) : ?>
				<span class="portfolio-card__label"><?php echo esc_html( $thumbnail_label ); ?></span>
			<?php endif; ?>
		</div>

		<h2 class="portfolio-card__title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h2>

		<?php if ( $short_description ) : ?>
			<p class="portfolio-card__description"><?php echo esc_html( wp_trim_words( $short_description, 24 ) ); ?></p>
		<?php endif; ?>

		<a class="portfolio-card__link" href="<?php the_permalink(); ?>">
			<?php esc_html_e( 'View Project', 'kriztian-portfolio' ); ?>
		</a>
	</div>
</article>
