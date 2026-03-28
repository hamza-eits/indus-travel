@extends('tmp')
@section('title', $pagetitle)
 

@section('content')

    <link type="text/css" rel="stylesheet" href="http://fonts.googleapis.com/css?family=Droid+Sans:400,700|Noto+Serif:400,700"> 
    <!-- Bootstrap core CSS -->
    <link href="{{asset('assets/invoice/css/jquery-ui.min.css')}}" rel="stylesheet">
     <link href="{{asset('assets/invoice/css/datepicker.css')}}" rel="stylesheet">
    <link href="{{asset('assets/invoice/css/font-awesome.min.css')}}" rel="stylesheet">
    <link href="{{asset('assets/invoice/css/style.css')}}" rel="stylesheet">

 <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">  

   <link rel="stylesheet" type="text/css" href="{{asset('assets/css/bootstrap.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/bootstrap-extended.min.css')}}">
    <!-- Custom styles for this template -->
    <link href="{{asset('assets/invoice/css/sticky-footer-navbar.css')}}" rel="stylesheet">

    <!-- Just for debugging purposes. Don't actually copy these 2 lines! -->
    <!--[if lt IE 9]><script src="../../assets/js/ie8-responsive-file-warning.js"></script><![endif]-->
    <script src="{{asset('assets/invoice/js/ie.js')}}"></script>

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
        <link rel="stylesheet" type="text/css" href="{{asset('assets/css/plugins/forms/pickers/form-flat-pickr.min.css')}}">

        <link href="{{asset('assets/css/icons.min.css')}}" rel="stylesheet" type="text/css" />

   <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300;0,400;0,500;0,600;1,400;1,500;1,600" rel="stylesheet">

    <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="{{asset('assets/vendors/css/vendors.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('assets/vendors/css/pickers/flatpickr/flatpickr.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('assets/vendors/css/forms/select/select2.min.css')}}">
    <!-- END: Vendor CSS-->
 
    <!-- BEGIN: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/bootstrap.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/bootstrap-extended.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/colors.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/components.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/themes/dark-layout.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/themes/bordered-layout.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/themes/semi-dark-layout.min.css')}}">

    <!-- BEGIN: Page CSS-->
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/core/menu/menu-types/vertical-menu.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/plugins/forms/pickers/form-flat-pickr.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/pages/app-invoice.min.css')}}">
    <!-- END: Page CSS-->

    <!-- BEGIN: Custom CSS-->
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/style.css')}}">
    <!-- END: Custom CSS-->

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10.16.6/dist/sweetalert2.all.min.js"></script>
  

<style type="text/css">

.form-control
{
border-radius: 0 !important;


}

.select2
{
border-radius: 0 !important;
width: 100% !important;

}


.swal2-popup {
font-size: 0.8rem;
font-weight: inherit;
color: #5E5873;
}

.select2-container--default .select2-search--dropdown {
     padding: 1px !important; 
    background-color: #556ee6 !important;
}


</style>




<div class="main-content">

 <div class="page-content">
 <div class="container-fluid">
<div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18">Journal Voucher</h4>
                                         <div class="page-title-right ">
                                       
                                       
                                    </div>  
                                           
                                      

                                    

                                </div>
                            </div>
                        </div>

          <div class="row">
  <div class="col-12">
  
 
          <!-- enctype="multipart/form-data" -->
<form method="post" id="contactForm"> 

 
      <input type="hidden" name="_token" id="csrf" value="{{Session::token()}}">

 
 <div class="card shadow-sm">
     <div class="card-body">
     


<div class="row">
 
    <!-- <img src="{{asset('assets/images/logo/ft.png')}}" alt=""> -->


 
<div class="col-6">
 

<input type="hidden" name="VoucherType" id="VoucherType" class="form-control">

<textarea name="Narration_mst" id="Narration" cols="30" rows="3" class="form-control " placeholder="Narration"></textarea>
<div class="clearfix mt-1"></div>
 
 
</div>
 
   <div class="col-6">


    <div class="row">
          
              <div class="col-12">
                <div class="mb-1 row">
                  <div class="col-sm-3">
                    <label class="col-form-label" for="password">Voucher Type</label>
                  </div>
                  <div class="col-sm-9">
                   <select class="form-select changesNooo" name="InvoiceType1" id="InvoiceType1">
   <?php foreach ($voucher_type as $key => $value): ?>
     <option value="{{$value->VoucherTypeID}}-{{$value->VoucherCode}}">{{$value->VoucherCode}}-{{$value->VoucherTypeName}}</option>
   <?php endforeach ?>
</select> 
                  </div>
                </div>
              </div>

               <div class="col-12 d-none">
                <div class="mb-1 row">
                  <div class="col-sm-3">
                    <label class="col-form-label" for="password">Chart of Account</label>
                  </div>
                  <div class="col-sm-9">
                   <select class="form-select select2 changesNooo" name="InvoiceType1" id="InvoiceType1">
   <?php foreach ($chartofaccount as $key => $value): ?>
     <option value="{{$value->ChartOfAccountID}}">{{$value->ChartOfAccountID}}-{{$value->ChartOfAccountName}}</option>
   <?php endforeach ?>
</select> 
                  </div>
                </div>
              </div>


              <div class="col-12">
                <div class="mb-1 row">
                  <div class="col-sm-3">
                    <label class="col-form-label" for="email-id">Date</label>
                  </div>
                   <div class="col-sm-9">
                     <div class="input-group" id="datepicker21">
  <input type="text" name="VHDate"  id="VHDate" autocomplete="off" class="form-control" placeholder="yyyy-mm-dd" data-date-format="yyyy-mm-dd" data-date-container="#datepicker21" data-provide="datepicker" data-date-autoclose="true" value="{{date('Y-m-d')}}">
  <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
    </div>
                  </div>
                </div>
              </div>
           
              


              
               
              
              
             
            </div>
    

 
  </div>
</div>



    <hr class="invoice-spacing">
       
    <div class='text-center'>
      
    </div>
        <div class='row'>
          <div class='col-xs-12 col-sm-12 col-md-12 col-lg-12'>
            <table   style="border-collapse: collapse;" cellspacing="0" cellpadding="0">
          <thead>
            <tr class="bg-light borde-1 border-light "  style="height: 40px;">
              <th width="2%" class="p-1"><input id="check_all"  type="checkbox" style="margin-left: 13px;"/></th>
              <th width="10%">Account</th>
              <th width="12%" class="d-none">Supplier</th>
              <th width="12%">Party/Supplier</th>
              <th width="10%">Narration</th>
              
              
              <th width="5%">Invoice</th>
              <th width="5%">Ref No</th>
              <th width="5%">Debit</th>
              <th width="5%">Credit</th>
            </tr>
          </thead>
          <tbody>
            <tr  class="bg-light border-1 border-light" >
              <td class=" bg-light border-1 border-light"><input class="case" type="checkbox" style="margin-left: 15px;" /></td>
              <td>

                 <select name="ChOfAcc[]" id="ItemID0_1" class="form-select  form-control-sm  select2 ">
                  <option value="">Select Account</option>
                  @foreach ($chartofaccount as $key => $value) 
                    <option value="{{$value->ChartOfAccountID}}">{{$value->ChartOfAccountID}}-{{$value->ChartOfAccountName}}</option>
                  @endforeach
                 </select>
               </td>
             
              <td class="d-none"> <select name="SupplierID[]" id="SupplierID_1" class="   form-select select2" onchange="ajax_balance(this.value);">
                  <option value="">Select Supplier</option>

                   @foreach ($supplier as $key => $value) 
                    <option value="{{$value->SupplierID}}">{{$value->SupplierName}}</option>
                  @endforeach
                 </select>

                </td>
                 <td> <select name="PartyID[]" id="PartyID_1" class="  select2 form-select " onchange="ajax_balance(this.value);">
                  <option value="">Select PartyID</option>

                   @foreach ($party as $key => $value) 
                    <option value="{{$value->PartyID}}">{{$value->PartyID}}-{{$value->CategoryCode}}-{{$value->PartyID}}-{{$value->PartyName}}</option>
                  @endforeach
                 </select>

                </td>

                <td>
                  <input type="text" name="Narration[]" id="RefNo_1" class="form-control      " autocomplete="off"   >
                </td>

                
             
              <td>
                <input type="number" name="Invoice[]" id="OPVAT_1" class=" form-control  " autocomplete="off" >
              </td>
              <td>
                <input type="number" name="RefNo[]" id="IPVAT_1" class=" form-control  " autocomplete="off"  >
              </td>
               
              
              
              
              <td>
                <input type="number" name="Debit[]" id="debit_1" class=" form-control changesNo totalLinePricee" autocomplete="off" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;" step="0.01"  >
              </td>
              <td>
                <input type="number" name="Credit[]" id="credit_1" class=" form-control changesNo totalLinePrice" autocomplete="off" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;" step="0.01" >
              </td>
            </tr>




 <tr  class="bg-light border-1 border-light" >
              <td class=" bg-light border-1 border-light"><input class="case" type="checkbox" style="margin-left: 15px;" /></td>
              <td>

                 <select name="ChOfAcc[]" id="ItemID0_2" class="select2 form-select form-control-sm   ">
                  <option value="">Select Account</option>
                  @foreach ($chartofaccount as $key => $value) 
                    <option value="{{$value->ChartOfAccountID}}">{{$value->ChartOfAccountID}}-{{$value->ChartOfAccountName}}</option>
                  @endforeach
                 </select>
               </td>
             
              <td class="d-none"> <select name="SupplierID[]" id="SupplierID_2" class=" select2 form-select " onchange="ajax_balance(this.value);">
                  <option value="">Select Supplier</option>

                   @foreach ($supplier as $key => $value) 
                    <option value="{{$value->SupplierID}}">{{$value->SupplierName}}</option>
                  @endforeach
                 </select>

                </td>
                 <td> <select name="PartyID[]" id="PartyID_2" class=" select2 form-select " onchange="ajax_balance(this.value);">
                  <option value="">Select PartyID</option>

                   @foreach ($party as $key => $value) 
                    <option value="{{$value->PartyID}}">{{$value->PartyID}}-{{$value->CategoryCode}}-{{$value->PartyID}}-{{$value->PartyName}}</option>
                  @endforeach
                 </select>

                </td>

                <td>
                  <input type="text" name="Narration[]" id="RefNo_2" class="form-control      " autocomplete="off"   >
                </td>

                
             
              <td>
                <input type="number" name="Invoice[]" id="OPVAT_2" class=" form-control  " autocomplete="off" >
              </td>
              <td>
                <input type="number" name="RefNo[]" id="IPVAT_2" class=" form-control  " autocomplete="off"  >
              </td>
               
              
              
              
              <td>
                <input type="number" name="Debit[]" id="debit_2" class=" form-control changesNo totalLinePricee" autocomplete="off" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;" step="0.01"  >
              </td>
              <td>
                <input type="number" name="Credit[]" id="credit_2" class=" form-control changesNo totalLinePrice" autocomplete="off" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;" step="0.01" >
              </td>
            </tr>



          </tbody>

            <tfooter>
            <tr class="bg-light border-1 border-light "  style="height: 40px;">
              <th width="2%" > </th>
              <th width="10%">  </th>
              <th width="10%">  </th>
              <th width="12%" class="d-none"> </th>
              <th width="10%"> </th>
              
              
              <th width="5%"> </th>
              <th width="5%"> </th>
              <th width="5%"><input type="text"  readonly="" class=" form-control " id="sum_dr"> </th>
              <th width="5%"><input type="text" readonly="" class=" form-control " id="sum_cr"></th>
            </tr>
          </tfooter>


        </table>
          </div>
        </div>
        <div class="row mt-1 mb-2" style="margin-left: 29px;">
          <div class='col-xs-5 col-sm-3 col-md-3 col-lg-3  ' >
            <button class="btn btn-danger delete" type="button"><i class="bx bx-trash align-middle font-medium-3 me-25"></i>Delete</button>
            <button class="btn btn-success addmore" type="button"><i class="bx bx-list-plus align-middle font-medium-3 me-25"></i> Add More</button>

          </div>

           <div class='col-xs-5 col-sm-3 col-md-3 col-lg-3  ' >
          <div id="result"></div>

          </div>
          <br>
        
        </div>


        <div >


      
        </div>


        
        
          
        
  <!--  <div class='row'>
          <div class='col-xs-12 col-sm-12 col-md-12 col-lg-12'>
            <div class="well text-center">
          <h2>Back TO Tutorial: <a href="#"> Invoice System </a> </h2>
        </div>
          </div>
        </div>   -->
  
               
      
    </div>
     </div>
 </div>
 
      
         
       
     

<div class="card-footer bg-light"> <div  ><button type="submit" id="submitBtn" class="btn btn-primary w-lg me-50 float-right">Save</button>
              <a href="{{URL('/Voucher')}}" class="btn btn-secondary w-lg float-right">Cancel</a>

       </div></div>
    <div class='d-none' id="resultdiv">
            <div class="well text-center">
          <h2>Last Voucher No: <span id="InvoiceMasterID" class="text-danger"> </span> </h2>
        </div>
        </div>
      </div>

      <!-- card end -->
  </div>
   </form>
  </div>
</div>

        </div> 
      </div>
    </div>
    <!-- END: Content-->

     <script src="{{asset('assets/invoice/js/jquery-1.11.2.min.js')}}"></script>
    <script src="{{asset('assets/invoice/js/jquery-ui.min.js')}}"></script>
    <script src="{{asset('assets/invoice/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('assets/invoice/js/bootstrap-datepicker.js')}}"></script>
    <!-- <script src="js/ajax.js"></script> -->

    <script>
      
      /**
 * Site : http:www.smarttutorials.net
 * @author muni
 */
        
//adds extra table rows
var i=$('table tr').length;
$(".addmore").on('click',function(){
  html = '<tr class="bg-light border-1 border-light ">';
  html += '<td ><input class="case" type="checkbox" style="margin-left: 15px;" /></td>';
  html += '<td><select name="ChOfAcc[]" id="ItemID0_'+i+'" class="form-select select2 changesNoo"> <option value="">Select Account</option> @foreach ($chartofaccount as $key => $value) <option value="{{$value->ChartOfAccountID}}">{{$value->ChartOfAccountID}}-{{$value->ChartOfAccountName}}</option>@endforeach</select> </td>';



  // html += '<td><select name="ItemID[]" id="ItemID_'+i+'" class="form-select changesNoo"><option value="">Select Item</option><option value="">b</option></select></td>';
  html += '<td class="d-none"><select name="SupplierID[]" id="SupplierID_'+i+'"  onchange="ajax_balance(this.value);" class="form-select select2"> <option value="">Select Supplier</option>@foreach ($supplier as $key => $value) <option value="{{$value->SupplierID}}">{{$value->SupplierName}}</option>@endforeach</select></td>';
   
  html += '<td><select name="PartyID[]" id="PartyID_'+i+'" class="form-select select2 " onchange="ajax_balance(this.value);"><option value="">Select PartyID</option>@foreach ($party as $key => $value)<option value="{{$value->PartyID}}">{{$value->PartyID}}-{{$value->CategoryCode}}-{{$value->PartyID}}-{{$value->PartyName}}</option>@endforeach</select></td>';
  html += '<td><input type="text" name="Narration[]" id="RefNo_'+i+'" class="form-control changesNo" ></td>';
 
   html += '<td><input type="text" name="Invoice[]" id="OPVAT_'+i+'" class="form-control changesNo" autocomplete="off" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;"></td>';
  html += '<td><input type="text" name="RefNo[]" id="IPVAT_'+i+'" class="form-control changesNo" autocomplete="off" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;"></td>';
  html += '<td><input type="number" name="Debit[]" id="debit_'+i+'" class=" form-control changesNo totalLinePricee" autocomplete="off" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;" step="0.01"  ></td>';
  html += '<td><input type="number" name="Credit[]" id="credit_'+i+'" class=" form-control changesNo totalLinePrice" autocomplete="off" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;" step="0.01" ></td>';
  html += '</tr>';
  $('table').append(html);

  i++;
      $('.select2','table').select2();

});

//to check all checkboxes
$(document).on('change','#check_all',function(){
  $('input[class=case]:checkbox').prop("checked", $(this).is(':checked'));
});

//deletes the selected table rows
$(".delete").on('click', function() {
  $('.case:checkbox:checked').parents("tr").remove();
  $('#check_all').prop("checked", false); 
  calculateTotal();
});


var prices = ["S10_1678|1969 Harley Davidson Ultimate Chopper|48.81","S10_1949|1952 Alpine Renault 1300|98.58"];

 

 
 


////////////////////////////////////////////

$(document).on('change keyup blur','.changesNo',function(){
  calculateTotal();
});

//total price calculation 
function calculateTotal(){

var sum_dr=0;
$.each($('.totalLinePricee'),function() {

   if ($(this).val().length == 0) {
  
   }
   else
   {
        sum_dr += parseInt($(this).val());  





     
   }
});

 //alert(sum);
  $("#sum_dr").val(sum_dr); // display in div in html


  var sum_cr=0;
$.each($('.totalLinePrice'),function() {

   if ($(this).val().length == 0) {
  
   }
   else
   {
        sum_cr += parseInt($(this).val());  
     
   }
});

 //alert(sum);
  $("#sum_cr").val(sum_cr); // display in div in html


    if (parseInt($('#sum_dr').val())!=parseInt($('#sum_cr').val()) ) {
        // alert("Debit must be equal to Credit. Please check");
        $('#sum_dr').css("border", "1px dashed red");
        $('#sum_cr').css("border", "1px dashed red");

             }
             else

             {
               $('#sum_dr').css("border", "1px dashed green");
        $('#sum_cr').css("border", "1px dashed green");
             }

  
  
}




 

 


//It restrict the non-numbers
var specialKeys = new Array();
specialKeys.push(8,46); //Backspace
function IsNumeric(e) {
    var keyCode = e.which ? e.which : e.keyCode;
    console.log( keyCode );
    var ret = ((keyCode >= 48 && keyCode <= 57) || specialKeys.indexOf(keyCode) != -1);
    return ret;
}

//datepicker
$(function () {
  $.fn.datepicker.defaults.format = "dd-mm-yyyy";
    $('#invoiceDate').datepicker({
        startDate: '-3d',
        autoclose: true,
        clearBtn: true,
        todayHighlight: true
    });
});




    </script>

     <script src="https://code.jquery.com/jquery-3.6.0.js" integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk=" crossorigin="anonymous"></script>

 <script>
   // In your Javascript (external .js resource or <script> tag)
$(document).ready(function() {
    $('.js-example-basic-single').select2();
});
 </script>

<!-- ajax trigger -->
 <script>
 

////////////////////////////////////////////
///voucher trigger

$(document).on('change','#InvoiceType1',function(){


  id_arr = $('#InvoiceType1').val();
 
  id = id_arr.split("-");

 // alert($('#VHNO').val());
  vhdate = $('#VHDate').val();
 
dm = vhdate.split("-");

// alert($('#ItemID0_'+id[1]).val());
$('#VoucherType').val( id[0]  );
$('#VoucherCode').val( id[1]+$('#Voucher').val()  );


ajax_vhno();
// val = $('#ItemID0_'+id[1]).val().split("|");



// alert($('#ItemID0_'+id[1]).val());
// $('#Taxable_'+id[1]).val( val[1]  );
// $('#ItemID_'+id[1]).val( val[0]  );
  
 

 
});


$(document).on('change','#VHDate',function(){

alert('dd');
  id_arr = $('#InvoiceType1').val();
 
  id = id_arr.split("-");

  vhdate = $('#VHDate').val();
 
dm = vhdate.split("-");
 
  ajax_vhno();

 
});
 
$(document).ready(function() {
     id_arr = $('#InvoiceType1').val();
 
  id = id_arr.split("-");

 // alert($('#VHNO').val());


// alert($('#ItemID0_'+id[1]).val());
$('#VoucherType').val( id[0]  );
$('#VoucherCode').val( id[1]+$('#Voucher').val()  );
}); 
   




   function ajax_balance(SupplierID) {
      
       // alert($("#csrf").val());
 
$('#result').prepend('')
$('#result').prepend('<img id="theImg" src="{{asset('assets/images/ajax.gif')}}" />')
 
       var SupplierID = SupplierID;

       // alert(SupplierID);
       if(SupplierID!=""  ){
        /*  $("#butsave").attr("disabled", "disabled"); */
        // alert(SupplierID);
          $.ajax({
              url: "{{URL('/Ajax_Balance')}}",
              type: "POST",
              data: {
                  _token: $("#csrf").val(),
                   PartyID: SupplierID,
                 
              },
              cache: false,
              success: function(data){
            

              
                    $('#result').html(data);
           
                 
                  
              }
          });
      }
      
      
      

  }






// ajax vhno


function ajax_vhno()
{

       
       var VHDate = dm[0]+dm[1];


 
     // alert(id[1]+id[0]);
        
        /*  $("#butsave").attr("disabled", "disabled"); */
        // alert(SupplierID);
        
          $.ajax({
              url: "{{URL('/Ajax_VHNO')}}",
              type: "POST",
              data: {
                  _token: $("#csrf").val(),
                   VocherTypeID: id[0],
                   VocherCode: id[1],
                   VHDate: VHDate,
                 
              },
              cache: false,
              success: function(data){
            

              
                    $('#vhno_div').html(data);
    
              }
          });
      
}

function ajax_vhno1()
{

       // onload php date will work not boostrap picker
       var VHDate = {{date('Ym')}};


 
     // alert(id[1]+id[0]);
        
        /*  $("#butsave").attr("disabled", "disabled"); */
        // alert(SupplierID);
        
          $.ajax({
              url: "{{URL('/Ajax_VHNO')}}",
              type: "POST",
              data: {
                  _token: $("#csrf").val(),
                   VocherTypeID: id[0],
                   VocherCode: id[1],
                   VHDate: VHDate,
                 
              },
              cache: false,
              success: function(data){
            

              
                    $('#vhno_div').html(data);
    
              }
          });
      
}

$(document).ready(function() {


  ajax_vhno1();
      

});


// end ajax vhno
 



$( "#submitBtn" ).click(function() {   


// alert($('#sum_dr').val());
// alert($('#sum_cr').val());

 if (parseInt($('#sum_dr').val())!=parseInt($('#sum_cr').val()) ) {
        // alert("Debit must be equal to Credit. Please check");
        $('#sum_dr').css("border", "1px dashed red");
        $('#sum_cr').css("border", "1px dashed red");
        // this.value == '';
        /* or with jQuery: $(this).val(''); */
        Swal.fire({
  position: 'top-right',
  // icon: 'error',
  title: 'Debit must be equal to Credit. Please check',
  showConfirmButton: false,
  timer: 2000
})


        return false;

    }
});
  
 
</script>
 

 <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>
<script>
    // Create an instance of Notyf
    let notyf = new Notyf({
        duration: 3000,
        position: {
            x: 'right',
            y: 'top',
        },
    });
</script>
<script>
    $('#contactForm').on('submit', function(e) {
        // alert('dd');
        e.preventDefault();
        const btn = $("#submitBtn");
        let formData = new FormData($("#contactForm")[0]);
        $.ajax({
            type: "POST",
            url: "{{URL('/JVSave')}}",
            dataType: 'json',
            contentType: false,
            processData: false,
            cache: false,
            data: formData,
            enctype: "multipart/form-data",
            beforeSend: function() {
                btn.prop('disabled', true);
                btn.html('Processing');
            },
            success: function(res) {
                if (res.success === true) {
                    btn.prop('disabled', false);
                    btn.html('Submit');
                    $('#resultdiv').removeClass('d-none');
$('#InvoiceMasterID').html('<a href="{{URL("/VoucherView/")}}' +'/'+ res.VoucherMstID + '" target="_blank">' + res.VoucherNo + '</a>');

                     notyf.success({
                        message: res.message,
                        duration: 10000
                    });


                    $('#contactForm')[0].reset();
                    $('.select2').val("").trigger('change');


                    $('html, body').animate({scrollTop: 0}, 800);

                    // setTimeout(function() {
                    //     window.location.href = res.redirect_url;
                    // }, 3500);
                } else {
                    btn.prop('disabled', false);
                    btn.html('Submit');
                    notyf.error({
                        message: res.message,
                        duration: 3000
                    });
 

                }
            },
            error: function(e) {
                btn.prop('disabled', false);
                btn.html('Submit');
            }
        });
    });
</script>

<script>
  
$(document).ready(function() {
    // When text is entered in Narration, update all RefNo fields (existing and dynamically added)
    $('#Narration').on('input', function() {
        const narrationText = $(this).val();
        $('[id^=RefNo_]').val(narrationText); // Sets narration text in each RefNo field
    });

    // When text is entered in any RefNo field (existing or dynamically added), concatenate and update Narration
    $(document).on('input', '[id^=RefNo_]', function() {
        let concatenatedText = '';
        $('[id^=RefNo_]').each(function() {
            concatenatedText += $(this).val() + ' '; // Concatenate with a space
        });
        $('#Narration').val(concatenatedText.trim()); // Update Narration with concatenated text
    });
});


</script>
<script src="{{asset('assets/js/scripts/forms/form-select2.min.js')}}"></script>
 


    <!-- BEGIN: Vendor JS-->
    <script src="{{asset('assets/vendors/js/vendors.min.js')}}"></script>
    <!-- BEGIN Vendor JS-->

    <!-- BEGIN: Page Vendor JS-->
    <script src="{{asset('assets/vendors/js/forms/repeater/jquery.repeater.min.js')}}"></script>
    <script src="{{asset('assets/vendors/js/forms/select/select2.full.min.js')}}"></script>
    <script src="{{asset('assets/vendors/js/pickers/flatpickr/flatpickr.min.js')}}"></script>
    <!-- END: Page Vendor JS-->

    <script src="{{asset('assets/js/scripts/forms/form-repeater.min.js')}}"></script>

    <!-- BEGIN: Theme JS-->
    <script src="{{asset('assets/js/core/app-menu.min.js')}}"></script>
    <script src="{{asset('assets/js/core/app.min.js')}}"></script>
    <script src="{{asset('assets/js/scripts/customizer.min.js')}}"></script>
    <!-- END: Theme JS-->
 
    <!-- BEGIN: Page JS-->
    <script src="{{asset('assets/js/scripts/pages/app-invoice.min.js')}}"></script>
    <!-- END: Page JS-->


  @endsection