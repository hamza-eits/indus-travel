@extends('template.agent_tmp')

@section('title', $pagetitle)
 

@section('content')

 
 
 
  

<div class="main-content">

 <div class="page-content">
 <div class="container-fluid">

 @if (session('error'))

 <div class="alert alert-{{ Session::get('class') }} p-3" id="success-alert">
                    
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
          <form action="{{URL('/AgentPartyLedger1PDF')}}"  target="_blank" method="post" name="form1" id="form1"> {{csrf_field()}} 

 
            
         

    
 
<style>
  .datepicker {
  z-index:1001 !important;
}
</style>
             


              <div class="col-md-4"> 
                   <label class="col-form-label" for="email-id">Start Date</label>
                 <div class="input-group" id="datepicker21">
  
  <input type="date"  name="StartDate"  class="form-control" value="{{date('Y-m-01')}}">
    </div>
              </div>

                <div class="col-md-4"> 
                   <label class="col-form-label" for="email-id">End Date</label>
               <div class="input-group" id="datepicker22">
    <input type="date"  name="EndDate"  class="form-control" value="{{date('Y-m-d')}}">

    </div>
              </div>

 
  
 
              
              
         
      </div>
      <div class="card-footer bg-light  ">
         <button type="submit" class="btn btn-success w-lg float-right" id="pdf">PDF</button>
       </div>
  </div>
   </form>
 

        </div>
      </div>
    </div>

 


 


  @endsection