<?php
/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 * Priority 0 to make it available to lower priority callbacks.
 * @global int $content_width
 */
if (!function_exists('init_content_width')) {
	function init_content_width()
	{
		$GLOBALS['content_width'] = apply_filters('init_content_width', 640);
	}
}

/**
 * Remove site identity
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
if (!function_exists('remove_default_customizer_sections')) {
	function remove_default_customizer_sections($wp_customize)
	{
		// Xóa phần "Site Identity"
		// $wp_customize->remove_section('title_tagline');
		// Xóa phần "Colors"
		$wp_customize->remove_section('colors');
		// Xóa phần "Header Image"
		$wp_customize->remove_section('header_image');
		// Xóa phần "Background Image"
		$wp_customize->remove_section('background_image');
		// Xóa phần "Widgets"
		$wp_customize->remove_panel('widgets');
		// Xóa phần "Homepage Settings"
		$wp_customize->remove_section('static_front_page');
		// Xóa phần "Additional CSS"
		$wp_customize->remove_section('custom_css');
		// Xóa phần "Themes" hoặc "Active theme" (tuỳ WP version)
		$wp_customize->remove_section('themes');
	}
	
}
if (!function_exists('allow_svg_upload')) {
	// Cho phép upload SVG
	function allow_svg_upload($mimes)
	{
		$mimes['svg'] = 'image/svg+xml';
		return $mimes;
	}
	
}
if (!function_exists('reorder_admin_menu')) {
	function reorder_admin_menu($menu_order)
	{
		if (!$menu_order)
			return true;
		$new_order = [];
		foreach ($menu_order as $item) {
			if ($item !== 'upload.php') {
				$new_order[] = $item;
			}
			if ($item === 'edit.php?post_type=page') {
				$new_order[] = 'upload.php';
			}
		}
		return $new_order;
	}
}
/**
 * init admin script
 * add css, jquery, libs
 * @return void
 */
if (!function_exists('init_admin_scripts')) {
	function init_admin_scripts()
	{
		//load css
		wp_enqueue_style('def-css-style-admin', DEF_STYLE . '/custom-style-admin.min.css', array(), DEF_VERSION);
		add_editor_style(DEF_STYLE . '/custom-style-admin.min.css');
		//load js
		wp_enqueue_script('def-js-admin', DEF_SCRIPTS . '/admin.js', array(), DEF_VERSION);
	}
}





