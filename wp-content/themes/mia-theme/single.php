<?php get_header(); ?>
<main>
	<?php while ( have_posts() ) { ?>
		<?php the_post();
		$items[] = array();
		?>
        <section class="bold__underline">
            <h1 class="bold__underline__text"><?php the_title(); ?></h1>
            <span class="bold__underline__line"></span>
        </section>


        <section class="aktuelles__detail">
			<?php the_content(); ?>
        </section>
	<?php } ?>
</main>
<?php get_footer(); ?>
