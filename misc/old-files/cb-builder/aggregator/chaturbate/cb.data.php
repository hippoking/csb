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
require_once WPBD_PATH . '/aggregator/chaturbate/cb.config.php';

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

function get_string_between($string, $start, $end)
{
	$string = ' ' . $string;
	$ini = strpos($string, $start);
	if ($ini == 0) return '';
	$ini += strlen($start);
	$len = strpos($string, $end, $ini) - $ini;
	return substr($string, $ini, $len);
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
		cb_write_errors('Could not create image', 'cb.chaturbate.php');

		// End cron log
		cb_end_cron('cb.chaturbate.php');

		// Delete cron file
		unlink(dirname(__FILE__) . '/cron.dat');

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

		if (file_exists($path_img) && $width > 200 && $height > 200 && $image_size > 4500 && $image_size != 21971 && $image_size != 7442){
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

function cb_parse_xml_chaturbate($content, $categories)
{
	$data = array();
	$target = explode(',', $categories);
	$target = array_filter($target);

	if (!empty($content)){
		foreach($content as $items){
			if(isset($items->tags)){

  				if(count($target) > 0 && in_array($items->gender, $target)) {
					$data[] = $items->tags;
  				}
  				else if(count($target) < 1) {
					$data[] = $items->tags;
  				}
			}
		}
	}

	return $data;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_validate_tags($tag_data)
{
	// Set tags
	$tags_array = array();
	$data = array();
	$tag_lists = array();
	$tags_array = $tag_data;

	foreach($tags_array as $tag_items){
		$tag_list = $tag_items->resource;
		foreach($tag_list as $tags){
  			if(!empty($tags)) {
				$data[] = $tags;
  			}
		}
	}

	$json_string = json_encode($data);    
	$result_array = json_decode($json_string, TRUE);

	foreach($result_array as $items){
		$tag_lists[] = $items[0];
	}

	$tag_lists = array_unique($tag_lists);
	sort($tag_lists);

	return $tag_lists;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_write_to_toplist($data)
{
	if (!empty($data)) {
		$fh = fopen(dirname(dirname(dirname(__FILE__))) . '/data/tag.html', w);
		if(flock($fh, LOCK_EX)) {
			fwrite($fh, $data);
    			flock($fh, LOCK_UN); 
		} 
		fclose($fh);
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_create_tag_page($data, $url, $follow)
{
	// Set up arrays
	$cb_data = array();
	$cb_tags = array();

	global $maindb;

	// [1] -  Select cat targeting
	$array_catego_name = array();
	$catres = mysqli_query($maindb, "SELECT category_gender FROM cb_display_targeting");
	while ($cat_detail = mysqli_fetch_array($catres)) {
		$array_catego_name[] = $cat_detail['category_gender'];
	}

	// Validate cat targeting
	$check_categories = 0;
	if (count($array_catego_name) > 0) {
		$i = 0;
		$check_categories = 1;
		$num_items = count($array_catego_name);
		foreach($array_catego_name as $items){
  			if(++$i === $num_items) {
				$q .= "$items";
  			}
			else {
				$q .= "$items,";
  			}
		}

		$queries = "{$q}";
	}
	else {
 		$queries = "";
	}



	// Parse xml files
	$cb_data = cb_parse_xml_chaturbate($data, $queries);
	$cb_tags = cb_validate_tags($cb_data);

	$items = 4;

	if ($follow == 1){
		$following = '';
	}
	else {
		$following = ' rel="nofollow"';
	}

	if (count($cb_tags) > 0) {

		$i = 0;

		foreach($cb_tags as $tag){

           		if ($i==0) {
				$out .= "<div class=\"row\">\n";
			}

			$out .= "<div class=\"col-xs-6 col-sm-6 col-md-3 col-lg-3\"><li id=\"tags-link\"><a" . $following . " href=\"$url/tag/" . $tag . "/\" target=\"_self\"><span>" . $tag . "</span></a></li></div>\n"; 


           		$i++;

           		if ($i == $items) {
                              $out .= "</div>\n";
                              $i = 0;
			}
 		}

 		if ($i > 0) {

			for (;$i < $items; $i++) {
				$out .= "<div class=\"col-xs-6 col-sm-6 col-md-3 col-lg-3\"></div>\n"; 

                  	}
              }
	} 

	$out .= "</div>\n";
	$out .= "</div>\n";

	// Write to toplist file
	cb_write_to_toplist($out);

	return true;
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
		$scrtmures = mysqli_query($maindb, "SELECT affiliate_url FROM mu_site_settings WHERE entry_id='1'");
		$script_mu_detail = mysqli_fetch_assoc($scrtmures);
		$affiliate_id = $script_mu_detail['affiliate_url'];

		// [1] -  Select script settings
		$scrtres = mysqli_query($maindb, "SELECT image_folder, download_image, update_data, current_url, sub_directory_folder, enable_tag_page FROM cb_script_settings WHERE entry_id='1'");
		$script_detail = mysqli_fetch_assoc($scrtres);
		$image_folder = $script_detail['image_folder'];
		$download_image = $script_detail['download_image'];
		$update_data = $script_detail['update_data'];
		$current_url = $script_detail['current_url'];
		$sub_directory_folder = $script_detail['sub_directory_folder'];
		$enable_tag_page = $script_detail['enable_tag_page'];
	}
	else {
		// [1] -  Select script settings
		$scrtres = mysqli_query($maindb, "SELECT image_folder, affiliate_url, download_image, update_data, current_url, sub_directory_folder, enable_tag_page FROM cb_script_settings WHERE entry_id='1'");
		$script_detail = mysqli_fetch_assoc($scrtres);
		$image_folder = $script_detail['image_folder'];
		$affiliate_id = $script_detail['affiliate_url'];
		$download_image = $script_detail['download_image'];
		$update_data = $script_detail['update_data'];
		$current_url = $script_detail['current_url'];
		$sub_directory_folder = $script_detail['sub_directory_folder'];
		$enable_tag_page = $script_detail['enable_tag_page'];
	}

	// Mysql DB failsafe
	if (!$scrtres || !mysqli_num_rows($scrtres) || empty($affiliate_id) || !is_numeric($download_image)) {
		echo "No script settings found\n";
		cb_write_errors('No script settings found', 'cb.chaturbate.php');

		// Delete cron file
		unlink(dirname(__FILE__) . '/cron.dat');

		return false;
	}

	if (substr_count($image_folder, '/') < 2) {
		echo "Wrong img path\n";
		cb_write_errors('Wrong img path', 'cb.chaturbate.php');

		// Delete cron file
		unlink(dirname(__FILE__) . '/cron.dat');

		return false;
	}

	// [4] -  Select model array
	$cntres = mysqli_query($maindb, "SELECT model_name FROM cb_aggregator_content WHERE model_status='1' AND cam_site='1' LIMIT 20000");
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

	// API Url
	$url = 'http://chaturbate.com/affiliates/api/onlinerooms/?format=xml&wm=' . $affiliate_id;

	echo "\n=================================\n";
	echo "Fetching: $url \n";
	echo "=================================\n";

	$curl = curl_init();
	curl_setopt($curl, CURLOPT_URL, $url);
     	curl_setopt($curl, CURLOPT_FAILONERROR, false);
     	curl_setopt($curl, CURLOPT_FOLLOWLOCATION, 1);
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
		echo "Chaturbate API unreachable\n";
		cb_write_messages('Chaturbate API unreachable', 'cb.chaturbate.php');

		// Delete cron file
		unlink(dirname(__FILE__) . '/cron.dat');

     		return false;
	}

	$count = 1;

	// Parse XML file
	$xml = simplexml_load_string($result);
	$performers = $xml->resource;

	if (!empty($performers)){

		if ($is_multi == 1){

			// Save file
			file_put_contents(dirname(dirname(dirname(__FILE__))) . '/data/online_1.xml', $result);
		}
		else {
			// Save file
			file_put_contents(dirname(dirname(dirname(__FILE__))) . '/data/online.xml', $result);
		}

		// Create tag page
		if ($enable_tag_page == 1){

			// [7] -  Select theme settings
			$thmres = mysqli_query($maindb, "SELECT robots_follow_tag_page FROM cb_theme WHERE entry_id='1'");
			$theme_detail = mysqli_fetch_assoc($thmres);
			$robots_follow_tag_page = $theme_detail['robots_follow_tag_page'];

			// Mysql DB failsafe
			if (!$thmres || !mysqli_num_rows($thmres) || !is_numeric($robots_follow_tag_page)) {
				echo "No theme settings found\n";
				cb_write_errors('No theme settings found', 'cb.chaturbate.php');
				return false;
			}

			$site_url = $current_url . $sub_directory_folder;
			cb_create_tag_page($performers, $site_url, $robots_follow_tag_page);
		}

		foreach($performers as $items){

			$model_bio_name =  $items->username;

			if(!empty($model_bio_name) && !in_array($model_bio_name, $array_rejected) && !in_array($model_bio_name, $array_model)){

				// Set image name
				$model_thumbnail = $items->image_url_360x270;

				if ($download_image == 1){

					// Set image path
					$img_target = $model_thumbnail;
					$url_arr = explode ('/', $img_target);
					$ct = count($url_arr);
					$img_number = $url_arr[$ct-1];
					$time_stamp = time();

					// Generate unique image name
					if(strpos($img_number, '.')==false && strpos($img_number, '.jpeg')!==false){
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

				// Set private room urls
				$model_bio_chat_room_url = $items->chat_room_url;
				$model_bio_chat_room_url_revshare = $items->chat_room_url_revshare;

				// Set gender
				switch($items->gender) {
				case 'f':
					$model_bio_gender = 'Female';
					$model_category = 'female';
					$model_orientation = 'straight';
					break;
				case 'm':
					$model_bio_gender = 'Male';
					$model_category = 'male';
					$model_orientation = 'gay';
					break;
				case 'c':
					$model_bio_gender = 'Couple';
					$model_category = 'couple';
					$model_orientation = 'straight';
					break;
				case 's':
					$model_bio_gender = 'Shemale';
					$model_category = 'trans';
					$model_orientation = 'shemale';
					break;
				}

				if (!empty($model_bio_chat_room_url) && !empty($model_bio_chat_room_url_revshare) && ((count($array_catego) > 0 && in_array($model_category, $array_catego)) || (count($array_catego) < 1))){

					// Check if download image and if successful
					if (cb_download_images($img_target, $path_img, $download_image)){

						// Set is_hd
						switch($items->is_hd) {
						case 'False':
							$model_bio_is_hd = 'No';
							break;
						case 'True':
							$model_bio_is_hd = 'Yes';
							break;
						default:
							$model_bio_is_hd = 'N/A';
							break;
						}

						// Set is_new
						switch($items->is_new) {
						case 'False':
							$model_bio_is_new = 'No';
							break;
						case 'True':
							$model_bio_is_new = 'Yes';
							break;
						default:
							$model_bio_is_new = 'N/A';
							break;
						}

						// Set tags
						$model_tag_list = null;
						$model_bio_tags = null;
						$tags_array = array();
						$tags_array = $items->tags;
						$i = 0;
						$num_items = count($tags_array->resource);
						foreach($tags_array as $tag_items){
							$tag_list = $tag_items->resource;
							foreach($tag_list as $tags){
  								if(++$i === $num_items) {
 									$model_tag_list .= ucfirst($tags) . '';
  								}
								else {
 									$model_tag_list .= ucfirst($tags) . ', ';
  								}
							}
						}

						if(!empty($model_tag_list)){
 							$model_bio_tags = $model_tag_list;
						}
						else {

 							$model_bio_tags = 'N/A';
						}

						$allowed = "/[^A-Za-z0-9\\040\\.\\-\\.\\#\\!\\?\\_\\,\\[\\]\\(\\)\\@\\\\$\\%\\&\\*\\=\\:\\>\\<\\/\\xF1]/i";	

						// Set model_bio_display_name
						$model_bio_display_name = $items->display_name;
						$model_bio_display_name = preg_replace('/\s+/', ' ', trim($model_bio_display_name));
						$model_bio_display_name = preg_replace($allowed, "", $model_bio_display_name);
						$model_bio_display_name = trim($model_bio_display_name);

						// Set model_bio_country
						$model_bio_country = ucfirst($items->location);
						$model_bio_country = preg_replace('/\s+/', ' ', trim($model_bio_country));
						$model_bio_country = preg_replace($allowed, "", $model_bio_country);
						$model_bio_country = trim($model_bio_country);

						// Set model_bio_spoken_languages
						$model_bio_spoken_languages = $items->spoken_languages;
						$model_bio_spoken_languages = preg_replace('/\s+/', ' ', trim($model_bio_spoken_languages));
						$model_bio_spoken_languages = preg_replace($allowed, "", $model_bio_spoken_languages);
						$model_bio_spoken_languages = trim($model_bio_spoken_languages);
						$model_bio_spoken_languages = ucfirst(str_replace('espaol', 'spanish', $model_bio_spoken_languages));

						// Set model_bio_content
						if(strpos($items->room_subject, '[')!==false && strpos($items->room_subject, ']')!==false){
							$parsed_string = get_string_between($items->room_subject, '[', ']');
							if(strpos($parsed_string,'tokens remaining')!==false || strpos($parsed_string,'tokens left')!==false){
								$model_bio_content = ucfirst(str_replace('[' . $parsed_string . ']','', $string));
							}
							else {
								$model_bio_content = ucfirst($items->room_subject);
							}
						}
						else {
							$model_bio_content = ucfirst($items->room_subject);
						}

						$model_bio_content = preg_replace('/\s+/', ' ', trim($model_bio_content));
						$model_bio_content  = preg_replace($allowed, "", $model_bio_content);

						// Set others
						$model_bio_num_followers = trim($items->num_followers);
						$model_bio_age = $items->age;
						$model_bio_birthday = $items->birthday;
						$model_bio_current_show = ucfirst($items->current_show);
						$model_bio_iframe_embed = $items->iframe_embed;
						$model_bio_iframe_embed_revshare = $items->iframe_embed_revshare;

						if(empty($model_bio_num_followers)){$model_bio_num_followers = 'N/A';}
						if(empty($model_bio_display_name) || !preg_match('/[a-z0-9]/', $model_bio_display_name)){$model_bio_display_name = 'N/A';}
						if(empty($model_bio_age)){$model_bio_age = 'N/A';}
						if(empty($model_bio_country)){$model_bio_country = 'N/A';}
						if(empty($model_bio_spoken_languages)){$model_bio_spoken_languages = 'N/A';}
						if(empty($model_bio_birthday)){$model_bio_birthday = 'N/A';}
						if(empty($model_bio_current_show)){$model_bio_current_show = 'N/A';}

						if (DEBUG){

							echo "\n[{$count}] - " . $model_thumbnail . "\n";
							echo "[{$count}] - " . $model_bio_name . "\n";
							echo "[{$count}] - " . $model_bio_age . "\n";
							echo "[{$count}] - " . $model_bio_gender . "\n";
							echo "[{$count}] - " . $model_bio_is_new . "\n";
							echo "[{$count}] - " . $model_bio_is_hd . "\n";
							echo "[{$count}] - " . $model_bio_num_followers . "\n";
							echo "[{$count}] - " . $model_bio_display_name . "\n";
							echo "[{$count}] - " . $model_bio_country . "\n";
							echo "[{$count}] - " . $model_bio_spoken_languages . "\n";
							echo "[{$count}] - " . $model_bio_birthday . "\n";
							echo "[{$count}] - " . $model_bio_current_show  . "\n";
							echo "[{$count}] - " . $model_bio_tags . "\n";
							echo "[{$count}] - " . $model_bio_content . "\n";
							echo "[{$count}] - " . $model_bio_chat_room_url . "\n";
							echo "[{$count}] - " . $model_bio_chat_room_url_revshare . "\n";
							echo "[{$count}] - " . $model_bio_iframe_embed . "\n";
							echo "[{$count}] - " . $model_bio_iframe_embed_revshare . "\n\n";
						}

						// MYSQL INSERT	

						$current_time = time();
						$model_bio_iframe_embed = str_replace("'", '"', $model_bio_iframe_embed);
						$model_bio_iframe_embed_revshare = str_replace("'", '"', $model_bio_iframe_embed_revshare);
						$model_bio_content = str_replace("'", '&#39;', $model_bio_content);
						$model_url_last = '/' . $model_bio_name . '/';

						mysqli_query($maindb, "INSERT INTO cb_aggregator_content (model_name, model_category, model_orientation, model_room_url, model_thumbnail, model_img_path, model_is_online, model_last_checked, model_status, model_bio_display_name, model_bio_age, model_bio_gender, model_bio_country, model_bio_spoken_languages, model_bio_birthday, model_bio_current_show, model_bio_is_new, model_bio_num_followers, model_bio_is_hd, model_bio_content, model_bio_chat_room_url, model_bio_chat_room_url_revshare, model_bio_iframe_embed, model_bio_iframe_embed_revshare, model_bio_tags, cam_site) 
						VALUES ('$model_bio_name', '$model_category', '$model_orientation', '$model_url_last', '$model_thumbnail', '$model_img_path', '1', '$current_time', '1', '$model_bio_display_name', '$model_bio_age', '$model_bio_gender', '$model_bio_country', '$model_bio_spoken_languages', '$model_bio_birthday', '$model_bio_current_show', '$model_bio_is_new', '$model_bio_num_followers', '$model_bio_is_hd', '$model_bio_content', '$model_bio_chat_room_url', '$model_bio_chat_room_url_revshare', '$model_bio_iframe_embed', '$model_bio_iframe_embed_revshare', '$model_bio_tags', '1')");

						$count++;
					}
				}
			}
			else {
				if ($update_data == 1 && !empty($model_bio_name) && !in_array($model_bio_name, $array_rejected)){

					// Set gender
					switch($items->gender) {
					case 'f':
						$model_bio_gender = 'Female';
						$model_category = 'female';
						$model_orientation = 'straight';
						break;
					case 'm':
						$model_bio_gender = 'Male';
						$model_category = 'male';
						$model_orientation = 'gay';
						break;
					case 'c':
						$model_bio_gender = 'Couple';
						$model_category = 'couple';
						$model_orientation = 'straight';
						break;
					case 's':
						$model_bio_gender = 'Shemale';
						$model_category = 'trans';
						$model_orientation = 'shemale';
						break;
					}

					// Set is_hd
					switch($items->is_hd) {
					case 'False':
						$model_bio_is_hd = 'No';
						break;
					case 'True':
						$model_bio_is_hd = 'Yes';
						break;
					default:
						$model_bio_is_hd = 'N/A';
						break;
					}

					// Set is_new
					switch($items->is_new) {
					case 'False':
						$model_bio_is_new = 'No';
						break;
					case 'True':
						$model_bio_is_new = 'Yes';
						break;
					default:
						$model_bio_is_new = 'N/A';
						break;
					}

					// Set model_bio_country
					$model_bio_country = ucfirst($items->location);
					$model_bio_country = preg_replace('/\s+/', ' ', trim($model_bio_country));
					$model_bio_country = preg_replace($allowed, "", $model_bio_country);
					$model_bio_country = trim($model_bio_country);

					// Set others
					$model_bio_num_followers = trim($items->num_followers);
					$model_bio_age = $items->age;
					$model_bio_current_show = ucfirst($items->current_show);

					if(empty($model_bio_num_followers)){$model_bio_num_followers = 'N/A';}
					if(empty($model_bio_age)){$model_bio_age = 'N/A';}
					if(empty($model_bio_country)){$model_bio_country = 'N/A';}
					if(empty($model_bio_current_show)){$model_bio_current_show = 'N/A';}

					if (DEBUG){

						echo "\n[{$count}] - UPDATING MODEL DATA\n";
						echo "[{$count}] - " . $model_bio_name . "\n";
						echo "[{$count}] - " . $model_bio_age . "\n";
						echo "[{$count}] - " . $model_bio_gender . "\n";
						echo "[{$count}] - " . $model_orientation . "\n";
						echo "[{$count}] - " . $model_bio_is_new . "\n";
						echo "[{$count}] - " . $model_bio_is_hd . "\n";
						echo "[{$count}] - " . $model_bio_num_followers . "\n";
						echo "[{$count}] - " . $model_bio_country . "\n";
						echo "[{$count}] - " . $model_bio_current_show  . "\n";
					}

					// MYSQL INSERT	
					$current_time = time();

					mysqli_query($maindb, "UPDATE cb_aggregator_content SET model_category='$model_category', model_orientation='$model_orientation', model_bio_gender='$model_bio_gender', model_bio_is_new='$model_bio_is_new', model_bio_is_hd='$model_bio_is_hd', model_bio_country='$model_bio_country', model_bio_num_followers='$model_bio_num_followers', model_bio_age='$model_bio_age', model_bio_current_show='$model_bio_current_show', model_last_checked='$current_time' WHERE model_name='$model_bio_name' AND cam_site='1'");

					$count++;

				}
				else {
					echo "Skipping ...\n";
				}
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
cb_start_cron('cb.chaturbate.php');

// Run the function
parse_cam_site_api();

// End cron log
cb_end_cron('cb.chaturbate.php');

exit(0);

?>