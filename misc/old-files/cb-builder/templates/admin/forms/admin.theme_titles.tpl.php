      <div class="admin-box-zones-code-top">
        <div class="panel-view-zones panel-default-view-zones">
          <div class="panel-heading-view-zones">
            <div class="view-zone-max-url">
              <span class="glyphicon glyphicon-th max-glyphicon-space"></span>&nbsp; <strong>Admin &raquo; Theme Titles</strong>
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
              <div><strong>Success!</strong> Your theme titles were updated.</div>
            </div>
          </div>
          <?php } ?>

    	   <!-- Start Theme Form
          ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
          <form method="post" id="edit-theme" class="form-horizontal" role="form">
          <input type="hidden" name="update" value="1" />
	   <input type='hidden' name='side_id' value='<?php echo $site_id; ?>' />
            <div class="admin-box-panel-wrapper" id="receive-funds-top-panel">
              <div class="panel panel-primary">
                <div class="panel-titles-heading-wrap">
                  <div class="panel-zone-header-icon">
                    <span class="panel-zone-header-addon"><span class="glyphicon glyphicon-edit"></span></span>
                  </div>
                  <div class="panel-sidebar-title">
                    <h5>Theme Details</h5> 
                  </div>
                </div>
                <div class="panel-body">

                  <!-- Start Theme Details
                  ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                  <div class="panel-zone-reset panel-default">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="enableTCT">Index - Display Top Content Title</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if display top content title."></span></span>
                          <select name="enable_top_content_title" id="enableTCT" class="form-control input-sm">
		              <option <?php if (isset($editdata['enable_top_content_title']) && $editdata['enable_top_content_title']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
		              <option <?php if (isset($editdata['enable_top_content_title']) && $editdata['enable_top_content_title']==0){echo 'selected="selected"'; } ?> value="0">No</option>
                          </select>
    	                 </div>
                      </div>
                      <?php if (!validate_mu_install()){ ?>
                      <div class="form-group">
                        <label for="enableMTC">Display Different Top Content Titles By Category</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if display different meta titles by category."></span></span>
                          <select name="enable_title_category" id="enableMTC" onchange="if (this.options[this.selectedIndex].value=='0'){show_one();} else if (this.options[this.selectedIndex].value=='1'){show_two();}" class="form-control input-sm">
		              <option <?php if (isset($editdata['enable_title_category']) && $editdata['enable_title_category']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		              <option <?php if (isset($editdata['enable_title_category']) && $editdata['enable_title_category']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                          </select>
    	                 </div>
                      </div>
                      <div id="title_by_category" style="display:none;">
                        <div class="form-group">
                          <label for="topContentTitle">Top Content Title - Home Page</label>
                          <div class="input-group" id="custom-group-addon">
    	                     <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		              <input type="text" name="top_content_title_top" class="form-control input-sm" id="topContentTitle" placeholder="Enter the top content title" value="<?php if (isset($editdata['top_content_title'])){ echo $editdata['top_content_title']; } ?>">
    	                   </div>
                        </div>
                        <div class="form-group">
                          <label for="manualCategory">Select Category</label>
                          <div class="input-group" id="custom-group-addon">
                            <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Select a category to display."></span></span>
                            <select name="text_orientation" id="manualCategory" class="form-control input-sm">
                              <?php if (!isset($editdata['text_orientation'])){$editdata['text_orientation']='';} get_cb_build_categories_dropdown('', '1', $site_id); ?>
                            </select>
                            <span class="input-group-btn">
                              <input onclick="display_title_by_cats();" id="show-test-button" class="btn btn-custom-blue adp-button" value="Display" />
                            </span>
                          </div>
                        </div>
                        <div class="form-group">
                          <label for="topContentTitleCat">Top Content Title - Category</label>
                          <div class="input-group" id="custom-group-addon">
    	                     <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		              <input type="text" name="top_title_category" class="form-control input-sm" id="topContentTitleCat" placeholder="Enter the top content title by category" value="<?php if (isset($editdata['top_title_category'])){ echo $editdata['top_title_category']; } ?>">
    	                   </div>
                        </div>
                        <div class="form-group">
                          <div class="step-box">
                            <p><span class="glyphicon glyphicon-arrow-right"></span>&nbsp; You have to enter one top content title for each category and the one for the home page.</p>
                          </div>
                        </div>
                      </div>
                      <?php } ?>
                      <div id="top_content">
                      <div class="form-group">
                        <label for="topContentTitle">Index - Top Content Title</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="top_content_title" class="form-control input-sm" id="topContentTitle" placeholder="Enter the top content title" value="<?php if (isset($editdata['top_content_title'])){ echo $editdata['top_content_title']; } ?>">
    	                 </div>
                        <div class="step-box" id="info-box-space">
                          <p><span class="glyphicon glyphicon-arrow-right"></span>&nbsp; To add the current category, simply add <dcode>:CATEGORY:</dcode> anywhere you want in the title, this script will replace it with the current category. This is a <dcode>h1</dcode> title, it is important to enter a title that reflects your targeted keywords.</p>
                        </div>
                      </div>
                    </div>
                  </div>
                  </div>
                  <div class="panel-zone-reset panel-default" id="panel-spacer">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="enableGTCT">Gallery - Display Top Content Title</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if display galleries top content title."></span></span>
                          <select name="enable_top_content_title_gals" id="enableGTCT" class="form-control input-sm">
		              <option <?php if (isset($editdata['enable_top_content_title_gals']) && $editdata['enable_top_content_title_gals']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
		              <option <?php if (isset($editdata['enable_top_content_title_gals']) && $editdata['enable_top_content_title_gals']==0){echo 'selected="selected"'; } ?> value="0">No</option>
                          </select>
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="topContentTitleGals">Gallery - Top Content Title</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="top_content_title_gals" class="form-control input-sm" id="topContentTitleGals" placeholder="Enter the gallery top content title" value="<?php if (isset($editdata['top_content_title_gals'])){ echo $editdata['top_content_title_gals']; } ?>">
    	                 </div>
                        <div class="step-box" id="info-box-space">
                          <p><span class="glyphicon glyphicon-arrow-right"></span>&nbsp; To add the current title, simply add <dcode>:TITLE:</dcode> anywhere you want in the title or you can only use <dcode>:TITLE:</dcode>. In case you are using auto-generated titles or custom titles you can also use <dcode>:MODEL:</dcode> anywhere you want in the title, it will be replaced by the model name.</p>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="panel-zone-reset panel-default" id="panel-spacer">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="enableTagsCT">Tags - Display Top Content Title</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if display tags title."></span></span>
                          <select name="enable_tags_title" id="enableTagsCT" class="form-control input-sm">
		              <option <?php if (isset($editdata['enable_tags_title']) && $editdata['enable_tags_title']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
		              <option <?php if (isset($editdata['enable_tags_title']) && $editdata['enable_tags_title']==0){echo 'selected="selected"'; } ?> value="0">No</option>
                          </select>
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="tagstopContentTitle">Tags - Top Content Title</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="top_content_title_tags" class="form-control input-sm" id="tagstopContentTitle" placeholder="Enter the tags top content title" value="<?php if (isset($editdata['top_content_title_tags'])){ echo $editdata['top_content_title_tags']; } ?>">
    	                 </div>
                      </div>
                    </div>
                  </div>
                  <div class="panel-zone-reset panel-default" id="panel-spacer">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="enableTagCT">Tag Pages - Display Top Content Title</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if display tag pages title."></span></span>
                          <select name="enable_tag_title" id="enableTagCT" class="form-control input-sm">
		              <option <?php if (isset($editdata['enable_tag_title']) && $editdata['enable_tag_title']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
		              <option <?php if (isset($editdata['enable_tag_title']) && $editdata['enable_tag_title']==0){echo 'selected="selected"'; } ?> value="0">No</option>
                          </select>
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="tagtopContentTitle">Tag Pages - Top Content Title</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="top_content_title_tag" class="form-control input-sm" id="tagtopContentTitle" placeholder="Enter the tag pages top content title" value="<?php if (isset($editdata['top_content_title_tag'])){ echo $editdata['top_content_title_tag']; } ?>">
    	                 </div>
                        <div class="step-box" id="info-box-space">
                          <p><span class="glyphicon glyphicon-arrow-right"></span>&nbsp; To add the current category, simply add <dcode>:TAG:</dcode> anywhere you want in the title, this script will replace it with the current tag.</p>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="panel-zone-reset panel-default" id="panel-spacer">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="enableCU">Contact Us - Enable</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if enable contact us."></span></span>
                          <select name="enable_contact_us" id="enableCU" class="form-control input-sm">
		              <option <?php if (isset($editdata['enable_contact_us']) && $editdata['enable_contact_us']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		              <option <?php if (isset($editdata['enable_contact_us']) && $editdata['enable_contact_us']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                          </select>
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="topContentTitleCU">Contact Us - Top Content Title</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="top_content_title_cu" class="form-control input-sm" id="topContentTitleCU" placeholder="Enter the contact us top content title" value="<?php if (isset($editdata['top_content_title_cu'])){ echo $editdata['top_content_title_cu']; } ?>">
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="topContentTitleMail">Contact Us - Email</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="contact_us_email" class="form-control input-sm" id="topContentTitleMail" placeholder="Enter the contact us email" value="<?php if (isset($editdata['contact_us_email'])){ echo $editdata['contact_us_email']; } ?>">
    	                 </div>
                      </div>
                    </div>
                  </div>
                  <div class="panel-zone-reset panel-default" id="panel-spacer">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="enableAU">About Us - Enable</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if enable about us."></span></span>
                          <select name="enable_about_us" id="enableAU" class="form-control input-sm">
		              <option <?php if (isset($editdata['enable_about_us']) && $editdata['enable_about_us']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		              <option <?php if (isset($editdata['enable_about_us']) && $editdata['enable_about_us']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                          </select>
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="topContentTitleAU">About Us - Top Content Title</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="top_content_title_au" class="form-control input-sm" id="topContentTitleAU" placeholder="Enter the about us top content title" value="<?php if (isset($editdata['top_content_title_au'])){ echo $editdata['top_content_title_au']; } ?>">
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

    		    <!-- Start Theme Button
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