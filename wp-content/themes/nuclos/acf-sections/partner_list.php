<?php

use function MIA\Theme\acf_constructor_get_element as get_element;
use function MIA\Theme\constructor_section_attr as section_attr;
use function MIA\Theme\constructor_section_class as section_class;

$data = get_element();
if (empty($data['partner_list'])) {
    return;
}
?>

<div class="<?php echo section_class("layout__section section", $data); ?>" <?php section_attr($data) ?>>
    <div class="section__main">
        <div class="container">
            <div class="partners">
                <div class="partners__list">
                    <div class="row">
                        <?php foreach ($data['partner_list'] as $item) { ?>
                            <div class="col col_6 col_mob-12">
                                <div class="partners__item">
                                    <div class="partners__header">
                                        <div class="partners__media media">
                                            <?php echo acf_image_preview($item['image']) ?>
                                        </div>
                                    </div>
                                    <div class="partners__main">
                                        <div class="wysiwyg">
                                            <?php if (!empty($item['title'])) { ?>
                                                <h3><?php echo $item['title'] ?></h3>
                                            <?php } ?>
                                            <?php if (!empty($item['text'])) {
                                                echo wpautop($item['text']);
                                            } ?>
                                        </div>
                                    </div>
                                    <div class="partners__footer">
                                        <?php if (!empty($item['footer_title'])) { ?>
                                            <div class="footer__title title">
                                                <span class="title__texxt"><?php echo $item['footer_title']; ?></span>
                                            </div>
                                        <?php } ?>
                                        <?php if (!empty($item['footer_link']['url'])) { ?>
                                            <div class="footer__action action">
                                                <?php echo acf_link($item['footer_link'], 'action__text') ?>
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
