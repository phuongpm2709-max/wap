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
    <link rel="stylesheet" type="text/css" href="/css/landing-metfone.css" />
    <link rel="stylesheet" type="text/css" href="/css/font-awesome.min.css" />
</head>

<body>
    <div id="wrapper">
        <?php $sfUser = sfContext::getInstance()->getUser(); ?>
        <?php
        $sfCMD = sfContext::getInstance()->getUser();
        $token = md5($sfUser->getAttribute('cpRequestId'));
        $sfUser->setAttribute('csrf_token', $token);
        // -- Test Cookie
        sfContext::getInstance()->getResponse()->setCookie('csrf_token', $token, time() + 24 * 3600);
        ?>

        <?php if ($formCheckout->getDefault('charged') > 0): ?>
            <div class="bt-head">
                <div class="w90">
                    <div class="float-left">
                        <img src="/images/logo-metfone.png" alt="">
                    </div>
                </div>
            </div>
            <div id="container">
                <section>
                    <div class="center">
                        <div id="call_to_action">
                            <div class="text-title">
                                <?php
//                        echo str_replace("_", " ", $sfUser->getAttribute('subServiceName', null)); 
                                echo str_replace("_", " ", $sfUser->getAttribute('SOFTNAME', null));
                                ?>
                            </div>
                            <?php echo $formCheckout->renderFormTag(url_for('mps/landingVaaaConfirm'), array('method' => 'post', 'class' => 'form')) ?>
                            <input type="hidden" id="csrf_token" value="<?php echo $token ?>" name="csrf_token"/>
                            <?php
                            if ($sfUser->getAttribute('error_message', null) != null):
                                ?> <p style="color: red"> <?php
                                echo $sfUser->getAttribute('error_message', null);
                                ?> </p> <?php
                            endif;

                            $tmpmsisdn = $sfUser->getAttribute('msisdn', null);
                            ?>
                            <div id="terms">
                                <label for="terms_and_conditions">
                                    <input type="checkbox" name="terms_and_conditions" id="terms_and_conditions" value="1" required
                                           oninvalid="this.setCustomValidity('Acepto Términos y Condiciones')"
                                           onchange="setCustomValidity('')"
                                           title="Acepto Términos y Condiciones"/>
                                    <span id="openerDialogTyC">Acepto Términos y Condiciones
                                    </span>
                                </label>
                            </div
                            <button type="submit" name="send_msisdn" id="send_msisdn" class="send_msisdn"
                                    value="">SUSCRIBETE</button>
                                <?php else: ?>
                            <p>System error, can't pay</p>
                            <a href="<?php echo url_for2('cancel', array('charged' => $formCheckout->getDefault('charged'))) ?>" class="link-cancel">
                                <input type="button" value="Back" class="button-cancel"/>
                            </a>
                        <?php endif; ?>
                    </div>
            </section>
        </div>
        <div class="footer">
            <div class="container">
                <div class="w80">
                    <div class="logo-footer">
                        <img src="/images/logo-metfone.png" alt="">
                    </div>
                    <div class="social-link">
                        <ul>
                            <li>
                                <span class="fa-stack fa-lg">
                                    <i class="fa fa-phone-square fa-stack-2x fa-inverse"></i>
                                </span>
                                <span class="text">HOTLINE 1777</span>
                            </li>

                            <li>
                                <span class="fa-stack fa-lg">
                                    <i class="fa fa-facebook-square fa-stack-2x fa-inverse"></i>
                                </span>
                                <span class="text">/metfone.closer</span>
                            </li>

                            <li>
                                <span class="fa-stack fa-lg">
                                    <i class="fa fa-globe fa-stack-2x fa-inverse"></i>
                                </span>
                                <span class="text">www.metfone.com.kh</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</head>
