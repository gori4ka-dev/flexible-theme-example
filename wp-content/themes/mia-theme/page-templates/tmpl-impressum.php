<?php
/*
 * Template Name: Impressum
 */
?>
<?php get_header(); ?>
<main id="main" class="main">
	<?php while ( have_posts() ) { ?>
		<?php the_post(); ?>
		<?php
		$banner_show = get_field( 'banner_show' );
		if ( $banner_show ) {
			$banner = get_field( 'banner' );
			\MIA\Theme\acf_get_constructor_section( 'banner', $banner );
		} ?>
        <!-- WYSIWYG -->
        <div class="section section_pt-0">
            <div class="container">
                <div class="section__main">
                    <div class="art">
                        <div class="row">
                            <div class="col col_12 col_tab-12">
                                <div class="art__wysiwyg wwysiwyg">
									<?php the_content(); ?>
                                    <br>
                                    <br>
                                    <p>Konzeption und <a href="https://www.chris-hortsch.de/" target="_blank"
                                                         rel="nofollow noopener">Webdesign Berlin</a> von Chris Hortsch
                                        und <a href="https://chris-andfriends.de/" target="_blank"
                                               rel="nofollow noopener">Webdesign Agentur Chris and Friends</a></p>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
	<?php } ?>
</main>
<?php get_footer(); ?>




