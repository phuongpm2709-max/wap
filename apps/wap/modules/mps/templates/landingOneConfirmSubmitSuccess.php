<?PHP
echo '<script language="javascript" type="text/javascript">

	window.onload = function() {
		if (top.location != location) {
			top.location.href = document.location.href ;
		}
	}

</script>';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>MOVITEL</title>
    <link media="all" type="text/css" rel="stylesheet" href="/css/bootstrap.min.css">
    <link media="all" type="text/css" rel="stylesheet" href="/css/extend/movitel.css">
</head>
<body>
<header class="header">
    <div class="container">
        <a href="/" class="">
            <img src="/images/extend/movitel/logo.png"/>
        </a>
    </div>
</header>
<main class="main home-page">
    <?php $sfUser = sfContext::getInstance()->getUser(); ?>
    <?php
    $sfCMD = sfContext::getInstance()->getUser();
    $token = md5($sfUser->getAttribute('cpRequestId'));
    $sfUser->setAttribute('csrf_token', $token);
    // -- Test Cookie
    sfContext::getInstance()->getResponse()->setCookie('csrf_token', $token, time() + 24 * 3600);
    ?>

    <div class="home-header-body">
        <div class="title">
            <span>
                <?php
                $price = $sfUser->getAttribute('price', null);
                if (is_numeric($price))
                    $price_real = $price / 10000;
                else
                    $price_real = 0;
                echo str_replace("_", " ", $sfUser->getAttribute('softName', null));; ?>
                        <br>
                        <?php
                        $subType = $sfUser->getAttribute('subsType', null);
                        if ($subType == '1') {
                            $subType = '/day';
                        } else
                            if ($subType == '2') {
                                $subType = '/week';
                            } else
                                if ($subType == '3') {
                                    $subType = '/month';
                                } else {
                                    $subType = '';
                                }
                        if ($sfCMD->getAttribute('cmd', null) == 'REGISTER') {
                            echo ' ' . $price_real . ' (cents)' . $subType;
                        }
                        ?>
            </span>
        </div>
        <div class="call-to-action">

            <?php if ($formCheckout->getDefault('charged') > 0): ?>
                <?php echo $formCheckout->renderFormTag(url_for('mps/landingOneConfirmSubmit'), array('method' => 'post', 'class' => 'form')) ?>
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
        <img src="/images/extend/movitel/logo4.png">
        Movitel S.A -
        Direitos Autorais © Todos Direitos Reservados.
    </div>
</footer>
</body>
</html>
