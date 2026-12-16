<?php
/** Search and sharing metadata for the public portfolio. */
defined( 'ABSPATH' ) || exit;

function kriztian_discovery_meta() {
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || is_404() || is_search() ) {
		return;
	}

	$description = 'Kriztian Beltran, Senior Graphic Designer & Web Developer. Explore brand identities, advertising campaigns and responsive WordPress websites.';
	$image       = get_template_directory_uri() . '/assets/images/hero-kriztian-beltran.webp';
	$url         = home_url( '/' );
	$type        = 'ProfilePage';

	if ( is_singular() && ! is_front_page() ) {
		$id          = get_queried_object_id();
		$url         = get_permalink( $id );
		$type        = 'WebPage';
		$description = get_post_meta( $id, 'short_description', true ) ?: get_the_excerpt( $id );
		$image       = get_the_post_thumbnail_url( $id, 'large' ) ?: $image;
	} elseif ( is_tax( 'work_category' ) || is_post_type_archive( 'portfolio_project' ) ) {
		$type        = 'CollectionPage';
		$url         = is_tax() ? get_term_link( get_queried_object() ) : get_post_type_archive_link( 'portfolio_project' );
		if ( is_paged() ) {
			$url = strtok( get_pagenum_link( get_query_var( 'paged' ), false ), '?' );
		}
		$description = 'Selected portfolio projects by Kriztian Beltran across digital products, websites, branding and print.';
		if ( is_tax() ) {
			$id          = get_queried_object_id();
			$description = single_term_title( '', false ) . ': ' . ( get_term_meta( $id, 'category_short_description', true ) ?: $description );
			$image       = wp_get_attachment_image_url( (int) get_term_meta( $id, 'category_featured_image', true ), 'large' ) ?: $image;
		}
	} elseif ( ! is_front_page() ) {
		return;
	}

	if ( ! is_singular() ) {
		printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $url ) );
	}
	$title       = wp_get_document_title();
	$description = wp_trim_words( wp_strip_all_tags( $description ), 30 );
	printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
	foreach ( array( 'title' => $title, 'description' => $description, 'url' => $url, 'image' => $image, 'type' => 'website' ) as $key => $value ) {
		printf( '<meta property="og:%s" content="%s">' . "\n", esc_attr( $key ), esc_attr( $value ) );
	}
	echo '<meta name="twitter:card" content="summary_large_image">';
	$schema = array(
		'@context' => 'https://schema.org',
		'@type'    => $type,
		'name'     => html_entity_decode( $title, ENT_QUOTES, 'UTF-8' ),
		'url'      => $url,
		'image'    => $image,
	);
	$person = array( '@type' => 'Person', 'jobTitle' => 'Senior Graphic Designer & Web Developer', 'name' => 'Kriztian Beltran', 'url' => home_url( '/' ) );
	$schema[ is_front_page() ? 'mainEntity' : 'author' ] = $person;
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_HEX_TAG | JSON_HEX_AMP ) . '</script>';
}
add_action( 'wp_head', 'kriztian_discovery_meta' );
