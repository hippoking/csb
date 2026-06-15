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

function cb_create_item_list_at($items, $first, $second)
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

function country_code_to_country_at($code)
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

function get_string_between_cnt($string, $start, $end)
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

function convert_to_cm_at($inches) 
{
	return number_format((($inches * 2.54) / 100), 1, '.', '');
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function convert_to_feet_at($inches) 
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

function convert_pounds_to_kilograms_at($pounds)
{
	$kilograms = number_format(($pounds * 0.45359237), 0);
	return $kilograms;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_convert_sm_gender_categories($items)
{	
	if ($items['Ethnicity'][0] == 'asian' && ($items['Gender'][0] == 'f' || $items['Gender'][0] == 'ff')){
		return 'asian-girls';
	}

	if (strpos($items['Fetishes'][0], 'anal')!==false && ($items['Gender'][0] == 'f' || $items['Gender'][0] == 'ff')){
		return 'anal-sex';
	}

	if ($items['Age'][0] >= 21 && $items['Age'][0] <= 35 && $items['Weight'][0] >= 70 && $items['Weight'][0] <= 120 && ($items['Gender'][0] == 'f' || $items['Gender'][0] == 'ff')){
		return 'babes';
	}

	if ($items['Build'][0] == 'bbw' && ($items['Gender'][0] == 'f' || $items['Gender'][0] == 'ff')){
		return 'bbw';
	}

	if ((strpos($items['CupSize'][0], 'e')!==false || strpos($items['CupSize'][0], 'f')!==false || strpos($items['CupSize'][0], 'g')!==false) && ($items['Gender'][0] == 'f' || $items['Gender'][0] == 'ff')){
		return 'big-tits';
	}

	if ($items['HairColor'][0] == 'blond' && ($items['Gender'][0] == 'f' || $items['Gender'][0] == 'ff')){
		return 'blonde-girls';
	}

	if ((strpos($items['Fetishes'][0], 'bdsm')!==false || strpos($items['Fetishes'][0], 'dominant')!==false || strpos($items['Fetishes'][0], 'femdom')!==false) && ($items['Gender'][0] == 'f' || $items['Gender'][0] == 'ff')){
		return 'bondage';
	}

	if ($items['HairColor'][0] == 'brown' && ($items['Gender'][0] == 'f' || $items['Gender'][0] == 'ff')){
		return 'brunette-girls';
	}

	if ($items['Age'][0] >= 21 && $items['Age'][0] <= 30 && $items['Weight'][0] >= 70 && $items['Weight'][0] <= 120 && ($items['Gender'][0] == 'f' || $items['Gender'][0] == 'ff')){
		return 'co-eds';
	}

	if ($items['Gender'][0] == 'mf'){
		return 'straight-couples';
	}

	if ($items['Build'][0] == 'curvaceous' && ($items['Gender'][0] == 'f' || $items['Gender'][0] == 'ff')){
		return 'curvy';
	}

	if ($items['Ethnicity'][0] == 'ebony' && ($items['Gender'][0] == 'f' || $items['Gender'][0] == 'ff')){
		return 'ebony-girls';
	}

	if (strpos($items['Fetishes'][0], 'feet')!==false && ($items['Gender'][0] == 'f' || $items['Gender'][0] == 'ff')){
		return 'feet-fetish';
	}

	if ($items['Age'][0] >= 51 && ($items['Gender'][0] == 'f' || $items['Gender'][0] == 'ff')){
		return 'granny';
	}

	if ($items['Gender'][0] == 'g'){
		return 'group-sex';
	}

	if ($items['PubicHair'][0] == 'hairy' && ($items['Gender'][0] == 'f' || $items['Gender'][0] == 'ff')){
		return 'hairy-girls';
	}

	if ($items['Theme'][0] == 'housewives' && ($items['Gender'][0] == 'f' || $items['Gender'][0] == 'ff')){
		return 'housewives';
	}

	if ((strpos($items['CupSize'][0], 'h')!==false || strpos($items['CupSize'][0], 'i')!==false || strpos($items['CupSize'][0], 'j')!==false || strpos($items['CupSize'][0], 'k+')!==false) && ($items['Gender'][0] == 'f' || $items['Gender'][0] == 'ff')){
		return 'huge-tits';
	}

	if ($items['Ethnicity'][0] == 'hispanic' && ($items['Gender'][0] == 'f' || $items['Gender'][0] == 'ff')){
		return 'latin-girls';
	}

	if (strpos($items['Fetishes'][0], 'leather')!==false && ($items['Gender'][0] == 'f' || $items['Gender'][0] == 'ff')){
		return 'leather';
	}

	if ($items['Gender'][0] == 'ff'){
		return 'lesbian-couples';
	}

	if ($items['Age'][0] >= 30 && $items['Age'][0] <= 50 && ($items['Gender'][0] == 'f' || $items['Gender'][0] == 'ff')){
		return 'mature-women';
	}

	if ((strpos($items['CupSize'][0], 'c')!==false || strpos($items['CupSize'][0], 'd')!==false) && ($items['Gender'][0] == 'f' || $items['Gender'][0] == 'ff')){
		return 'medium-tits';
	}

	if ($items['Build'][0] == 'muscular' && ($items['Gender'][0] == 'f' || $items['Gender'][0] == 'ff')){
		return 'muscle-girls';
	}

	if ($items['Theme'][0] == 'nonnude' && ($items['Gender'][0] == 'f' || $items['Gender'][0] == 'ff')){
		return 'girlfriends';
	}

	if ($items['Build'][0] == 'petite' && ($items['Gender'][0] == 'f' || $items['Gender'][0] == 'ff')){
		return 'petite-girls';
	}

	if ($items['Theme'][0] == 'pornstar' && ($items['Gender'][0] == 'f' || $items['Gender'][0] == 'ff')){
		return 'pornstars';
	}

	if ($items['Theme'][0] == 'pregnancy' && ($items['Gender'][0] == 'f' || $items['Gender'][0] == 'ff')){
		return 'pregnant-women';
	}

	if ($items['HairColor'][0] == 'red' && ($items['Gender'][0] == 'f' || $items['Gender'][0] == 'ff')){
		return 'redhead-girls';
	}

	if ($items['PubicHair'][0] == 'bald' && ($items['Gender'][0] == 'f' || $items['Gender'][0] == 'ff')){
		return 'shaved';
			}

	if ((strpos($items['CupSize'][0], 'a')!==false || strpos($items['CupSize'][0], 'b')!==false) && ($items['Gender'][0] == 'f' || $items['Gender'][0] == 'ff')){
		return 'small-tits';
	}

	if (strpos($items['Fetishes'][0], 'smoking')!==false && ($items['Gender'][0] == 'f' || $items['Gender'][0] == 'ff')){
		return  'smoking-cigars';
	}

	if ($items['Age'][0] >= 18 && $items['Age'][0] <= 21 && $items['Weight'][0] >= 70 && $items['Weight'][0] <= 120 && ($items['Gender'][0] == 'f' || $items['Gender'][0] == 'ff')){
		return 'teen-girls';
	}

	if ($items['Theme'][0] == 'toys' && ($items['Gender'][0] == 'f' || $items['Gender'][0] == 'ff')){
		return 'girls-with-toys';
	}

	if ($items['Gender'][0] == 'tm2f' || $items['Gender'][0] == 'tf2m'){
		return 'trannys';
	}

	if ($items['Gender'][0] == 'shm'){
		return 'shemales';
	}

	if ($items['PubicHair'][0] == 'trimmed' && ($items['Gender'][0] == 'f' || $items['Gender'][0] == 'ff')){
		return 'trimmed';
	}

	if ($items['Ethnicity'][0] == 'caucasian' && ($items['Gender'][0] == 'f' || $items['Gender'][0] == 'ff')){
		return 'white-girls';
	}

	if ($items['Theme'][0] == 'alternative' && $items['Gender'][0] == 'm'){
		return 'alternative';
	}

	if (strpos($items['Fetishes'][0], 'anal')!==false && $items['Gender'][0] == 'm'){
		return 'anal-guys';
	}

	if ($items['Ethnicity'][0] == 'asian' && $items['Gender'][0] == 'm'){
		return 'asian-guys';
	}

	if ($items['Build'][0] == 'athletic' && $items['Gender'][0] == 'm'){
		return 'athletic-guys';
	}

	if ((strpos($items['Fetishes'][0], 'bdsm')!==false || strpos($items['Fetishes'][0], 'dominant')!==false || strpos($items['Fetishes'][0], 'femdom')!==false) && $items['Gender'][0] == 'm'){
		return 'BDSM-guys';
	}

	if ($items['Theme'][0] == 'bears' && $items['Gender'][0] == 'm'){
		return 'bears';
	}

	if ((strpos($items['CockSize'][0], 'big')!==false || strpos($items['whoa'][0], 'dominant')!==false) && $items['Gender'][0] == 'm'){
		return 'bigcock';
	}

	if ($items['SexPref'][0] == 'bi' && $items['Gender'][0] == 'm'){
		return 'bi-guys';
	}
	
	if ($items['Ethnicity'][0] == 'ebony' && $items['Gender'][0] == 'm'){
		return 'black-guys';
	}

	if ($items['Theme'][0] == 'daddy' && $items['Gender'][0] == 'm'){
		return 'daddy';
	}

	if ($items['Age'][0] >= 18 && $items['Age'][0] <= 30 && $items['Gender'][0] == 'm'){
		return 'frat-boys';
	}

	if ($items['SexPref'][0] == 'gay' && $items['Gender'][0] == 'm'){
		return 'gay';
	}

	if ($items['Gender'][0] == 'mm'){
		return 'gay-couples';
	}

	if ($items['Theme'][0] == 'nonnude' && $items['Gender'][0] == 'm'){
		return 'guy-friends';
	}

	if ($items['Theme'][0] == 'guynextdoor' && $items['Gender'][0] == 'm'){
		return 'guynextdoor';
	}

	if ($items['Ethnicity'][0] == 'hispanic' && $items['Gender'][0] == 'm'){
		return 'latino';
	}

	if ($items['Age'][0] >= 30 && $items['Age'][0] <= 50 && $items['Gender'][0] == 'm'){
		return 'mature';
	}

	if ($items['Build'][0] == 'muscular' && $items['Gender'][0] == 'm'){
		return 'muscle-men';
	}

	if ($items['SexPref'][0] == 'straight' && $items['Gender'][0] == 'm'){
		return 'straight-guys';
	}

	if ($items['Circumcised'][0] == 'uncut' && $items['Gender'][0] == 'm'){
		return 'uncut';
	}

	return 'babes';
}

?>