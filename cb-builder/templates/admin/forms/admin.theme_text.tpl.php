      <div class="admin-box-zones-code-top">
        <div class="panel-view-zones panel-default-view-zones">
          <div class="panel-heading-view-zones">
            <div class="view-zone-max-url">
              <span class="glyphicon glyphicon-th"></span>&nbsp; <strong>Admin &raquo; Theme Text</strong>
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
            <div class="navigation-box-blacklist">
              <ul class="nav nav-tabs">
                <li class="<?php if(!isset($_GET['main_updated']) && !isset($_GET['gallery_updated']) || isset($_GET['main_updated']) && $_GET['main_updated'] == '1') {echo 'active';} ?>"><a href="#directory" data-toggle="tab">Index Page</a></li>
                <li class="<?php if(isset($_GET['gallery_updated']) && $_GET['gallery_updated'] == '1') {echo 'active';} ?>"><a href="#blogs" data-toggle="tab">Gallery & Other Pages</a></li>
              </ul>
              <div class="tab-content">
                <div class="tab-pane <?php if(!isset($_GET['main_updated']) && !isset($_GET['gallery_updated']) || isset($_GET['main_updated']) && $_GET['main_updated'] == '1') {echo 'active';} ?>" id="directory">
                  <div class="admin-box-blacklist">
                    <?php if (!isset($errormessage) && isset($_GET['main_updated']) && $_GET['main_updated'] == '1'){?>
                    <div id="alert-box" class="alert-custom alert-success fade in" role="alert">
                      <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                      <div id="error-list-box">
                        <strong>Success!</strong> Your theme text were updated..</ br>
                      </div>
                    </div>
                    <?php } ?>

   	   <!-- Start Theme Form
          ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
          <form method="post" id="edit-theme-1" class="form-horizontal" role="form">
          <input type="hidden" name="update_index" value="1" />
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
                        <label for="displayHT">Index - Display Header Text</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if display header text."></span></span>
                          <select name="display_header_text" id="displayHT" class="form-control input-sm">
		              <option <?php if (isset($editdata['display_header_text']) && $editdata['display_header_text']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		              <option <?php if (isset($editdata['display_header_text']) && $editdata['display_header_text']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                          </select>
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="indexheaderText">Index - Header Text</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
                          <textarea id="indexheaderText" name="index_header_text" class="form-control input-sm" rows="9" placeholder="Enter the index header text"><?php if (isset($editdata['index_header_text'])){ echo $editdata['index_header_text']; } ?></textarea>
    	                 </div>
                        <div class="step-box" id="info-box-space">
                          <p><span class="glyphicon glyphicon-arrow-right"></span>&nbsp; That text will go right above the thumbs. You can add <dcode>HTML code</dcode> in that box.</p>
                        </div>
                      </div>
                      <?php if (!validate_mu_install()){ ?>
                      <div class="form-group">
                        <label for="enableHTC">Display Different Header Text By Category</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if display different header text by category."></span></span>
                          <select name="enable_header_text_category" id="enableHTC" onchange="if (this.options[this.selectedIndex].value=='0'){show_one();} else if (this.options[this.selectedIndex].value=='1'){show_two();}" class="form-control input-sm">
		              <option <?php if (isset($editdata['enable_header_text_category']) && $editdata['enable_header_text_category']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		              <option <?php if (isset($editdata['enable_header_text_category']) && $editdata['enable_header_text_category']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                          </select>
    	                 </div>
                      </div>
                      <div id="header_by_category" style="display:none;">
                        <div class="form-group">
                          <label for="manualCategory">Select Category</label>
                          <div class="input-group" id="custom-group-addon">
                            <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Select a category to display."></span></span>
                            <select name="text_orientation_1" id="manualCategory" class="form-control input-sm">
                              <?php if (!isset($editdata['text_orientation_1'])){$editdata['text_orientation_1']='';} get_cb_build_categories_dropdown('', '1', $site_id); ?>
                            </select>
                            <span class="input-group-btn">
                              <input onclick="display_title_by_cats_1();" id="show-test-button" class="btn btn-custom-blue adp-button" value="Display" />
                            </span>
                          </div>
                        </div>
                        <div class="form-group">
                          <label for="femaleHDT">Header Text - Category</label>
                          <div class="input-group" id="custom-group-addon">
    	                     <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
                            <textarea id="femaleHDT" name="header_text_category" class="form-control input-sm" rows="9" placeholder="Enter the header text by category"><?php if (isset($editdata['header_text_category'])){ echo $editdata['header_text_category']; } ?></textarea>
    	                   </div>
                        </div>
                        <div class="form-group">
                          <div class="step-box">
                            <p><span class="glyphicon glyphicon-arrow-right"></span>&nbsp; You have to enter one header text for each category.</p>
                          </div>
                        </div>
                      </div>
                      <?php } ?>
                      <div class="form-group">
                        <label for="displayFT">Index - Display Footer Text</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if display footer text."></span></span>
                          <select name="display_footer_text" id="displayFT" class="form-control input-sm">
		              <option <?php if (isset($editdata['display_footer_text']) && $editdata['display_footer_text']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		              <option <?php if (isset($editdata['display_footer_text']) && $editdata['display_footer_text']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                          </select>
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="indexfooterText">Index - Footer Text</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
                          <textarea id="indexfooterText" name="index_footer_text" class="form-control input-sm" rows="9" placeholder="Enter the index footer text"><?php if (isset($editdata['index_footer_text'])){ echo $editdata['index_footer_text']; } ?></textarea>
    	                 </div>
                        <div class="step-box" id="info-box-space">
                          <p><span class="glyphicon glyphicon-arrow-right"></span>&nbsp; You can add <dcode>HTML code</dcode> in that box.</p>
                        </div>
                      </div>
                      <?php if (!validate_mu_install()){ ?>
                      <div class="form-group">
                        <label for="enableFTC">Display Different Footer Text By Category</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if display different footer text by category."></span></span>
                          <select name="enable_footer_text_category" id="enableFTC" onchange="if (this.options[this.selectedIndex].value=='0'){show_three();} else if (this.options[this.selectedIndex].value=='1'){show_four();}" class="form-control input-sm">
		              <option <?php if (isset($editdata['enable_footer_text_category']) && $editdata['enable_footer_text_category']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		              <option <?php if (isset($editdata['enable_footer_text_category']) && $editdata['enable_footer_text_category']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                          </select>
    	                 </div>
                      </div>
                      <div id="footer_by_category" style="display:none;">
                        <div class="form-group">
                          <label for="manualCategory">Select Category</label>
                          <div class="input-group" id="custom-group-addon">
                            <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Select a category to display."></span></span>
                            <select name="text_orientation_2" id="manualCategory" class="form-control input-sm">
                              <?php if (!isset($editdata['text_orientation_2'])){$editdata['text_orientation_2']='';} get_cb_build_categories_dropdown('', '1', $site_id); ?>
                            </select>
                            <span class="input-group-btn">
                              <input onclick="display_title_by_cats_2();" id="show-test-button" class="btn btn-custom-blue adp-button" value="Display" />
                            </span>
                          </div>
                        </div>
                        <div class="form-group">
                          <label for="femaleHDT">Footer Text - Category</label>
                          <div class="input-group" id="custom-group-addon">
    	                     <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
                            <textarea id="femaleHDT" name="footer_text_category" class="form-control input-sm" rows="9" placeholder="Enter the footer text by category"><?php if (isset($editdata['footer_text_category'])){ echo $editdata['footer_text_category']; } ?></textarea>
    	                   </div>
                        </div>
                        <div class="form-group">
                          <div class="step-box">
                            <p><span class="glyphicon glyphicon-arrow-right"></span>&nbsp; You have to enter one footer text for each category.</p>
                          </div>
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
                <div class="tab-pane <?php if(isset($_GET['gallery_updated']) && $_GET['gallery_updated'] == '1') {echo 'active';} ?>" id="blogs">
                  <div class="admin-box-blacklist">
                    <?php if (!isset($errormessage) && isset($_GET['gallery_updated']) && $_GET['gallery_updated'] == '1'){?>
                    <div id="alert-box" class="alert-custom alert-success fade in" role="alert">
                      <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                      <div id="error-list-box">
                        <strong>Success!</strong> Your theme text were updated.</ br>
                      </div>
                    </div>
                    <?php } ?>

   	   <!-- Start Theme Form
          ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
          <form method="post" id="edit-theme-2" class="form-horizontal" role="form">
          <input type="hidden" name="update_other" value="1" />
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
                        <label for="displayGT">Gallery - Display Footer Text</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if display gallery text."></span></span>
                          <select name="display_gallery_text" id="displayGT" class="form-control input-sm">
		              <option <?php if (isset($editdata['display_gallery_text']) && $editdata['display_gallery_text']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		              <option <?php if (isset($editdata['display_gallery_text']) && $editdata['display_gallery_text']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                          </select>
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="galleryText">Gallery Footer Text</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
                          <textarea id="galleryText" name="gallery_text" class="form-control input-sm" rows="9" placeholder="Enter the gallery footer text"><?php if (isset($editdata['gallery_text'])){ echo $editdata['gallery_text']; } ?></textarea>
    	                 </div>
                        <div class="step-box" id="info-box-space">
                          <p><span class="glyphicon glyphicon-arrow-right"></span>&nbsp; You can add <dcode>HTML code</dcode> in that box.</p>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="panel-zone-reset panel-default" id="panel-spacer">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="displayHTT">Tags - Display Header Text</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if display tags header text."></span></span>
                          <select name="display_header_text_tags" id="displayHTT" class="form-control input-sm">
		              <option <?php if (isset($editdata['display_header_text_tags']) && $editdata['display_header_text_tags']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		              <option <?php if (isset($editdata['display_header_text_tags']) && $editdata['display_header_text_tags']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                          </select>
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="tagsindexheaderText">Tags - Header Text</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
                          <textarea id="tagsindexheaderText" name="tags_header_text" class="form-control input-sm" rows="9" placeholder="Enter the tags header text"><?php if (isset($editdata['tags_header_text'])){ echo $editdata['tags_header_text']; } ?></textarea>
    	                 </div>
                        <div class="step-box" id="info-box-space">
                          <p><span class="glyphicon glyphicon-arrow-right"></span>&nbsp; You can add <dcode>HTML code</dcode> in that box.</p>
                        </div>
                      </div>
                      <div class="form-group">
                        <label for="displayHFT">Tags - Display Footer Text</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if display tags footer text."></span></span>
                          <select name="display_footer_text_tags" id="displayHFT" class="form-control input-sm">
		              <option <?php if (isset($editdata['display_footer_text_tags']) && $editdata['display_footer_text_tags']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		              <option <?php if (isset($editdata['display_footer_text_tags']) && $editdata['display_footer_text_tags']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                          </select>
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="tagsindexfooterText">Tags - Footer Text</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
                          <textarea id="tagsindexfooterText" name="tags_footer_text" class="form-control input-sm" rows="9" placeholder="Enter the tags footer text"><?php if (isset($editdata['tags_footer_text'])){ echo $editdata['tags_footer_text']; } ?></textarea>
    	                 </div>
                        <div class="step-box" id="info-box-space">
                          <p><span class="glyphicon glyphicon-arrow-right"></span>&nbsp; You can add <dcode>HTML code</dcode> in that box.</p>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="panel-zone-reset panel-default" id="panel-spacer">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="displayHTTa">Tag Pages - Display Header Text</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if display tag pages header text."></span></span>
                          <select name="display_header_text_tag" id="displayHTTa" class="form-control input-sm">
		              <option <?php if (isset($editdata['display_header_text_tag']) && $editdata['display_header_text_tag']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		              <option <?php if (isset($editdata['display_header_text_tag']) && $editdata['display_header_text_tag']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                          </select>
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="tagindexheaderText">Tag Pages - Header Text</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
                          <textarea id="tagindexheaderText" name="tag_header_text" class="form-control input-sm" rows="9" placeholder="Enter the tag pages header text"><?php if (isset($editdata['tag_header_text'])){ echo $editdata['tag_header_text']; } ?></textarea>
    	                 </div>
                        <div class="step-box" id="info-box-space">
                          <p><span class="glyphicon glyphicon-arrow-right"></span>&nbsp; You can add <dcode>HTML code</dcode> in that box.</p>
                        </div>
                      </div>
                      <div class="form-group">
                        <label for="displayFTTa">Tag Pages - Display Footer Text</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if display tag pages footer text."></span></span>
                          <select name="display_footer_text_tag" id="displayFTTa" class="form-control input-sm">
		              <option <?php if (isset($editdata['display_footer_text_tag']) && $editdata['display_footer_text_tag']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		              <option <?php if (isset($editdata['display_footer_text_tag']) && $editdata['display_footer_text_tag']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                          </select>
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="tagindexfooterText">Tag Pages - Footer Text</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
                          <textarea id="tagindexfooterText" name="tag_footer_text" class="form-control input-sm" rows="9" placeholder="Enter the tag pages footer text"><?php if (isset($editdata['tag_footer_text'])){ echo $editdata['tag_footer_text']; } ?></textarea>
    	                 </div>
                        <div class="step-box" id="info-box-space">
                          <p><span class="glyphicon glyphicon-arrow-right"></span>&nbsp; You can add <dcode>HTML code</dcode> in that box.</p>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="panel-zone-reset panel-default" id="panel-spacer">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="CUText">Contact Us - Text</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
                          <textarea id="CUText" name="contact_us_text" class="form-control input-sm" rows="9" placeholder="Enter the contact us text"><?php if (isset($editdata['contact_us_text'])){ echo $editdata['contact_us_text']; } ?></textarea>
    	                 </div>
                        <div class="step-box" id="info-box-space">
                          <p><span class="glyphicon glyphicon-arrow-right"></span>&nbsp; You can add <dcode>HTML code</dcode> in that box.</p>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="panel-zone-reset panel-default" id="panel-spacer">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="AUText">About Us - Text</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
                          <textarea id="AUText" name="about_us_text" class="form-control input-sm" rows="9" placeholder="Enter the about us text"><?php if (isset($editdata['about_us_text'])){ echo $editdata['about_us_text']; } ?></textarea>
    	                 </div>
                        <div class="step-box" id="info-box-space">
                          <p><span class="glyphicon glyphicon-arrow-right"></span>&nbsp; You can add <dcode>HTML code</dcode> in that box.</p>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="panel-zone-reset panel-default" id="panel-spacer">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="footerWarningText">Footer Warning Text</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
                          <textarea id="footerWarningText" name="footer_warning_text" class="form-control input-sm" rows="9" placeholder="Enter the footer warning text"><?php if (isset($editdata['footer_warning_text'])){ echo $editdata['footer_warning_text']; } ?></textarea>
    	                 </div>
                        <div class="step-box" id="info-box-space">
                          <p><span class="glyphicon glyphicon-arrow-right"></span>&nbsp; You can add <dcode>HTML code</dcode> in that box.</p>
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
            </div>
          </div>
        </div>
      </div>