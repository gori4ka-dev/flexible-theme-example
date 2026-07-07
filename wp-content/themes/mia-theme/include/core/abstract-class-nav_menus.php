<?php

namespace MIA\Theme;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Nav_Menus' ) ) {

	abstract class Nav_Menus {
		var $locations;
		var $locationsMenuEdit;

		function __construct() {
			add_action( 'init', array( &$this, 'register_nav_menus' ) );
			add_filter( 'nav_menu_css_class', array( &$this, 'menu_item_class' ), 1, 4 );
			add_filter( 'nav_menu_link_attributes', array( &$this, 'menu_link_attributes' ), 1, 4 );
			add_filter( 'nav_menu_item_title', array( &$this, 'menu_item_title' ), 1, 4 );
			add_filter( 'nav_menu_submenu_css_class', array( &$this, 'menu_submenu_css_class' ), 1, 3 );
		}

		/**
		 * @param mixed $locations
		 */
		public function setLocations( $locations ) {
			$this->locations = $locations;
		}

		/**
		 * @return mixed
		 */
		public function getLocations() {
			return $this->locations;
		}


		/**
		 * @param mixed $locationsMenuEdit
		 */
		public function setLocationsMenuEdit( $locationsMenuEdit ) {
			$this->locationsMenuEdit = $locationsMenuEdit;
		}

		/**
		 * @return array
		 */
		public function getLocationsMenuEdit() {
			return ! empty( $this->locationsMenuEdit ) ? $this->locationsMenuEdit : array();
		}

		function register_nav_menus() {
			register_nav_menus( $this->getLocations() );
		}

		function menu_item_class( $classes, $item, $args, $depth ) {
			$menu_items = $this->getLocationsMenuEdit();
			if ( ! empty( $menu_items[ $args->theme_location ] ) ) {
				$menu_item = $menu_items[ $args->theme_location ];
				if ( ! empty( $menu_item['item_class'] ) && $depth == 0 ) {
					$classes = array_merge( $classes, $menu_item['item_class'] );
				}
				if ( in_array( 'menu-item-has-children', $classes ) && ! empty( $menu_item['item_class_submenu'] ) ) {
					$classes = array_merge( $classes, $menu_item['item_class_submenu'] );
				}
				if ( ! empty( $menu_item['lvl1_item_class'] ) && $depth == 1 ) {
					$classes = array_merge( $classes, $menu_item['lvl1_item_class'] );
				}

			}

			return $classes;
		}

		function menu_item_title( $title, $item, $args, $depth ) {

			$menu_items = $this->getLocationsMenuEdit();
			if ( ! empty( $menu_items[ $args->theme_location ] ) ) {
				$menu_item = $menu_items[ $args->theme_location ];
				if ( ! empty( $menu_item['item_title'] ) ) {
					$title = sprintf( $menu_item['item_title'], $title );
				}
			}

			return $title;
		}

		function menu_link_attributes( $atts, $item, $args, $depth ) {
			$menu_items = $this->getLocationsMenuEdit();
			if ( ! empty( $menu_items[ $args->theme_location ] ) ) {
				$menu_item = $menu_items[ $args->theme_location ];
				if ( ! empty( $menu_item['link_attributes'] ) && $depth == 0 ) {
					if ( is_array( $menu_item['link_attributes'] ) ) {
						foreach ( $menu_item['link_attributes'] as $slug => $values ) {
							if ( is_array( $values ) ) {
								$atts[ $slug ] = implode( ' ', $values );
							} else {
								$atts[ $slug ] = $values;
							}
						}
					}
				}
				if ( ! empty( $menu_item['link_attributes_has_child'] ) && $depth == 0 ) {
					if ( is_array( $menu_item['link_attributes_has_child'] ) && in_array( 'menu-item-has-children', $item->classes ) ) {
						foreach ( $menu_item['link_attributes_has_child'] as $slug => $values ) {
							if ( is_array( $values ) ) {
								$atts[ $slug ] = implode( ' ', $values );
							} else {
								$atts[ $slug ] = $values;
							}
						}
					}
				}
				if ( ! empty( $menu_item['lvl1_link_attributes'] ) && $depth == 1 ) {
					if ( is_array( $menu_item['lvl1_link_attributes'] ) ) {
						foreach ( $menu_item['lvl1_link_attributes'] as $slug => $values ) {
							if ( is_array( $values ) ) {
								$atts[ $slug ] = implode( ' ', $values );
							} else {
								$atts[ $slug ] = $values;
							}
						}
					}
				}
			}

			return $atts;
		}

		function menu_submenu_css_class( $classes, $args, $depth ) {
			$menu_items = $this->getLocationsMenuEdit();
			if ( ! empty( $menu_items[ $args->theme_location ] ) ) {
				$menu_item = $menu_items[ $args->theme_location ];
				if ( ! empty( $menu_item['submenu_css_class'] ) ) {
					$classes = array_merge( $classes, $menu_item['submenu_css_class'] );
				}
			}

			return $classes;
		}

		/**
		 *
		 * @param $theme_location
		 * @param array $args
		 *
		 */
		function render( $theme_location, $args = array() ) {
			$defaults = array( 'theme_location' => $theme_location, 'container' => false );
			$args     = wp_parse_args( $args, $defaults );
			wp_nav_menu( $args );
		}

		function nav_menu_object_tree( $nav_menu_items_array ) {
			foreach ( $nav_menu_items_array as $key => $value ) {
				$value->children              = array();
				$nav_menu_items_array[ $key ] = $value;
			}

			$nav_menu_levels = array();
			$index           = 0;
			if ( ! empty( $nav_menu_items_array ) ) {
				do {
					if ( $index == 0 ) {
						foreach ( $nav_menu_items_array as $key => $obj ) {
							if ( $obj->menu_item_parent == 0 ) {
								$nav_menu_levels[ $index ][] = $obj;
								unset( $nav_menu_items_array[ $key ] );
							}
						}
					} else {
						foreach ( $nav_menu_items_array as $key => $obj ) {
							if ( in_array( $obj->menu_item_parent, $last_level_ids ) ) {
								$nav_menu_levels[ $index ][] = $obj;
								unset( $nav_menu_items_array[ $key ] );
							}
						}
					}
					$last_level_ids = wp_list_pluck( $nav_menu_levels[ $index ], 'db_id' );
					$index ++;
				} while ( ! empty( $nav_menu_items_array ) );
			}

			$nav_menu_levels_reverse = array_reverse( $nav_menu_levels );

			$nav_menu_tree_build = array();
			$index               = 0;
			if ( ! empty( $nav_menu_levels_reverse ) ) {
				do {
					if ( count( $nav_menu_levels_reverse ) == 1 ) {
						$nav_menu_tree_build = $nav_menu_levels_reverse;
					}
					$current_level = array_shift( $nav_menu_levels_reverse );
					if ( isset( $nav_menu_levels_reverse[ $index ] ) ) {
						$next_level = $nav_menu_levels_reverse[ $index ];
						foreach ( $next_level as $nkey => $nval ) {
							foreach ( $current_level as $ckey => $cval ) {
								if ( $nval->db_id == $cval->menu_item_parent ) {
									$nval->children[] = $cval;
								}
							}
						}
					}
				} while ( ! empty( $nav_menu_levels_reverse ) );
			}

			$nav_menu_object_tree = $nav_menu_tree_build[0];

			return $nav_menu_object_tree;
		}
	}

}