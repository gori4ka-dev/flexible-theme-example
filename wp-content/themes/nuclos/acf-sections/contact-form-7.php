<?php

use function MIA\Theme\acf_constructor_get_element as get_element;
use function MIA\Theme\constructor_section_attr as section_attr;
use function MIA\Theme\constructor_section_class as section_class;

$data = get_element();
if (empty($data['form'])) {
    return;
}
?>

<div class="<?php echo section_class("layout__section", $data); ?>" <?php section_attr($data) ?>>
    <div class="section__main">
        <div class="container">
            <div class="box-mixin box-mixin_second">
                <?php if (!empty($data['title'])) { ?>
                    <div class="wysiwyg text-center">
                        <h2><?php echo $data['title'] ?></h2>
                    </div>
                <?php } ?>
                <?php echo acf_contact_form_7($data['form']); ?>
            </div>
        </div>
    </div>
</div>