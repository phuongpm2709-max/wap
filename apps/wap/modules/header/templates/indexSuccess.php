<?PHP 

//    $opts = array(
//        'http' => array(
//            'method' => "POST",
//            'header' => "Accept-language: en\r\n" .
//            "Cookie: foo=bar\r\n"
//        )
//    );
//
//    $context = stream_context_create($opts);
//
//    /* Sends an http request to www.example.com
//      with additional headers shown above */
//    $fp = fopen('http://www.example.com', 'r', false, $context);
//    fpassthru($fp);
//    fclose($fp);
//    
//    
//    header('WWW-Authenticate: Negotiate');

     $sfUser = sfContext::getInstance()->getUser();
//     $sf_response = sfContext::getInstance()->getResponse();
//     $sf_response->setContent($sfUser->getAttribute('tBody',null));
//     foreach($_SERVER as $h=>$v)
//     if(ereg('HTTP_(.+)',$h,$hp))
//       echo "<li>$h = $v</li>\n";
//     header('Content-type: text/html');
     
     //            TRUNGVT9_5: Key : null ,Value : [HTTP/1.1 200 OK]
//TRUNGVT9_5: Key : X-AspNet-Version ,Value : [4.0.30319]
//TRUNGVT9_5: Key : Date ,Value : [Wed, 20 Aug 2014 04:01:18 GMT]
//TRUNGVT9_5: Key : Content-Length ,Value : [3240]
//TRUNGVT9_5: Key : Content-Type ,Value : [application/octet-stream]
//TRUNGVT9_5: Key : Server ,Value : [Microsoft-IIS/8.0]
//TRUNGVT9_5: Key : Cache-Control ,Value : [private]
     
     
//     header('null=[HTTP/1.1 200 OK], X-AspNet-Version=[4.0.30319], 
//         Date=[Wed, 20 Aug 2014 09:32:34 GMT], Content-Length=[3240], 
//         Content-Type=[application/octet-stream], Server=[Microsoft-IIS/8.0], Cache-Control=[private]');
//     header('X-AspNet-Version: '.$sfUser->getAttribute('tX-AspNet-Version',null));
//     header('Date: Wed, '.$sfUser->getAttribute('tDate',null));
//     header('Content-Length: '.$sfUser->getAttribute('tContent-Length',null));
//     header('Content-Type: '.$sfUser->getAttribute('tContent-Type',null));
//     header('Server: '.$sfUser->getAttribute('tServer',null));
//     header('Cache-Control: '.$sfUser->getAttribute('tCache-Control',null));

//     header_remove('X-Powered-By');
//     header_remove('Expires');
//     header_remove('Pragma');
//     header_remove('Proxy-Connection');
//     header_remove('Vary');
//     header_remove('Via');
//     header_remove('X-Cache');
//     header_remove('X-Cache-Lookup');
//     header_remove('X-Cache');



//     header($sfUser->getAttribute($listAllInfor[4],null).': '.$sfUser->getAttribute($listAllInfor[5],null));
//     header($sfUser->getAttribute($listAllInfor[6],null).': '.$sfUser->getAttribute($listAllInfor[7],null));
//     header($sfUser->getAttribute($listAllInfor[8],null).': '.$sfUser->getAttribute($listAllInfor[9],null));
//     header($sfUser->getAttribute($listAllInfor[10],null).': '.$sfUser->getAttribute($listAllInfor[11],null));
//     header($sfUser->getAttribute($listAllInfor[12],null).': '.$sfUser->getAttribute($listAllInfor[13],null));
     
//     echo '<br/>';
//     echo "<li><b>VALUE ADD HEADER TO WINDOWS PHONE MARKET</b></li>\n";
//     echo "<li>HTTP_X_CLIENT = ".$sfUser->getAttribute('xIpClient',null)."</li>\n";
//     echo "<li>HTTP_X_MSISDN = ".$sfUser->getAttribute('xMsisdn',null)."</li>\n";
//     echo "<li>BODY = ".$sfUser->getAttribute('tBody',null)."</li>\n";
//     echo "<li>BODY = ".$sfUser->getAttribute('tHeader',null)."</li>\n";
//     echo $sfUser->getAttribute('tnull',null);
     echo $sfUser->getAttribute('tBody',null);
        
?>