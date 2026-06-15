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

function cb_create_random_title_map_il($data, $sort, $custom)
{
	switch($sort){

	case '1':

		switch($custom) {

		case 'hardcore':
			$model_name = ucfirst($data);
			$random_text = array($prefix . "our ImLive name is " . $model_name, $prefix . "our ImLive model name is " . $model_name, $prefix . "at ImLive people call us " . $model_name, 
			$prefix . "at ImLive we are named " . $model_name, $prefix . "our name is " . $model_name, $prefix . "our model name is " . $model_name, $prefix . "people call us " . $model_name, 
			$prefix . "we are named " . $model_name);
			$rand_keys = array_rand($random_text, 1);
			$content = trim($random_text[$rand_keys]);
			break;

		default:
			$model_name = ucfirst($data);
			$random_text = array($prefix . "my ImLive name is " . $model_name, $prefix . "my ImLive model name is " . $model_name, $prefix . "at ImLive people call me " . $model_name, 
			$prefix . "at ImLive I'm named " . $model_name, $prefix . "my name is " . $model_name, $prefix . "my model name is " . $model_name, $prefix . "people call me " . $model_name, 
			$prefix . "I am named " . $model_name);
			$rand_keys = array_rand($random_text, 1);
			$content = trim($random_text[$rand_keys]);
			break;
		}

		break;

	case '2':

		switch($custom) {

		case 'hardcore':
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

		case 'amateurs':
		case 'asians':
		case 'bbw':
		case 'black':
		case 'boobs':
		case 'fetish':
		case 'latina':
		case 'milf':
		case 'coeds':
		case 'lesbians':
		case 'indian':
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

		case 'gay':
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

		case 'hardcore':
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

		case 'hardcore':
			$content = 'One of us has ' . strtolower($data) . ' hair';
			break;
		default:
			$content = 'I have ' . strtolower($data) . ' hair';
			break;
		}

		break;

	case '5':

		switch($custom) {

		case 'hardcore':
			if(substr($data, 0, 1) === ","){
				$data = trim(substr($data, 1));

			}

			if(strpos($data, ',')!==false){
				$plurial = 's';
				$term = 'are';
			}
			else {
				$plurial = '';
				$term = 'is';
			}

			$data = str_replace(',', ' or ', $data);
			$data = str_replace('  ', ' ', $data);

			if(strpos(strtolower($data), 'espaol')!==false || strpos(strtolower($data), 'espanol')!==false){
				$data = str_ireplace('Espaol', 'Spanish', str_ireplace('Espanol', 'Spanish', $data));

			}

			if(strpos(strtolower($data), 'franais')!==false || strpos(strtolower($data), 'francais')!==false){
				$data = str_ireplace('Franais', 'French', str_ireplace('Francais', 'French', $data));

			}

			$data = strtolower($data);
			$random_text = array("we speak " . $data, "we prefer to talk in " . $data, "we prefer to speak " . $data, $data . " " . $term . " our language" . $plurial, 
			$data . " " . $term . " our native language" . $plurial, $data . " is what we prefer to speak", $data . " is what we speak", "preferably lets speak " . $data, "preferably lets talk in " . $data);
			$rand_keys = array_rand($random_text, 1);
			$content = trim($random_text[$rand_keys]);
			if(substr($content, 0, 3) === "or "){
				$content = substr($content, 3);

			}

			break;

		default:
			if(substr($data, 0, 1) === ","){
				$data = trim(substr($data, 1));

			}

			if(strpos($data, ',')!==false){
				$plurial = 's';
				$term = 'are';
			}
			else {
				$plurial = '';
				$term = 'is';
			}

			$data = str_replace(',', ' or ', $data);
			$data = str_replace('  ', ' ', $data);

			if(strpos(strtolower($data), 'espaol')!==false || strpos(strtolower($data), 'espanol')!==false){
				$data = str_ireplace('Espaol', 'Spanish', str_ireplace('Espanol', 'Spanish', $data));

			}

			if(strpos(strtolower($data), 'franais')!==false || strpos(strtolower($data), 'francais')!==false){
				$data = str_ireplace('Franais', 'French', str_ireplace('Francais', 'French', $data));

			}

			$data = strtolower($data);
			$random_text = array("I speak " . $data, "I prefer to talk in " . $data, "I prefer to speak " . $data, $data . " " . $term . " my language" . $plurial, 
			$data . " " . $term . " my native language" . $plurial, $data . " is what I prefer to speak", $data . " is what I speak", "I prefer if we speak " . $data, 
 			"I prefer if we talk in " . $data, "preferably lets speak " . $data, "preferably lets talk in " . $data);
			$rand_keys = array_rand($random_text, 1);
			$content = trim($random_text[$rand_keys]);
			if(substr($content, 0, 3) === "or "){
				$content = substr($content, 3);

			}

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

function cb_build_title_map_il($data, $title_size)
{	
	// Set data
	$model_bio_name = $data['model_name'];
	$model_bio_age = $data['model_bio_age'];
	$model_bio_gender = $data['model_category'];
	$model_bio_hair_color = $data['model_bio_hair'];
	$model_bio_language = $data['model_bio_spoken_languages'];

	// [1] - Create model_bio_name
	if(!empty($model_bio_name) && trim($model_bio_name) !== 'N/A'){
		$string_name = cb_create_random_title_map_il($model_bio_name, '1', $model_bio_gender);
	}

	// [2] - Create model_bio_age
	if(!empty($model_bio_age) && trim($model_bio_age) !== 'N/A'){
		$string_age = cb_create_random_title_map_il($model_bio_age, '2', $model_bio_gender);
	}

	// [3] - Create model_bio_gender
	if(!empty($model_bio_gender) && trim($model_bio_gender) !== 'N/A'){
		$string_gender = cb_create_random_title_map_il($model_bio_gender, '3', '');
	}

	// [4] - Create model_bio_hair_color
	if(!empty($model_bio_hair_color) && trim($model_bio_hair_color) !== 'N/A'){
		$string_hair_color = cb_create_random_title_map_il($model_bio_hair_color, '4', $model_bio_gender);
	}

	// [5] - Create model_bio_language
	if(!empty($model_bio_language) && trim($model_bio_language) !== 'N/A'){
		$string_language = cb_create_random_title_map_il($model_bio_language, '5', $model_bio_gender);
	}

	// Build title
	switch($title_size){

	case '2':
		$title_array = array($string_name, $string_age, $string_gender, $string_hair_color, $string_language);
		shuffle($title_array);
		$final_title = $title_array[0] . cb_rand_space($title_array[0], '2') . $title_array[1] . cb_rand_space($title_array[1], '2') . $title_array[2] . cb_rand_space($title_array[2], '2') . $title_array[3];
		$final_title = trim($final_title);
		break;

	case '3':
		$title_array = array($string_name, $string_age, $string_gender, $string_hair_color, $string_language);
		shuffle($title_array);
		$final_title = $title_array[0] . cb_rand_space($title_array[0], '2') . $title_array[1] . cb_rand_space($title_array[1], '2') . $title_array[2];
		$final_title = trim($final_title);
		break;

	case '4':
		$title_array = array($string_name, $string_age, $string_gender);
		shuffle($title_array);
		$final_title = $title_array[0] . cb_rand_space($title_array[0], '2') . $title_array[1] . cb_rand_space($title_array[1], '2') . $title_array[2];
		$final_title = trim($final_title);
		break;

	default:
		$title_array = array($string_name, $string_age, $string_gender, $string_hair_color, $string_language);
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

function cb_create_title_map_il($name, $maindb, $size, $model_detail)
{	
	// Set variables
	$model_id = $model_detail['entry_id'];

	// Mysql DB failsafe
	if (!$model_detail || empty($model_detail)) {
		return array ('model_title' => $name, 'model_url' => $name);
	}

	// Build the title
	if (!$model_title = cb_build_title_map_il($model_detail, $size)) {

		// Update query
		$maindb->Update("UPDATE cb_aggregator_content SET spinned_url='$name', spinned_title='$name', was_spinned='1', cannot_spin='0' WHERE entry_id='$model_id'");

		return array ('model_title' => $name, 'model_url' => $name);
	}

	$cleaned_content = cb_clean_title($model_title, $maindb);
	$model_title = $cleaned_content['model_title'];
	$model_url = $cleaned_content['model_url'];

	if (empty($model_title) || strlen($model_title) <= 10 || !preg_match("/[A-Za-z]/", $model_title) || 
		empty($model_url) || strlen($model_url) <= 10 || !preg_match("/[A-Za-z]/", $model_url)) {

		// Update query
		$maindb->Update("UPDATE cb_aggregator_content SET spinned_url='$name', spinned_title='$name', was_spinned='1', cannot_spin='0' WHERE entry_id='$model_id'");

		return array ('model_title' => $name, 'model_url' => $name);
	}
	else {
		$model_title = str_replace("'", '&#39;', $model_title);
		$model_content = str_replace("'", '&#39;', $model_content);

		// Update query
		$maindb->Update("UPDATE cb_aggregator_content SET spinned_url='$model_url', spinned_title='$model_title', was_spinned='1', cannot_spin='0' WHERE entry_id='$model_id'");

		return array ('model_title' => $model_title, 'model_url' => $model_url);
	}
}

?>