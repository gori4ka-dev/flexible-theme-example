<?php
/**
 * return vars
 * $next
 * $prev
 * $pages
 */
extract( $mia_pagination );

if ( empty( $pages ) ) {
	return;
}
?>
<section class="pages">
	<?php if ( ! empty( $prev ) ) { ?>
        <a class="pages__prev pages__next" style="margin-right: 2rem;" href="<?php echo $prev['url']; ?>"
           data-paged="<?php echo $prev['page']; ?>">zurück</a>
	<?php } ?>
	<?php foreach ( $pages as $page ) { ?>
		<?php if ( $page['active'] ) { ?>
            <a class="pages__number activepage"><?php echo $page['page'] ?></a>
		<?php } else { ?>
            <a class="pages__number" href="<?php echo $page['url']; ?>"
               data-paged="<?php echo $page['page']; ?>"><?php echo $page['page'] ?></a>
		<?php } ?>
	<?php } ?>
	<?php if ( ! empty( $next ) ) { ?>
        <a class="pages__next" href="<?php echo $next['url']; ?>" data-paged="<?php echo $next['page']; ?>">weiter</a>
	<?php } ?>

</section>
