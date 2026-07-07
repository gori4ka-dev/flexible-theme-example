<?php

namespace MIA\Theme;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( class_exists( 'Blog' ) ) {
	class Blog {
		private $blog_page_id;

		public function __construct() {
			$this->setBlogPageId( get_option( 'page_for_posts', 0 ) );
			add_filter( 'template_include', array( &$this, 'template_include' ) );
			add_action( 'after_setup_theme', array( &$this, 'after_setup_theme' ) );
			add_action( 'comment_post', array( &$this, 'save_comment_meta_data' ) );
		}


		function save_comment_meta_data( $comment_id ) {
			add_comment_meta( $comment_id, 'rating', $_POST['website'] );
		}

		/**
		 * @param mixed $blog_page_id
		 */
		private function setBlogPageId( $blog_page_id ) {
			$this->blog_page_id = $blog_page_id;
		}

		/**
		 * @return mixed
		 */
		public function getBlogPageId() {
			return $this->blog_page_id;
		}

		function template_include( $template ) {
			if ( get_queried_object() instanceof \WP_Post ) {
				if ( get_queried_object()->ID == $this->getBlogPageId() ) {
					$templates = array(
						'page-templates/tmpl-blog.php',
						'template-page/template-blog.php',
						'archive-post.php'
					);
					if ( $template_blog = locate_template( $templates ) ) {
						$template = $template_blog;
					}
				}
			}

			return $template;
		}

		function after_setup_theme() {
			add_theme_support( 'post-thumbnails' );
		}


		function post_navigation() {
			$prev = get_previous_post_link( '%link', '<i class="fa fa-arrow-left" aria-hidden="true"></i><span class="value">Vorheriger Blogpost</span>', true );
			$next = get_next_post_link( '%link', '<span class="value">Nächster Blogpos</span><i class="fa fa-arrow-right" aria-hidden="true"></i>', true );
			$blog = get_permalink( $this->getBlogPageId() );
			?>
            <div class="page-pagination">
                <div class="left"><?php echo ! empty( $prev ) ? $prev : ''; ?></div>
                <div class="current-page">
                    <a href="<?php echo $blog; ?>">
                        <span class="value">Alle Blogposts</span>
                    </a>
                </div>
                <div class="right"><?php echo ! empty( $next ) ? $next : ''; ?></div>
            </div>
			<?php
		}

		function pagination( $pages = '', $range = 4 ) {
			$showitems = ( $range * 2 ) + 1;
			$paged     = get_query_var( 'paged' );

			if ( empty( $paged ) ) {
				$paged = 1;
			}
			if ( $pages == '' ) {
				global $wp_query;
				$pages = $wp_query->max_num_pages;
				if ( ! $pages ) {
					$pages = 1;
				}
			}

			if ( 1 != $pages ) {
				echo '<ul class="pagination">';
				if ( $paged > 1 ) {
					echo "<li class='prev'><a href='" . esc_url( get_pagenum_link( $paged - 1 ) ) . "'><i class='fa fa-angle-double-left'></i></a></li>";
				}
				for ( $i = 1; $i <= $pages; $i ++ ) {
					if ( 1 != $pages && ( ! ( $i >= $paged + $range + 1 || $i <= $paged - $range - 1 ) || $pages <= $showitems ) ) {
						echo ( $paged == $i ) ? "<li class=\"active\"><a href='" . esc_url( get_pagenum_link( $i ) ) . "'>" . esc_html( $i ) . "</a></li>" : "<li><a href='" . esc_url( get_pagenum_link( $i ) ) . "'>" . esc_html( $i ) . "</a></li>";
					}
				}

				if ( $paged < $pages ) {
					echo "<li class='next'><a href=\"" . esc_url( get_pagenum_link( $paged + 1 ) ) . "\"><i class='fa fa-angle-double-right'></i></a></li>";
				}
				echo "</ul>";
			}
		}

	}
}