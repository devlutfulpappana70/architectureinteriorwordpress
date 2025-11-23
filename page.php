<?php
/*
 * The template for displaying all pages.
 * Author & Copyright: wpoceans
 * URL: http://themeforest.net/user/wpoceans
 */
$arkio_id    = (isset($post)) ? $post->ID : 0;
$arkio_id    = (is_home()) ? get_option('page_for_posts') : $arkio_id;
$arkio_meta  = get_post_meta($arkio_id, 'page_type_metabox', true);
if ($arkio_meta) {
	$arkio_content_padding = $arkio_meta['content_spacings'];
} else {
	$arkio_content_padding = 'section-padding';
}
// Top and Bottom Padding
if ($arkio_content_padding && $arkio_content_padding !== 'padding-default') {
	$arkio_content_top_spacings = isset($arkio_meta['content_top_spacings']) ? $arkio_meta['content_top_spacings'] : '';
	$arkio_content_bottom_spacings = isset($arkio_meta['content_bottom_spacings']) ? $arkio_meta['content_bottom_spacings'] : '';
	if ($arkio_content_padding === 'padding-custom') {
		$arkio_content_top_spacings = $arkio_content_top_spacings ? 'padding-top:' . arkio_check_px($arkio_content_top_spacings) . ';' : '';
		$arkio_content_bottom_spacings = $arkio_content_bottom_spacings ? 'padding-bottom:' . arkio_check_px($arkio_content_bottom_spacings) . ';' : '';
		$arkio_custom_padding = $arkio_content_top_spacings . $arkio_content_bottom_spacings;
	} else {
		$arkio_custom_padding = '';
	}
	$padding_class = '';
} else {
	$arkio_custom_padding = '';
	$padding_class = '';
}

// Page Layout
$page_layout_options = get_post_meta(get_the_ID(), 'page_layout_options', true);
if ($page_layout_options) {
	$arkio_page_layout = $page_layout_options['page_layout'];
	$page_sidebar_widget = $page_layout_options['page_sidebar_widget'];
} else {
	$arkio_page_layout = 'right-sidebar';
	$page_sidebar_widget = '';
}
$page_sidebar_widget = $page_sidebar_widget ? $page_sidebar_widget : 'sidebar-1';
if ($arkio_page_layout === 'extra-width') {
	$arkio_page_column = 'extra-width';
	$arkio_page_container = 'container-fluid';
} elseif ($arkio_page_layout === 'full-width') {
	$arkio_page_column = 'col-md-12';
	$arkio_page_container = 'container ';
} elseif (($arkio_page_layout === 'left-sidebar' || $arkio_page_layout === 'right-sidebar') && is_active_sidebar($page_sidebar_widget)) {
	if ($arkio_page_layout === 'left-sidebar') {
		$arkio_page_column = 'col-md-8 order-12';
	} else {
		$arkio_page_column = 'col-md-8';
	}
	$arkio_page_container = 'container ';
} else {
	$arkio_page_column = 'col-md-12';
	$arkio_page_container = 'container ';
}
$arkio_theme_page_comments = cs_get_option('theme_page_comments');
get_header();
?>
<div class="page-wrap <?php echo esc_attr($padding_class . '' . $arkio_content_padding); ?>">
	<div class="<?php echo esc_attr($arkio_page_container . '' . $arkio_page_layout); ?>" style="<?php echo esc_attr($arkio_custom_padding); ?>">
		<div class="row">
			<div class="<?php echo esc_attr($arkio_page_column); ?>">
				<div class="page-wraper clearfix">
					<?php
					while (have_posts()) : the_post();
						the_content();
						if (!$arkio_theme_page_comments && (comments_open() || get_comments_number())) :
							comments_template();
						endif;
					endwhile; // End of the loop.
					?>
				</div>
				<div class="page-link-wrap">
					<?php arkio_wp_link_pages(); ?>
				</div>
			</div>
			<?php
			// Sidebar
			if (($arkio_page_layout === 'left-sidebar' || $arkio_page_layout === 'right-sidebar') && is_active_sidebar($page_sidebar_widget)) {
				get_sidebar();
			}
			?>
		</div>
	</div>
</div>
<?php
get_footer();
