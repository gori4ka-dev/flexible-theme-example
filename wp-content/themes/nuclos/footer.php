<?php
$widgets = get_field('widgets', 'option');
$text = get_field('footer_text', 'option');
$button = get_field('footer_button', 'option');
$social = get_field('social_links', 'option');
global $mia_stylesheet_directory_uri;
global $mia_dynamic_popup;

?>

<?php if (is_page( 'homeee' )) : ?>
	<div>
	<div style="padding:44.84% 0 0 0;position:relative;"><iframe src="https://player.vimeo.com/video/149291672?h=a10512ed1b&amp;badge=0&amp;autopause=0&amp;player_id=0&amp;app_id=58479" frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen style="position:absolute;top:0;left:0;width:100%;height:100%;" title="Nuclos ERP Baukasten"></iframe></div><script src="https://player.vimeo.com/api/player.js"></script>
</div>
<?php endif; ?>


<div class="layout__modal modal">
    <!-- // SHARE MODAL  -->
    <?php if (!empty($mia_dynamic_popup)) { ?>
        <?php foreach ($mia_dynamic_popup as $slug => $popup) { ?>
            <div class="modal__main <?php echo $slug; ?>">
                <div class="modal__action action">
                    <?php echo sprite([
                        'class' => 'action__ico',
                        'id' => 'close'
                    ]); ?>
                </div>
                <div class="modal__wrap">
                    <div class="modal__header">
                        <?php if (!empty($popup['title'])) { ?>
                            <div class="modal__title title">
                                <span class="title__text"><?php echo $popup['title']; ?></span>
                            </div>
                        <?php } ?>
                        <?php if (!empty($popup['subtitle'])) { ?>
                            <div class="modal__subtitle subtitle">
                                <span class="subtitle__text"><?php echo $popup['subtitle']; ?></span>
                            </div>
                        <?php } ?>
                    </div>

                    <div class="modal__content">
                        <div class="wysiwyg">
                            <?php echo wpautop($popup['content']); ?>
                        </div>
                    </div>
                </div>

            </div>
        <?php } ?>
    <?php } ?>
</div>
<footer class="layout__footer footer">


    <div class="footer__group">
        <div class="container">
            <div class="footer__scroll scroll">
                <a class="scroll__link" href="#">
                    <div class="scroll__media media">
                        <svg class="media__ico">
                            <use xlink:href="<?php echo $mia_stylesheet_directory_uri; ?>/static/img/sprite.svg#arrowTop"></use>
                        </svg>
                    </div>
                    <div class="scroll__title title">
                        <span class="title__text">Zurück nach oben</span>
                    </div>
                </a>
            </div>
        </div>
    </div>
    <div class="footer__group">
        <div class="container">
            <div class="footer__menus">
                <div class="row">
                    <?php foreach ($widgets as $key => $widget) { ?>
                        <?php if ($widget['type'] == 'text') { ?>
                            <div class="col col_3 col_tab-6">
                                <div class="footer__menu menu">
                                    <div class="menu__header">
                                        <div class="menu__title title">
                                            <span class="title__text"><?php echo $widget['title'] ?></span>
                                        </div>
                                    </div>
                                    <div class="menu__main">
                                        <?php echo wpautop($widget['text']); ?>
                                    </div>
                                </div>
                            </div>
                        <?php } else { ?>
                            <div class="col col_3 col_tab-6">
                                <div class="footer__menu menu">
                                    <div class="menu__header">
                                        <div class="menu__title title">
                                            <span class="title__text"><?php echo $widget['title'] ?></span>
                                        </div>
                                    </div>
                                    <div class="menu__main">
                                        <?php Theme()->menu()->render_menu_by_id($widget['menu'], array(), 'widget-menu'); ?>

                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>

    <div class="footer__group footer__group_second">
        <div class="container">
            <div class="row">
                <div class="col col_5 col_big-desktop-5 col_tab-12">
                    <div class="footer__content">
                        <div class="wysiwyg">
                            <?php if (!empty($text)) {
                                echo wpautop($text);
                            } ?>
                        </div>
                    </div>
                </div>

                <div class="col col_3 col_big-desktop-4 col_tablet-6 col_tab-12">
                    <div class="footer__action action">
                        <?php if (!empty($button['url'])) {
                            echo acf_link_template($button, 'arrowRightSecond', 'btn btn_gradient');
                        } ?>
                    </div>
                </div>

                <div class="col col_4 col_big-desktop-3 col_tablet-6 col_tab-12">
                    <?php if (!empty($social)) { ?>
                        <div class="footer__socials socials">
                            <ul class="socials__list">
                                <?php foreach ($social as $item) { ?>
                                    <li class="socials__item">
                                        <a <?php echo acf_link_attr($item['link'], 'socials__link') ?>>
                                            <?php echo acf_get_mabye_svg($item['icon'], 'socials__ico'); ?>
                                        </a>
                                    </li>
                                <?php } ?>
                            </ul>
                        </div>
                    <?php } ?>
                </div>
            </div>
            <div class="row row_tab-reverse">
                <div class="col col_5 col_tab-12">
                    <div class="footer__copy copy">
                        <span class="copy__text"><?php echo Theme()->getOption('copyright'); ?></span>
                    </div>
                </div>
                <div class="col col_7 col_tab-12">
                    <?php Theme()->menu()->render_menu_by_id(Theme()->getOption('menu')['footer'], array(), 'footer'); ?>
                </div>
            </div>
        </div>
    </div>
</footer><!-- //footer -->
<!-- partial -->
</div><!-- //wrapper -->
<?php wp_footer(); ?>
</body>
</html>