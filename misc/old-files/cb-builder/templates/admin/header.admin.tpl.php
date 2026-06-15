    <div class="head-top-spacer"></div>
      <div class="navbar-wrapper-site">
        <div class="container">
          <nav class="navbar navbar-inverse navbar-fixed-top" id="main_navbar" role="navigation">
            <div class="container-fluid">
              <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbar-collapse-1">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span><span class="icon-bar"></span><span class="icon-bar"></span>
                </button>
                <a class="navbar-brand navbar-brand-title" href="<?php echo cb_get_site_current_url(); ?>" target="_blank"><i class="fa fa-home min-fa-home"></i> Cam Site Builder - V<?php echo cb_get_version(); ?><?php if (validate_mu_install()){ ?>&nbsp;MU<?php } ?></a>
              </div>
              <div class="collapse navbar-collapse" id="navbar-collapse-1">
                <a href="#" class="navbar-link navbar-left"><i class="fa fa-map-marker min-fa-space"></i>&nbsp;<span class="hidden-sm hidden-md">Link</span></a>
                <ul class="nav navbar-nav navbar-left">

                  <!-- User -->
                  <form class="navbar-form navbar-left" id="navbar-blue-light" role="search">
                    <div class="input-group" id="group-infos" style="margin-left:50px;">
                      <span class="input-group-addon"><i class="fa fa-user min-fa-user"></i></span>
                      <input type="text" class="form-control input-sm user-input-wide" placeholder="<?php echo cb_get_user_name(); ?>" disabled="disabled">
                      <span class="input-group-btn">
                        <a class="btn btn-default btn-sm" href="#" role="button"><i class="fa fa-search min-fa-search"></i></a>
                      </span>
                    </div>
                  </form>
                </ul>
               <ul class="nav navbar-nav navbar-right">

               <!-- Log out -->
               <li>
                 <form role="form" method="post" action="logout.php">
                   <button class="btn btn-primary-logout btn-xs-logout" type="submit"><i class="fa fa-sign-out"></i> Logout</button>
                 </form>
               </li>
             </ul>
           </div>
         </div>
       </nav>
     </div>
    </div><!-- /.navbar -->