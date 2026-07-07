jQuery(document).ready(function ($) {
    var ajax_url = _wpUtilSettings.ajax.url;
    $(document).on('click', '.download__action a[download]', function (e) {
        $.ajax({
            url: ajax_url, // AJAX handler
            data: {'action': 'mia_increase_download', 'post_id': $(this).attr('data-id')},
            type: 'POST',
        });
    });
    if ($("form").length) {
        if ($('.remove-element').length) {
            $('.remove-element').remove();
        }
    }
    document.addEventListener('wpcf7mailsent', function (event) {
        $('.tabs__item.tabs__item_active').removeClass('tabs__item_active');
        $('.tabs__item.success').addClass('tabs__item_active');
        $('.wpcf7-response-output').hide();
    }, false);

    if ($('.wpcf7-form-control-wrap[data-name^="checkbox"]').length) {
        $('.wpcf7-form-control-wrap[data-name^="checkbox"]').each(function () {
            setTimeout(function () {
                var check_input = $(this).find('input').addClass('custom-check__input');
                $(check_input).after($('.custom-check__ico.custom-check__ico_before', $(this)));
                $(check_input).after($('.custom-check__ico.custom-check__ico_after', $(this)));
            }, 1000);
        });

        $(".wpcf7-form-control-wrap").on("change", "input", function () {
            if ($(this).prop("checked")) {
                $(this).closest(".wpcf7-form-control-wrap").addClass("checked");
            } else {
                $(this).closest(".wpcf7-form-control-wrap").removeClass("checked");
            }

            if (!$(this).closest(".custom-check").find("input").prop('checked')) {
                $(this).closest(".custom-check").addClass("error");
            } else {
                $(this).closest(".custom-check").removeClass("error");
            }
        });
        $(document).on("click", ".wpcf7-submit", function () {
            if (!$(".tabs__item_active .custom-check").find("input").prop('checked')) {
                $(".tabs__item_active .custom-check").addClass("error");
            } else {
                $(".tabs__item_active .custom-check").removeClass("error");
            }
        });
    }
    $(".wp-block-image img").each(function () {
        $(this).wrap($('<a/>', {
            href: $(this).attr('src')
        }).attr('data-fancybox', 'gallery'));
    });
    $('').fancybox();
});