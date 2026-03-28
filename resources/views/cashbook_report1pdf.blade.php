<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{$pagetitle}}</title>
    <style type="text/css">
 
 
    body, td, th {
      font-size: 10px;
      font-family: 'Calibri', sans-serif;
    }

           @page {
                
                
                margin-left: 0.4cm;
                margin-right: 0.4cm;
            }


 
 
      header {
                position: fixed;
                top: -30px;
                left: 0px;
                right: 0px;
                height: 40px;
                font-size: 20px !important;
                 text-align: center;
             /*border-bottom: 1px solid black;*/
                 font-size: 11px !important;


            }

  body {
                margin-top: 1cm;
                
                margin-bottom: 0.5cm;
            }


            footer {
                position: fixed; 
                bottom: -20px; 
                left: 0px; 
                right: 0px;
                height: 20px; 
                font-size: 11px !important;
                
                /*border-top: 1px solid black;*/
                
                text-align: center;
                padding-top: 6px;

            }
 table, th, td {
        border: 1px solid black;
    }


    <style>
    table {
        border-collapse: collapse; /* Ensures single borders */
     }

    th {
        border: 1px solid black; /* Adds border around header cells */
        padding: 3px; /* Adds inner spacing */
        text-align: center; /* Aligns text to the center */
    }

    thead {
        background-color: #f8f9fa; /* Optional: Adds a light background for header */
    }
</style>





    </style>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>
<body>


  <?php 

$company = DB::table('company')->first();

           


   ?>

    <header >
           <div class="header-title" style="font-size: 13pt; text-transform: uppercase;">  {{$company->Name}}</div>
           <div class="header-title" style="font-size: 11pt; text-transform: uppercase;">  CASH BOOK</div>
 
 <div align="center">From {{dateformatshort(request()->StartDate)}} - {{dateformatshort(request()->EndDate)}}
        </header>

        <footer>
{{$company->Address}}<br>
{{$company->Contact}} - {{$company->Mobile}} <br>
{{$company->Email}} - {{$company->Website}}
         
        </footer>
  
<!-- <div align="center">
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td colspan="2"><div align="center" style="font-size: 14pt;"> {{$company->Name}} </div></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center"><strong>GENERAL LEDGER </strong></div></td>
    </tr>
    <tr>
      <td width="50%">From {{request()->StartDate}} TO {{request()->EndDate}}</td>
    <td width="50%"><div align="right">DATED: {{date('d-m-Y')}}</div></td>
    
    </tr>
  </table> -->

Date: {{date('d/m/Y H:i:s')}}

   <?php 
            $DrTotal=0;
            $CrTotal=0;
             ?>

             
  @if(count($journal)>0)    
          <table  border="1" cellpadding="3" cellspacing="3" style="border-collapse: collapse;" >
          
            <thead style="padding: 3px;" >
          <th width="8">DATE</th>
          <th width="50" align="center" >VHNO</th>
          <th width="90">A/C</th>
          <th width="210">DESCRIPTION</th>
          <th width="38">DEBIT</th>
          <th width="38">CREDIT</th>
          <th width="55">BALANCE</th>
          <th width="8">PARTY</th>
            </thead>
          
          <tbody>
            <tr> 
            <td></td>
            <td></td>
            <td></td>
            <td>By Balance Brought Forward</td>
            <td><div align="right"></div></td>
            <td><div align="right"></div></td>
            <td class="text-danger text-end"><div align="right">{{number_format($sql[0]->Balance)}}</div></td>
             <td>
               

             </td>
           </tr>
          @foreach ($journal as $key =>$value)
            <?php 


$party = DB::table('party')->where('PartyID',$value->PartyID)->  first();

   ?>
           <tr>
           <td class="text-center">{{dateformatshort($value->Date)}}</td>
           <td class="text-center">{{ substr($value->VHNO, 0, 2) . '-' . substr($value->VHNO, 2) }}</td>
           <td class="text-center">{{$value->ChartOfAccountName}}</td>
           <td >{{$value->Narration}}-{!! $party ? "<span style='font-style: italic;font-weight: bolder;'>" . e($party->PartyName) . "</span>" : '' !!}</td>
           <td class="text-end"><div> 
             <div align="right">{{($value->Dr==0) ? '' : number_format($value->Dr)}}</div>
           </div></td>
           <td class="text-end"><div> 
             <div align="right">{{($value->Cr==0) ? '' : number_format($value->Cr)}}</div>
           </div></td>
              <td class="text-end">
               



                <div align="right">
                  <?php 

if(!isset($balance)) { 

             $balance  =  $sql[0]->Balance + ($value->Dr-$value->Cr);
             $DrTotal = $DrTotal+$value->Dr;
             $CrTotal = $CrTotal+$value->Cr;
             echo number_format($balance);


}
else
{
  $balance = $balance + ($value->Dr-$value->Cr);
  $DrTotal = $DrTotal+$value->Dr;
             $CrTotal = $CrTotal+$value->Cr;
   echo number_format($balance);
}
              ?>
             {{($balance>0) ? "DR" : "CR"}} </div></td>
           <td class="text-center"><div align="center">{{$value->PartyID}}</div></td>
            </tr>
           @endforeach   
          <tr  class="table-active">
              
           <td></td>
           <td></td>
           <td bgcolor="#CCCCCC"><strong>TOTAL</strong></td>
            <td bgcolor="#CCCCCC" class="text-end"></td>
           <td bgcolor="#CCCCCC" class="text-end fw-bolder"><div align="right"><strong>{{number_format($DrTotal)}}</strong></div></td>
           <td bgcolor="#CCCCCC" class="text-end fw-bolder"><div align="right"><strong>{{number_format($CrTotal)}}</strong></div></td>
            
            <td bgcolor="#CCCCCC" class="text-end fw-bolder"> <div align="right"><strong>{{ number_format($balance)}} {{($balance>0) ? "DR" : "CR"}}</strong></div></td>
            <td class="text-end"></td>
           </tr>
           </tbody>
  </table>
           @else
             <p class=" text-danger">No data found</p>
           @endif 
</div>
</body>

 
 

</html>