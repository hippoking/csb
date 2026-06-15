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

function cb_remove_stop_words($string)
{
	// Remove stop words
	$stop_words = "a,am,an,and,any,are,aren't,as,at,be,can't,cannot,could,couldn't,did,didn't,doesn't,don't,had,hadn't,has,hasn't,have,haven't,having,he,he'd,he'll
	,he's,here's,hers,herself,him,himself,his,how,how's,i,i'd,i'll,i'm,i've,if,in,into,is,isn't,it,it's,its,itself,let's,me,shan't,she'd,she'll,she's,should,shouldn't,so,some
	,such,than,that,that's,the,their,theirs,them,themselves,then,there,there's,these,they,they'd,they'll,they're,they've,this,was,wasn't,we,we'd,we'll,we're,we've,were,weren't
	,what,what's,when,when's,where,where's,which,while,who,who's,whom,why,why's,with,won't,would,wouldn't,you,you'd,you'll,you're,you've,your,yours";

	$stop_words = explode(",", $stop_words);
	$search = strtolower($string);
	$search = explode(" ", $search);
	foreach($search as $value){
    		if(!in_array($value, $stop_words)){
       		$query[] = $value;
    		}
	} 

    	$url_cleaned = implode(" ", $query);
	if (str_word_count($url_cleaned) > 3){
    		$string = $url_cleaned;
	}

	if (empty($string)){
    		return false;
	}

	return $string;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_clean_tags($string)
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

function cb_check_uppercase($string)
{
	$string_list = '';
	$split_array = explode(" ", $string);
	foreach($split_array as $split_text){
		if (!empty($split_text)){
			if (preg_match("/[A-Za-z0-9]/", $split_text) && strtoupper($split_text) == $split_text && strlen($split_text) > 1 && $split_text !== 'HD'){
				$split_text = strtolower($split_text);
			}

 			$string_list .= $split_text . ' ';
		}
	}

	$string_list = str_replace('  ', ' ', $string_list);
	return trim($string_list);
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_rand_space($array, $sort)
{
	if (empty($array)){
		return '';
	}

	switch($sort) {

	case '1':
		$random_space = array(" and ", ", ", " and ");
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

function cb_split_content($model_content)
{
	// [1] - Try to build title
	$split_array = explode(',', $model_content);
	$text_array = array();
	foreach($split_array as $split_text){
		if (!empty($split_text)){
			if (str_word_count($split_text) > 5 && str_word_count($split_text) <= 15){
				$text_array[] = trim($split_text);
			}
		}
	}

	// [1] - Try to build title
	if (!is_array($text_array) || empty($text_array)){
		$split_array = explode('.', $model_content);
		$text_array = array();
		foreach($split_array as $split_text){
			if (!empty($split_text)){
				if (str_word_count($split_text) > 5 && str_word_count($split_text) <= 15){
					$text_array[] = trim($split_text);
				}
			}
		}
	}

	if (!is_array($text_array) || empty($text_array)){
		$split_array = explode('!', $model_content);
		$text_array = array();
		foreach($split_array as $split_text){
			if (!empty($split_text)){
				if (str_word_count($split_text) > 5 && str_word_count($split_text) <= 15){
					$text_array[] = trim($split_text);
				}
			}
		}
	}

	// [2] - Try to select title
	if (!is_array($text_array) || empty($text_array)){
		$split_array = null;
		$split_array = explode('.', $model_content);
		$text_array = array();
		foreach($split_array as $split_text){
			if (!empty($split_text)){
				if (str_word_count($split_text) > 4 && str_word_count($split_text) <= 20){
					$text_array[] = trim($split_text);
				}
			}
		}
	}

	if (!is_array($text_array) || empty($text_array)){
		$split_array = explode('!', $model_content);
		$text_array = array();
		foreach($split_array as $split_text){
			if (!empty($split_text)){
				if (str_word_count($split_text) > 4 && str_word_count($split_text) <= 20){
					$text_array[] = trim($split_text);
				}
			}
		}
	}

	if (!is_array($text_array) || empty($text_array)){
		$split_array = explode(',', $model_content);
		$text_array = array();
		foreach($split_array as $split_text){
			if (!empty($split_text)){
				if (str_word_count($split_text) > 4 && str_word_count($split_text) <= 20){
					$text_array[] = trim($split_text);
				}
			}
		}
	}

	// [3] - Try to select title
	if (!is_array($text_array) || empty($text_array)){
		$split_array = null;
		$split_array = explode('.', $model_content);
		$text_array = array();
		foreach($split_array as $split_text){
			if (!empty($split_text)){
				if (str_word_count($split_text) > 3 && str_word_count($split_text) <= 25){
					$text_array[] = trim($split_text);
				}
			}
		}
	}	

	if (!is_array($text_array) || empty($text_array)){
		$split_array = explode('!', $model_content);
		$text_array = array();
		foreach($split_array as $split_text){
			if (!empty($split_text)){
				if (str_word_count($split_text) > 3 && str_word_count($split_text) <= 25){
					$text_array[] = trim($split_text);
				}
			}
		}
	}

	if (!is_array($text_array) || empty($text_array)){
		$split_array = explode(',', $model_content);
		$text_array = array();
		foreach($split_array as $split_text){
			if (!empty($split_text)){
				if (str_word_count($split_text) > 3 && str_word_count($split_text) <= 25){
					$text_array[] = trim($split_text);
				}
			}
		}
	}

	// [4] - Try to select title
	if (!is_array($text_array) || empty($text_array)){
		foreach($split_array as $split_text){
			if (!empty($split_text)){
				$text_array[] = trim($split_text);
			}
		}
	}

	// Select random title
	$model_title = $text_array[array_rand($text_array)];

	return $model_title;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_clean_title($model_title, $maindb)
{
	// Set url
	$url_to_clean = $model_title;

	// Remove stop words
	if (!$url_to_clean = cb_remove_stop_words($model_title)) {
		$url_to_clean = $model_title;
	}

	// Clean url
	$bad_match = array("!", "~", "@", "$", "%", "^", "&", "*", ")", "(", "_", "+", "{", "}", ":", "|", "<", ">", "/", '"');
	$allowed = "/[^A-Za-z0-9]/i";
	$model_url = str_replace("let's", "lets", $url_to_clean);
	$model_url = str_replace("you'll", "you will", $model_url);
	$model_url = str_replace("'s", "s", $model_url);
	$model_url = str_replace("'t", "t", $model_url);
	$model_url = str_ireplace("i'm", "i am", $model_url);
	$model_url = str_replace($bad_match, '', $model_url);
	$model_url = preg_replace($allowed, "-", $model_url);
	$model_url = strtolower(str_replace(',', '', $model_url));
	$model_url = str_replace(' ', '-', $model_url);
	$model_url = str_replace('--', '-', $model_url);
	$model_url = str_replace('---', '-', $model_url);
	$model_url = str_replace('--', '-', $model_url);
	$model_url = str_replace("-s-", "-", $model_url);
	$model_url = rtrim($model_url, "-");
	$model_url = str_replace('--', '-', $model_url);
	$model_url = trim($model_url);

	// Clean title
	$model_title = str_replace('"', "", $model_title);
	$model_title = trim(preg_replace('/-+/', '-', $model_title), '-');
	$model_title = trim(preg_replace('/!+/', '!', $model_title), '!');
	$model_title = trim(preg_replace('/\.+/', '.', $model_title), '.');
	$model_title = trim(preg_replace('/,+/', ',', $model_title), ',');
	$model_title = str_replace(' and .', '.', $model_title);
	$model_title = str_replace(', .', '.', $model_title);
	$model_title =  join('. ', array_map('ucfirst', explode('. ', $model_title)));
	$model_title = preg_replace("/\[[^]]+\]/", "", $model_title);
	$model_title = str_replace(':)', '', $model_title);
	$model_title = cb_clean_tags($model_title);
	$model_title = cb_check_uppercase($model_title);
	$bad_match = array("~", "@", "$", "%", "^", "*", ")", "(", "_", "+", "{", "}", "|", "<", ">", "/", '"');
	$model_title = str_replace($bad_match, '', $model_title);
	$model_title = str_replace('  ', ' ', $model_title);
	$model_title = trim($model_title);
	$model_title = ucwords($model_title);

	// [4] -  Check if URL exists
	$chckres = $maindb->Query("SELECT spinned_url FROM cb_aggregator_content WHERE spinned_url='$model_url'");
	if ($chckres && $maindb->NumRows($chckres) > 0) {
		if (is_numeric(substr($model_url, -1, 1)) && substr($model_url, -2, 1) == '-' || is_numeric(substr($model_url, -1, 1)) && is_numeric(substr($model_url, -2, 1)) && substr($model_url, -3, 1) == '-') {
			$url_add_number = substr($model_url, -1, 1);
			$url_new_number = $url_add_number + 1;
			$model_url = str_replace($url_add_number, $url_new_number, $model_url);
			$title_add_number = substr($model_title, -1, 1);
			$title_new_number = $title_add_number + 1;
			$model_title = str_replace($title_add_number, $title_new_number, $model_title);
		}
		else {
			$model_url = $model_url . '-2';
			$model_title = $model_title . ' 2';
		}
	}

	return array ('model_title' => $model_title, 'model_url' => $model_url);
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_test_content_1($content)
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

function cb_test_content_2($content)
{
	$contains_cyrillic = (bool) preg_match('/[\p{Cyrillic}]/u', $content);
	if ($contains_cyrillic || strlen($content) <= 25) {
		return false;
	}
	return true;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_convert_to_cm($inches) 
{
	$split = explode("'", $inches);
	$feet = $split[0];
	$inch = str_replace('"', '', $split[1]);
	$inches = floor(($feet * 12) + $inch);
	return number_format($inches * 2.54);
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_convert_pounds_to_kilograms($pounds)
{
	$kilograms = number_format(($pounds * 0.45359237), 0);
	return $kilograms;
}

?>