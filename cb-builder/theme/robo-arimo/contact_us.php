<?php

// Contact us
if (isset($_POST["submit"])) {
	$result = cb_process_contact_message($theme_detail, $_POST);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $theme_detail['contact_us_title']; ?></title>
    <meta name="description" content="<?php echo $theme_detail['meta_desc_contact_us']; ?>">
    <meta name="robots" content="noodp"/>

    <?php if ( $theme_detail['enable_contact_us'] != 1 ) { ?>
    <meta name="robots" content="noindex,nofollow"/>
    <?php } ?>

    <?php cb_build_misc_canonical($theme_detail, $settings_detail, 'contact-us', $theme_detail['contact_us_title'], $theme_detail['meta_desc_contact_us']); ?>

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
    <script src="<?php echo $settings_detail['current_url'] . $settings_detail['sub_directory_folder'] . $theme_directory; ?>/assets/js/jquery.min.1.11.0.js" type="text/javascript"></script>
    <script src="<?php echo $settings_detail['current_url'] . $settings_detail['sub_directory_folder'] . $theme_directory; ?>/assets/js/bootstrap.min.3.3.6.js" type="text/javascript"></script>
    <script src="<?php echo $settings_detail['current_url'] . $settings_detail['sub_directory_folder'] . $theme_directory; ?>/assets/js/jquery-ui.min.js" type="text/javascript"></script>
    <script src="<?php echo $settings_detail['current_url'] . $settings_detail['sub_directory_folder'] . $theme_directory; ?>/assets/js/modernizr.js" type="text/javascript"></script>
    <script src="<?php echo $settings_detail['current_url'] . $settings_detail['sub_directory_folder'] . $theme_directory; ?>/assets/js/jquery.share.js" type="text/javascript"></script>
    <script src="<?php echo $settings_detail['current_url'] . $settings_detail['sub_directory_folder'] . $theme_directory; ?>/assets/js/back-to-top.js" type="text/javascript"></script>

    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

    <link href='https://fonts.googleapis.com/css?family=Arimo:400,700,400italic,700italic&amp;subset=latin,latin-ext' rel='stylesheet' type='text/css'>
    <link href="https://fonts.googleapis.com/css?family=Courgette|Merienda|Merienda+One" rel="stylesheet">

    <?php if (!empty($settings_detail['index_before_header']) ) { ?>
        <?php echo cb_clean_js($settings_detail['index_before_header']); ?>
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
                        <div class="col-sm-6 col-md-6 col-lg-6 align="right">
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
<div class="container">
    <div class="row">
        <div class="intro-text" align="left">
          <h1 class="top-title"><i class="fa fa-check-square-o" aria-hidden="true"></i> <?php echo $theme_detail['top_content_title_cu']; ?></h1>
        </div>
    </div>
</div>
<div class="container">

    <?php if ( $settings_detail['directory_display_header_banner'] == 1 ) { ?>
    <div class="row" id="bs-top-wrapper">
        <div align="center">
            <a href="<?php echo $settings_detail['directory_header_banner_url']; ?>" target="_blank"><img class="aligncenter size-large" src="<?php echo $settings_detail['directory_header_banner_path']; ?>" /></a>
        </div>
    </div>
    <?php } else if ( $settings_detail['directory_display_header_banner'] == 2 ) { ?>
        <?php echo $settings_detail['index_header_js']; ?>
    <?php } ?>

    <hr>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div align="left">
                   <span><?php echo $theme_detail['contact_us_text']; ?></span>
                   <div class="text-footer-wrapper" style="padding-top:30px;">
	                <form class="form-horizontal" id="contact-us" role="form" method="post" action="contact-us.php">
                           <div class="form-group">
                               <div class="col-sm-9 col-sm-offset-2">
                                   <?php echo $result; ?>	
                               </div>
                           </div>
                           <div class="form-group">
                               <label for="name" class="col-sm-2 control-label">Name</label>
                               <div class="col-sm-9">
                                   <input type="text" class="form-control" id="name" name="name" placeholder="First & Last Name" value="<?php echo htmlspecialchars($_POST['name']); ?>">
                                   <?php echo "<p class='text-danger'>$err_name</p>";?>
                               </div>
                           </div>
                           <div class="form-group">
                               <label for="email" class="col-sm-2 control-label">Email</label>
                               <div class="col-sm-9">
                                   <input type="email" class="form-control" id="email" name="email" placeholder="example@domain.com" value="<?php echo htmlspecialchars($_POST['email']); ?>">
                                   <?php echo "<p class='text-danger'>$err_email</p>";?>
                               </div>
                           </div>
                           <div class="form-group">
                               <label for="message" class="col-sm-2 control-label">Message</label>
                               <div class="col-sm-9">
                                   <textarea class="form-control" rows="4" name="message"><?php echo htmlspecialchars($_POST['message']);?></textarea>
                                   <?php echo "<p class='text-danger'>$err_message</p>";?>
                               </div>
                           </div>
                           <div class="form-group">
                               <label for="human" class="col-sm-2 control-label">2 + 3 = ?</label>
                               <div class="col-sm-9">
                                   <input type="text" class="form-control" id="human" name="human" placeholder="Your Answer">
                                   <?php echo "<p class='text-danger'>$err_human</p>";?>
                               </div>
                           </div>
                           <div class="form-group">
                               <div class="col-sm-9 col-sm-offset-2">
                                   <input id="submit" name="submit" type="submit" value="Send" class="btn btn-primary">
                               </div>
                           </div>
                       </form> 
                    </div>
                </div>
            </div>
        </div>
    </div>
    <hr>

    <?php if ( $settings_detail['directory_display_footer_banner'] == 1 ) { ?>
    <div class="row" id="b-top-wrapper">
        <div align="center">
            <a href="<?php echo $settings_detail['directory_footer_banner_url']; ?>" target="_blank"><img class="aligncenter size-large" src="<?php echo $settings_detail['directory_footer_banner_path']; ?>" /></a>
        </div>
    </div>
    <hr>
    <?php } else if ( $settings_detail['directory_display_footer_banner'] == 2 ) { ?>
        <?php echo $settings_detail['index_footer_js']; ?>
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

<?php if (!empty($settings_detail['index_after_footer']) ) { ?>
    <?php echo cb_clean_js($settings_detail['index_after_footer']); ?>
<?php } ?>

</body>
</html>