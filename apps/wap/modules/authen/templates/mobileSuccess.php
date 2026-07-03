<?php $sfUser = sfContext::getInstance()->getUser(); ?>
<p>- MSISDN: <b><?php echo $sfUser->getAttribute('mobile', null); ?></b></p>
<p>- USER_AGENT: <b><?php echo $sfUser->getAttribute('userAgent', null); ?></b></p>
<p>- IP_CLIENT: <b><?php echo $sfUser->getAttribute('ipClient', null); ?></b></p>
<p>- HTTP_X-Forwarded-For: <b><?php echo $sfUser->getAttribute('httpForward', null); ?></b></p>