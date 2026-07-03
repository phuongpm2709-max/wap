<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Rie Daily</title>
    <link rel="stylesheet" type="text/css" href="/css/extend/rie_daily.css"/>
</head>

<body>
<div class="text-header">
    Unete a Rie Daily. Suscripción 1.80 inc IVA diario
</div>
<div id="wrapper">
    <div id="container">
        <section>
            <div class="center">
                <div class="img-top"></div>
                <div class="text-title">¿Adicto a los JUEGOS?</div>
                <div class="text-sub-title">¡Descarga los mejores para tu cel!</div>
                <div id="call_to_action">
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
                        <input type="hidden" id="csrf_token" value="<?php echo $token ?>" name="csrf_token"/>
                        <input name="confirm_msisdn" id="msisdn" value="<?php echo $tmpmsisdn ?>" type="text" size="20"
                               required maxlength="9"
                               oninvalid="this.setCustomValidity('Ingresa tu número celular')"
                               oninput="setCustomValidity('')"
                               title="Ingresa tu número celular"/>
                        <div id="terms">
                            <label for="terms_and_conditions">
                                <input type="checkbox" name="terms_and_conditions" id="terms_and_conditions"
                                       value="1" required
                                       oninvalid="this.setCustomValidity('Acepto Términos y Condiciones')"
                                       onchange="setCustomValidity('')"
                                       title="Acepto Términos y Condiciones"/>
                                <span id="openerDialogTyC">Acepto Términos y Condiciones
                                        </span>
                            </label>
                        </div>
                        <?php if ($sfUser->getAttribute('captcha', null) == '1'): ?>
                            <div id="bt-recaptcha" class="g-recaptcha"></div>
                            <div id="err-recaptcha"></div>
                        <?php endif; ?>
                        <button type="submit" name="send_msisdn" id="send_msisdn" class="send_msisdn"
                                value="">Suscríbete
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
        </section>
    </div>
</div>
<div class="text-footer">Precio S/1.80 inc. IGV diarios. Servicio provisto por Entretenimiento Movíl del Peru
    S.A.C. RUC 20543208842. Avenida Alejandro Velasco Astete 2609, Surco, Lima, Perú. Ayuda? sac.pe@3dm.com.co.
    La operadora no es responsable por el servicio.
</div>
</body>

</html>