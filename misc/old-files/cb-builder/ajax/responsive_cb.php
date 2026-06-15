<?php

// Set display errors
error_reporting(0);

// Required files
require_once dirname(dirname(__FILE__)) . '/cb.init.wp.php';

// Select
global $maindb;
$result = mysqli_query($maindb, "SELECT affiliate_url, white_label_url, select_aggregator, program_type, tracking_code FROM cb_script_settings WHERE entry_id='1'");
$settings_details = mysqli_fetch_assoc($result);

// Set variables
$white_label_url = $settings_details['white_label_url'];
$affid = $settings_details['affiliate_url'];
$select_aggregator = $settings_details['select_aggregator'];
$program_type = $settings_details['program_type'];
$tracking_code = $settings_details['tracking_code'];

// Site URL
if ($select_aggregator == 1) {

	if (strpos($white_label_url, 'http://www.')!==false){
		$white_label_url = str_replace('http://www.', '', $white_label_url);
		$white_label_url = str_replace('/', '', $white_label_url);
	}
	else if (strpos($white_label_url, 'https://www.')!==false){
		$white_label_url = str_replace('https://www.', '', $white_label_url);
		$white_label_url = str_replace('/', '', $white_label_url);
	}
	else if (strpos($white_label_url, 'http://')!==false){
		$white_label_url = str_replace('http://', '', $white_label_url);
		$white_label_url = str_replace('/', '', $white_label_url);
	}
	else if (strpos($white_label_url, 'https://')!==false){
		$white_label_url = str_replace('https://', '', $white_label_url);
		$white_label_url = str_replace('/', '', $white_label_url);
	}

	$site_url = $white_label_url;
}
else {
	$site_url = 'chaturbate.com';
}

// Program type
if ($program_type == 1) {
	$tour = 'Jrvi';
}
else {
	$tour = '9oGW';
}

// Tracking code
if (!empty($tracking_code)) {
	$track = $tracking_code;
}
else {
	$track = 'embed';
}

?>