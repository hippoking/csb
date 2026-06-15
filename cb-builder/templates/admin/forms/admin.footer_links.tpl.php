      <div class="admin-box-zones-code-top">
        <div class="panel-view-zones panel-default-view-zones">
          <div class="panel-heading-view-zones">
            <div class="view-zone-max-url">
              <span class="glyphicon glyphicon-th max-glyphicon-space"></span>&nbsp; <strong>Admin &raquo; Footer Links &raquo; Manage</strong>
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
                <li class="<?php if(!isset($_GET['action']) && !isset($_GET['page']) || isset($_GET['manual']) && $_GET['manual'] == '1') {echo 'active';} ?>"><a href="#box" data-toggle="tab">Add</a></li>
                <li class="<?php if(isset($_GET['page']) || isset($_GET['action']) && $_GET['action'] == '1') {echo 'active';} ?>"><a href="#delete-text" data-toggle="tab">Delete</a></li>
              </ul>
              <div class="tab-content">
                <div class="tab-pane <?php if(!isset($_GET['action']) && !isset($_GET['page']) || isset($_GET['manual']) && $_GET['manual'] == '1') {echo 'active';} ?>" id="box">
                  <div class="admin-box-blacklist">
                    <?php if (!isset($errormessage) && isset($_GET['manual']) && $_GET['manual'] == '1'){?>
                    <div id="alert-box" class="alert-custom alert-success fade in" role="alert">
                      <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                      <div id="error-list-box">
                        <strong>Success!</strong> All footer links/settings were successfully added/updated.</ br>
                      </div>
                    </div>
                    <?php } ?>
                    <form method="post" id="manual-text" class="form-horizontal" role="form">
                    <input type="hidden" name="manual" value="1" />
                      <div class="admin-box-panel-wrapper" id="receive-funds-bottom-panel">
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

                            <!-- Start Footer Links Details
                            ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                            <div class="panel-zone-reset panel-default">
                              <div class="panel-zone-reset-body">
                                <div class="form-group">
                                  <label for="displayFooterLinks">Display Footer Links</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you wish to display the footer links randomly on each page load."></span></span>
                                    <select name="display_footer_links" id="displayFooterLinks" class="form-control input-sm">
		                        <option value=''>- Select if Display Footer Links -</option>
		                        <option <?php if (isset($editdata['display_footer_links']) && $editdata['display_footer_links']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
		                        <option <?php if (isset($editdata['display_footer_links']) && $editdata['display_footer_links']==0){echo 'selected="selected"'; } ?> value="0">No</option>
                                    </select>
    	                           </div>
                                </div>
                                <div class="form-group">
                                  <label for="displayRandomly">Display Randomly</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you wish to display the footer links randomly on each page load."></span></span>
                                    <select name="display_randomly" id="displayRandomly" class="form-control input-sm">
		                        <option value=''>- Select if Display Randomly -</option>
		                        <option <?php if (isset($editdata['display_randomly']) && $editdata['display_randomly']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
		                        <option <?php if (isset($editdata['display_randomly']) && $editdata['display_randomly']==0){echo 'selected="selected"'; } ?> value="0">No</option>
                                    </select>
    	                           </div>
                                  <div class="step-box" id="info-box-space">
                                    <p>Add one (1) footer link per line in this format, ie: <dcode>ANCHOR|SITE_URL</dcode>.</p>
                                    <p>Example: <dcode>Best Friends Site|http://www.friendsdomain.com/</dcode></p>
                                  </div>
                                </div>
                                <div class="form-group">
                                  <label for="manualNames">Footer Links</label>
                                  <div class="input-group" id="custom-group-addon">
                                    <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Add one (1) hashtags per line."></span></span>
                                    <textarea id="manualNames" name="manual_names" class="form-control input-sm" rows="9" placeholder="Add one (1) footer links per line."><?php if (isset($editdata['manual_names'])){ echo $editdata['manual_names']; } ?></textarea>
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

    		              <!-- Start Add Footer Links Button
                            ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                            <div class="panel-zone panel-default">
                              <div class="panel-zone-body">
                                <div class="form-group" id="button-block">
                                  <button class="btn btn-custom-blue btn-lg btn-block" type="submit">Add Footer Links</button>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
                <div class="tab-pane <?php if(isset($_GET['page']) || isset($_GET['action']) && $_GET['action'] == '1') {echo 'active';} ?>" id="delete-text">
                  <div class="admin-box-blacklist">
                    <?php if (!isset($errormessage) && isset($_GET['action']) && $_GET['action']==1 && isset($_POST['select_name']) && is_array($_POST['select_name'])){?>
                    <div id="alert-box" class="alert-custom alert-success fade in" role="alert">
                      <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                      <div id="error-list-box">
                        <strong>Success!</strong> The selected footer links(s) have successfully been deleted.</ br>
                      </div>
                    </div>
                    <?php } ?>
                    <div class="panel-full-size-box panel-default-full-size-box">
                      <div class="panel-body" id="blacklist-table-select">
                        <div class="campaign-button-left">
                          <button class="btn btn-default custom-private-button btn-small" data-toggle="modal" data-target=".sites-modal-sm5-delete-camp" data-confirmads="delete">Delete</button>
                        </div>
                      </div>
                    </div>
                    <form method="POST" name="listform" action="footer_links.php?action=1" id="listform">
                     <input value="action_set" type="hidden" name="form_action">
                      <table class="table table-bordered table-condensed" id="sites-display">
                        <thead>
                          <tr class="table-websites">
                            <th>#</th>
                            <th><span class="glyphicon glyphicon-ok glyphs-min-space"></span></th>
                            <th>Anchor</th>
                            <th>Site URL</th>
                          </tr>
                        </thead>
                        <tbody>
                        <?php build_footer_links_table($start_from, $current_page); ?>
                      </form>
                    </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Modal Confirm Delete
      ================================================== -->
      <div class="modal fade sites-modal-sm5-delete-camp" id="categoDeleteModal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-sm5">
          <div class="modal-content">
            <div class="modal-header confirm-custo-blue" align="left">
              <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
              <h4 class="modal-title" id="myModalLabel">Warning !</h4>
            </div>
            <div class="modal-body">
              <div align="center" class="modal-confirm-delete">
                Are you sure you want to <strong>delete </strong><br />the selected footer links?
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-custom-black" data-dismiss="modal">Cancel</button>
              <button onClick="return SetConfirmAction('Delete')" class="btn btn-custom-blue btn-size-large" type="button">Delete</button>
            </div>
          </div>
        </div>
      </div>