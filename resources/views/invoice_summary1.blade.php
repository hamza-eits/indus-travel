@extends('template.tmp')

@section('title', $pagetitle)
 

@section('content')


<style>
      @page {
                margin-top: 0.5cm;
                margin-bottom: 0.5cm;
                margin-left: 0.2cm;
                margin-right: 0.2cm;
            }
</style>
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
  <table style="width: 100%;">
    <tr>
      <td colspan="2"><div align="center" class="style1">{{session::get('CompanyName')}} </div></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center"><strong> INVOICE SUMMARY (TRANSACTIONS)</strong></div></td>
    </tr>
    <tr>
      <td width="50%">From {{dateformatman2(request()->StartDate)}} to {{dateformatman2(request()->EndDate)}}</td>
    <td width="50%"><div align="right">DATED: {{date('d/m/Y')}}</div></td>
    
    </tr>
  </table>
   
  
  <table class="table  table-sm table-bordered">
   
  <thead style="display: table-header-group;">
   <tr class="bg-light">
     <th width="5%"><div align="center"><strong>DATE</strong></div></th>
     <th width="1%"><div align="center"><strong>V.NO</strong></div></th>
     <th width="5%"><div align="center"><strong>REF</strong></div></th>
     <th width="15%"><div align="center"><strong>DESCRIPTION</strong></div></th>
     <th width="9%"><div align="right"><strong>GROSS</strong></div></th>
     <th width="9%"><div align="right"><strong>TAXES</strong></div></th>
     <th width="9%"><div align="right"><strong>COMM</strong></div></th>
     <th width="9%"><div align="right"><strong>PAYABLE</strong></div></th>
     <th width="9%"><div align="right"><strong>OTHER</strong></div></th>
     <th width="9%"><div align="right"><strong>SERVICE</strong></div></th>
     <th width="9%"><div align="right"><strong>PROFIT</strong></div></th>
     <th width="9%"><div align="right"><strong>NET</strong></div></th>
   </tr>
</thead>
<tbody>
@php
    // Initialize totals for each column
    $totalGross = 0;
    $totalTax = 0;
    $totalComm = 0;
    $totalPayable = 0;
    $totalOther = 0;
    $totalService = 0;
    $totalProfit = 0;
    $totalNet = 0;
@endphp

@foreach ($invoice_summary as $key => $value)
    @php
        // Accumulate totals
        $totalGross += $value->Total;
        $totalTax += $value->TaxAmount;
        $totalComm += $value->CommissionAmount;
        $totalPayable += $value->Total;
        $totalOther += $value->OtherTax;
        $totalService += $value->Service;
        $totalProfit += $value->Service; // This seems to be the same as Service; adjust if necessary
        $totalNet += $value->Total;
    @endphp

    <tr>
        <td align="center"><div align="center">{{ dateformatman($value->Date) }}</div></td>
        <td align="center">{{ $value->InvoiceNo }}</td>
        <td align="center">{{ $value->InvoiceMasterID }}</td>
        <td align="left">{{ $value->PartyName }}</td>
        <td><div align="right">{{ number_format($value->Total, 0) }}</div></td>
        <td><div align="right">{{ number_format($value->TaxAmount, 0) }}</div></td>
        <td><div align="right">{{ number_format($value->CommissionAmount, 0) }}</div></td>
        <td><div align="right">{{ number_format($value->Total, 0) }}</div></td>
        <td><div align="right">{{ number_format($value->OtherTax, 0) }}</div></td>
        <td><div align="right">{{ number_format($value->Service, 0) }}</div></td>
        <td><div align="right">{{ number_format($value->Service, 0) }}</div></td>
        <td><div align="right">{{ number_format($value->Total, 0) }}</div></td>
    </tr>
@endforeach

<!-- Display totals at the bottom -->
<tr class="bg-light">
    <td colspan="4" align="right"><strong>Total</strong></td>
    <td><div align="right"><strong>{{ number_format($totalGross, 0) }}</strong></div></td>
    <td><div align="right"><strong>{{ number_format($totalTax, 0) }}</strong></div></td>
    <td><div align="right"><strong>{{ number_format($totalComm, 0) }}</strong></div></td>
    <td><div align="right"><strong>{{ number_format($totalPayable, 0) }}</strong></div></td>
    <td><div align="right"><strong>{{ number_format($totalOther, 0) }}</strong></div></td>
    <td><div align="right"><strong>{{ number_format($totalService, 0) }}</strong></div></td>
    <td><div align="right"><strong>{{ number_format($totalProfit, 0) }}</strong></div></td>
    <td><div align="right"><strong>{{ number_format($totalNet, 0) }}</strong></div></td>
</tr>
</tbody>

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