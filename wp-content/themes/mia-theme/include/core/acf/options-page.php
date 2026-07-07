<?php
// add nep page Theme Options
if ( function_exists( 'acf_add_options_sub_page' ) ) {
	acf_add_options_sub_page( array(
		'title'  => 'Theme Einstellungen',
		'parent' => 'themes.php',
		'slug'   => 'theme-option'
	) );
	add_action( 'admin_bar_menu', 'acf_admin_bar_menu_theme_option', 100 );
	function acf_admin_bar_menu_theme_option( $admin_bar ) {
		$admin_bar->add_menu( array(
			'id'    => 'theme-settings',
			'title' => 'Theme Einstellungen',
			'href'  =>  admin_url( 'admin.php?page=theme-option' ),
			'meta'  => array(
				'title' => __( 'Theme Einstellungen' ),
			),
		) );
	}
}