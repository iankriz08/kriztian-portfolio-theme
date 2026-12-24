<?php
defined( 'ABSPATH' ) || exit;

$project_id = get_the_ID();
$brief      = array_filter( array(
	trim( get_post_meta( $project_id, 'project_problem', true ) ),
	trim( get_post_meta( $project_id, 'project_goal', true ) ),
) );
$details    = array(
	__( 'Brief', 'kriztian-portfolio' )                => $brief ? implode( "\n\n", $brief ) : $args['summary'],
	__( 'My role', 'kriztian-portfolio' )              => get_post_meta( $project_id, 'project_role', true ),
	__( 'Key design decisions', 'kriztian-portfolio' ) => get_post_meta( $project_id, 'project_solution', true ),
);
if ( '1' === get_post_meta( $project_id, 'project_result_confirmed', true ) ) {
	$details[ __( 'Result', 'kriztian-portfolio' ) ] = get_post_meta( $project_id, 'project_outcome', true );
}
$details = array_filter( array_map( 'trim', $details ), 'strlen' );
?>
<div class="project-intro">
	<div class="project-heading">
		<p class="project-status"><?php echo esc_html( $args['status'] ); ?></p>
		<h1 class="portfolio-archive__title"><?php the_title(); ?></h1>
		<?php if ( $brief && $args['summary'] ) : ?>
			<p class="portfolio-archive__copy"><?php echo esc_html( $args['summary'] ); ?></p>
		<?php endif; ?>
	</div>
	<?php if ( $args['cover'] ) : ?>
		<a class="project-cover" href="<?php echo esc_url( wp_get_original_image_url( $args['cover'] ) ); ?>" aria-label="Enlarge ESB Advertising campaign presentation">
			<?php echo wp_get_attachment_image( $args['cover'], 'large', false, array( 'alt' => 'ESB Advertising campaign presentation for Herb DC and Pizza Boli’s', 'loading' => 'eager' ) ); ?>
		</a>
	<?php elseif ( isset( $args['captures']['desktop'] ) ) : ?>
		<div class="project-cover device-lineup" aria-hidden="true">
			<?php foreach ( array( 'desktop', 'tablet', 'mobile' ) as $screen ) :
				if ( isset( $args['captures'][ $screen ] ) ) {
					echo wp_get_attachment_image( $args['captures'][ $screen ], 'large', false, array( 'alt' => '', 'class' => 'screen-' . $screen, 'loading' => 'eager' ) );
				}
			endforeach; ?>
		</div>
	<?php else : ?>
		<img class="project-cover" src="<?php echo esc_url( kriztian_portfolio_asset_uri( 'assets/images/selected/' . $args['slug'] . '.webp' ) ); ?>" width="1200" height="900" alt="">
	<?php endif; ?>
	<?php if ( $details ) : ?>
		<dl class="project-brief<?php echo $brief ? ' project-brief--wide' : ''; ?>">
			<?php foreach ( $details as $label => $value ) : ?>
				<div>
					<dt><?php echo esc_html( $label ); ?></dt>
					<dd><?php echo esc_html( $value ); ?></dd>
				</div>
			<?php endforeach; ?>
		</dl>
	<?php endif; ?>
</div>
