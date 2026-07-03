<?php

class LoginForm extends sfForm {

  public function setup() {

    $this->enableCSRFProtection();       
    $this->widgetSchema->setNameFormat('mps_login[%s]');        
        
  }

}