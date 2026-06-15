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
 * @copyright 2016 Cam Site Builder
 * @license See license agreement in license.txt
 * @version 2.00
 * @link http://www.roboscripts.net/
 * @file available since Release 1.00
 */

function cb_get_country_code()
{
	// Set IP
	if(!empty($_SERVER['HTTP_CLIENT_IP'])) {
		$ip_adress = $_SERVER['HTTP_CLIENT_IP'];
	} 
	else if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
		$ip_adress = $_SERVER['HTTP_X_FORWARDED_FOR'];
	} 
	else {
		$ip_adress = $_SERVER['REMOTE_ADDR'];
	}

	// Clean
	if (strpos($ip_adress, ',')!==false){
		$split = explode(',', $ip_adress);
		$ip_adress = trim($split[0]);
	}

	if ( function_exists("geoip_country_code_by_name") ){

		// Get PHP version
		$split_v = explode('.', phpversion());
		if (empty($split_v[1])){$split_v[1] = '0';}
		$php_vers = $split_v[0] . '.' . $split_v[1];

		if ($php_vers >= 7.2){
    			$country = geoip_country_code_by_name('', $ip_adress);
		}
		else {
    			$country = geoip_country_code_by_name($ip_adress);
		}
	} 
	else { 
		// Required files
		define('MAD_MAXMIND_DATAFILE_LOCATIONS', dirname(__FILE__) . '/geotargeting/GeoLiteCity.dat');
		require_once dirname(__FILE__) . '/modules/maxmind_php/src/geoipcity.inc';
		require_once dirname(__FILE__) . '/modules/maxmind_php/src/geoipregionvars.php';

		// Get country data
		if (!$gi = geoip_open(MAD_MAXMIND_DATAFILE_LOCATIONS, GEOIP_STANDARD)) {
			$country = '';
		}

		if (!$record = geoip_record_by_addr($gi, $ip_adress)) {
			$country = '';
		}

		$geo_data = array();
		$geo_data['geo_country'] = $record->country_code;
		$geo_data['region'] = $record->region;
		geoip_close($gi);

		// Set country data
		$country = $geo_data['geo_country'];
		$region = $geo_data['region'];
	}

	return array('geo_country' => $country, 'region' => $region);
}


?>