<?php

/**
 * Return theme url for image
 *
 * @return string $url
 * @example return /wp-content/themes/umzugsgenie-theme/images/logo.png
 *
 * @var string $file_name
 * @var string $echo
 *
 * @example usage image_url('logo.phg');
 */
if ( ! function_exists( 'image_url' ) ) {
	function image_url( $file_name, $echo = false ) {
		$url  = THEMROOT . '/static/images/' . $file_name;
		$path = get_template_directory() . '/static/images/' . $file_name;
		if ( ! file_exists( $path ) ) {
			return false;
		}

		if ( ! $echo ) {
			return $url;
		}
		echo $url;
	}
}
if ( ! function_exists( 'image_url__' ) ) {
	function image_url__( $file_name ) {
		if ( is_array( $file_name ) ) {
			$file_name = current( $file_name );
		}

		return image_url( $file_name, 0 );
	}
}
if ( ! function_exists( 'image_url_e' ) ) {
	function image_url_e( $file_name ) {
		image_url( $file_name, 1 );
	}
}
if ( ! function_exists( 'image_url_content__' ) ) {
	function image_url_content__( $file_name ) {
		if ( is_array( $file_name ) ) {
			$file_name = current( $file_name );
		}

		return image_url( 'content/' . $file_name, 0 );
	}
}
if ( ! function_exists( 'image_url_content_e' ) ) {
	function image_url_content_e( $file_name ) {
		image_url( 'content/' . $file_name, 1 );
	}
}

/**
 * Return theme url for video
 *
 * @return string $url
 * @example return return /wp-content/themes/umzugsgenie-theme/video/daisy-stock-h264-video.mp4
 *
 * @var string $file_name
 * @example usage video_url('daisy-stock-h264-video.mp4');
 */
if ( ! function_exists( 'video_url' ) ) {
	function video_url( $file_name, $echo = false ) {
		$url  = THEMROOT . '/assets/video/' . $file_name;
		$path = get_template_directory() . '/assets/video/' . $file_name;
		if ( ! file_exists( $path ) ) {
			return false;
		}

		if ( ! $echo ) {
			return $url;
		}
		echo $url;
	}
}

/**
 * Phone URL
 *
 * @param string $phone_number , ex: (555) 123-4568
 *
 * @return string $phone_url, ex: tel:5551234568
 */
if ( ! function_exists( 'esc_phone_url' ) ) {
	function esc_phone_url( $number = false ) {
		$number = preg_replace( "/[^\d\+]/", "", $number );
		$number = str_replace( '490', '49', $number );

		return esc_url( 'tel:' . $number );
	}
}
if ( ! function_exists( 'phone_url' ) ) {
	function phone_url( $number = false, $attr = array() ) {
		$esc_phone_url = esc_phone_url( $number );
		$atts          = '';
		if ( ! empty( $attr ) ) {
			foreach ( $attr as $attr => $value ) {
				$atts .= " $attr='$value'";
			}
		}

		return "<a href='{$esc_phone_url}' {$atts}>$number</a>";
	}
}

/**
 * Fax URL
 *
 * @param string $fax_url , ex: (555) 123-4568
 *
 * @return string $fax_url, ex: fax:5551234568
 */
if ( ! function_exists( 'esc_fax_url' ) ) {
	function esc_fax_url( $number = false ) {
		$number = preg_replace( "/[^\d]/", "", $number );

		return esc_url( 'fax:' . $number );
	}
}
if ( ! function_exists( 'fax_url' ) ) {
	function fax_url( $number, $attr = array() ) {
		$esc_fax_url = esc_fax_url( $number );
		$atts        = '';
		if ( ! empty( $attr ) ) {
			foreach ( $attr as $attr => $value ) {
				$atts .= " $attr='$value'";
			}
		}

		return "<a href='{$esc_fax_url}' {$atts}>$number</a>";
	}
}

/**
 * @param $text
 */
if ( ! function_exists( 'esc_int' ) ) {
	function esc_int( $text = '' ) {
		$int = preg_replace( "/[^\d]/", "", $text );

		return (int) $int;
	}
}

/**
 * Email URL
 *
 * @param string $email
 *
 * @return string
 */
if ( ! function_exists( 'email_url' ) ) {
	function email_url( $email = false, $attr = array() ) {
		$email = sanitize_email( $email );
		$email = antispambot( $email );
		$atts  = '';
		if ( ! empty( $attr ) ) {
			foreach ( $attr as $attr => $value ) {
				$atts .= " $attr='$value'";
			}
		}
		$link = "<a href=\"mailto: {$email}\" {$atts}>{$email}</a>";

		return $link;
	}
}
if ( ! function_exists( 'esc_email_url' ) ) {
	function esc_email_url( $email ) {
		$email = sanitize_email( $email );
		$email = antispambot( $email );

		return esc_url( 'mailto:' . $email );
	}
}
if ( ! function_exists( 'string_sanitize' ) ) {
	function string_sanitize( $input ) {

		$chars_table = array(
			// Cyrillic alphabet
			'/А/' => 'a',
			'/Б/' => 'b',
			'/В/' => 'v',
			'/Г/' => 'g',
			'/Д/' => 'd',
			'/а/' => 'a',
			'/б/' => 'b',
			'/в/' => 'v',
			'/г/' => 'g',
			'/д/' => 'd',
			'/Е/' => 'e',
			'/Ж/' => 'zh',
			'/З/' => 'z',
			'/И/' => 'i',
			'/Й/' => 'j',
			'/е/' => 'e',
			'/ж/' => 'zh',
			'/з/' => 'z',
			'/и/' => 'i',
			'/й/' => 'j',
			'/К/' => 'k',
			'/Л/' => 'l',
			'/М/' => 'm',
			'/Н/' => 'n',
			'/О/' => 'o',
			'/к/' => 'k',
			'/л/' => 'l',
			'/м/' => 'm',
			'/н/' => 'n',
			'/о/' => 'o',
			'/П/' => 'p',
			'/Р/' => 'r',
			'/С/' => 's',
			'/Т/' => 't',
			'/У/' => 'u',
			'/п/' => 'p',
			'/р/' => 'r',
			'/с/' => 's',
			'/т/' => 't',
			'/у/' => 'u',
			'/Ф/' => 'f',
			'/Х/' => 'h',
			'/Ц/' => 'c',
			'/Ч/' => 'ch',
			'/Ш/' => 'sh',
			'/ф/' => 'f',
			'/х/' => 'h',
			'/ц/' => 'c',
			'/ч/' => 'ch',
			'/ш/' => 'sh',
			'/Щ/' => 'shch',
			'/Ь/' => '',
			'/Ю/' => 'ju',
			'/Я/' => 'ja',
			'/щ/' => 'shch',
			'/ь/' => '',
			'/ю/' => 'ju',
			'/я/' => 'ja',
			// Ukrainian
			'/Ґ/' => 'g',
			'/Є/' => 'ye',
			'/І/' => 'i',
			'/Ї/' => 'yi',
			'/ґ/' => 'g',
			'/є/' => 'ye',
			'/і/' => 'i',
			'/ї/' => 'yi',
			// Russian
			'/Ё/' => 'yo',
			'/Ы/' => 'y',
			'/Ъ/' => '',
			'/Э/' => 'e',
			'/ё/' => 'yo',
			'/ы/' => 'y',
			'/ъ/' => '',
			'/э/' => 'e',
			// Belorussian
			'/Ў/' => 'u',
			'/ў/' => 'u',
			// German
			'/Ä/' => 'ae',
			'/Ö/' => 'oe',
			'/Ü/' => 'ue',
			'/ß/' => 'ss',
			'/ä/' => 'ae',
			'/ö/' => 'oe',
			'/ü/' => 'ue',
			// Polish
			'/Ą/' => 'a',
			'/Ć/' => 'c',
			'/Ę/' => 'e',
			'/Ł/' => 'l',
			'/Ń/' => 'n',
			'/ą/' => 'a',
			'/ć/' => 'c',
			'/ę/' => 'e',
			'/ł/' => 'l',
			'/ń/' => 'n',
			'/Ó/' => 'o',
			'/Ś/' => 's',
			'/Ź/' => 'z',
			'/Ż/' => 'z',
			'/ó/' => 'o',
			'/ś/' => 's',
			'/ź/' => 'z',
			'/ż/' => 'z',
			// Hungarian
			'/Ő/' => 'o',
			'/Ű/' => 'u',
			'/ő/' => 'o',
			'/ű/' => 'u',
			// Czech
			'/Ě/' => 'e',
			'/Š/' => 's',
			'/Č/' => 'c',
			'/Ř/' => 'r',
			'/Ž/' => 'z',
			'/ě/' => 'e',
			'/š/' => 's',
			'/č/' => 'c',
			'/ř/' => 'r',
			'/ž/' => 'z',
			'/Ý/' => 'y',
			'/Á/' => 'a',
			'/É/' => 'e',
			'/Ď/' => 'd',
			'/Ť/' => 't',
			'/ý/' => 'y',
			'/á/' => 'a',
			'/é/' => 'e',
			'/ď/' => 'd',
			'/ť/' => 't',
			'/Ň/' => 'n',
			'/Ú/' => 'u',
			'/Ů/' => 'u',
			'/ň/' => 'n',
			'/ú/' => 'u',
			'/ů/' => 'u',
			// Latvian
			'/Ā/' => 'aa',
			'/Ē/' => 'ee',
			'/Ū/' => 'uu',
			'/Ī/' => 'ii',
			'/ā/' => 'aa',
			'/ē/' => 'ee',
			'/ū/' => 'uu',
			'/ī/' => 'ii',
			'/Ō/' => 'o',
			'/Ŗ/' => 'r',
			'/Ģ/' => 'g',
			'/ō/' => 'o',
			'/ŗ/' => 'r',
			'/ģ/' => 'g',
			'/Ķ/' => 'k',
			'/Ļ/' => 'l',
			'/ķ/' => 'k',
			'/ļ/' => 'l',
			'/Ņ/' => 'n',
			'/ņ/' => 'n',
			// Greek alphabet & modern polytonic characters
			'/Α/' => 'a',
			'/Β/' => 'v',
			'/Γ/' => 'g',
			'/Δ/' => 'd',
			'/Ε/' => 'e',
			'/α/' => 'a',
			'/β/' => 'v',
			'/γ/' => 'g',
			'/δ/' => 'd',
			'/ε/' => 'e',
			'/Ζ/' => 'z',
			'/Η/' => 'i',
			'/Θ/' => 'th',
			'/Ι/' => 'i',
			'/Κ/' => 'k',
			'/ζ/' => 'z',
			'/η/' => 'i',
			'/θ/' => 'th',
			'/ι/' => 'i',
			'/κ/' => 'k',
			'/Λ/' => 'l',
			'/Μ/' => 'm',
			'/Ν/' => 'n',
			'/Ξ/' => 'x',
			'/Ο/' => 'o',
			'/λ/' => 'l',
			'/μ/' => 'm',
			'/ν/' => 'n',
			'/ξ/' => 'x',
			'/ο/' => 'o',
			'/Π/' => 'p',
			'/Ρ/' => 'r',
			'/Σ/' => 's',
			'/Τ/' => 't',
			'/Υ/' => 'y',
			'/π/' => 'p',
			'/ρ/' => 'r',
			'/σ/' => 's',
			'/τ/' => 't',
			'/υ/' => 'y',
			'/Φ/' => 'f',
			'/Χ/' => 'ch',
			'/Ψ/' => 'ps',
			'/Ω/' => 'o',
			'/Ά/' => 'a',
			'/φ/' => 'f',
			'/χ/' => 'ch',
			'/ψ/' => 'ps',
			'/ω/' => 'o',
			'/ά/' => 'a',
			'/Έ/' => 'e',
			'/Ή/' => 'i',
			'/Ί/' => 'i',
			'/Ό/' => 'o',
			'/Ύ/' => 'y',
			'/έ/' => 'e',
			'/ή/' => 'i',
			'/ί/' => 'i',
			'/ό/' => 'o',
			'/ύ/' => 'y',
			'/Ώ/' => 'o',
			'/Ϊ/' => 'i',
			'/Ϋ/' => 'y',
			'/ώ/' => 'o',
			'/ς/' => 's',
			'/ΐ/' => 'i',
			'/ϊ/' => 'i',
			'/ϋ/' => 'y',
			'/ΰ/' => 'y',
			// Extra chars (http://www.atm.ox.ac.uk/user/iwi/charmap.html)
			'/À/' => 'a',
			'/Á/' => 'a',
			'/Â/' => 'a',
			'/Ã/' => 'a',
			'/Å/' => 'a',
			'/à/' => 'a',
			'/á/' => 'a',
			'/â/' => 'a',
			'/ã/' => 'a',
			'/å/' => 'a',
			'/Æ/' => 'ae',
			'/Ç/' => 'c',
			'/È/' => 'e',
			'/É/' => 'e',
			'/Ê/' => 'e',
			'/æ/' => 'ae',
			'/ç/' => 'c',
			'/è/' => 'e',
			'/é/' => 'e',
			'/ê/' => 'e',
			'/Ë/' => 'e',
			'/Ì/' => 'i',
			'/Í/' => 'i',
			'/Î/' => 'i',
			'/Ï/' => 'i',
			'/ë/' => 'e',
			'/ì/' => 'i',
			'/í/' => 'i',
			'/î/' => 'i',
			'/ï/' => 'i',
			'/Ð/' => 'd',
			'/Ñ/' => 'n',
			'/Ò/' => 'o',
			'/Ô/' => 'o',
			'/Õ/' => 'o',
			'/ð/' => 'd',
			'/ñ/' => 'n',
			'/ò/' => 'o',
			'/ô/' => 'o',
			'/õ/' => 'o',
			'/×/' => 'x',
			'/Ø/' => 'o',
			'/Ù/' => 'u',
			'/Ú/' => 'u',
			'/Û/' => 'u',
			'/×/' => 'x',
			'/ø/' => 'o',
			'/ù/' => 'u',
			'/ú/' => 'u',
			'/û/' => 'u',
			'/Þ/' => 'p',
			'/Ÿ/' => 'y',
			'/þ/' => 'p',
			'/ÿ/' => 'y',
			// Other
			'/№/' => '',
			'/“/' => '',
			'/”/' => '',
			'/«/' => '',
			'/»/' => '',
			'/„/' => '',
			'/@/' => '',
			'/%/' => '',
			'/‘/' => '',
			'/’/' => '',
			'/`/' => '',
			'/´/' => '',
			'/º/' => 'o',
			'/ª/' => 'a',
		);

		// override some chars for some languages
		$locale = get_locale();
		switch ( $locale ) {
			case 'uk_UA': // Ukrainian
			case 'uk_ua':
			case 'uk':
				$chars_table_ext = array(
					'/Г/' => 'h',
					'/г/' => 'h',
					'/И/' => 'y',
					'/и/' => 'y'
				);
				$chars_table     = array_merge( $chars_table, $chars_table_ext );
				break;
			case 'sv_SE': // Swedish
			case 'sv_se':
			case 'fi': // Finnish
				$chars_table_ext = array(
					'/Å/' => 'a',
					'/å/' => 'a',
					'/Ä/' => 'a',
					'/ä/' => 'a',
					'/Ö/' => 'o',
					'/ö/' => 'o'
				);
				$chars_table     = array_merge( $chars_table, $chars_table_ext );
				break;
			case 'bg_BG': // Bulgarian
			case 'bg_bg':
				$chars_table_ext = array(
					'/Щ/' => 'sht',
					'/щ/' => 'sht',
					'/Ъ/' => 'a',
					'/ъ/' => 'a'
				);
				$chars_table     = array_merge( $chars_table, $chars_table_ext );
				break;
			case 'lv_LV': // Latvian
			case 'lv_lv':
			case 'lv':
				$chars_table_ext = array(
					'/Š/' => 'sh',
					'/š/' => 'sh',
					'/Ž/' => 'zh',
					'/ž/' => 'zh',
					'/Č/' => 'ch',
					'/č/' => 'ch'
				);
				$chars_table     = array_merge( $chars_table, $chars_table_ext );
				break;
			case 'et': // Estonian
				$chars_table_ext = array(
					'/Ä/' => 'a',
					'/ä/' => 'a',
					'/Ö/' => 'o',
					'/ö/' => 'o',
					'/Ü/' => 'u',
					'/ü/' => 'u'
				);
				$chars_table     = array_merge( $chars_table, $chars_table_ext );
				break;
		}

		$friendly_filename = preg_replace( array_keys( $chars_table ), array_values( $chars_table ), $input ); // replace original chars in filename with friendly chars
		$friendly_filename = mb_strtolower( $friendly_filename );          // В нижний регистр
		$friendly_filename = trim( preg_replace( '~[^-a-z0-9_]+~u', '-', $friendly_filename ), "-" );
		$friendly_filename = str_replace( array( '--', '---', '----' ), '-', $friendly_filename );

		return $friendly_filename;
	}
}
if ( ! function_exists( 'svg_render_object' ) ) {
	function svg_render_object( $id ) {
		$upload_dir = wp_upload_dir();
		$name       = get_post_meta( $id, '_wp_attached_file', 1 );

		return file_get_contents( $upload_dir['basedir'] . '/' . $name, 1 );
	}
}
if ( ! function_exists( 'get_logo_img' ) ) {
	function get_logo_img() {
		$custom_logo_id  = get_theme_mod( 'custom_logo' );
		$custom_logo_url = wp_get_attachment_image_url( $custom_logo_id, 'full' );
		$logo            = '<img src="' . esc_url( $custom_logo_url ) . '" alt="">';

		return $logo;
	}
}
if ( ! function_exists( 'get_logo_url' ) ) {
	function get_logo_url() {
		$custom_logo_id  = get_theme_mod( 'custom_logo' );
		$custom_logo_url = wp_get_attachment_image_url( $custom_logo_id, 'full' );

		return esc_url( $custom_logo_url );
	}
}
if ( ! function_exists( 'get_post_primary_category' ) ) {
	function get_post_primary_category( $post_id, $term = 'category', $return_all_categories = false ) {
		$return = '';

		$terms = get_the_terms( $post_id, $term );
		if ( $terms ) {
			$primary_term_id = get_post_meta( $post_id, '_primary_term_category', true );
			if ( ! empty( $primary_term_id ) ) {
				foreach ( $terms as $term ) {
					if ( $term->term_id == $primary_term_id ) {
						$return = $term;
						break;
					}
				}
			}
			if ( empty( $return ) ) {
				$return = current( $terms );
			}
		}

		return $return;
	}
}
if ( ! function_exists( 'is_not_empty_any_var' ) ) {
	function is_not_empty_any_var( $variables = array() ) {
		if ( is_array( $variables ) && ! empty( $variables ) ) {
			foreach ( $variables as $variable ) {
				if ( ! empty( $variable ) ) {
					return true;
				}
			}
		}

		return false;
	}
}
if ( ! function_exists( 'is_external_url' ) ) {
	function is_external_url( $url, $internalHostName = null ) {
		$components       = parse_url( $url );
		$internalHostName = ( $internalHostName == null ) ? $_SERVER['HTTP_HOST'] : $internalHostName;
		if ( empty( $components['host'] ) ) {
			return false;
		}
		// url host looks exactly like the local host
		if ( strcasecmp( $components['host'], $internalHostName ) === 0 ) {
			return false;
		}

		$isNotSubdomain = strrpos( strtolower( $components['host'] ), '.' . $internalHostName ) !== strlen( $components['host'] ) - strlen( '.' . $internalHostName );

		return $isNotSubdomain;
	}
}
if ( ! function_exists( 'validate_phone_number' ) ) {
	function validate_phone_number( $phone ) {
		$filtered_phone_number = filter_var( $phone, FILTER_SANITIZE_NUMBER_INT );
		$phone_to_check        = str_replace( "-", "", $filtered_phone_number );
		if ( strlen( $phone_to_check ) < 10 || strlen( $phone_to_check ) > 14 ) {
			return false;
		} else {
			return true;
		}
	}
}
if ( ! function_exists( 'validate_email' ) ) {
	function validate_email( $email ) {
		if ( filter_var( $email, FILTER_VALIDATE_EMAIL ) ) {
			return true;
		}

		return false;
	}
}
if ( ! function_exists( 'validate_domain_name' ) ) {
	function validate_domain_name( $domain_name ) {
		return ( preg_match( "/^([a-z\d](-*[a-z\d])*)(\.([a-z\d](-*[a-z\d])*))*$/i", $domain_name ) //valid chars check
		         && preg_match( "/^.{1,253}$/", $domain_name ) //overall length check
		         && preg_match( "/^[^\.]{1,63}(\.[^\.]{1,63})*$/", $domain_name ) ); //length of each label
	}
}
if ( ! function_exists( 'replace_links' ) ) {
	function replace_links( $text ) {
		$text = preg_replace( '#(script|about|applet|activex|chrome):#is', "\\1:", $text );

		$ret = ' ' . $text;

		// Replace Links with http://
		$ret = preg_replace( "#(^|[\n ])([\w]+?://[\w\#$%&~/.\-;:=,?@\[\]+]*)#is", "\\1<a href=\"\\2\" target=\"_blank\" rel=\"nofollow\">\\2</a>", $ret );

		// Replace Links without http://
		$ret = preg_replace( "#(^|[\n ])((www|ftp)\.[\w\#$%&~/.\-;:=,?@\[\]+]*)#is", "\\1<a href=\"http://\\2\" target=\"_blank\" rel=\"nofollow\">\\2</a>", $ret );

		// Replace Email Addresses
		$ret = preg_replace( "#(^|[\n ])([a-z0-9&\-_.]+?)@([\w\-]+\.([\w\-\.]+\.)*[\w]+)#i", "\\1<a href=\"mailto:\\2@\\3\">\\2@\\3</a>", $ret );
		$ret = substr( $ret, 1 );

		return $ret;
	}
}
if ( ! function_exists( 'is_text_type' ) ) {
	function is_text_type( $text ) {
		if ( validate_email( $text ) ) {
			return 'email';
		}
		if ( validate_phone_number( $text ) ) {
			return 'phone';
		}
		if ( validate_domain_name( $text ) ) {
			return 'domain';
		}

		return 'text';
	}
}
if ( ! function_exists( 'time_date_parts' ) ) {
	function time_date_parts( $time ) {
		if ( ! preg_match( "/^\d+$/", $time ) ) {
			$time = strtotime( $time );
		}
		$parts = array( 'd', 'D', 'j', 'L', 'N', 'S', 'w', 'z', 'W', 'F', 'm', 'M', 'n', 't', 'L', 'Y' );
		$date  = wp_date( implode( '/', $parts ), $time );
		$pasre = explode( '/', $date );

		return array_combine( $parts, $pasre );
	}
}
if ( ! function_exists( 'buildTag' ) ) {
	function buildTag( $array ) {
		$tag = '';
		foreach ( $array as $key => $value ) {
			$tag .= $key . '="' . htmlspecialchars( $value ) . '" ';
		}

		return $tag;
	}
}

add_shortcode( 'image_url', 'image_url__' );
add_shortcode( 'image_url_content', 'image_url_content__' );

if ( ! function_exists( 'css_array_inline' ) ) {
	function css_array_inline( $rules ) {
		$css = '';
		foreach ( $rules as $key => $value ) {
			$css .= "$key: $value;";
		}

		return $css;
	}
}
if ( ! function_exists( 'ConverNumberToRoman' ) ) {
	function ConverNumberToRoman( $num ) {
		$n   = intval( $num );
		$res = '';

		//array of roman numbers
		$romanNumber_Array = array(
			'M'  => 1000,
			'CM' => 900,
			'D'  => 500,
			'CD' => 400,
			'C'  => 100,
			'XC' => 90,
			'L'  => 50,
			'XL' => 40,
			'X'  => 10,
			'IX' => 9,
			'V'  => 5,
			'IV' => 4,
			'I'  => 1
		);

		foreach ( $romanNumber_Array as $roman => $number ) {
			//divide to get  matches
			$matches = intval( $n / $number );

			//assign the roman char * $matches
			$res .= str_repeat( $roman, $matches );

			//substract from the number
			$n = $n % $number;
		}

		// return the result
		return $res;
	}
}
if ( ! function_exists( 'ConvertNumberToAlphabet' ) ) {
	function ConvertNumberToAlphabet( $num ) {
		$alphabet = range( 'A', 'Z' );

		return $alphabet[ $num - 1 ];
	}
}
if ( ! function_exists( 'number_format_short' ) ) {
	/**
	 * @param $n
	 *
	 * @return string
	 * Use to convert large positive numbers in to short form like 1K+, 100K+, 199K+, 1M+, 10M+, 1B+ etc
	 */
	function number_format_short( $n, $precision = 1 ) {
		if ( $n < 900 ) {
			// 0 - 900
			$n_format = number_format( $n, $precision );
			$suffix   = '';
		} else if ( $n < 900000 ) {
			// 0.9k-850k
			$n_format = number_format( $n / 1000, $precision );
			$suffix   = 'K';
		} else if ( $n < 900000000 ) {
			// 0.9m-850m
			$n_format = number_format( $n / 1000000, $precision );
			$suffix   = 'M';
		} else if ( $n < 900000000000 ) {
			// 0.9b-850b
			$n_format = number_format( $n / 1000000000, $precision );
			$suffix   = 'B';
		} else {
			// 0.9t+
			$n_format = number_format( $n / 1000000000000, $precision );
			$suffix   = 'T';
		}

		// Remove unecessary zeroes after decimal. "1.0" -> "1"; "1.00" -> "1"
		// Intentionally does not affect partials, eg "1.50" -> "1.50"
		if ( $precision > 0 ) {
			$dotzero  = '.' . str_repeat( '0', $precision );
			$n_format = str_replace( $dotzero, '', $n_format );
		}

		return $n_format . $suffix;
	}
}

function determineVideoUrlType( $url ) {


	$yt_rx             = '/^((?:https?:)?\/\/)?((?:www|m)\.)?((?:youtube\.com|youtu.be))(\/(?:[\w\-]+\?v=|embed\/|v\/)?)([\w\-]+)(\S+)?$/';
	$has_match_youtube = preg_match( $yt_rx, $url, $yt_matches );


	$vm_rx           = '/(https?:\/\/)?(www\.)?(player\.)?vimeo\.com\/([a-z]*\/)*([‌​0-9]{6,11})[?]?.*/';
	$has_match_vimeo = preg_match( $vm_rx, $url, $vm_matches );


	//Then we want the video id which is:
	if ( $has_match_youtube ) {
		$video_id = $yt_matches[5];
		$type     = 'youtube';
	} elseif ( $has_match_vimeo ) {
		$video_id = $vm_matches[5];
		$type     = 'vimeo';
	} else {
		$video_id = 0;
		$type     = 'none';
	}


	$data['video_id']   = $video_id;
	$data['video_type'] = $type;

	return $data;

}

function is_video_url_youtube( $url ) {
	$type = determineVideoUrlType( $url );
	if ( $type['video_type'] == 'youtube' ) {
		return true;
	}

	return false;
}

function is_video_url_vimeo( $url ) {
	$type = determineVideoUrlType( $url );
	if ( $type['video_type'] == 'vimeo' ) {
		return true;
	}

	return false;
}

function get_simple_embed_url( $main_link ) {

	// Youtube
	$re    = '@https?://(www.)?youtube.com/watch\?v=([^&]+)@';
	$subst = 'https://www.youtube.com/embed/$2?feature=oembed';

	$link = preg_replace( $re, $subst, $main_link, 1 );

	// Vimeo
	$re    = '@https?://(www.)?vimeo.com/([^/]+)@';
	$subst = 'https://player.vimeo.com/video/$2';

	$link = preg_replace( $re, $subst, $link, 1 );


	return apply_filters( 'get_simple_oembed_url', esc_url( $link ), $main_link );
}
