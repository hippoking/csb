      <div class="admin-box-zones-code-top">
        <div class="panel-view-zones panel-default-view-zones">
          <div class="panel-heading-view-zones">
            <div class="view-zone-max-url">
              <span class="glyphicon glyphicon-th max-glyphicon-space"></span>&nbsp; <strong>Admin &raquo; Cache Index</strong>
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
              <div><strong>Success!</strong> Your caching settings was updated.</div>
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
                    <h5>Cache Details</h5> 
                  </div>
                </div>
                <div class="panel-body">

                  <!-- Start User Profile
                  ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                  <div class="panel-zone-reset panel-default">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="cacheIndex">Index - Enable Caching</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose enable index caching."></span></span>
                          <select name="cache_index" id="cacheIndex" class="form-control input-sm">
		              <option <?php if (isset($editdata['cache_index']) && $editdata['cache_index']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		              <option <?php if (isset($editdata['cache_index']) && $editdata['cache_index']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                          </select>
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="cacheTime">Index - Cache Time (in seconds)</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose index cache time."></span></span>
                          <select name="cache_time" id="cacheTime" class="form-control input-sm">
		              <option <?php if (isset($editdata['cache_time']) && $editdata['cache_time']==120){echo 'selected="selected"'; } ?> value="120">120</option>
		              <option <?php if (isset($editdata['cache_time']) && $editdata['cache_time']==180){echo 'selected="selected"'; } ?> value="180">180</option>
		              <option <?php if (isset($editdata['cache_time']) && $editdata['cache_time']==240){echo 'selected="selected"'; } ?> value="240">240</option>
		              <option <?php if (isset($editdata['cache_time']) && $editdata['cache_time']==300){echo 'selected="selected"'; } ?> value="300">300</option>
		              <option <?php if (isset($editdata['cache_time']) && $editdata['cache_time']==360){echo 'selected="selected"'; } ?> value="360">360</option>
		              <option <?php if (isset($editdata['cache_time']) && $editdata['cache_time']==420){echo 'selected="selected"'; } ?> value="420">420</option>
		              <option <?php if (isset($editdata['cache_time']) && $editdata['cache_time']==480){echo 'selected="selected"'; } ?> value="480">480</option>
		              <option <?php if (isset($editdata['cache_time']) && $editdata['cache_time']==540){echo 'selected="selected"'; } ?> value="540">540</option>
		              <option <?php if (isset($editdata['cache_time']) && $editdata['cache_time']==600){echo 'selected="selected"'; } ?> value="600">600</option>
		              <option <?php if (isset($editdata['cache_time']) && $editdata['cache_time']==660){echo 'selected="selected"'; } ?> value="660">660</option>
		              <option <?php if (isset($editdata['cache_time']) && $editdata['cache_time']==720){echo 'selected="selected"'; } ?> value="720">720</option>
		              <option <?php if (isset($editdata['cache_time']) && $editdata['cache_time']==780){echo 'selected="selected"'; } ?> value="780">780</option>
		              <option <?php if (isset($editdata['cache_time']) && $editdata['cache_time']==840){echo 'selected="selected"'; } ?> value="840">840</option>
		              <option <?php if (isset($editdata['cache_time']) && $editdata['cache_time']==900){echo 'selected="selected"'; } ?> value="900">900</option>
                          </select>
    	                 </div>
                        <div class="step-box" id="info-box-space">
                          <p><span class="glyphicon glyphicon-flag"></span>&nbsp; If you don't see any cache files being created inside the /cache/ folder located in the root of your domain; We suggest you turn it off or troubleshoot it by reading our post on our site in Tips & Tricks regarding caching.</p>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="panel-zone-reset panel-default" id="panel-spacer">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="cacheGallery">Gallery - Enable Caching</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose enable gallery caching."></span></span>
                          <select name="cache_gallery" id="cacheGallery" class="form-control input-sm">
		              <option <?php if (isset($editdata['cache_gallery']) && $editdata['cache_gallery']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		              <option <?php if (isset($editdata['cache_gallery']) && $editdata['cache_gallery']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                          </select>
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="galcacheTime">Gallery - Cache Time (in seconds)</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose gallery cache time."></span></span>
                          <select name="cache_time_gallery" id="galcacheTime" class="form-control input-sm">
		              <option <?php if (isset($editdata['cache_time_gallery']) && $editdata['cache_time_gallery']==120){echo 'selected="selected"'; } ?> value="120">120</option>
		              <option <?php if (isset($editdata['cache_time_gallery']) && $editdata['cache_time_gallery']==180){echo 'selected="selected"'; } ?> value="180">180</option>
		              <option <?php if (isset($editdata['cache_time_gallery']) && $editdata['cache_time_gallery']==240){echo 'selected="selected"'; } ?> value="240">240</option>
		              <option <?php if (isset($editdata['cache_time_gallery']) && $editdata['cache_time_gallery']==300){echo 'selected="selected"'; } ?> value="300">300</option>
		              <option <?php if (isset($editdata['cache_time_gallery']) && $editdata['cache_time_gallery']==360){echo 'selected="selected"'; } ?> value="360">360</option>
		              <option <?php if (isset($editdata['cache_time_gallery']) && $editdata['cache_time_gallery']==420){echo 'selected="selected"'; } ?> value="420">420</option>
		              <option <?php if (isset($editdata['cache_time_gallery']) && $editdata['cache_time_gallery']==480){echo 'selected="selected"'; } ?> value="480">480</option>
		              <option <?php if (isset($editdata['cache_time_gallery']) && $editdata['cache_time_gallery']==540){echo 'selected="selected"'; } ?> value="540">540</option>
		              <option <?php if (isset($editdata['cache_time_gallery']) && $editdata['cache_time_gallery']==600){echo 'selected="selected"'; } ?> value="600">600</option>
		              <option <?php if (isset($editdata['cache_time_gallery']) && $editdata['cache_time_gallery']==660){echo 'selected="selected"'; } ?> value="660">660</option>
		              <option <?php if (isset($editdata['cache_time_gallery']) && $editdata['cache_time_gallery']==720){echo 'selected="selected"'; } ?> value="720">720</option>
		              <option <?php if (isset($editdata['cache_time_gallery']) && $editdata['cache_time_gallery']==780){echo 'selected="selected"'; } ?> value="780">780</option>
		              <option <?php if (isset($editdata['cache_time_gallery']) && $editdata['cache_time_gallery']==840){echo 'selected="selected"'; } ?> value="840">840</option>
		              <option <?php if (isset($editdata['cache_time_gallery']) && $editdata['cache_time_gallery']==900){echo 'selected="selected"'; } ?> value="900">900</option>
                          </select>
    	                 </div>
                        <div class="step-box" id="info-box-space">
                          <p><span class="glyphicon glyphicon-flag"></span>&nbsp; If you don't see any cache files being created inside the /cache/ folder located in the /cam/ folder; We suggest you turn it off or troubleshoot it by reading our post on our site in Tips & Tricks regarding caching.</p>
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