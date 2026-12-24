<?php
/** Search and sharing metadata for the public portfolio. */
defined( 'ABSPATH' ) || exit;

/** Keep search and social previews in sync without printing a second set of tags. */
function kriztian_search_title( $title ) {
	if ( is_front_page() ) {
		return 'Kriztian Beltran | Senior Graphic Designer & Web Developer';
	}
	if ( is_page( 'resume' ) ) {
		return 'Kriztian Beltran | Graphic Designer & Web Developer Resume';
	}
	if ( is_post_type_archive( 'portfolio_project' ) && ! is_paged() ) {
		return 'Web Design & Graphic Design Portfolio | Kriztian Beltran';
	}
	if ( is_tax( 'work_category' ) && ! is_paged() ) {
		return single_term_title( '', false ) . ' Portfolio | Kriztian Beltran';
	}
	return $title;
}
add_filter( 'pre_get_document_title', 'kriztian_search_title', 20 );
add_filter( 'wpseo_title', 'kriztian_search_title', 20 );
add_filter( 'wpseo_opengraph_title', 'kriztian_search_title', 20 );
add_filter( 'wpseo_twitter_title', 'kriztian_search_title', 20 );

function kriztian_search_description( $description ) {
	if ( is_front_page() ) {
		return 'Kriztian Beltran is a senior graphic designer and WordPress developer in the Philippines working remotely with Australian agencies and international clients.';
	}
	if ( is_page( 'resume' ) ) {
		return 'Review Kriztian Beltran’s experience in graphic design, branding and web development, including remote work with Australian agencies. Download the PDF resume.';
	}
	if ( is_tax( 'work_category' ) && ! is_paged() ) {
		$descriptions = array(
			'business-websites' => 'Explore business website designs by Kriztian Beltran, a Philippines-based web designer and WordPress developer working with international teams.',
			'branding-systems'  => 'See how Kriztian Beltran applies brand identities across guidelines, packaging and merchandise for consistent visual communication.',
			'landing-pages'     => 'Explore landing page designs by Kriztian Beltran, from responsive layouts to calls to action for service businesses and campaigns.',
		);
		return $descriptions[ get_queried_object()->slug ] ?? $description;
	}
	if ( is_singular( 'portfolio_project' ) ) {
		$descriptions = array(
			'radical-faith'     => 'Explore the Radical Faith apparel print by Kriztian Beltran, with print details and AI-assisted studio and lifestyle mockups.',
			'good-habits'       => 'See the lettering in Good Habits, a typography-led apparel concept by Kriztian Beltran, in detail and in AI-assisted lifestyle mockups.',
			'acts'              => 'Explore the ACTS Basketball apparel concept by Kriztian Beltran, including chest graphics and back lettering in AI-assisted mockups.',
			'serve-one-another' => 'View the mask illustration and lettering in Serve One Another, an apparel concept by Kriztian Beltran presented in AI-assisted mockups.',
		);
		return $descriptions[ get_post_field( 'post_name', get_queried_object_id() ) ] ?? $description;
	}
	return $description;
}
add_filter( 'wpseo_metadesc', 'kriztian_search_description', 20 );
add_filter( 'wpseo_opengraph_desc', 'kriztian_search_description', 20 );
add_filter( 'wpseo_twitter_description', 'kriztian_search_description', 20 );

add_filter( 'wpseo_schema_webpage', function ( $page ) {
	$page['name'] = kriztian_search_title( $page['name'] ?? '' );
	$description  = kriztian_search_description( $page['description'] ?? '' );
	if ( $description ) {
		$page['description'] = $description;
	}
	if ( is_front_page() ) {
		$page['mainEntity'] = array(
			'@type'    => 'Person',
			'@id'      => home_url( '/#kriztian-beltran' ),
			'name'     => 'Kriztian Beltran',
			'jobTitle' => 'Senior Graphic Designer & Web Developer',
			'url'      => home_url( '/' ),
			'sameAs'   => array( 'https://www.linkedin.com/in/kriztianbeltran/' ),
		);
	}
	return $page;
} );

// Keep the operator notice and its privacy link public, outside portfolio search results.
function kriztian_recovery_page_ids() {
	$ids = array();
	foreach ( array( 'nestbalance-recovery', 'nestbalance-recovery/privacy' ) as $path ) {
		$page = get_page_by_path( $path, OBJECT, array( 'page' ) );
		if ( $page ) {
			$ids[] = $page->ID;
		}
	}
	return $ids;
}
add_filter( 'wpseo_exclude_from_sitemap_by_post_ids', function ( $excluded ) {
	return array_merge( $excluded, kriztian_recovery_page_ids() );
} );
add_filter( 'wpseo_robots_array', function ( $robots ) {
	if ( is_page() && in_array( get_queried_object_id(), kriztian_recovery_page_ids(), true ) ) {
		$robots['index'] = 'noindex';
	}
	return $robots;
} );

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
	$description = wp_trim_words( wp_strip_all_tags( kriztian_search_description( $description ) ), 30 );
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
