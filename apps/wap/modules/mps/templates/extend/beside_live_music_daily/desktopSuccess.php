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
                        <?php
                        $sfUser = sfContext::getInstance()->getUser();
                        $sfCMD = sfContext::getInstance()->getUser();
                        $token = md5($sfUser->getAttribute('cpRequestId'));
                        $sfUser->setAttribute('csrf_token', $token);
                        $tmpmsisdn = $sfUser->getAttribute('msisdn', null);

                        $urlFor = 'mps/landingSms';
                        $term = 'https://bitelpe-livemusic.beside-vas.com/#/s/tyc';
                        // -- Test Cookie
                        sfContext::getInstance()->getResponse()->setCookie('csrf_token', $token, time() + 24 * 3600);
                        ?>

                        <div class="box">
                            <?php if ($formCheckout->getDefault('charged') > 0) : ?>
                                <?php echo $formCheckout->renderFormTag(url_for($urlFor), array('method' => 'post', 'class' => 'form')) ?>

                                <input type="hidden" id="csrf_token" value="<?php echo $token ?>" name="csrf_token" />
                                <center>
                                    <div class="box_logo">
                                        <img src="/images/extend/beside_live_music/logo.png" alt="logo Beside live music service">
                                    </div>
                                </center>
                                <br/>

                                <div class="box_title">
                                    Ingresa tu número Bitel para continuar
                                </div>

                                <div class="box_input">
                                    <img src="/images/extend/beside_live_music/call.svg" alt="call phone icon">
                                    <input name="confirm_msisdn" id="msisdn" value="<?php echo $tmpmsisdn ?>" type="text" 
                                           placeholder="Ingrese su número telefónico...." required maxlength="20" 
                                           oninvalid="this.setCustomValidity('Enter your phone number')" oninput="setCustomValidity('')">


                                </div>

                                <!-- Thông báo lỗi  -->
                                <?php
                                if ($sfUser->getAttribute('error_message', null) != null):
                                    ?> <label style="color: red"> <?php
                                    echo $sfUser->getAttribute('error_message', null);
                                    ?> </label> <?php
                                endif;
                                ?>

                                <div id="terms" class="box_term pointer">
                                    <!-- <input  type="radio"> -->
                                    <input class="pointer" type="checkbox" id="myCheckbox" name="terms_and_conditions"
                                           value="1" required oninvalid="this.setCustomValidity('Acepto los términos y condiciones')"
                                           onchange="setCustomValidity('')" <label for="myCheckbox"></label>

                                    <div class="box_term_text">
                                        Acepto <span>
                                            <a href="<?php echo $term ?>">
                                                términos y condiciones
                                            </a>
                                        </span>
                                    </div>
                                </div>

                                <div class="box_button_submit ">
                                    <button class="pointer" type="submit" name="send_msisdn" id="send_msisdn">Ingresar
                                        <img src="/images/extend/beside_live_music/arrow.svg" alt="arrow icon">
                                    </button>

                                </div>

                            <?php else : ?>
                                <p>¡Error del sistema, por favor, inténtalo de nuevo!</p>
                                <a href="<?php echo url_for2('cancel', array('charged' => $formCheckout->getDefault('charged'))) ?>" class="link-cancel">
                                    <button class="pointer" type="button" id="send_msisdn">Atrás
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