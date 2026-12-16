<?php
/**
 * Asset enqueueing.
 *
 * @package KriztianPortfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue theme CSS and JavaScript.
 */
function kriztian_portfolio_enqueue_assets() {
	if ( is_page( 'resume' ) ) {
		$path = 'assets/css/resume.css';
		wp_enqueue_style( 'kriztian-resume', kriztian_portfolio_asset_uri( $path ), array(), kriztian_portfolio_asset_version( $path ) );
		return;
	}

	// Let WordPress inline the small form stylesheet on the homepage.
	if ( is_front_page() && defined( 'WPCF7_PLUGIN_DIR' ) ) {
		wp_style_add_data( 'contact-form-7', 'path', WPCF7_PLUGIN_DIR . '/includes/css/styles.css' );
		wp_script_add_data( 'swv', 'strategy', 'defer' );
		wp_script_add_data( 'contact-form-7', 'strategy', 'defer' );
	}

	$styles = array(
		'kriztian-reset'      => 'assets/css/reset.css',
		'kriztian-variables'  => 'assets/css/variables.css',
		'kriztian-typography' => 'assets/css/typography.css',
		'kriztian-layout'     => 'assets/css/layout.css',
		'kriztian-components' => 'assets/css/components.css',
		'kriztian-main'       => 'assets/css/main.css',
	);

	$style_dependencies = array();

	foreach ( $styles as $handle => $path ) {
		// Inline self-contained homepage styles to avoid six render-blocking requests.
		if ( is_front_page() ) {
			$css = file_get_contents( get_template_directory() . '/' . $path );
			if ( $css ) {
				wp_register_style( $handle, false, $style_dependencies, null );
				wp_enqueue_style( $handle );
				wp_add_inline_style( $handle, $css );
				$style_dependencies[] = $handle;
				continue;
			}
		}

		wp_enqueue_style(
			$handle,
			kriztian_portfolio_asset_uri( $path ),
			$style_dependencies,
			kriztian_portfolio_asset_version( $path )
		);

		$style_dependencies[] = $handle;
	}

	$scripts = array(
		'kriztian-navigation' => 'assets/js/navigation.js',
	);

	if ( is_front_page() ) {
		$scripts['kriztian-tools'] = 'assets/js/tools.js';
	}

	$script_dependencies = array();

	foreach ( $scripts as $handle => $path ) {
		wp_enqueue_script(
			$handle,
			kriztian_portfolio_asset_uri( $path ),
			$script_dependencies,
			kriztian_portfolio_asset_version( $path ),
			true
		);

		$script_dependencies[] = $handle;
	}

	if ( is_singular( 'portfolio_project' ) ) {
		wp_enqueue_script(
			'kriztian-case-study',
			kriztian_portfolio_asset_uri( 'assets/js/case-study.js' ),
			array(),
			kriztian_portfolio_asset_version( 'assets/js/case-study.js' ),
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'kriztian_portfolio_enqueue_assets' );

/**
 * Enqueue portfolio project admin media gallery assets.
 *
 * @param string $hook_suffix Current admin screen hook.
 */
function kriztian_portfolio_enqueue_admin_assets( $hook_suffix ) {
	if ( 'post.php' !== $hook_suffix && 'post-new.php' !== $hook_suffix ) {
		return;
	}

	$screen = get_current_screen();

	if ( ! $screen || 'portfolio_project' !== $screen->post_type ) {
		return;
	}

	wp_enqueue_media();

	wp_enqueue_style(
		'kriztian-admin-project-gallery',
		kriztian_portfolio_asset_uri( 'assets/css/admin-project-gallery.css' ),
		array(),
		kriztian_portfolio_asset_version( 'assets/css/admin-project-gallery.css' )
	);

	wp_enqueue_style(
		'kriztian-admin-case-study-sections',
		kriztian_portfolio_asset_uri( 'assets/css/admin-case-study-sections.css' ),
		array( 'kriztian-admin-project-gallery' ),
		kriztian_portfolio_asset_version( 'assets/css/admin-case-study-sections.css' )
	);

	wp_enqueue_script(
		'kriztian-admin-project-gallery',
		kriztian_portfolio_asset_uri( 'assets/js/admin-project-gallery.js' ),
		array(),
		kriztian_portfolio_asset_version( 'assets/js/admin-project-gallery.js' ),
		true
	);

	wp_enqueue_script(
		'kriztian-admin-case-study-sections',
		kriztian_portfolio_asset_uri( 'assets/js/admin-case-study-sections.js' ),
		array( 'kriztian-admin-project-gallery' ),
		kriztian_portfolio_asset_version( 'assets/js/admin-case-study-sections.js' ),
		true
	);

	wp_localize_script(
		'kriztian-admin-project-gallery',
		'kriztianProjectGallery',
		array(
			'title'        => __( 'Select Project Gallery Images', 'kriztian-portfolio' ),
			'button'       => __( 'Use Selected Images', 'kriztian-portfolio' ),
			'remove'       => __( 'Remove', 'kriztian-portfolio' ),
			'thumbnailAlt' => __( 'Project gallery image', 'kriztian-portfolio' ),
			'limitMessage' => __( 'Project galleries can include up to 20 images.', 'kriztian-portfolio' ),
		)
	);

	wp_localize_script(
		'kriztian-admin-case-study-sections',
		'kriztianCaseStudySections',
		array(
			'title'        => __( 'Select Case Study Images', 'kriztian-portfolio' ),
			'button'       => __( 'Use Selected Images', 'kriztian-portfolio' ),
			'removeImage'  => __( 'Remove Image', 'kriztian-portfolio' ),
			'section'      => __( 'Section', 'kriztian-portfolio' ),
			'thumbnailAlt' => __( 'Case study image', 'kriztian-portfolio' ),
			'layouts'      => kriztian_portfolio_get_case_study_layouts(),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'kriztian_portfolio_enqueue_admin_assets' );
