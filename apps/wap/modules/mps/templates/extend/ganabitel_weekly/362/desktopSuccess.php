<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>GB Sem InAPP</title>
        <link rel="stylesheet" type="text/css" href="/css/extend/ganabitel_semanal_app.css" />
    </head>

    <body>
    <div class="text-header">
        Unete a Gana Bitel Semanal. Suscripción 3.99 inc IGV semanal
    </div>
        <div id="wrapper">
            <div id="container">
                <section>
                    <div class="center">
                        <div id="call_to_action">
                            <div class="text-title">Actívate y canjea grandes premios con Gana Bitel</div>
                            <div class="text-sub-title">¡Tus apps favoritas te ayudan a SUMAR  y a GANAR!</div>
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
                                <div class="label_msisdn">Ingresa tu número celular:</div>
                                <?php
                                    if ($sfUser->getAttribute('error_message', null) != null):
                                        ?> <label style="color: red"> <?php
                                        echo $sfUser->getAttribute('error_message', null);
                                        ?> </label> <?php
                                    endif;

                                    $tmpmsisdn = $sfUser->getAttribute('msisdn', null);
                                    ?>
                                <input type="text" maxlength="20" name="confirm_msisdn" id="msisdn" required value="" 
                                           oninvalid="this.setCustomValidity('Ingresa tu número celular')"
                                           oninput="setCustomValidity('')" 
                                           title="Ingresa tu número celular" />
                                <div id="terms">
                                        <label for="terms_and_conditions">
                                            <input type="checkbox" name="terms_and_conditions" id="terms_and_conditions"
                                                   value="1" required oninvalid="this.setCustomValidity('Acepto Términos y Condiciones')"
                                                   onchange="setCustomValidity('')" 
                                                   title="Acepto Términos y Condiciones">
                                            <span id="openerDialogTyC">Acepto <a href="https://gana.bitel.com.pe/condiciones.pdf">Términos y Condiciones</a>
                                            </span>
                                        </label>
                                    </div>
                                    <?php if($sfUser->getAttribute('captcha', null) == '1'): ?>
                                <div id="bt-recaptcha" class="g-recaptcha"></div>
                                <div id="err-recaptcha"></div>
                            <?php endif; ?>
                                <button type="submit" name="send_msisdn" id="send_msisdn" class="send_msisdn"
                                        value="">Suscríbete</button>
                                    <?php else: ?>                        
                                <p>System error, can't pay</p>   
                                <a href="<?php echo url_for2('cancel', array('charged' => $formCheckout->getDefault('charged'))) ?>" class="link-cancel">
                                    <input type="button" value="Back" class="button-cancel"/>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    <div class="text-footer">Bienvenido a Gana Bitel Semanal, 3.99 inc IGV x semana. Renovación automática. Para cancelar envía SALIR al 2442. El Operador no se hace responsable del servicio ni de la publicidad.</div>
    </body>

</html>