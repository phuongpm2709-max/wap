<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>AVENTURAS_DAILY</title>
    <link media="all" type="text/css" rel="stylesheet" href="/css/bootstrap.min.css">
    <link media="all" type="text/css" rel="stylesheet" href="/css/extend/aventuras_daily.css">
</head>
<body>
<header class="header">
    <div class="container">
        <div class="text-center">
            <p class="sub-header-1">Unete a Aventuras. Suscripción 1.50 inc IVA diario</p>
            <p class="sub-header-2">¡Vive una aventura galáctica y salva nuestro planeta!</p>
        </div>
    </div>
</header>
<main class="main home-page">
    <div class="home-header-body">
        <div class="text-center">
            <div class="block-img">
                <img src="/images/extend/aventuras/iphone.png">
            </div>
            <div class="call-to-action">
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
                    <div class="label_msisdn">Ingresa tu celular para JUGAR:</div>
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
                            <span id="openerDialogTyC">Acepto Terminos y Condiciones
                                    </span>
                        </label>
                    </div>
                    <?php if ($sfUser->getAttribute('captcha', null) == '1'): ?>
                        <div id="bt-recaptcha" class="g-recaptcha"></div>
                        <div id="err-recaptcha"></div>
                    <?php endif; ?>
                    <input type="submit" name="send_msisdn" id="send_msisdn" class="send_msisdn"
                           value="¡JUEGA YA!"/>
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
    <div id="img-footer"></div>
    <div class="copyright">
        Bienvenido a Aventuras, 1.50 inc IGV x día IVA incl. Para cancelar envía SALIR al 39000. El Operador no se hace
        responsable del servicio ni de la publicidad.
    </div>
</footer>
</body>
</html>