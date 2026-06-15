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

// Required files
require_once WPBD_PATH . '/admin/lang.php';

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_validate_cam_site($cam_site, $type)
{
	switch($type){

	case 'tags':

		switch($cam_site){

		// Chaturbate
		case '1':
		case '6':
			return true;
			break;

		// Bongacams
		case '2':
			return false;
			break;

		// LiveJasmin
		case '3':
		case '10':
		case '11':
		case '12':
		case '13':
			return true;
			break;

		// Imlive
		case '4':
			return false;
			break;

		// Streamate
		case '5':
		case '8':
		case '9':
			return true;
			break;

		// Xlovecam
		case '7':
			return false;
			break;

		// Camsoda
		case '14':
			return false;
			break;

		// Stripcash
		case '15':
			return false;
			break;
		}
		break;
	}

	return false;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_index_meta_title($theme_details, $page, $category, $type)
{
	global $settings_detail;

	switch($theme_details['seo_sep']){

	case '1':
		$seo_sep = '|';
		break;
	case '2':
		$seo_sep = '-';
		break;
	case '3':
		$seo_sep = '&raquo;';
		break;
	case '4':
		$seo_sep = '&laquo;';
		break;
	case '5':
		$seo_sep = '*';
		break;
	case '6':
		$seo_sep = '&#62;';
		break;
	case '7':
		$seo_sep = '&#60;';
		break;
	case '8':
		$seo_sep = '@';
		break;
	case '9':
		$seo_sep = '&#126;';
		break;
	case '10':
		$seo_sep = '&#9679;';
		break;
	default:
		$seo_sep = '|';
		break;
	}

	if(!empty($category) && $theme_details['enable_category_meta_title'] == 1){

		global $maindb;
		$result = $maindb->Query("SELECT meta_title FROM cb_categories WHERE category_slug = '$category' AND cam_site = '$settings_detail[cam_site]'");
      	 	$row = $maindb->NextRow($result); 
		$meta_title = $row['meta_title'];

		$meta_title = str_replace('%%sitename%%', $theme_details['site_title'], $meta_title);
		$meta_title = str_replace('%%sep%%', $seo_sep, $meta_title);
		$meta_title = str_replace('%%sitedesc%%', $theme_details['site_description'], $meta_title);
	}
	else {
		$meta_title = str_replace('%%sitename%%', $theme_details['site_title'], $theme_details['site_title_syntax']);
		$meta_title = str_replace('%%sep%%', $seo_sep, $meta_title);
		$meta_title = str_replace('%%sitedesc%%', $theme_details['site_description'], $meta_title);
	}

	if(!empty($page)){
		$meta_title = str_replace('%%page%%', $seo_sep . ' ' . $page, $meta_title);
	}

	if(strpos($meta_title, '%%sitename%%')!==false){
		$meta_title = str_replace('%%sitename%%', '', $meta_title);	
	}
	if(strpos($meta_title, '%%sep%%')!==false){
		$meta_title = str_replace('%%sep%%', '', $meta_title);	
	}
	if(strpos($meta_title, '%%sitedesc%%')!==false){
		$meta_title = str_replace('%%sitedesc%%', '', $meta_title);	
	}
	if(strpos($meta_title, '%%page%%')!==false){
		$meta_title = str_replace('%%page%%', '', $meta_title);	
	}	

	$meta_title = str_replace('  ', ' ', $meta_title);

	switch($type){
	case '1':
		echo $meta_title;
		break;
	case '2':
		return $meta_title;
		break;
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_tag_meta_title($theme_details, $page, $tag, $type)
{
	switch($theme_details['seo_sep']){

	case '1':
		$seo_sep = '|';
		break;
	case '2':
		$seo_sep = '-';
		break;
	case '3':
		$seo_sep = '&raquo;';
		break;
	case '4':
		$seo_sep = '&laquo;';
		break;
	case '5':
		$seo_sep = '*';
		break;
	case '6':
		$seo_sep = '&#62;';
		break;
	case '7':
		$seo_sep = '&#60;';
		break;
	case '8':
		$seo_sep = '@';
		break;
	case '9':
		$seo_sep = '&#126;';
		break;
	case '10':
		$seo_sep = '&#9679;';
		break;
	default:
		$seo_sep = '|';
		break;
	}

	$meta_title = str_replace('%%tag%%', $tag, $theme_details['tag_title_syntax']);
	$meta_title = str_replace('%%sitename%%', $theme_details['site_title'], $meta_title);
	$meta_title = str_replace('%%sep%%', $seo_sep, $meta_title);
	
	if(!empty($page)){
		$meta_title = str_replace('%%page%%', $seo_sep . ' ' . $page, $meta_title);
	}

	if(strpos($meta_title, '%%sitename%%')!==false){
		$meta_title = str_replace('%%sitename%%', '', $meta_title);	
	}
	if(strpos($meta_title, '%%sep%%')!==false){
		$meta_title = str_replace('%%sep%%', '', $meta_title);	
	}
	if(strpos($meta_title, '%%tag%%')!==false){
		$meta_title = str_replace('%%tag%%', '', $meta_title);	
	}
	if(strpos($meta_title, '%%page%%')!==false){
		$meta_title = str_replace('%%page%%', '', $meta_title);	
	}	

	$meta_title = str_replace('  ', ' ', $meta_title);

	switch($type){
	case '1':
		echo $meta_title;
		break;
	case '2':
		return $meta_title;
		break;
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_gallery_meta_title($theme_details, $title, $name, $type)
{
	switch($theme_details['seo_sep']){

	case '1':
		$seo_sep = '|';
		break;
	case '2':
		$seo_sep = '-';
		break;
	case '3':
		$seo_sep = '&raquo;';
		break;
	case '4':
		$seo_sep = '&laquo;';
		break;
	case '5':
		$seo_sep = '*';
		break;
	case '6':
		$seo_sep = '&#62;';
		break;
	case '7':
		$seo_sep = '&#60;';
		break;
	case '8':
		$seo_sep = '@';
		break;
	case '9':
		$seo_sep = '&#126;';
		break;
	case '10':
		$seo_sep = '&#9679;';
		break;
	default:
		$seo_sep = '|';
		break;
	}

	if(strlen($title) >= 100){
		$title =  substr($title, 0, 100) . ' ...';
	}

	$meta_title = str_replace('%%title%%', $title, $theme_details['gallery_title_syntax']);
	$meta_title = str_replace('%%sitename%%', $theme_details['site_title'], $meta_title);
	$meta_title = str_replace('%%model%%', $name, $meta_title);
	$meta_title = str_replace('%%sep%%', $seo_sep, $meta_title);
	
	if(strpos($meta_title, '%%title%%')!==false){
		$meta_title = str_replace('%%title%%', '', $meta_title);	
	}
	if(strpos($meta_title, '%%sitename%%')!==false){
		$meta_title = str_replace('%%sitename%%', '', $meta_title);	
	}
	if(strpos($meta_title, '%%sep%%')!==false){
		$meta_title = str_replace('%%sep%%', '', $meta_title);	
	}
	if(strpos($meta_title, '%%model%%')!==false){
		$meta_title = str_replace('%%model%%', '', $meta_title);	
	}

	$meta_title = str_replace('  ', ' ', $meta_title);

	switch($type){
	case '1':
		echo $meta_title;
		break;
	case '2':
		return $meta_title;
		break;
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function clean_inputers($str) 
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

function sanitizers($data)
{
	$data = trim($data);
	if (get_magic_quotes_gpc()) {
		$data = stripslashes($data);
	}
	$data = clean_inputers($data);
	return $data;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_process_contact_message($theme_details, $data)
{
	global $err_name;
	global $err_email;
	global $err_message;
	global $err_human;

	$name = $data['name'];
	$email = $data['email'];
	$message = $data['message'];
	$human = intval($data['human']);

	$name = sanitizers($name);
	$email = sanitizers($email);
	$message = sanitizers($message);

	$from = $theme_details['site_title'] . 'Contact Form';
	$to = $theme_details['contact_us_email'];
	$subject = 'Message from Contact ' . $theme_details['site_title'] . ' ';
	$body ="From: $name\n E-Mail: $email\n Message: $message";

	// Check if name has been entered
	if (!$data['name']) {
		$err_name = 'Please enter your name';
	}

	// Check if email has been entered and is valid
	if (!$data['email'] || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
		$err_email = 'Please enter a valid email address';
	}

	// Check if message has been entered
	if (!$data['message']) {
		$err_message = 'Please enter your message';
	}

	// Check if simple anti-bot test is correct
	if ($human !== 5) {
		$err_human = 'Your anti-spam is incorrect';
	}

	// If there are no errors, send the email
	if (!$err_name && !$err_email && !$err_message && !$err_human) {
		if (mail ($to, $subject, $body, $from)) {
			$result = '<div class="alert alert-success">Thank You! We will be in touch.</div>';
		} 
		else {
			$result = '<div class="alert alert-danger">Sorry there was an error sending your message. Please try again later.</div>';
		}
	}
	
	return $result;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_index_meta_description($theme_details, $category, $type)
{
	global $settings_detail;
	$category = str_replace(' ', '-', $category);

	if(!empty($category) && $theme_details['enable_category_meta_desc'] == 1){

		global $maindb;
		$result = $maindb->Query("SELECT meta_desc FROM cb_categories WHERE category_slug = '$category' AND cam_site = '$settings_detail[cam_site]'");
      	 	$row = $maindb->NextRow($result); 
		$meta_description = $row['meta_desc'];
	}
	else {
		$meta_description = $theme_details['meta_description_index'];
	}

	switch($type){
	case '1':
		echo $meta_description;
		break;
	case '2':
		return $meta_description;
		break;
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_gallery_meta_description($theme_details, $content, $name, $type)
{
	if(strlen($content) >= 100){
		$content =  substr($content, 0, 100) . ' ...';
	}

	$meta_description = str_replace(':NAME:', $name, $theme_details['meta_description_galleries']);
	$meta_description = str_replace(':EXCERPT:', $content, $meta_description);

	if(strpos($meta_title, ':NAME:')!==false){
		$meta_title = str_replace(':NAME:', '', $meta_title);	
	}
	if(strpos($meta_title, ':EXCERPT:')!==false){
		$meta_title = str_replace(':EXCERPT:', '', $meta_title);	
	}

	switch($type){
	case '1':
		echo $meta_description;
		break;
	case '2':
		return $meta_description;
		break;
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_gallery_top_title($theme_details, $title, $name)
{
	$top_title = str_replace(':TITLE:', $title, $theme_details['top_content_title_gals']);
	$top_title = str_replace(':MODEL:', $name, $top_title);

	if(strpos($top_title, ':TITLE:')!==false){
		$top_title = str_replace(':TITLE:', '', $top_title);	
	}
	if(strpos($top_title, ':MODEL:')!==false){
		$top_title = str_replace(':MODEL:', '', $top_title);	
	}

	echo $top_title;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_category_robot_tags($theme_details, $category)
{
	if(!empty($category) && $theme_details['robots_index_category_page'] != 1 && $theme_details['robots_follow_category_page'] == 1){
		echo '<meta name="robots" content="noindex"/>' . "\n";
	}
	else if(!empty($category) && $theme_details['robots_index_category_page'] == 1 && $theme_details['robots_follow_category_page'] != 1){
		echo '<meta name="robots" content="nofollow"/>' . "\n";
	}
	else if(!empty($category) && $theme_details['robots_index_category_page'] != 1 && $theme_details['robots_follow_category_page'] != 1){
		echo '<meta name="robots" content="noindex,nofollow"/>' . "\n";
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_pagination_robot_tags($theme_details, $page)
{
	if(!empty($page) && $theme_details['robots_index_pagination'] != 1 && $theme_details['robots_follow_pagination'] == 1){
		echo '<meta name="robots" content="noindex"/>' . "\n";
	}
	else if(!empty($page) && $theme_details['robots_index_pagination'] == 1 && $theme_details['robots_follow_pagination'] != 1){
		echo '<meta name="robots" content="nofollow"/>' . "\n";
	}
	else if(!empty($page) && $theme_details['robots_index_pagination'] != 1 && $theme_details['robots_follow_pagination'] != 1){
		echo '<meta name="robots" content="noindex,nofollow"/>' . "\n";
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_robot_tags($theme_details)
{
	if($theme_details['robots_index_tags'] != 1 && $theme_details['robots_follow_tags'] == 1){
		echo '<meta name="robots" content="noindex"/>' . "\n";
	}
	else if($theme_details['robots_index_tags'] == 1 && $theme_details['robots_follow_tags'] != 1){
		echo '<meta name="robots" content="nofollow"/>' . "\n";
	}
	else if($theme_details['robots_index_tags'] != 1 && $theme_details['robots_follow_tags'] != 1){
		echo '<meta name="robots" content="noindex,nofollow"/>' . "\n";
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_robot_tag_page($theme_details)
{
	if($theme_details['robots_index_tag_page'] != 1 && $theme_details['robots_follow_tag_page'] == 1){
		echo '<meta name="robots" content="noindex"/>' . "\n";
	}
	else if($theme_details['robots_index_tag_page'] == 1 && $theme_details['robots_follow_tag_page'] != 1){
		echo '<meta name="robots" content="nofollow"/>' . "\n";
	}
	else if($theme_details['robots_index_tag_page'] != 1 && $theme_details['robots_follow_tag_page'] != 1){
		echo '<meta name="robots" content="noindex,nofollow"/>' . "\n";
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_index_canonical($theme_details, $settings_details, $page, $page_meta, $count, $category)
{
	$complete_title = cb_build_index_meta_title($theme_details, $page_meta, $category, '2');
	$complete_description = cb_build_index_meta_description($theme_details, $category, '2');
	$number_of_thumbs = $settings_details['number_of_thumbs'];

	if (empty($page) && $count > 1){
		$pagination = 2;
	}
	else if (empty($page) && $count > 1){
		$pagination = $page + 1;
	}

	if (!empty($category)){

		if (empty($page) || $page == 1){
			$canonical = '<link rel="canonical" href="' . $settings_details['current_url'] . $settings_details['sub_directory_folder'] . '/category/' . $category . '/" />';
			$meta_og = '	<meta property="og:url" content="' . $settings_details['current_url'] . $settings_details['sub_directory_folder'] . '/category/' . $category . '/" />';
		}
		else if (!empty($page) && $page != 1){
			$canonical = '<link rel="canonical" href="' . $settings_details['current_url'] . $settings_details['sub_directory_folder'] . '/category/' . $category . '/page/' . $page . '/" />';
			$meta_og = '	<meta property="og:url" content="' . $settings_details['current_url'] . $settings_details['sub_directory_folder'] . '/category/' . $category . '/page/' . $page . '/" />';
		}

		if ($page < ceil($count / $number_of_thumbs)){
			$next = '	<link rel="next" href="' . $settings_details['current_url'] . $settings_details['sub_directory_folder'] . '/category/' . $category . '/page/' . ($page + 1) . '/" />';
		}
		if ($page > 1 && $page <= ceil($count / $number_of_thumbs)){
			if (($page - 1) == 1){
				$prev = '	<link rel="prev" href="' . $settings_details['current_url'] . $settings_details['sub_directory_folder'] . '/category/' . $category . '/" />';
			}
			else {
				$prev = '	<link rel="prev" href="' . $settings_details['current_url'] . $settings_details['sub_directory_folder'] . '/category/' . $category . '/page/' . ($page - 1) . '/" />';
			}
		}
	}
	else {
		if (empty($page) || $page == 1){
			$canonical = '<link rel="canonical" href="' . $settings_details['current_url'] . $settings_details['sub_directory_folder'] . '" />';
			$meta_og = '	<meta property="og:url" content="' . $settings_details['current_url'] . $settings_details['sub_directory_folder'] . '" />';
		}
		else if (!empty($page) && $page != 1){
			$canonical = '<link rel="canonical" href="' . $settings_details['current_url'] . $settings_details['sub_directory_folder'] . '/page/' . $page . '/" />';
			$meta_og = '	<meta property="og:url" content="' . $settings_details['current_url'] . $settings_details['sub_directory_folder'] . '/page/' . $page . '/" />';
		}

		if ($page < ceil($count / $number_of_thumbs)){
			$next = '	<link rel="next" href="' . $settings_details['current_url'] . $settings_details['sub_directory_folder'] . '/page/' . ($page + 1) . '/" />';
		}
		if ($page > 1 && $page <= ceil($count / $number_of_thumbs)){
			if (($page - 1) == 1){
				$prev = '	<link rel="prev" href="' . $settings_details['current_url'] . $settings_details['sub_directory_folder'] . '" />';
			}
			else {
				$prev = '	<link rel="prev" href="' . $settings_details['current_url'] . $settings_details['sub_directory_folder'] . '/page/' . ($page - 1) . '/" />';
			}
		}
	}

	echo $canonical . "\n";
	if($page != 1){echo $prev . "\n";}
	echo $next . "\n";
	echo '	<meta property="og:locale" content="' . OG_LOCALE . '" />' . "\n";
	echo '	<meta property="og:type" content="website" />' . "\n";
	echo '	<meta property="og:title" content="' . $complete_title . '" />' . "\n";
	echo '	<meta property="og:description" content="' . $complete_description . '" />' . "\n";
	echo $meta_og . "\n";
	echo '	<meta property="og:site_name" content="' . $theme_details['site_title'] . '" />' . "\n";
	echo '	<meta name="twitter:card" content="summary" />' . "\n";
	echo '	<meta name="twitter:description" content="' . $complete_description . '" />' . "\n";
	echo '	<meta name="twitter:title" content="' . $complete_title . '" />' . "\n";
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_tag_canonical($theme_details, $settings_details, $page, $page_meta, $count, $tags)
{
	$complete_title = cb_build_tag_meta_title($theme_details, $page_meta, ucwords($tags), '2');
	$number_of_thumbs = $settings_details['number_of_thumbs'];
	$theme_details['meta_desc_tag'] = str_replace(':TAG:', $tags, $theme_details['meta_desc_tag']);

	if (empty($page) && $count > 1){
		$pagination = 2;
	}
	else if (empty($page) && $count > 1){
		$pagination = $page + 1;
	}

	if (empty($page) || $page == 1){
		$canonical = '<link rel="canonical" href="' . $settings_details['current_url'] . $settings_details['sub_directory_folder'] . '/tag/' . $tags . '/" />';
		$meta_og = '	<meta property="og:url" content="' . $settings_details['current_url'] . $settings_details['sub_directory_folder'] . '/tag/' . $tags . '/" />';
	}
	else if (!empty($page) && $page != 1){
		$canonical = '<link rel="canonical" href="' . $settings_details['current_url'] . $settings_details['sub_directory_folder'] . '/tag/' . $tags . '/page/' . $page . '/" />';
		$meta_og = '	<meta property="og:url" content="' . $settings_details['current_url'] . $settings_details['sub_directory_folder'] . '/tag/' . $tags . '/page/' . $page . '/" />';
	}

	if ($page < ceil($count / $number_of_thumbs)){
		$next = '	<link rel="next" href="' . $settings_details['current_url'] . $settings_details['sub_directory_folder'] . '/tag/' . $tags . '/page/' . ($page + 1) . '/" />';
	}
	if ($page > 1 && $page <= ceil($count / $number_of_thumbs)){
		if (($page - 1) == 1){
			$prev = '	<link rel="prev" href="' . $settings_details['current_url'] . $settings_details['sub_directory_folder'] . '/tag/' . $tags . '/" />';
		}
		else {
			$prev = '	<link rel="prev" href="' . $settings_details['current_url'] . $settings_details['sub_directory_folder'] . '/tag/' . $tags . '/page/' . ($page - 1) . '/" />';
		}
	}

	echo $canonical . "\n";
	if($page != 1){echo $prev . "\n";}
	echo $next . "\n";
	echo '	<meta property="og:locale" content="' . OG_LOCALE . '" />' . "\n";
	echo '	<meta property="og:type" content="article" />' . "\n";
	echo '	<meta property="og:title" content="' . $complete_title . '" />' . "\n";
	echo '	<meta property="og:description" content="' . $theme_details['meta_desc_tag'] . '" />' . "\n";
	echo $meta_og . "\n";
	echo '	<meta property="og:site_name" content="' . $theme_details['site_title'] . '" />' . "\n";
	echo '	<meta name="twitter:card" content="summary" />' . "\n";
	echo '	<meta name="twitter:description" content="' . $theme_details['meta_desc_tag'] . '" />' . "\n";
	echo '	<meta name="twitter:title" content="' . $complete_title . '" />' . "\n";
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_misc_canonical($theme_details, $settings_details, $slug, $title, $description)
{
	echo '<link rel="canonical" href="' . $settings_details['current_url'] . $settings_details['sub_directory_folder'] . '/' . $slug . '/" />' . "\n";
	echo '	<meta property="og:locale" content="' . OG_LOCALE . '" />' . "\n";
	echo '	<meta property="og:type" content="article" />' . "\n";
	echo '	<meta property="og:title" content="' . $title . '" />' . "\n";
	echo '	<meta property="og:description" content="' . $description . '" />' . "\n";
	echo '	<meta property="og:url" content="' . $settings_details['current_url'] . $settings_details['sub_directory_folder'] . '/' . $slug . '/" />' . "\n";
	echo '	<meta property="og:site_name" content="' . $theme_details['site_title'] . '" />' . "\n";
	echo '	<meta name="twitter:card" content="summary" />' . "\n";
	echo '	<meta name="twitter:description" content="' . $description . '" />' . "\n";
	echo '	<meta name="twitter:title" content="' . $title . '" />' . "\n";
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_build_gallery_canonical($theme_details, $settings_details, $title, $name, $content, $url)
{
	$title = cb_build_gallery_meta_title($theme_details, $title, $name, '2');
	$description = cb_build_gallery_meta_description($theme_details, $content, $name, '2');

	echo '<link rel="canonical" href="' . $settings_details['current_url'] . $settings_details['sub_directory_folder'] . $settings_details['gallery_folder'] . $url . '/" />' . "\n";
	echo '	<meta property="og:locale" content="' . OG_LOCALE . '" />' . "\n";
	echo '	<meta property="og:type" content="article" />' . "\n";
	echo '	<meta property="og:title" content="' . $title . '" />' . "\n";
	echo '	<meta property="og:description" content="' . $description . '" />' . "\n";
	echo '	<meta property="og:url" content="' . $settings_details['current_url'] . $settings_details['sub_directory_folder'] . $settings_details['gallery_folder'] . $url . '/" />' . "\n";
	echo '	<meta property="og:site_name" content="' . $theme_details['site_title'] . '" />' . "\n";
	echo '	<meta name="twitter:card" content="summary" />' . "\n";
	echo '	<meta name="twitter:description" content="' . $description . '" />' . "\n";
	echo '	<meta name="twitter:title" content="' . $title . '" />' . "\n";
}

?>