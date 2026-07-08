<?php
/**
 * Single portfolio project template.
 *
 * @package KriztianPortfolio
 */

get_header();
?>

<main id="primary" class="portfolio-single">
	<?php
	while ( have_posts() ) :
		the_post();

		$project_id        = get_the_ID();
		$subtitle          = kriztian_portfolio_get_project_field( 'project_subtitle', $project_id );
		$short_description = kriztian_portfolio_get_project_field( 'short_description', $project_id );
		$external_link     = kriztian_portfolio_get_project_field( 'external_link', $project_id );
		$gallery           = kriztian_portfolio_get_project_field( 'project_gallery', $project_id, array() );
		$detail_fields     = array(
			__( 'Role', 'kriztian-portfolio' )         => 'project_role',
			__( 'Tools Used', 'kriztian-portfolio' )   => 'tools_used',
			__( 'Project Year', 'kriztian-portfolio' ) => 'project_year',
			__( 'Project Type', 'kriztian-portfolio' ) => 'project_type',
		);
		$case_fields       = array(
			__( 'Problem', 'kriztian-portfolio' )  => 'project_problem',
			__( 'Goal', 'kriztian-portfolio' )     => 'project_goal',
			__( 'Solution', 'kriztian-portfolio' ) => 'project_solution',
			__( 'Outcome', 'kriztian-portfolio' )  => 'project_outcome',
		);
		$work_terms        = get_the_terms( $project_id, 'work_category' );
		$has_details       = (bool) $external_link;

		foreach ( $detail_fields as $field_name ) {
			if ( kriztian_portfolio_get_project_field( $field_name, $project_id ) ) {
				$has_details = true;
				break;
			}
		}
		?>

		<article <?php post_class( 'portfolio-single__article' ); ?>>
			<header class="portfolio-single__hero">
				<div class="portfolio-single__inner">
					<p class="portfolio-single__eyebrow"><?php esc_html_e( 'PORTFOLIO PROJECT', 'kriztian-portfolio' ); ?></p>
					<h1 class="portfolio-single__title"><?php the_title(); ?></h1>

					<?php if ( $subtitle ) : ?>
						<p class="portfolio-single__subtitle"><?php echo esc_html( $subtitle ); ?></p>
					<?php endif; ?>

					<?php if ( $short_description ) : ?>
						<p class="portfolio-single__copy"><?php echo esc_html( $short_description ); ?></p>
					<?php endif; ?>

					<?php if ( ! empty( $work_terms ) && ! is_wp_error( $work_terms ) ) : ?>
						<ul class="portfolio-single__terms" aria-label="<?php esc_attr_e( 'Work categories', 'kriztian-portfolio' ); ?>">
							<?php foreach ( $work_terms as $work_term ) : ?>
								<li>
									<a href="<?php echo esc_url( get_term_link( $work_term ) ); ?>"><?php echo esc_html( $work_term->name ); ?></a>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
			</header>

			<div class="portfolio-single__inner portfolio-single__content-wrap">
				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="portfolio-single__featured-image">
						<?php
						the_post_thumbnail(
							'large',
							array(
								'loading'  => 'eager',
								'decoding' => 'async',
							)
						);
						?>
					</figure>
				<?php endif; ?>

				<?php if ( $has_details ) : ?>
					<section class="portfolio-single__details" aria-labelledby="portfolio-details-title">
						<h2 id="portfolio-details-title"><?php esc_html_e( 'Project Details', 'kriztian-portfolio' ); ?></h2>
						<div class="portfolio-single__details-grid">
							<?php foreach ( $detail_fields as $label => $field_name ) : ?>
								<?php $field_value = kriztian_portfolio_get_project_field( $field_name, $project_id ); ?>
								<?php if ( $field_value ) : ?>
									<div class="portfolio-single__detail">
										<span><?php echo esc_html( $label ); ?></span>
										<strong><?php echo esc_html( $field_value ); ?></strong>
									</div>
								<?php endif; ?>
							<?php endforeach; ?>

							<?php if ( $external_link ) : ?>
								<div class="portfolio-single__detail">
									<span><?php esc_html_e( 'External Link', 'kriztian-portfolio' ); ?></span>
									<a href="<?php echo esc_url( $external_link ); ?>" target="_blank" rel="noopener noreferrer">
										<?php esc_html_e( 'Visit Project', 'kriztian-portfolio' ); ?>
									</a>
								</div>
							<?php endif; ?>
						</div>
					</section>
				<?php endif; ?>

				<?php if ( get_the_content() ) : ?>
					<section class="portfolio-single__main-content">
						<?php the_content(); ?>
					</section>
				<?php endif; ?>

				<?php if ( ! empty( $gallery ) && is_array( $gallery ) ) : ?>
					<section class="portfolio-single__gallery" aria-labelledby="portfolio-gallery-title">
						<h2 id="portfolio-gallery-title"><?php esc_html_e( 'Project Gallery', 'kriztian-portfolio' ); ?></h2>
						<div class="portfolio-single__gallery-grid">
							<?php foreach ( $gallery as $gallery_item ) : ?>
								<?php
								$attachment_id = is_array( $gallery_item ) && ! empty( $gallery_item['ID'] ) ? absint( $gallery_item['ID'] ) : absint( $gallery_item );
								if ( ! $attachment_id ) {
									continue;
								}
								?>
								<figure class="portfolio-single__gallery-item">
									<?php echo wp_get_attachment_image( $attachment_id, 'large', false, array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
								</figure>
							<?php endforeach; ?>
						</div>
					</section>
				<?php endif; ?>

				<?php foreach ( $case_fields as $label => $field_name ) : ?>
					<?php $field_value = kriztian_portfolio_get_project_field( $field_name, $project_id ); ?>
					<?php if ( $field_value ) : ?>
						<section class="portfolio-single__case-section">
							<h2><?php echo esc_html( $label ); ?></h2>
							<p><?php echo esc_html( $field_value ); ?></p>
						</section>
					<?php endif; ?>
				<?php endforeach; ?>

				<section class="portfolio-single__cta" aria-labelledby="portfolio-cta-title">
					<h2 id="portfolio-cta-title"><?php esc_html_e( 'Start a similar project', 'kriztian-portfolio' ); ?></h2>
					<a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">
						<?php esc_html_e( 'Start a similar project', 'kriztian-portfolio' ); ?>
					</a>
				</section>
			</div>
		</article>
	<?php endwhile; ?>
</main>

<?php
get_footer();
