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
                      	<div class="form-group" id="custom-colors">
                        		<label for="colorBack" class="custom-color-picker">Background Color</label>
                                   <input type="text" name="background_theme_color" id="background-theme" value="<?php if (isset($editdata['background_theme_color'])){ echo $editdata['background_theme_color']; } ?>" />
                                   <script>
					$("#background-theme").spectrum({
    						preferredFormat: "hex",
    						showInput: true,
    						showPalette: true,
    						palette: [["red", "rgba(0, 255, 0, .5)", "rgb(0, 0, 255)"]],
    						color: "<?php if (empty($editdata['background_theme_color'])){ echo '#fefefe';} else { echo $editdata['background_theme_color']; } ?>"
					});
					</script>

                        	<div class="step-box" id="info-box-space">
                          	<p><i class="fa fa-flag" id="min-fa-space-pn-2"></i>&nbsp; This will change the color of the background. To restore to default enter the default color listed below.</p>
                          	<p>Robo Mondeo default value: <strong>#fefefe</strong></p>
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
    						color: "<?php if (empty($editdata['header_bar_color'])){ echo '#1e6075';} else { echo $editdata['header_bar_color']; } ?>"
					});
					</script>

                        	<div class="step-box" id="info-box-space">
                          	<p><i class="fa fa-flag" id="min-fa-space-pn-2"></i>&nbsp; This will change the header menu bar. To restore to default enter the default color listed below.</p>
                          	<p>Robo Mondeo default value: <strong>#1e6075</strong></p>
                        	</div>
    	                 	</div>
                            <hr />
                      	<div class="form-group" id="custom-colors">
                        		<label for="colorTheme" class="custom-color-picker">Header Link Color</label>
                                   <input type="text" name="header_link_color" id="custom-thumb-back" value="<?php if (isset($editdata['header_link_color'])){ echo $editdata['header_link_color']; } ?>" />
                                   <script>
					$("#custom-thumb-back").spectrum({
    						preferredFormat: "hex",
    						showInput: true,
    						showPalette: true,
    						palette: [["red", "rgba(0, 255, 0, .5)", "rgb(0, 0, 255)"]],
    						color: "<?php if (empty($editdata['header_link_color'])){ echo '#c2cbce';} else { echo $editdata['header_link_color']; } ?>"
					});
					</script>

                        	<div class="step-box" id="info-box-space">
                          	<p><i class="fa fa-flag" id="min-fa-space-pn-2"></i>&nbsp; This will change the color of links in the header. To restore to default enter the default color listed below.</p>
                          	<p>Robo Mondeo default value: <strong>#c2cbce</strong></p>
                        	</div>
    	                 	</div>
                            <hr />
                      	<div class="form-group" id="custom-colors">
                        		<label for="colorTheme" class="custom-color-picker">Header Menu Hover Color</label>
                                   <input type="text" name="header_link_hover_color" id="custom-thumb-link" value="<?php if (isset($editdata['header_link_hover_color'])){ echo $editdata['header_link_hover_color']; } ?>" />
                                   <script>
					$("#custom-thumb-link").spectrum({
    						preferredFormat: "hex",
    						showInput: true,
    						showPalette: true,
    						palette: [["red", "rgba(0, 255, 0, .5)", "rgb(0, 0, 255)"]],
    						color: "<?php if (empty($editdata['header_link_hover_color'])){ echo '#174554';} else { echo $editdata['header_link_hover_color']; } ?>"
					});
					</script>

                        	<div class="step-box" id="info-box-space">
                          	<p><i class="fa fa-flag" id="min-fa-space-pn-2"></i>&nbsp; This will change the color of menu options when you mouse over. To restore to default enter the default color listed below.</p>
                          	<p>Robo Mondeo default value: <strong>#174554</strong></p>
                        	</div>
    	                 	</div>
                            <hr />
                      	<div class="form-group" id="custom-colors">
                        		<label for="colorTheme" class="custom-color-picker">Header 2nd Menu Bar Color</label>
                                   <input type="text" name="header_second_color" id="custom-thumb-link-to" value="<?php if (isset($editdata['header_second_color'])){ echo $editdata['header_second_color']; } ?>" />
                                   <script>
					$("#custom-thumb-link-to").spectrum({
    						preferredFormat: "hex",
    						showInput: true,
    						showPalette: true,
    						palette: [["red", "rgba(0, 255, 0, .5)", "rgb(0, 0, 255)"]],
    						color: "<?php if (empty($editdata['header_second_color'])){ echo '#0e2a33';} else { echo $editdata['header_second_color']; } ?>"
					});
					</script>

                        	<div class="step-box" id="info-box-space">
                          	<p><i class="fa fa-flag" id="min-fa-space-pn-2"></i>&nbsp; This will change the color of bottom header menu bar. To restore to default enter the default color listed below.</p>
                          	<p>Robo Mondeo default value: <strong>#0e2a33</strong></p>
                        	</div>
    	                 	</div>
                            <hr />
                      	<div class="form-group" id="custom-colors">
                        		<label for="colorTheme" class="custom-color-picker">Text Color</label>
                                   <input type="text" name="text_color" id="custom-thumb-text" value="<?php if (isset($editdata['text_color'])){ echo $editdata['text_color']; } ?>" />
                                   <script>
					$("#custom-thumb-text").spectrum({
    						preferredFormat: "hex",
    						showInput: true,
    						showPalette: true,
    						palette: [["red", "rgba(0, 255, 0, .5)", "rgb(0, 0, 255)"]],
    						color: "<?php if (empty($editdata['text_color'])){ echo '#1e6075';} else { echo $editdata['text_color']; } ?>"
					});
					</script>

                        	<div class="step-box" id="info-box-space">
                          	<p><i class="fa fa-flag" id="min-fa-space-pn-2"></i>&nbsp; This will change the color of text and titles. To restore to default enter the default color listed below.</p>
                          	<p>Robo Mondeo default value: <strong>#1e6075</strong></p>
                        	</div>
    	                 	</div>
                            <hr />
                      	<div class="form-group" id="custom-colors">
                        		<label for="colorTheme" class="custom-color-picker">Split Lines (hr) Color</label>
                                   <input type="text" name="hr_color" id="custom-thumb-text-hr" value="<?php if (isset($editdata['hr_color'])){ echo $editdata['hr_color']; } ?>" />
                                   <script>
					$("#custom-thumb-text-hr").spectrum({
    						preferredFormat: "hex",
    						showInput: true,
    						showPalette: true,
    						palette: [["red", "rgba(0, 255, 0, .5)", "rgb(0, 0, 255)"]],
    						color: "<?php if (empty($editdata['hr_color'])){ echo '#eeeeee';} else { echo $editdata['hr_color']; } ?>"
					});
					</script>

                        	<div class="step-box" id="info-box-space">
                          	<p><i class="fa fa-flag" id="min-fa-space-pn-2"></i>&nbsp; This will change the color of split lines (hr). To restore to default enter the default color listed below.</p>
                          	<p>Robo Mondeo default value: <strong>#eeeeee</strong></p>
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
    						color: "<?php if (empty($editdata['bio_back_color'])){ echo '#f8f8f8';} else { echo $editdata['bio_back_color']; } ?>"
					});
					</script>

                        	<div class="step-box" id="info-box-space">
                          	<p><i class="fa fa-flag" id="min-fa-space-pn-2"></i>&nbsp; This will change the color of text inside the bio box on galleries. To restore to default enter the default color listed below.</p>
                          	<p>Robo Mondeo default value: <strong>#f8f8f8</strong></p>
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
    						color: "<?php if (empty($editdata['footer_back_color'])){ echo '#1e6075';} else { echo $editdata['footer_back_color']; } ?>"
					});
					</script>

                        	<div class="step-box" id="info-box-space">
                          	<p><i class="fa fa-flag" id="min-fa-space-pn-2"></i>&nbsp; This will change the color of the footer section. To restore to default enter the default color listed below.</p>
                          	<p>Robo Modeo default value: <strong>#1e6075</strong></p>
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
    						color: "<?php if (empty($editdata['footer_text_color'])){ echo '#c2cbce';} else { echo $editdata['footer_text_color']; } ?>"
					});
					</script>

                        	<div class="step-box" id="info-box-space">
                          	<p><i class="fa fa-flag" id="min-fa-space-pn-2"></i>&nbsp; This will change the color of the text in the footer section. To restore to default enter the default color listed below.</p>
                          	<p>Robo Mondeo default value: <strong>#c2cbce</strong></p>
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