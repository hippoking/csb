<?php

ini_set('memory_limit', '256M');

// Set display errors
error_reporting(0);

/**
 * LICENSE: By using the software, you agree to be bound by the terms of this license.
 * You must have purchase it from roboscripts.net to use the software.
 * The copyright holder retains all intellectual property rights to the software.
 * You are granted the right to install the software on one website.
 * You may not re-distribute (either freely, or for any kind of compensation) the software, 
 * in whole or in part, to any 3rd party. You expressly acknowledge and agree that use of
 * the software is at your sole risk. No warrantly is provided, either express or implied.
 *
 * @copyright 2016 Sitemap Software
 * @license See license agreement in license.txt
 * @version 2.00
 * @link http://www.roboscripts.net/
 * @file available since Release 1.00
 */

// Set param
$query = rawurldecode($_SERVER['REQUEST_URI']);
foreach (explode('&', $query) as $chunk) {
	$param = explode("=", $chunk);
}

// Failsafe
$current_page = urldecode($param[1]);
if (!is_numeric($current_page) || $current_page < 1) {
	exit;
}

// Required file
require_once '../cb-builder/cb.init.php';
require_once 'cb.config.php';
require dirname(__FILE__) . '/includes/content_functions.php';
require dirname(__FILE__) . '/auto-content/chaturbate/cb.content.php';
require dirname(__FILE__) . '/auto-content/bongacams/cb.content.php';
require dirname(__FILE__) . '/auto-content/livejasmin/cb.content.php';
require dirname(__FILE__) . '/auto-content/imlive/cb.content.php';
require dirname(__FILE__) . '/auto-content/streamate/cb.content.php';
require dirname(__FILE__) . '/auto-content/xlovecam/cb.content.php';
require dirname(__FILE__) . '/auto-content/camsoda/cb.content.php';
require dirname(__FILE__) . '/auto-content/stripchat/cb.content.php';

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                (1) Build xml file                              //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

// Mysql connect
global $maindb;

// [1] -  Select mu settings
$mures = $maindb->Query("SELECT is_multi, use_id, cam_sites FROM mu_settings WHERE entry_id='1'");
$mu_detail = $maindb->NextRow($mures);
$is_multi = $mu_detail['is_multi'];
$use_id = $mu_detail['use_id'];
$cam_sites = $mu_detail['cam_sites'];
$cam_sites = explode(',' , $mu_detail['cam_sites']);
$ids = join("','", $cam_sites);  

// [2] -  Select script settings
$scrtres = $maindb->Query("SELECT * FROM cb_script_settings WHERE entry_id='1'");
$script_detail = $maindb->NextRow($scrtres);
$display_auto_urls = $script_detail['display_auto_urls'];
$site_url = $script_detail['current_url'];
$gallery_folder = $script_detail['gallery_folder'];
$enable_sub_directory = $script_detail['enable_sub_directory'];
$sub_directory_folder = $script_detail['sub_directory_folder'];
$clean_database = $script_detail['clean_database'];
$create_backup_files = $script_detail['create_backup_files'];
$check_frequency = $script_detail['check_frequency'];
$priority = $script_detail['priority'];
$max_records = $script_detail['max_records'];
$ping_google = $script_detail['ping_google'];
$ping_frequency = $script_detail['ping_frequency'];
$cam_site = $script_detail['cam_site'];
$auto_title_size = $script_detail['auto_title_size'];

// Set variables
$max = $max_records;
if ($current_page == 1) {
	$start = 0;
}
else {
	$start = ($current_page * $max) - $max;
}

// [3] -  Count Galleries
$counter = $maindb->Query("SELECT COUNT(*) AS id FROM cb_galleries");
$num = $maindb->NextRow($counter);
$total_count = $num['id'];

// [4] -  Count Models
if ($is_multi == 1){
	$counter_models = $maindb->Query("SELECT COUNT(*) AS ids FROM cb_aggregator_content WHERE cam_site IN ('$ids')");
}
else {
	$counter_models = $maindb->Query("SELECT COUNT(*) AS ids FROM cb_aggregator_content WHERE cam_site='$cam_site'");
}
$num_models = $maindb->NextRow($counter_models);
$total_count_models = $num_models['ids'];

// Set total count from DB
$total_sitemaps = ($total_count_models) ? ceil($total_count_models / $max_records) : 1;

?>
<?php

// [5] -  Select url details
if ($is_multi == 1){

	$qry = "SELECT  * FROM cb_aggregator_content WHERE model_status='1' AND cam_site IN ('$ids') ORDER BY model_last_checked ASC LIMIT $start, $max";
}
else {
	$qry = "SELECT  * FROM cb_aggregator_content WHERE model_status='1' AND cam_site='$cam_site' ORDER BY model_last_checked ASC LIMIT $start, $max";
}
$result = $maindb->Query($qry);
$db_count = $maindb->NumRows($result);

header("Content-Type: application/xml; charset=utf-8");
echo '<?xml version="1.0" encoding="UTF-8"?>';
echo '<?xml-stylesheet type="text/xsl" href="' . $site_url . $sub_directory_folder . '/sitemap/css/xml-stylesheet.xsl"?>';
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9 http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">'."\n";

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   (1) Set cache                                //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

// Set cache
if ( ENABLE_CACHE ){

	error_reporting(0);

	// Set cache
	if (!empty($_SERVER['REQUEST_URI'])){
		$query = '?' . $_SERVER['REQUEST_URI'];
	}
	else {
		$query = '';
	}

	$encoded_name = base64_encode($query);
	$file_name = md5($encoded_name);
	$cache_file = dirname(__FILE__) . '/cache/' . $file_name . '.cache';
	$cache_time = CACHE_TIME;
	if(file_exists($cache_file) && time() - $cache_time <= filemtime($cache_file)){
		$c = @file_get_contents($cache_file);
		echo $c;
  		exit;
	} 
	else {
		unlink($cache_file);
	}

	ob_start();
}

if ($result && $db_count > 0) {

	if ($current_page == 1) {
		if ($enable_sub_directory == 1) {$suffix = '/';} else {$suffix = '';}
		echo '<url>'."\n";
		echo '<loc>' . $site_url . $sub_directory_folder . $suffix . '</loc>'."\n";
		echo '<changefreq>daily</changefreq>'."\n";
		echo '<priority>1.00</priority>'."\n";
		echo '</url>'."\n";
	}

	while($model_detail = $maindb->NextRow($result)) {

		$site_name = null;
		$script_detail['cam_site'] = null;
		$insert = null;

		if ($is_multi == 1){

			if ($use_id == 1){

				$site_name = $model_detail['cam_site'] . '/';

			}
			else {
				// Set cam site
				switch($model_detail['cam_site']){

				case '1':
					$site_name = 'chaturbate/';
					break;

				case '2':
					$site_name = 'bongacams/';
					break;

				case '3':
					$site_name = 'livejasmin/';
					break;

				case '10':
					$site_name = 'cameraboys/';
					break;

				case '11':
					$site_name = 'mytrannycams/';
					break;

				case '12':
					$site_name = 'maturescam/';
					break;

				case '13':
					$site_name = 'livesexasian/';
					break;

				case '4':
					$site_name = 'imlive/';
					break;

				case '5':
					$site_name = 'streamate/';
					break;

				case '8':
					$site_name = 'streamen/';
					break;

				case '9':
					$site_name = 'tsmate/';
					break;

				case '7':
					$site_name = 'xlovecam/';
					break;

				case '14':
					$site_name = 'camsoda/';
					break;

				case '15':
					$site_name = 'stripchat/';
					break;
				}
			}	
		}
		else {
			$site_name = '';
		}


		if ($total_count > 0) {

			// SELECT FROM GALLERIES
			$galres = $maindb->Query("SELECT * FROM cb_galleries WHERE model_name='$model_detail[model_name]'");
		}

		// IF NOT FOUND IN GALLERIES
		if (!$galres || !$maindb->NumRows($galres)) {

			if ($display_auto_urls == 1) {

				if (empty($model_detail['spinned_url'])) {

					// Set cam site
					switch($model_detail['cam_site']){

					case '1':
						$script_detail['cam_site'] = $model_detail['cam_site'];
						$auto_title = cb_create_title_map_cb($model_detail['model_name'], $maindb, $auto_title_size, $model_detail, $script_detail);
						break;

					case '2':
						$script_detail['cam_site'] = $model_detail['cam_site'];
						$auto_title = cb_create_title_map_bc($model_detail['model_name'], $maindb, $auto_title_size, $model_detail, $script_detail);
						break;

					case '3':
					case '10':
					case '11':
					case '12':
					case '13':
						$script_detail['cam_site'] = $model_detail['cam_site'];
						$auto_title = cb_create_title_map_lj($model_detail['model_name'], $maindb, $auto_title_size, $model_detail, $script_detail);
						break;

					case '4':
						$script_detail['cam_site'] = $model_detail['cam_site'];
						$auto_title = cb_create_title_map_il($model_detail['model_name'], $maindb, $auto_title_size, $model_detail, $script_detail);
						break;

					case '5':
					case '8':
					case '9':
						$script_detail['cam_site'] = $model_detail['cam_site'];
						$auto_title = cb_create_title_map_sm($model_detail['model_name'], $maindb, $auto_title_size, $model_detail, $script_detail);
						break;

					case '7':
						$script_detail['cam_site'] = $model_detail['cam_site'];
						$auto_title = cb_create_title_map_xc($model_detail['model_name'], $maindb, $auto_title_size, $model_detail, $script_detail);
						break;

					case '14':
						$script_detail['cam_site'] = $model_detail['cam_site'];
						$auto_title = cb_create_title_map_cs($model_detail['model_name'], $maindb, $auto_title_size, $model_detail, $script_detail);
						break;

					case '15':
						$script_detail['cam_site'] = $model_detail['cam_site'];
						$auto_title = cb_create_title_map_sc($model_detail['model_name'], $maindb, $auto_title_size, $model_detail, $script_detail);
						break;
					}

					$model_url = $auto_title['model_url'];
				}
				else {
					$model_url = $model_detail['spinned_url'];
				}
			}
			else {

				// SELECT A GALLERY TITLE & URL
				$nameres = $maindb->Query("SELECT entry_id, blog_names, blog_titles FROM cb_content_blog_names WHERE used_time='0' AND text_orientation='$model_detail[model_orientation]' LIMIT 1");
									
				if ($nameres && $maindb->NumRows($nameres) > 0) {

					$name_detail = $maindb->NextRow($nameres);
					if(strpos($name_detail['blog_names'], ':NAME:')!==false){
						$name_detail['blog_names'] = str_replace(':NAME:', "" . str_replace('_', '-', strtolower($items->username)), $name_detail['blog_names']);
					}

					if(strpos($name_detail['blog_titles'], ':NAME:')!==false){
						$name_detail['blog_titles'] = str_replace(':NAME:', "" . ucfirst($items->username), $name_detail['blog_titles']);
					}

					// UPDATE QUERY
					$insert = $maindb->Update("INSERT INTO cb_galleries (model_id, model_name, model_thumbnail, model_img_path, gallery_name, gallery_title, gallery_click_link, model_status, model_bio_chat_room_url, model_bio_chat_room_url_revshare, cam_site) VALUES ('$model_detail[entry_id]', '$model_detail[model_name]', '$model_detail[model_thumbnail]', '$model_detail[model_img_path]', '$name_detail[blog_names]', '$name_detail[blog_titles]', '$model_detail[model_room_url]', '1', '$model_detail[model_bio_chat_room_url]', '$model_detail[model_bio_chat_room_url_revshare]', '$model_detail[cam_site]')");

					if ($insert) {

						$maindb->Update("UPDATE cb_content_blog_names SET used_time='1' WHERE entry_id='$name_detail[entry_id]'");

						$model_url = $name_detail['blog_names'];
					}
					else {
						$model_url = $model_detail['model_name'];
					}
				}
				else {
					$model_url = $model_detail['model_name'];
				}
			}
		}
		else {
			$name_detail = $maindb->NextRow($galres);
			if(!empty($name_detail['gallery_name'])){
				$model_url = $name_detail['gallery_name'];
			}
			else {
				$model_url = $model_detail['model_name'];
			}
		}

		if (empty($model_url)){
			$model_url = $model_detail['model_name'];
		}

?>
<url>
<loc><?php echo $site_url . $sub_directory_folder . $gallery_folder . $site_name; ?><?php echo rawurlencode($model_url); ?>/</loc>
<lastmod><?php echo date ('c', $model_detail['model_last_checked']); ?></lastmod>
<changefreq><?php echo $check_frequency; ?></changefreq>
<priority><?php echo $priority; ?></priority>
</url>
<?php 
	} 
} 

$maindb->Disconnect(); 

if ($db_count < $max && $clean_database == '1' && $create_backup_files == '1') {

	if ($current_page == $total_sitemaps){
		$start_in_file =  2;
	}
	else if ($current_page == ($total_sitemaps + 1)){
		$start_in_file = $max - (($total_sitemaps * $max) - $total_count_models) + 1;
	}
	else {
		$start_in_file = ((($current_page - $total_sitemaps) * $max) - $max) + ($max - (($total_sitemaps * $max) - $total_count_models) + 1);
	}

	$directory_backup = dirname(dirname(__FILE__)) . '/cb-builder/data/backup/';
	$backup_file_count = (count(scandir($directory_backup)) - 2);
	$data = scandir($directory_backup);
	$output = array_slice($data, $start_in_file, ($max - $db_count));
	foreach($output as $items){
		$file_model_name = base64_decode(str_replace('.info', '', $items));

		if (empty($site_name)){
			$site_name = 'chaturbate/';
		}

		
?>
<url>
<loc><?php echo $site_url . $sub_directory_folder . $gallery_folder . $site_name; ?><?php echo rawurlencode($file_model_name); ?>/</loc>
<changefreq><?php echo $check_frequency; ?></changefreq>
<priority><?php echo $priority; ?></priority>
</url>
<?php }} ?>
</urlset>
<?php

// Set cache
if ( ENABLE_CACHE ) {
	$cache_page = ob_get_contents();
	file_put_contents($cache_file, $cache_page);
}
?>
<?php exit; ?>