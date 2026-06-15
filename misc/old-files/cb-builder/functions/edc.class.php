<?php

class cb_encode_decode_license {

	function cb_decode_license($c_text)
	{
		$cTempText = substr($c_text, 0, -5);
		$cDecryptedText = '';
		$c_text = '';

		for ($nCounter = 1; $nCounter <= strlen($cTempText); $nCounter++){
			$cChar = $this->cb_mid($cTempText, $nCounter, 1);
			if ($this->cb_is_this_numeric($cChar) == true) {
				$c_text.= $cChar; 
			} 
			else {
				$c_text.= '0';
			}
		}

		$c_text = $this->cb_str_left($c_text, strlen($c_text) - 4);
		$c_text = $this->cb_str_right($c_text, strlen($c_text) - 4);
		$nCharSize = 0;
		$this->cb_extract_char_size($c_text, $nCharSize);
		$this->cb_extract_enc_key($c_text, $nCharSize, $nEncKey);
		$nTextLenght = strlen($c_text);
		$nCounter = 1;

		do {
			$cChar = $this->cb_mid($c_text, $nCounter, $nCharSize);
			$nChar = $this->cb_val($cChar);
			if ($nEncKey > 0) $nChar2 = $nChar / $nEncKey;
			$cChar2 = chr($nChar2);
			$cDecryptedText.= $cChar2;
			$nCounter+= $nCharSize;
		}
		while ($nCounter <= strlen($c_text));

		return trim($cDecryptedText);
	}

	function cb_extract_char_size(&$c_text, &$nCharSize)
	{
		$nLeft = intval(strlen($c_text) / 2);
		$cLeft = $this->cb_str_left($c_text, $nLeft);
		$nRight = strlen($c_text) - $nLeft;
		$cRight = $this->cb_str_right($c_text, $nRight);
		$nKeyEnc = $this->cb_val($this->cb_str_right($cLeft, 2));
		$nKeySize = $this->cb_val($this->cb_str_left($cRight, 2));

		if ($nKeyEnc >= 5) {
			$nCharSize = $nKeySize + $nKeyEnc;
		} 
		else {
			$nCharSize = $nKeySize - $nKeyEnc;
		}

		$c_text = $this->cb_str_left($cLeft, strlen($cLeft) - 2) . $this->cb_str_right($cRight, strlen($cRight) - 2);
	}

	function cb_extract_enc_key(&$c_text, $nCharSize, &$nEncKey)
	{
		$cEncKey = '';
		$nLenght = strlen($c_text) - $nCharSize;
		$nLeft = intval($nLenght / 2);
		$cLeft = $this->cb_str_left($c_text, $nLeft);
		$nRight = $nLenght - $nLeft;
		$cRight = $this->cb_str_right($c_text, $nRight);
		$cEncKey = $this->cb_mid($c_text, $nLeft + 1, $nCharSize);
		$nEncKey = $this->cb_val(trim($cEncKey));
		$c_text = $cLeft . $cRight;
	}

	function cb_fencrypted_key_size($nKeySize)
	{
		$nLowerBound = 0;
		$nKeyEnc = intval(($nKeySize - $nLowerBound + 1) * $this->cb_rnd() + $nLowerBound);

		if ($nKeyEnc >= 5) {
			$nKeySize = $nKeySize - $nKeyEnc;
		} 
		else {
			$nKeySize = $nKeySize + $nKeyEnc;
		}

		return $this->cb_num_to_string($nKeyEnc, 2) . $this->cb_num_to_string($nKeySize, 2);
	}

	function cb_num_to_string($nNumber, $nZeros)
	{
		$cNumber = trim(strval($nNumber));
		$nLenght = strlen($cNumber);
		if ($nZeros < $nLenght) $nZeros = 0;
		$nUpperBound = 122;
		$nLowerBound = 65;

		for ($nCounter = 1; $nCounter <= ($nZeros - $nLenght); $nCounter++){
			$lCreated = false;
			do {
				$nNumber = intval(($nUpperBound - $nLowerBound + 1) * $this->cb_rnd() + $nLowerBound);
				if (($nNumber > 90) && ($nNumber < 97)) {
					$lCreated = false;
				}  
				else {
					$lCreated = true;
				}
			}

			while ($lCreated == false);
			$cChar = chr($nNumber);
			$cNumber = $cChar . $cNumber;
		}

		return $cNumber;
	}

	function cb_insert_in_the_middle(&$cSourceText, $cTextToInsert)
	{
		$nLeft = intval(strlen($cSourceText) / 2);
		$cLeft = $this->cb_str_left($cSourceText, $nLeft);
		$nRight = strlen($cSourceText) - $nLeft;
		$cRight = $this->cb_str_right($cSourceText, $nRight);
		$cSourceText = $cLeft . $cTextToInsert . $cRight;
	}

	function cb_create_dummy()
	{
		$nUpperBound = 122;
		$nLowerBound = 48;

		for ($nCounter = 1; $nCounter <= 4; $nCounter++){
			$lCreated = false;
			do {
				$nDummy = intval(($nUpperBound - $nLowerBound + 1) * $this->cb_rnd() + $nLowerBound);
				if ((($nDummy > 57) && ($nDummy < 65)) || (($nDummy > 90) && ($nDummy < 97))) {
					$lCreated = false;
				}
				else {
					$lCreated = true;
				}
			}

			while ($lCreated == false);
			$cDummy.= chr($nDummy);
		}

		return $cDummy;
	}

	function cb_str_left($tmp, $nLeft){
		$len = strlen($tmp);
		if ($nLeft == 0) {
			$str = '';
		}
		else {
			if ($nLeft < $len) {
				$str = $this->cb_mid($tmp, 1, $nLeft);
			}
		}
		return $str;
	}

	function cb_str_right($tmp, $nRight)
	{
		$len = strlen($tmp);
		if ($nRight == 0) {
			$str = '';
		}
		else {
			if ($nRight < $len) {
				$str = $this->cb_mid($tmp, $len - $nRight + 1, $len);
			}
		}
		return $str;
	}

	function cb_mid($tmp, $start, $length)
	{
		$str = substr($tmp, $start - 1, $length);
		return $str;
	}

	function cb_rnd()
	{
		srand();
		do {
			$tmp = abs(tan(rand()));
		}

		while (($tmp > "1") || ($tmp < "0"));
		$tmp = $this->cb_mid($tmp, 1, 8);
		return $tmp;
	}

	function cb_val($tmp)
	{
		$length = strlen($tmp);
		$tmp2 = 0;
		for ($i = 1; $i <= $length; $i++){
			$tmp1 = $this->cb_mid($tmp, $i, 1);
			if ($this->cb_is_this_numeric($tmp1) == 1){
				$tmp2.= $tmp1;
			}
		}

		return intval($tmp2);
	}

	function cb_is_this_numeric($cChar){
		$tmp = ord($cChar);
		if (($tmp < 48) || ($tmp > 57)) {
			$tmp = false;
		}
		else {
			$tmp = true;
		}
		return $tmp;
	}
}


?>