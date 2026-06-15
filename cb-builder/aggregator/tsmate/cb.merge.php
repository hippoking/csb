<?php

// Set display errors
error_reporting(0);

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_merge_tsmate_xml($is_multi)
{
	// API Url
	$url = 'http://affiliate.streamate.com/SMLive/SMLResult.xml';

	echo "\n=================================\n";
	echo "[1] - Fetching: $url \n";
	echo "=================================\n";

	$curlData = '<?xml version="1.0" encoding="UTF-8"?>
	<SMLQuery>
	<Options MaxResults="500" />
	<AvailablePerformers Exact="true">
	<Include>
       <Descriptions />
       <Country/>
	<Media>staticbiopic</Media>
	</Include>
	<Constraints>
	<PublicProfile />
	<StreamType>live</StreamType>
       <Gender>shm,tm2f,tf2m</Gender>
	</Constraints>
	</AvailablePerformers>
	</SMLQuery>';

	$curl = curl_init();
	curl_setopt($curl, CURLOPT_URL, $url);
	curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($curl, CURLOPT_TIMEOUT, 45);
	curl_setopt($curl, CURLOPT_HTTPHEADER, array (
	'Content-Type: application/xml; charset=utf-8',
	));
	curl_setopt ($curl, CURLOPT_POST, 1);
	curl_setopt ($curl, CURLOPT_POSTFIELDS, $curlData);
	$result = curl_exec($curl);
	$info = curl_getinfo($curl, CURLINFO_HTTP_CODE);
	$code = $info;
	curl_close ($curl);

	if($code != 200){
		echo "Tsmate API unreachable\n";
     		return false;
	}

	// Parse XML file
	$xml = simplexml_load_string($result);
	$data = $xml->AvailablePerformers;
	$performers = $data->Performer;

	if ($is_multi == 1){

		// Save file
		$path_to_file = dirname(dirname(dirname(__FILE__))) . '/data/online_9.xml';
	}
	else {
		// Save file
		$path_to_file = dirname(dirname(dirname(__FILE__))) . '/data/online.xml';
	}

	if (isset($performers['Name'])){

		// Save file
		file_put_contents($path_to_file, $result);
	}

	if (!file_exists($path_to_file)){

		echo "\n=================================\n";
		echo "Error - Updating Tsmate file\n";
		echo "=================================\n";

		return false;
	}

	return true;
}

?>