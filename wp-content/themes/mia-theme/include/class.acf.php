<?php

namespace MIA\Theme;

if ( class_exists( 'ACF' ) ) {
	class ACF {

		function __construct() {
		}

		/**
		 * @param $post_name
		 *
		 * @return array|string|\WP_Post|null
		 */
		private function get_post_field_by_name( $post_name ) {
			global $wpdb;
			$post = $wpdb->get_var( $wpdb->prepare( "SELECT ID FROM $wpdb->posts WHERE post_name = %s AND post_type='acf-field'", $post_name ) );
			$post = get_post( $post );

			return $post;
		}

		/**
		 * @param $post_name
		 *
		 * @return bool
		 */
		public function get_field_choise( $post_name ) {
			$post = $this->get_post_field_by_name( $post_name );
			if ( $post ) {

				$field = maybe_unserialize( $post->post_content );
				if ( ! empty( $field['choices'] ) ) {
					return $field['choices'];
				}
			}

			return false;
		}
	}
}