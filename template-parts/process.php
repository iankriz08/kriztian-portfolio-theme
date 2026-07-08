<?php
/**
 * Process section.
 *
 * @package KriztianPortfolio
 */

$process_steps = array(
	array(
		'number'      => '01',
		'title'       => __( 'Discover', 'kriztian-portfolio' ),
		'description' => __( 'I clarify your goals, audience, offer, current brand, and what your business needs most.', 'kriztian-portfolio' ),
	),
	array(
		'number'      => '02',
		'title'       => __( 'Plan', 'kriztian-portfolio' ),
		'description' => __( 'I map out the structure, creative direction, content priorities, and the best way to bring the project to life.', 'kriztian-portfolio' ),
	),
	array(
		'number'      => '03',
		'title'       => __( 'Design', 'kriztian-portfolio' ),
		'description' => __( 'I create clean, strategic visuals that match your brand direction and help your business look more credible.', 'kriztian-portfolio' ),
	),
	array(
		'number'      => '04',
		'title'       => __( 'Build', 'kriztian-portfolio' ),
		'description' => __( 'For website projects, I turn the design into a responsive, working experience with clean structure and usable sections.', 'kriztian-portfolio' ),
	),
	array(
		'number'      => '05',
		'title'       => __( 'Refine', 'kriztian-portfolio' ),
		'description' => __( 'I review, adjust, and polish the details so the final output feels clear, consistent, and ready to use.', 'kriztian-portfolio' ),
	),
	array(
		'number'      => '06',
		'title'       => __( 'Launch & Support', 'kriztian-portfolio' ),
		'description' => __( 'I help prepare the final assets or website for launch, then provide support for updates and future improvements.', 'kriztian-portfolio' ),
	),
);

$process_rows = array_chunk( $process_steps, 3 );
?>

<section id="process" class="process-section" aria-labelledby="process-title">
	<div class="process-section__inner">
		<div class="process-section__header">
			<p class="process-section__eyebrow"><?php esc_html_e( 'PROCESS', 'kriztian-portfolio' ); ?></p>
			<h2 id="process-title" class="process-section__title"><?php esc_html_e( 'A clear creative process from idea to polished execution.', 'kriztian-portfolio' ); ?></h2>
			<p class="process-section__copy">
				<?php esc_html_e( 'Every project starts with understanding your goals, then turning those ideas into clean visuals, strong messaging, and practical creative assets your business can use.', 'kriztian-portfolio' ); ?>
			</p>
		</div>

		<div class="process-section__steps" aria-label="<?php esc_attr_e( 'Creative process steps', 'kriztian-portfolio' ); ?>">
			<?php foreach ( $process_rows as $row ) : ?>
				<div class="process-section__row">
					<div class="process-section__rail" aria-hidden="true">
						<span></span>
						<span></span>
						<span></span>
					</div>

					<div class="process-section__row-grid">
						<?php foreach ( $row as $step ) : ?>
							<article class="process-section__step">
								<span class="process-section__number" aria-hidden="true"><?php echo esc_html( $step['number'] ); ?></span>
								<h3 class="process-section__step-title"><?php echo esc_html( $step['title'] ); ?></h3>
								<p class="process-section__step-copy"><?php echo esc_html( $step['description'] ); ?></p>
							</article>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
