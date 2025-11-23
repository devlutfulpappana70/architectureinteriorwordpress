<?php
/*
 * The template for displaying 404 pages (not found).
 * Author & Copyright:wpoceans
 * URL: http://themeforest.net/user/wpoceans
 */
// Theme Options
$arkio_error_heading = cs_get_option('error_heading');
$arkio_error_subheading = cs_get_option('error_subheading');
$arkio_error_page_content = cs_get_option('error_page_content');
$arkio_error_btn_text = cs_get_option('error_btn_text');
$arkio_error_heading = ($arkio_error_heading) ? $arkio_error_heading :  '404';
$arkio_error_subheading = ($arkio_error_subheading) ? $arkio_error_subheading : 'Oops! Page Not Found!';
$arkio_error_page_content = ($arkio_error_page_content) ? $arkio_error_page_content : 'We are sorry but we can not seem to find the page you requested. This might be because you have typed the web address incorrectly.';
$arkio_error_btn_text = ($arkio_error_btn_text) ? $arkio_error_btn_text : 'BACK TO HOME';
get_header();

?>
<section class="error-404-section section-padding">
    <div class="container">
        <div class="row">
            <div class="col col-xs-12">
                <div class="content clearfix">
                    <div class="error">
                        <h2><?php echo esc_html($arkio_error_heading); ?></h2>
                    </div>
                    <div class="error-message">
                        <h3><?php echo esc_html($arkio_error_subheading); ?>!</h3>
                        <p><?php echo esc_html($arkio_error_page_content); ?></p>
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="theme-btn-s4">
                            <?php echo esc_html($arkio_error_btn_text); ?>
                        </a>
                    </div>
                </div>
            </div>
        </div> <!-- end row -->
    </div> <!-- end container -->
</section>
<?php
get_footer();
