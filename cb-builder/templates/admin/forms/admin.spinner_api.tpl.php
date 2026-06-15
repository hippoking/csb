      <div class="admin-box-zones-code-top">
        <div class="panel-view-zones panel-default-view-zones">
          <div class="panel-heading-view-zones">
            <div class="view-zone-max-url">
              <span class="glyphicon glyphicon-th max-glyphicon-space"></span>&nbsp; <strong>Admin &raquo; Settings &raquo; Text Spinner API</strong>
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
              <div class="admin-box-panel-wrapper" id="create-campaigns-panel">
                <div class="panel panel-primary">
                  <div class="panel-titles-heading-wrap">
                    <div class="panel-zone-header-icon">
                      <span class="panel-zone-header-addon"><span class="glyphicon glyphicon-edit"></span></span>
                    </div>
                    <div class="panel-sidebar-title">
                      <h5>Chimp Rewriter Settings</h5> 
                    </div>
                  </div>
                  <div class="panel-body">

                    <!-- Start Settings Details
                    ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                      <div class="panel-zone-reset panel-default">
                        <div class="panel-zone-reset-body">
                          <div class="form-group">
                            <div class="step-box" id="info-box-space-first">
                              <p><b>1. Open an API account at <a href="http://chimprewriter.com/?a_aid=roboscripts" target="_blank">Chimp Rewritter</a>.</b> Go to Pricing > API</p>
                              <p>If you do not already have a Chimp Rewriter account, your API Key and password will be automatically generated and emailed to you. If you already have an account, your password will remain the same.</p>
                            </div>
                            <label for="useSpinnedText">Use Spinned Text</label>
                            <div class="input-group" id="custom-group-addon">
    	                       <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you want to enable the Chimp Rewritter API."></span></span>
                              <select name="use_spinned_text" id="useSpinnedText" class="form-control input-sm">
		                  <option value=''>- Choose if Use -</option>
		                  <option <?php if (isset($editdata['use_spinned_text']) && $editdata['use_spinned_text']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
		                  <option <?php if (isset($editdata['use_spinned_text']) && $editdata['use_spinned_text']==0){echo 'selected="selected"'; } ?> value="0">No</option>
                              </select>
    	                     </div>
                          </div>
                          <div class="form-group">
                            <div class="step-box" id="info-box-space-first">
                              <p><span class="glyphicon glyphicon-flag"></span>&nbsp; Once you have set the <dcode>Use Spinned Text</dcode> to yes and started spinning content but now wish to stop spinning new content use the <dcode>Enable Chimp Rewritter for Content</dcode> select below and set it to No. Note that it may display empty content for the galleries that were not yet spinned, if you wish to display filler content for those go to <dcode>Configuration > Settings</dcode>.</p>
                            </div>
                            <label for="enableChimpRewritterContent">Enable Chimp Rewritter for Content</label>
                            <div class="input-group" id="custom-group-addon">
    	                       <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you want to enable the Chimp Rewritter for Content."></span></span>
                              <select name="enable_chimp_rewritter_content" id="enableChimpRewritterContent" class="form-control input-sm">
		                  <option value=''>- Choose if Enable -</option>
		                  <option <?php if (isset($editdata['enable_chimp_rewritter_content']) && $editdata['enable_chimp_rewritter_content']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
		                  <option <?php if (isset($editdata['enable_chimp_rewritter_content']) && $editdata['enable_chimp_rewritter_content']==0){echo 'selected="selected"'; } ?> value="0">No</option>
                              </select>
    	                     </div>
                          </div>
                          <div class="form-group">
                            <label for="enableChimpRewritterTwitter">Enable Chimp Rewritter for Twitter</label>
                            <div class="input-group" id="custom-group-addon">
    	                       <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you want to enable the Chimp Rewritter for Twitter."></span></span>
                              <select name="enable_chimp_rewritter_twitter" id="enableChimpRewritterTwitter" class="form-control input-sm">
		                  <option value=''>- Choose if Enable -</option>
		                  <option <?php if (isset($editdata['enable_chimp_rewritter_twitter']) && $editdata['enable_chimp_rewritter_twitter']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
		                  <option <?php if (isset($editdata['enable_chimp_rewritter_twitter']) && $editdata['enable_chimp_rewritter_twitter']==0){echo 'selected="selected"'; } ?> value="0">No</option>
                              </select>
    	                     </div>
                            <div class="step-box" id="info-box-space">
                              <p>Will be used in a last resort with the Auto-Twitting feature, still,  you will definitely need it since Twitter doesn't allow duplicate tweets.</p>
                            </div>
                          </div>
                          <div class="form-group">
                             <label for="displayAutoContent">Use Auto Content</label>
                             <div class="input-group" id="custom-group-addon">
    	                        <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you wish to display filler content text if the content is too short of if Russian text is found."></span></span>
                               <select name="display_auto_content" id="displayAutoContent" class="form-control input-sm">
		                   <option value=''>- Choose if Enable -</option>
		                   <option <?php if (isset($editdata['display_auto_content']) && $editdata['display_auto_content']==2){echo 'selected="selected"'; } ?> value="2">No</option>
		                   <option <?php if (isset($editdata['display_auto_content']) && $editdata['display_auto_content']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
                               </select>
    	                      </div>
                             <div class="step-box" id="info-box-space">
                               <p><span class="glyphicon glyphicon-flag"></span>&nbsp;Note that some model's text content supplied by the API is either empty of very very short.</p>
                               <p><strong>If use auto-content is enabled:</strong></p>
                               <p>When no content is found or content is too small, auto content is generated and spinned.</p> 
                               <p><strong>If use auto-content is disabled:</strong></p>
                               <p>When no content is found or content is too small, content will not be spinned and returned as is but marked as spinned so that they can be displayed on the site.</p>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="panel-zone-reset panel-default" id="panel-spacer">
                        <div class="panel-zone-reset-body">
                          <div class="form-group">
                            <label for="accountEmail">Account Email</label>
                            <div class="input-group" id="custom-group-addon">
    	                       <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Enter your Chimp Rewritter account email."></span></span>
  		                <input type="text" name="cr_account_email" id="accountEmail" class="form-control input-sm" placeholder="Enter your Chimp Rewritter account email" value="<?php if (isset($editdata['cr_account_email'])){ echo $editdata['cr_account_email']; } ?>">
    	                     </div>
                          </div>
                          <div class="form-group">
                            <label for="apiKey">API key</label>
                            <div class="input-group" id="custom-group-addon">
    	                       <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Enter your Chimp Rewritter API key."></span></span>
  		                <input type="text" name="cr_api_key" id="apiKey" class="form-control input-sm" placeholder="Enter your Chimp Rewritter API key" value="<?php if (isset($editdata['cr_api_key'])){ echo $editdata['cr_api_key']; } ?>">
    	                     </div>
                          </div>
                          <div class="form-group">
                            <label for="aid">Application Name</label>
                            <div class="input-group" id="custom-group-addon">
    	                       <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Enter a Chimp Rewritter application name, can be anything you want ie:cam script (max. 100 char.)."></span></span>
  		                <input type="text" name="cr_aid" id="aid" class="form-control input-sm" placeholder="Enter a Chimp Rewritter application name, can be anything you want ie:cam script (max. 100 char.)" value="<?php if (isset($editdata['cr_aid'])){ echo $editdata['cr_aid']; } ?>">
    	                     </div>
                          </div>
                        </div>
                      </div>
                      <div class="panel-zone-reset panel-default" id="panel-spacer">
                        <div class="panel-zone-reset-body">
                          <div class="form-group">
                            <label for="synonymReplacementQuality">Synonym Replacement Quality</label>
                            <div class="input-group" id="custom-group-addon">
    	                       <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Select the synonym replacement quality."></span></span>
                              <select name="cr_synonym_replacement_quality" id="synonymReplacementQuality" class="form-control input-sm">
		                  <option value=''>- Select Synonym Replacement Quality -</option>
		                  <option <?php if (isset($editdata['cr_synonym_replacement_quality']) && $editdata['cr_synonym_replacement_quality']=='1'){echo 'selected="selected"'; } ?> value="1">1</option>
		                  <option <?php if (isset($editdata['cr_synonym_replacement_quality']) && $editdata['cr_synonym_replacement_quality']=='2'){echo 'selected="selected"'; } ?> value="2">2</option>
		                  <option <?php if (isset($editdata['cr_synonym_replacement_quality']) && $editdata['cr_synonym_replacement_quality']=='3'){echo 'selected="selected"'; } ?> value="3">3</option>
		                  <option <?php if (isset($editdata['cr_synonym_replacement_quality']) && $editdata['cr_synonym_replacement_quality']=='4'){echo 'selected="selected"'; } ?> value="4">4</option>
		                  <option <?php if (isset($editdata['cr_synonym_replacement_quality']) && $editdata['cr_synonym_replacement_quality']=='5'){echo 'selected="selected"'; } ?> value="5">5</option>
                              </select>
    	                     </div>
                            <div class="step-box" id="info-box-space">
                              <p>Synonym replacement quality: 5 - Best, 4 - Better, 3 - Good, 2 - Average, 1 - All</p>
                              <p>Default: <dcode>4</dcode> - The lower the value the more words are getting spinned while making it harder to read.</p>
                            </div>
                          </div>
                          <div class="form-group">
                            <label for="phraseReplacementQuality">Phrase Replacement Quality</label>
                            <div class="input-group" id="custom-group-addon">
    	                       <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Select phrase replacement quality."></span></span>
                              <select name="cr_phrase_replacement_quality" id="phraseReplacementQuality" class="form-control input-sm">
		                  <option value=''>- Select Phrase Replacement Quality -</option>
		                  <option <?php if (isset($editdata['cr_phrase_replacement_quality']) && $editdata['cr_phrase_replacement_quality']=='1'){echo 'selected="selected"'; } ?> value="1">1</option>
		                  <option <?php if (isset($editdata['cr_phrase_replacement_quality']) && $editdata['cr_phrase_replacement_quality']=='2'){echo 'selected="selected"'; } ?> value="2">2</option>
		                  <option <?php if (isset($editdata['cr_phrase_replacement_quality']) && $editdata['cr_phrase_replacement_quality']=='3'){echo 'selected="selected"'; } ?> value="3">3</option>
		                  <option <?php if (isset($editdata['cr_phrase_replacement_quality']) && $editdata['cr_phrase_replacement_quality']=='4'){echo 'selected="selected"'; } ?> value="4">4</option>
		                  <option <?php if (isset($editdata['cr_phrase_replacement_quality']) && $editdata['cr_phrase_replacement_quality']=='5'){echo 'selected="selected"'; } ?> value="5">5</option>
                              </select>
    	                     </div>
                            <div class="step-box" id="info-box-space">
                              <p>Phrase replacement quality: 5 - Best, 4 - Better, 3 - Good, 2 - Average, 1 - All</p>
                              <p>Default: <dcode>3</dcode> - The lower the value the more words are getting spinned while making it harder to read.</p>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="panel-zone-reset panel-default" id="panel-spacer">
                        <div class="panel-zone-reset-body">
                          <div class="form-group">
                            <label for="rewriteSentences">Rewrite Sentences</label>
                            <div class="input-group" id="custom-group-addon">
    	                       <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Choose if you want to use artificial intelligence tools to automatically rewrite sentences."></span></span>
                              <select name="cr_rewrite_sentences" id="rewriteSentences" class="form-control input-sm">
		                  <option value=''>- Choose if Rewrite Sentences -</option>
		                  <option <?php if (isset($editdata['cr_rewrite_sentences']) && $editdata['cr_rewrite_sentences']==1){echo 'selected="selected"'; } ?> value="1">Yes</option>
		                  <option <?php if (isset($editdata['cr_rewrite_sentences']) && $editdata['cr_rewrite_sentences']==0){echo 'selected="selected"'; } ?> value="0">No</option>
                              </select>
    	                     </div>
                            <div class="step-box" id="info-box-space">
                              <p>Set to yes to use artificial intelligence tools to automatically rewrite sentences.</p>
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
              </form><!-- /.form -->
            </div>
          </div>
        </div>