jQuery(function ($) {
    /*****************************************************************
     ******************** Preview Layout  ****************************
     *****************************************************************/
    $(document).on('hover mouseover', '.acf-fc-popup li a', function () {
        var $el = $(this);
        var $parent = $el.parents('.acf-fc-popup');
        var $filename = $el.attr('data-layout');
        if ($parent.find('.preview').length > 0) {
            if ($filename === 'navigation-anchor') {
                $parent.find('.preview').html('<div class="inner-preview"><img src="' + acf_ext.upload + $filename + '.gif"/></div>')
            } else {
                $parent.find('.preview').html('<div class="inner-preview"><img src="' + acf_ext.upload + $filename + '.png"/></div>')
            }
        } else {
            $parent.append('<div class="preview"><div class="inner-preview"><img src="' + acf_ext.upload + $filename + '.png"/></div></div>')
        }
    });
    /*Admin Category Tree*/
    $('ul.categorychecklist li').each(function () {

        if ($(this).find('ul').length) {
            $(this).addClass('is-parent');

            var count_childs = 0;
            var count_selected = 0;
            count_childs = $(this).find("input").length - 1;

            if ($(this).find("input:checked").length) {
                $(this).addClass('open');
                count_selected = $(this).find("input:checked").length;
            }

            $(this).prepend('<span class="toggler"></span><span class="counter">(' + count_childs + ')</span>')
        }

    });
    $('ul.categorychecklist li .toggler, ul.categorychecklist li .counter').click(function () {
        $(this).parent().toggleClass('open');
    });


});

(function ($) {
    'use strict';

    if (window.acf) {

        window.acf.addAction('ready_field/type=flexible_content', function (field) {
            var hidden_layouts = window.acf_hide_layout_options.hidden_layouts[field.data.key];

            // for each layout in the flexible field
            field.$el.find('.layout').each(function (i, element) {
                var $el = $(element),
                    $controls = $el.find('.acf-fc-layout-controls'),
                    index = $el.attr('data-id'),
                    name = 'acf[' + field.data.key + '][' + index + '][acf_hide_layout]',
                    in_array = -1 !== $.inArray(index, hidden_layouts),
                    is_hidden = in_array && 'acfcloneindex' !== index;

                var $input = $('<input>', {
                    type: 'hidden',
                    name: name,
                    class: 'acf-hide-layout',
                    value: is_hidden ? '1' : '0',
                });

                var $action = $('<a>', {
                    'data-index': index,
                    'data-name': 'hide-layout',
                    href: '#',
                    title: window.acf_hide_layout_options.i18n.hide_layout,
                    class: 'acf-icon dashicons acf-hide-layout small light acf-js-tooltip',
                });

                $action.prepend($input);
                $controls.prepend($action);

                if (is_hidden) {
                    $el.addClass('acf-layout-hidden');
                }
            });
        });
    }

    $(document).on('click', '.acf-hide-layout', function () {
        var $el = $(this),
            $layout = $el.parents('.layout'),
            $input = $el.find('.acf-hide-layout'),
            value = $input.val(),
            newValue = value === '1' ? '0' : '1';

        $input.val(newValue);
        $layout.toggleClass('acf-layout-hidden', newValue);
    });

})(jQuery);
// (function ($) {
//     'use strict';
//
//     if (window.acf) {
//
//         window.acf.addAction('ready_field/type=flexible_content', function (field) {
//
//             // for each layout in the flexible field
//             field.$el.find('.layout').each(function (i, element) {
//                 var $el = $(element),
//                     $controls = $el.find('.acf-fc-layout-controls'),
//                     index = $el.attr('data-id'),
//                     name = 'acf[' + field.data.key + '][' + index + '][acf_hide_layout]',
//                     in_array = -1 !== $.inArray(index, hidden_layouts),
//                     is_hidden = in_array && 'acfcloneindex' !== index;
//
//                 var $input = $('<input>', {
//                     type: 'hidden',
//                     name: name,
//                     class: 'acf-hide-layout',
//                     value: is_hidden ? '1' : '0',
//                 });
//
//                 var $action = $('<a>', {
//                     'data-index': index,
//                     'data-name': 'hide-layout',
//                     href: '#',
//                     title: window.acf_hide_layout_options.i18n.hide_layout,
//                     class: 'acf-icon dashicons acf-hide-layout small light acf-js-tooltip',
//                 });
//
//                 $action.prepend($input);
//                 $controls.prepend($action);
//
//
//             });
//         });
//     }
// })(jQuery);