<div class="dashboard-main-content">
          <div class="container-default w-container" data-w-id="b404e514-c63f-2686-b394-184ea35acfac">
            <div class="navigation" data-w-id="228737f6-85fb-077b-b78f-14cb1e5fee4b" style="opacity:0">
              <div class="flex align-center children-wrap" id="w-node-_228737f6-85fb-077b-b78f-14cb1e5fee4d-98c7c348">
                <div class="dashly-custom-icon"></div>
                <div class="line-rounded-icon breadcrumb-divider"></div>
                <div class="text-200 medium">ข้อมูลตั้งต้น</div>
                <div class="line-rounded-icon breadcrumb-divider"></div>
                <div class="text-200 bold color-set-503">จัดการจังหวัด</div>
              </div>
            </div>
            {if $errcode =="1"}<div class="banner-wrapper success vpmainbarsuccess" data-w-id="5feefeee-f551-ad39-352e-6613faf97534" id="main_barsuccess">
              <div>
                <div class="alert-banner-padding" id="bar_success"><img alt="" class="mg-right-8px mg-bottom-auto" loading="eager" src="./htmlplugins/generic/images/success-message-alert-banner-icon-dashboardly-webflow-template.svg">
                  <div class="text-300 medium color-neutral-100" id="bar_messagesuccess">การบันทึกข้อมูลสำเร็จ</div>
                  <div class="line-square-icon alert-banner-close-icon white" data-w-id="5feefeee-f551-ad39-352e-6613faf9753a" id="icon_closesuccess"></div>
                </div>
              </div>
            </div>{/if}
            {if $errcode !="1" && $errtype=="1" && $errmesg !=""}<div class="banner-wrapper error vpmainbarerror" id="main_barerror">
              <div>
                <div class="alert-banner-padding"><img alt="" class="mg-right-8px mg-bottom-auto" loading="eager" src="./htmlplugins/generic/images/caution-message-alert-banner-icon-dashboardly-webflow-template.svg">
                  <div class="text-300 medium color-neutral-100" id="bar_messageerror">{$errmesg}</div>
                  <div class="line-square-icon alert-banner-close-icon white" data-w-id="51ffbeb0-840a-9cf4-e9e6-c87c6c48dd01" id="icon_closebar"></div>
                </div>
              </div>
            </div>{/if}
            <div class="flex-heading" data-w-id="ecfbf823-176a-7bf8-f33e-a3f4068565e8">
              <div class="module-icon">
                <div class="fasolid-heading-icon"></div>
              </div>
              <div data-w-id="ecfbf823-176a-7bf8-f33e-a3f4068565ec">
                <div class="heading-h4-size mg-bottom-4px">จัดการจังหวัด</div>
                <div class="divider menu-line"></div>
              </div>
            </div>
            <div class="module-search" data-w-id="0bb03ff9-768f-ec6f-ef06-fda1702f155e" style="opacity:0">
              <div class="form w-form">
                <h5 class="heading-5">ค้นหาข้อมูลจังหวัด</h5>
                <div class="divider top-8px---bottom-18px"></div>
                <div data-name="Email Form" data-wf-element-id="0bb03ff9-768f-ec6f-ef06-fda1702f1560" data-wf-page-id="69ce001065245f1098c7c348" id="email-form" method="get" name="email-form">
                  <div class="w-layout-grid grid-3-columns">
                    <div><label class="text-200 mg-bottom-10px" for="s.provinceinfo.nameth">ชื่อจังหวัด (ไทย)</label><input class="input w-input" data-name="ProvinceName" id="ipm2_s_provinceinfo_nameth" name="ipm2_s_provinceinfo_nameth" type="text" value="{$ipm2_s_provinceinfo_nameth}" wfid="s.provinceinfo.nameth"></div>
                    <div><label class="text-200 mg-bottom-10px" for="s.provinceinfo.nameen">ชื่อจังหวัด (Eng)</label><input class="input w-input" data-name="ProvinceName" id="ipm2_s_provinceinfo_nameen" name="ipm2_s_provinceinfo_nameen" type="text" value="{$ipm2_s_provinceinfo_nameen}" wfid="s.provinceinfo.nameen"></div>
                    <div><label class="text-200 mg-bottom-10px" for="s.provinceinfo.rgid">ภูมิภาค</label>
              <select class="select-field w-select" data-name="field" id="ipm2_s_provinceinfo_rgid" name="ipm2_s_provinceinfo_rgid" wfid="s.provinceinfo.rgid">
                {foreach from=$ipm2_s_provinceinfo_rgid_list item=ipm2_value name=ipm2_loopdata}
                    <option {if $ipm2_s_provinceinfo_rgid==$ipm2_value.id}selected{/if} value="{$ipm2_value.id}">{$ipm2_value.nameth}</option>
                {/foreach}
              </select>{if $errmsg_provinceinfo_rgid != ""}<div class="text-block-error" id="errmsg_provinceinfo_rgid">{$errmsg_provinceinfo_rgid}</div>{/if}
      </div>
                  </div>
                  <div class="flex-search-button" id="w-node-c0aacdc9-8d7a-5d85-6049-342112dba8d7-98c7c348"><input class="search-button w-node-_0bb03ff9-768f-ec6f-ef06-fda1702f1576-98c7c348 w-button" data-wait="Please wait..." id="btn_search" onclick=" clickSearch(); " type="button" value="ค้นหา"></div>
                </div>
                <div class="success-message w-form-done">
                  <div class="line-rounded-icon success-message-check"></div>
                  <div class="display-3 mg-bottom-8px">Thank you</div>
                  <div>Thanks for reaching out. We will get back to you soon.</div>
                </div>
                <div class="error-message w-form-fail">
                  <div>Oops! Something went wrong while submitting the form.</div>
                </div>
              </div>
            </div>
            <div class="divider top-8px---bottom-18px"></div>
            <div class="flex-add-button" data-w-id="08137fc9-a6bb-684a-d5b6-1deb2df67f82" id="w-node-_08137fc9-a6bb-684a-d5b6-1deb2df67f82-98c7c348" style="opacity:0">
              <div id="w-node-_08137fc9-a6bb-684a-d5b6-1deb2df67f87-98c7c348">
                <a class="btn-primary w-node-_08137fc9-a6bb-684a-d5b6-1deb2df67f88-98c7c348 w-button" href="javascript: void(0);" id="btn_add" onclick="FrmSubmit('main.php?menu=initial-data&smenu=province-add');"><span class="line-rounded-icon link-icon-left"></span>เพิ่มข้อมูลจังหวัด</a>
              </div>
            </div>
            <div class="table" id="ipm2_ap4_out" name="ipm2_ap4_out" tbname="all-province" wfid="">
              <div class="module border-radius-30px overflow-hidden" data-w-id="5e89fbf6-092a-3f8e-5e3b-0e02ac8bec12" style="opacity:0">
                <div class="contacts-table-top-section" vptablearea="vphtmltitle">
                  <div class="text-300 bold color-neutral-800">รายชื่อจังหวัด (Province)</div>
                  <div class="flex-page">
                    <div class="flex mg-right-12px" id="ipm2_ap4_d_derived_page" wfid="d.derived.page">
                      <div class="text-break-no-wrap">
                        <div class="text-200 medium color-accent-1">{$ipm2_ap4_item_start|number_format} - {$ipm2_ap4_item_end|number_format}  </div>
                      </div>
                      <div class="text-200">of {$ipm2_ap4_item_total|number_format}</div>
                    </div>
                    <div class="block-page">
                      <div class="form w-form">
                        <div data-name="Email Form" data-wf-element-id="40749a8a-79d0-28f6-00f6-64398df8271d" data-wf-page-id="69ce001065245f1098c7c348" id="email-form" method="get" name="email-form">
                          <div id="w-node-_40749a8a-79d0-28f6-00f6-64398df8271f-30199004">
              <select class="select-page w-select" data-name="field" id="ipm2_s_derived_page{$smarty.foreach.ipm2_ap4_loopdata.iteration}" name="ipm2_s_derived_page[]" wfid="s.derived.page">
                {foreach from=$ipm2_s_derived_page_list item=ipm2_value name=ipm2_loopdata}
                    <option {if $ipm2_ap4_value.page==$ipm2_value.id}selected{/if} value="{$ipm2_value.id}">{$ipm2_value.name}</option>
                {/foreach}
              </select>{if $ipm2_ap4_value.errmsg_derived_page != ""}<div class="text-block-error" id="errmsg_ipm2_s_derived_page{$smarty.foreach.ipm2_ap4_loopdata.iteration}">{$ipm2_ap4_value.errmsg_derived_page}</div>{/if}
      </div>
                        </div>
                        <div class="success-message w-form-done">
                          <div class="line-rounded-icon success-message-check"></div>
                          <div class="display-3 mg-bottom-8px">Thank you</div>
                          <div>Thanks for reaching out. We will get back to you soon.</div>
                        </div>
                        <div class="error-message w-form-fail">
                          <div>Oops! Something went wrong while submitting the form.</div>
                        </div>
                      </div>
                    </div>
                    <div class="flex">
                      <a class="btn-circle-secondary table-button mg-right-6px disabled-btn w-inline-block" href="javascript: void(0);" id="btn_pageprevious1">
                        <div class="line-rounded-icon"></div>
                      </a>
                      <a class="btn-circle-secondary table-button disabled-btn w-inline-block" href="javascript: void(0);" id="btn_pagenext1">
                        <div class="line-rounded-icon"></div>
                      </a>
                    </div>
                  </div>
                </div>
                <div class="province-table header" vptablearea="vphtmlhead">
                  <div class="flex align-center cursor-pointer" id="w-node-_5e89fbf6-092a-3f8e-5e3b-0e02ac8bec29-98c7c348">
                    <div class="column-name-text">ลำดับ</div>
                  </div>
                  <div class="flex align-center cursor-pointer column-sort w-node-_973f3ace-6a9d-a3b5-8060-cd324046f639-98c7c348" id="columnsort_nameth">
                    <div class="column-name-text">ชื่อจังหวัด (ไทย)</div>
                    <div class="fa900-icon-sort table-sort-icon"></div>
                  </div>
                  <div class="flex align-center cursor-pointer column-sort w-node-_0d51ba06-40eb-9691-474f-0313ea422b23-98c7c348" id="columnsort_nameen">
                    <div class="column-name-text">ชื่อจังหวัด (Eng)</div>
                    <div class="fa900-icon-sort table-sort-icon"></div>
                  </div>
                  <div class="flex align-center cursor-pointer column-sort w-node-ada5955e-78ac-15c1-473b-ff635025789e-98c7c348" id="columnsort_regnameth">
                    <div class="column-name-text">ภูมิภาค</div>
                    <div class="fa900-icon-sort table-sort-icon"></div>
                  </div>
                  <div class="flex align-center cursor-pointer" id="w-node-_171e4ee2-ef85-b26d-5e59-cdb0c6b24642-98c7c348">
                    <div class="column-name-text">ดำเนินการ</div>
                  </div>
                </div>
                {foreach from=$ipm2_ap4_out item=ipm2_ap4_value name=ipm2_ap4_loopdata}
          <input type="hidden" id="ipm2_ap4_id{$smarty.foreach.ipm2_ap4_loopdata.iteration}" value="{$ipm2_ap4_value.id}" />
<div class="province-table-row" vptablearea="vphtmlcontent">
                  <div class="table-item" id="w-node-_5e89fbf6-092a-3f8e-5e3b-0e02ac8bec5d-98c7c348">
                    <div class="table-item-mobile-caption">
                      <div class="text-100 medium text-uppercase">ลำดับ</div>
                    </div>
                    <div class="div-block mg-table-8px" id="w-node-_7edf91a5-f2f4-358a-4c48-0a8675a43fc8-98c7c348">
                      <div class="text-200 w-node-_5e89fbf6-092a-3f8e-5e3b-0e02ac8bec61-98c7c348" id="ipm2_ap4_d_derived_no{$smarty.foreach.ipm2_ap4_loopdata.iteration}" name="ipm2_ap4_d_derived_no[]" wfid="d.derived.no">{if $ipm2_ap4_value.no==""}-{else}{$ipm2_ap4_value.no}{/if}</div>
                    </div>
                  </div>
                  <div class="table-item" id="w-node-d20b6587-06c5-a1d6-8e20-80cc91269b08-98c7c348">
                    <div class="table-item-mobile-caption" id="w-node-d20b6587-06c5-a1d6-8e20-80cc91269b09-98c7c348">
                      <div class="text-100 medium text-uppercase">ชื่อจังหวัด (ไทย)</div>
                    </div>
                    <div class="div-block mg-table-8px" id="w-node-_386e352c-41cd-ce4c-ed1e-bef08d2dae2e-98c7c348">
                      <div class="text-200 w-node-d20b6587-06c5-a1d6-8e20-80cc91269b0c-98c7c348" id="ipm2_ap4_d_provinceinfo_nameth{$smarty.foreach.ipm2_ap4_loopdata.iteration}" name="ipm2_ap4_d_provinceinfo_nameth[]" wfid="d.provinceinfo.nameth">{if $ipm2_ap4_value.nameth==""}-{else}{$ipm2_ap4_value.nameth}{/if}</div>
                    </div>
                  </div>
                  <div class="table-item" id="w-node-_5e89fbf6-092a-3f8e-5e3b-0e02ac8bec63-98c7c348">
                    <div class="table-item-mobile-caption">
                      <div class="text-100 medium text-uppercase">ชื่อจังหวัด (Eng)</div>
                    </div>
                    <div class="div-block mg-table-8px" id="w-node-_86c7b5dd-2bc5-df73-b3c8-f173adf47c34-98c7c348">
                      <div class="text-200 w-node-_5e89fbf6-092a-3f8e-5e3b-0e02ac8bec67-98c7c348" id="ipm2_ap4_d_provinceinfo_nameen{$smarty.foreach.ipm2_ap4_loopdata.iteration}" name="ipm2_ap4_d_provinceinfo_nameen[]" wfid="d.provinceinfo.nameen">{if $ipm2_ap4_value.nameen==""}-{else}{$ipm2_ap4_value.nameen}{/if}</div>
                    </div>
                  </div>
                  <div class="table-item" id="w-node-db922df1-2cec-d8a5-4320-7f8ed2542a2d-98c7c348">
                    <div class="table-item-mobile-caption">
                      <div class="text-100 medium text-uppercase">ภูมิภาค</div>
                    </div>
                    <div class="div-block mg-table-8px" id="w-node-_5073c592-e885-0beb-aefe-c2773962ae71-98c7c348">
                      <div class="text-200 w-node-db922df1-2cec-d8a5-4320-7f8ed2542a31-98c7c348" id="ipm2_ap4_d_derived_regnameth{$smarty.foreach.ipm2_ap4_loopdata.iteration}" name="ipm2_ap4_d_derived_regnameth[]" wfid="d.derived.regnameth">{if $ipm2_ap4_value.regnameth==""}-{else}{$ipm2_ap4_value.regnameth}{/if}</div>
                    </div>
                  </div>
                  <div class="table-item last" id="w-node-_5e89fbf6-092a-3f8e-5e3b-0e02ac8bec6f-98c7c348">
                    <div class="table-item-mobile-caption">
                      <div class="text-100 medium text-uppercase">ดำเนินการ</div>
                    </div>
                    <div class="flex align-center" id="w-node-_5e89fbf6-092a-3f8e-5e3b-0e02ac8bec73-98c7c348">
                      <a class="dashly-custom-icon hover-icon w-node-_68fa9560-0829-cf85-53c5-f3196ed336de-98c7c348" href="javascript: void(0);" id="ipm2_icon_edit{$smarty.foreach.ipm2_ap4_loopdata.iteration}" onclick="FrmSubmit('main.php?menu=initial-data&smenu=province-edit');" wfid="icon_edit"></a>
                      <div class="display-inline-block" data-w-id="b4d11915-33c2-35a1-bb9f-e414c9365835">
                        <div class="dashly-custom-icon delete-icon" id="icon_delete{$smarty.foreach.ipm2_ap4_loopdata.iteration}" name="icon_delete[]"></div>
                        
                      </div>
                      <div class="dashly-custom-icon icondisable hide-icon" id="icon_deletehide{$smarty.foreach.ipm2_ap4_loopdata.iteration}" name="icon_deletehide[]"></div>
                    </div>
                  </div>
                </div>
{foreachelse}
<div class="divnodata">{$smarty.const.NO_DATA}</div>
{/foreach}

<div class="popup-wrapper" style="opacity:0">
                          <div class="popup simple-popup">
                            <div class="display-4">ยืนยันการลบข้อมูล ?</div>
                            <div class="mg-bottom-24px">กรุณากดปุ่ม "ตกลง" เพื่อยืนยันการลบรายการ</div>
                            <div class="grid-2-columns gap-18px _2-columns-mbl">
                              <a class="btn-primary small w-node-d89c1bea-19f7-ac8f-b063-9586fdc40739-98c7c348 w-button" data-w-id="d89c1bea-19f7-ac8f-b063-9586fdc40739" href="javascript: void(0);" id="btn_popconfirm">ตกลง</a>
                              <a class="btn-secondary small w-node-d89c1bea-19f7-ac8f-b063-9586fdc4073b-98c7c348 w-button" data-w-id="d89c1bea-19f7-ac8f-b063-9586fdc4073b" href="javascript: void(0);" id="btn_popcancel">ยกเลิก</a>
                            </div>
                            <div class="close-button-popup-module" data-w-id="d89c1bea-19f7-ac8f-b063-9586fdc4073d" id="icon_cross"></div>
                          </div>
                        </div>
              </div>
            </div>
            <div class="footer-page-web" data-w-id="553d67d0-8015-da65-98e5-a725078773c3">
              <div class="hidden-on-mbp">
                <div class="grid-footer">
                  <div class="flex justify-start" id="w-node-_553d67d0-8015-da65-98e5-a725078773cc-078773c3">
                    <a class="btn-circle-secondary table-button mg-right-6px disabled-btn w-inline-block" href="javascript: void(0);" id="btn_pageprevious">
                      <div class="line-rounded-icon"></div>
                    </a>
                    <a class="btn-circle-secondary table-button disabled-btn w-inline-block" href="javascript: void(0);" id="btn_pagenext">
                      <div class="line-rounded-icon"></div>
                    </a>
                  </div>
                  <div class="div-block justify-end" id="w-node-_553d67d0-8015-da65-98e5-a725078773d3-078773c3">
                    <div class="form w-form">
                      <div data-name="Email Form" data-wf-element-id="553d67d0-8015-da65-98e5-a725078773d5" data-wf-page-id="69ce001065245f1098c7c348" id="email-form" method="get" name="email-form">
                        <div class="flex align-center text-center">
                          <div class="text-200" id="w-node-_553d67d0-8015-da65-98e5-a725078773d7-078773c3">หน้า</div><input class="input-page ip-numberonly w-input" data-name="Name 2" id="ipm2_s_derived_currentpage" name="ipm2_s_derived_currentpage" type="text" value="{$ipm2_s_derived_currentpage}" wfid="s.derived.currentpage">
                          <div class="text-200">จำนวน</div>
                          <div class="text-200 w-node-_553d67d0-8015-da65-98e5-a725078773da-078773c3" id="ipm2_d_derived_allpage" name="ipm2_d_derived_allpage" wfid="d.derived.allpage">{if $ipm2_d_derived_allpage==""}-{else}{$ipm2_d_derived_allpage}{/if}</div>
                          <div class="text-200">รายการ</div>
                        </div>
                      </div>
                      <div class="success-message w-form-done"></div>
                      <div class="error-message w-form-fail"></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="w-layout-hflex grid-remark-icon mg-top-24px" data-w-id="acefe6a0-fdda-4bd0-ca2c-018f37709599" style="opacity:0">
              <div class="flex align-center mg-right-16px">
                <div class="text-200 bold">หมายเหตุ :</div>
              </div>
              <div class="flex align-center mg-right-16px">
                <div class="dashly-custom-icon"></div>
                <div class="text-200">: แก้ไขข้อมูล</div>
              </div>
              <div class="flex align-center">
                <div class="dashly-custom-icon"></div>
                <div class="text-200">: ลบข้อมูล</div>
              </div>
            </div>
            <div class="remark">
              <div class="text-200 color-red-300">โปรดทราบ: รายการที่ถูกนำไปใช้งานในระบบแล้ว จะไม่สามารถทำการลบได้</div>
            </div>
          </div>
        </div>
  <!-- start box add by script -->
{if $menu != "" && $smenu != ""}
    <script>
      var menu = '{$menu}';
      var smenu = '{$smenu}';
    </script>
{/if}
{if $globamenu !="" }
    <script src="./htmlplugins/js-page/{$globamenu}.js?v={$jsversion}" type="text/javascript"></script>
{else if $menu != "" && $smenu != ""}
    <script src="./htmlplugins/js-page/{$menu}/{$smenu}.js?v={$jsversion}" type="text/javascript"></script>
{/if}

    