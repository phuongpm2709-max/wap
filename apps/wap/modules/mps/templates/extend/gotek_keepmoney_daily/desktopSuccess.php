<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Keep Money</title>
    <link media="all" type="text/css" rel="stylesheet" href="/css/bootstrap.min.css">
    <link media="all" type="text/css" rel="stylesheet" href="/css/extend/keepmoney.css">
</head>
<body>
<header class="header">
    <div class="container">
        <a href="#default" class="">
            <img src="/images/extend/keepmoney/logo.png"/>
        </a>
    </div>
</header>
<main class="main home-page">
    <div class="home-header-body">
        <div class="title">
            <span>Keep Money</span>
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
                <?php echo $formCheckout->renderFormTag(url_for('mps/landingSms'), array('method' => 'post', 'class' => 'form')) ?>
                <div class="label_msisdn">Enter your cell number:</div>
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
                       oninvalid="this.setCustomValidity('Enter your cell number')"
                       oninput="setCustomValidity('')"
                       title="Enter your cell number"/>
                <div id="terms">
                    <label for="terms_and_conditions">
                        <input type="checkbox" name="terms_and_conditions" id="terms_and_conditions"
                               value="1" required
                               oninvalid="this.setCustomValidity('I accept Terms and Conditions')"
                               onchange="setCustomValidity('')"
                               title="I accept Terms and Conditions"/>
                        <span id="openerDialogTyC">I accept Terms and Conditions
                                    </span>
                    </label>
                </div>
                <?php if ($sfUser->getAttribute('captcha', null) == '1'): ?>
                    <div id="bt-recaptcha" class="g-recaptcha"></div>
                    <div id="err-recaptcha"></div>
                <?php endif; ?>
                <input type="submit" name="send_msisdn" id="send_msisdn" class="send_msisdn"
                       value="Submit"/>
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
        Keep Money @ 2019
    </div>
</footer>
</body>
</html>