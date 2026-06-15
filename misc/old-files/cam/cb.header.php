<?php

// Required files
require_once '../cb-builder/cb.init.wp.php';
require_once WPBD_PATH . '/includes/template_functions.php';
require_once WPBD_PATH . '/cb.multi.php';
if (IS_MULTI){
	require_once WPBD_PATH . '/multisite/includes/template_functions.php';
}

// Sanitize get requests
function cb_clean_get_parameters($str, $sort) 
{
	$str = strip_tags($str);
	$str = htmlspecialchars($str, ENT_QUOTES);
	switch($sort){
	case '2':
		$allowed = "/[^\p{L}\p{Nd}\\040\\-\\#\\!\\_\\@\\%\\*\\xF1]/i";
		$str = preg_replace($allowed, '', $str);
		break;
	default:
		$str = preg_replace('/[^-a-zA-Z0-9_]/', '', $str);
		break;
	}
	return ($str);
}

// Sanitize variables
$cb_get_search = cb_clean_get_parameters($_GET['search'], '1');

if (IS_MULTI){
	$split = explode('/', $_GET['url']);
	$cb_get_url = $split[1];
	$cb_get_url = cb_clean_get_parameters($cb_get_url, '2');
}
else {
	$cb_get_url = cb_clean_get_parameters($_GET['url'], '2');
}

// Get URL
if(!empty($cb_get_search)){
	$cb_url = str_replace('/', '', $cb_get_search);
}
else {
	$cb_url = str_replace('/', '', $cb_get_url);
}

// Set variables
global $use_backup_files;
global $cam_site;
$model_exists = true;
$settings_detail = cb_get_settings_details();
$theme_detail = cb_get_theme_detail();
$script_detail = cb_get_script_details();

if (IS_MULTI){
	$settings_detail_mu = get_mu_settings_details();
	$theme_detail_mu = cb_get_theme_details_mu();
}

// Set cam sites
if (IS_MULTI){
	$cam_site = $split[0];
	$cam_site = cb_clean_get_parameters($cam_site, '2');
	$cam_site = cb_convert_cam_site_name($cam_site);
	$settings_details['cam_site'] = $cam_site;
	$script_det = cb_get_settings_by_sites_mu($cam_site);
	$script_detail['select_aggregator'] = $script_det['select_aggregator'];
	$script_detail['program_type'] = $script_det['program_type'];
	$script_detail['white_label_url'] = $script_det['white_label_url'];
	$script_detail['affiliate_url'] = $script_det['affiliate_url'];
	$script_detail['tracking_code'] = $script_det['tracking_code'];
	$script_detail['cam_site'] = $cam_site;
}
else {
	$cam_site = $settings_detail['cam_site'];
}

// Set search
if (IS_MULTI && !empty($_GET['search'])){
	$cam_site = cb_get_search_cam_site_id($cb_get_search);
}

// Set cache
if ($theme_detail['cache_gallery'] == 1){

	error_reporting(0);

	// Set cache
	if (!empty($_SERVER['QUERY_STRING'])){
		$query = '?' . $_SERVER['QUERY_STRING'];
	}
	else {
		$query = '';
	}

	$encoded_name = base64_encode(basename($_SERVER['PHP_SELF']) . $query);
	$file_name = md5($encoded_name);
	$cache_file = dirname(__FILE__) . '/cache/' . $file_name . '.cache';
	$cache_time = $theme_detail['cache_time_gallery'];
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

// Validate if model exist
$display_404 = false;
$model_data = cb_validate_model_status($cb_url, $script_detail, $cam_site);
$gallery_title = ucfirst($model_data['gallery_title']);
$shortcode = $model_data['model_detail'];
$custom = $model_data['custom_content'];

// Check model status
if ($shortcode && count($shortcode) > 0 && $shortcode['model_status'] == 0){
	header('location: ' . $settings_detail['current_url']);
}

// Check model status again
if (!cb_validate_model_status_again($cb_url, $shortcode['model_name'], $cam_site)){
	header('location: ' . $settings_detail['current_url']);
}

// Set variables
if (!$gallery_title || empty($gallery_title) || !$shortcode || count($shortcode) < 1){

	if ($settings_detail['display_filler_404'] != 1) {
		$gallery_title = 'Page not found';
	}
	else {
		$gallery_title = ucwords(str_replace('-', ' ', $cb_url));
	}

	$model_exists = false;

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
}
else {
	// Get model content
	$model_details = cb_build_gallery_content($custom, $shortcode, $settings_detail['use_spinned_text'], $script_detail, $cam_site); 

	if (IS_MULTI){

		// Set online models count
		$count = cb_quick_online_count_mu();
		$online_models = number_format($count, 0);
	}
	else {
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
	}
}

// Set theme path
$theme_directory = '/cb-builder/theme/' . $theme_detail['select_theme'];

// Set nofollow
if ($theme_detail['no_follow_aff_links'] == 1){
	$nofollow = '';
}
else {
	$nofollow = ' rel="nofollow"';
}

// Validate LJ banned coutries
if ( in_array($cam_site, array(3, 10, 11, 12, 13)) ) {

	// Get model name & list
	$list = cb_get_model_banned_list($shortcode['model_name'], $cam_site);

	// Set geo detect	
	global $country_code;
	global $country_region;

	if (IS_MULTI){
		$geo_data = cb_get_geo_localisation();
		$country_code = $geo_data['country_code'];
		$country_region = $geo_data['country_region'];
	}

	// Validate banned countries
	if (cb_gallery_banned_countries($list, $country_code, $country_region)){
		header('location: ' . $settings_detail['current_url']);
	}
}

// Force 404
if (IS_MULTI){
	if (empty($cam_site) || $cam_site < 1){
		$gallery_title = 'Page not found';
		$model_exists = false;
		$display_404 = true;
	}
}

?>