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

function cb_build_div_gallery_custom($content, $url, $img, $name, $alt, $class, $age, $online, $users, $follow, $targets) 
{
	if (IS_MULTI){

		// Set gender
		switch($class) {
		case 'user-male':
			$gender = '<i class="fa fa-mars-stroke"></i>';
			break;
		default:
			$gender = '<i class="fa fa-venus"></i>';
			break;
		}
	}
	else {
		// Set gender
		switch($orientation) {
		case 'gay':
			$class = 'user-male';
			break;

		default:
			$class = 'user-female';
			break;
		}
	}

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
	$content = str_replace("#gender#", $gender, $content);

	echo $content . "\n";
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_gallery_featured_models($model_name, $category, $number_of_thumbs_gals, $script_details, $settings_details, $no_follow_aff_links, $cam_site)
{
	// Set cam site
	switch($cam_site){

	// Chaturbate
	case '1':
		cb_gallery_featured_models_live_cb($model_name, $category, $number_of_thumbs_gals, $script_details, $settings_details, $no_follow_aff_links);
		break;

	// Bongacams
	case '2':
		cb_gallery_featured_models_live_bc($model_name, $category, $number_of_thumbs_gals, $script_details, $settings_details, $no_follow_aff_links);
		break;

	// LiveJasmin
	case '3':
	case '10':
	case '11':
	case '12':
		cb_gallery_featured_models_live_lj($model_name, $category, $number_of_thumbs_gals, $script_details, $settings_details, $no_follow_aff_links, $cam_site);
		break;

	// Livesexasian
	case '13':
		cb_gallery_featured_models_live_lvsa($model_name, $category, $number_of_thumbs_gals, $script_details, $settings_details, $no_follow_aff_links);
		break;

	// Imlive
	case '4':
		cb_gallery_featured_models_live_il($model_name, $category, $number_of_thumbs_gals, $script_details, $settings_details, $no_follow_aff_links);
		break;

	// Streamate
	case '5':
	case '8':
	case '9':
		cb_gallery_featured_models_live_sm($model_name, $category, $number_of_thumbs_gals, $script_details, $settings_details, $no_follow_aff_links, $cam_site);
		break;

	// XloveCam
	case '7':
		cb_gallery_featured_models_live_xc($model_name, $category, $number_of_thumbs_gals, $script_details, $settings_details, $no_follow_aff_links);
		break;

	// Camsoda
	case '14':
		cb_gallery_featured_models_live_cs($model_name, $category, $number_of_thumbs_gals, $script_details, $settings_details, $no_follow_aff_links);
		break;

	// Stripchat
	case '15':
		cb_gallery_featured_models_live_sc($model_name, $category, $number_of_thumbs_gals, $script_details, $settings_details, $no_follow_aff_links);
		break;
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_gallery_featured_models_live_cb($model_name, $category, $max_thumbs, $script_detail, $settings_detail, $follow)
{
	global $maindb;

	// Set affiliate data
	$white_label_url = $script_detail['white_label_url'];
	$affiliate_url = $script_detail['affiliate_url'];
	$select_aggregator = $script_detail['select_aggregator'];
	$tracking_code = $script_detail['tracking_code'];
	$program_type = $script_detail['program_type'];

	// Set affiliate data
	$enable_sub_directory = $script_detail['enable_sub_directory'];
	$sub_directory_folder = $script_detail['sub_directory_folder'];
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
		case '999':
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

	// Set path
	$cam_site_folder = '';

	if (IS_MULTI){

		if ($related_models == 1) {

			// [1] - Select MU
			$results = mysqli_query($maindb, "SELECT use_id FROM mu_settings WHERE entry_id='1'");
			$rows = mysqli_fetch_assoc($results);
			$use_id = $rows['use_id'];

			if ($use_id == 1){

				// Set path
				$cam_site_folder = '1/';
			}
			else {

				// Set path
				$cam_site_folder = 'chaturbate/';
			}
		}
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

	if (IS_MULTI){
		$online_file = WPBD_PATH . '/data/online_1.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	// Auto-content
	require_once WPBD_PATH . '/auto-content/chaturbate/cb.content.php';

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

							$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $model_url . '/';
						}
						else {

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
										$insert = mysqli_query($maindb, "INSERT INTO cb_galleries (model_id, model_name, model_thumbnail, model_img_path, gallery_name, gallery_title, gallery_click_link, model_status, model_bio_chat_room_url, model_bio_chat_room_url_revshare, cam_site) VALUES ('$model_detail[entry_id]', '$model_detail[model_name]', '$model_detail[model_thumbnail]', '$model_detail[model_img_path]', '$name_detail[blog_names]', '$name_detail[blog_titles]', '$model_detail[model_room_url]', '1', '$model_detail[model_bio_chat_room_url]', '$model_detail[model_bio_chat_room_url_revshare]', '1')");
									}
									else {
										$insert = false;
									}

									if ($insert) {

										$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';

										mysqli_query($maindb, "UPDATE cb_content_blog_names SET used_time='1' WHERE entry_id='$name_detail[entry_id]'");
									}
									else {
										// If insert query was not successfull
										$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $items->username . '/';
									}
								}
							}

							// IF FOUND IN GALLERIES
							else {
								$gals_detail = mysqli_fetch_assoc($galres);
								$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
							}

							if(empty($gals_detail['gallery_name'])){
								$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $items->username . '/';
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

					// IF HOTLINK PICS
					$model_img_path = null;
					if ($hotlink_pics == 1){
						$model_img_path = $items->image_url;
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

function cb_gallery_featured_models_live_bc($model_name, $category, $max_thumbs, $script_detail, $settings_detail, $follow)
{
	global $maindb;

	// Set affiliate data
	$affiliate_url = cb_build_affiliate_url($script_detail, 'program', '1');
	$white_label_url = $script_detail['white_label_url'];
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
	$use_https = $script_detail['use_https'];

	// Validate theme file
	$get_content_file = false;
	$content_file = file_get_contents(WPBD_PATH . "/theme/" . $select_theme . "/theme/gallery.html");
	if ($content_file && strlen($content_file) > 100){$get_content_file = true;}

	// Set thumb size
	if ($thumb_size == 2){
		$content_file = str_replace('col-sm-3 col-md-2 col-lg-1', 'col-sm-4 col-md-3 col-lg-2', $content_file);
	}

	// If category is set
	if (!empty($category)){
	
		// Convert categories
		switch($category) {
		case 'females':
			$model_category = 'Female';
			break;
		case 'couples':
			$model_category = 'Couple Female + Male';
			break;
		case 'lesbians':
			$model_category = 'Couple Female + Female';
			break;
		case 'transsexual-couples':
			$model_category = 'Couple Trans + Trans';
			break;
		case 'transsexuals':
			$model_category = 'Trans';
			break;
		case 'male-couples':
			$model_category = 'Couple Male + Male';
			break;
		case 'males':
			$model_category = 'Males';
			break;
		}
	}
	else if ($settings_detail['display_filler_404'] == 1){

		// Convert categories
		switch($script_detail['not_found_category']) {
		case '5':
			$model_category = 'Female';
			break;
		case '6':
			$model_category = 'Couple Female + Female';
			break;
		case '7':
			$model_category = 'Couple Female + Male';
			break;
		case '8':
			$model_category = 'Males';
			break;
		case '9':
			$model_category = 'Couple Male + Male';
			break;
		case '10':
			$model_category = 'Trans';
			break;
		case '11':
			$model_category = 'Couple Trans + Trans';
			break;
		case '999':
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

	// Set path
	$cam_site_folder = '';

	if (IS_MULTI){

		if ($related_models == 1) {

			// [1] - Select MU
			$results = mysqli_query($maindb, "SELECT use_id FROM mu_settings WHERE entry_id='1'");
			$rows = mysqli_fetch_assoc($results);
			$use_id = $rows['use_id'];

			if ($use_id == 1){

				// Set path
				$cam_site_folder = '1/';
			}
			else {

				// Set path
				$cam_site_folder = 'bongacams/';
			}
		}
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

	if (IS_MULTI){
		$online_file = WPBD_PATH . '/data/online_2.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	// Auto-content
	require_once WPBD_PATH . '/auto-content/bongacams/cb.content.php';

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

							$titleres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->username' AND cam_site='2'");
							$title_detail = mysqli_fetch_array($titleres);

							// Mysql DB failsafe
							if (empty($title_detail['spinned_url']) || empty($title_detail['spinned_title'])) {
								$auto_title = cb_create_title($items->username, $maindb, $auto_title_size, $title_detail);
								$model_url = $auto_title['model_url'];
							}
							else {
								$model_url = $title_detail['spinned_url'];
							}

							$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $model_url . '/';
						}
						else {
							// SELECT FROM GALLERIES
							$galres = mysqli_query($maindb, "SELECT * FROM cb_galleries WHERE model_name='$items->username'");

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
										$insert = mysqli_query($maindb, "INSERT INTO cb_galleries (model_id, model_name, model_thumbnail, model_img_path, gallery_name, gallery_title, gallery_click_link, model_status, model_bio_chat_room_url, model_bio_chat_room_url_revshare, cam_site) VALUES ('$model_detail[entry_id]', '$model_detail[model_name]', '$model_detail[model_thumbnail]', '$model_detail[model_img_path]', '$name_detail[blog_names]', '$name_detail[blog_titles]', '$model_detail[model_room_url]', '1', '$model_detail[model_bio_chat_room_url]', '$model_detail[model_bio_chat_room_url_revshare]', '2')");
									}
									else {
										$insert = false;
									}

									if ($insert) {

										$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';

										mysqli_query($maindb, "UPDATE cb_content_blog_names SET used_time='1' WHERE entry_id='$name_detail[entry_id]'");
									}
									else {
										// If insert query was not successfull
										$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $items->username . '/';
									}
								}
							}

							// IF FOUND IN GALLERIES
							else {
								$gals_detail = mysqli_fetch_assoc($galres);
								$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
							}

							if(empty($gals_detail['gallery_name'])){

								$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $items->username . '/';
							}
						}
					}
					else {
						if ($select_aggregator == 1) {
							$gallery_click_link = $white_label_url . '' . $items->username . '';
						}
						else if ($select_aggregator == 2) {
							$gallery_click_link = $affiliate_url . $items->username;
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
						$imgres = mysqli_query($maindb, "SELECT model_img_path FROM cb_aggregator_content WHERE model_name='$items->username'");
						$img_detail = mysqli_fetch_array($imgres);
						if ($enable_sub_directory == 1) {
							$model_img_path = $sub_directory_folder . $img_detail['model_img_path'];
						}
						else {
							$model_img_path = $img_detail['model_img_path'];
						}
					}

					if(!empty($model_img_path)){

						// Remove second online
						$content_file = str_replace('#online# m - ', '', $content_file);

						// BUILD THE TABLE
						if ($get_content_file && strpos($content_file, '#url#')!==false && strpos($content_file, '#pic#')!==false){
							cb_build_div_gallery_custom($content_file, $gallery_click_link, $model_img_path, ucfirst($items->username), ucfirst($items->username), $class, $items->display_age, $items->seconds_online, $items->members_count, $following, $target);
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

function cb_gallery_featured_models_live_lj($model_name, $category, $max_thumbs, $script_detail, $settings_detail, $follow, $cam_site)
{
	global $maindb;

	// Set affiliate data
	$program_type = $script_detail['program_type'];
	$affiliate_url = cb_build_affiliate_url($script_detail, 'program', $program_type);
	$white_label_url = $script_detail['white_label_url'];
	$select_aggregator = $script_detail['select_aggregator'];
	$enable_sub_directory = $script_detail['enable_sub_directory'];
	$sub_directory_folder = $script_detail['sub_directory_folder'];
	$tracking_code = $script_detail['tracking_code'];
	$hotlink_pics = $script_detail['hotlink_pics'];
	$gallery_folder = $script_detail['gallery_folder'];
	$related_models = $script_detail['related_models'];
	$current_url = $script_detail['current_url'];
	$display_auto_urls = $script_detail['display_auto_urls'];
	$auto_title_size = $script_detail['auto_title_size'];
	$select_theme = $script_detail['select_theme'];
	$thumb_size = $settings_detail['index_thumbs_size'];
	$use_https = $script_detail['use_https'];

	// Validate theme file
	$get_content_file = false;
	$content_file = file_get_contents(WPBD_PATH . "/theme/" . $select_theme . "/theme/gallery.html");
	if ($content_file && strlen($content_file) > 100){$get_content_file = true;}

	// Set thumb size
	if ($thumb_size == 2){
		$content_file = str_replace('col-sm-3 col-md-2 col-lg-1', 'col-sm-4 col-md-3 col-lg-2', $content_file);
	}

	// If category is set
	if (!empty($category)){
	
		// Convert categories
		switch($category) {
		case 'girl':
			$model_category = 'girl';
			break;
		case 'hot-flirt':
			$model_category = 'hot flirt';
			break;
		case 'soul-mate':
			$model_category = 'soul mate';
			break;
		case 'lesbian':
			$model_category = 'lesbian';
			break;
		case 'mature-woman':
			$model_category = 'mature';
			break;
		case 'fetish':
			$model_category = 'fetish';
			break;
		case 'couple':
			$model_category = 'couple';
			break;
		case 'boy-for-girl':
			$model_category = 'boy';
			break;
		case 'gay':
			$model_category = 'gay';
			break;
		case 'transgendered':
			$model_category = 'transgender';
			break;
		}
	}
	else if ($settings_detail['display_filler_404'] == 1){

		// Set cam site
		switch($cam_site) {

		// LiveJasmin
		case '3':

			// Convert categories
			switch($script_detail['not_found_category']) {
			case '70':
				$model_category = 'girl';
				break;
			case '71':
				$model_category = 'hot flirt';
				break;
			case '72':
				$model_category = 'soul mate';
				break;
			case '73':
				$model_category = 'lesbian';
				break;
			case '74':
				$model_category = 'mature';
				break;
			case '75':
				$model_category = 'fetish';
				break;
			case '76':
				$model_category = 'couple';
				break;
			case '77':
				$model_category = 'boy';
				break;
			case '78':
				$model_category = 'gay';
				break;
			case '79':
				$model_category = 'transgender';
				break;
			case '999':
				$model_category = '';
				break;
			}
			break;

		// Cameraboys
		case '10':

			// Convert categories
			switch($script_detail['not_found_category']) {
			case '127':
				$model_category = 'boy';
				break;
			case '128':
				$model_category = 'gay';
				break;
			case '999':
				$model_category = '';
				break;
			}
			break;

		// MyTrannycams
		case '11':

			// Convert categories
			switch($script_detail['not_found_category']) {
			case '129':
				$model_category = 'transgender';
				break;
			case '999':
				$model_category = '';
				break;
			}
			break;

		// Maturescam
		case '12':

			// Convert categories
			switch($script_detail['not_found_category']) {
			case '130':
				$model_category = 'mature';
				break;
			case '999':
				$model_category = '';
				break;
			}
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

	// Set path
	$cam_site_folder = '';

	if (IS_MULTI){

		if ($related_models == 1) {

			// [1] - Select MU
			$results = mysqli_query($maindb, "SELECT use_id FROM mu_settings WHERE entry_id='1'");
			$rows = mysqli_fetch_assoc($results);
			$use_id = $rows['use_id'];

			if ($use_id == 1){

				// Set path
				$cam_site_folder = $cam_site . '/';
			}
			else {
				// Set path
				switch($cam_site){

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

	if (IS_MULTI){
		$online_file = WPBD_PATH . '/data/online_' . $cam_site . '.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	// Set geo detect	
	global $country_code;
	global $country_region;

	// Auto-content
	require_once WPBD_PATH . '/auto-content/livejasmin/cb.content.php';

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$result = file_get_contents($online_file);

		// Parse XML file
		$xml = simplexml_load_string($result);
		$performers = $xml->data->models->model;

		if (!empty($performers)){

			foreach($performers as $items){

					// Check banned countries
 					$check_banned_countries = cb_check_banned_countries($items, 'bannedCountries', 'bannedCountry', $country_code, $country_region);

					if(!empty($model_name) && $items->category == $model_category && $items->performerId != $model_name && !$check_banned_countries && !empty($items->profilePictureUrl->size320x240)){
						$i++;
					}
					else if(empty($model_name) && !empty($model_category) && $items->category == $model_category && !$check_banned_countries && !empty($items->profilePictureUrl->size320x240)){
						$i++;
					}
					else if(empty($model_name) && empty($model_category) && !$check_banned_countries && !empty($items->profilePictureUrl->size320x240)){
						$i++;
					}

					if(!empty($model_category) && !empty($model_name) && !$check_banned_countries && isset($items->performerId) && $items->performerId != $model_name && $items->category == $model_category && !in_array($items->performerId, $array_model) && $i >= $start && $i < $stop ||
					empty($model_category) && isset($items->performerId) && !$check_banned_countries && $items->performerId != $model_name && !in_array($items->performerId, $array_model) && $i >= $start && $i < $stop ||
					!empty($model_category) && empty($model_name) && !$check_banned_countries && $items->category == $model_category && !in_array($items->performerId, $array_model) && $i >= $start && $i < $stop){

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

							$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $model_url . '/';
						}
						else {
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
										$insert = mysqli_query($maindb, "INSERT INTO cb_galleries (model_id, model_name, model_thumbnail, model_img_path, gallery_name, gallery_title, gallery_click_link, model_status, model_bio_chat_room_url, model_bio_chat_room_url_revshare, cam_site) VALUES ('$model_detail[entry_id]', '$model_detail[model_name]', '$model_detail[model_thumbnail]', '$model_detail[model_img_path]', '$name_detail[blog_names]', '$name_detail[blog_titles]', '$model_detail[model_room_url]', '1', '$model_detail[model_bio_chat_room_url]', '$model_detail[model_bio_chat_room_url_revshare]', '$script_detail[cam_site]')");
									}
									else {
										$insert = false;
									}

									if ($insert) {

										$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';

										mysqli_query($maindb, "UPDATE cb_content_blog_names SET used_time='1' WHERE entry_id='$name_detail[entry_id]'");
									}
									else {
										// If insert query was not successfull
										$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $items->performerId . '/';
									}
								}
							}

							// IF FOUND IN GALLERIES
							else {
								$gals_detail = mysqli_fetch_assoc($galres);
								$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
							}

							if(empty($gals_detail['gallery_name'])){

								$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $items->performerId . '/';
							}
						}
					}
					else {
						if ($select_aggregator == 1) {
							$gallery_click_link = $white_label_url . 'chat/' . $items->performerId . '';
						}
						else if ($select_aggregator == 2) {
							$gallery_click_link = str_replace('MODEL_NAME', $items->performerId, $affiliate_url);
						}
					}

					// IF HOTLINK PICS
					$model_img_path = null;
					if ($hotlink_pics == 1){

						// if HTTPS
						if ($use_https == 1){
							$model_img_path = $items->profilePictureUrl->size320x240;
						}
						else {
							$model_img_path = $items->profilePictureUrl->size320x240;
						}
					}
					else {
						// SELECT QUERY
						$imgres = mysqli_query($maindb, "SELECT model_img_path FROM cb_aggregator_content WHERE model_name='$items->performerId'");
						$img_detail = mysqli_fetch_array($imgres);
						if ($enable_sub_directory == 1) {
							$model_img_path = $sub_directory_folder . $img_detail['model_img_path'];
						}
						else {
							$model_img_path = $img_detail['model_img_path'];
						}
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
							cb_build_div_gallery_custom($content_file, $gallery_click_link, $model_img_path, ucfirst($items->performerId), ucfirst($items->username), $class, $items->persons->person->age, $items->seconds_online, ucfirst($items->persons->person->sexualPreference), $following, $target);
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

function cb_gallery_featured_models_live_lvsa($model_name, $category, $max_thumbs, $script_detail, $settings_detail, $follow)
{
	global $maindb;

	// Set affiliate data
	$program_type = $script_detail['program_type'];
	$affiliate_url = cb_build_affiliate_url($script_detail, 'program', $program_type);
	$white_label_url = $script_detail['white_label_url'];
	$select_aggregator = $script_detail['select_aggregator'];
	$enable_sub_directory = $script_detail['enable_sub_directory'];
	$sub_directory_folder = $script_detail['sub_directory_folder'];
	$tracking_code = $script_detail['tracking_code'];
	$hotlink_pics = $script_detail['hotlink_pics'];
	$gallery_folder = $script_detail['gallery_folder'];
	$related_models = $script_detail['related_models'];
	$current_url = $script_detail['current_url'];
	$display_auto_urls = $script_detail['display_auto_urls'];
	$auto_title_size = $script_detail['auto_title_size'];
	$select_theme = $script_detail['select_theme'];
	$thumb_size = $settings_detail['index_thumbs_size'];
	$use_https = $script_detail['use_https'];
	$cam_site = 13;

	// Validate theme file
	$get_content_file = false;
	$content_file = file_get_contents(WPBD_PATH . "/theme/" . $select_theme . "/theme/gallery.html");
	if ($content_file && strlen($content_file) > 100){$get_content_file = true;}

	// Set thumb size
	if ($thumb_size == 2){
		$content_file = str_replace('col-sm-3 col-md-2 col-lg-1', 'col-sm-4 col-md-3 col-lg-2', $content_file);
	}

	// If category is set
	if (!empty($category)){
	
		// Convert categories
		switch($category) {
		case 'girl':
			$model_category = 'girl';
			break;
		case 'hot-flirt':
			$model_category = 'hot flirt';
			break;
		case 'soul-mate':
			$model_category = 'soul mate';
			break;
		case 'lesbian':
			$model_category = 'lesbian';
			break;
		case 'mature-woman':
			$model_category = 'mature';
			break;
		case 'fetish':
			$model_category = 'fetish';
			break;
		case 'couple':
			$model_category = 'couple';
			break;
		case 'boy-for-girl':
			$model_category = 'boy';
			break;
		case 'gay':
			$model_category = 'gay';
			break;
		case 'transgendered':
			$model_category = 'transgender';
			break;
		}
	}
	else if ($settings_detail['display_filler_404'] == 1){

		// Set cam site
		switch($cam_site) {

		// Livesexasian
		case '13':

			// Convert categories
			switch($script_detail['not_found_category']) {
			case '131':
				$model_category = 'girl';
				break;
			case '132':
				$model_category = 'hot flirt';
				break;
			case '133':
				$model_category = 'soul mate';
				break;
			case '134':
				$model_category = 'lesbian';
				break;
			case '135':
				$model_category = 'mature';
				break;
			case '136':
				$model_category = 'fetish';
				break;
			case '137':
				$model_category = 'couple';
				break;
			case '138':
				$model_category = 'boy';
				break;
			case '139':
				$model_category = 'gay';
				break;
			case '140':
				$model_category = 'transgender';
				break;
			case '999':
				$model_category = '';
				break;
			}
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

	// Set path
	$cam_site_folder = '';

	if (IS_MULTI){

		if ($related_models == 1) {

			// [1] - Select MU
			$results = mysqli_query($maindb, "SELECT use_id FROM mu_settings WHERE entry_id='1'");
			$rows = mysqli_fetch_assoc($results);
			$use_id = $rows['use_id'];

			if ($use_id == 1){

				// Set path
				$cam_site_folder = '13/';
			}
			else {

				// Set path
				$cam_site_folder = 'livesexasian/';
			}
		}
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

	if (IS_MULTI){
		$online_file = WPBD_PATH . '/data/online_13.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	// Set geo detect	
	global $country_code;
	global $country_region;

	// Auto-content
	require_once WPBD_PATH . '/auto-content/livejasmin/cb.content.php';

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$result = file_get_contents($online_file);

		// Parse XML file
		$xml = simplexml_load_string($result);
		$performers = $xml->data->models->model;

		if (!empty($performers)){

			foreach($performers as $items){

					// Check banned countries
 					$check_banned_countries = cb_check_banned_countries($items, 'bannedCountries', 'bannedCountry', $country_code, $country_region);

					if(!empty($model_name) && $items->category == $model_category && $items->performerId != $model_name && !$check_banned_countries && !empty($items->profilePictureUrl->size320x240) && $items->ethnicity == 'asian'){
						$i++;
					}
					else if(empty($model_name) && !empty($model_category) && $items->category == $model_category && !$check_banned_countries && !empty($items->profilePictureUrl->size320x240) && $items->ethnicity == 'asian'){
						$i++;
					}
					else if(empty($model_name) && empty($model_category) && !$check_banned_countries && !empty($items->profilePictureUrl->size320x240) && $items->ethnicity == 'asian'){
						$i++;
					}

					if(!empty($model_category) && $items->ethnicity == 'asian' && !empty($model_name) && !$check_banned_countries && isset($items->performerId) && $items->performerId != $model_name && $items->category == $model_category && !in_array($items->performerId, $array_model) && $i >= $start && $i < $stop ||
					empty($model_category) && $items->ethnicity == 'asian' && isset($items->performerId) && !$check_banned_countries && $items->performerId != $model_name && !in_array($items->performerId, $array_model) && $i >= $start && $i < $stop ||
					!empty($model_category) && $items->ethnicity == 'asian' && empty($model_name) && !$check_banned_countries && $items->category == $model_category && !in_array($items->performerId, $array_model) && $i >= $start && $i < $stop){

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

							$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $model_url . '/';
						}
						else {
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
										$insert = mysqli_query($maindb, "INSERT INTO cb_galleries (model_id, model_name, model_thumbnail, model_img_path, gallery_name, gallery_title, gallery_click_link, model_status, model_bio_chat_room_url, model_bio_chat_room_url_revshare, cam_site) VALUES ('$model_detail[entry_id]', '$model_detail[model_name]', '$model_detail[model_thumbnail]', '$model_detail[model_img_path]', '$name_detail[blog_names]', '$name_detail[blog_titles]', '$model_detail[model_room_url]', '1', '$model_detail[model_bio_chat_room_url]', '$model_detail[model_bio_chat_room_url_revshare]', '13')");
									}
									else {
										$insert = false;
									}

									if ($insert) {

										$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';

										mysqli_query($maindb, "UPDATE cb_content_blog_names SET used_time='1' WHERE entry_id='$name_detail[entry_id]'");
									}
									else {
										// If insert query was not successfull
										$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $items->performerId . '/';
									}
								}
							}

							// IF FOUND IN GALLERIES
							else {
								$gals_detail = mysqli_fetch_assoc($galres);
								$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
							}

							if(empty($gals_detail['gallery_name'])){

								$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $items->performerId . '/';
							}
						}
					}
					else {
						if ($select_aggregator == 1) {
							$gallery_click_link = $white_label_url . 'chat/' . $items->performerId . '';
						}
						else if ($select_aggregator == 2) {
							$gallery_click_link = str_replace('MODEL_NAME', $items->performerId, $affiliate_url);
						}
					}

					// IF HOTLINK PICS
					$model_img_path = null;
					if ($hotlink_pics == 1){

						// if HTTPS
						if ($use_https == 1){
							$model_img_path = $items->profilePictureUrl->size320x240;
						}
						else {
							$model_img_path = $items->profilePictureUrl->size320x240;
						}
					}
					else {
						// SELECT QUERY
						$imgres = mysqli_query($maindb, "SELECT model_img_path FROM cb_aggregator_content WHERE model_name='$items->performerId'");
						$img_detail = mysqli_fetch_array($imgres);
						if ($enable_sub_directory == 1) {
							$model_img_path = $sub_directory_folder . $img_detail['model_img_path'];
						}
						else {
							$model_img_path = $img_detail['model_img_path'];
						}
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
							cb_build_div_gallery_custom($content_file, $gallery_click_link, $model_img_path, ucfirst($items->performerId), ucfirst($items->username), $class, $items->persons->person->age, $items->seconds_online, ucfirst($items->persons->person->sexualPreference), $following, $target);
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

function cb_gallery_featured_models_live_il($model_name, $category, $max_thumbs, $script_detail, $settings_detail, $follow)
{
	global $maindb;

	// Set affiliate data
	$program_type = $script_detail['program_type'];
	$affiliate_url = cb_build_affiliate_url($script_detail, 'program', $program_type);
	$white_label_url = $script_detail['white_label_url'];
	$select_aggregator = $script_detail['select_aggregator'];
	$enable_sub_directory = $script_detail['enable_sub_directory'];
	$sub_directory_folder = $script_detail['sub_directory_folder'];
	$tracking_code = $script_detail['tracking_code'];
	$hotlink_pics = $script_detail['hotlink_pics'];
	$gallery_folder = $script_detail['gallery_folder'];
	$related_models = $script_detail['related_models'];
	$current_url = $script_detail['current_url'];
	$display_auto_urls = $script_detail['display_auto_urls'];
	$auto_title_size = $script_detail['auto_title_size'];
	$select_theme = $script_detail['select_theme'];
	$thumb_size = $settings_detail['index_thumbs_size'];
	$use_https = $script_detail['use_https'];

	// Validate theme file
	$get_content_file = false;
	$content_file = file_get_contents(WPBD_PATH . "/theme/" . $select_theme . "/theme/gallery.html");
	if ($content_file && strlen($content_file) > 100){$get_content_file = true;}

	// Set thumb size
	if ($thumb_size == 2){
		$content_file = str_replace('col-sm-3 col-md-2 col-lg-1', 'col-sm-4 col-md-3 col-lg-2', $content_file);
	}

	// If category is set
	if (!empty($category)){

		if (is_numeric($category)){

			// Set gender
			switch($category) {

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
		}
		else {
			$model_category = $category;
		}
	}
	else {
		// Convert categories
		switch($script_detail['not_found_category']) {

		case '80':
			$model_category = 'amateurs';
			break;

		case '89':
			$model_category = 'lesbians';
			break;

		case '81':
			$model_category = 'asians';
			break;

		case '83':
			$model_category = 'black';
			break;

		case '85':
			$model_category = 'fetish';
			break;

		case '92':
			$model_category = 'tranny';
			break;

		case '87':
			$model_category = 'hardcore';
			break;

		case '86':
			$model_category = 'gay';
			break;

		case '84':
			$model_category = 'boobs';
			break;

		case '82':
			$model_category = 'bbw';
			break;

		case '90':
			$model_category = 'milf';
			break;

		case '91':
			$model_category = 'coeds';
			break;

		case '93':
			$model_category = 'indian';
			break;

		case '88':
			$model_category = 'latina';
			break;

		case '999':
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

	// Set path
	$cam_site_folder = '';

	if (IS_MULTI){

		if ($related_models == 1) {

			// [1] - Select MU
			$results = mysqli_query($maindb, "SELECT use_id FROM mu_settings WHERE entry_id='1'");
			$rows = mysqli_fetch_assoc($results);
			$use_id = $rows['use_id'];

			if ($use_id == 1){

				// Set path
				$cam_site_folder = '4/';
			}
			else {

				// Set path
				$cam_site_folder = 'imlive/';
			}
		}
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

	if (IS_MULTI){
		$online_file = WPBD_PATH . '/data/online_4.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	// Auto-content
	require_once WPBD_PATH . '/auto-content/imlive/cb.content.php';

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$result = file_get_contents($online_file);

		// Parse XML file
		$xml = simplexml_load_string($result);
		$performers = $xml->Host;

		if (isset($performers['NickName'])){

			foreach($performers as $items){

					// Set gender
					switch($items['NicheID']) {
					case '1':
						$model_bio_gender = 'amateurs';
						break;

					case '2':
						$model_bio_gender = 'lesbians';
						break;

					case '3':
						$model_bio_gender = 'asians';
						break;

					case '4':
						$model_bio_gender = 'black';
						break;

					case '5':
						$model_bio_gender = 'fetish';
						break;

					case '6':
						$model_bio_gender = 'tranny';
						break;

					case '7':
						$model_bio_gender = 'hardcore';
						break;

					case '8':
						$model_bio_gender = 'gay';
						break;

					case '9':
						$model_bio_gender = 'boobs';
						break;

					case '10':
						$model_bio_gender = 'bbw';
						break;

					case '11':
						$model_bio_gender = 'milf';
						break;

					case '12':
						$model_bio_gender = 'coeds';
						break;

					case '239':
						$model_bio_gender = 'indian';
						break;

					case '103':
						$model_bio_gender = 'latina';
						break;
					}

					if(!empty($model_name) && $model_bio_gender == $model_category && $items['NickName'] != $model_name && !empty($items['HostPicture'])){
						$i++;
					}
					else if(empty($model_name) && !empty($model_category) && $model_bio_gender == $model_category && !empty($items['HostPicture'])){
						$i++;
					}
					else if(empty($model_name) && empty($model_category) && !empty($items['HostPicture'])){
						$i++;
					}

					if(!empty($model_category) && !empty($model_name) && isset($items['NickName']) && $items['NickName'] != $model_name && $model_bio_gender == $model_category && !in_array($items['NickName'], $array_model) && $i >= $start && $i < $stop ||
					empty($model_category) && isset($items['NickName']) && $items['NickName'] != $model_name && !in_array($items['NickName'], $array_model) && $i >= $start && $i < $stop ||
					!empty($model_category) && empty($model_name) && $model_bio_gender == $model_category && !in_array($items['NickName'], $array_model) && $i >= $start && $i < $stop){

					$gallery_click_link = null;
					if ($related_models == 1) {

						$following = '';
						if ($display_auto_urls == 1) {

							$titleres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items[NickName]'");
							$title_detail = mysqli_fetch_array($titleres);

							// Mysql DB failsafe
							if (empty($title_detail['spinned_url']) || empty($title_detail['spinned_title'])) {
								$auto_title = cb_create_title($items['NickName'], $maindb, $auto_title_size, $title_detail);
								$model_url = $auto_title['model_url'];
							}
							else {
								$model_url = $title_detail['spinned_url'];
							}

							$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $model_url . '/';
						}
						else {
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

								case '6':
									$model_bio_gender = 'tranny';
									$model_orientation = 'shemale';
									break;

								case '8':
									$model_orientation = 'gay';
									break;
								}

								// SELECT A GALLERY TITLE & URL
								$nameres = mysqli_query($maindb, "SELECT entry_id, blog_names, blog_titles FROM cb_content_blog_names WHERE used_time='0' AND text_orientation='$model_orientation' LIMIT 1");

								// IF FOUND 
								if ($nameres && mysqli_num_rows($nameres) > 0) {

									$name_detail = mysqli_fetch_assoc($nameres);
									if(strpos($name_detail['blog_names'], ':NAME:')!==false){
										$name_detail['blog_names'] = str_replace(':NAME:', "" . str_replace('_', '-', strtolower($items['NickName'])), $name_detail['blog_names']);
									}

									// SELECT QUERY
									$contres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items[NickName]'");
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

										$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';

										mysqli_query($maindb, "UPDATE cb_content_blog_names SET used_time='1' WHERE entry_id='$name_detail[entry_id]'");
									}
									else {
										// If insert query was not successfull
										$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $items['NickName'] . '/';
									}
								}
							}

							// IF FOUND IN GALLERIES
							else {
								$gals_detail = mysqli_fetch_assoc($galres);
								$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
							}

							if(empty($gals_detail['gallery_name'])){

								$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $items['NickName'] . '/';
							}
						}
					}
					else {
						if ($select_aggregator == 1) {
							$gallery_click_link = $white_label_url . 'free-videochat/' . $items['NickName'] . '';
						}
						else if ($select_aggregator == 2) {
							$gallery_click_link = str_replace('MODEL_NAME', $items['BHID'], $affiliate_url);
						}
					}

					// IF HOTLINK PICS
					$model_img_path = null;
					if ($hotlink_pics == 1){

						// if HTTPS
						if ($use_https == 1){
							$model_img_path = $items['HostPicture'];
						}
						else {
							$model_img_path = $items['HostPicture'];
						}
					}
					else {
						// SELECT QUERY
						$imgres = mysqli_query($maindb, "SELECT model_img_path FROM cb_aggregator_content WHERE model_name='$items[NickName]'");
						$img_detail = mysqli_fetch_array($imgres);
						if ($enable_sub_directory == 1) {
							$model_img_path = $sub_directory_folder . $img_detail['model_img_path'];
						}
						else {
							$model_img_path = $img_detail['model_img_path'];
						}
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
							cb_build_div_gallery_custom($content_file, $gallery_click_link, $model_img_path, ucfirst($items['NickName']), ucfirst($items['NickName']), $class, $items['Age'], $items->seconds_online, $items['SexualPreferences'], $following, $target);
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

function cb_gallery_featured_models_live_sm($model_name, $category, $max_thumbs, $script_detail, $settings_detail, $follow, $cam_site)
{
	global $maindb;

	// Set affiliate data
	$program_type = $script_detail['program_type'];
	$affiliate_url = cb_build_affiliate_url($script_detail, 'program', $program_type);
	$white_label_url = $script_detail['white_label_url'];
	$select_aggregator = $script_detail['select_aggregator'];
	$enable_sub_directory = $script_detail['enable_sub_directory'];
	$sub_directory_folder = $script_detail['sub_directory_folder'];
	$tracking_code = $script_detail['tracking_code'];
	$hotlink_pics = $script_detail['hotlink_pics'];
	$gallery_folder = $script_detail['gallery_folder'];
	$related_models = $script_detail['related_models'];
	$current_url = $script_detail['current_url'];
	$display_auto_urls = $script_detail['display_auto_urls'];
	$auto_title_size = $script_detail['auto_title_size'];
	$select_theme = $script_detail['select_theme'];
	$thumb_size = $settings_detail['index_thumbs_size'];
	$use_https = $script_detail['use_https'];

	// Validate theme file
	$get_content_file = false;
	$content_file = file_get_contents(WPBD_PATH . "/theme/" . $select_theme . "/theme/gallery.html");
	if ($content_file && strlen($content_file) > 100){$get_content_file = true;}

	// Set thumb size
	if ($thumb_size == 2){
		$content_file = str_replace('col-sm-3 col-md-2 col-lg-1', 'col-sm-4 col-md-3 col-lg-2', $content_file);
	}

	// If category is set
	if (!empty($category)){

		if ($category == 'female' || $category == 'lesbians' || $category == 'tranny' || $category == 'male'){
			$model_category = $category;
		}
		else {
			switch($category){

			case 'lesbian-couples':
				$model_category = 'lesbians';
				break;

			case 'asian-girls':
			case 'anal-sex':
			case 'babes':
			case 'bbw':
			case 'big-tits':
			case 'blonde-girls':
			case 'bondage':
			case 'brunette-girls':
			case 'co-eds':
			case 'straight-couples':
			case 'curvy':
			case 'ebony-girls':
			case 'feet-fetish':
			case 'granny':
			case 'group-sex':
			case 'hairy-girls':
			case 'housewives':
			case 'huge-tits':
			case 'latin-girls':
			case 'leather':
			case 'medium-tits':
			case 'muscle-girls':
			case 'girlfriends':
			case 'petite-girls':
			case 'pornstars':
			case 'pregnant-women':
			case 'redhead-girls':
			case 'shaved':
			case 'small-tits':
			case 'smoking-cigars':
			case 'teen-girls':
			case 'girls-with-toys':
			case 'trimmed':
			case 'white-girls':
				$model_category = 'female';
				break;

			case 'trannys':
			case 'shemales':
				$model_category = 'tranny';
				break;

			case 'alternative':
			case 'anal-guys':
			case 'asian-guys':
			case 'athletic-guys':
			case 'BDSM-guys':
			case 'bears':
			case 'bigcock':
			case 'bi-guys':
			case 'black-guys':
			case 'daddy':
			case 'frat-boys':
			case 'gay':
			case 'gay-couples':
			case 'guy-friends':
			case 'guynextdoor':
			case 'latino':
			case 'mature':
			case 'muscle-men':
			case 'straight-guys':
			case 'uncut':
				$model_category = 'male';
				break;
			}
		}
	}
	else if ($settings_detail['display_filler_404'] == 1){

		// Set cam site
		switch($cam_site) {

		// Steamate
		case '5':

			// Convert categories
			switch($script_detail['not_found_category']) {

			case '32':
				$model_category = 'lesbians';
				break;

			case '12':
			case '13':
			case '14':
			case '15':
			case '16':
			case '17':
			case '18':
			case '19':
			case '20':
			case '21':
			case '22':
			case '23':
			case '24':
			case '25':
			case '26':
			case '27':
			case '28':
			case '29':
			case '30':
			case '31':
			case '33':
			case '34':
			case '35':
			case '36':
			case '37':
			case '38':
			case '39':
			case '40':
			case '41':
			case '42':
			case '43':
			case '44':
			case '45':
			case '48':
			case '49':
				$model_category = 'female';
				break;

			case '46':
			case '47':
				$model_category = 'tranny';
				break;

			case '50':
			case '51':
			case '52':
			case '53':
			case '54':
			case '55':
			case '56':
			case '57':
			case '58':
			case '59':
			case '60':
			case '61':
			case '62':
			case '63':
			case '64':
			case '65':
			case '66':
			case '67':
			case '68':
			case '69':
				$model_category = 'male';
				break;
			case '999':
				$model_category = '';
				break;
			}
			break;

		// Streamen
		case '8':

			// Convert categories
			switch($script_detail['not_found_category']) {
			case '105':
			case '106':
			case '107':
			case '108':
			case '109':
			case '110':
			case '111':
			case '112':
			case '113':
			case '114':
			case '115':
			case '116':
			case '117':
			case '118':
			case '119':
			case '120':
			case '121':
			case '1222':
			case '123':
			case '124':
				$model_category = 'male';
				break;
			case '999':
				$model_category = 'male';
				break;
			}
			break;

		// TSmate
		case '9':

			// Convert categories
			switch($script_detail['not_found_category']) {
			case '125':
			case '126':
				$model_category = 'tranny';
				break;
			case '999':
				$model_category = 'tranny';
				break;
			}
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

	// Set path
	$cam_site_folder = '';

	if (IS_MULTI){

		if ($related_models == 1) {

			// [1] - Select MU
			$results = mysqli_query($maindb, "SELECT use_id FROM mu_settings WHERE entry_id='1'");
			$rows = mysqli_fetch_assoc($results);
			$use_id = $rows['use_id'];

			if ($use_id == 1){

				// Set path
				$cam_site_folder = $cam_site . '/';
			}
			else {
				// Set path
				switch($cam_site){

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

	if (IS_MULTI){
		$online_file = WPBD_PATH . '/data/online_' . $cam_site . '.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	// Auto-content
	require_once WPBD_PATH . '/auto-content/streamate/cb.content.php';

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$result = file_get_contents($online_file);

		// Parse XML file
		$xml = simplexml_load_string($result);
		$data = $xml->AvailablePerformers;
		$performers = $data->Performer;

		if (isset($performers['Name'])){

			foreach($performers as $items){

				if ($items['Gender'] == 'f'){
					$model_bio_gender = 'female';
				}
				else if ($items['Gender'] == 'ff'){
					$model_bio_gender = 'lesbians';
				}
				else if ($items['Gender'] == 'shm' || $items['Gender'] == 'tm2f' || $items['Gender'] == 'tf2m'){
					$model_bio_gender = 'tranny';
				}
				else if ($items['Gender'] == 'm'){
					$model_bio_gender = 'male';
				}

				if(!empty($model_name) && $model_bio_gender == $model_category && $items['Name'] != $model_name && !empty($items->Media->Pic->Full['Src'])){
					$i++;
				}
				else if(empty($model_name) && !empty($model_category) && $model_bio_gender == $model_category && !empty($items->Media->Pic->Full['Src'])){
					$i++;
				}
				else if(empty($model_name) && empty($model_category) && !empty($items->Media->Pic->Full['Src'])){
					$i++;
				}
				else if(empty($model_category) && !empty($items->Media->Pic->Full['Src'])){
					$i++;
				}

				if(!empty($model_category) && !empty($model_name) && isset($items['Name']) && $items['Name'] != $model_name && $model_bio_gender == $model_category && !in_array($items['Name'], $array_model) && $i >= $start && $i < $stop ||
				empty($model_category) && isset($items['Name']) && $items['Name'] != $model_name && !in_array($items['Name'], $array_model) && $i >= $start && $i < $stop ||
				!empty($model_category) && empty($model_name) && $model_bio_gender == $model_category && !in_array($items['Name'], $array_model) && $i >= $start && $i < $stop){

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

							$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $model_url . '/';
						}
						else {
							// SELECT FROM GALLERIES
							$galres = mysqli_query($maindb, "SELECT * FROM cb_galleries WHERE model_name='$items[Name]' AND cam_site='$script_detail[cam_site]'");

								// IF NOT FOUND IN GALLERIES
							if (!$galres || !mysqli_num_rows($galres)) {

								if ($items['Gender'] == 'f' || $items['Gender'] == 'ff'){
									$model_orientation = 'straight';
								}
								else if ($items['Gender'] == 'shm' || $items['Gender'] == 'tm2f' || $items['Gender'] == 'tf2m'){
									$model_orientation = 'shemale';
								}
								else if ($items['Gender'] == 'm'){
									$model_orientation = 'gay';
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
										$insert = mysqli_query($maindb, "INSERT INTO cb_galleries (model_id, model_name, model_thumbnail, model_img_path, gallery_name, gallery_title, gallery_click_link, model_status, model_bio_chat_room_url, model_bio_chat_room_url_revshare, cam_site) VALUES ('$model_detail[entry_id]', '$model_detail[model_name]', '$model_detail[model_thumbnail]', '$model_detail[model_img_path]', '$name_detail[blog_names]', '$name_detail[blog_titles]', '$model_detail[model_room_url]', '1', '$model_detail[model_bio_chat_room_url]', '$model_detail[model_bio_chat_room_url_revshare]', '$script_detail[cam_site]')");
									}
									else {
										$insert = false;
									}

									if ($insert) {

										$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';

										mysqli_query($maindb, "UPDATE cb_content_blog_names SET used_time='1' WHERE entry_id='$name_detail[entry_id]'");
									}
									else {
										// If insert query was not successfull
										$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $items['Name'] . '/';
									}
								}
							}

							// IF FOUND IN GALLERIES
							else {
								$gals_detail = mysqli_fetch_assoc($galres);
								$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
							}

							if(empty($gals_detail['gallery_name'])){

								$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $items['Name'] . '/';
							}
						}
					}
					else {
						if ($select_aggregator == 1) {
							$gallery_click_link = $white_label_url . 'cam/' . $items['Name'] . '/';
						}
						else if ($select_aggregator == 2) {
							$gallery_click_link = str_replace('MODEL_NAME', $items['Name'], $affiliate_url);
						}
					}

					// IF HOTLINK PICS
					$model_img_path = null;
					if ($hotlink_pics == 1){

						// if HTTPS
						if ($use_https == 1){
							$model_img_path = $items->Media->Pic->Full['Src'];
						}
						else {
							$model_img_path = $items->Media->Pic->Full['Src'];
						}
					}
					else {
						// SELECT QUERY
						$imgres = mysqli_query($maindb, "SELECT model_img_path FROM cb_aggregator_content WHERE model_name='$items[Name]'");
						$img_detail = mysqli_fetch_array($imgres);
						if ($enable_sub_directory == 1) {
							$model_img_path = $sub_directory_folder . $img_detail['model_img_path'];
						}
						else {
							$model_img_path = $img_detail['model_img_path'];
						}
					}

					$content_file = str_replace('id="image-index"', 'id="image-index-sbr"', $content_file);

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
							cb_build_div_gallery_custom($content_file, $gallery_click_link, $model_img_path, ucfirst($items['Name']), ucfirst($items['Name']), $class, $items['Age'], $items->seconds_online, ucfirst($items['SexPref']), $following, $target);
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

function cb_gallery_featured_models_live_xc($model_name, $category, $max_thumbs, $script_detail, $settings_detail, $follow)
{
	global $maindb;

	// Set affiliate data
	$affiliate_url = cb_build_affiliate_url($script_detail, 'program', '1');
	$white_label_url = $script_detail['white_label_url'];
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
	$use_https = $script_detail['use_https'];

	// Validate theme file
	$get_content_file = false;
	$content_file = file_get_contents(WPBD_PATH . "/theme/" . $select_theme . "/theme/gallery.html");
	if ($content_file && strlen($content_file) > 100){$get_content_file = true;}

	// Set thumb size
	if ($thumb_size == 2){
		$content_file = str_replace('col-sm-3 col-md-2 col-lg-1', 'col-sm-4 col-md-3 col-lg-2', $content_file);
	}

	// If category is set
	if (!empty($category)){
	
		// Convert categories
		switch($category) {
		case 'boys':
			$model_category = 'Boys';
			break;
		case 'couples':
			$model_category = 'Couples';
			break;
		case 'fetish':
			$model_category = 'Fetish Female';
			break;
		case 'girls':
			$model_category = 'Girls';
			break;
		case 'ladies':
			$model_category = 'Ladies';
			break;
		case 'lesbians':
			$model_category = 'Lesbians';
			break;
		case 'milf':
			$model_category = 'MILF';
			break;
		case 'transexual':
			$model_category = 'Transsexual';
			break;
		case 'threesome':
			$model_category = 'Threesome';
			break;
		}
	}
	else if ($settings_detail['display_filler_404'] == 1){

		// Convert categories
		switch($script_detail['not_found_category']) {
		case '98':
			$model_category = 'Boys';
			break;
		case '99':
			$model_category = 'Couples';
			break;
		case '100':
			$model_category = 'Fetish Female';
			break;
		case '101':
			$model_category = 'Girls';
			break;
		case '102':
			$model_category = 'Ladies';
			break;
		case '103':
			$model_category = 'Lesbians';
			break;
		case '104':
			$model_category = 'Transsexual';
			break;
		case '999':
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

	// Set path
	$cam_site_folder = '';

	if (IS_MULTI){

		if ($related_models == 1) {

			// [1] - Select MU
			$results = mysqli_query($maindb, "SELECT use_id FROM mu_settings WHERE entry_id='1'");
			$rows = mysqli_fetch_assoc($results);
			$use_id = $rows['use_id'];

			if ($use_id == 1){

				// Set path
				$cam_site_folder = '1/';
			}
			else {

				// Set path
				$cam_site_folder = 'xlovecam/';
			}
		}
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

	if (IS_MULTI){
		$online_file = WPBD_PATH . '/data/online_7.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	// Auto-content
	require_once WPBD_PATH . '/auto-content/xlovecam/cb.content.php';

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$result = file_get_contents($online_file);

		// Parse XML file
		$xml = simplexml_load_string($result);
		$performers = $xml->performer;

		if (!empty($performers)){
			foreach($performers as $items){

				if(!empty($model_name) && $items->categorie == $model_category && $items->screenname != $model_name){
					$i++;
				}
				else if(empty($model_name) && !empty($model_category) && $items->categorie == $model_category){
					$i++;
				}
				else if(empty($model_name) && empty($model_category)){
					$i++;
				}

				if(!empty($model_category) && !empty($model_name) && isset($items->screenname) && $items->screenname != $model_name && $items->categorie == $model_category && !in_array($items->screenname, $array_model) && $i >= $start && $i < $stop ||
				empty($model_category) && isset($items->screenname) && $items->screenname != $model_name && !in_array($items->screenname, $array_model) && $i >= $start && $i < $stop ||
				!empty($model_category) && empty($model_name) && $items->categorie == $model_category && !in_array($items->screenname, $array_model) && $i >= $start && $i < $stop){

					$gallery_click_link = null;
					if ($related_models == 1) {

						$following = '';
						if ($display_auto_urls == 1) {

							$titleres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->screenname'");
							$title_detail = mysqli_fetch_array($titleres);

							// Mysql DB failsafe
							if (empty($title_detail['spinned_url']) || empty($title_detail['spinned_title'])) {
								$auto_title = cb_create_title($items->screenname, $maindb, $auto_title_size, $title_detail);
								$model_url = $auto_title['model_url'];
							}
							else {
								$model_url = $title_detail['spinned_url'];
							}

							$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $model_url . '/';
						}
						else {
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

								// IF FOUND 
								if ($nameres && mysqli_num_rows($nameres) > 0) {

									$name_detail = mysqli_fetch_assoc($nameres);
									if(strpos($name_detail['blog_names'], ':NAME:')!==false){
										$name_detail['blog_names'] = str_replace(':NAME:', "" . str_replace('_', '-', strtolower($items->screenname)), $name_detail['blog_names']);
									}

									// SELECT QUERY
									$contres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items->screenname'");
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

										$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';

										mysqli_query($maindb, "UPDATE cb_content_blog_names SET used_time='1' WHERE entry_id='$name_detail[entry_id]'");
									}
									else {
										// If insert query was not successfull
										$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $items->screenname . '/';
									}
								}
							}

							// IF FOUND IN GALLERIES
							else {
								$gals_detail = mysqli_fetch_assoc($galres);
								$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
							}

							if(empty($gals_detail['gallery_name'])){

								$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $items->screenname . '/';
							}
						}
					}
					else {
						if ($select_aggregator == 1) {
							$gallery_click_link = $white_label_url . '' . $items->screenname . '/livechat';
						}
						else if ($select_aggregator == 2) {
							$gallery_click_link = $affiliate_url . $items->screenname;
						}
					}

					// IF HOTLINK PICS
					$model_img_path = null;
					if ($hotlink_pics == 1){
						$model_img_path = $items->thumblink;
					}
					else {
						// SELECT QUERY
						$imgres = mysqli_query($maindb, "SELECT model_img_path FROM cb_aggregator_content WHERE model_name='$items->screenname'");
						$img_detail = mysqli_fetch_array($imgres);
						if ($enable_sub_directory == 1) {
							$model_img_path = $sub_directory_folder . $img_detail['model_img_path'];
						}
						else {
							$model_img_path = $img_detail['model_img_path'];
						}
					}

					if(!empty($model_img_path)){

						// Remove second online
						$content_file = str_replace('#online# m - ', '', $content_file);
						$content_file = str_replace(' users', '', $content_file);

						// BUILD THE TABLE
						if ($get_content_file && strpos($content_file, '#url#')!==false && strpos($content_file, '#pic#')!==false){
							cb_build_div_gallery_custom($content_file, $gallery_click_link, $model_img_path, ucfirst($items->screenname), ucfirst($items->screenname), $class, $items->age, $items->seconds_online, $items->categorie, $following, $target);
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

function cb_gallery_featured_models_live_cs($model_name, $category, $max_thumbs, $script_detail, $settings_detail, $follow)
{
	global $maindb;

	// Set affiliate data
	$affiliate_url = cb_build_affiliate_url($script_detail, 'program', '1');
	$white_label_url = $script_detail['white_label_url'];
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
	$use_https = $script_detail['use_https'];

	// Validate theme file
	$get_content_file = false;
	$content_file = file_get_contents(WPBD_PATH . "/theme/" . $select_theme . "/theme/gallery.html");
	if ($content_file && strlen($content_file) > 100){$get_content_file = true;}

	// Set thumb size
	if ($thumb_size == 2){
		$content_file = str_replace('col-sm-3 col-md-2 col-lg-1', 'col-sm-4 col-md-3 col-lg-2', $content_file);
	}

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
		case '999':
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

	// Set path
	$cam_site_folder = '';

	if (IS_MULTI){

		if ($related_models == 1) {

			// [1] - Select MU
			$results = mysqli_query($maindb, "SELECT use_id FROM mu_settings WHERE entry_id='1'");
			$rows = mysqli_fetch_assoc($results);
			$use_id = $rows['use_id'];

			if ($use_id == 1){

				// Set path
				$cam_site_folder = '14/';
			}
			else {

				// Set path
				$cam_site_folder = 'camsoda/';
			}
		}
	}

	$i = 0;
	$x = 0;
	global $model_match;
	$datac = array();

	if(count($model_match) > 0){
		$start = 9;
		$stop = $max_thumbs + 9;
	}
	else if(count($model_match) < 1){
		$start = 0;
		$stop = $max_thumbs + 1;
	}

	if (IS_MULTI){
		$online_file = WPBD_PATH . '/data/online_14.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	// Auto-content
	require_once WPBD_PATH . '/auto-content/camsoda/cb.content.php';

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$result = file_get_contents($online_file);

		// Parse XML file
		$datac = json_decode($result, true);
		$performers = $datac['results'];

		if (!empty($performers)){
			foreach($performers as $items){

				$parts = parse_url($items[link]);
				parse_str($parts['query'], $query);
				$name_check = strtolower($query['model']);

				if(!empty($model_name) && $items['gender'] == $model_category && $name_check != $model_name){
					$i++;
				}
				else if(empty($model_name) && !empty($model_category) && $items['gender'] == $model_category){
					$i++;
				}
				else if(empty($model_name) && empty($model_category)){
					$i++;
				}

				if(!empty($model_category) && !empty($model_name) && isset($name_check) && $name_check != $model_name && $items['gender'] == $model_category && !in_array($name_check, $array_model) && $i >= $start && $i < $stop ||
				empty($model_category) && isset($name_check) && $name_check != $model_name && !in_array($name_check, $array_model) && $i >= $start && $i < $stop ||
				!empty($model_category) && empty($model_name) && $items['gender'] == $model_category && !in_array($name_check, $array_model) && $i >= $start && $i < $stop){

					$gallery_click_link = null;
					if ($related_models == 1) {

						$following = '';
						if ($display_auto_urls == 1) {

							$titleres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$name_check'");
							$title_detail = mysqli_fetch_array($titleres);

							// Mysql DB failsafe
							if (empty($title_detail['spinned_url']) || empty($title_detail['spinned_title'])) {
								$auto_title = cb_create_title($name_check, $maindb, $auto_title_size, $title_detail);
								$model_url = $auto_title['model_url'];
							}
							else {
								$model_url = $title_detail['spinned_url'];
							}

							$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $model_url . '/';
						}
						else {
							// SELECT FROM GALLERIES
							$galres = mysqli_query($maindb, "SELECT * FROM cb_galleries WHERE model_name='$name_check' AND cam_site='7'");

							// IF NOT FOUND IN GALLERIES
							if (!$galres || !mysqli_num_rows($galres)) {

								// Set gender
								switch($items['gender']) {
								case 'f':
									$model_orientation = 'straight';
									break;
								case 'm':
									$model_orientation = 'gay';
									break;
								case 'c':
									$model_orientation = 'straight';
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
										$name_detail['blog_names'] = str_replace(':NAME:', "" . str_replace('_', '-', strtolower($name_check)), $name_detail['blog_names']);
									}

									// SELECT QUERY
									$contres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$name_check'");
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

										$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';

										mysqli_query($maindb, "UPDATE cb_content_blog_names SET used_time='1' WHERE entry_id='$name_detail[entry_id]'");
									}
									else {
										// If insert query was not successfull
										$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $name_check . '/';
									}
								}
							}

							// IF FOUND IN GALLERIES
							else {
								$gals_detail = mysqli_fetch_assoc($galres);
								$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
							}

							if(empty($gals_detail['gallery_name'])){

								$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $name_check . '/';
							}
						}
					}
					else {
						if ($select_aggregator == 1) {
							$gallery_click_link = $white_label_url . '' . $name_check . '/livechat';
						}
						else if ($select_aggregator == 2) {
							$gallery_click_link = str_replace('MODEL_NAME', $name_check, $affiliate_url);
						}
					}

					// IF HOTLINK PICS
					$model_img_path = null;
					if ($hotlink_pics == 1){
						$model_img_path = $items['thumb'];
					}
					else {
						// SELECT QUERY
						$imgres = mysqli_query($maindb, "SELECT model_img_path FROM cb_aggregator_content WHERE model_name='$name_check'");
						$img_detail = mysqli_fetch_array($imgres);
						if ($enable_sub_directory == 1) {
							$model_img_path = $sub_directory_folder . $img_detail['model_img_path'];
						}
						else {
							$model_img_path = $img_detail['model_img_path'];
						}
					}

					if(!empty($model_img_path)){

						$content_file = str_replace('id="image-index"', 'id="image-index-sbr"', $content_file);

						// Remove second online
						$content_file = str_replace('#min# m - ', '', $content_file);
						$content_file = str_replace('#online# m - ', '', $content_file);

						// BUILD THE TABLE
						if ($get_content_file && strpos($content_file, '#url#')!==false && strpos($content_file, '#pic#')!==false){
				                     cb_build_div_gallery_custom($content_file, $gallery_click_link, $model_img_path, ucfirst($name_check), ucfirst($name_check), $class, $items[age], $items[viewers], $items[viewers], $following, $target);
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

function cb_gallery_featured_models_live_sc($model_name, $category, $max_thumbs, $script_detail, $settings_detail, $follow)
{
	global $maindb;

	// Set affiliate data
	$affiliate_url = cb_build_affiliate_url($script_detail, 'program', '1');
	$white_label_url = $script_detail['white_label_url'];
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
	$use_https = $script_detail['use_https'];

	// Validate theme file
	$get_content_file = false;
	$content_file = file_get_contents(WPBD_PATH . "/theme/" . $select_theme . "/theme/gallery.html");
	if ($content_file && strlen($content_file) > 100){$get_content_file = true;}

	// Set thumb size
	if ($thumb_size == 2){
		$content_file = str_replace('col-sm-3 col-md-2 col-lg-1', 'col-sm-4 col-md-3 col-lg-2', $content_file);
	}

	// If category is set
	$model_category = array();
	if (!empty($category)){
	
		// Convert categories
		switch($category) {
		case 'female':
			$model_category = array('female');
			break;
		case 'male':
			$model_category = array('male', 'males');
			break;
		case 'couple':
			$model_category = array('maleFemale', 'females');
			break;
		case 'trans':
			$model_category = array('tranny', 'trannies', 'maleTranny', 'femaleTranny');
			break;
		}
	}
	else if ($settings_detail['display_filler_404'] == 1){

		// Convert categories
		switch($script_detail['not_found_category']) {
		case '1':
			$model_category = array('female');
			break;
		case '2':
			$model_category = array('male', 'males');
			break;
		case '3':
			$model_category = array('maleFemale', 'females');
			break;
		case '4':
			$model_category = array('tranny', 'trannies', 'maleTranny', 'femaleTranny');
			break;
		case '999':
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

	// Set path
	$cam_site_folder = '';

	if (IS_MULTI){

		if ($related_models == 1) {

			// [1] - Select MU
			$results = mysqli_query($maindb, "SELECT use_id FROM mu_settings WHERE entry_id='1'");
			$rows = mysqli_fetch_assoc($results);
			$use_id = $rows['use_id'];

			if ($use_id == 1){

				// Set path
				$cam_site_folder = '15/';
			}
			else {

				// Set path
				$cam_site_folder = 'stripchat/';
			}
		}
	}

	$i = 0;
	$x = 0;
	global $model_match;
	$datac = array();

	if(count($model_match) > 0){
		$start = 9;
		$stop = $max_thumbs + 9;
	}
	else if(count($model_match) < 1){
		$start = 0;
		$stop = $max_thumbs + 1;
	}

	if (IS_MULTI){
		$online_file = WPBD_PATH . '/data/online_15.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	// Auto-content
	require_once WPBD_PATH . '/auto-content/stripchat/cb.content.php';

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$result = file_get_contents($online_file);

		// Parse XML file
		$datac = json_decode($result, true);
		$performers = $datac['models'];

		if (!empty($performers)){
			foreach($performers as $items){

				if(!empty($model_name) && in_array($items[gender], $model_category) && $items[username] != $model_name){
					$i++;
				}
				else if(empty($model_name) && !empty($model_category) && in_array($items[gender], $model_category)){
					$i++;
				}
				else if(empty($model_name) && empty($model_category)){
					$i++;
				}

				if(!empty($model_category) && !empty($model_name) && isset($items[username]) && $items[username] != $model_name && in_array($items[gender], $model_category) && !in_array($items[username], $array_model) && $i >= $start && $i < $stop ||
				empty($model_category) && isset($items[username]) && $items[username] != $model_name && !in_array($items[username], $array_model) && $i >= $start && $i < $stop ||
				!empty($model_category) && empty($model_name) && in_array($items[gender], $model_category) && !in_array($items[username], $array_model) && $i >= $start && $i < $stop){

					$gallery_click_link = null;
					if ($related_models == 1) {

						$following = '';
						if ($display_auto_urls == 1) {

							$titleres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items[username]'");
							$title_detail = mysqli_fetch_array($titleres);

							// Mysql DB failsafe
							if (empty($title_detail['spinned_url']) || empty($title_detail['spinned_title'])) {
								$auto_title = cb_create_title($items[username], $maindb, $auto_title_size, $title_detail);
								$model_url = $auto_title['model_url'];
							}
							else {
								$model_url = $title_detail['spinned_url'];
							}

							$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $model_url . '/';
						}
						else {
							// SELECT FROM GALLERIES
							$galres = mysqli_query($maindb, "SELECT * FROM cb_galleries WHERE model_name='$items[username]' AND cam_site='7'");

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

								// IF FOUND 
								if ($nameres && mysqli_num_rows($nameres) > 0) {

									$name_detail = mysqli_fetch_assoc($nameres);
									if(strpos($name_detail['blog_names'], ':NAME:')!==false){
										$name_detail['blog_names'] = str_replace(':NAME:', "" . str_replace('_', '-', strtolower($items[username])), $name_detail['blog_names']);
									}

									// SELECT QUERY
									$contres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$items[username]'");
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

										$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $name_detail['blog_names'] . '/';

										mysqli_query($maindb, "UPDATE cb_content_blog_names SET used_time='1' WHERE entry_id='$name_detail[entry_id]'");
									}
									else {
										// If insert query was not successfull
										$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $items[username] . '/';
									}
								}
							}

							// IF FOUND IN GALLERIES
							else {
								$gals_detail = mysqli_fetch_assoc($galres);
								$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $gals_detail['gallery_name'] . '/';
							}

							if(empty($gals_detail['gallery_name'])){

								$gallery_click_link = $current_url . $sub_directory_folder . $gallery_folder . $cam_site_folder . $items[username] . '/';
							}
						}
					}
					else {
						if ($select_aggregator == 1) {
							$gallery_click_link = $white_label_url . '' . $items[username] . '/livechat';
						}
						else if ($select_aggregator == 2) {
							$gallery_click_link = str_replace('MODEL_NAME', $items[username], $affiliate_url);
						}
					}

					// IF HOTLINK PICS
					$model_img_path = null;
					if ($hotlink_pics == 1){
						$model_img_path = $items['previewUrlThumbBig'];
					}
					else {
						// SELECT QUERY
						$imgres = mysqli_query($maindb, "SELECT model_img_path FROM cb_aggregator_content WHERE model_name='$items[username]'");
						$img_detail = mysqli_fetch_array($imgres);
						if ($enable_sub_directory == 1) {
							$model_img_path = $sub_directory_folder . $img_detail['model_img_path'];
						}
						else {
							$model_img_path = $img_detail['model_img_path'];
						}
					}

					if(!empty($model_img_path)){

						$content_file = str_replace('id="image-index"', 'id="image-index-sbr"', $content_file);

						// BUILD THE TABLE
						if ($get_content_file && strpos($content_file, '#url#')!==false && strpos($content_file, '#pic#')!==false){
							cb_build_div_gallery_custom($content_file, $gallery_click_link, $model_img_path, ucfirst($items[username]), ucfirst($items[username]), $class, $items->age, $items->seconds_online, $items['gender'], $following, $target);
						}
					}
				}
			}
		}
	}
}

?>