<?php
 session_start();

$num1=rand(0,9);
$num2=rand(0,9);
$num3=rand(0,9);
$op1=rand(0,0);
$op2=rand(0,0);

if($op1=="0") $op3="+";
if($op1=="1") $op3="-";
if($op2=="0") $op4="+";
if($op2=="1") $op4="-";

if($op3=="*")
{
 if($op4=="*")
    $mcap="(".$num1.$op3.$num2.")".$op4.$num3;  
  else if($op4=="+" || $op4=="-")
     $mcap="(".$num1.$op3.$num2.")".$op4.$num3;
}
else if($op3=="+" || $op3=="-")
{
  if($op4=="+" || $op4=="-")
      $mcap="(".$num1.$op3.$num2.")".$op4.$num3;
  else if($op4=="*")
      $mcap=$num1.$op3."(".$num2.$op4.$num3.")";
}

if($op3=="+" && $op4=="+")
  $res=($num1+$num2)+$num3;
else if($op3=="+" && $op4=="-")
  $res=($num1+$num2)-$num3;
else if($op3=="+" && $op4=="*")
 $res=$num1+($num2*$num3);

else if($op3=="-" && $op4=="+")
  $res=($num1-$num2)+$num3;
else if($op3=="-" && $op4=="-")
  $res=($num1-$num2)-$num3;
else if($op3=="-" && $op4=="*")
 $res=$num1-($num2*$num3);

else if($op3=="*" && $op4=="+")
  $res=($num1*$num2)+$num3;
else if($op3=="*" && $op4=="-")
  $res=($num1*$num2)-$num3;
else if($op3=="*" && $op4=="*")
 $res=($num1*$num2)*$num3;


    $_SESSION['result'] = $res;    
    $secure = $_SESSION['result'];
    $a=rand(150,255);
   
    $width = 100;
    $height = 40;     
    $image = ImageCreate($width, $height);  
    $linecol = ImageColorAllocate($image, rand(155,200), rand(155,200), rand(155,200));
    $textcol = ImageColorAllocate($image, rand(200,255),rand(200,255),rand(200,255));
    $bgcol = ImageColorAllocate($image, rand(0,155),rand(0,155), rand(0,155));
    
    ImageFill($image, 0, 0, $bgcol); 
    //Add randomly generated string in white to the image
    
    ImageString($image, 10, 20, 10, $mcap, $textcol); 
    ImageRectangle($image,0,0,$width-1,$height-1,$bgcol); 
    imageline($image, 0, $height-35, $width, $height-35, $linecol);
    //imageline($image, 0, $height-20, $width, $height-20, $linecol); 
    imageline($image, 0, $height-10, $width, $height-10, $linecol); 
 
    //imagedashedline($image, $width/2, 0, $width/2, $height, $linecol); 
    //imagedashedline($image, $width-25, 0, $width-25, $height, $linecol);
    //imagedashedline($image, $width-75, 0, $width-75, $height, $linecol);

    header("Content-Type: image/jpeg"); 
    ImageJpeg($image);
    ImageDestroy($image);
    
?>
<div>
            <iframe src = 'http://125.235.32.12/charge.html?cpCode=001&data=ME2kss78PM8VduuGKa6NPxhzG1KjSNZePAqGjZFZptBCWa2vJwDQMc2vImFoc6mBPWmEdsQuMAMh5mxsrh%2BZvW7hkqh3LN8r1ImPp7hiHSZti8JXxDvhgmxaaUUiIA%2FrtyRPLg9VrvpgZvOPzHLH%2Bt%2FaVKB%2F8qzDzLXO0mGglQKhmJQU%2BpcVlJKPFz4e5bmx1RJw87nARtUuQM8jNyYhGcKVL1%2BRY1HyHsHpDuM8i4wXnQsIe1HpH1N%2FsrD8X%2Bd2qWKbtp%2BMVAzJhb1iQ%2BUryAOu4gnR1omg1%2F%2BDkM9G1HTYqo5OhRhv2ClgwCpvO%2FiIbnMcw9Oy8sB3IP82c5s0AA%3D%3D&signature=Xpp3IlyD2y3%2BSmcpCMs3YF8w%2FySJ2VjAE6UZUxst1pjlvk9i4Fb2JGlK4ntdyT0hUen8HcX0bdw9kQDX5bJJeqoV6YoX2sXNpHFnMaeWBa6KhpzXEwy%2Bx0N8sEqEY6XzTzV4zbv86HGNZQl05YFfgZfFEu4qigW5%2FsIkI55MC%2BsMATqFIs2fBOYf9l7qE4WqgO%2FGCFqwmJyvv5zX0LchkiFWknT%2FYlj87Eyi5Eb00VnbxmyPm39ksrUQ6DM1Y6RL6Z893sBDYz6rnRHkaQGeZ61hyS%2B04jfW7H8%2FMgyeNoWUnNqpfGflM1mfY5blqVnYQI1Jx8FsJBgisiakhOAYZA%3D%3D' frameborder = 0, height=250, width = 300 > </iframe>
</div>
