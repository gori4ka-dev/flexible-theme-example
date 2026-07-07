<?php

namespace MIA\Theme;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if ( ! class_exists( 'Theme' ) ) {
	class Theme extends Theme_Functions {
		private $menu;
		private $acf;
		private $blog;
		private $breadcrumb;

		/**
		 * @var Theme the single instance of the class
		 */
		private static $instance = null;

		public static function instance() {
			if ( ! isset( self::$instance ) ) {
				self::$instance = new self;
			}

			return self::$instance;
		}


		public function __construct() {
			parent::__construct();
			if ( class_exists( 'MIA\Theme\Menu' ) ) {
				$this->menu = new Menu();
			}
			if ( class_exists( 'MIA\Theme\Blog' ) ) {
				$this->blog = new Blog();
			}
			if ( class_exists( 'MIA\Theme\ACF' ) ) {
				$this->acf = new ACF();
			}

			global $pagenow;
			if ( is_admin() && $pagenow == 'edit.php' ) {
				add_filter( 'display_post_states', array( &$this, 'display_post_states' ), 10, 2 );
			}
		}

		/**
		 * @return Menu
		 */
		public function menu() {
			return $this->menu;
		}

		/**
		 * @return ACF
		 */
		public function acf() {
			return $this->acf;
		}

		/**
		 * @return Blog
		 */
		public function blog() {
			return $this->blog;
		}

		/**
		 * @return \Breadcrumb_Trail
		 */
		public function breadcrumb() {
			if ( class_exists( '\Breadcrumb_Trail' ) ) {
				$this->breadcrumb = new \Breadcrumb_Trail();
			}

			return $this->breadcrumb;
		}

		function body_class( $classes ) {
			if ( is_page() ) {
				if ( $this->is_page_template( 'page-templates/tmpl-home.php' ) ) {
					$classes[] = 'home-page';
				}
				if ( $this->is_page_template( 'page-templates/tmpl-acf-constructor-3.php' ) ) {
					$classes[] = 'form-page';
				}
				if ( $this->is_page_template( 'default' ) ) {
					$classes[] = 'text-page';
				}

			}
			if(is_front_page()){
				$classes[] = 'home-page';
			}

			return $classes;
		}


		function display_post_states( $states, $post ) {
			if ( ( 'page' == get_post_type( $post->ID ) ) ) {
				$templates = get_page_templates( null, 'page' );
				$templates = array_flip( $templates );
				$template  = get_page_template_slug( $post->ID );
				if ( ! empty( $templates[ $template ] ) ) {
					$states[] = '[ &nbsp;' . $templates[ $template ] . '&nbsp; ]';
				}

			}

			return $states;
		}

	}
}

