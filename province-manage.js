$( document ).ready(function() {
//== Start AutoGen Block ===
//== End AutoGen Block ===

  var allrow = parseInt($("#allrow").val());
  var page = parseInt($("#page").val());
  var lastno = parseInt($("#item_end").val());
  var sizepage = parseInt($("#sizepage").val());
  var page_allpage =parseInt($("#page_allpage").val());
  

  if (allrow > 0) {
      // SET PAGEPREVIOUS 
      if (page <= 1) {
        $("#btn_pageprevious1").attr('disabled', true);
        $("#btn_pageprevious").attr('disabled', true);
        $("#btn_pageprevious1").addClass("disabled-btn");
        $("#btn_pageprevious").addClass("disabled-btn");

      } else{
            $("#btn_pageprevious1").removeClass("disabled-btn");
            $("#btn_pageprevious").removeClass("disabled-btn");
          $("#btn_pageprevious1").off("click").on("click", function (e) {
            e.preventDefault();              // ป้องกันการทำงานปกติ (ถ้ามี เช่น <a href>)
            $("#page").val($("#page_previous").val());
            FrmSubmit('main.php?menu='+menu+'&smenu='+smenu);
          });
          $("#btn_pageprevious").off("click").on("click", function (e) {
            e.preventDefault();              // ป้องกันการทำงานปกติ (ถ้ามี เช่น <a href>)
            $("#page").val($("#page_previous").val());
            FrmSubmit('main.php?menu='+menu+'&smenu='+smenu);
          });

      }
      // SET PAGENEXT
      if (lastno < allrow) {
          $("#btn_pagenext1").removeClass("disabled-btn");
          $("#btn_pagenext").removeClass("disabled-btn");
          $("#btn_pagenext1").off("click").on("click", function (e) {
            e.preventDefault();              // ป้องกันการทำงานปกติ (ถ้ามี เช่น <a href>)
            $("#page").val($("#page_next").val());
            FrmSubmit('main.php?menu='+menu+'&smenu='+smenu);
          });
          $("#btn_pagenext").off("click").on("click", function (e) {
            e.preventDefault();              // ป้องกันการทำงานปกติ (ถ้ามี เช่น <a href>)
            $("#page").val($("#page_next").val());
            FrmSubmit('main.php?menu='+menu+'&smenu='+smenu);
          });

      } else {
         $("#btn_pagenext1").addClass("disabled-btn");
        $("#btn_pagenext").addClass("disabled-btn");
        $("#btn_pagenext1").attr('disabled', true);
        $("#btn_pagenext").attr('disabled', true);
      }

    //select-page
    if (allrow <=sizepage ) {
        $(".select-page").prop("disabled", true);
        $(".input-page").attr('readonly', 'readonly');
    } else {

      $(".select-page").on('change', function() {
          $("#page").val(1);
          FrmSubmit('main.php?menu='+menu+'&smenu='+smenu);
      });

      $('.input-page').keypress(function(event) {
        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13') {
          event.preventDefault(); // Prevent default form submission behavior
          var page =$('.input-page').val();
          if ( parseInt(page) < 1 ) {
              page=1;
          } else if( parseInt(page) > page_allpage ){
               page=page_allpage;
          }
          $("#page").val(page);
           FrmSubmit('main.php?menu='+menu+'&smenu='+smenu);
        }

      });
    }
 
  } else {
      //disable page
    $("#btn_pageprevious1").attr('disabled', true);
    $("#btn_pageprevious").attr('disabled', true);
    $("#btn_pagenext1").attr('disabled', true);
    $("#btn_pagenext").attr('disabled', true);
    $(".select-page").prop("disabled", true);
    $(".input-page").attr('readonly', 'readonly');

  }


  // SET HEADER SORT
  $(".column-sort").each(function() { 
    var sortby    = $("#sortby").val();
    var sorttype  = $("#sorttype").val();

    // change icon
    $(".column-sort").each(function() {
      var each_column_in = $(this).attr('id').replace("columnsort_", "");
      if (each_column_in==sortby) {
        $(this).find(".table-sort-icon").each(function(index, element) {
          if (sorttype=="-") {
            element.innerHTML = "";      
          } else {
            element.innerHTML = "";
          }
        });
      } else {
        $(this).find(".table-sort-icon").each(function(index, element) {
          element.innerHTML = "";
        });
      }
    });

    $(this).off("click").on("click", function (e) {
      clickSort ($(this));
    });
  });

  // SET ACTION VIEW, EDIT
  // declare value
  var obj_id = "ipm2_ap4_id";
  var obj_icon_edit = "ipm2_icon_edit";
  var obj_icon_delete = "icon_delete";
  var ckdelete =  $("#ckdelete").val();
  var ckupdate =  $("#ckupdate").val();
  var ckadd =  $("#ckadd").val();

  // check privilege
  if (ckadd !=1 ) {
      $( "#btn_add" ).hide();
  }
 
  // set object
  var i = 1;
  while ($("#" + obj_id + i).length) {
    // set event icon edit
    if ($("#" + obj_icon_edit + i).length) {
     $("#" + obj_icon_edit + i).removeAttr("onclick");
     if (ckupdate !=1) {
        //$("#" + obj_icon_edit + i).hide();
        $("#" + obj_icon_edit + i).addClass("icondisable");
     } else {
          $("#" + obj_icon_edit + i).off("click").on("click", function (e) {
            var obj_seq = $(this).attr('id').replace(obj_icon_edit, "");
            var dataid = $("#" + obj_id + obj_seq).val();

             // set id and redirect to edit page
            $("#dataid").val(dataid);
            FrmSubmit('main.php?menu='+menu+'&smenu=province-edit');
          });
     }

    }

    // set event icon delete
    if ($("#" + obj_icon_delete + i).length) {
        $("#" + obj_icon_delete + i).removeAttr("onclick");
           if (ckdelete !=1) {
               $("#" + obj_icon_delete + i).hide();
              $("#icon_deletehide"+ i).removeClass("hide-icon");
           } else{
              $("#" + obj_icon_delete + i).off("click").on("click", function (e) {
                var obj_seq = $(this).attr('id').replace(obj_icon_delete, "");
                var dataid = $("#" + obj_id + obj_seq).val();
                
                // set id and task for submit data
                $("#dataid").val(dataid);
              });
           }
    }
    // next object
    i++;
  }


  // SET CONFIRM DELETE
  $("#btn_popconfirm").click(function(){  
    $("#task").val("delete");
    FrmSubmit('main.php?menu='+menu+'&smenu='+smenu);
  });
    //alert(document.getElementById('btn_popconfirm'));
  
});

// SET PAGE FUNCTION
function clickSearch () {
  $("#page").val("1");
  FrmSubmit('main.php?menu='+menu+'&smenu='+smenu);
}
 
// SET SORT FUNCTION
function clickSort (obj_column) {
  var column_in = obj_column.attr('id').replace("columnsort_", "");
  var sortby    = $("#sortby").val();
  var sorttype  = $("#sorttype").val();
 
  // check sortby sorttype
  if (column_in==sortby) {
    if (sorttype=="") {
      sorttype = "-";
    } else {
      sorttype = "";
    }
  } else {
    sorttype = "";
    sortby = column_in;
  }
  $("#sortby").val(sortby);
  $("#sorttype").val(sorttype);

  // submit
  FrmSubmit('main.php?menu='+menu+'&smenu='+smenu);
}
