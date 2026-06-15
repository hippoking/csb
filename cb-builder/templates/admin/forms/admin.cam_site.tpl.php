      <div class="admin-box-zones-code-top">
        <div class="panel-view-zones panel-default-view-zones">
          <div class="panel-heading-view-zones">
            <div class="view-zone-max-url">
              <span class="glyphicon glyphicon-th max-glyphicon-space"></span>&nbsp; <strong>Admin &raquo; Cam Site</strong>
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
              <div><strong>Success!</strong> Cam site updated.</div>
            </div>
          </div>
          <?php } ?>

    	   <!-- Start User Profile Form
          ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
          <form method="post" id="cam-site" class="form-horizontal" role="form">
          <input type="hidden" name="update" value="1" />
            <div class="admin-box-panel-wrapper" id="receive-funds-top-panel">
              <div class="panel panel-primary">
                <div class="panel-titles-heading-wrap">
                  <div class="panel-zone-header-icon">
                    <span class="panel-zone-header-addon"><span class="glyphicon glyphicon-edit"></span></span>
                  </div>
                  <div class="panel-sidebar-title">
                    <h5>Cam Site Details</h5> 
                  </div>
                </div>
                <div class="panel-body">

                  <!-- Start User Profile
                  ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                  <div class="panel-zone-reset panel-default">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="selectSite">Cam Site</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Select a cam site."></span></span>
   			     <select id="selectSite" name="cam_site" class="form-control input-sm">
			       <option value=''>-- Select a Cam Site --</option>
				<option <?php if (isset($editdata['cam_site']) && $editdata['cam_site']=='2'){echo 'selected="selected"'; } ?> value="2">Bongacams</option>
				<option <?php if (isset($editdata['cam_site']) && $editdata['cam_site']=='14'){echo 'selected="selected"'; } ?> value="14">Camsoda</option>
				<option <?php if (isset($editdata['cam_site']) && $editdata['cam_site']=='10'){echo 'selected="selected"'; } ?> value="10">Cameraboys</option>
				<option <?php if (isset($editdata['cam_site']) && $editdata['cam_site']=='1'){echo 'selected="selected"'; } ?> value="1">Chaturbate</option>
				<option <?php if (isset($editdata['cam_site']) && $editdata['cam_site']=='4'){echo 'selected="selected"'; } ?> value="4">Imlive</option>
				<option <?php if (isset($editdata['cam_site']) && $editdata['cam_site']=='3'){echo 'selected="selected"'; } ?> value="3">LiveJasmin</option>
				<option <?php if (isset($editdata['cam_site']) && $editdata['cam_site']=='13'){echo 'selected="selected"'; } ?> value="13">LiveSexAsian</option>
				<option <?php if (isset($editdata['cam_site']) && $editdata['cam_site']=='12'){echo 'selected="selected"'; } ?> value="12">Maturescam</option>
				<option <?php if (isset($editdata['cam_site']) && $editdata['cam_site']=='11'){echo 'selected="selected"'; } ?> value="11">MyTrannycams</option>
				<option <?php if (isset($editdata['cam_site']) && $editdata['cam_site']=='5'){echo 'selected="selected"'; } ?> value="5">Streamate</option>
				<option <?php if (isset($editdata['cam_site']) && $editdata['cam_site']=='8'){echo 'selected="selected"'; } ?> value="8">Streamen</option>
				<option <?php if (isset($editdata['cam_site']) && $editdata['cam_site']=='15'){echo 'selected="selected"'; } ?> value="15">Stripchat</option>
				<option <?php if (isset($editdata['cam_site']) && $editdata['cam_site']=='9'){echo 'selected="selected"'; } ?> value="9">Tsmate</option>
				<option <?php if (isset($editdata['cam_site']) && $editdata['cam_site']=='7'){echo 'selected="selected"'; } ?> value="7">XloveCam</option>
			     </select>
    	                 </div>
                      </div>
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