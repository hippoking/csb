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
$current_tab = 'text_gallery_content.php';

// Required files
require_once '../cb.init.php';
require_once WPBD_PATH . '/admin/auth.php';
require_once WPBD_PATH . '/admin/restricted.php';
require_once WPBD_PATH . '/includes/admin_functions.php';

// Add text option function call
if (isset($_POST['add'])){
	if (admin_do_edit('post_content', $_POST, '')){
		header("location: text_gallery_content.php?added=1");
	}
}

// Add text option function call
if (isset($_POST['manual'])){
	if (admin_do_edit('manual_post_content', $_POST, '')){
		header("location: text_gallery_content.php?manual=1");
	}
}

// Delete text function call
if (isset ($_GET['action']) && $_GET['action']==1 && isset($_POST['select_name']) && is_array($_POST['select_name'])){
	$selected_items = $_POST['select_name'];
	foreach ($selected_items as $item_id) {
		switch ($_POST['form_action']){
			case 'Delete':
			delete_post_content($item_id);
			break;	
		}
	}
}

// Get page parameter
if (isset($_GET["page"])) {$page = clean_inputs($_GET["page"]);} else {$page=1;};

// Set pagination variables
$current_page = $page;
$start_from = ($page-1) * 30; 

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

    <title>Cam Site Builder - Text Gallery Content</title>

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

      <?php require_once WPBD_PATH . '/templates/admin/forms/admin.text_gallery_content.tpl.php'; ?>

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
    <script src="assets/js/generate-text.js"></script>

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