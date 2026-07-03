<?php

/*
 *  
 *  Copyright 2013  Telecom. All rights reserved.
 *   PROPRIETARY/CONFIDENTIAL. Use is subject to license terms.
 */

/**
 * @author manhps
 * @since 18/02/2013
 */
class IwString {

    public static function fixLength($text, $length, $minLength = false, $code = '&nbsp') {
        if (!$minLength)
            $minLength = $length;
        $text = self::truncate($text, $length);
        $strlen = strlen($text);
        for ($i = 0; $i < $minLength - $strlen; $i++) {
            $text .= $code;
        }
        return $text;
    }

    /**
     * check null and empty string
     * @param type $strValid
     * @return type
     */
    public static function IsNullOrEmptyString($strValid) {
        return (!isset($strValid) || trim($strValid) === '');
    }

    public static function randomString($strLen = 1) {
        // Create our character arrays
        //$chrs = array_merge(range('a', 'z'), range('A', 'Z'), range(1, 9));
        $chrs = array_merge(range('a', 'z'), range('1', '9'));

        // Just to make the output even more random
        shuffle($chrs);

        // Create a holder for our string
        $randStr = '';

        // Now loop through the desired number of characters for our string
        for ($i = 0; $i < $strLen; $i++) {
            $randStr .= $chrs[mt_rand(0, (count($chrs) - 1))];
        }
        return $randStr;
    }

}

?>
