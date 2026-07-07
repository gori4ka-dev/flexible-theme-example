function include_script(url) {
    var script = document.createElement('script');
    script.src = window.location.origin + url;
    document.getElementsByTagName('head')[0].appendChild(script);
}

function include_style(url) {
    var style = document.createElement('style');
    style.src = url;
    document.getElementsByTagName('head')[0].appendChild(script);
}

include_script('/wp-content/themes/mia-theme/include/core/support/assets/support.js')

function mia($method, $request) {
    console.group('MIA');
    switch ($method) {
        case 'get':
            if($request)
            break;
        case 'say':
            if ($request === 'developer') {
                console.info('Mavlikhanov Igor');
            } else {
                console.info($request);
            }
    }
    console.groupEnd();
}