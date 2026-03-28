<?php

namespace App\Http\Controllers;
use Carbon\Carbon;
use Illuminate\Validation\Rule;

use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendMail;

// for excel export
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
// end for excel export
  
use Session;
use DB;
use URL;
use Image;
use Excel;
use File;
use PDF;


class PaymentReceived extends Controller
{
    
 


    public function __construct()
    {
      

      $company = DB::table('company')->get();

      session::put('CompanyName',$company[0]->Name);

    }

    

    public function Payment()
{   $pagetitle = 'Payment';
    

 $payment = DB::table('v_payment')->get();
  
     return view ('payment_received.payment',compact('payment','pagetitle')); 
}
public function ajax_payment(Request $request)
    {
       session::put('menu','Vouchers');     
           $pagetitle='Vouchers';
        if ($request->ajax()) {
            $data = DB::table('v_payment')->orderBy('PaymentMasterID')->get();
            return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function($row){
 // if you want to use direct link instead of dropdown use this line below
// <a href="javascript:void(0)"  onclick="edit_data('.$row->customer_id.')" >Edit</a> | <a href="javascript:void(0)"  onclick="del_data('.$row->customer_id.')"  >Delete</a>
                           $btn = ' 
 
                       <div class="d-flex align-items-center col-actions">
                     
 
<a href="'.URL('/PaymentViewPDF/'.$row->PaymentMasterID).'" target="_blank"><i class="font-size-18 mdi mdi-file-pdf align-middle me-1 text-secondary"></i></a> 
<a href="'.URL('/PaymentEdit/'.$row->PaymentMasterID).'"><i class="font-size-18 mdi mdi-pencil align-middle me-1 text-secondary"></i></a> 
                         

  <a href="javascript:void(0)" onclick="delete_confirm2(\'PaymentDelete\',' . $row->PaymentMasterID . ')" ><i class="font-size-18 bx bx-trash align-middle me-1 text-secondary"></i></a>
                          
 
                      
                       </div>';
     
//class="edit btn btn-primary btn-sm"
     // <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-eye"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                            return $btn;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
 
        }
      
        return view('payment_received.payment','pagetitle');
    }
public function PaymentCreate()
{  

  


     $pagetitle='Create Payment';
    $party = DB::table('party')->get();
    $chartofacc = DB::table('chartofaccount')->whereIn('Category',['CASH','BANK','CARD'])->get();
    $payment_mode = DB::table('payment_mode')->get();
    $payment = DB::table('payment_master')->select(DB::raw('ifnull(max(PaymentMasterID)+1,1) as PaymentMasterID'))->get();

     return view ('payment_received.payment_create',compact('chartofacc','party','pagetitle','payment','payment_mode')); 
}
 
  public  function Ajax_PartyInvoices($id)
     {
          
        
 
 
     $party = DB::table('party')->get();

 

     $payment_mode = DB::table('payment_mode')->get();
     

     $invoice_balance = DB::table('v_invoice_balance')->where('PartyID',$id)->where('BALANCE','>',0)->get();

     $invoice_party_balance = DB::table('v_invoice_party_balance')->where('PartyID',$id)->get();

 
  return view('payment_received.ajax_party_invoice',compact('party','payment_mode','invoice_balance','invoice_party_balance'));
               // return response()->json(['success'=>'Got Simple Ajax Request.']);
    
     } 



  


public function PaymentSave(request $request)
{   


   // dd($request->all());
    // $employee = DB::table('employee')->get();
     // return view (''); 
             // $request->PaymentDate=dateformatpc( $request->PaymentDate);

             


 if ($request->hasfile('UploadSlip'))
                {
          
             $this->validate($request, [

                   // 'file' => 'required|mimes:jpeg,png,jpg,gif,svg,xlsx,pdf|max:1000',
                     'UploadSlip' => 'image|mimes:jpeg,png,jpg,gif,pdf,doc,docx',

                ] );




             $file = $request->file('UploadSlip');
             $input['filename'] = time().'.'.$file->extension();
            
             $destinationPath = public_path('/uploads');

             $file->move($destinationPath, $input['filename']);
           
                // $destinationPath = public_path('/images');
                // $image->move($destinationPath, $input['imagename']);

               // $input['filename']===========is final data in it.
              

            $payment_master = array
          (
            'PaymentMasterID' => $request->PaymentMasterID, 
            'PartyID' => $request->PartyID, 
            'PaymentAmount' => $request->PaymentAmount, 
            'PaymentDate' => $request->PaymentDate, 
            'PaymentMode' => $request->PaymentMode, 
            'ChartOfAccountID' => $request->ChartOfAccountID, 
            'ReferenceNo' => $request->ReferenceNo, 
            'Notes' => $request->Notes, 
            'File' => $input['filename'], 
          );

              

            }
            
                else
            {
                 
                $payment_master = array
          (
            'PaymentMasterID' => $request->PaymentMasterID, 
            'PartyID' => $request->PartyID, 
            'PaymentAmount' => $request->PaymentAmount, 
            'PaymentDate' => $request->PaymentDate, 
            'PaymentMode' => $request->PaymentMode, 
            'ChartOfAccountID' => $request->ChartOfAccountID, 
            'ReferenceNo' => $request->ReferenceNo, 
            'Notes' => $request->Notes, 
            );


            }
            // end of if else used for to  check file uploaded or not

$id= DB::table('payment_master')->insertGetId($payment_master);

if($request->input('PaymentMode')=='Cash')
{
// $PaymentMode = '110101'; //Cash in hand
$JournalType = 'CP';
}
elseif ($request->input('PaymentMode')=='Credit Card') {

// $PaymentMode = '110250'; //Credit Card ACCOUNT.
$JournalType = 'CC';
}
else
{
// $PaymentMode = '110201'; //ENBD BANK
$JournalType = 'BP';
}


//  start for item array from invoice
  for ($i = 0; $i < count($request->InvoiceMasterID); $i++) {
 
 
         if($request->Amount[$i] > 0) {


         $payment_detail = array
                  (
                    'PaymentMasterID' => $request->PaymentMasterID, 
                    'PaymentDate' => $request->PaymentDate, 
                    'InvoiceMasterID' => $request->InvoiceMasterID[$i], 
                    'Payment' => $request->Amount[$i], 
                    
                    
                  );          



   $id= DB::table('payment_detail')->insertGetId($payment_detail);


// payment of invoice

// payment received 


//bank debit
$bank_cash = array(
'VHNO' => 'PAY-'.$request->input('PaymentMasterID'),
 'ChartOfAccountID' => $request->ChartOfAccountID,   // Cash / bank / credit card
'JournalType' => $JournalType,
'PartyID' => $request->input('PartyID'),
'InvoiceMasterID' => $request->InvoiceMasterID[$i],
'PaymentMasterID' => $request->PaymentMasterID, 
'Date' => $request->PaymentDate,

'Dr' => $request->Amount[$i],
'Narration' => 'Payment made with payment refno ' . $request->PaymentMasterID . ' '.$request->ReferenceNo,
'Trace' => 514
);
$journal_entry= DB::table('journal')->insertGetId($bank_cash);

// A/R credit
$ar_payment = array(
'VHNO' => 'PAY-'.$request->input('PaymentMasterID'),
 'ChartOfAccountID' => 110400,  // AR Customer
 'JournalType' => $JournalType,
'PartyID' => $request->input('PartyID'),
'InvoiceMasterID' => $request->InvoiceMasterID[$i],
'PaymentMasterID' => $request->PaymentMasterID, 
'Date' => $request->PaymentDate,
'Cr' => $request->Amount[$i],
'Narration' => 'Payment made with payment refno ' . $request->PaymentMasterID . ' '.$request->ReferenceNo,
'Trace' => 515
);

$journal_entry= DB::table('journal')->insertGetId($ar_payment);
// end payment received

// end of invoice payment


        


        }
}



return redirect('Payment')->with('error','Saved Successfully')->with('class','success');



}



public function PaymentDelete($id)
{

  
$id1 = DB::table('payment_master')->where('PaymentMasterID',$id)->delete();

$id2 = DB::table('payment_detail')->where('PaymentMasterID',$id)->delete();
$id3 = DB::table('journal')->where('VHNO','PAY-'.$id)->delete();

return redirect('Payment')->with('error','Deleted Successfully')->with('class','success');
  
}



public function PaymentViewPDF($id)
{   
  $pagetitle='Payment Made';
    $company = DB::table('company')->get();
 
    $payment_master = DB::table('v_payment')->where('PaymentMasterID',$id)->get();
    $payment_summary = DB::table('v_payment_summary')
       ->where('PaymentMasterID',$id)->get();

       $v_payment_detail = DB::table('v_payment_detail')->where('PaymentMasterID',$id)->get();


       
return view('payment_received.payment_view_pdf',compact('payment_summary','pagetitle','company','payment_master','v_payment_detail'));
      //return $pdf->download('pdfview.pdf');
        $pdf->setpaper('A4', 'portiate');
          return $pdf->stream();
}



public function PaymentEdit($id)
{  

  


     $pagetitle='Update Payment';
    $party = DB::table('party')->get();
    $chartofacc = DB::table('v_chartofaccount_mini')->get();
    $payment_mode = DB::table('payment_mode')->get();
    $payment = DB::table('payment_master')->select(DB::raw('ifnull(max(PaymentMasterID)+1,1) as PaymentMasterID'))->get();

    $payment_master = DB::table('payment_master')->where('PaymentMasterID', $id)->get();
    $payment_detail = DB::table('v_payment_detail')->where('PaymentMasterID', $id)->get();

     return view ('payment_received.payment_edit',compact('chartofacc','party','pagetitle','payment','payment_mode','payment_master','payment_detail')); 
}


public function PaymentUpdate(request $request)
{   


  // dd($request->all());
    // $employee = DB::table('employee')->get();
     // return view (''); 
             // $request->PaymentDate=dateformatpc( $request->PaymentDate);

             


 if ($request->hasfile('UploadSlip'))
                {
          
             $this->validate($request, [

                   // 'file' => 'required|mimes:jpeg,png,jpg,gif,svg,xlsx,pdf|max:1000',
                     'UploadSlip' => 'image|mimes:jpeg,png,jpg,gif,pdf,doc,docx',

                ] );




             $file = $request->file('UploadSlip');
             $input['filename'] = time().'.'.$file->extension();
            
             $destinationPath = public_path('/uploads');

             $file->move($destinationPath, $input['filename']);
           
                // $destinationPath = public_path('/images');
                // $image->move($destinationPath, $input['imagename']);

               // $input['filename']===========is final data in it.
              

            $payment_master = array
          (
             
            'PartyID' => $request->PartyID, 
            'PaymentAmount' => $request->PaymentAmount, 
            'PaymentDate' => $request->PaymentDate, 
            'PaymentMode' => $request->PaymentMode, 
            'ChartOfAccountID' => $request->ChartOfAccountID, 
            'ReferenceNo' => $request->ReferenceNo, 
            'Notes' => $request->Notes, 
            'File' => $input['filename'], 
          );

              

            }
            
                else
            {
                 
                $payment_master = array
          (
           
            'PartyID' => $request->PartyID, 
            'PaymentAmount' => $request->PaymentAmount, 
            'PaymentDate' => $request->PaymentDate, 
            'PaymentMode' => $request->PaymentMode, 
            'ChartOfAccountID' => $request->ChartOfAccountID, 
            'ReferenceNo' => $request->ReferenceNo, 
            'Notes' => $request->Notes, 
            );


            }
            // end of if else used for to  check file uploaded or not

  DB::table('payment_master')->where('PaymentMasterID',$request->PaymentMasterID)->update($payment_master);
 
// delete detail payment record from payment detail and journal
   
DB::table('payment_detail')->where('PaymentMasterID',$request->PaymentMasterID)->delete();
DB::table('journal')->where('PaymentMasterID',$request->PaymentMasterID)->delete();
   
if($request->input('PaymentMode')=='Cash')
{
$PaymentMode = '110101'; //Cash in hand
$JournalType = 'CP';
}
elseif ($request->input('PaymentMode')=='Credit Card') {

$PaymentMode = '110250'; //Credit Card ACCOUNT.
$JournalType = 'CC';
}
else
{
$PaymentMode = '110201'; //ENBD BANK
$JournalType = 'BP';
}


//  start for item array from invoice
  for ($i = 0; $i < count($request->InvoiceMasterID); $i++) {
 
 
         if($request->Amount[$i] > 0) {


         $payment_detail = array
                  (
                    'PaymentMasterID' => $request->PaymentMasterID, 
                    'PaymentDate' => $request->PaymentDate, 
                    'InvoiceMasterID' => $request->InvoiceMasterID[$i], 
                    'Payment' => $request->Amount[$i], 
                      
                  );          



   $id= DB::table('payment_detail')->insertGetId($payment_detail);


// payment of invoice

// payment received 


//bank debit
$bank_cash = array(
'VHNO' => 'PAY-'.$request->input('PaymentMasterID'),
'ChartOfAccountID' => $PaymentMode,   // Cash / bank / credit card
'JournalType' => $JournalType,
'PartyID' => $request->input('PartyID'),
'InvoiceMasterID' => $request->InvoiceMasterID[$i],
'PaymentMasterID' => $request->PaymentMasterID, 
'Date' => $request->PaymentDate,

'Dr' => $request->Amount[$i],
'Narration' => 'Payment made with payment refno ' . $request->PaymentMasterID . '',
'Trace' => 514
);
$journal_entry= DB::table('journal')->insertGetId($bank_cash);

// A/R credit
$ar_payment = array(
'VHNO' => 'PAY-'.$request->input('PaymentMasterID'),
'ChartOfAccountID' => 110400,  // AR Customer
'JournalType' => $JournalType,
'PartyID' => $request->input('PartyID'),
'InvoiceMasterID' => $request->InvoiceMasterID[$i],
'PaymentMasterID' => $request->PaymentMasterID, 
'Date' => $request->PaymentDate,
'Cr' => $request->Amount[$i],
'Narration' => 'Payment made with payment refno ' . $request->PaymentMasterID . '',
'Trace' => 515
);

$journal_entry= DB::table('journal')->insertGetId($ar_payment);
// end payment received

// end of invoice payment

  }
}



return redirect('Payment')->with('error','Updated Successfully')->with('class','success');



}





}
