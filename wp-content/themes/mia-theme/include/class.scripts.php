<?php

namespace MIA\Theme;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Scripts' ) ) {
	class Scripts extends Enqueue_Scripts {
		function __construct() {
			parent::__construct();

			$this->setPathCss( THEMROOT . '/static/css/' );
			$this->setPathJs( THEMROOT . '/static/js/' );
			$this->setAdminScripts( [
//				[ 'jquery-ui', 'https://code.jquery.com/ui/1.12.1/jquery-ui.js' ],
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
				[ 'acf-sections.js', THEMROOT . '/acf-sections/acf-sections.js' ],
				[ 'wp-fix.js' ]
			] );
		}
	}
}
