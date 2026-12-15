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
		$project_title     = get_the_title( $project_id );
		$display_title     = str_replace( '-', '&#8209;', esc_html( $project_title ) );
		$subtitle          = kriztian_portfolio_get_project_field( 'project_subtitle', $project_id );
		$short_description = kriztian_portfolio_get_project_field( 'short_description', $project_id );
		$external_link     = kriztian_portfolio_get_project_field( 'external_link', $project_id );
		$native_gallery    = get_post_meta( $project_id, '_project_gallery_ids', true );
		$case_sections     = kriztian_portfolio_normalize_case_study_sections( get_post_meta( $project_id, '_case_study_sections', true ) );
		$hero_image        = kriztian_portfolio_get_project_field( 'project_hero_image', $project_id );
		$hero_image_id     = is_array( $hero_image ) && ! empty( $hero_image['ID'] ) ? absint( $hero_image['ID'] ) : absint( $hero_image );
		$main_image_id     = $hero_image_id ? $hero_image_id : get_post_thumbnail_id( $project_id );
		$main_image_alt    = $main_image_id ? get_post_meta( $main_image_id, '_wp_attachment_image_alt', true ) : '';
		$project_origin    = kriztian_portfolio_get_project_field( 'project_origin', $project_id );
		$project_industry  = kriztian_portfolio_get_project_field( 'project_industry', $project_id );
		$case_study_level  = kriztian_portfolio_get_project_field( 'case_study_level', $project_id, 'standard_showcase' );
		$is_featured_case  = 'featured_case_study' === $case_study_level;
		$origin_labels     = array(
			'client_project'     => __( 'Client Project', 'kriztian-portfolio' ),
			'portfolio_concept'  => __( 'Portfolio Concept', 'kriztian-portfolio' ),
			'anonymized_project' => __( 'Anonymized Project', 'kriztian-portfolio' ),
			'internal_project'   => __( 'Internal Project', 'kriztian-portfolio' ),
		);
		$origin_label      = isset( $origin_labels[ $project_origin ] ) ? $origin_labels[ $project_origin ] : '';
		$detail_items      = array(
			__( 'Role', 'kriztian-portfolio' )         => kriztian_portfolio_get_project_field( 'project_role', $project_id ),
			__( 'Tools Used', 'kriztian-portfolio' )   => kriztian_portfolio_get_project_field( 'tools_used', $project_id ),
			__( 'Project Year', 'kriztian-portfolio' ) => kriztian_portfolio_get_project_field( 'project_year', $project_id ),
			__( 'Project Type', 'kriztian-portfolio' ) => kriztian_portfolio_get_project_field( 'project_type', $project_id ),
			__( 'Origin', 'kriztian-portfolio' )       => $origin_label,
			__( 'Industry', 'kriztian-portfolio' )     => $project_industry,
		);
		$problem           = kriztian_portfolio_get_project_field( 'project_problem', $project_id );
		$goal              = kriztian_portfolio_get_project_field( 'project_goal', $project_id );
		$solution          = kriztian_portfolio_get_project_field( 'project_solution', $project_id );
		$outcome           = kriztian_portfolio_get_project_field( 'project_outcome', $project_id );
		$case_fields       = array(
			__( 'Problem', 'kriztian-portfolio' )  => $problem,
			__( 'Goal', 'kriztian-portfolio' )     => $goal,
			__( 'Solution', 'kriztian-portfolio' ) => $solution,
			__( 'Outcome', 'kriztian-portfolio' )  => $outcome,
		);
		$work_terms        = get_the_terms( $project_id, 'work_category' );
		$has_details       = (bool) $external_link;
		$gallery_ids       = kriztian_portfolio_normalize_gallery_ids( $native_gallery );
		$has_case_sections = ! empty( $case_sections );
		$lightbox_index    = 0;

		if ( ! $main_image_alt ) {
			$main_image_alt = $project_title;
		}

		foreach ( $detail_items as $detail_value ) {
			if ( $detail_value ) {
				$has_details = true;
				break;
			}
		}

		if ( ! metadata_exists( 'post', $project_id, '_project_gallery_ids' ) ) {
			$gallery_ids = kriztian_portfolio_normalize_gallery_ids( get_post_meta( $project_id, 'project_gallery', true ) );
		}

		$related_args = array(
			'post_type'           => 'portfolio_project',
			'post_status'         => 'publish',
			'posts_per_page'      => 3,
			'no_found_rows'       => true,
			'post__not_in'        => array( $project_id ),
			'ignore_sticky_posts' => true,
		);

		if ( ! empty( $work_terms ) && ! is_wp_error( $work_terms ) ) {
			$related_args['tax_query'] = array(
				array(
					'taxonomy' => 'work_category',
					'field'    => 'term_id',
					'terms'    => wp_list_pluck( $work_terms, 'term_id' ),
				),
			);
		}

		$related_projects = new WP_Query( $related_args );

		if ( ! $related_projects->have_posts() && ! empty( $related_args['tax_query'] ) ) {
			wp_reset_postdata();
			unset( $related_args['tax_query'] );
			$related_projects = new WP_Query( $related_args );
		}
		?>

		<article <?php post_class( $is_featured_case ? 'portfolio-single__article portfolio-single__article--featured' : 'portfolio-single__article' ); ?>>
			<header class="portfolio-single__hero<?php echo $is_featured_case ? ' portfolio-single__hero--featured' : ''; ?>">
				<div class="portfolio-single__inner portfolio-single__hero-grid">
						<div class="portfolio-single__intro">
						<nav class="portfolio-single__eyebrow" aria-label="Breadcrumb">
							<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> / <a href="<?php echo esc_url( get_post_type_archive_link( 'portfolio_project' ) ); ?>">Work</a> / Project
						</nav>
							<h1 class="portfolio-single__title"><?php echo $display_title; ?></h1>

						<?php if ( $subtitle ) : ?>
							<p class="portfolio-single__subtitle"><?php echo esc_html( $subtitle ); ?></p>
						<?php endif; ?>

						<?php if ( $short_description ) : ?>
							<p class="portfolio-single__copy"><?php echo esc_html( $short_description ); ?></p>
						<?php endif; ?>

						<div class="portfolio-single__hero-meta">
							<?php if ( ! empty( $work_terms ) && ! is_wp_error( $work_terms ) ) : ?>
								<ul class="portfolio-single__terms" aria-label="<?php esc_attr_e( 'Work categories', 'kriztian-portfolio' ); ?>">
									<?php foreach ( $work_terms as $work_term ) : ?>
										<li>
											<a href="<?php echo esc_url( get_term_link( $work_term ) ); ?>"><?php echo esc_html( $work_term->name ); ?></a>
										</li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>

							<?php if ( $origin_label ) : ?>
								<span class="portfolio-single__origin-badge"><?php echo esc_html( $origin_label ); ?></span>
							<?php endif; ?>
						</div>
					</div>

					<?php if ( $main_image_id ) : ?>
						<figure class="portfolio-single__featured-image portfolio-single__featured-image--hero">
							<?php
							echo wp_get_attachment_image(
								$main_image_id,
								'large',
								false,
								array(
									'loading'  => 'eager',
									'decoding' => 'async',
									'alt'      => $main_image_alt,
									'sizes'    => '(min-width: 1100px) 48vw, 100vw',
								)
							);
							?>
						</figure>
					<?php endif; ?>
				</div>
			</header>

			<div class="portfolio-single__inner portfolio-single__content-wrap">
				<?php if ( $has_details ) : ?>
					<section class="portfolio-single__details" aria-labelledby="portfolio-details-title">
						<h2 id="portfolio-details-title"><?php esc_html_e( 'Project Details', 'kriztian-portfolio' ); ?></h2>
						<div class="portfolio-single__details-grid">
							<?php foreach ( $detail_items as $label => $field_value ) : ?>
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
					<section class="portfolio-single__overview" aria-labelledby="portfolio-overview-title">
						<h2 id="portfolio-overview-title"><?php esc_html_e( 'Overview', 'kriztian-portfolio' ); ?></h2>
						<div class="portfolio-single__main-content">
							<?php the_content(); ?>
						</div>
					</section>
				<?php endif; ?>

				<?php if ( $has_case_sections ) : ?>
					<section class="portfolio-single__selected-work" aria-labelledby="portfolio-selected-work-title">
						<div class="portfolio-single__selected-work-header">
							<h2 id="portfolio-selected-work-title"><?php esc_html_e( 'Selected Work', 'kriztian-portfolio' ); ?></h2>
						</div>

						<?php foreach ( $case_sections as $section_index => $case_section ) : ?>
							<?php
							$section_title       = $case_section['title'] ? $case_section['title'] : sprintf( __( 'Case Study Section %d', 'kriztian-portfolio' ), $section_index + 1 );
							$section_description = $case_section['description'];
							$section_layout      = $case_section['layout'];
							$section_items       = $case_section['items'];
							$section_id          = 'portfolio-work-section-' . ( $section_index + 1 );
							$layout_class        = 'portfolio-single__work-section--' . sanitize_html_class( str_replace( '_', '-', $section_layout ) );
							$grid_class          = 'portfolio-single__work-grid portfolio-single__work-grid--' . sanitize_html_class( str_replace( '_', '-', $section_layout ) );
							?>
							<article class="portfolio-single__work-section <?php echo esc_attr( $layout_class ); ?>" aria-labelledby="<?php echo esc_attr( $section_id ); ?>">
								<div class="portfolio-single__work-section-header">
									<h3 id="<?php echo esc_attr( $section_id ); ?>"><?php echo esc_html( $section_title ); ?></h3>
									<?php if ( $section_description ) : ?>
										<p><?php echo esc_html( $section_description ); ?></p>
									<?php endif; ?>
								</div>

								<div class="<?php echo esc_attr( $grid_class ); ?>">
									<?php foreach ( $section_items as $item_index => $item ) : ?>
										<?php
										$attachment_id = $item['attachment_id'];
										$image_full    = wp_get_attachment_image_url( $attachment_id, 'large' );
										$image_alt     = get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );
										$item_label    = $item['label'];
										$item_caption  = $item['caption'] ? $item['caption'] : wp_get_attachment_caption( $attachment_id );
										$item_position = $item_index + 1;
										$item_class    = 'portfolio-single__work-item portfolio-single__work-item--' . $item_position;

										if ( 'before_after' === $section_layout && ! $item_label && $item_index < 2 ) {
											$item_label = 0 === $item_index ? __( 'Before', 'kriztian-portfolio' ) : __( 'After', 'kriztian-portfolio' );
										}

										if ( ! $image_alt ) {
											$image_alt = $item_label ? $item_label : $project_title;
										}

										if ( ! $image_full ) {
											continue;
										}
										?>
										<figure class="<?php echo esc_attr( $item_class ); ?>">
											<a
												class="portfolio-single__work-link"
												href="<?php echo esc_url( $image_full ); ?>"
												aria-label="<?php echo esc_attr( sprintf( __( 'Open %1$s image %2$d for %3$s', 'kriztian-portfolio' ), $section_title, $item_position, $project_title ) ); ?>"
												data-case-study-lightbox
												data-case-study-lightbox-index="<?php echo esc_attr( $lightbox_index ); ?>"
												data-case-study-lightbox-label="<?php echo esc_attr( $item_label ); ?>"
												data-case-study-lightbox-caption="<?php echo esc_attr( $item_caption ); ?>"
											>
												<?php
												echo wp_get_attachment_image(
													$attachment_id,
													'large',
													false,
													array(
														'loading'  => 0 === $section_index && 0 === $item_index ? 'eager' : 'lazy',
														'decoding' => 'async',
														'alt'      => $image_alt,
														'sizes'    => '(min-width: 1100px) 900px, (min-width: 700px) 50vw, 100vw',
													)
												);
												?>
											</a>

											<?php if ( $item_label || $item_caption ) : ?>
												<figcaption>
													<?php if ( $item_label ) : ?>
														<strong><?php echo esc_html( $item_label ); ?></strong>
													<?php endif; ?>
													<?php if ( $item_caption ) : ?>
														<span><?php echo esc_html( $item_caption ); ?></span>
													<?php endif; ?>
												</figcaption>
											<?php endif; ?>
										</figure>
										<?php $lightbox_index++; ?>
									<?php endforeach; ?>
								</div>
							</article>
						<?php endforeach; ?>
					</section>
				<?php elseif ( ! empty( $gallery_ids ) ) : ?>
					<section class="portfolio-single__gallery" aria-labelledby="portfolio-gallery-title">
						<h2 id="portfolio-gallery-title"><?php esc_html_e( 'Project Gallery', 'kriztian-portfolio' ); ?></h2>
						<div class="portfolio-single__gallery-grid">
							<?php foreach ( $gallery_ids as $gallery_index => $attachment_id ) : ?>
								<?php
								$gallery_position = $gallery_index + 1;
								$item_modifier    = 1 === $gallery_position % 3 ? ' portfolio-single__gallery-item--wide' : ' portfolio-single__gallery-item--half';
								$image_alt        = get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );
								$image_caption    = wp_get_attachment_caption( $attachment_id );
								$image_full       = wp_get_attachment_image_url( $attachment_id, 'large' );

								if ( ! $image_alt ) {
									$image_alt = $project_title;
								}

								if ( ! $image_full ) {
									continue;
								}
								?>
								<figure class="portfolio-single__gallery-item<?php echo esc_attr( $item_modifier ); ?>">
									<a
										class="portfolio-single__gallery-link"
										href="<?php echo esc_url( $image_full ); ?>"
										aria-label="<?php echo esc_attr( sprintf( __( 'Open gallery image %d for %s', 'kriztian-portfolio' ), $gallery_position, $project_title ) ); ?>"
										data-case-study-lightbox
										data-case-study-lightbox-index="<?php echo esc_attr( $lightbox_index ); ?>"
										data-case-study-lightbox-label=""
										data-case-study-lightbox-caption="<?php echo esc_attr( $image_caption ); ?>"
									>
										<?php
										echo wp_get_attachment_image(
											$attachment_id,
											'large',
											false,
											array(
												'loading'  => 1 === $gallery_position ? 'eager' : 'lazy',
												'decoding' => 'async',
												'alt'      => $image_alt,
												'sizes'    => 0 === strpos( $item_modifier, ' portfolio-single__gallery-item--wide' ) ? '(min-width: 1100px) 1180px, 100vw' : '(min-width: 900px) 50vw, 100vw',
											)
										);
										?>
									</a>

									<?php if ( $image_caption ) : ?>
										<figcaption><?php echo esc_html( $image_caption ); ?></figcaption>
									<?php endif; ?>
								</figure>
								<?php $lightbox_index++; ?>
							<?php endforeach; ?>
						</div>
					</section>
				<?php endif; ?>

				<?php if ( $is_featured_case ) : ?>
					<?php if ( $problem ) : ?>
						<section class="portfolio-single__case-editorial portfolio-single__case-editorial--challenge" aria-labelledby="portfolio-challenge-title">
							<p class="portfolio-single__section-kicker"><?php esc_html_e( 'The Problem', 'kriztian-portfolio' ); ?></p>
							<h2 id="portfolio-challenge-title"><?php esc_html_e( 'The Challenge', 'kriztian-portfolio' ); ?></h2>
							<p><?php echo esc_html( $problem ); ?></p>
						</section>
					<?php endif; ?>

					<?php if ( $goal || $solution ) : ?>
						<section class="portfolio-single__case-pair" aria-label="<?php esc_attr_e( 'Goal and solution', 'kriztian-portfolio' ); ?>">
							<?php if ( $goal ) : ?>
								<article class="portfolio-single__case-editorial">
									<h2><?php esc_html_e( 'Goal', 'kriztian-portfolio' ); ?></h2>
									<p><?php echo esc_html( $goal ); ?></p>
								</article>
							<?php endif; ?>

							<?php if ( $solution ) : ?>
								<article class="portfolio-single__case-editorial">
									<h2><?php esc_html_e( 'Solution', 'kriztian-portfolio' ); ?></h2>
									<p><?php echo esc_html( $solution ); ?></p>
								</article>
							<?php endif; ?>
						</section>
					<?php endif; ?>

					<?php if ( $outcome ) : ?>
						<section class="portfolio-single__case-editorial portfolio-single__case-editorial--outcome" aria-labelledby="portfolio-outcome-title">
							<p class="portfolio-single__section-kicker"><?php esc_html_e( 'Result', 'kriztian-portfolio' ); ?></p>
							<h2 id="portfolio-outcome-title"><?php esc_html_e( 'The Outcome', 'kriztian-portfolio' ); ?></h2>
							<p><?php echo esc_html( $outcome ); ?></p>
						</section>
					<?php endif; ?>
				<?php else : ?>
					<?php foreach ( $case_fields as $label => $field_value ) : ?>
						<?php if ( $field_value ) : ?>
							<section class="portfolio-single__case-section">
								<h2><?php echo esc_html( $label ); ?></h2>
								<p><?php echo esc_html( $field_value ); ?></p>
							</section>
						<?php endif; ?>
					<?php endforeach; ?>
				<?php endif; ?>

				<?php if ( $related_projects->have_posts() ) : ?>
					<section class="portfolio-single__related" aria-labelledby="portfolio-related-title">
						<div class="portfolio-single__related-header">
							<p class="portfolio-single__section-kicker"><?php esc_html_e( 'Keep Exploring', 'kriztian-portfolio' ); ?></p>
							<h2 id="portfolio-related-title"><?php esc_html_e( 'Related projects', 'kriztian-portfolio' ); ?></h2>
						</div>
						<div class="portfolio-grid portfolio-grid--related">
							<?php
							while ( $related_projects->have_posts() ) :
								$related_projects->the_post();
								get_template_part( 'template-parts/portfolio-card' );
							endwhile;
							wp_reset_postdata();
							?>
						</div>
					</section>
				<?php endif; ?>

				<section class="portfolio-single__cta" aria-labelledby="portfolio-cta-title">
					<div>
						<p class="portfolio-single__section-kicker"><?php esc_html_e( 'Have a similar project?', 'kriztian-portfolio' ); ?></p>
						<h2 id="portfolio-cta-title"><?php esc_html_e( 'Let’s create something built around your goals.', 'kriztian-portfolio' ); ?></h2>
					</div>
					<a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">
						<?php esc_html_e( 'Start Your Project', 'kriztian-portfolio' ); ?>
					</a>
				</section>
			</div>

			<?php if ( $has_case_sections || ! empty( $gallery_ids ) ) : ?>
				<div class="case-study-lightbox" data-case-study-lightbox-dialog hidden aria-hidden="true">
					<div class="case-study-lightbox__surface" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Project gallery image preview', 'kriztian-portfolio' ); ?>">
						<button class="case-study-lightbox__close" type="button" data-case-study-lightbox-close aria-label="<?php esc_attr_e( 'Close gallery image', 'kriztian-portfolio' ); ?>">
							<span aria-hidden="true">&times;</span>
						</button>
						<button class="case-study-lightbox__nav case-study-lightbox__nav--prev" type="button" data-case-study-lightbox-prev aria-label="<?php esc_attr_e( 'Previous image', 'kriztian-portfolio' ); ?>">
							<span aria-hidden="true">&larr;</span>
						</button>
						<img class="case-study-lightbox__image" alt="" data-case-study-lightbox-image>
						<button class="case-study-lightbox__nav case-study-lightbox__nav--next" type="button" data-case-study-lightbox-next aria-label="<?php esc_attr_e( 'Next image', 'kriztian-portfolio' ); ?>">
							<span aria-hidden="true">&rarr;</span>
						</button>
						<div class="case-study-lightbox__meta">
							<p class="case-study-lightbox__counter" data-case-study-lightbox-counter></p>
							<p class="case-study-lightbox__label" data-case-study-lightbox-label hidden></p>
							<p class="case-study-lightbox__caption" data-case-study-lightbox-caption hidden></p>
						</div>
					</div>
				</div>
			<?php endif; ?>
		</article>
	<?php endwhile; ?>
</main>

<?php
get_footer();
