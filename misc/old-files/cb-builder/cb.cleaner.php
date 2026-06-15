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

function cb_validate_cron_backup_file() 
{

	$cron_file = dirname(__FILE__) . '/data/cleaner.dat';
	$max_time = RUN_TIME * 60;
	$left_time = number_format(RUN_TIME - (time() - filemtime($cron_file)) / 60, 1);

	if (file_exists($cron_file)){

		if(time() - $max_time > filemtime($cron_file)){

			// Save file
			file_put_contents(dirname(__FILE__) . '/data/cleaner.dat', time());

			return true;
		}

		echo "\n=================================\n";
		echo "[cleaner] - Stopping - Too soon to run! \n";
		echo "Time left before next run: $left_time m\n";
		echo "=================================\n";

		return false;
	}
	else {
		// Save file
		file_put_contents(dirname(__FILE__) . '/data/cleaner.dat', time());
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

function cb_create_backup_files($data, $compress, $auto_urls)
{
	global $maindb;

	// Model tabel
	$dt['entry_id'] = $data['entry_id'];
	$dt['blog_id'] = $data['blog_id'];
	$dt['model_name'] = $data['model_name'];
	$dt['model_category'] = $data['model_category'];
	$dt['model_orientation'] = $data['model_orientation'];
	$dt['model_room_url'] = $data['model_room_url'];
	$dt['model_thumbnail'] = $data['model_thumbnail'];
	$dt['model_img_path'] = $data['model_img_path'];
	$dt['model_status'] = $data['model_status'];
	$dt['model_bio_age'] = $data['model_bio_age'];
	$dt['model_bio_gender'] = $data['model_bio_gender'];
	$dt['model_bio_country'] = $data['model_bio_country'];
	$dt['model_bio_display_name'] = $data['model_bio_display_name'];
	$dt['model_bio_spoken_languages'] = $data['model_bio_spoken_languages'];
	$dt['model_bio_birthday'] = $data['model_bio_birthday'];
	$dt['model_bio_current_show'] = $data['model_bio_current_show'];
	$dt['model_bio_is_new'] = $data['model_bio_is_new'];
	$dt['model_bio_num_followers'] = $data['model_bio_num_followers'];
	$dt['model_bio_is_hd'] = $data['model_bio_is_hd'];
	$dt['model_bio_content'] = $data['model_bio_content'];
	$dt['model_bio_chat_room_url'] = $data['model_bio_chat_room_url'];
	$dt['model_bio_chat_room_url_revshare'] = $data['model_bio_chat_room_url_revshare'];
	$dt['model_bio_iframe_embed'] = $data['model_bio_iframe_embed'];
	$dt['model_bio_iframe_embed_revshare'] = $data['model_bio_iframe_embed_revshare'];
	$dt['model_bio_tags'] = $data['model_bio_tags'];
	$dt['model_was_used'] = $data['model_was_used'];
	$dt['model_with_blog'] = $data['model_with_blog'];
	$dt['spinned_url'] = $data['spinned_url'];
	$dt['spinned_title'] = $data['spinned_title'];
	$dt['spinned_content'] = $data['spinned_content'];
	$dt['gallery_click_text'] = $data['gallery_click_text'];
	$dt['was_spinned'] = $data['was_spinned'];
	$dt['cannot_spin'] = $data['cannot_spin'];

	// [1] -  Select galleries details
	$query = "SELECT * FROM cb_galleries WHERE model_id='$data[entry_id]'";
	$cntres = mysqli_query($maindb, $query);
	$gal_detail = mysqli_fetch_assoc($cntres);

	// Galleries table
	$dt['gallery_name'] = $gal_detail['gallery_name'];
	$dt['gallery_title'] = $gal_detail['gallery_title'];
	$dt['gallery_content'] = $gal_detail['gallery_content'];
	$dt['gallery_click_link'] = $gal_detail['gallery_click_link'];
	$dt['gallery_click_text'] = $gal_detail['gallery_click_text'];

	// JSON encode the file
	$file_content = json_encode($dt);

	// Failsafe
	if (strlen($file_content) == 4){
		return false;
	}

	// Set file name
	if (!empty($data['gallery_name']) && !empty($data['gallery_title'])){
		$file_name = base64_encode($data['gallery_name']) . '.info';
	}
	else if ($auto_urls == 1 && !empty($data['spinned_url']) && !empty($data['spinned_title'])){

		$file_names = base64_encode($data['spinned_url']);

		if (strlen($file_names) > 240){
			$file_name = 'zagbdftrvds.info';
		}
		else {
			$file_name = base64_encode($data['spinned_url']) . '.info';
		}
	}
	else {
		$file_name = base64_encode($data['model_name']) . '.info';
	}

	// If compress
	if ($compress == 1){
		$file_content = gzcompress($file_content, 6);
	}

	// Set path to file
	$path_to_file = dirname(__FILE__) . '/data/backup/' . $file_name;

	if (DO_NOT_OVERWRITE && !file_exists($path_to_file)){
		
		// Save file
		$result = file_put_contents(dirname(__FILE__) . '/data/backup/' . $file_name, $file_content);

		// Failsafe
		if (!$result){
			return false;
		}
	}
	else if (!DO_NOT_OVERWRITE){

		// Save file
		$result = file_put_contents(dirname(__FILE__) . '/data/backup/' . $file_name, $file_content);

		// Failsafe
		if (!$result){
			return false;
		}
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

function cb_clean_database()
{
	// Check status function
	if (!check_db_cleaner_status('1')){
		echo "\nNo cleaning!\n";
		return false;
	}

	// Check cron file status
	if (!cb_validate_cron_backup_file()){
		return false;
	}

	global $maindb;

	// [1] -  Select script settings
	$scrtres = mysqli_query($maindb, "SELECT display_auto_urls, delete_delay, create_backup_files, compress_backup_files FROM cb_script_settings WHERE entry_id='1'");
	$script_detail = mysqli_fetch_assoc($scrtres);

	// Set variables
	$display_auto_urls = $script_detail['display_auto_urls'];
	$delete_delay = $script_detail['delete_delay'];
	$create_backup_files = $script_detail['create_backup_files'];
	$compress_backup_files = $script_detail['compress_backup_files'];

	// Mysql DB failsafe
	if (!$scrtres || !mysqli_num_rows($scrtres) || !is_numeric($display_auto_urls) || !is_numeric($delete_delay) || !is_numeric($create_backup_files) || !is_numeric($compress_backup_files)) {
		echo "No script settings found\n";
		cb_write_errors('No script settings found', 'cb.cleaner.php');
		return false;
	}

	// Set max delay
	$current_time = time();
	$max_delete_time = $current_time - $delete_delay;

	// [2] -  Select model details
	$query = "SELECT * FROM cb_aggregator_content WHERE model_last_checked < $max_delete_time AND cam_site='1' ORDER BY model_last_checked ASC LIMIT 2000";
	$cntres = mysqli_query($query, $maindb);

	// Mysql DB failsafe
	if (!$cntres || !mysqli_num_rows($cntres)) {
		echo "No models to delete found\n";
		cb_write_errors('No models to delete found', 'cb.cleaner.php');
		return false;
	}

	// Start deleting
	$count = 0;
	while ($model_detail = mysqli_fetch_array($cntres)) {

		$count++;

		if ($create_backup_files == 1){

			if (cb_create_backup_files($model_detail, $compress_backup_files, $display_auto_urls)){

    				echo "[{$count}] - Backup Created & Deleting: " . $model_detail['model_name'] ."\n";

				mysqli_query($maindb, "DELETE FROM cb_aggregator_content WHERE entry_id='$model_detail[entry_id]'");
			}
			else {
				echo "Unable to create backup file\n";
				cb_write_errors('Unable to create backup file', 'cb.cleaner.php');
				return false;
			}
		}
		else {
    			echo "[{$count}] - Deleting: " . $model_detail['model_name'] ."\n";

			mysqli_query($maindb, "DELETE FROM cb_aggregator_content WHERE entry_id='$model_detail[entry_id]'");
		}
	}

	return true;
}

?>