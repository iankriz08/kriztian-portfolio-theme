<?php
// Group local SVG basenames by discipline. Each name is also the button's accessible label.
$groups = array(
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
