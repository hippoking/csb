<?php

// Required files
require_once '../cb-builder/cb.init.wp.php';
require_once WPBD_PATH . '/includes/template_functions.php';
require_once WPBD_PATH . '/cb.multi.php';
if (IS_MULTI){
	require_once WPBD_PATH . '/multisite/includes/template_functions.php';
}

// Set variables
$settings_detail = cb_get_settings_detail();
$theme_detail = cb_get_theme_detail();
if (IS_MULTI){
	$theme_detail_mu = cb_get_theme_details_mu();
}

if (IS_MULTI){

	// Set online models count
	$count = cb_quick_online_count_mu();
	$online_models = number_format($count, 0);
}
else {

	// Set online models count
	cb_main_online_model_snippet($cb_category, $settings_detail);
	$online_models = number_format($count, 0);
}

// Set theme path
$theme_directory = '/cb-builder/theme/' . $theme_detail['select_theme'];

?>