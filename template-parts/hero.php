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
			<h1 id="hero-title" class="hero-section__title"><?php echo esc_html( KB_TITLE_PARTS[0] ); ?> <span><?php echo esc_html( KB_TITLE_PARTS[1] ); ?></span></h1>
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
			<img class="hero-section__previews hero-section__previews--left" src="<?php echo esc_url( $hero_image_src ); ?>" alt="" aria-hidden="true" width="425" height="687" decoding="async">
			<img class="hero-section__previews hero-section__previews--right" src="<?php echo esc_url( $hero_image_src ); ?>" alt="" aria-hidden="true" width="425" height="687" decoding="async">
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
