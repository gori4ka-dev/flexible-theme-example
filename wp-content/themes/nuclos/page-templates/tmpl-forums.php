<?php
/*
 * Template Name: Forums
 */
?>
<?php get_header('acf-constructor'); ?>
<main class="layout__main">
    <?php while (have_posts()) { ?>
        <?php the_post(); ?>
        <!-- // POST -->
        <div class="layout__section section">
            <div class="section__main">
                <div class="container">
                    <div class="post">
                        <?php the_content(); ?>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
</main>
<?php get_footer('acf-constructor'); ?>
