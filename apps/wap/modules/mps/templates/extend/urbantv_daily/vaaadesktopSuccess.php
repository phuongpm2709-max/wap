<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link rel="stylesheet" type="text/css" href="/css/extend/urbantv_daily.css" />
  </head>
  <body>
    <div class="main">
      <div class="header">
        <div class="header__logo">
          <img src="/images/extend/urbantv_daily/logo2.png" alt="" />
        </div>
      </div>
      <div class="content">
        <div class="container">
          <div class="content-main">
            <div class="content-main__left">
              <div class="content-main__left--item">
                
                <div class="show-in-mobile">
                  <div class="line"></div>
                  <p>EL UNIVERSO URBANO EN UN SÓLO LUGAR</p>
                </div>
                <p class="info-label">Ahora lo podes ver desde tu celu!</p>
                <?php $sfUser = sfContext::getInstance()->getUser(); ?>
                <?php
                $sfCMD = sfContext::getInstance()->getUser();
                $token = md5($sfUser->getAttribute('cpRequestId'));
                $sfUser->setAttribute('csrf_token', $token);
                // -- Test Cookie
                sfContext::getInstance()->getResponse()->setCookie('csrf_token', $token, time() + 24 * 3600);
                ?>

                <?php if ($formCheckout->getDefault('charged') > 0): ?>
                    <?php echo $formCheckout->renderFormTag(url_for('mps/landingVaaaConfirm'), array('method' => 'post', 'class' => 'form', 'onsubmit' => 'return validateRecaptcha();')) ?>
                    <?php
                    if ($sfUser->getAttribute('error_message', null) != null):
                        ?> <label style="color: red"> <?php
                            echo $sfUser->getAttribute('error_message', null);
                            ?> </label> <?php
                    endif;
                    ?>
                <input type="hidden" id="csrf_token" value="<?php echo $token ?>" name="csrf_token"/>

                <div class="form-checkbox1">
                    <input class="checkbox-infor" type="checkbox" name="terms_and_conditions" id="terms_and_conditions"
                                       value="1" required
                                       oninvalid="this.setCustomValidity('Términos y condiciones')"
                                       onchange="setCustomValidity('')"
                                       title="Términos y condiciones"/>
                  <span>Términos y condiciones</span>
                </div>

                <?php if ($sfUser->getAttribute('charged_confirm', null) == '7'): ?>
                            <div id="bt-recaptcha" class="g-recaptcha"></div>
                            <div id="err-recaptcha"></div>
                        <?php endif; ?>
                            <div class="btn-submit"><button type="submit" name="send_msisdn" id="send_msisdn" class="send_msisdn"
                                value="">SUSCRIBETE
                    </button></div>
                <?php else: ?>
                        <p>System error, can't pay</p>
                        <a href="<?php echo url_for2('cancel', array('charged' => $formCheckout->getDefault('charged'))) ?>"
                           class="link-cancel">
                            <input type="button" value="Back" class="button-cancel"/>
                        </a>
                    <?php endif; ?>
                <img src="/images/extend/urbantv_daily/URBANOS.png" alt="" />
              </div>
            </div>
            <div class="content-main__right">
              <div class="content-main__right--item">
                <img src="/images/extend/urbantv_daily/URBANOS.png" alt="" />
                <div class="line"></div>
                <p>EL UNIVERSO URBANO EN UN SÓLO LUGAR</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>
