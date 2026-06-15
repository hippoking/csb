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

function build_enable_models_table($pagi_start, $pagi_current)
{
	global $maindb;
	$xcount = ((($pagi_current-1) * 30) + 1);

	$usrres = mysqli_query($maindb, "SELECT * FROM cb_rejected_models ORDER BY model_name ASC LIMIT $pagi_start, 30");

	while ($blog_detail = mysqli_fetch_array($usrres)) {

		echo '<tr>
                          <td class="text-id">' . $xcount . '</td>
                          <td class="text-checkbox"><input type="checkbox" value="' . $blog_detail['entry_id'] . '" name="select_name[ ]"> </td>
              		<td class="table-text-name">
                              <div class="table-text-name-limit" style="text-overflow: ellipsis-word; -o-text-overflow: ellipsis-word; -icab-text-overflow: ellipsis-word; -khtml-text-overflow: ellipsis-word; -moz-text-overflow: ellipsis-word; -webkit-text-overflow: ellipsis-word;" title="' . $blog_detail['model_name'] . '" align="left">' . $blog_detail['model_name'] . '</div>
                            </td>';
		echo '</tr>	';

	$xcount++;

	}

       // Build pagination
       $sql = "SELECT COUNT(entry_id) FROM cb_rejected_models";
       $rs_result = mysqli_query($sql, $maindb);
       $row = mysqli_fetch_row($rs_result);
       $total_records = $row[0];
       $total_pages = ceil($total_records / 30);

	echo '</tbody>
                     </table>';

		 echo '<div class="container-pagination">
           		<ul class="pagination">';
            		
                     if($total_pages > 1){ 

                     	if($pagi_current > 1){ 
					$laquo = ($pagi_current - 1);
     					echo '<li><a href="?page=wp-cam-builder/wp-cam-builder.php/settings&tab=enable_model&pagi=' . $laquo . '">&laquo;</a></li>';
                     	} 
				else {
     					echo '<li class="disabled"><a href="?page=wp-cam-builder/wp-cam-builder.php/settings&tab=enable_model&pagi=1">&laquo;</a></li>';
                     	}

       			for ($i=1; $i<=$total_pages; $i++) {
                     		if($pagi_current == $i){ 
       					echo '<li class="active"><a href="?page=wp-cam-builder/wp-cam-builder.php/settings&tab=enable_model&pagi=' . $i . '">' . $i . ' </a></li>';
                     		} 
					else {
       					echo '<li><a href="?page=wp-cam-builder/wp-cam-builder.php/settings&tab=enable_model&pagi=' . $i . '">' . $i . '</a></li>';
                     		}
        			}; 
					
                     	if($pagi_current < $total_pages){ 
					$raquo = ($i - 1);
     					echo '<li><a href="?page=wp-cam-builder/wp-cam-builder.php/settings&tab=enable_model&pagi=' . $raquo . '">&raquo;</a></li></ul></div>';
                     	} 
				else {
     					echo '<li class="disabled"><a href="#">&raquo;</a></li></ul></div>';
                     	}

                     } 
			else {
     				echo '<li class="disabled"><a href="#">&laquo;</a></li>';
       			echo '<li class="active"><a href="?page=wp-cam-builder/wp-cam-builder.php/settings&tab=enable_model&pagi=1">1</a></li>';
     				echo '<li class="disabled"><a href="#">&raquo;</a></li></ul></div>';
                     }
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function build_footer_links_table($pagi_start, $pagi_current)
{
	global $maindb;

	$xcount = ((($pagi_current-1) * 30) + 1);

	$usrres = mysqli_query($maindb, "SELECT * FROM cb_footer_links ORDER BY site_url ASC LIMIT $pagi_start, 30");

	while ($blog_detail = mysqli_fetch_array($usrres)) {

		echo '<tr>
                          <td class="text-id">' . $xcount . '</td>
                          <td class="text-checkbox"><input type="checkbox" value="' . $blog_detail['entry_id'] . '" name="select_name[ ]"> </td>
              		<td class="table-text-name">
                              <div class="table-text-name-limit" style="text-overflow: ellipsis-word; -o-text-overflow: ellipsis-word; -icab-text-overflow: ellipsis-word; -khtml-text-overflow: ellipsis-word; -moz-text-overflow: ellipsis-word; -webkit-text-overflow: ellipsis-word;" title="' . $blog_detail['anchor_name'] . '" align="left">' . $blog_detail['anchor_name'] . '</div>
                            </td>
              		<td class="table-text-name">
                              <div class="table-text-name-limit" style="text-overflow: ellipsis-word; -o-text-overflow: ellipsis-word; -icab-text-overflow: ellipsis-word; -khtml-text-overflow: ellipsis-word; -moz-text-overflow: ellipsis-word; -webkit-text-overflow: ellipsis-word;" title="' . $blog_detail['site_url'] . '" align="left">' . $blog_detail['site_url'] . '</div>
                            </td>';
		echo '</tr>	';

	$xcount++;

	}

       // Build pagination
       $sql = "SELECT COUNT(entry_id) FROM cb_footer_links";
       $rs_result = mysqli_query($sql, $maindb);
       $row = mysqli_fetch_row($rs_result);
       $total_records = $row[0];
       $total_pages = ceil($total_records / 30);

	echo '</tbody>
                     </table>';

		 echo '<div class="container-pagination">
           		<ul class="pagination">';
            		
                     if($total_pages > 1){ 

                     	if($pagi_current > 1){ 
					$laquo = ($pagi_current - 1);
     					echo '<li><a href="footer_links.php?page=' . $laquo . '">&laquo;</a></li>';
                     	} 
				else {
     					echo '<li class="disabled"><a href="footer_links.php?page=1">&laquo;</a></li>';
                     	}

       			for ($i=1; $i<=$total_pages; $i++) {
                     		if($pagi_current == $i){ 
       					echo '<li class="active"><a href="footer_links.php?page=' . $i . '">' . $i . ' <span class="sr-only">(current)</span></a></li>';
                     		} 
					else {
       					echo '<li><a href="footer_links.php?page=' . $i . '">' . $i . '</a></li>';
                     		}
        			}; 
					
                     	if($pagi_current < $total_pages){ 
					$raquo = ($i - 1);
     					echo '<li><a href="footer_links.php?page=' . $raquo . '">&raquo;</a></li></ul></div>';
                     	} 
				else {
     					echo '<li class="disabled"><a href="#">&raquo;</a></li></ul></div>';
                     	}

                     } 
			else {
     				echo '<li class="disabled"><a href="#">&laquo;</a></li>';
       			echo '<li class="active"><a href="footer_links.php?page=1">1 <span class="sr-only">(current)</span></a></li>';
     				echo '<li class="disabled"><a href="#">&raquo;</a></li></ul></div>';
                     }
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function build_clicked_links_table($pagi_start, $pagi_current)
{
	global $maindb;
	$xcount = ((($pagi_current-1) * 30) + 1);

	$usrres = mysqli_query($maindb, "SELECT * FROM cb_content_clicked_links ORDER BY entry_id ASC LIMIT $pagi_start, 30");

	while ($blog_detail = mysqli_fetch_array($usrres)) {

		echo '<tr>
                          <td class="text-id">' . $xcount . '</td>
                          <td class="text-checkbox"><input type="checkbox" value="' . $blog_detail['entry_id'] . '" name="select_name[ ]"> </td>
              		<td class="table-text-name-longs">
                              <div class="table-text-name-limit-longs" style="text-overflow: ellipsis-word; -o-text-overflow: ellipsis-word; -icab-text-overflow: ellipsis-word; -khtml-text-overflow: ellipsis-word; -moz-text-overflow: ellipsis-word; -webkit-text-overflow: ellipsis-word;" title="' . $blog_detail['clicked_links'] . '" align="left">' . $blog_detail['clicked_links'] . '</div>
                            </td>
              		<td class="text-cron-logs">
                              <div align="left">' . $blog_detail['text_orientation'] . '</div>
                            </td>';
		echo '</tr>	';

	$xcount++;

	}

       // Build pagination
       $sql = "SELECT COUNT(entry_id) FROM cb_content_clicked_links";
       $rs_result = mysqli_query($sql, $maindb);
       $row = mysqli_fetch_row($rs_result);
       $total_records = $row[0];
       $total_pages = ceil($total_records / 30);

	echo '</tbody>
                     </table>';

		 echo '<div class="container-pagination">
           		<ul class="pagination">';
            		
                     if($total_pages > 1){ 

                     	if($pagi_current > 1){ 
					$laquo = ($pagi_current - 1);
     					echo '<li><a href="text_clicked_links.php?page=' . $laquo . '">&laquo;</a></li>';
                     	} 
				else {
     					echo '<li class="disabled"><a href="text_clicked_links.php?page=1">&laquo;</a></li>';
                     	}

       			for ($i=1; $i<=$total_pages; $i++) {
                     		if($pagi_current == $i){ 
       					echo '<li class="active"><a href="text_clicked_links.php?page=' . $i . '">' . $i . ' <span class="sr-only">(current)</span></a></li>';
                     		} 
					else {
       					echo '<li><a href="text_clicked_links.php?page=' . $i . '">' . $i . '</a></li>';
                     		}
        			}; 
					
                     	if($pagi_current < $total_pages){ 
					$raquo = ($i - 1);
     					echo '<li><a href="text_clicked_links.php?page=' . $raquo . '">&raquo;</a></li></ul></div>';
                     	} 
				else {
     					echo '<li class="disabled"><a href="#">&raquo;</a></li></ul></div>';
                     	}

                     } 
			else {
     				echo '<li class="disabled"><a href="#">&laquo;</a></li>';
       			echo '<li class="active"><a href="text_clicked_links.php?page=1">1 <span class="sr-only">(current)</span></a></li>';
     				echo '<li class="disabled"><a href="#">&raquo;</a></li></ul></div>';
                     }
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                    (5) Function to build the website table                     //
//                                                                                //
//                           - @param string $pagi_start                          //
//                           - @param string $pagi_current                        //
//                           - @global variable $maindb                           //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function build_tweet_name_wrapper_table($pagi_start, $pagi_current)
{
	global $maindb;

	$xcount = ((($pagi_current-1) * 30) + 1);

	$usrres = mysqli_query($maindb, "SELECT * FROM cb_tweet_name_wrapper ORDER BY tweet_name_wrapper ASC LIMIT $pagi_start, 30");

	while ($blog_detail = mysqli_fetch_array($usrres)) {

		echo '<tr>
                          <td class="text-id">' . $xcount . '</td>
                          <td class="text-checkbox"><input type="checkbox" value="' . $blog_detail['entry_id'] . '" name="select_name[ ]"> </td>
              		<td class="table-text-name">
                              <div class="table-text-name-limit" style="text-overflow: ellipsis-word; -o-text-overflow: ellipsis-word; -icab-text-overflow: ellipsis-word; -khtml-text-overflow: ellipsis-word; -moz-text-overflow: ellipsis-word; -webkit-text-overflow: ellipsis-word;" title="' . $blog_detail['tweet_name_wrapper'] . '" align="left">' . $blog_detail['tweet_name_wrapper'] . '</div>
                            </td>';
		echo '</tr>	';

	$xcount++;

	}

       // Build pagination
       $sql = "SELECT COUNT(entry_id) FROM cb_tweet_name_wrapper";
       $rs_result = mysqli_query($sql, $maindb);
       $row = mysqli_fetch_row($rs_result);
       $total_records = $row[0];
       $total_pages = ceil($total_records / 30);

	echo '</tbody>
                     </table>';

		 echo '<div class="container-pagination">
           		<ul class="pagination">';
            		
                     if($total_pages > 1){ 

                     	if($pagi_current > 1){ 
					$laquo = ($pagi_current - 1);
     					echo '<li><a href="name_wrapper.php?page=' . $laquo . '">&laquo;</a></li>';
                     	} 
				else {
     					echo '<li class="disabled"><a href="name_wrapper.php?page=1">&laquo;</a></li>';
                     	}

       			for ($i=1; $i<=$total_pages; $i++) {
                     		if($pagi_current == $i){ 
       					echo '<li class="active"><a href="name_wrapper.php?page=' . $i . '">' . $i . ' <span class="sr-only">(current)</span></a></li>';
                     		} 
					else {
       					echo '<li><a href="name_wrapper.php?page=' . $i . '">' . $i . '</a></li>';
                     		}
        			}; 
					
                     	if($pagi_current < $total_pages){ 
					$raquo = ($i - 1);
     					echo '<li><a href="name_wrapper.php?page=' . $raquo . '">&raquo;</a></li></ul></div>';
                     	} 
				else {
     					echo '<li class="disabled"><a href="#">&raquo;</a></li></ul></div>';
                     	}

                     } 
			else {
     				echo '<li class="disabled"><a href="#">&laquo;</a></li>';
       			echo '<li class="active"><a href="name_wrapper.php?page=1">1 <span class="sr-only">(current)</span></a></li>';
     				echo '<li class="disabled"><a href="#">&raquo;</a></li></ul></div>';
                     }
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function build_tweet_invite_wrapper_table($pagi_start, $pagi_current)
{
	global $maindb;

	$xcount = ((($pagi_current-1) * 30) + 1);

	$usrres = mysqli_query($maindb, "SELECT * FROM cb_tweet_invite_wrapper ORDER BY tweet_invite_wrapper ASC LIMIT $pagi_start, 30");

	while ($blog_detail = mysqli_fetch_array($usrres)) {

		echo '<tr>
                          <td class="text-id">' . $xcount . '</td>
                          <td class="text-checkbox"><input type="checkbox" value="' . $blog_detail['entry_id'] . '" name="select_name[ ]"> </td>
              		<td class="table-text-name">
                              <div class="table-text-name-limit" style="text-overflow: ellipsis-word; -o-text-overflow: ellipsis-word; -icab-text-overflow: ellipsis-word; -khtml-text-overflow: ellipsis-word; -moz-text-overflow: ellipsis-word; -webkit-text-overflow: ellipsis-word;" title="' . $blog_detail['tweet_invite_wrapper'] . '" align="left">' . $blog_detail['tweet_invite_wrapper'] . '</div>
                            </td>';
		echo '</tr>	';

	$xcount++;

	}

       // Build pagination
       $sql = "SELECT COUNT(entry_id) FROM cb_tweet_invite_wrapper";
       $rs_result = mysqli_query($sql, $maindb);
       $row = mysqli_fetch_row($rs_result);
       $total_records = $row[0];
       $total_pages = ceil($total_records / 30);

	echo '</tbody>
                     </table>';

		 echo '<div class="container-pagination">
           		<ul class="pagination">';
            		
                     if($total_pages > 1){ 

                     	if($pagi_current > 1){ 
					$laquo = ($pagi_current - 1);
     					echo '<li><a href="invite_wrapper.php?page=' . $laquo . '">&laquo;</a></li>';
                     	} 
				else {
     					echo '<li class="disabled"><a href="invite_wrapper.php?page=1">&laquo;</a></li>';
                     	}

       			for ($i=1; $i<=$total_pages; $i++) {
                     		if($pagi_current == $i){ 
       					echo '<li class="active"><a href="invite_wrapper.php?page=' . $i . '">' . $i . ' <span class="sr-only">(current)</span></a></li>';
                     		} 
					else {
       					echo '<li><a href="invite_wrapper.php?page=' . $i . '">' . $i . '</a></li>';
                     		}
        			}; 
					
                     	if($pagi_current < $total_pages){ 
					$raquo = ($i - 1);
     					echo '<li><a href="invite_wrapper.php?page=' . $raquo . '">&raquo;</a></li></ul></div>';
                     	} 
				else {
     					echo '<li class="disabled"><a href="#">&raquo;</a></li></ul></div>';
                     	}

                     } 
			else {
     				echo '<li class="disabled"><a href="#">&laquo;</a></li>';
       			echo '<li class="active"><a href="invite_wrapper.php?page=1">1 <span class="sr-only">(current)</span></a></li>';
     				echo '<li class="disabled"><a href="#">&raquo;</a></li></ul></div>';
                     }
}


////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function build_twitter_post_table($pagi_start, $pagi_current)
{
	global $maindb;

	$xcount = ((($pagi_current-1) * 30) + 1);

	$usrres = mysqli_query($maindb, "SELECT * FROM cb_content_twitter_post ORDER BY entry_id ASC LIMIT $pagi_start, 30");

	while ($blog_detail = mysqli_fetch_array($usrres)) {

		echo '<tr>
                          <td class="text-id">' . $xcount . '</td>
                          <td class="text-checkbox"><input type="checkbox" value="' . $blog_detail['entry_id'] . '" name="select_name[ ]"> </td>
              		<td class="table-text-name-longs">
                              <div class="table-text-name-limit-longs" style="text-overflow: ellipsis-word; -o-text-overflow: ellipsis-word; -icab-text-overflow: ellipsis-word; -khtml-text-overflow: ellipsis-word; -moz-text-overflow: ellipsis-word; -webkit-text-overflow: ellipsis-word;" title="' . $blog_detail['twitter_post'] . '" align="left">' . $blog_detail['twitter_post'] . '</div>
                            </td>
              		<td class="text-cron-logs">
                              <div align="left">' . $blog_detail['text_orientation'] . '</div>
                            </td>';
		echo '</tr>	';

	$xcount++;

	}

       // Build pagination
       $sql = "SELECT COUNT(entry_id) FROM cb_content_twitter_post";
       $rs_result = mysqli_query($sql, $maindb);
       $row = mysqli_fetch_row($rs_result);
       $total_records = $row[0];
       $total_pages = ceil($total_records / 30);

	echo '</tbody>
                     </table>';

		 echo '<div class="container-pagination">
           		<ul class="pagination">';
            		
                     if($total_pages > 1){ 

                     	if($pagi_current > 1){ 
					$laquo = ($pagi_current - 1);
     					echo '<li><a href="text_twitter.php?page=' . $laquo . '">&laquo;</a></li>';
                     	} 
				else {
     					echo '<li class="disabled"><a href="text_twitter.php?page=1">&laquo;</a></li>';
                     	}

       			for ($i=1; $i<=$total_pages; $i++) {
                     		if($pagi_current == $i){ 
       					echo '<li class="active"><a href="text_twitter.php?page=' . $i . '">' . $i . ' <span class="sr-only">(current)</span></a></li>';
                     		} 
					else {
       					echo '<li><a href="text_twitter.php?page=' . $i . '">' . $i . '</a></li>';
                     		}
        			}; 
					
                     	if($pagi_current < $total_pages){ 
					$raquo = ($i - 1);
     					echo '<li><a href="text_twitter.php?page=' . $raquo . '">&raquo;</a></li></ul></div>';
                     	} 
				else {
     					echo '<li class="disabled"><a href="#">&raquo;</a></li></ul></div>';
                     	}

                     } 
			else {
     				echo '<li class="disabled"><a href="#">&laquo;</a></li>';
       			echo '<li class="active"><a href="text_twitter.php?page=1">1 <span class="sr-only">(current)</span></a></li>';
     				echo '<li class="disabled"><a href="#">&raquo;</a></li></ul></div>';
                     }
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function build_tweet_hashtags_table($pagi_start, $pagi_current, $cam_site)
{
	global $maindb;

	$xcount = ((($pagi_current-1) * 30) + 1);

	$usrres = mysqli_query($maindb, "SELECT * FROM cb_tweet_hashtags ORDER BY tweet_hashtag, model_category ASC LIMIT $pagi_start, 30");

	while ($blog_detail = mysqli_fetch_array($usrres)) {

		// Select model ID
		$cntres = mysqli_query($maindb, "SELECT category_name FROM cb_categories WHERE entry_id='$blog_detail[model_category]' AND cam_site='$cam_site'");
		$model_detail = mysqli_fetch_assoc($cntres);

		echo '<tr>
                          <td class="text-id">' . $xcount . '</td>
                          <td class="text-checkbox"><input type="checkbox" value="' . $blog_detail['entry_id'] . '" name="select_name[ ]"> </td>
              		<td class="table-text-name">
                              <div class="table-text-name-limit" style="text-overflow: ellipsis-word; -o-text-overflow: ellipsis-word; -icab-text-overflow: ellipsis-word; -khtml-text-overflow: ellipsis-word; -moz-text-overflow: ellipsis-word; -webkit-text-overflow: ellipsis-word;" title="' . $blog_detail['tweet_hashtag'] . '" align="left">' . $blog_detail['tweet_hashtag'] . '</div>
                            </td>
              		<td class="table-text-name">
                              <div class="table-text-name-limit" style="text-overflow: ellipsis-word; -o-text-overflow: ellipsis-word; -icab-text-overflow: ellipsis-word; -khtml-text-overflow: ellipsis-word; -moz-text-overflow: ellipsis-word; -webkit-text-overflow: ellipsis-word;" title="' . $model_detail['category_name'] . '" align="left">' . $model_detail['category_name'] . '</div>
                            </td>';
		echo '</tr>	';

	$xcount++;

	}

       // Build pagination
       $sql = "SELECT COUNT(entry_id) FROM cb_tweet_hashtags";
       $rs_result = mysqli_query($sql, $maindb);
       $row = mysqli_fetch_row($rs_result);
       $total_records = $row[0];
       $total_pages = ceil($total_records / 30);

	echo '</tbody>
                     </table>';

		 echo '<div class="container-pagination">
           		<ul class="pagination">';
            		
                     if($total_pages > 1){ 

                     	if($pagi_current > 1){ 
					$laquo = ($pagi_current - 1);
     					echo '<li><a href="hashtags.php?page=' . $laquo . '">&laquo;</a></li>';
                     	} 
				else {
     					echo '<li class="disabled"><a href="hashtags.php?page=1">&laquo;</a></li>';
                     	}

       			for ($i=1; $i<=$total_pages; $i++) {
                     		if($pagi_current == $i){ 
       					echo '<li class="active"><a href="hashtags.php?page=' . $i . '">' . $i . ' <span class="sr-only">(current)</span></a></li>';
                     		} 
					else {
       					echo '<li><a href="hashtags.php?page=' . $i . '">' . $i . '</a></li>';
                     		}
        			}; 
					
                     	if($pagi_current < $total_pages){ 
					$raquo = ($i - 1);
     					echo '<li><a href="hashtags.php?page=' . $raquo . '">&raquo;</a></li></ul></div>';
                     	} 
				else {
     					echo '<li class="disabled"><a href="#">&raquo;</a></li></ul></div>';
                     	}

                     } 
			else {
     				echo '<li class="disabled"><a href="#">&laquo;</a></li>';
       			echo '<li class="active"><a href="hashtags.php?page=1">1 <span class="sr-only">(current)</span></a></li>';
     				echo '<li class="disabled"><a href="#">&raquo;</a></li></ul></div>';
                     }
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function build_gallery_names_table($pagi_start, $pagi_current)
{
	global $maindb;
	$xcount = ((($pagi_current-1) * 30) + 1);

	$usrres = mysqli_query($maindb, "SELECT * FROM cb_content_blog_names ORDER BY entry_id ASC LIMIT $pagi_start, 30");

	while ($blog_detail = mysqli_fetch_array($usrres)) {

		echo '<tr>
                          <td class="text-id">' . $xcount . '</td>
                          <td class="text-checkbox"><input type="checkbox" value="' . $blog_detail['entry_id'] . '" name="select_name[ ]"> </td>
              		<td class="table-text-name">
                              <div class="table-text-name-limit" style="text-overflow: ellipsis-word; -o-text-overflow: ellipsis-word; -icab-text-overflow: ellipsis-word; -khtml-text-overflow: ellipsis-word; -moz-text-overflow: ellipsis-word; -webkit-text-overflow: ellipsis-word;" title="' . $blog_detail['blog_names'] . '" align="left">' . $blog_detail['blog_names'] . '</div>
                            </td>
              		<td class="table-text-name">
                              <div class="table-text-name-limit" style="text-overflow: ellipsis-word; -o-text-overflow: ellipsis-word; -icab-text-overflow: ellipsis-word; -khtml-text-overflow: ellipsis-word; -moz-text-overflow: ellipsis-word; -webkit-text-overflow: ellipsis-word;" title="' . $blog_detail['blog_titles'] . '" align="left">' . $blog_detail['blog_titles'] . '</div>
                            </td>
              		<td class="text-cron-logs">
                              <div align="left">' . $blog_detail['text_orientation'] . '</div>
                            </td>';
		echo '</tr>	';

	$xcount++;

	}

       // Build pagination
       $sql = "SELECT COUNT(entry_id) FROM cb_content_blog_names";
       $rs_result = mysqli_query($sql, $maindb);
       $row = mysqli_fetch_row($rs_result);
       $total_records = $row[0];
       $total_pages = ceil($total_records / 30);

	echo '</tbody>
                     </table>';

		 echo '<div class="container-pagination">
           		<ul class="pagination">';
            		
                     if($total_pages > 1){ 

                     	if($pagi_current > 1){ 
					$laquo = ($pagi_current - 1);
     					echo '<li><a href="text_gallery_names.php?page=' . $laquo . '">&laquo;</a></li>';
                     	} 
				else {
     					echo '<li class="disabled"><a href="text_gallery_names.php?page=1">&laquo;</a></li>';
                     	}

       			for ($i=1; $i<=$total_pages; $i++) {
                     		if($pagi_current == $i){ 
       					echo '<li class="active"><a href="text_gallery_names.php?page=' . $i . '">' . $i . ' <span class="sr-only">(current)</span></a></li>';
                     		} 
					else {
       					echo '<li><a href="text_gallery_names.php?page=' . $i . '">' . $i . '</a></li>';
                     		}
        			}; 
					
                     	if($pagi_current < $total_pages){ 
					$raquo = ($i - 1);
     					echo '<li><a href="text_gallery_names.php?page=' . $raquo . '">&raquo;</a></li></ul></div>';
                     	} 
				else {
     					echo '<li class="disabled"><a href="#">&raquo;</a></li></ul></div>';
                     	}

                     } 
			else {
     				echo '<li class="disabled"><a href="#">&laquo;</a></li>';
       			echo '<li class="active"><a href="text_gallery_names.php?page=1">1 <span class="sr-only">(current)</span></a></li>';
     				echo '<li class="disabled"><a href="#">&raquo;</a></li></ul></div>';
                     }
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function build_gallery_content_table($pagi_start, $pagi_current)
{
	global $maindb;
	$xcount = ((($pagi_current-1) * 30) + 1);

	$usrres = mysqli_query($maindb, "SELECT * FROM cb_content_post_content ORDER BY entry_id ASC LIMIT $pagi_start, 30");

	while ($blog_detail = mysqli_fetch_array($usrres)) {

		echo '<tr>
                          <td class="text-id">' . $xcount . '</td>
                          <td class="text-checkbox"><input type="checkbox" value="' . $blog_detail['entry_id'] . '" name="select_name[ ]"> </td>
              		<td class="table-text-name-longs">
                              <div class="table-text-name-limit-longs" style="text-overflow: ellipsis-word; -o-text-overflow: ellipsis-word; -icab-text-overflow: ellipsis-word; -khtml-text-overflow: ellipsis-word; -moz-text-overflow: ellipsis-word; -webkit-text-overflow: ellipsis-word;" title="' . $blog_detail['post_content'] . '" align="left">' . $blog_detail['post_content'] . '</div>
                            </td>
              		<td class="text-cron-logs">
                              <div align="left">' . $blog_detail['text_orientation'] . '</div>
                            </td>';
		echo '</tr>	';

	$xcount++;

	}

       // Build pagination
       $sql = "SELECT COUNT(entry_id) FROM cb_content_post_content";
       $rs_result = mysqli_query($sql, $maindb);
       $row = mysqli_fetch_row($rs_result);
       $total_records = $row[0];
       $total_pages = ceil($total_records / 30);

	echo '</tbody>
                     </table>';

		 echo '<div class="container-pagination">
           		<ul class="pagination">';
            		
                     if($total_pages > 1){ 

                     	if($pagi_current > 1){ 
					$laquo = ($pagi_current - 1);
     					echo '<li><a href="text_gallery_content.php?page=' . $laquo . '">&laquo;</a></li>';
                     	} 
				else {
     					echo '<li class="disabled"><a href="text_gallery_content.php?page=1">&laquo;</a></li>';
                     	}

       			for ($i=1; $i<=$total_pages; $i++) {
                     		if($pagi_current == $i){ 
       					echo '<li class="active"><a href="text_gallery_content.php?page=' . $i . '">' . $i . ' <span class="sr-only">(current)</span></a></li>';
                     		} 
					else {
       					echo '<li><a href="text_gallery_content.php?page=' . $i . '">' . $i . '</a></li>';
                     		}
        			}; 
					
                     	if($pagi_current < $total_pages){ 
					$raquo = ($i - 1);
     					echo '<li><a href="text_gallery_content.php?page=' . $raquo . '">&raquo;</a></li></ul></div>';
                     	} 
				else {
     					echo '<li class="disabled"><a href="#">&raquo;</a></li></ul></div>';
                     	}

                     } 
			else {
     				echo '<li class="disabled"><a href="#">&laquo;</a></li>';
       			echo '<li class="active"><a href="text_gallery_content.php?page=1">1 <span class="sr-only">(current)</span></a></li>';
     				echo '<li class="disabled"><a href="#">&raquo;</a></li></ul></div>';
                     }
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function build_fetch_tweet_by_model_table($pagi_start, $pagi_current)
{
	global $maindb;
	$xcount = ((($pagi_current-1) * 20) + 1);

	$usrres = mysqli_query($maindb, "SELECT * FROM cb_tweet_by_models ORDER BY model_name ASC LIMIT $pagi_start, 20");

	while ($blog_detail = mysqli_fetch_array($usrres)) {

		// Select model ID
		$cntres = mysqli_query($maindb, "SELECT entry_id FROM cb_aggregator_content WHERE model_name='$blog_detail[model_name]'");
		$model_detail = mysqli_fetch_assoc($cntres);

		// Set website status
		if ($cntres && mysqli_num_rows($cntres) > 0) {
			$model_status = '<span class="glyphicon glyphicon-ok" style="color:green;"></span>';
		}
		else {
			$model_status = '<span class="glyphicon glyphicon-warning-sign" data-container="body" data-html="text" data-toggle="popover" data-trigger="hover" data-content="That model was not fetched by the aggregator yet, you could wait or select it and fetch it right now." style="color:#cc6600;"></span>';
		}

		echo '<tr>
                          <td class="text-id">' . $xcount . '</td>
                          <td class="text-checkbox"><input type="checkbox" value="' . $blog_detail['entry_id'] . '" name="select_name[ ]"> </td>
              		<td class="table-text-name">
                              <div class="table-text-name-limit" align="center">' . $model_status . '</div>
                            </td>
              		<td class="table-text-name">
                              <div class="table-text-name-limit" style="text-overflow: ellipsis-word; -o-text-overflow: ellipsis-word; -icab-text-overflow: ellipsis-word; -khtml-text-overflow: ellipsis-word; -moz-text-overflow: ellipsis-word; -webkit-text-overflow: ellipsis-word;" title="' . $blog_detail['model_name'] . '" align="left">' . $blog_detail['model_name'] . '</div>
                            </td>';
		echo '</tr>	';

	$xcount++;

	}

       // Build pagination
       $sql = "SELECT COUNT(entry_id) FROM cb_tweet_by_models";
       $rs_result = mysqli_query($sql, $maindb);
       $row = mysqli_fetch_row($rs_result);
       $total_records = $row[0];
       $total_pages = ceil($total_records / 20);

	echo '</tbody>
                     </table>';

		 echo '<div class="container-pagination">
           		<ul class="pagination">';
            		
                     if($total_pages > 1){ 

                     	if($pagi_current > 1){ 
					$laquo = ($pagi_current - 1);
     					echo '<li><a href="tweet_by_models.php?pages=' . $laquo . '">&laquo;</a></li>';
                     	} 
				else {
     					echo '<li class="disabled"><a href="tweet_by_models.php?pages=1">&laquo;</a></li>';
                     	}

       			for ($i=1; $i<=$total_pages; $i++) {
                     		if($pagi_current == $i){ 
       					echo '<li class="active"><a href="tweet_by_models.php?pages=' . $i . '">' . $i . ' <span class="sr-only">(current)</span></a></li>';
                     		} 
					else {
       					echo '<li><a href="tweet_by_models.php?pages=' . $i . '">' . $i . '</a></li>';
                     		}
        			}; 
					
                     	if($pagi_current < $total_pages){ 
					$raquo = ($i - 1);
     					echo '<li><a href="tweet_by_models.php?pages=' . $raquo . '">&raquo;</a></li></ul></div>';
                     	} 
				else {
     					echo '<li class="disabled"><a href="#">&raquo;</a></li></ul></div>';
                     	}

                     } 
			else {
     				echo '<li class="disabled"><a href="#">&laquo;</a></li>';
       			echo '<li class="active"><a href="tweet_by_models.php?pages=1">1 <span class="sr-only">(current)</span></a></li>';
     				echo '<li class="disabled"><a href="#">&raquo;</a></li></ul></div>';
                     }
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function build_delete_tweet_by_model_table($pagi_start, $pagi_current)
{
	global $maindb;
	$xcount = ((($pagi_current-1) * 20) + 1);

	$usrres = mysqli_query($maindb, "SELECT * FROM cb_tweet_by_models ORDER BY model_name ASC LIMIT $pagi_start, 20");

	while ($blog_detail = mysqli_fetch_array($usrres)) {

		echo '<tr>
                          <td class="text-id">' . $xcount . '</td>
                          <td class="text-checkbox"><input type="checkbox" value="' . $blog_detail['entry_id'] . '" name="select_model_name[ ]"> </td>
              		<td class="table-text-name">
                              <div class="table-text-name-limit" style="text-overflow: ellipsis-word; -o-text-overflow: ellipsis-word; -icab-text-overflow: ellipsis-word; -khtml-text-overflow: ellipsis-word; -moz-text-overflow: ellipsis-word; -webkit-text-overflow: ellipsis-word;" title="' . $blog_detail['model_name'] . '" align="left">' . $blog_detail['model_name'] . '</div>
                            </td>';
		echo '</tr>	';

	$xcount++;

	}

       // Build pagination
       $sql = "SELECT COUNT(entry_id) FROM cb_tweet_by_models";
       $rs_result = mysqli_query($sql, $maindb);
       $row = mysqli_fetch_row($rs_result);
       $total_records = $row[0];
       $total_pages = ceil($total_records / 20);

	echo '</tbody>
                     </table>';

		 echo '<div class="container-pagination">
           		<ul class="pagination">';
            		
                     if($total_pages > 1){ 

                     	if($pagi_current > 1){ 
					$laquo = ($pagi_current - 1);
     					echo '<li><a href="tweet_by_models.php?page=' . $laquo . '">&laquo;</a></li>';
                     	} 
				else {
     					echo '<li class="disabled"><a href="tweet_by_models.php?page=1">&laquo;</a></li>';
                     	}

       			for ($i=1; $i<=$total_pages; $i++) {
                     		if($pagi_current == $i){ 
       					echo '<li class="active"><a href="tweet_by_models.php?page=' . $i . '">' . $i . ' <span class="sr-only">(current)</span></a></li>';
                     		} 
					else {
       					echo '<li><a href="tweet_by_models.php?page=' . $i . '">' . $i . '</a></li>';
                     		}
        			}; 
					
                     	if($pagi_current < $total_pages){ 
					$raquo = ($i - 1);
     					echo '<li><a href="tweet_by_models.php?page=' . $raquo . '">&raquo;</a></li></ul></div>';
                     	} 
				else {
     					echo '<li class="disabled"><a href="#">&raquo;</a></li></ul></div>';
                     	}

                     } 
			else {
     				echo '<li class="disabled"><a href="#">&laquo;</a></li>';
       			echo '<li class="active"><a href="tweet_by_models.php?page=1">1 <span class="sr-only">(current)</span></a></li>';
     				echo '<li class="disabled"><a href="#">&raquo;</a></li></ul></div>';
                     }
}

?>