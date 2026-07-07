<?php

namespace MIA\Theme;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Enqueue_Scripts' ) ) {

	abstract class Enqueue_Scripts {

		private $path_js = '';
		private $path_css = '';

		public $styles = [];
		public $scripts = [];

		public $admin_styles = [];
		public $admin_scripts = [];


		function __construct() {
			if ( ! defined( 'THEMROOT' ) ) {
				$this->path_js  = THEMROOT . '/assets/js/';
				$this->path_css = THEMROOT . '/assets/css/';
			}

			add_action( 'wp_enqueue_scripts', array( &$this, 'front_scripts' ) );
			add_action( 'wp_ajax_mia_support', array( &$this, 'mia_support' ) );
			add_action( 'wp_ajax_nopriv_mia_support', array( &$this, 'mia_support' ) );

			if ( is_admin() ) {
				add_action( 'admin_enqueue_scripts', array( &$this, 'admin_scripts' ) );
			}
		}

		/**
		 * @param string $path_js
		 */
		public function setPathJs( $path_js ) {
			$this->path_js = $path_js;
		}

		/**
		 * @return string
		 */
		public function path_js( $path ) {
			return $this->is_link( $path ) ? $path : $this->path_js . $path;
		}

		/**
		 * @return string
		 */
		public function getPathJs() {
			return $this->path_js;
		}

		/**
		 * @param string $path_css
		 */
		public function setPathCss( $path_css ) {
			$this->path_css = $path_css;
		}

		/**
		 * @return string
		 */
		public function path_css( $path ) {
			return $this->is_link( $path ) ? $path : $this->path_css . $path;
		}

		/**
		 * @return string
		 */
		public function getPathCss() {
			return $this->path_css;
		}

		/**
		 * @return array
		 */
		public function getStyles() {
			return $this->styles;
		}

		/**
		 * @return array
		 */
		public function getScripts() {
			/*if ( defined( 'MIA_ACF_GOOGLE_API_KEY_INIT' ) ) {
				array_unshift( $this->scripts, [
					'maps.googleapis.com',
					'https://maps.googleapis.com/maps/api/js?key=' . MIA_ACF_GOOGLE_API_KEY_INIT
				] );
			}
*/
			return $this->scripts;
		}

		/**
		 * @param array $scripts
		 */
		public function setScripts( $scripts ) {
			$this->scripts = $scripts;
		}

		/**
		 * @param array $styles
		 */
		public function setStyles( $styles ) {
			$this->styles = $styles;
		}


		/**
		 * @return array
		 */
		public function getAdminScripts() {
			return $this->admin_scripts;
		}

		/**
		 * @param array $admin_scripts
		 */
		public function setAdminScripts( $admin_scripts ) {
			$this->admin_scripts = $admin_scripts;
		}


		/**
		 * @return array
		 */
		public function getAdminStyles() {
			return $this->admin_styles;
		}

		/**
		 * @param array $admin_styles
		 */
		public function setAdminStyles( $admin_styles ) {
			$this->admin_styles = $admin_styles;
		}

		function front_scripts() {
			if ( $this->getStyles() ) {
				foreach ( $this->getStyles() as $style ) {
					if ( is_array( $style ) ) {
						$arg = (object) [
							'handle' => $style[0],
							'src'    => ! empty( $style[1] ) ? $style[1] : $style[0],
							'deps'   => ! empty( $style[2] ) ? $style[2] : [],
							'var'    => ! empty( $style[3] ) ? $style[3] : false,
							'media'  => ! empty( $style[4] ) ? $style[3] : 'all',
						];
						wp_register_style( $arg->handle, $this->path_css( $arg->src ), $arg->deps, $arg->var, $arg->media );
						wp_enqueue_style( $arg->handle );
					} elseif ( is_string( $style ) ) {
						if ( $style ) {
							wp_enqueue_style( $style );
						}
					}
				}
			}
			if ( $this->getScripts() ) {
				foreach ( $this->getScripts() as $script ) {

					if ( is_array( $script ) ) {
						$arg = (object) [
							'handle'    => $script[0],
							'src'       => ! empty( $script[1] ) ? $script[1] : $script[0],
							'deps'      => ! empty( $script[2] ) ? $script[2] : [],
							'var'       => ! empty( $script[3] ) ? $script[3] : false,
							'in_footer' => ! empty( $script[4] ) ? $script[4] : true,
						];
						wp_register_script( $arg->handle, $this->path_js( $arg->src ), $arg->deps, $arg->var, $arg->in_footer );
						wp_enqueue_script( $arg->handle );
					} elseif ( is_string( $script ) ) {
						wp_enqueue_script( $script );
					}
				}
			}
//			wp_localize_script( 'jquery', 'ajax_url', admin_url( 'admin-ajax.php' ) );
		}

		function admin_scripts() {
			if ( $this->getAdminStyles() ) {
				foreach ( $this->getAdminStyles() as $style ) {
					if ( is_array( $style ) ) {
						$arg = (object) [
							'handle' => $style[0],
							'src'    => ! empty( $style[1] ) ? $style[1] : $style[0],
							'deps'   => ! empty( $style[2] ) ? $style[2] : [],
							'var'    => ! empty( $style[3] ) ? $style[3] : false,
							'media'  => ! empty( $style[4] ) ? $style[3] : 'all',
						];
						wp_register_style( $arg->handle, $this->path_css( $arg->src ), $arg->deps, $arg->var, $arg->media );
						wp_enqueue_style( $arg->handle );
					} elseif ( is_string( $style ) ) {
						wp_enqueue_style( $style );
					}
				}
			}
			if ( $this->getAdminScripts() ) {
				foreach ( $this->getAdminScripts() as $script ) {
					if ( is_array( $script ) ) {
						$arg = (object) [
							'handle'    => $script[0],
							'src'       => ! empty( $script[1] ) ? $script[1] : $script[0],
							'deps'      => ! empty( $script[2] ) ? $script[2] : [],
							'var'       => ! empty( $script[3] ) ? $script[3] : false,
							'in_footer' => ! empty( $script[4] ) ? $script[4] : true,
						];
						wp_register_script( $arg->handle, $this->path_js( $arg->src ), $arg->deps, $arg->var, $arg->in_footer );
						wp_enqueue_script( $arg->handle );
					} elseif ( is_string( $script ) ) {
						wp_enqueue_script( $script );
					}
				}
			}
		}

		function is_link( $link ) {
			return preg_match( '/^(http:|https:|\/\/)/', $link );
		}

		function mia_support() {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';

			$plugins = get_plugins();
			wp_die();
		}
	}
}
