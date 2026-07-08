<?php
/**
 * Hero section.
 *
 * @package KriztianPortfolio
 */

$hero_image_src = kriztian_portfolio_asset_uri( 'assets/images/hero-kriztian-beltran.png' );
?>

<section class="hero-section" aria-labelledby="hero-title">
	<div class="hero-section__inner">
		<div class="hero-section__content">
			<p class="hero-section__eyebrow"><?php esc_html_e( 'CREATIVE BUSINESS PARTNER', 'kriztian-portfolio' ); ?></p>

			<p class="hero-section__role-line" aria-label="<?php esc_attr_e( 'I am a Web Designer, Graphic Designer, WordPress Developer, and Creative Systems Builder', 'kriztian-portfolio' ); ?>">
				<span class="hero-section__role-prefix" aria-hidden="true"><?php esc_html_e( 'I am a', 'kriztian-portfolio' ); ?></span>
				<span class="hero-section__role-viewport" aria-hidden="true">
					<span class="hero-section__role-item"><?php esc_html_e( 'Web Designer', 'kriztian-portfolio' ); ?></span>
					<span class="hero-section__role-item"><?php esc_html_e( 'Graphic Designer', 'kriztian-portfolio' ); ?></span>
					<span class="hero-section__role-item"><?php esc_html_e( 'WordPress Developer', 'kriztian-portfolio' ); ?></span>
					<span class="hero-section__role-item"><?php esc_html_e( 'Creative Systems Builder', 'kriztian-portfolio' ); ?></span>
				</span>
			</p>

			<h1 id="hero-title" class="hero-section__title">
				<?php esc_html_e( 'Helping Businesses Grow Through', 'kriztian-portfolio' ); ?>
				<span class="hero-section__title-emphasis"><?php esc_html_e( 'Websites', 'kriztian-portfolio' ); ?></span><?php esc_html_e( ',', 'kriztian-portfolio' ); ?>
				<span class="hero-section__title-emphasis"><?php esc_html_e( 'Branding', 'kriztian-portfolio' ); ?></span>
				<?php esc_html_e( '&', 'kriztian-portfolio' ); ?>
				<span class="hero-section__title-emphasis"><?php esc_html_e( 'Creative Solutions', 'kriztian-portfolio' ); ?></span>
			</h1>

			<p class="hero-section__copy">
				<?php esc_html_e( 'I help businesses build a stronger online presence through strategic websites, UI/UX, digital marketing, branding, and print-ready creative work.', 'kriztian-portfolio' ); ?>
			</p>

			<div class="hero-section__actions" aria-label="<?php esc_attr_e( 'Hero calls to action', 'kriztian-portfolio' ); ?>">
				<a class="hero-section__button hero-section__button--primary" href="#contact">
					<?php esc_html_e( 'Start a Project', 'kriztian-portfolio' ); ?>
					<span aria-hidden="true">→</span>
				</a>

				<a class="hero-section__button hero-section__button--secondary" href="#work">
					<?php esc_html_e( 'View Work', 'kriztian-portfolio' ); ?>
					<span aria-hidden="true">→</span>
				</a>
			</div>

			<div class="hero-section__trust-grid" aria-label="<?php esc_attr_e( 'Experience and service highlights', 'kriztian-portfolio' ); ?>">
				<div class="hero-section__trust-item">
					<span class="hero-section__trust-icon" aria-hidden="true">
						<svg class="hero-section__trust-svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
							<circle cx="12" cy="8" r="4"></circle>
							<path d="M8.5 12.5 7 21l5-3 5 3-1.5-8.5"></path>
							<path d="M10.5 8l1 1 2-2"></path>
						</svg>
					</span>
					<span class="hero-section__trust-value"><?php esc_html_e( '5+', 'kriztian-portfolio' ); ?></span>
					<span class="hero-section__trust-label"><?php esc_html_e( 'Years Experience', 'kriztian-portfolio' ); ?></span>
				</div>

				<div class="hero-section__trust-item">
					<span class="hero-section__trust-icon" aria-hidden="true">
						<svg class="hero-section__trust-svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
							<rect x="3" y="5" width="18" height="12" rx="2"></rect>
							<path d="M3 9h18"></path>
							<path d="M8 21h8"></path>
							<path d="M12 17v4"></path>
						</svg>
					</span>
					<span class="hero-section__trust-value"><?php esc_html_e( 'Websites', 'kriztian-portfolio' ); ?></span>
					<span class="hero-section__trust-label"><?php esc_html_e( 'Design + Development', 'kriztian-portfolio' ); ?></span>
				</div>

				<div class="hero-section__trust-item">
					<span class="hero-section__trust-icon" aria-hidden="true">
						<svg class="hero-section__trust-svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
							<path d="M12 3 21 8 12 13 3 8l9-5Z"></path>
							<path d="M21 12 12 17 3 12"></path>
							<path d="M21 16 12 21 3 16"></path>
						</svg>
					</span>
					<span class="hero-section__trust-value"><?php esc_html_e( 'Branding', 'kriztian-portfolio' ); ?></span>
					<span class="hero-section__trust-label"><?php esc_html_e( 'Identity + Print', 'kriztian-portfolio' ); ?></span>
				</div>

				<div class="hero-section__trust-item">
					<span class="hero-section__trust-icon" aria-hidden="true">
						<svg class="hero-section__trust-svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
							<path d="M13 2 4 14h7l-1 8 10-13h-7l1-7Z"></path>
						</svg>
					</span>
					<span class="hero-section__trust-value"><?php esc_html_e( 'Fast', 'kriztian-portfolio' ); ?></span>
					<span class="hero-section__trust-label"><?php esc_html_e( 'Clear, Strategic Delivery', 'kriztian-portfolio' ); ?></span>
				</div>
			</div>
		</div>

		<figure class="hero-section__media">
			<img
				class="hero-section__image"
				src="<?php echo esc_url( $hero_image_src ); ?>"
				alt="<?php esc_attr_e( 'Kriztian Beltran, creative business growth partner', 'kriztian-portfolio' ); ?>"
				width="563"
				height="737"
				loading="eager"
				fetchpriority="high"
				decoding="async"
			>
		</figure>
	</div>
</section>
