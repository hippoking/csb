<?php

// Set display errors
error_reporting(0);
ini_set('max_execution_time', 60);

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_fetch_new_version($url) 
{
   	$ch = curl_init();
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
     	curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 25);
	curl_setopt($ch, CURLOPT_TIMEOUT, 30);
	curl_setopt($ch, CURLOPT_USERAGENT, "BLUE_DOGS"); 
	curl_setopt($ch, CURLOPT_VERBOSE, 0);
   	curl_setopt($ch, CURLOPT_URL, $url);   
	$result = curl_exec($ch);
	$info = curl_getinfo($ch, CURLINFO_HTTP_CODE);
	$code = $info;
	curl_close ($ch);
	
	return array( 'code' => $code, 'data' => $result);
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_update_version($versions) 
{
	$current_version = cb_get_version();
	if(empty($current_version)){
		echo '<p>Current version not found</p>';
		return false;
	}

    	echo '<p>CURRENT VERSION: ' . $current_version . '</p>';
	echo '<p>Reading Current Releases List</p>';

	$version_list = explode("\n", $versions);

	foreach ($version_list as $version){

		if ( $version > $current_version) {
			echo '<p>New Update Found: v' . $version . '</p>';
			$found = true;
			
			// Download The File If We Do Not Have It
			if ( !is_file( WPBD_PATH . '/updates/CSB-' . $version . '.zip' )) {

				echo '<p>Downloading New Update</p>';

				// Fetch new zip
				$new_update = file_get_contents('http://www.roboscripts.net/updates/csb/files/CSB-' . $version . '.zip');

				// Validate if folder exists
				if ( !is_dir( WPBD_PATH . '/updates/' ) ) {
					mkdir ( WPBD_PATH . '/updates/' );
				}

				// Validate if was downloaded
				$dl_handler = fopen(WPBD_PATH . '/updates/CSB-' . $version . '.zip', 'w');
				if ( !fwrite($dl_handler, $new_update) ) { 
					echo '<p>Could not save new update. Operation aborted.</p>'; 
					return false; 
				}

				fclose($dl_handler);

				echo '<p>Update Downloaded And Saved</p>';

			} 
			else {
				echo '<p>Update already downloaded.</p>';	
			}

			// If do update
			if ($_GET['doUpdate'] == true) {

				//  Open The File And Do Stuff
				$zip_handle = zip_open(WPBD_PATH . '/updates/CSB-' . $version . '.zip');

				echo '<ul>';

				while ($items = zip_read($zip_handle) ){

					$this_file_name = zip_entry_name($items);
					$this_file_dir = dirname($this_file_name);
					
					// Continue if its not a file
					if ( substr($this_file_name,-1,1) == '/') continue;
					
	
					// Make the directory if we need to...
					if ( !is_dir( WPBD_PATH . '/' . $this_file_dir ) )
{
						 mkdir( WPBD_PATH . '/' . $this_file_dir );
						 echo '<li>Created Directory ' . $this_file_dir.'</li>';
					}
					
					// Overwrite the file
					if ( !is_dir( WPBD_PATH . '/' . $this_file_name ) ) {

						echo '<li>' . $this_file_name . '...........';

						$contents = zip_entry_read($items, zip_entry_filesize($items));
						$contents = str_replace("\r\n", "\n", $contents);
						$update_this = '';
						
						// If we need to run commands, then do it.
						if ( $this_file_name == 'upgrade.php' )
{
							$upgrade_exec = fopen ('upgrade.php','w');
							fwrite($upgrade_exec, $contents);
							fclose($upgrade_exec);
							include ('upgrade.php');
							unlink('upgrade.php');

							echo' EXECUTED</li>';
						}
						else {
							$update_this = fopen(WPBD_PATH . '/' . $this_file_name, 'w');
							fwrite($update_this, $contents);
							fclose($update_this);
							unset($contents);
							echo' UPDATED</li>';
						}
					}
				}
				echo '</ul>';
				$updated = TRUE;
			}
			else {
				echo '<p>Changelog:&nbsp; <a href="http://www.roboscripts.net/updates/csb/logs/changelog-' . $version . '.txt" target="_blank">View New Features</a></p>';
				echo '<p>Update ready:&nbsp; <a href="?doUpdate=true" class="btn btn-custom-blue" role="button">Install Now?</a></p>';
			}
			break;
		}
	}
	
	if ($updated == true){
		cb_do_update_version($version);
		echo '<p class="success">&raquo; CSB Updated to v' . $version . '</p>';
	}
	else if ($found != true) {
		echo '<p>&raquo; No update is available.</p>';
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_get_latest_version() 
{
	// URL
	$url = 'http://www.roboscripts.net/updates/csb/current-release-versions.txt';

	// Check for new updates
	$result = cb_fetch_new_version($url);
	$code = $result['code'];
	$get_versions = $result['data'];

	if($code != 200 || empty($get_versions)){
		echo "Not updates found\n";
		return false;
	}

	// Run The updater
	cb_update_version($get_versions);
}

?>