      <div class="admin-box-zones-code-top">
        <div class="panel-view-zones panel-default-view-zones">
          <div class="panel-heading-view-zones">
            <div class="view-zone-max-url">
              <span class="glyphicon glyphicon-th max-glyphicon-space"></span>&nbsp; <strong>Admin &raquo; Statistics &raquo; Report</strong>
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

    	   <!-- Start Statistics Form
          ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
          <div class="admin-box-panel-wrapper" id="create-campaigns-panel">
            <div class="panel panel-primary">
              <div class="panel-titles-heading-wrap">
                <div class="panel-zone-header-icon">
                  <span class="panel-zone-header-addon"><span class="glyphicon glyphicon-signal"></span></span>
                </div>
                <div class="panel-sidebar-title">
                  <h5>Statistics</h5> 
                </div>
              </div>
              <div class="panel-body">

                <!-- Start Statistics Details
                ++++++++++++++++++++++++++++++++++++++++++++++++++ -->
                <div class="panel-zone-reset panel-default">
                  <div class="panel-zone-reset-body">
                    <form method="post" id="view-cron-logs" class="form-horizontal" role="form">
                      <input type="hidden" name="view" value="1" />
                      <table class="table table-bordered table-condensed" id="sites-display">
                        <thead>
                          <tr class="table-websites">
                            <th>#</th>
                            <th>Type</th>
                            <th>Quantity</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td class="text-id">1</td>
                            <td class="cron-logs" width="73%"><div class="text-cron-logs">Chimp Rewitter credit left</div></td>
                            <td class="cron-logs"><div class="text-cron-logs"><?php echo number_format($stats_report['total_cr_credit_left'], 0); ?></div></td>
                          </tr>
                        </tbody>
                      </table>  
                      <table class="table table-bordered table-condensed" id="sites-display">
                        <thead>
                          <tr class="table-websites">
                            <th>#</th>
                            <th>Type</th>
                            <th>Orientation</th>
                            <th>Quantity</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td class="text-id">1</td>
                            <td class="cron-logs" width="45%"><div class="text-cron-logs">Gallery names left</div></td>
                            <td class="cron-logs"><div class="text-cron-logs">Straight</div></td>
                            <td class="cron-logs"><div class="text-cron-logs"><?php echo number_format($stats_report['total_gallery_names_straight'], 0); ?></div></td>
                          </tr>
                          <tr>
                            <td class="text-id">2</td>
                            <td class="cron-logs"><div class="text-cron-logs">Gallery content left</div></td>
                            <td class="cron-logs"><div class="text-cron-logs">Straight</div></td>
                            <td class="cron-logs"><div class="text-cron-logs"><?php echo number_format($stats_report['total_gallery_content_straight'], 0); ?></div></td>
                          </tr>
                          <tr>
                            <td class="text-id">3</td>
                            <td class="cron-logs"><div class="text-cron-logs">Text links left</div></td>
                            <td class="cron-logs"><div class="text-cron-logs">Straight</div></td>
                            <td class="cron-logs"><div class="text-cron-logs"><?php echo number_format($stats_report['total_gallery_links_straight'], 0); ?></div></td>
                          </tr>
                          <tr>
                            <td class="text-id">4</td>
                            <td class="cron-logs"><div class="text-cron-logs">Twitter post left</div></td>
                            <td class="cron-logs"><div class="text-cron-logs">Straight</div></td>
                            <td class="cron-logs"><div class="text-cron-logs"><?php echo number_format($stats_report['total_tweeter_posts_straight'], 0); ?></div></td>
                          </tr>
                        </tbody>
                      </table> 
                      <table class="table table-bordered table-condensed" id="sites-display">
                        <thead>
                          <tr class="table-websites">
                            <th>#</th>
                            <th>Type</th>
                            <th>Orientation</th>
                            <th>Quantity</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td class="text-id">1</td>
                            <td class="cron-logs" width="45%"><div class="text-cron-logs">Gallery names left</div></td>
                            <td class="cron-logs"><div class="text-cron-logs">Gay</div></td>
                            <td class="cron-logs"><div class="text-cron-logs"><?php echo number_format($stats_report['total_gallery_names_gay'], 0); ?></div></td>
                          </tr>
                          <tr>
                            <td class="text-id">2</td>
                            <td class="cron-logs"><div class="text-cron-logs">Gallery content left</div></td>
                            <td class="cron-logs"><div class="text-cron-logs">Gay</div></td>
                            <td class="cron-logs"><div class="text-cron-logs"><?php echo number_format($stats_report['total_gallery_content_gay'], 0); ?></div></td>
                          </tr>
                          <tr>
                            <td class="text-id">3</td>
                            <td class="cron-logs"><div class="text-cron-logs">Text links left</div></td>
                            <td class="cron-logs"><div class="text-cron-logs">Gay</div></td>
                            <td class="cron-logs"><div class="text-cron-logs"><?php echo number_format($stats_report['total_gallery_links_gay'], 0); ?></div></td>
                          </tr>
                          <tr>
                            <td class="text-id">4</td>
                            <td class="cron-logs"><div class="text-cron-logs">Twitter post left</div></td>
                            <td class="cron-logs"><div class="text-cron-logs">Gay</div></td>
                            <td class="cron-logs"><div class="text-cron-logs"><?php echo number_format($stats_report['total_tweeter_posts_gay'], 0); ?></div></td>
                          </tr>
                        </tbody>
                      </table>
                      <table class="table table-bordered table-condensed" id="sites-display">
                        <thead>
                          <tr class="table-websites">
                            <th>#</th>
                            <th>Type</th>
                            <th>Orientation</th>
                            <th>Quantity</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td class="text-id">1</td>
                            <td class="cron-logs" width="45%"><div class="text-cron-logs">Gallery names left</div></td>
                            <td class="cron-logs"><div class="text-cron-logs">Shemale</div></td>
                            <td class="cron-logs"><div class="text-cron-logs"><?php echo number_format($stats_report['total_gallery_names_shemale'], 0); ?></div></td>
                          </tr>
                          <tr>
                            <td class="text-id">2</td>
                            <td class="cron-logs"><div class="text-cron-logs">Gallery content left</div></td>
                            <td class="cron-logs"><div class="text-cron-logs">Shemale</div></td>
                            <td class="cron-logs"><div class="text-cron-logs"><?php echo number_format($stats_report['total_gallery_content_shemale'], 0); ?></div></td>
                          </tr>
                          <tr>
                            <td class="text-id">3</td>
                            <td class="cron-logs"><div class="text-cron-logs">Text links left</div></td>
                            <td class="cron-logs"><div class="text-cron-logs">Shemale</div></td>
                            <td class="cron-logs"><div class="text-cron-logs"><?php echo number_format($stats_report['total_gallery_links_shemale'], 0); ?></div></td>
                          </tr>
                          <tr>
                            <td class="text-id">4</td>
                            <td class="cron-logs"><div class="text-cron-logs">Twitter post left</div></td>
                            <td class="cron-logs"><div class="text-cron-logs">Shemale</div></td>
                            <td class="cron-logs"><div class="text-cron-logs"><?php echo number_format($stats_report['total_tweeter_posts_shemale'], 0); ?></div></td>
                          </tr>
                        </tbody>
                      </table>  
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>