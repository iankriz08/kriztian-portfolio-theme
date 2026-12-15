<?php get_header(); ?>
<main class="reading-page" id="primary">
	<h1>Page not found</h1>
	<p>This page may have moved. <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Return home</a> or <a href="<?php echo esc_url( get_post_type_archive_link( 'portfolio_project' ) ); ?>">browse the work library</a>.</p>
</main>
<?php get_footer(); ?>
