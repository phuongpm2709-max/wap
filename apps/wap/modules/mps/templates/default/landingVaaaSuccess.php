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
    <div id="wrapper">
        <div id="container">
            <div class="text-header">
                Join Educa. Subscription S / 1.80 soles inc VAT daily
            </div>
            <section>
                <div class="center">
                    <div id="call_to_action">
                        <div class="box">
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
                            <div class="label_msisdn">Enter your phone number:</div>
                            <?php
                            if ($sfUser->getAttribute('error_message', null) != null):
                                ?> <label style="color: red"> <?php
                                echo $sfUser->getAttribute('error_message', null);
                                ?> </label> <?php
                            endif;

                            $tmpmsisdn = $sfUser->getAttribute('msisdn', null);
                            ?>
                            <input type="hidden" id="csrf_token" value="<?php echo $token ?>" name="csrf_token" />
                            <input name="confirm_msisdn" id="msisdn" value="<?php echo $tmpmsisdn ?>" type="text"
                                size="20" required maxlength="20"
                                oninvalid="this.setCustomValidity('Enter your phone number')"
                                oninput="setCustomValidity('')" title="Enter your phone number" />
                            <div id="terms">
                                <label for="terms_and_conditions">
                                    <input type="checkbox" name="terms_and_conditions" id="terms_and_conditions"
                                        value="1" required
                                        oninvalid="this.setCustomValidity('Accept Terms and Conditions')"
                                        onchange="setCustomValidity('')" title="Accept Terms and Conditions" />
                                    <span id="openerDialogTyC"> Accept <a target="_blank"
                                            href="http://educa.edumia.co/terms">Terms and Conditions
                                        </a>
                                    </span>
                                </label>
                            </div>
                            <?php if ($sfUser->getAttribute('captcha', null) == '1'): ?>
                            <div id="bt-recaptcha" class="g-recaptcha"></div>
                            <div id="err-recaptcha"></div>
                            <?php endif; ?>
                            <button type="submit" name="send_msisdn" id="send_msisdn" class="send_msisdn"
                                value="">Submit
                            </button>
                            <?php else: ?>
                            <p>System error, can't pay</p>
                            <a href="<?php echo url_for2('cancel', array('charged' => $formCheckout->getDefault('charged'))) ?>"
                                class="link-cancel">
                                <input type="button" value="Back" class="button-cancel" />
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </section>
            <div class="text-footer">Welcome to Educa, S / 1.80 soles inc IGV per day. To cancel, send EXIT to 22971.
                The
                Operator is not responsible for the service or advertising.
            </div>
        </div>
    </div>
</body>

</html>