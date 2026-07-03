<?php

class LangdingPageForm extends sfForm {

    public function setup() {

//        $this->enableCSRFProtection();
        
        $this->widgetSchema['charged'] = new sfWidgetFormInputHidden();
        $this->validatorSchema['charged'] = new sfValidatorPass();

        $this->widgetSchema->setNameFormat('mps_landingpage[%s]');
        
        $this->setWidgets(array(
            'captcha' => new sfWidgetCaptchaGD(),
        ));

//        $this->setValidators(array(
//            'captcha' => new sfCaptchaGDValidator(array('length' => 4)),
//        ));        
    }

}