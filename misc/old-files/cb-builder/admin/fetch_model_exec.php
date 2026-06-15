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
 * @version 2.00
 * @link http://www.roboscripts.net/
 * @file available since Release 1.00
 */

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                        (1) Function to download images                         //
//                                                                                //
//                          - @param string $url                                  //
//                          - @param string $file_path                            //
//                          - @return and download image to path;                 //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function download_img($url, $file_path) {
   	$out = fopen($file_path, 'wb');
   	if ($out == FALSE){
		global $errormessage;
		global $editdata;
		$errormessage[] = 'Could not create image: ' . $file_path;
		$errflag = true;
		$editdata = $data;
		return false;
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
//                        (1) Function to download images                         //
//                                                                                //
//                          - @param string $url                                  //
//                          - @param string $file_path                            //
//                          - @return and download image to path;                 //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function convert_to_cm($inches) 
{
	return number_format((($inches * 2.54) / 100), 1, '.', '');
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                        (1) Function to download images                         //
//                                                                                //
//                          - @param string $url                                  //
//                          - @param string $file_path                            //
//                          - @return and download image to path;                 //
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
//                        (1) Function to download images                         //
//                                                                                //
//                          - @param string $url                                  //
//                          - @param string $file_path                            //
//                          - @return and download image to path;                 //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function convert_pounds_to_kilograms($pounds)
{
	$kilograms = number_format(($pounds * 0.45359237), 0);
	return $kilograms;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                      (1) Function to get online models                         //
//                                                                                //
//                          - @global variable $maindb                            //
//                          - @return true or false;                              //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_get_cam_site_model($cat_id)
{
	global $maindb;
	$array_model = array();

	// [1] -  Select script settings
	$scrtres = mysqli_query($maindb, "SELECT image_folder, enable_seo_image, seo_image_name FROM cb_script_settings WHERE entry_id='1'");
	$script_detail = mysqli_fetch_assoc($scrtres);
	$image_folder = $script_detail['image_folder'];
	$enable_seo_image = $script_detail['enable_seo_image'];
	$seo_image_name = $script_detail['seo_image_name'];

	// Mysql DB failsafe
	if (!$scrtres || !mysqli_num_rows($scrtres)) {
		global $errormessage;
		global $editdata;
		$errormessage[] = 'No script settings found';
		$errflag = true;
		$editdata = $data;
		return false;
	}

	if (substr_count($image_folder, '/') < 2) {
		global $errormessage;
		global $editdata;
		$errormessage[] = 'Wrong img path';
		$errflag = true;
		$editdata = $data;
		return false;
	}

	// [3] -  Select model array
	$cntres = mysqli_query($maindb, "SELECT model_name FROM cb_aggregator_content_sm WHERE model_status='1'");
	while ($model_detail = mysqli_fetch_array($cntres)) {
		$array_model[] = $model_detail['model_name'];
	}

	// [4] -  Select category, orientation & name
	$tweetres = mysqli_query($maindb, "SELECT model_category, model_name FROM cb_tweet_by_models WHERE entry_id='$cat_id'");
	$tweet_detail = mysqli_fetch_assoc($tweetres);
	$catres = mysqli_query($maindb, "SELECT category_slug, category_orientation FROM cb_categories WHERE entry_id='$tweet_detail[model_category]'");
	$cat_detail = mysqli_fetch_assoc($catres);
	$model_category = $cat_detail['category_slug'];
	$model_orientation = $cat_detail['category_orientation'];
	$model_name_custom = $tweet_detail['model_name'];

	// Custom query
	$data_name = '<Name>' . $model_name_custom . '</Name>';
	$curlData = '<?xml version="1.0" encoding="UTF-8"?>
	<SMLQuery>
	<Options MaxResults="500" />
	<AvailablePerformers Exact="true">
	<Include>
       <Descriptions />
       <Country/>
	<Media>staticbiopic</Media>
	</Include>
	<Constraints>
	<PublicProfile />
	<StreamType>live,offline</StreamType>
	' . $data_name . '
	</Constraints>
	</AvailablePerformers>
	</SMLQuery>';

	// API Url
	$url = 'http://affiliate.streamate.com/SMLive/SMLResult.xml';

	$curl = curl_init();
	curl_setopt ($curl, CURLOPT_URL, $url);
	curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($curl, CURLOPT_TIMEOUT, 45);
	curl_setopt($curl, CURLOPT_HTTPHEADER, array (
	'Content-Type: application/xml; charset=utf-8',
	));
	curl_setopt ($curl, CURLOPT_POST, 1);
	curl_setopt ($curl, CURLOPT_POSTFIELDS, $curlData);
	$result = curl_exec($curl);
	$info = curl_getinfo($curl, CURLINFO_HTTP_CODE);
	$code = $info;
	curl_close ($curl);

	if($code != 200){
		global $errormessage;
		global $editdata;
		$errormessage[] = 'Streamate API unreachable';
		$errflag = true;
		$editdata = $data;
		return false;
	}

	$count = 1;

	// Parse XML file
	$xml = simplexml_load_string($result);
	$data = $xml->AvailablePerformers;
	$performers = $data->Performer;

	if (isset($performers['Name'])){

		foreach($performers as $items){

			// Get model's name
			$model_bio_name = $items['Name'];

			if(!empty($model_bio_name) && !in_array($model_bio_name, $array_model)){

				$model_thumbnail = $items->Media->Pic->Full;
				$about_my_show = $items->Descriptions->About;
				$my_expertise = $items->Descriptions->Expertise;
				$turns_me_on = $items->Descriptions->TurnOns;

				// Set image name
				$model_thumbnail = "http:" . $model_thumbnail['Src'];
				$img_target = $model_thumbnail;
				$url_arr = explode ('/', $img_target);
				$ct = count($url_arr);
				$img_number = $url_arr[$ct-1];
				$time_stamp = time();

				// Generate unique image name
				if(strpos($img_number, '.')==false){
					$code_img = uniqid("$time_stamp$img_number", true);
					if($enable_seo_image == 1){
						$seo_image_name = ltrim($seo_image_name, '-');
						$seo_image_name = ltrim($seo_image_name, '_');
						$seo_image_name = ltrim($seo_image_name, '-');
						$img_name = $seo_image_name . '' . $model_bio_name . '_' . substr(md5($code_img), 0, 8);
					}
					else {
						$img_name = md5($code_img);
					}

					$img_name = $img_name . ".jpeg";
				}
				else {
					$img_name_clean = substr($img_number, 0, strpos($img_number, '.'));
					$name_div = explode('.', $img_number);
					$ct_dot = count($name_div);
					$img_type = $name_div[$ct_dot -1];
					$code_img = uniqid("$time_stamp$img_name_clean", true);
					if($enable_seo_image == 1){
						$seo_image_name = ltrim($seo_image_name, '-');
						$seo_image_name = ltrim($seo_image_name, '_');
						$seo_image_name = ltrim($seo_image_name, '-');
						$img_name = $seo_image_name . '' . $model_bio_name . '_' . substr(md5($code_img), 0, 8);
					}
					else {
						$img_name = md5($code_img);
					}

					$img_name = $img_name . "." . $img_type;
				}

				$path_img = dirname(dirname(dirname(__FILE__))) . $image_folder . $img_name;
				$model_img_path = $image_folder . $img_name;

				download_img($img_target, $path_img);

				// Validate image size
				list($width, $height) = getimagesize($path_img);

				if (file_exists($path_img) && filesize($path_img) > 0){

					if ($width == 320 && $height == 240){
						$model_status = '1';
					}
					else {
						$model_status = '0';
					}

					if ($model_orientation == 'gay'){

						// Set sexual preference
						if ($items['SexPref'] == 'bi'){
							$model_bio_preference = 'Bisexual';
						}
						else {
							$model_bio_preference = ucfirst($items['SexPref']);
						}

						// Set body hair
						if ($items['BodyHair'] == 'shavedtrimmed'){
							$model_bio_body_hair = 'Shaved Trimmed';
						}
						else if ($items['BodyHair'] == 'moderatehair'){
							$model_bio_body_hair = 'Moderate Hair';
						}
						else {
							$model_bio_body_hair = ucfirst($items['BodyHair']);
						}

						$model_bio_age = $items['Age'];
						$model_bio_gender = 'Male';
						$model_bio_country = $items['Country'];
						$model_bio_zodiac = ucfirst($items['Zodiac']);
						$model_bio_height = convert_to_feet($items['Height']) . ' (' . convert_to_cm($items['Height']) . 'm)';
						$model_bio_weight = $items['Weight'] . ' lbs' . ' (' . convert_pounds_to_kilograms($items['Weight']) . 'kg)';
						$model_bio_hair = ucfirst($items['HairColor']);
						$model_bio_eye = ucfirst($items['EyeColor']);
						$model_bio_build = ucfirst($items['Build']);
						$model_bio_ethnicity = ucfirst($items['Ethnicity']);
						$model_bio_pubic = ucfirst($items['PubicHair']);
						$model_bio_circumcised = ucfirst($items['Circumcised']);
						$model_bio_attributes =  join(',', array_map('ucfirst', explode(',', $items['Fetishes'])));

						if(empty($model_bio_name)){$model_bio_name = 'N/A';}
						if(empty($model_bio_age)){$model_bio_age = 'N/A';}
						if(empty($model_bio_gender)){$model_bio_gender = 'N/A';}
						if(empty($model_bio_preference)){$model_bio_preference = 'N/A';}
						if(empty($model_bio_country) || !preg_match('/[A-Z]/', $model_bio_country)){$model_bio_country = 'N/A';}
						if(empty($model_bio_zodiac)){$model_bio_zodiac = 'N/A';}
						if(empty($model_bio_height)){$model_bio_height = 'N/A';}
						if(empty($model_bio_weight)){$model_bio_weight = 'N/A';}
						if(empty($model_bio_hair)){$model_bio_hair = 'N/A';}
						if(empty($model_bio_eye)){$model_bio_eye = 'N/A';}
						if(empty($model_bio_build)){$model_bio_build = 'N/A';}
						if(empty($model_bio_ethnicity)){$model_bio_ethnicity = 'N/A';}
						if(empty($model_bio_pubic)){$model_bio_pubic = 'N/A';}	
						if(empty($model_bio_body_hair)){$model_bio_body_hair = 'N/A';}
						if(empty($model_bio_circumcised)){$model_bio_circumcised = 'N/A';}										
						if(empty($model_bio_attributes)){$model_bio_attributes = 'N/A';}
					}
					else {
						// Set gender
						if ($items['Gender'] == 'f'){
							$model_bio_gender = 'Female';
						}
						else if ($items['Gender'] == 'm'){
							$model_bio_gender = 'Male';
						}
						else if ($items['Gender'] == 'shm'){
							$model_bio_gender = 'Shemale';
						}
						else if ($items['Gender'] == 'tm2f' || $items['Gender'] == 'tf2m'){
							$model_bio_gender = 'Trans';
						}
	
						// Set sexual preference
						if ($items['SexPref'] == 'bi'){
							$model_bio_preference = 'Bisexual';
						}
						else {
							$model_bio_preference = ucfirst($items['SexPref']);
						}

						$model_bio_name = $items['Name'];
						$model_bio_age = $items['Age'];
						$model_bio_country = $items['Country'];
						$model_bio_zodiac = ucfirst($items['Zodiac']);
						$model_bio_height = convert_to_feet($items['Height']) . ' (' . convert_to_cm($items['Height']) . 'm)';
						$model_bio_weight = $items['Weight'] . ' lbs' . ' (' . convert_pounds_to_kilograms($items['Weight']) . 'kg)';
						$model_bio_hair = ucfirst($items['HairColor']);
						$model_bio_eye = ucfirst($items['EyeColor']);
						$model_bio_build = ucfirst($items['Build']);
						$model_bio_ethnicity = ucfirst($items['Ethnicity']);
						$model_bio_cup = strtoupper($items['CupSize']);
						$model_bio_pubic = ucfirst($items['PubicHair']);
						$model_bio_measurements = $items['Bust'] . "-" . $items['Waist'] . "-" . $items['Hips'] . '"';
						$model_bio_attributes =  join(',', array_map('ucfirst', explode(',', $items['Fetishes'])));

						if(empty($model_bio_name)){$model_bio_name = 'N/A';}
						if(empty($model_bio_age)){$model_bio_age = 'N/A';}
						if(empty($model_bio_gender)){$model_bio_gender = 'N/A';}
						if(empty($model_bio_preference)){$model_bio_preference = 'N/A';}
						if(empty($model_bio_country) || !preg_match('/[A-Z]/', $model_bio_country)){$model_bio_country = 'N/A';}
						if(empty($model_bio_zodiac)){$model_bio_zodiac = 'N/A';}
						if(empty($model_bio_height)){$model_bio_height = 'N/A';}
						if(empty($model_bio_weight)){$model_bio_weight = 'N/A';}
						if(empty($model_bio_hair)){$model_bio_hair = 'N/A';}
						if(empty($model_bio_eye)){$model_bio_eye = 'N/A';}
						if(empty($model_bio_build)){$model_bio_build = 'N/A';}
						if(empty($model_bio_ethnicity)){$model_bio_ethnicity = 'N/A';}
						if(empty($model_bio_cup)){$model_bio_cup = 'N/A';}
						if(empty($model_bio_pubic)){$model_bio_pubic = 'N/A';}										
						if(empty($model_bio_measurements)){$model_bio_measurements = 'N/A';}
						if(empty($model_bio_attributes)){$model_bio_attributes = 'N/A';}
					}

					// MYSQL INSERT	

					$current_time = time();
					$model_bio_attributes = str_replace(',', ', ', $model_bio_attributes);
					$model_bio_height = str_replace("'", '&#39;', $model_bio_height);
					$about_my_show = str_replace("'", '&#39;', $about_my_show);
					$my_expertise = str_replace("'", '&#39;', $my_expertise);
					$turns_me_on = str_replace("'", '&#39;', $turns_me_on);
					$model_url_last = 'cam/' . $model_bio_name . '/';

					mysqli_query($maindb, "INSERT INTO cb_aggregator_content (model_name, model_category, model_orientation, model_room_url, model_thumbnail, model_img_path, model_is_online, model_last_checked, model_status, model_bio_name, model_bio_age, model_bio_gender, model_bio_preference, model_bio_country, model_bio_zodiac, model_bio_height, model_bio_weight, model_bio_hair, model_bio_eye, model_bio_build, model_bio_ethnicity, model_bio_cup, model_bio_pubic, model_bio_measurements, model_bio_attributes, model_bio_body_hair, model_bio_circumcised, model_bio_about_my_show, model_bio_turns_me_on, model_bio_my_expertise) 
					VALUES ('$model_bio_name', '$model_category', '$model_orientation', '$model_url_last', '$model_thumbnail', '$model_img_path', '1', '$current_time', '$model_status', '$model_bio_name', '$model_bio_age', '$model_bio_gender', '$model_bio_preference', '$model_bio_country', '$model_bio_zodiac', '$model_bio_height', '$model_bio_weight', '$model_bio_hair', '$model_bio_eye', '$model_bio_build', '$model_bio_ethnicity', '$model_bio_cup', '$model_bio_pubic', '$model_bio_measurements', '$model_bio_attributes', '$model_bio_body_hair', '$model_bio_circumcised', '$about_my_show', '$turns_me_on', '$my_expertise')");

					$count++;
				}
			}
		}
	}

	return true;
}

?>