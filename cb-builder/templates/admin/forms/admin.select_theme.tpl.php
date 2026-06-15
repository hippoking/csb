      <div class="admin-box-zones-code-top">
        <div class="panel-view-zones panel-default-view-zones">
          <div class="panel-heading-view-zones">
            <div class="view-zone-max-url">
              <span class="glyphicon glyphicon-th max-glyphicon-space"></span>&nbsp; <strong>Admin &raquo; Select Theme</strong>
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
              <div><strong>Success!</strong> Your theme selection was updated.</div>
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
                    <h5>Theme Details</h5> 
                  </div>
                </div>
                <div class="panel-body">

                  <!-- Start Theme Details
                  ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                  <div class="panel-zone-reset panel-default">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="selectTheme">Select Theme</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Select a theme."></span></span>
                          <select name="select_theme" id="selectTheme" class="form-control input-sm">
                            <?php if (!isset($editdata['select_theme'])){$editdata['select_theme']='';} find_theme_folders($editdata['select_theme']); ?>
                          </select>
    	                 </div>
                        <div class="step-box" id="info-box-space">
                          <p><span class="glyphicon glyphicon-flag"></span>&nbsp; To customize your site, you can get another theme from our <a href="http://www.roboscripts.net/product-category/csb-custom-themes/" target="_blank"><strong>Theme Store</strong></a>.</p>
                        </div>
                      </div>
                      <?php if (!validate_mu_install()){ ?>
                           <hr />
                           <div class="form-group" id="custom-colors">
                        		<label for="colorTheme" class="custom-color-picker">Theme Default Color</label>
                                   <input type="text" name="custom_theme_color" id="custom-theme" value="<?php if (isset($editdata['custom_theme_color'])){ echo $editdata['custom_theme_color']; } ?>" />
                                   <script>
					$("#custom-theme").spectrum({
    						preferredFormat: "hex",
    						showInput: true,
    						showPalette: true,
    						palette: [["red", "rgba(0, 255, 0, .5)", "rgb(0, 0, 255)"]],
    						color: "<?php if (empty($editdata['custom_theme_color'])){ echo '#f47321';} else { echo $editdata['custom_theme_color']; } ?>"
					});
					</script>

                        	<div class="step-box" id="info-box-space">
                          	<p><i class="fa fa-flag" id="min-fa-space-pn-2"></i>&nbsp; This will change the color of the logo, links, etc. To restore to default enter the default color listed below.</p>
                          	<p>Robo Default default value: <strong>#ffffff</strong></p>
                          	<p>Robo Arimo default value: <strong>#f47321</strong></p>
                          	<p>Robo Black default value: <strong>#6ac045</strong></p>
                          	<p>Robo Redish default value: <strong>#ff9999</strong></p>
                        	</div>
    	                 	</div>
                            <hr />
                      	<div class="form-group" id="custom-colors">
                        		<label for="colorBack" class="custom-color-picker">Background Color</label>
                                   <input type="text" name="background_theme_color" id="background-theme" value="<?php if (isset($editdata['background_theme_color'])){ echo $editdata['background_theme_color']; } ?>" />
                                   <script>
					$("#background-theme").spectrum({
    						preferredFormat: "hex",
    						showInput: true,
    						showPalette: true,
    						palette: [["red", "rgba(0, 255, 0, .5)", "rgb(0, 0, 255)"]],
    						color: "<?php if (empty($editdata['background_theme_color'])){ echo '#ffffff';} else { echo $editdata['background_theme_color']; } ?>"
					});
					</script>

                        	<div class="step-box" id="info-box-space">
                          	<p><i class="fa fa-flag" id="min-fa-space-pn-2"></i>&nbsp; This will change the color of the background. To restore to default enter the default color listed below.</p>
                          	<p>Robo Default default value: <strong>#ffffff</strong></p>
                          	<p>Robo Arimo default value: <strong>#ffffff</strong></p>
                          	<p>Robo Black default value: <strong>#1d1d1d</strong></p>
                          	<p>Robo Redish default value: <strong>#a60000</strong></p>
                        	</div>
    	                 	</div>
                            <hr />
                      	<div class="form-group" id="custom-colors">
                        		<label for="colorTheme" class="custom-color-picker">Header Menu Bar Color</label>
                                   <input type="text" name="header_bar_color" id="custom-header-bar" value="<?php if (isset($editdata['header_bar_color'])){ echo $editdata['header_bar_color']; } ?>" />
                                   <script>
					$("#custom-header-bar").spectrum({
    						preferredFormat: "hex",
    						showInput: true,
    						showPalette: true,
    						palette: [["red", "rgba(0, 255, 0, .5)", "rgb(0, 0, 255)"]],
    						color: "<?php if (empty($editdata['header_bar_color'])){ echo '#262d5e';} else { echo $editdata['header_bar_color']; } ?>"
					});
					</script>

                        	<div class="step-box" id="info-box-space">
                          	<p><i class="fa fa-flag" id="min-fa-space-pn-2"></i>&nbsp; This will change the header menu bar. To restore to default enter the default color listed below.</p>
                          	<p>Robo Default default value: <strong>#000000</strong></p>
                          	<p>Robo Arimo default value: <strong>#262d5e</strong></p>
                          	<p>Robo Black default value: <strong>#222222</strong></p>
                          	<p>Robo Redish default value: <strong>#da0000</strong></p>
                        	</div>
    	                 	</div>
                            <hr />
                      	<div class="form-group" id="custom-colors">
                        		<label for="colorTheme" class="custom-color-picker">Thumb Background Color</label>
                                   <input type="text" name="thumb_back_color" id="custom-thumb-back" value="<?php if (isset($editdata['thumb_back_color'])){ echo $editdata['thumb_back_color']; } ?>" />
                                   <script>
					$("#custom-thumb-back").spectrum({
    						preferredFormat: "hex",
    						showInput: true,
    						showPalette: true,
    						palette: [["red", "rgba(0, 255, 0, .5)", "rgb(0, 0, 255)"]],
    						color: "<?php if (empty($editdata['thumb_back_color'])){ echo '#f5f6f8';} else { echo $editdata['thumb_back_color']; } ?>"
					});
					</script>

                        	<div class="step-box" id="info-box-space">
                          	<p><i class="fa fa-flag" id="min-fa-space-pn-2"></i>&nbsp; This will change the color of thumb background box. To restore to default enter the default color listed below.</p>
                          	<p>Robo Default default value: <strong>#fefefe</strong></p>
                          	<p>Robo Arimo default value: <strong>#f5f6f8</strong></p>
                          	<p>Robo Black default value: <strong>#171717</strong></p>
                          	<p>Robo Redish default value: <strong>#a60000</strong></p>
                        	</div>
    	                 	</div>
                            <hr />
                      	<div class="form-group" id="custom-colors">
                        		<label for="colorTheme" class="custom-color-picker">Thumb Link Color</label>
                                   <input type="text" name="thumb_link_color" id="custom-thumb-link" value="<?php if (isset($editdata['thumb_link_color'])){ echo $editdata['thumb_link_color']; } ?>" />
                                   <script>
					$("#custom-thumb-link").spectrum({
    						preferredFormat: "hex",
    						showInput: true,
    						showPalette: true,
    						palette: [["red", "rgba(0, 255, 0, .5)", "rgb(0, 0, 255)"]],
    						color: "<?php if (empty($editdata['thumb_link_color'])){ echo '#262d5e';} else { echo $editdata['thumb_link_color']; } ?>"
					});
					</script>

                        	<div class="step-box" id="info-box-space">
                          	<p><i class="fa fa-flag" id="min-fa-space-pn-2"></i>&nbsp; This will change the color of thumb's model name. To restore to default enter the default color listed below.</p>
                          	<p>Robo Default default value: <strong>#7b7b7b</strong></p>
                          	<p>Robo Arimo default value: <strong>#262d5e</strong></p>
                          	<p>Robo Black default value: <strong>#919191</strong></p>
                          	<p>Robo Redish default value: <strong>#ffffff</strong></p>
                        	</div>
    	                 	</div>
                            <hr />
                      	<div class="form-group" id="custom-colors">
                        		<label for="colorTheme" class="custom-color-picker">Thumb Text Color</label>
                                   <input type="text" name="thumb_text_color" id="custom-thumb-text" value="<?php if (isset($editdata['thumb_text_color'])){ echo $editdata['thumb_text_color']; } ?>" />
                                   <script>
					$("#custom-thumb-text").spectrum({
    						preferredFormat: "hex",
    						showInput: true,
    						showPalette: true,
    						palette: [["red", "rgba(0, 255, 0, .5)", "rgb(0, 0, 255)"]],
    						color: "<?php if (empty($editdata['thumb_text_color'])){ echo '#6d6d6d';} else { echo $editdata['thumb_text_color']; } ?>"
					});
					</script>

                        	<div class="step-box" id="info-box-space">
                          	<p><i class="fa fa-flag" id="min-fa-space-pn-2"></i>&nbsp; This will change the color of text inside the thumb box. To restore to default enter the default color listed below.</p>
                          	<p>Robo Default default value: <strong>N/A</strong></p>
                          	<p>Robo Arimo default value: <strong>#6d6d6d</strong></p>
                          	<p>Robo Black default value: <strong>#6d6d6d</strong></p>
                          	<p>Robo Redish default value: <strong>#ffffff</strong></p>
                        	</div>
    	                 	</div>
                            <hr />
                      	<div class="form-group" id="custom-colors">
                        		<label for="colorTheme" class="custom-color-picker">Bio Background Color</label>
                                   <input type="text" name="bio_back_color" id="custom-bio-back" value="<?php if (isset($editdata['bio_back_color'])){ echo $editdata['bio_back_color']; } ?>" />
                                   <script>
					$("#custom-bio-back").spectrum({
    						preferredFormat: "hex",
    						showInput: true,
    						showPalette: true,
    						palette: [["red", "rgba(0, 255, 0, .5)", "rgb(0, 0, 255)"]],
    						color: "<?php if (empty($editdata['bio_back_color'])){ echo '#f0f0f3';} else { echo $editdata['bio_back_color']; } ?>"
					});
					</script>

                        	<div class="step-box" id="info-box-space">
                          	<p><i class="fa fa-flag" id="min-fa-space-pn-2"></i>&nbsp; This will change the color of text inside the thumb box. To restore to default enter the default color listed below.</p>
                          	<p>Robo Default default value: <strong>#f7f7f7</strong></p>
                          	<p>Robo Arimo default value: <strong>#f0f0f3</strong></p>
                          	<p>Robo Black default value: <strong>#171717</strong></p>
                          	<p>Robo Redish default value: <strong>#300000</strong></p>
                        	</div>
    	                 	</div>
                            <hr />
                      	<div class="form-group" id="custom-colors">
                        		<label for="colorTheme" class="custom-color-picker">Footer Background Color</label>
                                   <input type="text" name="footer_back_color" id="custom-footer-back" value="<?php if (isset($editdata['footer_back_color'])){ echo $editdata['footer_back_color']; } ?>" />
                                   <script>
					$("#custom-footer-back").spectrum({
    						preferredFormat: "hex",
    						showInput: true,
    						showPalette: true,
    						palette: [["red", "rgba(0, 255, 0, .5)", "rgb(0, 0, 255)"]],
    						color: "<?php if (empty($editdata['footer_back_color'])){ echo '#202650';} else { echo $editdata['footer_back_color']; } ?>"
					});
					</script>

                        	<div class="step-box" id="info-box-space">
                          	<p><i class="fa fa-flag" id="min-fa-space-pn-2"></i>&nbsp; This will change the color of the footer section. To restore to default enter the default color listed below.</p>
                          	<p>Robo Default default value: <strong>#000000</strong></p>
                          	<p>Robo Arimo default value: <strong>#202650</strong></p>
                          	<p>Robo Black default value: <strong>#171717</strong></p>
                          	<p>Robo Redish default value: <strong>#500000</strong></p>
                        	</div>
    	                 	</div>
                            <hr />
                      	<div class="form-group" id="custom-colors">
                        		<label for="colorTheme" class="custom-color-picker">Footer Text Color</label>
                                   <input type="text" name="footer_text_color" id="custom-footer-text" value="<?php if (isset($editdata['footer_text_color'])){ echo $editdata['footer_text_color']; } ?>" />
                                   <script>
					$("#custom-footer-text").spectrum({
    						preferredFormat: "hex",
    						showInput: true,
    						showPalette: true,
    						palette: [["red", "rgba(0, 255, 0, .5)", "rgb(0, 0, 255)"]],
    						color: "<?php if (empty($editdata['footer_text_color'])){ echo '#919191';} else { echo $editdata['footer_text_color']; } ?>"
					});
					</script>

                        	<div class="step-box" id="info-box-space">
                          	<p><i class="fa fa-flag" id="min-fa-space-pn-2"></i>&nbsp; This will change the color of the text in the footer section. To restore to default enter the default color listed below.</p>
                          	<p>Robo Default default value: <strong>#919191</strong></p>
                          	<p>Robo Arimo default value: <strong>#919191</strong></p>
                          	<p>Robo Black default value: <strong>#919191</strong></p>
                          	<p>Robo Redish default value: <strong>#ff9999</strong></p>
                        	</div>
    	                 	</div>
                            <hr />
                        	<div class="form-group">
                          	       <label for="logoFont">Logo Font</label>
                                   <div class="input-group" id="custom-group-addon">
    	                               <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Enter the logo new font"></span></span>
  		              	   <input type="text" name="logo_font" id="logoFont" class="form-control input-sm" placeholder="Enter the logo new font" value="<?php if (isset($editdata['logo_font'])){ echo $editdata['logo_font']; } ?>">
    	                   	       </div>
                        	       <div class="step-box" id="info-box-space">
                          	         <p><i class="fa fa-flag" id="min-fa-space-pn-2"></i>&nbsp; This will change the font of the logo. To restore to default just empty the field and save.</p>
                        	       </div>
    	                   	</div>
                            <hr />
                        	<div class="form-group">
                          		<label for="siteFont">Site Font</label>
                                   <div class="input-group" id="custom-group-addon">
    	                               <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Enter the site new font"></span></span>
  		              	   <input type="text" name="site_font" id="siteFont" class="form-control input-sm" placeholder="Enter the site new font" value="<?php if (isset($editdata['site_font'])){ echo $editdata['site_font']; } ?>">
    	                   	       </div>
                        	       <div class="step-box" id="info-box-space">
                          	         <p><i class="fa fa-flag" id="min-fa-space-pn-2"></i>&nbsp; This will change the font of the site. To restore to default just empty the field and save.</p>
                        	       </div>
    	                   	</div>
                        <?php } ?>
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