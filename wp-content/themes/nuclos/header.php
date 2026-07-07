<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <!-- partial:parts/_head.html -->
    <meta charset="utf-8">
    <title><?php wp_title(); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1 , maximum-scale=1, user-scalable=0">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
	<?php wp_head(); ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@100;300;400;500;700;800&display=swap"
          rel="stylesheet">
    <!-- partial -->
</head>
<body <?php body_class( 'body' ); ?>>
<div class="layout">
    <!-- partial:parts/_header.html -->
    <header class="layout__header header">
        <div class="container">
            <!-- logo -->
            <div class="header__logo logo">
                <a class="logo__link" href="<?php echo home_url( '/' ); ?>">
					<?php echo acf_image_preview( Theme()->getOption( 'logo' )['logo_1'], 'logo__img' ) ?>
                </a>
            </div>
			<?php Theme()->menu()->render_menu_by_id( Theme()->getOption( 'menu' )['top'], array(), 'top-navbar' ); ?>
        </div><!-- //container -->
    </header><!-- //header -->
    <?php Theme()->get_template_part('banner.php'); ?>