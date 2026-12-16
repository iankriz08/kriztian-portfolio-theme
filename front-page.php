<?php
/**
 * Front page template.
 *
 * @package KriztianPortfolio
 */

get_header();
?>

<main id="primary" class="site-main" aria-label="<?php esc_attr_e( 'Homepage', 'kriztian-portfolio' ); ?>">
	<?php
	get_template_part( 'template-parts/hero' );
	get_template_part( 'template-parts/selected' );
	get_template_part( 'template-parts/featured-work' );
	get_template_part( 'template-parts/expertise' );
	get_template_part( 'template-parts/tools' );
	get_template_part( 'template-parts/why-work-with-me' );
	get_template_part( 'template-parts/process' );
	get_template_part( 'template-parts/testimonials' );
	get_template_part( 'template-parts/contact' );
	?>
</main>

<?php
get_footer();
