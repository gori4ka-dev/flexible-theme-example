<?php

use function MIA\Theme\acf_constructor_get_element as get_element;
use function MIA\Theme\constructor_section_attr as section_attr;
use function MIA\Theme\constructor_section_class as section_class;

$data = get_element();
$style = $data['style'];
?>
<?php if ($style == 'style-1') { ?>
    <div class="<?php echo section_class("layout__section section section_large-font", $data); ?>" <?php section_attr($data) ?>>
        <div class="section__header text-center">
            <div class="container container_tertiary">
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
                <?php if (!empty($data['text'])) { ?>
                    <div class="wysiwyg">
                        <?php echo wpautop($data['text']) ?>
                    </div>
                <?php } ?>
                <?php if (!empty($data['link'])) { ?>
                    <div class="buttons justify-center">
                        <?php echo acf_link_template($data['link'], '', 'btn btn_revert'); ?>
                    </div>
                <?php } ?>
            </div>
        </div>
        <?php if (!empty($data['slider'])) { ?>
            <div class="section__main">
                <div class="container">
                    <div class="slider">
                        <?php foreach ($data['slider'] as $item) { ?>
                            <div class="slider__item 22">
                                <div class="slider__media media">
                                    <?php echo acf_image_preview($item['image'], 'media__img'); ?>
                                </div>
                                <div class="slider__main">
                                    <div class="wysiwyg">
                                        <h3><?php echo $item['text']; ?></h3>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
<?php } ?>
<?php if ($style == 'style-2') { ?>
    <div class="<?php echo section_class("layout__section section", $data); ?>" <?php section_attr($data) ?>>
        <div class="section__header text-center">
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
                <?php if (!empty($data['text'])) { ?>
                    <div class="wysiwyg">
                        <?php echo wpautop($data['text']) ?>
                    </div>
                <?php } ?>
                <?php if (!empty($data['link'])) { ?>
                    <div class="buttons justify-center">
                        <?php echo acf_link_template($data['link'], '', 'btn btn_revert'); ?>
                    </div>
                <?php } ?>
            </div>
        </div>
        <?php if (!empty($data['slider'])) { ?>
            <div class="section__main">
                <div class="container container_second">
                    <div class="slider slider_second">
                        <?php foreach ($data['slider'] as $item) { ?>
                            <div class="slider__item">
                                <div class="slider__media media">
                                    <a class="media__link" data-fancybox="gallery"
                                       href="<?php echo $item['image']['url']; ?>">
                                        <?php echo acf_image_preview($item['image'], 'media__img'); ?>
                                    </a>
                                </div>
                                <div class="slider__main">
                                    <div class="wysiwyg">
                                        <h3><?php echo $item['text']; ?></h3>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
<?php } ?>