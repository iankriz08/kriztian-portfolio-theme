<?php
get_header();
while ( have_posts() ) :
	the_post();
	$id = get_the_ID();
	$terms = get_the_terms( $id, 'work_category' );
	$terms = is_array( $terms ) ? $terms : array();
	$slug = isset( $_GET['collection'] ) && is_string( $_GET['collection'] ) ? sanitize_title( wp_unslash( $_GET['collection'] ) ) : '';
	$term = current( wp_list_filter( $terms, array( 'slug' => $slug ) ) ) ?: ( $terms[0] ?? null );
	$video_id = has_term( 'motion', 'work_category', $id ) ? absint( get_post_meta( $id, 'motion_video', true ) ) : 0;
	$video_url = $video_id && in_array( get_post_mime_type( $video_id ), array( 'video/mp4', 'video/webm' ), true )
		? wp_get_attachment_url( $video_id ) : false;
	$groups = array();
	foreach ( array( 'gallery', 'desktop', 'tablet', 'mobile' ) as $key ) {
		$meta = '_project_' . $key . '_ids';
		if ( 'gallery' === $key && ! metadata_exists( 'post', $id, $meta ) ) {
			$meta = 'project_gallery';
		}
		$ids = kriztian_portfolio_normalize_gallery_ids( get_post_meta( $id, $meta, true ) );
		if ( $ids ) {
			$groups[ $key ] = $ids;
		}
	}
	if ( ! $groups ) {
		$legacy = kriztian_portfolio_normalize_case_study_sections( get_post_meta( $id, '_case_study_sections', true ) );
		$images = array_column( array_merge( ...array_column( $legacy, 'items' ) ), 'attachment_id' );
		if ( $images || ! $video_url ) {
			$groups['gallery'] = $images ?: array_filter( array( get_post_thumbnail_id() ) );
		}
	}
	$project_slug = get_post_field( 'post_name', $id );
	$selection    = kb_selected_projects()[ $project_slug ] ?? null;
	$captures     = 'tcpi-engineering-manpower' === $project_slug ? kb_tcpi_previews() : array();
	$cover_id     = 0;
	if ( 'esb-social' === $project_slug && count( $groups['gallery'] ?? array() ) > 1
		&& 'kb3-esb-social-presentation.webp' === wp_basename( get_attached_file( $groups['gallery'][0] ) ) ) {
		$cover_id = array_shift( $groups['gallery'] );
	}
	?>
	<main id="primary" class="portfolio-archive">
		<div class="portfolio-archive__inner work-library">
			<nav aria-label="Breadcrumb" class="work-path">
				<a href="<?php echo esc_url( get_post_type_archive_link( 'portfolio_project' ) ); ?>">All Work</a>
				<?php if ( $term ) : ?>
					/ <a href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?></a>
				<?php endif; ?>
			</nav>
			<?php
			$summary   = get_post_meta( $id, 'short_description', true ) ?: get_the_excerpt();
			if ( $selection ) {
				get_template_part( 'template-parts/project-brief', null, array(
					'status'  => $selection[2],
					'summary' => $summary,
					'slug'    => $project_slug,
					'cover'   => $cover_id,
					'captures' => $captures,
				) );
			} else {
				?>
				<h1 class="portfolio-archive__title"><?php the_title(); ?></h1>
				<p class="portfolio-archive__copy"><?php echo esc_html( $summary ); ?></p>
			<?php } ?>
			<?php foreach ( array( 'external_link' => 'View Website', 'demo_url' => 'View Live Demo' ) as $key => $label ) :
				$url = get_post_meta( $id, $key, true );
				if ( $url && wp_http_validate_url( $url ) ) : ?>
					<a class="work-action" target="_blank" rel="noopener noreferrer" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?> &#8599;</a>
				<?php endif;
			endforeach; ?>
			<?php if ( $video_url ) :
				$transcript = trim( wp_strip_all_tags( get_post_field( 'post_content', $video_id ) ) ); ?>
				<div class="project-motion">
					<video controls playsinline preload="none" aria-label="<?php echo esc_attr( get_the_title() ); ?>"
						poster="<?php echo esc_url( get_the_post_thumbnail_url( $id, 'large' ) ); ?>"
						src="<?php echo esc_url( $video_url ); ?>"></video>
					<?php if ( $transcript ) : ?>
						<details>
							<summary><?php esc_html_e( 'Video description', 'kriztian-portfolio' ); ?></summary>
							<p><?php echo esc_html( $transcript ); ?></p>
						</details>
					<?php endif; ?>
				</div>
			<?php endif; ?>
			<?php if ( $cover_id ) : ?>
				<h2 class="library-heading">Campaign artwork</h2>
			<?php endif; ?>
			<?php if ( count( $groups ) > 1 ) : ?>
				<div class="device-picker" role="group" aria-label="Preview size" hidden>
					<?php foreach ( $groups as $key => $ids ) : ?>
						<button type="button" aria-controls="preview-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( 'gallery' === $key ? ( isset( $captures['overview'] ) ? 'Full page' : 'Overview' ) : ucfirst( $key ) ); ?></button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<?php foreach ( $groups as $key => $ids ) : ?>
				<div id="preview-<?php echo esc_attr( $key ); ?>" class="showcase<?php echo has_term( 'apparel-merchandise-graphics', 'work_category', $id ) ? ' showcase--garments' : ''; ?>">
					<?php
					// Captions formatted as "Collection | Item" can group a mixed gallery.
					$captions = array_map( 'wp_get_attachment_caption', $ids );
					$collections = array_map( static function ( $caption ) {
						return strpos( (string) $caption, ' | ' ) !== false ? explode( ' | ', $caption, 2 )[0] : '';
					}, $captions );
					$grouped = count( array_unique( array_filter( $collections ) ) ) > 1;
					$group_sizes = array_count_values( $collections );
					if ( $grouped && 'minc-employee-welcome-pack-concepts' === $project_slug ) : ?>
						<nav class="concept-index" aria-label="Welcome pack concepts">
							<?php foreach ( array_unique( array_filter( $collections ) ) as $name ) : ?>
								<a href="#concept-<?php echo esc_attr( sanitize_title( $name ) ); ?>"><?php echo esc_html( $name ); ?></a>
							<?php endforeach; ?>
						</nav>
					<?php endif;
					$previous = '';
					foreach ( $ids as $index => $attachment ) :
						$collection = $collections[ $index ];
						if ( $grouped && $collection && $previous !== $collection ) : ?>
							<h2 class="showcase-heading" id="concept-<?php echo esc_attr( sanitize_title( $collection ) ); ?>"><?php echo esc_html( $collection ); ?></h2>
						<?php endif;
						$previous = $collection;
						// A lone final item in both two- and three-column layouts.
						$last_in_group = ( $collections[ $index + 1 ] ?? null ) !== $collection;
						$wide = $grouped && $last_in_group && 1 === $group_sizes[ $collection ] % 6;
						$caption = $captions[ $index ];
						if ( $collection && ( $grouped || $collection === get_the_title() ) ) {
							$caption = explode( ' | ', $caption, 2 )[1];
						}
						$alt = get_post_meta( $attachment, '_wp_attachment_image_alt', true ) ?: get_the_title() . ' ' . $key . ' ' . ( $index + 1 );
						// Replace only the known padded exports, never new gallery uploads.
						$device = 'gallery' === $key ? 'overview' : $key;
						$source = isset( $captures[ $device ] ) && "kb3-tcpi-engineering-manpower-{$device}.webp" === wp_basename( get_attached_file( $attachment ) );
						if ( $source ) {
							$attachment = $captures[ $device ];
							$caption = 'overview' === $device ? 'Full homepage proposal' : ucfirst( $device ) . ' layout';
							$alt = get_the_title() . ': ' . $caption;
						} elseif ( $cover_id ) {
							$board = wp_basename( get_attached_file( $attachment ) );
							$labels = array(
								'kb3-esb-social-art-0.webp' => 'Social media graphics',
								'kb3-esb-social-art-1.webp' => 'Meta ads for Facebook and Instagram',
							);
							if ( isset( $labels[ $board ] ) ) {
								$caption = $labels[ $board ] . ' for Herb DC and Pizza Boli’s';
								$alt = $caption;
							}
						}
						$zoom_url = wp_get_original_image_url( $attachment ) ?: wp_get_attachment_url( $attachment );
						?>
						<figure<?php echo $wide ? ' class="showcase-wide"' : ''; ?>>
							<a <?php if ( $source ) : ?>class="device-source"<?php endif; ?> href="<?php echo esc_url( $zoom_url ); ?>" aria-label="<?php echo esc_attr( 'Enlarge: ' . $alt ); ?>">
								<?php echo wp_get_attachment_image( $attachment, $source ? 'full' : 'large', false, array( 'alt' => $alt, 'sizes' => 'auto, (min-width: 1200px) 1120px, 100vw', 'loading' => ( 'gallery' === $key && 0 === $index ) ? 'eager' : 'lazy' ) ); ?>
							</a>
							<?php if ( $caption ) : ?>
								<figcaption><?php echo esc_html( $caption ); ?></figcaption>
							<?php endif; ?>
						</figure>
					<?php endforeach; ?>
				</div>
			<?php endforeach; ?>
			<dialog class="art-viewer" aria-label="Project images">
				<div class="art-stage"><img alt="" draggable="false"></div>
				<p class="art-caption"></p>
				<div class="art-tools">
					<button aria-label="Previous image" data-action="prev">&larr;</button>
					<output></output>
					<button aria-label="Next image" data-action="next">&rarr;</button>
					<button aria-label="Zoom out" data-action="out">&minus;</button>
					<button data-action="fit">Fit</button>
					<button aria-label="Zoom in" data-action="in">+</button>
					<button aria-label="Close" data-action="close" autofocus>&times;</button>
				</div>
			</dialog>
			<?php if ( $term ) :
				$related = new WP_Query( array( 'post_type' => 'portfolio_project', 'work_category' => $term->slug, 'post__not_in' => array( $id ), 'posts_per_page' => 3, 'no_found_rows' => true ) );
				if ( $related->have_posts() ) : ?>
					<h2 class="library-heading">More in <?php echo esc_html( $term->name ); ?></h2>
					<div class="portfolio-grid">
						<?php while ( $related->have_posts() ) :
							$related->the_post();
							get_template_part( 'template-parts/portfolio-card', null, array( 'term' => $term ) );
						endwhile; ?>
					</div>
				<?php endif;
				wp_reset_postdata();
			endif; ?>
			<a class="hero-section__button hero-section__button--primary showcase-cta" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">Start a Project &rarr;</a>
		</div>
	</main>
<?php endwhile;
get_footer();
