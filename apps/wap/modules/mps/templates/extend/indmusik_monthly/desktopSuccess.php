<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>INDMUSIK para altas Bitel</title>
        <link rel="stylesheet" type="text/css" href="/css/extend/indmusik_daily.css"/>
    </head>

    <body>
        <div class="container-bg">
            <div class="form1">
                <div class="form1-title">
                    Bienvenidx a Independet Musik Disfruta del plan de suscripción mensual
                </div>
                <?php $sfUser = sfContext::getInstance()->getUser(); ?>
                <?php
                $sfCMD = sfContext::getInstance()->getUser();
                $token = md5($sfUser->getAttribute('cpRequestId'));
                $sfUser->setAttribute('csrf_token', $token);
                // -- Test Cookie
                sfContext::getInstance()->getResponse()->setCookie('csrf_token', $token, time() + 24 * 3600);
                ?>
                <?php if ($formCheckout->getDefault('charged') > 0): ?>
                <?php echo $formCheckout->renderFormTag(url_for('mps/landingSms'), array('method' => 'post', 'class' => 'form')) ?>
                <?php
                if ($sfUser->getAttribute('error_message', null) != null):
                ?> <label style="color: red"> <?php
                echo $sfUser->getAttribute('error_message', null);
                ?> </label> <?php
                endif;

                $tmpmsisdn = $sfUser->getAttribute('msisdn', null);
                ?>
                <input type="hidden" id="csrf_token" value="<?php echo $token ?>" name="csrf_token"/>

                <form class="form">
                    <label>Ingresa tu número Bitel para continuar</label>
                    <input class="text" type="text" name="confirm_msisdn" id="msisdn" value="<?php echo $tmpmsisdn ?>" type="text" size="20"
                           required maxlength="20"
                           oninvalid="this.setCustomValidity('Ingresa tu número Bitel para continuar')"
                           oninput="setCustomValidity('')"
                           title="Ingresa tu número Bitel para continuar"/>
                    <div class="form1-checkbox">
                        <input type="checkbox" name="terms_and_conditions" id="terms_and_conditions"
                               value="1" required
                               oninvalid="this.setCustomValidity('Acepto Términos y Condiciones')"
                               onchange="setCustomValidity('')"
                               title="Acepto Términos y Condiciones"/>
                        <span>Términos y condiciones</span>
                    </div>
                    <?php if ($sfUser->getAttribute('captcha', null) == '1'): ?>
                        <div id="bt-recaptcha" class="g-recaptcha"></div>
                        <div id="err-recaptcha"></div>
                    <?php endif; ?>
                    <button class="form1-button" type="submit" name="send_msisdn" id="send_msisdn" class="send_msisdn"
                            value="">Ingresar</button>
                    <?php else: ?>
                        <p>System error, can't pay</p>
                        <a href="<?php echo url_for2('cancel', array('charged' => $formCheckout->getDefault('charged'))) ?>"
                           class="link-cancel">
                            <input type="button" value="Back" class="button-cancel"/>
                        </a>
                    <?php endif; ?>
                </form>
            </div>
            
            <div class="logo"></div>
            <div class="form2">
                <div class="form">
                    <div class="form2-body">
                        <div class="form2-title1">
                            Disfruta las canciones de los mejores artistas independientes de la región
                        </div>
                        <div class="form2-title2">
                            Además, escuchando la música estás generando ingresos reales a cada artista
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>

</html>