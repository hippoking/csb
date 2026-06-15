      <div class="admin-box-zones-code-top">
        <div class="panel-view-zones panel-default-view-zones">
          <div class="panel-heading-view-zones">
            <div class="view-zone-max-url">
              <span class="glyphicon glyphicon-th max-glyphicon-space"></span>&nbsp; <strong>Admin &raquo; Configuration &raquo; Settings</strong>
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
            <?php if (!isset($errormessage) && isset($_GET['updated']) && $_GET['updated'] == '1'){?>
            <div id="alert-box" class="alert-custom alert-success fade in" role="alert">
              <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
              <div id="error-list-box">
                <strong>Success!</strong> Your settings were successfully updated.</ br>
              </div>
            </div>
            <?php } ?>

    	     <!-- Start Settings Form
            ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
            <form method="post" id="main-settings" class="form-horizontal" role="form">
            <input type="hidden" name="update" value="1" />
            <?php if ($site_id == 2 || $site_id == 5 || $site_id == 8 || $site_id == 9){ ?>
            <input type='hidden' name='program_type' value='1' />
            <?php } ?>
              <div class="admin-box-panel-wrapper" id="create-campaigns-panel">
                <div class="panel panel-primary">
                  <div class="panel-titles-heading-wrap">
                    <div class="panel-zone-header-icon">
                      <span class="panel-zone-header-addon"><span class="glyphicon glyphicon-edit"></span></span>
                    </div>
                    <div class="panel-sidebar-title">
                      <h5>Settings</h5> 
                    </div>
                  </div>
                  <div class="panel-body">

                  <?php

		    // Get cam site id
		    $cam_site = cb_cam_site_check();
		    if (!is_numeric($cam_site) || $cam_site < 1){
                      echo '<div class="alert-custom alert-danger fade in" role="alert">
                            <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                            <div id="error-list-box">
                            <strong>Warning!</strong> You need to select a cam site first, if its a MU install you need to select a Twitter Site.</ br>
                            </div>
                            </div>';
		    }
                  ?>

                    <!-- Start Settings Details
                    ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                      <div class="panel-zone-reset panel-default">
                        <div class="panel-zone-reset-body">
                          <div class="form-group">
                            <label for="currentUrl">Site URL</label>
                            <div class="input-group" id="custom-group-addon">
    	                       <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Enter your site URL without any backslash at the end ie: http://www.mydomain.com."></span></span>
  		                <input type="text" name="current_url" id="currentUrl" class="form-control input-sm" placeholder="Enter your site URL without any / at the end ie: http://www.mydomain.com" value="<?php if (isset($editdata['current_url'])){ echo $editdata['current_url']; } ?>">
    	                     </div>
                          </div>
                          <?php if ($site_id != 1 && $site_id != 7 || validate_mu_install()){ ?>
                          <div class="form-group">
                            <label for="isHttps">Your Site is HTTPS</label>
                            <div class="input-group" id="custom-group-addon">
    	                       <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Select if your site is HTTPS or not."></span></span>
	                       <select name="use_https" id="isHttps" class="form-control input-sm">
                                <option <?php if (isset($editdata['use_https']) && $editdata['use_https']=='0'){echo 'selected="selected"'; } ?> value="0">No</option>
                                <option <?php if (isset($editdata['use_https']) && $editdata['use_https']=='1'){echo 'selected="selected"'; } ?> value="1">Yes</option>
                              </select>
				</div>
                          </div>
			     <?php } ?>
                          <div class="form-group">
                            <label for="enableSubDirectory">Install in Sub-directory</label>
                            <div class="input-group" id="custom-group-addon">
    	                       <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you want to send traffic to your white label or to the streamate.com site."></span></span>
                              <select name="enable_sub_directory" onchange="if (this.options[this.selectedIndex].value=='1'){show_five();} else {show_six();}" id="subDirectory" class="form-control input-sm">
		                  <option <?php if (isset($editdata['enable_sub_directory']) && $editdata['enable_sub_directory']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		                  <option <?php if (isset($editdata['enable_sub_directory']) && $editdata['enable_sub_directory']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                              </select>
    	                     </div>
                          </div>
                          <div id="div_sub_directory" style="display:none;">
                            <div class="form-group">
                              <label for="subDirectoryFolder">Sub-Directory Folder</label>
                              <div class="input-group" id="custom-group-addon">
    	                         <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Enter your sub-directory folder ie: /directory"></span></span>
  		                  <input type="text" name="sub_directory_folder" id="subDirectoryFolder" class="form-control input-sm" placeholder="Enter your sub-directory folder ie: /directory" value="<?php if (isset($editdata['sub_directory_folder'])){ echo $editdata['sub_directory_folder']; } ?>">
    	                       </div>
                              <div class="step-box" id="info-box-space">
                                <p>Just make sure to modify this line in the <dcode>.htaccess</dcode> file:</p>
                                <p><dcode>RewriteRule ^cam/(.*)$ ./cam/index.php?url=$1</dcode></p>
                                <p>By changing it to:</p>
                                <p><dcode>RewriteRule ^cam/(.*)$ ./YOUR_SUB_DIRECTORY/cam/index.php?url=$1</dcode></p>
                              </div>
                            </div>
                          </div>
                          <div class="form-group">
                            <label for="galleryFolder">Gallery Folder</label>
                            <div class="input-group" id="custom-group-addon">
    	                       <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="The folder where the model's galleries will be displayed."></span></span>
  		                <input type="text" name="gallery_folder" id="galleryFolder" class="form-control input-sm" placeholder="Enter a gallery folder (optionnal)" value="<?php if (isset($editdata['gallery_folder'])){ echo $editdata['gallery_folder']; } ?>">
    	                     </div>
                            <div class="step-box" id="info-box-space">
                              <p>You can change the default <dcode>cam</dcode> folder to whatever you want.</p>
                              <p>Just make sure to modify this line in the <dcode>.htaccess</dcode> file:</p>
                              <p><dcode>RewriteRule ^cam/(.*)$ ./cam/index.php?url=$1</dcode></p>
                              <p>By changing the <dcode>cam</dcode> words by the name of the folder you want to use.</p>
                            </div>
                          </div>
                          <div class="form-group">
                            <label for="imageFolder">Image Folder</label>
                            <div class="input-group" id="custom-group-addon">
    	                       <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="The folder where all model's thumbnails will be saved."></span></span>
  		                <input type="text" name="image_folder" id="imageFolder" class="form-control input-sm" placeholder="Enter the image folder you created" value="<?php if (isset($editdata['image_folder'])){ echo $editdata['image_folder']; } ?>">
    	                     </div>
                            <div class="step-box" id="info-box-space">
                              <p>You can change the default <dcode>img</dcode> folder and its path with whatever you want.</p>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="panel-zone-reset panel-default" id="panel-spacer">
                        <div class="panel-zone-reset-body">
                          <div class="form-group">
                            <label for="tradeScript">Trade Script</label>
                            <div class="input-group" id="custom-group-addon">
    	                       <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="The outgoing URL of your trade script where traffic will be redirected before going to galleries."></span></span>
  		                <input type="text" name="trade_script" id="tradeScript" class="form-control input-sm" placeholder="Enter your trade script outgoing URL (optionnal)" value="<?php if (isset($editdata['trade_script'])){ echo $editdata['trade_script']; } ?>">
    	                     </div>
                            <div class="step-box" id="info-box-space">
                              <p>You will find a list of the most common trade scripts below. For updated outgoing URLs please consult your trade script manual. Replace the number <dcode>60</dcode> by whatever skim value you wish to use. The <dcode>#url#</dcode> string will be replaced by this script with the gallery URL.</p>
                            </div>
                          </div>
                          <div class="form-group">
                            <table class="table table-bordered table-condensed" id="sites-display">
                              <thead>
                                <tr class="table-websites">
                                  <th>Trade script</th>
                                  <th>Outgoing URL</th>
                                </tr>
                              </thead>
                                 <tbody>
                                      <tr>
                                        <td><div class="text-trade-scripts">SmartCJ</div></td>
                                        <td><div class="text-trade-scripts">/out.php?url=#url#&p=60</div></td>
                                      </tr>
                                      <tr>
                                        <td><div class="text-trade-scripts">Arrow Trader</div></td>
                                        <td><div class="text-trade-scripts">/cgi-bin/at/out.cgi?s=60&u=#url#</div></td>
                                      </tr>
                                      <tr>
                                        <td><div class="text-trade-scripts">Arrow Trader Core</div></td>
                                        <td><div class="text-trade-scripts">/cgi-bin/atc/out.cgi?s=60&u=#url#</div></td>
                                      </tr>
                                      <tr>
                                        <td><div class="text-trade-scripts">Arrow trader-extreme</div></td>
                                        <td><div class="text-trade-scripts">/cgi-bin/atx/out.cgi?s=60&u=#url#</div></td>
                                      </tr>
                                      <tr>
                                        <td><div class="text-trade-scripts">Trade Expert 2.2</div></td>
                                        <td><div class="text-trade-scripts">/cgi-bin/te/o.cgi?s=60&u=#url#</div></td>
                                      </tr>
                                      <tr>
                                        <td><div class="text-trade-scripts">Trade Expert 3.0</div></td>
                                        <td><div class="text-trade-scripts">/te3/out.php?s=60&u=#url#</div></td>
                                      </tr>
                                      <tr>
                                        <td><div class="text-trade-scripts">Crystal Trader</div></td>
                                        <td><div class="text-trade-scripts">/cgi-bin/crtr/out.cgi?s=60&u=#url#</div></td>
                                      </tr>
                                      <tr>
                                        <td><div class="text-trade-scripts">Trade Pulse</div></td>
                                        <td><div class="text-trade-scripts">/tp/out.php?p=60&url=#url#</div></td>
                                      </tr>
                                    </tbody>
                                  </table>
                                </div>
                              </div>
                            </div>
                            <?php if (!validate_mu_install()){ ?>
                            <div class="panel-zone-reset panel-default" id="panel-spacer">
                              <div class="panel-zone-reset-body">
                                <div class="form-group">
                                  <label for="affiliateUrl">Affiliate Code</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Enter your affiliate ID"></span></span>
  		                      <input type="text" name="affiliate_url" id="affiliateUrl" class="form-control input-sm" placeholder="Enter your affiliate ID" value="<?php if (isset($editdata['affiliate_url'])){ echo $editdata['affiliate_url']; } ?>">
    	                           </div>
			             <?php 
					if ($site_id == 1){
       					echo '<div class="step-box" id="info-box-space"><p>';
       					echo "<span class='glyphicon glyphicon-flag'></span>&nbsp; Go to your affiliate panel, click on <dcode>Linking Codes</dcode> and you will find your affiliate code in <dcode>&campaign=</dcode>, it's the group of letters/numbers in this URL parameter.";
						echo '</p></div>';
					} 
					else if ($site_id == 2){
       					echo '<div class="step-box" id="info-box-space"><p>';
       					echo "<span class='glyphicon glyphicon-flag'></span>&nbsp; Go to your affiliate panel, click on <dcode>PROMO TOOLS</dcode> then on <dcode>DIRECT LINK</dcode> and you will find your affiliate code in <dcode>http://bongacams.com/track?c=XXXXXXX</dcode>, it's the group of numbers in this URL parameter.";
						echo '</p></div>';
					} 
					else if ($site_id == 3){
       					echo '<div class="step-box" id="info-box-space"><p>';
       					echo "<span class='glyphicon glyphicon-flag'></span>&nbsp; Your Affiliate Code is the <dcode>User Name</dcode> (not an email) you are using to log into <dcode>https://auth.awempire.com/login</dcode>.";
						echo '</p></div>';
					} 
					else if ($site_id == 4){
       					echo '<div class="step-box" id="info-box-space"><p>';
       					echo "<span class='glyphicon glyphicon-flag'></span>&nbsp; Go to your affiliate panel, click on <dcode>Promo Tool</dcode> and on <dcode>Generic Links</dcode> you will find your affiliate code in <dcode>&WID=</dcode>, it's the group of numbers in this URL parameter.";
						echo '</p></div>';
					} 
					else if ($site_id == 5){
       					echo '<div class="step-box" id="info-box-space"><p>';
       					echo "<span class='glyphicon glyphicon-flag'></span>&nbsp; Go to your affiliate panel:";
       					echo '<p align="center"><img id="cron-img" src="assets/img/mtree.jpg" width="610" /></p>';
						echo '</p></div>';
					} 
					else if ($site_id == 6){
       					echo '<div class="step-box" id="info-box-space"><p>';
       					echo "<span class='glyphicon glyphicon-flag'></span>&nbsp; Go to your affiliate panel, click on <dcode>Linking Codes</dcode> and you will find your affiliate code in <dcode>&campaign=</dcode>, it's the group of letters/numbers in this URL parameter.";
						echo '</p></div>';
					} 
					else if ($site_id == 7){
       					echo '<div class="step-box" id="info-box-space"><p>';
       					echo "<span class='glyphicon glyphicon-flag'></span>&nbsp; Go to your affiliate panel, in the header left to the <dcode>LOGOUT</dcode> button in <dcode>Aff ID:</dcode>.";
						echo '</p></div>';
					} 
					else if ($site_id == 8){
       					echo '<div class="step-box" id="info-box-space"><p>';
       					echo "<span class='glyphicon glyphicon-flag'></span>&nbsp; Go to your affiliate panel:";
       					echo '<p align="center"><img id="cron-img" src="assets/img/mtree.jpg" width="610" /></p>';
						echo '</p></div>';
					} 
					else if ($site_id == 9){
       					echo '<div class="step-box" id="info-box-space"><p>';
       					echo "<span class='glyphicon glyphicon-flag'></span>&nbsp; Go to your affiliate panel:";
       					echo '<p align="center"><img id="cron-img" src="assets/img/mtree.jpg" width="610" /></p>';
						echo '</p></div>';
					} 
					else if ($site_id == 10){
       					echo '<div class="step-box" id="info-box-space"><p>';
       					echo "<span class='glyphicon glyphicon-flag'></span>&nbsp; Your Affiliate Code is the <dcode>User Name</dcode> (not an email) you are using to log into <dcode>https://auth.awempire.com/login</dcode>.";
						echo '</p></div>';
					} 
					else if ($site_id == 11){
       					echo '<div class="step-box" id="info-box-space"><p>';
       					echo "<span class='glyphicon glyphicon-flag'></span>&nbsp; Your Affiliate Code is the <dcode>User Name</dcode> (not an email) you are using to log into <dcode>https://auth.awempire.com/login</dcode>.";
						echo '</p></div>';
					} 
					else if ($site_id == 12){
       					echo '<div class="step-box" id="info-box-space"><p>';
       					echo "<span class='glyphicon glyphicon-flag'></span>&nbsp; Your Affiliate Code is the <dcode>User Name</dcode> (not an email) you are using to log into <dcode>https://auth.awempire.com/login</dcode>.";
						echo '</p></div>';
					} 
					else if ($site_id == 13){
       					echo '<div class="step-box" id="info-box-space"><p>';
       					echo "<span class='glyphicon glyphicon-flag'></span>&nbsp; Your Affiliate Code is the <dcode>User Name</dcode> (not an email) you are using to log into <dcode>https://auth.awempire.com/login</dcode>.";
						echo '</p></div>';
					} 
					else if ($site_id == 14){
       					echo '<div class="step-box" id="info-box-space"><p>';
       					echo "<span class='glyphicon glyphicon-flag'></span>&nbsp; * Your Affiliate Code is your <dcode>Login ID</dcode> (not an email) you are using to log into <dcode>https://partners.camsoda.com</dcode>.";
						echo '</p></div>';
					} 
					else if ($site_id == 15){
       					echo '<div class="step-box" id="info-box-space"><p>';
       					echo "<span class='glyphicon glyphicon-flag'></span>&nbsp; * Go to your affiliate panel, click on <strong>Track URL</strong> and you will find your affiliate code in <strong>userId</strong>, it's the long string of letters and numders after: <strong>Your user ID is</strong>";
						echo '</p></div>';
					} 
				      ?>
                                </div>
			           <?php 
					if ($site_id == 1){
       					$cam_site_name = 'Chaturbate';
       					$cam_site_domain = 'chaturbate.com';
					} 
					else if ($site_id == 2){
       					$cam_site_name = 'Bongacams';
       					$cam_site_domain = 'bongacams.com';
					} 
					else if ($site_id == 3){
       					$cam_site_name = 'LiveJasmin';
       					$cam_site_domain = 'livejasmin.com';
					} 
					else if ($site_id == 4){
       					$cam_site_name = 'Imlive';
       					$cam_site_domain = 'imlive.com';
					} 
					else if ($site_id == 5){
       					$cam_site_name = 'Streamate';
       					$cam_site_domain = 'streamate.com';
					} 
					else if ($site_id == 6){
       					$cam_site_name = 'Camgasm';
       					$cam_site_domain = 'camgasm.com';
					} 
					else if ($site_id == 7){
       					$cam_site_name = 'Xlovecam';
       					$cam_site_domain = 'xlovecam.com';
					}
					else if ($site_id == 8){
       					$cam_site_name = 'Streamen';
       					$cam_site_domain = 'streamen.com';
					}
					else if ($site_id == 9){
       					$cam_site_name = 'TSmate';
       					$cam_site_domain = 'tsmate.com';
					}
					else if ($site_id == 10){
       					$cam_site_name = 'Cameraboys';
       					$cam_site_domain = 'cameraboys.com';
					}
					else if ($site_id == 11){
       					$cam_site_name = 'Mytrannycams';
       					$cam_site_domain = 'mytrannycams.com';
					}
					else if ($site_id == 12){
       					$cam_site_name = 'Maturescam';
       					$cam_site_domain = 'maturescam.com';
					}
					else if ($site_id == 13){
       					$cam_site_name = 'Livesexasian';
       					$cam_site_domain = 'livesexasian.com';
					}
					else if ($site_id == 14){
       					$cam_site_name = 'Camsoda';
       					$cam_site_domain = 'camsoda.com';
					} 
					else if ($site_id == 15){
       					$cam_site_name = 'Stripchat';
       					$cam_site_domain = 'stripchat.com';
					} 
				    ?>
                                <div class="form-group">
                                  <label for="aggregator">Send Trafic To</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you want to send traffic to your white label or to the chaturbate.com site."></span></span>
                                    <select name="select_aggregator" onchange="if (this.options[this.selectedIndex].value=='1'){show_one();} else if (this.options[this.selectedIndex].value=='2'){show_two();} else {clear_form();}" id="aggregator" class="form-control input-sm">
		                        <option value=''>- Select Where To Send Traffic -</option>
		                        <option <?php if (isset($editdata['select_aggregator']) && $editdata['select_aggregator']==1){echo 'selected="selected"'; } ?> value="1">Send to my white label</option>
		                        <option <?php if (isset($editdata['select_aggregator']) && $editdata['select_aggregator']==2){echo 'selected="selected"'; } ?> value="2">Send to <?php echo $cam_site_domain; ?></option>
                                    </select>
    	                           </div>
                                </div>
                                <div id="div_program_type" style="display:none;">
			             <?php if ($site_id == 1 || $site_id == 3 || $site_id == 10 || $site_id == 11 || $site_id == 12 || $site_id == 13 || $site_id == 4 || $site_id == 6 || $site_id == 14 || $site_id == 15){ ?>
				      <div class="form-group">
		                      <label for="programType">Program Type</label>
                                    <div class="input-group" id="custom-group-addon">
    	                               <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose your program type."></span></span>
				          <select name="program_type" id="programType" class="form-control input-sm">
						<option value=''>- Select Program Type -</option>
			       		<?php if ($site_id == 1){ ?>
						<option <?php if (isset($editdata['program_type']) && $editdata['program_type']==1){echo 'selected="selected"'; } ?> value="1">$1.00 Per Registration</option>
						<option <?php if (isset($editdata['program_type']) && $editdata['program_type']==2){echo 'selected="selected"'; } ?> value="2">Revshare</option>
			       		<?php } else if ($site_id == 3 || $site_id == 10 || $site_id == 11 || $site_id == 12 || $site_id == 13){ ?>
						<option <?php if (isset($editdata['program_type']) && $editdata['program_type']==1){echo 'selected="selected"'; } ?> value="1">PerSignup</option>
						<option <?php if (isset($editdata['program_type']) && $editdata['program_type']==2){echo 'selected="selected"'; } ?> value="2">Revshare</option>
			       		<?php } else if ($site_id == 4){ ?>
						<option <?php if (isset($editdata['program_type']) && $editdata['program_type']==702){echo 'selected="selected"'; } ?> value="702">Per Lead</option>
						<option <?php if (isset($editdata['program_type']) && $editdata['program_type']==701){echo 'selected="selected"'; } ?> value="701">Per Sign-Up program</option>
						<option <?php if (isset($editdata['program_type']) && $editdata['program_type']==1036){echo 'selected="selected"'; } ?> value="1036">Rev Share program</option>
			       		<?php } else if ($site_id == 6){ ?>
						<option <?php if (isset($editdata['program_type']) && $editdata['program_type']==2){echo 'selected="selected"'; } ?> value="2">Revshare</option>
			       		<?php } else if ($site_id == 14){ ?>
						<option <?php if (isset($editdata['program_type']) && $editdata['program_type']==3){echo 'selected="selected"'; } ?> value="3">Per Lead</option>
						<option <?php if (isset($editdata['program_type']) && $editdata['program_type']==1){echo 'selected="selected"'; } ?> value="1">Per Sign-Up</option>
						<option <?php if (isset($editdata['program_type']) && $editdata['program_type']==2){echo 'selected="selected"'; } ?> value="2">Revshare</option>
			       		<?php } else if ($site_id == 15){ ?>
						<option <?php if (isset($editdata['program_type']) && $editdata['program_type']==2){echo 'selected="selected"'; } ?> value="2">Revshare</option>
			      			<?php } ?>
					   </select>
				        </div>
				      </div>
			      	      <?php } ?>
                                </div>
                                <div id="div_white_label" style="display:none;">
                                  <div class="form-group">
                                    <label for="whiteLabelUrl">White Label Url</label>
                                    <div class="input-group" id="custom-group-addon">
    	                               <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Enter your white label URL"></span></span>
  		                        <input type="text" name="white_label_url" id="whiteLabelUrl" class="form-control input-sm" placeholder="Enter your white label URL" value="<?php if (isset($editdata['white_label_url'])){ echo $editdata['white_label_url']; } ?>">
    	                             </div>
                                  </div>
			             <?php if ($site_id == 1 || $site_id == 6){ ?>
                                  <div class="form-group">
                                    <label for="trackingCode">Tracking Code</label>
                                    <div class="input-group" id="custom-group-addon">
    	                               <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Enter your tracking code (optional)"></span></span>
  		                        <input type="text" name="tracking_code" id="trackingCode" class="form-control input-sm" placeholder="Enter your tracking code (optional)" value="<?php if (isset($editdata['tracking_code'])){ echo $editdata['tracking_code']; } ?>">
    	                             </div>
                                  </div>
			             <?php } ?>	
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
                                      <a type="button" id="checkAllCategories" class="btn-go btn-custom-blue-dark btn-block" href="javascript:void(0);">All Categories</a>
                                    </div>
                                  </div>
                                  <div class="col-sm-6">
                                    <div class="sidebar-sources-button-sec">
                                      <a type="button" id="uncheckAllCategories" class="btn-go btn-custom-blue-green btn-block" href="javascript:void(0);">Customize</a>
                                    </div>
                                  </div>
                                </div>
                                <div class="form-group" id="categoryTargetingTable">
                                  <div class="col-sm-12">
                                    <div class="scrollbox-campaigns-categories" id="mainstream_categories">
                                      <table>
                                        <?php if (!isset($editdata['categories_val'])){$editdata['categories_val']='';} list_categories($editdata['categories_val'], $site_id); ?>
                                      </table>
                                    </div>
                                  </div>
                                </div>
                                <div class="step-box" id="info-box-space">
                                  <p><span class="glyphicon glyphicon-flag"></span>&nbsp;Select the categories you wish to use for your site. These selected categories will also affect the one you can use with the Online Twitter Poster. Meaning that if you select Category 1, Category 2 and Category 3; You will be able to create an unlimited number of Online Twitter Poster accounts using all or any combination of these 3 categories.</p>
                                </div>
                              </div>
                            </div>
                            <div class="panel-zone-reset panel-default" id="panel-spacer">
                              <div class="panel-zone-reset-body">
                                <div class="form-group">
                                  <label>Categories To Display On Index</label>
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
                                        <?php if (!isset($editdata['categories_val_t'])){$editdata['categories_val_t']='';} list_categories_display($editdata['categories_val_t'], $site_id); ?>
                                      </table>
                                    </div>
                                  </div>
                                </div>
                                <div class="step-box" id="info-box-space">
                                  <p><span class="glyphicon glyphicon-flag"></span>&nbsp;Select the categories you wish to display on the index page and in the online models snippets located in each galleries.</p>
                                </div>
                              </div>
                            </div>
                            <?php } ?>
                            <div class="panel-zone-reset panel-default" id="panel-spacer">
                              <div class="panel-zone-reset-body">
                                <div class="form-group">
                                  <label for="ImageAlt">Image Alt</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose which image alt."></span></span>
                                    <select name="select_image_alt" id="ImageAlt" class="form-control input-sm">
		                        <option <?php if (isset($editdata['select_image_alt']) && $editdata['select_image_alt']==0){echo 'selected="selected"'; } ?> value="0">Model Name</option>
		                        <option <?php if (isset($editdata['select_image_alt']) && $editdata['select_image_alt']==1){echo 'selected="selected"'; } ?> value="1">Gallery Title</option>
                                    </select>
    	                           </div>
                                </div>
                                <div class="form-group">
                                  <label for="downloadPics">Download Pictures</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you wish to display download pictures, whith Chaturbate you shouldn't."></span></span>
                                    <select name="download_image" id="downloadPics" class="form-control input-sm">
		                        <option <?php if (isset($editdata['download_image']) && $editdata['download_image']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		                        <option <?php if (isset($editdata['download_image']) && $editdata['download_image']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                                    </select>
    	                           </div>
                                  <div class="step-box" id="info-box-space">
                                    <p><span class="glyphicon glyphicon-flag"></span>&nbsp; <strong>If you set it to YES, you cannot change this option once you have started fetching models! On the other hand you can always switch it to NO and hotlink.</strong> Only choose YES if your server has enough space disk to handle 100's of thousands of pictures on it. Especially with Chaturbate, we are talking about 5 GIGS and even more over time. Note that it is against their TOS to download their pics onto your server and we recommed you not to do so and that you shouldn't even think about it if you're on a shared hosting account or a small VPS.</p>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div class="panel-zone-reset panel-default" id="panel-spacer">
                              <div class="panel-zone-reset-body">
                                <div class="form-group">
                                  <label for="updateData">Update API Data</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you wish to update the API data for each model on each cron run."></span></span>
                                    <select name="update_data" id="updateData" onchange="if (this.options[this.selectedIndex].value=='0'){show_eightteen();} else {show_seventeen();}" class="form-control input-sm">
		                        <option <?php if (isset($editdata['update_data']) && $editdata['update_data']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
		                        <option <?php if (isset($editdata['update_data']) && $editdata['update_data']==0){echo 'selected="selected"'; } ?> value="0">No</option>
                                    </select>
    	                           </div>
                                  <div class="step-box" id="info-box-space">
                                    <p><span class="glyphicon glyphicon-flag"></span>&nbsp; By settings this feature to YES the Aggregator will update the model's data on each cron run counting on the fact that some data may change over time ie: age, weight, followers.... This will also allows you to enable the different features to clean the database and keep its size to a minimum.</p>
                                  </div>
                                </div>
			           <?php if ($site_id == 1){ ?>
                                <div id="div_clean_database" style="display:none;">
                                  <div class="form-group">
                                    <label for="cleanDatabase">Clean Database</label>
                                    <div class="input-group" id="custom-group-addon">
    	                               <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you wish to update clean the database."></span></span>
                                      <select name="clean_database" id="cleanDatabase" class="form-control input-sm">
		                          <option <?php if (isset($editdata['clean_database']) && $editdata['clean_database']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		                          <option <?php if (isset($editdata['clean_database']) && $editdata['clean_database']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                                      </select>
    	                             </div>
                                    <div class="step-box" id="info-box-space">
                                      <p><span class="glyphicon glyphicon-flag"></span>&nbsp; <strong>We strongly recommend you to enable this feature and keep the number of models in your database under 100,000 or less depending on the hosting plan your have.</strong> The database cleaner process will not start until the Delete Delay set below has passed.</p>
                                    </div>
                                  </div>
                                  <div class="form-group">
                                    <label for="deleteDelay">Delete Delay</label>
                                    <div class="input-group" id="custom-group-addon">
    	                               <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Select the delete time delay."></span></span>
                                      <select name="delete_delay" id="deleteDelay" class="form-control input-sm">
		                          <option <?php if (isset($editdata['delete_delays']) && $editdata['delete_delays']==1){echo 'selected="selected"'; } ?> value="1">1 day</option>
		                          <option <?php if (isset($editdata['delete_delays']) && $editdata['delete_delays']==2){echo 'selected="selected"'; } ?> value="2">2 days</option>
		                          <option <?php if (isset($editdata['delete_delays']) && $editdata['delete_delays']==3){echo 'selected="selected"'; } ?> value="3">3 days</option>
		                          <option <?php if (isset($editdata['delete_delays']) && $editdata['delete_delays']==4){echo 'selected="selected"'; } ?> value="4">4 days</option>
		                          <option <?php if (isset($editdata['delete_delays']) && $editdata['delete_delays']==5){echo 'selected="selected"'; } ?> value="5">5 days</option>
		                          <option <?php if (isset($editdata['delete_delays']) && $editdata['delete_delays']==6){echo 'selected="selected"'; } ?> value="6">6 days</option>
		                          <option <?php if (isset($editdata['delete_delays']) && $editdata['delete_delays']==7){echo 'selected="selected"'; } ?> value="7">7 days</option>
		                          <option <?php if (isset($editdata['delete_delays']) && $editdata['delete_delays']==10){echo 'selected="selected"'; } ?> value="10">10 days</option>
		                          <option <?php if (isset($editdata['delete_delays']) && $editdata['delete_delays']==14){echo 'selected="selected"'; } ?> value="14">14 days</option>
                                      </select>
    	                             </div>
                                    <div class="step-box" id="info-box-space">
                                      <p><span class="glyphicon glyphicon-flag"></span>&nbsp; Choose a time frame after which a model who has not appeared on Chaturbate.</p>
                                    </div>
                                  </div>
                                  <div class="form-group">
                                    <label for="createBackupFiles">Create Backup Files</label>
                                    <div class="input-group" id="custom-group-addon">
    	                               <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you wish to create backup files."></span></span>
                                      <select name="create_backup_files" id="createBackupFiles" class="form-control input-sm">
		                          <option <?php if (isset($editdata['create_backup_files']) && $editdata['create_backup_files']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		                          <option <?php if (isset($editdata['create_backup_files']) && $editdata['create_backup_files']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                                      </select>
    	                             </div>
                                    <div class="step-box" id="info-box-space">
                                      <p><span class="glyphicon glyphicon-flag"></span>&nbsp; <strong>Only use this feature if you have some disk space to spare on your server or set a realistic value in Maximum Number of Files to Keep.</strong> In order not to redirect the deleted models from indexed URLs to the 404 page, you can choose to create a backup file containing all the data for that particular model so that when a visitor calls a gallery page from a deleted model, all its related data will be generated from that backup file. As a failsafe a particular model will not be deleted from the database if a backup file was not allowed to be created.</p>
                                    </div>
                                  </div>
                                  <div class="form-group">
                                    <label for="compressBackupFiles">Compress Backup Files</label>
                                    <div class="input-group" id="custom-group-addon">
    	                               <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you wish to compress the backup files."></span></span>
                                      <select name="compress_backup_files" id="compressBackupFiles" class="form-control input-sm">
		                          <option <?php if (isset($editdata['compress_backup_files']) && $editdata['compress_backup_files']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		                          <option <?php if (isset($editdata['compress_backup_files']) && $editdata['compress_backup_files']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                                      </select>
    	                             </div>
                                    <div class="step-box" id="info-box-space">
                                      <p><span class="glyphicon glyphicon-flag"></span>&nbsp; <strong>Don't change this settings once set because backup files will be unreadable!</strong> By compressing the backup file you will save 2/3 of its size.</p>
                                    </div>
                                  </div>
                                  <div class="form-group">
                                    <label for="maxFiles">Maximum Number of Files to Keep</label>
                                    <div class="input-group" id="custom-group-addon">
    	                               <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Select the maximum number of backup files to keep."></span></span>
                                      <select name="max_number_backup_files" id="maxFiles" class="form-control input-sm">
		                          <option <?php if (isset($editdata['max_number_backup_files']) && $editdata['max_number_backup_files']==1){echo 'selected="selected"'; } ?> value="1">No Limit</option>
		                          <option <?php if (isset($editdata['max_number_backup_files']) && $editdata['max_number_backup_files']==25000){echo 'selected="selected"'; } ?> value="25000">25,000</option>
		                          <option <?php if (isset($editdata['max_number_backup_files']) && $editdata['max_number_backup_files']==50000){echo 'selected="selected"'; } ?> value="50000">50,000</option>
		                          <option <?php if (isset($editdata['max_number_backup_files']) && $editdata['max_number_backup_files']==75000){echo 'selected="selected"'; } ?> value="75000">75,000</option>
		                          <option <?php if (isset($editdata['max_number_backup_files']) && $editdata['max_number_backup_files']==100000){echo 'selected="selected"'; } ?> value="100000">100,000</option>
		                          <option <?php if (isset($editdata['max_number_backup_files']) && $editdata['max_number_backup_files']==150000){echo 'selected="selected"'; } ?> value="150000">150,000</option>
		                          <option <?php if (isset($editdata['max_number_backup_files']) && $editdata['max_number_backup_files']==200000){echo 'selected="selected"'; } ?> value="200000">200,000</option>
		                          <option <?php if (isset($editdata['max_number_backup_files']) && $editdata['max_number_backup_files']==250000){echo 'selected="selected"'; } ?> value="250000">250,000</option>
		                          <option <?php if (isset($editdata['max_number_backup_files']) && $editdata['max_number_backup_files']==500000){echo 'selected="selected"'; } ?> value="500000">500,000</option>
                                      </select>
    	                             </div>
                                    <div class="step-box" id="info-box-space">
                                      <p><span class="glyphicon glyphicon-flag"></span>&nbsp; Depending on your hosting package and the disk space usage allowed you might only want to keep a certain amount of backup files..</p>
                                    </div>
                                  </div>
                                </div>
			           <?php } ?>
                              </div>
                            </div>
                            <?php if (!validate_mu_install()){ ?>
			       <?php if ($site_id == 3 || $site_id == 10 || $site_id == 11 || $site_id == 12 || $site_id == 13){ ?>
                            <div class="panel-zone-reset panel-default" id="panel-spacer">
                              <div class="panel-zone-reset-body">
                                <div class="form-group">
                                  <label for="imageType">Image Type on API Run</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Select the image type to be fetched on each API run."></span></span>
                                    <select name="image_type" id="imageType" class="form-control input-sm">
		                        <option <?php if (isset($editdata['image_type']) && $editdata['image_type']=='erotic'){echo 'selected="selected"'; } ?> value="erotic">Erotic</option>
		                        <option <?php if (isset($editdata['image_type']) && $editdata['image_type']=='glamour'){echo 'selected="selected"'; } ?> value="glamour">Glamour</option>
                                    </select>
    	                           </div>
                                </div>
                              </div>
                            </div>
			       <?php } ?>
			       <?php } ?>
                            <div class="panel-zone-reset panel-default" id="panel-spacer">
                              <div class="panel-zone-reset-body">
                                <div class="form-group">
                                  <label for="numberOfThumbs">Number of Thumbs on Index</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you wish the display the model's bio information in every gallery page."></span></span>
                                    <select name="number_of_thumbs" id="numberOfThumbs" class="form-control input-sm">
		                        <option <?php if (isset($editdata['number_of_thumbs']) && $editdata['number_of_thumbs']==30){echo 'selected="selected"'; } ?> value="30">30</option>
		                        <option <?php if (isset($editdata['number_of_thumbs']) && $editdata['number_of_thumbs']==32){echo 'selected="selected"'; } ?> value="32">32</option>
		                        <option <?php if (isset($editdata['number_of_thumbs']) && $editdata['number_of_thumbs']==36){echo 'selected="selected"'; } ?> value="36">36</option>
		                        <option <?php if (isset($editdata['number_of_thumbs']) && $editdata['number_of_thumbs']==42){echo 'selected="selected"'; } ?> value="42">42</option>
		                        <option <?php if (isset($editdata['number_of_thumbs']) && $editdata['number_of_thumbs']==48){echo 'selected="selected"'; } ?> value="48">48</option>
		                        <option <?php if (isset($editdata['number_of_thumbs']) && $editdata['number_of_thumbs']==54){echo 'selected="selected"'; } ?> value="54">54</option>
		                        <option <?php if (isset($editdata['number_of_thumbs']) && $editdata['number_of_thumbs']==60){echo 'selected="selected"'; } ?> value="60">60</option>
		                        <option <?php if (isset($editdata['number_of_thumbs']) && $editdata['number_of_thumbs']==64){echo 'selected="selected"'; } ?> value="64">64</option>
                                    </select>
    	                           </div>
                                </div>
                                <div class="form-group">
                                  <label for="numberOfThumbs">Thumbs Size on Index</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you wish the display the model's bio information in every gallery page."></span></span>
					 <select name="index_thumbs_size" id="ThumbsSize" class="form-control input-sm">
					   <option <?php if (isset($editdata['index_thumbs_size']) && $editdata['index_thumbs_size']==1){echo 'selected="selected"'; } ?> value="1">Small</option>
					   <option <?php if (isset($editdata['index_thumbs_size']) && $editdata['index_thumbs_size']==2){echo 'selected="selected"'; } ?> value="2">Big</option>
					 </select>
    	                           </div>
                                </div>
                                <div class="form-group">
                                  <label for="numberOfThumbsGals">Number of Thumbs on Galleries</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose how many related thumbs to display in the gallery page."></span></span>
                                    <select name="number_of_thumbs_gals" id="numberOfThumbsGals" class="form-control input-sm">
		                        <option <?php if (isset($editdata['number_of_thumbs_gals']) && $editdata['number_of_thumbs_gals']==8){echo 'selected="selected"'; } ?> value="8">8</option>
		                        <option <?php if (isset($editdata['number_of_thumbs_gals']) && $editdata['number_of_thumbs_gals']==12){echo 'selected="selected"'; } ?> value="12">12</option>
		                        <option <?php if (isset($editdata['number_of_thumbs_gals']) && $editdata['number_of_thumbs_gals']==16){echo 'selected="selected"'; } ?> value="16">16</option>
		                        <option <?php if (isset($editdata['number_of_thumbs_gals']) && $editdata['number_of_thumbs_gals']==20){echo 'selected="selected"'; } ?> value="20">20</option>
		                        <option <?php if (isset($editdata['number_of_thumbs_gals']) && $editdata['number_of_thumbs_gals']==24){echo 'selected="selected"'; } ?> value="24">24</option>
		                        <option <?php if (isset($editdata['number_of_thumbs_gals']) && $editdata['number_of_thumbs_gals']==28){echo 'selected="selected"'; } ?> value="28">28</option>
		                        <option <?php if (isset($editdata['number_of_thumbs_gals']) && $editdata['number_of_thumbs_gals']==32){echo 'selected="selected"'; } ?> value="32">32</option>
		                        <option <?php if (isset($editdata['number_of_thumbs_gals']) && $editdata['number_of_thumbs_gals']==36){echo 'selected="selected"'; } ?> value="36">36</option>
                                    </select>
    	                           </div>
                                </div>
                                <div class="form-group">
                                  <label for="relatedModels">Use Related Models for Thumbs in Galleries</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you wish to use the related model feature in galleries."></span></span>
                                    <select name="related_models" id="relatedModels" class="form-control input-sm">
		                        <option <?php if (isset($editdata['related_models']) && $editdata['related_models']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		                        <option <?php if (isset($editdata['related_models']) && $editdata['related_models']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                                    </select>
    	                           </div>
                                </div>
                                <div class="form-group">
                                  <label for="displayType">Image or Iframe</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you want to display an image or an iframe in the galleries."></span></span>
                                    <select name="display_type" id="displayType" onchange="if (this.options[this.selectedIndex].value=='2'){show_fithteen();} else {show_sixteen();}" class="form-control input-sm">
		                        <option value=''>- Select if Display Image or Iframe -</option>
		                        <option <?php if (isset($editdata['display_type']) && $editdata['display_type']==1){echo 'selected="selected"'; } ?> value="1">Image</option>
		                        <option <?php if (isset($editdata['display_type']) && $editdata['display_type']==2){echo 'selected="selected"'; } ?> value="2">Iframe</option>
                                    </select>
    	                           </div>
                                </div>
                                <div id="div_filler_iframe" style="display:none;">
			             <?php if ($site_id == 1 || validate_mu_install()){ ?>
				      <div class="form-group">
				        <label for="whichIframe">Choose Which Iframe</label>
                                    <div class="input-group" id="custom-group-addon">
    	                               <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you wish to display filler iframe."></span></span>
					   <select name="cb_which_iframe" id="whichIframe" class="form-control input-sm">
					     <option <?php if (isset($editdata['cb_which_iframe']) && $editdata['cb_which_iframe']==1){echo 'selected="selected"'; } ?> value="1">With Chat</option>
					     <option <?php if (isset($editdata['cb_which_iframe']) && $editdata['cb_which_iframe']==2){echo 'selected="selected"'; } ?> value="2">Video Only</option>
					   </select>
					 </div>
				      </div>
				      <div class="form-group">
				        <label for="WtrackingCode">Tracking Code</label>
                                    <div class="input-group" id="custom-group-addon">
    	                               <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you wish to display filler iframe."></span></span>
					   <input type="text" name="iframe_tracking_code" id="WtrackingCode" class="form-control input-sm" placeholder="Enter your iframe tracking code (optional)" value="<?php if (isset($editdata['iframe_tracking_code'])){ echo $editdata['iframe_tracking_code']; } ?>">
					 </div>
				      </div>
			             <?php if (validate_mu_install()){ ?>
				      <div class="form-group">
                                    <div class="step-box" id="info-box-space">
                                      <p><span class="glyphicon glyphicon-flag"></span>&nbsp;<dcode>Choose Which Iframe</dcode> and <dcode>Tracking Code</dcode> will only apply to Chaturbate.</p>
                                    </div>
				      </div>
			             <?php } ?>
			             <?php } ?>
                                  <div class="form-group">
                                    <label for="enableFillerIframe">Use Filler Iframe</label>
                                    <div class="input-group" id="custom-group-addon">
    	                               <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you wish to display filler iframe."></span></span>
                                      <select name="enable_filler_iframe" id="enableFillerIframe" class="form-control input-sm">
		                          <option <?php if (isset($editdata['enable_filler_iframe']) && $editdata['enable_filler_iframe']==1){echo 'selected="selected"'; } ?> value="1">No</option>
		                          <option <?php if (isset($editdata['enable_filler_iframe']) && $editdata['enable_filler_iframe']==2){echo 'selected="selected"'; } ?> value="2">Yes</option>
                                      </select>
    	                             </div>
                                    <div class="step-box" id="info-box-space">
                                      <p><span class="glyphicon glyphicon-flag"></span>&nbsp;You can choose to display a random online model within the same category or same orientation at worst if the targeted one is offline. This is very usefull for indexed links in search engines that will redirect to offline models or when you have chosen to display an iframe and the model is offline.</p>
                                      <p><strong>If use Filler Iframe is enabled:</strong></p>
                                      <p>A random online model iframe within the same category or same orientation at worst will be displayed. If none are found the model's image will be displayed.</p> 
                                      <p><strong>If use Filler Iframe is disabled:</strong></p>
                                      <p>The model's iframe will be displayed showing a message that the model is offline.</p>
                                    </div>
                                  </div>
                                </div>
                                <div class="form-group">
                                  <label for="displayBioPosts">Display Model's Bio on Gallery</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you wish the display the model's bio information in every gallery page."></span></span>
                                    <select name="display_bio_posts" id="displayBioPosts" class="form-control input-sm">
		                        <option <?php if (isset($editdata['display_bio_posts']) && $editdata['display_bio_posts']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
		                        <option <?php if (isset($editdata['display_bio_posts']) && $editdata['display_bio_posts']==0){echo 'selected="selected"'; } ?> value="0">No</option>
                                    </select>
    	                           </div>
                                </div>
                              </div>
                            </div>
                            <div class="panel-zone-reset panel-default" id="panel-spacer">
                              <div class="panel-zone-reset-body">
                                <div class="form-group">
                                  <label for="displayFiller404">Display Random Models On 404 Galleries and Backup Files Galleries</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you wish the display a random model on 404 (page not found)."></span></span>
                                    <select name="display_filler_404" onchange="if (this.options[this.selectedIndex].value=='1'){show_nineteen();} else {show_twenty();}" id="displayFiller404" class="form-control input-sm">
		                        <option <?php if (isset($editdata['display_filler_404']) && $editdata['display_filler_404']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		                        <option <?php if (isset($editdata['display_filler_404']) && $editdata['display_filler_404']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                                    </select>
    	                           </div>
                                </div>
                                <div id="div_404_display_type" style="display:none;">
                                  <div class="form-group">
                                    <label for="404displayType">Image or Iframe</label>
                                    <div class="input-group" id="custom-group-addon">
    	                               <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you want to display an image or an iframe in the 404 page."></span></span>
                                       <select name="not_found_display_type" id="404displayType" class="form-control input-sm">
		                          <option value=''>- Select if Display Image or Iframe -</option>
		                          <option <?php if (isset($editdata['not_found_display_type']) && $editdata['not_found_display_type']==2){echo 'selected="selected"'; } ?> value="2">Iframe</option>
		                          <option <?php if (isset($editdata['not_found_display_type']) && $editdata['not_found_display_type']==1){echo 'selected="selected"'; } ?> value="1">Image</option>
                                      </select>
    	                             </div>
    	                           </div>
                                  <div class="form-group">
                                    <label for="404Category">Category</label>
                                    <div class="input-group" id="custom-group-addon">
    	                               <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose the category you wish to diplay on 404 pages."></span></span>
                                      <select name="not_found_category" id="404Category" class="form-control input-sm">
		                          <option <?php if (isset($editdata['not_found_category']) && $editdata['not_found_category']=='999'){echo 'selected="selected"'; } ?> value="999">Any category below randomly</option>
					     <?php  if (!isset($editdata['not_found_category'])){$editdata['not_found_category']='';} get_cb_build_categories_dropdown_settings($editdata['not_found_category'], '1', $site_id); ?>
                                      </select>
    	                             </div>
    	                           </div>
                                </div>
                                <div class="form-group">
                                  <div class="step-box" id="info-box-space-slimmer">
                                    <p><span class="glyphicon glyphicon-flag"></span>&nbsp;If you select YES it will overwrite any display settings for galleries generated from backup files. It will suppose that deleted models will show an offline chat applet and a grey thumbs for an image. For backup files: the Category setting above will be disregarded; a random online model will be displayed from the same category as the one from the backup file.</p>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div class="panel-zone-reset panel-default" id="panel-spacer">
                              <div class="panel-zone-reset-body">
                                <div class="form-group">
                                  <label for="displayAutoUrls">Display Auto Generated URLs & Titles</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you wish to display auto-generated URLs and titles in the index page and galleries."></span></span>
                                    <select name="display_auto_urls" id="displayAutoUrls" onchange="if (this.options[this.selectedIndex].value=='1'){show_thirteen();} else {show_fourteen();}" class="form-control input-sm">
		                        <option <?php if (isset($editdata['display_auto_urls']) && $editdata['display_auto_urls']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		                        <option <?php if (isset($editdata['display_auto_urls']) && $editdata['display_auto_urls']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                                    </select>
    	                           </div>
                                  <div class="step-box" id="info-box-space">
                                    <p><span class="glyphicon glyphicon-flag"></span>&nbsp; You should only enable this functionality if your site is hosted on a powerfull dedicated server otherwise it will raise your website loading time.</p>
                                  </div>
    	                         </div>
                                <div id="div_auto_size" style="display:none;">
                                  <div class="form-group">
                                    <label for="autoTitleSize">Auto Generated URLs & Titles Length</label>
                                    <div class="input-group" id="custom-group-addon">
    	                               <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose auto-generated URLs and titles length."></span></span>
                                      <select name="auto_title_size" id="autoTitleSize" class="form-control input-sm">
		                          <option <?php if (isset($editdata['auto_title_size']) && $editdata['auto_title_size']==1){echo 'selected="selected"'; } ?> value="1">Long</option>
		                          <option <?php if (isset($editdata['auto_title_size']) && $editdata['auto_title_size']==2){echo 'selected="selected"'; } ?> value="2">Regular</option>
		                          <option <?php if (isset($editdata['auto_title_size']) && $editdata['auto_title_size']==3){echo 'selected="selected"'; } ?> value="3">Medium</option>
		                          <option <?php if (isset($editdata['auto_title_size']) && $editdata['auto_title_size']==4){echo 'selected="selected"'; } ?> value="4">Short</option>
                                      </select>
    	                             </div>
    	                           </div>
    	                         </div>
                                <div class="form-group">
                                  <label for="displayAutoContent">Display Auto Content</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you wish to display filler content text when no Gallery Content is found."></span></span>
                                    <select name="display_auto_content" onchange="if (this.options[this.selectedIndex].value=='1'){show_seven();} else if (this.options[this.selectedIndex].value=='0'){show_height();}" id="displayAutoContent" class="form-control input-sm">
		                        <option <?php if (isset($editdata['display_auto_content']) && $editdata['display_auto_content']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		                        <option <?php if (isset($editdata['display_auto_content']) && $editdata['display_auto_content']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                                    </select>
    	                           </div>
                                  <div class="step-box" id="info-box-space">
                                    <p>Based on each model bio informations, it will produce gallery content like:</p>
                                    <p>I am a girl and my model nickname at <?php echo $cam_site_name; ?> is 18OnlyCutie, I'm 18 years old and I am petite. I have short blonde hair with blue eyes. I'm white and have normal tits and straight is my sexual preference. I am from USA and I speak english, I offer free chat.</p> 
                                    <p><span class="glyphicon glyphicon-flag"></span>&nbsp;You should set <dcode>Display Model's Bio on Gallery</dcode> to no if you choose to use this option.</p>
                                  </div>
                                </div>
                                <div id="div_fillers" style="display:none;">

                                  <!-- Chaturbate & Camgasm
                                  ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
			             <?php if ($site_id == 1 || $site_id == 6){ ?>
                                  <div class="form-group">
                                    <label for="enableFillerContent">Display Filler Text if Needed</label>
                                    <div class="input-group" id="custom-group-addon">
    	                               <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you wish to display filler content text when no Gallery Content is found."></span></span>
                                      <select name="enable_filler_content" id="enableFillerContent" class="form-control input-sm">
		                          <option <?php if (isset($editdata['enable_filler_content']) && $editdata['enable_filler_content']==1){echo 'selected="selected"'; } ?> value="1">No</option>
		                          <option <?php if (isset($editdata['enable_filler_content']) && $editdata['enable_filler_content']==2){echo 'selected="selected"'; } ?> value="2">Yes</option>
                                      </select>
    	                             </div>
                                  </div>

                                  <!-- Bongacam
                                  ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
			      	      <?php } else if ($site_id == 2){ ?>
                                  <div class="form-group">
                                    <label for="enableFillerContent">Display Filler Text if Needed</label>
                                    <div class="input-group" id="custom-group-addon">
    	                               <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you wish to display filler content text when no Gallery Content is found."></span></span>
                                      <select name="enable_filler_content" onchange="if (this.options[this.selectedIndex].value=='1'){show_three();} else if (this.options[this.selectedIndex].value=='2'){show_four();} else {clear_forms();}" id="enableFillerContent" class="form-control input-sm">
		                          <option <?php if (isset($editdata['enable_filler_content']) && $editdata['enable_filler_content']==1){echo 'selected="selected"'; } ?> value="1">No</option>
		                          <option <?php if (isset($editdata['enable_filler_content']) && $editdata['enable_filler_content']==2){echo 'selected="selected"'; } ?> value="2">Yes</option>
                                      </select>
    	                             </div>
                                  </div>
                                  <div id="div_filler_content" style="display:none;">
                                    <div class="form-group">
                                      <label for="fillerTextType">Filler Text Type</label>
                                      <div class="input-group" id="custom-group-addon">
    	                                 <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose which model's bio content you wish to display as filler content text."></span></span>
                                        <select name="which_filler_content" id="fillerTextType" class="form-control input-sm">
		                            <option <?php if (isset($editdata['which_filler_content']) && $editdata['which_filler_content']==1){echo 'selected="selected"'; } ?> value="1">What Turns Me On</option>
		                            <option <?php if (isset($editdata['which_filler_content']) && $editdata['which_filler_content']==2){echo 'selected="selected"'; } ?> value="2">What Turns Me Off</option>
		                            <option <?php if (isset($editdata['which_filler_content']) && $editdata['which_filler_content']==3){echo 'selected="selected"'; } ?> value="3">All of The Above (2)</option>
                                        </select>
    	                               </div>
                                    </div>
                                    <div class="form-group">
                                      <label for="truncateFillerContent">Truncate Filler Text</label>
                                      <div class="input-group" id="custom-group-addon">
    	                                 <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you wish to truncate the filler content text."></span></span>
                                        <select name="truncate_filler_content" id="truncateFillerContent" class="form-control input-sm">
		                            <option <?php if (isset($editdata['truncate_filler_content']) && $editdata['truncate_filler_content']==1){echo 'selected="selected"'; } ?> value="1">No</option>
		                            <option <?php if (isset($editdata['truncate_filler_content']) && $editdata['truncate_filler_content']==2){echo 'selected="selected"'; } ?> value="2">Yes, max 170 characters</option>
                                        </select>
    	                               </div>
                                    </div>
                                    <div class="form-group">
                                      <label for="removeRussianText">Remove Russian Text</label>
                                      <div class="input-group" id="custom-group-addon">
    	                                 <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you wish to remove Russian text when found in the model's content. Not that sometimes it means that no content at all will be left."></span></span>
                                        <select name="remove_russian_text" id="removeRussianText" class="form-control input-sm">
		                            <option <?php if (isset($editdata['remove_russian_text']) && $editdata['remove_russian_text']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		                            <option <?php if (isset($editdata['remove_russian_text']) && $editdata['remove_russian_text']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                                        </select>
    	                               </div>
                                    </div>
                                  </div>

                                  <!-- Livejasmin & CO
                                  ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
			      	      <?php } else if ($site_id == 3 || $site_id == 10 || $site_id == 11 || $site_id == 12 || $site_id == 13){ ?>
                                  <div class="form-group">
                                    <label for="enableFillerContent">Display Filler Text if Needed</label>
                                    <div class="input-group" id="custom-group-addon">
    	                               <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you wish to display filler content text when no Gallery Content is found."></span></span>
                                      <select name="enable_filler_content" onchange="if (this.options[this.selectedIndex].value=='1'){show_three();} else if (this.options[this.selectedIndex].value=='2'){show_four();} else {clear_forms();}" id="enableFillerContent" class="form-control input-sm">
		                          <option <?php if (isset($editdata['enable_filler_content']) && $editdata['enable_filler_content']==1){echo 'selected="selected"'; } ?> value="1">No</option>
		                          <option <?php if (isset($editdata['enable_filler_content']) && $editdata['enable_filler_content']==2){echo 'selected="selected"'; } ?> value="2">Yes</option>
                                      </select>
    	                             </div>
                                  </div>
                                  <div id="div_filler_content" style="display:none;">
                                    <div class="form-group">
                                      <label for="fillerTextType">Filler Text Type</label>
                                      <div class="input-group" id="custom-group-addon">
    	                                 <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose which model's bio content you wish to display as filler content text."></span></span>
                                        <select name="which_filler_content" id="fillerTextType" class="form-control input-sm">
		                            <option <?php if (isset($editdata['which_filler_content']) && $editdata['which_filler_content']==1){echo 'selected="selected"'; } ?> value="1">My Biography</option>
		                            <option <?php if (isset($editdata['which_filler_content']) && $editdata['which_filler_content']==2){echo 'selected="selected"'; } ?> value="2">What Turns Me On</option>
		                            <option <?php if (isset($editdata['which_filler_content']) && $editdata['which_filler_content']==3){echo 'selected="selected"'; } ?> value="3">What Turns Me Off</option>
		                            <option <?php if (isset($editdata['which_filler_content']) && $editdata['which_filler_content']==4){echo 'selected="selected"'; } ?> value="4">All of The Above (3)</option>
                                        </select>
    	                               </div>
                                    </div>
                                    <div class="form-group">
                                      <label for="truncateFillerContent">Truncate Filler Text</label>
                                      <div class="input-group" id="custom-group-addon">
    	                                 <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you wish to truncate the filler content text."></span></span>
                                        <select name="truncate_filler_content" id="truncateFillerContent" class="form-control input-sm">
		                            <option <?php if (isset($editdata['truncate_filler_content']) && $editdata['truncate_filler_content']==1){echo 'selected="selected"'; } ?> value="1">No</option>
		                            <option <?php if (isset($editdata['truncate_filler_content']) && $editdata['truncate_filler_content']==2){echo 'selected="selected"'; } ?> value="2">Yes, max 170 characters</option>
                                        </select>
    	                               </div>
                                    </div>
                                  </div>

                                  <!-- Imlive
                                  ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
			      	      <?php } else if ($site_id == 4){ ?>
                                  <div class="form-group">
                                    <label for="enableFillerContent">Display Filler Text if Needed</label>
                                    <div class="input-group" id="custom-group-addon">
    	                               <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you wish to display filler content text when no Gallery Content is found."></span></span>
                                      <select name="enable_filler_content" onchange="if (this.options[this.selectedIndex].value=='1'){show_three();} else if (this.options[this.selectedIndex].value=='2'){show_four();} else {clear_forms();}" id="enableFillerContent" class="form-control input-sm">
		                          <option <?php if (isset($editdata['enable_filler_content']) && $editdata['enable_filler_content']==1){echo 'selected="selected"'; } ?> value="1">No</option>
		                          <option <?php if (isset($editdata['enable_filler_content']) && $editdata['enable_filler_content']==2){echo 'selected="selected"'; } ?> value="2">Yes</option>
                                      </select>
    	                             </div>
                                  </div>
                                  <div id="div_filler_content" style="display:none;">
                                    <div class="form-group">
                                      <label for="fillerTextType">Filler Text Type</label>
                                      <div class="input-group" id="custom-group-addon">
    	                                 <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose which model's bio content you wish to display as filler content text."></span></span>
                                        <select name="which_filler_content" id="fillerTextType" class="form-control input-sm">
		                            <option <?php if (isset($editdata['which_filler_content']) && $editdata['which_filler_content']==1){echo 'selected="selected"'; } ?> value="1">About Me</option>
		                            <option <?php if (isset($editdata['which_filler_content']) && $editdata['which_filler_content']==2){echo 'selected="selected"'; } ?> value="2">What Turns Me On</option>
		                            <option <?php if (isset($editdata['which_filler_content']) && $editdata['which_filler_content']==3){echo 'selected="selected"'; } ?> value="3">What Turns Me Off</option>
		                            <option <?php if (isset($editdata['which_filler_content']) && $editdata['which_filler_content']==4){echo 'selected="selected"'; } ?> value="4">My Expertise</option>
		                            <option <?php if (isset($editdata['which_filler_content']) && $editdata['which_filler_content']==5){echo 'selected="selected"'; } ?> value="5">My Description</option>
		                            <option <?php if (isset($editdata['which_filler_content']) && $editdata['which_filler_content']==6){echo 'selected="selected"'; } ?> value="6">All of The Above (5)</option>
                                        </select>
    	                               </div>
                                    </div>
                                    <div class="form-group">
                                      <label for="truncateFillerContent">Truncate Filler Text</label>
                                      <div class="input-group" id="custom-group-addon">
    	                                 <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you wish to truncate the filler content text."></span></span>
                                        <select name="truncate_filler_content" id="truncateFillerContent" class="form-control input-sm">
		                            <option <?php if (isset($editdata['truncate_filler_content']) && $editdata['truncate_filler_content']==1){echo 'selected="selected"'; } ?> value="1">No</option>
		                            <option <?php if (isset($editdata['truncate_filler_content']) && $editdata['truncate_filler_content']==2){echo 'selected="selected"'; } ?> value="2">Yes, max 170 characters</option>
                                        </select>
    	                               </div>
                                    </div>
                                  </div>

                                  <!-- Streamate & CO
                                  ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
			      	      <?php } else if ($site_id == 5 || $site_id == 8 || $site_id == 9){ ?>
                                  <div class="form-group">
                                    <label for="enableFillerContent">Display Filler Text if Needed</label>
                                    <div class="input-group" id="custom-group-addon">
    	                               <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you wish to display filler content text when no Gallery Content is found."></span></span>
                                      <select name="enable_filler_content" onchange="if (this.options[this.selectedIndex].value=='1'){show_three();} else if (this.options[this.selectedIndex].value=='2'){show_four();} else {clear_forms();}" id="enableFillerContent" class="form-control input-sm">
		                          <option <?php if (isset($editdata['enable_filler_content']) && $editdata['enable_filler_content']==1){echo 'selected="selected"'; } ?> value="1">No</option>
		                          <option <?php if (isset($editdata['enable_filler_content']) && $editdata['enable_filler_content']==2){echo 'selected="selected"'; } ?> value="2">Yes</option>
                                      </select>
    	                             </div>
                                  </div>
                                  <div id="div_filler_content" style="display:none;">
                                    <div class="form-group">
                                      <label for="fillerTextType">Filler Text Type</label>
                                      <div class="input-group" id="custom-group-addon">
    	                                 <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose which model's bio content you wish to display as filler content text."></span></span>
                                        <select name="which_filler_content" id="fillerTextType" class="form-control input-sm">
		                            <option <?php if (isset($editdata['which_filler_content']) && $editdata['which_filler_content']==1){echo 'selected="selected"'; } ?> value="1">About My show</option>
		                            <option <?php if (isset($editdata['which_filler_content']) && $editdata['which_filler_content']==2){echo 'selected="selected"'; } ?> value="2">What Turns Me On</option>
		                            <option <?php if (isset($editdata['which_filler_content']) && $editdata['which_filler_content']==3){echo 'selected="selected"'; } ?> value="3">My Expertise</option>
		                            <option <?php if (isset($editdata['which_filler_content']) && $editdata['which_filler_content']==4){echo 'selected="selected"'; } ?> value="4">All of The Above (3)</option>
                                        </select>
    	                               </div>
                                    </div>
                                    <div class="form-group">
                                      <label for="truncateFillerContent">Truncate Filler Text</label>
                                      <div class="input-group" id="custom-group-addon">
    	                                 <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you wish to truncate the filler content text."></span></span>
                                        <select name="truncate_filler_content" id="truncateFillerContent" class="form-control input-sm">
		                            <option <?php if (isset($editdata['truncate_filler_content']) && $editdata['truncate_filler_content']==1){echo 'selected="selected"'; } ?> value="1">No</option>
		                            <option <?php if (isset($editdata['truncate_filler_content']) && $editdata['truncate_filler_content']==2){echo 'selected="selected"'; } ?> value="2">Yes, max 170 characters</option>
                                        </select>
    	                               </div>
                                    </div>
                                  </div>

                                  <!-- Xlovecam
                                  ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
			      	      <?php } else if ($site_id == 7){ ?>
                                  <div class="form-group">
                                    <label for="enableFillerContent">Display Filler Text if Needed</label>
                                    <div class="input-group" id="custom-group-addon">
    	                               <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you wish to display filler content text when no Gallery Content is found."></span></span>
                                      <select name="enable_filler_content" onchange="if (this.options[this.selectedIndex].value=='1'){show_three();} else if (this.options[this.selectedIndex].value=='2'){show_four();} else {clear_forms();}" id="enableFillerContent" class="form-control input-sm">
		                          <option <?php if (isset($editdata['enable_filler_content']) && $editdata['enable_filler_content']==1){echo 'selected="selected"'; } ?> value="1">No</option>
		                          <option <?php if (isset($editdata['enable_filler_content']) && $editdata['enable_filler_content']==2){echo 'selected="selected"'; } ?> value="2">Yes</option>
                                      </select>
    	                             </div>
                                  </div>
                                  <div id="div_filler_content" style="display:none;">
                                    <div class="form-group">
                                      <label for="fillerTextType">Filler Text Type</label>
                                      <div class="input-group" id="custom-group-addon">
    	                                 <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose which model's bio content you wish to display as filler content text."></span></span>
                                        <select name="which_filler_content" id="fillerTextType" class="form-control input-sm">
		                            <option <?php if (isset($editdata['which_filler_content']) && $editdata['which_filler_content']==1){echo 'selected="selected"'; } ?> value="1">What Turns Me On</option>
		                            <option <?php if (isset($editdata['which_filler_content']) && $editdata['which_filler_content']==2){echo 'selected="selected"'; } ?> value="2">What Turns Me Off</option>
		                            <option <?php if (isset($editdata['which_filler_content']) && $editdata['which_filler_content']==3){echo 'selected="selected"'; } ?> value="3">Favorite Position</option>
		                            <option <?php if (isset($editdata['which_filler_content']) && $editdata['which_filler_content']==4){echo 'selected="selected"'; } ?> value="4">Fetish</option>
		                            <option <?php if (isset($editdata['which_filler_content']) && $editdata['which_filler_content']==5){echo 'selected="selected"'; } ?> value="5">Personnal Message</option>
		                            <option <?php if (isset($editdata['which_filler_content']) && $editdata['which_filler_content']==6){echo 'selected="selected"'; } ?> value="6">Orientation</option>
		                            <option <?php if (isset($editdata['which_filler_content']) && $editdata['which_filler_content']==7){echo 'selected="selected"'; } ?> value="7">All of The Above (6)</option>
                                        </select>
    	                               </div>
                                    </div>
                                    <div class="form-group">
                                      <label for="truncateFillerContent">Truncate Filler Text</label>
                                      <div class="input-group" id="custom-group-addon">
    	                                 <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you wish to truncate the filler content text."></span></span>
                                        <select name="truncate_filler_content" id="truncateFillerContent" class="form-control input-sm">
		                            <option <?php if (isset($editdata['truncate_filler_content']) && $editdata['truncate_filler_content']==1){echo 'selected="selected"'; } ?> value="1">No</option>
		                            <option <?php if (isset($editdata['truncate_filler_content']) && $editdata['truncate_filler_content']==2){echo 'selected="selected"'; } ?> value="2">Yes, max 170 characters</option>
                                        </select>
    	                               </div>
                                    </div>
                                  </div>
			      	      <?php } ?>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="admin-box-panel-wrapper-2 receive-funds-button-panel">
                        <div class="panel panel-primary">
                          <div class="panel-body">

    		              <!-- Start Save Setings Button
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