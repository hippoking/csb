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
 * @license See license agreement in license.txt
 * @version 2.20
 * @link http://www.roboscripts.net/
 * @file available since Release 1.00
 */

// Required files
require_once dirname(__FILE__) . '/functions/edc.class.php';

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_validate_mu_license_quick($license)
{
	// Mcrypt failsafe
	if(!function_exists('mcrypt_decrypt')){ 
		$ed_license = new cb_encode_decode_license();
		$license_string = $ed_license->cb_decode_license($license);
	}
	else {
		$license_string = cb_decrypt($license);
	}

	$split = explode('|', $license_string);
	$script_key = trim($split[1]);

	if($script_key == 'CSBMU'){
		return true;
	}

	return false;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                   (2) Function to set up script settings                       //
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
//                    (3) Function to parse the config file                       //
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
//                  (5) Function to write errors to log file                      //
//                                                                                //
//                         - @param string $error                                 //
//                         - @param string $path                                  //
//                         - @param string $script                                //
//                         - @define variable GA_ERROR_FILE                       //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_write_errors($error, $script)
{
	if (!empty($error) && !empty($script)) {
		$log_size = @filesize(CB_ERROR_FILE);
		if(is_numeric($log_size) && $log_size < 10000) {$mode = 'a';}
		else {$mode = 'w';}
		$fh = fopen(CB_ERROR_FILE, $mode);
		if(flock($fh, LOCK_EX)) {
			$message .= date("m-d-Y H:i:s") . " | " . $error .  " | " . $script . "\r\n";
			fwrite($fh, $message);
    			flock($fh, LOCK_UN); 
		} 
		fclose($fh);
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                  (6) Function to write errors to log file                      //
//                                                                                //
//                         - @param string $error                                 //
//                         - @param string $path                                  //
//                         - @param string $script                                //
//                         - @define variable GA_ERROR_FILE                       //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_write_messages($error, $script)
{
	if (!empty($error) && !empty($script)) {
		$log_size = @filesize(CB_MESSAGE_FILE);
		if(is_numeric($log_size) && $log_size < 10000) {$mode = 'a';}
		else {$mode = 'w';}
		$fh = fopen(CB_MESSAGE_FILE, $mode);
		if(flock($fh, LOCK_EX)) {
			$message .= date("m-d-Y H:i:s") . " | " . $error .  " | " . $script . "\r\n";
			fwrite($fh, $message);
    			flock($fh, LOCK_UN); 
		} 
		fclose($fh);
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                    (7) Function to write start to cron log                     //
//                                                                                //
//                        - @param string $script                                 //
//                        - @global variable $milli_time_start                    //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_start_cron($script) 
{
	global $milli_time_start;
	$milli_time_start = round((microtime(true) * 1000), 4);
	cb_write_cron_log('0', 'Cron started', $script);
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                     (8) Function to write end to cron log                      //
//                                                                                //
//                        - @param string $script                                 //
//                        - @global variable $milli_time_start                    //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_end_cron($script) 
{
	global $milli_time_start;
	$end_time = number_format(round(((round((microtime(true) * 1000), 4) - $milli_time_start) / 1000), 4), 4);
	cb_write_cron_log($end_time, 'Cron finished', $script);
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                  (9) Function to process to cron log file                      //
//                                                                                //
//                         - @param string $time                                  //
//                         - @param string $process                               //
//                         - @param string $script                                //
//                         - @define variable GA_CRON_LOG                         //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_write_cron_log($cron_time, $process, $script)
{
	if (is_numeric($cron_time) && !empty($process)) {
		if ($cron_time == '0') {$space = " sec      | "; $from = "  | ";}
		else {$space = " sec | "; $from = " | ";}
		$cron_log_size = @filesize(CB_CRON_LOG);
		if(is_numeric($cron_log_size) && $cron_log_size < 10000) {$mode = 'a';}
		else {$mode = 'w';}
		$fh = fopen(CB_CRON_LOG, $mode);
		if(flock($fh, LOCK_EX)) {
			$message .= date("m-d-Y H:i:s") . " | " . $cron_time . "" . $space . "" . $process .  "" . $from . "" . $script . "\r\n";
			fwrite($fh, $message);
    			flock($fh, LOCK_UN); 
		}
		fclose($fh);
	} 
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//          (10) Function to get the hostname the script is running under         //
//                                                                                //
//      -@return string containing the hostname (with port number stripped)       //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_validate_license()
{
	global $maindb;

	// [1] -  Validate license
	$setres = mysqli_query($maindb, "SELECT license FROM cb_users");
	$row = mysqli_fetch_assoc($setres);
	if (empty($row['license'])){
		return false;
	}

	return true;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//          (11) Function to get the hostname the script is running under         //
//                                                                                //
//      -@return string containing the hostname (with port number stripped)       //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_get_script_name()
{
	global $maindb;
	$setres = mysqli_query($maindb, "SELECT license FROM cb_users");
	$row = mysqli_fetch_assoc($setres);

	// Mcrypt failsafe
	if(!function_exists('mcrypt_decrypt')){ 
		$ed_license = new cb_encode_decode_license();
		$license_string = $ed_license->cb_decode_license($row['license']);
	}
	else {
		$license_string = cb_decrypt($row['license']);
	}

	$split = explode('|', $license_string);
	$script_key = trim($split[1]);

	return $script_key;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                     (12) Function to encrypt a string                          //
//                                                                                //
//                           - @param string $string                              //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_encrypt($string)
{
	$salt = 'Xuhthcrd675FD85';
	$key = md5($salt);
	$iv = md5(md5($key));
	$output = mcrypt_encrypt(MCRYPT_RIJNDAEL_256, md5($key), $string, MCRYPT_MODE_CBC, $iv);
	$output = base64_encode($output);
	return trim($output);
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                      (13) Function to decrypt a string                         //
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
//                   (14) Function to define constant variables                   //
//                                                                                //
//                         - @global variable by define()                         //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_set_up_constants()
{
	if (!(isset($GLOBALS['_MAX']['CONF']))) {

		if (!defined('WPBD_PATH')) {
			define('WPBD_PATH', dirname(__FILE__));
		}

		if (!defined('DOMAIN_PATH')) {
			define('DOMAIN_PATH', dirname(dirname(__FILE__)));
		}

		// Time zone settings
		define('CB_TIMEZONE_OVERRIDE', true);
		define('CB_DEFAULT_TIMEZONE', 'America/New_York');

		// Log files
		define('CB_CRON_LOG', WPBD_PATH . '/logs/cron.log');
		define('CB_ERROR_FILE', WPBD_PATH . '/logs/error.log');
		define('CB_MESSAGE_FILE', WPBD_PATH . '/logs/message.log');
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                   (15) Function to connect to Mysql DB                         //
//                                                                                //
//                       - @global variable $maindb                               //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_connect_to_maindb()
{
	global $maindb;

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
		return true;
	}
	else {
        	return false;
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                 (16) Function to launch the init functions                     //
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

	// Setup time zone
	if (CB_TIMEZONE_OVERRIDE) {
		$GLOBALS['_DATE_TIMEZONE_DEFAULT'] = CB_DEFAULT_TIMEZONE;
		date_default_timezone_set(CB_DEFAULT_TIMEZONE);
	}

	// Set errors 
	error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING ^ E_DEPRECATED);

	// Connect to database
	if (!cb_connect_to_maindb()) {
		echo "Unable to connect to main database. Please check the variables and verify that MySQL is running.";
		exit;
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                (*)  Launch the script to run the init() function               //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

cb_init();


?>