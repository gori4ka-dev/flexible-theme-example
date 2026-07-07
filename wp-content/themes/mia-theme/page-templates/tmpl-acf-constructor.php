<?php
/*
 * Template Name: ACF: Constructor
 */
?>
<?php get_header( 'acf-constructor' ); ?>
<?php while ( have_posts() ) { ?>
	<?php the_post(); ?>
    <main>
		<?php MIA\Theme\acf_constructor_the_content(); ?>
    </main>
<?php } ?>
<?php get_footer( 'acf-constructor' ); ?>
