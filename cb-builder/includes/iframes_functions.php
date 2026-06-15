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

function cb_build_gallery_iframe($model_detail, $enable_filler_iframe, $script_detail, $cam_site)
{
	// Set cam site
	switch($cam_site){

	// Chaturbate
	case '1':
		$data = cb_build_gallery_iframe_cb($model_detail, $enable_filler_iframe, $script_detail);
		break;

	// Bongacams
	case '2':
		$data = cb_build_gallery_iframe_bc($model_detail, $enable_filler_iframe, $script_detail);
		break;

	// LiveJasmin
	case '3':
	case '10':
	case '11':
	case '12':
		$data = cb_build_gallery_iframe_lj($model_detail, $enable_filler_iframe, $script_detail, $cam_site);
		break;

	// Livesexasian
	case '13':
		$data = cb_build_gallery_iframe_lvsa($model_detail, $enable_filler_iframe, $script_detail);
		break;

	// Imlive
	case '4':
		$data = cb_build_gallery_iframe_il($model_detail, $enable_filler_iframe, $script_detail);
		break;

	// Streamate
	case '5':
		$data = cb_build_gallery_iframe_sm($model_detail, $enable_filler_iframe, $script_detail, $cam_site);
		break;

	// Streamen
	case '8':
		$data = cb_build_gallery_iframe_stme($model_detail, $enable_filler_iframe, $script_detail, $cam_site);
		break;

	// TSmate
	case '9':
		$data = cb_build_gallery_iframe_tsme($model_detail, $enable_filler_iframe, $script_detail, $cam_site);
		break;

	// Xlovecam
	case '7':
		$data = cb_build_gallery_iframe_xc($model_detail, $enable_filler_iframe, $script_detail);
		break;

	// Camsoda
	case '14':
		$data = cb_build_gallery_iframe_cs($model_detail, $enable_filler_iframe, $script_detail);
		break;

	// Stripchat
	case '15':
		$data = cb_build_gallery_iframe_sc($model_detail, $enable_filler_iframe, $script_detail);
		break;
	}

	return $data;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_gallery_iframe_cb($model_detail, $enable_filler_iframe, $script_detail)
{
	// [1] - Set script settings
	$program_type = $script_detail['program_type'];

	if ($enable_filler_iframe == 2) {
		$model_last_name = cb_validate_online_models_cb(trim($model_detail['model_name']), $model_detail['model_category']);
		if ($model_last_name !== true && $model_last_name == trim($model_detail['model_name'])) {
			return false;
		}
		else if ($model_last_name != trim($model_detail['model_name'])) {

			if (empty($model_last_name) || $model_last_name == 1 || !preg_match('/[a-zA-Z]/', $model_last_name)) {
				$model_last_name = trim($model_detail['model_name']);
			}

			global $maindb;

			$model_iframe_title = '<div id="auto-mode-wrap"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> &nbsp;<span id="auto-mode-title">' . $model_detail['model_name'] . ' is Offline. Auto-Host mode enabled: ' . $model_last_name . '</span></div>';

			switch($program_type){

			case '1':
				// [1] -  Select models details
				$cntres = $maindb->Query("SELECT model_bio_iframe_embed FROM cb_aggregator_content WHERE model_name='$model_last_name'");
				$model_detail = $maindb->NextRow($cntres);
				$model_iframe = $model_iframe_title . $model_detail['model_bio_iframe_embed'];
				break;

			case '2':
				// [2] -  Select models details
				$cntres = $maindb->Query("SELECT model_bio_iframe_embed_revshare FROM cb_aggregator_content WHERE model_name='$model_last_name'");
				$model_detail = $maindb->NextRow($cntres);
				$model_iframe = $model_iframe_title . $model_detail['model_bio_iframe_embed_revshare'];
				break;

			default:
				// [3] -  Select models details
				$cntres = $maindb->Query("SELECT model_bio_iframe_embed_revshare FROM cb_aggregator_content WHERE model_name='$model_last_name'");
				$model_detail = $maindb->NextRow($cntres);
				$model_iframe = $model_iframe_title . $model_detail['model_bio_iframe_embed_revshare'];
				break;
			}
		}
	}

	if (empty($model_iframe)){

		switch($program_type){

		case '1':
			$model_iframe = $model_detail['model_bio_iframe_embed'];
			break;

		case '2':
			$model_iframe = $model_detail['model_bio_iframe_embed_revshare'];
			break;

		default:
			$model_iframe = $model_detail['model_bio_iframe_embed_revshare'];
			break;
		}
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

function cb_build_gallery_iframe_bc($model_detail, $enable_filler_iframe, $script_detail)
{

	// [1] - Set script settings
	$program_type = 1;

	if ($enable_filler_iframe == 2) {
		$model_last_name = cb_validate_online_models_bc(trim($model_detail['model_name']), $model_detail['model_bio_gender']);

		if ($model_last_name !== true && $model_last_name == trim($model_detail['model_name'])) {
			return false;
		}
		else if ($model_last_name != trim($model_detail['model_name'])) {

			if (empty($model_last_name) || $model_last_name == 1 || !preg_match('/[a-zA-Z]/', $model_last_name)) {
				$model_last_name = trim($model_detail['model_name']);
			}

			$model_iframe_title = '<div id="auto-mode-wrap"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> &nbsp;<span id="auto-mode-title">' . $model_detail['model_name'] . ' is Offline. Auto-Host mode enabled: ' . $model_last_name . '</span></div>';

			global $maindb;

			// [1] -  Select models details
			$cntres = $maindb->Query("SELECT model_bio_iframe_embed FROM cb_aggregator_content WHERE model_name='$model_last_name'");
			$model_detail = $maindb->NextRow($cntres);
			$model_bio_iframe_embed = $model_detail['model_bio_iframe_embed'];
       		$model_iframe = $model_iframe_title . '<iframe src="' . $model_bio_iframe_embed . '" width="100%" height="' . BC_IFRAME_HEIGHT . '" style="border: none;"></iframe>';
		}
	}

	if (empty($model_iframe)){

		switch($program_type){

		case '1':
       		$model_iframe = '<iframe src="' . $model_detail[model_bio_iframe_embed] . '" width="100%" height="' . BC_IFRAME_HEIGHT . '" style="border: none;"></iframe>';
			break;

		case '2':
       		$model_iframe = '<iframe src="' . $model_detail[model_bio_iframe_embed] . '" width="100%" height="' . BC_IFRAME_HEIGHT . '" style="border: none;"></iframe>';
			break;

		default:
       		$model_iframe = '<iframe src="' . $model_detail[model_bio_iframe_embed] . '" width="100%" height="' . BC_IFRAME_HEIGHT . '" style="border: none;"></iframe>';
			break;
		}
	}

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

function cb_build_gallery_iframe_lj($model_detail, $enable_filler_iframe, $script_detail, $cam_site)
{
	// [1] - Set script settings
	$program_type = $script_detail['program_type'];
	$use_https = $script_detail['use_https'];
	$affiliate_url = $script_detail['affiliate_url'];

	// Set variables
	$model_real_name = $model_detail['model_name'];
	$model_real_category = $model_detail['model_category'];

	if ($enable_filler_iframe == 2) {
		$data = cb_validate_online_models_live_lj(trim($model_real_name), $enable_filler_iframe, $settings_details, $cam_site);
		$model_found = $data['found'][0];
		$model_name = $data['name'][0];
		$model_category = $data['category'][0];
	}

	if (count($data) > 0 && !empty($model_name) && preg_match('/[a-zA-Z0-9]/', $model_name) && $model_real_name !== $model_name){
		$model_name_last = $model_name;
		$model_category_last = $model_category;
	}
	else {
		$model_name_last = $model_real_name;
		$model_category_last = $model_real_category;
	}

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
	$model_real_category = str_replace('hot-flirt', 'hot_flirt', $model_real_category);
	$model_real_category = str_replace('soul-mate', 'soul_mate', $model_real_category);
	$model_real_category = str_replace('mature-woman', 'mature', $model_real_category);
	$model_real_category = str_replace('boy-for-girl', 'boy', $model_real_category);
	$model_real_category = str_replace('transgendered', 'transgender', $model_real_category);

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

	if ($model_real_name !== $model_name_last){

		$model_iframe_title = '<div id="auto-mode-wrap"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> &nbsp;<span id="auto-mode-title">' . $model_detail['model_name'] . ' is Offline. Auto-Host mode enabled: ' . $model_name_last . '</span></div>';

		// Iframe
		$model_iframe = '//pto.awecr.com/live_feeds/script_basic_livefeed.php?performerId=' . $model_name_last . '&performerList=&forcedPerformer=1&width=&height=&chatMode=always&bgColor=&site=' . $site . '&cobrandId=&psId=' . $affiliate_url . '&psTool=202_1&psProgram=' . $program . '&campaignId=&category=' . $model_real_category . '&muted=0&subAffId={SUBAFFID}';
	}
	else {
		// Iframe
		$model_iframe = '//pto.awecr.com/live_feeds/script_basic_livefeed.php?performerId=' . $model_name_last . '&performerList=&forcedPerformer=1&width=&height=&chatMode=always&bgColor=&site=' . $site . '&cobrandId=&psId=' . $affiliate_url . '&psTool=202_1&psProgram=' . $program . '&campaignId=&category=' . $model_real_category . '&muted=0&subAffId={SUBAFFID}';
	}

	return $model_iframe;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_gallery_iframe_lvsa($model_detail, $enable_filler_iframe, $script_detail)
{
	// [1] - Set script settings
	$program_type = $script_detail['program_type'];
	$use_https = $script_detail['use_https'];
	$affiliate_url = $script_detail['affiliate_url'];
	$cam_site = 13;

	// Set variables
	$model_real_name = $model_detail['model_name'];
	$model_real_category = $model_detail['model_category'];

	if ($enable_filler_iframe == 2) {
		$data = cb_validate_online_models_live_lvsa(trim($model_real_name), $enable_filler_iframe, $settings_details);
		$model_found = $data['found'][0];
		$model_name = $data['name'][0];
		$model_category = $data['category'][0];
	}

	if (count($data) > 0 && !empty($model_name) && preg_match('/[a-zA-Z0-9]/', $model_name) && $model_real_name !== $model_name){
		$model_name_last = $model_name;
		$model_category_last = $model_category;
	}
	else {
		$model_name_last = $model_real_name;
		$model_category_last = $model_real_category;
	}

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
	$model_real_category = str_replace('hot-flirt', 'hot_flirt', $model_real_category);
	$model_real_category = str_replace('soul-mate', 'soul_mate', $model_real_category);
	$model_real_category = str_replace('mature-woman', 'mature', $model_real_category);
	$model_real_category = str_replace('boy-for-girl', 'boy', $model_real_category);
	$model_real_category = str_replace('transgendered', 'transgender', $model_real_category);

	// Site
	$site = 'las';

	if ($model_real_name !== $model_name_last){

		$model_iframe_title = '<div id="auto-mode-wrap"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> &nbsp;<span id="auto-mode-title">' . $model_detail['model_name'] . ' is Offline. Auto-Host mode enabled: ' . $model_name_last . '</span></div>';

		// Iframe
		$model_iframe = '//pto.awecr.com/live_feeds/script_basic_livefeed.php?performerId=' . $model_name_last . '&performerList=&forcedPerformer=1&width=&height=&chatMode=always&bgColor=&site=' . $site . '&cobrandId=&psId=' . $affiliate_url . '&psTool=202_1&psProgram=' . $program . '&campaignId=&category=' . $model_real_category . '&muted=0&subAffId={SUBAFFID}';
	}
	else {
		// Iframe
		$model_iframe = '//pto.awecr.com/live_feeds/script_basic_livefeed.php?performerId=' . $model_name_last . '&performerList=&forcedPerformer=1&width=&height=&chatMode=always&bgColor=&site=' . $site . '&cobrandId=&psId=' . $affiliate_url . '&psTool=202_1&psProgram=' . $program . '&campaignId=&category=' . $model_real_category . '&muted=0&subAffId={SUBAFFID}';
	}

	return $model_iframe;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_gallery_iframe_il($model_detail, $enable_filler_iframe, $script_detail)
{
	// [1] - Set script settings
	$program_type = $script_detail['program_type'];

	if ($enable_filler_iframe == 2) {

		$model_last_name = cb_validate_online_models_il(trim($model_detail['model_name']), $model_detail['model_category']);

		if ($model_last_name != trim($model_detail['model_name']) && !empty($model_last_name) && preg_match('/[a-zA-Z]/', $model_last_name)) {

			$model_iframe_title = '<div id="auto-mode-wrap"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> &nbsp;<span id="auto-mode-title">' . $model_detail['model_name'] . ' is Offline. Auto-Host mode enabled: ' . $model_last_name . '</span></div>';

       		$model_iframe = $model_iframe_title . '<iframe src="http://pcash.imlive.com/releasese/activepage6264.asp?nick=' . $model_last_name . '&WID=' . $script_detail['affiliate_url'] . '&LinkID=' . $program_type . '&QueryID=138&promocode=NOCAMPAIGN&bhid=' . $model_detail['model_bio_id'] . '" scrolling="No" marginwidth="0" marginheight="0" align="MIDDLE" width="100%" height="' . IL_IFRAME_HEIGHT . '" frameborder="No" allowtransparency="true"></iframe>';
		}
		else {
       		$model_iframe = '<iframe src="//pcash.imlive.com/releasese/activepage6264.asp?nick=' . $model_detail['model_name'] . '&WID=' . $script_detail['affiliate_url'] . '&LinkID=' . $program_type . '&QueryID=138&promocode=NOCAMPAIGN&bhid=' . $model_detail['model_bio_id'] . '" scrolling="No" marginwidth="0" marginheight="0" align="MIDDLE" width="100%" height="' . IL_IFRAME_HEIGHT . '" frameborder="No" allowtransparency="true"></iframe>';
		}
	}
	else {
       	$model_iframe = '<iframe src="//pcash.imlive.com/releasese/activepage6264.asp?nick=' . $model_detail['model_name'] . '&WID=' . $script_detail['affiliate_url'] . '&LinkID=' . $program_type . '&QueryID=138&promocode=NOCAMPAIGN&bhid=' . $model_detail['model_bio_id'] . '" scrolling="No" marginwidth="0" marginheight="0" align="MIDDLE" width="100%" height="' . IL_IFRAME_HEIGHT . '" frameborder="No" allowtransparency="true"></iframe>';
	}

	// Use HTTPS
	if ($script_detail['use_https'] == 1) {
		$model_iframe = str_replace('pcash.imlive.com/releasese/activepage6264.asp', 'pc180101.com/releasese/activepage6264.asp', $model_iframe);
	}

	return $model_iframe;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_gallery_iframe_sm($model_detail, $enable_filler_iframe, $script_detail, $cam_site)
{
	// [1] - Set script settings
	$program_type = $script_detail['program_type'];

	if ($enable_filler_iframe == 2) {

		$model_last_name = cb_validate_online_models_sm(trim($model_detail['model_name']), $model_detail['model_category'], $cam_site);

		if ($model_last_name != trim($model_detail['model_name']) && !empty($model_last_name) && preg_match('/[a-zA-Z]/', $model_last_name)) {

			$model_iframe_title = '<div id="auto-mode-wrap"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> &nbsp;<span id="auto-mode-title">' . $model_detail['model_name'] . ' is Offline. Auto-Host mode enabled: ' . $model_last_name . '</span></div>';

			switch($script_detail['select_aggregator']){

			case '1':
       			$model_iframe = $model_iframe_title . '<iframe width="' . SM_IFRAME_WIDTH . '" scrolling="no" height="' . SM_IFRAME_HEIGHT . '" frameborder="0" src="' . $script_detail['white_label_url'] . 'cam/' . $model_last_name . '/?lp=iframe&AFNO=' . $script_detail['affiliate_url'] . '&UHNSMTY=303"></iframe>';
				break;

			default:
       			$model_iframe = $model_iframe_title . '<iframe width="' . SM_IFRAME_WIDTH . '" scrolling="no" height="' . SM_IFRAME_HEIGHT . '" frameborder="0" src="http://tsmate.com/cam/' . $model_last_name . '/?lp=iframe&AFNO=' . $script_detail['affiliate_url'] . '&UHNSMTY=303"></iframe>';
				break;
			}
		}
		else {

			switch($script_detail['select_aggregator']){

			case '1':
       			$model_iframe = '<iframe width="' . SM_IFRAME_WIDTH . '" scrolling="no" height="' . SM_IFRAME_HEIGHT . '" frameborder="0" src="' . $script_detail['white_label_url'] . 'cam/' . $model_detail['model_name'] . '/?lp=iframe&AFNO=' . $script_detail['affiliate_url'] . '&UHNSMTY=303"></iframe>';
				break;

			default:
       			$model_iframe = '<iframe width="' . SM_IFRAME_WIDTH . '" scrolling="no" height="' . SM_IFRAME_HEIGHT . '" frameborder="0" src="http://tsmate.com/cam/' . $model_detail['model_name'] . '/?lp=iframe&AFNO=' . $script_detail['affiliate_url'] . '&UHNSMTY=303"></iframe>';
				break;
			}
		}
	}
	else {
		switch($script_detail['select_aggregator']){

		case '1':
       		$model_iframe = '<iframe width="' . SM_IFRAME_WIDTH . '" scrolling="no" height="' . SM_IFRAME_HEIGHT . '" frameborder="0" src="' . $script_detail['white_label_url'] . 'cam/' . $model_detail['model_name'] . '/?lp=iframe&AFNO=' . $script_detail['affiliate_url'] . '&UHNSMTY=303"></iframe>';
			break;

		default:
       		$model_iframe = '<iframe width="' . SM_IFRAME_WIDTH . '" scrolling="no" height="' . SM_IFRAME_HEIGHT . '" frameborder="0" src="http://tsmate.com/cam/' . $model_detail['model_name'] . '/?lp=iframe&AFNO=' . $script_detail['affiliate_url'] . '&UHNSMTY=303"></iframe>';
			break;
		}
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

function cb_build_gallery_iframe_stme($model_detail, $enable_filler_iframe, $script_detail, $cam_site)
{
	// [1] - Set script settings
	$program_type = $script_detail['program_type'];

	if ($enable_filler_iframe == 2) {

		$model_last_name = cb_validate_online_models_sm(trim($model_detail['model_name']), $model_detail['model_category'], $cam_site);

		if ($model_last_name != trim($model_detail['model_name']) && !empty($model_last_name) && preg_match('/[a-zA-Z]/', $model_last_name)) {

			$model_iframe_title = '<div id="auto-mode-wrap"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> &nbsp;<span id="auto-mode-title">' . $model_detail['model_name'] . ' is Offline. Auto-Host mode enabled: ' . $model_last_name . '</span></div>';

			switch($script_detail['select_aggregator']){

			case '1':
       			$model_iframe = $model_iframe_title . '<iframe width="' . SM_IFRAME_WIDTH . '" scrolling="no" height="' . SM_IFRAME_HEIGHT . '" frameborder="0" src="' . $script_detail['white_label_url'] . 'cam/' . $model_last_name . '/?lp=iframe&AFNO=' . $script_detail['affiliate_url'] . '&UHNSMTY=303"></iframe>';
				break;

			default:
       			$model_iframe = $model_iframe_title . '<iframe width="' . SM_IFRAME_WIDTH . '" scrolling="no" height="' . SM_IFRAME_HEIGHT . '" frameborder="0" src="http://streamen.com/cam/' . $model_last_name . '/?lp=iframe&AFNO=' . $script_detail['affiliate_url'] . '&UHNSMTY=303"></iframe>';
				break;
			}
		}
		else {

			switch($script_detail['select_aggregator']){

			case '1':
       			$model_iframe = '<iframe width="' . SM_IFRAME_WIDTH . '" scrolling="no" height="' . SM_IFRAME_HEIGHT . '" frameborder="0" src="' . $script_detail['white_label_url'] . 'cam/' . $model_detail['model_name'] . '/?lp=iframe&AFNO=' . $script_detail['affiliate_url'] . '&UHNSMTY=303"></iframe>';
				break;

			default:
       			$model_iframe = '<iframe width="' . SM_IFRAME_WIDTH . '" scrolling="no" height="' . SM_IFRAME_HEIGHT . '" frameborder="0" src="http://streamen.com/cam/' . $model_detail['model_name'] . '/?lp=iframe&AFNO=' . $script_detail['affiliate_url'] . '&UHNSMTY=303"></iframe>';
				break;
			}
		}
	}
	else {
		switch($script_detail['select_aggregator']){

		case '1':
       		$model_iframe = '<iframe width="' . SM_IFRAME_WIDTH . '" scrolling="no" height="' . SM_IFRAME_HEIGHT . '" frameborder="0" src="' . $script_detail['white_label_url'] . 'cam/' . $model_detail['model_name'] . '/?lp=iframe&AFNO=' . $script_detail['affiliate_url'] . '&UHNSMTY=303"></iframe>';
			break;

		default:
       		$model_iframe = '<iframe width="' . SM_IFRAME_WIDTH . '" scrolling="no" height="' . SM_IFRAME_HEIGHT . '" frameborder="0" src="http://streamen.com/cam/' . $model_detail['model_name'] . '/?lp=iframe&AFNO=' . $script_detail['affiliate_url'] . '&UHNSMTY=303"></iframe>';
			break;
		}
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

function cb_build_gallery_iframe_tsme($model_detail, $enable_filler_iframe, $script_detail, $cam_site)
{
	// [1] - Set script settings
	$program_type = $script_detail['program_type'];

	if ($enable_filler_iframe == 2) {

		$model_last_name = cb_validate_online_models_sm(trim($model_detail['model_name']), $model_detail['model_category'], $cam_site);

		if ($model_last_name != trim($model_detail['model_name']) && !empty($model_last_name) && preg_match('/[a-zA-Z]/', $model_last_name)) {

			$model_iframe_title = '<div id="auto-mode-wrap"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> &nbsp;<span id="auto-mode-title">' . $model_detail['model_name'] . ' is Offline. Auto-Host mode enabled: ' . $model_last_name . '</span></div>';

			switch($script_detail['select_aggregator']){

			case '1':
       			$model_iframe = $model_iframe_title . '<iframe width="' . SM_IFRAME_WIDTH . '" scrolling="no" height="' . SM_IFRAME_HEIGHT . '" frameborder="0" src="' . $script_detail['white_label_url'] . 'cam/' . $model_last_name . '/?lp=iframe&AFNO=' . $script_detail['affiliate_url'] . '&UHNSMTY=303"></iframe>';
				break;

			default:
       			$model_iframe = $model_iframe_title . '<iframe width="' . SM_IFRAME_WIDTH . '" scrolling="no" height="' . SM_IFRAME_HEIGHT . '" frameborder="0" src="http://tsmate.com/cam/' . $model_last_name . '/?lp=iframe&AFNO=' . $script_detail['affiliate_url'] . '&UHNSMTY=303"></iframe>';
				break;
			}
		}
		else {

			switch($script_detail['select_aggregator']){

			case '1':
       			$model_iframe = '<iframe width="' . SM_IFRAME_WIDTH . '" scrolling="no" height="' . SM_IFRAME_HEIGHT . '" frameborder="0" src="' . $script_detail['white_label_url'] . 'cam/' . $model_detail['model_name'] . '/?lp=iframe&AFNO=' . $script_detail['affiliate_url'] . '&UHNSMTY=303"></iframe>';
				break;

			default:
       			$model_iframe = '<iframe width="' . SM_IFRAME_WIDTH . '" scrolling="no" height="' . SM_IFRAME_HEIGHT . '" frameborder="0" src="http://tsmate.com/cam/' . $model_detail['model_name'] . '/?lp=iframe&AFNO=' . $script_detail['affiliate_url'] . '&UHNSMTY=303"></iframe>';
				break;
			}
		}
	}
	else {
		switch($script_detail['select_aggregator']){

		case '1':
       		$model_iframe = '<iframe width="' . SM_IFRAME_WIDTH . '" scrolling="no" height="' . SM_IFRAME_HEIGHT . '" frameborder="0" src="' . $script_detail['white_label_url'] . 'cam/' . $model_detail['model_name'] . '/?lp=iframe&AFNO=' . $script_detail['affiliate_url'] . '&UHNSMTY=303"></iframe>';
			break;

		default:
       		$model_iframe = '<iframe width="' . SM_IFRAME_WIDTH . '" scrolling="no" height="' . SM_IFRAME_HEIGHT . '" frameborder="0" src="http://tsmate.com/cam/' . $model_detail['model_name'] . '/?lp=iframe&AFNO=' . $script_detail['affiliate_url'] . '&UHNSMTY=303"></iframe>';
			break;
		}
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

function cb_build_gallery_iframe_xc($model_detail, $enable_filler_iframe, $script_detail)
{
	if ($enable_filler_iframe == 2) {

		$model_last_name = cb_validate_online_models_xc(trim($model_detail['model_name']), $model_detail['model_category']);

		if ($model_last_name !== true && $model_last_name == trim($model_detail['model_name'])) {
			return false;
		}
		else if ($model_last_name != trim($model_detail['model_name'])) {

			if (empty($model_last_name) || $model_last_name == 1 || !preg_match('/[a-zA-Z]/', $model_last_name)) {
				$model_last_name = trim($model_detail['model_name']);
			}

			$model_iframe_title = '<div id="auto-mode-wrap"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> &nbsp;<span id="auto-mode-title">' . $model_detail['model_name'] . ' is Offline. Auto-Host mode enabled: ' . $model_last_name . '</span></div>';

       		$model_iframe = $model_iframe_title . '<iframe src="https://www.xlovecam.com/prm/livechat/?id_affilie=' . $script_detail[affiliate_url] . '&cf=ffffff&cc=990000&ct=000000&ca=ff3300&full=1&chat_align=right&vol=100&width=320&psm=' . $model_last_name . '" frameborder="0" scrolling="no" name="xlove" id="xlove" style="overflow: hidden;" width="' . XC_IFRAME_WIDTH . '" height="' . XC_IFRAME_HEIGHT . '"></iframe>';
		}
		else {

      			$model_iframe = '<iframe src="https://www.xlovecam.com/prm/livechat/?id_affilie=' . $script_detail[affiliate_url] . '&cf=ffffff&cc=990000&ct=000000&ca=ff3300&full=1&chat_align=right&vol=100&width=320&psm=' . $model_detail['model_name'] . '" frameborder="0" scrolling="no" name="xlove" id="xlove" style="overflow: hidden;" width="' . XC_IFRAME_WIDTH . '" height="' . XC_IFRAME_HEIGHT . '"></iframe>';
		}
	}
	else {

      		$model_iframe = '<iframe src="https://www.xlovecam.com/prm/livechat/?id_affilie=' . $script_detail[affiliate_url] . '&cf=ffffff&cc=990000&ct=000000&ca=ff3300&full=1&chat_align=right&vol=100&width=320&psm=' . $model_detail['model_name'] . '" frameborder="0" scrolling="no" name="xlove" id="xlove" style="overflow: hidden;" width="' . XC_IFRAME_WIDTH . '" height="' . XC_IFRAME_HEIGHT . '"></iframe>';
	}

	return $model_iframe;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_gallery_iframe_cs($model_detail, $enable_filler_iframe, $script_detail, $cam_site)
{
	// [1] - Set script settings
	$program_type = $script_detail['program_type'];

	if ($enable_filler_iframe == 2) {

		$model_last_name = cb_validate_online_models_cs(trim($model_detail['model_name']), $model_detail['model_category']);

		if ($model_last_name != trim($model_detail['model_name']) && !empty($model_last_name) && preg_match('/[a-zA-Z]/', $model_last_name)) {

			$model_iframe_title = '<div id="auto-mode-wrap"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> &nbsp;<span id="auto-mode-title">' . $model_detail['model_name'] . ' is Offline. Auto-Host mode enabled: ' . $model_last_name . '</span></div>';

			switch($program_type){

			// PPS
			case '1':
				$model_iframe = str_replace('&type=revs&', '&type=pps&', $model_detail['model_bio_iframe_embed_revshare']);
				break;

			// REVS
			case '2':
				$model_iframe = $model_detail['model_bio_iframe_embed_revshare'];
				break;

			// PPL
			case '3':
				$model_iframe = str_replace('&type=revs&', '&type=pov&', $model_detail['model_bio_iframe_embed_revshare']);
				break;

			default:
				$model_iframe = $model_detail['model_bio_iframe_embed_revshare'];
				break;
			}

			$iframe = $model_iframe_title . '<iframe src="' . $model_iframe . '" style="border: none;" width="100%" height="750"></iframe>';
		}
		else {

			switch($program_type){

			// PPS
			case '1':
				$model_iframe = str_replace('&type=revs&', '&type=pps&', $model_detail['model_bio_iframe_embed_revshare']);
				break;

			// REVS
			case '2':
				$model_iframe = $model_detail['model_bio_iframe_embed_revshare'];
				break;

			// PPL
			case '3':
				$model_iframe = str_replace('&type=revs&', '&type=pov&', $model_detail['model_bio_iframe_embed_revshare']);
				break;

			default:
				$model_iframe = $model_detail['model_bio_iframe_embed_revshare'];
				break;
			}

			$iframe = '<iframe src="' . $model_iframe . '" style="border: none;" width="100%" height="750"></iframe>';
		}
	}
	else {
		switch($program_type){

		// PPS
		case '1':
			$model_iframe = str_replace('&type=revs&', '&type=pps&', $model_detail['model_bio_iframe_embed_revshare']);
			break;

		// REVS
		case '2':
			$model_iframe = $model_detail['model_bio_iframe_embed_revshare'];
			break;

		// PPL
		case '3':
			$model_iframe = str_replace('&type=revs&', '&type=pov&', $model_detail['model_bio_iframe_embed_revshare']);
			break;

		default:
			$model_iframe = $model_detail['model_bio_iframe_embed_revshare'];
			break;
		}

		$iframe = '<iframe src="' . $model_iframe . '" style="border: none;" width="100%" height="750"></iframe>';
	}

	// If white label
	if ($settings_details['select_aggregator'] == 1) {
		$iframe = str_replace('http://camsoda.com/', $settings_details['white_label_url'], $iframe);
		$iframe = str_replace('https://camsoda.com/', $settings_details['white_label_url'], $iframe);
	}

	// Use HTTPS
	if ($script_detail['use_https'] == 1) {
		$iframe = str_replace('http:', 'https:', $iframe);
	}

	return $iframe;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_gallery_iframe_sc($model_detail, $enable_filler_iframe, $script_detail, $cam_site)
{
	if ($enable_filler_iframe == 2) {

		$model_last_name = cb_validate_online_models_sc(trim($model_detail['model_name']), $model_detail['model_category']);

		if ($model_last_name !== true && $model_last_name == trim($model_detail['model_name'])) {
			return false;
		}
		else if ($model_last_name != trim($model_detail['model_name'])) {

			if (empty($model_last_name) || $model_last_name == 1 || !preg_match('/[a-zA-Z]/', $model_last_name)) {
				$model_last_name = trim($model_detail['model_name']);
			}

			$model_iframe_title = '<div id="auto-mode-wrap"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> &nbsp;<span id="auto-mode-title">' . $model_detail['model_name'] . ' is Offline. Auto-Host mode enabled: ' . $model_last_name . '</span></div>';
			$model_iframe = 'https://lite-iframe.stripcdn.com/' . $model_last_name . '?userId=' . $script_detail['affiliate_url'] . '';
			$iframe = $model_iframe_title . '<iframe src="' . $model_iframe . '" style="border: none;" width="100%" height="1050"></iframe>';
		}
		else {
			$model_iframe = 'https://lite-iframe.stripcdn.com/' . $model_detail['model_name'] . '?userId=' . $script_detail['affiliate_url'] . '';
			$iframe = $model_iframe_title . '<iframe src="' . $model_iframe . '" style="border: none;" width="100%" height="1050"></iframe>';
		}
	}
	else {
		$model_iframe = 'https://lite-iframe.stripcdn.com/' . $model_detail['model_name'] . '?userId=' . $script_detail['affiliate_url'] . '';
		$iframe = $model_iframe_title . '<iframe src="' . $model_iframe . '" style="border: none;" width="100%" height="1050"></iframe>';
	}

	// Use HTTPS
	if ($script_detail['use_https'] == 1) {
		$iframe = str_replace('http:', 'https:', $iframe);
	}

	return $iframe;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_validate_online_models_cb($name, $category)
{
	if (IS_MULTI){
		$online_file = WPBD_PATH . '/data/online_1.xml';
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
		$performers = $xml->resource;

		if (!empty($performers)){
			foreach($performers as $items){
				if(isset($items->username) && $count < 10000){

					$model_array[] = array (
						'Name' => $items->username, 
						'Gender' => $items->gender);

					if($items->username == $name){
						return true;
					}

					$count++;
				}
			}
		}
	}

	$name_array = array();
	$model_array = array_filter($model_array);
	foreach($model_array as $list){
		if (cb_convert_categories_cb($category, $list)){
			$name_array[] = $list['Name'];
		}
	}
	
	if (count($name_array) > 0 && !in_array($name, $name_array)){
		$rand_keys = array_rand($name_array, 1);
		$rand_name = $name_array[$rand_keys];
	}
	else {
		$rand_name = $name;
	}

	return $rand_name;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_validate_online_models_bc($name, $category)
{
	if (IS_MULTI){
		$online_file = WPBD_PATH . '/data/online_2.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	global $script_detail;
	$use_https = $script_detail['use_https'];

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$model_array = array();
		$count = 0;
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
				if(isset($items->username) && $count < 10000){

					$model_array[] = array (
						'Name' => $items->username, 
						'Gender' => $items->gender);

					if(strtolower($items->username) == strtolower($name)){
						return true;
					}

					$count++;
				}
			}
		}
	}

	$name_array = array();
	$model_array = array_filter($model_array);
	foreach($model_array as $list){
		if (cb_convert_categories_bc($category, $list)){
			$name_array[] = $list['Name'];
		}
	}

	if (count($name_array) > 0 && !in_array($name, $name_array)){
		$rand_keys = array_rand($name_array, 1);
		$rand_name = $name_array[$rand_keys];
	}
	else {
		$rand_name = $name;
	}

	return $rand_name;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_validate_online_models_live_lj($name, $filler_iframe, $settings_details, $cam_site)
{
	$name_array = array();
	$count = 0;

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
		$status = $xml->status;

		if (!empty($performers) && $status == 'OK'){

			foreach($performers as $items){

				if(isset($items->category)){

					// Set gender
					switch($items->category) {
					case 'girl':
						$model_bio_gender = 'girl';
						$model_category = 'girl';
						$model_orientation = 'straight';
						break;

					case 'hot flirt':
						$model_bio_gender = 'hot flirt';
						$model_category = 'hot-flirt';
						$model_orientation = 'straight';
						break;

					case 'soul mate':
						$model_bio_gender = 'soul mate';
						$model_category = 'soul-mate';
						$model_orientation = 'straight';
						break;

					case 'lesbian':
						$model_bio_gender = 'lesbian';
						$model_category = 'lesbian';
						$model_orientation = 'straight';
						break;

					case 'mature':
						$model_bio_gender = 'mature';
						$model_category = 'mature-woman';
						$model_orientation = 'straight';
						break;

					case 'fetish':
						$model_bio_gender = 'fetish';
						$model_category = 'fetish';
						$model_orientation = 'straight';
						break;

					case 'couple':
						$model_bio_gender = 'couple';
						$model_category = 'couple';
						$model_orientation = 'straight';
						break;

					case 'boy':
						$model_bio_gender = 'boy';
						$model_category = 'boy-for-girl';
						$model_orientation = 'straight';
						break;

					case 'gay':
						$model_bio_gender = 'gay';
						$model_category = 'gay';
						$model_orientation = 'gay';
						break;

					case 'transgender':
						$model_bio_gender = 'transgender';
						$model_category = 'transgendered';
						$model_orientation = 'shemale';
						break;
					}

					if(strtolower($items->performerId) == strtolower($name)){
						$name_array = array('found' => '1', 'name' => $items->performerId, 'category' => $items->category);
						$array = json_decode(json_encode($name_array), true);
						return $array;
					}
					else if (empty($model_bio_gender) && $count < 5000 && $filler_iframe == 2){
						$name_array[] = array('found' => '2', 'name' => $items->performerId, 'category' => $items->category);
						$count++;
					}
					else if (!empty($model_bio_gender) && $items->category == $model_bio_gender && $count < 5000 && $filler_iframe == 2){
						$name_array[] = array('found' => '2', 'name' => $items->performerId, 'category' => $items->category);
						$count++;
					}
				}
			}
		}
	}

	$rand_keys = array_rand($name_array, 1);
	$rand_name = $name_array[$rand_keys];
	$array = json_decode(json_encode($rand_name), true);
	return $array;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_validate_online_models_live_lvsa($name, $filler_iframe, $settings_details)
{
	$name_array = array();
	$count = 0;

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
		$status = $xml->status;

		if (!empty($performers) && $status == 'OK'){

			foreach($performers as $items){

				if(isset($items->category)){

					// Set gender
					switch($items->category) {
					case 'girl':
						$model_bio_gender = 'girl';
						$model_category = 'girl';
						$model_orientation = 'straight';
						break;

					case 'hot flirt':
						$model_bio_gender = 'hot flirt';
						$model_category = 'hot-flirt';
						$model_orientation = 'straight';
						break;

					case 'soul mate':
						$model_bio_gender = 'soul mate';
						$model_category = 'soul-mate';
						$model_orientation = 'straight';
						break;

					case 'lesbian':
						$model_bio_gender = 'lesbian';
						$model_category = 'lesbian';
						$model_orientation = 'straight';
						break;

					case 'mature':
						$model_bio_gender = 'mature';
						$model_category = 'mature-woman';
						$model_orientation = 'straight';
						break;

					case 'fetish':
						$model_bio_gender = 'fetish';
						$model_category = 'fetish';
						$model_orientation = 'straight';
						break;

					case 'couple':
						$model_bio_gender = 'couple';
						$model_category = 'couple';
						$model_orientation = 'straight';
						break;

					case 'boy':
						$model_bio_gender = 'boy';
						$model_category = 'boy-for-girl';
						$model_orientation = 'straight';
						break;

					case 'gay':
						$model_bio_gender = 'gay';
						$model_category = 'gay';
						$model_orientation = 'gay';
						break;

					case 'transgender':
						$model_bio_gender = 'transgender';
						$model_category = 'transgendered';
						$model_orientation = 'shemale';
						break;
					}

					if(strtolower($items->performerId) == strtolower($name)){
						$name_array = array('found' => '1', 'name' => $items->performerId, 'category' => $items->category);
						$array = json_decode(json_encode($name_array), true);
						return $array;
					}
					else if (empty($model_bio_gender) && $items->ethnicity == 'asian' && $count < 5000 && $filler_iframe == 2){
						$name_array[] = array('found' => '2', 'name' => $items->performerId, 'category' => $items->category);
						$count++;
					}
					else if (!empty($model_bio_gender) && $items->ethnicity == 'asian' && $items->category == $model_bio_gender && $count < 5000 && $filler_iframe == 2){
						$name_array[] = array('found' => '2', 'name' => $items->performerId, 'category' => $items->category);
						$count++;
					}
				}
			}
		}
	}

	$rand_keys = array_rand($name_array, 1);
	$rand_name = $name_array[$rand_keys];
	$array = json_decode(json_encode($rand_name), true);
	return $array;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_validate_online_models_sm($name, $category, $cam_site)
{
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
				if(isset($items['Name']) && $count < 2000){

					$model_array[] = array (
						'Name' => $items['Name'], 
						'Gender' => $items['Gender']);

					if($items->performerId == $name){
						return true;
					}

					$count++;
				}
			}
		}
	}

	$name_array = array();
	$iframe_array = array();
	$model_array = array_filter($model_array);
	foreach($model_array as $list){
		if (cb_convert_categories_sm($category, $list)){
			$name_array[] = $list['Name'];
		}
	}

	if (count($name_array) > 0 && !in_array($name, $name_array)){
		$rand_keys = array_rand($name_array, 1);
		$rand_name = $name_array[$rand_keys];
	}
	else {
		$rand_name = $name;
	}

	return $rand_name;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_validate_online_models_il($name, $category)
{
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
				if(isset($items['NickName']) && $count < 2000){

					$model_array[] = array (
						'Name' => $items['NickName'], 
						'Gender' => $items['NicheID']);

					if($items->performerId == $name){
						return true;
					}

					$count++;
				}
			}
		}
	}

	$name_array = array();
	$iframe_array = array();
	$model_array = array_filter($model_array);
	foreach($model_array as $list){
		if (cb_convert_categories_il($category, $list)){
			$name_array[] = $list['Name'];
		}
	}

	if (count($name_array) > 0 && !in_array($name, $name_array)){
		$rand_keys = array_rand($name_array, 1);
		$rand_name = $name_array[$rand_keys];
	}
	else {
		$rand_name = $name;
	}

	return $rand_name;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_validate_online_models_xc($name, $category)
{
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
				if(isset($items->screenname) && $count < 10000){

					$model_array[] = array (
						'Name' => $items->screenname, 
						'Gender' => $items->categorie);

					if($items->screenname == $name){
						return true;
					}

					$count++;
				}
			}
		}
	}

	$name_array = array();
	$model_array = array_filter($model_array);
	foreach($model_array as $list){
		if (cb_convert_categories_xc($category, $list)){
			$name_array[] = $list['Name'];
		}
	}

	if (count($name_array) > 0 && !in_array($name, $name_array)){
		$rand_keys = array_rand($name_array, 1);
		$rand_name = $name_array[$rand_keys];
	}
	else {
		$rand_name = $name;
	}

	return $rand_name;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_validate_online_models_cs($name, $category)
{
	if (IS_MULTI){
		$online_file = WPBD_PATH . '/data/online_14.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$model_array = array();
		$datac = array();
		$count = 0;
		$result = file_get_contents($online_file);

		// Parse XML file
		$datac = json_decode($result, true);
		$performers = $datac['results'];

		if (!empty($performers)){
			foreach($performers as $items){
				if(isset($items['name']) && $count < 10000){

					$parts = parse_url($items[link]);
					parse_str($parts['query'], $query);

					$model_array[] = array (
						'Name' => strtolower($query['model']), 
						'Gender' => $items['gender']);

					if(strtolower($query['model']) == strtolower($name)){
						return true;
					}

					$count++;
				}
			}
		}
	}

	$name_array = array();
	$model_array = array_filter($model_array);
	foreach($model_array as $list){
		if (cb_convert_categories_xc($category, $list)){
			$name_array[] = $list['Name'];
		}
	}

	if (count($name_array) > 0 && !in_array($name, $name_array)){
		$rand_keys = array_rand($name_array, 1);
		$rand_name = $name_array[$rand_keys];
	}
	else {
		$rand_name = $name;
	}

	return $rand_name;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_validate_online_models_sc($name, $category)
{
	if (IS_MULTI){
		$online_file = WPBD_PATH . '/data/online_15.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$model_array = array();
		$datac = array();
		$count = 0;
		$result = file_get_contents($online_file);

		// Parse XML file
		$datac = json_decode($result, true);
		$performers = $datac['models'];

		if (!empty($performers)){
			foreach($performers as $items){
				if(isset($items['username']) && $count < 10000){

					$model_array[] = array (
						'Name' => $items['username'], 
						'Gender' => $items['gender']);

					if(strtolower($items['username']) == strtolower($name)){
						return true;
					}

					$count++;
				}
			}
		}
	}

	$name_array = array();
	$model_array = array_filter($model_array);
	foreach($model_array as $list){
		if (cb_convert_categories_xc($category, $list)){
			$name_array[] = $list['Name'];
		}
	}

	if (count($name_array) > 0 && !in_array($name, $name_array)){
		$rand_keys = array_rand($name_array, 1);
		$rand_name = $name_array[$rand_keys];
	}
	else {
		$rand_name = $name;
	}

	return $rand_name;
}


?>