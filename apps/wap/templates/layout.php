<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
  <head>    
    <?php include_http_metas() ?>
    <?php include_metas() ?>
    <?php include_title() ?>
    <link rel="shortcut icon" href="/favicon.ico" />
    <?php include_stylesheets() ?>
    <?php include_javascripts() ?>
    <meta http-equiv="Content-Type" content="text/html;   <meta content="no-cache" http-equiv="Cache-Control" />
    <meta content="width=device-width; initial-scale=1.0; minimum-scale=1.0; maximum-scale=2.0" name="viewport" />
  </head>
  <body>
    <script language="javascript" type="text/javascript">	
	window.onload = function() {
		if (top.location != location) {
			top.location.href = document.location.href ;
		}
	}
    </script>
    <?php echo $sf_content ?>
  </body>
  <script src="https://www.google.com/recaptcha/api.js?onload=onloadCallback&render=explicit" async defer></script>
  <script>
    var onloadCallback = function() {
      var captchas = document.getElementsByClassName("g-recaptcha");
      for(var i = 0; i < captchas.length; i++) {
        grecaptcha.render(captchas[i], {
          'sitekey' : '6Lds-sYUAAAAADWlVsV_j4OJGho635vPcERD5qrj',
          'callback' : validateRecaptcha
          });
      }
    };
    var validateRecaptcha = function(response) {
      var response = grecaptcha.getResponse();
      if (response.length === 0) {
          document.getElementById('err-recaptcha').innerHTML = 'You need to fill the captcha'
          return false;
      } else {
        document.getElementById('err-recaptcha').innerHTML = ''
          return true;
      }
    };
  </script>
</html>
