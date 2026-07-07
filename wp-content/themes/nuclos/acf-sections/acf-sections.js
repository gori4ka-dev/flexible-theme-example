jQuery(document).ready(function ($) {
    var filter_glossar_anchor = function () {
        var speed = 1000;
        var top_offset = 180;
        var top_offset_mobil = 200;
        $('a[href^="#"].glossar').on('click', function (event) {
            event.preventDefault();
            var id = $(this).attr("href");
            var target = $(id);
            if (target.length) {
                if ($(window).width() < 600) {
                    //for mobil
                    $('html, body').animate({scrollTop: target.offset().top - (top_offset_mobil)}, speed);
                } else {
                    //for pc
                    $('html, body').animate({scrollTop: target.offset().top - (top_offset)}, speed);
                }
            }
        });
    }
    filter_glossar_anchor();

    if ($('.section[data-section="stellenangebote"]').length) {
        var ajax_url = _wpUtilSettings.ajax.url;
        var stellenangebote_block = $('.section[data-section="stellenangebote"] .articles-block');
        var pagination_block = $('.section[data-section="stellenangebote"] .pagination-block');
        var speed = 1000;
        var top_offset = 200;
        var top_offset_mobil = 120;
        var target = $(stellenangebote_block);
        $(document).on('click', '.section[data-section="stellenangebote"] .pagination-block [data-paged]', function (e) {
            e.preventDefault();
            var paged = $(this).attr('data-paged');
            window.stellenangebote__args.paged = paged;
            $.ajax({
                url: ajax_url, // AJAX handler
                data: {'action': 'mia_get_filterd_posts', 'args': stellenangebote__args},
                type: 'POST',
                dataType: 'json',
                beforeSend: function (xhr) {
                },
                success: function (response) {
                    if (response.success) {
                        stellenangebote_block.append(response.data.html.items);
                        pagination_block.html(response.data.html.pagination);
                        if (0) {
                            if ($(window).width() < 600) {
                                //for mobil
                                $('html, body').animate({scrollTop: target.offset().top - (top_offset_mobil)}, speed);
                            } else {
                                //for pc
                                $('html, body').animate({scrollTop: target.offset().top - (top_offset)}, speed);
                            }
                        }
                    }
                }
            });
            return false;
        });
    }
    if ($('.section[data-section="pressemittelung"]').length) {
        var ajax_url = _wpUtilSettings.ajax.url;
        var pressemittelung_block = $('.section[data-section="pressemittelung"] .articles-block');
        var pagination_block = $('.section[data-section="pressemittelung"] .pagination-block');
        var speed = 1000;
        var top_offset = 200;
        var top_offset_mobil = 120;
        var target = $(pressemittelung_block);
        $(document).on('click', '.section[data-section="pressemittelung"] .pagination-block [data-paged]', function (e) {
            e.preventDefault();
            var paged = $(this).attr('data-paged');
            window.pressemittelung__args.paged = paged;
            $.ajax({
                url: ajax_url, // AJAX handler
                data: {'action': 'mia_get_filterd_posts', 'args': pressemittelung__args},
                type: 'POST',
                dataType: 'json',
                beforeSend: function (xhr) {
                },
                success: function (response) {
                    if (response.success) {
                        pressemittelung_block.append(response.data.html.items);
                        pagination_block.html(response.data.html.pagination);
                        if (0) {
                            if ($(window).width() < 600) {
                                //for mobil
                                $('html, body').animate({scrollTop: target.offset().top - (top_offset_mobil)}, speed);
                            } else {
                                //for pc
                                $('html, body').animate({scrollTop: target.offset().top - (top_offset)}, speed);
                            }
                        }
                    }
                }
            });
            return false;
        });
    }
    $(document).on('click', '.link-refresh', function (e) {
        e.preventDefault();
        window.location.reload();
        return false;
    });
});

if (0) {
    document.addEventListener('wpcf7submit', function (event) {
        dataLayer.push({
            'event': 'wpcf7successfulsubmit', // Use 'wpcf7successfulsubmit' as a custom event in Google Tag Manager
            'CF7FormId': event.detail.contactFormId // Passes the ID of the Contact Form 7 form
        });
    }, false);
}