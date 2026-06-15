<?php

// Set display errors
error_reporting(0);

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_merge_streamate_xml($is_multi)
{
	// Set path
	$xml_path_1 = dirname(__FILE__) . '/temp/online_1.xml';
	$xml_path_2 = dirname(__FILE__) . '/temp/online_2.xml';
	$xml_path_3 = dirname(__FILE__) . '/temp/online_3.xml';
	$merged_file = dirname(__FILE__) . '/temp/merged.xml';

	// Delete
	unlink($xml_path_1);
	unlink($xml_path_2);
	unlink($xml_path_3);
	unlink($merged_file);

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
       <Gender>f,ff,mf</Gender>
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

	// Parse XML file
	$xml = simplexml_load_string($result);
	$data = $xml->AvailablePerformers;
	$performers = $data->Performer;

	if (isset($performers['Name'])){

		// Save file
		file_put_contents($xml_path_1, $result);
	}

	echo "\n=================================\n";
	echo "[2] - Fetching: $url \n";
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
       <Gender>m,mm</Gender>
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

	// Parse XML file
	$xml = simplexml_load_string($result);
	$data = $xml->AvailablePerformers;
	$performers = $data->Performer;

	if (isset($performers['Name'])){

		// Save file
		file_put_contents($xml_path_2, $result);
	}

	echo "\n=================================\n";
	echo "[3] - Fetching: $url \n";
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

	// Parse XML file
	$xml = simplexml_load_string($result);
	$data = $xml->AvailablePerformers;
	$performers = $data->Performer;

	if (isset($performers['Name'])){

		// Save file
		file_put_contents($xml_path_3, $result);
	}

	// Validate
	if(!file_exists($xml_path_1) || !file_exists($xml_path_2) || !file_exists($xml_path_3)){

		echo "Streamate API unreachable\n";
     		return false;
	}

	// Merge the XML feeds
	$doc1 = new DOMDocument();
	$doc1->load(dirname(__FILE__) . '/temp/online_1.xml');

	$doc2 = new DOMDocument();
	$doc2->load(dirname(__FILE__) . '/temp/online_2.xml');

	// Get 'AvailablePerformers' element of document 1
	$res1 = $doc1->getElementsByTagName('AvailablePerformers')->item(0);

	// Iterate over 'Performer' elements of document 2
	$items2 = $doc2->getElementsByTagName('Performer');
	for ($i = 0; $i < $items2->length; $i ++) {

    		$item2 = $items2->item($i);

    		// Import/copy item from document 2 to document 1
    		$item1 = $doc1->importNode($item2, true);

    		// Append imported item to document 1 'Performer' element
    		$res1->appendChild($item1);
	}

	// Save file
	$doc1->save($merged_file);

	// Merge the XML feeds
	$doc1 = new DOMDocument();
	$doc1->load(dirname(__FILE__) . '/temp/merged.xml');

	$doc2 = new DOMDocument();
	$doc2->load(dirname(__FILE__) . '/temp/online_3.xml');

	// Get 'AvailablePerformers' element of document 1
	$res1 = $doc1->getElementsByTagName('AvailablePerformers')->item(0);

	// Iterate over 'Performer' elements of document 2
	$items2 = $doc2->getElementsByTagName('Performer');
	for ($i = 0; $i < $items2->length; $i ++) {

    		$item2 = $items2->item($i);

    		// Import/copy item from document 2 to document 1
    		$item1 = $doc1->importNode($item2, true);

    		// Append imported item to document 1 'Performer' element
    		$res1->appendChild($item1);
	}

	if ($is_multi == 1){

		// Save file
		$path_to_file = dirname(dirname(dirname(__FILE__))) . '/data/online_5.xml';
	}
	else {
		// Save file
		$path_to_file = dirname(dirname(dirname(__FILE__))) . '/data/online.xml';
	}

	$doc1->save($path_to_file);

	if (!file_exists($path_to_file)){

		echo "\n=================================\n";
		echo "Error - Updating Streamate file\n";
		echo "=================================\n";

		return false;
	}

	return true;
}

?>