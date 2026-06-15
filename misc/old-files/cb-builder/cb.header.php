<?php

// Required files
require_once dirname(dirname(__FILE__)) . '/cb-builder/cb.init.wp.php';
require_once WPBD_PATH . '/includes/template_functions.php';
require_once WPBD_PATH . '/cb.multi.php';
if (IS_MULTI){
	require_once WPBD_PATH . '/multisite/includes/template_functions.php';
}

// Sanitize get requests
function cb_clean_get_parameters($str) 
{
	$str = strip_tags($str);
	$str = htmlspecialchars($str, ENT_QUOTES);
	$str = preg_replace('/[^-a-zA-Z0-9_]/', '', $str);
	return ($str);
}

// Set variables
$settings_detail = cb_get_settings_detail();
$theme_detail = cb_get_theme_detail();
if (IS_MULTI){
	$settings_detail_mu = get_mu_settings_details();
	$theme_detail_mu = cb_get_theme_details_mu();
}

// Set cache
if ($theme_detail['cache_index'] == 1){

	error_reporting(0);

	// Set cache
	$requested_url = trim(rtrim($_SERVER['REQUEST_URI'], '/'));
	if (!empty($requested_url)){
		$query = trim(ltrim($_SERVER['REQUEST_URI'], '/')) . '.cache';
	}
	else {
		$query = basename($_SERVER['PHP_SELF']) . '.cache';
	}

	if (substr_count($query, '.') <= 2) {
		$encoded_name = base64_encode($query);
		$file_name = md5($query);
		$cache_file = dirname(dirname(__FILE__)) . '/cache/' . $file_name;
	}

	$cache_time = $theme_detail['cache_time'];
	if(file_exists($cache_file) && time() - $cache_time <= filemtime($cache_file)){
		$c = @file_get_contents($cache_file);
		echo $c;
  		exit;
	} 
	else {
		unlink($cache_file);
	}

	ob_start();
}

// Set page
if(strpos($_SERVER['REQUEST_URI'], '/page/')!==false){
	$cb_page = str_replace('/', '', str_replace('/page/', '', strstr($_SERVER['REQUEST_URI'], '/page/')));
}

// Sanitize variables
$cb_page = cb_clean_get_parameters($cb_page);
if(!is_numeric($cb_page)) {$cb_page = '';}

if($cb_page <= 0) {$cb_page = 1;}
$cb_start_from = ($cb_page - 1) * $settings_detail['number_of_thumbs']; 

// Set current url
$cb_reload = $settings_detail['current_url'] . $settings_detail['sub_directory_folder'] . '/';

// Set category
if(strpos($_SERVER['REQUEST_URI'], '/page/')!==false && strpos($_SERVER['REQUEST_URI'], '/category/')!==false){
	$str = substr($_SERVER['REQUEST_URI'], 0, strpos($_SERVER['REQUEST_URI'], 'page'));
	$cb_category = str_replace('/', '', str_replace('/category/', '', $str));
}
else if(strpos($_SERVER['REQUEST_URI'], '/category/')!==false) {
	$cb_category = str_replace('/', '', str_replace('/category/', '', $_SERVER['REQUEST_URI']));
}

// Sanitize variables
$cb_category = cb_clean_get_parameters($cb_category);

// Remove sub
if(!empty($cb_category) && !empty($settings_detail['sub_directory_folder'])){
	$cb_category = str_replace($settings_detail['sub_directory_folder'], '', '/' . $cb_category);
}

// Set global
global $count;
global $array_model;
global $array_catego_gender;
global $query;

// Set snippets
if (!empty($cb_category)){$category_snippet = str_replace('-', ' ', $cb_category);} else {$category_snippet = '';}
if (!empty($cb_page) && $cb_page != 1){$page_snippet = 'Page ' . $cb_page;} else {$page_snippet = '';}

// Validate tag filtering
if ($settings_detail['enable_tag_filtering'] == 1){

	// Set online models count
	$count = cb_count_online_models_tag_filtering($settings_detail['tag_filter'], $settings_detail);
	$online_models = number_format($count, 0);
}
else {
	// Set online models count
	cb_main_online_model_snippet($cb_category, $settings_detail);
	$online_models = number_format($count, 0);
}

// Set theme path
$theme_directory = '/cb-builder/theme/' . $theme_detail['select_theme'];

// Set common
if (IS_MULTI){
	cb_build_index_common();
}

?>