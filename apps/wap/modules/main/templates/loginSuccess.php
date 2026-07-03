<body>
    <div class="wrapper">       
        <div class="container">
            <div class="main clearfix">
                <div class="pad10">
                    <?php $sfUser = sfContext::getInstance()->getUser(); ?>                    
                    <div class="info_text">
                        <h2 class="bg_title">Công ty<strong> <?php echo $sfUser->getAttribute('providerName', null); ?></strong></h2>                    
                    </div>        
                    <?php echo $formCheckout->renderFormTag(url_for('main/login'), array('method' => 'post', 'class' => 'form')) ?>
                    <div class="msg-coment">                        
                        <?php
                        $token = sha1($formCheckout->getCSRFToken() . strtotime("now"));
                        $sfUser->setAttribute('csrf_token', $token);
                        // -- Test Cookie
                        sfContext::getInstance()->getResponse()->setCookie('mps_csrf_token', $token, time() + 24 * 3600);
                        ?>
                        <input type="hidden" id="csrf_token" value="<?php echo $token ?>" name="csrf_token"/>    
                        <div class="checkout_style">Login information</div>
                        <div class="checkout_style">
                                <input type="radio" name="charge_type" value="1" checked="true" /> 1 - basic account (Lumitel)  <br />
                            <!--<input type="radio" name="charge_type" value="2" disabled="true"/> Thẻ cào<br />-->        
                        </div>
                        <div class="btn-msg">
                            <span class="bt-gren">
                                <span class="r-bt-gren">                                	
                                    <input type="submit" value="Đăng nhập"/>         
                                </span>
                            </span>
                            <span class="bt-orage">
                                <span class="r-bt-orage" style="width: 59px;">                    
                                    <a href="<?php echo url_for2('mps_cancel', array()) ?>" class="link-cancel">                        
                                        <strong>Back</strong>
                                    </a>
                                </span>
                            </span>
                        </div>
                    </div>
                    </form>                    
                </div>
            </div>
        </div>
        <div class="footer">
            <div class="main clearfix">
                <div class="list_item pad10">
                    <ul class="list_style" style="text-align: center">
                        Copyright © by Lumitel                         	
                    </ul>
                </div>
            </div>
        </div>
    </div>
</body>