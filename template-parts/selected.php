<?php
$selections = array(
	'tcpi-engineering-manpower' => array( 'TCPI Engineering Manpower', 'Website Design & Development', 'Proposal' ),
	'minc-employee-welcome-pack-concepts' => array( 'MINC Employee Welcome Pack', 'Brand Collateral & Merchandise', 'Concept' ),
	'esb-social' => array( 'ESB Advertising', 'Multimedia Design & Advertising Campaigns', 'Client work' ),
);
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
				<img src="<?php echo esc_url( kriztian_portfolio_asset_uri( 'assets/images/selected/' . $slug . '.webp' ) ); ?>" alt="" width="1200" height="900" loading="lazy" decoding="async">
			</span>
			<small><?php echo esc_html( $status ); ?></small>
			<h3><?php echo esc_html( $name ); ?> <span aria-hidden="true">&#8599;</span></h3>
			<p><?php echo esc_html( $role ); ?></p>
		</a>
	<?php endforeach; ?>
	</div>
</section>
