<?php
/*
 * The template for displaying the footer.
 * Author & Copyright:wpoceans
 * URL: http://themeforest.net/user/wpoceans
 */

$arkio_id    = (isset($post)) ? $post->ID : 0;
$arkio_id    = (is_home()) ? get_option('page_for_posts') : $arkio_id;
$arkio_id    = (is_woocommerce_shop()) ? wc_get_page_id('shop') : $arkio_id;
$arkio_meta  = get_post_meta($arkio_id, 'page_type_metabox', true);
$arkio_ft_bg = cs_get_option('arkio_ft_bg');
$arkio_attachment = wp_get_attachment_image_src($arkio_ft_bg, 'full');
$arkio_attachment = $arkio_attachment ? $arkio_attachment[0] : '';

if ($arkio_attachment) {
	$bg_url = ' style="';
	$bg_url .= ($arkio_attachment) ? 'background-image: url( ' . esc_url($arkio_attachment) . ' );' : '';
	$bg_url .= '"';
} else {
	$bg_url = '';
}

if ($arkio_meta) {
	$arkio_hide_footer  = $arkio_meta['hide_footer'];
} else {
	$arkio_hide_footer = '';
}
if (!$arkio_hide_footer) { // Hide Footer Metabox
	$hide_copyright = cs_get_option('hide_copyright');

?>
	<!-- Footer -->
	<footer class="wpo-site-footer clearfix" <?php echo wp_kses($bg_url, array('img' => array('src' => array(), 'alt' => array()),)); ?>>
		<?php
		$footer_widget_block = cs_get_option('footer_widget_block');
		if ($footer_widget_block) {
			get_template_part('theme-layouts/footer/footer', 'widgets');
		}
		if (!$hide_copyright) {
			get_template_part('theme-layouts/footer/footer', 'copyright');
		}
		?>
	</footer>
	<!-- Footer -->
<?php } // Hide Footer Metabox 
?>
</div><!--arkio-theme-wrapper -->
<?php wp_footer(); ?>
</body>

</html>