
<html lang="en">
  
 <meta http-equiv="content-type" content="text/html;charset=UTF-8" /> 
<head>
    
 
    <title>Invoice</title>

     <!-- Bootstrap core CSS -->
    <link href="{{asset('assets/invoice/css/jquery-ui.min.css')}}" rel="stylesheet">
     <link href="{{asset('assets/invoice/css/style.css')}}" rel="stylesheet">

 
   <link rel="stylesheet" type="text/css" href="{{asset('assets/css/bootstrap.min.css')}}">
     <!-- Custom styles for this template -->
 
    <!-- Just for debugging purposes. Don't actually copy these 2 lines! -->
    <!--[if lt IE 9]><script src="../../assets/js/ie8-responsive-file-warning.js"></script><![endif]-->
 
    
 <!-- App favicon -->
        <link rel="shortcut icon" href="{{URL('/')}}/assets/images/favicon.ico">

        <!-- Bootstrap Css -->
         <!-- Icons Css -->
         <!-- App Css-->
 
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">  
        <!-- Responsive datatable examples -->
         <!-- Responsive datatable examples -->
        <link href="{{URL('/')}}/assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
        <!-- Sweet Alert-->
 
 
 
 
        <!-- Responsive datatable examples -->
 

 
    <style type="text/css">
      
      .form-control, .form-select
      {
        border-radius: 0 !important;
        
      }

      body {
    -moz-transform: scale(0.68, 0.68); /* Moz-browsers */
    zoom: 0.68; /* Other non-webkit browsers */
    zoom: 90%; /* Webkit browsers */
}

    </style>

    <style type="text/css">

  .form-control
  {
  border-radius: 0 !important;
  
  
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

  <style >
  
  .select2-container .select2-selection--single {
    background-color: #fff;
    border: 1px solid #ced4da;
    height: 38px
}
.select2-container .select2-selection--single:focus {
    outline: 0
}
.select2-container .select2-selection--single .select2-selection__rendered {
    line-height: 36px;
    padding-left: .75rem;
    color: #495057
}
 
 

</style>
 

    </head>

  <body  class="mt-2" >

    

    <!-- Begin page content -->
    <div class="container-fluid" class="mt-4" >


<!-- enctype="multipart/form-data" -->
<form  method="post" id="contactForm"> 

 
@csrf
 
 <div class="card shadow-sm">
     <div class="card-body">
     
 
 
 
 <input type="hidden" name="InvoiceMasterID" value="{{request()->id}}" readonly>
 
 
<div class="row">
  

<div class="col-md-4">  <label for="">Invoice Type</label>
 <select class="form-select select2 " name="InvoiceTypeID" required="" id="InvoiceTypeID">
   <?php foreach ($invoice_type as $key => $value): ?>
     <option value="{{$value->InvoiceTypeID}}" {{($value->InvoiceTypeID== $invoice_master[0]->InvoiceTypeID) ? 'selected=selected':'' }} >{{$value->InvoiceTypeCode}}-{{$value->InvoiceType}}</option>
   <?php endforeach ?>
</select> 

<div class="clearfix mt-1"></div>
 <label for="">Party</label>

<select name="PartyID" id="PartyID" class="form-select select2" required="">
 <?php foreach ($customer as $key => $value): ?>
     <option value="{{$value->PartyID}}" {{($value->PartyID== $invoice_master[0]->PartyID) ? 'selected=selected':'' }}>{{$value->CategoryCode}}-{{$value->PartyName}}</option>
   <?php endforeach ?>
</select></div>
<div class="col-md-4"></div>
<div class="col-md-4">              <div class="col-12">
             
              </div>
              <div class="col-12">
                <div class="mb-1 row">
                  <div class="col-sm-3">
                    <label class="col-form-label" for="email-id">Date</label>
                  </div>
                  <div class="col-sm-9">
   <input type="date" name="Date" value="{{$invoice_master[0]->Date}}" class="form-control">
                  </div>
                </div>
              </div>
              <div class="col-12">
                <div class="mb-1 row">
                  <div class="col-sm-3">
                    <label class="col-form-label" for="contact-info">Due Date</label>
                  </div>
                  <div class="col-sm-9">
    <input type="date" name="DueDate" value="{{$invoice_master[0]->DueDate}}" class="form-control">

                  </div>
                </div>
              </div>
              <div class="col-12">
                <div class="mb-1 row">
                  <div class="col-sm-3">
                    <label class="col-form-label" for="password">Payment Mode </label>
                  </div>
                  <div class="col-sm-9">
                    <select name="PaymentMode" id="PaymentMode" class="form-select">
                  
                  <?php foreach ($chartofaccount as $key => $value): ?>
                    
<option value="{{$value->ChartOfAccountID}}" >{{$value->ChartOfAccountName}}</option>

                  <?php endforeach ?>

           
                </select>
                  </div>
                </div>
              </div>

<div class="col-12">
                <div class="mb-1 row">
                  <div class="col-sm-3">
                    <label class="col-form-label" for="password">Salesman </label>
                  </div>
                  <div class="col-sm-9">
                    <select name="SalemanID" id="SalemanID" class="form-select">
                  <?php foreach ($saleman as $key => $value): ?>
                    
                    <option value="{{$value->SalemanID}}" {{($value->SalemanID== $invoice_master[0]->UserID) ? 'selected=selected':'' }}>{{$value->SalemanName}}</option>
                  <?php endforeach ?>
                  
                  
           
                </select>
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
            <table    >
          <thead>
            <tr class="bg-light borde-1 border-light "  style="height: 40px;" border="1">
              <th width="2%" class="p-1"><input id="check_all"  type="checkbox"/></th>
              <th width="5%" class="text-center">Item</th>
              <th width="255" class="text-left">Supplier</th>
               <th width="2%" class="text-center">I/D</th>
              <th width="4%" class="text-center">SR</th>
              
              <th width="10%" class="text-center">PAX Name</th>
               <th width="8%" class="text-center">PNR</th>
               <th width="5%" class="text-center">Fare</th>
              <th width="5%" class="text-center">Tax%</th>
               <th width="4%" class="text-center">YQ</th>
              <th width="5%" class="text-center">OTHER<br>TAX</th>
              <th width="5%" class="text-center">EMD</th>
              <th width="5%" class="text-center">Service</th>
              <th width="5%" class="text-center">%COMM</th>
              <th width="5%" class="text-center">REPORT<br>DATE</th>
              <th width="8%" class="text-center">Total</th>
            </tr>
          </thead>
          <tbody>
<?php 
$no=0 ?>
@foreach($invoice_detail as $key => $invoice_detail)
<?php 
$no = ++$key ?>
            <tr class="p-3" valign="top">
              <td class="p-1"><input class="case" type="checkbox"/></td>
              <td>

                 <select name="ItemID[]" id="ItemID_{{$no}}" class="form-select form-control-sm   changesNoo" required="">
                  <option value="">Select</option>
                  @foreach ($items as $key => $value) 
                    <option value="{{$value->ItemID}}" {{($value->ItemID== $invoice_detail->ItemID) ? 'selected=selected':'' }}>{{$value->ItemCode}}-{{$value->ItemName}}-{{$value->Percentage}}</option>
                  @endforeach
                 </select>
               </td>
              <td> <select name="SupplierID[]" id="SupplierID_{{$no}}" class="form-select changesNo select2" onchange="ajax_balance(this.value);"  styles="width=300px !important;">
                   <?php foreach ($party as $key => $value): ?>
     <option value="{{$value->PartyID}}"  {{($value->PartyID== $invoice_detail->SupplierID) ? 'selected=selected':'' }}>{{$value->CategoryCode}}-{{$value->PartyName}}</option>
   <?php endforeach ?>
                 </select>

                </td>
                <td><input type="text" name="I_D[]" id="I_D_{{$no}}" class="form-control" value="{{$invoice_detail->I_D}}"></td>
                <td><input type="text" name="SR[]" id="SR_{{$no}}" class="form-control" value="{{$invoice_detail->SR}}"></td>
                <td><input type="text" name="PaxName[]" id="PaxName_{{$no}}" class="form-control" placeholder="PaxName" value="{{$invoice_detail->PaxName}}">
                  <input type="text" name="TicketNo[]" id="TicketNo_{{$no}}" class="form-control ticket"  placeholder="Ticker#" value="{{$invoice_detail->TicketNo}}"></td>

                 <td><input type="text" name="PNR[]" id="PNR_{{$no}}" class="form-control" placeholder="PNR" value="{{$invoice_detail->PNR}}">
                 <input type="text" name="Sector[]" id="Sector_{{$no}}" class="form-control" placeholder="Sector" value="{{$invoice_detail->Sector}}"></td>
                
                <td><input type="text" name="Fare[]" id="Fare_{{$no}}" class="form-control changesNo" placeholder="Fare" value="{{$invoice_detail->Fare}}">

                  <input type="number" step="0.01" min="0" name="CancellationCharges[]" id="CancellationCharges_1" class="form-control c-charges d-none changesNo" placeholder="Cancell Charges" value="{{$invoice_detail->CancellationCharges}}">

                </td>
                 <td><input type="hidden" name="TaxPer[]" id="TaxPer_{{$no}}" class="form-control changesNo" placeholder="Tax%" value="{{$invoice_detail->TaxPercentage}}" >
                 <input type="text" name="TaxAmount[]" id="TaxAmount_{{$no}}" class="form-control changesNo" placeholder="TAX" value="{{$invoice_detail->TaxAmount}}"></td>
                
                <td><input type="text" name="YQ[]" id="YQ_{{$no}}" class="form-control changesNo" placeholder="YQ" value="{{$invoice_detail->YQ}}"></td>
                <td><input type="text" name="OtherTax[]" id="OtherTax_{{$no}}" class="form-control changesNo" placeholder="Oth.Tax" value="{{$invoice_detail->OtherTax}}"></td>
                <td><input type="text" name="EMD[]" id="EMD_{{$no}}" class="form-control changesNo" placeholder="EM" value="{{$invoice_detail->EMD}}"></td>
                <td><input type="text" name="Service[]" id="Service_{{$no}}" class="form-control changesNo" placeholder="Service" value="{{$invoice_detail->Service}}"></td>
                
                <td><input type="text" name="CommissionPercentage[]" id="CommissionPercentage_{{$no}}" class="form-control changesNo" placeholder="%Comm" value="{{$invoice_detail->CommissionPercentage}}">

                  <input type="text" name="CommissionAmount[]" id="CommissionAmount_{{$no}}" class="form-control changesNo" placeholder="Comm Amt" value="{{$invoice_detail->CommissionAmount}}"></td>

                <td><input type="date" name="ReportDate[]" id="ReportDate_{{$no}}" class="form-control changesNo" value="{{$invoice_detail->ReportDate}}" ><input type="date" name="CancellationDate[]" id="CancellationDate_{{$no}}" class="form-control changesNo d-none" value="{{$invoice_detail->CancellationDate}}">


                   <input type="number" step="0.01" min="0" name="CancellationCharges[]" id="CancellationCharges_{{$no}}" class="form-control c-charges d-none changesNo" placeholder="Cancell Charges" {{$invoice_detail->CancellationCharges}}>


                </td>


              



                <td><input type="text" name="ItemTotal[]" id="ItemTotal_{{$no}}" class="form-control totalLinePrice" placeholder="Total" value="{{$invoice_detail->ItemTotal}}"></td>

                </tr>
@endforeach

          </tbody>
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


        <div class="row">
          
          <div class="col-lg-8 col-12  "><h5>Notes: </h5>
         
          
                  <textarea class="form-control" rows='2' name="Note" id="notes" placeholder="Your Notes">{{$invoice_master[0]->Note}}</textarea> 
                  
           
         

           <div class="mt-2"><button type="submit" id="submitBtn" class="btn btn-success w-lg float-right">Save</button>
            <a href="{{URL('/Invoice')}}" class="btn btn-secondary w-lg float-right">Cancel</a>

       </div>


        </div>


          <div class="col-lg-4 col-12 ">   <form class="form-inline">
      
       
     
          <div class="form-group">
            
            <label>Total: &nbsp;</label>
            <div class="input-group">
<span class="input-group-text bg-light">AED</span>              
              <input type="number" name="Total" class="form-control" step="0.01" id="totalAftertax" placeholder="Total" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;" value="{{$invoice_master[0]->Total}}">
            </div>
          </div>
          
  
          
 
   
      </div></div> <div >


      
        </div>


         
        
          
        
   <div class='row'>
          <div class='col-xs-12 col-sm-12 col-md-12 col-lg-12 d-none' id="resultdiv">
            <div class="well text-center">
          <h2>Last Invoice No: <span id="InvoiceMasterID" class="text-danger"> </span> </h2>
        </div>
          </div>
        </div>  
  
               
      
    </div>
     </div>
 </div>
 
      
  
        
       
      </form>
 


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
 
    var i = $('table tr').length;
    $(".addmore").on('click', function() {
        html = 
        `
  <tr class="p-3" valign="top">
              <td class="p-1"><input class="case" type="checkbox"/></td>
              <td>

                 <select name="ItemID[]" id="ItemID_${i}" class="form-select form-control-sm   changesNoo" required="">
                  <option value="">Select</option>
                  @foreach ($items as $key => $value) 
                    <option value="{{$value->ItemID}}">{{$value->ItemCode}}-{{$value->ItemName}}-{{$value->Percentage}}</option>
                  @endforeach
                 </select>
               </td>
              <td> <select name="SupplierID[]" id="SupplierID_${i}" class="form-select changesNo select2" onchange="ajax_balance(this.value,${i});" styles="width=300px !important;">
                   <?php foreach ($party as $key => $value): ?>
     <option value="{{$value->PartyID}}">{{$value->CategoryCode}}-{{$value->PartyName}}</option>
   <?php endforeach ?>
                 </select>

                </td>
                <td><input type="text" name="I_D[]" id="I_D_${i}" class="form-control"></td>
                <td><input type="text" name="SR[]" id="SR_${i}" class="form-control" ></td>
                <td><input type="text" name="PaxName[]" id="PaxName_${i}" class="form-control" placeholder="PaxName">
                  <input type="text" name="TicketNo[]" id="TicketNo_${i}" class="form-control ticket"  placeholder="Ticker#"></td>

                 <td><input type="text" name="PNR[]" id="PNR_${i}" class="form-control" placeholder="PNR" >
                 <input type="text" name="Sector[]" id="Sector_${i}" class="form-control" placeholder="Sector"></td>
                
                <td><input type="number" step="0.01" min="0" name="Fare[]" id="Fare_${i}" class="form-control changesNo" placeholder="Fare">

                <input type="number" step="0.01" min="0" name="CancellationCharges[]" id="CancellationCharges_${i}" class="form-control c-charges d-none changesNo" placeholder="Cancell Charges">
                </td>
                 <td><input type="hidden" name="TaxPer[]" id="TaxPer_${i}" class="form-control " placeholder="Tax%" >
                 <input type="number" step="0.01" min="0" name="TaxAmount[]" id="TaxAmount_${i}" class="form-control changesNo" placeholder="TAX"></td>
                
                <td><input type="number" step="0.01" min="0" name="YQ[]" id="YQ_${i}" class="form-control changesNo" placeholder="YQ"></td>
                <td><input type="number" step="0.01" min="0" name="OtherTax[]" id="OtherTax_${i}" class="form-control changesNo" placeholder="Oth.Tax"></td>
                <td><input type="number" step="0.01" min="0" name="EMD[]" id="EMD_${i}" class="form-control changesNo" placeholder="EM"></td>
                <td><input type="number" step="0.01" min="0" name="Service[]" id="Service_${i}" class="form-control changesNo" placeholder="Service"></td>
                
                <td><input type="number" step="0.01" min="0" name="CommissionPercentage[]" id="CommissionPercentage_${i}" class="form-control changesNo" placeholder="%Comm">

                  <input type="number" step="0.01" min="0" name="CommissionAmount[]" id="CommissionAmount_${i}" class="form-control changesNo" placeholder="Comm Amt"></td>

                  <td><input type="date" name="ReportDate[]" id="ReportDate_${i}" class="form-control changesNo" value="{{date('Y-m-d')}}" ><input type="date" name="CancellationDate[]" id="CancellationDate_${i}" class="form-control changesNo c-charges d-none" >

                  <input type="number" step="0.01" min="0" name="CancellationCharges[]" id="CancellationCharges_${i}" class="form-control totalLinePrice c-charges d-none changesNo" placeholder="Cancell Charges">

                </td>
                <td><input type="number" step="0.01" min="0" name="ItemTotal[]" id="ItemTotal_${i}" class="form-control totalLinePrice" placeholder="Total"></td>

                </tr>


        `;
        $('table').append(html);
        $('.select2', 'table').select2();
        i++;


 

    });

 
$(document).ready(function() {

   show_cancellation();

    $('#InvoiceTypeID').on('change', function() {
       show_cancellation();
    });
});

 

function show_cancellation()
{

   if ($('#InvoiceTypeID').val() == 2) {
            $('.c-charges').removeClass('d-none');
        } else {
            $('.c-charges').addClass('d-none');
        }
}

 

 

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


 
///price change
$(document).on('change keyup blur','.changesNo',function(){

 
 

  id_arr = $(this).attr('id');
  id = id_arr.split("_");
  
  
  

  Fare = $('#Fare_' + id[1]).val() || 0;
    
  Taxamount= $('#TaxAmount_'+id[1]).val() || 0;

  CancellationCharges = $('#CancellationCharges_'+id[1]).val() || 0;

  YQ = $('#YQ_' + id[1]).val() || 0;

  OtherTax = $('#OtherTax_' + id[1]).val() || 0;

  EMD = $('#EMD_' + id[1]).val() || 0;

  Service = $('#Service_' + id[1]).val() || 0;
  
  CommissionPercentage = $('#CommissionPercentage_' + id[1]).val() || 0;
  CommissionAmount = (  parseFloat(Fare) * parseFloat(CommissionPercentage) )/ 100;
  $('#CommissionAmount_'+id[1]).val(CommissionAmount);


  

    
ItemTotal =   ( parseFloat(Fare) - parseFloat(CancellationCharges) )+ (parseFloat(Taxamount)+parseFloat(YQ)+parseFloat(OtherTax)+parseFloat(EMD)+parseFloat(Service))  || 0;

 
ItemTotal1 = ItemTotal.toFixed(2);


  $('#ItemTotal_'+id[1]).val(  ItemTotal1  ) ;

  calculateTotal();




});

//////////

$(document).on(' blur','.totalLinePrice',function(){

 calculateTotal();
 
});

 

function  calculateTotal()
{

        subTotal = 0;
        $('.totalLinePrice').each(function() {
            if ($(this).val() != '') subTotal += parseFloat($(this).val());
        });
        ($('#totalAftertax').val(subTotal));


}

////////////////////////////////////////////

 



    </script>

     <script src="https://code.jquery.com/jquery-3.6.0.js" integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk=" crossorigin="anonymous"></script>

 

<!-- ajax trigger -->
 <script>
 

 
   
   function ajax_balance(PartyID) {
      
       // alert($("#csrf").val());
 
$('#result').prepend('')
$('#result').prepend('<img id="theImg" src="{{asset('assets/images/ajax.gif')}}" />')
 
       var PartyID = PartyID;

       // alert(PartyID);
       if(PartyID!=""  ){
        /*  $("#butsave").attr("disabled", "disabled"); */
        // alert(PartyID);
          $.ajax({
              url: "{{URL('/Ajax_Balance')}}",
              type: "POST",
              data: {
            _token: "{{ csrf_token() }}",  // Wrap CSRF token in quotes
                   PartyID: PartyID,
                 
              },
              cache: false,
              success: function(data){
            

              
                    $('#result').html(data);
           
                 
                  
              }
          });
      }
      else{
          $('#result').prepend('')
      }

      
      

  }
 
</script>



<!-- ajax ticket check -->
 <script>
 

$(document).on(' blur','.ticket',function(){

  id_arr = $(this).attr('id');
  id = id_arr.split("_");

 
if($('#InvoiceTypeID').val()==2)
{
 ajax_ticket(id[1]);
}
 
});




 
function ajax_ticket(row) {
    // Get the ticket number from the input field
    var TicketNo = $('#TicketNo_' + row).val();
    
     $.ajax({
        url: "{{ URL('/Ajax_Ticket') }}",  // Wrap URL in quotes
        type: "POST",
        data: {
            _token: "{{ csrf_token() }}",  // Wrap CSRF token in quotes
            TicketNo: TicketNo,
        },
        cache: false,
        success: function(data) {
          // alert(data.ItemID);
             // Display the result in the HTML element with id "result"
            $('#ItemID_'+row).val(data.ItemID);
            $('#SupplierID_'+row).val(data.SupplierID).trigger('change');
            $('#I_O_'+row).val(data.I_O);
            $('#I_O_'+row).val(data.I_O);
            $('#SR_'+row).val(data.SR);
            $('#PaxName_'+row).val(data.PaxName);
            $('#PNR_'+row).val(data.PNR);
            $('#Sector_'+row).val(data.Sector);
            $('#Fare_'+row).val(data.Fare);
            $('#TaxPer_'+row).val(data.TaxPercentage);
            $('#TaxAmount_'+row).val(data.TaxAmount);
            $('#YQ_'+row).val(data.YQ);
            $('#OtherTax_'+row).val(data.OtherTax);
            $('#EMD_'+row).val(data.EMD);
            $('#Service_'+row).val(data.Service);
            $('#CommissionPercentage_'+row).val(data.CommissionPercentage);
            $('#CommissionAmount_'+row).val(data.CommissionAmount);
            $('#ReportDate_'+row).val(data.ReportDate);
            $('#ItemTotal_'+row).val(data.ItemTotal);
        },
        error: function(xhr, status, error) {
            console.error("AJAX request failed:", error);  // Handle any AJAX errors
        }
    });
}

 
</script>


<script>
  $(document).on('keydown', 'input, select, select2,textarea', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();  // Prevent the default action of Enter key

        let $focusable = $('input, select, textarea').filter(':visible');
        let next = $focusable.eq($focusable.index(this) + 1);

        if (next.length) {
            next.focus();
        }
    }
});



let escapeCount = 0;
let escapeTimer;

document.addEventListener('keydown', function(e) {
    // Enter to Tab functionality
    if (e.key === 'Enter') {
        e.preventDefault();  // Prevent form submission
        let form = e.target.form;
        let index = Array.prototype.indexOf.call(form, e.target);
        let nextElement = form.elements[index + 1];
        if (nextElement) {
            nextElement.focus();  // Move to next form field
        }
    }

    // Alt + N: Create a new invoice
    if (e.altKey && e.key.toLowerCase() === 'n') {
        e.preventDefault();
        createNewInvoice();  // Custom function to create a new invoice
    }

    // Alt + L: Focus and show Select2 dropdown
    if (e.altKey && e.key.toLowerCase() === 'l') {
        e.preventDefault();
        focusSelect2();  // Custom function to open Select2 dropdown
    }

    // Alt + R: Add new row
    if (e.altKey && e.key.toLowerCase() === 'r') {
        e.preventDefault();
        addNewRow();  // Custom function to add a new row
    }

    // Escape key pressed twice to go to another link
    if (e.key === 'Escape') {
        e.preventDefault();
        escapeCount++;

        // If Escape is pressed twice within 500 milliseconds
        if (escapeCount === 2) {
            window.location.href = "{{URL('/Invoice')}}";  // Redirect to another link
        }

        // Reset the count after 500 milliseconds
        clearTimeout(escapeTimer);
        escapeTimer = setTimeout(function() {
            escapeCount = 0;
        }, 500);  // 500 milliseconds window for double Escape
    }
});

// Function to create a new invoice
function createNewInvoice() {
    alert("Alt + N: Creating a new invoice!");
    // Implement logic to create a new invoice
}

// Function to focus and show Select2 dropdown
function focusSelect2() {
    $('#SupplierID_1').select2('open');  // Open and focus the Select2 element
}

// Function to add a new row
function addNewRow() {
    alert("Alt + R: Adding a new row!");
    // Implement logic to add a new row
}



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
            url: "{{URL('/InvoiceUpdate')}}",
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
$('#InvoiceMasterID').html('<a href="{{URL("/InvoiceView/")}}' +'/'+ res.InvoiceMasterID + '" target="_blank">' + res.InvoiceMasterID + '</a>');

                     notyf.success({
                        message: res.message,
                        duration: 10000
                    });

                    $('#contactForm')[0].reset();
                    $('html, body').animate({scrollTop: 0}, 800);

                    setTimeout(function() {
                        window.location.href = res.redirect_url;
                    }, 3500);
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

  </body>

   <!-- JAVASCRIPT -->
        <script src="{{URL('/')}}/assets/libs/jquery/jquery.min.js"></script>
        <script src="{{URL('/')}}/assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
 
 
        <!-- apexcharts -->
 
         <script src="{{URL('/')}}/assets/libs/select2/js/select2.min.js"></script>
 
 
 
 </html>




