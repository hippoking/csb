<?php

// Set display errors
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
 * @copyright 2016 Online Twitter Poster
 * @license See license agreement in license.txt
 * @version 2.10
 * @link http://www.roboscripts.net/
 * @file available since Release 1.00
 */

////////////////////////////////////////////////////////////////////////////////////
//                                                                                //
//                                   FUNCTION                                     //
//                                                                                //
////////////////////////////////////////////////////////////////////////////////////

function cb_get_auto_content_twitter($models_name, $maximum_size, $model_data)
{	
	// Build the content
	$model_content = str_replace('&#39;', "'", $model_data['content']);

	// Select random content
	$functions = array('cb_get_content_one', 'cb_get_content_two', 'cb_get_content_three', 'cb_get_content_four');
	for($c = 0; $c < 4; $c++){
		$random_choice = $functions[array_rand($functions)];
		$key = array_search($random_choice, $functions);
		unset($functions[$key]);
		if ($text_array = call_user_func($random_choice, $model_content, $maximum_size)){
			break;
		}
	}

	// Select random message
	$model_message = $text_array[array_rand($text_array)];

	// Clean message
	$bad_match = array("!", "~", "@", "$", "%", "^", "&", "*", ")", "(", "_", "+", "{", "}", ":", "|", "<", ">", "/", '"');
	$allowed = "/[^A-Za-z0-9\\040\\,]/i";
	$model_message = str_replace($bad_match, '', $model_message);
	$model_message = preg_replace($allowed, "", $model_message);
	$model_message = str_replace('"', "", $model_message);
	$model_message = ucfirst(strtolower($model_message));

	// Capitalize every letter after a full-stop (period & !).
	$model_message = preg_replace_callback('/[.!?].*?\w/', create_function('$matches', 'return strtoupper($matches[0]);'), $model_message);
	$model_message = preg_replace_callback('/[!!?].*?\w/', create_function('$matches', 'return strtoupper($matches[0]);'), $model_message);
	$model_message = ucfirst(trim($model_message));

	$word_count = str_word_count($model_message);
	$word_size = strlen($model_message);

	return $model_message;
}

?>