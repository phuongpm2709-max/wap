<div class="wrapper">    
    <div class="container">
        <div class="main clearfix">
            <div class="pad10">
                <?php $sfUser = sfContext::getInstance()->getUser(); ?>                   
                <div class="info_text">
                    <h2 class="bg_title">Thông tin đăng nhập</h2> 
                </div>                      
                <?php echo $formLogin->renderFormTag(url_for('login/submit'), array('method' => 'post', 'class' => 'form')) ?>
                <div class="msg-coment">                             
                    <?php
                    $token = sha1($formLogin->getCSRFToken() . strtotime("now"));
                    $sfUser->setAttribute('csrf_token', $token);
                    // -- Test Cookie
                    sfContext::getInstance()->getResponse()->setCookie('mps_csrf_token', $token, time() + 24 * 3600);
                    ?>
                    <input type="hidden" id="csrf_token" value="<?php echo $token ?>" name="csrf_token"/>                                
                    <div class="input_form">
                        <label>Số điện thoại:</label>
                        <span class="tab"></span>
                        <input type="text" name="msisdn" class="input_login"/>                        
                        <br/>
                        <label>Mật khẩu:</label>
                        <span class="tab"></span><span class="tab"></span>
                        <input type="password" name="password" class="input_login"/>
                    </div> 
                    <div>
                        <?php
                        $error = $sfUser->getAttribute('error', null);
                        if (!MpsString::IsNullOrEmptyString($error)) {
                            echo $error;
                        }
                        ?>                                                            
                    </div>
                    <div class="btn-msg">
                        <span class="bt-gren">
                            <span class="r-bt-gren">                                	
                                <input type="submit" value="Đăng nhập" class="button-cancel"/>         
                            </span>
                        </span>
                        <span class="bt-orage">
                            <span class="r-bt-orage" style="width: 83px;">                    
                                <a href="<?php echo url_for('login/cancel?step=' . $sfUser->getAttribute('step', null)) ?> " class="link-cancel">                        
                                    <strong>Hủy bỏ</strong>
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
                    Copyright © by Developer - Lumitel                        	
                </ul>
            </div>
        </div>
    </div>
</div>