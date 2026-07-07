<?php
/*
 * Template Name: Impressum
 */
?>
<?php get_header(); ?>
<?php while ( have_posts() ) { ?>
	<?php the_post(); ?>
    <main role="main" class="content">
        <section class="p__underline--karriere">
            <style>
                .p__underline__text.remove-line::after{
                    display: none;
                }
            </style>
            <div class="p__underline__text remove-line"><?php the_content(); ?>
            <br>
            <br>
                <p>Konzeption und <a href="https://www.chris-hortsch.de/" target="_blank" rel="nofollow noopener">Webdesign Berlin</a> von Chris Hortsch und <a href="https://chris-andfriends.de/" target="_blank" rel="nofollow noopener">Webdesign Agentur Chris and Friends</a></p>
            </div>
        </section>
    </main>
<?php } ?>
<?php get_footer(); ?>



