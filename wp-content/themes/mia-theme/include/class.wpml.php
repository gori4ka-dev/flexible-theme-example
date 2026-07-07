<?php

namespace MIA\Theme;

if ( ! class_exists( 'WPML' ) ) {
	class WPML {

		function __construct() {
		}

		function render( $template = 'main', $icl_opt = 'skip_missing=1', $echo = 1 ) {
			$return = '';
			if ( function_exists( 'icl_get_languages' ) ) {
				$languages = icl_get_languages( $icl_opt );
				ob_start();
				Theme()->get_template_part( "wpml/{$template}.php", [ 'languages' => $languages ] );
				$return = ob_get_clean();
			}
			if ( ! $echo ) {
				return $return;
			}
			echo $return;
		}

	}
}