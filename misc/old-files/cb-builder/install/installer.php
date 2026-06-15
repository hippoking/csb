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
 * @version 2.20
 * @link http://www.roboscripts.net/
 * @file available since Release 1.00
 */

// Required files
require_once dirname(dirname(__FILE__)) . '/functions/edc.class.php';

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                   (1) Function to check if curl is installed                   //
//                                                                                //
//                            - @return true or false;                            //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function _iscurlinstalled() 
{
	if (in_array('curl', get_loaded_extensions())) {
		return true;
	} 
	else {
		return false;
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                (2) Function to check if mod_rewrite is available               //
//                                                                                //
//                           - @return true or false;                             //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function is_mod_rewrite() 
{
	if(!function_exists('apache_get_modules') ){ 
		return false;
	}
	if(in_array('mod_rewrite',apache_get_modules())){ 
		return true;
	}

	return false;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                    (3) Function to validate the PHP version                    //
//                                                                                //
//                           - @return true or false;                             //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function validate_php_version($data) 
{
	if(strpos($data, '5.2')!==false || strpos($data, '5.3')!==false || strpos($data, '5.4')!==false || 
		strpos($data, '5.5')!==false || strpos($data, '5.6')!==false || strpos($data, '7.')!==false){
		return true;
	}

	return false;
}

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
//                      (5) Function to decrypt a string                          //
//                                                                                //
//                           - @param string $string                              //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_decrypt($string)
{
	$salt = 'Xuhthcrd675FD85';
	$key = md5($salt);
	$iv = md5(md5($key));
	$output = mcrypt_decrypt(MCRYPT_RIJNDAEL_256, md5($key), base64_decode($string), MCRYPT_MODE_CBC, $iv);
	$output = rtrim($output, "");
	return trim($output);
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                   (6) Function to validate IconCube version                    //
//                                                                                //
//                           - @return true or false;                             //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function validate_ion_cube_version($data) 
{
	if($data[0] >= 4){
		return true;
	}

	return false;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                    (7) Function to validate the license key                    //
//                                                                                //
//                           - @param string $string                              //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_validate_license($data)
{
	// Mcrypt failsafe
	if(!function_exists('mcrypt_decrypt')){ 
		$ed_license = new cb_encode_decode_license();
		$license_string = $ed_license->cb_decode_license($data['license_key']);
	}
	else {
		$license_string = cb_decrypt($data['license_key']);
	}

	$split = explode('|', $license_string);
	$license_key = $split[0];
	$script_key = trim($split[1]);
	$current_domain = trim(cb_get_hostname());
	$current_domain = str_replace('www.', '', $current_domain);
	$current_path =  dirname(__FILE__);

	if($license_key == $current_domain && ($script_key == 'CSB' || $script_key == 'CSBU' || $script_key == 'OTP')){
		$link = cb_connect_to_maindb();
		$query = mysqli_query($link, "UPDATE cb_users SET license='$data[license_key]'");
		return true;
	}

	if(strpos($current_path, $license_key)!==false && ($script_key == 'CSB' || $script_key == 'CSBU' || $script_key == 'OTP')){
		$link = cb_connect_to_maindb();
		$query = mysqli_query($link, "UPDATE cb_users SET license='$data[license_key]'");
		return true;
	}

	return false;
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

	// Main database
	$dbhost_maindb = $GLOBALS['_MAX']['CONF']['database']['host'];
	$dbsocket_maindb = $GLOBALS['_MAX']['CONF']['database']['socket'];
	$dbport_maindb = $GLOBALS['_MAX']['CONF']['database']['port'];
	$dbuname_maindb = $GLOBALS['_MAX']['CONF']['database']['username'];
	$dbpass_maindb = $GLOBALS['_MAX']['CONF']['database']['password'];
	$dbname_maindb = $GLOBALS['_MAX']['CONF']['database']['name'];

	// Main Database
	$maindb = @mysqli_connect($dbhost_maindb, $dbuname_maindb, $dbpass_maindb);
	mysqli_select_db($maindb, $dbname_maindb);

	if ($maindb) {
		return $maindb;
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
	$link = cb_connect_to_maindb();

	// Table 1
	$sql = 'CREATE TABLE IF NOT EXISTS `cb_aggregator_content` ( '.
  		'`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  		'`blog_id` varchar(255) NOT NULL DEFAULT "0", '.
  		'`model_name` varchar(255) NULL, '.
  		'`model_category` varchar(255) NULL, '.
  		'`model_orientation` varchar(255) NULL, '.
  		'`model_room_url` varchar(255) NULL, '.
  		'`model_thumbnail` varchar(255) NULL, '.
  		'`model_img_path` varchar(255) NULL, '.
  		'`model_is_online` varchar(255) NOT NULL DEFAULT "0", '.
  		'`model_last_checked` varchar(255) NOT NULL DEFAULT "0", '.
  		'`model_status` varchar(255) NOT NULL DEFAULT "0", '.
  		'`model_bio_name` varchar(255) NULL, '.
  		'`model_bio_age` varchar(255) NULL, '.
  		'`model_bio_gender` varchar(255) NULL, '.
  		'`model_bio_preference` varchar(255) NULL, '.
  		'`model_bio_country` varchar(255) CHARACTER SET utf8 COLLATE utf8_bin NULL, '.
  		'`model_bio_zodiac` varchar(255) NULL, '.
  		'`model_bio_height` varchar(255) NULL, '.
  		'`model_bio_weight` varchar(255) NULL, '.
  		'`model_bio_hair` varchar(255) NULL, '.
  		'`model_bio_eye` varchar(255) NULL, '.
  		'`model_bio_build` varchar(255) NULL, '.
  		'`model_bio_ethnicity` varchar(255) NULL, '.
  		'`model_bio_cup` varchar(255) NULL, '.
  		'`model_bio_pubic` varchar(255) NULL, '.
  		'`model_bio_measurements` varchar(255) NULL, '.
  		'`model_bio_attributes` varchar(255) NULL, '.
  		'`model_bio_body_hair` varchar(255) NULL, '.
  		'`model_bio_circumcised` varchar(255) NULL, '.
  		'`model_bio_about_my_show` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin NULL, '.
  		'`model_bio_turns_me_on` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin NULL, '.
  		'`model_bio_my_expertise` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin NULL, '.
 		'`model_bio_display_name` varchar(255) NULL, '.
  		'`model_bio_spoken_languages` varchar(255) NULL, '.
  		'`model_bio_birthday` varchar(255) NULL, '.
  		'`model_bio_current_show` varchar(255) NULL, '.
  		'`model_bio_is_new` varchar(255) NULL, '.
  		'`model_bio_num_followers` varchar(255) NULL, '.
  		'`model_bio_is_hd` varchar(255) NULL, '.
  		'`model_bio_content` varchar(765) NULL, '.
  		'`model_bio_chat_room_url` varchar(255) NULL, '.
  		'`model_bio_chat_room_url_revshare` varchar(255) NULL, '.
  		'`model_bio_iframe_embed` varchar(255) NULL, '.
  		'`model_bio_iframe_embed_revshare` varchar(255) NULL, '.
  		'`model_bio_tags` varchar(255) NULL, '.
  		'`model_bio_willingnesses` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin NULL, '.
  		'`model_bio_appearances` varchar(765) NULL, '.
  		'`model_bio_banned_countries` varchar(765) NULL, '.
  		'`model_was_used` varchar(255) NOT NULL DEFAULT "0", '.
  		'`model_with_blog` varchar(255) NOT NULL DEFAULT "0", '.
  		'`gone_last_checked` varchar(255) NOT NULL DEFAULT "0", '.
  		'`spinned_url` varchar(255) NULL, '.
  		'`spinned_title` varchar(255) NULL, '.
  		'`spinned_content` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '.
  		'`gallery_click_text` varchar(255) NULL, '.
  		'`was_spinned` varchar(255) NOT NULL DEFAULT "0", '.
  		'`cannot_spin` varchar(255) NOT NULL DEFAULT "0", '.
  		'`model_bio_id` varchar(255) NULL, '.
  		'`model_bio_stars` varchar(255) NULL, '.
  		'`model_bio_props` varchar(255) NULL, '.
  		'`cam_site` varchar(255) NULL, '.
  		'PRIMARY KEY (`entry_id`), '.
  		'UNIQUE KEY `model_name_select` (`model_name`, `cam_site`) '.
  		') ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;';

	// Create table
  	$create = mysqli_query($link, $sql);
  	$sql = null;

	// Table 2
	$sql = 'CREATE TABLE IF NOT EXISTS `cb_aggregator_status` ( '.
  		'`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  		'`aggregator_is_running` varchar(255) NOT NULL DEFAULT "0", '.
  		'`aggregator_last_time` varchar(255) NOT NULL DEFAULT "0", '.
  		'PRIMARY KEY (`entry_id`) '.
  		') ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;';

	// Create table
  	$create = mysqli_query($link, $sql);
  	$sql = null;

  	// Insert 3
	$sql = "INSERT INTO `cb_aggregator_status` (`entry_id`) VALUES (1);";

  	// Insert
  	$insert = mysqli_query($link, $sql);
  	$sql = null;

	// Table 3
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

	// Create table
  	$create = mysqli_query($link, $sql);
  	$sql = null;

	$sql = "INSERT INTO `cb_auto_twitting` (`entry_id`) VALUES (1);";

  	// Insert
  	$insert = mysqli_query($link, $sql);
  	$sql = null;

	// Table 4
	$sql = 'CREATE TABLE IF NOT EXISTS `cb_categories` ( '.
  		'`entry_id` int(11) NOT NULL AUTO_INCREMENT, '. 
  		'`category_name` varchar(255) NULL, '.  
  		'`category_slug` varchar(255) NULL, '.  
  		'`category_orientation` varchar(255) NULL, '.  
  		'`meta_title` varchar(255) NULL, '.
  		'`meta_desc` varchar(255) NULL, '.
  		'`title_text` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '.  
  		'`header_text` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '.  
  		'`footer_text` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '. 
  		'`cam_site` varchar(255) NULL, '.  
  		'PRIMARY KEY (`entry_id`), '.
  		'UNIQUE KEY `category_name_select` (`category_name`, `category_orientation`, `cam_site`) '.
  		') ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;';

	// Create table
  	$create = mysqli_query($link, $sql);
  	$sql = null;

	// Categories 1
	$categories_cb = "INSERT INTO `cb_categories` (`category_name`, `category_slug`, `category_orientation`, `cam_site`) VALUES ".
	"('Female', 'female', 'straight', '1'), ".
	"('Male', 'male', 'gay', '1'), ".
	"('Couple', 'couple', 'straight', '1'), ".
	"('Trans', 'trans', 'shemale', '1');";

	// Insert
  	$insert = mysqli_query($link, $categories_cb);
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
  	$insert = mysqli_query($link, $categories_bc);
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
  	$insert = mysqli_query($link, $categories_sm);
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
  	$insert = mysqli_query($link, $categories_lj);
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
  	$insert = mysqli_query($link, $categories_il);
  	$sql = null;

	// Categories 6
	$categories_cg = "INSERT INTO `cb_categories` (`category_name`, `category_slug`, `category_orientation`, `cam_site`) VALUES ".
	"('Female', 'female', 'straight', '6'), ".
	"('Male', 'male', 'gay', '6'), ".
	"('Couple', 'couple', 'straight', '6'), ".
	"('Trans', 'trans', 'shemale', '6');";

	// Insert
  	$insert = mysqli_query($link, $categories_cg);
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
  	$insert = mysqli_query($link, $categories_xlc);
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
  	$insert = mysqli_query($link, $categories_stme);
  	$sql = null;

	// Categories 9
	$categories_tsme = "INSERT INTO `cb_categories` (`category_name`, `category_slug`, `category_orientation`, `cam_site`) VALUES ".
	"('Transgender', 'trannys', 'shemale', '9'), ".
	"('Transsexual', 'shemales', 'shemale', '9');";

	// Insert
  	$insert = mysqli_query($link, $categories_tsme);
  	$sql = null;

	// Categories 10
	$categories_cabs = "INSERT INTO `cb_categories` (`category_name`, `category_slug`, `category_orientation`, `cam_site`) VALUES ".
	"('Boy For Girl', 'boy-for-girl', 'straight', '10'), ".
	"('Gay', 'gay', 'gay', '10');";

	// Insert
  	$insert = mysqli_query($link, $categories_cabs);
  	$sql = null;

	// Categories 11
	$categories_mtrc = "INSERT INTO `cb_categories` (`category_name`, `category_slug`, `category_orientation`, `cam_site`) VALUES ".
	"('Transgendered', 'transgendered', 'shemale', '11');";

	// Insert
  	$insert = mysqli_query($link, $categories_mtrc);
  	$sql = null;
 
	// Categories 12
	$categories_matc = "INSERT INTO `cb_categories` (`category_name`, `category_slug`, `category_orientation`, `cam_site`) VALUES ".
	"('Mature Woman', 'mature-woman', 'straight', '12');";

	// Insert
  	$insert = mysqli_query($link, $categories_matc);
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
  	$insert = mysqli_query($link, $categories_lvsa);
  	$sql = null;

	// Categories 14
	$categories_cs = "INSERT INTO `cb_categories` (`category_name`, `category_slug`, `category_orientation`, `cam_site`) VALUES ".
	"('Female', 'female', 'straight', '14'), ".
	"('Male', 'male', 'gay', '14'), ".
	"('Couple', 'couple', 'straight', '14'), ".
	"('Trans', 'trans', 'shemale', '14');";

	// Insert
  	$insert = mysqli_query($link, $categories_cs);
  	$sql = null;

	// Categories 15
	$categories_sc = "INSERT INTO `cb_categories` (`category_name`, `category_slug`, `category_orientation`, `cam_site`) VALUES ".
	"('Female', 'female', 'straight', '15'), ".
	"('Male', 'male', 'gay', '15'), ".
	"('Couple', 'couple', 'straight', '15'), ".
	"('Trans', 'trans', 'shemale', '15');";

	// Insert
  	$insert = mysqli_query($link, $categories_sc);
  	$sql = null;

	// Table 5
	$sql = 'CREATE TABLE IF NOT EXISTS `cb_category_targeting` ( '.
  		'`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  		'`targeting_category` varchar(255) NULL, '.
  		'`category_name` varchar(255) NULL, '.
  		'`category_orientation` varchar(255) NULL, '.
  		'`category_gender` varchar(255) NULL, '.
  		'`cam_site` varchar(255) NULL, '.  
  		'PRIMARY KEY (`entry_id`) '.
   		') ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;';

	// Create table
  	$create = mysqli_query($link, $sql);
  	$sql = null;

	// Table 6
	$sql = 'CREATE TABLE IF NOT EXISTS `cb_category_twitter` ( '.
  		'`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  		'`account_id` varchar(255) NOT NULL DEFAULT "0", '.
  		'`targeting_category` varchar(255) NULL, '.
  		'PRIMARY KEY (`entry_id`) '.
  		') ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;';

	// Create table
  	$create = mysqli_query($link, $sql);
  	$sql = null;

	// Table 7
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

	// Create table
  	$create = mysqli_query($link, $sql);
  	$sql = null;

  	// Insert
	$sql = "INSERT INTO `cb_chimp_rewritter` (`entry_id`) VALUES (1);";

  	// Insert
  	$insert = mysqli_query($link, $sql);
  	$sql = null;

	// Table 8
	$sql = 'CREATE TABLE IF NOT EXISTS `cb_content_blog_names` ( '.
  		'`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  		'`entry_batch` varchar(255) NOT NULL DEFAULT "0", '.
  		'`blog_id` varchar(255) NOT NULL DEFAULT "0", '.
  		'`blog_names` varchar(765) NULL, '.
  		'`blog_titles` varchar(255) NULL, '.
  		'`text_orientation` varchar(255) NULL, '.
  		'`used_time` varchar(255) NOT NULL DEFAULT "0", '.
  		'PRIMARY KEY (`entry_id`), '.
  		'UNIQUE KEY `blog_names` (`blog_names`) '.
  		') ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;';

	// Create table
  	$create = mysqli_query($link, $sql);
  	$sql = null;

	// Table 9
	$sql = 'CREATE TABLE IF NOT EXISTS `cb_content_clicked_links` ( '.
  		'`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  		'`entry_batch` varchar(255) NOT NULL DEFAULT "0", '.
  		'`clicked_links` varchar(765) NULL, '.
  		'`text_orientation` varchar(255) NULL, '.
  		'`used_time` varchar(255) NOT NULL DEFAULT "0", '.
  		'PRIMARY KEY (`entry_id`), '.
  		'UNIQUE KEY `clicked_links` (`clicked_links`) '.
  		') ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;';

	// Create table
  	$create = mysqli_query($link, $sql);
  	$sql = null;

	// Table 10
	$sql = 'CREATE TABLE IF NOT EXISTS `cb_content_post_content` ( '.
  		'`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  		'`entry_batch` varchar(255) NOT NULL DEFAULT "0", '.
  		'`post_content` varchar(765) NULL, '.
  		'`text_orientation` varchar(255) NULL, '.
  		'`used_time` varchar(255) NOT NULL DEFAULT "0", '.
  		'PRIMARY KEY (`entry_id`), '.
  		'UNIQUE KEY `post_content` (`post_content`) '.
  		') ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;';

	// Create table
  	$create = mysqli_query($link, $sql);
  	$sql = null;

	// Table 11
	$sql = 'CREATE TABLE IF NOT EXISTS `cb_content_post_titles` ( '.
  		'`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  		'`entry_batch` varchar(255) NOT NULL DEFAULT "0", '.
  		'`post_titles` varchar(255) NULL, '.
  		'`text_orientation` varchar(255) NULL, '.
  		'`used_time` varchar(255) NOT NULL DEFAULT "0", '.
  		'PRIMARY KEY (`entry_id`) '.
  		') ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;';

	// Create table
  	$create = mysqli_query($link, $sql);
  	$sql = null;

	// Table 12
	$sql = 'CREATE TABLE IF NOT EXISTS `cb_content_twitter_post` ( '.
  		'`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  		'`entry_batch` varchar(255) NOT NULL DEFAULT "0", '.
  		'`twitter_post` varchar(765) NULL, '.
  		'`model_status` varchar(255) NOT NULL DEFAULT "0", '.
  		'`text_orientation` varchar(255) NULL, '.
  		'`used_time` varchar(255) NOT NULL DEFAULT "0", '.
  		'PRIMARY KEY (`entry_id`), '.
  		'UNIQUE KEY `twitter_post` (`twitter_post`) '.
  		') ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;';

	// Create table
  	$create = mysqli_query($link, $sql);
  	$sql = null;

	// Table 13
	$sql = 'CREATE TABLE IF NOT EXISTS `cb_display_targeting` ( '.
  		'`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  		'`targeting_category` varchar(255) NULL, '.
  		'`category_name` varchar(255) NULL, '.
  		'`category_orientation` varchar(255) NULL, '.
  		'`category_gender` varchar(255) NULL, '.
  		'`cam_site` varchar(255) NULL, '.  
  		'PRIMARY KEY (`entry_id`) '.
  		') ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;';

	// Create table
  	$create = mysqli_query($link, $sql);
  	$sql = null;

	// Table 14
	$sql = 'CREATE TABLE IF NOT EXISTS `cb_footer_links` ( '.
  		'`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  		'`anchor_name` varchar(255) NULL, '.
  		'`site_url` varchar(255) NULL, '.
  		'PRIMARY KEY (`entry_id`), '.
  		'UNIQUE KEY `site_url` (`site_url`) '.
  		') ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;';

	// Create table
  	$create = mysqli_query($link, $sql);
  	$sql = null;

	// Table 15
	$sql = 'CREATE TABLE IF NOT EXISTS `cb_galleries` ( '.
  		'`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  		'`model_id` varchar(255) NOT NULL DEFAULT "0", '.
  		'`model_name` varchar(255) NULL, '.
  		'`model_thumbnail` varchar(255) NULL, '.
  		'`model_img_path` varchar(255) NULL, '.
  		'`gallery_name` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '.
  		'`gallery_title` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '.
  		'`gallery_content` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '.
  		'`gallery_click_link` varchar(255) NULL, '.
  		'`gallery_click_text` varchar(255) NULL, '.
  		'`model_status` varchar(255) NOT NULL DEFAULT "1", '.
  		'`model_bio_chat_room_url` varchar(255) NULL, '.
  		'`model_bio_chat_room_url_revshare` varchar(255) NULL, '.
  		'`cam_site` varchar(255) NULL, '.  
  		'PRIMARY KEY (`entry_id`), '.
  		'UNIQUE KEY `model_id` (`model_id`) '.
  		') ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;';

	// Create table
  	$create = mysqli_query($link, $sql);
  	$sql = null;

	// Table 16
	$sql = 'CREATE TABLE IF NOT EXISTS `cb_online_models` ( '.
  		'`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  		'`model_id` varchar(255) NOT NULL DEFAULT "0", '.
  		'`model_name` varchar(255) NULL, '.
  		'`model_category` varchar(255) NULL, '.
  		'`model_orientation` varchar(255) NULL, '.
  		'`model_room_url` varchar(255) NULL, '.
  		'`model_thumbnail` varchar(255) NULL, '.
  		'`model_img_path` varchar(255) NULL, '.
  		'`bitly_url` varchar(255) NULL, '.
  		'`model_bio_chat_room_url` varchar(255) NULL, '.
  		'`model_bio_chat_room_url_revshare` varchar(255) NULL, '.
  		'`tweet_number` varchar(255) NOT NULL DEFAULT "0", '.
  		'`is_offline` varchar(255) NOT NULL DEFAULT "0", '.
  		'`last_offline_time` varchar(255) NOT NULL DEFAULT "0", '.
  		'`is_online` varchar(255) NOT NULL DEFAULT "0", '.
  		'`last_online_time` varchar(255) NOT NULL DEFAULT "0", '.
  		'`last_checked` varchar(255) NOT NULL DEFAULT "0", '.
  		'`spinned_url` varchar(255) NULL, '.
  		'`spinned_title` varchar(255) NULL, '.
  		'`spinned_content` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '.
  		'`was_spinned` varchar(255) NOT NULL DEFAULT "0", '.
  		'`cannot_spin` varchar(255) NOT NULL DEFAULT "0", '.
  		'`last_tweet_time` varchar(255) NOT NULL DEFAULT "0", '.
  		'`model_status` varchar(255) NOT NULL DEFAULT "1", '.
  		'`model_bio_banned_countries` varchar(765) NULL, '.
  		'PRIMARY KEY (`entry_id`), '.
  		'UNIQUE KEY `model_name` (`model_name`) '.
  		') ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;';

	// Create table
  	$create = mysqli_query($link, $sql);
  	$sql = null;

	// Table 17
	$sql = 'CREATE TABLE IF NOT EXISTS `cb_posts` ( '.
  		'`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  		'`blog_id` varchar(255) NOT NULL DEFAULT "0", '.
  		'`post_id` varchar(255) NOT NULL DEFAULT "0", '.
  		'`model_id` varchar(255) NOT NULL DEFAULT "0", '.
  		'`post_title` varchar(255) NULL, '.
  		'`post_content` varchar(765) NULL, '.
  		'`post_link` varchar(255) NULL, '.
  		'`post_image` varchar(255) NULL, '.
  		'PRIMARY KEY (`entry_id`) '.
  		') ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;';

	// Create table
  	$create = mysqli_query($link, $sql);
  	$sql = null;

	// Table 18
		$sql = 'CREATE TABLE IF NOT EXISTS `cb_process_status` ( '.
  		'`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  		'`blog_builder_is_running` varchar(255) NOT NULL DEFAULT "0", '.
  		'`blog_builder_last_time` varchar(255) NOT NULL DEFAULT "0", '.
  		'`aggregator_is_running` varchar(255) NOT NULL DEFAULT "0", '.
  		'`aggregator_last_time` varchar(255) NOT NULL DEFAULT "0", '.
  		'`content_creator_is_running` varchar(255) NOT NULL DEFAULT "0", '.
  		'`content_creator_last_time` varchar(255) NOT NULL DEFAULT "0", '.
  		'`blog_poster_is_running` varchar(255) NOT NULL DEFAULT "0", '.
  		'`blog_poster_last_time` varchar(255) NOT NULL DEFAULT "0", '.
  		'`twitter_poster_is_running` varchar(255) NOT NULL DEFAULT "0", '.
  		'`twitter_poster_last_time` varchar(255) NOT NULL DEFAULT "0", '.
  		'PRIMARY KEY (`entry_id`) '.
  		') ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;';

	// Create table
  	$create = mysqli_query($link, $sql);
  	$sql = null;

  	// Insert
	$sql = "INSERT INTO `cb_process_status` (`entry_id`) VALUES (1);";

  	// Insert
  	$insert = mysqli_query($link, $sql);
  	$sql = null;

	// Table 19
	$sql = 'CREATE TABLE IF NOT EXISTS `cb_proxy_list` ( '.
  		'`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  		'`proxies` varchar(255) NULL, '.
  		'`last_used` varchar(255) NOT NULL DEFAULT "0", '.
  		'PRIMARY KEY (`entry_id`), '.
  		'UNIQUE KEY `proxies` (`proxies`) '.
  		') ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;';

	// Create table
  	$create = mysqli_query($link, $sql);
  	$sql = null;

	// Table 20
	$sql = 'CREATE TABLE IF NOT EXISTS `cb_rejected_models` ( '.
  		'`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  		'`model_name` varchar(255) NULL, '.
  		'`cam_site` varchar(255) NULL, '.  
  		'PRIMARY KEY (`entry_id`), '.
  		'UNIQUE KEY `model_rejected_select` (`model_name`, `cam_site`) '.
  		') ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;';

	// Create table
  	$create = mysqli_query($link, $sql);
  	$sql = null;

	// Table 21
	$sql = 'CREATE TABLE IF NOT EXISTS `cb_shorten_links` ( '.
  		'`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  		'`model_room_url` varchar(255) NULL, '.
  		'`shorten_link` varchar(255) NULL, '.
  		'PRIMARY KEY (`entry_id`), '.
  		'UNIQUE KEY `model_room_url` (`model_room_url`) '.
  		') ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;';

	// Create table
  	$create = mysqli_query($link, $sql);
  	$sql = null;

	// Table 22
	$sql = 'CREATE TABLE IF NOT EXISTS `cb_script_settings` ( '.
  		'`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  		'`number_of_blogs` varchar(255) NOT NULL DEFAULT "0", '.
  		'`minimum_posts` varchar(255) NOT NULL DEFAULT "0", '.
  		'`number_of_posts` varchar(255) NULL, '.
  		'`select_permalinks` varchar(255) NOT NULL DEFAULT "0", '.
  		'`use_proxies` varchar(255) NOT NULL DEFAULT "0", '.
  		'`image_folder` varchar(255) NULL, '.
  		'`select_index_file` varchar(255) NULL, '.
  		'`gallery_folder` varchar(255) NULL, '.
  		'`trade_script` varchar(255) NULL, '.
  		'`category_targeting` varchar(255) NOT NULL DEFAULT "0", '.
  		'`select_aggregator` varchar(255) NOT NULL DEFAULT "0", '.
  		'`white_label_url` varchar(255) NULL, '.
  		'`max_online_models` varchar(255) NOT NULL DEFAULT "0", '.
  		'`online_table_builded` varchar(255) NOT NULL DEFAULT "0", '.
  		'`online_builded_time` varchar(255) NOT NULL DEFAULT "0", '.
  		'`enable_filler_content` varchar(255) NOT NULL DEFAULT "0", '.
  		'`which_filler_content` varchar(255) NOT NULL DEFAULT "0", '.
  		'`truncate_filler_content` varchar(255) NOT NULL DEFAULT "0", '.
  		'`current_url` varchar(255) NULL, '.
  		'`enable_sub_directory` varchar(255) NOT NULL DEFAULT "0", '.
  		'`sub_directory_folder` varchar(255) NULL, '.
  		'`affiliate_url` varchar(255) NULL, '.
  		'`program_type` varchar(255) NOT NULL DEFAULT "0", '.
  		'`display_type` varchar(255) NOT NULL DEFAULT "0", '.
  		'`tracking_code` varchar(255) NULL, '.
  		'`display_auto_content` varchar(255) NOT NULL DEFAULT "0", '.
  		'`remove_russian_text` varchar(255) NOT NULL DEFAULT "0", '. 
  		'`image_type` varchar(255) NULL, '. 
  		'`max_fetch_number` varchar(255) NOT NULL DEFAULT "0", '. 
  		'`display_auto_urls` varchar(255) NOT NULL DEFAULT "0", '. 
  		'`hotlink_pics` varchar(255) NOT NULL DEFAULT "0", '. 
  		'`download_image` varchar(255) NOT NULL DEFAULT "0", '. 
  		'`update_data` varchar(255) NOT NULL DEFAULT "1", '. 
  		'`enable_seo_image` varchar(255) NOT NULL DEFAULT "0", '. 
  		'`seo_image_name` varchar(255) NULL, '. 
  		'`auto_title_size` varchar(255) NOT NULL DEFAULT "0", '. 
  		'`select_image_alt` varchar(255) NOT NULL DEFAULT "0", '. 
  		'`clean_database` varchar(255) NOT NULL DEFAULT "1", '.
  		'`delete_delay` varchar(255) NOT NULL DEFAULT "0", '.
  		'`create_backup_files` varchar(255) NOT NULL DEFAULT "0", '.
  		'`compress_backup_files` varchar(255) NOT NULL DEFAULT "0", '.
  		'`db_cleaner_enable_time` varchar(255) NOT NULL DEFAULT "0", '.
  		'`db_cleaner_has_run` varchar(255) NOT NULL DEFAULT "0", '.
  		'`not_found_display_type` varchar(255) NOT NULL DEFAULT "0", '.
  		'`not_found_category` varchar(255) NOT NULL DEFAULT "0", '.
  		'`enable_site_map` varchar(255) NOT NULL DEFAULT "1", '. 
  		'`check_frequency` varchar(255) NOT NULL DEFAULT "weekly", '. 
  		'`priority` varchar(255) NOT NULL DEFAULT "0.60", '. 
  		'`max_records` varchar(255) NOT NULL DEFAULT "200", '. 
  		'`ping_google` varchar(255) NOT NULL DEFAULT "1", '. 
  		'`ping_frequency` varchar(255) NOT NULL DEFAULT "24", '. 
  		'`ping_time` varchar(255) NULL, '. 
  		'`select_theme` varchar(255) NOT NULL DEFAULT "robo-default", '. 
  		'`enable_tag_filtering` varchar(255) NOT NULL DEFAULT "0", '.
  		'`tag_filter` varchar(255) NULL, '.
  		'`enable_tag_page` varchar(255) NOT NULL DEFAULT "0", '.
  		'`related_models` varchar(255) NOT NULL DEFAULT "0", '.
  		'`max_number_backup_files` varchar(255) NOT NULL DEFAULT "1", '.
  		'`cam_site` varchar(255) NOT NULL DEFAULT "0", '. 
  		'`use_https` varchar(255) NOT NULL DEFAULT "0", '.
  		'`shortcode` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '. 
  		'PRIMARY KEY (`entry_id`) '.
  		') ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;';

	// Create table
  	$create = mysqli_query($link, $sql);
  	$sql = null;

  	// Insert
	$sql = "INSERT INTO `cb_script_settings` (`entry_id`, `number_of_blogs`, `number_of_posts`, `select_permalinks`, `image_folder`, `gallery_folder`, `max_online_models`, `enable_filler_content`, `program_type`, `hotlink_pics`, `auto_title_size`, `delete_delay`) VALUES ".
	"(1, 50, '1', 1, '/img/', '/cam/', 500, 1, 2, 1, 1, '172800');";

  	// Insert
  	$insert = mysqli_query($link, $sql);
  	$sql = null;

	// Table 23
	$sql = 'CREATE TABLE IF NOT EXISTS `cb_statistics` ( '.
  		'`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  		'`blog_id` varchar(255) NOT NULL DEFAULT "0", '.
  		'`blog_name` varchar(255) NULL, '.
  		'`model_id` varchar(255) NOT NULL DEFAULT "0", '.
  		'`model_name` varchar(255) NULL, '.
  		'`blog_category` varchar(255) NULL, '.
  		'`blog_orientation` varchar(255) NULL, '.
  		'`model_img_path` varchar(255) NULL, '.
  		'`blog_was_created` varchar(255) NOT NULL DEFAULT "0", '.
  		'`blog_created_time` varchar(255) NOT NULL DEFAULT "0", '.
  		'`number_of_posts` varchar(255) NOT NULL DEFAULT "0", '.
  		'`last_posted` varchar(255) NOT NULL DEFAULT "0", '.
  		'`blog_status` varchar(255) NOT NULL DEFAULT "0", '.
  		'PRIMARY KEY (`entry_id`) '.
  		') ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;';

	// Create table
  	$create = mysqli_query($link, $sql);
  	$sql = null;

	// Table 24
	$sql = 'CREATE TABLE IF NOT EXISTS `cb_template_settings` ( '.
  		'`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  		'`display_bio_blogs` varchar(255) NOT NULL DEFAULT "0", '.
  		'`display_bio_posts` varchar(255) NOT NULL DEFAULT "0", '.
  		'`affiliate_url` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '.
  		'`directory_display_header_banner` varchar(255) NOT NULL DEFAULT "0", '.
  		'`directory_header_banner_path` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '.
  		'`directory_header_banner_url` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '.
  		'`directory_display_footer_banner` varchar(255) NOT NULL DEFAULT "0", '.
  		'`directory_footer_banner_path` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '.
  		'`directory_footer_banner_url` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '.
  		'`blog_display_header_banner` varchar(255) NOT NULL DEFAULT "0", '.
  		'`blog_header_banner_path` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '.
  		'`blog_header_banner_url` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '.
  		'`blog_display_sidebar_banner` varchar(255) NOT NULL DEFAULT "0", '.
  		'`blog_sidebar_banner_path` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '.
  		'`blog_sidebar_banner_url` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '.
  		'`blog_display_footer_banner` varchar(255) NOT NULL DEFAULT "0", '.
  		'`blog_footer_banner_path` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '.
  		'`blog_footer_banner_url` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '.
  		'`post_display_header_banner` varchar(255) NOT NULL DEFAULT "0", '.
  		'`post_header_banner_path` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '.
  		'`post_header_banner_url` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '.
  		'`post_display_footer_banner` varchar(255) NOT NULL DEFAULT "0", '.
  		'`post_footer_banner_path` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '.
  		'`post_footer_banner_url` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '.
  		'`enable_tags` varchar(255) NOT NULL DEFAULT "0", '.
  		'`current_url` varchar(255) NULL, '.
  		'`number_of_thumbs` varchar(255) NOT NULL DEFAULT "0", '.
  		'`display_footer_links` varchar(255) NOT NULL DEFAULT "0", '.
  		'`display_randomly` varchar(255) NOT NULL DEFAULT "0", '.
  		'`enable_sub_directory` varchar(255) NOT NULL DEFAULT "0", '.
  		'`sub_directory_folder` varchar(255) NULL, '.
  		'`use_spinned_text` varchar(255) NOT NULL DEFAULT "0", '.
  		'`display_type` varchar(255) NOT NULL DEFAULT "0", '. 
  		'`hotlink_pics` varchar(255) NOT NULL DEFAULT "0", '. 
  		'`gallery_folder` varchar(255) NULL, '. 
  		'`index_header_js` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '. 
  		'`index_footer_js` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '. 
  		'`index_before_header` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '. 
  		'`index_after_footer` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '. 
  		'`gal_header_js` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '. 
  		'`gal_footer_js` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '. 
  		'`gal_before_header` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '. 
  		'`gal_after_footer` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '. 
  		'`number_of_thumbs_gals` varchar(255) NOT NULL DEFAULT "0", '.
  		'`display_filler_404` varchar(255) NOT NULL DEFAULT "0", '.
  		'`enable_filler_iframe` varchar(255) NOT NULL DEFAULT "0", '.
  		'`not_found_display_type` varchar(255) NOT NULL DEFAULT "0", '.
  		'`not_found_category` varchar(255) NOT NULL DEFAULT "0", '.
  		'`select_theme` varchar(255) NOT NULL DEFAULT "robo-default", '. 
  		'`enable_tag_filtering` varchar(255) NOT NULL DEFAULT "0", '.
  		'`tag_filter` varchar(255) NULL, '.
  		'`enable_tag_page` varchar(255) NOT NULL DEFAULT "0", '.
  		'`related_models` varchar(255) NOT NULL DEFAULT "0", '.
  		'`cam_site` varchar(255) NOT NULL DEFAULT "0", '. 
  		'`display_powered_by` varchar(255) NOT NULL DEFAULT "0", '. 
  		'`your_affiliate_id` varchar(255) NULL, '. 
  		'`cb_which_iframe` varchar(255) NOT NULL DEFAULT "1", '. 
  		'`iframe_tracking_code` varchar(255) NULL, '. 
  		'`index_thumbs_size` varchar(255) NOT NULL DEFAULT "1", '. 
  		'`enable_adblock` varchar(255) NOT NULL DEFAULT "1", '. 
  		'PRIMARY KEY (`entry_id`) '.
  		') ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;';

	// Create table
  	$create = mysqli_query($link, $sql);
  	$sql = null;

  	// Insert
	$sql = "INSERT INTO `cb_template_settings` (`entry_id`, `hotlink_pics`, `gallery_folder`, `number_of_thumbs_gals`, `enable_filler_iframe`) VALUES ".
	"(1, 1, '/cam/', 8, 1);";

  	// Insert
  	$insert = mysqli_query($link, $sql);
  	$sql = null;

	// Table 25
	$sql = 'CREATE TABLE IF NOT EXISTS `cb_text_blog_names` ( '.
  		'`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  		'`blog_names` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '.
  		'`text_orientation` varchar(255) NULL, '.
  		'`text_permutations` varchar(255) NOT NULL DEFAULT "0", '.
  		'`text_used` varchar(255) NOT NULL DEFAULT "0", '.
  		'PRIMARY KEY (`entry_id`) '.
  		') ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;';

	// Create table
  	$create = mysqli_query($link, $sql);
  	$sql = null;

	// Table 26
	$sql = 'CREATE TABLE IF NOT EXISTS `cb_text_clicked_links` ( '.
  		'`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  		'`clicked_links` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '.
  		'`text_orientation` varchar(255) NULL, '.
  		'`text_permutations` varchar(255) NOT NULL DEFAULT "0", '.
  		'`text_used` varchar(255) NOT NULL DEFAULT "0", '.
  		'PRIMARY KEY (`entry_id`) '.
  		') ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;';

	// Create table
  	$create = mysqli_query($link, $sql);
  	$sql = null;

	// Table 27
	$sql = 'CREATE TABLE IF NOT EXISTS `cb_text_post_content` ( '.
  		'`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  		'`post_content` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '.
  		'`text_orientation` varchar(255) NULL, '.
  		'`text_permutations` varchar(255) NOT NULL DEFAULT "0", '.
  		'`text_used` varchar(255) NOT NULL DEFAULT "0", '.
  		'PRIMARY KEY (`entry_id`) '.
  		') ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;';

	// Create table
  	$create = mysqli_query($link, $sql);
  	$sql = null;

	// Table 28
	$sql = 'CREATE TABLE IF NOT EXISTS `cb_text_post_titles` ( '.
  		'`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  		'`post_titles` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '.
  		'`text_orientation` varchar(255) NULL, '.
  		'`text_permutations` varchar(255) NOT NULL DEFAULT "0", '.
  		'`text_used` varchar(255) NOT NULL DEFAULT "0", '.
  		'PRIMARY KEY (`entry_id`) '.
  		') ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;';

	// Create table
  	$create = mysqli_query($link, $sql);
  	$sql = null;

	// Table 29
	$sql = 'CREATE TABLE IF NOT EXISTS `cb_text_twitter_post` ( '.
  		'`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  		'`twitter_post` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '.
  		'`model_status` varchar(255) NOT NULL DEFAULT "0", '.
  		'`text_orientation` varchar(255) NULL, '.
  		'`text_permutations` varchar(255) NOT NULL DEFAULT "0", '.
  		'`text_used` varchar(255) NOT NULL DEFAULT "0", '.
  		'PRIMARY KEY (`entry_id`) '.
  		') ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;';

	// Create table
  	$create = mysqli_query($link, $sql);
  	$sql = null;

	// Table 30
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
  		'`meta_title_female` varchar(255) NULL, '.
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
  		'`footer_warning_text` longtext CHARACTER SET utf8 COLLATE utf8_bin NULL, '. 
  		'`infinite_by_button` varchar(255) NOT NULL DEFAULT "1", '. 
  		'`background_theme_color` varchar(255) NULL, '. 
  		'`social_sidebar` varchar(255) NOT NULL DEFAULT "1", '. 
  		'`header_bar_color` varchar(255) NULL, '. 
  		'`thumb_back_color` varchar(255) NULL, '. 
  		'`thumb_link_color` varchar(255) NULL, '. 
  		'`thumb_text_color` varchar(255) NULL, '. 
  		'`footer_back_color` varchar(255) NULL, '. 
  		'`footer_text_color` varchar(255) NULL, '. 
  		'`logo_font` varchar(255) NULL, '. 
  		'`site_font` varchar(255) NULL, '. 
  		'`sidebar_back_color` varchar(255) NULL, '. 
  		'`bio_back_color` varchar(255) NULL, '. 
  		'`enable_title_category` varchar(255) NULL, '.
  		'`hide_categories` varchar(255) NOT NULL DEFAULT "0", '. 
  		'`meta_keywords` varchar(765) NULL, '. 
  		'PRIMARY KEY (`entry_id`) '.
  		') ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;';

	// Create table
  	$create = mysqli_query($link, $sql);
  	$sql = null;

  	// Insert
	$sql = "INSERT INTO `cb_theme` (`entry_id`) VALUES (1);";

  	// Insert
  	$insert = mysqli_query($link, $sql);
  	$sql = null;

	// Update 1
	$sql = "UPDATE `cb_theme` SET `footer_warning_text`='We take no responsibility for the content on any website which we link to, please use your own discretion while surfing the links.' WHERE `entry_id`='1';";

	// Update table
  	$update = mysqli_query($link, $sql);
  	$sql = null;

	// Table 31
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

	// Create table
  	$create = mysqli_query($link, $sql);
  	$sql = null;

	// Table 32
	$sql = 'CREATE TABLE IF NOT EXISTS `cb_tweet_hashtags` ( '.
  		'`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  		'`tweet_hashtag` varchar(255) NULL, '.
  		'`model_category` varchar(255) NOT NULL DEFAULT "0", '.
  		'PRIMARY KEY (`entry_id`) '.
  		') ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;';

	// Create table
  	$create = mysqli_query($link, $sql);
  	$sql = null;

	// Table 33
	$sql = 'CREATE TABLE IF NOT EXISTS `cb_tweet_name_wrapper` ( '.
  		'`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  		'`tweet_name_wrapper` varchar(255) NULL, '.
  		'PRIMARY KEY (`entry_id`), '.
  		'UNIQUE KEY `tweet_name_wrapper` (`tweet_name_wrapper`) '.
  		') ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;';

	// Create table
  	$create = mysqli_query($link, $sql);
  	$sql = null;

	// Table 34
	$sql = 'CREATE TABLE IF NOT EXISTS `cb_tweet_invite_wrapper` ( '.
  		'`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  		'`tweet_invite_wrapper` varchar(255) NULL, '.
  		'PRIMARY KEY (`entry_id`), '.
  		'UNIQUE KEY `tweet_invite_wrapper` (`tweet_invite_wrapper`) '.
  		') ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;';

	// Create table
  	$create = mysqli_query($link, $sql);
  	$sql = null;

	// Table 35
	$sql = 'CREATE TABLE IF NOT EXISTS `cb_twitter_posts` ( '.
  		'`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  		'`account_id` varchar(255) NOT NULL DEFAULT "0", '.
  		'`twitter_post` varchar(255) NULL, '.
  		'PRIMARY KEY (`entry_id`) '.
  		') ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;';

	// Create table
  	$create = mysqli_query($link, $sql);
  	$sql = null;

	// Table 36
	$sql = 'CREATE TABLE IF NOT EXISTS `cb_twitter_settings` ( '.
  		'`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  		'`account_name` varchar(255) NULL, '.
  		'`account_proxy` varchar(255) NULL, '.
  		'`api_key` varchar(255) NULL, '.
  		'`api_secret` varchar(255) NULL, '.
  		'`access_token` varchar(255) NULL, '.
  		'`access_token_secret` varchar(255) NULL, '.
  		'`bitly_username` varchar(255) NULL, '.
  		'`bitly_api_key` varchar(255) NULL, '.
  		'`tweet_frequency` varchar(255) NOT NULL DEFAULT "0", '.
  		'`image_ratio` varchar(255) NOT NULL DEFAULT "0", '.
  		'`last_tweet` varchar(255) NOT NULL DEFAULT "0", '.
  		'`tweet_number` varchar(255) NOT NULL DEFAULT "0", '.
  		'`tweet_by_models` varchar(255) NOT NULL DEFAULT "0", '.
  		'`select_twitter_traffic` varchar(255) NOT NULL DEFAULT "0", '.
  		'`custom_url` varchar(255) NULL, '.
  		'PRIMARY KEY (`entry_id`) '.
  		') ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;';

	// Create table
  	$create = mysqli_query($link, $sql);
  	$sql = null;

	// Table 37
	$sql = 'CREATE TABLE IF NOT EXISTS `cb_users` ( '.
  		'`entry_id` int(11) NOT NULL AUTO_INCREMENT, '.
  		'`user_name` varchar(100) NULL, '.
  		'`password` varchar(100) NULL, '.
  		'`license` varchar(255) NULL, '.
  		'`login` varchar(100) NOT NULL DEFAULT "0", '.
  		'`login_time` varchar(100) NOT NULL DEFAULT "0", '.
  		'`login_ip` varchar(255) NULL, '.
  		'`version` varchar(100) NOT NULL DEFAULT "3.2", '.
  		'PRIMARY KEY (`entry_id`) '.
  		') ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;';

	// Create table
  	$create = mysqli_query($link, $sql);
  	$sql = null;

  	// Insert
	$sql = "INSERT INTO `cb_users` (`entry_id`, `user_name`, `password`) VALUES ".
	"(1, 'admin', '5f4dcc3b5aa765d61d8327deb882cf99');";

  	// Insert
  	$insert = mysqli_query($link, $sql);
  	$sql = null;

	// Table 38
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
  	$create = mysqli_query($link, $sql);
  	$sql = null;

	// Alter
	$sql = 'ALTER TABLE `cb_tweet_hashtags` ADD UNIQUE KEY `tweet_hashtags_select` (tweet_hashtag, model_category);';

	// Alter
  	$alter = mysqli_query($link, $sql);
  	$sql = null;

	// MU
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
  	$create = mysqli_query($link, $sql);
  	$sql = null;

  	// Insert
	$sql = "INSERT INTO `mu_settings` (`entry_id`) VALUES ".
	"(1);";

  	// Insert
  	$insert = mysqli_query($link, $sql);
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
  	$create = mysqli_query($link, $sql);
  	$sql = null;

  	// Insert
	$sql = "INSERT INTO `mu_site_settings` (`entry_id`) VALUES ".
	"(1);";

  	// Insert
  	$insert = mysqli_query($link, $sql);
  	$sql = null;

  	// Insert
	$sql = "INSERT INTO `mu_site_settings` (`entry_id`) VALUES ".
	"(2);";

  	// Insert
  	$insert = mysqli_query($link, $sql);
  	$sql = null;

  	// Insert
	$sql = "INSERT INTO `mu_site_settings` (`entry_id`) VALUES ".
	"(3);";

  	// Insert
  	$insert = mysqli_query($link, $sql);
  	$sql = null;

  	// Insert
	$sql = "INSERT INTO `mu_site_settings` (`entry_id`) VALUES ".
	"(4);";

  	// Insert
  	$insert = mysqli_query($link, $sql);
  	$sql = null;

  	// Insert
	$sql = "INSERT INTO `mu_site_settings` (`entry_id`) VALUES ".
	"(5);";

  	// Insert
  	$insert = mysqli_query($link, $sql);
  	$sql = null;

  	// Insert
	$sql = "INSERT INTO `mu_site_settings` (`entry_id`) VALUES ".
	"(6);";

  	// Insert
  	$insert = mysqli_query($link, $sql);
  	$sql = null;

  	// Insert
	$sql = "INSERT INTO `mu_site_settings` (`entry_id`) VALUES ".
	"(7);";

  	// Insert
  	$insert = mysqli_query($link, $sql);
  	$sql = null;

  	// Insert
	$sql = "INSERT INTO `mu_site_settings` (`entry_id`) VALUES ".
	"(8);";

  	// Insert
  	$insert = mysqli_query($link, $sql);
  	$sql = null;

  	// Insert
	$sql = "INSERT INTO `mu_site_settings` (`entry_id`) VALUES ".
	"(9);";

  	// Insert
  	$insert = mysqli_query($link, $sql);
  	$sql = null;

  	// Insert
	$sql = "INSERT INTO `mu_site_settings` (`entry_id`) VALUES ".
	"(10);";

  	// Insert
  	$insert = mysqli_query($link, $sql);
  	$sql = null;

  	// Insert
	$sql = "INSERT INTO `mu_site_settings` (`entry_id`) VALUES ".
	"(11);";

  	// Insert
  	$insert = mysqli_query($link, $sql);
  	$sql = null;

  	// Insert
	$sql = "INSERT INTO `mu_site_settings` (`entry_id`) VALUES ".
	"(12);";

  	// Insert
  	$insert = mysqli_query($link, $sql);
  	$sql = null;

  	// Insert
	$sql = "INSERT INTO `mu_site_settings` (`entry_id`) VALUES ".
	"(13);";

  	// Insert
  	$insert = mysqli_query($link, $sql);
  	$sql = null;

  	// Insert
	$sql = "INSERT INTO `mu_site_settings` (`entry_id`) VALUES ".
	"(14);";

  	// Insert
  	$insert = mysqli_query($link, $sql);
  	$sql = null;

  	// Insert
	$sql = "INSERT INTO `mu_site_settings` (`entry_id`) VALUES ".
	"(15);";

  	// Insert
  	$insert = mysqli_query($link, $sql);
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
  	$create = mysqli_query($link, $sql);
  	$sql = null;

  	// Insert
	$sql = "INSERT INTO `mu_theme` (`entry_id`) VALUES ".
	"(1);";

  	// Insert
  	$insert = mysqli_query($link, $sql);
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
		header("location: installer.php?step=3&connected=1");
	}
	  else {
		header("location: installer.php?step=2&connected=0");
	}
}

// Load DB
if (isset($_POST['db_load'])){
	if (cb_load_database()){
		header("location: installer.php?step=4&loaded=1");
	}
	  else {
		header("location: installer.php?step=3&loaded=0");
	}
}

// Validate license
if (isset($_POST['license'])){
	if (cb_validate_license($_POST)){
		header("location: installer.php?step=5&validated=1");
	}
	  else {
		header("location: installer.php?step=4&validated=0");
	}
}

?>
<!doctype html public "-//W3C//DTD HTML 4.0 //EN"> 
<html>
<head>
<title>Robo Scripts | Quick Installer</title>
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
  border-bottom: 1px solid #CACACA; 
  border-left: 1px solid #CACACA; 
  border-right: 1px solid #CACACA;
}
#server-infos td {
  border-bottom: 1px solid #eee; 
}
#server-infos .last-tr .text-bottom {
  border-bottom: 1px solid #CACACA; 
}
#server-infos tr {
  border-left: 1px solid #CACACA; 
  border-right: 1px solid #CACACA;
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
  border: 1px solid #CACACA;
  background: #f1f1f1;
  border-radius: 3px;
  -moz-border-radius: 3px;
  -webkit-border-radius: 3px;
  margin-top: 10px;
  padding-bottom: 10px;
  -moz-box-shadow:    inset 0 0 8px #E7E7E7;
  -webkit-box-shadow: inset 0 0 8px #E7E7E7;
  box-shadow:         inset 0 0 8px #E7E7E7;
}
.license-box {
  border-left: 1px solid #CACACA; 
  border-right: 1px solid #CACACA;
  border-bottom: 1px solid #CACACA; 
}
.license-box-d {
  border-bottom: 1px solid #CACACA; 
}
.form-control {
  display: block;
  width: 100%;
  height: 34px;
  padding: 6px 12px;
  font-size: 14px;
  line-height: 1.42857143;
  color: #fff;
  background: #444;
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
  color: #fff;
  opacity: 1;
}
.form-control:-ms-input-placeholder {
  color: #fff;
}
.form-control::-webkit-input-placeholder {
  color: #fff;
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
  border: 1px solid #CACACA;
  border-radius: 4px;
  border: 1px solid #CACACA;
  background: #f1f1f1;
  -moz-box-shadow:    inset 0 0 8px #E7E7E7;
  -webkit-box-shadow: inset 0 0 8px #E7E7E7;
  box-shadow:         inset 0 0 8px #E7E7E7;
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
      <span class="header-text-big">Robo Scripts <span class="header-text-small">Quick Installer</span></span>
    </div>

    <div align="center" <?php if (!isset($_GET['step'])){echo '';} else {echo 'style="display:none"';} ?> style="padding-top: 70px;">
      <form action="<?php echo $_SERVER['PHP_SELF']; ?>?step=1" method="post">
        <table width="780" align="center" cellpadding="0">
            <tr>
                <td align="center">
                    <div width="780" class="button-wrapper" align="center">
                        <input type="submit" class="btn-custom-large btn-custom-blue" value="Start Installation" />
                    </div>
                </td>
            </tr>
        </table>
      </form>
    </div>

    <div align="center" <?php if ($_GET['step'] == 1){echo '';} else {echo 'style="display:none"';} ?>>
    <table id="server-infos" cellpadding="3">
      <tr>
        <th id="space-left" width="200">Componants</th>
 	 <th width="200">Message</th>
	 <th width="200">Version</th>
	 <th width="30">Status</th>
      </tr>
      <tr>
        <td align="left" id="space-left" width="200">PHP</td>
        <td align="left" width="200">PHP is installed</td>
        <td align="left" id="space-left" width="200"><?php echo phpversion(); ?></td>
        <td align="left" id="space-left" width="30"><?php if(validate_php_version(phpversion())){echo '<div class="positive">&#8730;</div>';} else {echo '<div class="negative">&#935;</div>';} ?></td>
      </tr>
      <tr>
        <td align="left" class="darker" id="space-left" width="200">Ion Cube Loader</td>
	 <td align="left" class="darker" width="200"><?php if(!function_exists('ioncube_loader_version')){$ion_status = false; echo 'Ion Cube Loader is NOT installed';} else {$ion_status = true; echo 'Ion Cube is installed';} ?></td>
	 <td align="left" class="darker" id="space-left" width="200"><?php if($ion_status){echo ioncube_loader_version();} ?></td>
	 <td align="left" class="darker" id="space-left" width="30"><?php if($ion_status){echo '<div class="positive">&#8730;</div>';} else {echo '<div class="negative">&#935;</div>';} ?></td>
      </tr>
      <tr>
        <td align="left" id="space-left" width="200">MySQL</td>
	 <td align="left" width="200"><?php if(!function_exists('mysqli_connect')){$mysqli_status = false; echo 'MySQL is not installed';} else {$mysqli_status = true; echo 'MySQL is installed';} ?></td>
	 <td align="left" id="space-left" width="200">N/A</td>
	 <td align="left" id="space-left" width="30"><?php if($mysqli_status){echo '<div class="positive">&#8730;</div>';} else {echo '<div class="negative">&#935;</div>';} ?></td>
      </tr>
      <tr>
        <td align="left" class="darker" id="space-left" width="200">PHP cURL extension</td>
	 <td align="left" class="darker" width="200"><?php if (_iscurlinstalled()){$curl_status = true; echo 'PHP cURL extension is installed';} else {$curl_status = false; echo 'PHP cURL extension is NOT installed';} ?></td>
  	 <td align="left" class="darker" id="space-left" width="200">N/A</td>
	 <td align="left" class="darker" id="space-left" width="30"><?php if($curl_status){echo '<div class="positive">&#8730;</div>';} else {echo '<div class="negative">&#935;</div>';} ?></td>
      </tr>
      <tr>
        <td align="left" id="space-left" width="200">PHP fopen()</td>
	 <td align="left" width="200"><?php if(!function_exists('fopen')){$fopen_status = false; echo 'PHP fopen() is disabled';} else {$fopen_status = true; echo 'PHP fopen() is enabled';} ?></td>
	 <td align="left" id="space-left" width="200">N/A</td>
	 <td align="left" id="space-left" width="30"><?php if($fopen_status){echo '<div class="positive">&#8730;</div>';} else {echo '<div class="negative">&#935;</div>';} ?></td>
      </tr>
      <tr>
        <td align="left" class="darker text-bottom" id="space-left" width="200">PHP file_get_contents()</td>
	 <td align="left" class="darker text-bottom" width="200"><?php if(!function_exists('file_get_contents')){$file_gc_status = false; echo 'PHP file_get_contents() is disabled';} else {$file_gc_status = true; echo 'PHP file_get_contents() is enabled';} ?></td>
	 <td align="left" class="darker text-bottom" id="space-left" width="200">N/A</td>
	 <td align="left" class="darker text-bottom" id="space-left" width="30"><?php if($file_gc_status){echo '<div class="positive">&#8730;</div>';} else {echo '<div class="negative">&#935;</div>';} ?></td>
      </tr>
      <tr class="last-tr">
        <td align="left" class="text-bottom" id="space-left" width="200">PHP mcrypt()</td>
	 <td align="left" class="text-bottom" width="200"><?php if(!function_exists('mcrypt_decrypt')){$mcrypt_status = false; echo 'PHP mcrypt() is disabled';} else {$mcrypt_status = true; echo 'PHP mcrypt() is enabled';} ?></td>
	 <td align="left" class="text-bottom" id="space-left" width="200">N/A</td>
	 <td align="left" class="text-bottom" id="space-left" width="30"><?php if($mcrypt_status){echo '<div class="positive">&#8730;</div>';} else {echo '<div class="negative">&#935;</div>';} ?></td>
      </tr>
    </table>

    <?php

      if(!$mysqli_status) {

		$step_2 = true;

		echo '<div align="center">
               	<table width="780">
                 	<tr>
                   	<td>
                     <div width="780" class="alert alert-warning warning" align="center">
                     <h3>Warning! Please read the following and don&#39;t hesitate to contact our support if you need any help.</h3>
                     <ul>';
				if(!$mysqli_status) {
					echo '<li>MySQL was not detected on your server but it doesn&#39;t mean it&#39;s not there. If you know that it is installed disregard this message, otherwise please ask your host to install it.</li>';
				}

               echo '</ul>
                     </div>
                     </td>
                     </tr>
                     </table>
                     </div>';
      } 

      if(!$ion_status || !$curl_status || !$fopen_status || !$file_gc_status || !validate_php_version(phpversion()) || !$mcrypt_status) {

		$step_2 = false;

		echo '<div align="center">
               	<table width="780">
                 	<tr>
                   	<td>
                     <div width="780" class="alert alert-danger warning" align="center">
                     <h3>Warning! Please read the following and don&#39;t hesitate to contact our support if you need any help.</h3>
                     <ul>';

				if(!$ion_status) {
					echo '<li>Ion Cube Loader needs to be installed on your server for our software to run. Please ask your host to install it.</li>';
				}

				if(!$curl_status) {
					echo '<li>cURL needs to be enabled on your server for our software to run. Please ask your host to enable it.</li>';
				}

				if(!$fopen_status) {
					echo '<li>Fopen needs to be enabled on your server for our software to run. Please ask your host to install it.</li>';
				}

				if(!$file_gc_status) {
					echo '<li>file_get_contents needs to be enabled on your server for our software to run. Please ask your host to install it.</li>';
				}

				if(!validate_php_version(phpversion())) {
					echo '<li>Our scripts were not tested with your PHP version, they were tested with PHP 5.2, 5.3, 5.4, 5.5 and 5.6. They should work with other PHP versions but we cannot guarantee it.</li>';
				}

				if(!$ion_status) {
					echo '<li>Version 4.0 or greater of the ionCube Loader is required for our encoded files to run.</li>';
				}

				if(!$mcrypt_status) {
					echo '<li>PHP mcrypt() function needs to be enabled on your server for your license to be validated. You can either ask your host to enable it or contact our support to get another license key that works without mcrypt().</li>';
				}

               echo '</ul>
                     </div>
                     </td>
                     </tr>
                     </table>
                     </div>';
      } 
      else {
		$step_2 = true;

		echo '<div align="center">
                    <table width="780">
                    <tr>
                    <td>
                    <div width="780" class="alert alert-success success" align="center">
                       <h3>If you have warnings please address them, otherwise everything looks good, continue to step 2</h3>
                    </div>
                    </td>
                    </tr>
                    </table>
                    </div>';
      }
    ?>
    </div>

    <div align="center" <?php if ($step_2 && $_GET['step'] == 1){echo '';} else {echo 'style="display:none"';} ?>>
      <form action="<?php echo $_SERVER['PHP_SELF']; ?>?step=2" method="post">
        <table width="780" align="center" cellpadding="0">
            <tr>
                <td align="center">
                    <div width="780" class="button-wrapper" align="center">
                       <input type="submit" class="btn-custom-large btn-custom-blue" value="Continue To Step 2" />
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
              <h3>Success! Was able to connect to database, continue to step 3</h3>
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

    <div align="center" <?php if ($_GET['step'] == 2){echo '';} else {echo 'style="display:none"';} ?>>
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
              <h3>Success! Database loaded, this is the last step</h3>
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
              <h3>Error! Can't load database, please try again</h3>
            </div>
          </td>
        </tr>
      </table>
    </div>
    <?php } ?>

    <div align="center" <?php if ($_GET['step'] == 3){echo '';} else {echo 'style="display:none"';} ?>>
      <form method="post">
      <input type="hidden" name="db_load" value="1" />
        <table width="780" align="center" cellpadding="0">
            <tr>
                <td align="center">
                    <div width="780" class="button-wrapper" align="center">
                        <input type="submit" class="btn-custom-large btn-custom-blue" value="Load Database" />
                    </div>
                </td>
            </tr>
        </table>
      </form>
    </div>

    <?php if (isset($_GET['validated']) && $_GET['validated'] == '1'){?>
    <div align="center">
      <table width="780" align="center" cellpadding="0">
        <tr>
          <td align="center">
            <div width="780" class="alert alert-success success" align="center">
              <h3>Success! License is valid, installation is finished</h3>
            </div>
          </td>
       </tr>
      </table>
      <div align="center" style="padding-top:20px;">
        <table width="780" cellpadding="3">
          <tr>
            <th id="space-left" width="650">Log In</th>
          </tr>
          <td align="center" class="login-wrapper">
            <div width="780" align="center">
              Thank you for purchasing our script. You can log-in now!<br /><br /><br />
              <strong>USER NAME:</strong> admin &nbsp;&nbsp;&nbsp;<strong>PASSWORD:</strong> password<br /><br /><br />
              Don't forget to delete the install folder and to change your credentials.
            </div>
          </td>
          <tr class="license-box-d"></tr>
        </table>
      </div>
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
    <?php } else if (isset($_GET['validated']) && $_GET['validated'] == '0'){?>
    <div align="center">
      <table width="780" align="center" cellpadding="0">
        <tr>
          <td align="center">
            <div width="780" class="alert alert-danger warning" align="center">
              <h3>Error! Invalid license key</h3>
            </div>
          </td>
        </tr>
      </table>
    </div>
    <?php } else if (isset($_GET['validated']) && $_GET['validated'] == '2'){?>
    <div align="center">
      <table width="780" align="center" cellpadding="0">
        <tr>
          <td align="center">
            <div width="780" class="alert alert-danger warning" align="center">
              <h3>Error! Cannot validate license<br /><br /> The PHP Mcrypt function needs to be enabled on your server for our software to run.<br /><br /> Please ask your host to enable it or contact our support for a work around.</h3>
            </div>
          </td>
        </tr>
      </table>
    </div>
    <?php } ?>

    <div align="center" <?php if ($_GET['step'] == 4){echo '';} else {echo 'style="display:none"';} ?> style="padding-top:20px;">
      <form method="post">
      <input type="hidden" name="license" value="1" />
        <table width="780" cellpadding="3">
          <tr>
            <th id="space-left" width="650">License Key</th>
          </tr>
          <tr id="license-wrapper">
            <td align="left" width="450" class="license-box">
              <div class="license-text">
                <input type="text" class="form-control input-sm license-input" name="license_key" value="" placeholder="Enter your license key" onfocus="if (this.placeholder == 'Enter your license key') {this.placeholder = '';}" onblur="if (this.placeholder == '') {this.placeholder = 'Enter your license key';}" />
              </div>
            </td>
          </tr>
          <tr class="license-box-d"></tr>
        </table>
        <table width="780" align="center" cellpadding="0">
            <tr>
                <td align="center">
                    <div width="780" class="button-wrapper" align="center">
                        <input type="submit" class="btn-custom-large btn-custom-blue" value="Validate License" />
                    </div>
                </td>
            </tr>
        </table>
      </form>
    </div>

  </div>
</body>
</html>