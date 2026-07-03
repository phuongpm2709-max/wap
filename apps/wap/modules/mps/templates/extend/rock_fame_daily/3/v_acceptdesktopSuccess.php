<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Rock Fame Daily</title>
    <link rel="stylesheet" type="text/css" href="/css/extend/rock_fame_daily/rock_fame_daily_3.css" />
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
                            <div class="box-img"></div>
                            <?php $sfUser = sfContext::getInstance()->getUser(); ?>
                            <?php $sfCMD = sfContext::getInstance()->getUser(); ?>
                            <?php if ($formCheckout->getDefault('charged') > 0): ?>
                            <?php echo $formCheckout->renderFormTag(url_for('mps/landingVaaaAccept'), array('method' => 'post', 'class' => 'form')) ?>
                            <?php
                            $token = md5($sfUser->getAttribute('cpRequestId'));
                            $sfUser->setAttribute('csrf_token', $token);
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
                            <input type="hidden" id="csrf_token" value="<?php echo $token ?>" name="csrf_token" />
                            <button type="submit" name="send_pin" id="send_pin" class="send_pin" value="">ACEPTAR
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
    </div>
</body>

</html>