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
 * @copyright 2016 Cam Site Builder Software
 * @license See license agreement in license.txt
 * @version 2.10
 * @link http://www.roboscripts.net/
 * @file available since Release 1.00
 */

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                      (1) Function to get online models                         //
//                                                                                //
//                          - @global variable $maindb                            //
//                          - @return true or false;                              //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function get_online_models()
{
	global $maindb;

	// [0] -  Select mu settings
	$mures = mysqli_query($maindb, "SELECT is_multi FROM mu_settings WHERE entry_id='1'");
	$mu_detail = mysqli_fetch_assoc($mures);
	$is_multi = $mu_detail['is_multi'];

	if ($is_multi == 1){

		// [1] -  Select script settings
		$scrtmures = mysqli_query($maindb, "SELECT affiliate_url FROM mu_site_settings WHERE entry_id='2'");
		$script_mu_detail = mysqli_fetch_assoc($scrtmures);
		$affiliate_id = $script_mu_detail['affiliate_url'];

		// [1] -  Select script settings
		$scrtres = mysqli_query($maindb, "SELECT use_https FROM cb_script_settings WHERE entry_id='1'");
		$script_detail = mysqli_fetch_assoc($scrtres);
		$use_https = $script_detail['use_https'];
	}
	else {
		// [1] -  Select script settings
		$scrtres = mysqli_query($maindb, "SELECT affiliate_url, use_https FROM cb_script_settings WHERE entry_id='1'");
		$script_detail = mysqli_fetch_assoc($scrtres);
		$affiliate_id = $script_detail['affiliate_url'];
		$use_https = $script_detail['use_https'];
	}

	// Mysql DB failsafe
	if (!$scrtres || !mysqli_num_rows($scrtres) || empty($affiliate_id)) {
		echo "No script settings found\n";
		cb_write_errors('No script settings found', 'cb.online.php');
		return false;
	}

	// if HTTPS
	if ($use_https == 1){

		// API Url
		$url = 'https://ssl-tools.bongacams.com/promo.php?c=' . $affiliate_id . '&lang=en&&type=api&api_v=1&api_type=xml&categories[]=female&categories[]=male&categories[]=transsexual';
	}
	else {
		// API Url
		$url = 'http://tools.bongacams.com/promo.php?c=' . $affiliate_id . '&lang=en&type=api&api_type=xml&categories[]=female&categories[]=male&categories[]=transsexual';
	}

	echo "\n=================================\n";
	echo "Fetching: $url \n";
	echo "=================================\n";

	$curl = curl_init();
	curl_setopt ($curl, CURLOPT_URL, $url);
	curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($curl, CURLOPT_TIMEOUT, 45);
	curl_setopt($curl, CURLOPT_HTTPHEADER, array (
	'Content-Type: application/xml; charset=utf-8',
	));
	$result = curl_exec($curl);
	$info = curl_getinfo($curl, CURLINFO_HTTP_CODE);
	$code = $info;
	curl_close ($curl);

	if($code != 200){
		echo "BongaCams API unreachable\n";
		cb_write_messages('BongaCams API unreachable', 'cb.online.php');
     		return false;
	}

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

		$array_model = array();

		//////////////////////////////////
		//  CHECK TWEET BY MODELS TABLE //
		//////////////////////////////////
	
		$array_model = null;
		$cntres = null;
		$model_detail = null;

		// [1] -  Select model array
		$cntres = mysqli_query($maindb, "SELECT model_name FROM cb_tweet_by_models");
		while ($model_detail = mysqli_fetch_array($cntres)) {
			$array_model[] = $model_detail['model_name'];
		}

		// Mysql DB failsafe
		if (!$cntres || !mysqli_num_rows($cntres)) {
			echo "No online tweet by models found\n";
			cb_write_messages('No online tweet by models found', 'cb.online.php');
			return false;
		}

		// Set variables
		$count_online = 1;
		$count_offline = 1;
		$current_time = time();

		foreach($performers as $items){

			if(isset($items->username)){

				$start_time = time();
				if(in_array($items->username, $array_model)){

    					echo "[2] - ONLINE - [{$count_online}] - Name: " . $items->username."\n";

					// Update online models
					mysqli_query($maindb, "UPDATE cb_tweet_by_models SET is_offline='0', is_online='1', last_online_time='$current_time', last_checked='$current_time' WHERE model_name='$items->username'");

					$count_online++;
				}
				else {

    					//echo "[2] - OFFLINE [{$count_offline}] - Name: " . $items->username."\n";

					// Update offline models
					mysqli_query($maindb, "UPDATE cb_tweet_by_models SET is_offline='1', last_offline_time='$current_time', is_online='0', last_checked='$current_time' WHERE model_name='$items->username'");

					$count_offline++;
				}
			}
		}

		// Calculate run time
		$run_time = time() - $current_time;
    		echo "\nRun Time: " . $run_time."\n";

		// Update offline models not found
		mysqli_query($maindb, "UPDATE cb_tweet_by_models SET is_offline='1', last_offline_time='$current_time', last_checked='$current_time' WHERE is_online='0' AND last_offline_time < '".(time() - 300)."'");

		// Update online models not found
		mysqli_query($maindb, "UPDATE cb_tweet_by_models SET is_online='0', is_offline='1', last_offline_time='$current_time', last_checked='$current_time' WHERE is_online='1' AND last_checked < '".(time() - $run_time)."'");

		// Update last checked
		mysqli_query($maindb, "UPDATE cb_tweet_by_models SET last_checked='$current_time'");
	}

	return true;
}

?>