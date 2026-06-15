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

function cb_build_gallery_content($gals_detail, $model_detail, $use_spinned_text, $script_detail, $cam_site)
{
	// Set cam site
	switch($cam_site){

	// Chaturbate & Camgasm
	case '1':
	case '6':
		return cb_build_gallery_content_cb($gals_detail, $model_detail, $use_spinned_text, $script_detail);
		break;

	// Bongacams
	case '2':
		return cb_build_gallery_content_bc($gals_detail, $model_detail, $use_spinned_text, $script_detail);
		break;

	// LiveJasmin
	case '3':
	case '10':
	case '11':
	case '12':
	case '13':
		return cb_build_gallery_content_lj($gals_detail, $model_detail, $use_spinned_text, $script_detail);
		break;

	// Imlive
	case '4':
		return cb_build_gallery_content_il($gals_detail, $model_detail, $use_spinned_text, $script_detail);
		break;

	// Streamate
	case '5':
	case '8':
	case '9':
		return cb_build_gallery_content_sm($gals_detail, $model_detail, $use_spinned_text, $script_detail);
		break;

	// Xlovecam
	case '7':
		return cb_build_gallery_content_xc($gals_detail, $model_detail, $use_spinned_text, $script_detail);
		break;

	// Camsoda
	case '14':
		return cb_build_gallery_content_cs($gals_detail, $model_detail, $use_spinned_text, $script_detail);
		break;

	// Stripchat
	case '15':
		return cb_build_gallery_content_sc($gals_detail, $model_detail, $use_spinned_text, $script_detail);
		break;
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_gallery_content_cb($gals_detail, $model_detail, $use_spinned_text, $script_detail)
{
	global $maindb;

	$random_text = array("Click Here To See More", "Click Here Now To See More", "Click Here To See My Show",
		"Click Here Now To See My Show", "Click Here To Chat With Me", "Click Here Now To Chat With Me",
		"Click Here To See Me Live", "Click Here Now To See Me Live");

	// Set variables
	$enable_filler_content = $script_detail['enable_filler_content'];
	$select_aggregator = $script_detail['select_aggregator'];
	$white_label_url = $script_detail['white_label_url'];
	$program_type = $script_detail['program_type'];
	$tracking_code = $script_detail['tracking_code'];
	$hotlink_pics = $script_detail['hotlink_pics'];
	$enable_sub_directory = $script_detail['enable_sub_directory'];
	$sub_directory_folder = $script_detail['sub_directory_folder'];
	$display_auto_content = $script_detail['display_auto_content'];

	// Auto-content
	require_once WPBD_PATH . '/auto-content/chaturbate/cb.content.php';

	// IF NOT USING SPINNED TEXT
	if($use_spinned_text != 1){

		// IF GALLERY -> WAS FOUND
		if ($gals_detail && count($gals_detail) > 0) {

			// SET CONTENT
			$gallery_title = $gals_detail['gallery_title'];
			$gallery_click_text = ucwords($gals_detail['gallery_click_text']);
			$gallery_content = ucfirst($gals_detail['gallery_content']);

			switch ($hotlink_pics){

			case '0':
				if ($enable_sub_directory == 1) {
					$gallery_image = $sub_directory_folder . $gals_detail['model_img_path'];
				}
				else {
					$gallery_image = $gals_detail['model_img_path'];
				}
				break;

			case '1':
				$gallery_image = $gals_detail['model_thumbnail'];
				break;
			}

			if ($select_aggregator == 1) {
				if (!empty($tracking_code)) {
					$gallery_click_link = $white_label_url . $gals_detail['model_name'] . '/?track=' . $tracking_code;
				}
				else {
					$gallery_click_link = $white_label_url . $gals_detail['model_name'] . '/';
				}
			}
			else if ($select_aggregator == 2) {

				switch($program_type){

				case '1':
					$gallery_click_link = $gals_detail['model_bio_chat_room_url'];
					break;

				case '2':
					$gallery_click_link = $gals_detail['model_bio_chat_room_url_revshare'];
					break;
				}
			}

			// IF GALLERY CONTENT WAS NOT FOUND
			if (empty($gallery_content)) {

				// If display auto-content
				if ($display_auto_content == 1) {
					$gallery_content = cb_build_auto_content($model_detail, '1');
				}
				else {
					// [5] -  Select gallery content with same orientation as model
					$cntres = mysqli_query($maindb, "SELECT entry_id, post_content FROM cb_content_post_content WHERE used_time='0' AND text_orientation='$model_detail[model_orientation]' LIMIT 1");
					$content_detail = mysqli_fetch_assoc($cntres);

					// Mysql DB failsafe
					if (!$cntres || !mysqli_num_rows($cntres)) {

						switch($enable_filler_content){

						case '1':
							$gallery_content = '';
							break;

						case '2':
							$gallery_content = ucfirst($model_detail['model_bio_content']);
							break;
						}
					}
					else {
						$gallery_content = ucfirst($content_detail['post_content']);

						// UPDATE QUERY
						mysqli_query($maindb, "UPDATE cb_content_post_content SET used_time='1' WHERE entry_id='$content_detail[entry_id]'");
						mysqli_query($maindb, "UPDATE cb_galleries SET gallery_content='$content_detail[post_content]' WHERE entry_id='$gals_detail[entry_id]'");
					}
				}
			}

			// IF GALLERY CLICK TEXT WAS NOT FOUND
			if (empty($gallery_click_text)) {

				// [4] -  Select gallery link with same orientation as model
				$lnkres = mysqli_query($maindb, "SELECT entry_id, clicked_links FROM cb_content_clicked_links WHERE used_time='0' AND text_orientation='$model_detail[model_orientation]' LIMIT 1");
				$link_detail = mysqli_fetch_assoc($lnkres);

				// Mysql DB failsafe
				if (!$lnkres || !mysqli_num_rows($lnkres)) {
					$rand_keys = array_rand($random_text, 1);
					$gallery_click_text = $random_text[$rand_keys];
				}
				else {
					$gallery_click_text = $link_detail['clicked_links'];

					// UPDATE QUERY
					mysqli_query($maindb, "UPDATE cb_content_clicked_links SET used_time='1' WHERE entry_id='$link_detail[entry_id]'");
					mysqli_query($maindb, "UPDATE cb_galleries SET gallery_click_text='$link_detail[clicked_links]' WHERE entry_id='$gals_detail[entry_id]'");
				}
			}
		}

		// IF GALLERY -> WAS NOT FOUND
		else {
			// SET CONTENT
			$gallery_title = ucfirst($model_detail['model_name']);
			$rand_keys = array_rand($random_text, 1);
			$gallery_click_text = $random_text[$rand_keys];

			switch ($hotlink_pics){

			case '0':
				if ($enable_sub_directory == 1) {
					$gallery_image = $sub_directory_folder . $model_detail['model_img_path'];
				}
				else {
					$gallery_image = $model_detail['model_img_path'];
				}
				break;

			case '1':
				$gallery_image = $model_detail['model_thumbnail'];
				break;
			}

			if ($select_aggregator == 1) {
				if (!empty($tracking_code)) {
					$gallery_click_link = $white_label_url . $model_detail['model_name'] . '/?track=' . $tracking_code;
				}
				else {
					$gallery_click_link = $white_label_url . $model_detail['model_name'] . '/';
				}
			}
			else if ($select_aggregator == 2) {

				switch($program_type){

				case '1':
					$gallery_click_link = $model_detail['model_bio_chat_room_url'];
					break;

				case '2':
					$gallery_click_link = $model_detail['model_bio_chat_room_url_revshare'];
					break;
				}
			}

			// If display auto-content
			if ($display_auto_content == 1) {
				$gallery_content = cb_build_auto_content($model_detail, '1');
			}
			else {

				switch($enable_filler_content){

				case '1':
					$gallery_content = '';
					break;

				case '2':
					$gallery_content = ucfirst($model_detail['model_bio_content']);
					break;
				}
			}
		}
	}

	// IF USING SPINNED TEXT
	else {
		// Failsafe
		if (!$model_detail || count($model_detail) < 1) {
			$model_detail = $gals_detail;
		}

		// SET CONTENT
		$gallery_title = ucfirst($model_detail['model_name']);
		$rand_keys = array_rand($random_text, 1);
		$gallery_click_text = $random_text[$rand_keys];

		// CREATE SPINNED CONTENT
		if (empty($model_detail['spinned_content'])) {
			$gallery_content = spin_text($model_detail['model_name'], $maindb);
			if (empty($gallery_content)) {
				$gallery_content = cb_build_auto_content($model_detail, '1');
			}
		}
		else {
			if (!empty($model_detail['spinned_content'])) {
				$gallery_content = $model_detail['spinned_content'];
			}
			else {
				$gallery_content = cb_build_auto_content($model_detail, '1');
			}
		}

		switch ($hotlink_pics){

		case '0':
			if ($enable_sub_directory == 1) {
				$gallery_image = $sub_directory_folder . $model_detail['model_img_path'];
			}
			else {
				$gallery_image = $model_detail['model_img_path'];
			}
			break;

		case '1':
			$gallery_image = $model_detail['model_thumbnail'];
			break;
		}

		if ($select_aggregator == 1) {
			if (!empty($tracking_code)) {
				$gallery_click_link = $white_label_url . $model_detail['model_name'] . '/?track=' . $tracking_code;
			}
			else {
				$gallery_click_link = $white_label_url . $model_detail['model_name'] . '/';
			}
		}
		else if ($select_aggregator == 2) {

			switch($program_type){

			case '1':
				$gallery_click_link = $model_detail['model_bio_chat_room_url'];
				break;

			case '2':
				$gallery_click_link = $model_detail['model_bio_chat_room_url_revshare'];
				break;
			}
		}
	}

	// Set meta description addon
	if (empty($model_detail['model_name'])){
		$model_name = $gals_detail['model_name'];
	}
	else {
		$model_name = $model_detail['model_name'];
	}

	// Shortcodes
	if (!empty($script_detail['shortcode'])){
		$gallery_content = cb_build_shortcode_content($model_detail, $script_detail['shortcode'], $script_detail['cam_site']);
	}

	return array ('gallery_title' => $gallery_title, 'gallery_image' => $gallery_image, 'gallery_content' => $gallery_content, 'gallery_click_link' => $gallery_click_link, 'gallery_click_text' => $gallery_click_text, 'model_name' => $model_name);
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_gallery_content_bc($gals_detail, $model_detail, $use_spinned_text, $script_detail)
{
	global $maindb;

	$random_text = array("Click Here To See More", "Click Here Now To See More", "Click Here To See My Show",
		"Click Here Now To See My Show", "Click Here To Chat With Me", "Click Here Now To Chat With Me",
		"Click Here To See Me Live", "Click Here Now To See Me Live");

	// Set variables
	$select_aggregator = $script_detail['select_aggregator'];
	$white_label_url = $script_detail['white_label_url'];
	$program_type = $script_detail['program_type'];
	$tracking_code = $script_detail['tracking_code'];
	$hotlink_pics = $script_detail['hotlink_pics'];
	$enable_sub_directory = $script_detail['enable_sub_directory'];
	$sub_directory_folder = $script_detail['sub_directory_folder'];
	$display_auto_content = $script_detail['display_auto_content'];
	$enable_filler_content = $script_detail['enable_filler_content'];
	$which_filler_content = $script_detail['which_filler_content'];
	$truncate_filler_content = $script_detail['truncate_filler_content'];
	$remove_russian_text = $script_detail['remove_russian_text'];
	$affiliate_url = $script_detail['affiliate_url'];

	// Auto-content
	require_once WPBD_PATH . '/auto-content/bongacams/cb.content.php';

	// IF NOT USING SPINNED TEXT
	if($use_spinned_text != 1){

		// IF GALLERY -> WAS FOUND
		if ($gals_detail && count($gals_detail) > 0) {

			// SET CONTENT
			$gallery_title = $gals_detail['gallery_title'];
			$gallery_click_text = ucwords($gals_detail['gallery_click_text']);
			$gallery_content = ucfirst($gals_detail['gallery_content']);

			switch ($hotlink_pics){

			case '0':
				if ($enable_sub_directory == 1) {
					$gallery_image = $sub_directory_folder . $gals_detail['model_img_path'];
				}
				else {
					$gallery_image = $gals_detail['model_img_path'];
				}
				break;

			case '1':
				$gallery_image = $gals_detail['model_thumbnail'];
				break;
			}

			if ($select_aggregator == 1) {
				$gallery_click_link = $white_label_url . '' . $gals_detail['model_name'] . '';
			}
			else if ($select_aggregator == 2) {
				$affiliate_url = cb_build_affiliate_url($script_detail, 'program', '1');
				$gallery_click_link = $affiliate_url . $gals_detail['model_name'];
			}

			// IF GALLERY CONTENT WAS NOT FOUND
			if (empty($gallery_content)) {

				// If display auto-content
				if ($display_auto_content == 1) {
					$gallery_content = cb_build_auto_content($model_detail);
				}
				else {
					// [5] -  Select gallery content with same orientation as model
					$cntres = mysqli_query($maindb, "SELECT entry_id, post_content FROM cb_content_post_content WHERE used_time='0' AND text_orientation='$model_detail[model_orientation]' LIMIT 1");
					$content_detail = mysqli_fetch_assoc($cntres);

					// Mysql DB failsafe
					if (!$cntres || !mysqli_num_rows($cntres)) {

						switch($enable_filler_content){
	
						case '1':
							$gallery_content = '';
							break;

						case '2':

							switch($which_filler_content){

							case '1':

								switch($truncate_filler_content){

									case '1':
									$gallery_content = ucfirst($model_detail['model_bio_about_my_show']);
									break;

									case '2':
									$gallery_content = substr(ucfirst($model_detail['model_bio_about_my_show']), 0, 170) . ' ...';
									break;
								}
								break;

							case '2':

								switch($truncate_filler_content){

									case '1':
									$gallery_content = ucfirst($model_detail['model_bio_turns_me_on']);
									break;

									case '2':
									$gallery_content = substr(ucfirst($model_detail['model_bio_turns_me_on']), 0, 170) . ' ...';
									break;
								}
								break;

							case '3':
								$gallery_content = ucfirst($model_detail['model_bio_about_my_show']) . ' ' . ucfirst($model_detail['model_bio_turns_me_on']);
								break;
							}
							break;
						}
					}
					else {
						$gallery_content = ucfirst($content_detail['post_content']);

						// UPDATE QUERY
						mysqli_query($maindb, "UPDATE cb_content_post_content SET used_time='1' WHERE entry_id='$content_detail[entry_id]'");
						mysqli_query($maindb, "UPDATE cb_galleries SET gallery_content='$content_detail[post_content]' WHERE entry_id='$gals_detail[entry_id]'");
					}
				}
			}

			// IF GALLERY CLICK TEXT WAS NOT FOUND
			if (empty($gallery_click_text)) {

				// [4] -  Select gallery link with same orientation as model
				$lnkres = mysqli_query($maindb, "SELECT entry_id, clicked_links FROM cb_content_clicked_links WHERE used_time='0' AND text_orientation='$model_detail[model_orientation]' LIMIT 1");
				$link_detail = mysqli_fetch_assoc($lnkres);

				// Mysql DB failsafe
				if (!$lnkres || !mysqli_num_rows($lnkres)) {
					$rand_keys = array_rand($random_text, 1);
					$gallery_click_text = $random_text[$rand_keys];
				}
				else {
					$gallery_click_text = $link_detail['clicked_links'];

					// UPDATE QUERY
					mysqli_query($maindb, "UPDATE cb_content_clicked_links SET used_time='1' WHERE entry_id='$link_detail[entry_id]'");
					mysqli_query($maindb, "UPDATE cb_galleries SET gallery_click_text='$link_detail[clicked_links]' WHERE entry_id='$gals_detail[entry_id]'");
				}
			}
		}

		// IF GALLERY -> WAS NOT FOUND
		else {

			// SET CONTENT
			$gallery_title = ucfirst($model_detail['model_name']);
			$rand_keys = array_rand($random_text, 1);
			$gallery_click_text = $random_text[$rand_keys];

			switch ($hotlink_pics){

			case '0':
				if ($enable_sub_directory == 1) {
					$gallery_image = $sub_directory_folder . $model_detail['model_img_path'];
				}
				else {
					$gallery_image = $model_detail['model_img_path'];
				}
				break;

			case '1':
				$gallery_image = $model_detail['model_thumbnail'];
				break;
			}

			if ($select_aggregator == 1) {
				$gallery_click_link = $white_label_url . '' . $model_detail['model_name'] . '';
			}
			else if ($select_aggregator == 2) {
				$affiliate_url = cb_build_affiliate_url($script_detail, 'program', '1');
				$gallery_click_link = $affiliate_url . $model_detail['model_name'];
			}

			// If display auto-content
			if ($display_auto_content == 1) {
				$gallery_content = cb_build_auto_content($model_detail);
			}
			else {
				switch($enable_filler_content){
	
				case '1':
					$gallery_content = '';
					break;

				case '2':

					switch($which_filler_content){

					case '1':

						switch($truncate_filler_content){

							case '1':
							$gallery_content = ucfirst($model_detail['model_bio_about_my_show']);
							break;

							case '2':
							$gallery_content = substr(ucfirst($model_detail['model_bio_about_my_show']), 0, 170) . ' ...';
							break;
						}
						break;

					case '2':

						switch($truncate_filler_content){

							case '1':
							$gallery_content = ucfirst($model_detail['model_bio_turns_me_on']);
							break;

							case '2':
							$gallery_content = substr(ucfirst($model_detail['model_bio_turns_me_on']), 0, 170) . ' ...';
							break;
						}
						break;

					case '3':
						$gallery_content = ucfirst($model_detail['model_bio_about_my_show']) . ' ' . ucfirst($model_detail['model_bio_turns_me_on']);
						break;
					}
					break;
				}
			}
		}

		// Decide Russian text
		if ($remove_russian_text == 1) {
			$contains_cyrillic = (bool) preg_match('/[\p{Cyrillic}]/u', $gallery_content);
			if ($contains_cyrillic) {
				$gallery_content = '';
			}
		}
	}

	// IF USING SPINNED TEXT
	else {
		// Failsafe
		if (!$model_detail || count($model_detail) < 1) {
			$model_detail = $gals_detail;
		}

		// SET CONTENT
		$gallery_title = ucfirst($model_detail['model_name']);
		$rand_keys = array_rand($random_text, 1);
		$gallery_click_text = $random_text[$rand_keys];

		// CREATE SPINNED CONTENT
		if (empty($model_detail['spinned_content'])) {
			$gallery_content = spin_text($model_detail['model_name'], $maindb);
			if (empty($gallery_content)) {
				$gallery_content = cb_build_auto_content($model_detail);
			}
		}
		else {
			if (!empty($model_detail['spinned_content'])) {
				$gallery_content = $model_detail['spinned_content'];
			}
			else {
				$gallery_content = cb_build_auto_content($model_detail);
			}
		}

		switch ($hotlink_pics){

		case '0':
			if ($enable_sub_directory == 1) {
				$gallery_image = $sub_directory_folder . $model_detail['model_img_path'];
			}
			else {
				$gallery_image = $model_detail['model_img_path'];
			}
			break;

		case '1':
			$gallery_image = $model_detail['model_thumbnail'];
			break;
		}

		if ($select_aggregator == 1) {
			$gallery_click_link = $white_label_url . '' . $model_detail['model_name'] . '';
		}
		else if ($select_aggregator == 2) {
			$affiliate_url = cb_build_affiliate_url($script_detail, 'program', '1');
			$gallery_click_link = $affiliate_url . $model_detail['model_name'];
		}
	}

	// Set meta description addon
	if (empty($model_detail['model_name'])){
		$model_name = $gals_detail['model_name'];
	}
	else {
		$model_name = $model_detail['model_name'];
	}

	// Use HTTPS
	if ($script_detail['use_https'] == 1) {
		$gallery_click_link = str_replace('http:', 'https:', $gallery_click_link);
	}

	// Shortcodes
	if (!empty($script_detail['shortcode'])){
		$gallery_content = cb_build_shortcode_content($model_detail, $script_detail['shortcode'], $script_detail['cam_site']);
	}

	return array ('gallery_title' => $gallery_title, 'gallery_image' => $gallery_image, 'gallery_content' => $gallery_content, 'gallery_click_link' => $gallery_click_link, 'gallery_click_text' => $gallery_click_text, 'model_name' => $model_name);
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_gallery_content_lj($gals_detail, $model_detail, $use_spinned_text, $script_detail)
{
	global $maindb;

	$random_text = array("Click Here To See More", "Click Here Now To See More", "Click Here To See My Show",
		"Click Here Now To See My Show", "Click Here To Chat With Me", "Click Here Now To Chat With Me",
		"Click Here To See Me Live", "Click Here Now To See Me Live");

	// Set variables
	$select_aggregator = $script_detail['select_aggregator'];
	$white_label_url = $script_detail['white_label_url'];
	$program_type = $script_detail['program_type'];
	$tracking_code = $script_detail['tracking_code'];
	$hotlink_pics = $script_detail['hotlink_pics'];
	$enable_sub_directory = $script_detail['enable_sub_directory'];
	$sub_directory_folder = $script_detail['sub_directory_folder'];
	$display_auto_content = $script_detail['display_auto_content'];
	$enable_filler_content = $script_detail['enable_filler_content'];
	$which_filler_content = $script_detail['which_filler_content'];
	$truncate_filler_content = $script_detail['truncate_filler_content'];
	$cam_site = $script_detail['cam_site'];

	// Auto-content
	require_once WPBD_PATH . '/auto-content/livejasmin/cb.content.php';

	// IF NOT USING SPINNED TEXT
	if($use_spinned_text != 1){

		// IF GALLERY -> WAS FOUND
		if ($gals_detail && count($gals_detail) > 0) {

			// SET CONTENT
			$gallery_title = $gals_detail['gallery_title'];
			$gallery_click_text = ucwords($gals_detail['gallery_click_text']);
			$gallery_content = ucfirst($gals_detail['gallery_content']);

			switch ($hotlink_pics){

			case '0':
				if ($enable_sub_directory == 1) {
					$gallery_image = $sub_directory_folder . $gals_detail['model_img_path'];
				}
				else {
					$gallery_image = $gals_detail['model_img_path'];
				}
				break;

			case '1':
				$gallery_image = $gals_detail['model_thumbnail'];
				break;
			}

			if ($select_aggregator == 1) {
				$gallery_click_link = $white_label_url . 'chat/' . $gals_detail['model_name'] . '';
			}
			else if ($select_aggregator == 2) {
				$affiliate_url = cb_build_affiliate_url($script_detail, 'program', $program_type);
				$gallery_click_link = str_replace('MODEL_NAME', $gals_detail['model_name'], $affiliate_url);
			}

			// IF GALLERY CONTENT WAS NOT FOUND
			if (empty($gallery_content)) {

				// If display auto-content
				if ($display_auto_content == 1) {
					$gallery_content = cb_build_auto_content($model_detail, $cam_site);
				}
				else {
					// [5] -  Select gallery content with same orientation as model
					$cntres = mysqli_query($maindb, "SELECT entry_id, post_content FROM cb_content_post_content WHERE used_time='0' AND text_orientation='$model_detail[model_orientation]' LIMIT 1");
					$content_detail = mysqli_fetch_assoc($cntres);

					// Mysql DB failsafe
					if (!$cntres || !mysqli_num_rows($cntres)) {

						switch($enable_filler_content){
	
						case '1':
							$gallery_content = '';
							break;

						case '2':

							switch($which_filler_content){

							case '1':

								switch($truncate_filler_content){

									case '1':
									$gallery_content = ucfirst($model_detail['model_bio_about_my_show']);
									break;

									case '2':
									$gallery_content = substr(ucfirst($model_detail['model_bio_about_my_show']), 0, 170) . ' ...';
									break;
								}
								break;

							case '2':

								switch($truncate_filler_content){

									case '1':
									$gallery_content = ucfirst($model_detail['model_bio_turns_me_on']);
									break;

									case '2':
									$gallery_content = substr(ucfirst($model_detail['model_bio_turns_me_on']), 0, 170) . ' ...';
									break;
								}
								break;

							case '3':

								switch($truncate_filler_content){

									case '1':
									$gallery_content = ucfirst($model_detail['model_bio_my_expertise']);
									break;

									case '2':
									$gallery_content = substr(ucfirst($model_detail['model_bio_my_expertise']), 0, 170) . ' ...';
									break;
								}
								break;

							case '4':

								switch($truncate_filler_content){

									case '1':
									$gallery_content = ucfirst($model_detail['model_bio_about_my_show']) . ' ' . ucfirst($model_detail['model_bio_turns_me_on']) . ' ' . ucfirst($model_detail['model_bio_my_expertise']);
									break;

									case '2':
									$gallery_content = ucfirst($model_detail['model_bio_about_my_show']) . ' ' . ucfirst($model_detail['model_bio_turns_me_on']) . ' ' . ucfirst($model_detail['model_bio_my_expertise']);
									$gallery_content = substr(ucfirst($gallery_content), 0, 170) . ' ...';
									break;
								}
								break;
							}
							break;
						}
					}
					else {
						$gallery_content = ucfirst($content_detail['post_content']);

						// UPDATE QUERY
						mysqli_query($maindb, "UPDATE cb_content_post_content SET used_time='1' WHERE entry_id='$content_detail[entry_id]'");
						mysqli_query($maindb, "UPDATE cb_galleries SET gallery_content='$content_detail[post_content]' WHERE entry_id='$gals_detail[entry_id]'");
					}
				}
			}

			// IF GALLERY CLICK TEXT WAS NOT FOUND
			if (empty($gallery_click_text)) {

				// [4] -  Select gallery link with same orientation as model
				$lnkres = mysqli_query($maindb, "SELECT entry_id, clicked_links FROM cb_content_clicked_links WHERE used_time='0' AND text_orientation='$model_detail[model_orientation]' LIMIT 1");
				$link_detail = mysqli_fetch_assoc($lnkres);

				// Mysql DB failsafe
				if (!$lnkres || !mysqli_num_rows($lnkres)) {
					$rand_keys = array_rand($random_text, 1);
					$gallery_click_text = $random_text[$rand_keys];
				}
				else {
					$gallery_click_text = $link_detail['clicked_links'];

					// UPDATE QUERY
					mysqli_query($maindb, "UPDATE cb_content_clicked_links SET used_time='1' WHERE entry_id='$link_detail[entry_id]'");
					mysqli_query($maindb, "UPDATE cb_galleries SET gallery_click_text='$link_detail[clicked_links]' WHERE entry_id='$gals_detail[entry_id]'");
				}
			}
		}

		// IF GALLERY -> WAS NOT FOUND
		else {
			// SET CONTENT
			$gallery_title = ucfirst($model_detail['model_name']);
			$rand_keys = array_rand($random_text, 1);
			$gallery_click_text = $random_text[$rand_keys];

			switch ($hotlink_pics){

			case '0':
				if ($enable_sub_directory == 1) {
					$gallery_image = $sub_directory_folder . $model_detail['model_img_path'];
				}
				else {
					$gallery_image = $model_detail['model_img_path'];
				}
				break;

			case '1':
				$gallery_image = $model_detail['model_thumbnail'];
				break;
			}

			if ($select_aggregator == 1) {
				$gallery_click_link = $white_label_url . 'chat/' . $model_detail['model_name'] . '';
			}
			else if ($select_aggregator == 2) {
				$affiliate_url = cb_build_affiliate_url($script_detail, 'program', $program_type);
				$gallery_click_link = str_replace('MODEL_NAME', $model_detail['model_name'], $affiliate_url);
			}

			// If display auto-content
			if ($display_auto_content == 1) {
				$gallery_content = cb_build_auto_content($model_detail, $cam_site);
			}
			else {
				switch($enable_filler_content){
	
				case '1':
					$gallery_content = '';
					break;

				case '2':

					switch($which_filler_content){

					case '1':

						switch($truncate_filler_content){

							case '1':
							$gallery_content = ucfirst($model_detail['model_bio_about_my_show']);
							break;

							case '2':
							$gallery_content = substr(ucfirst($model_detail['model_bio_about_my_show']), 0, 170) . ' ...';
							break;
						}
						break;

					case '2':

						switch($truncate_filler_content){

							case '1':
							$gallery_content = ucfirst($model_detail['model_bio_turns_me_on']);
							break;

							case '2':
							$gallery_content = substr(ucfirst($model_detail['model_bio_turns_me_on']), 0, 170) . ' ...';
							break;
						}
						break;

					case '3':

						switch($truncate_filler_content){

							case '1':
							$gallery_content = ucfirst($model_detail['model_bio_my_expertise']);
							break;

							case '2':
							$gallery_content = substr(ucfirst($model_detail['model_bio_my_expertise']), 0, 170) . ' ...';
							break;
						}
						break;

					case '4':

						switch($truncate_filler_content){

							case '1':
							$gallery_content = ucfirst($model_detail['model_bio_about_my_show']) . ' ' . ucfirst($model_detail['model_bio_turns_me_on']) . ' ' . ucfirst($model_detail['model_bio_my_expertise']);
							break;

							case '2':
							$gallery_content = ucfirst($model_detail['model_bio_about_my_show']) . ' ' . ucfirst($model_detail['model_bio_turns_me_on']) . ' ' . ucfirst($model_detail['model_bio_my_expertise']);
							$gallery_content = substr(ucfirst($gallery_content), 0, 170) . ' ...';
							break;
						}
						break;
					}
					break;
				}
			}
		}
	}

	// IF USING SPINNED TEXT
	else {
		// Failsafe
		if (!$model_detail || count($model_detail) < 1) {
			$model_detail = $gals_detail;
		}

		// SET CONTENT
		$gallery_title = ucfirst($model_detail['model_name']);
		$rand_keys = array_rand($random_text, 1);
		$gallery_click_text = $random_text[$rand_keys];

		// CREATE SPINNED CONTENT
		if (empty($model_detail['spinned_content'])) {
			$gallery_content = spin_text($model_detail['model_name'], $maindb);
			if (empty($gallery_content)) {
				$gallery_content = cb_build_auto_content($model_detail, $cam_site);
			}
		}
		else {
			if (!empty($model_detail['spinned_content'])) {
				$gallery_content = $model_detail['spinned_content'];
			}
			else {
				$gallery_content = cb_build_auto_content($model_detail, $cam_site);
			}
		}

		switch ($hotlink_pics){

		case '0':
			if ($enable_sub_directory == 1) {
				$gallery_image = $sub_directory_folder . $model_detail['model_img_path'];
			}
			else {
				$gallery_image = $model_detail['model_img_path'];
			}
			break;

		case '1':
			$gallery_image = $model_detail['model_thumbnail'];
			break;
		}

		if ($select_aggregator == 1) {
			$gallery_click_link = $white_label_url . 'chat/' . $model_detail['model_name'] . '';
		}
		else if ($select_aggregator == 2) {
			$affiliate_url = cb_build_affiliate_url($script_detail, 'program', $program_type);
			$gallery_click_link = str_replace('MODEL_NAME', $model_detail['model_name'], $affiliate_url);
		}
	}

	// Set meta description addon
	if (empty($model_detail['model_name'])){
		$model_name = $gals_detail['model_name'];
	}
	else {
		$model_name = $model_detail['model_name'];
	}

	// Use HTTPS
	if ($script_detail['use_https'] == 1) {
		$gallery_click_link = str_replace('http:', 'https:', $gallery_click_link);
	}

	// Shortcodes
	if (!empty($script_detail['shortcode'])){
		$gallery_content = cb_build_shortcode_content($model_detail, $script_detail['shortcode'], $script_detail['cam_site']);
	}

	return array ('gallery_title' => $gallery_title, 'gallery_image' => $gallery_image, 'gallery_content' => $gallery_content, 'gallery_click_link' => $gallery_click_link, 'gallery_click_text' => $gallery_click_text, 'model_name' => $model_name);
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_gallery_content_sm($gals_detail, $model_detail, $use_spinned_text, $script_detail)
{
	global $maindb;

	$random_text = array("Click Here To See More", "Click Here Now To See More", "Click Here To See My Show",
		"Click Here Now To See My Show", "Click Here To Chat With Me", "Click Here Now To Chat With Me",
		"Click Here To See Me Live", "Click Here Now To See Me Live");

	// Set variables
	$select_aggregator = $script_detail['select_aggregator'];
	$white_label_url = $script_detail['white_label_url'];
	$program_type = $script_detail['program_type'];
	$tracking_code = $script_detail['tracking_code'];
	$hotlink_pics = $script_detail['hotlink_pics'];
	$enable_sub_directory = $script_detail['enable_sub_directory'];
	$sub_directory_folder = $script_detail['sub_directory_folder'];
	$display_auto_content = $script_detail['display_auto_content'];
	$enable_filler_content = $script_detail['enable_filler_content'];
	$which_filler_content = $script_detail['which_filler_content'];
	$truncate_filler_content = $script_detail['truncate_filler_content'];
	$cam_site = $script_detail['cam_site'];

	// Auto-content
	require_once WPBD_PATH . '/auto-content/streamate/cb.content.php';

	// IF NOT USING SPINNED TEXT
	if($use_spinned_text != 1){

		// IF GALLERY -> WAS FOUND
		if ($gals_detail && count($gals_detail) > 0) {

			// SET CONTENT
			$gallery_title = $gals_detail['gallery_title'];
			$gallery_click_text = ucwords($gals_detail['gallery_click_text']);
			$gallery_content = ucfirst($gals_detail['gallery_content']);

			switch ($hotlink_pics){

			case '0':
				if ($enable_sub_directory == 1) {
					$gallery_image = $sub_directory_folder . $gals_detail['model_img_path'];
				}
				else {
					$gallery_image = $gals_detail['model_img_path'];
				}
				break;

			case '1':
				$gallery_image = $gals_detail['model_thumbnail'];
				break;
			}

			if ($select_aggregator == 1) {
				$gallery_click_link = $white_label_url . 'cam/' . $gals_detail['model_name'] . '/';
			}
			else if ($select_aggregator == 2) {
				$affiliate_url = cb_build_affiliate_url($script_detail, 'program', $program_type);
				$gallery_click_link = str_replace('MODEL_NAME', $gals_detail['model_name'], $affiliate_url);
			}

			// IF GALLERY CONTENT WAS NOT FOUND
			if (empty($gallery_content)) {

				// If display auto-content
				if ($display_auto_content == 1) {
					$gallery_content = cb_build_auto_content($model_detail, $cam_site);
				}
				else {
					// [5] -  Select gallery content with same orientation as model
					$cntres = mysqli_query($maindb, "SELECT entry_id, post_content FROM cb_content_post_content WHERE used_time='0' AND text_orientation='$model_detail[model_orientation]' LIMIT 1");
					$content_detail = mysqli_fetch_assoc($cntres);

					// Mysql DB failsafe
					if (!$cntres || !mysqli_num_rows($cntres)) {

						switch($enable_filler_content){
	
						case '1':
							$gallery_content = '';
							break;

						case '2':

							switch($which_filler_content){

							case '1':

								switch($truncate_filler_content){

									case '1':
									$gallery_content = ucfirst($model_detail['model_bio_about_my_show']);
									break;

									case '2':
									$gallery_content = substr(ucfirst($model_detail['model_bio_about_my_show']), 0, 170) . ' ...';
									break;
								}
								break;

							case '2':

								switch($truncate_filler_content){

									case '1':
									$gallery_content = ucfirst($model_detail['model_bio_turns_me_on']);
									break;

									case '2':
									$gallery_content = substr(ucfirst($model_detail['model_bio_turns_me_on']), 0, 170) . ' ...';
									break;
								}
								break;

							case '3':

								switch($truncate_filler_content){

									case '1':
									$gallery_content = ucfirst($model_detail['model_bio_my_expertise']);
									break;

									case '2':
									$gallery_content = substr(ucfirst($model_detail['model_bio_my_expertise']), 0, 170) . ' ...';
									break;
								}
								break;

							case '4':
								switch($truncate_filler_content){

									case '1':
									$gallery_content = ucfirst($model_detail['model_bio_about_my_show']) . ' ' . ucfirst($model_detail['model_bio_turns_me_on']) . ' ' . ucfirst($model_detail['model_bio_my_expertise']);
									break;

									case '2':
									$gallery_content = ucfirst($model_detail['model_bio_about_my_show']) . ' ' . ucfirst($model_detail['model_bio_turns_me_on']) . ' ' . ucfirst($model_detail['model_bio_my_expertise']);
									$gallery_content = substr(ucfirst($gallery_content), 0, 170) . ' ...';
									break;
								}
								break;
							}
							break;
						}
					}
					else {
						$gallery_content = ucfirst($content_detail['post_content']);

						// UPDATE QUERY
						mysqli_query($maindb, "UPDATE cb_content_post_content SET used_time='1' WHERE entry_id='$content_detail[entry_id]'");
						mysqli_query($maindb, "UPDATE cb_galleries SET gallery_content='$content_detail[post_content]' WHERE entry_id='$gals_detail[entry_id]'");
					}
				}
			}

			// IF GALLERY CLICK TEXT WAS NOT FOUND
			if (empty($gallery_click_text)) {

				// [4] -  Select gallery link with same orientation as model
				$lnkres = mysqli_query($maindb, "SELECT entry_id, clicked_links FROM cb_content_clicked_links WHERE used_time='0' AND text_orientation='$model_detail[model_orientation]' LIMIT 1");
				$link_detail = mysqli_fetch_assoc($lnkres);

				// Mysql DB failsafe
				if (!$lnkres || !mysqli_num_rows($lnkres)) {
					$rand_keys = array_rand($random_text, 1);
					$gallery_click_text = $random_text[$rand_keys];
				}
				else {
					$gallery_click_text = $link_detail['clicked_links'];

					// UPDATE QUERY
					mysqli_query($maindb, "UPDATE cb_content_clicked_links SET used_time='1' WHERE entry_id='$link_detail[entry_id]'");
					mysqli_query($maindb, "UPDATE cb_galleries SET gallery_click_text='$link_detail[clicked_links]' WHERE entry_id='$gals_detail[entry_id]'");
				}
			}
		}

		// IF GALLERY -> WAS NOT FOUND
		else {
			// SET CONTENT
			$gallery_title = ucfirst($model_detail['model_name']);
			$rand_keys = array_rand($random_text, 1);
			$gallery_click_text = $random_text[$rand_keys];

			switch ($hotlink_pics){

			case '0':
				if ($enable_sub_directory == 1) {
					$gallery_image = $sub_directory_folder . $model_detail['model_img_path'];
				}
				else {
					$gallery_image = $model_detail['model_img_path'];
				}
				break;

			case '1':
				$gallery_image = $model_detail['model_thumbnail'];
				break;
			}

			if ($select_aggregator == 1) {
				$gallery_click_link = $white_label_url . 'cam/' . $model_detail['model_name'] . '/';
			}
			else if ($select_aggregator == 2) {
				$affiliate_url = cb_build_affiliate_url($script_detail, 'program', $program_type);
				$gallery_click_link = str_replace('MODEL_NAME', $model_detail['model_name'], $affiliate_url);
			}

			// If display auto-content
			if ($display_auto_content == 1) {
				$gallery_content = cb_build_auto_content($model_detail, $cam_site);
			}
			else {
				switch($enable_filler_content){
	
				case '1':
					$gallery_content = '';
					break;

				case '2':

					switch($which_filler_content){

					case '1':

						switch($truncate_filler_content){

							case '1':
							$gallery_content = ucfirst($model_detail['model_bio_about_my_show']);
							break;

							case '2':
							$gallery_content = substr(ucfirst($model_detail['model_bio_about_my_show']), 0, 170) . ' ...';
							break;
						}
						break;

					case '2':

						switch($truncate_filler_content){

							case '1':
							$gallery_content = ucfirst($model_detail['model_bio_turns_me_on']);
							break;

							case '2':
							$gallery_content = substr(ucfirst($model_detail['model_bio_turns_me_on']), 0, 170) . ' ...';
							break;
						}
						break;

					case '3':

						switch($truncate_filler_content){

							case '1':
							$gallery_content = ucfirst($model_detail['model_bio_my_expertise']);
							break;

							case '2':
							$gallery_content = substr(ucfirst($model_detail['model_bio_my_expertise']), 0, 170) . ' ...';
							break;
						}
						break;

					case '4':

						switch($truncate_filler_content){

							case '1':
							$gallery_content = ucfirst($model_detail['model_bio_about_my_show']) . ' ' . ucfirst($model_detail['model_bio_turns_me_on']) . ' ' . ucfirst($model_detail['model_bio_my_expertise']);
							break;

							case '2':
							$gallery_content = ucfirst($model_detail['model_bio_about_my_show']) . ' ' . ucfirst($model_detail['model_bio_turns_me_on']) . ' ' . ucfirst($model_detail['model_bio_my_expertise']);
							$gallery_content = substr(ucfirst($gallery_content), 0, 170) . ' ...';
							break;
						}
						break;
					}
					break;
				}
			}
		}
	}

	// IF USING SPINNED TEXT
	else {
		// Failsafe
		if (!$model_detail || count($model_detail) < 1) {
			$model_detail = $gals_detail;
		}

		// SET CONTENT
		$gallery_title = ucfirst($model_detail['model_name']);
		$rand_keys = array_rand($random_text, 1);
		$gallery_click_text = $random_text[$rand_keys];

		// CREATE SPINNED CONTENT
		if (empty($model_detail['spinned_content'])) {
			$gallery_content = spin_text($model_detail['model_name'], $maindb);
			if (empty($gallery_content)) {
				$gallery_content = cb_build_auto_content($model_detail, $cam_site);
			}
		}
		else {
			if (!empty($model_detail['spinned_content'])) {
				$gallery_content = $model_detail['spinned_content'];
			}
			else {
				$gallery_content = cb_build_auto_content($model_detail, $cam_site);
			}
		}

		switch ($hotlink_pics){

		case '0':
			if ($enable_sub_directory == 1) {
				$gallery_image = $sub_directory_folder . $model_detail['model_img_path'];
			}
			else {
				$gallery_image = $model_detail['model_img_path'];
			}
			break;

		case '1':
			$gallery_image = $model_detail['model_thumbnail'];
			break;
		}

		if ($select_aggregator == 1) {
			$gallery_click_link = $white_label_url . 'cam/' . $model_detail['model_name'] . '/';
		}
		else if ($select_aggregator == 2) {
			$affiliate_url = cb_build_affiliate_url($script_detail, 'program', $program_type);
			$gallery_click_link = str_replace('MODEL_NAME', $model_detail['model_name'], $affiliate_url);
		}
	}

	// Set meta description addon
	if (empty($model_detail['model_name'])){
		$model_name = $gals_detail['model_name'];
	}
	else {
		$model_name = $model_detail['model_name'];
	}

	// Use HTTPS
	if ($script_detail['use_https'] == 1) {
		$gallery_click_link = str_replace('http:', 'https:', $gallery_click_link);
	}

	// Shortcodes
	if (!empty($script_detail['shortcode'])){
		$gallery_content = cb_build_shortcode_content($model_detail, $script_detail['shortcode'], $script_detail['cam_site']);
	}

	return array ('gallery_title' => $gallery_title, 'gallery_image' => $gallery_image, 'gallery_content' => $gallery_content, 'gallery_click_link' => $gallery_click_link, 'gallery_click_text' => $gallery_click_text, 'model_name' => $model_name);
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_gallery_content_il($gals_detail, $model_detail, $use_spinned_text, $script_detail)
{
	global $maindb;

	$random_text = array("Click Here To See More", "Click Here Now To See More", "Click Here To See My Show",
		"Click Here Now To See My Show", "Click Here To Chat With Me", "Click Here Now To Chat With Me",
		"Click Here To See Me Live", "Click Here Now To See Me Live");

	// Set variables
	$select_aggregator = $script_detail['select_aggregator'];
	$white_label_url = $script_detail['white_label_url'];
	$program_type = $script_detail['program_type'];
	$tracking_code = $script_detail['tracking_code'];
	$hotlink_pics = $script_detail['hotlink_pics'];
	$enable_sub_directory = $script_detail['enable_sub_directory'];
	$sub_directory_folder = $script_detail['sub_directory_folder'];
	$display_auto_content = $script_detail['display_auto_content'];
	$enable_filler_content = $script_detail['enable_filler_content'];
	$which_filler_content = $script_detail['which_filler_content'];
	$truncate_filler_content = $script_detail['truncate_filler_content'];

	// Auto-content
	require_once WPBD_PATH . '/auto-content/imlive/cb.content.php';

	// IF NOT USING SPINNED TEXT
	if($use_spinned_text != 1){

		// IF GALLERY -> WAS FOUND
		if ($gals_detail && count($gals_detail) > 0) {

			// SET CONTENT
			$gallery_title = $gals_detail['gallery_title'];
			$gallery_click_text = ucwords($gals_detail['gallery_click_text']);
			$gallery_content = ucfirst($gals_detail['gallery_content']);

			switch ($hotlink_pics){

			case '0':
				if ($enable_sub_directory == 1) {
					$gallery_image = $sub_directory_folder . $gals_detail['model_img_path'];
				}
				else {
					$gallery_image = $gals_detail['model_img_path'];
				}
				break;

			case '1':
				$gallery_image = $gals_detail['model_thumbnail'];
				break;
			}

			if ($select_aggregator == 1) {
				$gallery_click_link = $white_label_url . 'free-videochat/' . $gals_detail['model_name'] . '';
			}
			else if ($select_aggregator == 2) {
				$affiliate_url = cb_build_affiliate_url($script_detail, 'program', $program_type);
				$gallery_click_link = str_replace('MODEL_NAME', $gals_detail['model_bio_id'], $affiliate_url);
			}

			// IF GALLERY CONTENT WAS NOT FOUND
			if (empty($gallery_content)) {

				// If display auto-content
				if ($display_auto_content == 1) {
					$gallery_content = cb_build_auto_content($model_detail);
				}
				else {
					// [5] -  Select gallery content with same orientation as model
					$cntres = mysqli_query($maindb, "SELECT entry_id, post_content FROM cb_content_post_content WHERE used_time='0' AND text_orientation='$model_detail[model_orientation]' LIMIT 1");
					$content_detail = mysqli_fetch_assoc($cntres);

					// Mysql DB failsafe
					if (!$cntres || !mysqli_num_rows($cntres)) {

						switch($enable_filler_content){
	
						case '1':
							$gallery_content = '';
							break;

						case '2':

							switch($which_filler_content){

							case '1':

								switch($truncate_filler_content){

									case '1':
									$gallery_content = ucfirst($model_detail['model_bio_about_my_show']);
									break;

									case '2':
									$gallery_content = substr(ucfirst($model_detail['model_bio_about_my_show']), 0, 170) . ' ...';
									break;
								}
								break;

							case '2':

								switch($truncate_filler_content){

									case '1':
									$gallery_content = ucfirst($model_detail['model_bio_turns_me_on']);
									break;

									case '2':
									$gallery_content = substr(ucfirst($model_detail['model_bio_turns_me_on']), 0, 170) . ' ...';
									break;
								}
								break;

							case '3':

								switch($truncate_filler_content){

									case '1':
									$gallery_content = ucfirst($model_detail['model_bio_willingnesses']);
									break;

									case '2':
									$gallery_content = substr(ucfirst($model_detail['model_bio_willingnesses']), 0, 170) . ' ...';
									break;
								}
								break;

							case '4':
								switch($truncate_filler_content){

									case '1':
									$gallery_content = ucfirst($model_detail['model_bio_my_expertise']);
									break;

									case '2':
									$gallery_content = substr(ucfirst($model_detail['model_bio_my_expertise']), 0, 170) . ' ...';
									break;
								}
								break;

							case '5':

								switch($truncate_filler_content){

									case '1':
									$gallery_content = ucfirst($model_detail['model_bio_appearances']);
									break;

									case '2':
									$gallery_content = substr(ucfirst($model_detail['model_bio_appearances']), 0, 170) . ' ...';
									break;
								}
								break;

							case '6':

								switch($truncate_filler_content){

									case '1':
									$gallery_content = ucfirst($model_detail['model_bio_about_my_show']) . ' ' . ucfirst($model_detail['model_bio_turns_me_on']) . ' ' . ucfirst($model_detail['model_bio_willingnesses']) . ' ' . ucfirst($model_detail['model_bio_my_expertise']) . ' ' . ucfirst($model_detail['model_bio_appearances']);
									break;

									case '2':
									$gallery_content = ucfirst($model_detail['model_bio_about_my_show']) . ' ' . ucfirst($model_detail['model_bio_turns_me_on']) . ' ' . ucfirst($model_detail['model_bio_willingnesses']) . ' ' . ucfirst($model_detail['model_bio_my_expertise']) . ' ' . ucfirst($model_detail['model_bio_appearances']);
									$gallery_content = substr(ucfirst($gallery_content), 0, 170) . ' ...';
									break;
								}
								break;
							}
							break;
						}
					}
					else {
						$gallery_content = ucfirst($content_detail['post_content']);

						// UPDATE QUERY
						mysqli_query($maindb, "UPDATE cb_content_post_content SET used_time='1' WHERE entry_id='$content_detail[entry_id]'");
						mysqli_query($maindb, "UPDATE cb_galleries SET gallery_content='$content_detail[post_content]' WHERE entry_id='$gals_detail[entry_id]'");
					}
				}
			}

			// IF GALLERY CLICK TEXT WAS NOT FOUND
			if (empty($gallery_click_text)) {

				// [4] -  Select gallery link with same orientation as model
				$lnkres = mysqli_query($maindb, "SELECT entry_id, clicked_links FROM cb_content_clicked_links WHERE used_time='0' AND text_orientation='$model_detail[model_orientation]' LIMIT 1");
				$link_detail = mysqli_fetch_assoc($lnkres);

				// Mysql DB failsafe
				if (!$lnkres || !mysqli_num_rows($lnkres)) {
					$rand_keys = array_rand($random_text, 1);
					$gallery_click_text = $random_text[$rand_keys];
				}
				else {
					$gallery_click_text = $link_detail['clicked_links'];

					// UPDATE QUERY
					mysqli_query($maindb, "UPDATE cb_content_clicked_links SET used_time='1' WHERE entry_id='$link_detail[entry_id]'");
					mysqli_query($maindb, "UPDATE cb_galleries SET gallery_click_text='$link_detail[clicked_links]' WHERE entry_id='$gals_detail[entry_id]'");
				}
			}
		}

		// IF GALLERY -> WAS NOT FOUND
		else {
			// SET CONTENT
			$gallery_title = ucfirst($model_detail['model_name']);
			$rand_keys = array_rand($random_text, 1);
			$gallery_click_text = $random_text[$rand_keys];

			switch ($hotlink_pics){

			case '0':
				if ($enable_sub_directory == 1) {
					$gallery_image = $sub_directory_folder . $model_detail['model_img_path'];
				}
				else {
					$gallery_image = $model_detail['model_img_path'];
				}
				break;

			case '1':
				$gallery_image = $model_detail['model_thumbnail'];
				break;
			}

			if ($select_aggregator == 1) {
				$gallery_click_link = $white_label_url . 'free-videochat/' . $model_detail['model_name'] . '';
			}
			else if ($select_aggregator == 2) {
				$affiliate_url = cb_build_affiliate_url($script_detail, 'program', $program_type);
				$gallery_click_link = str_replace('MODEL_NAME', $model_detail['model_bio_id'], $affiliate_url);
			}

			// If display auto-content
			if ($display_auto_content == 1) {
				$gallery_content = cb_build_auto_content($model_detail);
			}
			else {
				switch($enable_filler_content){
	
				case '1':
					$gallery_content = '';
					break;

				case '2':

					switch($which_filler_content){

					case '1':

						switch($truncate_filler_content){

							case '1':
							$gallery_content = ucfirst($model_detail['model_bio_about_my_show']);
							break;

							case '2':
							$gallery_content = substr(ucfirst($model_detail['model_bio_about_my_show']), 0, 170) . ' ...';
							break;
						}
						break;

					case '2':

						switch($truncate_filler_content){

							case '1':
							$gallery_content = ucfirst($model_detail['model_bio_turns_me_on']);
							break;

							case '2':
							$gallery_content = substr(ucfirst($model_detail['model_bio_turns_me_on']), 0, 170) . ' ...';
							break;
						}
							break;

					case '3':

						switch($truncate_filler_content){

							case '1':
							$gallery_content = ucfirst($model_detail['model_bio_willingnesses']);
							break;

							case '2':
							$gallery_content = substr(ucfirst($model_detail['model_bio_willingnesses']), 0, 170) . ' ...';
							break;
						}
						break;

					case '4':

						switch($truncate_filler_content){

							case '1':
							$gallery_content = ucfirst($model_detail['model_bio_my_expertise']);
							break;

							case '2':
							$gallery_content = substr(ucfirst($model_detail['model_bio_my_expertise']), 0, 170) . ' ...';
							break;
						}
						break;

					case '5':

						switch($truncate_filler_content){

							case '1':
							$gallery_content = ucfirst($model_detail['model_bio_appearances']);
							break;

							case '2':
							$gallery_content = substr(ucfirst($model_detail['model_bio_appearances']), 0, 170) . ' ...';
							break;
						}
						break;

					case '6':

						switch($truncate_filler_content){

							case '1':
							$gallery_content = ucfirst($model_detail['model_bio_about_my_show']) . ' ' . ucfirst($model_detail['model_bio_turns_me_on']) . ' ' . ucfirst($model_detail['model_bio_willingnesses']) . ' ' . ucfirst($model_detail['model_bio_my_expertise']) . ' ' . ucfirst($model_detail['model_bio_appearances']);
							break;

							case '2':
							$gallery_content = ucfirst($model_detail['model_bio_about_my_show']) . ' ' . ucfirst($model_detail['model_bio_turns_me_on']) . ' ' . ucfirst($model_detail['model_bio_willingnesses']) . ' ' . ucfirst($model_detail['model_bio_my_expertise']) . ' ' . ucfirst($model_detail['model_bio_appearances']);
							$gallery_content = substr(ucfirst($gallery_content), 0, 170) . ' ...';
							break;
						}
						break;
					}
					break;
				}
			}
		}
	}

	// IF USING SPINNED TEXT
	else {
		// Failsafe
		if (!$model_detail || count($model_detail) < 1) {
			$model_detail = $gals_detail;
		}

		// SET CONTENT
		$gallery_title = ucfirst($model_detail['model_name']);
		$rand_keys = array_rand($random_text, 1);
		$gallery_click_text = $random_text[$rand_keys];

		// CREATE SPINNED CONTENT
		if (empty($model_detail['spinned_content'])) {
			$gallery_content = spin_text($model_detail['model_name'], $maindb);
			if (empty($gallery_content)) {
				$gallery_content = cb_build_auto_content($model_detail);
			}
		}
		else {
			if (!empty($model_detail['spinned_content'])) {
				$gallery_content = $model_detail['spinned_content'];
			}
			else {
				$gallery_content = cb_build_auto_content($model_detail);
			}
		}

		switch ($hotlink_pics){

		case '0':
			if ($enable_sub_directory == 1) {
				$gallery_image = $sub_directory_folder . $model_detail['model_img_path'];
			}
			else {
				$gallery_image = $model_detail['model_img_path'];
			}
			break;

		case '1':
			$gallery_image = $model_detail['model_thumbnail'];
			break;
		}

		if ($select_aggregator == 1) {
			$gallery_click_link = $white_label_url . 'free-videochat/' . $model_detail['model_name'] . '';
		}
		else if ($select_aggregator == 2) {
			$affiliate_url = cb_build_affiliate_url($script_detail, 'program', $program_type);
			$gallery_click_link = str_replace('MODEL_NAME', $model_detail['model_bio_id'], $affiliate_url);
		}
	}

	// Set meta description addon
	if (empty($model_detail['model_name'])){
		$model_name = $gals_detail['model_name'];
	}
	else {
		$model_name = $model_detail['model_name'];
	}

	// Use HTTPS
	if ($script_detail['use_https'] == 1) {
		$gallery_click_link = str_replace('http:', 'https:', $gallery_click_link);
	}

	// Shortcodes
	if (!empty($script_detail['shortcode'])){
		$gallery_content = cb_build_shortcode_content($model_detail, $script_detail['shortcode'], $script_detail['cam_site']);
	}

	return array ('gallery_title' => $gallery_title, 'gallery_image' => $gallery_image, 'gallery_content' => $gallery_content, 'gallery_click_link' => $gallery_click_link, 'gallery_click_text' => $gallery_click_text, 'model_name' => $model_name);
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_gallery_content_xc($gals_detail, $model_detail, $use_spinned_text, $script_detail)
{
	global $maindb;

	$random_text = array("Click Here To See More", "Click Here Now To See More", "Click Here To See My Show",
		"Click Here Now To See My Show", "Click Here To Chat With Me", "Click Here Now To Chat With Me",
		"Click Here To See Me Live", "Click Here Now To See Me Live");

	// Set variables
	$select_aggregator = $script_detail['select_aggregator'];
	$white_label_url = $script_detail['white_label_url'];
	$program_type = $script_detail['program_type'];
	$tracking_code = $script_detail['tracking_code'];
	$hotlink_pics = $script_detail['hotlink_pics'];
	$enable_sub_directory = $script_detail['enable_sub_directory'];
	$sub_directory_folder = $script_detail['sub_directory_folder'];
	$display_auto_content = $script_detail['display_auto_content'];
	$enable_filler_content = $script_detail['enable_filler_content'];
	$which_filler_content = $script_detail['which_filler_content'];
	$truncate_filler_content = $script_detail['truncate_filler_content'];
	$cam_site = $script_detail['cam_site'];

	// Auto-content
	require_once WPBD_PATH . '/auto-content/xlovecam/cb.content.php';

	// IF NOT USING SPINNED TEXT
	if($use_spinned_text != 1){

		// IF GALLERY -> WAS FOUND
		if ($gals_detail && count($gals_detail) > 0) {

			// SET CONTENT
			$gallery_title = $gals_detail['gallery_title'];
			$gallery_click_text = ucwords($gals_detail['gallery_click_text']);
			$gallery_content = ucfirst($gals_detail['gallery_content']);

			switch ($hotlink_pics){

			case '0':
				if ($enable_sub_directory == 1) {
					$gallery_image = $sub_directory_folder . $gals_detail['model_img_path'];
				}
				else {
					$gallery_image = $gals_detail['model_img_path'];
				}
				break;

			case '1':
				$gallery_image = $gals_detail['model_thumbnail'];
				break;
			}

			if ($select_aggregator == 1) {
				$gallery_click_link = $white_label_url . '' . $gals_detail['model_name'] . '/livechat';
			}
			else if ($select_aggregator == 2) {
				$affiliate_url = cb_build_affiliate_url($script_detail, 'program', '1');
				$gallery_click_link = $affiliate_url . $gals_detail['model_name'];
			}

			// IF GALLERY CONTENT WAS NOT FOUND
			if (empty($gallery_content)) {

				// If display auto-content
				if ($display_auto_content == 1) {
					$gallery_content = cb_build_auto_content($model_detail);
				}
				else {
					// [5] -  Select gallery content with same orientation as model
					$cntres = mysqli_query($maindb, "SELECT entry_id, post_content FROM cb_content_post_content WHERE used_time='0' AND text_orientation='$model_detail[model_orientation]' LIMIT 1");
					$content_detail = mysqli_fetch_assoc($cntres);

					// Mysql DB failsafe
					if (!$cntres || !mysqli_num_rows($cntres)) {

						switch($enable_filler_content){
	
						case '1':
							$gallery_content = '';
							break;

						case '2':

							switch($which_filler_content){

							case '1':

								switch($truncate_filler_content){

									case '1':
									$gallery_content = ucfirst($model_detail['model_bio_turns_me_on']);
									break;

									case '2':
									$gallery_content = substr(ucfirst($model_detail['model_bio_turns_me_on']), 0, 170) . ' ...';
									break;
								}
								break;

							case '2':

								switch($truncate_filler_content){

									case '1':
									$gallery_content = ucfirst($model_detail['model_bio_turns_me_off']);
									break;

									case '2':
									$gallery_content = substr(ucfirst($model_detail['model_bio_turns_me_off']), 0, 170) . ' ...';
									break;
								}
								break;

							case '3':

								switch($truncate_filler_content){

									case '1':
									$gallery_content = ucfirst($model_detail['model_bio_my_expertise']);
									break;

									case '2':
									$gallery_content = substr(ucfirst($model_detail['model_bio_my_expertise']), 0, 170) . ' ...';
									break;
								}
								break;

							case '4':

								switch($truncate_filler_content){

									case '1':
									$gallery_content = ucfirst($model_detail['model_bio_appearances']);
									break;

									case '2':
									$gallery_content = substr(ucfirst($model_detail['model_bio_appearances']), 0, 170) . ' ...';
									break;
								}
								break;

							case '5':

								switch($truncate_filler_content){

									case '1':
									$gallery_content = ucfirst($model_detail['model_bio_content']);
									break;

									case '2':
									$gallery_content = substr(ucfirst($model_detail['model_bio_content']), 0, 170) . ' ...';
									break;
								}
								break;

							case '6':

								switch($truncate_filler_content){

									case '1':
									$gallery_content = ucfirst($model_detail['model_bio_willingnesses']);
									break;

									case '2':
									$gallery_content = substr(ucfirst($model_detail['model_bio_willingnesses']), 0, 170) . ' ...';
									break;
								}
								break;

							case '7':
								$gallery_content = ucfirst($model_detail['model_bio_turns_me_on']) . ' ' . ucfirst($model_detail['model_bio_turns_me_off']) . ' ' . ucfirst($model_detail['model_bio_my_expertise']) . ' ' . ucfirst($model_detail['model_bio_appearances']) . ' ' . ucfirst($model_detail['model_bio_content']) . ' ' . ucfirst($model_detail['model_bio_willingnesses']);
								break;
							}
							break;
						}
					}
					else {
						$gallery_content = ucfirst($content_detail['post_content']);

						// UPDATE QUERY
						mysqli_query($maindb, "UPDATE cb_content_post_content SET used_time='1' WHERE entry_id='$content_detail[entry_id]'");
						mysqli_query($maindb, "UPDATE cb_galleries SET gallery_content='$content_detail[post_content]' WHERE entry_id='$gals_detail[entry_id]'");
					}
				}
			}

			// IF GALLERY CLICK TEXT WAS NOT FOUND
			if (empty($gallery_click_text)) {

				// [4] -  Select gallery link with same orientation as model
				$lnkres = mysqli_query($maindb, "SELECT entry_id, clicked_links FROM cb_content_clicked_links WHERE used_time='0' AND text_orientation='$model_detail[model_orientation]' LIMIT 1");
				$link_detail = mysqli_fetch_assoc($lnkres);

				// Mysql DB failsafe
				if (!$lnkres || !mysqli_num_rows($lnkres)) {
					$rand_keys = array_rand($random_text, 1);
					$gallery_click_text = $random_text[$rand_keys];
				}
				else {
					$gallery_click_text = $link_detail['clicked_links'];

					// UPDATE QUERY
					mysqli_query($maindb, "UPDATE cb_content_clicked_links SET used_time='1' WHERE entry_id='$link_detail[entry_id]'");
					mysqli_query($maindb, "UPDATE cb_galleries SET gallery_click_text='$link_detail[clicked_links]' WHERE entry_id='$gals_detail[entry_id]'");
				}
			}
		}

		// IF GALLERY -> WAS NOT FOUND
		else {
			// SET CONTENT
			$gallery_title = ucfirst($model_detail['model_name']);
			$rand_keys = array_rand($random_text, 1);
			$gallery_click_text = $random_text[$rand_keys];

			switch ($hotlink_pics){

			case '0':
				if ($enable_sub_directory == 1) {
					$gallery_image = $sub_directory_folder . $model_detail['model_img_path'];
				}
				else {
					$gallery_image = $model_detail['model_img_path'];
				}
				break;

			case '1':
				$gallery_image = $model_detail['model_thumbnail'];
				break;
			}

			if ($select_aggregator == 1) {
				$gallery_click_link = $white_label_url . '' . $model_detail['model_name'] . '/livechat';
			}
			else if ($select_aggregator == 2) {
				$affiliate_url = cb_build_affiliate_url($script_detail, 'program', '1');
				$gallery_click_link = $affiliate_url . $model_detail['model_name'];
			}

			// If display auto-content
			if ($display_auto_content == 1) {
				$gallery_content = cb_build_auto_content($model_detail);
			}
			else {
				switch($enable_filler_content){
	
				case '1':
					$gallery_content = '';
					break;

				case '2':

					switch($which_filler_content){

					case '1':

						switch($truncate_filler_content){

							case '1':
							$gallery_content = ucfirst($model_detail['model_bio_turns_me_on']);
							break;

							case '2':
							$gallery_content = substr(ucfirst($model_detail['model_bio_turns_me_on']), 0, 170) . ' ...';
							break;
						}
						break;

					case '2':

						switch($truncate_filler_content){

							case '1':
							$gallery_content = ucfirst($model_detail['model_bio_turns_me_off']);
							break;

							case '2':
							$gallery_content = substr(ucfirst($model_detail['model_bio_turns_me_off']), 0, 170) . ' ...';
							break;
						}
						break;

					case '3':

						switch($truncate_filler_content){

							case '1':
							$gallery_content = ucfirst($model_detail['model_bio_my_expertise']);
							break;

							case '2':
							$gallery_content = substr(ucfirst($model_detail['model_bio_my_expertise']), 0, 170) . ' ...';
							break;
						}
						break;

					case '4':

						switch($truncate_filler_content){

							case '1':
							$gallery_content = ucfirst($model_detail['model_bio_appearances']);
							break;

							case '2':
							$gallery_content = substr(ucfirst($model_detail['model_bio_appearances']), 0, 170) . ' ...';
							break;
						}
						break;

					case '5':

						switch($truncate_filler_content){

							case '1':
							$gallery_content = ucfirst($model_detail['model_bio_content']);
							break;

							case '2':
							$gallery_content = substr(ucfirst($model_detail['model_bio_content']), 0, 170) . ' ...';
							break;
						}
						break;

					case '6':

						switch($truncate_filler_content){

							case '1':
							$gallery_content = ucfirst($model_detail['model_bio_willingnesses']);
							break;

							case '2':
							$gallery_content = substr(ucfirst($model_detail['model_bio_willingnesses']), 0, 170) . ' ...';
							break;
						}
						break;

					case '7':
						$gallery_content = ucfirst($model_detail['model_bio_turns_me_on']) . ' ' . ucfirst($model_detail['model_bio_turns_me_off']) . ' ' . ucfirst($model_detail['model_bio_my_expertise']) . ' ' . ucfirst($model_detail['model_bio_appearances']) . ' ' . ucfirst($model_detail['model_bio_content']) . ' ' . ucfirst($model_detail['model_bio_willingnesses']);
						break;
					}
					break;
				}
			}
		}
	}

	// IF USING SPINNED TEXT
	else {
		// Failsafe
		if (!$model_detail || count($model_detail) < 1) {
			$model_detail = $gals_detail;
		}

		// SET CONTENT
		$gallery_title = ucfirst($model_detail['model_name']);
		$rand_keys = array_rand($random_text, 1);
		$gallery_click_text = $random_text[$rand_keys];

		// CREATE SPINNED CONTENT
		if (empty($model_detail['spinned_content'])) {
			$gallery_content = spin_text($model_detail['model_name'], $maindb);
			if (empty($gallery_content)) {
				$gallery_content = cb_build_auto_content($model_detail);
			}
		}
		else {
			if (!empty($model_detail['spinned_content'])) {
				$gallery_content = $model_detail['spinned_content'];
			}
			else {
				$gallery_content = cb_build_auto_content($model_detail);
			}
		}

		switch ($hotlink_pics){

		case '0':
			if ($enable_sub_directory == 1) {
				$gallery_image = $sub_directory_folder . $model_detail['model_img_path'];
			}
			else {
				$gallery_image = $model_detail['model_img_path'];
			}
			break;

		case '1':
			$gallery_image = $model_detail['model_thumbnail'];
			break;
		}

		if ($select_aggregator == 1) {
			$gallery_click_link = $white_label_url . '' . $model_detail['model_name'] . '/livechat';
		}
		else if ($select_aggregator == 2) {
			$affiliate_url = cb_build_affiliate_url($script_detail, 'program', '1');
			$gallery_click_link = $affiliate_url . $model_detail['model_name'];
		}
	}

	// Set meta description addon
	if (empty($model_detail['model_name'])){
		$model_name = $gals_detail['model_name'];
	}
	else {
		$model_name = $model_detail['model_name'];
	}

	// Shortcodes
	if (!empty($script_detail['shortcode'])){
		$gallery_content = cb_build_shortcode_content($model_detail, $script_detail['shortcode'], $script_detail['cam_site']);
	}

	return array ('gallery_title' => $gallery_title, 'gallery_image' => $gallery_image, 'gallery_content' => $gallery_content, 'gallery_click_link' => $gallery_click_link, 'gallery_click_text' => $gallery_click_text, 'model_name' => $model_name);
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_gallery_content_cs($gals_detail, $model_detail, $use_spinned_text, $script_detail)
{
	global $maindb;

	$random_text = array("Click Here To See More", "Click Here Now To See More", "Click Here To See My Show",
		"Click Here Now To See My Show", "Click Here To Chat With Me", "Click Here Now To Chat With Me",
		"Click Here To See Me Live", "Click Here Now To See Me Live");

	// Set variables
	$select_aggregator = $script_detail['select_aggregator'];
	$white_label_url = $script_detail['white_label_url'];
	$program_type = $script_detail['program_type'];
	$tracking_code = $script_detail['tracking_code'];
	$hotlink_pics = $script_detail['hotlink_pics'];
	$enable_sub_directory = $script_detail['enable_sub_directory'];
	$sub_directory_folder = $script_detail['sub_directory_folder'];
	$display_auto_content = $script_detail['display_auto_content'];
	$enable_filler_content = $script_detail['enable_filler_content'];
	$which_filler_content = $script_detail['which_filler_content'];
	$truncate_filler_content = $script_detail['truncate_filler_content'];
	$cam_site = $script_detail['cam_site'];

	// Auto-content
	require_once WPBD_PATH . '/auto-content/camsoda/cb.content.php';

	// IF NOT USING SPINNED TEXT
	if($use_spinned_text != 1){

		// IF GALLERY -> WAS FOUND
		if ($gals_detail && count($gals_detail) > 0) {

			// SET CONTENT
			$gallery_title = $gals_detail['gallery_title'];
			$gallery_click_text = ucwords($gals_detail['gallery_click_text']);
			$gallery_content = ucfirst($gals_detail['gallery_content']);

			switch ($hotlink_pics){

			case '0':
				if ($enable_sub_directory == 1) {
					$gallery_image = $sub_directory_folder . $gals_detail['model_img_path'];
				}
				else {
					$gallery_image = $gals_detail['model_img_path'];
				}
				break;

			case '1':
				$gallery_image = $gals_detail['model_thumbnail'];
				break;
			}

			if ($select_aggregator == 1) {
				$gallery_click_link = $white_label_url . '' . $gals_detail['model_name'] . '/livechat';
			}
			else if ($select_aggregator == 2) {
				$affiliate_url = cb_build_affiliate_url($script_detail, 'program', '1');
				$gallery_click_link = str_replace('MODEL_NAME', $gals_detail['model_name'], $affiliate_url);
			}

			// IF GALLERY CONTENT WAS NOT FOUND
			if (empty($gallery_content)) {

				// If display auto-content
				if ($display_auto_content == 1) {
					$gallery_content = cb_build_auto_content($model_detail);
				}
				else {
					// [5] -  Select gallery content with same orientation as model
					$cntres = mysqli_query($maindb, "SELECT entry_id, post_content FROM cb_content_post_content WHERE used_time='0' AND text_orientation='$model_detail[model_orientation]' LIMIT 1");
					$content_detail = mysqli_fetch_assoc($cntres);

					// Mysql DB failsafe
					if (!$cntres || !mysqli_num_rows($cntres)) {

						switch($enable_filler_content){
	
						case '1':
							$gallery_content = '';
							break;

						case '2':

							switch($which_filler_content){

							case '1':

								switch($truncate_filler_content){

									case '1':
									$gallery_content = ucfirst($model_detail['model_bio_turns_me_on']);
									break;

									case '2':
									$gallery_content = substr(ucfirst($model_detail['model_bio_turns_me_on']), 0, 170) . ' ...';
									break;
								}
								break;

							case '2':

								switch($truncate_filler_content){

									case '1':
									$gallery_content = ucfirst($model_detail['model_bio_turns_me_off']);
									break;

									case '2':
									$gallery_content = substr(ucfirst($model_detail['model_bio_turns_me_off']), 0, 170) . ' ...';
									break;
								}
								break;

							case '3':

								switch($truncate_filler_content){

									case '1':
									$gallery_content = ucfirst($model_detail['model_bio_my_expertise']);
									break;

									case '2':
									$gallery_content = substr(ucfirst($model_detail['model_bio_my_expertise']), 0, 170) . ' ...';
									break;
								}
								break;

							case '4':

								switch($truncate_filler_content){

									case '1':
									$gallery_content = ucfirst($model_detail['model_bio_appearances']);
									break;

									case '2':
									$gallery_content = substr(ucfirst($model_detail['model_bio_appearances']), 0, 170) . ' ...';
									break;
								}
								break;

							case '5':

								switch($truncate_filler_content){

									case '1':
									$gallery_content = ucfirst($model_detail['model_bio_content']);
									break;

									case '2':
									$gallery_content = substr(ucfirst($model_detail['model_bio_content']), 0, 170) . ' ...';
									break;
								}
								break;

							case '6':

								switch($truncate_filler_content){

									case '1':
									$gallery_content = ucfirst($model_detail['model_bio_willingnesses']);
									break;

									case '2':
									$gallery_content = substr(ucfirst($model_detail['model_bio_willingnesses']), 0, 170) . ' ...';
									break;
								}
								break;

							case '7':
								$gallery_content = ucfirst($model_detail['model_bio_turns_me_on']) . ' ' . ucfirst($model_detail['model_bio_turns_me_off']) . ' ' . ucfirst($model_detail['model_bio_my_expertise']) . ' ' . ucfirst($model_detail['model_bio_appearances']) . ' ' . ucfirst($model_detail['model_bio_content']) . ' ' . ucfirst($model_detail['model_bio_willingnesses']);
								break;
							}
							break;
						}
					}
					else {
						$gallery_content = ucfirst($content_detail['post_content']);

						// UPDATE QUERY
						mysqli_query($maindb, "UPDATE cb_content_post_content SET used_time='1' WHERE entry_id='$content_detail[entry_id]'");
						mysqli_query($maindb, "UPDATE cb_galleries SET gallery_content='$content_detail[post_content]' WHERE entry_id='$gals_detail[entry_id]'");
					}
				}
			}

			// IF GALLERY CLICK TEXT WAS NOT FOUND
			if (empty($gallery_click_text)) {

				// [4] -  Select gallery link with same orientation as model
				$lnkres = mysqli_query($maindb, "SELECT entry_id, clicked_links FROM cb_content_clicked_links WHERE used_time='0' AND text_orientation='$model_detail[model_orientation]' LIMIT 1");
				$link_detail = mysqli_fetch_assoc($lnkres);

				// Mysql DB failsafe
				if (!$lnkres || !mysqli_num_rows($lnkres)) {
					$rand_keys = array_rand($random_text, 1);
					$gallery_click_text = $random_text[$rand_keys];
				}
				else {
					$gallery_click_text = $link_detail['clicked_links'];

					// UPDATE QUERY
					mysqli_query($maindb, "UPDATE cb_content_clicked_links SET used_time='1' WHERE entry_id='$link_detail[entry_id]'");
					mysqli_query($maindb, "UPDATE cb_galleries SET gallery_click_text='$link_detail[clicked_links]' WHERE entry_id='$gals_detail[entry_id]'");
				}
			}
		}

		// IF GALLERY -> WAS NOT FOUND
		else {
			// SET CONTENT
			$gallery_title = ucfirst($model_detail['model_name']);
			$rand_keys = array_rand($random_text, 1);
			$gallery_click_text = $random_text[$rand_keys];

			switch ($hotlink_pics){

			case '0':
				if ($enable_sub_directory == 1) {
					$gallery_image = $sub_directory_folder . $model_detail['model_img_path'];
				}
				else {
					$gallery_image = $model_detail['model_img_path'];
				}
				break;

			case '1':
				$gallery_image = $model_detail['model_thumbnail'];
				break;
			}

			if ($select_aggregator == 1) {
				$gallery_click_link = $white_label_url . '' . $model_detail['model_name'] . '/livechat';
			}
			else if ($select_aggregator == 2) {
				$affiliate_url = cb_build_affiliate_url($script_detail, 'program', '1');
				$gallery_click_link = str_replace('MODEL_NAME', $model_detail['model_name'], $affiliate_url);
			}

			// If display auto-content
			if ($display_auto_content == 1) {
				$gallery_content = cb_build_auto_content($model_detail);
			}
			else {
				switch($enable_filler_content){
	
				case '1':
					$gallery_content = '';
					break;

				case '2':

					switch($which_filler_content){

					case '1':

						switch($truncate_filler_content){

							case '1':
							$gallery_content = ucfirst($model_detail['model_bio_turns_me_on']);
							break;

							case '2':
							$gallery_content = substr(ucfirst($model_detail['model_bio_turns_me_on']), 0, 170) . ' ...';
							break;
						}
						break;

					case '2':

						switch($truncate_filler_content){

							case '1':
							$gallery_content = ucfirst($model_detail['model_bio_turns_me_off']);
							break;

							case '2':
							$gallery_content = substr(ucfirst($model_detail['model_bio_turns_me_off']), 0, 170) . ' ...';
							break;
						}
						break;

					case '3':

						switch($truncate_filler_content){

							case '1':
							$gallery_content = ucfirst($model_detail['model_bio_my_expertise']);
							break;

							case '2':
							$gallery_content = substr(ucfirst($model_detail['model_bio_my_expertise']), 0, 170) . ' ...';
							break;
						}
						break;

					case '4':

						switch($truncate_filler_content){

							case '1':
							$gallery_content = ucfirst($model_detail['model_bio_appearances']);
							break;

							case '2':
							$gallery_content = substr(ucfirst($model_detail['model_bio_appearances']), 0, 170) . ' ...';
							break;
						}
						break;

					case '5':

						switch($truncate_filler_content){

							case '1':
							$gallery_content = ucfirst($model_detail['model_bio_content']);
							break;

							case '2':
							$gallery_content = substr(ucfirst($model_detail['model_bio_content']), 0, 170) . ' ...';
							break;
						}
						break;

					case '6':

						switch($truncate_filler_content){

							case '1':
							$gallery_content = ucfirst($model_detail['model_bio_willingnesses']);
							break;

							case '2':
							$gallery_content = substr(ucfirst($model_detail['model_bio_willingnesses']), 0, 170) . ' ...';
							break;
						}
						break;

					case '7':
						$gallery_content = ucfirst($model_detail['model_bio_turns_me_on']) . ' ' . ucfirst($model_detail['model_bio_turns_me_off']) . ' ' . ucfirst($model_detail['model_bio_my_expertise']) . ' ' . ucfirst($model_detail['model_bio_appearances']) . ' ' . ucfirst($model_detail['model_bio_content']) . ' ' . ucfirst($model_detail['model_bio_willingnesses']);
						break;
					}
					break;
				}
			}
		}
	}

	// IF USING SPINNED TEXT
	else {
		// Failsafe
		if (!$model_detail || count($model_detail) < 1) {
			$model_detail = $gals_detail;
		}

		// SET CONTENT
		$gallery_title = ucfirst($model_detail['model_name']);
		$rand_keys = array_rand($random_text, 1);
		$gallery_click_text = $random_text[$rand_keys];

		// CREATE SPINNED CONTENT
		if (empty($model_detail['spinned_content'])) {
			$gallery_content = spin_text($model_detail['model_name'], $maindb);
			if (empty($gallery_content)) {
				$gallery_content = cb_build_auto_content($model_detail);
			}
		}
		else {
			if (!empty($model_detail['spinned_content'])) {
				$gallery_content = $model_detail['spinned_content'];
			}
			else {
				$gallery_content = cb_build_auto_content($model_detail);
			}
		}

		switch ($hotlink_pics){

		case '0':
			if ($enable_sub_directory == 1) {
				$gallery_image = $sub_directory_folder . $model_detail['model_img_path'];
			}
			else {
				$gallery_image = $model_detail['model_img_path'];
			}
			break;

		case '1':
			$gallery_image = $model_detail['model_thumbnail'];
			break;
		}

		if ($select_aggregator == 1) {
			$gallery_click_link = $white_label_url . '' . $model_detail['model_name'] . '/livechat';
		}
		else if ($select_aggregator == 2) {
			$affiliate_url = cb_build_affiliate_url($script_detail, 'program', '1');
			$gallery_click_link = str_replace('MODEL_NAME', $model_detail['model_name'], $affiliate_url);
		}
	}

	// Set meta description addon
	if (empty($model_detail['model_name'])){
		$model_name = $gals_detail['model_name'];
	}
	else {
		$model_name = $model_detail['model_name'];
	}

	// Shortcodes
	if (!empty($script_detail['shortcode'])){
		$gallery_content = cb_build_shortcode_content($model_detail, $script_detail['shortcode'], $script_detail['cam_site']);
	}

	return array ('gallery_title' => $gallery_title, 'gallery_image' => $gallery_image, 'gallery_content' => $gallery_content, 'gallery_click_link' => $gallery_click_link, 'gallery_click_text' => $gallery_click_text, 'model_name' => $model_name);
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_gallery_content_sc($gals_detail, $model_detail, $use_spinned_text, $script_detail)
{
	global $maindb;

	$random_text = array("Click Here To See More", "Click Here Now To See More", "Click Here To See My Show",
		"Click Here Now To See My Show", "Click Here To Chat With Me", "Click Here Now To Chat With Me",
		"Click Here To See Me Live", "Click Here Now To See Me Live");

	// Set variables
	$select_aggregator = $script_detail['select_aggregator'];
	$white_label_url = $script_detail['white_label_url'];
	$program_type = $script_detail['program_type'];
	$tracking_code = $script_detail['tracking_code'];
	$hotlink_pics = $script_detail['hotlink_pics'];
	$enable_sub_directory = $script_detail['enable_sub_directory'];
	$sub_directory_folder = $script_detail['sub_directory_folder'];
	$display_auto_content = $script_detail['display_auto_content'];
	$enable_filler_content = $script_detail['enable_filler_content'];
	$which_filler_content = $script_detail['which_filler_content'];
	$truncate_filler_content = $script_detail['truncate_filler_content'];
	$cam_site = $script_detail['cam_site'];

	// Auto-content
	require_once WPBD_PATH . '/auto-content/stripchat/cb.content.php';

	// IF NOT USING SPINNED TEXT
	if($use_spinned_text != 1){

		// IF GALLERY -> WAS FOUND
		if ($gals_detail && count($gals_detail) > 0) {

			// SET CONTENT
			$gallery_title = $gals_detail['gallery_title'];
			$gallery_click_text = ucwords($gals_detail['gallery_click_text']);
			$gallery_content = ucfirst($gals_detail['gallery_content']);

			switch ($hotlink_pics){

			case '0':
				if ($enable_sub_directory == 1) {
					$gallery_image = $sub_directory_folder . $gals_detail['model_img_path'];
				}
				else {
					$gallery_image = $gals_detail['model_img_path'];
				}
				break;

			case '1':
				$gallery_image = $gals_detail['model_thumbnail'];
				break;
			}

			if ($select_aggregator == 1) {
				$gallery_click_link = $white_label_url . '' . $gals_detail['model_name'] . '/livechat';
			}
			else if ($select_aggregator == 2) {
				$affiliate_url = cb_build_affiliate_url($script_detail, 'program', '1');
				$gallery_click_link = str_replace('MODEL_NAME', $gals_detail['model_name'], $affiliate_url);
			}

			// IF GALLERY CONTENT WAS NOT FOUND
			if (empty($gallery_content)) {

				// If display auto-content
				if ($display_auto_content == 1) {
					$gallery_content = cb_build_auto_content($model_detail);
				}
				else {
					// [5] -  Select gallery content with same orientation as model
					$cntres = mysqli_query($maindb, "SELECT entry_id, post_content FROM cb_content_post_content WHERE used_time='0' AND text_orientation='$model_detail[model_orientation]' LIMIT 1");
					$content_detail = mysqli_fetch_assoc($cntres);

					// Mysql DB failsafe
					if (!$cntres || !mysqli_num_rows($cntres)) {

						switch($enable_filler_content){
	
						case '1':
							$gallery_content = '';
							break;

						case '2':

							switch($which_filler_content){

							case '1':

								switch($truncate_filler_content){

									case '1':
									$gallery_content = ucfirst($model_detail['model_bio_turns_me_on']);
									break;

									case '2':
									$gallery_content = substr(ucfirst($model_detail['model_bio_turns_me_on']), 0, 170) . ' ...';
									break;
								}
								break;

							case '2':

								switch($truncate_filler_content){

									case '1':
									$gallery_content = ucfirst($model_detail['model_bio_turns_me_off']);
									break;

									case '2':
									$gallery_content = substr(ucfirst($model_detail['model_bio_turns_me_off']), 0, 170) . ' ...';
									break;
								}
								break;

							case '3':

								switch($truncate_filler_content){

									case '1':
									$gallery_content = ucfirst($model_detail['model_bio_my_expertise']);
									break;

									case '2':
									$gallery_content = substr(ucfirst($model_detail['model_bio_my_expertise']), 0, 170) . ' ...';
									break;
								}
								break;

							case '4':

								switch($truncate_filler_content){

									case '1':
									$gallery_content = ucfirst($model_detail['model_bio_appearances']);
									break;

									case '2':
									$gallery_content = substr(ucfirst($model_detail['model_bio_appearances']), 0, 170) . ' ...';
									break;
								}
								break;

							case '5':

								switch($truncate_filler_content){

									case '1':
									$gallery_content = ucfirst($model_detail['model_bio_content']);
									break;

									case '2':
									$gallery_content = substr(ucfirst($model_detail['model_bio_content']), 0, 170) . ' ...';
									break;
								}
								break;

							case '6':

								switch($truncate_filler_content){

									case '1':
									$gallery_content = ucfirst($model_detail['model_bio_willingnesses']);
									break;

									case '2':
									$gallery_content = substr(ucfirst($model_detail['model_bio_willingnesses']), 0, 170) . ' ...';
									break;
								}
								break;

							case '7':
								$gallery_content = ucfirst($model_detail['model_bio_turns_me_on']) . ' ' . ucfirst($model_detail['model_bio_turns_me_off']) . ' ' . ucfirst($model_detail['model_bio_my_expertise']) . ' ' . ucfirst($model_detail['model_bio_appearances']) . ' ' . ucfirst($model_detail['model_bio_content']) . ' ' . ucfirst($model_detail['model_bio_willingnesses']);
								break;
							}
							break;
						}
					}
					else {
						$gallery_content = ucfirst($content_detail['post_content']);

						// UPDATE QUERY
						mysqli_query($maindb, "UPDATE cb_content_post_content SET used_time='1' WHERE entry_id='$content_detail[entry_id]'");
						mysqli_query($maindb, "UPDATE cb_galleries SET gallery_content='$content_detail[post_content]' WHERE entry_id='$gals_detail[entry_id]'");
					}
				}
			}

			// IF GALLERY CLICK TEXT WAS NOT FOUND
			if (empty($gallery_click_text)) {

				// [4] -  Select gallery link with same orientation as model
				$lnkres = mysqli_query($maindb, "SELECT entry_id, clicked_links FROM cb_content_clicked_links WHERE used_time='0' AND text_orientation='$model_detail[model_orientation]' LIMIT 1");
				$link_detail = mysqli_fetch_assoc($lnkres);

				// Mysql DB failsafe
				if (!$lnkres || !mysqli_num_rows($lnkres)) {
					$rand_keys = array_rand($random_text, 1);
					$gallery_click_text = $random_text[$rand_keys];
				}
				else {
					$gallery_click_text = $link_detail['clicked_links'];

					// UPDATE QUERY
					mysqli_query($maindb, "UPDATE cb_content_clicked_links SET used_time='1' WHERE entry_id='$link_detail[entry_id]'");
					mysqli_query($maindb, "UPDATE cb_galleries SET gallery_click_text='$link_detail[clicked_links]' WHERE entry_id='$gals_detail[entry_id]'");
				}
			}
		}

		// IF GALLERY -> WAS NOT FOUND
		else {
			// SET CONTENT
			$gallery_title = ucfirst($model_detail['model_name']);
			$rand_keys = array_rand($random_text, 1);
			$gallery_click_text = $random_text[$rand_keys];

			switch ($hotlink_pics){

			case '0':
				if ($enable_sub_directory == 1) {
					$gallery_image = $sub_directory_folder . $model_detail['model_img_path'];
				}
				else {
					$gallery_image = $model_detail['model_img_path'];
				}
				break;

			case '1':
				$gallery_image = $model_detail['model_thumbnail'];
				break;
			}

			if ($select_aggregator == 1) {
				$gallery_click_link = $white_label_url . '' . $model_detail['model_name'] . '/livechat';
			}
			else if ($select_aggregator == 2) {
				$affiliate_url = cb_build_affiliate_url($script_detail, 'program', '1');
				$gallery_click_link = str_replace('MODEL_NAME', $model_detail['model_name'], $affiliate_url);
			}

			// If display auto-content
			if ($display_auto_content == 1) {
				$gallery_content = cb_build_auto_content($model_detail);
			}
			else {
				switch($enable_filler_content){
	
				case '1':
					$gallery_content = '';
					break;

				case '2':

					switch($which_filler_content){

					case '1':

						switch($truncate_filler_content){

							case '1':
							$gallery_content = ucfirst($model_detail['model_bio_turns_me_on']);
							break;

							case '2':
							$gallery_content = substr(ucfirst($model_detail['model_bio_turns_me_on']), 0, 170) . ' ...';
							break;
						}
						break;

					case '2':

						switch($truncate_filler_content){

							case '1':
							$gallery_content = ucfirst($model_detail['model_bio_turns_me_off']);
							break;

							case '2':
							$gallery_content = substr(ucfirst($model_detail['model_bio_turns_me_off']), 0, 170) . ' ...';
							break;
						}
						break;

					case '3':

						switch($truncate_filler_content){

							case '1':
							$gallery_content = ucfirst($model_detail['model_bio_my_expertise']);
							break;

							case '2':
							$gallery_content = substr(ucfirst($model_detail['model_bio_my_expertise']), 0, 170) . ' ...';
							break;
						}
						break;

					case '4':

						switch($truncate_filler_content){

							case '1':
							$gallery_content = ucfirst($model_detail['model_bio_appearances']);
							break;

							case '2':
							$gallery_content = substr(ucfirst($model_detail['model_bio_appearances']), 0, 170) . ' ...';
							break;
						}
						break;

					case '5':

						switch($truncate_filler_content){

							case '1':
							$gallery_content = ucfirst($model_detail['model_bio_content']);
							break;

							case '2':
							$gallery_content = substr(ucfirst($model_detail['model_bio_content']), 0, 170) . ' ...';
							break;
						}
						break;

					case '6':

						switch($truncate_filler_content){

							case '1':
							$gallery_content = ucfirst($model_detail['model_bio_willingnesses']);
							break;

							case '2':
							$gallery_content = substr(ucfirst($model_detail['model_bio_willingnesses']), 0, 170) . ' ...';
							break;
						}
						break;

					case '7':
						$gallery_content = ucfirst($model_detail['model_bio_turns_me_on']) . ' ' . ucfirst($model_detail['model_bio_turns_me_off']) . ' ' . ucfirst($model_detail['model_bio_my_expertise']) . ' ' . ucfirst($model_detail['model_bio_appearances']) . ' ' . ucfirst($model_detail['model_bio_content']) . ' ' . ucfirst($model_detail['model_bio_willingnesses']);
						break;
					}
					break;
				}
			}
		}
	}

	// IF USING SPINNED TEXT
	else {
		// Failsafe
		if (!$model_detail || count($model_detail) < 1) {
			$model_detail = $gals_detail;
		}

		// SET CONTENT
		$gallery_title = ucfirst($model_detail['model_name']);
		$rand_keys = array_rand($random_text, 1);
		$gallery_click_text = $random_text[$rand_keys];

		// CREATE SPINNED CONTENT
		if (empty($model_detail['spinned_content'])) {
			$gallery_content = spin_text($model_detail['model_name'], $maindb);
			if (empty($gallery_content)) {
				$gallery_content = cb_build_auto_content($model_detail);
			}
		}
		else {
			if (!empty($model_detail['spinned_content'])) {
				$gallery_content = $model_detail['spinned_content'];
			}
			else {
				$gallery_content = cb_build_auto_content($model_detail);
			}
		}

		switch ($hotlink_pics){

		case '0':
			if ($enable_sub_directory == 1) {
				$gallery_image = $sub_directory_folder . $model_detail['model_img_path'];
			}
			else {
				$gallery_image = $model_detail['model_img_path'];
			}
			break;

		case '1':
			$gallery_image = $model_detail['model_thumbnail'];
			break;
		}

		if ($select_aggregator == 1) {
			$gallery_click_link = $white_label_url . '' . $model_detail['model_name'] . '/livechat';
		}
		else if ($select_aggregator == 2) {
			$affiliate_url = cb_build_affiliate_url($script_detail, 'program', '1');
			$gallery_click_link = str_replace('MODEL_NAME', $model_detail['model_name'], $affiliate_url);
		}
	}

	// Set meta description addon
	if (empty($model_detail['model_name'])){
		$model_name = $gals_detail['model_name'];
	}
	else {
		$model_name = $model_detail['model_name'];
	}

	// Shortcodes
	if (!empty($script_detail['shortcode'])){
		$gallery_content = cb_build_shortcode_content($model_detail, $script_detail['shortcode'], $script_detail['cam_site']);
	}

	return array ('gallery_title' => $gallery_title, 'gallery_image' => $gallery_image, 'gallery_content' => $gallery_content, 'gallery_click_link' => $gallery_click_link, 'gallery_click_text' => $gallery_click_text, 'model_name' => $model_name);
}

?>