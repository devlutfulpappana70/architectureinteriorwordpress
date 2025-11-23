<?php
/*
 * All Theme Options for Arkio theme.
 * Author & Copyright:wpoceans
 * URL: http://themeforest.net/user/wpoceans
 */

function arkio_settings( $settings ) {

  $settings           = array(
    'menu_title'      => ARKIO_NAME . esc_html__(' Options', 'arkio'),
    'menu_slug'       => sanitize_title(ARKIO_NAME) . '_options',
    'menu_type'       => 'theme',
    'menu_icon'       => 'dashicons-awards',
    'menu_position'   => '4',
    'ajax_save'       => false,
    'show_reset_all'  => true,
    'framework_title' => ARKIO_NAME .' <small>V-'. ARKIO_VERSION .' by <a href="'. ARKIO_BRAND_URL .'" target="_blank">'. ARKIO_BRAND_NAME .'</a></small>',
  );

  return $settings;

}
add_filter( 'cs_framework_settings', 'arkio_settings' );

// Theme Framework Options
function arkio_options( $options ) {

  $options      = array(); // remove old options

  // ------------------------------
  // Branding
  // ------------------------------
  $options[]   = array(
    'name'     => 'arkio_theme_branding',
    'title'    => esc_html__('Site Brand', 'arkio'),
    'icon'     => 'fa fa-address-book-o',
    'sections' => array(

      // brand logo tab
      array(
        'name'     => 'brand_logo',
        'title'    => esc_html__('Logo', 'arkio'),
        'icon'     => 'fa fa-star',
        'fields'   => array(

          // Site Logo
          array(
            'type'    => 'notice',
            'class'   => 'info cs-arkio-heading',
            'content' => esc_html__('Site Logo', 'arkio')
          ),
          array(
            'id'    => 'arkio_logo',
            'type'  => 'image',
            'title' => esc_html__('Default Logo', 'arkio'),
            'info'  => esc_html__('Upload your default logo here. If you not upload, then site title will load in this logo location.', 'arkio'),
            'add_title' => esc_html__('Add Logo', 'arkio'),
          ),
          array(
            'id'    => 'arkio_trlogo',
            'type'  => 'image',
            'title' => esc_html__('Transparent Logo', 'arkio'),
            'info'  => esc_html__('Upload your Transparent logo here. If you not upload, then site title will load in this logo location.', 'arkio'),
            'add_title' => esc_html__('Add Logo', 'arkio'),
          ),
          array(
            'id'          => 'arkio_logo_width',
            'type'        => 'number',
            'title'       => esc_html__('Logo Max Width', 'arkio'),
            'attributes'  => array( 'Max Width' => 250 ),
            'unit'        => 'px',
          ),
          array(
            'id'          => 'arkio_logo_top',
            'type'        => 'number',
            'title'       => esc_html__('Logo Top Space', 'arkio'),
            'attributes'  => array( 'placeholder' => 5 ),
            'unit'        => 'px',
          ),
          array(
            'id'          => 'arkio_logo_bottom',
            'type'        => 'number',
            'title'       => esc_html__('Logo Bottom Space', 'arkio'),
            'attributes'  => array( 'placeholder' => 5 ),
            'unit'        => 'px',
          ),
          // WordPress Admin Logo
          array(
            'type'    => 'notice',
            'class'   => 'info cs-arkio-heading',
            'content' => esc_html__('WordPress Admin Logo', 'arkio')
          ),
          array(
            'id'    => 'brand_logo_wp',
            'type'  => 'image',
            'title' => esc_html__('Login logo', 'arkio'),
            'info'  => esc_html__('Upload your WordPress login page logo here.', 'arkio'),
            'add_title' => esc_html__('Add Login Logo', 'arkio'),
          ),
        ) // end: fields
      ), // end: section
    ),
  );

  // ------------------------------
  // Layout
  // ------------------------------
  $options[] = array(
    'name'   => 'theme_layout',
    'title'  => esc_html__('Layout', 'arkio'),
    'icon'   => 'fa fa-file-text'
  );

  $options[]      = array(
    'name'        => 'theme_general',
    'title'       => esc_html__('General Settings', 'arkio'),
    'icon'        => 'fa fa-cog',

    // begin: fields
    'fields'      => array(

      // -----------------------------
      // Begin: Responsive
      // -----------------------------
       array(
        'id'    => 'theme_responsive',
        'off_text'  => 'No',
        'on_text'  => 'Yes',
        'type'  => 'switcher',
        'title' => esc_html__('Responsive', 'arkio'),
        'info' => esc_html__('Turn on if you don\'t want your site to be responsive.', 'arkio'),
        'default' => false,
      ),
      array(
        'id'    => 'theme_preloder',
        'off_text'  => 'No',
        'on_text'  => 'Yes',
        'type'  => 'switcher',
        'title' => esc_html__('Preloder', 'arkio'),
        'info' => esc_html__('Turn off if you don\'t want your site to be Preloder.', 'arkio'),
        'default' => true,
      ),
      array(
        'id'    => 'preloader_image',
        'type'  => 'image',
        'title' => esc_html__('Preloader Logo', 'arkio'),
        'info'  => esc_html__('Upload your preoader logo here. If you not upload, then site preoader will load in this preloader location.', 'arkio'),
        'add_title' => esc_html__('Add Logo', 'arkio'),
        'dependency' => array( 'theme_preloder', '==', 'true' ),
      ),
      array(
        'id'    => 'theme_layout_width',
        'type'  => 'image_select',
        'title' => esc_html__('Full Width & Extra Width', 'arkio'),
        'info' => esc_html__('Boxed or Fullwidth? Choose your site layout width. Default : Full Width', 'arkio'),
        'options'      => array(
          'container'    => ARKIO_CS_IMAGES .'/boxed-width.jpg',
          'container-fluid'    => ARKIO_CS_IMAGES .'/full-width.jpg',
        ),
        'default'      => 'container-fluid',
        'radio'      => true,
      ),
       array(
        'id'    => 'theme_page_comments',
        'type'  => 'switcher',
        'title' => esc_html__('Hide Page Comments?', 'arkio'),
        'label' => esc_html__('Yes! Hide Page Comments.', 'arkio'),
        'on_text' => esc_html__('Yes', 'arkio'),
        'off_text' => esc_html__('No', 'arkio'),
        'default' => false,
      ),
      array(
        'type'    => 'notice',
        'class'   => 'info cs-arkio-heading',
        'content' => esc_html__('Background Options', 'arkio'),
        'dependency' => array( 'theme_layout_width_container', '==', 'true' ),
      ),
      array(
        'id'             => 'theme_layout_bg_type',
        'type'           => 'select',
        'title'          => esc_html__('Background Type', 'arkio'),
        'options'        => array(
          'bg-image' => esc_html__('Image', 'arkio'),
          'bg-pattern' => esc_html__('Pattern', 'arkio'),
        ),
        'dependency' => array( 'theme_layout_width_container', '==', 'true' ),
      ),
      array(
        'id'    => 'theme_layout_bg_pattern',
        'type'  => 'image_select',
        'title' => esc_html__('Background Pattern', 'arkio'),
        'info' => esc_html__('Select background pattern', 'arkio'),
        'options'      => array(
          'pattern-1'    => ARKIO_CS_IMAGES . '/pattern-1.png',
          'pattern-2'    => ARKIO_CS_IMAGES . '/pattern-2.png',
          'pattern-3'    => ARKIO_CS_IMAGES . '/pattern-3.png',
          'pattern-4'    => ARKIO_CS_IMAGES . '/pattern-4.png',
          'custom-pattern'  => ARKIO_CS_IMAGES . '/pattern-5.png',
        ),
        'default'      => 'pattern-1',
        'radio'      => true,
        'dependency' => array( 'theme_layout_width_container|theme_layout_bg_type', '==|==', 'true|bg-pattern' ),
      ),
      array(
        'id'      => 'custom_bg_pattern',
        'type'    => 'upload',
        'title'   => esc_html__('Custom Pattern', 'arkio'),
        'dependency' => array( 'theme_layout_width_container|theme_layout_bg_type|theme_layout_bg_pattern_custom-pattern', '==|==|==', 'true|bg-pattern|true' ),
        'info' => __('Select your custom background pattern. <br />Note, background pattern image will be repeat in all x and y axis. So, please consider all repeatable area will perfectly fit your custom patterns.', 'arkio'),
      ),
      array(
        'id'      => 'theme_layout_bg',
        'type'    => 'background',
        'title'   => esc_html__('Background', 'arkio'),
        'dependency' => array( 'theme_layout_width_container|theme_layout_bg_type', '==|==', 'true|bg-image' ),
      ),

    ), // end: fields

  );

  // ------------------------------
  // Header Sections
  // ------------------------------
  $options[]   = array(
    'name'     => 'theme_header_tab',
    'title'    => esc_html__('Header Settings', 'arkio'),
    'icon'     => 'fa fa-sliders',
    'sections' => array(

      // header design tab
      array(
        'name'     => 'header_design_tab',
        'title'    => esc_html__('Design', 'arkio'),
        'icon'     => 'fa fa-magic',
        'fields'   => array(

          // Header Select
          array(
            'id'           => 'select_header_design',
            'type'         => 'image_select',
            'title'        => esc_html__('Select Header Design', 'arkio'),
            'options'      => array(
              'style_one'    => ARKIO_CS_IMAGES .'/hs-1.png',
              'style_two'    => ARKIO_CS_IMAGES .'/hs-2.png',
              'style_three'    => ARKIO_CS_IMAGES .'/hs-3.png',
              'style_four'    => ARKIO_CS_IMAGES .'/hs-3.png',
            ),
            'attributes' => array(
              'data-depend-id' => 'header_design',
            ),
            'radio'        => true,
            'default'   => 'style_four',
            'info' => esc_html__('Select your header design, following options will may differ based on your selection of header design.', 'arkio'),
          ),
          // Header Select

          // Extra's
          array(
            'type'    => 'notice',
            'class'   => 'info cs-arkio-heading',
            'content' => esc_html__('Extra\'s', 'arkio'),
          ),
          array(
            'id'    => 'sticky_header',
            'type'  => 'switcher',
            'title' => esc_html__('Sticky Header', 'arkio'),
            'info' => esc_html__('Turn On if you want your naviagtion bar on sticky.', 'arkio'),
            'default' => true,
          ),
          array(
            'id'    => 'arkio_cart_widget',
            'type'  => 'switcher',
            'title' => esc_html__('Header Cart', 'arkio'),
            'info' => esc_html__('Turn On if you want to Show Header Cart .', 'arkio'),
            'default' => false,
          ),
          array(
            'id'    => 'arkio_header_search',
            'type'  => 'switcher',
            'title' => esc_html__('Header Search', 'arkio'),
            'info' => esc_html__('Turn On if you want to Hide Header Search .', 'arkio'),
            'default' => false,
          ),
        )
      ),

      // header top bar
      array(
        'name'     => 'header_top_bar_tab',
        'title'    => esc_html__('Top Bar', 'arkio'),
        'icon'     => 'fa fa-minus',
        'fields'   => array(

          array(
            'id'          => 'top_bar',
            'type'        => 'switcher',
            'title'       => esc_html__('Hide Top Bar', 'arkio'),
            'on_text'     => esc_html__('Yes', 'arkio'),
            'off_text'    => esc_html__('No', 'arkio'),
            'default'     => true,
          ),
          array(
            'id'          => 'top_left',
            'title'       => esc_html__('Top left Block', 'arkio'),
            'desc'        => esc_html__('Top bar left block.', 'arkio'),
            'type'        => 'textarea',
            'shortcode'   => true,
            'dependency'  => array('top_bar', '==', false),
          ),
          array(
            'id'          => 'top_right',
            'title'       => esc_html__('Top Right Block', 'arkio'),
            'desc'        => esc_html__('Top bar right block.', 'arkio'),
            'type'        => 'textarea',
            'shortcode'   => true,
            'dependency'  => array('top_bar', '==', false),
          ),
        )
      ),

      // header banner
      array(
        'name'     => 'header_banner_tab',
        'title'    => esc_html__('Title Bar (or) Banner', 'arkio'),
        'icon'     => 'fa fa-bullhorn',
        'fields'   => array(

          // Title Area
          array(
            'type'    => 'notice',
            'class'   => 'info cs-arkio-heading',
            'content' => esc_html__('Title Area', 'arkio')
          ),
          array(
            'id'      => 'need_title_bar',
            'type'    => 'switcher',
            'title'   => esc_html__('Title Bar ?', 'arkio'),
            'label'   => esc_html__('If you want to Hide title bar in your sub-pages, please turn this ON.', 'arkio'),
            'default'    => false,
          ),
          array(
            'id'             => 'title_bar_padding',
            'type'           => 'select',
            'title'          => esc_html__('Padding Spaces Top & Bottom', 'arkio'),
            'options'        => array(
              'padding-default' => esc_html__('Default Spacing', 'arkio'),
              'padding-custom' => esc_html__('Custom Padding', 'arkio'),
            ),
            'dependency'   => array( 'need_title_bar', '==', 'false' ),
          ),
          array(
            'id'             => 'titlebar_top_padding',
            'type'           => 'text',
            'title'          => esc_html__('Padding Top', 'arkio'),
            'attributes' => array(
              'placeholder'     => '100px',
            ),
            'dependency'   => array( 'title_bar_padding', '==', 'padding-custom' ),
          ),
          array(
            'id'             => 'titlebar_bottom_padding',
            'type'           => 'text',
            'title'          => esc_html__('Padding Bottom', 'arkio'),
            'attributes' => array(
              'placeholder'     => '100px',
            ),
            'dependency'   => array( 'title_bar_padding', '==', 'padding-custom' ),
          ),

          array(
            'type'    => 'notice',
            'class'   => 'info cs-arkio-heading',
            'content' => esc_html__('Background Options', 'arkio'),
            'dependency' => array( 'need_title_bar', '==', 'false' ),
          ),
          array(
            'id'      => 'titlebar_bg_overlay_color',
            'type'    => 'color_picker',
            'title'   => esc_html__('Overlay Color', 'arkio'),
            'dependency' => array( 'need_title_bar', '==', 'false' ),
          ),
          array(
            'id'    => 'title_color',
            'type'  => 'color_picker',
            'title' => esc_html__('Title Color', 'arkio'),
            'dependency'   => array('banner_type', '==', 'default-title'),
          ),

          array(
            'type'    => 'notice',
            'class'   => 'info cs-arkio-heading',
            'content' => esc_html__('Breadcrumbs', 'arkio'),
          ),
         array(
            'id'      => 'need_breadcrumbs',
            'type'    => 'switcher',
            'title'   => esc_html__('Hide Breadcrumbs', 'arkio'),
            'label'   => esc_html__('If you want to hide breadcrumbs in your banner, please turn this ON.', 'arkio'),
            'default'    => false,
          ),
        )
      ),

    ),
  );

  // ------------------------------
  // Footer Section
  // ------------------------------
  $options[]   = array(
    'name'     => 'footer_section',
    'title'    => esc_html__('Footer Settings', 'arkio'),
    'icon'     => 'fa fa-cogs',
    'sections' => array(

      // footer widgets
      array(
        'name'     => 'footer_widgets_tab',
        'title'    => esc_html__('Widget Area', 'arkio'),
        'icon'     => 'fa fa-th',
        'fields'   => array(

          // Footer Widget Block
          array(
            'type'    => 'notice',
            'class'   => 'info cs-arkio-heading',
            'content' => esc_html__('Footer Widget Block', 'arkio')
          ),
          array(
            'id'    => 'footer_widget_block',
            'type'  => 'switcher',
            'title' => esc_html__('Enable Widget Block', 'arkio'),
            'info' => __('If you turn this ON, then Goto : Appearance > Widgets. There you can see <strong>Footer Widget 1,2,3 or 4</strong> Widget Area, add your widgets there.', 'arkio'),
            'default' => true,
          ),
          array(
            'id'    => 'footer_widget_layout',
            'type'  => 'image_select',
            'title' => esc_html__('Widget Layouts', 'arkio'),
            'info' => esc_html__('Choose your footer widget theme-layouts.', 'arkio'),
            'default' => 4,
            'options' => array(
              1   => ARKIO_CS_IMAGES . '/footer/footer-1.png',
              2   => ARKIO_CS_IMAGES . '/footer/footer-2.png',
              3   => ARKIO_CS_IMAGES . '/footer/footer-3.png',
              4   => ARKIO_CS_IMAGES . '/footer/footer-4.png',
              5   => ARKIO_CS_IMAGES . '/footer/footer-5.png',
              6   => ARKIO_CS_IMAGES . '/footer/footer-6.png',
              7   => ARKIO_CS_IMAGES . '/footer/footer-7.png',
              8   => ARKIO_CS_IMAGES . '/footer/footer-8.png',
              9   => ARKIO_CS_IMAGES . '/footer/footer-9.png',
            ),
            'radio'       => true,
            'dependency'  => array('footer_widget_block', '==', true),
          ),
           array(
            'id'    => 'arkio_ft_bg',
            'type'  => 'image',
            'title' => esc_html__('Footer Background', 'arkio'),
            'info'  => esc_html__('Upload your footer background.', 'arkio'),
            'add_title' => esc_html__('footer background', 'arkio'),
            'dependency'  => array('footer_widget_block', '==', true),
          ),

        )
      ),

      // footer copyright
      array(
        'name'     => 'footer_copyright_tab',
        'title'    => esc_html__('Copyright Bar', 'arkio'),
        'icon'     => 'fa fa-copyright',
        'fields'   => array(

          // Copyright
          array(
            'type'    => 'notice',
            'class'   => 'info cs-arkio-heading',
            'content' => esc_html__('Copyright Layout', 'arkio'),
          ),
         array(
            'id'    => 'hide_copyright',
            'type'  => 'switcher',
            'title' => esc_html__('Hide Copyright?', 'arkio'),
            'default' => false,
            'on_text' => esc_html__('Yes', 'arkio'),
            'off_text' => esc_html__('No', 'arkio'),
            'label' => esc_html__('Yes, do it!', 'arkio'),
          ),
          array(
            'id'    => 'footer_copyright_layout',
            'type'  => 'image_select',
            'title' => esc_html__('Select Copyright Layout', 'arkio'),
            'info' => esc_html__('In above image, blue box is copyright text and yellow box is secondary text.', 'arkio'),
            'default'      => 'copyright-3',
            'options'      => array(
              'copyright-1'    => ARKIO_CS_IMAGES .'/footer/copyright-1.png',
              ),
            'radio'        => true,
            'dependency'     => array('hide_copyright', '!=', true),
          ),
          array(
            'id'    => 'copyright_text',
            'type'  => 'textarea',
            'title' => esc_html__('Copyright Text', 'arkio'),
            'shortcode' => true,
            'dependency' => array('hide_copyright', '!=', true),
            'after'       => 'Helpful shortcodes: [current_year] [home_url] or any shortcode.',
          ),

          // Copyright Another Text
          array(
            'type'    => 'notice',
            'class'   => 'warning cs-arkio-heading',
            'content' => esc_html__('Copyright Secondary Text', 'arkio'),
             'dependency'     => array('hide_copyright', '!=', true),
          ),
          array(
            'id'    => 'secondary_text',
            'type'  => 'textarea',
            'title' => esc_html__('Secondary Text', 'arkio'),
            'shortcode' => true,
            'dependency'     => array('hide_copyright', '!=', true),
          ),

        )
      ),

    ),
  );

  // ------------------------------
  // Design
  // ------------------------------
  $options[] = array(
    'name'   => 'theme_design',
    'title'  => esc_html__('Design', 'arkio'),
    'icon'   => 'fa fa-paint-brush'
  );

  // ------------------------------
  // color section
  // ------------------------------
  $options[]   = array(
    'name'     => 'theme_color_section',
    'title'    => esc_html__('Colors Settings', 'arkio'),
    'icon'     => 'fa fa-eyedropper',
    'fields' => array(

      array(
        'type'    => 'heading',
        'content' => esc_html__('Color Options', 'arkio'),
      ),
      array(
        'type'    => 'subheading',
        'wrap_class' => 'color-tab-content',
        'content' => esc_html__('All color options are available in our theme customizer. The reason of we used customizer options for color section is because, you can choose each part of color from there and see the changes instantly using customizer. Highly customizable colors are in Appearance > Customize', 'arkio'),
      ),

    ),
  );

  // ------------------------------
  // Typography section
  // ------------------------------
  $options[]   = array(
    'name'     => 'theme_typo_section',
    'title'    => esc_html__('Typography', 'arkio'),
    'icon'     => 'fa fa-header',
    'fields' => array(

      // Start fields
      array(
        'id'                  => 'typography',
        'type'                => 'group',
        'fields'              => array(
          array(
            'id'              => 'title',
            'type'            => 'text',
            'title'           => esc_html__('Title', 'arkio'),
          ),
          array(
            'id'              => 'selector',
            'type'            => 'textarea',
            'title'           => esc_html__('Selector', 'arkio'),
            'info'           => wp_kses( __('Enter css selectors like : <strong>body, .custom-class</strong>', 'arkio'), array( 'strong' => array() ) ),
          ),
          array(
            'id'              => 'font',
            'type'            => 'typography',
            'title'           => esc_html__('Font Family', 'arkio'),
          ),
          array(
            'id'              => 'size',
            'type'            => 'text',
            'title'           => esc_html__('Font Size', 'arkio'),
          ),
          array(
            'id'              => 'line_height',
            'type'            => 'text',
            'title'           => esc_html__('Line-Height', 'arkio'),
          ),
          array(
            'id'              => 'css',
            'type'            => 'textarea',
            'title'           => esc_html__('Custom CSS', 'arkio'),
          ),
        ),
        'button_title'        => esc_html__('Add New Typography', 'arkio'),
        'accordion_title'     => esc_html__('New Typography', 'arkio'),
      ),

      // Subset
      array(
        'id'                  => 'subsets',
        'type'                => 'select',
        'title'               => esc_html__('Subsets', 'arkio'),
        'class'               => 'chosen',
        'options'             => array(
          'latin'             => 'latin',
          'latin-ext'         => 'latin-ext',
          'cyrillic'          => 'cyrillic',
          'cyrillic-ext'      => 'cyrillic-ext',
          'greek'             => 'greek',
          'greek-ext'         => 'greek-ext',
          'vietnamese'        => 'vietnamese',
          'devanagari'        => 'devanagari',
          'khmer'             => 'khmer',
        ),
        'attributes'         => array(
          'data-placeholder' => 'Subsets',
          'multiple'         => 'multiple',
          'style'            => 'width: 200px;'
        ),
        'default'             => array( 'latin' ),
      ),

      array(
        'id'                  => 'font_weight',
        'type'                => 'select',
        'title'               => esc_html__('Font Weights', 'arkio'),
        'class'               => 'chosen',
        'options'             => array(
          '100'   => esc_html__('Thin 100', 'arkio'),
          '100i'  => esc_html__('Thin 100 Italic', 'arkio'),
          '200'   => esc_html__('Extra Light 200', 'arkio'),
          '200i'  => esc_html__('Extra Light 200 Italic', 'arkio'),
          '300'   => esc_html__('Light 300', 'arkio'),
          '300i'  => esc_html__('Light 300 Italic', 'arkio'),
          '400'   => esc_html__('Regular 400', 'arkio'),
          '400i'  => esc_html__('Regular 400 Italic', 'arkio'),
          '500'   => esc_html__('Medium 500', 'arkio'),
          '500i'  => esc_html__('Medium 500 Italic', 'arkio'),
          '600'   => esc_html__('Semi Bold 600', 'arkio'),
          '600i'  => esc_html__('Semi Bold 600 Italic', 'arkio'),
          '700'   => esc_html__('Bold 700', 'arkio'),
          '700i'  => esc_html__('Bold 700 Italic', 'arkio'),
          '800'   => esc_html__('Extra Bold 800', 'arkio'),
          '800i'  => esc_html__('Extra Bold 800 Italic', 'arkio'),
          '900'   => esc_html__('Black 900', 'arkio'),
          '900i'  => esc_html__('Black 900 Italic', 'arkio'),
        ),
        'attributes'         => array(
          'data-placeholder' => esc_html__('Font Weight', 'arkio'),
          'multiple'         => 'multiple',
          'style'            => 'width: 200px;'
        ),
        'default'             => array( '400' ),
      ),

      // Custom Fonts Upload
      array(
        'id'                 => 'font_family',
        'type'               => 'group',
        'title'              => esc_html__('Upload Custom Fonts', 'arkio'),
        'button_title'       => esc_html__('Add New Custom Font', 'arkio'),
        'accordion_title'    => esc_html__('Adding New Font', 'arkio'),
        'accordion'          => true,
        'desc'               => esc_html__('It is simple. Only add your custom fonts and click to save. After you can check "Font Family" selector. Do not forget to Save!', 'arkio'),
        'fields'             => array(

          array(
            'id'             => 'name',
            'type'           => 'text',
            'title'          => esc_html__('Font-Family Name', 'arkio'),
            'attributes'     => array(
              'placeholder'  => esc_html__('for eg. Arial', 'arkio')
            ),
          ),

          array(
            'id'             => 'ttf',
            'type'           => 'upload',
            'title'          => wp_kses(__('Upload .ttf <small><i>(optional)</i></small>', 'arkio'), array( 'small' => array(), 'i' => array() )),
            'settings'       => array(
              'upload_type'  => 'font',
              'insert_title' => esc_html__('Use this Font-Format', 'arkio'),
              'button_title' => wp_kses(__('Upload <i>.ttf</i>', 'arkio'), array( 'i' => array() )),
            ),
          ),

          array(
            'id'             => 'eot',
            'type'           => 'upload',
            'title'          => wp_kses(__('Upload .eot <small><i>(optional)</i></small>', 'arkio'), array( 'small' => array(), 'i' => array() )),
            'settings'       => array(
              'upload_type'  => 'font',
              'insert_title' => esc_html__('Use this Font-Format', 'arkio'),
              'button_title' => wp_kses(__('Upload <i>.eot</i>', 'arkio'), array( 'i' => array() )),
            ),
          ),

          array(
            'id'             => 'otf',
            'type'           => 'upload',
            'title'          => wp_kses(__('Upload .otf <small><i>(optional)</i></small>', 'arkio'), array( 'small' => array(), 'i' => array() )),
            'settings'       => array(
              'upload_type'  => 'font',
              'insert_title' => esc_html__('Use this Font-Format', 'arkio'),
              'button_title' => wp_kses(__('Upload <i>.otf</i>', 'arkio'), array( 'i' => array() )),
            ),
          ),

          array(
            'id'             => 'woff',
            'type'           => 'upload',
            'title'          => wp_kses(__('Upload .woff <small><i>(optional)</i></small>', 'arkio'), array( 'small' => array(), 'i' => array() )),
            'settings'       => array(
              'upload_type'  => 'font',
              'insert_title' => esc_html__('Use this Font-Format', 'arkio'),
              'button_title' =>wp_kses(__('Upload <i>.woff</i>', 'arkio'), array( 'i' => array() )),
            ),
          ),

          array(
            'id'             => 'css',
            'type'           => 'textarea',
            'title'          => wp_kses(__('Extra CSS Style <small><i>(optional)</i></small>', 'arkio'), array( 'small' => array(), 'i' => array() )),
            'attributes'     => array(
              'placeholder'  => esc_html__('for eg. font-weight: normal;', 'arkio'),
            ),
          ),

        ),
      ),
      // End All field

    ),
  );

  // ------------------------------
  // Pages
  // ------------------------------
  $options[] = array(
    'name'   => 'theme_pages',
    'title'  => esc_html__('Custom Pages', 'arkio'),
    'icon'   => 'fa fa-files-o'
  );

  
  // ------------------------------
  // Team Section
  // ------------------------------
  $options[]   = array(
    'name'     => 'team_section',
    'title'    => esc_html__('Team Settings', 'arkio'),
    'icon'     => 'fa fa-address-book-o',
    'fields' => array(

      // team name change
      array(
        'type'    => 'notice',
        'class'   => 'info cs-tmx-heading',
        'content' => esc_html__('Name Change', 'arkio')
      ),
      array(
        'id'      => 'theme_team_name',
        'type'    => 'text',
        'title'   => esc_html__('Team Name', 'arkio'),
        'attributes'     => array(
          'placeholder'  => 'Team'
        ),
      ),
      array(
        'id'      => 'theme_team_slug',
        'type'    => 'text',
        'title'   => esc_html__('Team Slug', 'arkio'),
        'attributes'     => array(
          'placeholder'  => 'team-item'
        ),
      ),
      array(
        'id'      => 'theme_team_cat_slug',
        'type'    => 'text',
        'title'   => esc_html__('Team Category Slug', 'arkio'),
        'attributes'     => array(
          'placeholder'  => 'team-category'
        ),
      ),
      array(
        'type'    => 'notice',
        'class'   => 'danger',
        'content' => __('<strong>Important</strong>: Please do not set team slug and page slug as same. It\'ll not work.', 'arkio')
      ),
      // Team Start
      array(
        'type'    => 'notice',
        'class'   => 'info cs-arkio-heading',
        'content' => esc_html__('Team Single', 'arkio')
      ),
      array(
          'id'             => 'team_sidebar_position',
          'type'           => 'select',
          'title'          => esc_html__('Sidebar Position', 'arkio'),
          'options'        => array(
            'sidebar-right' => esc_html__('Right', 'arkio'),
            'sidebar-left' => esc_html__('Left', 'arkio'),
            'sidebar-hide' => esc_html__('Hide', 'arkio'),
          ),
          'default_option' => 'Select sidebar position',
          'info'          => esc_html__('Default option : Right', 'arkio'),
        ),
        array(
          'id'             => 'single_team_widget',
          'type'           => 'select',
          'title'          => esc_html__('Sidebar Widget', 'arkio'),
          'options'        => arkio_registered_sidebars(),
          'default_option' => esc_html__('Select Widget', 'arkio'),
          'dependency'     => array('team_sidebar_position', '!=', 'sidebar-hide'),
          'info'          => esc_html__('Default option : Main Widget Area', 'arkio'),
        ),
        array(
          'id'    => 'team_comment_form',
          'type'  => 'switcher',
          'title' => esc_html__('Comment Area/Form', 'arkio'),
          'info' => esc_html__('If need to hide comment area and that form on single blog page, please turn this OFF.', 'arkio'),
          'default' => true,
        ),
    ),
  );


  // ------------------------------
  // Service Section
  // ------------------------------
  $options[]   = array(
    'name'     => 'service_section',
    'title'    => esc_html__('Service Settings', 'arkio'),
    'icon'     => 'fa fa-newspaper-o',
    'fields' => array(

      // service name change
      array(
        'type'    => 'notice',
        'class'   => 'info cs-tmx-heading',
        'content' => esc_html__('Name Change', 'arkio')
      ),
      array(
        'id'      => 'theme_service_name',
        'type'    => 'text',
        'title'   => esc_html__('Service Name', 'arkio'),
        'attributes'     => array(
          'placeholder'  => 'Service'
        ),
      ),
      array(
        'id'      => 'theme_service_slug',
        'type'    => 'text',
        'title'   => esc_html__('Service Slug', 'arkio'),
        'attributes'     => array(
          'placeholder'  => 'service-item'
        ),
      ),
      array(
        'id'      => 'theme_service_cat_slug',
        'type'    => 'text',
        'title'   => esc_html__('Service Category Slug', 'arkio'),
        'attributes'     => array(
          'placeholder'  => 'service-category'
        ),
      ),
      array(
        'type'    => 'notice',
        'class'   => 'danger',
        'content' => __('<strong>Important</strong>: Please do not set service slug and page slug as same. It\'ll not work.', 'arkio')
      ),
      // Service Start
      array(
        'type'    => 'notice',
        'class'   => 'info cs-arkio-heading',
        'content' => esc_html__('Service Single', 'arkio')
      ),
      array(
          'id'             => 'service_sidebar_position',
          'type'           => 'select',
          'title'          => esc_html__('Sidebar Position', 'arkio'),
          'options'        => array(
            'sidebar-right' => esc_html__('Right', 'arkio'),
            'sidebar-left' => esc_html__('Left', 'arkio'),
            'sidebar-hide' => esc_html__('Hide', 'arkio'),
          ),
          'default_option' => 'Select sidebar position',
          'info'          => esc_html__('Default option : Right', 'arkio'),
        ),
        array(
          'id'             => 'single_service_widget',
          'type'           => 'select',
          'title'          => esc_html__('Sidebar Widget', 'arkio'),
          'options'        => arkio_registered_sidebars(),
          'default_option' => esc_html__('Select Widget', 'arkio'),
          'dependency'     => array('service_sidebar_position', '!=', 'sidebar-hide'),
          'info'          => esc_html__('Default option : Main Widget Area', 'arkio'),
        ),
        array(
          'id'    => 'service_comment_form',
          'type'  => 'switcher',
          'title' => esc_html__('Comment Area/Form', 'arkio'),
          'info' => esc_html__('If need to hide comment area and that form on single blog page, please turn this OFF.', 'arkio'),
          'default' => true,
        ),
    ),
  );

  
  // ------------------------------
  // Project Section
  // ------------------------------
  $options[]   = array(
    'name'     => 'project_section',
    'title'    => esc_html__('Project Settings', 'arkio'),
    'icon'     => 'fa fa-medkit',
    'fields' => array(

      // project name change
      array(
        'type'    => 'notice',
        'class'   => 'info cs-tmx-heading',
        'content' => esc_html__('Name Change', 'arkio')
      ),
      array(
        'id'      => 'theme_project_name',
        'type'    => 'text',
        'title'   => esc_html__('Project Name', 'arkio'),
        'attributes'     => array(
          'placeholder'  => 'Project'
        ),
      ),
      array(
        'id'      => 'theme_project_slug',
        'type'    => 'text',
        'title'   => esc_html__('Project Slug', 'arkio'),
        'attributes'     => array(
          'placeholder'  => 'project-item'
        ),
      ),
      array(
        'id'      => 'theme_project_cat_slug',
        'type'    => 'text',
        'title'   => esc_html__('Project Category Slug', 'arkio'),
        'attributes'     => array(
          'placeholder'  => 'project-category'
        ),
      ),
      array(
        'type'    => 'notice',
        'class'   => 'danger',
        'content' => __('<strong>Important</strong>: Please do not set project slug and page slug as same. It\'ll not work.', 'arkio')
      ),

      // Project Start
      array(
        'type'    => 'notice',
        'class'   => 'info cs-arkio-heading',
        'content' => esc_html__('Project Single', 'arkio')
      ),
      array(
          'id'             => 'project_sidebar_position',
          'type'           => 'select',
          'title'          => esc_html__('Sidebar Position', 'arkio'),
          'options'        => array(
            'sidebar-right' => esc_html__('Right', 'arkio'),
            'sidebar-left' => esc_html__('Left', 'arkio'),
            'sidebar-hide' => esc_html__('Hide', 'arkio'),
          ),
          'default_option' => 'Select sidebar position',
          'info'          => esc_html__('Default option : Right', 'arkio'),
        ),
        array(
          'id'             => 'single_project_widget',
          'type'           => 'select',
          'title'          => esc_html__('Sidebar Widget', 'arkio'),
          'options'        => arkio_registered_sidebars(),
          'default_option' => esc_html__('Select Widget', 'arkio'),
          'dependency'     => array('project_sidebar_position', '!=', 'sidebar-hide'),
          'info'          => esc_html__('Default option : Main Widget Area', 'arkio'),
        ),
        array(
          'id'    => 'project_comment_form',
          'type'  => 'switcher',
          'title' => esc_html__('Comment Area/Form', 'arkio'),
          'info' => esc_html__('If need to hide comment area and that form on single blog page, please turn this OFF.', 'arkio'),
          'default' => true,
        ),
    ),
  );

  // ------------------------------
  // Blog Section
  // ------------------------------
  $options[]   = array(
    'name'     => 'blog_section',
    'title'    => esc_html__('Blog Settings', 'arkio'),
    'icon'     => 'fa fa-edit',
    'sections' => array(

      // blog general section
      array(
        'name'     => 'blog_general_tab',
        'title'    => esc_html__('General', 'arkio'),
        'icon'     => 'fa fa-cog',
        'fields'   => array(

          // Layout
          array(
            'type'    => 'notice',
            'class'   => 'info cs-arkio-heading',
            'content' => esc_html__('Layout', 'arkio')
          ),
          array(
            'id'             => 'blog_sidebar_position',
            'type'           => 'select',
            'title'          => esc_html__('Sidebar Position', 'arkio'),
            'options'        => array(
              'sidebar-right' => esc_html__('Right', 'arkio'),
              'sidebar-left' => esc_html__('Left', 'arkio'),
              'sidebar-hide' => esc_html__('Hide', 'arkio'),
            ),
            'default_option' => 'Select sidebar position',
            'help'          => esc_html__('This style will apply, default blog pages - Like : Archive, Category, Tags, Search & Author.', 'arkio'),
            'info'          => esc_html__('Default option : Right', 'arkio'),
          ),
          array(
            'id'             => 'blog_widget',
            'type'           => 'select',
            'title'          => esc_html__('Sidebar Widget', 'arkio'),
            'options'        => arkio_registered_sidebars(),
            'default_option' => esc_html__('Select Widget', 'arkio'),
            'dependency'     => array('blog_sidebar_position', '!=', 'sidebar-hide'),
            'info'          => esc_html__('Default option : Main Widget Area', 'arkio'),
          ),
          // Layout
          // Global Options
          array(
            'type'    => 'notice',
            'class'   => 'info cs-arkio-heading',
            'content' => esc_html__('Global Options', 'arkio')
          ),
          array(
            'id'         => 'theme_exclude_categories',
            'type'       => 'checkbox',
            'title'      => esc_html__('Exclude Categories', 'arkio'),
            'info'      => esc_html__('Select categories you want to exclude from blog page.', 'arkio'),
            'options'    => 'categories',
          ),
          array(
            'id'      => 'theme_blog_excerpt',
            'type'    => 'text',
            'title'   => esc_html__('Excerpt Length', 'arkio'),
            'info'   => esc_html__('Blog short content length, in blog listing pages.', 'arkio'),
            'default' => '55',
          ),
          array(
            'id'      => 'theme_metas_hide',
            'type'    => 'checkbox',
            'title'   => esc_html__('Meta\'s to hide', 'arkio'),
            'info'    => esc_html__('Check items you want to hide from blog/post meta field.', 'arkio'),
            'class'      => 'horizontal',
            'options'    => array(
              'category'   => esc_html__('Category', 'arkio'),
              'date'    => esc_html__('Date', 'arkio'),
              'author'     => esc_html__('Author', 'arkio'),
              'comments'      => esc_html__('Comments', 'arkio'),
              'Tag'      => esc_html__('Tag', 'arkio'),
            ),
            // 'default' => '30',
          ),
          // End fields

        )
      ),

      // blog single section
      array(
        'name'     => 'blog_single_tab',
        'title'    => esc_html__('Single', 'arkio'),
        'icon'     => 'fa fa-sticky-note',
        'fields'   => array(

          // Start fields
          array(
            'type'    => 'notice',
            'class'   => 'info cs-arkio-heading',
            'content' => esc_html__('Enable / Disable', 'arkio')
          ),
          array(
            'id'    => 'single_featured_image',
            'type'  => 'switcher',
            'title' => esc_html__('Featured Image', 'arkio'),
            'info' => esc_html__('If need to hide featured image from single blog post page, please turn this OFF.', 'arkio'),
            'default' => true,
          ),
           array(
            'id'    => 'single_author_info',
            'type'  => 'switcher',
            'title' => esc_html__('Author Info', 'arkio'),
            'info' => esc_html__('If need to hide author info on single blog page, please turn this On.', 'arkio'),
            'default' => false,
          ),
          array(
            'id'    => 'single_share_option',
            'type'  => 'switcher',
            'title' => esc_html__('Share Option', 'arkio'),
            'info' => esc_html__('If need to hide share option on single blog page, please turn this OFF.', 'arkio'),
            'default' => true,
          ),
          array(
            'id'    => 'single_comment_form',
            'type'  => 'switcher',
            'title' => esc_html__('Comment Area/Form ?', 'arkio'),
            'info' => esc_html__('If need to hide comment area and that form on single blog page, please turn this On.', 'arkio'),
            'default' => false,
          ),
          array(
            'type'    => 'notice',
            'class'   => 'info cs-arkio-heading',
            'content' => esc_html__('Sidebar', 'arkio')
          ),
          array(
            'id'             => 'single_sidebar_position',
            'type'           => 'select',
            'title'          => esc_html__('Sidebar Position', 'arkio'),
            'options'        => array(
              'sidebar-right' => esc_html__('Right', 'arkio'),
              'sidebar-left' => esc_html__('Left', 'arkio'),
              'sidebar-hide' => esc_html__('Hide', 'arkio'),
            ),
            'default_option' => 'Select sidebar position',
            'info'          => esc_html__('Default option : Right', 'arkio'),
          ),
          array(
            'id'             => 'single_blog_widget',
            'type'           => 'select',
            'title'          => esc_html__('Sidebar Widget', 'arkio'),
            'options'        => arkio_registered_sidebars(),
            'default_option' => esc_html__('Select Widget', 'arkio'),
            'dependency'     => array('single_sidebar_position', '!=', 'sidebar-hide'),
            'info'          => esc_html__('Default option : Main Widget Area', 'arkio'),
          ),
          // End fields

        )
      ),

    ),
  );

if (class_exists( 'WooCommerce' )){
  // ------------------------------
  // WooCommerce Section
  // ------------------------------
  $options[]   = array(
    'name'     => 'woocommerce_section',
    'title'    => esc_html__('WooCommerce', 'arkio'),
    'icon'     => 'fa fa-shopping-basket',
    'fields' => array(

      // Start fields
      array(
        'type'    => 'notice',
        'class'   => 'info cs-arkio-heading',
        'content' => esc_html__('Layout', 'arkio')
      ),
     array(
        'id'             => 'woo_product_columns',
        'type'           => 'select',
        'title'          => esc_html__('Product Column', 'arkio'),
        'options'        => array(
          2 => esc_html__('Two Column', 'arkio'),
          3 => esc_html__('Three Column', 'arkio'),
          4 => esc_html__('Four Column', 'arkio'),
        ),
        'default_option' => esc_html__('Select Product Columns', 'arkio'),
        'help'          => esc_html__('This style will apply, default woocommerce shop and archive pages.', 'arkio'),
      ),
      array(
        'id'             => 'woo_sidebar_position',
        'type'           => 'select',
        'title'          => esc_html__('Sidebar Position', 'arkio'),
        'options'        => array(
          'right-sidebar' => esc_html__('Right', 'arkio'),
          'left-sidebar' => esc_html__('Left', 'arkio'),
          'sidebar-hide' => esc_html__('Hide', 'arkio'),
        ),
        'default_option' => esc_html__('Select sidebar position', 'arkio'),
        'info'          => esc_html__('Default option : Right', 'arkio'),
      ),
      array(
        'id'             => 'woo_widget',
        'type'           => 'select',
        'title'          => esc_html__('Sidebar Widget', 'arkio'),
        'options'        => arkio_registered_sidebars(),
        'default_option' => esc_html__('Select Widget', 'arkio'),
        'dependency'     => array('woo_sidebar_position', '!=', 'sidebar-hide'),
        'info'          => esc_html__('Default option : Shop Page', 'arkio'),
      ),

      array(
        'type'    => 'notice',
        'class'   => 'info cs-arkio-heading',
        'content' => esc_html__('Listing', 'arkio')
      ),
      array(
        'id'      => 'theme_woo_limit',
        'type'    => 'text',
        'title'   => esc_html__('Product Limit', 'arkio'),
        'info'   => esc_html__('Enter the number value for per page products limit.', 'arkio'),
      ),
      // End fields

      // Start fields
      array(
        'type'    => 'notice',
        'class'   => 'info cs-arkio-heading',
        'content' => esc_html__('Single Product', 'arkio')
      ),
      array(
        'id'             => 'woo_related_limit',
        'type'           => 'text',
        'title'          => esc_html__('Related Products Limit', 'arkio'),
      ),
      array(
        'id'    => 'woo_single_upsell',
        'type'  => 'switcher',
        'title' => esc_html__('You May Also Like', 'arkio'),
        'info' => esc_html__('If you don\'t want \'You May Also Like\' products in single product page, please turn this ON.', 'arkio'),
        'default' => false,
      ),
      array(
        'id'    => 'woo_single_related',
        'type'  => 'switcher',
        'title' => esc_html__('Related Products', 'arkio'),
        'info' => esc_html__('If you don\'t want \'Related Products\' in single product page, please turn this ON.', 'arkio'),
        'default' => false,
      ),
      // End fields

    ),
  );
}

  // ------------------------------
  // Extra Pages
  // ------------------------------
  $options[]   = array(
    'name'     => 'theme_extra_pages',
    'title'    => esc_html__('404 & Maintenance', 'arkio'),
    'icon'     => 'fa fa-cogs',
    'sections' => array(

      // error 404 page
      array(
        'name'     => 'error_page_section',
        'title'    => esc_html__('404 Page', 'arkio'),
        'icon'     => 'fa fa-exclamation-triangle',
        'fields'   => array(

          // Start 404 Page
          array(
            'id'    => 'error_heading',
            'type'  => 'text',
            'title' => esc_html__('404 Page Heading', 'arkio'),
            'info'  => esc_html__('Enter 404 page heading.', 'arkio'),
          ),
          array(
            'id'    => 'error_subheading',
            'type'  => 'textarea',
            'title' => esc_html__('404 Page Sub Heading', 'arkio'),
            'info'  => esc_html__('Enter 404 page Sub heading.', 'arkio'),
          ),
          array(
            'id'    => 'error_page_content',
            'type'  => 'textarea',
            'title' => esc_html__('404 Page Content', 'arkio'),
            'info'  => esc_html__('Enter 404 page content.', 'arkio'),
            'shortcode' => true,
          ),
          array(
            'id'    => 'error_btn_text',
            'type'  => 'text',
            'title' => esc_html__('Button Text', 'arkio'),
            'info'  => esc_html__('Enter BACK TO HOME button text. If you want to change it.', 'arkio'),
          ),
          // End 404 Page

        ) // end: fields
      ), // end: fields section

      // maintenance mode page
      array(
        'name'     => 'maintenance_mode_section',
        'title'    => esc_html__('Maintenance Mode', 'arkio'),
        'icon'     => 'fa fa-hourglass-half',
        'fields'   => array(

          // Start Maintenance Mode
          array(
            'type'    => 'notice',
            'class'   => 'info cs-arkio-heading',
            'content' => esc_html__('If you turn this ON : Only Logged in users will see your pages. All other visiters will see, selected page of : <strong>Maintenance Mode Page</strong>', 'arkio')
          ),
          array(
            'id'             => 'enable_maintenance_mode',
            'type'           => 'switcher',
            'title'          => esc_html__('Maintenance Mode', 'arkio'),
            'default'        => false,
          ),
          array(
            'id'             => 'maintenance_mode_page',
            'type'           => 'select',
            'title'          => esc_html__('Maintenance Mode Page', 'arkio'),
            'options'        => 'pages',
            'default_option' => esc_html__('Select a page', 'arkio'),
            'dependency'   => array( 'enable_maintenance_mode', '==', 'true' ),
          ),
          array(
            'id'             => 'maintenance_mode_title',
            'type'           => 'text',
            'title'          => esc_html__('Maintenance Mode Text', 'arkio'),
            'dependency'   => array( 'enable_maintenance_mode', '==', 'true' ),
          ),
          array(
            'id'             => 'maintenance_mode_text',
            'type'           => 'textarea',
            'title'          => esc_html__('Maintenance Mode Text', 'arkio'),
            'dependency'   => array( 'enable_maintenance_mode', '==', 'true' ),
          ),
          array(
            'id'             => 'maintenance_mode_bg',
            'type'           => 'background',
            'title'          => esc_html__('Page Background', 'arkio'),
            'dependency'   => array( 'enable_maintenance_mode', '==', 'true' ),
          ),
          // End Maintenance Mode

        ) // end: fields
      ), // end: fields section

    )
  );

  // ------------------------------
  // Advanced
  // ------------------------------
  $options[] = array(
    'name'   => 'theme_advanced',
    'title'  => esc_html__('Advanced', 'arkio'),
    'icon'   => 'fa fa-cog'
  );

  // ------------------------------
  // Misc Section
  // ------------------------------
  $options[]   = array(
    'name'     => 'misc_section',
    'title'    => esc_html__('Advanced Settings', 'arkio'),
    'icon'     => 'fa fa-sliders',
    'sections' => array(

      // custom sidebar section
      array(
        'name'     => 'custom_sidebar_section',
        'title'    => esc_html__('Custom Sidebar', 'arkio'),
        'icon'     => 'fa fa-reorder',
        'fields'   => array(

          // start fields
          array(
            'id'              => 'custom_sidebar',
            'title'           => esc_html__('Sidebars', 'arkio'),
            'desc'            => esc_html__('Go to Appearance -> Widgets after create sidebars', 'arkio'),
            'type'            => 'group',
            'fields'          => array(
              array(
                'id'          => 'sidebar_name',
                'type'        => 'text',
                'title'       => esc_html__('Sidebar Name', 'arkio'),
              ),
              array(
                'id'          => 'sidebar_desc',
                'type'        => 'text',
                'title'       => esc_html__('Custom Description', 'arkio'),
              )
            ),
            'accordion'       => true,
            'button_title'    => esc_html__('Add New Sidebar', 'arkio'),
            'accordion_title' => esc_html__('New Sidebar', 'arkio'),
          ),
          // end fields

        )
      ),
      // custom sidebar section

      // Custom CSS/JS
      array(
        'name'        => 'custom_css_js_section',
        'title'       => esc_html__('Custom Codes', 'arkio'),
        'icon'        => 'fa fa-code',

        // begin: fields
        'fields'      => array(
          // Start Custom CSS/JS
          array(
            'type'    => 'notice',
            'class'   => 'info cs-arkio-heading',
            'content' => esc_html__('Custom JS', 'arkio')
          ),
          array(
            'id'             => 'theme_custom_js',
            'type'           => 'textarea',
            'attributes' => array(
              'rows'     => 10,
              'placeholder'     => esc_html__('Enter your JS code here...', 'arkio'),
            ),
          ),
          // End Custom CSS/JS

        ) // end: fields
      ),

      // Translation
      array(
        'name'        => 'theme_translation_section',
        'title'       => esc_html__('Translation', 'arkio'),
        'icon'        => 'fa fa-language',

        // begin: fields
        'fields'      => array(

          // Start Translation
          array(
            'type'    => 'notice',
            'class'   => 'info cs-arkio-heading',
            'content' => esc_html__('Common Texts', 'arkio')
          ),
          array(
            'id'          => 'read_more_text',
            'type'        => 'text',
            'title'       => esc_html__('Read More Text', 'arkio'),
          ),
          array(
            'id'          => 'view_more_text',
            'type'        => 'text',
            'title'       => esc_html__('View More Text', 'arkio'),
          ),
          array(
            'id'          => 'share_text',
            'type'        => 'text',
            'title'       => esc_html__('Share Text', 'arkio'),
          ),
          array(
            'id'          => 'share_on_text',
            'type'        => 'text',
            'title'       => esc_html__('Share On Tooltip Text', 'arkio'),
          ),
          array(
            'id'          => 'author_text',
            'type'        => 'text',
            'title'       => esc_html__('Author Text', 'arkio'),
          ),
          array(
            'id'          => 'post_comment_text',
            'type'        => 'text',
            'title'       => esc_html__('Post Comment Text [Submit Button]', 'arkio'),
          ),
          array(
            'type'    => 'notice',
            'class'   => 'info cs-arkio-heading',
            'content' => esc_html__('WooCommerce', 'arkio')
          ),
          array(
            'id'          => 'add_to_cart_text',
            'type'        => 'text',
            'title'       => esc_html__('Add to Cart Text', 'arkio'),
          ),
          array(
            'id'          => 'details_text',
            'type'        => 'text',
            'title'       => esc_html__('Details Text', 'arkio'),
          ),

          array(
            'type'    => 'notice',
            'class'   => 'info cs-arkio-heading',
            'content' => esc_html__('Pagination', 'arkio')
          ),
          array(
            'id'          => 'older_post',
            'type'        => 'text',
            'title'       => esc_html__('Older Posts Text', 'arkio'),
          ),
          array(
            'id'          => 'newer_post',
            'type'        => 'text',
            'title'       => esc_html__('Newer Posts Text', 'arkio'),
          ),

          array(
            'type'    => 'notice',
            'class'   => 'info cs-arkio-heading',
            'content' => esc_html__('Single Portfolio Pagination', 'arkio')
          ),
          array(
            'id'          => 'prev_port',
            'type'        => 'text',
            'title'       => esc_html__('Prev Case Text', 'arkio'),
          ),
          array(
            'id'          => 'next_port',
            'type'        => 'text',
            'title'       => esc_html__('Next Case Text', 'arkio'),
          ),
          // End Translation

        ) // end: fields
      ),

    ),
  );

  
  // ------------------------------
  // backup                       -
  // ------------------------------
  $options[]   = array(
    'name'     => 'backup_section',
    'title'    => 'Backup',
    'icon'     => 'fa fa-shield',
    'fields'   => array(

      array(
        'type'    => 'notice',
        'class'   => 'warning',
        'content' => esc_html__('You can save your current options. Download a Backup and Import.', 'arkio'),
      ),

      array(
        'type'    => 'backup',
      ),

    )
  );

  return $options;

}
add_filter( 'cs_framework_options', 'arkio_options' );