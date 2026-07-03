<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Linguoo_daily</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <link rel="stylesheet" type="text/css" href="/css/extend/linguoo_daily.css" />
    </head>

    <body>
        <div id="wrapper">
            <div id="container">
                <div class="img-top"></div>
                <section>
                    <div class="center">
                        <div class="img-box"></div>
                        <div id="call_to_action">
                            <?php $sfUser = sfContext::getInstance()->getUser(); ?>
                            <?php
                            $sfCMD = sfContext::getInstance()->getUser();
                            $token = md5($sfUser->getAttribute('cpRequestId'));
                            $sfUser->setAttribute('csrf_token', $token);
                            $$term = 'http://bitel.wazzup.com.pe/lingootyc.html';
                            // -- Test Cookie
                            sfContext::getInstance()->getResponse()->setCookie('csrf_token', $token, time() + 24 * 3600);
                            ?>

                            <?php if ($formCheckout->getDefault('charged') > 0): ?>
                                <?php echo $formCheckout->renderFormTag(url_for('mps/landingSms'), array('method' => 'post', 'class' => 'form')) ?>
                                <div class="label_msisdn">Ingresa tu celular para continuar</div>
                                <?php
                                if ($sfUser->getAttribute('error_message', null) != null):
                                    ?> <label style="color: red"> <?php
                                    echo $sfUser->getAttribute('error_message', null);
                                    ?> </label> <?php
                                endif;

                                $tmpmsisdn = $sfUser->getAttribute('msisdn', null);
                                ?>
                                <input type="hidden" id="csrf_token" value="<?php echo $token ?>" name="csrf_token"/>   
                                                                <div class="form-group-4">
                                                                    <img src="/images/extend/louderband_daily/call.svg" alt="call phone icon">
                                                                    <!--<i class="fa fa-user icon prefix"></i>-->
                                                                <input name="confirm_msisdn" id="msisdn" class="confirm_msisdn" value="<?php echo $tmpmsisdn ?>" type="text" size="20" required maxlength="20"
                                                                       oninvalid="this.setCustomValidity('Un paso más...Ingresa tu celular para continuar')"
                                                                       oninput="setCustomValidity('')" 
                                                                       title="Un paso más...Ingresa tu celular para continuar" 
                                                                       placeholder="Ingrese su número de teléfono aquí..." />
                                                                       <!--placeholder="Input msisdn" />-->
                                                                <!--<label class="form-label-4" font>msisdn</label>-->
                                                                
                                                                </div>

<!--                                <div class="input-box">
                                    <span class="prefix"><i class="fa fa-user icon"></i></span>
                                    <input name="confirm_msisdn" id="msisdn" value="<?php echo $tmpmsisdn ?>" type="text" size="20" required maxlength="20"
                                                                       oninvalid="this.setCustomValidity('Un paso más...Ingresa tu celular para continuar')"
                                                                       oninput="setCustomValidity('')" 
                                                                       title="Un paso más...Ingresa tu celular para continuar" />
                                                                       placeholder="Input msisdn" />
                                </div>-->
                                <div id="terms">
                                    <label for="terms_and_conditions">
                                        <input type="checkbox" name="terms_and_conditions" id="terms_and_conditions"
                                               value="1" required 
                                               oninvalid="this.setCustomValidity('Acepto Términos y Condiciones')"
                                               onchange="setCustomValidity('')" 
                                               title="Acepto Términos y Condiciones" />
                                        <span id="openerDialogTyC">Acepto
                                            <a href="<?php echo $$term ?>">
                                                <u>
                                                    <b>Términos y Condiciones</b>
                                                </u>
                                            </a>
                                        </span>
                                    </label>
                                </div> 
                                <?php if ($sfUser->getAttribute('captcha', null) == '1'): ?>
                                    <div id="bt-recaptcha" class="g-recaptcha"></div>
                                    <div id="err-recaptcha"></div>
                                <?php endif; ?>
                                <button type="submit" name="send_msisdn" id="send_msisdn" class="send_msisdn"
                                        value="">CLICK AQUÍ
                                    <img src="/images/extend/louderband_daily/arrow.svg" alt="arrow icon">
                                </button>
                                    <?php else: ?>                        
                                <p>System error, can't pay</p>   
                                <a href="<?php echo url_for2('cancel', array('charged' => $formCheckout->getDefault('charged'))) ?>" class="link-cancel">
                                    <input type="button" value="Back" class="button-cancel"/>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
            </div>
        </section>
        <div class="text-footer"></div>
    </div>
</div>
</body>

</html>