      <div class="admin-box-zones-code-top">
        <div class="panel-view-zones panel-default-view-zones">
          <div class="panel-heading-view-zones">
            <div class="view-zone-max-url">
              <span class="glyphicon glyphicon-th max-glyphicon-space"></span>&nbsp; <strong>Admin &raquo; Header Links</strong>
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
              <div><strong>Success!</strong> Your header links were updated.</div>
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
                    <h5>Header Links Details</h5> 
                  </div>
                </div>
                <div class="panel-body">

                  <!-- Start Theme Details
                  ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                  <div class="panel-zone-reset panel-default">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="displayHeaderLinks">Display Header Links</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you wish to display the header links."></span></span>
                          <select name="enable_header_links" id="displayHeaderLinks" class="form-control input-sm">
		              <option value=''>- Select if Display Header Links -</option>
		              <option <?php if (isset($editdata['enable_header_links']) && $editdata['enable_header_links']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		              <option <?php if (isset($editdata['enable_header_links']) && $editdata['enable_header_links']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                          </select>
    	                 </div>
                      </div>
                      <hr class="campaign-start-divider">
                      <div class="form-group">
                        <label for="headerLinkAnchor1">Header Link Anchor #1</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="header_link_anchor_1" class="form-control input-sm" id="headerLinkAnchor1" placeholder="Enter the header link anchor #1" value="<?php if (isset($editdata['header_link_anchor_1'])){ echo $editdata['header_link_anchor_1']; } ?>">
    	                 </div>
                      </div>
                      <div class="form-group" id="pwd-container">
                        <label for="headerLinkURL1">Header Link URL #1</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="header_link_url_1" class="form-control input-sm" id="headerLinkURL1" placeholder="Enter the header link URL #1" value="<?php if (isset($editdata['header_link_url_1'])){ echo $editdata['header_link_url_1']; } ?>">
    	                 </div>
                      </div>
                      <hr class="header-links-divider">
                      <div class="form-group">
                        <label for="headerLinkAnchor2">Header Link Anchor #2</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="header_link_anchor_2" class="form-control input-sm" id="headerLinkAnchor2" placeholder="Enter the header link anchor #2" value="<?php if (isset($editdata['header_link_anchor_2'])){ echo $editdata['header_link_anchor_2']; } ?>">
    	                 </div>
                      </div>
                      <div class="form-group" id="pwd-container">
                        <label for="headerLinkURL2">Header Link URL #2</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="header_link_url_2" class="form-control input-sm" id="headerLinkURL2" placeholder="Enter the header link URL #2" value="<?php if (isset($editdata['header_link_url_2'])){ echo $editdata['header_link_url_2']; } ?>">
    	                 </div>
                      </div>
                      <hr class="header-links-divider">
                      <div class="form-group">
                        <label for="headerLinkAnchor3">Header Link Anchor #3</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="header_link_anchor_3" class="form-control input-sm" id="headerLinkAnchor3" placeholder="Enter the header link anchor #3" value="<?php if (isset($editdata['header_link_anchor_3'])){ echo $editdata['header_link_anchor_3']; } ?>">
    	                 </div>
                      </div>
                      <div class="form-group" id="pwd-container">
                        <label for="headerLinkURL3">Header Link URL #3</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="header_link_url_3" class="form-control input-sm" id="headerLinkURL3" placeholder="Enter the header link URL #3" value="<?php if (isset($editdata['header_link_url_3'])){ echo $editdata['header_link_url_3']; } ?>">
    	                 </div>
                      </div>
                      <hr class="header-links-divider">
                      <div class="form-group">
                        <label for="headerLinkAnchor4">Header Link Anchor #4</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="header_link_anchor_4" class="form-control input-sm" id="headerLinkAnchor4" placeholder="Enter the header link anchor #4" value="<?php if (isset($editdata['header_link_anchor_4'])){ echo $editdata['header_link_anchor_4']; } ?>">
    	                 </div>
                      </div>
                      <div class="form-group" id="pwd-container">
                        <label for="headerLinkURL4">Header Link URL #4</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="header_link_url_4" class="form-control input-sm" id="headerLinkURL4" placeholder="Enter the header link URL #4" value="<?php if (isset($editdata['header_link_url_4'])){ echo $editdata['header_link_url_4']; } ?>">
    	                 </div>
                      </div>
                      <hr class="header-links-divider">
                      <div class="form-group">
                        <label for="headerLinkAnchor5">Header Link Anchor #5</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="header_link_anchor_5" class="form-control input-sm" id="headerLinkAnchor5" placeholder="Enter the header link anchor #5" value="<?php if (isset($editdata['header_link_anchor_5'])){ echo $editdata['header_link_anchor_5']; } ?>">
    	                 </div>
                      </div>
                      <div class="form-group" id="pwd-container">
                        <label for="headerLinkURL5">Header Link URL #5</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="header_link_url_5" class="form-control input-sm" id="headerLinkURL5" placeholder="Enter the header link URL #5" value="<?php if (isset($editdata['header_link_url_5'])){ echo $editdata['header_link_url_5']; } ?>">
    	                 </div>
                      </div>
                      <hr class="header-links-divider">
                      <div class="form-group">
                        <label for="headerLinkAnchor6">Header Link Anchor #6</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="header_link_anchor_6" class="form-control input-sm" id="headerLinkAnchor6" placeholder="Enter the header link anchor #6" value="<?php if (isset($editdata['header_link_anchor_6'])){ echo $editdata['header_link_anchor_6']; } ?>">
    	                 </div>
                      </div>
                      <div class="form-group" id="pwd-container">
                        <label for="headerLinkURL6">Header Link URL #6</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		            <input type="text" name="header_link_url_6" class="form-control input-sm" id="headerLinkURL6" placeholder="Enter the header link URL #6" value="<?php if (isset($editdata['header_link_url_6'])){ echo $editdata['header_link_url_6']; } ?>">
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