<?php
// Metabox
global $post;
$arkio_id    = ( isset( $post ) ) ? $post->ID : false;
$arkio_id    = ( is_home() ) ? get_option( 'page_for_posts' ) : $arkio_id;
$arkio_id    = ( is_woocommerce_shop() ) ? wc_get_page_id( 'shop' ) : $arkio_id;
$arkio_id    = ( ! is_tag() && ! is_archive() && ! is_search() && ! is_404() && ! is_singular('testimonial') ) ? $arkio_id : false;
$arkio_meta  = get_post_meta( $arkio_id, 'page_type_metabox', true );
  if ($arkio_meta) {
    $arkio_topbar_options = $arkio_meta['topbar_options'];
  } else {
    $arkio_topbar_options = '';
  }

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
  
$arkio_header_design_actual = $arkio_header_design_actual ? $arkio_header_design_actual : 'style_one';

// Define Theme Options and Metabox varials in right way!
if ($arkio_meta) {
  if ($arkio_topbar_options === 'custom' && $arkio_topbar_options !== 'default') {
    $arkio_top_left          = $arkio_meta['top_left'];
    $arkio_top_right          = $arkio_meta['top_right'];
    $arkio_hide_topbar        = $arkio_topbar_options;
    $arkio_topbar_bg          = $arkio_meta['topbar_bg'];
    if ($arkio_topbar_bg) {
      $arkio_topbar_bg = 'background-color: '. $arkio_topbar_bg .';';
    } else {$arkio_topbar_bg = '';}
  } else {
    $arkio_top_left          = cs_get_option('top_left');
    $arkio_top_right          = cs_get_option('top_right');
    $arkio_hide_topbar        = cs_get_option('top_bar');
    $arkio_topbar_bg          = '';
  }
} else {
  // Theme Options fields
  $arkio_top_left         = cs_get_option('top_left');
  $arkio_top_right          = cs_get_option('top_right');
  $arkio_hide_topbar        = cs_get_option('top_bar');
  $arkio_topbar_bg          = '';
}
// All options
if ( $arkio_meta && $arkio_topbar_options === 'custom' && $arkio_topbar_options !== 'default' ) {
  $arkio_top_right = ( $arkio_top_right ) ? $arkio_meta['top_right'] : cs_get_option('top_right');
  $arkio_top_left = ( $arkio_top_left ) ? $arkio_meta['top_left'] : cs_get_option('top_left');
} else {
  $arkio_top_right = cs_get_option('top_right');
  $arkio_top_left = cs_get_option('top_left');
}
if ( $arkio_meta && $arkio_topbar_options !== 'default' ) {
  if ( $arkio_topbar_options === 'hide_topbar' ) {
    $arkio_hide_topbar = 'hide';
  } else {
    $arkio_hide_topbar = 'show';
  }
} else {
  $arkio_hide_topbar_check = cs_get_option( 'top_bar' );
  if ( $arkio_hide_topbar_check === true ) {
     $arkio_hide_topbar = 'hide';
  } else {
     $arkio_hide_topbar = 'show';
  }
}
if ( $arkio_meta ) {
  $arkio_topbar_bg = ( $arkio_topbar_bg ) ? $arkio_meta['topbar_bg'] : '';
} else {
  $arkio_topbar_bg = '';
}
if ( $arkio_topbar_bg ) {
  $arkio_topbar_bg = 'background-color: '. $arkio_topbar_bg .';';
} else { $arkio_topbar_bg = ''; }

if( $arkio_hide_topbar === 'show' && ( $arkio_top_left || $arkio_top_right ) ) {
?>
 <div class="topbar" style="<?php echo esc_attr( $arkio_topbar_bg ); ?>">
    <div class="container-fluid">
        <div class="row">
            <div class="col col-lg-7 col-md-12 col-12">
               <?php echo do_shortcode( $arkio_top_left ); ?>
            </div>
            <div class="col col-lg-5 col-md-12 col-12">
                <?php echo do_shortcode( $arkio_top_right ); ?>
            </div>
        </div>
    </div>
</div> <!-- end topbar -->
<?php } // Hide Topbar - From Metabox