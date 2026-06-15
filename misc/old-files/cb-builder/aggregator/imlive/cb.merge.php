<?php

// Set display errors
error_reporting(0);

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_array_not_unique($raw_array) 
{
    	$dupes = array();
    	natcasesort($raw_array);
    	reset($raw_array);

    	$old_key   = NULL;
    	$old_value = NULL;
    	foreach ($raw_array as $key => $value) {
        	if ($value === NULL) { continue; }
        	if (strcasecmp($old_value, $value) === 0) {
            		$dupes[$old_key] = $old_value;
            		$dupes[$key] = $value;
        	}
        	$old_value = $value;
        	$old_key = $key;
    	} 
	return $dupes;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_remove_duplicate_xml($is_multi)
{
	// Get file
	$path_to_file = dirname(__FILE__) . '/temp/online.xml';
	$result = file_get_contents($path_to_file);

	// Parse XML file
	$xml = simplexml_load_string($result);
	$performers = $xml->Host;

	// Loop array
	if (isset($performers['NickName'])){
		foreach($performers as $items){
			$model_bio_name[] = $items['NickName'];
		}
	}

	// Convert to array
	$json_string = json_encode($model_bio_name);    
	$result_array = json_decode($json_string, TRUE);
	foreach($result_array as $items){
		$lists[] = $items[0];
	}

	// Remove duplicates from array
	$un = cb_array_not_unique($lists);
	$un = array_unique($un);
	sort($un);

	// Remove duplicates from xml
	$xml = new SimpleXMLElement($path_to_file, NULL, TRUE);

	foreach ($un as $id){

		$node = $xml->xpath( "//Host[@NickName='$id']" );
		$qty = count($node);
		$total_del = $qty - 1;

		for($c = 0; $c < $total_del; $c++){
			unset($node[$c][0]);
		}
	}
	
	// Save file
       $result = $xml->saveXML();

	if ($is_multi == 1){

		// Save file
		$path_to_file = dirname(dirname(dirname(__FILE__))) . '/data/online_4.xml';
	}
	else {
		// Save file
		$path_to_file = dirname(dirname(dirname(__FILE__))) . '/data/online.xml';
	}

	// Save file
	file_put_contents($path_to_file, $result);

	if (!file_exists($path_to_file)){

		echo "\n=================================\n";
		echo "Error - Removing duplicate Imlive file\n";
		echo "=================================\n";

		if ($is_multi == 1){

			// Copy xml
			copy(dirname(__FILE__) . '/temp/online.xml', dirname(dirname(dirname(__FILE__))) . '/data/online_4.xml');
		}
		else {
			// Copy xml
			copy(dirname(__FILE__) . '/temp/online.xml', dirname(dirname(dirname(__FILE__))) . '/data/online.xml');
		}

		return false;
	}

	return true;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_merge_imlive_xml($affiliate_id, $program_type, $is_multi)
{
	// Set path
	$xml_path_1 = dirname(__FILE__) . '/temp/online_1.xml';
	$xml_path_2 = dirname(__FILE__) . '/temp/online_2.xml';
	$xml_path_3 = dirname(__FILE__) . '/temp/online_3.xml';
	$xml_path_4 = dirname(__FILE__) . '/temp/online_4.xml';
	$merged_file_1 = dirname(__FILE__) . '/temp/merged_1.xml';
	$merged_file_2 = dirname(__FILE__) . '/temp/merged_2.xml';

	// Delete
	unlink($xml_path_1);
	unlink($xml_path_2);
	unlink($xml_path_3);
	unlink($merged_file);

	if (empty($program_type)){$program_type = 1036;}

	// API Url
	$url = 'http://BestOf.imlive.com/Live-Sex.xml?WID=' . $affiliate_id . '&ItemCount=1000&QueryID=1,2,5&LinkID=' . $program_type . '&promocode=BCODEL0000053_00000&from=freevideo4';

	echo "\n=================================\n";
	echo "[1] - Fetching: $url \n";
	echo "=================================\n";

	$curl = curl_init();
	curl_setopt($curl, CURLOPT_URL, $url);
	curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($curl, CURLOPT_TIMEOUT, 45);
	curl_setopt($curl, CURLOPT_HTTPHEADER, array (
	'Content-Type: application/xml; charset=utf-8',
	));
	$result = curl_exec($curl);
	$info = curl_getinfo($curl, CURLINFO_HTTP_CODE);
	$code = $info;
	curl_close ($curl);

	// Parse XML file
	$xml = simplexml_load_string($result);
	$performers = $xml->Host;

	if (isset($performers['NickName'])){

		// Save file
		file_put_contents($xml_path_1, $result);
	}

	// API Url
	$url = 'http://BestOf.imlive.com/Live-Sex.xml?WID=' . $affiliate_id . '&ItemCount=1000&QueryID=6,7,8,9&LinkID=' . $program_type . '&promocode=BCODEL0000053_00000&from=freevideo4';

	echo "\n=================================\n";
	echo "[2] - Fetching: $url \n";
	echo "=================================\n";

	$curl = curl_init();
	curl_setopt($curl, CURLOPT_URL, $url);
	curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($curl, CURLOPT_TIMEOUT, 45);
	curl_setopt($curl, CURLOPT_HTTPHEADER, array (
	'Content-Type: application/xml; charset=utf-8',
	));
	$result = curl_exec($curl);
	$info = curl_getinfo($curl, CURLINFO_HTTP_CODE);
	$code = $info;
	curl_close ($curl);

	// Parse XML file
	$xml = simplexml_load_string($result);
	$performers = $xml->Host;

	if (isset($performers['NickName'])){

		// Save file
		file_put_contents($xml_path_2, $result);
	}

	// API Url
	$url = 'http://BestOf.imlive.com/Live-Sex.xml?WID=' . $affiliate_id . '&ItemCount=1000&QueryID=3,4,11,12,103&LinkID=' . $program_type . '&promocode=BCODEL0000053_00000&from=freevideo4';

	echo "\n=================================\n";
	echo "[3] - Fetching: $url \n";
	echo "=================================\n";

	$curl = curl_init();
	curl_setopt($curl, CURLOPT_URL, $url);
	curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($curl, CURLOPT_TIMEOUT, 45);
	curl_setopt($curl, CURLOPT_HTTPHEADER, array (
	'Content-Type: application/xml; charset=utf-8',
	));
	$result = curl_exec($curl);
	$info = curl_getinfo($curl, CURLINFO_HTTP_CODE);
	$code = $info;
	curl_close ($curl);

	// Parse XML file
	$xml = simplexml_load_string($result);
	$performers = $xml->Host;

	if (isset($performers['NickName'])){

		// Save file
		file_put_contents($xml_path_3, $result);
	}

	// API Url
	$url = 'http://BestOf.imlive.com/Live-Sex.xml?WID=' . $affiliate_id . '&ItemCount=1000&QueryID=239,10&LinkID=' . $program_type . '&promocode=BCODEL0000053_00000&from=freevideo4';

	echo "\n=================================\n";
	echo "[4] - Fetching: $url \n";
	echo "=================================\n";

	$curl = curl_init();
	curl_setopt($curl, CURLOPT_URL, $url);
	curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($curl, CURLOPT_TIMEOUT, 45);
	curl_setopt($curl, CURLOPT_HTTPHEADER, array (
	'Content-Type: application/xml; charset=utf-8',
	));
	$result = curl_exec($curl);
	$info = curl_getinfo($curl, CURLINFO_HTTP_CODE);
	$code = $info;
	curl_close ($curl);

	// Parse XML file
	$xml = simplexml_load_string($result);
	$performers = $xml->Host;

	if (isset($performers['NickName'])){

		// Save file
		file_put_contents($xml_path_4, $result);
	}

	// Validate
	if(!file_exists($xml_path_1) || !file_exists($xml_path_2) || !file_exists($xml_path_3)){

		echo "Imlive API unreachable\n";
     		return false;
	}

	// Merge the XML feeds
	$doc1 = new DOMDocument();
	$doc1->load(dirname(__FILE__) . '/temp/online_1.xml');

	$doc2 = new DOMDocument();
	$doc2->load(dirname(__FILE__) . '/temp/online_2.xml');

	// Get 'AvailablePerformers' element of document 1
	$res1 = $doc1->getElementsByTagName('Niches')->item(0);

	// Iterate over 'Performer' elements of document 2
	$items2 = $doc2->getElementsByTagName('Host');
	for ($i = 0; $i < $items2->length; $i ++) {

    		$item2 = $items2->item($i);

    		// Import/copy item from document 2 to document 1
    		$item1 = $doc1->importNode($item2, true);

    		// Append imported item to document 1 'Performer' element
    		$res1->appendChild($item1);
	}

	// Save file
	$doc1->save($merged_file_1);

	// Validate
	if(file_exists($xml_path_4)){

		// Merge the XML feeds
		$doc1 = new DOMDocument();
		$doc1->load(dirname(__FILE__) . '/temp/online_3.xml');

		$doc2 = new DOMDocument();
		$doc2->load(dirname(__FILE__) . '/temp/online_4.xml');

		// Get 'AvailablePerformers' element of document 1
		$res1 = $doc1->getElementsByTagName('Niches')->item(0);

		// Iterate over 'Performer' elements of document 2
		$items2 = $doc2->getElementsByTagName('Host');
		for ($i = 0; $i < $items2->length; $i ++) {

    			$item2 = $items2->item($i);

    			// Import/copy item from document 2 to document 1
    			$item1 = $doc1->importNode($item2, true);

    			// Append imported item to document 1 'Performer' element
    			$res1->appendChild($item1);
		}

		// Save file
		$doc1->save($merged_file_2);

		// Merge the XML feeds
		$doc1 = new DOMDocument();
		$doc1->load(dirname(__FILE__) . '/temp/merged_1.xml');
	
		$doc2 = new DOMDocument();
		$doc2->load(dirname(__FILE__) . '/temp/merged_2.xml');

		// Get 'AvailablePerformers' element of document 1
		$res1 = $doc1->getElementsByTagName('Niches')->item(0);

		// Iterate over 'Performer' elements of document 2
		$items2 = $doc2->getElementsByTagName('Host');
		for ($i = 0; $i < $items2->length; $i ++) {

    			$item2 = $items2->item($i);

    			// Import/copy item from document 2 to document 1
    			$item1 = $doc1->importNode($item2, true);

    			// Append imported item to document 1 'Performer' element
    			$res1->appendChild($item1);
		}
	}
	else {
		// Merge the XML feeds
		$doc1 = new DOMDocument();
		$doc1->load(dirname(__FILE__) . '/temp/merged_1.xml');

		$doc2 = new DOMDocument();
		$doc2->load(dirname(__FILE__) . '/temp/online_3.xml');

		// Get 'AvailablePerformers' element of document 1
		$res1 = $doc1->getElementsByTagName('Niches')->item(0);

		// Iterate over 'Performer' elements of document 2
		$items2 = $doc2->getElementsByTagName('Host');
		for ($i = 0; $i < $items2->length; $i ++) {

    			$item2 = $items2->item($i);

    			// Import/copy item from document 2 to document 1
    			$item1 = $doc1->importNode($item2, true);

    			// Append imported item to document 1 'Performer' element
    			$res1->appendChild($item1);
		}
	}

	if (REMOVE_DUPLICATE){

		// Save file
		$path_to_file = dirname(__FILE__) . '/temp/online.xml';
		$doc1->save($path_to_file);

		if (!file_exists($path_to_file)){

			echo "\n=================================\n";
			echo "Error - Updating Imlive file\n";
			echo "=================================\n";

			return false;
		}

		// Remove duplicates
		cb_remove_duplicate_xml($is_multi);
	}
	else {
		if ($is_multi == 1){

			// Save file
			$path_to_file = dirname(dirname(dirname(__FILE__))) . '/data/online_4.xml';
		}
		else {
			// Save file
			$path_to_file = dirname(dirname(dirname(__FILE__))) . '/data/online.xml';
		}

		// Save file
		$doc1->save($path_to_file);

		if (!file_exists($path_to_file)){

			echo "\n=================================\n";
			echo "Error - Updating Imlive file\n";
			echo "=================================\n";

			return false;
		}
	}

	return true;
}

?>