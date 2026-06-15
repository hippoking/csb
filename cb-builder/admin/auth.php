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

function simple_clean($str) 
{
	$str = strip_tags($str);
	$str = htmlspecialchars($str, ENT_QUOTES);
	return ($str);
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function logincheck()
{
	global $maindb;
	global $loginsession_id;
	if (isset($_COOKIE["cb_loginsession"]) && !empty($_COOKIE["cb_loginsession"])) {
		$loginsession_id = $_COOKIE["cb_loginsession"];
	}

	if ($loginsession_id == "" or !preg_match('/^[a-f0-9]{32}$/', $loginsession_id)) {
		return false;
	}

	if ($loginsession_id != "") {

		$loginsession_id = simple_clean(stripslashes($loginsession_id));
		$resultv = $maindb->Query("SELECT * FROM cb_usessions WHERE session_id='$loginsession_id' AND session_status='1'");
		$sessiondet = $maindb->NextRow($resultv);
		$date_expire = $sessiondet['session_timeout'];
		$date = time();

		if ($date <= $date_expire) {

			$resulty = $maindb->Query("SELECT * FROM cb_users WHERE user_name='$sessiondet[user_identification]'");
			$userv = $maindb->NextRow($resulty);
			$sespas = $sessiondet['user_password'];

			if ($sespas == $userv['password'] && $sespas != "") {

				$new_session_timeout = $date + 3600;
				$_SESSION['user']['id'] = $userv['entry_id'];

				$maindb->Update("UPDATE cb_usessions SET session_timeout='$new_session_timeout' WHERE session_status='1' AND session_id='$loginsession_id'");

				return true;
			}
		}
	}

	return false;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_check_hostname()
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
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_check_license()
{
	global $maindb;

	// [1] -  Validate license
	$setres = $maindb->Query("SELECT license FROM cb_users");
	$row = $maindb->NextRow($setres);

	// Mcrypt failsafe
	if(!function_exists('mcrypt_decrypt')){ 
		$ed_license = new cb_encode_decode_license();
		$license_string = $ed_license->cb_decode_license($row['license']);
	}
	else {
		$license_string = cb_decrypt($row['license']);
	}

	$split = explode('|', $license_string);
	$license_key = $split[0];
	$script_key = trim($split[1]);
	$current_domain = trim(cb_check_hostname());
	$current_domain = str_replace('www.', '', $current_domain);
	$current_path =  dirname(__FILE__);

	if($license_key == $current_domain && $script_key == 'CSB'){
		return true;
	}

	if(strpos($current_path, $license_key)!==false && $script_key == 'CSB'){
		return true;
	}

	if(!empty($current_domain) && substr_count($current_domain, '.') > 0 && !empty($row['license']) && preg_match('/[a-zA-Z0-9]/', $row['license'])){

		// Empty license
		$maindb->Update("UPDATE cb_users SET license=''");
	}

	return false;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function signin($username, $password)
{
	global $maindb;
	$username = simple_clean(stripslashes($username));
	$password = simple_clean(stripslashes($password));

	if (logincheck()) {
		return true;
	}

	if(empty($username)) {
		$errflag = true;
	}

	if(empty($password)) {
		$errflag = true;
	}

	// If there are input validation errors; return false
	if($errflag) {
		return false;
	}

	if(!cb_check_license()) {
		return false;
	}

	// Select query
	$resultu = $maindb->Query("SELECT * FROM cb_users WHERE user_name='$username'");
	$usert1 = $maindb->NextRow($resultu);
	$username_db = $usert1['user_name'];
	$password_db = $usert1['password'];

	if($maindb->NumRows($resultu) < 1) {
		$errflag = true;
	}

	if($maindb->NumRows($resultu) > 0 && !empty($password) && md5($password) != $password_db) {
		$errflag = true;
	}

	// If there are input validation errors; return false
	if($errflag) {
		return false;
	}

	// Generate session ID
	$login_username = $username;
	$login_password = md5($password);
	$code_p = uniqid($username, true);
	$sessid = md5($code_p);

	if ($username_db == $login_username && $login_password == $password_db) {

		// Get IP
		$ip = cb_get_ip();

		// Generate date
		$date_n = mktime(date("G") , date("i") , date("s") , date("m") , date("d") + 100, date("Y"));

		$maindb->Update("INSERT INTO cb_usessions (session_id, session_timeout, session_status, user_identification, user_password, session_type, ip_address, date_created) 
		VALUES  ('$sessid', '$date_n', '1', '$username', '$login_password', '1', '$ip', '" . time() . "')");

		$one_day = time() + 86400;
		setcookie('cb_loginsession', $sessid, $one_day, '/');

		return true;
	}

	return false;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_get_ip()
{
    $remote_ip  = $_SERVER['REMOTE_ADDR'];
    return $remote_ip;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function logout()
{
	global $maindb;
	if (isset($_COOKIE["cb_loginsession"]) && !empty($_COOKIE["cb_loginsession"])) {
		$loginsession_id = $_COOKIE["cb_loginsession"];
		$maindb->Update("UPDATE cb_usessions SET session_status='0' WHERE session_status='1' AND session_id='$loginsession_id'");
		setcookie('cb_loginsession', '', time() - (86400 * 30), '/');
		return true;
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function validate_mu_install()
{
	$path = WPBD_PATH . '/multisite/mu.dat';
	$check = file_get_contents($path);
	if($check == 'mu1'){
		return true;
	}

	return false;
}


?>