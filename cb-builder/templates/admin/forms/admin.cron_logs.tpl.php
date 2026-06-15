      <div class="admin-box-zones-code-top">
        <div class="panel-view-zones panel-default-view-zones">
          <div class="panel-heading-view-zones">
            <div class="view-zone-max-url">
              <span class="glyphicon glyphicon-th max-glyphicon-space"></span>&nbsp; <strong>Admin &raquo; Cron Jobs &raquo; Logs</strong>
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
                  <h5>Cron Logs Details</h5> 
                </div>
              </div>
              <div class="panel-body">

                <!-- Start Cron Jobs Details
                ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                <div class="panel-zone-reset panel-default">
                  <div class="panel-zone-reset-body">
                    <form method="post" id="view-cron-logs" class="form-horizontal" role="form">
                      <input type="hidden" name="view" value="1" />
                      <table class="table table-bordered table-condensed" id="sites-display">
                        <thead>
                          <tr class="table-websites">
                            <th>Type</th>
                            <th>Size</th>
                            <th class="button-cron-logs"><span class="glyphicon glyphicon-zoom-in glyphs-min-space"></span></th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td class="cron-logs"><div class="text-cron-logs">Cron Log</div></td>
                            <td class="cron-logs"><div class="text-cron-logs"><?php cb_get_cron_size('cron'); ?> kB</div></td>
                            <td class="cron-button">
                              <div> 
                                <button name="cron" class="btn btn-custom-blue btn-sm" type="submit">View</button>  
                              </div>
                            </td>
                          </tr>
                          <tr>
                            <td class="cron-logs"><div class="text-cron-logs">Message Log</div></td>
                            <td class="cron-logs"><div class="text-cron-logs"><?php cb_get_cron_size('message'); ?> kB</div></td>
                            <td class="cron-button">
                              <div> 
                                <button name="message" class="btn btn-custom-blue btn-sm" type="submit">View</button>  
                              </div>
                            </td>
                          </tr>
                          <tr>
                            <td class="cron-logs"><div class="text-cron-logs">Error Log</div></td>
                            <td class="cron-logs"><div class="text-cron-logs"><?php cb_get_cron_size('error'); ?> kB</div></td>
                            <td class="cron-button">
                              <div> 
                                <button name="error" class="btn btn-custom-blue btn-sm" type="submit">View</button>  
                              </div>
                            </td>
                          </tr>
                        </tbody>
                      </table> 
                    </form>
                  </div>
                </div>
                <div class="panel-zone-reset panel-default" id="panel-spacer">
                  <div class="panel-zone-reset-body">
                  <div class="scrollbox-logs">
                    <table class="table table-bordered table-condensed" id="sites-display">
                      <?php if (isset($_POST['cron'])){?>
                      <thead>
                        <tr class="table-websites">
                          <th>Time</th>
                          <th>Exec. time</th>
                          <th>Message</th>
                          <th>From</th>
                        </tr>
                      </thead>
                      <?php } else if (isset($_POST['message']) || isset($_POST['error'])){ ?>
                      <thead>
                        <tr class="table-websites">
                          <th>Time</th>
                          <th>Message</th>
                          <th>From</th>
                        </tr>
                      </thead>
                      <?php } ?>
                      <tbody>
                      <?php build_cron_logs_table($_POST); ?>
                  </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>