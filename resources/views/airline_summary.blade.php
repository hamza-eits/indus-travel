@extends('tmp')

@section('title', $pagetitle)
 

@section('content')

 
 
 
  
 @if (session('error'))

 <div class="alert alert-{{ Session::get('class') }} p-1" id="success-alert">
                    
                   {{ Session::get('error') }}  
                </div>

@endif

 @if (count($errors) > 0)
                                 
                            <div >
                <div class="alert alert-danger p-1   border-3">
                   <p class="font-weight-bold"> There were some problems with your input.</p>
                    <ul>
                        
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>

                        @endforeach
                    </ul>
                </div>
                </div>
 
            @endif
<div class="main-content">

 <div class="page-content">
 <div class="container-fluid">




    <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18">Airline Summary</h4>
                                          
                                  

                                </div>
                            </div>
                        </div>

            
  <div class="card">
      <div class="card-body">
          <!-- enctype="multipart/form-data" -->
          <form id="form1" method="post" action="">

            {{csrf_field()}} 

 
             
     
                <div class="col-md-4">
                <label for="basicpill-firstname-input">Invoice Type</label>
             <div class="mb-1">
                 <select name="InvoiceTypeID" id="" class="  form-select" id="select2-basic">
                 <?php foreach ($invoice_type as $key => $value): ?>
                  <option value="{{$value->InvoiceTypeID}}">{{$value->InvoiceType}}</option>
                <?php endforeach ?>
                  <option value="-1" selected="">SALE INVOICE & SALES REFUND</option>
             
              </select>
              </div>
               </div>


            <div class="col-md-4">
                <label for="basicpill-firstname-input">Flight Type</label>
             <div class="mb-1">
                 <select name="I_D" id="I_D" class="  form-select" id="select2-basic">
             
                  <option value="-1" selected="">INTERNATIONAL & DOMESTIC</option>
                  <option value="I" >INTERNATIONAL</option>
                  <option value="D" >DOMESTIC</option>
             
              </select>
              </div>
               </div>

          


            
              <div class="col-md-4">
             <div class="mb-0">
                <label for="basicpill-firstname-input">Supplier</label>
                 <select name="SupplierID" id="SupplierID" class="select2 form-select select2" id="select2-basic">
                <option value="-1">All</option>
               <?php foreach ($party as $key => $value): ?>
                  <option value="{{$value->PartyID}}">{{$value->PartyID}}-{{$value->CategoryCode}}-{{$value->PartyName}}</option>
                  
                <?php endforeach ?>
              </select>
              </div>
               </div>
            


                        <div class="col-md-4">
             <div class="mb-0">
                <label for="basicpill-firstname-input">PNR or Ticket No</label>
                 <input type="text" name="PNR" class="form-control">
              </div>
               </div>
            


                        <div class="col-md-4">
             <div class="mb-0">
                <label for="basicpill-firstname-input">Pax Name</label>
                 <input type="text" name="PaxName" class="form-control">
              </div>
               </div>
            
 

             
@include('components.start_end_date')             


<!--                  <div class="col-md-4"> 
                   <label class="col-form-label" >Start Date</label>
  <input type="date" name="StartDate" value="{{date('Y-m-01')}}" class="form-control">
              </div>

 
                <div class="col-md-4"> 
                   <label class="col-form-label" for="email-id">To Date</label>
  <input type="date" name="EndDate" value="{{date('Y-m-d')}}" class="form-control">
              </div>
  -->

              
              
         
      </div>
      <div class="card-footer bg-light">
        <button type="submit" class="btn btn-success w-lg float-right" id="online">Airline Summary</button>
        <button type="submit" class="btn btn-success w-lg float-right" id="pdf">PDF</button>
        
        <button type="submit" class="btn btn-success w-lg float-right" id="invoice_summary">Invoice Summary</button>
        <button type="submit" class="btn btn-success w-lg float-right" id="sale_summary">Sales Summary</button>
        <button type="submit" class="btn btn-success w-lg float-right" id="tax_summary">Sales Summary</button>
 
      </div>
  </div>
   </form>
  </div>
</div>

        </div>
      </div>
    </div>
 <script src="https://code.jquery.com/jquery-3.6.0.js" integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk=" crossorigin="anonymous"></script>
 


<script>
  $(document).ready(function(){
   

$('#online').click(function(event) {
    event.preventDefault();
    $('#form1').removeAttr('target');
    $('#form1').attr('method', 'post');
    $('#form1').attr('action', '{{URL("/AirlineSummary1")}}');
    $('#form1').submit();
});

$('#pdf').click(function(event) {
    event.preventDefault();
    $('#form1').removeAttr('target');
    $('#form1').attr('method', 'post');  // Ensure method is post
    $('#form1').attr('action', '{{URL("/AirlineSummary1PDF")}}');  // Correct action for PDF
    $('#form1').submit();
});


 

        $('#invoice_summary').click(function(event){
        event.preventDefault();
        $('#form1').removeAttr('target');
 
       $('#form1').attr('method', 'post');
       $('#form1').attr('action', '{{URL("/InvoiceSummary1PDF")}}');
       $('#form1').submit();
    });    

        $('#sale_summary').click(function(event){
        event.preventDefault();
        $('#form1').removeAttr('target');
       $('#form1').attr('action', '{{URL("/SaleSummary1PDF")}}');
       $('#form1').attr('method', 'post');
       $('#form1').attr('target', '_blank');  
        $('#form1').submit();
    });    

        $('#tax_summary').click(function(event){
        event.preventDefault();
        $('#form1').removeAttr('target');
       $('#form1').attr('action', '{{URL("/TaxSummary1PDF")}}');
       $('#form1').attr('method', 'post');
       $('#form1').attr('target', '_blank');  
        $('#form1').submit();
    });    



});
</script>





  @endsection