@extends('template.tmp')

@section('title', $pagetitle)
 

@section('content')



<div class="main-content">

 <div class="page-content">
 <div class="container-fluid">
  <!-- start page title -->
                         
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

            
            <?php 
            $DrTotal=0;
            $CrTotal=0;
             ?>
  <div class="card">
      <div class="card-body">
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td colspan="2"><div align="center" class="style1">{{session::get('CompanyName')}} </div></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center"><strong>AIRLINE SUMMARY  SALE (-) SALES RETURN </strong></div></td>
    </tr>
    <tr>
      <td width="50%">From {{dateformatman2(request()->StartDate)}} to {{dateformatman2(request()->EndDate)}}</td>
    <td width="50%"><div align="right">DATED: {{date('d/m/Y')}}</div></td>
    
    </tr>
  </table>
  <table class="table table-bordered table-sm">
    <tr class="bg-light">
      <td width="5%" bgcolor="#CCCCCC"><div align="center"><strong>S.NO</strong></div></td>
      <td width="10%" bgcolor="#CCCCCC"><div align="center"><strong>TYPE</strong></div></td>
      <td width="30%" bgcolor="#CCCCCC"><div align="center"><strong>SUPPLIER</strong></div></td>
      <td width="8%" bgcolor="#CCCCCC"><div align="center"><strong>FARE</strong></div></td>
      <td width="8%" bgcolor="#CCCCCC"><div align="right"><strong> TAX</strong></div></td>
      <td width="9%" bgcolor="#CCCCCC"><div align="right"><strong>SERVICE </strong></div></td>
        <td width="9%" bgcolor="#CCCCCC"><div align="right"><strong>TOTAL </strong></div></td>
    </tr>
@php
        $totalFare = 0;
        $totalTax = 0;
        $totalService = 0;
        $grandTotal = 0;
    @endphp

    @foreach ($supplier as $key => $value)
    @php
        $totalFare += $value->Fare;
        $totalTax += $value->Taxable;
        $totalService += $value->Service;
        $grandTotal += $value->Total;
    @endphp
    
    <tr>
      <td><div align="center">{{$key+1}}.</div></td>
      <td>{{$value->InvoiceTypeCode}}</td>
      <td>{{$value->PartyName}}</td>
      <td><div align="center">{{number_format($value->Fare,2)}}</div></td>
      <td><div align="right">{{number_format($value->Taxable,2)}}</div></td>
      <td><div align="right">{{number_format($value->Service,2)}}</div></td>
       <td><div align="right">{{number_format($value->Total,2)}}</div></td>
    </tr>
@endforeach
<tr class="bg-light">
      <td colspan="3" align="right"><strong>Totals</strong></td>
      <td><div align="center"><strong>{{ number_format($totalFare, 2) }}</strong></div></td>
      <td><div align="right"><strong>{{ number_format($totalTax, 2) }}</strong></div></td>
      <td><div align="right"><strong>{{ number_format($totalService, 2) }}</strong></div></td>
      <td><div align="right"><strong>{{ number_format($grandTotal, 2) }}</strong></div></td>
    </tr>
  </table>       
      </div>
  </div>
  
  </div>
</div>

        </div>
      </div>
    </div>
    <!-- END: Content-->
 
  @endsection