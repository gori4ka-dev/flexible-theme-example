<?php

namespace MIA\Theme;
// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Shortcodes' ) ) {

	class Shortcodes {
		function __construct() {
			add_shortcode( 'linguamon_form', [ &$this, 'linguamon_form' ] );
		}

		function linguamon_form( $atts ) {
			$html = '';
			ob_start();
			get_template_part( 'acf-sections/forms/form' );
			$html = ob_get_clean();

			return $html;
		}
	}
}