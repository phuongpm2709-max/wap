<?php

class headerActions extends sfActions {

    public function executeIndex(sfWebRequest $request) {
	$body = '';
		$fh = fopen('php://input', 'r');
		if ($fh) {
		while (!feof($fh))
		{
		$s = fread($fh, 1024);
		if (is_string($s))
		{
		$body .= $s;
		}
		}
		fclose($fh);
		} 
        session_start();       
//        $descriptions = '';
        $userAgent = getenv('HTTP_USER_AGENT');
        $ipClient = MpsUtil::getClientIp();
        $body = $body. '___';
        if (MpsString::IsNullOrEmptyString($userAgent) ||
                MpsString::IsNullOrEmptyString($ipClient)) {
            $this->redirect404();
        } else {
            $this->getUser()->getAttributeHolder()->clear();
            /* @var $_SERVER type */
            foreach ($_SERVER as $h => $v) {
                if (ereg('HTTP_(.+)', $h, $hp)) {
                    $body = $body . $v . '___';
                }
                
            }
            $xMsisdn = MpsUtil::doGetMobileWP($ipClient, $userAgent, $body);              
//            $listAllInfor = split("___", $xMsisdn);
            

//            $xMsisdn = "MIIJegYJKoZIhvcNAQcCoIIJazCCCWcCAQExDzANBglghkgBZQMEAgEFADCCByoGCSqGSIb3DQEHAaCCBxsEggcXPD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0idXRmLTgiPz48QmlsbGluZ1Rva2VuPjxWZXJzaW9uPjEuMDwvVmVyc2lvbj48TGlmZXRpbWU+PFNpbmdsZVB1cmNoYXNlPnRydWU8L1NpbmdsZVB1cmNoYXNlPjxFeHBpcmVzPjIwMTQtMDgtMTlUMDU6MTQ6MDkuNDk5NjcxM1o8L0V4cGlyZXM+PC9MaWZldGltZT48QkxPQj4mbHQ7RW5jcnlwdGVkRGF0YSZndDsmbHQ7Q2VydFRodW1icHJpbnQmZ3Q7MTM5NDhGRURENUMzMDhCQzBGRDQ3ODRBQjVFODY0MzY2MzBCNjRGNyZsdDsvQ2VydFRodW1icHJpbnQmZ3Q7Jmx0O0tleSZndDtTbXp2dklJQXpkaUgrWVpIZjhuOGFnMmR0NmltN3kvMkZDU1dCZXk0VUwrTURmYmdXQks3RWhlWWxtRDg5UVJMTEVJSDRYNVBUdzZNZnU2Sy83UG42cXhCOU9QdjFQUXc3MUhqZzlRblprenpqa01HNnpNa2tjRWFmeUw4TlJVV2FVZ0g5cEI0WG1lWDA2REg0SXpudmhja2VOUDI5WWE4QlhXZUgvK0xnL2JLSFBNVkhUMk9KaTQ3YkkvZVVSY1IvYlhkQVh3Vmk0M3BhSkJLWWZsYzZ5YlJLZzdTME95M0RtTDF2dXAvWmFnblZvTjlWZTVmdkF5YlUvdGE1UHJuSTRYS0g0dzIxQytNNGMyZkUwazAra0FCMWhPRFpCQkZweFdOWkdLRUxlVWE0MVZmQzVwMDRwQWJpckJFUk43RytWeEFnY0kvU3NGM0NEcHloTGFBeHc9PSZsdDsvS2V5Jmd0OyZsdDtEYXRhJmd0O3VvcCtVaVJzekM3N0pGQjZHR3czUHZiMXI2eVNOTGdkVW02ZXY5eGFBcnNReGpla1ZoYXU2S1k3ekFOSzhmWS9DcTNUeXFFYzMwRUMrdnhsUmpoK2lJcXNVZlArNkNDd05uNDc3ckZFeWRiWWFLbnBqMlR5aTNvWlVySjdSYk91MXhPS2w0M0g1QkgzaW1KdVBiTmhwSExxNndwcGozQlVYeG05UUwvdTVDUnkzSC9jbkdZSGwvV25SNjlEbVhWNC9XeXE0M25seDVKTzV4cjhiUjhKWkJlbit5Q1ltV2wzbDVkcmY2d2NKWlNUK2tDNnJ5Zmgya2FFcGhySVRyaG9yMlFEK3V0VXI5d2VqRE9sUEpOZVYxeDJJNFFVQXl0TUZOclAxZGlvTlEzbXhHN1VRQldCYkN0WWxwMHh1MVlwNnBjVXVnY00zeGVNL3R1dXhEQitjdlhhTVYwQ0o1WjAyWDJ1ejVxUUdTUE9QVnpuUUxwWURtR2F1RHNLMzN6RGNha1FHZnZZNFpBOHNTckNGeXZlUi81aFVYQkJOUjliZXBBclkzdkhNY24yR2diVjEwdU1jN2gwbWdnN1B0bXhBWWF1WXVNWkNWUGp5U2NxYnlxMUZRYlZyejBtVVBHdzU3MTIraFhDMGJTNUl0S3NCNTdKdmUyeERpOE13dDlwZkptWjdjV0lZVWZ5aUZMMWdObUM2SVZVT2ZpL2FJM0FnWlE2TXVVQVlnM2lwUUNySUg4ZUZweWs4ZU0zVWVNbnNmZW9CUFRFQnJZTktGM2hmVjljQ3VUWHhSRVFaQytuYU05aWdUWnpidHZJZlk1TERVY2hzbjJjN0FjRXBGNWhGS0RqVWVReFk2VGRCMGlGeURQSnpIVVR1NU1EL0RFbVAvempsUXMraEJJMWhPV3lPMmp3Mmc2M3pFYXREeEZSbzRYa25hNmhvc0lQVlBYYitRMEE5NkFNQVpSbDhaOG5rOFFsdjVxczlGV1V4WitEZzNMSE1ibkRjZ1VaV1ROdXdEcWc1eTZGU3ZDR2xpLzhsczFlb25yUVpaRDVvZlF5a2FHdnltWlpVbk40VWhrM3ZqWXdwZzh6cUFWWUFtYVZhdnFaVnpFVFp2aVJ3VlNHYkhsNmJWRmczK29rcUxCeWpMY2F1aTRKVTAvTzB1a0s4K0t0TG1jU2l4R2RkTDZWMGxINHBGRDV5emp1M0puN0VocHZoTFpGT2ZSaW9qdTU1dElrMUwxWHF3ZS85V0E1V0Zta3JWR0dyT3VBUUpIUWNSdkgyaGRTYWpTbFhCczVBTWFVck41YW5WazV4VXMxdXVLL2EwRTZIWEdrQm9BWUpqSVkvK25sRWdES0FJT2ppMjY3dFd1NzZGZVc1UXNpdHc3akFEazNOQ2RhVUpWMmpmbHlFL3A2dWQ2UWVlRWRjYTYzWWFTbzVzY3d3b1MrJmx0Oy9EYXRhJmd0OyZsdDsvRW5jcnlwdGVkRGF0YSZndDs8L0JMT0I+PC9CaWxsaW5nVG9rZW4+MYICITCCAh0CAQEwgY8wgYAxEzARBgoJkiaJk/IsZAEZFgNjb20xGTAXBgoJkiaJk/IsZAEZFgltaWNyb3NvZnQxFDASBgoJkiaJk/IsZAEZFgRjb3JwMRcwFQYKCZImiZPyLGQBGRYHcmVkbW9uZDEfMB0GA1UEAxMWTVNJVCBNYWNoaW5lIEF1dGggQ0EgMgIKFSF3jQABAAA+lTANBglghkgBZQMEAgEFADANBgkqhkiG9w0BAQEFAASCAQBHwf80zytWOne7PFfLfe2CE9qalzY4NIXYx27hhCg8Toj3FcSqFO1eXySreBlYNKKaTMhCxjSJxn3Xfn0iuk6Hqj4kg/mAMy/J8OTK1UESx1tPP77h42YcNFcb0SvvbQuu5/cweQGBwUCQpEEPdewJH000SBrpay24TbOcaHpaDgN72eJ/ynwMYbaJhbqC4IfVzCXqNbh/H8+tEf/F6sUA1TjZtDbuRKKmY15f93p1sBNIrfl5JpXUNvQY2q7CRt9yy4WMp429V20V7UoKCibl4aAh0+dyZRqUvN89aG+ceT2KpoPHWIq2eGO69i5IX38QlGg74roSzhUERgAf6TEBoWQwYgYKKwYBBAGCN1gCATFUBFJEADIARgBDAEUARAA5ADMAMwBCADcARABFADkAQQAwAEQAQgA5ADAAQwAzADQANgA5ADAANgBBAEIANABBADgAMQAwADEAOQBDADEARAAwAAAA";  
            //echoln("TRUNGVT9: SEND TO WP - "+$xMsisdn);
//            $this->getUser()->setAttribute('xMsisdn', $xMsisdn);   
//            $this->getUser()->setAttribute('xIpClient', $xMsisdn);            
//            $this->getUser()->setAttribute('xBody', $xMsisdn);
            
            
//            TRUNGVT9_5: Key : null ,Value : [HTTP/1.1 200 OK]
//TRUNGVT9_5: Key : X-AspNet-Version ,Value : [4.0.30319]
//TRUNGVT9_5: Key : Date ,Value : [Wed, 20 Aug 2014 04:01:18 GMT]
//TRUNGVT9_5: Key : Content-Length ,Value : [3240]
//TRUNGVT9_5: Key : Content-Type ,Value : [application/octet-stream]
//TRUNGVT9_5: Key : Server ,Value : [Microsoft-IIS/8.0]
//TRUNGVT9_5: Key : Cache-Control ,Value : [private]
            
//            $this->getUser()->setAttribute('tnull', str_replace("[","", str_replace("]","",$listAllInfor[1])));
//            $this->getUser()->setAttribute('tX-AspNet-Version', str_replace("[","", str_replace("]","",$listAllInfor[3])));
//            $this->getUser()->setAttribute('tDate', str_replace("[","", str_replace("]","",$listAllInfor[5])));
//            $this->getUser()->setAttribute('tContent-Length', str_replace("[","", str_replace("]","",$listAllInfor[7])));
//            $this->getUser()->setAttribute('tContent-Type', str_replace("[","", str_replace("]","",$listAllInfor[9])));
//            $this->getUser()->setAttribute('tServer', str_replace("[","", str_replace("]","",$listAllInfor[11])));
//            $this->getUser()->setAttribute('tCache-Control', str_replace("[","", str_replace("]","",$listAllInfor[13])));
//             $this->getUser()->setAttribute('tBody', "alo");

            //header('null: HTTP/1.1 200 OK');            
            //header('X-AspNet-Version: 4.0.30319');
            //header('Date: Wed, 20 Aug 2014 04:01:18 GMT');
            //header('Content-Length: 3240');
            //header('Content-Type: application/octet-stream');
            //header('Server: WMicrosoft-IIS/8.0');
            //header('Cache-Control: private');
            
//             $this->getUser()->setAttribute('tHeader', $listAllInfor[0]);
//             $this->getUser()->setAttribute('tBody', $xMsisdn);
	     $this->setTemplate(null);
             return $this->renderText($xMsisdn);
//             $this->getUser()->setAttribute('listAllInfor[2]', $listAllInfor[2]);

        }
    }

    public function executeError404(sfWebRequest $request) {
        
    }

}
