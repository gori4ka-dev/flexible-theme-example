<?php
/**
 * Template menu/megamenu.php
 * Parameters used:
 * (array) $mia_menu
 */
?>
<?php if ( ! empty( $mia_menu ) ) { ?>
	<?php $original_id = is_singular() ? get_the_ID() : 0; ?>
    <!-- nav -->
    <ul class="sitemap_nav nav">
		<?php
		foreach ( $mia_menu as $_menu ) {
			$title      = $_menu->title;
			$link       = $_menu->url;
			$target     = $_menu->target;
			$attr_title = $_menu->attr_title;
			$classes    = $_menu->classes;
			$active     = ( $_menu->object_id == $original_id ) ? 'current-menu-item' : '';
			if ( $active ) {
				$classes[] = $active;
			}
			$children = $_menu->children;
			if ( ! empty( $children ) ) {
				$classes[] = 'has-dropdown';
			}
			$classes = implode( ' ', $classes );
			/*ACF*/
			$icon = get_field( 'icon', $_menu->ID );
			if ( empty( $children ) ) {
				?>
                <li class="nav__item <?php echo $classes; ?>">
                    <a href="<?php echo $link; ?>" class="nav__link" title="<?php echo $attr_title; ?>"
                       target="<?php echo $target; ?>"><?php echo $title; ?>
                    </a>
                </li>
			<?php } ?>
		<?php } ?>
    </ul><!-- //nav__list -->
<?php } ?>