<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Rock Fame Daily</title>
    <link rel="stylesheet" type="text/css" href="/css/extend/rock_fame_daily/rock_fame_daily_1.css" />
</head>

<body>
    <div id="wrapper">
        <div id="container">
            <div class="text-header">
                Unete a Educa. Suscripción S/1.80 soles inc IGV diario
            </div>
            <section>
                <div class="center">
                    <div id="call_to_action">
                        <div class="box">
                            <div class="logo-cr" style="padding-top: 30px">
                                <img src="/images/extend/rock_fame_daily/logo_full.png" />
                            </div>
                            <?php $sfUser = sfContext::getInstance()->getUser(); ?>
                            <?php
                        $sfCMD = sfContext::getInstance()->getUser();
                        $token = md5($sfUser->getAttribute('cpRequestId'));
                        $sfUser->setAttribute('csrf_token', $token);
                        sfContext::getInstance()->getResponse()->setCookie('csrf_token', $token, time() + 24 * 3600);
                        ?>

                            <?php if ($formCheckout->getDefault('charged') > 0): ?>
                            <?php echo $formCheckout->renderFormTag(url_for('mps/landingOtpSubmit'), array('method' => 'post', 'class' => 'form')) ?>

                            <div class="label_pin">Ingresa el PIN enviado a tu cel:</div>
                            <?php
                            if ($sfUser->getAttribute('error_message', null) != null):
                                ?> <label style="color: red"> <?php
                                echo $sfUser->getAttribute('error_message', null);
                                ?> </label> <?php
                            endif;

                            $tmpmsisdn = $sfUser->getAttribute('msisdn', null);
                            ?>
                            <input type="hidden" id="csrf_token" value="<?php echo $token ?>" name="csrf_token" />
                            <input type="text" maxlength="6" name="confirm_otp" id="pin" required="required" value=""
                                oninvalid="this.setCustomValidity('Ingresa el PIN enviado a tu cel')"
                                oninput="setCustomValidity('')" title="Ingresa el PIN enviado a tu cel">
                            <button type="submit" name="send_pin" id="send_pin" class="send_pin" value="">Enviar
                            </button>
                            <?php else: ?>
                            <p>System error, can't pay</p>
                            <a href="<?php echo url_for2('cancel', array('charged' => $formCheckout->getDefault('charged'))) ?>"
                                class="link-cancel">
                                <input type="button" value="Back" class="button-cancel" />
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </section>
            <div class="text-footer">Bienvenido a Educa, S/1.80 soles inc IGV x dia. Para cancelar envía SALIR al 22971.
                El
                Operador no se hace responsable del servicio ni de la publicidad.
            </div>
        </div>
</body>

</html>