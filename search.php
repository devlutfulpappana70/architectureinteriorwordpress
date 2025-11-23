<?php
/*
 * The search template file.
 * Author & Copyright: wpoceans
 * URL: http://themeforest.net/user/wpoceans
 */
get_header();
// Metabox
$arkio_id    = (isset($post)) ? $post->ID : 0;
$arkio_id    = (is_home()) ? get_option('page_for_posts') : $arkio_id;
$arkio_id    = (is_woocommerce_shop()) ? wc_get_page_id('shop') : $arkio_id;
$arkio_meta  = get_post_meta($arkio_id, 'page_type_metabox', true);
if ($arkio_meta) {
	$arkio_content_padding = isset($arkio_meta['content_spacings']) ? $arkio_meta['content_spacings'] : '';
} else {
	$arkio_content_padding = '';
}
// Padding - Metabox
if ($arkio_content_padding && $arkio_content_padding !== 'padding-default') {
	$arkio_content_top_spacings = $arkio_meta['content_top_spacings'];
	$arkio_content_bottom_spacings = $arkio_meta['content_bottom_spacings'];
	if ($arkio_content_padding === 'padding-custom') {
		$arkio_content_top_spacings = $arkio_content_top_spacings ? 'padding-top:' . arkio_check_px($arkio_content_top_spacings) . ';' : '';
		$arkio_content_bottom_spacings = $arkio_content_bottom_spacings ? 'padding-bottom:' . arkio_check_px($arkio_content_bottom_spacings) . ';' : '';
		$arkio_custom_padding = $arkio_content_top_spacings . $arkio_content_bottom_spacings;
	} else {
		$arkio_custom_padding = '';
	}
} else {
	$arkio_custom_padding = '';
}
// Theme Options
$arkio_sidebar_position = cs_get_option('blog_sidebar_position');
$arkio_sidebar_position = $arkio_sidebar_position ? $arkio_sidebar_position : 'sidebar-right';
$arkio_blog_widget = cs_get_option('blog_widget');
$arkio_blog_widget = $arkio_blog_widget ? $arkio_blog_widget : 'sidebar-1';

if (isset($_GET['sidebar'])) {
	$arkio_sidebar_position = $_GET['sidebar'];
}

$arkio_sidebar_position = $arkio_sidebar_position ? $arkio_sidebar_position : 'sidebar-right';

// Sidebar Position
if ($arkio_sidebar_position === 'sidebar-hide') {
	$layout_class = 'col col col-md-10 col-md-offset-1';
	$arkio_sidebar_class = 'hide-sidebar';
} elseif ($arkio_sidebar_position === 'sidebar-left' && is_active_sidebar($arkio_blog_widget)) {
	$layout_class = 'col col-md-8 col-md-push-3';
	$arkio_sidebar_class = 'left-sidebar';
} elseif (is_active_sidebar($arkio_blog_widget)) {
	$layout_class = 'col col-md-8';
	$arkio_sidebar_class = 'right-sidebar';
} else {
	$layout_class = 'col col-md-12';
	$arkio_sidebar_class = 'hide-sidebar';
}
?>
<div class="wpo-blog-pg-section section-padding">
	<div class="container <?php echo esc_attr($arkio_content_padding . ' ' . $arkio_sidebar_class); ?>" style="<?php echo esc_attr($arkio_custom_padding); ?>">
		<div class="row">
			<div class="<?php echo esc_attr($layout_class); ?>">
				<div class="blog-content">
					<?php
					if (have_posts()) :
						/* Start the Loop */
						while (have_posts()) : the_post();
							get_template_part('theme-layouts/post/content', 'search');
						endwhile;
					else :
						get_template_part('theme-layouts/post/content', 'none');
					endif;
					arkio_posts_navigation();
					wp_reset_postdata(); ?>
				</div>
			</div><!-- Content Area -->
			<?php
			if ($arkio_sidebar_position !== 'sidebar-hide' && is_active_sidebar($arkio_blog_widget)) {
				get_sidebar(); // Sidebar
			} ?>
		</div>
	</div>
</div>
<?php
get_footer();
