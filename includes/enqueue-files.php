<?php
/*
 * All CSS and JS files are enqueued from this file
 * Author & Copyright:wpoceans
 * URL: http://themeforest.net/user/wpoceans
 */

/**
 * Enqueue Files for FrontEnd
 */

function arkio_heading_google_font_url() {
    $font_url = '';
    if ( 'off' !== esc_html__( 'on', 'arkio' ) ) {
        $font_url = add_query_arg( 'family', urlencode( 'Jost:wght@400;500;600;700;900&display=swap' ), "//fonts.googleapis.com/css2" );
    }
     return str_replace( array("%3A","%40", "%3B", "%26", "%3D"), array(":", "@", ";", "&", "="), $font_url );
}

if ( ! function_exists( 'arkio_scripts_styles' ) ) {
  function arkio_scripts_styles() {

    // Styles
    wp_enqueue_style( 'themify-icons', ARKIO_CSS .'/themify-icons.css', array(), '4.6.3', 'all' );
    wp_enqueue_style( 'flaticon', ARKIO_CSS .'/flaticon.css', array(), '1.0.0', 'all' );
    wp_enqueue_style( 'bootstrap', ARKIO_CSS .'/bootstrap.min.css', array(), '5.0.1', 'all' );
    wp_enqueue_style( 'animate', ARKIO_CSS .'/animate.css', array(), '3.5.1', 'all' );
    wp_enqueue_style( 'odometer', ARKIO_CSS .'/odometer.css', array(), '0.4.8', 'all' );
    wp_enqueue_style( 'owl-carousel', ARKIO_CSS .'/owl.carousel.css', array(), '2.3.4', 'all' );
    wp_enqueue_style( 'owl-theme', ARKIO_CSS .'/owl.theme.css', array(), '2.0.0', 'all' );
    wp_enqueue_style( 'slick', ARKIO_CSS .'/slick.css', array(), '1.6.0', 'all' );
    wp_enqueue_style( 'swiper', ARKIO_CSS .'/swiper.min.css', array(), '4.0.7', 'all' );
    wp_enqueue_style( 'slick-theme', ARKIO_CSS .'/slick-theme.css', array(), '1.6.0', 'all' );
    wp_enqueue_style( 'owl-transitions', ARKIO_CSS .'/owl.transitions.css', array(), '2.0.0', 'all' );
    wp_enqueue_style( 'fancybox', ARKIO_CSS .'/fancybox.css', array(), '2.0.0', 'all' );
    wp_enqueue_style( 'magnific-popup', ARKIO_CSS .'/magnific-popup.css', array(), '2.0.0', 'all' );
    wp_enqueue_style( 'arkio-style', ARKIO_CSS .'/styles.css', array(), ARKIO_VERSION, 'all' );
    wp_enqueue_style( 'element', ARKIO_CSS .'/elements.css', array(), ARKIO_VERSION, 'all' );
    if ( !function_exists('cs_framework_init') ) {
      wp_enqueue_style('arkio-default-style', get_template_directory_uri() . '/style.css', array(),  ARKIO_VERSION, 'all' );
    }
    wp_enqueue_style( 'arkio-heading-google-fonts', esc_url( arkio_heading_google_font_url() ), array(), ARKIO_VERSION, 'all' );
    // Scripts
    wp_enqueue_script( 'bootstrap', ARKIO_SCRIPTS . '/bootstrap.min.js', array( 'jquery' ), '5.0.1', true );
    wp_enqueue_script( 'imagesloaded');
    wp_enqueue_script( 'isotope', ARKIO_SCRIPTS . '/isotope.min.js', array( 'jquery' ), '2.2.2', true );
    wp_enqueue_script( 'countdown', ARKIO_SCRIPTS . '/countdown.js', array( 'jquery' ), '1.0.0', true );
    wp_enqueue_script( 'fancybox', ARKIO_SCRIPTS . '/fancybox.min.js', array( 'jquery' ), '2.1.5', true );
    wp_enqueue_script( 'instafeed', ARKIO_SCRIPTS . '/instafeed.min.js', array( 'jquery' ), '2.1.5', true );
    wp_enqueue_script( 'circle-progress', ARKIO_SCRIPTS . '/circle-progress.min.js', array( 'jquery' ), '2.1.5', true );
    wp_enqueue_script( 'masonry');
    wp_enqueue_script( 'owl-carousel', ARKIO_SCRIPTS . '/owl-carousel.js', array( 'jquery' ), '2.3.4', true );
    wp_enqueue_script( 'jquery-easing', ARKIO_SCRIPTS . '/jquery-easing.js', array( 'jquery' ), '1.4.0', true );
    wp_enqueue_script( 'wow', ARKIO_SCRIPTS . '/wow.min.js', array( 'jquery' ), '1.4.0', true );
    wp_enqueue_script( 'odometer', ARKIO_SCRIPTS . '/odometer.min.js', array( 'jquery' ), '0.4.8', true );
    wp_enqueue_script( 'magnific-popup', ARKIO_SCRIPTS . '/magnific-popup.js', array( 'jquery' ), '1.1.0', true );
    wp_enqueue_script( 'slick-slider', ARKIO_SCRIPTS . '/slick-slider.js', array( 'jquery' ), '1.6.0', true );
    wp_enqueue_script( 'swiper', ARKIO_SCRIPTS . '/swiper.min.js', array( 'jquery' ), '4.0.7', true );
    wp_enqueue_script( 'wc-quantity-increment', ARKIO_SCRIPTS . '/wc-quantity-increment.js', array( 'jquery' ), '1.0.0', true );
    wp_enqueue_script( 'arkio-scripts', ARKIO_SCRIPTS . '/scripts.js', array( 'jquery' ), ARKIO_VERSION, true );
    // Comments
    wp_enqueue_script( 'arkio-inline-validate', ARKIO_SCRIPTS . '/jquery.validate.min.js', array( 'jquery' ), '1.9.0', true );
    wp_add_inline_script( 'arkio-validate', 'jQuery(document).ready(function($) {$("#commentform").validate({rules: {author: {required: true,minlength: 2},email: {required: true,email: true},comment: {required: true,minlength: 10}}});});' );

    // Responsive Active
    $arkio_viewport = cs_get_option('theme_responsive');
    if( !$arkio_viewport ) {
      wp_enqueue_style( 'arkio-responsive', ARKIO_CSS .'/responsive.css', array(), ARKIO_VERSION, 'all' );
    }

    // Adds support for pages with threaded comments
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
      wp_enqueue_script( 'comment-reply' );
    }

  }
  add_action( 'wp_enqueue_scripts', 'arkio_scripts_styles' );
}

/**
 * Enqueue Files for BackEnd
 */
if ( ! function_exists( 'arkio_admin_scripts_styles' ) ) {
  function arkio_admin_scripts_styles() {

    wp_enqueue_style( 'arkio-admin-main', ARKIO_CSS . '/admin-styles.css', true );
    wp_enqueue_style( 'flaticon', ARKIO_CSS . '/flaticon.css', true );
    wp_enqueue_style( 'themify-icons', ARKIO_CSS . '/themify-icons.css', true );
    wp_enqueue_script( 'arkio-admin-scripts', ARKIO_SCRIPTS . '/admin-scripts.js', true );

  }
  add_action( 'admin_enqueue_scripts', 'arkio_admin_scripts_styles' );
}
