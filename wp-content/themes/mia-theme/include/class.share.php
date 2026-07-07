<?php

namespace MIA\Theme;

if ( ! class_exists( 'Share' ) ) {
	class Share {
		var $channels;

		function __construct( $settings ) {
			$pageTitle      = empty( $settings['title'] ) ? $this->yoastVariableToTitle( get_the_ID() ) : $settings['title'];
			$pageUrl        = empty( $settings['link'] ) ? get_permalink() : $settings['link'];
			$pageDesc       = $settings['description'];
			$u              = urlencode( $pageUrl );
			$t              = urlencode( $pageTitle );
			$d              = $t;
			$this->channels = array(
				'facebook'    => [ 'url' => 'https://www.facebook.com/share.php?u=|u|' ],
				'twitter'     => [ 'url' => 'https://twitter.com/share?url=|u|&text=|140|' ],
				'linkedin'    => [ 'url' => 'https://www.linkedin.com/shareArticle?mini=true&url=|u|&title=|t|&summary=|d|' ],
				'tumblr'      => [ 'url' => 'https://www.tumblr.com/share?v=3&u=|u|' ],
				'digg'        => [ 'url' => 'https://digg.com/submit?url=|u|&title=|t|' ],
				'googleplus'  => [ 'url' => 'https://plusone.google.com/_/+1/confirm?hl=en&url=|u|' ],
				'reddit'      => [ 'url' => 'https://reddit.com/submit?url=|u|' ],
				'pinterest'   => [ 'url' => 'https://pinterest.com/pin/create/button/?url=|u|&media=&description=|d|' ],
				'stumbleupon' => [ 'url' => 'https://www.stumbleupon.com/submit?url=|u|&title=|t|' ],
				'email'       => [ 'url' => 'mailto:?subject=|t|&body=|u|' ],
			);
			foreach ( $this->channels as $key => $item ) {
				$d140                          = mb_substr( $d, 0, 140 );
				$d140                          = preg_replace( '~(.*)\s[^\s]*$~s', '\\1 ...', $d140 );
				$search                        = array( '|u|', '|t|', '|d|', '|140|' );
				$replace                       = array( $u, $t, $d, $d140 );
				$this->channels[ $key ]['url'] = str_replace( $search, $replace, $this->channels[ $key ]['url'] );
			}
		}

		function shareTo( $social ) {
			return $this->channels[ $social ]['url'];
		}

		function render( $template = 'main', $echo = 1 ) {
			$return = '';
			ob_start();
			Theme()->get_template_part( "social-share/{$template}.php", [
				'channels' => $this->channels,
				'share'    => $this
			] );
			$return = ob_get_clean();
			if ( ! $echo ) {
				return $return;
			}
			echo $return;
		}

		function yoastVariableToTitle( $post_id ) {

			$yoast_title = get_post_meta( $post_id, '_yoast_wpseo_title', true );
			$title       = strstr( $yoast_title, '%%', true );
			if ( empty( $title ) ) {
				$title = get_the_title( $post_id );
			}
			if ( function_exists( '\WPSEO_Option_Titles' ) ) {
				$wpseo_titles = get_option( 'wpseo_titles' );
				$sep_options  = \WPSEO_Option_Titles::get_instance()->get_separator_options();
				if ( isset( $wpseo_titles['separator'] ) && isset( $sep_options[ $wpseo_titles['separator'] ] ) ) {
					$sep = $sep_options[ $wpseo_titles['separator'] ];
				} else {
					$sep = '-'; //setting default separator if Admin didn't set it from backed
				}

				$site_title = get_bloginfo( 'name' );

				$meta_title = $title . ' ' . $sep . ' ' . $site_title;

				return $meta_title;
			}

			return $title;

		}


	}
}