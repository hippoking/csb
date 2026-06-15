      <div class="admin-box-zones-code-top">
        <div class="panel-view-zones panel-default-view-zones">
          <div class="panel-heading-view-zones">
            <div class="view-zone-max-url">
              <span class="glyphicon glyphicon-th max-glyphicon-space"></span>&nbsp; <strong>Admin &raquo; MU Caching</strong>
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
                        <label for="cacheIndex">Category - Enable Caching</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose enable category page caching."></span></span>
                          <select name="cache_category" id="cacheIndex" class="form-control input-sm">
		              <option <?php if (isset($editdata['cache_category']) && $editdata['cache_category']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		              <option <?php if (isset($editdata['cache_category']) && $editdata['cache_category']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                          </select>
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="cacheTime">Category - Cache Time (in seconds)</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose category cache time."></span></span>
                          <select name="cache_time_category" id="cacheTime" class="form-control input-sm">
		              <option <?php if (isset($editdata['cache_time_category']) && $editdata['cache_time_category']==120){echo 'selected="selected"'; } ?> value="120">120</option>
		              <option <?php if (isset($editdata['cache_time_category']) && $editdata['cache_time_category']==180){echo 'selected="selected"'; } ?> value="180">180</option>
		              <option <?php if (isset($editdata['cache_time_category']) && $editdata['cache_time_category']==240){echo 'selected="selected"'; } ?> value="240">240</option>
		              <option <?php if (isset($editdata['cache_time_category']) && $editdata['cache_time_category']==300){echo 'selected="selected"'; } ?> value="300">300</option>
		              <option <?php if (isset($editdata['cache_time_category']) && $editdata['cache_time_category']==360){echo 'selected="selected"'; } ?> value="360">360</option>
		              <option <?php if (isset($editdata['cache_time_category']) && $editdata['cache_time_category']==420){echo 'selected="selected"'; } ?> value="420">420</option>
		              <option <?php if (isset($editdata['cache_time_category']) && $editdata['cache_time_category']==480){echo 'selected="selected"'; } ?> value="480">480</option>
		              <option <?php if (isset($editdata['cache_time_category']) && $editdata['cache_time_category']==540){echo 'selected="selected"'; } ?> value="540">540</option>
		              <option <?php if (isset($editdata['cache_time_category']) && $editdata['cache_time_category']==600){echo 'selected="selected"'; } ?> value="600">600</option>
		              <option <?php if (isset($editdata['cache_time_category']) && $editdata['cache_time_category']==660){echo 'selected="selected"'; } ?> value="660">660</option>
		              <option <?php if (isset($editdata['cache_time_category']) && $editdata['cache_time_category']==720){echo 'selected="selected"'; } ?> value="720">720</option>
		              <option <?php if (isset($editdata['cache_time_category']) && $editdata['cache_time_category']==780){echo 'selected="selected"'; } ?> value="780">780</option>
		              <option <?php if (isset($editdata['cache_time_category']) && $editdata['cache_time_category']==840){echo 'selected="selected"'; } ?> value="840">840</option>
		              <option <?php if (isset($editdata['cache_time_category']) && $editdata['cache_time_category']==900){echo 'selected="selected"'; } ?> value="900">900</option>
                          </select>
    	                 </div>
                         <div class="step-box" id="info-box-space">
                          <p><span class="glyphicon glyphicon-flag"></span>&nbsp; If you don't see any cache files being created inside the /cache/ folder located in the /category/ folder; We suggest you turn it off or troubleshoot it by reading our post on our site in Tips & Tricks regarding caching.</p>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="panel-zone-reset panel-default" id="panel-spacer">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="cacheGallery">Tag - Enable Caching</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose enable tag pages caching."></span></span>
                          <select name="cache_tag" id="cacheGallery" class="form-control input-sm">
		              <option <?php if (isset($editdata['cache_tag']) && $editdata['cache_tag']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		              <option <?php if (isset($editdata['cache_tag']) && $editdata['cache_tag']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                          </select>
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="galcacheTime">Tag - Cache Time (in seconds)</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose tag cache time."></span></span>
                          <select name="cache_time_tag" id="galcacheTime" class="form-control input-sm">
		              <option <?php if (isset($editdata['cache_time_tag']) && $editdata['cache_time_tag']==120){echo 'selected="selected"'; } ?> value="120">120</option>
		              <option <?php if (isset($editdata['cache_time_tag']) && $editdata['cache_time_tag']==180){echo 'selected="selected"'; } ?> value="180">180</option>
		              <option <?php if (isset($editdata['cache_time_tag']) && $editdata['cache_time_tag']==240){echo 'selected="selected"'; } ?> value="240">240</option>
		              <option <?php if (isset($editdata['cache_time_tag']) && $editdata['cache_time_tag']==300){echo 'selected="selected"'; } ?> value="300">300</option>
		              <option <?php if (isset($editdata['cache_time_tag']) && $editdata['cache_time_tag']==360){echo 'selected="selected"'; } ?> value="360">360</option>
		              <option <?php if (isset($editdata['cache_time_tag']) && $editdata['cache_time_tag']==420){echo 'selected="selected"'; } ?> value="420">420</option>
		              <option <?php if (isset($editdata['cache_time_tag']) && $editdata['cache_time_tag']==480){echo 'selected="selected"'; } ?> value="480">480</option>
		              <option <?php if (isset($editdata['cache_time_tag']) && $editdata['cache_time_tag']==540){echo 'selected="selected"'; } ?> value="540">540</option>
		              <option <?php if (isset($editdata['cache_time_tag']) && $editdata['cache_time_tag']==600){echo 'selected="selected"'; } ?> value="600">600</option>
		              <option <?php if (isset($editdata['cache_time_tag']) && $editdata['cache_time_tag']==660){echo 'selected="selected"'; } ?> value="660">660</option>
		              <option <?php if (isset($editdata['cache_time_tag']) && $editdata['cache_time_tag']==720){echo 'selected="selected"'; } ?> value="720">720</option>
		              <option <?php if (isset($editdata['cache_time_tag']) && $editdata['cache_time_tag']==780){echo 'selected="selected"'; } ?> value="780">780</option>
		              <option <?php if (isset($editdata['cache_time_tag']) && $editdata['cache_time_tag']==840){echo 'selected="selected"'; } ?> value="840">840</option>
		              <option <?php if (isset($editdata['cache_time_tag']) && $editdata['cache_time_tag']==900){echo 'selected="selected"'; } ?> value="900">900</option>
                          </select>
    	                 </div>
                        <div class="step-box" id="info-box-space">
                          <p><span class="glyphicon glyphicon-flag"></span>&nbsp; If you don't see any cache files being created inside the /cache/ folder located in the /tag/ folder; We suggest you turn it off or troubleshoot it by reading our post on our site in Tips & Tricks regarding caching.</p>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="panel-zone-reset panel-default" id="panel-spacer">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="cacheGallery">Country - Enable Caching</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose enable country pages caching."></span></span>
                          <select name="cache_country" id="cacheGallery" class="form-control input-sm">
		              <option <?php if (isset($editdata['cache_country']) && $editdata['cache_country']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		              <option <?php if (isset($editdata['cache_country']) && $editdata['cache_country']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                          </select>
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="galcacheTime">Country - Cache Time (in seconds)</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose country cache time."></span></span>
                          <select name="cache_time_country" id="galcacheTime" class="form-control input-sm">
		              <option <?php if (isset($editdata['cache_time_country']) && $editdata['cache_time_country']==120){echo 'selected="selected"'; } ?> value="120">120</option>
		              <option <?php if (isset($editdata['cache_time_country']) && $editdata['cache_time_country']==180){echo 'selected="selected"'; } ?> value="180">180</option>
		              <option <?php if (isset($editdata['cache_time_country']) && $editdata['cache_time_country']==240){echo 'selected="selected"'; } ?> value="240">240</option>
		              <option <?php if (isset($editdata['cache_time_country']) && $editdata['cache_time_country']==300){echo 'selected="selected"'; } ?> value="300">300</option>
		              <option <?php if (isset($editdata['cache_time_country']) && $editdata['cache_time_country']==360){echo 'selected="selected"'; } ?> value="360">360</option>
		              <option <?php if (isset($editdata['cache_time_country']) && $editdata['cache_time_country']==420){echo 'selected="selected"'; } ?> value="420">420</option>
		              <option <?php if (isset($editdata['cache_time_country']) && $editdata['cache_time_country']==480){echo 'selected="selected"'; } ?> value="480">480</option>
		              <option <?php if (isset($editdata['cache_time_country']) && $editdata['cache_time_country']==540){echo 'selected="selected"'; } ?> value="540">540</option>
		              <option <?php if (isset($editdata['cache_time_country']) && $editdata['cache_time_country']==600){echo 'selected="selected"'; } ?> value="600">600</option>
		              <option <?php if (isset($editdata['cache_time_country']) && $editdata['cache_time_country']==660){echo 'selected="selected"'; } ?> value="660">660</option>
		              <option <?php if (isset($editdata['cache_time_country']) && $editdata['cache_time_country']==720){echo 'selected="selected"'; } ?> value="720">720</option>
		              <option <?php if (isset($editdata['cache_time_country']) && $editdata['cache_time_country']==780){echo 'selected="selected"'; } ?> value="780">780</option>
		              <option <?php if (isset($editdata['cache_time_country']) && $editdata['cache_time_country']==840){echo 'selected="selected"'; } ?> value="840">840</option>
		              <option <?php if (isset($editdata['cache_time_country']) && $editdata['cache_time_country']==900){echo 'selected="selected"'; } ?> value="900">900</option>
                          </select>
    	                 </div>
                        <div class="step-box" id="info-box-space">
                          <p><span class="glyphicon glyphicon-flag"></span>&nbsp; If you don't see any cache files being created inside the /cache/ folder located in the /country/ folder; We suggest you turn it off or troubleshoot it by reading our post on our site in Tips & Tricks regarding caching.</p>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="panel-zone-reset panel-default" id="panel-spacer">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="cacheGallery">Site - Enable Caching</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose enable site pages caching."></span></span>
                          <select name="cache_site" id="cacheGallery" class="form-control input-sm">
		              <option <?php if (isset($editdata['cache_site']) && $editdata['cache_site']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		              <option <?php if (isset($editdata['cache_site']) && $editdata['cache_site']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                          </select>
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="galcacheTime">Site - Cache Time (in seconds)</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose site cache time."></span></span>
                          <select name="cache_time_site" id="galcacheTime" class="form-control input-sm">
		              <option <?php if (isset($editdata['cache_time_site']) && $editdata['cache_time_site']==120){echo 'selected="selected"'; } ?> value="120">120</option>
		              <option <?php if (isset($editdata['cache_time_site']) && $editdata['cache_time_site']==180){echo 'selected="selected"'; } ?> value="180">180</option>
		              <option <?php if (isset($editdata['cache_time_site']) && $editdata['cache_time_site']==240){echo 'selected="selected"'; } ?> value="240">240</option>
		              <option <?php if (isset($editdata['cache_time_site']) && $editdata['cache_time_site']==300){echo 'selected="selected"'; } ?> value="300">300</option>
		              <option <?php if (isset($editdata['cache_time_site']) && $editdata['cache_time_site']==360){echo 'selected="selected"'; } ?> value="360">360</option>
		              <option <?php if (isset($editdata['cache_time_site']) && $editdata['cache_time_site']==420){echo 'selected="selected"'; } ?> value="420">420</option>
		              <option <?php if (isset($editdata['cache_time_site']) && $editdata['cache_time_site']==480){echo 'selected="selected"'; } ?> value="480">480</option>
		              <option <?php if (isset($editdata['cache_time_site']) && $editdata['cache_time_site']==540){echo 'selected="selected"'; } ?> value="540">540</option>
		              <option <?php if (isset($editdata['cache_time_site']) && $editdata['cache_time_site']==600){echo 'selected="selected"'; } ?> value="600">600</option>
		              <option <?php if (isset($editdata['cache_time_site']) && $editdata['cache_time_site']==660){echo 'selected="selected"'; } ?> value="660">660</option>
		              <option <?php if (isset($editdata['cache_time_site']) && $editdata['cache_time_site']==720){echo 'selected="selected"'; } ?> value="720">720</option>
		              <option <?php if (isset($editdata['cache_time_site']) && $editdata['cache_time_site']==780){echo 'selected="selected"'; } ?> value="780">780</option>
		              <option <?php if (isset($editdata['cache_time_site']) && $editdata['cache_time_site']==840){echo 'selected="selected"'; } ?> value="840">840</option>
		              <option <?php if (isset($editdata['cache_time_site']) && $editdata['cache_time_site']==900){echo 'selected="selected"'; } ?> value="900">900</option>
                          </select>
    	                 </div>
                        <div class="step-box" id="info-box-space">
                          <p><span class="glyphicon glyphicon-flag"></span>&nbsp; If you don't see any cache files being created inside the /cache/ folder located in the /site/ folder; We suggest you turn it off or troubleshoot it by reading our post on our site in Tips & Tricks regarding caching.</p>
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