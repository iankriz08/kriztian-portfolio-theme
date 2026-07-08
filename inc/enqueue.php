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
}
add_action( 'wp_enqueue_scripts', 'kriztian_portfolio_enqueue_assets' );
