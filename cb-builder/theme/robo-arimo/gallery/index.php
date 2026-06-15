<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php cb_build_gallery_meta_title($theme_detail, $gallery_title, $shortcode['model_name'], '1'); ?></title>
    <meta name="description" content="<?php cb_build_gallery_meta_description($theme_detail, $model_details['gallery_content'], $shortcode['model_name'], '1'); ?>">
    <meta name="robots" content="noodp"/>

    <?php if ( $theme_detail['no_index'] == 1) { ?>
    <meta name="robots" content="noindex,nofollow"/>
    <?php } ?>
    <?php if ( isset($_GET['search'])) { ?>
    <meta name="robots" content="noindex"/>
    <?php } ?>

    <?php cb_build_gallery_canonical($theme_detail, $settings_detail, $gallery_title, $shortcode['model_name'], $model_details['gallery_content'], $cb_url); ?>

    <!-- Core CSS -->
    <link href="<?php echo $settings_detail['current_url'] . $settings_detail['sub_directory_folder'] . $theme_directory; ?>/assets/css/bootstrap.min.3.3.6.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo $settings_detail['current_url'] . $settings_detail['sub_directory_folder'] . $theme_directory; ?>/assets/css/normalize.3.0.3.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo $settings_detail['current_url'] . $settings_detail['sub_directory_folder'] . $theme_directory; ?>/assets/css/style.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo $settings_detail['current_url'] . $settings_detail['sub_directory_folder'] . $theme_directory; ?>/assets/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo $settings_detail['current_url'] . $settings_detail['sub_directory_folder'] . $theme_directory; ?>/assets/smoothness/jquery-ui.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo $settings_detail['current_url'] . $settings_detail['sub_directory_folder'] . $theme_directory; ?>/assets/css/back-to-top.css" rel="stylesheet" type="text/css" />
    <style>
      .cd-top{background: #171717 url(<?php echo $settings_detail['sub_directory_folder'] . $theme_directory; ?>/assets/images/cd-top-arrow.svg) no-repeat center 50%;}
      .share-icon {background-image: url(<?php echo $settings_detail['sub_directory_folder'] . $theme_directory; ?>/assets/images/social-icons.png);}
      .share-square {background: url(<?php echo $settings_detail['sub_directory_folder'] . $theme_directory; ?>/assets/images/social-icons.png) no-repeat scroll left top transparent;}
    </style>
    <link href="<?php echo $settings_detail['current_url'] . $settings_detail['sub_directory_folder'] . $theme_directory; ?>/assets/css/jquery.share.css" rel="stylesheet" type="text/css" />
    <?php cb_build_custom_theme_color($theme_detail); ?>

    <!-- Core JavaScript -->
    <?php if ($settings_detail['cam_site'] == 1) { ?>
    <script src="<?php echo $settings_detail['current_url'] . $settings_detail['sub_directory_folder'] . $theme_directory; ?>/assets/inc/concat.php?c=<?php echo str_replace('/', '', $settings_detail['gallery_folder']); ?>&d=<?php echo str_replace('www.', '', $_SERVER['SERVER_NAME']); ?>" type="text/javascript"></script>
    <?php } ?>
    <script src="<?php echo $settings_detail['current_url'] . $settings_detail['sub_directory_folder'] . $theme_directory; ?>/assets/js/jquery.min.1.11.0.js" type="text/javascript"></script>
    <script src="<?php echo $settings_detail['current_url'] . $settings_detail['sub_directory_folder'] . $theme_directory; ?>/assets/js/bootstrap.min.3.3.6.js" type="text/javascript"></script>
    <script src="<?php echo $settings_detail['current_url'] . $settings_detail['sub_directory_folder'] . $theme_directory; ?>/assets/js/jquery-ui.min.js" type="text/javascript"></script>
    <script src="<?php echo $settings_detail['current_url'] . $settings_detail['sub_directory_folder'] . $theme_directory; ?>/assets/js/search.js" type="text/javascript"></script>
    <script src="<?php echo $settings_detail['current_url'] . $settings_detail['sub_directory_folder'] . $theme_directory; ?>/assets/js/modernizr.js" type="text/javascript"></script>
    <script src="<?php echo $settings_detail['current_url'] . $settings_detail['sub_directory_folder'] . $theme_directory; ?>/assets/js/jquery.share.js" type="text/javascript"></script>
    <script src="<?php echo $settings_detail['current_url'] . $settings_detail['sub_directory_folder'] . $theme_directory; ?>/assets/js/back-to-top.js" type="text/javascript"></script>

    <script>var adblock = true;</script>
    <script src="<?php echo $settings_detail['current_url'] . $settings_detail['sub_directory_folder'] . $theme_directory; ?>/assets/js/adframe.js"></script>

    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

    <link href='https://fonts.googleapis.com/css?family=Arimo:400,700,400italic,700italic&amp;subset=latin,latin-ext' rel='stylesheet' type='text/css'>
    <link href="https://fonts.googleapis.com/css?family=Courgette|Merienda|Merienda+One" rel="stylesheet">

    <?php if ($settings_detail['cam_site'] == 5 || $settings_detail['cam_site'] == 8 || $settings_detail['cam_site'] == 9 || $settings_detail['cam_site'] == 14 || $settings_detail['cam_site'] == 15 ) { ?>
    <?php if ($settings_detail['index_thumbs_size'] == 1) { ?>
    <style>
	@media (min-width : 321px) and (max-width: 600px) {img#image-index-sbr {min-height: 204px;max-height: 204px;};}
	@media (min-width : 601px) and (max-width: 1024px) {img#image-index-sbr {min-height: 118px;max-height: 118px;};}
	@media (min-width : 1025px) and (max-width: 1280px) {img#image-index-sbr {min-height: 150px;max-height: 150px;};}
	@media (min-width : 1281px) and (max-width: 1366px) {img#image-index-sbr {min-height: 161px;max-height: 161px;};}
	@media (min-width : 1367px) and (max-width: 1440px) {img#image-index-sbr {min-height: 170px;max-height: 170px;};}
	@media (min-width : 1441px) and (max-width: 1680px) {img#image-index-sbr {min-height: 98px;max-height: 98px;};}
	@media (min-width : 1681px) and (max-width: 1920px) {img#image-index-sbr {min-height: 113px;max-height: 113px;};}
	@media (min-width : 1921px) {img#image-index-sbr {min-height: 113px;max-height: 113px;};}
    </style>
    <?php } else if ($settings_detail['index_thumbs_size'] == 2) { ?>
    <style>
	@media (min-width : 321px) and (max-width: 600px) {img#image-index-sbr {min-height: 204px;max-height: 204px;};}
	@media (min-width : 601px) and (max-width: 1024px) {img#image-index-sbr {min-height: 177px;max-height: 177px;};}
	@media (min-width : 1025px) and (max-width: 1280px) {img#image-index-sbr {min-height: 150px;max-height: 150px;};}
	@media (min-width : 1281px) and (max-width: 1366px) {img#image-index-sbr {min-height: 161px;max-height: 161px;};}
	@media (min-width : 1367px) and (max-width: 1440px) {img#image-index-sbr {min-height: 170px;max-height: 170px;};}
	@media (min-width : 1441px) and (max-width: 1680px) {img#image-index-sbr {min-height: 200px;max-height: 200px;};}
	@media (min-width : 1681px) and (max-width: 1920px) {img#image-index-sbr {min-height: 230px;max-height: 230px;};}
	@media (min-width : 1921px) {img#image-index-sbr {min-height: 230px;max-height: 230px;};}
    </style>
    <?php } ?>
    <?php } ?>

    <?php if (!empty($settings_detail['gal_before_header']) ) { ?>
        <?php echo cb_clean_js($settings_detail['gal_before_header']); ?>
    <?php } ?>

    <?php if ($settings_detail['cam_site'] == 1) { ?>
    <link href="<?php echo $settings_detail['current_url'] . $settings_detail['sub_directory_folder'] . $theme_directory; ?>/assets/css/frame.css" rel="stylesheet" type="text/css" />
    <?php } ?>

    <?php cb_build_other_theme_color($theme_detail); ?>

</head>
<body>
<nav id="main-nav" class="navbar navbar-default navbar-fixed-top">
    <div class="container-fluid">
        <div class="navbar-header">
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse-1">
                <span class="sr-only">Toggle navigation</span> Menu <i class="fa fa-bars"></i>
            </button>
            <?php if ( $theme_detail['enable_logo_image'] == 1 ) { ?>
            <a class="navbar-brand visible-xs" href="<?php echo $settings_detail['current_url'] . $settings_detail['sub_directory_folder']; ?>"><img id="main-logo" src="<?php echo $settings_detail['current_url'] . $settings_detail['sub_directory_folder'] . $theme_directory; ?>/assets/images/<?php echo $theme_detail['logo_image']; ?>" /></a>
            <?php } else { ?>
            <a class="navbar-brand visible-xs" href="<?php echo $settings_detail['current_url'] . $settings_detail['sub_directory_folder']; ?>"><span id="logo-text-first-small"><?php echo $theme_detail['logo_text']; ?></span></a>
            <?php } ?>
        </div>
        <div class="container-mid-header">
            <div class="row" id="back-mid-header">
                <div class="col-xs-1 col-sm-12 col-md-12 col-lg-12 hidden-xs" align="left">
                    <div class="row">
                        <div class="col-sm-6 col-md-6 col-lg-6" align="right">
                            <div class="logo-img-wrapper" align="right">
                                <?php if ( $theme_detail['enable_logo_image'] == 1 ) { ?>
                                <a href="<?php echo $settings_detail['current_url'] . $settings_detail['sub_directory_folder']; ?>"><img id="main-logo" src="<?php echo $settings_detail['current_url'] . $settings_detail['sub_directory_folder'] . $theme_directory; ?>/assets/images/<?php echo $theme_detail['logo_image']; ?>" /></a>
                                <?php } else { ?>
                                <a href="<?php echo $settings_detail['current_url'] . $settings_detail['sub_directory_folder']; ?>"><span id="logo-text-first"><?php echo $theme_detail['logo_text']; ?></span></a>
                                <?php } ?>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-6">
                            <div class="search-bar-box">
                                <form action="<?php echo $settings_detail['sub_directory_folder'] . $settings_detail['gallery_folder']; ?>" id="quick-search" target="_self">
                                    <div id="quick-search-container">
                                        <input id="search_models" name="search" autocomplete="off" type="text" placeholder="Search by model ...">
                                    </div>
                                </form>
                           </div>
                       </div>
                   </div>
                </div>
            </div>
        </div>
        <div class="container-bottom-header" id="centered-menu">
            <div class="collapse navbar-collapse" id="navbar-collapse-1">
                <div class="row">
                    <div class="col-md-9">
                        <ul class="nav navbar-nav" id="centered-nav-links">
                            <li class="home"><a href="<?php echo $settings_detail['current_url'] . $settings_detail['sub_directory_folder']; ?>"><i class="fa fa-home home-link" aria-hidden="true"></i></a></li>
                            <?php if ( $theme_detail['enable_header_links'] == 1 ) { ?>
                            <?php if(!empty($theme_detail['header_link_anchor_1']) && !empty($theme_detail['header_link_url_1'])){echo '<li class="links"><a href="' . $theme_detail['header_link_url_1'] . '">' . $theme_detail['header_link_anchor_1'] . '</a></li>'. "\n";} ?>
                            <?php if(!empty($theme_detail['header_link_anchor_2']) && !empty($theme_detail['header_link_url_2'])){echo '<li class="links"><a href="' . $theme_detail['header_link_url_2'] . '">' . $theme_detail['header_link_anchor_2'] . '</a></li>'. "\n";} ?>
                            <?php if(!empty($theme_detail['header_link_anchor_3']) && !empty($theme_detail['header_link_url_3'])){echo '<li class="links"><a href="' . $theme_detail['header_link_url_3'] . '">' . $theme_detail['header_link_anchor_3'] . '</a></li>'. "\n";} ?>
                            <?php if(!empty($theme_detail['header_link_anchor_4']) && !empty($theme_detail['header_link_url_4'])){echo '<li class="links"><a href="' . $theme_detail['header_link_url_4'] . '">' . $theme_detail['header_link_anchor_4'] . '</a></li>'. "\n";} ?>
                            <?php if(!empty($theme_detail['header_link_anchor_5']) && !empty($theme_detail['header_link_url_5'])){echo '<li class="links"><a href="' . $theme_detail['header_link_url_5'] . '">' . $theme_detail['header_link_anchor_5'] . '</a></li>'. "\n";} ?>
                            <?php if(!empty($theme_detail['header_link_anchor_6']) && !empty($theme_detail['header_link_url_6'])){echo '<li class="links"><a href="' . $theme_detail['header_link_url_6'] . '">' . $theme_detail['header_link_anchor_6'] . '</a></li>'. "\n";} ?>
                            <?php } ?>
                            <?php if ( cb_validate_cam_site($settings_detail['cam_site'], 'tags') && $theme_detail['enable_tag_page'] == 1 && $settings_detail['enable_tag_filtering'] != 1 ) { ?>
                            <?php echo '<li class="links"><a href="' . $settings_detail['current_url'] . $settings_detail['sub_directory_folder'] . '/tags/">Tags</a></li>'. "\n"; ?>
                            <?php } ?>
                        </ul>
                    </div>
                    <div class="col-md-3">
                        <ul class="nav navbar-nav" id="centered-nav-links">
                            <li class="online-models"><a href="<?php echo $settings_detail['current_url'] . $settings_detail['sub_directory_folder']; ?>"><i class="fa fa-user" aria-hidden="true"></i>&nbsp; <?php echo $online_models; ?> Models Online</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>
<div class="header-top-spacer"></div>
<div id="content-menu">
    <ul>
        <li><a <?php if ( strpos($_SERVER['REQUEST_URI'], '/category/')===false ){echo 'class="home"';} ?> href="<?php echo $settings_detail['current_url'] . $settings_detail['sub_directory_folder']; ?>">Featured</a></li>
        <?php if ( $settings_detail['enable_tag_filtering'] != 1 ) { ?>
        <?php get_cb_categories_dropdown($cb_category, $settings_detail['current_url'] . $settings_detail['sub_directory_folder'], $settings_detail); ?>
        <?php } ?>
    </ul>
</div>
<?php if ( $model_exists ) { ?>
<div class="container">
    <div class="row">
        <div class="intro-text" align="left">
            <h1 class="entry-title" id="gal-title"><i class="fa fa-user" aria-hidden="true"></i> <?php cb_build_gallery_top_title($theme_detail, $gallery_title, $shortcode['model_name']); ?></h1>
        </div>
    </div>
</div>
<?php } else if ($settings_detail['display_filler_404'] == 1){ ?>
<div class="container">
    <div class="row">
        <div class="intro-text" align="left">
            <h1 class="entry-title" id="gal-title"><i class="fa fa-user" aria-hidden="true"></i> Auto-Host mode enabled</h1>
        </div>
    </div>
</div>
<?php } ?>

<div class="container">

    <?php if ( $settings_detail['blog_display_header_banner'] == 1 ) { ?>
    <div class="row" id="bs-top-gal-wrapper">
        <div align="center">
            <a href="<?php echo $settings_detail['blog_header_banner_url']; ?>" target="_blank"><img class="aligncenter size-large" src="<?php echo $settings_detail['blog_header_banner_path']; ?>" /></a>
        </div>
    </div>
    <?php } else if ( $settings_detail['blog_display_header_banner'] == 2 ) { ?>
    <div class="row" id="bs-top-gal-wrapper">
        <div align="center">
          <?php echo cb_clean_js($settings_detail['gal_header_js']); ?>
        </div>
    </div>
    <?php } ?>

    <?php if ( $settings_detail['enable_adblock'] == 1 ) { ?>
    <script type="text/javascript">
    if(adblock) {document.write('<div class="adp-alert-message" align="center"><img src="<?php echo $settings_detail['current_url'] . $settings_detail['sub_directory_folder'] . $theme_directory; ?>/assets/images/warning.png"> Please disable AdBlock if you wish to see the content on this page!</div>')}
    </script>
    <?php } ?>

    <?php if ( !$model_exists && $settings_detail['display_filler_404'] != 1 ) { ?>
    <div class="row" id="wrapper-404">
        <div id="footer-sponsor-img" align="center">
            <div id="gal-404" align="center">Oops! Nothing Was Found!</div>
            <a href="<?php echo $settings_detail['current_url'] . $settings_detail['sub_directory_folder']; ?>"><img id="gal-404" src="<?php echo $settings_detail['current_url'] . $settings_detail['sub_directory_folder'] . $theme_directory; ?>/assets/images/not-found.png" /></a>
        </div>
    </div>
    <?php } else if ( !$model_exists && $settings_detail['display_filler_404'] == 1 || $use_backup_files && $settings_detail['display_filler_404'] == 1) { ?>

        <?php if ( $settings_detail['not_found_display_type'] == 2 ) { ?>

        <?php if ( $iframe_filler = cb_build_gallery_iframe_filler($script_detail, $use_backup_files, $shortcode['model_category'], $cam_site) ) { ?>

        <?php if ( in_array($settings_detail['cam_site'], array(1, 3, 10, 11, 12, 13)) ) { ?>
        <div class="row gallery-iframe" id="bio-blog-wrapper">
        <?php } else { ?>
        <div class="row gallery-iframe table-responsive" id="bio-blog-wrapper">
        <?php } ?>

            <?php if ($settings_detail['cam_site'] == 1) { ?>
            <div id="wrapper-cb">
                <div id="content-cb">
                    <div class="iframe-wrap-cb">
                        <div class="container-cb">
                            <div style="transform: scale(1);" id="iframe-wrapper-cb">
                               <?php echo $iframe_filler; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php } else if ( in_array($settings_detail['cam_site'], array(3, 10, 11, 12, 13)) ) { ?>
                <?php echo $iframe_filler; ?>
                <div id="object_container"></div>
            <?php } else { ?>
            <?php echo $iframe_filler; ?>
            <?php if ( $cam_site == 5 && $script_detail['select_aggregator'] != 1) { ?>
            <a<?php echo $nofollow; ?> href="<?php echo $model_details['gallery_click_link']; ?>" target="_blank"><div id="sm-front-iframe"></div></a>
            <?php } ?>
            <?php } ?>
            <div class="col-md-12" id="main-text-wrap-iframe">
                <?php echo $model_details['gallery_content']; ?>
            </div>
        </div>
        <?php } else { ?>
        <div class="row" id="bio-blog-wrapper">
            <?php cb_build_gallery_content_filler($script_detail, $use_backup_files, $shortcode['model_category']); ?>
            <div class="col-md-5" id="main-sidebar-wrap" align="center">
              <div class="row thumbs" id="main-sidebar-inner">
                <?php if ( $settings_detail['enable_tag_filtering'] == 1 ) { ?>
                <?php cb_sidebar_featured_models_tags($shortcode['model_name'], $script_detail, $settings_detail, $theme_detail['no_follow_aff_links'], $settings_detail['tag_filter'], $cam_site); ?>
                <?php } else { ?>
                <?php cb_sidebar_featured_models($shortcode['model_name'], $shortcode['model_category'], $script_detail, $settings_detail, $theme_detail['no_follow_aff_links'], $cam_site); ?>
                <?php } ?>
              </div>
            </div>
        </div>
        <?php } ?>

        <?php } else { ?>
        <div class="row" id="bio-blog-wrapper">
            <?php cb_build_gallery_content_filler($script_detail, $use_backup_files, $shortcode['model_category'], $cam_site); ?>
            <div class="col-md-5" id="main-sidebar-wrap" align="center">
              <div class="row thumbs" id="main-sidebar-inner">
                <?php if ( $settings_detail['enable_tag_filtering'] == 1 ) { ?>
                <?php cb_sidebar_featured_models_tags($shortcode['model_name'], $script_detail, $settings_detail, $theme_detail['no_follow_aff_links'], $settings_detail['tag_filter'], $cam_site); ?>
                <?php } else { ?>
                <?php cb_sidebar_featured_models($shortcode['model_name'], $shortcode['model_category'], $script_detail, $settings_detail, $theme_detail['no_follow_aff_links'], $cam_site); ?>
                <?php } ?>
              </div>
            </div>
        </div>
        <?php } ?>

        <?php if ( !empty($shortcode['model_name']) ) { ?>
        <?php cb_build_gallery_bio_box($shortcode, $settings_detail['display_bio_posts'], $cam_site); ?> 
        <?php } ?>

        <div class="row thumbs" id="bio-blog-wrapper">
            <?php if ( $settings_detail['enable_tag_filtering'] == 1 ) { ?>
            <?php cb_gallery_featured_models_tags($shortcode['model_name'], $settings_detail['number_of_thumbs_gals'], $script_detail, $settings_detail, $theme_detail['no_follow_aff_links'], $settings_detail['tag_filter'], $cam_site); ?>
            <?php } else { ?>
            <?php cb_gallery_featured_models($shortcode['model_name'], $shortcode['model_category'] , $settings_detail['number_of_thumbs_gals'], $script_detail, $settings_detail, $theme_detail['no_follow_aff_links'], $cam_site); ?>
            <?php } ?>
        </div>

    <?php } else { ?>

    <?php if ( $settings_detail['display_type'] == 2 ) { ?>

        <?php if ( $iframe = cb_build_gallery_iframe($shortcode, $settings_detail['enable_filler_iframe'], $script_detail, $cam_site) ) { ?>

        <?php if ( in_array($settings_detail['cam_site'], array(1, 3, 10, 11, 12, 13)) ) { ?>
        <div class="row gallery-iframe" id="bio-blog-wrapper">
        <?php } else { ?>
        <div class="row gallery-iframe table-responsive" id="bio-blog-wrapper">
        <?php } ?>

            <?php if ($settings_detail['cam_site'] == 1) { ?>
            <div id="wrapper-cb">
                <div id="content-cb">
                    <div class="iframe-wrap-cb">
                        <div class="container-cb">
                            <div style="transform: scale(1);" id="iframe-wrapper-cb">
                                <?php echo $iframe; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php } else if ( in_array($settings_detail['cam_site'], array(3, 10, 11, 12, 13)) ) { ?>
                <div id="object_container"></div>
            <?php } else { ?>
            <?php echo $iframe; ?>
            <?php if ( $cam_site == 5 && $script_detail['select_aggregator'] != 1) { ?>
            <a<?php echo $nofollow; ?> href="<?php echo $model_details['gallery_click_link']; ?>" target="_blank"><div id="sm-front-iframe"></div></a>
            <?php } ?>
            <?php } ?>
            <div class="col-md-12" id="main-text-wrap-iframe">
                <?php echo $model_details['gallery_content']; ?>
            </div>
        </div>
        <?php } else { ?>
        <div class="row" id="bio-blog-wrapper">
            <div class="col-md-7" id="bio-blog-image">
                <a<?php echo $nofollow; ?> href="<?php echo $model_details['gallery_click_link']; ?>" target="_blank"><img class="aligncenter size-medium wp-image-16" src="<?php echo $model_details['gallery_image']; ?>" alt="<?php echo $gallery_title; ?>" width="300" height="225" /></a>
                <div class="col-md-12" id="main-text-wrap">
                  <?php echo $model_details['gallery_content']; ?>
                </div>
                <div class="col-md-12" id="main-button-wrap" align="center">
                    <a<?php echo $nofollow; ?> class="btn-custom-large btn-custom-blue" href="<?php echo $model_details['gallery_click_link']; ?>" target="_blank"><?php echo ucwords($model_details['gallery_click_text']); ?></a>
                </div>
            </div>
            <div class="col-md-5" id="main-sidebar-wrap" align="center">
              <div class="row thumbs" id="main-sidebar-inner">
                <?php if ( $settings_detail['enable_tag_filtering'] == 1 ) { ?>
                <?php cb_sidebar_featured_models_tags($shortcode['model_name'], $script_detail, $settings_detail, $theme_detail['no_follow_aff_links'], $settings_detail['tag_filter'], $cam_site); ?>
                <?php } else { ?>
                <?php cb_sidebar_featured_models($shortcode['model_name'], $shortcode['model_category'], $script_detail, $settings_detail, $theme_detail['no_follow_aff_links'], $cam_site); ?>
                <?php } ?>
              </div>
            </div>
        </div>
        <?php } ?>

    <?php } else { ?>

        <div class="row" id="bio-blog-wrapper">
            <div class="col-md-7" id="bio-blog-image">
                <a<?php echo $nofollow; ?> href="<?php echo $model_details['gallery_click_link']; ?>" target="_blank"><img class="aligncenter size-medium wp-image-16" src="<?php echo $model_details['gallery_image']; ?>" alt="<?php echo $gallery_title; ?>" width="300" height="225" /></a>
                <div class="col-md-12" id="main-text-wrap">
                  <?php echo $model_details['gallery_content']; ?>
                </div>
                <div class="col-md-12" id="main-button-wrap" align="center">
                    <a<?php echo $nofollow; ?> class="btn-custom-large btn-custom-blue" href="<?php echo $model_details['gallery_click_link']; ?>" target="_blank"><?php echo ucwords($model_details['gallery_click_text']); ?></a>
                </div>
            </div>
            <div class="col-md-5" id="main-sidebar-wrap" align="center">
              <div class="row thumbs" id="main-sidebar-inner">
                <?php if ( $settings_detail['enable_tag_filtering'] == 1 ) { ?>
                <?php cb_sidebar_featured_models_tags($shortcode['model_name'], $script_detail, $settings_detail, $theme_detail['no_follow_aff_links'], $settings_detail['tag_filter'], $cam_site); ?>
                <?php } else { ?>
                <?php cb_sidebar_featured_models($shortcode['model_name'], $shortcode['model_category'], $script_detail, $settings_detail, $theme_detail['no_follow_aff_links'], $cam_site); ?>
                <?php } ?>
              </div>
            </div>
        </div>

    <?php } ?>

    <?php cb_build_gallery_bio_box($shortcode, $settings_detail['display_bio_posts'], $cam_site); ?> 

    <div class="row thumbs" id="bio-blog-wrapper">
        <?php if ( $settings_detail['enable_tag_filtering'] == 1 ) { ?>
        <?php cb_gallery_featured_models_tags($shortcode['model_name'], $settings_detail['number_of_thumbs_gals'], $script_detail, $settings_detail, $theme_detail['no_follow_aff_links'], $settings_detail['tag_filter'], $cam_site); ?>
        <?php } else { ?>
        <?php cb_gallery_featured_models($shortcode['model_name'], $shortcode['model_category'] , $settings_detail['number_of_thumbs_gals'], $script_detail, $settings_detail, $theme_detail['no_follow_aff_links'], $cam_site); ?>
        <?php } ?>
    </div>

    <?php } ?>

    <hr> 
    <?php if ( $theme_detail['display_gallery_text'] == 1 ) { ?>
    <div class="container">
        <div class="row" id="text-footer-wrapper">
            <div class="col-md-12">
                <div align="left">
                    <div class="text-footer-wrapper">
                        <span class="text-footer">
                          <?php echo $theme_detail['gallery_text']; ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <hr>
    <?php } ?>

    <?php if ( $settings_detail['blog_display_footer_banner'] == 1 ) { ?>
    <div class="row" id="b-top-wrapper">
        <div align="center">
            <a href="<?php echo $settings_detail['blog_footer_banner_url']; ?>" target="_blank"><img class="aligncenter size-large" src="<?php echo $settings_detail['blog_footer_banner_path']; ?>" /></a>
        </div>
    </div>
    <hr>
    <?php } else if ( $settings_detail['blog_display_footer_banner'] == 2 ) { ?>
    <div class="row" id="b-top-wrapper">
        <div align="center">
           <?php echo cb_clean_js($settings_detail['gal_footer_js']); ?>
        </div>
    </div>
    <hr>
    <hr>
    <?php } ?>

    <?php if ( $settings_detail['display_footer_links'] == 1 ) { ?>
    <div id="links-main-wrapper">
        <div class="model-bio-wrap-title" align="left">
            <h4 class="bio-blog-title"><i class="fa fa-external-link" aria-hidden="true"></i> Best Friends</h4>
        </div>
        <div class="row" id="footer-links">
            <?php echo build_footer_links($settings_detail['display_randomly'], $theme_detail['no_follow_footer_links']); ?>
        </div>
    </div>
    <hr>
    <?php } ?>

</div>

<div class="container">
    <footer class="footer">
        <div id="site-generator">
            <p class="footer-copy" align="center">Copyright &copy; <?php echo date("Y",time()); ?> <?php echo ucfirst(str_replace('www.', '', $_SERVER['SERVER_NAME'])); ?> <?php if ( $theme_detail['enable_site_map'] == 1 ) { ?> | <a href="<?php echo $settings_detail['current_url'] . $settings_detail['sub_directory_folder']; ?>/sitemap_index.xml" target="_blank">Sitemap</a><?php } ?><?php if ( $theme_detail['enable_contact_us'] == 1 ) { ?> | <a href="<?php echo $settings_detail['current_url'] . $settings_detail['sub_directory_folder']; ?>/contact-us.php" target="_blank">Contact Us</a><?php } ?><?php if ( $theme_detail['enable_about_us'] == 1 ) { ?> | <a href="<?php echo $settings_detail['current_url'] . $settings_detail['sub_directory_folder']; ?>/about-us.php" target="_blank">About Us</a><?php } ?><?php echo cb_display_powered_by($settings_detail); ?></p>
            <p class="footer-warning" align="center"><?php echo $theme_detail['footer_warning_text']; ?></p>
        </div>
    </footer>
</div>

<?php if ( $theme_detail['social_sidebar'] == 1 ) { ?>
<script>
    jQuery(document).ready(function() {
        jQuery('#ffloatbar').share({
            networks: ['twitter','facebook','tumblr','pinterest','googleplus'],
            orientation: 'vertical',
            affix: 'right center',
            theme: 'square'
        });
    });
</script>
<?php } ?>

<script>
    $(function() {
        $( "#search_models" ).autocomplete({
            source: '<?php echo $settings_detail['sub_directory_folder']; ?>/cb-builder/cb.search.php?id=1'
        });
    });
</script>

<div id="ffloatbar"></div>
<a href="#0" class="cd-top">Top</a>

<?php if ( in_array($settings_detail['cam_site'], array(3, 10, 11, 12, 13)) ) { ?>
<?php if (empty($iframe)){$iframe = $iframe_filler;} ?>
<script type="text/javascript">
$(document).ready(function() {

    // Get screen res
    var screenWidth = window.screen.width,
    screenHeight = window.screen.height;

    // Set width & height
    if (screenWidth > 0 && screenWidth <= 1024){

        width = parseInt(screenWidth * 0.90);
        height = parseInt(width * 0.565);
    }
    else {
        width = parseInt(screenWidth * 0.70);
        height = parseInt(width * 0.565);
    }

    var s = document.createElement("script");
    s.type = "text/javascript";
    s.src = '<?php echo str_replace("&width=", "&width=' + width + '", str_replace("&height=", "&height=' + height + '", $iframe));; ?>';
    $("head").append(s);
});
</script>
<script>
window.addEventListener("orientationchange", function() {
location.reload();
}, false);
</script>
<?php } ?>

<?php if (!empty($settings_detail['gal_after_footer']) ) { ?>
    <?php echo cb_clean_js($settings_detail['gal_after_footer']); ?>
<?php } ?>

</body>
</html>