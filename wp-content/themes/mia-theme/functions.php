<?php
if ( ! defined( 'THEMROOT' ) ) {
	define( 'THEMROOT', get_template_directory_uri() );
}
add_filter( 'big_image_size_threshold', '__return_false' );


add_action( 'after_setup_theme', 'nobe_after_setup_theme' );
function nobe_after_setup_theme() {
	add_theme_support( 'post-thumbnails', array( 'post', 'blog' ) );
	add_theme_support( 'editor', array( 'post' ) );
	load_theme_textdomain( 'mia', get_template_directory() . '/languages' );
}

require 'include/init.php';

if ( ! function_exists( 'array_key_last' ) ) {
	/**
	 * Test
	 *
	 * @param $array (mixed)
	 *
	 * @return mixed|null
	 */
	function array_key_last( $array ) {
		if ( ! is_array( $array ) || empty( $array ) ) {
			return null;
		}

		return array_keys( $array )[ count( $array ) - 1 ];
	}
}

@ini_set( 'upload_max_size', '64M' );
@ini_set( 'post_max_size', '64M' );
@ini_set( 'max_execution_time', '300' );


add_filter( 'acf/load_field/name=location', 'acf_load_request__location_field_choices' );
function acf_load_request__location_field_choices( $field ) {
	$field['choices'] = array();
	global $wpdb;
	global $wpgmza_tblname_maps;

	$choices = $wpdb->get_results( "SELECT * FROM `{$wpdb->posts}` WHERE `post_type` = 'location' AND `post_status` = 'publish' ORDER BY `post_title` DESC " );

	if ( is_array( $choices ) ) {
		foreach ( $choices as $key => $choice ) {
			$field['choices'][ $choice->ID ] = stripslashes( $choice->post_title );
		}
	}

	return $field;
}

add_filter( 'acf/load_field/name=product_category', 'acf_load_request__product_category_field_choices' );
function acf_load_request__product_category_field_choices( $field ) {
	$field['choices'] = array();
	global $wpdb;
	global $wpgmza_tblname_maps;

	$choices = $wpdb->get_results( "SELECT * FROM `{$wpdb->posts}` WHERE `post_type` = 'category' AND `post_status` = 'publish' ORDER BY `post_title` DESC " );

	if ( is_array( $choices ) ) {
		foreach ( $choices as $key => $choice ) {
			$field['choices'][ $choice->ID ] = stripslashes( $choice->post_title );
		}
	}

	return $field;
}

add_filter( 'acf/load_field/name=gravity_form', 'acf_load_request__gravity_form_choices' );
function acf_load_request__gravity_form_choices( $field ) {

	if ( class_exists( 'RGFormsModel' ) ) {

		$forms = RGFormsModel::get_forms( 1 );

		$field['choices'] = array();
		if ( isset( $forms ) ) {
			foreach ( $forms as $form ) {
				$field['choices'][ intval( $form->id ) ] = ucfirst( $form->title );
			}
		}
	}

	return $field;
}

function acf_update_post_thumbnail( $post_id ) {
	$thumbnail_id = get_post_meta( $post_id, 'thumbnail', true );
	set_post_thumbnail( $post_id, $thumbnail_id );
}

// run after ACF saves the $_POST['acf'] data
add_action( 'acf/save_post', 'acf_update_post_thumbnail', 20 );

if ( ! empty( $_REQUEST['s'] ) ) {
	ACF_Custom_Field_Search::set();

	function bb_change_posts_per_page( $query ) {
		if ( is_admin() || ! $query->is_main_query() ) {
			return;
		}
		if ( $query->is_search ) {
			$query->set( 'posts_per_page', - 1 );
		}

	}

	add_filter( 'pre_get_posts', 'bb_change_posts_per_page' );
}

add_filter( 'wp_terms_checklist_args', function ( $args ) {
	$args['checked_ontop'] = false;

	return $args;
} );

add_filter('cache_acf_constructor_the_content','__return_false');