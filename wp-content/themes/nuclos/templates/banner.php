<?php
$banner = get_field('page_banner', get_the_ID());

if (is_single() && empty($banner)) {
    $banner = [
        'style' => 'default',
        'title' => '{page_title}',
    ];
}
if(is_bbpress()){
    $banner = [
        'style' => 'default',
        'title' => '{page_title}',
        'image' => 27456,
        'type' => 'image',
    ];
$banner = get_field('page_banner', 26870);
}
if (!empty($banner['title'])) {
    $banner['title'] = str_replace('{page_title}', get_the_title(), $banner['title']);
}
if (!empty($banner['description'])) {
    $banner['description'] = str_replace('{page_title}', get_the_title(), $banner['description']);
}

if (!empty($banner) && $banner['style'] == 'large') { ?>
    <div class="layout__banner layout__banner_main banner section_large-font">
        <div class="banner__media media">
            <div class="media__background"></div>
            <?php if ($banner['type'] == 'video' && !empty($banner['video'])) {
                echo acf_video($banner['video'], 'media__video', null, [
                    'frameborder' => '0',
                    'allowfullscreen',
                    'autoplay',
                    'loop',
                    'playsinline',
                    'muted'
                ]);
            }
            if ($banner['type'] == 'image' && !empty($banner['image'])) {
                echo acf_image_preview($banner['image'], 'media__img');
            } ?>
        </div>
        <div class="banner__main banner__main_second">
            <div class="container container_second">
                <div class="row">
                    <div class="col col_11 col_tab-12">
                        <div class="banner__content section_large-font">
                            <div class="wysiwyg">
                                <?php if (!empty($banner['title'])) { ?>
                                    <h1><?php echo $banner['title']; ?></h1>
                                    <?php
                                }
                                if (!empty($banner['description'])) {
                                    echo wpautop($banner['description']);
                                } ?>
                            </div>
                        </div>
                        <?php if (!empty($banner['button_1']) || !empty($banner['button_2'])) { ?>
                            <div class="banner__action action">
                                <div class="buttons">
                                    <?php echo acf_link_template($banner['button_1'], 'arrowRightSecond', 'btn btn_gradient'); ?>
                                    <?php echo acf_link_template($banner['button_2'], null, 'btn btn_secondary btn_revert'); ?>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
        <?php if (!empty($banner['footer_links'])) { ?>
            <div class="banner__footer">
                <div class="container container_second">
                    <div class="banner__reference reference">
                        <div class="reference__list">
                            <?php foreach ($banner['footer_links'] as $link) { ?>
                                <div class="reference__item">
                                    <?php echo acf_link($link['link'], 'reference__text'); ?>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
<?php }
if (!empty($banner) && $banner['style'] == 'default') { ?>
    <div class="layout__banner banner">
        <div class="banner__media media">
            <div class="media__background"></div>
            <?php if ($banner['type'] == 'video' && !empty($banner['video'])) {
                echo acf_video($banner['video'], 'media__video', null, [
                    'frameborder' => '0',
                    'allowfullscreen',
                    'autoplay',
                    'loop',
                    'muted'
                ]);
            }
            if ($banner['type'] == 'image' && !empty($banner['image'])) {
                echo acf_image_preview($banner['image'], 'media__img');
            } ?>
        </div>
        <div class="banner__main">
            <div class="container container_second">
                <div class="row">
                    <div class="col col_9 col_tab-12">
                        <div class="banner__content">
                            <div class="wysiwyg">
                                <?php if (!empty($banner['title'])) { ?>
                                    <h1><?php echo $banner['title']; ?></h1>
                                    <?php
                                }
                                if (is_single()) {
                                    $date = get_the_date('', get_the_ID());
                                    $category = strip_tags(get_the_category_list());
                                    printf('<p><strong>%s, %s</strong></p>', $category, $date);
                                }
                                if (!empty($banner['description'])) {
                                    echo wpautop($banner['description']);
                                } ?>
                            </div>
                        </div>
                        <?php if (!empty($banner['button_1']) || !empty($banner['button_2'])) { ?>
                            <div class="banner__action action">
                                <div class="buttons">
                                    <?php echo acf_link_template($banner['button_1'], 'arrowRightSecond', 'btn btn_gradient'); ?>
                                    <?php echo acf_link_template($banner['button_2'], null, 'btn btn_secondary btn_revert'); ?>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
        <?php if (!empty($banner['footer_links'])) { ?>
            <div class="banner__footer">
                <div class="container container_second">
                    <div class="banner__reference reference">
                        <div class="reference__list">
                            <?php foreach ($banner['footer_links'] as $link) { ?>
                                <div class="reference__item">
                                    <?php echo acf_link($link['link'], 'reference__text'); ?>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
<?php } ?>