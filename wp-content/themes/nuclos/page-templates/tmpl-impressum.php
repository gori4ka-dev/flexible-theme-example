<?php
/*
 * Template Name: Impressum
 */
?>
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
                            <br>
                            <br>
                            <p>Konzeption und <a href="https://www.chris-hortsch.de/" target="_blank" rel="noopener">Webdesign Berlin</a> von Chris Hortsch und <a href="https://webdesign-agentur.de/" target="_blank" rel="noopener">Webdesign Agentur </a> Chris and Friends</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    <?php } ?>
</main>
<?php get_footer('acf-constructor'); ?>


