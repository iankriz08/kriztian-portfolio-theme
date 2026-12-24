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
	'inc/profile.php',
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
	if ( is_page( 'resume' ) ) {
		return;
	}
	wp_enqueue_script(
		'kriztian-main',
		kriztian_portfolio_asset_uri( 'assets/js/main.js' ),
		array( 'kriztian-navigation' ),
		kriztian_portfolio_asset_version( 'assets/js/main.js' ),
		array( 'strategy' => 'defer', 'in_footer' => true )
	);
}
add_action( 'wp_enqueue_scripts', 'kriztian_portfolio_enqueue_main_script', 20 );

function kb_line_icon( $icon ) {
	$paths = array(
		'pen' => 'M3 21l3-13 8-5 7 7-5 8-13 3 7-7 M10 12a2 2 0 1 0 4 0 2 2 0 1 0-4 0 M11 5l8 8',
		'monitor' => 'M2 4h20v13H2z M12 17v4 M7 21h10 M9 8l-3 2 3 2 M15 8l3 2-3 2',
		'globe' => 'M2 12a10 10 0 1 0 20 0 10 10 0 1 0-20 0 M2 12h20 M12 2q-9 10 0 20 9-10 0-20',
		'print' => 'M6 8V3h12v5 M6 17H2V8h20v9h-4 M6 14h12v7H6z M17 11h1',
		'play' => 'M2 4h20v16H2z M10 8l6 4-6 4z',
		'search' => 'M3 10a7 7 0 1 0 14 0 7 7 0 1 0-14 0 M15 15l6 6',
		'check' => 'M2 12a10 10 0 1 0 20 0 10 10 0 1 0-20 0 M7 12l3 3 7-7',
	);
	printf( '<svg aria-hidden="true" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" stroke-linecap="round"><path d="%s"/></svg>', esc_attr( $paths[ $icon ] ) );
}
