<?php
defined( 'ABSPATH' ) || exit;

/** Shared by the portfolio, resume and search metadata. */
const KB_TITLE_PARTS = array( 'Senior Graphic Designer', '& Web Developer' );
const KB_TITLE = KB_TITLE_PARTS[0] . ' ' . KB_TITLE_PARTS[1];

function kb_selected_projects() {
	return array(
		'esb-social' => array( 'ESB Advertising', 'Multimedia Design & Advertising Campaigns', 'Client work' ),
		'tcpi-engineering-manpower' => array( 'TCPI Engineering Manpower', 'Website Design & Development', 'Proposal' ),
		'minc-employee-welcome-pack-concepts' => array( 'MINC Employee Welcome Pack', 'Brand Collateral & Merchandise', 'Concept' ),
	);
}

/** Clean TCPI source captures, indexed by the legacy mockup they replace. */
function kb_tcpi_previews() {
	static $previews = null;
	if ( null !== $previews ) {
		return $previews;
	}
	$previews = array();
	$captures = array(
		'tcpi-engineering-manpower-homepage-design-proposal' => 'overview',
		'tcpi-engineering-manpower-design-1' => 'desktop',
		'tcpi-engineering-manpower-design-3' => 'tablet',
		'tcpi-engineering-manpower-design-4' => 'mobile',
	);
	$images = get_posts( array(
		'post_type'      => 'attachment',
		'post_status'    => 'inherit',
		'post_mime_type' => 'image',
		'post_name__in'  => array_keys( $captures ),
		'posts_per_page' => count( $captures ),
	) );
	foreach ( $images as $image ) {
		$previews[ $captures[ $image->post_name ] ] = $image->ID;
	}
	return $previews;
}

function kb_tool_groups() {
	return array(
		'design'      => array(
			'label' => __( 'Design', 'kriztian-portfolio' ),
			'tools' => array(
				'photoshop'         => 'Adobe Photoshop',
				'illustrator'       => 'Adobe Illustrator',
				'indesign'          => 'Adobe InDesign',
				'premiere'          => 'Adobe Premiere Pro',
				'after-effects'     => 'Adobe After Effects',
				'figma'             => 'Figma',
				'canva'             => 'Canva',
			),
		),
		'development' => array(
			'label' => __( 'Development', 'kriztian-portfolio' ),
			'tools' => array(
				'html5'             => 'HTML5',
				'css_old'           => 'CSS3',
				'javascript'        => 'JavaScript',
				'typescript'        => 'TypeScript',
				'nextjs_icon_dark'  => 'Next.js',
				'astro-icon-dark'   => 'Astro',
				'nodejs'            => 'Node.js',
				'php_dark'          => 'PHP',
				'supabase'          => 'Supabase',
				'mysql-icon-dark'   => 'MySQL',
				'postgresql'        => 'PostgreSQL',
				'wordpress'         => 'WordPress',
				'wix'               => 'Wix',
				'squarespace'       => 'Squarespace',
				'vscode'            => 'Visual Studio Code',
				'github_dark'       => 'GitHub',
				'vercel_dark'       => 'Vercel',
			),
		),
		'ai'          => array(
			'label' => __( 'AI', 'kriztian-portfolio' ),
			'tools' => array(
				'openai_dark'       => 'ChatGPT',
				'codex_dark'        => 'OpenAI Codex',
				'claude-ai-icon'    => 'Claude',
			),
		),
	);
}
