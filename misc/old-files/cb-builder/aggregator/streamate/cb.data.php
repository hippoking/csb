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

// Required files
require_once dirname(dirname(dirname(__FILE__))) . '/cb.init.php';
require_once WPBD_PATH . '/includes/admin_functions.php';
require_once WPBD_PATH . '/aggregator/streamate/cb.config.php';
require_once WPBD_PATH . '/aggregator/streamate/cb.merge.php';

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
		cb_write_errors('Could not create image', 'cb.streamate.php');

		// End cron log
		cb_end_cron('cb.streamate.php');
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

		if (file_exists($path_img) && $width == 320 && $height == 240 && $image_size > 0){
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

function target_custom_api($type)
{
	switch($type){

	// Straight
	case 'asian-girls':
		$data = '<Ethnicity>asian</Ethnicity>
              <Gender>f,ff</Gender>';
		$orientation = 'straight';
		break;

	case 'anal-sex':
		$data = '<Fetishes>anal</Fetishes>
              <Gender>f,ff</Gender>';
		$orientation = 'straight';
		break;

	case 'babes':
		$data = '<Age Min="21" Max="35" />
              <Weight Min="70" Max="120" />
              <Gender>f,ff</Gender>';
		$orientation = 'straight';
		break;

	case 'bbw':
		$data = '<Build>bbw</Build>
              <Gender>f,ff</Gender>';
		$orientation = 'straight';
		break;

	case 'big-tits':
		$data = '<CupSize>e,f,g</CupSize>
              <Gender>f,ff</Gender>';
		$orientation = 'straight';
		break;

	case 'blonde-girls':
		$data = '<HairColor>blond</HairColor>
              <Gender>f,ff</Gender>';
		$orientation = 'straight';
		break;

	case 'bondage':
		$data = '<Fetishes>bdsm,dominant,femdom</Fetishes>
              <Gender>f,ff</Gender>';
		$orientation = 'straight';
		break;

	case 'brunette-girls':
		$data = '<HairColor>brown</HairColor>
              <Gender>f,ff</Gender>';
		$orientation = 'straight';
		break;

	case 'co-eds':
		$data = '<Age Min="21" Max="30" />
              <Weight Min="70" Max="120" />
              <Gender>f,ff</Gender>';
		$orientation = 'straight';
		break;

	case 'straight-couples':
		$data = '<Gender>mf</Gender>';
		$orientation = 'straight';
		break;

	case 'curvy':
		$data = '<Build>curvaceous</Build>
              <Gender>f,ff</Gender>';
		$orientation = 'straight';
		break;

	case 'ebony-girls':
		$data = '<Ethnicity>ebony</Ethnicity>
              <Gender>f,ff</Gender>';
		$orientation = 'straight';
		break;

	case 'feet-fetish':
		$data = '<Fetishes>feet</Fetishes>
              <Gender>f,ff</Gender>';
		$orientation = 'straight';
		break;

	case 'granny':
		$data = '<Age Min="51" />
              <Gender>f,ff</Gender>';
		$orientation = 'straight';
		break;

	case 'group-sex':
		$data = '<Gender>g</Gender>';
		$orientation = 'straight';
		break;

	case 'hairy-girls':
		$data = '<PubicHair>hairy</PubicHair>
              <Gender>f,ff</Gender>';
		$orientation = 'straight';
		break;

	case 'housewives':
		$data = '<Theme>housewives</Theme>
              <Gender>f,ff</Gender>';
		$orientation = 'straight';
		break;

	case 'huge-tits':
		$data = '<CupSize>h,i,j,k+</CupSize>
              <Gender>f,ff</Gender>';
		$orientation = 'straight';
		break;

	case 'latin-girls':
		$data = '<Ethnicity>hispanic</Ethnicity>
              <Gender>f,ff</Gender>';
		$orientation = 'straight';
		break;

	case 'leather':
		$data = '<Fetishes>leather</Fetishes>
              <Gender>f,ff</Gender>';
		$orientation = 'straight';
		break;

	case 'lesbian-couples':
		$data = '<Gender>ff</Gender>';
		$orientation = 'straight';
		break;

	case 'mature-women':
		$data = '<Age Min="30" Max="50" />
              <Gender>f,ff</Gender>';
		$orientation = 'straight';
		break;

	case 'medium-tits':
		$data = '<CupSize>c,d</CupSize>
              <Gender>f,ff</Gender>';
		$orientation = 'straight';
		break;

	case 'muscle-girls':
		$data = '<Build>muscular</Build>
              <Gender>f,ff</Gender>';
		$orientation = 'straight';
		break;

	case 'girlfriends':
		$data = '<Theme>nonnude</Theme>
              <Gender>f,ff</Gender>';
		$orientation = 'straight';
		break;

	case 'petite-girls':
		$data = '<Build>petite</Build>
              <Gender>f,ff</Gender>';
		$orientation = 'straight';
		break;

	case 'pornstars':
		$data = '<Theme>pornstar</Theme>
              <Gender>f,ff</Gender>';
		$orientation = 'straight';
		break;

	case 'pregnant-women':
		$data = '<Theme>pregnancy</Theme>
              <Gender>f,ff</Gender>';
		$orientation = 'straight';
		break;

	case 'redhead-girls':
		$data = '<HairColor>red</HairColor>
              <Gender>f,ff</Gender>';
		$orientation = 'straight';
		break;

	case 'shaved':
		$data = '<PubicHair>bald</PubicHair>
              <Gender>f,ff</Gender>';
		$orientation = 'straight';
		break;

	case 'small-tits':
		$data = '<CupSize>a,b</CupSize>
              <Gender>f,ff</Gender>';
		$orientation = 'straight';
		break;

	case 'smoking-cigars':
		$data = '<Fetishes>smoking</Fetishes>
              <Gender>f,ff</Gender>';
		$orientation = 'straight';
		break;

	case 'teen-girls':
		$data = '<Age Min="18" Max="21" />
              <Weight Min="70" Max="120" />
              <Gender>f,ff</Gender>';
		$orientation = 'straight';
		break;

	case 'girls-with-toys':
		$data = '<Theme>toys</Theme>
              <Gender>f,ff</Gender>';
		$orientation = 'straight';
		break;

	case 'trannys':
		$data = '<Gender>tm2f,tf2m</Gender>';
		$orientation = 'shemale';
		break;

	case 'shemales':
		$data = '<Gender>shm</Gender>';
		$orientation = 'shemale';
		break;

	case 'trimmed':
		$data = '<PubicHair>trimmed</PubicHair>
              <Gender>f,ff</Gender>';
		$orientation = 'straight';
		break;

	case 'white-girls':
		$data = '<Ethnicity>caucasian</Ethnicity>
              <Gender>f,ff</Gender>';
		$orientation = 'straight';
		break;

	// Gay
	case 'alternative':
		$data = '<Theme>alternative</Theme>
              <Gender>m</Gender>';
		$orientation = 'gay';
		break;

	case 'anal-guys':
		$data = '<Fetishes>anal</Fetishes>
              <Gender>m</Gender>';
		$orientation = 'gay';
		break;

	case 'asian-guys':
		$data = '<Ethnicity>asian</Ethnicity>
              <Gender>m</Gender>';
		$orientation = 'gay';
		break;

	case 'athletic-guys':
		$data = '<Build>athletic</Build>
              <Gender>m</Gender>';
		$orientation = 'gay';
		break;

	case 'BDSM-guys':
		$data = '<Fetishes>bdsm,dominant,femdom</Fetishes>
              <Gender>m</Gender>';
		$orientation = 'gay';
		break;

	case 'bears':
		$data = '<Theme>bears</Theme>
              <Gender>m</Gender>';
		$orientation = 'gay';
		break;

	case 'bigcock':
		$data = '<CockSize>big,whoa</CockSize>
              <Gender>m</Gender>';
		$orientation = 'gay';
		break;

	case 'bi-guys':
		$data = '<SexPref>bi</SexPref>
              <Gender>m</Gender>';
		$orientation = 'gay';
		break;

	case 'black-guys':
		$data = '<Ethnicity>ebony</Ethnicity>
              <Gender>m</Gender>';
		$orientation = 'gay';
		break;

	case 'daddy':
		$data = '<Theme>daddy</Theme>
              <Gender>m</Gender>';
		$orientation = 'gay';
		break;

	case 'frat-boys':
		$data = '<Age Min="18" Max="30" />
              <Gender>m</Gender>';
		$orientation = 'gay';
		break;

	case 'gay':
		$data = '<SexPref>gay</SexPref>
              <Gender>m</Gender>';
		$orientation = 'gay';
		break;

	case 'gay-couples':
		$data = '<Gender>mm</Gender>';
		$orientation = 'gay';
		break;

	case 'guy-friends':
		$data = '<Theme>nonnude</Theme>
              <Gender>m</Gender>';
		$orientation = 'gay';
		break;

	case 'guynextdoor':
		$data = '<Theme>guynextdoor</Theme>
              <Gender>m</Gender>';
		$orientation = 'gay';
		break;

	case 'latino':
		$data = '<Ethnicity>hispanic</Ethnicity>
              <Gender>m</Gender>';
		$orientation = 'gay';
		break;

	case 'mature':
		$data = '<Age Min="30" Max="50" />
              <Gender>m</Gender>';
		$orientation = 'gay';
		break;

	case 'muscle-men':
		$data = '<Build>muscular</Build>
              <Gender>m</Gender>';
		$orientation = 'gay';
		break;

	case 'straight-guys':
		$data = '<SexPref>straight</SexPref>
              <Gender>m</Gender>';
		$orientation = 'gay';
		break;

	case 'uncut':
		$data = '<Circumcised>uncut</Circumcised>
              <Gender>m</Gender>';
		$orientation = 'gay';
		break;
	}

	return array ('data' => $data, 'orientation' => $orientation);
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_parse_xml_streamate($content)
{
	$data = array();
	$target = explode(',', $categories);
	$target = array_filter($target);

	if (!empty($content)){
		foreach($content as $items){
			if(isset($items['Fetishes'])){
				$tags = explode(',', $items['Fetishes']);
				foreach($tags as $tag){
					$data[] = $tag;
				}
			}
		}
	}

	$tag_lists = array_unique($data);
	sort($tag_lists);

	return $tag_lists;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_write_to_toplist($data)
{
	if (!empty($data)) {
		$fh = fopen(dirname(dirname(dirname(__FILE__))) . '/data/tag.html', w);
		if(flock($fh, LOCK_EX)) {
			fwrite($fh, $data);
    			flock($fh, LOCK_UN); 
		} 
		fclose($fh);
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_create_tag_page($data, $url, $follow)
{
	// Set up arrays
	$cb_tags = array();

	// Parse xml files
	$cb_tags = cb_parse_xml_streamate($data);

	$items = 4;

	if ($follow == 1){
		$following = '';
	}
	else {
		$following = ' rel="nofollow"';
	}

	if (count($cb_tags) > 0) {

		$i = 0;

		foreach($cb_tags as $tag){

			$tag_url = null;
			$tag_url = str_replace(' ', '-', $tag);

           		if ($i==0) {
				$out .= "<div class=\"row\">\n";
			}

			$out .= "<div class=\"col-xs-6 col-sm-6 col-md-3 col-lg-3\"><li id=\"tags-link\"><a" . $following . " href=\"$url/tag/" . $tag_url . "/\" target=\"_self\"><span>" . $tag . "</span></a></li></div>\n"; 


           		$i++;

           		if ($i == $items) {
                              $out .= "</div>\n";
                              $i = 0;
			}
 		}

 		if ($i > 0) {

			for (;$i < $items; $i++) {
				$out .= "<div class=\"col-xs-6 col-sm-6 col-md-3 col-lg-3\"></div>\n"; 

                  	}
              }
	} 

	$out .= "</div>\n";
	$out .= "</div>\n";

	// Write to toplist file
	cb_write_to_toplist($out);

	return true;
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

	// [1] -  Select script settings
	$scrtres = mysqli_query($maindb, "SELECT image_folder, download_image, update_data, enable_seo_image, seo_image_name, current_url, sub_directory_folder, enable_tag_page FROM cb_script_settings WHERE entry_id='1'");
	$script_detail = mysqli_fetch_assoc($scrtres);
	$image_folder = $script_detail['image_folder'];
	$download_image = $script_detail['download_image'];
	$update_data = $script_detail['update_data'];
	$enable_seo_image = $script_detail['enable_seo_image'];
	$seo_image_name = $script_detail['seo_image_name'];
	$current_url = $script_detail['current_url'];
	$sub_directory_folder = $script_detail['sub_directory_folder'];
	$enable_tag_page = $script_detail['enable_tag_page'];

	// Mysql DB failsafe
	if (!$scrtres || !mysqli_num_rows($scrtres)) {
		echo "No script settings found\n";
		cb_write_errors('No script settings found', 'cb.streamate.php');

		// Delete cron file
		unlink(dirname(__FILE__) . '/cron.dat');

		return false;
	}

	if (substr_count($image_folder, '/') < 2) {
		echo "Wrong img path\n";
		cb_write_errors('Wrong img path', 'cb.streamate.php');

		// Delete cron file
		unlink(dirname(__FILE__) . '/cron.dat');

		return false;
	}

	// [2] -  Select model array
	$cntres = mysqli_query($maindb, "SELECT model_name FROM cb_aggregator_content WHERE model_status='1' AND cam_site='5'");
	while ($model_detail = mysqli_fetch_array($cntres)) {
		$array_model[] = $model_detail['model_name'];
	}

	// [3] -  Select rejected model array
	$rjtres = mysqli_query($maindb, "SELECT model_name FROM cb_rejected_models");
	while ($rejected_detail = mysqli_fetch_array($rjtres)) {
		$array_rejected[] = $rejected_detail['model_name'];
	}

	// [4] -  Select cat targeting
	$catres = mysqli_query($maindb, "SELECT targeting_category FROM cb_category_targeting");
	while ($cat_detail = mysqli_fetch_array($catres)) {
		$array_catego[] = $cat_detail['targeting_category'];
	}

	// Merge files
	if(!cb_merge_streamate_xml($is_multi)){

		// Delete cron file
		unlink(dirname(__FILE__) . '/cron.dat');

		return false;
	}

	// Add models from XML
	parse_cam_site_xml($script_detail, $array_model, $array_rejected);

	// Validate cat targeting
	if (count($array_catego) > 0) {

		// Random select
		$rand_keys = array_rand($array_catego, 1);
		$model_category = $array_catego[$rand_keys];
	}
	else {
		// Random select
		$random_query = array('asian-girls', 'anal-sex', 'babes', 'bbw', 'big-tits', 'blonde-girls', 'bondage', 'brunette-girls', 'co-eds', 
		'straight-couples', 'curvy', 'ebony-girls', 'feet-fetish', 'granny', 'group-sex', 'hairy-girls', 'housewives', 
		'huge-tits', 'latin-girls', 'leather', 'lesbian-couples', 'mature-women', 'medium-tits', 'muscle-girls', 
		'girlfriends', 'petite-girls', 'pornstars', 'pregnant-women', 'redhead-girls', 'shaved', 'small-tits', 
		'smoking-cigars', 'teen-girls', 'girls-with-toys', 'trannys', 'shemales', 'trimmed', 'white-girls', 
		'alternative', 'anal-guys', 'asian-guys', 'athletic-guys', 'BDSM-guys', 'bears', 'bigcock', 'bi-guys', 
		'black-guys', 'gay-couples', 'daddy', 'frat-boys', 'gay', 'guynextdoor', 'latino', 'mature', 'muscle-men', 
		'guy-friends', 'straight-guys', 'uncut');

		$rand_keys = array_rand($random_query, 1);
		$model_category = $random_query[$rand_keys];
	}

	// Get query & orientation
	$values = target_custom_api($model_category);

	echo "\n=================================\n";
	echo "Fetching: $model_category \n";
	echo "=================================\n";

	// Custom query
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
	' . $values['data'] . '
	</Constraints>
	</AvailablePerformers>
	</SMLQuery>';

	// API Url
	$url = 'http://affiliate.streamate.com/SMLive/SMLResult.xml';

	$curl = curl_init();
	curl_setopt($curl, CURLOPT_URL, $url);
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
		echo "Streamate API unreachable\n";
		cb_write_messages('Streamate API unreachable', 'cb.streamate.php');

		// Delete cron file
		unlink(dirname(__FILE__) . '/cron.dat');

     		return false;
	}

	$count = 1;

	// Parse XML file
	$xml = simplexml_load_string($result);
	$data = $xml->AvailablePerformers;
	$performers = $data->Performer;

	if (isset($performers['Name'])){

		// Create tag page
		if ($enable_tag_page == 1){

			// [7] -  Select theme settings
			$thmres = mysqli_query($maindb, "SELECT robots_follow_tag_page FROM cb_theme WHERE entry_id='1'");
			$theme_detail = mysqli_fetch_assoc($thmres);
			$robots_follow_tag_page = $theme_detail['robots_follow_tag_page'];

			// Mysql DB failsafe
			if (!$thmres || !mysqli_num_rows($thmres) || !is_numeric($robots_follow_tag_page)) {
				echo "No theme settings found\n";
				cb_write_errors('No theme settings found', 'cb.streamate.php');
				return false;
			}

			$site_url = $current_url . $sub_directory_folder;
			cb_create_tag_page($performers, $site_url, $robots_follow_tag_page);
		}

		foreach($performers as $items){

			// Get model's name
			$model_bio_name = $items['Name'];

			if(!empty($model_bio_name) && !in_array($model_bio_name, $array_model) && !in_array($model_bio_name, $array_rejected)){

				// Set image name
				$model_thumbnail = $items->Media->Pic->Full;
				$model_thumbnail = $model_thumbnail['Src'];

				if ($download_image == 1){

					$img_target = "http:" . $model_thumbnail;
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

					$path_img = dirname(dirname(dirname(dirname(__FILE__)))) . $image_folder . $img_name;
					$model_img_path = $image_folder . $img_name;
				}

				if (!empty($model_bio_name) && ((count($array_catego) > 0 && in_array($model_category, $array_catego)) || (count($array_catego) < 1))){

					// Check if download image and if successful
					if (cb_download_images($img_target, $path_img, $download_image)){

						// Set content
						$about_my_show = $items->Descriptions->About;
						$my_expertise = $items->Descriptions->Expertise;
						$turns_me_on = $items->Descriptions->TurnOns;

						if ($values['orientation'] == 'gay'){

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

							// Set tags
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

							if (DEBUG){

								echo "\n[{$count}] - " . $model_thumbnail . "\n";
								echo "[{$count}] - " . $model_bio_name . "\n";
								echo "[{$count}] - " . $model_bio_age . "\n";
								echo "[{$count}] - " . $model_bio_gender . "\n";
								echo "[{$count}] - " . $model_bio_preference . "\n";
								echo "[{$count}] - " . $model_bio_country . "\n";
								echo "[{$count}] - " . $model_bio_zodiac . "\n";
								echo "[{$count}] - " . $model_bio_height . "\n";
								echo "[{$count}] - " . $model_bio_weight . "\n";
								echo "[{$count}] - " . $model_bio_hair . "\n";
								echo "[{$count}] - " . $model_bio_eye . "\n";
								echo "[{$count}] - " . $model_bio_build . "\n";
								echo "[{$count}] - " . $model_bio_ethnicity . "\n";
								echo "[{$count}] - " . $model_bio_pubic . "\n";
								echo "[{$count}] - " . $model_bio_body_hair . "\n";
								echo "[{$count}] - " . $model_bio_circumcised . "\n";
								echo "[{$count}] - " . $model_bio_attributes . "\n";
								echo "[{$count}] - " . $model_category . "\n";	
								echo "[{$count}] - " . $values['orientation'] . "\n\n";	
							}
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

							// Set tags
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

							if (DEBUG){

								echo "\n[{$count}] - " . $model_thumbnail . "\n";
								echo "[{$count}] - " . $model_bio_name . "\n";
								echo "[{$count}] - " . $model_bio_age . "\n";
								echo "[{$count}] - " . $model_bio_gender . "\n";
								echo "[{$count}] - " . $model_bio_preference . "\n";
								echo "[{$count}] - " . $model_bio_country . "\n";
								echo "[{$count}] - " . $model_bio_zodiac . "\n";
								echo "[{$count}] - " . $model_bio_height . "\n";
								echo "[{$count}] - " . $model_bio_weight . "\n";
								echo "[{$count}] - " . $model_bio_hair . "\n";
								echo "[{$count}] - " . $model_bio_eye . "\n";
								echo "[{$count}] - " . $model_bio_build . "\n";
								echo "[{$count}] - " . $model_bio_ethnicity . "\n";
								echo "[{$count}] - " . $model_bio_cup . "\n";
								echo "[{$count}] - " . $model_bio_pubic . "\n";
								echo "[{$count}] - " . $model_bio_measurements . "\n";
								echo "[{$count}] - " . $model_bio_attributes . "\n";
								echo "[{$count}] - " . $model_category . "\n";	
								echo "[{$count}] - " . $values['orientation'] . "\n\n";	
							}
						}

						// MYSQL INSERT	
						$current_time = time();
						$model_bio_attributes = str_replace(',', ', ', $model_bio_attributes);
						$model_bio_height = str_replace("'", '&#39;', $model_bio_height);

						$about_my_show = str_replace("'", '&#39;', $about_my_show);
						$my_expertise = str_replace("'", '&#39;', $my_expertise);
						$turns_me_on = str_replace("'", '&#39;', $turns_me_on);

						if (!empty($about_my_show) && $about_my_show !== 'N/A' && substr($about_my_show, -1) !== '.') {
							$about_my_show = $about_my_show . '.';
						}

						if (!empty($my_expertise) && $my_expertise !== 'N/A' && substr($my_expertise, -1) !== '.') {
							$my_expertise = $my_expertise . '.';
						}

						if (!empty($turns_me_on) && $turns_me_on !== 'N/A' && substr($turns_me_on, -1) !== '.') {
							$turns_me_on = $turns_me_on . '.';
						}

						$model_url_last = 'cam/' . $model_bio_name . '/';

						mysqli_query($maindb, "INSERT INTO cb_aggregator_content (model_name, model_category, model_orientation, model_room_url, model_thumbnail, model_img_path, model_is_online, model_last_checked, model_status, model_bio_name, model_bio_age, model_bio_gender, model_bio_preference, model_bio_country, model_bio_zodiac, model_bio_height, model_bio_weight, model_bio_hair, model_bio_eye, model_bio_build, model_bio_ethnicity, model_bio_cup, model_bio_pubic, model_bio_measurements, model_bio_attributes, model_bio_body_hair, model_bio_circumcised, model_bio_about_my_show, model_bio_turns_me_on, model_bio_my_expertise, cam_site) 
						VALUES ('$model_bio_name', '$model_category', '$values[orientation]', '$model_url_last', '$model_thumbnail', '$model_img_path', '1', '$current_time', '1', '$model_bio_name', '$model_bio_age', '$model_bio_gender', '$model_bio_preference', '$model_bio_country', '$model_bio_zodiac', '$model_bio_height', '$model_bio_weight', '$model_bio_hair', '$model_bio_eye', '$model_bio_build', '$model_bio_ethnicity', '$model_bio_cup', '$model_bio_pubic', '$model_bio_measurements', '$model_bio_attributes', '$model_bio_body_hair', '$model_bio_circumcised', '$about_my_show', '$turns_me_on', '$my_expertise', '5')");

						$count++;
					}
				}
			}
			else {
				if ($update_data == 1 && !empty($model_bio_name) && !in_array($model_bio_name, $array_rejected)){

					if ($values['orientation'] == 'gay'){

						// Set tags
						$model_bio_age = $items['Age'];
						$model_bio_gender = 'Male';
						$model_bio_hair = ucfirst($items['HairColor']);
						$model_bio_build = ucfirst($items['Build']);
						$model_bio_weight = $items['Weight'] . ' lbs' . ' (' . convert_pounds_to_kilograms($items['Weight']) . 'kg)';
						$model_bio_circumcised = ucfirst($items['Circumcised']);

						if(empty($model_bio_age)){$model_bio_age = 'N/A';}
						if(empty($model_bio_gender)){$model_bio_gender = 'N/A';}
						if(empty($model_bio_hair)){$model_bio_hair = 'N/A';}
						if(empty($model_bio_build)){$model_bio_build = 'N/A';}
						if(empty($model_bio_weight)){$model_bio_weight = 'N/A';}
						if(empty($model_bio_circumcised)){$model_bio_circumcised = 'N/A';}	

						if (DEBUG){									

							echo "\n[{$count}] - UPDATING MODEL DATA\n";
							echo "[{$count}] - " . $model_bio_name . "\n";
							echo "[{$count}] - " . $model_bio_age . "\n";
							echo "[{$count}] - " . $model_bio_gender . "\n";
							echo "[{$count}] - " . $model_bio_weight . "\n";
							echo "[{$count}] - " . $model_bio_hair . "\n";
							echo "[{$count}] - " . $model_bio_build . "\n";
							echo "[{$count}] - " . $model_bio_circumcised . "\n";
							echo "[{$count}] - " . $values['orientation'] . "\n\n";	
						}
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

						// Set tags
						$model_bio_age = $items['Age'];
						$model_bio_hair = ucfirst($items['HairColor']);
						$model_bio_build = ucfirst($items['Build']);
						$model_bio_weight = $items['Weight'] . ' lbs' . ' (' . convert_pounds_to_kilograms($items['Weight']) . 'kg)';
						$model_bio_cup = strtoupper($items['CupSize']);

						if(empty($model_bio_age)){$model_bio_age = 'N/A';}
						if(empty($model_bio_gender)){$model_bio_gender = 'N/A';}
						if(empty($model_bio_hair)){$model_bio_hair = 'N/A';}
						if(empty($model_bio_build)){$model_bio_build = 'N/A';}
						if(empty($model_bio_weight)){$model_bio_weight = 'N/A';}
						if(empty($model_bio_cup)){$model_bio_cup = 'N/A';}

						if (DEBUG){										

							echo "\n[{$count}] - UPDATING MODEL DATA\n";
							echo "[{$count}] - " . $model_bio_name . "\n";
							echo "[{$count}] - " . $model_bio_age . "\n";
							echo "[{$count}] - " . $model_bio_gender . "\n";
							echo "[{$count}] - " . $model_bio_weight . "\n";
							echo "[{$count}] - " . $model_bio_hair . "\n";
							echo "[{$count}] - " . $model_bio_build . "\n";
							echo "[{$count}] - " . $model_bio_cup . "\n";
							echo "[{$count}] - " . $values['orientation'] . "\n\n";
						}	
					}

					// MYSQL UPDATE	
					$current_time = time();

					mysqli_query($maindb, "UPDATE cb_aggregator_content SET model_category='$model_category', model_orientation='$values[orientation]', model_last_checked='$current_time', model_bio_age='$model_bio_age', model_bio_gender='$model_bio_gender', model_bio_weight='$model_bio_weight', model_bio_hair='$model_bio_hair', model_bio_build='$model_bio_build', model_bio_cup='$model_bio_cup', model_bio_circumcised='$model_bio_circumcised' WHERE model_name='$model_bio_name' AND cam_site='5'");

					$count++;
				}
				else {

					// MYSQL UPDATE	
					$current_time = time();

					mysqli_query($maindb, "UPDATE cb_aggregator_content SET model_category='$model_category', model_orientation='$values[orientation]', model_last_checked='$current_time' WHERE model_name='$model_bio_name' AND cam_site='5'");


					echo "Updating ...\n";
				}
			}
		}
	}

	// Delete cron file
	unlink(dirname(__FILE__) . '/cron.dat');

	echo "\nDone...\n";

	return true;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function parse_cam_site_xml($script_detail, $array_model, $array_rejected)
{
	global $maindb;

	// [1] -  Select script settings
	$image_folder = $script_detail['image_folder'];
	$download_image = $script_detail['download_image'];
	$update_data = $script_detail['update_data'];
	$enable_seo_image = $script_detail['enable_seo_image'];
	$seo_image_name = $script_detail['seo_image_name'];

	$count = 1;

	// Save file
	$path_to_file = dirname(dirname(dirname(__FILE__))) . '/data/online.xml';
	$result = file_get_contents($path_to_file);

	// Parse XML file
	$xml = simplexml_load_string($result);
	$data = $xml->AvailablePerformers;
	$performers = $data->Performer;

	if (isset($performers['Name'])){

		foreach($performers as $items){

			// Get model's name
			$model_bio_name = $items['Name'];

			if(!empty($model_bio_name) && !in_array($model_bio_name, $array_model) && !in_array($model_bio_name, $array_rejected)){

				// Set image name
				$model_thumbnail = $items->Media->Pic->Full;
				$model_thumbnail = $model_thumbnail['Src'];

				if ($download_image == 1){

					$img_target = "http:" . $model_thumbnail;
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

					$path_img = dirname(dirname(dirname(dirname(__FILE__)))) . $image_folder . $img_name;
					$model_img_path = $image_folder . $img_name;
				}

				if (!empty($model_bio_name)){

					// Check if download image and if successful
					if (cb_download_images($img_target, $path_img, $download_image)){

						// Set content
						$about_my_show = $items->Descriptions->About;
						$my_expertise = $items->Descriptions->Expertise;
						$turns_me_on = $items->Descriptions->TurnOns;

						// Set gender
						if ($items['Gender'] == 'f' || $items['Gender'] == 'ff'){
							$model_orientation = 'straight';
						}
						else if ($items['Gender'] == 'shm' || $items['Gender'] == 'tm2f' || $items['Gender'] == 'tf2m'){
							$model_orientation = 'shemale';
						}
						else if ($items['Gender'] == 'm'){
							$model_orientation = 'gay';
						}
						else {
							$model_orientation = 'straight';
						}

						// Set category
						$model_category = cb_convert_to_categories($model_orientation, $items);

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

							// Set tags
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

							if (DEBUG){

								echo "\n[{$count}] - " . $model_thumbnail . "\n";
								echo "[{$count}] - " . $model_bio_name . "\n";
								echo "[{$count}] - " . $model_bio_age . "\n";
								echo "[{$count}] - " . $model_bio_gender . "\n";
								echo "[{$count}] - " . $model_bio_preference . "\n";
								echo "[{$count}] - " . $model_bio_country . "\n";
								echo "[{$count}] - " . $model_bio_zodiac . "\n";
								echo "[{$count}] - " . $model_bio_height . "\n";
								echo "[{$count}] - " . $model_bio_weight . "\n";
								echo "[{$count}] - " . $model_bio_hair . "\n";
								echo "[{$count}] - " . $model_bio_eye . "\n";
								echo "[{$count}] - " . $model_bio_build . "\n";
								echo "[{$count}] - " . $model_bio_ethnicity . "\n";
								echo "[{$count}] - " . $model_bio_pubic . "\n";
								echo "[{$count}] - " . $model_bio_body_hair . "\n";
								echo "[{$count}] - " . $model_bio_circumcised . "\n";
								echo "[{$count}] - " . $model_bio_attributes . "\n";
								echo "[{$count}] - " . $model_category . "\n";	
								echo "[{$count}] - " . $model_orientation . "\n\n";	
							}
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

							// Set tags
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

							if (DEBUG){

								echo "\n[{$count}] - " . $model_thumbnail . "\n";
								echo "[{$count}] - " . $model_bio_name . "\n";
								echo "[{$count}] - " . $model_bio_age . "\n";
								echo "[{$count}] - " . $model_bio_gender . "\n";
								echo "[{$count}] - " . $model_bio_preference . "\n";
								echo "[{$count}] - " . $model_bio_country . "\n";
								echo "[{$count}] - " . $model_bio_zodiac . "\n";
								echo "[{$count}] - " . $model_bio_height . "\n";
								echo "[{$count}] - " . $model_bio_weight . "\n";
								echo "[{$count}] - " . $model_bio_hair . "\n";
								echo "[{$count}] - " . $model_bio_eye . "\n";
								echo "[{$count}] - " . $model_bio_build . "\n";
								echo "[{$count}] - " . $model_bio_ethnicity . "\n";
								echo "[{$count}] - " . $model_bio_cup . "\n";
								echo "[{$count}] - " . $model_bio_pubic . "\n";
								echo "[{$count}] - " . $model_bio_measurements . "\n";
								echo "[{$count}] - " . $model_bio_attributes . "\n";
								echo "[{$count}] - " . $model_category . "\n";	
								echo "[{$count}] - " . $model_orientation . "\n\n";	
							}
						}

						// MYSQL INSERT	
						$current_time = time();
						$model_bio_attributes = str_replace(',', ', ', $model_bio_attributes);
						$model_bio_height = str_replace("'", '&#39;', $model_bio_height);

						$about_my_show = str_replace("'", '&#39;', $about_my_show);
						$my_expertise = str_replace("'", '&#39;', $my_expertise);
						$turns_me_on = str_replace("'", '&#39;', $turns_me_on);

						if (!empty($about_my_show) && $about_my_show !== 'N/A' && substr($about_my_show, -1) !== '.') {
							$about_my_show = $about_my_show . '.';
						}

						if (!empty($my_expertise) && $my_expertise !== 'N/A' && substr($my_expertise, -1) !== '.') {
							$my_expertise = $my_expertise . '.';
						}

						if (!empty($turns_me_on) && $turns_me_on !== 'N/A' && substr($turns_me_on, -1) !== '.') {
							$turns_me_on = $turns_me_on . '.';
						}

						$model_url_last = 'cam/' . $model_bio_name . '/';

						if (!empty($model_category) && !empty($model_orientation)){

							mysqli_query($maindb, "INSERT INTO cb_aggregator_content (model_name, model_category, model_orientation, model_room_url, model_thumbnail, model_img_path, model_is_online, model_last_checked, model_status, model_bio_name, model_bio_age, model_bio_gender, model_bio_preference, model_bio_country, model_bio_zodiac, model_bio_height, model_bio_weight, model_bio_hair, model_bio_eye, model_bio_build, model_bio_ethnicity, model_bio_cup, model_bio_pubic, model_bio_measurements, model_bio_attributes, model_bio_body_hair, model_bio_circumcised, model_bio_about_my_show, model_bio_turns_me_on, model_bio_my_expertise, cam_site) 
							VALUES ('$model_bio_name', '$model_category', '$model_orientation', '$model_url_last', '$model_thumbnail', '$model_img_path', '1', '$current_time', '1', '$model_bio_name', '$model_bio_age', '$model_bio_gender', '$model_bio_preference', '$model_bio_country', '$model_bio_zodiac', '$model_bio_height', '$model_bio_weight', '$model_bio_hair', '$model_bio_eye', '$model_bio_build', '$model_bio_ethnicity', '$model_bio_cup', '$model_bio_pubic', '$model_bio_measurements', '$model_bio_attributes', '$model_bio_body_hair', '$model_bio_circumcised', '$about_my_show', '$turns_me_on', '$my_expertise', '5')");
						}

						$count++;
					}
				}
			}
		}
	}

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
cb_start_cron('cb.streamate.php');

// Run the function
parse_cam_site_api();

// End cron log
cb_end_cron('cb.streamate.php');

exit(0);

?>