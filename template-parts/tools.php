<?php
$groups = kb_tool_groups();
?>
<section class="edition tools" aria-labelledby="tools-title">
	<h2 id="tools-title">Tools &amp; Technologies</h2>
	<div class="tools__rail">
		<?php foreach ( $groups as $id => $group ) : ?>
			<div class="tools__group">
				<h3 id="tools-<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $group['label'] ); ?></h3>
				<ul class="tools__list" role="list" aria-labelledby="tools-<?php echo esc_attr( $id ); ?>">
					<?php foreach ( $group['tools'] as $slug => $name ) : ?>
						<li>
							<button type="button" aria-label="<?php echo esc_attr( $name ); ?>">
								<img src="<?php echo esc_url( kriztian_portfolio_asset_uri( 'assets/images/tools/' . $slug . '.svg' ) ); ?>" alt="" width="44" height="44" loading="lazy" decoding="async">
								<span><?php echo esc_html( $name ); ?></span>
							</button>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endforeach; ?>
		<span class="tools__tip" aria-hidden="true" hidden></span>
	</div>
</section>
