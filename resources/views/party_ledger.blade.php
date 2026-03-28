@extends('tmp')

@section('title', $pagetitle)
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>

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
                                    <h4 class="mb-sm-0 font-size-18">Party Ledger</h4>
                                          
                                  

                                </div>
                            </div>
                        </div>
            
  <div class="card shadow-sm">
      <div class="card-body">
          <!-- enctype="multipart/form-data" -->
          <form  method="post" name="form1" id="form1"> 


            {{csrf_field()}} 

 
            
                <div class="col-md-4">
                <label for="basicpill-firstname-input">Party Name</label>
             <div class="mb-2">
                 <select name="PartyID" id="" class="select2 form-select"  required="" >
                <option value="">Select</option>
                <?php foreach ($party as $key => $value): ?>
                  <option value="{{$value->PartyID}}">{{$value->PartyID}}-{{$value->CategoryCode}}-{{$value->PartyName}}</option>
                  
                <?php endforeach ?>
             
              </select>
              </div>
               </div>

                <div class="col-md-4 d-none">
             <div class="mb-1">
                <label for="basicpill-firstname-input">Chart of Account</label>
                 <select name="ChartOfAccountID[]" id="" class="form-select">
                <?php foreach ($chartofaccount as $key => $value): ?>
                  <option value="{{$value->ChartOfAccountID}}">{{$value->ChartOfAccountID}}-{{$value->ChartOfAccountName}}</option>
                  
                <?php endforeach ?>
              </select>
              </div>
               </div>
            
 

            
              <div class="col-md-4">
             <div class="mb-0">
                <label for="basicpill-firstname-input">Voucher Type</label>
                 <select name="VoucherTypeID" id="" class="select2 form-select"  >
                <option value="" selected="">ALL</option>
               <?php foreach ($voucher_type as $key => $value): ?>
                  <option value="{{$value->VoucherTypeID}}">{{$value->VoucherCode}}-{{$value->VoucherTypeName}}</option>
                  
                <?php endforeach ?>
              </select>
              </div>
               </div>
            
 
 
             


          @include('components.start_end_date')

  
 
              
              
         
      </div>
      <div class="card-footer bg-light  ">
        <button type="submit" class="btn btn-success w-lg float-right" id="online">Submit</button>
        <button type="submit" class="btn btn-success w-lg float-right" id="pdf">PDF</button>
                   <a href="{{URL('/')}}" class="btn btn-secondary w-lg float-right">Cancel</a>
      </div>
  </div>
   </form>
 

        </div>
      </div>
    </div>

 



<!-- Include jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.js" 
        integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk=" 
        crossorigin="anonymous"></script>

<script>
$(document).ready(function () {
    // Prevent multiple form submissions
    let isSubmitting = false;

    $('#pdf').click(function (e) {
        e.preventDefault(); // Prevent default button behavior
        if (!isSubmitting) {
            isSubmitting = true; // Block additional submissions
            $('#form1').attr('action', '{{URL("/PartyLedger1PDF")}}');
            $('#form1').attr('target', '_blank');
            $('#form1').submit();
            setTimeout(() => { isSubmitting = false; }, 1000); // Reset flag after a delay
        }
    });

    $('#online').click(function (e) {
        e.preventDefault(); // Prevent default button behavior
        if (!isSubmitting) {
            isSubmitting = true; // Block additional submissions
            $('#form1').attr('action', '{{URL("/PartyLedger1")}}');
            $('#form1').removeAttr('target');
            $('#form1').submit();
            setTimeout(() => { isSubmitting = false; }, 1000); // Reset flag after a delay
        }
    });
});
</script>


 


  @endsection