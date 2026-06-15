      <div class="admin-box-zones-code-top">
        <div class="panel-view-zones panel-default-view-zones">
          <div class="panel-heading-view-zones">
            <div class="view-zone-max-url">
              <span class="glyphicon glyphicon-th max-glyphicon-space"></span>&nbsp; <strong>Admin &raquo; Meta Title</strong>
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
                        <label for="siteTitle">Index - Site Name</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="site_title" class="form-control input-sm" id="siteTitle" placeholder="Enter the site name" value="<?php if (isset($editdata['site_title'])){ echo $editdata['site_title']; } ?>">
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="siteDesc">Index - Site Description</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="site_description" class="form-control input-sm" id="siteDesc" placeholder="Enter the site description" value="<?php if (isset($editdata['site_description'])){ echo $editdata['site_description']; } ?>">
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="titleKey">Index - Meta Keywords</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="meta_keywords" class="form-control input-sm" id="titleKey" placeholder="Enter your meta keywords (comma separated)" value="<?php if (isset($editdata['meta_keywords'])){ echo $editdata['meta_keywords']; } ?>">
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="titleSyntax">Index - Meta Title Syntax</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="site_title_syntax" class="form-control input-sm" id="titleSyntax" placeholder="Enter the site title syntax" value="<?php if (isset($editdata['site_title_syntax'])){ echo $editdata['site_title_syntax']; } ?>">
    	                 </div>
                      </div>
                      <?php if (!validate_mu_install()){ ?>
                      <div class="form-group">
                        <label for="enableMTC">Display Different Meta Titles By Category</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if display different meta titles by category."></span></span>
                          <select name="enable_category_meta_title" id="enableMTC" onchange="if (this.options[this.selectedIndex].value=='0'){show_one();} else if (this.options[this.selectedIndex].value=='1'){show_two();}" class="form-control input-sm">
		              <option <?php if (isset($editdata['enable_category_meta_title']) && $editdata['enable_category_meta_title']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		              <option <?php if (isset($editdata['enable_category_meta_title']) && $editdata['enable_category_meta_title']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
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
                              <?php if (!isset($editdata['text_orientation'])){$editdata['text_orientation']='';} get_cb_build_categories_dropdown('', '1', $site_id); ?>
                            </select>
                            <span class="input-group-btn">
                              <input onclick="display_title_by_cats();" id="show-test-button" class="btn btn-custom-blue adp-button" value="Display" />
                            </span>
                          </div>
                        </div>
                        <div class="form-group">
                          <label for="topContentTitleCat">Meta Title - Category</label>
                          <div class="input-group" id="custom-group-addon">
    	                     <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		              <input type="text" name="meta_title_category" class="form-control input-sm" id="topContentTitleCat" placeholder="Enter the meta title by category" value="<?php if (isset($editdata['meta_title_category'])){ echo $editdata['meta_title_category']; } ?>">
    	                   </div>
                        </div>
                        <div class="form-group">
                          <div class="step-box">
                            <p><span class="glyphicon glyphicon-arrow-right"></span>&nbsp; You have to enter one meta title for each category.</p>
                          </div>
                        </div>
                      </div>
                      <?php } ?>
                    </div>
                  </div>
                  <div class="panel-zone-reset panel-default" id="panel-spacer">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="galstitleSyntax">Gallery - Meta Title Syntax</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="gallery_title_syntax" class="form-control input-sm" id="galstitleSyntax" placeholder="Enter the gallery title syntax" value="<?php if (isset($editdata['gallery_title_syntax'])){ echo $editdata['gallery_title_syntax']; } ?>">
    	                 </div>
                        <div class="step-box" id="info-box-space">
                          <p><span class="glyphicon glyphicon-arrow-right"></span>&nbsp; You can replace <dcode>%%title%%</dcode> by <dcode>%%model%%</dcode> if you are using auto-generated titles and wish to display the model name instead of the title.</p>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="panel-zone-reset panel-default" id="panel-spacer">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="tagstitle">Tags - Meta Title</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="tags_title" class="form-control input-sm" id="tagstitle" placeholder="Enter the tags title" value="<?php if (isset($editdata['tags_title'])){ echo $editdata['tags_title']; } ?>">
    	                 </div>
                      </div>
                    </div>
                  </div>
                  <div class="panel-zone-reset panel-default" id="panel-spacer">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="tagtitleSyntax">Tag Pages - Meta Title Syntax</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="tag_title_syntax" class="form-control input-sm" id="tagtitleSyntax" placeholder="Enter the tag pages title syntax" value="<?php if (isset($editdata['tag_title_syntax'])){ echo $editdata['tag_title_syntax']; } ?>">
    	                 </div>
                      </div>
                    </div>
                  </div>
                  <div class="panel-zone-reset panel-default" id="panel-spacer">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="CUtitle">Contact Us - Meta Title</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="contact_us_title" class="form-control input-sm" id="CUtitle" placeholder="Enter the contact us title" value="<?php if (isset($editdata['contact_us_title'])){ echo $editdata['contact_us_title']; } ?>">
    	                 </div>
                      </div>
                    </div>
                  </div>
                  <div class="panel-zone-reset panel-default" id="panel-spacer">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="AUtitle">About Us - Meta Title</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="about_us_title" class="form-control input-sm" id="AUtitle" placeholder="Enter the about us title" value="<?php if (isset($editdata['about_us_title'])){ echo $editdata['about_us_title']; } ?>">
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