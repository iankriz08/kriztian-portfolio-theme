<?php
/**
 * Business Problems section.
 *
 * @package KriztianPortfolio
 */

$business_problems = array(
	array(
		'title'       => __( 'Outdated Online Presence', 'kriztian-portfolio' ),
		'description' => __( 'Your website or social pages no longer reflect the quality of your business.', 'kriztian-portfolio' ),
		'icon'        => 'browser',
	),
	array(
		'title'       => __( 'Weak Brand Identity', 'kriztian-portfolio' ),
		'description' => __( 'Your visuals feel inconsistent across your website, social media, print materials, and marketing assets.', 'kriztian-portfolio' ),
		'icon'        => 'layers',
	),
	array(
		'title'       => __( 'Unclear Message', 'kriztian-portfolio' ),
		'description' => __( 'People visit your page but do not quickly understand what you offer or why they should trust you.', 'kriztian-portfolio' ),
		'icon'        => 'message',
	),
	array(
		'title'       => __( 'Slow Creative Execution', 'kriztian-portfolio' ),
		'description' => __( 'You need designs, pages, updates, and marketing materials done faster without sacrificing quality.', 'kriztian-portfolio' ),
		'icon'        => 'lightning',
	),
	array(
		'title'       => __( 'Low Trust and Credibility', 'kriztian-portfolio' ),
		'description' => __( 'Your business looks active, but not yet polished enough to confidently convert better clients.', 'kriztian-portfolio' ),
		'icon'        => 'shield',
	),
	array(
		'title'       => __( 'No Clear Creative System', 'kriztian-portfolio' ),
		'description' => __( 'You keep starting from scratch because your website, brand, content, and marketing assets are not aligned.', 'kriztian-portfolio' ),
		'icon'        => 'system',
	),
);

if ( ! function_exists( 'kriztian_portfolio_problem_icon' ) ) {
	/**
	 * Render an outline icon for a business problem card.
	 *
	 * @param string $icon Icon key.
	 * @return void
	 */
	function kriztian_portfolio_problem_icon( $icon ) {
		$icons = array(
			'browser'   => '<rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="M3 9h18"></path><path d="M7 7h.01"></path><path d="M10 7h.01"></path>',
			'layers'    => '<path d="M12 3 21 8 12 13 3 8l9-5Z"></path><path d="M21 12 12 17 3 12"></path><path d="M21 16 12 21 3 16"></path>',
			'message'   => '<path d="M21 12a8 8 0 0 1-8 8H6l-3 3v-7a8 8 0 1 1 18-4Z"></path><path d="M8 10h8"></path><path d="M8 14h5"></path>',
			'lightning' => '<path d="M13 2 4 14h7l-1 8 10-13h-7l1-7Z"></path>',
			'shield'    => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"></path><path d="m9 12 2 2 4-5"></path>',
			'system'    => '<rect x="3" y="3" width="6" height="6" rx="1.5"></rect><rect x="15" y="3" width="6" height="6" rx="1.5"></rect><rect x="9" y="15" width="6" height="6" rx="1.5"></rect><path d="M9 6h6"></path><path d="m7.5 9 3.5 6"></path><path d="m16.5 9-3.5 6"></path>',
		);

		if ( ! isset( $icons[ $icon ] ) ) {
			return;
		}
		?>
		<span class="business-problems__icon" aria-hidden="true">
			<svg viewBox="0 0 24 24" focusable="false" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
				<?php echo $icons[ $icon ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</svg>
		</span>
		<?php
	}
}
?>

<section id="solutions" class="business-problems" aria-labelledby="business-problems-title">
	<div class="business-problems__inner">
		<div class="business-problems__header">
			<p class="business-problems__eyebrow"><?php esc_html_e( 'BUSINESS PROBLEMS I SOLVE', 'kriztian-portfolio' ); ?></p>
			<h2 id="business-problems-title" class="business-problems__title"><?php esc_html_e( 'Your business deserves more than just a good-looking website.', 'kriztian-portfolio' ); ?></h2>
			<p class="business-problems__copy">
				<?php esc_html_e( 'I help turn scattered ideas, outdated visuals, and unclear online presence into a focused digital brand that looks credible, communicates clearly, and supports real business growth.', 'kriztian-portfolio' ); ?>
			</p>
		</div>

		<div class="business-problems__grid" aria-label="<?php esc_attr_e( 'Common business problems', 'kriztian-portfolio' ); ?>">
			<?php foreach ( $business_problems as $problem ) : ?>
				<article class="business-problems__card">
					<?php kriztian_portfolio_problem_icon( $problem['icon'] ); ?>
					<div class="business-problems__card-content">
						<h3 class="business-problems__card-title"><?php echo esc_html( $problem['title'] ); ?></h3>
						<p class="business-problems__card-copy"><?php echo esc_html( $problem['description'] ); ?></p>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
