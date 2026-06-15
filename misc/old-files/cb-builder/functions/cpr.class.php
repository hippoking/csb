<?php
/**
 * The ChimpRewriter API class.
 * The methods on this class can be used to invoke specific ChimpRewriter API methods.
 * 
 * @package ChimpRewriter
 * @see https://www.ChimpRewriter.com/API
 *
 * @version: 2.0.0
 * 
 * */

class ChimpRewriter {
	var $user;
	var $apikey;
	var $apiURL;
	var $aid;
	var $quality;
	var $phrasequality;
	var $sentencerewrite;
	var $rewrite;
	var $timeout;
	var $connecttimeout;
	var $parameters=array();
	
	/**
	 * Class constructor for the ChimpRewriter class.
	 * @access public
	 * 
	 * @param string	$user
	 * @param string	$apikey
	 */

	public function __construct ($user, $apikey, $app_id, $quality, $phrasequality, $sentencerewrite, $rewrite, $connecttimeout, $timeout, $apiURL = 'https://api.chimprewriter.com/ChimpRewrite'){
		$this->user = $user;
		$this->apikey = $apikey;
		$this->aid = $app_id;
		$this->quality = $quality;
		$this->phrasequality = $phrasequality;
		$this->sentencerewrite = $sentencerewrite;
		$this->rewrite = $rewrite;
		$this->timeout = $timeout;
		$this->connecttimeout = $connecttimeout;
		$this->apiURL = $apiURL;
		$this->parameters();
	}
	
	function parameters() {
		$parameters = array();
		$parameters['email'] = $this->user;
		$parameters['apikey'] = $this->apikey;
		$parameters['aid'] = $this->aid; 
		$parameters['quality'] = $this->quality;
		$parameters['phrasequality'] = $this->phrasequality;
		$parameters['sentencerewrite'] = $this->sentencerewrite;
		$parameters['rewrite'] = $this->rewrite;
		$this->parameters = $parameters;
	}
	
	public function ChimpRewrite($text, $args = array()) {

		// Check Inputs
		if (!isset($text) || trim($text) === '') return "";
		$parameters = $this->parameters;
		$parameters['text'] = $text;
		$parameters = array_merge($parameters, $args);
		$result = $this->ApiRequest($this->apiURL, $parameters);
		return $result;
	}

	public function CreateSpin($text, $args = array()) {

		// Check Inputs
		if (!isset($text) || trim($text) === '') return "";
		$parameters = $this->parameters;
		$parameters['text'] = $text;
		$parameters = array_merge($parameters, $args);
		$result = $this->ApiRequest("https://api.chimprewriter.com/CreateSpin", $parameters);
		return $result;	
	}	
	
	public function Statistics($args = array()) {

		$parameters = $this->parameters;
		$parameters = array_merge($parameters, $args);
		$result = $this->ApiRequest("https://api.chimprewriter.com/Statistics", $parameters);
		return $result;	
	}
	
	function ApiRequest($url, $params) {

		$postData = '';

		// Create name value pairs seperated by &
		foreach($params as $k => $v) 
		{ 
		  $postData .= $k . '='.urlencode($v).'&';
		}
		rtrim($postData, '&');

		$ch = curl_init();  
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER,true);
		curl_setopt($ch, CURLOPT_HEADER, false); 
		curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, $this->connecttimeout);
		curl_setopt($ch, CURLOPT_TIMEOUT, $this->timeout);
		curl_setopt($ch, CURLOPT_POST, count($params));
		curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
        	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        	$output = curl_exec($ch);
		curl_close($ch);
		return $output;
	}
}
