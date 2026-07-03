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
                    <?php echo $formCheckout->renderFormTag(url_for('mps/landingOtpSubmit'), array('method' => 'post', 'class' => 'form')) ?>
                    <?php
                    $token = md5($sfUser->getAttribute('cpRequestId'));
                    $sfUser->setAttribute('csrf_token', $token);
                    // -- Test Cookie
                    sfContext::getInstance()->getResponse()->setCookie('csrf_token', $token, time() + 24 * 3600);
                    ?>

                    <form class="form">
                        <?php
                        if ($error_message != null):
                            echo $sfUser->getAttribute('error_message', null);
                        endif;
                        ?>
                        <label>Ingresa PIN Bitel para continuar</label>
                        <input class="text" type="text" maxlength="6" name="confirm_otp" id="pin" required value=""
                               oninvalid="this.setCustomValidity('Ingresa PIN enviado a tu celular')"
                               oninput="setCustomValidity('')"
                               title="Ingresa PIN enviado a tu celular"/>
                        <input type="hidden" id="csrf_token" value="<?php echo $token ?>" name="csrf_token"/>
                        <button class="form1-button" type="submit" name="send_pin" id="send_pin" class="send_pin"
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