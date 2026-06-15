<?php

error_reporting(0);

/**
 * LICENSE: By using the software, you agree to be bound by the terms of this license.
 * You must have purchase it from roboscripts.net to use the software.
 * The copyright holder retains all intellectual property rights to the software.
 * You are granted the right to install the software on one website.
 * You may not re-distribute (either freely, or for any kind of compensation) the software, 
 * in whole or in part, to any 3rd party. You expressly acknowledge and agree that use of
 * the software is at your sole risk. No warrantly is provided, either express or implied.
 *
 * @copyright 2016 Cam Site Builder Software
 * @license See license agreement in license.txt
 * @version 2.10
 * @link http://www.roboscripts.net/
 * @file available since Release 1.00
 */

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_count_online_models_tag_filtering($tags, $settings_details)
{
	global $count;
	global $maindb;
	global $array_catego_gender;

	// [1] -  Select cat targeting
	$array_catego_gender = array();
	$array_catego_name = array();
	$catres = mysqli_query($maindb, "SELECT targeting_category, category_gender FROM cb_display_targeting");
	while ($cat_detail = mysqli_fetch_array($catres)) {
		$array_catego_gender[] = $cat_detail['category_gender'];
		$array_catego_name[] = $cat_detail['targeting_category'];
	}

	switch($settings_details['cam_site']) {

	// Chaturbate & Camgasm
	case '1':
	case '6':
		$count = cb_count_online_models_tag_filtering_cb($tags);
		break;

	// LiveJasmin
	case '3':
	case '10':
	case '11':
	case '12':
	case '13':
		$count = cb_count_online_models_tag_filtering_lj($tags);
		break;	

	// Streamate
	case '5':
	case '8':
	case '9':
		$count = cb_count_online_models_tag_filtering_sm($tags);
		break;	
	}

	return $count;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_count_online_models_tag_filtering_cb($tag_name)
{
	global $array_catego_gender;
	$online_file = WPBD_PATH . '/data/online.xml';
	$i = 0;

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$result = file_get_contents($online_file);

		// Parse XML file
		$xml = simplexml_load_string($result);
		$performers = $xml->resource;

		if (!empty($performers)){

			foreach($performers as $items){

  				if(count($array_catego_gender) > 0 && in_array($items->gender, $array_catego_gender) && isset($items->tags) && cb_validate_tag_filtering_cb($items->tags, $tag_name)) {
					$i++;
  				}
  				else if(count($array_catego_gender) < 1 && isset($items->tags) && cb_validate_tag_filtering_cb($items->tags, $tag_name)) {
					$i++;
  				}

			}
		}
	}

	return $i;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_count_online_models_tag_filtering_lj($tag_name)
{
	global $array_catego_gender;
	$online_file = WPBD_PATH . '/data/online.xml';
	$i = 0;

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$result = file_get_contents($online_file);

		// Parse XML file
		$xml = simplexml_load_string($result);
		$performers = $xml->data->models->model;

		if (!empty($performers)){

			foreach($performers as $items){

  				if(count($array_catego_gender) > 0 && isset($items->profilePictureUrl->size320x240) && in_array($items->category, $array_catego_gender) && isset($items->details->willingnesses) && cb_validate_tag_filtering_lj($items->details->willingnesses, $tag_name)) {
					$i++;
  				}
  				else if(count($array_catego_gender) < 1 && isset($items->profilePictureUrl->size320x240) && isset($items->details->willingnesses) && cb_validate_tag_filtering_lj($items->details->willingnesses, $tag_name)) {
					$i++;
  				}

			}
		}
	}

	return $i;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_count_online_models_tag_filtering_sm($tag_name)
{
	global $array_catego_gender;
	$online_file = WPBD_PATH . '/data/online.xml';
	$i = 0;

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$result = file_get_contents($online_file);

		// Parse XML file
		$xml = simplexml_load_string($result);
		$data = $xml->AvailablePerformers;
		$performers = $data->Performer;

		if (isset($performers['Name'])){

			foreach($performers as $items){

  				if(count($array_catego_gender) > 0 && isset($items->Media->Pic->Full['Src']) && cb_check_sm_categories($array_catego_gender, $items) && isset($items['Fetishes']) && cb_validate_tag_filtering_sm($items['Fetishes'], $tag_name)) {
					$i++;
  				}
  				else if(count($array_catego_gender) < 1 && isset($items->Media->Pic->Full['Src']) && isset($items['Fetishes']) && cb_validate_tag_filtering_sm($items['Fetishes'], $tag_name)) {
					$i++;
  				}
			}
		}
	}

	return $i;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_validate_tag_filtering_cb($tag_data, $tag_name)
{
	// Set tags
	$tags_array = array();
	$tags_array = $tag_data;
	$split_tags = explode(',', $tag_name);
	foreach($tags_array as $tag_items){
		$tag_list = $tag_items->resource;
		foreach($tag_list as $tags){
			foreach($split_tags as $tag_lists){
  				if(strpos($tags, $tag_lists)!==false) {
 					return true;
  				}
			}
		}
	}

	return false;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_validate_tag_filtering_lj($tag_data, $tag_name)
{
	// Set tags
	$tags_array = array();
	$tags_array = $tag_data;
	$split_tags = explode(',', $tag_name);
	foreach($tags_array as $tag_items){
		$tag_list = $tag_items->willingness;
		foreach($tag_list as $tags){
			foreach($split_tags as $tag_lists){
  				if(strpos($tags, $tag_lists)!==false) {
 					return true;
  				}
			}
		}
	}

	return false;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_validate_tag_filtering_sm($tag_data, $tag_name)
{
	// Set tags
	$split_tags = explode(',', $tag_name);
	foreach($split_tags as $tag_lists){
  		if(strpos($tag_data, $tag_lists)!==false) {
 			return true;
  		}
	}

	return false;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_div_index_cb_tags($content, $url, $img, $name, $alt, $age, $min, $users, $orientation, $start, $page) 
{
	// Set gender
	switch($orientation) {
	case 'gay':
		$class = 'user-male';
		break;

	default:
		$class = 'user-female';
		break;
	}

	$content = str_replace("#url#", $url, $content);
	$content = str_replace("#start-id#", $start, $content);
	$content = str_replace("#page-id#", $page, $content);
	$content = str_replace("#pic#", $image_folder . $img, $content);
	$content = str_replace("#alt#", $alt, $content);
	$content = str_replace("#description#", ucfirst($name), $content);
	$content = str_replace("#class#", $class, $content);
	$content = str_replace("#age#", $age, $content);
	$content = str_replace("#online#", trim(number_format($min / 60, 0)), $content);
	$content = str_replace("#users#", number_format("$users", 0), $content);

	echo $content;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                    (5) Function to build the website table                     //
//                                                                                //
//                           - @param string $pagi_start                          //
//                           - @param string $pagi_current                        //
//                           - @global variable $maindb                           //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_div_index_bc_tags($content, $url, $img, $name, $alt, $age, $online, $users, $orientation, $start, $page) 
{
	// Set gender
	switch($orientation) {
	case 'gay':
		$class = 'user-male';
		break;

	default:
		$class = 'user-female';
		break;
	}

	$content = str_replace("#url#", $url, $content);
	$content = str_replace("#start-id#", $start, $content);
	$content = str_replace("#page-id#", $page, $content);
	$content = str_replace("#pic#", $image_folder . $img, $content);
	$content = str_replace("#alt#", $alt, $content);
	$content = str_replace("#description#", ucfirst($name), $content);
	$content = str_replace("#class#", $class, $content);
	$content = str_replace("#age#", $age, $content);
	$content = str_replace("#online#", $online, $content);
	$content = str_replace("#users#", $users, $content);

	echo $content . "\n";
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_main_index_table_tag_filtering($pagi_start, $pagi_current, $settings_details)
{
	// Set cam site
	switch($settings_details['cam_site']){

	// Chaturbate & Camgasm
	case '1':
	case '6':
		cb_build_main_index_table_cb_tag_filtering($pagi_start, $pagi_current, $settings_details);
		break;

	// LiveJasmin
	case '3':
	case '10':
	case '11':
	case '12':
	case '13':
		cb_build_main_index_table_lj_tag_filtering($pagi_start, $pagi_current, $settings_details, $settings_details['cam_site']);
		break;

	// Streamate
	case '5':
	case '8':
	case '9':
		cb_build_main_index_table_sm_tag_filtering($pagi_start, $pagi_current, $settings_details, $settings_details['cam_site']);
		break;
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_main_index_table_cb_tag_filtering($pagi_start, $pagi_current, $script_detail)
{
	global $maindb;

	// [1] -  Validate license
	$setres = mysqli_query($maindb, "SELECT license FROM cb_users");
	$row = mysqli_fetch_assoc($setres);
	if (empty($row['license'])){
		return false;
	}

	// Set variables
	$number_of_thumbs = $script_detail['number_of_thumbs'];
	$image_folder = $script_detail['image_folder'];
	$gallery_folder = $script_detail['gallery_folder'];
	$trade_script = $script_detail['trade_script'];
	$current_url = $script_detail['current_url'];
	$enable_sub_directory = $script_detail['enable_sub_directory'];
	$sub_directory_folder = $script_detail['sub_directory_folder'];
	$use_spinned_text = $script_detail['display_auto_urls'];
	$auto_title_size = $script_detail['auto_title_size'];
	$select_image_alt = $script_detail['select_image_alt'];
	$select_theme = $script_detail['select_theme'];
	$hotlink_pics = $script_detail['hotlink_pics'];
	$thumb_size = $script_detail['index_thumbs_size'];
	$tag = $script_detail['tag_filter'];

	// Validate theme file
	$get_content_file = false;
	$content_file = file_get_contents(WPBD_PATH . "/theme/" . $select_theme . "/theme/content.html");
	if ($content_file && strlen($content_file) > 100){$get_content_file = true;}

	// Set thumb size
	if ($thumb_size == 2){
		$content_file = str_replace('col-sm-3 col-md-2 col-lg-1', 'col-sm-4 col-md-3 col-lg-2', $content_file);
	}

	// Auto-content
	require_once WPBD_PATH . '/auto-content/chaturbate/cb.content.php';

	global $count;
	global $model_category;
	global $array_model;
	global $array_catego_gender;
	global $queries;

	$thumbs_count = ($number_of_thumbs * $pagi_current) - $number_of_thumbs;

	// DISPLAY FRONT PAGE & PAGINATION
	if ($thumbs_count < $count) {

		$i = 0;
		$x = 0;

		$online_file = WPBD_PATH . '/data/online.xml';

		if (file_exists($online_file) && @filesize($online_file) > 1000) {

			$result = file_get_contents($online_file);

			// Parse XML file
			$xml = simplexml_load_string($result);
			$performers = $xml->resource;

			if (!empty($performers)){
				foreach($performers as $items){

					if(count($array_catego_gender) > 0 && in_array($items->gender, $array_catego_gender) && cb_validate_tag_filtering_cb($items->tags, $tag)){
						$i++;
					}
					else if(count($array_catego_gender) < 1 && cb_validate_tag_filtering_cb($items->tags, $tag)){
						$i++;
					}

					if(isset($items->username) && count($array_catego_gender) > 0 && in_array($items->gender, $array_catego_gender) && cb_validate_tag_filtering_cb($items->tags, $tag) && $i > $pagi_start && $i < ($number_of_thumbs + $pagi_start + 1) || 
					isset($items->username) && count($array_catego_gender) < 1 && cb_validate_tag_filtering_cb($items->tags, $tag) && $i > $pagi_start && $i < ($number_of_thumbs + $pagi_start + 1)){

						$click_url = null;
						$image_alt = null;
						$galres = null;
						$nameres = null;

						// IF NOT USING SPINNED TEXT
						if($use_spinned_text != 1){

							// SELECT FROM GALLERIES
							$galres = mysqli_query($maindb, "SELECT * FROM cb_galleries WHERE model_name='$items->username' AND cam_site='1'");

							// IF NOT FOUND IN GALLERIES
							if (!$galres || !mysqli_num_rows($galres)) {

								// Set gender
								switch($items->gender) {
								case 'f':
								case 'c':
									$model_orientation = 'straight';
									break;

								case 'm':
									$model_orientation = 'gay';
									break;

								case 's':
									$model_orientation = 'shemale';
									break;
								}

								// SELECT A GALLERY TITLE & URL
								$nameres = mysqli_query($maindb, "SELECT entry_id, blog_names, blog_titles FROM cb_content_blog_names WHERE used_time='0' AND text_orientation='$model_orientation' LIMIT 1");

								// IF NONE FOUND -> USE THE MODEL NAME
								if (!$nameres || !mysqli_num_rows($nameres)) {

									$click_url = null;
									$image_alt = null;
									$image_alt = $items->username;

									if ($enable_sub_directory == 1) {
										$click_url = $current_url . $sub_directory_folder . $gallery_folder . strtolower($items->username) . '/';
									}
									else {
										$click_url = $current_url . $gallery_folder . strtolower($items->username) . '/';
									}

									// Validate Trade Script
									if (!empty($trade_script)){
										$click_url = str_replace("#url#", $click_url, $trade_script);
									}
								}

								// IF FOUND -> USE AVAILABLE GALLERY TITLE & URL
								else {
									$name_detail = mysqli_fetch_assoc($nameres);
									if(strpos($name_detail['blog_names'], ':NAME:')!==false){
										$name_detail['blog_names'] = str_replace(':NAME:', "" . str_replace('_', '-', strtolower($items->username)), $name_detail['blog_names']);
									}

									if(strpos($name_detail['blog_titles'], ':NAME:')!==false){
										$name_detail['blog_titles'] = str_replace(':NAME:', "" . ucfirst($items->username), $name_detail['blog_titles']);
									}

									$image_alt = null;
									$click_url = null;
									$image_alt = $name_detail['blog_titles'];

									if ($enable_sub_directory == 1) {
										$click_url = $current_url . $sub_directory_folder . $gallery_folder . $name_detail['blog_names'] . '/';
									}
									else {
										$click_url = $current_url . $gallery_folder . $name_detail['blog_names'] . '/';
									}

									// Validate Trade Script
									if (!empty($trade_script)){
										$click_url = str_replace("#url#", $click_url, $trade_script);
									}

									// SELECT QUERY
									$contres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->username' AND cam_site='1'");
									$model_detail = mysqli_fetch_array($contres);

									// Failsafe
									if ($contres && mysqli_num_rows($contres) > 0) {

										// UPDATE QUERY
										$insert = mysqli_query($maindb, "INSERT INTO cb_galleries (model_id, model_name, model_thumbnail, model_img_path, gallery_name, gallery_title, gallery_click_link, model_status, model_bio_chat_room_url, model_bio_chat_room_url_revshare, cam_site) VALUES ('$model_detail[entry_id]', '$model_detail[model_name]', '$model_detail[model_thumbnail]', '$model_detail[model_img_path]', '$name_detail[blog_names]', '$name_detail[blog_titles]', '$model_detail[model_room_url]', '1', '$model_detail[model_bio_chat_room_url]', '$model_detail[model_bio_chat_room_url_revshare]', '1')");
									}
									else {
										$insert = false;
									}

									if ($insert) {
										mysqli_query($maindb, "UPDATE cb_content_blog_names SET used_time='1' WHERE entry_id='$name_detail[entry_id]'");
									}
									else {
										// If insert query was not successfull
										$click_url = null;
										if ($enable_sub_directory == 1) {
											$click_url = $current_url . $sub_directory_folder . $gallery_folder . strtolower($items->username) . '/';
										}
										else {
											$click_url = $current_url . $gallery_folder . strtolower($items->username) . '/';
										}

										// Validate Trade Script
										if (!empty($trade_script)){
											$click_url = str_replace("#url#", $click_url, $trade_script);
										}
									}
								}
							}

							// IF FOUND IN GALLERIES
							else {
								$gals_detail = mysqli_fetch_assoc($galres);
								$image_alt = null;
								$click_url = null;
								$image_alt = $gals_detail['gallery_title'];

								if ($enable_sub_directory == 1) {
									$click_url = $current_url . $sub_directory_folder . $gallery_folder . $gals_detail['gallery_name'] . '/';
								}
								else {
									$click_url = $current_url . $gallery_folder . $gals_detail['gallery_name'] . '/';
								}

								// Validate Trade Script
								if (!empty($trade_script)){
									$click_url = str_replace("#url#", $click_url, $trade_script);
								}
							}
						}

						// IF USING SPINNED TEXT
						else {
							$model_url = null;
							$click_url = null;
							$image_alt = null;

							$titleres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->username' AND cam_site='1'");
							$title_detail = mysqli_fetch_array($titleres);

							// Mysql DB failsafe
							if (empty($title_detail['spinned_url']) || empty($title_detail['spinned_title'])) {
								$auto_title = cb_create_title($items->username, $maindb, $auto_title_size, $title_detail, $script_detail);
								$model_url = $auto_title['model_url'];
								$image_alt = $auto_title['model_title'];
							}
							else {
								$model_url = $title_detail['spinned_url'];
								$image_alt = $title_detail['spinned_title'];
							}

							if ($enable_sub_directory == 1) {
								$click_url = $current_url . $sub_directory_folder . $gallery_folder . $model_url . '/';
							}
							else {
								$click_url = $current_url . $gallery_folder . $model_url . '/';
							}

							// Validate Trade Script
							if (!empty($trade_script)){
								$click_url = str_replace("#url#", $click_url, $trade_script);
							}
						}

						// IF HOTLINK PICS
						$model_img_path = null;
						if ($hotlink_pics == 1){
							$model_img_path = $items->image_url;
						}
						else {
							// SELECT QUERY
							$imgres = mysqli_query($maindb, "SELECT model_img_path FROM cb_aggregator_content WHERE model_name='$items->username' AND cam_site='1'");
							$img_detail = mysqli_fetch_array($imgres);
							if ($enable_sub_directory == 1) {
								$model_img_path = $sub_directory_folder . $img_detail['model_img_path'];
							}
							else {
								$model_img_path = $img_detail['model_img_path'];
							}
						}

						if (empty($image_alt) || $select_image_alt != 1){
							$image_alt = null;
							$image_alt = $items->username;
						}

						// Set gender
						switch($items->gender) {
						case 'f':
						case 'c':
							$model_orientation = 'straight';
							break;

						case 'm':
							$model_orientation = 'gay';
							break;

						case 's':
							$model_orientation = 'shemale';
							break;
						}

						if(!empty($model_img_path)){

							// BUILD THE TABLE
							if ($get_content_file && strpos($content_file, '#url#')!==false && strpos($content_file, '#pic#')!==false){
				                            cb_build_div_index_cb_tags($content_file, $click_url, $model_img_path, ucfirst($items->username), $image_alt, $items->age, $items->seconds_online, $items->num_users, $model_orientation, $pagi_start, $pagi_current);
							}

							$x++;
						}
					}
				}
			}
		}
	}

	if (empty($category) && empty($x) || !empty($category) && empty($e)){
		echo '<div id="gal-404" align="center">Oops! Nothing Was Found!</div>';
		echo '<a href="' . $current_url . '"><img id="gal-404" src="/cb-builder/theme/' . $select_theme . '/assets/images/not-found.png" /></a>';
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_main_index_table_lj_tag_filtering($pagi_start, $pagi_current, $script_detail, $id)
{
	global $maindb;

	// [1] -  Validate license
	$setres = mysqli_query($maindb, "SELECT license FROM cb_users");
	$row = mysqli_fetch_assoc($setres);
	if (empty($row['license'])){
		return false;
	}

	// Set variables
	$number_of_thumbs = $script_detail['number_of_thumbs'];
	$image_folder = $script_detail['image_folder'];
	$gallery_folder = $script_detail['gallery_folder'];
	$trade_script = $script_detail['trade_script'];
	$current_url = $script_detail['current_url'];
	$enable_sub_directory = $script_detail['enable_sub_directory'];
	$sub_directory_folder = $script_detail['sub_directory_folder'];
	$use_spinned_text = $script_detail['display_auto_urls'];
	$auto_title_size = $script_detail['auto_title_size'];
	$select_image_alt = $script_detail['select_image_alt'];
	$select_theme = $script_detail['select_theme'];
	$hotlink_pics = $script_detail['hotlink_pics'];
	$thumb_size = $script_detail['index_thumbs_size'];
	$tag = $script_detail['tag_filter'];

	// Validate theme file
	$get_content_file = false;
	$content_file = file_get_contents(WPBD_PATH . "/theme/" . $select_theme . "/theme/content.html");
	if ($content_file && strlen($content_file) > 100){$get_content_file = true;}

	// Set thumb size
	if ($thumb_size == 2){
		$content_file = str_replace('col-sm-3 col-md-2 col-lg-1', 'col-sm-4 col-md-3 col-lg-2', $content_file);
	}

	// Auto-content
	require_once WPBD_PATH . '/auto-content/livejasmin/cb.content.php';

	global $count;
	global $model_category;
	global $array_model;
	global $array_catego_gender;
	global $queries;

	$thumbs_count = ($number_of_thumbs * $pagi_current) - $number_of_thumbs;

	// DISPLAY FRONT PAGE & PAGINATION
	if ($thumbs_count < $count) {

		$i = 0;
		$x = 0;

		$online_file = WPBD_PATH . '/data/online.xml';

		if (file_exists($online_file) && @filesize($online_file) > 1000) {

			$result = file_get_contents($online_file);

			// Parse XML file
			$xml = simplexml_load_string($result);
			$performers = $xml->data->models->model;

			if (!empty($performers)){
				foreach($performers as $items){

					// Check banned countries
 					$check_banned_countries = cb_check_banned_countries($items, 'bannedCountries', 'bannedCountry', $country_code, $country_region);

					if(count($array_catego_gender) > 0 && in_array($items->category, $array_catego_gender) && cb_validate_tag_filtering_lj($items->details->willingnesses, $tag) && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries){
						$i++;
					}
					else if(count($array_catego_gender) < 1 && cb_validate_tag_filtering_lj($items->details->willingnesses, $tag) && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries){
						$i++;
					}

					if(isset($items->performerId) && isset($items->profilePictureUrl->size320x240) && cb_validate_tag_filtering_lj($items->details->willingnesses, $tag) && !$check_banned_countries && count($array_catego_gender) > 0 && in_array($items->category, $array_catego_gender) && !in_array($items->performerId, $array_model) && $i > $pagi_start && $i < ($number_of_thumbs + $pagi_start + 1) || 
					isset($items->performerId) && cb_validate_tag_filtering_lj($items->details->willingnesses, $tag) && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries && count($array_catego_gender) < 1 && !in_array($items->performerId, $array_model) && $i > $pagi_start && $i < ($number_of_thumbs + $pagi_start + 1)){

						$click_url = null;
						$image_alt = null;
						$galres = null;
						$nameres = null;

						// IF NOT USING SPINNED TEXT
						if($use_spinned_text != 1){

							// SELECT FROM GALLERIES
							$galres = mysqli_query($maindb, "SELECT * FROM cb_galleries WHERE model_name='$items->username' AND cam_site='$id'");

							// IF NOT FOUND IN GALLERIES
							if (!$galres || !mysqli_num_rows($galres)) {

								// Set gender
								switch($items->category) {
								case 'girl':
								case 'hot flirt':
								case 'soul mate':
								case 'lesbian':
								case 'mature':
								case 'fetish':
								case 'couple':
								case 'boy':
									$model_orientation = 'straight';
									break;

								case 'gay':
									$model_orientation = 'gay';
									break;

								case 'transgender':
									$model_orientation = 'shemale';
									break;
								}

								// SELECT A GALLERY TITLE & URL
								$nameres = mysqli_query($maindb, "SELECT entry_id, blog_names, blog_titles FROM cb_content_blog_names WHERE used_time='0' AND text_orientation='$model_orientation' LIMIT 1");

								// IF NONE FOUND -> USE THE MODEL NAME
								if (!$nameres || !mysqli_num_rows($nameres)) {

									$click_url = null;
									$image_alt = null;
									$image_alt = $items->username;

									if ($enable_sub_directory == 1) {
										$click_url = $current_url . $sub_directory_folder . $gallery_folder . strtolower($items->performerId) . '/';
									}
									else {
										$click_url = $current_url . $gallery_folder . strtolower($items->performerId) . '/';
									}

									// Validate Trade Script
									if (!empty($trade_script)){
										$click_url = str_replace("#url#", $click_url, $trade_script);
									}
								}

								// IF FOUND -> USE AVAILABLE GALLERY TITLE & URL
								else {
									$name_detail = mysqli_fetch_assoc($nameres);
									if(strpos($name_detail['blog_names'], ':NAME:')!==false){
										$name_detail['blog_names'] = str_replace(':NAME:', "" . str_replace('_', '-', strtolower($items->performerId)), $name_detail['blog_names']);
									}

									if(strpos($name_detail['blog_titles'], ':NAME:')!==false){
										$name_detail['blog_titles'] = str_replace(':NAME:', "" . ucfirst($items->performerId), $name_detail['blog_titles']);
									}

									$image_alt = null;
									$click_url = null;
									$image_alt = $name_detail['blog_titles'];

									if ($enable_sub_directory == 1) {
										$click_url = $current_url . $sub_directory_folder . $gallery_folder . $name_detail['blog_names'] . '/';
									}
									else {
										$click_url = $current_url . $gallery_folder . $name_detail['blog_names'] . '/';
									}

									// Validate Trade Script
									if (!empty($trade_script)){
										$click_url = str_replace("#url#", $click_url, $trade_script);
									}

									// SELECT QUERY
									$contres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->performerId' AND cam_site='$id'");
									$model_detail = mysqli_fetch_array($contres);

									// Failsafe
									if ($contres && mysqli_num_rows($contres) > 0) {

										// UPDATE QUERY
										$insert = mysqli_query($maindb, "INSERT INTO cb_galleries (model_id, model_name, model_thumbnail, model_img_path, gallery_name, gallery_title, gallery_click_link, model_status, model_bio_chat_room_url, model_bio_chat_room_url_revshare, cam_site) VALUES ('$model_detail[entry_id]', '$model_detail[model_name]', '$model_detail[model_thumbnail]', '$model_detail[model_img_path]', '$name_detail[blog_names]', '$name_detail[blog_titles]', '$model_detail[model_room_url]', '1', '$model_detail[model_bio_chat_room_url]', '$model_detail[model_bio_chat_room_url_revshare]', '$id')");
									}
									else {
										$insert = false;
									}

									if ($insert) {
										mysqli_query($maindb, "UPDATE cb_content_blog_names SET used_time='1' WHERE entry_id='$name_detail[entry_id]'");
									}
									else {
										// If insert query was not successfull
										$click_url = null;
										if ($enable_sub_directory == 1) {
											$click_url = $current_url . $sub_directory_folder . $gallery_folder . strtolower($items->performerId) . '/';
										}
										else {
											$click_url = $current_url . $gallery_folder . strtolower($items->performerId) . '/';
										}

										// Validate Trade Script
										if (!empty($trade_script)){
											$click_url = str_replace("#url#", $click_url, $trade_script);
										}
									}
								}
							}

							// IF FOUND IN GALLERIES
							else {
								$gals_detail = mysqli_fetch_assoc($galres);
								$image_alt = null;
								$click_url = null;
								$image_alt = $gals_detail['gallery_title'];

								if ($enable_sub_directory == 1) {
									$click_url = $current_url . $sub_directory_folder . $gallery_folder . $gals_detail['gallery_name'] . '/';
								}
								else {
									$click_url = $current_url . $gallery_folder . $gals_detail['gallery_name'] . '/';
								}

								// Validate Trade Script
								if (!empty($trade_script)){
									$click_url = str_replace("#url#", $click_url, $trade_script);
								}
							}
						}

						// IF USING SPINNED TEXT
						else {
							$model_url = null;
							$click_url = null;
							$image_alt = null;

							$titleres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->performerId' AND cam_site='$id'");
							$title_detail = mysqli_fetch_array($titleres);

							// Mysql DB failsafe
							if (empty($title_detail['spinned_url']) || empty($title_detail['spinned_title'])) {
								$auto_title = cb_create_title($items->performerId, $maindb, $auto_title_size, $title_detail, $script_detail);
								$model_url = $auto_title['model_url'];
								$image_alt = $auto_title['model_title'];
							}
							else {
								$model_url = $title_detail['spinned_url'];
								$image_alt = $title_detail['spinned_title'];
							}

							if ($enable_sub_directory == 1) {
								$click_url = $current_url . $sub_directory_folder . $gallery_folder . $model_url . '/';
							}
							else {
								$click_url = $current_url . $gallery_folder . $model_url . '/';
							}

							// Validate Trade Script
							if (!empty($trade_script)){
								$click_url = str_replace("#url#", $click_url, $trade_script);
							}
						}

						// IF HOTLINK PICS
						$model_img_path = null;
						if ($hotlink_pics == 1){
							$model_img_path = $items->profilePictureUrl->size320x240;
						}
						else {
							// SELECT QUERY
							$imgres = mysqli_query($maindb, "SELECT model_img_path FROM cb_aggregator_content WHERE model_name='$items->performerId' AND cam_site='$id'");
							$img_detail = mysqli_fetch_array($imgres);
							if ($enable_sub_directory == 1) {
								$model_img_path = $sub_directory_folder . $img_detail['model_img_path'];
							}
							else {
								$model_img_path = $img_detail['model_img_path'];
							}
						}

						if (empty($image_alt) || $select_image_alt != 1){
							$image_alt = null;
							$image_alt = $items->performerId;
						}

						// Set gender
						switch($items->category) {
						case 'girl':
						case 'hot flirt':
						case 'soul mate':
						case 'lesbian':
						case 'mature':
						case 'fetish':
						case 'couple':
						case 'boy':
							$model_orientation = 'straight';
							break;

						case 'gay':
							$model_orientation = 'gay';
							break;

						case 'transgender':
							$model_orientation = 'shemale';
							break;
						}

						if(!empty($model_img_path)){

							// Remove second online
							$content_file = str_replace('#online# m - ', '', $content_file);
							$content_file = str_replace(' users', '', $content_file);

							if (empty($items->persons->person->sexualPreference)){
								$items->persons->person->sexualPreference = 'Straight';
							}

							// BUILD THE TABLE
							if ($get_content_file && strpos($content_file, '#url#')!==false && strpos($content_file, '#pic#')!==false){
				                            cb_build_div_index_bc_tags($content_file, $click_url, $model_img_path, ucfirst($items->performerId), $image_alt, $items->persons->person->age, '', ucfirst($items->persons->person->sexualPreference), $model_orientation, $pagi_start, $pagi_current);
							}

							$x++;
						}
					}
				}
			}
		}
	}

	if (empty($category) && empty($x) || !empty($category) && empty($e)){
		echo '<div id="gal-404" align="center">Oops! Nothing Was Found!</div>';
		echo '<a href="' . $current_url . '"><img id="gal-404" src="/cb-builder/theme/' . $select_theme . '/assets/images/not-found.png" /></a>';
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_main_index_table_sm_tag_filtering($pagi_start, $pagi_current, $script_detail, $id)
{
	global $maindb;

	// [1] -  Validate license
	$setres = mysqli_query($maindb, "SELECT license FROM cb_users");
	$row = mysqli_fetch_assoc($setres);
	if (empty($row['license'])){
		return false;
	}

	// Set variables
	$number_of_thumbs = $script_detail['number_of_thumbs'];
	$image_folder = $script_detail['image_folder'];
	$gallery_folder = $script_detail['gallery_folder'];
	$trade_script = $script_detail['trade_script'];
	$current_url = $script_detail['current_url'];
	$enable_sub_directory = $script_detail['enable_sub_directory'];
	$sub_directory_folder = $script_detail['sub_directory_folder'];
	$use_spinned_text = $script_detail['display_auto_urls'];
	$auto_title_size = $script_detail['auto_title_size'];
	$select_image_alt = $script_detail['select_image_alt'];
	$select_theme = $script_detail['select_theme'];
	$hotlink_pics = $script_detail['hotlink_pics'];
	$thumb_size = $script_detail['index_thumbs_size'];
	$tag = $script_detail['tag_filter'];

	// Validate theme file
	$get_content_file = false;
	$content_file = file_get_contents(WPBD_PATH . "/theme/" . $select_theme . "/theme/content.html");
	if ($content_file && strlen($content_file) > 100){$get_content_file = true;}

	// Set thumb size
	if ($thumb_size == 2){
		$content_file = str_replace('col-sm-3 col-md-2 col-lg-1', 'col-sm-4 col-md-3 col-lg-2', $content_file);
	}

	// Auto-content
	require_once WPBD_PATH . '/auto-content/streamate/cb.content.php';

	global $count;
	global $model_category;
	global $array_model;
	global $array_catego_gender;
	global $queries;

	$thumbs_count = ($number_of_thumbs * $pagi_current) - $number_of_thumbs;

	// DISPLAY FRONT PAGE & PAGINATION
	if ($thumbs_count < $count) {

		$i = 0;
		$x = 0;

		$online_file = WPBD_PATH . '/data/online.xml';

		if (file_exists($online_file) && @filesize($online_file) > 1000) {

			$result = file_get_contents($online_file);

			// Parse XML file
			$xml = simplexml_load_string($result);
			$data = $xml->AvailablePerformers;
			$performers = $data->Performer;

			if (isset($performers['Name'])){
				foreach($performers as $items){

					if(count($array_catego_gender) > 0 && !empty($items->Media->Pic->Full['Src']) && cb_check_sm_categories($array_catego_gender, $items) && cb_validate_tag_filtering_sm($items['Fetishes'], $tag)){
						$i++;
					}
					else if(count($array_catego_gender) < 1 && !empty($items->Media->Pic->Full['Src']) && cb_validate_tag_filtering_sm($items['Fetishes'], $tag)){
						$i++;
					}

					if(isset($items['Name']) && count($array_catego_gender) > 0 && cb_check_sm_categories($array_catego_gender, $items) && cb_validate_tag_filtering_sm($items['Fetishes'], $tag) && !empty($items->Media->Pic->Full['Src']) && $i > $pagi_start && $i < ($number_of_thumbs + $pagi_start + 1) || 
					isset($items['Name']) && count($array_catego_gender) < 1 && cb_validate_tag_filtering_sm($items['Fetishes'], $tag) && !empty($items->Media->Pic->Full['Src']) && $i > $pagi_start && $i < ($number_of_thumbs + $pagi_start + 1)){

						$click_url = null;
						$image_alt = null;
						$galres = null;
						$nameres = null;

						// IF NOT USING SPINNED TEXT
						if($use_spinned_text != 1){

							// SELECT FROM GALLERIES
							$galres = mysqli_query($maindb, "SELECT * FROM cb_galleries WHERE model_name='$items[Name]' AND cam_site='$id'");

							// IF NOT FOUND IN GALLERIES
							if (!$galres || !mysqli_num_rows($galres)) {

								// Set gender
								if ($items['Gender'] == 'f' || $items['Gender'] == 'ff'){
									$model_orientation = 'straight';
								}
								else if ($items['Gender'] == 'shm' || $items['Gender'] == 'tm2f' || $items['Gender'] == 'tf2m'){
									$model_orientation = 'straight';
								}
								else if ($items['Gender'] == 'm'){
									$model_orientation = 'gay';
								}
								else {
									$model_orientation = 'straight';
								}

								// SELECT A GALLERY TITLE & URL
								$nameres = mysqli_query($maindb, "SELECT entry_id, blog_names, blog_titles FROM cb_content_blog_names WHERE used_time='0' AND text_orientation='$model_orientation' LIMIT 1");

								// IF NONE FOUND -> USE THE MODEL NAME
								if (!$nameres || !mysqli_num_rows($nameres)) {

									$click_url = null;
									$image_alt = null;
									$image_alt = $items['Name'];

									if ($enable_sub_directory == 1) {
										$click_url = $current_url . $sub_directory_folder . $gallery_folder . strtolower($items['Name']) . '/';
									}
									else {
										$click_url = $current_url . $gallery_folder . strtolower($items['Name']) . '/';
									}

									// Validate Trade Script
									if (!empty($trade_script)){
										$click_url = str_replace("#url#", $click_url, $trade_script);
									}
								}

								// IF FOUND -> USE AVAILABLE GALLERY TITLE & URL
								else {
									$name_detail = mysqli_fetch_assoc($nameres);
									if(strpos($name_detail['blog_names'], ':NAME:')!==false){
										$name_detail['blog_names'] = str_replace(':NAME:', "" . str_replace('_', '-', strtolower($items['Name'])), $name_detail['blog_names']);
									}

									if(strpos($name_detail['blog_titles'], ':NAME:')!==false){
										$name_detail['blog_titles'] = str_replace(':NAME:', "" . ucfirst($items['Name']), $name_detail['blog_titles']);
									}

									$image_alt = null;
									$click_url = null;
									$image_alt = $name_detail['blog_titles'];

									if ($enable_sub_directory == 1) {
										$click_url = $current_url . $sub_directory_folder . $gallery_folder . $name_detail['blog_names'] . '/';
									}
									else {
										$click_url = $current_url . $gallery_folder . $name_detail['blog_names'] . '/';
									}

									// Validate Trade Script
									if (!empty($trade_script)){
										$click_url = str_replace("#url#", $click_url, $trade_script);
									}

									// SELECT QUERY
									$contres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items[Name]' AND cam_site='$id'");
									$model_detail = mysqli_fetch_array($contres);

									// Failsafe
									if ($contres && mysqli_num_rows($contres) > 0) {

										// UPDATE QUERY
										$insert = mysqli_query($maindb, "INSERT INTO cb_galleries (model_id, model_name, model_thumbnail, model_img_path, gallery_name, gallery_title, gallery_click_link, model_status, model_bio_chat_room_url, model_bio_chat_room_url_revshare, cam_site) VALUES ('$model_detail[entry_id]', '$model_detail[model_name]', '$model_detail[model_thumbnail]', '$model_detail[model_img_path]', '$name_detail[blog_names]', '$name_detail[blog_titles]', '$model_detail[model_room_url]', '1', '$model_detail[model_bio_chat_room_url]', '$model_detail[model_bio_chat_room_url_revshare]', '$id')");
									}
									else {
										$insert = false;
									}

									if ($insert) {
										mysqli_query($maindb, "UPDATE cb_content_blog_names SET used_time='1' WHERE entry_id='$name_detail[entry_id]'");
									}
									else {
										// If insert query was not successfull
										$click_url = null;
										if ($enable_sub_directory == 1) {
											$click_url = $current_url . $sub_directory_folder . $gallery_folder . strtolower($items['Name']) . '/';
										}
										else {
											$click_url = $current_url . $gallery_folder . strtolower($items['Name']) . '/';
										}

										// Validate Trade Script
										if (!empty($trade_script)){
											$click_url = str_replace("#url#", $click_url, $trade_script);
										}
									}
								}
							}

							// IF FOUND IN GALLERIES
							else {
								$gals_detail = mysqli_fetch_assoc($galres);
								$image_alt = null;
								$click_url = null;
								$image_alt = $gals_detail['gallery_title'];

								if ($enable_sub_directory == 1) {
									$click_url = $current_url . $sub_directory_folder . $gallery_folder . $gals_detail['gallery_name'] . '/';
								}
								else {
									$click_url = $current_url . $gallery_folder . $gals_detail['gallery_name'] . '/';
								}

								// Validate Trade Script
								if (!empty($trade_script)){
									$click_url = str_replace("#url#", $click_url, $trade_script);
								}
							}
						}

						// IF USING SPINNED TEXT
						else {
							$model_url = null;
							$click_url = null;
							$image_alt = null;

							$titleres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items[Name]' AND cam_site='$id'");
							$title_detail = mysqli_fetch_array($titleres);

							// Mysql DB failsafe
							if (empty($title_detail['spinned_url']) || empty($title_detail['spinned_title'])) {
								$auto_title = cb_create_title($items['Name'], $maindb, $auto_title_size, $title_detail, $script_detail);
								$model_url = $auto_title['model_url'];
								$image_alt = $auto_title['model_title'];
							}
							else {
								$model_url = $title_detail['spinned_url'];
								$image_alt = $title_detail['spinned_title'];
							}

							if ($enable_sub_directory == 1) {
								$click_url = $current_url . $sub_directory_folder . $gallery_folder . $model_url . '/';
							}
							else {
								$click_url = $current_url . $gallery_folder . $model_url . '/';
							}

							// Validate Trade Script
							if (!empty($trade_script)){
								$click_url = str_replace("#url#", $click_url, $trade_script);
							}
						}

						// IF HOTLINK PICS
						$model_img_path = null;
						if ($hotlink_pics == 1){
							$model_img_path = $items->Media->Pic->Full['Src'];
						}
						else {
							// SELECT QUERY
							$imgres = mysqli_query($maindb, "SELECT model_img_path FROM cb_aggregator_content WHERE model_name='$items[Name]' AND cam_site='$id'");
							$img_detail = mysqli_fetch_array($imgres);
							if ($enable_sub_directory == 1) {
								$model_img_path = $sub_directory_folder . $img_detail['model_img_path'];
							}
							else {
								$model_img_path = $img_detail['model_img_path'];
							}
						}

						if (empty($image_alt) || $select_image_alt != 1){
							$image_alt = null;
							$image_alt = $items['Name'];
						}

						// Set gender
						if ($items['Gender'] == 'f' || $items['Gender'] == 'ff'){
							$model_orientation = 'straight';
						}
						else if ($items['Gender'] == 'shm' || $items['Gender'] == 'tm2f' || $items['Gender'] == 'tf2m'){
							$model_orientation = 'straight';
						}
						else if ($items['Gender'] == 'm'){
							$model_orientation = 'gay';
						}
						else {
							$model_orientation = 'straight';
						}

						$content_file = str_replace('id="image-index"', 'id="image-index-sm"', $content_file);

						if(!empty($model_img_path)){

							// Remove second online
							$content_file = str_replace('#online# m - ', '', $content_file);
							$content_file = str_replace(' users', '', $content_file);

							if (empty($items['SexPref'])){
								$items['SexPref'] = 'Straight';
							}

							if (empty($items['Age'])){
								$items['Age'] = '25';
							}

							// BUILD THE TABLE
							if ($get_content_file && strpos($content_file, '#url#')!==false && strpos($content_file, '#pic#')!==false){
				                            cb_build_div_index_bc_tags($content_file, $click_url, $model_img_path, ucfirst($items['Name']), $image_alt, $items['Age'], '', ucfirst($items['SexPref']), $model_orientation, $pagi_start, $pagi_current);
							}

							$x++;
						}					
					}
				}
			}
		}
	}

	if (empty($category) && empty($x) || !empty($category) && empty($e)){
		echo '<div id="gal-404" align="center">Oops! Nothing Was Found!</div>';
		echo '<a href="' . $current_url . '"><img id="gal-404" src="/cb-builder/theme/' . $select_theme . '/assets/images/not-found.png" /></a>';
	}
}

?>