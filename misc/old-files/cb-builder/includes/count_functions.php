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

function cb_main_online_model_snippet($category, $settings_details) 
{
	// Set geo detect	
	global $country_code;
	global $country_region;

	if ($settings_details['cam_site'] == 3 || $settings_details['cam_site'] == 10 || 
	$settings_details['cam_site'] == 11 || $settings_details['cam_site'] == 12 || $settings_details['cam_site'] == 13){
		$country_data = cb_get_country_code();
		$country_code = $country_data['geo_country'];
		$country_region = $country_data['region'];
	}

	global $maindb;
	global $count;
	global $model_category;
	global $array_model;
	global $array_catego_gender;
	global $queries;
	global $is_multi;
	global $use_id;

	// [0] -  Select mu settings
	$mures = mysqli_query($maindb, "SELECT is_multi, use_id FROM mu_settings WHERE entry_id='1'");
	$mu_detail = mysqli_fetch_assoc($mures);
	$is_multi = $mu_detail['is_multi'];
	$use_id = $mu_detail['use_id'];

	// [1] -  Select model array
	$array_model = array();
	$cntres = mysqli_query($maindb, "SELECT model_name FROM cb_rejected_models WHERE cam_site='$settings_details[cam_site]'");
	while ($model_detail = mysqli_fetch_array($cntres)) {
		$array_model[] = $model_detail['model_name'];
	}

	// [2] -  Select cat targeting
	$array_catego_gender = array();
	$array_catego_name = array();
	$catres = mysqli_query($maindb, "SELECT targeting_category, category_gender FROM cb_display_targeting WHERE cam_site='$settings_details[cam_site]'");
	while ($cat_detail = mysqli_fetch_array($catres)) {
		$array_catego_gender[] = $cat_detail['category_gender'];
		$array_catego_name[] = $cat_detail['targeting_category'];
	}

	// Validate cat targeting
	$check_categories = 0;
	if (count($array_catego_name) > 0) {
		$i = 0;
		$check_categories = 1;
		$num_items = count($array_catego_name);
		foreach($array_catego_name as $items){
  			if(++$i === $num_items) {
 				$q .= "model_category='$items'";
  			}
			else {
				$q .= "model_category='$items' OR ";
  			}
		}

		$queries = "AND " . "({$q})";
	}
	else {
 		$queries = "";
	}

	switch($settings_details['cam_site']) {

	// Chaturbate & Camgasm
	case '1':
	case '6':

		if (empty($category)) {
			$count = cb_count_online_models_cb('all', $array_model, $array_catego_gender);
		}
		else if (!empty($category)) {

			switch($category) {
			case 'female':
				$model_category = 'f';
				$count = cb_count_online_models_cb('f', $array_model, '');
				break;

			case 'male':
				$model_category = 'm';
				$count = cb_count_online_models_cb('m', $array_model, '');
				break;

			case 'couple':
				$model_category = 'c';
				$count = cb_count_online_models_cb('c', $array_model, '');
				break;

			case 'trans':
				$model_category = 's';
				$count = cb_count_online_models_cb('s', $array_model, '');
				break;
			}
		}
		break;

	// Bongacams
	case '2':

		if (empty($category)) {
			$count = cb_count_online_models_bc('all', $array_model, $array_catego_gender);
		}
		else if (!empty($category)) {

			switch($category) {

			case 'females':
				$model_category = 'Female';
				$count = cb_count_online_models_bc('females', $array_model, '');
				break;

			case 'lesbians':
				$model_category = 'Couple Female + Female';
				$count = cb_count_online_models_bc('lesbians', $array_model, '');
				break;

			case 'couples':
				$model_category = 'Couple Female + Male';
				$count = cb_count_online_models_bc('couples', $array_model, '');
				break;

			case 'males':
				$model_category = 'Males';
				$count = cb_count_online_models_bc('males', $array_model, '');
				break;

			case 'male-couples':
				$model_category = 'Couple Male + Male';
				$count = cb_count_online_models_bc('male-couples', $array_model, '');
				break;

			case 'transsexuals':
				$model_category = 'Trans';
				$count = cb_count_online_models_bc('transsexuals', $array_model, '');
				break;

			case 'transsexual-couples':
				$model_category = 'Couple Trans + Trans';
				$count = cb_count_online_models_bc('transsexual-couples', $array_model, '');
				break;
			}
		}
		break;

	// LiveJasmin
	case '3':
	case '10':
	case '11':
	case '12':

		if (empty($category)) {
			$count = cb_count_online_models_lj('all', $array_model, $array_catego_gender, $settings_details['cam_site']);
		}
		else if (!empty($category)) {

			// Set gender
			switch($category) {
			case 'girl':
				$model_category = 'girl';
				$count = cb_count_online_models_lj('girl', $array_model, '', $settings_details['cam_site']);
				break;

			case 'hot-flirt':
				$model_category = 'hot flirt';
				$count = cb_count_online_models_lj('hot-flirt', $array_model, '', $settings_details['cam_site']);
				break;

			case 'soul-mate':
				$model_category = 'soul mate';
				$count = cb_count_online_models_lj('soul-mate', $array_model, '', $settings_details['cam_site']);
				break;

			case 'lesbian':
				$model_category = 'lesbian';
				$count = cb_count_online_models_lj('lesbian', $array_model, '', $settings_details['cam_site']);
				break;

			case 'mature-woman':
				$model_category = 'mature';
				$count = cb_count_online_models_lj('mature-woman', $array_model, '', $settings_details['cam_site']);
				break;

			case 'fetish':
				$model_category = 'fetish';
				$count = cb_count_online_models_lj('fetish', $array_model, '', $settings_details['cam_site']);
				break;

			case 'couple':
				$model_category = 'couple';
				$count = cb_count_online_models_lj('couple', $array_model, '', $settings_details['cam_site']);
				break;

			case 'boy-for-girl':
				$model_category = 'boy';
				$count = cb_count_online_models_lj('boy-for-girl', $array_model, '', $settings_details['cam_site']);
				break;

			case 'gay':
				$model_category = 'gay';
				$count = cb_count_online_models_lj('gay', $array_model, '', $settings_details['cam_site']);
				break;

			case 'transgendered':
				$model_category = 'transgender';
				$count = cb_count_online_models_lj('transgendered', $array_model, '', $settings_details['cam_site']);
				break;
			}
		}
		break;

	// Livesexasian
	case '13':

		if (empty($category)) {
			$count = cb_count_online_models_lvsa('all', $array_model, $array_catego_gender);
		}
		else if (!empty($category)) {

			// Set gender
			switch($category) {
			case 'girl':
				$model_category = 'girl';
				$count = cb_count_online_models_lvsa('girl', $array_model, '');
				break;

			case 'hot-flirt':
				$model_category = 'hot flirt';
				$count = cb_count_online_models_lvsa('hot-flirt', $array_model, '');
				break;

			case 'soul-mate':
				$model_category = 'soul mate';
				$count = cb_count_online_models_lvsa('soul-mate', $array_model, '');
				break;

			case 'lesbian':
				$model_category = 'lesbian';
				$count = cb_count_online_models_lvsa('lesbian', $array_model, '');
				break;

			case 'mature-woman':
				$model_category = 'mature';
				$count = cb_count_online_models_lvsa('mature-woman', $array_model, '');
				break;

			case 'fetish':
				$model_category = 'fetish';
				$count = cb_count_online_models_lvsa('fetish', $array_model, '');
				break;

			case 'couple':
				$model_category = 'couple';
				$count = cb_count_online_models_lvsa('couple', $array_model, '');
				break;

			case 'boy-for-girl':
				$model_category = 'boy';
				$count = cb_count_online_models_lvsa('boy-for-girl', $array_model, '');
				break;

			case 'gay':
				$model_category = 'gay';
				$count = cb_count_online_models_lvsa('gay', $array_model, '');
				break;

			case 'transgendered':
				$model_category = 'transgender';
				$count = cb_count_online_models_lvsa('transgendered', $array_model, '');
				break;
			}
		}
		break;

	// ImLive
	case '4':

		if (empty($category)) {
			$count = cb_count_online_models_il('all', $array_model, $array_catego_gender);
		}
		else if (!empty($category)) {

			// Set gender
			switch($category) {
			case 'amateurs':
				$model_category = 'amateurs';
				$count = cb_count_online_models_il('amateurs', $array_model, '');
				break;

			case 'lesbians':
				$model_category = 'lesbians';
				$count = cb_count_online_models_il('lesbians', $array_model, '');
				break;

			case 'asians':
				$model_category = 'asians';
				$count = cb_count_online_models_il('asians', $array_model, '');
				break;

			case 'black':
				$model_category = 'black';
				$count = cb_count_online_models_il('black', $array_model, '');
				break;

			case 'fetish':
				$model_category = 'fetish';
				$count = cb_count_online_models_il('fetish', $array_model, '');
				break;

			case 'tranny':
				$model_category = 'tranny';
				$count = cb_count_online_models_il('tranny', $array_model, '');
				break;

			case 'hardcore':
				$model_category = 'hardcore';
				$count = cb_count_online_models_il('hardcore', $array_model, '');
				break;

			case 'gay':
				$model_category = 'gay';
				$count = cb_count_online_models_il('gay', $array_model, '');
				break;

			case 'boobs':
				$model_category = 'boobs';
				$count = cb_count_online_models_il('boobs', $array_model, '');
				break;

			case 'bbw':
				$model_category = 'bbw';
				$count = cb_count_online_models_il('bbw', $array_model, '');
				break;

			case 'milf':
				$model_category = 'milf';
				$count = cb_count_online_models_il('milf', $array_model, '');
				break;

			case 'coeds':
				$model_category = 'coeds';
				$count = cb_count_online_models_il('coeds', $array_model, '');
				break;

			case 'latina':
				$model_category = 'latina';
				$count = cb_count_online_models_il('latina', $array_model, '');
				break;

			case 'indian':
				$model_category = 'indian';
				$count = cb_count_online_models_il('indian', $array_model, '');
				break;
			}
		}
		break;

	// Streamate
	case '5':
	case '8':
	case '9':

		if (empty($category)) {
			$count = cb_count_online_models_sm('all', $array_model, $array_catego_gender, $settings_details['cam_site']);
		}
		else if (!empty($category)) {

			// Set gender
			switch($category) {

			case 'asian-girls':
				$model_category = 'asian-girls';
				$count = cb_count_online_models_sm('asian-girls', $array_model, '', $settings_details['cam_site']);
				break;

			case 'anal-sex':
				$model_category = 'anal-sex';
				$count = cb_count_online_models_sm('anal-sex', $array_model, '', $settings_details['cam_site']);
				break;

			case 'babes':
				$model_category = 'babes';
				$count = cb_count_online_models_sm('babes', $array_model, '', $settings_details['cam_site']);
				break;

			case 'bbw':
				$model_category = 'bbw';
				$count = cb_count_online_models_sm('bbw', $array_model, '', $settings_details['cam_site']);
				break;

			case 'big-tits':
				$model_category = 'big-tits';
				$count = cb_count_online_models_sm('big-tits', $array_model, '', $settings_details['cam_site']);
				break;

			case 'blonde-girls':
				$model_category = 'blonde-girls';
				$count = cb_count_online_models_sm('blonde-girls', $array_model, '', $settings_details['cam_site']);
				break;

			case 'bondage':
				$model_category = 'bondage';
				$count = cb_count_online_models_sm('bondage', $array_model, '', $settings_details['cam_site']);
				break;

			case 'brunette-girls':
				$model_category = 'brunette-girls';
				$count = cb_count_online_models_sm('brunette-girls', $array_model, '', $settings_details['cam_site']);
				break;

			case 'co-eds':
				$model_category = 'co-eds';
				$count = cb_count_online_models_sm('co-eds', $array_model, '', $settings_details['cam_site']);
				break;

			case 'straight-couples':
				$model_category = 'straight-couples';
				$count = cb_count_online_models_sm('straight-couples', $array_model, '', $settings_details['cam_site']);
				break;

			case 'curvy':
				$model_category = 'curvy';
				$count = cb_count_online_models_sm('curvy', $array_model, '', $settings_details['cam_site']);
				break;

			case 'ebony-girls':
				$model_category = 'ebony-girls';
				$count = cb_count_online_models_sm('ebony-girls', $array_model, '', $settings_details['cam_site']);
				break;

			case 'feet-fetish':
				$model_category = 'feet-fetish';
				$count = cb_count_online_models_sm('feet-fetish', $array_model, '', $settings_details['cam_site']);
				break;

			case 'granny':
				$model_category = 'granny';
				$count = cb_count_online_models_sm('granny', $array_model, '', $settings_details['cam_site']);
				break;

			case 'group-sex':
				$model_category = 'group-sex';
				$count = cb_count_online_models_sm('group-sex', $array_model, '', $settings_details['cam_site']);
				break;

			case 'hairy-girls':
				$model_category = 'hairy-girls';
				$count = cb_count_online_models_sm('hairy-girls', $array_model, '', $settings_details['cam_site']);
				break;

			case 'housewives':
				$model_category = 'housewives';
				$count = cb_count_online_models_sm('housewives', $array_model, '', $settings_details['cam_site']);
				break;

			case 'huge-tits':
				$model_category = 'huge-tits';
				$count = cb_count_online_models_sm('huge-tits', $array_model, '', $settings_details['cam_site']);
				break;

			case 'latin-girls':
				$model_category = 'latin-girls';
				$count = cb_count_online_models_sm('latin-girls', $array_model, '', $settings_details['cam_site']);
				break;

			case 'leather':
				$model_category = 'leather';
				$count = cb_count_online_models_sm('leather', $array_model, '', $settings_details['cam_site']);
				break;

			case 'lesbian-couples':
				$model_category = 'lesbian-couples';
				$count = cb_count_online_models_sm('lesbian-couples', $array_model, '', $settings_details['cam_site']);
				break;

			case 'mature-women':
				$model_category = 'mature-women';
				$count = cb_count_online_models_sm('mature-women', $array_model, '', $settings_details['cam_site']);
				break;

			case 'medium-tits':
				$model_category = 'medium-tits';
				$count = cb_count_online_models_sm('medium-tits', $array_model, '', $settings_details['cam_site']);
				break;

			case 'muscle-girls':
				$model_category = 'muscle-girls';
				$count = cb_count_online_models_sm('muscle-girls', $array_model, '', $settings_details['cam_site']);
				break;

			case 'girlfriends':
				$model_category = 'girlfriends';
				$count = cb_count_online_models_sm('girlfriends', $array_model, '', $settings_details['cam_site']);
				break;

			case 'petite-girls':
				$model_category = 'petite-girls';
				$count = cb_count_online_models_sm('petite-girls', $array_model, '', $settings_details['cam_site']);
				break;

			case 'pornstars':
				$model_category = 'pornstars';
				$count = cb_count_online_models_sm('pornstars', $array_model, '', $settings_details['cam_site']);
				break;

			case 'pregnant-women':
				$model_category = 'pregnant-women';
				$count = cb_count_online_models_sm('pregnant-women', $array_model, '', $settings_details['cam_site']);
				break;

			case 'redhead-girls':
				$model_category = 'redhead-girls';
				$count = cb_count_online_models_sm('redhead-girls', $array_model, '', $settings_details['cam_site']);
				break;

			case 'shaved':
				$model_category = 'shaved';
				$count = cb_count_online_models_sm('shaved', $array_model, '', $settings_details['cam_site']);
				break;

			case 'small-tits':
				$model_category = 'small-tits';
				$count = cb_count_online_models_sm('small-tits', $array_model, '', $settings_details['cam_site']);
				break;

			case 'smoking-cigars':
				$model_category = 'smoking-cigars';
				$count = cb_count_online_models_sm('smoking-cigars', $array_model, '', $settings_details['cam_site']);
				break;

			case 'teen-girls':
				$model_category = 'teen-girls';
				$count = cb_count_online_models_sm('teen-girls', $array_model, '', $settings_details['cam_site']);
				break;

			case 'girls-with-toys':
				$model_category = 'girls-with-toys';
				$count = cb_count_online_models_sm('girls-with-toys', $array_model, '', $settings_details['cam_site']);
				break;

			case 'trannys':
				$model_category = 'trannys';
				$count = cb_count_online_models_sm('trannys', $array_model, '', $settings_details['cam_site']);
				break;

			case 'shemales':
				$model_category = 'shemales';
				$count = cb_count_online_models_sm('shemales', $array_model, '', $settings_details['cam_site']);
				break;

			case 'trimmed':
				$model_category = 'trimmed';
				$count = cb_count_online_models_sm('trimmed', $array_model, '', $settings_details['cam_site']);
				break;

			case 'white-girls':
				$model_category = 'white-girls';
				$count = cb_count_online_models_sm('white-girls', $array_model, '', $settings_details['cam_site']);
				break;

			// Gay
			case 'alternative':
				$model_category = 'alternative';
				$count = cb_count_online_models_sm('alternative', $array_model, '', $settings_details['cam_site']);
				break;

			case 'anal-guys':
				$model_category = 'anal-guys';
				$count = cb_count_online_models_sm('anal-guys', $array_model, '', $settings_details['cam_site']);
				break;

			case 'asian-guys':
				$model_category = 'asian-guys';
				$count = cb_count_online_models_sm('asian-guys', $array_model, '', $settings_details['cam_site']);
				break;

			case 'athletic-guys':
				$model_category = 'athletic-guys';
				$count = cb_count_online_models_sm('athletic-guys', $array_model, '', $settings_details['cam_site']);
				break;

			case 'BDSM-guys':
				$model_category = 'BDSM-guys';
				$count = cb_count_online_models_sm('BDSM-guys', $array_model, '', $settings_details['cam_site']);
				break;

			case 'bears':
				$model_category = 'bears';
				$count = cb_count_online_models_sm('bears', $array_model, '', $settings_details['cam_site']);
				break;

			case 'bigcock':
				$model_category = 'bigcock';
				$count = cb_count_online_models_sm('bigcock', $array_model, '', $settings_details['cam_site']);
				break;

			case 'bi-guys':
				$model_category = 'bi-guys';
				$count = cb_count_online_models_sm('bi-guys', $array_model, '', $settings_details['cam_site']);
				break;

			case 'black-guys':
				$model_category = 'black-guys';
				$count = cb_count_online_models_sm('black-guys', $array_model, '', $settings_details['cam_site']);
				break;

			case 'daddy':
				$model_category = 'daddy';
				$count = cb_count_online_models_sm('daddy', $array_model, '', $settings_details['cam_site']);
				break;

			case 'frat-boys':
				$model_category = 'frat-boys';
				$count = cb_count_online_models_sm('frat-boys', $array_model, '', $settings_details['cam_site']);
				break;

			case 'gay':
				$model_category = 'gay';
				$count = cb_count_online_models_sm('gay', $array_model, '', $settings_details['cam_site']);
				break;

			case 'gay-couples':
				$model_category = 'gay-couples';
				$count = cb_count_online_models_sm('gay-couples', $array_model, '', $settings_details['cam_site']);
				break;

			case 'guy-friends':
				$model_category = 'guy-friends';
				$count = cb_count_online_models_sm('guy-friends', $array_model, '', $settings_details['cam_site']);
				break;

			case 'guynextdoor':
				$model_category = 'guynextdoor';
				$count = cb_count_online_models_sm('guynextdoor', $array_model, '', $settings_details['cam_site']);
				break;

			case 'latino':
				$model_category = 'latino';
				$count = cb_count_online_models_sm('latino', $array_model, '', $settings_details['cam_site']);
				break;

			case 'mature':
				$model_category = 'mature';
				$count = cb_count_online_models_sm('mature', $array_model, '', $settings_details['cam_site']);
				break;

			case 'muscle-men':
				$model_category = 'muscle-men';
				$count = cb_count_online_models_sm('muscle-men', $array_model, '', $settings_details['cam_site']);
				break;

			case 'straight-guys':
				$model_category = 'straight-guys';
				$count = cb_count_online_models_sm('straight-guys', $array_model, '', $settings_details['cam_site']);
				break;

			case 'uncut':
				$model_category = 'uncut';
				$count = cb_count_online_models_sm('uncut', $array_model, '', $settings_details['cam_site']);
				break;
			}
		}
		break;

	// XloveCams
	case '7':

		if (empty($category)) {
			$count = cb_count_online_models_xc('all', $array_model, $array_catego_gender);
		}
		else if (!empty($category)) {

			switch($category) {
			case 'boys':
				$model_category = 'Boys';
				$count = cb_count_online_models_xc('boys', $array_model, '');
				break;

			case 'couples':
				$model_category = 'Couples';
				$count = cb_count_online_models_xc('couples', $array_model, '');
				break;

			case 'fetish':
				$model_category = 'Fetish Female';
				$count = cb_count_online_models_xc('fetish', $array_model, '');
				break;

			case 'girls':
				$model_category = 'Girls';
				$count = cb_count_online_models_xc('girls', $array_model, '');
				break;

			case 'ladies':
				$model_category = 'Ladies';
				$count = cb_count_online_models_xc('ladies', $array_model, '');
				break;

			case 'lesbians':
				$model_category = 'Lesbians';
				$count = cb_count_online_models_xc('lesbians', $array_model, '');
				break;

			case 'milf':
				$model_category = 'MILF';
				$count = cb_count_online_models_xc('milf', $array_model, '');
				break;
	
			case 'transexual':
				$model_category = 'Transsexual';
				$count = cb_count_online_models_xc('transexual', $array_model, '');
				break;

			case 'threesome':
				$model_category = 'Threesome';
				$count = cb_count_online_models_xc('threesome', $array_model, '');
				break;
			}
		}
		break;

	// Camsoda
	case '14':

		if (empty($category)) {
			$count = cb_count_online_models_cs('all', $array_model, $array_catego_gender);
		}
		else if (!empty($category)) {

			switch($category) {
			case 'female':
				$model_category = 'f';
				$count = cb_count_online_models_cs('f', $array_model, '');
				break;

			case 'male':
				$model_category = 'm';
				$count = cb_count_online_models_cs('m', $array_model, '');
				break;

			case 'couple':
				$model_category = 'c';
				$count = cb_count_online_models_cs('c', $array_model, '');
				break;

			case 'trans':
				$model_category = 's';
				$count = cb_count_online_models_cs('s', $array_model, '');
				break;
			}
		}
		break;

	// Stripchat
	case '15':
		if (empty($category)) {
			$count = cb_count_online_models_sc('all', $array_model, $array_catego_gender);
		}
		else if (!empty($category)) {

			switch($category) {
			case 'female':
				$model_category = 'female';
				$count = cb_count_online_models_sc('f', $array_model, '');
				break;

			case 'male':
				$model_category = 'male';
				$count = cb_count_online_models_sc('m', $array_model, '');
				break;

			case 'couple':
				$model_category = 'maleFemale';
				$count = cb_count_online_models_sc('c', $array_model, '');
				break;

			case 'trans':
				$model_category = 'tranny';
				$count = cb_count_online_models_sc('s', $array_model, '');
				break;
			}
		}
		break;
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_count_online_models_cb($type, $disabled, $catego)
{
	global $is_multi;
	if ($is_multi == 1){
		$online_file = WPBD_PATH . '/data/online_1.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	$i = 0;
	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$result = file_get_contents($online_file);

		// Parse XML file
		$xml = simplexml_load_string($result);
		$performers = $xml->resource;

		if (!empty($performers)){
			foreach($performers as $items){

				// Set gender
				switch($type) {
				case 'f':
					if(isset($items->gender) && !in_array($items->username, $disabled)){
						if($items->gender == 'f'){
							$i++;
						}
					}
					break;

				case 'm':
					if(isset($items->gender) && !in_array($items->username, $disabled)){
						if($items->gender == 'm'){
							$i++;
						}
					}
					break;

				case 'c':
					if(isset($items->gender) && !in_array($items->username, $disabled)){
						if($items->gender == 'c'){
							$i++;
						}
					}
					break;

				case 's':
					if(isset($items->gender) && !in_array($items->username, $disabled)){
						if($items->gender == 's'){
							$i++;
						}
					}
					break;

				case 'all':
					if(count($catego) > 0){
						if(isset($items->username) && !in_array($items->username, $disabled) && in_array($items->gender, $catego)){
							$i++;
						}
					}
					else {
						if(isset($items->username) && !in_array($items->username, $disabled)){
							$i++;
						}
					}
					break;
				}

			}
		}
	}

	return $i;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_count_online_models_bc($type, $disabled, $catego)
{
	global $is_multi;
	if ($is_multi == 1){
		$online_file = WPBD_PATH . '/data/online_2.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	$i = 0;

	global $script_detail;
	global $settings_detail;

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$result = file_get_contents($online_file);

		// Parse XML file
		$xml = simplexml_load_string($result);

		// if HTTPS
		if ($settings_detail['use_https'] == 1 || $script_detail['use_https'] == 1){
			$performers = $xml->model;
		}
		else {
			$performers = $xml->online_models;
		}

		if (!empty($performers)){
			foreach($performers as $items){

				// Set gender
				switch($type) {
				case 'females':
					if(isset($items->gender) && !in_array($items->username, $disabled)){
						if($items->gender == 'Female'){
							$i++;
						}
					}
					break;

				case 'lesbians':
					if(isset($items->gender) && !in_array($items->username, $disabled)){
						if($items->gender == 'Couple Female + Female'){
							$i++;
						}
					}
					break;

				case 'couples':
					if(isset($items->gender) && !in_array($items->username, $disabled)){
						if($items->gender == 'Couple Female + Male'){
							$i++;
						}
					}
					break;

				case 'males':
					if(isset($items->gender) && !in_array($items->username, $disabled)){
						if($items->gender == 'Males'){
							$i++;
						}
					}
					break;

				case 'male-couples':
					if(isset($items->gender) && !in_array($items->username, $disabled)){
						if($items->gender == 'Couple Male + Male'){
							$i++;
						}
					}
					break;

				case 'transsexuals':
					if(isset($items->gender) && !in_array($items->username, $disabled)){
						if($items->gender == 'Trans'){
							$i++;
						}
					}
					break;

				case 'transsexual-couples':
					if(isset($items->gender) && !in_array($items->username, $disabled)){
						if($items->gender == 'Couple Trans + Trans'){
							$i++;
						}
					}
					break;

				case 'all':
					if(count($catego) > 0){
						if(isset($items->username) && !in_array($items->username, $disabled) && in_array($items->gender, $catego)){
							$i++;
						}
					}
					else {
						if(isset($items->username) && !in_array($items->username, $disabled)){
							$i++;
						}
					}
					break;
				}
			}
		}
	}

	return $i;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_count_online_models_lj($type, $disabled, $catego, $id)
{
	// Set geo detect	
	global $country_code;
	global $country_region;

	global $is_multi;
	if ($is_multi == 1){
		$online_file = WPBD_PATH . '/data/online_' . $id . '.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	$i = 0;

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$result = file_get_contents($online_file);

		// Parse XML file
		$xml = simplexml_load_string($result);
		$performers = $xml->data->models->model;

		if (!empty($performers)){
			foreach($performers as $items){

				// Check banned countries
 				$check_banned_countries = cb_check_banned_countries($items, 'bannedCountries', 'bannedCountry', $country_code, $country_region);

				// Set gender
				switch($type) {
				case 'girl':
					if(isset($items->category) && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries && !in_array($items->performerId, $disabled)){
						if($items->category == 'girl'){
							$i++;
						}
					}
					break;

				case 'hot-flirt':
					if(isset($items->category) && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries && !in_array($items->performerId, $disabled)){
						if($items->category == 'hot flirt'){
							$i++;
						}
					}
					break;

				case 'soul-mate':
					if(isset($items->category) && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries && !in_array($items->performerId, $disabled)){
						if($items->category == 'soul mate'){
							$i++;
						}
					}
					break;

				case 'lesbian':
					if(isset($items->category) && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries && !in_array($items->performerId, $disabled)){
						if($items->category == 'lesbian'){
							$i++;
						}
					}
					break;

				case 'mature-woman':
					if(isset($items->category) && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries && !in_array($items->performerId, $disabled)){
						if($items->category == 'mature'){
							$i++;
						}
					}
					break;

				case 'fetish':
					if(isset($items->category) && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries && !in_array($items->performerId, $disabled)){
						if($items->category == 'fetish'){
							$i++;
						}
					}
					break;

				case 'couple':
					if(isset($items->category) && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries && !in_array($items->performerId, $disabled)){
						if($items->category == 'couple'){
							$i++;
						}
					}
					break;

				case 'boy-for-girl':
					if(isset($items->category) && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries && !in_array($items->performerId, $disabled)){
						if($items->category == 'boy'){
							$i++;
						}
					}
					break;

				case 'gay':
					if(isset($items->category) && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries && !in_array($items->performerId, $disabled)){
						if($items->category == 'gay'){
							$i++;
						}
					}
					break;

				case 'transgendered':
					if(isset($items->category) && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries && !in_array($items->performerId, $disabled)){
						if($items->category == 'transgender'){
							$i++;
						}
					}
					break;

				case 'all':
					if(count($catego) > 0){
						if(isset($items->performerId) && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries && !in_array($items->performerId, $disabled) && in_array($items->category, $catego)){
							$i++;
						}
					}
					else {
						if(isset($items->performerId) && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries && !in_array($items->performerId, $disabled)){
							$i++;
						}
					}
					break;
				}
			}
		}
	}

	return $i;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_count_online_models_lvsa($type, $disabled, $catego)
{
	// Set geo detect	
	global $country_code;
	global $country_region;

	global $is_multi;
	if ($is_multi == 1){
		$online_file = WPBD_PATH . '/data/online_13.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	$i = 0;

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$result = file_get_contents($online_file);

		// Parse XML file
		$xml = simplexml_load_string($result);
		$performers = $xml->data->models->model;

		if (!empty($performers)){
			foreach($performers as $items){

				// Check banned countries
 				$check_banned_countries = cb_check_banned_countries($items, 'bannedCountries', 'bannedCountry', $country_code, $country_region);

				// Set gender
				switch($type) {
				case 'girl':
					if(isset($items->category) && $items->ethnicity == 'asian' && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries && !in_array($items->performerId, $disabled)){
						if($items->category == 'girl'){
							$i++;
						}
					}
					break;

				case 'hot-flirt':
					if(isset($items->category) && $items->ethnicity == 'asian' && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries && !in_array($items->performerId, $disabled)){
						if($items->category == 'hot flirt'){
							$i++;
						}
					}
					break;

				case 'soul-mate':
					if(isset($items->category) && $items->ethnicity == 'asian' && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries && !in_array($items->performerId, $disabled)){
						if($items->category == 'soul mate'){
							$i++;
						}
					}
					break;

				case 'lesbian':
					if(isset($items->category) && $items->ethnicity == 'asian' && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries && !in_array($items->performerId, $disabled)){
						if($items->category == 'lesbian'){
							$i++;
						}
					}
					break;

				case 'mature-woman':
					if(isset($items->category) && $items->ethnicity == 'asian' && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries && !in_array($items->performerId, $disabled)){
						if($items->category == 'mature'){
							$i++;
						}
					}
					break;

				case 'fetish':
					if(isset($items->category) && $items->ethnicity == 'asian' && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries && !in_array($items->performerId, $disabled)){
						if($items->category == 'fetish'){
							$i++;
						}
					}
					break;

				case 'couple':
					if(isset($items->category) && $items->ethnicity == 'asian' && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries && !in_array($items->performerId, $disabled)){
						if($items->category == 'couple'){
							$i++;
						}
					}
					break;

				case 'boy-for-girl':
					if(isset($items->category) && $items->ethnicity == 'asian' && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries && !in_array($items->performerId, $disabled)){
						if($items->category == 'boy'){
							$i++;
						}
					}
					break;

				case 'gay':
					if(isset($items->category) && $items->ethnicity == 'asian' && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries && !in_array($items->performerId, $disabled)){
						if($items->category == 'gay'){
							$i++;
						}
					}
					break;

				case 'transgendered':
					if(isset($items->category) && $items->ethnicity == 'asian' && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries && !in_array($items->performerId, $disabled)){
						if($items->category == 'transgender'){
							$i++;
						}
					}
					break;

				case 'all':
					if(count($catego) > 0){
						if(isset($items->performerId) && $items->ethnicity == 'asian' && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries && !in_array($items->performerId, $disabled) && in_array($items->category, $catego)){
							$i++;
						}
					}
					else {
						if(isset($items->performerId) && $items->ethnicity == 'asian' && isset($items->profilePictureUrl->size320x240) && !$check_banned_countries && !in_array($items->performerId, $disabled)){
							$i++;
						}
					}
					break;
				}
			}
		}
	}

	return $i;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_count_online_models_sm($type, $disabled, $catego, $id)
{
	global $is_multi;
	if ($is_multi == 1){
		$online_file = WPBD_PATH . '/data/online_' . $id . '.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	$i = 0;
	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$result = file_get_contents($online_file);

		// Parse XML file
		$xml = simplexml_load_string($result);
		$data = $xml->AvailablePerformers;
		$performers = $data->Performer;

		if (isset($performers['Name'])){
			foreach($performers as $items){

				// Set gender
				switch($type) {

				case 'straight':
					if ($items['Gender'] == 'f' || $items['Gender'] == 'ff'){
						$i++;
					}
					break;

				case 'shemale':
					if ($items['Gender'] == 'shm' || $items['Gender'] == 'tm2f' || $items['Gender'] == 'tf2m'){
						$i++;
					}
					break;

				case 'gay':
					if ($items['Gender'] == 'm'){
						$i++;
					}
					break;

				// Straight
				case 'asian-girls':
					if ($items['Ethnicity'] == 'asian' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
						$i++;
					}
					break;

				case 'anal-sex':
					if (strpos($items['Fetishes'], 'anal')!==false && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
						$i++;
					}
					break;

				case 'babes':
					if ($items['Age'] >= 21 && $items['Age'] <= 35 && $items['Weight'] >= 70 && $items['Weight'] <= 120 && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
						$i++;
					}
					break;

				case 'bbw':
					if ($items['Build'] == 'bbw' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
						$i++;
					}
					break;

				case 'big-tits':
					if ((strpos($items['CupSize'], 'e')!==false || strpos($items['CupSize'], 'f')!==false || strpos($items['CupSize'], 'g')!==false) && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
						$i++;
					}
					break;

				case 'blonde-girls':
					if ($items['HairColor'] == 'blond' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
						$i++;
					}
					break;

				case 'bondage':
					if ((strpos($items['Fetishes'], 'bdsm')!==false || strpos($items['Fetishes'], 'dominant')!==false || strpos($items['Fetishes'], 'femdom')!==false) && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
						$i++;
					}
					break;

				case 'brunette-girls':
					if ($items['HairColor'] == 'brown' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
						$i++;
					}
					break;

				case 'co-eds':
					if ($items['Age'] >= 21 && $items['Age'] <= 30 && $items['Weight'] >= 70 && $items['Weight'] <= 120 && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
						$i++;
					}
					break;

				case 'straight-couples':
					if ($items['Gender'] == 'mf'){
						$i++;
					}
					break;

				case 'curvy':
					if ($items['Build'] == 'curvaceous' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
						$i++;
					}
					break;

				case 'ebony-girls':
					if ($items['Ethnicity'] == 'ebony' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
						$i++;
					}
					break;

				case 'feet-fetish':
					if (strpos($items['Fetishes'], 'feet')!==false && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
						$i++;
					}
					break;

				case 'granny':
					if ($items['Age'] >= 51 && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
						$i++;
					}
					break;

				case 'group-sex':
					if ($items['Gender'] == 'g'){
						$i++;
					}
					break;

				case 'hairy-girls':
					if ($items['PubicHair'] == 'hairy' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
						$i++;
					}
					break;

				case 'housewives':
					if ($items['Theme'] == 'housewives' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
						$i++;
					}
					break;

				case 'huge-tits':
					if ((strpos($items['CupSize'], 'h')!==false || strpos($items['CupSize'], 'i')!==false || strpos($items['CupSize'], 'j')!==false || strpos($items['CupSize'], 'k+')!==false) && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
						$i++;
					}
					break;

				case 'latin-girls':
					if ($items['Ethnicity'] == 'hispanic' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
						$i++;
					}
					break;

				case 'leather':
					if (strpos($items['Fetishes'], 'leather')!==false && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
						$i++;
					}
					break;

				case 'lesbian-couples':
					if ($items['Gender'] == 'ff'){
						$i++;
					}
					break;

				case 'mature-women':
					if ($items['Age'] >= 30 && $items['Age'] <= 50 && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
						$i++;
					}
					break;

				case 'medium-tits':
					if ((strpos($items['CupSize'], 'c')!==false || strpos($items['CupSize'], 'd')!==false) && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
						$i++;
					}
					break;

				case 'muscle-girls':
					if ($items['Build'] == 'muscular' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
						$i++;
					}
					break;

				case 'girlfriends':
					if ($items['Theme'] == 'nonnude' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
						$i++;
					}
					break;

				case 'petite-girls':
					if ($items['Build'] == 'petite' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
						$i++;
					}
					break;

				case 'pornstars':
					if ($items['Theme'] == 'pornstar' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
						$i++;
					}
					break;

				case 'pregnant-women':
					if ($items['Theme'] == 'pregnancy' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
						$i++;
					}
					break;

				case 'redhead-girls':
					if ($items['HairColor'] == 'red' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
						$i++;
					}
					break;

				case 'shaved':
					if ($items['PubicHair'] == 'bald' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
						$i++;
					}
					break;

				case 'small-tits':
					if ((strpos($items['CupSize'], 'a')!==false || strpos($items['CupSize'], 'b')!==false) && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
						$i++;
					}
					break;

				case 'smoking-cigars':
					if (strpos($items['Fetishes'], 'smoking')!==false && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
						$i++;
					}
					break;

				case 'teen-girls':
					if ($items['Age'] >= 18 && $items['Age'] <= 21 && $items['Weight'] >= 70 && $items['Weight'] <= 120 && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
						$i++;
					}
					break;

				case 'girls-with-toys':
					if ($items['Theme'] == 'toys' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
						$i++;
					}
					break;

				case 'trannys':
					if ($items['Gender'] == 'tm2f' || $items['Gender'] == 'tf2m'){
						$i++;
					}
					break;

				case 'shemales':
					if ($items['Gender'] == 'shm'){
						$i++;
					}
					break;

				case 'trimmed':
					if ($items['PubicHair'] == 'trimmed' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
						$i++;
					}
					break;
	
				case 'white-girls':
					if ($items['Ethnicity'] == 'caucasian' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
						$i++;
					}
					break;

				// Gay
				case 'alternative':
					if ($items['Theme'] == 'alternative' && $items['Gender'] == 'm'){
						$i++;
					}
					break;

				case 'anal-guys':
					if (strpos($items['Fetishes'], 'anal')!==false && $items['Gender'] == 'm'){
						$i++;
					}
					break;

				case 'asian-guys':
					if ($items['Ethnicity'] == 'asian' && $items['Gender'] == 'm'){
						$i++;
					}
					break;

				case 'athletic-guys':
					if ($items['Build'] == 'athletic' && $items['Gender'] == 'm'){
						$i++;
					}
					break;

				case 'BDSM-guys':
					if ((strpos($items['Fetishes'], 'bdsm')!==false || strpos($items['Fetishes'], 'dominant')!==false || strpos($items['Fetishes'], 'femdom')!==false) && $items['Gender'] == 'm'){
						$i++;
					}
					break;

				case 'bears':
					if ($items['Theme'] == 'bears' && $items['Gender'] == 'm'){
						$i++;
					}
					break;

				case 'bigcock':
					if ((strpos($items['CockSize'], 'big')!==false || strpos($items['whoa'], 'dominant')!==false) && $items['Gender'] == 'm'){
						$i++;
					}
					break;

				case 'bi-guys':
					if ($items['SexPref'] == 'bi' && $items['Gender'] == 'm'){
						$i++;
					}
					break;

				case 'black-guys':
					if ($items['Ethnicity'] == 'ebony' && $items['Gender'] == 'm'){
						$i++;
					}
					break;

				case 'daddy':
					if ($items['Theme'] == 'daddy' && $items['Gender'] == 'm'){
						$i++;
					}
					break;

				case 'frat-boys':
					if ($items['Age'] >= 18 && $items['Age'] <= 30 && $items['Gender'] == 'm'){
						$i++;
					}
					break;

				case 'gay':
					if ($items['SexPref'] == 'gay' && $items['Gender'] == 'm'){
						$i++;
					}
					break;

				case 'gay-couples':
					if ($items['Gender'] == 'mm'){
						$i++;
					}
					break;

				case 'guy-friends':
					if ($items['Theme'] == 'nonnude' && $items['Gender'] == 'm'){
						$i++;
					}
					break;

				case 'guynextdoor':
					if ($items['Theme'] == 'guynextdoor' && $items['Gender'] == 'm'){
						$i++;
					}
					break;

				case 'latino':
					if ($items['Ethnicity'] == 'hispanic' && $items['Gender'] == 'm'){
						$i++;
					}
					break;

				case 'mature':
					if ($items['Age'] >= 30 && $items['Age'] <= 50 && $items['Gender'] == 'm'){
						$i++;
					}
					break;

				case 'muscle-men':
					if ($items['Build'] == 'muscular' && $items['Gender'] == 'm'){
						$i++;
					}
					break;

				case 'straight-guys':
					if ($items['SexPref'] == 'straight' && $items['Gender'] == 'm'){
						$i++;
					}
					break;

				case 'uncut':
					if ($items['Circumcised'] == 'uncut' && $items['Gender'] == 'm'){
						$i++;
					}
					break;

				case 'all':
					if(count($catego) > 0){
						if(isset($items['Name']) && !in_array($items['Name'], $disabled) && cb_check_sm_categories($catego, $items)){
							$i++;
						}
					}
					else {
						if(isset($items['Name']) && !in_array($items['Name'], $disabled)){
							$i++;
						}
					}
					break;
				}

			}
		}
	}

	return $i;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_count_online_models_il($type, $disabled, $catego)
{
	global $is_multi;
	if ($is_multi == 1){
		$online_file = WPBD_PATH . '/data/online_4.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	$i = 0;
	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$result = file_get_contents($online_file);

		// Parse XML file
		$xml = simplexml_load_string($result);
		$performers = $xml->Host;

		if (isset($performers['NickName'])){
			foreach($performers as $items){

				// Set gender
				switch($type) {
				case 'amateurs':
					if(isset($items['NicheID']) && !in_array($items['NickName'], $disabled)){
						if($items['NicheID'] == '1'){
							$i++;
						}
					}
					break;

				case 'lesbians':
					if(isset($items['NicheID']) && !in_array($items['NickName'], $disabled)){
						if($items['NicheID'] == '2'){
							$i++;
						}
					}
					break;

				case 'asians':
					if(isset($items['NicheID']) && !in_array($items['NickName'], $disabled)){
						if($items['NicheID'] == '3'){
							$i++;
						}
					}
					break;

				case 'black':
					if(isset($items['NicheID']) && !in_array($items['NickName'], $disabled)){
						if($items['NicheID'] == '4'){
							$i++;
						}
					}
					break;

				case 'fetish':
					if(isset($items['NicheID']) && !in_array($items['NickName'], $disabled)){
						if($items['NicheID'] == '5'){
							$i++;
						}
					}
					break;

				case 'tranny':
					if(isset($items['NicheID']) && !in_array($items['NickName'], $disabled)){
						if($items['NicheID'] == '6'){
							$i++;
						}
					}
					break;

				case 'hardcore':
					if(isset($items['NicheID']) && !in_array($items['NickName'], $disabled)){
						if($items['NicheID'] == '7'){
							$i++;
						}
					}
					break;

				case 'gay':
					if(isset($items['NicheID']) && !in_array($items['NickName'], $disabled)){
						if($items['NicheID'] == '8'){
							$i++;
						}
					}
					break;

				case 'boobs':
					if(isset($items['NicheID']) && !in_array($items['NickName'], $disabled)){
						if($items['NicheID'] == '9'){
							$i++;
						}
					}
					break;

				case 'bbw':
					if(isset($items['NicheID']) && !in_array($items['NickName'], $disabled)){
						if($items['NicheID'] == '10'){
							$i++;
						}
					}
					break;

				case 'milf':
					if(isset($items['NicheID']) && !in_array($items['NickName'], $disabled)){
						if($items['NicheID'] == '11'){
							$i++;
						}
					}
					break;

				case 'coeds':
					if(isset($items['NicheID']) && !in_array($items['NickName'], $disabled)){
						if($items['NicheID'] == '12'){
							$i++;
						}
					}
					break;

				case 'latina':
					if(isset($items['NicheID']) && !in_array($items['NickName'], $disabled)){
						if($items['NicheID'] == '103'){
							$i++;
						}
					}
					break;

				case 'indian':
					if(isset($items['NicheID']) && !in_array($items['NickName'], $disabled)){
						if($items['NicheID'] == '239'){
							$i++;
						}
					}
					break;

				case 'all':
					if(count($catego) > 0){
						if(isset($items['NickName']) && !in_array($items['NickName'], $disabled) && in_array($items['NicheID'], $catego)){
							$i++;
						}
					}
					else {
						if(isset($items['NickName']) && !in_array($items['NickName'], $disabled)){
							$i++;
						}
					}
					break;
				}

			}
		}
	}

	return $i;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_count_online_models_xc($type, $disabled, $catego)
{
	global $is_multi;
	if ($is_multi == 1){
		$online_file = WPBD_PATH . '/data/online_7.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	$i = 0;

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$result = file_get_contents($online_file);

		// Parse XML file
		$xml = simplexml_load_string($result);
		$performers = $xml->performer;

		if (!empty($performers)){
			foreach($performers as $items){

				// Set gender
				switch($type) {
				case 'boys':
					if(isset($items->categorie) && !in_array($items->screenname, $disabled)){
						if($items->categorie == 'Boys'){
							$i++;
						}
					}
					break;

				case 'couples':
					if(isset($items->categorie) && !in_array($items->screenname, $disabled)){
						if($items->categorie == 'Couples'){
							$i++;
						}
					}
					break;

				case 'fetish':
					if(isset($items->categorie) && !in_array($items->screenname, $disabled)){
						if($items->categorie == 'Fetish Female'){
							$i++;
						}
					}
					break;

				case 'girls':
					if(isset($items->categorie) && !in_array($items->screenname, $disabled)){
						if($items->categorie == 'Girls'){
							$i++;
						}
					}
					break;

				case 'ladies':
					if(isset($items->categorie) && !in_array($items->screenname, $disabled)){
						if($items->categorie == 'Ladies'){
							$i++;
						}
					}
					break;

				case 'lesbians':
					if(isset($items->categorie) && !in_array($items->screenname, $disabled)){
						if($items->categorie == 'Lesbians'){
							$i++;
						}
					}
					break;

				case 'milf':
					if(isset($items->categorie) && !in_array($items->screenname, $disabled)){
						if($items->categorie == 'MILF'){
							$i++;
						}
					}
					break;

				case 'transexual':
					if(isset($items->categorie) && !in_array($items->screenname, $disabled)){
						if($items->categorie == 'Transsexual'){
							$i++;
						}
					}
					break;

				case 'threesome':
					if(isset($items->categorie) && !in_array($items->screenname, $disabled)){
						if($items->categorie == 'Threesome'){
							$i++;
						}
					}
					break;

				case 'all':
					if(count($catego) > 0){
						if(isset($items->screenname) && !in_array($items->screenname, $disabled) && in_array($items->categorie, $catego)){
							$i++;
						}
					}
					else {
						if(isset($items->screenname) && !in_array($items->screenname, $disabled)){
							$i++;
						}
					}
					break;
				}
			}
		}
	}

	return $i;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_count_online_models_cs($type, $disabled, $catego)
{
	global $is_multi;
	if ($is_multi == 1){
		$online_file = WPBD_PATH . '/data/online_14.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	$i = 0;
	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$result = file_get_contents($online_file);

		// Parse XML file
		$data = json_decode($result, true);
		$performers = $data['results'];

		if (!empty($performers)){
			foreach($performers as $items){

				// Set gender
				switch($type) {
				case 'f':
					if(isset($items[gender]) && !in_array($items[name], $disabled)){
						if($items[gender] == 'f'){
							$i++;
						}
					}
					break;

				case 'm':
					if(isset($items[gender]) && !in_array($items[name], $disabled)){
						if($items[gender] == 'm'){
							$i++;
						}
					}
					break;

				case 'c':
					if(isset($items[gender]) && !in_array($items[name], $disabled)){
						if($items[gender] == 'c'){
							$i++;
						}
					}
					break;

				case 's':
					if(isset($items[gender]) && !in_array($items[name], $disabled)){
						if($items[gender] == 's'){
							$i++;
						}
					}
					break;

				case 'all':
					if(count($catego) > 0){
						if(isset($items[name]) && !in_array($items[name], $disabled) && in_array($items[gender], $catego)){
							$i++;
						}
					}
					else {
						if(isset($items[name]) && !in_array($items[name], $disabled)){
							$i++;
						}
					}
					break;
				}

			}
		}
	}

	return $i;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_count_online_models_sc($type, $disabled, $catego)
{
	global $is_multi;
	if ($is_multi == 1){
		$online_file = WPBD_PATH . '/data/online_15.xml';
	}
	else {
		$online_file = WPBD_PATH . '/data/online.xml';
	}

	$i = 0;
	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$result = file_get_contents($online_file);

		// Parse XML file
		$data = json_decode($result, true);
		$performers = $data['models'];

		if (!empty($performers)){
			foreach($performers as $items){

				// Set gender
				switch($type) {
				case 'f':
					if(isset($items[gender]) && !in_array($items[username], $disabled)){
						if($items[gender] == 'female'){
							$i++;
						}
					}
					break;

				case 'm':
					if(isset($items[gender]) && !in_array($items[username], $disabled)){
						if($items[gender] == 'male' || $items[gender] == 'males'){
							$i++;
						}
					}
					break;

				case 'c':
					if(isset($items[gender]) && !in_array($items[username], $disabled)){
						if($items[gender] == 'maleFemale' || $items[gender] == 'females'){
							$i++;
						}
					}
					break;

				case 's':
					if(isset($items[gender]) && !in_array($items[username], $disabled)){
						if($items[gender] == 'tranny' || $items[gender] == 'trannies' || $items[gender] == 'maleTranny' || $items[gender] == 'femaleTranny'){
							$i++;
						}
					}
					break;

				case 'all':
					if(count($catego) > 0){
						if(isset($items[username]) && !in_array($items[username], $disabled) && in_array($items[gender], $catego)){
							$i++;
						}
					}
					else {
						if(isset($items[username]) && !in_array($items[username], $disabled)){
							$i++;
						}
					}
					break;
				}

			}
		}
	}

	return $i;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function simplexml_to_array($xmlobj) 
{
	$a = array();
	foreach ($xmlobj->children() as $node) {
		if (is_array($node)){
			$a[$node->getName()] = simplexml_to_array($node);
		}
		else {
			$a[$node->getName()] = (string) $node;
		}
	}
	return $a;
} 

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_get_file_model_array()
{
	$array_name = array();
	$online_file = WPBD_PATH . '/data/online.xml';
	if (file_exists($online_file) && @filesize($online_file) > 1000) {
		$result = file_get_contents($online_file);
		$xml = simplexml_load_string($result);
		foreach($xml->children() as $child){
    			$arr = simplexml_to_array($child);
			$array_name[] = $arr['username'];
		}
	}
	return $array_name;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_gallery_online_model_snippet() 
{
	$maindb = cb_connect_to_maindb();

	// [1] -  Select model array
	$array_model = array();
	$cntres = mysqli_query($maindb, "SELECT model_name FROM cb_aggregator_content WHERE model_status='0'");
	while ($model_detail = mysqli_fetch_array($cntres)) {
		$array_model[] = $model_detail['model_name'];
	}

	// [2] -  Select cat targeting
	$array_catego_gender = array();
	$catres = mysqli_query($maindb, "SELECT category_gender FROM cb_display_targeting");
	while ($cat_detail = mysqli_fetch_array($catres)) {
		$array_catego_gender[] = $cat_detail['category_gender'];
	}

	$count = cb_count_online_models('all', $array_model, $array_catego_gender);
	return $count;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_convert_sm_categories($type, $items)
{	
	switch($type){

	// By orientation
	case 'straight':
		if ($items['Gender'] == 'f' || $items['Gender'] == 'ff'){
			return true;
		}
		break;

	case 'shemale':
		if ($items['Gender'] == 'shm' || $items['Gender'] == 'tm2f' || $items['Gender'] == 'tf2m'){
			return true;
		}
		break;

	case 'gay':
		if ($items['Gender'] == 'm'){
			return true;
		}
		break;

	// Straight
	case 'asian-girls':
		if ($items['Ethnicity'] == 'asian' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'anal-sex':
		if (strpos($items['Fetishes'], 'anal')!==false && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'babes':
		if ($items['Age'] >= 21 && $items['Age'] <= 35 && $items['Weight'] >= 70 && $items['Weight'] <= 120 && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'bbw':
		if ($items['Build'] == 'bbw' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'big-tits':
		if ((strpos($items['CupSize'], 'e')!==false || strpos($items['CupSize'], 'f')!==false || strpos($items['CupSize'], 'g')!==false) && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'blonde-girls':
		if ($items['HairColor'] == 'blond' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'bondage':
		if ((strpos($items['Fetishes'], 'bdsm')!==false || strpos($items['Fetishes'], 'dominant')!==false || strpos($items['Fetishes'], 'femdom')!==false) && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'brunette-girls':
		if ($items['HairColor'] == 'brown' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'co-eds':
		if ($items['Age'] >= 21 && $items['Age'] <= 30 && $items['Weight'] >= 70 && $items['Weight'] <= 120 && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'straight-couples':
		if ($items['Gender'] == 'mf'){
			return true;
		}
		break;

	case 'curvy':
		if ($items['Build'] == 'curvaceous' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'ebony-girls':
		if ($items['Ethnicity'] == 'ebony' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'feet-fetish':
		if (strpos($items['Fetishes'], 'feet')!==false && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'granny':
		if ($items['Age'] >= 51 && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'group-sex':
		if ($items['Gender'] == 'g'){
			return true;
		}
		break;

	case 'hairy-girls':
		if ($items['PubicHair'] == 'hairy' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'housewives':
		if ($items['Theme'] == 'housewives' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'huge-tits':
		if ((strpos($items['CupSize'], 'h')!==false || strpos($items['CupSize'], 'i')!==false || strpos($items['CupSize'], 'j')!==false || strpos($items['CupSize'], 'k+')!==false) && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'latin-girls':
		if ($items['Ethnicity'] == 'hispanic' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'leather':
		if (strpos($items['Fetishes'], 'leather')!==false && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'lesbian-couples':
		if ($items['Gender'] == 'ff'){
			return true;
		}
		break;

	case 'mature-women':
		if ($items['Age'] >= 30 && $items['Age'] <= 50 && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'medium-tits':
		if ((strpos($items['CupSize'], 'c')!==false || strpos($items['CupSize'], 'd')!==false) && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'muscle-girls':
		if ($items['Build'] == 'muscular' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'girlfriends':
		if ($items['Theme'] == 'nonnude' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'petite-girls':
		if ($items['Build'] == 'petite' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'pornstars':
		if ($items['Theme'] == 'pornstar' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'pregnant-women':
		if ($items['Theme'] == 'pregnancy' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'redhead-girls':
		if ($items['HairColor'] == 'red' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'shaved':
		if ($items['PubicHair'] == 'bald' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'small-tits':
		if ((strpos($items['CupSize'], 'a')!==false || strpos($items['CupSize'], 'b')!==false) && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'smoking-cigars':
		if (strpos($items['Fetishes'], 'smoking')!==false && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'teen-girls':
		if ($items['Age'] >= 18 && $items['Age'] <= 21 && $items['Weight'] >= 70 && $items['Weight'] <= 120 && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'girls-with-toys':
		if ($items['Theme'] == 'toys' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'trannys':
		if ($items['Gender'] == 'tm2f' || $items['Gender'] == 'tf2m'){
			return true;
		}
		break;

	case 'shemales':
		if ($items['Gender'] == 'shm'){
			return true;
		}
		break;

	case 'trimmed':
		if ($items['PubicHair'] == 'trimmed' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	case 'white-girls':
		if ($items['Ethnicity'] == 'caucasian' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return true;
		}
		break;

	// Gay
	case 'alternative':
		if ($items['Theme'] == 'alternative' && $items['Gender'] == 'm'){
			return true;
		}
		break;

	case 'anal-guys':
		if (strpos($items['Fetishes'], 'anal')!==false && $items['Gender'] == 'm'){
			return true;
		}
		break;

	case 'asian-guys':
		if ($items['Ethnicity'] == 'asian' && $items['Gender'] == 'm'){
			return true;
		}
		break;

	case 'athletic-guys':
		if ($items['Build'] == 'athletic' && $items['Gender'] == 'm'){
			return true;
		}
		break;

	case 'BDSM-guys':
		if ((strpos($items['Fetishes'], 'bdsm')!==false || strpos($items['Fetishes'], 'dominant')!==false || strpos($items['Fetishes'], 'femdom')!==false) && $items['Gender'] == 'm'){
			return true;
		}
		break;

	case 'bears':
		if ($items['Theme'] == 'bears' && $items['Gender'] == 'm'){
			return true;
		}
		break;

	case 'bigcock':
		if ((strpos($items['CockSize'], 'big')!==false || strpos($items['whoa'], 'dominant')!==false) && $items['Gender'] == 'm'){
			return true;
		}
		break;

	case 'bi-guys':
		if ($items['SexPref'] == 'bi' && $items['Gender'] == 'm'){
			return true;
		}
		break;

	case 'black-guys':
		if ($items['Ethnicity'] == 'ebony' && $items['Gender'] == 'm'){
			return true;
		}
		break;

	case 'daddy':
		if ($items['Theme'] == 'daddy' && $items['Gender'] == 'm'){
			return true;
		}
		break;

	case 'frat-boys':
		if ($items['Age'] >= 18 && $items['Age'] <= 30 && $items['Gender'] == 'm'){
			return true;
		}
		break;

	case 'gay':
		if ($items['SexPref'] == 'gay' && $items['Gender'] == 'm'){
			return true;
		}
		break;

	case 'gay-couples':
		if ($items['Gender'] == 'mm'){
			return true;
		}
		break;

	case 'guy-friends':
		if ($items['Theme'] == 'nonnude' && $items['Gender'] == 'm'){
			return true;
		}
		break;

	case 'guynextdoor':
		if ($items['Theme'] == 'guynextdoor' && $items['Gender'] == 'm'){
			return true;
		}
		break;

	case 'latino':
		if ($items['Ethnicity'] == 'hispanic' && $items['Gender'] == 'm'){
			return true;
		}
		break;

	case 'mature':
		if ($items['Age'] >= 30 && $items['Age'] <= 50 && $items['Gender'] == 'm'){
			return true;
		}
		break;

	case 'muscle-men':
		if ($items['Build'] == 'muscular' && $items['Gender'] == 'm'){
			return true;
		}
		break;

	case 'straight-guys':
		if ($items['SexPref'] == 'straight' && $items['Gender'] == 'm'){
			return true;
		}
		break;

	case 'uncut':
		if ($items['Circumcised'] == 'uncut' && $items['Gender'] == 'm'){
			return true;
		}
		break;
	}

	return false;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_check_sm_categories($type, $items)
{	
	foreach($type as $categories){

		switch($categories){

		// By orientation
		case 'straight':
			if ($items['Gender'] == 'f' || $items['Gender'] == 'ff'){
				return true;
			}
			break;

		case 'shemale':
			if ($items['Gender'] == 'shm' || $items['Gender'] == 'tm2f' || $items['Gender'] == 'tf2m'){
				return true;
			}
			break;

		case 'gay':
			if ($items['Gender'] == 'm'){
				return true;
			}
			break;

		// Straight
		case 'asian-girls':
			if ($items['Ethnicity'] == 'asian' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
				return true;
			}
			break;

		case 'anal-sex':
			if (strpos($items['Fetishes'], 'anal')!==false && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
				return true;
			}
			break;

		case 'babes':
			if ($items['Age'] >= 21 && $items['Age'] <= 35 && $items['Weight'] >= 70 && $items['Weight'] <= 120 && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
				return true;
			}
			break;

		case 'bbw':
			if ($items['Build'] == 'bbw' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
				return true;
			}
			break;

		case 'big-tits':
			if ((strpos($items['CupSize'], 'e')!==false || strpos($items['CupSize'], 'f')!==false || strpos($items['CupSize'], 'g')!==false) && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
				return true;
			}
			break;

		case 'blonde-girls':
			if ($items['HairColor'] == 'blond' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
				return true;
			}
			break;

		case 'bondage':
			if ((strpos($items['Fetishes'], 'bdsm')!==false || strpos($items['Fetishes'], 'dominant')!==false || strpos($items['Fetishes'], 'femdom')!==false) && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
				return true;
			}
			break;

		case 'brunette-girls':
			if ($items['HairColor'] == 'brown' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
				return true;
			}
			break;

		case 'co-eds':
			if ($items['Age'] >= 21 && $items['Age'] <= 30 && $items['Weight'] >= 70 && $items['Weight'] <= 120 && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
				return true;
			}
			break;

		case 'straight-couples':
			if ($items['Gender'] == 'mf'){
				return true;
			}
			break;

		case 'curvy':
			if ($items['Build'] == 'curvaceous' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
				return true;
			}
			break;

		case 'ebony-girls':
			if ($items['Ethnicity'] == 'ebony' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
				return true;
			}
			break;

		case 'feet-fetish':
			if (strpos($items['Fetishes'], 'feet')!==false && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
				return true;
			}
			break;

		case 'granny':
			if ($items['Age'] >= 51 && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
				return true;
			}
			break;

		case 'group-sex':
			if ($items['Gender'] == 'g'){
				return true;
			}
			break;

		case 'hairy-girls':
			if ($items['PubicHair'] == 'hairy' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
				return true;
			}
			break;

		case 'housewives':
			if ($items['Theme'] == 'housewives' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
				return true;
			}
			break;

		case 'huge-tits':
			if ((strpos($items['CupSize'], 'h')!==false || strpos($items['CupSize'], 'i')!==false || strpos($items['CupSize'], 'j')!==false || strpos($items['CupSize'], 'k+')!==false) && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
				return true;
			}
			break;

		case 'latin-girls':
			if ($items['Ethnicity'] == 'hispanic' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
				return true;
			}
			break;

		case 'leather':
			if (strpos($items['Fetishes'], 'leather')!==false && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
				return true;
			}
			break;

		case 'lesbian-couples':
			if ($items['Gender'] == 'ff'){
				return true;
			}
			break;

		case 'mature-women':
			if ($items['Age'] >= 30 && $items['Age'] <= 50 && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
				return true;
			}
			break;

		case 'medium-tits':
			if ((strpos($items['CupSize'], 'c')!==false || strpos($items['CupSize'], 'd')!==false) && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
				return true;
			}
			break;

		case 'muscle-girls':
			if ($items['Build'] == 'muscular' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
				return true;
			}
			break;

		case 'girlfriends':
			if ($items['Theme'] == 'nonnude' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
				return true;
			}
			break;

		case 'petite-girls':
			if ($items['Build'] == 'petite' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
				return true;
			}
			break;

		case 'pornstars':
			if ($items['Theme'] == 'pornstar' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
				return true;
			}
			break;

		case 'pregnant-women':
			if ($items['Theme'] == 'pregnancy' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
				return true;
			}
			break;

		case 'redhead-girls':
			if ($items['HairColor'] == 'red' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
				return true;
			}
			break;

		case 'shaved':
			if ($items['PubicHair'] == 'bald' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
				return true;
			}
			break;

		case 'small-tits':
			if ((strpos($items['CupSize'], 'a')!==false || strpos($items['CupSize'], 'b')!==false) && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
				return true;
			}
			break;

		case 'smoking-cigars':
			if (strpos($items['Fetishes'], 'smoking')!==false && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
				return true;
			}
			break;

		case 'teen-girls':
			if ($items['Age'] >= 18 && $items['Age'] <= 21 && $items['Weight'] >= 70 && $items['Weight'] <= 120 && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
				return true;
			}
			break;

		case 'girls-with-toys':
			if ($items['Theme'] == 'toys' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
				return true;
			}
			break;

		case 'trannys':
			if ($items['Gender'] == 'tm2f' || $items['Gender'] == 'tf2m'){
				return true;
			}
			break;

		case 'shemales':
			if ($items['Gender'] == 'shm'){
				return true;
			}
			break;

		case 'trimmed':
			if ($items['PubicHair'] == 'trimmed' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
				return true;
			}
			break;

		case 'white-girls':
			if ($items['Ethnicity'] == 'caucasian' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
				return true;
			}
			break;

		// Gay
		case 'alternative':
			if ($items['Theme'] == 'alternative' && $items['Gender'] == 'm'){
				return true;
			}
			break;

		case 'anal-guys':
			if (strpos($items['Fetishes'], 'anal')!==false && $items['Gender'] == 'm'){
				return true;
			}
			break;

		case 'asian-guys':
			if ($items['Ethnicity'] == 'asian' && $items['Gender'] == 'm'){
				return true;
			}
			break;

		case 'athletic-guys':
			if ($items['Build'] == 'athletic' && $items['Gender'] == 'm'){
				return true;
			}
		break;

		case 'BDSM-guys':
			if ((strpos($items['Fetishes'], 'bdsm')!==false || strpos($items['Fetishes'], 'dominant')!==false || strpos($items['Fetishes'], 'femdom')!==false) && $items['Gender'] == 'm'){
				return true;
			}
			break;

		case 'bears':
			if ($items['Theme'] == 'bears' && $items['Gender'] == 'm'){
				return true;
			}
			break;

		case 'bigcock':
			if ((strpos($items['CockSize'], 'big')!==false || strpos($items['whoa'], 'dominant')!==false) && $items['Gender'] == 'm'){
				return true;
			}
			break;

		case 'bi-guys':
			if ($items['SexPref'] == 'bi' && $items['Gender'] == 'm'){
				return true;
			}
			break;

		case 'black-guys':
			if ($items['Ethnicity'] == 'ebony' && $items['Gender'] == 'm'){
				return true;
			}
			break;

		case 'daddy':
			if ($items['Theme'] == 'daddy' && $items['Gender'] == 'm'){
				return true;
			}
			break;

		case 'frat-boys':
			if ($items['Age'] >= 18 && $items['Age'] <= 30 && $items['Gender'] == 'm'){
				return true;
			}
			break;

		case 'gay':
			if ($items['SexPref'] == 'gay' && $items['Gender'] == 'm'){
				return true;
			}
			break;

		case 'gay-couples':
			if ($items['Gender'] == 'mm'){
				return true;
			}
			break;

		case 'guy-friends':
			if ($items['Theme'] == 'nonnude' && $items['Gender'] == 'm'){
				return true;
			}
			break;

		case 'guynextdoor':
			if ($items['Theme'] == 'guynextdoor' && $items['Gender'] == 'm'){
				return true;
			}
			break;

		case 'latino':
			if ($items['Ethnicity'] == 'hispanic' && $items['Gender'] == 'm'){
				return true;
			}
			break;

		case 'mature':
			if ($items['Age'] >= 30 && $items['Age'] <= 50 && $items['Gender'] == 'm'){
				return true;
			}
			break;

		case 'muscle-men':
			if ($items['Build'] == 'muscular' && $items['Gender'] == 'm'){
				return true;
			}
			break;

		case 'straight-guys':
			if ($items['SexPref'] == 'straight' && $items['Gender'] == 'm'){
				return true;
			}
			break;

		case 'uncut':
			if ($items['Circumcised'] == 'uncut' && $items['Gender'] == 'm'){
				return true;
			}
			break;
		}
	}

	return false;
}

?>