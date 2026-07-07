<?php
if ( ! class_exists( 'ACF_Default_Field_Value' ) ) {
	/**
	 * Class ACF_Default_Field_Value
	 */
	class ACF_Default_Field_Value {
		/**
		 * The single instance of the class.
		 *
		 * @since  1.0
		 * @access protected
		 */
		protected static $instance = null;

		/**
		 * A dummy magic method to prevent class from being cloned.
		 *
		 * @since  1.0
		 * @access public
		 */
		public function __clone() {
			_doing_it_wrong( __FUNCTION__, 'Cheatin&#8217; huh?', '1.0.0' );
		}

		/**
		 * A dummy magic method to prevent class from being unserialized.
		 *
		 * @since  1.0
		 * @access public
		 */
		public function __wakeup() {
			_doing_it_wrong( __FUNCTION__, 'Cheatin&#8217; huh?', '1.0.0' );
		}

		/**
		 * Main instance.
		 *
		 * Ensures only one instance is loaded or can be loaded.
		 *
		 * @return Main instance.
		 * @since  1.0
		 * @access public
		 *
		 */
		public static function instance() {
			if ( is_null( self::$instance ) ) {
				self::$instance = new self();
			}

			return self::$instance;
		}

		/**
		 * @since  1.0
		 * @access protected
		 */
		protected $fields = [];

		public function __construct() {
			$this->fields[] = 'image';
			$this->fields[] = 'link';
			$this->fields[] = 'gallery';
			$this->fields[] = 'file';

			$this->add_action();
		}

		function add_action() {
			if ( ! empty( $this->fields ) ) {
				foreach ( $this->fields as $field ) {
					add_action( 'acf/render_field_settings/type=' . $field, array(
						&$this,
						'acf_render_field_setting'
					) );
				}
			}
		}


		function acf_render_field_setting( $field ) {
			acf_render_field_setting( $field, array(
				'label' => 'Default ' . $field['type'],
				'type'  => $field['type'],
				'name'  => 'default_value',
			) );
		}
	}

	ACF_Default_Field_Value::instance();
}

if ( ! class_exists( 'ACF_Custom_Field_Search' ) ) {
	/**
	 * Class ACF_Custom_Field_Search
	 *
	 * use:
	 * ACF_Custom_Field_Search:set();
	 *  ** new WP_Query( $args ); **
	 * ACF_Custom_Field_Search:unset();
	 */
	class ACF_Custom_Field_Search {

		static function set() {
			$class = get_called_class();
			add_filter( 'posts_join', array( $class, 'search_join' ) );
			add_filter( 'posts_where', array( $class, 'search_where' ) );
			add_filter( 'posts_distinct', array( $class, 'search_distinct' ) );
		}

		static function unset() {
			$class = get_called_class();
			remove_filter( 'posts_join', array( $class, 'search_join' ) );
			remove_filter( 'posts_where', array( $class, 'search_where' ) );
			remove_filter( 'posts_distinct', array( $class, 'search_distinct' ) );
		}

		/**
		 * Join posts and postmeta tables
		 *
		 * http://codex.wordpress.org/Plugin_API/Filter_Reference/posts_join
		 */
		static function search_join( $join ) {
			global $wpdb;
			$join .= ' LEFT JOIN ' . $wpdb->postmeta . ' AS cfs ON ' . $wpdb->posts . '.ID = cfs.post_id ';

			return $join;
		}


		/**
		 * Modify the search query with posts_where
		 *
		 * http://codex.wordpress.org/Plugin_API/Filter_Reference/posts_where
		 */
		static function search_where( $where ) {
			global $wpdb;

			$where = preg_replace(
				"/\(\s*" . $wpdb->posts . ".post_title\s+LIKE\s*(\'[^\']+\')\s*\)/",
				"(" . $wpdb->posts . ".post_title LIKE $1) OR (cfs.meta_value LIKE $1)", $where );

			return $where;
		}


		/**
		 * Prevent duplicates
		 *
		 * http://codex.wordpress.org/Plugin_API/Filter_Reference/posts_distinct
		 */
		static function search_distinct( $where ) {
			return "DISTINCT";
		}

	}
}

if ( ! class_exists( 'ACF_Hide_Layout' ) ) {
	/**
	 * Class ACF_Hide_Layout
	 */
	class ACF_Hide_Layout {

		/**
		 * The single instance of the class.
		 *
		 * @since  1.0
		 * @access protected
		 */
		protected static $instance = null;


		/**
		 * Layouts that will be hidden.
		 *
		 * @since  1.0
		 * @access protected
		 */
		protected $hidden_layouts = [];
		/**
		 * Field key.
		 *
		 * @since  1.0
		 * @access protected
		 */
		protected $field_key = 'acf_hide_layout';

		/**
		 * A dummy magic method to prevent class from being cloned.
		 *
		 * @since  1.0
		 * @access public
		 */
		public function __clone() {
			_doing_it_wrong( __FUNCTION__, 'Cheatin&#8217; huh?', '1.0.0' );
		}

		/**
		 * A dummy magic method to prevent class from being unserialized.
		 *
		 * @since  1.0
		 * @access public
		 */
		public function __wakeup() {
			_doing_it_wrong( __FUNCTION__, 'Cheatin&#8217; huh?', '1.0.0' );
		}

		/**
		 * Main instance.
		 *
		 * Ensures only one instance is loaded or can be loaded.
		 *
		 * @return Main instance.
		 * @since  1.0
		 * @access public
		 *
		 */
		public static function instance() {
			if ( is_null( self::$instance ) ) {
				self::$instance = new self();
			}

			return self::$instance;
		}

		/**
		 * Constructor.
		 *
		 * @since  1.0
		 * @access public
		 */
		public function __construct() {
			add_action( 'admin_footer', [ $this, 'admin_footer' ] );
			add_filter( 'acf/load_value/type=flexible_content', [ $this, 'load_value' ], 10, 3 );
			add_filter( 'acf/update_value/type=flexible_content', [ $this, 'update_value' ], 10, 4 );
		}

		/**
		 * Get field key.
		 *
		 * @return string Field key.
		 * @since  1.0
		 * @access public
		 *
		 */
		public function get_field_key() {
			return $this->field_key;
		}

		/**
		 * Get hidden layouts.
		 *
		 * @return array Hidden layouts.
		 * @since  1.0
		 * @access public
		 *
		 */
		public function get_hidden_layouts() {
			return $this->hidden_layouts;
		}

		/**
		 * Set hidden layout.
		 *
		 * @param string $field_key
		 * @param int $row
		 *
		 * @since  1.0
		 * @access public
		 *
		 */
		public function set_hidden_layout( $field_key, $row ) {
			$this->hidden_layouts[ $field_key ][] = 'row-' . $row;
		}

		/**
		 * What type of request is this?
		 *
		 * Thanks WooCommerce
		 * @see https://github.com/woocommerce/woocommerce/blob/master/includes/class-woocommerce.php#L304
		 *
		 * @since  1.0
		 * @access public
		 *
		 * @param string $type admin, ajax, cron or frontend.
		 *
		 * @return bool
		 */
		public function is_request( $type ) {
			switch ( $type ) {
				case 'admin':
					return is_admin();
				case 'ajax':
					return wp_doing_ajax();
				case 'cron':
					return defined( 'DOING_CRON' );
				case 'frontend':
					return ( ! is_admin() || wp_doing_ajax() ) && ! defined( 'DOING_CRON' ) && ! wp_is_json_request();
			}
		}


		/**
		 * Add script options.
		 *
		 * admin_enqueue_scripts is to early for hidden layouts.
		 *
		 * @since  1.0
		 * @access public
		 */
		public function admin_footer() {

			$args = [
				'hidden_layouts' => $this->get_hidden_layouts(),
				'i18n'           => [
					'hide_layout' => 'Hide / Show Layout',
				],
			];

			wp_localize_script( 'js-acf-ext-admin', 'acf_hide_layout_options', $args );
		}

		/**
		 * Remove layouts that are hidden from frontend.
		 *
		 * @param mixed $layouts The value to preview.
		 * @param string $post_id The post ID for this value.
		 * @param array $field The field array.
		 *
		 * @return array $layouts
		 * @since  1.0
		 * @access public
		 *
		 */
		public function load_value( $layouts, $post_id, $field ) {

			// bail early if no layouts
			if ( empty( $layouts ) ) {
				return $layouts;
			}

			// value must be an array
			$layouts   = acf_get_array( $layouts );
			$field_key = $this->get_field_key();

			foreach ( $layouts as $row => $layout ) {

				$hide_layout_field = [
					'name' => "{$field['name']}_{$row}_{$field_key}",
					'key'  => "field_{$field_key}",
				];

				$is_hidden = acf_get_value( $post_id, $hide_layout_field );

				if ( $is_hidden ) {
					// used only on admin for javascript
					$this->set_hidden_layout( $field['key'], $row );

					// hide layout on frontend
					if ( $this->is_request( 'frontend' ) ) {
						unset( $layouts[ $row ] );
					}
				}
			}

			return $layouts;
		}

		/**
		 * Update the field acf_hide_layout value.
		 *
		 * @param mixed $rows The value to update.
		 * @param string $post_id The post ID for this value.
		 * @param array $field The field array.
		 * @param mixed $original The original value before modification.
		 *
		 * @return mixed $rows
		 * @since  1.0
		 * @access public
		 *
		 */
		public function update_value( $rows, $post_id, $field, $original ) {

			// bail early if no layouts or empty values
			if ( empty( $field['layouts'] ) || empty( $rows ) ) {
				return $rows;
			}

			unset( $rows['acfcloneindex'] );

			$rows      = array_values( $rows );
			$field_key = $this->get_field_key();

			foreach ( $rows as $key => $row ) {

				// bail early if no layout reference
				if ( ! is_array( $row ) || ! isset( $row['acf_fc_layout'] ) ) {
					continue;
				}

				$hide_layout_field = [
					'name' => "{$field['name']}_{$key}_{$field_key}",
					'key'  => "field_{$field_key}",
				];

				$new_value = $row[ $field_key ];

				acf_update_value( $new_value, $post_id, $hide_layout_field );
			}

			return $rows;
		}
	}

	ACF_Hide_Layout::instance();
}

if ( ! class_exists( 'ACF_Field_Nav_Menu_V5' ) && class_exists( 'acf_field' ) ) {
	class ACF_Field_Nav_Menu_V5 extends acf_field {

		/**
		 * Sets up some default values and delegats work to the parent constructor.
		 */
		public function __construct() {
			$this->name     = 'nav_menu';
			$this->label    = __( 'Nav Menu' );
			$this->category = 'relational';
			$this->defaults = array(
				'save_format' => 'id',
				'allow_null'  => 0,
				'container'   => 'div',
			);

			parent::__construct();
		}

		/**
		 * Renders the Nav Menu Field options seen when editing a Nav Menu Field.
		 *
		 * @param array $field The array representation of the current Nav Menu Field.
		 */
		public function render_field_settings( $field ) {
			// Register the Return Value format setting
			acf_render_field_setting( $field, array(
				'label'        => __( 'Return Value' ),
				'instructions' => __( 'Specify the returned value on front end' ),
				'type'         => 'radio',
				'name'         => 'save_format',
				'layout'       => 'horizontal',
				'choices'      => array(
					'object' => __( 'Nav Menu Object' ),
					'menu'   => __( 'Nav Menu HTML' ),
					'id'     => __( 'Nav Menu ID' ),
				),
			) );

			// Register the Menu Container setting
			acf_render_field_setting( $field, array(
				'label'        => __( 'Menu Container' ),
				'instructions' => __( "What to wrap the Menu's ul with (when returning HTML only)" ),
				'type'         => 'select',
				'name'         => 'container',
				'choices'      => $this->get_allowed_nav_container_tags(),
			) );

			// Register the Allow Null setting
			acf_render_field_setting( $field, array(
				'label'   => __( 'Allow Null?' ),
				'type'    => 'radio',
				'name'    => 'allow_null',
				'layout'  => 'horizontal',
				'choices' => array(
					1 => __( 'Yes' ),
					0 => __( 'No' ),
				),
			) );
		}

		/**
		 * Get the allowed wrapper tags for use with wp_nav_menu().
		 *
		 * @return array An array of allowed wrapper tags.
		 */
		private function get_allowed_nav_container_tags() {
			$tags           = apply_filters( 'wp_nav_menu_container_allowedtags', array( 'div', 'nav' ) );
			$formatted_tags = array(
				'0' => 'None',
			);

			foreach ( $tags as $tag ) {
				$formatted_tags[ $tag ] = ucfirst( $tag );
			}

			return $formatted_tags;
		}

		/**
		 * Renders the Nav Menu Field.
		 *
		 * @param array $field The array representation of the current Nav Menu Field.
		 */
		public function render_field( $field ) {
			$allow_null = $field['allow_null'];
			$nav_menus  = $this->get_nav_menus( $allow_null );

			if ( empty( $nav_menus ) ) {
				return;
			}
			?>
            <select id="<?php esc_attr( $field['id'] ); ?>" class="<?php echo esc_attr( $field['class'] ); ?>"
                    name="<?php echo esc_attr( $field['name'] ); ?>">
				<?php foreach ( $nav_menus as $nav_menu_id => $nav_menu_name ) : ?>
                    <option value="<?php echo esc_attr( $nav_menu_id ); ?>" <?php selected( $field['value'], $nav_menu_id ); ?>>
						<?php echo esc_html( $nav_menu_name ); ?>
                    </option>
				<?php endforeach; ?>
            </select>
			<?php
		}

		/**
		 * Gets a list of Nav Menus indexed by their Nav Menu IDs.
		 *
		 * @param bool $allow_null If true, prepends the null option.
		 *
		 * @return array An array of Nav Menus indexed by their Nav Menu IDs.
		 */
		private function get_nav_menus( $allow_null = false ) {
			$navs = get_terms( 'nav_menu', array( 'hide_empty' => false ) );

			$nav_menus = array();

			if ( $allow_null ) {
				$nav_menus[''] = ' - Select - ';
			}

			foreach ( $navs as $nav ) {
				$nav_menus[ $nav->term_id ] = $nav->name;
			}

			return $nav_menus;
		}

		/**
		 * Renders the Nav Menu Field.
		 *
		 * @param int $value The Nav Menu ID selected for this Nav Menu Field.
		 * @param int $post_id The Post ID this $value is associated with.
		 * @param array $field The array representation of the current Nav Menu Field.
		 *
		 * @return mixed The Nav Menu ID, or the Nav Menu HTML, or the Nav Menu Object, or false.
		 */
		public function format_value( $value, $post_id, $field ) {
			// bail early if no value
			if ( empty( $value ) ) {
				return false;
			}

			// check format
			if ( 'object' == $field['save_format'] ) {
				$wp_menu_object = wp_get_nav_menu_object( $value );

				if ( empty( $wp_menu_object ) ) {
					return false;
				}

				$menu_object = new stdClass;

				$menu_object->ID    = $wp_menu_object->term_id;
				$menu_object->name  = $wp_menu_object->name;
				$menu_object->slug  = $wp_menu_object->slug;
				$menu_object->count = $wp_menu_object->count;

				return $menu_object;
			} elseif ( 'menu' == $field['save_format'] ) {
				ob_start();

				wp_nav_menu( array(
					'menu'      => $value,
					'container' => $field['container']
				) );

				return ob_get_clean();
			}

			// Just return the Nav Menu ID
			return $value;
		}
	}

	add_action( 'acf/include_field_types', 'ACF_Field_Nav_Menu_V5' );
	function ACF_Field_Nav_Menu_V5() {
		new ACF_Field_Nav_Menu_V5();
	}
}


if ( ! class_exists( 'ACF_Layout_Title' ) ) {
	/**
	 * Class ACF_Layout_Title
	 */
	class ACF_Layout_Title {
		/**
		 * The single instance of the class.
		 *
		 * @since  1.0
		 * @access protected
		 */
		protected static $instance = null;

		/**
		 * A dummy magic method to prevent class from being cloned.
		 *
		 * @since  1.0
		 * @access public
		 */
		public function __clone() {
			_doing_it_wrong( __FUNCTION__, 'Cheatin&#8217; huh?', '1.0.0' );
		}

		/**
		 * A dummy magic method to prevent class from being unserialized.
		 *
		 * @since  1.0
		 * @access public
		 */
		public function __wakeup() {
			_doing_it_wrong( __FUNCTION__, 'Cheatin&#8217; huh?', '1.0.0' );
		}

		/**
		 * Main instance.
		 *
		 * Ensures only one instance is loaded or can be loaded.
		 *
		 * @return Main instance.
		 * @since  1.0
		 * @access public
		 *
		 */
		public static function instance() {
			if ( is_null( self::$instance ) ) {
				self::$instance = new self();
			}

			return self::$instance;
		}

		function __construct() {
			add_filter( 'acf/fields/flexible_content/layout_title', [ $this, 'layout_title' ], 10, 4 );
		}

		function layout_title( $title, $field, $layout, $i ) {
			global $mia_stylesheet_directory_uri;
			$upload   = $mia_stylesheet_directory_uri . '/acf-sections/thumbnail/';
			$edit_url = get_edit_post_link( $this->get_section_edit_id_by_key( $layout['key'] ) );
			//echo "<pre>".print_r($layout,true)."</pre>";
			//$layout['key']   layout_62c6131b68089;
			//$layout['name']  image-text-v3;
			//$layout['label'] Image Text v3;
			$title = '';
			$title .= '<div class="thumbnail" style="display: inline-block"><img src="' . $upload . $layout['name'] . '.png" height="36px" /></div>';
			$title .= '<a href="' . $edit_url . '" target="_blank" class="dashicons dashicons-admin-generic acf-js-tooltip" title="Feldgruppe bearbeiten"></a>';
			$title .= $layout['label'];
			// load text sub field
			if ( $text = get_sub_field( 'admin_section_title' ) ) {

				$title .= '(<b class="acf-input-transform">' . esc_html( $text ) . '</b>)';
			}


			return $title;
		}

		function get_section_edit_id_by_key( $key ) {
			$group  = ( new WP_Query( [
				'post_type'      => 'acf-field-group',
				'posts_per_page' => - 1
			] ) )->posts;
			$_group = [];
			foreach ( $group as $item ) {
				$_group[ $item->post_name ] = $item->ID;
			}
			$field    = ( new WP_Query( [
				'post_type'      => 'acf-field',
				'posts_per_page' => - 1,
				'title'          => 'Data'
			] ) )->posts;
			$sections = [];
			foreach ( $field as $item ) {
				$content                               = maybe_unserialize( $item->post_content );
				$sections[ $content['parent_layout'] ] = $content['clone'][0];
			}

			return $_group[ $sections[ $key ] ];
		}
	}

	ACF_Layout_Title::instance();

}
if ( defined( 'MIA_ACF_GOOGLE_API_KEY_INIT' ) ) {

	function mia_acf_google_api_key() {
		acf_update_setting( 'google_api_key', MIA_ACF_GOOGLE_API_KEY_INIT );
	}

	function mia_acf_google_map_api( $api ) {
		$api['key'] = MIA_ACF_GOOGLE_API_KEY_INIT;

		return $api;
	}

	add_action( 'init', 'mia_acf_google_api_key_init' );
	function mia_acf_google_api_key_init() {
		add_action( 'acf/init', 'mia_acf_google_api_key' );
		add_filter( 'acf/fields/google_map/api', 'mia_acf_google_map_api' );
	}
}

add_action( 'admin_enqueue_scripts', 'acf_flexible_content_thumbnail' );
function acf_flexible_content_thumbnail() {
	global $mia_stylesheet_directory_uri, $mia_template_directory_uri;
	wp_enqueue_style( 'css-acf-ext-admin', $mia_template_directory_uri . '/include/core/acf/assets/admin.css', false, 1.0 );
	wp_register_script( 'js-acf-ext-admin', $mia_template_directory_uri . '/include/core/acf/assets/admin.js', array( 'jquery' ), 1.0, true );
	wp_localize_script( 'js-acf-ext-admin', 'acf_ext',
		array(
			'upload' => $mia_stylesheet_directory_uri . '/acf-sections/thumbnail/',
		)
	);
	wp_enqueue_script( 'js-acf-ext-admin' );

}

add_filter( 'plugin_action_links', 'mia_disable_plugin_deactivation_advanced_custom_fields_pro', 10, 2 );
function mia_disable_plugin_deactivation_advanced_custom_fields_pro( $actions, $plugin_file ) {
	unset( $actions['edit'] );

	$important_plugins = array(
		'advanced-custom-fields-pro/acf.php',
	);
	if ( in_array( $plugin_file, $important_plugins ) ) {
		unset( $actions['deactivate'] );
		$actions['info'] = '<b class="musthave_js">Mandatory for the site</b>';
	}

	return $actions;
}

add_action( 'admin_notices', function () {
	if ( ! class_exists( 'ACF' ) ) { ?>
        <div class="notice notice-error">
            <p> <?php _e( '<strong>Theme required <strong><a href="#">Advanced Custom Fields Pro</a></strong>. Please install it.', 'mia' ); ?> </p>
        </div> <?php
	}
} );

function wp_theme_maintenance_mode() {
	if ( ( ! current_user_can( 'edit_themes' ) || ! is_user_logged_in() ) && ( ! class_exists( 'ACF' ) ) ) {
		wp_die( '<h1>Under Maintenance</h1><br />Something ain\'t right, but we\'re working on it! Check back later.' );
	} elseif ( ( current_user_can( 'edit_themes' ) || is_user_logged_in() ) && ( ! class_exists( 'ACF' ) ) ) {
		wp_die( '<strong>Theme required <strong><a href="#">Advanced Custom Fields Pro</a></strong>. Please install it.' );
	}
}

add_action( 'get_header', 'wp_theme_maintenance_mode' );

function acf_get_all_options() {
	if ( class_exists( 'ACF' ) ) {
		return get_fields( 'option' );
	}

	return wp_load_alloptions();
}