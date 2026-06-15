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

function list_categories($selected, $cam_site)
{
	if (!is_array($selected)) {
		$selected = array();
	}

	global $maindb;
	$result = mysqli_query($maindb, "SELECT * FROM cb_categories WHERE cam_site='$cam_site' ORDER BY category_orientation ASC, category_name ASC");
       $source_class = ' straight-source';

	$tmp = array(); 
	$columns = 3; 
	$row = ceil(mysqli_num_rows($result)/$columns);  
	for ($x =1; $x <= $columns; $x++) { 
  		for ($y = 1; $y <= $row; $y++) { 
     	     		$tmp[$x][$y]=mysqli_fetch_array($result); 
		} 
	} 
  	for ($y =1; $y <= $row; $y++) { 
   		echo '<tr align="left">'; 
  		for ($x = 1; $x <= $columns; $x++) {
    			if (isset($tmp[$x][$y]['category_slug'])){ 

	 			if (in_array($tmp[$x][$y]['category_slug'], $selected)) {
					$selectedhtml = 'checked="checked"';
	 			}
	 			else {
					$selectedhtml = '';
	 			}

       			echo '<td align="left" class="categories-checkbox-rows"><div class="goleft" style="font-size:12px;" align="left"><input ' . $selectedhtml . ' type="checkbox" class="firstCatego'.$source_class.'" id="check-wrap-list" name ="categories_val[]" value ="' . $tmp[$x][$y]['category_slug'] . '" /><span class="check-wrap-title">&nbsp;&nbsp;'.$tmp[$x][$y]['category_name'].'&nbsp;('.$tmp[$x][$y]['category_orientation'].')</span></div></td>'; 

    			} 
			else {
       			echo "<td></td>"; 
	  			echo "</tr>"; 
			}
		} 
	} 
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function list_categories_display($selected, $cam_site)
{
	if (!is_array($selected)) {
		$selected = array();
	}

	global $maindb;
	$result = mysqli_query($maindb, "SELECT * FROM cb_categories WHERE cam_site='$cam_site' ORDER BY category_orientation ASC, category_name ASC");
       $source_class = ' straight-source';

	$tmp = array(); 
	$columns = 3; 
	$row = ceil(mysqli_num_rows($result)/$columns);  
	for ($x =1; $x <= $columns; $x++) { 
  		for ($y = 1; $y <= $row; $y++) { 
     	     		$tmp[$x][$y]=mysqli_fetch_array($result); 
		} 
	} 
  	for ($y =1; $y <= $row; $y++) { 
   		echo '<tr align="left">'; 
  		for ($x = 1; $x <= $columns; $x++) {
    			if (isset($tmp[$x][$y]['category_slug'])){ 

	 			if (in_array($tmp[$x][$y]['category_slug'], $selected)) {
					$selectedhtml = 'checked="checked"';
	 			}
	 			else {
					$selectedhtml = '';
	 			}

       			echo '<td align="left" class="categories-checkbox-rows"><div class="goleft" style="font-size:11px;" align="left"><input ' . $selectedhtml . ' type="checkbox" class="firstCategoT'.$source_class.'" id="check-wrap-list" name ="categories_val_t[]" value ="' . $tmp[$x][$y]['category_slug'] . '" /><span class="check-wrap-title">&nbsp;&nbsp;'.$tmp[$x][$y]['category_name'].'&nbsp;('.$tmp[$x][$y]['category_orientation'].')</span></div></td>'; 

    			} 
			else {
       			echo "<td></td>"; 
	  			echo "</tr>"; 
			}
		} 
	} 
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function list_categories_t($selected, $cam_site)
{
	if (!is_array($selected)) {
		$selected = array();
	}

	global $maindb;
	$result = mysqli_query($maindb, "SELECT * FROM cb_categories WHERE cam_site='$cam_site' ORDER BY category_orientation ASC, category_name ASC");
       $source_class = ' straight-source';

	$tmp = array(); 
	$columns = 3; 
	$row = ceil(mysqli_num_rows($result)/$columns);  
	for ($x =1; $x <= $columns; $x++) { 
  		for ($y = 1; $y <= $row; $y++) { 
     	     		$tmp[$x][$y]=mysqli_fetch_array($result); 
		} 
	} 
  	for ($y =1; $y <= $row; $y++) { 
   		echo '<tr align="left">'; 
  		for ($x = 1; $x <= $columns; $x++) {
    			if (isset($tmp[$x][$y]['category_slug'])){ 

	 			if (in_array($tmp[$x][$y]['category_slug'], $selected)) {
					$selectedhtml = 'checked="checked"';
	 			}
	 			else {
					$selectedhtml = '';
	 			}

       			echo '<td align="left" class="categories-checkbox-rows"><div class="goleft" style="font-size:11px;" align="left"><input ' . $selectedhtml . ' type="checkbox" class="firstCategoT'.$source_class.'" id="check-wrap-list" name ="categories_val_t[]" value ="' . $tmp[$x][$y]['category_slug'] . '" /><span class="check-wrap-title">&nbsp;&nbsp;'.$tmp[$x][$y]['category_name'].'&nbsp;('.$tmp[$x][$y]['category_orientation'].')</span></div></td>'; 

    			} 
			else {
       			echo "<td></td>"; 
	  			echo "</tr>"; 
			}
		} 
	} 
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function list_categories_te($selected, $cam_site)
{
	if (!is_array($selected)) {
		$selected = array();
	}

	global $maindb;
	$result = mysqli_query($maindb, "SELECT * FROM cb_categories WHERE cam_site='$cam_site' ORDER BY category_orientation ASC, category_name ASC");
       $source_class = ' straight-source';

	$tmp = array(); 
	$columns = 3; 
	$row = ceil(mysqli_num_rows($result)/$columns);  
	for ($x =1; $x <= $columns; $x++) { 
  		for ($y = 1; $y <= $row; $y++) { 
     	     		$tmp[$x][$y]=mysqli_fetch_array($result); 
		} 
	} 
  	for ($y =1; $y <= $row; $y++) { 
   		echo '<tr align="left">'; 
  		for ($x = 1; $x <= $columns; $x++) {
    			if (isset($tmp[$x][$y]['category_slug'])){ 

	 			if (in_array($tmp[$x][$y]['category_slug'], $selected)) {
					$selectedhtml = 'checked="checked"';
	 			}
	 			else {
					$selectedhtml = '';
	 			}

       			echo '<td align="left" class="categories-checkbox-rows"><div class="goleft" style="font-size:11px;" align="left"><input ' . $selectedhtml . ' type="checkbox" class="firstCategoTE'.$source_class.'" id="check-wrap-list" name ="categories_val_te[]" value ="' . $tmp[$x][$y]['category_slug'] . '" /><span class="check-wrap-title">&nbsp;&nbsp;'.$tmp[$x][$y]['category_name'].'&nbsp;('.$tmp[$x][$y]['category_orientation'].')</span></div></td>'; 

    			} 
			else {
       			echo "<td></td>"; 
	  			echo "</tr>"; 
			}
		} 
	} 
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function get_cb_build_categories_dropdown_settings($selected, $type, $cam_site)
{
	global $maindb;
	$target_array = array();

	$targres = mysqli_query($maindb, "SELECT * FROM cb_category_targeting ORDER BY category_orientation DESC, category_name ASC");
	while ($target_detail = mysqli_fetch_array($targres)) {
		$target_array[] = $target_detail['targeting_category'];
	}

	if (count($target_array) > 0) {
		foreach($target_array as $categories) {
			$catres = mysqli_query($maindb, "SELECT * FROM cb_categories WHERE category_slug='$categories' AND cam_site='$cam_site'");
			$cat_detail = mysqli_fetch_assoc($catres);
			$selected_html = '';
			if (!empty($selected) && $selected == $cat_detail['entry_id']) {
				$selected_html = 'selected="selected"';
			}
			switch($type) {
			case '0':
				echo '<option ' . $selected_html . ' value="' . $cat_detail['entry_id'] . '">' . $cat_detail['category_name'] . '</option>';
				break;
			case '1':
				echo '<option ' . $selected_html . ' value="' . $cat_detail['entry_id'] . '">' . $cat_detail['category_name'] . '&nbsp;('.$cat_detail['category_orientation'].')</option>';
				break;
			}
		}
	}
	else {
		$usrres = mysqli_query($maindb, "SELECT * FROM cb_categories WHERE cam_site='$cam_site' ORDER BY category_orientation DESC, category_name ASC");
		while ($cat_detail = mysqli_fetch_array($usrres)) {
			$selected_html = '';
			if (!empty($selected) && $selected == $cat_detail['entry_id']) {
				$selected_html = 'selected="selected"';
			}
			switch($type) {
			case '0':
				echo '<option ' . $selected_html . ' value="' . $cat_detail['entry_id'] . '">' . $cat_detail['category_name'] . '</option>';
				break;
			case '1':
				echo '<option ' . $selected_html . ' value="' . $cat_detail['entry_id'] . '">' . $cat_detail['category_name'] . '&nbsp;('.$cat_detail['category_orientation'].')</option>';
				break;
			}
		}
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function add_category_display($targeting_content, $cam_site)
{
	global $maindb;
	$catres = mysqli_query($maindb, "SELECT category_name, category_slug, category_orientation FROM cb_categories WHERE category_slug='$targeting_content' AND cam_site='$cam_site'");
	$cat_detail = mysqli_fetch_assoc($catres);
	$category_name = $cat_detail['category_name'];
	$category_orientation = $cat_detail['category_orientation'];
	$category_slug = $cat_detail['category_slug'];

	switch($cam_site){

	// Chaturbate & Camsoda
	case '1':
	case '14':

		// Set gender
		switch($category_name) {
		case 'Female':
			$model_bio_gender = 'f';
			break;

		case 'Couple':
			$model_bio_gender = 'c';
			break;

		case 'Male':
			$model_bio_gender = 'm';
			break;

		case 'Trans':
			$model_bio_gender = 's';
			break;
		}
		break;

	// Bongacams
	case '2':

		// Set gender
		switch($category_name) {
		case 'Females':
			$model_bio_gender = 'Female';
			break;

		case 'Lesbians':
			$model_bio_gender = 'Couple Female + Female';
			break;

		case 'Couples':
			$model_bio_gender = 'Couple Female + Male';
			break;

		case 'Males':
			$model_bio_gender = 'Males';
			break;

		case 'Male Couples':
			$model_bio_gender = 'Couple Male + Male';
			break;

		case 'Transsexuals':
			$model_bio_gender = 'Trans';
			break;

		case 'Transsexual Couples':
			$model_bio_gender = 'Couple Trans + Trans';
			break;
		}
		break;

	// Livejasmin
	case '3':
	case '10':
	case '11':
	case '12':
	case '13':

		// Set gender
		switch($category_slug) {
		case 'girl':
			$model_bio_gender = 'girl';
			break;

		case 'hot-flirt':
			$model_bio_gender = 'hot flirt';
			break;

		case 'soul-mate':
			$model_bio_gender = 'soul mate';
			break;

		case 'lesbian':
			$model_bio_gender = 'lesbian';
			break;

		case 'mature-woman':
			$model_bio_gender = 'mature';
			break;

		case 'fetish':
			$model_bio_gender = 'fetish';
			break;

		case 'couple':
			$model_bio_gender = 'couple';
			break;

		case 'boy-for-girl':
			$model_bio_gender = 'boy';
			break;

		case 'gay':
			$model_bio_gender = 'gay';
			break;

		case 'transgendered':
			$model_bio_gender = 'transgender';
			break;
		}
		break;

	// Imlive
	case '4':

		// Set gender
		switch($category_name) {
		case 'Amateurs':
			$model_bio_gender = '1';
			break;

		case 'Lesbians':
			$model_bio_gender = '2';
			break;

		case 'Asians':
			$model_bio_gender = '3';
			break;

		case 'Black':
			$model_bio_gender = '4';
			break;

		case 'Fetish':
			$model_bio_gender = '5';
			break;

		case 'Tranny':
			$model_bio_gender = '6';
			break;

		case 'Hardcore':
			$model_bio_gender = '7';
			break;

		case 'Gay':
			$model_bio_gender = '8';
			break;

		case 'Boobs':
			$model_bio_gender = '9';
			break;

		case 'BBW':
			$model_bio_gender = '10';
			break;

		case 'Milf':
			$model_bio_gender = '11';
			break;

		case 'Coeds':
			$model_bio_gender = '12';
			break;

		case 'Indian':
			$model_bio_gender = '239';
			break;

		case 'Latina':
			$model_bio_gender = '103';
			break;
		}
		break;

	// Streamate
	case '5':
	case '8':
	case '9':
		$model_bio_gender = $category_slug;
		break;

	// Xlovecams
	case '7':

		// Set gender
		switch($category_slug) {
		case 'boys':
			$model_bio_gender = 'Boys';
			break;

		case 'couples':
			$model_bio_gender = 'Couples';
			break;

		case 'fetish':
			$model_bio_gender = 'Fetish Female';
			break;

		case 'girls':
			$model_bio_gender = 'Girls';
			break;

		case 'ladies':
			$model_bio_gender = 'Ladies';
			break;

		case 'lesbians':
			$model_bio_gender = 'Lesbians';
			break;

		case 'milf':
			$model_bio_gender = 'MILF';
			break;

		case 'transexual':
			$model_bio_gender = 'Transsexual';
			break;

		case 'threesome':
			$model_bio_gender = 'Threesome';
			break;
		}
		break;

	// Stripchat
	case '15':

		// Set gender
		switch($category_name) {
		case 'Female':
			$model_bio_gender = 'female';
			break;

		case 'Couple':
			$model_bio_gender = 'maleFemale';
			break;

		case 'Male':
			$model_bio_gender = 'males';
			break;

		case 'Trans':
			$model_bio_gender = 'tranny';
			break;
		}
		break;
	}

	mysqli_query($maindb, "INSERT INTO cb_display_targeting (targeting_category, category_name, category_orientation, category_gender, cam_site) VALUES ('$targeting_content', '$category_name', '$category_orientation', '$model_bio_gender', '$cam_site')");
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function reset_category_targeting()
{
	global $maindb;
	mysqli_query($maindb, "DELETE FROM cb_category_targeting");
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function add_category_targeting($targeting_content, $cam_site)
{
	global $maindb;
	$catres = mysqli_query($maindb, "SELECT category_name, category_orientation FROM cb_categories WHERE category_slug='$targeting_content' AND cam_site='$cam_site'");
	$cat_detail = mysqli_fetch_assoc($catres);
	$category_name = $cat_detail['category_name'];
	$category_orientation = $cat_detail['category_orientation'];

	switch($cam_site){

	// Chaturbate & Camsoda
	case '1':
	case '14':

		// Set gender
		switch($category_name) {
		case 'Female':
			$model_bio_gender = 'f';
			break;

		case 'Couple':
			$model_bio_gender = 'c';
			break;

		case 'Male':
			$model_bio_gender = 'm';
			break;

		case 'Trans':
			$model_bio_gender = 's';
			break;
		}
		break;

	// Bongacams
	case '2':

		// Set gender
		switch($category_name) {
		case 'Females':
			$model_bio_gender = 'Female';
			break;

		case 'Lesbians':
			$model_bio_gender = 'Couple Female + Female';
			break;

		case 'Couples':
			$model_bio_gender = 'Couple Female + Male';
			break;

		case 'Males':
			$model_bio_gender = 'Males';
			break;

		case 'Male Couples':
			$model_bio_gender = 'Couple Male + Male';
			break;

		case 'Transsexuals':
			$model_bio_gender = 'Trans';
			break;

		case 'Transsexual Couples':
			$model_bio_gender = 'Couple Trans + Trans';
			break;
		}
		break;

	// Livejasmin
	case '3':
	case '10':
	case '11':
	case '12':
	case '13':

		// Set gender
		switch($category_name) {
		case 'Girl':
			$model_bio_gender = 'girl';
			break;

		case 'Hot Flirt':
			$model_bio_gender = 'hot flirt';
			break;

		case 'Soul Mate':
			$model_bio_gender = 'soul mate';
			break;

		case 'Lesbian':
			$model_bio_gender = 'lesbian';
			break;

		case 'Mature Woman':
			$model_bio_gender = 'mature';
			break;

		case 'Fetish':
			$model_bio_gender = 'fetish';
			break;

		case 'Couple':
			$model_bio_gender = 'couple';
			break;

		case 'Boy For Girl':
			$model_bio_gender = 'boy';
			break;

		case 'Gay':
			$model_bio_gender = 'gay';
			break;

		case 'Transgendered':
			$model_bio_gender = 'transgender';
			break;
		}
		break;

	// Imlive
	case '4':

		// Set gender
		switch($category_name) {
		case 'Amateurs':
			$model_bio_gender = '1';
			break;

		case 'Lesbians':
			$model_bio_gender = '2';
			break;

		case 'Asians':
			$model_bio_gender = '3';
			break;

		case 'Black':
			$model_bio_gender = '4';
			break;

		case 'Fetish':
			$model_bio_gender = '5';
			break;

		case 'Tranny':
			$model_bio_gender = '6';
			break;

		case 'Hardcore':
			$model_bio_gender = '7';
			break;

		case 'Gay':
			$model_bio_gender = '8';
			break;

		case 'Boobs':
			$model_bio_gender = '9';
			break;

		case 'BBW':
			$model_bio_gender = '10';
			break;

		case 'Milf':
			$model_bio_gender = '11';
			break;

		case 'Coeds':
			$model_bio_gender = '12';
			break;

		case 'Indian':
			$model_bio_gender = '239';
			break;

		case 'Latina':
			$model_bio_gender = '103';
			break;
		}
		break;

	// Streamate
	case '5':
	case '8':
	case '9':
		$model_bio_gender = $category_slug;
		break;

	// Xlovecams
	case '7':
		// Set gender
		switch($category_slug) {
		case 'boys':
			$model_bio_gender = 'Boys';
			break;

		case 'couples':
			$model_bio_gender = 'Couples';
			break;

		case 'fetish':
			$model_bio_gender = 'Fetish Female';
			break;

		case 'girls':
			$model_bio_gender = 'Girls';
			break;

		case 'ladies':
			$model_bio_gender = 'Ladies';
			break;

		case 'lesbians':
			$model_bio_gender = 'Lesbians';
			break;

		case 'milf':
			$model_bio_gender = 'MILF';
			break;

		case 'transexual':
			$model_bio_gender = 'Transsexual';
			break;

		case 'threesome':
			$model_bio_gender = 'Threesome';
			break;
		}
		break;

	// Stripchat
	case '15':

		// Set gender
		switch($category_name) {
		case 'Female':
			$model_bio_gender = 'female';
			break;

		case 'Couple':
			$model_bio_gender = 'maleFemale';
			break;

		case 'Male':
			$model_bio_gender = 'males';
			break;

		case 'Trans':
			$model_bio_gender = 'tranny';
			break;
		}
		break;
	}

	mysqli_query($maindb, "INSERT INTO cb_category_targeting (targeting_category, category_name, category_orientation, category_gender, cam_site) VALUES ('$targeting_content', '$category_name', '$category_orientation', '$model_bio_gender', '$cam_site')");
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function reset_category_display($cam_site)
{
	global $maindb;
	mysqli_query($maindb, "DELETE FROM cb_display_targeting WHERE cam_site='$cam_site'");
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function reset_title_prefix()
{
	global $maindb;
	mysqli_query($maindb, "DELETE FROM cb_title_prefix");
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function reset_auto_tags()
{
	global $maindb;
	mysqli_query($maindb, "DELETE FROM cb_tags");
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function add_auto_tags($tag)
{
	// Clean
	$tag = str_replace("'", '&#39;', $tag);

	global $maindb;
	mysqli_query($maindb, "INSERT INTO cb_tags (auto_tags) VALUES ('$tag')");
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function get_cb_build_categories_dropdown($selected, $type, $cam_site)
{
	global $maindb;
	$target_array = array();

	echo '<option value="">-- Select Category --</option>';

	$targres = mysqli_query($maindb, "SELECT * FROM cb_category_targeting ORDER BY category_orientation DESC, category_name ASC");
	while ($target_detail = mysqli_fetch_array($targres)) {
		$target_array[] = $target_detail['targeting_category'];
	}

	if (count($target_array) > 0) {
		foreach($target_array as $categories) {
			$catres = mysqli_query($maindb, "SELECT * FROM cb_categories WHERE category_slug='$categories' AND cam_site='$cam_site'");
			$cat_detail = mysqli_fetch_assoc($catres);
			$selected_html = '';
			if (!empty($selected) && $selected == $cat_detail['category_slug']) {
				$selected_html = 'selected="selected"';
			}
			switch($type) {
			case '0':
				echo '<option ' . $selected_html . ' value="' . $cat_detail['entry_id'] . '">' . $cat_detail['category_name'] . '</option>';
				break;
			case '1':
				echo '<option ' . $selected_html . ' value="' . $cat_detail['entry_id'] . '">' . $cat_detail['category_name'] . '&nbsp;('.$cat_detail['category_orientation'].')</option>';
				break;
			}
		}
	}
	else {
		$usrres = mysqli_query($maindb, "SELECT * FROM cb_categories WHERE cam_site='$cam_site' ORDER BY category_orientation DESC, category_name ASC");
		while ($cat_detail = mysqli_fetch_array($usrres)) {
			$selected_html = '';
			if (!empty($selected) && $selected == $cat_detail['category_slug']) {
				$selected_html = 'selected="selected"';
			}
			switch($type) {
			case '0':
				echo '<option ' . $selected_html . ' value="' . $cat_detail['entry_id'] . '">' . $cat_detail['category_name'] . '</option>';
				break;
			case '1':
				echo '<option ' . $selected_html . ' value="' . $cat_detail['entry_id'] . '">' . $cat_detail['category_name'] . '&nbsp;('.$cat_detail['category_orientation'].')</option>';
				break;
			}
		}
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function reset_category_twitter($id)
{
	global $maindb;
	mysqli_query($maindb, "DELETE FROM cb_category_twitter WHERE account_id='$id'");
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function add_category_twitter($id, $targeting_content)
{
	global $maindb;
	mysqli_query($maindb, "INSERT INTO cb_category_twitter (account_id, targeting_category) VALUES ('$id', '$targeting_content')");
}

?>