<?php

// Required files
require_once '../cb-builder/cb.init.wp.php';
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
}

// Set cache
if ($settings_detail_mu['cache_tag'] == 1){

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
		$cache_file = dirname(__FILE__) . '/cache/' . $file_name;
	}

	$cache_time = $settings_detail_mu['cache_time_tag'];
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

// Set tag
if(strpos($_SERVER['REQUEST_URI'], '/page/')!==false && strpos($_SERVER['REQUEST_URI'], '/tag/')!==false){
	$str = substr($_SERVER['REQUEST_URI'], 0, strpos($_SERVER['REQUEST_URI'], 'page'));
	$cb_tag = str_replace('/', '', str_replace('/tag/', '', $str));
}
else if(strpos($_SERVER['REQUEST_URI'], '/tag/')!==false) {
	$cb_tag = str_replace('/', '', str_replace('/tag/', '', $_SERVER['REQUEST_URI']));
}

// Sanitize variables
$cb_tag = cb_clean_get_parameters($cb_tag);

if (!IS_MULTI){

	// Set global
	global $count;
	global $array_model;
	global $array_catego_gender;
	global $query;
}

// Set snippets
if (!empty($cb_tag)){$category_snippet = str_replace('-', ' ', $cb_tag);} else {$category_snippet = '';}
if (!empty($cb_page) && $cb_page != 1){$page_snippet = 'Page ' . $cb_page;} else {$page_snippet = '';}

if (!IS_MULTI){

	// Set online models count
	$cat_array = array();
	$cat_array = cb_get_tag_category_targeting();
	$count = cb_count_online_models_tag_page($cb_tag, $cat_array, $settings_detail);
	$online_models = number_format($count, 0);
}

// Set theme path
$theme_directory = '/cb-builder/theme/' . $theme_detail['select_theme'];

?>