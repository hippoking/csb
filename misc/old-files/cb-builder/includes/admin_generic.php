<?php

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
 * @copyright 2016 Cam Site Builder Software
 * @license See license agreement in license.txt
 * @version 2.10
 * @link http://www.roboscripts.net/
 * @file available since Release 1.00
 */

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function clean_inputs($str) 
{
	$str = strip_tags($str);
	$str = htmlspecialchars($str, ENT_QUOTES);
	return ($str);
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function sanitize_soft($data)
{
	global $maindb;
	$data = trim($data);
	if (get_magic_quotes_gpc()) {
		$data = stripslashes($data);
	}
	return $data;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function sanitize($data)
{
	global $maindb;
	$data = trim($data);
	if (get_magic_quotes_gpc()) {
		$data = stripslashes($data);
	}
	$data = mysqli_real_escape_string($maindb, $data);
	return $data;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function sanitize_arrays($string, $allowed_tags = NULL)
{
	if (is_array($string)){
		foreach ($string as $k => $v){
			$string[$k] = sanitize_arrays($v, $allowed_tags);
		}
		return $string;
	}
	return htmlentities(strip_tags($string, $allowed_tags), ENT_QUOTES);
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_get_site_current_url()
{
	global $maindb;
	$usrdetailres = mysqli_query($maindb, "SELECT * FROM cb_script_settings WHERE entry_id='1'");
	$usr_det = mysqli_fetch_array($usrdetailres);
	$current_url = $usr_det['current_url'];
	$sub_directory_folder = $usr_det['sub_directory_folder'];
	$site_url = $current_url . $sub_directory_folder . '/';
	return $site_url;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_get_user_name()
{
	global $maindb;
	$usrdetailres = mysqli_query($maindb, "SELECT user_name FROM cb_users WHERE entry_id='1'");
	$usr_det = mysqli_fetch_array($usrdetailres);
	$user_name = $usr_det['user_name'];
	return $user_name;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_get_version()
{
	global $maindb;
	$usrdetailres = mysqli_query($maindb, "SELECT version FROM cb_users WHERE entry_id='1'");
	$usr_det = mysqli_fetch_assoc($usrdetailres);
	$version = $usr_det['version'];
	return $version;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_do_update_version($version)
{
	global $maindb;
	$usrdetailres = mysqli_query($maindb, "UPDATE cb_users SET version = '$version' WHERE entry_id='1'");
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function get_license_detail()
{
	global $maindb;
	$setres = mysqli_query($maindb, "SELECT license FROM cb_users");
	$row = mysqli_fetch_assoc($setres);
	$license = $row['license'];
	return $license;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function get_twitter_details($id)
{
	global $maindb;
	$usrdetailres = mysqli_query($maindb, "SELECT * FROM cb_twitter_settings WHERE entry_id='$id'");
	$usr_det = mysqli_fetch_array($usrdetailres);
	return $usr_det;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function get_auto_twitting_detail($id)
{
	global $maindb;
	$usrdetailres = mysqli_query($maindb, "SELECT * FROM cb_auto_twitting WHERE entry_id='1'");
	$usr_det = mysqli_fetch_array($usrdetailres);
	return $usr_det;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_license_check()
{
	global $maindb;
	$usrdetailres = mysqli_query($maindb, "SELECT * FROM cb_users WHERE entry_id='1'");
	$usr_det = mysqli_fetch_array($usrdetailres);
	if ( empty($usr_det['license']) ){
		return false;
	}

	return true;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_get_theme_detail()
{
	global $maindb;
	$usrdetailres = mysqli_query($maindb, "SELECT * FROM cb_theme WHERE entry_id='1'");
	$usr_det = mysqli_fetch_array($usrdetailres);
	return $usr_det;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_get_cam_site($maindb)
{
	$setres = mysqli_query($maindb, "SELECT affiliate_url, cam_site, use_https FROM cb_script_settings WHERE entry_id='1'");
	$result = mysqli_fetch_assoc($setres);

	if ($result['cam_site'] == '0' || empty($result['affiliate_url'])){
		return false;
	}

	if (is_numeric($result['cam_site'])){
		return array('cam_site' => $result['cam_site'], 'affiliate_url' => $result['affiliate_url'], 'use_https' => $result['use_https']);
	}

	return false;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_get_online_path_site($id)
{
	switch($id){

	// Chaturbate
	case '1':
		$folder = "chaturbate";
		break;

	// Bongacams
	case '2':
		$folder = "bongacams";
		break;

	// LiveJasmin
	case '3':
	case '10':
	case '11':
	case '12':
	case '13':
		$folder = "livejasmin";
		break;

	// Streamate
	case '5':
		$folder = "streamate";
		break;

	// Streamen
	case '8':
		$folder = "streamen";
		break;

	// TSmate
	case '9':
		$folder = "tsmate";
		break;

	// Xlovecam
	case '7':
		$folder = "xlovecam";
		break;

	// Camsoda
	case '14':
		$folder = "camsoda";
		break;

	// Stripchat
	case '15':
		$folder = "stripchat";
		break;
	}

	return trim($folder);
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_set_online_path($maindb)
{
	// Get cam site
	$data = cb_get_cam_site($maindb);
	$cam_site = $data['cam_site'];

	// Validate
	if(!is_numeric($cam_site)){
		return false;
	}

	$folder = cb_get_online_path_site($cam_site);

	// Validate
	if(empty($folder)){
		return false;
	}

	// Set online path
	$online_path = dirname(dirname(__FILE__)) . '/online/' . $folder . '/cb.online.php';

	return array('online_path' => $online_path, 'cam_site' => $cam_site);
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_cam_site_check()
{
	global $maindb;
	$usrdetailres = mysqli_query($maindb, "SELECT * FROM cb_script_settings WHERE entry_id='1'");
	$usr_det = mysqli_fetch_array($usrdetailres);
	if ($usr_det['cam_site'] == '0'){
		return false;
	}

	if (is_numeric($usr_det['cam_site'])){
		return $usr_det['cam_site'];
	}

	return false;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_get_main_domain()
{
	global $maindb;
	$usrdetailres = mysqli_query($maindb, "SELECT main_domain FROM cb_script_settings WHERE entry_id='1'");
	$usr_det = mysqli_fetch_array($usrdetailres);
	return $usr_det['main_domain'];
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function get_settings_detail()
{
	global $maindb;
	$usrdetailres = mysqli_query($maindb, "SELECT * FROM cb_template_settings WHERE entry_id='1'");
	$usr_det_1 = mysqli_fetch_array($usrdetailres);
	$usrdetailres = mysqli_query($maindb, "SELECT * FROM cb_script_settings WHERE entry_id='1'");
	$usr_det_2 = mysqli_fetch_array($usrdetailres);
	$usr_det = array_merge($usr_det_1, $usr_det_2);
	return $usr_det;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function get_script_details()
{
	global $maindb;
	$result = mysqli_query($maindb, "SELECT * FROM cb_script_settings WHERE entry_id='1'");
	$usr_det = mysqli_fetch_array($result);
	return $usr_det;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function get_shortcodes_details()
{
	global $maindb;
	$result = mysqli_query($maindb, "SELECT * FROM cb_shortcodes WHERE entry_id='1'");
	$usr_det = mysqli_fetch_array($result);
	return $usr_det;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function get_all_shortcodes_details()
{
	global $maindb;

	// Select all
	$usrdetailres = mysqli_query($maindb, "SELECT * FROM cb_shortcodes WHERE entry_id='1'");
	$usr_det_1 = mysqli_fetch_array($usrdetailres);

	// Select all
	$usrdetailres = mysqli_query($maindb, "SELECT * FROM cb_script_settings WHERE entry_id='1'");
	$usr_det_2 = mysqli_fetch_array($usrdetailres);

	// Merge
	$usr_det_3 = array_merge($usr_det_1, $usr_det_2);

	// Select all
	$usrdetailres = mysqli_query($maindb, "SELECT * FROM cb_template_settings WHERE entry_id='1'");
	$usr_det_4 = mysqli_fetch_array($usrdetailres);

	// Merge
	$usr_det = array_merge($usr_det_3, $usr_det_4);

	return $usr_det;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_get_php_path() 
{
  	$paths = explode(PATH_SEPARATOR, getenv('PATH'));
  	foreach ($paths as $path) {
    		if (strstr($path, 'php.exe') && isset($_SERVER["WINDIR"]) && file_exists($path) && is_file($path)) {
        		return $path;
    		}
    		else {
        		$php_executable = $path . DIRECTORY_SEPARATOR . "php" . (isset($_SERVER["WINDIR"]) ? ".exe" : "");
        		if (file_exists($php_executable) && is_file($php_executable)) {
           			return $php_executable;
        		}
    		}
  	}

  	return false;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function get_limit_details()
{
	global $maindb;
	$settings_detail = array();
	$setres = mysqli_query($maindb, "SELECT * FROM cb_category_targeting");
	while ($row = mysqli_fetch_array($setres)) {
		$settings_detail[] = $row['targeting_category'];
	}
	return $settings_detail;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function get_limit_details_t()
{
	global $maindb;
	$settings_detail = array();
	$setres = mysqli_query($maindb, "SELECT * FROM cb_display_targeting");
	while ($row = mysqli_fetch_array($setres)) {
		$settings_detail[] = $row['targeting_category'];
	}
	return $settings_detail;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function get_spinner_api_detail()
{
	global $maindb;
	$usrdetailres = mysqli_query($maindb, "SELECT * FROM cb_chimp_rewritter WHERE entry_id='1'");
	$usr_det_1 = mysqli_fetch_array($usrdetailres);
	$usrdetailres = mysqli_query($maindb, "SELECT * FROM cb_template_settings WHERE entry_id='1'");
	$usr_det_2 = mysqli_fetch_array($usrdetailres);
	$usr_det = array_merge($usr_det_1, $usr_det_2);
	return $usr_det;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function get_auto_tag_details()
{
	global $maindb;
	$tag_list = array();
	$setres = mysqli_query($maindb, "SELECT * FROM cb_tags");
	while ($row = mysqli_fetch_array($setres)) {
		$tag_list[] = $row['auto_tags'];
	}

	$i = 0;
	$num_items = count($tag_list);
	foreach($tag_list as $tags){
  		if(++$i === $num_items) {
 			$model_tag_list .= $tags . '';
  		}
		else {
 			$model_tag_list .= $tags . ',';
  		}
	}

	return $model_tag_list;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function get_title_prefix_details()
{
	global $maindb;
	$tag_list = array();
	$setres = mysqli_query($maindb, "SELECT * FROM cb_title_prefix");
	while ($row = mysqli_fetch_array($setres)) {
		$tag_list[] = $row['title_prefix'];
	}

	$i = 0;
	$num_items = count($tag_list);
	foreach($tag_list as $tags){
  		if(++$i === $num_items) {
 			$model_tag_list .= $tags . '';
  		}
		else {
 			$model_tag_list .= $tags . "\n";
  		}
	}

	return $model_tag_list;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function enable_models($id)
{
	global $maindb;
	$usrres = mysqli_query($maindb, "SELECT model_name FROM cb_rejected_models WHERE entry_id='$id'");
	$usr_detail = mysqli_fetch_assoc($usrres);
	$model_name = $usr_detail['model_name'];

	mysqli_query($maindb, "UPDATE cb_aggregator_content SET model_status='1' WHERE model_name='$model_name'");
	mysqli_query($maindb, "UPDATE cb_galleries SET model_status='1' WHERE model_name='$model_name'");
	mysqli_query($maindb, "UPDATE cb_online_models SET model_status='1' WHERE model_name='$model_name'");
	mysqli_query($maindb, "DELETE FROM cb_rejected_models WHERE entry_id='$id'");

	return true;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function get_twitter_account_dropdown($selected)
{
	global $maindb;
	echo "<option value=''>- Select Account -</option>";
	$usrres = mysqli_query($maindb, "SELECT * FROM cb_twitter_settings ORDER BY account_name ASC");
	while ($channel_detail = mysqli_fetch_array($usrres)) {
		$selected_html = '';
		if (is_numeric($selected) && $selected == $channel_detail['entry_id']) {
			$selected_html = 'selected="selected"';
		}

		echo '<option ' . $selected_html . ' value="' . $channel_detail['entry_id'] . '">' . ucwords($channel_detail['account_name']) . '</option>';
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function check_db_cleaner_status($id)
{
	global $maindb;
	if (empty($id) or !is_numeric($id)) {
		return false;
	}

	$usrres = mysqli_query($maindb, "SELECT * FROM cb_script_settings WHERE entry_id='$id'");
	$status_detail = mysqli_fetch_array($usrres);

	if ($status_detail['clean_database'] !== '1') {
		return false;
	}

	if ($status_detail['db_cleaner_enable_time'] == '0') {
		return false;
	}

	if(time() - $status_detail['db_cleaner_enable_time'] <= $status_detail['delete_delay']){
		return false;
	}

	return true;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function check_aggregator_status($id)
{
	global $maindb;

	if (empty($id) or !is_numeric($id)) {
		return false;
	}

	$usrres = mysqli_query($maindb, "SELECT * FROM cb_process_status WHERE entry_id='$id'");
	$status_detail = mysqli_fetch_array($usrres);

	if ($status_detail['aggregator_is_running'] == '1') {
		return true;
	}

	return false;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function start_aggregator($status, $id)
{
	if ($status == "" || !is_numeric($status) || $status !== '1') {
		return false;
	}
	if (empty($id) or !is_numeric($id)) {
		return false;
	}

	global $maindb;

	$current_time = time();
       $result = mysqli_query($maindb, "UPDATE cb_process_status SET aggregator_is_running='1', aggregator_last_time='$current_time' WHERE entry_id='$id'");
	if ($result) {
		return true;
	}
	return false;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function stop_aggregator($status, $id)
{
	if ($status == "" || !is_numeric($status) || $status !== '1') {
		return false;
	}
	if (empty($id) or !is_numeric($id)) {
		return false;
	}

	global $maindb;

	$current_time = time();
       $result = mysqli_query($maindb, "UPDATE cb_process_status SET aggregator_is_running='0', aggregator_last_time='$current_time' WHERE entry_id='$id'");
	if ($result) {
		return true;
	}
	return false;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function check_content_creator_status($id)
{
	global $maindb;

	if (empty($id) or !is_numeric($id)) {
		return false;
	}

	$usrres = mysqli_query($maindb, "SELECT * FROM cb_process_status WHERE entry_id='$id'");
	$status_detail = mysqli_fetch_array($usrres);

	if ($status_detail['content_creator_is_running'] !== '1') {
		return false;
	}

	return true;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function start_content_creator($status, $id)
{
	if ($status == "" || !is_numeric($status) || $status !== '1') {
		return false;
	}
	if (empty($id) or !is_numeric($id)) {
		return false;
	}

	global $maindb;

	$current_time = time();
       $result = mysqli_query($maindb, "UPDATE cb_process_status SET content_creator_is_running='1', content_creator_last_time='$current_time' WHERE entry_id='$id'");
	if ($result) {
		return true;
	}
	return false;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function stop_content_creator($status, $id)
{
	if ($status == "" || !is_numeric($status) || $status !== '1') {
		return false;
	}
	if (empty($id) or !is_numeric($id)) {
		return false;
	}

	global $maindb;

	$current_time = time();
       $result = mysqli_query($maindb, "UPDATE cb_process_status SET content_creator_is_running='0', content_creator_last_time='$current_time' WHERE entry_id='$id'");
	if ($result) {
		return true;
	}
	return false;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function check_blog_poster_status($id)
{
	global $maindb;

	if (empty($id) or !is_numeric($id)) {
		return false;
	}

	$usrres = mysqli_query($maindb, "SELECT * FROM cb_process_status WHERE entry_id='$id'");
	$status_detail = mysqli_fetch_array($usrres);

	if ($status_detail['blog_poster_is_running'] !== '1') {
		return false;
	}

	return true;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function start_blog_poster($status, $id)
{
	if ($status == "" || !is_numeric($status) || $status !== '1') {
		return false;
	}
	if (empty($id) or !is_numeric($id)) {
		return false;
	}

	global $maindb;

	$current_time = time();
       $result = mysqli_query($maindb, "UPDATE cb_process_status SET blog_poster_is_running='1', blog_poster_last_time='$current_time' WHERE entry_id='$id'");
	if ($result) {
		return true;
	}
	return false;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function stop_blog_poster($status, $id)
{
	if ($status == "" || !is_numeric($status) || $status !== '1') {
		return false;
	}
	if (empty($id) or !is_numeric($id)) {
		return false;
	}

	global $maindb;

	$current_time = time();
       $result = mysqli_query($maindb, "UPDATE cb_process_status SET blog_poster_is_running='0', blog_poster_last_time='$current_time' WHERE entry_id='$id'");
	if ($result) {
		return true;
	}
	return false;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function check_twitter_poster_status($id)
{
	global $maindb;

	if (empty($id) or !is_numeric($id)) {
		return false;
	}

	$usrres = mysqli_query($maindb, "SELECT * FROM cb_process_status WHERE entry_id='$id'");
	$status_detail = mysqli_fetch_array($usrres);

	if ($status_detail['twitter_poster_is_running'] !== '1') {
		return false;
	}

	return true;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function start_twitter_poster($status, $id)
{
	if ($status == "" || !is_numeric($status) || $status !== '1') {
		return false;
	}
	if (empty($id) or !is_numeric($id)) {
		return false;
	}

	global $maindb;

	$current_time = time();
       $result = mysqli_query($maindb, "UPDATE cb_process_status SET twitter_poster_is_running='1', twitter_poster_last_time='$current_time' WHERE entry_id='$id'");
	if ($result) {
		return true;
	}
	return false;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function stop_twitter_poster($status, $id)
{
	if ($status == "" || !is_numeric($status) || $status !== '1') {
		return false;
	}
	if (empty($id) or !is_numeric($id)) {
		return false;
	}

	global $maindb;

	$current_time = time();
       $result = mysqli_query($maindb, "UPDATE cb_process_status SET twitter_poster_is_running='0', twitter_poster_last_time='$current_time' WHERE entry_id='$id'");
	if ($result) {
		return true;
	}
	return false;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_set_php_path() 
{
	$get_php_path = cb_get_php_path();
	if (isset($get_php_path) && !empty($get_php_path)) {
		return $get_php_path;
	}
	else {
		return '/usr/local/bin/php';
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_get_cron_size($type)
{
	switch($type){
	
	case 'cron':
		$cron_file = dirname(dirname(__FILE__)) . '/logs/cron.log';
		break;

	case 'message':
		$cron_file = dirname(dirname(__FILE__)) . '/logs/message.log';
		break;

	case 'error':
		$cron_file = dirname(dirname(__FILE__)) . '/logs/error.log';
		break;
	}


	if (file_exists($cron_file)) {
		$cron_log_size = number_format((filesize($cron_file) / 1000), 2);
		echo $cron_log_size;
	} 
	else {
		echo "0";
	} 
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function build_cron_logs_table($data)
{
	if(isset($data['cron'])){
		$cron_file = dirname(dirname(__FILE__)) . '/logs/cron.log';
	}
	else if(isset($data['message'])){
		$cron_file = dirname(dirname(__FILE__)) . '/logs/message.log';
	}
	else if(isset($data['error'])){
		$cron_file = dirname(dirname(__FILE__)) . '/logs/error.log';
	}

	$cron_log = file_get_contents($cron_file);

	foreach(explode("\n", $cron_log) as $cron_lines){

		$txt_lines = explode('\n', $cron_lines);
		foreach($txt_lines as $each_lines){

			$new_lines = explode('\n', $each_lines);
			for ($x = 0; $x < count($new_lines); $x++) {

				$items = $new_lines[$x];
				$items = explode("|", $items);
				$time = $items[0];

				if (!empty($time) && isset($data['cron'])){

					$exec_time = $items[1];
					$message = $items[2];
					$script = $items[3];

					echo '<tr>
                          			<td class="cron-logs"><div class="text-cron-logs">' . $time . '</div></td>
                          			<td class="cron-logs"><div class="text-cron-logs">' . $exec_time . '</div></td>
                          			<td class="cron-logs"><div class="text-cron-logs">' . $message . '</div></td>
                          			<td class="cron-logs"><div class="text-cron-logs">' . $script . '</div></td>';
					echo '</tr>	';
				}
				else if (!empty($time) && (isset($data['message']) || isset($data['error']))){

					$message = $items[1];
					$script = $items[2];

					echo '<tr>
                          			<td class="cron-logs"><div class="text-cron-logs">' . $time . '</div></td>
                          			<td class="cron-logs"><div class="text-cron-logs">' . $message . '</div></td>
                          			<td class="cron-logs"><div class="text-cron-logs">' . $script . '</div></td>';
					echo '</tr>	';
				}
			}
		}
	}

	echo '</tbody>
                     </table>';
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_quick_xml_count($string)
{
	$online_file = WPBD_PATH . '/data/online.xml';

	if (file_exists($online_file) && @filesize($online_file) > 1000) {

		$result = file_get_contents($online_file);
		$total_count = substr_count($result, $string);
	}

	return $total_count;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function get_dashboard_report()
{
	global $maindb;

	$data = cb_get_cam_site($maindb);
	$cam_site = $data['cam_site'];

	if (is_numeric($cam_site) && $cam_site > 0){

		// Set cam site
		switch($cam_site){

		// Chaturbate & Camgasm
		case '1':
		case '6':
			$total_online = cb_quick_xml_count('<username>');
			break;

		// Bongacams
		case '2':
			$total_online = cb_quick_xml_count('<username>');
			break;

		// LiveJasmin
		case '3':
		case '10':
		case '11':
		case '12':
			$total_online = cb_quick_xml_count('<performerId>');
			break;

		// Livesexasian
		case '13':
			$total_online = cb_quick_xml_count('<performerId>');
			break;

		// Imlive
		case '4':
			$total_online = cb_quick_xml_count('NickName');
			break;

		// Streamate
		case '5':
		case '8':
		case '9':
			$total_online = cb_quick_xml_count('Name=');
			break;

		// Xlovecam
		case '7':
			$total_online = cb_quick_xml_count('<screenname>');
			break;
		}
	}

	$total_count = mysqli_query($maindb, "SELECT (SELECT COUNT(*) FROM cb_aggregator_content WHERE model_status = '1') AS total_models,
  	(SELECT COUNT(*) FROM cb_tweet_by_models WHERE is_online = '1') AS total_online_tbm,
  	(SELECT SUM(tweet_number) FROM cb_twitter_settings) AS total_tweet");

	$total_row = mysqli_fetch_assoc($total_count);
	$total_models = $total_row['total_models'];
	$total_online_tbm = $total_row['total_online_tbm'];
	$total_tweet = $total_row['total_tweet'];

	if (!is_numeric($total_models)){$total_models = 0;} 
	if (!is_numeric($total_online)){$total_online = 0;} 
	if (!is_numeric($total_online_tbm)){$total_online_tbm = 0;}
	if (!is_numeric($total_websites)){$total_websites = 0;} 

	return array ('total_models' => $total_models, 'total_online' => $total_online, 'total_tweet' => $total_tweet, 'total_online_tbm' => $total_online_tbm);
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function get_stats_report()
{
	global $maindb;

	// Select query
	$total_count = mysqli_query($maindb, "SELECT (SELECT COUNT(*) FROM cb_content_blog_names WHERE used_time = '0' AND text_orientation = 'straight') AS total_gallery_names_straight,
  	(SELECT COUNT(*) FROM cb_content_post_content WHERE used_time = '0' AND text_orientation = 'straight') AS total_gallery_content_straight,
  	(SELECT COUNT(*) FROM cb_content_clicked_links WHERE used_time = '0' AND text_orientation = 'straight') AS total_gallery_links_straight,
  	(SELECT COUNT(*) FROM cb_content_twitter_post WHERE used_time = '0' AND text_orientation = 'straight') AS total_tweeter_posts_straight,
  	(SELECT COUNT(*) FROM cb_content_blog_names WHERE used_time = '0' AND text_orientation = 'gay') AS total_gallery_names_gay,
  	(SELECT COUNT(*) FROM cb_content_post_content WHERE used_time = '0' AND text_orientation = 'gay') AS total_gallery_content_gay,
  	(SELECT COUNT(*) FROM cb_content_clicked_links WHERE used_time = '0' AND text_orientation = 'gay') AS total_gallery_links_gay,
  	(SELECT COUNT(*) FROM cb_content_twitter_post WHERE used_time = '0' AND text_orientation = 'gay') AS total_tweeter_posts_gay,
  	(SELECT COUNT(*) FROM cb_content_blog_names WHERE used_time = '0' AND text_orientation = 'shemale') AS total_gallery_names_shemale,
  	(SELECT COUNT(*) FROM cb_content_post_content WHERE used_time = '0' AND text_orientation = 'shemale') AS total_gallery_content_shemale,
  	(SELECT COUNT(*) FROM cb_content_clicked_links WHERE used_time = '0' AND text_orientation = 'shemale') AS total_gallery_links_shemale,
  	(SELECT COUNT(*) FROM cb_content_twitter_post WHERE used_time = '0' AND text_orientation = 'shemale') AS total_tweeter_posts_shemale,
  	(SELECT cr_credit_left FROM cb_chimp_rewritter WHERE entry_id = '1') AS total_cr_credit_left");

	// Set values
	$total_row = mysqli_fetch_assoc($total_count);
	$total_gallery_names_straight = $total_row['total_gallery_names_straight'];
	$total_gallery_content_straight = $total_row['total_gallery_content_straight'];
	$total_gallery_links_straight = $total_row['total_gallery_links_straight'];
	$total_tweeter_posts_straight = $total_row['total_tweeter_posts_straight'];
	$total_gallery_names_gay = $total_row['total_gallery_names_gay'];
	$total_gallery_content_gay = $total_row['total_gallery_content_gay'];
	$total_gallery_links_gay = $total_row['total_gallery_links_gay'];
	$total_tweeter_posts_gay = $total_row['total_tweeter_posts_gay'];
	$total_gallery_names_shemale = $total_row['total_gallery_names_shemale'];
	$total_gallery_content_shemale = $total_row['total_gallery_content_shemale'];
	$total_gallery_links_shemale = $total_row['total_gallery_links_shemale'];
	$total_tweeter_posts_shemale = $total_row['total_tweeter_posts_shemale'];
	$total_cr_credit_left = $total_row['total_cr_credit_left'];

	// Clean values
	if (!is_numeric($total_gallery_names_straight)){$total_gallery_names_straight = 0;} 
	if (!is_numeric($total_gallery_content_straight)){$total_gallery_content_straight = 0;} 
	if (!is_numeric($total_gallery_links_straight)){$total_gallery_links_straight = 0;} 
	if (!is_numeric($total_tweeter_posts_straight)){$total_tweeter_posts_straight = 0;} 
	if (!is_numeric($total_gallery_names_gay)){$total_gallery_names_gay = 0;} 
	if (!is_numeric($total_gallery_content_gay)){$total_gallery_content_gay = 0;} 
	if (!is_numeric($total_gallery_links_gay)){$total_gallery_links_gay = 0;} 
	if (!is_numeric($total_tweeter_posts_gay)){$total_tweeter_posts_gay = 0;} 
	if (!is_numeric($total_gallery_names_shemale)){$total_gallery_names_shemale = 0;} 
	if (!is_numeric($total_gallery_content_shemale)){$total_gallery_content_shemale = 0;} 
	if (!is_numeric($total_gallery_links_shemale)){$total_gallery_links_shemale = 0;} 
	if (!is_numeric($total_tweeter_posts_shemale)){$total_tweeter_posts_shemale = 0;} 
	if (!is_numeric($total_cr_credit_left)){$total_cr_credit_left = 0;} 

	return array ('total_gallery_names_straight' => $total_gallery_names_straight, 'total_gallery_content_straight' => $total_gallery_content_straight, 'total_gallery_links_straight' => $total_gallery_links_straight, 'total_tweeter_posts_straight' => $total_tweeter_posts_straight, 'total_gallery_names_gay' => $total_gallery_names_gay, 'total_gallery_content_gay' => $total_gallery_content_gay, 'total_gallery_links_gay' => $total_gallery_links_gay, 'total_tweeter_posts_gay' => $total_tweeter_posts_gay, 'total_gallery_names_shemale' => $total_gallery_names_shemale, 'total_gallery_content_shemale' => $total_gallery_content_shemale, 'total_gallery_links_shemale' => $total_gallery_links_shemale, 'total_tweeter_posts_shemale' => $total_tweeter_posts_shemale, 'total_cr_credit_left' => $total_cr_credit_left);
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function find_theme_folders($selected)
{
	$path = WPBD_PATH . '/theme/';
	$results = scandir($path);

	echo "<option value=''>- Select Theme -</option>";
	foreach ($results as $result) {
    		if ($result === '.' or $result === '..') continue;
    		if (is_dir($path . '/' . $result)) {

			$selected_html = '';
			if (!empty($selected) && $selected == trim($result)) {
				$selected_html = 'selected="selected"';
			}

			echo '<option ' . $selected_html . ' value="' . trim($result) . '">' . trim($result) . '</option>';
    		}
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function backup_db_tables()
{
	global $maindb;
	$extname = 'all';

	// Generate the filename for the backup file
	$file_name = 'backup/dbbackup_' . date("d.m.Y_H:i:s") . '_' . $extname;
	$return = "";	

	// Get all of the tables
	$tables = array();
	$result = mysqli_query($maindb, 'SHOW TABLES');
	while($row = mysqli_fetch_row($result)) {
		$tables[] = $row[0];
	}

	// Cycle through each provided table
	foreach($tables as $table) {
		$result = mysqli_query($maindb, 'SELECT * FROM '.$table);
		$num_fields = mysqli_num_fields($result);
		
		// First part of the output - remove the table
		$return .= 'DROP TABLE ' . $table . ';<|||||||>';

		// Second part of the output - create table
		$row2 = mysqli_fetch_row(mysqli_query($maindb, 'SHOW CREATE TABLE '.$table));
		$return .= "\n\n" . $row2[1] . ";<|||||||>\n\n";

		// Third part of the output - insert values into new table
		for ($i = 0; $i < $num_fields; $i++) {
			while($row = mysqli_fetch_row($result)) {
				$return.= 'INSERT INTO '.$table.' VALUES(';
				for($j=0; $j<$num_fields; $j++) {
					$row[$j] = addslashes($row[$j]);
					$row[$j] = ereg_replace("\n","\\n",$row[$j]);
					if (isset($row[$j])) { 
						$return .= '"' . $row[$j] . '"'; 
					} 
					else { 
						$return .= '""'; 
					}

					if ($j<($num_fields-1)) { 
						$return.= ','; 
					}
				}
				$return.= ");<|||||||>\n";
			}
		}
		$return.="\n\n\n";
	}

	// Save the sql file
	$handle = fopen($file_name.'.sql','w+');
	fwrite($handle,$return);
	fclose($handle);

	return true;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function build_db_backup_table()
{
	$dir = opendir ("./backup"); 
	while (false !== ($file = readdir($dir))) { 

		// Print the filenames that have .sql extension
		if (strpos($file,'.sql',1)) { 

			// Get time and date from filename
			$date = substr($file, 9, 10);
			$time = substr($file, 20, 8);

			// Remove the sql extension part in the filename
			$filenameboth = str_replace('.sql', '', $file);

			// Print the cells
			print("<tr>\n");
			print("  <td>" . $filenameboth . "</td>\n");
			print("  <td>" . $date . " - " . $time . "</td>\n");
			print("  <td class='action'><a href='restore_file.php?id=" . $filenameboth . "' class='edit'>Restore</a>\n");
			print("<a href='get_file.php?f=" . $filenameboth . ".sql' class='view'>Download</a>\n");
			print("<a href='delete_file.php?file=" . $filenameboth . "' class='delete'>Delete</a></td>\n");
			print("</tr>\n");
		} 
	} 

	echo '</tbody>
                     </table>';
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_convert_to_categories($type, $items)
{	
	switch($type){

	// Straight
	case 'straight':

		if ($items['Ethnicity'] == 'asian' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return 'asian-girls';
		}
		else if ($items['Ethnicity'] == 'ebony' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return 'ebony-girls';
		}
		else if ($items['Ethnicity'] == 'hispanic' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return 'latin-girls';
		}
		else if ($items['Build'] == 'bbw' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return 'bbw';
		}
		else if ((strpos($items['CupSize'], 'e')!==false || strpos($items['CupSize'], 'f')!==false || strpos($items['CupSize'], 'g')!==false) && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return 'big-tits';
		}
		else if ($items['Gender'] == 'mf'){
			return 'straight-couples';
		}
		else if ($items['Build'] == 'curvaceous' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return 'curvy';
		}
		else if ($items['Age'] >= 51 && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return 'granny';
		}
		else if ($items['Gender'] == 'g'){
			return 'group-sex';
		}
		else if ($items['PubicHair'] == 'hairy' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return 'hairy-girls';
		}
		else if ($items['Theme'] == 'housewives' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return 'housewives';
		}
		else if ((strpos($items['CupSize'], 'h')!==false || strpos($items['CupSize'], 'i')!==false || strpos($items['CupSize'], 'j')!==false || strpos($items['CupSize'], 'k+')!==false) && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return 'huge-tits';
		}
		else if (strpos($items['Fetishes'], 'leather')!==false && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return 'leather';
		}
		else if ($items['Gender'] == 'ff'){
			return 'lesbian-couples';
		}
		else if ($items['Age'] >= 30 && $items['Age'] <= 50 && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return 'mature-women';
		}
		else if ((strpos($items['CupSize'], 'c')!==false || strpos($items['CupSize'], 'd')!==false) && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return 'medium-tits';
		}
		else if ($items['Build'] == 'muscular' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return 'muscle-girls';
		}
		else if ($items['Theme'] == 'nonnude' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return 'girlfriends';
		}
		else if ($items['Build'] == 'petite' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return 'petite-girls';
		}
		else if ($items['Theme'] == 'pornstar' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return 'pornstars';
		}
		else if ($items['Theme'] == 'pregnancy' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return 'pregnant-women';
		}
		else if ($items['HairColor'] == 'red' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return 'redhead-girls';
		}
		else if ($items['PubicHair'] == 'bald' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return 'shaved';
		}
		else if ((strpos($items['CupSize'], 'a')!==false || strpos($items['CupSize'], 'b')!==false) && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return 'small-tits';
		}
		else if (strpos($items['Fetishes'], 'smoking')!==false && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return 'smoking-cigars';
		}
		else if ($items['Age'] >= 18 && $items['Age'] <= 21 && $items['Weight'] >= 70 && $items['Weight'] <= 120 && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return 'teen-girls';
		}
		else if ($items['Theme'] == 'toys' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return 'girls-with-toys';
		}
		else if ($items['Age'] >= 21 && $items['Age'] <= 30 && $items['Weight'] >= 70 && $items['Weight'] <= 120 && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return 'co-eds';
		}
		else if (strpos($items['Fetishes'], 'anal')!==false && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return 'anal-sex';
		}
		else if ($items['Age'] >= 21 && $items['Age'] <= 35 && $items['Weight'] >= 70 && $items['Weight'] <= 120 && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return 'babes';
		}
		else if ($items['HairColor'] == 'blond' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return 'blonde-girls';
		}
		else if ($items['HairColor'] == 'brown' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return 'brunette-girls';
		}
		else if (strpos($items['Fetishes'], 'feet')!==false && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return 'feet-fetish';
		}
		else if ((strpos($items['Fetishes'], 'bdsm')!==false || strpos($items['Fetishes'], 'dominant')!==false || strpos($items['Fetishes'], 'femdom')!==false) && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return 'bondage';
		}
		else if ($items['PubicHair'] == 'trimmed' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return 'trimmed';
		}
		else if ($items['Ethnicity'] == 'caucasian' && ($items['Gender'] == 'f' || $items['Gender'] == 'ff')){
			return 'white-girls';
		}
		break;

	// Shemale
	case 'shemale':

		if ($items['Gender'] == 'tm2f' || $items['Gender'] == 'tf2m'){
			return 'trannys';
		}
		else if ($items['Gender'] == 'shm'){
			return 'shemales';
		}
		break;

	// Gay
	case 'gay':

		if ($items['Theme'] == 'alternative' && $items['Gender'] == 'm'){
			return 'alternative';
		}
		else if (strpos($items['Fetishes'], 'anal')!==false && $items['Gender'] == 'm'){
			return 'anal-guys';
		}
		else if ($items['Ethnicity'] == 'asian' && $items['Gender'] == 'm'){
			return 'asian-guys';
		}
		else if ($items['Build'] == 'athletic' && $items['Gender'] == 'm'){
			return 'athletic-guys';
		}
		else if ((strpos($items['Fetishes'], 'bdsm')!==false || strpos($items['Fetishes'], 'dominant')!==false || strpos($items['Fetishes'], 'femdom')!==false) && $items['Gender'] == 'm'){
			return 'BDSM-guys';
		}
		else if ($items['Theme'] == 'bears' && $items['Gender'] == 'm'){
			return 'bears';
		}
		else if ((strpos($items['CockSize'], 'big')!==false || strpos($items['whoa'], 'dominant')!==false) && $items['Gender'] == 'm'){
			return 'bigcock';
		}
		else if ($items['SexPref'] == 'bi' && $items['Gender'] == 'm'){
			return 'bi-guys';
		}
		else if ($items['Ethnicity'] == 'ebony' && $items['Gender'] == 'm'){
			return 'black-guys';
		}
		else if ($items['Theme'] == 'daddy' && $items['Gender'] == 'm'){
			return 'daddy';
		}
		else if ($items['Age'] >= 18 && $items['Age'] <= 30 && $items['Gender'] == 'm'){
			return 'frat-boys';
		}
		else if ($items['SexPref'] == 'gay' && $items['Gender'] == 'm'){
			return 'gay';
		}
		else if ($items['Gender'] == 'mm'){
			return 'gay-couples';
		}
		else if ($items['Theme'] == 'nonnude' && $items['Gender'] == 'm'){
			return 'guy-friends';
		}
		else if ($items['Theme'] == 'guynextdoor' && $items['Gender'] == 'm'){
			return 'guynextdoor';
		}
		else if ($items['Ethnicity'] == 'hispanic' && $items['Gender'] == 'm'){
			return 'latino';
		}
		else if ($items['Age'] >= 30 && $items['Age'] <= 50 && $items['Gender'] == 'm'){
			return 'mature';
		}
		else if ($items['Build'] == 'muscular' && $items['Gender'] == 'm'){
			return 'muscle-men';
		}
		else if ($items['SexPref'] == 'straight' && $items['Gender'] == 'm'){
			return 'straight-guys';
		}
		else if ($items['Circumcised'] == 'uncut' && $items['Gender'] == 'm'){
			return 'uncut';
		}
		break;
	}

	return false;
}

?>