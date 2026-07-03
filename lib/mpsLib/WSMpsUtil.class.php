<?php

/*
 *deploy for campuchia
 * hungtv45
 */
class WSMpsUtil {

    private static $client = null;
    public static $browser = null;
    private static $server = null;
    private static $uri = null;

    private static function setParam(array $data) {
        foreach ($data as &$value) {
            if (is_array($value)) {
                $value = soapify($value);
            }
        }
        return new SoapVar($data, SOAP_ENC_OBJECT);
    }
    
    public static function initVars($type) {
        if (MpsUtil::LB_USE > 0){
            WSMpsUtil::initVarsLB($type);
        } else {
            WSMpsUtil::initVarsNotLB($type);
        }
        
    }
    
    public static function initVarsNotLB($type) {
        switch ($type) {
            case 1:
                self::$server = MpsUtil::SERVER_MPS_mobile;
                self::$uri = MpsUtil::SERVER_MPS_mobile . 'ws_mobile/mobile?wsdl';
                break;
            case 2:
                self::$server = MpsUtil::SERVER_MPS_login . 'MPS/login';
                self::$uri = MpsUtil::SERVER_MPS_login . 'ws_login/login?wsdl';
                break;
            case 3:
                self::$server = MpsUtil::SERVER_MPS_validate . 'MPS/charge';
                self::$uri = MpsUtil::SERVER_MPS_validate . 'ws_validate/validate?wsdl';
                break;
            case 4:
                self::$server = MpsUtil::SERVER_MPS_check . 'ws_check/';
                self::$uri = MpsUtil::SERVER_MPS_check . 'ws_check/check?wsdl';
                break;
            case 5:
                self::$server = MpsUtil::SERVER_MPS_charge;
                self::$uri = MpsUtil::SERVER_MPS_charge . 'ws_charge/charge?wsdl';
                break;
            case 6:
                self::$server = MpsUtil::SERVER_LB . 'ws_iweb/';
                self::$uri = MpsUtil::SERVER_LB . 'ws_iweb/iweb?wsdl';
                break;
            case 7:
                self::$server = MpsUtil::SERVER_MPS_otp . 'MPS/otp';
                self::$uri = MpsUtil::SERVER_MPS_otp . 'ws_otp/otp?wsdl';
                break;
            case 8:
                self::$server = MpsUtil::SERVER_LB . 'ws_wp/';
                self::$uri = MpsUtil::SERVER_LB . 'ws_wp/wp?wsdl';
                break;
            case 9:
                self::$server = MpsUtil::SERVER_MPS_charge . 'MPS/charge';
                self::$uri = MpsUtil::SERVER_MPS_charge . 'ws_charge_ussd/charge?wsdl';
                break;
        }

        if (self::$client == null) {
            try {
                self::$client = new SoapClient(null, array(
                    'location' => self::$server . 'process/mps.mpsHttpSoap11Endpoint',
                    'uri' => self::$uri,
                    'connection_timeout' => MpsUtil::WS_TIME_OUT,
                    'trace' => true, 'exceptions' => true,
                    'cache_wsdl' => WSDL_CACHE_BOTH,
                    'style' => SOAP_DOCUMENT,
                    'use' => SOAP_LITERAL));
            } catch (Exception $ex) {
                if (sfContext::getInstance()->getConfiguration()->isDebug()) {
                    sfContext::getInstance()->getLogger()->err("SOAP FAIL. URL " + self::$uri + "-->" + $ex->getMessage());
                }
                $this->redirect404();
            }
        }
    }

    public static function initVarsLB($type) {
        
     switch ($type) {            
            case 1:
//                hungtv45 : use nginx for service getmobi
                self::$server = MpsUtil::SERVER_LB . 'ws_mobile/';
                self::$uri = MpsUtil::SERVER_LB . 'ws_mobile/mobile?wsdl';
                break;
            case 2:
                self::$server = MpsUtil::SERVER_LB . 'ws_login/';
                self::$uri = MpsUtil::SERVER_LB.'ws_login/login?wsdl';
                break;
            case 3:
                self::$server = MpsUtil::SERVER_LB . 'ws_validate/';
                self::$uri = MpsUtil::SERVER_LB . 'ws_validate/validate?wsdl';
                break;
            case 4:
                self::$server = MpsUtil::SERVER_LB . 'ws_check/';
                self::$uri = MpsUtil::SERVER_LB . 'ws_check/check?wsdl';
                break;
            case 5:
                self::$server = MpsUtil::SERVER_LB . 'ws_charge/';
                self::$uri = MpsUtil::SERVER_LB . 'ws_charge/charge?wsdl';
                break;
            case 6:
                self::$server = MpsUtil::SERVER_LB . 'ws_iweb/';
                self::$uri = MpsUtil::SERVER_LB . 'ws_iweb/iweb?wsdl';
                break;
            case 7:
                self::$server = MpsUtil::SERVER_LB . 'ws_otp/';
                self::$uri = MpsUtil::SERVER_LB . 'ws_otp/otp?wsdl';
                break;
            case 8:
                self::$server = MpsUtil::SERVER_LB . 'ws_wp/';
                self::$uri = MpsUtil::SERVER_LB . 'ws_wp/wp?wsdl';
                break;
            case 9:
                self::$server = MpsUtil::SERVER_LB . 'ws_charge_ussd/';
                self::$uri = MpsUtil::SERVER_LB . 'ws_charge_ussd/charge?wsdl';
                break;
        }
        
        if (self::$client == null) {
            try {
				//VTPHelper::writeLog('haind25 call ' . self::$uri, 'radius' . date('Ymd'));
				// die(self::$server);
                self::$client = new SoapClient(null, array(
                    'location' => self::$server . 'process/mps.mpsHttpSoap11Endpoint',
                    'uri' => self::$uri,
                    'connection_timeout' => MpsUtil::WS_TIME_OUT,
                    'trace' => true, 'exceptions' => true,
                    'cache_wsdl' => WSDL_CACHE_BOTH,
                    'style' => SOAP_DOCUMENT,
                    'use' => SOAP_LITERAL));
					//die("ok");
            } catch (Exception $ex) {
				//die($ex->getMessage());
                if (sfContext::getInstance()->getConfiguration()->isDebug()) {
                    sfContext::getInstance()->getLogger()->err("SOAP FAIL. URL " + MpsUtil::SERVER_LB + "-->" + $ex->getMessage());
                }
                $this->redirect404();
            }
        }   
    }
    
    /**
     * Validate db     
     * @return type
     */
    public static function doValidate($data, $signature, $cmd, $providerName, $serviceName, $subServiceName, $clientIp, $cpRequestId, $headerMsisdn) {
        self::initVars(3);
//        die("den ay roi 999999");
        $params = self::setParam(array('data' => $data, 'signature' => urlencode($signature), 'cmd' => $cmd, 'providerName' => $providerName,
            'serviceName' => $serviceName, 'subServiceName' => $subServiceName, 'clientIp' => $clientIp, 'cpRequestId' => $cpRequestId, 'headerMsisdn' => $headerMsisdn));
        try {
            if (self::$client) {
                $response_code = self::$client->doValidate(new SoapParam($params, 'doValidate'));
                return urldecode($response_code);
            } else {
                $response_code = MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
            }
        } catch (Exception $ex) {
            if (sfContext::getInstance()->getConfiguration()->isDebug()) {
                sfContext::getInstance()->getLogger()->err($ex->getMessage());
            }
            return MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
        }
        if (sfContext::getInstance()->getConfiguration()->isDebug()) {
            if (self::$client) {
                sfContext::getInstance()->getLogger()->debug(self::$client->__getLastRequest());
            }
        }
        return $response_code;
    }

    /**
     * get mobile     
     * @return type
     */
    public static function getMobile($data, $signature, $cmd, $providerName, $serviceName, $subServiceName, $clientIp, $headerMsisdn) {
        self::initVars(1);
        $params = self::setParam(array('data' => $data, 'signature' => urlencode($signature), 'cmd' => $cmd,
                    'providerName' => $providerName, 'serviceName' => $serviceName, 'subServiceName' => $subServiceName, 'clientIp' => $clientIp, 'headerMsisdn' => $headerMsisdn));
        try {
            if (self::$client) {
                $response_code = self::$client->getMobile(new SoapParam($params, 'getMobile'));
                return urldecode($response_code);
            } else {
                $response_code = MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
            }
        } catch (Exception $ex) {
            if (sfContext::getInstance()->getConfiguration()->isDebug()) {
                sfContext::getInstance()->getLogger()->err($ex->getMessage());
            }
            return MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
        }
        if (sfContext::getInstance()->getConfiguration()->isDebug()) {
            if (self::$client) {
                sfContext::getInstance()->getLogger()->debug(self::$client->__getLastRequest());
            }
        }
        return $response_code;
    }
    /**
     * payment by account mobile     
     */
    public static function doCharge($transId, $clientIp, $cpRequestId, $serviceName, 
            $serviceCode, $subServiceName, $providerName, $price, 
            $cmd, $categoryName, $msisdn, $source, $nameItem, $contents, $otpCode) {
//        die("den day 2222");
        self::initVars(5);
        $params = self::setParam(array('transId' => $transId, 'clientIp' => $clientIp,
                    'cpRequestId' => $cpRequestId, 'serviceName' => $serviceName, 'serviceCode' => $serviceCode,
                    'subServiceName' => $subServiceName, 'providerName' => $providerName, 'price' => $price,
                    'cmd' => $cmd, 'categoryName' => $categoryName, 'msisdn' => $msisdn,
                    'source' => $source, 'nameItem' => $nameItem, 'contents' => $contents, 'otpCode' => $otpCode));
        try {
            if (self::$client) {
                $response_code = self::$client->doCharge(new SoapParam($params, 'doCharge'));
                return urldecode($response_code);
            } else {
                $response_code = MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
            }
        } catch (Exception $ex) {
            if (sfContext::getInstance()->getConfiguration()->isDebug()) {
                sfContext::getInstance()->getLogger()->err($ex->getMessage());
            }
            return MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
        }
        if (sfContext::getInstance()->getConfiguration()->isDebug()) {
            if (self::$client) {
                sfContext::getInstance()->getLogger()->debug(self::$client->__getLastRequest());
            }
        }
        return $response_code;
    }
    
     /**
     * authen  
     */
    public static function doAuthen($data, $signature, $providerName, $serviceName, $subServiceName, $cmd) {
        self::initVars(5);
        $params = self::setParam(array('data' => $data, 'signature' => urlencode($signature), 'cmd' => $cmd, 'providerName' => $providerName, 'serviceName' => $serviceName, 'subServiceName' => $subServiceName));
        try {
            if (self::$client) {
                $response_code = self::$client->doAuthen(new SoapParam($params, 'doAuthen'));
                return urldecode($response_code);
            } else {
                $response_code = MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
            }
        } catch (Exception $ex) {
            if (sfContext::getInstance()->getConfiguration()->isDebug()) {
                sfContext::getInstance()->getLogger()->err($ex->getMessage());
            }
            return MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
        }
        if (sfContext::getInstance()->getConfiguration()->isDebug()) {
            if (self::$client) {
                sfContext::getInstance()->getLogger()->debug(self::$client->__getLastRequest());
            }
        }
        return $response_code;
    }
    
     /**
     * authen by OTP   
     */
    public static function doAuthenOTP($data, $signature, $providerName, $serviceName, $subServiceName, $cmd) {
        self::initVars(5);
        $params = self::setParam(array('data' => $data, 'signature' => urlencode($signature), 'cmd' => $cmd, 'providerName' => $providerName, 'serviceName' => $serviceName, 'subServiceName' => $subServiceName));
        try {
            if (self::$client) {
                $response_code = self::$client->doAuthenOTP(new SoapParam($params, 'doAuthenOTP'));
                return urldecode($response_code);
            } else {
                $response_code = MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
            }
        } catch (Exception $ex) {
            if (sfContext::getInstance()->getConfiguration()->isDebug()) {
                sfContext::getInstance()->getLogger()->err($ex->getMessage());
            }
            return MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
        }
        if (sfContext::getInstance()->getConfiguration()->isDebug()) {
            if (self::$client) {
                sfContext::getInstance()->getLogger()->debug(self::$client->__getLastRequest());
            }
        }
        return $response_code;
    }

    /**
     * payment  account Mobile by  USSD    
     * @return type
     */
    public static function doConfirm($transId, $clientIp, $cpRequestId, $serviceName, 
            $serviceCode, $subServiceName, $providerName, $price, 
            $cmd, $categoryName, $msisdn, $source, $nameItem) {
        self::initVars(9);
//         die('aa');
        $params = self::setParam(array('transId' => $transId, 'clientIp' => $clientIp,
                    'cpRequestId' => $cpRequestId, 'serviceName' => $serviceName, 'serviceCode' => $serviceCode,
                    'subServiceName' => $subServiceName, 'providerName' => $providerName, 'price' => $price,
                    'cmd' => $cmd, 'categoryName' => $categoryName, 'msisdn' => $msisdn,
                    'source' => $source, 'nameItem' => $nameItem));
        try {
            if (self::$client) {
                $response_code = self::$client->doConfirm(new SoapParam($params, 'doChargeUSSD'));
//                die('$response_code');
                return urldecode($response_code);
            } else {
                $response_code = MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
            }
        } catch (Exception $ex) {
            if (sfContext::getInstance()->getConfiguration()->isDebug()) {
                sfContext::getInstance()->getLogger()->err($ex->getMessage());
            }
            return MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
        }
        if (sfContext::getInstance()->getConfiguration()->isDebug()) {
            if (self::$client) {
                sfContext::getInstance()->getLogger()->debug(self::$client->__getLastRequest());
            }
        }
        return $response_code;
    }
    
    
    public static function doLandingOtp($transId, $clientIp, $cpRequestId, $serviceName, 
            $serviceCode, $subServiceName, $providerName, $price, 
            $cmd, $categoryName, $msisdn, $source, $otp_type,$otp_code) {
        self::initVars(9);
//         die('aa');
        $params = self::setParam(array('transId' => $transId, 'clientIp' => $clientIp,
                    'cpRequestId' => $cpRequestId, 'serviceName' => $serviceName, 'serviceCode' => $serviceCode,
                    'subServiceName' => $subServiceName, 'providerName' => $providerName, 'price' => $price,
                    'cmd' => $cmd, 'categoryName' => $categoryName, 'msisdn' => $msisdn,
                    'source' => $source, 'otp_type' => $otp_type, 'otp_code' => $otp_code));
        try {
            if (self::$client) {
                $response_code = self::$client->doLandingOtp(new SoapParam($params, 'doLandingOtp'));
//                die('$response_code');
                return urldecode($response_code);
            } else {
                $response_code = MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
            }
        } catch (Exception $ex) {
            if (sfContext::getInstance()->getConfiguration()->isDebug()) {
                sfContext::getInstance()->getLogger()->err($ex->getMessage());
            }
            return MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
        }
        if (sfContext::getInstance()->getConfiguration()->isDebug()) {
            if (self::$client) {
                sfContext::getInstance()->getLogger()->debug(self::$client->__getLastRequest());
            }
        }
        return $response_code;
    }

    public static function doLandingUssdConfirm($transId, $clientIp, $cpRequestId, $serviceName, 
            $serviceCode, $subServiceName, $providerName, $price, 
            $cmd, $categoryName, $msisdn, $source) {
        self::initVars(9);
//         die('aa');
        $params = self::setParam(array('transId' => $transId, 'clientIp' => $clientIp,
                    'cpRequestId' => $cpRequestId, 'serviceName' => $serviceName, 'serviceCode' => $serviceCode,
                    'subServiceName' => $subServiceName, 'providerName' => $providerName, 'price' => $price,
                    'cmd' => $cmd, 'categoryName' => $categoryName, 'msisdn' => $msisdn,
                    'source' => $source));
        try {
            if (self::$client) {
                $response_code = self::$client->doLandingUssdConfirm(new SoapParam($params, 'doLandingUssdConfirm'));
//                die('$response_code');
                return urldecode($response_code);
            } else {
                $response_code = MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
            }
        } catch (Exception $ex) {
            if (sfContext::getInstance()->getConfiguration()->isDebug()) {
                sfContext::getInstance()->getLogger()->err($ex->getMessage());
            }
            return MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
        }
        if (sfContext::getInstance()->getConfiguration()->isDebug()) {
            if (self::$client) {
                sfContext::getInstance()->getLogger()->debug(self::$client->__getLastRequest());
            }
        }
        return $response_code;
    }
    
    public static function doLandingOtpSubmit($transId, $clientIp, $cpRequestId, $serviceName, 
            $serviceCode, $subServiceName, $providerName, $price, 
            $cmd, $categoryName, $msisdn, $source, $otp_type) {
        self::initVars(9);
//         die('aa');
        $params = self::setParam(array('transId' => $transId, 'clientIp' => $clientIp,
                    'cpRequestId' => $cpRequestId, 'serviceName' => $serviceName, 'serviceCode' => $serviceCode,
                    'subServiceName' => $subServiceName, 'providerName' => $providerName, 'price' => $price,
                    'cmd' => $cmd, 'categoryName' => $categoryName, 'msisdn' => $msisdn,
                    'source' => $source, 'otp_type' => $otp_type, 'otp_type' => $otp_type));
        try {
            if (self::$client) {
                $response_code = self::$client->doLandingOtp(new SoapParam($params, 'doLandingOtp'));
//                die('$response_code');
                return urldecode($response_code);
            } else {
                $response_code = MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
            }
        } catch (Exception $ex) {
            if (sfContext::getInstance()->getConfiguration()->isDebug()) {
                sfContext::getInstance()->getLogger()->err($ex->getMessage());
            }
            return MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
        }
        if (sfContext::getInstance()->getConfiguration()->isDebug()) {
            if (self::$client) {
                sfContext::getInstance()->getLogger()->debug(self::$client->__getLastRequest());
            }
        }
        return $response_code;
    }
    
    public static function doLandingVaaa($transId, $clientIp, $cpRequestId, $serviceName, $serviceCode, 
            $subServiceName,$providerName, $price, $cmd, $categoryName, $msisdn, $source) {
        self::initVars(9);
        $params = self::setParam(array('transId' => $transId, 'clientIp' => $clientIp,
                    'cpRequestId' => $cpRequestId, 'serviceName' => $serviceName, 'serviceCode' => $serviceCode,
                    'subServiceName' => $subServiceName, 'providerName' => $providerName, 'price' => $price,
                    'cmd' => $cmd, 'categoryName' => $categoryName, 'msisdn' => $msisdn,
                    'source' => $source));
        try {
            if (self::$client) {
                $response_code = self::$client->doLandingVaaa(new SoapParam($params, 'doLandingVaaa'));
//                die('$response_code');
                return urldecode($response_code);
            } else {
                $response_code = MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
            }
        } catch (Exception $ex) {
            if (sfContext::getInstance()->getConfiguration()->isDebug()) {
                sfContext::getInstance()->getLogger()->err($ex->getMessage());
            }
            return MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
        }
        if (sfContext::getInstance()->getConfiguration()->isDebug()) {
            if (self::$client) {
                sfContext::getInstance()->getLogger()->debug(self::$client->__getLastRequest());
            }
        }
        return $response_code;
    }
    
    /**
     * login account MPS
     * @return type
     */
    public static function doLogin($data, $signature, $providerName, $serviceName, $subServiceName, $msisdn, $password, $sessionId) {
        self::initVars(2);        
        $params = self::setParam(array('data' => $data, 'signature' => $signature,
                    'providerName' => $providerName, 'serviceName' => $serviceName,
                    'subServiceName' => $subServiceName, 'msisdn' => $msisdn,
                    'password' => $password, 'sessionId' => $sessionId));
        try {
            if (self::$client) {
                $response_code = self::$client->doLogin(new SoapParam($params, 'doLogin'));                
                return urldecode($response_code);
            } else {
                $response_code = MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
            }
        } catch (Exception $ex) {
            if (sfContext::getInstance()->getConfiguration()->isDebug()) {
                sfContext::getInstance()->getLogger()->err($ex->getMessage());
            }
            return MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
        }
        if (sfContext::getInstance()->getConfiguration()->isDebug()) {
            if (self::$client) {
                sfContext::getInstance()->getLogger()->debug(self::$client->__getLastRequest());
            }
        }
        return $response_code;
    }

    /**
     * check data input    
     * @return type
     */
    public static function doCheck($data, $signature, $providerName, $serviceName, $subServiceName, $cmd) {        
        self::initVars(4);
        $params = self::setParam(array('data' => $data, 'signature' => urlencode($signature), 'providerName' => $providerName,
                    'serviceName' => $serviceName, 'subServiceName' => $subServiceName, 'cmd' => $cmd));
        try {
            if (self::$client) {
                $response_code = self::$client->doCheck(new SoapParam($params, 'doCheck'));
                return urldecode($response_code);
            } else {
                $response_code = MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
            }
        } catch (Exception $ex) {
            if (sfContext::getInstance()->getConfiguration()->isDebug()) {
                sfContext::getInstance()->getLogger()->err($ex->getMessage());
            }
            return MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
        }
        if (sfContext::getInstance()->getConfiguration()->isDebug()) {
            if (self::$client) {
                sfContext::getInstance()->getLogger()->debug(self::$client->__getLastRequest());
            }
        }
        return $response_code;
    }

    /**
     * get number mobile cp iweb   
     * @return type
     */
    public static function doGetMobileIweb($data, $signature, $cpCode, $clientIp, $referer) {
        self::initVars(6);
        $params = self::setParam(array('data' => $data, 'signature' => urlencode($signature),
                    'cpCode' => $cpCode, 'clientIp' => $clientIp, 'referer' => $referer));
        try {
            if (self::$client) {
                $response_code = self::$client->getMobileIweb(new SoapParam($params, 'getMobileIweb'));
                return urldecode($response_code);
            } else {
                $response_code = MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
            }
        } catch (Exception $ex) {
            if (sfContext::getInstance()->getConfiguration()->isDebug()) {
                sfContext::getInstance()->getLogger()->err($ex->getMessage());
            }
            return MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
        }
        if (sfContext::getInstance()->getConfiguration()->isDebug()) {
            if (self::$client) {
                sfContext::getInstance()->getLogger()->debug(self::$client->__getLastRequest());
            }
        }
        return $response_code;
    }

    /**
     * payment by OTP    
     * @return type
     */
    public static function doChargeOTP($data, $signature, $providerName, $serviceName, $subServiceName, $cmd) {
        self::initVars(7);
        $params = self::setParam(array('data' => $data, 'signature' => urlencode($signature), 'cmd' => $cmd,
                    'providerName' => $providerName, 'serviceName' => $serviceName, 'subServiceName' => $subServiceName));
        try {
            if (self::$client) {
                $response_code = self::$client->doChargeOTP(new SoapParam($params, 'doChargeOTP'));
                return urldecode($response_code);
            } else {
                $response_code = MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
            }
        } catch (Exception $ex) {
            if (sfContext::getInstance()->getConfiguration()->isDebug()) {
                sfContext::getInstance()->getLogger()->err($ex->getMessage());
            }
            return MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
        }
        if (sfContext::getInstance()->getConfiguration()->isDebug()) {
            if (self::$client) {
                sfContext::getInstance()->getLogger()->debug(self::$client->__getLastRequest());
            }
        }
        return $response_code;
    }
    
    /**
     * get number mobile Windows Phone    
     * @return type
     */
    public static function doGetMobileWP($ipClient, $userAgent, $descriptions) {
        self::initVars(8);
        $params = self::setParam(array('ipClient' => $ipClient, 'userAgent' => $userAgent, 
            'descriptions' => $descriptions));
        try {
            if (self::$client) {
                $response_code = self::$client->getMobileWP(new SoapParam($params, 'getMobileWP'));
                return urldecode($response_code);
            } else {
                $response_code = MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
            }
        } catch (Exception $ex) {
            if (sfContext::getInstance()->getConfiguration()->isDebug()) {
                sfContext::getInstance()->getLogger()->err($ex->getMessage());
            }
            return MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
        }
        if (sfContext::getInstance()->getConfiguration()->isDebug()) {
            if (self::$client) {
                sfContext::getInstance()->getLogger()->debug(self::$client->__getLastRequest());
            }
        }
        return $response_code;
    }

    public static function get_data($url, array $responseCode = null) {
        self::initVars();
        try {
            $browser = self::$browser->get($url);
            $response = $browser->getResponseText();
            $errcode = $browser->getResponseCode();
            if ($responseCode && !in_array($errcode, $responseCode)) {
                return null;
            }
            return trim($response);
        } catch (Exception $ex) {
            if (sfContext::getInstance()->getConfiguration()->isDebug()) {
                sfContext::getInstance()->getLogger()->err('Exception when connection to url: ' . $url . ' --> ' . $ex);
            }
            return MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
        }
    }
    
    public static function getResponseCode($url) {
        self::initVars();
        try {
            return self::$browser->get($url)->getResponseCode();
        } catch (Exception $ex) {
            if (sfContext::getInstance()->getConfiguration()->isDebug()) {
                sfContext::getInstance()->getLogger()->err('Exception when connection to url: ' . $url . ' --> ' . $ex);
            }
            return MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
        }
    }
}

?>
