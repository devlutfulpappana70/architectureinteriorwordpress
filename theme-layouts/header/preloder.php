<?php
	// Logo Image
	// Metabox - Header Transparent
	$arkio_id    = ( isset( $post ) ) ? $post->ID : 0;
	$arkio_id    = ( is_home() ) ? get_option( 'page_for_posts' ) : $arkio_id;
	$arkio_id    = ( is_woocommerce_shop() ) ? wc_get_page_id( 'shop' ) : $arkio_id;
	$arkio_meta  = get_post_meta( $arkio_id, 'page_type_metabox'. true );
	$arkio_preloader_image  = cs_get_option( 'preloader_image' );

	$arkio_preloader_url = wp_get_attachment_url( $arkio_preloader_image );
	$arkio_preloader_alt = get_post_meta( $arkio_preloader_image, '_wp_attachment_image_alt', true );

	if ( $arkio_preloader_url ) {
		$arkio_preloader_url = $arkio_preloader_url;
	} else {
		$arkio_preloader_url = ARKIO_IMAGES.'/preloader.png';
	}

?>
<!-- start preloader -->
<div class="preloader">
    <div class="vertical-centered-box">
        <div class="content">
            <div class="loader-circle"></div>
            <div class="loader-line-mask">
                <div class="loader-line"></div>
            </div>
            <img src="<?php echo esc_url( $arkio_preloader_url ); ?>" alt="<?php echo esc_attr( $arkio_preloader_alt ); ?>">
        </div>
    </div>
</div>
<!-- end preloader -->