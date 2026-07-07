<?php

namespace MIA\Theme;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Post' ) ) {

	class Post {
		public function __construct() {
		}
	}
}