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

   <?php  

$party = DB::table('party')->get();
$voucher_type = DB::table('voucher_type')->get();

    ?>  


    <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18">General Ledger</h4>
                                          
                                  

                                </div>
                            </div>
                        </div>



<div class="card shadow-sm">
    <div class="card-body">
                <form action="{{URL('/GeneralLedger1')}}" method="post" name="form1" id="form1"> {{csrf_field()}} 
        <div class="row g-3">
        
          <div class="col-md-6">
            <label for="voucherType" class="form-label">Voucher Type</label>
          <select name="ChartOfAccountID1" id="" class="select2 form-select" id="select2-basic">
                  <option value="">All</option>
                <?php foreach ($voucher_type as $key => $value): ?>
                  <option value="{{$value->VoucherTypeID}}">{{$value->VoucherCode}}-{{$value->VoucherTypeName}}</option>
                  
                <?php endforeach ?>
              </select>
          </div>
          <div class="clearfix"></div>
          <div class="col-md-6">
            <label for="startingDate" class="form-label">Starting Date</label>
             <input type="date" name="StartDate" class="form-control" value="{{date('Y-m-01')}}">
          </div>
          <div class="col-md-6">
            <label for="closingDate" class="form-label">Closing Date</label>
          <input type="date" name="EndDate" class="form-control" value="{{date('Y-m-d')}}">
          </div>
          <div class="col-md-6">
            <label for="fromAccount" class="form-label">From Account #</label>
                       <select name="ChartOfAccountID" id="" class="select2 form-select" id="select2-basic">
                  <option value="0">All</option>
                <?php foreach ($chartofaccount as $key => $value): ?>
                  <option value="{{$value->ChartOfAccountID}}">{{$value->ChartOfAccountID}}-{{$value->ChartOfAccountName}}</option>
                  
                <?php endforeach ?>
              </select>
          </div>
          <div class="col-md-6">
            <label for="toAccount" class="form-label">To Account #</label>
            <select name="ChartOfAccountID1" id="" class="select2 form-select" id="select2-basic">
                  <option value="0">All</option>
                <?php foreach ($chartofaccount as $key => $value): ?>
                  <option value="{{$value->ChartOfAccountID}}">{{$value->ChartOfAccountID}}-{{$value->ChartOfAccountName}}</option>
                  
                <?php endforeach ?>
              </select>
          </div>
          <div class="col-md-6">
            <label for="partyCode" class="form-label">Party Code</label>
           <select name="ChartOfAccountID1" id="" class="select2 form-select" id="select2-basic">
                  <option value="">All</option>
                <?php foreach ($party as $key => $value): ?>
                  <option value="{{$value->PartyID}}">{{$value->PartyID}}-{{$value->PartyName}}</option>
                  
                <?php endforeach ?>
              </select>
          </div>
          <div class="col-md-6">
            <label for="description" class="form-label">Description</label>
           <input type="text" name="Description" class="form-control">
          </div>
          <div class="col-md-6">
            <label for="fromAmount" class="form-label">From Amount</label>
            <input type="number" id="fromAmount" class="form-control">
          </div>
          <div class="col-md-6">
            <label for="toAmount" class="form-label">To Amount</label>
            <input type="number" id="toAmount" class="form-control">
          </div>
          <div class="col-md-6">
            <label for="entryType" class="form-label">Entry Type</label>
            <select id="entryType" class="form-select select2" name="EntryType">
              <option value="">ALL</option>
              <option value="Dr">Dr</option>
              <option value="Cr">Cr</option>
              <!-- Add more options as needed -->
            </select>
          </div>
         
          
       
       
          <div class="col-md-6">
            <label for="openingBalance" class="form-label">Opening Balance</label>
            <input type="number" id="openingBalance" class="form-control">
          </div>
        </div>
<div class="mt-4">
    <button type="button" class="btn btn-success w-lg float-right" id="online">Submit</button>
    <button type="button" class="btn btn-success w-lg float-right" id="pdf">PDF</button>
    <a href="{{URL('/')}}" class="btn btn-secondary w-lg float-right">Cancel</a>
</div>
      </form>
    </div>
</div>




 
</div>

        </div>
      </div>
    </div>
    <!-- END: Content-->

<script src="https://code.jquery.com/jquery-3.6.0.js" integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk=" crossorigin="anonymous"></script>
<script>
    $(document).ready(function () {
        // PDF button action
        $('#pdf').click(function () {
            $('#form1').attr('action', '{{URL("/GeneralLedger1PDF")}}');
            $('#form1').attr('target', '_blank');
            $('#form1').submit();
        });

        // Submit button action
        $('#online').click(function () {
            $('#form1').attr('action', '{{URL("/GeneralLedger1")}}');
            $('#form1').attr('target', '_self'); // Reset target to default (open in the same tab)
            $('#form1').submit();
        });
    });
</script>
  @endsection