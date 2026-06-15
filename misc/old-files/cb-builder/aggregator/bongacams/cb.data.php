<?php

// Set display errors
error_reporting(0);
set_time_limit(0);

/**
 * LICENSE: By using the software, you agree to be bound by the terms of this license.
 * You must have purchase it from roboscripts.net to use the software.
 * The copyright holder retains all intellectual property rights to the software.
 * You are granted the right to install the software on one website.
 * You may not re-distribute (either freely, or for any kind of compensation) the software, 
 * in whole or in part, to any 3rd party. You expressly acknowledge and agree that use of
 * the software is at your sole risk. No warrantly is provided, either express or implied.
 *
 * @copyright 2016 Cam Site Builder
 * @license See license agreement in license.txt
 * @version 2.10
 * @link http://www.roboscripts.net/
 * @file available since Release 1.00
 */

// Required files
require_once dirname(dirname(dirname(__FILE__))) . '/cb.init.php';
require_once WPBD_PATH . '/includes/admin_functions.php';
require_once WPBD_PATH . '/aggregator/bongacams/cb.config.php';

// Check memory limit
if(RAISE_MEMORY_LIMIT) {
	$limit = str_replace(array('G', 'M', 'K'), array('000000000', '000000', '000'), ini_get('memory_limit'));
	if($limit < 64000000) {
		ini_set('memory_limit', '64M');
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_validate_cron_file() 
{
	$cron_file = dirname(__FILE__) . '/cron.dat';
	$max_time = MAX_TIME * 60;
	$left_time = number_format(MAX_TIME - (time() - filemtime($cron_file)) / 60, 1);

	if (file_exists($cron_file)){

		if(time() - $max_time > filemtime($cron_file)){

			// Save file
			file_put_contents(dirname(__FILE__) . '/cron.dat', time());

			return true;
		}

		echo "\n=================================\n";
		echo "Stopping - Aggregator is already running! \n";
		echo "Time left before next run: $left_time\n";
		echo "=================================\n";

		return false;
	}

	return true;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_fetch_images($url, $file_path) 
{
   	$out = fopen($file_path, 'wb');
   	if ($out == FALSE){

		echo "Could not create image\n";
		cb_write_errors('Could not create image', 'cb.bongacams.php');

		// End cron log
		cb_end_cron('cb.bongacams.php');

		// Delete cron file
		unlink(dirname(__FILE__) . '/cron.dat');

		exit(0);
   	}
   	$ch = curl_init();
   	curl_setopt($ch, CURLOPT_FILE, $out);
   	curl_setopt($ch, CURLOPT_HEADER, 0);
	curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 25);
	curl_setopt($ch, CURLOPT_TIMEOUT, 30);
	curl_setopt($ch, CURLOPT_VERBOSE, 0);
   	curl_setopt($ch, CURLOPT_URL, $url);   
   	curl_exec($ch);
   	curl_close($ch);
   	fclose($out);
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_download_images($img_target, $path_img, $download) 
{
	if ($download == 1){

		echo "\nDownloading image ...\n";
		cb_fetch_images($img_target, $path_img);
		echo "Image downloaded ...\n\n";

		// Validate image size
		list($width, $height) = getimagesize($path_img);

		$image_size = null;
		$image_size = @filesize($path_img);

		if (file_exists($path_img) && $width > 200 && $height > 200 && $image_size > 0){
			return true;
		}

		return false;
	}
	
	return true;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function convert_to_cm($inches) 
{
	return number_format((($inches * 2.54) / 100), 1, '.', '');
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////


function convert_to_feet($inches) 
{
	$feet = floor($inches / 12);
	$inches = ($inches % 12);
	return $feet ."'" . $inches . '"';
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function convert_pounds_to_kilograms($pounds)
{
	$kilograms = number_format(($pounds * 0.45359237), 0);
	return $kilograms;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function parse_cam_site_api()
{
	// Check cron file status
	if (!cb_validate_cron_file()){
		exit(0);
	}

	// Save cron file
	file_put_contents(dirname(__FILE__) . '/cron.dat', time());

	global $maindb;
	$array_catego = array();
	$array_model = array();
	$array_rejected = array();

	// [0] -  Select mu settings
	$mures = mysqli_query($maindb, "SELECT is_multi FROM mu_settings WHERE entry_id='1'");
	$mu_detail = mysqli_fetch_assoc($mures);
	$is_multi = $mu_detail['is_multi'];

	if ($is_multi == 1){

		// [1] -  Select script settings
		$scrtmures = mysqli_query($maindb, "SELECT affiliate_url FROM mu_site_settings WHERE entry_id='2'");
		$script_mu_detail = mysqli_fetch_assoc($scrtmures);
		$affiliate_id = $script_mu_detail['affiliate_url'];

		// [1] -  Select script settings
		$scrtres = mysqli_query($maindb, "SELECT image_folder, download_image, use_https FROM cb_script_settings WHERE entry_id='1'");
		$script_detail = mysqli_fetch_assoc($scrtres);
		$image_folder = $script_detail['image_folder'];
		$download_image = $script_detail['download_image'];
		$use_https = $script_detail['use_https'];
	}
	else {
		// [1] -  Select script settings
		$scrtres = mysqli_query($maindb, "SELECT image_folder, affiliate_url, download_image, use_https FROM cb_script_settings WHERE entry_id='1'");
		$script_detail = mysqli_fetch_assoc($scrtres);
		$image_folder = $script_detail['image_folder'];
		$affiliate_id = $script_detail['affiliate_url'];
		$download_image = $script_detail['download_image'];
		$use_https = $script_detail['use_https'];
	}

	// Mysql DB failsafe
	if (!$scrtres || !mysqli_num_rows($scrtres) || empty($affiliate_id) || !is_numeric($download_image)) {
		echo "No script settings found\n";
		cb_write_errors('No script settings found', 'cb.bongacams.php');

		// Delete cron file
		unlink(dirname(__FILE__) . '/cron.dat');

		return false;
	}

	if (substr_count($image_folder, '/') < 2) {
		echo "Wrong img path\n";
		cb_write_errors('Wrong img path', 'cb.bongacams.php');

		// Delete cron file
		unlink(dirname(__FILE__) . '/cron.dat');

		return false;
	}

	// [4] -  Select model array
	$cntres = mysqli_query($maindb, "SELECT model_name FROM cb_aggregator_content WHERE model_status='1' AND cam_site='2' LIMIT 20000");
	while ($model_detail = mysqli_fetch_array($cntres)) {
		$array_model[] = $model_detail['model_name'];
	}

	// [5] -  Select rejected model array
	$rjtres = mysqli_query($maindb, "SELECT model_name FROM cb_rejected_models");
	while ($rejected_detail = mysqli_fetch_array($rjtres)) {
		$array_rejected[] = $rejected_detail['model_name'];
	}

	// [6] -  Select cat targeting
	$catres = mysqli_query($maindb, "SELECT targeting_category FROM cb_category_targeting");
	while ($cat_detail = mysqli_fetch_array($catres)) {
		$array_catego[] = $cat_detail['targeting_category'];
	}

	// if HTTPS
	if ($use_https == 1){

		// API Url
		$url = 'https://ssl-tools.bongacams.com/promo.php?c=' . $affiliate_id . '&lang=en&&type=api&api_v=1&api_type=xml&categories[]=female&categories[]=male&categories[]=transsexual';
	}
	else {
		// API Url
		$url = 'http://tools.bongacams.com/promo.php?c=' . $affiliate_id . '&lang=en&type=api&api_type=xml&categories[]=female&categories[]=male&categories[]=transsexual';
	}

	echo "\n=================================\n";
	echo "Fetching: $url \n";
	echo "=================================\n";

	$curl = curl_init();
	curl_setopt($curl, CURLOPT_URL, $url);
	curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($curl, CURLOPT_TIMEOUT, 45);
	curl_setopt($curl, CURLOPT_HTTPHEADER, array (
	'Content-Type: application/xml; charset=utf-8',
	));
	$result = curl_exec($curl);
	$info = curl_getinfo($curl, CURLINFO_HTTP_CODE);
	$code = $info;
	curl_close ($curl);

	if($code != 200){
		echo "BongaCams API unreachable\n";
		cb_write_messages('BongaCams API unreachable', 'cb.bongacams.php');

		// Delete cron file
		unlink(dirname(__FILE__) . '/cron.dat');

     		return false;
	}

	$count = 1;

	// Parse XML file
	$xml = simplexml_load_string($result);

	// if HTTPS
	if ($use_https == 1){
		$performers = $xml->model;
	}
	else {
		$performers = $xml->online_models;
	}

	if (!empty($performers)){

		if ($is_multi == 1){

			// Save file
			file_put_contents(dirname(dirname(dirname(__FILE__))) . '/data/online_2.xml', $result);
		}
		else {
			// Save file
			file_put_contents(dirname(dirname(dirname(__FILE__))) . '/data/online.xml', $result);
		}

		foreach($performers as $items){

			// Get model's name
			$model_bio_name =  $items->username;

			if(!empty($model_bio_name) && !in_array($model_bio_name, $array_model) && !in_array($model_bio_name, $array_rejected)){

				$model_thumbnail = $items->profile_images->thumbnail_image_big;

				if ($download_image == 1){

					// Set image name

					// if HTTPS
					if ($use_https == 1){
						$model_thumbnail = "https:" . $model_thumbnail;
					}
					else {
						$model_thumbnail = "http:" . $model_thumbnail;
					}

					$img_target = $model_thumbnail;
					$url_arr = explode ('/', $img_target);
					$ct = count($url_arr);
					$img_number = $url_arr[$ct-1];
					$time_stamp = time();

					// Generate unique image name
					if(strpos($img_number, '.')==false){
						$code_img = uniqid("$time_stamp$img_number", true);
						$img_name = md5($code_img);
						$img_name = $img_name . ".jpeg";
					}
					else {
						$img_name_clean = substr($img_number, 0, strpos($img_number, '.'));
						$name_div = explode('.', $img_number);
						$ct_dot = count($name_div);
						$img_type = $name_div[$ct_dot -1];
						$code_img = uniqid("$time_stamp$img_name_clean", true);
						$img_name = md5($code_img);
						$img_name = $img_name . "." . $img_type;
					}

					$path_img = dirname(dirname(dirname(dirname(__FILE__)))) . $image_folder . $img_name;
					$model_img_path = $image_folder . $img_name;
				}

				// Set gender
				switch($items->gender) {
				case 'Female':
					$model_bio_gender = 'Female';
					$model_category = 'females';
					$model_orientation = 'straight';
					break;

				case 'Couple Female + Female':
					$model_bio_gender = 'Couple Female + Female';
					$model_category = 'lesbians';
					$model_orientation = 'straight';
					break;

				case 'Couple Female + Male':
					$model_bio_gender = 'Couple Female + Male';
					$model_category = 'couples';
					$model_orientation = 'straight';
					break;

				case 'Males':
					$model_bio_gender = 'Male';
					$model_category = 'males';
					$model_orientation = 'gay';
					break;

				case 'Couple Male + Male':
					$model_bio_gender = 'Couple Male + Male';
					$model_category = 'male-couples';
					$model_orientation = 'gay';
					break;

				case 'Trans':
					$model_bio_gender = 'Trans';
					$model_category = 'transsexuals';
					$model_orientation = 'shemale';
					break;

				case 'Couple Trans + Trans':
					$model_bio_gender = 'Couple Trans + Trans';
					$model_category = 'transsexual-couples';
					$model_orientation = 'shemale';
					break;
				}

				if (!empty($model_category) && ((count($array_catego) > 0 && in_array($model_category, $array_catego)) || !empty($model_category) && (count($array_catego) < 1))){

					// Check if download image and if successful
					if (cb_download_images($img_target, $path_img, $download_image)){

						$model_bio_display_name = ucfirst($items->display_name);
						$model_bio_age = $items->display_age;
						$model_bio_height = $items->height;
						$model_bio_weight = $items->weight;
						$model_bio_ethnicity = ucfirst($items->ethnicity);
						$model_bio_hair = ucfirst($items->hair_color);
						$model_bio_eye = ucfirst($items->eye_color);
						$model_bio_measurements = ucfirst($items->bust_penis_size);
						$model_bio_pubic = ucfirst($items->pubic_hair);
						$model_bio_country = $items->hometown;
						if (!empty($items->secondary_language)){
							$model_bio_spoken_languages = ucfirst($items->primary_language) . ', ' . ucfirst($items->secondary_language);
						}
						else {
							$model_bio_spoken_languages = ucfirst($items->primary_language);
						}
						$model_bio_turns_me_on = ucfirst(trim($items->turns_on));
						$model_bio_turns_me_off = ucfirst(trim($items->turns_off));
						$model_bio_num_followers = number_format(trim($items->members_count), 0);
						$model_bio_chat_status = ucfirst($items->chat_status);
						$model_room_url = $items->chat_url_on_home_page;
						$model_bio_iframe_embed = $items->embed_chat_url;

						if(empty($model_bio_gender)){$model_bio_gender = 'N/A';}
						if(empty($model_bio_name)){$model_bio_name = 'N/A';}
						if(empty($model_bio_display_name)){$model_bio_display_name = 'N/A';}
						if(empty($model_bio_age)){$model_bio_age = 'N/A';}
						if(empty($model_bio_height)){$model_bio_height = 'N/A';}
						if(empty($model_bio_weight)){$model_bio_weight = 'N/A';}
						if(empty($model_bio_ethnicity)){$model_bio_ethnicity = 'N/A';}
						if(empty($model_bio_hair)){$model_bio_hair = 'N/A';}
						if(empty($model_bio_eye)){$model_bio_eye = 'N/A';}
						if(empty($model_bio_measurements)){$model_bio_measurements = 'N/A';}	
						if(empty($model_bio_pubic)){$model_bio_pubic = 'N/A';}	
						if(empty($model_bio_country) || !preg_match('/[A-Z]/', $model_bio_country)){$model_bio_country = 'N/A';}
						if(empty($model_bio_spoken_languages)){$model_bio_spoken_languages = 'N/A';}
						if(empty($model_bio_num_followers)){$model_bio_num_followers = 'N/A';}
						if(empty($model_bio_chat_status)){$model_bio_chat_status = 'N/A';}

						if (DEBUG){

							echo "\n[{$count}] - " . $model_thumbnail . "\n";
							echo "[{$count}] - " . $model_bio_gender . "\n";
							echo "[{$count}] - " . $model_bio_name . "\n";
							echo "[{$count}] - " . $model_bio_display_name . "\n";
							echo "[{$count}] - " . $model_bio_age . "\n";
							echo "[{$count}] - " . $model_bio_height . "\n";
							echo "[{$count}] - " . $model_bio_weight . "\n";
							echo "[{$count}] - " . $model_bio_ethnicity . "\n";
							echo "[{$count}] - " . $model_bio_hair . "\n";
							echo "[{$count}] - " . $model_bio_eye . "\n";
							echo "[{$count}] - " . $model_bio_measurements . "\n";
							echo "[{$count}] - " . $model_bio_pubic . "\n";
							echo "[{$count}] - " . $model_bio_country . "\n";
							echo "[{$count}] - " . $model_bio_spoken_languages . "\n";
							echo "[{$count}] - " . $model_bio_num_followers . "\n";
							echo "[{$count}] - " . $model_bio_chat_status . "\n";
							echo "[{$count}] - " . $model_room_url . "\n";	
							echo "[{$count}] - " . $model_bio_iframe_embed . "\n";
							echo "[{$count}] - " . $model_bio_turns_me_on . "\n";
							echo "[{$count}] - " . $model_bio_turns_me_off . "\n\n";	
						}

						// MYSQL INSERT	
						$current_time = time();
						$model_bio_height = str_replace("'", '&#39;', $model_bio_height);
						$model_bio_weight = str_replace("'", '&#39;', $model_bio_weight);
						$model_bio_turns_me_on = str_replace("'", '&#39;', $model_bio_turns_me_on);
						$model_bio_turns_me_off = str_replace("'", '&#39;', $model_bio_turns_me_off);
						$model_bio_turns_me_on = preg_replace( "/\r|\n/", "", $model_bio_turns_me_on);
						$model_bio_turns_me_off = preg_replace( "/\r|\n/", "", $model_bio_turns_me_off);

						if (!empty($model_bio_turns_me_on) && $model_bio_turns_me_on !== 'N/A' && substr($model_bio_turns_me_on, -1) !== '.') {
							$model_bio_turns_me_on = $model_bio_turns_me_on . '.';
						}

						if (!empty($model_bio_turns_me_off) && $model_bio_turns_me_off !== 'N/A' && substr($model_bio_turns_me_off, -1) !== '.') {
							$model_bio_turns_me_off = $model_bio_turns_me_off . '.';
						}

						$model_url_last = $model_bio_name;

						mysqli_query($maindb, "INSERT INTO cb_aggregator_content (model_name, model_category, model_orientation, model_room_url, model_thumbnail, model_img_path, model_is_online, model_last_checked, model_status, model_bio_name, model_bio_age, model_bio_gender, model_bio_country, model_bio_height, model_bio_weight, model_bio_hair, model_bio_eye, model_bio_ethnicity, model_bio_pubic, model_bio_measurements, model_bio_spoken_languages, model_bio_current_show, model_bio_num_followers, model_bio_turns_me_on, model_bio_about_my_show, model_bio_iframe_embed, cam_site) 
						VALUES ('$model_bio_name', '$model_category', '$model_orientation', '$model_url_last', '$model_thumbnail', '$model_img_path', '1', '$current_time', '1', '$model_bio_display_name', '$model_bio_age', '$model_bio_gender', '$model_bio_country', '$model_bio_height', '$model_bio_weight', '$model_bio_hair', '$model_bio_eye',  '$model_bio_ethnicity', '$model_bio_pubic', '$model_bio_measurements', '$model_bio_spoken_languages', '$model_bio_chat_status', '$model_bio_num_followers', '$model_bio_turns_me_on', '$model_bio_turns_me_off', '$model_bio_iframe_embed', '2')");

						$count++;
					}
				}
			}
			else {
				echo "Skipping ...\n";
			}
		}
	}

	// Delete cron file
	unlink(dirname(__FILE__) . '/cron.dat');

	echo "\nDone...\n";

	return true;
}

////////////////////////////////////////////////////////////////////////////////////
//                                (*) Run this script                             //
////////////////////////////////////////////////////////////////////////////////////

// Validate license
if(!$main_domain = cb_validate_license()){
	exit(0);
}

// Check status function
if (!check_aggregator_status('1')){
	exit(0);
}

// Start cron log
cb_start_cron('cb.bongacams.php');

// Run the function
parse_cam_site_api();

// End cron log
cb_end_cron('cb.bongacams.php');

exit(0);

?>