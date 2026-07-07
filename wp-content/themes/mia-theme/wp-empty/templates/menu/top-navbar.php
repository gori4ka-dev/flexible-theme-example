<?php
/**
 * Template menu/megamenu.php
 * Parameters used:
 * (array) $mia_menu
 */
?>
<?php if ( ! empty( $mia_menu ) ) { ?>
	<?php $original_id = is_singular() ? get_the_ID() : 0; ?>
    <div class="burger">
        <span class="burger__item"></span>
        <span class="burger__item"></span>
        <span class="burger__item"></span>
    </div>
    <!-- nav -->
    <nav class="site-header__nav nav">
        <ul class="nav__list">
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
                           target="<?php echo $target; ?>">
							<?php
							if ( is_array( $icon ) ) {
								echo acf_get_mabye_svg( $icon );
							} ?>
                            <span class="nav__text"><?php echo $title; ?></span>
                        </a>
                    </li>
				<?php } else { ?>
                    <li class="nav__item dropdown <?php echo $classes; ?>">
                        <a href="<?php echo $link; ?>" class="nav__link" title="<?php echo $attr_title; ?>"
                           target="<?php echo $target; ?>">
							<?php
							if ( is_array( $icon ) ) {
								echo acf_get_mabye_svg( $icon );
							} ?>
                            <span class="nav__text"><?php echo $title; ?></span>
                        </a>
                        <svg class="nav__init" xmlns="http://www.w3.org/2000/svg" width="14.003" height="8.007"
                             viewBox="0 0 14.003 8.007">
                            <path id="Icon_ionic-ios-arrow-forward" data-name="Icon ionic-ios-arrow-forward"
                                  d="M16.84,13.2,11.54,7.9a1,1,0,0,1,0-1.413,1.009,1.009,0,0,1,1.418,0l6,6a1,1,0,0,1,.029,1.38l-6.029,6.041a1,1,0,1,1-1.418-1.413Z"
                                  transform="translate(20.2 -11.246) rotate(90)" fill="#1c1c1c"/>
                        </svg>

                        <ul class="dropdown__list">
							<?php foreach ( $children as $child ) { ?>
								<?php
								$title      = $child->title;
								$link       = $child->url;
								$target     = $child->target;
								$attr_title = $child->attr_title;
								$classes    = $child->classes;
								$active     = ( $child->object_id == $original_id ) ? 'current-menu-item' : '';
								if ( $active ) {
									$classes[] = $active;
								}
								$children = $child->children;
								if ( ! empty( $children ) ) {
									$classes[] = 'has-dropdown';
								}
								$classes = implode( ' ', $classes );
								?>
                                <li class="dropdown__item">
                                    <a class="dropdown__link" href="<?php echo $link; ?>"
                                       title="<?php echo $attr_title; ?>"
                                       target="<?php echo $target; ?>">
                                        <span class="dropdown__text"><?php echo $title; ?></span>
                                        <svg class="dropdown__ico" xmlns="http://www.w3.org/2000/svg" width="6.032"
                                             height="10.55" viewBox="0 0 6.032 10.55">
                                            <path id="Icon_ionic-ios-arrow-forward"
                                                  data-name="Icon ionic-ios-arrow-forward"
                                                  d="M15.46,11.47,11.468,7.48a.751.751,0,0,1,0-1.065.76.76,0,0,1,1.068,0l4.523,4.52a.753.753,0,0,1,.022,1.04l-4.542,4.552a.754.754,0,0,1-1.068-1.065Z"
                                                  transform="translate(-11.246 -6.196)" fill="#163a6a"/>
                                        </svg>
                                    </a>
                                </li>
							<?php } ?>

                        </ul>
                    </li>
				<?php } ?>
			<?php } ?>
        </ul><!-- //nav__list -->
    </nav>
<?php } ?>