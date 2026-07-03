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
class MpsString {

    public static function fixLength($text, $length, $minLength = false, $code = '&nbsp') {
        if (!$minLength) {
            $minLength = $length;
        }
        $textr = self::truncate($text, $length);
        $strlen = strlen($text);
        for ($i = 0; $i < $minLength - $strlen; $i++) {
            $textr .= $code;
        }
        return $textr;
    }

    /**
     * check null and empty string
     * @param type $strValid
     * @return type
     */
    public static function IsNullOrEmptyString($strValid) {
        return (!isset($strValid) || trim($strValid) === '');
    }

    public static function utf8convert($str) {
        if (!$str) {
            return false;
        }
        $utf8 = array(
            'a' => 'á|à|ả|ã|ạ|ă|ắ|ặ|ằ|ẳ|ẵ|â|ấ|ầ|ẩ|ẫ|ậ|Á|À|Ả|Ã|Ạ|Ă|Ắ|Ặ|Ằ|Ẳ|Ẵ|Â|Ấ|Ầ|Ẩ|Ẫ|Ậ',
            'd' => 'đ|Đ',
            'e' => 'é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ|É|È|Ẻ|Ẽ|Ẹ|Ê|Ế|Ề|Ể|Ễ|Ệ',
            'i' => 'í|ì|ỉ|ĩ|ị|Í|Ì|Ỉ|Ĩ|Ị',
            'o' => 'ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ|Ó|Ò|Ỏ|Õ|Ọ|Ô|Ố|Ồ|Ổ|Ỗ|Ộ|Ơ|Ớ|Ờ|Ở|Ỡ|Ợ',
            'u' => 'ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự|Ú|Ù|Ủ|Ũ|Ụ|Ư|Ứ|Ừ|Ử|Ữ|Ự',
            'y' => 'ý|ỳ|ỷ|ỹ|ỵ|Ý|Ỳ|Ỷ|Ỹ|Ỵ',
        );
        foreach ($utf8 as $ascii => $uni) {
            $str = preg_replace("/($uni)/i", $ascii, $str);
        }
        return $str;
    }
}
?>
