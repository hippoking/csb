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
 * @version 2.00
 * @link http://www.roboscripts.net/
 * @file available since Release 1.00
 */

// Required files
require_once '../cb.init.php';
require_once WPBD_PATH . '/admin/auth.php';

// Logout redirect
if (logout()){

	// Erase sessions
	session_start(); 
	unset($_SESSION['user']['id']);
	unset($_SESSION['user']['email']);
	unset($_SESSION['user']['password']);
	unset($_SESSION['user']);
	session_unset(); 
    	session_destroy();

	// Redirect to login page
	header("location: login.php");
       exit;
}
else {
	// Erase sessions
	session_start(); 
	setcookie('usrhash', '', time() - 5, '/');
	unset($_SESSION['user']['id']);
	unset($_SESSION['user']['email']);
	unset($_SESSION['user']['password']);
	unset($_SESSION['user']);
	session_unset(); 
    	session_destroy();

	// Redirect to login page
	header("location: login.php");
       exit;
}

?>