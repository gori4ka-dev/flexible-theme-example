<?php
/**
 * $channels - array list social links
 * $share - \MIA\Theme\Share object
 */
?>
<style>
    .tooltip {
        position: relative;
        display: inline-block;
    }

    .tooltip .tooltiptext {
        visibility: hidden;
        width: 140px;
        background-color: #555;
        color: #fff;
        text-align: center;
        border-radius: 6px;
        padding: 5px;
        position: absolute;
        z-index: 1;
        bottom: 150%;
        left: 50%;
        margin-left: -75px;
        opacity: 0;
        transition: opacity 0.3s;
    }

    .tooltip .tooltiptext::after {
        content: "";
        position: absolute;
        top: 100%;
        left: 50%;
        margin-left: -5px;
        border-width: 5px;
        border-style: solid;
        border-color: #555 transparent transparent transparent;
    }

    .tooltip:hover .tooltiptext {
        visibility: visible;
        opacity: 1;
    }
</style>
<div class="widgetSocials">
    <div class="socials">
        <ul class="socials__list">
            <li class="socials__item">
                <a href="#"
                   onclick="javascript:mia_widget_social_popup('<?php echo $share->shareTo( 'facebook' ); ?>');"
                   class="socials__link">
                    <svg xmlns="http://www.w3.org/2000/svg" width="26.16" height="26.002" viewBox="0 0 26.16 26.002">
                        <path id="Icon_awesome-facebook" data-name="Icon awesome-facebook"
                              d="M26.722,13.643A13.08,13.08,0,1,0,11.6,26.564V17.424H8.276V13.643H11.6V10.761c0-3.278,1.951-5.089,4.94-5.089a20.13,20.13,0,0,1,2.928.255V9.145h-1.65a1.89,1.89,0,0,0-2.131,2.043v2.455h3.628l-.58,3.781H15.686v9.141A13.085,13.085,0,0,0,26.722,13.643Z"
                              transform="translate(-0.563 -0.563)" fill="#27348a"></path>
                    </svg>

                </a>
            </li>
            <li class="socials__item">
                <a href="#" onclick="javascript:mia_widget_social_popup('<?php echo $share->shareTo( 'twitter' ); ?>');"
                   class="socials__link">
                    <svg xmlns="http://www.w3.org/2000/svg" width="27" height="21.929" viewBox="0 0 27 21.929">
                        <path id="Icon_awesome-twitter" data-name="Icon awesome-twitter"
                              d="M24.225,8.846c.017.24.017.48.017.72A15.636,15.636,0,0,1,8.5,25.31,15.638,15.638,0,0,1,0,22.826a11.447,11.447,0,0,0,1.336.069,11.082,11.082,0,0,0,6.87-2.364,5.543,5.543,0,0,1-5.174-3.838,6.978,6.978,0,0,0,1.045.086,5.853,5.853,0,0,0,1.456-.188A5.534,5.534,0,0,1,1.1,11.159V11.09a5.573,5.573,0,0,0,2.5.7,5.542,5.542,0,0,1-1.713-7.4,15.729,15.729,0,0,0,11.41,5.791,6.247,6.247,0,0,1-.137-1.268,5.539,5.539,0,0,1,9.577-3.786,10.9,10.9,0,0,0,3.512-1.336,5.519,5.519,0,0,1-2.433,3.049A11.093,11.093,0,0,0,27,5.985a11.9,11.9,0,0,1-2.775,2.861Z"
                              transform="translate(0 -3.381)" fill="#27348a"></path>
                    </svg>

                </a>
            </li>
            <li class="socials__item">
                <a href="#" onclick="javascript:mia_widget_social_popup('<?php echo $share->shareTo( 'email' ); ?>');"
                   class="socials__link">
                    <svg xmlns="http://www.w3.org/2000/svg" width="27" height="20.25" viewBox="0 0 27 20.25">
                        <path id="Icon_awesome-envelope" data-name="Icon awesome-envelope"
                              d="M26.488,11.187a.317.317,0,0,1,.512.248V22.219a2.532,2.532,0,0,1-2.531,2.531H2.531A2.532,2.532,0,0,1,0,22.219V11.44a.315.315,0,0,1,.512-.248c1.181.918,2.747,2.083,8.126,5.991,1.113.812,2.99,2.521,4.862,2.51,1.883.016,3.8-1.73,4.867-2.51C23.746,13.275,25.307,12.1,26.488,11.187ZM13.5,18c1.223.021,2.985-1.54,3.871-2.183,7-5.078,7.53-5.521,9.144-6.787a1.262,1.262,0,0,0,.485-1v-1A2.532,2.532,0,0,0,24.469,4.5H2.531A2.532,2.532,0,0,0,0,7.031v1a1.27,1.27,0,0,0,.485,1c1.614,1.26,2.146,1.709,9.144,6.787C10.515,16.46,12.277,18.021,13.5,18Z"
                              transform="translate(0 -4.5)" fill="#27348a"></path>
                    </svg>

                </a>
            </li>
            <li class="socials__item tooltip">
                <a href="#" onclick="javascript:copyToClipboard('<?php echo get_permalink(); ?>');" class="socials__link">
                    <span class="tooltiptext" id="myTooltip">Copy to clipboard</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="27" height="27" viewBox="0 0 27 27">
                        <path id="Icon_awesome-link" data-name="Icon awesome-link"
                              d="M17.224,9.776a8.011,8.011,0,0,1,.019,11.316l-.019.02L13.68,24.656A8.016,8.016,0,0,1,2.344,13.32L4.3,11.363a.843.843,0,0,1,1.439.559,9.717,9.717,0,0,0,.511,2.78.849.849,0,0,1-.2.876l-.69.69a3.8,3.8,0,1,0,5.335,5.4L14.24,18.13a3.8,3.8,0,0,0,0-5.37,3.95,3.95,0,0,0-.545-.452.846.846,0,0,1-.366-.665,2.1,2.1,0,0,1,.617-1.572l1.11-1.11a.847.847,0,0,1,1.085-.091,8.041,8.041,0,0,1,1.082.907Zm7.432-7.432a8.025,8.025,0,0,0-11.336,0L9.776,5.888l-.019.02a8.017,8.017,0,0,0,1.1,12.223.847.847,0,0,0,1.085-.091l1.11-1.11a2.1,2.1,0,0,0,.617-1.572.846.846,0,0,0-.366-.665,3.95,3.95,0,0,1-.545-.452,3.8,3.8,0,0,1,0-5.37L16.3,5.327a3.8,3.8,0,1,1,5.335,5.4l-.69.69a.849.849,0,0,0-.2.876,9.717,9.717,0,0,1,.511,2.78.843.843,0,0,0,1.439.559l1.957-1.957a8.024,8.024,0,0,0,0-11.336Z"
                              transform="translate(0 0)" fill="#27348a"></path>
                    </svg>

                </a>
            </li>
        </ul>
    </div>
</div>
<script>
    function copyToClipboard($text) {
        var $temp = jQuery("<input>");
        jQuery("body").append($temp);
        $temp.val($text).select();
        document.execCommand("copy");
        $temp.remove();
    }

    mia_widget_social_popup = function (url) {
        // set left and top position
        var popupWidth = 500,
            popupHeight = 400,
            // fix dual screen mode
            dualScreenLeft = window.screenLeft != undefined ? window.screenLeft : screen.left,
            dualScreenTop = window.screenTop != undefined ? window.screenTop : screen.top,
            width = window.innerWidth ? window.innerWidth : document.documentElement.clientWidth ? document.documentElement.clientWidth : screen.width,
            height = window.innerHeight ? window.innerHeight : document.documentElement.clientHeight ? document.documentElement.clientHeight : screen.height,
            // calculate top and left position
            left = ((width / 2) - (popupWidth / 2)) + dualScreenLeft,
            top = ((height / 2) - (popupHeight / 2)) + dualScreenTop,

            // show popup
            shareWindow = window.open(url, 'targetWindow', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=' + popupWidth + ', height=' + popupHeight + ', top=' + top + ', left=' + left);

        // Puts focus on the newWindow
        if (window.focus) {
            shareWindow.focus();
        }
    }
</script>