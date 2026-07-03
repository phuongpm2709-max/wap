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
    <title>Game</title>
    <meta charset="utf-8" />
    <meta name="description" content="Game" />
    <meta name="keywords" content="Game" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, maximum-scale=1, user-scalable=no" />
    <link rel="icon" href="/favicon.ico" />
    <link rel="stylesheet" href="/css/default_landing_ussd.css" />
  </head>
  <body>
    <main class="main">
        <?php $sfUser = sfContext::getInstance()->getUser(); ?>
            <?php
            $sfCMD = sfContext::getInstance()->getUser();
            $token = md5($sfUser->getAttribute('cpRequestId'));
            $sfUser->setAttribute('csrf_token', $token);
            // -- Test Cookie
            sfContext::getInstance()->getResponse()->setCookie('csrf_token', $token, time() + 24 * 3600);
            ?>
      <div class="landing-page">
        <div class="landing-page__bg" style="text-align:center;">
          <!-- <div id="landing_page_bg_ussd" /> -->
          <img src="/images/bg-landing-pc.png" alt="bg-lp" style="height: 97vh;" />
        </div>
        <div class="landing-page__bg landing-page__bg--sp" />
          <!-- <div id="landing_page_bg_ussd--sp" /> -->
          <img src="/images/bg-landing.png" alt="bg-lp-sp" />
        </div>
        <?php echo $formCheckout->renderFormTag(url_for('mps/landingUssdConfirm'), array('method' => 'post', 'class' => 'form')) ?>
        <div class="register-game">
            <input type="hidden" id="csrf_token" value="<?php echo $token ?>" name="csrf_token"/>
          <div class="form-customize">
            <?php
            if ($sfUser->getAttribute('error_message', null) != null):
                ?> <p style="color: red"> <?php
                echo $sfUser->getAttribute('error_message', null);
                ?> </p> <?php
            endif;

            $tmpmsisdn = $sfUser->getAttribute('msisdn', null);
            ?>
            <input class="form-control" maxlength="20" name="confirm_msisdn" id="msisdn" required value="<?php echo $tmpmsisdn ?>" oninvalid="this.setCustomValidity('Enter your phone number')" oninput="setCustomValidity('')" type="text" placeholder="ENTER YOUR PHONE NUMBER" />
          </div>
          <div class="register-game__btn">
            <button class="button button--primary" type="submit" name="send_msisdn" id="send_msisdn">
              Register Now
              <!-- <img src="./images/bg-btn.png" alt="bg-lp" /> -->
            </button>
          </div>
        </div>
      </div>
    </main>
  </body>
</html>