<?php
/**
 * @example  Theme()->
 * @var $title
 * @var $date
 * @var $text
 * @var $link
 */
global $mia_stylesheet_directory_uri; ?>
<div class="col col_6 col_mob-12">
    <div class="box__item">
        <div class="box__header">
            <div class="box__subtitle subtitle">
                <span class="subtitle__text h5"><?php echo $date; ?></span>
            </div>
            <div class="box__title title">
                <span class="title__text h3"><?php echo $title; ?></span>
            </div>
        </div>
        <div class="box__main">
            <div class="wysiwyg">
				<?php echo wpautop( $text ); ?>
            </div>
        </div>
        <div class="box__action">
            <a href="<?php echo $link; ?>" class="btn btn_revert">
                <span class="btn__text">Weiterlesen</span>
            </a>
        </div>
    </div>
</div>