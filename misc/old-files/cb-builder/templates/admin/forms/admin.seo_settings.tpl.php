      <div class="admin-box-zones-code-top">
        <div class="panel-view-zones panel-default-view-zones">
          <div class="panel-heading-view-zones">
            <div class="view-zone-max-url">
              <span class="glyphicon glyphicon-th max-glyphicon-space"></span>&nbsp; <strong>Admin &raquo; SEO Settings</strong>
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
              <div><strong>Success!</strong> Your SEO settings were updated.</div>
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
                    <h5>SEO Details</h5> 
                  </div>
                </div>
                <div class="panel-body">

                  <!-- Start Theme Details
                  ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                  <div class="panel-zone-reset panel-default">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="noIndex">Discourage search engines from indexing this site</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you wish to display the header links."></span></span>
                          <select name="no_index" id="noIndex" class="form-control input-sm">
		              <option <?php if (isset($editdata['no_index']) && $editdata['no_index']==0){echo 'selected="selected"'; } ?> value="0">No</option>
		              <option <?php if (isset($editdata['no_index']) && $editdata['no_index']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                          </select>
    	                 </div>
                        <div class="step-box" id="info-box-space">
                          <p><span class="glyphicon glyphicon-flag"></span>&nbsp; Don't forget to set it back to No otherwise your site won't be indexed by search engines.</p>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="panel-zone-reset panel-default" id="panel-spacer">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="seoSep">Meta Title Separator</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose meta title separator."></span></span>
                          <select name="seo_sep" id="seoSep" class="form-control input-sm">
		              <option <?php if (isset($editdata['seo_sep']) && $editdata['seo_sep']==1){echo 'selected="selected"'; } ?> value="1">|</option>
		              <option <?php if (isset($editdata['seo_sep']) && $editdata['seo_sep']==2){echo 'selected="selected"'; } ?> value="2">-</option>
		              <option <?php if (isset($editdata['seo_sep']) && $editdata['seo_sep']==3){echo 'selected="selected"'; } ?> value="3">&raquo;</option>
		              <option <?php if (isset($editdata['seo_sep']) && $editdata['seo_sep']==4){echo 'selected="selected"'; } ?> value="4">&laquo;</option>
		              <option <?php if (isset($editdata['seo_sep']) && $editdata['seo_sep']==5){echo 'selected="selected"'; } ?> value="5">*</option>
		              <option <?php if (isset($editdata['seo_sep']) && $editdata['seo_sep']==6){echo 'selected="selected"'; } ?> value="6">&#62;</option>
		              <option <?php if (isset($editdata['seo_sep']) && $editdata['seo_sep']==7){echo 'selected="selected"'; } ?> value="7">&#60;</option>
		              <option <?php if (isset($editdata['seo_sep']) && $editdata['seo_sep']==8){echo 'selected="selected"'; } ?> value="8">@</option>
		              <option <?php if (isset($editdata['seo_sep']) && $editdata['seo_sep']==9){echo 'selected="selected"'; } ?> value="9">&#126;</option>
		              <option <?php if (isset($editdata['seo_sep']) && $editdata['seo_sep']==10){echo 'selected="selected"'; } ?> value="10">&#9679;</option>
                          </select>
    	                 </div>
                      </div>
                    </div>
                  </div>
                  <div class="panel-zone-reset panel-default" id="panel-spacer">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="mriCatPage">Categories - Meta Robots Index</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if in category pages: Meta Robots Index."></span></span>
                          <select name="robots_index_category_page" id="mriCatPage" class="form-control input-sm">
		              <option <?php if (isset($editdata['robots_index_category_page']) && $editdata['robots_index_category_page']==1){echo 'selected="selected"'; } ?> value="1">Index</option>
		              <option <?php if (isset($editdata['robots_index_category_page']) && $editdata['robots_index_category_page']==0){echo 'selected="selected"'; } ?> value="0">No Index</option>
                          </select>
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="mrfCatPage">Categories - Meta Robots Follow</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if in category pages: Meta Robots Follow."></span></span>
                          <select name="robots_follow_category_page" id="mrfCatPage" class="form-control input-sm">
		              <option <?php if (isset($editdata['robots_follow_category_page']) && $editdata['robots_follow_category_page']==1){echo 'selected="selected"'; } ?> value="1">Follow</option>
		              <option <?php if (isset($editdata['robots_follow_category_page']) && $editdata['robots_follow_category_page']==0){echo 'selected="selected"'; } ?> value="0">No Follow</option>
                          </select>
    	                 </div>
                      </div>
                    </div>
                  </div>
                  <div class="panel-zone-reset panel-default" id="panel-spacer">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="mriPagi">Pagination - Meta Robots Index</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if in pagination: Meta Robots Index."></span></span>
                          <select name="robots_index_pagination" id="mriPagi" class="form-control input-sm">
		              <option <?php if (isset($editdata['robots_index_pagination']) && $editdata['robots_index_pagination']==1){echo 'selected="selected"'; } ?> value="1">Index</option>
		              <option <?php if (isset($editdata['robots_index_pagination']) && $editdata['robots_index_pagination']==0){echo 'selected="selected"'; } ?> value="0">No Index</option>
                          </select>
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="mrfPagi">Pagination - Meta Robots Follow</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if in pagination: Meta Robots Follow."></span></span>
                          <select name="robots_follow_pagination" id="mrfPagi" class="form-control input-sm">
		              <option <?php if (isset($editdata['robots_follow_pagination']) && $editdata['robots_follow_pagination']==1){echo 'selected="selected"'; } ?> value="1">Follow</option>
		              <option <?php if (isset($editdata['robots_follow_pagination']) && $editdata['robots_follow_pagination']==0){echo 'selected="selected"'; } ?> value="0">No Follow</option>
                          </select>
    	                 </div>
                      </div>
                    </div>
                  </div>
                  <div class="panel-zone-reset panel-default" id="panel-spacer">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="mriTagsPage">Tags - Meta Robots Index</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if in tags: Meta Robots Index."></span></span>
                          <select name="robots_index_tags" id="mriTagsPage" class="form-control input-sm">
		              <option <?php if (isset($editdata['robots_index_tags']) && $editdata['robots_index_tags']==1){echo 'selected="selected"'; } ?> value="1">Index</option>
		              <option <?php if (isset($editdata['robots_index_tags']) && $editdata['robots_index_tags']==0){echo 'selected="selected"'; } ?> value="0">No Index</option>
                          </select>
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="mrfTagsPage">Tags - Meta Robots Follow</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if in tags: Meta Robots Follow."></span></span>
                          <select name="robots_follow_tags" id="mrfTagsPage" class="form-control input-sm">
		              <option <?php if (isset($editdata['robots_follow_tags']) && $editdata['robots_follow_tags']==1){echo 'selected="selected"'; } ?> value="1">Follow</option>
		              <option <?php if (isset($editdata['robots_follow_tags']) && $editdata['robots_follow_tags']==0){echo 'selected="selected"'; } ?> value="0">No Follow</option>
                          </select>
    	                 </div>
                      </div>
                    </div>
                  </div>
                  <div class="panel-zone-reset panel-default" id="panel-spacer">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="mriTagPage">Tag Page - Meta Robots Index</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if in tag page: Meta Robots Index."></span></span>
                          <select name="robots_index_tag_page" id="mriTagPage" class="form-control input-sm">
		              <option <?php if (isset($editdata['robots_index_tag_page']) && $editdata['robots_index_tag_page']==1){echo 'selected="selected"'; } ?> value="1">Index</option>
		              <option <?php if (isset($editdata['robots_index_tag_page']) && $editdata['robots_index_tag_page']==0){echo 'selected="selected"'; } ?> value="0">No Index</option>
                          </select>
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="mrfTagPage">Tag Page - Meta Robots Follow</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if in tag page: Meta Robots Follow."></span></span>
                          <select name="robots_follow_tag_page" id="mrfTagPage" class="form-control input-sm">
		              <option <?php if (isset($editdata['robots_follow_tag_page']) && $editdata['robots_follow_tag_page']==1){echo 'selected="selected"'; } ?> value="1">Follow</option>
		              <option <?php if (isset($editdata['robots_follow_tag_page']) && $editdata['robots_follow_tag_page']==0){echo 'selected="selected"'; } ?> value="0">No Follow</option>
                          </select>
    	                 </div>
                      </div>
                    </div>
                  </div>
                  <div class="panel-zone-reset panel-default" id="panel-spacer">
                    <div class="panel-zone-reset-body">
                      <div class="form-group">
                        <label for="footerLinks">Footer Links</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if follow footer links."></span></span>
                          <select name="no_follow_footer_links" id="footerLinks" class="form-control input-sm">
		              <option <?php if (isset($editdata['no_follow_footer_links']) && $editdata['no_follow_footer_links']==1){echo 'selected="selected"'; } ?> value="1">Follow</option>
		              <option <?php if (isset($editdata['no_follow_footer_links']) && $editdata['no_follow_footer_links']==0){echo 'selected="selected"'; } ?> value="0">No Follow</option>
                          </select>
    	                 </div>
                      </div>
                      <div class="form-group">
                        <label for="affLinks">Affiliate Links in Galleries</label>
                        <div class="input-group" id="custom-group-addon">
    	                   <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if follow affiliate links in galleries."></span></span>
                          <select name="no_follow_aff_links" id="affLinks" class="form-control input-sm">
		              <option <?php if (isset($editdata['no_follow_aff_links']) && $editdata['no_follow_aff_links']==0){echo 'selected="selected"'; } ?> value="0">No Follow</option>
		              <option <?php if (isset($editdata['no_follow_aff_links']) && $editdata['no_follow_aff_links']==1){echo 'selected="selected"'; } ?> value="1">Follow</option>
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