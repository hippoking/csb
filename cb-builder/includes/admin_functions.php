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

// Required files
require_once dirname(__FILE__) . '/admin_categories.php';
require_once dirname(__FILE__) . '/admin_delete.php';
require_once dirname(__FILE__) . '/admin_generic.php';
require_once dirname(__FILE__) . '/admin_tables.php';
require_once dirname(__FILE__) . '/admin_twitter.php';

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function admin_do_edit($type, $data, $detail)
{
	/////////////////////////////////////
	//                                 //
	//         (1) License             //
	//                                 //
	/////////////////////////////////////

	if ($type == 'user_license') {

		$errormessage = array();
		$errflag = false;

		// Validate license
		if (empty($data['license'])) {
			global $errormessage;
			$errormessage[] = 'Enter a license.';
			$errflag = true;
		}

		// Validate license
		if (!cb_validate_license($data['license'])) {
			global $errormessage;
			$errormessage[] = 'Invalid license key.';
			$errflag = true;
		}

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		global $maindb;

		// Update query
		$maindb->Update("UPDATE cb_users SET license='$data[license]' WHERE entry_id='1'");

		return true;
	}

	/////////////////////////////////////
	//                                 //
	//         (2) Cam Site            //
	//                                 //
	/////////////////////////////////////

	else if ($type == 'cam_site') {

		$errormessage = array();
		$errflag = false;

		// Validate license
		if (empty($data['cam_site'])) {
			global $errormessage;
			$errormessage[] = 'Select a cam site.';
			$errflag = true;
		}

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		global $maindb;

		// Update query
		$maindb->Update("UPDATE cb_script_settings SET cam_site='$data[cam_site]' WHERE entry_id='1'");
		$maindb->Update("UPDATE cb_template_settings SET cam_site='$data[cam_site]' WHERE entry_id='1'");
		$maindb->Update("UPDATE cb_theme SET cam_site='$data[cam_site]' WHERE entry_id='1'");

		return true;
	}

	/////////////////////////////////////
	//                                 //
	//       (3) Main Settings         //
	//                                 //
	/////////////////////////////////////

	else if ($type == 'main_settings') {

		$errormessage = array();
		$errflag = false;

		// Validate current_url
		if (empty($data['current_url'])) {
			global $errormessage;
			$errormessage[] = 'Enter your site URL.';
			$errflag = true;
		}

		if (!empty($data['current_url']) && substr($data['current_url'], -1) == '/') {
			global $errormessage;
			$errormessage[] = 'Dont put a backslash (/) at the end of your site URL.';
			$errflag = true;
		}

		if (!empty($data['current_url']) && strpos($data['current_url'], 'http')===false) {
			global $errormessage;
			$errormessage[] = 'Dont forget to start with http with your site URL.';
			$errflag = true;
		}

		// Validate gallery_folder
		if (!empty($data['gallery_folder'])) {
			$directory = dirname(dirname(dirname(__FILE__))) . $data['gallery_folder'];
			if (!is_dir($directory)) {
				global $errormessage;
				$errormessage[] = 'Invalid gallery folder, make sure it exists or that the path is correct.';
				$errflag = true;
			}
		}

		if (!empty($data['gallery_folder']) && substr($data['gallery_folder'], -1) !== '/') {
			global $errormessage;
			$errormessage[] = 'Make sure your gallery folder ends with a backslash (/).';
			$errflag = true;
		}

		// Validate image_folder
		if (empty($data['image_folder'])) {
			global $errormessage;
			$errormessage[] = 'Enter the image folder you created.';
			$errflag = true;
		}

		// Validate image_folder
		if (!empty($data['image_folder'])) {
			$directory = dirname(dirname(dirname(__FILE__))) . $data['image_folder'];
			if (!is_dir($directory)) {
				global $errormessage;
				$errormessage[] = 'Invalid image directory, make sure it exists or that the path is correct.';
				$errflag = true;
			}
		}

		if (!empty($data['image_folder']) && substr($data['image_folder'], -1) !== '/') {
			global $errormessage;
			$errormessage[] = 'Make sure your image folder ends with a backslash (/).';
			$errflag = true;
		}

		// Validate display_bio_posts
		if (!is_numeric($data['display_bio_posts'])) {
			global $errormessage;
			$errormessage[] = 'Select if display bio on posts.';
			$errflag = true;
		}

		// Validate display_type
		if (!is_numeric($data['display_type'])) {
			global $errormessage;
			$errormessage[] = 'Please select display type.';
			$errflag = true;
		}

		// Validate number_of_thumbs
		if (!is_numeric($data['number_of_thumbs'])) {
			global $errormessage;
			$errormessage[] = 'Please select a number of thumbs.';
			$errflag = true;
		}

		if (is_numeric($data['enable_sub_directory']) && $data['enable_sub_directory'] == 1) {
			if (!empty($data['sub_directory_folder']) && substr($data['sub_directory_folder'], -1) == '/') {
				global $errormessage;
				$errormessage[] = 'Make sure your sub-directory folder does not end with a backslash (/).';
				$errflag = true;
			}
			if (!empty($data['sub_directory_folder']) && $data['sub_directory_folder'][0] !== '/') {
				global $errormessage;
				$errormessage[] = 'Make sure your sub-directory folder starts with a backslash (/).';
				$errflag = true;
			}
		}

		// Validate download_image
		if (!is_numeric($data['download_image'])) {
			global $errormessage;
			$errormessage[] = 'Please select if download image.';
			$errflag = true;
		}

		// Validate number_of_thumbs_gals
		if (!is_numeric($data['number_of_thumbs_gals'])) {
			global $errormessage;
			$errormessage[] = 'Please choose how many thumbs in gals.';
			$errflag = true;
		}

		// Validate select_image_alt
		if (!is_numeric($data['select_image_alt'])) {
			global $errormessage;
			$errormessage[] = 'Please select image alt.';
			$errflag = true;
		}

		// Validate display_filler_404
		if (!is_numeric($data['display_filler_404'])) {
			global $errormessage;
			$errormessage[] = 'Please select filler 404.';
			$errflag = true;
		}

		// Validate enable_filler_iframe
		if (is_numeric($data['display_type']) && $data['display_type'] == 2) {
			if (!is_numeric($data['enable_filler_iframe'])) {
				global $errormessage;
				$errormessage[] = 'Please select if filler image.';
				$errflag = true;
			}
		}

		// Validate update_data
		if (!is_numeric($data['update_data'])) {
			global $errormessage;
			$errormessage[] = 'Please select if update API data.';
			$errflag = true;
		}

		// Validate not_found_display_type
		if (is_numeric($data['display_filler_404']) && $data['display_filler_404'] == 1) {
			if (!is_numeric($data['not_found_display_type'])) {
				global $errormessage;
				$errormessage[] = 'Please select if display an image or an iframe in 404 page.';
				$errflag = true;
			}
		}

		// Validate related_models
		if (!is_numeric($data['related_models'])) {
			global $errormessage;
			$errormessage[] = 'Select if use related models.';
			$errflag = true;
		}

		// If not multi
		if (!validate_mu_install()){

			// Validate categories_val
			$categories_active = 0;
			foreach($data['categories_val'] as $my_categories_tag) {
				if (!empty($my_categories_tag)) {
					$categories_active = 1;
				}
			}
			if (count($data['categories_val']) < 1 && $categories_active != 1) {
				global $errormessage;
				$errormessage[] = 'Select at least one category.';
				$errflag = true;
			}

			// Validate categories_val
			$categories_active_t = 0;
			foreach($data['categories_val_t'] as $my_categories_tag) {
				if (!empty($my_categories_tag)) {
					$categories_active_t = 1;
				}
			}

			if (count($data['categories_val_t']) < 1 && $categories_active_t != 1) {
				global $errormessage;
				$errormessage[] = 'Select at least one display category.';
				$errflag = true;
			}

			// Validate select_aggregator
			if (!is_numeric($data['select_aggregator'])) {
				global $errormessage;
				$errormessage[] = 'Please select where to send traffic.';
				$errflag = true;
			}

			// Validate white_label_url
			if (is_numeric($data['select_aggregator']) && $data['select_aggregator'] == 1) {
				if (empty($data['white_label_url'])) {
					global $errormessage;
					$errormessage[] = 'Please enter a white label URL.';
					$errflag = true;
				}
			}

			if (is_numeric($data['select_aggregator']) && $data['select_aggregator'] == 1) {
				if (!empty($data['white_label_url']) && substr($data['white_label_url'], -1) !== '/') {
					global $errormessage;
					$errormessage[] = 'Make sure your white label url ends with a backslash (/).';
					$errflag = true;
				}
			}

			// Validate affiliate_url
			if (empty($data['affiliate_url'])) {
				global $errormessage;
				$errormessage[] = 'Enter an affiliate code.';
				$errflag = true;
			}
		}

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		// Get cam site id
		$cam_site = cb_cam_site_check();

		// Validate program_type
		if ($cam_site == 1 || $cam_site == 3 || $cam_site == 10 || $cam_site == 11 || 
		$cam_site == 12 || $cam_site == 13 || $cam_site == 4 || $cam_site == 6){

			if (is_numeric($data['select_aggregator']) && $data['select_aggregator'] == 2) {
				if (!is_numeric($data['program_type'])) {
					global $errormessage;
					$errormessage[] = 'Please choose program type.';
					$errflag = true;
				}
			}
		}

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		global $maindb;

		$data['current_url'] = sanitize($data['current_url']);
		$data['gallery_folder'] = sanitize($data['gallery_folder']);
		$data['trade_script'] = sanitize($data['trade_script']);
		$data['image_folder'] = sanitize($data['image_folder']);
		$data['display_bio_posts'] = sanitize($data['display_bio_posts']);
		$data['select_aggregator'] = sanitize($data['select_aggregator']);
		$data['white_label_url'] = sanitize($data['white_label_url']);
		$data['affiliate_url'] = sanitize($data['affiliate_url']);
		$data['categories_val'] = sanitize_arrays($data['categories_val']);
		$data['program_type'] = sanitize($data['program_type']);
		$data['display_type'] = sanitize($data['display_type']);
		$data['tracking_code'] = sanitize($data['tracking_code']);
		$data['number_of_thumbs'] = sanitize($data['number_of_thumbs']);
		$data['sub_directory_folder'] = sanitize($data['sub_directory_folder']);
		$data['display_auto_content'] = sanitize($data['display_auto_content']);
		$data['display_auto_urls'] = sanitize($data['display_auto_urls']);
		$data['download_image'] = sanitize($data['download_image']);
		$data['update_data'] = sanitize($data['update_data']);
		$data['number_of_thumbs_gals'] = sanitize($data['number_of_thumbs_gals']);
		$data['auto_title_size'] = sanitize($data['auto_title_size']);
		$data['select_image_alt'] = sanitize($data['select_image_alt']);
		$data['display_filler_404'] = sanitize($data['display_filler_404']);
		$data['enable_filler_iframe'] = sanitize($data['enable_filler_iframe']);
		$data['clean_database'] = sanitize($data['clean_database']);
		$data['delete_delay'] = sanitize($data['delete_delay']);
		$data['create_backup_files'] = sanitize($data['create_backup_files']);
		$data['compress_backup_files'] = sanitize($data['compress_backup_files']);
		$data['not_found_display_type'] = sanitize($data['not_found_display_type']);
		$data['not_found_category'] = sanitize($data['not_found_category']);
		$data['max_number_backup_files'] = sanitize($data['max_number_backup_files']);
		$data['related_models'] = sanitize($data['related_models']);
		$data['cb_which_iframe'] = sanitize($data['cb_which_iframe']);
		$data['iframe_tracking_code'] = sanitize($data['iframe_tracking_code']);
		$data['use_https'] = sanitize($data['use_https']);
		$data['index_thumbs_size'] = sanitize($data['index_thumbs_size']);
		$data['image_type'] = sanitize($data['image_type']);
		$data['enable_filler_content'] = sanitize($data['enable_filler_content']);
		$data['which_filler_content'] = sanitize($data['which_filler_content']);
		$data['truncate_filler_content'] = sanitize($data['truncate_filler_content']);
		$data['remove_russian_text'] = sanitize($data['remove_russian_text']);

		// Set Hotlink
		if ($data['download_image'] == 1){
			$data['hotlink_pics'] = '0';
		}
		else {
			$data['hotlink_pics'] = '1';
		}

		// If not multi
		if (!validate_mu_install()){

			// Set max total targeting arrays
			$max_total_count = $maindb->Query("SELECT COUNT( * ) AS total_categories FROM cb_categories WHERE cam_site='$cam_site'");

			// Mysql DB failsafe
			if (!$max_total_count || !$maindb->NumRows($max_total_count)) {
				global $errormessage;
				global $editdata;
				$errormessage[] = 'Error calculating total categories';
				$editdata = $data;
				return false;
			}

			$total_row = $maindb->NextRow($max_total_count);
			$total_categories = $total_row['total_categories'];

			if (count($data['categories_val']) == $total_categories) {
				$data[category_targeting] = 0;
			}
			else {
				$data[category_targeting] = 1;
			}

			if ($data['category_targeting'] == 1 && is_array($data['categories_val'])) {

				// Truncate catego targeting table
				reset_category_targeting();

				foreach($data['categories_val'] as $category_slug) {
					if (!empty($category_slug)) {
				
						// Add Categories
						add_category_targeting($category_slug, $cam_site);
					}
				}
			}
			else {
				// Truncate catego targeting table
				reset_category_targeting();
			}

			// SET DISPLAY CATEGORIES
			if (count($data['categories_val_t']) == $total_categories) {
				$data[category_targeting_t] = 0;
			}
			else {
				$data[category_targeting_t] = 1;
			}

			if ($data['category_targeting_t'] == 1 && is_array($data['categories_val_t'])) {

				// Truncate catego targeting table
				reset_category_display($cam_site);

				foreach($data['categories_val_t'] as $category_slugs) {
					if (!empty($category_slugs)) {
				
						// Add Categories
						add_category_display($category_slugs, $cam_site);
					}
				}
			}
			else {
				// Truncate catego targeting table
				reset_category_display($cam_site);
			}
		}

		// Set time
		$current_time = time();

		// Set delete day in linux time
		$data['delete_delay'] = $data['delete_delay'] * 86400;

		// Update query
		$maindb->Update("UPDATE cb_script_settings SET gallery_folder='$data[gallery_folder]', trade_script='$data[trade_script]', image_folder='$data[image_folder]', category_targeting='$data[category_targeting]', select_aggregator='$data[select_aggregator]', white_label_url='$data[white_label_url]', affiliate_url='$data[affiliate_url]', enable_filler_content='$data[enable_filler_content]', which_filler_content='$data[which_filler_content]', truncate_filler_content='$data[truncate_filler_content]', current_url='$data[current_url]', program_type='$data[program_type]', display_type='$data[display_type]', tracking_code='$data[tracking_code]', hotlink_pics='$data[hotlink_pics]', enable_sub_directory='$data[enable_sub_directory]', sub_directory_folder='$data[sub_directory_folder]', display_auto_content='$data[display_auto_content]', display_auto_urls='$data[display_auto_urls]', download_image='$data[download_image]', update_data='$data[update_data]', auto_title_size='$data[auto_title_size]', select_image_alt='$data[select_image_alt]', clean_database='$data[clean_database]', delete_delay='$data[delete_delay]', create_backup_files='$data[create_backup_files]', compress_backup_files='$data[compress_backup_files]', db_cleaner_enable_time = IF(db_cleaner_enable_time = 0, '$current_time', db_cleaner_enable_time), not_found_display_type='$data[not_found_display_type]', not_found_category='$data[not_found_category]', max_number_backup_files='$data[max_number_backup_files]', related_models='$data[related_models]', use_https='$data[use_https]', image_type='$data[image_type]', remove_russian_text='$data[remove_russian_text]' WHERE entry_id='1'");

		// Update query
		$maindb->Update("UPDATE cb_template_settings SET display_bio_posts='$data[display_bio_posts]', affiliate_url='$data[affiliate_url]', current_url='$data[current_url]', number_of_thumbs='$data[number_of_thumbs]', display_type='$data[display_type]', hotlink_pics='$data[hotlink_pics]', enable_sub_directory='$data[enable_sub_directory]', sub_directory_folder='$data[sub_directory_folder]', number_of_thumbs_gals='$data[number_of_thumbs_gals]', display_filler_404='$data[display_filler_404]', enable_filler_iframe='$data[enable_filler_iframe]', not_found_display_type='$data[not_found_display_type]', not_found_category='$data[not_found_category]', gallery_folder='$data[gallery_folder]', related_models='$data[related_models]', cb_which_iframe='$data[cb_which_iframe]', iframe_tracking_code='$data[iframe_tracking_code]', index_thumbs_size='$data[index_thumbs_size]' WHERE entry_id='1'");

		// Update query
		$maindb->Update("UPDATE cb_theme SET related_models='$data[related_models]' WHERE entry_id='1'");

		return true;
	}

	/////////////////////////////////////
	//                                 //
	//       (4) Tag Filtering         //
	//                                 //
	/////////////////////////////////////

	else if ($type == 'tag_filtering') {

		$errormessage = array();
		$errflag = false;

		if (!is_numeric($data['enable_tag_filtering'])) {
			global $errormessage;
			$errormessage[] = 'Please choose if you wish to use tag filtering.';
			$errflag = true;
		}

		if (is_numeric($data['enable_tag_filtering']) && $data['enable_tag_filtering'] == 1 && empty($data['tag_filter'])) {
			global $errormessage;
			$errormessage[] = 'Please enter at least one tag.';
			$errflag = true;
		}

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		global $maindb;

		$data['enable_tag_filtering'] = sanitize($data['enable_tag_filtering']);
		$data['tag_filter'] = strtolower(sanitize($data['tag_filter']));

		// Update query
		$maindb->Update("UPDATE cb_theme SET enable_tag_filtering='$data[enable_tag_filtering]', tag_filter='$data[tag_filter]', enable_tag_page='$data[enable_tag_page]' WHERE entry_id='1'");
		$maindb->Update("UPDATE cb_template_settings SET enable_tag_filtering='$data[enable_tag_filtering]', tag_filter='$data[tag_filter]', enable_tag_page='$data[enable_tag_page]' WHERE entry_id='1'");
		$maindb->Update("UPDATE cb_script_settings SET enable_tag_filtering='$data[enable_tag_filtering]', tag_filter='$data[tag_filter]', enable_tag_page='$data[enable_tag_page]' WHERE entry_id='1'");

		return true;
	}

	/////////////////////////////////////
	//                                 //
	//       (5) Disable model         //
	//                                 //
	/////////////////////////////////////

	else if ($type == 'disable_model') {

		$errormessage = array();
		$errflag = false;

		// Validate license
		if (empty($data['model_name'])) {
			global $errormessage;
			$errormessage[] = 'Enter a model name.';
			$errflag = true;
		}

		if (validate_mu_install()){

			// Validate cam_site
			if (empty($data['cam_site'])) {
				global $errormessage;
				$errormessage[] = 'Select a cam site.';
				$errflag = true;
			}
		}

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		global $maindb;

		$data['model_name'] = sanitize($data['model_name']);
		$data['cam_site'] = sanitize($data['cam_site']);

		// Update query
		$maindb->Update("UPDATE cb_aggregator_content SET model_status='0' WHERE model_name='$data[model_name]'");
		$maindb->Update("UPDATE cb_galleries SET model_status='0' WHERE model_name='$data[model_name]'");
		$maindb->Update("UPDATE cb_online_models SET model_status='0' WHERE model_name='$data[model_name]'");
		$maindb->Update("INSERT INTO cb_rejected_models (model_name, cam_site) VALUES ('$data[model_name]', '$data[cam_site]')");

		return true;
	}

	/////////////////////////////////////
	//                                 //
	//       (6) Enable model          //
	//                                 //
	/////////////////////////////////////

	else if ($type == 'enable_model') {

		$errormessage = array();
		$errflag = false;

		// Validate license
		if (empty($data['model_name'])) {
			global $errormessage;
			$errormessage[] = 'Enter a model name.';
			$errflag = true;
		}

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		global $maindb;

		// Update query
		$maindb->Update("UPDATE cb_aggregator_content SET model_status='1' WHERE model_name='$data[model_name]'");
		$maindb->Update("UPDATE cb_galleries SET model_status='1' WHERE model_name='$data[model_name]'");
		$maindb->Update("UPDATE cb_online_models SET model_status='1' WHERE model_name='$data[model_name]'");
		$maindb->Update("DELETE FROM cb_rejected_models WHERE model_name='$data[model_name]'");

		return true;
	}

	/////////////////////////////////////
	//                                 //
	//      (7) Chimp Rewritter        //
	//                                 //
	/////////////////////////////////////

	else if ($type == 'chimp_rewritter') {

		$errormessage = array();
		$errflag = false;

		if (!is_numeric($data['use_spinned_text'])) {
			global $errormessage;
			$errormessage[] = 'Please choose if use spinned text.';
			$errflag = true;
		}

		if (!is_numeric($data['enable_chimp_rewritter_content'])) {
			global $errormessage;
			$errormessage[] = 'Please choose if enable Chimp Rewritter for content.';
			$errflag = true;
		}

		if (!is_numeric($data['enable_chimp_rewritter_twitter'])) {
			global $errormessage;
			$errormessage[] = 'Please choose if enable Chimp Rewritter for twitter.';
			$errflag = true;
		}

		if (is_numeric($data['enable_chimp_rewritter_content']) && $data['enable_chimp_rewritter_content'] == 1 || is_numeric($data['enable_chimp_rewritter_twitter']) && $data['enable_chimp_rewritter_twitter'] == 1) {

			if (empty($data['cr_account_email'])) {
				global $errormessage;
				$errormessage[] = 'Please enter your account email.';
				$errflag = true;
			}

			if (empty($data['cr_api_key'])) {
				global $errormessage;
				$errormessage[] = 'Please enter your API key.';
				$errflag = true;
			}

			if (empty($data['cr_aid'])) {
				global $errormessage;
				$errormessage[] = 'Please enter your application ID.';
				$errflag = true;
			}

			if (!is_numeric($data['cr_synonym_replacement_quality'])) {
				global $errormessage;
				$errormessage[] = 'Please select synonym replacement quality.';
				$errflag = true;
			}

			if (!is_numeric($data['cr_phrase_replacement_quality'])) {
				global $errormessage;
				$errormessage[] = 'Please select phrase replacement quality.';
				$errflag = true;
			}

			if (!is_numeric($data['cr_rewrite_sentences'])) {
				global $errormessage;
				$errormessage[] = 'Please select if automatically rewrite sentences.';
				$errflag = true;
			}
		}

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		$data['use_spinned_text'] = sanitize($data['use_spinned_text']);
		$data['enable_chimp_rewritter_content'] = sanitize($data['enable_chimp_rewritter_content']);
		$data['enable_chimp_rewritter_twitter'] = sanitize($data['enable_chimp_rewritter_twitter']);
		$data['cr_account_email'] = sanitize($data['cr_account_email']);
		$data['cr_api_key'] = sanitize($data['cr_api_key']);
		$data['cr_aid'] = sanitize($data['cr_aid']);
		$data['cr_synonym_replacement_quality'] = sanitize($data['cr_synonym_replacement_quality']);
		$data['cr_phrase_replacement_quality'] = sanitize($data['cr_phrase_replacement_quality']);
		$data['cr_rewrite_sentences'] = sanitize($data['cr_rewrite_sentences']);
		$data['display_auto_content'] = sanitize($data['display_auto_content']);

		global $maindb;

		// Update query
		$maindb->Update("UPDATE cb_template_settings SET use_spinned_text='$data[use_spinned_text]' WHERE entry_id='1'");
		$maindb->Update("UPDATE cb_chimp_rewritter SET enable_chimp_rewritter_content='$data[enable_chimp_rewritter_content]', enable_chimp_rewritter_twitter='$data[enable_chimp_rewritter_twitter]', cr_account_email='$data[cr_account_email]', cr_api_key='$data[cr_api_key]', cr_aid='$data[cr_aid]', cr_synonym_replacement_quality='$data[cr_synonym_replacement_quality]', cr_phrase_replacement_quality='$data[cr_phrase_replacement_quality]', cr_rewrite_sentences='$data[cr_rewrite_sentences]', display_auto_content='$data[display_auto_content]' WHERE entry_id='1'");

		return true;
	}

	/////////////////////////////////////
	//                                 //
	//       (8) Main Banners          //
	//                                 //
	/////////////////////////////////////

	else if ($type == 'main_banners') {

		$errormessage = array();
		$errflag = false;

		// Validate main_header_enable
		if (!is_numeric($data['directory_display_header_banner'])) {
			global $errormessage;
			$errormessage[] = 'Select if display header banner.';
			$errflag = true;
		}

		// Validate main_header_path
		if ($data['directory_display_header_banner'] == 1 && empty($data['directory_header_banner_path'])) {
			global $errormessage;
			$errormessage[] = 'Enter a header banner path.';
			$errflag = true;
		}

		// Validate main_header_url
		if ($data['directory_display_header_banner'] == 1 && empty($data['directory_header_banner_url'])) {
			global $errormessage;
			$errormessage[] = 'Enter a header banner URL';
			$errflag = true;
		}

		// Validate main_footer_enable
		if (!is_numeric($data['directory_display_footer_banner'])) {
			global $errormessage;
			$errormessage[] = 'Select if display footer banner.';
			$errflag = true;
		}

		// Validate main_header_path
		if ($data['directory_display_footer_banner'] == 1 && empty($data['directory_footer_banner_path'])) {
			global $errormessage;
			$errormessage[] = 'Enter a footer banner path.';
			$errflag = true;
		}

		// Validate main_header_url
		if ($data['directory_display_footer_banner'] == 1 && empty($data['directory_footer_banner_url'])) {
			global $errormessage;
			$errormessage[] = 'Enter a footer banner URL';
			$errflag = true;
		}

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		$data['directory_display_header_banner'] = sanitize($data['directory_display_header_banner']);
		$data['directory_header_banner_path'] = sanitize($data['directory_header_banner_path']);
		$data['directory_header_banner_url'] = sanitize($data['directory_header_banner_url']);
		$data['directory_display_footer_banner'] = sanitize($data['directory_display_footer_banner']);
		$data['directory_footer_banner_path'] = sanitize($data['directory_footer_banner_path']);
		$data['directory_footer_banner_url'] = sanitize($data['directory_footer_banner_url']);

		global $maindb;

		// html_entity_decode
		$data['index_after_footer'] = htmlentities($data['index_after_footer']);
		$data['index_before_header'] = htmlentities($data['index_before_header']);
		$data['index_header_js'] = htmlentities($data['index_header_js']);
		$data['index_footer_js'] = htmlentities($data['index_footer_js']);

		// Apostrophe
		$data['index_after_footer'] = str_replace("'", '&#39;', $data['index_after_footer']);
		$data['index_before_header'] = str_replace("'", '&#39;', $data['index_before_header']);
		$data['index_header_js'] = str_replace("'", '&#39;', $data['index_header_js']);
		$data['index_footer_js'] = str_replace("'", '&#39;', $data['index_footer_js']);

		// Update query
		$maindb->Update("UPDATE cb_template_settings SET directory_display_header_banner='$data[directory_display_header_banner]', directory_header_banner_path='$data[directory_header_banner_path]', directory_header_banner_url='$data[directory_header_banner_url]', directory_display_footer_banner='$data[directory_display_footer_banner]', directory_footer_banner_path='$data[directory_footer_banner_path]', directory_footer_banner_url='$data[directory_footer_banner_url]', index_header_js='$data[index_header_js]', index_footer_js='$data[index_footer_js]', index_before_header='$data[index_before_header]', index_after_footer='$data[index_after_footer]' WHERE entry_id='1'");

		return true;
	}

	/////////////////////////////////////
	//                                 //
	//      (9) Gallery Banners        //
	//                                 //
	/////////////////////////////////////

	else if ($type == 'gallery_banners') {

		$errormessage = array();
		$errflag = false;

		// Validate main_header_enable
		if (!is_numeric($data['blog_display_header_banner'])) {
			global $errormessage;
			$errormessage[] = 'Select if display header banner.';
			$errflag = true;
		}

		// Validate main_header_path
		if ($data['blog_display_header_banner'] == 1 && empty($data['blog_header_banner_path'])) {
			global $errormessage;
			$errormessage[] = 'Enter a header banner path.';
			$errflag = true;
		}

		// Validate main_header_url
		if ($data['blog_display_header_banner'] == 1 && empty($data['blog_header_banner_url'])) {
			global $errormessage;
			$errormessage[] = 'Enter a header banner URL';
			$errflag = true;
		}

		// Validate main_footer_enable
		if (!is_numeric($data['blog_display_footer_banner'])) {
			global $errormessage;
			$errormessage[] = 'Select if display footer banner.';
			$errflag = true;
		}

		// Validate main_header_path
		if ($data['blog_display_footer_banner'] == 1 && empty($data['blog_footer_banner_path'])) {
			global $errormessage;
			$errormessage[] = 'Enter a footer banner path.';
			$errflag = true;
		}

		// Validate main_header_url
		if ($data['blog_display_footer_banner'] == 1 && empty($data['blog_footer_banner_url'])) {
			global $errormessage;
			$errormessage[] = 'Enter a footer banner URL';
			$errflag = true;
		}

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		$data['blog_display_header_banner'] = sanitize($data['blog_display_header_banner']);
		$data['blog_header_banner_path'] = sanitize($data['blog_header_banner_path']);
		$data['blog_header_banner_url'] = sanitize($data['blog_header_banner_url']);
		$data['blog_display_footer_banner'] = sanitize($data['blog_display_footer_banner']);
		$data['blog_footer_banner_path'] = sanitize($data['blog_footer_banner_path']);
		$data['blog_footer_banner_url'] = sanitize($data['blog_footer_banner_url']);

		global $maindb;

		// html_entity_decode
		$data['gal_header_js'] = htmlentities($data['gal_header_js']);
		$data['gal_footer_js'] = htmlentities($data['gal_footer_js']);
		$data['gal_before_header'] = htmlentities($data['gal_before_header']);
		$data['gal_after_footer'] = htmlentities($data['gal_after_footer']);

		// Apostrophe
		$data['gal_header_js'] = str_replace("'", '&#39;', $data['gal_header_js']);
		$data['gal_footer_js'] = str_replace("'", '&#39;', $data['gal_footer_js']);
		$data['gal_before_header'] = str_replace("'", '&#39;', $data['gal_before_header']);
		$data['gal_after_footer'] = str_replace("'", '&#39;', $data['gal_after_footer']);

		// Update query
		$maindb->Update("UPDATE cb_template_settings SET blog_display_header_banner='$data[blog_display_header_banner]', blog_header_banner_path='$data[blog_header_banner_path]', blog_header_banner_url='$data[blog_header_banner_url]', blog_display_footer_banner='$data[blog_display_footer_banner]', blog_footer_banner_path='$data[blog_footer_banner_path]', blog_footer_banner_url='$data[blog_footer_banner_url]', gal_header_js='$data[gal_header_js]', gal_footer_js='$data[gal_footer_js]', gal_before_header='$data[gal_before_header]', gal_after_footer='$data[gal_after_footer]' WHERE entry_id='1'");

		return true;
	}

	/////////////////////////////////////
	//                                 //
	//        (10) Footer Links        //
	//                                 //
	/////////////////////////////////////

	else if ($type == 'footer_links') {

		$errormessage = array();
		$errflag = false;

		if (!is_numeric($data['display_footer_links'])) {
			global $errormessage;
			$errormessage[] = 'Please select if display footer links.';
			$errflag = true;
		}

		if (!is_numeric($data['display_randomly'])) {
			global $errormessage;
			$errormessage[] = 'Please select if display randomly.';
			$errflag = true;
		}

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		$data['display_footer_links'] = sanitize($data['display_footer_links']);
		$data['display_randomly'] = sanitize($data['display_randomly']);
		$data['manual_names'] = clean_inputs($data['manual_names']);

		global $maindb;

		// Update query
		$maindb->Update("UPDATE cb_template_settings SET display_footer_links='$data[display_footer_links]', display_randomly='$data[display_randomly]' WHERE entry_id='1'");

		// Insert list into DB
		$entries = array();
		if (is_array($data['manual_names']) || !empty($data['manual_names'])) {

			if(strpos($data['manual_names'], "\n")){
				$entries = explode("\n", $data['manual_names']);
			} 
			else {
				$entries = array($data['manual_names']);
			}

			if (count($entries) > 1) {
				$entries = array_map('trim', $entries);
				$entries = array_unique($entries);
			}

			foreach($entries as $name){

				$name = trim(sanitize($name));
				$txt_line = explode("|", $name);
				$anchor = $txt_line[0];
				$site_url = $txt_line[1];

				if (!empty($anchor) && !empty($site_url)) {

					// Add to table
					$maindb->Update("INSERT INTO cb_footer_links (anchor_name, site_url) VALUES ('$anchor', '$site_url')");
				}
			}
		}

		return true;
	}

	/////////////////////////////////////
	//                                 //
	//        (11) Blog Names          //
	//                                 //
	/////////////////////////////////////

	else if ($type == 'blog_names') {

		$errormessage = array();
		$errflag = false;

		if (empty($data['text_string'])) {
			global $errormessage;
			$errormessage[] = 'Please enter a string.';
			$errflag = true;
		}

		if (!empty($data['text_string'])) {
			$left_bracket = substr_count($data[text_string], '{');
			$right_bracket = substr_count($data[text_string], '}');
			if($left_bracket % 2 == 1){
				global $errormessage;
				$errormessage[] = 'Wrong format, must use {{ }}.';
				$errflag = true;
			}
			if($right_bracket % 2 == 1){
				global $errormessage;
				$errormessage[] = 'Wrong format, must use {{ }}.';
				$errflag = true;
			}
		}

		if (!empty($data['text_string']) &&  substr_count($data['text_string'], '-') < 1) {
			global $errormessage;
			$errormessage[] = 'Wrong format, put (-) between brackets.';
			$errflag = true;
		}

		if (empty($data['text_orientation'])) {
			global $errormessage;
			$errormessage[] = 'Please select an orientation.';
			$errflag = true;
		}

		if (empty($data['text_permutations'])) {
			global $errormessage;
			$errormessage[] = 'Please enter a permutation number.';
			$errflag = true;
		}

		global $maindb;

		// Validate duplicate
		$duplicate = $maindb->Query("SELECT blog_names FROM cb_text_blog_names WHERE blog_names='$data[text_string]'");
		if($maindb->NumRows($duplicate) > 0) {
			global $errormessage;
			$errormessage[] = 'String already in database.';
			$errflag = true;
		}

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		$data['text_string'] = sanitize($data['text_string']);
		$data['text_orientation'] = sanitize($data['text_orientation']);
		$data['text_permutations'] = sanitize($data['text_permutations']);

		// Insert query
		$maindb->Update("INSERT INTO cb_text_blog_names (blog_names, text_orientation, text_permutations) VALUES ('$data[text_string]', '$data[text_orientation]', '$data[text_permutations]')");

		return true;
	}

	/////////////////////////////////////
	//                                 //
	//     (12) Blog Names - Manual    //
	//                                 //
	/////////////////////////////////////

	else if ($type == 'manual_blog_names') {

		$errormessage = array();
		$errflag = false;

		if (empty($data['manual_orientation'])) {
			global $errormessage;
			$errormessage[] = 'Please select an orientation.';
			$errflag = true;
		}

		if (empty($data['manual_names'])) {
			global $errormessage;
			$errormessage[] = 'Please add at least (1) entry.';
			$errflag = true;
		}

		if (!empty($data['manual_names']) &&  substr_count($data['manual_names'], '-') < 1) {
			global $errormessage;
			$errormessage[] = 'Wrong format, put (-) between words.';
			$errflag = true;
		}

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		$data['manual_orientation'] = sanitize($data['manual_orientation']);
		$data['manual_names'] = clean_inputs($data['manual_names']);

		global $maindb;

		$result = $maindb->Query("SELECT entry_batch FROM cb_content_blog_names ORDER BY entry_id DESC LIMIT 1");
		$datax = $maindb->NextRow($result);
		$last_batch = $datax['entry_batch'];
		if(!is_numeric($last_batch)) {
			$entry_batch = 1;
		}
		else {
			$entry_batch = $last_batch + 1;
		}

		// Insert text list into DB
		$entries = array();
		if (is_array($data['manual_names']) || !empty($data['manual_names'])) {
			if(strpos($data['manual_names'], "\n")){
				$entries = explode("\n", $data['manual_names']);
			} 
			else {
				$entries = array($data['manual_names']);
			}
			if (count($entries) > 1) {
				$entries = array_map('trim', $entries);
				$entries = array_unique($entries);
			}
			foreach($entries as $name){
				$name = trim(sanitize($name));
				if (!empty($name)) {

					$blog_title = ucwords(str_replace('-', ' ', $name));

					// Add text
					$maindb->Update("INSERT INTO cb_content_blog_names (blog_names, blog_titles, text_orientation, entry_batch) VALUES ('$name', '$blog_title', '$data[manual_orientation]', '$entry_batch')");
				}
			}
		}

		return true;
	}

	/////////////////////////////////////
	//                                 //
	//       (13) Post Content         //
	//                                 //
	/////////////////////////////////////

	else if ($type == 'post_content') {

		$errormessage = array();
		$errflag = false;

		if (empty($data['text_string'])) {
			global $errormessage;
			$errormessage[] = 'Please enter a string.';
			$errflag = true;
		}

		if (!empty($data['text_string'])) {
			$left_bracket = substr_count($data[text_string], '{');
			$right_bracket = substr_count($data[text_string], '}');
			if($left_bracket % 2 == 1){
				global $errormessage;
				$errormessage[] = 'Wrong format, must use {{ }}.';
				$errflag = true;
			}
			if($right_bracket % 2 == 1){
				global $errormessage;
				$errormessage[] = 'Wrong format, must use {{ }}.';
				$errflag = true;
			}
		}

		if (!empty($data['text_string']) &&  substr_count($data['text_string'], ' ') < 1) {
			global $errormessage;
			$errormessage[] = 'Wrong format, put spaces between brackets.';
			$errflag = true;
		}

		if (empty($data['text_orientation'])) {
			global $errormessage;
			$errormessage[] = 'Please select an orientation.';
			$errflag = true;
		}

		if (empty($data['text_permutations'])) {
			global $errormessage;
			$errormessage[] = 'Please enter a permutation number.';
			$errflag = true;
		}

		global $maindb;

		// Validate duplicate
		$duplicate = $maindb->Query("SELECT post_content FROM cb_text_post_content WHERE post_content='$data[text_string]'");
		if($maindb->NumRows($duplicate) > 0) {
			global $errormessage;
			$errormessage[] = 'String already in database.';
			$errflag = true;
		}

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		$data['text_string'] = sanitize($data['text_string']);
		$data['text_orientation'] = sanitize($data['text_orientation']);
		$data['text_permutations'] = sanitize($data['text_permutations']);

		// Insert query
		$maindb->Update("INSERT INTO cb_text_post_content (post_content, text_orientation, text_permutations) VALUES ('$data[text_string]', '$data[text_orientation]', '$data[text_permutations]')");

		return true;
	}

	/////////////////////////////////////
	//                                 //
	//   (14) Post Content - Manual    //
	//                                 //
	/////////////////////////////////////

	else if ($type == 'manual_post_content') {

		$errormessage = array();
		$errflag = false;

		if (empty($data['manual_orientation'])) {
			global $errormessage;
			$errormessage[] = 'Please select an orientation.';
			$errflag = true;
		}

		if (empty($data['manual_names'])) {
			global $errormessage;
			$errormessage[] = 'Please add at least (1) entry.';
			$errflag = true;
		}

		if (!empty($data['manual_names']) &&  substr_count($data['manual_names'], ' ') < 1) {
			global $errormessage;
			$errormessage[] = 'Wrong format, put spaces between words.';
			$errflag = true;
		}

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		$data['manual_orientation'] = sanitize($data['manual_orientation']);
		$data['manual_names'] = clean_inputs($data['manual_names']);

		global $maindb;

		$result = $maindb->Query("SELECT entry_batch FROM cb_content_post_content ORDER BY entry_id DESC LIMIT 1");
		$datax = $maindb->NextRow($result);
		$last_batch = $datax['entry_batch'];
		if(!is_numeric($last_batch)) {
			$entry_batch = 1;
		}
		else {
			$entry_batch = $last_batch + 1;
		}

		// Insert text list into DB
		$entries = array();
		if (is_array($data['manual_names']) || !empty($data['manual_names'])) {
			if(strpos($data['manual_names'], "\n")){
				$entries = explode("\n", $data['manual_names']);
			} 
			else {
				$entries = array($data['manual_names']);
			}
			if (count($entries) > 1) {
				$entries = array_map('trim', $entries);
				$entries = array_unique($entries);
			}
			foreach($entries as $name){
				$name = trim(sanitize($name));
				if (!empty($name)) {

					// Add text
					$maindb->Update("INSERT INTO cb_content_post_content (post_content, text_orientation, entry_batch) VALUES ('$name', '$data[manual_orientation]', '$entry_batch')");
				}
			}
		}

		return true;
	}

	/////////////////////////////////////
	//                                 //
	//      (15) Clicked Links         //
	//                                 //
	/////////////////////////////////////

	else if ($type == 'clicked_links') {

		$errormessage = array();
		$errflag = false;

		if (empty($data['text_string'])) {
			global $errormessage;
			$errormessage[] = 'Please enter a string.';
			$errflag = true;
		}

		if (!empty($data['text_string'])) {
			$left_bracket = substr_count($data[text_string], '{');
			$right_bracket = substr_count($data[text_string], '}');
			if($left_bracket % 2 == 1){
				global $errormessage;
				$errormessage[] = 'Wrong format, must use {{ }}.';
				$errflag = true;
			}
			if($right_bracket % 2 == 1){
				global $errormessage;
				$errormessage[] = 'Wrong format, must use {{ }}.';
				$errflag = true;
			}
		}

		if (!empty($data['text_string']) &&  substr_count($data['text_string'], ' ') < 1) {
			global $errormessage;
			$errormessage[] = 'Wrong format, put spaces between brackets.';
			$errflag = true;
		}

		if (empty($data['text_orientation'])) {
			global $errormessage;
			$errormessage[] = 'Please select an orientation.';
			$errflag = true;
		}

		if (empty($data['text_permutations'])) {
			global $errormessage;
			$errormessage[] = 'Please enter a permutation number.';
			$errflag = true;
		}

		global $maindb;

		// Validate duplicate
		$duplicate = $maindb->Query("SELECT clicked_links FROM cb_text_clicked_links WHERE clicked_links='$data[text_string]'");
		if($maindb->NumRows($duplicate) > 0) {
			global $errormessage;
			$errormessage[] = 'String already in database.';
			$errflag = true;
		}

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		$data['text_string'] = sanitize($data['text_string']);
		$data['text_orientation'] = sanitize($data['text_orientation']);
		$data['text_permutations'] = sanitize($data['text_permutations']);

		// Insert query
		$maindb->Update("INSERT INTO cb_text_clicked_links (clicked_links, text_orientation, text_permutations) VALUES ('$data[text_string]', '$data[text_orientation]', '$data[text_permutations]')");

		return true;
	}

	/////////////////////////////////////
	//                                 //
	//  (16) Clicked Links - Manual    //
	//                                 //
	/////////////////////////////////////

	else if ($type == 'manual_clicked_links') {

		$errormessage = array();
		$errflag = false;

		if (empty($data['manual_orientation'])) {
			global $errormessage;
			$errormessage[] = 'Please select an orientation.';
			$errflag = true;
		}

		if (empty($data['manual_names'])) {
			global $errormessage;
			$errormessage[] = 'Please add at least (1) entry.';
			$errflag = true;
		}

		if (!empty($data['manual_names']) &&  substr_count($data['manual_names'], ' ') < 1) {
			global $errormessage;
			$errormessage[] = 'Wrong format, put spaces between words.';
			$errflag = true;
		}

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		$data['manual_orientation'] = sanitize($data['manual_orientation']);
		$data['manual_names'] = clean_inputs($data['manual_names']);

		global $maindb;

		$result = $maindb->Query("SELECT entry_batch FROM cb_content_clicked_links ORDER BY entry_id DESC LIMIT 1");
		$datax = $maindb->NextRow($result);
		$last_batch = $datax['entry_batch'];
		if(!is_numeric($last_batch)) {
			$entry_batch = 1;
		}
		else {
			$entry_batch = $last_batch + 1;
		}

		// Insert text list into DB
		$entries = array();
		if (is_array($data['manual_names']) || !empty($data['manual_names'])) {
			if(strpos($data['manual_names'], "\n")){
				$entries = explode("\n", $data['manual_names']);
			} 
			else {
				$entries = array($data['manual_names']);
			}
			if (count($entries) > 1) {
				$entries = array_map('trim', $entries);
				$entries = array_unique($entries);
			}
			foreach($entries as $name){
				$name = trim(sanitize($name));
				if (!empty($name)) {

					// Add text
					$maindb->Update("INSERT INTO cb_content_clicked_links (clicked_links, text_orientation, entry_batch) VALUES ('$name', '$data[manual_orientation]', '$entry_batch')");
				}
			}
		}

		return true;
	}

	/////////////////////////////////////
	//                                 //
	//      (17) Twitter - Post        //
	//                                 //
	/////////////////////////////////////

	else if ($type == 'twitter_post') {

		$errormessage = array();
		$errflag = false;

		if (empty($data['text_string'])) {
			global $errormessage;
			$errormessage[] = 'Please enter a string.';
			$errflag = true;
		}

		if (!empty($data['text_string'])) {
			$left_bracket = substr_count($data[text_string], '{');
			$right_bracket = substr_count($data[text_string], '}');
			if($left_bracket % 2 == 1){
				global $errormessage;
				$errormessage[] = 'Wrong format, must use {{ }}.';
				$errflag = true;
			}
			if($right_bracket % 2 == 1){
				global $errormessage;
				$errormessage[] = 'Wrong format, must use {{ }}.';
				$errflag = true;
			}
		}

		if (!empty($data['text_string']) &&  substr_count($data['text_string'], ' ') < 1) {
			global $errormessage;
			$errormessage[] = 'Wrong format, put spaces between brackets.';
			$errflag = true;
		}

		if (empty($data['text_orientation'])) {
			global $errormessage;
			$errormessage[] = 'Please select an orientation.';
			$errflag = true;
		}

		if (empty($data['text_permutations'])) {
			global $errormessage;
			$errormessage[] = 'Please enter a permutation number.';
			$errflag = true;
		}

		global $maindb;

		// Validate duplicate
		$duplicate = $maindb->Query("SELECT twitter_post FROM cb_text_twitter_post WHERE twitter_post='$data[text_string]'");
		if($maindb->NumRows($duplicate) > 0) {
			global $errormessage;
			$errormessage[] = 'String already in database.';
			$errflag = true;
		}

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		$data['text_string'] = sanitize($data['text_string']);
		$data['text_orientation'] = sanitize($data['text_orientation']);
		$data['text_permutations'] = sanitize($data['text_permutations']);

		// Insert query
		$maindb->Update("INSERT INTO cb_text_twitter_post (twitter_post, model_status, text_orientation, text_permutations) VALUES ('$data[text_string]', '1', '$data[text_orientation]', '$data[text_permutations]')");

		return true;
	}

	/////////////////////////////////////
	//                                 //
	//   (18) Twitter Post - Manual    //
	//                                 //
	/////////////////////////////////////

	else if ($type == 'manual_twitter_post') {

		$errormessage = array();
		$errflag = false;

		if (empty($data['manual_orientation'])) {
			global $errormessage;
			$errormessage[] = 'Please select an orientation.';
			$errflag = true;
		}

		if (empty($data['manual_names'])) {
			global $errormessage;
			$errormessage[] = 'Please add at least (1) entry.';
			$errflag = true;
		}

		if (!empty($data['manual_names']) &&  substr_count($data['manual_names'], ' ') < 1) {
			global $errormessage;
			$errormessage[] = 'Wrong format, put spaces between words.';
			$errflag = true;
		}

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		global $maindb;

		$data['manual_orientation'] = sanitize($data['manual_orientation']);
		$data['manual_names'] = clean_inputs($data['manual_names']);

		$result = $maindb->Query("SELECT entry_batch FROM cb_content_twitter_post ORDER BY entry_id DESC LIMIT 1");
		$datax = $maindb->NextRow($result);
		$last_batch = $datax['entry_batch'];
		if(!is_numeric($last_batch)) {
			$entry_batch = 1;
		}
		else {
			$entry_batch = $last_batch + 1;
		}

		// Insert text list into DB
		$entries = array();
		if (is_array($data['manual_names']) || !empty($data['manual_names'])) {
			if(strpos($data['manual_names'], "\n")){
				$entries = explode("\n", $data['manual_names']);
			} 
			else {
				$entries = array($data['manual_names']);
			}
			if (count($entries) > 1) {
				$entries = array_map('trim', $entries);
				$entries = array_unique($entries);
			}
			foreach($entries as $name){
				$name = trim($name);
				if (!empty($name)) {

					// Add text
					$maindb->Update("INSERT INTO cb_content_twitter_post (twitter_post, model_status, text_orientation, entry_batch) VALUES ('$name', '1', '$data[manual_orientation]', '$entry_batch')");
				}
			}
		}

		return true;
	}

	/////////////////////////////////////
	//                                 //
	//        (19) Footer Links        //
	//                                 //
	/////////////////////////////////////

	else if ($type == 'powered_by') {

		$errormessage = array();
		$errflag = false;

		if (!is_numeric($data['display_powered_by'])) {
			global $errormessage;
			$errormessage[] = 'Please select if display powered by RoboScripts.';
			$errflag = true;
		}

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		global $maindb;

		$data['display_powered_by'] = sanitize($data['display_powered_by']);
		$data['your_affiliate_id'] = sanitize($data['your_affiliate_id']);

		// Update query
		$maindb->Update("UPDATE cb_template_settings SET display_powered_by='$data[display_powered_by]', your_affiliate_id='$data[your_affiliate_id]' WHERE entry_id='1'");

		return true;
	}

	/////////////////////////////////////
	//                                 //
	//         (20) Cache Index        //
	//                                 //
	/////////////////////////////////////

	else if ($type == 'caching') {

		$errormessage = array();
		$errflag = false;

		// Validate cache_index
		if (!is_numeric($data['cache_index'])) {
			global $errormessage;
			$errormessage[] = 'Choose if cache index.';
			$errflag = true;
		}

		// Validate cache_time
		if (empty($data['cache_time'])) {
			global $errormessage;
			$errormessage[] = 'Choose a cache time.';
			$errflag = true;
		}

		// Validate cache_gallery
		if (!is_numeric($data['cache_gallery'])) {
			global $errormessage;
			$errormessage[] = 'Choose if cache gallery.';
			$errflag = true;
		}

		// Validate cache_time_gallery
		if (empty($data['cache_time_gallery'])) {
			global $errormessage;
			$errormessage[] = 'Choose a cache time for gallery.';
			$errflag = true;
		}

		$data['cache_index'] = sanitize($data['cache_index']);
		$data['cache_time'] = sanitize($data['cache_time']);
		$data['cache_gallery'] = sanitize($data['cache_gallery']);
		$data['cache_time_gallery'] = sanitize($data['cache_time_gallery']);

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		global $maindb;

		// Update query
		$maindb->Update("UPDATE cb_theme SET cache_index='$data[cache_index]', cache_time='$data[cache_time]', cache_gallery='$data[cache_gallery]', cache_time_gallery='$data[cache_time_gallery]' WHERE entry_id='1'");

		return true;
	}

	/////////////////////////////////////
	//                                 //
	//      (21) Change Passwords      //
	//                                 //
	/////////////////////////////////////

	else if ($type == 'user_password') {

		$errormessage = array();
		$errflag = false;

		$data['user_name'] = sanitize($data['user_name']);
		$data['new_password'] = sanitize($data['new_password']);
		$data['new_password_2'] = sanitize($data['new_password_2']);

		// Validate user_name
		if (empty($data['user_name'])) {
			global $errormessage;
			$errormessage[] = 'Enter a user name.';
			$errflag = true;
		}

		// Validate password 1
		if (empty($data['new_password'])) {
			global $errormessage;
			$errormessage[] = 'Enter a password.';
			$errflag = true;
		}

		// Validate password 2
		if (empty($data['new_password_2'])) {
			global $errormessage;
			$errormessage[] = 'Enter a repeat password.';
			$errflag = true;
		}

		// Validate password match
		if(strcmp($data['new_password'], $data['new_password_2']) != 0) {
			global $errormessage;
			$errormessage[] = 'Passwords do not match.';
			$errflag = true;
		}

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		global $maindb;

		$new_password = md5($data[new_password]);

		// Update query
		$maindb->Update("UPDATE cb_users SET user_name='$data[user_name]', password='$new_password' WHERE entry_id='1'");

		return true;
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function admin_do_theme($type, $data, $detail)
{
	/////////////////////////////////////
	//                                 //
	//            (1) Logo             //
	//                                 //
	/////////////////////////////////////

	if ($type == 'logo') {

		$errormessage = array();
		$errflag = false;

		if (!is_numeric($data['enable_logo_image'])) {
			global $errormessage;
			$errormessage[] = 'Please select if logo image.';
			$errflag = true;
		}

		if ($data['enable_logo_image'] == '0' && empty($data['logo_text'])) {
			global $errormessage;
			$errormessage[] = 'Please enter the logo text.';
			$errflag = true;
		}

		if ($data['enable_logo_image'] == '1') {

			if (empty($_FILES['creative_file']['tmp_name'])) {
				global $errormessage;
				$errormessage[] = 'Please select a logo.';
				$errflag = true;
			}

			if (!file_exists($_FILES['creative_file']['tmp_name']) || !is_uploaded_file($_FILES['creative_file']['tmp_name'])) {
				global $errormessage;
				$errormessage[] = 'Please upload a logo.';
				$errflag = true;
			}
		}

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		$data['enable_logo_image'] = sanitize($data['enable_logo_image']);
		$data['logo_text'] = sanitize($data['logo_text']);

		global $maindb;

		$thmres = $maindb->Query("SELECT * FROM cb_theme WHERE entry_id='1'");
		$theme_detail = $maindb->NextRow($thmres);
		$select_theme = $theme_detail['select_theme'];

		// Generate creative hash
		$uniqid = uniqid(time());
		$creative_hash = md5($uniqid);

		// Set logo name & path
		$logo_name = 'logo-custom';
		$file_extension = strtolower(substr(strrchr($_FILES['creative_file']['name'], ".") , 1));
		$logo_file_path = WPBD_PATH . '/theme/' . $select_theme . '/assets/images/' . $logo_name . '.' . $file_extension;
		$logo_folder_path = WPBD_PATH . '/theme/' . $select_theme . '/assets/images/';
		$logo_file_name = $logo_name . '.' . $file_extension;

		if (!empty($_FILES['creative_file']['tmp_name'])) {

			include WPBD_PATH. '/modules/upload/class.upload.php';

			unlink($logo_file_path);

			$handle = new Upload($_FILES['creative_file']);
			$handle->allowed = array(
				'image/*'
			);

			$handle->file_new_name_body = $logo_name;
			if ($handle->uploaded) {

				$handle->Process($logo_folder_path);
				if ($handle->processed) {

					// OK
				}
				else {
					global $errormessage;
					$errormessage[] = 'Logo could not be uploaded. Please check if your logo directory is writeable and that you have uploaded a valid logo file.';
					global $editdata;
					$editdata = $data;
					return false;
				}
			}
			else {
				// Not OK

				global $errormessage;
				$errormessage[] = 'Logo could not be uploaded. Please check if your logo directory is writeable and that you have uploaded a valid logo file.';
				global $editdata;
				$editdata = $data;
				return false;
			}
		}

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		if ($data['enable_logo_image'] == '1' && file_exists($logo_file_path)){

			// Update query
			$maindb->Update("UPDATE cb_theme SET enable_logo_image='$data[enable_logo_image]', logo_text='$data[logo_text]', logo_image='$logo_file_name' WHERE entry_id='1'");

			return true;
		}
		else if ($data['enable_logo_image'] == '1' && !file_exists($logo_file_path)){

			global $errormessage;
			$errormessage[] = 'Logo could not be uploaded. Please check if your logo directory is writeable and that you have uploaded a valid logo file.';
			global $editdata;
			$editdata = $data;
			return false;
		}
		else {
			// Update query
			$maindb->Update("UPDATE cb_theme SET enable_logo_image='$data[enable_logo_image]', logo_text='$data[logo_text]', logo_image='$logo_file_name' WHERE entry_id='1'");

			return true;
		}
	}

	/////////////////////////////////////
	//                                 //
	//        (2) Theme color          //
	//                                 //
	/////////////////////////////////////

	else if ($type == 'theme_color') {

		$errormessage = array();
		$errflag = false;

		// Validate select_theme
		if (empty($data['select_theme'])) {
			global $errormessage;
			$errormessage[] = 'Choose a theme.';
			$errflag = true;
		}

		$data['select_theme'] = sanitize($data['select_theme']);
		$data['custom_theme_color'] = sanitize($data['custom_theme_color']);

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		global $maindb;

		$data['custom_theme_color'] = sanitize($data['custom_theme_color']);
		$data['background_theme_color'] = sanitize($data['background_theme_color']);
		$data['header_bar_color'] = sanitize($data['header_bar_color']);
		$data['thumb_back_color'] = sanitize($data['thumb_back_color']);
		$data['footer_back_color'] = sanitize($data['footer_back_color']);
		$data['logo_font'] = sanitize($data['logo_font']);
		$data['site_font'] = sanitize($data['site_font']);
		$data['thumb_link_color'] = sanitize($data['thumb_link_color']);
		$data['thumb_text_color'] = sanitize($data['thumb_text_color']);
		$data['footer_text_color'] = sanitize($data['footer_text_color']);
		$data['sidebar_back_color'] = sanitize($data['sidebar_back_color']);
		$data['bio_back_color'] = sanitize($data['bio_back_color']);
		$data['custom_theme_color'] = str_replace('#', '', $data['custom_theme_color']);
		$data['background_theme_color'] = str_replace('#', '', $data['background_theme_color']);
		$data['header_bar_color'] = str_replace('#', '', $data['header_bar_color']);
		$data['thumb_back_color'] = str_replace('#', '', $data['thumb_back_color']);
		$data['footer_back_color'] = str_replace('#', '', $data['footer_back_color']);
		$data['thumb_link_color'] = str_replace('#', '', $data['thumb_link_color']);
		$data['thumb_text_color'] = str_replace('#', '', $data['thumb_text_color']);
		$data['footer_text_color'] = str_replace('#', '', $data['footer_text_color']);
		$data['sidebar_back_color'] = str_replace('#', '', $data['sidebar_back_color']);
		$data['bio_back_color'] = str_replace('#', '', $data['bio_back_color']);

		// Update query
		$maindb->Update("UPDATE cb_theme SET select_theme='$data[select_theme]', custom_theme_color='$data[custom_theme_color]', background_theme_color='$data[background_theme_color]', header_bar_color='$data[header_bar_color]', thumb_back_color='$data[thumb_back_color]', footer_back_color='$data[footer_back_color]', logo_font='$data[logo_font]', site_font='$data[site_font]', thumb_link_color='$data[thumb_link_color]', thumb_text_color='$data[thumb_text_color]', footer_text_color='$data[footer_text_color]', sidebar_back_color='$data[sidebar_back_color]', bio_back_color='$data[bio_back_color]' WHERE entry_id='1'");
		$maindb->Update("UPDATE cb_script_settings SET select_theme='$data[select_theme]' WHERE entry_id='1'");
		$maindb->Update("UPDATE cb_template_settings SET select_theme='$data[select_theme]' WHERE entry_id='1'");

		return true;
	}

	/////////////////////////////////////
	//                                 //
	//        (3) Theme Title          //
	//                                 //
	/////////////////////////////////////

	else if ($type == 'theme_titles') {

		global $maindb;

		$data['enable_top_content_title'] = sanitize($data['enable_top_content_title']);
		$data['top_content_title'] = sanitize($data['top_content_title']);
		$data['enable_tags_title'] = sanitize($data['enable_tags_title']);
		$data['top_content_title_tags'] = sanitize($data['top_content_title_tags']);
		$data['enable_tag_title'] = sanitize($data['enable_tag_title']);
		$data['top_content_title_tag'] = sanitize($data['top_content_title_tag']);
		$data['enable_contact_us'] = sanitize($data['enable_contact_us']);
		$data['top_content_title_cu'] = sanitize($data['top_content_title_cu']);
		$data['enable_about_us'] = sanitize($data['enable_about_us']);
		$data['top_content_title_au'] = sanitize($data['top_content_title_au']);
		$data['contact_us_email'] = sanitize($data['contact_us_email']);
		$data['enable_top_content_title_gals'] = sanitize($data['enable_top_content_title_gals']);
		$data['top_content_title_gals'] = sanitize($data['top_content_title_gals']);
		$data['top_title_category'] = sanitize($data['top_title_category']);
		$data['enable_title_category'] = sanitize($data['enable_title_category']);
		$data['top_content_title_top'] = sanitize($data['top_content_title_top']);

		if (!empty($data['top_content_title_top'])){
			$top_title = $data['top_content_title_top'];
		}
		else {
			$top_title = $data['top_content_title'];
		}

		// Update query
		$maindb->Update("UPDATE cb_theme SET enable_top_content_title='$data[enable_top_content_title]', top_content_title='$top_title', enable_tags_title='$data[enable_tags_title]', top_content_title_tags='$data[top_content_title_tags]', enable_tag_title='$data[enable_tag_title]', top_content_title_tag='$data[top_content_title_tag]', enable_contact_us='$data[enable_contact_us]', top_content_title_cu='$data[top_content_title_cu]', enable_about_us='$data[enable_about_us]', top_content_title_au='$data[top_content_title_au]', contact_us_email='$data[contact_us_email]', enable_top_content_title_gals='$data[enable_top_content_title_gals]', top_content_title_gals='$data[top_content_title_gals]' , enable_title_category='$data[enable_title_category]' WHERE entry_id='1'");

		if ($data['enable_title_category'] == 1){

			// Update query
			$maindb->Update("UPDATE cb_categories SET title_text='$data[top_title_category]' WHERE entry_id='$data[text_orientation]' AND cam_site='$data[side_id]'");
		}

		return true;
	}

	/////////////////////////////////////
	//                                 //
	//        (5) Theme Text [1]       //
	//                                 //
	/////////////////////////////////////

	else if ($type == 'theme_text_index') {

		global $maindb;

		$data['display_header_text'] = sanitize($data['display_header_text']);
		$data['index_header_text'] = sanitize_soft($data['index_header_text']);
		$data['enable_header_text_category'] = sanitize($data['enable_header_text_category']);
		$data['header_text_category'] = sanitize_soft($data['header_text_category']);
		$data['display_footer_text'] = sanitize($data['display_footer_text']);
		$data['index_footer_text'] = sanitize_soft($data['index_footer_text']);
		$data['enable_footer_text_category'] = sanitize($data['enable_footer_text_category']);
		$data['footer_text_category'] = sanitize_soft($data['footer_text_category']);
		$data['side_id'] = sanitize($data['side_id']);
		$data['text_orientation_1'] = sanitize($data['text_orientation_1']);
		$data['text_orientation_2'] = sanitize($data['text_orientation_2']);

		// Update query
		$maindb->Update("UPDATE cb_theme SET display_header_text='$data[display_header_text]', index_header_text='$data[index_header_text]', enable_header_text_category='$data[enable_header_text_category]', display_footer_text='$data[display_footer_text]', index_footer_text='$data[index_footer_text]', enable_footer_text_category='$data[enable_footer_text_category]' WHERE entry_id='1'");

		if ($data['enable_header_text_category'] == 1){

			// Update query
			$maindb->Update("UPDATE cb_categories SET header_text='$data[header_text_category]' WHERE entry_id='$data[text_orientation_1]' AND cam_site='$data[side_id]'");
		}

		if ($data['enable_footer_text_category'] == 1){

			// Update query
			$maindb->Update("UPDATE cb_categories SET footer_text='$data[footer_text_category]' WHERE entry_id='$data[text_orientation_2]' AND cam_site='$data[side_id]'");
		}

		return true;
	}

	/////////////////////////////////////
	//                                 //
	//        (5) Theme Text [2]       //
	//                                 //
	/////////////////////////////////////

	else if ($type == 'theme_text_other') {

		global $maindb;
		$data['display_gallery_text'] = sanitize($data['display_gallery_text']);
		$data['gallery_text'] = sanitize_soft($data['gallery_text']);
		$data['display_header_text_tags'] = sanitize($data['display_header_text_tags']);
		$data['tags_header_text'] = sanitize_soft($data['tags_header_text']);
		$data['display_footer_text_tags'] = sanitize($data['display_footer_text_tags']);
		$data['tags_footer_text'] = sanitize_soft($data['tags_footer_text']);
		$data['display_header_text_tag'] = sanitize($data['display_header_text_tag']);
		$data['tag_header_text'] = sanitize_soft($data['tag_header_text']);
		$data['display_footer_text_tag'] = sanitize($data['display_footer_text_tag']);
		$data['tag_footer_text'] = sanitize_soft($data['tag_footer_text']);
		$data['contact_us_text'] = sanitize_soft($data['contact_us_text']);
		$data['about_us_text'] = sanitize_soft($data['about_us_text']);
		$data['footer_warning_text'] = sanitize_soft($data['footer_warning_text']);

		// Update query
		$maindb->Update("UPDATE cb_theme SET display_gallery_text='$data[display_gallery_text]', gallery_text='$data[gallery_text]', display_header_text_tags='$data[display_header_text_tags]', tags_header_text='$data[tags_header_text]', display_footer_text_tags='$data[display_footer_text_tags]', tags_footer_text='$data[tags_footer_text]', display_header_text_tag='$data[display_header_text_tag]', tag_header_text='$data[tag_header_text]', display_footer_text_tag='$data[display_footer_text_tag]', tag_footer_text='$data[tag_footer_text]', contact_us_text='$data[contact_us_text]', about_us_text='$data[about_us_text]', footer_warning_text='$data[footer_warning_text]' WHERE entry_id='1'");

		return true;
	}

	/////////////////////////////////////
	//                                 //
	//           (6) Options           //
	//                                 //
	/////////////////////////////////////

	else if ($type == 'theme_options') {

		global $maindb;

		$data['infinite_by_button'] = sanitize($data['infinite_by_button']);
		$data['social_sidebar'] = sanitize($data['social_sidebar']);
		$data['hide_categories'] = sanitize($data['hide_categories']);
		$data['enable_adblock'] = sanitize($data['enable_adblock']);

		// Update query
		$maindb->Update("UPDATE cb_theme SET infinite_by_button='$data[infinite_by_button]', social_sidebar='$data[social_sidebar]', hide_categories='$data[hide_categories]' WHERE entry_id='1'");

		// Update query
		$maindb->Update("UPDATE cb_template_settings SET enable_adblock='$data[enable_adblock]' WHERE entry_id='1'");

		return true;
	}

	/////////////////////////////////////
	//                                 //
	//          (8) SEO Settings       //
	//                                 //
	/////////////////////////////////////

	else if ($type == 'seo_settings') {

		$errormessage = array();
		$errflag = false;

		// Validate no_index
		if (!is_numeric($data['no_index'])) {
			global $errormessage;
			$errormessage[] = 'Choose if no index.';
			$errflag = true;
		}

		// Validate seo_sep
		if (empty($data['seo_sep'])) {
			global $errormessage;
			$errormessage[] = 'Choose meta title separator.';
			$errflag = true;
		}

		// Validate robots_index_category_page
		if (!is_numeric($data['robots_index_category_page'])) {
			global $errormessage;
			$errormessage[] = 'Choose if Categories - Meta Robots Index.';
			$errflag = true;
		}

		// Validate robots_follow_category_page
		if (!is_numeric($data['robots_follow_category_page'])) {
			global $errormessage;
			$errormessage[] = 'Choose if Categories - Meta Robots Follow.';
			$errflag = true;
		}

		// Validate robots_index_pagination
		if (!is_numeric($data['robots_index_pagination'])) {
			global $errormessage;
			$errormessage[] = 'Choose if Pagination - Meta Robots Index.';
			$errflag = true;
		}

		// Validate robots_follow_pagination
		if (!is_numeric($data['robots_follow_pagination'])) {
			global $errormessage;
			$errormessage[] = 'Choose if Pagination - Meta Robots Follow.';
			$errflag = true;
		}

		// Validate robots_index_tags
		if (!is_numeric($data['robots_index_tags'])) {
			global $errormessage;
			$errormessage[] = 'Choose if Tags - Meta Robots Index.';
			$errflag = true;
		}

		// Validate robots_follow_tags
		if (!is_numeric($data['robots_follow_tags'])) {
			global $errormessage;
			$errormessage[] = 'Choose if Tags - Meta Robots Follow.';
			$errflag = true;
		}

		// Validate robots_index_tag_page
		if (!is_numeric($data['robots_index_tag_page'])) {
			global $errormessage;
			$errormessage[] = 'Choose if Tag Page - Meta Robots Index.';
			$errflag = true;
		}

		// Validate robots_follow_tag_page
		if (!is_numeric($data['robots_follow_tag_page'])) {
			global $errormessage;
			$errormessage[] = 'Choose if Tag Page - Meta Robots Follow.';
			$errflag = true;
		}

		// Validate no_follow_footer_links
		if (!is_numeric($data['no_follow_footer_links'])) {
			global $errormessage;
			$errormessage[] = 'Choose if Footer Links.';
			$errflag = true;
		}

		// Validate no_follow_aff_links
		if (!is_numeric($data['no_follow_aff_links'])) {
			global $errormessage;
			$errormessage[] = 'Choose if Affiliate Links in Galleries.';
			$errflag = true;
		}

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		$data['no_index'] = sanitize($data['no_index']);
		$data['seo_sep'] = sanitize($data['seo_sep']);
		$data['robots_index_tags'] = sanitize($data['robots_index_tags']);
		$data['robots_follow_tags'] = sanitize($data['robots_follow_tags']);
		$data['robots_index_tag_page'] = sanitize($data['robots_index_tag_page']);
		$data['robots_follow_tag_page'] = sanitize($data['robots_follow_tag_page']);
		$data['robots_index_pagination'] = sanitize($data['robots_index_pagination']);
		$data['robots_follow_pagination'] = sanitize($data['robots_follow_pagination']);
		$data['robots_index_category_page'] = sanitize($data['robots_index_category_page']);
		$data['robots_follow_category_page'] = sanitize($data['robots_follow_category_page']);
		$data['no_follow_footer_links'] = sanitize($data['no_follow_footer_links']);
		$data['no_follow_aff_links'] = sanitize($data['no_follow_aff_links']);

		global $maindb;

		// Update query
		$maindb->Update("UPDATE cb_theme SET no_index='$data[no_index]', seo_sep='$data[seo_sep]', robots_index_tags='$data[robots_index_tags]', robots_follow_tags='$data[robots_follow_tags]', robots_index_tag_page='$data[robots_index_tag_page]', robots_follow_tag_page='$data[robots_follow_tag_page]', robots_index_pagination='$data[robots_index_pagination]', robots_follow_pagination='$data[robots_follow_pagination]', robots_index_category_page='$data[robots_index_category_page]', robots_follow_category_page='$data[robots_follow_category_page]', no_follow_footer_links='$data[no_follow_footer_links]', no_follow_aff_links='$data[no_follow_aff_links]' WHERE entry_id='1'");

		return true;
	}

	/////////////////////////////////////
	//                                 //
	//          (9) SEO Title          //
	//                                 //
	/////////////////////////////////////

	else if ($type == 'seo_title') {

		$errormessage = array();
		$errflag = false;

		// Validate site_title
		if (empty($data['site_title'])) {
			global $errormessage;
			$errormessage[] = 'Enter site title.';
			$errflag = true;
		}

		// Validate site_title_syntax
		if (empty($data['site_title_syntax'])) {
			global $errormessage;
			$errormessage[] = 'Enter Index - Meta Title Syntax.';
			$errflag = true;
		}

		// Validate gallery_title_syntax
		if (empty($data['gallery_title_syntax'])) {
			global $errormessage;
			$errormessage[] = 'Enter Gallery - Meta Title Syntax.';
			$errflag = true;
		}

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		$data['site_title'] = sanitize($data['site_title']);
		$data['site_description'] = sanitize($data['site_description']);
		$data['site_title_syntax'] = sanitize($data['site_title_syntax']);
		$data['enable_category_meta_title'] = sanitize($data['enable_category_meta_title']);
		$data['meta_title_category'] = sanitize($data['meta_title_category']);
		$data['gallery_title_syntax'] = sanitize($data['gallery_title_syntax']);
		$data['tags_title'] = sanitize($data['tags_title']);
		$data['tag_title_syntax'] = sanitize($data['tag_title_syntax']);
		$data['contact_us_title'] = sanitize($data['contact_us_title']);
		$data['about_us_title'] = sanitize($data['about_us_title']);
		$data['side_id'] = sanitize($data['side_id']);
		$data['meta_keywords'] = sanitize($data['meta_keywords']);

		global $maindb;

		if ($data['enable_category_meta_title'] == 1){

			// Update query
			$maindb->Update("UPDATE cb_categories SET meta_title='$data[meta_title_category]' WHERE entry_id='$data[text_orientation]' AND cam_site='$data[side_id]'");
		}

		// Update query
		$maindb->Update("UPDATE cb_theme SET site_title='$data[site_title]', site_description='$data[site_description]', site_title_syntax='$data[site_title_syntax]', enable_category_meta_title='$data[enable_category_meta_title]', gallery_title_syntax='$data[gallery_title_syntax]', tags_title='$data[tags_title]', tag_title_syntax='$data[tag_title_syntax]', contact_us_title='$data[contact_us_title]', about_us_title='$data[about_us_title]', meta_keywords='$data[meta_keywords]' WHERE entry_id='1'");

		return true;
	}

	/////////////////////////////////////
	//                                 //
	//         (10) SEO Desc           //
	//                                 //
	/////////////////////////////////////

	else if ($type == 'seo_description') {

		$data['meta_description_index'] = sanitize($data['meta_description_index']);
		$data['enable_category_meta_desc'] = sanitize($data['enable_category_meta_desc']);
		$data['meta_desc_category'] = sanitize($data['meta_desc_category']);
		$data['meta_desc_tags'] = sanitize($data['meta_desc_tags']);
		$data['meta_desc_tag'] = sanitize($data['meta_desc_tag']);
		$data['meta_desc_contact_us'] = sanitize($data['meta_desc_contact_us']);
		$data['meta_desc_about_us'] = sanitize($data['meta_desc_about_us']);
		$data['meta_description_galleries'] = sanitize($data['meta_description_galleries']);
		$data['side_id'] = sanitize($data['side_id']);

		global $maindb;

		if ($data['enable_category_meta_desc'] == 1){

			// Update query
			$maindb->Update("UPDATE cb_categories SET meta_desc='$data[meta_desc_category]' WHERE entry_id='$data[text_orientation]' AND cam_site='$data[side_id]'");
		}

		// Update query
		$maindb->Update("UPDATE cb_theme SET meta_description_index='$data[meta_description_index]', enable_category_meta_desc='$data[enable_category_meta_desc]', meta_desc_tags='$data[meta_desc_tags]', meta_desc_tag='$data[meta_desc_tag]', meta_desc_contact_us='$data[meta_desc_contact_us]', meta_desc_about_us='$data[meta_desc_about_us]', meta_description_galleries='$data[meta_description_galleries]' WHERE entry_id='1'");

		return true;
	}

	/////////////////////////////////////
	//                                 //
	//         (11) Site Map           //
	//                                 //
	/////////////////////////////////////

	else if ($type == 'site_map') {

		$errormessage = array();
		$errflag = false;

		// Validate ping_google
		if (!is_numeric($data['enable_site_map'])) {
			global $errormessage;
			$errormessage[] = 'Choose enable site map.';
			$errflag = true;
		}

		// Validate check_frequency
		if (empty($data['check_frequency'])) {
			global $errormessage;
			$errormessage[] = 'Enter a check frequency.';
			$errflag = true;
		}

		// Validate priority
		if (empty($data['priority'])) {
			global $errormessage;
			$errormessage[] = 'Enter a priority.';
			$errflag = true;
		}

		// Validate max_records
		if (empty($data['max_records'])) {
			global $errormessage;
			$errormessage[] = 'Enter a max records.';
			$errflag = true;
		}

		// Validate ping_google
		if (!is_numeric($data['ping_google'])) {
			global $errormessage;
			$errormessage[] = 'Choose ping google.';
			$errflag = true;
		}

		// Validate ping_frequency
		if (empty($data['ping_frequency'])) {
			global $errormessage;
			$errormessage[] = 'Enter a ping frequency.';
			$errflag = true;
		}

		$data['enable_site_map'] = sanitize($data['enable_site_map']);
		$data['check_frequency'] = sanitize($data['check_frequency']);
		$data['priority'] = sanitize($data['priority']);
		$data['max_records'] = sanitize($data['max_records']);
		$data['ping_google'] = sanitize($data['ping_google']);
		$data['ping_frequency'] = sanitize($data['ping_frequency']);

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		global $maindb;

		// Update query
		$maindb->Update("UPDATE cb_script_settings SET enable_site_map='$data[enable_site_map]', check_frequency='$data[check_frequency]', priority='$data[priority]', max_records='$data[max_records]', ping_google='$data[ping_google]', ping_frequency='$data[ping_frequency]' WHERE entry_id='1'");
		$maindb->Update("UPDATE cb_theme SET enable_site_map='$data[enable_site_map]' WHERE entry_id='1'");

		return true;
	}

	/////////////////////////////////////
	//                                 //
	//        (12) Header Links        //
	//                                 //
	/////////////////////////////////////

	else if ($type == 'header_links') {

		$errormessage = array();
		$errflag = false;

		if (!is_numeric($data['enable_header_links'])) {
			global $errormessage;
			$errormessage[] = "Please choose if you wish to display the header links.";
			$errflag = true;
		}

		// If there are input validation errors; return false
		if($errflag) {
			global $errormessage;
			global $editdata;
			$editdata = $data;
			return false;
		}

		$data['enable_header_links'] = sanitize($data['enable_header_links']);
		$data['header_link_anchor_1'] = sanitize($data['header_link_anchor_1']);
		$data['header_link_url_1'] = sanitize($data['header_link_url_1']);
		$data['header_link_anchor_2'] = sanitize($data['header_link_anchor_2']);
		$data['header_link_url_2'] = sanitize($data['header_link_url_2']);
		$data['header_link_anchor_3'] = sanitize($data['header_link_anchor_3']);
		$data['header_link_url_3'] = sanitize($data['header_link_url_3']);
		$data['header_link_anchor_4'] = sanitize($data['header_link_anchor_4']);
		$data['header_link_url_4'] = sanitize($data['header_link_url_4']);
		$data['header_link_anchor_5'] = sanitize($data['header_link_anchor_5']);
		$data['header_link_url_5'] = sanitize($data['header_link_url_5']);
		$data['header_link_anchor_6'] = sanitize($data['header_link_anchor_6']);
		$data['header_link_url_6'] = sanitize($data['header_link_url_6']);

		global $maindb;

		// Update query
		$maindb->Update("UPDATE cb_theme SET enable_header_links='$data[enable_header_links]', header_link_anchor_1='$data[header_link_anchor_1]', header_link_url_1='$data[header_link_url_1]', header_link_anchor_2='$data[header_link_anchor_2]', header_link_url_2='$data[header_link_url_2]', header_link_anchor_3='$data[header_link_anchor_3]', header_link_url_3='$data[header_link_url_3]', header_link_anchor_4='$data[header_link_anchor_4]', header_link_url_4='$data[header_link_url_4]', header_link_anchor_5='$data[header_link_anchor_5]', header_link_url_5='$data[header_link_url_5]', header_link_anchor_6='$data[header_link_anchor_6]', header_link_url_6='$data[header_link_url_6]' WHERE entry_id='1'");

		return true;
	}

	/////////////////////////////////////
	//                                 //
	//        (13) Tag Page            //
	//                                 //
	/////////////////////////////////////

	else if ($type == 'tag_page') {

		$data['enable_tag_page'] = sanitize($data['enable_tag_page']);

		global $maindb;

		// Update query
		$maindb->Update("UPDATE cb_theme SET enable_tag_page='$data[enable_tag_page]' WHERE entry_id='1'");
		$maindb->Update("UPDATE cb_template_settings SET enable_tag_page='$data[enable_tag_page]' WHERE entry_id='1'");
		$maindb->Update("UPDATE cb_script_settings SET enable_tag_page='$data[enable_tag_page]' WHERE entry_id='1'");

		return true;
	}

	/////////////////////////////////////
	//                                 //
	//        (14) Shortcodes          //
	//                                 //
	/////////////////////////////////////

	else if ($type == 'add_shortcodes') {

		global $maindb;

		if ( function_exists( 'mysqli_connect' ) ) {

			$data['shortcode'] = mysqli_real_escape_string($maindb, $data['shortcode']);
		}
		else {

			$data['shortcode'] = mysql_real_escape_string($data['shortcode'], $maindb);
		}

		// Update query
		$maindb->Update("UPDATE cb_script_settings SET shortcode='$data[shortcode]' WHERE entry_id='1'");

		return true;
	}
}

?>