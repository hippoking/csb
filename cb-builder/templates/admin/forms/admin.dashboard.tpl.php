      <div class="admin-box-zones-code-top">
        <div class="panel-view-zones panel-default-view-zones">
          <div class="panel-heading-view-zones">
            <div class="view-zone-max-url">
              <span class="glyphicon glyphicon-th"></span>&nbsp;<strong>Admin &raquo; Dashboard</strong>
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
        <div class="col-xs-12 col-md-9" id="dashboard-box-body">
          <div class="admin-box-effect">
            <div class="panel-view-zones panel-default-view-zones">
              <div class="panel-heading-view-zones">
                <div class="panel-body">
                  <div id="dashboard-container">
                    <div class="row">
                      <div class="col-md-4"> 
                        <div class="dashboard-report-box">
                          <div class="pading-box">
                            <span class="box-value"><?php echo number_format($dashboard_report['total_models'], 0); ?></span>
                            Models
                          </div>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="dashboard-report-box">
                          <div class="pading-box">
                            <span class="box-value"><?php echo number_format($dashboard_report['total_online'], 0); ?> / <?php echo number_format($dashboard_report['total_online_tbm'], 0); ?></span>
                            Twitter Online
                          </div>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="dashboard-report-box">
                          <div class="pading-box">
                            <span class="box-value"><?php echo number_format($dashboard_report['total_tweet'], 0); ?></span>
                            Tweets
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-xs-12 col-md-9">
          <div class="admin-box-effect">

            <?php if (!isset($errormessage) && isset($_GET['updated']) && $_GET['updated'] == '1'){?>
            <div id="alert-box" class="alert-custom alert-success fade in" role="alert">
              <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
              <div id="error-list-box">
                <strong>Success!</strong> Your settings were successfully updated.</ br>
              </div>
            </div>
            <?php } ?>

            <div class="admin-box-panel-wrapper">
              <div class="panel panel-primary">
                <div class="panel-titles-heading-wrap">
                  <div class="panel-zone-header-icon">
                    <span class="panel-zone-header-addon"><span class="glyphicon glyphicon-edit"></span></span>
                  </div>
                  <div class="panel-sidebar-title">
                    <h5>Instructions</h5> 
                  </div>
                </div>
                <div class="panel-body">
                  <div class="panel-zone-reset panel-default">
                    <div class="panel-zone-reset-body">
                       <div class="notice-settings-info-top">
                         <p class="download-info" id="first-step-space"><span class="glyphicon glyphicon-flag"></span>&nbsp; You can follow <a href="http://www.roboscripts.net/documentation/" target="_blank"><strong>detailed instructions</strong></a> on how to set-up your script in our documentation section. Don&#39;t hesitate to contact our support team if you have any questions or need any help.</p>
		         </div>
                       <hr />
                       <p align="center"><a href="http://www.roboscripts.net/affiliates/" target="_blank"><img id="affiliate-img" src="assets/img/affiliate-b-1.png" /></a></p>
                       <hr />
                       <div class="notice-settings-info-top">
                         <p><i class="fa fa-flag" id="min-fa-space-pn-2"></i>&nbsp; We'd appreciate a link back to our site in the footer but it's up to you. You can also <a href="http://www.roboscripts.net/affiliates/" target="_blank"><strong>join our affiliate program</strong></a> and we'll add your affiliate ID in that link so you can earn money from referred customers.</p>
                       </div>
                       <hr />
                       <br />
                       <div class="row">
                       <div class="col-md-8 col-md-offset-2">
                       <form method="post" id="dashboard" class="form-horizontal" role="form">
                          <input type="hidden" name="update" value="1" />
                          <div class="form-group">
                            <label for="displayPow">Display Powered By RoboScripts</label>
                            <div class="input-group" id="custom-group-addon">
    	                       <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Select if your site is HTTPS or not."></span></span>
	                       <select name="display_powered_by" id="displayPow" class="form-control input-sm">
                                <option <?php if (isset($editdata['display_powered_by']) && $editdata['display_powered_by']==2){echo 'selected="selected"'; } ?> value="2">Yes</option>
                                <option <?php if (isset($editdata['display_powered_by']) && $editdata['display_powered_by']==1){echo 'selected="selected"'; } ?> value="1">No</option>
                              </select>
				</div>
                          </div>
                          <div class="form-group">
                            <label for="affiliateID">Your Affiliate ID</label>
                            <div class="input-group" id="custom-group-addon">
    	                       <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Enter your affiliate ID."></span></span>
  		                <input type="text" name="your_affiliate_id" id="affiliateID" class="form-control input-sm" placeholder="Enter your affiliate ID" value="<?php if (isset($editdata['your_affiliate_id'])){ echo $editdata['your_affiliate_id']; } ?>">
    	                     </div>
                          </div>
                          <br />
                          <div class="form-group" id="button-block">
                            <button class="btn btn-custom-blue btn-lg btn-block" type="submit">Save Settings</button>
                          </div>
                          <br />
		         </form>
                       </div>
                       </div>
                   </div>
                 </div>
                 <div class="panel-zone-reset panel-default" id="panel-spacer">
                    <div class="panel-zone-reset-body">
                      <div class="download-text-box">
                        <p class="step-title" id="first-step-space"><strong>Step 1:</strong> Settings</p>
                        <div class="step-box" id="p-icons">
                          <p>Click on <dcode>Configuration</dcode> in the left menu and then on <dcode>Settings</dcode> and follow the instructions.</p>
                          <p>Click on <dcode>Model Status</dcode> to disable / enable a particular model.</p>
                          <p>Click on <dcode>Tag Filtering</dcode> to display only models with certain tags on your site.</p>
                          <p>Click on <dcode>Cache System</dcode> to deliver cached files to your visitors.</p>
                          <p>Click on <dcode>Chimp Rewriter API</dcode> to enable the text spinner API and follow the instructions.</p>
                          <p><div class="max-instr-demo"><div class="input-group" id="custom-group-addon"><span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="More instructions."></span></span></div></div>
                          &nbsp;&nbsp;Remember to mouse over any of those symbols to get more instructions.</p>
                        </div>
                        <p class="step-title" id="step-space"><strong>Step 2:</strong> SEO</p>
                        <div class="step-box" id="step-space">
                          <p>Click on <dcode>SEO</dcode> in the left menu and then on the different sub-menus and follow the instructions.</p>
                        </div>
                        <p class="step-title" id="step-space"><strong>Step 3:</strong> Theme</p>
                        <div class="step-box" id="step-space">
                          <p>Click on <dcode>Theme</dcode> in the left menu and then on the different sub-menus and follow the instructions.</p>
                        </div>
                        <p class="step-title" id="step-space"><strong>Step 4:</strong> Banners / Ads</p>
                        <div class="step-box" id="step-space">
                          <p>Click on <dcode>Banners</dcode> in the left menu and then on <dcode>Manage</dcode> and follow the instructions.</p>
                        </div>
                        <p class="step-title" id="step-space"><strong>Step 5:</strong> Footer Links</p>
                        <div class="step-box" id="step-space">
                          <p>Click on <dcode>Footer Links</dcode> in the left menu and then on <dcode>Manage</dcode> and follow the instructions.</p>
                        </div>
                        <p class="step-title" id="step-space"><strong>Step 6:</strong> Twitter</p>
                        <div class="step-box">
                          <p>Click on <dcode>Twitter Settings</dcode> and follow the instructions.</p>
                          <p>Click on <dcode>Tweet by Models</dcode> if you wish to use that function and follow the instructions.</p>
                          <p>Click on <dcode>Hashtags</dcode> if you wish to use that function and follow the instructions.</p>
                          <p>Click on <dcode>Auto-Twitting</dcode> if you wish to use that function and follow the instructions.</p>
                          <p>Click on <dcode>Name Wrapper</dcode> if you wish to use that function and follow the instructions.</p>
                          <p>Click on <dcode>Invite Wrapper</dcode> if you wish to use that function and follow the instructions.</p>
                        </div>
                        <p class="step-title" id="step-space"><strong>Step 7:</strong> Text</p>
                        <div class="step-box" id="step-space">
                          <p>Click on <dcode>Text</dcode> in the left menu and then on <dcode>Gallery Names</dcode> and follow the instructions.</p>
                          <p>Repeat for <dcode>Gallery Content</dcode>, <dcode>Text Links for Gallery</dcode> and <dcode>Twitter Post</dcode> if you wish to use the fonctionnalities of the Cam Site Builder.</p>
                        </div>
                        <p class="step-title" id="step-space"><strong>Step 8:</strong> Cron Jobs</p>
                        <div class="step-box" id="step-space">
                          <p>Click on <dcode>Cron Jobs</dcode> in the left menu and then on <dcode>Commands</dcode> and grab the cron jobs commands and add them in your server's admin panel ie: Cpanel, DirectAdmin ....</p>
                          <p>Don't hesitate to ask our support team or your host if you need any help.</p>
                          <p>Once they are set up you can click on <dcode>Logs</dcode> and the on the <dcode>Cron Log</dcode> button to verify that this sript is running properly.</p>
                        </div>
                        <p class="step-title" id="step-space"><strong>Step 9:</strong> Statistics</p>
                        <div class="step-box" id="step-space">
                          <p>Click on <dcode>Statistics</dcode> in the left menu and then on <dcode>Report</dcode> to view the reports.</p>
                        </div>
                        <p class="step-title" id="step-space"><strong>Step 10:</strong> User</p>
                        <div class="step-box" id="step-space">
                          <p>Click on <dcode>User</dcode> in the left menu and then on <dcode>Credentials</dcode> and change the default user name and password.</p>
                        </div>
                        <p class="step-title" id="step-space"><strong>Step 11:</strong> Start / Stop - <b>Aggregator</b></p>
                        <div class="step-box" id="step-space">
                          <p>Click on <dcode>Start / Stop</dcode> in the left menu and then on <dcode>Aggregator</dcode> and at last on the <dcode>Start</dcode> green button. You can stop it by clicking the <dcode>Stop</dcode> red button.</p>
                          <p>Please note that if you have selected All Categories, it will take a few hours to go through them all on the first launch.</p>
                        </div>
                        <p class="step-title" id="step-space"><strong>Step 12:</strong> Start / Stop - <b>Content Creator</b></p>
                        <div class="step-box" id="step-space">
                          <p>Once you have inserted all the content in all the different sub-menus of <dcode>Text</dcode> you can click on <dcode>Start / Stop</dcode> in the left menu and then on <dcode>Content Creator</dcode> and at last on the <dcode>Start</dcode> green button. You can stop it by clicking the <dcode>Stop</dcode> red button.</p>
                          <p>Please take the time to verify that all the content you created is at your satisfaction by going to <dcode>Manage</dcode> in all the different sub-menus of <dcode>Text</dcode>.</p>
                          <p>You can delete the one you dont like and/or re-insert new text strings. Please note that any Gallery names, content or text links, once posted cannot be edited from this panel.</p>
                        </div>
                        <p class="step-title" id="step-space"><strong>Step 13:</strong> Start / Stop - <b>Twitter Poster</b></p>
                        <div class="step-box" id="step-space">
                          <p>Click on <dcode>Start / Stop</dcode> in the left menu and then on <dcode>Twitter Poster</dcode> and click on the <dcode>Start</dcode> green button. You can stop it by clicking the <dcode>Stop</dcode> red button.</p>
                          <p>You can see the number of tweets that have been posted in the upper blue statistical boxes on this page.</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>