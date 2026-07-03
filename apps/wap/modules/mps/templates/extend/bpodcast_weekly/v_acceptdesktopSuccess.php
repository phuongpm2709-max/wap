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
                        <tr>
                            <th><p class="content-1">Ahora lo podes ver desde tu celu!</p></th>
                        </tr>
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
                        <?php
                        if ($error_message != null):
                        echo $sfUser->getAttribute('error_message', null);
                        endif;
                        ?>
                        <input type="hidden" id="csrf_token" value="<?php echo $token ?>" name="csrf_token"/>
                        <tr>
                        </tr>
                        <tr>
                            <th><button type="submit" name="send_pin" id="send_pin" class="send_pin"
                                value="">ACEPTAR</button></th>
                        </tr>
                    </table>
                <?php else: ?>
                    <p>System error, can't pay</p>
                    <a href="<?php echo url_for2('cancel', array('charged' => $formCheckout->getDefault('charged'))) ?>"
                       class="link-cancel">
                        <input type="button" value="Back" class="button-cancel"/>
                    </a>
                <?php endif; ?>
            </div>
            <div class="content-right">
                <table class="table-right">
                    <tr>
                        <th><span class="content-3">¡Únete a Bitel Podcast Semanal! <br>
                    Suscripción S/ 1.90 inc. IGV </span><br>
                <div class="line"></div><br></th>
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