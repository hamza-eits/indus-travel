<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Party List</title>
    <style type="text/css">
<!--
.style1 {font-size: 20px}
body,td,th {
	font-size: 12px;
	font-family: Arial, Helvetica, sans-serif;
}
-->
    </style>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>
<body>
	
<div align="center">
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td colspan="2"><div align="center" class="style1">{{session::get('CompanyName')}}  </div></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center"><strong>AIRLINE SUMMARY  SALE (-) SALES RETURN </strong></div></td>
    </tr>
    <tr>
      <td width="50%">From {{request()->StartDate}} TO {{request()->EndDate}}</td>
	  <td width="50%"><div align="right">DATED: {{date('d-m-Y')}}</div></td>
    
    </tr>
  </table>
  <table width="100%" border="1" cellspacing="0" cellpadding="3" style="border-collapse:collapse;">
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
  <p>&nbsp;</p>
</div>
</body>
</html>