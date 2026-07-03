<?php

class mpsActions extends sfActions
{

    public function executeError404(sfWebRequest $request) {}

    public function executeIndex(sfWebRequest $request)
    {
        try {
            $transId = $this->getUser()->getAttribute('transId', null);
            if (MpsString::IsNullOrEmptyString($transId)) {
                $charged = 0;
            } else {
                $charged = 1;
            }
            $this->formCheckout = new MpsCheckoutForm(array('charged' => $charged));
        } catch (sfError404Exception $ex) {

            $this->getUser()->setFlash('error', $ex->getMessage(), true);
            $this->redirect404();
        }
    }

    public function executeLanding(sfWebRequest $request)
    {
        try {
            $param_subser = $this->getUser()->getAttribute('subServiceName', null);
            if (!MpsString::IsNullOrEmptyString($param_subser)) {
                $this->partialExists($param_subser, '', 'landing');
            }

            $transId = $this->getUser()->getAttribute('transId', null);
            if (MpsString::IsNullOrEmptyString($transId)) {
                $charged = 0;
            } else {
                $charged = 1;
            }

            $this->formCheckout = new MpsCheckoutForm(array('charged' => $charged));
        } catch (sfError404Exception $ex) {
            $this->getUser()->setFlash('error', $ex->getMessage(), true);
            $this->redirect404();
        }
    }

    public function executeLandingUssd(sfWebRequest $request)
    {

        try {
            $param_subser = $this->getUser()->getAttribute('subServiceName', null);
            if (!MpsString::IsNullOrEmptyString($param_subser)) {
                $this->partialExists($param_subser, '', 'landingUssd');
            }

            $transId = $this->getUser()->getAttribute('transId', null);
            if (MpsString::IsNullOrEmptyString($transId)) {
                $charged = 0;
            } else {
                $charged = 1;
            }

            $this->formCheckout = new MpsCheckoutForm(array('charged' => $charged));
        } catch (sfError404Exception $ex) {
            $this->getUser()->setFlash('error', $ex->getMessage(), true);
            $this->redirect404();
        }
    }

    public function executeLandingSubmit(sfWebRequest $request)
    {
        try {
            $param_ser = $this->getUser()->getAttribute('subServiceName', null);
            if (!MpsString::IsNullOrEmptyString($param_ser)) {
                $this->partialExists($param_ser, 'otp', 'landingSubmit');
            }
            $confirmOtp = $request->getParameter('confirm_otp', '');
            //$confirmOtp = str_replace(' ', '', $confirmOtp);
            $confirmMsisdn = $this->getUser()->getAttribute('confirm_msisdn', '');

            if (MpsString::IsNullOrEmptyString($confirmMsisdn)) {
                $confirmMsisdn = $request->getParameter('confirm_msisdn', '');
            }
            // $otp_processing = $this->getUser()->getAttribute('otp_processing', null);
            $charged = 0;
            if (MpsString::IsNullOrEmptyString($confirmOtp) && !MpsString::IsNullOrEmptyString($confirmMsisdn)) {
                $charged = 1;
                //die ($confirmOtp."<-try 2 den day roi->".$confirmMsisdn);
                //$this->getUser()->setAttribute('confirm_msisdn', $confirmMsisdn);
                $this->formCheckout = new MpsCheckoutForm(array('charged' => $charged, 'confirm_msisdn' => $confirmMsisdn));
                return;
            } else {

                if (MpsString::IsNullOrEmptyString($confirmMsisdn)) {
                    // die("empty confirmMsisdn");
                    $this->getUser()->setAttribute('error_message', 'can not verify your number....');
                    $link = $this->getController()->genUrl('@mps_landing');
                    $link = $link . '/' . strtolower($param_ser);
                    return $this->redirect($link);
                }

                if (MpsString::IsNullOrEmptyString($confirmOtp)) {
                    //die("empty confirmOtp");
                    $this->getUser()->setAttribute('error_message', 'please input pin code');
                    $link = $this->getController()->genUrl('@mps_landing');
                    return $this->redirect($link);
                }
            }
            $this->formCheckout = new MpsCheckoutForm(array('charged' => $charged));
        } catch (sfError404Exception $ex) {
            $this->getUser()->setFlash('error', $ex->getMessage(), true);
            $this->redirect404();
        }
    }

    public function executeLandingSms(sfWebRequest $request)
    {
        try {
            //get flash code
            $confirmMsisdn = $request->getParameter('confirm_msisdn', '');
            $confirmMsisdn = str_replace(' ', '', $confirmMsisdn);
            // die ("den day roi:".$confirmMsisdn);

            $step = $this->getUser()->getAttribute('step', '-2');
            //check token
            $csrfToken = $this->getUser()->getAttribute('csrf_token', null);
            $token = sfContext::getInstance()->getRequest()->getCookie('csrf_token');

            //gan lai token
            $form = new BaseForm();
            $token_tmp = sha1($form->getCSRFToken() . strtotime("now"));
            sfContext::getInstance()->getResponse()->setCookie('csrf_token', $token_tmp, time() + 24 * 3600);

            if ($csrfToken != $token) {
                VTPHelper::writeLog('WAP 404 csrfToken error, csrfToken = ' . $csrfToken . '   token = ' . $token, 'wap' . date('Ymd'));
                $this->redirect404();
            }

            //get ip client
            $clientIp = IwUtil::getClientIp();
            // hungtv45 MpsUtil::getClientIp();
            //get data request
            $transId = $this->getUser()->getAttribute('transId', null);
            $cpRequestId = $this->getUser()->getAttribute('cpRequestId', null);
            $serviceName = $this->getUser()->getAttribute('serviceName', null);
            $serviceCode = $this->getUser()->getAttribute('serviceCode', null);
            $subServiceName = MpsString::utf8convert($this->getUser()->getAttribute('subServiceName', null));
            $providerName = $this->getUser()->getAttribute('providerName', null);
            $categoryName = $this->getUser()->getAttribute('categoryName', null);
            //            $msisdn = $this->getUser()->getAttribute('msisdn', null);
            //            $msisdn = $this->getUser()->getAttribute('msisdn', null);
            $cmd = $this->getUser()->getAttribute('cmd', null);
            $price = $this->getUser()->getAttribute('price', null);
            $charged_confirm = $this->getUser()->getAttribute('charged_confirm', null);
            //            $subsType = $this->getUser()->getAttribute('subsType', null);
            $source = $this->getUser()->getAttribute('source', null);
            $nameItem = MpsString::utf8convert($this->getUser()->getAttribute('nameItem', ''));
            $contents = MpsString::utf8convert($this->getUser()->getAttribute('contents', ''));
            //VTPHelper::writeLog('hungtv45 return price = ' . $price, 'wap' . date('Ymd'));
            //$charge_type = $request->getParameter('charge_type', null);
            $url_return = null;
            $url_return_tmp = $this->getUser()->getAttribute('url_return', null);
            //VTPHelper::writeLog('hungtv45 return url_return_tmp=' . $url_return_tmp, 'wap' . date('Ymd'));

            if (MpsString::IsNullOrEmptyString($transId)) {
                VTPHelper::writeLog('WAP 404 transId null or empty ' . $transId, 'wap' . date('Ymd'));
                $this->getUser()->getAttributeHolder()->clear();
                return $this->redirect404();
            } else {

                $url_return = MpsUtil::doLandingOtp($transId, $clientIp, $cpRequestId, $serviceName, $serviceCode, $subServiceName, $providerName, $price, $cmd, $categoryName, $confirmMsisdn, $source, '0', '');

                $dataParse = null;
                parse_str($url_return, $dataParse);

                if (!MpsString::IsNullOrEmptyString($dataParse['RES']) && $dataParse['RES'] == '100') {
                    $this->getUser()->setAttribute('confirm_msisdn', $confirmMsisdn);
                    $this->getUser()->setAttribute('otp_processing', '1');
                    $link = $this->getController()->genUrl('@mps_landing_otp');
                    $this->redirect($link . '/' . strtolower($subServiceName));
                    return;
                } else {
                    $this->getUser()->setAttribute('error_message', 'can not verify your number..');
                    $link = $this->getController()->genUrl('@mps_landing' . '/' . strtolower($subServiceName));
                    $this->redirect($link);
                    return;
                }
                if (IwString::IsNullOrEmptyString($url_return)) {
                    $this->url_return = $url_return_tmp;
                } else {
                    $this->getUser()->getAttributeHolder()->clear();

                    if (!preg_match("/^http:\/{2}/", $url_return)) {
                        if ($url_return == MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_CHARGING_API) {
                            $link = $this->getController()->genUrl('@mps_checkout');
                            $this->redirect($link);
                        }
                        return $this->renderText($url_return);
                    }

                    $this->redirect($url_return);
                }
            }
        } catch (sfError404Exception $ex) {
            $this->getUser()->setFlash('error', $ex->getMessage(), true);
            $this->redirect404();
        }
    }

    public function executeLandingUssdResult(sfWebRequest $request)
    {

        try {
            $param_subser = $this->getUser()->getAttribute('subServiceName', null);
            if (!MpsString::IsNullOrEmptyString($param_subser)) {
                $this->partialExists($param_subser, '', 'landingUssdResult');
            }

            $transId = $this->getUser()->getAttribute('transId', null);
            if (MpsString::IsNullOrEmptyString($transId)) {
                $charged = 0;
            } else {
                $charged = 1;
            }

            $this->formCheckout = new MpsCheckoutForm(array('charged' => $charged));
        } catch (sfError404Exception $ex) {
            $this->getUser()->setFlash('error', $ex->getMessage(), true);
            $this->redirect404();
        }
    }

    public function executeLandingUssdReturnCP(sfWebRequest $request)
    {
        try {
            // $confirmMsisdn = $this->getUser()->getAttribute('confirm_msisdn', '');
            $url_return = $request->getParameter('url_return', '');
            $encodedUrl = htmlspecialchars($url_return);
            return $this->renderText($encodedUrl);
        } catch (sfError404Exception $ex) {
            $this->getUser()->setFlash('error', $ex->getMessage(), true);
            $this->redirect404();
        }
    }

    public function executeLandingUssdConfirm(sfWebRequest $request)
    {
        try {
            // $confirmMsisdn = $this->getUser()->getAttribute('confirm_msisdn', '');
            $confirmMsisdn = $request->getParameter('confirm_msisdn', '');

            // print_r($confirmMsisdn);
            // die();

            $charged = 0;
            if (MpsString::IsNullOrEmptyString($confirmMsisdn)) {
                $charged = 1;
                $this->getUser()->setAttribute('error_message', 'please input phone number');
                $link = $this->getController()->genUrl('@mps_landing_ussd');
                $this->redirect($link);
                return;
            }
        } catch (sfError404Exception $ex) {
            $this->getUser()->setFlash('error', $ex->getMessage(), true);
            $this->redirect404();
        }
        // print_r('den day');
        // die();
        try {
            $serviceName = $this->getUser()->getAttribute('serviceName', null);

            $step = $this->getUser()->getAttribute('step', '-2');
            //check token
            $csrfToken = $this->getUser()->getAttribute('csrf_token', null);
            $token = sfContext::getInstance()->getRequest()->getCookie('csrf_token');

            //gan lai token
            $form = new BaseForm();
            $token_tmp = sha1($form->getCSRFToken() . strtotime("now"));
            sfContext::getInstance()->getResponse()->setCookie('csrf_token', $token_tmp, time() + 24 * 3600);

            if ($csrfToken != $token) {
                VTPHelper::writeLog('WAP 404 csrfToken error, csrfToken = ' . $csrfToken . '   token = ' . $token, 'wap' . date('Ymd'));
                $this->redirect404();
            }

            //get ip client
            $clientIp = IwUtil::getClientIp();
            // hungtv45 MpsUtil::getClientIp();
            //get data request
            $transId = $this->getUser()->getAttribute('transId', null);
            $cpRequestId = $this->getUser()->getAttribute('cpRequestId', null);

            $serviceCode = $this->getUser()->getAttribute('serviceCode', null);
            $subServiceName = MpsString::utf8convert($this->getUser()->getAttribute('subServiceName', null));
            $providerName = $this->getUser()->getAttribute('providerName', null);
            $categoryName = $this->getUser()->getAttribute('categoryName', null);
            //            $msisdn = $this->getUser()->getAttribute('msisdn', null);
            //            $msisdn = $this->getUser()->getAttribute('msisdn', null);
            $cmd = $this->getUser()->getAttribute('cmd', null);
            $price = $this->getUser()->getAttribute('price', null);
            $charged_confirm = $this->getUser()->getAttribute('charged_confirm', null);
            $source = $this->getUser()->getAttribute('source', null);
            $nameItem = MpsString::utf8convert($this->getUser()->getAttribute('nameItem', ''));
            $contents = MpsString::utf8convert($this->getUser()->getAttribute('contents', ''));

            $url_return = null;
            $url_return_tmp = $this->getUser()->getAttribute('url_return', null);

            if (MpsString::IsNullOrEmptyString($transId)) {
                VTPHelper::writeLog('WAP 404 transId null or empty ' . $transId, 'wap' . date('Ymd'));
                $this->getUser()->getAttributeHolder()->clear();
                return $this->redirect404();
            } else {

                // print_r('call api');
                // die();

                //submit
                $url_return = MpsUtil::doLandingUssdConfirm($transId, $clientIp, $cpRequestId, $serviceName, $serviceCode, $subServiceName, $providerName, $price, $cmd, $categoryName, $confirmMsisdn, $source);

                // print_r($url_return);
                // die();

                $dataParse = null;
                $url_return = str_replace('+', '%2B', $url_return);
                parse_str($url_return, $dataParse);
                // print_r($dataParse['RES']);

                // print_r($dataParse);
                // print_r($dataParse['RES']);
                // die();

                $urlReturnCP = 'DATA=' . $dataParse['DATA'] . '&SIG=' . $dataParse['SIG'];

                $this->getUser()->setAttribute('url_return', $urlReturnCP);
                if (!MpsString::IsNullOrEmptyString($dataParse['RES']) && ($dataParse['RES'] == '0')) {
                    // print_r('den day');
                    // die();
                    // $this->getUser()->setAttribute('error_message', 'Se acabó el tiempo o código OTP incorrecto');
                    $this->getUser()->setAttribute('noti_title', 'Congratulation!');
                    $this->getUser()->setAttribute('noti_des', 'You are now an official VIP MEMBER!');
                    $this->getUser()->setAttribute('noti_detail', 'Enjoy exclusive perks waiting for you! Return to MIBITEL, access FISH HUNTER, and dive into an exciting fish-hunting adventure today!');

                    // print_r('den day' . $this->getUser()->getAttribute('noti_title', null));
                    // die();

                    $link = $this->getController()->genUrl('@mps_landing_ussd_result');
                    $link = $link . '/' . strtolower($dataParse['subServiceName']);
                    $this->redirect($link);
                    return;
                } else if (!MpsString::IsNullOrEmptyString($dataParse['RES']) && ($dataParse['RES'] == '401')) {
                    $this->getUser()->setAttribute('noti_title', 'Notification!');
                    $this->getUser()->setAttribute('noti_des', 'VIP Registration Unsuccessful!');
                    $this->getUser()->setAttribute('noti_detail', "You don't have enough balance to complete the VIP registration. Please add funds and try again!");

                    $link = $this->getController()->genUrl('@mps_landing_ussd_result');
                    $link = $link . '/' . strtolower($dataParse['subServiceName']);
                    $this->redirect($link);
                    return;
                } else {
                    $this->getUser()->setAttribute('noti_title', 'Notification!');
                    $this->getUser()->setAttribute('noti_des', 'VIP Registration Unsuccessful!');
                    $this->getUser()->setAttribute('noti_detail', "Something went wrong with your VIP registration. Please try again later. In the mean-time, enjoy Fish Hunter on Mibitel!");

                    $link = $this->getController()->genUrl('@mps_landing_ussd_result');
                    $link = $link . '/' . strtolower($dataParse['subServiceName']);
                    $this->redirect($link);
                    return;
                }
            }
        } catch (sfError404Exception $ex) {
            $this->getUser()->setFlash('error', $ex->getMessage(), true);
            $this->redirect404();
        }
    }



    public function executeLandingOtpSubmit(sfWebRequest $request)
    {
        try {
            $confirmOtp = $request->getParameter('confirm_otp', '');
            $confirmMsisdn = $this->getUser()->getAttribute('confirm_msisdn', '');

            $charged = 0;
            if (MpsString::IsNullOrEmptyString($confirmOtp) || MpsString::IsNullOrEmptyString($confirmMsisdn)) {
                $charged = 1;
                $this->getUser()->setAttribute('error_message', 'please input pin code');
                $link = $this->getController()->genUrl('@mps_landing');
                $this->redirect($link);
                return;
            }
        } catch (sfError404Exception $ex) {
            $this->getUser()->setFlash('error', $ex->getMessage(), true);
            $this->redirect404();
        }

        try {
            $serviceName = $this->getUser()->getAttribute('serviceName', null);

            $step = $this->getUser()->getAttribute('step', '-2');
            //check token
            $csrfToken = $this->getUser()->getAttribute('csrf_token', null);
            $token = sfContext::getInstance()->getRequest()->getCookie('csrf_token');

            //gan lai token
            $form = new BaseForm();
            $token_tmp = sha1($form->getCSRFToken() . strtotime("now"));
            sfContext::getInstance()->getResponse()->setCookie('csrf_token', $token_tmp, time() + 24 * 3600);

            if ($csrfToken != $token) {
                VTPHelper::writeLog('WAP 404 csrfToken error, csrfToken = ' . $csrfToken . '   token = ' . $token, 'wap' . date('Ymd'));
                $this->redirect404();
            }

            //get ip client
            $clientIp = IwUtil::getClientIp();
            // hungtv45 MpsUtil::getClientIp();
            //get data request
            $transId = $this->getUser()->getAttribute('transId', null);
            $cpRequestId = $this->getUser()->getAttribute('cpRequestId', null);

            $serviceCode = $this->getUser()->getAttribute('serviceCode', null);
            $subServiceName = MpsString::utf8convert($this->getUser()->getAttribute('subServiceName', null));
            $providerName = $this->getUser()->getAttribute('providerName', null);
            $categoryName = $this->getUser()->getAttribute('categoryName', null);
            //            $msisdn = $this->getUser()->getAttribute('msisdn', null);
            //            $msisdn = $this->getUser()->getAttribute('msisdn', null);
            $cmd = $this->getUser()->getAttribute('cmd', null);
            $price = $this->getUser()->getAttribute('price', null);
            $charged_confirm = $this->getUser()->getAttribute('charged_confirm', null);
            $source = $this->getUser()->getAttribute('source', null);
            $nameItem = MpsString::utf8convert($this->getUser()->getAttribute('nameItem', ''));
            $contents = MpsString::utf8convert($this->getUser()->getAttribute('contents', ''));

            $url_return = null;
            $url_return_tmp = $this->getUser()->getAttribute('url_return', null);

            if (MpsString::IsNullOrEmptyString($transId)) {
                VTPHelper::writeLog('WAP 404 transId null or empty ' . $transId, 'wap' . date('Ymd'));
                $this->getUser()->getAttributeHolder()->clear();
                return $this->redirect404();
            } else {
                //submit
                $url_return = MpsUtil::doLandingOtp($transId, $clientIp, $cpRequestId, $serviceName, $serviceCode, $subServiceName, $providerName, $price, $cmd, $categoryName, $confirmMsisdn, $source, '1', $confirmOtp);

                $dataParse = null;
                parse_str($url_return, $dataParse);
                if (!MpsString::IsNullOrEmptyString($dataParse['RES']) && ($dataParse['RES'] == '415' || $dataParse['RES'] == '416')) {
                    $this->getUser()->setAttribute('error_message', 'Se acabó el tiempo o código OTP incorrecto');
                    $link = $this->getController()->genUrl('@mps_landing');
                    $this->redirect($link);
                    return;
                }

                if (IwString::IsNullOrEmptyString($url_return)) {
                    $this->url_return = $url_return_tmp;
                } else {
                    $this->getUser()->getAttributeHolder()->clear();
                    if (preg_match("/^http:\/{2}/", $url_return) || preg_match("/^https:\/{2}/", $url_return)) {
                        $this->redirect($url_return);
                    } else {
                        if ($url_return == MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_CHARGING_API) {
                            $link = $this->getController()->genUrl('@mps_checkout');
                            $this->redirect($link);
                        }
                        return $this->renderText($url_return);
                    }
                }
            }
        } catch (sfError404Exception $ex) {
            $this->getUser()->setFlash('error', $ex->getMessage(), true);
            $this->redirect404();
        }
    }

    #end landing
    #
    // landing_VAAA
    public function executeLandingVaaa(sfWebRequest $request)
    {
        try {
            $param_subser = $this->getUser()->getAttribute('subServiceName', null);
            if (!MpsString::IsNullOrEmptyString($param_subser)) {
                $this->partialExists($param_subser, 'vaaa', 'landingVaaa');
            }
            $transId = $this->getUser()->getAttribute('transId', null);
            if (MpsString::IsNullOrEmptyString($transId)) {
                $charged = 0;
            } else {
                $charged = 1;
            }

            $this->formCheckout = new MpsCheckoutForm(array('charged' => $charged));
        } catch (sfError404Exception $ex) {
            $this->getUser()->setFlash('error', $ex->getMessage(), true);
            $this->redirect404();
        }
    }

    public function executeLandingVaaaConfirm(sfWebRequest $request)
    {
        try {
            //check token
            $csrfToken = $this->getUser()->getAttribute('csrf_token', null);
            $token = sfContext::getInstance()->getRequest()->getCookie('csrf_token');

            //gan lai token
            $form = new BaseForm();
            $token_tmp = sha1($form->getCSRFToken() . strtotime("now"));
            sfContext::getInstance()->getResponse()->setCookie('csrf_token', $token_tmp, time() + 24 * 3600);

            if ($csrfToken != $token) {
                VTPHelper::writeLog('WAP 404 csrfToken error, csrfToken = ' . $csrfToken . '   token = ' . $token, 'wap' . date('Ymd'));
                $this->redirect404();
            }

            $clientIp = IwUtil::getClientIp();
            $transId = $this->getUser()->getAttribute('transId', null);
            $cpRequestId = $this->getUser()->getAttribute('cpRequestId', null);
            $serviceName = $this->getUser()->getAttribute('serviceName', null);
            $serviceCode = $this->getUser()->getAttribute('serviceCode', null);
            $subServiceName = MpsString::utf8convert($this->getUser()->getAttribute('subServiceName', null));
            $providerName = $this->getUser()->getAttribute('providerName', null);
            $categoryName = $this->getUser()->getAttribute('categoryName', null);
            $cmd = $this->getUser()->getAttribute('cmd', null);
            $price = $this->getUser()->getAttribute('price', null);
            $charged_confirm = $this->getUser()->getAttribute('charged_confirm', null);
            $source = $this->getUser()->getAttribute('source', null);
            $nameItem = MpsString::utf8convert($this->getUser()->getAttribute('nameItem', ''));
            $contents = MpsString::utf8convert($this->getUser()->getAttribute('contents', ''));
            $url_return = null;
            $url_return_tmp = $this->getUser()->getAttribute('url_return', null);

            if (MpsString::IsNullOrEmptyString($transId)) {
                VTPHelper::writeLog('WAP 404 transId null or empty ' . $transId, 'wap' . date('Ymd'));
                $this->getUser()->getAttributeHolder()->clear();
                return $this->redirect404();
            } else {
                $link = $this->getController()->genUrl('@mps_landing_vaaa_accept');
                $this->redirect($link . '/' . strtolower($subServiceName));
            }
        } catch (sfError404Exception $ex) {
            $this->getUser()->setFlash('error', $ex->getMessage(), true);
            $this->redirect404();
        }
    }

    public function executeLandingVaaaSubmit(sfWebRequest $request)
    {
        try {
            $param_ser = $this->getUser()->getAttribute('subServiceName', null);
            if (!MpsString::IsNullOrEmptyString($param_ser)) {
                $this->partialExists($param_ser, 'v_accept', 'landingVaaaSubmit');
            }
            $transId = $this->getUser()->getAttribute('transId', null);
            if (MpsString::IsNullOrEmptyString($transId)) {
                $charged = 0;
            } else {
                $charged = 1;
            }

            $this->formCheckout = new MpsCheckoutForm(array('charged' => $charged));
        } catch (sfError404Exception $ex) {
            $this->getUser()->setFlash('error', $ex->getMessage(), true);
            $this->redirect404();
        }
    }

    public function executeLandingVaaaAccept(sfWebRequest $request)
    {
        try {
            $serviceName = $this->getUser()->getAttribute('serviceName', null);
            $step = $this->getUser()->getAttribute('step', '-2');
            //check token
            $csrfToken = $this->getUser()->getAttribute('csrf_token', null);
            $token = sfContext::getInstance()->getRequest()->getCookie('csrf_token');

            //gan lai token
            $form = new BaseForm();
            $token_tmp = sha1($form->getCSRFToken() . strtotime("now"));
            sfContext::getInstance()->getResponse()->setCookie('csrf_token', $token_tmp, time() + 24 * 3600);

            if ($csrfToken != $token) {
                VTPHelper::writeLog('WAP 404 csrfToken error, csrfToken = ' . $csrfToken . '   token = ' . $token, 'wap' . date('Ymd'));
                $this->redirect404();
            }

            //get ip client
            $clientIp = IwUtil::getClientIp();
            // hungtv45 MpsUtil::getClientIp();
            //get data request
            $transId = $this->getUser()->getAttribute('transId', null);
            $cpRequestId = $this->getUser()->getAttribute('cpRequestId', null);
            $serviceCode = $this->getUser()->getAttribute('serviceCode', null);
            $subServiceName = MpsString::utf8convert($this->getUser()->getAttribute('subServiceName', null));
            $providerName = $this->getUser()->getAttribute('providerName', null);
            $categoryName = $this->getUser()->getAttribute('categoryName', null);
            $cmd = $this->getUser()->getAttribute('cmd', null);
            $msisdn = $this->getUser()->getAttribute('msisdn', null);

            $price = $this->getUser()->getAttribute('price', null);
            $charged_confirm = $this->getUser()->getAttribute('charged_confirm', null);
            $source = $this->getUser()->getAttribute('source', null);
            $nameItem = MpsString::utf8convert($this->getUser()->getAttribute('nameItem', ''));
            $contents = MpsString::utf8convert($this->getUser()->getAttribute('contents', ''));
            $url_return = null;
            $url_return_tmp = $this->getUser()->getAttribute('url_return', null);

            if (MpsString::IsNullOrEmptyString($transId)) {
                VTPHelper::writeLog('WAP 404 transId null or empty ' . $transId, 'wap' . date('Ymd'));
                $this->getUser()->getAttributeHolder()->clear();
                return $this->redirect404();
            } else {
                //submit
                $url_return = MpsUtil::doLandingVaaa($transId, $clientIp, $cpRequestId, $serviceName, $serviceCode, $subServiceName, $providerName, $price, $cmd, $categoryName, $msisdn, $source);

                $dataParse = null;
                parse_str($url_return, $dataParse);
                if (IwString::IsNullOrEmptyString($url_return)) {
                    $this->url_return = $url_return_tmp;
                } else {
                    $this->getUser()->getAttributeHolder()->clear();
                    if (preg_match("/^http:\/{2}/", $url_return) || preg_match("/^https:\/{2}/", $url_return)) {
                        $this->redirect($url_return);
                    } else {
                        if ($url_return == MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_CHARGING_API) {
                            $link = $this->getController()->genUrl('@mps_checkout');
                            $this->redirect($link);
                        }
                        return $this->renderText($url_return);
                    }
                }
            }
        } catch (sfError404Exception $ex) {
            $this->getUser()->setFlash('error', $ex->getMessage(), true);
            $this->redirect404();
        }
    }

    // end lading vaaa

    public function executeConfirm(sfWebRequest $request)
    {

        try {
            $transId = $this->getUser()->getAttribute('transId', null);
            if (MpsString::IsNullOrEmptyString($transId)) {
                $charged = 0;
            } else {
                $charged = 1;
            }
            $url = new MpsCheckoutForm(array('charged' => $charged));
            $this->formCheckout = $url;
        } catch (sfError404Exception $ex) {
            $this->getUser()->setFlash('error', $ex->getMessage(), true);
            $this->redirect404();
        }
    }

    public function executeValidate(sfWebRequest $request)
    {
        try {
            // echo "Debugging Data: ";
            // print_r($request);
            $dataParse = null;
            $data = $request->getParameter('DATA', null);
            $signature = $request->getParameter('SIG', null);
            $cpCode = $request->getParameter('PRO', null);
            $subServiceName = $request->getParameter('SUB', null);
            $cmd = $request->getParameter('CMD', null);
            $service = $request->getParameter('SER', null);
            //get param TEMPLATE
            $templateID = $request->getParameter('TEMPLATE', null);
            $cpReq = $request->getParameter('REQ', '');
            $dataReturn = $request->getParameter('DATA_RETURN', null);
            $token = $request->getParameter('TOKEN', null);

            // Khởi tạo cache Redis
            $cache = new sfRedisCache();
            $cache->initialize();

            // Kiểm tra logic token và dataReturn
            $hasTokenParam = !IwString::IsNullOrEmptyString($token);
            $hasDataReturnParam = !IwString::IsNullOrEmptyString($dataReturn);

            if ($hasTokenParam && $hasDataReturnParam) {
                VTPHelper::writeLog("Check token: TOKEN = $token", 'auto-login' . date('Ymd'));

                $hasToken = $cache->get($token);
                if (!$hasToken) {
                    VTPHelper::writeLog("Token not found or expired: $token", 'auto-login' . date('Ymd'));
                    $this->redirect404(); // Token không hợp lệ
                    // $dataReturn = null;
                }
                $cache->remove($token); // Xoá token sau khi dùng
            } elseif ($hasTokenParam || $hasDataReturnParam) {
                VTPHelper::writeLog("Invalid token/dataReturn combination: tokenParam=" . ($hasTokenParam ? '1' : '0') . ", dataReturnParam=" . ($hasDataReturnParam ? '1' : '0'), 'auto-login' . date('Ymd'));
                // Chỉ có 1 trong 2 thì không hợp lệ
                $this->redirect404();
                // $dataReturn = null ;
            }

            if (
                IwString::IsNullOrEmptyString($data) ||
                IwString::IsNullOrEmptyString($signature) ||
                IwString::IsNullOrEmptyString($cpCode) ||
                IwString::IsNullOrEmptyString($cmd) ||
                IwString::IsNullOrEmptyString($service)
            ) {
                $this->redirect404();
            } else {
                //hungtv45 fix code cac dich vu cua nha cung cap
                // $clientIp = IwUtil::getClientIp();
                if (IwString::IsNullOrEmptyString($dataReturn)) {
                    $redirectUrl = "http://mpshttps.bitel.com.pe:9183/MPS/autoLogin.html";
                    $params = http_build_query(array(
                        'DATA' => $data,
                        'SIG' => $signature,
                        'PRO' => $cpCode,
                        'SUB' => $subServiceName,
                        'CMD' => $cmd,
                        'SER' => $service,
                        'TEMPLATE' => $templateID,
                        'REQ' => $cpReq
                    ));

                    $this->redirect($redirectUrl . '?' . $params);
                }
                // $dataReturn = MpsUtil::doValidate($data, $signature, $cmd, $cpCode, $service, $subServiceName, $clientIp, $cpReq);
                $dataReturn = $this->decrypt($dataReturn);

                if (preg_match("/^http:\/{2}/", $dataReturn)) {
                    $this->redirect($dataReturn);
                }
                // die("chargeType: " + $chargeType);
                $linkReferer = MpsUtil::get_http_referer();

                //                die("linkReferer=");
                //check request tu gate ngam
                //                if (!(substr_count($linkReferer, "http://") == 1)
                //                        && (($service == 'IWEB')||
                //                            ($service != 'metclip' 
                //                                &&  $service != 'FSECURE'))
                //                                &&  $cmd == 'REGISTER') {
                //                    $this->redirect404();
                //                }
                parse_str($dataReturn, $dataParse);
                $this->getUser()->getAttributeHolder()->clear();

                // print_r($dataParse);
                // // var_dump($dataReturn);
                // die("dataParse: " + $dataParse);

                if (!MpsString::IsNullOrEmptyString($dataParse['transId'])) {
                    $this->getUser()->setAttribute('transId', $dataParse['transId']);
                    if (!MpsString::IsNullOrEmptyString($dataParse['nameItem'])) {
                        $this->getUser()->setAttribute('nameItem', $dataParse['nameItem']);
                    } else if (!MpsString::IsNullOrEmptyString($dataParse['subService'])) {
                        $this->getUser()->setAttribute('item', $dataParse['subService']);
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
                    if (!MpsString::IsNullOrEmptyString($dataParse['cpRequestId'])) {
                        $this->getUser()->setAttribute('cpRequestId', $dataParse['cpRequestId']);
                    }
                    if (!MpsString::IsNullOrEmptyString($dataParse['isPromo'])) {
                        $this->getUser()->setAttribute('isPromo', $dataParse['isPromo']);
                    }

                    if (!MpsString::IsNullOrEmptyString($dataParse['charged'])) {
                        $this->getUser()->setAttribute('charged_confirm', $dataParse['charged']);
                    }

                    if (!MpsString::IsNullOrEmptyString($templateID)) {
                        $this->getUser()->setAttribute('templateID', $templateID);
                    }

                    if (!MpsString::IsNullOrEmptyString($dataParse['captcha'])) {
                        $this->getUser()->setAttribute('captcha', $dataParse['captcha']);
                    }

                    $this->getUser()->setAttribute('cmd', $cmd);
                    $this->getUser()->setAttribute('step', '-2');
                    $this->getUser()->setAttribute('providerName', $dataParse['providerName']);
                    //                     
                    //                    die("===========>>>>>>".$dataParse['serviceName']);
                    //                    if(
                    //                            $dataParse['serviceName'] != 'metclip' 
                    //                            && $dataParse['serviceName'] != 'Roza_DomNengHora' 
                    //                            && $dataParse['serviceName'] != 'HAI360'
                    //                            && $dataParse['serviceName'] != 'MIZU' && $dataParse['serviceName'] != 'CLIPBOX' 
                    //                            && $dataParse['serviceName'] != 'MSPORT' && $dataParse['serviceName'] != '12CONGIAP' 
                    //                            && $dataParse['serviceName'] != 'LANGMAUVIET' && $dataParse['serviceName'] != 'NGOISAOAMNHAC' 
                    //                            && $dataParse['serviceName'] != 'DICHVUTTKM' && $dataParse['serviceName'] != 'DICHVUHAI' 
                    //                            && $dataParse['serviceName'] != 'O_CHU_VANG' && $dataParse['serviceName'] != 'VSHOWBIZ' 
                    //                            && $dataParse['serviceName'] != 'EDOCTOR'
                    //                            ){
                    //                        $link = $this->getController()->genUrl('@mps_confirm');
                    //                        die($link);
                    //                    }else{
                    //                       $link = $this->getController()->genUrl('@mps_checkout');
                    //                   }
                    //                    return $this->renderPartial('validate');
                    //yeu cau tu VTC ngay 9/3/2016
                    // $chargeType  = $dataParse['charged'];
                    // die("chargeType: ". $dataParse['charged']);

                    // echo "Debugging Data: ";
                    // print_r($dataParse['charged']);

                    // print_r($dataParse['charged']);
                    // die();

                    if ($dataParse['charged'] == '2') {
                        //ussd check out
                        $link = $this->getController()->genUrl('@mps_confirm');
                    } else if ($dataParse['charged'] == '4') {
                        //landing page
                        // die("captcha: ".$dataParse['captcha']);
                        //$link = $this->getController()->genUrl('@mps_checkout');
                        //$this->getUser()->setAttribute('transId', $dataParse['transId']);

                        $link = $this->getController()->genUrl('@mps_landing');
                        $link = $link . '/' . strtolower($dataParse['subServiceName']);
                        // $link = '/MPS/landing';
                        //  die("chargeType: ".$link);
                    } else if ($dataParse['charged'] == '5' || $dataParse['charged'] == '7') {
                        if (!MpsString::IsNullOrEmptyString($dataParse['captcha']) || $dataParse['captcha'] == '1') {
                            $this->getUser()->setAttribute('captcha', $dataParse['captcha']);
                        }
                        //landing page VAAA or landing page VAAA recaptcha
                        $link = $this->getController()->genUrl('@mps_landing_vaaa');
                        $link = $link . '/' . strtolower($dataParse['subServiceName']);
                    } else if ($dataParse['charged'] == '6') {
                        //landing page VAAA
                        $link = $this->getController()->genUrl('@mps_landing_vaaa');
                        $link = $link . '/' . strtolower($dataParse['subServiceName']);
                    } else if ($dataParse['charged'] == '12') {
                        //landing page VAAA
                        $link = $this->getController()->genUrl('@mps_landing_ussd');
                        $link = $link . '/' . strtolower($dataParse['subServiceName']);
                    } else if ($dataParse['charged'] == '13') {
                        //landing page USSD
                        // print_r('vao day');
                        // die();
                        $link = $this->getController()->genUrl('@mps_landing_ussd');
                        $link = $link . '/' . strtolower($dataParse['subServiceName']);
                    } else {
                        //wap confirm
                        $link = $this->getController()->genUrl('@mps_checkout');
                    }
                } else {
                    //charge truc tiep
                    $link = $dataReturn;
                    if (
                        !preg_match("/^http:\/{2}/", $link) &&
                        !MpsString::IsNullOrEmptyString($dataParse['SIG'])
                    ) {
                        return $this->renderText($link);
                    }
                }

                $this->redirect($link);
            }
        } catch (sfError404Exception $ex) {
            $this->getUser()->setFlash('error', $ex->getMessage(), true);
            $this->redirect404();
        }
    }

    public function executePay(sfWebRequest $request)
    {
        try {
            //get flash code
            //            die ("den day roi 6666");
            $otpCode = $request->getParameter('number', null);
            $step = $this->getUser()->getAttribute('step', '-2');
            //check token
            $csrfToken = $this->getUser()->getAttribute('csrf_token', null);
            $token = sfContext::getInstance()->getRequest()->getCookie('csrf_token');

            //gan lai token
            $form = new BaseForm();
            $token_tmp = sha1($form->getCSRFToken() . strtotime("now"));
            sfContext::getInstance()->getResponse()->setCookie('csrf_token', $token_tmp, time() + 24 * 3600);

            if ($csrfToken != $token) {
                VTPHelper::writeLog('WAP 404 csrfToken error, csrfToken = ' . $csrfToken . '   token = ' . $token, 'wap' . date('Ymd'));
                $this->redirect404();
            }

            //get ip client
            $clientIp = IwUtil::getClientIp();
            // hungtv45 MpsUtil::getClientIp();
            //get data request
            $transId = $this->getUser()->getAttribute('transId', null);
            $cpRequestId = $this->getUser()->getAttribute('cpRequestId', null);
            $serviceName = $this->getUser()->getAttribute('serviceName', null);
            $serviceCode = $this->getUser()->getAttribute('serviceCode', null);
            $subServiceName = MpsString::utf8convert($this->getUser()->getAttribute('subServiceName', null));
            $providerName = $this->getUser()->getAttribute('providerName', null);
            $categoryName = $this->getUser()->getAttribute('categoryName', null);
            $msisdn = $this->getUser()->getAttribute('msisdn', null);
            $cmd = $this->getUser()->getAttribute('cmd', null);
            $price = $this->getUser()->getAttribute('price', null);
            $charged_confirm = $this->getUser()->getAttribute('charged_confirm', null);
            //            $subsType = $this->getUser()->getAttribute('subsType', null);
            $source = $this->getUser()->getAttribute('source', null);
            $nameItem = MpsString::utf8convert($this->getUser()->getAttribute('nameItem', ''));
            $contents = MpsString::utf8convert($this->getUser()->getAttribute('contents', ''));
            //hungtv45 ghi lai log 
            //VTPHelper::writeLog('hungtv45 return transId = ' . $transId, 'wap' . date('Ymd'));
            //VTPHelper::writeLog('hungtv45 return cpRequestId = ' . $cpRequestId, 'wap' . date('Ymd'));
            //VTPHelper::writeLog('hungtv45 return serviceName = ' . $serviceName, 'wap' . date('Ymd'));
            //VTPHelper::writeLog('hungtv45 return subServiceName = ' . $subServiceName, 'wap' . date('Ymd'));
            //VTPHelper::writeLog('hungtv45 return providerName = ' . $providerName, 'wap' . date('Ymd'));
            //VTPHelper::writeLog('hungtv45 return categoryName = ' . $categoryName, 'wap' . date('Ymd'));
            //VTPHelper::writeLog('hungtv45 return msisdn = ' . $msisdn, 'wap' . date('Ymd'));
            //VTPHelper::writeLog('hungtv45 return cmd = ' . $cmd, 'wap' . date('Ymd'));
            //VTPHelper::writeLog('hungtv45 return price = ' . $price, 'wap' . date('Ymd'));
            //$charge_type = $request->getParameter('charge_type', null);
            $url_return = null;
            $url_return_tmp = $this->getUser()->getAttribute('url_return', null);
            //VTPHelper::writeLog('hungtv45 return url_return_tmp=' . $url_return_tmp, 'wap' . date('Ymd'));

            if (MpsString::IsNullOrEmptyString($transId)) {
                VTPHelper::writeLog('WAP 404 transId null or empty ' . $transId, 'wap' . date('Ymd'));
                $this->getUser()->getAttributeHolder()->clear();
                return $this->redirect404();
            } else {

                //hungtv45 fix de mac dinh khong yeu cau confirm = ussd khi dung 3G theo yeu cau cua VTC ngay 1 3 2016
                //                $url_return = MpsUtil::doCharge($transId, $clientIp, $cpRequestId, $serviceName, $serviceCode, 
                //                $subServiceName, $providerName, $price, $cmd, 
                //                $categoryName, $msisdn, $source, $nameItem, $contents, $otpCode);

                if ($charged_confirm != null && $charged_confirm == '2') {
                    //                         die("den day roi charged_confirm");
                    $url_return = MpsUtil::doConfirm($transId, $clientIp, $cpRequestId, $serviceName, $serviceCode, $subServiceName, $providerName, $price, $cmd, $categoryName, $msisdn, $source, $nameItem);
                } else {
                    //                        die("den day roi doCharge");
                    $url_return = MpsUtil::doCharge($transId, $clientIp, $cpRequestId, $serviceName, $serviceCode, $subServiceName, $providerName, $price, $cmd, $categoryName, $msisdn, $source, $nameItem, $contents, $otpCode);
                }

                if (IwString::IsNullOrEmptyString($url_return)) {
                    $this->url_return = $url_return_tmp;
                } else {
                    //                    die($url_return);
                    $this->getUser()->getAttributeHolder()->clear();

                    if (!preg_match("/^http:\/{2}/", $url_return)) {
                        if ($url_return == MpsErrorCode::ERR_EXCEPTION_WHEN_CALL_CHARGING_API) {
                            $link = $this->getController()->genUrl('@mps_checkout');
                            $this->redirect($link);
                        }
                        return $this->renderText($url_return);
                    }

                    $this->redirect($url_return);
                }
            }
        } catch (sfError404Exception $ex) {
            $this->getUser()->setFlash('error', $ex->getMessage(), true);
            $this->redirect404();
        }
    }

    public function executeMobile(sfWebRequest $request)
    {
        try {
            $clientIp = IwUtil::getClientIp();
            $data = $request->getParameter('DATA', null);
            $signature = $request->getParameter('SIG', null);
            $cpCode = $request->getParameter('PRO', null);
            $service = $request->getParameter('SER', null);
            $subServiceName = $request->getParameter('SUB', null);
            $cmd = $request->getParameter('CMD', null);
            if (
                IwString::IsNullOrEmptyString($data) ||
                IwString::IsNullOrEmptyString($signature) ||
                IwString::IsNullOrEmptyString($cpCode) ||
                IwString::IsNullOrEmptyString($service)
            ) {
                $this->redirect404();
            } else { //                
                $dataReturn = MpsUtil::getMobile($data, $signature, $cmd, $cpCode, $service, $subServiceName, $clientIp);
                $link = $dataReturn;
                if (!preg_match("/^http:\/{2}/", $link)) {
                    return $this->renderText($link);
                }
                $this->redirect($link);
            }
        } catch (sfError404Exception $ex) {
            $this->getUser()->setFlash('error', $ex->getMessage(), true);
            $this->redirect404();
        }
    }

    public function executeCancel(sfWebRequest $request)
    {
        try {
            return $this->renderPartial('cancel');
        } catch (sfError404Exception $ex) {
            $this->getUser()->setFlash('error', $ex->getMessage(), true);
            $this->redirect404();
        }
    }

    //
    public function isMobile()
    {
        return preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"]);
    }

    public function partialExists($templateName, $prefix, $defaultTeamplate)
    {
        //        $this->setTemplate($defaultTeamplate);

        $templName = strtolower($templateName);
        $prefix2 = '';
        $file_mobile = '';
        $file_desktop = '';
        $tempId = $this->getUser()->getAttribute('templateID', null);
        if ($this->isMobile()) {
            $prefix2 = 'mobile';
            // die("den day roi= Mobile");
            if (!MpsString::IsNullOrEmptyString($tempId)) {
                $temp = 'extend/' . $templName . '/' . $tempId . '/' . $prefix . $prefix2;
            } else {
                $temp = 'extend/' . $templName . '/' . $prefix . $prefix2;
            }

            $file_mobile = '../apps/wap/modules/mps/templates/' . $temp . 'Success.php';
            if (file_exists($file_mobile)) {
                $this->setTemplate($temp);
                return;
            }
        }

        $prefix2 = 'desktop';
        // check exist SESSION ['template ID'] -> set new $temp
        if (!MpsString::IsNullOrEmptyString($tempId)) {
            $temp = 'extend/' . $templName . '/' . $tempId . '/' . $prefix . $prefix2;
        } else {
            $temp = 'extend/' . $templName . '/' . $prefix . $prefix2;
        }

        $file_desktop = '../apps/wap/modules/mps/templates/' . $temp . 'Success.php';

        // $temp = 'extend/' . $templName . '/'. $prefix . $prefix2;
        $file_pointer = '../apps/wap/modules/mps/templates/' . $temp . 'Success.php';
        if (file_exists($file_desktop)) {
            $this->setTemplate($temp);
        } else {

            $this->setTemplate($defaultTeamplate);
        }
    }

    public function executeAutoLogin(sfWebRequest $request)
    {
        try {

  	   $allParams = $request->getParameterHolder()->getAll();

            // Lấy toàn bộ headers (nếu server hỗ trợ)
           if (function_exists('apache_request_headers')) {
                $headers = apache_request_headers();
            } else {
                // Fallback nếu không có apache_request_headers
                $headers = array();
                foreach ($_SERVER as $key => $value) {
                    if (strpos($key, 'HTTP_') === 0) {
                        $headers[$key] = $value;
                    }
               }
            }

            // Lấy raw body (dành cho POST/PUT JSON...)
           $rawBody = file_get_contents('php://input');

            // Ghi log toàn bộ thông tin request
            $logText  = "=== Request Log ===\n";
          $logText .= "Params:\n" . print_r($allParams, true);
            $logText .= "Headers:\n" . print_r($headers, true);
           $logText .= "Raw Body:\n" . $rawBody;

            // Ghi log bằng helper có sẵn
            VTPHelper::writeLog('binhvt ' . $logText, 'auto-login' . date('Ymd'));

            $data = $request->getParameter('DATA', null);
            $signature = $request->getParameter('SIG', null);
            $cpCode = $request->getParameter('PRO', null);
            $subServiceName = $request->getParameter('SUB', null);
            $cmd = $request->getParameter('CMD', null);
            $service = $request->getParameter('SER', null);
            //get param TEMPLATE
            $templateID = $request->getParameter('TEMPLATE', null);
            $cpReq = $request->getParameter('REQ', '');

            // $headers = function_exists('apache_request_headers') ? apache_request_headers() : array();
            // if (empty($headers)) {
            //     foreach ($_SERVER as $key => $value) {
            //         if (strpos($key, 'HTTP_') === 0) {
            //             $headers[$key] = $value;
            //         }
            //     }
            // }
            // Chuẩn hóa key về chữ hoa (nếu dùng apache_request_headers thì key thường là CamelCase)
            // $headers = array_change_key_case($headers, CASE_UPPER);
            $mobile = isset($_SERVER['HTTP_HTTP_MSISDN']) ? $_SERVER['HTTP_HTTP_MSISDN'] : null;
            $ipClient = isset($_SERVER['HTTP_HTTP_USRADDR']) ? $_SERVER['HTTP_HTTP_USRADDR'] : null;
            //    $chargeType  = $dataParse['charged'];
            //    die("chargeType: " + $dataParse['charged']);
            // fake test
            //$mobile = '931310786';
            VTPHelper::writeLog("detect mobile {$mobile}, ip {$ipClient}", 'auto-login' . date('Ymd'));
            if (
                IwString::IsNullOrEmptyString($data) ||
                IwString::IsNullOrEmptyString($signature) ||
                IwString::IsNullOrEmptyString($cpCode) ||
                IwString::IsNullOrEmptyString($cmd) ||
                IwString::IsNullOrEmptyString($service)
            ){
                $this->redirect404();
            } else {
                //hungtv45 fix code cac dich vu cua nha cung cap
                $clientIp = IwUtil::getClientIp();
                $start = microtime(true);
                $dataReturn = MpsUtil::doValidate($data, $signature, $cmd, $cpCode, $service, $subServiceName, $clientIp, $cpReq, $mobile);
                $end = microtime(true);
                $duration = $end - $start;
                VTPHelper::writeLog('detect ip ' . $clientIp, 'auto-login' . date('Ymd'));

                VTPHelper::writeLog('call api doValidate ' . $duration, 'auto-login' . date('Ymd'));

                if (!IwString::IsNullOrEmptyString($mobile)) {
                    parse_str($dataReturn, $parsed); // Chuyển chuỗi về mảng
                    $parsed['msisdn'] = $mobile; // Gán hoặc cập nhật giá trị msisdn
                    // $parsed['charged'] = '5';
                    $dataReturn = http_build_query($parsed); // Chuyển lại thành chuỗi truy vấn
                }
                VTPHelper::writeLog('dataReturn ' . $dataReturn, 'auto-login' . date('Ymd'));
                $encryptedDataReturn = $this->encrypt($dataReturn);


                // cần trả về thêm trường token + exprire time ở đây
                // $mobile = 209123123123;
                // die($token);
                $token = $this->encrypt($mobile . '_' . time());
                $cache = new sfRedisCache();
                $cache->initialize();
                $cache->set($token, true, 60);
                VTPHelper::writeLog("Generated token for mobile: {$mobile}, token: {$token}, TTL: 60s", 'auto-login' . date('Ymd'));
//$prefix = $cache->getOption('prefix', '');
//VTPHelper::writeLog("Redis prefix: {$prefix}", 'auto-login' . date('Ymd'));


                $queryParams = array(
                    'DATA' => $data,
                    'SIG' => $signature,
                    'PRO' => $cpCode,
                    'SUB' => $subServiceName,
                    'CMD' => $cmd,
                    'SER' => $service,
                    'TEMPLATE' => $templateID,
                    'REQ' => $cpReq,
                    'DATA_RETURN' => $encryptedDataReturn,
                    'TOKEN' => $token
                );


                $redirectUrl = 'https://mps.bitel.com.pe/MPS/charge.html?' . http_build_query($queryParams);

                return $this->redirect($redirectUrl, 302);
            }
        } catch (sfError404Exception $ex) {
            $this->getUser()->setFlash('error', $ex->getMessage(), true);
            $this->redirect404();
        }
    }

    function encrypt($text)
    {
        $key = "^mY@TEst~Key_0123456789abcefghij"; // Key 32-byte (AES-256)
        $iv = substr($key, 0, 16); // IV 16-byte

        $encrypted = openssl_encrypt($text, "AES-256-CBC", $key, 0, $iv);
        return bin2hex($encrypted); // Chuyển sang HEX để dễ truyền tải
    }



    // function decrypt($encryptedHex)
    // {
    //     $key = "^mY@TEst~Key_0123456789abcefghij";
    //     $iv = substr($key, 0, 16);

    //     $encryptedText = hex2bin($encryptedHex); // Chuyển từ HEX về dạng mã hóa
    //     return openssl_decrypt($encryptedText, "AES-256-CBC", $key, 0, $iv);
    // }

    function decrypt($encryptedHex)
    {
        $key = "^mY@TEst~Key_0123456789abcefghij";
        $iv = substr($key, 0, 16);

        // Thay th? hex2bin cho PHP < 5.4
        $encryptedText = '';
        for ($i = 0; $i < strlen($encryptedHex); $i += 2) {
            $encryptedText .= chr(hexdec(substr($encryptedHex, $i, 2)));
        }

        return openssl_decrypt($encryptedText, "AES-256-CBC", $key, 0, $iv);
    }

}
