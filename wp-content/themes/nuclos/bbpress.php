<?php get_header('bbpress'); ?>
<main class="layout__main">
    <?php while (have_posts()) { ?>
        <?php the_post(); ?>
        <!-- // POST -->
        <div class="layout__section section">
            <div class="section__main">
                <div class="container ">
                    <?php the_content(); ?>
                </div>
            </div>
        </div>
    <?php } ?>
</main>
<?php get_footer('bbpress'); ?>
