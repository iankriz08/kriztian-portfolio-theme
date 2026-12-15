<?php get_header(); ?>
<main id="primary" class="portfolio-archive">
	<div class="portfolio-archive__inner work-library">
		<p class="portfolio-archive__eyebrow">Portfolio</p>
		<h1 class="portfolio-archive__title">Work</h1>
		<?php get_template_part( 'template-parts/work-library', null, array( 'library' => true ) ); ?>
	</div>
</main>
<?php get_footer(); ?>
