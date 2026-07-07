<?php

namespace MIA\Theme;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Menu' ) ) {

	class Menu extends Nav_Menus {
		public function __construct() {
			parent::__construct();
			$this->setLocations( array(
				'header'       => __( 'Header', 'wp-1893' ),
				'header-popup' => __( 'Popup: Header', 'wp-1893' ),
//				'header-mobile-popup' => __( 'Mobile Popup: Header / Footer', 'wp-1893' ),
				'footer'       => __( 'Footer', 'wp-1893' ),
			) );
			$this->setLocationsMenuEdit( [
				'header-top'          => [
					'item_class'      => [ 'nav-top-list-sm__item' ],
					'item_title'      => '<span class="nav_text">%s</span>',
					'link_attributes' => [ 'class' => [ 'nav-top-list-sm__item-link', 'link-up' ] ],
				],
				'header-popup'        => [
					'item_class'           => [ 'nav__item' ],
					'link_attributes'      => [ 'class' => 'nav__link' ],
					'lvl1_item_class'      => [ 'dropdown__item' ],
					'lvl1_link_attributes' => [ 'class' => 'dropdown__link' ],
					'item_class_submenu'   => [ 'dropdown' ],
					'submenu_css_class'    => [ 'dropdown__list' ]
				],
				'header-mobile-popup' => [
					'item_class'           => [ 'nav__item' ],
					'link_attributes'      => [ 'class' => 'nav__link' ],
					'lvl1_item_class'      => [ 'dropdown__item' ],
					'lvl1_link_attributes' => [ 'class' => 'dropdown__link' ],
					'item_class_submenu'   => [ 'dropdown' ],
					'submenu_css_class'    => [ 'dropdown__list' ]
				],
				'header-mobile'       => [
					'item_class'                => [ 'list-nav__item' ],
					'link_attributes'           => [ 'class' => 'list-nav__item-link active' ],
					'link_attributes_has_child' => [ 'class' => 'list-nav__item-link  js__parent' ],
					'lvl1_item_class'           => [ 'list-nav__item-child-item' ],
					'lvl1_link_attributes'      => [ 'class' => 'list-nav__item-link' ],
					'item_class_submenu'        => [ 'parent' ],
					'submenu_css_class'         => [ 'list-nav__item-child' ]
				],
				'footer'              => [
					'item_class'      => [ 'bottom-links__item' ],
					'link_attributes' => [ 'class' => 'bottom-links__link' ],
				],
				'header-footer'       => [
					'item_class'      => [ 'top-links__item' ],
					'link_attributes' => [ 'class' => 'top-links__link' ],
				],
			] );
//			add_filter( 'nav_menu_item_title', array( &$this, 'menu_item_title' ), 1, 4 );
			add_filter( 'nav_menu_item_args', array( &$this, 'nav_menu_item_args' ), 1, 3 );

		}


		function nav_menu_item_args( $args, $item, $depth ) {
			if ( $args->theme_location == 'header-mobile-popup' ) {
				if ( in_array( 'menu-item-has-children', $item->classes ) ) {
					$args->after = '<i class="dropdown__icon"></i>';
				} else {
					$args->after = '';
				}
			}

			return $args;
		}

		function _menu_submenu_css_class( $classes, $args, $depth ) {
			$classes[] = 'dropdown__list';

			return $classes;
		}

		function _menu_item_title( $title, $item, $args, $depth ) {
			if ( $args->theme_location == 'header' ) {
				$title = "<span class='nav_text'>{$title}</span>";
			}

			return $title;

		}

		public function render_menu_by_location( $theme_location, $args = array(), $template ) {
			$locations = get_nav_menu_locations();
			if ( isset( $locations[ $theme_location ] ) ) {
				$menu           = get_term( $locations[ $theme_location ], 'nav_menu' );
				$nav_menu_items = wp_get_nav_menu_items( $menu->name );
				$mia_menu       = $this->nav_menu_object_tree( $nav_menu_items );
				Theme()->get_template_part( "menu/{$template}.php", [ 'mia_menu' => $mia_menu ] );
			}
		}

		public function render_menu_by_id( $menu_id, $args = array(), $template ) {
			$menu = get_term( $menu_id, 'nav_menu' );
			if ( ! empty( $menu ) ) {
				$nav_menu_items = wp_get_nav_menu_items( $menu->name );
				$mia_menu       = $this->nav_menu_object_tree( $nav_menu_items );
				Theme()->get_template_part( "menu/{$template}.php", [ 'mia_menu' => $mia_menu,'args'=>$args ] );
			}
		}

		public function footer_bottom( $theme_location, $args = array() ) {
			$locations = get_nav_menu_locations();
			if ( isset( $locations[ $theme_location ] ) ) {
				$menu           = get_term( $locations[ $theme_location ], 'nav_menu' );
				$nav_menu_items = wp_get_nav_menu_items( $menu->name );
				$menu           = $this->nav_menu_object_tree( $nav_menu_items );
				ob_start();
				echo '<div class="footer__bottom-copyright-right">';
				foreach ( $menu as $_menu ) {
					$link = $_menu->url;
					echo "<a href=\"{$link}\" class=\"link\">{$_menu->title}</a>";
				}
				echo '</div>';
				echo ob_get_clean();
			}

		}
	}
}
?>
