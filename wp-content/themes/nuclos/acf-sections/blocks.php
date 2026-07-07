<?php

use function MIA\Theme\acf_constructor_get_element as get_element;
use function MIA\Theme\constructor_section_attr as section_attr;
use function MIA\Theme\constructor_section_class as section_class;

$data = get_element();
if ( empty( $data['blocks'] ) ) {
	return;
}
?>


<div class="<?php echo section_class( "layout__section section", $data ); ?>" <?php section_attr( $data ) ?>>
	<?php if ( ! empty( $data['title'] ) || ! empty( $data['subtitle'] ) || ! empty( $data['text'] ) ) { ?>
        <div class="section__header text-center">
            <div class="container container_tiny">
				<?php if ( ! empty( $data['subtitle'] ) ) { ?>
                    <div class="section__subtitle subtitle">
                        <span class="subtitle__text h5"><?php echo $data['subtitle'] ?></span>
                    </div>
				<?php } ?>
				<?php if ( ! empty( $data['title'] ) ) { ?>
                    <div class="section__title title">
                        <span class="title__text h2"><?php echo $data['title']; ?></span>
                    </div>
				<?php } ?>
				<?php if ( ! empty( $data['text'] ) ) { ?>
                    <div class="wysiwyg">
						<?php echo wpautop( $data['text'] ); ?>
                    </div>
				<?php } ?>
            </div>
        </div>
	<?php } ?>
    <div class="section__main">
        <div class="container">
            <div class="downloads">
                <div class="downloads__list">
                    <div class="row">
						<?php foreach ( $data['blocks'] as $item ) { ?>
                            <div class="col col_4 col_desktop-6 col_mob-12">
                                <div class="downloads__item">
                                    <div class="downloads__media media">
										<?php echo acf_get_mabye_svg( $item['icon'] ) ?>
                                    </div>
                                    <div class="downloads__main">
                                        <div class="wysiwyg">
											<?php if ( ! empty( $item['title'] ) ) { ?>
                                                <h3><?php echo $item['title']; ?></h3>
											<?php } ?>
											<?php echo wpautop( $item['text'] ); ?>
                                        </div>
                                    </div>
									<?php if ( ! empty( $item['link']['url'] ) ) { ?>
                                        <div class="downloads__action action">
											<?php echo acf_link( $item['link'], 'btn btn_revert' ) ?>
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
</div>
