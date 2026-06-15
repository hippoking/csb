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
 * @version 2.00
 * @link http://www.roboscripts.net/
 * @file available since Release 1.00
 */

// Required files
require_once '../cb.init.php';

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//       (1) Function to spin text string and return number of permutations       //
//                                                                                //
//                          - @param string $string                               //
//                          - @param string $seed_page_name                       //
//                          - @param string $calculate                            //
//                          - @param string $opening_construct                    //
//                          - @param string $closing_construct                    //
//                          - @param string $separator                            //
//                          - @return spinned text and number of permutations     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function spin($string, $seed_page_name = true, $calculate = false, $opening_construct = '{{', $closing_construct = '}}', $separator = '|')
{
	$return = 'string';
	if($calculate){
		$permutations	= 1;
		$return = 'permutations';
	}
 
	if(strpos($string, $opening_construct) === false){
		return $$return;
	}
 
	if(preg_match_all('!'.$opening_construct.'(.*?)'.$closing_construct.'!s', $string, $matches)){
		if($seed_page_name){
			mt_srand(crc32($_SERVER['REQUEST_URI']));
		}
		$find  = array();
		$replace = array();
		foreach($matches[0] as $key => $match){
			$choices = explode($separator, $matches[1][$key]);
			if($calculate){
				$permutations *= count($choices);
			}
			else {
				$find[] = $match;
				$replace[] = $choices[mt_rand(0, count($choices) - 1)];
			}
		}
 
		if(!$calculate){
			$string = str_replace_first($find, $replace, $string);
		}
	}

	return $$return;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                        (2) Function to spin text string                        //
//                                                                                //
//                              - @param string $find                             //
//                              - @param string $replace                          //
//                              - @param string $string                           //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////
 
function str_replace_first($find, $replace, $string)
{
	if(!is_array($find)){
		$find = array($find);
	}
 
	if(!is_array($replace)){
		$replace = array($replace);
	}

	if(function_exists('mb_strpos')){ 
		foreach($find as $key => $value){
			if(($pos = mb_strpos($string, $value)) !== false){
				if(!isset($replace[$key])){
					$replace[$key] = '';
				}
 
				$string = mb_substr($string, 0, $pos).$replace[$key].mb_substr($string, $pos + mb_strlen($value));
			}
		}
	}
	else {
		foreach($find as $key => $value){
			if(($pos = strpos($string, $value)) !== false){
				if(!isset($replace[$key])){
					$replace[$key] = '';
				}
 
				$string = substr($string, 0, $pos).$replace[$key].substr($string, $pos + strlen($value));
			}
		}
	}
 
	return $string;
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                   (3) Function to calculate number of permutations             //
//                                                                                //
//                          - @param string $string                               //
//                          - @return and print number of permutations            //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function print_number_of_permutations($string)
{
	$max_count = spin($string, false, true);
	if ($max_count > 10000){
		echo number_format(10000, 0);
	}
	else {
		$array_text = array();
		for($i = 1; $i <= $max_count; $i++){
			$array_text[] = spin($string, false);
		}

		// Remove duplicate
		$array_text = array_map('trim', $array_text);
		$array_text = array_unique($array_text);
		$array_text = array_values($array_text);
		$permutations = count($array_text);

		echo number_format($permutations, 0);
	}
}

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//          (*)  Launch the script to calculate number of permutations            //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

// Get the query
$data = $_POST['text_string'];

if ($_GET['flag'] == '1') {

	if (!empty($data)) {
		$left_bracket = substr_count($data, '{');
		$right_bracket = substr_count($data, '}');
		if($left_bracket % 2 == 1 || $right_bracket % 2 == 1){
			echo 'Wrong syntax !';
		}
		else {
			// Call the main function
			print_number_of_permutations($data);
		}
	}
}

exit(0);



?>