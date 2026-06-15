      <div class="admin-box-zones-code-top">
        <div class="panel-view-zones panel-default-view-zones">
          <div class="panel-heading-view-zones">
            <div class="view-zone-max-url">
              <span class="glyphicon glyphicon-th max-glyphicon-space"></span>&nbsp; <strong>Admin &raquo; Twitter &raquo; Model Name Wrapper</strong>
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
                        <strong>Success!</strong> All model name wrappers were successfully added.</ br>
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
                              <h5>Name Wrapper Details</h5> 
                            </div>
                          </div>
                          <div class="panel-body">

                            <!-- Start Name Wrapper Details
                            ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                            <div class="panel-zone-reset panel-default">
                              <div class="panel-zone-reset-body">
                                <div class="form-group">
                                  <label for="manualNames">Model Name Wrapper</label>
                                  <div class="input-group" id="custom-group-addon">
                                    <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Add one (1) model name wrapper per line."></span></span>
                                    <textarea id="manualNames" name="manual_names" class="form-control input-sm" rows="9" placeholder="Add one (1) model name wrapper per line."><?php if (isset($editdata['manual_names'])){ echo $editdata['manual_names']; } ?></textarea>
                                  </div>
                                  <div class="step-box" id="info-box-space">
                                    <p>If you chose to add some <dcode>Model's Name</dcode> inside your automated tweets, you have the ability here to add some wrappers, if you don't add any, none will be added. Note that Model's name will be added at the beginning of each tweet message after name wrappers.</p>
                                    <p>Keep your model's name wrappers <dcode>under 16 characters</dcode>. Name wrappers over that limit will not be added to the database. Use this <a href="http://www.javascriptkit.com/script/script2/charcount.shtml" target="_blank">tool</a> to count characters.</p>
                                    <p>Here's a list of example of wrappers:</p>
                                      <ul>
                                        <li>Hey I'm</li>
                                        <li>Hello I'm back</li>
                                        <li>Hello my name is</li>
                                      </ul>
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

    		              <!-- Start Add Name Wrapper Button
                            ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                            <div class="panel-zone panel-default">
                              <div class="panel-zone-body">
                                <div class="form-group" id="button-block">
                                  <button class="btn btn-custom-blue btn-lg btn-block" type="submit">Add Model Name Wrapper</button>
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
                        <strong>Success!</strong> The selected model name wrapper(s) have successfully been deleted.</ br>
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
                    <form method="POST" name="listform" action="name_wrapper.php?action=1" id="listform">
                     <input value="action_set" type="hidden" name="form_action">
                      <table class="table table-bordered table-condensed" id="sites-display">
                        <thead>
                          <tr class="table-websites">
                            <th>#</th>
                            <th><span class="glyphicon glyphicon-ok glyphs-min-space"></span></th>
                            <th>Name Wrapper</th>
                          </tr>
                        </thead>
                        <tbody>
                        <?php build_tweet_name_wrapper_table($start_from, $current_page); ?>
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
                Are you sure you want to <strong>delete </strong><br />the selected model name wrappers?
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-custom-black" data-dismiss="modal">Cancel</button>
              <button onClick="return SetConfirmAction('Delete')" class="btn btn-custom-blue btn-size-large" type="button">Delete</button>
            </div>
          </div>
        </div>
      </div>