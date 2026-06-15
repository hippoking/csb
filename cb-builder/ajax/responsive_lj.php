<?php

// Set display errors
error_reporting(0);

// Set parameters
$program_type = $_GET['p'];
$model_name = $_GET['n']; 
$affid = $_GET['a'];
$model_category = $_GET['c'];
$cam_site = $_GET['s'];

// Set variables
switch($cam_site){
case '10':
	$promo_site = 'cmb';
	break;
case '11':
	$promo_site = 'myt';
	break;
case '12':
	$promo_site = 'mtc';
	break;
case '13':
	$promo_site = 'las';
	break;
default:
	$promo_site = 'jasmin';
	break;
}

?>

                 // Get screen res
                 var screenWidth = window.screen.width,
                 screenHeight = window.screen.height;

                 // Set width & height
		   if (screenWidth <= 239){
                    width = '200';
                    height = '113';
		   }
		   else if (screenWidth >= 240 && screenWidth <= 319){
                    width = '200';
                    height = '113';
		   }
		   else if (screenWidth >= 320 && screenWidth <= 359){
                    width = '270';
                    height = '152';
		   }
		   else if (screenWidth >= 360 && screenWidth <= 599){
                    width = '310';
                    height = '174';
		   }
		   else if (screenWidth >= 600 && screenWidth <= 767){
                    width = '500';
                    height = '281';
		   }
		   else if (screenWidth >= 768 && screenWidth <= 899){
                    width = '670';
                    height = '377';
		   }
		   else if (screenWidth >= 900 && screenWidth <= 1023){
                    width = '800';
                    height = '450';
		   }
		   else if (screenWidth == 1024){
                    width = '800';
                    height = '450';
		   }
		   else if (screenWidth >= 1025){
                    width = '960';
                    height = '540';
		   }

		   // Build URL
                 x = '//pto.awecr.com/live_feeds/script_basic_livefeed.php?performerId=<?php echo $model_name; ?>&performerList=&forcedPerformer=1&width=' + width + '&height=' + height + '&chatMode=always&bgColor=&site=<?php echo $promo_site; ?>&cobrandId=&psId=<?php echo $affid; ?>&psTool=202_1&psProgram=<?php echo $program_type; ?>&campaignId=&category=<?php echo $model_category; ?>&muted=0&subAffId={SUBAFFID}';

		   // Output iframe
                 document.write("<script type='text/javascript' src='"+ x + "'><\/scr" + "ipt>");





