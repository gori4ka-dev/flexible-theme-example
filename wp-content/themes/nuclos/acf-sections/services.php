<?php

use function MIA\Theme\acf_constructor_get_element as get_element;
use function MIA\Theme\constructor_section_attr as section_attr;
use function MIA\Theme\constructor_section_class as section_class;

$data = get_element();
$style = $data['style'];
$header_class = $style == 'style-2'?'text-center':'';
$services_class = $style == 'style-2'?'services__list_second':'';


?>
<div class="<?php echo section_class("layout__section section section_large-font", $data); ?>" <?php section_attr($data) ?>>
    <?php if (!empty(!empty($data['subtitle']) || !empty($data['title']))) { ?>
        <div class="section__header <?php echo $header_class;?>">
            <div class="container">
                <?php if (!empty($data['subtitle'])) { ?>
                    <div class="section__subtitle subtitle">
                        <span class="subtitle__text h5"><?php echo $data['subtitle']; ?></span>
                    </div>
                <?php } ?>
                <?php if (!empty($data['title'])) { ?>
                    <div class="section__title title">
                        <span class="title__text h2"><?php echo $data['title'] ?></span>
                    </div>
                <?php } ?>
            </div>
        </div>
    <?php } ?>
    <?php if (!empty($data['services'])) { ?>
        <div class="section__main">
            <div class="container">
                <div class="services">
                    <div class="services__list <?php echo $services_class; ?>">
                        <div class="row">
                            <?php foreach ($data['services'] as $item) { ?>
                                <div class="col col_6 col_mob-12">
                                    <div class="services__item">
                                        <div class="services__media media">
                                            <?php echo acf_image_preview($item['image'], 'media__img'); ?>
                                        </div>
                                        <div class="services__layout">
                                            <?php if (!empty(!empty($item['subtitle']) || !empty($item['title']))) { ?>
                                                <div class="services__header">
                                                    <?php if (!empty($item['subtitle'])) { ?>
                                                        <div class="services__subtitle subtitle">
                                                            <span class="subtitle__text h4"><?php echo $item['subtitle']; ?></span>
                                                        </div>
                                                    <?php } ?>
                                                    <?php if (!empty($item['title'])) { ?>
                                                        <div class="services__title title">
                                                            <span class="title__text h3"><?php echo $item['title'] ?></span>
                                                        </div>
                                                    <?php } ?>
                                                </div>
                                            <?php } ?>

                                            <div class="services__main">
                                                <div class="wysiwyg">
                                                    <?php echo wpautop($item['text']) ?>
                                                </div>
                                            </div>
                                            <div class="services__footer">
                                                <?php echo acf_link($item['link'], 'btn btn_secondary btn_revert') ?>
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
    <?php } ?>
</div>
