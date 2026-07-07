<?php get_header('acf-constructor'); ?>
<main class="layout__main">
    <?php while (have_posts()) { ?>
        <?php the_post(); ?>
        <!-- // POST -->
        <div class="layout__section section">
            <div class="section__main">
                <div class="container container_second">
                    <div class="post">
                        <div class="wysiwyg">
                            <?php the_content(); ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php if (is_single()) { ?>
                <?php if ($download = get_field('download_der_pressemitteilung', get_the_ID())) { ?>
                    <div class="section__action justify-left">
                        <div class="container container_second">
                            <a class="btn btn_revert" href="<?php echo $download['url'] ?>"
                               download="<?php echo $download['filename'] ?>">
                                <?php echo sprite(['class' => 'btn__ico btn__ico_second', 'id' => 'pdf']) ?>
                                <span class="btn__text">Download der Pressemitteilung</span>
                            </a>
                        </div>
                    </div>
                <?php } ?>
            <?php } ?>
        </div>
    <?php } ?>
</main>
<?php get_footer('acf-constructor'); ?>
