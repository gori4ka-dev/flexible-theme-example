<?php
global $mia_template_directory, $mia_stylesheet_directory, $mia_template_directory_uri, $mia_stylesheet_directory_uri;
$mia_template_directory       = get_template_directory();
$mia_stylesheet_directory     = get_stylesheet_directory();
$mia_template_directory_uri   = get_template_directory_uri();
$mia_stylesheet_directory_uri = get_stylesheet_directory_uri();


// Define theme constants
if ( ! defined( 'MIA_THEMENAME' ) or ! defined( 'MIA_THEMEVERSION' ) ) {
	$mia_theme = wp_get_theme();
	if ( is_child_theme() ) {
		$mia_theme = wp_get_theme( $mia_theme->get( 'Template' ) );
	}
	if ( ! defined( 'MIA_THEMENAME' ) ) {
		define( 'MIA_THEMENAME', $mia_theme->get( 'Name' ) );
	}
	if ( ! defined( 'MIA_THEMEVERSION' ) ) {
		define( 'MIA_THEMEVERSION', $mia_theme->get( 'Version' ) );
	}
	if ( ! defined( 'MIA_THEME_BETA' ) and strpos( $mia_theme->get( 'Version' ), 'beta' ) !== false ) {
		define( 'MIA_THEME_BETA', true );
	}
	unset( $mia_theme );
}
/**
 * MIA CORE CONSTANTS
 */
//AIzaSyAfbcuP82nsB-t9PQKU4VtTkaqBwOLMyYg
define( 'MIA_ACF_GOOGLE_API_KEY_INIT', 'AIzaSyB1dtPnBrzzPGI6cKl_Do0qDPZc-XDeTCM' );

/**
 * Include Core Files
 */
require_once( get_theme_file_path( 'include/core/abstract-class-theme_functions.php' ) );
require_once( get_theme_file_path( 'include/core/abstract-class-enqueue_scripts.php' ) );
require_once( get_theme_file_path( 'include/core/abstract-class-nav_menus.php' ) );
require_once( get_theme_file_path( 'include/core/acf/class-ACF_Constructor_Content.php' ) );
//require_once( get_theme_file_path( 'include/core/acf/class-ACF_Constructor_Page_Layout.php' ) );
require_once( get_theme_file_path( 'include/core/acf/extensions.php' ) );
require_once( get_theme_file_path( 'include/core/acf/options-page.php' ) );
require_once( get_theme_file_path( 'include/core/acf/functions.php' ) );
require_once( get_theme_file_path( 'include/core/class-duplicate_post_as_draft.php' ) );
require_once( get_theme_file_path( 'include/core/class-toggle_admin_bar.php' ) );

/**
 * Theme Files
 */
require_once( get_theme_file_path( 'include/class.theme.php' ) );
/**
 * @Class Scripts
 */
require_once( get_theme_file_path( 'include/class.scripts.php' ) );
require_once( get_theme_file_path( 'include/class.menu.php' ) );
require_once( get_theme_file_path( 'include/class.blog.php' ) );
require_once( get_theme_file_path( 'include/class.acf.php' ) );
require_once( get_theme_file_path( 'include/class.cf7.php' ) );
require_once( get_theme_file_path( 'include/class.pagination.php' ) );
require_once( get_theme_file_path( 'include/class.share.php' ) );
require_once( get_theme_file_path( 'include/class-breadcrumb_trail.php' ) );
require_once( get_theme_file_path( 'include/short-functions.php' ) );

require_once( get_theme_file_path( 'include/class.shortcodes.php' ) );
require_once( get_theme_file_path( 'include/class.sidebars.php' ) );
require_once( get_theme_file_path( 'include/class.wpml.php' ) );

new MIA\Theme\Shortcodes();
$scripts = new \MIA\Theme\Scripts();

$GLOBALS['MIA_Theme'] = \MIA\Theme\Theme::instance();
$GLOBALS['MIA_Theme']->setOptions( acf_get_all_options() );
if ( is_array( $GLOBALS['MIA_Theme']->getOption( 'additional_settings' ) ) ) {
	if ( in_array( 'login-page', $GLOBALS['MIA_Theme']->getOption( 'additional_settings' ) ) ) {
		require_once( get_theme_file_path( 'include/core/class-customized_login.php' ) );
	}
}

/**
 * @return \MIA\Theme\Theme
 */
function Theme() {
	return $GLOBALS['MIA_Theme'];
}


