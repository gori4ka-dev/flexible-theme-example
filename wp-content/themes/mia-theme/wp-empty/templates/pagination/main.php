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
$current = 1;
?>
<div class="articles__nav nav">
    <ul class="nav__list">
		<?php foreach ( $pages as $page ) { ?>
			<?php if ( $page['active'] ) { ?>
				<?php $current = $page['page']; ?>
                <li class="nav__item current">
                    <a href="#" class="no_preloader nav__link"><?php echo $page['page']; ?></a>
                </li>
			<?php } else { ?>
                <li class="nav__item">
                    <a href="<?php echo $page['url']; ?>" class="no_preloader nav__link" data-paged="<?php echo $page['page']; ?>"><?php echo $page['page'] ?></a>
                </li>
			<?php } ?>
		<?php } ?>
    </ul>
</div>
<div class="articles__pages pages">
    <p>Seite <span class="page__current"><?php echo $current; ?></span> von <span
                class="page__total"><?php echo count( $pages ); ?></span>
    </p>
</div>
