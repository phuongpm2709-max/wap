<script language="javascript" type="text/javascript">

	window.onload = function() {
		if (top.location != location) {
			top.location.href = document.location.href ;
		}
	}
</script>
<?php
header('X-Frame-Options: DENY');
?>
<body>
    <div class="wrapper">       
        <div class="container">
            <div class="main clearfix">
                <div class="pad10">
                    <?php $sfUser = sfContext::getInstance()->getUser(); ?>
                    <?php if ($formCheckout->getDefault('cp_id') > 0): ?>
                        <div class="info_text">
                            <h2 class="bg_title">Company <strong><?php echo $sfUser->getAttribute('nameTrade', null); ?></strong></h2>                    
                        </div>        
                        <?php echo $formCheckout->renderFormTag(url_for('checkout/pay?id=' . $formCheckout->getDefault('cp_id')), array('method' => 'post', 'class' => 'form')) ?>
                        <div class="msg-coment">
                            <p>You agree payment
                                <strong style="color: #16781E">
                                    <?php //echo $sfUser->getAttribute('categoryName', null); ?>
                                    <?php echo $sfUser->getAttribute('nameItem', null); ?>
                                </strong>
                                <b><?php //echo $sfUser->getAttribute('item', null);   ?></b> ?
                            </p>                
                            <div>Price <strong><?php echo $sfUser->getAttribute('amount', null); ?> VNĐ</strong>                                
                            </div>
                            <?php
                            $token = sha1($formCheckout->getCSRFToken() . strtotime("now"));
                            $sfUser->setAttribute('csrf_token', $token);
                            // -- Test Cookie                           
                            sfContext::getInstance()->getResponse()->setCookie('csrf_token', $token, time() + 24 * 3600);  
			    VTPHelper::writeLog("token save before at checkout action = ".$token, 'wap' . date('Ymd'));
                            
                            //luu sess
                            $sessFile = "sess/mcap_".$token.".txt";
                            $fh = fopen($sessFile, 'w+') or die("can't open file");
                            fwrite($fh, $sfUser->getAttribute('cpCode').":".$sfUser->getAttribute('encrypted'));
                            fclose($fh);
                            
                            ?>                             
                            <div>                                
                                Code confirm: <input name="number" type="text" size="4">                                                            
                                <!--
                                <img src="/captcha.php?m=<?php echo urlencode($sfUser->getAttribute('encrypted')) ?>" 
                                     style="margin: 0px 0px -10px 5px; height: 30px; width: 70px;"/>                                
                                -->
                                <img src="/cryptographp.php?cfg=0&m=<?php echo urlencode($token) ?>&<?php echo SID ?>" 
                                     style="margin: 0px 0px -10px 5px; height: 30px; width: 100px;"/>                                                                

                            </div>
                            <?php
                            if ($sfUser->getAttribute('err_captcha') > 0)
                                echo '<div class="error-msg">Code confirm false </div>';
                            ?>                           
                            <input type="hidden" id="csrf_token" value="<?php echo $token ?>" name="csrf_token"/>    
                            <!--<div class="checkout_style">Phương thức thanh toán: </div>-->
                            <div class="checkout_style">Payment channel: </div>
                            <div class="checkout_style">
                                <!--<input type="radio" name="charge_type" value="1" checked="true" /> Tài khoản mobile (Natcom)<br />-->
                                <input type="radio" name="charge_type" value="1" checked="true" /> 1 - basic account (Lumitel)  <br />
    <!--                                <input type="radio" name="charge_type" value="2" disabled="true"/> Thẻ cào<br />        -->
                            </div>
                            <div class="btn-msg">
                                <span class="bt-gren">
                                    <span class="r-bt-gren">                                	
                                        <input type="submit" value="Agree"/>         
                                    </span>
                                </span>
                                <span class="bt-orage">
                                    <span class="r-bt-orage" style="width: 59px;">                    
                                        <a href="<?php echo url_for2('cancel', array('id' => $formCheckout->getDefault('cp_id'))) ?>" class="link-cancel">                        
                                            <strong>Cancel</strong>
                                        </a>
                                    </span>
                                </span>
                            </div>
                        </div>

                        </form>
                    <?php else: ?>
                        <p>System payment error</p>   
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
                        <!--                        Copyright © by VAS - Lumitel Telecom                   	-->                        
                    </ul>
                </div>
            </div>
        </div>
    </div>
</body>
