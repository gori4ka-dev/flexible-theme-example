<?php

namespace MIA\Theme;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Scripts extends Enqueue_Scripts {
	function __construct() {
		parent::__construct();
		global $mia_stylesheet_directory_uri;
		$this->setPathCss( $mia_stylesheet_directory_uri . '/static/css/' );
		$this->setPathJs( $mia_stylesheet_directory_uri . '/static/js/' );
		$this->setAdminScripts( [
			[ 'wp-util' ],
			[ 'wp-admin.js' ],
		] );
		$this->setAdminStyles( [
//				[ 'jquery-ui', '//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css' ],
			[ 'wp-admin.css' ],
		] );
		$this->setStyles( [
			[ 'libs.min.css' ],
			[ 'main.css' ],
			[ 'wp-fix.css' ]
		] );
		$this->setScripts( [
			'jquery',
			[ 'wp-util' ],
			[ 'libs.min.js' ],
			[ 'main.js' ],
			[ 'acf-sections.js', $mia_stylesheet_directory_uri . '/acf-sections/acf-sections.js' ],
			[ 'wp-fix.js' ]
		] );
	}
}
