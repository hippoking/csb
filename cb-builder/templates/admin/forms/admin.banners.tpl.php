      <div class="admin-box-zones-code-top">
        <div class="panel-view-zones panel-default-view-zones">
          <div class="panel-heading-view-zones">
            <div class="view-zone-max-url">
              <span class="glyphicon glyphicon-th"></span>&nbsp; <strong>Admin &raquo; Banners &raquo; Manage</strong>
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
                <li class="<?php if(!isset($_GET['main_updated']) && !isset($_GET['gallery_updated']) || isset($_GET['main_updated']) && $_GET['main_updated'] == '1') {echo 'active';} ?>"><a href="#directory" data-toggle="tab">Index Page</a></li>
                <li class="<?php if(isset($_GET['gallery_updated']) && $_GET['gallery_updated'] == '1') {echo 'active';} ?>"><a href="#blogs" data-toggle="tab">Gallery Pages</a></li>
              </ul>
              <div class="tab-content">
                <div class="tab-pane <?php if(!isset($_GET['main_updated']) && !isset($_GET['gallery_updated']) || isset($_GET['main_updated']) && $_GET['main_updated'] == '1') {echo 'active';} ?>" id="directory">
                  <div class="admin-box-blacklist">
                    <?php if (!isset($errormessage) && isset($_GET['main_updated']) && $_GET['main_updated'] == '1'){?>
                    <div id="alert-box" class="alert-custom alert-success fade in" role="alert">
                      <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                      <div id="error-list-box">
                        <strong>Success!</strong> All index banners were updated.</ br>
                      </div>
                    </div>
                    <?php } ?>
                    <form method="post" id="add-directory-banners" class="form-horizontal" role="form">
                    <input type="hidden" name="main_update" value="1" />
                      <div class="admin-box-panel-wrapper" id="receive-funds-bottom-panel">
                        <div class="panel panel-primary">
                          <div class="panel-titles-heading-wrap">
                            <div class="panel-zone-header-icon">
                              <span class="panel-zone-header-addon"><span class="glyphicon glyphicon-edit"></span></span>
                            </div>
                            <div class="panel-sidebar-title">
                              <h5>Banner Details</h5> 
                            </div>
                          </div>
                          <div class="panel-body">

                            <!-- Start Banner Details
                            ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                            <div class="panel-zone-reset panel-default">
                              <div class="panel-zone-reset-body">
                                <div class="form-group">
                                  <label for="mainHeaderEnable">Display Header Banner / Ads</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you want to display a banner / ads in the header of the Index page."></span></span>
                                    <select name="directory_display_header_banner" id="mainHeaderEnable" class="form-control input-sm">
		                        <option <?php if (isset($editdata['directory_display_header_banner']) && $editdata['directory_display_header_banner']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		                        <option <?php if (isset($editdata['directory_display_header_banner']) && $editdata['directory_display_header_banner']==1){echo 'selected="selected"'; } ?> value="1">Yes - Display Header Banner</option>
		                        <option <?php if (isset($editdata['directory_display_header_banner']) && $editdata['directory_display_header_banner']==2){echo 'selected="selected"'; } ?> value="2">Yes - Display Header Ads</option>
                                    </select>
    	                           </div>
                                  <div class="step-box" id="info-box-space">
                                    <p><span class="glyphicon glyphicon-flag"></span>&nbsp; Choose to add a <dcode>Banner</dcode> or an <dcode>Ad</dcode>. Just don't add both at the same time.</p>
                                  </div>
                                </div>
                                <div class="form-group">
                                  <ul class="nav nav-tabs">
                                    <li role="presentation" class="active"><a href="#index-header-banner" data-toggle="tab">Banner</a></li>
                                    <li role="presentation"><a href="#index-header-az" data-toggle="tab">JS Ads</a></li>
                                  </ul>
                                  <div class="tab-content">
                                    <div class="tab-pane active" id="index-header-banner">
                                      <div class="admin-box-blacklist-b2">
                                        <div class="form-group">
                                          <label for="mainHeaderPath">Header Banner Location</label>
                                          <div class="input-group" id="custom-group-addon">
    	                                     <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Enter header banner location."></span></span>
  		                              <input type="text" name="directory_header_banner_path" id="mainHeaderPath" class="form-control input-sm" placeholder="Enter header banner location" value="<?php if (isset($editdata['directory_header_banner_path'])){ echo $editdata['directory_header_banner_path']; } ?>">
    	                                   </div>
                                          <div class="step-box" id="info-box-space">
                                            <p><span class="glyphicon glyphicon-flag"></span>&nbsp; First create an <dcode>images</dcode> folder or whatever name you want. We don't recommand using the <dcode>img</dcode> folder. When uploaded paste its URL here.</p>
                                          </div>
                                        </div>
                                        <div class="form-group">
                                          <label for="mainHeaderUrl">Header Banner Clicked URL</label>
                                          <div class="input-group" id="custom-group-addon">
    	                                     <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Enter header banner clicked URL."></span></span>
  		                              <input type="text" name="directory_header_banner_url" id="mainHeaderUrl" class="form-control input-sm" placeholder="Enter header banner clicked URL" value="<?php if (isset($editdata['directory_header_banner_url'])){ echo $editdata['directory_header_banner_url']; } ?>">
    	                                   </div>
                                        </div>
                                      </div>
                                    </div>
                                    <div class="tab-pane" id="index-header-az">
                                      <div class="admin-box-blacklist-b2">
                                        <div class="form-group">
                                          <label for="indexHeaderJS">Header Javascript Ad</label>
                                          <div class="input-group" id="custom-group-addon">
    	                                     <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
                                            <textarea id="indexHeaderJS" name="index_header_js" class="form-control input-sm" rows="10" placeholder="Enter your javascript code here"><?php if (isset($editdata['index_header_js'])){ echo $editdata['index_header_js']; } ?></textarea>
    	                                   </div>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div class="panel-zone-reset panel-default" id="panel-spacer">
                              <div class="panel-zone-reset-body">
                                <div class="form-group">
                                  <label for="mainFooterEnable">Display Footer Banner</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you want to display a banner in the footer of the Index page."></span></span>
                                    <select name="directory_display_footer_banner" id="mainFooterEnable" class="form-control input-sm">
		                        <option <?php if (isset($editdata['directory_display_footer_banner']) && $editdata['directory_display_footer_banner']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		                        <option <?php if (isset($editdata['directory_display_footer_banner']) && $editdata['directory_display_footer_banner']==1){echo 'selected="selected"'; } ?> value="1">Yes - Display Footer Banner</option>
		                        <option <?php if (isset($editdata['directory_display_footer_banner']) && $editdata['directory_display_footer_banner']==2){echo 'selected="selected"'; } ?> value="2">Yes - Display Footer Ads</option>
                                    </select>
    	                           </div>
                                  <div class="step-box" id="info-box-space">
                                    <p><span class="glyphicon glyphicon-flag"></span>&nbsp; Choose to add a <dcode>Banner</dcode> or an <dcode>Ad</dcode>. Just don't add both at the same time.</p>
                                  </div>
                                </div>
                                <div class="form-group">
                                  <ul class="nav nav-tabs">
                                    <li role="presentation" class="active"><a href="#index-footer-banner" data-toggle="tab">Banner</a></li>
                                    <li role="presentation"><a href="#index-footer-az" data-toggle="tab">JS Ads</a></li>
                                  </ul>
                                  <div class="tab-content">
                                    <div class="tab-pane active" id="index-footer-banner">
                                      <div class="admin-box-blacklist-b2">
                                        <div class="form-group">
                                          <label for="mainFooterPath">Footer Banner Location</label>
                                          <div class="input-group" id="custom-group-addon">
    	                                     <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Enter footer banner location."></span></span>
  		                              <input type="text" name="directory_footer_banner_path" id="mainFooterPath" class="form-control input-sm" placeholder="Enter footer banner location" value="<?php if (isset($editdata['directory_footer_banner_path'])){ echo $editdata['directory_footer_banner_path']; } ?>">
    	                                   </div>
                                          <div class="step-box" id="info-box-space">
                                            <p><span class="glyphicon glyphicon-flag"></span>&nbsp; First create an <dcode>images</dcode> folder or whatever name you want. We don't recommand using the <dcode>img</dcode> folder. When uploaded paste its URL here.</p>
                                          </div>
                                        </div>
                                        <div class="form-group">
                                          <label for="mainFooterUrl">Footer Banner Clicked URL</label>
                                          <div class="input-group" id="custom-group-addon">
    	                                     <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Enter footer banner clicked URL."></span></span>
  		                              <input type="text" name="directory_footer_banner_url" id="mainFooterUrl" class="form-control input-sm" placeholder="Enter footer banner clicked URL" value="<?php if (isset($editdata['directory_footer_banner_url'])){ echo $editdata['directory_footer_banner_url']; } ?>">
    	                                   </div>
                                        </div>
                                      </div>
                                    </div>
                                    <div class="tab-pane" id="index-footer-az">
                                      <div class="admin-box-blacklist-b2">
                                        <div class="form-group">
                                          <label for="indexFooterJS">Footer Javascript Ad</label>
                                          <div class="input-group" id="custom-group-addon">
    	                                     <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
                                            <textarea id="indexFooterJS" name="index_footer_js" class="form-control input-sm" rows="10" placeholder="Enter your javascript code here"><?php if (isset($editdata['index_footer_js'])){ echo $editdata['index_footer_js']; } ?></textarea>
    	                                   </div>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div class="panel-zone-reset panel-default" id="panel-spacer">
                              <div class="panel-zone-reset-body">
                                <div class="form-group">
                                  <label for="indexBeforeHeader">Before Header Javascript Code</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
                                    <textarea id="indexBeforeHeader" name="index_before_header" class="form-control input-sm" rows="10" placeholder="Enter your javascript code here"><?php if (isset($editdata['index_before_header'])){ echo $editdata['index_before_header']; } ?></textarea>
    	                           </div>
                                  <div class="step-box" id="info-box-space">
                                    <p><span class="glyphicon glyphicon-flag"></span>&nbsp; You can add any javascript code here, it will be added before the <dcode><&#47;head></dcode> tag.</p>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div class="panel-zone-reset panel-default" id="panel-spacer">
                              <div class="panel-zone-reset-body">
                                <div class="form-group">
                                  <label for="indexAfterFooter">After Footer Javascript Code</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
                                    <textarea id="indexAfterFooter" name="index_after_footer" class="form-control input-sm" rows="10" placeholder="Enter your javascript code here"><?php if (isset($editdata['index_after_footer'])){ echo $editdata['index_after_footer']; } ?></textarea>
    	                           </div>
                                  <div class="step-box" id="info-box-space">
                                    <p><span class="glyphicon glyphicon-flag"></span>&nbsp; You can add anything here ie; Google Analytic cos, pop under code... It will be added before the <dcode><&#47;body></dcode> tag.</p>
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
                    </form>
                  </div>
                </div>
                <div class="tab-pane <?php if(isset($_GET['gallery_updated']) && $_GET['gallery_updated'] == '1') {echo 'active';} ?>" id="blogs">
                  <div class="admin-box-blacklist">
                    <?php if (!isset($errormessage) && isset($_GET['gallery_updated']) && $_GET['gallery_updated'] == '1'){?>
                    <div id="alert-box" class="alert-custom alert-success fade in" role="alert">
                      <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                      <div id="error-list-box">
                        <strong>Success!</strong> All gallery banners were updated.</ br>
                      </div>
                    </div>
                    <?php } ?>
                    <form method="post" id="add-blog-banners" class="form-horizontal" role="form">
                    <input type="hidden" name="blog_update" value="1" />
                      <div class="admin-box-panel-wrapper" id="receive-funds-bottom-panel">
                        <div class="panel panel-primary">
                          <div class="panel-titles-heading-wrap">
                            <div class="panel-zone-header-icon">
                              <span class="panel-zone-header-addon"><span class="glyphicon glyphicon-edit"></span></span>
                            </div>
                            <div class="panel-sidebar-title">
                              <h5>Banner Details</h5> 
                            </div>
                          </div>
                          <div class="panel-body">

                            <!-- Start Banner Details
                            ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                            <div class="panel-zone-reset panel-default">
                              <div class="panel-zone-reset-body">
                                <div class="form-group">
                                  <label for="blogHeaderEnable">Display Header Banner</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you want to display a banner in the header of the gallery pages."></span></span>
                                    <select name="blog_display_header_banner" id="blogHeaderEnable" class="form-control input-sm">
		                        <option <?php if (isset($editdata['blog_display_header_banner']) && $editdata['blog_display_header_banner']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		                        <option <?php if (isset($editdata['blog_display_header_banner']) && $editdata['blog_display_header_banner']==1){echo 'selected="selected"'; } ?> value="1">Yes - Display Header Banner</option>
		                        <option <?php if (isset($editdata['blog_display_header_banner']) && $editdata['blog_display_header_banner']==2){echo 'selected="selected"'; } ?> value="2">Yes - Display Header Ads</option>
                                    </select>
    	                           </div>
                                  <div class="step-box" id="info-box-space">
                                    <p><span class="glyphicon glyphicon-flag"></span>&nbsp; Choose to add a <dcode>Banner</dcode> or an <dcode>Ad</dcode>. Just don't add both at the same time.</p>
                                  </div>
                                </div>
                                <div class="form-group">
                                  <ul class="nav nav-tabs">
                                    <li role="presentation" class="active"><a href="#gal-header-banner" data-toggle="tab">Banner</a></li>
                                    <li role="presentation"><a href="#gal-header-az" data-toggle="tab">JS Ads</a></li>
                                  </ul>
                                  <div class="tab-content">
                                    <div class="tab-pane active" id="gal-header-banner">
                                      <div class="admin-box-blacklist-b2">
                                        <div class="form-group">
                                          <label for="blogHeaderPath">Header Banner Location</label>
                                          <div class="input-group" id="custom-group-addon">
    	                                     <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Enter header banner location."></span></span>
  		                              <input type="text" name="blog_header_banner_path" id="blogHeaderPath" class="form-control input-sm" placeholder="Enter header banner location" value="<?php if (isset($editdata['blog_header_banner_path'])){ echo $editdata['blog_header_banner_path']; } ?>">
    	                                   </div>
                                          <div class="step-box" id="info-box-space">
                                            <p><span class="glyphicon glyphicon-flag"></span>&nbsp; First create an <dcode>images</dcode> folder or whatever name you want. We don't recommand using the <dcode>img</dcode> folder. When uploaded paste its URL here.</p>
                                          </div>
                                        </div>
                                        <div class="form-group">
                                          <label for="blogHeaderUrl">Header Banner Cliked URL</label>
                                          <div class="input-group" id="custom-group-addon">
    	                                     <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Enter header banner cliked URL."></span></span>
  		                              <input type="text" name="blog_header_banner_url" id="blogHeaderUrl" class="form-control input-sm" placeholder="Enter header banner cliked URL" value="<?php if (isset($editdata['blog_header_banner_url'])){ echo $editdata['blog_header_banner_url']; } ?>">
    	                                   </div>
                                        </div>
                                      </div>
                                    </div>
                                    <div class="tab-pane" id="gal-header-az">
                                      <div class="admin-box-blacklist-b2">
                                        <div class="form-group">
                                          <label for="galHeaderJS">Header Javascript Ad</label>
                                          <div class="input-group" id="custom-group-addon">
    	                                     <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
                                            <textarea id="galHeaderJS" name="gal_header_js" class="form-control input-sm" rows="10" placeholder="Enter your javascript code here"><?php if (isset($editdata['gal_header_js'])){ echo $editdata['gal_header_js']; } ?></textarea>
    	                                   </div>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div class="panel-zone-reset panel-default" id="panel-spacer">
                              <div class="panel-zone-reset-body">
                                <div class="form-group">
                                  <label for="blogFooterEnable">Display Footer Banner</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you want to display a banner in the footer of the gallery pages."></span></span>
                                    <select name="blog_display_footer_banner" id="blogFooterEnable" class="form-control input-sm">
		                        <option <?php if (isset($editdata['blog_display_footer_banner']) && $editdata['blog_display_footer_banner']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		                        <option <?php if (isset($editdata['blog_display_footer_banner']) && $editdata['blog_display_footer_banner']==1){echo 'selected="selected"'; } ?> value="1">Yes - Display Footer Banner</option>
		                        <option <?php if (isset($editdata['blog_display_footer_banner']) && $editdata['blog_display_footer_banner']==2){echo 'selected="selected"'; } ?> value="2">Yes - Display Footer Ads</option>
                                    </select>
    	                           </div>
                                  <div class="step-box" id="info-box-space">
                                    <p><span class="glyphicon glyphicon-flag"></span>&nbsp; Choose to add a <dcode>Banner</dcode> or an <dcode>Ad</dcode>. Just don't add both at the same time.</p>
                                  </div>
                                </div>
                                <div class="form-group">
                                  <ul class="nav nav-tabs">
                                    <li role="presentation" class="active"><a href="#gal-footer-banner" data-toggle="tab">Banner</a></li>
                                    <li role="presentation"><a href="#gal-footer-az" data-toggle="tab">JS Ads</a></li>
                                  </ul>
                                  <div class="tab-content">
                                    <div class="tab-pane active" id="gal-footer-banner">
                                      <div class="admin-box-blacklist-b2">
                                        <div class="form-group">
                                          <label for="blogFooterPath">Footer Banner Location</label>
                                          <div class="input-group" id="custom-group-addon">
    	                                     <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Enter footer banner location."></span></span>
  		                              <input type="text" name="blog_footer_banner_path" id="blogFooterPath" class="form-control input-sm" placeholder="Enter footer banner location" value="<?php if (isset($editdata['blog_footer_banner_path'])){ echo $editdata['blog_footer_banner_path']; } ?>">
    	                                   </div>
                                          <div class="step-box" id="info-box-space">
                                            <p><span class="glyphicon glyphicon-flag"></span>&nbsp; First create an <dcode>images</dcode> folder or whatever name you want. We don't recommand using the <dcode>img</dcode> folder. When uploaded paste its URL here.</p>
                                          </div>
                                        </div>
                                        <div class="form-group">
                                          <label for="blogFooterUrl">Footer Banner Cliked URL</label>
                                          <div class="input-group" id="custom-group-addon">
    	                                     <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Enter footer banner cliked URL."></span></span>
  		                              <input type="text" name="blog_footer_banner_url" id="blogFooterUrl" class="form-control input-sm" placeholder="Enter footer banner cliked URL" value="<?php if (isset($editdata['blog_footer_banner_url'])){ echo $editdata['blog_footer_banner_url']; } ?>">
    	                                   </div>
                                        </div>
                                      </div>
                                    </div>
                                    <div class="tab-pane" id="gal-footer-az">
                                      <div class="admin-box-blacklist-b2">
                                        <div class="form-group">
                                          <label for="galFooterJS">Header Javascript Ad</label>
                                          <div class="input-group" id="custom-group-addon">
    	                                     <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
                                            <textarea id="galFooterJS" name="gal_footer_js" class="form-control input-sm" rows="10" placeholder="Enter your javascript code here"><?php if (isset($editdata['gal_footer_js'])){ echo $editdata['gal_footer_js']; } ?></textarea>
    	                                   </div>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div class="panel-zone-reset panel-default" id="panel-spacer">
                              <div class="panel-zone-reset-body">
                                <div class="form-group">
                                  <label for="galBeforeHeader">Before Header Javascript Code</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
                                    <textarea id="galBeforeHeader" name="gal_before_header" class="form-control input-sm" rows="10" placeholder="Enter your javascript code here"><?php if (isset($editdata['gal_before_header'])){ echo $editdata['gal_before_header']; } ?></textarea>
    	                           </div>
                                  <div class="step-box" id="info-box-space">
                                    <p><span class="glyphicon glyphicon-flag"></span>&nbsp; You can add any javascript code here, it will be added before the <dcode><&#47;head></dcode> tag.</p>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div class="panel-zone-reset panel-default" id="panel-spacer">
                              <div class="panel-zone-reset-body">
                                <div class="form-group">
                                  <label for="galAfterFooter">After Footer Javascript Code</label>
                                  <div class="input-group" id="custom-group-addon">
    	                             <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
                                    <textarea id="galAfterFooter" name="gal_after_footer" class="form-control input-sm" rows="10" placeholder="Enter your javascript code here"><?php if (isset($editdata['gal_after_footer'])){ echo $editdata['gal_after_footer']; } ?></textarea>
    	                           </div>
                                  <div class="step-box" id="info-box-space">
                                    <p><span class="glyphicon glyphicon-flag"></span>&nbsp; You can add anything here ie; Google Analytic cos, pop under code... It will be added before the <dcode><&#47;body></dcode> tag.</p>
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

    		              <!-- Start Save Settings Button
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
              </div>
            </div>
          </div>
        </div>
      </div>