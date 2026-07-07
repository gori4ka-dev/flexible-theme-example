<?php

use function MIA\Theme\acf_constructor_get_element as get_element;
use function MIA\Theme\constructor_section_attr as section_attr;
use function MIA\Theme\constructor_section_class as section_class;

$data = get_element();
if (empty($data['items'])) {
    return;
}
?>

<div class="<?php echo section_class("layout__section section", $data); ?>" <?php section_attr($data) ?>>
    <div class="section__main">
        <div class="container container_second">
            <div class="categories">
                <div class="categories__list">
                    <div class="row row_second">
                        <?php foreach ($data['items'] as $item) { ?>
                            <div class="col col_4 col_tab-6 col_mob-12">
                                <div class="categories__item">
                                    <div class="categories__media media">
                                        <?php echo acf_get_mabye_svg($item['image'], 'media__ico') ?>
                                    </div>
                                    <div class="categories__main">
                                        <?php if (!empty($item['title'])) { ?>
                                            <div class="categories__title title">
                                                <span class="title__text h3"><?php echo $item['title']; ?></span>
                                            </div>
                                        <?php } ?>
                                        <?php if (!empty($item['text'])) { ?>
                                            <div class="categories__content">
                                                <div class="wysiwyg">
                                                    <?php echo $item['text']; ?>
                                                </div>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
