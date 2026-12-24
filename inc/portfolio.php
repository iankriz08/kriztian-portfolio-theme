<?php
/**
 * Portfolio project backend architecture.
 *
 * @package KriztianPortfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get the default portfolio work categories.
 *
 * @return array
 */
function kriztian_portfolio_get_default_work_categories() {
	return array(
		'business-websites'            => __( 'Business Websites', 'kriztian-portfolio' ),
		'landing-pages'                => __( 'Landing Pages', 'kriztian-portfolio' ),
		'branding-systems'             => __( 'Branding Systems', 'kriztian-portfolio' ),
		'social-media-creatives'       => __( 'Social Media Creatives', 'kriztian-portfolio' ),
		'print-ready-layouts'          => __( 'Print-Ready Layouts', 'kriztian-portfolio' ),
		'apparel-merchandise-graphics' => __( 'Apparel & Merchandise Graphics', 'kriztian-portfolio' ),
	);
}

/**
 * Get fallback homepage display data for work categories.
 *
 * @return array
 */
function kriztian_portfolio_get_work_category_fallbacks() {
	return array(
		'business-websites'            => array(
			'description' => __( 'Custom websites designed to help businesses look credible, communicate clearly, and convert visitors into inquiries.', 'kriztian-portfolio' ),
			'label'       => __( 'Web Design + Development', 'kriztian-portfolio' ),
		),
		'landing-pages'                => array(
			'description' => __( 'Focused landing page designs built around campaigns, offers, lead generation, and conversion-focused messaging.', 'kriztian-portfolio' ),
			'label'       => __( 'Conversion Pages', 'kriztian-portfolio' ),
		),
		'branding-systems'             => array(
			'description' => __( 'Logo, identity, color, and visual direction systems that help brands look consistent and professional.', 'kriztian-portfolio' ),
			'label'       => __( 'Brand Identity', 'kriztian-portfolio' ),
		),
		'social-media-creatives'       => array(
			'description' => __( 'Campaign visuals, promotional graphics, and social content designs made for digital platforms.', 'kriztian-portfolio' ),
			'label'       => __( 'Digital Marketing Graphics', 'kriztian-portfolio' ),
		),
		'print-ready-layouts'          => array(
			'description' => __( 'Flyers, brochures, business cards, posters, and other layouts prepared for professional print output.', 'kriztian-portfolio' ),
			'label'       => __( 'Print Design', 'kriztian-portfolio' ),
		),
		'apparel-merchandise-graphics' => array(
			'description' => __( 'T-shirt graphics, merchandise visuals, and product-based design applications presented through polished mockups.', 'kriztian-portfolio' ),
			'label'       => __( 'Apparel + Merch', 'kriztian-portfolio' ),
		),
	);
}

/**
 * Register the Portfolio Projects post type and Work Categories taxonomy.
 */
function kriztian_portfolio_register_portfolio_project() {
	register_post_type(
		'portfolio_project',
		array(
			'labels'       => array(
				'name'               => __( 'Portfolio Projects', 'kriztian-portfolio' ),
				'singular_name'      => __( 'Portfolio Project', 'kriztian-portfolio' ),
				'add_new_item'       => __( 'Add New Portfolio Project', 'kriztian-portfolio' ),
				'edit_item'          => __( 'Edit Portfolio Project', 'kriztian-portfolio' ),
				'new_item'           => __( 'New Portfolio Project', 'kriztian-portfolio' ),
				'view_item'          => __( 'View Portfolio Project', 'kriztian-portfolio' ),
				'search_items'       => __( 'Search Portfolio Projects', 'kriztian-portfolio' ),
				'not_found'          => __( 'No portfolio projects found.', 'kriztian-portfolio' ),
				'not_found_in_trash' => __( 'No portfolio projects found in Trash.', 'kriztian-portfolio' ),
			),
			'public'       => true,
			'show_ui'      => true,
			'show_in_menu' => true,
			'show_in_rest' => true,
			'has_archive'  => 'work',
			'rewrite'      => array(
				'slug'       => 'work',
				'with_front' => false,
			),
			'menu_icon'    => 'dashicons-portfolio',
			'supports'     => array(
				'title',
				'editor',
				'excerpt',
				'thumbnail',
				'revisions',
				'page-attributes',
			),
		)
	);

	register_taxonomy(
		'work_category',
		'portfolio_project',
		array(
			'labels'            => array(
				'name'          => __( 'Work Categories', 'kriztian-portfolio' ),
				'singular_name' => __( 'Work Category', 'kriztian-portfolio' ),
				'search_items'  => __( 'Search Work Categories', 'kriztian-portfolio' ),
				'all_items'     => __( 'All Work Categories', 'kriztian-portfolio' ),
				'edit_item'     => __( 'Edit Work Category', 'kriztian-portfolio' ),
				'update_item'   => __( 'Update Work Category', 'kriztian-portfolio' ),
				'add_new_item'  => __( 'Add New Work Category', 'kriztian-portfolio' ),
				'new_item_name' => __( 'New Work Category Name', 'kriztian-portfolio' ),
				'menu_name'     => __( 'Work Categories', 'kriztian-portfolio' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'       => 'work-category',
				'with_front' => false,
			),
		)
	);

}
add_action( 'init', 'kriztian_portfolio_register_portfolio_project' );

function kriztian_seed_work_categories() {
	foreach ( kriztian_portfolio_get_default_work_categories() as $slug => $name ) {
		if ( ! term_exists( $slug, 'work_category' ) ) {
			wp_insert_term(
				$name,
				'work_category',
				array(
					'slug' => $slug,
				)
			);
		}
	}
}
add_action( 'after_switch_theme', 'kriztian_seed_work_categories' );

/**
 * Register ACF fields for portfolio projects when ACF is active.
 */
function kriztian_portfolio_register_portfolio_acf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'                   => 'group_kriztian_portfolio_project_details',
			'title'                 => __( 'Portfolio Project Details', 'kriztian-portfolio' ),
			'fields'                => array(
				array(
					'key'   => 'field_kriztian_project_subtitle',
					'label' => __( 'Project Subtitle', 'kriztian-portfolio' ),
					'name'  => 'project_subtitle',
					'type'  => 'text',
				),
				array(
					'key'  => 'field_kriztian_short_description',
					'label' => __( 'Short Description', 'kriztian-portfolio' ),
					'name' => 'short_description',
					'type' => 'textarea',
					'rows' => 3,
				),
				array(
					'key'           => 'field_kriztian_project_hero_image',
					'label'         => __( 'Project Hero Image', 'kriztian-portfolio' ),
					'name'          => 'project_hero_image',
					'type'          => 'image',
					'instructions'  => __( 'Use this for the large project presentation image on the detail page. If empty, the Featured Image will be used as fallback.', 'kriztian-portfolio' ),
					'return_format' => 'ID',
					'preview_size'  => 'large',
					'library'       => 'all',
				),
				array(
					'key'           => 'field_kriztian_motion_video',
					'label'         => __( 'Motion reel or banner', 'kriztian-portfolio' ),
					'name'          => 'motion_video',
					'type'          => 'file',
					'return_format' => 'id',
					'mime_types'    => 'mp4,webm',
					'instructions'  => __( 'For Motion projects only. Upload a cleared, captioned MP4 or WebM and use the attachment description for a transcript or visual description.', 'kriztian-portfolio' ),
				),
				array(
					'key'           => 'field_kriztian_project_role',
					'label'         => __( 'Role', 'kriztian-portfolio' ),
					'name'          => 'project_role',
					'type'          => 'text',
					'instructions'  => __( 'Example: Web Design, Front-End Development, Branding', 'kriztian-portfolio' ),
				),
				array(
					'key'           => 'field_kriztian_tools_used',
					'label'         => __( 'Tools Used', 'kriztian-portfolio' ),
					'name'          => 'tools_used',
					'type'          => 'text',
					'instructions'  => __( 'Example: WordPress, PHP, CSS, Photoshop, Illustrator', 'kriztian-portfolio' ),
				),
				array(
					'key'   => 'field_kriztian_project_year',
					'label' => __( 'Project Year', 'kriztian-portfolio' ),
					'name'  => 'project_year',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_kriztian_project_type',
					'label' => __( 'Project Type', 'kriztian-portfolio' ),
					'name'  => 'project_type',
					'type'  => 'text',
				),
				array(
					'key'           => 'field_kriztian_project_origin',
					'label'         => __( 'Project Origin', 'kriztian-portfolio' ),
					'name'          => 'project_origin',
					'type'          => 'select',
					'choices'       => array(
						'client_project'      => __( 'Client Project', 'kriztian-portfolio' ),
						'portfolio_concept'   => __( 'Portfolio Concept', 'kriztian-portfolio' ),
						'anonymized_project'  => __( 'Anonymized Project', 'kriztian-portfolio' ),
						'internal_project'    => __( 'Internal Project', 'kriztian-portfolio' ),
					),
					'default_value' => 'portfolio_concept',
					'return_format' => 'value',
				),
				array(
					'key'          => 'field_kriztian_project_industry',
					'label'        => __( 'Industry', 'kriztian-portfolio' ),
					'name'         => 'project_industry',
					'type'         => 'text',
					'placeholder'  => __( 'Service Business, Real Estate, Advertising, Apparel, Education, Healthcare, Local Business', 'kriztian-portfolio' ),
					'instructions' => __( 'Helps viewers understand what kind of business or project the work represents.', 'kriztian-portfolio' ),
				),
				array(
					'key'           => 'field_kriztian_case_study_level',
					'label'         => __( 'Case Study Level', 'kriztian-portfolio' ),
					'name'          => 'case_study_level',
					'type'          => 'select',
					'choices'       => array(
						'standard_showcase'   => __( 'Standard Showcase', 'kriztian-portfolio' ),
						'featured_case_study' => __( 'Featured Case Study', 'kriztian-portfolio' ),
					),
					'default_value' => 'standard_showcase',
					'return_format' => 'value',
				),
				array(
					'key'   => 'field_kriztian_external_link',
					'label' => __( 'Approved public website URL', 'kriztian-portfolio' ),
					'name'  => 'external_link',
					'type'  => 'url',
				),
				array(
					'key' => 'field_kriztian_demo_url',
					'label' => 'Approved public demo URL',
					'name' => 'demo_url',
					'type' => 'url',
				),
				array(
					'key' => 'field_kriztian_featured_project',
					'label' => __( 'Featured Project', 'kriztian-portfolio' ),
					'name' => 'featured_project',
					'type' => 'true_false',
					'ui' => 1,
				),
				array(
					'key'           => 'field_kriztian_thumbnail_label',
					'label'         => __( 'Thumbnail Label', 'kriztian-portfolio' ),
					'name'          => 'thumbnail_label',
					'type'          => 'text',
					'instructions'  => __( 'Example: Website Design, Branding, Print Design', 'kriztian-portfolio' ),
				),
				array(
					'key'           => 'field_kriztian_thumbnail_style',
					'label'         => __( 'Thumbnail Style', 'kriztian-portfolio' ),
					'name'          => 'thumbnail_style',
					'type'          => 'select',
					'choices'       => array(
						'device_mockup'  => __( 'Device Mockup', 'kriztian-portfolio' ),
						'brand_board'    => __( 'Brand Board', 'kriztian-portfolio' ),
						'social_grid'    => __( 'Social Grid', 'kriztian-portfolio' ),
						'print_mockup'   => __( 'Print Mockup', 'kriztian-portfolio' ),
						'apparel_mockup' => __( 'Apparel Mockup', 'kriztian-portfolio' ),
						'standard'       => __( 'Standard', 'kriztian-portfolio' ),
					),
					'default_value' => 'standard',
					'return_format' => 'value',
				),
				array(
					'key'   => 'field_kriztian_project_problem',
					'label' => __( 'Problem', 'kriztian-portfolio' ),
					'name'  => 'project_problem',
					'type'  => 'textarea',
					'rows'  => 4,
				),
				array(
					'key'   => 'field_kriztian_project_goal',
					'label' => __( 'Goal', 'kriztian-portfolio' ),
					'name'  => 'project_goal',
					'type'  => 'textarea',
					'rows'  => 4,
				),
				array(
					'key'   => 'field_kriztian_project_solution',
					'label' => __( 'Solution', 'kriztian-portfolio' ),
					'name'  => 'project_solution',
					'type'  => 'textarea',
					'rows'  => 4,
				),
				array(
					'key'   => 'field_kriztian_project_outcome',
					'label' => __( 'Outcome', 'kriztian-portfolio' ),
					'name'  => 'project_outcome',
					'type'  => 'textarea',
					'rows'  => 4,
				),
				array(
					'key'          => 'field_kriztian_result_confirmed',
					'label'        => __( 'Show verified result', 'kriztian-portfolio' ),
					'name'         => 'project_result_confirmed',
					'type'         => 'true_false',
					'instructions' => __( 'Only enable for a documented outcome you have permission to share.', 'kriztian-portfolio' ),
					'conditional_logic' => array(
						array(
							array(
								'field'    => 'field_kriztian_project_outcome',
								'operator' => '!=empty',
							),
						),
					),
				),
			),
			'location'              => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'portfolio_project',
					),
				),
			),
			'menu_order'            => 0,
			'position'              => 'normal',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'active'                => true,
			'show_in_rest'          => 1,
		)
	);

	acf_add_local_field_group(
		array(
			'key'                   => 'group_kriztian_work_category_details',
			'title'                 => __( 'Work Category Details', 'kriztian-portfolio' ),
			'fields'                => array(
				array(
					'key'           => 'field_kriztian_category_featured_image',
					'label'         => __( 'Category Featured Image', 'kriztian-portfolio' ),
					'name'          => 'category_featured_image',
					'type'          => 'image',
					'return_format' => 'array',
					'preview_size'  => 'medium',
					'library'       => 'all',
				),
				array(
					'key'   => 'field_kriztian_category_short_description',
					'label' => __( 'Category Short Description', 'kriztian-portfolio' ),
					'name'  => 'category_short_description',
					'type'  => 'textarea',
					'rows'  => 3,
				),
				array(
					'key' => 'field_kriztian_category_software',
					'label' => 'Group with software and applications',
					'name' => 'category_software',
					'type' => 'true_false',
					'ui' => 1,
				),
				array(
					'key'   => 'field_kriztian_category_archive_only',
					'name'  => 'category_archive_only',
					'label' => 'Exclude from homepage',
					'type'  => 'true_false',
				),
				array(
					'key'           => 'field_kriztian_category_display_order',
					'instructions'  => 'Lower positive numbers appear first on the homepage. Leave at zero for automatic ordering.',
					'label'         => __( 'Category Display Order', 'kriztian-portfolio' ),
					'name'          => 'category_display_order',
					'type'          => 'number',
					'default_value' => 0,
				),
				array(
					'key'          => 'field_kriztian_category_card_label',
					'label'        => __( 'Category Card Label', 'kriztian-portfolio' ),
					'name'         => 'category_card_label',
					'type'         => 'text',
					'instructions' => __( 'Example: Web Design + Development', 'kriztian-portfolio' ),
				),
				array(
					'key'           => 'field_kriztian_category_cta_label',
					'label'         => __( 'Category CTA Label', 'kriztian-portfolio' ),
					'name'          => 'category_cta_label',
					'type'          => 'text',
					'default_value' => __( 'View Work', 'kriztian-portfolio' ),
				),
			),
			'location'              => array(
				array(
					array(
						'param'    => 'taxonomy',
						'operator' => '==',
						'value'    => 'work_category',
					),
				),
			),
			'menu_order'            => 0,
			'position'              => 'normal',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'active'                => true,
			'show_in_rest'          => 1,
		)
	);
}
add_action( 'acf/init', 'kriztian_portfolio_register_portfolio_acf_fields' );

/**
 * Safely get an ACF-backed field value without requiring ACF.
 *
 * @param string   $field_name Field name.
 * @param int|null $post_id Post ID.
 * @param mixed    $default Default value.
 * @return mixed
 */
function kriztian_portfolio_get_project_field( $field_name, $post_id = null, $default = '' ) {
	$post_id = $post_id ? absint( $post_id ) : get_the_ID();

	if ( function_exists( 'get_field' ) ) {
		$value = get_field( $field_name, $post_id );
	} else {
		$value = get_post_meta( $post_id, $field_name, true );
	}

	if ( '' === $value || null === $value || false === $value ) {
		return $default;
	}

	return $value;
}

/**
 * Normalize gallery values into ordered attachment IDs.
 *
 * @param mixed $gallery_value Gallery value from native meta or legacy ACF.
 * @return int[]
 */
function kriztian_portfolio_normalize_gallery_ids( $gallery_value ) {
	if ( empty( $gallery_value ) ) {
		return array();
	}

	if ( is_string( $gallery_value ) ) {
		$gallery_value = explode( ',', $gallery_value );
	}

	if ( ! is_array( $gallery_value ) ) {
		return array();
	}

	$gallery_ids = array();

	foreach ( $gallery_value as $gallery_item ) {
		$attachment_id = is_array( $gallery_item ) && ! empty( $gallery_item['ID'] ) ? absint( $gallery_item['ID'] ) : absint( $gallery_item );

		if ( $attachment_id && wp_attachment_is_image( $attachment_id ) ) {
			$gallery_ids[] = $attachment_id;
		}
	}

	return array_values( array_unique( $gallery_ids ) );
}

/**
 * Get supported case study section layouts.
 *
 * @return array
 */
function kriztian_portfolio_get_case_study_layouts() {
	return array(
		'before_after'      => __( 'Before / After', 'kriztian-portfolio' ),
		'desktop_mobile'    => __( 'Desktop + Mobile', 'kriztian-portfolio' ),
		'featured_visual'   => __( 'Featured Visual', 'kriztian-portfolio' ),
		'two_column_grid'   => __( 'Two-Column Grid', 'kriztian-portfolio' ),
		'three_column_grid' => __( 'Three-Column Grid', 'kriztian-portfolio' ),
		'thumbnail_gallery' => __( 'Thumbnail Gallery', 'kriztian-portfolio' ),
		'full_width_image'  => __( 'Full-Width Image', 'kriztian-portfolio' ),
	);
}

/**
 * Normalize case study section data.
 *
 * @param mixed $sections Raw section data.
 * @return array
 */
function kriztian_portfolio_normalize_case_study_sections( $sections ) {
	if ( empty( $sections ) ) {
		return array();
	}

	if ( is_string( $sections ) ) {
		$decoded_sections = json_decode( $sections, true );
		$sections         = is_array( $decoded_sections ) ? $decoded_sections : array();
	}

	if ( ! is_array( $sections ) ) {
		return array();
	}

	$layouts             = kriztian_portfolio_get_case_study_layouts();
	$normalized_sections = array();

	foreach ( $sections as $section ) {
		if ( ! is_array( $section ) ) {
			continue;
		}

		$layout = isset( $section['layout'] ) ? sanitize_key( $section['layout'] ) : 'featured_visual';

		if ( ! isset( $layouts[ $layout ] ) ) {
			$layout = 'featured_visual';
		}

		$items = array();

		if ( ! empty( $section['items'] ) && is_array( $section['items'] ) ) {
			foreach ( $section['items'] as $item ) {
				if ( ! is_array( $item ) ) {
					continue;
				}

				$attachment_id = ! empty( $item['attachment_id'] ) ? absint( $item['attachment_id'] ) : 0;

				if ( ! $attachment_id || ! wp_attachment_is_image( $attachment_id ) ) {
					continue;
				}

				$items[] = array(
					'attachment_id' => $attachment_id,
					'label'         => isset( $item['label'] ) ? sanitize_text_field( $item['label'] ) : '',
					'caption'       => isset( $item['caption'] ) ? sanitize_textarea_field( $item['caption'] ) : '',
				);
			}
		}

		if ( empty( $items ) ) {
			continue;
		}

		$normalized_sections[] = array(
			'title'       => isset( $section['title'] ) ? sanitize_text_field( $section['title'] ) : '',
			'description' => isset( $section['description'] ) ? sanitize_textarea_field( $section['description'] ) : '',
			'layout'      => $layout,
			'items'       => $items,
		);
	}

	return $normalized_sections;
}

/**
 * Register native Project Gallery meta box for portfolio projects.
 */
function kriztian_portfolio_register_project_gallery_meta_box() {
	add_meta_box(
		'kriztian-project-gallery',
		__( 'Project Gallery', 'kriztian-portfolio' ),
		'kriztian_portfolio_render_project_gallery_meta_box',
		'portfolio_project',
		'normal',
		'default'
	);

	add_meta_box(
		'kriztian-case-study-sections',
		__( 'Legacy case study sections', 'kriztian-portfolio' ),
		'kriztian_portfolio_render_case_study_sections_meta_box',
		'portfolio_project',
		'normal',
		'default'
	);
}
add_action( 'add_meta_boxes_portfolio_project', 'kriztian_portfolio_register_project_gallery_meta_box' );

/**
 * Render native Project Gallery meta box.
 *
 * @param WP_Post $post Current post.
 */
function kriztian_portfolio_render_project_gallery_meta_box( $post ) {
	wp_nonce_field( 'kriztian_project_gallery_save', 'kriztian_project_gallery_nonce' );
	foreach ( array( 'general', 'desktop', 'tablet', 'mobile' ) as $group ) :
	$key = 'general' === $group ? '_project_gallery_ids' : '_project_' . $group . '_ids';
	if ( 'general' === $group && ! metadata_exists( 'post', $post->ID, $key ) ) {
		$key = 'project_gallery';
	}
	$gallery_ids = kriztian_portfolio_normalize_gallery_ids( get_post_meta( $post->ID, $key, true ) );

	?>
	<details <?php echo $gallery_ids || 'general' === $group ? 'open' : ''; ?>>
	<summary><strong><?php echo esc_html( ucfirst( $group ) ); ?></strong></summary>
	<div class="kriztian-project-gallery" data-project-gallery>
		<input
			type="hidden"
			name="kriztian_gallery[<?php echo esc_attr( $group ); ?>]"
			value="<?php echo esc_attr( implode( ',', $gallery_ids ) ); ?>"
			data-project-gallery-input
		>

		<p class="kriztian-project-gallery__description">
			<?php esc_html_e( 'Select up to 20 images for the showcase. Drag thumbnails to reorder them.', 'kriztian-portfolio' ); ?>
		</p>

		<div class="kriztian-project-gallery__actions">
			<button type="button" class="button button-primary" data-project-gallery-add>
				<?php esc_html_e( 'Add Images', 'kriztian-portfolio' ); ?>
			</button>
			<button type="button" class="button" data-project-gallery-clear>
				<?php esc_html_e( 'Clear Gallery', 'kriztian-portfolio' ); ?>
			</button>
		</div>

		<ul class="kriztian-project-gallery__grid" data-project-gallery-list>
			<?php foreach ( $gallery_ids as $attachment_id ) : ?>
				<li class="kriztian-project-gallery__item" draggable="true" data-attachment-id="<?php echo esc_attr( $attachment_id ); ?>">
					<div class="kriztian-project-gallery__thumb">
						<?php echo wp_get_attachment_image( $attachment_id, 'thumbnail', false, array( 'loading' => 'lazy' ) ); ?>
					</div>
					<button type="button" class="button-link-delete kriztian-project-gallery__remove" data-project-gallery-remove>
						<?php esc_html_e( 'Remove', 'kriztian-portfolio' ); ?>
					</button>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
	</details>
	<?php endforeach;
}

/**
 * Render native Case Study Sections meta box.
 *
 * @param WP_Post $post Current post.
 */
function kriztian_portfolio_render_case_study_sections_meta_box( $post ) {
	$sections = kriztian_portfolio_normalize_case_study_sections( get_post_meta( $post->ID, '_case_study_sections', true ) );
	$layouts  = kriztian_portfolio_get_case_study_layouts();

	wp_nonce_field( 'kriztian_case_study_sections_save', 'kriztian_case_study_sections_nonce' );
	?>
	<div class="kriztian-case-sections" data-case-study-sections>
		<input
			type="hidden"
			name="kriztian_case_study_sections"
			value="<?php echo esc_attr( wp_json_encode( $sections ) ); ?>"
			data-case-study-sections-input
		>

		<p class="kriztian-case-sections__description">
			<?php esc_html_e( 'Build modular visual sections for featured case studies. Add images, labels, captions, and choose a layout per section.', 'kriztian-portfolio' ); ?>
		</p>

		<div class="kriztian-case-sections__actions">
			<button type="button" class="button button-primary" data-case-study-add-section>
				<?php esc_html_e( 'Add Section', 'kriztian-portfolio' ); ?>
			</button>
		</div>

		<div class="kriztian-case-sections__list" data-case-study-sections-list>
			<?php foreach ( $sections as $section_index => $section ) : ?>
				<div class="kriztian-case-section" data-case-study-section draggable="true">
					<div class="kriztian-case-section__header">
						<span class="kriztian-case-section__handle" aria-hidden="true">Drag</span>
						<button type="button" class="button-link kriztian-case-section__toggle" data-case-study-toggle>
							<span data-case-study-section-summary><?php echo esc_html( $section['title'] ? $section['title'] : sprintf( __( 'Section %d', 'kriztian-portfolio' ), $section_index + 1 ) ); ?></span>
						</button>
						<div class="kriztian-case-section__header-actions">
							<button type="button" class="button" data-case-study-duplicate-section><?php esc_html_e( 'Duplicate', 'kriztian-portfolio' ); ?></button>
							<button type="button" class="button-link-delete" data-case-study-remove-section><?php esc_html_e( 'Remove Section', 'kriztian-portfolio' ); ?></button>
						</div>
					</div>

					<div class="kriztian-case-section__body">
						<label>
							<span><?php esc_html_e( 'Section Title', 'kriztian-portfolio' ); ?></span>
							<input type="text" value="<?php echo esc_attr( $section['title'] ); ?>" data-case-study-title>
						</label>

						<label>
							<span><?php esc_html_e( 'Short Description', 'kriztian-portfolio' ); ?></span>
							<textarea rows="3" data-case-study-description><?php echo esc_textarea( $section['description'] ); ?></textarea>
						</label>

						<label>
							<span><?php esc_html_e( 'Layout', 'kriztian-portfolio' ); ?></span>
							<select data-case-study-layout>
								<?php foreach ( $layouts as $layout_value => $layout_label ) : ?>
									<option value="<?php echo esc_attr( $layout_value ); ?>" <?php selected( $section['layout'], $layout_value ); ?>>
										<?php echo esc_html( $layout_label ); ?>
									</option>
								<?php endforeach; ?>
							</select>
						</label>

						<div class="kriztian-case-section__media">
							<div class="kriztian-case-section__media-actions">
								<button type="button" class="button" data-case-study-add-images><?php esc_html_e( 'Add Images', 'kriztian-portfolio' ); ?></button>
							</div>
							<ul class="kriztian-case-section__items" data-case-study-items>
								<?php foreach ( $section['items'] as $item ) : ?>
									<li class="kriztian-case-item" draggable="true" data-attachment-id="<?php echo esc_attr( $item['attachment_id'] ); ?>">
										<span class="kriztian-case-item__handle" aria-hidden="true">Drag</span>
										<div class="kriztian-case-item__thumb">
											<?php echo wp_get_attachment_image( $item['attachment_id'], 'thumbnail', false, array( 'loading' => 'lazy' ) ); ?>
										</div>
										<div class="kriztian-case-item__fields">
											<label>
												<span><?php esc_html_e( 'Label', 'kriztian-portfolio' ); ?></span>
												<input type="text" value="<?php echo esc_attr( $item['label'] ); ?>" data-case-study-item-label>
											</label>
											<label>
												<span><?php esc_html_e( 'Caption', 'kriztian-portfolio' ); ?></span>
												<textarea rows="2" data-case-study-item-caption><?php echo esc_textarea( $item['caption'] ); ?></textarea>
											</label>
											<button type="button" class="button-link-delete" data-case-study-remove-image><?php esc_html_e( 'Remove Image', 'kriztian-portfolio' ); ?></button>
										</div>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
}

/**
 * Save native Project Gallery meta.
 *
 * @param int $post_id Current post ID.
 */
function kriztian_portfolio_save_project_gallery_meta( $post_id ) {
	if ( ! isset( $_POST['kriztian_project_gallery_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['kriztian_project_gallery_nonce'] ) ), 'kriztian_project_gallery_save' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	foreach ( array( 'general', 'desktop', 'tablet', 'mobile' ) as $group ) {
		$value = $_POST['kriztian_gallery'][ $group ] ?? null;
		if ( ! is_string( $value ) ) {
			continue;
		}
		$key = 'general' === $group ? '_project_gallery_ids' : '_project_' . $group . '_ids';
		$ids = kriztian_portfolio_normalize_gallery_ids( sanitize_text_field( wp_unslash( $value ) ) );
		update_post_meta( $post_id, $key, implode( ',', array_slice( $ids, 0, 20 ) ) );
	}
}
add_action( 'save_post_portfolio_project', 'kriztian_portfolio_save_project_gallery_meta' );

/**
 * Save native Case Study Sections meta.
 *
 * @param int $post_id Current post ID.
 */
function kriztian_portfolio_save_case_study_sections_meta( $post_id ) {
	if ( ! isset( $_POST['kriztian_case_study_sections_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['kriztian_case_study_sections_nonce'] ) ), 'kriztian_case_study_sections_save' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$raw_sections = isset( $_POST['kriztian_case_study_sections'] ) ? wp_unslash( $_POST['kriztian_case_study_sections'] ) : '';
	$sections     = kriztian_portfolio_normalize_case_study_sections( $raw_sections );

	if ( empty( $sections ) ) {
		delete_post_meta( $post_id, '_case_study_sections' );
		return;
	}

	// WordPress unslashes metadata before storing it. Preserve JSON escapes.
	update_post_meta( $post_id, '_case_study_sections', wp_slash( wp_json_encode( $sections ) ) );
}
add_action( 'save_post_portfolio_project', 'kriztian_portfolio_save_case_study_sections_meta' );

/**
 * Safely get an ACF-backed taxonomy field value without requiring ACF.
 *
 * @param string  $field_name Field name.
 * @param WP_Term $term Term object.
 * @param mixed   $default Default value.
 * @return mixed
 */
function kriztian_portfolio_get_work_category_field( $field_name, $term, $default = '' ) {
	if ( ! $term instanceof WP_Term ) {
		return $default;
	}

	if ( function_exists( 'get_field' ) ) {
		$value = get_field( $field_name, $term );
	} else {
		$value = get_term_meta( $term->term_id, $field_name, true );
	}

	if ( '' === $value || null === $value || false === $value ) {
		return $default;
	}

	return $value;
}

/**
 * Get the first work category for a portfolio project.
 *
 * @param int|null $post_id Post ID.
 * @return WP_Term|null
 */
function kriztian_portfolio_get_first_work_category( $post_id = null ) {
	$post_id = $post_id ? absint( $post_id ) : get_the_ID();
	$terms   = get_the_terms( $post_id, 'work_category' );

	if ( empty( $terms ) || is_wp_error( $terms ) ) {
		return null;
	}

	return array_shift( $terms );
}

/**
 * Query featured portfolio projects.
 *
 * @param int $limit Number of projects to return.
 * @return WP_Query
 */
function kriztian_portfolio_get_featured_portfolio_projects( $limit = 3 ) {
	return new WP_Query(
		array(
			'post_type'      => 'portfolio_project',
			'posts_per_page' => absint( $limit ),
			'meta_key'       => 'featured_project',
			'meta_value'     => '1',
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
		)
	);
}

/**
 * Get approved Work Categories for the homepage Featured Work section.
 *
 * @return array
 */
function kriztian_get_work_categories_for_homepage( $library = false ) {
	$terms = get_terms( array( 'taxonomy' => 'work_category', 'hide_empty' => true ) );
	if ( is_wp_error( $terms ) ) {
		return array();
	}
	$fallbacks          = kriztian_portfolio_get_work_category_fallbacks();
	$categories         = array();
	$default_position   = 0;

	foreach ( $terms as $term ) {
		$slug = $term->slug;
		if ( ! $library && get_term_meta( $term->term_id, 'category_archive_only', true ) ) {
			continue;
		}

		$featured_image = kriztian_portfolio_get_work_category_field( 'category_featured_image', $term, array() );
		$description    = kriztian_portfolio_get_work_category_field( 'category_short_description', $term );
		$display_order  = kriztian_portfolio_get_work_category_field( 'category_display_order', $term, '' );
		$card_label     = kriztian_portfolio_get_work_category_field( 'category_card_label', $term );
		$cta_label      = kriztian_portfolio_get_work_category_field( 'category_cta_label', $term );
		$term_link      = get_term_link( $term );

		if ( ! $description && isset( $fallbacks[ $slug ]['description'] ) ) {
			$description = $fallbacks[ $slug ]['description'];
		}

		if ( ! $card_label && isset( $fallbacks[ $slug ]['label'] ) ) {
			$card_label = $fallbacks[ $slug ]['label'];
		}

		if ( ! $cta_label ) {
			$cta_label = __( 'View Work', 'kriztian-portfolio' );
		}

		$sort_order = is_numeric( $display_order ) && 0 < (int) $display_order ? (int) $display_order : 1000 + $default_position;

		$categories[] = array(
			'term'           => $term,
			'archive_link'   => is_wp_error( $term_link ) ? '' : $term_link,
			'featured_image' => $featured_image,
			'description'    => $description ?: $term->description,
			'card_label'     => $card_label,
			'cta_label'      => $cta_label,
			'project_count'  => (int) $term->count,
			'sort_order'     => $sort_order,
			'default_order'  => $default_position,
		);

		$default_position++;
	}

	usort(
		$categories,
		function ( $left, $right ) {
			if ( $left['sort_order'] === $right['sort_order'] ) {
				return $left['default_order'] <=> $right['default_order'];
			}

			return $left['sort_order'] <=> $right['sort_order'];
		}
	);

	return $categories;
}

/** Keep the Motion archive private until the first published project is ready. */
add_action( 'template_redirect', function () {
	global $wp_query;

	if ( is_tax( 'work_category', 'motion' ) && ! have_posts() ) {
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
	}
}, 1 );

/** Use native order, with stable publication date ordering for ties. */
add_action( 'pre_get_posts', function ( $query ) {
	if ( ! is_admin() && $query->is_main_query() && $query->is_tax( 'work_category' ) ) {
		$query->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'DESC' ) );
	}
} );
