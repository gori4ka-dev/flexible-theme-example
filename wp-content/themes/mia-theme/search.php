<?php get_header(); ?>
<?php global $wp_query;
$pagination = new \MIA\Theme\Pagination( $wp_query );
$pagination->set_paged( get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1 );
?>

    <div class="wrapper" data-section="main-header">
        <div class="main_header">
            <div class="main_title_small"><?php _e( 'Search result', 'rs2' ); ?></div>
            <div class="main_title_large"><?php printf( __( 'Search result for "%s"', 'rs2' ), get_search_query() ) ?></div>
            <div class="main_content ">
                <div class="main_text"></div>
            </div>
        </div>
    </div>
    <section class="search">
        <div class="wrapper">
			<?php while ( have_posts() ) { ?>
				<?php the_post(); ?>
				<?php
				$image       = '';
				$description = '';

				$card        = get_field( 'archive_slider_card', );
				$image       = $card['image'];
				$description = $card['description'];
				$description = Theme()->text_excerpt( $description, [ 'maxchar' => 150 ] );
				if ( empty( $image ) && has_post_thumbnail() ) {
//					$image = get_post_thumbnail_id();
				}
				if ( empty( $description ) && get_the_content() ) {
					$description = Theme()->text_excerpt( get_the_content(), [ 'maxchar' => 150 ] );
				}


				?>
                <div class="search__item">
					<?php if ( ! empty( $image ) ) { ?>
                        <div class="search__img-holder"><?php echo acf_image( $image ); ?></div>
					<?php } ?>

                    <div class="search__info"><span class="search__subtitle"><?php the_title(); ?></span>
                        <p class="search__text"><?php echo $description; ?></p>
                        <a class="button button_1" style="padding: 10px;"
                           href="<?php echo get_permalink(); ?>"><?php _e( 'Read more', 'rs2' ); ?></a>
                    </div>
                </div>
			<?php } ?>
            <div class="pagination">
				<?php $pagination->render(); ?>
            </div>
        </div>
    </section>
<?php get_footer(); ?>