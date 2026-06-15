      <div class="admin-box-zones-code-top">
        <div class="panel-view-zones panel-default-view-zones">
          <div class="panel-heading-view-zones">
            <div class="view-zone-max-url">
              <span class="glyphicon glyphicon-th max-glyphicon-space"></span>&nbsp; <strong>Admin &raquo; Multisite Options</strong>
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

    	   <!-- Start License Form
          ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
          <form method="post" id="main-options" class="form-horizontal" role="form">
          <input type="hidden" name="update" value="1" />
            <div class="admin-box-panel-wrapper" id="receive-funds-top-panel">
              <div class="panel panel-primary">
                <div class="panel-titles-heading-wrap">
                  <div class="panel-zone-header-icon">
                    <span class="panel-zone-header-addon"><span class="glyphicon glyphicon-edit"></span></span>
                  </div>
                  <div class="panel-sidebar-title">
                    <h5>Multisite Options Details</h5> 
                  </div>
                </div>
                <div class="panel-body">

                  <!-- Start License
                  ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                  <div class="panel-zone-reset panel-default">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="tagPage">Remove Chaturbate from Multi Cron</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if remove chaturbate from multi cron."></span></span>
                          <select name="no_cb_cron" id="tagPage" class="form-control input-sm">
		              <option <?php if (isset($editdata['no_cb_cron']) && $editdata['no_cb_cron']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		              <option <?php if (isset($editdata['no_cb_cron']) && $editdata['no_cb_cron']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                          </select>
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="tagPages">Hide Site Name Overlay</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if hide site overlay on index."></span></span>
                          <select name="hide_overlay" id="tagPages" class="form-control input-sm">
		              <option <?php if (isset($editdata['hide_overlay']) && $editdata['hide_overlay']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		              <option <?php if (isset($editdata['hide_overlay']) && $editdata['hide_overlay']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                          </select>
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="tagPagez">Multi URL Type</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose multi URL type."></span></span>
                          <select name="use_id" id="tagPagez" class="form-control input-sm">
		              <option <?php if (isset($editdata['use_id']) && $editdata['use_id']==0){echo 'selected="selected"'; } ?> value="0">Use Site Name</option>
		              <option <?php if (isset($editdata['use_id']) && $editdata['use_id']==1){echo 'selected="selected"'; } ?> value="1">Use Site ID</option>
                          </select>
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="tagPagez3">Gallery Button Text</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Enter the gallery button text"></span></span>
  		            <input type="text" name="gal_button_text" id="tagPagez3" class="form-control input-sm" placeholder="Enter the gallery button text" value="<?php if (isset($editdatas['gal_button_text'])){ echo $editdatas['gal_button_text']; } ?>">
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="tagPagez2">Display Country Snippet on Index</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if display country snippet on index."></span></span>
                          <select name="display_country_snippet" onchange="if (this.options[this.selectedIndex].value=='1'){show_one();} else {show_two();}" id="tagPagez2" class="form-control input-sm">
		              <option <?php if (isset($editdata['display_country_snippet']) && $editdata['display_country_snippet']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		              <option <?php if (isset($editdata['display_country_snippet']) && $editdata['display_country_snippet']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                          </select>
    	                 </div>
                      </div>
                      <div id="div_country" style="display:none;">
                        <div class="form-group">
                          <label for="displayAjax">Display with Ajax</label>
                          <div class="input-group" id="custom-group-addon">
    	                     <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if display by ajax."></span></span>
                            <select name="display_by_ajax" id="displayAjax" class="form-control input-sm">
		                <option <?php if (isset($editdata['display_by_ajax']) && $editdata['display_by_ajax']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		                <option <?php if (isset($editdata['display_by_ajax']) && $editdata['display_by_ajax']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                            </select>
    	                   </div>
                          <div class="step-box" id="info-box-space">
                            <p><span class="glyphicon glyphicon-arrow-right"></span>&nbsp; You will need to set up this feature to yes if you wish to use the cache feature for the index..</p>
                          </div>
                        </div>
                        <div class="form-group">
                          <label for="numberOfThumbsGals">Max. Number of Thumbs</label>
                          <div class="input-group" id="custom-group-addon">
    	                     <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose how many thumbs to display in the country snippet."></span></span>
                            <select name="snippet_number_thumbs" id="numberOfThumbsGals" class="form-control input-sm">
		                <option <?php if (isset($editdata['snippet_number_thumbs']) && $editdata['snippet_number_thumbs']==4){echo 'selected="selected"'; } ?> value="4">4</option>
		                <option <?php if (isset($editdata['snippet_number_thumbs']) && $editdata['snippet_number_thumbs']==6){echo 'selected="selected"'; } ?> value="6">6</option>
		                <option <?php if (isset($editdata['snippet_number_thumbs']) && $editdata['snippet_number_thumbs']==8){echo 'selected="selected"'; } ?> value="8">8</option>
		                <option <?php if (isset($editdata['snippet_number_thumbs']) && $editdata['snippet_number_thumbs']==10){echo 'selected="selected"'; } ?> value="10">10</option>
		                <option <?php if (isset($editdata['snippet_number_thumbs']) && $editdata['snippet_number_thumbs']==12){echo 'selected="selected"'; } ?> value="12">12</option>
		                <option <?php if (isset($editdata['snippet_number_thumbs']) && $editdata['snippet_number_thumbs']==16){echo 'selected="selected"'; } ?> value="16">16</option>
		                <option <?php if (isset($editdata['snippet_number_thumbs']) && $editdata['snippet_number_thumbs']==20){echo 'selected="selected"'; } ?> value="20">20</option>
                            </select>
    	                   </div>
                        </div>
                        <div class="form-group">
                          <label for="tTitle">Top Title</label>
                          <div class="input-group" id="custom-group-addon">
    	                     <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Enter the top title"></span></span>
  		              <input type="text" name="snippet_title_top" id="tTitle" class="form-control input-sm" placeholder="Enter the top title" value="<?php if (isset($editdata['snippet_title_top'])){ echo $editdata['snippet_title_top']; } ?>">
    	                   </div>
                        </div>
                        <div class="form-group">
                          <label for="bTitle">Bottom Title</label>
                          <div class="input-group" id="custom-group-addon">
    	                     <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Enter the bottom title"></span></span>
  		              <input type="text" name="snippet_title_bottom" id="bTitle" class="form-control input-sm" placeholder="Enter the bottom title" value="<?php if (isset($editdata['snippet_title_bottom'])){ echo $editdata['snippet_title_bottom']; } ?>">
    	                   </div>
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

    		    <!-- Start License Button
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