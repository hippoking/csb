<?php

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
 * @version 2.20
 * @link http://www.roboscripts.net/
 * @file available since Release 1.00
 */

class DB
{
    	var $handle;
    	var $hostname;
    	var $username;
    	var $password;
    	var $connected;
    	var $database;

    	function DB($hostname, $username, $password, $database)
    	{
       	$this->handle = 0;
       	$this->connected = FALSE;
       	$this->hostname = $hostname;
       	$this->password = $password;
       	$this->username = $username;
       	$this->database = $database;
    	}

    	function Connect()
    	{
		// Use ext/mysqli if it exists
		if ( function_exists( 'mysqli_connect' ) ) {
			$this->use_mysqli = true;
		}

        	if( !$this->connected ){

        		if( $this->use_mysqli ){

            			$this->handle_mysqli = mysqli_connect($this->hostname, $this->username, $this->password);
			}
			else {

				if ( function_exists( 'mysql_connect' ) ) {
            				$this->handle = mysql_connect($this->hostname, $this->username, $this->password, TRUE);
				}
				else {
					echo "Unable to connect to main database. Please check the variables and verify that MySQLi is running.";
					exit;
				}
			}

            		$this->SelectDB($this->database);
            		$this->connected = TRUE;
        	}
   	 }

    	function IsConnected()
    	{
        	return $this->connected;
    	}

    	function Disconnect()
    	{
        	if( $this->connected ){

        		if( $this->use_mysqli ){

            			mysqli_close($this->handle_mysqli);
            			$this->handle    = 0;
            			$this->connected = FALSE;
			}
			else {
            			mysql_close($this->handle);
            			$this->handle    = 0;
            			$this->connected = FALSE;
			}
        	}
    	}

    	function SelectDB($database)
    	{
        	$this->database = $database;

        	if( $this->use_mysqli ){

        		if( !mysqli_select_db($this->handle_mysqli, $this->database) ){

				// It's possible ext/mysqli is misconfigured. Fall back to ext/mysql if it exists
				if ( function_exists( 'mysql_connect' ) ) {

					$this->handle = mysql_connect($this->hostname, $this->username, $this->password, TRUE);
        				if( !mysql_select_db($this->database, $this->handle) ){
						echo "Unable to connect to main database. Please check the variables and verify that MySQLi is running.";
						exit;
        				}
				}
				else {
					echo "Unable to connect to main database. Please check the variables and verify that MySQLi is running.";
					exit;
				}
        		}
		}
		else {
        		if( !mysql_select_db($this->database, $this->handle) ){
				echo "Unable to connect to main database. Please check the variables and verify that MySQL is running.";
				exit;
        		}
		}
    	}

    	function Row($query, $binds = array())
    	{
        	if( $this->use_mysqli ){

			$result = mysqli_query($this->handle_mysqli, $query);
        		$row = mysqli_fetch_assoc($result);
        		mysqli_free_result($result);

        		return $row;

		}
		else {
			$result = mysql_query($query, $this->handle);
        		$row = mysql_fetch_assoc($result);
        		mysql_free_result($result);

        		return $row;
		}
    	}

    	function Count($query, $binds = array())
    	{
        	if( $this->use_mysqli ){

        		$result = mysqli_query($this->handle_mysqli, $query);
        		$row = mysqli_fetch_row($result);
        		mysqli_free_result($result);

        		return $row[0];
		}
		else {
        		$result = mysql_query($query, $this->handle);
        		$row = mysql_fetch_row($result);
        		mysql_free_result($result);

        		return $row[0];
		}
    	}

    	function Query($query, $binds = array())
    	{
        	if( $this->use_mysqli ){

        		$result = mysqli_query($this->handle_mysqli, $query);

       	 	return $result;
		}
		else {
        		$result = mysql_query($query, $this->handle);

       	 	return $result;
		}
    	}

    	function &FetchAll($query, $binds = array(), $key = null)
    	{
        	if( $this->use_mysqli ){

        		$all = array();
        		$result = mysqli_query($this->handle_mysqli, $query);

        		while( $row = mysqli_fetch_assoc($result) ){
            			if( $key ){
                			$all[$row[$key]] = $row;
            			}
            			else {
                			$all[] = $row;
            			}
        		}

        		return $all;
		}
		else {
        		$all = array();
        		$result = mysql_query($query, $this->handle);

        		while( $row = mysql_fetch_assoc($result) ){
            			if( $key ){
                			$all[$row[$key]] = $row;
            			}
            			else {
                			$all[] = $row;
            			}
        		}

        		return $all;
		}
    	}

    	function Update($query, $binds = array())
    	{
        	if( $this->use_mysqli ){

        		$result = mysqli_query($this->handle_mysqli, $query);

        		return mysqli_affected_rows($this->handle_mysqli);
		}
		else {
        		$result = mysql_query($query, $this->handle);

        		return mysql_affected_rows($this->handle);
		}
    	}

    	function NextRow($result)
    	{
        	if( $this->use_mysqli ){
        		return mysqli_fetch_assoc($result);

		}
		else {
        		return mysql_fetch_assoc($result);
		}
    	}

    	function Free($result)
    	{
        	if( $this->use_mysqli ){
        		mysqli_free_result($result);
		}
		else {
        		mysql_free_result($result);
		}
    	}

    	function InsertID()
    	{
        	if( $this->use_mysqli ){
        		return mysqli_insert_id($this->handle_mysqli);
		}
		else {
        		return mysql_insert_id($this->handle);
		}
    	}

    	function NumRows($result)
    	{
        	if( $this->use_mysqli ){
        		return mysqli_num_rows($result);
		}
		else {
        		return mysql_num_rows($result);
		}
    	}

    	function FetchArray($result)
    	{
        	if( $this->use_mysqli ){
       	 	return mysqli_fetch_array($result);
		}
		else {
       	 	return mysql_fetch_array($result);
		}
    	}

    	function FetchRow($result)
    	{
        	if( $this->use_mysqli ){
       	 	return mysqli_fetch_row($result);
		}
		else {
       	 	return mysql_fetch_row($result);
		}
    	}

    	function NumFields($result)
    	{
        	if( $this->use_mysqli ){
       	 	return mysqli_num_fields($result);
		}
		else {
       	 	return mysql_num_fields($result);
		}
    	}

    	function BindList($count)
    	{
        	$list = "''";

        	if( $count > 0 ){
            		$list = join(',', array_fill(0, $count, '?'));
        	}

        	return $list;
    	}
}

?>