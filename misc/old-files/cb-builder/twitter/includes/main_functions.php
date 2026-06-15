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

function cb_test_content($content)
{
	$contains_cyrillic = (bool) preg_match('/[\p{Cyrillic}]/u', $content);
	if ($contains_cyrillic) {
		$content = preg_replace("/[\p{Cyrillic}]/u", "", $content);
		$content = str_replace('  ', '', $content);
		$content = str_replace('!,!', '', $content);
		$content = str_replace('!!', '', $content);
		$content = str_replace(' i ', ' I ', $content);
	}

	if (strlen($content) <= 40) {
		return false;
	}
	return $content;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function validate_twitter_frequency($last_tweeted, $value)
{
	$current_time = time();
	$time_difference = $current_time - $last_tweeted;

	switch($value) {

	case '1':
		if($time_difference > 15) {return true;}
		break;

	case '2':
		if($time_difference > 30) {return true;}
		break;

	case '3':
		if($time_difference > 45) {return true;}
		break;

	case '4':
		if($time_difference > 60) {return true;}
		break;

	case '5':
		if($time_difference > (60 * 2)) {return true;}
		break;

	case '6':
		if($time_difference > (60 * 3)) {return true;}
		break;

	case '7':
		if($time_difference > (60 * 4)) {return true;}
		break;

	case '8':
		if($time_difference > (60 * 5)) {return true;}
		break;

	case '9':
		if($time_difference > (60 * 6)) {return true;}
		break;

	case '10':
		if($time_difference > (60 * 7)) {return true;}
		break;

	case '11':
		if($time_difference > (60 * 8)) {return true;}
		break;

	case '12':
		if($time_difference > (60 * 9)) {return true;}
		break;

	case '13':
		if($time_difference > (60 * 10)) {return true;}
		break;

	case '14':
		if($time_difference > (60 * 11)) {return true;}
		break;

	case '15':
		if($time_difference > (60 * 12)) {return true;}
		break;

	case '16':
		if($time_difference > (60 * 13)) {return true;}
		break;

	case '17':
		if($time_difference > (60 * 14)) {return true;}
		break;

	case '18':
		if($time_difference > (60 * 15)) {return true;}
		break;

	case '19':
		if($time_difference > (60 * 16)) {return true;}
		break;

	case '20':
		if($time_difference > (60 * 17)) {return true;}
		break;

	case '21':
		if($time_difference > (60 * 18)) {return true;}
		break;

	case '22':
		if($time_difference > (60 * 19)) {return true;}
		break;

	case '23':
		if($time_difference > (60 * 20)) {return true;}
		break;

	case '24':
		if($time_difference > (60 * 30)) {return true;}
		break;

	case '25':
		if($time_difference > (60 * 40)) {return true;}
		break;

	case '26':
		if($time_difference > (60 * 50)) {return true;}
		break;

	case '27':
		if($time_difference > (60 * 60)) {return true;}
		break;

	case '28':
		if($time_difference > ((60 * 60) * 2)) {return true;}
		break;

	case '29':
		if($time_difference > ((60 * 60) * 3)) {return true;}
		break;

	case '30':
		if($time_difference > ((60 * 60) * 4)) {return true;}
		break;

	case '31':
		if($time_difference > ((60 * 60) * 5)) {return true;}
		break;

	case '32':
		if($time_difference > ((60 * 60) * 6)) {return true;}
		break;
	}

	return false;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_fetch_images_twitter($url, $file_path) 
{
   	$out = fopen($file_path, 'wb');
   	if ($out == FALSE){

		echo "Could not create image\n";
		cb_write_errors('Could not create image', 'cb.twitter.php');

		// End cron log
		cb_end_cron('cb.twitter.php');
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

function cb_download_images_twitter($img_target, $path_img) 
{
	echo "\nDownloading image ...\n";
	cb_fetch_images_twitter($img_target, $path_img);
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

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_rand_space_twitter($array, $sort)
{
	if (empty($array)){
		return '';
	}

	switch($sort) {

	case '1':
		$random_space = array(". ", "! ", ", ");
		break;

	case '2':
		$random_space = array(" and ", ", ", "! ");
		break;
	}

	$rand_keyz = array_rand($random_space, 1);
	$space = $random_space[$rand_keyz];
	return $space;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_clean_tags_twitter($string)
{
	if (!preg_match("/[A-Za-z]/", $string)){
		return '';
	}

	$i = 0;
	$found = false;
	$word_list = '';
	if(substr(trim($string), 0, 1) === "#"){
		$found = true;
	}
	$text_array = array();
	$split_array = explode('#', $string);
	foreach($split_array as $split_text){
		if (!empty($split_text)){
			$text_array[] = trim($split_text);
		}
	}

	$num_items = count($text_array);
	foreach($text_array as $items){
  		if(++$i === $num_items || $i == 1 && !$found) {
 			$word_list .= $items . ' ';
  		}
		else {
 			$word_list .= $items . ', ';
  		}
	}

	return $word_list;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function decision_statistic($value)
{
	if ($value == '0') {
		return false;
	}
	else if ($value == 1) {
		return true;
	}
	else if ($value == 2) {
		$random = mt_rand(1, 2);
	}
	else {
		$value = (1000 / $value);
		$random = mt_rand(0, 1000);
	}

	if($value > $random) {
		return true; 
	} 
	else {
		return false;
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function get_api_data($url) 
{
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, $url);
     	curl_setopt($ch, CURLOPT_VERBOSE, 0);
   	curl_setopt($ch, CURLOPT_FAILONERROR, false);
     	curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 20);
     	curl_setopt($ch, CURLOPT_TIMEOUT, 30);
     	curl_setopt($ch, CURLOPT_MAXREDIRS, 5);
	$data = curl_exec($ch);
	curl_close($ch);
	return $data;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function get_shorty_links_url($key, $url) 
{
	$connect_url = 'http://lnk.ac/api.php?signature=' . $key . '&action=shorturl&format=json&url=' . urlencode($url) . '';
	$json = get_api_data($connect_url);

	$data = json_decode($json, true);
	$code = $data['statusCode'];
	$status = $data['status'];
	$shorturl = $data['shorturl'];
	$message = $data['message'];

	if($code == '200' && ($status == 'success' || strpos($message, 'already exists in database')!==false)){
		return $shorturl;
	}

	return '';
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function validate_proxy($proxy) 
{
  	$splited = explode(':', $proxy);
	$timeout = 8;

  	if($con = @fsockopen($splited[0], $splited[1], $error_number, $error_message, $timeout)) {
    		fclose($con);
		return true;
	} 

	return false;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_get_random($matches)
{
	$rand = array_rand($split = explode("|", $matches[1]));
	return $split[$rand];
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_spin_spintax($str)
{
	$new_str = preg_replace_callback('/\{([^{}]*)\}/im', "cb_get_random", $str);
	if ($new_str !== $str) $str = cb_spin_spintax($new_str);
	return $str;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////


function cb_get_content_one($model_content, $maximum_size) 
{
	// [1] - Try to select content
	$split_array = explode('.', $model_content);
	$text_array = array();
	foreach($split_array as $split_text){
		if (!empty($split_text)){
			if (str_word_count($split_text) > 1 && strlen($split_text) <= $maximum_size){
				$text_array[] = trim($split_text);
			}
		}
	}

	return $text_array;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_get_content_two($model_content, $maximum_size) 
{
	// [2] - Try to select content
	$split_array = explode('!', $model_content);
	$text_array = array();
	foreach($split_array as $split_text){
		if (!empty($split_text)){
			if (str_word_count($split_text) > 1 && strlen($split_text) <= $maximum_size){
				$text_array[] = trim($split_text);
			}
		}
	}

	return $text_array;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_get_content_three($model_content, $maximum_size) 
{
 	// [3] - Try to select content
	$split_array = explode(', ', $model_content);
	$text_array = array();
	foreach($split_array as $split_text){
		if (!empty($split_text)){
			if (str_word_count($split_text) > 1 && strlen($split_text) <= $maximum_size){
				$text_array[] = trim($split_text);
			}
		}
	}    

	return $text_array;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_get_content_four($model_content, $maximum_size) 
{
 	// [4] - Try to select content
	$check_array = array();
	$split = explode(" ", $model_content);
	foreach($split as $split_string){
		if (!empty($split_string)){
			if(!preg_match('/([0-9]),(d+)?/', $split_string)){
        			$check_array[] = trim($split_string);
			}
		}
	}

	if (count($check_array) > 0){
		$model_content =  join(' ', $check_array);
	}

	$split_array = explode(',', $model_content);
	$text_array = array();
	foreach($split_array as $split_text){
		if (!empty($split_text)){
			if (str_word_count($split_text) > 1 && strlen($split_text) <= $maximum_size){
				$text_array[] = trim($split_text);
			}
		}
	} 

	return $text_array;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_chimp_rewritter_api_twitter($content_to_spin, $model_name, $tweet_hashtag)
{
	global $maindb;

	require_once WPBD_PATH . '/functions/cpr.class.php';

	// [1] -  Select script settings
	$scrtres = mysqli_query($maindb, "SELECT * FROM wp_cbb_chimp_rewritter WHERE entry_id='1'");
	$script_detail = mysqli_fetch_assoc($scrtres);
	$enable_chimp_rewritter = $script_detail['enable_chimp_rewritter_twitter'];
	$cr_account_email = $script_detail['cr_account_email'];
	$cr_api_key = $script_detail['cr_api_key'];
	$cr_aid = $script_detail['cr_aid'];
	$cr_synonym_replacement_quality = $script_detail['cr_synonym_replacement_quality'];
	$cr_phrase_replacement_quality = $script_detail['cr_phrase_replacement_quality'];
	$cr_rewrite_sentences = $script_detail['cr_rewrite_sentences'];
	$no_spintax = 0;
	$connect_timeout = 25;
	$time_out = 30;

	// Protect model name
	if(!empty($model_name)){
		$name_replaced = '###' . $model_name . '###';
		$content_to_spin = str_replace($model_name, $name_replaced, $content_to_spin);
	}

	// Protect hashtag
	if(!empty($tweet_hashtag) && strpos($tweet_hashtag, '#')!==false){
		$tweet_hashtag = trim($tweet_hashtag);
		$hashtag_replaced = ' ###' . $tweet_hashtag . '### ';
		$content_to_spin = str_replace($tweet_hashtag, $hashtag_replaced, $content_to_spin);
	}

	// Protect :LINK:
	if(strpos($content_to_spin, ':LINK:')!==false){
		$content_to_spin = str_replace(':LINK:', '###:LINK:###', $content_to_spin);
	}

	// Clean
	$content_to_spin = trim($content_to_spin);
	$content_to_spin = str_replace('  ', ' ', $content_to_spin);

	// Mysql DB failsafe
	if (!$scrtres || !mysqli_num_rows($scrtres) || $enable_chimp_rewritter != 1) {
		return array ('chimp_rewritter_enable' => '0', 'spin_response' => '', 'rewritten_text' => '', 'spin_response' => '', 'stats_error' => '', 'remaining_this_month' => '');
	}

	// Call Chimp Rewritter API
	$chimpObj = new ChimpRewriter($cr_account_email, $cr_api_key, $cr_aid , $cr_synonym_replacement_quality, $cr_phrase_replacement_quality, $cr_rewrite_sentences, $no_spintax, $connect_timeout, $time_out);

	// Fetch Stats
	$stats = $chimpObj->Statistics();
	$stats_result = json_decode($stats, true);
	$stats_error = $stats_result['error'];
	$remaining_this_month = $stats_result['remainingthismonth'];

	// Failsafe
	if (!empty($error) || empty($error) && $remaining_this_month < 1) {
		return array ('chimp_rewritter_enable' => '1', 'spin_response' => '', 'rewritten_text' => '', 'spin_response' => '', 'stats_error' => $stats_error, 'remaining_this_month' => $remaining_this_month);
	}

	// Spin content
	$rewritten_text = $chimpObj->ChimpRewrite($content_to_spin);

	// Set content
	$nested_result = json_decode($rewritten_text, true);
	$tweet_content_raw = $nested_result['output'];
	$spin_response = $nested_result['status'];

	// Spin spintx
	$tweet_content = cb_spin_spintax($tweet_content_raw);

	$spin_was_ok = false;
	for($x = 1; $x < 30; $x++){

		// [1] -  Select tweet post
		$tweet_content = str_replace("'", '&#39;', $tweet_content);
		$dupres = mysqli_query($maindb, "SELECT * FROM wp_cbb_twitter_posts WHERE account_id='$account_id' AND twitter_post='$tweet_content'");

		// Mysql DB failsafe
		if (!$dupres || !mysqli_num_rows($dupres)) {
			$spin_was_ok = false;
			break;
		}
		else {
			echo "[{$x}] - Respinning\n";
			$spin_was_ok = true;
			$tweet_content = cb_spin_spintax($tweet_content_raw);
			continue;
		}
	}

	// Remove protection
	$tweet_content = str_replace('&#39;', "'", $tweet_content);
	if(strpos($tweet_content, '###')!==false){
		$tweet_content = str_replace('###', '', $tweet_content);
	}

	echo "\n==============================\n";
	echo "Response: $spin_response\n";
	echo "Spinned Content: $tweet_content\n";
	echo "==============================\n";

	return array ('chimp_rewritter_enable' => '1', 'rewritten_text' => $tweet_content, 'spin_response' => $spin_response, 'stats_error' => $stats_error, 'remaining_this_month' => $remaining_this_month);
}

?>