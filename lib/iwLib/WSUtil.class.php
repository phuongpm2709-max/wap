<?php

/*
 * @(#)WSUtil.php 1.0 18/02/2013 9:02:34 AM
 *
 *  Copyright 2013 Viettel Telecom. All rights reserved.
 *  VIETTEL PROPRIETARY/CONFIDENTIAL. Use is subject to license terms.
 */

/**
 * @author manhps
 * @since 18/02/2013
 */
class WSUtil {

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
        switch ($type) {
            case 1:
                self::$server = IwUtil::SERVER_MOBILE;
                self::$uri = IwUtil::SERVER_MOBILE . 'EBP/mobile?wsdl';
                break;
            case 2:
                self::$server = IwUtil::SERVER_CHARGE;
                self::$uri = IwUtil::SERVER_CHARGE . 'EBP/charge?wsdl';
                break;
            case 3:
                self::$server = IwUtil::SERVER_CHARGE;
                self::$uri = IwUtil::SERVER_CHARGE . 'ws/check?wsdl';
                break;
            default:
                self::$server = IwUtil::SERVER_CHARGE;
                self::$uri = IwUtil::SERVER_CHARGE . 'api/charge?wsdl';
                break;
        }
        if (self::$client == null) {
            try {
                self::$client = new SoapClient(null, array(
                    'location' => self::$server . 'api/process/iwebgate.iwebgateHttpSoap11Endpoint',
                    'uri' => self::$uri,
                    'connection_timeout' => IwUtil::WS_TIME_OUT,
                    'trace' => true, 'exceptions' => true,
                    'cache_wsdl' => WSDL_CACHE_BOTH,
                    'style' => SOAP_DOCUMENT,
                    'use' => SOAP_LITERAL));
                if ($type == '3') {
                    self::$client = new SoapClient(null, array(
                        'location' => self::$server . 'ws/process/iwebgate.iwebgateHttpSoap11Endpoint',
                        'uri' => self::$uri,
                        'connection_timeout' => IwUtil::WS_TIME_OUT,
                        'trace' => true, 'exceptions' => true,
                        'cache_wsdl' => WSDL_CACHE_BOTH,
                        'style' => SOAP_DOCUMENT,
                        'use' => SOAP_LITERAL));
                }
            } catch (Exception $ex) {
                if (sfContext::getInstance()->getConfiguration()->isDebug()) {
                    sfContext::getInstance()->getLogger()->err("SOAP FAIL. URL " + IwUtil::SERVER_CHARGE + "-->" + $ex->getMessage());
                }
            }
        }
    }

    /**
     * Lay so mobile
     * @param type $value
     * @param string $signature
     * @return type
     */
    public static function getMobile($data, $signature, $ip, $clientIp) {
        self::initVars(1);
        $params = self::setParam(array('data' => $data, 'signature' => urlencode($signature), 'cpCode' => $ip, 'clientIp' => $clientIp));
//        die($clientIp);
        try {
            if (self::$client) {
                //$response_code = self::$client->getMobile(array('data' => $data, 'signature' => urlencode($signature), 'ip' => $ip, 'clientIp' => $clientIp));
                $response_code = self::$client->getMobile(new SoapParam($params, 'getMobile'));
//                die($response_code);
                //return $response_code->return;
                return urldecode($response_code);
            } else {
                $response_code = IwErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
            }
        } catch (Exception $ex) {
            if (sfContext::getInstance()->getConfiguration()->isDebug()) {
                sfContext::getInstance()->getLogger()->err($ex->getMessage());
            }
            return IwErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
        }
        if (sfContext::getInstance()->getConfiguration()->isDebug()) {
            if (self::$client) {
                sfContext::getInstance()->getLogger()->debug(self::$client->__getLastRequest());
            }
        }
        return $response_code;
    }

    /**
     * Lay so mobile
     * @param type $value
     * @param string $signature
     * @return type
     */
    public static function doCharge($mobileRequestId, $payment, $categoryItem, $nameItem, $mobile, $amount, $cpCode, $clientIp, $cpRequestId) {
        self::initVars(2);
        $params = self::setParam(array('mobileRequestId' => $mobileRequestId, 'payment' => $payment,
                    'categoryItem' => $categoryItem, 'nameItem' => $nameItem,
                    'mobile' => $mobile, 'amount' => $amount,
                    'cpCode' => $cpCode, 'clientIp' => $clientIp, 'cpRequestId' => $cpRequestId
        ));
        try {
            if (self::$client) {
                //$response_code = self::$client->doCharge(array('requestId' => $mobileRequestId, 'payment' => $payment));
                $response_code = self::$client->doCharge(new SoapParam($params, 'doCharge'));
                //return $response_code->return;
                return urldecode($response_code);
            } else {
                $response_code = IwErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
            }
        } catch (Exception $ex) {
            if (sfContext::getInstance()->getConfiguration()->isDebug()) {
                sfContext::getInstance()->getLogger()->err($ex->getMessage());
            }
            return IwErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
        }
        if (sfContext::getInstance()->getConfiguration()->isDebug()) {
            if (self::$client) {
                sfContext::getInstance()->getLogger()->debug(self::$client->__getLastRequest());
            }
        }
        return $response_code;
    }

    /**
     * kiem tra trang thai giao dich
     * @param type $cpCode
     * @param type $cpRequestId
     * @return type
     */
    public static function doCheck($cpCode, $cpRequestId) {
        self::initVars(3);
        $params = self::setParam(array('cpCode' => $cpCode, 'cpRequestId' => $cpRequestId));
        try {
            if (self::$client) {
                $response_code = self::$client->doCheck(new SoapParam($params, 'doCheck'));
                return urldecode($response_code);
            } else {
                $response_code = IwErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
            }
        } catch (Exception $ex) {
            if (sfContext::getInstance()->getConfiguration()->isDebug()) {
                sfContext::getInstance()->getLogger()->err($ex->getMessage());
            }
            return IwErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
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
            return IwErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
        }
    }

    /**
     * get response code
     * @param <type> $url
     * @return <type>
     */
    public static function getResponseCode($url) {
        self::initVars();
        try {
            return self::$browser->get($url)->getResponseCode();
        } catch (Exception $ex) {
            if (sfContext::getInstance()->getConfiguration()->isDebug()) {
                sfContext::getInstance()->getLogger()->err('Exception when connection to url: ' . $url . ' --> ' . $ex);
            }
            return IwErrorCode::ERR_EXCEPTION_WHEN_CALL_API;
        }
    }

}

?>
