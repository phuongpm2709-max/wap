<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Bcademy para altas Bitel</title>
        <link rel="stylesheet" type="text/css" href="/css/extend/bcademy.css" />
        <script src="/js/clear-default-link-css.js"></script>
    </head>

    <body>
        <div id="wrapper"> 
            <table class="center">
                <tr>
                <div class="box">

                    <?php $sfUser = sfContext::getInstance()->getUser(); ?>
                    <?php $sfCMD = sfContext::getInstance()->getUser(); ?>
                    <?php $urlFor = 'mps/landingOtpSubmit'; ?>

                    <?php if ($formCheckout->getDefault('charged') > 0) : ?>
                        <?php echo $formCheckout->renderFormTag(url_for($urlFor), array('method' => 'post', 'class' => 'form')) ?>
                        <?php
                        $token = md5($sfUser->getAttribute('cpRequestId'));
                        $sfUser->setAttribute('csrf_token', $token);
                        // -- Test Cookie
                        sfContext::getInstance()->getResponse()->setCookie('csrf_token', $token, time() + 24 * 3600);
                        ?>
                        <div class="box_title">
                            Ingresa PIN Bitel para continuar
                        </div>

                        <!-- Input token -->
                        <input type="hidden" id="csrf_token" value="<?php echo $token ?>" name="csrf_token" />

                        <div class="box_input">
                            <img src="/images/extend/bcademy_daily/call.svg" alt="call phone icon">
                            <input type="text" maxlength="6" name="confirm_otp" id="pin" required value="" oninvalid="this.setCustomValidity('Ingresa PIN')" oninput="setCustomValidity('')" placeholder="Ingresa PIN....">
                        </div>

                        <!-- THông báo lỗi  -->
                        <div>
                            <?php
                            if ($error_message != null) :
                                echo $sfUser->getAttribute('error_message', null);
                            endif;
                            ?>
                        </div>

                        <div class="box_button_submit ">
                            <button class="pointer" type="submit">Enviar OTP
                                <img src="/images/extend/bcademy_daily/arrow.svg" alt="arrow icon">
                            </button>

                        </div>


                    <?php else : ?>
                        <p>¡Error del sistema, por favor, inténtalo de nuevo!</p>
                        <a href="<?php echo url_for2('cancel', array('charged' => $formCheckout->getDefault('charged'))) ?>" class="link-cancel">
                            <button class="pointer" type="button">Ingresar
                                <img src="/images/extend/bcademy_daily/arrow.svg" alt="arrow icon">
                            </button>
                        </a>
                    <?php endif; ?>
                    <div id="footer_box">¡Únete a Bitel Bcademy Diario! <br> Suscripción S/ 1.90 inc. IGV 
                    </div>

                </div>
                <div id="logo">
                    <img id = "img_logo" src="/images/extend/bcademy_daily/LogoBcademy.png">
                </div>
                </tr>
            </table>
        </div>

    </body>

</html>