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

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                  (1) Function to print website news in inputs                  //
//                                                                                //
//                           - @global variable $maindb                           //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function print_title_text($id, $cam_site)
{
	global $maindb;
	$accres = mysqli_query($maindb, "SELECT * FROM cb_categories WHERE entry_id='$id' AND cam_site='$cam_site'");
	while ($r = mysqli_fetch_assoc($accres)) {
		foreach($r as $a => $b) $rows.= $a . '|' . $b . '++';
	}

	print $rows;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                 (*)  Launch the script to print website news                   //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

// Get the query
$entry_id = $_POST['category'];
$site_id = $_POST['side_id'];

if ($_GET['flag'] == '1') {

	// Call the main function
	print_title_text($entry_id, $site_id);
}

exit;



?>