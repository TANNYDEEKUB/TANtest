<?php
/////////////////////////////////////////////////////////////////////
// Unit Code     : UN5195
// Module Code   : MD201
// Unit Status   : Develop
// Return Type   : HTML
// Pre-Condition : 1. Authentication success
//               : 2. User must have privilege for access web page
// Post-Condition: Processing and retrieving data to display result
// Return Result : SUCCESS
// Procedure Call: getapi_func         
//               : initial-data/province-add.php
//               : initial-data/province-edit.php
// Related FR(s) : FR10084
// CRUD          :                      R
/////////////////////////////////////////////////////////////////////
?>
<?php
  use function \VP\UtilLib\{getData,printHidden,goToPage,ckprivilege,pydate2show,getGlobalvalue};
  use function \VP\DBLib\{getGolbalValue,addorupdateapi_func,getapi_func};
//== Start Receive Block ===
  //********** Page variables from initial-data/province-add.html
  $ipa2_provinceinfo_nameth = getData($_POST,"ipa2_provinceinfo_nameth", ""); // Text(provinceinfo.nameth): ชื่อจังหวัด (ไทย)
  $ipa2_provinceinfo_nameen = getData($_POST,"ipa2_provinceinfo_nameen", ""); // Text(provinceinfo.nameen): ชื่อจังหวัด (อังกฤษ)
  $ipa2_provinceinfo_rgid   = getData($_POST,"ipa2_provinceinfo_rgid", ""); // DropDown(provinceinfo.rgid): ข้อมูลภูมิภาค
  //********** Page variables from initial-data/province-edit.html
  $ipe_provinceinfo_nameth  = getData($_POST,"ipe_provinceinfo_nameth", ""); // Text(provinceinfo.nameth): ชื่อจังหวัด (ไทย)
  $ipe_provinceinfo_nameen  = getData($_POST,"ipe_provinceinfo_nameen", ""); // Text(provinceinfo.nameen): ชื่อจังหวัด (อังกฤษ)
  $ipe_provinceinfo_rgid    = getData($_POST,"ipe_provinceinfo_rgid", ""); // DropDown(provinceinfo.rgid): ข้อมูลภูมิภาค
  //********** Page variables from initial-data/province-manage.html ####### MAIN VARIABLES #######
  $ipm2_s_provinceinfo_nameth = getData($_POST,"ipm2_s_provinceinfo_nameth", ""); // Text(s.provinceinfo.nameth): ชื่อจังหวัด (ไทย)
  $ipm2_s_provinceinfo_nameen = getData($_POST,"ipm2_s_provinceinfo_nameen", ""); // Text(s.provinceinfo.nameen): ชื่อจังหวัด (อังกฤษ)
  $ipm2_s_provinceinfo_rgid = getData($_POST,"ipm2_s_provinceinfo_rgid", ""); // DropDown(s.provinceinfo.rgid): ข้อมูลภูมิภาค
  $ipm2_ap4_out             = getData($_POST,"ipm2_ap4_out", ""); // Table Array
  $ipm2_s_derived_currentpage = getData($_POST,"ipm2_s_derived_currentpage", ""); // Text
  if (!isset($ipm2_d_derived_allpage  )) {
    $ipm2_d_derived_allpage   = ""; // DisplayOnly
  }
  //**** Initial Variables and Block ****
  $printallhidden = 0;
//== End Receive Block ===

  // custom input
  $errcode      = getData($_POST,"errcode","");
  $task         = getData($_POST,"task","");
  $dataid       = getData($_POST,"dataid",""); 
  
  $sortby       = getData($_POST,"sortby","nameth");
  $sorttype       = getData($_POST,"sorttype","");

  $ipm2_s_derived_page ='';
  if (isset($_POST['ipm2_s_derived_page'])){
   $tmp =$_POST['ipm2_s_derived_page'];
   $ipm2_s_derived_page=$tmp[0];
  }

// CUSTOM INPUT HIDDEN CODING HERE
  //  previous page
  //  current page
  // input hidden

  // action task
  printHidden("task", "");
  printHidden("dataid", "");

  // paging and sort

  printHidden("page", $page);
  printHidden("sortby", $sortby);
  printHidden("sorttype", $sorttype);
  
  $ckadd=ckprivilege($arr_permiss, 1110601000);
  $ckupdate=ckprivilege($arr_permiss, 1110602000);
  $ckdelete=ckprivilege($arr_permiss, 1110603000);
  $ckview=ckprivilege($arr_permiss, 1110600000);

  if ($ckview !='1') {
    goToPage(LINK_NORIGHTS);
  }

  printHidden("ckadd", $ckadd);
  printHidden("ckdelete", $ckdelete);
  printHidden("ckupdate", $ckupdate);

// save value
  if ($task=="delete") {
    if ($ckdelete == 1) {
      //== START SAVE BLOCK ==
      $data_in = array(
        "provinceinfo.action" => "deleteProvinceInfo"
        // "provinceinfo.mar" => "1"
      );
      // assign data require
      $require = "";
      $data_in["require"] = $require;
      $result_out = addorupdateapi_func($sessionid,$csrftoken,$global_apiurl . "/admin/province/$dataid/", $smarty, $data_in, $data_out);
      //== END SAVE BLOCK ===
      if ($result_out["ERRCODE"] == "1") {
        // keep value page and send success to display bar success
        printHidden("page", 1);
        printHidden("errcode", "1");
        // change page
        goToPage("main.php?menu=".$menu."&smenu=".$smenu);
      } elseif ($result_out["ERRTYPE"] == "1") {
        $smarty->assign('errcode', $result_out["ERRCODE"]);
        $smarty->assign('errtype', $result_out["ERRTYPE"]);
        $smarty->assign('errmesg', $result_out["ERRMESG"]);
      }
    } else {
      $smarty->assign('errcode', 5000);
      $smarty->assign('errtype', 1);
      $smarty->assign('errmesg', ERR_INSUFFICIENT_PRIVILEGE);
    }
    
  }

/////// START MAIN QUERY BLOCK /////////////////
  $data = array();
  // declare ro per page
  $global_rowsperpage =($ipm2_s_derived_page!='')?$ipm2_s_derived_page:30;
  
  // declare search
  $filters = array("provinceinfo.page_size"=>$global_rowsperpage);
  if ($ipm2_s_provinceinfo_nameth != "") {
    $filters["provinceinfo.nameth"] = $ipm2_s_provinceinfo_nameth;
  }
  if ($ipm2_s_provinceinfo_nameen != "") {
    $filters["provinceinfo.nameen"] = $ipm2_s_provinceinfo_nameen;
  }
  if ($ipm2_s_provinceinfo_rgid != "" && $ipm2_s_provinceinfo_rgid != "0") {
    $filters["provinceinfo.rgid"] = $ipm2_s_provinceinfo_rgid;
  }

  if($sortby == 'regnameth') {
    $sortby = 'pv_rgid_nameth';
  }
  $order_by = $sorttype.$sortby;

  $result = getapi_func($sessionid,$csrftoken,$global_apiurl . "/admin/province/", $smarty, $filters, $page, $order_by, $data);
  // echo "<pre>".print_r($data,true)."</pre>";
  $ipm2_ap4_out = $data["results"];
  // echo "<pre>".print_r("Select region: ".$ipm2_s_regioninfo_nameth,true)."</pre>";
  foreach ($ipm2_ap4_out as $ind=>$eachdata) {
    $ipm2_ap4_out[$ind]["no"]     = ($ind+1)+($global_rowsperpage*($page-1));
    $ipm2_ap4_out[$ind]["ctgid"] = $eachdata["nameth"];
    $ipm2_ap4_out[$ind]["nameeg"] = $eachdata["nameen"];
    $ipm2_ap4_out[$ind]["regnameth"] = $eachdata["pv_rgid_rec"]["nameth"];

  }
    // echo "<pre>".print_r($ipm2_ap4_out)."</pre>";


  $allrow   = $data["count"];

  // prepare page data
  include('pagesetup.php');
  // set page data
  $ipm2_s_derived_currentpage  = $page;
  $ipm2_d_derived_allpage     = $page_allpage;

  if ($allrow <= 0) {
  $item_start = 0;
  $item_end = 0;
  }

  $arr_tmp = getGlobalValue();
  $ipm2_s_derived_page_list =$arr_tmp["arr_page"];
  $ipm2_ap4_value['page']=$global_rowsperpage;
  $smarty->assign('ipm2_s_derived_page_list',$ipm2_s_derived_page_list);

  printHidden("page_allpage", $page_allpage);
  printHidden("item_end", $item_end);
  printHidden("allrow", $allrow);
  printHidden("sizepage", $ipm2_s_derived_page_list[0]['id']);

  // prepare value numver of row
  $ipm2_ap4_item_start            = $item_start;
  $ipm2_ap4_item_end              = $item_end;
  $ipm2_ap4_item_total            = $allrow;


// CUSTOM INPUT HIDDEN AFTER SET VALUE CODING HERE
  printHidden("page_next", $page_next);
  printHidden("page_previous", $page_previous);
  // printHidden("status", $status);
////// END MAIN QUERY BLOCK /////////////////
        
////// START OTHERS QUERY BLOCK /////////////////   
  $data = array();
  $filters = array();
  $order_by = "ord";
  $result = getapi_func($sessionid,$csrftoken,$global_apiurl . "/admin/region/", $smarty, $filters, "1", $order_by, $data);
  // echo "<pre>".print_r($data,true)."</pre>";
  $ipm2_s_provinceinfo_rgid_list = array(
    array("id"=>"0","nameth"=>SELECT_ALL)
  );
  foreach ($data["results"] as $eachdata) {
    array_push($ipm2_s_provinceinfo_rgid_list,array("id"=>$eachdata["id"],"nameth"=>$eachdata["nameth"]));
  }

 

  $ipm2_ap4_value["errmsg_derived_page"] = "";



////// END OTHERS QUERY BLOCK /////////////////   

//== Start Assign Block ===
  //********** Page variables from initial-data/province-add.html
  if ($printallhidden == 1) {
    printHidden('ipa2_provinceinfo_nameth',$ipa2_provinceinfo_nameth); // Text
    printHidden('ipa2_provinceinfo_nameen',$ipa2_provinceinfo_nameen); // Text
    printHidden('ipa2_provinceinfo_rgid',$ipa2_provinceinfo_rgid); // DropDown
  }
  $smarty->assign('ipa2_provinceinfo_nameth',$ipa2_provinceinfo_nameth); // Text
  $smarty->assign('ipa2_provinceinfo_nameen',$ipa2_provinceinfo_nameen); // Text
  $smarty->assign('ipa2_provinceinfo_rgid',$ipa2_provinceinfo_rgid); // DropDown
  //********** Page variables from initial-data/province-edit.html
  if ($printallhidden == 1) {
    printHidden('ipe_provinceinfo_nameth',$ipe_provinceinfo_nameth); // Text
    printHidden('ipe_provinceinfo_nameen',$ipe_provinceinfo_nameen); // Text
    printHidden('ipe_provinceinfo_rgid',$ipe_provinceinfo_rgid); // DropDown
  }
  $smarty->assign('ipe_provinceinfo_nameth',$ipe_provinceinfo_nameth); // Text
  $smarty->assign('ipe_provinceinfo_nameen',$ipe_provinceinfo_nameen); // Text
  $smarty->assign('ipe_provinceinfo_rgid',$ipe_provinceinfo_rgid); // DropDown
  //********** Page variables from initial-data/province-manage.html ####### MAIN VARIABLES #######
  $smarty->assign('ipm2_s_provinceinfo_nameth',$ipm2_s_provinceinfo_nameth); // Text
  $smarty->assign('ipm2_s_provinceinfo_nameen',$ipm2_s_provinceinfo_nameen); // Text
  $smarty->assign('ipm2_s_provinceinfo_rgid',$ipm2_s_provinceinfo_rgid); // DropDown
  $smarty->assign('ipm2_ap4_out',$ipm2_ap4_out); // Table Array
  $smarty->assign('ipm2_s_derived_currentpage',$ipm2_s_derived_currentpage); // Text
  $smarty->assign('ipm2_d_derived_allpage',$ipm2_d_derived_allpage); // DisplayOnly 
//== End Assign Block ===

// CUSTOM ASSIGN SEND TO SMARTY PAGE CODING HERE
  // show bar success
  $smarty->assign('errcode',$errcode); 


  // set show page and number of row
  $smarty->assign('ipm2_ap4_value',$ipm2_ap4_value);
  $smarty->assign('ipm2_ap4_item_start',$ipm2_ap4_item_start);
  $smarty->assign('ipm2_ap4_item_end',$ipm2_ap4_item_end);
  $smarty->assign('ipm2_ap4_item_total',$ipm2_ap4_item_total);

  // set dropdown
  $smarty->assign('ipm2_s_provinceinfo_rgid_list',$ipm2_s_provinceinfo_rgid_list);


  $smarty->display('initial-data/province-manage.tpl');
?>
    