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

function cb_build_title_by_category($category, $cam_site)
{
	global $maindb;
	$result = mysqli_query($maindb, "SELECT title_text FROM cb_categories WHERE category_slug = '$category' AND cam_site = '$cam_site'");
       $row = mysqli_fetch_assoc($result); 
	$text = $row['title_text'];

	return $text;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_header_text_by_category($category, $cam_site)
{
	global $maindb;
	$result = mysqli_query($maindb, "SELECT header_text FROM cb_categories WHERE category_slug = '$category' AND cam_site = '$cam_site'");
       $row = mysqli_fetch_assoc($result); 
	$text = $row['header_text'];

	return $text;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_footer_text_by_category($category, $cam_site)
{
	global $maindb;
	$result = mysqli_query($maindb, "SELECT footer_text FROM cb_categories WHERE category_slug = '$category' AND cam_site = '$cam_site'");
       $row = mysqli_fetch_assoc($result); 
	$text = $row['footer_text'];

	return $text;
}

?>