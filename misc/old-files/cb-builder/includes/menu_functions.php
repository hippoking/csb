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

function get_cb_categories_dropdown($selected, $path, $settings_details)
{
	global $maindb;
	$target_array = array();

	switch($settings_details['cam_site']){

	case '1':
	case '2':
	case '3':
	case '4':
	case '6':
	case '7':
	case '8':
	case '9':
	case '10':
	case '11':
	case '12':
	case '13':
	case '14':
	case '15':

		$targres = mysqli_query($maindb, "SELECT * FROM cb_display_targeting ORDER BY category_orientation DESC, category_name ASC");
		while ($target_detail = mysqli_fetch_array($targres)) {
			$target_array[] = $target_detail['targeting_category'];
		}

		if (count($target_array) > 1) {
			foreach($target_array as $categories) {

				$catres = mysqli_query($maindb, "SELECT * FROM cb_categories WHERE category_slug='$categories' AND cam_site='$settings_details[cam_site]'");
				$cat_detail = mysqli_fetch_assoc($catres);

				$selected_html = '';
				if (!empty($selected) && $selected == $cat_detail['category_slug']) {
					$selected_html = 'class="home"';
				}
	
				echo '<li><a ' . $selected_html . ' href="' . $path . '/category/' . $categories . '/">' . $cat_detail['category_name'] . '</a></li>' . "\n";
			}
		}
		else if (count($target_array) == 1) {
			echo '';
		}
		else {

			$usrres = mysqli_query($maindb, "SELECT * FROM cb_categories WHERE cam_site='$settings_details[cam_site]' ORDER BY category_orientation DESC, category_name ASC");
			while ($cat_detail = mysqli_fetch_array($usrres)) {
				$selected_html = '';
				if (!empty($selected) && $selected == $cat_detail['category_slug']) {
					$selected_html = 'class="home"';
				}

				echo '<li><a ' . $selected_html . ' href="' . $path . '/category/' . $cat_detail['category_slug'] . '/">' . $cat_detail['category_name'] . '</a></li>' . "\n";
			}
		}
		break;

	case '5':

		if ($settings_details['select_theme'] == 'robo-default'){

			$targres = mysqli_query($maindb, "SELECT * FROM cb_display_targeting ORDER BY category_orientation DESC, category_name ASC");
			while ($target_detail = mysqli_fetch_array($targres)) {
				$target_array[] = $target_detail['targeting_category'];
			}

			if (count($target_array) > 1) {
				foreach($target_array as $categories) {

					$catres = mysqli_query($maindb, "SELECT * FROM cb_categories WHERE category_slug='$categories' AND cam_site='$settings_details[cam_site]'");
					$cat_detail = mysqli_fetch_assoc($catres);

					$selected_html = '';
					if (!empty($selected) && $selected == $cat_detail['category_slug']) {
						$selected_html = 'class="home"';
					}
	
					echo '<li><a ' . $selected_html . ' href="' . $path . '/category/' . $categories . '/">' . $cat_detail['category_name'] . '</a></li>' . "\n";
				}
			}
			else if (count($target_array) == 1) {
				echo '';
			}
			else {

				$usrres = mysqli_query($maindb, "SELECT * FROM cb_categories WHERE cam_site='$settings_details[cam_site]' ORDER BY category_orientation DESC, category_name ASC");
				while ($cat_detail = mysqli_fetch_array($usrres)) {
					$selected_html = '';
					if (!empty($selected) && $selected == $cat_detail['category_slug']) {
						$selected_html = 'class="home"';
					}

					echo '<li><a ' . $selected_html . ' href="' . $path . '/category/' . $cat_detail['category_slug'] . '/">' . $cat_detail['category_name'] . '</a></li>' . "\n";
				}
			}
		}
		else {

             		echo '<li><div class="btn-group">' . "\n";
             		echo '<button type="button" class="btn btn-first btn-custom-catego-dark">&nbsp;&nbsp;<i class="fa fa-cog" aria-hidden="true"></i>&nbsp; CATEGORIES</button>' . "\n";
             		echo '<button type="button" class="btn btn-second btn-custom-catego-dark dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">' . "\n";
             		echo '<span class="caret"></span>' . "\n";
             		echo '<span class="sr-only">Toggle Dropdown</span>' . "\n";
             		echo '</button>' . "\n";
             		echo '<ul class="dropdown-menu pull-right">' . "\n";

			$targres = mysqli_query($maindb, "SELECT * FROM cb_display_targeting ORDER BY category_orientation DESC, category_name ASC");
			while ($target_detail = mysqli_fetch_array($targres)) {
				$target_array[] = $target_detail['targeting_category'];
			}

			if (count($target_array) > 1) {
				foreach($target_array as $categories) {

					$catres = mysqli_query($maindb, "SELECT * FROM cb_categories WHERE category_slug='$categories' AND cam_site='$settings_details[cam_site]'");
					$cat_detail = mysqli_fetch_assoc($catres);

					$selected_html = '';
					if (!empty($selected) && $selected == $cat_detail['category_slug']) {
						$selected_html = 'class="home"';
					}
	
					echo '<li><a ' . $selected_html . ' href="' . $path . '/category/' . $categories . '/">' . $cat_detail['category_name'] . '</a></li>' . "\n";
				}
			}
			else if (count($target_array) == 1) {
				echo '';
			}
			else {

				$usrres = mysqli_query($maindb, "SELECT * FROM cb_categories WHERE cam_site='$settings_details[cam_site]' ORDER BY category_orientation DESC, category_name ASC");
				while ($cat_detail = mysqli_fetch_array($usrres)) {
					$selected_html = '';
					if (!empty($selected) && $selected == $cat_detail['category_slug']) {
						$selected_html = 'class="home"';
					}

					echo '<li><a ' . $selected_html . ' href="' . $path . '/category/' . $cat_detail['category_slug'] . '/">' . $cat_detail['category_name'] . '</a></li>' . "\n";
				}
			}

		echo '</ul>' . "\n";
		echo '</div></li>' . "\n";

		}
		break;
	}
}


?>