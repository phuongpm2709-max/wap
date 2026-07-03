<?PHP
echo '<script language="javascript" type="text/javascript">

	window.onload = function() {
		if (top.location != location) {
			top.location.href = document.location.href ;
		}
	}

</script>';
?>
<head>
    <?php
    header('X-Frame-Options: DENY');
    ?>
    <!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>GanaBitel Dia Afil</title>
        <link rel="stylesheet" type="text/css" href="/css/extend/playon_games_daily.css" />
    </head>

    <body>
<div class="text-header">
    Unete a Gana Bitel. Suscripción 1.59 inc IGV diario
</div>
        <div id="wrapper">
            <div id="container">
                <section>
                    <div class="center">
                        <div class="text-title">¡Usa tus apps favoritas,</div>
                        <div class="text-sub-title">suma puntos y gana!</div>
                        <div class="box-img"></div>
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
                            <div class="label_pin">Ingresa el PIN enviado a tu cel:</div>
                            <div>                          
                                <?php
                                if ($error_message != null):
                                    echo $sfUser->getAttribute('error_message', null);
                                endif;
                                ?>
                            </div>
                            <input type="text" maxlength="6" name="confirm_otp" id="pin" required value=""
                                       oninvalid="this.setCustomValidity('Ingresa tu número celular')"
                                       oninput="setCustomValidity('')" 
                                       title="Ingresa tu número celular" />
                            <input type="hidden" id="csrf_token" value="<?php echo $token ?>" name="csrf_token"/>
                            <button type="submit" name="send_pin" id="send_pin" class="send_pin"
                                    value="">Enviar</button>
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
<div class="text-footer">Bienvenido a Gana Bitel, 1.59 inc IGV x día. Para cancelar envía SALIR al 2442. El Operador no se hace responsable del servicio ni de la publicidad.</div>
    </body>

</html>