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
 * @version 2.00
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
//                     (4) Function to encrypt a string                           //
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
//                   (1) Function to set up script settings                       //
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
//                    (2) Function to parse the config file                       //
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
//                   (8) Function to define constant variables                    //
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
//                 (10) Function to launch the init functions                     //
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