<?php

use function MIA\Theme\acf_constructor_get_element as get_element;
use function MIA\Theme\constructor_section_attr as section_attr;
use function MIA\Theme\constructor_section_class as section_class;

$data = get_element();

?>
<!-- // POST -->
<div class="<?php echo section_class("layout__section section", $data); ?>" <?php section_attr($data) ?>>
    <div class="section__main">
        <div class="container">
            <div class="post">
                <div class="post__list post__list_second post__list_revert">
                    <?php foreach ($data['posts'] as $item) { ?>
                        <?php $media_type = $item['type']; ?>
                        <div class="<?php echo apply_filters('mia_post__item', 'post__item', $item, $data); ?>">
                            <div class="row row_tertiaty">
                                <div class="col col_6 col_tab-12">
                                    <?php if ($media_type == 'video') { ?>
                                        <div class="post__media post__media_video media">
                                            <a class="media__link" data-fancybox="video-gallery"
                                               href="<?php echo $item['video']['url'] ?>" data-width="640"
                                               data-height="360">
                                                <?php echo acf_image_preview($item['preview']) ?>
                                            </a>
                                        </div>
                                    <?php } ?>
                                    <?php if ($media_type == 'image') { ?>
                                        <div class="post__media media">
                                            <a class="media__link" data-fancybox="video-gallery"
                                               href="<?php echo $item['image']['url'] ?>" data-width="640"
                                               data-height="360">
                                                <?php echo acf_image_preview($item['image']) ?>

                                            </a>
                                        </div>
                                    <?php } ?>
                                </div>
                                <div class="col col_6 col_tab-12">
                                    <div class="post__layout">
                                        <?php if (!empty($item['subtitle']) || !empty($item['title'])) { ?>
                                            <div class="post__header">
                                                <?php if (!empty($item['subtitle'])) { ?>
                                                    <div class="post__subtitle subtitle">
                                                        <span class="subtitle__text h5"><?php echo $item['subtitle']; ?></span>
                                                    </div>
                                                <?php } ?>
                                                <?php if (!empty($item['title'])) { ?>
                                                    <div class="post__title title">
                                                        <span class="title__text h2"><?php echo $item['title']; ?></span>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        <?php } ?>

                                        <?php if (!empty($item['text'])) { ?>
                                            <div class="post__main">
                                                <div class="wysiwyg">
                                                    <?php echo wpautop($item['text']); ?>
                                                </div>
                                            </div>
                                        <?php } ?>
                                        <?php if (!empty($item['links'])) { ?>
                                            <div class="post__action">
                                                <div class="buttons">
                                                    <?php foreach ($item['links'] as $link) { ?>
                                                        <?php echo acf_link_template($link['link'], '', 'btn btn_revert'); ?>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>
