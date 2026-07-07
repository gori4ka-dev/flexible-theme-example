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
});