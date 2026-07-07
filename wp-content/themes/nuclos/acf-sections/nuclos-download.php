<?php

use function MIA\Theme\acf_constructor_get_element as get_element;
use function MIA\Theme\constructor_section_attr as section_attr;
use function MIA\Theme\constructor_section_class as section_class;

$data      = get_element();
$downloads = $data['download'];
if ( empty( $downloads ) ) {
	return;
}
?>

<div class="<?php echo section_class( "layout__section section", $data ); ?>" <?php section_attr( $data ) ?>>

    <div class="section__main">
        <div class="container">
            <div class="detail">
                <div class="detail__list">
					<?php foreach ( $downloads as $download ) { ?>
						<?php
						global $mia_dynamic_popup;
						$modal__main_modal                       = 'modal__main_modal-' . $download->ID;
						$mia_dynamic_popup[ $modal__main_modal ] = [
							'title'    => get_field( 'terms_conditions_title', $download->ID ),
							'subtitle' => get_field( 'terms_conditions_subtitle', $download->ID ),
							'content'  => get_field( '__wpdm_terms_conditions', $download->ID ),
						];
						$files                                   = get_field( 'files', $download->ID );
						if ( empty( $files ) ) {
							continue;
						}
						$last = end( $files );
						?>
                        <div class="detail__item">
                            <div class="detail__media media">
								<?php echo sprite( [ 'class' => 'accordion__ico', 'id' => 'download' ] ); ?>
                            </div>
                            <div class="detail__layout">
                                <div class="detail__header">
                                    <div class="detail__title title">
                                        <span class="title__text h2"><?php echo $download->post_title; ?></span>
                                    </div>
                                </div>
                                <div class="detail__main">
                                    <div class="wysiwyg">
										<?php echo wpautop( $download->post_content ); ?>
                                    </div>
                                </div>
                                <div class="detail__footer">
                                    <div class="row">
                                        <div class="col col_6 col_tab-12">
                                            <div class="detail__preview preview">
                                                <div class="preview__link modal-init"
                                                     data-modalname="<?php echo $modal__main_modal; ?>">
                                                    <div class="preview__title title">
                                                        <span class="title__text"><?php echo get_field( '__wpdm_terms_title', $download->ID ); ?></span>
                                                    </div>
                                                    <div class="preview__media media">
														<?php echo sprite( [
															'class' => 'media__ico',
															'id'    => 'preview'
														] ); ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="detail__download download">
                                                <div class="download__header">
                                                    <div class="custom-check">
                                                        <label class="custom-check__label">
                                                            <input class="custom-check__input"
                                                                   type="checkbox"
                                                                   name="chekbox" required>
															<?php echo sprite( [
																'class' => 'custom-check__ico custom-check__ico_before',
																'id'    => 'checkboxBefore'
															] ); ?>
															<?php echo sprite( [
																'class' => 'custom-check__ico custom-check__ico_after',
																'id'    => 'checkboxAfter'
															] ); ?>

                                                            <span class="custom-check__text"><?php echo get_field( '__wpdm_terms_check_label', $download->ID ); ?></span>
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="download__main">
                                                    <div class="download__action action">
                                                        <a class="btn" href="<?php echo $last['file']['url'] ?>"
                                                           download="<?php echo $last['file']['filename'] ?>"
                                                           data-id="<?php echo $download->ID; ?>">
                                                            <span class="btn__text">Download</span>
															<?php echo sprite( [
																'class' => 'btn__ico',
																'id'    => 'arrowRightSecond'
															] ); ?>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col col_6 col_tab-12">
                                            <div class="detail__data data">
                                                <div class="data__list">
                                                    <div class="data__item">
                                                        <div class="data__media media">
															<?php echo sprite( [
																'class' => 'media__ico',
																'id'    => 'detail__ico01'
															] ); ?>
                                                        </div>
                                                        <div class="data__title title">
                                                            <span class="title__text"><?php echo get_field( '__wpdm_download_count', $download->ID ); ?></span>
                                                        </div>
                                                    </div>
                                                    <div class="data__item">
                                                        <div class="data__media media">
															<?php echo sprite( [
																'class' => 'media__ico',
																'id'    => 'detail__ico02'
															] ); ?>
                                                        </div>
                                                        <div class="data__title title">
                                                            <span class="title__text"><?php echo size_format( $last['file']['filesize'] ); ?></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
					<?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>
