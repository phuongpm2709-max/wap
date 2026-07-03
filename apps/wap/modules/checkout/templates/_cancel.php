<?php if ($step > 0){
    $step = -2;
}else{
    $step = -4;
}
?>
<body onload="history.go(<?php echo $step?>)"></body>