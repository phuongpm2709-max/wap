<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>CHATAMIGOS_DAILY</title>
        <link media="all" type="text/css" rel="stylesheet" href="/css/bootstrap.min.css">
        <link media="all" type="text/css" rel="stylesheet" href="/css/extend/chatamigos_daily.css">
    </head>
    <body>
        <header class="header">
            <div class="container">
                <div class="text-center">
                    <p class="sub-header-1">Únete a Friend Connect, suscripción S/1.50 inc IGV diarios.</p>
                    <p class="sub-header-2">¡Muchos Amigos Conectados!</p>
                </div>
            </div>
        </header>
    <main class="main home-page">
        <div class="home-header-body">
            <div class="logo"></div>
            <div class="text-center">
                <div class="block-img">
                    <img src="/images/extend/chatamigos/iphone.png">
                </div>
                <div class="call-to-action">
                    <div class="title">
                        ¡Únete y diviértete!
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
                        <div class="label_msisdn">Ingresa tu celular para CHATEAR:</div>
                        <?php
                        if ($sfUser->getAttribute('error_message', null) != null):
                            ?> <label style="color: red"> <?php
                            echo $sfUser->getAttribute('error_message', null);
                            ?> </label> <?php
                        endif;
                        $tmpmsisdn = $sfUser->getAttribute('msisdn', null);
                        ?>

                        <input type="hidden" id="csrf_token" value="<?php echo $token ?>" name="csrf_token"/>
                        <input name="confirm_msisdn" id="msisdn" value="" type="text" size="20" required maxlength="20"
                               oninvalid="this.setCustomValidity('Ingresa tu número celular')"
                               oninput="setCustomValidity('')"
                               title="Ingresa tu número celular"/>
                        <div id="terms">
                            <label for="terms_and_conditions">
                                <input type="checkbox" name="terms_and_conditions" id="terms_and_conditions"
                                       value="1" required
                                       oninvalid="this.setCustomValidity('I accept Terms and Conditions')"
                                       onchange="setCustomValidity('')"
                                       title="Acepto Términos y Condiciones"/>
                                <span id="openerDialogTyC"><a href="#">I accept Terms and Conditions</a>
                                </span>
                            </label>
                        </div>
                        <?php if ($sfUser->getAttribute('captcha', null) == '1'): ?>
                            <div id="bt-recaptcha" class="g-recaptcha"></div>
                            <div id="err-recaptcha"></div>
                        <?php endif; ?>
                        <input type="submit" name="send_msisdn" id="send_msisdn" class="send_msisdn"
                               value="¡CHATEA YA!"/>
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
    </main>
    <footer class="footer">
        <div class="footer-text">
            ¡Conoce Nuevos Amigos!
        </div>
        <div class="copyright">
            Bienvenido a FRIEND CONNECT! El único Chat en Vivo exclusivo para usuarios Bitel. Costo del servicio S/1.50 inc
            IGV por día, renovación automática. Para cancelar envía SALIR al 36000. Bitel no se hace responsable del
            servicio ni de la publicidad. Servicio prestado por Mobiera, atención a clientes: soporte@mobiera.com.
        </div>
    </footer>
</body>
</html>