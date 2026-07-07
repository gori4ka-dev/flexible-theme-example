<?php

use function MIA\Theme\acf_constructor_get_element as get_element;
use function MIA\Theme\constructor_section_attr as section_attr;
use function MIA\Theme\constructor_section_class as section_class;

$data = get_element();
?>

<div class="<?php echo section_class("layout__section section", $data); ?>" <?php section_attr($data) ?>>
    <div class="section__main">
        <div class="container">
            <div class="contact">
                <div class="row">
                    <div class="col col_6 col_tab-12">
                        <div class="contact__layout">
                            <div class="contact__header">
                                <?php if (!empty($data['title'])) { ?>
                                    <div class="contact__title title">
                                        <span class="title__text h2"><?php echo $data['title']; ?></span>
                                    </div>
                                <?php } ?>
                            </div>
                            <div class="contact__main">
                                <div class="contact__data data">
                                    <div class="data__list">
                                        <?php if (!empty($data['info'])) { ?>
                                            <?php foreach ($data['info'] as $item) { ?>
                                                <div class="data__item">
                                                    <div class="data__media media">
                                                        <?php echo acf_get_mabye_svg($item['icon'], 'media__ico'); ?>
                                                    </div>
                                                    <div class="data__title title">
                                                    <span class="title__text"><?php echo $item['text']; ?><?php if (!empty($item['second'])) { ?>
                                                            <span
                                                                    class="title__text_second"><?php echo $item['second'] ?></span><?php } ?></span>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col col_6 col_tab-12">
                        <div class="contact__media">
                            <?php echo acf_image_preview($data['image'], 'media__img'); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>