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

function cb_build_div_index_cb($content, $url, $img, $name, $alt, $age, $min, $users, $orientation, $start, $page) 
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

	// Set gender
	switch($orientation) {
	case 'gay':
		$gender = '<i class="fa fa-mars-stroke"></i>';
		break;
	case 'shemale':
		$gender = '<i class="fa fa-transgender"></i>';
		break;

	default:
		$gender = '<i class="fa fa-venus"></i>';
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
	$content = str_replace("#gender#", $gender, $content);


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

function cb_build_div_index_bc($content, $url, $img, $name, $alt, $age, $online, $users, $orientation, $start, $page) 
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

	// Set gender
	switch($orientation) {
	case 'gay':
		$gender = '<i class="fa fa-mars-stroke"></i>';
		break;
	case 'shemale':
		$gender = '<i class="fa fa-transgender"></i>';
		break;

	default:
		$gender = '<i class="fa fa-venus"></i>';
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
	$content = str_replace("#gender#", $gender, $content);

	echo $content . "\n";
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_main_index_table($pagi_start, $pagi_current, $category, $settings_details)
{
	// Set cam site
	switch($settings_details['cam_site']){

	// Chaturbate & Camgasm
	case '1':
	case '6':
		cb_build_main_index_table_cb($pagi_start, $pagi_current, $category, $settings_details);
		break;

	// Bongacams
	case '2':
		cb_build_main_index_table_bc($pagi_start, $pagi_current, $category, $settings_details);
		break;

	// LiveJasmin
	case '3':
		cb_build_main_index_table_lj($pagi_start, $pagi_current, $category, $settings_details, '3');
		break;
	case '10':
		cb_build_main_index_table_lj($pagi_start, $pagi_current, $category, $settings_details, '10');
		break;
	case '11':
		cb_build_main_index_table_lj($pagi_start, $pagi_current, $category, $settings_details, '11');
		break;
	case '12':
		cb_build_main_index_table_lj($pagi_start, $pagi_current, $category, $settings_details, '12');
		break;

	// Livesexasian
	case '13':
		cb_build_main_index_table_lvsa($pagi_start, $pagi_current, $category, $settings_details);
		break;

	// Imlive
	case '4':
		cb_build_main_index_table_il($pagi_start, $pagi_current, $category, $settings_details);
		break;

	// Streamate
	case '5':
		cb_build_main_index_table_sm($pagi_start, $pagi_current, $category, $settings_details, '5');
		break;
	case '8':
		cb_build_main_index_table_sm($pagi_start, $pagi_current, $category, $settings_details, '8');
		break;
	case '9':
		cb_build_main_index_table_sm($pagi_start, $pagi_current, $category, $settings_details, '9');
		break;

	// Xlovecam
	case '7':
		cb_build_main_index_table_xc($pagi_start, $pagi_current, $category, $settings_details);
		break;

	// Camsoda
	case '14':
		cb_build_main_index_table_cs($pagi_start, $pagi_current, $category, $settings_details);
		break;

	// Stripchat
	case '15':
		cb_build_main_index_table_sc($pagi_start, $pagi_current, $category, $settings_details);
		break;
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_main_index_table_cb($pagi_start, $pagi_current, $category, $script_detail)
{
	global $maindb;
	global $is_multi;
	global $use_id;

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

	// Validate theme file
	$get_content_file = false;
	$content_file = file_get_contents(WPBD_PATH . "/theme/" . $select_theme . "/theme/content.html");
	if ($content_file && strlen($content_file) > 100){$get_content_file = true;}

	// Set thumb size
	if ($thumb_size == 2){
		$content_file = str_replace('col-sm-3 col-md-2 col-lg-1', 'col-sm-4 col-md-3 col-lg-2', $content_file);
	}

	if ($is_multi == 1){

		if ($use_id == 1){

			// Set path
			$cam_site_folder = '1/';
		}
		else {
			// Set path
			$cam_site_folder = 'chaturbate/';
		}
	}
	else {
		// Set path
		$cam_site_folder = '';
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
	if (empty($category) && $thumbs_count < $count) {

		$i = 0;
		$x = 0;

		if ($is_multi == 1){
			$online_file = WPBD_PATH . '/data/online_1.xml';
		}
		else {
			$online_file = WPBD_PATH . '/data/online.xml';
		}

		if (file_exists($online_file) && @filesize($online_file) > 1000) {

			$result = file_get_contents($online_file);

			// Parse XML file
			$xml = simplexml_load_string($result);
			$performers = $xml->resource;

			if (!empty($performers)){
				foreach($performers as $items){

					if(count($array_catego_gender) > 0 && in_array($items->gender, $array_catego_gender)){
						$i++;
					}
					else if(count($array_catego_gender) < 1){
						$i++;
					}

					if(isset($items->username) && count($array_catego_gender) > 0 && in_array($items->gender, $array_catego_gender) && !in_array($items->username, $array_model) && $i > $pagi_start && $i < ($number_of_thumbs + $pagi_start + 1) || isset($items->username) && count($array_catego_gender) < 1 && !in_array($items->username, $array_model) && $i > $pagi_start && $i < ($number_of_thumbs + $pagi_start + 1)){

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
										$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . strtolower($items->username) . '/';
									}
									else {
										$click_url = $current_url . $gallery_folder . $cam_site_folder . strtolower($items->username) . '/';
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
										$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';
									}
									else {
										$click_url = $current_url . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';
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
											$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . strtolower($items->username) . '/';
										}
										else {
											$click_url = $current_url . $gallery_folder . $cam_site_folder . strtolower($items->username) . '/';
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
									$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
								}
								else {
									$click_url = $current_url . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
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
								$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $model_url . '/';
							}
							else {
								$click_url = $current_url . $gallery_folder . $cam_site_folder . $model_url . '/';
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
				                            cb_build_div_index_cb($content_file, $click_url, $model_img_path, ucfirst($items->username), $image_alt, $items->age, $items->seconds_online, $items->num_users, $model_orientation, $pagi_start, $pagi_current);
							}

							$x++;
						}
					}
				}
			}
		}
	}

	// IF CATEGORY PAGE
	if (!empty($category)) {

		if ($is_multi == 1){
			$online_file = WPBD_PATH . '/data/online_1.xml';
		}
		else {
			$online_file = WPBD_PATH . '/data/online.xml';
		}

		$d = 0;
		$e = 0;

		$count_start = ($number_of_thumbs + $pagi_start) -  $number_of_thumbs;

		if (file_exists($online_file) && @filesize($online_file) > 1000) {

			$result = file_get_contents($online_file);

			// Parse XML file
			$xml = simplexml_load_string($result);
			$performers = $xml->resource;

			if (!empty($performers) && $thumbs_count < $count){

				foreach($performers as $items){

					if (isset($items->username) && $items->gender == $model_category && !in_array($items->username, $array_names)){

						$d++;

						if ($d > $count_start && $e < $number_of_thumbs){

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
											$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . strtolower($items->username) . '/';
										}
										else {
											$click_url = $current_url . $gallery_folder . $cam_site_folder . strtolower($items->username) . '/';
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
											$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';
										}
										else {
											$click_url = $current_url . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';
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
												$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . strtolower($items->username) . '/';
											}
											else {
												$click_url = $current_url . $gallery_folder . $cam_site_folder . strtolower($items->username) . '/';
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
										$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
									}
									else {
										$click_url = $current_url . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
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
									$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $model_url . '/';
								}
								else {
									$click_url = $current_url . $gallery_folder . $cam_site_folder . $model_url . '/';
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
				                            	cb_build_div_index_cb($content_file, $click_url, $model_img_path, ucfirst($items->username), $image_alt, $items->age, $items->seconds_online, $items->num_users, $model_orientation, $pagi_start, $pagi_current);
								}

								$e++;
							}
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

function cb_build_main_index_table_bc($pagi_start, $pagi_current, $category, $script_detail)
{
	global $maindb;
	global $is_multi;
	global $use_id;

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
	$use_https = $script_detail['use_https'];
	$thumb_size = $script_detail['index_thumbs_size'];

	// Validate theme file
	$get_content_file = false;
	$content_file = file_get_contents(WPBD_PATH . "/theme/" . $select_theme . "/theme/content.html");
	if ($content_file && strlen($content_file) > 100){$get_content_file = true;}

	// Set thumb size
	if ($thumb_size == 2){
		$content_file = str_replace('col-sm-3 col-md-2 col-lg-1', 'col-sm-4 col-md-3 col-lg-2', $content_file);
	}

	if ($is_multi == 1){

		if ($use_id == 1){

			// Set path
			$cam_site_folder = '2/';
		}
		else {
			// Set path
			$cam_site_folder = 'bongacams/';
		}
	}
	else {
		// Set path
		$cam_site_folder = '';
	}

	// Auto-content
	require_once WPBD_PATH . '/auto-content/bongacams/cb.content.php';

	global $count;
	global $model_category;
	global $array_model;
	global $array_catego_gender;
	global $queries;

	$thumbs_count = ($number_of_thumbs * $pagi_current) - $number_of_thumbs;

	// DISPLAY FRONT PAGE & PAGINATION
	if (empty($category) && $thumbs_count < $count) {

		$i = 0;
		$x = 0;

		if ($is_multi == 1){
			$online_file = WPBD_PATH . '/data/online_2.xml';
		}
		else {
			$online_file = WPBD_PATH . '/data/online.xml';
		}

		if (file_exists($online_file) && @filesize($online_file) > 1000) {

			$result = file_get_contents($online_file);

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
				foreach($performers as $items){

					if(count($array_catego_gender) > 0 && in_array($items->gender, $array_catego_gender)){
						$i++;
					}
					else if(count($array_catego_gender) < 1){
						$i++;
					}

					if(isset($items->username) && count($array_catego_gender) > 0 && in_array($items->gender, $array_catego_gender) && !in_array($items->username, $array_model) && $i > $pagi_start && $i < ($number_of_thumbs + $pagi_start + 1) || isset($items->username) && count($array_catego_gender) < 1 && !in_array($items->username, $array_model) && $i > $pagi_start && $i < ($number_of_thumbs + $pagi_start + 1)){

						$galres = null;
						$nameres = null;

						// IF NOT USING SPINNED TEXT
						if($use_spinned_text != 1){

							// SELECT FROM GALLERIES
							$galres = mysqli_query($maindb, "SELECT * FROM cb_galleries WHERE model_name='$items->username' AND cam_site='2'");

							// IF NOT FOUND IN GALLERIES
							if (!$galres || !mysqli_num_rows($galres)) {

								// Set gender
								switch($items->gender) {
								case 'Female':
								case 'Couple Female + Female':
								case 'Couple Female + Male':
									$model_orientation = 'straight';
									break;

								case 'Males':
								case 'Couple Male + Male':
									$model_orientation = 'gay';
									break;

								case 'Trans':
								case 'Couple Trans + Trans':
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
										$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . strtolower($items->username) . '/';
									}
									else {
										$click_url = $current_url . $gallery_folder . $cam_site_folder . strtolower($items->username) . '/';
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
										$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';
									}
									else {
										$click_url = $current_url . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';
									}

									// Validate Trade Script
									if (!empty($trade_script)){
										$click_url = str_replace("#url#", $click_url, $trade_script);
									}

									// SELECT QUERY
									$contres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->username' AND cam_site='2'");
									$model_detail = mysqli_fetch_array($contres);

									// Failsafe
									if ($contres && mysqli_num_rows($contres) > 0) {

										// UPDATE QUERY
										$insert = mysqli_query($maindb, "INSERT INTO cb_galleries (model_id, model_name, model_thumbnail, model_img_path, gallery_name, gallery_title, gallery_click_link, model_status, model_bio_chat_room_url, model_bio_chat_room_url_revshare, cam_site) VALUES ('$model_detail[entry_id]', '$model_detail[model_name]', '$model_detail[model_thumbnail]', '$model_detail[model_img_path]', '$name_detail[blog_names]', '$name_detail[blog_titles]', '$model_detail[model_room_url]', '1', '$model_detail[model_bio_chat_room_url]', '$model_detail[model_bio_chat_room_url_revshare]', '2')");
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
											$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . strtolower($items->username) . '/';
										}
										else {
											$click_url = $current_url . $gallery_folder . $cam_site_folder . strtolower($items->username) . '/';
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
									$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
								}
								else {
									$click_url = $current_url . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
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

							$titleres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->username' AND cam_site='2'");
							$title_detail = mysqli_fetch_array($titleres);

							// Mysql DB failsafe
							if (empty($title_detail['spinned_url']) || empty($title_detail['spinned_title'])) {
								$auto_title = cb_create_title($items->username, $maindb, $auto_title_size, $title_detail);
								$model_url = $auto_title['model_url'];
								$image_alt = $auto_title['model_title'];
							}
							else {
								$model_url = $title_detail['spinned_url'];
								$image_alt = $title_detail['spinned_title'];
							}

							if ($enable_sub_directory == 1) {
								$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $model_url . '/';
							}
							else {
								$click_url = $current_url . $gallery_folder . $cam_site_folder . $model_url . '/';
							}

							// Validate Trade Script
							if (!empty($trade_script)){
								$click_url = str_replace("#url#", $click_url, $trade_script);
							}
						}

						// IF HOTLINK PICS
						$model_img_path = null;
						if ($hotlink_pics == 1){

							// if HTTPS
							if ($use_https == 1){
								$model_img_path = "https:" . $items->profile_images->thumbnail_image_big;
							}
							else {
								$model_img_path = $items->profile_images->thumbnail_image_big;
							}
						}
						else {
							// SELECT QUERY
							$imgres = mysqli_query($maindb, "SELECT model_img_path FROM cb_aggregator_content WHERE model_name='$items->username' AND cam_site='2'");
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
						case 'Female':
						case 'Couple Female + Female':
						case 'Couple Female + Male':
							$model_orientation = 'straight';
							break;

						case 'Males':
						case 'Couple Male + Male':
							$model_orientation = 'gay';
							break;

						case 'Trans':
						case 'Couple Trans + Trans':
							$model_orientation = 'shemale';
							break;
						}

						if(!empty($model_img_path)){

							// Remove second online
							$content_file = str_replace('#online# m - ', '', $content_file);

							// BUILD THE TABLE
							if ($get_content_file && strpos($content_file, '#url#')!==false && strpos($content_file, '#pic#')!==false){
				                            cb_build_div_index_bc($content_file, $click_url, $model_img_path, ucfirst($items->username), $image_alt, $items->display_age, '', $items->members_count, $model_orientation, $pagi_start, $pagi_current);
							}

							$x++;
						}
					}
				}
			}
		}
	}

	// IF CATEGORY PAGE
	if (!empty($category)) {

		if ($is_multi == 1){
			$online_file = WPBD_PATH . '/data/online_2.xml';
		}
		else {
			$online_file = WPBD_PATH . '/data/online.xml';
		}

		$d = 0;
		$e = 0;

		$count_start = ($number_of_thumbs + $pagi_start) -  $number_of_thumbs;

		if (file_exists($online_file) && @filesize($online_file) > 1000) {

			$result = file_get_contents($online_file);

			// Parse XML file
			$xml = simplexml_load_string($result);

			// if HTTPS
			if ($use_https == 1){
				$performers = $xml->model;
			}
			else {
				$performers = $xml->online_models;
			}

			if (!empty($performers) && $thumbs_count < $count){

				foreach($performers as $items){

					if (isset($items->username) && $items->gender == $model_category && !in_array($items->username, $array_names)){

						$d++;

						if ($d > $count_start && $e < $number_of_thumbs){

							$galres = null;
							$nameres = null;

							// IF NOT USING SPINNED TEXT
							if($use_spinned_text != 1){

								// SELECT FROM GALLERIES
								$galres = mysqli_query($maindb, "SELECT * FROM cb_galleries WHERE model_name='$items->username' AND cam_site='2'");

								// IF NOT FOUND IN GALLERIES
								if (!$galres || !mysqli_num_rows($galres)) {

									// Set gender
									switch($items->gender) {
									case 'Female':
									case 'Couple Female + Female':
									case 'Couple Female + Male':
										$model_orientation = 'straight';
										break;

									case 'Males':
									case 'Couple Male + Male':
										$model_orientation = 'gay';
										break;

									case 'Trans':
									case 'Couple Trans + Trans':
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
											$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . strtolower($items->username) . '/';
										}
										else {
											$click_url = $current_url . $gallery_folder . $cam_site_folder . strtolower($items->username) . '/';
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
											$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';
										}
										else {
											$click_url = $current_url . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';
										}

										// Validate Trade Script
										if (!empty($trade_script)){
											$click_url = str_replace("#url#", $click_url, $trade_script);
										}

										// SELECT QUERY
										$contres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->username' AND cam_site='2'");
										$model_detail = mysqli_fetch_array($contres);

										// Failsafe
										if ($contres && mysqli_num_rows($contres) > 0) {

											// UPDATE QUERY
											$insert = mysqli_query($maindb, "INSERT INTO cb_galleries (model_id, model_name, model_thumbnail, model_img_path, gallery_name, gallery_title, gallery_click_link, model_status, model_bio_chat_room_url, model_bio_chat_room_url_revshare, cam_site) VALUES ('$model_detail[entry_id]', '$model_detail[model_name]', '$model_detail[model_thumbnail]', '$model_detail[model_img_path]', '$name_detail[blog_names]', '$name_detail[blog_titles]', '$model_detail[model_room_url]', '1', '$model_detail[model_bio_chat_room_url]', '$model_detail[model_bio_chat_room_url_revshare]', '2')");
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
												$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . strtolower($items->username) . '/';
											}
											else {
												$click_url = $current_url . $gallery_folder . $cam_site_folder . strtolower($items->username) . '/';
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
										$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
									}
									else {
										$click_url = $current_url . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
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

								$titleres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->username' AND cam_site='2'");
								$title_detail = mysqli_fetch_array($titleres);

								// Mysql DB failsafe
								if (empty($title_detail['spinned_url']) || empty($title_detail['spinned_title'])) {
									$auto_title = cb_create_title($items->username, $maindb, $auto_title_size, $title_detail);
									$model_url = $auto_title['model_url'];
									$image_alt = $auto_title['model_title'];
								}
								else {
									$model_url = $title_detail['spinned_url'];
									$image_alt = $title_detail['spinned_title'];
								}

								if ($enable_sub_directory == 1) {
									$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $model_url . '/';
								}
								else {
									$click_url = $current_url . $gallery_folder . $cam_site_folder . $model_url . '/';
								}

								// Validate Trade Script
								if (!empty($trade_script)){
									$click_url = str_replace("#url#", $click_url, $trade_script);
								}
							}

							// IF HOTLINK PICS
							$model_img_path = null;
							if ($hotlink_pics == 1){

								// if HTTPS
								if ($use_https == 1){
									$model_img_path = "https:" . $items->profile_images->thumbnail_image_big;
								}
								else {
									$model_img_path = $items->profile_images->thumbnail_image_big;
								}
							}
							else {
								// SELECT QUERY
								$imgres = mysqli_query($maindb, "SELECT model_img_path FROM cb_aggregator_content WHERE model_name='$items->username' AND cam_site='2'");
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
							case 'Female':
							case 'Couple Female + Female':
							case 'Couple Female + Male':
								$model_orientation = 'straight';
								break;

							case 'Males':
							case 'Couple Male + Male':
								$model_orientation = 'gay';
								break;

							case 'Trans':
							case 'Couple Trans + Trans':
								$model_orientation = 'shemale';
								break;
							}

							if(!empty($model_img_path)){

								// Remove second online
								$content_file = str_replace('#online# m - ', '', $content_file);

								// BUILD THE TABLE
								if ($get_content_file && strpos($content_file, '#url#')!==false && strpos($content_file, '#pic#')!==false){
				                            	cb_build_div_index_bc($content_file, $click_url, $model_img_path, ucfirst($items->username), $image_alt, $items->display_age, '', $items->members_count, $model_orientation, $pagi_start, $pagi_current);
								}

								$e++;
							}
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

function cb_build_main_index_table_lj($pagi_start, $pagi_current, $category, $script_detail, $id)
{
	global $maindb;
	global $is_multi;
	global $use_id;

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

	// Validate theme file
	$get_content_file = false;
	$content_file = file_get_contents(WPBD_PATH . "/theme/" . $select_theme . "/theme/content.html");
	if ($content_file && strlen($content_file) > 100){$get_content_file = true;}

	// Set thumb size
	if ($thumb_size == 2){
		$content_file = str_replace('col-sm-3 col-md-2 col-lg-1', 'col-sm-4 col-md-3 col-lg-2', $content_file);
	}

	if ($is_multi == 1){

		if ($use_id == 1){

			// Set path
			$cam_site_folder = $id . '/';
		}
		else {

			// Set path
			switch($id){

			case '3':
				$cam_site_folder = 'livejasmin/';
				break;
			case '10':
				$cam_site_folder = 'cameraboys/';
				break;
			case '11':
				$cam_site_folder = 'mytrannycams/';
				break;
			case '12':
				$cam_site_folder = 'maturescam/';
				break;
			}
		}
	}
	else {
		// Set path
		$cam_site_folder = '';
	}

	// Auto-content
	require_once WPBD_PATH . '/auto-content/livejasmin/cb.content.php';

	global $count;
	global $model_category;
	global $array_model;
	global $array_catego_gender;
	global $queries;

	// Set geo detect	
	global $country_code;
	global $country_region;

	$thumbs_count = ($number_of_thumbs * $pagi_current) - $number_of_thumbs;

	// DISPLAY FRONT PAGE & PAGINATION
	if (empty($category) && $thumbs_count < $count) {

		$i = 0;
		$x = 0;

		if ($is_multi == 1){
			$online_file = WPBD_PATH . '/data/online_' . $script_detail['cam_site'] . '.xml';
		}
		else {
			$online_file = WPBD_PATH . '/data/online.xml';
		}

		if (file_exists($online_file) && @filesize($online_file) > 1000) {

			$result = file_get_contents($online_file);

			// Parse XML file
			$xml = simplexml_load_string($result);
			$performers = $xml->data->models->model;

			if (!empty($performers)){

				foreach($performers as $items){

					// Check banned countries
 					$check_banned_countries = cb_check_banned_countries($items, 'bannedCountries', 'bannedCountry', $country_code, $country_region);

					if(count($array_catego_gender) > 0 && in_array($items->category, $array_catego_gender) && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries){
						$i++;
					}
					else if(count($array_catego_gender) < 1 && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries){
						$i++;
					}

					if(isset($items->performerId) && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries && count($array_catego_gender) > 0 && in_array($items->category, $array_catego_gender) && !in_array($items->performerId, $array_model) && $i > $pagi_start && $i < ($number_of_thumbs + $pagi_start + 1) || isset($items->performerId) && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries && count($array_catego_gender) < 1 && !in_array($items->performerId, $array_model) && $i > $pagi_start && $i < ($number_of_thumbs + $pagi_start + 1)){

						$click_url = null;
						$image_alt = null;
						$galres = null;
						$nameres = null;

						// IF NOT USING SPINNED TEXT
						if($use_spinned_text != 1){

							// SELECT FROM GALLERIES
							$galres = mysqli_query($maindb, "SELECT * FROM cb_galleries WHERE model_name='$items->performerId' AND cam_site='$script_detail[cam_site]'");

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
										$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . strtolower($items->performerId) . '/';
									}
									else {
										$click_url = $current_url . $gallery_folder . $cam_site_folder . strtolower($items->performerId) . '/';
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
										$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';
									}
									else {
										$click_url = $current_url . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';
									}

									// Validate Trade Script
									if (!empty($trade_script)){
										$click_url = str_replace("#url#", $click_url, $trade_script);
									}

									// SELECT QUERY
									$contres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->performerId' AND cam_site='$script_detail[cam_site]'");
									$model_detail = mysqli_fetch_array($contres);

									// Failsafe
									if ($contres && mysqli_num_rows($contres) > 0) {

										// UPDATE QUERY
										$insert = mysqli_query($maindb, "INSERT INTO cb_galleries (model_id, model_name, model_thumbnail, model_img_path, gallery_name, gallery_title, gallery_click_link, model_status, model_bio_chat_room_url, model_bio_chat_room_url_revshare, cam_site) VALUES ('$model_detail[entry_id]', '$model_detail[model_name]', '$model_detail[model_thumbnail]', '$model_detail[model_img_path]', '$name_detail[blog_names]', '$name_detail[blog_titles]', '$model_detail[model_room_url]', '1', '$model_detail[model_bio_chat_room_url]', '$model_detail[model_bio_chat_room_url_revshare]', '$script_detail[cam_site]')");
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
											$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . strtolower($items->performerId) . '/';
										}
										else {
											$click_url = $current_url . $gallery_folder . $cam_site_folder . strtolower($items->performerId) . '/';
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
									$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
								}
								else {
									$click_url = $current_url . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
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

							$titleres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->performerId' AND cam_site='$script_detail[cam_site]'");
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
								$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $model_url . '/';
							}
							else {
								$click_url = $current_url . $gallery_folder . $cam_site_folder . $model_url . '/';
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
							$imgres = mysqli_query($maindb, "SELECT model_img_path FROM cb_aggregator_content WHERE model_name='$items->performerId' AND cam_site='$script_detail[cam_site]'");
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
				                            cb_build_div_index_bc($content_file, $click_url, $model_img_path, ucfirst($items->performerId), $image_alt, $items->persons->person->age, '', ucfirst($items->persons->person->sexualPreference), $model_orientation, $pagi_start, $pagi_current);
							}

							$x++;
						}
					}
				}
			}
		}
	}

	// IF CATEGORY PAGE
	if (!empty($category)) {

		if ($is_multi == 1){
			$online_file = WPBD_PATH . '/data/online_' . $script_detail['cam_site'] . '.xml';
		}
		else {
			$online_file = WPBD_PATH . '/data/online.xml';
		}

		$d = 0;
		$e = 0;

		$count_start = ($number_of_thumbs + $pagi_start) -  $number_of_thumbs;

		if (file_exists($online_file) && @filesize($online_file) > 1000) {

			$result = file_get_contents($online_file);

			// Parse XML file
			$xml = simplexml_load_string($result);
			$performers = $xml->data->models->model;

			if (!empty($performers) && $thumbs_count < $count){

				foreach($performers as $items){

					// Check banned countries
 					$check_banned_countries = cb_check_banned_countries($items, 'bannedCountries', 'bannedCountry', $country_code, $country_region);

					if (isset($items->performerId) && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries && $items->category == $model_category && !in_array($items->performerId, $array_names)){

						$d++;

						if ($d > $count_start && $e < $number_of_thumbs){

							$click_url = null;
							$image_alt = null;
							$galres = null;
							$nameres = null;

							// IF NOT USING SPINNED TEXT
							if($use_spinned_text != 1){

								// SELECT FROM GALLERIES
								$galres = mysqli_query($maindb, "SELECT * FROM cb_galleries WHERE model_name='$items->performerId' AND cam_site='$script_detail[cam_site]'");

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
											$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . strtolower($items->performerId) . '/';
										}
										else {
											$click_url = $current_url . $gallery_folder . $cam_site_folder . strtolower($items->performerId) . '/';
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
											$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';
										}
										else {
											$click_url = $current_url . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';
										}

										// Validate Trade Script
										if (!empty($trade_script)){
											$click_url = str_replace("#url#", $click_url, $trade_script);
										}

										// SELECT QUERY
										$contres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->performerId' AND cam_site='$script_detail[cam_site]'");
										$model_detail = mysqli_fetch_array($contres);

										// Failsafe
										if ($contres && mysqli_num_rows($contres) > 0) {

											// UPDATE QUERY
											$insert = mysqli_query($maindb, "INSERT INTO cb_galleries (model_id, model_name, model_thumbnail, model_img_path, gallery_name, gallery_title, gallery_click_link, model_status, model_bio_chat_room_url, model_bio_chat_room_url_revshare, cam_site) VALUES ('$model_detail[entry_id]', '$model_detail[model_name]', '$model_detail[model_thumbnail]', '$model_detail[model_img_path]', '$name_detail[blog_names]', '$name_detail[blog_titles]', '$model_detail[model_room_url]', '1', '$model_detail[model_bio_chat_room_url]', '$model_detail[model_bio_chat_room_url_revshare]', '$script_detail[cam_site]')");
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
												$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . strtolower($items->performerId) . '/';
											}
											else {
												$click_url = $current_url . $gallery_folder . $cam_site_folder . strtolower($items->performerId) . '/';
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
										$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
									}
									else {
										$click_url = $current_url . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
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

								$titleres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->performerId' AND cam_site='$script_detail[cam_site]'");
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
									$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $model_url . '/';
								}
								else {
									$click_url = $current_url . $gallery_folder . $cam_site_folder . $model_url . '/';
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
								$imgres = mysqli_query($maindb, "SELECT model_img_path FROM cb_aggregator_content WHERE model_name='$items->performerId' AND cam_site='$script_detail[cam_site]'");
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
				                            	cb_build_div_index_bc($content_file, $click_url, $model_img_path, ucfirst($items->performerId), $image_alt, $items->persons->person->age, '', ucfirst($items->persons->person->sexualPreference), $model_orientation, $pagi_start, $pagi_current);
								}

								$e++;
							}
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

function cb_build_main_index_table_lvsa($pagi_start, $pagi_current, $category, $script_detail)
{
	global $maindb;
	global $is_multi;
	global $use_id;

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

	// Validate theme file
	$get_content_file = false;
	$content_file = file_get_contents(WPBD_PATH . "/theme/" . $select_theme . "/theme/content.html");
	if ($content_file && strlen($content_file) > 100){$get_content_file = true;}

	// Set thumb size
	if ($thumb_size == 2){
		$content_file = str_replace('col-sm-3 col-md-2 col-lg-1', 'col-sm-4 col-md-3 col-lg-2', $content_file);
	}

	if ($is_multi == 1){

		if ($use_id == 1){

			// Set path
			$cam_site_folder = '13/';
		}
		else {
			// Set path
			$cam_site_folder = 'livesexasian/';
		}
	}
	else {
		// Set path
		$cam_site_folder = '';
	}

	// Auto-content
	require_once WPBD_PATH . '/auto-content/livejasmin/cb.content.php';

	global $count;
	global $model_category;
	global $array_model;
	global $array_catego_gender;
	global $queries;

	// Set geo detect	
	global $country_code;
	global $country_region;

	$thumbs_count = ($number_of_thumbs * $pagi_current) - $number_of_thumbs;

	// DISPLAY FRONT PAGE & PAGINATION
	if (empty($category) && $thumbs_count < $count) {

		$i = 0;
		$x = 0;

		if ($is_multi == 1){
			$online_file = WPBD_PATH . '/data/online_13.xml';
		}
		else {
			$online_file = WPBD_PATH . '/data/online.xml';
		}

		if (file_exists($online_file) && @filesize($online_file) > 1000) {

			$result = file_get_contents($online_file);

			// Parse XML file
			$xml = simplexml_load_string($result);
			$performers = $xml->data->models->model;

			if (!empty($performers)){

				foreach($performers as $items){

					// Check banned countries
 					$check_banned_countries = cb_check_banned_countries($items, 'bannedCountries', 'bannedCountry', $country_code, $country_region);

					if(count($array_catego_gender) > 0 && in_array($items->category, $array_catego_gender) && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries && $items->ethnicity == 'asian'){
						$i++;
					}
					else if(count($array_catego_gender) < 1 && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries && $items->ethnicity == 'asian'){
						$i++;
					}

					if(isset($items->performerId) && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries && count($array_catego_gender) > 0 && in_array($items->category, $array_catego_gender) && !in_array($items->performerId, $array_model) && $items->ethnicity == 'asian' && $i > $pagi_start && $i < ($number_of_thumbs + $pagi_start + 1) || isset($items->performerId) && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries && count($array_catego_gender) < 1 && !in_array($items->performerId, $array_model) && $items->ethnicity == 'asian' && $i > $pagi_start && $i < ($number_of_thumbs + $pagi_start + 1)){

						$click_url = null;
						$image_alt = null;
						$galres = null;
						$nameres = null;

						// IF NOT USING SPINNED TEXT
						if($use_spinned_text != 1){

							// SELECT FROM GALLERIES
							$galres = mysqli_query($maindb, "SELECT * FROM cb_galleries WHERE model_name='$items->performerId' AND cam_site='13'");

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
										$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . strtolower($items->performerId) . '/';
									}
									else {
										$click_url = $current_url . $gallery_folder . $cam_site_folder . strtolower($items->performerId) . '/';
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
										$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';
									}
									else {
										$click_url = $current_url . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';
									}

									// Validate Trade Script
									if (!empty($trade_script)){
										$click_url = str_replace("#url#", $click_url, $trade_script);
									}

									// SELECT QUERY
									$contres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->performerId' AND cam_site='13'");
									$model_detail = mysqli_fetch_array($contres);

									// Failsafe
									if ($contres && mysqli_num_rows($contres) > 0) {

										// UPDATE QUERY
										$insert = mysqli_query($maindb, "INSERT INTO cb_galleries (model_id, model_name, model_thumbnail, model_img_path, gallery_name, gallery_title, gallery_click_link, model_status, model_bio_chat_room_url, model_bio_chat_room_url_revshare, cam_site) VALUES ('$model_detail[entry_id]', '$model_detail[model_name]', '$model_detail[model_thumbnail]', '$model_detail[model_img_path]', '$name_detail[blog_names]', '$name_detail[blog_titles]', '$model_detail[model_room_url]', '1', '$model_detail[model_bio_chat_room_url]', '$model_detail[model_bio_chat_room_url_revshare]', '13')");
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
											$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . strtolower($items->performerId) . '/';
										}
										else {
											$click_url = $current_url . $gallery_folder . $cam_site_folder . strtolower($items->performerId) . '/';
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
									$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
								}
								else {
									$click_url = $current_url . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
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

							$titleres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->performerId' AND cam_site='13'");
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
								$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $model_url . '/';
							}
							else {
								$click_url = $current_url . $gallery_folder . $cam_site_folder . $model_url . '/';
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
							$imgres = mysqli_query($maindb, "SELECT model_img_path FROM cb_aggregator_content WHERE model_name='$items->performerId' AND cam_site='13'");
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
				                            cb_build_div_index_bc($content_file, $click_url, $model_img_path, ucfirst($items->performerId), $image_alt, $items->persons->person->age, '', ucfirst($items->persons->person->sexualPreference), $model_orientation, $pagi_start, $pagi_current);
							}

							$x++;
						}
					}
				}
			}
		}
	}

	// IF CATEGORY PAGE
	if (!empty($category)) {

		if ($is_multi == 1){
			$online_file = WPBD_PATH . '/data/online_13.xml';
		}
		else {
			$online_file = WPBD_PATH . '/data/online.xml';
		}

		$d = 0;
		$e = 0;

		$count_start = ($number_of_thumbs + $pagi_start) -  $number_of_thumbs;

		if (file_exists($online_file) && @filesize($online_file) > 1000) {

			$result = file_get_contents($online_file);

			// Parse XML file
			$xml = simplexml_load_string($result);
			$performers = $xml->data->models->model;

			if (!empty($performers) && $thumbs_count < $count){

				foreach($performers as $items){

					// Check banned countries
 					$check_banned_countries = cb_check_banned_countries($items, 'bannedCountries', 'bannedCountry', $country_code, $country_region);

					if (isset($items->performerId) && $items->ethnicity == 'asian' && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries && $items->category == $model_category && !in_array($items->performerId, $array_names)){

						$d++;

						if ($d > $count_start && $e < $number_of_thumbs){

							$click_url = null;
							$image_alt = null;
							$galres = null;
							$nameres = null;

							// IF NOT USING SPINNED TEXT
							if($use_spinned_text != 1){

								// SELECT FROM GALLERIES
								$galres = mysqli_query($maindb, "SELECT * FROM cb_galleries WHERE model_name='$items->performerId' AND cam_site='13'");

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
											$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . strtolower($items->performerId) . '/';
										}
										else {
											$click_url = $current_url . $gallery_folder . $cam_site_folder . strtolower($items->performerId) . '/';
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
											$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';
										}
										else {
											$click_url = $current_url . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';
										}

										// Validate Trade Script
										if (!empty($trade_script)){
											$click_url = str_replace("#url#", $click_url, $trade_script);
										}

										// SELECT QUERY
										$contres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->performerId' AND cam_site='13'");
										$model_detail = mysqli_fetch_array($contres);

										// Failsafe
										if ($contres && mysqli_num_rows($contres) > 0) {

											// UPDATE QUERY
											$insert = mysqli_query($maindb, "INSERT INTO cb_galleries (model_id, model_name, model_thumbnail, model_img_path, gallery_name, gallery_title, gallery_click_link, model_status, model_bio_chat_room_url, model_bio_chat_room_url_revshare, cam_site) VALUES ('$model_detail[entry_id]', '$model_detail[model_name]', '$model_detail[model_thumbnail]', '$model_detail[model_img_path]', '$name_detail[blog_names]', '$name_detail[blog_titles]', '$model_detail[model_room_url]', '1', '$model_detail[model_bio_chat_room_url]', '$model_detail[model_bio_chat_room_url_revshare]', '13')");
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
												$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . strtolower($items->performerId) . '/';
											}
											else {
												$click_url = $current_url . $gallery_folder . $cam_site_folder . strtolower($items->performerId) . '/';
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
										$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
									}
									else {
										$click_url = $current_url . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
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

								$titleres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->performerId' AND cam_site='13'");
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
									$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $model_url . '/';
								}
								else {
									$click_url = $current_url . $gallery_folder . $cam_site_folder . $model_url . '/';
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
								$imgres = mysqli_query($maindb, "SELECT model_img_path FROM cb_aggregator_content WHERE model_name='$items->performerId' AND cam_site='13'");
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
				                            	cb_build_div_index_bc($content_file, $click_url, $model_img_path, ucfirst($items->performerId), $image_alt, $items->persons->person->age, '', ucfirst($items->persons->person->sexualPreference), $model_orientation, $pagi_start, $pagi_current);
								}

								$e++;
							}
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

function cb_build_main_index_table_il($pagi_start, $pagi_current, $category, $script_detail)
{
	global $maindb;
	global $is_multi;
	global $use_id;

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

	// Validate theme file
	$get_content_file = false;
	$content_file = file_get_contents(WPBD_PATH . "/theme/" . $select_theme . "/theme/content.html");
	if ($content_file && strlen($content_file) > 100){$get_content_file = true;}

	// Set thumb size
	if ($thumb_size == 2){
		$content_file = str_replace('col-sm-3 col-md-2 col-lg-1', 'col-sm-4 col-md-3 col-lg-2', $content_file);
	}

	if ($is_multi == 1){

		if ($use_id == 1){

			// Set path
			$cam_site_folder = '4/';
		}
		else {
			// Set path
			$cam_site_folder = 'imlive/';
		}
	}
	else {
		// Set path
		$cam_site_folder = '';
	}

	// Auto-content
	require_once WPBD_PATH . '/auto-content/imlive/cb.content.php';

	global $count;
	global $model_category;
	global $array_model;
	global $array_catego_gender;
	global $queries;

	$thumbs_count = ($number_of_thumbs * $pagi_current) - $number_of_thumbs;

	// DISPLAY FRONT PAGE & PAGINATION
	if (empty($category) && $thumbs_count < $count) {

		$i = 0;
		$x = 0;

		if ($is_multi == 1){
			$online_file = WPBD_PATH . '/data/online_4.xml';
		}
		else {
			$online_file = WPBD_PATH . '/data/online.xml';
		}

		if (file_exists($online_file) && @filesize($online_file) > 1000) {

			$result = file_get_contents($online_file);

			// Parse XML file
			$xml = simplexml_load_string($result);
			$performers = $xml->Host;

			if (isset($performers['NickName'])){
				foreach($performers as $items){

					if(count($array_catego_gender) > 0 && in_array($items['NicheID'], $array_catego_gender)){
						$i++;
					}
					else if(count($array_catego_gender) < 1){
						$i++;
					}

					if(isset($items['NickName']) && count($array_catego_gender) > 0 && in_array($items['NicheID'], $array_catego_gender) && !in_array($items['NickName'], $array_model) && $i > $pagi_start && $i < ($number_of_thumbs + $pagi_start + 1) || isset($items['NickName']) && count($array_catego_gender) < 1 && !in_array($items['NickName'], $array_model) && $i > $pagi_start && $i < ($number_of_thumbs + $pagi_start + 1)){

						$click_url = null;
						$image_alt = null;
						$galres = null;
						$nameres = null;

						// IF NOT USING SPINNED TEXT
						if($use_spinned_text != 1){

							// SELECT FROM GALLERIES
							$galres = mysqli_query($maindb, "SELECT * FROM cb_galleries WHERE model_name='$items[NickName]' AND cam_site='$script_detail[cam_site]'");

							// IF NOT FOUND IN GALLERIES
							if (!$galres || !mysqli_num_rows($galres)) {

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

								// SELECT A GALLERY TITLE & URL
								$nameres = mysqli_query($maindb, "SELECT entry_id, blog_names, blog_titles FROM cb_content_blog_names WHERE used_time='0' AND text_orientation='$model_orientation' LIMIT 1");

								// IF NONE FOUND -> USE THE MODEL NAME
								if (!$nameres || !mysqli_num_rows($nameres)) {

									$click_url = null;
									$image_alt = null;
									$image_alt = $items['NickName'];

									if ($enable_sub_directory == 1) {
										$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . strtolower($items['NickName']) . '/';
									}
									else {
										$click_url = $current_url . $gallery_folder . $cam_site_folder . strtolower($items['NickName']) . '/';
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
										$name_detail['blog_names'] = str_replace(':NAME:', "" . str_replace('_', '-', strtolower($items['NickName'])), $name_detail['blog_names']);
									}

									if(strpos($name_detail['blog_titles'], ':NAME:')!==false){
										$name_detail['blog_titles'] = str_replace(':NAME:', "" . ucfirst($items['NickName']), $name_detail['blog_titles']);
									}

									$image_alt = null;
									$click_url = null;
									$image_alt = $name_detail['blog_titles'];

									if ($enable_sub_directory == 1) {
										$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';
									}
									else {
										$click_url = $current_url . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';
									}

									// Validate Trade Script
									if (!empty($trade_script)){
										$click_url = str_replace("#url#", $click_url, $trade_script);
									}

									// SELECT QUERY
									$contres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items[NickName]' AND cam_site='4'");
									$model_detail = mysqli_fetch_array($contres);

									// Failsafe
									if ($contres && mysqli_num_rows($contres) > 0) {

										// UPDATE QUERY
										$insert = mysqli_query($maindb, "INSERT INTO cb_galleries (model_id, model_name, model_thumbnail, model_img_path, gallery_name, gallery_title, gallery_click_link, model_status, model_bio_chat_room_url, model_bio_chat_room_url_revshare, cam_site) VALUES ('$model_detail[entry_id]', '$model_detail[model_name]', '$model_detail[model_thumbnail]', '$model_detail[model_img_path]', '$name_detail[blog_names]', '$name_detail[blog_titles]', '$model_detail[model_room_url]', '1', '$model_detail[model_bio_chat_room_url]', '$model_detail[model_bio_chat_room_url_revshare]', '4')");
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
											$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . strtolower($items['NickName']) . '/';
										}
										else {
											$click_url = $current_url . $gallery_folder . $cam_site_folder . strtolower($items['NickName']) . '/';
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
									$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
								}
								else {
									$click_url = $current_url . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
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

							$titleres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items[NickName]' AND cam_site='4'");
							$title_detail = mysqli_fetch_array($titleres);

							// Mysql DB failsafe
							if (empty($title_detail['spinned_url']) || empty($title_detail['spinned_title'])) {
								$auto_title = cb_create_title($items['NickName'], $maindb, $auto_title_size, $title_detail);
								$model_url = $auto_title['model_url'];
								$image_alt = $auto_title['model_title'];
							}
							else {
								$model_url = $title_detail['spinned_url'];
								$image_alt = $title_detail['spinned_title'];
							}

							if ($enable_sub_directory == 1) {
								$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $model_url . '/';
							}
							else {
								$click_url = $current_url . $gallery_folder . $cam_site_folder . $model_url . '/';
							}

							// Validate Trade Script
							if (!empty($trade_script)){
								$click_url = str_replace("#url#", $click_url, $trade_script);
							}
						}

						// IF HOTLINK PICS
						$model_img_path = null;
						if ($hotlink_pics == 1){
							$model_img_path = $items['HostPicture'];
						}
						else {
							// SELECT QUERY
							$imgres = mysqli_query($maindb, "SELECT model_img_path FROM cb_aggregator_content WHERE model_name='$items[NickName]' AND cam_site='4'");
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
							$image_alt = $items['NickName'];
						}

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

						if(!empty($model_img_path)){

							// Remove second online
							$content_file = str_replace('#online# m - ', '', $content_file);
							$content_file = str_replace(' users', '', $content_file);

							if (empty($items['SexualPreferences'])){
								$items['SexualPreferences'] = 'Straight';
							}

							// BUILD THE TABLE
							if ($get_content_file && strpos($content_file, '#url#')!==false && strpos($content_file, '#pic#')!==false){
				                            cb_build_div_index_bc($content_file, $click_url, $model_img_path, ucfirst($items['NickName']), $image_alt, $items['Age'], '', $items['SexualPreferences'], $model_orientation, $pagi_start, $pagi_current);
							}

							$x++;
						}
					}
				}
			}
		}
	}

	// IF CATEGORY PAGE
	if (!empty($category)) {

		if ($is_multi == 1){
			$online_file = WPBD_PATH . '/data/online_4.xml';
		}
		else {
			$online_file = WPBD_PATH . '/data/online.xml';
		}

		$d = 0;
		$e = 0;

		$count_start = ($number_of_thumbs + $pagi_start) -  $number_of_thumbs;

		if (file_exists($online_file) && @filesize($online_file) > 1000) {

			$result = file_get_contents($online_file);

			// Parse XML file
			$xml = simplexml_load_string($result);
			$performers = $xml->Host;

			// Set category
			switch($model_category) {
			case 'amateurs':
				$niche_id = '1';
				break;

			case 'lesbians':
				$niche_id = '2';
				break;

			case 'asians':
				$niche_id = '3';
				break;

			case 'black':
				$niche_id = '4';
				break;

			case 'fetish':
				$niche_id = '5';
				break;

			case 'tranny':
				$niche_id = '6';
				break;

			case 'hardcore':
				$niche_id = '7';
				break;

			case 'gay':
				$niche_id = '8';
				break;

			case 'boobs':
				$niche_id = '9';
				break;

			case 'bbw':
				$niche_id = '10';
				break;

			case 'milf':
				$niche_id = '11';
				break;

			case 'coeds':
				$niche_id = '12';
				break;

			case 'indian':
				$niche_id = '239';
				break;

			case 'latina':
				$niche_id = '103';
				break;
			}

			if (isset($performers['NickName']) && $thumbs_count < $count){

				foreach($performers as $items){

					if (isset($items['NickName']) && $items['NicheID'] == $niche_id && !in_array($items['NickName'], $array_names)){

						$d++;

						if ($d > $count_start && $e < $number_of_thumbs){

							$click_url = null;
							$image_alt = null;
							$galres = null;
							$nameres = null;

							// IF NOT USING SPINNED TEXT
							if($use_spinned_text != 1){

								// SELECT FROM GALLERIES
								$galres = mysqli_query($maindb, "SELECT * FROM cb_galleries WHERE model_name='$items[NickName]' AND cam_site='4'");

								// IF NOT FOUND IN GALLERIES
								if (!$galres || !mysqli_num_rows($galres)) {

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

									// SELECT A GALLERY TITLE & URL
									$nameres = mysqli_query($maindb, "SELECT entry_id, blog_names, blog_titles FROM cb_content_blog_names WHERE used_time='0' AND text_orientation='$model_orientation' LIMIT 1");

									// IF NONE FOUND -> USE THE MODEL NAME
									if (!$nameres || !mysqli_num_rows($nameres)) {

										$click_url = null;
										$image_alt = null;
										$image_alt = $items['NickName'];

										if ($enable_sub_directory == 1) {
											$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . strtolower($items['NickName']) . '/';
										}
										else {
											$click_url = $current_url . $gallery_folder . $cam_site_folder . strtolower($items['NickName']) . '/';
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
											$name_detail['blog_names'] = str_replace(':NAME:', "" . str_replace('_', '-', strtolower($items['NickName'])), $name_detail['blog_names']);
										}

										if(strpos($name_detail['blog_titles'], ':NAME:')!==false){
											$name_detail['blog_titles'] = str_replace(':NAME:', "" . ucfirst($items['NickName']), $name_detail['blog_titles']);
										}

										$image_alt = null;
										$click_url = null;
										$image_alt = $name_detail['blog_titles'];

										if ($enable_sub_directory == 1) {
											$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';
										}
										else {
											$click_url = $current_url . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';
										}

										// Validate Trade Script
										if (!empty($trade_script)){
											$click_url = str_replace("#url#", $click_url, $trade_script);
										}

										// SELECT QUERY
										$contres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items[NickName]' AND cam_site='4'");
										$model_detail = mysqli_fetch_array($contres);

										// Failsafe
										if ($contres && mysqli_num_rows($contres) > 0) {

											// UPDATE QUERY
											$insert = mysqli_query($maindb, "INSERT INTO cb_galleries (model_id, model_name, model_thumbnail, model_img_path, gallery_name, gallery_title, gallery_click_link, model_status, model_bio_chat_room_url, model_bio_chat_room_url_revshare, cam_site) VALUES ('$model_detail[entry_id]', '$model_detail[model_name]', '$model_detail[model_thumbnail]', '$model_detail[model_img_path]', '$name_detail[blog_names]', '$name_detail[blog_titles]', '$model_detail[model_room_url]', '1', '$model_detail[model_bio_chat_room_url]', '$model_detail[model_bio_chat_room_url_revshare]', '4')");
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
												$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . strtolower($items['NickName']) . '/';
											}
											else {
												$click_url = $current_url . $gallery_folder . $cam_site_folder . strtolower($items['NickName']) . '/';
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
										$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
									}
									else {
										$click_url = $current_url . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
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

								$titleres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items[NickName]' AND cam_site='4'");
								$title_detail = mysqli_fetch_array($titleres);

								// Mysql DB failsafe
								if (empty($title_detail['spinned_url']) || empty($title_detail['spinned_title'])) {
									$auto_title = cb_create_title($items['NickName'], $maindb, $auto_title_size, $title_detail);
									$model_url = $auto_title['model_url'];
									$image_alt = $auto_title['model_title'];
								}
								else {
									$model_url = $title_detail['spinned_url'];
									$image_alt = $title_detail['spinned_title'];
								}

								if ($enable_sub_directory == 1) {
									$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $model_url . '/';
								}
								else {
									$click_url = $current_url . $gallery_folder . $cam_site_folder . $model_url . '/';
								}

								// Validate Trade Script
								if (!empty($trade_script)){
									$click_url = str_replace("#url#", $click_url, $trade_script);
								}
							}

							// IF HOTLINK PICS
							$model_img_path = null;
							if ($hotlink_pics == 1){
								$model_img_path = $items['HostPicture'];
							}
							else {
								// SELECT QUERY
								$imgres = mysqli_query($maindb, "SELECT model_img_path FROM cb_aggregator_content WHERE model_name='$items[NickName]' AND cam_site='4'");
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
								$image_alt = $items['NickName'];
							}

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

							if(!empty($model_img_path)){

								// Remove second online
								$content_file = str_replace('#online# m - ', '', $content_file);
								$content_file = str_replace(' users', '', $content_file);

								if (empty($items['SexualPreferences'])){
									$items['SexualPreferences'] = 'Straight';
								}

								// BUILD THE TABLE
								if ($get_content_file && strpos($content_file, '#url#')!==false && strpos($content_file, '#pic#')!==false){
				                            	cb_build_div_index_bc($content_file, $click_url, $model_img_path, ucfirst($items['NickName']), $image_alt, $items['Age'], '', $items['SexualPreferences'], $model_orientation, $pagi_start, $pagi_current);
								}

								$e++;
							}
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

function cb_build_main_index_table_sm($pagi_start, $pagi_current, $category, $script_detail, $id)
{
	global $maindb;
	global $is_multi;
	global $use_id;
	$array_db = array();

	// [1] -  Validate license
	$setres = mysqli_query($maindb, "SELECT license FROM cb_users");
	$row = mysqli_fetch_assoc($setres);
	if (empty($row['license'])){
		return false;
	}

	// [2] -  Select model array
	$cntres = mysqli_query($maindb, "SELECT model_name FROM cb_aggregator_content WHERE model_status='1' AND cam_site='$script_detail[cam_site]'");
	while ($model_detail = mysqli_fetch_array($cntres)) {
		$array_db[] = $model_detail['model_name'];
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

	// Validate theme file
	$get_content_file = false;
	$content_file = file_get_contents(WPBD_PATH . "/theme/" . $select_theme . "/theme/content.html");
	if ($content_file && strlen($content_file) > 100){$get_content_file = true;}

	// Set thumb size
	if ($thumb_size == 2){
		$content_file = str_replace('col-sm-3 col-md-2 col-lg-1', 'col-sm-4 col-md-3 col-lg-2', $content_file);
	}

	if ($is_multi == 1){

		if ($use_id == 1){

			// Set path
			$cam_site_folder = $id . '/';
		}
		else {
			// Set path
			switch($id){

			case '5':
				$cam_site_folder = 'streamate/';
				break;
			case '8':
				$cam_site_folder = 'streamen/';
				break;
			case '9':
				$cam_site_folder = 'tsmate/';
				break;
			}
		}
	}
	else {
		// Set path
		$cam_site_folder = '';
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
	if (empty($category) && $thumbs_count < $count) {

		$i = 0;
		$x = 0;

		if ($is_multi == 1){
			$online_file = WPBD_PATH . '/data/online_' . $script_detail['cam_site'] . '.xml';
		}
		else {
			$online_file = WPBD_PATH . '/data/online.xml';
		}

		if (file_exists($online_file) && @filesize($online_file) > 1000) {

			$result = file_get_contents($online_file);

			// Parse XML file
			$xml = simplexml_load_string($result);
			$data = $xml->AvailablePerformers;
			$performers = $data->Performer;

			if (isset($performers['Name'])){
				foreach($performers as $items){

					if(count($array_catego_gender) > 0 && cb_check_sm_categories($array_catego_gender, $items) && !empty($items->Media->Pic->Full['Src'])){
						$i++;
					}
					else if(count($array_catego_gender) < 1 && !empty($items->Media->Pic->Full['Src'])){
						$i++;
					}

					if(isset($items['Name']) && count($array_catego_gender) > 0 && cb_check_sm_categories($array_catego_gender, $items) && !in_array($items['NickName'], $array_model) && !empty($items->Media->Pic->Full['Src']) && $i > $pagi_start && $i < ($number_of_thumbs + $pagi_start + 1) || 
					isset($items['Name']) && count($array_catego_gender) < 1 && !in_array($items['Name'], $array_model) && !empty($items->Media->Pic->Full['Src']) && $i > $pagi_start && $i < ($number_of_thumbs + $pagi_start + 1)){

						$click_url = null;
						$image_alt = null;
						$galres = null;
						$nameres = null;

						// IF NOT USING SPINNED TEXT
						if($use_spinned_text != 1){

							// SELECT FROM GALLERIES
							$galres = mysqli_query($maindb, "SELECT * FROM cb_galleries WHERE model_name='$items[Name]' AND cam_site='$script_detail[cam_site]'");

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
										$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . strtolower($items['Name']) . '/';
									}
									else {
										$click_url = $current_url . $gallery_folder . $cam_site_folder . strtolower($items['Name']) . '/';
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
										$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';
									}
									else {
										$click_url = $current_url . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';
									}

									// Validate Trade Script
									if (!empty($trade_script)){
										$click_url = str_replace("#url#", $click_url, $trade_script);
									}

									// SELECT QUERY
									$contres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items[Name]' AND cam_site='$script_detail[cam_site]'");
									$model_detail = mysqli_fetch_array($contres);

									// Failsafe
									if ($contres && mysqli_num_rows($contres) > 0) {

										// UPDATE QUERY
										$insert = mysqli_query($maindb, "INSERT INTO cb_galleries (model_id, model_name, model_thumbnail, model_img_path, gallery_name, gallery_title, gallery_click_link, model_status, model_bio_chat_room_url, model_bio_chat_room_url_revshare, cam_site) VALUES ('$model_detail[entry_id]', '$model_detail[model_name]', '$model_detail[model_thumbnail]', '$model_detail[model_img_path]', '$name_detail[blog_names]', '$name_detail[blog_titles]', '$model_detail[model_room_url]', '1', '$model_detail[model_bio_chat_room_url]', '$model_detail[model_bio_chat_room_url_revshare]', '$script_detail[cam_site]')");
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
											$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . strtolower($items['Name']) . '/';
										}
										else {
											$click_url = $current_url . $gallery_folder . $cam_site_folder . strtolower($items['Name']) . '/';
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
									$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
								}
								else {
									$click_url = $current_url . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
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

							$titleres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items[Name]' AND cam_site='$script_detail[cam_site]'");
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
								$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $model_url . '/';
							}
							else {
								$click_url = $current_url . $gallery_folder . $cam_site_folder . $model_url . '/';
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
							$imgres = mysqli_query($maindb, "SELECT model_img_path FROM cb_aggregator_content WHERE model_name='$items[Name]' AND cam_site='$script_detail[cam_site]'");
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
				                            cb_build_div_index_bc($content_file, $click_url, $model_img_path, ucfirst($items['Name']), $image_alt, $items['Age'], '', ucfirst($items['SexPref']), $model_orientation, $pagi_start, $pagi_current);
							}

							$x++;
						}					
					}
				}
			}
		}
	}

	// IF CATEGORY PAGE
	if (!empty($category)) {

		if ($is_multi == 1){
			$online_file = WPBD_PATH . '/data/online_' . $script_detail['cam_site'] . '.xml';
		}
		else {
			$online_file = WPBD_PATH . '/data/online.xml';
		}

		$d = 0;
		$e = 0;

		$count_start = ($number_of_thumbs + $pagi_start) -  $number_of_thumbs;

		if (file_exists($online_file) && @filesize($online_file) > 1000) {

			$result = file_get_contents($online_file);

			// Parse XML file
			$xml = simplexml_load_string($result);
			$data = $xml->AvailablePerformers;
			$performers = $data->Performer;

			if (isset($performers['Name']) && $thumbs_count < $count){

				foreach($performers as $items){

					if (isset($items['Name']) && in_array($items['Name'], $array_db) && cb_convert_sm_categories($model_category, $items) && !in_array($items['Name'], $array_names) && !empty($items->Media->Pic->Full['Src'])){

						$d++;

						if ($d > $count_start && $e < $number_of_thumbs){

							$click_url = null;
							$image_alt = null;
							$galres = null;
							$nameres = null;

							// IF NOT USING SPINNED TEXT
							if($use_spinned_text != 1){

								// SELECT FROM GALLERIES
								$galres = mysqli_query($maindb, "SELECT * FROM cb_galleries WHERE model_name='$items[Name]' AND cam_site='$script_detail[cam_site]'");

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
											$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . strtolower($items['Name']) . '/';
										}
										else {
											$click_url = $current_url . $gallery_folder . $cam_site_folder . strtolower($items['Name']) . '/';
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
											$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';
										}
										else {
											$click_url = $current_url . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';
										}

										// Validate Trade Script
										if (!empty($trade_script)){
											$click_url = str_replace("#url#", $click_url, $trade_script);
										}

										// SELECT QUERY
										$contres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items[Name]' AND cam_site='$script_detail[cam_site]'");
										$model_detail = mysqli_fetch_array($contres);

										// Failsafe
										if ($contres && mysqli_num_rows($contres) > 0) {

											// UPDATE QUERY
											$insert = mysqli_query($maindb, "INSERT INTO cb_galleries (model_id, model_name, model_thumbnail, model_img_path, gallery_name, gallery_title, gallery_click_link, model_status, model_bio_chat_room_url, model_bio_chat_room_url_revshare, cam_site) VALUES ('$model_detail[entry_id]', '$model_detail[model_name]', '$model_detail[model_thumbnail]', '$model_detail[model_img_path]', '$name_detail[blog_names]', '$name_detail[blog_titles]', '$model_detail[model_room_url]', '1', '$model_detail[model_bio_chat_room_url]', '$model_detail[model_bio_chat_room_url_revshare]', '$script_detail[cam_site]')");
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
												$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . strtolower($items['Name']) . '/';
											}
											else {
												$click_url = $current_url . $gallery_folder . $cam_site_folder . strtolower($items['Name']) . '/';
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
										$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
									}
									else {
										$click_url = $current_url . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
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

								$titleres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items[Name]' AND cam_site='$script_detail[cam_site]'");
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
									$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $model_url . '/';
								}
								else {
									$click_url = $current_url . $gallery_folder . $cam_site_folder . $model_url . '/';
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
								$imgres = mysqli_query($maindb, "SELECT model_img_path FROM cb_aggregator_content WHERE model_name='$items[Name]' AND cam_site='$script_detail[cam_site]'");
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
				                            	cb_build_div_index_bc($content_file, $click_url, $model_img_path, ucfirst($items['Name']), $image_alt, $items['Age'], '', ucfirst($items['SexPref']), $model_orientation, $pagi_start, $pagi_current);
								}

								$e++;
							}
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

function cb_build_main_index_table_xc($pagi_start, $pagi_current, $category, $script_detail)
{
	global $maindb;
	global $is_multi;
	global $use_id;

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

	// Validate theme file
	$get_content_file = false;
	$content_file = file_get_contents(WPBD_PATH . "/theme/" . $select_theme . "/theme/content.html");
	if ($content_file && strlen($content_file) > 100){$get_content_file = true;}

	// Set thumb size
	if ($thumb_size == 2){
		$content_file = str_replace('col-sm-3 col-md-2 col-lg-1', 'col-sm-4 col-md-3 col-lg-2', $content_file);
	}

	if ($is_multi == 1){

		if ($use_id == 1){

			// Set path
			$cam_site_folder = '7/';
		}
		else {
			// Set path
			$cam_site_folder = 'xlovecam/';
		}
	}
	else {
		// Set path
		$cam_site_folder = '';
	}

	// Auto-content
	require_once WPBD_PATH . '/auto-content/xlovecam/cb.content.php';

	global $count;
	global $model_category;
	global $array_model;
	global $array_catego_gender;
	global $queries;

	$thumbs_count = ($number_of_thumbs * $pagi_current) - $number_of_thumbs;

	// DISPLAY FRONT PAGE & PAGINATION
	if (empty($category) && $thumbs_count < $count) {

		$i = 0;
		$x = 0;

		if ($is_multi == 1){
			$online_file = WPBD_PATH . '/data/online_7.xml';
		}
		else {
			$online_file = WPBD_PATH . '/data/online.xml';
		}

		if (file_exists($online_file) && @filesize($online_file) > 1000) {

			$result = file_get_contents($online_file);

			// Parse XML file
			$xml = simplexml_load_string($result);
			$performers = $xml->performer;

			if (!empty($performers)){
				foreach($performers as $items){

					if(count($array_catego_gender) > 0 && in_array($items->categorie, $array_catego_gender)){
						$i++;
					}
					else if(count($array_catego_gender) < 1){
						$i++;
					}

					if(isset($items->screenname) && count($array_catego_gender) > 0 && in_array($items->categorie, $array_catego_gender) && !in_array($items->screenname, $array_model) && $i > $pagi_start && $i < ($number_of_thumbs + $pagi_start + 1) || isset($items->screenname) && count($array_catego_gender) < 1 && !in_array($items->screenname, $array_model) && $i > $pagi_start && $i < ($number_of_thumbs + $pagi_start + 1)){

						$click_url = null;
						$image_alt = null;
						$galres = null;
						$nameres = null;

						// IF NOT USING SPINNED TEXT
						if($use_spinned_text != 1){

							// SELECT FROM GALLERIES
							$galres = mysqli_query($maindb, "SELECT * FROM cb_galleries WHERE model_name='$items->screenname' AND cam_site='7'");

							// IF NOT FOUND IN GALLERIES
							if (!$galres || !mysqli_num_rows($galres)) {

								// Set gender
								switch($items->categorie) {
								case 'Couples':
								case 'Fetish Female':
								case 'Girls':
								case 'Ladies':
								case 'Lesbians':
								case 'MILF':
								case 'Threesome':
								case 'Mature Female':
									$model_orientation = 'straight';
									break;

								case 'Boys':
									$model_orientation = 'gay';
									break;

								case 'Transsexual':
								case 'Transsexual Couples':
									$model_orientation = 'shemale';
									break;
								}

								// SELECT A GALLERY TITLE & URL
								$nameres = mysqli_query($maindb, "SELECT entry_id, blog_names, blog_titles FROM cb_content_blog_names WHERE used_time='0' AND text_orientation='$model_orientation' LIMIT 1");

								// IF NONE FOUND -> USE THE MODEL NAME
								if (!$nameres || !mysqli_num_rows($nameres)) {

									$click_url = null;
									$image_alt = null;
									$image_alt = $items->screenname;

									if ($enable_sub_directory == 1) {
										$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . strtolower($items->screenname) . '/';
									}
									else {
										$click_url = $current_url . $gallery_folder . $cam_site_folder . strtolower($items->screenname) . '/';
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
										$name_detail['blog_names'] = str_replace(':NAME:', "" . str_replace('_', '-', strtolower($items->screenname)), $name_detail['blog_names']);
									}

									if(strpos($name_detail['blog_titles'], ':NAME:')!==false){
										$name_detail['blog_titles'] = str_replace(':NAME:', "" . ucfirst($items->screenname), $name_detail['blog_titles']);
									}

									$image_alt = null;
									$click_url = null;
									$image_alt = $name_detail['blog_titles'];

									if ($enable_sub_directory == 1) {
										$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';
									}
									else {
										$click_url = $current_url . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';
									}

									// Validate Trade Script
									if (!empty($trade_script)){
										$click_url = str_replace("#url#", $click_url, $trade_script);
									}

									// SELECT QUERY
									$contres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->screenname' AND cam_site='7'");
									$model_detail = mysqli_fetch_array($contres);

									// Failsafe
									if ($contres && mysqli_num_rows($contres) > 0) {

										// UPDATE QUERY
										$insert = mysqli_query($maindb, "INSERT INTO cb_galleries (model_id, model_name, model_thumbnail, model_img_path, gallery_name, gallery_title, gallery_click_link, model_status, model_bio_chat_room_url, model_bio_chat_room_url_revshare, cam_site) VALUES ('$model_detail[entry_id]', '$model_detail[model_name]', '$model_detail[model_thumbnail]', '$model_detail[model_img_path]', '$name_detail[blog_names]', '$name_detail[blog_titles]', '$model_detail[model_room_url]', '1', '$model_detail[model_bio_chat_room_url]', '$model_detail[model_bio_chat_room_url_revshare]', '7')");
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
											$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . strtolower($items->screenname) . '/';
										}
										else {
											$click_url = $current_url . $gallery_folder . $cam_site_folder . strtolower($items->screenname) . '/';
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
									$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
								}
								else {
									$click_url = $current_url . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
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

							$titleres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->screenname' AND cam_site='7'");
							$title_detail = mysqli_fetch_array($titleres);

							// Mysql DB failsafe
							if (empty($title_detail['spinned_url']) || empty($title_detail['spinned_title'])) {
								$auto_title = cb_create_title($items->screenname, $maindb, $auto_title_size, $title_detail);
								$model_url = $auto_title['model_url'];
								$image_alt = $auto_title['model_title'];
							}
							else {
								$model_url = $title_detail['spinned_url'];
								$image_alt = $title_detail['spinned_title'];
							}

							if ($enable_sub_directory == 1) {
								$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $model_url . '/';
							}
							else {
								$click_url = $current_url . $gallery_folder . $cam_site_folder . $model_url . '/';
							}

							// Validate Trade Script
							if (!empty($trade_script)){
								$click_url = str_replace("#url#", $click_url, $trade_script);
							}
						}

						// IF HOTLINK PICS
						$model_img_path = null;
						if ($hotlink_pics == 1){
							$model_img_path = $items->thumblink;
						}
						else {
							// SELECT QUERY
							$imgres = mysqli_query($maindb, "SELECT model_img_path FROM cb_aggregator_content WHERE model_name='$items->screenname' AND cam_site='7'");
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
							$image_alt = $items->screenname;
						}

						// Set gender
						switch($items->categorie) {
						case 'Couples':
						case 'Fetish Female':
						case 'Girls':
						case 'Ladies':
						case 'Lesbians':
						case 'MILF':
						case 'Threesome':
						case 'Mature Female':
							$model_orientation = 'straight';
							break;

						case 'Boys':
							$model_orientation = 'gay';
							break;

						case 'Transsexual':
						case 'Transsexual Couples':
							$model_orientation = 'shemale';
							break;
						}

						if(!empty($model_img_path)){

							// Remove second online
							$content_file = str_replace('#online# m - ', '', $content_file);
							$content_file = str_replace(' users', '', $content_file);

							// BUILD THE TABLE
							if ($get_content_file && strpos($content_file, '#url#')!==false && strpos($content_file, '#pic#')!==false){
				                            cb_build_div_index_bc($content_file, $click_url, $model_img_path, ucfirst($items->screenname), $image_alt, $items->age, $items->categorie, $items->categorie, $model_orientation, $pagi_start, $pagi_current);
							}

							$x++;
						}
					}
				}
			}
		}
	}

	// IF CATEGORY PAGE
	if (!empty($category)) {

		if ($is_multi == 1){
			$online_file = WPBD_PATH . '/data/online_7.xml';
		}
		else {
			$online_file = WPBD_PATH . '/data/online.xml';
		}

		$d = 0;
		$e = 0;

		$count_start = ($number_of_thumbs + $pagi_start) -  $number_of_thumbs;

		if (file_exists($online_file) && @filesize($online_file) > 1000) {

			$result = file_get_contents($online_file);

			// Parse XML file
			$xml = simplexml_load_string($result);
			$performers = $xml->performer;

			if (!empty($performers) && $thumbs_count < $count){

				foreach($performers as $items){

					if (isset($items->screenname) && $items->categorie == $model_category && !in_array($items->screenname, $array_names)){

						$d++;

						if ($d > $count_start && $e < $number_of_thumbs){

							$galres = null;
							$nameres = null;

							// IF NOT USING SPINNED TEXT
							if($use_spinned_text != 1){

								// SELECT FROM GALLERIES
								$galres = mysqli_query($maindb, "SELECT * FROM cb_galleries WHERE model_name='$items->screenname' AND cam_site='7'");

								// IF NOT FOUND IN GALLERIES
								if (!$galres || !mysqli_num_rows($galres)) {

									// Set gender
									switch($items->categorie) {
									case 'Couples':
									case 'Fetish Female':
									case 'Girls':
									case 'Ladies':
									case 'Lesbians':
									case 'MILF':
									case 'Threesome':
									case 'Mature Female':
										$model_orientation = 'straight';
										break;

									case 'Boys':
										$model_orientation = 'gay';
										break;

									case 'Transsexual':
									case 'Transsexual Couples':
										$model_orientation = 'shemale';
										break;
									}

									// SELECT A GALLERY TITLE & URL
									$nameres = mysqli_query($maindb, "SELECT entry_id, blog_names, blog_titles FROM cb_content_blog_names WHERE used_time='0' AND text_orientation='$model_orientation' LIMIT 1");

									// IF NONE FOUND -> USE THE MODEL NAME
									if (!$nameres || !mysqli_num_rows($nameres)) {

										$click_url = null;
										$image_alt = null;
										$image_alt = $items->screenname;

										if ($enable_sub_directory == 1) {
											$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . strtolower($items->screenname) . '/';
										}
										else {
											$click_url = $current_url . $gallery_folder . $cam_site_folder . strtolower($items->screenname) . '/';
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
											$name_detail['blog_names'] = str_replace(':NAME:', "" . str_replace('_', '-', strtolower($items->screenname)), $name_detail['blog_names']);
										}

										if(strpos($name_detail['blog_titles'], ':NAME:')!==false){
											$name_detail['blog_titles'] = str_replace(':NAME:', "" . ucfirst($items->screenname), $name_detail['blog_titles']);
										}

										$image_alt = null;
										$click_url = null;
										$image_alt = $name_detail['blog_titles'];

										if ($enable_sub_directory == 1) {
											$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';
										}
										else {
											$click_url = $current_url . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';
										}

										// Validate Trade Script
										if (!empty($trade_script)){
											$click_url = str_replace("#url#", $click_url, $trade_script);
										}

										// SELECT QUERY
										$contres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->screenname' AND cam_site='7'");
										$model_detail = mysqli_fetch_array($contres);

										// Failsafe
										if ($contres && mysqli_num_rows($contres) > 0) {

											// UPDATE QUERY
											$insert = mysqli_query($maindb, "INSERT INTO cb_galleries (model_id, model_name, model_thumbnail, model_img_path, gallery_name, gallery_title, gallery_click_link, model_status, model_bio_chat_room_url, model_bio_chat_room_url_revshare, cam_site) VALUES ('$model_detail[entry_id]', '$model_detail[model_name]', '$model_detail[model_thumbnail]', '$model_detail[model_img_path]', '$name_detail[blog_names]', '$name_detail[blog_titles]', '$model_detail[model_room_url]', '1', '$model_detail[model_bio_chat_room_url]', '$model_detail[model_bio_chat_room_url_revshare]', '7')");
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
												$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . strtolower($items->screenname) . '/';
											}
											else {
												$click_url = $current_url . $gallery_folder . $cam_site_folder . strtolower($items->screenname) . '/';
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
										$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
									}
									else {
										$click_url = $current_url . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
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

								$titleres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->screenname' AND cam_site='7'");
								$title_detail = mysqli_fetch_array($titleres);

								// Mysql DB failsafe
								if (empty($title_detail['spinned_url']) || empty($title_detail['spinned_title'])) {
									$auto_title = cb_create_title($items->screenname, $maindb, $auto_title_size, $title_detail);
									$model_url = $auto_title['model_url'];
									$image_alt = $auto_title['model_title'];
								}
								else {
									$model_url = $title_detail['spinned_url'];
									$image_alt = $title_detail['spinned_title'];
								}

								if ($enable_sub_directory == 1) {
									$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $model_url . '/';
								}
								else {
									$click_url = $current_url . $gallery_folder . $cam_site_folder . $model_url . '/';
								}

								// Validate Trade Script
								if (!empty($trade_script)){
									$click_url = str_replace("#url#", $click_url, $trade_script);
								}
							}

							// IF HOTLINK PICS
							$model_img_path = null;
							if ($hotlink_pics == 1){
								$model_img_path = $items->thumblink;
							}
							else {
								// SELECT QUERY
								$imgres = mysqli_query($maindb, "SELECT model_img_path FROM cb_aggregator_content WHERE model_name='$items->screenname' AND cam_site='7'");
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
								$image_alt = $items->screenname;
							}

							// Set gender
							switch($items->categorie) {
							case 'Couples':
							case 'Fetish Female':
							case 'Girls':
							case 'Ladies':
							case 'Lesbians':
							case 'MILF':
							case 'Threesome':
							case 'Mature Female':
								$model_orientation = 'straight';
								break;

							case 'Boys':
								$model_orientation = 'gay';
								break;

							case 'Transsexual':
							case 'Transsexual Couples':
								$model_orientation = 'shemale';
								break;
							}

							if(!empty($model_img_path)){

								// Remove second online
								$content_file = str_replace('#online# m - ', '', $content_file);
								$content_file = str_replace(' users', '', $content_file);

								if (empty($items->ethnicity)){
									$items->ethnicity = 'European';
								}

								// BUILD THE TABLE
								if ($get_content_file && strpos($content_file, '#url#')!==false && strpos($content_file, '#pic#')!==false){
				                            	cb_build_div_index_bc($content_file, $click_url, $model_img_path, ucfirst($items->screenname), $image_alt, $items->age, $items->seconds_online, $items->ethnicity, $model_orientation, $pagi_start, $pagi_current);
								}

								$e++;
							}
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

function cb_build_main_index_table_cs($pagi_start, $pagi_current, $category, $script_detail)
{
	global $maindb;
	global $is_multi;
	global $use_id;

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

	// Validate theme file
	$get_content_file = false;
	$content_file = file_get_contents(WPBD_PATH . "/theme/" . $select_theme . "/theme/content.html");
	if ($content_file && strlen($content_file) > 100){$get_content_file = true;}

	// Set thumb size
	if ($thumb_size == 2){
		$content_file = str_replace('col-sm-3 col-md-2 col-lg-1', 'col-sm-4 col-md-3 col-lg-2', $content_file);
	}

	if ($is_multi == 1){

		if ($use_id == 1){

			// Set path
			$cam_site_folder = '14/';
		}
		else {
			// Set path
			$cam_site_folder = 'camsoda/';
		}
	}
	else {
		// Set path
		$cam_site_folder = '';
	}

	// Auto-content
	require_once WPBD_PATH . '/auto-content/camsoda/cb.content.php';

	global $count;
	global $model_category;
	global $array_model;
	global $array_catego_gender;
	global $queries;

	$thumbs_count = ($number_of_thumbs * $pagi_current) - $number_of_thumbs;

	// DISPLAY FRONT PAGE & PAGINATION
	if (empty($category) && $thumbs_count < $count) {

		$i = 0;
		$x = 0;
		$datac = array();

		if ($is_multi == 1){
			$online_file = WPBD_PATH . '/data/online_14.xml';
		}
		else {
			$online_file = WPBD_PATH . '/data/online.xml';
		}

		if (file_exists($online_file) && @filesize($online_file) > 1000) {

			$result = file_get_contents($online_file);

			// Parse XML file
			$datac = json_decode($result, true);
			$performers = $datac['results'];

			if (!empty($performers)){
				foreach($performers as $items){

					$name_check = null;
					$parts = parse_url($items[link]);
					parse_str($parts['query'], $query);
					$name_check = strtolower($query['model']);

					if(count($array_catego_gender) > 0 && in_array($items['gender'], $array_catego_gender)){
						$i++;
					}
					else if(count($array_catego_gender) < 1){
						$i++;
					}

					if(isset($name_check) && count($array_catego_gender) > 0 && in_array($items['gender'], $array_catego_gender) && !in_array($name_check, $array_model) && $i > $pagi_start && $i < ($number_of_thumbs + $pagi_start + 1) || isset($name_check) && count($array_catego_gender) < 1 && !in_array($name_check, $array_model) && $i > $pagi_start && $i < ($number_of_thumbs + $pagi_start + 1)){

						$click_url = null;
						$image_alt = null;
						$galres = null;
						$nameres = null;

						// IF NOT USING SPINNED TEXT
						if($use_spinned_text != 1){

							// SELECT FROM GALLERIES
							$galres = mysqli_query($maindb, "SELECT * FROM cb_galleries WHERE model_name='$name_check' AND cam_site='14'");

							// IF NOT FOUND IN GALLERIES
							if (!$galres || !mysqli_num_rows($galres)) {

								// Set gender
								switch($items['gender']) {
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
									$image_alt = $name_check;

									if ($enable_sub_directory == 1) {
										$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . strtolower($name_check) . '/';
									}
									else {
										$click_url = $current_url . $gallery_folder . $cam_site_folder . strtolower($name_check) . '/';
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
										$name_detail['blog_names'] = str_replace(':NAME:', "" . str_replace('_', '-', strtolower($name_check)), $name_detail['blog_names']);
									}

									if(strpos($name_detail['blog_titles'], ':NAME:')!==false){
										$name_detail['blog_titles'] = str_replace(':NAME:', "" . ucfirst($name_check), $name_detail['blog_titles']);
									}

									$image_alt = null;
									$click_url = null;
									$image_alt = $name_detail['blog_titles'];

									if ($enable_sub_directory == 1) {
										$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';
									}
									else {
										$click_url = $current_url . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';
									}

									// Validate Trade Script
									if (!empty($trade_script)){
										$click_url = str_replace("#url#", $click_url, $trade_script);
									}

									// SELECT QUERY
									$contres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$name_check' AND cam_site='14'");
									$model_detail = mysqli_fetch_array($contres);

									// Failsafe
									if ($contres && mysqli_num_rows($contres) > 0) {

										// UPDATE QUERY
										$insert = mysqli_query($maindb, "INSERT INTO cb_galleries (model_id, model_name, model_thumbnail, model_img_path, gallery_name, gallery_title, gallery_click_link, model_status, model_bio_chat_room_url, model_bio_chat_room_url_revshare, cam_site) VALUES ('$model_detail[entry_id]', '$model_detail[model_name]', '$model_detail[model_thumbnail]', '$model_detail[model_img_path]', '$name_detail[blog_names]', '$name_detail[blog_titles]', '$model_detail[model_room_url]', '1', '$model_detail[model_bio_chat_room_url]', '$model_detail[model_bio_chat_room_url_revshare]', '14')");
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
											$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . strtolower($name_check) . '/';
										}
										else {
											$click_url = $current_url . $gallery_folder . $cam_site_folder . strtolower($name_check) . '/';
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
									$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
								}
								else {
									$click_url = $current_url . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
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

							$titleres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$name_check' AND cam_site='14'");
							$title_detail = mysqli_fetch_array($titleres);

							// Mysql DB failsafe
							if (empty($title_detail['spinned_url']) || empty($title_detail['spinned_title'])) {
								$auto_title = cb_create_title($name_check, $maindb, $auto_title_size, $title_detail);
								$model_url = $auto_title['model_url'];
								$image_alt = $auto_title['model_title'];
							}
							else {
								$model_url = $title_detail['spinned_url'];
								$image_alt = $title_detail['spinned_title'];
							}

							if ($enable_sub_directory == 1) {
								$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $model_url . '/';
							}
							else {
								$click_url = $current_url . $gallery_folder . $cam_site_folder . $model_url . '/';
							}

							// Validate Trade Script
							if (!empty($trade_script)){
								$click_url = str_replace("#url#", $click_url, $trade_script);
							}
						}

						// IF HOTLINK PICS
						$model_img_path = null;
						if ($hotlink_pics == 1){
							$model_img_path = $items['thumb'];
						}
						else {
							// SELECT QUERY
							$imgres = mysqli_query($maindb, "SELECT model_img_path FROM cb_aggregator_content WHERE model_name='$name_check' AND cam_site='14'");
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
							$image_alt = $name_check;
						}

						// Set gender
						switch($items['gender']) {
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

							$content_file = str_replace('id="image-index"', 'id="image-index-sm"', $content_file);

							// Remove second online
							$content_file = str_replace('#min# m - ', '', $content_file);
							$content_file = str_replace('#online# m - ', '', $content_file);

							// BUILD THE TABLE
							if ($get_content_file && strpos($content_file, '#url#')!==false && strpos($content_file, '#pic#')!==false){
				                            cb_build_div_index_cb($content_file, $click_url, $model_img_path, ucfirst($name_check), $image_alt, $items[age], $items->seconds_online, $items[viewers], $model_orientation, $pagi_start, $pagi_current);
							}

							$x++;
						}
					}
				}
			}
		}
	}

	// IF CATEGORY PAGE
	if (!empty($category)) {

		if ($is_multi == 1){
			$online_file = WPBD_PATH . '/data/online_14.xml';
		}
		else {
			$online_file = WPBD_PATH . '/data/online.xml';
		}

		$d = 0;
		$e = 0;
		$datac = array();

		// Set gender
		switch($category) {
		case 'female':
			$model_category = 'f';
			break;

		case 'couple':
			$model_category = 'c';
			break;

		case 'male':
			$model_category = 'm';
			break;

		case 'trans':
			$model_category = 's';
			break;
		}

		$count_start = ($number_of_thumbs + $pagi_start) -  $number_of_thumbs;

		if (file_exists($online_file) && @filesize($online_file) > 1000) {

			$result = file_get_contents($online_file);

			// Parse XML file
			$datac = json_decode($result, true);
			$performers = $datac['results'];

			if (!empty($performers) && $thumbs_count < $count){

				foreach($performers as $items){

					$name_check = null;
					$parts = parse_url($items[link]);
					parse_str($parts['query'], $query);
					$name_check = strtolower($query['model']);

					if (isset($name_check) && $items['gender'] == $model_category && !in_array($name_check, $array_names)){

						$d++;

						if ($d > $count_start && $e < $number_of_thumbs){

							$click_url = null;
							$image_alt = null;
							$galres = null;
							$nameres = null;

							// IF NOT USING SPINNED TEXT
							if($use_spinned_text != 1){

								// SELECT FROM GALLERIES
								$galres = mysqli_query($maindb, "SELECT * FROM cb_galleries WHERE model_name='$name_check' AND cam_site='14'");

								// IF NOT FOUND IN GALLERIES
								if (!$galres || !mysqli_num_rows($galres)) {

									// Set gender
									switch($items['gender']) {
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
										$image_alt = $name_check;

										if ($enable_sub_directory == 1) {
											$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . strtolower($name_check) . '/';
										}
										else {
											$click_url = $current_url . $gallery_folder . $cam_site_folder . strtolower($name_check) . '/';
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
											$name_detail['blog_names'] = str_replace(':NAME:', "" . str_replace('_', '-', strtolower($name_check)), $name_detail['blog_names']);
										}

										if(strpos($name_detail['blog_titles'], ':NAME:')!==false){
											$name_detail['blog_titles'] = str_replace(':NAME:', "" . ucfirst($name_check), $name_detail['blog_titles']);
										}

										$image_alt = null;
										$click_url = null;
										$image_alt = $name_detail['blog_titles'];

										if ($enable_sub_directory == 1) {
											$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';
										}
										else {
											$click_url = $current_url . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';
										}

										// Validate Trade Script
										if (!empty($trade_script)){
											$click_url = str_replace("#url#", $click_url, $trade_script);
										}

										// SELECT QUERY
										$contres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$name_check' AND cam_site='14'");
										$model_detail = mysqli_fetch_array($contres);

										// Failsafe
										if ($contres && mysqli_num_rows($contres) > 0) {

											// UPDATE QUERY
											$insert = mysqli_query($maindb, "INSERT INTO cb_galleries (model_id, model_name, model_thumbnail, model_img_path, gallery_name, gallery_title, gallery_click_link, model_status, model_bio_chat_room_url, model_bio_chat_room_url_revshare, cam_site) VALUES ('$model_detail[entry_id]', '$model_detail[model_name]', '$model_detail[model_thumbnail]', '$model_detail[model_img_path]', '$name_detail[blog_names]', '$name_detail[blog_titles]', '$model_detail[model_room_url]', '1', '$model_detail[model_bio_chat_room_url]', '$model_detail[model_bio_chat_room_url_revshare]', '14')");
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
												$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . strtolower($name_check) . '/';
											}
											else {
												$click_url = $current_url . $gallery_folder . $cam_site_folder . strtolower($name_check) . '/';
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
										$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
									}
									else {
										$click_url = $current_url . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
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

								$titleres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$name_check' AND cam_site='14'");
								$title_detail = mysqli_fetch_array($titleres);

								// Mysql DB failsafe
								if (empty($title_detail['spinned_url']) || empty($title_detail['spinned_title'])) {
									$auto_title = cb_create_title($name_check, $maindb, $auto_title_size, $title_detail);
									$model_url = $auto_title['model_url'];
									$image_alt = $auto_title['model_title'];
								}
								else {
									$model_url = $title_detail['spinned_url'];
									$image_alt = $title_detail['spinned_title'];
								}

								if ($enable_sub_directory == 1) {
									$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $model_url . '/';
								}
								else {
									$click_url = $current_url . $gallery_folder . $cam_site_folder . $model_url . '/';
								}

								// Validate Trade Script
								if (!empty($trade_script)){
									$click_url = str_replace("#url#", $click_url, $trade_script);
								}
							}

							// IF HOTLINK PICS
							$model_img_path = null;
							if ($hotlink_pics == 1){
								$model_img_path = $items['thumb'];
							}
							else {
								// SELECT QUERY
								$imgres = mysqli_query($maindb, "SELECT model_img_path FROM cb_aggregator_content WHERE model_name='$name_check' AND cam_site='14'");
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
								$image_alt = $name_check;
							}

							// Set gender
							switch($items['gender']) {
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

								$content_file = str_replace('id="image-index"', 'id="image-index-sm"', $content_file);

								// Remove second online
								$content_file = str_replace('#min# m - ', '', $content_file);
								$content_file = str_replace('#online# m - ', '', $content_file);

								// BUILD THE TABLE
								if ($get_content_file && strpos($content_file, '#url#')!==false && strpos($content_file, '#pic#')!==false){
				                           		cb_build_div_index_cb($content_file, $click_url, $model_img_path, ucfirst($name_check), $image_alt, $items[age], $items->seconds_online, $items[viewers], $model_orientation, $pagi_start, $pagi_current);
								}

								$e++;
							}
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

function cb_build_main_index_table_sc($pagi_start, $pagi_current, $category, $script_detail)
{
	global $maindb;
	global $is_multi;
	global $use_id;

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

	// Validate theme file
	$get_content_file = false;
	$content_file = file_get_contents(WPBD_PATH . "/theme/" . $select_theme . "/theme/content.html");
	if ($content_file && strlen($content_file) > 100){$get_content_file = true;}

	// Set thumb size
	if ($thumb_size == 2){
		$content_file = str_replace('col-sm-3 col-md-2 col-lg-1', 'col-sm-4 col-md-3 col-lg-2', $content_file);
	}

	if ($is_multi == 1){

		if ($use_id == 1){

			// Set path
			$cam_site_folder = '15/';
		}
		else {
			// Set path
			$cam_site_folder = 'stripchat/';
		}
	}
	else {
		// Set path
		$cam_site_folder = '';
	}

	// Auto-content
	require_once WPBD_PATH . '/auto-content/stripchat/cb.content.php';

	global $count;
	global $model_category;
	global $array_model;
	global $array_catego_gender;
	global $queries;

	$thumbs_count = ($number_of_thumbs * $pagi_current) - $number_of_thumbs;

	// DISPLAY FRONT PAGE & PAGINATION
	if (empty($category) && $thumbs_count < $count) {

		$i = 0;
		$x = 0;
		$datac = array();

		if ($is_multi == 1){
			$online_file = WPBD_PATH . '/data/online_15.xml';
		}
		else {
			$online_file = WPBD_PATH . '/data/online.xml';
		}

		if (file_exists($online_file) && @filesize($online_file) > 1000) {

			$result = file_get_contents($online_file);

			// Parse XML file
			$datac = json_decode($result, true);
			$performers = $datac['models'];

			if (!empty($performers)){
				foreach($performers as $items){

					if(count($array_catego_gender) > 0 && in_array($items['gender'], $array_catego_gender)){
						$i++;
					}
					else if(count($array_catego_gender) < 1){
						$i++;
					}

					if(isset($items[username]) && count($array_catego_gender) > 0 && in_array($items['gender'], $array_catego_gender) && !in_array($items[username], $array_model) && $i > $pagi_start && $i < ($number_of_thumbs + $pagi_start + 1) || isset($items[username]) && count($array_catego_gender) < 1 && !in_array($items[username], $array_model) && $i > $pagi_start && $i < ($number_of_thumbs + $pagi_start + 1)){

						$click_url = null;
						$image_alt = null;
						$galres = null;
						$nameres = null;

						// IF NOT USING SPINNED TEXT
						if($use_spinned_text != 1){

							// SELECT FROM GALLERIES
							$galres = mysqli_query($maindb, "SELECT * FROM cb_galleries WHERE model_name='$items[username]' AND cam_site='15'");

							// IF NOT FOUND IN GALLERIES
							if (!$galres || !mysqli_num_rows($galres)) {

								// Set gender
								switch($items[gender]) {
								case 'female':
									$model_orientation = 'straight';
									break;

								case 'male':
								case 'males':
									$model_orientation = 'gay';
									break;

								case 'maleFemale':
								case 'females':
									$model_orientation = 'straight';
									break;

								case 'tranny':
								case 'trannies':
								case 'maleTranny':
								case 'femaleTranny':
									$model_orientation = 'shemale';
									break;
								}

								// SELECT A GALLERY TITLE & URL
								$nameres = mysqli_query($maindb, "SELECT entry_id, blog_names, blog_titles FROM cb_content_blog_names WHERE used_time='0' AND text_orientation='$model_orientation' LIMIT 1");

								// IF NONE FOUND -> USE THE MODEL NAME
								if (!$nameres || !mysqli_num_rows($nameres)) {

									$click_url = null;
									$image_alt = null;
									$image_alt = $items[username];

									if ($enable_sub_directory == 1) {
										$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . strtolower($items[username]) . '/';
									}
									else {
										$click_url = $current_url . $gallery_folder . $cam_site_folder . strtolower($items[username]) . '/';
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
										$name_detail['blog_names'] = str_replace(':NAME:', "" . str_replace('_', '-', strtolower($items[username])), $name_detail['blog_names']);
									}

									if(strpos($name_detail['blog_titles'], ':NAME:')!==false){
										$name_detail['blog_titles'] = str_replace(':NAME:', "" . ucfirst($items[username]), $name_detail['blog_titles']);
									}

									$image_alt = null;
									$click_url = null;
									$image_alt = $name_detail['blog_titles'];

									if ($enable_sub_directory == 1) {
										$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';
									}
									else {
										$click_url = $current_url . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';
									}

									// Validate Trade Script
									if (!empty($trade_script)){
										$click_url = str_replace("#url#", $click_url, $trade_script);
									}

									// SELECT QUERY
									$contres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items[username]' AND cam_site='15'");
									$model_detail = mysqli_fetch_array($contres);

									// Failsafe
									if ($contres && mysqli_num_rows($contres) > 0) {

										// UPDATE QUERY
										$insert = mysqli_query($maindb, "INSERT INTO cb_galleries (model_id, model_name, model_thumbnail, model_img_path, gallery_name, gallery_title, gallery_click_link, model_status, model_bio_chat_room_url, model_bio_chat_room_url_revshare, cam_site) VALUES ('$model_detail[entry_id]', '$model_detail[model_name]', '$model_detail[model_thumbnail]', '$model_detail[model_img_path]', '$name_detail[blog_names]', '$name_detail[blog_titles]', '$model_detail[model_room_url]', '1', '$model_detail[model_bio_chat_room_url]', '$model_detail[model_bio_chat_room_url_revshare]', '15')");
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
											$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . strtolower($items[username]) . '/';
										}
										else {
											$click_url = $current_url . $gallery_folder . $cam_site_folder . strtolower($items[username]) . '/';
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
									$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
								}
								else {
									$click_url = $current_url . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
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

							$titleres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items[username]' AND cam_site='15'");
							$title_detail = mysqli_fetch_array($titleres);

							// Mysql DB failsafe
							if (empty($title_detail['spinned_url']) || empty($title_detail['spinned_title'])) {
								$auto_title = cb_create_title($items[username], $maindb, $auto_title_size, $title_detail);
								$model_url = $auto_title['model_url'];
								$image_alt = $auto_title['model_title'];
							}
							else {
								$model_url = $title_detail['spinned_url'];
								$image_alt = $title_detail['spinned_title'];
							}

							if ($enable_sub_directory == 1) {
								$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $model_url . '/';
							}
							else {
								$click_url = $current_url . $gallery_folder . $cam_site_folder . $model_url . '/';
							}

							// Validate Trade Script
							if (!empty($trade_script)){
								$click_url = str_replace("#url#", $click_url, $trade_script);
							}
						}

						// IF HOTLINK PICS
						$model_img_path = null;
						if ($hotlink_pics == 1){
							$model_img_path = $items['previewUrlThumbBig'];
						}
						else {
							// SELECT QUERY
							$imgres = mysqli_query($maindb, "SELECT model_img_path FROM cb_aggregator_content WHERE model_name='$items[username]' AND cam_site='15'");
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
							$image_alt = $items[username];
						}

						// Set gender
						switch($items[gender]) {
						case 'female':
							$model_orientation = 'straight';
							break;

						case 'male':
						case 'males':
							$model_orientation = 'gay';
							break;

						case 'maleFemale':
						case 'females':
							$model_orientation = 'straight';
							break;

						case 'tranny':
						case 'trannies':
						case 'maleTranny':
						case 'femaleTranny':
							$model_orientation = 'shemale';
							break;
						}

						if(!empty($model_img_path)){

							$content_file = str_replace('id="image-index"', 'id="image-index-sm"', $content_file);

							// BUILD THE TABLE
							if ($get_content_file && strpos($content_file, '#url#')!==false && strpos($content_file, '#pic#')!==false){
				                            cb_build_div_index_cb($content_file, $click_url, $model_img_path, ucfirst($items[username]), $image_alt, $items->age, $items->seconds_online, $items->num_users, $model_orientation, $pagi_start, $pagi_current);
							}

							$x++;
						}
					}
				}
			}
		}
	}

	// IF CATEGORY PAGE
	if (!empty($category)) {

		if ($is_multi == 1){
			$online_file = WPBD_PATH . '/data/online_15.xml';
		}
		else {
			$online_file = WPBD_PATH . '/data/online.xml';
		}

		$d = 0;
		$e = 0;
		$datac = array();

		$model_category = array();

		// Set gender
		switch($category) {
		case 'female':
			$model_category = array('female');
			break;

		case 'couple':
			$model_category = array('maleFemale', 'females');
			break;

		case 'male':
			$model_category = array('male', 'males');
			break;

		case 'trans':
			$model_category = array('tranny', 'trannies', 'maleTranny', 'femaleTranny');
			break;
		}

		$count_start = ($number_of_thumbs + $pagi_start) -  $number_of_thumbs;

		if (file_exists($online_file) && @filesize($online_file) > 1000) {

			$result = file_get_contents($online_file);

			// Parse XML file
			$datac = json_decode($result, true);
			$performers = $datac['models'];

			if (!empty($performers) && $thumbs_count < $count){

				foreach($performers as $items){

					if (isset($items[username]) && in_array($items[gender], $model_category) && !in_array($items[username], $array_names)){

						$d++;

						if ($d > $count_start && $e < $number_of_thumbs){

							$click_url = null;
							$image_alt = null;
							$galres = null;
							$nameres = null;

							// IF NOT USING SPINNED TEXT
							if($use_spinned_text != 1){

								// SELECT FROM GALLERIES
								$galres = mysqli_query($maindb, "SELECT * FROM cb_galleries WHERE model_name='$items[username]' AND cam_site='15'");

								// IF NOT FOUND IN GALLERIES
								if (!$galres || !mysqli_num_rows($galres)) {

									// Set gender
									switch($items[gender]) {
									case 'female':
										$model_orientation = 'straight';
										break;
	
									case 'male':
									case 'males':
										$model_orientation = 'gay';
										break;

									case 'maleFemale':
									case 'females':
										$model_orientation = 'straight';
										break;

									case 'tranny':
									case 'trannies':
									case 'maleTranny':
									case 'femaleTranny':
										$model_orientation = 'shemale';
										break;
									}

									// SELECT A GALLERY TITLE & URL
									$nameres = mysqli_query($maindb, "SELECT entry_id, blog_names, blog_titles FROM cb_content_blog_names WHERE used_time='0' AND text_orientation='$model_orientation' LIMIT 1");

									// IF NONE FOUND -> USE THE MODEL NAME
									if (!$nameres || !mysqli_num_rows($nameres)) {

										$click_url = null;
										$image_alt = null;
										$image_alt = $items[username];

										if ($enable_sub_directory == 1) {
											$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . strtolower($items[username]) . '/';
										}
										else {
											$click_url = $current_url . $gallery_folder . $cam_site_folder . strtolower($items[username]) . '/';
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
											$name_detail['blog_names'] = str_replace(':NAME:', "" . str_replace('_', '-', strtolower($items[username])), $name_detail['blog_names']);
										}

										if(strpos($name_detail['blog_titles'], ':NAME:')!==false){
											$name_detail['blog_titles'] = str_replace(':NAME:', "" . ucfirst($items[username]), $name_detail['blog_titles']);
										}

										$image_alt = null;
										$click_url = null;
										$image_alt = $name_detail['blog_titles'];

										if ($enable_sub_directory == 1) {
											$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';
										}
										else {
											$click_url = $current_url . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';
										}

										// Validate Trade Script
										if (!empty($trade_script)){
											$click_url = str_replace("#url#", $click_url, $trade_script);
										}

										// SELECT QUERY
										$contres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items[username]' AND cam_site='15'");
										$model_detail = mysqli_fetch_array($contres);

										// Failsafe
										if ($contres && mysqli_num_rows($contres) > 0) {

											// UPDATE QUERY
											$insert = mysqli_query($maindb, "INSERT INTO cb_galleries (model_id, model_name, model_thumbnail, model_img_path, gallery_name, gallery_title, gallery_click_link, model_status, model_bio_chat_room_url, model_bio_chat_room_url_revshare, cam_site) VALUES ('$model_detail[entry_id]', '$model_detail[model_name]', '$model_detail[model_thumbnail]', '$model_detail[model_img_path]', '$name_detail[blog_names]', '$name_detail[blog_titles]', '$model_detail[model_room_url]', '1', '$model_detail[model_bio_chat_room_url]', '$model_detail[model_bio_chat_room_url_revshare]', '15')");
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
												$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . strtolower($items[username]) . '/';
											}
											else {
												$click_url = $current_url . $gallery_folder . $cam_site_folder . strtolower($items[username]) . '/';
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
										$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
									}
									else {
										$click_url = $current_url . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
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

								$titleres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items[username]' AND cam_site='15'");
								$title_detail = mysqli_fetch_array($titleres);

								// Mysql DB failsafe
								if (empty($title_detail['spinned_url']) || empty($title_detail['spinned_title'])) {
									$auto_title = cb_create_title($items[username], $maindb, $auto_title_size, $title_detail);
									$model_url = $auto_title['model_url'];
									$image_alt = $auto_title['model_title'];
								}
								else {
									$model_url = $title_detail['spinned_url'];
									$image_alt = $title_detail['spinned_title'];
								}

								if ($enable_sub_directory == 1) {
									$click_url = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $model_url . '/';
								}
								else {
									$click_url = $current_url . $gallery_folder . $cam_site_folder . $model_url . '/';
								}

								// Validate Trade Script
								if (!empty($trade_script)){
									$click_url = str_replace("#url#", $click_url, $trade_script);
								}
							}

							// IF HOTLINK PICS
							$model_img_path = null;
							if ($hotlink_pics == 1){
								$model_img_path = $items['previewUrlThumbBig'];
							}
							else {
								// SELECT QUERY
								$imgres = mysqli_query($maindb, "SELECT model_img_path FROM cb_aggregator_content WHERE model_name='$items[username]' AND cam_site='15'");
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
								$image_alt = $items[username];
							}

							// Set gender
							switch($items[gender]) {
							case 'female':
								$model_orientation = 'straight';
								break;

							case 'male':
							case 'males':
								$model_orientation = 'gay';
								break;

							case 'maleFemale':
							case 'females':
								$model_orientation = 'straight';
								break;

							case 'tranny':
							case 'trannies':
							case 'maleTranny':
							case 'femaleTranny':
								$model_orientation = 'shemale';
								break;
							}

							if(!empty($model_img_path)){

								$content_file = str_replace('id="image-index"', 'id="image-index-sm"', $content_file);

								// BUILD THE TABLE
								if ($get_content_file && strpos($content_file, '#url#')!==false && strpos($content_file, '#pic#')!==false){
				                            	cb_build_div_index_cb($content_file, $click_url, $model_img_path, ucfirst($items[username]), $image_alt, $items->age, $items->seconds_online, $items->num_users, $model_orientation, $pagi_start, $pagi_current);
								}

								$e++;
							}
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