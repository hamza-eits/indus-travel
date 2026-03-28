<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Party List</title>
    <style type="text/css">
<!--
.style1 {font-size: 12px}
body,td,th {
	font-size: 10px;
	font-family: Arial, Helvetica, sans-serif;
}

 
  @page {
                margin-top: 0.5cm;
                margin-bottom: 0.5cm;
                margin-left: 0.4cm;
                margin-right: 0.4cm;
            }
    </style>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>
<body>
	
<div align="center">
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td colspan="2"><div align="center" class="style1">{{session::get('CompanyName')}}  </div></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center"><strong> SALE (-) SALES RETURN REGISTER </strong></div></td>
    </tr>
    <tr>
      <td width="50%">From {{dateformatman(request()->StartDate)}} TO {{dateformatman(request()->EndDate)}}</td>
	  <td width="50%"><div align="right">DATED: {{date('d/m/Y')}}</div></td>
    
    </tr>
  </table>
   
  
  <table width="100%" border="1" style="border-collapse: collapse;">
  <thead style="display: table-header-group;">
    <tr>
     <th  width="1" bgcolor="#CCCCCC"><div align="center"><strong>DATE</strong></div></th>
      <th width="8" bgcolor="#CCCCCC"><div align="center"><strong>V.NO</strong></div></th>
      <th width="55" bgcolor="#CCCCCC"><div align="center"><strong>PAX NAME</strong></div></th>
      <th width="55" bgcolor="#CCCCCC"><div align="center"><strong>PARTY</strong></div></th>
      <th width="55" bgcolor="#CCCCCC"><div align="right"><strong>A/LINE </strong></div></th>
       <th width="9" bgcolor="#CCCCCC"><div align="right"><strong>Ticker# </strong></div></th>
       <th width="6" bgcolor="#CCCCCC"><div align="right"><strong>PNR</strong></div></th>
      <th width="5" bgcolor="#CCCCCC"><div align="right"><strong>SECTOR</strong></div></th>
      <th width="9" bgcolor="#CCCCCC"><div align="right"><strong>TICKET/</strong></div></th>
      <th width="10" bgcolor="#CCCCCC"><div align="right"><strong>FARE </strong></div></th>
      <th width="5" bgcolor="#CCCCCC"><div align="right"><strong>TAXES </strong></div></th>
      <th width="5" bgcolor="#CCCCCC"><div align="right"><strong>INCOME </strong></div></th>
      <th width="5" bgcolor="#CCCCCC"><div align="right"><strong>AIRLINE </strong></div></th>
       <th width="5" bgcolor="#CCCCCC"><div align="right"><strong>NET </strong></div></th>
      <th width="5" bgcolor="#CCCCCC"><div align="right"><strong>PROFIT </strong></div></th>
   </tr>
  </thead>
  <tbody>
   @foreach ($invoice_detail as $key => $value)
    
    
   <tbody>
       <tr>
      <td><div align="center">{{dateformatman($value->Date)}}</div></td>
      <td><div align="center">{{$value->InvoiceTypeCode}}-{{$value->InvoiceMasterID}}</div></td>
      <td>{{$value->PaxName}}</td>
      <td>{{$value->PaxName}}</td>
      <td>{{$value->PartyName}}</td>
      <td>{{$value->TicketNo}}</td>
      <td>{{$value->PNR}}</td>
      <td>{{$value->Sector}}</td>
      <td>{{$value->RefNo}}</td>
      <td><div align="center">{{number_format($value->Fare,0)}}</div></td>
      <td><div align="right">{{number_format($value->TaxAmount,0)}}</div></td>
      <td><div align="right">{{number_format(abs($value->Service),0)}}</div></td>
      <td><div align="right">{{number_format($value->Fare,0)}}</div></td>
       <td><div align="right">{{number_format($value->Total,0)}}</div></td>
      <td><div align="right">{{number_format(($value->Service),0)}}</div></td>
    </tr>
   </tbody>
@endforeach
    <tr class="bg-light">
     <td  bgcolor="#CCCCCC"><div align="center"><strong></strong></div></td>
      <td  bgcolor="#CCCCCC"><div align="center"><strong></strong></div></td>
      <td  bgcolor="#CCCCCC"><div align="center"><strong></strong></div></td>
      <td  bgcolor="#CCCCCC"><div align="center"><strong></strong></div></td>
      <td  bgcolor="#CCCCCC"><div align="center"><strong></strong></div></td>
      <td  bgcolor="#CCCCCC"><div align="right"><strong></strong></div></td>
       <td  bgcolor="#CCCCCC"><div align="right"><strong></strong></div></td>
      <td  bgcolor="#CCCCCC"><div align="right"><strong> </strong></div></td>
      <td  bgcolor="#CCCCCC"><div align="right"><strong>TOTAL  </strong></div></td>
      <td  bgcolor="#CCCCCC"><div align="right"><strong>{{number_format($invoice_summary[0]->Fare,0)}} </strong></div></td>
      <td bgcolor="#CCCCCC"><div align="right"><strong>{{number_format($invoice_summary[0]->TaxAmount,0)}} </strong></div></td>
      <td bgcolor="#CCCCCC"><div align="right"><strong>{{number_format($invoice_summary[0]->Service,0)}} </strong></div></td>
      <td bgcolor="#CCCCCC"><div align="right"><strong>{{number_format($invoice_summary[0]->Fare,0)}} </strong></div></td>
       <td bgcolor="#CCCCCC"><div align="right"><strong>{{number_format($invoice_summary[0]->Total,0)}} </strong></div></td>
      <td  bgcolor="#CCCCCC"><div align="right"><strong>{{number_format($invoice_summary[0]->Service,0)}} </strong></div></td>
       
      
      
   </tr>

    

   
  </tbody>
</table><script type="text/php"> 
    
    if (isset($pdf)) { 
     //Shows number center-bottom of A4 page with $x,$y values
        $x = 780;  //X-axis i.e. vertical position 
        $y = 580; //Y-axis horizontal position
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