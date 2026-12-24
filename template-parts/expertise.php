<?php
$skills = array(
	array( 'pen', 'Brand & Campaign Design', 'Brand identities, visual systems, advertising, social media and marketing creatives.', 'branding-systems' ),
	array( 'monitor', 'Website Design & Development', 'Responsive UI, CMS development and full-stack apps with API and database integration.', 'business-websites' ),
	array( 'print', 'Print & Production', 'Brochures, packaging, publications, apparel, merchandise and print-ready artwork.', 'print-ready-layouts' ),
	array( 'play', 'Additional Capabilities', 'Video editing, motion graphics, digital marketing, automation and application prototypes.', 'social-media-creatives' ),
);
?>
<section id="solutions" class="edition" aria-labelledby="skills-title">
	<h2 id="skills-title">Core Expertise</h2>
	<div class="skills">
		<?php foreach ( $skills as list( $icon, $title, $summary, $art ) ) : ?>
			<article>
				<div>
					<?php kb_line_icon( $icon ); ?>
					<h3><?php echo esc_html( $title ); ?></h3>
					<p><?php echo esc_html( $summary ); ?></p>
				</div>
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/studio/' . $art . '.webp' ); ?>" width="584" height="438" alt="" loading="lazy" decoding="async">
			</article>
		<?php endforeach; ?>
	</div>
</section>
