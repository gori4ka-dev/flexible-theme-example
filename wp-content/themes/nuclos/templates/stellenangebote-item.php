<?php
/**
 * @example  Theme()->
 * @var $title
 * @var $palce
 * @var $type
 * @var $text
 * @var $link
 */
global $mia_stylesheet_directory_uri; ?>
<div class="col col_6 col_tab-12">
    <div class="box__item">
        <div class="box__header">
            <div class="box__title title">
                <span class="title__text h3"><?php echo $title; ?></span>
            </div>
        </div>
        <div class="box__data data">
            <div class="data__list">
				<?php if ( ! empty( $place ) ) { ?>
                    <div class="data__item">
                        <div class="data__media media">
                            <svg class="media__ico">
                                <use xlink:href="<?php echo $mia_stylesheet_directory_uri ?>/static/img/sprite.svg#data__ico01"></use>
                            </svg>
                        </div>
                        <div class="data__title title">
                            <span class="title__text"><?php echo $place; ?></span>
                        </div>
                    </div>
				<?php } ?>
				<?php if ( ! empty( $type ) ) { ?>
                    <div class="data__item">
                        <div class="data__media media">
                            <svg class="media__ico">
                                <use xlink:href="<?php echo $mia_stylesheet_directory_uri ?>/static/img/sprite.svg#data__ico02"></use>
                            </svg>
                        </div>
                        <div class="data__title title">
                            <span class="title__text"><?php echo $type; ?></span>
                        </div>
                    </div>
				<?php } ?>
            </div>
        </div>
        <div class="box__main">
            <div class="wysiwyg">
				<?php echo wpautop( $text ); ?>
            </div>
        </div>
        <div class="box__action">
			<?php echo acf_link_template( $link, '', 'btn btn_revert' ); ?>
        </div>
    </div>
</div>