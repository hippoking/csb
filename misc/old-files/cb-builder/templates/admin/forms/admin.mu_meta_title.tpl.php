      <div class="admin-box-zones-code-top">
        <div class="panel-view-zones panel-default-view-zones">
          <div class="panel-heading-view-zones">
            <div class="view-zone-max-url">
              <span class="glyphicon glyphicon-th max-glyphicon-space"></span>&nbsp; <strong>Admin &raquo; MU Meta Title</strong>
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
                    <h5>Meta Title Details</h5> 
                  </div>
                </div>
                <div class="panel-body">

                  <!-- Start Theme Details
                  ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                  <div class="panel-zone-reset panel-default">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="tagstitle">Categories Page</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="categories_meta_title" class="form-control input-sm" id="tagstitle" placeholder="Enter the categories page title" value="<?php if (isset($editdata['categories_meta_title'])){ echo $editdata['categories_meta_title']; } ?>">
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="galstitleSyntax">Category Pages - Meta Title Syntax</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="category_title_syntax" class="form-control input-sm" id="galstitleSyntax" placeholder="Enter the category pages title syntax" value="<?php if (isset($editdata['category_title_syntax'])){ echo $editdata['category_title_syntax']; } ?>">
    	                 </div>
                      </div>
                    </div>
                  </div>
                  <div class="panel-zone-reset panel-default" id="panel-spacer">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="tagstitle">Countries Page</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="countries_meta_title" class="form-control input-sm" id="tagstitle" placeholder="Enter the countries page title" value="<?php if (isset($editdata['countries_meta_title'])){ echo $editdata['countries_meta_title']; } ?>">
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="galstitleSyntax">Country Pages - Meta Title Syntax</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="country_title_syntax" class="form-control input-sm" id="galstitleSyntax" placeholder="Enter the country pages title syntax" value="<?php if (isset($editdata['country_title_syntax'])){ echo $editdata['country_title_syntax']; } ?>">
    	                 </div>
                      </div>
                    </div>
                  </div>
                  <div class="panel-zone-reset panel-default" id="panel-spacer">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="galstitleSyntax">Cam Sites Pages - Meta Title Syntax</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="cam_sites_title_syntax" class="form-control input-sm" id="galstitleSyntax" placeholder="Enter the cam sites pages title syntax" value="<?php if (isset($editdata['cam_sites_title_syntax'])){ echo $editdata['cam_sites_title_syntax']; } ?>">
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="enableMTC">Display Different Meta Titles By Category</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if display different meta titles by category."></span></span>
                          <select name="enable_category_meta_title" id="enableMTC" onchange="if (this.options[this.selectedIndex].value=='0'){show_one();} else if (this.options[this.selectedIndex].value=='1'){show_two();}" class="form-control input-sm">
		              <option <?php if (isset($editdatas['enable_category_meta_title']) && $editdatas['enable_category_meta_title']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		              <option <?php if (isset($editdatas['enable_category_meta_title']) && $editdatas['enable_category_meta_title']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                          </select>
    	                 </div>
                      </div>
                      <div id="title_by_category" style="display:none;">
                        <div class="form-group">
                          <div class="step-box">
                            <p><span class="glyphicon glyphicon-arrow-right"></span>&nbsp; You can use elements (snippets) from the <dcode>Meta Title Syntax</dcode> to insert in any <dcode>Meta Description</dcode> for categories:<br /><br /> <dcode>%%sitename%% %%sep%% %%sitedesc%%</dcode></p>
                          </div>
                        </div>
                        <div class="form-group">
                          <label for="manualCategory">Select Category</label>
                          <div class="input-group" id="custom-group-addon">
                            <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Select a category to display."></span></span>
                            <select name="text_orientation" id="manualCategory" class="form-control input-sm">
                              <?php if (!isset($editdatas['text_orientation'])){$editdatas['text_orientation']='';} get_cb_build_categories_dropdown_mu_all(''); ?>
                            </select>
                            <span class="input-group-btn">
                              <input onclick="display_title_by_cats_mu();" id="show-test-button" class="btn btn-custom-blue adp-button" value="Display" />
                            </span>
                          </div>
                        </div>
                        <div class="form-group">
                          <label for="topContentTitleCat">Meta Title - Category</label>
                          <div class="input-group" id="custom-group-addon">
    	                     <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		              <input type="text" name="meta_title_category" class="form-control input-sm" id="topContentTitleCat" placeholder="Enter the meta title by category" value="<?php if (isset($editdatas['meta_title_category'])){ echo $editdatas['meta_title_category']; } ?>">
    	                   </div>
                        </div>
                        <div class="form-group">
                          <div class="step-box">
                            <p><span class="glyphicon glyphicon-arrow-right"></span>&nbsp; You have to enter one meta title for each category.</p>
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