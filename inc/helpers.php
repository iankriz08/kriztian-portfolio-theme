<?php
/**
 * Small theme helpers.
 *
 * @package KriztianPortfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get a theme asset URI.
 *
 * @param string $path Asset path relative to the theme root.
 * @return string
 */
function kriztian_portfolio_asset_uri( $path ) {
	return get_template_directory_uri() . '/' . ltrim( $path, '/' );
}

/**
 * Get a theme asset filesystem path.
 *
 * @param string $path Asset path relative to the theme root.
 * @return string
 */
function kriztian_portfolio_asset_path( $path ) {
	return get_template_directory() . '/' . ltrim( $path, '/' );
}

/**
 * Get a cache-friendly asset version.
 *
 * @param string $path Asset path relative to the theme root.
 * @return string
 */
function kriztian_portfolio_asset_version( $path ) {
	$file = kriztian_portfolio_asset_path( $path );

	if ( file_exists( $file ) ) {
		return (string) filemtime( $file );
	}

	$theme = wp_get_theme();
	return $theme->get( 'Version' );
}
