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
 * @version 2.00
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
	$array_api = array();

	// API Url
	$url = 'http://affiliate.streamate.com/SMLive/SMLResult.xml';

	echo "\n=================================\n";
	echo "[1] - Fetching: $url \n";
	echo "=================================\n";

	$curlData = '<?xml version="1.0" encoding="UTF-8"?>
	<SMLQuery>
	<Options MaxResults="500" />
	<AvailablePerformers Exact="true">
	<Include>
	</Include>
	<Constraints>
	<StreamType>live</StreamType>
       <Gender>f,ff,m,mm,mf</Gender>
	</Constraints>
	</AvailablePerformers>
	</SMLQuery>';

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

	// Parse XML file
	$xml = simplexml_load_string($result);
	$data = $xml->AvailablePerformers;
	$performers = $data->Performer;

	if (isset($performers['Name'])){
		foreach($performers as $item){
			if (isset($item['Name'])){
				$array_api[] = $item['Name'];
			}
		}
	}

	echo "\n=================================\n";
	echo "[2] - Fetching: $url \n";
	echo "=================================\n";

	$curlData = '<?xml version="1.0" encoding="UTF-8"?>
	<SMLQuery>
	<Options MaxResults="500" />
	<AvailablePerformers Exact="true">
	<Include>
	</Include>
	<Constraints>
	<StreamType>live</StreamType>
       <Gender>shm,tm2f,tf2m</Gender>
	</Constraints>
	</AvailablePerformers>
	</SMLQuery>';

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

	// Parse XML file
	$xml = simplexml_load_string($result);
	$data = $xml->AvailablePerformers;
	$performers = $data->Performer;

	if (isset($performers['Name'])){
		foreach($performers as $item){
			if (isset($item['Name'])){
				$array_api[] = $item['Name'];
			}
		}
	}

	if(count($array_api) < 1){
		echo "Streamate API unreachable\n";
		cb_write_messages('Streamate API unreachable', 'cb.online.php');
     		return false;
	}

	// Clean array
	$array_api = array_unique($array_api);
	$array_api = array_values($array_api);

	if (count($array_api) > 0){

		global $maindb;
		$array_model = array();

		//////////////////////////////////
		//  CHECK TWEET BY MODELS TABLE //
		//////////////////////////////////
	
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

		foreach($array_api as $items){

			if(!empty($items)){

				$start_time = time();
				if(in_array($items, $array_model)){

    					echo "[2] - ONLINE - [{$count_online}] - Name: " . $items."\n";

					// Update online models
					mysqli_query($maindb, "UPDATE cb_tweet_by_models SET is_offline='0', is_online='1', last_online_time='$current_time', last_checked='$current_time' WHERE model_name='$items'");

					$count_online++;
				}
				else {

    					//echo "[2] - OFFLINE [{$count_offline}] - Name: " . $items."\n";

					// Update offline models
					mysqli_query($maindb, "UPDATE cb_tweet_by_models SET is_offline='1', last_offline_time='$current_time', is_online='0', last_checked='$current_time' WHERE model_name='$items'");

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