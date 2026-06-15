      <div class="admin-box-zones-code-top">
        <div class="panel-view-zones panel-default-view-zones">
          <div class="panel-heading-view-zones">
            <div class="view-zone-max-url">
              <span class="glyphicon glyphicon-th"></span>&nbsp; <strong>Admin &raquo; Shortcodes</strong>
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
                <li class="<?php if(!isset($_GET['main_updated']) && !isset($_GET['gallery_updated']) || isset($_GET['main_updated']) && $_GET['main_updated'] == '1') {echo 'active';} ?>"><a href="#directory" data-toggle="tab">Add Shortcodes</a></li>
                <li class="<?php if(isset($_GET['gallery_updated']) && $_GET['gallery_updated'] == '1') {echo 'active';} ?>"><a href="#blogs" data-toggle="tab">View List</a></li>
              </ul>
              <div class="tab-content">
                <div class="tab-pane <?php if(!isset($_GET['main_updated']) && !isset($_GET['gallery_updated']) || isset($_GET['main_updated']) && $_GET['main_updated'] == '1') {echo 'active';} ?>" id="directory">
                  <div class="admin-box-blacklist">
                    <?php if (!isset($errormessage) && isset($_GET['main_updated']) && $_GET['main_updated'] == '1'){?>
                    <div id="alert-box" class="alert-custom alert-success fade in" role="alert">
                      <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                      <div id="error-list-box">
                        <strong>Success!</strong> Your settings were updated..</ br>
                      </div>
                    </div>
                    <?php } ?>

   	   <!-- Start Theme Form
          ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
          <form method="post" id="add-shortcodes" class="form-horizontal" role="form">
          <input type="hidden" name="update" value="1" />
            <div class="admin-box-panel-wrapper" id="receive-funds-top-panel">
              <div class="panel panel-primary">
                <div class="panel-titles-heading-wrap">
                  <div class="panel-zone-header-icon">
                    <span class="panel-zone-header-addon"><span class="glyphicon glyphicon-edit"></span></span>
                  </div>
                  <div class="panel-sidebar-title">
                    <h5>Shortcode Details</h5> 
                  </div>
                </div>
                <div class="panel-body">

                  <!-- Start Theme Details
                  ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                  <div class="panel-zone-reset panel-default">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="shortcode">Gallery Content</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
                          <textarea id="shortcode" name="shortcode" class="form-control input-sm" rows="12" placeholder="Enter your text including shortcodes"><?php if (isset($editdata['shortcode'])){ echo $editdata['shortcode']; } ?></textarea>
    	                 </div>
                        <div class="step-box" id="info-box-space">
                          <p><span class="glyphicon glyphicon-arrow-right"></span>&nbsp; That text will overwrite any text settings you've made in <dcode>Main Settings</dcode> regarding the text to display under the live chat applet or the image. You can add <dcode>HTML code</dcode> in that box.</p>
                          <p><span class="glyphicon glyphicon-arrow-right"></span>&nbsp; Just empty and save to disable.</p>
                          <p>An example for Chaturbate could be:<br />
                          Name: [name]<br />
                          Location: [location]<br />
                          Age: [age]<br /></p>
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
                <div class="tab-pane <?php if(isset($_GET['gallery_updated']) && $_GET['gallery_updated'] == '1') {echo 'active';} ?>" id="blogs">
                  <div class="admin-box-blacklist">


			<div class="panel-zone-reset-body">

                        	<div class="step-box">
                          	<p>These field shortcodes can be used in <strong>Add Shortcodes</strong> and will be replaced by the model's data.</p>
                        	</div>

                        	<div class="shortcodes-wrapper">
                            <h3>Chaturbate</h3>
                            <hr />
				<p>[name]<br />
				[is_new]<br />
				[num_followers]<br />
				[tags]<br />
				[iframe_embed_pps]<br /
				[iframe_embed_revshare]<br />
				[location]<br />
				[chat_room_url_pps]<br />
				[chat_room_url_revshare]<br />
				[spoken_languages]<br />
	  			[thumb]<br />
	  			[picture]<br />
				[current_show]<br />
				[birthday]<br />
				[is_hd]<br />
				[gender]<br />
				[age]<br />
				[category]<br />
				[room_subject]</p>
    	                 	</div>

                        	<div class="shortcodes-wrapper">
                            <h3>BongaCams</h3>
                            <hr />
				<p>[name]<br />
				[age]<br />
	  			[thumb]<br />
	  			[picture]<br />
				[category]<br />
				[turns_on]<br />
				[turns_off]<br />
				[members_count]<br />
				[current_show]<br />
				[gender]<br />
				[height]<br />
				[weight]<br />
				[ethnicity]<br />
				[hair_color]<br />
				[eye_color]<br />
				[bust_penis_size]<br />
				[pubic_hair]<br />
				[language]<br />
				[country]<br />
				[embed_chat_url]</p>
    	                 	</div>

                        	<div class="shortcodes-wrapper">
                            <h3>LiveJasmin / Cameraboys / MyTrannycams / Maturescam / Livesexasian</h3>
                            <hr />
	  			<p>[name]<br />
	  			[status]<br />
	  			[ethnicity]<br />
	  			[category]<br />
	  			[country]<br />
	  			[thumb]<br />
	  			[picture]<br />
	  			[biography]<br />
	  			[turnsOn]<br />
	  			[turnsOff]<br />
	  			[age]<br />
	  			[sexualPreference]<br />
	  			[gender]<br />
	  			[build]<br />
	  			[hairLength]<br />
	  			[hairColor]<br />
	  			[eyeColor]<br />
	  			[breastSize]<br />
	  			[penisSize]<br />
	  			[languages]<br />
	  			[appearances]<br />
	  			[tags]</p>
    	                 	</div>

                        	<div class="shortcodes-wrapper">
                            <h3>ImLive</h3>
                            <hr />
	  			<p>[name]<br />
	  			[BHID]<br />
	  			[Description]<br />
	  			[Expertise]<br />
	  			[AboutMe]<br />
	  			[TurnsOn]<br />
	  			[TurnsOff]<br />
	  			[Build]<br />
	  			[Measurements]<br />
	  			[Age]<br />
	  			[SexualPreferences]<br />
	  			[EyeColor]<br />
	  			[thumb]<br />
	  			[picture]<br />
	  			[Stars]<br />
	  			[category]<br />
	  			[Gender]<br />
	  			[CupSize]<br /> 
	  			[HairColor]<br />
	  			[HairLength]<br />
	  			[Ethnicity]<br />
	  			[Height]<br />
	  			[Weight]<br />
	  			[Kinkies]<br />
	  			[ToysOrProps]<br />
	  			[Languages]</p>
    	                 	</div>

                        	<div class="shortcodes-wrapper">
                            <h3>Streamate / Streamen / TSmate</h3>
                            <hr />
	  			<p>[Name]<br />
	  			[thumb]<br />
	  			[picture]<br />
	  			[category]<br />
	  			[Age]<br />
	  			[Height]<br />
	  			[Weight]<br />
	  			[Gender]<br />
	  			[SexPref]<br />
	  			[HairColor]<br />
	  			[EyeColor]<br />
	  			[Build]<br />
	  			[Tags]<br />
	  			[Measurements]<br />
	  			[Zodiac]<br />
	  			[Ethnicity]<br />
	  			[CupSize]<br />
	  			[Language]<br />
	  			[PubicHair]<br />
	  			[Country]<br />
	  			[About]<br />
	  			[Expertise]<br />
	  			[TurnOns]</p>
    	                 	</div>

                        	<div class="shortcodes-wrapper">
                            <h3>XloveCam</h3>
                            <hr />
	  			<p>[name]<br />
	  			[thumb]<br />
	  			[picture]<br />
	  			[category]<br />
	  			[age]<br />
	  			[gender]<br />
	  			[height]<br />
	  			[weight]<br />
	  			[haircolor]<br />
	  			[eyecolor]<br />
	  			[ethnicity]<br />
	  			[measurements]<br />
	  			[language]<br />
	  			[turnons]<br />
	  			[turnoffs]<br />
	  			[favoriteposition]<br />
	  			[orientation]<br />
	  			[fetish]<br />
	  			[personnalmessage]</p>
    	                 	</div>

                        	<div class="shortcodes-wrapper">
                            <h3>Camsoda</h3>
                            <hr />
				<p>[name]<br />
				[subject]<br />
				[viewers]<br />
				[gender]<br />
				[thumb]<br />
				[tags]</p>
    	                 	</div>

                        	<div class="shortcodes-wrapper">
                            <h3>Stripchat</h3>
                            <hr />
				<p>[username]<br />
				[thumb]<br />
				[country]<br />
				[gender]<br />
    	                 	</div>
    	              </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>