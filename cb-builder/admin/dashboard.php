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

// Set current tab color
$current_tab = 'dashboard.php';

// Required files
require_once '../cb.init.php';
require_once WPBD_PATH . '/admin/auth.php';
require_once WPBD_PATH . '/admin/restricted.php';
require_once WPBD_PATH . '/includes/admin_functions.php';

// Get dashboard reports
$dashboard_report = get_dashboard_report();

// Edit settings option function call
if (isset($_POST['update'])){
	if (admin_do_edit('powered_by', $_POST, '')){
		header("location: dashboard.php?updated=1");
	}
}

// Set edited data
$editdata = get_settings_detail();

// Clear header cache
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta http-equiv="content-type" content="text/html; charset=UTF-8">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="assets/img/favicon.ico">

    <title>Cam Site Builder - Admin Dashboard</title>

    <!-- Core CSS -->
    <link href="assets/css/bootstrap.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/custom.css" rel="stylesheet" type="text/css" />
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

        <?php require_once WPBD_PATH . '/templates/admin/header.admin.tpl.php'; ?>

    </div><!-- /.container -->

    <hr class="navigation-divider">

    <!-- Template
    ================================================== -->
    <div class="container-dashboard-bottom">

      <?php require_once WPBD_PATH . '/templates/admin/forms/admin.dashboard.tpl.php'; ?>

    </div><!-- /.container-dashboard-bottom -->

    <hr class="bottom-divider">

    <!-- Footer
    ================================================== -->
    <div id="footer">

      <?php require_once WPBD_PATH . '/templates/admin/footer.admin.tpl.php'; ?>

    </div><!-- /.footer -->

    <!-- Core JavaScript
    ================================================== -->
    <script src="assets/js/jquery.js"></script>
    <script src="assets/js/bootstrap.js"></script>
    <script src="assets/js/sidebar.js"></script>
    <script src="assets/js/dashboard.js"></script>

</body></html>