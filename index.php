<?php

// Required files
require_once 'cb-builder/cb.header.php';
require_once WPBD_PATH . '/theme/' . $theme_detail['select_theme'] . '/index.php';

// Set cache
if ( $theme_detail['cache_index'] == 1 ) {
	$cache_page = ob_get_contents();
	file_put_contents($cache_file, $cache_page);
}

?>