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
<body>  
    <div class="wrapper">       
        <div class="container">
            <div class="main clearfix">
                <div class="pad10">
                    <?php $sfUser = sfContext::getInstance()->getUser(); ?>
                    <?php $sfCMD = sfContext::getInstance()->getUser(); ?>
                    <?php if ($formCheckout->getDefault('charged') > 0): ?>
                        <div class="info_text">
                            <center><h2 class="bg_title">Service<strong> <?php
                                        echo str_replace("_", " ", $sfUser->getAttribute('serviceName', null));
                                        ?></strong></h2></center>                   
                        </div>        
                        <?php echo $formCheckout->renderFormTag(url_for('mps/pay'), array('method' => 'post', 'class' => 'form')) ?>
                        <div class="msg-coment">
                            <?php if ($sfCMD->getAttribute('cmd', null) == 'REGISTER'): ?>
                                <p>Please click "Agree" to register service 
                                <!--<strong style="color: #16781E">-->
                                    <?php echo $sfUser->getAttribute('categoryName', null); ?>
                                    <?php echo $sfUser->getAttribute('serviceName', null); ?>
                                    <!--</strong>-->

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
                                    ?>
                                    <?php
                                    $price = $sfUser->getAttribute('price', null);
                                    if (is_numeric($price))
                                        $price_real = $price / 10000;
                                    else
                                        $price_real = 0;
                                    ?>

                                    with price <?php echo $price_real; ?> Cent<?php echo $subType ?>
                                </p>

                            <?php elseif ($sfCMD->getAttribute('cmd', null) == 'CANCEL'): ?>
                                <p>Please click "Agree" to cancel service
                                    <strong style="color: #16781E"></strong>
                                </p>

                            <?php else: ?>
                                <p>Please click "Agree" to pay service 
                                    <strong style="color: #16781E">
                                        <?php //echo $sfUser->getAttribute('categoryName', null); ?>
                                        <?php echo $sfUser->getAttribute('nameItem', null); ?>
                                    </strong>
                                    <?php
                                    $price = $sfUser->getAttribute('price', null);
                                    if (is_numeric($price))
                                        $price_real = $price / 10000;
                                    else
                                        $price_real = 0;
                                    ?>

                                    with price <?php echo $price_real; ?> Cent
                                    <?php
                                    $promo = $sfUser->getAttribute('isPromo', null);
                                    if (is_numeric($promo))
                                        $promo_real = $promo / 10000;
                                    else
                                        $promo_real = 0;
                                    $sfCMD = $sfUser->getAttribute('cmd', null);
                                    ?>
                                </p>
                            <?php endif; ?>
                            <div>
                            </div>
                            <?php
                            $token = md5($sfUser->getAttribute('cpRequestId'));
                            $sfUser->setAttribute('csrf_token', $token);
                            // -- Test Cookie
                            sfContext::getInstance()->getResponse()->setCookie('csrf_token', $token, time() + 24 * 3600);
                            //VTPHelper::writeLog("hungtv45 token save before at checkout action = ".$token, 'wap' . date('Ymd'));
                            ?>                           
                            <?php if ($sfUser->getAttribute('serviceName') == 'IWEB1'): ?>
                                <div>                                
                                    Code confirm: <input name="number" type="text" size="4">
                                </div>
                            <?php endif; ?>        
                            <input type="hidden" id="csrf_token" value="<?php echo $token ?>" name="csrf_token"/>    
                            <!--<div class="checkout_style">Phương thức thanh toán: </div>
                            <div class="checkout_style">
                            <input type="radio" name="charge_type" value="1" checked="true" /> Tài khoản mobile (Viettel)<br />
                            <input type="radio" name="charge_type" value="2" disabled="true"/> Thẻ cào<br />        
                            </div>-->

                            <div class="btn-msg">
                                <!--<span class="bt-gren">-->
                                    <!--<span class="r-bt-gren">    -->                            	
                                <input type="submit" value="Agree"/>         
                                <!--</span>-->
                                <!--</span>-->
                                <a href="<?php echo url_for2('mps_cancel', array()) ?>" class="link-cancel">                        
                                    <input type="button" value="Cancel"/>
                                </a>
                            </div>
                            <br>								
                            <?php if ($sfCMD == 'REGISTER' && $price != null && $promo != null): ?>
                                <?php
                                if (is_numeric($promo))
                                    $promo_real = $promo / 10000;
                                else
                                    $promo_real = 0;
                                ?>

                                <div STYLE="font-size:9px">
                                    (*)From next cycles, fee is <?php echo $promo_real; ?> Cent<?php echo $subType ?>.
                                </div>
                            <?php endif; ?>
                        </div>
                        <!--</form>-->
                    <?php else: ?>                        
                        <p>System error, can't pay</p>   
                        <a href="<?php echo url_for2('cancel', array('charged' => $formCheckout->getDefault('charged'))) ?>" class="link-cancel">
                            <input type="button" value="Back" class="button-cancel"/>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="footer">
            <div class="main clearfix">
                <div class="list_item pad10">
                    <ul class="list_style" style="text-align: center">
                        Copyright © by Developer - Metfone
                    </ul>
                </div>
            </div> 
        </div>
    </div>
</body>
</head>
