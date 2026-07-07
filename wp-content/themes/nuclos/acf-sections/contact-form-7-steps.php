<?php

use function MIA\Theme\acf_constructor_get_element as get_element;
use function MIA\Theme\constructor_section_attr as section_attr;
use function MIA\Theme\constructor_section_class as section_class;

$data = get_element();
if (empty($data['form']) && empty($data['blocks'])) {
    return;
}
?>
<div class="<?php echo section_class("layout__section section", $data); ?>" <?php section_attr($data) ?>>
    <div class="section__main">
        <div class="container">
            <div class="steps">
                <div class="steps__list">
                    <?php if (!empty($data['form'])) { ?>
                        <div class="steps__item">
                            <div class="row row_second">
                                <div class="col col_12">
                                    <div class="steps__layout">
                                        <div class="steps__header justify-center">
                                            <div class="steps__number number">
                                                <span class="number__text"><?php echo $data['step_number'] ?></span>
                                            </div>
                                            <div class="steps__title title">
                                                <span class="title__text h2"> <?php echo $data['title']; ?></span>
                                            </div>
                                        </div>
                                        <div class="steps__main">
                                            <?php echo acf_contact_form_7($data['form']) ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                    <?php if (!empty($data['blocks'])) { ?>
                        <?php foreach ($data['blocks'] as $item) { ?>
                            <div class="steps__item">
                                <div class="row row_second">
                                    <div class="col col_7 col_tab-12">
                                        <div class="steps__media media">
                                            <?php echo acf_image_preview($item['image'], 'media__img'); ?>
                                        </div>
                                    </div>
                                    <div class="col col_5 col_tab-12">
                                        <div class="steps__layout">
                                            <div class="steps__header">
                                                <div class="steps__number number">
                                                    <span class="number__text"><?php echo $item['step_number'] ?></span>
                                                </div>
                                                <div class="steps__title title">
                                                    <span class="title__text h2"><?php echo $item['title']; ?></span>
                                                </div>
                                            </div>
                                            <div class="steps__main">
                                                <div class="wysiwyg">
                                                    <?php echo wpautop($item['text']); ?>
                                                </div>
                                            </div>
                                            <div class="steps__footer">
                                                <div class="steps__action action">
                                                    <?php echo acf_link($item['link'], 'btn btn_revert'); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>
