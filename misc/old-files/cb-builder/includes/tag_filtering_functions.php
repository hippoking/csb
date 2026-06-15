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

function cb_build_div_index_filter_tags($content, $url, $img, $name, $alt, $age, $online, $users, $orientation, $follow, $targets) 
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
	$content = str_replace("#follow#", $follow, $content);
	$content = str_replace("#target#", $targets, $content);

	echo $content . "\n";
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_gallery_featured_models_tags($model_name, $max_thumbs, $script_detail, $settings_detail, $follow, $tag, $cam_site)
{
	switch($cam_site) {

	// Chaturbate
	case '1':
		cb_gallery_featured_models_tags_cb($model_name, $max_thumbs, $script_detail, $settings_detail, $follow, $tag);
		break;

	// LiveJasmin
	case '3':
	case '10':
	case '11':
	case '12':
	case '13':
		cb_gallery_featured_models_tags_lj($model_name, $max_thumbs, $script_detail, $settings_detail, $follow, $tag);
		break;	

	// Streamate
	case '5':
	case '8':
	case '9':
		cb_gallery_featured_models_tags_sm($model_name, $max_thumbs, $script_detail, $settings_detail, $follow, $tag);
		break;	
	}

	return $counts;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_sidebar_featured_models_tags($model_name, $script_detail, $settings_detail, $follow, $tag, $cam_site)
{
	switch($cam_site) {

	// Chaturbate
	case '1':
		cb_sidebar_featured_models_tags_cb($model_name, $script_detail, $settings_detail, $follow, $tag);
		break;

	// LiveJasmin
	case '3':
	case '10':
	case '11':
	case '12':
	case '13':
		cb_sidebar_featured_models_tags_lj($model_name, $script_detail, $settings_detail, $follow, $tag);
		break;	

	// Streamate
	case '5':
	case '8':
	case '9':
		cb_sidebar_featured_models_tags_sm($model_name, $script_detail, $settings_detail, $follow, $tag);
		break;	
	}

	return $counts;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_gallery_featured_models_tags_cb($model_name, $max_thumbs, $script_detail, $settings_detail, $follow, $tag)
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
	$thumb_size = $settings_detail['index_thumbs_size'];
	$select_theme = $script_detail['select_theme'];

	// Validate theme file
	$get_content_file = false;
	$content_file = file_get_contents(WPBD_PATH . "/theme/" . $select_theme . "/theme/gallery.html");
	if ($content_file && strlen($content_file) > 100){$get_content_file = true;}

	// Set thumb size
	if ($thumb_size == 2){
		$content_file = str_replace('col-sm-3 col-md-2 col-lg-1', 'col-sm-4 col-md-3 col-lg-2', $content_file);
	}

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

				if(cb_validate_tag_filtering_cb($items->tags, $tag) && $items->username != $model_name){
					$i++;
				}

				if(isset($items->username) && cb_validate_tag_filtering_cb($items->tags, $tag) && $items->username != $model_name && $i >= $start && $i < $stop){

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
							cb_build_div_index_filter_tags($content_file, $gallery_click_link, $model_img_path, ucfirst($items->username), $image_alt, $items->age, $items->seconds_online, $items->num_users, $model_orientation, $following, $target);
						}
					}
				}
			}
		}
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_sidebar_featured_models_tags_cb($model_name, $script_detail, $settings_detail, $follow, $tag)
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
	$thumb_size = $settings_detail['index_thumbs_size'];
	$select_theme = $script_detail['select_theme'];

	// Validate theme file
	$get_content_file = false;
	$content_file = file_get_contents(WPBD_PATH . "/theme/" . $select_theme . "/theme/sidebar.html");
	if ($content_file && strlen($content_file) > 100){$get_content_file = true;}

	// Set thumb size
	if ($thumb_size == 2){
		$content_file = str_replace('col-sm-3 col-md-2 col-lg-1', 'col-sm-4 col-md-3 col-lg-2', $content_file);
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

				if(cb_validate_tag_filtering_cb($items->tags, $tag) && $items->username != $model_name){
					$i++;
				}

				if(isset($items->username) && cb_validate_tag_filtering_cb($items->tags, $tag) && $items->username != $model_name && $i < 9){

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
							cb_build_div_index_filter_tags($content_file, $gallery_click_link, $model_img_path, ucfirst($items->username), $image_alt, $items->age, $items->seconds_online, $items->num_users, $model_orientation, $following, $target);
						}
					}
				}
			}
		}
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_gallery_featured_models_tags_lj($model_name, $max_thumbs, $script_detail, $settings_detail, $follow, $tag)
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
	$thumb_size = $settings_detail['index_thumbs_size'];

	// Validate theme file
	$get_content_file = false;
	$content_file = file_get_contents(WPBD_PATH . "/theme/" . $select_theme . "/theme/gallery.html");
	if ($content_file && strlen($content_file) > 100){$get_content_file = true;}

	// Set thumb size
	if ($thumb_size == 2){
		$content_file = str_replace('col-sm-3 col-md-2 col-lg-1', 'col-sm-4 col-md-3 col-lg-2', $content_file);
	}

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
		$performers = $xml->data->models->model;

		if (!empty($performers)){

			foreach($performers as $items){

				// Check banned countries
 				$check_banned_countries = cb_check_banned_countries($items, 'bannedCountries', 'bannedCountry', $country_code, $country_region);

				if(cb_validate_tag_filtering_lj($items->details->willingnesses, $tag) && $items->performerId != $model_name && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries){
					$i++;
				}

				if(isset($items->performerId) && cb_validate_tag_filtering_lj($items->details->willingnesses, $tag) && $items->performerId != $model_name && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries && $i >= $start && $i < $stop){

					$gallery_click_link = null;
					if ($related_models == 1) {

						$following = '';
						if ($display_auto_urls == 1) {

							$titleres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->performerId'");
							$title_detail = mysqli_fetch_array($titleres);

							// Mysql DB failsafe
							if (empty($title_detail['spinned_url']) || empty($title_detail['spinned_title'])) {
								$auto_title = cb_create_title($items->performerId, $maindb, $auto_title_size, $title_detail);
								$model_url = $auto_title['model_url'];
							}
							else {
								$model_url = $title_detail['spinned_url'];
							}

							$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $model_url . '/';
						}
						else {
							// SELECT FROM GALLERIES
							$galres = mysqli_query($maindb, "SELECT * FROM cb_galleries WHERE model_name='$items->performerId'");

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

								// IF FOUND 
								if ($nameres && mysqli_num_rows($nameres) > 0) {

									$name_detail = mysqli_fetch_assoc($nameres);
									if(strpos($name_detail['blog_names'], ':NAME:')!==false){
										$name_detail['blog_names'] = str_replace(':NAME:', "" . str_replace('_', '-', strtolower($items->performerId)), $name_detail['blog_names']);
									}

									// SELECT QUERY
									$contres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->performerId'");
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
										$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $items->performerId . '/';
									}
								}
							}

							// IF FOUND IN GALLERIES
							else {
								$gals_detail = mysqli_fetch_assoc($galres);
								$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $gals_detail['gallery_name'] . '/';
							}

							if(empty($name_detail['blog_names']) || empty($gals_detail['gallery_name'])){

								$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $items->performerId . '/';
							}
						}
					}
					else {
						if ($select_aggregator == 1) {
							$gallery_click_link = $white_label_url . 'chat/' . $items->performerId;
						}
						else if ($select_aggregator == 2) {
							switch($program_type){
							case '1':
								$gallery_click_link = 'http://jmp.awempire.com/?siteId=cmb&categoryName=&pageName=freechat&performerName=' . $items->performerId . '&prm[psid]=' . $affiliate_url . '&prm[pstool]=205_1&prm[psprogram]=pps&prm[campaign_id]=&subAffId={SUBAFFID}';
								break;

							case '2':
								$gallery_click_link = 'http://jmp.awempire.com/?siteId=cmb&categoryName=&pageName=freechat&performerName=' . $items->performerId . '&prm[psid]=' . $affiliate_url . '&prm[pstool]=205_1&prm[psprogram]=revs&prm[campaign_id]=&subAffId={SUBAFFID}';
								break;
							}

							// Use HTTPS
							if ($script_detail['use_https'] == 1) {
								$gallery_click_link = str_replace('http:', 'https:', $gallery_click_link);
							}
						}
					}

					// Check if hotlink
					$model_img_path = null;
					$model_img_path = $items->profilePictureUrl->size320x240;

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
							cb_build_div_index_filter_tags($content_file, $gallery_click_link, $model_img_path, ucfirst($items->performerId), $image_alt, $items->persons->person->age, '', ucfirst($items->persons->person->sexualPreference), $model_orientation, $following, $target);
						}
					}
				}
			}
		}
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_sidebar_featured_models_tags_lj($model_name, $script_detail, $settings_detail, $follow, $tag)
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
	$thumb_size = $settings_detail['index_thumbs_size'];


	// Validate theme file
	$get_content_file = false;
	$content_file = file_get_contents(WPBD_PATH . "/theme/" . $select_theme . "/theme/sidebar.html");
	if ($content_file && strlen($content_file) > 100){$get_content_file = true;}

	// Set thumb size
	if ($thumb_size == 2){
		$content_file = str_replace('col-sm-3 col-md-2 col-lg-1', 'col-sm-4 col-md-3 col-lg-2', $content_file);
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

	$i = 0;
	$x = 0;

	global $model_match;
	$model_match = array();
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

				if(cb_validate_tag_filtering_lj($items->details->willingnesses, $tag) && $items->performerId != $model_name && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries){
					$i++;
				}

				if(isset($items->performerId) && cb_validate_tag_filtering_lj($items->details->willingnesses, $tag) && $items->performerId != $model_name && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries && $i < 9){

					$gallery_click_link = null;
					if ($related_models == 1) {

						$following = '';
						if ($display_auto_urls == 1) {

							$titleres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->performerId'");
							$title_detail = mysqli_fetch_array($titleres);

							// Mysql DB failsafe
							if (empty($title_detail['spinned_url']) || empty($title_detail['spinned_title'])) {
								$auto_title = cb_create_title($items->performerId, $maindb, $auto_title_size, $title_detail);
								$model_url = $auto_title['model_url'];
							}
							else {
								$model_url = $title_detail['spinned_url'];
							}

							$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $model_url . '/';
						}
						else {
							// SELECT FROM GALLERIES
							$galres = mysqli_query($maindb, "SELECT * FROM cb_galleries WHERE model_name='$items->performerId'");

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

								// IF FOUND 
								if ($nameres && mysqli_num_rows($nameres) > 0) {

									$name_detail = mysqli_fetch_assoc($nameres);
									if(strpos($name_detail['blog_names'], ':NAME:')!==false){
										$name_detail['blog_names'] = str_replace(':NAME:', "" . str_replace('_', '-', strtolower($items->performerId)), $name_detail['blog_names']);
									}

									// SELECT QUERY
									$contres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->performerId'");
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
										$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $items->performerId . '/';
									}
								}
							}

							// IF FOUND IN GALLERIES
							else {
								$gals_detail = mysqli_fetch_assoc($galres);
								$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $gals_detail['gallery_name'] . '/';
							}

							if(empty($name_detail['blog_names']) || empty($gals_detail['gallery_name'])){

								$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $items->performerId . '/';
							}
						}
					}
					else {
						if ($select_aggregator == 1) {
							$gallery_click_link = $white_label_url . 'chat/' . $items->performerId;
						}
						else if ($select_aggregator == 2) {
							switch($program_type){
							case '1':
								$gallery_click_link = 'http://jmp.awempire.com/?siteId=cmb&categoryName=&pageName=freechat&performerName=' . $items->performerId . '&prm[psid]=' . $affiliate_url . '&prm[pstool]=205_1&prm[psprogram]=pps&prm[campaign_id]=&subAffId={SUBAFFID}';
								break;

							case '2':
								$gallery_click_link = 'http://jmp.awempire.com/?siteId=cmb&categoryName=&pageName=freechat&performerName=' . $items->performerId . '&prm[psid]=' . $affiliate_url . '&prm[pstool]=205_1&prm[psprogram]=revs&prm[campaign_id]=&subAffId={SUBAFFID}';
								break;
							}

							// Use HTTPS
							if ($script_detail['use_https'] == 1) {
								$gallery_click_link = str_replace('http:', 'https:', $gallery_click_link);
							}
						}
					}

					// Check if hotlink
					$model_img_path = null;
					$model_img_path = $items->profilePictureUrl->size320x240;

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
							cb_build_div_index_filter_tags($content_file, $gallery_click_link, $model_img_path, ucfirst($items->performerId), $image_alt, $items->persons->person->age, '', ucfirst($items->persons->person->sexualPreference), $model_orientation, $following, $target);
						}
					}
				}
			}
		}
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_gallery_featured_models_tags_sm($model_name, $max_thumbs, $script_detail, $settings_detail, $follow, $tag)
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
	$thumb_size = $settings_detail['index_thumbs_size'];

	// Validate theme file
	$get_content_file = false;
	$content_file = file_get_contents(WPBD_PATH . "/theme/" . $select_theme . "/theme/gallery.html");
	if ($content_file && strlen($content_file) > 100){$get_content_file = true;}

	// Set thumb size
	if ($thumb_size == 2){
		$content_file = str_replace('col-sm-3 col-md-2 col-lg-1', 'col-sm-4 col-md-3 col-lg-2', $content_file);
	}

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
		$data = $xml->AvailablePerformers;
		$performers = $data->Performer;

		if (isset($performers['Name'])){

				foreach($performers as $items){

					if(cb_validate_tag_filtering_sm($items['Fetishes'], $tag) && !empty($items->Media->Pic->Full['Src']) && $items['Name'] != $model_name){
						$i++;
					}

					if(isset($items['Name']) && !empty($items->Media->Pic->Full['Src']) && cb_validate_tag_filtering_sm($items['Fetishes'], $tag) && $items['Name'] != $model_name && $i >= $start && $i < $stop){

					$gallery_click_link = null;
					if ($related_models == 1) {

						$following = '';
						if ($display_auto_urls == 1) {

							$titleres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items[Name]'");
							$title_detail = mysqli_fetch_array($titleres);

							// Mysql DB failsafe
							if (empty($title_detail['spinned_url']) || empty($title_detail['spinned_title'])) {
								$auto_title = cb_create_title($items['Name'], $maindb, $auto_title_size, $title_detail);
								$model_url = $auto_title['model_url'];
							}
							else {
								$model_url = $title_detail['spinned_url'];
							}

							$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $model_url . '/';
						}
						else {
							// SELECT FROM GALLERIES
							$galres = mysqli_query($maindb, "SELECT * FROM cb_galleries WHERE model_name='$items[Name]'");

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

								// IF FOUND 
								if ($nameres && mysqli_num_rows($nameres) > 0) {

									$name_detail = mysqli_fetch_assoc($nameres);
									if(strpos($name_detail['blog_names'], ':NAME:')!==false){
										$name_detail['blog_names'] = str_replace(':NAME:', "" . str_replace('_', '-', strtolower($items['Name'])), $name_detail['blog_names']);
									}

									// SELECT QUERY
									$contres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items[Name]'");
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
										$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $items['Name'] . '/';
									}
								}
							}

							// IF FOUND IN GALLERIES
							else {
								$gals_detail = mysqli_fetch_assoc($galres);
								$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $gals_detail['gallery_name'] . '/';
							}

							if(empty($name_detail['blog_names']) || empty($gals_detail['gallery_name'])){

								$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $items['Name'] . '/';
							}
						}
					}
					else {
						if ($select_aggregator == 1) {

							$gallery_click_link = $white_label_url  . 'cam/' .  $items['Name'] . '/';
						}
						else if ($select_aggregator == 2) {

							$gallery_click_link = 'http://www.streamate.com/cam/' . $items['Name'] . '/' . '?AFNO=' . $affiliate_url . '&UHNSMTY=303';

							// Use HTTPS
							if ($script_detail['use_https'] == 1) {
								$gallery_click_link = str_replace('http:', 'https:', $gallery_click_link);
							}
						}
					}

					// Check if hotlink
					$model_img_path = null;
					$model_img_path = $items->Media->Pic->Full['Src'];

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
							cb_build_div_index_filter_tags($content_file, $gallery_click_link, $model_img_path, ucfirst($items['Name']), $image_alt, $items['Age'], '', ucfirst($items['SexPref']), $model_orientation, $following, $target);
						}
					}
				}
			}
		}
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_sidebar_featured_models_tags_sm($model_name, $script_detail, $settings_detail, $follow, $tag)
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
	$thumb_size = $settings_detail['index_thumbs_size'];

	// Validate theme file
	$get_content_file = false;
	$content_file = file_get_contents(WPBD_PATH . "/theme/" . $select_theme . "/theme/sidebar.html");
	if ($content_file && strlen($content_file) > 100){$get_content_file = true;}

	// Set thumb size
	if ($thumb_size == 2){
		$content_file = str_replace('col-sm-3 col-md-2 col-lg-1', 'col-sm-4 col-md-3 col-lg-2', $content_file);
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

	$i = 0;
	$x = 0;

	global $model_match;
	$model_match = array();
	$online_file = WPBD_PATH . '/data/online.xml';

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$result = file_get_contents($online_file);

		// Parse XML file
		$xml = simplexml_load_string($result);
		$data = $xml->AvailablePerformers;
		$performers = $data->Performer;

		if (isset($performers['Name'])){

				foreach($performers as $items){

					if(cb_validate_tag_filtering_sm($items['Fetishes'], $tag) && !empty($items->Media->Pic->Full['Src']) && $items['Name'] != $model_name){
						$i++;
					}

					if(isset($items['Name']) && !empty($items->Media->Pic->Full['Src']) && cb_validate_tag_filtering_sm($items['Fetishes'], $tag) && $items['Name'] != $model_name && $i < 9){

					$gallery_click_link = null;
					if ($related_models == 1) {

						$following = '';
						if ($display_auto_urls == 1) {

							$titleres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items[Name]'");
							$title_detail = mysqli_fetch_array($titleres);

							// Mysql DB failsafe
							if (empty($title_detail['spinned_url']) || empty($title_detail['spinned_title'])) {
								$auto_title = cb_create_title($items['Name'], $maindb, $auto_title_size, $title_detail);
								$model_url = $auto_title['model_url'];
							}
							else {
								$model_url = $title_detail['spinned_url'];
							}

							$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $model_url . '/';
						}
						else {
							// SELECT FROM GALLERIES
							$galres = mysqli_query($maindb, "SELECT * FROM cb_galleries WHERE model_name='$items[Name]'");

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

								// IF FOUND 
								if ($nameres && mysqli_num_rows($nameres) > 0) {

									$name_detail = mysqli_fetch_assoc($nameres);
									if(strpos($name_detail['blog_names'], ':NAME:')!==false){
										$name_detail['blog_names'] = str_replace(':NAME:', "" . str_replace('_', '-', strtolower($items['Name'])), $name_detail['blog_names']);
									}

									// SELECT QUERY
									$contres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items[Name]'");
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
										$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $items['Name'] . '/';
									}
								}
							}

							// IF FOUND IN GALLERIES
							else {
								$gals_detail = mysqli_fetch_assoc($galres);
								$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $gals_detail['gallery_name'] . '/';
							}

							if(empty($name_detail['blog_names']) || empty($gals_detail['gallery_name'])){

								$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $items['Name'] . '/';
							}
						}
					}
					else {
						if ($select_aggregator == 1) {

							$gallery_click_link = $white_label_url  . 'cam/' .  $items['Name'] . '/';
						}
						else if ($select_aggregator == 2) {

							$gallery_click_link = 'http://www.streamate.com/cam/' . $items['Name'] . '/' . '?AFNO=' . $affiliate_url . '&UHNSMTY=303';

							// Use HTTPS
							if ($script_detail['use_https'] == 1) {
								$gallery_click_link = str_replace('http:', 'https:', $gallery_click_link);
							}
						}
					}

					// Check if hotlink
					$model_img_path = null;
					$model_img_path = $items->Media->Pic->Full['Src'];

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
							cb_build_div_index_filter_tags($content_file, $gallery_click_link, $model_img_path, ucfirst($items['Name']), $image_alt, $items['Age'], '', ucfirst($items['SexPref']), $model_orientation, $following, $target);
						}
					}
				}
			}
		}
	}
}


?>