<?php

/**
 * Core class used to implement the Navigation Menu widget.
 *
 * @since 3.0.0
 *
 * @see WP_Widget
 */
class WP_Footer_Nav_Menu_Widget extends WP_Widget {
	var $locationsMenuEdit;
	var $location;

	/**
	 * Sets up a new Navigation Menu widget instance.
	 *
	 * @since 3.0.0
	 */
	public function __construct() {
		$widget_ops = array(
			'description'                 => __( 'Add a navigation menu to your sidebar.' ),
			'classname'                   => 'site-footer__footer-nav footer-footer-nav',
			'customize_selective_refresh' => true,
		);
		parent::__construct( 'footer_nav_menu', __( 'wp-1893: Navigation Menu' ), $widget_ops );

		$this->setLocationsMenuEdit( [
			'widget' => [
				'item_class'      => [ 'footer-nav__item' ],
				'link_attributes' => [ 'class' => 'footer-nav__link' ],
			],
		] );
		$this->location = 'widget';
	}

	function add_menu_edit() {
		add_filter( 'nav_menu_css_class', array( &$this, 'menu_item_class' ), 1, 4 );
		add_filter( 'nav_menu_link_attributes', array( &$this, 'menu_link_attributes' ), 1, 4 );
		add_filter( 'nav_menu_item_title', array( &$this, 'menu_item_title' ), 1, 4 );
		add_filter( 'nav_menu_submenu_css_class', array( &$this, 'menu_submenu_css_class' ), 1, 3 );
	}

	function remove_menu_edit() {
		remove_filter( 'nav_menu_css_class', array( &$this, 'menu_item_class' ), 1 );
		remove_filter( 'nav_menu_link_attributes', array( &$this, 'menu_link_attributes' ), 1 );
		remove_filter( 'nav_menu_item_title', array( &$this, 'menu_item_title' ), 1 );
		remove_filter( 'nav_menu_submenu_css_class', array( &$this, 'menu_submenu_css_class' ), 1 );
	}

	public function setLocationsMenuEdit( $locationsMenuEdit ) {
		$this->locationsMenuEdit = $locationsMenuEdit;
	}

	/**
	 * @return array
	 */
	public function getLocationsMenuEdit() {
		return ! empty( $this->locationsMenuEdit ) ? $this->locationsMenuEdit : array();
	}

	function menu_item_class( $classes, $item, $args, $depth ) {
		$menu_items = $this->getLocationsMenuEdit();
		if ( ! empty( $menu_items[ $this->location ] ) ) {
			$menu_item = $menu_items[ $this->location ];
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
		if ( ! empty( $menu_items[ $this->location ] ) ) {
			$menu_item = $menu_items[ $this->location ];
			if ( ! empty( $menu_item['item_title'] ) ) {
				$title = sprintf( $menu_item['item_title'], $title );
			}
		}

		return $title;
	}

	function menu_link_attributes( $atts, $item, $args, $depth ) {
		$menu_items = $this->getLocationsMenuEdit();
		if ( ! empty( $menu_items[ $this->location ] ) ) {
			$menu_item = $menu_items[ $this->location ];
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
		if ( ! empty( $menu_items[ $this->location ] ) ) {
			$menu_item = $menu_items[ $this->location ];
			if ( ! empty( $menu_item['submenu_css_class'] ) ) {
				$classes = array_merge( $classes, $menu_item['submenu_css_class'] );
			}
		}

		return $classes;
	}

	/**
	 * Outputs the content for the current Navigation Menu widget instance.
	 *
	 * @param array $args Display arguments including 'before_title', 'after_title',
	 *                        'before_widget', and 'after_widget'.
	 * @param array $instance Settings for the current Navigation Menu widget instance.
	 *
	 * @since 3.0.0
	 *
	 */
	public function widget( $args, $instance ) {
		// Get menu.
		$nav_menu = ! empty( $instance['nav_menu'] ) ? wp_get_nav_menu_object( $instance['nav_menu'] ) : false;

		if ( ! $nav_menu ) {
			return;
		}

		$default_title = __( 'Menu' );
		$title         = ! empty( $instance['title'] ) ? $instance['title'] : '';

		/** This filter is documented in wp-includes/widgets/class-wp-widget-pages.php */
		$title = apply_filters( 'widget_title', $title, $instance, $this->id_base );

		echo $args['before_widget'];

		if ( $title ) {
			echo $args['before_title'] . $title . $args['after_title'];
		}

		$format = current_theme_supports( 'html5', 'navigation-widgets' ) ? 'html5' : 'xhtml';

		/**
		 * Filters the HTML format of widgets with navigation links.
		 *
		 * @param string $format The type of markup to use in widgets with navigation links.
		 *                       Accepts 'html5', 'xhtml'.
		 *
		 * @since 5.5.0
		 *
		 */
		$format = apply_filters( 'navigation_widgets_format', $format );

		if ( 'html5' === $format ) {
			// The title may be filtered: Strip out HTML and make sure the aria-label is never empty.
			$title      = trim( strip_tags( $title ) );
			$aria_label = $title ? $title : $default_title;

			$nav_menu_args = array(
				'fallback_cb'          => '',
				'menu'                 => $nav_menu,
				'container'            => 'div',
				'container_class'      => 'footer-nav__content',
				'menu_class'           => 'footer-nav__list',
				'menu_id'              => '',
				'container_id'         => '',
				'container_aria_label' => $aria_label,
				'items_wrap'           => '<ul id="%1$s" class="%2$s">%3$s</ul>',
			);
		} else {
			$nav_menu_args = array(
				'fallback_cb'     => '',
				'menu'            => $nav_menu,
				'container'       => false,
				'container_class' => '',
				'menu_id'         => '',
				'container_id'    => '',
				'items_wrap'      => '<ul id="%1$s" class="footer-nav__list %2$s">%3$s</ul>',
			);
		}

		/**
		 * Filters the arguments for the Navigation Menu widget.
		 *
		 * @param array $nav_menu_args {
		 *     An array of arguments passed to wp_nav_menu() to retrieve a navigation menu.
		 *
		 * @type callable|bool $fallback_cb Callback to fire if the menu doesn't exist. Default empty.
		 * @type mixed $menu Menu ID, slug, or name.
		 * }
		 *
		 * @param WP_Term $nav_menu Nav menu object for the current menu.
		 * @param array $args Display arguments for the current widget.
		 * @param array $instance Array of settings for the current widget.
		 *
		 * @since 4.2.0
		 * @since 4.4.0 Added the `$instance` parameter.
		 *
		 */
		$this->add_menu_edit();
		echo "<div class='footer-nav__content'>";
		wp_nav_menu( apply_filters( 'widget_nav_menu_args', $nav_menu_args, $nav_menu, $args, $instance ) );
		echo '</div>';
		echo $args['after_widget'];
		$this->remove_menu_edit();
	}

	/**
	 * Handles updating settings for the current Navigation Menu widget instance.
	 *
	 * @param array $new_instance New settings for this instance as input by the user via
	 *                            WP_Widget::form().
	 * @param array $old_instance Old settings for this instance.
	 *
	 * @return array Updated settings to save.
	 * @since 3.0.0
	 *
	 */
	public function update( $new_instance, $old_instance ) {
		$instance = array();
		if ( ! empty( $new_instance['title'] ) ) {
			$instance['title'] = sanitize_text_field( $new_instance['title'] );
		}
		if ( ! empty( $new_instance['nav_menu'] ) ) {
			$instance['nav_menu'] = (int) $new_instance['nav_menu'];
		}

		return $instance;
	}

	/**
	 * Outputs the settings form for the Navigation Menu widget.
	 *
	 * @param array $instance Current settings.
	 *
	 * @since 3.0.0
	 *
	 * @global WP_Customize_Manager $wp_customize
	 */
	public function form( $instance ) {
		global $wp_customize;
		$title    = isset( $instance['title'] ) ? $instance['title'] : '';
		$nav_menu = isset( $instance['nav_menu'] ) ? $instance['nav_menu'] : '';

		// Get menus.
		$menus = wp_get_nav_menus();

		$empty_menus_style     = '';
		$not_empty_menus_style = '';
		if ( empty( $menus ) ) {
			$empty_menus_style = ' style="display:none" ';
		} else {
			$not_empty_menus_style = ' style="display:none" ';
		}

		$nav_menu_style = '';
		if ( ! $nav_menu ) {
			$nav_menu_style = 'display: none;';
		}

		// If no menus exists, direct the user to go and create some.
		?>
        <p class="nav-menu-widget-no-menus-message" <?php echo $not_empty_menus_style; ?>>
			<?php
			if ( $wp_customize instanceof WP_Customize_Manager ) {
				$url = 'javascript: wp.customize.panel( "nav_menus" ).focus();';
			} else {
				$url = admin_url( 'nav-menus.php' );
			}

			/* translators: %s: URL to create a new menu. */
			printf( __( 'No menus have been created yet. <a href="%s">Create some</a>.' ), esc_attr( $url ) );
			?>
        </p>
        <div class="nav-menu-widget-form-controls" <?php echo $empty_menus_style; ?>>
            <p>
                <label for="<?php echo $this->get_field_id( 'title' ); ?>"><?php _e( 'Title:' ); ?></label>
                <input type="text" class="widefat" id="<?php echo $this->get_field_id( 'title' ); ?>"
                       name="<?php echo $this->get_field_name( 'title' ); ?>"
                       value="<?php echo esc_attr( $title ); ?>"/>
            </p>
            <p>
                <label for="<?php echo $this->get_field_id( 'nav_menu' ); ?>"><?php _e( 'Select Menu:' ); ?></label>
                <select id="<?php echo $this->get_field_id( 'nav_menu' ); ?>"
                        name="<?php echo $this->get_field_name( 'nav_menu' ); ?>">
                    <option value="0"><?php _e( '&mdash; Select &mdash;' ); ?></option>
					<?php foreach ( $menus as $menu ) : ?>
                        <option value="<?php echo esc_attr( $menu->term_id ); ?>" <?php selected( $nav_menu, $menu->term_id ); ?>>
							<?php echo esc_html( $menu->name ); ?>
                        </option>
					<?php endforeach; ?>
                </select>
            </p>
			<?php if ( $wp_customize instanceof WP_Customize_Manager ) : ?>
                <p class="edit-selected-nav-menu" style="<?php echo $nav_menu_style; ?>">
                    <button type="button" class="button"><?php _e( 'Edit Menu' ); ?></button>
                </p>
			<?php endif; ?>
        </div>
		<?php
	}
}

function WP_Footer_Nav_Menu_Register_Widget() {
	register_widget( 'WP_Footer_Nav_Menu_Widget' );
}

add_action( 'widgets_init', 'WP_Footer_Nav_Menu_Register_Widget' );