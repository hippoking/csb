<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php cb_build_index_meta_title($theme_detail, $page_snippet, $category_snippet, '1'); ?></title>
    <meta name="description" content="<?php cb_build_index_meta_description($theme_detail, $category_snippet, '1', $cb_page); ?>">
    <?php if ( !empty($theme_detail['meta_keywords']) ) { ?>
    <meta name="keywords" content="<?php echo $theme_detail['meta_keywords']; ?>">
    <?php } ?>
    <meta name="robots" content="noodp"/>

    <?php if ( $theme_detail['no_index'] == 1 ) { ?>
    <meta name="robots" content="noindex,nofollow"/>
    <?php } ?>
    <?php cb_build_category_robot_tags($theme_detail, $category_snippet); ?>
    <?php cb_build_pagination_robot_tags($theme_detail, $page_snippet); ?>

    <?php cb_build_index_canonical($theme_detail, $settings_detail, $cb_page, $page_snippet, $count, $cb_category); ?>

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

    <?php if ($settings_detail['cam_site'] == 5 || $settings_detail['cam_site'] == 8 || $settings_detail['cam_site'] == 9 || $settings_detail['cam_site'] == 14 || $settings_detail['cam_site'] == 15 ) { ?>
    <?php if ($settings_detail['index_thumbs_size'] == 1) { ?>
    <style>
	@media (min-width : 321px) and (max-width: 600px) {img#image-index-sm {min-height: 204px;max-height: 204px;};}
	@media (min-width : 601px) and (max-width: 1024px) {img#image-index-sm {min-height: 118px;max-height: 118px;};}
	@media (min-width : 1025px) and (max-width: 1280px) {img#image-index-sm {min-height: 150px;max-height: 150px;};}
	@media (min-width : 1281px) and (max-width: 1366px) {img#image-index-sm {min-height: 161px;max-height: 161px;};}
	@media (min-width : 1367px) and (max-width: 1440px) {img#image-index-sm {min-height: 170px;max-height: 170px;};}
	@media (min-width : 1441px) and (max-width: 1680px) {img#image-index-sm {min-height: 98px;max-height: 98px;};}
	@media (min-width : 1681px) and (max-width: 1920px) {img#image-index-sm {min-height: 113px;max-height: 113px;};}
	@media (min-width : 1921px) {img#image-index-sm {min-height: 113px;max-height: 113px;};}
    </style>
    <?php } else if ($settings_detail['index_thumbs_size'] == 2) { ?>
    <style>
	@media (min-width : 321px) and (max-width: 600px) {img#image-index-sm {min-height: 204px;max-height: 204px;};}
	@media (min-width : 601px) and (max-width: 1024px) {img#image-index-sm {min-height: 177px;max-height: 177px;};}
	@media (min-width : 1025px) and (max-width: 1280px) {img#image-index-sm {min-height: 150px;max-height: 150px;};}
	@media (min-width : 1281px) and (max-width: 1366px) {img#image-index-sm {min-height: 161px;max-height: 161px;};}
	@media (min-width : 1367px) and (max-width: 1440px) {img#image-index-sm {min-height: 170px;max-height: 170px;};}
	@media (min-width : 1441px) and (max-width: 1680px) {img#image-index-sm {min-height: 200px;max-height: 200px;};}
	@media (min-width : 1681px) and (max-width: 1920px) {img#image-index-sm {min-height: 230px;max-height: 230px;};}
	@media (min-width : 1921px) {img#image-index-sm {min-height: 230px;max-height: 230px;};}
    </style>
    <?php } ?>
    <?php } ?>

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

<?php if ( $theme_detail['enable_top_content_title'] == 1 && (empty($cb_category) || !empty($cb_category) && strpos($theme_detail['top_content_title'], ':CATEGORY:')!==false || $theme_detail['enable_title_category'] != 1 )) { ?>
<div class="container">
    <div class="row">
        <div class="intro-text" align="left">
            <h1 class="top-title"><i class="fa fa-check-square-o" aria-hidden="true"></i> <?php echo str_replace(':CATEGORY:', $category_snippet, $theme_detail['top_content_title']); ?></h1>
        </div>
    </div>
</div>
<?php } else if ( !empty($cb_category) && $theme_detail['enable_top_content_title'] == 1 && $theme_detail['enable_title_category'] == 1 && strpos($theme_detail['top_content_title'], ':CATEGORY:')==false ) { ?>
<div class="container">
    <div class="row">
        <div class="intro-text" align="left">
            <h1 class="top-title"><i class="fa fa-check-square-o" aria-hidden="true"></i> <?php echo cb_build_title_by_category($cb_category, $settings_detail['cam_site']); ?></h1>
        </div>
    </div>
</div>
<?php } ?>

<?php if ( $theme_detail['display_header_text'] == 1 && (empty($cb_category) || $theme_detail['enable_header_text_category'] != 1) ) { ?>
<div class="container">
    <div class="row" id="text-header-wrapper">
        <div class="col-md-12">
            <div align="left">
                <div class="text-header-wrapper">
                    <span class="text-header">
                      <?php echo $theme_detail['index_header_text']; ?>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
<?php } else if ( !empty($cb_category) && $theme_detail['display_header_text'] == 1 && $theme_detail['enable_header_text_category'] == 1 ) { ?>
<div class="container">
    <div class="row" id="text-header-wrapper">
        <div class="col-md-12">
            <div align="left">
                <div class="text-header-wrapper">
                    <span class="text-header">
                      <?php echo cb_build_header_text_by_category($cb_category, $settings_detail['cam_site']); ?>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
<?php } ?>

<div class="container">

    <?php if ( $settings_detail['directory_display_header_banner'] == 1 ) { ?>
    <div class="row" id="bs-top-wrapper">
        <div align="center">
            <a href="<?php echo $settings_detail['directory_header_banner_url']; ?>" target="_blank"><img class="aligncenter size-large" src="<?php echo $settings_detail['directory_header_banner_path']; ?>" /></a>
        </div>
    </div>
    <?php } else if ( $settings_detail['directory_display_header_banner'] == 2 ) { ?>
        <?php echo cb_clean_js($settings_detail['index_header_js']); ?>
    <?php } ?>

    <hr>
    <div class="row thumbs" id="post-data">
        <?php if ( $settings_detail['enable_tag_filtering'] == 1 ) { ?>
        <?php cb_build_main_index_table_tag_filtering($cb_start_from, $cb_page, $settings_detail); ?>
        <?php } else { ?>
        <?php cb_build_main_index_table($cb_start_from, $cb_page, $cb_category, $settings_detail); ?>
        <?php } ?>
    </div>
    <div class="ajax-load text-center" style="display:none">
       <p><img id="loading-animate" src="<?php echo $settings_detail['current_url'] . $settings_detail['sub_directory_folder'] . '/cb-builder/theme/' . $theme_detail['select_theme']; ?>/assets/images/loader.gif"></p>
    </div>
    <?php if ( $theme_detail['infinite_by_button'] == 1 ) { ?>
    <div class="row" id="load-more">
      <div class="col-lg-12" align="center">
	   <button class="btn load-button" onclick="load_thumbs();">Show More Models</button>
      </div>
    </div>
    <?php } ?>
    <hr>

    <script type="text/javascript">
    <?php if ( $theme_detail['infinite_by_button'] != 1 ) { ?>
    $(window).scroll(function() {
        if($(window).scrollTop() + $(window).height() >= ($(document).height() - 300)) {
            load_thumbs();
        }
    });
    <?php } ?>
    function load_thumbs(){
        var start_id = parseInt($(".start-id:last").attr("id")) + <?php echo $settings_detail['number_of_thumbs']; ?>;
        var page_id = parseInt($(".page-id:last").attr("id")) + 1;
        loadMoreData(start_id, page_id);
    }
    function loadMoreData(start_id, page_id){
        $.ajax({
            <?php if ( $settings_detail['enable_tag_filtering'] == 1 ) { ?>
            url: '/cb-builder/ajax/load_more_data_tags.php?start_id=' + start_id + '&page_id=' + page_id + '&category=<?php echo $cb_category; ?>&count=<?php echo $count; ?>&site=<?php echo $settings_detail['cam_site']; ?>&tags=<?php echo $settings_detail['tag_filter']; ?>&code=<?php echo $country_code; ?>&region=<?php echo $country_region; ?>&model_category=<?php echo $model_category; ?>',
            <?php } else { ?>
            url: '/cb-builder/ajax/load_more_data.php?start_id=' + start_id + '&page_id=' + page_id + '&category=<?php echo $cb_category; ?>&count=<?php echo $count; ?>&site=<?php echo $settings_detail['cam_site']; ?>&code=<?php echo $country_code; ?>&region=<?php echo $country_region; ?>&model_category=<?php echo $model_category; ?>',
            <?php } ?>
            type: "get",
                beforeSend: function(){
                    $('.ajax-load').show();
                }
            })
            .done(function(data){
                $('.ajax-load').hide();
                $("#post-data").append(data);
            })
            .fail(function(jqXHR, ajaxOptions, thrownError){
                $('.ajax-load').hide();
            });
        }
    </script>

    <?php if ( $theme_detail['display_footer_text'] == 1 && (empty($cb_category) || $theme_detail['enable_footer_text_category'] != 1) ) { ?>
    <div class="container">
        <div class="row" id="text-footer-wrapper">
            <div class="col-md-12">
                <div align="left">
                    <div class="text-footer-wrapper">
                        <span class="text-footer">
                            <?php echo $theme_detail['index_footer_text']; ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <hr>
    <?php } else if ( !empty($cb_category) && $theme_detail['display_footer_text'] == 1 && $theme_detail['enable_footer_text_category'] == 1 ) { ?>
    <div class="container">
        <div class="row" id="text-footer-wrapper">
            <div class="col-md-12">
                <div align="left">
                    <div class="text-footer-wrapper">
                        <span class="text-footer">
                            <?php echo cb_build_footer_text_by_category($cb_category, $settings_detail['cam_site']); ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <hr>
    <?php } ?>

    <?php if ( $settings_detail['directory_display_footer_banner'] == 1 ) { ?>
    <div class="row" id="b-top-wrapper">
        <div align="center">
            <a href="<?php echo $settings_detail['directory_footer_banner_url']; ?>" target="_blank"><img class="aligncenter size-large" src="<?php echo $settings_detail['directory_footer_banner_path']; ?>" /></a>
        </div>
    </div>
    <hr>
    <?php } else if ( $settings_detail['directory_display_footer_banner'] == 2 ) { ?>
        <?php echo cb_clean_js($settings_detail['index_footer_js']); ?>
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