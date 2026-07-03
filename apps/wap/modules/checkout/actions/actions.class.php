<?php

/**
 * news actions.
 *
 * @package    IwebGate
 * @subpackage checkout
 * @author     ManhPS
 * @version    SVN: $Id: actions.class.php 23810 2013-03-05 11:07:44Z Kris.Wallsmith $
 */
class checkoutActions extends sfActions {

    public function executeIndex(sfWebRequest $request) {
        try {
            $mobileRequestId = $this->getUser()->getAttribute('mobileRequestId', null);

            //gen lai captcha
            $arrayCaptcha = IwUtil::genCap();
            $this->getUser()->setAttribute('res', $arrayCaptcha['res']);
            $this->getUser()->setAttribute('encrypted', IwUtil::enc_encrypt($arrayCaptcha['mcap']));

            if (IwString::IsNullOrEmptyString($mobileRequestId)) {
                $cp_id = 0;
            } else {
                $cp_id = 1;
            }
            $this->formCheckout = new IwCheckout(array('cp_id' => $cp_id));
        } catch (sfError404Exception $ex) {
            $this->getUser()->setFlash('error', $ex->getMessage(), true);
            $this->redirect404();
        }
    }

    public function executePay(sfWebRequest $request) {
        try {
            //check captcha
            $number = $request->getParameter('number', null);
            $res = $this->getUser()->getAttribute('res', null);
            //$decrypted = IwUtil::enc_decrypt($this->getUser()->getAttribute('encrypted'));            
            if (MpsString::IsNullOrEmptyString($number) ||
                    $number != $res) {
                $this->getUser()->setAttribute('err_captcha', '1');
                $arrayCaptcha = IwUtil::genCap();
                $this->getUser()->setAttribute('res', $arrayCaptcha['res']);
                $this->getUser()->setAttribute('encrypted', IwUtil::enc_encrypt($arrayCaptcha['mcap']));
                $link = $this->getController()->genUrl('@checkout');
                $this->redirect($link);
            }

            //check token
            $csrfToken = $this->getUser()->getAttribute('csrf_token', null);
            //$token = sfContext::getInstance()->getRequest()->getCookie('iweb_csrf_token');	
            $token = $request->getParameter('csrf_token');

            //gan lai token
            $form = new BaseForm();
            $token_tmp = sha1($form->getCSRFToken() . strtotime("now"));
            $this->getUser()->setAttribute('csrf_token', $token_tmp, time() + 24 * 3600);
            //sfContext::getInstance()->getResponse()->setCookie('iweb_csrf_token', $token_tmp, time() + 24 * 3600);
//            if($csrfToken != $token){
//		$this->redirect404();
//            }
//            String mobileRequestId, String payment, 
//            String categoryItem, String nameItem,
//            String mobile, String amount, String cpCode, String clientIp
            $mobileRequestId = $this->getUser()->getAttribute('mobileRequestId', null);
            $categoryItem = $this->getUser()->getAttribute('categoryItem', null);
            $nameItem = $this->getUser()->getAttribute('nameItem', null);
            $mobile = $this->getUser()->getAttribute('mobile', null);
            $amount = $this->getUser()->getAttribute('amount', null);
            $cpCode = $this->getUser()->getAttribute('cpCode', null);
            $clientIp = $this->getUser()->getAttribute('clientIp', null);
            $cpRequestId = $this->getUser()->getAttribute('cpRequestId', null);

            $id = $request->getParameter('id', null);

            $url_return = null;
            $url_return_tmp = $this->getUser()->getAttribute('url_return', null);
            if (IwString::IsNullOrEmptyString($mobileRequestId)
//                    || IwString::IsNullOrEmptyString($id)
//                    || IwString::IsNullOrEmptyString($categoryItem)
//                    || IwString::IsNullOrEmptyString($nameItem)
//                    || IwString::IsNullOrEmptyString($mobile)
//                    || IwString::IsNullOrEmptyString($amount)
//                    || IwString::IsNullOrEmptyString($cpCode)                    
//                    || IwString::IsNullOrEmptyString($clientIp)
//                    || IwString::IsNullOrEmptyString($cpRequestId)
            ) {
                return $this->redirect404();
            } else {
                $url_return = WSUtil::doCharge($mobileRequestId, "1", $categoryItem, $nameItem, $mobile, $amount, $cpCode, $clientIp, $cpRequestId);
                $this->getUser()->getAttributeHolder()->clear();
                if (IwString::IsNullOrEmptyString($url_return)) {
                    $this->url_return = $url_return_tmp;
                } else {
                    return $this->redirect($url_return);
                }
            }
        } catch (sfError404Exception $ex) {
            $this->getUser()->setFlash('error', $ex->getMessage(), true);
            $this->redirect404();
        }
    }

    public function executeCancel(sfWebRequest $request) {
        try {
//            $url_return = ;
            $id = $request->getParameter('id', null);
            $mobileRequestId = $this->getUser()->getAttribute('mobileRequestId', null);
            $categoryItem = $this->getUser()->getAttribute('categoryItem', null);
            $nameItem = $this->getUser()->getAttribute('nameItem', null);
            $mobile = $this->getUser()->getAttribute('mobile', null);
            $amount = $this->getUser()->getAttribute('amount', null);
            $cpCode = $this->getUser()->getAttribute('cpCode', null);
            $clientIp = $this->getUser()->getAttribute('clientIp', null);
            $cpRequestId = $this->getUser()->getAttribute('cpRequestId', null);

            $this->getUser()->getAttributeHolder()->clear();
            if (IwString::IsNullOrEmptyString($id)) {
                return $this->redirect404();
            } else {
                if ($id == '1') {
                    $url_return = WSUtil::doCharge($mobileRequestId, "0", $categoryItem, $nameItem, $mobile, $amount, $cpCode, $clientIp, $cpRequestId);
                    if (!IwString::IsNullOrEmptyString($url_return)) {
                        return $this->redirect($url_return);
                    } else {
                        return $this->renderPartial('cancel', array('step' => $id));
                    }
                }
                return $this->renderPartial('cancel');
            }
        } catch (sfError404Exception $ex) {
            $this->getUser()->setFlash('error', $ex->getMessage(), true);
            $this->redirect404();
        }
    }

}
