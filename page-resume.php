<?php
/** Public resume and print source. */
defined( 'ABSPATH' ) || exit;
$pdf = 'assets/kriztian-beltran.pdf';
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'resume' ); ?>>
<?php wp_body_open(); ?>
<header class="toolbar">
	<img src="<?php echo esc_url( kriztian_portfolio_asset_uri( 'assets/images/logo-kriztian-beltran_backup.png' ) ); ?>" alt="Kriztian Beltran" width="184" height="48">
	<nav aria-label="Résumé actions">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><span aria-hidden="true">&larr;</span> Back to Portfolio</a>
		<a href="<?php echo esc_url( add_query_arg( 'v', kriztian_portfolio_asset_version( $pdf ), kriztian_portfolio_asset_uri( $pdf ) ) ); ?>" download="Kriztian-Beltran-Resume.pdf">Download PDF <span aria-hidden="true">&darr;</span></a>
	</nav>
</header>
<main>
	<header>
		<h1>Kriztian F. Beltran</h1>
		<p class="role"><?php echo esc_html( KB_TITLE ); ?></p>
		<div class="contact"><span>Philippines</span>
			<a href="mailto:iankriz08@gmail.com">iankriz08@gmail.com</a>
			<a href="https://kriztianbeltran.com/">kriztianbeltran.com</a>
		</div>
		<p class="summary">I design brand identities, websites and campaigns for businesses and agencies, including Australian clients. I bring 7+ years in graphic design and 5+ years in web design and WordPress development.</p>
	</header>
	<section>
		<h2>Professional experience</h2>
		<article>
			<h3>KFB Digital Solutions</h3>
			<p class="employer">Current work</p>
		</article>
		<article>
		<h3>Senior Web &amp; Creative Specialist</h3>
		<p class="employer">Outsourcing Angel <span>Aug 2025 – Aug 2026</span></p>
		<ul>
			<li>Turned client briefs into responsive landing page concepts in Figma, establishing page hierarchy and reusable section layouts for desktop and mobile.</li>
			<li>Prepared brand-aligned website graphics and campaign assets in Adobe Creative Cloud, adapting imagery and typography to the intended format.</li>
			<li>Worked with account managers and developers to incorporate feedback, troubleshoot WordPress layouts, and verify responsive behaviour before handoff.</li>
		</ul>
	</article>
		<article>
		<h3>Senior Graphic Designer / Web Designer</h3>
		<p class="employer">Emapta <span>Jan 2022 – Aug 2025</span></p>
		<ul>
			<li>Adapted campaign concepts into digital ads, social assets and print collateral across client accounts. Applied brand guidelines to typography, colour and layout for each format.</li>
			<li>Created Figma wireframes and reusable page layouts, prepared web assets, and coordinated WordPress and Squarespace implementation with developers.</li>
			<li>Reviewed artwork against briefs, brand guidelines and output specifications. Incorporated stakeholder feedback before final delivery.</li>
		</ul>
	</article>
		<article>
		<h3>Web &amp; Creative Specialist</h3>
		<p class="employer">Outsourcing Angel <span>Oct 2017 – Dec 2021</span></p>
		<ul>
			<li>Translated briefs for international clients into responsive web layouts, campaign graphics and print collateral, refining designs with clients and account managers.</li>
			<li>Implemented WordPress page and content updates and made front-end layout adjustments to match approved designs.</li>
			<li>Designed social and advertising assets alongside landing pages, keeping the visual treatment consistent across campaign formats.</li>
		</ul>
	</article>
		<article>
		<h3>Webmaster / Graphic Designer</h3>
		<p class="employer">Mind and Body Consultancy Australia <span>2016 – 2017</span></p>
		<ul>
			<li>Maintained website layouts and published content updates for an Australian consultancy.</li>
			<li>Adapted the brand for newsletters, social graphics and print materials, tailoring layouts to each channel.</li>
		</ul>
	</article>
	</section>
	<section>
		<h2>Technical skills</h2>
		<p><strong>Brand &amp; campaign design:</strong> Logo design, visual identity, typography, brochures, print collateral, display ads and social creative.</p>
		<p><strong>Web design &amp; development:</strong> Wireframes, prototypes, responsive layouts, CMS development and full-stack applications with API and database integration.</p>
		<?php foreach ( kb_tool_groups() as $group ) : ?>
			<p><strong><?php echo esc_html( $group['label'] ); ?> tools:</strong> <?php echo esc_html( implode( ', ', $group['tools'] ) ); ?>.</p>
		<?php endforeach; ?>
	</section>
	<section>
		<h2>Selected project</h2>
		<p>TCPI Engineering Manpower (proposal): Developed brand guidelines for logo usage, colour, typography and imagery, then applied them to a responsive homepage design.</p>
	</section>
	<section>
		<h2>Education</h2>
		<p><strong>Gardner College:</strong> B.S. Information Technology, Cum Laude (2020)</p>
		<p><strong>Informatics Institute:</strong> Advanced Diploma, IT – Web Development &amp; Design (2010)</p>
	</section>
</main>
<?php wp_footer(); ?>
</body>
</html>
