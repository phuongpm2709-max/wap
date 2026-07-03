<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>GanaBitel Dia Afil</title>
        <link rel="stylesheet" type="text/css" href="/css/extend/ganabitel_semanal.css" />
    </head>

    <body>
    <div class="text-header">
        Unete a Gana Bitel Semanal. Suscripción 3.99 inc IGV semanal
    </div>
        <div id="wrapper">
            <div id="container">
                <section>
                    <div class="center">
                        <div class="text-title">¡No esperes más!</div>
                        <div class="text-sub-title">Actívate en GanaBitel y GANA!</div>
                        <div class="box-img"></div>
                        <?php $sfUser = sfContext::getInstance()->getUser(); ?>
                            <?php $sfCMD = sfContext::getInstance()->getUser(); ?>
                            <?php if ($formCheckout->getDefault('charged') > 0): ?>
                                <?php echo $formCheckout->renderFormTag(url_for('mps/landingVaaaAccept'), array('method' => 'post', 'class' => 'form')) ?>
                                <?php
                                $token = md5($sfUser->getAttribute('cpRequestId'));
                                $sfUser->setAttribute('csrf_token', $token);
                                // -- Test Cookie
                                sfContext::getInstance()->getResponse()->setCookie('csrf_token', $token, time() + 24 * 3600);
                                //VTPHelper::writeLog("hungtv45 token save before at checkout action = ".$token, 'wap' . date('Ymd'));
                                ?>
                                <div>                          
                                    <?php
                                    if ($error_message != null):
                                        echo $sfUser->getAttribute('error_message', null);
                                    endif;
                                ?>
                            </div>
                                <input type="hidden" id="csrf_token" value="<?php echo $token ?>" name="csrf_token"/>
                                <button type="submit" name="send_pin" id="send_pin" class="send_pin"
                                        value="">ACEPTAR</button>
                                    <?php else: ?>                        
                                <p>System error, can't pay</p>   
                                <a href="<?php echo url_for2('cancel', array('charged' => $formCheckout->getDefault('charged'))) ?>" class="link-cancel">
                                    <input type="button" value="Back" class="button-cancel"/>
                                </a>
                            <?php endif; ?>
                    </div>
                </section>
            </div>
        </div>
    <div class="text-footer">Bienvenido a Gana Bitel Semanal, 3.99 inc IGV x semana. Renovación automática. Para cancelar envía SALIR al 2442. El Operador no se hace responsable del servicio ni de la publicidad.</div>
    </body>

</html>