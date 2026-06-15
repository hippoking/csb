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
 * @version 2.00
 * @link http://www.roboscripts.net/
 * @file available since Release 1.00
 */

// Required files
require_once dirname(dirname(dirname(__FILE__))) . '/cb.init.php';
require_once WPBD_PATH . '/includes/admin_functions.php';
require_once WPBD_PATH . '/aggregator/imlive/cb.config.php';
require_once WPBD_PATH . '/aggregator/imlive/cb.merge.php';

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

function cb_fetch_images($url, $file_path) 
{
   	$out = fopen($file_path, 'wb');
   	if ($out == FALSE){

		echo "Could not create image\n";
		cb_write_errors('Could not create image', 'cb.imlive.php');

		// End cron log
		cb_end_cron('cb.imlive.php');
		exit(0);
   	}
   	$ch = curl_init();
   	curl_setopt($ch, CURLOPT_FILE, $out);
   	curl_setopt($ch, CURLOPT_HEADER, 0);
	curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
	curl_setopt($ch, CURLOPT_TIMEOUT, 15);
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

		if (file_exists($path_img) && $width == 320 && $height == 240 && $image_size > 4000){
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

function target_custom_api($type)
{
	switch($type){

	// Straight
	case 'amateurs':
		$id = 1;
		$orientation = 'straight';
		break;

	case 'lesbians':
		$id = 2;
		$orientation = 'straight';
		break;

	case 'asians':
		$id = 3;
		$orientation = 'straight';
		break;

	case 'black':
		$id = 4;
		$orientation = 'straight';
		break;

	case 'fetish':
		$id = 5;
		$orientation = 'straight';
		break;

	case 'tranny':
		$id = 6;
		$orientation = 'shemale';
		break;

	case 'hardcore':
		$id = 7;
		$orientation = 'straight';
		break;

	case 'gay':
		$id = 8;
		$orientation = 'gay';
		break;

	case 'boobs':
		$id = 9;
		$orientation = 'straight';
		break;

	case 'bbw':
		$id = 10;
		$orientation = 'straight';
		break;

	case 'milf':
		$id = 11;
		$orientation = 'straight';
		break;

	case 'coeds':
		$id = 12;
		$orientation = 'straight';
		break;

	case 'indian':
		$id = 239;
		$orientation = 'straight';
		break;

	case 'latina':
		$id = 103;
		$orientation = 'straight';
		break;
	}

	return array ('id' => $id, 'orientation' => $orientation);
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
		$scrtmures = mysqli_query($maindb, "SELECT affiliate_url FROM mu_site_settings WHERE entry_id='4'");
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

	if (empty($program_type)){$program_type = 1036;}

	// Mysql DB failsafe
	if (!$scrtres || !mysqli_num_rows($scrtres) || empty($affiliate_id) || empty($program_type)) {
		echo "No script settings found\n";
		cb_write_errors('No script settings found', 'cb.imlive.php');

		// Delete cron file
		unlink(dirname(__FILE__) . '/cron.dat');

		return false;
	}

	if (substr_count($image_folder, '/') < 2) {
		echo "Wrong img path\n";
		cb_write_errors('Wrong img path', 'cb.imlive.php');

		// Delete cron file
		unlink(dirname(__FILE__) . '/cron.dat');

		return false;
	}

	// [2] -  Select model array
	$cntres = mysqli_query($maindb, "SELECT model_name FROM cb_aggregator_content WHERE model_status='1' AND cam_site='4'");
	while ($model_detail = mysqli_fetch_array($cntres)) {
		$array_model[] = $model_detail['model_name'];
	}

	// [3] -  Select rejected model array
	$rjtres = mysqli_query($maindb, "SELECT model_name FROM cb_rejected_models");
	while ($rejected_detail = mysqli_fetch_array($rjtres)) {
		$array_rejected[] = $rejected_detail['model_name'];
	}

	// [4] -  Select cat targeting
	$catres = mysqli_query($maindb, "SELECT targeting_category FROM cb_category_targeting");
	while ($cat_detail = mysqli_fetch_array($catres)) {
		$array_catego[] = $cat_detail['targeting_category'];
	}

	// Merge files
	if(!cb_merge_imlive_xml($affiliate_id, $program_type, $is_multi)){

		// Delete cron file
		unlink(dirname(__FILE__) . '/cron.dat');

		return false;
	}

	// Validate cat targeting
	if (count($array_catego) > 0) {

		// Random select
		$rand_keys = array_rand($array_catego, 1);
		$model_category = $array_catego[$rand_keys];
	}
	else {
		// Random select
		$random_query = array('amateurs', 'asians', 'bbw', 'black', 'boobs', 'fetish', 'gay', 
              'hardcore', 'latina', 'lesbians', 'milf', 'coeds', 'indian', 'tranny');

		$rand_keys = array_rand($random_query, 1);
		$model_category = $random_query[$rand_keys];
	}

	// Get query & orientation
	$values = target_custom_api($model_category);

	// Add models from XML
	parse_cam_site_xml($script_detail, $array_model, $array_rejected);

	echo "\n=================================\n";
	echo "Fetching: [{$values[id]}] - $model_category \n";
	echo "=================================\n";

	// API Url
	$url = 'http://BestOf.imlive.com/Live-Sex.xml?WID=' . $affiliate_id . '&ItemCount=200&QueryID=' . $values['id'] . '&LinkID=' . $program_type . '&promocode=BCODEL0000053_00000&from=freevideo4';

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
		echo "Imlive API unreachable\n";
		cb_write_messages('Imlive API unreachable', '/cb.imlive.php');

		// Delete cron file
		unlink(dirname(__FILE__) . '/cron.dat');

     		return false;
	}

	$count = 1;

	// Parse XML file
	$xml = simplexml_load_string($result);
	$performers = $xml->Host;

	if (isset($performers['NickName'])){

		foreach($performers as $items){

			// Get model's name & ID
			$model_bio_name = $items['NickName'];
			$model_bio_id = $items['BHID'];

			if(!empty($model_bio_name) && !empty($model_bio_id) && !in_array($model_bio_name, $array_model) && !in_array($model_bio_name, $array_rejected)){

				// Set image name
				$model_thumbnail = $items['HostPicture'];

				if ($download_image == 1){

					// Set image path
					$img_target = $model_thumbnail;
					$url_arr = explode ('/', $img_target);
					$ct = count($url_arr);
					$img_number = $url_arr[$ct-1];
					$time_stamp = time();
					$img_number = strtok($img_number, '.jpg');

					// Generate unique image name
					$code_img = uniqid("$time_stamp$img_number", true);
					$img_name = md5($code_img);
					$img_name = $img_name . ".jpeg";

					$path_img = dirname(dirname(dirname(dirname(__FILE__)))) . $image_folder . $img_name;
					$model_img_path = $image_folder . $img_name;
				}

				if (!empty($model_bio_name) && ((count($array_catego) > 0 && in_array($model_category, $array_catego)) || (count($array_catego) < 1))){

					// Check if download image and if successful
					if (cb_download_images($img_target, $path_img, $download_image)){

						// Set tags
						$model_bio_build = ucfirst($items['Build']);
						$model_bio_measurements = $items['Measurements'];
						$model_bio_age = $items['Age'];
						$model_bio_preference = $items['SexualPreferences'];
						$model_bio_eye = ucfirst($items['EyeColor']);
						$model_bio_stars = $items['Stars'];
						$model_bio_gender = ucfirst($items['Gender']);
						$model_bio_cup_size = $items['CupSize'];
						$model_bio_hair_color = $items['HairColor'];
						$model_bio_hair_length = $items['HairLength'];
						$model_bio_ethnicity = $items['Ethnicity'];
						$model_bio_height = $items['Height'];
						$model_bio_weight = $items['Weight'];
						$model_bio_pubic = $items['Kinkies'];
						$model_bio_props = $items['ToysOrProps'];
						$model_bio_language = $items['Languages'];

						// Set content
						$about_my_show = $items['AboutMe'];
						$my_expertise = $items['Expertise'];
						$turns_me_on = $items['TurnsOn'];
						$turns_me_off = $items['TurnsOff'];
						$model_content = $items['Description'];

						if(empty($model_bio_build)){$model_bio_build = 'N/A';}
						if(empty($model_bio_measurements)){$model_bio_measurements = 'N/A';}
						if(empty($model_bio_age)){$model_bio_age = 'N/A';}
						if(empty($model_bio_preference)){$model_bio_preference = 'N/A';}
						if(empty($model_bio_eye)){$model_bio_eye = 'N/A';}
						if(empty($model_bio_stars)){$model_bio_stars = 'N/A';}
						if(empty($model_bio_gender)){$model_bio_gender = 'N/A';}
						if(empty($model_bio_cup_size)){$model_bio_cup_size = 'N/A';}
						if(empty($model_bio_hair_color)){$model_bio_hair_color = 'N/A';}
						if(empty($model_bio_hair_length)){$model_bio_hair_length = 'N/A';}
						if(empty($model_bio_ethnicity)){$model_bio_ethnicity = 'N/A';}
						if(empty($model_bio_height)){$model_bio_height = 'N/A';}
						if(empty($model_bio_weight)){$model_bio_weight = 'N/A';}
						if(empty($model_bio_pubic)){$model_bio_pubic = 'N/A';}
						if(empty($model_bio_props)){$model_bio_props = 'N/A';}
						if(empty($model_bio_language)){$model_bio_language = 'N/A';}

						if (DEBUG){

							echo "\n[{$count}] - " . $model_thumbnail . "\n";
							echo "[{$count}] - " . $model_bio_name . "\n";
							echo "[{$count}] - " . $model_bio_id . "\n";
							echo "[{$count}] - " . $model_bio_build . "\n";
							echo "[{$count}] - " . $model_bio_measurements . "\n";
							echo "[{$count}] - " . $model_bio_age . "\n";
							echo "[{$count}] - " . $model_bio_preference . "\n";
							echo "[{$count}] - " . $model_bio_eye . "\n";
							echo "[{$count}] - " . $model_bio_stars . "\n";
							echo "[{$count}] - " . $model_bio_gender . "\n";
							echo "[{$count}] - " . $model_bio_cup_size . "\n";
							echo "[{$count}] - " . $model_bio_hair_color . "\n";
							echo "[{$count}] - " . $model_bio_hair_length  . "\n";
							echo "[{$count}] - " . $model_bio_ethnicity . "\n";
							echo "[{$count}] - " . $model_bio_height . "\n";
							echo "[{$count}] - " . $model_bio_weight . "\n";
							echo "[{$count}] - " . $model_bio_pubic . "\n";
							echo "[{$count}] - " . $model_bio_props . "\n";
							echo "[{$count}] - " . $model_bio_language . "\n\n";
						}

						// MYSQL INSERT	

						$current_time = time();
						$model_bio_height = str_replace("'", '&#39;', $model_bio_height);
						$about_my_show = str_replace("'", '&#39;', $about_my_show);
						$my_expertise = str_replace("'", '&#39;', $my_expertise);
						$turns_me_on = str_replace("'", '&#39;', $turns_me_on);
						$turns_me_off = str_replace("'", '&#39;', $turns_me_off);
						$model_content = str_replace("'", '&#39;', $model_content);
						$model_url_last = '/' . $model_bio_name . '/';

						mysqli_query($maindb, "INSERT INTO cb_aggregator_content (model_name, model_category, model_orientation, model_room_url, model_thumbnail, model_img_path, model_is_online, model_last_checked, model_status, model_bio_name, model_bio_age, model_bio_gender, model_bio_preference, model_bio_height, model_bio_weight, model_bio_hair, model_bio_eye, model_bio_build, model_bio_ethnicity, model_bio_cup, model_bio_pubic, model_bio_measurements, model_bio_body_hair, model_bio_spoken_languages, model_bio_about_my_show, model_bio_turns_me_on, model_bio_my_expertise, model_bio_willingnesses, model_bio_appearances, model_bio_id, model_bio_stars, model_bio_props, cam_site) 
						VALUES ('$model_bio_name', '$model_category', '$values[orientation]', '$model_url_last', '$model_thumbnail', '$model_img_path', '1', '$current_time', '1', '$model_bio_name', '$model_bio_age', '$model_bio_gender', '$model_bio_preference', '$model_bio_height', '$model_bio_weight','$model_bio_hair_color', '$model_bio_eye', '$model_bio_build', '$model_bio_ethnicity', '$model_bio_cup_size', '$model_bio_pubic', '$model_bio_measurements', '$model_bio_hair_length', '$model_bio_language', '$about_my_show', '$turns_me_on', '$my_expertise', '$turns_me_off', '$model_content', '$model_bio_id', '$model_bio_stars', '$model_bio_props', '4')");

						$count++;
					}
				}
			}
			else {

				// MYSQL UPDATE	
				$current_time = time();

				mysqli_query($maindb, "UPDATE cb_aggregator_content SET model_category='$model_category', model_orientation='$values[orientation]', model_last_checked='$current_time' WHERE model_name='$model_bio_name' AND cam_site='4'");


				echo "Updating ...\n";
			}
		}
	}

	// Delete cron file
	unlink(dirname(__FILE__) . '/cron.dat');

	echo "\nDone...\n";

	return true;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function parse_cam_site_xml($script_detail, $array_model, $array_rejected)
{
	global $maindb;

	// [1] -  Select script settings
	$image_folder = $script_detail['image_folder'];
	$download_image = $script_detail['download_image'];
	$update_data = $script_detail['update_data'];
	$enable_seo_image = $script_detail['enable_seo_image'];
	$seo_image_name = $script_detail['seo_image_name'];

	$count = 1;

	// Save file
	$path_to_file = dirname(dirname(dirname(__FILE__))) . '/data/online.xml';
	$result = file_get_contents($path_to_file);

	// Parse XML file
	$xml = simplexml_load_string($result);
	$performers = $xml->Host;

	if (isset($performers['NickName'])){

		foreach($performers as $items){

			// Get model's name & ID
			$model_bio_name = $items['NickName'];
			$model_bio_id = $items['BHID'];

			if(!empty($model_bio_name) && !empty($model_bio_id) && !in_array($model_bio_name, $array_model) && !in_array($model_bio_name, $array_rejected)){

				// Set image name
				$model_thumbnail = $items['HostPicture'];

				if ($download_image == 1){

					// Set image path
					$img_target = $model_thumbnail;
					$url_arr = explode ('/', $img_target);
					$ct = count($url_arr);
					$img_number = $url_arr[$ct-1];
					$time_stamp = time();
					$img_number = strtok($img_number, '.jpg');

					// Generate unique image name
					$code_img = uniqid("$time_stamp$img_number", true);
					$img_name = md5($code_img);
					$img_name = $img_name . ".jpeg";

					$path_img = dirname(dirname(dirname(dirname(__FILE__)))) . $image_folder . $img_name;
					$model_img_path = $image_folder . $img_name;
				}

				if (!empty($model_bio_name)){

					// Check if download image and if successful
					if (cb_download_images($img_target, $path_img, $download_image)){

						// Set gender
						switch($items['NicheID']) {
						case '1':
						case '2':
						case '3':
						case '4':
						case '5':
						case '7':
						case '9':
						case '10':
						case '11':
						case '12':
						case '239':
						case '103':
							$model_orientation = 'straight';
							break;

						case '8':
							$model_orientation = 'gay';
							break;

						case '6':
							$model_orientation = 'shemale';
							break;
						}

						// Set category
						switch($items['NicheID']) {
						case '1':
							$model_category = 'amateurs';
							break;

						case '2':
							$model_category = 'lesbians';
							break;

						case '3':
							$model_category = 'asians';
							break;

						case '4':
							$model_category = 'black';
							break;

						case '5':
							$model_category = 'fetish';
							break;

						case '6':
							$model_category = 'tranny';
							break;

						case '7':
							$model_category = 'hardcore';
							break;

						case '8':
							$model_category = 'gay';
							break;

						case '9':
							$model_category = 'boobs';
							break;

						case '10':
							$model_category = 'bbw';
							break;

						case '11':
							$model_category = 'milf';
							break;

						case '12':
							$model_category = 'coeds';
							break;

						case '239':
							$model_category = 'indian';
							break;

						case '103':
							$model_category = 'latina';
							break;
						}

						// Set tags
						$model_bio_build = ucfirst($items['Build']);
						$model_bio_measurements = $items['Measurements'];
						$model_bio_age = $items['Age'];
						$model_bio_preference = $items['SexualPreferences'];
						$model_bio_eye = ucfirst($items['EyeColor']);
						$model_bio_stars = $items['Stars'];
						$model_bio_gender = ucfirst($items['Gender']);
						$model_bio_cup_size = $items['CupSize'];
						$model_bio_hair_color = $items['HairColor'];
						$model_bio_hair_length = $items['HairLength'];
						$model_bio_ethnicity = $items['Ethnicity'];
						$model_bio_height = $items['Height'];
						$model_bio_weight = $items['Weight'];
						$model_bio_pubic = $items['Kinkies'];
						$model_bio_props = $items['ToysOrProps'];
						$model_bio_language = $items['Languages'];

						// Set content
						$about_my_show = $items['AboutMe'];
						$my_expertise = $items['Expertise'];
						$turns_me_on = $items['TurnsOn'];
						$turns_me_off = $items['TurnsOff'];
						$model_content = $items['Description'];

						if(empty($model_bio_build)){$model_bio_build = 'N/A';}
						if(empty($model_bio_measurements)){$model_bio_measurements = 'N/A';}
						if(empty($model_bio_age)){$model_bio_age = 'N/A';}
						if(empty($model_bio_preference)){$model_bio_preference = 'N/A';}
						if(empty($model_bio_eye)){$model_bio_eye = 'N/A';}
						if(empty($model_bio_stars)){$model_bio_stars = 'N/A';}
						if(empty($model_bio_gender)){$model_bio_gender = 'N/A';}
						if(empty($model_bio_cup_size)){$model_bio_cup_size = 'N/A';}
						if(empty($model_bio_hair_color)){$model_bio_hair_color = 'N/A';}
						if(empty($model_bio_hair_length)){$model_bio_hair_length = 'N/A';}
						if(empty($model_bio_ethnicity)){$model_bio_ethnicity = 'N/A';}
						if(empty($model_bio_height)){$model_bio_height = 'N/A';}
						if(empty($model_bio_weight)){$model_bio_weight = 'N/A';}
						if(empty($model_bio_pubic)){$model_bio_pubic = 'N/A';}
						if(empty($model_bio_props)){$model_bio_props = 'N/A';}
						if(empty($model_bio_language)){$model_bio_language = 'N/A';}

						if (DEBUG){

							echo "\n[{$count}] - " . $model_thumbnail . "\n";
							echo "[{$count}] - " . $model_bio_name . "\n";
							echo "[{$count}] - " . $model_bio_id . "\n";
							echo "[{$count}] - " . $model_bio_build . "\n";
							echo "[{$count}] - " . $model_bio_measurements . "\n";
							echo "[{$count}] - " . $model_bio_age . "\n";
							echo "[{$count}] - " . $model_bio_preference . "\n";
							echo "[{$count}] - " . $model_bio_eye . "\n";
							echo "[{$count}] - " . $model_bio_stars . "\n";
							echo "[{$count}] - " . $model_bio_gender . "\n";
							echo "[{$count}] - " . $model_bio_cup_size . "\n";
							echo "[{$count}] - " . $model_bio_hair_color . "\n";
							echo "[{$count}] - " . $model_bio_hair_length  . "\n";
							echo "[{$count}] - " . $model_bio_ethnicity . "\n";
							echo "[{$count}] - " . $model_bio_height . "\n";
							echo "[{$count}] - " . $model_bio_weight . "\n";
							echo "[{$count}] - " . $model_bio_pubic . "\n";
							echo "[{$count}] - " . $model_bio_props . "\n";
							echo "[{$count}] - " . $model_bio_language . "\n";
							echo "[{$count}] - " . $model_orientation . "\n";
							echo "[{$count}] - " . $model_category . "\n\n";
						}

						// MYSQL INSERT	

						$current_time = time();
						$model_bio_height = str_replace("'", '&#39;', $model_bio_height);
						$about_my_show = str_replace("'", '&#39;', $about_my_show);
						$my_expertise = str_replace("'", '&#39;', $my_expertise);
						$turns_me_on = str_replace("'", '&#39;', $turns_me_on);
						$turns_me_off = str_replace("'", '&#39;', $turns_me_off);
						$model_content = str_replace("'", '&#39;', $model_content);
						$model_url_last = '/' . $model_bio_name . '/';

						if (!empty($model_category) && !empty($model_orientation)){

							mysqli_query($maindb, "INSERT INTO cb_aggregator_content (model_name, model_category, model_orientation, model_room_url, model_thumbnail, model_img_path, model_is_online, model_last_checked, model_status, model_bio_name, model_bio_age, model_bio_gender, model_bio_preference, model_bio_height, model_bio_weight, model_bio_hair, model_bio_eye, model_bio_build, model_bio_ethnicity, model_bio_cup, model_bio_pubic, model_bio_measurements, model_bio_body_hair, model_bio_spoken_languages, model_bio_about_my_show, model_bio_turns_me_on, model_bio_my_expertise, model_bio_willingnesses, model_bio_appearances, model_bio_id, model_bio_stars, model_bio_props, cam_site) 
							VALUES ('$model_bio_name', '$model_category', '$model_orientation', '$model_url_last', '$model_thumbnail', '$model_img_path', '1', '$current_time', '1', '$model_bio_name', '$model_bio_age', '$model_bio_gender', '$model_bio_preference', '$model_bio_height', '$model_bio_weight','$model_bio_hair_color', '$model_bio_eye', '$model_bio_build', '$model_bio_ethnicity', '$model_bio_cup_size', '$model_bio_pubic', '$model_bio_measurements', '$model_bio_hair_length', '$model_bio_language', '$about_my_show', '$turns_me_on', '$my_expertise', '$turns_me_off', '$model_content', '$model_bio_id', '$model_bio_stars', '$model_bio_props', '4')");
						}

						$count++;
					}
				}
			}
		}
	}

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
cb_start_cron('cb.imlive.php');

// Run the function
parse_cam_site_api();

// End cron log
cb_end_cron('cb.imlive.php');

exit(0);

?>