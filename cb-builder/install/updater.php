<?php

// Set display errors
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
 * @copyright 2016 Cam Blog Builder Software
 * @copyright 2016 Cam Multi Blog Builder Software
 * @copyright 2016 Online Twitter Poster Software
 * @license See license agreement in license.txt
 * @version 2.00
 * @link http://www.roboscripts.net/
 * @file available since Release 1.00
 */

// Required files
require_once dirname(dirname(__FILE__)) . '/functions/mysql.class.php';

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//          (4) Function to get the hostname the script is running under          //
//                                                                                //
//      -@return string containing the hostname (with port number stripped)       //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_get_hostname()
{
	if (!empty($_SERVER['HTTP_HOST'])) {
		$host = explode(':', $_SERVER['HTTP_HOST']);
		$host = $host[0];
	}
	else if (!empty($_SERVER['SERVER_NAME'])) {
		$host = explode(':', $_SERVER['SERVER_NAME']);
		$host = $host[0];
	}

	return $host;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                (4) Function to get the login GUI admin url                     //
//                                                                                //
//                              -@return $url                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_login_url()
{
	$url = 'http://' . trim(cb_get_hostname()) . $_SERVER['REQUEST_URI'];
	$url = substr($url, 0, strrpos( $url, '/')) . '/admin/login.php';
	$url = str_replace('/install', '', $url);
	return $url;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                   (8) Function to set up script settings                       //
//                                                                                //
//                  - @global variable $GLOBALS['_MAX']['CONF']                   //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_set_up_config_variables()
{
	$GLOBALS['_MAX']['CONF'] = cb_parse_ini_file();
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                    (9) Function to parse the config file                       //
//                                                                                //
//                         - @return parse_ini_file();                            //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_parse_ini_file()
{
     return parse_ini_file(WPBD_PATH . '/conf/db.config.php', TRUE);
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                  (10) Function to define constant variables                    //
//                                                                                //
//                         - @global variable by define()                         //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_set_up_constants()
{
	if (!(isset($GLOBALS['_MAX']['CONF']))) {

		if (!defined('WPBD_PATH')) {
			define('WPBD_PATH', dirname(dirname(__FILE__)));
		}
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                 (11) Function to launch the init functions                     //
//                                                                                //
//                           - @global variable $update                           //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_init()
{
	// Set up the UI constants
	cb_set_up_constants();

	// Set up the common configuration variables
	cb_set_up_config_variables();

	// Set errors 
	error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING ^ E_DEPRECATED);
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                   (12) Function to connect to Mysql DB                         //
//                                                                                //
//                       - @global variable $maindb                               //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_connect_to_maindb()
{
	cb_init();

	global $maindb;

	// Main database
	$dbhost_maindb = $GLOBALS['_MAX']['CONF']['database']['host'];
	$dbsocket_maindb = $GLOBALS['_MAX']['CONF']['database']['socket'];
	$dbport_maindb = $GLOBALS['_MAX']['CONF']['database']['port'];
	$dbuname_maindb = $GLOBALS['_MAX']['CONF']['database']['username'];
	$dbpass_maindb = $GLOBALS['_MAX']['CONF']['database']['password'];
	$dbname_maindb = $GLOBALS['_MAX']['CONF']['database']['name'];

	// Main Database
	$maindb = new DB($dbhost_maindb, $dbuname_maindb, $dbpass_maindb, $dbname_maindb);
	$maindb->Connect();

	if ($maindb) {
		return true;
	}
	else {
        	return false;
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                     (10) Function to load the database                         //
//                                                                                //
//                              - @return true;                                   //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_load_database()
{
	cb_connect_to_maindb();
	global $maindb;

/////////////////////
// CREATE NEW TABLES
/////////////////////

$sql = 'CREATE TABLE IF NOT EXISTS `cb_auto_twitting` ( '.
  '`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  '`enable_auto_twitting` varchar(255) NOT NULL DEFAULT "0", '.
  '`add_model_name` varchar(255) NOT NULL DEFAULT "0", '.
  '`model_name_ratio` varchar(255) NOT NULL DEFAULT "0", '.
  '`hashtag_ratio` varchar(255) NOT NULL DEFAULT "0", '.
  '`link_ratio` varchar(255) NOT NULL DEFAULT "0", '.
  '`content_ratio` varchar(255) NOT NULL DEFAULT "0", '.
  'PRIMARY KEY (`entry_id`) '.
  ') ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;';

$sql = "INSERT INTO `cb_auto_twitting` (`entry_id`) VALUES (1);";

  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'CREATE TABLE IF NOT EXISTS `cb_chimp_rewritter` ( '.
  '`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  '`enable_chimp_rewritter_content` varchar(255) NOT NULL DEFAULT "0", '.
  '`enable_chimp_rewritter_twitter` varchar(255) NOT NULL DEFAULT "0", '.
  '`cr_account_email` varchar(255) NULL, '.
  '`cr_api_key` varchar(255) NULL, '.
  '`cr_aid` varchar(255) NULL, '.
  '`cr_synonym_replacement_quality` varchar(255) NOT NULL DEFAULT "0", '.
  '`cr_phrase_replacement_quality` varchar(255) NOT NULL DEFAULT "0", '.
  '`cr_rewrite_sentences` varchar(255) NOT NULL DEFAULT "0", '.
  '`cr_reorder_paragraphs` varchar(255) NOT NULL DEFAULT "0", '.
  '`cr_credit_left` varchar(255) NOT NULL DEFAULT "0", '.
  '`display_auto_content` varchar(255) NOT NULL DEFAULT "0", '. 
  'PRIMARY KEY (`entry_id`) '.
  ') ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;';

  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = "INSERT INTO `cb_chimp_rewritter` (`entry_id`) VALUES (1);";

  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'CREATE TABLE IF NOT EXISTS `cb_display_targeting` ( '.
  '`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  '`targeting_category` varchar(255) NULL, '.
  '`category_name` varchar(255) NULL, '.
  '`category_orientation` varchar(255) NULL, '.
  '`category_gender` varchar(255) NULL, '.
  '`cam_site` varchar(255) NULL, '.  
  'PRIMARY KEY (`entry_id`) '.
  ') ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;';

  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'CREATE TABLE IF NOT EXISTS `cb_footer_links` ( '.
  '`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  '`anchor_name` varchar(255) NULL, '.
  '`site_url` varchar(255) NULL, '.
  'PRIMARY KEY (`entry_id`), '.
  'UNIQUE KEY `site_url` (`site_url`) '.
  ') ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;';

  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'CREATE TABLE IF NOT EXISTS `cb_shorten_links` ( '.
  '`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  '`model_room_url` varchar(255) NULL, '.
  '`shorten_link` varchar(255) NULL, '.
  'PRIMARY KEY (`entry_id`), '.
  'UNIQUE KEY `model_room_url` (`model_room_url`) '.
  ') ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;';

  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'CREATE TABLE IF NOT EXISTS `cb_theme` ( '.
  '`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  '`no_index` varchar(255) NOT NULL DEFAULT "0", '.
  '`site_title` varchar(255) NULL, '.
  '`meta_description_index` varchar(255) NULL, '.
  '`meta_description_galleries` varchar(255) NULL, '.
  '`enable_header_links` varchar(255) NOT NULL DEFAULT "0", '.
  '`header_link_anchor_1` varchar(255) NULL, '.
  '`header_link_url_1` varchar(255) NULL, '.
  '`header_link_anchor_2` varchar(255) NULL, '.
  '`header_link_url_2` varchar(255) NULL, '.
  '`header_link_anchor_3` varchar(255) NULL, '.
  '`header_link_url_3` varchar(255) NULL, '.
  '`header_link_anchor_4` varchar(255) NULL, '.
  '`header_link_url_4` varchar(255) NULL, '.
  '`header_link_anchor_5` varchar(255) NULL, '.
  '`header_link_url_5` varchar(255) NULL, '.
  '`header_link_anchor_6` varchar(255) NULL, '.
  '`header_link_url_6` varchar(255) NULL, '.
  '`footer_left_title` varchar(255) NULL, '.
  '`footer_left_text` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '.
  '`footer_right_img_link` varchar(255) NULL, '.
  '`footer_right_text` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '.
  '`footer_right_button_text` varchar(255) NULL, '.
  '`footer_right_button_link` varchar(255) NULL, '.
  '`enable_site_map` varchar(255) NOT NULL DEFAULT "1", '. 
  '`select_theme` varchar(255) NOT NULL DEFAULT "robo-default", '.
  '`custom_theme_color` varchar(255) NULL, '.
  '`enable_logo_image` varchar(255) NOT NULL DEFAULT "0", '. 
  '`logo_text` varchar(255) NOT NULL DEFAULT "My Cam Site", '.
  '`logo_image` varchar(255) NULL, '.
  '`cache_index` varchar(255) NOT NULL DEFAULT "0", '. 
  '`cache_time` varchar(255) NOT NULL DEFAULT "360", '.
  '`cache_gallery` varchar(255) NOT NULL DEFAULT "0", '. 
  '`cache_time_gallery` varchar(255) NOT NULL DEFAULT "480", '.
  '`enable_tag_filtering` varchar(255) NOT NULL DEFAULT "0", '.
  '`tag_filter` varchar(255) NULL, '.
  '`related_models` varchar(255) NOT NULL DEFAULT "0", '.
  '`enable_tag_page` varchar(255) NOT NULL DEFAULT "0", '.
  '`seo_sep` varchar(255) NOT NULL DEFAULT "1", '.
  '`robots_index_tags` varchar(255) NOT NULL DEFAULT "1", '.
  '`robots_follow_tags` varchar(255) NOT NULL DEFAULT "1", '.
  '`robots_index_tag_page` varchar(255) NOT NULL DEFAULT "1", '.
  '`robots_follow_tag_page` varchar(255) NOT NULL DEFAULT "1", '.
  '`robots_index_pagination` varchar(255) NOT NULL DEFAULT "1", '.
  '`robots_follow_pagination` varchar(255) NOT NULL DEFAULT "1", '.
  '`robots_index_category_page` varchar(255) NOT NULL DEFAULT "1", '.
  '`robots_follow_category_page` varchar(255) NOT NULL DEFAULT "1", '.
  '`no_follow_footer_links` varchar(255) NOT NULL DEFAULT "1", '.
  '`no_follow_aff_links` varchar(255) NOT NULL DEFAULT "0", '.
  '`site_description` varchar(255) NULL, '.
  '`site_title_syntax` varchar(765) NOT NULL DEFAULT "%%sitename%% %%page%% %%sep%% %%sitedesc%%", '.
  '`enable_category_meta_title` varchar(255) NOT NULL DEFAULT "0", '.
  '`gallery_title_syntax` varchar(765) NOT NULL DEFAULT "%%title%% %%sep%% %%sitename%%", '.
  '`tags_title` varchar(255) NULL, '.
  '`tag_title_syntax` varchar(765) NOT NULL DEFAULT "%%tag%% %%page%% %%sep%% %%sitename%%", '.
  '`contact_us_title` varchar(255) NULL, '.
  '`about_us_title` varchar(255) NULL, '.
  '`enable_category_meta_desc` varchar(255) NOT NULL DEFAULT "0", '.
  '`meta_desc_tags` varchar(255) NULL, '.
  '`meta_desc_tag` varchar(255) NULL, '.
  '`meta_desc_contact_us` varchar(255) NULL, '.
  '`meta_desc_about_us` varchar(255) NULL, '.
  '`enable_top_content_title` varchar(255) NOT NULL DEFAULT "0", '.
  '`top_content_title` varchar(255) NULL, '.
  '`enable_top_content_title_gals` varchar(255) NOT NULL DEFAULT "1", '.
  '`top_content_title_gals` varchar(255) NOT NULL DEFAULT ":TITLE:", '.
  '`enable_tags_title` varchar(255) NOT NULL DEFAULT "0", '.
  '`top_content_title_tags` varchar(255) NULL, '.
  '`enable_tag_title` varchar(255) NOT NULL DEFAULT "0", '.
  '`top_content_title_tag` varchar(255) NULL, '.
  '`enable_contact_us` varchar(255) NOT NULL DEFAULT "0", '.
  '`top_content_title_cu` varchar(255) NOT NULL DEFAULT "Contact Us", '.
  '`contact_us_email` varchar(255) NULL, '.
  '`enable_about_us` varchar(255) NOT NULL DEFAULT "0", '.
  '`top_content_title_au` varchar(255) NOT NULL DEFAULT "About Us", '.
  '`display_header_text` varchar(255) NOT NULL DEFAULT "0", '.
  '`index_header_text` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '. 
  '`enable_header_text_category` varchar(255) NOT NULL DEFAULT "0", '.
  '`display_footer_text` varchar(255) NOT NULL DEFAULT "0", '.
  '`index_footer_text` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '. 
  '`enable_footer_text_category` varchar(255) NOT NULL DEFAULT "0", '.
  '`display_gallery_text` varchar(255) NOT NULL DEFAULT "0", '.
  '`gallery_text` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '. 
  '`display_header_text_tags` varchar(255) NOT NULL DEFAULT "0", '.
  '`tags_header_text` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '. 
  '`display_footer_text_tags` varchar(255) NOT NULL DEFAULT "0", '.
  '`tags_footer_text` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '. 
  '`display_header_text_tag` varchar(255) NOT NULL DEFAULT "0", '.
  '`tag_header_text` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '. 
  '`display_footer_text_tag` varchar(255) NOT NULL DEFAULT "0", '.
  '`tag_footer_text` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '. 
  '`contact_us_text` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '. 
  '`about_us_text` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '. 
  'PRIMARY KEY (`entry_id`) '.
  ') ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;';

  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = "INSERT INTO `cb_theme` (`entry_id`) VALUES (1);";

  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'CREATE TABLE IF NOT EXISTS `cb_tweet_by_models` ( '.
  '`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  '`model_id` varchar(255) NOT NULL DEFAULT "0", '.
  '`model_category` varchar(255) NOT NULL DEFAULT "0", '.
  '`model_name` varchar(255) NULL, '.
  '`model_thumbnail` varchar(255) NULL, '.
  '`model_img_path` varchar(255) NULL, '.
  '`model_status` varchar(255) NOT NULL DEFAULT "0", '.
  '`model_was_fetched` varchar(255) NOT NULL DEFAULT "0", '.
  '`model_fetched_time` varchar(255) NOT NULL DEFAULT "0", '.
  '`bitly_url` varchar(255) NULL, '.
  '`tweet_number` varchar(255) NOT NULL DEFAULT "0", '.
  '`is_offline` varchar(255) NOT NULL DEFAULT "0", '.
  '`last_offline_time` varchar(255) NOT NULL DEFAULT "0", '.
  '`is_online` varchar(255) NOT NULL DEFAULT "0", '.
  '`last_online_time` varchar(255) NOT NULL DEFAULT "0", '.
  '`last_checked` varchar(255) NOT NULL DEFAULT "0", '.
  '`last_tweet_time` varchar(255) NOT NULL DEFAULT "0", '.
  'PRIMARY KEY (`entry_id`), '.
  'UNIQUE KEY `model_name` (`model_name`) '.
  ') ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;';

  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'CREATE TABLE IF NOT EXISTS `cb_tweet_hashtags` ( '.
  '`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  '`tweet_hashtag` varchar(255) NULL, '.
  '`model_category` varchar(255) NOT NULL DEFAULT "0", '.
  'PRIMARY KEY (`entry_id`) '.
  ') ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;';

  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'CREATE TABLE IF NOT EXISTS `cb_tweet_name_wrapper` ( '.
  '`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  '`tweet_name_wrapper` varchar(255) NULL, '.
  'PRIMARY KEY (`entry_id`), '.
  'UNIQUE KEY `tweet_name_wrapper` (`tweet_name_wrapper`) '.
  ') ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;';

  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'CREATE TABLE IF NOT EXISTS `cb_tweet_invite_wrapper` ( '.
  '`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  '`tweet_invite_wrapper` varchar(255) NULL, '.
  'PRIMARY KEY (`entry_id`), '.
  'UNIQUE KEY `tweet_invite_wrapper` (`tweet_invite_wrapper`) '.
  ') ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;';

  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'CREATE TABLE IF NOT EXISTS `cb_twitter_posts` ( '.
  '`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  '`account_id` varchar(255) NOT NULL DEFAULT "0", '.
  '`twitter_post` varchar(255) NULL, '.
  'PRIMARY KEY (`entry_id`) '.
  ') ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;';

  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

///////////////////////////////////////
// cb_auto_twitting
///////////////////////////////////////

$sql = 'ALTER TABLE `cb_auto_twitting` ADD `content_ratio` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

///////////////////////////////////////
// cb_chimp_rewritter
///////////////////////////////////////

$sql = 'ALTER TABLE `cb_chimp_rewritter` ADD `display_auto_content` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

///////////////////////////////////////
// cb_galleries
///////////////////////////////////////

$sql = 'ALTER TABLE `cb_galleries` ADD `model_status` varchar(255) NOT NULL DEFAULT "1";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_galleries` ADD `model_thumbnail` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_galleries` ADD `model_bio_chat_room_url` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_galleries` ADD `model_bio_chat_room_url_revshare` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_galleries` CHANGE `gallery_content` `gallery_content` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

///////////////////////////////////////
// cb_online_models
///////////////////////////////////////

$sql = 'ALTER TABLE `cb_online_models` ADD `spinned_url` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_online_models` ADD `spinned_title` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_online_models` ADD `spinned_content` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_online_models` ADD `was_spinned` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_online_models` ADD `cannot_spin` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_online_models` ADD `last_tweet_time` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_online_models` ADD `model_status` varchar(255) NOT NULL DEFAULT "1";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_online_models` ADD `model_thumbnail` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_online_models` ADD `model_bio_banned_countries` varchar(765) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_online_models` ADD `model_bio_chat_room_url` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_online_models` ADD `model_bio_chat_room_url_revshare` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_online_models` CHANGE `spinned_content` `spinned_content` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

///////////////////////////////////////
// cb_script_settings
///////////////////////////////////////

$sql = 'ALTER TABLE `cb_script_settings` ADD `enable_sub_directory` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_script_settings` ADD `sub_directory_folder` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_script_settings` ADD `affiliate_url` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_script_settings` ADD `program_type` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_script_settings` ADD `display_type` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_script_settings` ADD `tracking_code` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_script_settings` ADD `display_auto_content` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_script_settings` ADD `remove_russian_text` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_script_settings` ADD `image_type` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_script_settings` ADD `max_fetch_number` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_script_settings` ADD `display_auto_urls` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_script_settings` ADD `hotlink_pics` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_script_settings` ADD `download_image` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_script_settings` ADD `update_data` varchar(255) NOT NULL DEFAULT "1";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_script_settings` ADD `enable_seo_image` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_script_settings` ADD `seo_image_name` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_script_settings` ADD `auto_title_size` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_script_settings` ADD `select_image_alt` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_script_settings` ADD `clean_database` varchar(255) NOT NULL DEFAULT "1";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_script_settings` ADD `delete_delay` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_script_settings` ADD `create_backup_files` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_script_settings` ADD `compress_backup_files` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_script_settings` ADD `db_cleaner_enable_time` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_script_settings` ADD `db_cleaner_has_run` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_script_settings` ADD `not_found_display_type` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_script_settings` ADD `not_found_category` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

///////////////////////////////////////
// cb_template_settings
///////////////////////////////////////

$sql = 'ALTER TABLE `cb_template_settings` ADD `number_of_thumbs` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_template_settings` ADD `display_footer_links` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_template_settings` ADD `display_randomly` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_template_settings` ADD `enable_sub_directory` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_template_settings` ADD `sub_directory_folder` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_template_settings` ADD `use_spinned_text` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_template_settings` ADD `display_type` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_template_settings` ADD `hotlink_pics` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_template_settings` ADD `gallery_folder` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_template_settings` ADD `index_header_js` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_template_settings` ADD `index_footer_js` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_template_settings` ADD `index_before_header` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_template_settings` ADD `index_after_footer` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_template_settings` ADD `gal_header_js` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_template_settings` ADD `gal_footer_js` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_template_settings` ADD `gal_before_header` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_template_settings` ADD `gal_after_footer` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_template_settings` ADD `number_of_thumbs_gals` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_template_settings` ADD `display_filler_404` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_template_settings` ADD `enable_filler_iframe` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_template_settings` ADD `not_found_display_type` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_template_settings` ADD `not_found_category` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

///////////////////////////////////////
// cb_twitter_settings
///////////////////////////////////////

$sql = 'ALTER TABLE `cb_twitter_settings` ADD `tweet_by_models` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_twitter_settings` ADD `select_twitter_traffic` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_twitter_settings` ADD `custom_url` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

///////////////////////////////////////
// cb_template_settings
///////////////////////////////////////

$sql = 'ALTER TABLE `cb_tweet_hashtags` ADD UNIQUE KEY `tweet_hashtags_select` (tweet_hashtag, model_category);';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

///////////////////////////////////////
// V 2.5
///////////////////////////////////////
// cb_script_settings
///////////////////////////////////////

$sql = 'ALTER TABLE `cb_script_settings` ADD `enable_site_map` varchar(255) NOT NULL DEFAULT "1";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_script_settings` ADD `check_frequency` varchar(255) NOT NULL DEFAULT "weekly";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_script_settings` ADD `priority` varchar(255) NOT NULL DEFAULT "0.60";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_script_settings` ADD `max_records` varchar(255) NOT NULL DEFAULT "200";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_script_settings` ADD `ping_google` varchar(255) NOT NULL DEFAULT "1";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_script_settings` ADD `ping_frequency` varchar(255) NOT NULL DEFAULT "24";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_script_settings` ADD `ping_time` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_script_settings` ADD `select_theme` varchar(255) NOT NULL DEFAULT "robo-default";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_script_settings` ADD `enable_tag_filtering` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_script_settings` ADD `tag_filter` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_script_settings` ADD `enable_tag_page` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_script_settings` ADD `related_models` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_script_settings` ADD `max_number_backup_files` varchar(255) NOT NULL DEFAULT "1";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

///////////////////////////////////////
// V 2.5
///////////////////////////////////////
// cb_template_settings
///////////////////////////////////////

$sql = 'ALTER TABLE `cb_template_settings` ADD `select_theme` varchar(255) NOT NULL DEFAULT "robo-default";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_template_settings` ADD `enable_tag_filtering` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_template_settings` ADD `tag_filter` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_template_settings` ADD `enable_tag_page` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_template_settings` ADD `related_models` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

///////////////////////////////////////
// V 2.5
///////////////////////////////////////
// cb_theme
///////////////////////////////////////

$sql = 'ALTER TABLE `cb_theme` ADD `enable_site_map` varchar(255) NOT NULL DEFAULT "1";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `select_theme` varchar(255) NOT NULL DEFAULT "robo-default";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `custom_theme_color` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `enable_logo_image` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `logo_text` varchar(255) NOT NULL DEFAULT "My Cam Site";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `logo_image` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `cache_index` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `cache_time` varchar(255) NOT NULL DEFAULT "360";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `cache_gallery` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `cache_time_gallery` varchar(255) NOT NULL DEFAULT "480";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `enable_tag_filtering` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `tag_filter` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `related_models` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `enable_tag_page` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `seo_sep` varchar(255) NOT NULL DEFAULT "1";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `robots_index_tags` varchar(255) NOT NULL DEFAULT "1";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `robots_follow_tags` varchar(255) NOT NULL DEFAULT "1";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `robots_index_tag_page` varchar(255) NOT NULL DEFAULT "1";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `robots_follow_tag_page` varchar(255) NOT NULL DEFAULT "1";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `robots_index_pagination` varchar(255) NOT NULL DEFAULT "1";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `robots_follow_pagination` varchar(255) NOT NULL DEFAULT "1";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `robots_index_category_page` varchar(255) NOT NULL DEFAULT "1";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `robots_follow_category_page` varchar(255) NOT NULL DEFAULT "1";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `no_follow_footer_links` varchar(255) NOT NULL DEFAULT "1";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `no_follow_aff_links` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `site_description` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `site_title_syntax` varchar(765) NOT NULL DEFAULT "%%sitename%% %%page%% %%sep%% %%sitedesc%%";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `enable_category_meta_title` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `gallery_title_syntax` varchar(765) NOT NULL DEFAULT "%%title%% %%sep%% %%sitename%%";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `tags_title` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `tag_title_syntax` varchar(765) NOT NULL DEFAULT "%%tag%% %%page%% %%sep%% %%sitename%%";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `contact_us_title` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `about_us_title` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `enable_category_meta_desc` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `meta_desc_tags` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `meta_desc_tag` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `meta_desc_contact_us` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `meta_desc_about_us` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `enable_top_content_title` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `top_content_title` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `enable_top_content_title_gals` varchar(255) NOT NULL DEFAULT "1";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `top_content_title_gals` varchar(255) NOT NULL DEFAULT ":TITLE:";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `enable_tags_title` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `top_content_title_tags` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `enable_tag_title` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `top_content_title_tag` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `enable_contact_us` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `top_content_title_cu` varchar(255) NOT NULL DEFAULT "Contact Us";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `contact_us_email` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `enable_about_us` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `top_content_title_au` varchar(255) NOT NULL DEFAULT "About Us";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `display_header_text` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `index_header_text` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `enable_header_text_category` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `display_footer_text` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `index_footer_text` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `enable_footer_text_category` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `display_gallery_text` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `gallery_text` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `display_header_text_tags` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `tags_header_text` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `display_footer_text_tags` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `tags_footer_text` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `display_header_text_tag` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `tag_header_text` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `display_footer_text_tag` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `tag_footer_text` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `contact_us_text` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `about_us_text` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

///////////////////////////////////////
// V 3.0
///////////////////////////////////////
// cb_aggregator_content
///////////////////////////////////////

$sql = 'ALTER TABLE `cb_aggregator_content` ADD `cam_site` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

///////////////////////////////////////
// V 3.0
///////////////////////////////////////
// cb_categories
///////////////////////////////////////

$sql = 'ALTER TABLE `cb_categories` ADD `meta_title` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_categories` ADD `meta_desc` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_categories` ADD `title_text` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_categories` ADD `header_text` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_categories` ADD `footer_text` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_categories` ADD `cam_site` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'TRUNCATE TABLE `cb_categories`;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;
///////////////////////////////////////
// INSERT NEW CATEGORIES
///////////////////////////////////////

	// Add unique key
	$sql = 'ALTER TABLE `cb_categories` ADD UNIQUE KEY `category_name_select` (`category_name`, `category_orientation`, `cam_site`);';

	// Alter
  	$create = $maindb->Query($sql);
  	$create = null;
  	$sql = null;

	// Categories 1
	$categories_cb = "INSERT INTO `cb_categories` (`category_name`, `category_slug`, `category_orientation`, `cam_site`) VALUES ".
	"('Female', 'female', 'straight', '1'), ".
	"('Male', 'male', 'gay', '1'), ".
	"('Couple', 'couple', 'straight', '1'), ".
	"('Trans', 'trans', 'shemale', '1');";

	// Insert
  	$create = $maindb->Query($categories_cb);
  	$create = null;
  	$sql = null;

	// Categories 2
	$categories_bc = "INSERT INTO `cb_categories` (`category_name`, `category_slug`, `category_orientation`, `cam_site`) VALUES ".
	"('Females', 'females', 'straight', '2'), ".
	"('Lesbians', 'lesbians', 'straight', '2'), ".
	"('Couples', 'couples', 'straight', '2'), ".
	"('Males', 'males', 'gay', '2'), ".
	"('Male Couples', 'male-couples', 'gay', '2'), ".
	"('Transsexuals', 'transsexuals', 'shemale', '2'), ".
	"('Transsexual Couples', 'transsexual-couples', 'shemale', '2');";

	// Insert
  	$create = $maindb->Query($categories_bc);
  	$create = null;
  	$sql = null;

	// Categories 3
	$categories_sm = "INSERT INTO `cb_categories` (`category_name`, `category_slug`, `category_orientation`, `cam_site`) VALUES ".
	"('Anal Sex', 'anal-sex', 'straight', '5'), ".
	"('Asian', 'asian-girls', 'straight', '5'), ".
	"('Babes', 'babes', 'straight', '5'), ".
	"('BBW', 'bbw', 'straight', '5'), ".
	"('Big Tits', 'big-tits', 'straight', '5'), ".
	"('Blonde', 'blonde-girls', 'straight', '5'), ".
	"('Bondage', 'bondage', 'straight', '5'), ".
	"('Brunette', 'brunette-girls', 'straight', '5'), ".
	"('Co-eds', 'co-eds', 'straight', '5'), ".
	"('Couples', 'straight-couples', 'straight', '5'), ".
	"('Curvy', 'curvy', 'straight', '5'), ".
	"('Ebony', 'ebony-girls', 'straight', '5'), ".
	"('Feet Fetish', 'feet-fetish', 'straight', '5'), ".
	"('Granny', 'granny', 'straight', '5'), ".
	"('Group Sex', 'group-sex', 'straight', '5'), ".
	"('Hairy Pussy', 'hairy-girls', 'straight', '5'), ".
	"('Housewives', 'housewives', 'straight', '5'), ".
	"('Huge Tits', 'huge-tits', 'straight', '5'), ".
	"('Latina', 'latin-girls', 'straight', '5'), ".
	"('Leather', 'leather', 'straight', '5'), ".
	"('Lesbian', 'lesbian-couples', 'straight', '5'), ".
	"('Mature', 'mature-women', 'straight', '5'), ".
	"('Medium Tits', 'medium-tits', 'straight', '5'), ".
	"('Muscle', 'muscle-girls', 'straight', '5'), ".
	"('Non-Nude', 'girlfriends', 'straight', '5'), ".
	"('Petite Body', 'petite-girls', 'straight', '5'), ".
	"('Pornstar', 'pornstars', 'straight', '5'), ".
	"('Pregnant', 'pregnant-women', 'straight', '5'), ".
	"('Redhead', 'redhead-girls', 'straight', '5'), ".
	"('Shaved Pussy', 'shaved', 'straight', '5'), ".
	"('Small Tits', 'small-tits', 'straight', '5'), ".
	"('Smoking', 'smoking-cigars', 'straight', '5'), ".
	"('Teen 18+', 'teen-girls', 'straight', '5'), ".
	"('Toys', 'girls-with-toys', 'straight', '5'), ".
	"('Transgender', 'trannys', 'shemale', '5'), ".
	"('Transsexual', 'shemales', 'shemale', '5'), ".
	"('Trimmed Pussy', 'trimmed', 'straight', '5'), ".
	"('White Girls', 'white-girls', 'straight', '5'), ".
	"('Alternative', 'alternative', 'gay', '5'), ".
	"('Anal Sex', 'anal-guys', 'gay', '5'), ".
	"('Asian', 'asian-guys', 'gay', '5'), ".
	"('Athletic', 'athletic-guys', 'gay', '5'), ".
	"('BDSM', 'BDSM-guys', 'gay', '5'), ".
	"('Bears', 'bears', 'gay', '5'), ".
	"('Big Cock', 'bigcock', 'gay', '5'), ".
	"('Bisexual', 'bi-guys', 'gay', '5'), ".
	"('Black', 'black-guys', 'gay', '5'), ".
	"('Couples', 'gay-couples', 'gay', '5'), ".
	"('Daddy', 'daddy', 'gay', '5'), ".
	"('Frat Boys', 'frat-boys', 'gay', '5'), ".
	"('Gay', 'gay', 'gay', '5'), ".
	"('Guy Next Door', 'guynextdoor', 'gay', '5'), ".
	"('Latino', 'latino', 'gay', '5'), ".
	"('Mature', 'mature', 'gay', '5'), ".
	"('Muscle', 'muscle-men', 'gay', '5'), ".
	"('Non-Nude', 'guy-friends', 'gay', '5'), ".
	"('Straight', 'straight-guys', 'gay', '5'), ".
	"('Uncut', 'uncut', 'gay', '5');";

	// Insert
  	$create = $maindb->Query($categories_sm);
  	$create = null;
  	$sql = null;

	// Categories 4
	$categories_lj = "INSERT INTO `cb_categories` (`category_name`, `category_slug`, `category_orientation`, `cam_site`) VALUES ".
	"('Girl', 'girl', 'straight', '3'), ".
	"('Hot Flirt', 'hot-flirt', 'straight', '3'), ".
	"('Soul Mate', 'soul-mate', 'straight', '3'), ".
	"('Lesbian', 'lesbian', 'straight', '3'), ".
	"('Mature Woman', 'mature-woman', 'straight', '3'), ".
	"('Fetish', 'fetish', 'straight', '3'), ".
	"('Couple', 'couple', 'straight', '3'), ".
	"('Boy For Girl', 'boy-for-girl', 'straight', '3'), ".
	"('Gay', 'gay', 'gay', '3'), ".
	"('Transgendered', 'transgendered', 'shemale', '3');";

	// Insert
  	$create = $maindb->Query($categories_lj);
  	$create = null;
  	$sql = null;

	// Categories 5
	$categories_il = "INSERT INTO `cb_categories` (`category_name`, `category_slug`, `category_orientation`, `cam_site`) VALUES ".
	"('Amateurs', 'amateurs', 'straight', '4'), ".
	"('Asians', 'asians', 'straight', '4'), ".
	"('BBW', 'bbw', 'straight', '4'), ".
	"('Black', 'black', 'straight', '4'), ".
	"('Boobs', 'boobs', 'straight', '4'), ".
	"('Fetish', 'fetish', 'straight', '4'), ".
	"('Gay', 'gay', 'gay', '4'), ".
	"('Hardcore', 'hardcore', 'straight', '4'), ".
	"('Latina', 'latina', 'straight', '4'), ".
	"('Lesbians', 'lesbians', 'straight', '4'), ".
	"('Milf', 'milf', 'straight', '4'), ".
	"('Coeds', 'coeds', 'straight', '4'), ".
	"('Tranny', 'tranny', 'shemale', '4'), ".
	"('Indian', 'indian', 'straight', '4');";

	// Insert
  	$create = $maindb->Query($categories_il);
  	$create = null;
  	$sql = null;

	// Categories 6
	$categories_cg = "INSERT INTO `cb_categories` (`category_name`, `category_slug`, `category_orientation`, `cam_site`) VALUES ".
	"('Female', 'female', 'straight', '6'), ".
	"('Male', 'male', 'gay', '6'), ".
	"('Couple', 'couple', 'straight', '6'), ".
	"('Trans', 'trans', 'shemale', '6');";

	// Insert
  	$create = $maindb->Query($categories_cg);
  	$create = null;
  	$sql = null;

	// Categories 7
	$categories_xlc = "INSERT INTO `cb_categories` (`category_name`, `category_slug`, `category_orientation`, `cam_site`) VALUES ".
	"('Boys', 'boys', 'gay', '7'), ".
	"('Couples', 'couples', 'straight', '7'), ".
	"('Fetish', 'fetish', 'straight', '7'), ".
	"('Girls', 'girls', 'straight', '7'), ".
	"('Ladies', 'ladies', 'straight', '7'), ".
	"('Lesbians', 'lesbians', 'straight', '7'), ".
	"('Transexual', 'transexual', 'shemale', '7');";

	// Create table
  	$create = $maindb->Query($categories_xlc);
  	$create = null;
  	$sql = null;

	// Categories 8
	$categories_stme = "INSERT INTO `cb_categories` (`category_name`, `category_slug`, `category_orientation`, `cam_site`) VALUES ".
	"('Alternative', 'alternative', 'gay', '8'), ".
	"('Anal Sex', 'anal-guys', 'gay', '8'), ".
	"('Asian', 'asian-guys', 'gay', '8'), ".
	"('Athletic', 'athletic-guys', 'gay', '8'), ".
	"('BDSM', 'BDSM-guys', 'gay', '8'), ".
	"('Bears', 'bears', 'gay', '8'), ".
	"('Big Cock', 'bigcock', 'gay', '8'), ".
	"('Bisexual', 'bi-guys', 'gay', '8'), ".
	"('Black', 'black-guys', 'gay', '8'), ".
	"('Couples', 'gay-couples', 'gay', '8'), ".
	"('Daddy', 'daddy', 'gay', '8'), ".
	"('Frat Boys', 'frat-boys', 'gay', '8'), ".
	"('Gay', 'gay', 'gay', '8'), ".
	"('Guy Next Door', 'guynextdoor', 'gay', '8'), ".
	"('Latino', 'latino', 'gay', '8'), ".
	"('Mature', 'mature', 'gay', '8'), ".
	"('Muscle', 'muscle-men', 'gay', '8'), ".
	"('Non-Nude', 'guy-friends', 'gay', '8'), ".
	"('Straight', 'straight-guys', 'gay', '8'), ".
	"('Uncut', 'uncut', 'gay', '8');";

	// Insert
  	$create = $maindb->Query($categories_stme);
  	$create = null;
  	$sql = null;

	// Categories 9
	$categories_tsme = "INSERT INTO `cb_categories` (`category_name`, `category_slug`, `category_orientation`, `cam_site`) VALUES ".
	"('Transgender', 'trannys', 'shemale', '9'), ".
	"('Transsexual', 'shemales', 'shemale', '9');";

	// Insert
  	$create = $maindb->Query($categories_tsme);
  	$create = null;
  	$sql = null;

	// Categories 10
	$categories_cabs = "INSERT INTO `cb_categories` (`category_name`, `category_slug`, `category_orientation`, `cam_site`) VALUES ".
	"('Boy For Girl', 'boy-for-girl', 'straight', '10'), ".
	"('Gay', 'gay', 'gay', '10');";

	// Insert
  	$create = $maindb->Query($categories_cabs);
  	$create = null;
  	$sql = null;

	// Categories 11
	$categories_mtrc = "INSERT INTO `cb_categories` (`category_name`, `category_slug`, `category_orientation`, `cam_site`) VALUES ".
	"('Transgendered', 'transgendered', 'shemale', '11');";

	// Insert
  	$create = $maindb->Query($categories_mtrc);
  	$create = null;
  	$sql = null;
 
	// Categories 12
	$categories_matc = "INSERT INTO `cb_categories` (`category_name`, `category_slug`, `category_orientation`, `cam_site`) VALUES ".
	"('Mature Woman', 'mature-woman', 'straight', '12');";

	// Insert
  	$create = $maindb->Query($categories_matc);
  	$create = null;
  	$sql = null;

	// Categories 13
	$categories_lvsa = "INSERT INTO `cb_categories` (`category_name`, `category_slug`, `category_orientation`, `cam_site`) VALUES ".
	"('Girl', 'girl', 'straight', '13'), ".
	"('Hot Flirt', 'hot-flirt', 'straight', '13'), ".
	"('Soul Mate', 'soul-mate', 'straight', '13'), ".
	"('Lesbian', 'lesbian', 'straight', '13'), ".
	"('Mature Woman', 'mature-woman', 'straight', '13'), ".
	"('Fetish', 'fetish', 'straight', '13'), ".
	"('Couple', 'couple', 'straight', '13'), ".
	"('Boy For Girl', 'boy-for-girl', 'straight', '13'), ".
	"('Gay', 'gay', 'gay', '13'), ".
	"('Transgendered', 'transgendered', 'shemale', '13');";

	// Insert
  	$create = $maindb->Query($categories_lvsa);
  	$create = null;
  	$sql = null;

	// Categories 14
	$categories_cs = "INSERT INTO `cb_categories` (`category_name`, `category_slug`, `category_orientation`, `cam_site`) VALUES ".
	"('Female', 'female', 'straight', '14'), ".
	"('Male', 'male', 'gay', '14'), ".
	"('Couple', 'couple', 'straight', '14'), ".
	"('Trans', 'trans', 'shemale', '14');";

	// Insert
  	$create = $maindb->Query($categories_cs);
  	$create = null;
  	$sql = null;

	// Categories 15
	$categories_sc = "INSERT INTO `cb_categories` (`category_name`, `category_slug`, `category_orientation`, `cam_site`) VALUES ".
	"('Female', 'female', 'straight', '15'), ".
	"('Male', 'male', 'gay', '15'), ".
	"('Couple', 'couple', 'straight', '15'), ".
	"('Trans', 'trans', 'shemale', '15');";

	// Insert
  	$create = $maindb->Query($categories_sc);
  	$create = null;
  	$sql = null;

///////////////////////////////////////
// V 3.0
///////////////////////////////////////
// cb_rejected_models
///////////////////////////////////////

$sql = 'ALTER TABLE `cb_rejected_models` ADD UNIQUE KEY `model_name` (`model_name`);';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

///////////////////////////////////////
// V 3.0
///////////////////////////////////////
// cb_script_settings
///////////////////////////////////////

$sql = 'ALTER TABLE `cb_script_settings` ADD `cam_site` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_script_settings` ADD `use_https` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_script_settings` ADD `shortcode` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

///////////////////////////////////////
// V 3.0
///////////////////////////////////////
// cb_template_settings
///////////////////////////////////////

$sql = 'ALTER TABLE `cb_template_settings` ADD `cam_site` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_template_settings` ADD `display_powered_by` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_template_settings` ADD `your_affiliate_id` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_template_settings` ADD `cb_which_iframe` varchar(255) NOT NULL DEFAULT "1";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_template_settings` ADD `iframe_tracking_code` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_template_settings` ADD `index_thumbs_size` varchar(255) NOT NULL DEFAULT "1";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_template_settings` ADD `enable_adblock` varchar(255) NOT NULL DEFAULT "1";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

///////////////////////////////////////
// V 3.0
///////////////////////////////////////
// cb_theme
///////////////////////////////////////

$sql = 'ALTER TABLE `cb_theme` ADD `footer_warning_text` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `infinite_by_button` varchar(255) NOT NULL DEFAULT "1";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `background_theme_color` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `social_sidebar` varchar(255) NOT NULL DEFAULT "1";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `header_bar_color` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `thumb_back_color` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `thumb_link_color` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `thumb_text_color` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `footer_back_color` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `footer_text_color` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `logo_font` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `site_font` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `sidebar_back_color` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `bio_back_color` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `enable_title_category` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `hide_categories` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `meta_keywords` varchar(765) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_theme` ADD `cam_site` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

// Update cb_theme
$sql = "UPDATE `cb_theme` SET `footer_warning_text`='We take no responsibility for the content on any website which we link to, please use your own discretion while surfing the links.' WHERE `entry_id`='1';";
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

///////////////////////////////////////
// V 3.0
///////////////////////////////////////
// cb_users
///////////////////////////////////////

$sql = 'ALTER TABLE `cb_users` CHANGE `license` `license` varchar(765) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

///////////////////////////////////////
// V 3.0
///////////////////////////////////////
// cb_usessions
///////////////////////////////////////

$sql = 'CREATE TABLE IF NOT EXISTS `cb_usessions` ( '.
  	'`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  	'`session_id` varchar(100) NULL, '.
  	'`session_timeout` varchar(100) NULL, '.
  	'`session_status` varchar(100) NULL, '.
  	'`user_identification` varchar(100) NULL, '.
  	'`user_password` varchar(100) NULL, '.
  	'`session_type` varchar(100) NULL, '.
  	'`ip_address` varchar(100) NULL, '.
  	'`date_created` varchar(100) NULL, '.
  	'PRIMARY KEY (`entry_id`) '.
  	') ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;';

  // Create table
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

///////////////////////////////////////
// V 2.3
///////////////////////////////////////
// cb_aggregator_content
///////////////////////////////////////

$sql = 'ALTER TABLE `cb_aggregator_content` ADD `spinned_url` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_aggregator_content` ADD `spinned_title` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_aggregator_content` ADD `spinned_content` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_aggregator_content` ADD `gallery_click_text` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_aggregator_content` ADD `was_spinned` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_aggregator_content` ADD `cannot_spin` varchar(255) NOT NULL DEFAULT "0";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_aggregator_content` CHANGE `model_bio_about_my_show` `model_bio_about_my_show` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_aggregator_content` CHANGE `model_bio_turns_me_on` `model_bio_turns_me_on` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_aggregator_content` CHANGE `model_bio_my_expertise` `model_bio_my_expertise` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_aggregator_content` ADD `model_bio_display_name` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_aggregator_content` ADD `model_bio_spoken_languages` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_aggregator_content` ADD `model_bio_birthday` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_aggregator_content` ADD `model_bio_current_show` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_aggregator_content` ADD `model_bio_is_new` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_aggregator_content` ADD `model_bio_num_followers` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_aggregator_content` ADD `model_bio_is_hd` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_aggregator_content` ADD `model_bio_content` varchar(765) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_aggregator_content` ADD `model_bio_chat_room_url` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_aggregator_content` ADD `model_bio_chat_room_url_revshare` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_aggregator_content` ADD `model_bio_iframe_embed` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_aggregator_content` ADD `model_bio_iframe_embed_revshare` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_aggregator_content` ADD `model_bio_tags` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_aggregator_content` ADD `model_bio_willingnesses` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_aggregator_content` ADD `model_bio_appearances` varchar(765) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_aggregator_content` ADD `model_bio_banned_countries` varchar(765) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_aggregator_content` ADD `model_bio_id` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_aggregator_content` ADD `model_bio_stars` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_aggregator_content` ADD `model_bio_props` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_aggregator_content` CHANGE `model_bio_country` `model_bio_country` varchar(255) CHARACTER SET utf8 COLLATE utf8_bin NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

///////////////////////////////////////
// V 3.1
///////////////////////////////////////
// MU
///////////////////////////////////////

	// Table 39
	$sql = 'CREATE TABLE IF NOT EXISTS `mu_settings` ( '.
  		'`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  		'`license` varchar(255) NULL, '.
  		'`is_multi` varchar(255) NULL, '.
  		'`cam_sites` varchar(255) NULL, '.  
  		'`hide_overlay` varchar(255) NOT NULL DEFAULT "0", '.
  		'`no_cb_cron` varchar(255) NOT NULL DEFAULT "0", '.
  		'`use_id` varchar(255) NOT NULL DEFAULT "0", '.
  		'`display_country_snippet` varchar(255) NOT NULL DEFAULT "0", '.
  		'`snippet_number_thumbs` varchar(255) NOT NULL DEFAULT "8", '.
  		'`snippet_title_top` varchar(255) NULL, '.
  		'`snippet_title_bottom` varchar(255) NULL, '.
  		'`display_by_ajax` varchar(255) NOT NULL DEFAULT "0", '.
  		'`cache_category` varchar(255) NOT NULL DEFAULT "0", '.
  		'`cache_time_category` varchar(255) NOT NULL DEFAULT "360", '.  
  		'`cache_tag` varchar(255) NOT NULL DEFAULT "0", '.  
  		'`cache_time_tag` varchar(255) NOT NULL DEFAULT "360", '.  
  		'`cache_country` varchar(255) NOT NULL DEFAULT "0", '.  
  		'`cache_time_country` varchar(255) NOT NULL DEFAULT "360", '.  
  		'`cache_site` varchar(255) NOT NULL DEFAULT "0", '.  
  		'`cache_time_site` varchar(255) NOT NULL DEFAULT "360", '.  
  		'PRIMARY KEY (`entry_id`) '.
  		') ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;';

	// Create table
  	$create = $maindb->Query($sql);
  	$create = null;
  	$sql = null;

  	// Insert
	$sql = "INSERT INTO `mu_settings` (`entry_id`) VALUES ".
	"(1);";

  	// Insert
  	$create = $maindb->Query($sql);
  	$create = null;
  	$sql = null;

	// Table 40
	$sql = 'CREATE TABLE IF NOT EXISTS `mu_site_settings` ( '.
  		'`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  		'`select_aggregator` varchar(255) NOT NULL DEFAULT "0", '.
  		'`white_label_url` varchar(255) NULL, '.
  		'`affiliate_url` varchar(255) NULL, '.  
  		'`program_type` varchar(255) NOT NULL DEFAULT "0", '.
  		'`tracking_code` varchar(255) NULL, '.
  		'`image_type` varchar(255) NULL, '.
  		'`exclude_categories` varchar(255) NULL, '.
  		'`enable_adp` varchar(255) NOT NULL DEFAULT "1", '.
  		'PRIMARY KEY (`entry_id`) '.
  		') ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;';

	// Create table
  	$create = $maindb->Query($sql);
  	$create = null;
  	$sql = null;
  	// Insert
	$sql = "INSERT INTO `mu_site_settings` (`entry_id`) VALUES ".
	"(1);";

  	// Insert
  	$create = $maindb->Query($sql);
  	$create = null;
  	$sql = null;

  	// Insert
	$sql = "INSERT INTO `mu_site_settings` (`entry_id`) VALUES ".
	"(2);";

  	// Insert
  	$create = $maindb->Query($sql);
  	$create = null;
  	$sql = null;

  	// Insert
	$sql = "INSERT INTO `mu_site_settings` (`entry_id`) VALUES ".
	"(3);";

  	// Insert
  	$create = $maindb->Query($sql);
  	$create = null;
  	$sql = null;

  	// Insert
	$sql = "INSERT INTO `mu_site_settings` (`entry_id`) VALUES ".
	"(4);";

  	// Insert
  	$create = $maindb->Query($sql);
  	$create = null;
  	$sql = null;

  	// Insert
	$sql = "INSERT INTO `mu_site_settings` (`entry_id`) VALUES ".
	"(5);";

  	// Insert
  	$create = $maindb->Query($sql);
  	$create = null;
  	$sql = null;

  	// Insert
	$sql = "INSERT INTO `mu_site_settings` (`entry_id`) VALUES ".
	"(6);";

  	// Insert
  	$create = $maindb->Query($sql);
  	$create = null;
  	$sql = null;

  	// Insert
	$sql = "INSERT INTO `mu_site_settings` (`entry_id`) VALUES ".
	"(7);";

  	// Insert
  	$create = $maindb->Query($sql);
  	$create = null;
  	$sql = null;

  	// Insert
	$sql = "INSERT INTO `mu_site_settings` (`entry_id`) VALUES ".
	"(8);";

  	// Insert
  	$create = $maindb->Query($sql);
  	$create = null;
  	$sql = null;

  	// Insert
	$sql = "INSERT INTO `mu_site_settings` (`entry_id`) VALUES ".
	"(9);";

  	// Insert
  	$create = $maindb->Query($sql);
  	$create = null;
  	$sql = null;

  	// Insert
	$sql = "INSERT INTO `mu_site_settings` (`entry_id`) VALUES ".
	"(10);";

  	// Insert
  	$create = $maindb->Query($sql);
  	$create = null;
  	$sql = null;

  	// Insert
	$sql = "INSERT INTO `mu_site_settings` (`entry_id`) VALUES ".
	"(11);";

  	// Insert
  	$create = $maindb->Query($sql);
  	$create = null;
  	$sql = null;

  	// Insert
	$sql = "INSERT INTO `mu_site_settings` (`entry_id`) VALUES ".
	"(12);";

  	// Insert
  	$create = $maindb->Query($sql);
  	$create = null;
  	$sql = null;

  	// Insert
	$sql = "INSERT INTO `mu_site_settings` (`entry_id`) VALUES ".
	"(13);";

  	// Insert
  	$create = $maindb->Query($sql);
  	$create = null;
  	$sql = null;

  	// Insert
	$sql = "INSERT INTO `mu_site_settings` (`entry_id`) VALUES ".
	"(14);";

  	// Insert
  	$create = $maindb->Query($sql);
  	$create = null;
  	$sql = null;

  	// Insert
	$sql = "INSERT INTO `mu_site_settings` (`entry_id`) VALUES ".
	"(15);";

  	// Insert
  	$create = $maindb->Query($sql);
  	$create = null;
  	$sql = null;

	// Table 41
	$sql = 'CREATE TABLE IF NOT EXISTS `mu_theme` ( '.
  		'`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  		'`categories_meta_title` varchar(255) NULL, '.
  		'`category_title_syntax` varchar(765) NOT NULL DEFAULT "%%category%% %%sep%% %%sitename%%", '.
  		'`countries_meta_title` varchar(255) NULL, '.
  		'`country_title_syntax` varchar(765) NOT NULL DEFAULT "%%country%% %%sep%% %%sitename%%", '.
  		'`cam_sites_title_syntax` varchar(765) NOT NULL DEFAULT "%%category%% %%sep%% %%cam_site%% %%sep%% %%sitename%%", '.
  		'`categories_meta_desc` varchar(255) NULL, '.
  		'`category_meta_desc` varchar(255) NULL, '.
  		'`countries_meta_desc` varchar(255) NULL, '.
  		'`country_meta_desc` varchar(255) NULL, '.
  		'`cam_sites_meta_desc` varchar(255) NULL, '.
  		'`enable_top_categories_title` varchar(255) NOT NULL DEFAULT "0", '.
  		'`top_categories_title` varchar(255) NULL, '.
  		'`enable_top_category_title` varchar(255) NOT NULL DEFAULT "0", '.
  		'`top_category_title` varchar(255) NULL, '.
  		'`enable_top_countries_title` varchar(255) NOT NULL DEFAULT "0", '.
  		'`top_countries_title` varchar(255) NULL, '.
  		'`enable_top_country_title` varchar(255) NOT NULL DEFAULT "0", '.
  		'`top_country_title` varchar(255) NULL, '.
  		'`enable_top_cam_sites_title` varchar(255) NOT NULL DEFAULT "0", '.
  		'`top_cam_sites_title` varchar(255) NULL, '.
  		'`enable_header_categories_text` varchar(255) NOT NULL DEFAULT "0", '.
  		'`header_categories_text` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '.
  		'`enable_footer_categories_text` varchar(255) NOT NULL DEFAULT "0", '.
  		'`footer_categories_text` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '. 
  		'`enable_header_countries_text` varchar(255) NOT NULL DEFAULT "0", '.
  		'`header_countries_text` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '.
  		'`enable_footer_countries_text` varchar(255) NOT NULL DEFAULT "0", '. 
  		'`footer_countries_text` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '.
  		'`enable_footer_country_text` varchar(255) NOT NULL DEFAULT "0", '.
  		'`footer_country_text` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '. 
  		'`enable_footer_category_text` varchar(255) NOT NULL DEFAULT "0", '.
  		'`footer_category_text` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '. 
  		'`enable_footer_cam_sites_text` varchar(255) NOT NULL DEFAULT "0", '.
  		'`footer_cam_sites_text` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '.
  		'`background_theme_color` varchar(255) NULL, '.
  		'`header_bar_color` varchar(255) NULL, '.
  		'`header_link_color` varchar(255) NULL, '.
  		'`header_link_hover_color` varchar(255) NULL, '.
  		'`text_color` varchar(255) NULL, '.
  		'`bio_back_color` varchar(255) NULL, '.
  		'`footer_back_color` varchar(255) NULL, '.
  		'`footer_text_color` varchar(255) NULL, '.
  		'`logo_font` varchar(255) NULL, '.
  		'`site_font` varchar(255) NULL, '.
  		'`hr_color` varchar(255) NULL, '.
  		'`header_second_color` varchar(255) NULL, '.
  		'`enable_footer_links` varchar(255) NOT NULL DEFAULT "0", '.
  		'`footer_link_anchor_1` varchar(255) NULL, '.
  		'`footer_link_url_1` varchar(255) NULL, '.
  		'`footer_link_anchor_2` varchar(255) NULL, '.
  		'`footer_link_url_2` varchar(255) NULL, '.
  		'`footer_link_anchor_3` varchar(255) NULL, '.
  		'`footer_link_url_3` varchar(255) NULL, '.
  		'`footer_link_anchor_4` varchar(255) NULL, '.
  		'`footer_link_url_4` varchar(255) NULL, '.
  		'`footer_link_anchor_5` varchar(255) NULL, '.
  		'`footer_link_url_5` varchar(255) NULL, '.
  		'`footer_text` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '.
  		'`gal_button_text` varchar(255) NULL, '. 
  		'PRIMARY KEY (`entry_id`) '.
  		') ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;';

	// Create table
  	$create = $maindb->Query($sql);
  	$create = null;
  	$sql = null;

  	// Insert
	$sql = "INSERT INTO `mu_theme` (`entry_id`) VALUES ".
	"(1);";

  	// Insert
  	$create = $maindb->Query($sql);
  	$create = null;
  	$sql = null;

$sql = 'ALTER TABLE `cb_category_targeting` ADD `cam_site` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_display_targeting` ADD `cam_site` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_rejected_models` DROP INDEX `model_name`;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_rejected_models` ADD UNIQUE KEY `model_rejected_select` (`model_name`, `cam_site`);';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_galleries` ADD `cam_site` varchar(255) NULL;';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = 'ALTER TABLE `cb_users` ADD `version` varchar(765) NOT NULL DEFAULT "3.4";';
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

$sql = "UPDATE `cb_users` SET `version`='3.4';";
  $create = $maindb->Query($sql);
  $create = null;
  $sql = null;

  return true;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                     (13) Validate the different steps                          //
//                                                                                //
//                          - @return true or false;                              //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

// Validate DB connection
if (isset($_POST['db_connect'])){
	if ($link = cb_connect_to_maindb()){
		header("location: updater.php?step=2&connected=1");
	}
	  else {
		header("location: updater.php?step=1&connected=0");
	}
}

// Load DB
if (isset($_POST['db_load'])){
	if (cb_load_database()){
		header("location: updater.php?step=3&loaded=1");
	}
	  else {
		header("location: updater.php?step=2&loaded=0");
	}
}

?>
<!doctype html public "-//W3C//DTD HTML 4.0 //EN"> 
<html>
<head>
<title>Robo Scripts | Quick Updater</title>
<meta name="robots" content="noindex, nofollow">

<style type="text/css">
body {
  font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
  font-size: 13px; 
  color: #545353;
  margin: 0;
}

/* TABLE
-------------------------------------------------- */
table {
  border: none;
  border-collapse: collapse;
}
.header {
  background: #428BCA;
  background: -webkit-gradient(linear,left top,left bottom,from(#428BCA),to(#326898));
  background: -webkit-linear-gradient(top,#428BCA,#326898);
  background: -moz-linear-gradient(top,#428BCA,#326898);
  background: -ms-linear-gradient(top,#428BCA,#326898);
  background: -o-linear-gradient(top,#428BCA,#326898);
  background: linear-gradient(top,#428BCA,#326898);
  filter:progid:DXImageTransform.Microsoft.gradient(startColorStr='#428BCA',EndColorStr='#326898');
  padding-top: 8px; 
  padding-bottom: 13px;
  margin-top: 0px;
  margin-bottom: 40px;
}
.header .header-text-big {
  font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
  font-size: 16px;
  color: #eee;
  font-weight: bold;
}
.header .header-text-small {
  font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
  font-size: 14px;
  color: #ccc; 
  font-weight: normal; 
}
#server-infos {
  border-bottom: 1px solid #B3B3B3; 
  border-left: 1px solid #B3B3B3; 
  border-right: 1px solid #B3B3B3;
}
#server-infos td {
  border-bottom: 1px solid #eee; 
}
#server-infos .last-tr .text-bottom {
  border-bottom: 1px solid #B3B3B3; 
}
#server-infos tr {
  border-left: 1px solid #B3B3B3; 
  border-right: 1px solid #B3B3B3;
}
td {
  font-size: 11px;
  padding-top: 5px;
  padding-bottom: 5px;
}
td.cron-command {
  font-size: 12px;
  padding-top: 8px;
  padding-bottom: 8px;
}
th {
  background-color: #eee;
  font-size: 11px; 
  text-align: left; 
  padding-right: 30px; 
  border-bottom: 1px solid #2B2B2B; 
  border-top: 1px solid #2B2B2B; 
  background: #404040;
  background:-moz-linear-gradient(top, #808080 0%, #555555 2%, #404040 100%);
  background:-webkit-gradient(linear, left top, left bottom, color-stop(0%,#808080), color-stop(2%,#555555), color-stop(100%,#404040));
  background:-webkit-linear-gradient(top, #808080 0%, #555555 2%,#404040 100%);
  background:-o-linear-gradient(top, #808080 0%, #555555 2%,#404040 100%);
  background:-ms-linear-gradient(top, #808080 0%, #555555 2%,#404040 100%);
  background:linear-gradient(top, #808080 0%, #555555 2%,#404040 100%);
  filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#555555', endColorstr='#404040');
  -ms-filter: "progid:DXImageTransform.Microsoft.gradient(startColorstr='#555555', endColorstr='#404040')";
  -moz-box-shadow: inset 0 1px 0 rgba(255,255,255,0.3);
  -webkit-box-shadow: inset 0 1px 0 rgba(255,255,255,0.3);
  box-shadow: inset 0 1px 0 rgba(255,255,255,0.3);
  color: #fff !important; 
  text-shadow: 0 -1px 0 rgba(0, 0, 0, 0.33); 
  -webkit-font-smoothing: antialiased;
}
th:first-child {
  border-left: 1px solid #2B2B2B; 
}
th:last-child {
  border-right: 1px solid #2B2B2B; 
}
.darker {
  background-color: #f1f1f1;
}
#space-left {
  padding-left: 10px;
} 
.positive {
  color: green;  
  font-weight: bold;
}
.negative {
  color: red; 
  font-weight: bold;
}

/* ALERT BOX
-------------------------------------------------- */
.success {
  color: green; 
  font-weight: bold; 
  padding-top: 10px; 
  padding-bottom: 10px;
}
.warning {
  color: red; 
  font-weight: bold; 
  padding-top: 10px; 
  padding-bottom: 10px;
}
.alert {
  margin-top: 20px;
  border: 1px solid transparent;
  border-radius: 4px;
}
.alert-success {
  background-color: #dff0d8;
  border-color: #d1e1c1;
  color: #3c763d;
}
.alert-warning {
  background-color: #fcf8e3;
  border-color: #faebcc;
  color: #8a6d3b;
}
.alert-danger {
  background-color: #f2dede;
  border-color: #ebccd1;
  color: #a94442;
}
.alert li {
  font-size: 13px; 
  font-weight: normal; 
}

/* LICENSE
-------------------------------------------------- */
.license-text {
  padding: 40px 150px 40px 127px;
}
input.license-input {
  width: 100%;
  height: 30px;
  letter-spacing: -0.01em;
  font-size: 14px;
  font-weight: normal;
  padding-left: 10px;
}
#license-wrapper {
  color: #818181;
  border: 1px solid #DDDDDD;
  -moz-box-shadow:    inset 0 0 8px #E7E7E7;
  -webkit-box-shadow: inset 0 0 8px #E7E7E7;
  box-shadow:         inset 0 0 8px #E7E7E7;
  background: -webkit-gradient(linear, left top, left bottom, from(#FEFEFE), to(#E7E7E7));
  background: -moz-linear-gradient(top,  #FFFFFF,  #F9F9F9);
  filter:  progid:DXImageTransform.Microsoft.gradient(startColorstr='#FEFEFE', endColorstr='#E7E7E7');
  -ms-filter:  progid:DXImageTransform.Microsoft.gradient(startColorstr='#FEFEFE', endColorstr='#E7E7E7');
  border-radius: 3px;
  -moz-border-radius: 3px;
  -webkit-border-radius: 3px;
  margin-top: 10px;
  padding-bottom: 10px;
}
.form-control {
  display: block;
  width: 100%;
  height: 34px;
  padding: 6px 12px;
  font-size: 14px;
  line-height: 1.42857143;
  color: #555555;
  background-color: #ffffff;
  background-image: none;
  border: 1px solid #cccccc;
  border-radius: 4px;
  -webkit-box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075);
  box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075);
  -webkit-transition: border-color ease-in-out .15s, box-shadow ease-in-out .15s;
  transition: border-color ease-in-out .15s, box-shadow ease-in-out .15s;
}
.form-control:focus {
  border-color: #66afe9;
  outline: 0;
  -webkit-box-shadow: inset 0 1px 1px rgba(0,0,0,.075), 0 0 8px rgba(102, 175, 233, 0.6);
  box-shadow: inset 0 1px 1px rgba(0,0,0,.075), 0 0 8px rgba(102, 175, 233, 0.6);
}
.form-control::-moz-placeholder {
  color: #999999;
  opacity: 1;
}
.form-control:-ms-input-placeholder {
  color: #999999;
}
.form-control::-webkit-input-placeholder {
  color: #999999;
}
.form-control[disabled],
.form-control[readonly],
fieldset[disabled] .form-control {
  cursor: not-allowed;
  background-color: #eeeeee;
  opacity: 1;
}
.input-sm {
  height: 30px;
  padding: 5px 10px;
  font-size: 12px;
  line-height: 1.5;
  border-radius: 3px;
}
.login-wrapper {
  font-size: 16px;
  margin-top: 20px;
  padding-top: 40px;
  padding-bottom: 40px;
  border: 1px solid #dddddd;
  border-radius: 4px;
  border: 1px solid #DDDDDD;
  -moz-box-shadow:    inset 0 0 8px #E7E7E7;
  -webkit-box-shadow: inset 0 0 8px #E7E7E7;
  box-shadow:         inset 0 0 8px #E7E7E7;
  background: #f1f1f1;
}
.login-wrapper a {
  color: #0561B4;
  text-decoration: none;
}
.login-wrapper a:hover {
  text-decoration: underline;
}

/* BUTTONS
-------------------------------------------------- */
.btn-login {
  width: 180px;
}
a.btn-login  {
  text-decoration: none;
}
a.btn-login:hover {
  text-decoration: none;
}
.button-wrapper {
  margin-top: 20px;
  padding-top: 40px;
  padding-bottom: 40px;
  border: 1px solid #dddddd;
  border-radius: 4px;
}
.btn-custom-large {
  display: block;
  padding: 10px 16px;
  margin-bottom: 0px;
  font-size: 16px;
  font-weight: 700;
  line-height: 1.42857;
  text-align: center;
  vertical-align: middle;
  text-transform: uppercase;
  cursor: pointer;
  -moz-user-select: none;
  background-image: none;
  border: 1px solid transparent;
  border-radius: 4px 4px 4px 4px;
}
.btn-custom {
  display: block;
  padding: 6px 12px;
  margin-bottom: 0px;
  font-size: 14px;
  font-weight: 400;
  line-height: 1.42857;
  text-align: center;
  vertical-align: middle;
  cursor: pointer;
  -moz-user-select: none;
  background-image: none;
  border: 1px solid transparent;
  border-radius: 4px 4px 4px 4px;
}
.btn-custom:hover {
  text-decoration: none;
}
.btn-custom-blue { 
  background: #428BCA;
  background: -webkit-gradient(linear,left top,left bottom,from(#428BCA),to(#326898));
  background: -webkit-linear-gradient(top,#428BCA,#326898);
  background: -moz-linear-gradient(top,#428BCA,#326898);
  background: -ms-linear-gradient(top,#428BCA,#326898);
  background: -o-linear-gradient(top,#428BCA,#326898);
  background: linear-gradient(top,#428BCA,#326898);
  filter:progid:DXImageTransform.Microsoft.gradient(startColorStr='#428BCA',EndColorStr='#326898');
  border-color: #0561B4;
  -moz-box-shadow: inset 0 1px 0 rgba(255,255,255,0.3);
  -webkit-box-shadow: inset 0 1px 0 rgba(255,255,255,0.3);
  box-shadow: inset 0 1px 0 rgba(255,255,255,0.3);
  color: #fff !important; 
  text-shadow:0 -1px 0 rgba(0,0,0,0.25);
  -webkit-font-smoothing: antialiased; 
}
.btn-custom-blue:hover { 	
  background: #05539A;
  background:-moz-linear-gradient(top, #8FADC9 0%, #376EA1 2%, #05539A 100%);
  background:-webkit-gradient(linear, left top, left bottom, color-stop(0%,#8FADC9), color-stop(2%,#376EA1), color-stop(100%,#05539A));
  background:-webkit-linear-gradient(top, #8FADC9 0%, #376EA1 2%,#05539A 100%);
  background:-o-linear-gradient(top, #8FADC9 0%, #376EA1 2%,#05539A 100%);
  background:-ms-linear-gradient(top, #8FADC9 0%, #376EA1 2%,#05539A 100%);
  background:linear-gradient(top, #8FADC9 0%, #376EA1 2%,#05539A 100%);
  filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#376EA1', endColorstr='#05539A');
  -ms-filter: "progid:DXImageTransform.Microsoft.gradient(startColorstr='#376EA1', endColorstr='#05539A')";
  color: #FFF;
  border-color: #0561B4;
  -moz-box-shadow: inset 0 1px 0 rgba(255,255,255,0.3);
  -webkit-box-shadow: inset 0 1px 0 rgba(255,255,255,0.3);
  box-shadow: inset 0 1px 0 rgba(255,255,255,0.3);
  text-decoration: none;
}
</style>

</head>
<body>
  <div align="center">
    <div class="header" align="center">
      <span class="header-text-big">Robo Scripts <span class="header-text-small">Quick Updater</span></span>
    </div>

    <div align="center" <?php if (!isset($_GET['step'])){echo '';} else {echo 'style="display:none"';} ?> style="padding-top: 40px;">
      <table width="780" align="center" cellpadding="0">
        <tr>
          <td align="center">
            <div width="780" class="alert alert-danger warning" align="center" style="padding-left: 30px;padding-right: 30px;">
              <h3>WARNING! READ THIS BEFORE PROCESSING WITH UPDATE!</h3>
              <ul>
		  <li>Since you are about to update your database we strongly recommand you to do a back-up before processing.</li>
                <li>You can do one directly from your admin panel in <strong>User > DB Back up</strong> and also by using phpMyAdmin if it's installed on your server. You should back-up your DB using both tools if you can...</li>
              </ul>
            </div>
          </td>
       </tr>
      </table>
    </div>

    <div align="center" <?php if (!isset($_GET['step'])){echo '';} else {echo 'style="display:none"';} ?> style="padding-top: 20px;">
      <form action="<?php echo $_SERVER['PHP_SELF']; ?>?step=1" method="post">
        <table width="780" align="center" cellpadding="0">
            <tr>
                <td align="center">
                    <div width="780" class="button-wrapper" align="center">
                        <input type="submit" class="btn-custom-large btn-custom-blue" value="Start Update" />
                    </div>
                </td>
            </tr>
        </table>
      </form>
    </div>

    <?php if (isset($_GET['connected']) && $_GET['connected'] == '1'){?>
    <div align="center">
      <table width="780" align="center" cellpadding="0">
        <tr>
          <td align="center">
            <div width="780" class="alert alert-success success" align="center">
              <h3>Success! Was able to connect to database, continue to step 2</h3>
            </div>
          </td>
       </tr>
      </table>
    </div>
    <?php } else if (isset($_GET['connected']) && $_GET['connected'] == '0'){?>
    <div align="center">
      <table width="780" align="center" cellpadding="0">
        <tr>
          <td align="center">
            <div width="780" class="alert alert-danger warning" align="center">
              <h3>Error! Can't connect to database, make sure you created a database<br /> and added its credentials in /cb-builder/conf/db.config.php</h3>
            </div>
          </td>
        </tr>
      </table>
    </div>
    <?php } ?>

    <div align="center" <?php if ($_GET['step'] == 1){echo '';} else {echo 'style="display:none"';} ?>>
      <form method="post">
      <input type="hidden" name="db_connect" value="1" />
        <table width="780" align="center" cellpadding="0">
            <tr>
                <td align="center">
                    <div width="780" class="button-wrapper" align="center">
                        <input type="submit" class="btn-custom-large btn-custom-blue" value="Check DB Connection" />
                    </div>
                </td>
            </tr>
        </table>
      </form>
    </div>

    <?php if (isset($_GET['loaded']) && $_GET['loaded'] == '1'){?>
    <div align="center">
      <table width="780" align="center" cellpadding="0">
        <tr>
          <td align="center">
            <div width="780" class="alert alert-success success" align="center">
              <h3>Success! Database update is finished</h3>
            </div>
          </td>
       </tr>
      </table>
      <table width="780" align="center" cellpadding="0">
        <tr>
          <td align="center">
            <div width="780" class="login-wrapper" align="center">
              Don't forget to delete the updater.php file.
            </div>
          </td>
       </tr>
      </table>
    </div>
    <div align="center">
      <table width="780" align="center" cellpadding="0">
          <tr>
              <td align="center">
                  <div width="780" class="button-wrapper" align="center">
                     <a href="<?php echo trim(cb_login_url()); ?>" class="btn-custom-large btn-custom-blue btn-login" target="_blank">Log In</a>
                  </div>
              </td>
          </tr>
      </table>
    </div>
    <?php } else if (isset($_GET['loaded']) && $_GET['loaded'] == '0'){?>
    <div align="center">
      <table width="780" align="center" cellpadding="0">
        <tr>
          <td align="center">
            <div width="780" class="alert alert-danger warning" align="center">
              <h3>Error! Can't update database, please try again</h3>
            </div>
          </td>
        </tr>
      </table>
    </div>
    <?php } ?>

    <div align="center" <?php if ($_GET['step'] == 2){echo '';} else {echo 'style="display:none"';} ?>>
      <form method="post">
      <input type="hidden" name="db_load" value="1" />
        <table width="780" align="center" cellpadding="0">
            <tr>
                <td align="center">
                    <div width="780" class="button-wrapper" align="center">
                        <input type="submit" class="btn-custom-large btn-custom-blue" value="Update Database" />
                    </div>
                </td>
            </tr>
        </table>
      </form>
    </div>

  </div>
</body>
</html>