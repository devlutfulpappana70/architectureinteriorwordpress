<?php
/**
 * Single Event.
 */
$arkio_large_image =  wp_get_attachment_image_src( get_post_thumbnail_id(get_the_ID()), 'fullsize', false, '' );
$arkio_large_image = $arkio_large_image[0];
$image_alt = get_post_meta( $arkio_large_image, '_wp_attachment_image_alt', true);
$project_options = get_post_meta( get_the_ID(), 'project_options', true );
$project_page_options = get_post_meta( get_the_ID(), 'project_page_options', true );

$arkio_prev_pro = cs_get_option('prev_service');
$arkio_next_pro = cs_get_option('next_servic');
$arkio_prev_pro = ($arkio_prev_pro) ? $arkio_prev_pro : esc_html__('Previous', 'arkio');
$arkio_next_pro = ($arkio_next_pro) ? $arkio_next_pro : esc_html__('Next', 'arkio');
$arkio_prev_post = get_previous_post( '', false);
$arkio_next_post = get_next_post( '', false);

?>        
<div class="content-area">
		<?php the_content(); ?>
</div> 


