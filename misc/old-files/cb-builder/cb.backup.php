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

function cb_validate_cron_backup_files() 
{
	$cron_file = dirname(__FILE__) . '/data/backup.dat';
	$max_time = BACKUP_TIME * 60;
	$left_time = number_format(BACKUP_TIME - (time() - filemtime($cron_file)) / 60, 1);

	if (file_exists($cron_file)){

		if(time() - $max_time > filemtime($cron_file)){

			// Save file
			file_put_contents(dirname(__FILE__) . '/data/backup.dat', time());

			return true;
		}

		echo "\n=================================\n";
		echo "[backup] - Stopping - Too soon to run! \n";
		echo "Time left before next run: $left_time m\n";
		echo "=================================\n";

		return false;
	}
	else {
		// Save file
		file_put_contents(dirname(__FILE__) . '/data/backup.dat', time());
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

function cb_delete_backup_files()
{
	// Check cron file status
	if (!cb_validate_cron_backup_files()){
		return false;
	}

	global $maindb;

	// [1] -  Select script settings
	$scrtres = mysqli_query($maindb, "SELECT create_backup_files, max_number_backup_files FROM cb_script_settings WHERE entry_id='1'");
	$script_detail = mysqli_fetch_assoc($scrtres);
	$create_backup_files = $script_detail['create_backup_files'];
	$max_number_backup_files = $script_detail['max_number_backup_files'];

	// Mysql DB failsafe
	if (!$scrtres || !mysqli_num_rows($scrtres) || !is_numeric($create_backup_files) || empty($max_number_backup_files)) {
		echo "\nNo script settings found\n";
		cb_write_errors('No script settings found', 'cb.cache.php');
		return false;
	}

	// Validate
	if ($create_backup_files != 1) {
		echo "\nNo backup files!\n";
		return false;
	}

	// Validate
	if ($max_number_backup_files == 1) {
		echo "\nNo backup files limit!\n";
		return false;
	}

	// Delete backup files
	$count = 0;
	$directory_backup = dirname(__FILE__) . '/data/backup';
	$files = scandir($directory_backup);

	foreach($files as $filename){

		if ($count > $max_number_backup_files){
  			echo "[{$count}] - Deleting: $filename\n"; 
			unlink($directory_backup . '/' . $filename);
		}
		else {
  			echo "[{$count}] - File: $filename\n"; 
		}

		$count++;
	}

	return true;
}

?>