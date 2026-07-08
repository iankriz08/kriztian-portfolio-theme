<?php
/**
 * Front page template.
 *
 * Theme foundation only. Homepage sections will be implemented in later sprints.
 *
 * @package KriztianPortfolio
 */

get_header();
?>

<main id="primary" class="site-main" aria-label="<?php esc_attr_e( 'Homepage', 'kriztian-portfolio' ); ?>">
	<?php
	get_template_part( 'template-parts/hero' );
	get_template_part( 'template-parts/business-problems' );
	get_template_part( 'template-parts/services' );
	get_template_part( 'template-parts/why-work-with-me' );
	get_template_part( 'template-parts/process' );
	get_template_part( 'template-parts/featured-work' );
	get_template_part( 'template-parts/testimonials' );
	get_template_part( 'template-parts/contact' );

	// Placeholder: Proven Experience section.
	// Placeholder: About section.
	// Placeholder: FAQ section.
	?>
</main>

<?php
get_footer();
