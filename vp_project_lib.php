<?php
  namespace VP\ProjectLib;
  require_once(__DIR__ . "/functionCustomAK.php");
  use function \VP\UtilLib\{getData,writelog,getGlobalValue};
  use function \VP\DBLib\{getapi_func};

/////////////////////////////////////////////////////////////////////
function getChangeLicenseStatusToea
/////////////////////////////////////////////////////////////////////
(
  $comcode
) 
{
  // $result = getChangeLicenseStatusToea("0105556021979");
  $timeout = 15;

  // check token 6 hrs if over rmove and call token again

  $url = 'https://e-license.doe.go.th/api/getChangeLicenseStatusToea?company_number='.$comcode;
  $header = array(
    // , 'Authorization: zhBWirZ0JqDKxGuU1doTXYTrDJKG0aSMQP9q3X07'
     'Authorization: Bearer zhBWirZ0JqDKxGuU1doTXYTrDJKG0aSMQP9q3X07'
  );

  // create curl resource
  $ch = curl_init();

  // curl_setopt( $ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows; U; Windows NT 5.1; rv:1.7.3) Gecko/20041001 Firefox/0.10.1" );
  curl_setopt($ch, CURLOPT_HTTPHEADER, $header);

  curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
  // Disable SSL verification
  curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
  // Will return the response, if false it print the response
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

  curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);

  // Set the url
  curl_setopt($ch, CURLOPT_URL, $url);
  // Execute

  // $output contains the output string
  $content = curl_exec($ch);
  //$response = curl_getinfo($ch);
  $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

  // close curl resource to free up system resources
  curl_close($ch);
  $ret_tmp = json_decode($content, true);
  
  $ret =array();
  if (!is_array($ret_tmp)) {
    if ($httpCode ==204) {
      $ret["ERRCODE"] = "204";
       $ret["ERRMESG"] = "ไม่พบข้อมูลในระบบ DOE e-License ";
    } else {
      $ret["ERRCODE"] = "0";
      $ret["ERRMESG"] = "พบปัญหาการเชื่อมต่อข้อมูลจากระบบ DOE e-License กรุณาติดต่อกองทะเบียนจัดหางานกลางและคุ้มครองคนหางาน (กทค.) โทร. 02-2482278";
    }
  
  } else if (count($ret_tmp) > 0) {
    // $data_tmp =$ret_tmp;
    $ret["ERRCODE"] = "1";
    $ret["ERRMESG"] = "ดึงข้อมูลสำเร็จ";
    $data_tmp=array();
    foreach($ret_tmp as $key => $val) {
      $data_tmp[$key] = $val;
    }

        if ($data_tmp['สถานะ ปัจจุบัน'] == "ยกเลิกใบอนุญาต") {
          $status_tmp = 3; // 3 : ยกเลิก
        } elseif ($data_tmp['สถานะ ปัจจุบัน'] == "อนุมัติ") {
          $status_tmp = 1; // 1  : ดำเนินการ
        } elseif ($data_tmp['สถานะ ปัจจุบัน'] == "สั่งพักใช้ใบอนุญาต") {
          $status_tmp = 2; // 2 : พักใช้
        } elseif ($data_tmp['สถานะ ปัจจุบัน'] == "เพิกถอนใบอนุญาต") {
          $status_tmp = 5; // 5 : เพิกถอน
        } elseif ($data_tmp['สถานะ ปัจจุบัน'] == "สิ้นสภาพใบอนุญาต") {
          $status_tmp = 4; // 4 : สิ้นสภาพ
        } elseif ($data_tmp['สถานะ ปัจจุบัน'] == "อนุมัติยกเลิกใบอนุญาต") {
          $status_tmp = 6; // 6 : ไม่ต่ออายุ
        } else {
          $status_tmp = 7;  // 7 : ไม่มีสถานะ
        }

        if ($data_tmp['ใบอนุญาต สถานะ'] =='ยกเลิก' && $status_tmp==1 ){
          $status_tmp=3;
        }
        $ret['comstatus'] = $status_tmp;
        $ret['statuspermit'] = ($data_tmp['ใบอนุญาต สถานะ']=='ปกติ')?1:2;


  } else {
       $ret["ERRCODE"] = "0";
       $ret["ERRMESG"] =$ret_tmp["message"];
  }

  return $ret;

}

/////////////////////////////////////////////////////////////////////
function getLicensesType4Toea
/////////////////////////////////////////////////////////////////////
(
  $comcode
) 
{
  // $result = getLicensesType4Toea("0105556021979");
  $timeout = 15;

  // check token 6 hrs if over rmove and call token again

  $url = 'https://e-license.doe.go.th/api/getLicensesType4Toea?company_number='.$comcode;
  $header = array(
    // , 'Authorization: zhBWirZ0JqDKxGuU1doTXYTrDJKG0aSMQP9q3X07'
     'Authorization: Bearer zhBWirZ0JqDKxGuU1doTXYTrDJKG0aSMQP9q3X07'
  );

  // create curl resource
  $ch = curl_init();

  // curl_setopt( $ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows; U; Windows NT 5.1; rv:1.7.3) Gecko/20041001 Firefox/0.10.1" );
  curl_setopt($ch, CURLOPT_HTTPHEADER, $header);

  curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
  // Disable SSL verification
  curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
  // Will return the response, if false it print the response
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

  curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);

  // Set the url
  curl_setopt($ch, CURLOPT_URL, $url);
  // Execute

  // $output contains the output string
  $content = curl_exec($ch);
  //$response = curl_getinfo($ch);
  $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
  // close curl resource to free up system resources
  curl_close($ch);
  $ret_tmp = json_decode($content, true);

  $ret =array();
  if (!is_array($ret_tmp)) {

    if ($httpCode ==204) {
      $ret["ERRCODE"] = "204";
       $ret["ERRMESG"] = "ไม่พบข้อมูลในระบบ DOE e-License ";
    } else {
      $ret["ERRCODE"] = "0";
      $ret["ERRMESG"] = "พบปัญหาการเชื่อมต่อข้อมูลจากระบบ DOE e-License กรุณาติดต่อกองทะเบียนจัดหางานกลางและคุ้มครองคนหางาน (กทค.) โทร. 02-2482278";
    }

  } else if (count($ret_tmp) > 0) {
    // $data_tmp =$ret_tmp;
    $ret["ERRCODE"] = "1";
    $ret["ERRMESG"] = "ดึงข้อมูลสำเร็จ";

    $data_tmp=array();
    foreach($ret_tmp as $key => $val) {
      $key_tmp =(($key));
      $val_tmp = (($val));
      $data_tmp[$key_tmp] = $val_tmp;

        foreach( (array) $val as $key2 => $val2) {
          $key2_tmp =(($key2));
          $val2_tmp = (($val2));
          if ($key2_tmp=="รหัสไปรษณีย์") {
            $data_tmp['au_postcode']=$val2_tmp;
          }else if ($key2_tmp=="จังหวัด [code]") {
            $data_tmp['au_pvidcode']=$val2_tmp;
          }else if ($key2_tmp=="อำเภอ [code]") {
            $data_tmp['au_disidcode']=$val2_tmp;
          }else if ($key2_tmp=="ตำบล [code]") {
            $data_tmp['au_sdisidcode']=$val2_tmp;
          }else if ($key2_tmp=="จังหวัด") {
            $data_tmp['au_pvid']=$val2_tmp;
          }else if ($key2_tmp=="เขต/อำเภอ") {
            $data_tmp['au_disid']=$val2_tmp;
          }else if ($key2_tmp=="แขวง/ตำบล") {
            $data_tmp['au_sdisid']=$val2_tmp;
          }else if ($key2_tmp=="อีเมล") {
            $data_tmp['au_email']=$val2_tmp;
          } else{
            $data_tmp[$key2_tmp] = $val2_tmp;
          }



          // echo "<br><br><br>";print_r((($val2)));

        }

    }
    
    $date_tmp =($data_tmp["วันที่จดทะเบียน"] !="")?Date2DB($data_tmp["วันที่จดทะเบียน"]):'';
    $ret['registdate'] = $date_tmp;
    $comtype_tmp = ($data_tmp["ประเภทใบอนุญาต"] !="") ? $data_tmp["ประเภทใบอนุญาต"] : '';
    if (($comtype_tmp == "ใบอนุญาตจัดหางาน ให้คนหางานเพื่อไปทำงาน ในต่างประเทศ")){
      $comtype_tmp = 1; 
    } else if($comtype_tmp == "ใบอนุญาตจัดหางาน ให้คนหางานเพื่อไปทำงาน เป็นคนประจำเรือ") { 
      $comtype_tmp = 3;
    }
    $ret['comtype'] = $comtype_tmp;
    $ret['comcode'] = $data_tmp["เลขที่นิติบุคคล"];
    $ret['agentnameth']= $data_tmp["ชือบริษัท"];
    $ret['agentnameen'] = $data_tmp["ชือบริษัท [eng]"];
    $ret['addressth'] = $data_tmp["ที่อยู่"];
    $ret['pvid']= $data_tmp["จังหวัด"];
    $ret['disid'] = $data_tmp["เขต/อำเภอ"];
    $ret['sdisid']= $data_tmp["แขวง/ตำบล"];
    $ret['pvidcode']= $data_tmp["จังหวัด [code]"];
    $ret['disidcode'] = $data_tmp["เขต/อำเภอ [code]"];
    $ret['sdisidcode']= $data_tmp["แขวง/ตำบล [code]"];
    $ret['postcode']=$data_tmp["รหัสไปรษณีย์"];
    $ret["fulladdrth"] = trim($ret['addressth']).' '.$ret["sdisid"].' '.$ret["disid"].' '.$ret["pvid"].' '.$ret["postcode"];
    $ret["fulladdren"] = "";
    $ret['tel']= $data_tmp["โทรศัพท์"];
    $ret['email']= trim((string)$data_tmp["อีเมล"]);
    $ret['permitcode'] = $data_tmp["ใบอนุญาตเลขที่"]  ;
    $date_tmp =($data_tmp["วันที่ได้รับใบอนุญาต"] !="")?Date2DB($data_tmp["วันที่ได้รับใบอนุญาต"]):'';
    $ret['permitdate'] = $date_tmp;
    $date_tmp =($data_tmp["วันที่หมดอายุใบอนุญาต"] !="")?Date2DB($data_tmp["วันที่หมดอายุใบอนุญาต"]):'';
    $ret['expdate'] = $date_tmp;
    $ret['blocks25_files_id'] = $data_tmp["blocks25_files_id"] ;

    $ret['au_pfidth']  = $data_tmp["คำนำหน้า"];
    $ret['au_pfiden']  = $data_tmp["คำนำหน้า (eng)"];
    $ret['au_fnameth']  = $data_tmp["ชื่อ"];
    $ret['au_lnameth']  = $data_tmp["นามสกุล"];
    $ret['au_fullnameth']  = $ret['au_pfidth'].$ret['au_fnameth'].' '.$ret['au_lnameth'];
    $ret['au_fnameen'] = $data_tmp["ชื่อ (eng)"];
    $ret['au_lnameen']  = $data_tmp["นามสกุล (eng)"];
    $ret['au_fullnameen']  = $ret['au_pfiden'].' '.$ret['au_fnameen'].' '.$ret['au_lnameen'];
    $ret['au_ntid'] = $data_tmp["สัญชาติ"];
    $ret['au_idcard']  = $data_tmp["เลขบัตรประชาชน"];
    // $ret['au_cardtypename'] = $data_tmp["ประเภทบัตร"];
    // $ret['au_cardtype'] = $data_tmp["ประเภทบัตร"] == "บัตรประจำตัวประชาชน" ? 1 : 2;
    $date_tmp =($data_tmp["วัน/เดือน/ปีเกิด"] !="")?Date2DB($data_tmp["วัน/เดือน/ปีเกิด"]):'';
    $ret['au_birthdate'] = $date_tmp;
    $ret['au_age'] = $ret['au_birthdate'] !="" ? calAge($ret['au_birthdate']): '';
    $date_tmp =($data_tmp["วันที่ออกบัตร"] !="")?Date2DB($data_tmp["วันที่ออกบัตร"]):'';
    $ret['au_cardissue'] = $date_tmp;
    $date_tmp =($data_tmp["วันหมดอายุ"] !="")?Date2DB($data_tmp["วันหมดอายุ"]):'';
    $ret['au_cardexpdate'] = $date_tmp;
    $ret['au_email'] =($data_tmp["au_email"]=='-')?'': trim((string)$data_tmp["au_email"]);
    $auadd = ($data_tmp["เลขที่"] !=""|| $data_tmp["เลขที่"] !='-')?$data_tmp["เลขที่"].' ':'' ;
    $auadd .= ($data_tmp["หมู่ที่"] !=""|| $data_tmp["หมู่ที่"] !="-")?$data_tmp["หมู่ที่"].' ':'' ;
    $auadd .= ($data_tmp["ตรอก/ซอย"] !=""|| $data_tmp["ตรอก/ซอย"]!='-')?$data_tmp["ตรอก/ซอย"].' ':'' ;
    $auadd .= ($data_tmp["ถนน"] !=""|| $data_tmp["ถนน"] !="-")?$data_tmp["ถนน"]:'' ;
    $ret["au_add"] = trim($auadd);
    $ret["au_fulladdrth"] = trim($auadd).' '.$data_tmp["au_sdisid"].' '.$data_tmp["au_disid"].' '.$data_tmp["au_pvid"].' '.$data_tmp["au_postcode"];
    $ret["au_fulladdren"] = "-";
    $ret['au_pvid']  = $data_tmp["au_pvid"];
    $ret['au_disid']  = $data_tmp["au_disid"];
    $ret['au_sdisid']  = $data_tmp["au_sdisid"];
    $ret['au_tel']  = $data_tmp["หมายเลขโทรศัพท์"];
    $ret['au_postcode']=$data_tmp['au_postcode'];
    $ret['au_pvidcode']= $data_tmp["au_pvidcode"];
    $ret['au_disidcode'] = $data_tmp["au_disidcode"];
    $ret['au_sdisidcode']= $data_tmp["au_sdisidcode"];

  } else {
       $ret["ERRCODE"] = "0";
       $ret["ERRMESG"] =$ret_tmp["message"];
  }

  return $ret;

}

/////////////////////////////////////////////////////////////////////
function getPersonalDataToea
/////////////////////////////////////////////////////////////////////
(
  $comcode,
  $idcard
) 
{
  // $result = getPersonalDataToea("0105556021979");
  $timeout = 15;

  // check token 6 hrs if over rmove and call token again

  $url = 'https://e-license.doe.go.th/api/getPersonalDataToea?company_number='.$comcode.'&citizen_id='.$idcard;
  $header = array(
    // , 'Authorization: zhBWirZ0JqDKxGuU1doTXYTrDJKG0aSMQP9q3X07'
     'Authorization: Bearer zhBWirZ0JqDKxGuU1doTXYTrDJKG0aSMQP9q3X07'
  );

  // create curl resource
  $ch = curl_init();

  // curl_setopt( $ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows; U; Windows NT 5.1; rv:1.7.3) Gecko/20041001 Firefox/0.10.1" );
  curl_setopt($ch, CURLOPT_HTTPHEADER, $header);

  curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
  // Disable SSL verification
  curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
  // Will return the response, if false it print the response
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

  curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);

  // Set the url
  curl_setopt($ch, CURLOPT_URL, $url);
  // Execute

  // $output contains the output string
  $content = curl_exec($ch);
  //$response = curl_getinfo($ch);
  $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

  // close curl resource to free up system resources
  curl_close($ch);
  $ret_tmp = json_decode($content, true);
  $ret =array();

  if (!is_array($ret_tmp)) {
    if ($httpCode ==204) {
      $ret["ERRCODE"] = "204";
       $ret["ERRMESG"] = "ไม่พบข้อมูลในระบบ DOE e-License ";
    } else {
      $ret["ERRCODE"] = "0";
      $ret["ERRMESG"] = "พบปัญหาการเชื่อมต่อข้อมูลจากระบบ DOE e-License กรุณาติดต่อกองทะเบียนจัดหางานกลางและคุ้มครองคนหางาน (กทค.) โทร. 02-2482278";
    }

  } else if (count($ret_tmp) > 0) {
    // $data_tmp =$ret_tmp;
    $ret["ERRCODE"] = "1";
    $ret["ERRMESG"] = "ดึงข้อมูลสำเร็จ";
    $data_tmp=array();
    $tmp=$ret_tmp[('ตัวแทนจัดหางาน/ผู้จัดการ/ลูกจ้าง')];               
    foreach($tmp as $key => $val) {
      $key_tmp =(($key));
      $val_tmp = (($val));
      $data_tmp[$key_tmp] = $val_tmp;
    }

    $ret['cardtypename'] = $data_tmp['ประเภทบัตร'];
    $ret['cardtype'] = $data_tmp['ประเภทบัตร'] == "บัตรประจำตัวประชาชน" ? 1 : 2;
    $ret['idcard'] = $data_tmp['เลขบัตรประชาชน'];
    $ret['prefixth'] = $data_tmp['คำนำหน้าชื่อ (ไทย)'] ;
    $ret['prefixen'] = $data_tmp['คำนำหน้าชื่อ (Eng)'] ;
    $ret['fnameth'] = $data_tmp['ชื่อ (ไทย)'];
    $ret['lnameth'] = $data_tmp['นามสกุล (ไทย)'];
    $ret['fullnameth'] = $ret['prefixth'].$ret['fnameth']." ".$ret['lnameth'];
    $ret['fnameen'] = $data_tmp['ชื่อ (Eng)'];
    $ret['lnameen'] = $data_tmp['นามสกุล (Eng)'];
    $ret['fullnameen'] = $ret['prefixen'].' '.$ret['fnameen']." ".$ret['lnameen'];
    $date_tmp =($data_tmp["วันเกิด"] !="")?Date2DB($data_tmp["วันเกิด"]):'';
    $ret['birthdate'] = $date_tmp;
    $ret['age'] = calAge($date_tmp);
    $ret['nation'] = $data_tmp['สัญชาติ'];
    $ret['religion'] = isset($data_tmp['ศาสนา']) ? $data_tmp['ศาสนา'] : "";
    $date_tmp =($data_tmp["วันที่ออกบัตร"] !="")?Date2DB($data_tmp["วันที่ออกบัตร"]):'';
    $ret['cardissue'] = $date_tmp;
    $date_tmp =($data_tmp["วันที่หมดอายุบัตร"] !="")?Date2DB($data_tmp["วันที่หมดอายุบัตร"]):'';
    $ret['cardexpdate'] = $date_tmp;
    $ret['address'] = $data_tmp['ที่อยู่ (ไทย)'];
    $ret['addressen'] = $data_tmp['ที่อยู่ (Eng)'] ;
    $ret['pvidcode'] = $data_tmp['จังหวัด [code]'] ;
    $ret['pvid'] = $data_tmp['จังหวัด'];
    $ret['disidcode'] = $data_tmp['อำเภอ [code]'] ;
    $ret['disid'] = $data_tmp['อำเภอ'] ;
    $ret['sdisidcode'] = $data_tmp['ตำบล [code]'] ;
    $ret['sdisid'] = $data_tmp['ตำบล'] ;
    $ret['postcode'] = $data_tmp['รหัสไปรษณีย์'] ;
    $ret['fulladdressth'] = $ret['address'].  " " .$ret['sdisid']. " " .$ret['disid']. " " .$ret['pvid']. " " .$ret['postcode'];
    $ret['fulladdressen'] = "-";
    $ret['tel'] = $data_tmp['โทรศัพย์ที่สามารถติดต่อได้'] ;
    $ret['email'] =($data_tmp['อีเมล']=='-')?'': trim((string)$data_tmp['อีเมล']) ;
    $ret['file_pic'] = ($data_tmp['ไฟล์แนบรูปถ่าย'] !="") ? $data_tmp['ไฟล์แนบรูปถ่าย'] : '';
    $c_filename_tmp='';

    if ($data_tmp['ไฟล์แนบรูปถ่าย'] !="" && $data_tmp['ประเภทไฟล์'] != "") {
      $tmp = $data_tmp["ไฟล์แนบรูปถ่าย"];
      $typefile_tmp = substr($data_tmp["ประเภทไฟล์"],6);
      $random_digit = rand(10000000,99999999);
      $currentdate = date("YmdHis");
      $c_filename_tmp = "doc_".$random_digit.$currentdate.".".$typefile_tmp;
      $c_filename = "/data/filetemp/$c_filename_tmp";
      $binary = base64_decode($tmp);
      file_put_contents($c_filename, $binary);
    }
    $ret['fileupload'] = $c_filename_tmp;

  } else {
       $ret["ERRCODE"] = "0";
       $ret["ERRMESG"] =$ret_tmp["message"];
  }

  return $ret;

}


/////////////////////////////////////////////////////////////////////
function getLicensesFinalFile
/////////////////////////////////////////////////////////////////////
(
  $files_id
) 
{
  // $result = getLicensesFinalFile("0105556021979");
  $timeout = 15;

  // check token 6 hrs if over rmove and call token again

  $url = 'https://e-license.doe.go.th/api/getLicensesFinalFile?blocks25_files_id='.$files_id;
  $header = array(
    // , 'Authorization: zhBWirZ0JqDKxGuU1doTXYTrDJKG0aSMQP9q3X07'
     'Authorization: Bearer zhBWirZ0JqDKxGuU1doTXYTrDJKG0aSMQP9q3X07'
  );

  // create curl resource
  $ch = curl_init();

  // curl_setopt( $ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows; U; Windows NT 5.1; rv:1.7.3) Gecko/20041001 Firefox/0.10.1" );
  curl_setopt($ch, CURLOPT_HTTPHEADER, $header);

  curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
  // Disable SSL verification
  curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
  // Will return the response, if false it print the response
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

  curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);

  // Set the url
  curl_setopt($ch, CURLOPT_URL, $url);
  // Execute

  // $output contains the output string
  $content = curl_exec($ch);
  //$response = curl_getinfo($ch);
  $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
  // close curl resource to free up system resources
  curl_close($ch);
  $ret_tmp = json_decode($content, true);

  $ret =array();
  if (!is_array($ret_tmp)) {
    if ($httpCode ==204) {
      $ret["ERRCODE"] = "204";
       $ret["ERRMESG"] = "ไม่พบข้อมูลในระบบ DOE e-License ";
    } else {
      $ret["ERRCODE"] = "0";
      $ret["ERRMESG"] = "พบปัญหาการเชื่อมต่อข้อมูลจากระบบ DOE e-License กรุณาติดต่อกองทะเบียนจัดหางานกลางและคุ้มครองคนหางาน (กทค.) โทร. 02-2482278";
    }
  } else if (count($ret_tmp) > 0) {
    // $data_tmp =$ret_tmp;
    $ret["ERRCODE"] = "1";
    $ret["ERRMESG"] = "ดึงข้อมูลสำเร็จ";
      $c_filename_tmp='';
      if ($ret_tmp["file_contents"] !="") {
        $tmp = $ret_tmp["file_contents"];
        $random_digit = rand(10000000,99999999);
        $currentdate = date("YmdHis");
        $c_filename_tmp = "doc_".$random_digit.$currentdate.".pdf";
        $c_filename = "/data/filetemp/$c_filename_tmp";
        $binary = base64_decode($tmp);
        file_put_contents($c_filename, $binary);
      }
      $ret['fileupload'] = $c_filename_tmp;

  } else {
       $ret["ERRCODE"] = "0";
       $ret["ERRMESG"] =$ret_tmp["message"];
  }

  return $ret;

}


  /////////////////////////////////////////////////////////////////////
  function getDBDCertificate
  /////////////////////////////////////////////////////////////////////
  (
  $JuristicID
  ) 
  {
    $timeout = 15;
    
    $url = 'https://api.doe.go.th/wsjson?queryCode=DGADBD&CORPID=' . $JuristicID;
    $header = array(
      'Content-Type: application/x-www-form-urlencoded',
      'Authorization: -fo602dk1flp1130714rxtcwqht2l8a68soektk1ucwfbw3u8s'
    );

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
    curl_setopt($ch, CURLOPT_URL, $url);
    
    $content = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_error = curl_error($ch);
    curl_close($ch);
    
    $ret_tmp = json_decode($content, true);
    $ret = array();
    
    // เก็บข้อมูล Debug
    $ret["DEBUG_API_NAME"] = "DBD - กรมพัฒนาธุรกิจการค้า";
    $ret["DEBUG_API_URL"] = $url;
    $ret["DEBUG_HTTP_CODE"] = $http_code;
    $ret["DEBUG_REQUEST_TIME"] = date('Y-m-d H:i:s');
    
    // ตรวจสอบ cURL Error
    if (!empty($curl_error)) {
      $ret["ERRCODE"] = "0";
      $ret["ERRMESG"] = "การเชื่อมต่อเกิดปัญหา กรุณาลองดึงข้อมูลใหม่อีกครั้ง";
      $ret["DEBUG_CURL_ERROR"] = $curl_error;
      return $ret;
    }
    
    // ตรวจสอบ HTTP Code
    if ($http_code != 200) {
      $ret["ERRCODE"] = "0";
      $ret["ERRMESG"] = "การเชื่อมต่อเกิดปัญหา (HTTP $http_code)";
      $ret["DEBUG_RAW_RESPONSE"] = $content;
      return $ret;
    }
    
    // ตรวจสอบการเชื่อมต่อ
    if (!is_array($ret_tmp)) {
      $ret["ERRCODE"] = "0";
      $ret["ERRMESG"] = "การเชื่อมต่อเกิดปัญหา กรุณาลองดึงข้อมูลใหม่อีกครั้ง";
      $ret["DEBUG_RAW_RESPONSE"] = $content;
      return $ret;
    }
    
    // เก็บ status จาก API
    $ret["DEBUG_API_STATUS"] = isset($ret_tmp["status"]) ? $ret_tmp["status"] : "N/A";
    $ret["DEBUG_API_MESSAGE"] = isset($ret_tmp["message"]) ? $ret_tmp["message"] : "";
    
    // ตรวจสอบ status จาก API
    if (trim($ret_tmp["status"]) == "0" && isset($ret_tmp["rows"][0])) {
      $data_tmp = $ret_tmp["rows"][0];
      
      // ตรวจสอบว่ามีข้อมูลจริงหรือไม่
      $hasData = false;
      if (!empty($data_tmp["JuristicID"]) || !empty($data_tmp["JuristicName_TH"])) {
        $hasData = true;
      }
      
      if (!$hasData) {
        $ret["ERRCODE"] = "0";
        $ret["ERRMESG"] = "ไม่พบข้อมูลนิติบุคคลในระบบ";
        return $ret;
      }
      
      // มีข้อมูล - เริ่มประมวลผล
      $ret["ERRCODE"] = "1";
      $ret["ERRMESG"] = "ดึงข้อมูลสำเร็จ";
      
      // ข้อมูลพื้นฐาน
      $ret["JuristicType"] = isset($data_tmp["JuristicType"]) ? trim($data_tmp["JuristicType"]) : "";
      $ret["JuristicID"] = isset($data_tmp["JuristicID"]) ? trim($data_tmp["JuristicID"]) : "";
      
      // วันที่จดทะเบียน
      if (isset($data_tmp["RegisterDate"]) && trim($data_tmp["RegisterDate"]) != "" && trim($data_tmp["RegisterDate"]) != '-') {
        $year = substr(trim($data_tmp["RegisterDate"]), 0, 4);
        $month = substr(trim($data_tmp["RegisterDate"]), 4, 2);
        $day = substr(trim($data_tmp["RegisterDate"]), -2);
        $ret["RegisterDate"] = "$day/$month/$year";
      } else {
        $ret["RegisterDate"] = "";
      }
      
      // ชื่อบริษัท
      $ret["JuristicName_TH"] = isset($data_tmp["JuristicName_TH"]) ? trim($data_tmp["JuristicName_TH"]) : "";
      $ret["JuristicName_EN"] = isset($data_tmp["JuristicName_EN"]) ? trim($data_tmp["JuristicName_EN"]) : "";
      $ret["JuristicStatus"] = isset($data_tmp["JuristicStatus"]) ? trim($data_tmp["JuristicStatus"]) : "";
      
      // ทุนจดทะเบียน
      if (isset($data_tmp["RegisterCapital"]) && !empty($data_tmp["RegisterCapital"])) {
        $ret["RegisterCapital"] = $data_tmp["RegisterCapital"];
      }
      
      // ที่อยู่
      if (isset($data_tmp["AddressInformations"]) && is_array($data_tmp["AddressInformations"])) {
        foreach ($data_tmp["AddressInformations"] as $key => $val) {
          $ret["AddressInformations"][$key]["AddressNo"] = isset($val["FullAddress"]) ? $val["FullAddress"] : "";
          $ret["AddressInformations"][$key]["Tumbol"] = isset($val["Tumbol"]) ? $val["Tumbol"] : "";
          $ret["AddressInformations"][$key]["Ampur"] = isset($val["Ampur"]) ? $val["Ampur"] : "";
          $ret["AddressInformations"][$key]["Province"] = isset($val["Province"]) ? $val["Province"] : "";
          $ret["AddressInformations"][$key]["Phone"] = isset($val["Phone"]) ? $val["Phone"] : "";
          $ret["AddressInformations"][$key]["AddressName"] = isset($val["AddressName"]) ? $val["AddressName"] : 'สำนักงาน';
        }
      }
      
      // กรรมการ
      if (isset($data_tmp["CommitteeInformations"]) && is_array($data_tmp["CommitteeInformations"])) {
        foreach ($data_tmp["CommitteeInformations"] as $key => $val) {
          $ret["CommitteeInformations"][$key]["Sequence"] = isset($val["Sequence"]) ? $val["Sequence"] : "";
          $ret["CommitteeInformations"][$key]["Type"] = isset($val["Type"]) ? $val["Type"] : "";
          $ret["CommitteeInformations"][$key]["Title"] = isset($val["Title"]) ? $val["Title"] : "";
          $ret["CommitteeInformations"][$key]["FirstName"] = isset($val["FirstName"]) ? $val["FirstName"] : "";
          $ret["CommitteeInformations"][$key]["LastName"] = isset($val["LastName"]) ? $val["LastName"] : "";
        }
      }
      
      // วัตถุประสงค์
      if (isset($data_tmp["StandardObjectives"]) && is_array($data_tmp["StandardObjectives"])) {
        foreach ($data_tmp["StandardObjectives"] as $key => $val) {
          $ret["StandardObjectives"][$key]["ObjectiveDescription"] = isset($val["ObjectiveDescription"]) ? $val["ObjectiveDescription"] : "";
        }
      }
      
      // การให้อำนาจ
      if (isset($data_tmp["AuthorizeDescriptions"]) && is_array($data_tmp["AuthorizeDescriptions"])) {
        foreach ($data_tmp["AuthorizeDescriptions"] as $key => $val) {
          $ret["AuthorizeDescriptions"][$key]["Sequence"] = isset($val["Sequence"]) ? $val["Sequence"] : "";
          $ret["AuthorizeDescriptions"][$key]["Type"] = isset($val["Type"]) ? $val["Type"] : "";
          $ret["AuthorizeDescriptions"][$key]["AuthorizeDescription"] = isset($val["AuthorizeDescription"]) ? $val["AuthorizeDescription"] : "";
        }
      }
      
    } else {
      // API คืนค่า status ไม่ใช่ 0 หรือไม่มีข้อมูล
      $ret["ERRCODE"] = "0";
      if (isset($ret_tmp["message"]) && !empty($ret_tmp["message"])) {
        $ret["ERRMESG"] = $ret_tmp["message"];
      } else {
        $ret["ERRMESG"] = "ไม่พบข้อมูลนิติบุคคลในระบบ";
      }
    }
    
    return $ret;
  }
  
/////////////////////////////////////////////////////////////////////
function Date2DB 
/////////////////////////////////////////////////////////////////////
(
  $date_in,
  $lang='th'
)
{
  // $lang is current lang
  // format in : dd/mm/yyyy   
  // format out : dd-mm-yyyy-543
  $date_out = "";
  if ($date_in != "") {
    if ($lang=='th') {
      list($d,$m,$y)=explode("/",$date_in);
      $date_out=$d."-".$m."-".(intval($y)-543);
    } else {
      $date_out = str_replace('/', '-', $date_in);
    }
  }
  return $date_out;
}

/////////////////////////////////////////////////////////////////////
function calAge
/////////////////////////////////////////////////////////////////////
(
  $birthdate_in ='' //dd-mm-yyyy
) 
{
  $age_out='';
  if ($birthdate_in !='') {
    $today =date('Y-m-d');
    $today_y=date('Y');
    $today_m=date('m');
    $last_y=intval($today_y) -1;    
    list($d,$m,$y)=explode("-",str_replace("/","-",$birthdate_in));
    if ($y > 2400) {
      $y = $y - 543;
    }

    $year = intval($today_y) - intval($y);
    $age_out =($year >0)? $year.' ปี':'';

    $date1=date_create("$last_y-$m-$d");
    $date2=date_create($today);
    $diff=date_diff($date1,$date2);
    $diff_month = intval($diff->format("%m"));

    if (intval($diff_month) > 0) {
      $age_out .=($age_out!='')?' ':'';
      $age_out .= $diff_month.' เดือน';
    }


    if (intval($today_m) ==1  ) {
      $month_tmp ='12';
      $year_tmp =$last_y;
    } else {
      $month_tmp =sprintf("%02d", intval($today_m)-1); 
      $year_tmp =$today_y;
    }

    $date1=date_create("$year_tmp-$month_tmp-$d");
    $diff=date_diff($date1,$date2);
    $diff_day = intval($diff->format("%d"));

    if (intval($diff_day) > 0) {
      $age_out .=($age_out!='')?' ':'';
      $age_out .= $diff_day.' วัน';
    }

  }



  return $age_out;
}

/////////////////////////////////////////////////////////////////////
  function genurlencode
/////////////////////////////////////////////////////////////////////
(
  $arr_encrypt,
  $menu
)
{
  $secret = "PIDF85246DEOFJSL582D";  
  $encryptionKey = hash('sha256', $secret, true); // binary 32 bytes
  $jsonData = json_encode($arr_encrypt, JSON_UNESCAPED_UNICODE);
  $cipher   = 'aes-256-cbc';
  $ivLength = openssl_cipher_iv_length($cipher);
  $iv = random_bytes($ivLength);
  $encryptedData = openssl_encrypt($jsonData, $cipher, $encryptionKey, OPENSSL_RAW_DATA, $iv);

  $data=array(
    'iv' => base64_encode($iv),
    'data' => base64_encode($encryptedData)
    );
    $packet = json_encode($data, JSON_UNESCAPED_SLASHES);
    $base64code = strtr(base64_encode($packet), '+/', '-_');

    $logfile='/data/logstore/urlencode_'.date("Ymd").'.txt';
    $fp = fopen($logfile,"a");
    fwrite($fp,"[".date("Y-m-d H:i:s")."][menu=".$menu."][Message=".$jsonData."][result=$base64code]"."\n");
    fclose($fp);
    return $base64code;
}
/////////////////////////////////////////////////////////////////////
  function genurldcode
/////////////////////////////////////////////////////////////////////
(
  $data,
  $token,
  $menu
)
{
  $packetJson = base64_decode(strtr($data, '-_', '+/'));
  $packet = json_decode($packetJson, true);
  $result=array();
  if ($packet && isset($packet['data'], $packet['iv'])) {
     $iv            = base64_decode($packet['iv'], true);
    $encryptedData = base64_decode($packet['data'], true);
    $secret = "PIDF85246DEOFJSL582D";  
    $encryptionKey = hash('sha256', $secret, true); // binary 32 bytes
    $jsonData = openssl_decrypt($encryptedData, 'aes-256-cbc', $encryptionKey, OPENSSL_RAW_DATA, $iv);
    $data_out = json_decode($jsonData, true);
    if (isset($data_out['csrftoken']) ) {
      if (hash_equals($data_out['csrftoken'], $token) ) {
        $result['ERRCODE'] =1;
        $result['ERRMESG'] ='success';
        $result['data'] =$data_out;
      } else{
        $result['ERRCODE'] =7000;
        $result['ERRMESG'] ='token incorrect';
      }

    } else {
      $result['ERRCODE'] =6000;
      $result['ERRMESG'] ='token not found';
    }

  }  else{
    $result['ERRCODE'] ='5000';
    $result['ERRMESG'] ='No data';
  }

  $logfile='/data/logstore/urldcode_'.date("Ymd").'.txt';
  $fp = fopen($logfile,"a");
  fwrite($fp,"[".date("Y-m-d H:i:s")."][menu=$menu][Message=$data][errcode=".$result['ERRCODE']."[token=$token]"."\n");
  fclose($fp);
  return $result;
}

/////////////////////////////////////////////////////////////////////
  function genotp
/////////////////////////////////////////////////////////////////////
(
)
{
  $num = random_int(100000, 999999);
  $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';
  $text = '';
  for ($i = 0; $i < 4; $i++) {
    $text .= $chars[random_int(0, strlen($chars) - 1)];
  }

  $result=array();
  $result['num']=$num;
  $result['ref']=$text;
  return $result;
}



  /////////////////////////////////////////////////////////////////////
  function goToThaID
  /////////////////////////////////////////////////////////////////////
  (
    $type_in,         //  1 : Admin  2 : Web  3 : Mobile
    $action_in        // login|register
  ) 
  {
    // prepare data
    $type_in    = trim($type_in);
    $action_in  = trim($action_in);

    $server_name  = $_SERVER["SERVER_NAME"] ?? "";
    if (getenv("SERVERS_STATE")=="PRODUCTION" && $server_name != "apiserver") {
      // authen
      $client_id    = "dDF5MFhiVXRneENTWmIxcWlIdE16SnZTM2NWSVFZZnE";
      $secret_id    = "bjJheTFDRXZYZVJGVFBYbURtYUlJbXRaVGMzVzdxVGladVlzZ1dVVg";
      // url redirect
      $redirect_uri = "https://test-toeaadmin.doe.go.th/thaidcall.php";
      // url thaid
      $thaid_url    = "https://imauth.bora.dopa.go.th/api/v2/oauth2/auth/";
    } elseif (getenv("SERVERS_STATE")=="EATEST" && $server_name != "apiserver") {
      // authen
      $client_id    = "dDF5MFhiVXRneENTWmIxcWlIdE16SnZTM2NWSVFZZnE";
      $secret_id    = "bjJheTFDRXZYZVJGVFBYbURtYUlJbXRaVGMzVzdxVGladVlzZ1dVVg";
      // url redirect
      $redirect_uri = "https://test-toeaadmin.doe.go.th/thaidcall.php";
      // url thaid
      $thaid_url    = "https://imauth.bora.dopa.go.th/api/v2/oauth2/auth/";
    } elseif (getenv("SERVERS_STATE")=="IATEST" && $server_name != "apiserver") {
      // authen
      $client_id    = "bDNWUDBJYVNJVE4xNDhPRUhsTDdZSXNRM0RLZzl6WE4";
      $secret_id    = "OGFKQmtuSnVoNWdWekdtTmJucnFhQ2dQbzhsVUFLSFVvd0R2N29yeA";
      // url redirect
      $redirect_uri = "https://test-toeaadmin.doe.go.th/thaidcall.php";
      // url thaid
      $thaid_url    = "https://imauthsbx.bora.dopa.go.th/api/v2/oauth2/auth/";
    } else {
      // authen
      $client_id    = "bDNWUDBJYVNJVE4xNDhPRUhsTDdZSXNRM0RLZzl6WE4";
      $secret_id    = "OGFKQmtuSnVoNWdWekdtTmJucnFhQ2dQbzhsVUFLSFVvd0R2N29yeA";
      // url redirect
      $redirect_uri = "http://adminweb/thaidcall.php";
      // url thaid
      $thaid_url    = "https://imauthsbx.bora.dopa.go.th/api/v2/oauth2/auth/";
    }
    $scope = urlencode("pid birthdate address given_name middle_name family_name given_name_en middle_name_en family_name_en gender title date_of_issuance date_of_expiry ial");

    header("Authorization: Basic ".base64_encode($client_id.":".$secret_id));
    // prepare state
    $state   = $type_in."|".$action_in."|".rand(100000,999999);
    $state   = base64_encode($state).substr(md5($state),-5);
    // prepare url
    $urldata = "?response_type=code&client_id=".$client_id."&redirect_uri=".$redirect_uri."&scope=".$scope."&state=".$state;
    header("Location: ".$thaid_url.$urldata);
    exit();
  }

  /////////////////////////////////////////////////////////////////////
  function getThaIDError
  /////////////////////////////////////////////////////////////////////
  (
    $state_in
  ) 
  {
    $state_in   = trim($state_in);
    // check state and action
    $state_data     = base64_decode(substr($state_in,0,strlen($state_in)-5));
    list($type_in,$action_in,$rnd_tmp)  = explode("|",$state_data);
    $state_check    = substr(md5($type_in."|".$action_in."|".$rnd_tmp),-5);
    $state_chkbit   = substr($state_in,-5);
    $data_out["TYPE"]   = $type_in;
    $data_out["ACTION"] = $action_in;
    $data_out["ERRCODE"] = 0;
    $data_out["ERRTYPE"] = 1;
    $data_out["ERRMESG"] = "ไม่สามารถดำเนินการได้ เนื่องจากผู้ใช้งาน<br>ยกเลิกการยืนยันตัวตนกรุณาดำเนินการใหม่อีกครั้ง";

    return $data_out;
  }


  /////////////////////////////////////////////////////////////////////
  function getThaIDData
  /////////////////////////////////////////////////////////////////////
  (
    $code_in,
    $state_in
  ) 
  {
    $arr_tmp = getGlobalValue();
    $global_apiurl = $arr_tmp["global_apiurl"];
    $sessionid  = "";
    $csrftoken  = "";
    $smarty     = null;

    // prepare data
    $code_in    = trim($code_in);
    $state_in   = trim($state_in);

    // check env
    $server_name  = $_SERVER["SERVER_NAME"] ?? "";
    if (getenv("SERVERS_STATE")=="PRODUCTION" && $server_name != "apiserver") {
      // authen
      $client_id    = "dDF5MFhiVXRneENTWmIxcWlIdE16SnZTM2NWSVFZZnE";
      $secret_id    = "bjJheTFDRXZYZVJGVFBYbURtYUlJbXRaVGMzVzdxVGladVlzZ1dVVg";
      // url redirect
      $redirect_uri = "https://test-toeaadmin.doe.go.th/thaidcall.php";
      // url thaid
      $thaid_url    = "https://imauth.bora.dopa.go.th/api/v2/oauth2/token/";
    } elseif (getenv("SERVERS_STATE")=="EATEST" && $server_name != "apiserver") {
      // authen
      $client_id    = "dDF5MFhiVXRneENTWmIxcWlIdE16SnZTM2NWSVFZZnE";
      $secret_id    = "bjJheTFDRXZYZVJGVFBYbURtYUlJbXRaVGMzVzdxVGladVlzZ1dVVg";
      // url redirect
      $redirect_uri = "https://test-toeaadmin.doe.go.th/thaidcall.php";
      // url thaid
      $thaid_url    = "https://imauth.bora.dopa.go.th/api/v2/oauth2/token/";
    } elseif (getenv("SERVERS_STATE")=="IATEST" && $server_name != "apiserver") {
      // authen
      $client_id    = "bDNWUDBJYVNJVE4xNDhPRUhsTDdZSXNRM0RLZzl6WE4";
      $secret_id    = "OGFKQmtuSnVoNWdWekdtTmJucnFhQ2dQbzhsVUFLSFVvd0R2N29yeA";
      // url redirect
      $redirect_uri = "https://test-toeaadmin.doe.go.th/thaidcall.php";
      // url thaid
      $thaid_url    = "https://imauthsbx.bora.dopa.go.th/api/v2/oauth2/token/";
    } else {
      // authen
      $client_id    = "bDNWUDBJYVNJVE4xNDhPRUhsTDdZSXNRM0RLZzl6WE4";
      $secret_id    = "OGFKQmtuSnVoNWdWekdtTmJucnFhQ2dQbzhsVUFLSFVvd0R2N29yeA";
      // url redirect
      $redirect_uri = "http://adminweb/thaidcall.php";
      // url thaid
      $thaid_url    = "https://imauthsbx.bora.dopa.go.th/api/v2/oauth2/token/";
    }

    // call check code
    $postdata = "&grant_type=authorization_code&code=".$code_in."&redirect_uri=".$redirect_uri;
    $ch=curl_init($thaid_url);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
    $headers = array('Content-Type:application/x-www-form-urlencoded');
    array_push($headers,"Authorization: Basic ".base64_encode($client_id.":".$secret_id));
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postdata );
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_TIMEOUT, 120);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 120);
    curl_setopt($ch, CURLOPT_AUTOREFERER, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
    curl_setopt($ch, CURLOPT_HEADER, 1);
    $response = curl_exec($ch);  
    $header_size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    $header = substr($response, 0, $header_size);
    $response = substr($response, $header_size);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $data_out = json_decode($response,true);
    // write log
    writelog("thaid",date("Ymd H:i:s")."|".$code_in."|".$state_in."|".$response);

    // check state and action
    $state_data     = base64_decode(substr($state_in,0,strlen($state_in)-5));
    list($type_in,$action_in,$rnd_tmp)  = explode("|",$state_data);
    $state_check    = substr(md5($type_in."|".$action_in."|".$rnd_tmp),-5);
    $state_chkbit   = substr($state_in,-5);
    $data_out["TYPE"]   = $type_in;
    $data_out["ACTION"] = $action_in;

    if (in_array($httpCode,array(200,201,202))) {
      if (!isset($data_out["error"]) && $state_check==$state_chkbit) {
        $now = strtotime(date("Y-m-d"));

        $birthdate_date = strtotime($data_out["birthdate"]);
        $cardcreated_date = strtotime($data_out["cardCreated"]);
        $cardexpired_date = strtotime($data_out["cardExpired"]);

        $data_out["cardExpired"] = date("d-m-Y",$cardexpired_date);
        $data_out["birthdate"] = date("d-m-Y",$birthdate_date);
        $data_out["AGE"] = "";
        if ($data_out["birthdate"] != "") {
          $data_out["AGE"] = calAge($data_out["birthdate"]);
        }
        $data_out["birthdateth"] = date("d-m",$birthdate_date)."-".(date("Y",$birthdate_date)+543);
        $data_out["cardCreated"] = date("d-m-Y",$cardcreated_date);

        // check card expire
        //if ($cardexpired_date > $now) {
        if (true) {
          $data_out["ERRCODE"] = 1;
          $data_out["ERRTYPE"] = 1;
          $data_out["ERRMESG"] = "เชื่อมต่อสำเร็จ";

          // get prefix
          $prefix_en = "";
          $data_out["PFID"] = "1";
          if ($data_out["titleTh"]=="นาย") {
            $data_out["PFID"] = "1";
            $prefix_en = "MR.";
          } elseif ($data_out["titleTh"]=="น.ส.") {
            $data_out["PFID"] = "3";
            $prefix_en = "MISS ";
          } elseif ($data_out["titleTh"]=="นาง") {
            $data_out["PFID"] = "2";
            $prefix_en = "MRS.";
          }
          $data_out["TITLE"] = $data_out["titleTh"];

          // get gender
          if ($data_out["gender"]=="male") {
            $data_out["GENDER"] = "1";
          } elseif ($data_out["gender"]=="female") {
            $data_out["GENDER"] = "2";
          }

          // get fullname
          $data_out["FULLNAME"] = "";
          if ($data_out["titleTh"] != "") {
            $data_out["FULLNAME"] .= ($data_out["FULLNAME"]=="")?"":" ";
            $data_out["FULLNAME"] .= $data_out["titleTh"];
          }
          if ($data_out["given_name"] != "") {
            $data_out["FULLNAME"] .= ($data_out["FULLNAME"]=="")?"":" ";
            $data_out["FULLNAME"] .= $data_out["given_name"];
          }
          if ($data_out["middle_name"] != "") {
            $data_out["FULLNAME"] .= ($data_out["FULLNAME"]=="")?"":" ";
            $data_out["FULLNAME"] .= $data_out["middle_name"];
          }
          if ($data_out["family_name"] != "") {
            $data_out["FULLNAME"] .= ($data_out["FULLNAME"]=="")?"":" ";
            $data_out["FULLNAME"] .= $data_out["family_name"];
          }

          // get fullnameen
          $data_out["FULLNAMEEN"] = "";
          if ($prefix_en != "") {
            $data_out["FULLNAMEEN"] .= ($data_out["FULLNAMEEN"]=="")?"":" ";
            $data_out["FULLNAMEEN"] .= $prefix_en;
          }
          if ($data_out["given_name_en"] != "") {
            $data_out["FULLNAMEEN"] .= ($data_out["FULLNAMEEN"]=="")?"":" ";
            $data_out["FULLNAMEEN"] .= $data_out["given_name_en"];
          }
          if ($data_out["middle_name_en"] != "") {
            $data_out["FULLNAMEEN"] .= ($data_out["FULLNAMEEN"]=="")?"":" ";
            $data_out["FULLNAMEEN"] .= $data_out["middle_name_en"];
          }
          if ($data_out["family_name_en"] != "") {
            $data_out["FULLNAMEEN"] .= ($data_out["FULLNAMEEN"]=="")?"":" ";
            $data_out["FULLNAMEEN"] .= $data_out["family_name_en"];
          }

          $data_out["PROVID"]   = "";
          $data_out["PROVNAME"] = "";
          $data_out["DTID"]     = "";
          $data_out["DTNAME"]   = "";
          $data_out["SDTID"]    = "";
          $data_out["SDTNAME"]  = "";
          $data_out["ADDRESS"]  = "";
          $data_out["POSTCODE"] = "";

          $data_out["FULLADDRESS"]  = trim($data_out["address"]["formatted"]);
          $arr_tmp = preg_split('/\s+/', $data_out["FULLADDRESS"]);
          for ($i=count($arr_tmp)-1;$i>=0;$i--) {
            if ($i==count($arr_tmp)-1) {
              $data_out["PROVNAME"] = $arr_tmp[$i];
            } elseif ($i==count($arr_tmp)-2) {
              $data_out["DTNAME"] = $arr_tmp[$i];
            } elseif ($i==count($arr_tmp)-3) {
              $data_out["SDTNAME"] = $arr_tmp[$i];
            } else {
              $data_out["ADDRESS"] = trim($arr_tmp[$i]." ".$data_out["ADDRESS"]);
            }
          }
          unset($arr_tmp);

          // find province
          if ($data_out["PROVNAME"] != "") {

            if (mb_substr($data_out["PROVNAME"],0,2)=="จ.") {
              $data_out["PROVNAME"] = trim(mb_substr($data_out["PROVNAME"],2));
            }
            #query data
            $filters = array("province.page_size"=>"1000");
            $orderby = "";
            $result = getapi_func($sessionid,$csrftoken,$global_apiurl."/admin/province/", $smarty, $filters, "1", $orderby, $data);
            foreach (($data["results"] ?? array()) as $eachtmp) {
              if ($eachtmp["nameth"]==$data_out["PROVNAME"]) {
                $data_out["PROVID"] = $eachtmp["id"];
                break;
              }
            }
          }

          // find amphur
          if ($data_out["PROVID"] != "") {
            // replace pattern
            $pattern = '/^(อำเภอ|เขต|อ\.|ข\.)\s*/u';
            if (mb_substr($data_out["DTNAME"],0,2)=="อ.") {
              $data_out["DTNAME"] = trim(mb_substr($data_out["DTNAME"],2));
            }
            if (mb_substr($data_out["DTNAME"],0,3)=="เขต") {
              $data_out["DTNAME"] = trim(mb_substr($data_out["DTNAME"],3));
            }
            #query data
            $filters = array("district.page_size"=>"1000","district.pvid"=>$data_out["PROVID"]);
            $orderby = "";
            $result = getapi_func($sessionid,$csrftoken,$global_apiurl."/admin/district/", $smarty, $filters, "1", $orderby, $data);
            foreach (($data["results"] ?? array()) as $eachtmp) {
              $chktemp = trim(preg_replace($pattern, '', $eachtmp["nameth"]));
              if ($chktemp==$data_out["DTNAME"]) {
                $data_out["DTID"] = $eachtmp["id"];
                break;
              }
            }
          }

          // find tumbol
          if ($data_out["DTID"] != "") {
            // replace pattern
            $pattern = '/^(ตำบล|แขวง|ต\.)\s*/u';
            if (mb_substr($data_out["SDTNAME"],0,2)=="ต.") {
              $data_out["SDTNAME"] = trim(mb_substr($data_out["SDTNAME"],2));
            }
            if (mb_substr($data_out["SDTNAME"],0,4)=="แขวง") {
              $data_out["SDTNAME"] = trim(mb_substr($data_out["SDTNAME"],4));
            }
            #query data
            $filters = array("subdistrict.page_size"=>"1000","subdistrict.pvid"=>$data_out["PROVID"],"subdistrict.dtid"=>$data_out["DTID"]);
            $orderby = "";
            $result = getapi_func($sessionid,$csrftoken,$global_apiurl."/admin/subdistrict/", $smarty, $filters, "1", $orderby, $data);
            foreach (($data["results"] ?? array()) as $eachtmp) {
              $chktemp = trim(preg_replace($pattern, '', $eachtmp["nameth"]));
              if ($chktemp==$data_out["SDTNAME"]) {
                $data_out["SDTID"] = $eachtmp["id"];
                $data_out["POSTCODE"] = $eachtmp["postcode"] ?? "";
                break;
              }
            }
          }

        } else {
          $data_out["ERRCODE"] = -102;
          $data_out["ERRTYPE"] = 1;
          $data_out["ERRMESG"] = "ไม่สามารถดำเนินการได้ เนื่องจากบัตรประชาชนหมดอายุ";
        }
      } else {
        // other error
        $data_out["ERRCODE"] = -101;
        $data_out["ERRTYPE"] = 1;
        $data_out["ERRMESG"] = "ไม่สามารถดำเนินการได้ เนื่องจากไม่ได้ดำเนินการ<br>ภายในเวลาที่กำหนด กรุณาดำเนินการใหม่อีกครั้ง";  
      }
    } else {
      // other error
      $data_out["ERRCODE"] = -99;
      $data_out["ERRTYPE"] = 1;
      $data_out["ERRMESG"] = "ไม่สามารถตรวจสอบข้อมูลกับระบบ ThaID ได้ในขณะนี้<br>กรุณาลองใหม่ภายหลัง";  
    }
    return $data_out;
  }

  /////////////////////////////////////////////////////////////////////
  function goToSSODoe
  /////////////////////////////////////////////////////////////////////
  (
  )
  {
    // simulate
    if (getenv("SERVERS_STATE")=="PRODUCTION") {
      $link = "https://test-toeaadmin.doe.go.th/doesso.php";
    } else {
      $link = "http://adminweb/doesso.php";
    }
    header("Location: ".$link);
    exit();
  }
  /////////////////////////////////////////////////////////////////////
  // ฟังก์ชันดึงข้อมูลผู้ใช้จาก SSO DOE ด้วย token
  // อ้างอิงจาก LBANK-WEB: ssologin.php
  /////////////////////////////////////////////////////////////////////
  function getDOESSOData
  /////////////////////////////////////////////////////////////////////
  (
    $token_in         // SSO token จาก e-service.doe.go.th
  )
  {
    $token_in = trim($token_in);
    $data_out = array();

//    $server_name  = getData($_SERVER,"SERVER_NAME","");
//    if (getenv("SERVERS_STATE")=="PRODUCTION" && $server_name != "apiserver") {
//      $sso_api_url = "https://e-service.doe.go.th/";
//    } else {
//      $sso_api_url = "https://e-service.doe.go.th/";
//    }
//
//    // เรียก SSO API เพื่อดึงข้อมูลผู้ใช้จาก token
//    $ch = curl_init();
//    curl_setopt_array($ch, array(
//      CURLOPT_URL => $sso_api_url.'ssoService?cmd=getUserInfo&ssoToken='.$token_in,
//      CURLOPT_RETURNTRANSFER => true,
//      CURLOPT_ENCODING => "",
//      CURLOPT_MAXREDIRS => 10,
//      CURLOPT_TIMEOUT => 30,
//      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
//      CURLOPT_CUSTOMREQUEST => "GET",
//      CURLOPT_HTTPHEADER => array(
//        "Content-Type: application/json"
//      ),
//    ));
//    $response = curl_exec($ch);
//    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
//    curl_close($ch);
//
//    // write log
//    writelog("sso_doe",date("Ymd H:i:s")."|token=".$token_in."|response=".$response);
//
//    $result = json_decode($response, true);

    // simulation
    $result["status"]   = "0";
    $result["data"]["userMode"] = "0";
    $result["data"]["psnId"]    = "1200100470000";
    $result["data"]["titleId"]  = "1";
    $result["data"]["titleTh"]  = "1";
    $result["data"]["firstName"]  = "สมชัย";
    $result["data"]["lastName"]   = "สายนาน";
    $result["data"]["firstNameEn"] = "";
    $result["data"]["lastNameEn"]   = "";
    $result["data"]["birthdate"]    = "01-01-1984";
    $result["data"]["email"] = "pomcs_16@hotmail.com";
    $result["data"]["moblieNo"] = "0825982941";

    if (isset($result["status"]) && $result["status"] == "0") {
      // สำเร็จ: ดึงข้อมูลผู้ใช้จาก response
      $user_data = $result["data"];
      $data_out["ERRCODE"]     = 1;
      $data_out["ERRTYPE"]     = 0;
      $data_out["ERRMESG"]     = "เชื่อมต่อ SSO สำเร็จ";
      $data_out["USERMODE"]    = $result["userMode"] ?? "";
      $data_out["IDCARD"]      = $user_data["psnId"] ?? "";
      $data_out["TITLEID"]     = $user_data["titleId"] ?? "";

      $data_out["PFID"] = "4";
      if ($data_out["TITLEID"]=="1") {
        $data_out["PFID"] = "1";
        $data_out["TITLE"] = "นาย";
      } elseif ($data_out["titleTh"]=="2") {
        $data_out["PFID"] = "3";
        $data_out["TITLE"] = "น.ส.";
      } elseif ($data_out["titleTh"]=="3") {
        $data_out["PFID"] = "2";
        $data_out["TITLE"] = "นาง";
      }
      $data_out["TITLE"] = "";

      $data_out["FIRSTNAME"]   = $user_data["firstName"] ?? "";
      $data_out["LASTNAME"]    = $user_data["lastName"] ?? "";
      $data_out["FIRSTNAMEEN"] = $user_data["firstNameEn"] ?? "";
      $data_out["LASTNAMEEN"]  = $user_data["lastNameEn"] ?? "";
      $data_out["BIRTHDATE"]   = $user_data["birthdate"] ?? "";
      $data_out["EMAIL"]       = $user_data["email"] ?? "";
      $data_out["MOBILE"]      = $user_data["moblieNo"] ?? "";
    } else {
      // ไม่สำเร็จ
      $data_out["ERRCODE"] = -1;
      $data_out["ERRTYPE"] = 1;
      $data_out["ERRMESG"] = $result["message"] ?? "ไม่สามารถเชื่อมต่อกับระบบ SSO ได้ กรุณาติดต่อเจ้าหน้าที่";
    }

    return $data_out;
  }

/////////////////////////////////////////////////////////////////////
  function gentokenfile
/////////////////////////////////////////////////////////////////////
(
$filename
)
{
  $arr_out = array();
  $arr_out['token']='';
  $arr_out['ctoken']='';
  if ($filename!='') {
    $rand        = mt_rand(0000000000,9999999999);
    $now         = date('YmdHis');
    $token       = "c".$now.$rand;
    $ctmp = md5($token."|".$filename."|ckdtoea");
    $ctoken      = substr($ctmp,0,5).substr($ctmp,-5);
    $arr_out['token']=$token;
    $arr_out['ctoken']=$ctoken;
  }

  return $arr_out;
}

/////////////////////////////////////////////////////////////////////
function getprivilegegroup
///////////////////////////////////////////////////////////////////// 
(
)
{
    $menu_tmp = array(
      array("SVID"=>"1200000000","TITLE"=>"พิจารณาคำขอ","CHILD"=>0, "CHECKED"=>0, "ARRAY"=>array()),
      array("SVID"=>"1210000000","TITLE"=>"อนุมัติคำขอ (หัวหน้าฝ่าย)","CHILD"=>0, "CHECKED"=>0,"ARRAY"=>array()),
      array("SVID"=>"1220000000","TITLE"=>"อนุมัติคำขอ (หัวหน้ากลุ่ม) ","CHILD"=>0,"CHECKED"=>0, "ARRAY"=>array()),
      array("SVID"=>"1230000000","TITLE"=>"อนุมัติคำขอ (หัวหน้างาน) ","CHILD"=>0,"CHECKED"=>0, "ARRAY"=>array()),
      array("SVID"=>"1240000000","TITLE"=>"อนุมัติคำขอ (ผู้อำนวยการ) ","CHILD"=>0,"CHECKED"=>0, "ARRAY"=>array()),
      array("SVID"=>"1250000000","TITLE"=>"อนุมัติคำขอ (จัดหางาน) ","CHILD"=>0,"CHECKED"=>0, "ARRAY"=>array()),
      array("SVID"=>"1260000000","TITLE"=>"อนุมัติคำขอ (รองอธิบดี) ","CHILD"=>0,"CHECKED"=>0,"ARRAY"=>array()),
      array("SVID"=>"1270000000","TITLE"=>"อนุมัติคำขอ (อธิบดี) ","CHILD"=>0,"CHECKED"=>0,"ARRAY"=>array() ),
      //array("SVID"=>"","TITLE"=>"เรื่องร้องเรียน ร้องทุกข์","ARRAY"=>array()),
      array("SVID"=>"1290000000","TITLE"=>"พิมพ์หนังสือออก","CHILD"=>0,"CHECKED"=>0,"ARRAY"=>array()),
      //array("SVID"=>"","TITLE"=>"Dashboard","MENU"=>"","ARRAY"=>array()),
      array("SVID"=>"1300000000","TITLE"=>"ค้นหาข้อมูลคนหางาน","CHILD"=>0,"CHECKED"=>0,"ARRAY"=>array()),
      array("SVID"=>"1310000000","TITLE"=>"ตรวจสอบข้อมูลคนหางาน","CHILD"=>1,"CHECKED"=>0,"ARRAY"=>
        array(
            array ("SVID"=>"1310001000","TITLE"=>"ดูข้อมูล","CHECKED"=>0),
            array ("SVID"=>"1310002000","TITLE"=>"แก้ไขข้อมูล","CHECKED"=>0),
            array ("SVID"=>"1310003000","TITLE"=>"Blacklist","CHECKED"=>0),
            array ("SVID"=>"1310004000","TITLE"=>"ข้อมูลประวัติคนหางาน","CHECKED"=>0)
        )
        ),
      array("SVID"=>"1320000000","TITLE"=>"ตรวจสอบข้อมูลลงทะเบียนคนหางาน","CHILD"=>0,"CHECKED"=>0,"ARRAY"=>array()  ),
      array("SVID"=>"1330000000","TITLE"=>"จัดการโอนงาน","CHILD"=>0,"CHECKED"=>0,"ARRAY"=>array()  ),
      array("SVID"=>"1340000000","TITLE"=>"กองทะเบียน (กทค.)","CHILD"=>1,"CHECKED"=>0,
            "ARRAY"=>array(
                 array("SVID"=>"1340100000","TITLE"=>"รายชื่อบริษัทจัดหางาน" ,"CHECKED"=>0),
                 array("SVID"=>"1340200000","TITLE"=>"รายชื่อบริษัทจัดหางาน (คนประจำเรือ)" ,"CHECKED"=>0),
                 array("SVID"=>"1340300000","TITLE"=>"รายงาน","CHECKED"=>0 ),
            )
      ),
      array("SVID"=>"1350000000","TITLE"=>"ฝ่ายทะเบียนคนหางานและสารสนเทศ","CHILD"=>0,"CHECKED"=>0,
            "ARRAY"=>array(
                 array("SVID"=>"1350100000","TITLE"=>"ขึ้นทะเบียนคนหางาน (ศท.1)","CHECKED"=>0 ),
                 array("SVID"=>"1350200000","TITLE"=>"จัดการข้อมูลคนหางาน" ,"CHECKED"=>0),
                 array("SVID"=>"1350300000","TITLE"=>"จัดการนายจ้างต่างประเทศ" ,"CHECKED"=>0),
                 array("SVID"=>"1350400000","TITLE"=>"จัดการตำแหน่งงาน","CHECKED"=>0 ),
                 array("SVID"=>"1350500000","TITLE"=>"โอนงาน","CHECKED"=>0 ),
                 array("SVID"=>"1350600000","TITLE"=>"รายงานเกี่ยวกับข้อมูลคนหางาน" ,"CHECKED"=>0),
                 array("SVID"=>"1350700000","TITLE"=>"รายงานเกี่ยวกับจำนวนคนหางาน","CHECKED"=>0),
                 array("SVID"=>"1350800000","TITLE"=>"ทะเบียนแรงงานที่มีทักษะเฉพาะ" ,"CHECKED"=>0),
            )
      ),
        /*
      array("SVID"=>"1360000000","TITLE"=>"ฝ่ายพิจารณาอนุญาต",
            "ARRAY"=>array(
                 array("SVID"=>"","TITLE"=>"จัดการข้อมูล จต.3" ),
                 array("SVID"=>"","TITLE"=>"จัดการข้อมูลนายจ้างในประเทศ" ),
                 array("SVID"=>"","TITLE"=>"จัดการข้อมูล จต.2" ),
                 array("SVID"=>"","TITLE"=>"จัดการคำขอ จง. 23" ),
                 array("SVID"=>"","TITLE"=>"โอนงาน" ),
                 array("SVID"=>"","TITLE"=>"จัดการตำแหน่งงาน" ),
                 array("SVID"=>"","TITLE"=>"รายงาน" ),
            )
      ),
        
      array("SVID"=>"","TITLE"=>"ฝ่ายกองทุนเพื่อคนหางาน","CHILD"=>0,"CHECKED"=>0,
            "ARRAY"=>array(
                 array("SVID"=>"","TITLE"=>"จัดการสมาชิกกองทุนคนหางาน","CHECKED"=>0 ),
                 array("SVID"=>"","TITLE"=>"จัดการหนังสือรับรองสิทธิเพื่อขอสินเชื่อ","CHECKED"=>0 ),
                 array("SVID"=>"","TITLE"=>"จัดการเงินสงเคราะห์คนหางาน" ,"CHECKED"=>0),
                 array("SVID"=>"","TITLE"=>"สร้างคำขอรับเงินสงเคราะห์คนหางาน" ,"CHECKED"=>0),
                 array("SVID"=>"","TITLE"=>"โอนงาน","CHECKED"=>0 ),
                 array("SVID"=>"","TITLE"=>"โอนงาน (เงินสงเคราะห์)","CHECKED"=>0 ),
                 array("SVID"=>"","TITLE"=>"รายงาน" ,"CHECKED"=>0),
            )
      ),
      array("SVID"=>"","TITLE"=>"ฝ่ายฝึกอบรมคนหางาน","CHILD"=>0,"CHECKED"=>0,
            "ARRAY"=>array(
                 array("SVID"=>"","TITLE"=>"จองห้องอบรมให้คนหางาน" ,"CHECKED"=>0),
                 array("SVID"=>"","TITLE"=>"จัดการห้องอบรม","CHECKED"=>0 ),
                 array("SVID"=>"","TITLE"=>"ดำเนินการอบรม","CHECKED"=>0 ),
                 array("SVID"=>"","TITLE"=>"จัดการข้อมูลสถานฝึกอบรมด้านภาษา","CHECKED"=>0 ),
                 array("SVID"=>"","TITLE"=>"โอนงาน" ,"CHECKED"=>0),
                 array("SVID"=>"","TITLE"=>"รายงาน" ,"CHECKED"=>0),
            )
      ),
      array("SVID"=>"","TITLE"=>"ฝ่ายส่งเสริมและพัฒนาระบบการไปทำงานต่างประเทศ","CHILD"=>0,"CHECKED"=>0,
            "ARRAY"=>array(
                 array("SVID"=>"","TITLE"=>"จัดการข้อมูลสถานพยาบาล","CHECKED"=>0 ),
                 array("SVID"=>"","TITLE"=>"จัดการข้อมูลสถานทดสอบฝีมือแรงงาน","CHECKED"=>0 ),
                 array("SVID"=>"","TITLE"=>"จัดการข้อมูลบริษัทจัดหางานไต้หวัน","CHECKED"=>0 ),
                 array("SVID"=>"","TITLE"=>"จัดการข้อมูลองค์กรผู้ส่ง","CHECKED"=>0 ),
                 array("SVID"=>"","TITLE"=>"จัดการสัญญาจ้างกลาง (Template)","CHECKED"=>0),
                 array("SVID"=>"","TITLE"=>"โอนงาน","CHECKED"=>0 ),
                 array("SVID"=>"","TITLE"=>"รายงาน" ,"CHECKED"=>0),
            )
      ),
        /*
      array("SVID"=>"","TITLE"=>"ฝ่ายรัฐจัดส่ง (เกาหลี)",
            "ARRAY"=>array(
                 array("SVID"=>"1350100000","TITLE"=>"จัดการประกาศรับสมัคร" ),
                 array("SVID"=>"1350200000","TITLE"=>"จัดการการรับรายงานตัว" ),
                 array("SVID"=>"1350300000","TITLE"=>"พิจารณาคำขอ" ),
                 array("SVID"=>"1350400000","TITLE"=>"รายการคำขอการสมัคร" ),
                 array("SVID"=>"1350500000","TITLE"=>"โอนงาน" ),
                 array("SVID"=>"1350600000","TITLE"=>"จัดการการสมัคร" ),
                 array("SVID"=>"1350700000","TITLE"=>"จัดการรอบจัดส่งคนหางาน" ),
                 array("SVID"=>"1350800000","TITLE"=>"รายงาน" ),
            )
      ),
       
      array("SVID"=>"","TITLE"=>"ฝ่ายรัฐจัดส่ง (ญี่ปุ่น)","MENU"=>"","SMENU"=>"","ICON"=>"","ICONCLASS"=>"dashly-custom-icon sidebar-link-icon","SELCHILD"=>"","BOX"=>2,
            "ARRAY"=>array(
                 array("SVID"=>"","TITLE"=>"จัดการประกาศรับสมัคร" ),
                 array("SVID"=>"","TITLE"=>"จัดการการสมัคร" ),
                 array("SVID"=>"","TITLE"=>"จัดการรอบจัดส่งคนหางาน" ),
                 array("SVID"=>"","TITLE"=>"พิจารณาคำขอ" ),
                 array("SVID"=>"","TITLE"=>"รายการคำขอการสมัคร" ),
                 array("SVID"=>"","TITLE"=>"โอนงาน" ),
                 array("SVID"=>"","TITLE"=>"รายงาน" ),
            )
      ),
      array("SVID"=>"","TITLE"=>"ฝ่ายรัฐจัดส่ง (ไต้หวันและอื่นๆ)","MENU"=>"","SMENU"=>"","ICON"=>"","ICONCLASS"=>"dashly-custom-icon sidebar-link-icon","SELCHILD"=>"","BOX"=>2,
            "ARRAY"=>array(
                 array("SVID"=>"","TITLE"=>"จัดการประกาศรับสมัคร" ),
                 array("SVID"=>"","TITLE"=>"จัดการการสมัคร" ),
                 array("SVID"=>"","TITLE"=>"จัดการรอบจัดส่งคนหางาน" ),
                 array("SVID"=>"","TITLE"=>"พิจารณาคำขอ" ),
                 array("SVID"=>"","TITLE"=>"รายการคำขอการสมัคร" ),
                 array("SVID"=>"","TITLE"=>"โอนงาน" ),
                 array("SVID"=>"","TITLE"=>"รายงาน" ),
            )
      ),
      array("SVID"=>"","TITLE"=>"ฝ่ายรัฐจัดส่ง (อิสราเอล)","MENU"=>"","SMENU"=>"","ICON"=>"","ICONCLASS"=>"dashly-custom-icon sidebar-link-icon","SELCHILD"=>"","BOX"=>2,
            "ARRAY"=>array(
                 array("SVID"=>"","TITLE"=>"จัดการประกาศรับสมัคร" ),
                 array("SVID"=>"","TITLE"=>"จัดการการสมัคร" ),
                 array("SVID"=>"","TITLE"=>"จัดการรอบจัดส่งคนหางาน" ),
                 array("SVID"=>"","TITLE"=>"พิจารณาคำขอ" ),
                 array("SVID"=>"","TITLE"=>"รายการคำขอการสมัคร" ),
                 array("SVID"=>"","TITLE"=>"โอนงาน" ),
                 array("SVID"=>"","TITLE"=>"รายชื่อผู้สมัคร" ),
                 array("SVID"=>"","TITLE"=>"รายงาน" ),
            )
      ),
      array("SVID"=>"","TITLE"=>"ส่วนงานจัดหางานกรุงเทพ","MENU"=>"","SMENU"=>"","ICON"=>"","ICONCLASS"=>"dashly-custom-icon sidebar-link-icon","SELCHILD"=>"","BOX"=>2,
            "ARRAY"=>array(
                 array("SVID"=>"","TITLE"=>"All pages" ),
                 array("SVID"=>"","TITLE"=>"Integrations" ),
                 array("SVID"=>"","TITLE"=>"Integrations single" ),
            )
      ),
      array("SVID"=>"","TITLE"=>"ส่วนงานจัดหางานต่างจังหวัด","MENU"=>"","SMENU"=>"","ICON"=>"","ICONCLASS"=>"dashly-custom-icon sidebar-link-icon","SELCHILD"=>"","BOX"=>2,
            "ARRAY"=>array(
                 array("SVID"=>"","TITLE"=>"All pages" ),
                 array("SVID"=>"","TITLE"=>"Integrations" ),
                 array("SVID"=>"","TITLE"=>"Integrations single" ),
            )
      ),
      array("SVID"=>"","TITLE"=>"ด่านตรวจคนหางาน","MENU"=>"","SMENU"=>"","ICON"=>"","ICONCLASS"=>"fa900-icon-menu sidebar-link-icon","SELCHILD"=>"","BOX"=>2,
            "ARRAY"=>array(
                 array("SVID"=>"","TITLE"=>"แจ้งการเดินทางขาเข้า","GROUPTYPE"=>"","MENU"=>"travel-information","SMENU"=>"inbound-travel" ),
                 array("SVID"=>"","TITLE"=>"แจ้งการเดินทางขาออก","GROUPTYPE"=>"","MENU"=>"travel-information","SMENU"=>"outbound-travel" ),
            )
      ),
      array("SVID"=>"","TITLE"=>"รายงานทางสถิติ","MENU"=>"","SMENU"=>"","ICON"=>"","ICONCLASS"=>"fa900-icon-menu sidebar-link-icon","SELCHILD"=>"","BOX"=>2,
      ),
      array("SVID"=>"","TITLE"=>"รายงานทางทะเบียน","MENU"=>"","SMENU"=>"","ICON"=>"","ICONCLASS"=>"fa900-icon-menu sidebar-link-icon","SELCHILD"=>"","BOX"=>2,
      ),
      array("SVID"=>"","TITLE"=>"สรุปข้อมูลแบบสำรวจ","MENU"=>"","SMENU"=>"","ICON"=>"","ICONCLASS"=>"fa900-icon-menu sidebar-link-icon","SELCHILD"=>"","BOX"=>2,
      ),
      array("SVID"=>"","TITLE"=>"ประวัติรายการคำขอ","MENU"=>"other-manage","SMENU"=>"history-request","ICON"=>"","ICONCLASS"=>"fa900-icon-menu sidebar-link-icon","SELCHILD"=>"","BOX"=>2,
      ),
      array("SVID"=>"","TITLE"=>"ตรวจสอบข้อมูลเดิม (ระบบ สรต.3)","MENU"=>"other-manage","SMENU"=>"old-dataseeker","ICON"=>"","ICONCLASS"=>"fa900-icon-menu sidebar-link-icon","SELCHILD"=>"","BOX"=>2,
      ),
       */
      array("SVID"=>"1170000000","TITLE"=>"ตรวจสอบข้อมูลกับหน่วยงานอื่น","CHILD"=>0,"CHECKED"=>0,
            "ARRAY"=>array(
                 array("SVID"=>"1170100000","TITLE"=>"ข้อมูลคนหางาน (ป.ค.)" ,"CHECKED"=>0),
                 array("SVID"=>"1170200000","TITLE"=>"ข้อมูลนิติบุคคล (DBD)","CHECKED"=>0 ),
            ) ),
      array("SVID"=>"1180000000","TITLE"=>"รายงานเฉพาะกิจ", "CHILD"=>0,"CHECKED"=>0,"ARRAY"=>array()),
      array("SVID"=>"1010000000","TITLE"=>"จัดการกลุ่มสิทธิ์", "CHILD"=>1,"CHECKED"=>0, "ARRAY"=>
        array(
            array("SVID"=>"1010001000","TITLE"=>"เพิ่มข้อมูลกลุ่มสิทธิ์","CHECKED"=>0),
            array("SVID"=>"1010002000","TITLE"=>"ดูข้อมูลกลุ่มสิทธิ์","CHECKED"=>0),
            array("SVID"=>"1010003000","TITLE"=>"แก้ไขข้อมูลกลุ่มสิทธิ์","CHECKED"=>0),
            array("SVID"=>"1010004000","TITLE"=>"ลบข้อมูลกลุ่มสิทธิ์","CHECKED"=>0),
            array("SVID"=>"1010005000","TITLE"=>"ย้ายกลุ่มสิทธิ์","CHECKED"=>0),
            array("SVID"=>"1010006000","TITLE"=>"ดูจำนวนคนในกลุ่ม","CHECKED"=>0)
        )
      ),
      array("SVID"=>"1090000000","TITLE"=>"จัดการคำขอลงทะเบียนเจ้าหน้าที่", "CHILD"=>0,"CHECKED"=>0,
            "ARRAY"=>array(
                 array("SVID"=>"1090100000","TITLE"=>"พิจารณาคำขอ","CHECKED"=>0 ),
                 array("SVID"=>"1090200000","TITLE"=>"อนุมติคำขอ" ,"CHECKED"=>0),
                 array("SVID"=>"1090300000","TITLE"=>"รายการคำขอ","CHECKED"=>0),
                 array("SVID"=>"1090400000","TITLE"=>"โอนงาน" ,"CHECKED"=>0),
            )
      ),
      array("SVID"=>"1020000000","TITLE"=>"จัดการข้อมูลเจ้าหน้าที่","CHILD"=>1,"CHECKED"=>0, "ARRAY"=> 
        array(
          array("SVID"=>"1020001000","TITLE"=>"เพิ่มข้อมูลเจ้าหน้าที่" ,"CHECKED"=>0),
          array("SVID"=>"1020002000","TITLE"=>"ดูข้อมูลเจ้าหน้าที่" ,"CHECKED"=>0),
          array("SVID"=>"1020003000","TITLE"=>"แก้ไขข้อมูลเจ้าหน้าที่","CHECKED"=>0 ),
          array("SVID"=>"1020004000","TITLE"=>"ลบข้อมูลเจ้าหน้าที่" ,"CHECKED"=>0),
          array("SVID"=>"1020005000","TITLE"=>"ตั้งรหัสผ่าน" ,"CHECKED"=>0)
        )
      ),
      array("SVID"=>"1030000000","TITLE"=>"จัดการข้อมูลสำนักงานแรงงาน","CHILD"=>1,"CHECKED"=>0,"ARRAY"=>
        array(
            array("SVID"=>"1030001000","TITLE"=>"เพิ่มข้อมูลเจ้าหน้าที่","CHECKED"=>0 ),
            array("SVID"=>"1030002000","TITLE"=>"ดูข้อมูลเจ้าหน้าที่","CHECKED"=>0 ),
            array("SVID"=>"1030003000","TITLE"=>"แก้ไขข้อมูลเจ้าหน้าที่","CHECKED"=>0 ),
            array("SVID"=>"1030004000","TITLE"=>"ลบข้อมูลเจ้าหน้าที่" ,"CHECKED"=>0),
            array("SVID"=>"1030005000","TITLE"=>"ตั้งรหัสผ่าน" ,"CHECKED"=>0)
        )
      ),
      array("SVID"=>"1040000000","TITLE"=>"จัดการข้อมูลสิทธิ์นายจ้างต่างประเทศ","CHILD"=>1,"CHECKED"=>0,"ARRAY"=>
        array(
          array("SVID"=>"1040001000","TITLE"=>"แก้ไขสถานะผู้ใช้งาน","CHECKED"=>0 ),
          array("SVID"=>"1040002000","TITLE"=>"ตั้งรหัสผ่าน","CHECKED"=>0 )
        )
      ),
      array("SVID"=>"1050000000","TITLE"=>"จัดการข้อมูลสิทธิ์นายจ้างในประเทศ","CHILD"=>1,"CHECKED"=>0,"ARRAY"=>
        array(
          array("SVID"=>"1050001000","TITLE"=>"แก้ไขสถานะผู้ใช้งาน","CHECKED"=>0 ),
          array("SVID"=>"1050002000","TITLE"=>"ตั้งรหัสผ่าน","CHECKED"=>0 )
        )
      ),
      array("SVID"=>"1060000000","TITLE"=>"จัดการข้อมูลสิทธิ์คนหางาน","CHILD"=>1,"CHECKED"=>0,"ARRAY"=>
        array(
          array("SVID"=>"1060001000","TITLE"=>"แก้ไขสถานะผู้ใช้งาน","CHECKED"=>0 ),
          array("SVID"=>"1060002000","TITLE"=>"ตั้งรหัสผ่าน","CHECKED"=>0 )
        )
      ),
      array("SVID"=>"1070000000","TITLE"=>"จัดการสิทธิ์บริษัทจัดหางาน","CHILD"=>1,"CHECKED"=>0,"ARRAY"=>
        array(
          array("SVID"=>"1070001000","TITLE"=>"แก้ไขสถานะผู้ใช้งาน","CHECKED"=>0 ),
          array("SVID"=>"1070002000","TITLE"=>"ตั้งรหัสผ่าน","CHECKED"=>0 )
        )
      ),
      array("SVID"=>"1080000000","TITLE"=>"จัดการสิทธิ์บริษัทจัดหางาน (คนประจำเรือ)","CHILD"=>1,"CHECKED"=>0,"ARRAY"=>
        array(
          array("SVID"=>"1080001000","TITLE"=>"แก้ไขสถานะผู้ใช้งาน" ,"CHECKED"=>0),
          array("SVID"=>"1080002000","TITLE"=>"ตั้งรหัสผ่าน","CHECKED"=>0 )
        )
      ),
      array("SVID"=>"1100000000","TITLE"=>"ตั้งค่าการยื่นคำขอ", "CHILD"=>1,"CHECKED"=>0,
            "ARRAY"=>array(
                 array("SVID"=>"1100100000","TITLE"=>"สิทธิการพิจารณา/อนุมัติคำขอ","CHECKED"=>0 ),
                 array("SVID"=>"1100200000","TITLE"=>"จัดการเวลาทำงานของเจ้าหน้าที่","CHECKED"=>0 ),
            )
      ),
        /*
      array("SVID"=>"","TITLE"=>"จัดการศูนย์บริการข่าวสาร","MENU"=>"","SMENU"=>"","ICON"=>"","ICONCLASS"=>"fa900-icon-menu sidebar-link-icon","SELCHILD"=>"","BOX"=>3,
            "ARRAY"=>array(
                 array("SVID"=>"","TITLE"=>"จัดการประกาศข่าวสาร","GROUPTYPE"=>"","MENU"=>"news-manage","SMENU"=>"news-manage" ),
                 array("SVID"=>"","TITLE"=>"จัดการปฏิทินกิจกรรม","GROUPTYPE"=>"","MENU"=>"news-manage","SMENU"=>"calendar-eventmgt" ),
                 array("SVID"=>"","TITLE"=>"จัดการคำถามที่พบบ่อย" ),
            )
      ),
      */
      array("SVID"=>"1110000000","TITLE"=>"ข้อมูลตั้งต้น", "CHILD"=>0,"CHECKED"=>0,
            "ARRAY"=>array(
                 array("SVID"=>"1110100000","TITLE"=>"จัดการข้อมูลหยวน" ,"CHECKED"=>0),
                 array("SVID"=>"1110200000","TITLE"=>"จัดการข้อมูล Demand","CHECKED"=>0 ),
                 array("SVID"=>"1110300000","TITLE"=>"จัดการข้อมูลประเภทเรือ","CHECKED"=>0),
                 array("SVID"=>"1110400000","TITLE"=>"จัดการประเทศ","CHECKED"=>0,"SARRAY"=>
                    array( 
                        array("SVID"=>"1110401000","TITLE"=>"เพิ่มข้อมูลประเทศ","CHECKED"=>0),
                        array("SVID"=>"1110402000","TITLE"=>"แก้ไขข้อมูลประเทศ","CHECKED"=>0),
                        array("SVID"=>"1110403000","TITLE"=>"ลบข้อมูลประเทศ","CHECKED"=>0)
                    )
                 ),
                 array("SVID"=>"1110500000","TITLE"=>"จัดการรัฐ / เขตการปกครอง / เมือง","CHECKED"=>0, "SARRAY"=>
                    array( 
                        array("SVID"=>"1110501000","TITLE"=>"เพิ่มข้อมูลจังหวัด","CHECKED"=>0),
                        array("SVID"=>"1110502000","TITLE"=>"แก้ไขข้อมูลจังหวัด","CHECKED"=>0),
                        array("SVID"=>"1110503000","TITLE"=>"ลบข้อมูลจังหวัด","CHECKED"=>0)
                    )
                ),
                 array("SVID"=>"1110600000","TITLE"=>"จัดการจังหวัด","CHECKED"=>0, "SARRAY"=>
                    array( 
                        array("SVID"=>"1110601000","TITLE"=>"เพิ่มข้อมูลจังหวัด","CHECKED"=>0),
                        array("SVID"=>"1110602000","TITLE"=>"แก้ไขข้อมูลจังหวัด","CHECKED"=>0),
                        array("SVID"=>"1110603000","TITLE"=>"ลบข้อมูลจังหวัด","CHECKED"=>0)
                    )
                  ),
                 array("SVID"=>"1110700000","TITLE"=>"จัดการอำเภอ","CHECKED"=>0),
                 array("SVID"=>"1110800000","TITLE"=>"จัดการตำบล" ,"CHECKED"=>0),
                 array("SVID"=>"1110900000","TITLE"=>"จัดการสาขาการศึกษา" ,"CHECKED"=>0),
                 array("SVID"=>"1111000000","TITLE"=>"จัดการประเภทอุตสาหกรรม" ,"CHECKED"=>0),
                 array("SVID"=>"1111100000","TITLE"=>"จัดการข้อมูลตำแหน่ง","CHECKED"=>0),
                 array("SVID"=>"1111200000","TITLE"=>"จัดการข้อมูลอัตราค่าจ้าง" ,"CHECKED"=>0),
                 array("SVID"=>"1111300000","TITLE"=>"จัดการเอกสารการสมัคร (รัฐจัดส่ง)","CHECKED"=>0 ),
            )
      ),
      //array("SVID"=>"1150000000","TITLE"=>"จัดการไฟล์", "ARRAY"=>array() ),
      //array("SVID"=>"1160000000","TITLE"=>"จัดการข้อมูลการจ่ายเงิน","ARRAY"=>array()),
      //array("SVID"=>"","TITLE"=>"คู่มือการใช้งานระบบ" ),
      //array("SVID"=>"","TITLE"=>"แบบสำรวจความพึงพอใจ"),
      //array("SVID"=>"1190000000","TITLE"=>"ประวัติการเข้าใช้งานระบบ")
  );

  return $menu_tmp;
}

/////////////////////////////////////////////////////////////////////
function genPasswordByBirthdateAndIdcard
/////////////////////////////////////////////////////////////////////
(
  $birthdate, // เช่น "1989-12-31T17:00:00Z" หรือ "1987-01-01" หรือ "01/01/2530"
  $idcard,
  $use_th_timezone = true // true = แปลงเป็นเวลาไทยก่อนดึงวัน (แนะนำถ้าข้อมูลเป็น ...Z)
)
{
  $birthdate = trim((string)$birthdate);
  $idcard    = preg_replace('/\D+/', '', (string)$idcard);

  // last 6 digits
  $last6 = ($idcard !== "")
    ? ((strlen($idcard) >= 6) ? substr($idcard, -6) : str_pad($idcard, 6, "0", STR_PAD_LEFT))
    : "000000";

  $d = $m = $y = null;

  // 1) ISO DateTime: 1989-12-31T17:00:00Z (หรือมี timezone)
  if (preg_match('/^\d{4}-\d{2}-\d{2}T/', $birthdate)) {
    try {
      $dt = new \DateTime($birthdate); // เคารพ timezone ที่มากับสตริง เช่น Z
      if ($use_th_timezone) {
        $dt->setTimezone(new \DateTimeZone('Asia/Bangkok'));
      }
      $y = (int)$dt->format('Y');
      $m = (int)$dt->format('m');
      $d = (int)$dt->format('d');
    } catch (\Exception $e) {
      return "";
    }
  }
  // 2) YYYY-MM-DD
  else if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $birthdate, $mmx)) {
    $y = (int)$mmx[1]; $m = (int)$mmx[2]; $d = (int)$mmx[3];
  }
  // 3) DD/MM/YYYY หรือ DD-MM-YYYY
  else if (preg_match('/^(\d{1,2})[\/-](\d{1,2})[\/-](\d{4})$/', $birthdate, $mmx)) {
    $d = (int)$mmx[1]; $m = (int)$mmx[2]; $y = (int)$mmx[3];
  }
  // 4) YYYYMMDD
  else if (preg_match('/^(\d{4})(\d{2})(\d{2})$/', $birthdate, $mmx)) {
    $y = (int)$mmx[1]; $m = (int)$mmx[2]; $d = (int)$mmx[3];
  }
  else {
    return "";
  }

  // convert to BE
  $beYear = ($y < 2400) ? ($y + 543) : $y;

  // format DDMMYYYY(BE) + last6
  $dd   = str_pad((string)$d, 2, "0", STR_PAD_LEFT);
  $mm2  = str_pad((string)$m, 2, "0", STR_PAD_LEFT);

  return $dd.$mm2.$beYear.$last6;
}


function formatEmpDurationYMD($empyear, $empmonth, $empday)
/////////////////////////////////////////////////////////////////////
{
  // normalize เป็น int และกันค่าแปลกๆ
  $y = (int)$empyear;
  $m = (int)$empmonth;
  $d = (int)$empday;

  // กันค่าติดลบ (ถ้ามีให้เป็น 0)
  if ($y < 0) $y = 0;
  if ($m < 0) $m = 0;
  if ($d < 0) $d = 0;

  $parts = [];

  if ($y > 0) $parts[] = $y . " ปี";
  if ($m > 0) $parts[] = $m . " เดือน";
  if ($d > 0) $parts[] = $d . " วัน";

  // ถ้าทุกอย่างเป็น 0
  if (empty($parts)) {
    return "0 วัน";
  }

  return implode(" ", $parts);
}


/////////////////////////////////////////////////////////////////////
function formatTrainingDuration($tmonth, $tday, $thour)
{
    // normalize ค่า
    $month = (int)($tmonth ?? 0);
    $day   = (int)($tday ?? 0);
    $hour  = (int)($thour ?? 0);

    // กันค่าติดลบ
    if ($month < 0) $month = 0;
    if ($day < 0)   $day   = 0;
    if ($hour < 0)  $hour  = 0;

    $result = [];

    if ($month > 0) {
        $result[] = $month . " เดือน";
    }

    if ($day > 0) {
        $result[] = $day . " วัน";
    }

    if ($hour > 0) {
        $result[] = $hour . " ชั่วโมง";
    }

    // ถ้าไม่มีค่าเลย
    if (empty($result)) {
        return "-";
    }

    return implode(" ", $result);
}

/////////////////////////////////////////////////////////////////////
function getprefixbyid
/////////////////////////////////////////////////////////////////////
(
  $pfid,
  $lang = 'th'
) 
{
  // getprefixbyid(1) // นาย
  // getprefixbyid(3, 'en') // MISS
  $prefixMap = [
    1  => ['th' => 'นาย',            'en' => 'MR.'],
    2  => ['th' => 'นาง',            'en' => 'MRS.'],
    3  => ['th' => 'นางสาว',         'en' => 'MISS'],
    4  => ['th' => 'เด็กชาย',        'en' => 'MASTER'],
    5  => ['th' => 'เด็กหญิง',       'en' => 'MASTER'],
    10 => ['th' => 'ว่าที่ ร.ต.',     'en' => 'Acting Sub Lt.'],
    11 => ['th' => 'ส.ต.ต.',         'en' => 'Pol.L/C.'],
    12 => ['th' => 'ส.ต.ต. หญิง',    'en' => 'Pol.L/C.'],
    13 => ['th' => 'พ.อ.อ.',         'en' => 'FS 1'],
    18 => ['th' => 'พ.จ.อ.',         'en' => 'CPO 1'],
    20 => ['th' => 'ว่าที่ ร.ต.หญิง', 'en' => 'Acting Sub Lt.'],
    22 => ['th' => 'ว่าที่ ร.ท.',     'en' => 'Acting Lt.'],
    24 => ['th' => 'จ.ส.อ.',         'en' => 'S M 1'],
  ];
  if (!isset($prefixMap[$pfid])) {
    return '';
  }
  if (!in_array($lang, ['th', 'en'])) {
    $lang = 'th';
  }

  return $prefixMap[$pfid][$lang];
}

/////////////////////////////////////////////////////////////////////
function getexpyear
/////////////////////////////////////////////////////////////////////
(
  $arr_data
) 
{
  // 1. ชุดข้อมูลตัวเลือก (Choices)
  $choices = array(
    array("id"=>"1","expyear"=>"1-2 ปี"),
    array("id"=>"2","expyear"=>"3-5 ปี"),
    array("id"=>"3","expyear"=>"6-10 ปี"),
    array("id"=>"4","expyear"=>"11 ขึ้นไป")
  );
  
  return array_merge($arr_data,$choices);
}

/////////////////////////////////////////////////////////////////////
function getsmilitary
/////////////////////////////////////////////////////////////////////
(
  $arr_data
) 
{
  // 1. ชุดข้อมูลตัวเลือก (Choices)
  $choices = array(
    array("id"=>"1","smilitary"=>"จับได้ใบดำ (สด.43)"),
    array("id"=>"2","smilitary"=>"เรียนจบร.ด. (สด.8)"),
    array("id"=>"3","smilitary"=>"ปลดประจำการ (สด.8)"),
    array("id"=>"4","smilitary"=>"อยู่ในพื้นที่ที่ได้รับการยกเว้นตามกฎกระทรวง"),
    array("id"=>"5","smilitary"=>"ไม่ได้ตามเกณฑ์มาตรฐานการคัดเลือกทหาร (สด.8)")
  );
  
  return array_merge($arr_data,$choices);
}

/////////////////////////////////////////////////////////////////////
function getrelation
/////////////////////////////////////////////////////////////////////
(
  $arr_data
) 
{
  // 1. ชุดข้อมูลตัวเลือก (Choices)
  $choices = array(
    array("id"=>"1", "relation"=>"บิดามารดา"),
    array("id"=>"2", "relation"=>"คู่สมรส"),
    array("id"=>"3", "relation"=>"พี่ชาย/น้องชาย"),
    array("id"=>"4", "relation"=>"พี่สาว/น้องสาว"),
    array("id"=>"5", "relation"=>"ญาติ"),
    array("id"=>"6", "relation"=>"เพื่อน"),
    array("id"=>"7", "relation"=>"ลูก"),
    array("id"=>"8", "relation"=>"อื่นๆ")
  );
  
  return array_merge($arr_data,$choices);
}

/////////////////////////////////////////////////////////////////////
function getrelationen
/////////////////////////////////////////////////////////////////////
(
  $arr_data
) 
{
  // 1. ชุดข้อมูลตัวเลือก (Choices)
  $choices = array(
    array("id"=>"1", "relationen"=>"Parents"),
    array("id"=>"2", "relationen"=>"Spouse"),
    array("id"=>"3", "relationen"=>"Brother"),
    array("id"=>"4", "relationen"=>"Sister"),
    array("id"=>"5", "relationen"=>"Relatives"),
    array("id"=>"6", "relationen"=>"Friend"),
    array("id"=>"7", "relationen"=>"Child"),
    array("id"=>"8", "relationen"=>"Others")
  );
  
  return array_merge($arr_data,$choices);
}

/////////////////////////////////////////////////////////////////////
function calbmi
/////////////////////////////////////////////////////////////////////  
(
  $weight, 
  $height
) {
    // ดักจับ error กรณีค่าว่าง หรือส่วนสูงเป็น 0 เพื่อป้องกัน Error การหารด้วยศูนย์ (Division by zero)
    if (empty($weight) || empty($height) || $height <= 0) {
        return 0; 
    }

    // 1. แปลงส่วนสูงจากเซนติเมตร เป็นเมตร
    $heightInMeters = $height / 100;

    // 2. คำนวณ BMI: น้ำหนัก / (ส่วนสูงหน่วยเมตร ยกกำลังสอง)
    $bmi = $weight / ($heightInMeters * $heightInMeters);

    // 3. ปัดเศษทศนิยม 2 ตำแหน่งด้วยฟังก์ชัน round()
    return round($bmi, 2);
}

/////////////////////////////////////////////////////////////////////
function baht_text($amount)
/////////////////////////////////////////////////////////////////////  
//400.00 to  สี่ร้อยบาทถ้วน
{
    if ($amount === null || $amount === '') {
        return 'ข้อมูลนำเข้าไม่ถูกต้อง';
    }

    $amount = str_replace(',', '', trim((string)$amount));

    if (!is_numeric($amount)) {
        return 'ข้อมูลนำเข้าไม่ถูกต้อง';
    }

    if ((float)$amount < 0) {
        return 'ข้อมูลนำเข้าไม่ถูกต้อง';
    }

    $amount = number_format((float)$amount, 2, '.', '');
    list($integerPart, $decimalPart) = explode('.', $amount);

    $numberText = array('ศูนย์', 'หนึ่ง', 'สอง', 'สาม', 'สี่', 'ห้า', 'หก', 'เจ็ด', 'แปด', 'เก้า');
    $positionText = array('', 'สิบ', 'ร้อย', 'พัน', 'หมื่น', 'แสน');

    $readNumber = function ($number) use (&$readNumber, $numberText, $positionText) {
        $number = ltrim($number, '0');

        if ($number === '') {
            return '';
        }

        if (strlen($number) > 6) {
            $prefix = substr($number, 0, -6);
            $suffix = substr($number, -6);

            $text = $readNumber($prefix) . 'ล้าน';
            if ((int)$suffix > 0) {
                $text .= $readNumber($suffix);
            }

            return $text;
        }

        $text = '';
        $len = strlen($number);

        for ($i = 0; $i < $len; $i++) {
            $digit = (int)$number[$i];
            $pos = $len - $i - 1;

            if ($digit == 0) {
                continue;
            }

            if ($pos == 0 && $digit == 1 && $len > 1) {
                $text .= 'เอ็ด';
            } elseif ($pos == 1 && $digit == 2) {
                $text .= 'ยี่';
            } elseif ($pos == 1 && $digit == 1) {
                $text .= '';
            } else {
                $text .= $numberText[$digit];
            }

            $text .= $positionText[$pos];
        }

        return $text;
    };

    if ((int)$integerPart == 0) {
        $bahtText = 'ศูนย์บาท';
    } else {
        $bahtText = $readNumber($integerPart) . 'บาท';
    }

    if ($decimalPart === '00') {
        $bahtText .= 'ถ้วน';
    } else {
        $bahtText .= $readNumber($decimalPart) . 'สตางค์';
    }

    return $bahtText;
}
?>