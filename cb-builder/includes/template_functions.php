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

// Required files
require_once WPBD_PATH . '/includes/bio_functions.php';
require_once WPBD_PATH . '/includes/content_functions.php';
require_once WPBD_PATH . '/includes/count_functions.php';
require_once WPBD_PATH . '/includes/gallery_functions.php';
require_once WPBD_PATH . '/includes/iframes_functions.php';
require_once WPBD_PATH . '/includes/iframes_filler_functions.php';
require_once WPBD_PATH . '/includes/link_functions.php';
require_once WPBD_PATH . '/includes/menu_functions.php';
require_once WPBD_PATH . '/includes/meta_functions.php';
require_once WPBD_PATH . '/includes/sidebar_functions.php';
require_once WPBD_PATH . '/includes/snippets_functions.php';
require_once WPBD_PATH . '/includes/shortcodes_functions.php';
require_once WPBD_PATH . '/includes/table_functions.php';
require_once WPBD_PATH . '/includes/table_tags_functions.php';
require_once WPBD_PATH . '/includes/tag_filtering_functions.php';
require_once WPBD_PATH . '/includes/tag_page_functions.php';
require_once WPBD_PATH . '/includes/text_functions.php';
require_once WPBD_PATH . '/includes/validate_functions.php';
require_once WPBD_PATH . '/includes/cb.config.php';
require_once WPBD_PATH . '/functions/cb.geo_detect.php';

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_clean_js($str) 
{
	$str = html_entity_decode($str);
	$str = str_replace('&#39;', "'", $str);
	$str = str_replace('&#039;', "'", $str);
	return ($str);
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_get_settings_detail()
{
	global $maindb;
	$usrdetailres = $maindb->Query("SELECT * FROM cb_template_settings WHERE entry_id='1'");
	$usr_det_1 = $maindb->NextRow($usrdetailres);
	$usrdetailres = $maindb->Query("SELECT * FROM cb_script_settings WHERE entry_id='1'");
	$usr_det_2 = $maindb->NextRow($usrdetailres);
	$usr_det = array_merge($usr_det_1, $usr_det_2);
	return $usr_det;
}
////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_get_settings_details()
{
	global $maindb;
	$usrdetailres = $maindb->Query("SELECT * FROM cb_template_settings WHERE entry_id='1'");
	$usr_det = $maindb->NextRow($usrdetailres);
	return $usr_det;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_get_theme_detail()
{
	global $maindb;
	$usrdetailres = $maindb->Query("SELECT * FROM cb_theme WHERE entry_id='1'");
	$usr_det = $maindb->NextRow($usrdetailres);
	return $usr_det;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_get_script_details()
{
	global $maindb;
	$usrdetailres = $maindb->Query("SELECT * FROM cb_script_settings WHERE entry_id='1'");
	$usr_det = $maindb->NextRow($usrdetailres);
	return $usr_det;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_check_banned_countries($items, $first, $second, $code, $region)
{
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
 				$model_tag_list .= ucfirst($tags) . ',';
  			}
		}
	}

	if(!empty($model_tag_list)){

		if(!empty($code) && !empty($region)){
			$final_user_country_code = $code . ':' . $region;
		}
		else {
			$final_user_country_code = $code;
		}

		$list_to_check = explode(',', $model_tag_list);

		foreach($list_to_check as $banned_list){

			$split_to_check = explode(':', $banned_list);
			$country_to_check = trim($split_to_check[0]);
			$region_to_check = trim($split_to_check[1]);

			// If model Country - Region & user Country - Region not empty
			if(!empty($country_to_check) && !empty($region_to_check) && !empty($code) && !empty($region)){
				$final_model_country_code = $country_to_check . ':' . $region_to_check;
				if($final_user_country_code == $final_model_country_code){
					return true;
				}
			}

			// If model Region is empty & user Country - Region not empty
			if(!empty($country_to_check) && empty($region_to_check) && !empty($code) && !empty($region)){
				if($code == $country_to_check){
					return true;
				}
			}

			// If model Country - Region not empty & user Region is empty
			if(!empty($country_to_check) && !empty($region_to_check) && !empty($code) && empty($region)){
				if($code == $country_to_check){
					return true;
				}
			}

			// If model Region & user Region are empty
			if(!empty($country_to_check) && empty($region_to_check) && !empty($code) && empty($region)){
				if($code == $country_to_check){
					return true;
				}
			}
		}
	} 

	return false;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_gallery_banned_countries($model_banned_list, $code, $region)
{
	if(!empty($code) && !empty($region)){
		$final_user_country_code = $code . ':' . $region;
	}
	else {
		$final_user_country_code = $code;
	}

	$list_to_check = explode(',', $model_banned_list);

	foreach($list_to_check as $banned_list){

		$split_to_check = explode(':', $banned_list);
		$country_to_check = trim($split_to_check[0]);
		$region_to_check = trim($split_to_check[1]);

		// If model Country - Region & user Country - Region not empty
		if(!empty($country_to_check) && !empty($region_to_check) && !empty($code) && !empty($region)){
			$final_model_country_code = $country_to_check . ':' . $region_to_check;
			if($final_user_country_code == $final_model_country_code){
				return true;
			}
		}

		// If model Region is empty & user Country - Region not empty
		if(!empty($country_to_check) && empty($region_to_check) && !empty($code) && !empty($region)){
			if($code == $country_to_check){
				return true;
			}
		}

		// If model Country - Region not empty & user Region is empty
		if(!empty($country_to_check) && !empty($region_to_check) && !empty($code) && empty($region)){
			if($code == $country_to_check){
				return true;
			}
		}

		// If model Region & user Region are empty
		if(!empty($country_to_check) && empty($region_to_check) && !empty($code) && empty($region)){
			if($code == $country_to_check){
				return true;
			}
		}
	} 

	return false;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_get_model_banned_list($name, $id)
{
	global $maindb;

	// [1] -  Select model details
	$galres = $maindb->Query("SELECT model_bio_banned_countries FROM cb_aggregator_content WHERE model_name='$name' AND cam_site='$id'");
	$model_detail = $maindb->NextRow($galres);

	// Mysql DB failsafe
	if (!$galres || !$maindb->NumRows($galres)) {
		return '';
	}

	return $model_detail['model_bio_banned_countries'];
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

function get_string_between($string, $start, $end)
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

function build_footer_links($random)
{
	global $maindb;

	switch($random) {
	case '0':
		$result = $maindb->Query("SELECT * FROM cb_footer_links ORDER BY entry_id ASC");
		break;
	case '1':
		$result = $maindb->Query("SELECT * FROM cb_footer_links ORDER BY RAND()");
		break;
	}

	$tmp = array(); 
	$columns = 1; 
	$row = ceil($maindb->NumRows($result)/$columns);  
	for ($x =1; $x <= $columns; $x++) { 
  		for ($y = 1; $y <= $row; $y++) { 
     	     		$tmp[$x][$y]=$maindb->NumRows($result); 
		} 
	} 
  	for ($y =1; $y <= $row; $y++) { 
   		echo '<div class="col-xs-6 col-sm-4 col-md-3 col-lg-2" id="footer-links-space"><ul>'; 
  		for ($x = 1; $x <= $columns; $x++) {
    			if (isset($tmp[$x][$y]['site_url'])){ 
       			echo '<li><a href="' . $tmp[$x][$y]['site_url'] . '" target="blank">' . $tmp[$x][$y]['anchor_name'] . '</a></li>'; 
    			} 
		} 
   		echo '</ul></div>' . "\n";
	} 
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_display_powered_by($settings_details)
{
	if($settings_details['display_powered_by'] == 2){

		if(!empty($settings_details['your_affiliate_id'])){

			$affilate_id = '?ap_id=' . $settings_details['your_affiliate_id'];
		}

		$link = ' | Powered by <a id="pow-link" href="http://www.roboscripts.net/' . $affilate_id . '" target="_blank">RoboScripts</a>';

		return $link;
	}

	return '';
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_custom_theme_color($theme_details)
{
	if ( !empty($theme_details['custom_theme_color']) ){

		$color = $theme_details['custom_theme_color'];
		$css_path = WPBD_PATH . "/theme/" . $theme_details['select_theme'] . "/theme/colors.css";
		$content_file = file_get_contents($css_path);

		if (file_exists($css_path) && @filesize($css_path) > 10) {

			preg_match_all('!: #(.*?);!i', $content_file, $match);
			$css = str_replace($match[1], $theme_details['custom_theme_color'], $content_file);

			echo "\n" . '<style>' . "\n";
			echo $css . "\n";
			echo '</style>' . "\n";
		}
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_other_theme_color_default($theme_details)
{
	// Custom 
	if ( !empty($theme_details['custom_theme_color']) ){

		if (strtolower($theme_details['custom_theme_color']) == 'ffffff') { 
			$custom_css = '#menu-bar-top ul li.home a {color: rgb(18, 143, 206);}' . "\n";
			$custom_css .= '.logo-img-wrapper a {color: rgb(224, 224, 224);}' . "\n";
			$custom_css .= '.online-bar-number {color: rgb(241, 241, 241);}' . "\n";
			$custom_css .= '.btn-custom-catego {background: #3876AC;}' . "\n";
			$custom_css .= '.btn-custom-catego:hover {background: #05539A;border-color: #0561B4;}' . "\n";
			$custom_css .= '.dropdown-menu {background-color: #3876AC;}' . "\n";
			$custom_css .= '.load-button {background: #3876AC;background: linear-gradient(to bottom, #3876AC, #0561B4);}' . "\n";
			$custom_css .= '.load-button:hover {background: #0561B4;background: linear-gradient(to bottom, #0561B4, #05539A);}' . "\n";
		} 
		else {
			$custom_css = '#menu-bar-top ul li.home a {color: #' . $theme_details['custom_theme_color'] . ';}' . "\n";
			$custom_css .= '.logo-img-wrapper a {color: #' . $theme_details['custom_theme_color'] . ';}' . "\n";
			$custom_css .= '.online-bar-number {color: #' . $theme_details['custom_theme_color'] . ';}' . "\n";
			$custom_css .= '.btn-custom-catego {background: #' . $theme_details['custom_theme_color'] . ';}' . "\n";
			$custom_css .= '.btn-custom-catego:hover {background: #' . $theme_details['custom_theme_color'] . ';border-color: #' . $theme_details['custom_theme_color'] . ';}' . "\n";
			$custom_css .= '.dropdown-menu {background-color: #' . $theme_details['custom_theme_color'] . ';}' . "\n";
			$custom_css .= '.load-button {background: #' . $theme_details['custom_theme_color'] . ';background: linear-gradient(to bottom, #' . $theme_details['custom_theme_color'] . ', #' . $theme_details['custom_theme_color'] . ');}' . "\n";
			$custom_css .= '.load-button:hover {background: #' . $theme_details['custom_theme_color'] . ';background: linear-gradient(to bottom, #' . $theme_details['custom_theme_color'] . ', #' . $theme_details['custom_theme_color'] . ');}' . "\n";
		}
	}

	// Background 
	if ( !empty($theme_details['background_theme_color']) ){

		if (strtolower($theme_details['background_theme_color']) == 'ffffff') { 
			$background_css .= '#back-mid-header {background-color: #' . $theme_details['background_theme_color'] . ';background: url("/cb-builder/theme/robo-default/assets/images/back-header.jpg") no-repeat center top;}' . "\n";
			$background_css = 'body {background: #' . $theme_details['background_theme_color'] . ';}' . "\n";
		} 
		else {
			$background_css = 'body {background: #' . $theme_details['background_theme_color'] . ';}' . "\n";
			$background_css .= '#back-mid-header {background: #' . $theme_details['background_theme_color'] . ';}' . "\n";
		}
	}

	// Header bar
	if ( !empty($theme_details['header_bar_color']) ){

		if (strtolower($theme_details['header_bar_color']) == '000000') { 
			$background_css .= 'nav.navbar {background-color: rgb(24, 24, 24);}' . "\n";
			$background_css .= '#back-mid-search {background: #' . $theme_details['header_bar_color'] . ';}' . "\n";
		} 
		else {
			$background_css .= '#back-mid-search {background: #' . $theme_details['header_bar_color'] . ';}' . "\n";
			$background_css .= 'nav.navbar {background-color: #' . $theme_details['header_bar_color'] . ';}' . "\n";
		}
	}

	// Thumbs Background
	if ( !empty($theme_details['thumb_back_color']) ){
		$thumbs_back_css = '.text-overlay {background: #' . $theme_details['thumb_back_color'] . ';}';
	}

	// Thumbs Link
	if ( !empty($theme_details['thumb_link_color']) ){

		if (strtolower($theme_details['thumb_link_color']) == '7b7b7b') { 
			$thumbs_link_css .= 'span.model-name-limit {color: #' . $theme_details['thumb_link_color'] . ';}';
			$thumbs_link_css .= '.fa.fa-model-video {color: rgb(85, 85, 85);}';
		} 
		else {
			$thumbs_link_css .= 'span.model-name-limit {color: #' . $theme_details['thumb_link_color'] . ';}';
			$thumbs_link_css .= '.fa.fa-model-video {color: #' . $theme_details['thumb_link_color'] . ';}';
		}
	}

	// Bio Background
	if ( !empty($theme_details['bio_back_color']) ){
		$bio_back_css = '#bio-blog-wrapper {background: none repeat scroll 0% 0% #' . $theme_details['bio_back_color'] . ';}';
	}

	// Footer Background
	if ( !empty($theme_details['footer_back_color']) ){
		$footer_back_css .= '#site-generator {background-color: #' . $theme_details['footer_back_color'] . ';}';
		$footer_back_css .= '.footer {background-color: #' . $theme_details['footer_back_color'] . ';}';
	}

	// Footer Text
	if ( !empty($theme_details['footer_text_color']) ){

		if (strtolower($theme_details['footer_text_color']) == '919191') { 
			$footer_text_css = '.footer-copy {color: #919191;}';
			$footer_text_css .= '.footer-warning {color: #E5E5E5;}';
			$footer_text_css .= '.footer a {color: rgb(51, 122, 183);}';
		} 
		else {
			$footer_text_css = '.footer-copy {color: #' . $theme_details['footer_text_color'] . ';}';
			$footer_text_css .= '.footer-warning {color: #' . $theme_details['footer_text_color'] . ';}';
			$footer_text_css .= '.footer a {color: #' . $theme_details['footer_text_color'] . ';}';
		}
	}

	// Site Font
	if ( !empty($theme_details['site_font']) ){
		$site_font_css = 'body {font-family: ' . $theme_details['site_font'] . ';}';
	}

	// Logo Font
	if ( !empty($theme_details['logo_font']) ){
		$logo_font_css = '.logo-img-wrapper a {font-family: ' . $theme_details['logo_font'] . ';}';
	}

	// Output CSS
	echo "\n" . '<style>' . "\n";
	echo $site_font_css . "\n";
	echo $logo_font_css . "\n";
	echo $custom_css . "\n";
	echo $background_css . "\n";
	echo $header_bar_css . "\n";
	echo $thumbs_back_css . "\n";
	echo $thumbs_link_css . "\n";
	echo $bio_back_css . "\n";
	echo $footer_back_css . "\n";
	echo $footer_text_css . "\n";
	echo '</style>' . "\n";
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_other_theme_color($theme_details)
{
	// Custom 
	if ( !empty($theme_details['custom_theme_color']) ){

		if (strtolower($theme_details['custom_theme_color']) == 'f47321') { 
			$custom_css .= '.load-button {background: #F47321;background: linear-gradient(to bottom, #F47321, #CF621C);}' . "\n";
			$custom_css .= '.load-button:hover {background: #CF621C;background: linear-gradient(to bottom, #CF621C, #B75619);}' . "\n";
		} 
		else if (strtolower($theme_details['custom_theme_color']) == '6ac045') { 
			$custom_css .= '.load-button {background: #6ac045;background: linear-gradient(to bottom, #6ac045, #509034);}' . "\n";
			$custom_css .= '.load-button:hover {background: #509034;background: linear-gradient(to bottom, #509034, #356023);}' . "\n";
		} 
		else {
			$custom_css .= '.load-button {background: #' . $theme_details['custom_theme_color'] . ';background: linear-gradient(to bottom, #' . $theme_details['custom_theme_color'] . ', #' . $theme_details['custom_theme_color'] . ');}' . "\n";
			$custom_css .= '.load-button:hover {background: #' . $theme_details['custom_theme_color'] . ';background: linear-gradient(to bottom, #' . $theme_details['custom_theme_color'] . ', #' . $theme_details['custom_theme_color'] . ');}' . "\n";
		}
	}

	// Background 
	if ( !empty($theme_details['background_theme_color']) ){
		$background_css = 'body {background: #' . $theme_details['background_theme_color'] . ';}' . "\n";
		$background_css .= '#back-mid-header {background: #' . $theme_details['background_theme_color'] . ';}' . "\n";
		$background_css .= '.navbar-default {background: #' . $theme_details['background_theme_color'] . ';}' . "\n";
		$background_css .= '#content-menu {background: #' . $theme_details['background_theme_color'] . ';}' . "\n";

		if (strtolower($theme_details['background_theme_color']) == 'ffffff') { 
			$background_css .= '.navbar-default .navbar-collapse, .navbar-default .navbar-form {border-top-left-radius: 5px;-moz-border-top-left-radius: 5px;-webkit-border-top-left-radius: 5px;border-top-right-radius: 5px;-moz-border-top-right-radius: 5px;-webkit-border-top-right-radius: 5px;}';
			$background_css .= '#bio-blog-wrapper-post {background: none repeat scroll 0% 0% rgb(252, 252, 252);}';
			$background_css .= '#custom-bio-wrapper {background: none repeat scroll 0% 0% rgb(255, 255, 255);}';
			$background_css .= '#search_models {background: #FEFEFE;}';
		} 
		else if (strtolower($theme_details['background_theme_color']) == '1d1d1d') { 
			$background_css .= '.navbar-default .navbar-collapse, .navbar-default .navbar-form {border-top-left-radius: 5px;-moz-border-top-left-radius: 5px;-webkit-border-top-left-radius: 5px;border-top-right-radius: 5px;-moz-border-top-right-radius: 5px;-webkit-border-top-right-radius: 5px;}';
			$background_css .= '#bio-blog-wrapper-post {background: none;}';
			$background_css .= '#custom-bio-wrapper {background: none;}';
		} 
		else {
			$background_css .= '.navbar-default .navbar-collapse, .navbar-default .navbar-form {border-top-left-radius: 0px;-moz-border-top-left-radius: 0px;-webkit-border-top-left-radius: 0px;border-top-right-radius: 0px;-moz-border-top-right-radius: 0px;-webkit-border-top-right-radius: 0px;}';
			$background_css .= '#bio-blog-wrapper-post {background: none repeat scroll 0% 0% #' . $theme_details['background_theme_color'] . ';}';
			$background_css .= '#custom-bio-wrapper {background: none repeat scroll 0% 0% #' . $theme_details['background_theme_color'] . ';}';
			$background_css .= '#search_models {background: #' . $theme_details['background_theme_color'] . ';}';
		}
	}

	// Header bar
	if ( !empty($theme_details['header_bar_color']) ){
		$header_bar_css = '.navbar-default .navbar-collapse, .navbar-default .navbar-form {background: #' . $theme_details['header_bar_color'] . ';border: 1px solid #' . $theme_details['header_bar_color'] . ';}.navbar-default {border-bottom: 5px solid #' . $theme_details['header_bar_color'] . ';}';
		$header_bar_css .= '#centered-menu ul ul {background: #' . $theme_details['header_bar_color'] . ';}';
		$header_bar_css .= '#centered-menu ul ul a {background: none repeat scroll 0% 0% #' . $theme_details['header_bar_color'] . ';}';
	}

	// Thumbs Background
	if ( !empty($theme_details['thumb_back_color']) ){
		$thumbs_back_css = '.text-overlay {background: #' . $theme_details['thumb_back_color'] . ';}';
	}

	// Thumbs Link
	if ( !empty($theme_details['thumb_link_color']) ){
		$thumbs_link_css = '.text-overlay .model-name-limit {color: #' . $theme_details['thumb_link_color'] . ';}';
		$thumbs_link_css .= '.text-overlay .model-name-limit-gals {color: #' . $theme_details['thumb_link_color'] . ';}';
	}

	// Thumbs Text
	if ( !empty($theme_details['thumb_text_color']) ){
		$thumbs_text_css = '.text-overlay #model-age {color: #' . $theme_details['thumb_text_color'] . ';}';
		$thumbs_text_css .= '.text-overlay #model-view {color: #' . $theme_details['thumb_text_color'] . ';}';
	}

	// Bio Background
	if ( !empty($theme_details['bio_back_color']) ){
		$bio_back_css = '.model-bio-wrapper-top {background-color: #' . $theme_details['bio_back_color'] . ';}';
		$bio_back_css .= '.model-bio-wrapper {background-color: #' . $theme_details['bio_back_color'] . ';}';
	}

	// Footer Background
	if ( !empty($theme_details['footer_back_color']) ){
		$footer_back_css = '#site-generator {background-color: #' . $theme_details['footer_back_color'] . ';}';
		$footer_back_css .= '.footer {background-color: #' . $theme_details['footer_back_color'] . ';}';
	}

	// Footer Text
	if ( !empty($theme_details['footer_text_color']) ){
		$footer_text_css = '.footer-copy {color: #' . $theme_details['footer_text_color'] . ';}';
		$footer_text_css .= '.footer-warning {color: #' . $theme_details['footer_text_color'] . ';}';
	}

	// Site Font
	if ( !empty($theme_details['site_font']) ){
		$site_font_css .= 'body {font-family: ' . $theme_details['site_font'] . ';}';
		$site_font_css .= '#quick-search ::-webkit-input-placeholder {font-family: ' . $theme_details['site_font'] . ';}';
		$site_font_css .= '#quick-search ::-moz-placeholder {font-family: ' . $theme_details['site_font'] . ';}';
		$site_font_css .= '#quick-search :-ms-input-placeholder {font-family: ' . $theme_details['site_font'] . ';}';
		$site_font_css .= '#quick-search :-moz-placeholder {font-family: ' . $theme_details['site_font'] . ';}';
		$site_font_css .= '.intro-text {font-family: ' . $theme_details['site_font'] . ';}';
		$site_font_css .= 'h1.top-title {font-family: ' . $theme_details['site_font'] . ';}';
		$site_font_css .= 'h2.recent-title {font-family: ' . $theme_details['site_font'] . ';}';
		$site_font_css .= 'span.text-footer, span.text-header {font-family: ' . $theme_details['site_font'] . ';}';
		$site_font_css .= '#site-generator {font-family: ' . $theme_details['site_font'] . ';}';
		$site_font_css .= '.bio-blog-title {font-family: ' . $theme_details['site_font'] . ';}';
		$site_font_css .= 'h1.entry-title {font-family: ' . $theme_details['site_font'] . ';}';
		$site_font_css .= '.text-footer-wrapper {font-family: ' . $theme_details['site_font'] . ';}';
		$site_font_css .= 'span.text-footer, span.text-header {font-family: ' . $theme_details['site_font'] . ';}';
		$site_font_css .= '#main-text-wrap-iframe {font-family: ' . $theme_details['site_font'] . ';}';
		$site_font_css .= '#footer-links a {font-family: ' . $theme_details['site_font'] . ';}';
		$site_font_css .= '.text-overlay #model-name {font-family: ' . $theme_details['site_font'] . ';}';
		$site_font_css .= '.text-overlay #model-age {font-family: ' . $theme_details['site_font'] . ';}';
		$site_font_css .= '.text-overlay #model-view {font-family: ' . $theme_details['site_font'] . ';}';
	}

	// Logo Font
	if ( !empty($theme_details['logo_font']) ){
		$logo_font_css = '.logo-img-wrapper a {font-family: ' . $theme_details['logo_font'] . ';}';
		$logo_font_css .= '.navbar-default .navbar-brand {font-family: ' . $theme_details['logo_font'] . ';}';
	}

	// Output CSS
	echo "\n" . '<style>' . "\n";
	echo $site_font_css . "\n";
	echo $logo_font_css . "\n";
	echo $custom_css . "\n";
	echo $background_css . "\n";
	echo $header_bar_css . "\n";
	echo $thumbs_back_css . "\n";
	echo $thumbs_link_css . "\n";
	echo $thumbs_text_css . "\n";
	echo $bio_back_css . "\n";
	echo $footer_back_css . "\n";
	echo $footer_text_css . "\n";
	echo '</style>' . "\n";
}

?>