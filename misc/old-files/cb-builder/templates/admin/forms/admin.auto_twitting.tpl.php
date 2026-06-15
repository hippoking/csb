      <div class="admin-box-zones-code-top">
        <div class="panel-view-zones panel-default-view-zones">
          <div class="panel-heading-view-zones">
            <div class="view-zone-max-url">
              <span class="glyphicon glyphicon-th max-glyphicon-space"></span>&nbsp; <strong>Admin &raquo; Twitter &raquo; Auto-Twitting</strong>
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
            <?php if (!isset($errormessage) && isset($_GET['updated']) && $_GET['updated'] == '1'){?>
            <div id="alert-box" class="alert-custom alert-success fade in" role="alert">
              <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
              <div id="error-list-box">
                <strong>Success!</strong> Your settings were successfully updated.</ br>
              </div>
            </div>
            <?php } ?>

    	     <!-- Start Settings Form
            ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
            <form method="post" id="main-settings" class="form-horizontal" role="form">
            <input type="hidden" name="update" value="1" />
              <div class="admin-box-panel-wrapper" id="create-campaigns-panel">
                <div class="panel panel-primary">
                  <div class="panel-titles-heading-wrap">
                    <div class="panel-zone-header-icon">
                      <span class="panel-zone-header-addon"><span class="glyphicon glyphicon-edit"></span></span>
                    </div>
                    <div class="panel-sidebar-title">
                      <h5>Settings</h5> 
                    </div>
                  </div>
                  <div class="panel-body">

                    <!-- Start Settings Details
                    ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                      <div class="panel-zone-reset panel-default">
                        <div class="panel-zone-reset-body">
                          <div class="form-group">
                            <label for="enableAutoTwitting">Enable Auto-Twitting</label>
                            <div class="input-group" id="custom-group-addon">
    	                       <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you want to enable the Auto-Twitting feature."></span></span>
                              <select name="enable_auto_twitting" id="enableAutoTwitting" class="form-control input-sm">
		                  <option value=''>- Choose if Enable -</option>
		                  <option <?php if (isset($editdata['enable_auto_twitting']) && $editdata['enable_auto_twitting']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
		                  <option <?php if (isset($editdata['enable_auto_twitting']) && $editdata['enable_auto_twitting']==0){echo 'selected="selected"'; } ?> value="0">No</option>
                              </select>
    	                     </div>
                          </div>
                          <div class="form-group">
                            <label for="addModelName">Add Model Name</label>
                            <div class="input-group" id="custom-group-addon">
    	                       <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you want to add the name models inside a tweet message."></span></span>
                              <select name="add_model_name" onchange="if (this.options[this.selectedIndex].value=='1'){show_one();} else {show_two();}" id="addModelName" class="form-control input-sm">
		                  <option value=''>- Choose if Add Name -</option>
		                  <option <?php if (isset($editdata['add_model_name']) && $editdata['add_model_name']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
		                  <option <?php if (isset($editdata['add_model_name']) && $editdata['add_model_name']==0){echo 'selected="selected"'; } ?> value="0">No</option>
                              </select>
    	                     </div>
                            <div class="step-box" id="info-box-space">
                              <p>Choose if you want to add the model's name inside your tweet messages when they are automatically created and posted.</p>
                            </div>
                          </div>
                          <div id="div_name_ratio" style="display:none;">
                            <div class="form-group">
                              <label for="modelNameRatio">Add Name Ratio</label>
                              <div class="input-group" id="custom-group-addon">
    	                         <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Select the add name ratio."></span></span>
                                <select name="model_name_ratio" id="modelNameRatio" class="form-control input-sm">
		                    <option value=''>- Select Add Name Ratio -</option>
		                    <option <?php if (isset($editdata['model_name_ratio']) && $editdata['model_name_ratio']=='1'){echo 'selected="selected"'; } ?> value="1">Every time</option>
		                    <option <?php if (isset($editdata['model_name_ratio']) && $editdata['model_name_ratio']=='2'){echo 'selected="selected"'; } ?> value="2">Once every 2 times</option>
		                    <option <?php if (isset($editdata['model_name_ratio']) && $editdata['model_name_ratio']=='3'){echo 'selected="selected"'; } ?> value="3">Once every 3 times</option>
		                    <option <?php if (isset($editdata['model_name_ratio']) && $editdata['model_name_ratio']=='4'){echo 'selected="selected"'; } ?> value="4">Once every 4 times</option>
		                    <option <?php if (isset($editdata['model_name_ratio']) && $editdata['model_name_ratio']=='5'){echo 'selected="selected"'; } ?> value="5">Once every 5 times</option>
		                    <option <?php if (isset($editdata['model_name_ratio']) && $editdata['model_name_ratio']=='6'){echo 'selected="selected"'; } ?> value="6">Once every 6 times</option>
		                    <option <?php if (isset($editdata['model_name_ratio']) && $editdata['model_name_ratio']=='7'){echo 'selected="selected"'; } ?> value="7">Once every 7 times</option>
		                    <option <?php if (isset($editdata['model_name_ratio']) && $editdata['model_name_ratio']=='8'){echo 'selected="selected"'; } ?> value="8">Once every 8 times</option>
		                    <option <?php if (isset($editdata['model_name_ratio']) && $editdata['model_name_ratio']=='9'){echo 'selected="selected"'; } ?> value="9">Once every 9 times</option>
		                    <option <?php if (isset($editdata['model_name_ratio']) && $editdata['model_name_ratio']=='10'){echo 'selected="selected"'; } ?> value="10">Once every 10 times</option>
                                </select>
    	                       </div>
                              <div class="step-box" id="info-box-space">
                                <p>Select which ratio you want this script to use to add the model's name inside your tweet messages, ie: Every time, Every 2 tweets ...</p>
                              </div>
                            </div>
                          </div>
                          <div class="form-group">
                            <label for="hashtagRatio">Add Hashtag Ratio</label>
                            <div class="input-group" id="custom-group-addon">
    	                       <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Select the hashtag ratio."></span></span>
                              <select name="hashtag_ratio" id="hashtagRatio" class="form-control input-sm">
		                  <option value=''>- Select Add Hashtag Ratio -</option>
		                  <option <?php if (isset($editdata['hashtag_ratio']) && $editdata['hashtag_ratio']=='0'){echo 'selected="selected"'; } ?> value="0">Never</option>
		                  <option <?php if (isset($editdata['hashtag_ratio']) && $editdata['hashtag_ratio']=='1'){echo 'selected="selected"'; } ?> value="1">Every time</option>
		                  <option <?php if (isset($editdata['hashtag_ratio']) && $editdata['hashtag_ratio']=='2'){echo 'selected="selected"'; } ?> value="2">Once every 2 times</option>
		                  <option <?php if (isset($editdata['hashtag_ratio']) && $editdata['hashtag_ratio']=='3'){echo 'selected="selected"'; } ?> value="3">Once every 3 times</option>
		                  <option <?php if (isset($editdata['hashtag_ratio']) && $editdata['hashtag_ratio']=='4'){echo 'selected="selected"'; } ?> value="4">Once every 4 times</option>
		                  <option <?php if (isset($editdata['hashtag_ratio']) && $editdata['hashtag_ratio']=='5'){echo 'selected="selected"'; } ?> value="5">Once every 5 times</option>
		                  <option <?php if (isset($editdata['hashtag_ratio']) && $editdata['hashtag_ratio']=='6'){echo 'selected="selected"'; } ?> value="6">Once every 6 times</option>
		                  <option <?php if (isset($editdata['hashtag_ratio']) && $editdata['hashtag_ratio']=='7'){echo 'selected="selected"'; } ?> value="7">Once every 7 times</option>
		                  <option <?php if (isset($editdata['hashtag_ratio']) && $editdata['hashtag_ratio']=='8'){echo 'selected="selected"'; } ?> value="8">Once every 8 times</option>
		                  <option <?php if (isset($editdata['hashtag_ratio']) && $editdata['hashtag_ratio']=='9'){echo 'selected="selected"'; } ?> value="9">Once every 9 times</option>
		                  <option <?php if (isset($editdata['hashtag_ratio']) && $editdata['hashtag_ratio']=='10'){echo 'selected="selected"'; } ?> value="10">Once every 10 times</option>
                              </select>
    	                     </div>
                            <div class="step-box" id="info-box-space">
                              <p>Select which ratio you want this script to use to add hashtags inside your tweet messages, ie: Never, Every time, Every 2 tweets ...</p>
                            </div>
                          </div>
                          <div class="form-group">
                            <label for="linkRatio">Add Link Ratio</label>
                            <div class="input-group" id="custom-group-addon">
    	                       <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Select the link ratio."></span></span>
                              <select name="link_ratio" id="linkRatio" class="form-control input-sm">
		                  <option value=''>- Select Add Link Ratio -</option>
		                  <option <?php if (isset($editdata['link_ratio']) && $editdata['link_ratio']=='0'){echo 'selected="selected"'; } ?> value="0">Never</option>
		                  <option <?php if (isset($editdata['link_ratio']) && $editdata['link_ratio']=='1'){echo 'selected="selected"'; } ?> value="1">Every time</option>
		                  <option <?php if (isset($editdata['link_ratio']) && $editdata['link_ratio']=='2'){echo 'selected="selected"'; } ?> value="2">Once every 2 times</option>
		                  <option <?php if (isset($editdata['link_ratio']) && $editdata['link_ratio']=='3'){echo 'selected="selected"'; } ?> value="3">Once every 3 times</option>
		                  <option <?php if (isset($editdata['link_ratio']) && $editdata['link_ratio']=='4'){echo 'selected="selected"'; } ?> value="4">Once every 4 times</option>
		                  <option <?php if (isset($editdata['link_ratio']) && $editdata['link_ratio']=='5'){echo 'selected="selected"'; } ?> value="5">Once every 5 times</option>
		                  <option <?php if (isset($editdata['link_ratio']) && $editdata['link_ratio']=='6'){echo 'selected="selected"'; } ?> value="6">Once every 6 times</option>
		                  <option <?php if (isset($editdata['link_ratio']) && $editdata['link_ratio']=='7'){echo 'selected="selected"'; } ?> value="7">Once every 7 times</option>
		                  <option <?php if (isset($editdata['link_ratio']) && $editdata['link_ratio']=='8'){echo 'selected="selected"'; } ?> value="8">Once every 8 times</option>
		                  <option <?php if (isset($editdata['link_ratio']) && $editdata['link_ratio']=='9'){echo 'selected="selected"'; } ?> value="9">Once every 9 times</option>
		                  <option <?php if (isset($editdata['link_ratio']) && $editdata['link_ratio']=='10'){echo 'selected="selected"'; } ?> value="10">Once every 10 times</option>
                              </select>
    	                     </div>
                            <div class="step-box" id="info-box-space">
                              <p>Select which ratio you want this script to use to add a model's private room url inside your tweet messages, ie: Never, Every time, Every 2 tweets ...</p>
                            </div>
                          </div>
                          <div class="form-group">
                            <label for="contentRatio">Add Filler Content Ratio</label>
                            <div class="input-group" id="custom-group-addon">
    	                       <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Select the filler content ratio."></span></span>
                              <select name="content_ratio" id="contentRatio" class="form-control input-sm">
		                  <option value=''>- Select Add Filler Content Ratio -</option>
		                  <option <?php if (isset($editdata['content_ratio']) && $editdata['content_ratio']=='0'){echo 'selected="selected"'; } ?> value="0">Never</option>
		                  <option <?php if (isset($editdata['content_ratio']) && $editdata['content_ratio']=='1'){echo 'selected="selected"'; } ?> value="1">Every time</option>
		                  <option <?php if (isset($editdata['content_ratio']) && $editdata['content_ratio']=='2'){echo 'selected="selected"'; } ?> value="2">Once every 2 times</option>
		                  <option <?php if (isset($editdata['content_ratio']) && $editdata['content_ratio']=='3'){echo 'selected="selected"'; } ?> value="3">Once every 3 times</option>
		                  <option <?php if (isset($editdata['content_ratio']) && $editdata['content_ratio']=='4'){echo 'selected="selected"'; } ?> value="4">Once every 4 times</option>
		                  <option <?php if (isset($editdata['content_ratio']) && $editdata['content_ratio']=='5'){echo 'selected="selected"'; } ?> value="5">Once every 5 times</option>
		                  <option <?php if (isset($editdata['content_ratio']) && $editdata['content_ratio']=='6'){echo 'selected="selected"'; } ?> value="6">Once every 6 times</option>
		                  <option <?php if (isset($editdata['content_ratio']) && $editdata['content_ratio']=='7'){echo 'selected="selected"'; } ?> value="7">Once every 7 times</option>
		                  <option <?php if (isset($editdata['content_ratio']) && $editdata['content_ratio']=='8'){echo 'selected="selected"'; } ?> value="8">Once every 8 times</option>
		                  <option <?php if (isset($editdata['content_ratio']) && $editdata['content_ratio']=='9'){echo 'selected="selected"'; } ?> value="9">Once every 9 times</option>
		                  <option <?php if (isset($editdata['content_ratio']) && $editdata['content_ratio']=='10'){echo 'selected="selected"'; } ?> value="10">Once every 10 times</option>
                              </select>
    	                     </div>
                            <div class="step-box" id="info-box-space">
                              <p>Select which ratio you want this script to use to add filler content inside your tweet messages, ie: Never, Every time, Every 2 tweets ...</p>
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

    		        <!-- Start Save Setings Button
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