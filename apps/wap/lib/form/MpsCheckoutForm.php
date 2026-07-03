<?php

class MpsCheckoutForm extends sfForm {

    public function setup() {

//        $this->enableCSRFProtection();
        
        $this->widgetSchema['charged'] = new sfWidgetFormInputHidden();
        $this->validatorSchema['charged'] = new sfValidatorPass();

        $this->widgetSchema->setNameFormat('mps_checkout[%s]');
        
        $this->setWidgets(array(
            'captcha' => new sfWidgetCaptchaGD(),
        ));

//        $this->setValidators(array(
//            'captcha' => new sfCaptchaGDValidator(array('length' => 4)),
//        ));        
    }

}