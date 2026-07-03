<?php

class mainActions extends sfActions {

    public function executeIndex(sfWebRequest $request) {
        $this->redirect404();
    }

    public function executeError404(sfWebRequest $request) {
        
    }

    public function executeCharge(sfWebRequest $request) {
        try {           
            $linkReferer = MpsUtil::get_http_referer();
            $clientIp = MpsUtil::getClientIp();
            $dataParse = NULL;            
            $data = $request->getParameter('data', null);
            $signature = $request->getParameter('signature', null);
            $cpCode = $request->getParameter('cpCode', null);
//            if ($cpCode == '036') {
//                $this->redirect404();
//            }
//            if (substr_count($linkReferer, "http://") >= 2 || (substr_count($linkReferer, "http://") < 1)) {
//                            $this->redirect404();
//                        }
//            if ($cpCode == '001') {
//                $clientIp = '10.143.122.86';
//                die(getenv('HTTP_REFERER'));
//            }
            if (IwString::IsNullOrEmptyString($data) || IwString::IsNullOrEmptyString($signature) || IwString::IsNullOrEmptyString($cpCode)) {
                $this->redirect404();
            } else {
                //check radius, kiem tra so dien thoai
                //re nhanh iweb phase 2 sang iweb-mps
                if ($cpCode == '001' || $cpCode == '043' || $cpCode == '036' || $cpCode == '041' || $cpCode == '042' || $cpCode == '005' || $cpCode == '020' || $cpCode == '022' || $cpCode == '016' || $cpCode == '039' || $cpCode == '013' || $cpCode == '024' || $cpCode == '008' || $cpCode == '027' || $cpCode == '037' || $cpCode == '033' || $cpCode == '015' || $cpCode == '002' || $cpCode == '017') {
//                    $linkReferer = MpsUtil::get_http_referer();
                    $dataReturn = MpsUtil::doGetMobileIweb($data, $signature, $cpCode, $clientIp, $linkReferer);
                    if (preg_match("/^http:\/{2}/", $dataReturn)) {
                        $this->redirect($dataReturn);
                    }
                    if (!(substr_count($linkReferer, "http://") == 1)) {
                        $this->redirect404();
                    }
                    parse_str($dataReturn, $dataParse);
                    $this->getUser()->getAttributeHolder()->clear();
                    if (!MpsString::IsNullOrEmptyString($dataParse['transId'])) {
                        $this->getUser()->setAttribute('transId', $dataParse['transId']);
                        if (!MpsString::IsNullOrEmptyString($dataParse['nameItem'])) {
                            $this->getUser()->setAttribute('nameItem', $dataParse['nameItem']);
                        } else if (!MpsString::IsNullOrEmptyString($dataParse['subService'])) {
                            $this->getUser()->setAttribute('subServiceName', $dataParse['subService']);
                        }
                        if (!MpsString::IsNullOrEmptyString($dataParse['price'])) {
                            $this->getUser()->setAttribute('price', $dataParse['price']);
                        }
                        if (!MpsString::IsNullOrEmptyString($dataParse['serviceName'])) {
                            $this->getUser()->setAttribute('serviceName', $dataParse['serviceName']);
                        }
                        if (!MpsString::IsNullOrEmptyString($dataParse['serviceCode'])) {
                            $this->getUser()->setAttribute('serviceCode', $dataParse['serviceCode']);
                        }
                        if (!MpsString::IsNullOrEmptyString($dataParse['subServiceName'])) {
                            $this->getUser()->setAttribute('subServiceName', $dataParse['subServiceName']);
                        }
                        if (!MpsString::IsNullOrEmptyString($dataParse['categoryName'])) {
                            $this->getUser()->setAttribute('categoryName', $dataParse['categoryName']);
                        }
                        if (!MpsString::IsNullOrEmptyString($dataParse['msisdn'])) {
                            $this->getUser()->setAttribute('msisdn', $dataParse['msisdn']);
                        }
                        if (!MpsString::IsNullOrEmptyString($dataParse['subsType'])) {
                            $this->getUser()->setAttribute('subsType', $dataParse['subsType']);
                        }
                        if (!MpsString::IsNullOrEmptyString($dataParse['source'])) {
                            $this->getUser()->setAttribute('source', $dataParse['source']);
                        }
                        if (!MpsString::IsNullOrEmptyString($dataParse['cmd'])) {
                            $this->getUser()->setAttribute('cmd', $dataParse['cmd']);
                        }
                        if (!MpsString::IsNullOrEmptyString($dataParse['cpRequestId'])) {
                            $this->getUser()->setAttribute('cpRequestId', $dataParse['cpRequestId']);
                        }
                        $this->getUser()->setAttribute('providerName', $dataParse['providerName']);
                        $this->getUser()->setAttribute('captcha', $dataParse['captcha'], null);

                        //gen captcha va ma hoa lai
//                        $arrayCaptcha = IwUtil::genCap();                        
//                        $this->getUser()->setAttribute('res', $arrayCaptcha['res']);                                                                                                                       
//                        $this->getUser()->setAttribute('encrypted', IwUtil::enc_encrypt($arrayCaptcha['mcap']));                                                                                                                       
                        //check request tu gate ngam
//                        if (substr_count($linkReferer, "http://") >= 2 
//                                || (substr_count($linkReferer, "http://") < 1 && $cpCode == '036')
//                                || (substr_count($linkReferer, "http://") < 1 && $cpCode == '005')) {

                        $link = $this->getController()->genUrl('@mps_confirm');
                        $this->redirect($link);
                    }
                } else {

                    $dataReturn = IwUtil::getMobile($data, $signature, $cpCode, $clientIp);
                    parse_str($dataReturn, $dataParse);
                    if (!IwString::IsNullOrEmptyString($dataParse['mobileRequestId'])) {
                        $this->getUser()->setAttribute('mobileRequestId', $dataParse['mobileRequestId']);
                        $this->getUser()->setAttribute('nameTrade', $dataParse['nameTrade']);
                        $this->getUser()->setAttribute('nameItem', $dataParse['nameItem']);
                        $this->getUser()->setAttribute('amount', $dataParse['amount']);
                        $this->getUser()->setAttribute('categoryItem', $dataParse['categoryItem']);
                        $this->getUser()->setAttribute('mobile', $dataParse['mobile']);
                        $this->getUser()->setAttribute('cpCode', $dataParse['cpCode']);
                        $this->getUser()->setAttribute('clientIp', $dataParse['clientIp']);
                        $this->getUser()->setAttribute('cpRequestId', $dataParse['cpRequestId']);

                        //gen captcha va ma hoa lai
//                        $arrayCaptcha = IwUtil::genCap();
//                        $this->getUser()->setAttribute('res', $arrayCaptcha['res']);
//                        $this->getUser()->setAttribute('encrypted', IwUtil::enc_encrypt($arrayCaptcha['mcap']));

                        $link = $this->getController()->genUrl('@checkout');
                    } else {
                        $link = $dataReturn;
                    }
                    //check request tu gate ngam
                    if (!(substr_count($linkReferer, "http://") == 1)) {
                        $this->redirect404();
                    }
                    $this->redirect($link);
                }
            }
        } catch (sfError404Exception $ex) {
            $this->getUser()->setFlash('error', $ex->getMessage(), true);
            $this->redirect404();
        }
    }

    public function executeMobile(sfWebRequest $request) {
        try {
//            die(var_dump($request));
            $mobile = getenv('HTTP_MSISDN');
            $userAgent = $request->getHttpHeader('User-Agent');
            // $ipClient = getenv('HTTP_CLIENT_IP');
            // $ipClient = '171.238.17.69';
            // $httpForward = getenv('HTTP_FORWARDED_FOR');
            $listIP = getenv('HTTP_X_FORWARDED_FOR');
            $arrayIP = explode(",", $listIP);
            $httpForward = $arrayIP[0];
//            $ipClient = $arrayIP[sizeof($arrayIP) - 1];
            $ipClient = IwUtil::getClientIp();
            $cpCode = $request->getParameter('cpCode', null);
            $data = $request->getParameter('data', null);
            $signature = $request->getParameter('signature', null);
            if (IwString::IsNullOrEmptyString($data) || IwString::IsNullOrEmptyString($signature)) {
                $this->redirect404();
            } 
//            else {
            //check radius, kiem tra so dien thoai                
//                $url_refer = $request->getReferer() ? $request->getReferer() : $request->getHost();
//                $parse = parse_url($url_refer);
            if (IwString::IsNullOrEmptyString($mobile)) {
//                $mobile = IwUtil::getMobile(null, null, null, $ipClient);
                $mobile = IwUtil::getMobile($data, $signature, $cpCode, $ipClient);
                
                
//                if (!IwString::IsNullOrEmptyString($mobileRequestId)) {
//                    return $this->renderText($mobileRequestId);
//                }
//            }            
            }
            $this->getUser()->setAttribute('mobile', $mobile);
            $this->getUser()->setAttribute('ipClient', $ipClient);
            $this->getUser()->setAttribute('httpForward', $httpForward);
            $this->getUser()->setAttribute('userAgent', $userAgent);
        } catch (sfError404Exception $ex) {
            $this->getUser()->setFlash('error', $ex->getMessage(), true);
            $this->redirect404();
        }
    }

    /**
     * Kiem tra trang thai giao dich
     * @param sfWebRequest $request
     * @return type
     */
    public function executeCheck(sfWebRequest $request) {
        try {
            $cpCode = $request->getParameter('cpCode', null);
            $cpRequestId = $request->getParameter('cpRequestId', null);
            if (IwString::IsNullOrEmptyString($cpCode) || IwString::IsNullOrEmptyString($cpRequestId)) {
                $this->redirect404();
            } else {
                $valueReturn = IwUtil::doCheck($cpCode, $cpRequestId);
                if (!IwString::IsNullOrEmptyString($valueReturn)) {
                    return $this->renderText($valueReturn);
                } else {
                    $this->redirect404();
                }
            }
        } catch (sfError404Exception $ex) {
            $this->getUser()->setFlash('error', $ex->getMessage(), true);
            $this->redirect404();
        }
    }

}
