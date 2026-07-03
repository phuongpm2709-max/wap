<?php

class loginActions extends sfActions {

    public function executeIndex(sfWebRequest $request) {
        session_start();
        $sessionId = session_id();
//        die($sessionId);
        $data = $request->getParameter('DATA', null);
        $signature = $request->getParameter('SIG', null);
        $cpCode = $request->getParameter('PRO', null);
        $service = $request->getParameter('SER', null);
        $subServiceName = $request->getParameter('SUB', null);
        $user = $request->getParameter('USER', null);
        $pass = $request->getParameter('PASS', null);
        if (IwString::IsNullOrEmptyString($data) ||
                IwString::IsNullOrEmptyString($signature) ||
                IwString::IsNullOrEmptyString($cpCode) ||
                IwString::IsNullOrEmptyString($service)) {
            $this->redirect404();
        } else {
            $this->getUser()->getAttributeHolder()->clear();
            $this->getUser()->setAttribute('data', $data);
            $this->getUser()->setAttribute('sig', $signature);
            $this->getUser()->setAttribute('cpCode', $cpCode);
            $this->getUser()->setAttribute('service', $service);
            $this->getUser()->setAttribute('subServiceName', $subServiceName);
            $this->getUser()->setAttribute('sessionId', $sessionId);
            $step = -2;
            if (!IwString::IsNullOrEmptyString($user) && !IwString::IsNullOrEmptyString($pass)) {                
                $dataReturn = MpsUtil::doLogin($data, $signature, $cpCode, $service, $subServiceName, $user, $pass);
                $link = $dataReturn;                
                if (!preg_match("/^http:\/{2}/", $link)) {
                    return $this->renderText($link);
                } else {
                    $this->redirect($link);
                }
            }
            $this->getUser()->setAttribute('step', $step);
            $this->formLogin = new LoginForm();
        }
    }

    public function executeError404(sfWebRequest $request) {
        
    }

    public function executeSubmit(sfWebRequest $request) {
        try {
            $this->formLogin = new LoginForm();
            if ($request->isMethod('post')) {

                //khi an nut cancel
                $step = $this->getUser()->getAttribute('step', null);
                $step = $step - 1;
                $this->getUser()->setAttribute('step', $step);

                //check token                
                $csrfToken = $this->getUser()->getAttribute('csrf_token', null);
                $token = sfContext::getInstance()->getRequest()->getCookie('mps_csrf_token');

                //gan lai token
                $form = new BaseForm();
                $token_tmp = sha1($form->getCSRFToken() . strtotime("now"));
                sfContext::getInstance()->getResponse()->setCookie('mps_csrf_token', $token_tmp, time() + 24 * 3600);
                if ($csrfToken != $token) {
                    $this->redirect404();
                }

                $msisdn = $request->getParameter('msisdn');
                $password = $request->getParameter('password');

                //check msisdn/password da duoc nhap va hop le hay khong?
                if (MpsString::IsNullOrEmptyString($msisdn) || MpsString::IsNullOrEmptyString($password)) {
//                    $error = 'Chưa nhập số điện thoại/mật khẩu';
                    $error = 'please enter login infomation';
                    $this->getUser()->setAttribute('error', $error);
                    $this->step = $step;
                } else {

                    $data = $this->getUser()->getAttribute('data', null);
                    $sig = $this->getUser()->getAttribute('sig', null);
                    $cpCode = $this->getUser()->getAttribute('cpCode', null);
                    $service = $this->getUser()->getAttribute('service', null);
                    $subServiceName = $this->getUser()->getAttribute('subServiceName', null);
                    $sessionId = $this->getUser()->getAttribute('sessionId');

                    if (IwString::IsNullOrEmptyString($data) ||
                            IwString::IsNullOrEmptyString($sig) ||
                            IwString::IsNullOrEmptyString($cpCode) ||
                            IwString::IsNullOrEmptyString($service)) {
                        $this->redirect404();
                    } else {
                        $dataReturn = MpsUtil::doLogin($data, $sig, $cpCode, $service, $subServiceName, $msisdn, $password, $sessionId);
                        if (is_numeric($dataReturn)) {
                            //$error = 'Điện thoại/mật khẩu không hợp lệ';
                            $error = 'User or password not valid';
                            if ($dataReturn == 206) {
//                                $error = 'Bạn không được phép đăng nhập do quá số lần quy định. Sau 10 phút thử lại';
                                $error = 'The user is locked because over wrong authentication. Please try again after 10 minutes';
                            }
                            $this->getUser()->setAttribute('error', $error);
                            $this->step = $step;
                        } else {
                            $link = $dataReturn;
                           // die($link);
                            $this->redirect($link);
                        }
                    }
                }
            }
        } catch (sfError404Exception $ex) {
            $this->getUser()->setFlash('error', $ex->getMessage(), true);
            $this->redirect404();
        }
    }

    public function executeCancel(sfWebRequest $request) {
        try {
            $step = $request->getParameter('step');
            return $this->renderPartial('cancel', array('step' => $step));
        } catch (sfError404Exception $ex) {
            $this->getUser()->setFlash('error', $ex->getMessage(), true);
            $this->redirect404();
        }
    }

}
