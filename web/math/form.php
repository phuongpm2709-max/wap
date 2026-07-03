<?php
session_start();
?>
<script type="text/javascript">
function refresh()
{
    var ran=Math.floor(Math.random()*10);
    var path=document.getElementById("imgsrc").src;
    document.getElementById("imgsrc").src=path+"?rand="+ran;
}
</script>

<form name="form1" method="post" action="validate.php">
<table border="1" width="380" align="center" cellspacing="2" cellpadding="2" bgcolor="#BEBEBE"><tr><td>
<table bgcolor="#BEBEBE" align="center">
<tr> 
	<td align=center><img id="imgsrc" src="captcha.php" align="absmiddle">&nbsp;&nbsp;<img src="refresh.gif" align="absmiddle" onClick="javascript:refresh();"><a style="color: green; font-size: 10px; text-decoration: none;" href="http://www.hscripts.com">H</a></td>
	<td><input name="number" type="text" size="5"></td>
</tr>
<td align="center">
<input name="Submit" type="submit" value="Submit"></td> </tr>
</table>

</td></tr></table>
</form>
