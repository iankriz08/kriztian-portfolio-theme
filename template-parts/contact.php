<?php
/**
 * Contact / Start a Project section.
 *
 * @package KriztianPortfolio
 */

$project_email = 'iankriz08@gmail.com';
?>

<section id="contact" class="contact-section" aria-labelledby="contact-title">
	<div class="contact-section__inner">
		<div class="contact-section__panel">
			<span class="contact-section__glow" aria-hidden="true"></span>

			<div class="contact-section__content">
				<p class="contact-section__eyebrow"><?php esc_html_e( 'START A PROJECT', 'kriztian-portfolio' ); ?></p>
				<h2 id="contact-title" class="contact-section__title"><?php esc_html_e( 'Tell me what you’re building. I’ll help you turn it into a clear, polished creative solution.', 'kriztian-portfolio' ); ?></h2>
				<p class="contact-section__copy">
					<?php esc_html_e( 'Share a few details about your website, brand, design, creative project, or digital system so I can understand what you need and recommend the best next step.', 'kriztian-portfolio' ); ?>
				</p>

				<aside class="contact-section__details" aria-label="<?php esc_attr_e( 'Contact details', 'kriztian-portfolio' ); ?>">
					<div class="contact-section__detail">
						<span class="contact-section__detail-label"><?php esc_html_e( 'Email', 'kriztian-portfolio' ); ?></span>
						<a class="contact-section__detail-link" href="<?php echo esc_url( 'mailto:' . $project_email ); ?>">
							<?php echo esc_html( $project_email ); ?>
						</a>
					</div>

					<div class="contact-section__detail">
						<span class="contact-section__detail-label"><?php esc_html_e( 'WhatsApp', 'kriztian-portfolio' ); ?></span>
						<a class="contact-section__detail-link" href="https://wa.me/639173146983" target="_blank" rel="noopener noreferrer">
							<?php esc_html_e( '+63 917 314 6983', 'kriztian-portfolio' ); ?>
						</a>
					</div>

					<div class="contact-section__detail">
						<span class="contact-section__detail-label"><?php esc_html_e( 'Location', 'kriztian-portfolio' ); ?></span>
						<span class="contact-section__detail-text"><?php esc_html_e( 'Quezon City, Metro Manila, Philippines', 'kriztian-portfolio' ); ?></span>
					</div>
				</aside>
			</div>

			<div class="contact-section__form-card">
				<div class="contact-section__form-header">
					<h3 class="contact-section__form-title"><?php esc_html_e( 'Project Inquiry', 'kriztian-portfolio' ); ?></h3>
					<p class="contact-section__form-copy"><?php esc_html_e( 'Send your project details and I’ll review your inquiry.', 'kriztian-portfolio' ); ?></p>
				</div>

				<?php
				$form = shortcode_exists( 'contact-form-7' ) ? do_shortcode( '[contact-form-7 id="9defb21" title="Portfolio Project Inquiry"]' ) : '';
				if ( false !== strpos( $form, '<form' ) ) {
					echo $form; // Trusted Contact Form 7 markup, including validation and accessibility output.
				} else {
					?>
					<p>The form is unavailable. Please <a href="<?php echo esc_url( 'mailto:' . $project_email ); ?>">email me</a> or <a href="https://wa.me/639173146983">message me on WhatsApp</a>.</p>
					<?php
				}
				?>
			</div>
		</div>
	</div>
</section>
