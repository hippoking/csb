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
 * @version 2.20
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

function cb_validate_cron_cache_file() 
{
	$cron_file = dirname(__FILE__) . '/data/cache.dat';
	$max_time = CACHE_TIME * 60;
	$left_time = number_format(CACHE_TIME - (time() - filemtime($cron_file)) / 60, 1);

	if (file_exists($cron_file)){

		if(time() - $max_time > filemtime($cron_file)){

			// Save file
			file_put_contents(dirname(__FILE__) . '/data/cache.dat', time());

			return true;
		}

		echo "\n=================================\n";
		echo "[cache] - Stopping - Too soon to run! \n";
		echo "Time left before next run: $left_time m\n";
		echo "=================================\n";

		return false;
	}
	else {
		// Save file
		file_put_contents(dirname(__FILE__) . '/data/cache.dat', time());
	}

	return true;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                   (3) Function to create new spinned text strings              //
//                                                                                //
//                          - @global variable $maindb                            //
//                          - @param string $type                                 //
//                          - @return true or false;                              //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_clean_cache()
{
	// Check cron file status
	if (!cb_validate_cron_cache_file()){
		return false;
	}

	global $maindb;

	// [1] -  Select theme settings
	$thmres = mysqli_query($maindb, "SELECT cache_gallery FROM cb_theme WHERE entry_id='1'");
	$theme_detail = mysqli_fetch_assoc($thmres);
	$cache_gallery = $theme_detail['cache_gallery'];

	// Mysql DB failsafe
	if (!$thmres || !mysqli_num_rows($thmres) || !is_numeric($cache_gallery)) {
		echo "No script settings found\n";
		cb_write_errors('No theme settings found', 'cb.cache.php');
		return false;
	}

	// Validate
	if ($cache_gallery != 1) {
		echo "\nNo caching!\n";
		return false;
	}

	// [2] -  Select script settings
	$scrtres = mysqli_query($maindb, "SELECT gallery_folder FROM cb_script_settings WHERE entry_id='1'");
	$script_detail = mysqli_fetch_assoc($scrtres);
	$gallery_folder = $script_detail['gallery_folder'];

	// Mysql DB failsafe
	if (!$scrtres || !mysqli_num_rows($scrtres) || empty($gallery_folder)) {
		echo "No script settings found\n";
		cb_write_errors('No script settings found', 'cb.cache.php');
		return false;
	}

	// Clean cache
	$files = glob(dirname(dirname(__FILE__)) . $gallery_folder . 'cache/*');
	foreach($files as $file){
  		if(is_file($file)){
			echo "Deleting: $file\n";
    			unlink($file);
		}
	}

	return true;
}

?>