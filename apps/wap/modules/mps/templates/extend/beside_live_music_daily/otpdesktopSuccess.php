<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Bitel</title>
        <link rel="stylesheet" type="text/css" href="/css/extend/beside_live_music1.css" />
        <script src="/js/clear-default-link-css.js"></script>
    </head>

    <body>
        <div id="wrapper">
            <div id="container">
                <section>
                    <div class="center">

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

                               <center>
                                    <div class="box_logo">
                                        <img src="/images/extend/beside_live_music/logo.png" alt="logo Beside live music service">
                                    </div>
                                </center>
                                <br/>

                                <div class="box_title">
                                    Ingresa PIN Bitel para continuar
                                </div>

                                <!-- Input token -->
                                <input type="hidden" id="csrf_token" value="<?php echo $token ?>" name="csrf_token" />

                                <div class="box_input">
                                    <img src="/images/extend/beside_live_music/call.svg" alt="call phone icon">
                                    <input type="text" maxlength="6" name="confirm_otp" id="pin"
                                           required value="" oninvalid="this.setCustomValidity('Enter your OTP')"
                                           oninput="setCustomValidity('')" placeholder="Ingresa tu OTP....">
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
                                        <img src="/images/extend/beside_live_music/arrow.svg" alt="arrow icon">
                                    </button>

                                </div>


                            <?php else : ?>
                                <p>¡Error del sistema, por favor, inténtalo de nuevo!</p>
                                <a href="<?php echo url_for2('cancel', array('charged' => $formCheckout->getDefault('charged'))) ?>" class="link-cancel">
                                    <button class="pointer" type="button">Atrás
                                        <img src="/images/extend/beside_live_music/arrow.svg" alt="arrow icon">
                                    </button>
                                </a>
                            <?php endif; ?>
                            <div class="text-footer">¡Únete a Beside live music! <br> Suscripción S/ 1.90 inc. IGV 
                            </div>

                        </div>
                        <!--                    <div class="bg-bottom">
                        
                                            </div>-->

                    </div>
                </section>
            </div>
        </div>

    </body>

</html>