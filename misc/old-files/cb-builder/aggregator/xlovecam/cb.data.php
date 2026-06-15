<?php

// Set display errors
error_reporting(0);
set_time_limit(0);

/**
 * LICENSE: By using the software, you agree to be bound by the terms of this license.
 * You must have purchase it from roboscripts.net to use the software.
 * The copyright holder retains all intellectual property rights to the software.
 * You are granted the right to install the software on one website.
 * You may not re-distribute (either freely, or for any kind of compensation) the software, 
 * in whole or in part, to any 3rd party. You expressly acknowledge and agree that use of
 * the software is at your sole risk. No warrantly is provided, either express or implied.
 *
 * @copyright 2016 Cam Site Builder
 * @license See license agreement in license.txt
 * @version 2.10
 * @link http://www.roboscripts.net/
 * @file available since Release 1.00
 */

// Required files
require_once dirname(dirname(dirname(__FILE__))) . '/cb.init.php';
require_once WPBD_PATH . '/includes/admin_functions.php';
require_once WPBD_PATH . '/aggregator/xlovecam/cb.config.php';

// Check memory limit
if(RAISE_MEMORY_LIMIT) {
	$limit = str_replace(array('G', 'M', 'K'), array('000000000', '000000', '000'), ini_get('memory_limit'));
	if($limit < 64000000) {
		ini_set('memory_limit', '64M');
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////


function cb_validate_cron_file() 
{
	$cron_file = dirname(__FILE__) . '/cron.dat';
	$max_time = MAX_TIME * 60;
	$left_time = number_format(MAX_TIME - (time() - filemtime($cron_file)) / 60, 1);

	if (file_exists($cron_file)){

		if(time() - $max_time > filemtime($cron_file)){

			// Save file
			file_put_contents(dirname(__FILE__) . '/cron.dat', time());

			return true;
		}

		echo "\n=================================\n";
		echo "Stopping - Aggregator is already running! \n";
		echo "Time left before next run: $left_time\n";
		echo "=================================\n";

		return false;
	}

	return true;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////


function cb_fetch_images($url, $file_path) 
{
   	$out = fopen($file_path, 'wb');
   	if ($out == FALSE){

		echo "Could not create image\n";
		cb_write_errors('Could not create image', 'cb.xlovecam.php');

		// End cron log
		cb_end_cron('cb.xlovecam.php');

		// Delete cron file
		unlink(dirname(__FILE__) . '/cron.dat');

		exit(0);
   	}
   	$ch = curl_init();
   	curl_setopt($ch, CURLOPT_FILE, $out);
   	curl_setopt($ch, CURLOPT_HEADER, 0);
	curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 25);
	curl_setopt($ch, CURLOPT_TIMEOUT, 30);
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


function cb_download_images($img_target, $path_img, $download) 
{
	if ($download == 1){

		echo "\nDownloading image ...\n";
		cb_fetch_images($img_target, $path_img);
		echo "Image downloaded ...\n\n";

		// Validate image size
		list($width, $height) = getimagesize($path_img);

		$image_size = null;
		$image_size = @filesize($path_img);

		if (file_exists($path_img) && $width > 200 && $height > 200 && $image_size > 0){
			return true;
		}

		return false;
	}
	
	return true;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////


function convert_to_cm($inches) 
{
	return number_format((($inches * 2.54) / 100), 1, '.', '');
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////



function convert_to_feet($inches) 
{
	$feet = floor($inches / 12);
	$inches = ($inches % 12);
	return $feet ."'" . $inches . '"';
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////


function convert_pounds_to_kilograms($pounds)
{
	$kilograms = number_format(($pounds * 0.45359237), 0);
	return $kilograms;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////


function cb_convert_country_to_language($name){
    $languageCodes = array(
    "aa" => "Afar",
    "ab" => "Abkhazian",
    "ae" => "Avestan",
    "af" => "Afrikaans",
    "ak" => "Akan",
    "am" => "Amharic",
    "an" => "Aragonese",
    "ar" => "Arabic",
    "as" => "Assamese",
    "av" => "Avaric",
    "ay" => "Aymara",
    "az" => "Azerbaijani",
    "ba" => "Bashkir",
    "be" => "Belarusian",
    "bg" => "Bulgarian",
    "bh" => "Bihari",
    "bi" => "Bislama",
    "bm" => "Bambara",
    "bn" => "Bengali",
    "bo" => "Tibetan",
    "br" => "Breton",
    "bs" => "Bosnian",
    "ca" => "Catalan",
    "ce" => "Chechen",
    "ch" => "Chamorro",
    "co" => "Corsican",
    "cr" => "Cree",
    "cs" => "Czech",
    "cu" => "Church Slavic",
    "cv" => "Chuvash",
    "cy" => "Welsh",
    "da" => "Danish",
    "de" => "German",
    "dv" => "Divehi",
    "dz" => "Dzongkha",
    "ee" => "Ewe",
    "el" => "Greek",
    "en" => "English",
    "eo" => "Esperanto",
    "es" => "Spanish",
    "et" => "Estonian",
    "eu" => "Basque",
    "fa" => "Persian",
    "ff" => "Fulah",
    "fi" => "Finnish",
    "fj" => "Fijian",
    "fo" => "Faroese",
    "fr" => "French",
    "fy" => "Western Frisian",
    "ga" => "Irish",
    "gd" => "Scottish Gaelic",
    "gl" => "Galician",
    "gn" => "Guarani",
    "gu" => "Gujarati",
    "gv" => "Manx",
    "ha" => "Hausa",
    "he" => "Hebrew",
    "hi" => "Hindi",
    "ho" => "Hiri Motu",
    "hr" => "Croatian",
    "ht" => "Haitian",
    "hu" => "Hungarian",
    "hy" => "Armenian",
    "hz" => "Herero",
    "ia" => "Interlingua (International Auxiliary Language Association)",
    "id" => "Indonesian",
    "ie" => "Interlingue",
    "ig" => "Igbo",
    "ii" => "Sichuan Yi",
    "ik" => "Inupiaq",
    "io" => "Ido",
    "is" => "Icelandic",
    "it" => "Italian",
    "iu" => "Inuktitut",
    "ja" => "Japanese",
    "jv" => "Javanese",
    "ka" => "Georgian",
    "kg" => "Kongo",
    "ki" => "Kikuyu",
    "kj" => "Kwanyama",
    "kk" => "Kazakh",
    "kl" => "Kalaallisut",
    "km" => "Khmer",
    "kn" => "Kannada",
    "ko" => "Korean",
    "kr" => "Kanuri",
    "ks" => "Kashmiri",
    "ku" => "Kurdish",
    "kv" => "Komi",
    "kw" => "Cornish",
    "ky" => "Kirghiz",
    "la" => "Latin",
    "lb" => "Luxembourgish",
    "lg" => "Ganda",
    "li" => "Limburgish",
    "ln" => "Lingala",
    "lo" => "Lao",
    "lt" => "Lithuanian",
    "lu" => "Luba-Katanga",
    "lv" => "Latvian",
    "mg" => "Malagasy",
    "mh" => "Marshallese",
    "mi" => "Maori",
    "mk" => "Macedonian",
    "ml" => "Malayalam",
    "mn" => "Mongolian",
    "mr" => "Marathi",
    "ms" => "Malay",
    "mt" => "Maltese",
    "my" => "Burmese",
    "na" => "Nauru",
    "nb" => "Norwegian Bokmal",
    "nd" => "North Ndebele",
    "ne" => "Nepali",
    "ng" => "Ndonga",
    "nl" => "Dutch",
    "nn" => "Norwegian Nynorsk",
    "no" => "Norwegian",
    "nr" => "South Ndebele",
    "nv" => "Navajo",
    "ny" => "Chichewa",
    "oc" => "Occitan",
    "oj" => "Ojibwa",
    "om" => "Oromo",
    "or" => "Oriya",
    "os" => "Ossetian",
    "pa" => "Panjabi",
    "pi" => "Pali",
    "pl" => "Polish",
    "ps" => "Pashto",
    "pt" => "Portuguese",
    "qu" => "Quechua",
    "rm" => "Raeto-Romance",
    "rn" => "Kirundi",
    "ro" => "Romanian",
    "ru" => "Russian",
    "rw" => "Kinyarwanda",
    "sa" => "Sanskrit",
    "sc" => "Sardinian",
    "sd" => "Sindhi",
    "se" => "Northern Sami",
    "sg" => "Sango",
    "si" => "Sinhala",
    "sk" => "Slovak",
    "sl" => "Slovenian",
    "sm" => "Samoan",
    "sn" => "Shona",
    "so" => "Somali",
    "sq" => "Albanian",
    "sr" => "Serbian",
    "ss" => "Swati",
    "st" => "Southern Sotho",
    "su" => "Sundanese",
    "sv" => "Swedish",
    "sw" => "Swahili",
    "ta" => "Tamil",
    "te" => "Telugu",
    "tg" => "Tajik",
    "th" => "Thai",
    "ti" => "Tigrinya",
    "tk" => "Turkmen",
    "tl" => "Tagalog",
    "tn" => "Tswana",
    "to" => "Tonga",
    "tr" => "Turkish",
    "ts" => "Tsonga",
    "tt" => "Tatar",
    "tw" => "Twi",
    "ty" => "Tahitian",
    "ug" => "Uighur",
    "uk" => "Ukrainian",
    "ur" => "Urdu",
    "uz" => "Uzbek",
    "ve" => "Venda",
    "vi" => "Vietnamese",
    "vo" => "Volapuk",
    "wa" => "Walloon",
    "wo" => "Wolof",
    "xh" => "Xhosa",
    "yi" => "Yiddish",
    "yo" => "Yoruba",
    "za" => "Zhuang",
    "zh" => "Chinese",
    "zu" => "Zulu"
    );

    foreach($languageCodes as $key => $items){
		if ($name == $key){
			return $items;
		}
    }
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////


function parse_cam_site_api()
{
	// Check cron file status
	if (!cb_validate_cron_file()){
		exit(0);
	}

	// Save cron file
	file_put_contents(dirname(__FILE__) . '/cron.dat', time());

	global $maindb;
	$array_catego = array();
	$array_model = array();
	$array_rejected = array();

	// [0] -  Select mu settings
	$mures = mysqli_query($maindb, "SELECT is_multi FROM mu_settings WHERE entry_id='1'");
	$mu_detail = mysqli_fetch_assoc($mures);
	$is_multi = $mu_detail['is_multi'];

	if ($is_multi == 1){

		// [1] -  Select script settings
		$scrtmures = mysqli_query($maindb, "SELECT affiliate_url FROM mu_site_settings WHERE entry_id='7'");
		$script_mu_detail = mysqli_fetch_assoc($scrtmures);
		$affiliate_id = $script_mu_detail['affiliate_url'];

		// [1] -  Select script settings
		$scrtres = mysqli_query($maindb, "SELECT image_folder, download_image FROM cb_script_settings WHERE entry_id='1'");
		$script_detail = mysqli_fetch_assoc($scrtres);
		$image_folder = $script_detail['image_folder'];
		$download_image = $script_detail['download_image'];
	}
	else {
		// [1] -  Select script settings
		$scrtres = mysqli_query($maindb, "SELECT image_folder, affiliate_url, download_image FROM cb_script_settings WHERE entry_id='1'");
		$script_detail = mysqli_fetch_assoc($scrtres);
		$image_folder = $script_detail['image_folder'];
		$affiliate_id = $script_detail['affiliate_url'];
		$download_image = $script_detail['download_image'];
	}

	// Mysql DB failsafe
	if (!$scrtres || !mysqli_num_rows($scrtres) || empty($affiliate_id) || !is_numeric($download_image)) {
		echo "No script settings found\n";
		cb_write_errors('No script settings found', 'cb.xlovecam.php');
		return false;
	}

	if (substr_count($image_folder, '/') < 2) {
		echo "Wrong img path\n";
		cb_write_errors('Wrong img path', 'cb.xlovecam.php');
		return false;
	}

	// [4] -  Select model array
	$cntres = mysqli_query($maindb, "SELECT model_name FROM cb_aggregator_content WHERE model_status='1' AND cam_site='7' LIMIT 50000");
	while ($model_detail = mysqli_fetch_array($cntres)) {
		$array_model[] = $model_detail['model_name'];
	}

	// [5] -  Select rejected model array
	$rjtres = mysqli_query($maindb, "SELECT model_name FROM cb_rejected_models");
	while ($rejected_detail = mysqli_fetch_array($rjtres)) {
		$array_rejected[] = $rejected_detail['model_name'];
	}

	// [6] -  Select cat targeting
	$catres = mysqli_query($maindb, "SELECT targeting_category FROM cb_category_targeting");
	while ($cat_detail = mysqli_fetch_array($catres)) {
		$array_catego[] = $cat_detail['targeting_category'];
	}

	// API Url
	$url = 'https://www.xlovecam.com/prm/xmlfeeds/?id_affilie=' . $affiliate_id . '&xmlfeedoption=onlinemodels';

	echo "\n=================================\n";
	echo "Fetching: $url \n";
	echo "=================================\n";

	$curl = curl_init();
	curl_setopt($curl, CURLOPT_URL, $url);
	curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($curl, CURLOPT_TIMEOUT, 45);
	curl_setopt($curl, CURLOPT_VERBOSE, 0);
	curl_setopt($curl, CURLOPT_HTTPHEADER, array (
	'Content-Type: application/xml; charset=utf-8',
	));
	$result = curl_exec($curl);
	$info = curl_getinfo($curl, CURLINFO_HTTP_CODE);
	$code = $info;
	curl_close ($curl);

	if($code != 200){
		echo "Xlovecam API unreachable\n";
		cb_write_messages('Xlovecam API unreachable', 'cb.xlovecam.php');

		// Delete cron file
		unlink(dirname(__FILE__) . '/cron.dat');

     		return false;
	}

	$count = 1;

	// Parse XML file
	$xml = simplexml_load_string($result);
	$performers = $xml->performer;

	if (!empty($performers)){

		if ($is_multi == 1){

			// Save file
			file_put_contents(dirname(dirname(dirname(__FILE__))) . '/data/online_7.xml', $result);
		}
		else {
			// Save file
			file_put_contents(dirname(dirname(dirname(__FILE__))) . '/data/online.xml', $result);
		}

		foreach($performers as $items){

			// Get model's name
			$model_bio_name =  $items->screenname;

			if(!empty($model_bio_name) && !in_array($model_bio_name, $array_model) && !in_array($model_bio_name, $array_rejected)){

				$model_thumbnail = $items->thumblink;

				if ($download_image == 1){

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

					$path_img = dirname(dirname(dirname(dirname(__FILE__)))) . $image_folder . $img_name;
					$model_img_path = $image_folder . $img_name;
				}

				// Set gender
				switch($items->categorie) {
				case 'Boys':
					$model_bio_gender = 'Boys';
					$model_category = 'boys';
					$model_orientation = 'gay';
					break;

				case 'Couples':
					$model_bio_gender = 'Couples';
					$model_category = 'couples';
					$model_orientation = 'straight';
					break;

				case 'Fetish Female':
					$model_bio_gender = 'Fetish Female';
					$model_category = 'fetish';
					$model_orientation = 'straight';
					break;

				case 'Girls':
					$model_bio_gender = 'Girls';
					$model_category = 'girls';
					$model_orientation = 'straight';
					break;

				case 'Ladies':
					$model_bio_gender = 'Ladies';
					$model_category = 'ladies';
					$model_orientation = 'straight';
					break;

				case 'Lesbians':
					$model_bio_gender = 'Lesbians';
					$model_category = 'lesbians';
					$model_orientation = 'straight';
					break;

				case 'MILF':
					$model_bio_gender = 'MILF';
					$model_category = 'milf';
					$model_orientation = 'straight';
					break;

				case 'Transsexual':
					$model_bio_gender = 'Transsexual';
					$model_category = 'transexual';
					$model_orientation = 'shemale';
					break;

				case 'Threesome':
					$model_bio_gender = 'Threesome';
					$model_category = 'threesome';
					$model_orientation = 'straight';
					break;

				}

				if (!empty($model_category) && ((count($array_catego) > 0 && in_array($model_category, $array_catego)) || !empty($model_category) && (count($array_catego) < 1))){

					// Check if download image and if successful
					if (cb_download_images($img_target, $path_img, $download_image)){

						$model_bio_display_name = ucfirst($items->screenname);
						$model_bio_age = $items->age;
						$model_bio_height = $items->height;
						$model_bio_weight = $items->weigh;
						$model_bio_ethnicity = ucfirst($items->ethnicity);
						$model_bio_hair = ucfirst($items->haircolor);
						$model_bio_eye = ucfirst($items->eyecolor);
						$model_bio_measurements = ucfirst($items->bodytype);

						$spoken_languages = null;
						$model_bio_spoken_languages = null;
						if (!empty($items->languages)){
							$spoken_languages = array();
							foreach($items->languages AS $model_spoken_languages){
								$spoken_languages[] = ucfirst(cb_convert_country_to_language($model_spoken_languages));
							}
						}

						$i = 0;
						$num_items = count($spoken_languages);
						foreach($spoken_languages as $tags){
  							if(++$i === $num_items) {
 								$model_bio_spoken_languages .= ucfirst($tags) . '';
  							}
							else {
 								$model_bio_spoken_languages .= ucfirst($tags) . ', ';
  							}
						}

						$model_bio_turns_me_on = ucfirst(trim($items->turnons));
						$model_bio_turns_me_off = ucfirst(trim($items->turnoffs));
						$my_expertise = $items->favoriteposition;
						$model_bio_willingnesses = $items->orientation;
						$model_bio_biography = $items->fetish;
						$model_bio_content = $items->personnalmessage;

						$model_bio_props =  $items->favoritetoy;
						$model_room_url = $items->freechatlink;

						if(empty($model_bio_gender)){$model_bio_gender = 'N/A';}
						if(empty($model_bio_name)){$model_bio_name = 'N/A';}
						if(empty($model_bio_display_name)){$model_bio_display_name = 'N/A';}
						if(empty($model_bio_age)){$model_bio_age = 'N/A';}
						if(empty($model_bio_height)){$model_bio_height = 'N/A';}
						if(empty($model_bio_weight)){$model_bio_weight = 'N/A';}
						if(empty($model_bio_ethnicity)){$model_bio_ethnicity = 'N/A';}
						if(empty($model_bio_hair)){$model_bio_hair = 'N/A';}
						if(empty($model_bio_eye)){$model_bio_eye = 'N/A';}
						if(empty($model_bio_measurements)){$model_bio_measurements = 'N/A';}	
						if(empty($model_bio_spoken_languages)){$model_bio_spoken_languages = 'N/A';}

						if (DEBUG){

							echo "\n[{$count}] - " . $model_thumbnail . "\n";
							echo "[{$count}] - " . $model_bio_gender . "\n";
							echo "[{$count}] - " . $model_bio_name . "\n";
							echo "[{$count}] - " . $model_bio_display_name . "\n";
							echo "[{$count}] - " . $model_bio_age . "\n";
							echo "[{$count}] - " . $model_bio_height . "\n";
							echo "[{$count}] - " . $model_bio_weight . "\n";
							echo "[{$count}] - " . $model_bio_ethnicity . "\n";
							echo "[{$count}] - " . $model_bio_hair . "\n";
							echo "[{$count}] - " . $model_bio_eye . "\n";
							echo "[{$count}] - " . $model_bio_measurements . "\n";
							echo "[{$count}] - " . $model_bio_spoken_languages . "\n";
							echo "[{$count}] - " . $model_room_url . "\n";	
							echo "[{$count}] - " . $model_bio_turns_me_on . "\n";
							echo "[{$count}] - " . $model_bio_turns_me_off . "\n\n";	
						}

						// MYSQL INSERT	
						$current_time = time();
						$model_bio_height = str_replace("'", '&#39;', $model_bio_height);
						$model_bio_weight = str_replace("'", '&#39;', $model_bio_weight);
						$model_bio_turns_me_on = str_replace("'", '&#39;', $model_bio_turns_me_on);
						$model_bio_turns_me_on = preg_replace( "/\r|\n/", "", $model_bio_turns_me_on);
						$model_bio_turns_me_off = str_replace("'", '&#39;', $model_bio_turns_me_off);
						$model_bio_turns_me_off = preg_replace( "/\r|\n/", "", $model_bio_turns_me_off);

						$my_expertise = str_replace("'", '&#39;', $my_expertise);
						$my_expertise = preg_replace( "/\r|\n/", "", $my_expertise);
						$model_bio_willingnesses = str_replace("'", '&#39;', $model_bio_willingnesses);
						$model_bio_willingnesses = preg_replace( "/\r|\n/", "", $model_bio_willingnesses);
						$model_bio_biography = str_replace("'", '&#39;', $model_bio_biography);
						$model_bio_biography = preg_replace( "/\r|\n/", "", $model_bio_biography);
						$model_bio_content = str_replace("'", '&#39;', $model_bio_content);
						$model_bio_content = preg_replace( "/\r|\n/", "", $model_bio_content);

						if (!empty($model_bio_turns_me_on) && $model_bio_turns_me_on !== 'N/A' && substr($model_bio_turns_me_on, -1) !== '.') {
							$model_bio_turns_me_on = $model_bio_turns_me_on . '.';
						}

						if (!empty($model_bio_turns_me_off) && $model_bio_turns_me_off !== 'N/A' && substr($model_bio_turns_me_off, -1) !== '.') {
							$model_bio_turns_me_off = $model_bio_turns_me_off . '.';
						}

						if (!empty($my_expertise) && $my_expertise !== 'N/A' && substr($my_expertise, -1) !== '.') {
							$my_expertise = $my_expertise . '.';
						}

						if (!empty($model_bio_willingnesses) && $model_bio_willingnesses !== 'N/A' && substr($model_bio_willingnesses, -1) !== '.') {
							$model_bio_willingnesses = $model_bio_willingnesses . '.';
						}

						if (!empty($model_bio_biography) && $model_bio_biography !== 'N/A' && substr($model_bio_biography, -1) !== '.') {
							$model_bio_biography = $model_bio_biography . '.';
						}

						if (!empty($model_bio_content) && $model_bio_content !== 'N/A' && substr($model_bio_content, -1) !== '.') {
							$model_bio_content = $model_bio_content . '.';
						}

						$model_url_last = $model_bio_name;

						mysqli_query($maindb, "INSERT INTO cb_aggregator_content (model_name, model_category, model_orientation, model_room_url, model_thumbnail, model_img_path, model_is_online, model_last_checked, model_status, model_bio_name, model_bio_age, model_bio_gender, model_bio_country, model_bio_height, model_bio_weight, model_bio_hair, model_bio_eye, model_bio_ethnicity, model_bio_pubic, model_bio_measurements, model_bio_spoken_languages, model_bio_current_show, model_bio_num_followers, model_bio_turns_me_on, model_bio_about_my_show, model_bio_iframe_embed, model_bio_my_expertise, model_bio_willingnesses, model_bio_appearances, model_bio_content, model_bio_props, cam_site) 
						VALUES ('$model_bio_name', '$model_category', '$model_orientation', '$model_url_last', '$model_thumbnail', '$model_img_path', '1', '$current_time', '1', '$model_bio_display_name', '$model_bio_age', '$model_bio_gender', '$model_bio_country', '$model_bio_height', '$model_bio_weight', '$model_bio_hair', '$model_bio_eye',  '$model_bio_ethnicity', '$model_bio_pubic', '$model_bio_measurements', '$model_bio_spoken_languages', '$model_bio_chat_status', '$model_bio_num_followers', '$model_bio_turns_me_on', '$model_bio_turns_me_off', '$model_bio_iframe_embed', '$my_expertise', '$model_bio_willingnesses', '$model_bio_biography', '$model_bio_content', '$model_bio_props', '7')");

						$count++;
					}
				}
			}
			else {
				echo "Skipping ...\n";
			}
		}
	}

	// Delete cron file
	unlink(dirname(__FILE__) . '/cron.dat');

	echo "\nDone...\n";

	return true;
}

////////////////////////////////////////////////////////////////////////////////////
//                                (*) Run this script                             //
////////////////////////////////////////////////////////////////////////////////////

// Validate license
if(!$main_domain = cb_validate_license()){
	exit(0);
}

// Check status function
if (!check_aggregator_status('1')){
	exit(0);
}

// Start cron log
cb_start_cron('cb.xlovecam.php');

// Run the function
parse_cam_site_api();

// End cron log
cb_end_cron('cb.xlovecam.php');

exit(0);

?>