      <div class="admin-box-zones-code-top">
        <div class="panel-view-zones panel-default-view-zones">
          <div class="panel-heading-view-zones">
            <div class="view-zone-max-url">
              <span class="glyphicon glyphicon-th max-glyphicon-space"></span>&nbsp; <strong>Admin &raquo; Cron Jobs &raquo; Commands</strong>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="container-admin-body">
      <div class="row">

        <!-- Left sidebar
        ================================================== -->
        <div class="col-xs-6 col-md-3">
          <?php require_once WPBD_PATH . '/templates/admin/menu.sidebar.tpl.php'; ?>
        </div>

        <!-- Right panel
        ================================================== -->
        <div class="col-xs-12 col-md-9">
          <div class="admin-box-effect">

    	   <!-- Start Cron Jobs Form
          ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
          <div class="admin-box-panel-wrapper" id="create-campaigns-panel">
            <div class="panel panel-primary">
              <div class="panel-titles-heading-wrap">
                <div class="panel-zone-header-icon">
                  <span class="panel-zone-header-addon"><span class="glyphicon glyphicon-edit"></span></span>
                </div>
                <div class="panel-sidebar-title">
                  <h5>Cron Jobs Details</h5> 
                </div>
              </div>
              <div class="panel-body">

                <!-- Start Cron Jobs Details
                ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                <div class="panel-zone-reset panel-default">
                  <div class="panel-zone-reset-body">
                    <div class="download-text-box">
			<?php 
			if ($site_id == 1){
       			$cam_site_folder = 'chaturbate/';
			} 
			else if ($site_id == 2){
       			$cam_site_folder = 'bongacams/';
			} 
			else if ($site_id == 3){
       			$cam_site_folder = 'livejasmin/';
			} 
			else if ($site_id == 4){
       			$cam_site_folder = 'imlive/';
			} 
			else if ($site_id == 5){
       			$cam_site_folder = 'streamate/';
			} 
			else if ($site_id == 6){
       			$cam_site_folder = 'camgasm/';
			} 
			else if ($site_id == 7){
       			$cam_site_folder = 'xlovecam/';
			}
			else if ($site_id == 8){
       			$cam_site_folder = 'streamen/';
			}
			else if ($site_id == 9){
       			$cam_site_folder = 'tsmate/';
			}
			else if ($site_id == 10){
       			$cam_site_folder = 'cameraboys/';
			}
			else if ($site_id == 11){
       			$cam_site_folder = 'mytrannycams/';
			}
			else if ($site_id == 12){
       			$cam_site_folder = 'maturescam/';
			}
			else if ($site_id == 13){
       			$cam_site_folder = 'livesexasian/';
			}
			else if ($site_id == 14){
       			$cam_site_folder = 'camsoda/';
			}
			else if ($site_id == 15){
       			$cam_site_folder = 'stripchat/';
			}
			?>
                      <p class="step-title" id="first-step-space"><strong>Cron Job 1:</strong> cb.cron.php</p>
                      <div class="step-box">
                        <p><dcode>*/3 &nbsp; * &nbsp; * &nbsp; * &nbsp; * &nbsp;</dcode> <?php echo $php_get_path; ?>&nbsp;<?php echo dirname(dirname(dirname(dirname(__FILE__)))); ?>/cb.cron.php >/dev/null 2>&1</p>
                      </div>
                      <ul>
                        <li>This cron job needs to run every 3 minutes.</li>
                      </ul>

                      <?php if (validate_mu_install()){ ?>

                      <p class="step-title" id="step-space"><strong>Cron Job 2:</strong> /multisite/cb.cron.php</p>
                      <div class="step-box">
                        <p><dcode>*/8 &nbsp; * &nbsp; * &nbsp; * &nbsp; * &nbsp;</dcode> <?php echo $php_get_path; ?>&nbsp;<?php echo dirname(dirname(dirname(dirname(__FILE__)))); ?>/multisite/cb.cron.php >/dev/null 2>&1</p>
                      </div>
                      <ul>
                        <li>This cron job needs to run every 8 minutes.</li>
                      </ul>

                      <?php if ($no_cb_cron == 1){ ?>
                      <p class="step-title" id="step-space"><strong>Cron Job 3:</strong> cb.data.php</p>
                      <div class="step-box">
                        <p><dcode>*/8 &nbsp; * &nbsp; * &nbsp; * &nbsp; * &nbsp;</dcode> <?php echo $php_get_path; ?>&nbsp;<?php echo dirname(dirname(dirname(dirname(__FILE__)))); ?>/aggregator/chaturbate/cb.data.php >/dev/null 2>&1</p>
                      </div>
                      <ul>
                        <li>This cron job needs to run every 7 minutes.</li>
                      </ul>
                      <?php } ?>

                      <?php } else { ?>
                      <p class="step-title" id="step-space"><strong>Cron Job 2:</strong> cb.data.php</p>
                      <div class="step-box">
                        <p><dcode>*/8 &nbsp; * &nbsp; * &nbsp; * &nbsp; * &nbsp;</dcode> <?php echo $php_get_path; ?>&nbsp;<?php echo dirname(dirname(dirname(dirname(__FILE__)))); ?>/aggregator/<?php echo $cam_site_folder; ?>cb.data.php >/dev/null 2>&1</p>
                      </div>
                      <ul>
                        <li>This cron job needs to run every 8 minutes.</li>
                      </ul>
                      <?php } ?>


			 <?php if ($site_id != 4){ ?>
                      <p class="step-title" id="step-space"><strong>Cron Job <?php if ($no_cb_cron == 1){echo '4';} else {echo '3';} ?>:</strong> cb.twitter.php</p>
                      <div class="step-box">
                        <p><dcode>*/5 &nbsp; * &nbsp; * &nbsp; * &nbsp; * &nbsp;</dcode> <?php echo $php_get_path; ?>&nbsp;<?php echo dirname(dirname(dirname(dirname(__FILE__)))); ?>/twitter/cb.twitter.php >/dev/null 2>&1</p>
                      </div>
                      <ul>
                        <li>Only if you are using the Post to Twitter function, this cron job needs to run every 5 minutes.</li>
                      </ul>
			 <?php } ?>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>