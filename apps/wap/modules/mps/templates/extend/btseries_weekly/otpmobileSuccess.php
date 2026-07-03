<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Bitel Series App</title>
    <link rel="stylesheet" type="text/css" href="/css/extend/btseries_weekly_mobile.css" />
</head>

<body>
    <div id="wrapper">
    <div class="top_landing_test">URL de prueba - No usar en producción</div>
        <div id="container">
            <div class="text-header">Unete a Bitel Series Semanal. Suscripción 2.99 IGV inc semanal</div>
            <div class="img-top"></div>
            <section>
                <div class="center">
                <div class="img-box"></div>
                    <div id="call_to_action">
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
                                <div class="label_pin">Un paso más...Ingresa el código PIN que se ha enviado a tu celular:</div>
                                <div>                          
                                    <?php
                                    if ($error_message != null):
                                        echo $sfUser->getAttribute('error_message', null);
                                    endif;
                                    ?>
                                </div>
                                <input type="text" maxlength="6" name="confirm_otp" id="pin" required value=""
                                       oninvalid="this.setCustomValidity('Un paso más...Ingresa el código PIN que se ha enviado a tu celular')"
                                       oninput="setCustomValidity('')" 
                                       title="Un paso más...Ingresa el código PIN que se ha enviado a tu celular" />
                                <input type="hidden" id="csrf_token" value="<?php echo $token ?>" name="csrf_token"/>
                                <button type="submit" name="send_pin" id="send_pin" class="send_pin"
                                        value="">Enviar</button>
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
        <div class="text-footer">Bienvenido a Bitel Series Semanal, 2.99 x semana IVA incl. Renovación automática. Para cancelar envía SALIR al 1013. El Operador no se hace responsable del servicio ni de la publicidad.</div>
    </div>
    </div>
</body>

</html>