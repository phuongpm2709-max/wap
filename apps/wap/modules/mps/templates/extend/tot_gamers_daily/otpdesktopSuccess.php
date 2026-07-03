<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Totalmente Gamer</title>
    <link rel="stylesheet" type="text/css" href="/css/extend/tot_gamers_daily.css" />
</head>

<body>
    <div id="wrapper">
    <div class="text-header">
                Servicio de Suscripción. Precio S/1.29 inc.IGV diarios
            </div>
        <div id="container">
            <section>
                <div id="left"></div>
                <div class="center">
                    <div id="right"></div>
                    <div id="call_to_action">
                    <div class="text-title">JUGAR AHORA</div>
                    <?php $sfUser = sfContext::getInstance()->getUser(); ?>
                            <?php $sfCMD = sfContext::getInstance()->getUser(); ?>
                            <?php if ($formCheckout->getDefault('charged') > 0): ?>
                                <?php echo $formCheckout->renderFormTag(url_for('mps/landingOtpSubmit'), array('method' => 'post', 'class' => 'form')) ?>
                                <?php
                                $token = md5($sfUser->getAttribute('cpRequestId'));
                                $sfUser->setAttribute('csrf_token', $token);
                                // -- Test Cookie
                                sfContext::getInstance()->getResponse()->setCookie('csrf_token', $token, time() + 24 * 3600);
                                //VTPHelper::writeLog("hungtv45 token save before at checkout action = ".$token, 'wap' . date('Ymd'));
                                ?>
                                <div class="label_pin">Ingresa el PIN enviado:</div>
                                <div>                          
                                    <?php
                                    if ($error_message != null):
                                        echo $sfUser->getAttribute('error_message', null);
                                    endif;
                                    ?>
                                </div>
                                <input type="text" maxlength="6" name="confirm_otp" id="pin" required value=""
                                       oninvalid="this.setCustomValidity('Ingresa el PIN enviado')"
                                       oninput="setCustomValidity('')" 
                                       title="Ingresa el PIN enviado" />
                                <input type="hidden" id="csrf_token" value="<?php echo $token ?>" name="csrf_token"/>
                                <button type="submit" name="send_pin" id="send_pin" class="send_pin"
                                        value="">Enviado</button>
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
        <div class="text-footer">Precio S/1.50 inc. IGV diarios. Servicio provisto por Entretenimiento Movil del Peru
            S.A.C. RUC 20543208842. Avenida Alejandro Velasco Astete 2609, Surco, Lima, Perú. Ayuda? sac.pe@3dm.com.co.
            La operadora no es responsable por el servicio.</div>
    </div>
    </div>
</body>

</html>