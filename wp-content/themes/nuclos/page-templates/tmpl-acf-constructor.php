<?php
/*
 * Template Name: ACF: Constructor
 * Template Post Type: post,page
 */
?>
<?php get_header('acf-constructor'); ?>
<main class="layout__main">
    <?php while (have_posts()) { ?>
        <?php the_post(); ?>
        <?php MIA\Theme\acf_constructor_the_content(); ?>
    <?php } ?>
</main>
<?php get_footer('acf-constructor'); ?>

