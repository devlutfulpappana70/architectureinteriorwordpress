<?php
/*
 * The sidebar containing the main widget area.
 * Author & Copyright: wpoceans
 * URL: http://themeforest.net/user/wpoceans
 */
$arkio_blog_widget = cs_get_option('blog_widget');
$arkio_single_blog_widget = cs_get_option('single_blog_widget');
$arkio_project_sidebar_position = cs_get_option('project_sidebar_position');
$arkio_project_widget = cs_get_option('single_project_widget');
$arkio_service_sidebar_position = cs_get_option('service_sidebar_position');
$arkio_service_widget = cs_get_option('single_service_widget');
$arkio_blog_sidebar_position = cs_get_option('blog_sidebar_position');
$arkio_sidebar_position = cs_get_option('single_sidebar_position');
$woo_widget = cs_get_option('woo_widget');
$arkio_page_layout_shop = cs_get_option('woo_sidebar_position');
$shop_sidebar_position = (is_woocommerce_shop()) ? $arkio_page_layout_shop : '';
if (is_home() || is_archive() || is_search()) {
	$arkio_blog_sidebar_position = $arkio_blog_sidebar_position;
} else {
	$arkio_blog_sidebar_position = '';
}
if (is_single()) {
	$arkio_sidebar_position = $arkio_sidebar_position;
} else {
	$arkio_sidebar_position = '';
}

if (is_singular('project')) {
	$arkio_project_sidebar_position = $arkio_project_sidebar_position;
} else {
	$arkio_project_sidebar_position = '';
}

if (is_singular('service')) {
	$arkio_service_sidebar_position = $arkio_service_sidebar_position;
} else {
	$arkio_service_sidebar_position = '';
}

if (is_page()) {
	// Page Layout Options
	$arkio_page_layout = get_post_meta(get_the_ID(), 'page_layout_options', true);
	if ($arkio_page_layout) {
		$arkio_page_sidebar_pos = $arkio_page_layout['page_layout'];
	} else {
		$arkio_page_sidebar_pos = '';
	}
} else {
	$arkio_page_sidebar_pos = '';
}
if (isset($_GET['sidebar'])) {
	$arkio_blog_sidebar_position = $_GET['sidebar'];
}
// sidebar class
if ($arkio_sidebar_position === 'sidebar-left' || $arkio_page_sidebar_pos == 'left-sidebar' || $arkio_blog_sidebar_position === 'sidebar-left') {
	$col_class = ' order-lg-1 col-12';
} else {
	$col_class = '';
}

if ($arkio_project_sidebar_position === 'sidebar-left') {
	$atn_push_class = ' order-lg-1 col-12';
} else {
	$atn_push_class = '';
}
if ($arkio_service_sidebar_position === 'sidebar-left') {
	$service_push_class = ' order-lg-1 col-12';
} else {
	$service_push_class = '';
}

if (is_singular('project')) {
	$custom_col = ' col-lg-4 col-md-8 ';
	$sidebar_class = 'project-sidebar';
} elseif (is_singular('service')) {
	$custom_col = ' col-lg-4 col-md-8 ';
	$sidebar_class = 'service-sidebar blog-sidebar';
} else {
	$custom_col = '';
	$sidebar_class = 'blog-sidebar';
}

if ($shop_sidebar_position == 'left-sidebar') {
	$shop_push_class = ' order-lg-1 col-12';
} else {
	$shop_push_class = '';
}

if (class_exists('WooCommerce') && is_shop()) {
	$shop_col = ' shop-sidebar col-lg-4 col-md-8';
} else {
	$shop_col = '';
}

?>
<div class="col-lg-4 <?php echo esc_attr($col_class . $custom_col . $atn_push_class . $shop_col . $shop_push_class . $service_push_class); ?>">
	<div class="<?php echo esc_attr($sidebar_class); ?>">
		<?php
		if (is_page() && isset($arkio_page_layout['page_sidebar_widget']) && !empty($arkio_page_layout['page_sidebar_widget'])) {
			if (is_active_sidebar($arkio_page_layout['page_sidebar_widget'])) {
				dynamic_sidebar($arkio_page_layout['page_sidebar_widget']);
			}
		} elseif (!is_page() && $arkio_blog_widget && !$arkio_single_blog_widget) {
			if (is_active_sidebar($arkio_blog_widget)) {
				dynamic_sidebar($arkio_blog_widget);
			}
		} elseif ($arkio_project_widget && is_singular('project')) {
			if (is_active_sidebar($arkio_project_widget)) {
				dynamic_sidebar($arkio_project_widget);
			}
		} elseif ($arkio_service_widget && is_singular('service')) {
			if (is_active_sidebar($arkio_service_widget)) {
				dynamic_sidebar($arkio_service_widget);
			}
		} elseif (is_woocommerce_shop() && $woo_widget) {
			if (is_active_sidebar($woo_widget)) {
				dynamic_sidebar($woo_widget);
			}
		} elseif (is_single() && $arkio_single_blog_widget) {
			if (is_active_sidebar($arkio_single_blog_widget)) {
				dynamic_sidebar($arkio_single_blog_widget);
			}
		} else {
			if (is_active_sidebar('sidebar-1')) {
				dynamic_sidebar('sidebar-1');
			}
		} ?>
	</div>
</div><!-- #secondary -->