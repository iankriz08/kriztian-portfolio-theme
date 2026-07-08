<?php
/**
 * Theme setup.
 *
 * @package KriztianPortfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme supports and navigation locations.
 */
function kriztian_portfolio_setup() {
	load_theme_textdomain( 'kriztian-portfolio', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'automatic-feed-links' );

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		)
	);

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 360,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => esc_html__( 'Primary Menu', 'kriztian-portfolio' ),
			'footer'  => esc_html__( 'Footer Menu', 'kriztian-portfolio' ),
		)
	);
}
add_action( 'after_setup_theme', 'kriztian_portfolio_setup' );
