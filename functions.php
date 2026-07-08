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
);

foreach ( $kriztian_portfolio_includes as $kriztian_portfolio_file ) {
	require_once get_template_directory() . '/' . $kriztian_portfolio_file;
}
