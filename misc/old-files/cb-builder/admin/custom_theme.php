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
//                    (5) Function to build the website table                     //
//                                                                                //
//                           - @param string $pagi_start                          //
//                           - @param string $pagi_current                        //
//                           - @global variable $maindb                           //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_div_index_custom($content, $url, $img, $name, $alt, $class, $age, $online, $users) 
{
	$content = str_replace("#url#", $url, $content);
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
//                    (5) Function to build the website table                     //
//                                                                                //
//                           - @param string $pagi_start                          //
//                           - @param string $pagi_current                        //
//                           - @global variable $maindb                           //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_div_gallery_custom($content, $url, $img, $name, $alt, $class, $age, $online, $users, $follow, $targets) 
{
	$content = str_replace("#url#", $url, $content);
	$content = str_replace("#pic#", $image_folder . $img, $content);
	$content = str_replace("#alt#", $alt, $content);
	$content = str_replace("#description#", ucfirst($name), $content);
	$content = str_replace("#class#", $class, $content);
	$content = str_replace("#age#", $age, $content);
	$content = str_replace("#online#", $online, $content);
	$content = str_replace("#users#", $users, $content);
	$content = str_replace("#follow#", $follow, $content);
	$content = str_replace("#target#", $targets, $content);

	echo $content . "\n";
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                     (58) Function to                          //
//                                                                                //
//                           - @param string $id                                  //
//                           - @global variable $maindb                           //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function get_cb_categories_dropdown_custom_theme($selected, $path)
{
	global $maindb;
	$target_array = array();

	$targres = mysqli_query($maindb, "SELECT * FROM cb_display_targeting ORDER BY category_orientation DESC, category_name ASC");
	while ($target_detail = mysqli_fetch_array($targres)) {
		$target_array[] = $target_detail['targeting_category'];
	}

	if (count($target_array) > 1) {
		foreach($target_array as $categories) {

			$catres = mysqli_query($maindb, "SELECT * FROM cb_categories WHERE category_slug='$categories'");
			$cat_detail = mysqli_fetch_assoc($catres);

			$selected_html = '';
			if (!empty($selected) && $selected == $cat_detail['category_slug']) {
				$selected_html = 'class="home"';
			}

			echo '<li><a ' . $selected_html . ' href="' . $path . '/category/' . $categories . '/">' . $cat_detail['category_name'] . '</a></li>';
		}
	}
	else if (count($target_array) == 1) {
		echo '';
	}
	else {

		$usrres = mysqli_query($maindb, "SELECT * FROM cb_categories ORDER BY category_orientation DESC, category_name ASC");
		while ($cat_detail = mysqli_fetch_array($usrres)) {
			$selected_html = '';
			if (!empty($selected) && $selected == $cat_detail['category_slug']) {
				$selected_html = 'class="home"';
			}

			echo '<li><a ' . $selected_html . ' href="' . $path . '/category/' . $cat_detail['category_slug'] . '/">' . $cat_detail['category_name'] . '</a></li>';
		}
	}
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

function cb_build_main_index_table_custom_theme($pagi_start, $pagi_current, $category, $number_of_thumbs, $hotlink_pics)
{
	global $maindb;

	// [1] -  Validate license
	$setres = mysqli_query($maindb, "SELECT license FROM cb_users");
	$row = mysqli_fetch_assoc($setres);
	if (empty($row['license'])){
		return false;
	}

	// [2] -  Select script settings
	$scrtres = mysqli_query($maindb, "SELECT image_folder, gallery_folder, trade_script, current_url, enable_sub_directory, sub_directory_folder, display_auto_urls, auto_title_size, select_image_alt, select_theme FROM cb_script_settings WHERE entry_id='1'");
	$script_detail = mysqli_fetch_assoc($scrtres);

	// Ser variables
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

	// Validate theme file
	$get_content_file = false;
	$content_file = file_get_contents(WPBD_PATH . "/theme/" . $select_theme . "/theme/content.html");
	if ($content_file && strlen($content_file) > 100){$get_content_file = true;}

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
		$model_match = array();

		$online_file = dirname(dirname(__FILE__)) . '/data/online.xml';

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

						$model_match[] = $items->username;

						$galres = null;
						$nameres = null;

						// IF NOT USING SPINNED TEXT
						if($use_spinned_text != 1){

							// SELECT FROM GALLERIES
							$galres = mysqli_query($maindb, "SELECT * FROM cb_galleries WHERE model_name='$items->username'");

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
									$contres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->username'");
									$model_detail = mysqli_fetch_array($contres);

									// Failsafe
									if ($contres && mysqli_num_rows($contres) > 0) {

										// UPDATE QUERY
										$insert = mysqli_query($maindb, "INSERT INTO cb_galleries (model_id, model_name, model_thumbnail, model_img_path, gallery_name, gallery_title, gallery_click_link, model_status, model_bio_chat_room_url, model_bio_chat_room_url_revshare) VALUES ('$model_detail[entry_id]', '$model_detail[model_name]', '$model_detail[model_thumbnail]', '$model_detail[model_img_path]', '$name_detail[blog_names]', '$name_detail[blog_titles]', '$model_detail[model_room_url]', '1', '$model_detail[model_bio_chat_room_url]', '$model_detail[model_bio_chat_room_url_revshare]')");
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

							$titleres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->username'");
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
							$model_img_path = $items->image_url_360x270;
						}
						else {
							// SELECT QUERY
							$imgres = mysqli_query($maindb, "SELECT model_img_path FROM cb_aggregator_content WHERE model_name='$items->username'");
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
						case 's':
							$class = 'user-female';
							break;

						case 'm':
							$class = 'user-male';
							break;
						}

						if(!empty($model_img_path)){

							// BUILD THE TABLE
							if ($get_content_file && strpos($content_file, '#url#')!==false && strpos($content_file, '#pic#')!==false){
				                            cb_build_div_index_custom($content_file, $click_url, $model_img_path, ucfirst($items->username), $image_alt, $class, $items->age, $items->seconds_online, $items->num_users);
							}
							else {
								echo '<div class="col-xxs-12 col-xs-6 col-sm-3 col-md-2 col-lg-1" id="image-wrapper">' ."\n";
								echo '<a href="' . $click_url . '" target="_self"><img id="image-index" src="' . $model_img_path . '" alt="' . ucfirst($items->username) . '"></a>' ."\n";
								echo '<div class="text-overlay">' ."\n";
								echo '<div class="row">' ."\n";
								echo '<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6" id="model-name">' ."\n";
								echo ucfirst($items->username) ."\n";
								echo '</div>' ."\n";
								echo '<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6" id="model-age">' ."\n";
								echo '<div id="model-age-body">' ."\n";
								echo '<span class="user-icon ' . $class . '">' . $items->age . '</span>' ."\n";
								echo '</div>' ."\n";
								echo '</div>' ."\n";
								echo '</div>' ."\n";
								echo '<div class="row">' ."\n";
								echo '<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12" id="model-view">' ."\n";
								echo '<span class="cam-icon"></span>' . $items->seconds_online . ' min - ' . $items->num_users . ' users' ."\n";
								echo '</div>' ."\n";
								echo '</div>' ."\n";
								echo '</div>' ."\n";
								echo '</div>' ."\n";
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

		$online_file = dirname(dirname(__FILE__)) . '/data/online.xml';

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

							$galres = null;
							$nameres = null;

							// IF NOT USING SPINNED TEXT
							if($use_spinned_text != 1){

								// SELECT FROM GALLERIES
								$galres = mysqli_query($maindb, "SELECT * FROM cb_galleries WHERE model_name='$items->username'");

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
										$contres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->username'");
										$model_detail = mysqli_fetch_array($contres);

										// Failsafe
										if ($contres && mysqli_num_rows($contres) > 0) {

											// UPDATE QUERY
											$insert = mysqli_query($maindb, "INSERT INTO cb_galleries (model_id, model_name, model_thumbnail, model_img_path, gallery_name, gallery_title, gallery_click_link, model_status, model_bio_chat_room_url, model_bio_chat_room_url_revshare) VALUES ('$model_detail[entry_id]', '$model_detail[model_name]', '$model_detail[model_thumbnail]', '$model_detail[model_img_path]', '$name_detail[blog_names]', '$name_detail[blog_titles]', '$model_detail[model_room_url]', '1', '$model_detail[model_bio_chat_room_url]', '$model_detail[model_bio_chat_room_url_revshare]')");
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

								$titleres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->username'");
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
								$model_img_path = $items->image_url_360x270;
							}
							else {
								// SELECT QUERY
								$imgres = mysqli_query($maindb, "SELECT model_img_path FROM cb_aggregator_content WHERE model_name='$items->username'");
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
							case 's':
								$class = 'user-female';
								break;

							case 'm':
								$class = 'user-male';
								break;
							}

							if(!empty($model_img_path)){

								// BUILD THE TABLE
								if ($get_content_file && strpos($content_file, '#url#')!==false && strpos($content_file, '#pic#')!==false){
				                            	cb_build_div_index_custom($content_file, $click_url, $model_img_path, ucfirst($items->username), $image_alt, $class, $items->age, $items->seconds_online, $items->num_users);
								}
								else {
									echo '<div class="col-xxs-12 col-xs-6 col-sm-3 col-md-2 col-lg-1" id="image-wrapper">' ."\n";
									echo '<a href="' . $click_url . '" target="_self"><img id="image-index" src="' . $model_img_path . '" alt="' . ucfirst($items->username) . '"></a>' ."\n";
									echo '<div class="text-overlay">' ."\n";
									echo '<div class="row">' ."\n";
									echo '<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6" id="model-name">' ."\n";
									echo ucfirst($items->username) ."\n";
									echo '</div>' ."\n";
									echo '<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6" id="model-age">' ."\n";
									echo '<div id="model-age-body">' ."\n";
									echo '<span class="user-icon ' . $class . '">' . $items->age . '</span>' ."\n";
									echo '</div>' ."\n";
									echo '</div>' ."\n";
									echo '</div>' ."\n";
									echo '<div class="row">' ."\n";
									echo '<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12" id="model-view">' ."\n";
									echo '<span class="cam-icon"></span>' . $items->seconds_online . ' min - ' . $items->num_users . ' users' ."\n";
									echo '</div>' ."\n";
									echo '</div>' ."\n";
									echo '</div>' ."\n";
									echo '</div>' ."\n";
								}

								$e++;
							}
						}
					}
				}
			}
		}
	}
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

function cb_build_main_index_table_tag_filtering_custom_theme($pagi_start, $pagi_current, $number_of_thumbs, $hotlink_pics, $tag)
{
	global $maindb;

	// [1] -  Validate license
	$setres = mysqli_query($maindb, "SELECT license FROM cb_users");
	$row = mysqli_fetch_assoc($setres);
	if (empty($row['license'])){
		return false;
	}

	// [2] -  Select script settings
	$scrtres = mysqli_query($maindb, "SELECT image_folder, gallery_folder, trade_script, current_url, enable_sub_directory, sub_directory_folder, display_auto_urls, auto_title_size, select_image_alt, program_type, select_theme FROM cb_script_settings WHERE entry_id='1'");
	$script_detail = mysqli_fetch_assoc($scrtres);

	// Ser variables
	$image_folder = $script_detail['image_folder'];
	$gallery_folder = $script_detail['gallery_folder'];
	$trade_script = $script_detail['trade_script'];
	$current_url = $script_detail['current_url'];
	$enable_sub_directory = $script_detail['enable_sub_directory'];
	$sub_directory_folder = $script_detail['sub_directory_folder'];
	$use_spinned_text = $script_detail['display_auto_urls'];
	$auto_title_size = $script_detail['auto_title_size'];
	$select_image_alt = $script_detail['select_image_alt'];
	$program_type = $script_detail['program_type'];
	$select_theme = $script_detail['select_theme'];

	// Validate theme file
	$get_content_file = false;
	$content_file = file_get_contents(WPBD_PATH . "/theme/" . $select_theme . "/theme/content.html");
	if ($content_file && strlen($content_file) > 100){$get_content_file = true;}

	global $model_category;
	global $array_model;
	global $array_catego_gender;
	global $queries;

	$thumbs_count = ($number_of_thumbs * $pagi_current) - $number_of_thumbs;

	// DISPLAY FRONT PAGE & PAGINATION
	if (!empty($tag)) {

		$i = 0;
		$x = 0;
		$model_match = array();

		$online_file = dirname(dirname(__FILE__)) . '/data/online.xml';

		if (file_exists($online_file) && @filesize($online_file) > 1000) {

			$result = file_get_contents($online_file);

			// Parse XML file
			$xml = simplexml_load_string($result);
			$performers = $xml->resource;

			if (!empty($performers)){
				foreach($performers as $items){

					if(cb_validate_tag_filtering($items->tags, $tag)){
						$i++;
					}

					if(isset($items->username) && cb_validate_tag_filtering($items->tags, $tag) && $i > $pagi_start && $i < ($number_of_thumbs + $pagi_start + 1)){

						$model_match[] = $items->username;

						$galres = null;
						$nameres = null;

						// IF NOT USING SPINNED TEXT
						if($use_spinned_text != 1){

							// SELECT FROM GALLERIES
							$galres = mysqli_query($maindb, "SELECT * FROM cb_galleries WHERE model_name='$items->username'");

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
									$contres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->username'");
									$model_detail = mysqli_fetch_array($contres);

									// Failsafe
									if ($contres && mysqli_num_rows($contres) > 0) {

										// UPDATE QUERY
										$insert = mysqli_query($maindb, "INSERT INTO cb_galleries (model_id, model_name, model_thumbnail, model_img_path, gallery_name, gallery_title, gallery_click_link, model_status, model_bio_chat_room_url, model_bio_chat_room_url_revshare) VALUES ('$model_detail[entry_id]', '$model_detail[model_name]', '$model_detail[model_thumbnail]', '$model_detail[model_img_path]', '$name_detail[blog_names]', '$name_detail[blog_titles]', '$model_detail[model_room_url]', '1', '$model_detail[model_bio_chat_room_url]', '$model_detail[model_bio_chat_room_url_revshare]')");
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

							$titleres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->username'");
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
							$model_img_path = $items->image_url_360x270;
						}
						else {
							// SELECT QUERY
							$imgres = mysqli_query($maindb, "SELECT model_img_path FROM cb_aggregator_content WHERE model_name='$items->username'");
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

						// Set Iframe
						switch($program_type){
						case '1':
							$model_iframe = $items->iframe_embed;
							break;

						default:
							$model_iframe = $items->iframe_embed_revshare;
							break;
						}

						// Set gender
						switch($items->gender) {
						case 'f':
						case 'c':
						case 's':
							$class = 'user-female';
							break;

						case 'm':
							$class = 'user-male';
							break;
						}

						if(!empty($model_img_path)){

							// BUILD THE TABLE
							if ($get_content_file && strpos($content_file, '#url#')!==false && strpos($content_file, '#pic#')!==false){
				                            cb_build_div_index_custom($content_file, $click_url, $model_img_path, ucfirst($items->username), $image_alt, $class, $items->age, $items->seconds_online, $items->num_users);
							}
							else {
								echo '<div class="col-xxs-12 col-xs-6 col-sm-3 col-md-2 col-lg-1" id="image-wrapper">' ."\n";
								echo '<a href="' . $click_url . '" target="_self"><img id="image-index" src="' . $model_img_path . '" alt="' . ucfirst($items->username) . '"></a>' ."\n";
								echo '<div class="text-overlay">' ."\n";
								echo '<div class="row">' ."\n";
								echo '<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6" id="model-name">' ."\n";
								echo ucfirst($items->username) ."\n";
								echo '</div>' ."\n";
								echo '<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6" id="model-age">' ."\n";
								echo '<div id="model-age-body">' ."\n";
								echo '<span class="user-icon ' . $class . '">' . $items->age . '</span>' ."\n";
								echo '</div>' ."\n";
								echo '</div>' ."\n";
								echo '</div>' ."\n";
								echo '<div class="row">' ."\n";
								echo '<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12" id="model-view">' ."\n";
								echo '<span class="cam-icon"></span>' . $items->seconds_online . ' min - ' . $items->num_users . ' users' ."\n";
								echo '</div>' ."\n";
								echo '</div>' ."\n";
								echo '</div>' ."\n";
								echo '</div>' ."\n";
							}

							$x++;
						}
					}
				}
			}
		}
	}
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

function cb_build_main_index_table_tags_custom_theme($pagi_start, $pagi_current, $tag, $number_of_thumbs, $hotlink_pics)
{
	global $maindb;

	// [1] -  Validate license
	$setres = mysqli_query($maindb, "SELECT license FROM cb_users");
	$row = mysqli_fetch_assoc($setres);
	if (empty($row['license'])){
		return false;
	}

	// [2] -  Select script settings
	$scrtres = mysqli_query($maindb, "SELECT image_folder, gallery_folder, trade_script, current_url, enable_sub_directory, sub_directory_folder, display_auto_urls, auto_title_size, select_image_alt, program_type, select_theme FROM cb_script_settings WHERE entry_id='1'");
	$script_detail = mysqli_fetch_assoc($scrtres);

	// Ser variables
	$image_folder = $script_detail['image_folder'];
	$gallery_folder = $script_detail['gallery_folder'];
	$trade_script = $script_detail['trade_script'];
	$current_url = $script_detail['current_url'];
	$enable_sub_directory = $script_detail['enable_sub_directory'];
	$sub_directory_folder = $script_detail['sub_directory_folder'];
	$use_spinned_text = $script_detail['display_auto_urls'];
	$auto_title_size = $script_detail['auto_title_size'];
	$select_image_alt = $script_detail['select_image_alt'];
	$program_type = $script_detail['program_type'];
	$select_theme = $script_detail['select_theme'];

	// Validate theme file
	$get_content_file = false;
	$content_file = file_get_contents(WPBD_PATH . "/theme/" . $select_theme . "/theme/content.html");
	if ($content_file && strlen($content_file) > 100){$get_content_file = true;}

	global $count;
	global $model_category;
	global $array_model;
	global $array_catego_gender;
	global $queries;

	$thumbs_count = ($number_of_thumbs * $pagi_current) - $number_of_thumbs;

	// DISPLAY FRONT PAGE & PAGINATION
	if (!empty($tag)) {

		$i = 0;
		$x = 0;
		$model_match = array();

		$online_file = dirname(dirname(__FILE__)) . '/data/online.xml';

		if (file_exists($online_file) && @filesize($online_file) > 1000) {

			$result = file_get_contents($online_file);

			// Parse XML file
			$xml = simplexml_load_string($result);
			$performers = $xml->resource;

			if (!empty($performers)){
				foreach($performers as $items){

					if(count($array_catego_gender) > 0 && in_array($items->gender, $array_catego_gender) && cb_validate_tags($items->tags, $tag)){
						$i++;
					}
					else if(count($array_catego_gender) < 1 && cb_validate_tags($items->tags, $tag)){
						$i++;
					}

					if(isset($items->username) && count($array_catego_gender) > 0 && in_array($items->gender, $array_catego_gender) && cb_validate_tags($items->tags, $tag) && $i > $pagi_start && $i < ($number_of_thumbs + $pagi_start + 1) || isset($items->username) && count($array_catego_gender) < 1 && cb_validate_tags($items->tags, $tag) && $i > $pagi_start && $i < ($number_of_thumbs + $pagi_start + 1)){

						$model_match[] = $items->username;

						$galres = null;
						$nameres = null;

						// IF NOT USING SPINNED TEXT
						if($use_spinned_text != 1){

							// SELECT FROM GALLERIES
							$galres = mysqli_query($maindb, "SELECT * FROM cb_galleries WHERE model_name='$items->username'");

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
									$contres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->username'");
									$model_detail = mysqli_fetch_array($contres);

									// Failsafe
									if ($contres && mysqli_num_rows($contres) > 0) {

										// UPDATE QUERY
										$insert = mysqli_query($maindb, "INSERT INTO cb_galleries (model_id, model_name, model_thumbnail, model_img_path, gallery_name, gallery_title, gallery_click_link, model_status, model_bio_chat_room_url, model_bio_chat_room_url_revshare) VALUES ('$model_detail[entry_id]', '$model_detail[model_name]', '$model_detail[model_thumbnail]', '$model_detail[model_img_path]', '$name_detail[blog_names]', '$name_detail[blog_titles]', '$model_detail[model_room_url]', '1', '$model_detail[model_bio_chat_room_url]', '$model_detail[model_bio_chat_room_url_revshare]')");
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

							$titleres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->username'");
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
							$model_img_path = $items->image_url_360x270;
						}
						else {
							// SELECT QUERY
							$imgres = mysqli_query($maindb, "SELECT model_img_path FROM cb_aggregator_content WHERE model_name='$items->username'");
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
						case 's':
							$class = 'user-female';
							break;

						case 'm':
							$class = 'user-male';
							break;
						}

						if(!empty($model_img_path)){

							// BUILD THE TABLE
							echo '<div class="col-xxs-12 col-xs-6 col-sm-3 col-md-2 col-lg-1" id="image-wrapper">' ."\n";
							echo '<a href="' . $click_url . '" target="_self"><img id="image-index" src="' . $model_img_path . '" alt="' . ucfirst($items->username) . '"></a>' ."\n";
							echo '<div class="text-overlay">' ."\n";
							echo '<div class="row">' ."\n";
							echo '<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6" id="model-name">' ."\n";
							echo ucfirst($items->username) ."\n";
							echo '</div>' ."\n";
							echo '<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6" id="model-age">' ."\n";
							echo '<div id="model-age-body">' ."\n";
							echo '<span class="user-icon ' . $class . '">' . $items->age . '</span>' ."\n";
							echo '</div>' ."\n";
							echo '</div>' ."\n";
							echo '</div>' ."\n";
							echo '<div class="row">' ."\n";
							echo '<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12" id="model-view">' ."\n";
							echo '<span class="cam-icon"></span>' . $items->seconds_online . ' min - ' . $items->num_users . ' users' ."\n";
							echo '</div>' ."\n";
							echo '</div>' ."\n";
							echo '</div>' ."\n";
							echo '</div>' ."\n";

							$x++;
						}
					}
				}
			}
		}
	}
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

function cb_sidebar_featured_models_tags_custom_theme($model_name, $script_detail, $settings_detail, $follow, $tag)
{
	global $maindb;

	// Set affiliate data
	$white_label_url = $script_detail['white_label_url'];
	$affiliate_url = $script_detail['affiliate_url'];
	$select_aggregator = $script_detail['select_aggregator'];
	$enable_sub_directory = $script_detail['enable_sub_directory'];
	$sub_directory_folder = $script_detail['sub_directory_folder'];
	$tracking_code = $script_detail['tracking_code'];
	$program_type = $script_detail['program_type'];
	$hotlink_pics = $script_detail['hotlink_pics'];
	$gallery_folder = $script_detail['gallery_folder'];
	$related_models = $script_detail['related_models'];
	$current_url = $script_detail['current_url'];
	$display_auto_urls = $script_detail['display_auto_urls'];
	$auto_title_size = $script_detail['auto_title_size'];
	$select_theme = $script_detail['select_theme'];

	// Validate theme file
	$get_content_file = false;
	$content_file = file_get_contents(WPBD_PATH . "/theme/" . $select_theme . "/theme/sidebar.html");
	if ($content_file && strlen($content_file) > 100){$get_content_file = true;}

	if ($follow == 1){
		$following = '';
	}
	else {
		$following = ' rel="nofollow"';
	}

	// Set target
	if ($related_models == 1) {
		$target = '_self';
	}
	else {
		$target = '_blank';
	}

	$i = 0;
	$x = 0;

	global $model_match;
	$model_match = array();
	$online_file = WPBD_PATH . '/data/online.xml';

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$result = file_get_contents($online_file);

		// Parse XML file
		$xml = simplexml_load_string($result);
		$performers = $xml->resource;

		if (!empty($performers)){
			foreach($performers as $items){

				if(cb_validate_tags_gals($items->tags, $tag) && $items->username != $model_name){
					$i++;
				}

				if(isset($items->username) && cb_validate_tags_gals($items->tags, $tag) && $items->username != $model_name && $i < 9){

					$model_match[] = $items->username;

					$gallery_click_link = null;
					if ($related_models == 1) {

						$following = '';
						if ($display_auto_urls == 1) {

							$titleres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->username'");
							$title_detail = mysqli_fetch_array($titleres);

							// Mysql DB failsafe
							if (empty($title_detail['spinned_url']) || empty($title_detail['spinned_title'])) {
								$auto_title = cb_create_title($items->username, $maindb, $auto_title_size, $title_detail);
								$model_url = $auto_title['model_url'];
							}
							else {
								$model_url = $title_detail['spinned_url'];
							}

							$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $model_url . '/';
						}
						else {
							// SELECT FROM GALLERIES
							$galres = mysqli_query($maindb, "SELECT * FROM cb_galleries WHERE model_name='$items->username'");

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

								// IF FOUND 
								if ($nameres && mysqli_num_rows($nameres) > 0) {

									$name_detail = mysqli_fetch_assoc($nameres);
									if(strpos($name_detail['blog_names'], ':NAME:')!==false){
										$name_detail['blog_names'] = str_replace(':NAME:', "" . str_replace('_', '-', strtolower($items->username)), $name_detail['blog_names']);
									}

									// SELECT QUERY
									$contres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->username'");
									$model_detail = mysqli_fetch_array($contres);

									// Failsafe
									if ($contres && mysqli_num_rows($contres) > 0) {

										// UPDATE QUERY
										$insert = mysqli_query($maindb, "INSERT INTO cb_galleries (model_id, model_name, model_thumbnail, model_img_path, gallery_name, gallery_title, gallery_click_link, model_status, model_bio_chat_room_url, model_bio_chat_room_url_revshare) VALUES ('$model_detail[entry_id]', '$model_detail[model_name]', '$model_detail[model_thumbnail]', '$model_detail[model_img_path]', '$name_detail[blog_names]', '$name_detail[blog_titles]', '$model_detail[model_room_url]', '1', '$model_detail[model_bio_chat_room_url]', '$model_detail[model_bio_chat_room_url_revshare]')");
									}
									else {
										$insert = false;
									}

									if ($insert) {

										$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $name_detail['blog_names'] . '/';

										mysqli_query($maindb, "UPDATE cb_content_blog_names SET used_time='1' WHERE entry_id='$name_detail[entry_id]'");
									}
									else {
										// If insert query was not successfull
										$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $items->username . '/';
									}
								}
							}

							// IF FOUND IN GALLERIES
							else {
								$gals_detail = mysqli_fetch_assoc($galres);
								$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $gals_detail['gallery_name'] . '/';
							}

							if(empty($name_detail['blog_names']) || empty($gals_detail['gallery_name'])){

								$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $items->username . '/';
							}
						}
					}
					else {
						if ($select_aggregator == 1) {
							if (!empty($tracking_code)) {
								$gallery_click_link = $white_label_url . $items->username . '/?track=' . $tracking_code;
							}
							else {
								$gallery_click_link = $white_label_url . $items->username . '/';
							}
						}
						else if ($select_aggregator == 2) {
							switch($program_type){
							case '1':
								$gallery_click_link = $items->chat_room_url;
								break;

							case '2':
								$gallery_click_link = $items->chat_room_url_revshare;
								break;
							}
						}
					}

					// Check if hotlink
					$model_img_path = null;
					$model_img_path = $items->image_url_360x270;

					// Set gender
					switch($items->gender) {
					case 'f':
					case 'c':
					case 's':
						$class = 'user-female';
						break;

					case 'm':
						$class = 'user-male';
						break;
					}

					if (!empty($model_img_path)){

						// BUILD THE TABLE
						if ($get_content_file && strpos($content_file, '#url#')!==false && strpos($content_file, '#pic#')!==false){
							cb_build_div_gallery_custom($content_file, $gallery_click_link, $model_img_path, ucfirst($items->username), ucfirst($items->username), $class, $items->age, $items->seconds_online, $items->num_users, $following, $target);
						}
						else {
							// BUILD THE TABLE
							echo '<div class="col-xs-6 col-sm-4 col-md-6 col-lg-6" id="image-wrapper">' ."\n";
							echo '<a' . $following . ' href="' . $gallery_click_link . '" target="' . $target . '"><img id="image-index" src="' . $model_img_path . '" alt="' . ucfirst($items->username) . '"></a>' ."\n";
							echo '<div class="text-overlay">' ."\n";
							echo '<div class="row">' ."\n";
							echo '<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6" id="model-name">' ."\n";
							echo ucfirst($items->username) ."\n";
							echo '</div>' ."\n";
							echo '<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6" id="model-age">' ."\n";
							echo '<div id="model-age-body">' ."\n";
							echo '<span class="user-icon ' . $class . '">' . $items->age . '</span>' ."\n";
							echo '</div>' ."\n";
							echo '</div>' ."\n";
							echo '</div>' ."\n";
							echo '<div class="row">' ."\n";
							echo '<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12" id="model-view">' ."\n";
							echo '<span class="cam-icon"></span>' . $items->seconds_online . ' min - ' . $items->num_users . ' users' ."\n";
							echo '</div>' ."\n";
							echo '</div>' ."\n";
							echo '</div>' ."\n";
							echo '</div>' ."\n";
						}
					}
				}
			}
		}
	}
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

function cb_sidebar_featured_models_custom_theme($model_name, $category, $script_detail, $settings_detail, $follow)
{
	global $maindb;

	// Set affiliate data
	$white_label_url = $script_detail['white_label_url'];
	$affiliate_url = $script_detail['affiliate_url'];
	$select_aggregator = $script_detail['select_aggregator'];
	$enable_sub_directory = $script_detail['enable_sub_directory'];
	$sub_directory_folder = $script_detail['sub_directory_folder'];
	$tracking_code = $script_detail['tracking_code'];
	$program_type = $script_detail['program_type'];
	$hotlink_pics = $script_detail['hotlink_pics'];
	$gallery_folder = $script_detail['gallery_folder'];
	$related_models = $script_detail['related_models'];
	$current_url = $script_detail['current_url'];
	$display_auto_urls = $script_detail['display_auto_urls'];
	$auto_title_size = $script_detail['auto_title_size'];
	$select_theme = $script_detail['select_theme'];

	// Validate theme file
	$get_content_file = false;
	$content_file = file_get_contents(WPBD_PATH . "/theme/" . $select_theme . "/theme/gallery.html");
	if ($content_file && strlen($content_file) > 100){$get_content_file = true;}

	// If category is set
	if (!empty($category)){
	
		// Convert categories
		switch($category) {
		case 'female':
			$model_category = 'f';
			break;
		case 'male':
			$model_category = 'm';
			break;
		case 'couple':
			$model_category = 'c';
			break;
		case 'trans':
			$model_category = 's';
			break;
		}
	}
	else if ($settings_detail['display_filler_404'] == 1){

		// Convert categories
		switch($script_detail['not_found_category']) {
		case '1':
			$model_category = 'f';
			break;
		case '2':
			$model_category = 'm';
			break;
		case '3':
			$model_category = 'c';
			break;
		case '4':
			$model_category = 's';
			break;
		case '9':
			$model_category = '';
			break;
		}
	}

	// Set query
	if(!empty($model_name) && !empty($category)){
 		$query = "AND model_category='$category'";
	}
	else {
 		$query = "";
	}

	if ($follow == 1){
		$following = '';
	}
	else {
		$following = ' rel="nofollow"';
	}

	// Set target
	if ($related_models == 1) {
		$target = '_self';
	}
	else {
		$target = '_blank';
	}

	switch ($hotlink_pics){

	case '1':

		$i = 0;
		$x = 0;
		$j = 0;
		global $model_match;
		$model_match = array();
		$online_file = WPBD_PATH . '/data/online.xml';

		if (file_exists($online_file) && @filesize($online_file) > 1000) {

			$result = file_get_contents($online_file);

			// Parse XML file
			$xml = simplexml_load_string($result);
			$performers = $xml->resource;

			if (!empty($performers)){
				foreach($performers as $items){

					if(!empty($model_name) && $items->gender == $model_category && $items->username != $model_name){
						$i++;
					}
					else if(empty($model_name)){
						$i++;
					}

					if(!empty($model_name) && isset($items->username) && $items->username != $model_name && $items->gender == $model_category && $i < 9 || 
					$settings_detail['display_filler_404'] != 1 && empty($model_name) && isset($items->username) && $i < 9 || 
					$settings_detail['display_filler_404'] == 1 && !empty($model_category) && $items->gender == $model_category && empty($model_name) && isset($items->username) && $j < 8 || 
					$settings_detail['display_filler_404'] == 1 && empty($model_category) && empty($model_name) && isset($items->username) && $j < 8){

						$model_match[] = $items->username;

						$gallery_click_link = null;
						if ($related_models == 1) {

							$following = '';
							if ($display_auto_urls == 1) {

								$titleres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->username'");
								$title_detail = mysqli_fetch_array($titleres);

								// Mysql DB failsafe
								if (empty($title_detail['spinned_url']) || empty($title_detail['spinned_title'])) {
									$auto_title = cb_create_title($items->username, $maindb, $auto_title_size, $title_detail);
									$model_url = $auto_title['model_url'];
								}
								else {
									$model_url = $title_detail['spinned_url'];
								}

								$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $model_url . '/';
							}
							else {
								// SELECT FROM GALLERIES
								$galres = mysqli_query($maindb, "SELECT * FROM cb_galleries WHERE model_name='$items->username'");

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

									// IF FOUND 
									if ($nameres && mysqli_num_rows($nameres) > 0) {

										$name_detail = mysqli_fetch_assoc($nameres);
										if(strpos($name_detail['blog_names'], ':NAME:')!==false){
											$name_detail['blog_names'] = str_replace(':NAME:', "" . str_replace('_', '-', strtolower($items->username)), $name_detail['blog_names']);
										}

										// SELECT QUERY
										$contres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->username'");
										$model_detail = mysqli_fetch_array($contres);

										// Failsafe
										if ($contres && mysqli_num_rows($contres) > 0) {

											// UPDATE QUERY
											$insert = mysqli_query($maindb, "INSERT INTO cb_galleries (model_id, model_name, model_thumbnail, model_img_path, gallery_name, gallery_title, gallery_click_link, model_status, model_bio_chat_room_url, model_bio_chat_room_url_revshare) VALUES ('$model_detail[entry_id]', '$model_detail[model_name]', '$model_detail[model_thumbnail]', '$model_detail[model_img_path]', '$name_detail[blog_names]', '$name_detail[blog_titles]', '$model_detail[model_room_url]', '1', '$model_detail[model_bio_chat_room_url]', '$model_detail[model_bio_chat_room_url_revshare]')");
										}
										else {
											$insert = false;
										}

										if ($insert) {

											$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $name_detail['blog_names'] . '/';

											mysqli_query($maindb, "UPDATE cb_content_blog_names SET used_time='1' WHERE entry_id='$name_detail[entry_id]'");
										}
										else {
											// If insert query was not successfull
											$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $items->username . '/';
										}
									}
								}

								// IF FOUND IN GALLERIES
								else {
									$gals_detail = mysqli_fetch_assoc($galres);
									$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $gals_detail['gallery_name'] . '/';
								}

								if(empty($name_detail['blog_names']) || empty($gals_detail['gallery_name'])){

									$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $items->username . '/';
								}
							}
						}
						else {
							if ($select_aggregator == 1) {
								if (!empty($tracking_code)) {
									$gallery_click_link = $white_label_url . $items->username . '/?track=' . $tracking_code;
								}
								else {
									$gallery_click_link = $white_label_url . $items->username . '/';
								}
							}
							else if ($select_aggregator == 2) {
								switch($program_type){
								case '1':
									$gallery_click_link = $items->chat_room_url;
									break;

								case '2':
									$gallery_click_link = $items->chat_room_url_revshare;
									break;
								}
							}
						}

						// Check if hotlink
						$model_img_path = null;
						$model_img_path = $items->image_url_360x270;

						// Set gender
						switch($items->gender) {
						case 'f':
						case 'c':
						case 's':
							$class = 'user-female';
							break;

						case 'm':
							$class = 'user-male';
							break;
						}

						if (!empty($model_img_path)){

							// BUILD THE TABLE
							if ($get_content_file && strpos($content_file, '#url#')!==false && strpos($content_file, '#pic#')!==false){
								cb_build_div_gallery_custom($content_file, $gallery_click_link, $model_img_path, ucfirst($items->username), ucfirst($items->username), $class, $items->age, $items->seconds_online, $items->num_users, $following, $target);
							}
							else {
								// BUILD THE TABLE
								echo '<div class="col-xs-6 col-sm-4 col-md-6 col-lg-6" id="image-wrapper">' ."\n";
								echo '<a' . $following . ' href="' . $gallery_click_link . '" target="' . $target . '"><img id="image-index" src="' . $model_img_path . '" alt="' . ucfirst($items->username) . '"></a>' ."\n";
								echo '<div class="text-overlay">' ."\n";
								echo '<div class="row">' ."\n";
								echo '<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6" id="model-name">' ."\n";
								echo ucfirst($items->username) ."\n";
								echo '</div>' ."\n";
								echo '<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6" id="model-age">' ."\n";
								echo '<div id="model-age-body">' ."\n";
								echo '<span class="user-icon ' . $class . '">' . $items->age . '</span>' ."\n";
								echo '</div>' ."\n";
								echo '</div>' ."\n";
								echo '</div>' ."\n";
								echo '<div class="row">' ."\n";
								echo '<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12" id="model-view">' ."\n";
								echo '<span class="cam-icon"></span>' . $items->seconds_online . ' min - ' . $items->num_users . ' users' ."\n";
								echo '</div>' ."\n";
								echo '</div>' ."\n";
								echo '</div>' ."\n";
								echo '</div>' ."\n";
							}

							$j++;
						}
					}
				}
			}
		}

		break;

	case '0':

		$cntres = mysqli_query($maindb, "SELECT * FROM cb_online_models WHERE is_online='1' " . $query . " ORDER BY RAND() LIMIT 8");
		if ($cntres && mysqli_num_rows($cntres) > 7) {
			while ($model_detail = mysqli_fetch_array($cntres)) {

				$gallery_click_link = null;
				if ($select_aggregator == 1) {
					if (!empty($tracking_code)) {
						$gallery_click_link = $white_label_url . $model_detail['model_name'] . '/?track=' . $tracking_code;
					}
					else {
						$gallery_click_link = $white_label_url . $model_detail['model_name'] . '/';
					}
				}
				else if ($select_aggregator == 2) {
					switch($program_type){
					case '1':
						$gallery_click_link = $model_detail['model_bio_chat_room_url'];
						break;

					case '2':
						$gallery_click_link = $model_detail['model_bio_chat_room_url_revshare'];
						break;
					}
				}

				// Check if hotlink
				$model_img_path = null;
				if ($enable_sub_directory == 1) {
					$model_img_path = $sub_directory_folder . $model_detail['model_img_path'];
				}
				else {
					$model_img_path = $model_detail['model_img_path'];
				}

				// Set gender
				switch($model_detail['model_category']) {
				case 'female':
				case 'couple':
				case 'trans':
					$class = 'user-female';
					break;

				case 'male':
					$class = 'user-male';
					break;
				}

				if(!empty($model_img_path)){

					// BUILD THE TABLE
					if ($get_content_file && strpos($content_file, '#url#')!==false && strpos($content_file, '#pic#')!==false){
						cb_build_div_gallery_custom($content_file, $gallery_click_link, $model_img_path, ucfirst($model_detail['model_name']), ucfirst($model_detail['model_name']), $class, $model_detail['model_bio_age'], '', $model_detail['model_bio_num_followers'], $following, $target);
					}
					else {
						// BUILD THE TABLE
						echo '<div class="col-xs-6 col-sm-4 col-md-6 col-lg-6" id="image-wrapper">' ."\n";
						echo '<a' . $following . ' href="' . $gallery_click_link . '" target="' . $target . '"><img id="image-index" src="' . $model_img_path . '" alt="' . ucfirst($model_detail['model_name']) . '"></a>' ."\n";
						echo '<div class="text-overlay">' ."\n";
						echo '<div class="row">' ."\n";
						echo '<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6" id="model-name">' ."\n";
						echo ucfirst($model_detail['model_name']) ."\n";
						echo '</div>' ."\n";
						echo '<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6" id="model-age">' ."\n";
						echo '<div id="model-age-body">' ."\n";
						echo '<span class="user-icon ' . $class . '">' . $model_detail['model_bio_age'] . '</span>' ."\n";
						echo '</div>' ."\n";
						echo '</div>' ."\n";
						echo '</div>' ."\n";
						echo '<div class="row">' ."\n";
						echo '<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12" id="model-view">' ."\n";
						echo '<span class="cam-icon"></span>' . $model_detail['model_bio_num_followers'] . ' users' ."\n";
						echo '</div>' ."\n";
						echo '</div>' ."\n";
						echo '</div>' ."\n";
						echo '</div>' ."\n";
					}
				}
			}
		}
		else {
			$cntres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_status='1' " . $query . " ORDER BY RAND() LIMIT 8");
			while ($model_detail = mysqli_fetch_array($cntres)) {

				$gallery_click_link = null;
				if ($select_aggregator == 1) {
					if (!empty($tracking_code)) {
						$gallery_click_link = $white_label_url . $model_detail['model_name'] . '/?track=' . $tracking_code;
					}
					else {
						$gallery_click_link = $white_label_url . $model_detail['model_name'] . '/';
					}
				}
				else if ($select_aggregator == 2) {
					switch($program_type){
					case '1':
						$gallery_click_link = $model_detail['model_bio_chat_room_url'];
						break;

					case '2':
						$gallery_click_link = $model_detail['model_bio_chat_room_url_revshare'];
						break;
					}
				}

				// Check if hotlink
				$model_img_path = null;
				if ($enable_sub_directory == 1) {
					$model_img_path = $sub_directory_folder . $model_detail['model_img_path'];
				}
				else {
					$model_img_path = $model_detail['model_img_path'];
				}

				// Set gender
				switch($model_detail['model_category']) {
				case 'female':
				case 'couple':
				case 'trans':
					$class = 'user-female';
					break;

				case 'male':
					$class = 'user-male';
					break;
				}

				if(!empty($model_img_path)){

					// BUILD THE TABLE
					if ($get_content_file && strpos($content_file, '#url#')!==false && strpos($content_file, '#pic#')!==false){
						cb_build_div_gallery_custom($content_file, $gallery_click_link, $model_img_path, ucfirst($model_detail['model_name']), ucfirst($model_detail['model_name']), $class, $model_detail['model_bio_age'], '', $model_detail['model_bio_num_followers'], $following, $target);
					}
					else {
						// BUILD THE TABLE
						echo '<div class="col-xs-6 col-sm-4 col-md-6 col-lg-6" id="image-wrapper">' ."\n";
						echo '<a' . $following . ' href="' . $gallery_click_link . '" target="' . $target . '"><img id="image-index" src="' . $model_img_path . '" alt="' . ucfirst($model_detail['model_name']) . '"></a>' ."\n";
						echo '<div class="text-overlay">' ."\n";
						echo '<div class="row">' ."\n";
						echo '<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6" id="model-name">' ."\n";
						echo ucfirst($model_detail['model_name']) ."\n";
						echo '</div>' ."\n";
						echo '<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6" id="model-age">' ."\n";
						echo '<div id="model-age-body">' ."\n";
						echo '<span class="user-icon ' . $class . '">' . $model_detail['model_bio_age'] . '</span>' ."\n";
						echo '</div>' ."\n";
						echo '</div>' ."\n";
						echo '</div>' ."\n";
						echo '<div class="row">' ."\n";
						echo '<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12" id="model-view">' ."\n";
						echo '<span class="cam-icon"></span>' . $model_detail['model_bio_num_followers'] . ' users' ."\n";
						echo '</div>' ."\n";
						echo '</div>' ."\n";
						echo '</div>' ."\n";
						echo '</div>' ."\n";
					}
				}
			}
		}

		break;
	}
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

function cb_gallery_featured_models_tags_custom_theme($model_name, $max_thumbs, $script_detail, $settings_detail, $follow, $tag)
{
	global $maindb;

	// Set affiliate data
	$white_label_url = $script_detail['white_label_url'];
	$affiliate_url = $script_detail['affiliate_url'];
	$select_aggregator = $script_detail['select_aggregator'];
	$enable_sub_directory = $script_detail['enable_sub_directory'];
	$sub_directory_folder = $script_detail['sub_directory_folder'];
	$tracking_code = $script_detail['tracking_code'];
	$program_type = $script_detail['program_type'];
	$hotlink_pics = $script_detail['hotlink_pics'];
	$gallery_folder = $script_detail['gallery_folder'];
	$related_models = $script_detail['related_models'];
	$current_url = $script_detail['current_url'];
	$display_auto_urls = $script_detail['display_auto_urls'];
	$auto_title_size = $script_detail['auto_title_size'];
	$select_theme = $script_detail['select_theme'];

	// Validate theme file
	$get_content_file = false;
	$content_file = file_get_contents(WPBD_PATH . "/theme/" . $select_theme . "/theme/gallery.html");
	if ($content_file && strlen($content_file) > 100){$get_content_file = true;}

	$i = 0;
	$x = 0;
	global $model_match;

	if(count($model_match) > 0){
		$start = 9;
		$stop = $max_thumbs + 9;
	}
	else if(count($model_match) < 1){
		$start = 0;
		$stop = $max_thumbs + 1;
	}

	if ($follow == 1){
		$following = '';
	}
	else {
		$following = ' rel="nofollow"';
	}

	// Set target
	if ($related_models == 1) {
		$target = '_self';
	}
	else {
		$target = '_blank';
	}

	$online_file = WPBD_PATH . '/data/online.xml';

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$result = file_get_contents($online_file);

		// Parse XML file
		$xml = simplexml_load_string($result);
		$performers = $xml->resource;

		if (!empty($performers)){
			foreach($performers as $items){

				if(cb_validate_tags_gals($items->tags, $tag) && $items->username != $model_name){
					$i++;
				}

				if(isset($items->username) && cb_validate_tags_gals($items->tags, $tag) && $items->username != $model_name && $i >= $start && $i < $stop){

					$gallery_click_link = null;
					if ($related_models == 1) {

						$following = '';
						if ($display_auto_urls == 1) {

							$titleres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->username'");
							$title_detail = mysqli_fetch_array($titleres);

							// Mysql DB failsafe
							if (empty($title_detail['spinned_url']) || empty($title_detail['spinned_title'])) {
								$auto_title = cb_create_title($items->username, $maindb, $auto_title_size, $title_detail);
								$model_url = $auto_title['model_url'];
							}
							else {
								$model_url = $title_detail['spinned_url'];
							}

							$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $model_url . '/';
						}
						else {
							// SELECT FROM GALLERIES
							$galres = mysqli_query($maindb, "SELECT * FROM cb_galleries WHERE model_name='$items->username'");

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

								// IF FOUND 
								if ($nameres && mysqli_num_rows($nameres) > 0) {

									$name_detail = mysqli_fetch_assoc($nameres);
									if(strpos($name_detail['blog_names'], ':NAME:')!==false){
										$name_detail['blog_names'] = str_replace(':NAME:', "" . str_replace('_', '-', strtolower($items->username)), $name_detail['blog_names']);
									}

									// SELECT QUERY
									$contres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->username'");
									$model_detail = mysqli_fetch_array($contres);

									// Failsafe
									if ($contres && mysqli_num_rows($contres) > 0) {

										// UPDATE QUERY
										$insert = mysqli_query($maindb, "INSERT INTO cb_galleries (model_id, model_name, model_thumbnail, model_img_path, gallery_name, gallery_title, gallery_click_link, model_status, model_bio_chat_room_url, model_bio_chat_room_url_revshare) VALUES ('$model_detail[entry_id]', '$model_detail[model_name]', '$model_detail[model_thumbnail]', '$model_detail[model_img_path]', '$name_detail[blog_names]', '$name_detail[blog_titles]', '$model_detail[model_room_url]', '1', '$model_detail[model_bio_chat_room_url]', '$model_detail[model_bio_chat_room_url_revshare]')");
									}
									else {
										$insert = false;
									}

									if ($insert) {

										$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $name_detail['blog_names'] . '/';

										mysqli_query($maindb, "UPDATE cb_content_blog_names SET used_time='1' WHERE entry_id='$name_detail[entry_id]'");
									}
									else {
										// If insert query was not successfull
										$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $items->username . '/';
									}
								}
							}

							// IF FOUND IN GALLERIES
							else {
								$gals_detail = mysqli_fetch_assoc($galres);
								$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $gals_detail['gallery_name'] . '/';
							}

							if(empty($name_detail['blog_names']) || empty($gals_detail['gallery_name'])){

								$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $items->username . '/';
							}
						}
					}
					else {
						if ($select_aggregator == 1) {
							if (!empty($tracking_code)) {
								$gallery_click_link = $white_label_url . $items->username . '/?track=' . $tracking_code;
							}
							else {
								$gallery_click_link = $white_label_url . $items->username . '/';
							}
						}
						else if ($select_aggregator == 2) {
							switch($program_type){
							case '1':
								$gallery_click_link = $items->chat_room_url;
								break;

							case '2':
								$gallery_click_link = $items->chat_room_url_revshare;
								break;
							}
						}
					}

					// Check if hotlink
					$model_img_path = null;
					$model_img_path = $items->image_url_360x270;

					// Set gender
					switch($items->gender) {
					case 'f':
					case 'c':
					case 's':
						$class = 'user-female';
						break;

					case 'm':
						$class = 'user-male';
						break;
					}

					if (!empty($model_img_path)){

						// BUILD THE TABLE
						if ($get_content_file && strpos($content_file, '#url#')!==false && strpos($content_file, '#pic#')!==false){
							cb_build_div_gallery_custom($content_file, $gallery_click_link, $model_img_path, ucfirst($items->username), ucfirst($items->username), $class, $items->age, $items->seconds_online, $items->num_users, $following, $target);
						}
						else {
							// BUILD THE TABLE
							echo '<div class="col-xxs-12 col-xs-6 col-sm-3 col-md-2 col-lg-1" id="image-wrapper">' ."\n";
							echo '<a' . $following . ' href="' . $gallery_click_link . '" target="' . $target . '"><img id="image-index" src="' . $model_img_path . '" alt="' . ucfirst($items->username) . '"></a>' ."\n";
							echo '<div class="text-overlay">' ."\n";
							echo '<div class="row">' ."\n";
							echo '<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6" id="model-name">' ."\n";
							echo ucfirst($items->username) ."\n";
							echo '</div>' ."\n";
							echo '<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6" id="model-age">' ."\n";
							echo '<div id="model-age-body">' ."\n";
							echo '<span class="user-icon ' . $class . '">' . $items->age . '</span>' ."\n";
							echo '</div>' ."\n";
							echo '</div>' ."\n";
							echo '</div>' ."\n";
							echo '<div class="row">' ."\n";
							echo '<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12" id="model-view">' ."\n";
							echo '<span class="cam-icon"></span>' . $items->seconds_online . ' min - ' . $items->num_users . ' users' ."\n";
							echo '</div>' ."\n";
							echo '</div>' ."\n";
							echo '</div>' ."\n";
							echo '</div>' ."\n";
						}
					}
				}
			}
		}
	}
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

function cb_gallery_featured_models_custom_theme($model_name, $category, $max_thumbs, $script_detail, $settings_detail, $follow)
{
	global $maindb;

	// Set affiliate data
	$white_label_url = $script_detail['white_label_url'];
	$affiliate_url = $script_detail['affiliate_url'];
	$select_aggregator = $script_detail['select_aggregator'];
	$enable_sub_directory = $script_detail['enable_sub_directory'];
	$sub_directory_folder = $script_detail['sub_directory_folder'];
	$tracking_code = $script_detail['tracking_code'];
	$program_type = $script_detail['program_type'];
	$hotlink_pics = $script_detail['hotlink_pics'];
	$gallery_folder = $script_detail['gallery_folder'];
	$related_models = $script_detail['related_models'];
	$current_url = $script_detail['current_url'];
	$display_auto_urls = $script_detail['display_auto_urls'];
	$auto_title_size = $script_detail['auto_title_size'];
	$select_theme = $script_detail['select_theme'];

	// Validate theme file
	$get_content_file = false;
	$content_file = file_get_contents(WPBD_PATH . "/theme/" . $select_theme . "/theme/gallery.html");
	if ($content_file && strlen($content_file) > 100){$get_content_file = true;}

	// If category is set
	if (!empty($category)){
	
		// Convert categories
		switch($category) {
		case 'female':
			$model_category = 'f';
			break;
		case 'male':
			$model_category = 'm';
			break;
		case 'couple':
			$model_category = 'c';
			break;
		case 'trans':
			$model_category = 's';
			break;
		}
	}
	else if ($settings_detail['display_filler_404'] == 1){

		// Convert categories
		switch($script_detail['not_found_category']) {
		case '1':
			$model_category = 'f';
			break;
		case '2':
			$model_category = 'm';
			break;
		case '3':
			$model_category = 'c';
			break;
		case '4':
			$model_category = 's';
			break;
		case '9':
			$model_category = '';
			break;
		}
	}

	// Set query
	if(!empty($model_name) && !empty($category)){
 		$query = "AND model_category='$category'";
	}
	else {
 		$query = "";
	}

	if ($follow == 1){
		$following = '';
	}
	else {
		$following = ' rel="nofollow"';
	}

	// Set target
	if ($related_models == 1) {
		$target = '_self';
	}
	else {
		$target = '_blank';
	}

	switch ($hotlink_pics){

	case '1':

		$i = 0;
		$x = 0;
		global $model_match;

		if(count($model_match) > 0){
			$start = 9;
			$stop = $max_thumbs + 9;
		}
		else if(count($model_match) < 1){
			$start = 0;
			$stop = $max_thumbs + 1;
		}

		$online_file = WPBD_PATH . '/data/online.xml';

		if (file_exists($online_file) && @filesize($online_file) > 1000) {

			$result = file_get_contents($online_file);

			// Parse XML file
			$xml = simplexml_load_string($result);
			$performers = $xml->resource;

			if (!empty($performers)){
				foreach($performers as $items){

					if(!empty($model_name) && $items->gender == $model_category && $items->username != $model_name){
						$i++;
					}
					else if(empty($model_name) && !empty($model_category) && $items->gender == $model_category){
						$i++;
					}
					else if(empty($model_name) && empty($model_category)){
						$i++;
					}

					if(!empty($model_category) && !empty($model_name) && isset($items->username) && $items->username != $model_name && $items->gender == $model_category && !in_array($items->username, $array_model) && $i >= $start && $i < $stop ||
					empty($model_category) && isset($items->username) && $items->username != $model_name && !in_array($items->username, $array_model) && $i >= $start && $i < $stop ||
					!empty($model_category) && empty($model_name) && $items->gender == $model_category && !in_array($items->username, $array_model) && $i >= $start && $i < $stop){

						$gallery_click_link = null;
						if ($related_models == 1) {

							$following = '';
							if ($display_auto_urls == 1) {

								$titleres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->username'");
								$title_detail = mysqli_fetch_array($titleres);

								// Mysql DB failsafe
								if (empty($title_detail['spinned_url']) || empty($title_detail['spinned_title'])) {
									$auto_title = cb_create_title($items->username, $maindb, $auto_title_size, $title_detail);
									$model_url = $auto_title['model_url'];
								}
								else {
									$model_url = $title_detail['spinned_url'];
								}

								$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $model_url . '/';
							}
							else {
								// SELECT FROM GALLERIES
								$galres = mysqli_query($maindb, "SELECT * FROM cb_galleries WHERE model_name='$items->username'");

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

									// IF FOUND 
									if ($nameres && mysqli_num_rows($nameres) > 0) {

										$name_detail = mysqli_fetch_assoc($nameres);
										if(strpos($name_detail['blog_names'], ':NAME:')!==false){
											$name_detail['blog_names'] = str_replace(':NAME:', "" . str_replace('_', '-', strtolower($items->username)), $name_detail['blog_names']);
										}

										// SELECT QUERY
										$contres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->username'");
										$model_detail = mysqli_fetch_array($contres);

										// Failsafe
										if ($contres && mysqli_num_rows($contres) > 0) {

											// UPDATE QUERY
											$insert = mysqli_query($maindb, "INSERT INTO cb_galleries (model_id, model_name, model_thumbnail, model_img_path, gallery_name, gallery_title, gallery_click_link, model_status, model_bio_chat_room_url, model_bio_chat_room_url_revshare) VALUES ('$model_detail[entry_id]', '$model_detail[model_name]', '$model_detail[model_thumbnail]', '$model_detail[model_img_path]', '$name_detail[blog_names]', '$name_detail[blog_titles]', '$model_detail[model_room_url]', '1', '$model_detail[model_bio_chat_room_url]', '$model_detail[model_bio_chat_room_url_revshare]')");
										}
										else {
											$insert = false;
										}

										if ($insert) {

											$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $name_detail['blog_names'] . '/';

											mysqli_query($maindb, "UPDATE cb_content_blog_names SET used_time='1' WHERE entry_id='$name_detail[entry_id]'");
										}
										else {
											// If insert query was not successfull
											$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $items->username . '/';
										}
									}
								}

								// IF FOUND IN GALLERIES
								else {
									$gals_detail = mysqli_fetch_assoc($galres);
									$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $gals_detail['gallery_name'] . '/';
								}

								if(empty($name_detail['blog_names']) || empty($gals_detail['gallery_name'])){

									$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $items->username . '/';
								}
							}
						}
						else {
							if ($select_aggregator == 1) {
								if (!empty($tracking_code)) {
									$gallery_click_link = $white_label_url . $items->username . '/?track=' . $tracking_code;
								}
								else {
									$gallery_click_link = $white_label_url . $items->username . '/';
								}
							}
							else if ($select_aggregator == 2) {
								switch($program_type){
								case '1':
									$gallery_click_link = $items->chat_room_url;
									break;

								case '2':
									$gallery_click_link = $items->chat_room_url_revshare;
									break;
								}
							}
						}

						// Check if hotlink
						$model_img_path = null;
						$model_img_path = $items->image_url_360x270;

						// Set gender
						switch($items->gender) {
						case 'f':
						case 'c':
						case 's':
							$class = 'user-female';
							break;

						case 'm':
							$class = 'user-male';
							break;
						}

						if(!empty($model_img_path)){

							// BUILD THE TABLE
							if ($get_content_file && strpos($content_file, '#url#')!==false && strpos($content_file, '#pic#')!==false){
								cb_build_div_gallery_custom($content_file, $gallery_click_link, $model_img_path, ucfirst($items->username), ucfirst($items->username), $class, $items->age, $items->seconds_online, $items->num_users, $following, $target);
							}
							else {

								// BUILD THE TABLE
								echo '<div class="col-xxs-12 col-xs-6 col-sm-3 col-md-2 col-lg-1" id="image-wrapper">' ."\n";
								echo '<a' . $following . ' href="' . $gallery_click_link . '" target="' . $target . '"><img id="image-index" src="' . $model_img_path . '" alt="' . ucfirst($items->username) . '"></a>' ."\n";
								echo '<div class="text-overlay">' ."\n";
								echo '<div class="row">' ."\n";
								echo '<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6" id="model-name">' ."\n";
								echo ucfirst($items->username) ."\n";
								echo '</div>' ."\n";
								echo '<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6" id="model-age">' ."\n";
								echo '<div id="model-age-body">' ."\n";
								echo '<span class="user-icon ' . $class . '">' . $items->age . '</span>' ."\n";
								echo '</div>' ."\n";
								echo '</div>' ."\n";
								echo '</div>' ."\n";
								echo '<div class="row">' ."\n";
								echo '<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12" id="model-view">' ."\n";
								echo '<span class="cam-icon"></span>' . $items->seconds_online . ' m - ' . $items->num_users . ' users' ."\n";
								echo '</div>' ."\n";
								echo '</div>' ."\n";
								echo '</div>' ."\n";
								echo '</div>' ."\n";
							}
						}
					}
				}
			}
		}

		break;

	case '0':

		$cntres = mysqli_query($maindb, "SELECT * FROM cb_online_models WHERE is_online='1' " . $query . " ORDER BY RAND() LIMIT $max_thumbs");
		if ($cntres && mysqli_num_rows($cntres) > 7) {
			while ($model_detail = mysqli_fetch_array($cntres)) {

				$gallery_click_link = null;
				if ($select_aggregator == 1) {
					if (!empty($tracking_code)) {
						$gallery_click_link = $white_label_url . $model_detail['model_name'] . '/?track=' . $tracking_code;
					}
					else {
						$gallery_click_link = $white_label_url . $model_detail['model_name'] . '/';
					}
				}
				else if ($select_aggregator == 2) {
					switch($program_type){
					case '1':
						$gallery_click_link = $model_detail['model_bio_chat_room_url'];
						break;

					case '2':
						$gallery_click_link = $model_detail['model_bio_chat_room_url_revshare'];
						break;
					}
				}

				// Check if subdir
				$model_img_path = null;
				if ($enable_sub_directory == 1) {
					$model_img_path = $sub_directory_folder . $model_detail['model_img_path'];
				}
				else {
					$model_img_path = $model_detail['model_img_path'];
				}

				// Set gender
				switch($model_detail['model_category']) {
				case 'female':
				case 'couple':
				case 'trans':
					$class = 'user-female';
					break;

				case 'male':
					$class = 'user-male';
					break;
				}

				if(!empty($model_img_path)){

					// BUILD THE TABLE
					if ($get_content_file && strpos($content_file, '#url#')!==false && strpos($content_file, '#pic#')!==false){
						cb_build_div_gallery_custom($content_file, $gallery_click_link, $model_img_path, ucfirst($model_detail['model_name']), ucfirst($model_detail['model_name']), $class, $model_detail['model_bio_age'], '', $model_detail['model_bio_num_followers'], $following, $target);
					}
					else {
						// BUILD THE TABLE
						echo '<div class="col-xxs-12 col-xs-6 col-sm-3 col-md-2 col-lg-1" id="image-wrapper">' ."\n";
						echo '<a' . $following . ' href="' . $gallery_click_link . '" target="' . $target . '"><img id="image-index" src="' . $model_img_path . '" alt="' . ucfirst($model_detail['model_name']) . '"></a>' ."\n";
						echo '<div class="text-overlay">' ."\n";
						echo '<div class="row">' ."\n";
						echo '<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6" id="model-name">' ."\n";
						echo ucfirst($model_detail['model_name']) ."\n";
						echo '</div>' ."\n";
						echo '<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6" id="model-age">' ."\n";
						echo '<div id="model-age-body">' ."\n";
						echo '<span class="user-icon ' . $class . '">' . $model_detail['model_bio_age'] . '</span>' ."\n";
						echo '</div>' ."\n";
						echo '</div>' ."\n";
						echo '</div>' ."\n";
						echo '<div class="row">' ."\n";
						echo '<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12" id="model-view">' ."\n";
						echo '<span class="cam-icon"></span>' . $model_detail['model_bio_num_followers'] . ' users' ."\n";
						echo '</div>' ."\n";
						echo '</div>' ."\n";
						echo '</div>' ."\n";
						echo '</div>' ."\n";
					}
				}
			}
		}
		else {
			$cntres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_status='1' " . $query . " ORDER BY RAND() LIMIT $max_thumbs");
			while ($model_detail = mysqli_fetch_array($cntres)) {

				$gallery_click_link = null;
				if ($select_aggregator == 1) {
					if (!empty($tracking_code)) {
						$gallery_click_link = $white_label_url . $model_detail['model_name'] . '/?track=' . $tracking_code;
					}
					else {
						$gallery_click_link = $white_label_url . $model_detail['model_name'] . '/';
					}
				}
				else if ($select_aggregator == 2) {
					switch($program_type){
					case '1':
						$gallery_click_link = $model_detail['model_bio_chat_room_url'];
						break;

					case '2':
						$gallery_click_link = $model_detail['model_bio_chat_room_url_revshare'];
						break;
					}
				}

				// Check if subdir
				$model_img_path = null;
				if ($enable_sub_directory == 1) {
					$model_img_path = $sub_directory_folder . $model_detail['model_img_path'];
				}
				else {
					$model_img_path = $model_detail['model_img_path'];
				}

				// Set gender
				switch($model_detail['model_category']) {
				case 'female':
				case 'couple':
				case 'trans':
					$class = 'user-female';
					break;

				case 'male':
					$class = 'user-male';
					break;
				}

				if(!empty($model_img_path)){

					// BUILD THE TABLE
					if ($get_content_file && strpos($content_file, '#url#')!==false && strpos($content_file, '#pic#')!==false){
						cb_build_div_gallery_custom($content_file, $gallery_click_link, $model_img_path, ucfirst($model_detail['model_name']), ucfirst($model_detail['model_name']), $class, $model_detail['model_bio_age'], '', $model_detail['model_bio_num_followers'], $following, $target);
					}
					else {
						// BUILD THE TABLE
						echo '<div class="col-xxs-12 col-xs-6 col-sm-3 col-md-2 col-lg-1" id="image-wrapper">' ."\n";
						echo '<a' . $following . ' href="' . $gallery_click_link . '" target="' . $target . '"><img id="image-index" src="' . $model_img_path . '" alt="' . ucfirst($model_detail['model_name']) . '"></a>' ."\n";
						echo '<div class="text-overlay">' ."\n";
						echo '<div class="row">' ."\n";
						echo '<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6" id="model-name">' ."\n";
						echo ucfirst($model_detail['model_name']) ."\n";
						echo '</div>' ."\n";
						echo '<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6" id="model-age">' ."\n";
						echo '<div id="model-age-body">' ."\n";
						echo '<span class="user-icon ' . $class . '">' . $model_detail['model_bio_age'] . '</span>' ."\n";
						echo '</div>' ."\n";
						echo '</div>' ."\n";
						echo '</div>' ."\n";
						echo '<div class="row">' ."\n";
						echo '<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12" id="model-view">' ."\n";
						echo '<span class="cam-icon"></span>' . $model_detail['model_bio_num_followers'] . ' users' ."\n";
						echo '</div>' ."\n";
						echo '</div>' ."\n";
						echo '</div>' ."\n";
						echo '</div>' ."\n";
					}
				}
			}
		}

		break;
	}
}

?>