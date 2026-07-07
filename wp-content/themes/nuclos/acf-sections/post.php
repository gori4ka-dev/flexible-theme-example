<?php

use function MIA\Theme\acf_constructor_get_element as get_element;
use function MIA\Theme\constructor_section_attr as section_attr;
use function MIA\Theme\constructor_section_class as section_class;

$data = get_element();
$media_type = $data['type'];
?>

<div class="<?php echo section_class("layout__section section section_large-font", $data); ?>" <?php section_attr($data) ?>>
    <div class="section__main">
        <div class="container">
            <div class="post">
                <div class="post__list">
                    <div class="<?php echo apply_filters('mia_post__item', 'post__item', $data, $data); ?>">
                        <div class="row">
                            <div class="col col_6 col_tab-12">
                                <?php if ($media_type == 'video') { ?>
                                    <div class="post__media post__media_video media">
                                        <a class="media__link" data-fancybox="video-gallery"
                                           href="<?php echo $data['video']['url'] ?>" data-width="640"
                                           data-height="360">
                                            <?php echo acf_image_preview($data['preview']) ?>
                                        </a>
                                    </div>
                                <?php } ?>
                                <?php if ($media_type == 'image') { ?>
                                    <div class="post__media media">
                                        <?php echo acf_image_preview($data['image'], 'media__img'); ?>
                                    </div>
                                <?php } ?>
                            </div>
                            <div class="col col_6 col_tab-12">

                                <div class="post__layout">

                                    <div class="row">
                                        <div class="col col_10 col_tab-12">
                                            <?php if (!empty($data['subtitle']) || !empty($data['title'])) { ?>
                                                <div class="post__header">
                                                    <div class="post__subtitle subtitle">
                                                        <span class="subtitle__text h5"><?php echo $data['subtitle'] ?></span>
                                                    </div>
                                                    <div class="post__title title">
                                                        <span class="title__text h2"><?php echo $data['title']; ?></span>
                                                    </div>
                                                </div>
                                            <?php } ?>

                                            <?php if (!empty($data['link'])) { ?>
                                                <div class="post__action">
                                                    <?php echo acf_link_template($data['link'], '', 'btn btn_revert'); ?>
                                                </div>
                                            <?php } ?>
                                            <?php if (!empty($data['text'])) { ?>
                                                <div class="post__main">
                                                    <div class="wysiwyg">
                                                        <?php echo wpautop($data['text']) ?>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
