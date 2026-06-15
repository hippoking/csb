      <div class="admin-box-zones-code-top">
        <div class="panel-view-zones panel-default-view-zones">
          <div class="panel-heading-view-zones">
            <div class="view-zone-max-url">
              <span class="glyphicon glyphicon-th max-glyphicon-space"></span>&nbsp; <strong>Admin &raquo; Text &raquo; Twitter Posts</strong>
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
                        <strong>Success!</strong> Your Twitter post string was successfully added.</ br>
                      </div>
                    </div>
                    <?php } ?>

    	             <!-- Start Text Form
                    ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                    <form method="post" id="generate-text-twitter" class="form-horizontal" role="form">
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
                                  <label for="modelStatus">Model Status</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if the text string applies to a model that just went online or a reminder that she is still online."></span></span>
                                    <select name="model_status" id="modelStatus" class="form-control input-sm">
		                        <option value=''>- Select Model Status -</option>
		                        <option <?php if (isset($editdata['model_status']) && $editdata['model_status']=='1'){echo 'selected="selected"'; } ?> value="1">Just Went Online</option>
		                        <option <?php if (isset($editdata['model_status']) && $editdata['model_status']=='2'){echo 'selected="selected"'; } ?> value="2">Reminder</option>
                                    </select>
    	                           </div>
                                </div>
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
                                  <label for="textTitle">Twitter Posts</label>
                                  <div class="input-group" id="custom-group-addon">
                                    <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Enter your Twitter post string in the format explained below."></span></span>
  		                      <input type="text" name="text_string" id="textTitle" class="form-control input-sm" placeholder="Enter Twitter post string" value="<?php if (isset($editdata['text_string'])){ echo $editdata['text_string']; } ?>">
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
                                    <p><span class="glyphicon glyphicon-flag"></span>&nbsp; Accepted format: <dcode>{{Hey|Hello}} {{guys|boys|my friends}} it's :NAME: I am back {{with my #live #chat|on my show :LINK:}}</dcode></p>
                                    <p>This will produce Twitter posts like:</p>
                                      <ul>
                                        <li>Hey guys it's Roxanna_Live I am back with my #live #chat</li>
                                        <li>Hello my friends it's Roxanna_Live I am back on my show <a href="">http://bit.ly/1VSmm2X</a></li>
                                      </ul>
                                    <p><span class="glyphicon glyphicon-arrow-right"></span>&nbsp; To add an hashtag, simply add a <dcode>#</dcode> before a word.</p>
                                    <p><span class="glyphicon glyphicon-arrow-right"></span>&nbsp; To add a link, simply add <dcode>:LINK:</dcode> (old syntax is still supported) where you want a link to be displayed, this script will replace it with the Bit.ly shortened URL of the model's room URL. Remember that any link is counted as 23 characters. And that your total limit is 140 characters. We recommand that you don't put a link or a hashtag in every Tweet.</p>
                                    <p><span class="glyphicon glyphicon-arrow-right"></span>&nbsp; To add a model's name, simply add <dcode>:NAME:</dcode> where you want a model's name to be displayed, this script will replace it with the model's name. We recommand that you don't put a model's name in every Tweet.</p>
                                    <p>You can add as many words or sentences inside the <dcode>{{}}</dcode> seperated by a <dcode>|</dcode> and as many groups of <dcode>{{|||}}</dcode> seperated by spaces: <dcode>{{|||}} {{|||}} {{|||}} {{|||}}</dcode>.</p>
                                    <p>You can also add an unlimited number of Twitter Posts strings per Orientation/Model Status. You can add static words between brackets ie: <dcode>{{|||}} I am back {{|||}}</dcode></p>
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
                        <strong>Success!</strong> All Twitter posts were successfully added.</ br>
                      </div>
                    </div>
                    <?php } ?>
                    <form method="post" id="manual-text-twitter" class="form-horizontal" role="form">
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
                                  <label for="manualModelStatus">Model Status</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if the text string applies to a model that just went online or a reminder that she is still online."></span></span>
                                    <select name="manual_model_status" id="manualModelStatus" class="form-control input-sm">
		                        <option value=''>- Select Model Status -</option>
		                        <option <?php if (isset($editdata['manual_model_status']) && $editdata['manual_model_status']=='1'){echo 'selected="selected"'; } ?> value="1">Just Went Online</option>
		                        <option <?php if (isset($editdata['manual_model_status']) && $editdata['manual_model_status']=='2'){echo 'selected="selected"'; } ?> value="2">Reminder</option>
                                    </select>
    	                           </div>
                                </div>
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
                                  <label for="manualNames">Twitter Posts</label>
                                  <div class="input-group" id="custom-group-addon">
                                    <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Add one (1) Twitter post per line like this, ie:Hello my friends I am back on my show: LINK"></span></span>
                                    <textarea id="manualNames" name="manual_names" class="form-control input-sm" rows="9" placeholder="Add one (1) Twitter post per line"><?php if (isset($editdata['manual_names'])){ echo $editdata['manual_names']; } ?></textarea>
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
                                  <button class="btn btn-custom-blue btn-lg btn-block" type="submit">Add Twitter Posts</button>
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
                        <strong>Success!</strong> The selected Twitter post(s) have successfully been deleted.</ br>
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
                    <form method="POST" name="listform" action="text_twitter.php?action=1" id="listform">
                     <input value="action_set" type="hidden" name="form_action">
                      <table class="table table-bordered table-condensed" id="sites-display">
                        <thead>
                          <tr class="table-websites">
                            <th>#</th>
                            <th><span class="glyphicon glyphicon-ok glyphs-min-space"></span></th>
                            <th>Twitter Post</th>
                            <th>Orientation</th>
                          </tr>
                        </thead>
                        <tbody>
                        <?php build_twitter_post_table($start_from, $current_page); ?>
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
                Are you sure you want to <strong>delete </strong><br />the selected Twitter posts?
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-custom-black" data-dismiss="modal">Cancel</button>
              <button onClick="return SetConfirmAction('Delete')" class="btn btn-custom-blue btn-size-large" type="button">Delete</button>
            </div>
          </div>
        </div>
      </div>