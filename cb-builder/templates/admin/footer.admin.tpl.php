      <div class="container-footer">
        <footer id="footer" class="footer">
          <div class="container">
            <div class="footer-bottom-wrap">
              <div id="menu-secondary">
                <div class="row">
                  <div class="col-md-12 footer-social-wrapper">
                    <div class="rs-version">
                      <a href="http://www.roboscripts.net/" target="_blank">CSB Version <?php echo cb_get_version(); ?><?php if (validate_mu_install()){ ?>&nbsp;MU<?php } ?></a>
                    </div>
                    <div class="copyright">
                      Copyright &copy; <?php $copyright_date = date("Y", time()); if (date("Y", time()) == $copyright_date){echo date("Y", time());} else {echo '2016 - ' . date("Y", time());} ?> <img src="assets/img/logo.png" width="30" height="30" alt="Robo Scripts">Robo Scripts - Cam Site Builder &#8226; All Rights Reserved
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </footer>
      </div>