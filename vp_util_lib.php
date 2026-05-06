<?php
  namespace VP\UtilLib;

  /////////////////////////////////////////////////////////////////////
  function getGlobalValue
  /////////////////////////////////////////////////////////////////////
  (
  )
  {
    $global_apiurl = "http://apiserver";

    $page=array(  
      array("id"=>1,"name"=>"1" ),
      array("id"=>2,"name"=>"2" ),
      array("id"=>3,"name"=>"3" ),
      array("id"=>30,"name"=>"30" ),
      array("id"=>50,"name"=>"50"),
      array("id"=>100,"name"=>"100")
    );

    $data_out=array();
    $data_out["global_apiurl"] =$global_apiurl;
    $data_out["arr_page"] =$page;

    return $data_out;
  }

  /////////////////////////////////////////////////////////////////////
  function GetArrayMonth 
  /////////////////////////////////////////////////////////////////////
  (
    $lang,
    $isshortmonth=0
  )
  {
    if ($lang!='th') {
      if ($isshortmonth==0) {
        $month=array('','January','February','March','April','May','June','July','August','September',
                     'October','November','December');
      } else {
        $month=array('','Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec');  
      }
    } else {
      if ($isshortmonth==0) {
        $month=array('',CONST_M01,CONST_M02,CONST_M03,CONST_M04,CONST_M05,CONST_M06,
                     CONST_M07,CONST_M08,CONST_M09,CONST_M10,CONST_M11,CONST_M12);
      } else {
        $month=array('',CONST_SHORT_M01,CONST_SHORT_M02,CONST_SHORT_M03,CONST_SHORT_M04,CONST_SHORT_M05,CONST_SHORT_M06,
                     CONST_SHORT_M07,CONST_SHORT_M08,CONST_SHORT_M09,CONST_SHORT_M10,CONST_SHORT_M11,CONST_SHORT_M12);
      }  
    }
    return $month;
  }

  /////////////////////////////////////////////////////////////////////
  function getDayName
  /////////////////////////////////////////////////////////////////////
  (
    $date_string, 
    $lang = 'th'
  ) 
  {
    $timestamp = strtotime($date_string);
    
    if ($lang == 'th') {
        $days_th = ["อาทิตย์", "จันทร์", "อังคาร", "พุธ", "พฤหัสบดี", "ศุกร์", "เสาร์"];
        return $days_th[date('w', $timestamp)];
    } else {
        return date('l', $timestamp);
    }
  }

  /////////////////////////////////////////////////////////////////////
  function sendmail
  /////////////////////////////////////////////////////////////////////
  (
    $to_in,           // format seperate with ,
    $subject_in,
    $message_in,
    $cc_in="",        // format seperate with ,
    $bcc_in="",       // format seperate with ,
    $file_in=""      // attachment file path||attachment file name,attachment file path||attachment file name
  ) 
  {
    //list($subject_in,$logref_in) = explode("|",$subject_in);
    if (trim($to_in) != "") {  
      $mail = new \PHPMailer\PHPMailer\PHPMailer;

      // set config
      $mail->CharSet = "utf-8";
      $mail->IsSMTP();
      $mail->SMTPDebug = 0;
      $mail->SMTPAuth = true;
      $mail->SMTPSecure = 'tls';
      $servers_state = getenv("SERVERS_STATE");
      if ($servers_state=="DEV"){
        $mail->Host = "smtp.gmail.com"; // SMTP server
        $mail->Port = 587; // พอร์ท
        $mail->Username = "noreply-vp@vpadvance.com"; // account SMTP
        // 2step-verify app password generate (because google block) email password:#MBUD21vpadvance
        $mail->Password = "upjrxsujtpyqglkl";
        $mail->From = 'noreply-vp@vpadvance.com';
      } else{
        $mail->Host = "mailrelay.uc-workd.com"; // SMTP server
        $mail->Port = 587; // พอร์ท
        $mail->Username = "toea.admin@doe.go.th"; // account SMTP
        $mail->Password = "OERGN0EzMzkNEFBRiNTVCTk5OUMRTJGRTA4NTIzOTIx"; // รหัสผ่าน SMTP
        $mail->From = 'toea.admin@doe.go.th';
      }
      $mail->FromName = 'Digital Platform for Thai Oversea Employment Administration';

      if ($servers_state !="PRODUCTION") {
      $to_in="tictest@vpadvance.com";
      }
      $to_in="tictest@vpadvance.com";



      // for gmail
      $mail->SMTPOptions = array(
          'ssl' => array(
              'verify_peer' => false,
              'verify_peer_name' => false,
              'allow_self_signed' => true
          )
      );

      $logmesg = date("YmdHis")."[".$to_in."][".$subject_in."][".$cc_in."][".$bcc_in."][".$file_in."]";
      // Send e-mail 
      $arr_tmp = explode(",",$to_in);
      foreach ($arr_tmp as $eachtmp) {
        $eachtmp = trim($eachtmp);
        if (strlen($eachtmp) != strlen(str_replace("@","",$eachtmp))) {
          $mail->AddAddress($eachtmp);        
        }
      }

      if ($cc_in != "") {
        $arr_tmp = explode(",",$cc_in);
        foreach ($arr_tmp as $eachtmp) {
          $eachtmp = trim($eachtmp);
          if (strlen($eachtmp) != strlen(str_replace("@","",$eachtmp))) {
            $mail->AddCC($eachtmp);        
          }
        }
      }

      if ($bcc_in != "") {
        $arr_tmp = explode(",",$bcc_in);
        foreach ($arr_tmp as $eachtmp) {
          $eachtmp = trim($eachtmp);
          if (strlen($eachtmp) != strlen(str_replace("@","",$eachtmp))) {
            $mail->AddBCC($eachtmp);        
          }
        }
      }

      $subject_tmp = "=?UTF-8?B?".base64_encode($subject_in)."?=";
      $mail->Subject = $subject_tmp;
      $mail->IsHTML(true);                                  // Set email format to HTML
      $mail->Body = $message_in;
      
      if ($file_in !='' ){
        $file_tmp = explode(",",$file_in);
        foreach ($file_tmp as $eachtmp) {
          $eachtmp = trim($eachtmp);
          $tmp = explode("||",$eachtmp);
          if( isset($tmp[1])) {
            $mail->addAttachment($$tmp[0],$tmp[1]);
          } else{
            $mail->addAttachment($tmp[0]);
          }
        }
      }

      // 0: Fail    1 : Success
      $sendstatus = 1;
      if (!$mail->Send()) {
        $sendstatus = 0;
        $errorinfo = $mail->ErrorInfo."|".$mail->error["error"];
        echo "<script>alert('Send Mail Fail : ".$errorinfo."');</script>";
      } else {
        $errorinfo  ="Success";
      }

      $logmesg .=$errorinfo;
      writemaillog($logmesg);
    }


  }

  /////////////////////////////////////////////////////////////////////
  function writemaillog
  /////////////////////////////////////////////////////////////////////
  (
    $logmesg_in
  )
  {
    $datetime = date("D j, M, Y H:i:s");
    $date     = date("Ymd");

    $path_tmp ="/data/logstore/";
    $myFile =$path_tmp.'log_email_'.date("Ymd").'.txt';
    $Datawrite = "Request  time : [$datetime] to : [".$logmesg_in."] "."\n";
    file_put_contents($myFile,$Datawrite,FILE_APPEND);
  }

  /////////////////////////////////////////////////////////////////////
  function utf8_to_tis620
  /////////////////////////////////////////////////////////////////////
  (
    $string
  )
  {
    $str = $string;
    $res = "";
    for ($i = 0; $i < strlen($str); $i++) {
      if (ord($str[$i]) == 224) {
        $unicode = ord($str[$i+2]) & 0x3F;
        $unicode |= (ord($str[$i+1]) & 0x3F) << 6;
        $unicode |= (ord($str[$i]) & 0x0F) << 12;
        $res .= chr($unicode-0x0E00+0xA0);
        $i += 2;
      } else {
        $res .= $str[$i];
      }
    }
    return $res;
  }

  /////////////////////////////////////////////////////////////////////
  function tis620_to_utf8
  /////////////////////////////////////////////////////////////////////
  (
    $tis
  ) 
  {
    for ( $i=0 ; $i< strlen($tis) ; $i++ ) {
      $s = substr($tis, $i, 1);
      $val = ord($s);
      if ( $val < 0x80 ) {
        $utf8 .= $s;
      } elseif ( ( 0xA1 <= $val and $val <= 0xDA ) or ( 0xDF <= $val and $val <= 0xFB ) ) {
        $unicode = 0x0E00 + $val - 0xA0;
        $utf8 .= chr( 0xE0 | ($unicode >> 12) );
        $utf8 .= chr( 0x80 | (($unicode >> 6) & 0x3F) );
        $utf8 .= chr( 0x80 | ($unicode & 0x3F) );
      }
    }
    return $utf8;
  }



  /////////////////////////////////////////////////////////////////////
  function replaceNewLine2String
  /////////////////////////////////////////////////////////////////////
  (
    $string_in
  ) 
  {
    $search     = array(Chr(13), Chr(10));
    $replace    = array('##');
    $string_out = str_replace($search, $replace, $string_in);
    return $string_out;
  }

  /////////////////////////////////////////////////////////////////////
  function replaceString2NewLine
  /////////////////////////////////////////////////////////////////////
  (
    $string_in,
    $display_in = 1  // 1 = <BR>,  2 = New line
  ) 
  {
    $search     = array('##');
    if ($display_in == 1) {
      $replace  = array('<BR>');
    } else {
      $replace  = array(Chr(13), Chr(10));
    }
    $string_out = str_replace($search, $replace, $string_in);
    return $string_out;
  }

  /////////////////////////////////////////////////////////////////////
  function replaceNewLine2Space
  /////////////////////////////////////////////////////////////////////
  (
    $string_in
  ) 
  {
    $search     = array(Chr(13), Chr(10));
    $replace    = array(Chr(32));
    $string_out = str_replace($search, $replace, $string_in);
    return $string_out;
  }


  /////////////////////////////////////////////////////////////////////
  function replaceOther2String
  /////////////////////////////////////////////////////////////////////
  (
    $string_in
  ) 
  {
    $search     = array('&#182', '');
    $replace    = array(''); 
    $string_out = str_replace($search,$replace, $string_in);
    return $string_out;
  }

  /////////////////////////////////////////////////////////////////////
  function getData
  /////////////////////////////////////////////////////////////////////
  (
    &$arr_in, 
    $name_in, 
    $def_in
  )
  {
    $return_out = $def_in;
    if (isset( $arr_in[$name_in] )) {
      if (!is_array($return_out)) {
        $return_out = stripslashes($arr_in[$name_in]);
      } else {
        $return_out = $arr_in[$name_in];
      }
    } else {
      $return_out = $def_in;
    }
    if (!isset($return_out)) {
      if (!is_array($return_out)) {
        $return_out = trim($return_out);
        // change %20 to space
        $return_out = str_replace("%20"," ",$return_out);
      }
    }
    return $return_out;
  }

  /////////////////////////////////////////////////////////////////////
  function printHidden
  /////////////////////////////////////////////////////////////////////
  (
    $name_in,
    $value_in
  )
  {
    echo "<input type='hidden' id='$name_in' name='$name_in' value='".$value_in."'>";
  }

  /////////////////////////////////////////////////////////////////////
  function goToPage
  /////////////////////////////////////////////////////////////////////
  (
    $url_in
  )
  {
    echo "<script>FrmSubmit('".$url_in."');</script>";
    exit();
  }


  /////////////////////////////////////////////////////////////////////
  function replaceQuotes2String
  /////////////////////////////////////////////////////////////////////
  (
    $string_in,
    $ckrep_in =0,     // 0 =replace to database ,1= replace to show  ,2= replace to input 
    $selchar_in = 0   // 0=convert all  1=convert only ' 2=convert only "
  ) 
  {
    if ($ckrep_in==0) {
      $search     = array("\r\n");
      $replace    = array('$$');
      $string_in = str_replace($search, $replace, $string_in);
      if ($selchar_in!=2) {
        //replace '
        $search     = array(Chr(39));
        $replace    = array('@@');
        $string_out = str_replace($search, $replace, $string_in);
      }
      if ($selchar_in!=1) {
        //replace "
        $search     = array(Chr(34));
        $replace    = array('&&');
        $string_out = str_replace($search, $replace, $string_out);
      }
      //$string_out = ereg_replace("[\']", "@@",$string_in);
      //$string_out = ereg_replace("[\"]", "&&",$string_out);
    } else if ($ckrep_in==2) {
      $search     = array('$$');
      $replace    = array("\r\n");
      $string_in = str_replace($search, $replace, $string_in);
      if ($selchar_in!=2) {
        //replace '
        $search     = array('@@');
        $replace    = array("<br>");
        $string_out = str_replace($search, $replace, $string_in);
      }
      if ($selchar_in!=1) {
        //replace "
        $search     = array('&&');
        $replace    = array(htmlspecialchars(Chr(34)));
        $string_out = str_replace($search, $replace, $string_out);
      }
    } else {
      if ($selchar_in!=2) {
        //replace '
        $search     = array('@@');
        $replace    = array(Chr(39));
        $string_out = str_replace($search, $replace, $string_in);
      }
      if ($selchar_in!=1) {
        //replace "
        $search     = array('&&');
        $replace    = array(Chr(34));
        $string_out = str_replace($search, $replace, $string_out);
      }
      $string_out = htmlspecialchars($string_out, ENT_QUOTES);
      $search     = array('$$');
      $replace    = array("<br>");
      $string_out = str_replace($search, $replace, $string_out);
      //$string_out = ereg_replace("@@", "'",$string_in);
      //$string_out = ereg_replace("&&", '"',$string_out);
      //$string_out = str_replace("''", "'", $string_out);
    }
    return $string_out;
  }

 

  /////////////////////////////////////////////////////////////////////
  function data2view
  /////////////////////////////////////////////////////////////////////
  (
    $param
  ) 
  {
    // use at tpl before set value input
    $param = str_replace('"','&quot;',$param);
    $param = str_replace("'","&#39;",$param);
    $param = str_replace("##","<br>",$param);
    return $param;
  }




 



  /////////////////////////////////////////////////////////////////////
  function date2db 
  /////////////////////////////////////////////////////////////////////
  (
    $date_in,
    $isshowtime=0
  )
  {
    // $lang is for show
    // format in : 01-Jan-0000 and 01/Jan/0000 and 01-01-0000 and 01/01/0000
    // format out: dd-mm-yy
    if ($date_in != "") {
      $month=GetArrayMonth('en',1);
      list($date,$t)    = array_pad(explode(" ",$date_in),2,"");
      list($hh,$mm,$ss) = array_pad(explode(":",$t),3,"");
      $date = str_replace("/", "-", $date);
      list($d,$mon,$y)  = explode("-",$date);
      if ($y > 2400) {
        $y = $y - 543;
      }
      if (!is_numeric($mon)) {
        $m=sprintf("%02d",array_search(trim($mon),$month));
        $date_out=$d."-".$m."-".$y.(($isshowtime==0)?"":" $hh:$mm");
      } else {
        $date_out = $d."-".$mon."-".$y.(($isshowtime==0)?"":" $hh:$mm");
      }
    }
    $date_out = ($date_in=="")?"":$date_out;
    return trim($date_out);
  }








  /////////////////////////////////////////////////////////////////////
  function phone2tpl 
  /////////////////////////////////////////////////////////////////////
  (
    $phone_in
  ) 
  {
    $prefix=substr($phone_in,0,2);
    if ((strlen($phone_in)>=9) || ($prefix=="08" && strlen($phone_in)==10)) {
      if ($prefix!="08") {
        if (strlen($phone_in)==9) {
          // None-Extention
          $phone_out = substr($phone_in,0,1)."".substr($phone_in,1,4)."".substr($phone_in,5,4);
        } else {
          // Extention number
          $ext = strlen($phone_in)-9;
          $phone_out = substr($phone_in,0,1)."".substr($phone_in,1,4)."".substr($phone_in,5,4+$ext);
        }
      } else {
        $phone_out = substr($phone_in,0,2)."".substr($phone_in,2,4)."".substr($phone_in,6,4);    
      }
    } elseif (trim($phone_in)=="") {
      $phone_out="-";
    } else {
      $phone_out=$phone_in;
    }
    return trim($phone_out);
  }

  /////////////////////////////////////////////////////////////////////
  function idcard2tpl 
  /////////////////////////////////////////////////////////////////////
  (
    $idcard_in
  ) 
  {
    $idcard_out = trim($idcard_in);
    if (strlen($idcard_out)==13) {
      $idcard_out = substr($idcard_in,0,1)."-".substr($idcard_in,1,4)."-";
      $idcard_out.= substr($idcard_in,5,5)."-".substr($idcard_in,10,2)."-".substr($idcard_in,12,1);
    }
    return $idcard_out;
  }

  /////////////////////////////////////////////////////////////////////
  function checkPrivilegeMenu 
  /////////////////////////////////////////////////////////////////////
  (
    $arr_maintmp
  ) 
  {
    //check menu with privilege
    global $conn,$user_permissions;
    $arr_tmp = array();
    $arrayout = array();
    // get svid list
    $svidlist = "";

    foreach ($user_permissions as $tmp) {
      $svidlist .= ($svidlist=="")?"":"|";
      $svidlist .= $tmp[0];
    }

    // check menu
    foreach ($arr_maintmp as $each_chk) {
      if (count($each_chk["ARRAY"]) > 0) {
        $arr_tmp2 = array();
        foreach ($each_chk["ARRAY"] as $each_chk2) {

          if (count($each_chk2["SARRAY"]) > 0) {
            $arr_tmp3 = array();
            foreach ($each_chk2["SARRAY"] as $each_chk3) {
              if (instr($svidlist,$each_chk3["SVID"]) || $each_chk3["SVID"]=="00000000") {
                array_push($arr_tmp3, $each_chk3);
              }
            }
            if (count($arr_tmp3) > 0) {
              $each_chk2["SARRAY"] = $arr_tmp3;
              array_push($arr_tmp2, $each_chk2);
            }
          } else {
            if (instr($svidlist,$each_chk2["SVID"]) || $each_chk2["SVID"]=="00000000") {
              array_push($arr_tmp2, $each_chk2);
            }
          }

        }
        if (count($arr_tmp2) > 0) {
          $each_chk["ARRAY"] = $arr_tmp2;
          array_push($arr_tmp, $each_chk);
        }

      } else {
        // check in string
        if (instr($svidlist,$each_chk["SVID"]) || $each_chk["SVID"]=="00000000") {
          array_push($arr_tmp, $each_chk);
        } else if ($each_chk["SVID"] == "") {
          array_push($arr_tmp, $each_chk);
        }
      }
    }
    return $arr_tmp;
  }

  /////////////////////////////////////////////////////////////////////
  function getMenuName 
  /////////////////////////////////////////////////////////////////////
  (
    $menu_in,
    $smenu_in
  ) 
  {
    $menu_ret = "";
    $arr_menu = \VP\MenuLib\getAllMenu();
    foreach ($arr_menu as $eachmenu) {
      if (isset($eachmenu["ARRAY"])) {
        foreach ($eachmenu["ARRAY"] as $eachmenu2) {
          if (strtolower(trim($eachmenu2["MENU"]))==strtolower(trim($menu_in))) {
            $menu_ret = $eachmenu["TITLE"]." > ".$eachmenu2["TITLE"];
          }
        }
      } else {
        if (strtolower(trim($eachmenu["MENU"]))==strtolower(trim($menu_in))) {
          $menu_ret = $eachmenu["TITLE"];
        }
      }
    }
    return $menu_ret;
  }


  /////////////////////////////////////////////////////////////////////
  function SendNotify
  /////////////////////////////////////////////////////////////////////
  (
    $message_in
  )
  {
    $token_in = "";
    if (getenv("SERVERS_STATE")=="PRODUCTION") {
      $token_in = "https://chat.googleapis.com/v1/spaces/AAAA4CKMRuk/messages?key=AIzaSyDdI0hCZtE6vySjMm-WEfRq3CPzqKqqsHI&token=4D8P6bSgFD8_qrP3CfJlLbpunbRcNkSJD37DtWCFaT8";
    } else {
      $token_in = "https://chat.googleapis.com/v1/spaces/AAAA4CKMRuk/messages?key=AIzaSyDdI0hCZtE6vySjMm-WEfRq3CPzqKqqsHI&token=4D8P6bSgFD8_qrP3CfJlLbpunbRcNkSJD37DtWCFaT8";
    }
    $cmd     = "curl -sk --connect-timeout 10 --max-time 10 -H 'Content-Type: application/json' -X POST -d '{\"text\": \"$message_in\"}' \"$token_in\" ";
    $result = trim(shell_exec($cmd));
    $obj = json_decode($result, true);
    if (isset($obj['error'])) {
      $writelog = "Failed";
    } else {
      $writelog = "Success";
    }

    $logfile = "../log/notify.".date("Ymd");
    $fp = fopen($logfile,"a");
    fwrite($fp,"[".date("Y-m-d H:i:s")."][result=".$writelog."][Message=".$message_in."]<br>\n");
    fclose($fp);
  }






  /////////////////////////////////////////////////////////////////////
  function writelog
  /////////////////////////////////////////////////////////////////////
  (
    $logtype_in,
    $data_in
  )
  {
    $logtype_in = trim($logtype_in);
    if ($logtype_in != "") {
      $logfilepath = "/data/logstore/log/";
      // เช็คว่ามี Folder หรือไม่ ถ้าไม่มีให้สร้างใหม่
      if (!is_dir($logfilepath)) {
        // 0755 คือ Permission พื้นฐานที่ปลอดภัย (หรือปรับเป็น 0777 หากติดปัญหา Permission)
        // true คือคำสั่งให้สร้าง Folder ซ้อนกันได้ (Recursive)
        mkdir($logfilepath, 0755, true); 
      }

      $logfilename = $logtype_in.".".date("Ymd").".log";
      if (!file_exists($logfilepath.$logfilename)) {
        shell_exec('find '.$logfilepath.' -name "*.gz" -mtime +7 -exec rm -f {} \; 1>/dev/null 2>/dev/null');
        shell_exec('find '.$logfilepath.' -name "copyfile.*" -mtime +3 -exec gzip {} \; 1>/dev/null 2>/dev/null');
        shell_exec('find '.$logfilepath.' -name "maillog.*" -mtime +3 -exec gzip {} \; 1>/dev/null 2>/dev/null');
        shell_exec('find '.$logfilepath.' -name "mailtext.*" -mtime +3 -exec gzip {} \; 1>/dev/null 2>/dev/null');
        shell_exec('find '.$logfilepath.' -name "*.log" -mtime +3 -exec gzip {} \; 1>/dev/null 2>/dev/null');
      }
        file_put_contents($logfilepath.$logfilename,$data_in."|\n",FILE_APPEND);
    }
  }

  /////////////////////////////////////////////////////////////////////
  function writepdflog
  /////////////////////////////////////////////////////////////////////
  (
    $logtype_in,
    $data_in
  )
  {
    $logtype_in = trim($logtype_in);
    if ($logtype_in != "") {
      $logfilepath = "../log/";
      $logfilename = $logtype_in.".".date("Ymd").".log";
      file_put_contents($logfilepath.$logfilename,$data_in."|\n",FILE_APPEND);
    }
  }





  /////////////////////////////////////////////////////////////////////
  function monthfullth
  /////////////////////////////////////////////////////////////////////
  (
    $monthnumber
  )
  {
    $montharr=array("","มกราคม","กุมภาพันธ์","มีนาคม","เมษายน","พฤษภาคม","มิถุนายน","กรกฎาคม","สิงหาคม","กันยายน","ตุลาคม","พฤศจิกายน","ธันวาคม");
    $monthnum1 = intval($monthnumber);
    $monthnumber = $montharr[$monthnum1];
    return $monthnumber;
  }

  /////////////////////////////////////////////////////////////////////
  function monthth
  /////////////////////////////////////////////////////////////////////
  (
    $monthnumber
  )
  {
    $montharr=array("","ม.ค.","ก.พ.","มี.ค.","เม.ย.","พ.ค.","มิ.ย.","ก.ค.","ส.ค.","ก.ย.","ต.ค.","พ.ย.","ธ.ค.");
    $monthnum1 = intval($monthnumber);
    $monthnumber = $montharr[$monthnum1];
    return $monthnumber;
  }

  /////////////////////////////////////////////////////////////////////
  function monthnum
  /////////////////////////////////////////////////////////////////////
  (
    $monthth
  )
  {
    if($monthth == "ม.ค."){
      $monthnum="01";
    }elseif($monthth == "ก.พ."){
      $monthnum="02";
    }elseif($monthth == "มี.ค."){
      $monthnum="03";
    }elseif($monthth == "เม.ย."){
      $monthnum="04";
    }elseif($monthth == "พ.ค."){
      $monthnum="05";
    }elseif($monthth == "มิ.ย."){
      $monthnum="06";
    }elseif($monthth == "ก.ค."){
      $monthnum="07";
    }elseif($monthth == "ส.ค."){
      $monthnum="08";
    }elseif($monthth == "ก.ย."){
      $monthnum="09";
    }elseif($monthth == "ต.ค."){
      $monthnum="10";
    }elseif($monthth == "พ.ย."){
      $monthnum="11";
    }elseif($monthth == "ธ.ค."){
      $monthnum="12";
    }
    return $monthnum;
  }

  /////////////////////////////////////////////////////////////////////
  function monthfullnum
  /////////////////////////////////////////////////////////////////////
  (
    $monthth
  )
  {
    if($monthth == "มกราคม"){
      $monthnum="01";
    }elseif($monthth == "กุมภาพันธ์"){
      $monthnum="02";
    }elseif($monthth == "มีนาคม"){
      $monthnum="03";
    }elseif($monthth == "เมษายน"){
      $monthnum="04";
    }elseif($monthth == "พฤษภาคม"){
      $monthnum="05";
    }elseif($monthth == "มิถุนายน"){
      $monthnum="06";
    }elseif($monthth == "กรกฎาคม"){
      $monthnum="07";
    }elseif($monthth == "สิงหาคม"){
      $monthnum="08";
    }elseif($monthth == "กันยายน"){
      $monthnum="09";
    }elseif($monthth == "ตุลาคม"){
      $monthnum="10";
    }elseif($monthth == "พฤศจิกายน"){
      $monthnum="11";
    }elseif($monthth == "ธันวาคม"){
      $monthnum="12";
    }
    return $monthnum;
  }

/////////////////////////////////////////////////////////////////////
function dateShowToIso
/////////////////////////////////////////////////////////////////////
(
  $dateStr,
  $tz = '+07:00'
) {
  $dateStr = trim((string)$dateStr);
  if ($dateStr === '') return '';

  // Try several common input formats
  $formats = array('d-m-Y H:i:s', 'd-m-Y H:i', 'Y-m-d\TH:i:s.uP', 'Y-m-d H:i:s');
  foreach ($formats as $fmt) {
    $dt = \DateTime::createFromFormat($fmt, $dateStr, new \DateTimeZone($tz));
    if ($dt !== false) {
      // ensure timezone and return with microseconds and offset
      $dt->setTimezone(new \DateTimeZone($tz));
      return $dt->format('Y-m-d\TH:i:s.uP');
    }
  }

  // Fallback: try strtotime parsing
  $ts = strtotime($dateStr);
  if ($ts !== false) {
    $dt = new \DateTime('@' . $ts);
    $dt->setTimezone(new \DateTimeZone($tz));
    return $dt->format('Y-m-d\TH:i:s.uP');
  }

  // If parsing fails, return original string for visibility
  return $dateStr;
}


/////////////////////////////////////////////////////////////////////
function iso2thdate
/////////////////////////////////////////////////////////////////////
(
  $iso_datetime,
  $lang = 'th',
  $show_time = false
)
{
  $out = '';
  if (trim($iso_datetime) == '') {
    return $out;
  }

  try {
    $dt = new \DateTime($iso_datetime);
  } catch (\Exception $e) {
    return $out;
  }

  $day = $dt->format('d');
  $month_num = intval($dt->format('n'));
  $year = intval($dt->format('Y'));
  if ($lang == 'th') {
    $year = $year + 543;
  }
  $arr_month = GetArrayMonth($lang, 1);
  $month = isset($arr_month[$month_num]) ? $arr_month[$month_num] : $dt->format('M');

  $out = $day . ' ' . $month . ' ' . $year;
  if ($show_time) {
    $out .= ' ' . $dt->format('H:i');
  }

  return $out;
}



  /////////////////////////////////////////////////////////////////////
  function pyshowthai2date
  /////////////////////////////////////////////////////////////////////
  (
    $strdate,  // 31 ธันวาคม 2565 | 31 ธ.ค. 2565
    $ismonthfull=0,
    $isfull=0
  )
  {
    if($strdate != ""){
      $strdate_arr=explode(" ",$strdate);
      $strdate_day=sprintf("%02d", $strdate_arr[0]);
      if ($ismonthfull == '1') {
        $strdate_month=monthfullnum($strdate_arr[1]);
      } else {
        $strdate_month=monthnum($strdate_arr[1]);
      }
      if (intval($strdate_arr[2]) > 2400) {
        $strdate_yearen = $strdate_arr[2] - 543;
      }
      if ($isfull == '1') {
        $strdate=$strdate_yearen."-".$strdate_month."-".$strdate_day;  // 2022-12-31
        if($strdate_arr[3] != ""){
          $settime=$strdate_arr[3];
          $strdate .= "T".$settime;  // 2022-12-31T23:59
        } else {
          $strdate .= "T00:00:00";   // 2022-12-31T00:00:00
        }
      } else {
        $strdate=$strdate_day."-".$strdate_month."-".$strdate_yearen;  // 31-12-2022
        if($strdate_arr[3] != ""){
          $settime=$strdate_arr[3];
          $strdate .= " ".$settime;  // 31-12-2022 23:59
        }
      }
    }
    return $strdate;
  }


  /////////////////////////////////////////////////////////////////////
  function pydate2show
  /////////////////////////////////////////////////////////////////////
  (
    $strdate,            //input 2021-04-13T10:26:53 
    $lang,
    $format, // 1: dd fullmonth yyyy   2: dd shotmonth yyyy  3: dd/mm/yyyy  4: dd SHOTMONTH yyyy   5: dd shotmonth yy   6:yyyy-mm-ddThh:mi 7: dd-mm-yyyy
    $istime = 0
  ) {
    $date_out = '';
    $strdate_tmp=$strdate;
    if ($strdate != "") {
      $cktime = substr($strdate,-1);
      if ($cktime == "Z") {
        $date = new \DateTime($strdate); 
        $date->setTimezone(new \DateTimeZone('Asia/Bangkok'));
        $strdate_tmp = $date->format('Y-m-d\TH:i:s');
      }

      $strdate_arr = explode("T", $strdate_tmp);
      $data_tmp = explode("-", $strdate_arr[0]);
      $strdate_day = sprintf("%02d", $data_tmp[2]);
      $strdate_year = $data_tmp[0];

      $strdate_month = '';
      $arr_month = array();

      if ($lang == 'th') {
        $strdate_year = strval(intval($strdate_year) + 543);
      }
      if ($format == 1) {
        $arr_month = GetArrayMonth($lang, 0);
        $strdate_month = $arr_month[intval($data_tmp[1])];
        $date_out = $strdate_day . " " . $strdate_month . " " . $strdate_year;  // dd fullmonth yyyy
      } elseif($format == 2) { 
        $arr_month = GetArrayMonth($lang,  1);
        $strdate_month = $arr_month[intval($data_tmp[1])];
        $date_out = $strdate_day . " " . $strdate_month . " " . $strdate_year;  //dd shotmonth yyyy
      } elseif($format == 3) { 
        $date_out = $strdate_day . "/" . $data_tmp[1] . "/" . $strdate_year;  // dd/mm/yyyy
      } elseif($format == 4) {
        // 17 OCT 2031 (EN) / 17 ต.ค. 2574 
        $arr_month = GetArrayMonth($lang, 1);            // short month
        $strdate_month = strtoupper($arr_month[intval($data_tmp[1])]); // OCT
        $strdate_day = strval(intval($data_tmp[2]));     
        $date_out = $strdate_day . " " . $strdate_month . " " . $strdate_year;
      } elseif($format == 5) {
        // 11 พ.ค. 66
        $arr_month = GetArrayMonth($lang, 1); // short month
        $strdate_month = $arr_month[intval($data_tmp[1])];
        $strdate_day = strval(intval($data_tmp[2])); 
        $strdate_year_short = substr($strdate_year, -2);
        $date_out = $strdate_day . " " . $strdate_month . " " . $strdate_year_short;
      } elseif($format == 6) {      
        $date_out = $strdate_tmp;
      } elseif($format == 7) {
        $date_out = $strdate_day . "-" . $data_tmp[1] . "-" . $strdate_year;  // dd/mm/yyyy
      } else {
        $arr_month = GetArrayMonth($lang,  1);
        $strdate_month = $arr_month[intval($data_tmp[1])];
        $date_out = $strdate_day . " " . $strdate_month . " " . $strdate_year;   // dd fullmonth yyyy
      }

      if ($istime == '1' && $format != 6) {
        if (isset($strdate_arr[1])) {
          $arr_time = explode(":", $strdate_arr[1]);
          $date_out .= ", " . $arr_time[0] . ':' . $arr_time[1];
        } else {
          $date_out .= ", 00:00";
        }
      } elseif ($istime == '2' && $format != 6) {

        if (isset($strdate_arr[1])) {
          $arr_time = explode(":", $strdate_arr[1]);
          $date_out .= " เวลา " . $arr_time[0] . ':' . $arr_time[1];
        } else {
          $date_out .= " 00:00";
        }
      } elseif ($istime == '3' && $format != 6) {
        if (isset($strdate_arr[1])) {
          $arr_time = explode(":", $strdate_arr[1]);
          $date_out .= " " . $arr_time[0] . ':' . $arr_time[1];
        } else {
          $date_out .= " 00:00:00";
        }
      }

    }
    return $date_out;
  }

  /////////////////////////////////////////////////////////////////////
  function picker2dbdate
  /////////////////////////////////////////////////////////////////////
  (
    $date_in
  ) {
    // dd/mm/yyyy => yyyy-mm-dd
    $date_out = trim($date_in);
    if ($date_out != "") {
      list($d, $m, $yyyy) = explode("/", $date_out);
      if ($yyyy > 2400) {
        $yyyy = $yyyy - 543;
      }
      $date_out = $yyyy . "-" . $m . "-" . $d;
    }
    return $date_out;
  }

  /////////////////////////////////////////////////////////////////////
  function py2shownotime
  /////////////////////////////////////////////////////////////////////
  (
    $str                            // 01-01-2021 => 01 มกราคม 2564
  ) {
    if ($str != "") {
      //set date
      $arr = explode('T', $str);
      $arr_month = array("", "มกราคม", "กุมภาพันธ์", "มีนาคม", "เมษายน", "พฤษภาคม", "มิถุนายน", "กรกฎาคม", "สิงหาคม", "กันยายน", "ตุลาคม", "พฤศจิกายน", "ธันวาคม");
      $arr_date = explode('-', $arr[0]);
      $yearth = $arr_date[2] + 543;
      $month = $arr_date[1];
      $day = intval($arr_date[0]);
      $monthclean = intval($month);
      $monthth = $arr_month[$monthclean];
      $datereal = $day . " " . $monthth . " " . $yearth;
    }
    return $datereal;
  }

  /////////////////////////////////////////////////////////////////////
  function date2show
  /////////////////////////////////////////////////////////////////////
  (
    $strdate,            //input 31-12-2025 10:26
    $lang,
    $format, // 1: dd fullmonth yyyy   2: dd shotmonth yyyy  3: dd/mm/yyyy
    $istime = 0
  ) {
    $date_out = '';
    $strdate_tmp=$strdate;
    if ($strdate != "") {
      $strdate_arr = explode(" ", $strdate_tmp);
      $data_tmp = explode("-", $strdate_arr[0]);
      $strdate_day = sprintf("%02d", $data_tmp[0]);
      $strdate_year = $data_tmp[2];

      $strdate_month = '';
      $arr_month = array();

      if ($lang == 'th') {
        $strdate_year = strval(intval($strdate_year) + 543);
      }
      if ($format == 1) {
        $arr_month = GetArrayMonth($lang, 0);
        $strdate_month = $arr_month[intval($data_tmp[1])];
        $date_out = $strdate_day . " " . $strdate_month . " " . $strdate_year;  // dd fullmonth yyyy
      } elseif($format == 2) { 
        $arr_month = GetArrayMonth($lang,  1);
        $strdate_month = $arr_month[intval($data_tmp[1])];
        $date_out = $strdate_day . " " . $strdate_month . " " . $strdate_year;  //dd shotmonth yyyy
      } elseif($format == 3) { 
        $date_out = $strdate_day . "/" . $data_tmp[1] . "/" . $strdate_year;  // dd/mm/yyyy
      }

      if ($istime == '1') {
        if (isset($strdate_arr[1])) {
          $arr_time = explode(":", $strdate_arr[1]);
          $date_out .= " " . $arr_time[0] . ':' . $arr_time[1];
        } else {
          $date_out .= " 00:00";
        }
      }
    }
    return $date_out;
  }

  /////////////////////////////////////////////////////////////////////
  function getbit
  /////////////////////////////////////////////////////////////////////
  ( 
    $data_in,
    $bit_in
  ) 
  {
    $result = 0;
    $data_tmp = $data_in;
    if ($bit_in <= 31 && $bit_in >= 1) {
      for ($i=31;$i>$bit_in;$i--) {
        $bitval = pow(2, $i-1);
        if ($data_tmp >= $bitval) {
          $data_tmp -= $bitval;
        }
      }
      if ($data_tmp >= pow(2, $bit_in-1)) {
        $result = 1;
      }
    }
    return $result;
  }

  /////////////////////////////////////////////////////////////////////
  function setbit
  /////////////////////////////////////////////////////////////////////
  ( 
    $data_in,
    $bit_in,
    $val_in
  ) 
  {
    $result = $data_in;
    if (getbit($data_in,$bit_in)==0 && $val_in==1) {
      $result += pow(2, $bit_in-1);
    } elseif (getbit($data_in,$bit_in)==1 && $val_in==0) {
      $result -= pow(2, $bit_in-1);
    }
    return $result;
  }

  /////////////////////////////////////////////////////////////////////
  function dateDiv
  /////////////////////////////////////////////////////////////////////
  (
    $t1,$t2
  )
  { // วันที่ที่รูปแบบ 2006-03-27 21:39:12
    $t1Arr=splitTime($t1);
    $t2Arr=splitTime($t2);
    $Time1=mktime($t1Arr["h"], $t1Arr["m"], $t1Arr["s"], $t1Arr["M"], $t1Arr["D"], $t1Arr["Y"]);
    $Time2=mktime($t2Arr["h"], $t2Arr["m"], $t2Arr["s"], $t2Arr["M"], $t2Arr["D"], $t2Arr["Y"]);
    $TimeDiv=$Time2-$Time1;
    $Time["D"]=intval($TimeDiv/86400); // วัน
    $Time["H"]=intval(($TimeDiv%86400)/3600); // ชั่วโมง
    $Time["M"]=intval((($TimeDiv%86400)%3600)/60); // นาที
    $Time["S"]=intval(((($TimeDiv%86400)%3600)%60)); // วินาที
    return $Time;
  }

  /////////////////////////////////////////////////////////////////////
   function splitTime
  /////////////////////////////////////////////////////////////////////
  (
    $time
  )
  { // เวลาในรูปแบบ 2006-03-27 21:39:12 
    $timeArr["Y"]= substr($time,2,2);
    $timeArr["M"]= substr($time,5,2);
    $timeArr["D"]= substr($time,8,2);
    $timeArr["h"]= substr($time,11,2);
    $timeArr["m"]= substr($time,14,2);
    $timeArr["s"]= substr($time,17,2);
    return $timeArr;
  }

  /////////////////////////////////////////////////////////////////////
  function arabic_to_thai
  /////////////////////////////////////////////////////////////////////
  (
    $str_return
  )
  {
    $numthai = array("๑","๒","๓","๔","๕","๖","๗","๘","๙","๐");
    $numarabic = array("1","2","3","4","5","6","7","8","9","0");
    $str_return = str_replace($numarabic,$numthai,$str_return);
    return $str_return;
  }

  /////////////////////////////////////////////////////////////////////
  function thai_to_arabic
  /////////////////////////////////////////////////////////////////////
  (
    $str_return
  )
  {
    $numthai = array("๑","๒","๓","๔","๕","๖","๗","๘","๙","๐");
    $numarabic = array("1","2","3","4","5","6","7","8","9","0");
    $str_return = str_replace($numthai,$numarabic,$str_return);
    return $str_return;
  }

  /////////////////////////////////////////////////////////////////////
  function pycalendar2search
  /////////////////////////////////////////////////////////////////////
  (
    $strdate        // 31/01/2023 to 2023-01-31T00:00
  )
  {
    if ($strdate != "") {
      $date_arr = explode("/",$strdate);
      $d        = sprintf("%02d", $date_arr[0]);
      $m        = $date_arr[1];
      $y        = (intval($date_arr[2])>2500)?intval($date_arr[2])-543:$date_arr[2];
      $strdate  = $y."-".$m."-".$d;
      $strdate .= "T00:00:00";
    }
    return $strdate;
  }


  /////////////////////////////////////////////////////////////////////
  function get_client_ip
  /////////////////////////////////////////////////////////////////////
  (
  ) 
  {
    $ipaddress = '';
    if (getenv('HTTP_CLIENT_IP')) {
        $ipaddress = getenv('HTTP_CLIENT_IP');
    } elseif(getenv('HTTP_X_FORWARDED_FOR')) {
        $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
    } elseif(getenv('HTTP_X_FORWARDED')) {
        $ipaddress = getenv('HTTP_X_FORWARDED');
    } elseif(getenv('HTTP_FORWARDED_FOR')) {
        $ipaddress = getenv('HTTP_FORWARDED_FOR');
    } elseif(getenv('HTTP_FORWARDED')) {
       $ipaddress = getenv('HTTP_FORWARDED');
    } elseif(getenv('REMOTE_ADDR')) {
        $ipaddress = getenv('REMOTE_ADDR');
    } else {
        $ipaddress = 'UNKNOWN';
    }
    return $ipaddress;
  }

  /////////////////////////////////////////////////////////////////////
  function get_builtno
  /////////////////////////////////////////////////////////////////////
  (
  )
  {
    $builtno = '-';
    if (file_exists("../app/built.conf")) {
      $arr_built = file("../app/built.conf");
      $builtno = trim($arr_built[0]);
    }
    return $builtno;
  }

  /////////////////////////////////////////////////////////////////////
  function ckprivilege
  /////////////////////////////////////////////////////////////////////
  (
    $arr_privilege,
    $privilege
  )
  {
    $ck = array_search($privilege,$arr_privilege);
    $ck =($ck !='')?1:0;
    return $ck;
  }

/////////////////////////////////////////////////////////////////////
function checkidcard
/////////////////////////////////////////////////////////////////////
(
  $cardid, 
  &$error_message = null, 
  $validate_only = false
)
{
  if (trim($cardid) == "") {
    $error_message = ERR_CANNOT_NULL;
    return false;
  }

  if (!preg_match('/^[0-9]+$/', $cardid)) {
    $error_message = str_replace('{value}', '0-9', ERR2_PHOWNERINFO_PHW_CITIZENID_INVALID_CHAR);
    return false;
  }

  if (strlen($cardid) < 13) {
    $error_message = str_replace('{value}', '13', ERR2_PHOWNERINFO_PHW_CITIZENID_LEN_NOT_ENOUGH);
    return false;
  }

  if (strlen($cardid) > 13) {
    $error_message = str_replace('{value}', '13', ERR2_PHOWNERINFO_PHW_CITIZENID_LEN_EXCEED);
    return false;
  }

  if ($validate_only) {
    $error_message = null;
    return true;
  }

  $num1 = substr($cardid, 0, 1);
  $num2 = substr($cardid, 1, 1);
  $num3 = substr($cardid, 2, 1);
  $num4 = substr($cardid, 3, 1);
  $num5 = substr($cardid, 4, 1);
  $num6 = substr($cardid, 5, 1);
  $num7 = substr($cardid, 6, 1);
  $num8 = substr($cardid, 7, 1);
  $num9 = substr($cardid, 8, 1);
  $num10 = substr($cardid, 9, 1);
  $num11 = substr($cardid, 10, 1);
  $num12 = substr($cardid, 11, 1);
  $num13 = substr($cardid, 12, 1);

  $cal_num1 = intval($num1) * 13;
  $cal_num2 = intval($num2) * 12;
  $cal_num3 = intval($num3) * 11;
  $cal_num4 = intval($num4) * 10;
  $cal_num5 = intval($num5) * 9;
  $cal_num6 = intval($num6) * 8;
  $cal_num7 = intval($num7) * 7;
  $cal_num8 = intval($num8) * 6;
  $cal_num9 = intval($num9) * 5;
  $cal_num10 = intval($num10) * 4;
  $cal_num11 = intval($num11) * 3;
  $cal_num12 = intval($num12) * 2;

  $cal_sum = $cal_num1 + $cal_num2 + $cal_num3 + $cal_num4 + $cal_num5 + $cal_num6 + $cal_num7 + $cal_num8 + $cal_num9 + $cal_num10 + $cal_num11 + $cal_num12;

  $cal_mod = $cal_sum % 11;
  $cal_2 = 11 - $cal_mod;

  if (substr($cal_2, -1, 1) == $num13) {
    $error_message = null;
    return true;
  } else {
    $error_message = ERR2_PHOWNERINFO_PHW_CITIZENID_INVALID_DIGIT;
    return false;
  }
}


/////////////////////////////////////////////////////////////////////
function copyfile
/////////////////////////////////////////////////////////////////////
(
  $arr_copyfile, 
)
{
  $folder =date('Y').date('m');
  $path_tmp="/data/filestore/$folder";
  if (!is_dir($path_tmp)) {
    mkdir($path_tmp);
  }
  $yesterday = date('d-m-Y', strtotime("-1 days"));
  $today = date('d-m-Y');
  if( isset($arr_copyfile) ) {
    foreach($arr_copyfile as  $filename) {
        $tmp = explode(".", $filename);
        //doc_40573886 20251206124354.png
        $filedate =substr($tmp[0],12);
        $filedate =substr($filedate,0,8);
        $y =substr($filedate,0,4);
        $m =substr($filedate,4,2);
        $d =substr($filedate,6);
        $filedate_tmp="$d-$m-$y";
        //echo "<br/><br/><br/>===$yesterday ===$today ===$filedate_tmp";
        if ( $filedate_tmp ==$yesterday || $filedate_tmp==$today  ){
          $source= '/data/filetemp/'.$filename;
          $destination =$path_tmp.'/'.$filename;
          copy($source,$destination);
        }

    }
  }

}


/////////////////////////////////////////////////////////////////////
function copyviewfile
/////////////////////////////////////////////////////////////////////
(
  $filename, 
)
{
    $file = "/data/filetemp/".$filename;
    if ($file !='') {
      if (!file_exists($file)) {
        // find in temp cache
        //doc_40573886 20251206124354.png
        $tmp = explode(".", $filename);
        $filedate =substr($tmp[0],12);
        $folder =substr($filedate,0,6);
        $sourcefile = "/data/filestore/".$folder."/".$filename;
        if  (file_exists($sourcefile) ){
          copy($sourcefile,$file);
        }
      }
    }

    return $file;

}

  /////////////////////////////////////////////////////////////////////
  function dateupload2show
  /////////////////////////////////////////////////////////////////////
  (
    $strdate,            //input 6-11-2568 13:43
    $lang
  )
  {
    $date_out ='';
    if($strdate != ""){
      $strdate_arr=explode(" ",$strdate);
      $data_tmp=explode("-",$strdate_arr[0]);
      $strdate_day=sprintf("%02d", $data_tmp[0]);
      $strdate_year =$data_tmp[2]; 

      $strdate_month ='';
      $arr_month =array();
      $arr_month=GetArrayMonth( $lang ,  1 );
      $strdate_month=$arr_month[intval($data_tmp[1])];
      if ($lang =='th'){
        $strdate_year =strval(intval($strdate_year)+543);
      }
      $date_out=$strdate_day." ".$strdate_month." ".$strdate_year;  // DD MM YYYY
    }

    return $date_out;
  }

  function getTimeRange($arr_check, $startTime, $endTime) {
    // 1. นำ $arr_check มาตั้งเป็นค่าเริ่มต้นของ Array เลย
    $timeList = $arr_check;

    // 2. ดึงชื่อ Key ออกมาจาก Array ตัวแรกของ $arr_check
    $firstItem = reset($arr_check); // ดึงข้อมูลก้อนแรกออกมา
    $keys = array_keys($firstItem); // ดึงชื่อ Key ออกมาเป็น Array
    
    // กำหนดตัวแปรเก็บชื่อ Key (พร้อมใส่ Fallback ป้องกัน Error เผื่อส่ง Array ว่างมา)
    $keyId = isset($keys[0]) ? $keys[0] : "id"; 
    $keyStatus = isset($keys[1]) ? $keys[1] : "status";

    // 3. แปลงข้อความเวลาเป็น Timestamp
    $start = strtotime($startTime);
    $end = strtotime($endTime);

    // 4. วนลูปสร้างเวลา
    for ($time = $start; $time <= $end; $time += 1800) {
      $hour = (int)date('H', $time);
      $minute = (int)date('i', $time);
      
      $id = ($hour * 2) + ($minute === 30 ? 2 : 1);
      $status = date('H:i', $time);
      
      // 5. เพิ่มข้อมูลลงใน Array โดยใช้ชื่อ Key ที่ดึงมาได้จาก $arr_check
      $timeList[] = array(
          $keyId => $id, 
          $keyStatus => $status
      );
    }

    return $timeList;
  }

  function getTimeRangeString($arr_check, $startTime, $endTime) {
    // 1. นำ $arr_check มาตั้งเป็นค่าเริ่มต้นของ Array เลย
    $timeList = $arr_check;

    // 2. ดึงชื่อ Key ออกมาจาก Array ตัวแรกของ $arr_check
    $firstItem = reset($arr_check); // ดึงข้อมูลก้อนแรกออกมา
    $keys = array_keys($firstItem); // ดึงชื่อ Key ออกมาเป็น Array
    
    // กำหนดตัวแปรเก็บชื่อ Key (พร้อมใส่ Fallback ป้องกัน Error เผื่อส่ง Array ว่างมา)
    $keyId = isset($keys[0]) ? $keys[0] : "id"; 
    $keyStatus = isset($keys[1]) ? $keys[1] : "status";

    // 3. แปลงข้อความเวลาเป็น Timestamp
    $start = strtotime($startTime);
    $end = strtotime($endTime);

    // 4. วนลูปสร้างเวลา
    for ($time = $start; $time <= $end; $time += 1800) {
      $hour = (int)date('H', $time);
      $minute = (int)date('i', $time);
      
      $id = ($hour * 2) + ($minute === 30 ? 2 : 1);
      $status = date('H:i', $time);
      
      // 5. เพิ่มข้อมูลลงใน Array โดยใช้ชื่อ Key ที่ดึงมาได้จาก $arr_check
      $timeList[] = array(
          $keyId => $status, 
          $keyStatus => $status
      );
    }

    return $timeList;
  }

  /////////////////////////////////////////////////////////////////////
  function GenPDF
  /////////////////////////////////////////////////////////////////////
  (
    $content_in,
    $file_in          = "",
    $showwatermark_in = "",
    $paper_in         = "",
    $footer_in        = ""
  ) 
  {
    $autoload = realpath(__DIR__ . '/../phpplugins/vendor/autoload.php');
    if ($autoload && file_exists($autoload)) {
      require_once $autoload;
    }
    ini_set("memory_limit","-1");
    // Set paper
    if ($paper_in =="") { 
      $config = [
        'format' => [220,340]
      ];
    } else {
      $config = [
        'format' => [250,340],
        'orientation' => 'L'
      ];
    }
    $mpdf = new \Mpdf\Mpdf($config);
    // Set title
    $mpdf->SetTitle('กรมการจัดหางาน กระทรวงแรงงาน');
    $mpdf->SetAuthor('กรมการจัดหางาน กระทรวงแรงงาน');
    $mpdf->SetCreator('กรมการจัดหางาน กระทรวงแรงงาน');
    // Set footer with microtext
    if ($footer_in =="") {
      $footer_format = array (
        'odd' => array (
            'L' => array (
                'content' => '',
                'font-size' => 10,
                'font-style' => 'R',
                'font-family' => 'thsarabun',
                'color'=>'#000000'
            ),
            'C' => array (
                'content' => '',
                'font-size' => 10,
                'font-style' => 'R',
                'font-family' => 'thsarabun',
                'color'=>'#000000'
            ),
            'R' => array (
                'content' => 'กรมการจัดหางาน กระทรวงแรงงาน<br>DEPARTMENT OF EMPLOYMENT',
                'font-size' => 5,
                'font-style' => 'R',
                'font-family' => 'thsarabun',
                'color'=>'#000000'
            ),
            'line' => 0,
        ),
        'even' => array (
            'L' => array (
                'content' => '',
                'font-size' => 10,
                'font-style' => 'R',
                'font-family' => 'thsarabun',
                'color'=>'#000000'
            ),
            'C' => array (
                'content' => '',
                'font-size' => 10,
                'font-style' => 'R',
                'font-family' => 'thsarabun',
                'color'=>'#000000'
            ),
            'R' => array (
                'content' => 'กรมการจัดหางาน กระทรวงแรงงาน<br>DEPARTMENT OF EMPLOYMENT',
                'font-size' => 5,
                'font-style' => 'R',
                'font-family' => 'thsarabun',
                'color'=>'#000000'
            ),
            'line' => 0,
        )
      );
      $mpdf->SetFooter($footer_format);
    }
    // Load css
    $cssPath = realpath(__DIR__ . '/../html/htmlplugins/generic/css/mpdf_style.css');
    if ($cssPath && file_exists($cssPath)) {
      $stylesheet = file_get_contents($cssPath);
      $mpdf->WriteHTML($stylesheet, 1);
    }
    // Show water mark
    if ($showwatermark_in) {
      // SetWatermarkImage ( string $src [, float $alpha [, mixed $size [, mixed $position ]]])
      $mpdf->SetWatermarkImage(__DIR__ . '/../html/htmlplugins/generic/images/doe_watermark.png',0.05,array(100,100),'F');
      $mpdf->showWatermarkImage = true;
      //$mpdf->SetWatermarkText('กรมการจัดหางาน กระทรวงแรงงาน',0.05);
      //$mpdf->showWatermarkText = true;
      //$mpdf->watermark_font = 'thsarabun';
    }
    // Write content
    $arr_data = explode("[addpage]",$content_in);
    foreach ($arr_data as $key=>$eachdata) {
      if ($key > 0) {
        $mpdf->AddPage();
      }
      $mpdf->WriteHTML($eachdata);
      if ($footer_in != "") {
        $mpdf->SetHTMLFooter($footer_in);
      }
    }
    // Prevent Header Error
    if (ob_get_contents()) ob_end_clean();
    if ($file_in !='' ) {
      $mpdf->Output($file_in,'F');
    } else {
      $mpdf->Output();
    }
  }

  /////////////////////////////////////////////////////////////////////
  function GenOverPDF
  /////////////////////////////////////////////////////////////////////
  (
    $sourcefile_in,
    $content_in,
    $file_in          = "",
    $showwatermark_in = "",
    $paper_in         = "",
    $footer_in        = ""
  ) 
  {
    $autoload = realpath(__DIR__ . '/../phpplugins/vendor/autoload.php');
    if ($autoload && file_exists($autoload)) {
      require_once $autoload;
    }
    ini_set("memory_limit","-1");
    // Set paper
    if ($paper_in =="") { 
      $config = [
        'format' => [220,340]
      ];
    } else {
      $config = [
        'format' => [250,340],
        'orientation' => 'L'
      ];
    }
    $mpdf = new \Mpdf\Mpdf($config);
    // Set title
    $mpdf->SetTitle('กรมการจัดหางาน กระทรวงแรงงาน');
    $mpdf->SetAuthor('กรมการจัดหางาน กระทรวงแรงงาน');
    $mpdf->SetCreator('กรมการจัดหางาน กระทรวงแรงงาน');
    // Set footer with microtext
    if ($footer_in =="") {
      $footer_format = array (
        'odd' => array (
            'L' => array (
                'content' => '',
                'font-size' => 10,
                'font-style' => 'R',
                'font-family' => 'thsarabun',
                'color'=>'#000000'
            ),
            'C' => array (
                'content' => '',
                'font-size' => 10,
                'font-style' => 'R',
                'font-family' => 'thsarabun',
                'color'=>'#000000'
            ),
            'R' => array (
                'content' => 'กรมการจัดหางาน กระทรวงแรงงาน<br>DEPARTMENT OF EMPLOYMENT',
                'font-size' => 5,
                'font-style' => 'R',
                'font-family' => 'thsarabun',
                'color'=>'#000000'
            ),
            'line' => 0,
        ),
        'even' => array (
            'L' => array (
                'content' => '',
                'font-size' => 10,
                'font-style' => 'R',
                'font-family' => 'thsarabun',
                'color'=>'#000000'
            ),
            'C' => array (
                'content' => '',
                'font-size' => 10,
                'font-style' => 'R',
                'font-family' => 'thsarabun',
                'color'=>'#000000'
            ),
            'R' => array (
                'content' => 'กรมการจัดหางาน กระทรวงแรงงาน<br>DEPARTMENT OF EMPLOYMENT',
                'font-size' => 5,
                'font-style' => 'R',
                'font-family' => 'thsarabun',
                'color'=>'#000000'
            ),
            'line' => 0,
        )
      );
      $mpdf->SetFooter($footer_format);
    }
    // Load css
    $cssPath = realpath(__DIR__ . '/../html/htmlplugins/generic/css/mpdf_style.css');
    if ($cssPath && file_exists($cssPath)) {
      $stylesheet = file_get_contents($cssPath);
      $mpdf->WriteHTML($stylesheet, 1);
    }
    // Show water mark
    if ($showwatermark_in) {
      // SetWatermarkImage ( string $src [, float $alpha [, mixed $size [, mixed $position ]]])
      $mpdf->SetWatermarkImage(__DIR__ . '/../html/htmlplugins/generic/images/doe_watermark.png',0.05,array(100,100),'F');
      $mpdf->showWatermarkImage = true;
      //$mpdf->SetWatermarkText('กรมการจัดหางาน กระทรวงแรงงาน',0.05);
      //$mpdf->showWatermarkText = true;
      //$mpdf->watermark_font = 'thsarabun';
    }

    // 1. ระบุไฟล์ต้นฉบับ และเก็บจำนวนหน้าไว้ในตัวแปร $pagecount
    $filename = str_replace("..","",str_replace(" ","",$sourcefile_in));
    $sourcefile_path = "/data/filetemp/".$filename;
    $tmp = explode(".", $sourcefile_path);
    if (!file_exists($sourcefile_path)) {
      // find in temp cache
      //doc_40573886 20251206124354.png
      $filedate =substr($tmp[0],12);
      $folder =substr($filedate,0,6);
      $sourcefile = "/data/filestore/".$folder."/".$filename;
      if  (file_exists($sourcefile) ){
        copy($sourcefile,$sourcefile_path);
      }
    } 
    $pagecount = $mpdf->SetSourceFile($sourcefile_path);

    // 2. วนลูปตามจำนวนหน้าที่มี (เริ่มจากหน้า 1 ถึงหน้าสุดท้าย)
    for ($i = 1; $i <= $pagecount; $i++) {
      
      // 3. ดึงหน้าต้นฉบับหน้าที่ $i มาเตรียมไว้
      $tplId = $mpdf->ImportPage($i);

      // 4. สร้างหน้าใหม่ในไฟล์ PDF ที่กำลังจะสร้าง
      // (สำคัญมาก: ต้อง AddPage ทุกรอบเพื่อให้มีหน้าเท่ากับต้นฉบับ)
      $mpdf->AddPage();

      // 5. วางต้นฉบับหน้าที่ $i ลงไปในหน้าปัจจุบัน
      $mpdf->UseTemplate($tplId);

      // 6. เขียนข้อความทับลงไป (จะปรากฏทุกหน้าเพราะอยู่ใน loop)
      //$mpdf->SetFont('garuda', '', 16);
      //$mpdf->Text(50, 100, 'นายสมชาย ใจดี');

      // แถม: ถ้าอยากระบุว่า "หน้าที่เท่าไหร่" ในแต่ละหน้าด้วย
      //$mpdf->SetFont('garuda', '', 10);
      $mpdf->WriteHTML($content_in);

      if ($footer_in != "") {
        $mpdf->SetHTMLFooter($footer_in);
      }
    }

    // Prevent Header Error
    if (ob_get_contents()) ob_end_clean();
    if ($file_in !='' ) {
      $mpdf->Output($file_in,'F');
    } else {
      $mpdf->Output();
    }
  }

  /////////////////////////////////////////////////////////////////////
  function GenMergePDF
  /////////////////////////////////////////////////////////////////////
  (
    $sourcefile_in,
    $file_in          = "",
    $showwatermark_in = "",
    $paper_in         = "",
    $footer_in        = ""
  ) 
  {
    $autoload = realpath(__DIR__ . '/../phpplugins/vendor/autoload.php');
    if ($autoload && file_exists($autoload)) {
      require_once $autoload;
    }
    ini_set("memory_limit","-1");
    // Set paper
    if ($paper_in =="") { 
      $config = [
        'format' => [220,340]
      ];
    } else {
      $config = [
        'format' => [250,340],
        'orientation' => 'L'
      ];
    }
    $mpdf = new \Mpdf\Mpdf($config);
    // Set title
    $mpdf->SetTitle('กรมการจัดหางาน กระทรวงแรงงาน');
    $mpdf->SetAuthor('กรมการจัดหางาน กระทรวงแรงงาน');
    $mpdf->SetCreator('กรมการจัดหางาน กระทรวงแรงงาน');
    // Set footer with microtext
    if ($footer_in =="") {
      $footer_format = array (
        'odd' => array (
            'L' => array (
                'content' => '',
                'font-size' => 10,
                'font-style' => 'R',
                'font-family' => 'thsarabun',
                'color'=>'#000000'
            ),
            'C' => array (
                'content' => '',
                'font-size' => 10,
                'font-style' => 'R',
                'font-family' => 'thsarabun',
                'color'=>'#000000'
            ),
            'R' => array (
                'content' => 'กรมการจัดหางาน กระทรวงแรงงาน<br>DEPARTMENT OF EMPLOYMENT',
                'font-size' => 5,
                'font-style' => 'R',
                'font-family' => 'thsarabun',
                'color'=>'#000000'
            ),
            'line' => 0,
        ),
        'even' => array (
            'L' => array (
                'content' => '',
                'font-size' => 10,
                'font-style' => 'R',
                'font-family' => 'thsarabun',
                'color'=>'#000000'
            ),
            'C' => array (
                'content' => '',
                'font-size' => 10,
                'font-style' => 'R',
                'font-family' => 'thsarabun',
                'color'=>'#000000'
            ),
            'R' => array (
                'content' => 'กรมการจัดหางาน กระทรวงแรงงาน<br>DEPARTMENT OF EMPLOYMENT',
                'font-size' => 5,
                'font-style' => 'R',
                'font-family' => 'thsarabun',
                'color'=>'#000000'
            ),
            'line' => 0,
        )
      );
      $mpdf->SetFooter($footer_format);
    }
    // Load css
    $cssPath = realpath(__DIR__ . '/../html/htmlplugins/generic/css/mpdf_style.css');
    if ($cssPath && file_exists($cssPath)) {
      $stylesheet = file_get_contents($cssPath);
      $mpdf->WriteHTML($stylesheet, 1);
    }
    // Show water mark
    if ($showwatermark_in) {
      // SetWatermarkImage ( string $src [, float $alpha [, mixed $size [, mixed $position ]]])
      $mpdf->SetWatermarkImage(__DIR__ . '/../html/htmlplugins/generic/images/doe_watermark.png',0.05,array(100,100),'F');
      $mpdf->showWatermarkImage = true;
      //$mpdf->SetWatermarkText('กรมการจัดหางาน กระทรวงแรงงาน',0.05);
      //$mpdf->showWatermarkText = true;
      //$mpdf->watermark_font = 'thsarabun';
    }

    // 1. ระบุไฟล์ต้นฉบับ และเก็บจำนวนหน้าไว้ในตัวแปร $pagecount
    foreach ($sourcefile_in as $key => $sourcefile) {
      // ล้างค่าและจัดเตรียม Path
      $filename = str_replace("..", "", str_replace(" ", "", $sourcefile));
      $sourcefile_path = "/data/filetemp/" . $filename;
      
      // ดึงนามสกุลไฟล์ออกมาเช็ค (แปลงเป็นตัวเล็กทั้งหมดเพื่อความชัวร์)
      $tmp = explode(".", $sourcefile_path);
      $extension = strtolower(end($tmp)); 

      // ตรวจสอบและดึงไฟล์จาก Cache (โค้ดเดิมของคุณ)
      if (!file_exists($sourcefile_path)) {
        // doc_40573886 20251206124354.png
        $filedate = substr($tmp[0], 12);
        $folder = substr($filedate, 0, 6);
        
        // หมายเหตุ: ตรงนี้ $filename ต้องแน่ใจว่าประกาศไว้ก่อนหน้านี้นะครับ 
        // หรืออาจจะใช้ $sourcefile_clean แทน
        $cache_file = "/data/filestore/" . $folder . "/" . $filename; 
        
        if (file_exists($cache_file)) {
          copy($cache_file, $sourcefile_path);
        }
      } 

      // เมื่อแน่ใจว่ามีไฟล์อยู่จริง ค่อยมาแยกว่าเป็น PDF หรือ Image
      if (file_exists($sourcefile_path)) {
        // ------------------------------------------------
        // กรณีที่ 1: ถ้าเป็นไฟล์ PDF
        // ------------------------------------------------
        if ($extension === 'pdf') {
          // โค้ดเดิมของคุณสำหรับรวม PDF
          $pagecount = $mpdf->SetSourceFile($sourcefile_path);
          for ($i = 1; $i <= $pagecount; $i++) {
              $tplId = $mpdf->ImportPage($i);
              $mpdf->AddPage();
              $mpdf->UseTemplate($tplId);
          }
        } 
        // ------------------------------------------------
        // กรณีที่ 2: ถ้าเป็นรูปภาพ (png, jpg, jpeg, gif)
        // ------------------------------------------------
        else if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif'])) {
          // ขึ้นหน้าใหม่สำหรับรูปภาพ
          $mpdf->AddPage();
          
          // สร้าง HTML แทรกรูปภาพ 
          // (ใช้ style กำหนด max-width/max-height ป้องกันรูปใหญ่ล้นหน้ากระดาษ)
          $html = '
              <div style="text-align: center;">
                  <img src="' . $sourcefile_path . '" style="max-width: 100%; max-height: 100%;" />
              </div>
          ';
          $mpdf->WriteHTML($html);
        }
      }
    }

    // Prevent Header Error
    if (ob_get_contents()) ob_end_clean();
    if ($file_in !='' ) {
      $mpdf->Output($file_in,'F');
    } else {
      $mpdf->Output();
    }
  }

/////////////////////////////////////////////////////////////////////
function replaceString2Singlequote
/////////////////////////////////////////////////////////////////////
(
  $string_in,
  $display_in ="" // 1 = <BR>,  2 = New line
) 
{
  $search     = array('&&&&&');
  if ($display_in == 1) {
    $replace  = array("'");
  } else {
    $replace  = array(Chr(39));
  }
  $string_out = str_replace($search, $replace, $string_in);
  return $string_out;
}


  /////////////////////////////////////////////////////////////////////
  function calencardate2show
  /////////////////////////////////////////////////////////////////////
  (
    $strdate,            //input 01/12/2026
    $lang,
    $format, // 1: dd fullmonth yyyy   2: dd shotmonth yyyy  3: dd/mm/yyyy  4: dd SHOTMONTH yyyy   5: dd shotmonth yy   6:yyyy-mm-ddThh:mi 7: dd-mm-yyyy
    $istime = 0
  ) {
    $date_out = '';
    $strdate_tmp=$strdate;
    if ($strdate != "") {
      $data_tmp = explode("/", $strdate);
      $strdate_day = sprintf("%02d", $data_tmp[0]);
      $strdate_year = $data_tmp[2];

      $strdate_month = '';
      $arr_month = array();

      $strdate_year = strval(intval($strdate_year) );
      if ($format == 1) {
        $arr_month = GetArrayMonth($lang, 0);
        $strdate_month = $arr_month[intval($data_tmp[1])];
        $date_out = $strdate_day . " " . $strdate_month . " " . $strdate_year;  // dd fullmonth yyyy
      } elseif($format == 2) { 
        $arr_month = GetArrayMonth($lang,  1);
        $strdate_month = $arr_month[intval($data_tmp[1])];
        $date_out = $strdate_day . " " . $strdate_month . " " . $strdate_year;  //dd shotmonth yyyy
      } elseif($format == 3) { 
        $date_out = $strdate_day . "/" . $data_tmp[1] . "/" . $strdate_year;  // dd/mm/yyyy
      } elseif($format == 4) {
        // 17 OCT 2031 (EN) / 17 ต.ค. 2574 
        $arr_month = GetArrayMonth($lang, 1);            // short month
        $strdate_month = strtoupper($arr_month[intval($data_tmp[1])]); // OCT
        $strdate_day = strval(intval($data_tmp[0]));     
        $date_out = $strdate_day . " " . $strdate_month . " " . $strdate_year;
      } elseif($format == 5) {
        // 11 พ.ค. 66
        $arr_month = GetArrayMonth($lang, 1); // short month
        $strdate_month = $arr_month[intval($data_tmp[1])];
        $strdate_day = strval(intval($data_tmp[0])); 
        $strdate_year_short = substr($strdate_year, -2);
        $date_out = $strdate_day . " " . $strdate_month . " " . $strdate_year_short;
      } elseif($format == 6) {      
        $date_out = $strdate_tmp;
      } elseif($format == 7) {
        $date_out = $strdate_day . "-" . $data_tmp[1] . "-" . $strdate_year;  // dd/mm/yyyy
      } else {
        $arr_month = GetArrayMonth($lang,  1);
        $strdate_month = $arr_month[intval($data_tmp[1])];
        $date_out = $strdate_day . " " . $strdate_month . " " . $strdate_year;   // dd fullmonth yyyy
      }

      if ($istime == '1' && $format != 6) {
        if (isset($strdate_arr[1])) {
          $arr_time = explode(":", $strdate_arr[1]);
          $date_out .= ", " . $arr_time[0] . ':' . $arr_time[1];
        } else {
          $date_out .= ", 00:00";
        }
      } elseif ($istime == '2' && $format != 6) {

        if (isset($strdate_arr[1])) {
          $arr_time = explode(":", $strdate_arr[1]);
          $date_out .= " เวลา " . $arr_time[0] . ':' . $arr_time[1];
        } else {
          $date_out .= " 00:00";
        }
      } elseif ($istime == '3' && $format != 6) {
        if (isset($strdate_arr[1])) {
          $arr_time = explode(":", $strdate_arr[1]);
          $date_out .= " " . $arr_time[0] . ':' . $arr_time[1];
        } else {
          $date_out .= " 00:00:00";
        }
      }

    }
    return $date_out;
  }

  /////////////////////////////////////////////////////////////////////
  function pydate2showFullWithDay
  /////////////////////////////////////////////////////////////////////
  (
    $strdate,            //input 2025-07-30T08:13:00 
    $lang = 'th'
  ) {
    $date_out = '';
    if ($strdate == "") return $date_out;
    
    $strdate_tmp = $strdate;
    
    // Handle timezone Z
    $cktime = substr($strdate, -1);
    if ($cktime == "Z") {
      $date = new \DateTime($strdate); 
      $date->setTimezone(new \DateTimeZone('Asia/Bangkok'));
      $strdate_tmp = $date->format('Y-m-d\TH:i:s');
    }
    
    // แยก date และ time
    $strdate_arr = explode("T", $strdate_tmp);
    $data_tmp = explode("-", $strdate_arr[0]);
    
    $day = sprintf("%02d", $data_tmp[2]);
    $month_num = intval($data_tmp[1]);
    $year = intval($data_tmp[0]);
    
    if ($lang == 'th') {
      $year = $year + 543;
    }
    
    // ชื่อเดือนแบบเต็ม
    $arr_month = GetArrayMonth($lang, 0);
    $month_name = $arr_month[$month_num];
    
    // ชื่อวัน
    $day_name = getDayName($strdate_arr[0], $lang);
    
    // เวลา
    $time = "";
    if (isset($strdate_arr[1])) {
      $arr_time = explode(":", $strdate_arr[1]);
      $time = ", " . $arr_time[0] . ':' . $arr_time[1];
    }
    
    return "วัน" . $day_name . "ที่ " . $day . " " . $month_name . " " . $year . $time;
  }

?>