<?php
/**
 * Template menu/megamenu.php
 * Parameters used:
 * (array) $mia_menu
 */
?>

<div class="burger">
    <span class="burger__item"></span>
    <span class="burger__item"></span>
    <span class="burger__item"></span>
</div>

<div class="header__main">
    <?php if (!empty($mia_menu)) { ?>
        <?php $original_id = is_singular() ? get_the_ID() : 0; ?>
        <nav class="header__nav nav">
            <ul class="nav__list">
                <?php
                foreach ($mia_menu as $_menu) {
                    $title = $_menu->title;
                    $link = $_menu->url;
                    $target = $_menu->target;
                    $attr_title = $_menu->attr_title;
                    $classes = $_menu->classes;
                    $active = ($_menu->object_id == $original_id) ? 'current-menu-item nav__current ' : '';
                    if ($active) {
                        $classes[] = $active;
                    }
                    $children = $_menu->children;
                    if (!empty($children)) {
                        $classes[] = 'has-dropdown';
                    }
                    /*ACF*/
                    $icon = get_field('icon', $_menu->ID);
                    $disable = get_field('disable_link', $_menu->ID);
                    if ($disable) {
                        $classes[] = 'disable-link';
                    }
                    $classes = implode(' ', $classes);
                    if (empty($children)) {
                        ?>
                        <li class="nav__item <?php echo $classes; ?>">
                            <a href="<?php echo $link; ?>" class="nav__link" title="<?php echo $attr_title; ?>"
                               target="<?php echo $target; ?>">
                                <?php
                                if (is_array($icon)) {
                                    echo acf_get_mabye_svg($icon);
                                } ?>
                                <span class="nav__text"><?php echo $title; ?></span>
                            </a>
                        </li>
                    <?php }
                    if (!empty($children)) { ?>
                        <li class="nav__item nav__item_dropdown <?php echo $classes; ?>">
                            <a href="<?php echo $link; ?>" class="nav__link" title="<?php echo $attr_title; ?>"
                               target="<?php echo $target; ?>">
                                <span class="nav__text"><?php echo $title; ?></span>
                            </a>
                            <svg class="nav__ico" id="arrowBottomSecond" xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 14 8.923">
                                <path id="Icon_ionic-md-arrow-dropdown" d="M0,8.923,7,0l7,8.923Z"
                                      transform="translate(14 8.923) rotate(180)"/>
                            </svg>
                            <div class="nav__dropdown">
                                <ul class="dropdown__list">
                                    <?php foreach ($children as $child) { ?>
                                        <?php
                                        $title = $child->title;
                                        $link = $child->url;
                                        $target = $child->target;
                                        $attr_title = $child->attr_title;
                                        $classes = $child->classes;
                                        $active = ($child->object_id == $original_id) ? 'current-menu-item nav__current ' : '';
                                        if ($active) {
                                            $classes[] = $active;
                                        }
                                        $children = $child->children;
                                        if (!empty($children)) {
                                            $classes[] = 'has-dropdown';
                                        }
                                        $disable = get_field('disable_link', $child->ID);
                                        if ($disable) {
                                            $classes[] = 'disable-link';
                                        }
                                        $classes = implode(' ', $classes);
                                        ?>
                                        <li class="dropdown__item <?php echo $classes ?>">
                                            <a class="dropdown__link" href="<?php echo $link; ?>"
                                               title="<?php echo $attr_title; ?>"
                                               target="<?php echo $target; ?>">
                                                <span class="dropdown__text"><?php echo $title; ?></span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                </ul>
                            </div>
                        </li>
                    <?php } ?>
                <?php } ?>
            </ul><!-- //nav__list -->
        </nav>

    <?php } ?>
    <div class="header__language language">
        <?php \MIA\Theme\WPML::render(); ?>
    </div>


    <?php
    $menu_button = Theme()->getOption('header_button');
    global $mia_stylesheet_directory_uri;
    if (!empty($menu_button['url'])) { ?>
        <div class="header__action action">
            <a class="btn btn_gradient" <?php echo acf_link_attr($menu_button, 'btn btn_gradient') ?>>
                <span class="btn__text"><?php echo $menu_button['title']; ?></span>
                <svg class="btn__ico">
                    <use xlink:href="<?php echo $mia_stylesheet_directory_uri; ?>/static/img/sprite.svg#arrowRightSecond"></use>
                </svg>
            </a>
        </div>
    <?php } ?>

</div>