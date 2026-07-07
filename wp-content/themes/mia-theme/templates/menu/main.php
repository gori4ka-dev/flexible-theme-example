<?php
/**
 * Template menu/megamenu.php
 * Parameters used:
 * (array) $mia_menu
 */
?>
<?php if ( ! empty( $mia_menu ) ) {
	$original_id = is_singular() ? get_the_ID() : 0;
	foreach ( $mia_menu as $_menu ) {
		$title      = $_menu->title;
		$link       = $_menu->url;
		$target     = $_menu->target;
		$attr_title = ! empty( $_menu->attr_title ) ? $_menu->attr_title : $title;
		$active     = ( $_menu->object_id == $original_id ) ? 'active' : '';
		?>
        <div class="navbar__wrapper__nav__container__item">
            <a href="<?php echo $link; ?>" target="<?php echo $target; ?>"
               class="item__link <?php echo $active; ?>"
               title="<?php echo $attr_title; ?>"><?php echo $title; ?></a>
            <img src="<?php echo THEMROOT ?>/static/assets/navbar__link--icon.svg" alt="link-icon"/>
        </div>
	<?php } ?>
<?php } ?>
<div class="burger">
    <span class="burger__item"></span>
    <span class="burger__item"></span>
    <span class="burger__item"></span>
</div>
<!-- nav -->
<nav class="site-header__nav nav">
    <ul class="nav__list">
        <li class="nav__item current-menu-item">
            <a href="#" class="nav__link">
                <span class="nav__text">Home</span>
            </a>
        </li>
        <li class="nav__item dropdown">
            <a href="#" class="nav__link">
                <span class="nav__text">Abteilungen</span>
            </a>
            <svg class="nav__init" xmlns="http://www.w3.org/2000/svg" width="14.003" height="8.007"
                 viewBox="0 0 14.003 8.007">
                <path id="Icon_ionic-ios-arrow-forward" data-name="Icon ionic-ios-arrow-forward"
                      d="M16.84,13.2,11.54,7.9a1,1,0,0,1,0-1.413,1.009,1.009,0,0,1,1.418,0l6,6a1,1,0,0,1,.029,1.38l-6.029,6.041a1,1,0,1,1-1.418-1.413Z"
                      transform="translate(20.2 -11.246) rotate(90)" fill="#1c1c1c"/>
            </svg>

            <ul class="dropdown__list">
                <li class="dropdown__item">
                    <a class="dropdown__link" href="#">
                        <span class="dropdown__text">Stadtentwicklung</span>
                        <svg class="dropdown__ico" xmlns="http://www.w3.org/2000/svg" width="6.032"
                             height="10.55" viewBox="0 0 6.032 10.55">
                            <path id="Icon_ionic-ios-arrow-forward" data-name="Icon ionic-ios-arrow-forward"
                                  d="M15.46,11.47,11.468,7.48a.751.751,0,0,1,0-1.065.76.76,0,0,1,1.068,0l4.523,4.52a.753.753,0,0,1,.022,1.04l-4.542,4.552a.754.754,0,0,1-1.068-1.065Z"
                                  transform="translate(-11.246 -6.196)" fill="#163a6a"/>
                        </svg>
                    </a>
                </li>
                <li class="dropdown__item">
                    <a class="dropdown__link" href="#">
                        <span class="dropdown__text">Projektmanagement</span>
                        <svg class="dropdown__ico" xmlns="http://www.w3.org/2000/svg" width="6.032"
                             height="10.55" viewBox="0 0 6.032 10.55">
                            <path id="Icon_ionic-ios-arrow-forward" data-name="Icon ionic-ios-arrow-forward"
                                  d="M15.46,11.47,11.468,7.48a.751.751,0,0,1,0-1.065.76.76,0,0,1,1.068,0l4.523,4.52a.753.753,0,0,1,.022,1.04l-4.542,4.552a.754.754,0,0,1-1.068-1.065Z"
                                  transform="translate(-11.246 -6.196)" fill="#163a6a"/>
                        </svg>
                    </a>
                </li>
                <li class="dropdown__item">
                    <a class="dropdown__link" href="#">
                        <span class="dropdown__text">Immobilienmanagement</span>
                        <svg class="dropdown__ico" xmlns="http://www.w3.org/2000/svg" width="6.032"
                             height="10.55" viewBox="0 0 6.032 10.55">
                            <path id="Icon_ionic-ios-arrow-forward" data-name="Icon ionic-ios-arrow-forward"
                                  d="M15.46,11.47,11.468,7.48a.751.751,0,0,1,0-1.065.76.76,0,0,1,1.068,0l4.523,4.52a.753.753,0,0,1,.022,1.04l-4.542,4.552a.754.754,0,0,1-1.068-1.065Z"
                                  transform="translate(-11.246 -6.196)" fill="#163a6a"/>
                        </svg>
                    </a>
                </li>

            </ul>
        </li>
        <li class="nav__item">
            <a href="#" class="nav__link">
                <span class="nav__text">Über uns</span>
            </a>
        </li>
        <li class="nav__item">
            <a href="#" class="nav__link">
                <span class="nav__text">Karriere</span>
            </a>
        </li>
        <li class="nav__item">
            <a href="#" class="nav__link">
                <span class="nav__text">Aktuelles</span>
            </a>
        </li>
        <li class="nav__item">
            <a href="#" class="nav__link">
                <span class="nav__text">Kontakt</span>
            </a>
        </li>
        <li class="nav__item">
            <a href="#" class="nav__link">
                <svg class="nav__ico" xmlns="http://www.w3.org/2000/svg" width="13" height="14"
                     viewBox="0 0 13 14">
                    <path id="Path"
                          d="M13,4.415a4.618,4.618,0,0,0-.329-1.72,4.426,4.426,0,0,0-.9-1.4A4.177,4.177,0,0,0,10.442.347a4.016,4.016,0,0,0-3.264,0,4.177,4.177,0,0,0-1.332.946,4.426,4.426,0,0,0-.9,1.4A4.642,4.642,0,0,0,5.135,6.54L.118,11.821a.45.45,0,0,0-.081.484.309.309,0,0,0,.065.1l1.124,1.184a.321.321,0,0,0,.094.069.393.393,0,0,0,.459-.085l.695-.732,1,1.053a.321.321,0,0,0,.094.069.393.393,0,0,0,.459-.085l1.108-1.167a.339.339,0,0,0,.065-.1.447.447,0,0,0-.081-.484L4.134,11.09l2.657-2.8a4.012,4.012,0,0,0,3.649.2,4.177,4.177,0,0,0,1.332-.946,4.426,4.426,0,0,0,.9-1.4A4.6,4.6,0,0,0,13,4.415Z"
                          transform="translate(0)" fill="#1c1c1c"/>
                </svg>

                <span class="nav__text">Mieterportal</span>
            </a>
        </li>
        <li class="nav__item">
            <a href="#" class="nav__link">
                <svg class="nav__ico" xmlns="http://www.w3.org/2000/svg" width="13" height="13"
                     viewBox="0 0 13 13">
                    <path id="Path" d="M4.5,10,9,5.909,7.5,4.545l-2,1.818V0h-2V6.364l-2-1.818L0,5.909Z"
                          transform="translate(2)" fill="#1c1c1c"/>
                    <path id="Path-2" data-name="Path" d="M0,0H13V2H0Z" transform="translate(0 11)"
                          fill="#1c1c1c"/>
                </svg>
                <span class="nav__text">Downloads</span>
            </a>
        </li>
    </ul><!-- //nav__list -->
</nav>