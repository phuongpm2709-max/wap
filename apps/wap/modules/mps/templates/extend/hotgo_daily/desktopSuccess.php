<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>HOTGO para altas Bitel</title>
    <link rel="stylesheet" type="text/css" href="/css/extend/hotgo_daily.css"/>
</head>

<body>
    <div class="container-bg">
        <div class="body">
            <div class="logo_hotgo">
            </div>
            <div class="text-content">
                BIENVENIDO A HOTGO El mejor entretenimiento para adultos,donde quieras, cuando quieras.
            </div>
            <div class="text-color">
                S/ 2.00 DIARIOS Inc. IGV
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
            
            <form class="form">
                <label>Ingresa tu número Bitel para continuar</label>
                <?php
                if ($sfUser->getAttribute('error_message', null) != null):
                ?> <label style="color: red"> <?php
                    echo $sfUser->getAttribute('error_message', null);
                    ?> </label> <?php
                endif;

                $tmpmsisdn = $sfUser->getAttribute('msisdn', null);
                ?>
                <input type="hidden" id="csrf_token" value="<?php echo $token ?>" name="csrf_token"/>
                <input class="text" type="text" name="confirm_msisdn" id="msisdn" value="<?php echo $tmpmsisdn ?>" type="text" size="20"
                               required maxlength="20"
                               oninvalid="this.setCustomValidity('Ingresa tu celular para Ingresar')"
                               oninput="setCustomValidity('')"
                               title="Ingresa tu celular para Ingresar"/>
                <div class="form1-checkbox">
                    <input type="checkbox" name="terms_and_conditions" id="terms_and_conditions"
                                       value="1" required
                                       oninvalid="this.setCustomValidity('Acepto Términos y Condiciones')"
                                       onchange="setCustomValidity('')"
                                       title="Acepto Términos y Condiciones"/>
                    <span>Accepto Términos y condiciones</span>
                </div>
                <?php if ($sfUser->getAttribute('captcha', null) == '1'): ?>
                <div id="bt-recaptcha" class="g-recaptcha"></div>
                <div id="err-recaptcha"></div>
                <?php endif; ?>
                <button class="button" type="submit" name="send_msisdn" id="send_msisdn" style="cursor: pointer;">Ingresar</button>
                <?php else: ?>
                    <p>System error, can't pay</p>
                    <a href="<?php echo url_for2('cancel', array('charged' => $formCheckout->getDefault('charged'))) ?>"
                       class="link-cancel">
                        <input type="button" value="Back" class="button-cancel"/>
                    </a>
                <?php endif; ?>
            </form>
            <div class="text-description">
                <span>DISFRUTA DELOS</span>
                <label>CONTENIDOS PARA ADULTOS</label>
                <span>MÁS VARIADOS DE <label>MEJORES</label></span>
                <label>MARCAS DEL MERCADO.</label>
                <span>EPISODIOS E HISTORIAS</span>  
                <span>QUE <label>TE ENCENDERÁN</label></span>
                <label>DE PIES A CABEZA</label>
            </div>
        </div>
        <div class="footer">
            <img src="/images/extend/hotgo_daily/Artboard_5.png" />
            <img src="/images/extend/hotgo_daily/Artboard_6.png" />
            <img src="/images/extend/hotgo_daily/Artboard_7.png" />
            <img src="/images/extend/hotgo_daily/Artboard_8.png" />
            <img src="/images/extend/hotgo_daily/Artboard_9.png" />
        </div>
    </div>
</body>

</html>