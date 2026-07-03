<?php

class checkActions extends sfActions {

    public function executeIndex(sfWebRequest $request) {
//        $data = $request->getParameter('DATA', null);
//        $signature = $request->getParameter('SIG', null);
        $providerName = $request->getParameter('PRO', null);
        $subServiceName = $request->getParameter('SUB', null);
        $cpRequestId = $request->getParameter('REQ', null);
        $serviceName = $request->getParameter('SER', null);
        if (
                IwString::IsNullOrEmptyString($providerName) ||
                IwString::IsNullOrEmptyString($subServiceName) ||
                IwString::IsNullOrEmptyString($cpRequestId) ||
                IwString::IsNullOrEmptyString($serviceName)
        ) {
            $this->redirect404();
        } else {
            $dataReturn = MpsUtil::doCheck($providerName, $serviceName, $subServiceName, $cpRequestId);
            return $this->renderText($dataReturn);
//            $link = $dataReturn;
//            $parts = parse_str($link);
//            return $this->renderText($parts['DATA'] . '&' . $parts['SIG']);
        }
    }

    public function executeError404(sfWebRequest $request) {
        
    }

}
