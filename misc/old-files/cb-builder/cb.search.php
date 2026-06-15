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
 * @version 2.20
 * @link http://www.roboscripts.net/
 * @file available since Release 1.00
 */

// Required files
require_once 'cb.init.php';

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//        (1) Function to the search through DB with autocomplete feature         //
//                                                                                //
//                           - @global variable $maindb                           //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function autocomplete_model_search($term)
{
	global $maindb;
	$usrres = mysqli_query($maindb, "SELECT * FROM cb_aggregator_content WHERE model_name LIKE '%".$term."%' AND model_status=1 ORDER BY model_name ASC LIMIT 1000");
	while ($model_detail = mysqli_fetch_assoc($usrres)) {
		$data[] = $model_detail['model_name'];
	}

	echo json_encode($data);
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//             (*)  Launch the script to search autocomplete feature              //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

// Failsage
if ($_GET['id'] != 1){
	exit;
}

// Get the query
$search_term = $_GET['term'];

// Call the main function
autocomplete_model_search($search_term);

exit;

?>