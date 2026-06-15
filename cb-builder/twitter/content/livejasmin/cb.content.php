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

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_create_random_content_twitter($data, $sort, $custom)
{
	switch($sort){

	case '1':

		switch($custom) {

		case 'couple':
			$model_name = ucfirst($data);
			$random_text = array("our name is " . $model_name, "people call us " . $model_name, "most people call us " . $model_name, 
			"we are named " . $model_name);
			$rand_keys = array_rand($random_text, 1);
			$content = trim($random_text[$rand_keys]);
			break;

		default:
			$model_name = ucfirst($data);
			$random_text = array("my name is " . $model_name, "people call me " . $model_name, "most people call me " . $model_name, 
			"I am named " . $model_name);
			$rand_keys = array_rand($random_text, 1);
			$content = trim($random_text[$rand_keys]);
			break;
		}

		break;

	case '2':

		switch($custom) {

		case 'couple':
			$random_text = array("we are " . $data, "we are " . $data . " years old", "we are " . $data . " yrs old", $data . " is our age", 
			"our age is " . $data . " years old", "our age is " . $data . " yrs old", "we are " . $data . " years of age");
			$rand_keys = array_rand($random_text, 1);
			$content = trim($random_text[$rand_keys]);
			break;

		default:
			$random_text = array("I am " . $data, "I am " . $data . " years old", "I am " . $data . " yrs old", $data . " is my age", 
			"my age is " . $data . " years old", "my age is " . $data . " yrs old", "I am " . $data . " years of age");
			$rand_keys = array_rand($random_text, 1);
			$content = trim($random_text[$rand_keys]);
			break;
		}

		break;

	case '3':

		switch($data) {

		case 'girl':
		case 'hot-flirt':
		case 'soul-mate':
		case 'mature-woman':
		case 'fetish':
		case 'lesbian':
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
			$random_text = array("I am a " . $gender, "a " . $gender . " is what I am");
			$rand_keys = array_rand($random_text, 1);
			$content = trim($random_text[$rand_keys]);
			break;

		case 'boy-for-girl':
		case 'gay':
			$random_prefix = array("cam ", "webcam ", "sex cam ", "sex webcam ", "camming ", "live cam ", "live webcam ", "camwhoring ", "live chat ", "sex chat ");
			$rand_keyz = array_rand($random_prefix, 1);
			$prefix = $random_prefix[$rand_keyz];
			$random_adjective = array("attractive ", "charming ", "hot ", "hunky ", "horny ", "easy ", "desirable ", "engaging ", "seductive ", 
			"eye-catching ", "irresistible ", "provocative ", "stunning ", "good-looking ");
			$rand_keyx = array_rand($random_adjective, 1);
			$adjective = $random_adjective[$rand_keyx];
			$random_gender = array("male", "guy", "dude", "man", "chap", "fellow", "gentleman", "buddy");
			$rand_key = array_rand($random_gender, 1);
			$gender = $prefix. $adjective. $random_gender[$rand_key];
			$random_text = array("I am a " . $gender, "a " . $gender . " is what I am");
			$rand_keys = array_rand($random_text, 1);
			$content = trim($random_text[$rand_keys]);
			break;

		case 'couple':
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

		case 'transgendered':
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
			$random_text = array("I am a " . $gender, "a " . $gender . " is what I am");
			$rand_keys = array_rand($random_text, 1);
			$content = trim($random_text[$rand_keys]);
			break;
		}

		break;

	case '4':

		switch($custom) {

		case 'couple':
			$content = 'one of us has ' . strtolower($data['model_bio_hair_length']) . ' ' . strtolower($data['model_bio_hair_color']) . ' hair';
			break;
		default:
			$content = 'I have ' . strtolower($data['model_bio_hair_length']) . ' ' . strtolower($data['model_bio_hair_color']) . ' hair';
			break;
		}

		break;

	case '5':

		if (!empty($data) && trim($data) !== 'N/A') {
			$content = 'with ' . strtolower($data) . ' eyes';
		}
		else {
			$content = 'with brown eyes';
		}

		break;

	case '6':

		switch($custom) {

		case 'couple':
			$content = '' . strtolower($data) . ' is our sexual preference';
			break;
		default:
			$content = '' . strtolower($data) . ' is my sexual preference';
			break;
		}

		break;

	case '7':

		switch($custom) {

		case 'couple':
			$model_name = ucfirst($data);
			$random_text = array("we prefer to be called " . $model_name, "we prefer if you call me " . $model_name, $model_name . " is our real name", 
			$model_name . " is our true name", "we prefer if you use our real name " . $model_name, "we prefer if you use our true name " . $model_name);
			$rand_keys = array_rand($random_text, 1);
			$content = trim($random_text[$rand_keys]);
			break;

		default:
			$model_name = ucfirst($data);
			$random_text = array("I prefer to be called " . $model_name, "I prefer if you call me " . $model_name, $model_name . " is my real name", 
			$model_name . " is my true name", "I prefer if you use my real name " . $model_name, "I prefer if you use my true name " . $model_name);
			$rand_keys = array_rand($random_text, 1);
			$content = trim($random_text[$rand_keys]);
			break;
		}

		break;

	case '8':

		switch($custom) {

		case 'couple':
			$random_text = array("we come from " . $data, "we live in " . $data, "we are from " . $data, $data . " is where we live", 
			$data . " is where we come from", $data . " is our country of origin");
			$rand_keys = array_rand($random_text, 1);
			$content = trim($random_text[$rand_keys]);
			break;

		default:
			$random_text = array("I come from " . $data, "I live in " . $data, "I am from " . $data, $data . " is where I live", 
			$data . " is where I come from", $data . " is my country of origin");
			$rand_keys = array_rand($random_text, 1);
			$content = trim($random_text[$rand_keys]);
			break;
		}

		break;

	case '9':

		switch($custom) {

		case 'couple':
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

	case '10':

		switch($custom) {

		case 'girl':
		case 'hot-flirt':
		case 'soul-mate':
		case 'mature-woman':
		case 'fetish':
		case 'couple':
		case 'lesbian':
			if (trim($data['model_bio_cup']) == 'N/A') {
				$content = '';
			}
			else {
				$random_prefix = array(" tits", " boobs", " boobies", " breasts", " fun bags");
				$rand_keyz = array_rand($random_prefix, 1);
				$prefix = $random_prefix[$rand_keyz];
				$content = 'with ' . strtolower($data['model_bio_cup']) . $prefix;
			}
			break;
		case 'boy-for-girl':
		case 'gay':
			if (trim($data['model_bio_circumcised']) == 'N/A') {
				$content = '';
			}
			else {
				$random_adjective = array(" cock", " dick", " rod", " shaft");
				$rand_keyx = array_rand($random_adjective, 1);
				$adjective = $random_adjective[$rand_keyx];
				$content = 'with a ' . strtolower($data['model_bio_circumcised']) . $adjective;
			}
			break;
		case 'transgendered':
			if (!empty($data['model_bio_circumcised']) && trim($data['model_bio_circumcised']) !== 'N/A') {
				$random_prefix = array(" cock", " dick", " rod", " shaft");
				$rand_keyz = array_rand($random_prefix, 1);
				$prefix = $random_prefix[$rand_keyz];
				$content = 'with a ' . strtolower($data['model_bio_circumcised']) . $prefix;
			}
			else if (!empty($data['model_bio_cup']) && trim($data['model_bio_cup']) !== 'N/A') {
				$random_prefix = array(" tits", " boobs", " boobies", " breasts", " fun bags");
				$rand_keyz = array_rand($random_prefix, 1);
				$prefix = $random_prefix[$rand_keyz];
				$content = 'with ' . strtolower($data['model_bio_cup']) . $prefix;
			}

			break;
		}
		break;

	case '11':

		switch($custom) {

		case 'couple':
			$data = strtolower($data);
			$random_text = array("our live show is offered with " . $data, "our sex show is offered with " . $data, 
                     "watch us and enjoy " . $data, "watch our live show and enjoy " . $data, "you can see our show and enjoy " . $data);
			$rand_keys = array_rand($random_text, 1);
			$content = trim($random_text[$rand_keys]);
			break;

		default:
			$data = strtolower($data);
			$random_text = array("my live show is offered with " . $data, "my sex show is offered with " . $data, 
                     "watch me and enjoy " . $data, "watch my live show and enjoy " . $data, "you can see my show and enjoy " . $data);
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

function cb_build_content_twitter($model_bio_content, $model_bio_name, $model_bio_age, $model_bio_gender, $model_bio_display_name, $model_bio_country, $model_bio_spoken_languages, $model_bio_current_show, $model_bio_hair_length, $model_bio_hair_color, $model_bio_cup, $model_bio_circumcised, $model_bio_preference)
{	
	// Set data
	$model_bio_hair = array('model_bio_hair_length' => $model_bio_hair_length, 'model_bio_hair_color' => $model_bio_hair_color);
	$model_bio_size = array('model_bio_cup' => $model_bio_cup, 'model_bio_circumcised' => $model_bio_circumcised);

	// [1] - Create model_bio_age
	if(!empty($model_bio_age) && trim($model_bio_age) !== 'N/A'){
		$string_age = cb_create_random_content_twitter($model_bio_age, '2', $model_bio_gender);
	}

	// [2] - Create model_bio_gender
	if(!empty($model_bio_gender) && trim($model_bio_gender) !== 'N/A'){
		$string_gender = cb_create_random_content_twitter($model_bio_gender, '3', '');
	}

	// [3] - Create model_bio_display_name
	if(!empty($model_bio_display_name) && trim($model_bio_display_name) !== 'N/A' && strtolower($model_bio_name) != strtolower($model_bio_display_name) && trim($model_bio_display_name) !== 'None'){
		$string_display_name = cb_create_random_content_twitter($model_bio_display_name, '7', $model_bio_gender);
	}

	// [4] - Create model_bio_country
	if(!empty($model_bio_country) && trim($model_bio_country) !== 'N/A'){
		$model_bio_country = str_replace('#', '', $model_bio_country);
		$string_country = cb_create_random_content_twitter($model_bio_country, '8', $model_bio_gender);
	}

	// [5] - Create model_bio_spoken_languages
	if(!empty($model_bio_spoken_languages) && trim($model_bio_spoken_languages) !== 'N/A'){
		$model_bio_spoken_languages = str_replace('#', '', $model_bio_spoken_languages);
		$string_languages = cb_create_random_content_twitter($model_bio_spoken_languages, '9', $model_bio_gender);
	}

	// [6] - Create model_bio_current_show
	if(!empty($model_bio_current_show) && trim($model_bio_current_show) !== 'N/A'){
		$string_current_show = cb_create_random_content_twitter($model_bio_current_show, '11', $model_bio_gender);
	}

	// [7] - Create model_bio_hair_color
	if(!empty($model_bio_hair) && trim($model_bio_hair) !== 'N/A'){
		$string_hair = cb_create_random_content_twitter($model_bio_hair, '4', $model_bio_gender);
	}

	// [8] - Create model_bio_eye_color
	if(!empty($model_bio_eye_color) && trim($model_bio_eye_color) !== 'N/A'){
		$string_eye_color = cb_create_random_content_twitter($model_bio_eye_color, '5', $model_bio_gender);
	}

	// [9] - Create model_bio_size
	if(!empty($model_bio_size) && trim($model_bio_size) !== 'N/A'){
		$string_bust_penis_size = cb_create_random_content_twitter($model_bio_size, '10', $model_bio_gender);
	}

	// [10] - Create model_bio_preference
	if(!empty($model_bio_preference) && trim($model_bio_preference) !== 'N/A'){
		$string_preference = cb_create_random_content_twitter($model_bio_preference, '6', $model_bio_gender);
	}

	echo "\n==============================\n";
	echo "String [1]: $string_age\n";
	echo "String [2]: $string_gender\n";
	echo "String [3]: $string_display_name\n";
	echo "String [4]: $string_country\n";
	echo "String [5]: $string_languages\n";
	echo "String [6]: $string_current_show\n";
	echo "String [7]: $string_hair\n";
	echo "String [8]: $string_bust_penis_size\n";
	echo "String [9]: $string_bust_penis_size\n";
	echo "String [10]: $string_preference\n";
	echo "==============================\n";

	echo "\n==============================\n";
	echo "Content [1]: $model_bio_content\n";
	echo "==============================\n";

	// Build final content
	$content_array = array($string_age, $string_gender, $string_hair, $string_eye_color, $string_preference, $string_display_name, $string_country, $string_languages, $string_bust_penis_size, $string_current_show);
	shuffle($content_array);
	$final_content = $content_array[0] . cb_rand_space_twitter($content_array[0], '1') . $content_array[1] . cb_rand_space_twitter($content_array[1], '1') . $content_array[2] . cb_rand_space_twitter($content_array[2], '1') . $content_array[3] . cb_rand_space_twitter($content_array[3], '1') . $content_array[4] . 
	cb_rand_space_twitter($content_array[4], '1') . $content_array[5] . '. ' . $content_array[6] . cb_rand_space_twitter($content_array[6], '1') . $content_array[7] . cb_rand_space_twitter($content_array[7], '1') . $content_array[8] . cb_rand_space_twitter($content_array[8], '1') . $content_array[9];
	$final_content = trim($final_content);

	// Clean final content
	if(substr($final_content, -4) === " and"){
		$final_content = substr($final_content, 0, -4);
	}

	if(substr($final_content, -1) === ","){
		$final_content = substr($final_content, 0, -1);
	}

	// Clean final content
	$final_content = str_replace(' and .', '.', $final_content);
	$final_content = str_replace(', .', '.', $final_content);
	$final_content = cb_check_uppercase($final_content);
	$final_content =  join('. ', array_map('ucfirst', explode('. ', $final_content)));

	// Clean model bio content
	$model_bio_content = preg_replace("/\[[^]]+\]/", "", $model_bio_content);
	$model_bio_content = str_replace(':)', '', $model_bio_content);
	$model_bio_content = cb_clean_tags_twitter($model_bio_content);
	$model_bio_content = cb_check_uppercase($model_bio_content);
	$model_bio_content = strtolower($model_bio_content);
	$model_bio_content =  join('. ', array_map('ucfirst', explode('. ', $model_bio_content)));
	$bad_match = array("~", "@", "$", "%", "^", "*", ")", "(", "_", "+", "{", "}", "|", "<", ">", "/", '"');
	$model_bio_content = str_replace($bad_match, ' ', $model_bio_content);
	$model_bio_content = str_replace('  ', ' ', $model_bio_content);
	$model_bio_content = str_replace(' ,', ',', $model_bio_content);
	$model_bio_content = trim($model_bio_content);

	if(!empty($model_bio_content) && trim($model_bio_content) !== 'N/A'){
		if(substr($model_bio_content, -1) === "."){
			$model_content_to_spin = ucfirst(trim($final_content)) . '. ' . ucfirst($model_bio_content);
		}
		else {
			$model_content_to_spin = ucfirst(trim($final_content)) . '. ' . ucfirst($model_bio_content) . '.';
		}
	}
	else {
		$model_content_to_spin = ucfirst(trim($final_content)) . '.';
	}

	$model_content_to_spin = str_replace(',.', '.', $model_content_to_spin);

	echo "\n==============================\n";
	echo "Content [2]: $model_content_to_spin\n";
	echo "==============================\n";

	// Failsafe
	if (empty($model_content_to_spin) || strlen($model_content_to_spin) < 20) {
		return false;
	}

	return $model_content_to_spin;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_get_auto_content_twitter($models_name, $maximum_size, $model_data)
{	
	$model_name = $model_data['name'][0];
	$model_bio_age = $model_data['model_bio_age'][0];
	$model_bio_display_name = $model_data['model_bio_display_name'];
	$model_bio_chat_status = $model_data['model_bio_chat_status'];
	$model_bio_ethnicity = $model_data['model_bio_ethnicity'];
	$model_bio_country = $model_data['model_bio_country'];
	$model_bio_spoken_languages = $model_data['model_bio_spoken_languages'];
	$model_bio_gender = $model_data['model_bio_gender'];
	$model_bio_hair_length = $model_data['model_bio_hair_length'];
	$model_bio_hair_color = $model_data['model_bio_hair_color'];
	$model_bio_eye = $model_data['model_bio_eye'];
	$model_bio_appearances = $model_data['model_bio_appearances'];
	$model_bio_willingnesses = $model_data['model_bio_willingnesses'];
	$model_bio_preference = $model_data['model_bio_preference'];
	$model_bio_build = $model_data['model_bio_build'];
	$model_bio_cup = $model_data['model_bio_breast_size'];
	$model_bio_circumcised = $model_data['model_bio_penis_size'];
	$model_bio_content = str_replace('&#39;', "'", $model_data['content']);
	$model_bio_current_show = $model_data['model_bio_current_show'];

	// Build the content
	if (!$model_content = cb_build_content_twitter($model_bio_content, $model_bio_name, $model_bio_age, $model_bio_gender, $model_bio_display_name, $model_bio_country, $model_bio_spoken_languages, $model_bio_current_show, $model_bio_hair_length, $model_bio_hair_color, $model_bio_cup, $model_bio_circumcised, $model_bio_preference)) {

		echo "Cant build content\n";
		cb_write_messages('Cant build content', 'cb.twitter.php');
		exit(0);
	}

	// Select random content
	$functions = array('cb_get_content_one', 'cb_get_content_two', 'cb_get_content_three', 'cb_get_content_four');
	for($c = 0; $c < 4; $c++){
		$random_choice = $functions[array_rand($functions)];
		$key = array_search($random_choice, $functions);
		unset($functions[$key]);
		if ($text_array = call_user_func($random_choice, $model_content, $maximum_size)){
			break;
		}
	}

	// Select random message
	$model_message = $text_array[array_rand($text_array)];

	// Clean message
	$bad_match = array("!", "~", "@", "$", "%", "^", "&", "*", ")", "(", "_", "+", "{", "}", ":", "|", "<", ">", "/", '"');
	$allowed = "/[^A-Za-z0-9\\040\\,]/i";
	$model_message = str_replace($bad_match, '', $model_message);
	$model_message = preg_replace($allowed, "", $model_message);
	$model_message = str_replace('"', "", $model_message);
	$model_message = str_replace('in hd', 'in HD', $model_message);
	$model_message = ucfirst(strtolower($model_message));

	// Capitalize every letter after a full-stop (period & !).
	$model_message = preg_replace_callback('/[.!?].*?\w/', create_function('$matches', 'return strtoupper($matches[0]);'), $model_message);
	$model_message = preg_replace_callback('/[!!?].*?\w/', create_function('$matches', 'return strtoupper($matches[0]);'), $model_message);
	$model_message = ucfirst(trim($model_message));

	$word_count = str_word_count($model_message);
	$word_size = strlen($model_message);

	return $model_message;
}

?>