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

function cb_chimp_rewritter_api($content_to_spin, $maindb)
{
	require_once WPBD_PATH . '/functions/cpr.class.php';

	// [1] -  Select script settings
	$scrtres = mysqli_query($maindb, "SELECT * FROM cb_chimp_rewritter WHERE entry_id='1'");
	$script_detail = mysqli_fetch_assoc($scrtres);
	$cr_account_email = $script_detail['cr_account_email'];
	$cr_api_key = $script_detail['cr_api_key'];
	$cr_aid = $script_detail['cr_aid'];
	$cr_synonym_replacement_quality = $script_detail['cr_synonym_replacement_quality'];
	$cr_phrase_replacement_quality = $script_detail['cr_phrase_replacement_quality'];
	$cr_rewrite_sentences = $script_detail['cr_rewrite_sentences'];
	$no_spintax = 1;
	$connect_timeout = 2;
	$time_out = 3;

	// Mysql DB failsafe
	if (!$scrtres || !mysqli_num_rows($scrtres)) {
		return array ('model_content' => '', 'spin_response' => '', 'stats_error' => '', 'remaining_this_month' => '');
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
		return array ('model_content' => '', 'spin_response' => '', 'stats_error' => $stats_error, 'remaining_this_month' => $remaining_this_month);
	}

	// Spin content
	$rewritten_text = $chimpObj->ChimpRewrite($content_to_spin);

	// Set content
	$nested_result = json_decode($rewritten_text, true);
	$model_content = $nested_result['output'];
	$spin_response = $nested_result['status'];

	return array ('model_content' => $model_content, 'spin_response' => $spin_response, 'stats_error' => $stats_error, 'remaining_this_month' => $remaining_this_month);
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_create_random_content($data, $sort, $custom)
{
	switch($sort){

	case '1':

		switch($custom) {

		case 'Couple':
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

		case 'Couple':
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

		case 'Female':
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

		case 'Male':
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

		case 'Couple':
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

		case 'Shemale':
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

		case 'Couple':

			switch($data) {

			case 'Yes':
				$random_text = array("our show is new", "we are new here", "we just joined the site", "we just joined this website", "we just started working here");
				$rand_keys = array_rand($random_text, 1);
				$content = trim($random_text[$rand_keys]);
				break;

			case 'No':
				$random_text = array("we have been here for a while", "we have been working for a while", "we have been doing live shows for a while");
				$rand_keys = array_rand($random_text, 1);
				$content = trim($random_text[$rand_keys]);
				break;
			}

			break;

		default:

			switch($data) {

			case 'Yes':
				$random_text = array("my show is new", "I am new here", "I just joined the site", "I just joined this website", "I just started working here");
				$rand_keys = array_rand($random_text, 1);
				$content = trim($random_text[$rand_keys]);
				break;

			case 'No':
				$random_text = array("I have been here for a while", "I have been working for a while", "I have been doing live shows for a while");
				$rand_keys = array_rand($random_text, 1);
				$content = trim($random_text[$rand_keys]);
				break;
			}

			break;
		}

		break;

	case '5':

		switch($custom) {

		case 'Couple':

			switch($data) {

			case 'Yes':
				$random_text = array("our show is full HD", "presented in HD", "our show is full high definition", "our show is high definition", 
				"our show is full high def", "presented in high def", "our show is full high def", "our show is high def", 
				"streamed in high def", "streamed in HD", "streamed in high definition");
				$rand_keys = array_rand($random_text, 1);
				$content = trim($random_text[$rand_keys]);
				break;

			case 'No':
				$random_text = array("our show is not in HD", "not presented in HD", "our show is not in full high definition", "our show is not high definition", 
				"our show is not full high def", "not presented in high def", "our show is not full high def", "our show is not high def", 
				"not streamed in high def", "not streamed in HD", "not streamed in high definition");
				$rand_keys = array_rand($random_text, 1);
				$content = trim($random_text[$rand_keys]);
				break;
			}

			break;

		default:

			switch($data) {

			case 'Yes':
				$random_text = array("my show is full HD", "presented in HD", "my show is full high definition", "my show is high definition", 
				"my show is full high def", "presented in high def", "my show is full high def", "my show is high def", 
				"streamed in high def", "streamed in HD", "streamed in high definition");
				$rand_keys = array_rand($random_text, 1);
				$content = trim($random_text[$rand_keys]);
				break;

			case 'No':
				$random_text = array("my show is not in HD", "not presented in HD", "my show is not in full high definition", "my show is not high definition", 
				"my show is not full high def", "not presented in high def", "my show is not full high def", "my show is not high def", 
				"not streamed in high def", "not streamed in HD", "not streamed in high definition");
				$rand_keys = array_rand($random_text, 1);
				$content = trim($random_text[$rand_keys]);
				break;
			}

			break;
		}

		break;

	case '6':

		switch($custom) {

		case 'Couple':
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

	case '7':

		switch($custom) {

		case 'Couple':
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

		case 'Couple':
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

		case 'Couple':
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

		case 'Couple':
			$random_text = array("one of us was born " . date("F jS Y", strtotime($data)), "one of us was born the " . date("jS", strtotime($data)) . " of " . date("F Y", strtotime($data)), 
			"one of our birthday is " . date("F jS Y", strtotime($data)), "one of our birthday is the " . date("jS", strtotime($data)) . " of " . date("F Y", strtotime($data)));
			$rand_keys = array_rand($random_text, 1);
			$content = trim($random_text[$rand_keys]);
			break;

		default:
			$random_text = array("I was born " . date("F jS Y", strtotime($data)), "I was born the " . date("jS", strtotime($data)) . " of " . date("F Y", strtotime($data)), 
			"my birthday is " . date("F jS Y", strtotime($data)), "my birthday is the " . date("jS", strtotime($data)) . " of " . date("F Y", strtotime($data)));
			$rand_keys = array_rand($random_text, 1);
			$content = trim($random_text[$rand_keys]);
			break;
		}

		break;

	case '11':

		switch($custom) {

		case 'Couple':
			$data = strtolower($data);
			$random_text = array("our live show is " . $data, "our sex show is " . $data, "see us in " . $data, "you can watch our show in " . $data, 
			"watch us in " . $data, "watch our live show in " . $data, "you can see our show in " . $data, "you can look at our show in " . $data);
			$rand_keys = array_rand($random_text, 1);
			$content = trim($random_text[$rand_keys]);
			break;

		default:
			$data = strtolower($data);
			$random_text = array("my live show is " . $data, "my sex show is " . $data, "see me in " . $data, "you can watch my show in " . $data, 
			"watch me in " . $data, "watch my live show in " . $data, "you can see my show in " . $data, "you can look at my show in " . $data);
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

function cb_create_random_title($data, $sort, $custom, $is_new, $script_details)
{
	// Set cam site
	switch($script_details['cam_site']){

	case '1':
		$cam_site_name = 'Chaturbate';
		break;
	case '6':
		$cam_site_name = 'Camgasm';
		break;
	}

	switch($sort){

	case '1':

		switch($custom) {

		case 'Couple':

			switch($is_new) {

			case 'Yes':
				$prefix = 'we are new and ';
				break;

			case 'No':
				$prefix = '';
				break;
			}

			$model_name = ucfirst($data);
			$random_text = array($prefix . "our " . $cam_site_name . " name is " . $model_name, $prefix . "our " . $cam_site_name . " model name is " . $model_name, $prefix . "at " . $cam_site_name . " people call us " . $model_name, 
			$prefix . "at " . $cam_site_name . " we are named " . $model_name, $prefix . "our name is " . $model_name, $prefix . "our model name is " . $model_name, $prefix . "people call us " . $model_name, 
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
			$random_text = array($prefix . "my " . $cam_site_name . " name is " . $model_name, $prefix . "my " . $cam_site_name . " model name is " . $model_name, $prefix . "at " . $cam_site_name . " people call me " . $model_name, 
			$prefix . "at " . $cam_site_name . " I'm named " . $model_name, $prefix . "my name is " . $model_name, $prefix . "my model name is " . $model_name, $prefix . "people call me " . $model_name, 
			$prefix . "I am named " . $model_name);
			$rand_keys = array_rand($random_text, 1);
			$content = trim($random_text[$rand_keys]);
			break;
		}

		break;

	case '2':

		switch($custom) {

		case 'Couple':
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

		case 'Female':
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

		case 'Male':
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

		case 'Couple':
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

		case 'Shemale':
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

		case 'Couple':

			switch($data) {

			case 'Yes':
				$random_prefix = array("watch our ", "see our ", "look at our ", "enjoy our ", "enjoy watching our ", "check out our ", 
				"watch our free ", "see our free ", "look at our free ", "enjoy our free ", "enjoy watching our free ", "check out our free ");
				$rand_keyz = array_rand($random_prefix, 1);
				$prefix = $random_prefix[$rand_keyz];
				$random_text = array($prefix. "cam show in HD", "streaming in HD", $prefix. "cam show in high definition", "streamed in HD", "streamed in high definition",  
				$prefix. "live show in HD", "streaming live in HD", $prefix. "live show in high definition", "streamed live in HD", "streamed live in high definition",  
				$prefix. "sex show in HD", $prefix. "live sex show in high definition", $prefix. "live sex show in HD");
				$rand_keys = array_rand($random_text, 1);
				$content = trim($random_text[$rand_keys]);
				break;

			case 'No':
				$content = '';
				break;
			}

		break;

		default:

			switch($data) {

			case 'Yes':
				$random_prefix = array("watch my ", "see my ", "look at my ", "enjoy my ", "enjoy watching my ", "check out my ", 
				"watch my free ", "see my free ", "look at my free ", "enjoy my free ", "enjoy watching my free ", "check out my free ");
				$rand_keyz = array_rand($random_prefix, 1);
				$prefix = $random_prefix[$rand_keyz];
				$random_text = array($prefix. "cam show in HD", "streaming in HD", $prefix. "cam show in high definition", "streamed in HD", "streamed in high definition",  
				$prefix. "live show in HD", "streaming live in HD", $prefix. "live show in high definition", "streamed live in HD", "streamed live in high definition",  
				$prefix. "sex show in HD", $prefix. "live sex show in high definition", $prefix. "live sex show in HD");
				$rand_keys = array_rand($random_text, 1);
				$content = trim($random_text[$rand_keys]);
				break;

			case 'No':
				$content = '';
				break;
			}
		}

		break;

	case '5':

		switch($custom) {

		case 'Couple':
			$random_text = array("we come from " . $data, "we live in " . $data, "we are from " . $data, $data . " is where we live", 
			$data . " is where we come from");
			$rand_keys = array_rand($random_text, 1);
			$content = trim($random_text[$rand_keys]);
			break;

		default:
			$random_text = array("I come from " . $data, "I live in " . $data, "I am from " . $data, $data . " is where I live", 
			$data . " is where I come from");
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

function cb_build_title($data, $title_size, $script_details)
{	
	// Set data
	$model_bio_name = $data['model_name'];
	$model_bio_age = $data['model_bio_age'];
	$model_bio_gender = $data['model_bio_gender'];
	$model_bio_is_hd = $data['model_bio_is_hd'];
	$model_bio_country = $data['model_bio_country'];
	$model_bio_is_new = $data['model_bio_is_new'];

	// [1] - Create model_bio_name
	if(!empty($model_bio_name) && trim($model_bio_name) !== 'N/A'){
		$string_name = cb_create_random_title($model_bio_name, '1', $model_bio_gender, $model_bio_is_new, $script_details);
	}

	// [2] - Create model_bio_age
	if(!empty($model_bio_age) && trim($model_bio_age) !== 'N/A'){
		$string_age = cb_create_random_title($model_bio_age, '2', $model_bio_gender, '', $script_details);
	}

	// [3] - Create model_bio_gender
	if(!empty($model_bio_gender) && trim($model_bio_gender) !== 'N/A'){
		$string_gender = cb_create_random_title($model_bio_gender, '3', '', '', $script_details);
	}

	// [4] - Create model_bio_is_hd
	if(!empty($model_bio_is_hd) && trim($model_bio_is_hd) !== 'N/A'){
		$string_is_hd = cb_create_random_title($model_bio_is_hd, '4', $model_bio_gender, '', $script_details);
	}

	// [5] - Create model_bio_country
	if(!empty($model_bio_country) && trim($model_bio_country) !== 'N/A'){
		$model_bio_country = str_replace('#', '', $model_bio_country);
		$string_country = cb_create_random_title($model_bio_country, '5', $model_bio_gender, '', $script_details);
	}

	// Build title
	switch($title_size){

	case '2':
		$title_array = array($string_name, $string_age, $string_gender, $string_is_hd, $string_country);
		shuffle($title_array);
		$final_title = $title_array[0] . cb_rand_space($title_array[0], '2') . $title_array[1] . cb_rand_space($title_array[1], '2') . $title_array[2] . cb_rand_space($title_array[2], '2') . $title_array[3];
		$final_title = trim($final_title);
		break;

	case '3':
		$title_array = array($string_name, $string_age, $string_gender, $string_is_hd, $string_country);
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
		$title_array = array($string_name, $string_age, $string_gender, $string_is_hd, $string_country);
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

function cb_build_content($data)
{	
	// Set data
	$model_bio_name = $data['model_name'];
	$model_bio_age = $data['model_bio_age'];
	$model_bio_gender = $data['model_bio_gender'];
	$model_bio_is_new = $data['model_bio_is_new'];
	$model_bio_is_hd = $data['model_bio_is_hd'];
	$model_bio_num_followers = $data['model_bio_num_followers'];
	$model_bio_display_name = $data['model_bio_display_name'];
	$model_bio_country = $data['model_bio_country'];
	$model_bio_spoken_languages = $data['model_bio_spoken_languages'];
	$model_bio_birthday = $data['model_bio_birthday'];
	$model_bio_current_show = $data['model_bio_current_show'];

	// [1] - Create model_bio_name
	if(!empty($model_bio_name) && trim($model_bio_name) !== 'N/A'){
		$string_name = cb_create_random_content($model_bio_name, '1', $model_bio_gender);
	}

	// [2] - Create model_bio_age
	if(!empty($model_bio_age) && trim($model_bio_age) !== 'N/A'){
		$string_age = cb_create_random_content($model_bio_age, '2', $model_bio_gender);
	}

	// [3] - Create model_bio_gender
	if(!empty($model_bio_gender) && trim($model_bio_gender) !== 'N/A'){
		$string_gender = cb_create_random_content($model_bio_gender, '3', '');
	}

	// [4] - Create model_bio_is_new
	if(!empty($model_bio_is_new) && trim($model_bio_is_new) !== 'N/A'){
		$string_is_new = cb_create_random_content($model_bio_is_new, '4', $model_bio_gender);
	}

	// [5] - Create model_bio_is_hd
	if(!empty($model_bio_is_hd) && trim($model_bio_is_hd) !== 'N/A'){
		$string_is_hd = cb_create_random_content($model_bio_is_hd, '5', $model_bio_gender);
	}

	// [6] - Create model_bio_num_followers
	if(!empty($model_bio_num_followers) && trim($model_bio_num_followers) !== 'N/A'){
		$string_followers = cb_create_random_content($model_bio_num_followers, '6', $model_bio_gender);
	}

	// [7] - Create model_bio_display_name
	if(!empty($model_bio_display_name) && trim($model_bio_display_name) !== 'N/A' && strtolower($model_bio_name) != strtolower($model_bio_display_name) && trim($model_bio_display_name) !== 'None'){
		$string_display_name = cb_create_random_content($model_bio_display_name, '7', $model_bio_gender);
	}

	// [8] - Create model_bio_country
	if(!empty($model_bio_country) && trim($model_bio_country) !== 'N/A'){
		$model_bio_country = str_replace('#', '', $model_bio_country);
		$string_country = cb_create_random_content($model_bio_country, '8', $model_bio_gender);
	}

	// [9] - Create model_bio_spoken_languages
	if(!empty($model_bio_spoken_languages) && trim($model_bio_spoken_languages) !== 'N/A'){
		$model_bio_spoken_languages = str_replace('#', '', $model_bio_spoken_languages);
		$string_languages = cb_create_random_content($model_bio_spoken_languages, '9', $model_bio_gender);
	}

	// [10] - Create model_bio_birthday
	if(!empty($model_bio_birthday) && trim($model_bio_birthday) !== 'N/A'){
		$string_birthday = cb_create_random_content($model_bio_birthday, '10', $model_bio_gender);
	}

	// [11] - Create model_bio_current_show
	if(!empty($model_bio_current_show) && trim($model_bio_current_show) !== 'N/A'){
		$string_current_show = cb_create_random_content($model_bio_current_show, '11', $model_bio_gender);
	}

	// Build final content
	$content_array = array($string_name, $string_age, $string_gender, $string_is_new, $string_is_hd, $string_followers, $string_display_name, $string_country, $string_languages, $string_birthday, $string_current_show);
	shuffle($content_array);
	$final_content = $content_array[0] . cb_rand_space($content_array[0], '1') . $content_array[1] . cb_rand_space($content_array[1], '1') . $content_array[2] . cb_rand_space($content_array[2], '1') . $content_array[3] . cb_rand_space($content_array[3], '1') . $content_array[4] . 
	cb_rand_space($content_array[4], '1') . $content_array[5] . '. ' . $content_array[6] . cb_rand_space($content_array[6], '1') . $content_array[7] . cb_rand_space($content_array[7], '1') . $content_array[8] . cb_rand_space($content_array[8], '1') . $content_array[9] . cb_rand_space($content_array[9], '1') . $content_array[10];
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
	$model_bio_content = cb_clean_tags($model_bio_content);
	$model_bio_content = cb_check_uppercase($model_bio_content);
	$model_bio_content =  join('. ', array_map('ucfirst', explode('. ', $model_bio_content)));
	$bad_match = array("~", "@", "$", "%", "^", "*", ")", "(", "_", "+", "{", "}", "|", "<", ">", "/", '"');
	$model_bio_content = str_replace($bad_match, ' ', $model_bio_content);
	$model_bio_content = str_replace('  ', ' ', $model_bio_content);
	$model_bio_content = str_replace('in hd', 'in HD', $model_bio_content);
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

	// Failsafe
	if (empty($model_content_to_spin)) {
		return false;
	}

	return $model_content_to_spin;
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
	$model_title = str_replace('In Hd', 'In HD', $model_title);
	$model_title = trim($model_title);
	$model_title = ucwords($model_title);

	// [4] -  Check if URL exists
	$chckres = mysqli_query($maindb, "SELECT spinned_url FROM cb_aggregator_content WHERE spinned_url='$model_url'");
	if ($chckres && mysqli_num_rows($chckres) > 0) {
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

function cb_clean_content($model_content)
{
	// Clean content
	$allowed = "/[^A-Za-z0-9\\040\\.\\-\\.\\#\\!\\?\\_\\,\\[\\]\\(\\)\\@\\\\$\\%\\&\\*\\=\\:\\>\\<\\/\\xF1]/i";	
	$model_content = preg_replace($allowed, "", $model_content);
	$model_content = str_replace('  ', ' ', $model_content);
	$model_content = str_replace('"', "", $model_content);
	$model_content = str_replace("i'm", "I'm", $model_content);
	$model_content = trim(preg_replace('/-+/', '-', $model_content), '-');
	$model_content = trim(preg_replace('/!+/', '!', $model_content), '!');
	$model_content = trim(preg_replace('/\.+/', '.', $model_content), '.');
	$model_content = trim(preg_replace('/,+/', ',', $model_content), ',');
	$model_content = cb_clean_tags($model_content);
	$model_content = cb_check_uppercase($model_content);
	$model_content = trim($model_content);
	if (substr($model_content, -1) !== '.') {
		$model_content = ucfirst($model_content) . '.';
	}
	else {
		$model_content = ucfirst($model_content);
	}

	// Capitalize every letter after a full-stop (period & !).
	$model_content = preg_replace_callback('/[.!?].*?\w/', create_function('$matches', 'return strtoupper($matches[0]);'), $model_content);
	$model_content = preg_replace_callback('/[!!?].*?\w/', create_function('$matches', 'return strtoupper($matches[0]);'), $model_content);
	$model_content = str_replace(",.", '.', $model_content);
	$model_content = str_replace(" . ", '.', $model_content);
	$model_content = str_replace(" i ", ' I ', $model_content);
	$model_content = ucfirst(trim($model_content));

	return $model_content;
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

function spin_text($name, $maindb)
{	
	// [1] -  Select script settings
	$scrtres = mysqli_query($maindb, "SELECT * FROM cb_chimp_rewritter WHERE entry_id='1'");
	$script_detail = mysqli_fetch_assoc($scrtres);
	$enable_chimp_rewritter = $script_detail['enable_chimp_rewritter_content'];
	$display_auto_content = $script_detail['display_auto_content'];

	// Mysql DB failsafe
	if (!$scrtres || !mysqli_num_rows($scrtres)) {
		return '';
	}

	// Failsafe
	if ($enable_chimp_rewritter != 1) {
		return '';
	}

	// [2] -  Select model content
	$cntres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name='$name'");

	// Mysql DB failsafe
	if (!$cntres || !mysqli_num_rows($cntres)) {
		return '';
	}

	$model_detail = mysqli_fetch_assoc($cntres);
	$model_id = $model_detail['entry_id'];

	// Clean
	$model_bio_content = str_replace('&#39;', "'", $model_detail['model_bio_content']);
	$model_bio_content = preg_replace( "/\r|\n/", "", $model_bio_content);
	$model_bio_content = str_replace('  ', ' ', $model_bio_content);
	$model_content_to_spin =  $model_bio_content;

	// Validate auto-content
	if ($display_auto_content == 1){
		if (!$content_tested = cb_test_content_1($model_content_to_spin)){

			// Build the content
			if (!$model_content_to_spin = cb_build_content($model_detail)) {

				// Update query
				mysqli_query($maindb, "UPDATE cb_aggregator_content SET was_spinned='1', cannot_spin='1' WHERE entry_id='$model_id'");
				return '';
			}
			$model_content_to_spin = str_replace('&#39;', "'", $model_content_to_spin);
		}
		else {
			$model_content_to_spin = str_replace('&#39;', "'", $content_tested);
		}
	}
	else if ($display_auto_content == 2){
		if (!cb_test_content_2($model_content_to_spin)){

			// Update query
			mysqli_query($maindb, "UPDATE cb_aggregator_content SET spinned_content='$model_content_to_spin', was_spinned='1', cannot_spin='0' WHERE entry_id='$model_id'");

			return $model_content_to_spin;
		}
	}

	// Clean content
	$model_content_to_spin = cb_clean_content($model_content_to_spin);

	/////////////////////////////
	//   CHIMP REWRITTER API   //
	/////////////////////////////

	// Fetch the API
	$chimp_rewritter = cb_chimp_rewritter_api($model_content_to_spin, $maindb);

	// Set variables
	$stats_error = $chimp_rewritter['stats_error'];
	$remaining_this_month = $chimp_rewritter['remaining_this_month'];
	$model_content = trim($chimp_rewritter['model_content']);
	$spin_response = $chimp_rewritter['spin_response'];

	// Failsafe - [1]
	if (!empty($stats_error) || empty($spin_response) && empty($stats_error) && !is_numeric($remaining_this_month)) {
		return '';
	}

	// Failsafe - [2]
	if (empty($stats_error) && is_numeric($remaining_this_month) && $remaining_this_month < 1) {
		return '';
	}

	// Failsafe - [3]
	if ($spin_response !== 'success' || empty($model_content)) {
		return '';
	}

	// Clean
	$model_content = cb_clean_content($model_content);
	$model_content = str_replace('in hd', 'in HD', $model_content);
	if (empty($model_content) || strlen($model_content) <= 10 || !preg_match("/[A-Za-z]/", $model_content)) {

		// Build the content
		if (!$model_content = cb_build_content($model_detail)) {

			// Update query
			mysqli_query($maindb, "UPDATE cb_aggregator_content SET was_spinned='1', cannot_spin='1' WHERE entry_id='$model_id'");
			return '';
		}

		$model_content = str_replace('&#39;', "'", $model_content);
	}

	// Update Chimp Rewritter credits left
	mysqli_query($maindb, "UPDATE cb_chimp_rewritter SET cr_credit_left='$remaining_this_month' WHERE entry_id='1'");

	// If all good
	if (!empty($model_content) && strlen($model_content) > 10 && preg_match("/[A-Za-z]/", $model_content)) {

		$model_content = str_replace("'", '&#39;', $model_content);

		// Update query
		mysqli_query($maindb, "UPDATE cb_aggregator_content SET spinned_content='$model_content', was_spinned='1', cannot_spin='0' WHERE entry_id='$model_id'");
		return $model_content;

	}
	else {
		// Update query
		mysqli_query($maindb, "UPDATE cb_aggregator_content SET was_spinned='1', cannot_spin='1' WHERE entry_id='$model_id'");
		return '';
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_create_title($name, $maindb, $size, $model_detail, $script_details)
{	
	// Set variables
	$model_id = $model_detail['entry_id'];

	// Mysql DB failsafe
	if (!$model_detail || empty($model_detail)) {
		return array ('model_title' => $name, 'model_url' => $name);
	}

	// Build the title
	if (!$model_title = cb_build_title($model_detail, $size, $script_details)) {

		// Update query
		mysqli_query($maindb, "UPDATE cb_aggregator_content SET spinned_url='$name', spinned_title='$name', was_spinned='1', cannot_spin='0' WHERE entry_id='$model_id'");

		return array ('model_title' => $name, 'model_url' => $name);
	}

	$cleaned_content = cb_clean_title($model_title, $maindb);
	$model_title = $cleaned_content['model_title'];
	$model_url = $cleaned_content['model_url'];
	$model_title = str_replace('In Hd', 'In HD', $model_title);

	if (empty($model_title) || strlen($model_title) <= 10 || !preg_match("/[A-Za-z]/", $model_title) || 
		empty($model_url) || strlen($model_url) <= 10 || !preg_match("/[A-Za-z]/", $model_url)) {

		// Update query
		mysqli_query($maindb, "UPDATE cb_aggregator_content SET spinned_url='$name', spinned_title='$name', was_spinned='1', cannot_spin='0' WHERE entry_id='$model_id'");

		return array ('model_title' => $name, 'model_url' => $name);
	}
	else {
		$model_title = str_replace("'", '&#39;', $model_title);
		$model_content = str_replace("'", '&#39;', $model_content);

		// Update query
		mysqli_query($maindb, "UPDATE cb_aggregator_content SET spinned_url='$model_url', spinned_title='$model_title', was_spinned='1', cannot_spin='0' WHERE entry_id='$model_id'");

		return array ('model_title' => $model_title, 'model_url' => $model_url);
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_auto_content($data, $cam_site)
{
	// Set cam site
	switch($cam_site){

	case '1':
		$cam_site_name = 'Chaturbate';
		break;
	case '6':
		$cam_site_name = 'Camgasm';
		break;
	}

	// Set gender
	switch($data['model_bio_gender']) {
	case 'Female':
		$gender = 'I am a girl';
		break;
	case 'Couple':
		$gender = 'We are a couple';
		break;
	case 'Male':
		$gender = 'I am a guy';
		break;
	case 'Shemale':
		$gender = 'I am a shemale';
		break;
	}

	if (empty($gender) || trim($data['model_bio_gender']) == 'N/A') {
		$gender = 'I am fun to chat with';
	}

	// Set name
	switch($data['model_bio_gender']) {
	case 'Couple':
		$name = ' and our model nickname at ' . $cam_site_name . ' is ' . ucfirst($data['model_name']);
		break;
	default:
		$name = ' and my model nickname at ' . $cam_site_name . ' is ' . ucfirst($data['model_name']);
		break;

	}

	// Set age
	if (!empty($data['model_bio_age']) && trim($data['model_bio_weight']) !== 'N/A') {
		switch($data['model_bio_gender']) {
		case 'Couple':
			$age = ', we are ' . $data['model_bio_age'] . ' years old';
			break;
		default:
			$age = ', I&#39;m ' . $data['model_bio_age'] . ' years old';
			break;
		}
	}
	else {
		switch($data['model_bio_gender']) {
		case 'Couple':
			$age = ', we&#39;re old enough';
			break;
		default:
			$age = ', I&#39;m old enough';
			break;
		}
	}

	// Set birthday
	if (!empty($data['model_bio_birthday']) && trim($data['model_bio_birthday']) !== 'N/A') {
		switch($data['model_bio_gender']) {
		case 'Couple':
			$birthday = ' and one of us was born '  . date("F jS Y", strtotime($data['model_bio_birthday'])) . '.';
			break;
		default:
			$birthday = ' and I was born '  . date("F jS Y", strtotime($data['model_bio_birthday'])) . '.';
			break;
		}
	}
	else {
		switch($data['model_bio_gender']) {
		case 'Couple':
			$birthday = ', and we prefer not to tell you when we were born';
			break;
		default:
			$birthday = ', and I prefer not to tell you when I was born.';
			break;
		}
	}

	// Set HD
	if (!empty($data['model_bio_is_hd']) && trim($data['model_bio_is_hd']) !== 'N/A') {
		switch($data['model_bio_is_hd']) {

		case 'Yes':
			switch($data['model_bio_gender']) {
			case 'Couple':
				$is_hd = ' Our sex cam show is in HD';
				break;
			default:
				$is_hd = ' My sex cam show is in HD';
				break;
			}
			break;
		case 'No':
			switch($data['model_bio_gender']) {
			case 'Couple':
				$is_hd = ' Our sex cam show is streamed live';
				break;
			default:
				$is_hd = ' My sex cam show is streamed live';
				break;
			}
			break;
		}
	}
	else {
		switch($data['model_bio_gender']) {

		case 'Couple':
			$is_hd = ' Our sex cam show is streamed live';
			break;
		default:
			$is_hd = ' My sex cam show is streamed live';
			break;
		}
	}

	// Set If New
	if (!empty($data['model_bio_is_new']) && trim($data['model_bio_is_new']) !== 'N/A') {
		switch($data['model_bio_is_new']) {

		case 'Yes':
			switch($data['model_bio_gender']) {
			case 'Couple':
				$is_new = ' and we are new models.';
				break;
			default:
				$is_new = ' and I am a new model.';
				break;
			}
			break;
		case 'No':
			switch($data['model_bio_gender']) {
			case 'Couple':
				$is_new = ' and we have been performing for a while.';
				break;
			default:
				$is_new = ' and I have been performing for a while.';
				break;
			}
			break;
		}
	}
	else {
		switch($data['model_bio_gender']) {

		case 'Couple':
			$is_new = ' and we have been performing for a while.';
			break;
		default:
			$is_new = ' and I have been performing for a while.';
			break;
		}
	}

	// Set country
	if (!empty($data['model_bio_country']) && trim($data['model_bio_country']) !== 'N/A') {
		switch($data['model_bio_gender']) {
		case 'Couple':
			$country = ' We are from ' . ucfirst(strtolower($data['model_bio_country']));
			break;
		default:
			$country = ' I am from ' . ucfirst(strtolower($data['model_bio_country']));
			break;
		}
	}
	else {
		switch($data['model_bio_gender']) {
		case 'Couple':
			$country = ' We are from around here';
			break;
		default:
			$country = ' I am from arouond here';
			break;
		}
	}

	// Set languages
	if (!empty($data['model_bio_spoken_languages']) && trim($data['model_bio_spoken_languages']) !== 'N/A') {
		$data['model_bio_spoken_languages'] = str_replace(', ', ' and ', $data['model_bio_spoken_languages']);
		switch($data['model_bio_gender']) {
		case 'Couple':
			$languages = ' and we speak ' . strtolower($data['model_bio_spoken_languages']) . '.';
			break;
		default:
			$languages = ' and I speak ' . strtolower($data['model_bio_spoken_languages']) . '.';
			break;
		}
	}
	else {
		switch($data['model_bio_gender']) {
		case 'Couple':
			$languages = ' and we speak engilsh.';
			break;
		default:
			$languages = ' and I speak engilsh.';
			break;
		}
	}

	// Set followers
	if (!empty($data['model_bio_num_followers']) && trim($data['model_bio_num_followers']) !== 'N/A') {
		$followers = ' While having ' . number_format($data['model_bio_num_followers'], 0) . ' followers';
	}
	else {
		$followers = ' While having tons of followers';
	}

	// Set status
	if (!empty($data['model_bio_current_show']) && trim($data['model_bio_current_show']) !== 'N/A') {
		switch($data['model_bio_gender']) {
		case 'Couple':
			$status = ' we offer a ' . strtolower($data['model_bio_current_show']) . ' live cam show.';
			break;
		default:
			$status = ' I offer a ' . strtolower($data['model_bio_current_show']) . ' live cam show.';
			break;
		}
	}
	else {
		switch($data['model_bio_gender']) {
		case 'Couple':
			$status = ' we offer a public live cam show.';
			break;
		default:
			$status = ' I offer a public live cam show.';
			break;
		}
	}
	
	$content = $gender . $name . $age . $birthday . $is_hd . $is_new . $country . $languages . $followers. $status;

	if (!empty($content)) {
		return $content;
	}
	else {
		return '';
	}
}

?>