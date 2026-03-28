<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Invoice Summary</title>
    <style type="text/css">
 
.style1 {font-size: 20px}
body,td,th {
	font-size: 10px;
	font-family: Arial, Helvetica, sans-serif;
}

      @page {
                margin-top: 0.5cm;
                margin-bottom: 0.8cm;
                margin-left: 0.5cm;
                margin-right: 0.5cm;
            }
 
.noborder_table {
    border-left: 0;
    border-right: 0;
    border-top: 0.;
    border-bottom: 0;
    border-collapse: collapse;
}

.noborder_table  td,
.noborder_table   th {
    border-left: 0;
    border-right: 0;
    border-top: 0;
    border-bottom: 0;
}



table {
    border-left: 0.01em solid black;
    border-right: 0;
    border-top: 0.01em solid black;
    border-bottom: 0;
    border-collapse: collapse;
}
table td,
table th {
    border-left: 0;
    border-right: 0.01em solid black;
    border-top: 0;
    border-bottom: 0.01em solid black;
}
    </style>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>
<body>
	
<div align="center">
  <table width="100%" border="0" cellspacing="0" cellpadding="0" class="noborder_table">
    <tr>
      <td colspan="2"><div align="center" class="style1">{{session::get('CompanyName')}}  </div></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center"><strong> INVOICE SUMMARY (TRANSACTIONS)</strong></div></td>
    </tr>
    <tr><td>@if (request()->InvoiceTypeID == 1)
    Sales Invoices
@elseif (request()->InvoiceTypeID == 2)
    Sales Refund
@elseif (request()->InvoiceTypeID == -1)
    Sales and Refund Invoices
@endif

-
@if (request()->I_D == 'I')
    International
@elseif (request()->I_D == 'D')
    Domestic
@elseif (request()->I_D == '-1')
    Both International and Domestic
@endif
-
@if (request()->has('SupplierID') && request()->SupplierID > 0)
    {{ request()->SupplierID }} - 

<?php 

$party = DB::table('party')->where('PartyID',request()->SupplierID)->get();
echo $party[0]->PartyName;

 ?>
 

@endif


</td></tr>
    <tr>
      <td width="50%">From {{dateformatman2(request()->StartDate)}} to {{dateformatman2(request()->EndDate)}}</td>
	  <td width="50%"><div align="right">DATED: {{date('d/m/Y')}}</div></td>
    
    </tr>
  </table>
   
  

 <table width="100%" border="1" style="border-collapse: collapse;" cellpadding="2">
   <thead style="display: table-header-group;">
      <tr class="bg-light" style="border: 1px solid black;">
         <th width="2%" rowspan="2" style="border: 1px solid black;">S#</th>
         <th width="5%" rowspan="2" style="border: 1px solid black;">SI/SR</th>
         <th width="10%" rowspan="2" style="border: 1px solid black;">AGENT</th>
         <th width="10%" rowspan="2" style="border: 1px solid black;">PARTY</th>
         <th width="10%" rowspan="2" style="border: 1px solid black;">TICKET NUMBER</th>
         <th width="6%" rowspan="2" style="border: 1px solid black;">PNR</th>
         <th width="8%" rowspan="2" style="border: 1px solid black;">SECTOR</th>
         <th width="5%" colspan="4" style="border: 1px solid black;">FARE</th>
         <th width="5%" colspan="3" style="border: 1px solid black;">TAXES</th>
         <th width="8%" rowspan="2" style="border: 1px solid black;">LINE TOTAL</th>
      </tr>
      <tr class="bg-light" style="border: 1px solid black;">
         <th width="8%" style="border: 1px solid black;"><div align="center"><strong>Fare</strong></div></th>
         <th width="6%" style="border: 1px solid black;"><div align="center"><strong>%age</strong></div></th>
         <th width="6%" style="border: 1px solid black;"><div align="center"><strong>%Comm</strong></div></th>
         <th width="6%" style="border: 1px solid black;"><div align="center"><strong>TAX</strong></div></th>
         <th width="6%" style="border: 1px solid black;"><div align="center"><strong>YQ</strong></div></th>
         <th width="6%" style="border: 1px solid black;"><div align="center"><strong>O.TAX</strong></div></th>
         <th width="6%" style="border: 1px solid black;"><div align="center"><strong>EMD</strong></div></th>
      </tr>
   </thead>
   <tbody>
      @php
         // Initialize totals for Sale Invoice
         $totalFare_invoice = $totalCommissionPercentage_invoice = $totalCommissionAmount_invoice = $totalTaxAmount_invoice = 0;
         $totalSR_invoice = $totalYQ_invoice = $totalOtherTax_invoice = $totalEMD_invoice = $totalLineTotal_invoice = 0;
      @endphp

      @foreach ($invoice_summary_si as $key => $value)
         <tr>
            <td align="center">{{ ++$key }}</td>
            <td align="left">{{ $value->InvoiceTypeCode }}-{{ $value->InvoiceMasterID }}</td>
            <td align="left">{{ $value->SupplierName }}</td>
            <td align="left">{{ $value->PartyName }}</td>
            <td align="center"><div align="center">{{ $value->TicketNo }}</div></td>
            <td align="center">{{ $value->PNR }}</td>
            <td align="center">{{ $value->Sector }}</td>

            <td><div align="right">{{ number_format($value->Fare, 0) }}</div></td>
            <td><div align="right">{{ number_format($value->CommissionPercentage, 0) }}</div></td>
            <td><div align="right">{{ number_format($value->CommissionAmount, 0) }}</div></td>
            <td><div align="right">{{ number_format($value->TaxAmount, 0) }}</div></td>
            <td><div align="right">{{ number_format($value->YQ, 0) }}</div></td>
            <td><div align="right">{{ number_format($value->OtherTax, 0) }}</div></td>
            <td><div align="right">{{ number_format($value->EMD, 0) }}</div></td>
            <td><div align="right">{{ number_format($value->Fare+$value->TaxAmount+$value->YQ+$value->OtherTax+$value->EMD, 0) }}</div></td>

            @php
               // Accumulate Sale Invoice totals
               $totalFare_invoice += $value->Fare;
               $totalCommissionPercentage_invoice += $value->CommissionPercentage;
               $totalCommissionAmount_invoice += $value->CommissionAmount;
               $totalTaxAmount_invoice += $value->TaxAmount;
               $totalYQ_invoice += $value->YQ;
               $totalOtherTax_invoice += $value->OtherTax;
               $totalEMD_invoice += $value->EMD;
               $totalLineTotal_invoice += ($value->Fare+$value->TaxAmount+$value->YQ+$value->OtherTax+$value->EMD)-$value->CancellationCharges;
            @endphp
         </tr>
      @endforeach

      <!-- Totals Row for Sale Invoice -->
      <tr style="background-color: #e9e9e9">
         <td colspan="7" align="right"><strong>Total</strong></td>
         <td><div align="right"><strong>{{ number_format($totalFare_invoice, 0) }}</strong></div></td>
         <td><div align="right"><strong></strong></div></td>
         <td><div align="right"><strong>{{ number_format($totalCommissionAmount_invoice, 0) }}</strong></div></td>
         <td><div align="right"><strong>{{ number_format($totalTaxAmount_invoice, 0) }}</strong></div></td>
         <td><div align="right"><strong>{{ number_format($totalYQ_invoice, 0) }}</strong></div></td>
         <td><div align="right"><strong>{{ number_format($totalOtherTax_invoice, 0) }}</strong></div></td>
         <td><div align="right"><strong>{{ number_format($totalEMD_invoice, 0) }}</strong></div></td>
         <td><div align="right"><strong>{{ number_format($totalLineTotal_invoice, 0) }}</strong></div></td>
      </tr>
   </tbody>
</table>

<h3>SALES REFUND</h3>

<table width="100%" border="1" style="border-collapse: collapse;" cellpadding="2">
   <thead style="display: table-header-group;">
      <tr class="bg-light" style="border: 1px solid black;">
         <th width="2%" rowspan="2" style="border: 1px solid black;">S#</th>
         <th width="5%" rowspan="2" style="border: 1px solid black;">SI/SR</th>
         <th width="10%" rowspan="2" style="border: 1px solid black;">AGENT</th>
         <th width="10%" rowspan="2" style="border: 1px solid black;">PARTY</th>
         <th width="10%" rowspan="2" style="border: 1px solid black;">TICKET NUMBER</th>
         <th width="6%" rowspan="2" style="border: 1px solid black;">PNR</th>
         <th width="8%" rowspan="2" style="border: 1px solid black;">SECTOR</th>
         <th width="5%" colspan="4" style="border: 1px solid black;">FARE</th>
         <th width="5%" colspan="3" style="border: 1px solid black;">TAXES</th>
         <th width="8%" rowspan="2" style="border: 1px solid black;">LINE TOTAL</th>
      </tr>
      <tr class="bg-light" style="border: 1px solid black;">
         <th width="8%" style="border: 1px solid black;"><div align="center"><strong>Fare</strong></div></th>
         <th width="6%" style="border: 1px solid black;"><div align="center"><strong>%age</strong></div></th>
         <th width="6%" style="border: 1px solid black;"><div align="center"><strong>CxlChg</strong></div></th>
         <th width="6%" style="border: 1px solid black;"><div align="center"><strong>TAX</strong></div></th>
         <th width="6%" style="border: 1px solid black;"><div align="center"><strong>YQ</strong></div></th>
         <th width="6%" style="border: 1px solid black;"><div align="center"><strong>O.TAX</strong></div></th>
         <th width="6%" style="border: 1px solid black;"><div align="center"><strong>EMD</strong></div></th>
      </tr>
   </thead>
   <tbody>
      @php
         // Initialize totals for Sales Return
         $totalFare_return = $totalCommissionPercentage_return = $totalCommissionAmount_return = $totalTaxAmount_return = 0;
         $totalSR_return = $totalYQ_return = $totalOtherTax_return = $totalEMD_return = $totalLineTotal_return = 0;
      @endphp

      @foreach ($invoice_summary_sr as $key => $value)
         <tr>
            <td align="center">{{ ++$key }}</td>
            <td align="left">{{ $value->InvoiceTypeCode }}-{{ $value->InvoiceMasterID }}</td>
            <td align="left">{{ $value->SupplierName }}</td>
            <td align="left">{{ $value->PartyName }}</td>
            <td align="center"><div align="center">{{ $value->TicketNo }}</div></td>
            <td align="center">{{ $value->PNR }}</td>
            <td align="center">{{ $value->Sector }}</td>

            <td><div align="right">{{ number_format($value->Fare, 0) }}</div></td>
            <td><div align="right">{{ number_format($value->CommissionPercentage, 0) }}</div></td>
            <td><div align="right">{{ number_format($value->CancellationCharges, 0) }}</div></td>
            <td><div align="right">{{ number_format($value->TaxAmount, 0) }}</div></td>
            <td><div align="right">{{ number_format($value->YQ, 0) }}</div></td>
            <td><div align="right">{{ number_format($value->OtherTax, 0) }}</div></td>
            <td><div align="right">{{ number_format($value->EMD, 0) }}</div></td>
            <td><div align="right">{{ number_format(($value->Fare+$value->TaxAmount+$value->YQ+$value->OtherTax+$value->EMD)-$value->CancellationCharges, 0) }}</div></td>

            @php
               // Accumulate Sales Return totals
               $totalFare_return += $value->Fare;
               $totalCommissionPercentage_return += $value->CommissionPercentage;
               $totalCommissionAmount_return += $value->CommissionAmount;
               $totalTaxAmount_return += $value->TaxAmount;
               $totalYQ_return += $value->YQ;
               $totalOtherTax_return += $value->OtherTax;
               $totalEMD_return += $value->EMD;
               $totalLineTotal_return += ($value->Fare+$value->TaxAmount+$value->YQ+$value->OtherTax+$value->EMD)-$value->CancellationCharges;
            @endphp
         </tr>
      @endforeach

      <!-- Totals Row for Sales Return -->
      <tr style="background-color: #e9e9e9">
         <td colspan="7" align="right"><strong>Total</strong></td>
         <td><div align="right"><strong>{{ number_format($totalFare_return, 0) }}</strong></div></td>
         <td><div align="right"><strong></strong></div></td>
         <td><div align="right"><strong>{{ number_format($totalCommissionAmount_return, 0) }}</strong></div></td>
         <td><div align="right"><strong>{{ number_format($totalTaxAmount_return, 0) }}</strong></div></td>
         <td><div align="right"><strong>{{ number_format($totalYQ_return, 0) }}</strong></div></td>
         <td><div align="right"><strong>{{ number_format($totalOtherTax_return, 0) }}</strong></div></td>
         <td><div align="right"><strong>{{ number_format($totalEMD_return, 0) }}</strong></div></td>
         <td><div align="right"><strong>{{ number_format($totalLineTotal_return, 0) }}</strong></div></td>
      </tr>
      <!-- Grand Total Row -->
@php
   $grandTotalFare = $totalFare_invoice - $totalFare_return;
   $grandTotalCommissionAmount = $totalCommissionAmount_invoice - $totalCommissionAmount_return;
   $grandTotalTaxAmount = $totalTaxAmount_invoice - $totalTaxAmount_return;
   $grandTotalYQ = $totalYQ_invoice - $totalYQ_return;
   $grandTotalOtherTax = $totalOtherTax_invoice - $totalOtherTax_return;
   $grandTotalEMD = $totalEMD_invoice - $totalEMD_return;
   $grandTotalLineTotal = $totalLineTotal_invoice - $totalLineTotal_return;
@endphp

<tr style="background-color: #e9e9e9">
   <td colspan="7" align="right"><strong>Grand Total</strong></td>
   <td><div align="right"><strong>{{ number_format($grandTotalFare, 0) }}</strong></div></td>
   <td><div align="right"><strong></strong></div></td>
   <td><div align="right"><strong>{{ number_format($grandTotalCommissionAmount, 0) }}</strong></div></td>
   <td><div align="right"><strong>{{ number_format($grandTotalTaxAmount, 0) }}</strong></div></td>
   <td><div align="right"><strong>{{ number_format($grandTotalYQ, 0) }}</strong></div></td>
   <td><div align="right"><strong>{{ number_format($grandTotalOtherTax, 0) }}</strong></div></td>
   <td><div align="right"><strong>{{ number_format($grandTotalEMD, 0) }}</strong></div></td>
   <td><div align="right"><strong>{{ number_format($grandTotalLineTotal, 0) }}</strong></div></td>
</tr>
   </tbody>
</table>



 
 

    

   
 
<script type="text/php"> 
    
    if (isset($pdf)) { 
     //Shows number center-bottom of A4 page with $x,$y values
        $x = 780;  //X-axis i.e. vertical position 
        $y = 570; //Y-axis horizontal position
        $text = "Page {PAGE_NUM} of {PAGE_COUNT}";  //format of display message
        $font =  $fontMetrics->get_font("helvetica", "bold");
        $size = 9;
        $color = array(255,0,0);
        $word_space = 0.0;  //  default
        $char_space = 0.0;  //  default
        $angle = 0.0;   //  default
        $pdf->page_text($x, $y, $text, $font, $size, $color, $word_space, $char_space, $angle);
    }
    
    </script>
</div>
</body>
</html>