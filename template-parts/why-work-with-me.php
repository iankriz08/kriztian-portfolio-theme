<?php
/**
 * Why Work With Me section.
 *
 * @package KriztianPortfolio
 */

$why_work_points = array(
	array(
		'title'       => __( 'Strategy before visuals', 'kriztian-portfolio' ),
		'description' => __( 'Every design decision starts with your business goal, audience, and message — not just what looks trendy.', 'kriztian-portfolio' ),
		'icon'        => '<path d="M4 19V5"></path><path d="M4 7h10l-1.5 3L14 13H4"></path><path d="M18 19v-6"></path><path d="M15 16h6"></path>',
	),
	array(
		'title'       => __( 'Design and development mindset', 'kriztian-portfolio' ),
		'description' => __( 'I understand both the visual side and the technical side, so ideas can move from concept to real working output.', 'kriztian-portfolio' ),
		'icon'        => '<path d="m8 9-4 3 4 3"></path><path d="m16 9 4 3-4 3"></path><path d="m14 4-4 16"></path>',
	),
	array(
		'title'       => __( 'Consistent creative direction', 'kriztian-portfolio' ),
		'description' => __( 'Your website, branding, social graphics, and print materials should feel like one connected brand system.', 'kriztian-portfolio' ),
		'icon'        => '<path d="M12 3 21 8 12 13 3 8l9-5Z"></path><path d="M21 12 12 17 3 12"></path><path d="M21 16 12 21 3 16"></path>',
	),
	array(
		'title'       => __( 'Practical execution', 'kriztian-portfolio' ),
		'description' => __( 'I focus on clean layouts, clear messaging, fast delivery, and assets that are actually useful for your business.', 'kriztian-portfolio' ),
		'icon'        => '<path d="M20 6 9 17l-5-5"></path><path d="M4 19h16"></path>',
	),
);
?>

<section id="about" class="why-work" aria-labelledby="why-work-title">
	<div class="why-work__inner">
		<div class="why-work__content">
			<p class="why-work__eyebrow"><?php esc_html_e( 'WHY WORK WITH ME', 'kriztian-portfolio' ); ?></p>
			<h2 id="why-work-title" class="why-work__title"><?php esc_html_e( 'A creative partner who understands both design and business.', 'kriztian-portfolio' ); ?></h2>
			<p class="why-work__copy">
				<?php esc_html_e( 'I do more than make things look good. I help connect your website, brand, message, and creative assets so your business looks more credible, communicates clearly, and moves with purpose.', 'kriztian-portfolio' ); ?>
			</p>
		</div>

		<div class="why-work__details">
			<div class="why-work__points" aria-label="<?php esc_attr_e( 'Reasons to work with me', 'kriztian-portfolio' ); ?>">
				<?php foreach ( $why_work_points as $point ) : ?>
					<article class="why-work__point">
						<span class="why-work__icon" aria-hidden="true">
							<svg viewBox="0 0 24 24" focusable="false" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
								<?php echo $point['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</svg>
						</span>
						<div>
							<h3 class="why-work__point-title"><?php echo esc_html( $point['title'] ); ?></h3>
							<p class="why-work__point-copy"><?php echo esc_html( $point['description'] ); ?></p>
						</div>
					</article>
				<?php endforeach; ?>
			</div>

			<aside class="why-work__fit-panel" aria-labelledby="why-work-fit-title">
				<span class="why-work__fit-accent" aria-hidden="true"></span>
				<h3 id="why-work-fit-title" class="why-work__fit-title">
					<?php esc_html_e( 'Ideal for businesses that need:', 'kriztian-portfolio' ); ?>
				</h3>
				<p class="why-work__fit-copy">
					<?php esc_html_e( 'Practical creative support for businesses that need design, web, and brand assets to work together.', 'kriztian-portfolio' ); ?>
				</p>
				<ul class="why-work__fit-list">
					<li><?php esc_html_e( 'A stronger website presence', 'kriztian-portfolio' ); ?></li>
					<li><?php esc_html_e( 'Better branding consistency', 'kriztian-portfolio' ); ?></li>
					<li><?php esc_html_e( 'Cleaner marketing materials', 'kriztian-portfolio' ); ?></li>
					<li><?php esc_html_e( 'WordPress design and updates', 'kriztian-portfolio' ); ?></li>
					<li><?php esc_html_e( 'A creative partner who understands execution', 'kriztian-portfolio' ); ?></li>
				</ul>
			</aside>
		</div>
	</div>
</section>
