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

function cb_build_affiliate_url($script_details, $type, $program_type)
{
	// Set variables
	$program_type = $script_details['program_type'];
	$affiliate_url = $script_details['affiliate_url'];

	// Set cam site
	switch($script_details['cam_site']){

	// Bongacams
	case '2':

		switch($type){

		case 'program':

			switch($program_type){

			case '1':
				$gallery_click_link = 'http://tools.bongacams.com/promo.php?type=direct_link&c=' . $affiliate_url . '&model1_name=';
				break;

			default:
				$gallery_click_link = 'http://tools.bongacams.com/promo.php?type=direct_link&c=' . $affiliate_url . '&model1_name=';
				break;

			}

			// Use HTTPS
			if ($script_details['use_https'] == 1) {
				$gallery_click_link = str_replace('http:', 'https:', $gallery_click_link);
			}

			break;
		}
		break;
	
	// LiveJasmin
	case '3':

		switch($program_type){

		case '1':
			$gallery_click_link = 'http://jmp.awempire.com/?siteId=jasmin&categoryName=&pageName=freechat&performerName=MODEL_NAME&prm[psid]=' . $affiliate_url . '&prm[pstool]=205_1&prm[psprogram]=pps&prm[campaign_id]=&subAffId={SUBAFFID}';
			break;

		case '2':
			$gallery_click_link = 'http://jmp.awempire.com/?siteId=jasmin&categoryName=&pageName=freechat&performerName=MODEL_NAME&prm[psid]=' . $affiliate_url . '&prm[pstool]=205_1&prm[psprogram]=revs&prm[campaign_id]=&subAffId={SUBAFFID}';
			break;
		}

		// Use HTTPS
		if ($script_details['use_https'] == 1) {
			$gallery_click_link = str_replace('http:', 'https:', $gallery_click_link);
		}

		break;

	// Cameraboys
	case '10':

		switch($program_type){

		case '1':
			$gallery_click_link = 'http://jmp.awempire.com/?siteId=cmb&categoryName=&pageName=freechat&performerName=MODEL_NAME&prm[psid]=' . $affiliate_url . '&prm[pstool]=205_1&prm[psprogram]=pps&prm[campaign_id]=&subAffId={SUBAFFID}';
			break;

		case '2':
			$gallery_click_link = 'http://jmp.awempire.com/?siteId=cmb&categoryName=&pageName=freechat&performerName=MODEL_NAME&prm[psid]=' . $affiliate_url . '&prm[pstool]=205_1&prm[psprogram]=revs&prm[campaign_id]=&subAffId={SUBAFFID}';
			break;
		}

		// Use HTTPS
		if ($script_details['use_https'] == 1) {
			$gallery_click_link = str_replace('http:', 'https:', $gallery_click_link);
		}

		break;

	// MyTrannycams
	case '11':

		switch($program_type){

		case '1':
			$gallery_click_link = 'http://jmp.awempire.com/?siteId=myt&categoryName=&pageName=freechat&performerName=MODEL_NAME&prm[psid]=' . $affiliate_url . '&prm[pstool]=205_1&prm[psprogram]=pps&prm[campaign_id]=&subAffId={SUBAFFID}';
			break;

		case '2':
			$gallery_click_link = 'http://jmp.awempire.com/?siteId=myt&categoryName=&pageName=freechat&performerName=MODEL_NAME&prm[psid]=' . $affiliate_url . '&prm[pstool]=205_1&prm[psprogram]=revs&prm[campaign_id]=&subAffId={SUBAFFID}';
			break;
		}

		// Use HTTPS
		if ($script_details['use_https'] == 1) {
			$gallery_click_link = str_replace('http:', 'https:', $gallery_click_link);
		}

		break;

	// Maturescam
	case '12':

		switch($program_type){

		case '1':
			$gallery_click_link = 'http://jmp.awempire.com/?siteId=mtc&categoryName=&pageName=freechat&performerName=MODEL_NAME&prm[psid]=' . $affiliate_url . '&prm[pstool]=205_1&prm[psprogram]=pps&prm[campaign_id]=&subAffId={SUBAFFID}';
			break;

		case '2':
			$gallery_click_link = 'http://jmp.awempire.com/?siteId=mtc&categoryName=&pageName=freechat&performerName=MODEL_NAME&prm[psid]=' . $affiliate_url . '&prm[pstool]=205_1&prm[psprogram]=revs&prm[campaign_id]=&subAffId={SUBAFFID}';
			break;
		}

		// Use HTTPS
		if ($script_details['use_https'] == 1) {
			$gallery_click_link = str_replace('http:', 'https:', $gallery_click_link);
		}

		break;

	// Livesexasian
	case '13':

		switch($program_type){

		case '1':
			$gallery_click_link = 'http://jmp.awempire.com/?siteId=las&categoryName=&pageName=freechat&performerName=MODEL_NAME&prm[psid]=' . $affiliate_url . '&prm[pstool]=205_1&prm[psprogram]=pps&prm[campaign_id]=&subAffId={SUBAFFID}';
			break;

		case '2':
			$gallery_click_link = 'http://jmp.awempire.com/?siteId=las&categoryName=&pageName=freechat&performerName=MODEL_NAME&prm[psid]=' . $affiliate_url . '&prm[pstool]=205_1&prm[psprogram]=revs&prm[campaign_id]=&subAffId={SUBAFFID}';
			break;
		}

		// Use HTTPS
		if ($script_details['use_https'] == 1) {
			$gallery_click_link = str_replace('http:', 'https:', $gallery_click_link);
		}

		break;

	// Imlive
	case '4':

		switch($program_type){

		case '702':
			$gallery_click_link = 'http://imlive.com/wmaster.ashx?origin=2&h=MODEL_NAME&queryid=1&cdnpriority=1&wid=' . $affiliate_url . '&linkid=702&promocode=BCODEL0000053_00000&from=freevideo4&EnableOfflineActiveStorage=False';
			break;

		case '701':
			$gallery_click_link = 'http://imlive.com/wmaster.ashx?origin=2&h=MODEL_NAME&queryid=1&cdnpriority=1&wid=' . $affiliate_url . '&linkid=701&promocode=BCODEL0000053_00000&from=freevideo4&EnableOfflineActiveStorage=False';
			break;

		case '1036':
			$gallery_click_link = 'http://imlive.com/wmaster.ashx?origin=2&h=MODEL_NAME&queryid=1&cdnpriority=1&wid=' . $affiliate_url . '&linkid=1036&promocode=BCODEL0000053_00000&from=freevideo4&EnableOfflineActiveStorage=False';
			break;
		}

		// Use HTTPS
		if ($script_details['use_https'] == 1) {
			$gallery_click_link = str_replace('http:', 'https:', $gallery_click_link);
		}

		break;

	// Streamate
	case '5':

		// Set URL
		$gallery_click_link = 'http://www.streamate.com/cam/MODEL_NAME/?AFNO=' . $affiliate_url . '&UHNSMTY=303';

		// Use HTTPS
		if ($settings_details['use_https'] == 1) {
			$gallery_click_link = str_replace('http:', 'https:', $gallery_click_link);
		}

		break;

	// Streamen
	case '8':

		// Set URL
		$gallery_click_link = 'http://www.streamen.com/cam/MODEL_NAME/?AFNO=' . $affiliate_url . '&UHNSMTY=303';

		// Use HTTPS
		if ($settings_details['use_https'] == 1) {
			$gallery_click_link = str_replace('http:', 'https:', $gallery_click_link);
		}

		break;

	// TSmate
	case '9':

		// Set URL
		$gallery_click_link = 'http://www.tsmate.com/cam/MODEL_NAME/?AFNO=' . $affiliate_url . '&UHNSMTY=303';

		// Use HTTPS
		if ($settings_details['use_https'] == 1) {
			$gallery_click_link = str_replace('http:', 'https:', $gallery_click_link);
		}

		break;

	// Xlovecam
	case '7':

		$gallery_click_link = 'https://www.xlovecam.com/prm/xmllink/?id_affilie=' . $affiliate_url . '&p=modred&nick=';
		break;

	// Camsoda
	case '14':

		switch($program_type){

		// PPS
		case '1':
			$gallery_click_link = 'https://www.camsoda.com/enter.php?model=MODEL_NAME&type=pps&id=' . $affiliate_url . '';
			break;

		// REVS
		case '2':
			$gallery_click_link = 'https://www.camsoda.com/enter.php?model=MODEL_NAME&type=revs&id=' . $affiliate_url . '';
			break;

		// PPL
		case '3':
			$gallery_click_link = 'https://www.camsoda.com/enter.php?model=MODEL_NAME&type=pov&id=' . $affiliate_url . '';
			break;
		}

		// Use HTTPS
		if ($settings_details['use_https'] == 1) {
			$gallery_click_link = str_replace('http:', 'https:', $gallery_click_link);
		}
		break;

	// Stripchat
	case '15':

		$gallery_click_link = 'https://go.stripchat.com/?userId=' . $affiliate_url . '&path=/MODEL_NAME';
		break;
	}

	return $gallery_click_link;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_affiliate_img_link($settings_details, $data, $model_name)
{
	// Set cam site
	switch($settings_details['cam_site']){

	// Chaturbate & Camgasm
	case '1':
	case '6':

		// Set program
		if ($settings_details['select_aggregator'] == 1) {

			if (!empty($settings_details['tracking_code'])) {
				$gallery_click_link = $settings_details['white_label_url'] . $model_name . '/?track=' . $settings_details['tracking_code'];
			}
			else {
				$gallery_click_link = $settings_details['white_label_url'] . $model_name . '/';
			}
		}
		else if ($settings_details['select_aggregator'] == 2) {

			switch($settings_details['program_type']){
			case '1':
				$gallery_click_link = $data['model_bio_chat_room_url'];
				break;

			case '2':
				$gallery_click_link = $data['model_bio_chat_room_url_revshare'];
				break;
			}
		}
		break;

	// Bongacams
	case '2':

		// Set program
		if ($settings_details['select_aggregator'] == 1) {
			$gallery_click_link = $settings_details['white_label_url'] . $model_name;
		}
		else if ($settings_details['select_aggregator'] == 2) {

			$gallery_click_link = $data['model_bio_chat_room_url_revshare'];

			// Use HTTPS
			if ($settings_details['use_https'] == 1) {
				$gallery_click_link = str_replace('http:', 'https:', $gallery_click_link);
			}
		}
		break;

	// LiveJasmin
	case '3':

		// Set program
		if ($settings_details['select_aggregator'] == 1) {
			$gallery_click_link = $settings_details['white_label_url'] . 'chat/' . $model_name . '';
		}
		else if ($settings_details['select_aggregator'] == 2) {

			switch($settings_details['program_type']){
			case '1':
				$gallery_click_link = 'http://jmp.awempire.com/?siteId=jasmin&categoryName=&pageName=freechat&performerName=' . $model_name . '&prm[psid]=' . $settings_details['affiliate_url'] . '&prm[pstool]=205_1&prm[psprogram]=pps&prm[campaign_id]=&subAffId={SUBAFFID}';
				break;

			case '2':
				$gallery_click_link = 'http://jmp.awempire.com/?siteId=jasmin&categoryName=&pageName=freechat&performerName=' . $model_name . '&prm[psid]=' . $settings_details['affiliate_url'] . '&prm[pstool]=205_1&prm[psprogram]=revs&prm[campaign_id]=&subAffId={SUBAFFID}';
				break;
			}

			// Use HTTPS
			if ($settings_details['use_https'] == 1) {
				$gallery_click_link = str_replace('http:', 'https:', $gallery_click_link);
			}
		}
		break;

	// Cameraboys
	case '10':

		// Set program
		if ($settings_details['select_aggregator'] == 1) {
			$gallery_click_link = $settings_details['white_label_url'] . 'chat/' . $model_name . '';
		}
		else if ($settings_details['select_aggregator'] == 2) {

			switch($settings_details['program_type']){
			case '1':
				$gallery_click_link = 'http://jmp.awempire.com/?siteId=cmb&categoryName=&pageName=freechat&performerName=' . $model_name . '&prm[psid]=' . $settings_details['affiliate_url'] . '&prm[pstool]=205_1&prm[psprogram]=pps&prm[campaign_id]=&subAffId={SUBAFFID}';
				break;

			case '2':
				$gallery_click_link = 'http://jmp.awempire.com/?siteId=cmb&categoryName=&pageName=freechat&performerName=' . $model_name . '&prm[psid]=' . $settings_details['affiliate_url'] . '&prm[pstool]=205_1&prm[psprogram]=revs&prm[campaign_id]=&subAffId={SUBAFFID}';
				break;
			}

			// Use HTTPS
			if ($settings_details['use_https'] == 1) {
				$gallery_click_link = str_replace('http:', 'https:', $gallery_click_link);
			}
		}
		break;

	// MyTrannycams
	case '11':

		// Set program
		if ($settings_details['select_aggregator'] == 1) {
			$gallery_click_link = $settings_details['white_label_url'] . 'chat/' . $model_name . '';
		}
		else if ($settings_details['select_aggregator'] == 2) {

			switch($settings_details['program_type']){
			case '1':
				$gallery_click_link = 'http://jmp.awempire.com/?siteId=myt&categoryName=&pageName=freechat&performerName=' . $model_name . '&prm[psid]=' . $settings_details['affiliate_url'] . '&prm[pstool]=205_1&prm[psprogram]=pps&prm[campaign_id]=&subAffId={SUBAFFID}';
				break;

			case '2':
				$gallery_click_link = 'http://jmp.awempire.com/?siteId=myt&categoryName=&pageName=freechat&performerName=' . $model_name . '&prm[psid]=' . $settings_details['affiliate_url'] . '&prm[pstool]=205_1&prm[psprogram]=revs&prm[campaign_id]=&subAffId={SUBAFFID}';
				break;
			}

			// Use HTTPS
			if ($settings_details['use_https'] == 1) {
				$gallery_click_link = str_replace('http:', 'https:', $gallery_click_link);
			}
		}
		break;

	// Maturescam
	case '12':

		// Set program
		if ($settings_details['select_aggregator'] == 1) {
			$gallery_click_link = $settings_details['white_label_url'] . 'chat/' . $model_name . '';
		}
		else if ($settings_details['select_aggregator'] == 2) {

			switch($settings_details['program_type']){
			case '1':
				$gallery_click_link = 'http://jmp.awempire.com/?siteId=mtc&categoryName=&pageName=freechat&performerName=' . $model_name . '&prm[psid]=' . $settings_details['affiliate_url'] . '&prm[pstool]=205_1&prm[psprogram]=pps&prm[campaign_id]=&subAffId={SUBAFFID}';
				break;

			case '2':
				$gallery_click_link = 'http://jmp.awempire.com/?siteId=mtc&categoryName=&pageName=freechat&performerName=' . $model_name . '&prm[psid]=' . $settings_details['affiliate_url'] . '&prm[pstool]=205_1&prm[psprogram]=revs&prm[campaign_id]=&subAffId={SUBAFFID}';
				break;
			}

			// Use HTTPS
			if ($settings_details['use_https'] == 1) {
				$gallery_click_link = str_replace('http:', 'https:', $gallery_click_link);
			}
		}
		break;

	// Livesexasian
	case '13':

		// Set program
		if ($settings_details['select_aggregator'] == 1) {
			$gallery_click_link = $settings_details['white_label_url'] . 'chat/' . $model_name . '';
		}
		else if ($settings_details['select_aggregator'] == 2) {

			switch($settings_details['program_type']){
			case '1':
				$gallery_click_link = 'http://jmp.awempire.com/?siteId=las&categoryName=&pageName=freechat&performerName=' . $model_name . '&prm[psid]=' . $settings_details['affiliate_url'] . '&prm[pstool]=205_1&prm[psprogram]=pps&prm[campaign_id]=&subAffId={SUBAFFID}';
				break;

			case '2':
				$gallery_click_link = 'http://jmp.awempire.com/?siteId=las&categoryName=&pageName=freechat&performerName=' . $model_name . '&prm[psid]=' . $settings_details['affiliate_url'] . '&prm[pstool]=205_1&prm[psprogram]=revs&prm[campaign_id]=&subAffId={SUBAFFID}';
				break;
			}

			// Use HTTPS
			if ($settings_details['use_https'] == 1) {
				$gallery_click_link = str_replace('http:', 'https:', $gallery_click_link);
			}
		}
		break;

	// Imlive
	case '4':

		// Set program
		if ($settings_details['select_aggregator'] == 1) {
			$gallery_click_link = $settings_details['white_label_url'] . 'free-videochat/' . $model_name . '';
		}
		else if ($settings_details['select_aggregator'] == 2) {
			switch($settings_details['program_type']){

			case '702':
				$gallery_click_link = 'http://imlive.com/wmaster.ashx?origin=2&h=' . $data['BHID'] . '&queryid=1&cdnpriority=1&wid=' . $settings_details['affiliate_url'] . '&linkid=702&promocode=BCODEL0000053_00000&from=freevideo4&EnableOfflineActiveStorage=False';
				break;

			case '701':
				$gallery_click_link = 'http://imlive.com/wmaster.ashx?origin=2&h=' . $data['BHID'] . '&queryid=1&cdnpriority=1&wid=' . $settings_details['affiliate_url'] . '&linkid=701&promocode=BCODEL0000053_00000&from=freevideo4&EnableOfflineActiveStorage=False';
				break;

			case '1036':
				$gallery_click_link = 'http://imlive.com/wmaster.ashx?origin=2&h=' . $data['BHID'] . '&queryid=1&cdnpriority=1&wid=' . $settings_details['affiliate_url'] . '&linkid=1036&promocode=BCODEL0000053_00000&from=freevideo4&EnableOfflineActiveStorage=False';
				break;
			}

			// Use HTTPS
			if ($settings_details['use_https'] == 1) {
				$gallery_click_link = str_replace('http:', 'https:', $gallery_click_link);
			}
		}
		break;

	// Streamate
	case '5':

		// Set program
		if ($settings_details['select_aggregator'] == 1) {
			$gallery_click_link = $settings_details['white_label_url'] . 'cam/' . $model_name . '/';
		}
		else if ($settings_details['select_aggregator'] == 2) {

			$gallery_click_link = 'http://www.streamate.com/cam/' . $model_name . '/' . '?AFNO=' . $settings_details['affiliate_url'] . '&UHNSMTY=303';

			// Use HTTPS
			if ($settings_details['use_https'] == 1) {
				$gallery_click_link = str_replace('http:', 'https:', $gallery_click_link);
			}
		}
		break;

	// Streamen
	case '8':

		// Set program
		if ($settings_details['select_aggregator'] == 1) {
			$gallery_click_link = $settings_details['white_label_url'] . 'cam/' . $model_name . '/';
		}
		else if ($settings_details['select_aggregator'] == 2) {

			$gallery_click_link = 'http://www.streamen.com/cam/' . $model_name . '/' . '?AFNO=' . $settings_details['affiliate_url'] . '&UHNSMTY=303';

			// Use HTTPS
			if ($settings_details['use_https'] == 1) {
				$gallery_click_link = str_replace('http:', 'https:', $gallery_click_link);
			}
		}
		break;

	// TSmate
	case '9':

		// Set program
		if ($settings_details['select_aggregator'] == 1) {
			$gallery_click_link = $settings_details['white_label_url'] . 'cam/' . $model_name . '/';
		}
		else if ($settings_details['select_aggregator'] == 2) {

			$gallery_click_link = 'http://www.tsmate.com/cam/' . $model_name . '/' . '?AFNO=' . $settings_details['affiliate_url'] . '&UHNSMTY=303';

			// Use HTTPS
			if ($settings_details['use_https'] == 1) {
				$gallery_click_link = str_replace('http:', 'https:', $gallery_click_link);
			}
		}
		break;

	// Xlovecam
	case '7':

		// Set program
		if ($settings_details['select_aggregator'] == 1) {
			$gallery_click_link = $settings_details['white_label_url'] . '' . $model_name . '/livechat';
		}
		else if ($settings_details['select_aggregator'] == 2) {

			$gallery_click_link = 'https://www.xlovecam.com/prm/xmllink/?id_affilie=' . $settings_details['affiliate_url'] . '&p=modred&nick=' . $model_name . '';
		}
		break;

	// Camsoda
	case '14':

		// Set program
		if ($settings_details['select_aggregator'] == 1) {

			if (!empty($settings_details['tracking_code'])) {
				$gallery_click_link = $settings_details['white_label_url'] . $model_name . '/?track=' . $settings_details['tracking_code'];
			}
			else {
				$gallery_click_link = $settings_details['white_label_url'] . $model_name . '/';
			}
		}
		else if ($settings_details['select_aggregator'] == 2) {

			switch($settings_details['program_type']){

			// PPS
			case '1':
				$gallery_click_link = 'https://www.camsoda.com/enter.php?model=' . $model_name . '&type=pps&id=' . $settings_details['affiliate_url'] . '';
				break;

			// REVS
			case '2':
				$gallery_click_link = 'https://www.camsoda.com/enter.php?model=' . $model_name . '&type=revs&id=' . $settings_details['affiliate_url'] . '';
				break;

			// PPL
			case '3':
				$gallery_click_link = 'https://www.camsoda.com/enter.php?model=' . $model_name . '&type=pov&id=' . $settings_details['affiliate_url'] . '';
				break;
			}
		}
		break;

	// Stripchat
	case '15':

		// Set program
		if ($settings_details['select_aggregator'] == 1) {
			$gallery_click_link = $settings_details['white_label_url'] . '' . $model_name . '/livechat';
		}
		else if ($settings_details['select_aggregator'] == 2) {
			$gallery_click_link = 'https://go.stripchat.com/?userId=' . $settings_details['affiliate_url'] . '&path=/' . $model_name . '';
		}
		break;
	}

	return $gallery_click_link;
}

?>