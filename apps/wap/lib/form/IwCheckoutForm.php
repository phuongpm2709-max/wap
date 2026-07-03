<?php

class IwCheckout extends sfForm {

  public function setup() {

    $this->enableCSRFProtection();
    $this->widgetSchema['cp_id'] = new sfWidgetFormInputHidden();
    $this->validatorSchema['cp_id'] = new sfValidatorPass();

    $this->widgetSchema->setNameFormat('iweb_checkout[%s]');        
  }

}