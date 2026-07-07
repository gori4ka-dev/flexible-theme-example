<?php

namespace MIA\Theme;

global $acf_constructor_content;
global $acf_constructor_content_tab;

class ACF_Constructor_Content {

	static function the_content( $post_id = '' ) {
		$before_constructor = get_field( 'before_constructor', $post_id );
		$constructor        = get_field( 'constructor_content', $post_id );
		$after_constructor  = get_field( 'after_constructor', $post_id );
		$key                = 0;
		if ( ! empty( $before_constructor ) ) {
			$before_constructor_el = get_field( 'constructor_content_constructor_content', $before_constructor->ID );
			if ( ! empty( $before_constructor_el ) ) {
				foreach ( $before_constructor_el as $element ) {
					$key ++;
					$layout                = $element['acf_fc_layout'];
					$element['section_id'] = 'element-id-' . $key;
					self::set( $element );
					do_action( 'constructor_content_before_' . $layout, $element );
					do_action( 'constructor_content_before', $element );
					get_template_part( "acf-sections/{$layout}" );
					do_action( 'constructor_content_after_' . $layout, $element );
					do_action( 'constructor_content_after', $element );
					self::_unset();
				}
			}
		}
		if ( ! empty( $constructor ) ) {
			foreach ( $constructor as $element ) {
				$key ++;
				$layout                = $element['acf_fc_layout'];
				$element['section_id'] = 'element-id-' . $key;
				self::set( $element );
				do_action( 'constructor_content_before_' . $layout, $element );
				do_action( 'constructor_content_before', $element );
				get_template_part( "acf-sections/{$layout}" );
				do_action( 'constructor_content_after_' . $layout, $element );
				do_action( 'constructor_content_after', $element );
				self::_unset();
			}
		}
		if ( ! empty( $after_constructor ) ) {
			$after_constructor_el = get_field( 'constructor_content_constructor_content', $after_constructor->ID );
			if ( ! empty( $after_constructor_el ) ) {
				foreach ( $after_constructor_el as $element ) {
					$key ++;
					$layout                = $element['acf_fc_layout'];
					$element['section_id'] = 'element-id-' . $key;
					self::set( $element );
					do_action( 'constructor_content_before_' . $layout, $element );
					do_action( 'constructor_content_before', $element );
					get_template_part( "acf-sections/{$layout}" );
					do_action( 'constructor_content_after_' . $layout, $element );
					do_action( 'constructor_content_after', $element );
					self::_unset();
				}
			}
		}
	}

	static function the_content_sub( $content ) {
		if ( ! empty( $content ) ) {
			foreach ( $content as $key => $element ) {
				$layout                = $element['acf_fc_layout'];
				$element['section_id'] = 'element-id-' . $key;
				self::set_sub( $element );
				do_action( 'constructor_sub_content_before_' . $layout, $element );
				do_action( 'constructor_sub_content_before', $element );
				get_template_part( "acf-sections/{$layout}" );
				do_action( 'constructor_sub_content_after_' . $layout, $element );
				do_action( 'constructor_sub_content_after', $element );
				self::_unset_sub();
			}
		}
	}

	static function set( $element ) {
		global $acf_constructor_content;

		$acf_constructor_content = $element;
	}

	static function set_sub( $element ) {
		global $acf_constructor_content_tab;

		$acf_constructor_content_tab = $element;
	}

	static function _unset() {
		global $acf_constructor_content;
		$acf_constructor_content = 0;
	}

	static function _unset_sub() {
		global $acf_constructor_content_tab;
		$acf_constructor_content_tab = 0;
	}

	static function get() {
		global $acf_constructor_content;
		global $acf_constructor_content_tab;
		if ( ! empty( $acf_constructor_content_tab ) ) {
			return $acf_constructor_content_tab;
		}

		return $acf_constructor_content;
	}

	static function post_type() {
		register_post_type( 'acftc', array(
			'labels'       => array(
				'name' => 'ACF Theme Constructor',
			),
			'public'       => true,
			'show_ui'      => true,
			'show_in_menu' => false,
		) );

	}

	static function cache_remove( $post_ID, $post, $update ) {
		delete_transient( 'acf_constructor_the_content_' . $post_ID );
	}

	static function save_as_post_content( $post_ID, $post, $update ) {
		if ( wp_is_post_revision( $post_ID ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		$constructor_content = get_field( 'constructor_content', $post_ID );
		if ( empty( $constructor_content ) ) {
			return;
		}
		// if ('NNN' !== $_POST['post_type']) return; return if post type is not NNN

		// unhook this function so it doesn't loop infinitely
		remove_action( 'save_post', 'MIA\Theme\ACF_Constructor_Content::save_as_post_content', 10 );

		ob_start();
		ACF_Constructor_Content::the_content( $post_ID );
		$post_content       = ob_get_clean();
		$post_content_array = [
			'ID'           => $post_ID,
			'post_content' => $post_content
		];

		// Update the post into the database
		wp_update_post( $post_content_array );

		// re-hook this function
		add_action( 'save_post', 'MIA\Theme\ACF_Constructor_Content::save_as_post_content', 10, 3 );
	}
}

add_action( 'init', 'MIA\Theme\ACF_Constructor_Content::post_type', 0 );
add_action( 'save_post', 'MIA\Theme\ACF_Constructor_Content::cache_remove', 10, 3 );
//add_action( 'save_post', 'MIA\Theme\ACF_Constructor_Content::save_as_post_content', 10, 3 );


/**
 * @return mixed
 */
function acf_constructor_get_element() {
	return ACF_Constructor_Content::get();
}

function acf_constructor_the_content() {
	$id    = get_the_ID();
	$cache = get_option( 'cache_acf_constructor_the_content', true );
	$cache = apply_filters( 'cache_acf_constructor_the_content', $cache );
	if ( $cache ) {
		$content = get_transient( 'acf_constructor_the_content_' . $id );
		if ( false === $content ) {
			ob_start();
			ACF_Constructor_Content::the_content();
			$content = ob_get_clean();
			set_transient( 'acf_constructor_the_content_' . $id, $content, MINUTE_IN_SECONDS * 15 );
		}
		echo $content;
	} else {
		ACF_Constructor_Content::the_content();
	}
}

function acf_constructor_the_content_sub( $content ) {
	ACF_Constructor_Content::the_content_sub( $content );
}

function constructor_section_attr( $data ) {
	$attributes = '';
	if ( ! empty( $data['attributes_id'] ) ) {
		$attributes .= " id='{$data['attributes_id']}'";
	} elseif ( ! empty( $data['id'] ) ) {
		$attributes .= " id='{$data['id']}'";
	}
	$attributes .= " data-section='{$data['acf_fc_layout']}'";
	if ( ! empty( $data['type'] ) ) {
		$attributes .= " data-type='{$data['type']}'";
	}
	if ( ! empty( $data['style'] ) ) {
		$attributes .= " data-style='{$data['style']}'";
	}
	if ( ! empty( $data['background_delay'] ) ) {
		$attributes .= " data-delay='{$data['background_delay']}'";
	}
	$_style = [];
	$style  = " style='";
	if ( ! empty( $data['padding_top'] ) ) {
		$_style['padding-top'] = "{$data['padding_top']}px";
	}
	if ( ! empty( $data['padding_bottom'] ) ) {
		$_style['padding-top'] = "{$data['padding_bottom']}px";
	}
	$_style     = apply_filters( 'constructor_section_attr_style_array', $_style, $data );
	$_style     = apply_filters( 'constructor_section_attr_style_array_' . $data['acf_fc_layout'], $_style, $data );
	$style      .= apply_filters( 'constructor_section_attr_style_inline', css_array_inline( $_style ), $data );
	$style      .= "'";
	$attributes .= $style;
	$attributes = apply_filters( 'constructor_section_attr_' . $data['acf_fc_layout'], $attributes, $data );
	$attributes = apply_filters( 'constructor_section_attr', $attributes, $data );

	echo $attributes;
}

function constructor_section_class( $class, $data ) {
	if ( ! empty( $data['attributes_class'] ) ) {
		$class .= ' ' . $data['attributes_class'];
	}
	if ( ! empty( $data['class'] ) ) {
		$class .= ' ' . $data['class'];
	}

	if ( ! empty( $data['padding_type'] ) ) {
		$class .= ' ' . $data['padding_type'];
	}

	$class .= ' ' . $data['section_id'];

	$class = apply_filters( 'constructor_section_class_' . $data['acf_fc_layout'], $class, $data );
	$class = apply_filters( 'constructor_section_class', $class, $data );

	return esc_attr( $class );
}

function constructor_section_style( $style, $data ) {

	$style = apply_filters( 'constructor_section_style_before_' . $data['acf_fc_layout'], $style, $data );
	$style = apply_filters( 'constructor_section_style_before', $style, $data );

	$style = str_replace( '.section_id', ".{$data['section_id']}", $style );

	$style = apply_filters( 'constructor_section_style_' . $data['acf_fc_layout'], $style, $data );
	$style = apply_filters( 'constructor_section_style', $style, $data );

	return $style;
}

function acf_get_constructor_section( $layout, $data ) {
	$data['acf_fc_layout'] = $layout;
	ACF_Constructor_Content::set( $data );
	do_action( 'get_constructor_content_before_' . $layout, $data );
	do_action( 'get_constructor_content_before', $data );
	get_template_part( "acf-sections/{$layout}" );
	do_action( 'get_constructor_content_after_' . $layout, $data );
	do_action( 'get_constructor_content_after', $data );
	ACF_Constructor_Content::_unset();
}