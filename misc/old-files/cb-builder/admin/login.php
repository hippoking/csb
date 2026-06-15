<?php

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

// Start session
session_start();

// Define path
if (!defined('CB_PATH')) {
	define('CB_PATH', dirname(dirname(__FILE__)));
}

?>
<!doctype html>
<html lang="en">
<head>
<meta http-equiv="content-type" content="text/html; charset=UTF-8">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow"/>
    <link rel="shortcut icon" href="assets/img/favicon.ico">

    <title>Cam Site Builder - Admin Login</title>

    <!-- Core CSS -->
    <link href="assets/css/bootstrap.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/custom.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/admin-login.css" rel="stylesheet" type="text/css" />
    <link href="assets/navbar/css/MegaNavbar.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/navbar/css/navbar-inverse.css" rel="stylesheet" type="text/css" title="inverse" />
    <link href="assets/css/font-awesome.min.css" rel="stylesheet" type="text/css" />

    <!--[if lt IE 9]>
      <script src="assets/js/html5shiv.js"></script>
      <script src="assets/js/respond.min.js"></script>
    <![endif]-->

  </head>
  <body>

    <!-- Navbar
    ================================================== -->
    <div class="container">

      <?php require_once CB_PATH . '/templates/admin/header.admin_login.tpl.php'; ?>

    </div><!-- /.container -->

    <!-- Template
    ================================================== -->
    <div class="admin-login-content">

      <?php require_once CB_PATH . '/templates/admin/forms/admin.login_form.tpl.php'; ?>

    </div>

    <!-- Core JavaScript
    ================================================== -->
    <script src="assets/js/jquery.js"></script>
    <script src="assets/js/bootstrap.js"></script>
    <script src="assets/js/jquery.validate.js"></script>
    <script src="assets/js/admin-login.js"></script>
	
</body></html>