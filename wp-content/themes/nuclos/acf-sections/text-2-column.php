<?php

use function MIA\Theme\acf_constructor_get_element as get_element;
use function MIA\Theme\constructor_section_attr as section_attr;
use function MIA\Theme\constructor_section_class as section_class;

$data = get_element();

?>
<div class="<?php echo section_class("layout__section section", $data); ?>" <?php section_attr($data) ?>>
    <div class="section__header text-center">
        <div class="container container_second">
            <?php if (!empty($data['subtitle'])) { ?>
                <div class="section__subtitle subtitle">
                    <span class="subtitle__text h5"><?php echo $data['subtitle']; ?></span>
                </div>
            <?php } ?>
            <?php if (!empty($data['title'])) { ?>
                <div class="section__title title">
                    <span class="title__text h2"><?php echo $data['title']; ?></span>
                </div>
            <?php } ?>
        </div>
    </div>
    <div class="section__main">
        <div class="container container_second">
            <div class="post">
                <div class="wysiwyg wysiwyg_columns">
                    <?php echo wpautop($data['text']); ?>
                </div>
            </div>
        </div>
    </div>
</div>
