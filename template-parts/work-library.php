<?php
$library = ! empty( $args['library'] );
$groups = array( 'Creative work' => array(), 'Software & applications' => array() );
foreach ( kriztian_get_work_categories_for_homepage( $library ) as $entry ) {
	$term = $entry['term'];
	$software = in_array( $term->slug, array( 'software-development', 'web-applications' ), true );
	if ( ! $library && $software ) {
		continue;
	}
	$image = $entry['featured_image'];
	$id = absint( is_array( $image ) ? ( $image['ID'] ?? 0 ) : $image );
	if ( ! wp_attachment_is_image( $id ) ) {
		$projects = get_posts( array( 'post_type' => 'portfolio_project', 'work_category' => $term->slug, 'numberposts' => 1, 'meta_key' => '_thumbnail_id' ) );
		$id = $projects ? get_post_thumbnail_id( $projects[0] ) : 0;
	}
	if ( $id && $entry['archive_link'] ) {
		$groups[ $software ? 'Software & applications' : 'Creative work' ][] = array( $term, $id, $entry['archive_link'] );
	}
}
foreach ( $groups as $heading => $items ) :
	if ( ! $items ) {
		continue;
	}
	if ( $library ) : ?>
		<h2 class="library-heading"><?php echo esc_html( $heading ); ?></h2>
	<?php endif; ?>
	<div class="featured-work__grid">
		<?php foreach ( $library ? $items : array_slice( $items, 0, 6 ) as list( $term, $id, $url ) ) : ?>
			<a class="work-tile" href="<?php echo esc_url( $url ); ?>">
				<span class="work-art"><?php echo wp_get_attachment_image( $id, 'large', false, array( 'alt' => '', 'sizes' => '(min-width: 1024px) 33vw, (min-width: 640px) 50vw, 100vw' ) ); ?></span>
				<h3><?php echo esc_html( $term->name ); ?></h3>
				<span class="work-action">View Projects <span aria-hidden="true">&rarr;</span></span>
			</a>
		<?php endforeach; ?>
	</div>
<?php endforeach; ?>
