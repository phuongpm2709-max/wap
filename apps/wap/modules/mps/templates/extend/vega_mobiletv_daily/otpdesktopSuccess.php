<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Accept Mobile TV</title>
    <link media="all" type="text/css" rel="stylesheet" href="/css/extend/mobiletv.css">
</head>
<body>
<header class="header">
    <a href="#" class="">
        <img src="/images/extend/mobiletv/logo.png"/>
    </a>
</header>
<main class="main home-page">
    <div class="home-header-body">
        <div class="title">
            <span>Mobile TV</span>
        </div>
        <div class="call-to-action">
            <?php $sfUser = sfContext::getInstance()->getUser(); ?>
            <?php
            $sfCMD = sfContext::getInstance()->getUser();
            $token = md5($sfUser->getAttribute('cpRequestId'));
            $sfUser->setAttribute('csrf_token', $token);
            // -- Test Cookie
            sfContext::getInstance()->getResponse()->setCookie('csrf_token', $token, time() + 24 * 3600);
            ?>

            <?php if ($formCheckout->getDefault('charged') > 0): ?>
                <?php echo $formCheckout->renderFormTag(url_for('mps/landingOtpSubmit'), array('method' => 'post', 'class' => 'form')) ?>
                <div class="label_pin">Enter the PIN code:</div>
                <?php
                if ($sfUser->getAttribute('error_message', null) != null):
                    ?> <label style="color: red"> <?php
                    echo $sfUser->getAttribute('error_message', null);
                    ?> </label> <?php
                endif;
                $tmpmsisdn = $sfUser->getAttribute('msisdn', null);
                ?>
                <input type="hidden" id="csrf_token" value="<?php echo $token ?>" name="csrf_token"/>
                <input type="text" maxlength="6" name="confirm_otp" id="pin" required value=""
                       oninvalid="this.setCustomValidity('Enter the PIN sent to your cell')"
                       oninput="setCustomValidity('')"
                       title="Enter the PIN sent to your cell"/>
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
</main>
<footer class="footer">
    <div class="copyright">
        © 2018 Viettel Cambodia Pte., Ltd
    </div>
    <div class="footer-address">
        <p> Address: Building #199, Mao Tse Tung Blvd, Sangkat Tuol Svay Prey2, Khan Chamkamon, Phnom Penh, Cambodia</p>
    </div>
    <div class="footer-tel">
        <p>Tel: +855979097097 | Email: vas.vtc@metfone.com.kh</p>
    </div>
</footer>
</body>
</html>