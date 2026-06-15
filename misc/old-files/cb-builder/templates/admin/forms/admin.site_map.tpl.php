      <div class="admin-box-zones-code-top">
        <div class="panel-view-zones panel-default-view-zones">
          <div class="panel-heading-view-zones">
            <div class="view-zone-max-url">
              <span class="glyphicon glyphicon-th max-glyphicon-space"></span>&nbsp; <strong>Admin &raquo; Site Map</strong>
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
              <div><strong>Success!</strong> Your Site Map settings was updated.</div>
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
                    <h5>Site Map</h5> 
                  </div>
                </div>
                <div class="panel-body">

                  <!-- Start User Profile
                  ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                  <div class="panel-zone-reset panel-default">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="enableSM">Enable Site Map</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose enable site map."></span></span>
                          <select name="enable_site_map" id="enableSM" class="form-control input-sm">
		              <option value=''>- Enable Site Map -</option>
		              <option <?php if (isset($editdata['enable_site_map']) && $editdata['enable_site_map']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		              <option <?php if (isset($editdata['enable_site_map']) && $editdata['enable_site_map']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                          </select>
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="checkFrequency">Check Frequency</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose Check Frequency."></span></span>
                          <select name="check_frequency" id="checkFrequency" class="form-control input-sm">
		              <option value=''>- Select Check Frequency -</option>
		              <option <?php if (isset($editdata['check_frequency']) && $editdata['check_frequency']=='weekly'){echo 'selected="selected"'; } ?> value="weekly">Weekly</option>
		              <option <?php if (isset($editdata['check_frequency']) && $editdata['check_frequency']=='monthly'){echo 'selected="selected"'; } ?> value="monthly">Monthly</option>
		              <option <?php if (isset($editdata['check_frequency']) && $editdata['check_frequency']=='daily'){echo 'selected="selected"'; } ?> value="daily">Daily</option>
                          </select>
    	                 </div>
                      </div>
                      <div class="form-group" id="pwd-container">
                        <label for="Priority">Priority</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose Priority."></span></span>
                          <select name="priority" id="Priority" class="form-control input-sm">
		              <option value=''>- Select Priority -</option>
		              <option <?php if (isset($editdata['priority']) && $editdata['priority']=='0.10'){echo 'selected="selected"'; } ?> value="0.10">0.10</option>
		              <option <?php if (isset($editdata['priority']) && $editdata['priority']=='0.20'){echo 'selected="selected"'; } ?> value="0.20">0.20</option>
		              <option <?php if (isset($editdata['priority']) && $editdata['priority']=='0.30'){echo 'selected="selected"'; } ?> value="0.30">0.30</option>
		              <option <?php if (isset($editdata['priority']) && $editdata['priority']=='0.40'){echo 'selected="selected"'; } ?> value="0.40">0.40</option>
		              <option <?php if (isset($editdata['priority']) && $editdata['priority']=='0.50'){echo 'selected="selected"'; } ?> value="0.50">0.50</option>
		              <option <?php if (isset($editdata['priority']) && $editdata['priority']=='0.60'){echo 'selected="selected"'; } ?> value="0.60">0.60</option>
		              <option <?php if (isset($editdata['priority']) && $editdata['priority']=='0.70'){echo 'selected="selected"'; } ?> value="0.70">0.70</option>
		              <option <?php if (isset($editdata['priority']) && $editdata['priority']=='0.80'){echo 'selected="selected"'; } ?> value="0.80">0.80</option>
		              <option <?php if (isset($editdata['priority']) && $editdata['priority']=='0.90'){echo 'selected="selected"'; } ?> value="0.90">0.90</option>
                          </select>
    	                 </div>
                      </div>
                      <div class="form-group" id="pwd-container">
                        <label for="maxRecords">Max Records</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose Max Records."></span></span>
                          <select name="max_records" id="maxRecords" class="form-control input-sm">
		              <option value=''>- Select Max Records -</option>
		              <option <?php if (isset($editdata['max_records']) && $editdata['max_records']==100){echo 'selected="selected"'; } ?> value="100">100</option>
		              <option <?php if (isset($editdata['max_records']) && $editdata['max_records']==200){echo 'selected="selected"'; } ?> value="200">200</option>
		              <option <?php if (isset($editdata['max_records']) && $editdata['max_records']==300){echo 'selected="selected"'; } ?> value="300">300</option>
		              <option <?php if (isset($editdata['max_records']) && $editdata['max_records']==400){echo 'selected="selected"'; } ?> value="400">400</option>
		              <option <?php if (isset($editdata['max_records']) && $editdata['max_records']==500){echo 'selected="selected"'; } ?> value="500">500</option>
                          </select>
    	                 </div>
                      </div>
                      <div class="form-group" id="pwd-container">
                        <label for="pingGoogle">Ping Google</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose Ping Google."></span></span>
                          <select name="ping_google" id="pingGoogle" class="form-control input-sm">
		              <option value=''>- Select Ping Google -</option>
		              <option <?php if (isset($editdata['ping_google']) && $editdata['ping_google']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		              <option <?php if (isset($editdata['ping_google']) && $editdata['ping_google']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                          </select>
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="pingFreq">Ping Frequency</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose Ping Frequency."></span></span>
                          <select name="ping_frequency" id="pingFreq" class="form-control input-sm">
		              <option value=''>- Select Ping Frequency -</option>
		              <option <?php if (isset($editdata['ping_frequency']) && $editdata['ping_frequency']==12){echo 'selected="selected"'; } ?> value="12">12</option>
		              <option <?php if (isset($editdata['ping_frequency']) && $editdata['ping_frequency']==24){echo 'selected="selected"'; } ?> value="24">24</option>
		              <option <?php if (isset($editdata['ping_frequency']) && $editdata['ping_frequency']==36){echo 'selected="selected"'; } ?> value="36">36</option>
		              <option <?php if (isset($editdata['ping_frequency']) && $editdata['ping_frequency']==48){echo 'selected="selected"'; } ?> value="48">48</option>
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