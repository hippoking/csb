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
 * @version 2.20
 * @link http://www.roboscripts.net/
 * @file available since Release 1.00
 */

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//       (1) Function to spin text string and return number of permutations       //
//                                                                                //
//                          - @param string $string                               //
//                          - @param string $seed_page_name                       //
//                          - @param string $calculate                            //
//                          - @param string $opening_construct                    //
//                          - @param string $closing_construct                    //
//                          - @param string $separator                            //
//                          - @return spinned text and number of permutations     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function spin($string, $seed_page_name = true, $calculate = false, $opening_construct = '{{', $closing_construct = '}}', $separator = '|')
{
	$return = 'string';
	if($calculate){
		$permutations	= 1;
		$return = 'permutations';
	}
 
	if(strpos($string, $opening_construct) === false){
		return $$return;
	}
 
	if(preg_match_all('!'.$opening_construct.'(.*?)'.$closing_construct.'!s', $string, $matches)){
		if($seed_page_name){
			mt_srand(crc32($_SERVER['REQUEST_URI']));
		}
		$find  = array();
		$replace = array();
		foreach($matches[0] as $key => $match){
			$choices = explode($separator, $matches[1][$key]);
 
			if($calculate){
				$permutations *= count($choices);
			}
			else {
				$find[] = $match;
				$replace[] = $choices[mt_rand(0, count($choices) - 1)];
			}
		}
 
		if(!$calculate){
			$string = str_replace_first($find, $replace, $string);
		}
	}
 
	return $$return;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                        (2) Function to spin text string                        //
//                                                                                //
//                              - @param string $find                             //
//                              - @param string $replace                          //
//                              - @param string $string                           //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////
 
function str_replace_first($find, $replace, $string)
{
	if(!is_array($find)){
		$find = array($find);
	}
 
	if(!is_array($replace)){
		$replace = array($replace);
	}

	if(function_exists('mb_strpos')){ 
		foreach($find as $key => $value){
			if(($pos = mb_strpos($string, $value)) !== false){
				if(!isset($replace[$key])){
					$replace[$key] = '';
				}
 
				$string = mb_substr($string, 0, $pos).$replace[$key].mb_substr($string, $pos + mb_strlen($value));
			}
		}
	}
	else {
		foreach($find as $key => $value){
			if(($pos = strpos($string, $value)) !== false){
				if(!isset($replace[$key])){
					$replace[$key] = '';
				}
 
				$string = substr($string, 0, $pos).$replace[$key].substr($string, $pos + strlen($value));
			}
		}
	}
 
	return $string;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                   (3) Function to create new spinned text strings              //
//                                                                                //
//                          - @global variable $maindb                            //
//                          - @param string $type                                 //
//                          - @return true or false;                              //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function build_text_content($type)
{
	// Check status function
	if (!check_content_creator_status('1')){
		return false;
	}

	switch($type){

	case 'blog_names':
		$q = 'cb_text_blog_names';
		$record = 'blog_names';
		$r = 'cb_content_blog_names';
		break;

	case 'post_titles':
		$q = 'cb_text_post_titles';
		$record = 'post_titles';
		$r = 'cb_content_post_titles';
		break;

	case 'post_content':
		$q = 'cb_text_post_content';
		$record = 'post_content';
		$r = 'cb_content_post_content';
		break;

	case 'clicked_links':
		$q = 'cb_text_clicked_links';
		$record = 'clicked_links';
		$r = 'cb_content_clicked_links';
		break;

	case 'twitter_post':
		$q = 'cb_text_twitter_post';
		$record = 'twitter_post';
		$r = 'cb_content_twitter_post';
		break;
	}

	global $maindb;
	$txtres = mysqli_query($maindb, "SELECT * FROM " . $q . " WHERE text_used='0' AND text_permutations!='0' LIMIT 0, 1");
	while ($text_detail = mysqli_fetch_array($txtres)) {
		$entry_id = $text_detail['entry_id'];
		$string = $text_detail[$record];
		$max_permutations = $text_detail['text_permutations'];
		$text_orientation = $text_detail['text_orientation'];
		$model_status = $text_detail['model_status'];
	}

	// Mysql DB failsafe
	if (!$txtres || !mysqli_num_rows($txtres)) {
		echo "No string left to spin\n";
		cb_write_messages('No string left to spin', 'cb.content.php');
		return false;
	}

	if ($max_permutations > 10000){
		$max_permutations = '10000';
	}

	echo "\n==============================\n";
	echo "Max Permutations: $max_permutations\n";
	echo "==============================\n";

	$array_text = array();
	for($i = 1; $i <= $max_permutations; $i++){
		$array_text[] = spin($string, false);
	}

	// Remove duplicate
	$array_text = array_map('trim', $array_text);
	$array_text = array_unique($array_text);
	$array_text = array_values($array_text);
	$permutations = count($array_text);

	switch($type){

	case 'blog_names':

		foreach($array_text as $values){
			if (!empty($values)){

				$blog_name = strtolower(str_replace(' ', '-', $values));
				$blog_title = ucwords(str_replace('-', ' ', $values));
				$blog_title = str_replace("'", '&#39;', $blog_title);
				$blog_name = str_replace(':name:', ':NAME:', $blog_name);

				echo $blog_name . "|" . $blog_title . "|" . $text_orientation . "\n";

				if (preg_match('/[a-z0-9]/', $blog_name)) {

					// Insert query
					mysqli_query($maindb, "INSERT INTO " . $r . " (entry_batch, " . $record . ", blog_titles, text_orientation) VALUES ('" . $entry_id . "', '" . $blog_name . "', '" . $blog_title . "', '" . $text_orientation . "')");
				}
			}
		}
		break;

	case 'post_titles':

		foreach($array_text as $values){
			if (!empty($values)){

				echo $values . "|" . $text_orientation . "\n";
				$values = str_replace("'", '&#39;', $values);

				// Insert query
				mysqli_query($maindb, "INSERT INTO " . $r . " (entry_batch, " . $record . ", text_orientation) VALUES ('" . $entry_id . "', '" . ucwords($values) . "', '" . $text_orientation . "')");
			}
		}
		break;

	case 'post_content':
	case 'clicked_links':

		foreach($array_text as $values){
			if (!empty($values)){

				echo $values . "|" . $text_orientation . "\n";
				$values = str_replace("'", '&#39;', $values);

				// Insert query
				mysqli_query($maindb, "INSERT INTO " . $r . " (entry_batch, " . $record . ", text_orientation) VALUES ('" . $entry_id . "', '" . $values . "', '" . $text_orientation . "')");
			}
		}
		break;

	case 'twitter_post':

		foreach($array_text as $values){
			if (!empty($values)){

				echo $values . "|" . $text_orientation . "\n";
				$values = str_replace("'", '&#39;', $values);

				// Insert query
				mysqli_query($maindb, "INSERT INTO " . $r . " (entry_batch, model_status, " . $record . ", text_orientation) VALUES ('" . $entry_id . "', '" . $model_status . "', '" . $values . "', '" . $text_orientation . "')");
			}
		}
		break;
	}

	echo "\n==============================\n";
	echo "Nb. Permutations: $permutations\n";
	echo "==============================\n";

	// Update query
	mysqli_query($maindb, "UPDATE " . $q . " SET text_used='1' WHERE entry_id='$entry_id'");

	return true;
}

?>