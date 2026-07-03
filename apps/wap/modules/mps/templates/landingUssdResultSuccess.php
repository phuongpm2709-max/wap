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
        <?php echo $formCheckout->renderFormTag(url_for('mps/landingUssdReturnCP'), array('method' => 'post', 'class' => 'form')) ?>
        <div class="box-noti">
          <input type="hidden" id="url_return" value="<?php echo $sfUser->getAttribute('url_return', null); ?>" name="url_return"/>
          <div class="box-noti__inner">
            <h3 class="box-noti__title">
              <?php echo $sfUser->getAttribute('noti_title', null); ?>
            </h3>
            <div class="box-noti__content">
              <p class="box-noti__des highlight"><?php echo $sfUser->getAttribute('noti_des', null); ?></p>
              <p class="box-noti__des">
                <?php echo $sfUser->getAttribute('noti_detail', null); ?>
              </p>
            </div>
          </div>
          <div class="register-game__btn btn_OK_return">
            <button class="button button--primary" type="submit" name="send_msisdn" id="send_msisdn">
              OK
              <!-- <img src="./images/bg-btn.png" alt="bg-lp" /> -->
            </button>
          </div>
        </div>
      </div>
    </main>
  </body>
</html>
