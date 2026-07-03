<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link rel="stylesheet" type="text/css" href="/css/extend/urbantv_daily_v2.css" />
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
                <?php $sfUser = sfContext::getInstance()->getUser(); ?>
                <?php $sfCMD = sfContext::getInstance()->getUser(); ?>
                <?php if ($formCheckout->getDefault('charged') > 0): ?>
                <?php echo $formCheckout->renderFormTag(url_for('mps/landingOtpSubmit'), array('method' => 'post', 'class' => 'form')) ?>
                <?php
                $token = md5($sfUser->getAttribute('cpRequestId'));
                $sfUser->setAttribute('csrf_token', $token);
                // -- Test Cookie
                sfContext::getInstance()->getResponse()->setCookie('csrf_token', $token, time() + 24 * 3600);
                //VTPHelper::writeLog("hungtv45 token save before at checkout action = ".$token, 'wap' . date('Ymd'));
                ?>
                <p class="label">ingresar el código OTP</p>
                <div>
                    <?php
                    if ($error_message != null):
                    echo $sfUser->getAttribute('error_message', null);
                    endif;
                    ?>
                </div>
                <input type="text" class="form-input" maxlength="6" name="confirm_otp" id="pin" required value=""
                               oninvalid="this.setCustomValidity('ingresar el código OTP')"
                               oninput="setCustomValidity('')"
                               title="ingresar el código OTP" />
                <input type="hidden" id="csrf_token" value="<?php echo $token ?>" name="csrf_token"/>
                
                <button type="submit" name="send_pin" id="send_pin" class="send_pin"
                                value="">Ingresar</button>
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
