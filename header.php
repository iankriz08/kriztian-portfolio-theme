<?php
/**
 * Site header.
 *
 * @package KriztianPortfolio
 */

$is_portfolio_context = is_post_type_archive( 'portfolio_project' )
	|| is_singular( 'portfolio_project' )
	|| is_tax( 'work_category' );

?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<script>try { if (localStorage.getItem('kb-theme') === 'light') document.documentElement.dataset.theme = 'light'; } catch (e) {}</script>
	<?php if ( is_front_page() ) : ?>
		<script>
			(function () {
				const link = document.createElement('link');
				link.rel = 'preload';
				link.as = 'image';
				link.fetchPriority = 'high';
				link.href = document.documentElement.dataset.theme === 'light'
					? <?php echo wp_json_encode( kriztian_portfolio_asset_uri( 'assets/images/why-work-with-me copy.webp' ) ); ?>
					: <?php echo wp_json_encode( kriztian_portfolio_asset_uri( 'assets/images/hero-kriztian-beltran.webp' ) ); ?>;
				document.head.appendChild(link);
			})();
		</script>
	<?php endif; ?>
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary">
		<?php esc_html_e( 'Skip to content', 'kriztian-portfolio' ); ?>
	</a>

	<svg width="0" height="0" style="position:absolute" aria-hidden="true">
		<filter id="kb-navy" color-interpolation-filters="sRGB">
			<feColorMatrix values="0 0 0 0 .04  -.92 1 0 0 0  -.84 0 1 0 0  0 0 0 1 0"/>
		</filter>
	</svg>
	<header id="masthead" class="site-header" role="banner">
		<div class="site-header__inner">
			<div class="site-branding">
				<a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php esc_attr_e( 'Kriztian Beltran homepage', 'kriztian-portfolio' ); ?>">
					<img
						class="site-logo__image"
						src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo-kriztian-beltran.png' ); ?>"
						alt="<?php esc_attr_e( 'Kriztian Beltran', 'kriztian-portfolio' ); ?>"
						width="1864"
						height="489"
						decoding="async"
					>
				</a>
			</div>

			<nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( 'Primary navigation', 'kriztian-portfolio' ); ?>">
				<button class="main-navigation__toggle" type="button" aria-controls="primary-navigation-panel" aria-expanded="false">
					<span class="main-navigation__toggle-text"><?php esc_html_e( 'Menu', 'kriztian-portfolio' ); ?></span>
					<span class="main-navigation__toggle-icon" aria-hidden="true"></span>
				</button>

				<div id="primary-navigation-panel" class="main-navigation__panel">
					<ul id="primary-menu" class="main-navigation__menu">
						<li class="main-navigation__item">
							<a
								class="main-navigation__link<?php echo $is_portfolio_context ? ' is-active' : ''; ?>"
								href="<?php echo esc_url( home_url( '/work/' ) ); ?>"
								data-section-target="work"
								<?php echo $is_portfolio_context ? 'aria-current="page"' : ''; ?>
							><?php esc_html_e( 'Work', 'kriztian-portfolio' ); ?></a>
						</li>
						<li class="main-navigation__item"><a class="main-navigation__link" href="<?php echo esc_url( home_url( '/#solutions' ) ); ?>"><?php esc_html_e( 'Solutions', 'kriztian-portfolio' ); ?></a></li>
						<li class="main-navigation__item"><a class="main-navigation__link" href="<?php echo esc_url( home_url( '/#process' ) ); ?>"><?php esc_html_e( 'Process', 'kriztian-portfolio' ); ?></a></li>
						<li class="main-navigation__item"><a class="main-navigation__link" href="<?php echo esc_url( home_url( '/#testimonials' ) ); ?>"><?php esc_html_e( 'Testimonials', 'kriztian-portfolio' ); ?></a></li>
						<li class="main-navigation__item"><a class="main-navigation__link" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php esc_html_e( 'Contact', 'kriztian-portfolio' ); ?></a></li>
					</ul>

					<a class="site-header__cta" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php esc_html_e( 'Start a Project', 'kriztian-portfolio' ); ?></a>
				</div>
			</nav>
		</div>
	</header>
