<?php

function acf_link( $link, $class = '', $id = '', $attr = array(), $default = array() ) {
	$url    = ( ! empty( $link['url'] ) ? $link['url'] : '' );
	$target = ( ! empty( $link['target'] ) ? $link['target'] : '' );
	$title  = ( ! empty( $link['title'] ) ? $link['title'] : '' );
	$title  = wp_specialchars_decode( $title );
	if ( $default ) {
		if ( ! $url && ! empty( $default['url'] ) ) {
			$url = ( ! empty( $default['url'] ) ? $default['url'] : '#' );
		}
		if ( ! $title && ! empty( $default['title'] ) ) {
			$title = ( ! empty( $default['title'] ) ? $default['title'] : '' );
		}
	}
	$attributes = '';

	if ( ! empty( $attr ) ) {
		$attributes = str_replace( "=", '="', http_build_query( $attr, null, '" ', PHP_QUERY_RFC3986 ) ) . '"';
	}
	if ( empty( $title ) ) {
		return;
	}
	$url        = apply_filters( 'mia/acf_link/url', $url, $class, $id, $link );
	$target     = apply_filters( 'mia/acf_link/target', $target, $url, $class, $id, $link );
	$title      = apply_filters( 'mia/acf_link/title', $title, $url, $class, $id, $link );
	$class      = apply_filters( 'mia/acf_link/class', $class, $url, $id, $link );
	$id         = apply_filters( 'mia/acf_link/id', $id, $url, $class, $link );
	$attributes = apply_filters( 'mia/acf_link/attributes', $attributes, $url, $id, $class, $link );

	return sprintf( '<a href="%1$s" class="%2$s" id="%3$s" target="%4$s" %6$s>%5$s</a>', $url, $class, $id, $target, $title, $attributes );
}

function acf_link_template( $link, $template = 'main', $class = '', $id = '', $attr = array(), $default = array() ) {
	if ( empty( $template ) || is_null( $template ) ) {
		$template = 'main';
	}
	$url    = ( ! empty( $link['url'] ) ? $link['url'] : '' );
	$target = ( ! empty( $link['target'] ) ? $link['target'] : '' );
	$title  = ( ! empty( $link['title'] ) ? $link['title'] : '' );
	$title  = wp_specialchars_decode( $title );
	if ( $default ) {
		if ( ! $url && ! empty( $default['url'] ) ) {
			$url = ( ! empty( $default['url'] ) ? $default['url'] : '#' );
		}
		if ( ! $title && ! empty( $default['title'] ) ) {
			$title = ( ! empty( $default['title'] ) ? $default['title'] : '' );
		}
	}
	$attributes = '';

	if ( ! empty( $attr ) ) {
		$attributes = str_replace( "=", '="', http_build_query( $attr, null, '" ', PHP_QUERY_RFC3986 ) ) . '"';
	}
	if ( empty( $title ) ) {
		return;
	}

	ob_start();
	$template_attr = [ 'link' => $link, 'class' => $class, 'id' => $id, 'attr' => $attr ];
	Theme()->get_template_part( "button/{$template}.php", $template_attr );
	$title = ob_get_clean();

	$url        = apply_filters( 'mia/acf_link_template/url', $url, $class, $id, $link );
	$target     = apply_filters( 'mia/acf_link_template/target', $target, $url, $class, $id, $link );
	$title      = apply_filters( 'mia/acf_link_template/title', $title, $url, $class, $id, $link );
	$class      = apply_filters( 'mia/acf_link_template/class', $class, $url, $id, $link );
	$id         = apply_filters( 'mia/acf_link_template/id', $id, $url, $class, $link );
	$attributes = apply_filters( 'mia/acf_link_template/attributes', $attributes, $url, $id, $class, $link );

	return sprintf( '<a href="%1$s" class="%2$s" id="%3$s" target="%4$s" %6$s>%5$s</a>', $url, $class, $id, $target, $title, $attributes );
}

function acf_link_attr( $link, $class = '', $id = '', $attr = array(), $default = array() ) {

	$url    = ( ! empty( $link['url'] ) ? $link['url'] : '' );
	$target = ( ! empty( $link['target'] ) ? $link['target'] : '' );
	$title  = ( ! empty( $link['title'] ) ? $link['title'] : '' );
	$title  = wp_specialchars_decode( $title );
	if ( $default ) {
		if ( ! $url && ! empty( $default['url'] ) ) {
			$url = ( ! empty( $default['url'] ) ? $default['url'] : '#' );
		}
		if ( ! $title && ! empty( $default['title'] ) ) {
			$title = ( ! empty( $default['title'] ) ? $default['title'] : '' );
		}
	}
	$attributes = '';

	if ( ! empty( $attr ) ) {
		$attributes = str_replace( "=", '="', http_build_query( $attr, null, '" ', PHP_QUERY_RFC3986 ) ) . '"';
	}
	$url    = apply_filters( 'mia/acf_link_attr/url', $url, $class, $id, $link );
	$target = apply_filters( 'mia/acf_link_attr/target', $target, $url, $class, $id, $link );
	$title  = apply_filters( 'mia/acf_link_attr/title', $title, $url, $class, $id, $link );
	$class  = apply_filters( 'mia/acf_link_attr/class', $class, $url, $id, $link );
	$id     = apply_filters( 'mia/acf_link_attr/id', $id, $url, $class, $link );

	return sprintf( 'href="%1$s" class="%2$s" id="%3$s" target="%4$s"', $url, $class, $id, $target );
}

function acf_style_bg_image( $image, $default = '' ) {
	$src = $default;
	if ( ! is_array( $image ) ) {
		$attachment = get_post( $image );
		$image      = array(
			'alt'   => get_post_meta( $attachment->ID, '_wp_attachment_image_alt', true ),
			'url'   => $attachment->guid,
			'title' => $attachment->post_title
		);
	}
	if ( ! empty( $image ) ) {
		$src = $image['url'];
	}
	if ( ! empty( $image ) ) {
		return "background-image: url('{$src}')";
	}

	return '';
}

function acf_video( $video, $class = '', $id = '', $attr = array() ) {
	$type = $video['mime_type'];;
	$src        = $video['url'];
	$attributes = '';

	if ( ! empty( $attr ) ) {
		$attr_ = [];
		foreach ( $attr as $key => $value ) {
			if ( is_int( $key ) ) {
				$key = $value;
			}
			$attr_[ $key ] = $value;
		}
		$attributes = str_replace( "=", '="', http_build_query( $attr_, null, '" ', PHP_QUERY_RFC3986 ) ) . '"';
	}

	return sprintf( '<video src="%1$s" class="%2$s" id="%3$s" type="%4$s" %5$s ></video>', $src, $class, $id, $type, $attributes );
}

function acf_section( $name, $data ) {
	\MIA\Theme\ACF_Constructor_Content::set( $data );
	get_template_part( "acf-sections/{$name}" );
}

function acf_get_mabye_svg( $img, $class = '' ) {
	if ( ! empty( $img ) ) {
		if ( ! is_array( $img ) ) {
			$post             = get_post( $img );
			$img              = [];
			$img['ID']        = $post->ID;
			$img['mime_type'] = $post->post_mime_type;
		}
		if ( is_array( $img ) && $img['mime_type'] == 'image/svg+xml' ) {
			$return = acf_svg_render_object( $img['ID'], $class );
		} else {
			if ( is_array( $img ) ) {
				$img = $img['ID'];
			}
			$return = acf_image( $img, $class );
		}

		return $return;
	}

	return '';
}

function acf_image( $image, $class = '', $id = '' ) {
	if ( ! is_array( $image ) ) {
		$attachment = get_post( $image );
		$image      = array(
			'alt'   => get_post_meta( $attachment->ID, '_wp_attachment_image_alt', true ),
			'url'   => $attachment->guid,
			'title' => $attachment->post_title
		);
	}
	if ( ! empty( $image ) && is_array( $class ) ) {
		$tags          = $class;
		$tags['src']   = apply_filters( 'mia_acf_image_url', $image['url'], $image );
		$tags['alt']   = $image['alt'];
		$tags['title'] = $image['title'];
		$buildTag      = buildTag( $tags );

		return "<img $buildTag />";
	}
	if ( ! empty( $image ) ) {
		$src   = apply_filters( 'mia_acf_image_url', $image['url'], $image );
		$alt   = $image['alt'];
		$title = $image['title'];

		return sprintf( '<img src="%1$s" class="%2$s" id="%3$s" alt="%4$s" title="%5$s" />', $src, $class, $id, $alt, $title );
	}

	return '';
}

function acf_image_preview( $image, $class = '', $id = '' ) {
	if ( ! empty( $image ) ) {
		$preview = get_theme_file_uri( 'static/img/preview.jpg' );
		$preview = 'data:image/png;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=';
		if ( ! is_array( $image ) ) {
			$attachment = get_post( $image );
			$image      = array(
				'alt' => get_post_meta( $attachment->ID, '_wp_attachment_image_alt', true ),
				'url' => $attachment->guid,
//			'title' => $attachment->post_title
			);
		}
		if ( ! empty( $image ) && is_array( $class ) ) {
			$tags             = $class;
			$tags['data-src'] = $image['url'];
			$tags['alt']      = $image['alt'];
			$tags['title']    = $image['title'];
//		$tags['src']      = $preview;
			$buildTag = buildTag( $tags );

			return "<img $buildTag />";
		}
		if ( ! empty( $image ) ) {
			$src = $image['url'];
			$alt = $image['alt'];

//		$title = $image['title'];

			return sprintf( '<img src="%5$s" data-src="%1$s" class="%2$s" id="%3$s" alt="%4$s"  />', $src, $class, $id, $alt, $preview );
		}
	}

	return '';
}

function _acf_image_preview( $image, $class = '', $id = '' ) {
	$preview = get_theme_file_uri( 'static/img/preview.jpg' );
	$preview = 'data:image/png;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=';
	if ( ! is_array( $image ) ) {
		$attachment = get_post( $image );
		$image      = array(
			'alt'   => get_post_meta( $attachment->ID, '_wp_attachment_image_alt', true ),
			'url'   => $attachment->guid,
			'title' => $attachment->post_title
		);
	}
	if ( ! empty( $image ) && is_array( $class ) ) {
		$tags             = $class;
		$tags['data-src'] = $image['url'];
		$tags['alt']      = $image['alt'];
		$tags['title']    = $image['title'];
		$tags['src']      = $preview;
		$buildTag         = buildTag( $tags );

		return "<img $buildTag />";
	}
	if ( ! empty( $image ) ) {
		$src   = $image['url'];
		$alt   = $image['alt'];
		$title = $image['title'];

		return sprintf( '<img src="%6$s" data-src="%1$s" class="%2$s" id="%3$s" alt="%4$s" title="%5$s" />', $src, $class, $id, $alt, $title, $preview );
	}

	return '';
}

function acf_svg_render_object( $id, $attr_class = '' ) {
	$transient = "svg_{$id}";
//	if ( $attr_class ) {
//		$transient = "svg_{$id}_new_" . sanitize_file_name( $attr_class );
//	}
	$svg_rebuild_to_object = get_transient( $transient );
	$svg_rebuild_to_object = false;

	if ( false === $svg_rebuild_to_object ) {
		$upload_dir = wp_upload_dir();
		$name       = get_post_meta( $id, '_wp_attached_file', 1 );

		$buldSVG               = file_get_contents( $upload_dir['basedir'] . '/' . $name, 1 );
		$svg_rebuild_to_object = $buldSVG;

		if ( false && $attr_class ) {
			$svg = $buldSVG;
			$dom = new DOMDocument();

			$dom->loadHTML( $svg );
			foreach ( $dom->getElementsByTagName( 'svg' ) as $element ) {
				if ( $element->hasAttribute( 'class' ) ) {
					$_class    = $element->getAttribute( 'class' );
					$_class_el = explode( " ", $_class );
					if ( ! in_array( $attr_class, $_class_el ) ) {
						$_class_el[] = $attr_class;
						$element->setAttribute( 'class', implode( " ", $_class_el ) );
					}
				} else {
					$element->setAttribute( 'class', $attr_class );
				}
			}

			$svg_rebuild_to_object = $dom->saveHTML( $dom->getElementsByTagName( 'svg' )->item( 0 ) );
		}
		set_transient( $transient, $svg_rebuild_to_object );
	}

	return $svg_rebuild_to_object . "\r\n";

}

function acf_contact_form_7( $post, $html_class = '', $html_id = '' ) {
	return do_shortcode( "[contact-form-7 id=\"{$post->ID}\" title=\"{{$post->post_title}}\" html_class=\"{$html_class}\" html_id=\"{$html_id}\"]" );
}