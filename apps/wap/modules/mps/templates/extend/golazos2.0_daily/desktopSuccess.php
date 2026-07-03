<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Caras</title>
    <link rel="stylesheet" type="text/css" href="/css/extend/395.css" />
</head>

<body>
    <div id="wrapper">
        <div id="container">
            <div class="text-header">
                    Servicio de suscripción. Precio S/1.80 inc. IGV diarios.
            </div>
            <section>
                <div class="center">
                    <div id="call_to_action">
                    <div class="img-top"></div>
                    <div class="img-box"></div>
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
                            <!--<form action="" method="POST" id="form">-->
                            <div class="label_msisdn">Ingresa YA tu número celular</div>
                            <!--<input type="text" maxlength="20" name="msisdn" id="msisdn" required="required" value="">-->
                            <?php
                            if ($sfUser->getAttribute('error_message', null) != null):
                                ?> <label style="color: red"> <?php
                                echo $sfUser->getAttribute('error_message', null);
                                ?> </label> <?php
                            endif;

                            $tmpmsisdn = $sfUser->getAttribute('msisdn', null);
                            ?>
                            <input type="hidden" id="csrf_token" value="<?php echo $token ?>" name="csrf_token"/>    
                            <input name="confirm_msisdn" id="msisdn" value="<?php echo $tmpmsisdn ?>" type="text" size="20" required maxlength="20"
                                   oninvalid="this.setCustomValidity('Ingresa YA tu número celular')"
                                   oninput="setCustomValidity('')" 
                                   title="Ingresa YA tu número celular" />
                            <div id="terms">
                                <label for="terms_and_conditions">
                                    <input type="checkbox" name="terms_and_conditions" id="terms_and_conditions"
                                           value="1" required 
                                           oninvalid="this.setCustomValidity('Acepto Términos y Condiciones')"
                                           onchange="setCustomValidity('')" 
                                           title="Acepto Términos y Condiciones" />
                                    <span id="openerDialogTyC">Acepto Términos y Condiciones
                                    </span>
                                </label>
                            </div>
                            <?php if($sfUser->getAttribute('captcha', null) == '1'): ?>
                                <div id="bt-recaptcha" class="g-recaptcha"></div>
                                <div id="err-recaptcha"></div>
                            <?php endif; ?>
                             <!--<input type="submit" value="Submit"/>-->   
                            <input type="submit" name="send_msisdn" id="send_msisdn" class="send_msisdn"
                                   value="SOLICÍTALO YA" />
                        <?php else: ?>                        
                            <p>System error, can't pay</p>   
                            <a href="<?php echo url_for2('cancel', array('charged' => $formCheckout->getDefault('charged'))) ?>" class="link-cancel">
                                <input type="button" value="Back" class="button-cancel"/>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
        </div>
        </section>
        <div class="text-footer">Precio S/1.80 inc. IGV diarios. Servicio provisto por Entretenimiento Movil del Peru
            S.A.C. RUC 20543208842. Avenida Alejandro Velasco Astete 2609, Surco, Lima, Perú. Ayuda? sac.pe@3dm.com.co.
            La operadora no es responsable por el servicio.</div>
    </div>
    </div>
</body>

</html>