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
 * @copyright 2016 Sitemap
 * @license See license agreement in license.txt
 * @version 2.00
 * @link http://www.roboscripts.net/
 * @file available since Release 1.00
 */

// Failsafe
if (!isset($_GET['id']) || $_GET['id'] != 1) {
	exit;
}

// Required file
require_once '../cb-builder/cb.init.php';
require_once 'cb.config.php';

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                      (1) Function to fetch new domain API                      //
//                                                                                //
//                              - @param string $url                              //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_hit_remote_file($url)
{
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_VERBOSE, 0);
	curl_setopt($ch, CURLOPT_FRESH_CONNECT, true);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($ch, CURLOPT_MAXREDIRS, 0);
	curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 3);
     	curl_setopt($ch, CURLOPT_TIMEOUT, 2);
	curl_setopt($ch, CURLOPT_URL, $url);
	$ret = curl_exec($ch);
	curl_close($ch);
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                (2) Build xml file                              //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

// Mysql connect
global $maindb;

// [0] -  Validate license
$setres = $maindb->Query("SELECT license FROM cb_users");
$row = $maindb->NextRow($setres);
$license_string = trim($row['license']);
if(empty($license_string)){
	exit;
}

// [1] -  Select mu settings
$mures = $maindb->Query("SELECT is_multi, use_id, cam_sites FROM mu_settings WHERE entry_id='1'");
$mu_detail = $maindb->NextRow($mures);
$is_multi = $mu_detail['is_multi'];
$cam_sites = $mu_detail['cam_sites'];
$cam_sites = explode(',' , $mu_detail['cam_sites']);
$ids = join("','", $cam_sites); 

// [2] -  Select script settings
$scrtres = $maindb->Query("SELECT * FROM cb_script_settings WHERE entry_id='1'");
$script_detail = $maindb->NextRow($scrtres);
$display_auto_urls = $script_detail['display_auto_urls'];
$site_url = $script_detail['current_url'];
$ping_time = $script_detail['ping_time'];
$sub_directory_folder = $script_detail['sub_directory_folder'];
$clean_database = $script_detail['clean_database'];
$create_backup_files = $script_detail['create_backup_files'];
$check_frequency = $script_detail['check_frequency'];
$priority = $script_detail['priority'];
$max_records = $script_detail['max_records'];
$ping_google = $script_detail['ping_google'];
$ping_frequency = $script_detail['ping_frequency'];
$cam_site = $script_detail['cam_site'];

// Set variables
$time = time();
$ping_calcul = $ping_frequency * 3600;
$time_difference = $time - $ping_calcul;
?>
<?php
// [3] -  Select url details
if ($is_multi == 1){
	$counter = $maindb->Query("SELECT COUNT(*) AS id FROM cb_aggregator_content WHERE cam_site IN ('$ids')");
}
else {
	$counter = $maindb->Query("SELECT COUNT(*) AS id FROM cb_aggregator_content WHERE cam_site='$cam_site'");
}
$num = $maindb->NextRow($counter);
$total_count = $num['id'];

if ($clean_database == '1' && $create_backup_files == '1') {
	$directory_backup = dirname(dirname(__FILE__)) . '/cb-builder/data/backup/';
	$backup_file_count = (count(scandir($directory_backup)) - 2);
}

$total_count = $total_count + $backup_file_count;
$total_sitemaps = ($total_count) ? ceil($total_count / $max_records) : 1;
header("Content-Type: application/xml; charset=utf-8");
echo '<?xml version="1.0" encoding="UTF-8"?>';
echo '<?xml-stylesheet type="text/xsl" href="' . $site_url . $sub_directory_folder . '/sitemap/css/xml-stylesheet.xsl"?>';
echo '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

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

for($i = 1; $i <= $total_sitemaps; $i++) {
$url = 'sitemap.xml?page=' . $i;
?>
<sitemap>
<loc><?php echo $site_url . $sub_directory_folder; ?>/<?php echo rawurlencode($url); ?></loc>
</sitemap>
<?php } ?>
</sitemapindex>
<?php

// Set cache
if ( ENABLE_CACHE ) {
	$cache_page = ob_get_contents();
	file_put_contents($cache_file, $cache_page);
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                (3) Ping Google                                 //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

if ($ping_google && is_numeric($ping_time) && $ping_time < $time_difference) {
	$url_google = 'http://www.google.com/webmasters/tools/ping?sitemap=' . $site_url . $sub_directory_folder . '/sitemap_index.xml';
	cb_hit_remote_file($url_google);
	$url_bing = 'http://www.bing.com/ping?sitemap=' . $site_url . $sub_directory_folder . '/sitemap_index.xml';
	cb_hit_remote_file($url_bing);
	$maindb->Update("UPDATE cb_script_settings SET ping_time='$time' WHERE entry_id='1'");
}

$maindb->Disconnect();
exit;

?>