<?php
$arkio_id    = ( isset( $post ) ) ? $post->ID : 0;
$arkio_id    = ( is_home() ) ? get_option( 'page_for_posts' ) : $arkio_id;
$arkio_id    = ( is_woocommerce_shop() ) ? wc_get_page_id( 'shop' ) : $arkio_id;
$arkio_meta  = get_post_meta( $arkio_id, 'page_type_metabox', true);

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
$arkio_header_design_actual = $arkio_header_design_actual ? $arkio_header_design_actual : 'style_one';

$arkio_cart_widget  = cs_get_option( 'arkio_cart_widget' );
$arkio_search  = cs_get_option( 'arkio_header_search' );

?>
<div class="col-lg-2 col-md-2 col-2">
  <div class="header-search-form-wrapper header-right">
    <?php
      if ( !$arkio_search ) { ?>
      <div class="cart-search-contact">
          <button class="search-toggle-btn"><i class="fi flaticon-search"></i></button>
          <div class="header-search-form">
              <form method="get" action="<?php echo esc_url( home_url('/') ); ?>" class="form" >
                  <div>
                      <input type="text" name="s" class="form-control" placeholder="<?php echo esc_attr__( 'Search here','arkio' ); ?>">
                      <button type="submit"><i class="fi flaticon-search"></i></button>
                  </div>
              </form>
          </div>
      </div>
    <?php } 
    if ( $arkio_cart_widget && class_exists( 'WooCommerce' ) ) {
      get_template_part( 'theme-layouts/header/top','cart' );
    }
    ?>
  </div>
</div>
