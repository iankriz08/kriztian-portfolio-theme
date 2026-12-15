<?php
/**
 * Theme bootstrap.
 *
 * Loads small, focused include files only. Feature work belongs in inc/ files.
 *
 * @package KriztianPortfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kriztian_portfolio_includes = array(
	'inc/helpers.php',
	'inc/setup.php',
	'inc/enqueue.php',
	'inc/cleanup.php',
	'inc/performance.php',
	'inc/portfolio.php',
	'inc/discovery.php',
);

foreach ( $kriztian_portfolio_includes as $kriztian_portfolio_file ) {
	require_once get_template_directory() . '/' . $kriztian_portfolio_file;
}

/**
 * Enqueue homepage section navigation behavior after the mobile menu script.
 */
function kriztian_portfolio_enqueue_main_script() {
	wp_enqueue_script(
		'kriztian-main',
		kriztian_portfolio_asset_uri( 'assets/js/main.js' ),
		array( 'kriztian-navigation' ),
		kriztian_portfolio_asset_version( 'assets/js/main.js' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'kriztian_portfolio_enqueue_main_script', 20 );
