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

// Set current tab color
$current_tab = 'remote_updates.php';

// Required files
require_once '../cb.init.php';
require_once WPBD_PATH . '/admin/auth.php';
require_once WPBD_PATH . '/admin/restricted.php';
require_once WPBD_PATH . '/includes/admin_functions.php';
require_once WPBD_PATH . '/includes/admin_generic.php';
require_once WPBD_PATH . '/includes/update_functions.php';

// Check status 
if( !function_exists('zip_open') || !function_exists('zip_read') || !function_exists('zip_entry_name') || !function_exists('zip_entry_filesize') ){
	$update_state = 'disabled';
	$update_message = '
          <div id="alert-box" class="alert-custom alert-warning fade in" role="alert">
            <div id="error-list-box">
              <div align="left"><strong>Warning!</strong> &nbsp;You need the PHP module zip_open (zip_read, zip_entry_name, zip_entry_filesize) on your server to use this feature. Please ask your host to enable it.</div>
            </div>
          </div>';
}
else {
	$update_state = '';
	$update_message = '
          <div id="alert-box" class="alert-custom alert-info fade in" role="alert">
            <div id="error-list-box">
              <div align="left"><span class="glyphicon glyphicon-flag"></span>&nbsp;Themes are not updated so we don&#39;t overwrite your custom changes, if needed you will need to manually update them. If for any reason the dynamic update fails you will have to manually update the script.</div>
            </div>
          </div>';
}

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
    <link rel="shortcut icon" href="../assets/img/favicon.ico">

    <title>Cam Site Builder - Updates</title>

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
    <div class="container-admin">

      <?php require_once WPBD_PATH . '/templates/admin/forms/admin.remote_updates.tpl.php'; ?>

    </div><!-- /.container-admin -->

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
    <script src="assets/js/jquery.validate.js"></script>
    <script src="assets/js/sidebar.js"></script>
    <script src="assets/js/remote-updates.js"></script>

    <?php if(isset($errormessage) && is_array($errormessage) && count($errormessage) >0) {
       echo '<div class="modal fade" id="ModalError"><div class="modal-dialog modal-sm3"><div class="modal-content"><div class="modal-header confirm-custo-blue" align="left">';
	echo '<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>';
	echo '<h4 class="modal-title">Error !</h4></div><div class="modal-body"><div class="modal-alert-sm3">';
	foreach($errormessage as $msg) {echo '<li>',$msg,'</li>';}
	echo '</div></div><div class="modal-footer">';
	echo '<button type="button" class="btn btn-custom-blue" data-dismiss="modal">Close</button>';
	echo '</div></div></div></div>';
	echo '<script type="text/javascript">';
	echo '$(document).ready(function() {';
	echo "$('#ModalError').modal('show');";
	echo '});';
	echo "</script>";
	unset($errormessage);
    }?>

</body></html>