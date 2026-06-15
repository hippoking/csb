          <?php $site_id = cb_cam_site_check(); ?>
          <?php if (validate_mu_install()){$mu_install = true;} else {$mu_install = false;} ?>
          <div class="admin-box-effect">
            <div id="sidebar-admin">
              <div id="sidebar">
                <ul id="sidebar-main-nav">
                  <li class="nav">
                    <span class="icon-home"></span>
                    <a href="dashboard.php">Dashboard</a>				
                  </li>
                  <li class="nav <?php if (!$mu_install && $current_tab == 'cam_site.php'){echo 'active';} ?><?php if($current_tab == 'settings.php' || $current_tab == 'tag_filter.php' || $current_tab == 'caching.php' || $current_tab == 'model_status.php' || $current_tab == 'spinner_api.php') {echo 'active';} ?>">
                    <span class="icon-cog-alt"></span>
                    <a href="#">Configuration</a>				
                    <ul class="sidebar-sub-nav">
                      <?php if (!$mu_install){ ?>
                      <li class="<?php if($current_tab == 'cam_site.php') {echo 'active';} ?>"><a href="cam_site.php">Select Cam Site</a></li>
                      <?php } ?>
                      <li class="<?php if($current_tab == 'settings.php') {echo 'active';} ?>"><a href="settings.php">Main Settings</a></li>
                      <li class="<?php if($current_tab == 'model_status.php') {echo 'active';} ?>"><a href="model_status.php">Model Status</a></li>
			 <?php if (!$mu_install && ($site_id == 1 || $site_id == 6 || $site_id == 3 || $site_id == 10 || $site_id == 11 || $site_id == 12 || $site_id == 13 || $site_id == 5 || $site_id == 8 || $site_id == 9)){ ?>
                      <li class="<?php if($current_tab == 'tag_filter.php') {echo 'active';} ?>"><a href="tag_filter.php">Tag Filtering</a></li>
			 <?php } ?>
                      <li class="<?php if($current_tab == 'caching.php') {echo 'active';} ?>"><a href="caching.php">Cache System</a></li>
                      <li class="<?php if($current_tab == 'spinner_api.php') {echo 'active';} ?>"><a href="spinner_api.php">Chimp Rewriter API</a></li>
                    </ul>
                  </li>
                  <?php if ($mu_install){ ?>
                  <li class="nav <?php if($current_tab == 'mu_license.php' || $current_tab == 'cam_site.php' || $current_tab == 'mu_caching.php' || $current_tab == 'mu_footer_text.php' || $current_tab == 'mu_theme.php' || $current_tab == 'mu_select_sites.php' || $current_tab == 'mu_config_sites.php' || $current_tab == 'mu_exclude_categories.php' || $current_tab == 'mu_options.php' || $current_tab == 'mu_meta_title.php' || $current_tab == 'mu_meta_description.php' || $current_tab == 'mu_titles.php' || $current_tab == 'mu_text.php') {echo 'active';} ?>">
                    <span class="icon-layers"></span>
                    <a href="#">Multisite</a>			
                    <ul class="sidebar-sub-nav">
                      <li class="<?php if($current_tab == 'mu_license.php') {echo 'active';} ?>"><a href="mu_license.php">License</a></li>
                      <li class="<?php if($current_tab == 'mu_select_sites.php') {echo 'active';} ?>"><a href="mu_select_sites.php">Select Sites</a></li>
                      <li class="<?php if($current_tab == 'cam_site.php') {echo 'active';} ?>"><a href="cam_site.php">Select Twitter Site</a></li>
                      <li class="<?php if($current_tab == 'mu_config_sites.php') {echo 'active';} ?>"><a href="mu_config_sites.php">Configure Sites</a></li>
                      <li class="<?php if($current_tab == 'mu_exclude_categories.php') {echo 'active';} ?>"><a href="mu_exclude_categories.php">Exclude Categories</a></li>
                      <li class="<?php if($current_tab == 'mu_options.php') {echo 'active';} ?>"><a href="mu_options.php">Main Options</a></li>
                      <li class="<?php if($current_tab == 'mu_theme.php') {echo 'active';} ?>"><a href="mu_theme.php">Theme Colors</a></li>
                      <li class="<?php if($current_tab == 'mu_footer_text.php') {echo 'active';} ?>"><a href="mu_footer_text.php">Footer Text & Links</a></li>
                      <li class="<?php if($current_tab == 'mu_caching.php') {echo 'active';} ?>"><a href="mu_caching.php">Cache System</a></li>
                      <li class="<?php if($current_tab == 'mu_meta_title.php') {echo 'active';} ?>"><a href="mu_meta_title.php">Meta Title</a></li>
                      <li class="<?php if($current_tab == 'mu_meta_description.php') {echo 'active';} ?>"><a href="mu_meta_description.php">Meta Description</a></li>
                      <li class="<?php if($current_tab == 'mu_titles.php') {echo 'active';} ?>"><a href="mu_titles.php">Add / Edit Titles</a></li>
                      <li class="<?php if($current_tab == 'mu_text.php') {echo 'active';} ?>"><a href="mu_text.php">Add / Edit Text</a></li>
                    </ul>
                  </li>
                  <?php } ?>
                  <li class="nav <?php if($current_tab == 'seo_settings.php' || $current_tab == 'seo_title.php' || $current_tab == 'seo_description.php' ||  $current_tab == 'site_map.php') {echo 'active';} ?>">
                    <span class="icon-magnifying-glass"></span>
                    <a href="#">SEO</a>			
                    <ul class="sidebar-sub-nav">
                      <li class="<?php if($current_tab == 'seo_settings.php') {echo 'active';} ?>"><a href="seo_settings.php">Settings</a></li>
                      <li class="<?php if($current_tab == 'seo_title.php') {echo 'active';} ?>"><a href="seo_title.php">Meta Title</a></li>
                      <li class="<?php if($current_tab == 'seo_description.php') {echo 'active';} ?>"><a href="seo_description.php">Meta Description</a></li>
                      <li class="<?php if($current_tab == 'site_map.php') {echo 'active';} ?>"><a href="site_map.php">Site Map</a></li>
                    </ul>
                  </li>
                  <li class="nav <?php if($current_tab == 'header_links.php' || $current_tab == 'theme_options.php' || $current_tab == 'theme_text.php' || $current_tab == 'theme_titles.php' || $current_tab == 'tag_page.php' || $current_tab == 'logo.php' || $current_tab == 'select_theme.php') {echo 'active';} ?>">
                    <span class="icon-document-alt-stroke"></span>
                    <a href="#">Theme</a>			
                    <ul class="sidebar-sub-nav">
                      <li class="<?php if($current_tab == 'choose_theme.php') {echo 'active';} ?>"><a href="select_theme.php">Select Theme / Colors</a></li>
                      <li class="<?php if($current_tab == 'theme_options.php') {echo 'active';} ?>"><a href="theme_options.php">Theme Options</a></li>
                      <li class="<?php if($current_tab == 'logo.php') {echo 'active';} ?>"><a href="logo.php">Upload / Edit Logo</a></li>
                      <li class="<?php if($current_tab == 'header_links.php') {echo 'active';} ?>"><a href="header_links.php">Header Links</a></li>
                      <li class="<?php if($current_tab == 'theme_titles.php') {echo 'active';} ?>"><a href="theme_titles.php">Add / Edit Titles</a></li>
                      <li class="<?php if($current_tab == 'theme_text.php') {echo 'active';} ?>"><a href="theme_text.php">Add / Edit Text</a></li>
			 <?php if (!$mu_install && ($site_id == 1 || $site_id == 6 || $site_id == 3 || $site_id == 10 || $site_id == 11 || $site_id == 12 || $site_id == 13 || $site_id == 5 || $site_id == 8 || $site_id == 9)){ ?>
                      <li class="<?php if($current_tab == 'tag_page.php') {echo 'active';} ?>"><a href="tag_page.php">Tag Page</a></li>
			 <?php } ?>
                    </ul>
                  </li>
                  <li class="nav <?php if($current_tab == 'banners.php') {echo 'active';} ?>">
                    <span class="icon-new-window"></span>
                    <a href="#">Banners / Ads</a>			
                    <ul class="sidebar-sub-nav">
                      <li class="<?php if($current_tab == 'banners.php') {echo 'active';} ?>"><a href="banners.php">Manage</a></li>
                    </ul>
                  </li>
                  <li class="nav <?php if($current_tab == 'footer_links.php') {echo 'active';} ?>">
                    <span class="icon-loop"></span>
                    <a href="#">Footer Links</a>			
                    <ul class="sidebar-sub-nav">
                      <li class="<?php if($current_tab == 'footer_links.php') {echo 'active';} ?>"><a href="footer_links.php">Manage</a></li>
                    </ul>
                  </li>
                  <?php if ($site_id != 4){ ?>
                  <li class="nav <?php if($current_tab == 'twitter.php' || $current_tab == 'tweet_by_models.php' || $current_tab == 'auto_twitting.php' || $current_tab == 'name_wrapper.php' || $current_tab == 'invite_wrapper.php' || $current_tab == 'hashtags.php') {echo 'active';} ?>">
                    <span class="icon-at"></span>
                    <a href="#">Twitter</a>				
                    <ul class="sidebar-sub-nav">
                      <li class="<?php if($current_tab == 'twitter.php') {echo 'active';} ?>"><a href="twitter.php">Twitter Settings</a></li>
                      <li class="<?php if($current_tab == 'tweet_by_models.php') {echo 'active';} ?>"><a href="tweet_by_models.php">Tweet by Models</a></li>
                      <li class="<?php if($current_tab == 'hashtags.php') {echo 'active';} ?>"><a href="hashtags.php">Hashtags</a></li>
                      <li class="<?php if($current_tab == 'auto_twitting.php') {echo 'active';} ?>"><a href="auto_twitting.php">Auto-Twitting</a></li>
                      <li class="<?php if($current_tab == 'name_wrapper.php') {echo 'active';} ?>"><a href="name_wrapper.php"><i class="fa fa-long-arrow-right"></i>&nbsp; Name Wrapper</a></li>
                      <li class="<?php if($current_tab == 'invite_wrapper.php') {echo 'active';} ?>"><a href="invite_wrapper.php"><i class="fa fa-long-arrow-right"></i>&nbsp; Invite Wrapper</a></li>
                    </ul>
                  </li>
                  <?php } ?>
                  <li class="nav <?php if($current_tab == 'shortcodes.php') {echo 'active';} ?>">
                    <span class="icon-list"></span>
                    <a href="#">Shortcodes</a>			
                    <ul class="sidebar-sub-nav">
                      <li class="<?php if($current_tab == 'shortcodes.php') {echo 'active';} ?>"><a href="shortcodes.php">Manage</a></li>
                    </ul>
                  </li>
                  <li class="nav <?php if($current_tab == 'text_gallery_names.php' || $current_tab == 'text_gallery_content.php' || $current_tab == 'text_clicked_links.php' || $current_tab == 'text_twitter.php') {echo 'active';} ?>">
                    <span class="icon-pen"></span>
                    <a href="#">Text</a>				
                    <ul class="sidebar-sub-nav">
                      <li class="<?php if($current_tab == 'text_gallery_names.php') {echo 'active';} ?>"><a href="text_gallery_names.php">Gallery Titles & URLs</a></li>
                      <li class="split-side-menu"></li>
                      <li class="<?php if($current_tab == 'text_gallery_content.php') {echo 'active';} ?>"><a href="text_gallery_content.php">Gallery Content</a></li>
                      <li class="<?php if($current_tab == 'text_clicked_links.php') {echo 'active';} ?>"><a href="text_clicked_links.php">Text Links for Gallery</a></li>
                      <li class="split-side-menu"></li>
                      <li class="<?php if($current_tab == 'text_twitter.php') {echo 'active';} ?>"><a href="text_twitter.php">Twitter Post</a></li>
                    </ul>
                  </li>
                  <li class="nav <?php if($current_tab == 'cron_jobs.php' || $current_tab == 'cron_logs.php') {echo 'active';} ?>">
                    <span class="icon-aperture"></span>
                    <a href="#">Cron Jobs</a>				
                    <ul class="sidebar-sub-nav">
                      <li class="<?php if($current_tab == 'cron_jobs.php') {echo 'active';} ?>"><a href="cron_jobs.php">Commands</a></li>
                      <li class="<?php if($current_tab == 'cron_logs.php') {echo 'active';} ?>"><a href="cron_logs.php">Logs</a></li>
                    </ul>
                  </li>
                  <li class="nav <?php if($current_tab == 'statistics.php') {echo 'active';} ?>">
                    <span class="icon-bars"></span>
                    <a href="#">Statistics</a>				
                    <ul class="sidebar-sub-nav">
                      <li class="<?php if($current_tab == 'statistics.php') {echo 'active';} ?>"><a href="statistics.php">Report</a></li>
                    </ul>
                  </li>
                  <li class="nav <?php if($current_tab == 'user_profile.php' || $current_tab == 'license.php' || $current_tab == 'db_backup.php') {echo 'active';} ?>">
                    <span class="icon-user"></span>
                    <a href="#">User</a>				
                    <ul class="sidebar-sub-nav">
                      <li class="<?php if($current_tab == 'user_profile.php') {echo 'active';} ?>"><a href="user_profile.php">Credentials</a></li>
                      <li class="<?php if($current_tab == 'db_backup.php') {echo 'active';} ?>"><a href="db_backup.php">DB Backup</a></li>
                      <li class="<?php if($current_tab == 'license.php') {echo 'active';} ?>"><a href="license.php">License</a></li>
                    </ul>
                  </li>
                  <li class="nav <?php if($current_tab == 'content_creator.php' || $current_tab == 'twitter_poster.php' || $current_tab == 'aggregator.php') {echo 'active';} ?>">
                    <span class="icon-reload"></span>
                    <a href="#">Start / Stop</a>				
                    <ul class="sidebar-sub-nav">
                      <li class="<?php if($current_tab == 'aggregator.php') {echo 'active';} ?>"><a href="aggregator.php"><span class="badge">1</span> &nbsp;&nbsp;Aggregator</a></li>
                      <li class="<?php if($current_tab == 'content_creator.php') {echo 'active';} ?>"><a href="content_creator.php"><span class="badge">2</span> &nbsp;&nbsp;Content Creator</a></li>
                      <li class="<?php if($current_tab == 'twitter_poster.php') {echo 'active';} ?>"><a href="twitter_poster.php"><span class="badge">3</span> &nbsp;&nbsp;Twitter Poster</a></li>
                    </ul>
                  </li>
                  <li class="nav <?php if($current_tab == 'remote_updates.php') {echo 'active';} ?>">
                    <span class="icon-plus"></span>
                    <a href="#">Updates</a>				
                    <ul class="sidebar-sub-nav">
                      <li class="<?php if($current_tab == 'remote_updates.php') {echo 'active';} ?>"><a href="remote_updates.php">Manage</a></li>
                    </ul>
                  </li>
                </ul>
              </div>
            </div>
          </div>