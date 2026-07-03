<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>BPODCAST para altas Bitel</title>
    <link rel="stylesheet" type="text/css" href="/css/extend/bpodcast_daily.css"/>
</head>

<body>
    <div class="container-bg">
            <div class="content-left">
                    <table class="table-left">
                        <tr>
                            <th><div class="logo-b"></div></th>
                        </tr>
                        <tr>
                            <th><span class="content-0">¡Bienvenido</span></th>
                        </tr>
                        <tr>
                            <th><span class="content-0">a Bitel Podcast Semanal!</span></th>
                        </tr>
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
                        <tr>
                            <th><p class="content-1">Ingresa tu número Bitel para continuar</p></th>
                        </tr>
                        <?php
                        if ($sfUser->getAttribute('error_message', null) != null):
                        ?> <label style="color: red"> <?php
                            echo $sfUser->getAttribute('error_message', null);
                            ?> </label> <?php
                        endif;

                        $tmpmsisdn = $sfUser->getAttribute('msisdn', null);
                        ?>
                        <input type="hidden" id="csrf_token" value="<?php echo $token ?>" name="csrf_token"/>
                        <tr>
                            <th><input type="text" class="txt-input" name="confirm_msisdn" id="msisdn" 
                               value="<?php echo $tmpmsisdn ?>" size="20"
                               required maxlength="20"
                               oninvalid="this.setCustomValidity('Ingresa tu número Bitel para continuar')"
                               oninput="setCustomValidity('')"
                               title="Ingresa tu número Bitel para continuar"/></th>
                        </tr>
                        <tr>
                            <th><p class="content-2"><input type="checkbox" name="terms_and_conditions" id="terms_and_conditions"
                                       value="1" required
                                       oninvalid="this.setCustomValidity('Términos y condiciones')"
                                       onchange="setCustomValidity('')"
                                       title="Términos y condiciones"/>
                        <span >Términos y condiciones </span></p></th>
                        </tr>
                        <?php if ($sfUser->getAttribute('captcha', null) == '1'): ?>
                            <div id="bt-recaptcha" class="g-recaptcha"></div>
                            <div id="err-recaptcha"></div>
                        <?php endif; ?>
                        <tr>
                            <th><button type="submit" name="send_msisdn" id="send_msisdn" class="send_msisdn"><b>Ingresar</b></button></th>
                        </tr>
                        <?php else: ?>
                            <p>System error, can't pay</p>
                            <a href="<?php echo url_for2('cancel', array('charged' => $formCheckout->getDefault('charged'))) ?>"
                               class="link-cancel">
                                <input type="button" value="Back" class="button-cancel"/>
                            </a>
                        <?php endif; ?>
                    </table>
            </div>
            <div class="content-right">
                <table class="table-right">
                    <tr>
                        <th><span class="content-3">¡Únete a Bitel Podcast Semanal! <br>
                    Suscripción S/ 1.90 inc. IGV </span><br>
                    <div class="line"></div>
                <!--<img src="/images/extend/bpodcast_daily/Linea_3.png" class="line">-->
                <br></th>
                    </tr>
                    <tr>
                        <th><div class="img-content"></div></th>
                    </tr>
                    <tr>
                        <th>
                            <div class="img-content2"></div>
                        </th>
                    </tr>
                </table>
            </div>
    </div>
</body>

</html>