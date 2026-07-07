<?php
/*
 * Template Name: ACF: Constructor
 * Template Post Type: post,page
 */

?>
<?php get_header( 'acf-constructor' ); ?>
<?php while ( have_posts() ) { ?>
	<?php the_post(); ?>
    <main id="main" class="main">
        <div class="layout">
            <!-- // layout__content -->
            <div class="layout__content">
				<?php MIA\Theme\acf_constructor_the_content(); ?>
            </div>
        </div>
    </main><!-- //middle -->
<?php } ?>
<?php get_footer( 'acf-constructor' ); ?>