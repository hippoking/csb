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
$current_tab = 'settings.php';

// Required files
require_once '../cb.init.php';
require_once WPBD_PATH . '/admin/auth.php';
require_once WPBD_PATH . '/admin/restricted.php';
require_once WPBD_PATH . '/includes/admin_functions.php';
if (validate_mu_install()){
	require_once WPBD_PATH . '/multisite/includes/admin_functions.php';
}

// Edit settings option function call
if (isset($_POST['update'])){
	if (admin_do_edit('main_settings', $_POST, '')){
		header("location: settings.php?updated=1");
	}
}

// Set edited data
$editdata = get_settings_detail();
$editdata['categories_val'] = get_limit_details();
$editdata['categories_val_t'] = get_limit_details_t();
$editdata['delete_delays'] = $editdata['delete_delay'] / 86400;
$site_id = cb_cam_site_check();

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

    <title>Cam Site Builder - Settings</title>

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

      <?php require_once WPBD_PATH . '/templates/admin/forms/admin.settings.tpl.php'; ?>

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
    <script src="assets/js/settings.js"></script>

    <script type="text/javascript">
      <?php
        if (!is_array($editdata['categories_val']) || count($editdata['categories_val']) < 1){
          echo "category_checkbox('off');\n";
        }
      ?>
    </script>

    <script type="text/javascript">
      <?php
        if (!is_array($editdata['categories_val_t']) || count($editdata['categories_val_t']) < 1){
          echo "category_checkbox_t('off');\n";
        }
      ?>
    </script>

    <script type="text/javascript">
      <?php if (isset($editdata['select_aggregator']) && $editdata['select_aggregator']==1){ 
         echo "display_aggregator('1');"."\n";
      } 
      else if (isset($editdata['select_aggregator']) && $editdata['select_aggregator']==2){ 
	  echo "display_aggregator('2');"."\n";
      }?>
    </script>

   <script type="text/javascript">
      <?php if (isset($editdata['enable_sub_directory']) && $editdata['enable_sub_directory']==1){ 
         echo "display_sub('1');"."\n";
      } 
      else { 
	  echo "display_sub('2');"."\n";
      }?>
    </script>

    <script type="text/javascript">
      <?php if (isset($editdata['display_auto_content']) && $editdata['display_auto_content']==1){ 
         echo "display_fillers('1');"."\n";
      } 
      else { 
	  echo "display_fillers('2');"."\n";
      }?>
    </script>

    <script type="text/javascript">
      <?php if (isset($editdata['display_auto_urls']) && $editdata['display_auto_urls']==1){ 
         echo "display_auto_size('1');"."\n";
      } 
      else { 
	  echo "display_auto_size('2');"."\n";
      }?>
    </script>

    <script type="text/javascript">
      <?php if (isset($editdata['display_type']) && $editdata['display_type']==2){ 
         echo "display_filler_iframe('1');"."\n";
      } 
      else { 
	  echo "display_filler_iframe('2');"."\n";
      }?>
    </script>

    <script type="text/javascript">
      <?php if (isset($editdata['update_data']) && $editdata['update_data']==1){ 
         echo "display_back_up('1');"."\n";
      } 
      else { 
	  echo "display_back_up('2');"."\n";
      }?>
    </script>

    <script type="text/javascript">
      <?php if (isset($editdata['display_filler_404']) && $editdata['display_filler_404']==1){ 
         echo "display_404_type('1');"."\n";
      } 
      else { 
	  echo "display_404_type('2');"."\n";
      }?>
    </script>

    <script type="text/javascript">
      <?php if (isset($editdata['enable_filler_content']) && $editdata['enable_filler_content']==1){ 
         echo "display_filler('1');"."\n";
      } 
      else if (isset($editdata['enable_filler_content']) && $editdata['enable_filler_content']==2){ 
	  echo "display_filler('2');"."\n";
      }?>
    </script>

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