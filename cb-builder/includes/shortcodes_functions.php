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

function cb_build_shortcode_content($data, $content, $cam_site)
{
	// Set cam site
	switch($cam_site){

	// Chaturbate & Camgasm
	case '1':
	case '6':
		return cb_build_shortcode_content_cb($data, $content);
		break;

	// Bongacams
	case '2':
		return cb_build_shortcode_content_bc($data, $content);
		break;

	// LiveJasmin
	case '3':
	case '10':
	case '11':
	case '12':
	case '13':
		return cb_build_shortcode_content_lj($data, $content);
		break;

	// Imlive
	case '4':
		return cb_build_shortcode_content_il($data, $content);
		break;

	// Streamate
	case '5':
	case '8':
	case '9':
		return cb_build_shortcode_content_sm($data, $content);
		break;

	// Xlovecam
	case '7':
		return cb_build_shortcode_content_xc($data, $content);
		break;

	// Camsoda
	case '14':
		return cb_build_shortcode_content_cs($data, $content);
		break;

	// Stripchat
	case '15':
		return cb_build_shortcode_content_sc($data, $content);
		break;
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_shortcode_content_cb($data, $content)
{
      	if (is_array($data) && !empty($content)) {

		// Replace
	  	$content = str_replace("[name]", $data['model_name'], $content);
	  	$content = str_replace("[category]", $data['model_category'], $content);
	  	$content = str_replace("[is_new]", $data['model_bio_is_new'], $content);
	  	$content = str_replace("[num_followers]", $data['model_bio_num_followers'], $content);
	  	$content = str_replace("[tags]", $data['model_bio_tags'], $content);
	  	$content = str_replace("[iframe_embed_pps]", $data['model_bio_iframe_embed'], $content);
	  	$content = str_replace("[iframe_embed_revshare]", $data['model_bio_iframe_embed_revshare'], $content);
	  	$content = str_replace("[location]", $data['model_bio_country'], $content);
	  	$content = str_replace("[chat_room_url_pps]", $data['model_bio_chat_room_url'], $content);
	  	$content = str_replace("[chat_room_url_revshare]", $data['model_bio_chat_room_url_revshare'], $content);
	  	$content = str_replace("[spoken_languages]", $data['model_bio_spoken_languages'], $content);
	  	$content = str_replace("[thumb]", $data['model_thumbnail'], $content);
	  	$content = str_replace("[picture]", $data['model_img_path'], $content);
	  	$content = str_replace("[current_show]", $data['model_bio_current_show'], $content);
	  	$content = str_replace("[birthday]", $data['model_bio_birthday'], $content);
	  	$content = str_replace("[is_hd]", $data['model_bio_is_hd'], $content);
	  	$content = str_replace("[gender]", $data['model_bio_gender'], $content);
	  	$content = str_replace("[age]", $data['model_bio_age'], $content);
	  	$content = str_replace("[room_subject]", $data['model_bio_content'], $content);
	}

	return $content;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_shortcode_content_bc($data, $content)
{
      	if (is_array($data) && !empty($content)) {

		// Replace
	  	$content = str_replace("[name]", $data['model_name'], $content);
	  	$content = str_replace("[age]", $data['model_bio_age'], $content);
	  	$content = str_replace("[thumb]", $data['model_thumbnail'], $content);
	  	$content = str_replace("[picture]", $data['model_img_path'], $content);
	  	$content = str_replace("[category]", $data['model_category'], $content);
	  	$content = str_replace("[turns_on]", $data['model_bio_turns_me_on'], $content);
	  	$content = str_replace("[turns_off]", $data['model_bio_about_my_show'], $content);
	  	$content = str_replace("[members_count]", $data['model_bio_num_followers'], $content);
	  	$content = str_replace("[gender]", $data['model_bio_gender'], $content);
	  	$content = str_replace("[country]", $data['model_bio_country'], $content);
	  	$content = str_replace("[height]", $data['model_bio_height'], $content);
	  	$content = str_replace("[weight]", $data['model_bio_weight'], $content);
	  	$content = str_replace("[ethnicity]", $data['model_bio_ethnicity'], $content);
	  	$content = str_replace("[hair_color]", $data['model_bio_hair'], $content);
	  	$content = str_replace("[eye_color]", $data['model_bio_eye'], $content);
	  	$content = str_replace("[bust_penis_size]", $data['model_bio_measurements'], $content);
	  	$content = str_replace("[pubic_hair]", $data['model_bio_pubic'], $content);
	  	$content = str_replace("[language]", $data['model_bio_spoken_languages'], $content);
	  	$content = str_replace("[embed_chat_url]", $data['model_bio_iframe_embed'], $content);
	  	$content = str_replace("[current_show]", $data['model_bio_current_show'], $content);
	}

	return $content;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_shortcode_content_lj($data, $content)
{
      	if (is_array($data) && !empty($content)) {

		// Replace
	  	$content = str_replace("[name]", $data['model_name'], $content);
	  	$content = str_replace("[status]", $data['model_bio_current_show'], $content);
	  	$content = str_replace("[ethnicity]", $data['model_bio_ethnicity'], $content);
	  	$content = str_replace("[category]", $data['model_category'], $content);
	  	$content = str_replace("[country]", $data['model_bio_country'], $content);
	  	$content = str_replace("[thumb]", $data['model_thumbnail'], $content);
	  	$content = str_replace("[picture]", $data['model_img_path'], $content);
	  	$content = str_replace("[gender]", $data['model_bio_gender'], $content);
	  	$content = str_replace("[biography]", $data['model_bio_about_my_show'], $content);
	  	$content = str_replace("[turnsOn]", $data['model_bio_turns_me_on'], $content);
	  	$content = str_replace("[turnsOff]", $data['model_bio_my_expertise'], $content);
	  	$content = str_replace("[age]", $data['model_bio_age'], $content);
	  	$content = str_replace("[sexualPreference]", $data['model_bio_preference'], $content);
	  	$content = str_replace("[build]", $data['model_bio_build'], $content);
	  	$content = str_replace("[hairLength]", $data['model_bio_heigh'], $content);
	  	$content = str_replace("[hairColor]", $data['model_bio_hair'], $content);
	  	$content = str_replace("[eyeColor]", $data['model_bio_eye'], $content);
	  	$content = str_replace("[breastSize]", $data['model_bio_cup'], $content);
	  	$content = str_replace("[penisSize]", $data['model_bio_circumcised'], $content);
	  	$content = str_replace("[languages]", $data['model_bio_spoken_languages'], $content);
	  	$content = str_replace("[appearances]", $data['model_bio_appearances'], $content);
	  	$content = str_replace("[tags]", $data['model_bio_willingnesses'], $content);
	}

	return $content;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_shortcode_content_il($data, $content)
{
      	if (is_array($data) && !empty($content)) {

		// Replace
	  	$content = str_replace("[name]", $data['model_name'], $content);
	  	$content = str_replace("[BHID]", $data['model_bio_id'], $content);
	  	$content = str_replace("[Description]", $data['model_bio_appearances'], $content);
	  	$content = str_replace("[Expertise]", $data['model_bio_my_expertise'], $content);
	  	$content = str_replace("[AboutMe]", $data['model_bio_about_my_show'], $content);
	  	$content = str_replace("[TurnsOn]", $data['model_bio_turns_me_on'], $content);
	  	$content = str_replace("[TurnsOff]", $data['model_bio_willingnesses'], $content);
	  	$content = str_replace("[Build]", $data['model_bio_build'], $content);
	  	$content = str_replace("[Measurements]", $data['model_bio_measurements'], $content);
	  	$content = str_replace("[Age]", $data['model_bio_age'], $content);
	  	$content = str_replace("[SexualPreferences]", $data['model_bio_preference'], $content);
	  	$content = str_replace("[EyeColor]", $data['model_bio_eye'], $content);
	  	$content = str_replace("[thumb]", $data['model_thumbnail'], $content);
	  	$content = str_replace("[picture]", $data['model_img_path'], $content);
	  	$content = str_replace("[Stars]", $data['model_bio_stars'], $content);
	  	$content = str_replace("[category]", $data['model_category'], $content);
	  	$content = str_replace("[Gender]", $data['model_bio_gender'], $content);
	  	$content = str_replace("[CupSize]", $data['model_bio_cup'], $content);
	  	$content = str_replace("[HairColor]", $data['model_bio_hair'], $content);
	  	$content = str_replace("[HairLength]", $data['model_bio_body_hair'], $content);
	  	$content = str_replace("[Ethnicity]", $data['model_bio_ethnicity'], $content);
	  	$content = str_replace("[Height]", $data['model_bio_height'], $content);
	  	$content = str_replace("[Weight]", $data['model_bio_weight'], $content);
	  	$content = str_replace("[Kinkies]", $data['model_bio_pubic'], $content);
	  	$content = str_replace("[ToysOrProps]", $data['model_bio_props'], $content);
	  	$content = str_replace("[Languages]", $data['model_bio_spoken_languages'], $content);
	}

	return $content;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_shortcode_content_sm($data, $content)
{
      	if (is_array($data) && !empty($content)) {

		// Replace
	  	$content = str_replace("[Name]", $data['model_name'], $content);
	  	$content = str_replace("[thumb]", $data['model_thumbnail'], $content);
	  	$content = str_replace("[picture]", $data['model_img_path'], $content);
	  	$content = str_replace("[category]", $data['model_category'], $content);
	  	$content = str_replace("[Age]", $data['model_bio_age'], $content);
	  	$content = str_replace("[Height]", $data['model_bio_height'], $content);
	  	$content = str_replace("[Weight]", $data['model_bio_weight'], $content);
	  	$content = str_replace("[Gender]", $data['model_bio_gender'], $content);
	  	$content = str_replace("[SexPref]", $data['model_bio_preference'], $content);
	  	$content = str_replace("[HairColor]", $data['model_bio_hair'], $content);
	  	$content = str_replace("[EyeColor]", $data['model_bio_eye'], $content);
	  	$content = str_replace("[Build]", $data['model_bio_build'], $content);
	  	$content = str_replace("[Tags]", $data['model_bio_attributes'], $content);
	  	$content = str_replace("[Zodiac]", $data['model_bio_zodiac'], $content);
	  	$content = str_replace("[Ethnicity]", $data['model_bio_ethnicity'], $content);
	  	$content = str_replace("[CupSize]", $data['model_bio_cup'], $content);
	  	$content = str_replace("[Language]", $data[''], $content);
	  	$content = str_replace("[PubicHair]", $data['model_bio_pubic'], $content);
	  	$content = str_replace("[Country]", $data['model_bio_country'], $content);
	  	$content = str_replace("[About]", $data['model_bio_about_my_show'], $content);
	  	$content = str_replace("[Expertise]", $data['model_bio_my_expertise'], $content);
	  	$content = str_replace("[TurnOns]", $data['model_bio_turns_me_on'], $content);
	  	$content = str_replace("[Measurements]", $data['model_bio_measurements'], $content);
	}

	return $content;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_shortcode_content_xc($data, $content)
{
      	if (is_array($data) && !empty($content)) {

		// Replace
	  	$content = str_replace("[name]", $data['model_name'], $content);
	  	$content = str_replace("[thumb]", $data['model_thumbnail'], $content);
	  	$content = str_replace("[picture]", $data['model_img_path'], $content);
	  	$content = str_replace("[category]", $data['model_category'], $content);
	  	$content = str_replace("[age]", $data['model_bio_age'], $content);
	  	$content = str_replace("[gender]", $data['model_bio_gender'], $content);
	  	$content = str_replace("[height]", $data['model_bio_height'], $content);
	  	$content = str_replace("[weight]", $data['model_bio_weight'], $content);
	  	$content = str_replace("[haircolor]", $data['model_bio_hair'], $content);
	  	$content = str_replace("[eyecolor]", $data['model_bio_eye'], $content);
	  	$content = str_replace("[ethnicity]", $data['model_bio_ethnicity'], $content);
	  	$content = str_replace("[measurements]", $data['model_bio_measurements'], $content);
	  	$content = str_replace("[language]", $data['model_bio_spoken_languages'], $content);
	  	$content = str_replace("[turnons]", $data['model_bio_turns_me_on'], $content);
	  	$content = str_replace("[turnoffs]", $data['model_bio_about_my_show'], $content);
	  	$content = str_replace("[favoriteposition]", $data['model_bio_my_expertise'], $content);
	  	$content = str_replace("[orientation]", $data['model_bio_willingnesses'], $content);
	  	$content = str_replace("[fetish]", $data['model_bio_appearances'], $content);
	  	$content = str_replace("[personnalmessage]", $data['model_bio_content'], $content);
	}

	return $content;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_shortcode_content_cs($data, $content)
{
      	if (is_array($data) && !empty($content)) {

		// Replace
	  	$content = str_replace("[name]", $data['model_name'], $content);
	  	$content = str_replace("[thumb]", $data['model_thumbnail'], $content);
	  	$content = str_replace("[gender]", $data['model_bio_gender'], $content);
	  	$content = str_replace("[subject]", $data['model_bio_content'], $content);
	  	$content = str_replace("[viewers]", $data['model_bio_num_followers'], $content);
	  	$content = str_replace("[tags]", $data['model_bio_tags'], $content);
	}

	return $content;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_shortcode_content_sc($data, $content)
{
      	if (is_array($data) && !empty($content)) {

		// Replace
	  	$content = str_replace("[username]", $data['model_name'], $content);
	  	$content = str_replace("[thumb]", $data['model_thumbnail'], $content);
	  	$content = str_replace("[gender]", $data['model_bio_gender'], $content);
	  	$content = str_replace("[country]", $data['model_bio_country'], $content);
	}

	return $content;
}




?>