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

function delete_footer_links($id)
{
	global $maindb;
	mysqli_query($maindb, "DELETE FROM cb_footer_links WHERE entry_id='$id'");
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function delete_blog_names($id)
{
	global $maindb;

	$pstres = mysqli_query($maindb, "SELECT blog_names FROM cb_content_blog_names WHERE entry_id='$id'");
	$post_detail = mysqli_fetch_assoc($pstres);
	$blog_names = $post_detail['blog_names'];

	mysqli_query($maindb, "DELETE FROM cb_content_blog_names WHERE entry_id='$id'");
	mysqli_query($maindb, "DELETE FROM cb_galleries WHERE gallery_name='$blog_names'");
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function delete_post_content($id)
{
	global $maindb;

	$pstres = mysqli_query($maindb, "SELECT post_content FROM cb_content_post_content WHERE entry_id='$id'");
	$post_detail = mysqli_fetch_assoc($pstres);
	$post_content = $post_detail['post_content'];

	mysqli_query($maindb, "DELETE FROM cb_content_post_content WHERE entry_id='$id'");
	mysqli_query($maindb, "DELETE FROM cb_galleries WHERE gallery_content='$post_content'");
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function delete_clicked_links($id)
{
	global $maindb;

	$pstres = mysqli_query($maindb, "SELECT clicked_links FROM cb_content_clicked_links WHERE entry_id='$id'");
	$post_detail = mysqli_fetch_assoc($pstres);
	$clicked_links = $post_detail['clicked_links'];

	mysqli_query($maindb, "DELETE FROM cb_content_clicked_links WHERE entry_id='$id'");
	mysqli_query($maindb, "DELETE FROM cb_galleries WHERE gallery_click_link='$clicked_links'");
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function delete_twitter_post($id)
{
	global $maindb;
	mysqli_query($maindb, "DELETE FROM cb_content_twitter_post WHERE entry_id='$id' AND used_time='0'");
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function delete_twitter_account($data)
{
	if (is_numeric($data['delete_account'])){

		global $maindb;
              mysqli_query($maindb, "DELETE FROM cb_twitter_settings WHERE entry_id='$data[delete_account]'");
		return true;
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function delete_tweet_hashtags($id)
{
	global $maindb;
	mysqli_query($maindb, "DELETE FROM cb_tweet_hashtags WHERE entry_id='$id'");
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function delete_tweet_name_wrapper($id)
{
	global $maindb;
	mysqli_query($maindb, "DELETE FROM cb_tweet_name_wrapper WHERE entry_id='$id'");
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function delete_tweet_invite_wrapper($id)
{
	global $maindb;
	mysqli_query($maindb, "DELETE FROM cb_tweet_invite_wrapper WHERE entry_id='$id'");
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function delete_tweet_by_model_names($id)
{
	global $maindb;
	mysqli_query($maindb, "DELETE FROM cb_tweet_by_models WHERE entry_id='$id'");
}

?>