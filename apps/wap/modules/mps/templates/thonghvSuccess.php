<?php use_helper('I18N') ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?php echo __('landing.title_header');?></title>
    <link rel="stylesheet" type="text/css" href="/css/landing.css" />
</head>

<body>
    <div id="wrapper">
        <div id="container">
            <div class="text-header">
                <?php echo __('landing.text_head')?>
            </div>
            <section>
                <div class="center">
                    <div class="text-title"><?php echo __('landing.text_title')?></div>
                    <div class="text-sub-title"><?php echo __('landing.text_sub_title')?></div>
                    <form action="" method="POST" id="form">
                        <div class="label_msisdn"><?php echo __('landing.label_input_phone')?></div>
                        <input type="text" maxlength="9" name="msisdn" id="msisdn" required="required" value="">
                        <div id="terms">
                            <input type="checkbox" name="terms_and_conditions" id="terms_and_conditions" value="1">
                            <span id="openerDialogTyC">Acepto Terminos y Condiciones</span> 
                        </div>
                        <button type="submit" name="send_msisdn" id="send_msisdn" class="send_msisdn"
                            value=""><?php echo __('landing.label_button')?></button>
                    </form>
                </div>
            </section>
            <div class="text-footer"><?php echo __('landing.text_footer')?></div>
        </div>
    </div>
</body>

</html>