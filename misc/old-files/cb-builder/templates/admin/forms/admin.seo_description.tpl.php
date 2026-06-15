      <div class="admin-box-zones-code-top">
        <div class="panel-view-zones panel-default-view-zones">
          <div class="panel-heading-view-zones">
            <div class="view-zone-max-url">
              <span class="glyphicon glyphicon-th max-glyphicon-space"></span>&nbsp; <strong>Admin &raquo; Meta Description</strong>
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
                    <h5>Meta Description Details</h5> 
                  </div>
                </div>
                <div class="panel-body">

                  <!-- Start Theme Details
                  ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                  <div class="panel-zone-reset panel-default">
                    <div class="panel-zone-reset-body">
                      <div class="form-group" id="pwd-container">
                        <label for="metaDescriptionIndex">Index - Meta Description</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="meta_description_index" class="form-control input-sm" id="metaDescriptionIndex" placeholder="Enter the meta description for the index page" value="<?php if (isset($editdata['meta_description_index'])){ echo $editdata['meta_description_index']; } ?>">
    	                 </div>
                      </div>
                      <?php if (!validate_mu_install()){ ?>
                      <div class="form-group">
                        <label for="enableMTC">Index - Display Different Meta Description By Category</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if display different meta titles by category."></span></span>
                          <select name="enable_category_meta_desc" id="enableMTC" onchange="if (this.options[this.selectedIndex].value=='0'){show_one();} else if (this.options[this.selectedIndex].value=='1'){show_two();}" class="form-control input-sm">
		              <option <?php if (isset($editdata['enable_category_meta_desc']) && $editdata['enable_category_meta_desc']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		              <option <?php if (isset($editdata['enable_category_meta_desc']) && $editdata['enable_category_meta_desc']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                          </select>
    	                 </div>
                      </div>
                      <div id="title_by_category" style="display:none;">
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
                          <label for="topContentTitleCat">Meta Description - Category</label>
                          <div class="input-group" id="custom-group-addon">
    	                     <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		              <input type="text" name="meta_desc_category" class="form-control input-sm" id="topContentTitleCat" placeholder="Enter the meta description by category" value="<?php if (isset($editdata['meta_desc_category'])){ echo $editdata['meta_desc_category']; } ?>">
    	                   </div>
                        </div>
                        <div class="form-group">
                          <div class="step-box">
                            <p><span class="glyphicon glyphicon-arrow-right"></span>&nbsp; You have to enter one meta description for each category.</p>
                          </div>
                        </div>
                      </div>
                      <?php } ?>
                    </div>
                  </div>
                  <div class="panel-zone-reset panel-default" id="panel-spacer">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="metaDescriptionGalleries">Galleries - Meta Description</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="meta_description_galleries" class="form-control input-sm" id="metaDescriptionGalleries" placeholder="Enter the meta description for the gallery pages" value="<?php if (isset($editdata['meta_description_galleries'])){ echo $editdata['meta_description_galleries']; } ?>">
    	                 </div>
                        <div class="step-box" id="info-box-space">
                          <p><span class="glyphicon glyphicon-arrow-right"></span>&nbsp; To add a model name, simply add <dcode>:NAME:</dcode> anywhere you want in the meta description galleries, this script will replace it with the model's name. You can also use <dcode>:EXCERPT:</dcode> if you have content for the galleries and wish to display its truncated version for the meta description. This wil only work with auto-generated content since not all models have content in the API. You may end up with an empty meta description otherwise.</p>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="panel-zone-reset panel-default" id="panel-spacer">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="metaDescriptionTags">Tags - Meta Description</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="meta_desc_tags" class="form-control input-sm" id="metaDescriptionTags" placeholder="Enter the meta description for tags" value="<?php if (isset($editdata['meta_desc_tags'])){ echo $editdata['meta_desc_tags']; } ?>">
    	                 </div>
                      </div>
                    </div>
                  </div>
                  <div class="panel-zone-reset panel-default" id="panel-spacer">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="metaDescriptionTag">Tag Pages - Meta Description</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="meta_desc_tag" class="form-control input-sm" id="metaDescriptionTag" placeholder="Enter the meta description for the tag pages" value="<?php if (isset($editdata['meta_desc_tag'])){ echo $editdata['meta_desc_tag']; } ?>">
    	                 </div>
                        <div class="step-box" id="info-box-space">
                          <p><span class="glyphicon glyphicon-arrow-right"></span>&nbsp; To add a tag, simply add <dcode>:TAG:</dcode> anywhere you want in the meta description.</p>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="panel-zone-reset panel-default" id="panel-spacer">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="metaDescriptionCU">Contact Us - Meta Description</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="meta_desc_contact_us" class="form-control input-sm" id="metaDescriptionCU" placeholder="Enter the meta description for contact us" value="<?php if (isset($editdata['meta_desc_contact_us'])){ echo $editdata['meta_desc_contact_us']; } ?>">
    	                 </div>
                      </div>
                    </div>
                  </div>
                  <div class="panel-zone-reset panel-default" id="panel-spacer">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="metaDescriptionAU">About Us - Meta Description</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="meta_desc_about_us" class="form-control input-sm" id="metaDescriptionAU" placeholder="Enter the meta description for about us" value="<?php if (isset($editdata['meta_desc_about_us'])){ echo $editdata['meta_desc_about_us']; } ?>">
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