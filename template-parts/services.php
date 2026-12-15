<?php
/**
 * Services / Solutions section.
 *
 * @package KriztianPortfolio
 */

$services = array(
	array(
		'title'       => __( 'Website Design & Development', 'kriztian-portfolio' ),
		'description' => __( 'Responsive WordPress sites and web application prototypes, from interface design to front-end development.', 'kriztian-portfolio' ),
		'icon'        => '<rect x="3" y="4" width="18" height="13" rx="2"></rect><path d="M3 8h18"></path><path d="M8 21h8"></path><path d="M12 17v4"></path>',
		'includes'    => array(
			__( 'Business websites', 'kriztian-portfolio' ),
			__( 'Landing pages', 'kriztian-portfolio' ),
			__( 'WordPress websites', 'kriztian-portfolio' ),
			__( 'Front-end development', 'kriztian-portfolio' ),
		),
	),
	array(
		'title'       => __( 'Branding & Visual Identity', 'kriztian-portfolio' ),
		'description' => __( 'A consistent visual identity that helps your business look more professional and recognizable.', 'kriztian-portfolio' ),
		'icon'        => '<path d="M12 3 21 8 12 13 3 8l9-5Z"></path><path d="M21 12 12 17 3 12"></path><path d="M21 16 12 21 3 16"></path>',
		'includes'    => array(
			__( 'Logo direction', 'kriztian-portfolio' ),
			__( 'Brand colors', 'kriztian-portfolio' ),
			__( 'Typography', 'kriztian-portfolio' ),
			__( 'Visual style systems', 'kriztian-portfolio' ),
		),
	),
	array(
		'title'       => __( 'UI/UX & Digital Experience', 'kriztian-portfolio' ),
		'description' => __( 'Clear, modern, and user-friendly interfaces designed to guide people toward action.', 'kriztian-portfolio' ),
		'icon'        => '<path d="M4 4h16v10H9l-5 5V4Z"></path><path d="m14 11 5 5"></path><path d="m19 16-3 1 1-3"></path>',
		'includes'    => array(
			__( 'Website UI', 'kriztian-portfolio' ),
			__( 'User flow planning', 'kriztian-portfolio' ),
			__( 'Section layouts', 'kriztian-portfolio' ),
			__( 'Interactive design direction', 'kriztian-portfolio' ),
		),
	),
	array(
		'title'       => __( 'Marketing & Social Media Creatives', 'kriztian-portfolio' ),
		'description' => __( 'Design assets that help your business stay active, polished, and consistent online.', 'kriztian-portfolio' ),
		'icon'        => '<path d="M4 13V7a2 2 0 0 1 2-2h3l8-3v18l-8-3H6a2 2 0 0 1-2-2v-2Z"></path><path d="M9 17v4"></path><path d="M18 9h3"></path><path d="m19 5 2-2"></path><path d="m19 15 2 2"></path>',
		'includes'    => array(
			__( 'Social media graphics', 'kriztian-portfolio' ),
			__( 'Campaign visuals', 'kriztian-portfolio' ),
			__( 'Promotional layouts', 'kriztian-portfolio' ),
			__( 'Digital ad creatives', 'kriztian-portfolio' ),
		),
	),
	array(
		'title'       => __( 'Print-Ready Creative Work', 'kriztian-portfolio' ),
		'description' => __( 'Professional layouts prepared properly for print and production.', 'kriztian-portfolio' ),
		'icon'        => '<path d="M7 8V3h10v5"></path><path d="M7 17H5a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><path d="M7 14h10v7H7z"></path>',
		'includes'    => array(
			__( 'Calling cards', 'kriztian-portfolio' ),
			__( 'Flyers and brochures', 'kriztian-portfolio' ),
			__( 'Tarpaulin layouts', 'kriztian-portfolio' ),
			__( 'Apparel and merchandise graphics', 'kriztian-portfolio' ),
		),
	),
	array(
		'title'       => __( 'Creative Systems & Support', 'kriztian-portfolio' ),
		'description' => __( 'Ongoing creative support so your website, brand, marketing assets, and AI-assisted digital systems stay aligned.', 'kriztian-portfolio' ),
		'icon'        => '<circle cx="12" cy="12" r="3"></circle><path d="M12 2v3"></path><path d="M12 19v3"></path><path d="M4.93 4.93 7.05 7.05"></path><path d="m16.95 16.95 2.12 2.12"></path><path d="M2 12h3"></path><path d="M19 12h3"></path><path d="m4.93 19.07 2.12-2.12"></path><path d="m16.95 7.05 2.12-2.12"></path>',
		'includes'    => array(
			__( 'Website updates', 'kriztian-portfolio' ),
			__( 'Design support', 'kriztian-portfolio' ),
			__( 'AI-assisted workflows', 'kriztian-portfolio' ),
			__( 'Creative direction', 'kriztian-portfolio' ),
		),
	),
);
?>

<section id="services" class="services-section" aria-labelledby="services-title">
	<div class="services-section__inner">
		<div class="services-section__header">
			<p class="services-section__eyebrow"><?php esc_html_e( 'SERVICES & SOLUTIONS', 'kriztian-portfolio' ); ?></p>
			<h2 id="services-title" class="services-section__title"><?php esc_html_e( 'Creative solutions built to help your business look credible and grow.', 'kriztian-portfolio' ); ?></h2>
			<p class="services-section__copy">
				<?php esc_html_e( 'From websites and branding to digital marketing assets, I help businesses build a stronger visual presence across every touchpoint.', 'kriztian-portfolio' ); ?>
			</p>
		</div>

		<div class="services-section__grid" aria-label="<?php esc_attr_e( 'Creative services and solutions', 'kriztian-portfolio' ); ?>">
			<?php foreach ( $services as $service ) : ?>
				<article class="services-section__card">
					<span class="services-section__icon" aria-hidden="true">
						<svg viewBox="0 0 24 24" focusable="false" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
							<?php echo $service['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</svg>
					</span>

					<div class="services-section__card-body">
						<h3 class="services-section__card-title"><?php echo esc_html( $service['title'] ); ?></h3>
						<p class="services-section__card-copy"><?php echo esc_html( $service['description'] ); ?></p>

						<div class="services-section__includes">
							<p class="services-section__includes-label"><?php esc_html_e( 'Includes', 'kriztian-portfolio' ); ?></p>
							<ul class="services-section__list">
								<?php foreach ( $service['includes'] as $item ) : ?>
									<li><?php echo esc_html( $item ); ?></li>
								<?php endforeach; ?>
							</ul>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
