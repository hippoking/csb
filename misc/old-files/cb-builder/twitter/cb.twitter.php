<?php

// Set display errors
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
 * @copyright 2016 Online Twitter Poster
 * @license See license agreement in license.txt
 * @version 2.10
 * @link http://www.roboscripts.net/
 * @file available since Release 1.00
 */

// Required files
require_once dirname(dirname(__FILE__)) . '/cb.init.php';
require_once WPBD_PATH . '/includes/admin_generic.php';
require_once WPBD_PATH . '/includes/content_functions.php';
require_once WPBD_PATH . '/twitter/library/twitteroauth.php';
require_once WPBD_PATH . '/twitter/includes/main_functions.php';
require_once WPBD_PATH . '/twitter/includes/content_functions.php';
require_once WPBD_PATH . '/cb.multi.php';

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_select_online_models($count, $entry_ids, $cam_site)
{
	global $maindb;

	// [0] -  Select script settings
	$scrtres = mysqli_query($maindb, "SELECT image_folder, use_https FROM cb_script_settings WHERE entry_id='1'");
	$script_detail = mysqli_fetch_assoc($scrtres);
	$image_folder = $script_detail['image_folder'];
	$use_https = $script_detail['use_https'];

	// Mysql DB failsafe
	if (!$scrtres || !mysqli_num_rows($scrtres) || empty($image_folder)) {
		echo "No script settings\n";
		cb_write_errors('No script settings', 'cb.twitter.php');
		return false;
	}

	if (substr_count($image_folder, '/') < 2) {
		echo "Wrong img path\n";
		cb_write_errors('Wrong img path', 'cb.twitter.php');
		return false;
	}

	// [1] -  Select category targeting
	$array_catego = array();
	$catres = mysqli_query($maindb, "SELECT targeting_category FROM cb_category_twitter WHERE account_id='$entry_ids'");
	while ($cat_detail = mysqli_fetch_array($catres)) {
		$array_catego[] = $cat_detail['targeting_category'];
	}

	// Validate cat targeting
	$check_categories = 0;
	if (count($array_catego) > 0) {
		$i = 0;
		$check_categories = 1;
		$num_items = count($array_catego);
		foreach($array_catego as $items){
  			if(++$i === $num_items) {
 				$q .= "category_slug='$items'";
  			}
			else {
				$q .= "category_slug='$items' OR ";
  			}
		}

		$query = "AND " . "({$q})";
	}
	else {
 		$query = "";
	}

	// [2] -  Select categgory slug and orientation
	$catres = mysqli_query($maindb, "SELECT category_slug, category_orientation FROM cb_categories WHERE cam_site='$cam_site' " . $query . " ORDER BY RAND()");
	$cat_detail = mysqli_fetch_assoc($catres);
	$category_slug = $cat_detail['category_slug'];
	$category_orientation = $cat_detail['category_orientation'];

	// Mysql DB failsafe
	if (!$catres || !mysqli_num_rows($catres) || empty($category_slug) || empty($category_orientation)) {
		echo "No category details found\n";
		cb_write_messages('No category details found', 'cb.twitter.php');
		return false;
	}

	switch($cam_site){

	// Chaturbate & Camgasm
	case '1':
	case '6':

		// Set gender
		switch($category_slug) {
		case 'female':
			$content_category = 'f';
			break;
		case 'male':
			$content_category = 'm';
			break;
		case 'couple':
			$content_category = 'c';
			break;
		case 'trans':
			$content_category = 's';
			break;
		}
		break;

	// Bongacams
	case '2':

		// Set gender
		switch($category_slug) {
		case 'females':
			$content_category = 'Female';
			break;

		case 'lesbians':
			$content_category = 'Couple Female + Female';
			break;

		case 'couples':
			$content_category = 'Couple Female + Male';
			break;

		case 'males':
			$content_category = 'Male';
			break;

		case 'male-couples':
			$content_category = 'Couple Male + Male';
			break;

		case 'transsexuals':
			$content_category = 'Trans';
			break;

		case 'transsexual-couples':
			$content_category = 'Couple Trans + Trans';
			break;
		}
		break;

	// LiveJasmin
	case '3':
	case '10':
	case '11':
	case '12':
	case '13':

		$category_slug = str_replace('hot-flirt', 'hot flirt', $category_slug);
		$category_slug = str_replace('soul-mate', 'soul mate', $category_slug);
		$category_slug = str_replace('mature-woman', 'mature', $category_slug);
		$category_slug = str_replace('boy-for-girl', 'boy', $category_slug);
		$category_slug = str_replace('transgendered', 'transgender', $category_slug);
		break;

	// Xlovecam
	case '7':

		// Set gender
		switch($category_slug) {
		case 'boys':
			$content_category = 'Boys';
			break;
		case 'couples':
			$content_category = 'Couples';
			break;
		case 'fetish':
			$content_category = 'Fetish Female';
			break;
		case 'girls':
			$content_category = 'Girls';
			break;
		case 'ladies':
			$content_category = 'Ladies';
			break;
		case 'lesbians':
			$content_category = 'Lesbians';
			break;
		case 'milf':
			$content_category = 'MILF';
			break;
		case 'transexual':
			$content_category = 'Transsexual';
			break;
		case 'threesome':
			$content_category = 'Threesome';
			break;
		}
		break;

	// Camsoda
	case '14':

		// Set gender
		switch($category_slug) {
		case 'female':
			$content_category = 'f';
			break;
		case 'male':
			$content_category = 'm';
			break;
		case 'couple':
			$content_category = 'c';
			break;
		case 'trans':
			$content_category = 's';
			break;
		}
		break;

	// Stripchat
	case '15':

		// Set gender
		switch($category_slug) {
		case 'female':
			$content_category = 'female';
			break;
		case 'male':
			$content_category = 'male';
			break;
		case 'couple':
			$content_category = 'maleFemale';
			break;
		case 'trans':
			$content_category = 'tranny';
			break;
		}
		break;
	}

	echo "\n==============================\n";
	echo "[{$count}] - CATEGORY\n";
	echo "------------------------------\n";
	echo "Category: $category_slug\n";
	echo "Category: $content_category\n";
	echo "Orientation: $category_orientation\n";
	echo "==============================\n";

	// Cam site
	switch($cam_site){

	// Chaturbate
	case '1':

		// Select random model content
		$model_data = cb_get_model_content_twitter_cb($content_category);
		$model_name = $model_data['name'][0];
		$model_thumbnail = $model_data['thumbnail'][0];
		$model_data['model_bio_chat_room_url'] = $model_data['chat_room_url'][0];
		$model_data['model_bio_chat_room_url_revshare'] = $model_data['chat_room_url_revshare'][0];
		break;

	// Bongacams
	case '2':

		// Select random model content
		$model_data = cb_get_model_content_twitter_bc($content_category, $use_https);
		$model_name = $model_data['name'][0];
		$model_thumbnail = "http:" . $model_data['thumbnail'][0];
		$model_data['model_bio_chat_room_url_revshare'] = $model_data['model_bio_chat_room_url_revshare'][0];
		break;

	// Livejasmin
	case '3':

		// Select random model content
		$model_data = cb_get_model_content_twitter_lj($category_slug, '3');
		$model_name = $model_data['name'][0];
		$model_thumbnail = $model_data['thumbnail'][0];
		$model_data['model_bio_age'] = $model_data['model_bio_age'][0];
		break;

	case '10':

		// Select random model content
		$model_data = cb_get_model_content_twitter_lj($category_slug, '10');
		$model_name = $model_data['name'][0];
		$model_thumbnail = $model_data['thumbnail'][0];
		$model_data['model_bio_age'] = $model_data['model_bio_age'][0];
		break;

	case '11':

		// Select random model content
		$model_data = cb_get_model_content_twitter_lj($category_slug, '11');
		$model_name = $model_data['name'][0];
		$model_thumbnail = $model_data['thumbnail'][0];
		$model_data['model_bio_age'] = $model_data['model_bio_age'][0];
		break;

	case '12':

		// Select random model content
		$model_data = cb_get_model_content_twitter_lj($category_slug, '12');
		$model_name = $model_data['name'][0];
		$model_thumbnail = $model_data['thumbnail'][0];
		$model_data['model_bio_age'] = $model_data['model_bio_age'][0];
		break;

	// Livesexasian
	case '13':

		// Select random model content
		$model_data = cb_get_model_content_twitter_lvsa($category_slug);
		$model_name = $model_data['name'][0];
		$model_thumbnail = $model_data['thumbnail'][0];
		$model_data['model_bio_age'] = $model_data['model_bio_age'][0];
		break;

	// Streamate
	case '5':

		// Select random model content
		$model_data = cb_get_model_content_twitter_sm($category_slug, '5');
		$model_name = $model_data['name'][0];
		$model_thumbnail = $model_data['thumbnail'];
		break;

	case '8':

		// Select random model content
		$model_data = cb_get_model_content_twitter_sm($category_slug, '8');
		$model_name = $model_data['name'][0];
		$model_thumbnail = $model_data['thumbnail'];
		break;

	case '9':

		// Select random model content
		$model_data = cb_get_model_content_twitter_sm($category_slug, '9');
		$model_name = $model_data['name'][0];
		$model_thumbnail = $model_data['thumbnail'];
		break;

	// Camgasm
	case '6':

		// Select random model content
		$model_data = cb_get_model_content_twitter_cg($content_category);
		$model_name = $model_data['name'][0];
		$model_thumbnail = $model_data['thumbnail'][0];
		$model_data['model_bio_chat_room_url'] = $model_data['chat_room_url'][0];
		$model_data['model_bio_chat_room_url_revshare'] = $model_data['chat_room_url_revshare'][0];
		break;

	// Xlovecam
	case '7':

		// Select random model content
		$model_data = cb_get_model_content_twitter_xc($content_category);
		$model_name = $model_data['name'][0];
		$model_thumbnail = $model_data['thumbnail'][0];
		break;

	// Camsoda
	case '14':

		// Select random model content
		$model_data = cb_get_model_content_twitter_cs($content_category);
		$model_name = $model_data['name'];
		$model_thumbnail = $model_data['thumbnail'];
		$model_data['model_bio_chat_room_url_revshare'] = $model_data['chat_room_url_revshare'];
		break;

	// Stripchat
	case '15':

		// Select random model content
		$model_data = cb_get_model_content_twitter_sc($content_category);
		$model_name = $model_data['name'];
		$model_thumbnail = $model_data['thumbnail'];
		break;
	}

	// Mysql DB failsafe
	if (empty($model_name) || empty($model_thumbnail)) {
		echo "No models available\n";
		cb_write_messages('No models available', 'cb.twitter.php');
		return false;
	}

	echo "\n==============================\n";
	echo "[{$count}] - CATEGORY\n";
	echo "------------------------------\n";
	echo "Name: $model_name\n";
	echo "Thumbnail: $model_thumbnail\n";
	echo "==============================\n";

	// Mysql DB failsafe
	if (!empty($model_thumbnail)) {

		// Set image path
		$model_image_path = dirname(dirname(dirname(__FILE__))) . $image_folder;

		// Cam site
		switch($cam_site){

		// Chaturbate & Camgasm
		case '1':
		case '6':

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
			break;

		// Bongacams
		case '2':

			// Set image path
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
			break;

		// Livejasmin
		case '3':
		case '10':
		case '11':
		case '12':
		case '13':

			// Set image path
			$img_target = 'http:' . $model_thumbnail;
			$url_arr = explode ('/', $img_target);
			$ct = count($url_arr);
			$img_number = $url_arr[$ct-1];
			$time_stamp = time();

			// Generate unique image name
			$img_name_clean = substr($img_number, 0, strpos($img_number, '.'));
			$code_img = uniqid("$time_stamp$img_name_clean", true);
			$img_name = md5($code_img);
			$img_name = $img_name . ".jpg";
			break;

		// Streamate
		case '5':
		case '8':
		case '9':

			// Set image path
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
			break;

		// Xlovecam
		case '7':

			// Set image name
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
			break;

		// Camsoda
		case '14':

			// Set image path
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

			// Clean
			$img_name = substr($img_name, 0, strrpos($img_name, "?"));

			break;

		// Stripchat
		case '15':

			// Set image path
			$img_target = $model_thumbnail;
			$time_stamp = time();

			// Generate unique image name
			$img_name_clean = $model_thumbnail;
			$img_type = "jpeg";
			$code_img = uniqid("$time_stamp$img_name_clean", true);
			$img_name = md5($code_img);
			$img_name = $img_name . "." . $img_type;

			break;
		}

		$path_img = $model_image_path . $img_name;
		$model_thumbnail = $model_image_path . $img_name;
		$delete_image = true;

		if (!cb_download_images_twitter($img_target, $path_img)){
			echo "Cannot download thumbnail\n";
			cb_write_messages('Cannot download thumbnail', 'cb.twitter.php');

			// Update Stats
			$current_time = time();
			mysqli_query($maindb, "UPDATE cb_twitter_settings SET last_tweet='$current_time' WHERE entry_id='$model_id'");

			return false;
		}
	}

	switch($cam_site){

	// Livejasmin
	case '3':
	case '10':
	case '11':
	case '12':
	case '13':

		$category_slug = str_replace('hot flirt', 'hot-flirt', $category_slug);
		$category_slug = str_replace('soul mate', 'soul-mate', $category_slug);
		$category_slug = str_replace('mature', 'mature-woman', $category_slug);
		$category_slug = str_replace('boy', 'boy-for-girl', $category_slug);
		$category_slug = str_replace('transgender', 'transgendered', $category_slug);
		break;
	}

	return array ('model_data' => $model_data, 'model_name' => $model_name, 'model_category' => $category_slug, 'model_orientation' => $category_orientation, 'model_thumbnail' => $path_img, 'delete_image' => $delete_image);
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_tweet_by_models($count, $download, $cam_site)
{
	global $maindb;

	// [0] -  Select script settings
	$scrtres = mysqli_query($maindb, "SELECT image_folder FROM cb_script_settings WHERE entry_id='1'");
	$script_detail = mysqli_fetch_assoc($scrtres);
	$image_folder = $script_detail['image_folder'];

	// Mysql DB failsafe
	if (!$scrtres || !mysqli_num_rows($scrtres) || empty($image_folder)) {
		echo "No script settings\n";
		cb_write_errors('No script settings', 'cb.twitter.php');
		return false;
	}

	if (substr_count($image_folder, '/') < 2) {
		echo "Wrong img path\n";
		cb_write_errors('Wrong img path', 'cb.twitter.php');
		return false;
	}

	// [1] -  Select model with same category which came online in the last 15 mins
	$mdlres = mysqli_query($maindb, "SELECT * FROM cb_tweet_by_models WHERE is_online='1' AND last_offline_time!='0' AND last_offline_time > (last_online_time - 900) ORDER BY last_tweet_time ASC LIMIT 1");

	// Mysql DB failsafe
	if (!$mdlres || !mysqli_num_rows($mdlres)) {
		$mdlres = null;
		$just_got_online = 0;
		$mdlres = mysqli_query($maindb, "SELECT * FROM cb_tweet_by_models WHERE is_online='1' ORDER BY last_tweet_time ASC LIMIT 1");
	}
	else {
		$just_got_online = 1;
	}

	echo "\n==============================\n";
	echo "[{$count}] - JUST ONLINE\n";
	echo "------------------------------\n";
	echo "Status: $just_got_online\n";
	echo "==============================\n";

	$model_detail = mysqli_fetch_assoc($mdlres);
	$model_id = $model_detail['entry_id'];
	$model_name = $model_detail['model_name'];
	$model_thumbnail = $model_detail['model_img_path'];
	$thumbnail_to_download = $model_detail['model_thumbnail'];
	$model_category = $model_detail['model_category'];

	echo "\n==============================\n";
	echo "[{$count}] - TWEET BY MODEL\n";
	echo "------------------------------\n";
	echo "Model ID: $model_id\n";
	echo "Model Name: " . $model_name . "\n";
	echo "Model Img: " . $model_thumbnail . "\n";
	echo "Model Thumb: " . $thumbnail_to_download . "\n";
	echo "Model Cat: " . $model_category . "\n";
	echo "==============================\n";

	// Mysql DB failsafe
	if (!$mdlres || !mysqli_num_rows($mdlres) || !is_numeric($model_id) || empty($model_name) || !is_numeric($model_category)) {
		echo "No tweet by models available\n";
		cb_write_messages('No tweet by models available', 'cb.twitter.php');
		return false;
	}

	if (empty($model_thumbnail)) {

		// [2] -  Select model array
		$delete_image = false;
		$cntsres = mysqli_query($maindb, "SELECT model_img_path FROM cb_aggregator_content WHERE model_name='$model_name'");
		$model_details = mysqli_fetch_array($cntsres);
		$model_thumbnail = $model_details['model_img_path'];

		// Mysql DB failsafe
		if (!$cntsres || !mysqli_num_rows($cntsres) || empty($model_thumbnail)) {

			// Set image path
			$model_image_path = dirname(dirname(dirname(__FILE__))) . $image_folder;

			// Cam site
			switch($cam_site){

			// Chaturbate & Camgasm
			case '1':
			case '6':

				// Set image path
				$img_target = $thumbnail_to_download;
				$url_arr = explode ('/', $img_target);
				$ct = count($url_arr);
				$img_number = $url_arr[$ct-1];
				$time_stamp = time();
				$img_number = strtok($img_number, '.jpg');

				// Generate unique image name
				$code_img = uniqid("$time_stamp$img_number", true);
				$img_name = md5($code_img);
				$img_name = $img_name . ".jpeg";
				break;

			// Bongacams
			case '2':

				// Set image path
				$img_target = $thumbnail_to_download;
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
				break;

			// Livejasmin
			case '3':
			case '10':
			case '11':
			case '12':
			case '13':

				// Set image path
				$img_target = 'http:' . $thumbnail_to_download;
				$url_arr = explode ('/', $img_target);
				$ct = count($url_arr);
				$img_number = $url_arr[$ct-1];
				$time_stamp = time();

				// Generate unique image name
				$img_name_clean = substr($img_number, 0, strpos($img_number, '.'));
				$code_img = uniqid("$time_stamp$img_name_clean", true);
				$img_name = md5($code_img);
				$img_name = $img_name . ".jpg";
				break;

			// Streamate
			case '5':
			case '8':
			case '9':

				// Set image path
				$img_target = $thumbnail_to_download;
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
				break;

			// Xlovecam
			case '7':

				// Set image path
				$img_target = $thumbnail_to_download;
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
				break;

			// Camsoda
			case '14':

				// Set image path
				$img_target = $thumbnail_to_download;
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

				// Clean
				$img_name = substr($img_name, 0, strrpos($img_name, "?"));

				break;

			// Stripchat
			case '15':

				// Set image path
				$img_target = $thumbnail_to_download;
				$time_stamp = time();

				// Generate unique image name
				$img_name_clean = $model_thumbnail;
				$img_type = "jpeg";
				$code_img = uniqid("$time_stamp$img_name_clean", true);
				$img_name = md5($code_img);
				$img_name = $img_name . "." . $img_type;

				break;
			}

			$path_img = $model_image_path . $img_name;
			$model_thumbnail = $model_image_path . $img_name;
			$delete_image = true;

			if (!cb_download_images_twitter($img_target, $path_img)){
				echo "Cannot download thumbnail for TBM\n";
				cb_write_messages('Cannot download thumbnail for TBM', 'cb.twitter.php');

				// Update Stats
				$current_time = time();
				mysqli_query($maindb, "UPDATE cb_twitter_settings SET last_tweet='$current_time' WHERE entry_id='$model_id'");

				return false;
			}
		}
	}

	return array ('model_name' => $model_name, 'model_thumbnail' => $model_thumbnail, 'model_category' => $model_category, 'just_got_online' => $just_got_online, 'delete_image' => $delete_image);
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_affiliate_link($settings_details, $data, $model_name, $cam_site)
{
	// Set cam site
	switch($cam_site){

	// Chaturbate & Camgasm
	case '1':
	case '6':

		// Set program
		if ($settings_details['select_aggregator'] == 1) {

			if (!empty($settings_details['tracking_code'])) {
				$gallery_click_link = $settings_details['white_label_url'] . $model_name . '/?track=' . $settings_details['tracking_code'];
			}
			else {
				$gallery_click_link = $settings_details['white_label_url'] . $model_name . '/';
			}
		}
		else if ($settings_details['select_aggregator'] == 2) {

			switch($settings_details['program_type']){
			case '1':
				$gallery_click_link = $data['model_bio_chat_room_url'];
				break;

			case '2':
				$gallery_click_link = $data['model_bio_chat_room_url_revshare'];
				break;
			}
		}
		break;

	// Bongacams
	case '2':

		// Set program
		if ($settings_details['select_aggregator'] == 1) {
			$gallery_click_link = $settings_details['white_label_url'] . $model_name;
		}
		else if ($settings_details['select_aggregator'] == 2) {
			$gallery_click_link = $data['model_bio_chat_room_url_revshare'];
		}
		break;

	// LiveJasmin
	case '3':

		// Set program
		if ($settings_details['select_aggregator'] == 1) {
			$gallery_click_link = $settings_details['white_label_url'] . 'chat/' . $model_name . '';
		}
		else if ($settings_details['select_aggregator'] == 2) {

			switch($settings_details['program_type']){
			case '1':
				$gallery_click_link = 'http://jmp.awempire.com/?siteId=jasmin&categoryName=&pageName=freechat&performerName=' . $model_name . '&prm[psid]=' . $settings_details['affiliate_url'] . '&prm[pstool]=205_1&prm[psprogram]=pps&prm[campaign_id]=&subAffId={SUBAFFID}';
				break;

			case '2':
				$gallery_click_link = 'http://jmp.awempire.com/?siteId=jasmin&categoryName=&pageName=freechat&performerName=' . $model_name . '&prm[psid]=' . $settings_details['affiliate_url'] . '&prm[pstool]=205_1&prm[psprogram]=revs&prm[campaign_id]=&subAffId={SUBAFFID}';
				break;
			}
		}
		break;

	// Cameraboys
	case '10':

		// Set program
		if ($settings_details['select_aggregator'] == 1) {
			$gallery_click_link = $settings_details['white_label_url'] . 'chat/' . $model_name . '';
		}
		else if ($settings_details['select_aggregator'] == 2) {

			switch($settings_details['program_type']){
			case '1':
				$gallery_click_link = 'http://jmp.awempire.com/?siteId=cmb&categoryName=&pageName=freechat&performerName=' . $model_name . '&prm[psid]=' . $settings_details['affiliate_url'] . '&prm[pstool]=205_1&prm[psprogram]=pps&prm[campaign_id]=&subAffId={SUBAFFID}';
				break;

			case '2':
				$gallery_click_link = 'http://jmp.awempire.com/?siteId=cmb&categoryName=&pageName=freechat&performerName=' . $model_name . '&prm[psid]=' . $settings_details['affiliate_url'] . '&prm[pstool]=205_1&prm[psprogram]=revs&prm[campaign_id]=&subAffId={SUBAFFID}';
				break;
			}
		}
		break;

	// MyTrannycams
	case '11':

		// Set program
		if ($settings_details['select_aggregator'] == 1) {
			$gallery_click_link = $settings_details['white_label_url'] . 'chat/' . $model_name . '';
		}
		else if ($settings_details['select_aggregator'] == 2) {

			switch($settings_details['program_type']){
			case '1':
				$gallery_click_link = 'http://jmp.awempire.com/?siteId=myt&categoryName=&pageName=freechat&performerName=' . $model_name . '&prm[psid]=' . $settings_details['affiliate_url'] . '&prm[pstool]=205_1&prm[psprogram]=pps&prm[campaign_id]=&subAffId={SUBAFFID}';
				break;

			case '2':
				$gallery_click_link = 'http://jmp.awempire.com/?siteId=myt&categoryName=&pageName=freechat&performerName=' . $model_name . '&prm[psid]=' . $settings_details['affiliate_url'] . '&prm[pstool]=205_1&prm[psprogram]=revs&prm[campaign_id]=&subAffId={SUBAFFID}';
				break;
			}
		}
		break;

	// Maturescam
	case '12':

		// Set program
		if ($settings_details['select_aggregator'] == 1) {
			$gallery_click_link = $settings_details['white_label_url'] . 'chat/' . $model_name . '';
		}
		else if ($settings_details['select_aggregator'] == 2) {

			switch($settings_details['program_type']){
			case '1':
				$gallery_click_link = 'http://jmp.awempire.com/?siteId=mtc&categoryName=&pageName=freechat&performerName=' . $model_name . '&prm[psid]=' . $settings_details['affiliate_url'] . '&prm[pstool]=205_1&prm[psprogram]=pps&prm[campaign_id]=&subAffId={SUBAFFID}';
				break;

			case '2':
				$gallery_click_link = 'http://jmp.awempire.com/?siteId=mtc&categoryName=&pageName=freechat&performerName=' . $model_name . '&prm[psid]=' . $settings_details['affiliate_url'] . '&prm[pstool]=205_1&prm[psprogram]=revs&prm[campaign_id]=&subAffId={SUBAFFID}';
				break;
			}
		}
		break;

	// Livesexasian
	case '13':

		// Set program
		if ($settings_details['select_aggregator'] == 1) {
			$gallery_click_link = $settings_details['white_label_url'] . 'chat/' . $model_name . '';
		}
		else if ($settings_details['select_aggregator'] == 2) {

			switch($settings_details['program_type']){
			case '1':
				$gallery_click_link = 'http://jmp.awempire.com/?siteId=las&categoryName=&pageName=freechat&performerName=' . $model_name . '&prm[psid]=' . $settings_details['affiliate_url'] . '&prm[pstool]=205_1&prm[psprogram]=pps&prm[campaign_id]=&subAffId={SUBAFFID}';
				break;

			case '2':
				$gallery_click_link = 'http://jmp.awempire.com/?siteId=las&categoryName=&pageName=freechat&performerName=' . $model_name . '&prm[psid]=' . $settings_details['affiliate_url'] . '&prm[pstool]=205_1&prm[psprogram]=revs&prm[campaign_id]=&subAffId={SUBAFFID}';
				break;
			}
		}
		break;

	// Streamate
	case '5':

		// Set program
		if ($settings_details['select_aggregator'] == 1) {
			$gallery_click_link = $settings_details['white_label_url'] . 'cam/' . $model_name . '/';
		}
		else if ($settings_details['select_aggregator'] == 2) {
			$gallery_click_link = 'http://www.streamate.com/cam/' . $model_name . '/' . '?AFNO=' . $settings_details['affiliate_url'] . '&UHNSMTY=303';
		}
		break;

	// Streamen
	case '8':

		// Set program
		if ($settings_details['select_aggregator'] == 1) {
			$gallery_click_link = $settings_details['white_label_url'] . 'cam/' . $model_name . '/';
		}
		else if ($settings_details['select_aggregator'] == 2) {
			$gallery_click_link = 'http://www.streamen.com/cam/' . $model_name . '/' . '?AFNO=' . $settings_details['affiliate_url'] . '&UHNSMTY=303';
		}
		break;

	// TSmate
	case '9':

		// Set program
		if ($settings_details['select_aggregator'] == 1) {
			$gallery_click_link = $settings_details['white_label_url'] . 'cam/' . $model_name . '/';
		}
		else if ($settings_details['select_aggregator'] == 2) {
			$gallery_click_link = 'http://www.tsmate.com/cam/' . $model_name . '/' . '?AFNO=' . $settings_details['affiliate_url'] . '&UHNSMTY=303';
		}
		break;

	// Xlovecam
	case '7':

		// Set program
		if ($settings_details['select_aggregator'] == 1) {
			$gallery_click_link = $settings_details['white_label_url'] . '' . $model_name . '/livechat';

		}
		else if ($settings_details['select_aggregator'] == 2) {
			$gallery_click_link = 'https://www.xlovecam.com/prm/xmllink/?id_affilie=' . $settings_details['affiliate_url'] . '&p=modred&nick=' . $model_name;
		}
		break;

	// Camsoda
	case '14':

		// Set program
		if ($settings_details['select_aggregator'] == 1) {

			if (!empty($settings_details['tracking_code'])) {
				$gallery_click_link = $settings_details['white_label_url'] . $model_name . '/?track=' . $settings_details['tracking_code'];
			}
			else {
				$gallery_click_link = $settings_details['white_label_url'] . $model_name . '/';
			}
		}
		else if ($settings_details['select_aggregator'] == 2) {

			switch($settings_details['program_type']){

			// PPS
			case '1':
				$gallery_click_link = 'https://www.camsoda.com/enter.php?model=' . $model_name . '&type=pps&id=' . $settings_details['affiliate_url'] . '';
				break;

			// REVS
			case '2':
				$gallery_click_link = 'https://www.camsoda.com/enter.php?model=' . $model_name . '&type=revs&id=' . $settings_details['affiliate_url'] . '';
				break;

			// PPL
			case '3':
				$gallery_click_link = 'https://www.camsoda.com/enter.php?model=' . $model_name . '&type=pov&id=' . $settings_details['affiliate_url'] . '';
				break;
			}
		}
		break;

	// Stripchat
	case '15':

		// Set program
		if ($settings_details['select_aggregator'] == 1) {
			$gallery_click_link = $settings_details['white_label_url'] . '' . $model_name . '/livechat';
		}
		else if ($settings_details['select_aggregator'] == 2) {
			$gallery_click_link = 'https://go.stripchat.com/?userId=' . $settings_details['affiliate_url'] . '&path=/' . $model_name . '';
		}
		break;
	}

	return $gallery_click_link;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_get_model_room_url($name, $id, $data, $cam_site)
{
	global $maindb;

	// [1] -  Select script settings
	$twitres = mysqli_query($maindb, "SELECT select_twitter_traffic, custom_url FROM cb_twitter_settings WHERE entry_id='$id'");
	$twit_detail = mysqli_fetch_assoc($twitres);
	$select_twitter_traffic = $twit_detail['select_twitter_traffic'];
	$custom_url = $twit_detail['custom_url'];

	switch($select_twitter_traffic){

	case '1':

		if (IS_MULTI){

			// [2] -  Select script settings
			$scrtres = mysqli_query($maindb, "SELECT * FROM mu_site_settings WHERE entry_id='$cam_site'");
			$script_detail = mysqli_fetch_assoc($scrtres);
		}
		else {
			// [2] -  Select script settings
			$scrtres = mysqli_query($maindb, "SELECT * FROM cb_script_settings WHERE entry_id='1'");
			$script_detail = mysqli_fetch_assoc($scrtres);
		}

		$model_room_url = cb_build_affiliate_link($script_detail, $data, $name, $cam_site);
		break;

	case '2':

		// [3] -  Select script settings
		$scrtres = mysqli_query($maindb, "SELECT gallery_folder, current_url, enable_sub_directory, sub_directory_folder, display_auto_urls, auto_title_size FROM cb_script_settings WHERE entry_id='1'");
		$script_detail = mysqli_fetch_assoc($scrtres);
		$gallery_folder = $script_detail['gallery_folder'];
		$current_url = $script_detail['current_url'];
		$enable_sub_directory = $script_detail['enable_sub_directory'];
		$sub_directory_folder = $script_detail['sub_directory_folder'];
		$use_spinned_text = $script_detail['display_auto_urls'];
		$auto_title_size = $script_detail['auto_title_size'];

		// [4] -  Select gallery details
		$galres = mysqli_query($maindb, "SELECT model_name FROM cb_galleries WHERE model_name='$name'");

		// Mysql DB failsafe
		if ($galres && mysqli_num_rows($galres) > 0) {
			$gal_detail = mysqli_fetch_assoc($galres);
			if ($enable_sub_directory == 1) {
				$model_room_url = $current_url . $sub_directory_folder . $gallery_folder . $gals_detail['gallery_name'] . '/';
			}
			else {
				$model_room_url = $current_url . $gallery_folder . $gals_detail['gallery_name'] . '/';
			}
		}
		else {
			// [6] -  Select gallery details
			$modlres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$name'");
			$model_detail = mysqli_fetch_assoc($modlres);

			if($use_spinned_text == 1 && empty($model_detail['spinned_url'])){

				// Set cam site
				switch($cam_site){

				// Chaturbate & Camgasm
				case '1':
				case '6':
					$auto_title = cb_create_title($name, $maindb, $auto_title_size, $model_detail, $script_detail);
					break;

				// Bongacams
				case '2':
					$auto_title = cb_create_title($name, $maindb, $auto_title_size, $model_detail);
					break;

				// LiveJasmin
				case '3':
				case '10':
				case '11':
				case '12':
				case '13':
					$auto_title = cb_create_title($name, $maindb, $auto_title_size, $model_detail, $script_detail);
					break;

				// Streamate
				case '5':
				case '8':
				case '9':
					$auto_title = cb_create_title($name, $maindb, $auto_title_size, $model_detail, $script_detail);
					break;

				// Xlovecam
				case '7':
					$auto_title = cb_create_title($name, $maindb, $auto_title_size, $model_detail);
					break;

				// Camsoda
				case '14':
					$auto_title = cb_create_title($name, $maindb, $auto_title_size, $model_detail);
					break;

				// Stripchat
				case '15':
					$auto_title = cb_create_title($name, $maindb, $auto_title_size, $model_detail);
					break;
				}

				if(!empty($auto_title['model_url'])){

					if ($enable_sub_directory == 1) {
						$model_room_url = $current_url . $sub_directory_folder . $gallery_folder . $auto_title['model_url'] . '/';
					}
					else {
						$model_room_url = $current_url . $gallery_folder . $auto_title['model_url'] . '/';
					}
				}
				else {
					if ($enable_sub_directory == 1) {
						$model_room_url = $current_url . $sub_directory_folder . $gallery_folder . $name . '/';
					}
					else {
						$model_room_url = $current_url . $gallery_folder . $name . '/';
					}
				}
			}
			else if($use_spinned_text == 1 && !empty($model_detail['spinned_url'])){
				if ($enable_sub_directory == 1) {
					$model_room_url = $current_url . $sub_directory_folder . $gallery_folder . $model_detail['spinned_url'] . '/';
				}
				else {
					$model_room_url = $current_url . $gallery_folder . $model_detail['spinned_url'] . '/';
				}
			}
			else {
				if ($enable_sub_directory == 1) {
					$model_room_url = $current_url . $sub_directory_folder . $gallery_folder . $name . '/';
				}
				else {
					$model_room_url = $current_url . $gallery_folder . $name . '/';
				}
			}
		}
		break;

	case '3':

		// [5] -  Select script settings
		$scrtres = mysqli_query($maindb, "SELECT current_url FROM cb_script_settings WHERE entry_id='1'");
		$script_detail = mysqli_fetch_assoc($scrtres);
		$model_room_url = $script_detail['current_url'];
		break;

	case '4':

		$model_room_url = $custom_url;
		break;
	}

	return $model_room_url;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_auto_tweet_message($add_model_names, $model_names, $model_name_ratios, $hashtag_ratios, $link_ratios, $model_catego, $account_id, $using_image, $content_ratios, $model_data, $cam_site)
{
	global $maindb;

	// Decide model_name_ratio
	if ($add_model_names == 1 && decision_statistic($model_name_ratios)) {

		// [1] -  Select tweet_name_wrapper
		$tnwres = mysqli_query($maindb, "SELECT tweet_name_wrapper FROM cb_tweet_name_wrapper ORDER BY RAND()");
		$tnw_detail = mysqli_fetch_assoc($tnwres);
		$tweet_name_wrapper = $tnw_detail['tweet_name_wrapper'];
		$tweet_name_wrapper = str_replace('&#039;', "'", $tweet_name_wrapper);
		$tweet_name_wrapper = str_replace('&#39;', "'", $tweet_name_wrapper);

		// Mysql DB failsafe
		if (!$tnwres || !mysqli_num_rows($tnwres)) {
			$tweet_model_name = ucfirst($model_names) . '';
		}
		else {
			$tweet_model_name = $tweet_name_wrapper . ' ' . ucfirst($model_names) . '';
		}
	}
	else {
		$tweet_model_name = '';
	}

	// Decide hashtag_ratio
	if (decision_statistic($hashtag_ratios)) {

		// [2] -  Select tweet_hashtag
		$hashres = mysqli_query($maindb, "SELECT tweet_hashtag FROM cb_tweet_hashtags WHERE model_category='$model_catego' ORDER BY RAND()");
		$has_detail = mysqli_fetch_assoc($hashres);
		$hashtag = $has_detail['tweet_hashtag'];

		// Mysql DB failsafe
		if (!$hashres || !mysqli_num_rows($hashres)) {
			$tweet_model_hashtag = ' ';
		}
		else {
			$tweet_model_hashtag = ' #' . ucfirst($hashtag) . ' ';
		}
	}
	else {
		$tweet_model_hashtag = ' ';
	}

	// [3] -  Select tweet_invite_wrapper
	$tiwres = mysqli_query($maindb, "SELECT tweet_invite_wrapper FROM cb_tweet_invite_wrapper ORDER BY RAND()");
	$tiw_detail = mysqli_fetch_assoc($tiwres);
	$tweet_invite_wrapper = $tiw_detail['tweet_invite_wrapper'];
	$tweet_invite_wrapper = str_replace('&#039;', "'", $tweet_invite_wrapper);
	$tweet_invite_wrapper = str_replace('&#39;', "'", $tweet_invite_wrapper);
	$tweet_invite_wrapper = $tweet_invite_wrapper  . '';

	// Random invite wrappers
	$random_invite_array = array("click here to see more", "see more", "see my show", "click here to see my show", "here to see more", 
		"Watch my show", "here now to see more", "click here to see me live", "chat with me", "see me live", "watch more", 
		"look at me live", "check my show", "watch my show", "look at me camming", "watch me live", "here to see my show", 
		"here to chat with me", "check my cam", "here to see me live", "look at my show", "click to see more", "click now to see more", 
		"click to see my show", "look at my cam", "click to chat with me", "see me camming", "click to see me live", "watch me live", 
		"check me live", "watch my cam", "watch my webcam", "check my webcam", "watch me camming", "click here to chat with me", "watch my room", 
		"see my show", "look at my webcam", "see me live", "see my cam", "see my webcam", "click here now to see more", "see my room", 
		"look at my room", "check me camming", "check my room");


	// Mysql DB failsafe
	if (!$tiwres || !mysqli_num_rows($tiwres)) {
		$rand_raw_keys = array_rand($random_invite_array, 1);
		$tweet_invite_raw = $random_invite_array[$rand_raw_keys];
		$random_invite = array($tweet_invite_raw, "");
		$rand_invite_keys = array_rand($random_invite, 1);
		$tweet_invite_wrapper = $random_invite[$rand_invite_keys];
	}

	// Build tweet_message & sizes
	$tweet_message = $tweet_model_name . $tweet_model_hashtag . $tweet_invite_wrapper;
	$hashtag_size = strlen($tweet_model_hashtag);
	$tweet_model_name_size = strlen($tweet_model_name);
	$tweet_name_wrapper_size = strlen($tweet_name_wrapper);
	$tweet_invite_wrapper_size = strlen($tweet_invite_wrapper);

	// Decide link_ratio
	if (decision_statistic($link_ratios)) {
		$tweet_model_link = ' :LINK:';
		$tweet_message_size = strlen($tweet_message) + 20;
	}
	else {
		$tweet_model_link = '';
		$tweet_message_size = strlen($tweet_message);
	}

	// Using image size
	if ($using_image) {
		$use_image_size = 23;
	}
	else {
		$use_image_size = 0;
	}

	// Set max size content to get
	$max_size = 140 - $tweet_message_size - $use_image_size;
	$random_value = array(",", "-", ":", "!", "", "");

	$duplicate_is_found = false;
	for($x = 1; $x < 50; $x++){

		// Decide if get content
		$use_content = false;
		if (decision_statistic($content_ratios)) {
			$spin_message = cb_get_auto_content_twitter($model_names, $max_size, $model_data);
			$use_content = true;
		}
		else {
			$spin_message = '';
		}

		if (!empty($tweet_model_name)){
			$rand_value_keys = array_rand($random_value, 1);
			$message_comma = $random_value[$rand_value_keys];
			if ($use_content) {
				$spin_message = ' ' . strtolower($spin_message);
			}
			else {
				$spin_message = '' . strtolower($spin_message);
			}
		}
		else {
			$message_comma = '';
			$spin_message = '' . ucfirst(strtolower($spin_message));
		}

		// Build random message
		$tweet_message_array_1 = $tweet_model_name . $message_comma . $spin_message . $tweet_model_hashtag . $tweet_invite_wrapper . $tweet_model_link;
		$tweet_message_array_2 = $tweet_model_name . $message_comma . $tweet_model_hashtag . $spin_message . ' ' . $tweet_invite_wrapper . $tweet_model_link;
		$random_message = array($tweet_message_array_1, $tweet_message_array_2);
		$rand_keys = array_rand($random_message, 1);
		$tweet_message = $random_message[$rand_keys];
		$tweet_message = str_replace(' i ', ' I ', $tweet_message);
		$tweet_message = str_replace('in hd', 'in HD', $tweet_message);
		$tweet_message = trim(str_replace('  ', ' ', $tweet_message));

		// [1] -  Select tweet_name_wrapper
		$tweet_message_check = str_replace("'", '&#39;', $tweet_message);
		$dupres = mysqli_query($maindb, "SELECT * FROM cb_twitter_posts WHERE account_id='$account_id' AND twitter_post='$tweet_message_check'");

		// Mysql DB failsafe
		if (!$dupres || !mysqli_num_rows($dupres)) {
			$duplicate_is_found = false;
			break;
		}
		else {
			echo "[{$x}] - Respinning\n";
			$duplicate_is_found = true;
			continue;
		}
	}

	// If still Dup after 50 try
	if ($duplicate_is_found){

		/////////////////////////////
		//   CHIMP REWRITTER API   //
		/////////////////////////////

		// Leave place for extended lenght with spin
		if(strpos($tweet_message, ':LINK:')!==false){
			$tweet_message_spin_size = strlen($tweet_message) + 20 + $use_image_size;
		}
		else {
			$tweet_message_spin_size = strlen($tweet_message) + $use_image_size;
		}

		if($tweet_message_spin_size >= 120){

			// Remove model name and comma from message
			$tweet_message = str_replace($tweet_model_name, '', $tweet_message);
			$tweet_message = str_replace($message_comma, '', $tweet_message);
			$tweet_message = ucfirst(trim($tweet_message));
		}

		// Fetch the API
		$chimp_rewritter = cb_chimp_rewritter_api_twitter($tweet_message, ucfirst($model_names), $tweet_model_hashtag);

		// Set variables
		$chimp_rewritter_enable = $chimp_rewritter['chimp_rewritter_enable'];
		$stats_error = $chimp_rewritter['stats_error'];
		$remaining_this_month = $chimp_rewritter['remaining_this_month'];
		$tweet_content = $chimp_rewritter['rewritten_text'];
		$spin_response = $chimp_rewritter['spin_response'];

		// Failsafe
		if ($chimp_rewritter_enable != 1 || !empty($stats_error) || empty($spin_response) && empty($stats_error) && !is_numeric($remaining_this_month) || 
			empty($stats_error) && is_numeric($remaining_this_month) && $remaining_this_month < 1 || $spin_response !== 'success' || empty($tweet_content)) {

			return '';
		}

		// If spin was successfull
		if ($spin_response == 'success' && !empty($tweet_content)) {

			$tweet_content = str_replace('in hd', 'in HD', $tweet_content);
			$tweet_content = str_replace(' i ', ' I ', $tweet_content);

			// Check message size
			if(strpos($tweet_content, ':LINK:')!==false){
				$tweet_message_new_size = strlen($tweet_content) + 20 + $use_image_size;
			}
			else {
				$tweet_message_new_size = strlen($tweet_content) + $use_image_size;
			}

			// Set max size content to get
			$max_new_size = 140 - $tweet_message_new_size;

			if($max_new_size >= 0){
				return $tweet_content;
			}
			else {
				return '';
			}
		}
	}

	return $tweet_message;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                        (1) Function to post to Twitter                         //
//                                                                                //
//                          - @global variable $maindb                            //
//                          - @param string $id                                   //
//                          - @return true or false;                              //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function post_to_twitter($id, $count)
{
	global $maindb;

	// [1] -  Select cam site
	$cmres = mysqli_query($maindb, "SELECT cam_site FROM cb_script_settings WHERE entry_id='1'");
	$cam_detail = mysqli_fetch_assoc($cmres);
	$cam_site = $cam_detail['cam_site'];

	// Mysql DB failsafe
	if (!$cmres || !mysqli_num_rows($cmres) || empty($cam_site) || $cam_site < 1) {
		echo "No cam site found\n";
		cb_write_errors('No cam site found', 'cb.twitter.php');
		return false;
	}

	// Stop ImLive
	switch($cam_site){

	case '4':
		return false;
		break;
	}

	// Include content
	switch($cam_site){

	// Chaturbate & Camgasm
	case '1':
	case '6':

		// Required files
		require_once dirname(__FILE__) . '/content/chaturbate/cb.content.php';
		require_once WPBD_PATH . '/auto-content/chaturbate/cb.content.php';
		break;

	// Bongacams
	case '2':

		// Required files
		require_once dirname(__FILE__) . '/content/bongacams/cb.content.php';
		require_once WPBD_PATH . '/auto-content/bongacams/cb.content.php';
		break;

	// LiveJasmin
	case '3':
	case '10':
	case '11':
	case '12':
	case '13':

		// Required files
		require_once dirname(__FILE__) . '/content/livejasmin/cb.content.php';
		require_once WPBD_PATH . '/auto-content/livejasmin/cb.content.php';
		break;

	// Streamate
	case '5':
	case '8':
	case '9':

		// Required files
		require_once dirname(__FILE__) . '/content/streamate/cb.content.php';
		require_once WPBD_PATH . '/auto-content/streamate/cb.content.php';
		break;

	// Xlovecam
	case '7':

		// Required files
		require_once dirname(__FILE__) . '/content/xlovecam/cb.content.php';
		require_once WPBD_PATH . '/auto-content/xlovecam/cb.content.php';
		break;

	// Camsoda
	case '14':

		// Required files
		require_once dirname(__FILE__) . '/content/camsoda/cb.content.php';
		require_once WPBD_PATH . '/auto-content/camsoda/cb.content.php';
		break;

	// Stripchat
	case '15':

		// Required files
		require_once dirname(__FILE__) . '/content/stripchat/cb.content.php';
		require_once WPBD_PATH . '/auto-content/stripchat/cb.content.php';
		break;
	}

	// [1] -  Count total accounts
	$counter = mysqli_query($maindb, "SELECT COUNT(*) AS id FROM cb_twitter_settings");
	$num = mysqli_fetch_array($counter);
	$total_count = $num['id'];

	// [2] -  Select account by entry_id
	$actres = mysqli_query($maindb, "SELECT * FROM cb_twitter_settings WHERE entry_id='$id'");

	while ($account_detail = mysqli_fetch_array($actres)) {
		$entry_id = $account_detail['entry_id'];
		$account_proxy = $account_detail['account_proxy'];
		$api_key = $account_detail['api_key'];
		$api_secret = $account_detail['api_secret'];
		$access_token = $account_detail['access_token'];
		$access_token_secret = $account_detail['access_token_secret'];
		$image_ratio = $account_detail['image_ratio'];
		$bitly_api_key = $account_detail['bitly_api_key'];
		$tweet_by_models = $account_detail['tweet_by_models'];
	}

	// Mysql DB failsafe
	if (!$actres || !mysqli_num_rows($actres) || empty($api_key) || empty($api_secret) || empty($access_token) || empty($bitly_api_key) ||  
		!is_numeric($image_ratio) || !is_numeric($tweet_by_models)) {
		echo "No account found\n";
		cb_write_errors('No account found', 'cb.twitter.php');

		if ($total_count > 1){

			// Update Stats
			$current_time = time();
			mysqli_query($maindb, "UPDATE cb_twitter_settings SET last_tweet='$current_time' WHERE entry_id='$entry_id'");
		}

		return false;
	}

	// Decide if using image
	if (decision_statistic($image_ratio)) {
		$use_image = true;
	}
	else {
		$use_image = false;
	}

	echo "==============================\n";
	echo "[{$count}] - ACCOUNT\n";
	echo "------------------------------\n";
	echo "ID: $entry_id\n";
	echo "Proxy: $account_proxy\n";
	echo "Api_key: $api_key\n";
	echo "Api_secret: $api_secret\n";
	echo "Access_token: $access_token\n";
	echo "Access_token_secret: $access_token_secret\n";
	echo "Use Image: $use_image\n";
	echo "Tweet_by_models: $tweet_by_models\n";
	echo "==============================\n";

	// [3] -  Select if auto_twitting
	$autores = mysqli_query($maindb, "SELECT * FROM cb_auto_twitting WHERE entry_id='1'");
	$auto_detail = mysqli_fetch_assoc($autores);
	$enable_auto_twitting = $auto_detail['enable_auto_twitting'];
	$add_model_name = $auto_detail['add_model_name'];
	$model_name_ratio = $auto_detail['model_name_ratio'];
	$hashtag_ratio = $auto_detail['hashtag_ratio'];
	$link_ratio = $auto_detail['link_ratio'];
	$content_ratio = $auto_detail['content_ratio'];

	if(empty($content_ratio)){
		$content_ratio = '0';
	}

	if(empty($model_name_ratio)){
		$model_name_ratio = '0';
	}

	// Mysql DB failsafe
	if (!$autores || !mysqli_num_rows($autores) || !is_numeric($enable_auto_twitting) || !is_numeric($add_model_name) ||
		!is_numeric($model_name_ratio) || !is_numeric($hashtag_ratio) || !is_numeric($content_ratio)) {
		echo "No account found\n";
		cb_write_errors('No account found', 'cb.twitter.php');

		if ($total_count > 1){

			// Update Stats
			$current_time = time();
			mysqli_query($maindb, "UPDATE cb_twitter_settings SET last_tweet='$current_time' WHERE entry_id='$entry_id'");
		}

		return false;
	}

	echo "\n==============================\n";
	echo "Enable_auto_twitting: $enable_auto_twitting\n";
	echo "Add_model_name: $add_model_name\n";
	echo "Model_name_ratio: $model_name_ratio\n";
	echo "Hashtag_ratio: $hashtag_ratio\n";
	echo "Content_ratio: $content_ratio\n";
	echo "==============================\n";

	// If auto twitting is enabled
	if ($enable_auto_twitting == 1) {

		// If tweet by models
		if ($tweet_by_models == 1) {

			echo "\n==============================\n";
			echo "TWEET BY MODELS\n";
			echo "==============================\n";

			// Get tweet by models
			if (!$tweet_by_models_array = cb_tweet_by_models($count, $download_image, $cam_site)) {

				if ($total_count > 1){

					// Update Stats
					$current_time = time();
					mysqli_query($maindb, "UPDATE cb_twitter_settings SET last_tweet='$current_time' WHERE entry_id='$entry_id'");
				}

				return false;
			}

			// Set variables
			$model_name = $tweet_by_models_array['model_name'];
			$model_thumbnail = $tweet_by_models_array['model_thumbnail'];
			$model_category = $tweet_by_models_array['model_category'];
			$delete_image = $tweet_by_models_array['delete_image'];

			// [2] -  Select model data
			$mdres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$model_name'");
			$model_datax = mysqli_fetch_array($mdres);

			// Get model room url
			if (!$model_room_url = cb_get_model_room_url($model_name, $entry_id, $model_datax, $cam_site)) {

				echo "Found no model room url\n";
				cb_write_errors('Found no model room url', 'cb.twitter.php');

				// If download image is not enabled
				if ($delete_image == 1) {
					unlink(dirname(dirname(dirname(__FILE__))) . $model_thumbnail);
				}

				if ($total_count > 1){

					// Update Stats
					$current_time = time();
					mysqli_query($maindb, "UPDATE cb_twitter_settings SET last_tweet='$current_time' WHERE entry_id='$entry_id'");
				}

				return false;
			}

			// [3] -  Select shorten link
			$lnkres = mysqli_query($maindb, "SELECT shorten_link FROM cb_shorten_links WHERE model_room_url='$model_room_url'");
			$link_detail = mysqli_fetch_assoc($lnkres);
			$model_bitly_url = $link_detail['shorten_link'];

			echo "\n==============================\n";
			echo "[{$count}] - MODEL [AUTO TWITTING]\n";
			echo "------------------------------\n";
			echo "Model Name: " . $model_name . "\n";
			echo "Category: $model_category\n";
			echo "Model Image: $model_thumbnail\n";
			echo "Bitly Url: $model_bitly_url\n";
			echo "Model Url: " . $model_room_url . "\n";
			echo "==============================\n";

			// BUILD AUTO TWEET MESSAGE
			$tweet_message = cb_build_auto_tweet_message($add_model_name, $model_name, $model_name_ratio, $hashtag_ratio, $link_ratio, $model_category, $id, $use_image, $content_ratio, $model_datax, $cam_site);

			// Failsafe
			if (empty($tweet_message) || strlen($tweet_message) < 20) {

				echo "Unable to build auto tweet message\n";
				cb_write_errors('Unable to build auto tweet message', 'cb.twitter.php');

				// If download image is not enabled
				if ($delete_image == 1) {
					unlink(dirname(dirname(dirname(__FILE__))) . $model_thumbnail);
				}

				if ($total_count > 1){

					// Update Stats
					$current_time = time();
					mysqli_query($maindb, "UPDATE cb_twitter_settings SET last_tweet='$current_time' WHERE entry_id='$entry_id'");
				}

				return false;
			}

			$word_size = strlen($tweet_message);
			echo "\n==============================\n";
			echo "Message [{$word_size}]: $tweet_message\n";
			echo "==============================\n";
		}

		// If not tweet by models
		else {
			echo "\n==============================\n";
			echo "[{$count}] - AUTO TWITTING\n";
			echo "==============================\n";

			// Select online model
			if (!$select_models = cb_select_online_models($count, $entry_id, $cam_site)) {

				if ($total_count > 1){

					// Update Stats
					$current_time = time();
					mysqli_query($maindb, "UPDATE cb_twitter_settings SET last_tweet='$current_time' WHERE entry_id='$entry_id'");
				}

				return false;
			}

			// Set variables
			$model_name = $select_models['model_name'];
			$model_categorys = $select_models['model_category'];
			$model_orientation = $select_models['model_orientation'];
			$model_thumbnail = $select_models['model_thumbnail'];
			$model_data = $select_models['model_data'];
			$delete_image = $select_models['delete_image'];

			echo "\n==============================\n";
			echo "model_name: $model_name\n";
			echo "model_category: $model_categorys\n";
			echo "model_orientation: $model_orientation\n";
			echo "model_thumbnail: $model_thumbnail\n";
			echo "==============================\n";
	
			// Get model room url
			if (!$model_room_url = cb_get_model_room_url($model_name, $entry_id, $model_data, $cam_site)) {

				echo "Found no model room url\n";
				cb_write_errors('Found no model room url', 'cb.twitter.php');

				// If download image is not enabled
				if ($delete_image == 1) {
					unlink($model_thumbnail);
				}

				if ($total_count > 1){

					// Update Stats
					$current_time = time();
					mysqli_query($maindb, "UPDATE cb_twitter_settings SET last_tweet='$current_time' WHERE entry_id='$entry_id'");
				}

				return false;
			}

			// [3] -  Select shorten link
			$lnkres = mysqli_query($maindb, "SELECT shorten_link FROM cb_shorten_links WHERE model_room_url='$model_room_url'");
			$link_detail = mysqli_fetch_assoc($lnkres);
			$model_bitly_url = $link_detail['shorten_link'];

			// [3] -  Select category id
			$catres = mysqli_query($maindb, "SELECT entry_id FROM cb_categories WHERE cam_site='$cam_site' AND category_slug='$model_categorys'");
			$cat_detail = mysqli_fetch_assoc($catres);
			$model_category = $cat_detail['entry_id'];

			echo "\n==============================\n";
			echo "[{$count}] - MODEL\n";
			echo "------------------------------\n";
			echo "Model Name: " . $model_name . "\n";
			echo "Category: $model_category\n";
			echo "Model Orientation: " . $model_orientation . "\n";
			echo "Model Image: $model_thumbnail\n";
			echo "ShortyLinks Url: $model_bitly_url\n";
			echo "Model Url: " . $model_room_url . "\n";
			echo "==============================\n";

			// BUILD AUTO TWEET MESSAGE
			$tweet_message = cb_build_auto_tweet_message($add_model_name, $model_name, $model_name_ratio, $hashtag_ratio, $link_ratio, $model_category, $id, $use_image, $content_ratio, $model_data, $cam_site);

			// Failsafe
			if (empty($tweet_message) || strlen($tweet_message) < 20) {
				echo "Unable to build auto tweet message\n";
				cb_write_errors('Unable to build auto tweet message', 'cb.twitter.php');

				// If download image is not enabled
				if ($delete_image == 1) {
					unlink($model_thumbnail);
				}

				if ($total_count > 1){

					// Update Stats
					$current_time = time();
					mysqli_query($maindb, "UPDATE cb_twitter_settings SET last_tweet='$current_time' WHERE entry_id='$entry_id'");
				}

				return false;
			}

			$word_size = strlen($tweet_message);
			echo "\n==============================\n";
			echo "Message [{$word_size}]: $tweet_message\n";
			echo "==============================\n";
		}
	}

	// If auto twitting is disabled
	else {

		// If tweet by models
		if ($tweet_by_models == 1) {

			echo "\n==============================\n";
			echo "TWEET BY MODELS\n";
			echo "==============================\n";

			// Get tweet by models
			if (!$tweet_by_models_array = cb_tweet_by_models($count, $download_image, $cam_site)) {

				if ($total_count > 1){

					// Update Stats
					$current_time = time();
					mysqli_query($maindb, "UPDATE cb_twitter_settings SET last_tweet='$current_time' WHERE entry_id='$entry_id'");
				}

				return false;
			}

			// Set variables
			$model_name = $tweet_by_models_array['model_name'];
			$model_thumbnail = $tweet_by_models_array['model_thumbnail'];
			$model_category = $tweet_by_models_array['model_category'];
			$just_got_online = $tweet_by_models_array['just_got_online'];
			$delete_image = $tweet_by_models_array['delete_image'];

			// [2] -  Select model data
			$mdres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$model_name'");
			$model_datax = mysqli_fetch_array($mdres);

			// Get model room url
			if (!$model_room_url = cb_get_model_room_url($model_name, $entry_id, $model_datax, $cam_site)) {

				echo "Found no model room url\n";
				cb_write_errors('Found no model room url', 'cb.twitter.php');

				// If download image is not enabled
				if ($delete_image == 1) {
					unlink(dirname(dirname(dirname(__FILE__))) . $model_thumbnail);
				}

				if ($total_count > 1){

					// Update Stats
					$current_time = time();
					mysqli_query($maindb, "UPDATE cb_twitter_settings SET last_tweet='$current_time' WHERE entry_id='$entry_id'");
				}

				return false;
			}

			// [3] -  Select shorten link
			$lnkres = mysqli_query($maindb, "SELECT shorten_link FROM cb_shorten_links WHERE model_room_url='$model_room_url'");
			$link_detail = mysqli_fetch_assoc($lnkres);
			$model_bitly_url = $link_detail['shorten_link'];

			// [3] -  Select categgory slug and orientation
			$catres = mysqli_query($maindb, "SELECT category_slug, category_orientation FROM cb_categories WHERE entry_id='$model_category'");
			$cat_detail = mysqli_fetch_assoc($catres);
			$model_category = $cat_detail['category_slug'];
			$model_orientation = $cat_detail['category_orientation'];

			echo "\n==============================\n";
			echo "[{$count}] - CATEGORY\n";
			echo "------------------------------\n";
			echo "Category: $model_category\n";
			echo "Orientation: $model_orientation\n";
			echo "==============================\n";
		}

		// If not tweet by models
		else {

			echo "\n==============================\n";
			echo "CUSTOM TWEETS\n";
			echo "==============================\n";

			// Select online model
			if (!$select_models = cb_select_online_models($count, $entry_id, $cam_site)) {

				if ($total_count > 1){

					// Update Stats
					$current_time = time();
					mysqli_query($maindb, "UPDATE cb_twitter_settings SET last_tweet='$current_time' WHERE entry_id='$entry_id'");
				}

				return false;
			}

			// Set variables
			$model_name = $select_models['model_name'];
			$model_categorys = $select_models['model_category'];
			$model_orientation = $select_models['model_orientation'];
			$model_thumbnail = $select_models['model_thumbnail'];
			$model_data = $select_models['model_data'];
			$delete_image = $select_models['delete_image'];

			// Get model room url
			if (!$model_room_url = cb_get_model_room_url($model_name, $entry_id, $model_data, $cam_site)) {

				echo "Found no model room url\n";
				cb_write_errors('Found no model room url', 'cb.twitter.php');

				// If download image is not enabled
				if ($delete_image == 1) {
					unlink($model_thumbnail);
				}

				if ($total_count > 1){

					// Update Stats
					$current_time = time();
					mysqli_query($maindb, "UPDATE cb_twitter_settings SET last_tweet='$current_time' WHERE entry_id='$entry_id'");
				}

				return false;
			}

			// [3] -  Select shorten link
			$lnkres = mysqli_query($maindb, "SELECT shorten_link FROM cb_shorten_links WHERE model_room_url='$model_room_url'");
			$link_detail = mysqli_fetch_assoc($lnkres);
			$model_bitly_url = $link_detail['shorten_link'];
		}

		// END IF

		echo "\n==============================\n";
		echo "[{$count}] - MODEL\n";
		echo "------------------------------\n";
		echo "Model Name: " . $model_name . "\n";
		echo "Model Category: " . $model_category . "\n";
		echo "Model Orientation: " . $model_orientation . "\n";
		echo "Model Url: " . $model_room_url . "\n";
		echo "Model Image: $model_thumbnail\n";
		echo "ShortyLinks Url: $model_bitly_url\n";
		echo "==============================\n";

		// [5] -  Select twitter content with same orientation as category
		$cntres = mysqli_query($maindb, "SELECT entry_id, twitter_post, model_status, text_orientation FROM cb_content_twitter_post WHERE used_time='0' AND text_orientation='$model_orientation' LIMIT 1");
		$content_detail = mysqli_fetch_assoc($cntres);
		$content_entry_id = $content_detail['entry_id'];
		$tweet_message = $content_detail['twitter_post'];
		$content_orientation = $content_detail['text_orientation'];
		$tweet_message = str_replace('&#39;', "'", $tweet_message);

		// Mysql DB failsafe
		if (!$cntres || !mysqli_num_rows($cntres) || !is_numeric($content_entry_id) || empty($tweet_message) || empty($content_orientation)) {
			echo "No twitter content found\n";
			cb_write_messages('No twitter content found', 'cb.twitter.php');

			// If download image is not enabled
			if ($delete_image == 1) {
				unlink($model_thumbnail);
			}

			if ($total_count > 1){

				// Update Stats
				$current_time = time();
				mysqli_query($maindb, "UPDATE cb_twitter_settings SET last_tweet='$current_time' WHERE entry_id='$entry_id'");
			}

			return false;
		}
	}

	// Clean
	$tweet_message = str_replace('&#039;', "'", $tweet_message);
	$tweet_message = str_replace('&#39;', "'", $tweet_message);

	echo "\n==============================\n";
	echo "[{$count}] - POST CONTENT\n";
	echo "------------------------------\n";
	if ($enable_auto_twitting != 1) {
		echo "ID: $content_entry_id\n";
	}
	echo "Content: " . $tweet_message . "\n";
	echo "==============================\n";

	// Set raw message
	$raw_tweet_message = $tweet_message;
	$raw_tweet_message = str_replace("'", '&#39;', $raw_tweet_message);

	// Decide if replacing model name
	if(strpos($tweet_message, ':NAME:')!==false){
		$tweet_message = str_replace(':NAME:', $model_name, $tweet_message);
	}

	// Decide if using link
	if(strpos($tweet_message, ': LINK')!==false || strpos($tweet_message, ':LINK')!==false || strpos($tweet_message, ':LINK:')!==false){

		if (empty($model_bitly_url)) {


			// Get ShortyLinks short url
			$short_url = trim(get_shorty_links_url($bitly_api_key, $model_room_url));

			if(strpos($short_url, 'http')!==false){

				$tweet_message = str_replace(':LINK:', "" . $short_url, $tweet_message);
				$tweet_message = str_replace(': LINK', " " . $short_url, $tweet_message);
				$tweet_message = str_replace(':LINK', " " . $short_url, $tweet_message);

				echo "==============================\n";
				echo "ShortyLinks: $short_url\n";
				echo "==============================\n";

				// Insert Query
				mysqli_query($maindb, "INSERT INTO cb_shorten_links (model_room_url, shorten_link) VALUES ('" . $model_room_url . "', '" . $short_url . "')");
			}
			else {

				// Get ShortyLinks short url
				$short_url = null;
				$short_url = trim(get_shorty_links_url($bitly_api_key, $model_room_url));

				if(strpos($short_url, 'http')!==false){

					$tweet_message = str_replace(':LINK:', "" . $short_url, $tweet_message);
					$tweet_message = str_replace(': LINK', " " . $short_url, $tweet_message);
					$tweet_message = str_replace(':LINK', " " . $short_url, $tweet_message);

					echo "==============================\n";
					echo "ShortyLinks: $short_url\n";
					echo "==============================\n";

					// Insert Query
					mysqli_query($maindb, "INSERT INTO cb_shorten_links (model_room_url, shorten_link) VALUES ('" . $model_room_url . "', '" . $short_url . "')");
				}
				else {

					$tweet_message = str_replace(':LINK:', '', $tweet_message);
					$tweet_message = str_replace(': LINK', '', $tweet_message);
					$tweet_message = str_replace(':LINK', '', $tweet_message);

					echo "==============================\n";
					echo "Error - ShortyLinks API failed ...\n";
					echo "==============================\n";

					cb_write_messages('ShortyLinks API failed', 'cb.twitter.php');
				}
			}

		}
		else {
			$tweet_message = str_replace(':LINK:', "" . $model_bitly_url, $tweet_message);
			$tweet_message = str_replace(': LINK', " " . $model_bitly_url, $tweet_message);
			$tweet_message = str_replace(':LINK', " " . $model_bitly_url, $tweet_message);
		}
	}

	echo "\n==============================\n";
	echo "[{$count}] - POST CONTENT\n";
	echo "------------------------------\n";
	echo "Content: " . $tweet_message . "\n";
	echo "==============================\n";

	// Check for 140 characters
	if(strlen($tweet_message) > 140){

		echo "******************************\n";
		echo "[{$tweet_message}] Bailing - Message too long\n";
		echo "******************************\n\n";

		// Update Stats
		mysqli_query($maindb, "UPDATE cb_twitter_settings SET last_tweet='$current_time' WHERE entry_id='$entry_id'");

		cb_write_errors('Message too long', 'cb.twitter.php');

		// Update Stats
		$current_time = time();
		mysqli_query($maindb, "UPDATE cb_twitter_settings SET last_tweet='$current_time' WHERE entry_id='$entry_id'");

		return false;
	}

	// Post to Tweeter
	define("CONSUMER_KEY", $api_key);
	define("CONSUMER_SECRET", $api_secret);
	define("OAUTH_TOKEN", $access_token);
	define("OAUTH_SECRET", $access_token_secret);

	// Prepare connection to Twitter
	$connection = new TwitterOAuth(CONSUMER_KEY, CONSUMER_SECRET, OAUTH_TOKEN, OAUTH_SECRET);

	// Decide if using proxy
	$using_proxy = false;
	if (!empty($account_proxy) && preg_match('/\d{1,3}\.\d{1,3}\.\d{1,3}\.\d{1,3}(?:\s{1,2}|:)\d{1,5}$/', $account_proxy)) {

		// Test proxy
		$using_proxy = true;
		$proxy_status = false;
		for($x = 1; $x < 4; $x++){

			if (validate_proxy($account_proxy)){

				$proxy_status = true;

				// Use proxy
				$connection->setProxy($account_proxy);

				echo "******************************\n";
				echo "[{$x}] - Proxy is alive\n";
				echo "******************************\n\n";

				break;
			}
			else {
				$proxy_status = false;

				echo "******************************\n";
				echo "[{$x}] - Proxy is dead\n";
				echo "******************************\n\n";

				sleep(1);
				continue;
			}
		}
	}

	// Set variable
	$current_time = time();

	// Failsafe for dead proxies
	if (!empty($account_proxy) && $using_proxy && !$proxy_status) {

		echo "******************************\n";
		echo "Bailing - Proxy is dead\n";
		echo "******************************\n\n";

		// Update Stats
		mysqli_query($maindb, "UPDATE cb_twitter_settings SET last_tweet='$current_time' WHERE entry_id='$entry_id'");

		cb_write_errors('Proxy is dead', 'cb.twitter.php');
		return false;
	}
	
	// Connect to Twitter
	$content = $connection->get('account/verify_credentials');

	// Validate successfull login
	if ($connection->lastStatusCode() == 200) {

		echo "\n==============================\n";
		echo "Login Success: " . $connection->lastStatusCode()  . "\n";
		echo "==============================\n";
	} 
	else {
		echo "\n==============================\n";
		echo "Error Login: " . $connection->lastStatusCode() . "\n";
		echo "==============================\n";

		// Update Stats
		mysqli_query($maindb, "UPDATE cb_twitter_settings SET last_tweet='$current_time' WHERE entry_id='$entry_id'");

		cb_write_errors('Could not login to Twitter', 'cb.twitter.php');
		return false;
	}

	// Decide if using image
	if ($use_image) {

		// Post image
		$image = $model_thumbnail;

		if (!file_exists($image) || !@is_array(getimagesize($image))){

			// Post message with no image
			$status = $connection->post('statuses/update', array('status' => $tweet_message));
		}
		else {
			// Post message with image
			$status = $connection->upload('statuses/update_with_media', array('status' => $tweet_message, 'media[]' => file_get_contents($image)));
		}

		// Validate posted successfully
		if ($connection->lastStatusCode() == 200) {

			echo "\n==============================\n";
			echo "Image - Tweet Posted Succesfully: " . $connection->lastStatusCode()  . "\n";
			echo "==============================\n";

			// Update Stats
			mysqli_query($maindb, "UPDATE cb_twitter_settings SET tweet_number=tweet_number+1, last_tweet='$current_time' WHERE entry_id='$entry_id'");
			mysqli_query($maindb, "INSERT INTO cb_twitter_posts (account_id, twitter_post) VALUES ('" . $id . "', '" . $raw_tweet_message . "')");

			// If auto twitting is not enabled
			if ($enable_auto_twitting != 1) {

				// Update Content
				mysqli_query($maindb, "UPDATE cb_content_twitter_post SET used_time='1' WHERE entry_id='$content_entry_id'");
			}

			// If download image is not enabled
			if ($delete_image == 1) {
				unlink($image);
			}

			return true;
		} 
		else {
			echo "\n==============================\n";
			echo "Image - Error Posting Tweet: " . $connection->lastStatusCode() . "\n";
			echo "==============================\n";

			// Update Stats
			mysqli_query($maindb, "UPDATE cb_twitter_settings SET last_tweet='$current_time' WHERE entry_id='$entry_id'");

			cb_write_errors('Could not post to Twitter', 'cb.twitter.php');
			return false;
		}
	}
	else {
		// Post the status message
		$status = $connection->post('statuses/update', array('status' => $tweet_message));

		// Validate posted successfully
		if ($connection->lastStatusCode() == 200) {

			echo "\n==============================\n";
			echo "Text - Tweet Posted Succesfully: " . $connection->lastStatusCode()  . "\n";
			echo "==============================\n";

			// Update Stats
			mysqli_query($maindb, "UPDATE cb_twitter_settings SET tweet_number=tweet_number+1, last_tweet='$current_time' WHERE entry_id='$entry_id'");
			mysqli_query($maindb, "INSERT INTO cb_twitter_posts (account_id, twitter_post) VALUES ('" . $id . "', '" . $raw_tweet_message . "')");

			// If auto twitting is not enabled
			if ($enable_auto_twitting != 1) {

				// Update Content
				mysqli_query($maindb, "UPDATE cb_content_twitter_post SET used_time='1' WHERE entry_id='$content_entry_id'");

			}

			return true;
		} 
		else {
			echo "\n==============================\n";
			echo "Text - Error Posting Tweet: " . $connection->lastStatusCode() . "\n";
			echo "==============================\n";

			// Update Stats
			mysqli_query($maindb, "UPDATE cb_twitter_settings SET last_tweet='$current_time' WHERE entry_id='$entry_id'");

			cb_write_errors('Could not post to Twitter', 'cb.twitter.php');
			return false;
		}
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                    (7) Function to validate Twitter accounts                   //
//                                                                                //
//                          - @global variable $maindb                            //
//                          - @param string $current_domain                       //
//                          - @param string $count                                //
//                          - @return post_to_twitter($id); on true or false;     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function validate_twitter_accounts($count)
{
	global $maindb;
	$db_array = array();

	// [1] -  Select all Twitter accounts
	$twtres = mysqli_query($maindb, "SELECT * FROM cb_twitter_settings");
	$num_rows = mysqli_num_rows($twtres);

	// Mysql DB failsafe
	if (!$twtres || !mysqli_num_rows($twtres)) {
		echo "No Twitter settings found\n";
		cb_write_errors('No Twitter settings found', 'cb.twitter.php');
		return false;
	}

	// Create DB array
	for($x = 0; $x < $num_rows; $x++){
    		$account_detail = mysqli_fetch_assoc($twtres);
		$db_array[] = array(
					entry_id => $account_detail['entry_id'], 
					tweet_frequency => $account_detail['tweet_frequency'], 
					last_tweet => $account_detail['last_tweet']
				);
	}

	// Choose one by frequency
	for($i = 0; $i < count($db_array); $i++){
		$account_id = $db_array[$i]['entry_id'];
		$frequency = $db_array[$i]['tweet_frequency'];
		$last_time = $db_array[$i]['last_tweet'];
		if (validate_twitter_frequency($last_time, $frequency)) {
			post_to_twitter($account_id, $count);
			exit(0);
			break;
		}
	}

	echo "\n==============================\n";
	echo "None found, just too soon ...\n";
	echo "==============================\n";
	
	return true;
}

////////////////////////////////////////////////////////////////////////////////////
//                    (*) Run this script to post to Twitter                      //
////////////////////////////////////////////////////////////////////////////////////

function run_twitter_script()
{
	// Check status function
	if (!check_twitter_poster_status('1')){

		echo "\n==============================\n";
		echo "Twitter bot is stopped!\n";
		echo "==============================\n";

		return false;
	}

	// Post to Twitter
	for($c = 1; $c < 2; $c++){

		echo "******************************\n";
		echo "[{$c}] - Posting to Twitter\n";
		echo "******************************\n\n";

		if (validate_twitter_accounts($c)){
			continue;
		}
		else {
			sleep(1);

			// End cron log
			cb_end_cron('cb.twitter.php');
			exit(0);
		}
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                               (*) Run the Twitter bot                          //
////////////////////////////////////////////////////////////////////////////////////

// Start cron log
cb_start_cron('cb.twitter.php');

// Add new tweets
run_twitter_script();

// End cron log
cb_end_cron('cb.twitter.php');

exit(0);

?>