<?php

namespace MIA\Theme;


class ACF_Constructor_Page_Layout {
	static function acf_add_local_field_group() {
		acf_add_local_field_group( array(
			'key'                   => 'group_62c4c05e64620',
			'title'                 => 'ACF Constructor: Page Layout',
			'fields'                => array(
				array(
					'key'               => 'field_62c4c10225dab',
					'label'             => 'Before: Constructor',
					'name'              => 'before_constructor',
					'type'              => 'post_object',
					'instructions'      => '',
					'required'          => 0,
					'conditional_logic' => 0,
					'wrapper'           => array(
						'width' => '',
						'class' => '',
						'id'    => '',
					),
					'post_type'         => array(
						0 => 'acfpl',
					),
					'taxonomy'          => '',
					'allow_null'        => 1,
					'multiple'          => 0,
					'return_format'     => 'object',
					'ui'                => 1,
				),
				array(
					'key'               => 'field_62c4c0aa25daa',
					'label'             => 'After: Constructor',
					'name'              => 'after_constructor',
					'type'              => 'post_object',
					'instructions'      => '',
					'required'          => 0,
					'conditional_logic' => 0,
					'wrapper'           => array(
						'width' => '',
						'class' => '',
						'id'    => '',
					),
					'post_type'         => array(
						0 => 'acfpl',
					),
					'taxonomy'          => '',
					'allow_null'        => 1,
					'multiple'          => 0,
					'return_format'     => 'object',
					'ui'                => 1,
				),
			),
			'location'              => array(
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'page-templates/tmpl-acf-constructor.php',
					),
				),
//				array(
//					array(
//						'param' => 'options_page',
//						'operator' => '==',
//						'value' => 'page-zimmer',
//					),
//				),
//				array(
//					array(
//						'param' => 'post_type',
//						'operator' => '==',
//						'value' => 'zimmer',
//					),
//				),
			),
			'menu_order'            => 0,
			'position'              => 'side',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'hide_on_screen'        => '',
			'active'                => true,
			'description'           => '',
		) );
		acf_add_local_field_group( array(
			'key'                   => 'group_632256aab9991',
			'title'                 => 'ACF Constructor: Page Layout Content',
			'fields'                => array(
				array(
					'key'               => 'field_632256db6d941',
					'label'             => 'Constructor',
					'name'              => 'constructor_content',
					'type'              => 'clone',
					'instructions'      => '',
					'required'          => 0,
					'conditional_logic' => 0,
					'wrapper'           => array(
						'width' => '',
						'class' => '',
						'id'    => '',
					),
					'clone'             => array(
						0 => 'field_5f69fbcba4fd4',
					),
					'display'           => 'seamless',
					'layout'            => 'block',
					'prefix_label'      => 0,
					'prefix_name'       => 1,
				),
			),
			'location'              => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'acfpl',
					),
				),
			),
			'menu_order'            => 0,
			'position'              => 'normal',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'hide_on_screen'        => array(
				0 => 'the_content',
			),
			'active'                => true,
			'description'           => '',
			'show_in_rest'          => 0,
		) );
	}

	static function post_type() {
		register_post_type( 'acfpl', array(
			'labels'        => array(
				'name' => 'ACF Constructor: Page Layout',
			),
			'public'        => false,
			'show_ui'       => true,
			'show_in_menu'  => true,
			'menu_position' => 100
		) );
	}

}

add_action( 'init', 'MIA\Theme\ACF_Constructor_Page_Layout::post_type', 0 );
add_action( 'init', 'MIA\Theme\ACF_Constructor_Page_Layout::acf_add_local_field_group', 0 );