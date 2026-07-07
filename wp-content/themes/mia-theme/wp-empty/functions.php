<?php
add_action( 'wp_ajax_mia_get_filterd_posts', 'mia_get_filterd_posts' );
add_action( 'wp_ajax_nopriv_mia_get_filterd_posts', 'mia_get_filterd_posts' );
add_action( 'init', 'register_post_type_referenzen' );
function register_post_type_referenzen() {
	register_post_type( 'projektmanagement', array(
		'labels'             => array(
			'name' => 'Projektmgmt',
		),
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => true,
		'rewrite'            => true,
		'capability_type'    => 'post',
		'has_archive'        => true,
		'hierarchical'       => false,
		'menu_position'      => null,
		'supports'           => array( 'title' )
	) );
	register_post_type( 'stadtentwicklung', array(
		'labels'             => array(
			'name' => 'Stadtentwicklung',
		),
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => true,
		'rewrite'            => true,
		'capability_type'    => 'post',
		'has_archive'        => true,
		'hierarchical'       => false,
		'menu_position'      => null,
		'supports'           => array( 'title' )
	) );
	register_post_type( 'immobilienmanagement', array(
		'labels'             => array(
			'name' => 'Immobilienmgmt',
		),
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => true,
		'rewrite'            => true,
		'capability_type'    => 'post',
		'has_archive'        => true,
		'hierarchical'       => false,
		'menu_position'      => null,
		'supports'           => array( 'title' )
	) );

	register_taxonomy( 'projektmanagement_cat', array( 'projektmanagement' ), array(
		'hierarchical'      => true,
		'labels'            => array(
			'name' => 'Category',
		),
		'show_ui'           => true,
		'query_var'         => true,
		'show_admin_column' => true,
		'rewrite'           => array( 'slug' => 'category' ),
	) );
	register_taxonomy( 'stadtentwicklung_cat', array( 'stadtentwicklung' ), array(
		'hierarchical'      => true,
		'labels'            => array(
			'name' => 'Category',
		),
		'show_ui'           => true,
		'query_var'         => true,
		'show_admin_column' => true,
		'rewrite'           => array( 'slug' => 'category' ),
	) );
	register_taxonomy( 'immobilienmanagement_cat', array( 'immobilienmanagement' ), array(
		'hierarchical'      => true,
		'labels'            => array(
			'name' => 'Category',
		),
		'show_ui'           => true,
		'query_var'         => true,
		'show_admin_column' => true,
		'rewrite'           => array( 'slug' => 'category' ),
	) );
}

function mia_get_filterd_posts() {
	$args = wp_unslash( $_POST['args'] );
	if ( $args['post_type'] == 'post' ) {
		$items = new WP_Query( $args );
		ob_start();
		foreach ( $items->posts as $item ) {
			Theme()->get_template_part( "post-item.php", [
				'item' => $item,
			] );
		}
		$items_html = ob_get_clean();
		$pagination = new \MIA\Theme\Pagination( $items );
		$pagination->set_paged( $args['paged'] );

		wp_send_json_success( array(
			'html'            => [
				'items'      => $items_html,
				'pagination' => $pagination->render( 'main', 0 ),
			],
			'max_num_pages'   => $items->max_num_pages,
			'wp_query_object' => $items
		) );
	}
}

add_filter( 'breadcrumb_trail_post_taxonomy', 'stesad_breadcrumb_trail_post_taxonomy' );
function stesad_breadcrumb_trail_post_taxonomy( $args ) {
	$args['projektmanagement']    = 'projektmanagement_cat';
	$args['stadtentwicklung']     = 'stadtentwicklung_cat';
	$args['immobilienmanagement'] = 'immobilienmanagement_cat';

	return $args;
}

add_filter( 'breadcrumb_trail_items', 'stesad_breadcrumb_trail_items', 10, 2 );
function stesad_breadcrumb_trail_items( $items, $args ) {
	if ( is_singular( 'post' ) ) {
		$first = array_shift( $items );
		$last  = array_pop( $items );
		$title = get_post( 100 )->post_title;
		$link  = get_permalink( 100 );
		$item  = '<a href="' . $link . '">' . $title . '</a>';

		return array( $first, $item, $last );
	}

	return $items;
}