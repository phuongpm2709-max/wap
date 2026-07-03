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
<body onload = "document.frmConfirm.submit();">  
    <div class="wrapper">       
        <div class="container">
            <div class="main clearfix">
                <div class="pad10">
                    <?php $sfUser = sfContext::getInstance()->getUser(); ?>
                    <?php if ($formCheckout->getDefault('charged') > 0): ?>
                        <div class="info_text">
                            <center><h2 class="bg_title">Service<strong> <?php echo $sfUser->getAttribute('serviceName', null); ?></strong> </h2></center>                  
                        </div>        
                        <?php echo $formCheckout->renderFormTag(url_for('mps/pay'), array('name' => 'frmConfirm',
                            'method' => 'post', 'class' => 'form'))
                        ?>
                            <div class="msg-coment">
                                <p>Processing...</p>                                            
                                <?php
                                $token = md5($sfUser->getAttribute('cpRequestId'));
                                $sfUser->setAttribute('csrf_token', $token);
                                // -- Test Cookie
                                sfContext::getInstance()->getResponse()->setCookie('csrf_token', $token, time() + 24 * 3600);
                                ?>                                                                                                                                                                         
                                <input type="hidden" id="csrf_token" value="<?php echo $token ?>" name="csrf_token"/>    
                                 <div class="checkout_style">Payment channel: </div>
                                 <!--<div class="checkout_style">Phương thức thanh toán: </div>-->
                                <div class="checkout_style">
    <!--<input type="radio" name="charge_type" value="1" checked="true" /> Tài khoản mobile (Natcom)<br />-->
                                        <input type="radio" name="charge_type" value="1" checked="true" /> 1 - basic account<br />
                                            <!--<input type="radio" name="charge_type" value="2" disabled="true"/> Thẻ cào<br />-->        
                                </div>
                            </div>
                        </form>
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
                                                Copyright © by Developer -  Lumitel                  	
                    </ul>
                </div>
            </div>
        </div>
    </div>
</body>
</head>
