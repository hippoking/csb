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

function cb_get_search_cam_site_id($id)
{
	global $maindb;

	// [1] -  Select model details
	$mdlres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE (model_name='$id' OR spinned_url='$id') LIMIT 1");
	$model_detail = mysqli_fetch_assoc($mdlres);
	$cam_site = $model_detail['cam_site'];

	return $cam_site;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_validate_model_status($id, $script_detail, $cam_site)
{
	global $use_backup_files;
	$use_backup_files = false;
	global $maindb;

	// Set variables
	$create_backup_files = $script_detail['create_backup_files'];
	$compress_backup_files = $script_detail['compress_backup_files'];

	// [1] -  Select gallery details
	$galres = mysqli_query($maindb, "SELECT * FROM cb_galleries WHERE gallery_name='$id' AND cam_site='$cam_site'");

	// Mysql DB failsafe
	if ($galres && mysqli_num_rows($galres) > 0) {

		$gal_detail = mysqli_fetch_assoc($galres);
		$gallery_title = $gal_detail['gallery_title'];
		$model_name = $gal_detail['model_name'];

		$mdlres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE entry_id='$gal_detail[model_id]' AND cam_site='$cam_site'");

		if (!$mdlres || !mysqli_num_rows($mdlres)) {

			if ($create_backup_files == 1 && $cam_site == 1){

				// Set file name
				$file_name = base64_encode($id) . '.info';

				// If compress
				if ($compress_backup_files == 1){

					$result = gzuncompress(file_get_contents(dirname(dirname(__FILE__)) . '/data/backup/' . $file_name));
				}
				else {
					$result = file_get_contents(dirname(dirname(__FILE__)) . '/data/backup/' . $file_name);
				}

				// JSON decode the file
				$model_detail =  json_decode($result, true);

				// Failsafe
				if (empty($model_detail['model_name']) || $model_detail == null || strlen($model_detail) == '0') {

					$file_name = base64_encode($model_name) . '.info';

					// If compress
					if ($compress_backup_files == 1){

						$result = gzuncompress(file_get_contents(dirname(dirname(__FILE__)) . '/data/backup/' . $file_name));
					}
					else {
						$result = file_get_contents(dirname(dirname(__FILE__)) . '/data/backup/' . $file_name);
					}

					// JSON decode the file
					$model_detail =  json_decode($result, true);

					// Failsafe
					if (empty($model_detail['model_name']) || $model_detail == null || strlen($model_detail) == '0') {

						return array ('model_detail' => '', 'gallery_title' => '', 'custom_content' => '');
					}
				}

				if (!empty($model_detail['spinned_title']) && strtolower($id) != strtolower($model_detail['model_name'])){
					$gallery_title = ucwords($model_detail['spinned_title']);
				}
				else {
					$gallery_title = $id;
				}

				// Set variables
				$use_backup_files = true;

				return array ('model_detail' => $model_detail, 'gallery_title' => $model_detail['gallery_title'], 'custom_content' => $gal_detail);

			}
			else if ($cam_site == 1){

				// Set file name
				$file_name = base64_encode($id) . '.info';

				// If compress
				if ($compress_backup_files == 1){

					$result = gzuncompress(file_get_contents(dirname(dirname(__FILE__)) . '/data/backup/' . $file_name));
				}
				else {
					$result = file_get_contents(dirname(dirname(__FILE__)) . '/data/backup/' . $file_name);
				}

				// JSON decode the file
				$model_detail =  json_decode($result, true);

				// Failsafe
				if (empty($model_detail['model_name']) || $model_detail == null || strlen($model_detail) == '0') {

					$file_name = base64_encode($model_name) . '.info';

					// If compress
					if ($compress_backup_files == 1){

						$result = gzuncompress(file_get_contents(dirname(dirname(__FILE__)) . '/data/backup/' . $file_name));
					}
					else {
						$result = file_get_contents(dirname(dirname(__FILE__)) . '/data/backup/' . $file_name);
					}

					// JSON decode the file
					$model_detail =  json_decode($result, true);

					// Failsafe
					if (empty($model_detail['model_name']) || $model_detail == null || strlen($model_detail) == '0') {

						return array ('model_detail' => '', 'gallery_title' => '', 'custom_content' => '');
					}
				}

				if (!empty($model_detail['spinned_title']) && strtolower($id) != strtolower($model_detail['model_name'])){
					$gallery_title = ucwords($model_detail['spinned_title']);
				}
				else {
					$gallery_title = $id;
				}

				if (!empty($model_detail) && !empty($model_detail['gallery_title']) && !empty($gal_detail)){

					// Set variables
					$use_backup_files = true;

					return array ('model_detail' => $model_detail, 'gallery_title' => $model_detail['gallery_title'], 'custom_content' => $gal_detail);
				}
				else {
					return array ('model_detail' => '', 'gallery_title' => '', 'custom_content' => '');
				}
			}
		}

		$model_detail = mysqli_fetch_assoc($mdlres);
	}
	else {
		// [2] -  Select model details
		$mdlres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE (model_name='$id' OR spinned_url='$id') AND cam_site='$cam_site'");
		$model_detail = mysqli_fetch_assoc($mdlres);

		if (!$mdlres || !mysqli_num_rows($mdlres)) {

			if ($create_backup_files == 1 && $cam_site == 1){

				// Set file name
				$file_name = base64_encode($id) . '.info';

				// If compress
				if ($compress_backup_files == 1){

					$result = gzuncompress(file_get_contents(dirname(dirname(__FILE__)) . '/data/backup/' . $file_name));
				}
				else {
					$result = file_get_contents(dirname(dirname(__FILE__)) . '/data/backup/' . $file_name);
				}

				// JSON decode the file
				$model_detail =  json_decode($result, true);

				// Failsafe
				if (empty($model_detail['model_name']) || $model_detail == null || strlen($model_detail) == '0') {
					return array ('model_detail' => '', 'gallery_title' => '', 'custom_content' => '');
				}

				if (!empty($model_detail['spinned_title']) && strtolower($id) != strtolower($model_detail['model_name'])){
					$gallery_title = ucwords($model_detail['spinned_title']);
				}
				else {
					$gallery_title = $id;
				}

				// Set variables
				$use_backup_files = true;

				return array ('model_detail' => $model_detail, 'gallery_title' => $gallery_title, 'custom_content' => $gal_detail);

			}
			else if ($cam_site == 1){

				// Set file name
				$file_name = base64_encode($id) . '.info';

				// If compress
				if ($compress_backup_files == 1){

					$result = gzuncompress(file_get_contents(dirname(dirname(__FILE__)) . '/data/backup/' . $file_name));
				}
				else {
					$result = file_get_contents(dirname(dirname(__FILE__)) . '/data/backup/' . $file_name);
				}

				// JSON decode the file
				$model_detail =  json_decode($result, true);

				// Failsafe
				if (empty($model_detail['model_name']) || $model_detail == null || strlen($model_detail) == '0') {
					return array ('model_detail' => '', 'gallery_title' => '', 'custom_content' => '');
				}

				if (!empty($model_detail['spinned_title']) && strtolower($id) != strtolower($model_detail['model_name'])){
					$gallery_title = ucwords($model_detail['spinned_title']);
				}
				else {
					$gallery_title = $id;
				}

				if (!empty($model_detail) && !empty($gallery_title) && !empty($gal_detail)){

					// Set variables
					$use_backup_files = true;

					return array ('model_detail' => $model_detail, 'gallery_title' => $gallery_title, 'custom_content' => $gal_detail);
				}
				else {
					return array ('model_detail' => '', 'gallery_title' => '', 'custom_content' => '');
				}
			}
		}

		if (!empty($model_detail['spinned_title']) && strtolower($id) != strtolower($model_detail['model_name'])){
			$gallery_title = ucwords($model_detail['spinned_title']);
		}
		else {
			$gallery_title = $id;
		}
	}

	return array ('model_detail' => $model_detail, 'gallery_title' => $gallery_title, 'custom_content' => $gal_detail);
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_validate_model_status_again($id, $name, $cam_site)
{
	global $maindb;

	// [1] -  Select model details
	$galres = mysqli_query($maindb, "SELECT * FROM cb_rejected_models WHERE (model_name='$id' OR model_name='$name') AND cam_site='$cam_site'");

	// Mysql DB failsafe
	if ($galres && mysqli_num_rows($galres) > 0) {
		mysqli_close($maindb);
		return false;

	}

	return true;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_convert_categories_cb($type, $items)
{	
	switch($type){

	// By orientation
	case 'female':
		if ($items['Gender'] == 'f'){
			return true;
		}
		break;

	case 'male':
		if ($items['Gender'] == 'm'){
			return true;
		}
		break;

	case 'couple':
		if ($items['Gender'] == 'c'){
			return true;
		}
		break;

	case 'trans':
		if ($items['Gender'] == 's'){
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

function cb_convert_categories_bc($type, $items)
{	
	switch($type){

	// By orientation
	case 'Female':
		if ($items['Gender'] == 'Female'){
			return true;
		}
		break;

	case 'Couple Female + Male':
		if ($items['Gender'] == 'Couple Female + Male'){
			return true;
		}
		break;

	case 'Couple Female + Female':
		if ($items['Gender'] == 'Couple Female + Female'){
			return true;
		}
		break;

	case 'Couple Trans + Trans':
		if ($items['Gender'] == 'Couple Trans + Trans'){
			return true;
		}
		break;

	case 'Trans':
		if ($items['Gender'] == 'Trans'){
			return true;
		}
		break;

	case 'Couple Male + Male':
		if ($items['Gender'] == 'Couple Male + Male'){
			return true;
		}
		break;

	case 'Males':
		if ($items['Gender'] == 'Males'){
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

function cb_convert_categories_il($type, $items)
{	
	switch($type){
	case '1':
		if ($items['NicheID'] == '1'){
			return true;
		}
		break;

	case '2':
		if ($items['NicheID'] == '2'){
			return true;
		}
		break;

	case '3':
		if ($items['NicheID'] == '3'){
			return true;
		}
		break;

	case '4':
		if ($items['NicheID'] == '4'){
			return true;
		}
		break;

	case '5':
		if ($items['NicheID'] == '5'){
			return true;
		}
		break;

	case '6':
		if ($items['NicheID'] == '6'){
			return true;
		}
		break;

	case '7':
		if ($items['NicheID'] == '7'){
			return true;
		}
		break;

	case '8':
		if ($items['NicheID'] == '8'){
			return true;
		}
		break;

	case '9':
		if ($items['NicheID'] == '9'){
			return true;
		}
		break;

	case '10':
		if ($items['NicheID'] == '10'){
			return true;
		}
		break;

	case '11':
		if ($items['NicheID'] == '11'){
			return true;
		}
		break;

	case '12':
		if ($items['NicheID'] == '12'){
			return true;
		}
		break;

	case '239':
		if ($items['NicheID'] == '239'){
			return true;
		}
		break;

	case '103':
		if ($items['NicheID'] == '103'){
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

function cb_convert_categories_sm($type, $items)
{	
	switch($type){
	case 'f':
	case 'ff':
		if ($items['Gender'] == 'f' || $items['Gender'] == 'ff'){
			return true;
		}
		break;

	case 'shm':
	case 'tm2f':
	case 'tf2m':
		if ($items['Gender'] == 'shm' || $items['Gender'] == 'tm2f' || $items['Gender'] == 'tf2m'){
			return true;
		}
		break;

	case 'm':
		if ($items['Gender'] == 'm'){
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

function cb_convert_categories_xc($type, $items)
{	
	switch($type){

	// By orientation
	case 'boys':
		if ($items['Gender'] == 'Boys'){
			return true;
		}
		break;

	case 'couples':
		if ($items['Gender'] == 'Couples'){
			return true;
		}
		break;

	case 'fetish':
		if ($items['Gender'] == 'Fetish Female'){
			return true;
		}
		break;

	case 'girls':
		if ($items['Gender'] == 'Girls'){
			return true;
		}
		break;

	case 'ladies':
		if ($items['Gender'] == 'Ladies'){
			return true;
		}
		break;

	case 'lesbians':
		if ($items['Gender'] == 'Lesbians'){
			return true;
		}
		break;

	case 'Milf':
		if ($items['Gender'] == 'MILF'){
			return true;
		}
		break;

	case 'Transexual':
		if ($items['Gender'] == 'Transsexual'){
			return true;
		}
		break;

	case 'threesome':
		if ($items['Gender'] == 'Threesome'){
			return true;
		}
		break;
	}

	return false;
}

?>