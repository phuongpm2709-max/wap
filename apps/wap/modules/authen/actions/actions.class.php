<?php

class authenActions extends sfActions {

   public function executeError404(sfWebRequest $request) {
        
    }
    


    public function executeIndex(sfWebRequest $request) {
        try {
//          die("den day roi");
            $data = $request->getParameter('DATA', null);
            $signature = $request->getParameter('SIG', null);
            $providerName = $request->getParameter('PRO', null);
            $subServiceName = $request->getParameter('SUB', null);
            $serviceName = $request->getParameter('SER', null);
            $cmd = $request->getParameter('CMD', null);
            if (IwString::IsNullOrEmptyString($data) ||
                    IwString::IsNullOrEmptyString($signature) ||
                    IwString::IsNullOrEmptyString($providerName) ||
                    IwString::IsNullOrEmptyString($subServiceName) ||
                    IwString::IsNullOrEmptyString($serviceName) ||
                    IwString::IsNullOrEmptyString($cmd)) {
                $this->redirect404();
            } else {
//                die("den day roi");
                $dataReturn = MpsUtil::doAuthen($data, $signature, $providerName, $serviceName, $subServiceName, $cmd);
//                $dataReturn = '' ;
//                die($dataReturn);
                if (!preg_match("/^http:\/{2}/", $dataReturn))  {
                    return $this->renderText($dataReturn);
                }
                $this->redirect($dataReturn);
            }
        } catch (sfError404Exception $ex) {
            $this->getUser()->setFlash('error', $ex->getMessage(), true);
            $this->redirect404();
        }
    }

    public function executeOtp(sfWebRequest $request) {
        try {
         // die("den day roi");
            $data = $request->getParameter('DATA', null);
            $signature = $request->getParameter('SIG', null);
            $providerName = $request->getParameter('PRO', null);
            $subServiceName = $request->getParameter('SUB', null);
            $serviceName = $request->getParameter('SER', null);
            $cmd = $request->getParameter('CMD', null);
            if (IwString::IsNullOrEmptyString($data) ||
                    IwString::IsNullOrEmptyString($signature) ||
                    IwString::IsNullOrEmptyString($providerName) ||
                    IwString::IsNullOrEmptyString($subServiceName) ||
                    IwString::IsNullOrEmptyString($serviceName) ||
                    IwString::IsNullOrEmptyString($cmd)) {
                $this->redirect404();
            } else {
              //  die("den day roi !!!!! ");
                $dataReturn = MpsUtil::doAuthenOTP($data, $signature, $providerName, $serviceName, $subServiceName, $cmd);
//                $dataReturn = '' ;
//                die($dataReturn);
                if (!preg_match("/^http:\/{2}/", $dataReturn))  {
                    return $this->renderText($dataReturn);
                }
                $this->redirect($dataReturn);
            }
        } catch (sfError404Exception $ex) {
            $this->getUser()->setFlash('error', $ex->getMessage(), true);
            $this->redirect404();
        }
    }
}
