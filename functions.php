<?php
/*
 * Arkio Theme's Functions
 * Author & Copyright:wpoceans
 * URL: http://themeforest.net/user/wpoceans
 */

/**
 * Define - Folder Paths
 */

define('ARKIO_THEMEROOT_URI', get_template_directory_uri());
define('ARKIO_CSS', ARKIO_THEMEROOT_URI . '/assets/css');
define('ARKIO_IMAGES', ARKIO_THEMEROOT_URI . '/assets/images');
define('ARKIO_SCRIPTS', ARKIO_THEMEROOT_URI . '/assets/js');
define('ARKIO_FRAMEWORK', get_template_directory() . '/includes');
define('ARKIO_LAYOUT', get_template_directory() . '/theme-layouts');
define('ARKIO_CS_IMAGES', ARKIO_THEMEROOT_URI . '/includes/theme-options/framework-extend/images');
define('ARKIO_CS_FRAMEWORK', get_template_directory() . '/includes/theme-options/framework-extend'); // Called in Icons field *.json
define('ARKIO_ADMIN_PATH', get_template_directory() . '/includes/theme-options/cs-framework'); // Called in Icons field *.json

/**
 * Define - Global Theme Info's
 */
if (is_child_theme()) { // If Child Theme Active
	$arkio_theme_child = wp_get_theme();
	$arkio_get_parent = $arkio_theme_child->Template;
	$arkio_theme = wp_get_theme($arkio_get_parent);
} else { // Parent Theme Active
	$arkio_theme = wp_get_theme();
}
define('ARKIO_NAME', $arkio_theme->get('Name'));
define('ARKIO_VERSION', $arkio_theme->get('Version'));
define('ARKIO_BRAND_URL', $arkio_theme->get('AuthorURI'));
define('ARKIO_BRAND_NAME', $arkio_theme->get('Author'));

/**
 * All Main Files Include
 */
require_once(ARKIO_FRAMEWORK . '/init.php');
