<?php
/**
 * Testimonials section.
 *
 * @package KriztianPortfolio
 */

$testimonials = array(
	array(
		'quote'        => __( 'I highly recommend Kriztian for any Web Development and Graphic Design projects! His skill and insight are readily apparent and his ability to deliver quality work exceeds expectations every time.', 'kriztian-portfolio' ),
		'name'         => __( 'Bob Herring', 'kriztian-portfolio' ),
		'role_company' => __( 'Responsive Design Studio', 'kriztian-portfolio' ),
		'photo'        => 'bob-herring.jpg',
	),
	array(
		'quote'        => __( 'Kriztian\'s exceptional technical skills and design insights transformed our digital platform. He approaches every development task with precision, making sure our site runs smoothly.', 'kriztian-portfolio' ),
		'name'         => __( 'Annette Tonkin', 'kriztian-portfolio' ),
		'role_company' => __( 'Thinking Physio', 'kriztian-portfolio' ),
		'photo'        => 'annette-tonkin.jpg',
	),
	array(
		'quote'        => __( 'He was responsible for making updates and changes to our website and creating video intros. He used his own creativity and was very helpful. Kriztian’s work was great.', 'kriztian-portfolio' ),
		'name'         => __( 'Nicolene Steward', 'kriztian-portfolio' ),
		'role_company' => __( 'Let\'s Revamp', 'kriztian-portfolio' ),
		'photo'        => 'nicolene-steward.jpg',
	),
	array(
		'quote'        => __( 'Kriztian is an amazing teammate. He is a quick learner and gets the job done fast. He is a wizard at building and fixing website technical issues. I highly recommend Kriztian if you have any website technical needs.', 'kriztian-portfolio' ),
		'name'         => __( 'Jay Jackson', 'kriztian-portfolio' ),
		'role_company' => __( 'President & Founder @ The Genii Group', 'kriztian-portfolio' ),
		'photo'        => 'jay-jackson.jpg',
	),
);
?>

<section id="testimonials" class="testimonials-section" aria-labelledby="testimonials-title">
	<div class="testimonials-section__inner">
		<div class="testimonials-section__header">
			<p class="testimonials-section__eyebrow"><?php esc_html_e( 'CLIENT TESTIMONIALS', 'kriztian-portfolio' ); ?></p>
			<h2 id="testimonials-title" class="testimonials-section__title"><?php esc_html_e( 'Trusted by clients for web design, creative work, and reliable execution.', 'kriztian-portfolio' ); ?></h2>
			<p class="testimonials-section__copy">
				<?php esc_html_e( 'Real feedback from clients I have supported through website updates, digital design, creative production, and development work.', 'kriztian-portfolio' ); ?>
			</p>
		</div>

		<div class="testimonials-section__grid" aria-label="<?php esc_attr_e( 'Client testimonials', 'kriztian-portfolio' ); ?>">
			<?php foreach ( $testimonials as $testimonial ) : ?>
				<article class="testimonials-section__card">
					<span class="testimonials-section__quote-mark" aria-hidden="true">
						<svg viewBox="0 0 24 24" focusable="false" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
							<path d="M9 7H5.8C4.8 7 4 7.8 4 8.8V12c0 2.8 1.3 4.6 4 5.5"></path>
							<path d="M20 7h-3.2c-1 0-1.8.8-1.8 1.8V12c0 2.8 1.3 4.6 4 5.5"></path>
						</svg>
					</span>

					<blockquote class="testimonials-section__quote">
						<p><?php echo esc_html( $testimonial['quote'] ); ?></p>
					</blockquote>

					<footer class="testimonials-section__footer">
						<img
							class="testimonials-section__avatar"
							src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/testimonials/' . $testimonial['photo'] ); ?>"
							alt="<?php echo esc_attr( $testimonial['name'] ); ?>"
							width="64"
							height="64"
							loading="lazy"
							decoding="async"
						>
						<cite class="testimonials-section__cite">
							<span class="testimonials-section__name"><?php echo esc_html( $testimonial['name'] ); ?></span>
							<span class="testimonials-section__company"><?php echo esc_html( $testimonial['role_company'] ); ?></span>
						</cite>
					</footer>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
