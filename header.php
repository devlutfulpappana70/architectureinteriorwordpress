<?php
/*
 * The header for our theme.
 * Author & Copyright:wpoceans
 * URL: http://themeforest.net/user/wpoceans
 */
?>
<!DOCTYPE html>
<!--[if !IE]><!-->
<html <?php language_attributes(); ?>> <!--<![endif]-->

<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <?php
  $arkio_viewport = cs_get_option('theme_responsive');
  if (!$arkio_viewport) { ?>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
  <?php }
  $arkio_all_element_color  = cs_get_customize_option('all_element_colors'); ?>
  <meta name="msapplication-TileColor" content="<?php echo esc_attr($arkio_all_element_color); ?>">
  <meta name="theme-color" content="<?php echo esc_attr($arkio_all_element_color); ?>">
  <link rel="profile" href="//gmpg.org/xfn/11">
  <?php
  // Metabox
  global $post;
  $arkio_id    = (isset($post)) ? $post->ID : false;
  $arkio_id    = (is_home()) ? get_option('page_for_posts') : $arkio_id;
  $arkio_id    = (is_woocommerce_shop()) ? wc_get_page_id('shop') : $arkio_id;
  $arkio_id    = (!is_tag() && !is_archive() && !is_search() && !is_404() && !is_singular('testimonial')) ? $arkio_id : false;
  $arkio_meta  = get_post_meta($arkio_id, 'page_type_metabox', true);
  // Theme Layout Width
  $arkio_layout_width  = cs_get_option('theme_layout_width');
  $theme_preloder  = cs_get_option('theme_preloder');
  $arkio_layout_width_class = ($arkio_layout_width === 'container') ? 'layout-boxed' : 'layout-full';
  // Header Style
  if ($arkio_meta) {
    $arkio_header_design  = $arkio_meta['select_header_design'];
    $arkio_sticky_header = isset($arkio_meta['sticky_header']) ? $arkio_meta['sticky_header'] : '';
  } else {
    $arkio_header_design  = cs_get_option('select_header_design');
    $arkio_sticky_header  = cs_get_option('sticky_header');
  }

  if ($arkio_header_design === 'default') {
    $arkio_header_design_actual  = cs_get_option('select_header_design');
  } else {
    $arkio_header_design_actual = ($arkio_header_design) ? $arkio_header_design : cs_get_option('select_header_design');
  }

  $arkio_header_design_actual = $arkio_header_design_actual ? $arkio_header_design_actual : 'style_four';

  if ($arkio_header_design_actual == 'style_four') {
    $header_class = 'wpo-header-style-4';
  } elseif ($arkio_header_design_actual == 'style_three') {
    $header_class = 'wpo-header-style-3';
  } elseif ($arkio_header_design_actual == 'style_two') {
    $header_class = 'wpo-header-style-2';
  } else {
    $header_class = 'header-style-1';
  }

  if (has_nav_menu('primary')) {
    $has_menu = ' has-menu ';
  } else {
    $has_menu = ' dont-has-menu ';
  }

  // Box Style
  $arkio_box_style = isset($arkio_meta['box_style']) ? $arkio_meta['box_style'] : '';
  if ($arkio_box_style) {
    $box_class = ' wpo-box-style';
  } else {
    $box_class = ' box-style-none';
  }

  if ($arkio_sticky_header) {
    $arkio_sticky_header = $arkio_sticky_header ? ' sticky-menu-on ' : '';
  } else {
    $arkio_sticky_header = '';
  }
  // Header Transparent
  if ($arkio_meta) {
    $arkio_transparent_header = $arkio_meta['transparency_header'];
    $arkio_transparent_header = $arkio_transparent_header ? ' header-transparent' : ' dont-transparent';
    // Shortcode Banner Type
    $arkio_banner_type = ' ' . $arkio_meta['banner_type'];
  } else {
    $arkio_transparent_header = ' dont-transparent';
    $arkio_banner_type = '';
  }
  wp_head();
  ?>
</head>

<body <?php body_class(); ?>>
  <?php wp_body_open(); ?>
  <div class="page-wrapper <?php echo esc_attr($arkio_layout_width_class . $box_class); ?>">
    <!-- #arkio-theme-wrapper -->
    <?php if ($theme_preloder) {
      get_template_part('theme-layouts/header/preloder');
    } ?>
    <header id="header" class="wpo-site-header <?php echo esc_attr($header_class); ?>">
      <?php get_template_part('theme-layouts/header/top', 'bar'); ?>
      <nav id="site-navigation" class="navigation navbar navbar-expand-lg navbar-light <?php echo esc_attr($arkio_sticky_header . $has_menu); ?>">
        <?php get_template_part('theme-layouts/header/menu', 'bar'); ?>
      </nav>
    </header>
    <?php
    // Title Area
    $arkio_need_title_bar = cs_get_option('need_title_bar');
    if (!$arkio_need_title_bar) {
      get_template_part('theme-layouts/header/title', 'bar');
    }
