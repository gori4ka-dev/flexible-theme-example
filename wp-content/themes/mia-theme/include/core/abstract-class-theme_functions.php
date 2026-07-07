<?php

namespace MIA\Theme;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


if ( ! class_exists( 'Theme_Functions' ) ) {

	abstract class Theme_Functions {
		public $options;

		abstract function body_class( $body_class );

		public function __construct() {
			add_filter( 'body_class', array( &$this, 'body_class' ) );
			add_action( 'after_setup_theme', array( &$this, 'after_setup_theme' ) );
			header( 'X-Developer: My name is Igor Mavlikhanov I am from Ukraine and I am a WordPress developer' );
		}

		function is_page_template( $template, $post_ID = 0 ) {
			if ( empty( $post_ID ) ) {
				$post_ID = get_the_ID();
			}
			$return = $template == get_post_meta( $post_ID, '_wp_page_template', true );

			return $return;
		}

		function text_excerpt( $text = '', $args = '' ) {
			global $post;

			if ( is_string( $args ) ) {
				parse_str( $args, $args );
			}

			$rg = (object) array_merge( array(
				'maxchar'   => 350,
				'text'      => '',
				'autop'     => false,
				'save_tags' => '',
				'more_text' => '...',
			), $args );

			if ( ! empty( $text ) ) {
				$rg->text = $text;
			}

			if ( ! $rg->text ) {
				$rg->text = $post->post_excerpt ?: $post->post_content;
			}

			$text = $rg->text;
			$text = preg_replace( '~\[([a-z0-9_-]+)[^\]]*\](?!\().*?\[/\1\]~is', '', $text );
			$text = preg_replace( '~\[/?[^\]]*\](?!\()~', '', $text );
			$text = trim( $text );

			// <!--more-->
			if ( strpos( $text, '<!--more-->' ) ) {
				preg_match( '/(.*)<!--more-->/s', $text, $mm );

				$text = trim( $mm[1] );

				$text_append = ' <a href="' . get_permalink( $post ) . '#more-' . $post->ID . '">' . $rg->more_text . '</a>';
			} // text, excerpt, content
			else {
				$text = trim( strip_tags( $text, $rg->save_tags ) );

				if ( mb_strlen( $text ) > $rg->maxchar ) {
					$text = mb_substr( $text, 0, $rg->maxchar );
					$text = preg_replace( '~(.*)\s[^\s]*$~s', '\\1 ...', $text ); // убираем последнее слово, оно 99% неполное
				}
			}
			if ( $rg->autop ) {
				$text = preg_replace(
					array( "/\r/", "/\n{2,}/", "/\n/", '~</p><br ?/?>~' ),
					array( '', '</p><p>', '<br />', '</p>' ),
					$text
				);
			}

			$text = apply_filters( 'kama_excerpt', $text, $rg );

			if ( isset( $text_append ) ) {
				$text .= $text_append;
			}

			return ( $rg->autop && $text ) ? "<p>$text</p>" : $text;
		}

		function after_setup_theme() {
		}

		/**
		 * @param mixed $options
		 */
		public function setOptions( $options ) {
			$this->options = $options;
		}

		/**
		 * @return array
		 */
		public function getOptions() {
			return $this->options;
		}

		/**
		 * @return mixed
		 */
		public function getOption( $option_name ) {
			return ! empty( $this->options[ $option_name ] ) ? $this->options[ $option_name ] : '';
		}

		public function get_template_part( $template, $args = array() ) {

			if ( ! empty( $args ) && is_array( $args ) ) {
				extract( $args ); // @codingStandardsIgnoreLine
			}
			do_action( 'theme_before_template_part', $template, $args );
			include locate_template( "templates/{$template}" );
			do_action( 'theme_after_template_part', $template, $args );
		}
	}
}
