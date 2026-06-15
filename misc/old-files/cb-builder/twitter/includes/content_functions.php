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

function cb_create_item_list_tw($items, $first, $second)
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

function country_code_to_country_tw($code)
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

function get_string_between_cnt_tw($string, $start, $end)
{
	$string = ' ' . $string;
	$ini = strpos($string, $start);
	if ($ini == 0) return '';
	$ini += strlen($start);
	$len = strpos($string, $end, $ini) - $ini;
	return substr($string, $ini, $len);
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function convert_to_cm_tw($inches) 
{
	return number_format((($inches * 2.54) / 100), 1, '.', '');
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////


function convert_to_feet_tw($inches) 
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

function convert_pounds_to_kilograms_tw($pounds)
{
	$kilograms = number_format(($pounds * 0.45359237), 0);
	return $kilograms;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_get_model_content_twitter_cb($category)
{
	if (IS_MULTI){
		$online_file = WPBD_PATH . '/data/online_1.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$model_array = array();
		$count = 0;
		$result = file_get_contents($online_file);

		// Parse XML file
		$xml = simplexml_load_string($result);
		$performers = $xml->resource;

		if (!empty($performers)){

			foreach($performers as $items){

				if(isset($items->username) && $count < 5000 && $items->gender == $category){

					// Set is_hd
					switch($items->is_hd) {
					case 'False':
						$model_bio_is_hd = 'No';
						break;
					case 'True':
						$model_bio_is_hd = 'Yes';
						break;
					default:
						$model_bio_is_hd = 'N/A';
						break;
					}

					// Set is_new
					switch($items->is_new) {
					case 'False':
						$model_bio_is_new = 'No';
						break;
					case 'True':
						$model_bio_is_new = 'Yes';
						break;
					default:
						$model_bio_is_new = 'N/A';
						break;
					}

					$allowed = "/[^A-Za-z0-9\\040\\.\\-\\.\\#\\!\\?\\_\\,\\[\\]\\(\\)\\@\\\\$\\%\\&\\*\\=\\:\\>\\<\\/\\xF1]/i";

					// Set model_bio_content
					if(strpos($items->room_subject, '[')!==false && strpos($items->room_subject, ']')!==false){
						$parsed_string = get_string_between_cnt_tw($items->room_subject, '[', ']');
						if(strpos($parsed_string,'tokens remaining')!==false || strpos($parsed_string,'tokens left')!==false){
							$model_bio_content = ucfirst(str_replace('[' . $parsed_string . ']','', $string));
						}
						else {
							$model_bio_content = ucfirst($items->room_subject);
						}
					}
					else {
						$model_bio_content = ucfirst($items->room_subject);
					}

					$model_bio_content = preg_replace('/\s+/', ' ', trim($model_bio_content));
					$model_bio_content  = preg_replace($allowed, "", $model_bio_content);
					$model_bio_content = str_replace("'", '&#39;', $model_bio_content);

					// Set model_bio_country
					$model_bio_country = ucfirst($items->location);
					$model_bio_country = preg_replace('/\s+/', ' ', trim($model_bio_country));
					$model_bio_country = preg_replace($allowed, "", $model_bio_country);
					$model_bio_country = trim($model_bio_country);

					// Set model_bio_display_name
					$model_bio_display_name = $items->display_name;
					$model_bio_display_name = preg_replace('/\s+/', ' ', trim($model_bio_display_name));
					$model_bio_display_name = preg_replace($allowed, "", $model_bio_display_name);
					$model_bio_display_name = trim($model_bio_display_name);

					// Set model_bio_spoken_languages
					$model_bio_spoken_languages = $items->spoken_languages;
					$model_bio_spoken_languages = preg_replace('/\s+/', ' ', trim($model_bio_spoken_languages));
					$model_bio_spoken_languages = preg_replace($allowed, "", $model_bio_spoken_languages);
					$model_bio_spoken_languages = trim($model_bio_spoken_languages);
					$model_bio_spoken_languages = ucfirst(str_replace('espaol', 'spanish', $model_bio_spoken_languages));

					// Set tags
					$model_tag_list = null;
					$model_bio_tags = null;
					$tags_array = array();
					$tags_array = $items->tags;
					$i = 0;
					$num_items = count($tags_array->resource);
					foreach($tags_array as $tag_items){
						$tag_list = $tag_items->resource;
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

					if(empty($model_bio_num_followers)){$model_bio_num_followers = 'N/A';}
					if(empty($model_bio_display_name) || !preg_match('/[a-z0-9]/', $model_bio_display_name)){$model_bio_display_name = 'N/A';}
					if(empty($model_bio_age)){$model_bio_age = 'N/A';}
					if(empty($model_bio_country)){$model_bio_country = 'N/A';}
					if(empty($model_bio_spoken_languages)){$model_bio_spoken_languages = 'N/A';}
					if(empty($model_bio_birthday)){$model_bio_birthday = 'N/A';}
					if(empty($model_bio_current_show)){$model_bio_current_show = 'N/A';}

					$model_array[] = array (
						'name' => $items->username, 
						'thumbnail' => $items->image_url_360x270, 
						'chat_room_url' => $items->chat_room_url, 
						'chat_room_url_revshare' => $items->chat_room_url_revshare, 
						'iframe_embed' => $items->iframe_embed, 
						'iframe_embed_revshare' => $items->iframe_embed_revshare, 
						'content' => $model_bio_content, 
						'model_bio_age' => $items->age, 
						'model_bio_gender' => $items->gender, 
						'model_bio_is_hd' => $model_bio_is_hd, 
						'model_bio_country' => $model_bio_country, 
						'model_bio_is_new' => $model_bio_is_new, 
						'model_bio_num_followers' => trim($items->num_followers), 
						'model_bio_display_name' => $model_bio_display_name, 
						'model_bio_spoken_languages' => $model_bio_spoken_languages, 
						'model_bio_birthday' => $items->birthday, 
						'model_bio_current_show' => ucfirst($items->current_show), 
						'model_bio_tags' => $model_bio_tags, 
						'category' => $items->gender);

					$count++;
				}
			}
		}
	}

	$rand_keys = array_rand($model_array, 1);
	$rand_name = $model_array[$rand_keys];
	$array = json_decode(json_encode($rand_name), true);

	return $array;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_get_model_content_twitter_cg($category)
{
	if (IS_MULTI){
		$online_file = WPBD_PATH . '/data/online_6.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$model_array = array();
		$count = 0;
		$result = file_get_contents($online_file);

		// Parse XML file
		$xml = simplexml_load_string($result);
		$performers = $xml->resource;

		if (!empty($performers)){

			foreach($performers as $items){

				if(isset($items->username) && $count < 5000 && $items->gender == $category){

					// Set is_hd
					switch($items->is_hd) {
					case 'False':
						$model_bio_is_hd = 'No';
						break;
					case 'True':
						$model_bio_is_hd = 'Yes';
						break;
					default:
						$model_bio_is_hd = 'N/A';
						break;
					}

					// Set is_new
					switch($items->is_new) {
					case 'False':
						$model_bio_is_new = 'No';
						break;
					case 'True':
						$model_bio_is_new = 'Yes';
						break;
					default:
						$model_bio_is_new = 'N/A';
						break;
					}

					$allowed = "/[^A-Za-z0-9\\040\\.\\-\\.\\#\\!\\?\\_\\,\\[\\]\\(\\)\\@\\\\$\\%\\&\\*\\=\\:\\>\\<\\/\\xF1]/i";

					// Set model_bio_content
					if(strpos($items->room_subject, '[')!==false && strpos($items->room_subject, ']')!==false){
						$parsed_string = get_string_between_cnt_tw($items->room_subject, '[', ']');
						if(strpos($parsed_string,'tokens remaining')!==false || strpos($parsed_string,'tokens left')!==false){
							$model_bio_content = ucfirst(str_replace('[' . $parsed_string . ']','', $string));
						}
						else {
							$model_bio_content = ucfirst($items->room_subject);
						}
					}
					else {
						$model_bio_content = ucfirst($items->room_subject);
					}

					$model_bio_content = preg_replace('/\s+/', ' ', trim($model_bio_content));
					$model_bio_content  = preg_replace($allowed, "", $model_bio_content);
					$model_bio_content = str_replace("'", '&#39;', $model_bio_content);

					// Set model_bio_country
					$model_bio_country = ucfirst($items->location);
					$model_bio_country = preg_replace('/\s+/', ' ', trim($model_bio_country));
					$model_bio_country = preg_replace($allowed, "", $model_bio_country);
					$model_bio_country = trim($model_bio_country);

					// Set model_bio_display_name
					$model_bio_display_name = $items->display_name;
					$model_bio_display_name = preg_replace('/\s+/', ' ', trim($model_bio_display_name));
					$model_bio_display_name = preg_replace($allowed, "", $model_bio_display_name);
					$model_bio_display_name = trim($model_bio_display_name);

					// Set model_bio_spoken_languages
					$model_bio_spoken_languages = $items->spoken_languages;
					$model_bio_spoken_languages = preg_replace('/\s+/', ' ', trim($model_bio_spoken_languages));
					$model_bio_spoken_languages = preg_replace($allowed, "", $model_bio_spoken_languages);
					$model_bio_spoken_languages = trim($model_bio_spoken_languages);
					$model_bio_spoken_languages = ucfirst(str_replace('espaol', 'spanish', $model_bio_spoken_languages));

					// Set tags
					$model_tag_list = null;
					$model_bio_tags = null;
					$tags_array = array();
					$tags_array = $items->tags;
					$i = 0;
					$num_items = count($tags_array->resource);
					foreach($tags_array as $tag_items){
						$tag_list = $tag_items->resource;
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

					if(empty($model_bio_num_followers)){$model_bio_num_followers = 'N/A';}
					if(empty($model_bio_display_name) || !preg_match('/[a-z0-9]/', $model_bio_display_name)){$model_bio_display_name = 'N/A';}
					if(empty($model_bio_age)){$model_bio_age = 'N/A';}
					if(empty($model_bio_country)){$model_bio_country = 'N/A';}
					if(empty($model_bio_spoken_languages)){$model_bio_spoken_languages = 'N/A';}
					if(empty($model_bio_birthday)){$model_bio_birthday = 'N/A';}
					if(empty($model_bio_current_show)){$model_bio_current_show = 'N/A';}

					$model_array[] = array (
						'name' => $items->username, 
						'thumbnail' => $items->image_url, 
						'chat_room_url' => $items->chat_room_url, 
						'chat_room_url_revshare' => $items->chat_room_url_revshare, 
						'iframe_embed' => $items->iframe_embed, 
						'iframe_embed_revshare' => $items->iframe_embed_revshare, 
						'content' => $model_bio_content, 
						'model_bio_age' => $items->age, 
						'model_bio_gender' => $items->gender, 
						'model_bio_is_hd' => $model_bio_is_hd, 
						'model_bio_country' => $model_bio_country, 
						'model_bio_is_new' => $model_bio_is_new, 
						'model_bio_num_followers' => trim($items->num_followers), 
						'model_bio_display_name' => $model_bio_display_name, 
						'model_bio_spoken_languages' => $model_bio_spoken_languages, 
						'model_bio_birthday' => $items->birthday, 
						'model_bio_current_show' => ucfirst($items->current_show), 
						'model_bio_tags' => $model_bio_tags, 
						'category' => $items->gender);

					$count++;
				}
			}
		}
	}

	$rand_keys = array_rand($model_array, 1);
	$rand_name = $model_array[$rand_keys];
	$array = json_decode(json_encode($rand_name), true);

	return $array;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_get_model_content_twitter_bc($category, $use_https)
{
	if (IS_MULTI){
		$online_file = WPBD_PATH . '/data/online_2.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$model_array = array();
		$count = 0;
		$result = file_get_contents($online_file);

		// Parse XML file
		$xml = simplexml_load_string($result);

		// if HTTPS
		if ($use_https == 1){
			$performers = $xml->model;
		}
		else {
			$performers = $xml->online_models;
		}

		if (!empty($performers)){

			foreach($performers as $items){

				if(isset($items->username) && $count < 5000 && $items->gender == $category){

					$model_bio_display_name = ucfirst($items->display_name);
					$model_bio_age = $items->display_age;
					$model_bio_height = $items->height;
					$model_bio_weight = $items->weight;
					$model_bio_ethnicity = ucfirst($items->ethnicity);
					$model_bio_hair = ucfirst($items->hair_color);
					$model_bio_eye = ucfirst($items->eye_color);
					$model_bio_measurements = ucfirst($items->bust_penis_size);
					$model_bio_pubic = ucfirst($items->pubic_hair);
					$model_bio_country = $items->hometown;
					if (!empty($items->secondary_language)){
						$model_bio_spoken_languages = ucfirst($items->primary_language) . ', ' . ucfirst($items->secondary_language);
					}
					else {
						$model_bio_spoken_languages = ucfirst($items->primary_language);
					}
					$model_bio_num_followers = number_format(trim($items->members_count), 0);
					$model_bio_chat_status = ucfirst($items->chat_status);
					$model_room_url = $items->chat_url_on_home_page;
					$model_bio_iframe_embed = $items->embed_chat_url;
					$model_thumbnail = $items->profile_images->thumbnail_image_big;
					$model_bio_turns_me_on = ucfirst(trim($items->turns_on));
					$model_bio_turns_me_off = ucfirst(trim($items->turns_off));

					// Clean
					$model_bio_height = str_replace("'", '&#39;', $model_bio_height);
					$model_bio_weight = str_replace("'", '&#39;', $model_bio_weight);
					$model_bio_turns_me_on = str_replace("'", '&#39;', $model_bio_turns_me_on);
					$model_bio_turns_me_off = str_replace("'", '&#39;', $model_bio_turns_me_off);
					$model_bio_turns_me_on = preg_replace( "/\r|\n/", "", $model_bio_turns_me_on);
					$model_bio_turns_me_off = preg_replace( "/\r|\n/", "", $model_bio_turns_me_off);

					if (!empty($model_bio_turns_me_on) && $model_bio_turns_me_on !== 'N/A' && substr($model_bio_turns_me_on, -1) !== '.') {
						$model_bio_turns_me_on = $model_bio_turns_me_on . '.';
					}

					if (!empty($model_bio_turns_me_off) && $model_bio_turns_me_off !== 'N/A' && substr($model_bio_turns_me_off, -1) !== '.') {
						$model_bio_turns_me_off = $model_bio_turns_me_off . '.';
					}

					$model_bio_content = trim($model_bio_turns_me_on . ' ' . $model_bio_turns_me_off);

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
					if(empty($model_bio_pubic)){$model_bio_pubic = 'N/A';}	
					if(empty($model_bio_country) || !preg_match('/[A-Z]/', $model_bio_country)){$model_bio_country = 'N/A';}
					if(empty($model_bio_spoken_languages)){$model_bio_spoken_languages = 'N/A';}
					if(empty($model_bio_num_followers)){$model_bio_num_followers = 'N/A';}
					if(empty($model_bio_chat_status)){$model_bio_chat_status = 'N/A';}

					$model_array[] = array (
						'name' => $items->username, 
						'thumbnail' => $model_thumbnail, 
						'model_bio_iframe_embed' => $model_bio_iframe_embed, 
						'content' => $model_bio_content, 
						'model_bio_age' => $model_bio_age, 
						'model_bio_gender' => $items->gender, 
						'model_bio_country' => $model_bio_country, 
						'model_bio_num_followers' => $model_bio_num_followers, 
						'model_bio_display_name' => $model_bio_display_name, 
						'model_bio_spoken_languages' => $model_bio_spoken_languages, 
						'model_bio_chat_room_url_revshare' => $model_room_url, 
						'model_bio_current_show' => $model_bio_chat_status, 
						'model_bio_height' => $model_bio_height, 
						'model_bio_weight' => $model_bio_weight, 
						'model_bio_ethnicity' => $model_bio_ethnicity, 
						'model_bio_hair' => $model_bio_hair,
						'model_bio_eye' => $model_bio_eye, 
						'model_bio_measurements' => $model_bio_measurements,
						'model_bio_pubic' => $model_bio_pubic, 
						'model_bio_country' => $model_bio_country,
						'category' => $items->gender);

					$count++;
				}
			}
		}
	}

	$rand_keys = array_rand($model_array, 1);
	$rand_name = $model_array[$rand_keys];
	$array = json_decode(json_encode($rand_name), true);

	return $array;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_get_model_content_twitter_lj($category, $ids)
{
	if (IS_MULTI){
		$online_file = WPBD_PATH . '/data/online_' . $ids . '.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$model_array = array();
		$count = 0;
		$result = file_get_contents($online_file);

		// Parse XML file
		$xml = simplexml_load_string($result);
		$performers = $xml->data->models->model;
		$status = $xml->status;

		if (!empty($performers) && $status == 'OK'){

			foreach($performers as $items){

				if(isset($items->performerId) && $count < 5000 && $items->category == $category){

					// Set data
					$model_bio_display_name = ucfirst($items->performerId);
					$model_bio_chat_status = ucwords(str_replace('_', ' ', trim($items->status)));
					$model_bio_ethnicity = ucfirst($items->ethnicity);
					$model_bio_country = country_code_to_country_tw(trim($items->country));
 					$model_bio_banned_countries = cb_create_item_list_tw($items, 'bannedCountries', 'bannedCountry');
					$model_room_url = $items->chatRoomUrl;
 					$model_bio_spoken_languages = cb_create_item_list_tw($items->details, 'languages', 'language');
					$model_bio_appearances = cb_create_item_list_tw($items->details, 'appearances', 'appearance');
					$model_bio_willingnesses = cb_create_item_list_tw($items->details, 'willingnesses', 'willingness');
					$model_bio_gender = ucfirst($items->persons->person->sex);
					$model_bio_age = $items->persons->person->age;
					$model_bio_preference = ucfirst($items->persons->person->sexualPreference);
					$model_bio_build = ucfirst($items->persons->person->body->build);
					$model_bio_hair_length = ucfirst($items->persons->person->body->hairLength);
					$model_bio_hair_color = ucfirst($items->persons->person->body->hairColor);
					$model_bio_eye = ucfirst($items->persons->person->body->eyeColor);
					$model_bio_breast_size = ucfirst($items->persons->person->body->breastSize);
					$model_bio_penis_size = ucfirst($items->persons->person->body->penisSize);

					// Set model_bio_content
					$model_bio_biography = ucfirst(trim($items->details->about->biography));
					$model_bio_turns_me_on = ucfirst(trim($items->details->about->turnsOn));
					$model_bio_turns_me_off = ucfirst(trim($items->details->about->turnsOff));

					if (!empty($model_bio_biography) && substr($model_bio_biography, -1) !== '.') {
						$model_bio_biography = $model_bio_biography . '.';
					}

					if (!empty($model_bio_turns_me_on) && substr($model_bio_turns_me_on, -1) !== '.') {
						$model_bio_turns_me_on = $model_bio_turns_me_on . '.';
					}

					if (!empty($model_bio_turns_me_off) && substr($model_bio_turns_me_off, -1) !== '.') {
						$model_bio_turns_me_off = $model_bio_turns_me_off . '.';
					}

					$model_bio_content = trim($model_bio_biography . ' ' . $model_bio_turns_me_on . ' ' . $model_bio_turns_me_off);
					$model_thumbnail = $items->profilePictureUrl->size320x240;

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

					// Clean
					$model_bio_content = str_replace("'", '&#39;', $model_bio_content);

					$model_array[] = array (
						'name' => $items->performerId, 
						'thumbnail' => $model_thumbnail, 
						'content' => $model_bio_content, 
						'model_bio_country' => $model_bio_country, 
						'model_bio_eye' => $model_bio_eye, 
						'model_bio_display_name' => $model_bio_display_name, 
						'model_bio_current_show' => $model_bio_chat_status, 
						'model_bio_ethnicity' => $model_bio_ethnicity, 
						'model_bio_spoken_languages' => $model_bio_spoken_languages, 
						'model_bio_gender' => $model_bio_gender, 
						'model_bio_age' => $model_bio_age, 
						'model_bio_appearances' => $model_bio_appearances,
						'model_bio_willingnesses' => $model_bio_willingnesses,
						'model_bio_preference' => $model_bio_preference,
						'model_bio_build' => $model_bio_build,
						'model_bio_hair_length' => $model_bio_hair_length,
						'model_bio_hair_color' => $model_bio_hair_color,
						'model_bio_breast_size' => $model_bio_breast_size,
						'model_bio_penis_size' => $model_bio_penis_size,
						'model_bio_banned_countries' => $model_bio_banned_countries,
						'category' => $items->category);

					$count++;
				}
			}
		}
	}

	$rand_keys = array_rand($model_array, 1);
	$rand_name = $model_array[$rand_keys];
	$array = json_decode(json_encode($rand_name), true);

	return $array;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_get_model_content_twitter_lvsa($category)
{
	if (IS_MULTI){
		$online_file = WPBD_PATH . '/data/online_13.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$model_array = array();
		$count = 0;
		$result = file_get_contents($online_file);

		// Parse XML file
		$xml = simplexml_load_string($result);
		$performers = $xml->data->models->model;
		$status = $xml->status;

		if (!empty($performers) && $status == 'OK'){

			foreach($performers as $items){

				if(isset($items->performerId) && $items->ethnicity == 'asian' && $count < 5000 && $items->category == $category){

					// Set data
					$model_bio_display_name = ucfirst($items->performerId);
					$model_bio_chat_status = ucwords(str_replace('_', ' ', trim($items->status)));
					$model_bio_ethnicity = ucfirst($items->ethnicity);
					$model_bio_country = country_code_to_country_tw(trim($items->country));
 					$model_bio_banned_countries = cb_create_item_list_tw($items, 'bannedCountries', 'bannedCountry');
					$model_room_url = $items->chatRoomUrl;
 					$model_bio_spoken_languages = cb_create_item_list_tw($items->details, 'languages', 'language');
					$model_bio_appearances = cb_create_item_list_tw($items->details, 'appearances', 'appearance');
					$model_bio_willingnesses = cb_create_item_list_tw($items->details, 'willingnesses', 'willingness');
					$model_bio_gender = ucfirst($items->persons->person->sex);
					$model_bio_age = $items->persons->person->age;
					$model_bio_preference = ucfirst($items->persons->person->sexualPreference);
					$model_bio_build = ucfirst($items->persons->person->body->build);
					$model_bio_hair_length = ucfirst($items->persons->person->body->hairLength);
					$model_bio_hair_color = ucfirst($items->persons->person->body->hairColor);
					$model_bio_eye = ucfirst($items->persons->person->body->eyeColor);
					$model_bio_breast_size = ucfirst($items->persons->person->body->breastSize);
					$model_bio_penis_size = ucfirst($items->persons->person->body->penisSize);

					// Set model_bio_content
					$model_bio_biography = ucfirst(trim($items->details->about->biography));
					$model_bio_turns_me_on = ucfirst(trim($items->details->about->turnsOn));
					$model_bio_turns_me_off = ucfirst(trim($items->details->about->turnsOff));

					if (!empty($model_bio_biography) && substr($model_bio_biography, -1) !== '.') {
						$model_bio_biography = $model_bio_biography . '.';
					}

					if (!empty($model_bio_turns_me_on) && substr($model_bio_turns_me_on, -1) !== '.') {
						$model_bio_turns_me_on = $model_bio_turns_me_on . '.';
					}

					if (!empty($model_bio_turns_me_off) && substr($model_bio_turns_me_off, -1) !== '.') {
						$model_bio_turns_me_off = $model_bio_turns_me_off . '.';
					}

					$model_bio_content = trim($model_bio_biography . ' ' . $model_bio_turns_me_on . ' ' . $model_bio_turns_me_off);
					$model_thumbnail = $items->profilePictureUrl->size320x240;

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

					// Clean
					$model_bio_content = str_replace("'", '&#39;', $model_bio_content);

					$model_array[] = array (
						'name' => $items->performerId, 
						'thumbnail' => $model_thumbnail, 
						'content' => $model_bio_content, 
						'model_bio_country' => $model_bio_country, 
						'model_bio_eye' => $model_bio_eye, 
						'model_bio_display_name' => $model_bio_display_name, 
						'model_bio_current_show' => $model_bio_chat_status, 
						'model_bio_ethnicity' => $model_bio_ethnicity, 
						'model_bio_spoken_languages' => $model_bio_spoken_languages, 
						'model_bio_gender' => $model_bio_gender, 
						'model_bio_age' => $model_bio_age, 
						'model_bio_appearances' => $model_bio_appearances,
						'model_bio_willingnesses' => $model_bio_willingnesses,
						'model_bio_preference' => $model_bio_preference,
						'model_bio_build' => $model_bio_build,
						'model_bio_hair_length' => $model_bio_hair_length,
						'model_bio_hair_color' => $model_bio_hair_color,
						'model_bio_breast_size' => $model_bio_breast_size,
						'model_bio_penis_size' => $model_bio_penis_size,
						'model_bio_banned_countries' => $model_bio_banned_countries,
						'category' => $items->category);

					$count++;
				}
			}
		}
	}

	$rand_keys = array_rand($model_array, 1);
	$rand_name = $model_array[$rand_keys];
	$array = json_decode(json_encode($rand_name), true);

	return $array;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_get_model_content_twitter_il($category)
{
	if (IS_MULTI){
		$online_file = WPBD_PATH . '/data/online_4.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$model_array = array();
		$count = 0;
		$result = file_get_contents($online_file);

		// Parse XML file
		$xml = simplexml_load_string($result);
		$performers = $xml->Host;

		if (isset($performers['NickName'])){

			foreach($performers as $items){

				if(isset($items['NickName']) && $count < 5000 && (count($category) > 0 && in_array($items['NicheID'], $category)) || count($category) < 1 && isset($items['NickName']) && $count < 5000){

					// Set tags
					$model_bio_build = ucfirst($items['Build']);
					$model_bio_measurements = $items['Measurements'];
					$model_bio_age = $items['Age'];
					$model_bio_preference = $items['SexualPreferences'];
					$model_bio_eye = ucfirst($items['EyeColor']);
					$model_bio_stars = $items['Stars'];
					$model_bio_gender = ucfirst($items['Gender']);
					$model_bio_cup_size = $items['CupSize'];
					$model_bio_hair_color = $items['HairColor'];
					$model_bio_hair_length = $items['HairLength'];
					$model_bio_ethnicity = $items['Ethnicity'];
					$model_bio_height = $items['Height'];
					$model_bio_weight = $items['Weight'];
					$model_bio_pubic = $items['Kinkies'];
					$model_bio_props = $items['ToysOrProps'];
					$model_bio_language = $items['Languages'];

					// Set content
					$about_my_show = $items['AboutMe'];
					$my_expertise = $items['Expertise'];
					$turns_me_on = $items['TurnsOn'];
					$turns_me_off = $items['TurnsOff'];
					$model_content = $items['Description'];

					if (!empty($about_my_show) && substr($about_my_show, -1) !== '.') {
						$about_my_show = $about_my_show . '.';
					}

					if (!empty($my_expertise) && substr($my_expertise, -1) !== '.') {
						$my_expertise = $my_expertise . '.';
					}
					if (!empty($model_bio_turns_me_on) && substr($model_bio_turns_me_on, -1) !== '.') {
						$model_bio_turns_me_on = $model_bio_turns_me_on . '.';
					}

					if (!empty($model_bio_turns_me_off) && substr($model_bio_turns_me_off, -1) !== '.') {
						$model_bio_turns_me_off = $model_bio_turns_me_off . '.';
					}

					if (!empty($model_bio_description) && substr($model_bio_description, -1) !== '.') {
						$model_bio_description = $model_bio_description . '.';
					}

					$model_bio_content = trim($about_my_show . ' ' . $my_expertise . ' ' . $model_bio_turns_me_on . ' ' . $model_bio_turns_me_off . ' ' . $model_bio_description);
					$model_thumbnail = $items['HostPicture'];
					$model_bio_id = $items['BHID'];

					$model_bio_height = str_replace("'", '&#39;', $model_bio_height);
					$model_bio_weight = str_replace("'", '&#39;', $model_bio_weight);
					$model_bio_content = str_replace("'", '&#39;', $model_bio_content);

					if(empty($model_bio_build)){$model_bio_build = 'N/A';}
					if(empty($model_bio_measurements)){$model_bio_measurements = 'N/A';}
					if(empty($model_bio_age)){$model_bio_age = 'N/A';}
					if(empty($model_bio_preference)){$model_bio_preference = 'N/A';}
					if(empty($model_bio_eye)){$model_bio_eye = 'N/A';}
					if(empty($model_bio_stars)){$model_bio_stars = 'N/A';}
					if(empty($model_bio_gender)){$model_bio_gender = 'N/A';}
					if(empty($model_bio_cup_size)){$model_bio_cup_size = 'N/A';}
					if(empty($model_bio_hair_color)){$model_bio_hair_color = 'N/A';}
					if(empty($model_bio_hair_length)){$model_bio_hair_length = 'N/A';}
					if(empty($model_bio_ethnicity)){$model_bio_ethnicity = 'N/A';}
					if(empty($model_bio_height)){$model_bio_height = 'N/A';}
					if(empty($model_bio_weight)){$model_bio_weight = 'N/A';}
					if(empty($model_bio_pubic)){$model_bio_pubic = 'N/A';}
					if(empty($model_bio_props)){$model_bio_props = 'N/A';}
					if(empty($model_bio_language)){$model_bio_language = 'N/A';}

					// Clean
					$model_bio_content = str_replace("'", '&#39;', $model_bio_content);

					$model_array[] = array (
						'name' => $items['NickName'], 
						'thumbnail' => $model_thumbnail, 
						'content' => $model_bio_content, 
						'model_bio_build' => $model_bio_build,
						'model_bio_age' => $model_bio_age, 
						'model_bio_preference' => $model_bio_preference,
						'model_bio_eye' => $model_bio_eye, 
						'model_bio_gender' => $model_bio_gender, 
						'model_bio_hair_color' => $model_bio_hair_color,
						'model_bio_hair_length' => $model_bio_hair_length,
						'model_bio_ethnicity' => $model_bio_ethnicity, 
						'model_bio_spoken_languages' => $model_bio_language, 
						'model_bio_measurements' => $model_bio_measurements, 
						'model_bio_stars' => $model_bio_stars, 
						'model_bio_cup_size' => $model_bio_cup_size, 
						'model_bio_height' => $model_bio_height, 
						'model_bio_weight' => $model_bio_weight, 
						'model_bio_pubic' => $model_bio_pubic, 
						'model_bio_props' => $model_bio_props, 
						'model_bio_id' => $model_bio_id, 
						'category' => $items['NicheID']);

					$count++;
				}
			}
		}
	}

	$rand_keys = array_rand($model_array, 1);
	$rand_name = $model_array[$rand_keys];
	$array = json_decode(json_encode($rand_name), true);

	return $array;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_get_model_content_twitter_sm($category, $ids)
{
	if (IS_MULTI){
		$online_file = WPBD_PATH . '/data/online_' . $ids . '.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$model_array = array();
		$count = 0;
		$result = file_get_contents($online_file);

		// Parse XML file
		$xml = simplexml_load_string($result);
		$data = $xml->AvailablePerformers;
		$performers = $data->Performer;

		if (isset($performers['Name'])){

			foreach($performers as $items){

				if(isset($items['Name']) && $count < 5000 && cb_compare_sm_categories($category, $items)){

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
					$model_bio_height = convert_to_feet_tw($items['Height']) . ' (' . convert_to_cm_tw($items['Height']) . 'm)';
					$model_bio_weight = $items['Weight'] . ' lbs' . ' (' . convert_pounds_to_kilograms_tw($items['Weight']) . 'kg)';
					$model_bio_hair = ucfirst($items['HairColor']);
					$model_bio_eye = ucfirst($items['EyeColor']);
					$model_bio_build = ucfirst($items['Build']);
					$model_bio_ethnicity = ucfirst($items['Ethnicity']);
					$model_bio_cup = strtoupper($items['CupSize']);
					$model_bio_pubic = ucfirst($items['PubicHair']);
					$model_bio_measurements = $items['Bust'] . "-" . $items['Waist'] . "-" . $items['Hips'] . '"';
					$model_bio_attributes =  join(',', array_map('ucfirst', explode(',', $items['Fetishes'])));
					$model_bio_circumcised = ucfirst($items['Circumcised']);
					$model_bio_gender = $items['Gender'];
;
					// Set model_bio_content
					$about_my_show = $items->Descriptions->About;
					$my_expertise = $items->Descriptions->Expertise;
					$turns_me_on = $items->Descriptions->TurnOns;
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
						$model_bio_turns_me_on = $turns_me_on . '.';
					}

					$model_bio_content = trim($about_my_show . ' ' . $my_expertise . ' ' . $model_bio_turns_me_on);
					$model_thumbnail = 'http:' . $items->Media->Pic->Full['Src'];

					// Clean
					$model_bio_height = str_replace("'", '&#39;', $model_bio_height);
					$model_bio_weight = str_replace("'", '&#39;', $model_bio_weight);
					$model_bio_content = str_replace("'", '&#39;', $model_bio_content);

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
					if(empty($model_bio_circumcised)){$model_bio_circumcised = 'N/A';}
					if(empty($model_bio_body_hair)){$model_bio_body_hair = 'N/A';}

					// Set array
					$multi_cat = array('Ethnicity' => $items['Ethnicity'], 'Gender' => $items['Gender'], 'Fetishes' => $items['Fetishes'], 'Age' => $items['Age'], 'Weight' => $items['Weight'], 'Build' => $items['Build'], 'CupSize' => $items['CupSize'], 'HairColor' => $items['HairColor'], 'PubicHair' => $items['PubicHair'], 'Theme' => $items['Theme'], 'PubicHair' => $items['PubicHair'], 'CockSize' => $items['CockSize'], 'SexPref' => $items['SexPref']);

					$model_array[] = array (
						'name' => $items['Name'], 
						'thumbnail' => $model_thumbnail, 
						'content' => $model_bio_content, 
						'model_bio_build' => $model_bio_build,
						'model_bio_age' => $model_bio_age,
						'model_bio_preference' => $model_bio_preference,
						'model_bio_eye' => $model_bio_eye, 
						'model_bio_gender' => $model_bio_gender, 
						'model_bio_ethnicity' => $model_bio_ethnicity, 
						'model_bio_measurements' => $model_bio_measurements, 
						'model_bio_cup' => $model_bio_cup, 
						'model_bio_height' => $model_bio_height, 
						'model_bio_weight' => $model_bio_weight, 
						'model_bio_pubic' => $model_bio_pubic, 
						'model_bio_country' => $model_bio_country, 
						'model_bio_zodiac' => $model_bio_zodiac, 
						'model_bio_hair' => $model_bio_hair, 
						'model_bio_attributes' => $model_bio_attributes, 
						'model_bio_circumcised' => $model_bio_circumcised, 
						'model_bio_body_hair' => $model_bio_body_hair, 
						'model_array' => $multi_cat, 
						'category' => $model_bio_gender);

					$count++;
				}
			}
		}
	}

	$rand_keys = array_rand($model_array, 1);
	$rand_name = $model_array[$rand_keys];
	$array = json_decode(json_encode($rand_name), true);

	return $array;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_get_model_content_twitter_xc($category)
{
	if (IS_MULTI){
		$online_file = WPBD_PATH . '/data/online_7.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$model_array = array();
		$count = 0;
		$result = file_get_contents($online_file);

		// Parse XML file
		$xml = simplexml_load_string($result);
		$performers = $xml->performer;

		if (!empty($performers)){

			foreach($performers as $items){

				if(isset($items->screenname) && $count < 5000 && $items->categorie == $category){

					$model_bio_display_name = ucfirst($items->screenname);
					$model_bio_age = $items->age;
					$model_bio_height = $items->height;
					$model_bio_weight = $items->weigh;
					$model_bio_ethnicity = ucfirst($items->ethnicity);
					$model_bio_hair = ucfirst($items->haircolor);
					$model_bio_eye = ucfirst($items->eyecolor);
					$model_bio_measurements = ucfirst($items->bodytype);
					$model_bio_props =  $items->favoritetoy;
					$model_room_url = $items->freechatlink;

					$model_bio_turns_me_on = ucfirst(trim($items->turnons));
					$model_bio_turns_me_off = ucfirst(trim($items->turnoffs));
					$my_expertise = $items->favoriteposition;
					$model_bio_willingnesses = $items->orientation;
					$model_bio_biography = $items->fetish;
					$model_bio_content = $items->personnalmessage;

					// Clean
					$model_bio_height = str_replace("'", '&#39;', $model_bio_height);
					$model_bio_weight = str_replace("'", '&#39;', $model_bio_weight);
					$model_bio_turns_me_on = str_replace("'", '&#39;', $model_bio_turns_me_on);
					$model_bio_turns_me_off = str_replace("'", '&#39;', $model_bio_turns_me_off);
					$my_expertise = str_replace("'", '&#39;', $my_expertise);
					$model_bio_willingnesses = str_replace("'", '&#39;', $model_bio_willingnesses);
					$model_bio_biography = str_replace("'", '&#39;', $model_bio_biography);
					$model_bio_content = str_replace("'", '&#39;', $model_bio_content);
					$model_bio_turns_me_on = preg_replace( "/\r|\n/", "", $model_bio_turns_me_on);
					$model_bio_turns_me_off = preg_replace( "/\r|\n/", "", $model_bio_turns_me_off);
					$my_expertise = preg_replace( "/\r|\n/", "", $my_expertise);
					$model_bio_willingnesses = preg_replace( "/\r|\n/", "", $model_bio_willingnesses);
					$model_bio_biography = preg_replace( "/\r|\n/", "", $model_bio_biography);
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

					$model_bio_content = trim($model_bio_turns_me_on . ' ' . $model_bio_turns_me_off . ' ' . $my_expertise . ' ' . $model_bio_willingnesses . ' ' . $model_bio_biography . ' ' . $model_bio_content);
					$model_thumbnail = $items->thumblink;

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

					$model_array[] = array (
						'name' => $items->screenname, 
						'thumbnail' => $model_thumbnail,  
						'content' => $model_bio_content, 
						'model_bio_age' => $model_bio_age, 
						'model_bio_height' => $model_bio_height, 
						'model_bio_weight' => $model_bio_weight, 
						'model_bio_ethnicity' => $model_bio_ethnicity, 
						'model_bio_hair' => $model_bio_hair,
						'model_bio_eye' => $model_bio_eye, 
						'model_bio_measurements' => $model_bio_measurements,
						'category' => $items->categorie);

					$count++;
				}
			}
		}
	}

	$rand_keys = array_rand($model_array, 1);
	$rand_name = $model_array[$rand_keys];
	$array = json_decode(json_encode($rand_name), true);

	return $array;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_get_model_content_twitter_cs($category)
{
	if (IS_MULTI){
		$online_file = WPBD_PATH . '/data/online_14.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$model_array = array();
		$count = 0;
		$result = file_get_contents($online_file);

		// Parse XML file
		$data = json_decode($result, true);
		$performers = $data['results'];

		if (!empty($performers)){

			foreach($performers as $items){

				if(isset($items['name']) && $count < 5000 && $items[gender] == $category){

					// Set is_new
					if($items[is_new]) {
						$model_bio_is_new = 'Yes';
					}
					else {
						$model_bio_is_new = 'No';
					}

					$allowed = "/[^A-Za-z0-9\\040\\.\\-\\.\\#\\!\\?\\_\\,\\[\\]\\(\\)\\@\\\\$\\%\\&\\*\\=\\:\\>\\<\\/\\xF1]/i";

					// Set model_bio_content
					$model_bio_content = ucfirst($items['subject']);
					$model_bio_content = str_replace("'", '&#39;', $model_bio_content);

					// Set tags
					$model_tag_list = null;
					$model_bio_tags = null;
					$tags_array = array();
					$tags_array = $items['tags'];
					$i = 0;
					$num_items = count($tags_array);
					foreach($tags_array as $tags){
  						if(++$i === $num_items) {
 							$model_tag_list .= ucfirst($tags) . '';
  						}
						else {
 							$model_tag_list .= ucfirst($tags) . ', ';
  						}
					}

					if(!empty($model_tag_list)){
 						$model_bio_tags = $model_tag_list;
					}
					else {

 						$model_bio_tags = 'N/A';
					}

					$allowed = "/[^A-Za-z0-9\\040\\.\\-\\.\\#\\!\\?\\_\\,\\[\\]\\(\\)\\@\\\\$\\%\\&\\*\\=\\:\\>\\<\\/\\xF1]/i";

					// Set model_bio_display_name
					$model_bio_display_name = $items[name];
					$model_bio_display_name = preg_replace('/\s+/', ' ', trim($model_bio_display_name));
					$model_bio_display_name = preg_replace($allowed, "", $model_bio_display_name);
					$model_bio_display_name = trim($model_bio_display_name);

					// Set others
					$model_bio_num_followers = trim($items[viewers]);
					$model_bio_iframe_embed_revshare = $items[link_iframe];
					$model_bio_chat_room_url_revshare = $items[link];
					$model_bio_current_show = $items[status];
					$model_thumbnail = $items['thumb'];

					// Set model_bio_content
					$model_bio_content = $items[subject];
					$model_bio_content = preg_replace('/\s+/', ' ', trim($model_bio_content));
					$model_bio_content = preg_replace($allowed, "", $model_bio_content);
					$model_bio_content = trim($model_bio_content);

					if(empty($model_bio_num_followers)){$model_bio_num_followers = 'N/A';}
					if(empty($model_bio_display_name) || !preg_match('/[a-z0-9]/', $model_bio_display_name)){$model_bio_display_name = 'N/A';}

					$parts = parse_url($items[link]);
					parse_str($parts['query'], $query);
					$name_check = $query['model'];

					$model_array[] = array (
						'name' => $name_check, 
						'thumbnail' => $items['thumb'], 
						'chat_room_url_revshare' => $items[link], 
						'iframe_embed_revshare' => $items[link_iframe], 
						'content' => $model_bio_content, 
						'model_bio_gender' => $items[gender], 
						'model_bio_is_new' => $model_bio_is_new, 
						'model_bio_num_followers' => trim($items[viewers]), 
						'model_bio_display_name' => $model_bio_display_name, 
						'model_bio_current_show' => ucfirst($items[status]), 
						'model_bio_tags' => $model_bio_tags, 
						'category' => $items[gender]);

					$count++;
				}
			}
		}
	}

	$rand_keys = array_rand($model_array, 1);
	$rand_name = $model_array[$rand_keys];
	$array = json_decode(json_encode($rand_name), true);

	return $array;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_get_model_content_twitter_sc($category)
{
	if (IS_MULTI){
		$online_file = WPBD_PATH . '/data/online_15.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$model_array = array();
		$count = 0;
		$result = file_get_contents($online_file);

		// Parse XML file
		$data = json_decode($result, true);
		$performers = $data['models'];

		if (!empty($performers)){

			foreach($performers as $items){

				if(isset($items['username']) && $count < 5000 && $items[gender] == $category){

					// Set is_new
					if($items[isNew]) {
						$model_bio_is_new = 'Yes';
					}
					else {
						$model_bio_is_new = 'No';
					}

					// Set model_bio_display_name
					$model_bio_display_name = $items[username];

					// Set others
					$model_bio_num_followers = trim($items[viewersCount]);
					$model_bio_country = $items[country];
					$model_thumbnail = $items['previewUrlThumbBig'];

					if(empty($model_bio_num_followers)){$model_bio_num_followers = 'N/A';}
					if(empty($model_bio_display_name) || !preg_match('/[a-z0-9]/', $model_bio_display_name)){$model_bio_display_name = 'N/A';}

					$model_array[] = array (
						'name' => $model_bio_display_name, 
						'thumbnail' => $items['previewUrlThumbBig'], 
						'model_bio_gender' => $items[gender], 
						'model_bio_is_new' => $model_bio_is_new, 
						'model_bio_num_followers' => trim($items[viewersCount]), 
						'model_bio_display_name' => $model_bio_display_name, 
						'model_bio_country' => cb_convert_country_to_language_twit($items[country]), 
						'category' => $items[gender]);

					$count++;
				}
			}
		}
	}

	$rand_keys = array_rand($model_array, 1);
	$rand_name = $model_array[$rand_keys];
	$array = json_decode(json_encode($rand_name), true);

	return $array;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_compare_sm_categories($type, $items)
{	
	switch($type){

	// By orientation
	case 'straight':
		if ($items['Gender'] == 'f' || $items['Gender'] == 'ff'){
			return true;
		}
		break;

	case 'shemale':
		if ($items['Gender'] == 'shm' || $items['Gender'] == 'tm2f' || $items['Gender'] == 'tf2m'){
			return true;
		}
		break;

	case 'gay':
		if ($items['Gender'] == 'm'){
			return true;
		}
		break;

	// Straight
	case 'asian-girls':
		if ($items['Ethnicity'] == 'asian' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'anal-sex':
		if (strpos($items['Fetishes'], 'anal')!==false && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'babes':
		if ($items['Age'] >= 21 && $items['Age'] <= 35 && $items['Weight'] >= 70 && $items['Weight'] <= 120 && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'bbw':
		if ($items['Build'] == 'bbw' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'big-tits':
		if ((strpos($items['CupSize'], 'e')!==false || strpos($items['CupSize'], 'f')!==false || strpos($items['CupSize'], 'g')!==false) && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'blonde-girls':
		if ($items['HairColor'] == 'blond' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'bondage':
		if ((strpos($items['Fetishes'], 'bdsm')!==false || strpos($items['Fetishes'], 'dominant')!==false || strpos($items['Fetishes'], 'femdom')!==false) && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'brunette-girls':
		if ($items['HairColor'] == 'brown' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'co-eds':
		if ($items['Age'] >= 21 && $items['Age'] <= 30 && $items['Weight'] >= 70 && $items['Weight'] <= 120 && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'straight-couples':
		if ($items['Gender'] == 'mf'){
			return true;
		}
		break;

	case 'curvy':
		if ($items['Build'] == 'curvaceous' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'ebony-girls':
		if ($items['Ethnicity'] == 'ebony' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'feet-fetish':
		if (strpos($items['Fetishes'], 'feet')!==false && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'granny':
		if ($items['Age'] >= 51 && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'group-sex':
		if ($items['Gender'] == 'g'){
			return true;
		}
		break;

	case 'hairy-girls':
		if ($items['PubicHair'] == 'hairy' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'housewives':
		if ($items['Theme'] == 'housewives' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'huge-tits':
		if ((strpos($items['CupSize'], 'h')!==false || strpos($items['CupSize'], 'i')!==false || strpos($items['CupSize'], 'j')!==false || strpos($items['CupSize'], 'k+')!==false) && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'latin-girls':
		if ($items['Ethnicity'] == 'hispanic' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'leather':
		if (strpos($items['Fetishes'], 'leather')!==false && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'lesbian-couples':
		if ($items['Gender'] == 'ff'){
			return true;
		}
		break;

	case 'mature-women':
		if ($items['Age'] >= 30 && $items['Age'] <= 50 && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'medium-tits':
		if ((strpos($items['CupSize'], 'c')!==false || strpos($items['CupSize'], 'd')!==false) && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'muscle-girls':
		if ($items['Build'] == 'muscular' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'girlfriends':
		if ($items['Theme'] == 'nonnude' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'petite-girls':
		if ($items['Build'] == 'petite' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'pornstars':
		if ($items['Theme'] == 'pornstar' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'pregnant-women':
		if ($items['Theme'] == 'pregnancy' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'redhead-girls':
		if ($items['HairColor'] == 'red' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'shaved':
		if ($items['PubicHair'] == 'bald' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'small-tits':
		if ((strpos($items['CupSize'], 'a')!==false || strpos($items['CupSize'], 'b')!==false) && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'smoking-cigars':
		if (strpos($items['Fetishes'], 'smoking')!==false && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'teen-girls':
		if ($items['Age'] >= 18 && $items['Age'] <= 21 && $items['Weight'] >= 70 && $items['Weight'] <= 120 && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'girls-with-toys':
		if ($items['Theme'] == 'toys' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'trannys':
		if ($items['Gender'] == 'tm2f' || $items['Gender'] == 'tf2m'){
			return true;
		}
		break;

	case 'shemales':
		if ($items['Gender'] == 'shm'){
			return true;
		}
		break;

	case 'trimmed':
		if ($items['PubicHair'] == 'trimmed' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'white-girls':
		if ($items['Ethnicity'] == 'caucasian' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	// Gay
	case 'alternative':
		if ($items['Theme'] == 'alternative' && $items['Gender'] == 'm'){
			return true;
		}
		break;

	case 'anal-guys':
		if (strpos($items['Fetishes'], 'anal')!==false && $items['Gender'] == 'm'){
			return true;
		}
		break;

	case 'asian-guys':
		if ($items['Ethnicity'] == 'asian' && $items['Gender'] == 'm'){
			return true;
		}
		break;

	case 'athletic-guys':
		if ($items['Build'] == 'athletic' && $items['Gender'] == 'm'){
			return true;
		}
		break;

	case 'BDSM-guys':
		if ((strpos($items['Fetishes'], 'bdsm')!==false || strpos($items['Fetishes'], 'dominant')!==false || strpos($items['Fetishes'], 'femdom')!==false) && $items['Gender'] == 'm'){
			return true;
		}
		break;

	case 'bears':
		if ($items['Theme'] == 'bears' && $items['Gender'] == 'm'){
			return true;
		}
		break;

	case 'bigcock':
		if ((strpos($items['CockSize'], 'big')!==false || strpos($items['whoa'], 'dominant')!==false) && $items['Gender'] == 'm'){
			return true;
		}
		break;

	case 'bi-guys':
		if ($items['SexPref'] == 'bi' && $items['Gender'] == 'm'){
			return true;
		}
		break;

	case 'black-guys':
		if ($items['Ethnicity'] == 'ebony' && $items['Gender'] == 'm'){
			return true;
		}
		break;

	case 'daddy':
		if ($items['Theme'] == 'daddy' && $items['Gender'] == 'm'){
			return true;
		}
		break;

	case 'frat-boys':
		if ($items['Age'] >= 18 && $items['Age'] <= 30 && $items['Gender'] == 'm'){
			return true;
		}
		break;

	case 'gay':
		if ($items['SexPref'] == 'gay' && $items['Gender'] == 'm'){
			return true;
		}
		break;

	case 'gay-couples':
		if ($items['Gender'] == 'mm'){
			return true;
		}
		break;

	case 'guy-friends':
		if ($items['Theme'] == 'nonnude' && $items['Gender'] == 'm'){
			return true;
		}
		break;

	case 'guynextdoor':
		if ($items['Theme'] == 'guynextdoor' && $items['Gender'] == 'm'){
			return true;
		}
		break;

	case 'latino':
		if ($items['Ethnicity'] == 'hispanic' && $items['Gender'] == 'm'){
			return true;
		}
		break;

	case 'mature':
		if ($items['Age'] >= 30 && $items['Age'] <= 50 && $items['Gender'] == 'm'){
			return true;
		}
		break;

	case 'muscle-men':
		if ($items['Build'] == 'muscular' && $items['Gender'] == 'm'){
			return true;
		}
		break;

	case 'straight-guys':
		if ($items['SexPref'] == 'straight' && $items['Gender'] == 'm'){
			return true;
		}
		break;

	case 'uncut':
		if ($items['Circumcised'] == 'uncut' && $items['Gender'] == 'm'){
			return true;
		}
		break;
	}

	return false;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_convert_country_to_language_twit($name){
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

?>