      <div class="admin-box-zones-code-top">
        <div class="panel-view-zones panel-default-view-zones">
          <div class="panel-heading-view-zones">
            <div class="view-zone-max-url">
              <span class="glyphicon glyphicon-th max-glyphicon-space"></span>&nbsp; <strong>Admin &raquo; Models &raquo; Enable / Disable</strong>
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
                <li class="<?php if(!isset($_GET['enabled']) && !isset($_GET['disabled']) || isset($_GET['disabled']) && $_GET['disabled'] == '1') {echo 'active';} ?>"><a href="#disable" data-toggle="tab">Disable</a></li>
                <li class="<?php if(isset($_GET['enabled']) && $_GET['enabled'] == '1') {echo 'active';} ?>"><a href="#enable" data-toggle="tab">Enable</a></li>
              </ul>
              <div class="tab-content">
                <div class="tab-pane <?php if(!isset($_GET['enabled']) && !isset($_GET['disabled']) || isset($_GET['disabled']) && $_GET['disabled'] == '1') {echo 'active';} ?>" id="disable">
                  <div class="admin-box-blacklist">
                    <?php if (!isset($errormessage) && isset($_GET['disabled']) && $_GET['disabled'] == '1'){?>
                    <div id="alert-box" class="alert-custom alert-success fade in" role="alert">
                      <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                      <div id="error-list-box">
                        <strong>Success!</strong> Model was successfully disabled.</ br>
                      </div>
                    </div>
                  <?php } ?>

    	           <!-- Start Disable Model Form
                  ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                  <form method="post" id="disable-model" class="form-horizontal" role="form">
                  <input type="hidden" name="disable" value="1" />
                    <div class="admin-box-panel-wrapper" id="receive-funds-top-panel">
                      <div class="panel panel-primary">
                        <div class="panel-titles-heading-wrap">
                          <div class="panel-zone-header-icon">
                            <span class="panel-zone-header-addon"><span class="glyphicon glyphicon-edit"></span></span>
                           </div>
                           <div class="panel-sidebar-title">
                             <h5>Model Details</h5> 
                           </div>
                         </div>
                         <div class="panel-body">

                           <!-- Start Model Details
                           ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                           <div class="panel-zone-reset panel-default">
                             <div class="panel-zone-reset-body">
                               <?php if (validate_mu_install()){ ?>
                               <div class="form-group">
                                 <label for="selectSite">Cam Sites</label>
                                 <div class="input-group" id="custom-group-addon">
    	                            <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Select cam sites."></span></span>
   			              <select id="selectSite" name="cam_site" class="form-control input-sm">
                                     <option value=''>- Select Cam Site -</option>
                                     <?php get_mu_sites_dropdown(); ?>
			              </select>
                                 </div>
                               </div>
                               <?php } ?>
                               <div class="form-group">
                                 <label for="userName">Search by Model Name</label>
                                 <div class="input-group" id="custom-group-addon">
    	                            <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Enter a model name."></span></span>
  		                     <input type="text" name="model_name" id="modelEnabled" class="form-control input-sm" placeholder="Start typing name ..." value="<?php if (isset($editdata['user_email'])){  echo $editdata['user_email']; } ?>">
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

    		             <!-- Start Disable Model Button
                           ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                           <div class="panel-zone panel-default">
                             <div class="panel-zone-body">
                               <div class="form-group" id="button-block">
                                 <button class="btn btn-custom-blue btn-lg btn-block" type="submit">Disable Model</button>
                               </div>
                             </div>
                           </div>
                         </div>
                       </div>
                     </div>
                   </form><!-- /.form -->
                  </div>
                </div>
                <div class="tab-pane <?php if(isset($_GET['enabled']) && $_GET['enabled'] == '1') {echo 'active';} ?>" id="enable">
                  <div class="admin-box-blacklist">
                    <?php if (!isset($errormessage) && isset($_GET['enabled']) && $_GET['enabled'] == '1'){?>
                    <div id="alert-box" class="alert-custom alert-success fade in" role="alert">
                      <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                      <div id="error-list-box">
                        <strong>Success!</strong> Model was successfully enabled.</ br>
                      </div>
                    </div>
                  <?php } ?>

    	           <!-- Start Enable Model Form
                  ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                  <form method="post" id="enable-model" class="form-horizontal" role="form">
                  <input type="hidden" name="enable" value="1" />
                    <div class="admin-box-panel-wrapper" id="receive-funds-top-panel">
                      <div class="panel panel-primary">
                        <div class="panel-titles-heading-wrap">
                          <div class="panel-zone-header-icon">
                            <span class="panel-zone-header-addon"><span class="glyphicon glyphicon-edit"></span></span>
                           </div>
                           <div class="panel-sidebar-title">
                             <h5>Model Details</h5> 
                           </div>
                         </div>
                         <div class="panel-body">

                           <!-- Start Model Details
                           ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                           <div class="panel-zone-reset panel-default">
                             <div class="panel-zone-reset-body">
                               <div class="form-group">
                                 <label for="userName">Search by Model Name</label>
                                 <div class="input-group" id="custom-group-addon">
    	                          <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="Enter a model name."></span></span>
  		                     <input type="text" name="model_name" id="modelDisabled" class="form-control input-sm" placeholder="Start typing name ..." value="<?php if (isset($editdata['user_email'])){  echo $editdata['user_email']; } ?>">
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

    		             <!-- Start Enable Model Button
                           ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                           <div class="panel-zone panel-default">
                             <div class="panel-zone-body">
                               <div class="form-group" id="button-block">
                                 <button class="btn btn-custom-blue btn-lg btn-block" type="submit">Enable Model</button>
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