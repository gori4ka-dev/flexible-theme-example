<?php

use function MIA\Theme\acf_constructor_get_element as get_element;
use function MIA\Theme\constructor_section_attr as section_attr;
use function MIA\Theme\constructor_section_class as section_class;

$data = get_element();
if (empty($data['blocks'])) {
    return;
}
$layout = $data['layout'];
$class = $layout == '2-column' ? 'col col_6 col_mob-12' : 'col col_4 col_tab-6 col_mob-12';
?>
<div class="<?php echo section_class("layout__section section", $data); ?>" <?php section_attr($data) ?>>
    <?php if (!empty($data['subtitle']) || !empty($data['title'])) { ?>
        <div class="section__header text-center">
            <div class="container">
                <?php if (!empty($data['subtitle'])) { ?>
                    <div class="section__subtitle subtitle">
                        <span class="subtitle__text h5"><?php echo $data['subtitle'] ?></span>
                    </div>
                <?php } ?>
                <?php if (!empty($data['title'])) { ?>
                    <div class="section__title title">
                        <span class="title__text h2"><?php echo $data['title']; ?></span>
                    </div>
                <?php } ?>
            </div>
                <div class="container container_tiny">

                <?php if (!empty($data['text'])) { ?>
                    <div class="wysiwyg">
                        <?php echo wpautop($data['text']); ?>
                    </div>
                <?php } ?>
            </div>
        </div>
    <?php } ?>
    <div class="section__main">
        <div class="container ">
            <div class="faq">
                <div class="faq__list">
                    <div class="row">
                        <?php foreach ($data['blocks'] as $item) { ?>
                            <div class="<?php echo $class; ?>">
                                <div class="faq__item">
                                    <div class="faq__media media">
                                        <?php echo acf_get_mabye_svg($item['icon'], 'medai__ico') ?>
                                    </div>
                                    <div class="faq__main">
                                        <div class="wysiwyg">
                                            <?php if (!empty($item['title'])) { ?>
                                                <h3><?php echo $item['title']; ?></h3>
                                            <?php } ?>
                                            <?php if (!empty($item['text'])) {
                                                echo wpautop($item['text']);
                                            } ?>
                                        </div>
                                    </div>
                                    <?php if (!empty($item['list'])) { ?>
                                        <div class="faq__footer">
                                            <?php foreach ($item['list'] as $faq) { ?>
                                                <div class="faq__group group">
                                                    <div class="group__title title"><span
                                                                class="title__text"><?php echo $faq['title'] ?></span>
                                                    </div>
                                                    <div class="group__value value"><span
                                                                class="value__text"><?php echo $faq['value'] ?></span>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php if (!empty($data['link']['url'])) { ?>
        <div class="section__action action">
            <?php echo acf_link_template($data['link'], 'arrowRightSecond', 'btn btn_gradient'); ?>
        </div>
    <?php } ?>
</div>