      <div class="head-top-spacer"></div>
      <div class="admin-login-spacer"></div>
      <div class="admin-box-login" id="head-top-box">
        <div class="admin-box-panel-wrapper">
          <div class="panel panel-primary">
            <div class="panel-titles-heading-wrap">
              <div class="panel-zone-header-icon">
                <span class="panel-zone-header-addon"><span class="glyphicon glyphicon-lock"></span></span>
              </div>
              <div class="panel-sidebar-title">
                <h5>Admin Login</h5> 
              </div>
            </div>
            <div class="panel-body">
              <?php if (isset($_SESSION['ERRMSG_ARR']) && is_array($_SESSION['ERRMSG_ARR']) && count($_SESSION['ERRMSG_ARR']) >0){?>
              <div class="alert-custom alert-danger fade in" role="alert">
                <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                <div id="error-list-box">
                  <?php foreach($_SESSION['ERRMSG_ARR'] as $msg) {echo '<div>',$msg,'</div>';} ?>   
                  <?php unset($_SESSION['ERRMSG_ARR']); ?>   
                </div>
              </div>	
              <?php } ?>
              <form class="form-horizontal" id="login-action" method="post" role="form" accept-charset="utf-8" action="login-exec.php">
                <div class="admin-login-content-inside">
                  <div class="form-group">
                    <label for="InputUserName">Username</label>
                    <div class="input-group" id="custom-group-addon">
    	               <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
                      <input type="text" name="user_name" class="form-control" id="InputUserName" placeholder="Username">
                    </div>
                  </div>
                  <div class="form-group">
                    <label for="InputPassword">Password</label>
                    <div class="input-group" id="custom-group-addon">
    	               <span class="input-group-addon"><span class="fa fa-plus-square-o max-fa-space"></span></span>
                      <input type="password" name="password" class="form-control" id="InputPassword" placeholder="Password">
                    </div>
                  </div>
                  <div class="checkbox">
                    <p></p>
                  </div>
                  <div class="form-group" id="button-block">
                    <button class="btn btn-custom-blue btn-lg btn-block" type="submit" name="ln_admin_but" value="1">Login</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>