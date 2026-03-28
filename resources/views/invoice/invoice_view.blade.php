<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<style type="text/css">

    @page {
                margin-top: 0.5cm;
                margin-bottom: 0.5cm;
                margin-left: 0.4cm;
                margin-right: 0.2cm;
            }


        body {
             
            background: #fff;
            color: #000;
            font-family: 'Open Sans', 'Arial', 'Helvetica', sans-serif, 'Tahoma', 'Amiri', sans-serif;
            /* Arabic font */
            font-size: 10pt;
            line-height: 100%;
        }
        .paid-invoice-img {
        position: absolute;
        top: 0;
        right: 0;
        margin-bottom: 20px; /* Adjust the value as needed */
        z-index: 9999;
        float: right;
    }

.style3 {color: #FFFFFF}

</style>
</head>

<body onload="window.print()">

 
  <table width="100%" border="0" style="margin-top: -10px;">
    <tr>
      <th width="50%" scope="col" align="left" style="vertical-align: top;">
        <img src="{{ asset('documents/'.$company->Logo) }}" alt="" width="140">
      </th>
       
      <th width="50%" scope="col">     <div style="line-height: 12pt; text-align: right;">
        {{$company->Address}}<br />
        {{$company->Contact}} <br>
        {{$company->Email}} <br />
        {{$company->Website}}
      </div></th>
    </tr>
    <tr>
 
      <td>
         
      </td>

    </tr>
    <tr>
      <td></td
>      <td width="50%" align="right" style="font-size: 28pt; font-weight: bolder;">
        <br><br>
          INVOICE 
         
      </td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td>
        <div align="right" style="margin-top: 15px;"><strong>Balance Due<br />
        {{env('Currency')}}{{ number_format($invoice_mst[0]->Balance, 2) }}</strong></div><br>
      </td>
    </tr>
  </table>
  
<table width="100%" border="0">
  <tr>
    <th width="50%" valign="bottom" scope="col"><div align="left">Client Name<br />
      {{$invoice_mst[0]->PartyName}} <br /> {{$invoice_mst[0]->Phone}} </div></th>
    <th width="50%" scope="col"><div align="right">
      <table width="75%" border="0" align="right">
        <tr >
          <th align="right" style="text-align:right;"  >Invoice No :</th>
          <td align="right" style="text-align:right;"  >{{$invoice_mst[0]->InvoiceCode}}</td>
        </tr>
         <tr >
          <th align="right" style="text-align:right;"  >Invoice Date :</th>
          <td align="right" style="text-align:right;"  >{{dateformatman($invoice_mst[0]->Date)}}</td>
        </tr>
        <tr>
          <td align="right" style="text-align:right;"  >Terms :</td>
          <td align="right" style="text-align:right;"  >Due on Receipt</td>
        </tr>
        <tr>
          <td align="right" style="text-align:right;"  >Due Date :</td>
          <td align="right" style="text-align:right;"  >{{dateformatman($invoice_mst[0]->DueDate)}}</td>
        </tr>
      
   
      </table>
    </div></th>
  </tr>
 
</table>
 <table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr style="color: white; " >
    <td align="center" width="50" height="25" bgcolor="#333333" >#</p></td>
    <td align="left" bgcolor="#333333" >Item Descrption </p></td>
      
    <td align="right" bgcolor="#333333" style="padding-right:25px;" >Amount</p></td>
  </tr>
 
<?php 

$service=0;
$taxable=0;
$total=0;

 ?>

@foreach($invoice_det as $key => $value) 

<?php 

$service=$service + $value->Service;
$taxable=$taxable + $value->TaxAmount;
$total=$total + $value->Total;

 ?>

  <tr >
    <td width="50" align="center">{{++$key}}</td>
    <td style="padding-top: 10px;" width="400">{{$value->ItemName}}<br>PAX : {{$value->PaxName}}<br>Ticket# : {{$value->TicketNo}}<br>PNR : {{$value->PNR}}<br>Sector : {{$value->Sector}}</td>
       
    <td align="right" style="padding-right:25px;">{{number_format($value->Total,2)}}</td>
  </tr>
@endforeach

  <tr>
    <td colspan="2" align="right"><hr noshade="noshade"  /><strong>Total</strong></td>
    <td colspan="0" align="right" ><hr noshade="noshade" / align="right">{{env('Currency')}}{{number_format($invoice_mst[0]->Total,2)}}</strong></td>
  </tr>
  
  <tr>
    <td colspan="8"><hr noshade="noshade" /></td>
  </tr>
  <tr>
    <td colspan="8"><table width="50%" border="0" align="right">

      <tr>
        <td height="25" align="right" style="padding-right: 25px;"></td>
        <td height="25"><strong></td>
      </tr>
 

     

    </table></td>
  </tr>
</table>

In Words: {{strtoupper(convert_number_to_words($invoice_mst[0]->Total))}} ONLY

<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-wjrlXMQI/qM5/b8rDFQpnQw/J2UorB5R4uN8yFZrX34=" crossorigin="anonymous"></script>
<script>
  $(window).on('load', function() {
    window.print();
  });
</script>


</body>
</html>
