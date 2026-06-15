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
 * @version 2.00
 * @link http://www.roboscripts.net/
 * @file available since Release 1.00
 */

// Required files
require_once '../cb.init.php';
require_once WPBD_PATH . '/admin/auth.php';
require_once WPBD_PATH . '/admin/restricted.php';

// Get the provided arg
$id = $_GET['id'];

// Check if the file has needed args
if ($id==NULL){
  	print("<script type='text/javascript'>window.alert('You have not provided a backup to restore.')</script>");
  	print("<script type='text/javascript'>window.location='db_backup.php'</script>");
  	print("You have not provided a backup to restore.<br>Click <a href='db_backup.php'>here</a> if your browser doesn't automatically redirect you.");
  	die();
}

global $maindb;

// Generate filename and set error variables
$file_name = 'backup/' . $id . '.sql';
$sqlErrorText = '';
$sqlErrorCode = 0;
$sqlStmt = '';

if ($maindb !== false){

  	// Load and explode the sql file
  	$f = fopen($file_name, "r");
  	$sqlFile = fread($f, filesize($file_name));
  	$sqlArray = explode(';<|||||||>', $sqlFile);
	if (count($sqlArray) < 1){$sqlErrorCode = 1;}
          
  	// Process the sql file by statements
  	foreach ($sqlArray as $stmt) {
    		if (strlen($stmt)>3){
         		$result = $maindb->Update($stmt);
    		}
  	}
}

// Print message (error or success)
if ($sqlErrorCode == 0){
	header("Location: db_backup.php?restored=1");

} 
else {
	header("Location: db_backup.php?restored=0");
}




?>