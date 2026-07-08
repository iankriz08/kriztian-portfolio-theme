<?php
/**
 * Lightweight performance helpers.
 *
 * @package KriztianPortfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add defer to theme-owned scripts.
 *
 * @param string $tag    Script tag.
 * @param string $handle Script handle.
 * @param string $src    Script source.
 * @return string
 */
function kriztian_portfolio_defer_theme_scripts( $tag, $handle, $src ) {
	$theme_handles = array(
		'kriztian-navigation',
	);

	if ( in_array( $handle, $theme_handles, true ) && false === strpos( $tag, ' defer' ) ) {
		return str_replace( ' src=', ' defer src=', $tag );
	}

	return $tag;
}
add_filter( 'script_loader_tag', 'kriztian_portfolio_defer_theme_scripts', 10, 3 );
