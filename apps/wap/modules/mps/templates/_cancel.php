<?php $sfUser = sfContext::getInstance()->getUser(); ?>
<body onload="history.go(<?php echo $sfUser->getAttribute('step', '-2'); ?>)"></body>
