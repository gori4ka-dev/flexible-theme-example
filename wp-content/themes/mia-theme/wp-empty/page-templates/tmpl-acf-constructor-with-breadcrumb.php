<?php
/*
 * Template Name: ACF: Constructor with Breadcrumb
 * Template Post Type: post,page
 */

?>
<?php get_header( 'acf-constructor' ); ?>
<?php while ( have_posts() ) { ?>
	<?php the_post();
	$header_title    = get_field( 'header_title' );
	$header_subtitle = get_field( 'header_subtitle' );
	$title           = $header_title ? $header_title : get_the_title();
	$subtitle        = $header_subtitle ? $header_subtitle : '';
	?>

    <main id="main" class="main">
        <div class="layout">
            <!-- // layout__header -->
            <header class="layout__header header">
                <div class="header__media header__media_main">
                    <svg class="ico" xmlns="http://www.w3.org/2000/svg" width="320" height="192" viewBox="0 0 320 192">
                        <rect id="Прямоугольник_50" data-name="Прямоугольник 50" width="64" height="64"
                              transform="translate(256 32)" fill="#df0029"/>
                        <rect id="Прямоугольник_54" data-name="Прямоугольник 54" width="64" height="64"
                              transform="translate(0 96)" fill="#df0029"/>
                        <rect id="Прямоугольник_51" data-name="Прямоугольник 51" width="32" height="32"
                              transform="translate(224)" fill="#df0029"/>
                        <rect id="Прямоугольник_53" data-name="Прямоугольник 53" width="32" height="32"
                              transform="translate(64 160)" fill="#df0029"/>
                        <rect id="Прямоугольник_52" data-name="Прямоугольник 52" width="128" height="128"
                              transform="translate(96 32)" fill="#df0029"/>
                    </svg>
                </div>
                <div class="container">
                    <h1 class="header__title"><?php echo $title; ?></h1>
                    <h4 class="header__subtitle"><?php echo $subtitle; ?></h4>
                </div>
                <div class="header__media header__media_secondary">
                    <svg class="ico" xmlns="http://www.w3.org/2000/svg" width="96" height="96" viewBox="0 0 96 96">
                        <rect id="Прямоугольник_50" data-name="Прямоугольник 50" width="64" height="64"
                              transform="translate(32 32)" fill="#df0029"/>
                        <rect id="Прямоугольник_51" data-name="Прямоугольник 51" width="32" height="32" fill="#df0029"/>
                    </svg>
                </div>
            </header>
            <!-- // layout__breadcrumb -->
			<?php Theme()->breadcrumb()->render(); ?>
            <!-- // layout__content -->
            <div class="layout__content">
				<?php MIA\Theme\acf_constructor_the_content(); ?>
            </div>
        </div>
    </main><!-- //middle -->
<?php } ?>
<?php get_footer( 'acf-constructor' ); ?>
