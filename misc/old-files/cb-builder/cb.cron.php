#!/usr/local/bin/php
<?php

error_reporting(0);

// Required files
require_once 'cb.init.php';
require_once WPBD_PATH . '/includes/admin_generic.php';
require_once WPBD_PATH . '/cb.config.php';
require_once WPBD_PATH . '/cb.multi.php';

// Validate license
if(!$main_domain = cb_validate_license()){
	exit(0);
}

////////////////////////////////////////////////////////////////////////////////////
//                         (*) Run the cb.content.php script                      //
////////////////////////////////////////////////////////////////////////////////////

echo "\n=================================\n";
echo "[1] - Running: cb.content.php\n";
echo "=================================\n";

// Required file
require_once 'cb.content.php';

// Start cron log
cb_start_cron('cb.content.php');

// Run the function
build_text_content('blog_names');
build_text_content('post_content');
build_text_content('clicked_links');
build_text_content('twitter_post');

// End cron log
cb_end_cron('cb.content.php');

////////////////////////////////////////////////////////////////////////////////////
//                         (*) Run the cb.online.php script                       //
////////////////////////////////////////////////////////////////////////////////////

if (!IS_MULTI){

	echo "\n=================================\n";
	echo "[2] - Running: cb.online.php\n";
	echo "=================================\n";

	// Set aggregator path
	global $maindb;
	$data = cb_set_online_path($maindb);
	$online_path = $data['online_path'];
	$cam_site = $data['cam_site'];

	// Validate cam site
	if ($cam_site != 4){

		// Required file
		require_once $online_path;

		// Start cron log
		cb_start_cron('cb.online.php');

		// Run the function
		get_online_models();

		// End cron log
		cb_end_cron('cb.online.php');
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                         (*) Run the cb.cleaner.php script                      //
////////////////////////////////////////////////////////////////////////////////////

echo "\n=================================\n";
echo "[3] - Running: cb.cleaner.php\n";
echo "=================================\n";

// Validate cam site
if (!IS_MULTI && $cam_site == 1){

	// Required file
	require_once 'cb.cleaner.php';

	// Run the function
	cb_clean_database();
}
else {
	// Required file
	require_once 'cb.cleaner.php';

	// Run the function
	cb_clean_database();

}

////////////////////////////////////////////////////////////////////////////////////
//                         (*) Run the cb.cache.php script                        //
////////////////////////////////////////////////////////////////////////////////////

echo "\n=================================\n";
echo "[4] - Running: cb.cache.php\n";
echo "=================================\n";

// Required file
require_once 'cb.cache.php';

// Run the function
cb_clean_cache();

////////////////////////////////////////////////////////////////////////////////////
//                         (*) Run the cb.backup.php script                       //
////////////////////////////////////////////////////////////////////////////////////

echo "\n=================================\n";
echo "[5] - Running: cb.backup.php\n";
echo "=================================\n";

// Validate cam site
if ($cam_site == 1){

	// Required file
	require_once 'cb.backup.php';

	// Run the function
	cb_delete_backup_files();
}

exit(0);

?>