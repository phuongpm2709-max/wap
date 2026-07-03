<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>MPS Landing page</title>
    <link rel="stylesheet" type="text/css" href="/css/default_vaaa.css"/>
</head>

<body>
<div class="text-header">
Join Educa. Subscription S / 1.80 soles inc VAT daily
</div>
<div id="wrapper">
    <div id="container">

        <section>
            <div class="center">
                <div id="call_to_action">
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
                        <div class="label_pin">Enter PIN sent to your number phone: <?php echo !empty($sfUser->getAttribute('msisdn')) ? '('.$sfUser->getAttribute('msisdn').')' : '' ?></div>
                        <div>
                            <?php
                            if ($sfUser->getAttribute('error_message', null) != null):
                                echo $sfUser->getAttribute('error_message', null);
                            endif;
                            ?>
                        </div>
                        <input type="text" maxlength="6" name="confirm_otp" id="pin" required value=""
                               oninvalid="this.setCustomValidity('Enter PIN sent to your number phone')"
                               oninput="setCustomValidity('')"
                               title="Enter PIN sent to your number phone"/>
                        <input type="hidden" id="csrf_token" value="<?php echo $token ?>" name="csrf_token"/>
                        <button type="submit" name="send_pin" id="send_pin" class="send_pin"
                                value="">Submit
                        </button>
                    <?php else: ?>
                        <p>System error, can't pay</p>
                        <a href="<?php echo url_for2('cancel', array('charged' => $formCheckout->getDefault('charged'))) ?>"
                           class="link-cancel">
                            <input type="button" value="Back" class="button-cancel"/>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </div>
</div>
<div class="text-footer">Welcome to Educa, S / 1.80 soles inc IGV per day. To cancel, send EXIT to 22971.
                The
                Operator is not responsible for the service or advertising.
</div>
</body>

</html>