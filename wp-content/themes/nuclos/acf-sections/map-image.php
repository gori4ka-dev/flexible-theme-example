<?php

use function MIA\Theme\acf_constructor_get_element as get_element;
use function MIA\Theme\constructor_section_attr as section_attr;
use function MIA\Theme\constructor_section_class as section_class;

$data = get_element();
if (empty($data['image'])) {
    return;
}
?>

<div class="<?php echo section_class("layout__section section", $data); ?>" <?php section_attr($data) ?>>
    <div class="section__main">
        <div class="container">
            <div class="map">
                <a <?php echo acf_link_attr($data['link'], 'map__link') ?>>
                    <?php echo acf_image_preview($data['image'], 'map__img') ?>
                </a>
            </div>
        </div>
    </div>
</div>