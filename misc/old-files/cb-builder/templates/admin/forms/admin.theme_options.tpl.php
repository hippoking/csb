      <div class="admin-box-zones-code-top">
        <div class="panel-view-zones panel-default-view-zones">
          <div class="panel-heading-view-zones">
            <div class="view-zone-max-url">
              <span class="glyphicon glyphicon-th max-glyphicon-space"></span>&nbsp; <strong>Admin &raquo; Theme Options</strong>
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
          <?php if (isset($_GET['updated']) && $_GET['updated'] == '1'){?>
          <div id="alert-box" class="alert-custom alert-success fade in" role="alert">
            <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
            <div id="error-list-box">
              <div><strong>Success!</strong> Your settings were updated.</div>
            </div>
          </div>
          <?php } ?>

    	   <!-- Start User Profile Form
          ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
          <form method="post" id="user-profile" class="form-horizontal" role="form">
          <input type="hidden" name="update" value="1" />
            <div class="admin-box-panel-wrapper" id="receive-funds-top-panel">
              <div class="panel panel-primary">
                <div class="panel-titles-heading-wrap">
                  <div class="panel-zone-header-icon">
                    <span class="panel-zone-header-addon"><span class="glyphicon glyphicon-edit"></span></span>
                  </div>
                  <div class="panel-sidebar-title">
                    <h5>Theme Option Details</h5> 
                  </div>
                </div>
                <div class="panel-body">

                  <!-- Start User Profile
                  ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                  <div class="panel-zone-reset panel-default">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="tagPages">Hide Category Button</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if hide category button."></span></span>
                          <select name="hide_categories" id="tagPages" class="form-control input-sm">
		              <option <?php if (isset($editdata['hide_categories']) && $editdata['hide_categories']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		              <option <?php if (isset($editdata['hide_categories']) && $editdata['hide_categories']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                          </select>
    	                 </div>
                        <div class="step-box" id="info-box-space">
                          <p><span class="glyphicon glyphicon-flag"></span>&nbsp; If you're only displaying one category, you should hide the category button since that category page will be a duplicate of your home page.</p>
                        </div>
                      </div>
                      <div class="form-group">
                        <label for="tagPage">Infinite Scroll - Trigger by Button</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if trigger by button."></span></span>
                          <select name="infinite_by_button" id="tagPage" class="form-control input-sm">
		              <option <?php if (isset($editdata['infinite_by_button']) && $editdata['infinite_by_button']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
		              <option <?php if (isset($editdata['infinite_by_button']) && $editdata['infinite_by_button']==0){echo 'selected="selected"'; } ?> value="0">No</option>
                          </select>
    	                 </div>
                        <div class="step-box" id="info-box-space">
                          <p><span class="glyphicon glyphicon-flag"></span>&nbsp; If you select NO, it will be triggered by scrolling.</p>
                        </div>
                      </div>
                      <div class="form-group">
                        <label for="displaySS">Display Social Sidebar</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if display social sidebar."></span></span>
                          <select name="social_sidebar" id="displaySS" class="form-control input-sm">
		              <option <?php if (isset($editdata['social_sidebar']) && $editdata['social_sidebar']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
		              <option <?php if (isset($editdata['social_sidebar']) && $editdata['social_sidebar']==0){echo 'selected="selected"'; } ?> value="0">No</option>
                          </select>
    	                 </div>
                      </div>
                      <?php if (!validate_mu_install()){ ?>
                      <div class="form-group">
                        <label for="displayADP">Enable AdBlock Detection</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if enable AdBlock detection."></span></span>
                          <select name="enable_adblock" id="displayADP" class="form-control input-sm">
		              <option <?php if (isset($editdatas['enable_adblock']) && $editdatas['enable_adblock']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
		              <option <?php if (isset($editdatas['enable_adblock']) && $editdatas['enable_adblock']==0){echo 'selected="selected"'; } ?> value="0">No</option>
                          </select>
    	                 </div>
                      </div>
                      <?php } ?>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="admin-box-panel-wrapper-2 receive-funds-button-panel">
              <div class="panel panel-primary">
                <div class="panel-body">

    		    <!-- Start User Profile Button
                  ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                  <div class="panel-zone panel-default">
                    <div class="panel-zone-body">
                      <div class="form-group" id="button-block">
                        <button class="btn btn-custom-blue btn-lg btn-block" type="submit">Save Settings</button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </form><!-- /.form -->
        </div>
      </div>
    </div>