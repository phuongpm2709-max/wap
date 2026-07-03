<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>GanaBitel Dia Afil</title>
    <link rel="stylesheet" type="text/css" href="/css/extend/ganabitel_diario_app.css"/>
</head>

<body>
<div class="text-header">
    Unete a Gana Bitel. Suscripción 1.59 inc IGV diario
</div>
<div id="wrapper">
    <div id="container">
        <section>
            <div class="center">
                <div id="call_to_action">
                    <div class="box">
                        <div class="text-title">Actívate y canjea grandes premios con Gana Bitel</div>
                        <div class="text-sub-title">¡Tus apps favoritas te ayudan a SUMAR y a GANAR!</div>
                        <?php $sfUser = sfContext::getInstance()->getUser(); ?>
                        <?php
                        $sfCMD = sfContext::getInstance()->getUser();
                        $token = md5($sfUser->getAttribute('cpRequestId'));
                        $sfUser->setAttribute('csrf_token', $token);
                        // -- Test Cookie
                        sfContext::getInstance()->getResponse()->setCookie('csrf_token', $token, time() + 24 * 3600);
                        ?>

                        <?php if ($formCheckout->getDefault('charged') > 0): ?>
                            <?php echo $formCheckout->renderFormTag(url_for('mps/landingOtpSubmit'), array('method' => 'post', 'class' => 'form')) ?>
                            <div class="label_pin">Ingresa el PIN enviado a tu cel:</div>
                            <?php
                            $token = md5($sfUser->getAttribute('cpRequestId'));
                            $sfUser->setAttribute('csrf_token', $token);
                            // -- Test Cookie
                            sfContext::getInstance()->getResponse()->setCookie('csrf_token', $token, time() + 24 * 3600);
                            //VTPHelper::writeLog("hungtv45 token save before at checkout action = ".$token, 'wap' . date('Ymd'));
                            ?>
                            <div>
                                <?php
                                if ($error_message != null):
                                    echo $sfUser->getAttribute('error_message', null);
                                endif;
                                ?>
                            </div>
                            <input type="hidden" id="csrf_token" value="<?php echo $token ?>" name="csrf_token"/>
                            <input type="text" maxlength="6" name="confirm_otp" id="pin" required="required" value=""
                                   oninvalid="this.setCustomValidity('Ingresa tu número celular')"
                                   oninput="setCustomValidity('')"
                                   title="Ingresa tu número celular"/>
                            <button type="submit" name="send_pin" id="send_pin" class="send_pin"
                                    value="">Enviar
                            </button>
                        <?php else: ?>
                            <p>System error, can't pay</p>
                            <a href="<?php echo url_for2('cancel', array('charged' => $formCheckout->getDefault('charged'))) ?>"
                               class="link-cancel">
                                <input type="button" value="Back" class="button-cancel"/>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
<div class="text-footer">Bienvenido a Gana Bitel, 1.59 inc IGV x día. Para cancelar envía SALIR al 2442. El
    Operador no se hace responsable del servicio ni de la publicidad.
</div>
</body>

</html>