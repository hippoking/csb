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

function cb_build_gallery_bio_box($data, $settings_details, $cam_site)
{
	// Validate
	if ($settings_details['display_bio_posts'] != 1){
		return '';
	}

	// Set cam site
	switch($cam_site){

	// Chaturbate
	case '1':
		cb_build_model_bio_gals_cb($data);
		break;

	// Bongacams
	case '2':
		cb_build_model_bio_gals_bc($data);
		break;

	// LiveJasmin
	case '3':
	case '10':
	case '11':
	case '12':
	case '13':
		cb_build_model_bio_gals_lj($data);
		break;

	// Imlive
	case '4':
		cb_build_model_bio_gals_il($data);
		break;

	// Streamate
	case '5':
	case '8':
	case '9':
		cb_build_model_bio_gals_sm($data);
		break;

	// Xlovecam
	case '7':
		cb_build_model_bio_gals_xc($data);
		break;

	// Camsoda
	case '14':
		cb_build_model_bio_gals_cs($data);
		break;

	// Stripchat
	case '15':
		cb_build_model_bio_gals_sc($data);
		break;
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_model_bio_gals_cb($content)
{
	if (empty($content['model_bio_country'])){
		$content['model_bio_country'] = 'N/A';
	}
	if (empty($content['model_bio_tags'])){
		$content['model_bio_tags'] = 'N/A';
	}

	// If category is set
	if (!empty($content['model_bio_gender'])){
	
		// Convert categories
		switch($content['model_bio_gender']) {
		case 'f':
			$content['model_bio_gender'] = 'Female';
			break;
		case 'm':
			$content['model_bio_gender'] = 'Male';
			break;
		case 'c':
			$content['model_bio_gender'] = 'Couple';
			break;
		case 's':
			$content['model_bio_gender'] = 'Trans';
			break;
		}
	}

	echo '<div class="row" id="bio-blog-wrapper">' . "\n";
	echo '<div class="model-bio-wrap-title" align="left">' . "\n";
	echo '<h4 class="bio-blog-title"><i class="fa fa-venus-mars" aria-hidden="true"></i> Model Profile</h4>' . "\n";
	echo '</div>' . "\n";

	echo '<div class="col-md-4">' . "\n";
	echo '<div class="model-bio-wrapper-top" align="left">' . "\n";
	echo '<span class="model-bio-title">Name</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_name'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" align="left">' . "\n";
	echo '<span class="model-bio-title">Age</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_age'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" align="left">' . "\n";
	echo '<span class="model-bio-title">Gender</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_gender'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" id="model-bio-last" align="left">' . "\n";
	echo '<span class="model-bio-title">Birth Date</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_birthday'] . '</span>' . "\n"; 
	echo '</div>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="col-md-4">' . "\n";
	echo '<div class="model-bio-wrapper-top" align="left">' . "\n";
	echo '<span class="model-bio-title">Location</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_country'] . '</span>' . "\n"; 
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" align="left">' . "\n";
	echo '<span class="model-bio-title">Language(s)</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_spoken_languages'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" align="left">' . "\n";
	echo '<span class="model-bio-title">Followers</span>' . "\n";
	echo '<span class="model-bio-limit">' . number_format($content['model_bio_num_followers'], 0) . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" id="model-bio-last" align="left">' . "\n";
	echo '<span class="model-bio-title">HD</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_is_hd'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="col-md-4">' . "\n";
	echo '<div class="model-bio-wrapper-top" align="left">' . "\n";
	echo '<span class="model-bio-title">Current Show</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_current_show'] . '</span>' . "\n"; 
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" align="left">' . "\n";
	echo '<span class="model-bio-title">New Model</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_is_new'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" align="left">' . "\n";
	echo '<span class="model-bio-title">Orientation</span>' . "\n";
	echo '<span class="model-bio-limit">' . ucfirst($content['model_orientation']) . '</span>' . "\n";
	echo '</div>' . "\n";

	if (IS_MULTI){
		echo '<div class="model-bio-wrapper" id="model-bio-last" align="left">' . "\n";
		echo '<span class="model-bio-limit-txt"><span class="model-bio-title-txt">Tags</span> ' . $content['model_bio_tags'] . '</span>' . "\n";
	}
	else {
		echo '<div class="model-bio-wrapper" id="model-bio-last" align="left">' . "\n";
		echo '<span class="model-bio-title">Tags</span>' . "\n";
		echo '<span class="model-bio-limit">' . $content['model_bio_tags'] . '</span>' . "\n";
	}

	echo '</div>' . "\n";
	echo '</div>' . "\n";

	echo '</div>' . "\n";
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_model_bio_gals_bc($content)
{
	if ($content['model_bio_gender'] == 'Male'){
		$title = 'Cock Size';
	}
	else {
		$title = 'Cup Size';
	}

	echo '<div class="row" id="bio-blog-wrapper">' . "\n";
	echo '<div class="model-bio-wrap-title" align="left">' . "\n";
	echo '<h4 class="bio-blog-title"><i class="fa fa-venus-mars" aria-hidden="true"></i> Model Profile</h4>' . "\n";
	echo '</div>' . "\n";

	echo '<div class="col-md-4">' . "\n";
	echo '<div class="model-bio-wrapper-top" align="left">' . "\n";
	echo '<span class="model-bio-title">Name</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_name'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" align="left">' . "\n";
	echo '<span class="model-bio-title">Age</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_age'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" align="left">' . "\n";
	echo '<span class="model-bio-title">Gender</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_gender'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" id="model-bio-last" align="left">' . "\n";
	echo '<span class="model-bio-title">Country</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_country'] . '</span>' . "\n"; 
	echo '</div>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="col-md-4">' . "\n";
	echo '<div class="model-bio-wrapper-top" align="left">' . "\n";
	echo '<span class="model-bio-title">Height</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_height'] . '</span>' . "\n"; 
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" align="left">' . "\n";
	echo '<span class="model-bio-title">Weight</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_weight'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" align="left">' . "\n";
	echo '<span class="model-bio-title">Hair Color</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_hair'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" id="model-bio-last" align="left">' . "\n";
	echo '<span class="model-bio-title">Eye Color</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_eye'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="col-md-4">' . "\n";
	echo '<div class="model-bio-wrapper-top" align="left">' . "\n";
	echo '<span class="model-bio-title">Ethnicity</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_ethnicity'] . '</span>' . "\n"; 
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" align="left">' . "\n";
	echo '<span class="model-bio-title">' . $title . '</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_measurements'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" align="left">' . "\n";
	echo '<span class="model-bio-title">Pubic Hair</span>' . "\n";
	echo '<span class="model-bio-limit">' . ucfirst($content['model_bio_pubic']) . '</span>' . "\n";
	echo '</div>' . "\n";

	if (IS_MULTI){
		echo '<div class="model-bio-wrapper" id="model-bio-last" align="left">' . "\n";
		echo '<span class="model-bio-limit-txt"><span class="model-bio-title-txt">Language</span> ' . $content['model_bio_spoken_languages'] . '</span>' . "\n";
	}
	else {
		echo '<div class="model-bio-wrapper" id="model-bio-last" align="left">' . "\n";
		echo '<span class="model-bio-title">Language</span>' . "\n";
		echo '<span class="model-bio-limit">' . $content['model_bio_spoken_languages'] . '</span>' . "\n";
	}

	echo '</div>' . "\n";
	echo '</div>' . "\n";

	echo '</div>' . "\n";
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_model_bio_gals_lj($content)
{
	if ($content['model_bio_gender'] == 'Male'){
		$title = 'Cock Size';
		$data = $content['model_bio_circumcised'];
	}
	else {
		$title = 'Cup Size';
		$data = $content['model_bio_cup'];
	}

	echo '<div class="row" id="bio-blog-wrapper">' . "\n";
	echo '<div class="model-bio-wrap-title" align="left">' . "\n";
	echo '<h4 class="bio-blog-title"><i class="fa fa-venus-mars" aria-hidden="true"></i> Model Profile</h4>' . "\n";
	echo '</div>' . "\n";

	echo '<div class="col-md-4">' . "\n";
	echo '<div class="model-bio-wrapper-top" align="left">' . "\n";
	echo '<span class="model-bio-title">Name</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_name'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" align="left">' . "\n";
	echo '<span class="model-bio-title">Age</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_age'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" align="left">' . "\n";
	echo '<span class="model-bio-title">Gender</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_gender'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" id="model-bio-last" align="left">' . "\n";
	echo '<span class="model-bio-title">Country</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_country'] . '</span>' . "\n"; 
	echo '</div>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="col-md-4">' . "\n";
	echo '<div class="model-bio-wrapper-top" align="left">' . "\n";
	echo '<span class="model-bio-title">Build</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_build'] . '</span>' . "\n"; 
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" align="left">' . "\n";
	echo '<span class="model-bio-title">Hair Length</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_height'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" align="left">' . "\n";
	echo '<span class="model-bio-title">Hair Color</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_hair'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" id="model-bio-last" align="left">' . "\n";
	echo '<span class="model-bio-title">Eye Color</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_eye'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="col-md-4">' . "\n";
	echo '<div class="model-bio-wrapper-top" align="left">' . "\n";
	echo '<span class="model-bio-title">Ethnicity</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_ethnicity'] . '</span>' . "\n"; 
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" align="left">' . "\n";
	echo '<span class="model-bio-title">' . $title . '</span>' . "\n";
	echo '<span class="model-bio-limit">' . $data . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" align="left">' . "\n";
	echo '<span class="model-bio-title">Preference</span>' . "\n";
	echo '<span class="model-bio-limit">' . ucfirst($content['model_bio_preference']) . '</span>' . "\n";
	echo '</div>' . "\n";

	if (IS_MULTI){
		echo '<div class="model-bio-wrapper" id="model-bio-last" align="left">' . "\n";
		echo '<span class="model-bio-limit-txt"><span class="model-bio-title-txt">Language</span> ' . $content['model_bio_spoken_languages'] . '</span>' . "\n";
	}
	else {
		echo '<div class="model-bio-wrapper" id="model-bio-last" align="left">' . "\n";
		echo '<span class="model-bio-title">Language</span>' . "\n";
		echo '<span class="model-bio-limit">' . $content['model_bio_spoken_languages'] . '</span>' . "\n";
	}

	echo '</div>' . "\n";
	echo '</div>' . "\n";

	echo '</div>' . "\n";
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_model_bio_gals_il($content)
{
	if ($content['model_bio_gender'] == 'gay'){
		$title = 'Cock Size';
		$data = 'N/A';
	}
	else {
		$title = 'Cup Size';
		$data = $content['model_bio_cup'];
	}

	echo '<div class="row" id="bio-blog-wrapper">' . "\n";
	echo '<div class="model-bio-wrap-title" align="left">' . "\n";
	echo '<h4 class="bio-blog-title"><i class="fa fa-venus-mars" aria-hidden="true"></i> Model Profile</h4>' . "\n";
	echo '</div>' . "\n";

	echo '<div class="col-md-4">' . "\n";
	echo '<div class="model-bio-wrapper-top" align="left">' . "\n";
	echo '<span class="model-bio-title">Name</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_name'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" align="left">' . "\n";
	echo '<span class="model-bio-title">Age</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_age'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" align="left">' . "\n";
	echo '<span class="model-bio-title">Gender</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_gender'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" id="model-bio-last" align="left">' . "\n";
	echo '<span class="model-bio-title">Stars</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_stars'] . '</span>' . "\n"; 
	echo '</div>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="col-md-4">' . "\n";
	echo '<div class="model-bio-wrapper-top" align="left">' . "\n";
	echo '<span class="model-bio-title">Build</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_build'] . '</span>' . "\n"; 
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" align="left">' . "\n";
	echo '<span class="model-bio-title">Hair Length</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_body_hair'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" align="left">' . "\n";
	echo '<span class="model-bio-title">Hair Color</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_hair'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" id="model-bio-last" align="left">' . "\n";
	echo '<span class="model-bio-title">Eye Color</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_eye'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="col-md-4">' . "\n";
	echo '<div class="model-bio-wrapper-top" align="left">' . "\n";
	echo '<span class="model-bio-title">Ethnicity</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_ethnicity'] . '</span>' . "\n"; 
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" align="left">' . "\n";
	echo '<span class="model-bio-title">' . $title . '</span>' . "\n";
	echo '<span class="model-bio-limit">' . $data . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" align="left">' . "\n";
	echo '<span class="model-bio-title">Preference</span>' . "\n";
	echo '<span class="model-bio-limit">' . ucfirst($content['model_bio_preference']) . '</span>' . "\n";
	echo '</div>' . "\n";

	if (IS_MULTI){
		echo '<div class="model-bio-wrapper" id="model-bio-last" align="left">' . "\n";
		echo '<span class="model-bio-limit-txt"><span class="model-bio-title-txt">Language</span> ' . $content['model_bio_spoken_languages'] . '</span>' . "\n";
	}
	else {
		echo '<div class="model-bio-wrapper" id="model-bio-last" align="left">' . "\n";
		echo '<span class="model-bio-title">Language</span>' . "\n";
		echo '<span class="model-bio-limit">' . $content['model_bio_spoken_languages'] . '</span>' . "\n";
	}


	echo '</div>' . "\n";
	echo '</div>' . "\n";

	echo '</div>' . "\n";
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_model_bio_gals_sm($content)
{
	if ($content['model_bio_gender'] == 'gay' || $content['model_bio_gender'] == 'Male'){
		$title = 'Circumcised';
		$data = $content['model_bio_circumcised'];
	}
	else {
		$title = 'Cup Size';
		$data = $content['model_bio_cup'];
	}

	echo '<div class="row" id="bio-blog-wrapper">' . "\n";
	echo '<div class="model-bio-wrap-title" align="left">' . "\n";
	echo '<h4 class="bio-blog-title"><i class="fa fa-venus-mars" aria-hidden="true"></i> Model Profile</h4>' . "\n";
	echo '</div>' . "\n";

	echo '<div class="col-md-4">' . "\n";
	echo '<div class="model-bio-wrapper-top" align="left">' . "\n";
	echo '<span class="model-bio-title">Name</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_name'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" align="left">' . "\n";
	echo '<span class="model-bio-title">Age</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_age'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" align="left">' . "\n";
	echo '<span class="model-bio-title">Gender</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_gender'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" id="model-bio-last" align="left">' . "\n";
	echo '<span class="model-bio-title">Zodiac</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_zodiac'] . '</span>' . "\n"; 
	echo '</div>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="col-md-4">' . "\n";
	echo '<div class="model-bio-wrapper-top" align="left">' . "\n";
	echo '<span class="model-bio-title">Build</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_build'] . '</span>' . "\n"; 
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" align="left">' . "\n";
	echo '<span class="model-bio-title">Hair</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_hair'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" align="left">' . "\n";
	echo '<span class="model-bio-title">Height</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_height'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" id="model-bio-last" align="left">' . "\n";
	echo '<span class="model-bio-title">Weight</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_weight'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="col-md-4">' . "\n";
	echo '<div class="model-bio-wrapper-top" align="left">' . "\n";
	echo '<span class="model-bio-title">Eye Color</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_eye'] . '</span>' . "\n"; 
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" align="left">' . "\n";
	echo '<span class="model-bio-title">Ethnicity</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_ethnicity'] . '</span>' . "\n"; 
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" align="left">' . "\n";
	echo '<span class="model-bio-title">' . $title . '</span>' . "\n";
	echo '<span class="model-bio-limit">' . $data . '</span>' . "\n";
	echo '</div>' . "\n";

	if (IS_MULTI){
		echo '<div class="model-bio-wrapper" id="model-bio-last" align="left">' . "\n";
		echo '<span class="model-bio-limit-txt"><span class="model-bio-title-txt">Preference</span> ' . $content['model_bio_preference'] . '</span>' . "\n";
	}
	else {
		echo '<div class="model-bio-wrapper" id="model-bio-last" align="left">' . "\n";
		echo '<span class="model-bio-title">Preference</span>' . "\n";
		echo '<span class="model-bio-limit">' . ucfirst($content['model_bio_preference']). '</span>' . "\n";
	}

	echo '</div>' . "\n";
	echo '</div>' . "\n";

	echo '</div>' . "\n";
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_model_bio_gals_xc($content)
{
	if (!empty($content['model_bio_display_name']) && $content['model_bio_display_name'] !== 'N/A'){
		$content['model_bio_display_name'] = $content['model_bio_display_name'];
	}
	else {
		$content['model_bio_display_name'] = ucfirst($content['model_name']);
	}

	// Set gender
	switch($content['model_bio_gender']) {
	case 'Fetish Female':
	case 'Girls':
	case 'Ladies':
	case 'Lesbians':
	case 'MILF':
	case 'Mature Female':
		$model_orientation = 'Female';
		break;

	case 'Threesome':
	case 'Couples':
		$model_orientation = 'Group';
		break;

	case 'Boys':
		$model_orientation = 'MaLe';
		break;

	case 'Transsexual':
	case 'Transsexual Couples':
		$model_orientation = 'Shemale';
		break;
	}

	echo '<div class="row" id="bio-blog-wrapper">' . "\n";
	echo '<div class="model-bio-wrap-title" align="left">' . "\n";
	echo '<h4 class="bio-blog-title"><i class="fa fa-venus-mars" aria-hidden="true"></i> Model Profile</h4>' . "\n";
	echo '</div>' . "\n";

	echo '<div class="col-md-4">' . "\n";
	echo '<div class="model-bio-wrapper-top" align="left">' . "\n";
	echo '<span class="model-bio-title">Name</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_name'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" align="left">' . "\n";
	echo '<span class="model-bio-title">Age</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_age'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" align="left">' . "\n";
	echo '<span class="model-bio-title">Gender</span>' . "\n";
	echo '<span class="model-bio-limit">' . $model_orientation . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" id="model-bio-last" align="left">' . "\n";
	echo '<span class="model-bio-title">Category</span>' . "\n";
	echo '<span class="model-bio-limit">' . ucfirst($content['model_category']) . '</span>' . "\n"; 
	echo '</div>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="col-md-4">' . "\n";
	echo '<div class="model-bio-wrapper-top" align="left">' . "\n";
	echo '<span class="model-bio-title">Height</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_height'] . ' cm</span>' . "\n"; 
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" align="left">' . "\n";
	echo '<span class="model-bio-title">Weight</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_weight'] . ' kg</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" align="left">' . "\n";
	echo '<span class="model-bio-title">Hair Color</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_hair'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" id="model-bio-last" align="left">' . "\n";
	echo '<span class="model-bio-title">Eye Color</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_eye'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="col-md-4">' . "\n";
	echo '<div class="model-bio-wrapper-top" align="left">' . "\n";
	echo '<span class="model-bio-title">Ethnicity</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_ethnicity'] . '</span>' . "\n"; 
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" align="left">' . "\n";
	echo '<span class="model-bio-title">Measurement</span>' . "\n";
	echo '<span class="model-bio-limit">' . rtrim($content['model_bio_measurements'], '-') . '</span>' . "\n"; 
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" align="left">' . "\n";
	echo '<span class="model-bio-title">Show Mode</span>' . "\n";
	echo '<span class="model-bio-limit">Free</span>' . "\n";
	echo '</div>' . "\n";

	if (IS_MULTI){
		echo '<div class="model-bio-wrapper" id="model-bio-last" align="left">' . "\n";
		echo '<span class="model-bio-limit-txt"><span class="model-bio-title-txt">Language</span> ' . $content['model_bio_preference'] . '</span>' . "\n";
	}
	else {
		echo '<div class="model-bio-wrapper" id="model-bio-last" align="left">' . "\n";
		echo '<span class="model-bio-title">Language</span>' . "\n";
		echo '<span class="model-bio-limit">' . $content['model_bio_spoken_languages']. '</span>' . "\n";
	}

	echo '</div>' . "\n";
	echo '</div>' . "\n";

	echo '</div>' . "\n";
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_model_bio_gals_cs($content)
{
	if (empty($content['model_bio_tags'])){
		$content['model_bio_tags'] = 'N/A';
	}

	// If category is set
	if (!empty($content['model_bio_gender'])){
	
		// Convert categories
		switch($content['model_bio_gender']) {
		case 'f':
			$content['model_bio_gender'] = 'Female';
			break;
		case 'm':
			$content['model_bio_gender'] = 'Male';
			break;
		case 'c':
			$content['model_bio_gender'] = 'Couple';
			break;
		case 's':
			$content['model_bio_gender'] = 'Trans';
			break;
		}
	}

	echo '<div class="row" id="bio-blog-wrapper">' . "\n";
	echo '<div class="model-bio-wrap-title" align="left">' . "\n";
	echo '<h4 class="bio-blog-title"><i class="fa fa-venus-mars" aria-hidden="true"></i> Model Profile</h4>' . "\n";
	echo '</div>' . "\n";

	echo '<div class="col-md-4">' . "\n";
	echo '<div class="model-bio-wrapper-top" align="left">' . "\n";
	echo '<span class="model-bio-title">Name</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_name'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" id="model-bio-last" align="left">' . "\n";
	echo '<span class="model-bio-title">Gender</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_gender'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="col-md-4">' . "\n";
	echo '<div class="model-bio-wrapper-top" align="left">' . "\n";
	echo '<span class="model-bio-title">Followers</span>' . "\n";
	echo '<span class="model-bio-limit">' . number_format($content['model_bio_num_followers'], 0) . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" id="model-bio-last" align="left">' . "\n";
	echo '<span class="model-bio-title">Current Show</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_current_show'] . '</span>' . "\n"; 
	echo '</div>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="col-md-4">' . "\n";
	echo '<div class="model-bio-wrapper-top" align="left">' . "\n";
	echo '<span class="model-bio-title">Orientation</span>' . "\n";
	echo '<span class="model-bio-limit">' . ucfirst($content['model_orientation']) . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" id="model-bio-last" align="left">' . "\n";
	echo '<span class="model-bio-limit-txt"><span class="model-bio-title-txt">Tags</span> ' . $content['model_bio_tags'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '</div>' . "\n";
	echo '</div>' . "\n";
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_model_bio_gals_sc($content)
{
	if (empty($content['model_bio_tags'])){
		$content['model_bio_tags'] = 'N/A';
	}

	echo '<div class="row" id="bio-blog-wrapper">' . "\n";
	echo '<div class="model-bio-wrap-title" align="left">' . "\n";
	echo '<h4 class="bio-blog-title"><i class="fa fa-venus-mars" aria-hidden="true"></i> Model Profile</h4>' . "\n";
	echo '</div>' . "\n";

	echo '<div class="col-md-4">' . "\n";
	echo '<div class="model-bio-wrapper-top" align="left">' . "\n";
	echo '<span class="model-bio-title">Name</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_name'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" id="model-bio-last" align="left">' . "\n";
	echo '<span class="model-bio-title">Gender</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_gender'] . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="col-md-4">' . "\n";
	echo '<div class="model-bio-wrapper-top" align="left">' . "\n";
	echo '<span class="model-bio-title">Followers</span>' . "\n";
	echo '<span class="model-bio-limit">' . number_format($content['model_bio_num_followers'], 0) . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" id="model-bio-last" align="left">' . "\n";
	echo '<span class="model-bio-title">Country</span>' . "\n";
	echo '<span class="model-bio-limit">' . strtoupper($content['model_bio_country']) . '</span>' . "\n"; 
	echo '</div>' . "\n";

	echo '</div>' . "\n";
	echo '<div class="col-md-4">' . "\n";
	echo '<div class="model-bio-wrapper-top" align="left">' . "\n";
	echo '<span class="model-bio-title">Orientation</span>' . "\n";
	echo '<span class="model-bio-limit">' . ucfirst($content['model_orientation']) . '</span>' . "\n";
	echo '</div>' . "\n";
	echo '<div class="model-bio-wrapper" id="model-bio-last" align="left">' . "\n";
	echo '<span class="model-bio-title">New</span>' . "\n";
	echo '<span class="model-bio-limit">' . $content['model_bio_is_new'] . '</span>' . "\n"; 
	echo '</div>' . "\n";
	echo '</div>' . "\n";
	echo '</div>' . "\n";
}

?>