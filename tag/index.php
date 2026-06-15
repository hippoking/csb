<?php

// Required files
require_once 'cb.header.php';
require_once WPBD_PATH . '/theme/' . $theme_detail['select_theme'] . '/tag/index.php';

// Set cache
if ($settings_detail_mu['cache_tag'] == 1){
	$cache_page = ob_get_contents();
	file_put_contents($cache_file, $cache_page);
}

?>