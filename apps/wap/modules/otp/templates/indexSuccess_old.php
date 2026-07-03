<body>
    <div class="wrapper">       
        <div class="container">
            <div class="main clearfix">
                <div class="pad10">
                    <?php $sfUser = sfContext::getInstance()->getUser(); ?>
                    <?php if ($formCheckout->getDefault('charged') > 0): ?>
                        <div class="info_text">
                            <h2 class="bg_title">Service<strong> <?php echo $sfUser->getAttribute('serviceName', null); ?></strong> - <?php echo $sfUser->getAttribute('subServiceName', null) ?></h2>                    
                        </div>        
                        <?php echo $formCheckout->renderFormTag(url_for('mps/pay'), array('method' => 'post', 'class' => 'form')) ?>
                        <div class="msg-coment">
                            <p>Bạn có đồng ý thanh toán 
                                <strong style="color: #16781E">
                                    <?php //echo $sfUser->getAttribute('categoryName', null); ?>
                                    <?php echo $sfUser->getAttribute('nameItem', null); ?>
                                </strong>
                                <b><?php //echo $sfUser->getAttribute('item', null); ?></b> ?
                            </p>                
                            <div>Giá <strong><?php echo $sfUser->getAttribute('price', null); ?> VNĐ</strong>                                
                            </div>
                            <?php
                            $token = sha1($formCheckout->getCSRFToken() . strtotime("now"));
                            $sfUser->setAttribute('csrf_token', $token);
                            // -- Test Cookie
                            sfContext::getInstance()->getResponse()->setCookie('csrf_token', $token, time() + 24 * 3600);
                            
                            //luu sess
                            $sessFile = "sess/mcap_".$token.".txt";
                            $fh = fopen($sessFile, 'w+') or die("can't open file");;
                            fwrite($fh, $sfUser->getAttribute('subServiceName').":".$sfUser->getAttribute('encrypted'));
                            fclose($fh);
                            
                            ?>
                            <?php echo $formCheckout['captcha'] ?>
                            <?php if (($sfUser->getAttribute('captcha') > 0)
                                    || $sfUser->getAttribute('providerName') == 'IWEB'): ?>  
                                <div>                                
                                    Mã xác nhận: <input name="number" type="text" size="4">                                
                                    <!--
                                <img src="/captcha.php?m=<?php echo urlencode($sfUser->getAttribute('encrypted')) ?>" 
                                     style="margin: 0px 0px -10px 5px; height: 30px; width: 70px;"/>                                
                                -->
                                <img src="/cryptographp.php?cfg=0&m=<?php echo urlencode($token) ?>&<?php echo SID ?>" 
                                     style="margin: 0px 0px -10px 5px; height: 30px; width: 100px;"/>                                                                
                                </div>
                                <?php
                                if ($sfUser->getAttribute('err_captcha') > 0)
                                    echo '<div class="error-msg">Mã xác nhận không hợp lệ</div>';
                                ?>
                            <?php endif; ?>
                            <input type="hidden" id="csrf_token" value="<?php echo $token ?>" name="csrf_token"/>    
<!--                            <div class="checkout_style">Phương thức thanh toán: </div>-->
                                <div class="checkout_style">Payment channel: </div>
                            <div class="checkout_style">
                                <!--<input type="radio" name="charge_type" value="1" checked="true" /> Tài khoản mobile (Lumitel)<br />-->
                                <input type="radio" name="charge_type" value="1" checked="true" /> 1 - basic account (Lumitel)  <br />
                            </div>
                            <div class="btn-msg">
                                <span class="bt-gren">
                                    <span class="r-bt-gren">                                	
                                        <input type="submit" value="Đồng ý"/>         
                                    </span>
                                </span>
                                <span class="bt-orage">
                                    <span class="r-bt-orage" style="width: 59px;">                    
                                        <a href="<?php echo url_for2('mps_cancel', array()) ?>" class="link-cancel">                        
                                            <!--<strong>Hủy bỏ</strong>-->
                                            <strong>Cancel</strong>
                                        </a>
                                    </span>
                                </span>
                            </div>
                        </div>

                        </form>
                    <?php else: ?>
                        <p>Hệ thống lỗi, không thể thanh toán</p>   
                        <a href="<?php echo url_for2('cancel', array('charged' => $formCheckout->getDefault('charged'))) ?>" class="link-cancel">
                            <input type="button" value="Quay lại" class="button-cancel"/>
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