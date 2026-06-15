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

function twitter_do_create($type, $data, $detail)
{
	/////////////////////////////////////
	//                                 //
	//         (1) Twitter Auth        //
	//                                 //
	/////////////////////////////////////

	if ($type == 'twitter_auth') {

		$errormessage = array();
		$errflag = false;

		if (empty($data['account_name'])) {
			global $errormessage;
			$errormessage[] = 'Please enter an account name.';
			$errflag = true;
		}

		if (!empty($data['account_proxy']) && !preg_match('/\d{1,3}\.\d{1,3}\.\d{1,3}\.\d{1,3}(?:\s{1,2}|:)\d{1,5}$/', $data['account_proxy'])) {
			global $errormessage;
			$errormessage[] = 'Wrong proxy format, proxies must be like this: xxx.xxx.xxx.xxx:xxx';
			$errflag = true;
		}

		if (empty($data['api_key'])) {
			global $errormessage;
			$errormessage[] = 'Please enter an api_key.';
			$errflag = true;
		}

		if (empty($data['api_secret'])) {
			global $errormessage;
			$errormessage[] = 'Please enter an api secret.';
			$errflag = true;
		}

		if (empty($data['access_token'])) {
			global $errormessage;
			$errormessage[] = 'Please enter an access token.';
			$errflag = true;
		}

		if (empty($data['access_token_secret'])) {
			global $errormessage;
			$errormessage[] = 'Please enter an access token_secret.';
			$errflag = true;
		}

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		global $maindb;

		// Validate duplicate
		$duplicate = mysqli_query($maindb, "SELECT account_name FROM cb_twitter_settings WHERE account_name='$data[account_name]'");
		if(mysqli_num_rows($duplicate) > 0) {
			global $errormessage;
			$errormessage[] = 'Account name already in database.';
			$errflag = true;
		}

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		$data['account_name'] = sanitize($data['account_name']);
		$data['account_proxy'] = sanitize($data['account_proxy']);
		$data['api_key'] = sanitize($data['api_key']);
		$data['api_secret'] = sanitize($data['api_secret']);
		$data['access_token'] = sanitize($data['access_token']);
		$data['access_token_secret'] = sanitize($data['access_token_secret']);

		// Validate Twitter connection
		require_once dirname(dirname(__FILE__)) . '/twitter/library/twitteroauth.php';

		// Prepare connection to Twitter
		$connection = new TwitterOAuth($data['api_key'], $data['api_secret'], $data['access_token'], $data['access_token_secret']);

		if (!empty($data['account_proxy'])) {

			// Use proxy
			$connection->setProxy($data['account_proxy']);
		}

		// Connect to Twitter
		$content = $connection->get('account/verify_credentials');

		// Validate successfull login
		if ($connection->lastStatusCode() != 200) {
			global $errormessage;
			$errormessage[] = 'Cannot connect to Twitter API, verify your credentials.';
			if (!empty($data['account_proxy'])) {
				$errormessage[] = 'Or the proxy you entered.';
			}
			$errflag = true;
		} 

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		// Insert query
		mysqli_query($maindb, "INSERT INTO cb_twitter_settings (account_name, account_proxy, api_key, api_secret, access_token, access_token_secret) VALUES ('$data[account_name]', '$data[account_proxy]', '$data[api_key]', '$data[api_secret]', '$data[access_token]', '$data[access_token_secret]')");

		global $new_account_id;
		$new_account_id = mysqli_insert_id($maindb);

		return true;
	}

	/////////////////////////////////////
	//                                 //
	//     (2) Twitter Settings        //
	//                                 //
	/////////////////////////////////////

	else if ($type == 'twitter_settings') {

		$data['select_account'] = $detail;

		$errormessage = array();
		$errflag = false;

		if (!is_numeric($data['select_account'])) {
			global $errormessage;
			$errormessage[] = 'Please select an account.';
			$errflag = true;
		}

		if (empty($data['bitly_api_key'])) {
			global $errormessage;
			$errormessage[] = 'Please enter a ShortyLinks api key.';
			$errflag = true;
		}

		if (!is_numeric($data['tweet_frequency'])) {
			global $errormessage;
			$errormessage[] = 'Please select a tweet frequency.';
			$errflag = true;
		}

		if (!is_numeric($data['image_ratio'])) {
			global $errormessage;
			$errormessage[] = 'Please select an image ratio.';
			$errflag = true;
		}

		// Validate categories_val
		$categories_active = 0;
		foreach($data['categories_val_t'] as $my_categories_tag) {
			if (!empty($my_categories_tag)) {
				$categories_active = 1;
			}
		}

		if (count($data['categories_val_t']) < 1 && $categories_active != 1) {
			global $errormessage;
			$errormessage[] = 'Select at least one category.';
			$errflag = true;
		}

		if (!is_numeric($data['tweet_by_models'])) {
			global $errormessage;
			$errormessage[] = 'Please choose if tweet by models.';
			$errflag = true;
		}

		if (!is_numeric($data['select_twitter_traffic'])) {
			global $errormessage;
			$errormessage[] = 'Please select where to send traffic to.';
			$errflag = true;
		}

		global $maindb;

		if (is_numeric($data['select_twitter_traffic']) && ($data['select_twitter_traffic'] == 2 || $data['select_twitter_traffic'] == 3)) {

			$result = mysqli_query($maindb, "SELECT gallery_folder, current_url FROM cb_script_settings WHERE entry_id='1'");
			$script_detail = mysqli_fetch_assoc($result);
			$gallery_folder = $script_detail['gallery_folder'];
			$current_url = $script_detail['current_url'];

			if(empty($gallery_folder) || empty($current_url)) {
				global $errormessage;
				$errormessage[] = 'Please go filling up the settings section before creating a Twitter account.';
				$errflag = true;
			}
		}

		if (is_numeric($data['select_twitter_traffic']) && $data['select_twitter_traffic'] == 4) {
			if (empty($data['custom_url'])) {
				global $errormessage;
				$errormessage[] = 'Please enter a custom URL.';
				$errflag = true;
			}
		}

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		$data['select_account'] = sanitize($data['select_account']);
		$data['tweet_frequency'] = sanitize($data['tweet_frequency']);
		$data['image_ratio'] = sanitize($data['image_ratio']);
		$data['categories_val_t'] = sanitize_arrays($data['categories_val_t']);
		$data['tweet_by_models'] = sanitize($data['tweet_by_models']);
		$data['select_twitter_traffic'] = sanitize($data['select_twitter_traffic']);
		$data['custom_url'] = sanitize($data['custom_url']);
		$data['bitly_api_key'] = sanitize($data['bitly_api_key']);

		// Match categories
		$match_categories = get_limit_details();
		$categories_error = 0;
		if (count($data['categories_val_t']) > 0 && count($match_categories) > 0) {
			foreach($data['categories_val_t'] as $check_categories) {
				if (!empty($check_categories) && !in_array($check_categories, $match_categories)) {
					$categories_error = 1;
				}
			}
		}

		if (count($data['categories_val_t']) > 0 && count($match_categories) > 0 && $categories_error == 1) {
			global $errormessage;
			$errormessage[] = 'You cannot have more categories or different ones than in settings.';
			$errflag = true;
		}

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		if (is_array($data['categories_val_t'])) {

			// Truncate catego targeting table
			reset_category_twitter($_GET['id']);

			foreach($data['categories_val_t'] as $category_slug) {
				if (!empty($category_slug)) {

					// Add Categories
					add_category_twitter($_GET['id'], $category_slug);
				}
			}
		}

		// Update query
		mysqli_query($maindb, "UPDATE cb_twitter_settings SET tweet_frequency='$data[tweet_frequency]', image_ratio='$data[image_ratio]', tweet_by_models='$data[tweet_by_models]', select_twitter_traffic='$data[select_twitter_traffic]', custom_url='$data[custom_url]', bitly_api_key='$data[bitly_api_key]' WHERE entry_id='$data[select_account]'");

		return true;
	}

	/////////////////////////////////////
	//                                 //
	//        (3) Twitter Edit         //
	//                                 //
	/////////////////////////////////////

	else if ($type == 'twitter_edit') {

		$errormessage = array();
		$errflag = false;

		if (!is_numeric($data['account_id'])) {
			global $errormessage;
			$errormessage[] = 'Please select an account.';
			$errflag = true;
		}

		if (!empty($data['edit_account_proxy']) && !preg_match('/\d{1,3}\.\d{1,3}\.\d{1,3}\.\d{1,3}(?:\s{1,2}|:)\d{1,5}$/', $data['edit_account_proxy'])) {
			global $errormessage;
			$errormessage[] = 'Wrong proxy format, proxies must be like this: xxx.xxx.xxx.xxx:xxx';
			$errflag = true;
		}

		if (empty($data['edit_api_key'])) {
			global $errormessage;
			$errormessage[] = 'Please enter an api_key.';
			$errflag = true;
		}

		if (empty($data['edit_api_secret'])) {
			global $errormessage;
			$errormessage[] = 'Please enter an api secret.';
			$errflag = true;
		}

		if (empty($data['edit_access_token'])) {
			global $errormessage;
			$errormessage[] = 'Please enter an access token.';
			$errflag = true;
		}

		if (empty($data['edit_access_token_secret'])) {
			global $errormessage;
			$errormessage[] = 'Please enter an access token_secret.';
			$errflag = true;
		}

		if (empty($data['edit_bitly_api_key'])) {
			global $errormessage;
			$errormessage[] = 'Please enter a ShortyLinks api key.';
			$errflag = true;
		}

		if (!is_numeric($data['edit_tweet_by_models'])) {
			global $errormessage;
			$errormessage[] = 'Please choose if tweet by models.';
			$errflag = true;
		}

		if (!is_numeric($data['edit_tweet_frequency'])) {
			global $errormessage;
			$errormessage[] = 'Please select a tweet frequency.';
			$errflag = true;
		}

		if (!is_numeric($data['edit_image_ratio'])) {
			global $errormessage;
			$errormessage[] = 'Please select an image ratio.';
			$errflag = true;
		}

		// Validate categories_val
		$categories_active = 0;
		foreach($data['categories_val_te'] as $my_categories_tag) {
			if (!empty($my_categories_tag)) {
				$categories_active = 1;
			}
		}

		if (count($data['categories_val_te']) < 1 && $categories_active != 1) {
			global $errormessage;
			$errormessage[] = 'Select at least one category.';
			$errflag = true;
		}

		if (!is_numeric($data['edit_select_twitter_traffic'])) {
			global $errormessage;
			$errormessage[] = 'Please select where to send traffic to.';
			$errflag = true;
		}

		global $maindb;

		if (is_numeric($data['edit_select_twitter_traffic']) && ($data['edit_select_twitter_traffic'] == 2 || $data['edit_select_twitter_traffic'] == 3)) {

			$result = mysqli_query($maindb, "SELECT gallery_folder, current_url FROM cb_script_settings WHERE entry_id='1'");
			$script_detail = mysqli_fetch_assoc($result);
			$gallery_folder = $script_detail['gallery_folder'];
			$current_url = $script_detail['current_url'];

			if(empty($gallery_folder) || empty($current_url)) {
				global $errormessage;
				$errormessage[] = 'Please go filling up the settings section before creating a Twitter account.';
				$errflag = true;
			}
		}

		if (is_numeric($data['edit_select_twitter_traffic']) && $data['edit_select_twitter_traffic'] == 4) {
			if (empty($data['edit_custom_url'])) {
				global $errormessage;
				$errormessage[] = 'Please enter a custom URL.';
				$errflag = true;
			}
		}

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		$data['account_id'] = sanitize($data['account_id']);
		$data['edit_account_proxy'] = sanitize($data['edit_account_proxy']);
		$data['edit_api_key'] = sanitize($data['edit_api_key']);
		$data['edit_api_secret'] = sanitize($data['edit_api_secret']);
		$data['edit_access_token'] = sanitize($data['edit_access_token']);
		$data['edit_access_token_secret'] = sanitize($data['edit_access_token_secret']);
		$data['edit_tweet_frequency'] = sanitize($data['edit_tweet_frequency']);
		$data['edit_image_ratio'] = sanitize($data['edit_image_ratio']);
		$data['categories_val_te'] = sanitize_arrays($data['categories_val_te']);
		$data['edit_tweet_by_models'] = sanitize($data['edit_tweet_by_models']);
		$data['edit_bitly_api_key'] = sanitize($data['edit_bitly_api_key']);

		// Match categories
		$match_categories = get_limit_details();
		$categories_error = 0;
		if (count($data['categories_val_te']) > 0 && count($match_categories) > 0) {
			foreach($data['categories_val_te'] as $check_categories) {
				if (!empty($check_categories) && !in_array($check_categories, $match_categories)) {
					$categories_error = 1;
				}
			}
		}

		if (count($data['categories_val_te']) > 0 && count($match_categories) > 0 && $categories_error == 1) {
			global $errormessage;
			$errormessage[] = 'You cannot have more categories or different ones than in settings.';
			$errflag = true;
		}

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		if (is_array($data['categories_val_te'])) {

			// Truncate catego targeting table
			reset_category_twitter($data['account_id']);

			foreach($data['categories_val_te'] as $category_slug) {
				if (!empty($category_slug)) {

					// Add Categories
					add_category_twitter($data['account_id'], $category_slug);
				}
			}
		}

		// Validate Twitter connection
		require_once dirname(dirname(__FILE__)) . '/twitter/library/twitteroauth.php';

		// Prepare connection to Twitter
		$connection = new TwitterOAuth($data['edit_api_key'], $data['edit_api_secret'], $data['edit_access_token'], $data['edit_access_token_secret']);

		// If using proxies
		if (!empty($data['edit_account_proxy'])) {

			// Use proxy
			$connection->setProxy($data['edit_account_proxy']);
		}

		// Connect to Twitter
		$content = $connection->get('account/verify_credentials');

		// Validate successfull login
		if ($connection->lastStatusCode() != 200) {
			global $errormessage;
			$errormessage[] = 'Cannot connect to Twitter API, verify your credentials.';
			if (!empty($data['edit_account_proxy'])) {
				$errormessage[] = 'Or the proxy you entered.';
			}
			$errflag = true;
		} 

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		// Update query
		mysqli_query($maindb, "UPDATE cb_twitter_settings SET account_proxy='$data[edit_account_proxy]', api_key='$data[edit_api_key]', api_secret='$data[edit_api_secret]', access_token='$data[edit_access_token]', access_token_secret='$data[edit_access_token_secret]', tweet_frequency='$data[edit_tweet_frequency]', image_ratio='$data[edit_image_ratio]', tweet_by_models='$data[edit_tweet_by_models]', select_twitter_traffic='$data[edit_select_twitter_traffic]', custom_url='$data[edit_custom_url]', bitly_api_key='$data[edit_bitly_api_key]' WHERE entry_id='$data[account_id]'");

		return true;
	}

	/////////////////////////////////////
	//                                 //
	//       (4) Tweet Hashtags        //
	//                                 //
	/////////////////////////////////////

	else if ($type == 'tweet_hashtags') {

		$errormessage = array();
		$errflag = false;

		if (!is_numeric($data['manual_category'])) {
			global $errormessage;
			$errormessage[] = 'Please select a category.';
			$errflag = true;
		}

		if (empty($data['manual_names'])) {
			global $errormessage;
			$errormessage[] = 'Please add at least one hashtag.';
			$errflag = true;
		}

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		global $maindb;

		$data['manual_category'] = sanitize($data['manual_category']);
		$data['manual_names'] = clean_inputs($data['manual_names']);

		// Insert list into DB
		$entries = array();
		if (is_array($data['manual_names']) || !empty($data['manual_names'])) {

			if(strpos($data['manual_names'], "\n")){
				$entries = explode("\n", $data['manual_names']);
			} 
			else {
				$entries = array($data['manual_names']);
			}
			if (count($entries) > 1) {
				$entries = array_map('trim', $entries);
				$entries = array_unique($entries);
			}
			foreach($entries as $name){

				$name = trim(sanitize($name));

				if (!empty($name)) {

					// Add to table
					mysqli_query($maindb, "INSERT INTO cb_tweet_hashtags (tweet_hashtag, model_category) VALUES ('$name', '$data[manual_category]')");
				}
			}
		}

		return true;
	}

	/////////////////////////////////////
	//                                 //
	//   (5) Tweet Name Wrapper        //
	//                                 //
	/////////////////////////////////////

	else if ($type == 'tweet_name_wrapper') {

		$errormessage = array();
		$errflag = false;

		if (empty($data['manual_names'])) {
			global $errormessage;
			$errormessage[] = 'Please add at least one name wrapper.';
			$errflag = true;
		}

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		global $maindb;

		$data['manual_names'] = clean_inputs($data['manual_names']);

		// Insert list into DB
		$entries = array();
		if (is_array($data['manual_names']) || !empty($data['manual_names'])) {

			if(strpos($data['manual_names'], "\n")){
				$entries = explode("\n", $data['manual_names']);
			} 
			else {
				$entries = array($data['manual_names']);
			}
			if (count($entries) > 1) {
				$entries = array_map('trim', $entries);
				$entries = array_unique($entries);
			}
			foreach($entries as $name){

				$name = trim(sanitize($name));
				$name_size = strlen(html_entity_decode($name, ENT_QUOTES | ENT_XML1, 'UTF-8'));

				if (!empty($name) && strlen($name_size) < 17) {

					// Add to table
					mysqli_query($maindb, "INSERT INTO cb_tweet_name_wrapper (tweet_name_wrapper) VALUES ('$name')");
				}
			}
		}

		return true;
	}

	/////////////////////////////////////
	//                                 //
	//   (6) Tweet Invite Wrapper      //
	//                                 //
	/////////////////////////////////////

	else if ($type == 'tweet_invite_wrapper') {

		$errormessage = array();
		$errflag = false;

		if (empty($data['manual_names'])) {
			global $errormessage;
			$errormessage[] = 'Please add at least one invite wrapper.';
			$errflag = true;
		}

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		global $maindb;

		$data['manual_names'] = clean_inputs($data['manual_names']);

		// Insert list into DB
		$entries = array();
		if (is_array($data['manual_names']) || !empty($data['manual_names'])) {

			if(strpos($data['manual_names'], "\n")){
				$entries = explode("\n", $data['manual_names']);
			} 
			else {
				$entries = array($data['manual_names']);
			}
			if (count($entries) > 1) {
				$entries = array_map('trim', $entries);
				$entries = array_unique($entries);
			}
			foreach($entries as $name){

				$name = trim(sanitize($name));
				$name_size = strlen(html_entity_decode($name, ENT_QUOTES | ENT_XML1, 'UTF-8'));

				if (!empty($name) && strlen($name_size) < 27) {

					// Add to table
					mysqli_query($maindb, "INSERT INTO cb_tweet_invite_wrapper (tweet_invite_wrapper) VALUES ('$name')");
				}
			}
		}

		return true;
	}

	/////////////////////////////////////
	//                                 //
	//        (7) Auto-Twitting        //
	//                                 //
	/////////////////////////////////////

	else if ($type == 'auto_twitting') {

		$errormessage = array();
		$errflag = false;

		if (!is_numeric($data['enable_auto_twitting'])) {
			global $errormessage;
			$errormessage[] = 'Please choose if enable auto-twitting.';
			$errflag = true;
		}

		if (!is_numeric($data['add_model_name'])) {
			global $errormessage;
			$errormessage[] = "Please choose if add model's name.";
			$errflag = true;
		}

		if (is_numeric($data['add_model_name']) && $data['add_model_name'] == 1) {
			if (!is_numeric($data['model_name_ratio'])) {
				global $errormessage;
				$errormessage[] = 'Please select add name ratio.';
				$errflag = true;
			}
		}

		if (!is_numeric($data['hashtag_ratio'])) {
			global $errormessage;
			$errormessage[] = 'Please select add hashtag ratio.';
			$errflag = true;
		}

		if (!is_numeric($data['link_ratio'])) {
			global $errormessage;
			$errormessage[] = 'Please select add link ratio.';
			$errflag = true;
		}

		if (!is_numeric($data['content_ratio'])) {
			global $errormessage;
			$errormessage[] = 'Please select add filler content ratio.';
			$errflag = true;
		}

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		global $maindb;

		$data['enable_auto_twitting'] = sanitize($data['enable_auto_twitting']);
		$data['add_model_name'] = sanitize($data['add_model_name']);
		$data['model_name_ratio'] = sanitize($data['model_name_ratio']);
		$data['hashtag_ratio'] = sanitize($data['hashtag_ratio']);
		$data['link_ratio'] = sanitize($data['link_ratio']);
		$data['content_ratio'] = sanitize($data['content_ratio']);

		// Update query
		mysqli_query($maindb, "UPDATE cb_auto_twitting SET enable_auto_twitting='$data[enable_auto_twitting]', add_model_name='$data[add_model_name]', model_name_ratio='$data[model_name_ratio]', hashtag_ratio='$data[hashtag_ratio]', link_ratio='$data[link_ratio]', content_ratio='$data[content_ratio]' WHERE entry_id='1'");

		return true;
	}

	/////////////////////////////////////
	//                                 //
	//      (8) Tweet By Models        //
	//                                 //
	/////////////////////////////////////

	else if ($type == 'tweet_by_models') {

		$errormessage = array();
		$errflag = false;

		if (!is_numeric($data['manual_category'])) {
			global $errormessage;
			$errormessage[] = 'Please select a category.';
			$errflag = true;
		}

		if (empty($data['manual_names'])) {
			global $errormessage;
			$errormessage[] = 'Please add at least one model name.';
			$errflag = true;
		}

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		$data['manual_category'] = sanitize($data['manual_category']);
		$data['manual_names'] = clean_inputs($data['manual_names']);

		global $maindb;

		// Insert list into DB
		$entries = array();
		if (is_array($data['manual_names']) || !empty($data['manual_names'])) {

			if(strpos($data['manual_names'], "\n")){
				$entries = explode("\n", $data['manual_names']);
			} 
			else {
				$entries = array($data['manual_names']);
			}

			if (count($entries) > 1) {
				$entries = array_map('trim', $entries);
				$entries = array_unique($entries);
			}

			// [1] -  Select script settings
			$scrtres = mysqli_query($maindb, "SELECT image_folder FROM cb_script_settings WHERE entry_id='1'");
			$script_detail = mysqli_fetch_assoc($scrtres);
			$image_folder = $script_detail['image_folder'];

			$i = 1;

			foreach($entries as $name){

				if ($i < 100){

					$name = trim(sanitize($name));
					$txt_line = explode("|", $name);
					$model_name = $txt_line[0];
					$model_thumbnail = $txt_line[1];

					if (!empty($model_thumbnail) && strpos($model_thumbnail, 'http')!==false){

						// Set image name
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

						$path_img = dirname(dirname(dirname(__FILE__))) . $image_folder . $img_name;
						$model_img_path = $image_folder . $img_name;

						cb_download_img($img_target, $path_img);

						if (!file_exists($path_img) && filesize($path_img) < 1){
							global $errormessage;
							$errormessage[] = 'Cannot download image: ' . $img_target;
							$errflag = true;
						}
					}

					// If there are input validation errors; return false
					if($errflag) {
						global $errormessage;
						global $editdata;
						$editdata = $data;
						return false;
					}

					if (!empty($model_name)) {

						// Select model ID
						$cntres = mysqli_query($maindb, "SELECT entry_id, model_thumbnail, model_img_path FROM cb_aggregator_content WHERE model_name='$model_name'");
						$model_detail = mysqli_fetch_assoc($cntres);
						$model_id = $model_detail['entry_id'];

						if (empty($model_thumbnail)){
							$model_thumbnail = $model_detail['model_thumbnail'];
						}

						if (empty($model_img_path)){
							$model_img_path = $model_detail['model_img_path'];
						}

						// Add to table
						mysqli_query($maindb, "INSERT INTO cb_tweet_by_models (model_id, model_category, model_name, model_thumbnail, model_img_path, model_status) VALUES ('$model_id', '$data[manual_category]', '$model_name', '$model_thumbnail', '$model_img_path', '1')");

						$i++;

					}
				}
			}
		}

		return true;
	}
}

?>