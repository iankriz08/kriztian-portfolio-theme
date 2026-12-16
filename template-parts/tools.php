<?php
// Local SVG basename => accessible name and tooltip.
$tools = array(
	'photoshop'         => 'Adobe Photoshop',
	'illustrator'       => 'Adobe Illustrator',
	'indesign'          => 'Adobe InDesign',
	'premiere'          => 'Adobe Premiere Pro',
	'after-effects'     => 'Adobe After Effects',
	'figma'             => 'Figma',
	'canva'             => 'Canva',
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
	'openai_dark'       => 'ChatGPT',
	'codex_dark'        => 'OpenAI Codex',
	'claude-ai-icon'    => 'Claude Max',
);
?>
<section class="edition tools" aria-labelledby="tools-title">
	<h2 id="tools-title">Tools &amp; Technologies</h2>
	<p>Design <span>&bull;</span> Full-Stack Development <span>&bull;</span> AI</p>
	<div class="tools__rail">
		<div class="tools__window">
			<ul class="tools__list" role="list">
				<?php foreach ( $tools as $slug => $name ) : ?>
					<li>
						<button type="button" aria-label="<?php echo esc_attr( $name ); ?>">
							<img src="<?php echo esc_url( kriztian_portfolio_asset_uri( 'assets/images/tools/' . $slug . '.svg' ) ); ?>" alt="" width="44" height="44" loading="lazy" decoding="async">
						</button>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
		<span class="tools__tip" aria-hidden="true" hidden></span>
		<button class="tools__motion" type="button" aria-label="Pause scrolling" hidden>
			<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" fill="currentColor">
				<path d="M6 5h4v14H6zm8 0h4v14h-4z"/>
				<path d="M6 4v16l14-8z"/>
			</svg>
		</button>
	</div>
</section>
