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
require_once WPBD_PATH . '/aggregator/livesexasian/cb.config.php';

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

function cb_fetch_images($url, $file_path) 
{
   	$out = fopen($file_path, 'wb');
   	if ($out == FALSE){

		echo "Could not create image\n";
		cb_write_errors('Could not create image', 'cb.livesexasian.php');

		// End cron log
		cb_end_cron('cb.livesexasian.php');

		// Delete cron file
		unlink(dirname(__FILE__) . '/cron.dat');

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

		if (file_exists($path_img) && $width == '320' && $height == '240' && $image_size > 100){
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

function country_code_to_country($code)
{
    $country = '';
    if( $code == 'AF' ) $country = 'Afghanistan';
    if( $code == 'AX' ) $country = 'Aland Islands';
    if( $code == 'AL' ) $country = 'Albania';
    if( $code == 'DZ' ) $country = 'Algeria';
    if( $code == 'AS' ) $country = 'American Samoa';
    if( $code == 'AD' ) $country = 'Andorra';
    if( $code == 'AO' ) $country = 'Angola';
    if( $code == 'AI' ) $country = 'Anguilla';
    if( $code == 'AQ' ) $country = 'Antarctica';
    if( $code == 'AG' ) $country = 'Antigua and Barbuda';
    if( $code == 'AR' ) $country = 'Argentina';
    if( $code == 'AM' ) $country = 'Armenia';
    if( $code == 'AW' ) $country = 'Aruba';
    if( $code == 'AU' ) $country = 'Australia';
    if( $code == 'AT' ) $country = 'Austria';
    if( $code == 'AZ' ) $country = 'Azerbaijan';
    if( $code == 'BS' ) $country = 'Bahamas the';
    if( $code == 'BH' ) $country = 'Bahrain';
    if( $code == 'BD' ) $country = 'Bangladesh';
    if( $code == 'BB' ) $country = 'Barbados';
    if( $code == 'BY' ) $country = 'Belarus';
    if( $code == 'BE' ) $country = 'Belgium';
    if( $code == 'BZ' ) $country = 'Belize';
    if( $code == 'BJ' ) $country = 'Benin';
    if( $code == 'BM' ) $country = 'Bermuda';
    if( $code == 'BT' ) $country = 'Bhutan';
    if( $code == 'BO' ) $country = 'Bolivia';
    if( $code == 'BA' ) $country = 'Bosnia and Herzegovina';
    if( $code == 'BW' ) $country = 'Botswana';
    if( $code == 'BV' ) $country = 'Bouvet Island';
    if( $code == 'BR' ) $country = 'Brazil';
    if( $code == 'IO' ) $country = 'British Indian Ocean Territory';
    if( $code == 'VG' ) $country = 'British Virgin Islands';
    if( $code == 'BN' ) $country = 'Brunei Darussalam';
    if( $code == 'BG' ) $country = 'Bulgaria';
    if( $code == 'BF' ) $country = 'Burkina Faso';
    if( $code == 'BI' ) $country = 'Burundi';
    if( $code == 'KH' ) $country = 'Cambodia';
    if( $code == 'CM' ) $country = 'Cameroon';
    if( $code == 'CA' ) $country = 'Canada';
    if( $code == 'CV' ) $country = 'Cape Verde';
    if( $code == 'KY' ) $country = 'Cayman Islands';
    if( $code == 'CF' ) $country = 'Central African Republic';
    if( $code == 'TD' ) $country = 'Chad';
    if( $code == 'CL' ) $country = 'Chile';
    if( $code == 'CN' ) $country = 'China';
    if( $code == 'CX' ) $country = 'Christmas Island';
    if( $code == 'CC' ) $country = 'Cocos (Keeling) Islands';
    if( $code == 'CO' ) $country = 'Colombia';
    if( $code == 'KM' ) $country = 'Comoros the';
    if( $code == 'CD' ) $country = 'Congo';
    if( $code == 'CG' ) $country = 'Congo the';
    if( $code == 'CK' ) $country = 'Cook Islands';
    if( $code == 'CR' ) $country = 'Costa Rica';
    if( $code == 'CI' ) $country = 'Cote d\'Ivoire';
    if( $code == 'HR' ) $country = 'Croatia';
    if( $code == 'CU' ) $country = 'Cuba';
    if( $code == 'CY' ) $country = 'Cyprus';
    if( $code == 'CZ' ) $country = 'Czech Republic';
    if( $code == 'DK' ) $country = 'Denmark';
    if( $code == 'DJ' ) $country = 'Djibouti';
    if( $code == 'DM' ) $country = 'Dominica';
    if( $code == 'DO' ) $country = 'Dominican Republic';
    if( $code == 'EC' ) $country = 'Ecuador';
    if( $code == 'EG' ) $country = 'Egypt';
    if( $code == 'SV' ) $country = 'El Salvador';
    if( $code == 'GQ' ) $country = 'Equatorial Guinea';
    if( $code == 'ER' ) $country = 'Eritrea';
    if( $code == 'EE' ) $country = 'Estonia';
    if( $code == 'ET' ) $country = 'Ethiopia';
    if( $code == 'FO' ) $country = 'Faroe Islands';
    if( $code == 'FK' ) $country = 'Falkland Islands (Malvinas)';
    if( $code == 'FJ' ) $country = 'Fiji';
    if( $code == 'FI' ) $country = 'Finland';
    if( $code == 'FR' ) $country = 'France';
    if( $code == 'GF' ) $country = 'French Guiana';
    if( $code == 'PF' ) $country = 'French Polynesia';
    if( $code == 'TF' ) $country = 'French Southern Territories';
    if( $code == 'GA' ) $country = 'Gabon';
    if( $code == 'GM' ) $country = 'Gambia the';
    if( $code == 'GE' ) $country = 'Georgia';
    if( $code == 'DE' ) $country = 'Germany';
    if( $code == 'GH' ) $country = 'Ghana';
    if( $code == 'GI' ) $country = 'Gibraltar';
    if( $code == 'GR' ) $country = 'Greece';
    if( $code == 'GL' ) $country = 'Greenland';
    if( $code == 'GD' ) $country = 'Grenada';
    if( $code == 'GP' ) $country = 'Guadeloupe';
    if( $code == 'GU' ) $country = 'Guam';
    if( $code == 'GT' ) $country = 'Guatemala';
    if( $code == 'GG' ) $country = 'Guernsey';
    if( $code == 'GN' ) $country = 'Guinea';
    if( $code == 'GW' ) $country = 'Guinea-Bissau';
    if( $code == 'GY' ) $country = 'Guyana';
    if( $code == 'HT' ) $country = 'Haiti';
    if( $code == 'HM' ) $country = 'Heard Island and McDonald Islands';
    if( $code == 'VA' ) $country = 'Holy See (Vatican City State)';
    if( $code == 'HN' ) $country = 'Honduras';
    if( $code == 'HK' ) $country = 'Hong Kong';
    if( $code == 'HU' ) $country = 'Hungary';
    if( $code == 'IS' ) $country = 'Iceland';
    if( $code == 'IN' ) $country = 'India';
    if( $code == 'ID' ) $country = 'Indonesia';
    if( $code == 'IR' ) $country = 'Iran';
    if( $code == 'IQ' ) $country = 'Iraq';
    if( $code == 'IE' ) $country = 'Ireland';
    if( $code == 'IM' ) $country = 'Isle of Man';
    if( $code == 'IL' ) $country = 'Israel';
    if( $code == 'IT' ) $country = 'Italy';
    if( $code == 'JM' ) $country = 'Jamaica';
    if( $code == 'JP' ) $country = 'Japan';
    if( $code == 'JE' ) $country = 'Jersey';
    if( $code == 'JO' ) $country = 'Jordan';
    if( $code == 'KZ' ) $country = 'Kazakhstan';
    if( $code == 'KE' ) $country = 'Kenya';
    if( $code == 'KI' ) $country = 'Kiribati';
    if( $code == 'KP' ) $country = 'Korea';
    if( $code == 'KR' ) $country = 'Korea';
    if( $code == 'KW' ) $country = 'Kuwait';
    if( $code == 'KG' ) $country = 'Kyrgyz Republic';
    if( $code == 'LA' ) $country = 'Lao';
    if( $code == 'LV' ) $country = 'Latvia';
    if( $code == 'LB' ) $country = 'Lebanon';
    if( $code == 'LS' ) $country = 'Lesotho';
    if( $code == 'LR' ) $country = 'Liberia';
    if( $code == 'LY' ) $country = 'Libyan Arab Jamahiriya';
    if( $code == 'LI' ) $country = 'Liechtenstein';
    if( $code == 'LT' ) $country = 'Lithuania';
    if( $code == 'LU' ) $country = 'Luxembourg';
    if( $code == 'MO' ) $country = 'Macao';
    if( $code == 'MK' ) $country = 'Macedonia';
    if( $code == 'MG' ) $country = 'Madagascar';
    if( $code == 'MW' ) $country = 'Malawi';
    if( $code == 'MY' ) $country = 'Malaysia';
    if( $code == 'MV' ) $country = 'Maldives';
    if( $code == 'ML' ) $country = 'Mali';
    if( $code == 'MT' ) $country = 'Malta';
    if( $code == 'MH' ) $country = 'Marshall Islands';
    if( $code == 'MQ' ) $country = 'Martinique';
    if( $code == 'MR' ) $country = 'Mauritania';
    if( $code == 'MU' ) $country = 'Mauritius';
    if( $code == 'YT' ) $country = 'Mayotte';
    if( $code == 'MX' ) $country = 'Mexico';
    if( $code == 'FM' ) $country = 'Micronesia';
    if( $code == 'MD' ) $country = 'Moldova';
    if( $code == 'MC' ) $country = 'Monaco';
    if( $code == 'MN' ) $country = 'Mongolia';
    if( $code == 'ME' ) $country = 'Montenegro';
    if( $code == 'MS' ) $country = 'Montserrat';
    if( $code == 'MA' ) $country = 'Morocco';
    if( $code == 'MZ' ) $country = 'Mozambique';
    if( $code == 'MM' ) $country = 'Myanmar';
    if( $code == 'NA' ) $country = 'Namibia';
    if( $code == 'NR' ) $country = 'Nauru';
    if( $code == 'NP' ) $country = 'Nepal';
    if( $code == 'AN' ) $country = 'Netherlands Antilles';
    if( $code == 'NL' ) $country = 'Netherlands';
    if( $code == 'NC' ) $country = 'New Caledonia';
    if( $code == 'NZ' ) $country = 'New Zealand';
    if( $code == 'NI' ) $country = 'Nicaragua';
    if( $code == 'NE' ) $country = 'Niger';
    if( $code == 'NG' ) $country = 'Nigeria';
    if( $code == 'NU' ) $country = 'Niue';
    if( $code == 'NF' ) $country = 'Norfolk Island';
    if( $code == 'MP' ) $country = 'Northern Mariana Islands';
    if( $code == 'NO' ) $country = 'Norway';
    if( $code == 'OM' ) $country = 'Oman';
    if( $code == 'PK' ) $country = 'Pakistan';
    if( $code == 'PW' ) $country = 'Palau';
    if( $code == 'PS' ) $country = 'Palestinian Territory';
    if( $code == 'PA' ) $country = 'Panama';
    if( $code == 'PG' ) $country = 'Papua New Guinea';
    if( $code == 'PY' ) $country = 'Paraguay';
    if( $code == 'PE' ) $country = 'Peru';
    if( $code == 'PH' ) $country = 'Philippines';
    if( $code == 'PN' ) $country = 'Pitcairn Islands';
    if( $code == 'PL' ) $country = 'Poland';
    if( $code == 'PT' ) $country = 'Portugal';
    if( $code == 'PR' ) $country = 'Puerto Rico';
    if( $code == 'QA' ) $country = 'Qatar';
    if( $code == 'RE' ) $country = 'Reunion';
    if( $code == 'RO' ) $country = 'Romania';
    if( $code == 'RU' ) $country = 'Russian Federation';
    if( $code == 'RW' ) $country = 'Rwanda';
    if( $code == 'BL' ) $country = 'Saint Barthelemy';
    if( $code == 'SH' ) $country = 'Saint Helena';
    if( $code == 'KN' ) $country = 'Saint Kitts and Nevis';
    if( $code == 'LC' ) $country = 'Saint Lucia';
    if( $code == 'MF' ) $country = 'Saint Martin';
    if( $code == 'PM' ) $country = 'Saint Pierre and Miquelon';
    if( $code == 'VC' ) $country = 'Saint Vincent and the Grenadines';
    if( $code == 'WS' ) $country = 'Samoa';
    if( $code == 'SM' ) $country = 'San Marino';
    if( $code == 'ST' ) $country = 'Sao Tome and Principe';
    if( $code == 'SA' ) $country = 'Saudi Arabia';
    if( $code == 'SN' ) $country = 'Senegal';
    if( $code == 'RS' ) $country = 'Serbia';
    if( $code == 'SC' ) $country = 'Seychelles';
    if( $code == 'SL' ) $country = 'Sierra Leone';
    if( $code == 'SG' ) $country = 'Singapore';
    if( $code == 'SK' ) $country = 'Slovakia';
    if( $code == 'SI' ) $country = 'Slovenia';
    if( $code == 'SB' ) $country = 'Solomon Islands';
    if( $code == 'SO' ) $country = 'Somalia';
    if( $code == 'ZA' ) $country = 'South Africa';
    if( $code == 'GS' ) $country = 'South Georgia and the South Sandwich Islands';
    if( $code == 'ES' ) $country = 'Spain';
    if( $code == 'LK' ) $country = 'Sri Lanka';
    if( $code == 'SD' ) $country = 'Sudan';
    if( $code == 'SR' ) $country = 'Suriname';
    if( $code == 'SJ' ) $country = 'Svalbard & Jan Mayen Islands';
    if( $code == 'SZ' ) $country = 'Swaziland';
    if( $code == 'SE' ) $country = 'Sweden';
    if( $code == 'CH' ) $country = 'Switzerland';
    if( $code == 'SY' ) $country = 'Syrian Arab Republic';
    if( $code == 'TW' ) $country = 'Taiwan';
    if( $code == 'TJ' ) $country = 'Tajikistan';
    if( $code == 'TZ' ) $country = 'Tanzania';
    if( $code == 'TH' ) $country = 'Thailand';
    if( $code == 'TL' ) $country = 'Timor-Leste';
    if( $code == 'TG' ) $country = 'Togo';
    if( $code == 'TK' ) $country = 'Tokelau';
    if( $code == 'TO' ) $country = 'Tonga';
    if( $code == 'TT' ) $country = 'Trinidad and Tobago';
    if( $code == 'TN' ) $country = 'Tunisia';
    if( $code == 'TR' ) $country = 'Turkey';
    if( $code == 'TM' ) $country = 'Turkmenistan';
    if( $code == 'TC' ) $country = 'Turks and Caicos Islands';
    if( $code == 'TV' ) $country = 'Tuvalu';
    if( $code == 'UG' ) $country = 'Uganda';
    if( $code == 'UA' ) $country = 'Ukraine';
    if( $code == 'AE' ) $country = 'United Arab Emirates';
    if( $code == 'GB' ) $country = 'United Kingdom';
    if( $code == 'US' ) $country = 'United States';
    if( $code == 'UM' ) $country = 'United States Minor Outlying Islands';
    if( $code == 'VI' ) $country = 'United States Virgin Islands';
    if( $code == 'UY' ) $country = 'Uruguay';
    if( $code == 'UZ' ) $country = 'Uzbekistan';
    if( $code == 'VU' ) $country = 'Vanuatu';
    if( $code == 'VE' ) $country = 'Venezuela';
    if( $code == 'VN' ) $country = 'Vietnam';
    if( $code == 'WF' ) $country = 'Wallis and Futuna';
    if( $code == 'EH' ) $country = 'Western Sahara';
    if( $code == 'YE' ) $country = 'Yemen';
    if( $code == 'ZM' ) $country = 'Zambia';
    if( $code == 'ZW' ) $country = 'Zimbabwe';
    if( $country == '') $country = $code;

    return $country;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_category_data($type)
{
	switch($type){

	// Straight
	case 'girl':
		$category = 'girl';
		$orientation = 'straight';
		break;

	case 'hot flirt':
		$category = 'hot-flirt';
		$orientation = 'straight';
		break;

	case 'soul mate':
		$category = 'soul-mate';
		$orientation = 'straight';
		break;

	case 'lesbian':
		$category = 'lesbian';
		$orientation = 'straight';
		break;

	case 'mature':
		$category = 'mature-woman';
		$orientation = 'straight';
		break;

	case 'fetish':
		$category = 'fetish';
		$orientation = 'straight';
		break;

	case 'couple':
		$category = 'couple';
		$orientation = 'straight';
		break;

	case 'boy':
		$category = 'boy-for-girl';
		$orientation = 'straight';
		break;

	case 'gay':
		$category = 'gay';
		$orientation = 'gay';
		break;

	case 'transgender':
		$category = 'transgendered';
		$orientation = 'shemale';
		break;
	}

	return array ('category' => $category, 'orientation' => $orientation);
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_create_item_list($items, $first, $second)
{
	// Set tags
	$model_tag_list = null;
	$model_bio_tags = null;
	$tags_array = array();
	$tags_array = $items->$first;
	$i = 0;
	$num_items = count($tags_array->$second);
	foreach($tags_array as $tag_items){
		$tag_list = $tag_items->$second;
		foreach($tag_list as $tags){
  			if(++$i === $num_items) {
 				$model_tag_list .= ucfirst($tags) . '';
  			}
			else {
 				$model_tag_list .= ucfirst($tags) . ', ';
  			}
		}
	}

	if(!empty($model_tag_list)){
 		$model_bio_tags = $model_tag_list;
	}
	else {
 		$model_bio_tags = 'N/A';
	}

	return $model_bio_tags;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_create_category_list($list_array)
{
	// Set list
	$i = 0;
	$num_items = count($list_array);
	foreach($list_array as $items){

		$items = str_replace('hot-flirt', 'hot_flirt', $items);
		$items = str_replace('soul-mate', 'soul_mate', $items);
		$items = str_replace('mature-woman', 'mature', $items);
		$items = str_replace('boy-for-girl', 'boy', $items);
		$items = str_replace('transgendered', 'transgender', $items);

  		if(++$i === $num_items) {
 			$model_list .= $items . '';
  		}
		else {
 			$model_list .= $items . ',';
  		}
	}

	if(!empty($model_list) && preg_match('/[A-Za-z0-9]/', $model_list)){
		return $model_list;
	}
	else {
		return '';
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_parse_xml_livejasmin($content, $categories)
{
	// Set tags
	$data = array();
	$tags_array = array();

	if (!empty($content)){
		foreach($content as $items){
			if(isset($items->details) && isset($items->profilePictureUrl->size320x240) && $items->ethnicity == 'asian'){
				$tags_array = $items->details->willingnesses;
				foreach($tags_array as $tag_items){
					$tag_list = $tag_items->willingness;
					foreach($tag_list as $tags){
 						$data[] = $tags;
					}
				}
			}
		}
	}

	$json_string = json_encode($data);    
	$result_array = json_decode($json_string, TRUE);

	foreach($result_array as $items){
		$tag_lists[] = $items[0];
	}

	$tag_lists = array_unique($tag_lists);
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
	$cb_tags = cb_parse_xml_livejasmin($data, $queries);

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

	if ($is_multi == 1){

		// [1] -  Select script settings
		$scrtmures = mysqli_query($maindb, "SELECT affiliate_url, image_type FROM mu_site_settings WHERE entry_id='13'");
		$script_mu_detail = mysqli_fetch_assoc($scrtmures);
		$affiliate_id = $script_mu_detail['affiliate_url'];
		$image_type = $script_mu_detail['image_type'];

		// [1] -  Select script settings
		$scrtres = mysqli_query($maindb, "SELECT image_folder, download_image, current_url, sub_directory_folder, enable_tag_page FROM cb_script_settings WHERE entry_id='1'");
		$script_detail = mysqli_fetch_assoc($scrtres);
		$image_folder = $script_detail['image_folder'];
		$download_image = $script_detail['download_image'];
		$current_url = $script_detail['current_url'];
		$sub_directory_folder = $script_detail['sub_directory_folder'];
		$enable_tag_page = $script_detail['enable_tag_page'];
	}
	else {
		// [1] -  Select script settings
		$scrtres = mysqli_query($maindb, "SELECT image_folder, affiliate_url, download_image, current_url, sub_directory_folder, enable_tag_page, image_type FROM cb_script_settings WHERE entry_id='1'");
		$script_detail = mysqli_fetch_assoc($scrtres);
		$image_folder = $script_detail['image_folder'];
		$affiliate_id = $script_detail['affiliate_url'];
		$download_image = $script_detail['download_image'];
		$current_url = $script_detail['current_url'];
		$sub_directory_folder = $script_detail['sub_directory_folder'];
		$enable_tag_page = $script_detail['enable_tag_page'];
		$image_type = $script_detail['image_type'];
	}

	// Mysql DB failsafe
	if (!$scrtres || !mysqli_num_rows($scrtres) || empty($affiliate_id) || empty($image_type) || !is_numeric($download_image)) {
		echo "No script settings found\n";
		cb_write_errors('No script settings found', 'cb.livesexasian.php');

		// Delete cron file
		unlink(dirname(__FILE__) . '/cron.dat');

		return false;
	}

	if (substr_count($image_folder, '/') < 2) {
		echo "Wrong img path\n";
		cb_write_errors('Wrong img path', 'cb.livesexasian.php');

		// Delete cron file
		unlink(dirname(__FILE__) . '/cron.dat');

		return false;
	}

	// [4] -  Select model array
	$cntres = mysqli_query($maindb, "SELECT model_name FROM cb_aggregator_content WHERE model_status='1' AND cam_site='13'");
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

	// Validate cat targeting
	if (count($array_catego) < 1) {

		// [1] -  Select category targeting
		$array_catego = array();
		$catres = mysqli_query($maindb, "SELECT category_slug FROM cb_categories WHERE cam_site='13'");
		while ($cat_detail = mysqli_fetch_array($catres)) {
			$array_catego[] = $cat_detail['category_slug'];
		}
	}

	// Create category list
	$list = cb_create_category_list($array_catego);

	echo "\n=================================\n";
	echo "Type: $image_type \n";
	echo "=================================\n";

	if(!empty($list)){

		// API Url
		$url = 'http://pto.awecr.com/xml/feed/index.php?siteId=las&psId=' . $affiliate_id . '&psTool=213_1&psProgram=revs&campaignId=&category=' . $list . '&limit=1000&imageSizes=320x240&imageType=' . $image_type . '&showOffline=0&extendedDetails=1&responseFormat=xml&performerId=&subAffId={SUBAFFID}';
	}
	else {
		$url = 'http://pto.awecr.com/xml/feed/index.php?siteId=las&psId=' . $affiliate_id . '&psTool=213_1&psProgram=revs&campaignId=&category=girl,hot_flirt,soul_mate,lesbian,mature,fetish,couple,boy,gay,transgender&limit=1000&imageSizes=320x240&imageType=' . $image_type . '&showOffline=0&extendedDetails=1&responseFormat=xml&performerId=&subAffId={SUBAFFID}';
	}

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
		echo "Livesexasian API unreachable\n";
		cb_write_messages('Livesexasian API unreachable', 'cb.livesexasian.php');

		// Delete cron file
		unlink(dirname(__FILE__) . '/cron.dat');

     		return false;
	}

	$count = 1;

	// Parse XML file
	$xml = simplexml_load_string($result);
	$performers = $xml->data->models->model;
	$status = $xml->status;

	if (!empty($performers) && $status == 'OK'){

		if ($is_multi == 1){

			// Save file
			file_put_contents(dirname(dirname(dirname(__FILE__))) . '/data/online_13.xml', $result);
		}
		else {
			// Save file
			file_put_contents(dirname(dirname(dirname(__FILE__))) . '/data/online.xml', $result);
		}

		// Create tag page
		if ($enable_tag_page == 1){

			// [7] -  Select theme settings
			$thmres = mysqli_query($maindb, "SELECT robots_follow_tag_page FROM cb_theme WHERE entry_id='1'");
			$theme_detail = mysqli_fetch_assoc($thmres);
			$robots_follow_tag_page = $theme_detail['robots_follow_tag_page'];

			// Mysql DB failsafe
			if (!$thmres || !mysqli_num_rows($thmres) || !is_numeric($robots_follow_tag_page)) {
				echo "No theme settings found\n";
				cb_write_errors('No theme settings found', 'cb.livesexasian.php');
				return false;
			}

			$site_url = $current_url . $sub_directory_folder;
			cb_create_tag_page($performers, $site_url, $robots_follow_tag_page);
		}

		foreach($performers as $items){

			// Get model's name
			$model_bio_name =  $items->performerId;

			// Get category & orientation
			$model_bio_category = $items->category;
			$values = cb_category_data($model_bio_category);

			if(!empty($model_bio_name) && $items->ethnicity == 'asian' && !empty($values['category']) && !empty($values['orientation']) && !in_array($model_bio_name, $array_model) && !in_array($model_bio_name, $array_rejected)){

				$model_thumbnail = $items->profilePictureUrl->size320x240;

				if (!empty($model_thumbnail)){

					if ($download_image == 1){

						// Set image name
						$img_target = 'http:' . $model_thumbnail;
						$url_arr = explode ('/', $img_target);
						$ct = count($url_arr);
						$img_number = $url_arr[$ct-1];
						$time_stamp = time();

						// Generate unique image name
						$img_name_clean = substr($img_number, 0, strpos($img_number, '.'));
						$code_img = uniqid("$time_stamp$img_name_clean", true);
						$img_name = md5($code_img);
						$img_name = $img_name . ".jpg";

						$path_img = dirname(dirname(dirname(dirname(__FILE__)))) . $image_folder . $img_name;
						$model_img_path = $image_folder . $img_name;
					}

					// Check if download image and if successful
					if (cb_download_images($img_target, $path_img, $download_image)){

						// Set data
						$model_bio_display_name = ucfirst($items->performerId);
						$model_bio_chat_status = ucwords(str_replace('_', ' ', trim($items->status)));
						$model_bio_ethnicity = ucfirst($items->ethnicity);
						$model_bio_country = country_code_to_country(trim($items->country));
 						$model_bio_banned_countries = cb_create_item_list($items, 'bannedCountries', 'bannedCountry');
						$model_room_url = $items->chatRoomUrl;
						$model_bio_biography = ucfirst(trim($items->details->about->biography));
						$model_bio_turns_me_on = ucfirst(trim($items->details->about->turnsOn));
						$model_bio_turns_me_off = ucfirst(trim($items->details->about->turnsOff));
 						$model_bio_spoken_languages = cb_create_item_list($items->details, 'languages', 'language');
						$model_bio_appearances = cb_create_item_list($items->details, 'appearances', 'appearance');
						$model_bio_willingnesses = cb_create_item_list($items->details, 'willingnesses', 'willingness');
						$model_bio_gender = ucfirst($items->persons->person->sex);
						$model_bio_age = $items->persons->person->age;
						$model_bio_preference = ucfirst($items->persons->person->sexualPreference);
						$model_bio_build = ucfirst($items->persons->person->body->build);
						$model_bio_hair_length = ucfirst($items->persons->person->body->hairLength);
						$model_bio_hair_color = ucfirst($items->persons->person->body->hairColor);
						$model_bio_eye = ucfirst($items->persons->person->body->eyeColor);
						$model_bio_breast_size = ucfirst($items->persons->person->body->breastSize);
						$model_bio_penis_size = ucfirst($items->persons->person->body->penisSize);

						if(empty($model_bio_display_name)){$model_bio_display_name = 'N/A';}
						if(empty($model_bio_chat_status)){$model_bio_chat_status = 'N/A';}
						if(empty($model_bio_ethnicity)){$model_bio_ethnicity = 'N/A';}
						if(empty($model_bio_country) || !preg_match('/[A-Za-z]/', $model_bio_country)){$model_bio_country = 'N/A';}
						if(empty($model_bio_spoken_languages)){$model_bio_spoken_languages = 'N/A';}
						if(empty($model_bio_appearances)){$model_bio_appearances = 'N/A';}
						if(empty($model_bio_willingnesses)){$model_bio_willingnesses = 'N/A';}
						if(empty($model_bio_gender)){$model_bio_gender = 'N/A';}
						if(empty($model_bio_age)){$model_bio_age = 'N/A';}
						if(empty($model_bio_preference)){$model_bio_preference = 'N/A';}
						if(empty($model_bio_build)){$model_bio_build = 'N/A';}
						if(empty($model_bio_hair_length)){$model_bio_hair_length = 'N/A';}
						if(empty($model_bio_hair_color)){$model_bio_hair_color = 'N/A';}
						if(empty($model_bio_eye)){$model_bio_eye = 'N/A';}
						if(empty($model_bio_breast_size)){$model_bio_breast_size = 'N/A';}
						if(empty($model_bio_penis_size)){$model_bio_penis_size = 'N/A';}

						if (DEBUG){

							echo "\n[{$count}] - " . $model_bio_name . "\n";
							echo "[{$count}] - " . $values[category] . "\n";
							echo "[{$count}] - " . $values[orientation] . "\n";
							echo "[{$count}] - " . $model_thumbnail . "\n";
							echo "[{$count}] - " . $model_bio_display_name . "\n";
							echo "[{$count}] - " . $model_bio_chat_status . "\n";
							echo "[{$count}] - " . $model_bio_ethnicity . "\n";
							echo "[{$count}] - " . $model_bio_country . "\n";
							echo "[{$count}] - " . $model_bio_spoken_languages . "\n";
							echo "[{$count}] - " . $model_bio_appearances . "\n";
							echo "[{$count}] - " . $model_bio_willingnesses . "\n";
							echo "[{$count}] - " . $model_bio_gender . "\n";
							echo "[{$count}] - " . $model_bio_age . "\n";
							echo "[{$count}] - " . $model_bio_preference . "\n";
							echo "[{$count}] - " . $model_bio_build . "\n";
							echo "[{$count}] - " . $model_bio_hair_length . "\n";
							echo "[{$count}] - " . $model_bio_hair_color . "\n";
							echo "[{$count}] - " . $model_bio_eye . "\n";
							echo "[{$count}] - " . $model_bio_breast_size . "\n";
							echo "[{$count}] - " . $model_bio_penis_size . "\n";
							echo "[{$count}] - " . $model_bio_banned_countries . "\n\n";
						}

						// MYSQL INSERT	
						$current_time = time();
						$model_bio_biography = str_replace("'", '&#39;', $model_bio_biography);
						$model_bio_biography = preg_replace( "/\r|\n/", "", $model_bio_biography);
						$model_bio_turns_me_on = str_replace("'", '&#39;', $model_bio_turns_me_on);
						$model_bio_turns_me_on = preg_replace( "/\r|\n/", "", $model_bio_turns_me_on);
						$model_bio_turns_me_off = str_replace("'", '&#39;', $model_bio_turns_me_off);
						$model_bio_turns_me_off = preg_replace( "/\r|\n/", "", $model_bio_turns_me_off);

						if (!empty($model_bio_biography) && $model_bio_biography !== 'N/A' && substr($model_bio_biography, -1) !== '.') {
							$model_bio_biography = $model_bio_biography . '.';
						}

						if (!empty($model_bio_turns_me_on) && $model_bio_turns_me_on !== 'N/A' && substr($model_bio_turns_me_on, -1) !== '.') {
							$model_bio_turns_me_on = $model_bio_turns_me_on . '.';
						}

						if (!empty($model_bio_turns_me_off) && $model_bio_turns_me_off !== 'N/A' && substr($model_bio_turns_me_off, -1) !== '.') {
							$model_bio_turns_me_off = $model_bio_turns_me_off . '.';
						}

						$model_url_last = $model_bio_name;

						mysqli_query($maindb, "INSERT INTO cb_aggregator_content (model_name, model_category, model_orientation, model_room_url, model_thumbnail, model_img_path, model_is_online, model_last_checked, model_status, model_bio_name, model_bio_age, model_bio_gender, model_bio_preference, model_bio_country, model_bio_height, model_bio_hair, model_bio_eye, model_bio_build, model_bio_ethnicity, model_bio_cup, model_bio_circumcised, model_bio_about_my_show, model_bio_turns_me_on, model_bio_my_expertise, model_bio_spoken_languages, model_bio_current_show, model_bio_willingnesses, model_bio_appearances, model_bio_banned_countries, cam_site) 
						VALUES ('$model_bio_name', '$values[category]', '$values[orientation]', '$model_url_last', '$model_thumbnail', '$model_img_path', '1', '$current_time', '1', '$model_bio_display_name', '$model_bio_age', '$model_bio_gender',  '$model_bio_preference', '$model_bio_country', '$model_bio_hair_length', '$model_bio_hair_color', '$model_bio_eye',  '$model_bio_build', '$model_bio_ethnicity', '$model_bio_breast_size', '$model_bio_penis_size', '$model_bio_biography', '$model_bio_turns_me_on', '$model_bio_turns_me_off', '$model_bio_spoken_languages', '$model_bio_chat_status', '$model_bio_willingnesses', '$model_bio_appearances', '$model_bio_banned_countries', '13')");

						$count++;
					}
				}
				else {
					echo "[{$model_bio_name}] - No image found ...\n";
				}
			}
			else {
				$model_bio_banned_countries = cb_create_item_list($items, 'bannedCountries', 'bannedCountry');
				echo "Skipping - [{$count}] - " . $model_bio_banned_countries . "\n";

				mysqli_query($maindb, "UPDATE cb_aggregator_content SET model_bio_banned_countries='$model_bio_banned_countries' WHERE model_name='$model_bio_name' AND cam_site='13'");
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
cb_start_cron('cb.livesexasian.php');

// Run the function
parse_cam_site_api();

// End cron log
cb_end_cron('cb.livesexasian.php');

exit(0);

?>