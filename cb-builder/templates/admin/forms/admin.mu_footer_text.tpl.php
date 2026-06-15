      <div class="admin-box-zones-code-top">
        <div class="panel-view-zones panel-default-view-zones">
          <div class="panel-heading-view-zones">
            <div class="view-zone-max-url">
              <span class="glyphicon glyphicon-th max-glyphicon-space"></span>&nbsp; <strong>Admin &raquo; Footer Text & Links</strong>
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
            <div class="admin-box-panel-wrapper" id="receive-funds-top-panel">
              <div class="panel panel-primary">
                <div class="panel-titles-heading-wrap">
                  <div class="panel-zone-header-icon">
                    <span class="panel-zone-header-addon"><span class="glyphicon glyphicon-edit"></span></span>
                  </div>
                  <div class="panel-sidebar-title">
                    <h5>Footer Links Details</h5> 
                  </div>
                </div>
                <div class="panel-body">

                  <!-- Start Theme Details
                  ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                  <div class="panel-zone-reset panel-default">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="displayHeaderLinks">Display Footer Links</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you wish to display the footer links."></span></span>
                          <select name="enable_footer_links" id="displayHeaderLinks" class="form-control input-sm">
		              <option <?php if (isset($editdata['enable_footer_links']) && $editdata['enable_footer_links']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		              <option <?php if (isset($editdata['enable_footer_links']) && $editdata['enable_footer_links']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                          </select>
    	                 </div>
                      </div>
                      <hr class="campaign-start-divider">
                      <div class="form-group">
                        <label for="headerLinkAnchor1">Footer Link Anchor #1</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="footer_link_anchor_1" class="form-control input-sm" id="headerLinkAnchor1" placeholder="Enter the footer link anchor #1" value="<?php if (isset($editdata['footer_link_anchor_1'])){ echo $editdata['footer_link_anchor_1']; } ?>">
    	                 </div>
                      </div>
                      <div class="form-group" id="pwd-container">
                        <label for="headerLinkURL1">Footer Link URL #1</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="footer_link_url_1" class="form-control input-sm" id="headerLinkURL1" placeholder="Enter the footer link URL #1" value="<?php if (isset($editdata['footer_link_url_1'])){ echo $editdata['footer_link_url_1']; } ?>">
    	                 </div>
                      </div>
                      <hr class="header-links-divider">
                      <div class="form-group">
                        <label for="headerLinkAnchor2">Footer Link Anchor #2</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="footer_link_anchor_2" class="form-control input-sm" id="headerLinkAnchor2" placeholder="Enter the footer link anchor #2" value="<?php if (isset($editdata['footer_link_anchor_2'])){ echo $editdata['footer_link_anchor_2']; } ?>">
    	                 </div>
                      </div>
                      <div class="form-group" id="pwd-container">
                        <label for="headerLinkURL2">Footer Link URL #2</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="footer_link_url_2" class="form-control input-sm" id="headerLinkURL2" placeholder="Enter the footer link URL #2" value="<?php if (isset($editdata['footer_link_url_2'])){ echo $editdata['footer_link_url_2']; } ?>">
    	                 </div>
                      </div>
                      <hr class="header-links-divider">
                      <div class="form-group">
                        <label for="headerLinkAnchor3">Footer Link Anchor #3</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="footer_link_anchor_3" class="form-control input-sm" id="headerLinkAnchor3" placeholder="Enter the footer link anchor #3" value="<?php if (isset($editdata['footer_link_anchor_3'])){ echo $editdata['footer_link_anchor_3']; } ?>">
    	                 </div>
                      </div>
                      <div class="form-group" id="pwd-container">
                        <label for="headerLinkURL3">Footer Link URL #3</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="footer_link_url_3" class="form-control input-sm" id="headerLinkURL3" placeholder="Enter the footer link URL #3" value="<?php if (isset($editdata['footer_link_url_3'])){ echo $editdata['footer_link_url_3']; } ?>">
    	                 </div>
                      </div>
                      <hr class="header-links-divider">
                      <div class="form-group">
                        <label for="headerLinkAnchor4">Footer Link Anchor #4</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="footer_link_anchor_4" class="form-control input-sm" id="headerLinkAnchor4" placeholder="Enter the footer link anchor #4" value="<?php if (isset($editdata['footer_link_anchor_4'])){ echo $editdata['footer_link_anchor_4']; } ?>">
    	                 </div>
                      </div>
                      <div class="form-group" id="pwd-container">
                        <label for="headerLinkURL4">Footer Link URL #4</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="footer_link_url_4" class="form-control input-sm" id="headerLinkURL4" placeholder="Enter the footer link URL #4" value="<?php if (isset($editdata['footer_link_url_4'])){ echo $editdata['footer_link_url_4']; } ?>">
    	                 </div>
                      </div>
                      <hr class="header-links-divider">
                      <div class="form-group">
                        <label for="headerLinkAnchor5">Footer Link Anchor #5</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="footer_link_anchor_5" class="form-control input-sm" id="headerLinkAnchor5" placeholder="Enter the footer link anchor #5" value="<?php if (isset($editdata['footer_link_anchor_5'])){ echo $editdata['footer_link_anchor_5']; } ?>">
    	                 </div>
                      </div>
                      <div class="form-group" id="pwd-container">
                        <label for="headerLinkURL5">Footer Link URL #5</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="footer_link_url_5" class="form-control input-sm" id="headerLinkURL5" placeholder="Enter the footer link URL #5" value="<?php if (isset($editdata['footer_link_url_5'])){ echo $editdata['footer_link_url_5']; } ?>">
    	                 </div>
                      </div>
                      <hr class="header-links-divider">
                      <div class="form-group">
                        <label for="indexheaderText">Footer Text</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
                          <textarea id="indexheaderText" name="footer_text" class="form-control input-sm" rows="9" placeholder="Enter the footer text"><?php if (isset($editdata['footer_text'])){ echo $editdata['footer_text']; } ?></textarea>
    	                 </div>
                        <div class="step-box" id="info-box-space">
                          <p><span class="glyphicon glyphicon-arrow-right"></span>&nbsp; That text will go right under your site's logo in the footer. You can add <dcode>HTML code</dcode> in that box.</p>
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