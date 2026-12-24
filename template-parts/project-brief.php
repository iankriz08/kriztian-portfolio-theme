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
<p class="project-status"><?php echo esc_html( $args['status'] ); ?></p>
<?php if ( $brief && $args['summary'] ) : ?>
	<p class="portfolio-archive__copy"><?php echo esc_html( $args['summary'] ); ?></p>
<?php endif; ?>
<?php if ( $details ) : ?>
	<dl class="project-brief">
		<?php foreach ( $details as $label => $value ) : ?>
			<div>
				<dt><?php echo esc_html( $label ); ?></dt>
				<dd><?php echo esc_html( $value ); ?></dd>
			</div>
		<?php endforeach; ?>
	</dl>
<?php endif; ?>
