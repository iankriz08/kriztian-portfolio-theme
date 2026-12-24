<?php
defined( 'ABSPATH' ) || exit;

// Keep the studio artwork intact and fit the original captures inside its bezels.
$captures = kb_tcpi_previews();
?>
<span class="tcpi-thumbnail" aria-hidden="true">
	<img src="<?php echo esc_url( kriztian_portfolio_asset_uri( 'assets/images/selected/tcpi-engineering-manpower.webp' ) ); ?>" alt="" width="1200" height="900" loading="lazy" decoding="async">
	<?php foreach ( array( 'tablet', 'mobile' ) as $device ) :
		if ( isset( $captures[ $device ] ) ) {
			echo wp_get_attachment_image( $captures[ $device ], 'medium', false, array(
				'class'   => 'screen-' . $device,
				'alt'     => '',
				'loading' => 'lazy',
				'sizes'   => 'auto, 150px',
			) );
		}
	endforeach; ?>
</span>
