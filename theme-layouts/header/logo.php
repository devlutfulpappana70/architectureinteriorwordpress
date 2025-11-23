<?php
// Metabox
global $post;
$arkio_id    = ( isset( $post ) ) ? $post->ID : false;
$arkio_id    = ( is_home() ) ? get_option( 'page_for_posts' ) : $arkio_id;
$arkio_id    = ( is_woocommerce_shop() ) ? wc_get_page_id( 'shop' ) : $arkio_id;
$arkio_id    = ( ! is_tag() && ! is_archive() && ! is_search() && ! is_404() && ! is_singular('service') ) ? $arkio_id : false;
$arkio_meta  = get_post_meta( $arkio_id, 'page_type_metabox', true );
// Header Style
if ( $arkio_meta ) {
  $arkio_header_design  = $arkio_meta['select_header_design'];
} else {
  $arkio_header_design  = cs_get_option( 'select_header_design' );
}

if ( $arkio_header_design === 'default' ) {
  $arkio_header_design_actual  = cs_get_option( 'select_header_design' );
} else {
  $arkio_header_design_actual = ( $arkio_header_design ) ? $arkio_header_design : cs_get_option('select_header_design');
}
$arkio_header_design_actual = $arkio_header_design_actual ? $arkio_header_design_actual : 'style_four';

$arkio_logo = cs_get_option( 'arkio_logo' );
$arkio_trlogo = cs_get_option( 'arkio_trlogo' );

$logo_url = wp_get_attachment_url( $arkio_logo );
$logo_alt = get_post_meta( $arkio_logo, '_wp_attachment_image_alt', true );

$trlogo_url = wp_get_attachment_url( $arkio_trlogo );
$trlogo_alt = get_post_meta( $arkio_trlogo, '_wp_attachment_image_alt', true );

if ( $logo_url ) {
  $logo_url = $logo_url;
} else {
 $logo_url = ARKIO_IMAGES.'/logo.svg';
}

if ( $trlogo_url ) {
  $trlogo_url = $trlogo_url;
} else {
 $trlogo_url = ARKIO_IMAGES.'/tr-logo.svg';
}

if ( $arkio_header_design_actual == 'style_two' ||  $arkio_header_design_actual == 'style_three' ) {
  $arkio_logo_url = $trlogo_url;
  $arkio_logo_alt = $trlogo_alt;
} else {
  $arkio_logo_url = $logo_url;
  $arkio_logo_alt = $logo_alt;
}

if ( has_nav_menu( 'primary' ) ) {
  $logo_padding = ' has_menu ';
}
else {
   $logo_padding = ' dont_has_menu ';
}

// Logo Spacings
$arkio_brand_max_width = cs_get_option( 'arkio_logo_width' );
$arkio_brand_logo_top = cs_get_option( 'arkio_logo_top' );
$arkio_brand_logo_bottom = cs_get_option( 'arkio_logo_bottom' );
if ( $arkio_brand_logo_top ) {
  $arkio_brand_logo_top = 'padding-top:'. arkio_check_px( $arkio_brand_logo_top ) .';';
} else { $arkio_brand_logo_top = ''; }
if ( $arkio_brand_logo_bottom ) {
  $arkio_brand_logo_bottom = 'padding-bottom:'. arkio_check_px( $arkio_brand_logo_bottom ) .';';
} else { $arkio_brand_logo_bottom = ''; }
if ( $arkio_brand_max_width ) {
  $arkio_brand_max_width = 'max-width:'. arkio_check_px( $arkio_brand_max_width ) .';';
} else { $arkio_brand_max_width = ''; }
?>
<div class="site-logo <?php echo esc_attr( $logo_padding ); ?>" style="<?php echo esc_attr( $arkio_brand_logo_top ); echo esc_attr( $arkio_brand_logo_bottom ); ?>">
   <?php if ( $arkio_logo ) {
    ?>
      <a class="navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
       <img style="<?php echo esc_attr( $arkio_brand_max_width ); ?>" src="<?php echo esc_url( $arkio_logo_url ); ?>" alt=" <?php echo esc_attr( $arkio_logo_alt ); ?>">
     </a>
   <?php } elseif( has_custom_logo() ) {
      the_custom_logo();
    } else {
    ?>
    <a class="navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
       <img style="<?php echo esc_attr( $arkio_brand_max_width ); ?>" src="<?php echo esc_url( $arkio_logo_url ); ?>" alt="<?php echo get_bloginfo('name'); ?>">
     </a>
   <?php
  } ?>
</div>