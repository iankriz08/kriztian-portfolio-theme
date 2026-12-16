<?php
/**
 * Hero section.
 *
 * @package KriztianPortfolio
 */

$hero_image_src = kriztian_portfolio_asset_uri( 'assets/images/hero-kriztian-beltran.webp' );
?>

<section class="hero-section" aria-labelledby="hero-title">
	<div class="hero-section__inner">
		<div class="hero-section__content">
			<p class="hero-section__eyebrow">KRIZTIAN BELTRAN</p>
			<h1 id="hero-title" class="hero-section__title">Senior Graphic Designer <span>&amp; Web Developer</span></h1>
			<p class="hero-section__copy">Creating impactful brand identities, engaging digital campaigns, and high-performing websites.</p>
			<p class="experience">7+ years in graphic design and 5+ years in web design and WordPress development, including experience working with Australian agencies and their clients.</p>
			<div class="hero-section__actions">
				<a class="hero-section__button hero-section__button--primary" href="#selected">View Selected Work <span aria-hidden="true">&darr;</span></a>
				<a class="hero-section__button hero-section__button--secondary" href="<?php echo esc_url( home_url( '/resume/' ) ); ?>" target="_blank" rel="noopener">View Résumé <span aria-hidden="true">&#8599;</span></a>
			</div>
			<ul class="highlights">
				<li><?php kb_line_icon( 'pen' ); ?><span>7+ Years in<br>Graphic Design</span></li>
				<li><?php kb_line_icon( 'monitor' ); ?><span>5+ Years in<br>Web Design</span></li>
				<li><?php kb_line_icon( 'globe' ); ?><span>International<br>Clients</span></li>
			</ul>
		</div>

		<figure class="hero-section__media">
			<svg class="hero-orbits" viewBox="-250 -250 500 500" fill="none" aria-hidden="true" focusable="false">
				<defs>
					<linearGradient id="orbit-tail" x1="0" y1="1" x2="0" y2="0">
						<stop stop-color="#0a84ff" stop-opacity="0"/>
						<stop offset=".75" stop-color="#168bff"/>
						<stop offset="1" stop-color="#a5eaff"/>
					</linearGradient>
					<g id="orbit-light">
						<path d="M240 0A240 240 0 0 1 192 144" stroke="url(#orbit-tail)" stroke-width="2"/>
						<circle cx="240" r="7" fill="#0a84ff" opacity=".22"/>
						<circle cx="240" r="2.6" fill="#bbecff"/>
					</g>
				</defs>
				<g transform="rotate(-28) scale(1 .63)">
					<circle r="240" stroke="#338fff" stroke-opacity=".45"/>
					<g class="orbit-runner"><use href="#orbit-light"/></g>
				</g>
				<g transform="rotate(32) scale(.92 .7)" opacity=".78">
					<circle r="240" stroke="#318cff" stroke-opacity=".38"/>
					<g class="orbit-runner orbit-runner--inner"><use href="#orbit-light"/></g>
				</g>
			</svg>
			<img
				class="hero-section__image"
				src="<?php echo esc_url( $hero_image_src ); ?>"
				alt="<?php esc_attr_e( 'Kriztian Beltran, Senior Graphic Designer and Web Developer', 'kriztian-portfolio' ); ?>"
				width="425"
				height="687"
				loading="eager"
				fetchpriority="auto"
				decoding="async"
			>
		</figure>
	</div>
</section>
