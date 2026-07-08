<?php
/**
 * Featured Work section.
 *
 * @package KriztianPortfolio
 */

$featured_work_categories = function_exists( 'kriztian_get_work_categories_for_homepage' ) ? kriztian_get_work_categories_for_homepage() : array();
?>

<section id="work" class="featured-work" aria-labelledby="featured-work-title">
	<div class="featured-work__inner">
		<div class="featured-work__header">
			<p class="featured-work__eyebrow"><?php esc_html_e( 'FEATURED WORK', 'kriztian-portfolio' ); ?></p>
			<h2 id="featured-work-title" class="featured-work__title"><?php esc_html_e( 'Selected creative work, organized by category.', 'kriztian-portfolio' ); ?></h2>
			<p class="featured-work__copy">
				<?php esc_html_e( 'Explore websites, landing pages, branding, social media creatives, print layouts, and apparel graphics through focused portfolio categories.', 'kriztian-portfolio' ); ?>
			</p>
		</div>

		<?php if ( ! empty( $featured_work_categories ) ) : ?>
			<div class="featured-work__grid" aria-label="<?php esc_attr_e( 'Featured work categories', 'kriztian-portfolio' ); ?>">
				<?php foreach ( $featured_work_categories as $category ) : ?>
					<?php
					$term              = $category['term'];
					$category_link     = $category['archive_link'];
					$featured_image    = $category['featured_image'];
					$attachment_id     = 0;
					$placeholder_text  = strtoupper( substr( $term->name, 0, 2 ) );
					$project_count     = absint( $category['project_count'] );
					$project_count_text = sprintf(
						/* translators: %d: number of projects */
						_n( '%d Project', '%d Projects', $project_count, 'kriztian-portfolio' ),
						$project_count
					);

					if ( is_array( $featured_image ) && ! empty( $featured_image['ID'] ) ) {
						$attachment_id = absint( $featured_image['ID'] );
					} elseif ( is_numeric( $featured_image ) ) {
						$attachment_id = absint( $featured_image );
					}
					?>

					<article class="featured-work__card">
						<a class="featured-work__card-link" href="<?php echo esc_url( $category_link ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'View %s work', 'kriztian-portfolio' ), $term->name ) ); ?>">
							<div class="featured-work__visual featured-work__visual--dynamic">
								<?php if ( $attachment_id ) : ?>
									<?php
									echo wp_get_attachment_image(
										$attachment_id,
										'large',
										false,
										array(
											'class'    => 'featured-work__image',
											'alt'      => $term->name,
											'loading'  => 'lazy',
											'decoding' => 'async',
										)
									);
									?>
								<?php else : ?>
									<div class="featured-work__placeholder" aria-hidden="true">
										<span class="featured-work__placeholder-initials"><?php echo esc_html( $placeholder_text ); ?></span>
										<span class="featured-work__placeholder-line"></span>
										<span class="featured-work__placeholder-panel featured-work__placeholder-panel--primary"></span>
										<span class="featured-work__placeholder-panel featured-work__placeholder-panel--secondary"></span>
									</div>
								<?php endif; ?>
							</div>

							<div class="featured-work__body">
								<p class="featured-work__category"><?php echo esc_html( $category['card_label'] ); ?></p>
								<h3 class="featured-work__card-title"><?php echo esc_html( $term->name ); ?></h3>
								<p class="featured-work__description"><?php echo esc_html( $category['description'] ); ?></p>

								<div class="featured-work__meta">
									<span class="featured-work__count"><?php echo esc_html( $project_count_text ); ?></span>
									<span class="featured-work__cta"><?php echo esc_html( $category['cta_label'] ); ?></span>
								</div>
							</div>
						</a>
					</article>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<div class="featured-work__empty">
				<p><?php esc_html_e( 'Portfolio categories are being prepared.', 'kriztian-portfolio' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</section>
