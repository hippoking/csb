      <div class="admin-box-zones-code-top">
        <div class="panel-view-zones panel-default-view-zones">
          <div class="panel-heading-view-zones">
            <div class="view-zone-max-url">
              <span class="glyphicon glyphicon-th max-glyphicon-space"></span>&nbsp; <strong>Admin &raquo; Configuration &raquo; Twitter Settings</strong>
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
                <li class="<?php if(!isset($_GET['added']) && !isset($_GET['updated']) && !isset($_GET['edited']) && !isset($_GET['deleted'])) {echo 'active';} ?>"><a href="#box" data-toggle="tab">App</a></li>
                <li class="<?php if(isset($_GET['updated']) && $_GET['updated'] == '1' || isset($_GET['added']) && $_GET['added'] == '1') {echo 'active';} ?>"><a href="#table" data-toggle="tab">Settings</a></li>
                <li class="<?php if(isset($_GET['edited']) && $_GET['edited'] == '1') {echo 'active';} ?>"><a href="#edit-account" data-toggle="tab">Edit</a></li>
                <li class="<?php if(isset($_GET['deleted']) && $_GET['deleted'] == '1') {echo 'active';} ?>"><a href="#delete-account" data-toggle="tab">Delete</a></li>
              </ul>
              <div class="tab-content">
                <div class="tab-pane <?php if(!isset($_GET['added']) && !isset($_GET['updated']) && !isset($_GET['edited']) && !isset($_GET['deleted'])) {echo 'active';} ?>" id="box">
                  <div class="admin-box-blacklist">

    	             <!-- Start Twitter Form
                    ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                    <form method="post" id="twitter-auth" class="form-horizontal" role="form">
                      <input type="hidden" name="add" value="1" />
                      <div class="admin-box-panel-wrapper" id="create-campaigns-panel">
                        <div class="panel panel-primary">
                          <div class="panel-titles-heading-wrap">
                            <div class="panel-zone-header-icon">
                              <span class="panel-zone-header-addon"><span class="glyphicon glyphicon-edit"></span></span>
                            </div>
                            <div class="panel-sidebar-title">
                              <h5>Application Details</h5> 
                            </div>
                          </div>
                          <div class="panel-body">

                            <!-- Start Twitter Details
                            ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                            <div class="panel-zone-reset panel-default">
                              <div class="panel-zone-reset-body">
                                <div class="form-group">
                                  <label for="accountName">Account Name</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Enter an account name, it can be anything."></span></span>
  		                      <input type="text" name="account_name" id="accountName" class="form-control input-sm" placeholder="Enter an account name" value="<?php if (isset($editdata['account_name'])){ echo $editdata['account_name']; } ?>">
    	                           </div>
                                </div>
                                <div class="form-group">
                                  <label for="accountProxy">Proxy (optionnal)</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="If you will add more than one Twitter account you will need to use proxies. We don't support user, password proxies. Only proxies authorized by IP like IP:PORT in this format: xxx.xxx.xxx.xxx:xxx"></span></span>
  		                      <input type="text" name="account_proxy" id="accountProxy" class="form-control input-sm" placeholder="Enter a proxy for this account" value="<?php if (isset($editdata['account_proxy'])){ echo $editdata['account_proxy']; } ?>">
    	                           </div>
                                </div>
                              </div>
                            </div>
                            <div class="panel-zone-reset panel-default" id="panel-spacer">
                              <div class="panel-zone-reset-body">
                                <div class="form-group">
                                  <div class="step-box" id="info-box-space-first">
                                    <p><b>1. Register this site as an application on <a href="https://apps.twitter.com/app/new/" target="_blank">Twitter's application registration page</a></b></p>
                                    <p>If you're not currently logged in to Twitter, please log-in now to the account you want associated with this site.</p>
                                    <p>- Your Application <dcode>Name</dcode> can't include the word "Twitter".</p>
                                    <p>- Your Application <dcode>Description</dcode> can be anything you want.</p>
                                    <p>- The <dcode>WebSite</dcode> and <dcode>Callback URL</dcode> should be http://<?php echo $host_name; ?></p>
                                    <p><b>2. Switch to the "Permissions" tab in Twitter apps</b></p>
                                    <p>- Select <dcode>"Read and Write"</dcode> for the Application <dcode>Type</dcode>.</p>
                                    <p>- Update the application settings.</p>
                                    <p><b>3. Switch to the Keys and Access Tokens tab and regenerate your consumer key and secret, then create your access token.</b></p>
                                    <p>- Copy your <dcode>API key</dcode> and <dcode>API secret</dcode> from the "Application Settings" section.</p>
                                    <p>- Copy your <dcode>Access token</dcode> and <dcode>Access token secret</dcode> from the "Your Access Token" section.</p>
                                  </div>
                                </div>
                                <div class="form-group">
                                  <label for="apiKey">API Key</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Enter your API key."></span></span>
  		                      <input type="text" name="api_key" id="apiKey" class="form-control input-sm" placeholder="Enter your API key" value="<?php if (isset($editdata['api_key'])){ echo $editdata['api_key']; } ?>">
    	                           </div>
                                </div>
                                <div class="form-group">
                                  <label for="apiSecret">API Secret</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Enter your API Secret."></span></span>
  		                      <input type="text" name="api_secret" id="apiSecret" class="form-control input-sm" placeholder="Enter your API Secret" value="<?php if (isset($editdata['api_secret'])){ echo $editdata['api_secret']; } ?>">
    	                           </div>
                                </div>
                                <div class="form-group">
                                  <div class="step-box" id="info-box-space">
                                    <p><b>4. Copy and paste your Access Token and Access Token Secret into the fields below</b></p>
                                    <p>If the Access Level for your Access Token is not <dcode>"Read and write"</dcode>, you must return to step 2 and generate a new Access Token..</p>
                                  </div>
                                </div>
                                <div class="form-group">
                                  <label for="accessToken">Access Token</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Enter your Access Token."></span></span>
  		                      <input type="text" name="access_token" id="accessToken" class="form-control input-sm" placeholder="Enter your Access Token" value="<?php if (isset($editdata['access_token'])){ echo $editdata['access_token']; } ?>">
    	                           </div>
                                </div>
                                <div class="form-group">
                                  <label for="accessTokenSecret">Access Token Secret</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Enter your Access Token Secret."></span></span>
  		                      <input type="text" name="access_token_secret" id="accessTokenSecret" class="form-control input-sm" placeholder="Enter your Access Token Secret" value="<?php if (isset($editdata['access_token_secret'])){ echo $editdata['access_token_secret']; } ?>">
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

    		              <!-- Start Save Button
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
                <div class="tab-pane <?php if(isset($_GET['updated']) && $_GET['updated'] == '1' || isset($_GET['added']) && $_GET['added'] == '1') {echo 'active';} ?>" id="table">
                  <div class="admin-box-blacklist">
                    <?php if (!isset($errormessage) && isset($_GET['added']) && $_GET['added'] == '1'){?>
                    <div id="alert-box" class="alert-custom alert-success fade in" role="alert">
                      <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                      <div id="error-list-box">
                        <strong>Success!</strong> Your Twitter App connection was successfully verified and added.</ br>
                      </div>
                    </div>
                    <?php } else if (!isset($errormessage) && isset($_GET['updated']) && $_GET['updated'] == '1'){ ?>
                    <div id="alert-box" class="alert-custom alert-success fade in" role="alert">
                      <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                      <div id="error-list-box">
                        <strong>Success!</strong> Your Twitter settings were successfully added.</ br>
                      </div>
                    </div>
                    <?php } ?>
                    <form method="post" id="twitter-settings" class="form-horizontal" role="form">
                    <input type="hidden" name="update" value="1" />
	             <input type='hidden' name='side_id' value='<?php echo $site_id; ?>' />
                      <div class="admin-box-panel-wrapper" id="receive-funds-bottom-panel">
                        <div class="panel panel-primary">
                          <div class="panel-titles-heading-wrap">
                            <div class="panel-zone-header-icon">
                              <span class="panel-zone-header-addon"><span class="glyphicon glyphicon-edit"></span></span>
                            </div>
                            <div class="panel-sidebar-title">
                              <h5>Settings Details</h5> 
                            </div>
                          </div>
                          <div class="panel-body">

                            <!-- Start Twitter Details
                            ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                            <div class="panel-zone-reset panel-default">
                              <div class="panel-zone-reset-body">
                                <div class="form-group">
                                  <label for="selectAccount">Account</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="The account is automatically in step 2 of adding an account."></span></span>
                                    <select name="select_account" id="selectAccount" class="form-control input-sm" disabled>
                                      <?php if (!isset($editdata['select_account'])){$editdata['select_account']='';} get_twitter_account_dropdown($_GET['id']); ?>
                                    </select>
    	                           </div>
                                </div>
                              </div>
                            </div>
                            <div class="panel-zone-reset panel-default" id="panel-spacer">
                              <div class="panel-zone-reset-body">
                                <div class="form-group">
                                  <label for="bitlyApiKey">ShortyLinks API Key</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Enter your ShortyLinks API Key."></span></span>
  		                      <input type="text" name="bitly_api_key" id="bitlyApiKey" class="form-control input-sm" placeholder="Enter your ShortyLinks API Key" value="<?php if (isset($editdata['bitly_api_key'])){ echo $editdata['bitly_api_key']; } ?>">
    	                           </div>
                                  <div class="step-box" id="info-box-space">
                                    <p>You need to have an account with ShortyLinks.net to continue, if you don't have one please open one now <a href="http://shortylinks.net/" target="_blank"><b>here</b></a>, it's free. Shortylinks.net will never ban any cam site and offer the possibility (optional) to show interstitial ads before the redirect to earn more from your adult shorten links.</p>
                                    <p>Once you have registered, you will find your API key in the dashboard, ie: <dcode>Your secret signature token for the API:  abcdef12345<dcode></p>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div class="panel-zone-reset panel-default" id="panel-spacer">
                              <div class="panel-zone-reset-body">
                                <div class="form-group">
                                  <label for="tweetByModels">Tweet By Models (Only from your list)</label>
                                  <div class="input-group" id="custom-group-addon">
    	                            <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you want to tweet by models for this account."></span></span>
                                    <select name="tweet_by_models" id="tweetByModels" class="form-control input-sm">
		                        <option <?php if (isset($editdata['tweet_by_models']) && $editdata['tweet_by_models']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		                        <option <?php if (isset($editdata['tweet_by_models']) && $editdata['tweet_by_models']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                                    </select>
    	                           </div>
                                </div>
                                <div class="form-group">
                                  <label for="tweetFrequency">Max. Tweet Frequency</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose a maximum Tweet frequency."></span></span>
                                    <select name="tweet_frequency" id="tweetFrequency" class="form-control input-sm">
		                        <option value=''>- Select Tweet Frequency -</option>
		                        <option <?php if (isset($editdata['tweet_frequency']) && $editdata['tweet_frequency']=='4'){echo 'selected="selected"'; } ?> value="4">1 every min.</option>
		                        <option <?php if (isset($editdata['tweet_frequency']) && $editdata['tweet_frequency']=='5'){echo 'selected="selected"'; } ?> value="5">1 every 2 min.</option>
		                        <option <?php if (isset($editdata['tweet_frequency']) && $editdata['tweet_frequency']=='6'){echo 'selected="selected"'; } ?> value="6">1 every 3 min.</option>
		                        <option <?php if (isset($editdata['tweet_frequency']) && $editdata['tweet_frequency']=='7'){echo 'selected="selected"'; } ?> value="7">1 every 4 min.</option>
		                        <option <?php if (isset($editdata['tweet_frequency']) && $editdata['tweet_frequency']=='8'){echo 'selected="selected"'; } ?> value="8">1 every 5 min.</option>
		                        <option <?php if (isset($editdata['tweet_frequency']) && $editdata['tweet_frequency']=='9'){echo 'selected="selected"'; } ?> value="9">1 every 6 min.</option>
		                        <option <?php if (isset($editdata['tweet_frequency']) && $editdata['tweet_frequency']=='10'){echo 'selected="selected"'; } ?> value="10">1 every 7 min.</option>
		                        <option <?php if (isset($editdata['tweet_frequency']) && $editdata['tweet_frequency']=='11'){echo 'selected="selected"'; } ?> value="11">1 every 8 min.</option>
		                        <option <?php if (isset($editdata['tweet_frequency']) && $editdata['tweet_frequency']=='12'){echo 'selected="selected"'; } ?> value="12">1 every 9 min.</option>
		                        <option <?php if (isset($editdata['tweet_frequency']) && $editdata['tweet_frequency']=='13'){echo 'selected="selected"'; } ?> value="13">1 every 10 min.</option>
		                        <option <?php if (isset($editdata['tweet_frequency']) && $editdata['tweet_frequency']=='14'){echo 'selected="selected"'; } ?> value="14">1 every 11 min.</option>
		                        <option <?php if (isset($editdata['tweet_frequency']) && $editdata['tweet_frequency']=='15'){echo 'selected="selected"'; } ?> value="15">1 every 12 min.</option>
		                        <option <?php if (isset($editdata['tweet_frequency']) && $editdata['tweet_frequency']=='16'){echo 'selected="selected"'; } ?> value="16">1 every 13 min.</option>
		                        <option <?php if (isset($editdata['tweet_frequency']) && $editdata['tweet_frequency']=='17'){echo 'selected="selected"'; } ?> value="17">1 every 14 min.</option>
		                        <option <?php if (isset($editdata['tweet_frequency']) && $editdata['tweet_frequency']=='18'){echo 'selected="selected"'; } ?> value="18">1 every 15 min.</option>
		                        <option <?php if (isset($editdata['tweet_frequency']) && $editdata['tweet_frequency']=='19'){echo 'selected="selected"'; } ?> value="19">1 every 16 min.</option>
		                        <option <?php if (isset($editdata['tweet_frequency']) && $editdata['tweet_frequency']=='20'){echo 'selected="selected"'; } ?> value="20">1 every 17 min.</option>
		                        <option <?php if (isset($editdata['tweet_frequency']) && $editdata['tweet_frequency']=='21'){echo 'selected="selected"'; } ?> value="21">1 every 18 min.</option>
		                        <option <?php if (isset($editdata['tweet_frequency']) && $editdata['tweet_frequency']=='22'){echo 'selected="selected"'; } ?> value="22">1 every 19 min.</option>
		                        <option <?php if (isset($editdata['tweet_frequency']) && $editdata['tweet_frequency']=='23'){echo 'selected="selected"'; } ?> value="23">1 every 20 min.</option>
		                        <option <?php if (isset($editdata['tweet_frequency']) && $editdata['tweet_frequency']=='24'){echo 'selected="selected"'; } ?> value="24">1 every 30 min.</option>
		                        <option <?php if (isset($editdata['tweet_frequency']) && $editdata['tweet_frequency']=='25'){echo 'selected="selected"'; } ?> value="25">1 every 40 min.</option>
		                        <option <?php if (isset($editdata['tweet_frequency']) && $editdata['tweet_frequency']=='26'){echo 'selected="selected"'; } ?> value="26">1 every 50 min.</option>
		                        <option <?php if (isset($editdata['tweet_frequency']) && $editdata['tweet_frequency']=='27'){echo 'selected="selected"'; } ?> value="27">1 every 60 min.</option>
		                        <option <?php if (isset($editdata['tweet_frequency']) && $editdata['tweet_frequency']=='28'){echo 'selected="selected"'; } ?> value="28">1 every 2 hrs.</option>
		                        <option <?php if (isset($editdata['tweet_frequency']) && $editdata['tweet_frequency']=='29'){echo 'selected="selected"'; } ?> value="29">1 every 3 hrs.</option>
		                        <option <?php if (isset($editdata['tweet_frequency']) && $editdata['tweet_frequency']=='30'){echo 'selected="selected"'; } ?> value="30">1 every 4 hrs.</option>
		                        <option <?php if (isset($editdata['tweet_frequency']) && $editdata['tweet_frequency']=='31'){echo 'selected="selected"'; } ?> value="31">1 every 5 hrs.</option>
		                        <option <?php if (isset($editdata['tweet_frequency']) && $editdata['tweet_frequency']=='32'){echo 'selected="selected"'; } ?> value="32">1 every 6 hrs.</option>
                                    </select>
    	                           </div>
                                  <div class="step-box" id="info-box-space">
                                    <p><span class="glyphicon glyphicon-flag"></span>&nbsp; Don't start Tweeting every 15 sec. right away, your account will be flagged as spam pretty quickly. We recommend your start with a few Tweets per hour and raise the frequency over time. To quickly get followers you should also get a Twitter Follow Bot, they're cheap, do a good job and can manage unlimited number of accounts.</p>
                                  </div>
                                </div>
                                <div class="form-group">
                                  <label for="imageRatio">Post Image Ratio</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose a Post Image ratio. If you select 'Once every 2 tweets', this script will tweet once with an image and once with no image. We recommand you don't always post with images, just behave as a normal user."></span></span>
                                    <select name="image_ratio" id="imageRatio" class="form-control input-sm">
		                        <option value=''>- Select Image Ratio -</option>
		                        <option <?php if (isset($editdata['image_ratio']) && $editdata['image_ratio']=='0'){echo 'selected="selected"'; } ?> value="0">No image</option>
		                        <option <?php if (isset($editdata['image_ratio']) && $editdata['image_ratio']=='1'){echo 'selected="selected"'; } ?> value="1">Every tweet</option>
		                        <option <?php if (isset($editdata['image_ratio']) && $editdata['image_ratio']=='2'){echo 'selected="selected"'; } ?> value="2">Once every 2 tweets</option>
		                        <option <?php if (isset($editdata['image_ratio']) && $editdata['image_ratio']=='3'){echo 'selected="selected"'; } ?> value="3">Once every 3 tweets</option>
		                        <option <?php if (isset($editdata['image_ratio']) && $editdata['image_ratio']=='4'){echo 'selected="selected"'; } ?> value="4">Once every 4 tweets</option>
		                        <option <?php if (isset($editdata['image_ratio']) && $editdata['image_ratio']=='5'){echo 'selected="selected"'; } ?> value="5">Once every 5 tweets</option>
		                        <option <?php if (isset($editdata['image_ratio']) && $editdata['image_ratio']=='6'){echo 'selected="selected"'; } ?> value="6">Once every 6 tweets</option>
		                        <option <?php if (isset($editdata['image_ratio']) && $editdata['image_ratio']=='7'){echo 'selected="selected"'; } ?> value="7">Once every 7 tweets</option>
		                        <option <?php if (isset($editdata['image_ratio']) && $editdata['image_ratio']=='8'){echo 'selected="selected"'; } ?> value="8">Once every 8 tweets</option>
		                        <option <?php if (isset($editdata['image_ratio']) && $editdata['image_ratio']=='9'){echo 'selected="selected"'; } ?> value="9">Once every 9 tweets</option>
		                        <option <?php if (isset($editdata['image_ratio']) && $editdata['image_ratio']=='10'){echo 'selected="selected"'; } ?> value="10">Once every 10 tweets</option>
                                    </select>
    	                           </div>
                                  <div class="step-box" id="info-box-space">
                                    <p><span class="glyphicon glyphicon-flag"></span>&nbsp; Please note that an image is counting for 23 characters.</p>
                                  </div>
                                </div>
                              </div>
                            </div>
			           <?php 
					if ($site_id == 1){
       					$cam_site_domain = 'Chaturbate.com';
					} 
					else if ($site_id == 2){
       					$cam_site_domain = 'Bongacams.com';
					} 
					else if ($site_id == 3){
       					$cam_site_domain = 'Livejasmin.com';
					} 
					else if ($site_id == 5){
       					$cam_site_domain = 'Streamate.com';
					} 
					else if ($site_id == 7){
       					$cam_site_domain = 'Xlovecam.com';
					}
					else if ($site_id == 8){
       					$cam_site_domain = 'Streamen.com';
					}
					else if ($site_id == 9){
       					$cam_site_domain = 'Tsmate.com';
					}
					else if ($site_id == 10){
       					$cam_site_domain = 'Cameraboys.com';
					}
					else if ($site_id == 11){
       					$cam_site_domain = 'Mytrannycams.com';
					}
					else if ($site_id == 12){
       					$cam_site_domain = 'Maturescam.com';
					}
					else if ($site_id == 13){
       					$cam_site_domain = 'Livesexasian.com';
					}
					else if ($site_id == 14){
       					$cam_site_domain = 'Camsoda.com';
					}
					else if ($site_id == 15){
       					$cam_site_domain = 'Stripchat.com';
					}
				    ?>
                            <div class="panel-zone-reset panel-default" id="panel-spacer">
                              <div class="panel-zone-reset-body">
                                <div class="form-group">
                                  <label for="twitterTraffic">Send Trafic To</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose where you want to send the traffic from your tweets."></span></span>
                                    <select name="select_twitter_traffic" onchange="if (this.options[this.selectedIndex].value=='4'){show_one();} else {show_two();}" id="twitterTraffic" class="form-control input-sm">
		                        <option <?php if (isset($editdata['select_twitter_traffic']) && $editdata['select_twitter_traffic']==1){echo 'selected="selected"'; } ?> value="1">Send to <?php echo $cam_site_domain; ?> / white label</option>
		                        <option <?php if (isset($editdata['select_twitter_traffic']) && $editdata['select_twitter_traffic']==2){echo 'selected="selected"'; } ?> value="2">Send to this site gallery pages</option>
		                        <option <?php if (isset($editdata['select_twitter_traffic']) && $editdata['select_twitter_traffic']==3){echo 'selected="selected"'; } ?> value="3">Send to this site index page</option>
		                        <option <?php if (isset($editdata['select_twitter_traffic']) && $editdata['select_twitter_traffic']==4){echo 'selected="selected"'; } ?> value="4">Send to a custom URL</option>
                                    </select>
    	                           </div>
                                  <div class="step-box" id="info-box-space">
                                    <p><span class="glyphicon glyphicon-flag"></span>&nbsp; Please note that if you choose to continually send your Twitter traffic to this site index page only or to a custom URL only without mixing other links on your Twitter account it may get flagged as spam because you are always posting the same link in your tweets.</p>
                                    <p>An easy way to mix your links is to create multiple accounts right here using the same Twitter account settings while sending to different links at different time.</p>
                                  </div>
                                </div>
                                <div id="div_custom_url" style="display:none;">
                                  <div class="form-group">
                                    <label for="customUrl">Custom Url</label>
                                    <div class="input-group" id="custom-group-addon">
    	                               <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Enter a custom URL"></span></span>
  		                        <input type="text" name="custom_url" id="customUrl" class="form-control input-sm" placeholder="Enter a custom URL" value="<?php if (isset($editdata['custom_url'])){ echo $editdata['custom_url']; } ?>">
    	                             </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div class="panel-zone-reset panel-default" id="panel-spacer">
                              <div class="panel-zone-reset-body">
                                <div class="form-group">
                                  <label>Categories</label>
                                </div>
                                <div class="form-group">
                                  <div class="col-sm-6">
                                    <div class="sidebar-sources-button-sec">
                                      <a type="button" id="checkAllCategoriesT" class="btn-go btn-custom-blue-dark btn-block" href="javascript:void(0);">All Categories</a>
                                    </div>
                                  </div>
                                  <div class="col-sm-6">
                                    <div class="sidebar-sources-button-sec">
                                      <a type="button" id="uncheckAllCategoriesT" class="btn-go btn-custom-blue-green btn-block" href="javascript:void(0);">Customize</a>
                                    </div>
                                  </div>
                                </div>
                                <div class="form-group" id="categoryTargetingTable">
                                  <div class="col-sm-12">
                                    <div class="scrollbox-campaigns-categories" id="mainstream_categories">
                                      <table>
                                        <?php if (!isset($editdata['categories_val_t'])){$editdata['categories_val_t']='';} list_categories_t($editdata['categories_val_t'], $site_id); ?>
                                      </table>
                                    </div>
                                  </div>
                                </div>
                                <div class="step-box" id="info-box-space">
                                  <p><span class="glyphicon glyphicon-flag"></span>&nbsp;Select the categories you wish to use for your Twitter account. You are limited by the categories you chose in settings.</p>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="admin-box-panel-wrapper-2 receive-funds-button-panel">
                        <div class="panel panel-primary">
                          <div class="panel-body">

    		              <!-- Start Save Button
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
                    </form>
                  </div>
                </div>
                <div class="tab-pane <?php if(isset($_GET['edited']) && $_GET['edited'] == '1') {echo 'active';} ?>" id="edit-account">
                  <div class="admin-box-blacklist">
                    <?php if (!isset($errormessage) && isset($_GET['edited']) && $_GET['edited'] == '1'){?>
                    <div id="alert-box" class="alert-custom alert-success fade in" role="alert">
                      <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                      <div id="error-list-box">
                        <strong>Success!</strong> The selected account has successfully been edited.</ br>
                      </div>
                    </div>
                    <?php } ?>

    	             <!-- Start Twitter Form
                    ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                    <form method="post" id="twitter-edit" class="form-horizontal" role="form">
                      <input type="hidden" name="edit" value="1" />
                      <div class="admin-box-panel-wrapper" id="create-campaigns-panel">
                        <div class="panel panel-primary">
                          <div class="panel-titles-heading-wrap">
                            <div class="panel-zone-header-icon">
                              <span class="panel-zone-header-addon"><span class="glyphicon glyphicon-edit"></span></span>
                            </div>
                            <div class="panel-sidebar-title">
                              <h5>Account Details</h5> 
                            </div>
                          </div>
                          <div class="panel-body">

                            <!-- Start Twitter Details
                            ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                            <div class="panel-zone-reset panel-default">
                              <div class="panel-zone-reset-body">
                                <div class="form-group">
                                  <label for="accountId">Select Account</label>
                                  <div class="input-group" id="custom-group-addon">
                                    <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Select an account to display."></span></span>
                                    <select name="account_id" id="accountId" class="form-control input-sm">
                                      <?php  if (!isset($editdata['account_id'])){$editdata['account_id']='';} get_twitter_account_dropdown($editdata['account_id']); ?>
                                    </select>
                                    <span class="input-group-btn">
                                      <input onclick="display_account();" id="show-test-button" class="btn btn-custom-blue adp-button" value="Display" />
                                    </span>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div class="panel-zone-reset panel-default" id="panel-spacer">
                              <div class="panel-zone-reset-body">
                                <div class="form-group">
                                  <label for="editAccountProxy">Proxy</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		                      <input type="text" name="edit_account_proxy" id="editAccountProxy" class="form-control input-sm" value="<?php if (isset($editdata['edit_account_proxy'])){ echo $editdata['edit_account_proxy']; } ?>">
    	                           </div>
                                </div>
                                <div class="form-group">
                                  <label for="editApiKey">API Key</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		                      <input type="text" name="edit_api_key" id="editApiKey" class="form-control input-sm" value="<?php if (isset($editdata['edit_api_key'])){ echo $editdata['edit_api_key']; } ?>">
    	                           </div>
                                </div>
                                <div class="form-group">
                                  <label for="editApiSecret">API Secret</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		                      <input type="text" name="edit_api_secret" id="editApiSecret" class="form-control input-sm" value="<?php if (isset($editdata['edit_api_secret'])){ echo $editdata['edit_api_secret']; } ?>">
    	                           </div>
                                </div>
                                <div class="form-group">
                                  <label for="editAccessToken">Access Token</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		                      <input type="text" name="edit_access_token" id="editAccessToken" class="form-control input-sm" value="<?php if (isset($editdata['edit_access_token'])){ echo $editdata['edit_access_token']; } ?>">
    	                           </div>
                                </div>
                                <div class="form-group">
                                  <label for="editAccessTokenSecret">Access Token Secret</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		                      <input type="text" name="edit_access_token_secret" id="editAccessTokenSecret" class="form-control input-sm" value="<?php if (isset($editdata['edit_access_token_secret'])){ echo $editdata['edit_access_token_secret']; } ?>">
    	                           </div>
                                </div>
                                <div class="form-group">
                                  <label for="editBitlyApiKey">ShortyLinks API Key</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
  		                      <input type="text" name="edit_bitly_api_key" id="editBitlyApiKey" class="form-control input-sm" value="<?php if (isset($editdata['edit_bitly_api_key'])){ echo $editdata['edit_bitly_api_key']; } ?>">
    	                           </div>
                                </div>
                                <div class="form-group">
                                  <label for="editTweetByModels">Tweet By Models</label>
                                  <div class="input-group" id="custom-group-addon">
    	                            <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you want to tweet by models for this account."></span></span>
                                    <select name="edit_tweet_by_models" id="editTweetByModels" class="form-control input-sm">
		                        <option value=''></option>
		                        <option <?php if (isset($editdata['edit_tweet_by_models']) && $editdata['edit_tweet_by_models']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		                        <option <?php if (isset($editdata['edit_tweet_by_models']) && $editdata['edit_tweet_by_models']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                                    </select>
    	                           </div>
                                </div>
                                <div class="form-group">
                                  <label for="editTweetFrequency">Max. Tweet Frequency</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
                                    <select name="edit_tweet_frequency" id="editTweetFrequency" class="form-control input-sm">
		                        <option value=''></option>
		                        <option <?php if (isset($editdata['edit_tweet_frequency']) && $editdata['edit_tweet_frequency']=='4'){echo 'selected="selected"'; } ?> value="4">1 every min.</option>
		                        <option <?php if (isset($editdata['edit_tweet_frequency']) && $editdata['edit_tweet_frequency']=='5'){echo 'selected="selected"'; } ?> value="5">1 every 2 min.</option>
		                        <option <?php if (isset($editdata['edit_tweet_frequency']) && $editdata['edit_tweet_frequency']=='6'){echo 'selected="selected"'; } ?> value="6">1 every 3 min.</option>
		                        <option <?php if (isset($editdata['edit_tweet_frequency']) && $editdata['edit_tweet_frequency']=='7'){echo 'selected="selected"'; } ?> value="7">1 every 4 min.</option>
		                        <option <?php if (isset($editdata['edit_tweet_frequency']) && $editdata['edit_tweet_frequency']=='8'){echo 'selected="selected"'; } ?> value="8">1 every 5 min.</option>
		                        <option <?php if (isset($editdata['edit_tweet_frequency']) && $editdata['edit_tweet_frequency']=='9'){echo 'selected="selected"'; } ?> value="9">1 every 6 min.</option>
		                        <option <?php if (isset($editdata['edit_tweet_frequency']) && $editdata['edit_tweet_frequency']=='10'){echo 'selected="selected"'; } ?> value="10">1 every 7 min.</option>
		                        <option <?php if (isset($editdata['edit_tweet_frequency']) && $editdata['edit_tweet_frequency']=='11'){echo 'selected="selected"'; } ?> value="11">1 every 8 min.</option>
		                        <option <?php if (isset($editdata['edit_tweet_frequency']) && $editdata['edit_tweet_frequency']=='12'){echo 'selected="selected"'; } ?> value="12">1 every 9 min.</option>
		                        <option <?php if (isset($editdata['edit_tweet_frequency']) && $editdata['edit_tweet_frequency']=='13'){echo 'selected="selected"'; } ?> value="13">1 every 10 min.</option>
		                        <option <?php if (isset($editdata['edit_tweet_frequency']) && $editdata['edit_tweet_frequency']=='14'){echo 'selected="selected"'; } ?> value="14">1 every 11 min.</option>
		                        <option <?php if (isset($editdata['edit_tweet_frequency']) && $editdata['edit_tweet_frequency']=='15'){echo 'selected="selected"'; } ?> value="15">1 every 12 min.</option>
		                        <option <?php if (isset($editdata['edit_tweet_frequency']) && $editdata['edit_tweet_frequency']=='16'){echo 'selected="selected"'; } ?> value="16">1 every 13 min.</option>
		                        <option <?php if (isset($editdata['edit_tweet_frequency']) && $editdata['edit_tweet_frequency']=='17'){echo 'selected="selected"'; } ?> value="17">1 every 14 min.</option>
		                        <option <?php if (isset($editdata['edit_tweet_frequency']) && $editdata['edit_tweet_frequency']=='18'){echo 'selected="selected"'; } ?> value="18">1 every 15 min.</option>
		                        <option <?php if (isset($editdata['edit_tweet_frequency']) && $editdata['edit_tweet_frequency']=='19'){echo 'selected="selected"'; } ?> value="19">1 every 16 min.</option>
		                        <option <?php if (isset($editdata['edit_tweet_frequency']) && $editdata['edit_tweet_frequency']=='20'){echo 'selected="selected"'; } ?> value="20">1 every 17 min.</option>
		                        <option <?php if (isset($editdata['edit_tweet_frequency']) && $editdata['edit_tweet_frequency']=='21'){echo 'selected="selected"'; } ?> value="21">1 every 18 min.</option>
		                        <option <?php if (isset($editdata['edit_tweet_frequency']) && $editdata['edit_tweet_frequency']=='22'){echo 'selected="selected"'; } ?> value="22">1 every 19 min.</option>
		                        <option <?php if (isset($editdata['edit_tweet_frequency']) && $editdata['edit_tweet_frequency']=='23'){echo 'selected="selected"'; } ?> value="23">1 every 20 min.</option>
		                        <option <?php if (isset($editdata['edit_tweet_frequency']) && $editdata['edit_tweet_frequency']=='24'){echo 'selected="selected"'; } ?> value="24">1 every 30 min.</option>
		                        <option <?php if (isset($editdata['edit_tweet_frequency']) && $editdata['edit_tweet_frequency']=='25'){echo 'selected="selected"'; } ?> value="25">1 every 40 min.</option>
		                        <option <?php if (isset($editdata['edit_tweet_frequency']) && $editdata['edit_tweet_frequency']=='26'){echo 'selected="selected"'; } ?> value="26">1 every 50 min.</option>
		                        <option <?php if (isset($editdata['edit_tweet_frequency']) && $editdata['edit_tweet_frequency']=='27'){echo 'selected="selected"'; } ?> value="27">1 every 60 min.</option>
		                        <option <?php if (isset($editdata['edit_tweet_frequency']) && $editdata['edit_tweet_frequency']=='28'){echo 'selected="selected"'; } ?> value="28">1 every 2 hrs.</option>
		                        <option <?php if (isset($editdata['edit_tweet_frequency']) && $editdata['edit_tweet_frequency']=='29'){echo 'selected="selected"'; } ?> value="29">1 every 3 hrs.</option>
		                        <option <?php if (isset($editdata['edit_tweet_frequency']) && $editdata['edit_tweet_frequency']=='30'){echo 'selected="selected"'; } ?> value="30">1 every 4 hrs.</option>
		                        <option <?php if (isset($editdata['edit_tweet_frequency']) && $editdata['edit_tweet_frequency']=='31'){echo 'selected="selected"'; } ?> value="31">1 every 5 hrs.</option>
		                        <option <?php if (isset($editdata['edit_tweet_frequency']) && $editdata['edit_tweet_frequency']=='32'){echo 'selected="selected"'; } ?> value="32">1 every 6 hrs.</option>
                                    </select>
    	                           </div>
                                </div>
                                <div class="form-group">
                                  <label for="editImageRatio">Post Image Ratio</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
                                    <select name="edit_image_ratio" id="editImageRatio" class="form-control input-sm">
		                        <option value=''></option>
		                        <option <?php if (isset($editdata['edit_image_ratio']) && $editdata['edit_image_ratio']=='0'){echo 'selected="selected"'; } ?> value="0">No image</option>
		                        <option <?php if (isset($editdata['edit_image_ratio']) && $editdata['edit_image_ratio']=='1'){echo 'selected="selected"'; } ?> value="1">Every time</option>
		                        <option <?php if (isset($editdata['edit_image_ratio']) && $editdata['edit_image_ratio']=='2'){echo 'selected="selected"'; } ?> value="2">Once every 2 times</option>
		                        <option <?php if (isset($editdata['edit_image_ratio']) && $editdata['edit_image_ratio']=='3'){echo 'selected="selected"'; } ?> value="3">Once every 3 times</option>
		                        <option <?php if (isset($editdata['edit_image_ratio']) && $editdata['edit_image_ratio']=='4'){echo 'selected="selected"'; } ?> value="4">Once every 4 times</option>
		                        <option <?php if (isset($editdata['edit_image_ratio']) && $editdata['edit_image_ratio']=='5'){echo 'selected="selected"'; } ?> value="5">Once every 5 times</option>
		                        <option <?php if (isset($editdata['edit_image_ratio']) && $editdata['edit_image_ratio']=='6'){echo 'selected="selected"'; } ?> value="6">Once every 6 times</option>
		                        <option <?php if (isset($editdata['edit_image_ratio']) && $editdata['edit_image_ratio']=='7'){echo 'selected="selected"'; } ?> value="7">Once every 7 times</option>
		                        <option <?php if (isset($editdata['edit_image_ratio']) && $editdata['edit_image_ratio']=='8'){echo 'selected="selected"'; } ?> value="8">Once every 8 times</option>
		                        <option <?php if (isset($editdata['edit_image_ratio']) && $editdata['edit_image_ratio']=='9'){echo 'selected="selected"'; } ?> value="9">Once every 9 times</option>
		                        <option <?php if (isset($editdata['edit_image_ratio']) && $editdata['edit_image_ratio']=='10'){echo 'selected="selected"'; } ?> value="10">Once every 10 times</option>
                                    </select>
    	                           </div>
                                </div>
                              </div>
                            </div>
                            <div class="panel-zone-reset panel-default" id="panel-spacer">
                              <div class="panel-zone-reset-body">
                                <div class="form-group">
                                  <label for="edittwitterTraffic">Send Trafic To</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose where you want to send the traffic from your tweets."></span></span>
                                    <select name="edit_select_twitter_traffic" onchange="if (this.options[this.selectedIndex].value=='4'){show_three();} else {show_four();}" id="edittwitterTraffic" class="form-control input-sm">
		                        <option value=''></option>
		                        <option <?php if (isset($editdata['edit_select_twitter_traffic']) && $editdata['edit_select_twitter_traffic']==1){echo 'selected="selected"'; } ?> value="1">Send to <?php echo $cam_site_domain; ?> / white label</option>
		                        <option <?php if (isset($editdata['edit_select_twitter_traffic']) && $editdata['edit_select_twitter_traffic']==2){echo 'selected="selected"'; } ?> value="2">Send to this site gallery pages</option>
		                        <option <?php if (isset($editdata['edit_select_twitter_traffic']) && $editdata['edit_select_twitter_traffic']==3){echo 'selected="selected"'; } ?> value="3">Send to this site index page</option>
		                        <option <?php if (isset($editdata['edit_select_twitter_traffic']) && $editdata['edit_select_twitter_traffic']==4){echo 'selected="selected"'; } ?> value="4">Send to a custom URL</option>
                                    </select>
    	                           </div>
                                </div>
                                <div id="div_edit_custom_url" style="display:none;">
                                  <div class="form-group">
                                    <label for="editcustomUrl">Custom Url</label>
                                    <div class="input-group" id="custom-group-addon">
    	                               <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Enter a custom URL"></span></span>
  		                        <input type="text" name="edit_custom_url" id="editcustomUrl" class="form-control input-sm" placeholder="Enter a custom URL" value="<?php if (isset($editdata['custom_url'])){ echo $editdata['custom_url']; } ?>">
    	                             </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div class="panel-zone-reset panel-default" id="panel-spacer">
                              <div class="panel-zone-reset-body">
                                <div class="form-group">
                                  <label>Categories</label>
                                </div>
                                <div class="form-group">
                                  <div class="col-sm-6">
                                    <div class="sidebar-sources-button-sec">
                                      <a type="button" id="checkAllCategoriesTE" class="btn-go btn-custom-blue-dark btn-block" href="javascript:void(0);">All Categories</a>
                                    </div>
                                  </div>
                                  <div class="col-sm-6">
                                    <div class="sidebar-sources-button-sec">
                                      <a type="button" id="uncheckAllCategoriesTE" class="btn-go btn-custom-blue-green btn-block" href="javascript:void(0);">Customize</a>
                                    </div>
                                  </div>
                                </div>
                                <div class="form-group" id="categoryTargetingTable">
                                  <div class="col-sm-12">
                                    <div class="scrollbox-campaigns-categories" id="mainstream_categories">
                                      <table>
                                        <?php if (!isset($editdata['categories_val_te'])){$editdata['categories_val_te']='';} list_categories_te($editdata['categories_val_te'], $site_id); ?>
                                      </table>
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

    		              <!-- Start Save String Button
                            ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                            <div class="panel-zone panel-default">
                              <div class="panel-zone-body">
                                <div class="form-group" id="button-block">
                                  <button class="btn btn-custom-blue btn-lg btn-block" type="submit">Edit Settings</button>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </form><!-- /.form -->
                   </div>
                </div>
                <div class="tab-pane <?php if(isset($_GET['deleted']) && $_GET['deleted'] == '1') {echo 'active';} ?>" id="delete-account">
                  <div class="admin-box-blacklist">
                    <?php if (!isset($errormessage) && isset($_GET['deleted']) && $_GET['deleted'] == '1'){?>
                    <div id="alert-box" class="alert-custom alert-success fade in" role="alert">
                      <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                      <div id="error-list-box">
                        <strong>Success!</strong> The selected account has successfully been deleted.</ br>
                      </div>
                    </div>
                    <?php } ?>

    	             <!-- Start Twitter Form
                    ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                    <form method="post" id="twitter-delete" class="form-horizontal" role="form">
                      <input type="hidden" name="delete" value="1" />
                      <div class="admin-box-panel-wrapper" id="create-campaigns-panel">
                        <div class="panel panel-primary">
                          <div class="panel-titles-heading-wrap">
                            <div class="panel-zone-header-icon">
                              <span class="panel-zone-header-addon"><span class="glyphicon glyphicon-edit"></span></span>
                            </div>
                            <div class="panel-sidebar-title">
                              <h5>Account Details</h5> 
                            </div>
                          </div>
                          <div class="panel-body">

                            <!-- Start Twitter Details
                            ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                            <div class="panel-zone-reset panel-default">
                              <div class="panel-zone-reset-body">
                                <div class="form-group">
                                  <label for="deleteAccount">Accounts</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Select an account to delete."></span></span>
                                    <select name="delete_account" id="deleteAccount" class="form-control input-sm">
                                      <?php if (!isset($editdata['delete_account'])){$editdata['delete_account']='';} get_twitter_account_dropdown($editdata['delete_account']); ?>
                                    </select>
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
                                  <a class="btn btn-custom-blue btn-lg btn-block" data-toggle="modal" data-target=".sites-modal-sm5-delete-camp" role="button">Delete Account</a>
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
                Are you sure you want to <strong>delete </strong><br />the selected account?
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-custom-black" data-dismiss="modal">Cancel</button>
              <button onClick="return submit_form();" class="btn btn-custom-blue btn-size-large" type="button">Delete</button>
            </div>
          </div>
        </div>
      </div>