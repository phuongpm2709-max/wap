<?php

class MpsUtil {

    /**
     * thoi gian timeout cua giao dich khi goi sang doi tac
     */
    const WS_TIME_OUT = 1000;

    /**
     * list connect module EBP, nginx load balance
     * hungtv45 deploy on server localhost
     */
    const SERVER_MPS_mobile = 'http://localhost:9182/';
//    const SERVER_MPS_charge     = 'http://localhost:9187/';
    const SERVER_MPS_charge = 'http://localhost:9187/'; // VTC test
//    const SERVER_MPS_validate   = 'http://localhost:9185/';
    const SERVER_MPS_validate = 'http://localhost:9185/'; //VTC test
    const SERVER_MPS_otp = 'http://localhost:9184/';
    const SERVER_MPS_login = 'http://localhost:9183/';
    const SERVER_MPS_Check = 'http://localhost:9188/';
    const SERVER_LB             = 'http://localhost:8687/';
    //const SERVER_LB             = 'http://10.226.46.48:8687/';
    const LB_USE = 1; //1 use ngix, 0 not use
    const SMS_TYPE_PLAIN_TEXT = "0";
    //hungtv45  campuchia 
//    const MOBILE_PATTERN = '/^(0|855|0855|)(97|88|71|60|66|67|68|90|31)[0-9]+$/';
    const MOBILE_PATTERN = '/^(0|1|2|3|4|5|6|7|8|9)(0|1|2|3|4|5|6|7|8|9)[0-9]+$/'; //fix for all

    /**
     * charge account and write log to DB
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

        $response_code = WSMpsUtil::charging($msisdn, $price, $type, $game->id, $trans_id, $cp_id);

        if ($response_code == MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API) {
            $response_code = MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_GP_CHARGING_API;
        }
        return $response_code;
    }

    /**
     * payment account Mobile
     * @param type $transId
     * @param type $clientIp
     * @param type $cpRequestId
     * @param type $serviceName
     * @param type $serviceCode
     * @param type $subServiceName
     * @param type $providerName
     * @param type $price
     * @param type $cmd
     * @param type $categoryName
     * @param type $msisdn
     * @param type $source
     * @param type $nameItem
     * @param type $contents
     * @param type $otpCode
     * @return type
     */
    public static final function doCharge($transId, $clientIp, $cpRequestId, $serviceName, $serviceCode, $subServiceName, $providerName, $price, $cmd, $categoryName, $msisdn, $source, $nameItem, $contents, $otpCode) {

        $response_code = WSMpsUtil::doCharge($transId, $clientIp, $cpRequestId, $serviceName, $serviceCode, $subServiceName, $providerName, $price, $cmd, $categoryName, $msisdn, $source, $nameItem, $contents, $otpCode);


        if ($response_code == MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API) {
            $response_code = MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_CHARGING_API;
        }
        return $response_code;
    }

    /* $transId, $clientIp, $cpRequestId, $serviceName, $serviceCode, $subServiceName, $providerName, $cmd,  $msisdn, $source, $otpCode */

    public static final function doAuthen($data, $signature, $providerName, $serviceName, $subServiceName, $cmd) {

        $response_code = WSMpsUtil::doAuthen($data, $signature, $providerName, $serviceName, $subServiceName, $cmd);

        if ($response_code == MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API) {
            $response_code = MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_CHARGING_API;
        }
        return $response_code;
    }
    
    public static final function doAuthenOTP($data, $signature, $providerName, $serviceName, $subServiceName, $cmd) {

        $response_code = WSMpsUtil::doAuthenOTP($data, $signature, $providerName, $serviceName, $subServiceName, $cmd);

        if ($response_code == MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API) {
            $response_code = MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_CHARGING_API;
        }
        return $response_code;
    }

    /**
     * payment account Mobile by USSD
     * @param type $transId
     * @param type $clientIp
     * @param type $cpRequestId
     * @param type $serviceName
     * @param type $serviceCode
     * @param type $subServiceName
     * @param type $providerName
     * @param type $price
     * @param type $cmd
     * @param type $categoryName
     * @param type $msisdn
     * @param type $source
     * @param type $nameItem
     * @return type
     */
    public static final function doConfirm($transId, $clientIp, $cpRequestId, $serviceName, $serviceCode, $subServiceName, $providerName, $price, $cmd, $categoryName, $msisdn, $source, $nameItem) {

        $response_code = WSMpsUtil::doConfirm($transId, $clientIp, $cpRequestId, $serviceName, $serviceCode, $subServiceName, $providerName, $price, $cmd, $categoryName, $msisdn, $source, $nameItem);

        if ($response_code == MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API) {
            $response_code = MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_CHARGING_API;
        }
        return $response_code;
    }

    public static final function doLandingOtp($transId, $clientIp, $cpRequestId, $serviceName, $serviceCode, $subServiceName, $providerName, $price, $cmd, $categoryName, $msisdn, $source, $otp_type, $otp_code) {

        $response_code = WSMpsUtil::doLandingOtp($transId, $clientIp, $cpRequestId, $serviceName, $serviceCode, $subServiceName, $providerName, $price, $cmd, $categoryName, $msisdn, $source, $otp_type, $otp_code);

        if ($response_code == MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API) {
            $response_code = MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_CHARGING_API;
        }
        return $response_code;
    }

    public static final function doLandingUssdConfirm($transId, $clientIp, $cpRequestId, $serviceName, $serviceCode, $subServiceName, $providerName, $price, $cmd, $categoryName, $msisdn, $source) {

        $response_code = WSMpsUtil::doLandingUssdConfirm($transId, $clientIp, $cpRequestId, $serviceName, $serviceCode, $subServiceName, $providerName, $price, $cmd, $categoryName, $msisdn, $source);

        if ($response_code == MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API) {
            $response_code = MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_CHARGING_API;
        }
        return $response_code;
    }


 

    public static final function doLandingVaaa($transId, $clientIp, $cpRequestId, $serviceName, $serviceCode, $subServiceName, $providerName, $price, $cmd, $categoryName, $msisdn, $source) {

        $response_code = WSMpsUtil::doLandingVaaa($transId, $clientIp, $cpRequestId, $serviceName, $serviceCode, $subServiceName, $providerName, $price, $cmd, $categoryName, $msisdn, $source);

        if ($response_code == MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API) {
            $response_code = MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_CHARGING_API;
        }
        return $response_code;
    }
    
    public static function get_data($url) {
        return WSMpsUtil::get_data($url);
    }
    /**
     * get response code
     * @param <type> $url
     * @return <type>
     */
    public static function getResponseCode($url) {
        return WSMpsUtil::getResponseCode($url);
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
        } else if (getenv('HTTP_X_FORWARDED_FOR')) {
            $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
        } else if (getenv('HTTP_X_FORWARDED')) {
            $ipaddress = getenv('HTTP_X_FORWARDED');
        } else if (getenv('HTTP_FORWARDED_FOR')) {
            $ipaddress = getenv('HTTP_FORWARDED_FOR');
        } else if (getenv('HTTP_FORWARDED')) {
            $ipaddress = getenv('HTTP_FORWARDED');
        } else {
            $ipaddress = '';
            // $ipaddress = $_SERVER['HTTP_MS_IP'];
        }

        $pos = strpos($ipaddress, ",");
        if ($pos !== false) {
            $arrayIP = explode(",", $ipaddress);
            $ipaddress = $arrayIP[sizeof($arrayIP) - 1];
        }
        $text = '';
        foreach ($_SERVER as $key => $value) {
            $text .= $key . ' => ' . $value . "\n";
        }
        VTPHelper::writeLog('hungtv45 ' . $text, 'radius' . date('Ymd'));
        return $ipaddress;
    }

    public static function get_http_referer() {
        // determine the visitors http referer (url they clicked on to get to your site)
        if (getenv('HTTP_REFERER')) {
            $referer = getenv('HTTP_REFERER');
        } else if ($_SERVER['HTTP_REFERER']) {
            $referer = $_SERVER['HTTP_REFERER'];
        }
        if (!preg_match("/^http:\/{2}/", $referer)) {
            $referer = '';
        }
        return urldecode($referer);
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
     * get number mobile
     * @param type $value
     * @param type $signature
     * @return type
     */
    public static final function getMobile($data, $signature, $cmd, $providerName, $serviceName, $subServiceName, $clientIp) {

        $response_code = WSMpsUtil::getMobile($data, $signature, $cmd, $providerName, $serviceName, $subServiceName, $clientIp);
        $mobile = null;

        if ($response_code == MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API) {
            $response_code = MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_GET_MOBILE_API;
        } else {
            $mobile = $response_code;
        }
        return $mobile;
    }

    /**
     * validate DB to MPS
     * @param type $data
     * @param type $signature
     * @param type $cmd
     * @param type $cpCode
     * @param type $service
     * @param type $subServiceName
     * @param type $clientIp
     * @return type
     */
    //hungtv45 fix for campuchia
    public static function checkLumitelNumber($msisdn) {
        $array_9 = array('85597', '85588', '85571', '85560', '85566', '85567', '85568', '85590', '85531');
        $msisdn2 = GpUtil::convertMsisdn($msisdn);

        if (strlen($msisdn2) == 12) {
            $start_9 = substr($msisdn2, 0, 5);
            if (in_array($start_9, $array_9)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Login by account MPS
     * @param type $data
     * @param type $signature
     * @param type $providerName
     * @param type $serviceName
     * @param type $msisdn
     * @param type $password
     * @return type
     */
    public static final function doLogin($data, $signature, $providerName, $serviceName, $subServiceName, $msisdn, $password, $sessionId) {

        $response_code = WSMpsUtil::doLogin($data, $signature, $providerName, $serviceName, $subServiceName, $msisdn, $password, $sessionId);

        if ($response_code == MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API) {
            $response_code = MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_CHARGING_API;
        }
        return $response_code;
    }

    /**
     * Check transaction by cp request id
     * @param type $providerName
     * @param type $serviceName
     * @param type $subServiceName
     * @param type $cpRequestId
     * @return type
     */
    public static final function doCheck($data, $signature, $providerName, $serviceName, $subServiceName, $cmd) {
        $response_code = WSMpsUtil::doCheck($data, $signature, $providerName, $serviceName, $subServiceName, $cmd);
        if ($response_code == MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API) {
            $response_code = MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_CHARGING_API;
        }
        return $response_code;
    }

    /**
     * get number mobile iwebvtc
     * @param type $data
     * @param type $signature
     * @param type $cpCode
     * @param type $clientIp
     * @param type $referer
     * @return type
     */
    public static final function doGetMobileIweb($data, $signature, $cpCode, $clientIp, $referer) {

        $response_code = WSMpsUtil::doGetMobileIweb($data, $signature, $cpCode, $clientIp, $referer);
        $mobile = null;

        if ($response_code == MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API) {
            $response_code = MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_GET_MOBILE_API;
        } else {
            $mobile = $response_code;
        }
        return $mobile;
    }

    public static final function doValidate($data, $signature, $cmd, $cpCode, $service, $subServiceName, $clientIp, $cpRequestId) {

        $response_code = WSMpsUtil::doValidate($data, $signature, $cmd, $cpCode, $service, $subServiceName, $clientIp,$cpRequestId);
        $mobile = null;

        if ($response_code == MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API) {
            $response_code = MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_GET_MOBILE_API;
        } else {
            $mobile = $response_code;
        }
        return $mobile;
    }

    /**
     * charge OTP
     * @param type $data 
     * @param type $signature
     * @param type $providerName
     * @param type $serviceName
     * @param type $subServiceName
     * @param type $cmd
     * @return type
     */
    public static final function doChargeOTP($data, $signature, $providerName, $serviceName, $subServiceName, $cmd) {

        $response_code = WSMpsUtil::doChargeOTP($data, $signature, $providerName, $serviceName, $subServiceName, $cmd);
        $result = null;

        if ($response_code == MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API) {
            $response_code = MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_GET_MOBILE_API;
        } else {
            $result = $response_code;
        }
        return $result;
    }

    /**
     * get number mobile Windows Phone
     * @param type $ipClient
     * @param type $userAgent
     * @param type $descriptions
     * @return type
     */
    public static final function doGetMobileWP($ipClient, $userAgent, $descriptions) {

        $response_code = WSMpsUtil::doGetMobileWP($ipClient, $userAgent, $descriptions);
        $mobile = null;

        if ($response_code == MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API) {
            $response_code = MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_GET_MOBILE_API;
        } else {
            $mobile = $response_code;
        }
        return $mobile;
    }

}
