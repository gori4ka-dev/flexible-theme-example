<?php
add_action('wp_ajax_mia_get_filterd_posts', 'mia_get_filterd_posts');
add_action('wp_ajax_nopriv_mia_get_filterd_posts', 'mia_get_filterd_posts');
add_action('wp_ajax_mia_increase_download', 'mia_increase_download');
add_action('wp_ajax_nopriv_mia_increase_download', 'mia_increase_download');
add_action('init', 'register_post_type_referenzen');

function register_post_type_referenzen()
{
    if (0) {
        register_post_type('projektmanagement', array(
            'labels' => array(
                'name' => 'Projektmgmt',
            ),
            'public' => true,
            'publicly_queryable' => true,
            'show_ui' => true,
            'show_in_menu' => true,
            'query_var' => true,
            'rewrite' => true,
            'capability_type' => 'post',
            'has_archive' => true,
            'hierarchical' => false,
            'menu_position' => null,
            'supports' => array('title')
        ));
        register_post_type('stadtentwicklung', array(
            'labels' => array(
                'name' => 'Stadtentwicklung',
            ),
            'public' => true,
            'publicly_queryable' => true,
            'show_ui' => true,
            'show_in_menu' => true,
            'query_var' => true,
            'rewrite' => true,
            'capability_type' => 'post',
            'has_archive' => true,
            'hierarchical' => false,
            'menu_position' => null,
            'supports' => array('title')
        ));
        register_post_type('immobilienmanagement', array(
            'labels' => array(
                'name' => 'Immobilienmgmt',
            ),
            'public' => true,
            'publicly_queryable' => true,
            'show_ui' => true,
            'show_in_menu' => true,
            'query_var' => true,
            'rewrite' => true,
            'capability_type' => 'post',
            'has_archive' => true,
            'hierarchical' => false,
            'menu_position' => null,
            'supports' => array('title')
        ));

        register_taxonomy('projektmanagement_cat', array('projektmanagement'), array(
            'hierarchical' => true,
            'labels' => array(
                'name' => 'Category',
            ),
            'show_ui' => true,
            'query_var' => true,
            'show_admin_column' => true,
            'rewrite' => array('slug' => 'category'),
        ));
        register_taxonomy('stadtentwicklung_cat', array('stadtentwicklung'), array(
            'hierarchical' => true,
            'labels' => array(
                'name' => 'Category',
            ),
            'show_ui' => true,
            'query_var' => true,
            'show_admin_column' => true,
            'rewrite' => array('slug' => 'category'),
        ));
        register_taxonomy('immobilienmanagement_cat', array('immobilienmanagement'), array(
            'hierarchical' => true,
            'labels' => array(
                'name' => 'Category',
            ),
            'show_ui' => true,
            'query_var' => true,
            'show_admin_column' => true,
            'rewrite' => array('slug' => 'category'),
        ));
    }
    register_post_type('stellenangebote', array(
        'labels' => array(
            'name' => 'Stellenübersicht',
        ),
        'public' => false,
        'publicly_queryable' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'query_var' => true,
        'capability_type' => 'post',
        'hierarchical' => false,
        'menu_position' => null,
        'supports' => array('title')
    ));
    register_post_type('nuclos', array(
        'labels' => array(
            'name' => 'Nuclos',
        ),
        'public' => false,
        'publicly_queryable' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'query_var' => true,
        'capability_type' => 'post',
        'hierarchical' => false,
        'menu_position' => null,
        'supports' => array('title', 'editor'),
    ));
    register_taxonomy('wpdmcategory', array('nuclos', 'wpdmpro'), array(
        'hierarchical' => true,
        'labels' => array(
            'name' => 'Category',
        ),
        'show_ui' => true,
        'query_var' => true,
        'show_admin_column' => true,
        'rewrite' => array('slug' => 'category'),
    ));
}

function mia_get_filterd_posts()
{
    $args = wp_unslash($_POST['args']);
    if ($args['post_type'] == 'post') {
        $items = new WP_Query($args);
        ob_start();
        foreach ($items->posts as $item) {
            Theme()->get_template_part('pressemittelung-item.php', [
                'title' => $item->post_title,
                'date' => get_the_date('', $item),
                'text' => strip_tags(Theme()->text_excerpt($item->post_content)),
                'link' => get_permalink($item->ID),
            ]);
        }
        $items_html = ob_get_clean();
        $pagination = new \MIA\Theme\Pagination($items);
        $pagination->set_paged($args['paged']);

        wp_send_json_success(array(
            'html' => [
                'items' => $items_html,
                'pagination' => $pagination->render('loadmore', [], 0),
            ],
            'max_num_pages' => $items->max_num_pages,
            'wp_query_object' => $items
        ));
    }
    if ($args['post_type'] == 'stellenangebote') {
        $items = new WP_Query($args);
        ob_start();
        foreach ($items->posts as $item) {
            Theme()->get_template_part('stellenangebote-item.php', [
                'title' => $item->post_title,
                'place' => get_field('place', $item->ID),
                'type' => get_field('type', $item->ID),
                'text' => get_field('text', $item->ID),
                'link' => get_field('link', $item->ID),
            ]);
        }
        $items_html = ob_get_clean();
        $pagination = new \MIA\Theme\Pagination($items);
        $pagination->set_paged($args['paged']);

        wp_send_json_success(array(
            'html' => [
                'items' => $items_html,
                'pagination' => $pagination->render('loadmore', [], 0),
            ],
            'max_num_pages' => $items->max_num_pages,
            'wp_query_object' => $items
        ));
    }
    if ($args['post_type'] == 'pressemittelung') {
        $items = new WP_Query($args);
        ob_start();
        foreach ($items->posts as $item) {
            Theme()->get_template_part('pressemittelung-item.php', [
                'title' => $item->post_title,
                'date' => get_the_date('', $item),
                'text' => Theme()->text_excerpt($item->post_content),
                'link' => get_permalink($item->ID),
            ]);
        }
        $items_html = ob_get_clean();
        $pagination = new \MIA\Theme\Pagination($items);
        $pagination->set_paged($args['paged']);

        wp_send_json_success(array(
            'html' => [
                'items' => $items_html,
                'pagination' => $pagination->render('loadmore', [], 0),
            ],
            'max_num_pages' => $items->max_num_pages,
            'wp_query_object' => $items
        ));
    }
}

function mia_increase_download()
{
    $__wpdm_download_count = get_post_meta($_POST['post_id'], '__wpdm_download_count', 1);
    update_post_meta($_POST['post_id'], '__wpdm_download_count', $__wpdm_download_count + 1);
}

add_filter('breadcrumb_trail_post_taxonomy', 'stesad_breadcrumb_trail_post_taxonomy');
function stesad_breadcrumb_trail_post_taxonomy($args)
{
    $args['projektmanagement'] = 'projektmanagement_cat';
    $args['stadtentwicklung'] = 'stadtentwicklung_cat';
    $args['immobilienmanagement'] = 'immobilienmanagement_cat';

    return $args;
}

add_filter('breadcrumb_trail_items', 'stesad_breadcrumb_trail_items', 10, 2);
function stesad_breadcrumb_trail_items($items, $args)
{
    if (is_singular('post')) {
        $first = array_shift($items);
        $last = array_pop($items);
        $title = get_post(100)->post_title;
        $link = get_permalink(100);
        $item = '<a href="' . $link . '">' . $title . '</a>';

        return array($first, $item, $last);
    }

    return $items;
}

add_shortcode('sprite', 'sprite');
/**
 * @param $atts array ['id'='','class'=>''];
 *
 * @return false|string
 */
function sprite($atts)
{
    $return = '';
    $atts = shortcode_atts(
        array(
            'id' => '',
            'class' => '',

        ),
        $atts,
        'sprite'
    );
    global $mia_stylesheet_directory_uri;
    ob_start();
    ?>
    <svg class="<?php echo $atts['class']; ?>">
        <use xlink:href="<?php echo $mia_stylesheet_directory_uri ?>/static/img/sprite.svg#<?php echo $atts['id']; ?>"></use>
    </svg>
    <?php
    $return = ob_get_clean();

    return $return;
}


add_filter('constructor_section_class', 'nuclos_constructor_section_class', 10, 2);
function nuclos_constructor_section_class($class, $data)
{
    if (!empty($class)) {
        $_class = explode(' ', $class);
        if (!empty($data['additional'])) {
            foreach ($data['additional'] as $item) {
                $_class[] = $item;
            }
        }
        $class = implode(' ', $_class);
    }

    return $class;
}

add_action('init', 'mia_show_post_meta');
function mia_show_post_meta()
{
    if (!empty($_GET['show_post_meta'])) {
        $meta = get_post_meta($_GET['show_post_meta']);
        echo "<pre>" . print_r($meta, true) . "</pre>";
        exit;
    }
}

function enable_extended_upload($mime_types = array())
{

    $mime_types['exe'] = 'application/exe';
    $mime_types['jar'] = 'application/java-jar';
    $mime_types['zip'] = 'application/zip';
    $mime_types['7zip'] = 'application/x-7z-compressed';
    $mime_types['7z'] = 'application/x-7z-compressed';

    return $mime_types;
}

add_filter('upload_mimes', 'enable_extended_upload');
global $mia_dynamic_popup;
$mia_dynamic_popup = [];
add_filter('template_include', function ($template) {
    if (is_bbpress()) {
        $templates = array(
            'bbpress.php'
        );
        if ($template_blog = locate_template($templates)) {
            $template = $template_blog;
        }
    }
    return $template;
});
//add_action('init', function () {
//    global $wpdb;
//    //download_der_pressemitteilung
//
//    $qw = $wpdb->get_results("SELECT t.ID, t.post_parent FROM {$wpdb->posts} t WHERE post_type = 'attachment' and post_mime_type = 'application/pdf' and post_parent != 0 ORDER BY post_mime_type DESC");
//    foreach ($qw as $item) {
//        update_post_meta($item->post_parent, 'download_der_pressemitteilung', $item->ID);
//    }
//});

add_filter('mia_post__item', 'class_mia_post__item', 10, 3);
function class_mia_post__item($class, $item, $data)
{
    $classes = explode(' ', $class);
    if (!empty($item['post_revert'])) {
        $classes = array_merge($classes, $item['post_revert']);
    }
    return implode(' ', $classes);
}

add_filter('wpcf7_mail_components', 'dacrosby_do_shortcodes_wpcf7_mail_body', 10, 2);
function dacrosby_do_shortcodes_wpcf7_mail_body($components, $number)
{
    $components['body'] = do_shortcode($components['body']);
    return $components;
}
add_shortcode('mia_contact_form_7_template', 'mia_contact_form_7_template');
function mia_contact_form_7_template($args,$content)
{
    ob_start();
    Theme()->get_template_part("pagination/{$args['template']}.php");
    $return = ob_get_clean();
    return $return;
}



/**
 * Add to list of allowed file extensions 
 * 
 * @param array $types Default allowed mime types
 */
function so_custom_mime_types( $types ) {
    // Add relevant extensions and types to the default array
    $types['jar'] = 'application/java-jar';
    $types['dmg'] = 'application/x-bzip2';  // This may be something different, depending on your .dmg
	$types['appImage'] = 'application/x-bzip2';  // This may be something different, depending on your .appImage


    return $types;
}
add_filter( 'mime_types', 'so_custom_mime_types' );