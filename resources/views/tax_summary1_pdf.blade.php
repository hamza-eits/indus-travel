<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Invoice Summary</title>
    <style type="text/css">
 
.style1 {font-size: 20px}
body,td,th {
	font-size: 14px;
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
  <br>

   
  
 



<table border="1" cellpadding="5" cellspacing="0" width="100%">
  <thead>
    
      <th>DESCRIPTION</th>
      <th>SALES</th>
      <th>REFUND</th>
      <th>NET</th>
      <th>COMMISSION</th>
    
  </thead>
  <tbody>
    <tr >
      <td>Fare @ 0.00 %</td>
      <td>{{ number_format($invoice_summary_si->Fare, 2) }}</td>
      <td>{{ number_format($invoice_summary_sr->Fare ?? 0, 2) }}</td>
      <td>{{ number_format($invoice_summary_si->Fare-$invoice_summary_sr->Fare ?? 0, 2) }}</td>
      
       <td>0.00</td>
    </tr>
    <tr>
      <td>TAX</td>
      <td>{{ number_format($invoice_summary_si->Tax, 2) }}</td>
      <td>{{ number_format($invoice_summary_sr->Tax, 2) }}</td>
      <td  >{{ number_format($invoice_summary_si->Tax-$invoice_summary_sr->Tax, 2) }}</td>
      <td style="border: 0 solid white;"></td>
     </tr>
    <tr>
      <td>SF</td>
      <td>{{ number_format($invoice_summary_si->SR, 2) }}</td>
      <td>{{ number_format($invoice_summary_sr->SR, 2) }}</td>
      <td>{{ number_format($invoice_summary_si->SR-$invoice_summary_sr->SR, 2) }}</td>
      <td style="border: 0 solid white;"></td>
    </tr>
    <tr>
      <td>YQ</td>
      <td>{{ number_format($invoice_summary_si->YQ, 2) }}</td>
      <td>{{ number_format($invoice_summary_sr->YQ, 2) }}</td>
      <td>{{ number_format($invoice_summary_si->YQ-$invoice_summary_sr->YQ, 2) }}</td>
      <td style="border: 0 solid white;"></td>
    </tr>
    <tr>
      <td>TAX OTHER</td>
      <td>{{ number_format($invoice_summary_si->OtherTax, 2) }}</td>
      <td>{{ number_format($invoice_summary_sr->OtherTax, 2) }}</td>
      <td>{{ number_format($invoice_summary_si->OtherTax-$invoice_summary_sr->OtherTax, 2) }}</td>
      <td style="border: 0 solid white;"></td>
      
    </tr>
    <tr>
      <td>EMD</td>
      <td>{{ number_format($invoice_summary_si->EMD, 2) }}</td>
      <td>{{ number_format($invoice_summary_sr->EMD, 2) }}</td>
      <td>{{ number_format($invoice_summary_si->EMD-$invoice_summary_sr->EMD, 2) }}</td>
      <td style="border: 0 solid white;"></td>
    </tr>
    
    <tr>
      <td>US</td>
      <td>0</td>
      <td>0</td>
      <td>0</td>
      <td style="border: 0 solid white;"></td>
    </tr>
    <tr>
      <td>PB</td>
      <td>0</td>
      <td>0</td>
      <td>0</td>
      <td style="border: 0 solid white;"></td>
    </tr>
    
    <tr>
      <td>Tax 10</td>
      <td>0</td>
      <td>0</td>
      <td>0</td>
      <td style="border: 0 solid white;"></td>
    </tr>
    <tr>
      <td><strong>SUB TOTAL</strong></td>
      <td><strong>  {{ number_format( $invoice_summary_si->Fare+$invoice_summary_si->Tax+$invoice_summary_si->SR+$invoice_summary_si->YQ +$invoice_summary_si->OtherTax+$invoice_summary_si->EMD)}} </strong></td>



      <td><strong>  {{ number_format( $invoice_summary_sr->Fare+$invoice_summary_sr->Tax+$invoice_summary_sr->SR+$invoice_summary_sr->YQ +$invoice_summary_sr->OtherTax+$invoice_summary_sr->EMD)}} </strong></td>


      <?php     



        $si_total = $invoice_summary_si->Fare+$invoice_summary_si->Tax+$invoice_summary_si->SR+$invoice_summary_si->YQ +$invoice_summary_si->OtherTax+$invoice_summary_si->EMD;
        $sr_total = $invoice_summary_sr->Fare+$invoice_summary_sr->Tax+$invoice_summary_sr->SR+$invoice_summary_sr->YQ +$invoice_summary_sr->OtherTax+$invoice_summary_sr->EMD;

        $total = $si_total-$sr_total    ;

       ?>



      <td><strong>{{number_format($si_total-$sr_total)}}</strong></td>
            <td style="border: 0 solid white;"></td>

    </tr>
    <tr>
      <td colspan="3">Less Commission</td>
      <td >0.00</td>
            <td style="border: 0 solid white;"></td>

    </tr>
    <tr>
      <td colspan="3">Add Cancellation charges</td>
      <td > {{ number_format($invoice_summary_sr->CancellationCharges, 2) }} </td>
            <td style="border: 0 solid white;"></td>

    </tr>
    <tr>
      <td colspan="3"><strong>NET PAYABLE</strong></td>
      <td ><strong>{{number_format($total +$invoice_summary_sr->CancellationCharges) }}</strong></td>
            <td style="border: 0 solid white;"></td>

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