READ ME:
********

This software is developed and copyrighted by HIOX Softwares.
This is given under The GNU General Public License (GPL).
The version is HMCI_1.0.

Features:
==========
a) Math-Captcha can be used randomly for checking human authentication in web form submission.
b) Random and Simple Math-Captcha can be displayed by using number and operators with operator precedance.
c) You can validate the form by using the Math-Captcha verification tool.
d) Just Download for free and Use it.


Installation:
=============
Please take 5 minutes time and read installation instructions carefully and
completely! This will ensure a proper and easy installation.

a) Unzip HMCI_1_0.zip, to extract the files to the folder HMCI_1_0\HMCI
b) You will get the files captcha.php, form.php, refresh.gif and
validation.php

Embedding the script:
a) Just copy and paste the following code in the script page where you want
the captcha image verification tool to be displayed.
	<?php
	  include "./HMCI/captcha.php";
	?>
			OR 
	<img src="./HMCI/captcha.php">

b) To customize your form, add this script in your form.
	<form method="post" action="./HMCI/validate.php">
	 User authentication image
	   <img src="./HMCI/captcha.php">
	   Enter result:<input type="text" name="number">
	</form>

What you can do for us:
If you use HIOX Software’s free scripts or any portion of the code, a link to
Hscripts.com will be on your website. We believe it is a fair trade for a free
script/code. Please don’t remove the link. It will of great help to us.


Releases:
==========
Release Date HMCI_1.0 : 09-02-2009.

On any suggestions mail to us at support@hscripts.com

Visit us at http://www.hscripts.com
Visit us at http://www.hioxindia.com
