<?php
/**
 * Featured Work section.
 *
 * @package KriztianPortfolio
 */

$featured_work_items = array(
	array(
		'title'       => __( 'Business Websites', 'kriztian-portfolio' ),
		'category'    => __( 'Website Design + Development', 'kriztian-portfolio' ),
		'description' => __( 'Modern websites designed to make businesses look credible, communicate clearly, and guide visitors toward action.', 'kriztian-portfolio' ),
		'tags'        => array(
			__( 'WordPress', 'kriztian-portfolio' ),
			__( 'Responsive Design', 'kriztian-portfolio' ),
			__( 'UI Layouts', 'kriztian-portfolio' ),
		),
		'visual'      => 'website',
	),
	array(
		'title'       => __( 'Landing Pages', 'kriztian-portfolio' ),
		'category'    => __( 'Conversion-Focused Pages', 'kriztian-portfolio' ),
		'description' => __( 'Focused pages built around a clear offer, strong message, and simple user journey.', 'kriztian-portfolio' ),
		'tags'        => array(
			__( 'Lead Generation', 'kriztian-portfolio' ),
			__( 'CTA Strategy', 'kriztian-portfolio' ),
			__( 'Page Sections', 'kriztian-portfolio' ),
		),
		'visual'      => 'landing',
	),
	array(
		'title'       => __( 'Branding Systems', 'kriztian-portfolio' ),
		'category'    => __( 'Visual Identity', 'kriztian-portfolio' ),
		'description' => __( 'Logo direction, brand colors, typography, and visual style systems that keep a business looking consistent.', 'kriztian-portfolio' ),
		'tags'        => array(
			__( 'Logo Direction', 'kriztian-portfolio' ),
			__( 'Brand Colors', 'kriztian-portfolio' ),
			__( 'Typography', 'kriztian-portfolio' ),
		),
		'visual'      => 'branding',
	),
	array(
		'title'       => __( 'Social Media Creatives', 'kriztian-portfolio' ),
		'category'    => __( 'Marketing Design', 'kriztian-portfolio' ),
		'description' => __( 'Polished content visuals for campaigns, promotions, announcements, and everyday brand presence.', 'kriztian-portfolio' ),
		'tags'        => array(
			__( 'Social Graphics', 'kriztian-portfolio' ),
			__( 'Campaign Visuals', 'kriztian-portfolio' ),
			__( 'Ad Creatives', 'kriztian-portfolio' ),
		),
		'visual'      => 'social',
	),
	array(
		'title'       => __( 'Print-Ready Layouts', 'kriztian-portfolio' ),
		'category'    => __( 'Production Design', 'kriztian-portfolio' ),
		'description' => __( 'Clean layouts prepared for print, including calling cards, flyers, brochures, tarpaulins, and other marketing materials.', 'kriztian-portfolio' ),
		'tags'        => array(
			__( 'Print Layout', 'kriztian-portfolio' ),
			__( 'Brochures', 'kriztian-portfolio' ),
			__( 'Tarpaulins', 'kriztian-portfolio' ),
		),
		'visual'      => 'print',
	),
	array(
		'title'       => __( 'Apparel & Merchandise Graphics', 'kriztian-portfolio' ),
		'category'    => __( 'Creative Production', 'kriztian-portfolio' ),
		'description' => __( 'Designs prepared for shirts, merchandise, and product-based creative applications.', 'kriztian-portfolio' ),
		'tags'        => array(
			__( 'Apparel', 'kriztian-portfolio' ),
			__( 'Merch Design', 'kriztian-portfolio' ),
			__( 'Print Prep', 'kriztian-portfolio' ),
		),
		'visual'      => 'apparel',
	),
);
?>

<section id="work" class="featured-work" aria-labelledby="featured-work-title">
	<div class="featured-work__inner">
		<div class="featured-work__header">
			<p class="featured-work__eyebrow"><?php esc_html_e( 'FEATURED WORK', 'kriztian-portfolio' ); ?></p>
			<h2 id="featured-work-title" class="featured-work__title"><?php esc_html_e( 'Selected creative work across websites, branding, and digital design.', 'kriztian-portfolio' ); ?></h2>
			<p class="featured-work__copy">
				<?php esc_html_e( 'A snapshot of the kind of work I create — from business websites and landing pages to brand visuals, marketing materials, and print-ready designs.', 'kriztian-portfolio' ); ?>
			</p>
		</div>

		<div class="featured-work__grid" aria-label="<?php esc_attr_e( 'Featured creative work categories', 'kriztian-portfolio' ); ?>">
			<?php foreach ( $featured_work_items as $item ) : ?>
				<article class="featured-work__card">
					<div class="featured-work__visual featured-work__visual--<?php echo esc_attr( $item['visual'] ); ?>" aria-hidden="true">
						<span class="featured-work__visual-bar"></span>
						<span class="featured-work__visual-panel featured-work__visual-panel--primary"></span>
						<span class="featured-work__visual-panel featured-work__visual-panel--secondary"></span>
						<span class="featured-work__visual-dot"></span>
					</div>

					<div class="featured-work__body">
						<p class="featured-work__category"><?php echo esc_html( $item['category'] ); ?></p>
						<h3 class="featured-work__card-title"><?php echo esc_html( $item['title'] ); ?></h3>
						<p class="featured-work__description"><?php echo esc_html( $item['description'] ); ?></p>

						<ul class="featured-work__tags" aria-label="<?php echo esc_attr( sprintf( __( '%s tags', 'kriztian-portfolio' ), $item['title'] ) ); ?>">
							<?php foreach ( $item['tags'] as $tag ) : ?>
								<li><?php echo esc_html( $tag ); ?></li>
							<?php endforeach; ?>
						</ul>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
