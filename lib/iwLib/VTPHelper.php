<?php

//require_once(dirname(__FILE__) . "/../../plugins/phpcrypt-0.5.1/phpCrypt.php");
//use PHP_Crypt\PHP_Crypt as PHP_Crypt;

/**
 * Description of VTPHelper
 *
 * @author huypv
 */
class VTPHelper {

    const MOBILE_9x = 13;
    const keyCode = "Lumitellatoi!@#$%^&*)(12354";

    public static function encrypt($text) {
        $key = "^mY@TEst~Key_0123456789abcefghij";
//        echo strlen($key);
        $crypt = new PHP_Crypt($key, PHP_Crypt::CIPHER_AES_256, PHP_Crypt::MODE_CBC);

        $iv = $key; // $crypt->createIV();
        $encrypt = ($crypt->encrypt($text));
        echo bin2hex($encrypt);
        echo "<br>";
        $crypt->IV($iv);
        echo $decrypt = $crypt->decrypt($encrypt);
    }

    /**
     * Ham nhu SECOND_TO_TIME trong MySQL?
     * @param int $secs So giay can quy doi
     * @return string
     */
    public static function formatTime($secs) {
        return str_pad(floor($secs / 3600), 2, "0", STR_PAD_LEFT) . ":" .
                str_pad(floor(($secs % 3600) / 60), 2, "0", STR_PAD_LEFT) . ":" .
                str_pad($secs % 60, 2, "0", STR_PAD_LEFT);
    }

    public static function generateRegcode($length = 8) {
        // start with a blank password
        $resCode = "";
        $possible = "2346789bcdfghjkmnpqrtvwxyzBCDFGHJKLMNPQRTVWXYZ";
        // we refer to the length of $possible a few times, so let's grab it now
        $maxlength = strlen($possible);
        // check for length overflow and truncate if necessary
        if ($length > $maxlength) {
            $length = $maxlength;
        }
        // set up a counter for how many characters are in the password so far
        $i = 0;
        // add random characters to $password until $length is reached
        while ($i < $length) {
            // pick a random character from the possible ones
            $char = substr($possible, mt_rand(0, $maxlength - 1), 1);
            // have we already used this character in $password?
            if (!strstr($resCode, $char)) {
                // no, so it's OK to add it onto the end of whatever we've already got...
                $resCode .= $char;
                // ... and increase the counter by one
                $i++;
            }
        }
        // done!
        return $resCode;
    }

    public static function checkMobileNum($phone) {
        return preg_match('@' . sfConfig::get('Lumitel_msisdn_validate', '^8496\d{7}$|^8497\d{7}$|^8498\d{7}$|^8416\d{8}$|0?96\d{7}$|0?97\d{7}$|^0?98\d{7}$|^0?16\d{8}$') . '@', trim($phone));
    }

    public static function checkHomePhone($phone) {
        return preg_match('/^(0|84)*(16|76|75|64|281|240|781|241|56|650|651|62|780|710|26|67|511|61|500|501|230|59|219|351|39|711|218|321|8|320|31|58|77|60|231|63|25|20|72|30|68|350|38|210|57|52|510|55|33|53|79|22|66|36|280|54|37|73|74|27|70|211|29|4|9)[0-9]{5,13}$/', trim($phone));
    }

    public static function checkMobileAndHomePhoneLumitel($phone) {
        return preg_match('/^(0|84)*(16d|76|75|64|281|240|781|241|56|650|651|62|780|710|26|67|511|61|500|501|230|59|219|351|39|711|218|321|8|320|31|58|77|60|231|63|25|20|72|30|68|350|38|210|57|52|510|55|33|53|79|22|66|36|280|54|37|73|74|27|70|211|29|4)[0-9]$|' .
                '^8496\d{7}$/|^8497\d{7}$|^8498\d{7}$|^8416\d{8}$|0?96\d{7}$|0?97\d{7}$|^0?98\d{7}$|^0?16\d{8}$/', trim($phone));
    }

    public static function formatMobileNumber($phone, $type = self::MOBILE_09x) {
        $country = sfConfig::get("app_country");
        $phone = (string) $phone; 
        // Bo het cac ky tu khong phai so
        $phone = preg_replace('@[^0-9]@', '', $phone);
        if ($type == self::MOBILE_9x) {
            if (substr($phone, 0, 1) == '0') { #0975292582
                $phone = substr($phone, 1);
            } elseif (substr($phone, 0, strlen($country)) == $country) { #+84975292582
                $phone = substr($phone, strlen($country));
            } else { #975292582
                # do nothing
            }
        } else {
            throw new Exception('Format dien thoai khong hop le', 113);
        }

        return $phone;
    }

    /**
     * Bỏ tiếng việt có dấu
     * @param <type> $str
     * @return <type>
     */
    public static function removeSign($str) {
        $hasSign = array(
            'à', 'á', 'ạ', 'ả', 'ã', 'â', 'ầ', 'ấ', 'ậ', 'ẩ', 'ẫ', 'ă', 'ằ', 'ắ', 'ặ', 'ẳ', 'ẵ', '&agrave;', '&aacute;', '&acirc;', '&atilde;',
            'è', 'é', 'ẹ', 'ẻ', 'ẽ', 'ê', 'ề', 'ế', 'ệ', 'ể', 'ễ', '&egrave;', '&eacute;', '&ecirc;',
            'ì', 'í', 'ị', 'ỉ', 'ĩ', '&igrave;', '&iacute;', '&icirc;',
            'ò', 'ó', 'ọ', 'ỏ', 'õ', 'ô', 'ồ', 'ố', 'ộ', 'ổ', 'ỗ', 'ơ', 'ờ', 'ớ', 'ợ', 'ở', 'ỡ', '&ograve;', '&oacute;', '&ocirc;', '&otilde;',
            'ù', 'ú', 'ụ', 'ủ', 'ũ', 'ư', 'ừ', 'ứ', 'ự', 'ử', 'ữ', '&ugrave;', '&uacute;',
            'ỳ', 'ý', 'ỵ', 'ỷ', 'ỹ', '&yacute;',
            'đ', '&eth;',
            'À', 'Á', 'Ạ', 'Ả', 'Ã', 'Â', 'Ầ', 'Ấ', 'Ậ', 'Ẩ', 'Ẫ', 'Ă', 'Ằ', 'Ắ', 'Ặ', 'Ẳ', 'Ẵ', '&Agrave;', '&Aacute;', '&Acirc;', '&Atilde;',
            'È', 'É', 'Ẹ', 'Ẻ', 'Ẽ', 'Ê', 'Ề', 'Ế', 'Ệ', 'Ể', 'Ễ', '&Egrave;', '&Eacute;', '&Ecirc;',
            'Ì', 'Í', 'Ị', 'Ỉ', 'Ĩ', '&Igrave;', '&Iacute;', '&Icirc;',
            'Ò', 'Ó', 'Ọ', 'Ỏ', 'Õ', 'Ô', 'Ồ', 'Ố', 'Ộ', 'Ổ', 'Ỗ', 'Ơ', 'Ờ', 'Ớ', 'Ợ', 'Ở', 'Ỡ', '&Ograve;', '&Oacute;', '&Ocirc;', '&Otilde;',
            'Ù', 'Ú', 'Ụ', 'Ủ', 'Ũ', 'Ư', 'Ừ', 'Ứ', 'Ự', 'Ử', 'Ữ', '&Ugrave;', '&Uacute;',
            'Ỳ', 'Ý', 'Ỵ', 'Ỷ', 'Ỹ', '&Yacute;',
            'Đ', '&ETH;',
        );
        $noSign = array(
            'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a',
            'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e',
            'i', 'i', 'i', 'i', 'i', 'i', 'i', 'i',
            'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o',
            'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u',
            'y', 'y', 'y', 'y', 'y', 'y',
            'd', 'd',
            'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A',
            'E', 'E', 'E', 'E', 'E', 'E', 'E', 'E', 'E', 'E', 'E', 'E', 'E', 'E',
            'I', 'I', 'I', 'I', 'I', 'I', 'I', 'I',
            'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O',
            'U', 'U', 'U', 'U', 'U', 'U', 'U', 'U', 'U', 'U', 'U', 'U', 'U',
            'Y', 'Y', 'Y', 'Y', 'Y', 'Y',
            'D', 'D'
        );

        $str = str_replace($hasSign, $noSign, $str);
        return $str;
    }

    /**
     * Ham check otp nhap vao co hop le khong va tra ve thong bao tuong ung
     * Tra ve TRUE neu thong tin hop le
     * @author NamDT5
     * @created on Sep 10, 2011
     * @param unknown_type $otp
     * @return
     */
    public static function checkOtp($otp) {
        if (!$otp) {
            return sfConfig::get('app_otp_no_data');
        } else {
            if (preg_match('/^([0-9]){8}+$/', $otp)) {
                return true;
            } else {
                return self::getOtpInvalidMsg();
            }
        }
    }

    public static function getOtpInvalidMsg($redirectBack = true, $redirectLink = null) {
        $msg = sfConfig::get('app_otp_code_201');
        if ($redirectBack) {
            if ($redirectLink !== null) {
                $msg .= ' <a href="' . $redirectLink . '">Quay lại</a> ';
            } else {
                $link = (isset($_SERVER['HTTP_REFERER']) && $_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : false;
                $msg .= ($link !== false) ? ' <a href="' . $link . '">Quay lại</a> ' : '';
            }
        }

        return $msg;
    }

    public static function formatCallType($type) {
        if ($type == "O")
            return "Gọi đi";
        if ($type == "D")
            return "Cuộc gọi chuyển hướng";
        if ($type == "M")
            return "Tin nhắn";

        return "Loại khác";
    }

    public static function formatCallTypePre($type) {
        if ($type == "D")
            return "Data";
        if ($type == "S")
            return "Tin nhắn";
        if ($type == "C")
            return "Gọi đi";
        if ($type == "V")
            return "Dịch vụ GTGT";
        if ($type == "R")
            return "Roaming";

        return "Loại khác";
    }

    public function checkValidTimeTraCuoc($fromDate, $toDate) {
        $fromTime = strtotime($fromDate);
        $toTime = strtotime($toDate);

        if ($fromTime < strtotime('-4 month')) {
            return 'Ngày bắt đầu tra cước cách thời điểm hiện tại tối đa 4 tháng.';
        }
        if ($toTime > time()) {
            return 'Ngày kết thúc phải trước ngày hiện tại.';
        }
        $duration = $toTime - $fromTime;
        if ($duration < 0) {
            return 'Ngày bắt đầu phải nhỏ hơn ngày kết thúc.';
        }
        if ($duration > 31 * 24 * 60 * 60) {
            return 'Quý khách vui lòng nhập lại khoảng thời gian tra cứu, khoảng thời gian tra cứu tối đa là 31 ngày.';
        }
    }

    public function checkValidTimeTraCuoc2($fromDate) {
        $fromTime = strtotime($fromDate);

        if ($fromTime < strtotime('-4 month')) {
            return 'Tháng tra cước phải cách thời điểm hiện tại tối đa 4 tháng.';
        }
    }

    public function checkValidTimeTraCuocPreMobile($fromDate, $toDate) {
        $fromTime = strtotime($fromDate);
        $toTime = strtotime($toDate);

        if ($fromTime < strtotime('-2 month')) {
            return 'Ngày bắt đầu tra cước cách thời điểm hiện tại tối đa 2 tháng.';
        }
        if ($toTime > time()) {
            return 'Ngày kết thúc phải trước ngày hiện tại.';
        }
        $duration = $toTime - $fromTime;
        if ($duration < 0) {
            return 'Ngày bắt đầu phải nhỏ hơn ngày kết thúc.';
        }
        if ($duration > 5 * 24 * 60 * 60) {
            return 'Quý khách vui lòng nhập lại khoảng thời gian tra cứu, khoảng thời gian tra cứu tối đa là 5 ngày.';
        }
        return false;
    }

    /**
     * Ham loai bo tat ca cac the html
     * @author NamDT5
     * @created on May 19, 2011
     * @param string $str - Xau can loai bo tag
     * @param array $tags - Mang cac tag se strip, vi du: array('a', 'b')
     * @param boolean $stripContent
     * @return String
     */
    public static function strip_html_tags($str, $tags = array(), $stripContent = false) {
        if (empty($tags)) {
            $tags = array("!--...--", '!doctype', 'a', 'abbr', 'address', 'area', 'article', 'aside', 'audio', 'b', 'base', 'bb', 'bdo', 'blockquote', 'body', 'br', 'button', 'canvas', 'caption', 'cite', 'code', 'col', 'colgroup', 'command', 'datagrid', 'datalist', 'dd', 'del', 'details', 'dfn', 'div', 'dl', 'dt', 'em', 'embed', 'eventsource', 'fieldset', 'figcaption', 'figure', 'footer', 'form', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'head', 'header', 'hgroup', 'hr', 'html', 'i', 'iframe', 'img', 'input', 'ins', 'kbd', 'keygen', 'label', 'legend', 'li', 'link', 'mark', 'map', 'menu', 'meta', 'meter', 'nav', 'noscript', 'object', 'ol', 'optgroup', 'option', 'output', 'p', 'param', 'pre', 'progress', 'q', 'ruby', 'rp', 'rt', 'samp', 'script', 'section', 'select', 'small', 'source', 'span', 'strong', 'style', 'sub', 'summary', 'sup', 'table', 'tbody', 'td', 'textarea', 'tfoot', 'th', 'thead', 'time', 'title', 'tr', 'ul', 'var', 'video', 'wbr');
        }

        $content = '';
        if (!is_array($tags)) {
            $tags = (strpos($str, '>') !== false ? explode('>', str_replace('<', '', $tags)) : array($tags));
            if (end($tags) == '')
                array_pop($tags);
        }
        foreach ($tags as $tag) {
            if ($stripContent)
                $content = '(.+</' . $tag . '(>|\s[^>]*>)|)';
            $str = preg_replace('#</?' . $tag . '(>|\s[^>]*>)' . $content . '#is', '', $str);
        }
        return $str;
    }

    public static function payByCardStringToDate($string, $char = '-') {
        //return substr($string, 6, 2) . $char . substr($string, 4, 2) . $char . substr($string, 0, 4);
        return str_replace('/', '-', $string);
    }

    public static function getValueFromBccsWs($original, $tag_name) {
        $xml = str_replace("\n", "", trim(html_entity_decode($original)));
        $xml = str_replace("\t", "", $xml);
        $xml = str_replace("\r", "", $xml);
        $xml = strtolower($xml);
        $pattern = "/<$tag_name>(.*)<\/$tag_name>/";
        preg_match($pattern, $xml, $matches);
        if (count($matches))
            return $matches[1];
        return "";
    }

    // phumx
    public static function getXmlOnTag($source, $tagOpenName, $tagCloseName, $tagObjectName, $params) {
        $pos1 = strpos($source, $tagOpenName); //tag open
        $pos2 = strpos($source, $tagCloseName); //tag close
        $source = substr($source, $pos1, $pos2 - $pos1 + strlen($tagCloseName));

        $doc = new DOMDocument();
        if (!$pos1 || !$pos2)
            return false;
        $doc->loadXML($source);
        $datas = $doc->getElementsByTagName($tagObjectName);
        $arrs = array();
        $i = 0;
        try {
            if ($datas) {
                foreach ($datas as $data) {
                    foreach ($params as $param) {
                        $temps = $data->getElementsByTagName($param);
                        $arrs[$i][$param] = $temps->item(0)->nodeValue;
                    }
                    $i++;
                }
                return $arrs;
            }
        } catch (Exception $e) {
            return false;
        }
    }

    // huync2: bssc thay doi hinh thuc thanh toan
    // huync2: bssc thay doi hinh thuc thanh toan -
    public static function getOriginalBccsQuotamax($val) {
        $pos1 = strpos($val, "<return>"); //tag open
        $pos2 = strpos($val, "</return>"); //tag close
        $source = substr($val, $pos1, $pos2 - $pos1 + strlen("</return>"));
        return json_decode(json_encode(simplexml_load_string($source)));
    }

    public static function getOriginalBccs($val) {
        $pos1 = strpos($val, "<return>"); //tag open
        $pos2 = strpos($val, "</return>"); //tag close
        $source = substr($val, $pos1, $pos2 - $pos1 + strlen("</return>"));
        $datas = simplexml_load_string($source);
        $result = json_decode(json_encode($datas));
        return $result;
    }

    // paybycard mob getinfo
    public static function payByCardViewAccInfoStringToDate($string, $char = '/') {
        return substr($string, 6, 2) . $char . substr($string, 4, 2) . $char . substr($string, 0, 4);
    }

    public static function getStatusSmartPromotionAward($status) {
        $result = '';
        switch ($status) {
            case '0':
                $result = 'Giải thưởng hết hiệu lực';
                break;
            case '1':
                $result = 'Giải thưởng được quay';
                break;
            case '2':
                $result = 'Giải thưởng có giá trị cao nhất';
                break;
        }
        return $result;
    }

    public static function getStatusSmartPromotionUser($status) {
        $result = '';
        switch ($status) {
            case '0':
                $result = 'Không được quay số';
                break;
            case '1':
                $result = 'Được quay số';
                break;
        }
        return $result;
    }

    public static function getOriginalBccsGW($val, $tagOpenName, $tagCloseName) {
        $pos1 = strpos($val, $tagOpenName); //tag open
        $pos2 = strpos($val, $tagCloseName); //tag close
        $source = substr($val, $pos1, $pos2 - $pos1 + strlen($tagCloseName));
        return json_decode(json_encode(simplexml_load_string($source)));
    }

    // huync2 check act status
    public static function checkActStatus($actStatus) {
        $arrCheck = array(
            '00' => '00',
            '01' => '01',
            '10' => '10',
            '000' => '000',
            '100' => '100',
            '001' => '001',
        );
        if (in_array($actStatus, $arrCheck))
            return true;
        else
            return false;
    }

    public static function formatNumberCGTGT($number) {
        return str_replace(',00', '', number_format(str_replace(',', '', $number), 2, ',', '.'));
    }

    public static function formatNumberCGTGT1($number) {
        return str_replace(',00', '', number_format($number, 3, ',', '.'));
    }

    /*
     * huync2
     * privileget
     * getTime
     */

    public static function formatNumberNextTv($number, $n = 2) {
        return str_replace(',00', '', number_format($number, $n, ',', '.'));
    }

    public static function formatNumberNextTv1($number, $n = 2) {
        //        return str_replace(',00', '', number_format($number, $n, '', '.'));
        return str_replace(',00', '', number_format($number, 0, ',', '.'));
    }

    public static function getTimePriviledge($time) {
        $arrTime1 = explode('T', $time);
        $arrTime2 = explode('-', $arrTime1[0]);
        sfContext::getInstance()->getLogger()->log('getTimePriviledge, arr1=' . json_encode($arrTime1) . ', arr2=' . json_encode($arrTime2), sfLogger::ERR);
        return $arrTime2[2] . '-' . $arrTime2[1] . '-' . $arrTime2[0];
    }

    public function checkStringQuestion($str) {
        return preg_match('/</', $str);
    }

    // huync2 check act status
    public static function checkActStatusFee($actStatus) {
        $arrCheck = array(
            '00' => '00',
            '000' => '000',
        );
        if (in_array($actStatus, $arrCheck))
            return true;
        else
            return false;
    }

    public static function resfullCall($link) {
        try {
            $ch = curl_init($link);
            // Configuring curl options
            $options = array(
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER => array('Content-type: application/json'),
                CURLOPT_POST => false,
            );
            // Setting curl options
            curl_setopt_array($ch, $options);
            // Getting JSON encoded string
            $jsonString = curl_exec($ch);
            $data = json_decode($jsonString, true);
            sfContext::getInstance()->getLogger()->log('VTPHelper resfullCall result= ' . json_encode($data) . ', link=' . $link, sfLogger::ERR);
            if ($data) {
                $errCode = $data['errorCode'];
                if ($errCode == '0') {
                    return $data;
                }
            }
        } catch (Exception $e) {
            sfContext::getInstance()->getLogger()->log('VTPHelper resfullCall false ' . $e->getMessage(), sfLogger::ERR);
        }
        return false;
    }

    /* huync2: danh sach dich vu
      adsl: 'A'
      ftth: 'F'
      nexttv: 'I'
      pstn: 'P'
     */

    public static function getListService() {
        return array(
            'mobile' => '1',
            'dcom' => '3',
            'hp' => '2',
            'adsl' => 'A',
            'ftth' => 'F',
            'nexttv' => 'I',
            'pstn' => 'P',
        );
    }

    // huync2
    public static function removeStringUtf8($str) {
        $hasSign = array(
            'à', 'á', 'ạ', 'ả', 'ã', 'â', 'ầ', 'ấ', 'ậ', 'ẩ', 'ẫ', 'ă', 'ằ', 'ắ', 'ặ', 'ẳ', 'ẵ', '&agrave;', '&aacute;', '&acirc;', '&atilde;',
            'è', 'é', 'ẹ', 'ẻ', 'ẽ', 'ê', 'ề', 'ế', 'ệ', 'ể', 'ễ', '&egrave;', '&eacute;', '&ecirc;',
            'ì', 'í', 'ị', 'ỉ', 'ĩ', '&igrave;', '&iacute;', '&icirc;',
            'ò', 'ó', 'ọ', 'ỏ', 'õ', 'ô', 'ồ', 'ố', 'ộ', 'ổ', 'ỗ', 'ơ', 'ờ', 'ớ', 'ợ', 'ở', 'ỡ', '&ograve;', '&oacute;', '&ocirc;', '&otilde;',
            'ù', 'ú', 'ụ', 'ủ', 'ũ', 'ư', 'ừ', 'ứ', 'ự', 'ử', 'ữ', '&ugrave;', '&uacute;',
            'ỳ', 'ý', 'ỵ', 'ỷ', 'ỹ', '&yacute;',
            'đ', '&eth;',
            'À', 'Á', 'Ạ', 'Ả', 'Ã', 'Â', 'Ầ', 'Ấ', 'Ậ', 'Ẩ', 'Ẫ', 'Ă', 'Ằ', 'Ắ', 'Ặ', 'Ẳ', 'Ẵ', '&Agrave;', '&Aacute;', '&Acirc;', '&Atilde;',
            'È', 'É', 'Ẹ', 'Ẻ', 'Ẽ', 'Ê', 'Ề', 'Ế', 'Ệ', 'Ể', 'Ễ', '&Egrave;', '&Eacute;', '&Ecirc;',
            'Ì', 'Í', 'Ị', 'Ỉ', 'Ĩ', '&Igrave;', '&Iacute;', '&Icirc;',
            'Ò', 'Ó', 'Ọ', 'Ỏ', 'Õ', 'Ô', 'Ồ', 'Ố', 'Ộ', 'Ổ', 'Ỗ', 'Ơ', 'Ờ', 'Ớ', 'Ợ', 'Ở', 'Ỡ', '&Ograve;', '&Oacute;', '&Ocirc;', '&Otilde;',
            'Ù', 'Ú', 'Ụ', 'Ủ', 'Ũ', 'Ư', 'Ừ', 'Ứ', 'Ự', 'Ử', 'Ữ', '&Ugrave;', '&Uacute;',
            'Ỳ', 'Ý', 'Ỵ', 'Ỷ', 'Ỹ', '&Yacute;',
            'Đ', '&ETH;',
        );
        $noSign = array(
            'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a',
            'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e',
            'i', 'i', 'i', 'i', 'i', 'i', 'i', 'i',
            'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o',
            'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u',
            'y', 'y', 'y', 'y', 'y', 'y',
            'd', 'd',
            'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A',
            'E', 'E', 'E', 'E', 'E', 'E', 'E', 'E', 'E', 'E', 'E', 'E', 'E', 'E',
            'I', 'I', 'I', 'I', 'I', 'I', 'I', 'I',
            'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O',
            'U', 'U', 'U', 'U', 'U', 'U', 'U', 'U', 'U', 'U', 'U', 'U', 'U',
            'Y', 'Y', 'Y', 'Y', 'Y', 'Y',
            'D', 'D'
        );

        $str = str_replace($hasSign, $noSign, $str);
        return $str;
    }

    public function getAttributesList($attributes) {
        $attrs = self::getAll($attributes);
        if (empty($attrs))
            return array();

        $result = array();
        foreach ($attrs as $attr) {
            $result[$attr['value']] = $attr['alias'];
        }
        return $result;
    }

    public function getAll($attributes = '') {
        $yaml = new sfYamlParser();
        $attrArr = $yaml->parse(file_get_contents($ymlFile = sfConfig::get('sf_config_dir') . DIRECTORY_SEPARATOR . 'attribute.yml'));
        return $attrArr[$attributes];
    }

    public static function getAllMime($attributes = '') {
        $yaml = new sfYamlParser();
        $attrArr = $yaml->parse(file_get_contents($ymlFile = sfConfig::get('sf_config_dir') . DIRECTORY_SEPARATOR . 'attribute_mime.yml'));
        return $attrArr[$attributes];
    }

    public static function getAttributesListMime($attributes) {
        $attrs = self::getAllMime($attributes);
        if (empty($attrs))
            return array();

        $result = array();
        foreach ($attrs as $attr) {
            $result[$attr['value']] = $attr['alias'];
        }
        return $result;
    }

    private static $_logger;

    public static function writeLog($content, $fileName) {
        self::$_logger = new sfFileLogger(new sfEventDispatcher(), array('file' => sfConfig::get('sf_log_dir') . '/radius/' . $fileName . '.log'));
        self::$_logger->log($content, sfFileLogger::INFO);
    }

    public static function getMsisdn($request) {
        $arrHeader = (getallheaders());
        $mobHeader = $arrHeader['msisdn'];
        $ip = $request->getRemoteAddress();
        // log ko nhan dien dc trong header
        if (!$mobHeader) {
            VTPHelper::writeLog('[logHeader] header=' . json_encode($arrHeader) . '|ip=' . $ip, 'logHeader' . date('Ymd'));
        }

        $user = sfContext::getInstance()->getUser();
        VTPHelper::writeLog('[logRequest] link=' . $request->getUri() . '| ip=' . $ip . '| header=' . json_encode($arrHeader), 'logRequest' . date('Ymd'));
        // lay dia chi ip

        $getMsisdn = $user->getAttribute('nt_msisdn');

        if (!$getMsisdn) {
            $client = new payByCardMobClientNew();
            if ($mobHeader) {
                $getMsisdn = $client->getMSISDN($ip);
                // log ko nhan dien dc qua VAAA
                if (!$getMsisdn) {
                    VTPHelper::writeLog('[logVAA] ip=' . $ip, 'logVAA' . date('Ymd'));
                }

                if ($mobHeader != $getMsisdn) {
                    // log ko nhan dien dc tu header
                    VTPHelper::writeLog('[logVAAHeader] msisdnVAA=' . $getMsisdn . ', ip=' . $ip . '| msisdnHeader=' . $mobHeader . ', header=' . json_encode($arrHeader), 'logVAAHeader' . date('Ymd'));
                    $getMsisdn = false;
                }
            } else {
                $getMsisdn = $client->getMSISDN($ip);
                if (!$getMsisdn) {
                    
                } else {
                    VTPHelper::writeLog('[logVAATrue] ip=' . $ip, 'logVAATrue' . date('Ymd'));
                }
                $getMsisdn = false;
            }
        }

        $user->setAttribute('nt_msisdn', $getMsisdn);
        return $getMsisdn;
    }

    /**
     * @author: tungnt64
     * @created at  : 28/08/2014
     * @Decription Ham ghi log 
     * @param type $format
     * @param type $size
     */
    const EMERG = 0; // System is unusable
    const ALERT = 1; // Immediate action required
    const CRIT = 2; // Critical conditions
    const ERR = 3; // Error conditions
    const WARNING = 4; // Warning conditions
    const NOTICE = 5; // Normal but significant
    const INFO = 6; // Informational
    const DEBUG = 7; // Debug-level messages

    public static function writeLogNaptien($name, $content, $leve) {
        $format = sfConfig::get('app_format_log');
        $maxsize = sfConfig::get('app_max_size_log');
        // Dinh dang file log
        $datePattern = date($format);
        $fileName = $name . '.log'; // Tao file log 
        $filePath = sfConfig::get('sf_log_dir') . '/logNaptienKQ/' . $fileName;
        $filesize = 0;
        if (is_file($filePath)) {// File ton tai 
            $filesize = filesize($filePath);
        }
        if ($filesize >= $maxsize) {// Vuot qua gioi han file
            // File log lon hon file quy dinh thuc hien doi ten file va tao file moi
            $fileNameNew = $name . '.log.' . $datePattern;
            $filePathNew = sfConfig::get('sf_log_dir') . '/logNaptienKQ/' . $fileNameNew;
            if (is_file($filePathNew)) {
                // Neu da ton tai file nay se tao ra file khac cong them gio phut giay
                $filePathNew = sfConfig::get('sf_log_dir') . '/logNaptienKQ/' . $fileNameNew . date('hsi');
            }
        }
        // Thuc hien gi log
        $logger = new sfFileLogger(new sfEventDispatcher(), array('file' => $filePath));
        $logger->log($content, $leve);
    }

}

?>
