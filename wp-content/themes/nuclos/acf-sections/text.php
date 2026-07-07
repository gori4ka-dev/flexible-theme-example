<?php

use function MIA\Theme\acf_constructor_get_element as get_element;
use function MIA\Theme\constructor_section_attr as section_attr;
use function MIA\Theme\constructor_section_class as section_class;

$data = get_element();
$container_size = !empty($data['container_size']) ? $data['container_size'] : '';
$align = !empty($data['text-align']) ? $data['text-align'] : '';

?>

<div class="<?php echo section_class("layout__section", $data); ?>" <?php section_attr($data) ?>>
    <div class="section__header <?php echo $align; ?>">
        <div class="container <?php echo $container_size; ?>">
            <?php if (!empty($data['subtitle']) || !empty($data['title'])) { ?>
                <?php if (!empty($data['subtitle'])) { ?>
                    <div class="section__subtitle subtitle">
                        <span class="subtitle__text h5"><?php echo $data['subtitle']; ?></span>
                    </div>
                <?php } ?>
                <?php if (!empty($data['title'])) { ?>
                    <!--                    <div class="post__title title">-->
                    <div class="section__title title">
                        <span class="title__text h2"><?php echo $data['title']; ?></span>
                    </div>
                <?php } ?>
            <?php } ?>
            <?php if (!empty($data['text'])) { ?>
                <div class="wysiwyg">
                    <?php echo wpautop($data['text']) ?>
                </div>
            <?php } ?>
            <?php if (!empty($data['link']) || !empty($data['link_2'])) { ?>
                <div class="buttons justify-center">
                    <?php echo acf_link_template($data['link'], '', 'btn btn_revert'); ?>
                    <?php echo acf_link_template($data['link_2'], '', 'btn btn_revert'); ?>
                </div>
            <?php } ?>
        </div>
    </div>
</div>
