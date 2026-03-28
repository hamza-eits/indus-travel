<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>{{$pagetitle}}</title>
 <style type="text/css">
    /* Add Calibri font to the styles */
    body, td, th {
      font-size: 10px;
      font-family: 'Calibri', sans-serif;
    }
    .style1 {
      font-size: 18px;
      font-weight: bold;
      font-family: 'Calibri', sans-serif;
    }

           @page {
                
                
                margin-left: 0.4cm;
                margin-right: 0.4cm;
            }


  body {
                margin-top: 0.3cm;
                
                margin-bottom: 0.3cm;
            }

      header {
                position: fixed;
                top: -40px;
                left: 0px;
                right: 0px;
                height: 40px;
                font-size: 20px !important;
                 text-align: center;
             /*border-bottom: 1px solid black;*/
                 font-size: 11px !important;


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

    </style>
 <body>

  <?php $company = DB::table('company')->first(); ?>

    <header >
           <div class="header-title" style="font-size: 14px;">  {{$company->Name}}</div>
 <div align="center">{{$party[0]->PartyID}} - {{$party[0]->PartyName}} </div>
 <div align="center">{{dateformatman2(request()->StartDate)}} - {{dateformatman2(request()->EndDate)}}
        </header>

        <footer>
{{$company->Address}}<br>
{{$company->Contact}} - {{$company->Mobile}} <br>
{{$company->Email}} - {{$company->Website}}
         
        </footer>



    </div>
 
        <p>
          <?php 
            $DrTotal=0;
            $CrTotal=0;
          
		       ?>
          @if(count($journal)>0) </p>
      <main>
          <table width="100%" border="1" align="center" cellpadding="3" style="border-collapse: collapse;">
          <thead><tr>
           <th bgcolor="#CCCCCC" width="3%" ><div align="center">DATE</div></th>
          <th bgcolor="#CCCCCC"  width="8%"   ><div align="center">V.NO</div></th>

          <th bgcolor="#CCCCCC"  width="15%"  ><div align="center">NAME </div></th>

          <th bgcolor="#CCCCCC"  width="7%"  ><div align="center">PNR Ticket / <BR>PASSPORT</div></th>
          
          <th bgcolor="#CCCCCC"  width="7%"  ><div align="center">SECTOR</div></th>
          <th bgcolor="#CCCCCC"  width="7%"  ><div align="center">BILL/DR</div></th>
          <th bgcolor="#CCCCCC"  width="5%"  ><div align="center">RECEIPT/CR</div></th>
          <th bgcolor="#CCCCCC"  width="11%"  ><div align="center">Balance</div></th>
           </tr>
          </thead>
          <tbody>
            <tr style="color: red; font-weight: bolder;"> 
  
            
  
            <td colspan="7" align="center" >OPENING BALANCE</td>
  
             <td  ><div align="right">{{number_format($sql[0]->Balance)}}</div></td>
      </tr>
          @foreach ($journal as $key =>$value)

          
           <tr>
            <td valign="top"  ><div align="center">{{dateformatman($value->Date)}}</div></td>
           <td valign="top"  ><div align="center">{{ substr($value->VHNO, 0, 2) . '-' . substr($value->VHNO, 2) }}
</div></td>

           <td valign="top" >{{$value->Narration}}
            
             
{{$value->PaxName}}<br>
           </td>

           <td valign="top" >
             

             
{{$value->PNR}}
           

           </td>
 


            <td valign="top" >
             
              
{{$value->Sector}}
 

           </td>

           <td valign="top"  > <div align="right">{{($value->Dr==0) ? '' : number_format($value->Dr)}}</div></td>
           <td valign="top"  > <div align="right">{{($value->Cr==0) ? '' : number_format($value->Cr)}}</div></td>
           <td valign="top"  >
               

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
           </tr>
            </tbody>
           @endforeach   
             <tfoot>
          <tr  class="table-active" bgcolor="#CCCCCC" style="font-weight: bolder;">
              
           <td></td>
            <td></td>
           <td>TOTAL</td>
            <td  ></td>
            <td  ></td>
           <td  ><div align="right">{{number_format($DrTotal)}}</div></td>
           <td  ><div align="right">{{number_format($CrTotal)}}</div></td>
           <td  ><div align="right">{{number_format($balance)}}{{($balance>0) ? " DR" : " CR"}}</div></td>
            
           </tr>
          </tfoot>
</table>
           @else
             <p class=" text-danger">No data found</p>
           @endif

             <p style="font-size:10px;">Developed by: <strong>Extensive IT Services, Dubai</strong> <Br>
    WhatsApp/Cell : +971 50 548 5478 <!-- / +92 332 5779595 --> <br>
    <!-- For Technical Support : 092 334 904 7993<br> -->
  Email: info@eits.ae</p>


      </main>
		   
		         <script type="text/php"> 
    
    if (isset($pdf)) { 
     //Shows number center-bottom of A4 page with $x,$y values
        $x = 780;  //X-axis i.e. vertical position 
        $y = 30; //Y-axis horizontal position
        $text = "Page {PAGE_NUM} of {PAGE_COUNT}";  //format of display message
        $font =  $fontMetrics->get_font("helvetica", "normal");
        $size = 9;
        $color = array(0,0,0);
        $word_space = 0.0;  //  default
        $char_space = 0.0;  //  default
        $angle = 0.0;   //  default
        $pdf->page_text($x, $y, $text, $font, $size, $color, $word_space, $char_space, $angle);
    }
    
    </script> 
</body>
</html>