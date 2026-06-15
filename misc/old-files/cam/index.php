<?php

// Required files
require_once 'cb.header.php';
require_once WPBD_PATH . '/theme/' . $theme_detail['select_theme'] . '/gallery/index.php';

// Set cache
if ( $theme_detail['cache_gallery'] == 1 ) {
	$cache_page = ob_get_contents();
	file_put_contents($cache_file, $cache_page);
}

?>
