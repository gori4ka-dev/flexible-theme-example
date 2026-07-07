<?php

use function MIA\Theme\acf_constructor_get_element as get_element;
use function MIA\Theme\constructor_section_attr as section_attr;
use function MIA\Theme\constructor_section_class as section_class;
$data    = get_element();

?>

<!-- BANNER -->
<section class="<?php echo section_class( "section section_secondary", $data ); ?>" <?php section_attr( $data ) ?>>
    <div class="section__media" style="background-image: url('img/home/bg01.jpg')">
    </div>
    <div class="container">
        <main class="section__main">
            <div class="banner">
                <div class="banner__main">
                    <div class="banner__header">
                                        <span class="title-text h2">Wir entwickeln<strong>Dresden</strong>
                                        </span>
                    </div>
                    <div class="banner__content">
                        <div class="wysiwyg">
                            <div class="row">
                                <div class="col col_9 col_big-desktop-12">
                                    <p>
                                        Lorem ipsum dolor sit amet, consectetur adipiscing elit,
                                        sed do eiusmod tempor incididunt ut labore et dolore magna
                                        aliqua.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="banner__second">
                    <div class="banner__carousel">
                        <div class="banner__item">
                            <div class="banner__content">
                                <div class="wysiwyg wysiwyg_secondary">
                                    <h3>Aktuelle Vergaben</h3>
                                    <p>
                                        Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam
                                        nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam
                                        erat
                                    </p>
                                </div>
                            </div>
                            <div class="banner__action">
                                <a href="#" class="btn btn_tertiary">
                                    <span class="btn__text">Zu den Vergaben</span>
                                </a>
                            </div>
                        </div>
                        <div class="banner__item">
                            <div class="banner__content">
                                <div class="wysiwyg wysiwyg_secondary">
                                    <h3>Aktuelle Vergaben</h3>
                                    <p>
                                        Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam
                                        nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam
                                        erat
                                    </p>
                                </div>
                            </div>
                            <div class="banner__action">
                                <a href="#" class="btn btn_tertiary">
                                    <span class="btn__text">Zu den Vergaben</span>
                                </a>
                            </div>
                        </div>
                        <div class="banner__item">
                            <div class="banner__content">
                                <div class="wysiwyg wysiwyg_secondary">
                                    <h3>Aktuelle Vergaben</h3>
                                    <p>
                                        Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam
                                        nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam
                                        erat
                                    </p>
                                </div>
                            </div>
                            <div class="banner__action">
                                <a href="#" class="btn btn_tertiary">
                                    <span class="btn__text">Zu den Vergaben</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</section>