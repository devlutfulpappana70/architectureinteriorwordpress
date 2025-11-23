<?php
	// Metabox
	$arkio_id    = ( isset( $post ) ) ? $post->ID : 0;
	$arkio_id    = ( is_home() ) ? get_option( 'page_for_posts' ) : $arkio_id;
	$arkio_id    = ( is_woocommerce_shop() ) ? wc_get_page_id( 'shop' ) : $arkio_id;
	$arkio_meta  = get_post_meta( $arkio_id, 'page_type_metabox', true );
	if ($arkio_meta && is_page()) {
		$arkio_title_bar_padding = $arkio_meta['title_area_spacings'];
	} else { $arkio_title_bar_padding = ''; }
	// Padding - Theme Options
	if ($arkio_title_bar_padding && $arkio_title_bar_padding !== 'padding-default') {
		$arkio_title_top_spacings = $arkio_meta['title_top_spacings'];
		$arkio_title_bottom_spacings = $arkio_meta['title_bottom_spacings'];
		if ($arkio_title_bar_padding === 'padding-custom') {
			$arkio_title_top_spacings = $arkio_title_top_spacings ? 'padding-top:'. arkio_check_px($arkio_title_top_spacings) .';' : '';
			$arkio_title_bottom_spacings = $arkio_title_bottom_spacings ? 'padding-bottom:'. arkio_check_px($arkio_title_bottom_spacings) .';' : '';
			$arkio_custom_padding = $arkio_title_top_spacings . $arkio_title_bottom_spacings;
		} else {
			$arkio_custom_padding = '';
		}
	} else {
		$arkio_title_bar_padding = cs_get_option('title_bar_padding');
		$arkio_titlebar_top_padding = cs_get_option('titlebar_top_padding');
		$arkio_titlebar_bottom_padding = cs_get_option('titlebar_bottom_padding');
		if ($arkio_title_bar_padding === 'padding-custom') {
			$arkio_titlebar_top_padding = $arkio_titlebar_top_padding ? 'padding-top:'. arkio_check_px($arkio_titlebar_top_padding) .';' : '';
			$arkio_titlebar_bottom_padding = $arkio_titlebar_bottom_padding ? 'padding-bottom:'. arkio_check_px($arkio_titlebar_bottom_padding) .';' : '';
			$arkio_custom_padding = $arkio_titlebar_top_padding . $arkio_titlebar_bottom_padding;
		} else {
			$arkio_custom_padding = '';
		}
	}
	// Banner Type - Meta Box
	if ($arkio_meta && is_page()) {
		$arkio_banner_type = $arkio_meta['banner_type'];
	} else { $arkio_banner_type = ''; }
	// Header Style
	if ($arkio_meta) {
	  $arkio_header_design  = $arkio_meta['select_header_design'];
	  $arkio_hide_breadcrumbs  = $arkio_meta['hide_breadcrumbs'];
	} else {
	  $arkio_header_design  = cs_get_option('select_header_design');
	  $arkio_hide_breadcrumbs = cs_get_option('need_breadcrumbs');
	}
	if ( $arkio_header_design === 'default') {
	  $arkio_header_design_actual  = cs_get_option('select_header_design');
	} else {
	  $arkio_header_design_actual = ( $arkio_header_design ) ? $arkio_header_design : cs_get_option('select_header_design');
	}
	if ( $arkio_header_design_actual == 'style_two') {
		$overly_class = ' overly';
	} else {
		$overly_class = ' ';
	}
	// Overlay Color - Theme Options
		if ($arkio_meta && is_page()) {
			$arkio_bg_overlay_color = $arkio_meta['titlebar_bg_overlay_color'];
			$title_color = isset($arkio_meta['title_color']) ? $arkio_meta['title_color'] : '';
		} else { $arkio_bg_overlay_color = ''; }
		if (!empty($arkio_bg_overlay_color)) {
			$arkio_bg_overlay_color = $arkio_bg_overlay_color;
			$title_color = $title_color;
		} else {
			$arkio_bg_overlay_color = cs_get_option('titlebar_bg_overlay_color');
			$title_color = cs_get_option('title_color');
		}
		$e_uniqid        = uniqid();
		$inline_style  = '';
		if ( $arkio_bg_overlay_color ) {
		 $inline_style .= '.wpo-page-title-'.$e_uniqid .'.wpo-page-title {';
		 $inline_style .= ( $arkio_bg_overlay_color ) ? 'background-color:'. $arkio_bg_overlay_color.';' : '';
		 $inline_style .= '}';
		}
		if ( $title_color ) {
		 $inline_style .= '.wpo-page-title-'.$e_uniqid .'.wpo-page-title h2, .page-title-'.$e_uniqid .'.wpo-page-title .breadcrumb li, .wpo-page-title-'.$e_uniqid .'.wpo-page-title .breadcrumbs ul li a {';
		 $inline_style .= ( $title_color ) ? 'color:'. $title_color.';' : '';
		 $inline_style .= '}';
		}
		// add inline style
		arkio_add_inline_style( $inline_style );
		$styled_class  = ' page-title-'.$e_uniqid;
	// Background - Type
	if( $arkio_meta ) {
		$title_bar_bg = $arkio_meta['title_area_bg'];
	} else {
		$title_bar_bg = '';
	}
	$arkio_custom_header = get_custom_header();
	$header_text_color = get_theme_mod( 'header_textcolor' );
	$background_color = get_theme_mod( 'background_color' );
	if( isset( $title_bar_bg['image'] ) && ( $title_bar_bg['image'] ||  $title_bar_bg['color'] ) ) {
	  extract( $title_bar_bg );
	  $arkio_background_image       = ( ! empty( $image ) ) ? 'background-image: url(' . esc_url($image) . ');' : '';
	  $arkio_background_repeat      = ( ! empty( $image ) && ! empty( $repeat ) ) ? ' background-repeat: ' . esc_attr( $repeat) . ';' : '';
	  $arkio_background_position    = ( ! empty( $image ) && ! empty( $position ) ) ? ' background-position: ' . esc_attr($position) . ';' : '';
	  $arkio_background_size    = ( ! empty( $image ) && ! empty( $size ) ) ? ' background-size: ' . esc_attr($size) . ';' : '';
	  $arkio_background_attachment    = ( ! empty( $image ) && ! empty( $size ) ) ? ' background-attachment: ' . esc_attr( $attachment ) . ';' : '';
	  $arkio_background_color       = ( ! empty( $color ) ) ? ' background-color: ' . esc_attr( $color ) . ';' : '';
	  $arkio_background_style       = ( ! empty( $image ) ) ? $arkio_background_image . $arkio_background_repeat . $arkio_background_position . $arkio_background_size . $arkio_background_attachment : '';
	  $arkio_title_bg = ( ! empty( $arkio_background_style ) || ! empty( $arkio_background_color ) ) ? $arkio_background_style . $arkio_background_color : '';
	} elseif( $arkio_custom_header->url ) {
		$arkio_title_bg = 'background-image:  url('. esc_url( $arkio_custom_header->url ) .');';
	} else {
		$arkio_title_bg = '';
	}
	if($arkio_banner_type === 'hide-title-area') { // Hide Title Area
	} elseif($arkio_meta && $arkio_banner_type === 'revolution-slider') { // Hide Title Area
		echo do_shortcode($arkio_meta['page_revslider']);
	} else {
	?>
	<section class="wpo-page-title <?php echo esc_attr( $overly_class.$styled_class.' '.$arkio_banner_type ); ?>"  style="<?php echo esc_attr( $arkio_title_bg.''.$arkio_custom_padding ); ?>">
	  <div class="container">
	      <div class="row">
	          <div class="col wpo-breadcumb-wrap col-xs-12">
                <div class="page-title">
                	<h2><?php echo arkio_title_area(); ?></h2>
                </div>
	              <?php if ( !$arkio_hide_breadcrumbs && function_exists( 'breadcrumb_trail' )) { breadcrumb_trail();  } ?>
	          </div>
	      </div> <!-- end row -->
	  </div> <!-- end container -->
	</section>
  <!-- end page-title -->
<?php } ?>