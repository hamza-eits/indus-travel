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
        <td width="10%" bgcolor="#CCCCCC"><div align="center"><strong>DATE</strong></div></td>
        <td width="10%" bgcolor="#CCCCCC"><div align="center"><strong>VHNO</strong></div></td>
        <td width="15%" bgcolor="#CCCCCC"><div align="center"><strong>NAME</strong></div></td>
        <td width="15%" bgcolor="#CCCCCC"><div align="center"><strong>SECTOR</strong></div></td>
        <td width="8%" bgcolor="#CCCCCC"><div align="center"><strong>FARE/RATE</strong></div></td>
        <td width="9%" bgcolor="#CCCCCC"><div align="center"><strong>TAX</strong></div></td>
        <td width="9%" bgcolor="#CCCCCC"><div align="center"><strong>INCOME</strong></div></td>
        <td width="9%" bgcolor="#CCCCCC"><div align="center"><strong>NET</strong></div></td>
        <td width="9%" bgcolor="#CCCCCC"><div align="center"><strong>PROFIT</strong></div></td>
    </tr>

    @php
        // Initialize totals
        $totalFare = 0;
        $totalTax = 0;
        $totalIncome = 0;
        $totalNet = 0;
        $totalProfit = 0;
    @endphp

    @foreach ($invoice_detail as $key => $value)
    @php
        // Sum up the values
        $totalFare += $value->Fare;
        $totalTax += $value->TaxAmount;
        $totalIncome += $value->Service;  // Assuming Income is the Service column
        $totalNet += $value->Total;
        $totalProfit += $value->Service;  // Assuming Profit is the Service column
    @endphp
    <tr>
        <td><div align="center">{{ dateformatman($value->Date) }}</div></td>
        <td><div align="center">{{ $value->InvoiceTypeCode }}-{{ $value->InvoiceMasterID }}</div></td>
        <td>{{ $value->PaxName }}</td>
        <td>{{ $value->Sector }}</td>
        <td><div align="center">{{ number_format($value->Fare, 2) }}</div></td>
        <td><div align="right">{{ number_format($value->TaxAmount, 2) }}</div></td>
        <td><div align="right">{{ number_format($value->Service, 2) }}</div></td>
        <td><div align="right">{{ number_format($value->Total, 2) }}</div></td>
        <td><div align="right">{{ number_format($value->Service, 2) }}</div></td>
    </tr>
    @endforeach

    <tr class="bg-light">
        <td colspan="4" align="right"><strong>Totals</strong></td>
        <td><div align="center"><strong>{{ number_format($totalFare, 2) }}</strong></div></td>
        <td><div align="right"><strong>{{ number_format($totalTax, 2) }}</strong></div></td>
        <td><div align="right"><strong>{{ number_format($totalIncome, 2) }}</strong></div></td>
        <td><div align="right"><strong>{{ number_format($totalNet, 2) }}</strong></div></td>
        <td><div align="right"><strong>{{ number_format($totalProfit, 2) }}</strong></div></td>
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