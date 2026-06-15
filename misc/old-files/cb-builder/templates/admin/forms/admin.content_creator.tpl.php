      <div class="admin-box-zones-code-top">
        <div class="panel-view-zones panel-default-view-zones">
          <div class="panel-heading-view-zones">
            <div class="view-zone-max-url">
              <span class="glyphicon glyphicon-th max-glyphicon-space"></span>&nbsp; <strong>Admin &raquo; Start / Stop &raquo; Content Creator</strong>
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
          <?php if (!isset($errormessage) && isset($_GET['enabled']) && $_GET['enabled'] == '1'){?>
          <div id="alert-box" class="alert-custom alert-success fade in" role="alert">
            <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
            <div id="error-list-box">
              <div><strong>Success!</strong> The content creator process was started.</div>
            </div>
          </div>
          <?php } else if (!isset($errormessage) && isset($_GET['disabled']) && $_GET['disabled'] == '1'){ ?>
          <div id="alert-box" class="alert-custom alert-success fade in" role="alert">
            <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
            <div id="error-list-box">
              <div><strong>Success!</strong> The content creator process was stopped.</div>
            </div>
          </div>
          <?php } ?>

    	   <!-- Start Content Creator Form
          ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
            <div class="admin-box-panel-wrapper" id="receive-funds-top-panel">
              <div class="panel panel-primary">
                <div class="panel-titles-heading-wrap">
                  <div class="panel-zone-header-icon">
                    <span class="panel-zone-header-addon"><span class="glyphicon glyphicon-edit"></span></span>
                  </div>
                  <div class="panel-sidebar-title">
                    <h5>Content Creator</h5> 
                  </div>
                </div>
                <div class="panel-body">

                  <!-- Start Content Creator
                  ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                  <div class="panel-zone-reset panel-default">
                    <div class="panel-zone-reset-body">
                      <div class="payment-status-box">
                        <form method="post" id="blog-builder-status" class="form-horizontal" role="form">
                        <input type="hidden" name="enable" value="1" />
                          <p align="left" class="p-space">
                            <span class="glyphicon glyphicon-flag"></span>&nbsp;<?php echo $process_message; ?>
                          </p>
                          <table class="table table-bordered" id="table-security">
                            <thead>
                              <tr>
                                <th>Status</th>
                                <th><i class="fa fa-unlock-alt" id="min-fa-space-pn-2"></i></th>
                                <th><i class="fa fa-power-off" id="min-fa-space-pn-2"></i></th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td><span><?php echo $process_status; ?></td>
                                <td><button class="btn btn-custom-green btn-sm btn-block" type="submit" name="proto_button_enable" value="1" <?php echo $process_state_1; ?>>Start</button></td>
                                <td><button class="btn btn-custom-red btn-sm btn-block" type="submit" name="proto_button_disable" value="1" <?php echo $process_state_2; ?>>Stop</button></td>
                              </tr>
                            </tbody>
                          </table>
                        </form>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>