<?php $sfUser = sfContext::getInstance()->getUser();?>
<body onload="history.go(<?php echo $sfUser->getAttribute('step', null)?>)"></body>