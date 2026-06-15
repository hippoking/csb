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
//                        (1) Function to download images                         //
//                                                                                //
//                          - @param string $url                                  //
//                          - @param string $file_path                            //
//                          - @return and download image to path;                 //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_create_item_list($list_array)
{
	// Set list
	$i = 0;
	$num_items = count($list_array);
	foreach($list_array as $items){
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
//                      (1) Function to get online models                         //
//                                                                                //
//                          - @global variable $maindb                            //
//                          - @return true or false;                              //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function get_online_models()
{
	global $maindb;
	$array_model = array();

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

	// Create model list
	$list = cb_create_item_list($array_model);

	if (!empty($list)){

		// API Url
		$url = 'http://promo.awempire.com/model_status/index.php?&performerId=' . $list . '&responseFormat=xml';

		echo "\n=================================\n";
		echo "[2] - Fetching: http://promo.awempire.com/model_status/index.php?&performerId=&responseFormat=xml \n";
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
			echo "Livejasmin API unreachable\n";
			cb_write_messages('Livejasmin API unreachable', 'cb.online.php');
     			return false;
		}

		// Parse XML file
		$xml = simplexml_load_string($result);
		$performers = $xml->data->models->model;
		$status = $xml->status;
	}

	if (!empty($performers) && $status == 'OK'){

		//////////////////////////////
		//      CHECK TBM TABLE     //
		//////////////////////////////

		if (count($array_model) > 0){

			// Set variables
			$count_online = 1;
			$count_offline = 1;
			$current_time = time();

			foreach($performers as $items){

				// Get model's name & status
				$model_name =  $items->performerId;
				$model_status = trim($items->status);

				if(isset($model_name) && isset($model_status)){

					$start_time = time();
					if($model_status !== 'offline'){

    						echo "[2] - ONLINE - [{$count_online}] - Name: " . $model_name ."\n";

						// Update online models
						mysqli_query($maindb, "UPDATE cb_tweet_by_models SET is_offline='0', is_online='1', last_online_time='$current_time', last_checked='$current_time' WHERE model_name='$model_name'");

						$count_online++;
					}
					else {

    						//echo "[2] - OFFLINE [{$count_offline}] - Name: " . $model_name ."\n";

						// Update offline models
						mysqli_query($maindb, "UPDATE cb_tweet_by_models SET is_offline='1', last_offline_time='$current_time', is_online='0', last_checked='$current_time' WHERE model_name='$model_name'");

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
	}

	return true;
}

?>