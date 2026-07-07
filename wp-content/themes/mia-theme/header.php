<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <title><?php wp_title(); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1 , maximum-scale=1, user-scalable=0">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
	<?php wp_head(); ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=PT+Sans:wght@400;700&display=swap" rel="stylesheet">
</head>
<body <?php body_class( 'body' ); ?>> 
<div id="wrapper" class="wrapper">
    <!-- partial:parts/_header.html -->
    <header id="header" class="site-header">
        <div class="container">
            <!-- logo -->
            <div class="site-header__logo logo">
                <a href="<?php echo home_url( '/' ); ?>" class="logo__link">
					<?php echo acf_image( Theme()->getOption( 'logo' )['logo_1'] ) ?>
                </a>
            </div>
            <!-- burger -->
			<?php Theme()->menu()->render_menu_by_id( Theme()->getOption( 'menu' )['top'], array(), 'top-navbar' ); ?>
        </div><!-- //container -->
    </header><!-- //site-header -->