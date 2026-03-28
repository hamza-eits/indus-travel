<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Party List</title>
  <style>
    /* Base Styles for Body */
    body {
      width: 1024px; /* Set width to 1024px */
      margin: 0 auto; /* Center the content */
      font-size: 16px; /* Default font size for view */
      font-family: Arial, Helvetica, sans-serif;
    }

    /* Font size and layout for printing */
    @media print {
      body {
        font-size: 14px; /* Increase font size for print */
      }
    }

    /* Table styling */
    table {
      width: 100%;
      border-collapse: collapse;
    }

    th, td {
      border: 1px solid black;
      padding: 5px;
    }

    th {
      background-color: #CCCCCC;
    }

    /* Link styling */
    a {
      color: #000000;
      text-decoration: none;
    }

    a:hover {
      text-decoration: underline;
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


    /* For Printing Only */
    @media print {
      a {
        color: black; /* Print-friendly colors */
        text-decoration: none;
        font-style: 16px;
      }
    }
  </style>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>
<body>
  

<div align="center">
  <table width="100%" border="0" cellspacing="0" cellpadding="0" class="noborder_table">
    <tr>
      <td colspan="2"><div align="center" class="style1">
        <div align="center"><span style="text-transform: uppercase; font-size: 24px; font-weight: bolder;">{{session::get('CompanyName')}} </span> </div>
      </div></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center" style="text-transform: uppercase; font-size: 20px; font-weight: bolder;"><strong>PARTYWISE BALANCE </strong></div></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center" style="text-transform: uppercase; font-size: 15pt; font-weight: bolder;">{{(request()->ReportType=='C') ? 'Creditor Customers' : 'Debitor Customers' }}</div></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td width="50%">From {{dateformatman2(request()->StartDate)}} to {{dateformatman2(request()->EndDate)}}</td>
      <td width="50%"><div align="right">Dated: {{date('d M Y')}}</div></td>
    </tr>
  </table>
</div>
 


<table width="100%" border="1" cellspacing="0" cellpadding="3" style="border-collapse:collapse; border: 1px solid black;">
     <tr>
        <td width="6%" bgcolor="#CCCCCC"><div align="center"><strong>S.NO</strong></div></td>
        <td width="10%" bgcolor="#CCCCCC"><div class="text-start"><strong>Party</strong></div></td>
        <td width="40%" bgcolor="#CCCCCC"><div align="left"><strong>NAME</strong></div></td>
        <td width="16%" bgcolor="#CCCCCC"><div align="right"><strong>DEBIT</strong></div></td>
        <td width="16%" bgcolor="#CCCCCC"><div align="right"><strong>CREDIT</strong></div></td>
     </tr>

    @php
        $DrTotal_assets = 0;
        $CrTotal_assets = 0;

        $DrTotal_parties = 0;
        $CrTotal_parties = 0;
    @endphp

    {{-- Loop through assets --}}
    @foreach ($assets as $key => $value1)
        @php
            $debit = $value1->Dr - $value1->Cr >= 0 ? $value1->Dr - $value1->Cr : 0;
            $credit = $value1->Dr - $value1->Cr < 0 ? abs($value1->Dr - $value1->Cr) : 0;

            $DrTotal_assets += $debit;
            $CrTotal_assets += $credit;
        @endphp

        <tr>
            <td><div align="center">{{$key+1}}.</div></td>
            <td><div align="left">{{$value1->ChartOfAccountID}}</div></td>
            <td>{{$value1->ChartOfAccountName}}</td>
            <td align="right">{{ $debit > 0 ? number_format($debit) : '' }}</td>
            <td align="right">{{ $credit > 0 ? number_format($credit) : '' }}</td>
        </tr>
    @endforeach

    {{-- Loop through parties --}}
    @foreach ($party as $key => $value)
        @php
            $debit = $value->Dr - $value->Cr >= 0 ? $value->Dr - $value->Cr : 0;
            $credit = $value->Dr - $value->Cr < 0 ? abs($value->Dr - $value->Cr) : 0;

            $DrTotal_parties += $debit;
            $CrTotal_parties += $credit;
        @endphp

        <tr>
            <td><div align="center">{{$key+1}}.</div></td>
            <td><div align="left">  <a href="{{ URL('/PartyLedger11PDF/'.$value->PartyID.'/'.request()->StartDate.'/'.request()->EndDate) }}" target="_blank">{{$value->PartyID}}</a></div></td>
            <td><a href="{{ URL('/PartySalesLedger3/'.$value->PartyID.'/'.request()->StartDate.'/'.request()->EndDate) }}" target="_blank">{{$value->PartyName}}</a></td>
            <td align="right">{{ $debit > 0 ? number_format($debit) : '' }}</td>
            <td align="right">{{ $credit > 0 ? number_format($credit) : '' }}</td>
        </tr>
    @endforeach

    {{-- Total Row --}}
    <tr>
        <td></td>
        <td></td>
        <td><strong>TOTAL</strong></td>
        <td align="right"><strong>{{ number_format($DrTotal_assets + $DrTotal_parties) }}</strong></td>
        <td align="right"><strong>{{ number_format($CrTotal_assets + $CrTotal_parties) }}</strong></td>
    </tr>
  
  
    <tr style="font-weight: bolder; border-bottom: 2px solid black;">
      
      
      <td colspan="3"> <div align="LEFT"><strong>NET DR/CR</strong></div></td>
      
      
      
      <td><div align="right" >{{ (($DrTotal_assets + $DrTotal_parties) - ($CrTotal_assets + $CrTotal_parties)
>0 ) ? number_format(($DrTotal_assets + $DrTotal_parties) - ($CrTotal_assets + $CrTotal_parties)
 ,2) : ''}}</div></td>
      <td><div align="right" >{{ (($DrTotal_assets + $DrTotal_parties) - ($CrTotal_assets + $CrTotal_parties)
<0 ) ? number_format(($DrTotal_assets + $DrTotal_parties) - ($CrTotal_assets + $CrTotal_parties)
 ,2) : ''}}</div></td>
      
    </tr>
  
  
</table>
  <p style="font-size:13px;">Developed by: <strong>Extensive IT Services, Peshawar</strong> <Br>
    WhatsApp/Cell : +971 50 548 5478 <!-- / +92 332 5779595 --> <br>
    <!-- For Technical Support : 092 334 904 7993<br> -->
  Email: info@eits.ae</p>
</body>
</html>