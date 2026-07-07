<?php

namespace MIA\Theme;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if ( ! class_exists( 'Sidebars' ) ) {
	class Sidebars {
		public function __construct() {
			add_action( 'widgets_init', [ &$this, 'footer_widgets' ] );
		}

		function footer_widgets() {
			for ( $i = 1; $i <= 4; $i ++ ) {
				register_sidebar( array(
					'name'          => sprintf( __( 'Footer %d' ), $i ),
					'id'            => "footer-$i",
					'description'   => '',
					'class'         => '',
					'before_widget' => '<div id="%1$s" class="widget %2$s">',
					'after_widget'  => "</div>\n",
					'before_title'  => '<div class="footer-nav__title"><h5 class="title-text">',
					'after_title'   => "</h5></div>\n",
				) );
			}
		}
	}

	new Sidebars();
}