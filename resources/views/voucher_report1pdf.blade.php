<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Voucher Report</title>
    <style type="text/css">
 
.style1 {font-size: 20px}
body,td,th {
	font-size: 12px;
	font-family: Arial, Helvetica, sans-serif;
}
.style2 {
	font-size: 16px;
	font-weight: bold;
}
 

      @page {
                margin-top: 0.5cm;
                margin-bottom: 0.5cm;
                margin-left: 0.5cm;
                margin-right: 0.5cm;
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
    </style>

    <?php 

$company = DB::table('company')->get();

     ?>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>
<body>
	@foreach($voucher_master as $key => $value)
<div align="center">
  <table width="100%" border="0" cellspacing="0" cellpadding="0" class="noborder_table">
    <tr>
      <td colspan="2"><div align="center" class="style1">{{session::get('CompanyName')}}  </div></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center"><strong>{{$company[0]->Address}}<br>
        PHONE : {{$company[0]->Contact}} <br>
        <br>
</strong></div></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td colspan="2"><div align="center" class="style2"><u>{{$voucher_type[0]->VoucherTypeName}}</u></div></td>
    </tr>
    <tr>
      <td colspan="2"><div align="left"><span class="style2">Voucher # {{$value->Voucher}}</span></div></td>
    </tr>
    <tr>
      <td width="50%" height="18" valign="top">From {{request()->StartDate}} TO {{request()->EndDate}}</td>
	  <td width="50%" valign="top"><div align="right">DATED: {{$value->Date}}</div></td>
    </tr>
  </table>
 
  <table width="100%" border="1" cellpadding="3" cellspacing="0" bordercolor="#CCCCCC" bgcolor="#FFFFFF" style="border-collapse:collapse;">
    <tr>
      <td width="100"><strong>ACCOUNT HEAD</strong></td>
      <td><strong>DESCRIPTION</strong></td>
       
      <td><strong>PARTY</strong></td>
       <td><div align="right"><strong>DEBIT</strong></div></td>
      <td><div align="right"><strong>CREDIT</strong></div></td>
    </tr>
  
<?php 

$voucher = DB::table('v_voucher_detail')
              ->where('VoucherMstID',$value->VoucherMstID)

            ->get();


            $DebitTotal=0;
            $CreditTotal=0;

?>


    @foreach($voucher as $value1)
     

<?php if(!isset($DebitTotal))
{
  $DebitTotal = $value1->Debit;
  $CrebitTotal = $value1->Crebit;
}
else
{
$DebitTotal = $DebitTotal+ $value1->Debit;
$CreditTotal = $CreditTotal+ $value1->Credit;
}

 
 ?>
      <tr>
      <td>{{$value1->ChartOfAccountName}}</td>
      <td>{{$value1->Narration}}</td>
       <td>{{$value1->PartyName}}</td>
       
      <td><div align="right">{{is_null($value1->Debit) ? '' : number_format($value1->Debit,2)}}</div></td>
      <td><div align="right">{{is_null($value1->Credit) ? '' : number_format($value1->Credit,2)}}</div></td>
      </tr>

    @endforeach


 
    <tr style="border: 2px solid black;">
      <td colspan="3">PKR </td>
      
      <td><div align="right">{{number_format($DebitTotal,2)}}</div></td>
      <td><div align="right">{{number_format($CreditTotal,2)}}</div></td>
    </tr>
  </table>
  <p><br>
  </p>
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td width="33%">PAID / CHECK BY </td>
      <td width="33%"><div align="center">AUTHORIZED BY </div></td>
      <td width="33%"><div align="right">RECEIVED BY </div></td>
    </tr>
    <tr>
      <td width="33%">(Operator : Administrator </td>
      <td width="33%">&nbsp;</td>
      <td width="33%">&nbsp;</td>
    </tr>
  </table>
  <p>&nbsp;</p>
  <p style="page-break-after: always;">&nbsp;</p>
</div>
@endforeach

</body>
</html>