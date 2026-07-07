<?php $widget = get_field( 'widget', 'option' ); ?>
<?php $widgets = get_field( 'widgets', 'option' ); ?>
<?php
$widgets_post = 1;
if ( get_queried_object() instanceof WP_Post ) {
	$widgets_post = get_post_meta( get_queried_object()->ID, 'ansprechpartner_widget', true );
}
?>
<?php if ( $widgets_post && $widget['show'] ) { ?>
    <!-- partial:parts/_widget.html -->
    <div class="widget">
        <div class="widget__preview">
			<?php echo acf_get_mabye_svg( $widget['icon'] ); ?>
        </div>
        <div class="widget__body">
            <div class="widget__media" style="<?php echo acf_style_bg_image( $widget['photo'] ) ?>">
            </div>
            <div class="widget__content">
                <h3><?php echo $widget['subtitle']; ?></h3>
                <p><strong><?php echo $widget['title']; ?></strong></p>
                <p>
					<?php foreach ( $widget['info'] as $info ) { ?>
                        <span class="widget__text"><?php echo $info['label']; ?> <a
                                    href="<?php echo $info['link_href']; ?>"><?php echo $info['link_text']; ?></a></span>
					<?php } ?>
                </p>
            </div>

            <div class="widget__action">
                <svg class="ico" xmlns="http://www.w3.org/2000/svg" width="11.941" height="11.941"
                     viewBox="0 0 11.941 11.941">
                    <path id="Icon_metro-cross" data-name="Icon metro-cross"
                          d="M14.4,11.521h0L10.78,7.9,14.4,4.276h0a.374.374,0,0,0,0-.528L12.691,2.037a.374.374,0,0,0-.528,0h0L8.541,5.66,4.919,2.037h0a.374.374,0,0,0-.528,0L2.68,3.748a.374.374,0,0,0,0,.528h0L6.3,7.9,2.68,11.521h0a.374.374,0,0,0,0,.528L4.391,13.76a.374.374,0,0,0,.528,0h0l3.622-3.622,3.622,3.622h0a.374.374,0,0,0,.528,0L14.4,12.049a.374.374,0,0,0,0-.528Z"
                          transform="translate(-2.571 -1.928)" fill="#163a6a"/>
                </svg>
            </div>
        </div>
    </div>
<?php } ?>
<!-- partial -->
<!-- partial:parts/_footer.html -->
<footer id="footer" class="site-footer">
    <div class="container">

        <div class="site-footer__top">
            <!-- logo -->
            <div class="site-footer__logo logo">
                <a href="<?php echo home_url( '/' ); ?>" class="logo__link">
					<?php echo acf_image( Theme()->getOption( 'logo' )['logo_f'] ) ?>
                </a>
            </div>
        </div>


        <div class="site-footer__middle">
            <!-- sitemap -->
            <div class="site-footer__sitemap sitemap">
                <div class="sitemap__list">
                    <div class="row">
						<?php foreach ( $widgets as $key => $widget ) { ?>
							<?php if ( $widget['type'] == 'text' ) { ?>
                                <div class="col col_3 col_big-desktop-6 col_mob-12">
                                    <div class="sitemap__item <?php echo $key == 0?'sitemap__item_active':''; ?>">
                                        <div class="sitemap__header">  
                                            <span class="title-text"><?php echo $widget['title'] ?></span>
                                        </div>
                                        <div class="sitemap__content">
											<?php echo wpautop( $widget['text'] ); ?>
                                        </div>
                                    </div>
                                </div>
							<?php } else { ?>
                                <div class="col col_3 col_big-desktop-6 col_mob-12">
                                    <div class="sitemap__item">
                                        <div class="sitemap__header">
                                            <span class="title-text"><?php echo $widget['title'] ?></span>
                                        </div>
                                        <div class="sitemap__content">
											<?php Theme()->menu()->render_menu_by_id( $widget['menu'], array(), 'widget-menu' ); ?>

                                        </div>
                                    </div>
                                </div>
							<?php } ?>
						<?php } ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="site-footer__bottom">
            <!-- nav -->
            <div class="site-footer__nav nav">
				<?php Theme()->menu()->render_menu_by_location( 'footer', array(), 'footer' ); ?>
            </div>
            <div class="site-footer__copyright copyright">
                <span class="copyright__text"><?php echo Theme()->getOption( 'copyright' ); ?></span>
            </div>
        </div>
    </div><!-- //container -->
</footer><!-- //footer -->
<!-- partial -->
</div><!-- //wrapper -->
<?php wp_footer(); ?>
</body>
</html>