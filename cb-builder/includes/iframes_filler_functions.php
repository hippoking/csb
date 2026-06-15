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

function cb_build_gallery_iframe_filler($script_detail, $use_bck_files, $category, $cam_site)
{
	// Set cam site
	switch($cam_site){

	// Chaturbate
	case '1':
		$data = cb_build_gallery_iframe_filler_cb($script_detail, $use_bck_files, $category);
		break;

	// Bongacams
	case '2':
		$data = cb_build_gallery_iframe_filler_bc($script_detail, $use_bck_files, $category);
		break;

	// LiveJasmin
	case '3':
	case '10':
	case '11':
	case '12':
	case '13':
		$data = cb_build_gallery_iframe_filler_lj($script_detail, $use_bck_files, $category, $cam_site);
		break;

	// Imlive
	case '4':
		$data = cb_build_gallery_iframe_filler_il($script_detail, $use_bck_files, $category);
		break;

	// Streamate
	case '5':
		$data = cb_build_gallery_iframe_filler_sm($script_detail, $use_bck_files, $category, $cam_site);
		break;

	// Streamen
	case '8':
		$data = cb_build_gallery_iframe_filler_stme($script_detail, $use_bck_files, $category, $cam_site);
		break;

	// TSmate
	case '9':
		$data = cb_build_gallery_iframe_filler_tsme($script_detail, $use_bck_files, $category, $cam_site);
		break;

	// Xlovecam
	case '7':
		$data = cb_build_gallery_iframe_filler_xc($script_detail, $use_bck_files, $category);
		break;

	// Camsoda
	case '14':
		$data = cb_build_gallery_iframe_filler_xc($script_detail, $use_bck_files, $category);
		break;

	// Stripchat
	case '15':
		$data = cb_build_gallery_iframe_filler_xc($script_detail, $use_bck_files, $category);
		break;
	}

	return $data;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_gallery_iframe_filler_cb($script_detail, $use_bck_files, $category)
{
	// Set affiliate data
	$program_type = $script_detail['program_type'];

	// Select random model
	$rand_model = cb_select_random_filler_model_cb($script_detail, $use_bck_files, $category);

	// Set program
	switch($program_type){
	case '1':
		$model_iframe = $rand_model['iframe_embed'];
		break;

	case '2':
		$model_iframe = $rand_model['iframe_embed_revshare'];
		break;

	default:
		$model_iframe = $rand_model['iframe_embed_revshare'];
		break;
	}

	if ($script_detail['select_aggregator'] == 1) {
		$model_iframe = str_replace('http://chaturbate.com/', $script_detail['white_label_url'], $model_iframe);
		$model_iframe = str_replace('https://chaturbate.com/', $script_detail['white_label_url'], $model_iframe);
	}

	global $settings_detail;

	if ($settings_detail['cb_which_iframe'] == 2) {
		$model_iframe = str_replace('bgcolor=white', 'bgcolor=transparent&disable_sound=1&embed_video_only=1&target=_parent', $model_iframe);
	}

	if (!empty($settings_detail['iframe_tracking_code'])) {
		$model_iframe = str_replace('track=embed', 'track=' . $settings_detail['iframe_tracking_code'], $model_iframe);
	}

	// Responsive iframes
	$model_iframe = str_replace('bgcolor=white', 'bgcolor=transparent', $model_iframe);
	$model_iframe = str_replace("height=528 width=850 style='border: none;'", 'id="cb_iframe"', $model_iframe);
	$model_iframe = str_replace('height=528 width=850 style="border: none;"', 'id="cb_iframe"', $model_iframe);

	if ($settings_detail['cb_which_iframe'] == 2) {
		$model_iframe = str_replace(' id="cb_iframe"', ' scrolling="no" id="cb_iframe"', $model_iframe);
	}

	return $model_iframe;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_gallery_iframe_filler_bc($script_detail, $use_bck_files, $category)
{
	// Set affiliate data
	$program_type = 1;

	// Select random model
	$rand_model = cb_select_random_filler_model_bc($script_detail, $use_bck_files, $category);

	global $maindb;

	// [1] -  Select models details
	$cntres = $maindb->Query("SELECT model_bio_iframe_embed FROM cb_aggregator_content WHERE model_name='$rand_model[username]'");
	$model_detail = $maindb->NextRow($cntres);
	$model_bio_iframe_embed = $model_detail['model_bio_iframe_embed'];
       $model_iframe = '<iframe src="' . $model_bio_iframe_embed . '" width="100%" height="' . BC_IFRAME_HEIGHT . '" style="border: none;"></iframe>';

	if ($script_detail['select_aggregator'] == 1) {

		$model_iframe = str_replace('http://bongacams.com/', $script_detail['white_label_url'], $model_iframe);
		$model_iframe = str_replace('https://bongacams.com/', $script_detail['white_label_url'], $model_iframe);

		if (strpos($script_detail['white_label_url'], 'http://www.')!==false){
			$just_domain = str_replace('http://www.', '', $script_detail['white_label_url']);
			$just_domain = str_replace('/', '', $just_domain);
		}
		else if (strpos($script_detail['white_label_url'], 'https://www.')!==false){
			$just_domain = str_replace('https://www.', '', $script_detail['white_label_url']);
			$just_domain = str_replace('/', '', $just_domain);
		}
		else if (strpos($script_detail['white_label_url'], 'http://')!==false){
			$just_domain = str_replace('http://', '', $script_detail['white_label_url']);
			$just_domain = str_replace('/', '', $just_domain);
		}
		else if (strpos($script_detail['white_label_url'], 'https://')!==false){
			$just_domain = str_replace('https://', '', $script_detail['white_label_url']);
			$just_domain = str_replace('/', '', $just_domain);
		}

		$model_iframe = str_replace('bongacams.com', $just_domain, $model_iframe);
	}

	// Use HTTPS
	if ($script_detail['use_https'] == 1) {
		$model_iframe = str_replace('http:', 'https:', $model_iframe);
	}

	return $model_iframe;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_gallery_iframe_filler_lj($script_detail, $use_bck_files, $category, $cam_site)
{
	// Set affiliate data
	$program_type = $script_detail['program_type'];
	$use_https = $script_detail['use_https'];
	$affiliate_url = $script_detail['affiliate_url'];

	// Select random model
	$rand_model = cb_select_random_filler_model_lj($script_detail, $use_bck_files, $category, $cam_site);

	// Program
	switch($program_type){

	case '1':
		$program = 'pps';
		break;

	case '2':
		$program = 'revs';
		break;

	default:
		$program = 'revs';
		break;
	}

	// Clean categories
	$category = str_replace('hot-flirt', 'hot_flirt', $category);
	$category = str_replace('soul-mate', 'soul_mate', $category);
	$category = str_replace('mature-woman', 'mature', $category);
	$category = str_replace('boy-for-girl', 'boy', $category);
	$category = str_replace('transgendered', 'transgender', $category);

	// Site
	switch($cam_site){
	case '3':
		$site = 'jasmin';
		break;
	case '10':
		$site = 'cmb';
		break;
	case '11':
		$site = 'myt';
		break;
	case '12':
		$site = 'mtc';
		break;
	case '13':
		$site = 'las';
		break;
	}

	// Iframe
	$model_iframe = '//pto.awecr.com/live_feeds/script_basic_livefeed.php?performerId=' . $rand_model['username'] . '&performerList=&forcedPerformer=1&width=&height=&chatMode=always&bgColor=&site=' . $site . '&cobrandId=&psId=' . $affiliate_url . '&psTool=202_1&psProgram=' . $program . '&campaignId=&category=' . $rand_model['category'] . '&muted=0&subAffId={SUBAFFID}';

	return $model_iframe;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_gallery_iframe_filler_sm($script_detail, $use_bck_files, $category, $cam_site)
{
	// Set affiliate data
	$program_type = $script_detail['program_type'];
	$use_https = $script_detail['use_https'];
	$affiliate_url = $script_detail['affiliate_url'];

	// Select random model
	$rand_model = cb_select_random_filler_model_sm($script_detail, $use_bck_files, $category, $cam_site);

	switch($script_detail['select_aggregator']){

	case '1':
       	$model_iframe = '<iframe width="' . SM_IFRAME_WIDTH . '" scrolling="no" height="' . SM_IFRAME_HEIGHT . '" frameborder="0" src="' . $script_detail['white_label_url'] . 'cam/' . $rand_model['username'] . '/?lp=iframe&AFNO=' . $script_detail['affiliate_url'] . '&UHNSMTY=303"></iframe>';
		break;

	default:
       	$model_iframe = '<iframe width="' . SM_IFRAME_WIDTH . '" scrolling="no" height="' . SM_IFRAME_HEIGHT . '" frameborder="0" src="http://tsmate.com/cam/' . $rand_model['username'] . '/?lp=iframe&AFNO=' . $script_detail['affiliate_url'] . '&UHNSMTY=303"></iframe>';
		break;
	}

	// If white label
	if ($script_detail['select_aggregator'] == 1) {
		$model_iframe = str_replace('http://tsmate.com/', $script_detail['white_label_url'], $model_iframe);
	}

	// Use HTTPS
	if ($script_detail['use_https'] == 1) {
		$model_iframe = str_replace('http:', 'https:', $model_iframe);
	}

	return $model_iframe;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_gallery_iframe_filler_stme($script_detail, $use_bck_files, $category, $cam_site)
{
	// Set affiliate data
	$program_type = $script_detail['program_type'];
	$use_https = $script_detail['use_https'];
	$affiliate_url = $script_detail['affiliate_url'];

	// Select random model
	$rand_model = cb_select_random_filler_model_sm($script_detail, $use_bck_files, $category, $cam_site);

	switch($script_detail['select_aggregator']){

	case '1':
       	$model_iframe = '<iframe width="' . SM_IFRAME_WIDTH . '" scrolling="no" height="' . SM_IFRAME_HEIGHT . '" frameborder="0" src="' . $script_detail['white_label_url'] . 'cam/' . $rand_model['username'] . '/?lp=iframe&AFNO=' . $script_detail['affiliate_url'] . '&UHNSMTY=303"></iframe>';
		break;

	default:
       	$model_iframe = '<iframe width="' . SM_IFRAME_WIDTH . '" scrolling="no" height="' . SM_IFRAME_HEIGHT . '" frameborder="0" src="http://streamen.com/cam/' . $rand_model['username'] . '/?lp=iframe&AFNO=' . $script_detail['affiliate_url'] . '&UHNSMTY=303"></iframe>';
		break;
	}

	// If white label
	if ($script_detail['select_aggregator'] == 1) {
		$model_iframe = str_replace('http://streamen.com/', $script_detail['white_label_url'], $model_iframe);
	}

	// Use HTTPS
	if ($script_detail['use_https'] == 1) {
		$model_iframe = str_replace('http:', 'https:', $model_iframe);
	}

	return $model_iframe;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_gallery_iframe_filler_tsme($script_detail, $use_bck_files, $category, $cam_site)
{
	// Set affiliate data
	$program_type = $script_detail['program_type'];
	$use_https = $script_detail['use_https'];
	$affiliate_url = $script_detail['affiliate_url'];

	// Select random model
	$rand_model = cb_select_random_filler_model_sm($script_detail, $use_bck_files, $category, $cam_site);

	switch($script_detail['select_aggregator']){

	case '1':
       	$model_iframe = '<iframe width="' . SM_IFRAME_WIDTH . '" scrolling="no" height="' . SM_IFRAME_HEIGHT . '" frameborder="0" src="' . $script_detail['white_label_url'] . 'cam/' . $rand_model['username'] . '/?lp=iframe&AFNO=' . $script_detail['affiliate_url'] . '&UHNSMTY=303"></iframe>';
		break;

	default:
       	$model_iframe = '<iframe width="' . SM_IFRAME_WIDTH . '" scrolling="no" height="' . SM_IFRAME_HEIGHT . '" frameborder="0" src="http://tsmate.com/cam/' . $rand_model['username'] . '/?lp=iframe&AFNO=' . $script_detail['affiliate_url'] . '&UHNSMTY=303"></iframe>';
		break;
	}

	// If white label
	if ($script_detail['select_aggregator'] == 1) {
		$model_iframe = str_replace('http://tsmate.com/', $script_detail['white_label_url'], $model_iframe);
	}

	// Use HTTPS
	if ($script_detail['use_https'] == 1) {
		$model_iframe = str_replace('http:', 'https:', $model_iframe);
	}

	return $model_iframe;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_gallery_iframe_filler_il($script_detail, $use_bck_files, $category)
{
	// Set affiliate data
	$program_type = $script_detail['program_type'];
	$use_https = $script_detail['use_https'];
	$affiliate_url = $script_detail['affiliate_url'];

	// Select random model
	$rand_model = cb_select_random_filler_model_il($script_detail, $use_bck_files, $category);

	// iframe
       $model_iframe = '<iframe src="//pcash.imlive.com/releasese/activepage6264.asp?nick=' . $rand_model['username'] . '&WID=' . $affiliate_url . '&LinkID=' . $program_type . '&QueryID=138&promocode=NOCAMPAIGN&bhid=' . $rand_model['BHID'] . '" scrolling="No" marginwidth="0" marginheight="0" align="MIDDLE" width="100%" height="' . IL_IFRAME_HEIGHT . '" frameborder="No" allowtransparency="true"></iframe>';

	// Use HTTPS
	if ($use_https == 1) {
		$model_iframe = str_replace('pcash.imlive.com/releasese/activepage6264.asp', 'pc180101.com/releasese/activepage6264.asp', $model_iframe);
	}

	return $model_iframe;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_gallery_iframe_filler_xc($script_detail, $use_bck_files, $category)
{
	// Set affiliate data
	$program_type = $script_detail['program_type'];
	$use_https = $script_detail['use_https'];
	$affiliate_url = $script_detail['affiliate_url'];

	// Select random model
	$rand_model = cb_select_random_filler_model_xc($script_detail, $use_bck_files, $category);

	// iframe
      	$model_iframe = '<iframe src="https://www.xlovecam.com/prm/livechat/?id_affilie=' . $affiliate_url . '&cf=ffffff&cc=990000&ct=000000&ca=ff3300&full=1&chat_align=right&vol=100&width=320&psm=' . $rand_model['username'] . '" frameborder="0" scrolling="no" name="xlove" id="xlove" style="overflow: hidden;" width="' . XC_IFRAME_WIDTH . '" height="' . XC_IFRAME_HEIGHT . '"></iframe>';
	
	return $model_iframe;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_gallery_iframe_filler_cs($script_detail, $use_bck_files, $category)
{
	// Set affiliate data
	$program_type = $script_detail['program_type'];
	$use_https = $script_detail['use_https'];
	$affiliate_url = $script_detail['affiliate_url'];

	// Select random model
	$rand_model = cb_select_random_filler_model_cs($script_detail, $use_bck_files, $category);

	switch($program_type){

	// PPS
	case '1':
		$model_iframe = str_replace('&type=revs&', '&type=pps&', $rand_model['iframe_embed_revshare']);
		break;

	// REVS
	case '2':
		$model_iframe = $rand_model['iframe_embed_revshare'];
		break;

	// PPL
	case '3':
		$model_iframe = str_replace('&type=revs&', '&type=pov&', $rand_model['iframe_embed_revshare']);
		break;

	default:
		$model_iframe = $rand_model['iframe_embed_revshare'];
		break;
	}

	// iframe
	$iframe = '<iframe src="' . $model_iframe . '" style="border: none;" width="100%" height="750"></iframe>';

	return $iframe;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_gallery_iframe_filler_sc($script_detail, $use_bck_files, $category)
{
	// Set affiliate data
	$program_type = $script_detail['program_type'];
	$use_https = $script_detail['use_https'];
	$affiliate_url = $script_detail['affiliate_url'];

	// Select random model
	$rand_model = cb_select_random_filler_model_sc($script_detail, $use_bck_files, $category);

	$model_iframe = 'https://lite-iframe.stripcdn.com/' . $rand_model['username'] . '?userId=' . $script_detail['affiliate_url'] . '';

	// iframe
	$iframe = '<iframe src="' . $model_iframe . '" style="border: none;" width="100%" height="1050"></iframe>';

	return $iframe;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_select_random_filler_model_cb($script_detail, $use_bck_files, $category)
{
	// If using backup files
	if ($use_bck_files){
	
		// Convert categories
		switch($category) {
		case 'female':
			$model_category = 'f';
			break;

		case 'couple':
			$model_category = 'c';
			break;

		case 'male':
			$model_category = 'm';
			break;

		case 'trans':
			$model_category = 's';
			break;
		}
	}
	else {
		// Convert categories
		switch($script_detail['not_found_category']) {
		case '1':
			$model_category = 'f';
			break;
		case '2':
			$model_category = 'm';
			break;
		case '3':
			$model_category = 'c';
			break;
		case '4':
			$model_category = 's';
			break;
		case '999':
			$model_category = '';
			break;
		}
	}

	$count = 0;
	$model_array = array();

	if (IS_MULTI){
		$online_file = WPBD_PATH . '/data/online_1.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$result = file_get_contents($online_file);

		// Parse XML file
		$xml = simplexml_load_string($result);
		$performers = $xml->resource;

		if (!empty($performers)){
			foreach($performers as $items){
				if(isset($items->gender)){
					if(!empty($model_category) && $items->gender == $model_category && $count < 2500){
						$model_array[] = array('gender' => $items->gender, 'username' => $items->username, 'chat_room_url' => $items->chat_room_url, 'chat_room_url_revshare' => $items->chat_room_url_revshare, 'image_url_360x270' => $items->image_url_360x270, 'iframe_embed' => $items->iframe_embed, 'iframe_embed_revshare' => $items->iframe_embed_revshare);
						$count++;
					}
					else if(empty($model_category) && $count < 2500){
						$model_array[] = array('gender' => $items->gender, 'username' => $items->username, 'chat_room_url' => $items->chat_room_url, 'chat_room_url_revshare' => $items->chat_room_url_revshare, 'image_url_360x270' => $items->image_url_360x270, 'iframe_embed' => $items->iframe_embed, 'iframe_embed_revshare' => $items->iframe_embed_revshare);
						$count++;
					}
				}
			}
		}
	}

	// Select random model
	$rand_keys = array_rand($model_array, 1);
	$rand_model = $model_array[$rand_keys];

	return $rand_model;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_select_random_filler_model_bc($script_detail, $use_bck_files, $category)
{
	// If using backup files
	if ($use_bck_files){
	
		// Convert categories
		switch($category) {
		case 'females':
			$model_category = 'Female';
			break;
		case 'couples':
			$model_category = 'Couple Female + Male';
			break;
		case 'lesbians':
			$model_category = 'Couple Female + Female';
			break;
		case 'transsexual-couples':
			$model_category = 'Couple Trans + Trans';
			break;
		case 'transsexuals':
			$model_category = 'Trans';
			break;
		case 'male-couples':
			$model_category = 'Couple Male + Male';
			break;
		case 'males':
			$model_category = 'Males';
			break;
		}
	}
	else {
		// Convert categories
		switch($script_detail['not_found_category']) {
		case '5':
			$model_category = 'Female';
			break;
		case '6':
			$model_category = 'Couple Female + Female';
			break;
		case '7':
			$model_category = 'Couple Female + Male';
			break;
		case '8':
			$model_category = 'Males';
			break;
		case '9':
			$model_category = 'Couple Male + Male';
			break;
		case '10':
			$model_category = 'Trans';
			break;
		case '11':
			$model_category = 'Couple Trans + Trans';
			break;
		case '999':
			$model_category = '';
			break;
		}
	}

	$count = 0;
	$model_array = array();

	if (IS_MULTI){
		$online_file = WPBD_PATH . '/data/online_2.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	global $script_detail;
	$use_https = $script_detail['use_https'];

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$result = file_get_contents($online_file);

		// Parse XML file
		$xml = simplexml_load_string($result);

		// if HTTPS
		if ($use_https == 1){
			$performers = $xml->model;
		}
		else {
			$performers = $xml->online_models;
		}

		if (!empty($performers)){
			foreach($performers as $items){
				if(isset($items->gender)){
					if(!empty($model_category) && $items->gender == $model_category && $count < 2500){
						$model_array[] = array('gender' => $items->gender, 'username' => $items->username, 'chat_room_url' => $items->chat_room_url, 'chat_room_url_revshare' => $items->chat_room_url_revshare, 'image_url_360x270' => $items->profile_images->thumbnail_image_big, 'iframe_embed' => $items->iframe_embed, 'iframe_embed_revshare' => $items->iframe_embed_revshare);
						$count++;
					}
					else if(empty($model_category) && $count < 2500){
						$model_array[] = array('gender' => $items->gender, 'username' => $items->username, 'chat_room_url' => $items->chat_room_url, 'chat_room_url_revshare' => $items->chat_room_url_revshare, 'image_url_360x270' => $items->profile_images->thumbnail_image_big, 'iframe_embed' => $items->iframe_embed, 'iframe_embed_revshare' => $items->iframe_embed_revshare);
						$count++;
					}
				}
			}
		}
	}

	// Select random model
	$rand_keys = array_rand($model_array, 1);
	$rand_model = $model_array[$rand_keys];

	return $rand_model;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_select_random_filler_model_lj($script_detail, $use_bck_files, $category, $cam_site)
{
	// If using backup files
	if ($use_bck_files){
	
		// Convert categories
		switch($category) {
		case 'girl':
			$model_category = 'girl';
			break;
		case 'hot-flirt':
			$model_category = 'hot flirt';
			break;
		case 'soul-mate':
			$model_category = 'soul mate';
			break;
		case 'lesbian':
			$model_category = 'lesbian';
			break;
		case 'mature-woman':
			$model_category = 'mature';
			break;
		case 'fetish':
			$model_category = 'fetish';
			break;
		case 'couple':
			$model_category = 'couple';
			break;
		case 'boy-for-girl':
			$model_category = 'boy';
			break;
		case 'gay':
			$model_category = 'gay';
			break;
		case 'transgendered':
			$model_category = 'transgender';
			break;
		}
	}
	else {
		// Set cam site
		switch($cam_site) {

		// LiveJasmin
		case '3':

			// Convert categories
			switch($script_detail['not_found_category']) {
			case '70':
				$model_category = 'girl';
				break;
			case '71':
				$model_category = 'hot flirt';
				break;
			case '72':
				$model_category = 'soul mate';
				break;
			case '73':
				$model_category = 'lesbian';
				break;
			case '74':
				$model_category = 'mature';
				break;
			case '75':
				$model_category = 'fetish';
				break;
			case '76':
				$model_category = 'couple';
				break;
			case '77':
				$model_category = 'boy';
				break;
			case '78':
				$model_category = 'gay';
				break;
			case '79':
				$model_category = 'transgender';
				break;
			case '999':
				$model_category = '';
				break;
			}
			break;

		// Cameraboys
		case '10':

			// Convert categories
			switch($script_detail['not_found_category']) {
			case '127':
				$model_category = 'boy';
				break;
			case '128':
				$model_category = 'gay';
				break;
			case '999':
				$model_category = '';
				break;
			}
			break;

		// MyTrannycams
		case '11':

			// Convert categories
			switch($script_detail['not_found_category']) {
			case '129':
				$model_category = 'transgender';
				break;
			case '999':
				$model_category = '';
				break;
			}
			break;

		// Maturescam
		case '12':

			// Convert categories
			switch($script_detail['not_found_category']) {
			case '130':
				$model_category = 'mature';
				break;
			case '999':
				$model_category = '';
				break;
			}
			break;
		}
	}

	$count = 0;
	$model_array = array();

	if (IS_MULTI){
		$online_file = WPBD_PATH . '/data/online_' . $cam_site . '.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$result = file_get_contents($online_file);

		// Parse XML file
		$xml = simplexml_load_string($result);
		$performers = $xml->data->models->model;

		if (!empty($performers)){
			foreach($performers as $items){
				if(isset($items->category) && isset($items->profilePictureUrl->size320x240)){
					if(!empty($model_category) && $items->category == $model_category && $count < 2500){
						$model_array[] = array('category' => $items->category, 'username' => $items->performerId, 'image_url' => $items->profilePictureUrl->size320x240);
						$count++;
					}
					else if(empty($model_category) && $count < 2500){
						$model_array[] = array('category' => $items->category, 'username' => $items->performerId, 'image_url' => $items->profilePictureUrl->size320x240);
						$count++;
					}
				}
			}
		}
	}

	// Select random model
	$rand_keys = array_rand($model_array, 1);
	$rand_model = $model_array[$rand_keys];

	return $rand_model;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_select_random_filler_model_lvsa($script_detail, $use_bck_files, $category)
{
	$cam_site = 13;

	// If using backup files
	if ($use_bck_files){
	
		// Convert categories
		switch($category) {
		case 'girl':
			$model_category = 'girl';
			break;
		case 'hot-flirt':
			$model_category = 'hot flirt';
			break;
		case 'soul-mate':
			$model_category = 'soul mate';
			break;
		case 'lesbian':
			$model_category = 'lesbian';
			break;
		case 'mature-woman':
			$model_category = 'mature';
			break;
		case 'fetish':
			$model_category = 'fetish';
			break;
		case 'couple':
			$model_category = 'couple';
			break;
		case 'boy-for-girl':
			$model_category = 'boy';
			break;
		case 'gay':
			$model_category = 'gay';
			break;
		case 'transgendered':
			$model_category = 'transgender';
			break;
		}
	}
	else {
		// Set cam site
		switch($cam_site) {

		// Livesexasian
		case '13':

			// Convert categories
			switch($script_detail['not_found_category']) {
			case '131':
				$model_category = 'girl';
				break;
			case '132':
				$model_category = 'hot flirt';
				break;
			case '133':
				$model_category = 'soul mate';
				break;
			case '134':
				$model_category = 'lesbian';
				break;
			case '135':
				$model_category = 'mature';
				break;
			case '136':
				$model_category = 'fetish';
				break;
			case '137':
				$model_category = 'couple';
				break;
			case '138':
				$model_category = 'boy';
				break;
			case '139':
				$model_category = 'gay';
				break;
			case '140':
				$model_category = 'transgender';
				break;
			case '999':
				$model_category = '';
				break;
			}
			break;
		}
	}

	$count = 0;
	$model_array = array();

	if (IS_MULTI){
		$online_file = WPBD_PATH . '/data/online_13.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$result = file_get_contents($online_file);

		// Parse XML file
		$xml = simplexml_load_string($result);
		$performers = $xml->data->models->model;

		if (!empty($performers)){
			foreach($performers as $items){
				if(isset($items->category) && isset($items->profilePictureUrl->size320x240) && $items->ethnicity == 'asian'){
					if(!empty($model_category) && $items->category == $model_category && $count < 2500){
						$model_array[] = array('category' => $items->category, 'username' => $items->performerId, 'image_url' => $items->profilePictureUrl->size320x240);
						$count++;
					}
					else if(empty($model_category) && $count < 2500){
						$model_array[] = array('category' => $items->category, 'username' => $items->performerId, 'image_url' => $items->profilePictureUrl->size320x240);
						$count++;
					}
				}
			}
		}
	}

	// Select random model
	$rand_keys = array_rand($model_array, 1);
	$rand_model = $model_array[$rand_keys];

	return $rand_model;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_select_random_filler_model_sm($script_detail, $use_bck_files, $category, $cam_site)
{
	// If category is set
	if (!empty($category)){

		if ($category == 'female' || $category == 'lesbians' || $category == 'tranny' || $category == 'male'){
			$model_category = $category;
		}
		else {
			switch($category){

			case 'lesbian-couples':
				$model_category = 'lesbians';
				break;

			case 'asian-girls':
			case 'anal-sex':
			case 'babes':
			case 'bbw':
			case 'big-tits':
			case 'blonde-girls':
			case 'bondage':
			case 'brunette-girls':
			case 'co-eds':
			case 'straight-couples':
			case 'curvy':
			case 'ebony-girls':
			case 'feet-fetish':
			case 'granny':
			case 'group-sex':
			case 'hairy-girls':
			case 'housewives':
			case 'huge-tits':
			case 'latin-girls':
			case 'leather':
			case 'medium-tits':
			case 'muscle-girls':
			case 'girlfriends':
			case 'petite-girls':
			case 'pornstars':
			case 'pregnant-women':
			case 'redhead-girls':
			case 'shaved':
			case 'small-tits':
			case 'smoking-cigars':
			case 'teen-girls':
			case 'girls-with-toys':
			case 'trimmed':
			case 'white-girls':
				$model_category = 'female';
				break;

			case 'trannys':
			case 'shemales':
				$model_category = 'tranny';
				break;

			case 'alternative':
			case 'anal-guys':
			case 'asian-guys':
			case 'athletic-guys':
			case 'BDSM-guys':
			case 'bears':
			case 'bigcock':
			case 'bi-guys':
			case 'black-guys':
			case 'daddy':
			case 'frat-boys':
			case 'gay':
			case 'gay-couples':
			case 'guy-friends':
			case 'guynextdoor':
			case 'latino':
			case 'mature':
			case 'muscle-men':
			case 'straight-guys':
			case 'uncut':
				$model_category = 'male';
				break;
			}
		}
	}
	else {
		// Set cam site
		switch($cam_site) {

		// Steamate
		case '5':

			// Convert categories
			switch($script_detail['not_found_category']) {

			case '32':
				$model_category = 'lesbians';
				break;

			case '12':
			case '13':
			case '14':
			case '15':
			case '16':
			case '17':
			case '18':
			case '19':
			case '20':
			case '21':
			case '22':
			case '23':
			case '24':
			case '25':
			case '26':
			case '27':
			case '28':
			case '29':
			case '30':
			case '31':
			case '33':
			case '34':
			case '35':
			case '36':
			case '37':
			case '38':
			case '39':
			case '40':
			case '41':
			case '42':
			case '43':
			case '44':
			case '45':
			case '48':
			case '49':
				$model_category = 'female';
				break;

			case '46':
			case '47':
				$model_category = 'tranny';
				break;

			case '50':
			case '51':
			case '52':
			case '53':
			case '54':
			case '55':
			case '56':
			case '57':
			case '58':
			case '59':
			case '60':
			case '61':
			case '62':
			case '63':
			case '64':
			case '65':
			case '66':
			case '67':
			case '68':
			case '69':
				$model_category = 'male';
				break;
			case '999':
				$model_category = '';
				break;
			}
			break;

		// Streamen
		case '8':

			// Convert categories
			switch($script_detail['not_found_category']) {
			case '105':
			case '106':
			case '107':
			case '108':
			case '109':
			case '110':
			case '111':
			case '112':
			case '113':
			case '114':
			case '115':
			case '116':
			case '117':
			case '118':
			case '119':
			case '120':
			case '121':
			case '1222':
			case '123':
			case '124':
				$model_category = 'male';
				break;
			case '999':
				$model_category = 'male';
				break;
			}
			break;

		// TSmate
		case '9':

			// Convert categories
			switch($script_detail['not_found_category']) {
			case '125':
			case '126':
				$model_category = 'tranny';
				break;
			case '999':
				$model_category = 'tranny';
				break;
			}
			break;
		}
	}

	if (IS_MULTI){
		$online_file = WPBD_PATH . '/data/online_' . $cam_site . '.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$model_array = array();
		$count = 0;
		$result = file_get_contents($online_file);

		// Parse XML file
		$xml = simplexml_load_string($result);
		$data = $xml->AvailablePerformers;
		$performers = $data->Performer;

		if (isset($performers['Name'])){
			foreach($performers as $items){

				if ($items['Gender'] == 'f'){
					$model_bio_gender = 'female';
				}
				else if ($items['Gender'] == 'ff'){
					$model_bio_gender = 'lesbians';
				}
				else if ($items['Gender'] == 'shm' || $items['Gender'] == 'tm2f' || $items['Gender'] == 'tf2m'){
					$model_bio_gender = 'tranny';
				}
				else if ($items['Gender'] == 'm'){
					$model_bio_gender = 'male';
				}

				if(isset($items['Name']) && isset($items->Media->Pic->Full['Src'])){

					if(!empty($model_category) && $model_bio_gender == $model_category && $count < 2500){
						$model_array[] = array('category' => $category, 'username' => $items['Name'], 'image_url' => $items->Media->Pic->Full['Src']);
						$count++;
					}
					else if(empty($model_category) && $count < 2500){
						$model_array[] = array('category' => '', 'username' => $items['Name'], 'image_url' => $items->Media->Pic->Full['Src']);
						$count++;
					}

					$count++;
				}
			}
		}
	}

	// Select random model
	$rand_keys = array_rand($model_array, 1);
	$rand_model = $model_array[$rand_keys];

	return $rand_model;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_select_random_filler_model_il($script_detail, $use_bck_files, $category)
{
	// If category is set
	if (!empty($category)){

		if (is_numeric($category)){

			// Set gender
			switch($category) {

			case '1':
				$model_category = 'amateurs';
				break;

			case '2':
				$model_category = 'lesbians';
				break;

			case '3':
				$model_category = 'asians';
				break;

			case '4':
				$model_category = 'black';
				break;

			case '5':
				$model_category = 'fetish';
				break;

			case '6':
				$model_category = 'tranny';
				break;

			case '7':
				$model_category = 'hardcore';
				break;

			case '8':
				$model_category = 'gay';
				break;

			case '9':
				$model_category = 'boobs';
				break;

			case '10':
				$model_category = 'bbw';
				break;

			case '11':
				$model_category = 'milf';
				break;

			case '12':
				$model_category = 'coeds';
				break;

			case '239':
				$model_category = 'indian';
				break;

			case '103':
				$model_category = 'latina';
				break;
			}
		}
		else {
			$model_category = $category;
		}
	}
	else {
		// Convert categories
		switch($script_detail['not_found_category']) {

		case '80':
			$model_category = 'amateurs';
			break;

		case '89':
			$model_category = 'lesbians';
			break;

		case '81':
			$model_category = 'asians';
			break;

		case '83':
			$model_category = 'black';
			break;

		case '85':
			$model_category = 'fetish';
			break;

		case '92':
			$model_category = 'tranny';
			break;

		case '87':
			$model_category = 'hardcore';
			break;

		case '86':
			$model_category = 'gay';
			break;

		case '84':
			$model_category = 'boobs';
			break;

		case '82':
			$model_category = 'bbw';
			break;

		case '90':
			$model_category = 'milf';
			break;

		case '91':
			$model_category = 'coeds';
			break;

		case '93':
			$model_category = 'indian';
			break;

		case '88':
			$model_category = 'latina';
			break;

		case '999':
			$model_category = '';
			break;
		}
	}

	if (IS_MULTI){
		$online_file = WPBD_PATH . '/data/online_4.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$model_array = array();
		$count = 0;
		$result = file_get_contents($online_file);

		// Parse XML file
		$xml = simplexml_load_string($result);
		$performers = $xml->Host;

		if (isset($performers['NickName'])){
			foreach($performers as $items){

				// Set gender
				switch($items['NicheID']) {
				case '1':
					$model_bio_gender = 'amateurs';
					break;

				case '2':
					$model_bio_gender = 'lesbians';
					break;

				case '3':
					$model_bio_gender = 'asians';
					break;

				case '4':
					$model_bio_gender = 'black';
					break;

				case '5':
					$model_bio_gender = 'fetish';
					break;

				case '6':
					$model_bio_gender = 'tranny';
					break;

				case '7':
					$model_bio_gender = 'hardcore';
					break;

				case '8':
					$model_bio_gender = 'gay';
					break;

				case '9':
					$model_bio_gender = 'boobs';
					break;

				case '10':
					$model_bio_gender = 'bbw';
					break;

				case '11':
					$model_bio_gender = 'milf';
					break;

				case '12':
					$model_bio_gender = 'coeds';
					break;

				case '239':
					$model_bio_gender = 'indian';
					break;

				case '103':
					$model_bio_gender = 'latina';
					break;
				}

				if(isset($items['NickName']) && !empty($items['HostPicture'])){

					if(!empty($model_category) && $model_bio_gender == $model_category && $count < 2500){
						$model_array[] = array('BHID' => $items['BHID'], 'username' => $items['NickName'], 'image_url' => $items['HostPicture']);
						$count++;
					}
					else if(empty($model_category) && $count < 2500){
						$model_array[] = array('BHID' => $items['BHID'], 'username' => $items['NickName'], 'image_url' => $items['HostPicture']);
						$count++;
					}

					$count++;
				}
			}
		}
	}

	// Select random model
	$rand_keys = array_rand($model_array, 1);
	$rand_model = $model_array[$rand_keys];

	return $rand_model;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_select_random_filler_model_xc($script_detail, $use_bck_files, $category)
{
	// If using backup files
	if ($use_bck_files){
	
		// Convert categories
		switch($category) {
		case 'boys':
			$model_category = 'Boys';
			break;
		case 'couples':
			$model_category = 'Couples';
			break;
		case 'fetish':
			$model_category = 'Fetish Female';
			break;
		case 'girls':
			$model_category = 'Girls';
			break;
		case 'ladies':
			$model_category = 'Ladies';
			break;
		case 'lesbians':
			$model_category = 'Lesbians';
			break;
		case 'milf':
			$model_category = 'MILF';
			break;
		case 'transexual':
			$model_category = 'Transsexual';
			break;
		case 'threesome':
			$model_category = 'Threesome';
			break;
		}
	}
	else {
		// Convert categories
		switch($script_detail['not_found_category']) {
		case '98':
			$model_category = 'Boys';
			break;
		case '99':
			$model_category = 'Couples';
			break;
		case '100':
			$model_category = 'Fetish Female';
			break;
		case '101':
			$model_category = 'Girls';
			break;
		case '102':
			$model_category = 'Ladies';
			break;
		case '103':
			$model_category = 'Lesbians';
			break;
		case '104':
			$model_category = 'Transsexual';
			break;
		case '999':
			$model_category = '';
			break;
		}
	}

	if (IS_MULTI){
		$online_file = WPBD_PATH . '/data/online_7.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$model_array = array();
		$count = 0;
		$result = file_get_contents($online_file);

		// Parse XML file
		$xml = simplexml_load_string($result);
		$performers = $xml->performer;

		if (!empty($performers)){
			foreach($performers as $items){

				if(isset($items->screenname) && !empty($items->thumblink)){

					if(!empty($model_category) && $items->categorie == $model_category && $count < 2500){
						$model_array[] = array('category' => '', 'username' => $items->screenname, 'image_url' => $items->thumblink);
						$count++;
					}
					else if(empty($model_category) && $count < 2500){
						$model_array[] = array('category' => '', 'username' => $items->screenname, 'image_url' => $items->thumblink);
						$count++;
					}

					$count++;
				}
			}
		}
	}

	// Select random model
	$rand_keys = array_rand($model_array, 1);
	$rand_model = $model_array[$rand_keys];

	return $rand_model;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_select_random_filler_model_cs($script_detail, $use_bck_files, $category)
{
	// If using backup files
	if ($use_bck_files){
	
		// Convert categories
		switch($category) {
		case 'female':
			$model_category = 'f';
			break;

		case 'couple':
			$model_category = 'c';
			break;

		case 'male':
			$model_category = 'm';
			break;

		case 'trans':
			$model_category = 's';
			break;
		}
	}
	else {
		// Convert categories
		switch($script_detail['not_found_category']) {
		case '1':
			$model_category = 'f';
			break;
		case '2':
			$model_category = 'm';
			break;
		case '3':
			$model_category = 'c';
			break;
		case '4':
			$model_category = 's';
			break;
		case '999':
			$model_category = '';
			break;
		}
	}

	$count = 0;
	$model_array = array();
	$datac = array();

	if (IS_MULTI){
		$online_file = WPBD_PATH . '/data/online_14.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$result = file_get_contents($online_file);

		// Parse XML file
		$datac = json_decode($result, true);
		$performers = $datac['results'];

		if (!empty($performers)){
			foreach($performers as $items){
				if(isset($items['gender'])){

					$name_check = null;
					$parts = parse_url($items[link]);
					parse_str($parts['query'], $query);
					$name_check = strtolower($query['model']);

					if(!empty($model_category) && $items['gender'] == $model_category && $count < 2500){
						$model_array[] = array('gender' => $items[gender], 'username' => $name_check, 'chat_room_url' => $items->chat_room_url, 'chat_room_url_revshare' => $items[link], 'image_url_360x270' => $items[thumb], 'iframe_embed' => $items->iframe_embed, 'iframe_embed_revshare' => $items[link_iframe]);
						$count++;
					}
					else if(empty($model_category) && $count < 2500){
						$model_array[] = array('gender' => $items[gender], 'username' => $name_check, 'chat_room_url' => $items->chat_room_url, 'chat_room_url_revshare' => $items[link], 'image_url_360x270' => $items[thumb], 'iframe_embed' => $items->iframe_embed, 'iframe_embed_revshare' => $items[link_iframe]);
						$count++;
					}
				}
			}
		}
	}

	// Select random model
	$rand_keys = array_rand($model_array, 1);
	$rand_model = $model_array[$rand_keys];

	return $rand_model;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_select_random_filler_model_sc($script_detail, $use_bck_files, $category)
{
	$model_category = array();

	// If using backup files
	if ($use_bck_files){
	
		// Convert categories
		switch($category) {
		case 'female':
			$model_category = array('female');
			break;

		case 'couple':
			$model_category = array('maleFemale', 'females');
			break;

		case 'male':
			$model_category = array('male', 'males');
			break;

		case 'trans':
			$model_category = array('tranny', 'trannies', 'maleTranny', 'femaleTranny');
			break;
		}
	}
	else {
		// Convert categories
		switch($script_detail['not_found_category']) {
		case '1':
			$model_category = array('female');
			break;
		case '2':
			$model_category = array('male', 'males');
			break;
		case '3':
			$model_category = array('maleFemale', 'females');
			break;
		case '4':
			$model_category = array('tranny', 'trannies', 'maleTranny', 'femaleTranny');
			break;
		case '999':
			$model_category = '';
			break;
		}
	}

	$count = 0;
	$model_array = array();
	$datac = array();

	if (IS_MULTI){
		$online_file = WPBD_PATH . '/data/online_15.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$result = file_get_contents($online_file);

		// Parse XML file
		$datac = json_decode($result, true);
		$performers = $datac['models'];

		if (!empty($performers)){
			foreach($performers as $items){
				if(isset($items['gender'])){
					if(!empty($model_category) && in_array($items[gender], $model_category) && $count < 2500){
						$model_array[] = array('gender' => $items[gender], 'username' => $items[username], 'chat_room_url' => $items->chat_room_url, 'chat_room_url_revshare' => $items[link], 'image_url_360x270' => $items[thumb], 'iframe_embed' => $items->iframe_embed, 'iframe_embed_revshare' => $items[link_iframe]);
						$count++;
					}
					else if(empty($model_category) && $count < 2500){
						$model_array[] = array('gender' => $items[gender], 'username' => $items[username], 'chat_room_url' => $items->chat_room_url, 'chat_room_url_revshare' => $items[link], 'image_url_360x270' => $items[thumb], 'iframe_embed' => $items->iframe_embed, 'iframe_embed_revshare' => $items[link_iframe]);
						$count++;
					}
				}
			}
		}
	}

	// Select random model
	$rand_keys = array_rand($model_array, 1);
	$rand_model = $model_array[$rand_keys];

	return $rand_model;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_gallery_content_filler($script_detail, $use_bck_files, $category, $cam_site)
{
	// Set cam site
	switch($cam_site){

	// Chaturbate
	case '1':
		$data = cb_build_gallery_content_filler_cb($script_detail, $use_bck_files, $category);
		break;

	// Bongacams
	case '2':
		$data = cb_build_gallery_content_filler_bc($script_detail, $use_bck_files, $category);
		break;

	// LiveJasmin
	case '3':
	case '10':
	case '11':
	case '12':
		$data = cb_build_gallery_content_filler_lj($script_detail, $use_bck_files, $category);
		break;

	// Livesexasian
	case '13':
		$data = cb_build_gallery_content_filler_lvsa($script_detail, $use_bck_files, $category);
		break;

	// Imlive
	case '4':
		$data = cb_build_gallery_content_filler_il($script_detail, $use_bck_files, $category);
		break;

	// Streamate
	case '5':
	case '8':
	case '9':
		$data = cb_build_gallery_content_filler_sm($script_detail, $use_bck_files, $category);
		break;

	// Xlovecam
	case '7':
		$data = cb_build_gallery_content_filler_xc($script_detail, $use_bck_files, $category);
		break;

	// Camsoda
	case '14':
		$data = cb_build_gallery_content_filler_cs($script_detail, $use_bck_files, $category);
		break;

	// Stripchat
	case '15':
		$data = cb_build_gallery_content_filler_sc($script_detail, $use_bck_files, $category);
		break;
	}

	return $data;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_gallery_content_filler_cb($script_detail, $use_bck_files, $category)
{
	// Set affiliate data
	$white_label_url = $script_detail['white_label_url'];
	$select_aggregator = $script_detail['select_aggregator'];
	$tracking_code = $script_detail['tracking_code'];
	$program_type = $script_detail['program_type'];

	// Select random model
	$rand_model = cb_select_random_filler_model_cb($script_detail, $use_bck_files, $category);

	// Set program
	if ($select_aggregator == 1) {
		if (!empty($tracking_code)) {
			$gallery_click_link = $white_label_url . $rand_model['username'] . '/?track=' . $tracking_code;
		}
		else {
			$gallery_click_link = $white_label_url . $rand_model['username'] . '/';
		}
	}
	else if ($select_aggregator == 2) {
		switch($program_type){
		case '1':
			$gallery_click_link = $rand_model['chat_room_url'];
			break;

		case '2':
			$gallery_click_link = $rand_model['chat_room_url_revshare'];
			break;
		}
	}

	// Set random link text
	$random_text = array("Click Here To See More", "Click Here Now To See More", "Click Here To See My Show",
		"Click Here Now To See My Show", "Click Here To Chat With Me", "Click Here Now To Chat With Me",
		"Click Here To See Me Live", "Click Here Now To See Me Live");
	$rand_key = array_rand($random_text, 1);
	$gallery_click_text = $random_text[$rand_key];

	// Build img div
	 echo '<div class="col-md-7" id="bio-blog-image">
                <a href="' . $gallery_click_link . '" target="_blank"><img class="aligncenter size-medium wp-image-16" src="' . $rand_model['image_url_360x270'] . '" alt="' . ucfirst($rand_model['username']) . '" width="300" height="225" /></a>
                <div class="col-md-12" id="main-text-wrap">
                </div>
                <div class="col-md-12" id="main-button-wrap" align="center">
                    <a class="btn-custom-large btn-custom-blue" href="' . $gallery_click_link . '" target="_blank">' . ucwords($gallery_click_text) . '</a>
                </div>
            </div>';

	return true;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_gallery_content_filler_bc($script_detail, $use_bck_files, $category)
{
	// Set affiliate data
	$affiliate_url = cb_build_affiliate_url($script_detail, 'program', '1');
	$white_label_url = $script_detail['white_label_url'];
	$select_aggregator = $script_detail['select_aggregator'];
	$program_type = 1;

	// Select random model
	$rand_model = cb_select_random_filler_model_bc($script_detail, $use_bck_files, $category);

	// Set program
	if ($select_aggregator == 1) {
		$gallery_click_link = $white_label_url . '' . $rand_model['username'] . '';
	}
	else if ($select_aggregator == 2) {
		$gallery_click_link = $affiliate_url . $rand_model['username'];
	}

	// Set random link text
	$random_text = array("Click Here To See More", "Click Here Now To See More", "Click Here To See My Show",
		"Click Here Now To See My Show", "Click Here To Chat With Me", "Click Here Now To Chat With Me",
		"Click Here To See Me Live", "Click Here Now To See Me Live");
	$rand_key = array_rand($random_text, 1);
	$gallery_click_text = $random_text[$rand_key];

	// Build img div
	 echo '<div class="col-md-7" id="bio-blog-image">
                <a href="' . $gallery_click_link . '" target="_blank"><img class="aligncenter size-medium wp-image-16" src="' . $rand_model['image_url_360x270'] . '" alt="' . ucfirst($rand_model['username']) . '" width="300" height="225" /></a>
                <div class="col-md-12" id="main-text-wrap">
                </div>
                <div class="col-md-12" id="main-button-wrap" align="center">
                    <a class="btn-custom-large btn-custom-blue" href="' . $gallery_click_link . '" target="_blank">' . ucwords($gallery_click_text) . '</a>
                </div>
            </div>';

	return true;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_gallery_content_filler_lj($script_detail, $use_bck_files, $category)
{
	// Set affiliate data
	$program_type = $script_detail['program_type'];
	$affiliate_url = cb_build_affiliate_url($script_detail, 'program', $program_type);
	$white_label_url = $script_detail['white_label_url'];
	$select_aggregator = $script_detail['select_aggregator'];

	// Select random model
	$rand_model = cb_select_random_filler_model_lj($script_detail, $use_bck_files, $category);

	// Set program
	if ($select_aggregator == 1) {
		$gallery_click_link = $white_label_url . 'chat/' . $rand_model['username'] . '';
	}
	else if ($select_aggregator == 2) {
		$gallery_click_link = str_replace('MODEL_NAME', $rand_model['username'], $affiliate_url);
	}

	// Set random link text
	$random_text = array("Click Here To See More", "Click Here Now To See More", "Click Here To See My Show",
		"Click Here Now To See My Show", "Click Here To Chat With Me", "Click Here Now To Chat With Me",
		"Click Here To See Me Live", "Click Here Now To See Me Live");
	$rand_key = array_rand($random_text, 1);
	$gallery_click_text = $random_text[$rand_key];

	// Build img div
	 echo '<div class="col-md-7" id="bio-blog-image">
                <a href="' . $gallery_click_link . '" target="_blank"><img class="aligncenter size-medium wp-image-16" src="' . $rand_model['image_url'] . '" alt="' . ucfirst($rand_model['username']) . '" width="300" height="225" /></a>
                <div class="col-md-12" id="main-text-wrap">
                </div>
                <div class="col-md-12" id="main-button-wrap" align="center">
                    <a class="btn-custom-large btn-custom-blue" href="' . $gallery_click_link . '" target="_blank">' . ucwords($gallery_click_text) . '</a>
                </div>
            </div>';

	return true;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_gallery_content_filler_lvsa($script_detail, $use_bck_files, $category)
{
	// Set affiliate data
	$program_type = $script_detail['program_type'];
	$affiliate_url = cb_build_affiliate_url($script_detail, 'program', $program_type);
	$white_label_url = $script_detail['white_label_url'];
	$select_aggregator = $script_detail['select_aggregator'];

	// Select random model
	$rand_model = cb_select_random_filler_model_lvsa($script_detail, $use_bck_files, $category);

	// Set program
	if ($select_aggregator == 1) {
		$gallery_click_link = $white_label_url . 'chat/' . $rand_model['username'] . '';
	}
	else if ($select_aggregator == 2) {
		$gallery_click_link = str_replace('MODEL_NAME', $rand_model['username'], $affiliate_url);
	}

	// Set random link text
	$random_text = array("Click Here To See More", "Click Here Now To See More", "Click Here To See My Show",
		"Click Here Now To See My Show", "Click Here To Chat With Me", "Click Here Now To Chat With Me",
		"Click Here To See Me Live", "Click Here Now To See Me Live");
	$rand_key = array_rand($random_text, 1);
	$gallery_click_text = $random_text[$rand_key];

	// Build img div
	 echo '<div class="col-md-7" id="bio-blog-image">
                <a href="' . $gallery_click_link . '" target="_blank"><img class="aligncenter size-medium wp-image-16" src="' . $rand_model['image_url'] . '" alt="' . ucfirst($rand_model['username']) . '" width="300" height="225" /></a>
                <div class="col-md-12" id="main-text-wrap">
                </div>
                <div class="col-md-12" id="main-button-wrap" align="center">
                    <a class="btn-custom-large btn-custom-blue" href="' . $gallery_click_link . '" target="_blank">' . ucwords($gallery_click_text) . '</a>
                </div>
            </div>';

	return true;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_gallery_content_filler_sm($script_detail, $use_bck_files, $category)
{
	// Set affiliate data
	$program_type = $script_detail['program_type'];
	$affiliate_url = cb_build_affiliate_url($script_detail, 'program', $program_type);
	$white_label_url = $script_detail['white_label_url'];
	$select_aggregator = $script_detail['select_aggregator'];

	// Select random model
	$rand_model = cb_select_random_filler_model_sm($script_detail, $use_bck_files, $category);

	// Set program
	if ($select_aggregator == 1) {
		$gallery_click_link = $white_label_url . 'chat/' . $rand_model['username'] . '';
	}
	else if ($select_aggregator == 2) {
		$gallery_click_link = str_replace('MODEL_NAME', $rand_model['username'], $affiliate_url);
	}

	// Set random link text
	$random_text = array("Click Here To See More", "Click Here Now To See More", "Click Here To See My Show",
		"Click Here Now To See My Show", "Click Here To Chat With Me", "Click Here Now To Chat With Me",
		"Click Here To See Me Live", "Click Here Now To See Me Live");
	$rand_key = array_rand($random_text, 1);
	$gallery_click_text = $random_text[$rand_key];

	// Build img div
	 echo '<div class="col-md-7" id="bio-blog-image">
                <a href="' . $gallery_click_link . '" target="_blank"><img class="aligncenter size-medium wp-image-16" src="' . $rand_model['image_url'] . '" alt="' . ucfirst($rand_model['username']) . '" width="300" height="225" /></a>
                <div class="col-md-12" id="main-text-wrap">
                </div>
                <div class="col-md-12" id="main-button-wrap" align="center">
                    <a class="btn-custom-large btn-custom-blue" href="' . $gallery_click_link . '" target="_blank">' . ucwords($gallery_click_text) . '</a>
                </div>
            </div>';

	return true;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_gallery_content_filler_il($script_detail, $use_bck_files, $category)
{
	// Set affiliate data
	$program_type = $script_detail['program_type'];
	$affiliate_url = cb_build_affiliate_url($script_detail, 'program', $program_type);
	$white_label_url = $script_detail['white_label_url'];
	$select_aggregator = $script_detail['select_aggregator'];

	// Select random model
	$rand_model = cb_select_random_filler_model_il($script_detail, $use_bck_files, $category);

	// Set program
	if ($select_aggregator == 1) {
		$gallery_click_link = $white_label_url . 'free-videochat/' . $rand_model['username'] . '';
	}
	else if ($select_aggregator == 2) {
		$gallery_click_link = str_replace('MODEL_NAME', $rand_model['BHID'], $affiliate_url);
	}

	// Set random link text
	$random_text = array("Click Here To See More", "Click Here Now To See More", "Click Here To See My Show",
		"Click Here Now To See My Show", "Click Here To Chat With Me", "Click Here Now To Chat With Me",
		"Click Here To See Me Live", "Click Here Now To See Me Live");
	$rand_key = array_rand($random_text, 1);
	$gallery_click_text = $random_text[$rand_key];

	// Build img div
	 echo '<div class="col-md-7" id="bio-blog-image">
                <a href="' . $gallery_click_link . '" target="_blank"><img class="aligncenter size-medium wp-image-16" src="' . $rand_model['image_url'] . '" alt="' . ucfirst($rand_model['username']) . '" width="300" height="225" /></a>
                <div class="col-md-12" id="main-text-wrap">
                </div>
                <div class="col-md-12" id="main-button-wrap" align="center">
                    <a class="btn-custom-large btn-custom-blue" href="' . $gallery_click_link . '" target="_blank">' . ucwords($gallery_click_text) . '</a>
                </div>
            </div>';

	return true;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_gallery_content_filler_xc($script_detail, $use_bck_files, $category)
{
	// Set affiliate data
	$program_type = $script_detail['program_type'];
	$affiliate_url = cb_build_affiliate_url($script_detail, 'program', $program_type);
	$white_label_url = $script_detail['white_label_url'];
	$select_aggregator = $script_detail['select_aggregator'];

	// Select random model
	$rand_model = cb_select_random_filler_model_xc($script_detail, $use_bck_files, $category);

	// Set program
	if ($select_aggregator == 1) {
		$gallery_click_link = $white_label_url . '' . $rand_model['username'] . '/livechat';
	}
	else if ($select_aggregator == 2) {
		$gallery_click_link = $affiliate_url . $rand_model['username'];
	}

	// Set random link text
	$random_text = array("Click Here To See More", "Click Here Now To See More", "Click Here To See My Show",
		"Click Here Now To See My Show", "Click Here To Chat With Me", "Click Here Now To Chat With Me",
		"Click Here To See Me Live", "Click Here Now To See Me Live");
	$rand_key = array_rand($random_text, 1);
	$gallery_click_text = $random_text[$rand_key];

	// Build img div
	 echo '<div class="col-md-7" id="bio-blog-image">
                <a href="' . $gallery_click_link . '" target="_blank"><img class="aligncenter size-medium wp-image-16" src="' . $rand_model['image_url'] . '" alt="' . ucfirst($rand_model['username']) . '" width="300" height="225" /></a>
                <div class="col-md-12" id="main-text-wrap">
                </div>
                <div class="col-md-12" id="main-button-wrap" align="center">
                    <a class="btn-custom-large btn-custom-blue" href="' . $gallery_click_link . '" target="_blank">' . ucwords($gallery_click_text) . '</a>
                </div>
            </div>';

	return true;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_gallery_content_filler_cs($script_detail, $use_bck_files, $category)
{
	// Set affiliate data
	$program_type = $script_detail['program_type'];
	$affiliate_url = cb_build_affiliate_url($script_detail, 'program', $program_type);
	$white_label_url = $script_detail['white_label_url'];
	$select_aggregator = $script_detail['select_aggregator'];

	// Select random model
	$rand_model = cb_select_random_filler_model_cs($script_detail, $use_bck_files, $category);

	// Set program
	$gallery_click_link = str_replace('MODEL_NAME', $rand_model['username'], $affiliate_url);

	// Set random link text
	$random_text = array("Click Here To See More", "Click Here Now To See More", "Click Here To See My Show",
		"Click Here Now To See My Show", "Click Here To Chat With Me", "Click Here Now To Chat With Me",
		"Click Here To See Me Live", "Click Here Now To See Me Live");
	$rand_key = array_rand($random_text, 1);
	$gallery_click_text = $random_text[$rand_key];

	// Build img div
	 echo '<div class="col-md-7" id="bio-blog-image">
                <a href="' . $gallery_click_link . '" target="_blank"><img class="aligncenter size-medium wp-image-16" src="' . $rand_model['image_url'] . '" alt="' . ucfirst($rand_model['username']) . '" width="300" height="225" /></a>
                <div class="col-md-12" id="main-text-wrap">
                </div>
                <div class="col-md-12" id="main-button-wrap" align="center">
                    <a class="btn-custom-large btn-custom-blue" href="' . $gallery_click_link . '" target="_blank">' . ucwords($gallery_click_text) . '</a>
                </div>
            </div>';

	return true;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_gallery_content_filler_sc($script_detail, $use_bck_files, $category)
{
	// Set affiliate data
	$program_type = $script_detail['program_type'];
	$affiliate_url = cb_build_affiliate_url($script_detail, 'program', $program_type);
	$white_label_url = $script_detail['white_label_url'];
	$select_aggregator = $script_detail['select_aggregator'];

	// Select random model
	$rand_model = cb_select_random_filler_model_sc($script_detail, $use_bck_files, $category);

	// Set program
	$gallery_click_link = str_replace('MODEL_NAME', $rand_model['username'], $affiliate_url);

	// Set random link text
	$random_text = array("Click Here To See More", "Click Here Now To See More", "Click Here To See My Show",
		"Click Here Now To See My Show", "Click Here To Chat With Me", "Click Here Now To Chat With Me",
		"Click Here To See Me Live", "Click Here Now To See Me Live");
	$rand_key = array_rand($random_text, 1);
	$gallery_click_text = $random_text[$rand_key];

	// Build img div
	 echo '<div class="col-md-7" id="bio-blog-image">
                <a href="' . $gallery_click_link . '" target="_blank"><img class="aligncenter size-medium wp-image-16" src="' . $rand_model['image_url'] . '" alt="' . ucfirst($rand_model['username']) . '" width="300" height="225" /></a>
                <div class="col-md-12" id="main-text-wrap">
                </div>
                <div class="col-md-12" id="main-button-wrap" align="center">
                    <a class="btn-custom-large btn-custom-blue" href="' . $gallery_click_link . '" target="_blank">' . ucwords($gallery_click_text) . '</a>
                </div>
            </div>';

	return true;
}

?>