<form name="form1" method="post" action="form.php">
<div align="center">
<input name="Submit" type="submit" value="back"></div>
</form>
<div align="center">
<?php
@session_start();
$key=$_SESSION['result'];
$imag = $_POST['number'];
//echo "$key=======$imag";
if($imag==$key)			
{
   echo ("Verification success");
}
else{
      echo "You have entered wrong verification code!!<br> 
		Please go back and enter proper value.";}
?>
</div>
