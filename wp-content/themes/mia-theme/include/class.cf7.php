<?php

namespace MIA\Theme;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if ( ! class_exists( 'CF7' ) ) {
	class CF7 {
		public function __construct() {
			add_filter( 'wpcf7_autop_or_not', '__return_false' );
			add_filter( 'wpcf7_form_tag', [ &$this, 'dynamic_select_field_values' ], 10, 2 );
			add_filter( 'wpcf7_form_elements', [ &$this, 'do_shortcode' ] );
//			add_filter( 'wpcf7_mail_components', [ &$this, 'remove_blank_lines' ] );
		}

		function dynamic_select_field_values( $scanned_tag, $replace ) {

			if ( $scanned_tag['name'] == 'med-select' ) {
				if ( $themes = Theme()->getOption( 'form_shortcode' )['themes'] ) {
					foreach ( $themes as $key => $theme ) {
						$key                      = $key + 1;
						$scanned_tag['options'][] = $_GET['theme'] == $theme['item'] ? "default:{$key}" : "default:0";
						$scanned_tag['values'][]  = $theme['item'];
					}
				}
			}
			if ( $scanned_tag['name'] == 'seminar' && ! empty( $_GET['seminar'] ) ) {
				unset( $scanned_tag['options'][0] );
				$seminar_info             = get_field( 'card', $_GET['seminar'] );
				$scanned_tag['values'][0] = $seminar_info['info'];
			}
			if ( $scanned_tag['name'] == 'seminar-name' && ! empty( $_GET['seminar'] ) ) {
				unset( $scanned_tag['options'][0] );
				$seminar_info             = get_post( $_GET['seminar'] );
				$scanned_tag['values'][0] = $seminar_info->post_title;
			}
			if ( $scanned_tag['name'] == 'seminar-id' && ! empty( $_GET['seminar'] ) ) {
				unset( $scanned_tag['options'][0] );
				$scanned_tag['values'][0] = $_GET['seminar'];
			}

			return $scanned_tag;
		}

		function do_shortcode( $form ) {
			$form = do_shortcode( $form );

			return $form;
		}

		function remove_blank_lines( $mail ) {
			if ( is_array( $mail ) && ! empty( $mail['body'] ) ) {
				$mail['body'] = preg_replace( '|\n\s*\n|', "\n\n", $mail['body'] );
			}

			return $mail;
		}
	}

	new CF7();
}

