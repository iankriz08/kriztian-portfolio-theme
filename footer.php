<?php
/**
 * Site footer.
 *
 * @package KriztianPortfolio
 */

?>
	<footer id="colophon" class="site-footer" role="contentinfo">
		<div class="site-footer__inner">
			<div class="site-footer__branding">
				<a class="site-footer__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php esc_attr_e( 'Kriztian Beltran homepage', 'kriztian-portfolio' ); ?>">
					<img
						class="site-footer__logo-image"
						src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo-kriztian-beltran.png' ); ?>"
						alt="<?php esc_attr_e( 'Kriztian Beltran', 'kriztian-portfolio' ); ?>"
						width="1864"
						height="489"
						loading="lazy"
						decoding="async"
					>
				</a>

				<p class="site-footer__description">
					<?php esc_html_e( 'Web Designer, Graphic Designer, and WordPress Developer building credible websites, brand visuals, and AI-assisted digital systems for businesses.', 'kriztian-portfolio' ); ?>
				</p>

				<p class="site-footer__tagline">
					<?php esc_html_e( 'Design + Dev + Tech', 'kriztian-portfolio' ); ?>
				</p>
			</div>

			<nav class="site-footer__nav" aria-label="<?php esc_attr_e( 'Footer navigation', 'kriztian-portfolio' ); ?>">
				<h2 class="site-footer__heading"><?php esc_html_e( 'Navigate', 'kriztian-portfolio' ); ?></h2>
				<ul class="site-footer__list">
					<li><a class="site-footer__link" href="<?php echo esc_url( home_url( '/work/' ) ); ?>"><?php esc_html_e( 'Work', 'kriztian-portfolio' ); ?></a></li>
					<li><a class="site-footer__link" href="<?php echo esc_url( home_url( '/#solutions' ) ); ?>"><?php esc_html_e( 'Services', 'kriztian-portfolio' ); ?></a></li>
					<li><a class="site-footer__link" href="<?php echo esc_url( home_url( '/#process' ) ); ?>"><?php esc_html_e( 'Process', 'kriztian-portfolio' ); ?></a></li>
					<li><a class="site-footer__link" href="<?php echo esc_url( home_url( '/#testimonials' ) ); ?>"><?php esc_html_e( 'Testimonials', 'kriztian-portfolio' ); ?></a></li>
					<li><a class="site-footer__link" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php esc_html_e( 'Contact', 'kriztian-portfolio' ); ?></a></li>
				</ul>
			</nav>

			<div class="site-footer__contact">
				<h2 class="site-footer__heading"><?php esc_html_e( 'Contact', 'kriztian-portfolio' ); ?></h2>
				<div class="site-footer__contact-list">
					<a class="site-footer__contact-link" href="mailto:iankriz08@gmail.com">
						<span class="site-footer__contact-icon" aria-hidden="true">
							<svg viewBox="0 0 24 24" focusable="false" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
								<path d="M4.8 6.5h14.4c.8 0 1.5.7 1.5 1.5v8c0 .8-.7 1.5-1.5 1.5H4.8c-.8 0-1.5-.7-1.5-1.5V8c0-.8.7-1.5 1.5-1.5Z"></path>
								<path d="m4 8 8 5.5L20 8"></path>
							</svg>
						</span>
						<span><?php esc_html_e( 'iankriz08@gmail.com', 'kriztian-portfolio' ); ?></span>
					</a>

					<a class="site-footer__contact-link" href="https://wa.me/639173146983" target="_blank" rel="noopener noreferrer">
						<span class="site-footer__contact-icon" aria-hidden="true">
							<svg viewBox="0 0 24 24" focusable="false" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
								<path d="M5.2 18.8 6.4 15A7.3 7.3 0 1 1 9 17.6Z"></path>
								<path d="M9.4 8.8c.2-.5.4-.5.7-.5h.5c.2 0 .4.1.5.4l.7 1.6c.1.3 0 .5-.1.7l-.4.5c.6 1.1 1.5 1.9 2.6 2.5l.6-.7c.2-.2.4-.2.7-.1l1.6.8c.3.1.4.3.4.6 0 .7-.5 1.4-1.1 1.6-.6.2-2.4.1-4.4-1.4-2-1.5-3.3-3.7-3.3-5 0-.4.2-.8.5-1Z"></path>
							</svg>
						</span>
						<span><?php esc_html_e( '+63 917 314 6983', 'kriztian-portfolio' ); ?></span>
					</a>

					<div class="site-footer__contact-link">
						<span class="site-footer__contact-icon" aria-hidden="true">
							<svg viewBox="0 0 24 24" focusable="false" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
								<path d="M19 10.2c0 4.8-7 10.3-7 10.3s-7-5.5-7-10.3a7 7 0 1 1 14 0Z"></path>
								<path d="M12 12.5a2.3 2.3 0 1 0 0-4.6 2.3 2.3 0 0 0 0 4.6Z"></path>
							</svg>
						</span>
						<span><?php esc_html_e( 'Quezon City, Metro Manila, Philippines', 'kriztian-portfolio' ); ?></span>
					</div>
				</div>

				<div class="site-footer__social">
					<h2 class="site-footer__heading site-footer__heading--social"><?php esc_html_e( 'Social', 'kriztian-portfolio' ); ?></h2>
					<ul class="site-footer__social-list">
						<li>
							<a class="site-footer__link site-footer__social-link" href="https://www.linkedin.com/in/kriztianbeltran/?skipRedirect=true" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'LinkedIn', 'kriztian-portfolio' ); ?>">
								<span class="site-footer__social-icon" aria-hidden="true">
									<svg viewBox="0 0 24 24" focusable="false" fill="currentColor">
										<path d="M6.8 8.8H3.7v11h3.1v-11ZM5.2 7.2a1.8 1.8 0 1 0 0-3.6 1.8 1.8 0 0 0 0 3.6Zm6.5 1.6h-3v11h3v-5.7c0-1.5.7-2.4 2-2.4 1.2 0 1.8.8 1.8 2.3v5.8h3.1v-6.3c0-3.2-1.7-4.9-4.3-4.9-1.5 0-2.4.6-2.9 1.5h-.1l.1-1.3h-2.7c0 .9.1 1.9.1 3v8h3v-11Z"></path>
									</svg>
								</span>
							</a>
						</li>
						<li>
							<a class="site-footer__link site-footer__social-link" href="https://www.facebook.com/nomadkriztian" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Facebook', 'kriztian-portfolio' ); ?>">
								<span class="site-footer__social-icon" aria-hidden="true">
									<svg viewBox="0 0 24 24" focusable="false" fill="currentColor">
										<path d="M14 8.4V6.7c0-.8.5-1 1-1h2V2.9c-.4-.1-1.7-.2-3-.2-3 0-5 1.8-5 5.1v.6H6v3.1h3v8h3.3v-8h2.7l.5-3.1H12.3v-.3c0-.9.3-1.4 1.7-1.4Z"></path>
									</svg>
								</span>
							</a>
						</li>
						<li>
							<a class="site-footer__link site-footer__social-link" href="https://www.tiktok.com/@zirk_1208" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'TikTok', 'kriztian-portfolio' ); ?>">
								<span class="site-footer__social-icon" aria-hidden="true">
									<svg viewBox="0 0 24 24" focusable="false" fill="currentColor">
										<path d="M15.3 3.2c.4 2.4 1.8 3.8 4.1 4v3.1c-1.5 0-2.8-.5-4.1-1.3v5.7c0 3.3-2.2 5.8-5.6 5.8-3.1 0-5.4-2.2-5.4-5.2 0-3.4 2.7-5.8 6.4-5.4v3.2c-1.8-.3-3.1.6-3.1 2.1 0 1.2.9 2.1 2.2 2.1 1.4 0 2.3-.8 2.3-2.6V3.2h3.2Z"></path>
									</svg>
								</span>
							</a>
						</li>
					</ul>
				</div>
			</div>
		</div>

		<div class="site-footer__bottom">
			<?php the_privacy_policy_link(); ?>
			<button class="theme-switch" type="button" hidden aria-pressed="false">Light theme</button>
			<p class="site-footer__copyright">
				<?php esc_html_e( '© 2026 Kriztian Beltran. All rights reserved.', 'kriztian-portfolio' ); ?>
			</p>
		</div>
	</footer>
</div>

<?php wp_footer(); ?>
</body>
</html>
