<?php
$selections = kb_selected_projects();
?>
<section class="edition" id="selected" aria-labelledby="selected-title">
	<h2 id="selected-title">Selected Projects</h2>
	<div class="picks">
	<?php foreach ( $selections as $slug => list( $name, $role, $status ) ) :
		$item = get_page_by_path( $slug, OBJECT, 'portfolio_project' );
		if ( ! $item || ! is_post_publicly_viewable( $item ) || post_password_required( $item ) ) {
			continue;
		} ?>
		<a class="work-tile" href="<?php echo esc_url( get_permalink( $item ) ); ?>">
			<span class="work-art">
				<?php if ( 'tcpi-engineering-manpower' === $slug ) : ?>
					<?php get_template_part( 'template-parts/tcpi-thumbnail' ); ?>
				<?php else : ?>
					<img src="<?php echo esc_url( kriztian_portfolio_asset_uri( 'assets/images/selected/' . $slug . '.webp' ) ); ?>" alt="" width="1200" height="900" loading="lazy" decoding="async">
				<?php endif; ?>
			</span>
			<small><?php echo esc_html( $status ); ?></small>
			<h3><?php echo esc_html( $name ); ?> <span aria-hidden="true">&#8599;</span></h3>
			<p><?php echo esc_html( $role ); ?></p>
		</a>
	<?php endforeach; ?>
	</div>
</section>
