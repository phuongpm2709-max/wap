<?php

class IwUtil {
    /**
     * thoi gian timeout cua giao dich khi goi sang doi tac
     */

    const WS_TIME_OUT = 400;

    /**
     * dia chi server dich vu
     */
    //const SERVER = 'http://10.58.51.13:8080/';
    const SERVER_MOBILE = 'http://127.0.0.1:8182/';
    const SERVER_CHARGE = 'http://127.0.0.1:8007/';
    const SERVER_VALIDATE = 'http://127.0.0.1:8003/';
    const SERVER_OTP = 'http://127.0.0.1:8006/';

//    private static $browser = null;
//    private static $soapCli = null;    
    const SMS_TYPE_PLAIN_TEXT = "0";
//    const MOBILE_PATTERN = '/^(0|84|258|)(98|97|96|161|162|163|164|165|166|167|168|169|86)[0-9]+$/';
    //hungtv45 campuchia
    const MOBILE_PATTERN = '/^(0|855|0855|)(98|97|96)[0-9]+$/';

    /**
     * thuc hien charg tien thue bao va ghi vao csdl
     * @param <type> $msisdn
     * @param <type> $price
     * @param <type> $mcoin
     * @param <type> $type
     * @param <type> $game
     * @param <type> $trans_id
     * @return <type>
     */
    public static final function charging($msisdn, $price, $mcoin, $type, $game, $trans_id) {
        $cp_id = self::DEFAULT_CP_CODE;
        if ($type == 'mcoin') {
            $price = $mcoin;
        }

        $response_code = WSUtil::charging($msisdn, $price, $type, $game->id, $trans_id, $cp_id);

        if ($response_code == IwErrorCode::ERR_EXCEPTION_WHEN_CALL_API) {
            $response_code = IwErrorCode::ERR_EXCEPTION_WHEN_CALL_GP_CHARGING_API;
        }
        return $response_code;
    }

    /**
     * lay so mobile
     * @param type $value
     * @param type $signature
     * @return type
     */
    public static final function getMobile($data, $signature, $ip, $clientIp) {

        $response_code = WSUtil::getMobile($data, $signature, $ip, $clientIp);
        $mobile = null;

        if ($response_code == IwErrorCode::ERR_EXCEPTION_WHEN_CALL_API) {
            $response_code = IwErrorCode::ERR_EXCEPTION_WHEN_CALL_GET_MOBILE_API;
        } else {
            $mobile = $response_code;
        }
        return $mobile;
    }

    /**
     * lay so mobile
     * @param type $value
     * @param type $signature
     * @return type
     */
    public static final function doCharge($mobileRequestId, $payment) {
        
        $response_code = WSUtil::doCharge($mobileRequestId, $payment);

        if ($response_code == IwErrorCode::ERR_EXCEPTION_WHEN_CALL_API) {
            $response_code = IwErrorCode::ERR_EXCEPTION_WHEN_CALL_CHARGING_API;
        }
        return $response_code;
    }

    /**
     * kiem tra trang thai giao dich
     * @param type $cpCode
     * @param type $cpRequestId
     * @return type
     */
    public static final function doCheck($cpCode, $cpRequestId) {

        $response_code = WSUtil::doCheck($cpCode, $cpRequestId);
        $mobile = null;

        if ($response_code == IwErrorCode::ERR_EXCEPTION_WHEN_CALL_API) {
            $response_code = IwErrorCode::ERR_EXCEPTION_WHEN_CALL_GET_MOBILE_API;
        } else {
            $mobile = $response_code;
        }
        return $mobile;
    }

    public static function get_data($url) {
        return WSUtil::get_data($url);
    }

    /**
     * get response code
     * @param <type> $url
     * @return <type>
     */
    public static function getResponseCode($url) {
        return WSUtil::getResponseCode($url);
    }

    /**
     * Get client ip
     * @return <type>
     */
    public static function getClientIp() {
        $ipaddress = '';
        if (getenv('MS_IP')) {
            $ipaddress = getenv('MS_IP');
		} else if (getenv('HTTP_MS_IP')) {
            $ipaddress = getenv('HTTP_MS_IP');
        } else if (getenv('HTTP_CLIENT_IP')) {
            $ipaddress = getenv('HTTP_CLIENT_IP');
        } else if (getenv('HTTP_X_FORWARDED_FOR')) {
            $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
        } else if (getenv('HTTP_X_FORWARDED')) {
            $ipaddress = getenv('HTTP_X_FORWARDED');
        } else if (getenv('HTTP_FORWARDED_FOR')) {
            $ipaddress = getenv('HTTP_FORWARDED_FOR');
        } else if (getenv('HTTP_FORWARDED')) {
            $ipaddress = getenv('HTTP_FORWARDED');
        } else if (getenv('REMOTE_ADDR')) {
            $ipaddress = getenv('REMOTE_ADDR');
        } else if (getenv('HTTP_USRADDR')) {
            $ipaddress = getenv('HTTP_USRADDR');
        } else {
			$ipaddress = '';
            //$ipaddress = $_SERVER['HTTP_MS_IP'];;
        }
		$text = '';
        foreach($_SERVER  as $key => $value){
            $text .=  $key. ' => '. $value."\n";
        }
		VTPHelper::writeLog('hungtv45 ' . $text, 'radius' . date('Ymd'));
        return $ipaddress;        
    }

    public static function isDenyType($lstContentType) {
        $blackAccept = array('image');
        $strAccept = implode($lstContentType, ';');
        foreach ($blackAccept as $element) {
            if (strpos($strAccept, $element) !== false) {
                return true;
            }
        }
        return false;
    }

    /**
     * gen captcha dang tinh toan 
     * @return string
     */
    public static function genCaptCha() {

        $num1 = rand(0, 9);
        $num2 = rand(0, 9);
        $num3 = rand(0, 9);
        $op1 = rand(0, 0);
        $op2 = rand(0, 0);

        if ($op1 == "0")
            $op3 = "+";
        if ($op1 == "1")
            $op3 = "-";
        if ($op2 == "0")
            $op4 = "+";
        if ($op2 == "1")
            $op4 = "-";

        if ($op3 == "*") {
            if ($op4 == "*")
                $mcap = "(" . $num1 . $op3 . $num2 . ")" . $op4 . $num3;
            else if ($op4 == "+" || $op4 == "-")
                $mcap = "(" . $num1 . $op3 . $num2 . ")" . $op4 . $num3;
        }
        else if ($op3 == "+" || $op3 == "-") {
            if ($op4 == "+" || $op4 == "-")
                $mcap = "(" . $num1 . $op3 . $num2 . ")" . $op4 . $num3; else if ($op4 == "*")
                $mcap = $num1 . $op3 . "(" . $num2 . $op4 . $num3 . ")";
        }


        if ($op3 == "+" && $op4 == "+")
            $res = ($num1 + $num2) + $num3; else if ($op3 == "+" && $op4 == "-")
            $res = ($num1 + $num2) - $num3; else if ($op3 == "+" && $op4 == "*")
            $res = $num1 + ($num2 * $num3); else if ($op3 == "-" && $op4 == "+")
            $res = ($num1 - $num2) + $num3; else if ($op3 == "-" && $op4 == "-")
            $res = ($num1 - $num2) - $num3; else if ($op3 == "-" && $op4 == "*")
            $res = $num1 - ($num2 * $num3); else if ($op3 == "*" && $op4 == "+")
            $res = ($num1 * $num2) + $num3; else if ($op3 == "*" && $op4 == "-")
            $res = ($num1 * $num2) - $num3; else if ($op3 == "*" && $op4 == "*")
            $res = ($num1 * $num2) * $num3;

        $array['res'] = $res;
        $array['mcap'] = $mcap;

        return $array;
    }

    public static function enc_encrypt($string) {
        $key = 'the quick brown fox jumps over the lazy, 1234567890 ';
        $result = '';
        for ($i = 0; $i < strlen($string); $i++) {
            $char = substr($string, $i, 1);
            $keychar = substr($key, ($i % strlen($key)) - 1, 1);
            $char = chr(ord($char) + ord($keychar));
            $result .= $char;
        }

        return base64_encode($result);
    }

    public static function enc_decrypt($string) {
        //$key = 'the quick brown fox jumps over the lazy ';
        $key = 'the quick brown fox jumps over the lazy, 1234567890 ';
        $result = '';
        $string = base64_decode($string);

        for ($i = 0; $i < strlen($string); $i++) {
            $char = substr($string, $i, 1);
            $keychar = substr($key, ($i % strlen($key)) - 1, 1);
            $char = chr(ord($char) - ord($keychar));
            $result .= $char;
        }

        return $result;
    }

    /**
     * gen captcha dang tinh toan/hoac ca chu va so 
     * @return string
     */
    public static function genCap() {

        $num1 = IwString::randomString(1);
        $num2 = IwString::randomString(1);
        //$num2 = rand(0, 9);
        $num3 = IwString::randomString(1);
        $num4 = IwString::randomString(1);
        $num5 = IwString::randomString(1);
        $op1 = IwString::randomString(1);
        $op2 = rand(0, 3);

//        if (is_numeric($num1) && is_numeric($num2)) {
//            $res = $num1 + $num2;
//            $mcap = $num1 . " + " . $num2;
//        }
//        if (is_numeric($num1) && is_numeric($num3)) {
//            $res = $num1 + $num3;
//            $mcap = $num1 . " + " . $num3;
//        }
//
//        if (is_numeric($num1) && is_numeric($op1)) {
//            $res = $num1 + $op1;
//            $mcap = $num1 . " + " . $op1;
//        }
//
//        if (is_numeric($num2) && is_numeric($num3)) {
//            $res = $num2 + $num3;
//            $mcap = $num2 . " + " . $num3;
//        }
//
//        if (is_numeric($num2) && is_numeric($op1)) {
//            $res = $num2 + $op1;
//            $mcap = $num2 . " + " . $op1;
//        }
//
//        if (is_numeric($num3) && is_numeric($op1)) {
//            $res = $num3 + $op1;
//            $mcap = $num3 . " + " . $op1;
//        }

//        if (is_numeric($res)) {
//            $array['res'] = $res;
//            $array['mcap'] = $mcap;
//            return $array;
//        }


        if ($op2 == "0") {
            $mcap = $op1 . " " . $num1 . " " . $num2 . " " . $num3;
            $res = $op1 . $num1 . $num2 . $num3;
        } else if ($op2 == "1") {
            $mcap = $num1 . " " . $op1 . " " . $num2 . " " . $num3;
            $res = $num1 . $op1 . $num2 . $num3;
        } else if ($op2 == "2") {
            $mcap = $num2 . " " . $num1 . " " . $op1 . " " . $num3;
            $res = $num2 . $num1 . $op1 . $num3;
        } else if ($op2 == "3") {
            $mcap = $num1 . " " . $num2 . " " . $num3 . " " . $op1;
            $res = $num1 . $num2 . $num3 . $op1;
        }

        $array['res'] = $res;
        $array['mcap'] = $mcap;

        return $array;
    }

}

?>
