      <div class="admin-box-zones-code-top">
        <div class="panel-view-zones panel-default-view-zones">
          <div class="panel-heading-view-zones">
            <div class="view-zone-max-url">
              <span class="glyphicon glyphicon-th max-glyphicon-space"></span>&nbsp; <strong>Admin &raquo; Text &raquo; Gallery Titles & URLs</strong>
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
                <li class="<?php if(!isset($_GET['action']) && !isset($_GET['manual']) && !isset($_GET['page']) || isset($_GET['added']) && $_GET['added'] == '1') {echo 'active';} ?>"><a href="#box" data-toggle="tab">Add</a></li>
                <li class="<?php if(isset($_GET['manual'])) {echo 'active';} ?>"><a href="#table" data-toggle="tab">Manual</a></li>
                <li class="<?php if(isset($_GET['page']) || isset($_GET['action']) && $_GET['action'] == '1') {echo 'active';} ?>"><a href="#delete-text" data-toggle="tab">Manage</a></li>
              </ul>
              <div class="tab-content">
                <div class="tab-pane <?php if(!isset($_GET['action']) && !isset($_GET['manual']) && !isset($_GET['page']) || isset($_GET['added']) && $_GET['added'] == '1') {echo 'active';} ?>" id="box">
                  <div class="admin-box-blacklist">
                    <?php if (!isset($errormessage) && isset($_GET['added']) && $_GET['added'] == '1'){?>
                    <div id="alert-box" class="alert-custom alert-success fade in" role="alert">
                      <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                      <div id="error-list-box">
                        <strong>Success!</strong> Your gallery title & URL string was successfully added.</ br>
                      </div>
                    </div>
                    <?php } ?>

    	             <!-- Start Text Form
                    ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                    <form method="post" id="generate-text" class="form-horizontal" role="form">
                      <input type="hidden" name="add" value="1" />
                      <div class="admin-box-panel-wrapper" id="create-campaigns-panel">
                        <div class="panel panel-primary">
                          <div class="panel-titles-heading-wrap">
                            <div class="panel-zone-header-icon">
                              <span class="panel-zone-header-addon"><span class="glyphicon glyphicon-edit"></span></span>
                            </div>
                            <div class="panel-sidebar-title">
                              <h5>Text Details</h5> 
                            </div>
                          </div>
                          <div class="panel-body">

                            <!-- Start Text Details
                            ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                            <div class="panel-zone-reset panel-default">
                              <div class="panel-zone-reset-body">
                                <div class="form-group">
                                  <label for="textOrientation">Orientation</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose the orientation of the text you wish to add."></span></span>
                                    <select name="text_orientation" id="textOrientation" class="form-control input-sm">
		                        <option value=''>- Select Orientation -</option>
		                        <option <?php if (isset($editdata['text_orientation']) && $editdata['text_orientation']=='straight'){echo 'selected="selected"'; } ?> value="straight">Straight</option>
		                        <option <?php if (isset($editdata['text_orientation']) && $editdata['text_orientation']=='gay'){echo 'selected="selected"'; } ?> value="gay">Gay</option>
		                        <option <?php if (isset($editdata['text_orientation']) && $editdata['text_orientation']=='shemale'){echo 'selected="selected"'; } ?> value="shemale">Shemale</option>
                                    </select>
    	                           </div>
                                </div>
                                <div class="form-group">
                                  <label for="textTitle">Gallery Titles & URLs</label>
                                  <div class="input-group" id="custom-group-addon">
                                    <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Enter your gallery title & URL string in the format explained below."></span></span>
  		                      <input type="text" name="text_string" id="textTitle" class="form-control input-sm" placeholder="Enter gallery title & URL string" value="<?php if (isset($editdata['text_string'])){ echo $editdata['text_string']; } ?>">
                                    <span class="input-group-btn">
                                      <input onclick="display_result();" id="show-test-button" class="btn btn-custom-blue adp-button" value="Calculate" />
                                    </span>
                                  </div>
                                </div>
                                <div class="form-group">
                                  <div class="row" id="campaign-cost-panel">
                                    <div class="col-md-4">
                                      <div class="form-group">
                                        <div class="col-sm-12">
                                          <div class="input-group" id="custom-group-addon">
    	                                     <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="The number of permutations generated with the string you entered."></span></span>
  		                              <input type="text" name="text_result" id="textResult" class="form-control input-sm" placeholder="" value="">
    	                                   </div>
    	                                 </div>
                                      </div>
                                    </div>
                                    <div class="col-md-8">
                                      <div class="campaign-cost-spans">
                                        <span class="campaign-cost-spans">The number of permutations generated with your string</span>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="step-box" id="info-box-space-slim">
                                    <p><span class="glyphicon glyphicon-flag"></span>&nbsp; Accepted format: <dcode>{{girl|babe|woman}}-{{sex|live}}-{{chat|show}}</dcode></p>
                                    <p>This will produce gallery URLs like:</p>
                                      <ul>
                                        <li>http://www.yourdomain.com/cam/girl-sex-show/</li>
                                        <li>http://www.yourdomain.com/cam/babe-live-chat/</li>
                                        <li>http://www.yourdomain.com/cam/girl-sex-chat/</li>
                                        <li>http://www.yourdomain.com/cam/woman-live-show/</li>
                                      </ul>
                                    <p>Gallery titles will be automatically generated ie: Girl Sex Show. You can add as many words inside the <dcode>{{}}</dcode> seperated by a <dcode>|</dcode> and as many groups of <dcode>{{|||}}</dcode> seperated by dashes: <dcode>{{|||}}-{{|||}}-{{|||}}-{{|||}}</dcode>.</p>
                                    <p><span class="glyphicon glyphicon-arrow-right"></span>&nbsp; To add a model name, simply add <dcode>:NAME:</dcode> anywhere you want, this script will replace it with the model's name.</p>
                                    <p>You can also add an unlimited number of Gallery Title & URL strings per Orientation. If no Gallery Title & URL is found this script will use the model's name for the gallery URL and its Title.</p>
                                  </div>
                                </div>
                                <div class="form-group">
                                  <label for="textPermutations">Max Permutations</label>
                                  <div class="input-group" id="custom-group-addon">
                                    <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content=""></span></span>
  		                      <input type="text" name="text_permutations" id="textPermutations" class="form-control input-sm" placeholder="Enter max permutations number" value="<?php if (isset($editdata['text_permutations'])){ echo $editdata['text_permutations']; } ?>">
                                  </div>
                                  <div class="step-box" id="info-box-space">
                                    <p><span class="glyphicon glyphicon-flag"></span>&nbsp; After you have entered your string in the field above click the calculate button, it will show the maximum number of permutations possible with your string.</p>
                                    <p>We don't recommend to use them all, put in the <dcode>Max Permutations</dcode> field a number which is about 30-50% of the returned number.</p>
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

    		              <!-- Start Save String Button
                            ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                            <div class="panel-zone panel-default">
                              <div class="panel-zone-body">
                                <div class="form-group" id="button-block">
                                  <button class="btn btn-custom-blue btn-lg btn-block" type="submit">Save String</button>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </form><!-- /.form -->
                  </div>
                </div>
                <div class="tab-pane <?php if(isset($_GET['manual'])) {echo 'active';} ?>" id="table">
                  <div class="admin-box-blacklist">
                    <?php if (!isset($errormessage) && isset($_GET['manual']) && $_GET['manual'] == '1'){?>
                    <div id="alert-box" class="alert-custom alert-success fade in" role="alert">
                      <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                      <div id="error-list-box">
                        <strong>Success!</strong> All gallery names were successfully added.</ br>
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
                              <h5>Text Details</h5> 
                            </div>
                          </div>
                          <div class="panel-body">

                            <!-- Start Text Details
                            ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                            <div class="panel-zone-reset panel-default">
                              <div class="panel-zone-reset-body">
                                <div class="form-group">
                                  <label for="manualOrientation">Orientation</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose the orientation of the text you wish to add."></span></span>
                                    <select name="manual_orientation" id="manualOrientation" class="form-control input-sm">
		                        <option value=''>- Select Orientation -</option>
		                        <option <?php if (isset($editdata['manual_orientation']) && $editdata['manual_orientation']=='straight'){echo 'selected="selected"'; } ?> value="straight">Straight</option>
		                        <option <?php if (isset($editdata['manual_orientation']) && $editdata['manual_orientation']=='gay'){echo 'selected="selected"'; } ?> value="gay">Gay</option>
		                        <option <?php if (isset($editdata['manual_orientation']) && $editdata['manual_orientation']=='shemale'){echo 'selected="selected"'; } ?> value="shemale">Shemale</option>
                                    </select>
    	                           </div>
                                </div>
                                <div class="form-group">
                                  <label for="manualNames">Gallery Names</label>
                                  <div class="input-group" id="custom-group-addon">
                                    <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Add one (1) gallery string per line like this, ie: babe-live-chat. We recommand using groups of 3-4 words seperated by dashes. Gallery titles will be automatically generated ie: Babe Live Chat."></span></span>
                                    <textarea id="manualNames" name="manual_names" class="form-control input-sm" rows="9" placeholder="Add one (1) gallery string per line in this format, ie: babe-live-chat"><?php if (isset($editdata['manual_names'])){ echo $editdata['manual_names']; } ?></textarea>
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

    		              <!-- Start Add Blog Names Button
                            ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                            <div class="panel-zone panel-default">
                              <div class="panel-zone-body">
                                <div class="form-group" id="button-block">
                                  <button class="btn btn-custom-blue btn-lg btn-block" type="submit">Add Gallery Names</button>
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
                        <strong>Success!</strong> The selected gallery title(s) have successfully been deleted.</ br>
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
                    <form method="POST" name="listform" action="text_gallery_names.php?action=1" id="listform">
                     <input value="action_set" type="hidden" name="form_action">
                      <table class="table table-bordered table-condensed" id="sites-display">
                        <thead>
                          <tr class="table-websites">
                            <th>#</th>
                            <th><span class="glyphicon glyphicon-ok glyphs-min-space"></span></th>
                            <th>Gallery URL</th>
                            <th>Gallery Title</th>
                            <th>Orientation</th>
                          </tr>
                        </thead>
                        <tbody>
                        <?php build_gallery_names_table($start_from, $current_page); ?>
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
                Are you sure you want to <strong>delete </strong><br />the selected gallery titles?
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-custom-black" data-dismiss="modal">Cancel</button>
              <button onClick="return SetConfirmAction('Delete')" class="btn btn-custom-blue btn-size-large" type="button">Delete</button>
            </div>
          </div>
        </div>
      </div>