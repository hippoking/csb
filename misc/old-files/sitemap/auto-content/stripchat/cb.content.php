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

function cb_create_random_title_map_sc($data, $sort, $custom, $is_new, $script_details)
{
	// Set cam site
	$cam_site_name = 'Stripchat';

	switch($sort){

	case '1':

		switch($custom) {

		case 'maleFemale':

			switch($is_new) {

			case 'Yes':
				$prefix = 'we are new and ';
				break;

			case 'No':
				$prefix = '';
				break;
			}

			$model_name = ucfirst($data);
			$random_text = array($prefix . "our Camsoda name is " . $model_name, $prefix . "our Camsoda model name is " . $model_name, $prefix . "at Camsoda people call us " . $model_name, 
			$prefix . "at Camsoda we are named " . $model_name, $prefix . "our name is " . $model_name, $prefix . "our model name is " . $model_name, $prefix . "people call us " . $model_name, 
			$prefix . "we are named " . $model_name);
			$rand_keys = array_rand($random_text, 1);
			$content = trim($random_text[$rand_keys]);
			break;

		default:

			switch($is_new) {

			case 'Yes':
				$prefix = "I'm new and ";
				break;

			case 'No':
				$prefix = '';
				break;
			}

			$model_name = ucfirst($data);
			$random_text = array($prefix . "my Camsoda name is " . $model_name, $prefix . "my Camsoda model name is " . $model_name, $prefix . "at Camsoda people call me " . $model_name, 
			$prefix . "at Camsoda I'm named " . $model_name, $prefix . "my name is " . $model_name, $prefix . "my model name is " . $model_name, $prefix . "people call me " . $model_name, 
			$prefix . "I am named " . $model_name);
			$rand_keys = array_rand($random_text, 1);
			$content = trim($random_text[$rand_keys]);
			break;
		}

		break;

	case '2':

		switch($custom) {

		case 'maleFemale':
			$random_text = array("we are " . $data, "we are " . $data . " years old", "we are " . $data . " yrs old", $data . " is our age", 
			"our age is " . $data . " years old", "our age is " . $data . " yrs old", "we are " . $data . " years of age");
			$rand_keys = array_rand($random_text, 1);
			$content = trim($random_text[$rand_keys]);
			break;

		default:
			$random_text = array("I'm " . $data, "I'm " . $data . " years old", "I'm " . $data . " yrs old", $data . " is my age", 
			"my age is " . $data . " years old", "my age is " . $data . " yrs old", "I'm " . $data . " years of age");
			$rand_keys = array_rand($random_text, 1);
			$content = trim($random_text[$rand_keys]);
			break;
		}

		break;

	case '3':

		switch($data) {

		case 'female':
			$random_prefix = array("cam ", "webcam ", "sex cam ", "sex webcam ", "camming ", "live cam ", "live webcam ", "camwhoring ", "live chat ", "sex chat ");
			$rand_keyz = array_rand($random_prefix, 1);
			$prefix = $random_prefix[$rand_keyz];
			$random_adjective = array("attractive ", "charming ", "cute ", "delectable ", "delicious ", "suave ", "delightful ", "dreamy ", "hot ", "luscious ", 
			"pleasing ", "sexy ", "sensual ", "alluring ", "horny ", "beautiful ", "easy ", "pretty ", "appealing ", "desirable ", "engaging ", "seductive ", 
			"eye-catching ", "graceful ", "irresistible ", "lovable ", "lovely ", "provocative ", "stunning ", "good-looking ", "gorgeous ");
			$rand_keyx = array_rand($random_adjective, 1);
			$adjective = $random_adjective[$rand_keyx];
			$random_gender = array("female", "girl", "woman", "gal", "lady", "babe", "bimbo", "chick", "sweet thing", "honey", "hottie");
			$rand_key = array_rand($random_gender, 1);
			$gender = $prefix. $adjective. $random_gender[$rand_key];
			$random_text = array("I'm a " . $gender, "a " . $gender . " is what I am");
			$rand_keys = array_rand($random_text, 1);
			$content = trim($random_text[$rand_keys]);
			break;

		case 'male':
			$random_prefix = array("cam ", "webcam ", "sex cam ", "sex webcam ", "camming ", "live cam ", "live webcam ", "camwhoring ", "live chat ", "sex chat ");
			$rand_keyz = array_rand($random_prefix, 1);
			$prefix = $random_prefix[$rand_keyz];
			$random_adjective = array("attractive ", "charming ", "hot ", "hunky ", "horny ", "easy ", "desirable ", "engaging ", "seductive ", 
			"eye-catching ", "irresistible ", "provocative ", "stunning ", "good-looking ");
			$rand_keyx = array_rand($random_adjective, 1);
			$adjective = $random_adjective[$rand_keyx];
			$random_gender = array("male", "guy", "dude", "men", "chap", "fellow", "gentleman", "buddy");
			$rand_key = array_rand($random_gender, 1);
			$gender = $prefix. $adjective. $random_gender[$rand_key];
			$random_text = array("I'm a " . $gender, "a " . $gender . " is what I am");
			$rand_keys = array_rand($random_text, 1);
			$content = trim($random_text[$rand_keys]);
			break;

		case 'maleFemale':
			$random_prefix = array("cam ", "webcam ", "sex cam ", "sex webcam ", "camming ", "live cam ", "live webcam ", "camwhoring ", "live chat ", "sex chat ");
			$rand_keyz = array_rand($random_prefix, 1);
			$prefix = $random_prefix[$rand_keyz];
			$random_adjective = array("attractive ", "charming ", "cute ", "delectable ", "delicious ", "suave ", "delightful ", "dreamy ", "hot ", "luscious ", 
			"pleasing ", "sexy ", "sensual ", "alluring ", "horny ", "beautiful ", "easy ", "pretty ", "appealing ", "desirable ", "engaging ", "seductive ", 
			"eye-catching ", "graceful ", "irresistible ", "lovable ", "lovely ", "provocative ", "stunning ", "good-looking ", "gorgeous ");
			$rand_keyx = array_rand($random_adjective, 1);
			$adjective = $random_adjective[$rand_keyx];
			$random_gender = array("couple", "duo", "team", "doublet", "twosome", "2some", "group", "pair", "set");
			$rand_key = array_rand($random_gender, 1);
			$gender = $prefix. $adjective. $random_gender[$rand_key];
			$random_text = array("we are a " . $gender, "a " . $gender . " is what we are");
			$rand_keys = array_rand($random_text, 1);
			$content = trim($random_text[$rand_keys]);
			break;

		case 'tranny':
			$random_prefix = array("cam ", "webcam ", "sex cam ", "sex webcam ", "camming ", "live cam ", "live webcam ", "camwhoring ", "live chat ", "sex chat ");
			$rand_keyz = array_rand($random_prefix, 1);
			$prefix = $random_prefix[$rand_keyz];
			$random_adjective = array("attractive ", "charming ", "cute ", "delectable ", "delicious ", "suave ", "delightful ", "dreamy ", "hot ", "luscious ", 
			"pleasing ", "sexy ", "sensual ", "alluring ", "horny ", "beautiful ", "easy ", "pretty ", "appealing ", "desirable ", "engaging ", "seductive ", 
			"eye-catching ", "graceful ", "irresistible ", "lovable ", "lovely ", "provocative ", "stunning ", "good-looking ", "gorgeous ");
			$rand_keyx = array_rand($random_adjective, 1);
			$adjective = $random_adjective[$rand_keyx];
			$random_gender = array("shemale", "tranny", "trans", "transsexual", "she-male", "transvestite", "trans-sexual");
			$rand_key = array_rand($random_gender, 1);
			$gender = $prefix. $adjective. $random_gender[$rand_key];
			$random_text = array("I'm a " . $gender, "a " . $gender . " is what I am");
			$rand_keys = array_rand($random_text, 1);
			$content = trim($random_text[$rand_keys]);
			break;
		}

		break;

	case '4':

		switch($custom) {

		case 'maleFemale':
			$random_text = array("we have " . $data . " followers", "we have " . $data . " lucky followers", $data . " people are following us", 
			$data . " lucky people are following us", "we have " . $data . " loyal followers", "we are proud to have " . $data . " followers");
			$rand_keys = array_rand($random_text, 1);
			$content = trim($random_text[$rand_keys]);
			break;

		default:
			$random_text = array("I have " . $data . " followers", "I have " . $data . " lucky followers", $data . " people are following me", 
			$data . " lucky people are following me", "I have " . $data . " loyal followers", "I am proud to have " . $data . " followers");
			$rand_keys = array_rand($random_text, 1);
			$content = trim($random_text[$rand_keys]);
			break;
		}

		break;

	case '5':

		switch($custom) {

		case 'maleFemale':
			$random_text = array("we are " . $data . "");
			$rand_keys = array_rand($random_text, 1);
			$content = trim($random_text[$rand_keys]);
			break;

		default:
			$random_text = array("I am " . $data . "");
			$rand_keys = array_rand($random_text, 1);
			$content = trim($random_text[$rand_keys]);
			break;
		}

		break;
	}

	return $content;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_title_map_sc($data, $title_size)
{	
	// Set data
	$model_bio_name = $data['name'];
	$model_bio_gender = $data['model_bio_gender'];
	$model_bio_is_new = $data['model_bio_is_new'];
	$model_bio_is_hd = $data['model_bio_num_followers'];
	$model_bio_country = $data['model_bio_country'];

	// [1] - Create model_bio_name
	if(!empty($model_bio_name) && trim($model_bio_name) !== 'N/A'){
		$string_name = cb_create_random_title_map_sc($model_bio_name, '1', $model_bio_gender, $model_bio_is_new);
	}

	// [3] - Create model_bio_gender
	if(!empty($model_bio_gender) && trim($model_bio_gender) !== 'N/A'){
		$string_gender = cb_create_random_title_map_sc($model_bio_gender, '3', '', '');
	}

	// [4] - Create model_bio_is_hd
	if(!empty($model_bio_is_hd) && trim($model_bio_is_hd) !== 'N/A'){
		$string_is_hd = cb_create_random_title_map_sc($model_bio_is_hd, '4', $model_bio_gender, '');
	}

	// [5] - Create model_bio_country
	if(!empty($model_bio_country) && trim($model_bio_country) !== 'N/A'){
		$model_bio_country = str_replace('#', '', $model_bio_country);
		$string_country = cb_create_random_title_map_sc($model_bio_country, '5', $model_bio_gender, '');
	}

	// Build title
	switch($title_size){

	case '2':
		$title_array = array($string_name, $string_gender, $string_is_hd, $string_country);
		shuffle($title_array);
		$final_title = $title_array[0] . cb_rand_space($title_array[0], '2') . $title_array[1] . cb_rand_space($title_array[1], '2') . $title_array[2] . cb_rand_space($title_array[2], '2') . $title_array[3];
		$final_title = trim($final_title);
		break;

	case '3':
		$title_array = array($string_name, $string_gender, $string_is_hd, $string_country);
		shuffle($title_array);
		$final_title = $title_array[0] . cb_rand_space($title_array[0], '2') . $title_array[1] . cb_rand_space($title_array[1], '2') . $title_array[2];
		$final_title = trim($final_title);
		break;

	case '4':
		$title_array = array($string_name, $string_gender, $string_country);
		shuffle($title_array);
		$final_title = $title_array[0] . cb_rand_space($title_array[0], '2') . $title_array[1] . cb_rand_space($title_array[1], '2') . $title_array[2];
		$final_title = trim($final_title);
		break;

	default:
		$title_array = array($string_name, $string_gender, $string_is_hd, $string_country);
		shuffle($title_array);
		$final_title = $title_array[0] . cb_rand_space($title_array[0], '2') . $title_array[1] . cb_rand_space($title_array[1], '2') . $title_array[2] . cb_rand_space($title_array[2], '2') . $title_array[3] . cb_rand_space($title_array[3], '2') . $title_array[4];
		$final_title = trim($final_title);
		break;
	}

	// Clean final title
	if(substr($final_title, -4) === " and"){
		$final_title = substr($final_title, 0, -4);
	}

	if(substr($final_title, -1) === ","){
		$final_title = substr($final_title, 0, -1);
	}

	// Clean final title
	$final_title = str_replace(' and .', '.', $final_title);
	$final_title = str_replace(', .', '.', $final_title);
	$final_title =  join('. ', array_map('ucfirst', explode('. ', $final_title)));
	$final_title = preg_replace("/\[[^]]+\]/", "", $final_title);
	$final_title = str_replace(':)', '', $final_title);
	$final_title = cb_clean_tags($final_title);
	$final_title = cb_check_uppercase($final_title);
	$bad_match = array("~", "@", "$", "%", "^", "*", ")", "(", "_", "+", "{", "}", "|", "<", ">", "/", '"');
	$final_title = str_replace($bad_match, '', $final_title);
	$final_title = str_replace('  ', ' ', $final_title);
	$final_title = trim($final_title);
	$final_title = ucwords($final_title);
	$final_title = str_replace('In Hd', 'In HD', $final_title);

	// Failsafe
	if (empty($final_title)) {
		return false;
	}

	return $final_title;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_create_title_map_sc($name, $maindb, $size, $model_detail, $script_details)
{	
	// Set variables
	$model_id = $model_detail['entry_id'];

	// Mysql DB failsafe
	if (!$model_detail || empty($model_detail)) {
		return array ('model_title' => $name, 'model_url' => $name);
	}

	// Build the title
	if (!$model_title = cb_build_title_map_sc($model_detail, $size)) {

		// Update query
		mysqli_query($maindb, "UPDATE cb_aggregator_content SET spinned_url='$name', spinned_title='$name', was_spinned='1', cannot_spin='0' WHERE entry_id='$model_id' AND cam_site='1'");

		return array ('model_title' => $name, 'model_url' => $name);
	}

	$cleaned_content = cb_clean_title($model_title, $maindb);
	$model_title = $cleaned_content['model_title'];
	$model_url = $cleaned_content['model_url'];
	$model_title = str_replace('In Hd', 'In HD', $model_title);

	if (empty($model_title) || strlen($model_title) <= 10 || !preg_match("/[A-Za-z]/", $model_title) || 
		empty($model_url) || strlen($model_url) <= 10 || !preg_match("/[A-Za-z]/", $model_url)) {

		// Update query
		mysqli_query($maindb, "UPDATE cb_aggregator_content SET spinned_url='$name', spinned_title='$name', was_spinned='1', cannot_spin='0' WHERE entry_id='$model_id' AND cam_site='1'");

		return array ('model_title' => $name, 'model_url' => $name);
	}
	else {
		$model_title = str_replace("'", '&#39;', $model_title);
		$model_content = str_replace("'", '&#39;', $model_content);

		// Update query
		mysqli_query($maindb, "UPDATE cb_aggregator_content SET spinned_url='$model_url', spinned_title='$model_title', was_spinned='1', cannot_spin='0' WHERE entry_id='$model_id' AND cam_site='1'");

		return array ('model_title' => $model_title, 'model_url' => $model_url);
	}
}

?>