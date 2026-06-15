      <div class="admin-box-zones-code-top">
        <div class="panel-view-zones panel-default-view-zones">
          <div class="panel-heading-view-zones">
            <div class="view-zone-max-url">
              <span class="glyphicon glyphicon-th"></span>&nbsp; <strong>Admin &raquo; MU Theme Text</strong>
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
                <li class="<?php if(!isset($_GET['main_updated']) && !isset($_GET['gallery_updated']) || isset($_GET['main_updated']) && $_GET['main_updated'] == '1') {echo 'active';} ?>"><a href="#directory" data-toggle="tab">Category Pages</a></li>
                <li class="<?php if(isset($_GET['gallery_updated']) && $_GET['gallery_updated'] == '1') {echo 'active';} ?>"><a href="#blogs" data-toggle="tab">Countries & Other Pages</a></li>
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
                        <label for="displayHT">Categories Page - Display Header Text</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if display header categories text."></span></span>
                          <select name="enable_header_categories_text" id="displayHT" class="form-control input-sm">
		              <option <?php if (isset($editdata['enable_header_categories_text']) && $editdata['enable_header_categories_text']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		              <option <?php if (isset($editdata['enable_header_categories_text']) && $editdata['enable_header_categories_text']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                          </select>
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="indexheaderText">Categories Page - Header Text</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
                          <textarea id="indexheaderText" name="header_categories_text" class="form-control input-sm" rows="9" placeholder="Enter the header categories text"><?php if (isset($editdata['header_categories_text'])){ echo $editdata['header_categories_text']; } ?></textarea>
    	                 </div>
                        <div class="step-box" id="info-box-space">
                          <p><span class="glyphicon glyphicon-arrow-right"></span>&nbsp; That text will go right above the thumbs. You can add <dcode>HTML code</dcode> in that box.</p>
                        </div>
                      </div>
                      <div class="form-group">
                        <label for="displayFT">Categories Page - Display Footer Text</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if display footer categories text."></span></span>
                          <select name="enable_footer_categories_text" id="displayFT" class="form-control input-sm">
		              <option <?php if (isset($editdata['enable_footer_categories_text']) && $editdata['enable_footer_categories_text']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		              <option <?php if (isset($editdata['enable_footer_categories_text']) && $editdata['enable_footer_categories_text']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                          </select>
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="indexfooterText">Categories Page - Footer Text</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
                          <textarea id="indexfooterText" name="footer_categories_text" class="form-control input-sm" rows="9" placeholder="Enter the footer categories text"><?php if (isset($editdata['footer_categories_text'])){ echo $editdata['footer_categories_text']; } ?></textarea>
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
                        <label for="displayFT">Category Pages - Display Footer Text</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if display footer category pages text."></span></span>
                          <select name="enable_footer_category_text" id="displayFT" class="form-control input-sm">
		              <option <?php if (isset($editdata['enable_footer_category_text']) && $editdata['enable_footer_category_text']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		              <option <?php if (isset($editdata['enable_footer_category_text']) && $editdata['enable_footer_category_text']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                          </select>
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="indexfooterText">Categories Pages - Footer Text</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
                          <textarea id="indexfooterText" name="footer_category_text" class="form-control input-sm" rows="9" placeholder="Enter the footer category pages text"><?php if (isset($editdata['footer_category_text'])){ echo $editdata['footer_category_text']; } ?></textarea>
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
                        <label for="displayHTT">Countries Page - Display Header Text</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if display header countries text."></span></span>
                          <select name="enable_header_countries_text" id="displayHTT" class="form-control input-sm">
		              <option <?php if (isset($editdata['enable_header_countries_text']) && $editdata['enable_header_countries_text']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		              <option <?php if (isset($editdata['enable_header_countries_text']) && $editdata['enable_header_countries_text']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                          </select>
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="tagsindexheaderText">Countries Page - Header Text</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
                          <textarea id="tagsindexheaderText" name="header_countries_text" class="form-control input-sm" rows="9" placeholder="Enter the header countries text"><?php if (isset($editdata['header_countries_text'])){ echo $editdata['header_countries_text']; } ?></textarea>
    	                 </div>
                        <div class="step-box" id="info-box-space">
                          <p><span class="glyphicon glyphicon-arrow-right"></span>&nbsp; You can add <dcode>HTML code</dcode> in that box.</p>
                        </div>
                      </div>
                      <div class="form-group">
                        <label for="displayGT">Countries Page - Display Footer Text</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if display footer countries text."></span></span>
                          <select name="enable_footer_countries_text" id="displayGT" class="form-control input-sm">
		              <option <?php if (isset($editdata['enable_footer_countries_text']) && $editdata['enable_footer_countries_text']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		              <option <?php if (isset($editdata['enable_footer_countries_text']) && $editdata['enable_footer_countries_text']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                          </select>
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="galleryText">Countries Page Footer Text</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
                          <textarea id="galleryText" name="footer_countries_text" class="form-control input-sm" rows="9" placeholder="Enter the footer countries text"><?php if (isset($editdata['footer_countries_text'])){ echo $editdata['footer_countries_text']; } ?></textarea>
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
                        <label for="displayHFT">Country Pages - Display Footer Text</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if display footer country text."></span></span>
                          <select name="enable_footer_country_text" id="displayHFT" class="form-control input-sm">
		              <option <?php if (isset($editdata['enable_footer_country_text']) && $editdata['enable_footer_country_text']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		              <option <?php if (isset($editdata['enable_footer_country_text']) && $editdata['enable_footer_country_text']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                          </select>
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="tagsindexfooterText">Country Pages - Footer Text</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
                          <textarea id="tagsindexfooterText" name="footer_country_text" class="form-control input-sm" rows="9" placeholder="Enter the footer country text"><?php if (isset($editdata['footer_country_text'])){ echo $editdata['footer_country_text']; } ?></textarea>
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
                        <label for="displayFTTa">Cam Sites Pages - Display Footer Text</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if display footer cam sites text."></span></span>
                          <select name="enable_footer_cam_sites_text" id="displayFTTa" class="form-control input-sm">
		              <option <?php if (isset($editdata['enable_footer_cam_sites_text']) && $editdata['enable_footer_cam_sites_text']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		              <option <?php if (isset($editdata['enable_footer_cam_sites_text']) && $editdata['enable_footer_cam_sites_text']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                          </select>
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="tagindexfooterText">Cam Sites Pages - Footer Text</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
                          <textarea id="tagindexfooterText" name="footer_cam_sites_text" class="form-control input-sm" rows="9" placeholder="Enter the footer cam sites text"><?php if (isset($editdata['footer_cam_sites_text'])){ echo $editdata['footer_cam_sites_text']; } ?></textarea>
    	                 </div>
                        <div class="step-box" id="info-box-space">
                          <p><span class="glyphicon glyphicon-arrow-right"></span>&nbsp; You can add <dcode>HTML code</dcode> in that box.</p>
                        </div>
                      </div>
                      <div class="form-group">
                        <label for="enableFTC">Display Different Footer Text By Category</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if display different footer text by category."></span></span>
                          <select name="enable_footer_text_category" id="enableFTC" onchange="if (this.options[this.selectedIndex].value=='0'){show_three();} else if (this.options[this.selectedIndex].value=='1'){show_four();}" class="form-control input-sm">
		              <option <?php if (isset($editdatas['enable_footer_text_category']) && $editdatas['enable_footer_text_category']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		              <option <?php if (isset($editdatas['enable_footer_text_category']) && $editdatas['enable_footer_text_category']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                          </select>
    	                 </div>
                      </div>
                      <div id="footer_by_category" style="display:none;">
                        <div class="form-group">
                          <label for="manualCategory">Select Category</label>
                          <div class="input-group" id="custom-group-addon">
                            <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Select a category to display."></span></span>
                            <select name="text_orientation_2" id="manualCategory" class="form-control input-sm">
                              <?php if (!isset($editdatas['text_orientation_2'])){$editdatas['text_orientation_2']='';} get_cb_build_categories_dropdown_mu_all(''); ?>
                            </select>
                            <span class="input-group-btn">
                              <input onclick="display_title_by_cats_2_mu();" id="show-test-button" class="btn btn-custom-blue adp-button" value="Display" />
                            </span>
                          </div>
                        </div>
                        <div class="form-group">
                          <label for="femaleHDT">Footer Text - Category</label>
                          <div class="input-group" id="custom-group-addon">
    	                     <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
                            <textarea id="femaleHDT" name="footer_text_category" class="form-control input-sm" rows="9" placeholder="Enter the footer text by category"><?php if (isset($editdatas['footer_text_category'])){ echo $editdatas['footer_text_category']; } ?></textarea>
    	                   </div>
                        </div>
                        <div class="form-group">
                          <div class="step-box">
                            <p><span class="glyphicon glyphicon-arrow-right"></span>&nbsp; You have to enter one footer text for each category.</p>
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