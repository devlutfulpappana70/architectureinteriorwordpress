<?php
/**
 * Template part for displaying posts.
 */
// Metabox
$arkio_id    = ( isset( $post ) ) ? $post->ID : 0;
$arkio_id    = ( is_home() ) ? get_option( 'page_for_posts' ) : $arkio_id;
$arkio_id    = ( is_woocommerce_shop() ) ? wc_get_page_id( 'shop' ) : $arkio_id;
$arkio_meta  = get_post_meta( $arkio_id, 'page_type_metabox', true );
$arkio_large_image =  wp_get_attachment_image_src( get_post_thumbnail_id(get_the_ID()), 'fullsize', false, '' );
$arkio_alt = get_post_meta($arkio_large_image, '_wp_attachment_image_alt', true);
$arkio_read_more_text = cs_get_option('read_more_text');
$arkio_read_text = $arkio_read_more_text ? $arkio_read_more_text : esc_html__( 'Read More', 'arkio' );
$arkio_post_type = get_post_meta( get_the_ID(), 'post_type_metabox', true );
$arkio_metas_hide = (array) cs_get_option( 'theme_metas_hide' );
  // Sticky
$post_class = get_post_class();
$find_sticky = array_search( 'sticky', $post_class );

if ( 'gallery' == get_post_format() && ! empty( $arkio_post_type['gallery_post_format'] ) ) {
  $post_format_class = ' slider-post';
  $quote_output = '';
} elseif ( 'video' == get_post_format() && ! empty( $arkio_post_type['video_post_format'] ) ) {
  $post_format_class = ' video-post';
  $quote_output = '';
}  elseif ( 'quote' == get_post_format() && ! empty( $arkio_post_type['quote_post_format'] ) ) {
  $post_format_class = ' quote-post';
  $post_format_class = ' <div class="quote-icon"><i class="ti-quote-right"></i></div>';
} else {
  $post_format_class = ' ';
  $quote_output = '';
}
?>
 <div <?php post_class('post'.$post_format_class); ?>>
  <?php
    if ( $find_sticky ) {
        echo '<div class="sticky-badge"><h2>Featured</h2></div>';
    }
    if ( 'gallery' == get_post_format() && ! empty( $arkio_post_type['gallery_post_format'] ) ) { ?>
    <div class="entry-media post-slider"
        data-nav="true"
        data-autoplay="true"
        data-auto-height="true"
        data-dots="true">
    <?php
      $arkio_ids = explode( ',', $arkio_post_type['gallery_post_format'] );
      foreach ( $arkio_ids as $id ) {
        $arkio_attachment = wp_get_attachment_image_src( $id, 'full' );
        $arkio_alt = get_post_meta($id, '_wp_attachment_image_alt', true);
        echo '<img src="'. $arkio_attachment[0] .'" alt="'. esc_attr( $arkio_alt ) .'" />';
      }
    ?>
   </div>
  <?php } elseif ( 'video' == get_post_format() && ! empty( $arkio_post_type['video_post_format'] ) ) { ?>
    <div class="entry-media video-holder">
        <img src="<?php echo esc_url( $arkio_large_image[0] ); ?>" alt="<?php echo esc_attr( $arkio_alt ); ?>">
        <a href="<?php echo esc_url( $arkio_post_type['video_post_format'] ); ?>?autoplay=1" class="video-btn" data-type="iframe">
            <i class="fi ti-control-play"></i>
        </a>
    </div>
   <?php }  elseif ( 'quote' == get_post_format() ) { ?>
      <div class="quote-icon"></div>
    <?php } elseif ( $arkio_large_image ) { ?>
    <div class="entry-media">
        <img src="<?php echo esc_url( $arkio_large_image[0] ); ?>" alt="<?php echo esc_attr( $arkio_alt ); ?>">
    </div>
    <?php } ?>
    <div class="entry-meta">
      <ul>
        <li>
           <?php if ( !in_array( 'author', $arkio_metas_hide ) ) { // Author Hide
              printf(
              '<span><i class="fi flaticon-user author"></i>'.esc_html__(' By: ','arkio').'<a href="%1$s" rel="author">%2$s</a></span>',
              esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ), get_the_author()
              );
          } ?>
        </li>
        <li>
        <i class="fi flaticon-comment-white-oval-bubble"></i>
           <a class="arkio-comment" href="<?php echo esc_url( get_comments_link() ); ?>">
            <?php printf( esc_html( _nx( 'Comments (%1$s)', 'Comments (%1$s)', get_comments_number(), 'comments title', 'arkio' ) ), '<span class="comment">'.number_format_i18n( get_comments_number() ).'</span>','<span>' . get_the_title() . '</span>' ); ?>
          </a>
        </li>
        <li><i class="fi flaticon-calendar"></i>
          <a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( get_the_date() );  ?></a>
        </li>
      </ul>
    </div>
    <div class="entry-details">
      <h3><a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo get_the_title(); ?></a></h3>
       <p>
        <?php
            $blog_excerpt = cs_get_option('theme_blog_excerpt');
            if ($blog_excerpt) {
              $blog_excerpt = $blog_excerpt;
            } else {
              $blog_excerpt = '23';
            }
            arkio_excerpt($blog_excerpt);
            echo arkio_wp_link_pages();
        ?>
      </p>
      <a href="<?php echo esc_url( get_permalink() ); ?>" class="read-more">
        <?php echo esc_attr($arkio_read_text); ?>
      </a>
    </div>
</div>
