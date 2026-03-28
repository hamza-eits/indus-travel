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
use Illuminate\Support\Facades\Validator;  
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;

 
use URL;
use Image;
use Excel;
use File;
use PDF;
use DateTime;

use Illuminate\Support\Arr;

class Accounts extends Controller
{
    
 


    public function __construct()
    {
      


      $company = DB::table('company')->get();

      session::put('CompanyName',$company[0]->Name);

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */


    public function CheckUserRole1($userid,$tablename,$action)
      {
       // $allow= check_role(session::get('UserID'),'Petty Cash','List');

       $allow = DB::table('user_role')->where('UserID',$userid)
                    ->where('Table',$tablename)
                    ->where('Action',$action)
                    ->get();


           if($allow[0]->Allow=='N')
           {
             return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
           }
      
    }


    public function Login(Request $request)
    {

$url = $request->fullUrl();
    $config = json_decode(file_get_contents('https://xtbooks.app/saas.json'), true);
    $apiUrl = $config['api_base_url'];
    
    $token = "w5vHYMb5qeImA6QRuSLLWD8D1B4qUqGo";

    $response = \Illuminate\Support\Facades\Http::get($apiUrl, [
        'database_name' => env('DB_DATABASE'),
        'url' => $url,
        'client_token' => $token,
    ]);

$company = DB::table('company')->get();
      // Encrypt the message 'Hello, Universe'.
// $encrypted = Crypt::encrypt('Hello, Universe');
// echo $encrypted;
// echo "<br>";

// // Decrypt the $encrypted message.
// $message   = Crypt::decrypt($encrypted);

// echo $message;
//         die;
        return view ('login_1.login',compact('company'));
    }

   public function UserVerify(request $request)
  {
    //

    // dd($request->all());


     $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:2'
        ]);



    $input = $request->only(['email', 'password']);



    $username = $input['email'];
    $password =  $input['password'];

    $data = DB::table('user')->where('Email', '=', $username)
      ->where('Password', '=', $password)
      ->where('Active', '=', 'Yes')
      ->get();



        
     
    if (count($data) > 0) {
      Session::put('FullName', $data[0]->FullName);
      Session::put('UserID', $data[0]->UserID);
      Session::put('Email', $data[0]->Email);
      Session::put('UserType', $data[0]->UserType);
      Session::put('Type', $data[0]->UserType);
    

if($data[0]->UserType=='Admin' )
{
$url = URL('/Dashboard');
}
if($data[0]->UserType=='Saleman')
{
$url = URL('/SalemanDashboard');
}


           return response()->json([
                'success' => true,
                'message' => 'Welcome to Admin Panel',
                'url' => $url
            ]);


    } else {

      

           return response()->json([
                'success' => false,
                'message' => 'Email or password is invalid'
            ]);
    }

    // for staff login


  




  }


  public  function PettyCash()
    {


      session::put('menu','PettyCash'); 
           
       $pagetitle='Petty Cash';

      ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
      $allow= check_role(session::get('UserID'),'Petty Cash','List');  
      if($allow[0]->Allow=='N')
      {
      return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
      }
      ////////////////////////////END SCRIPT ////////////////////////////////////////////////

    return view ('pettycash',compact('pagetitle'))->with('error', 'Logout Successfully.')->with('class','success');


    }



public function ajax_pettycash(Request $request)
    {
       session::put('menu','PettyCash');     
           $pagetitle='Petty Cash';
        if ($request->ajax()) {
            $data = DB::table('v_pettycash_master')->orderBy('PettyMstID')->get();
            return Datatables::of($data)
                    ->addIndexColumn()

                    ->addColumn('action', function($row){
                   $btn = ' 
                   
                       <div class="d-flex align-items-center col-actions">
                      
<a href="'.URL('/PettyCashEdit/'.$row->PettyMstID).'"><i class="bx bx-pencil align-middle me-1 text-secondary"></i></a> 
<a href="'.URL('/PettyCashDelete/'.$row->PettyMstID).'"><i class="bx bx-trash align-middle me-1 text-secondary"></i></a> 
                        
</div>';
     

                            return $btn;
                    })
                    ->rawColumns(['action'])
                    ->make(true);


        }
      
        return view('invoice','pagetitle');
    }



public  function PettyCashCreate()
    {

          ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
      $allow= check_role(session::get('UserID'),'Petty Cash','Create');  
      if($allow[0]->Allow=='N')
      {
      return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
      }
      ////////////////////////////END SCRIPT ////////////////////////////////////////////////
           session::put('menu','PettyCash');     
           $pagetitle='Petty Cash';
           $voucher_type = DB::table('voucher_type')->get();  
           $items = DB::table('item')->get();  
           $chartofaccount = DB::table('chartofaccount')->where('Category','CASH')->get();  
           $chartofaccount1 = DB::table('chartofaccount')->where('Level',3)->get();  
           $supplier = DB::table('supplier')->get();  
           $vhno = DB::table('invoice_master')->select(DB::raw('max(InvoiceMasterID)+1 as VHNO'))->get();  
 
 
 
    return view ('pettycash_create',compact('voucher_type','items','supplier','vhno','pagetitle','chartofaccount','chartofaccount1'))->with('error', 'Logout Successfully.')->with('class','success');
    }



 public  function PettyCashSave(request $request)
    {

   ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
      $allow= check_role(session::get('UserID'),'Petty Cash','Create');  
      if($allow[0]->Allow=='N')
      {
      return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
      }
      ////////////////////////////END SCRIPT ////////////////////////////////////////////////

 
 // dd($request->all());
      $invoice_mst = array(
              'PettyVoucher' => $request->input('Voucher'), 
              'ChOfAcc' => $request->input('ChartOfAcc'), 
              'Date' => $request->input('Date'), 
              'Narration' => $request->input('Narration_mst'), 
              'Credit'=> $request->input('TotalDebit'), 
              

      );

       // dd($invoice_mst);

      // $id= DB::table('')->insertGetId($data);
      
       $id= DB::table('pettycash_master')->insertGetId($invoice_mst);





  for ($i = 0; $i < count($request->ChartOfAcc2); $i++) {
      $invoice_det = array (
        'PettyMstID' => $id, 
        'PettyVoucher' => $request->input('Voucher'), 
         'Date' =>  $request->input('Date'), 
        'ChOfAcc' => $request->ChartOfAcc2[$i],
        'Narration' => $request->Narration[$i],
        'Invoice' => $request->Invoice[$i],
        'RefNo' => $request->RefNo[$i],
        'Debit' => $request->Debit[$i],
        'FromChOfAcc' => $request->input('ChartOfAcc'), 

      
         
        
    );


// dd($invoice_det);  

$iddd= DB::table('pettycash_detail')->insert($invoice_det);


      }

 
  
                
    
    return redirect('PettyCash')->with('error','Record Saved')->with('class','success');
    
    }


   
    public  function PettyCashEdit($id)
    {


         ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
      $allow= check_role(session::get('UserID'),'Petty Cash','Update');  
      if($allow[0]->Allow=='N')
      {
      return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
      }
      ////////////////////////////END SCRIPT ////////////////////////////////////////////////



           session::put('menu','PettyCash');     
           $pagetitle='Petty Cash';
            $chartofaccount = DB::table('chartofaccount')->where('Category','CASH')->get();  
            $chartofaccount1 = DB::table('chartofaccount')->where('Level','3')->get();  
            $pettycash_master = DB::table('pettycash_master')->where('PettyMstID',$id)->get();  
           $pettycash_detail = DB::table('pettycash_detail')->where('PettyMstID',$id)->get();  
 
  
 
    return view ('pettycash_edit',compact('chartofaccount','chartofaccount1','pettycash_master','pettycash_detail','pagetitle'));
    }




 
public  function PettyCashUpdate(request $request)
    {


   ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
      $allow= check_role(session::get('UserID'),'Petty Cash','Update');  
      if($allow[0]->Allow=='N')
      {
      return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
      }
      ////////////////////////////END SCRIPT ////////////////////////////////////////////////

 
  // dd($request->all());
      $invoice_mst = array(
               'PettyVoucher' => $request->input('PettyVoucher'), 
               'ChOfAcc' => $request->input('ChartOfAcc'), 
              'Date' => $request->input('Date'), 
              'Narration' => $request->input('Narration_mst'), 
              'Credit'=> $request->input('TotalDebit'), 
              

      );

       // dd($invoice_mst);

      // $id= DB::table('')->insertGetId($data);
      
       $id= DB::table('pettycash_master')->where('PettyMstID',$request->input('PettyMstID'))->update($invoice_mst);




$id = DB::table('pettycash_detail')->where('PettyMstID',$request->input('PettyMstID'))->delete();



  for ($i = 0; $i < count($request->ChartOfAcc2); $i++) {
      $invoice_det = array (
        'PettyMstID' => $request->input('PettyMstID'), 
        'PettyVoucher' => $request->input('PettyVoucher'), 
         'Date' =>  $request->input('Date'), 
        'ChOfAcc' => $request->ChartOfAcc2[$i],
        'Narration' => $request->Narration[$i],
        'Invoice' => $request->Invoice[$i],
        'RefNo' => $request->RefNo[$i],
        'Debit' => $request->Debit[$i],
         'FromChOfAcc' => $request->input('ChartOfAcc'), 

      
         
        
    );


 // dd($invoice_det);  

$idd= DB::table('pettycash_detail')->where('PettyMstID',$request->input('Voucher'))->insert($invoice_det);


      }

 
  
                
    
    return redirect('PettyCash')->with('error','Record Updated')->with('class','success');
    
    }



    // petty udate end 

public function PettyCashDelete($id)
{   
    
    
    $id = DB::table('pettycash_master')->where('PettyMstID',$id)->delete();
    $id1 = DB::table('pettycash_detail')->where('PettyMstID',$id)->delete();
    
    return redirect('PettyCash')->with('error','Record Deleted')->with('class','success');
}

// visa start

 public  function Visa()
    {


      session::put('menu','PettyCash'); 
           
       $pagetitle='Visa';

      ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
      $allow= check_role(session::get('UserID'),'Petty Cash','List');  
      if($allow[0]->Allow=='N')
      {
      return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
      }
      ////////////////////////////END SCRIPT ////////////////////////////////////////////////

    return view ('visa',compact('pagetitle'))->with('error', 'Logout Successfully.')->with('class','success');


    }


public function ajax_visa(Request $request)
    {
       session::put('menu','PettyCash');     
        
           $pagetitle='Petty Cash';

        if ($request->ajax()) {
            $data = DB::table('v_visa')->get();
            return Datatables::of($data)
                    ->addIndexColumn()

                    ->addColumn('action', function($row){
                   $btn = ' 
                   
                       <div class="d-flex align-items-center col-actions">
                      
<a href="'.URL('/VisaEdit/'.$row->VisaID).'"><i class="bx bx-pencil align-middle me-1 text-secondary"></i></a> 
<a href="'.URL('/VisaDelete/'.$row->VisaID).'"><i class="bx bx-trash align-middle me-1 text-secondary"></i></a> 
                        
</div>';
     

                            return $btn;
                    })
                    ->rawColumns(['action'])
                    ->make(true);


        }
      
        return view('visa','pagetitle');
    }


public  function VisaCreate()
    {

          ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
      $allow= check_role(session::get('UserID'),'Petty Cash','Create');  
      if($allow[0]->Allow=='N')
      {
      return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
      }
      ////////////////////////////END SCRIPT ////////////////////////////////////////////////
           session::put('menu','PettyCash');     
           $pagetitle='VISA Detail';
           
           
           $party = DB::table('party')->get();
           $supplier = DB::table('v_party1')->get();  
           
 
 
 
    return view ('visa_create',compact('supplier','pagetitle','party'));
    }




 public  function VisaSave(request $request)
    {
 
   ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
      $allow= check_role(session::get('UserID'),'Petty Cash','Create');  
      if($allow[0]->Allow=='N')
      {
      return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
      }
      ////////////////////////////END SCRIPT ////////////////////////////////////////////////

 
      $data = array(
              'VisaNo' => $request->input('VisaNo'), 
              'Date' => dateformatpc($request->input('Date')), 
              'DueDate' => dateformatpc($request->input('DueDate')), 
              'PassangerName' => $request->input('PassangerName'), 
              'SupplierID' => $request->input('SupplierID'), 
              'PartyID' => $request->input('PartyID'), 
              'Nationality' => $request->input('Nationality'), 
              
              

      );
 
 
      
       $id= DB::table('visa')->insertGetId($data);

 

 
    return redirect('Visa')->with('error','Record Saved')->with('class','success');
    
    }

 public  function VisaEdit($id)
    {


         ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
      $allow= check_role(session::get('UserID'),'Petty Cash','Update');  
      if($allow[0]->Allow=='N')
      {
      return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
      }
      ////////////////////////////END SCRIPT ////////////////////////////////////////////////

           session::put('menu','Visa');     

           $pagetitle='Visa';

           $visa = DB::table('visa')->where('VisaID',$id)->get();  
           $party = DB::table('party')->get();
           $supplier = DB::table('v_party1')->get(); 
  
 
    return view ('visa_edit',compact('visa','pagetitle','party','supplier'));
    }




 
public  function VisaUpdate(request $request)
    {


   ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
      $allow= check_role(session::get('UserID'),'Petty Cash','Update');  
      if($allow[0]->Allow=='N')
      {
      return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
      }
      ////////////////////////////END SCRIPT ////////////////////////////////////////////////

 
   $data = array(
              'VisaNo' => $request->input('VisaNo'), 
              'Date' => dateformatpc($request->input('Date')), 
              'DueDate' => dateformatpc($request->input('DueDate')), 
              'PassangerName' => $request->input('PassangerName'), 
              'SupplierID' => $request->input('SupplierID'), 
              'PartyID' => $request->input('PartyID'), 
              'Nationality' => $request->input('Nationality'), 
              
              

      );
 

       // dd($invoice_mst);

      // $id= DB::table('')->insertGetId($data);
      
  $id= DB::table('visa')->where('VisaID',$request->input('VisaID'))->update($data);



               
    return redirect('Visa')->with('error','Record Updated')->with('class','success');
    
    }


public function VisaDelete ($id)
{

  $id = DB::table('visa')->where('VisaID',$id)->delete();
  
  return redirect('Visa')->with('error','Deleted Successfully')->with('class','success');
    
}


  public  function VisaExpiryList()
    {
                
      $pagetitle='Visa Expiry';






$visaexpirylist = DB::table('v_visa')->where('DueDate','<',Carbon::now()->addDays(7))->get();

    return view ('visa_expiry_list',compact('visaexpirylist','pagetitle'));
    }


// visa end






   public  function JV()
    {
           session::put('menu','Vouchers');     
           $pagetitle='Vouchers';

           $voucher_type = DB::table('voucher_type')->where('VoucherCode','JV')->get();  
          

           $chartofaccount=DB::table('chartofaccount')->where('Level',3)->get();



           $supplier = DB::table('supplier')->get();  
            $party = DB::table('v_party')->get();  
           $vhno = DB::table('invoice_master')->select(DB::raw('max(InvoiceMasterID)+1 as VHNO'))->get();  
 
 
 
    return view ('voucher.jv_create',compact('voucher_type','chartofaccount','supplier','vhno','pagetitle','party'))->with('error', 'Logout Successfully.')->with('class','success');
    }


public function JVSave(request $request )
{
  // Validate the form input
$validator = Validator::make($request->all(), [
 
    'Narration_mst' => 'required', // Validate each Passport
    'Narration.*' => 'required', // Validate each Passport
    'VHDate' => 'required',
    'ChOfAcc.*' => 'required',
    // 'PartyID.*' => 'required',
    
    
    

],
[
  'Narration_mst.required' =>'Main Narration is required',
]);
     

                       
    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => $validator->errors()->first()
        ]);
    }
 
 
 try {
            DB::beginTransaction();
             // your alll  queries here -->

   
   

            $result = explode('-', $request->InvoiceType1);

//       $data = DB::table('voucher_master')
//             ->select( DB::raw('LPAD(IFNULL(MAX(SUBSTR(Voucher,7)),0)+1,4,0) as vhno'))
//             ->where ('VoucherCodeID',7)
//              ->get();        


//  $date = $request->VHDate;
// $dateObject = new DateTime($date);
// $formattedDate = $dateObject->format('ym');


// $vhno='JV'.$formattedDate.$data[0]->vhno;





                $data = DB::table('voucher_master')
    ->select(DB::raw('COALESCE(MAX(CAST(SUBSTRING_INDEX(Voucher, "-", -1) AS UNSIGNED)), 0) + 1 AS vhno'))
    ->where('VoucherCodeID', 7)
    ->get();       
 $date = $request->VHDate;
$dateObject = new DateTime($date);
$formattedDate = $dateObject->format('ym');


// $vhno=$result[1].$formattedDate.$data[0]->vhno; // long vhno
$vhno='JV-'.$data[0]->vhno;  // short vhno

 





    

  // dd($request->all());
      $voucher_mst = array(
               'VoucherCodeID' => $request->input('VoucherType'), 
               'Voucher' => $vhno, 
               'Narration' => $request->input('Narration_mst'), 
               'Date' => $request->input('VHDate'), 
               

      );
         // dd($invoice_mst);

      // $id= DB::table('')->insertGetId($data);
      
       $VoucherMstID= DB::table('voucher_master')->insertGetId($voucher_mst);


      for ($i = 0; $i < count($request->ChOfAcc); $i++) {



 $voucher_det_dr = array (
        'VoucherMstID' => $VoucherMstID, 
        'Voucher' => $vhno, 
         'Date' =>  $request->input('VHDate'), 
        'ChOfAcc' => $request->ChOfAcc[$i],
         'PartyID' => $request->PartyID[$i],
        'Narration' => $request->Narration[$i],
        'InvoiceNo' => $request->Invoice[$i],
        'RefNo' => $request->RefNo[$i],
        'Debit' => $request->Debit[$i],
        'Credit' => $request->Credit[$i],
 
               
        
    );


$id2= DB::table('voucher_detail')->insert($voucher_det_dr);




      }
      // end for each

 
 
  
             
    
 session()->flash('VoucherMstID', $VoucherMstID);


         // queries end here  -->
    DB::commit();

    // return redirect('Invoice')
    //   ->with('error', 'Invoice Saved')
    //   ->with('class', 'success')
    //   ->with('invoiceMasterID', $InvoiceMasterID);


    session()->flash('VoucherMstID', $VoucherMstID);


         return response()->json([
            'success' => true,
            'message' => 'Voucher No : '.$VoucherMstID.' <br>Saved successfully',
            
            'VoucherMstID' => $VoucherMstID,
            'VoucherNo' => $vhno
        ]);

       
            } catch (\Exception $e) {
                DB::rollBack();

                 return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);

                // return back()->with('error', $e->getMessage())->with('class', 'danger');
            }

             
    
    return redirect('Voucher')->with('error','Record Saved')->with('class','success');



}


 

   public  function Voucher()
    {

         ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
      $allow= check_role(session::get('UserID'),'Voucher','List');  
      if($allow[0]->Allow=='N')
      {
      return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
      }
      ////////////////////////////END SCRIPT ////////////////////////////////////////////////


           session::put('menu','Vouchers');     
           $pagetitle='Vouchers';
           $voucher_type = DB::table('voucher_type')->get();  
           $chartofaccount = DB::table('chartofaccount')->where('L3','!=','L2')->where('L1','!=','L2')->get();  
           $supplier = DB::table('supplier')->get();  
           $vhno = DB::table('invoice_master')->select(DB::raw('max(InvoiceMasterID)+1 as VHNO'))->get();  
 
 
 
    return view ('voucher.voucher',compact('voucher_type','chartofaccount','supplier','vhno','pagetitle'))->with('error', 'Logout Successfully.')->with('class','success');
    }



public function ajax_voucher(Request $request)
  {



    session::put('menu', 'Vouchers');
    $pagetitle = 'Vouchers';
    if ($request->ajax()) {
      
          $query = DB::table('v_voucher');

      // Apply filters if they are present in the request
      // if ($request->has('item_name') && !empty($request->item_name)) {
      //     $query->where('ItemName', 'like', '%' . $request->item_name . '%');
      // }

      if ($request->has('Voucher') && !empty($request->Voucher)) {
        $query->where('Voucher', 'like', '%' . $request->Voucher . '%');
      }
      if ($request->has('VoucherType') && !empty($request->VoucherType)) {
        $query->where('VoucherTypeName', 'like', '%' . $request->VoucherType . '%');
      }

      if ($request->has('startdate') && !empty($request->startdate)) {
        $query->whereDate('Date', '>=', $request->startdate);
      }
      if ($request->has('enddate') && !empty($request->enddate)) {
        $query->whereDate('Date', '<=', $request->enddate);
      }

      $data = $query->orderBy('VoucherMstID')->get();

      return Datatables::of($data)
        ->addIndexColumn()

        ->addColumn('action', function ($row) {
          // if you want to use direct link instead of dropdown use this line below
          // <a href="javascript:void(0)"  onclick="edit_data('.$row->customer_id.')" >Edit</a> | <a href="javascript:void(0)"  onclick="del_data('.$row->customer_id.')"  >Delete</a>

          $btn = ' 
 
                       <div class="d-flex align-items-center col-actions">
                     
 
<a href="' . URL('/VoucherView/' . $row->VoucherMstID) . '"><i class="font-size-18 mdi mdi-eye-outline align-middle me-1 text-secondary"></i></a> 

<a href="' . URL('/VoucherEdit/' . $row->VoucherMstID) . '"><i class="font-size-18 mdi mdi-pencil align-middle me-1 text-secondary"></i></a> 

<a href="javascript:void(0)" onclick="delete_voucher(' . $row->VoucherMstID . ')" ><i class="font-size-18 bx bx-trash align-middle me-1 text-secondary"></i></a>

                       </div>';

          //class="edit btn btn-primary btn-sm"
          // <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-eye"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
          return $btn;
        })
        ->rawColumns(['action'])
        ->make(true);
    }

    return view('invoice', 'pagetitle');
  }



    public  function VoucherCreate($vouchertype)
    {

   ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
      $allow= check_role(session::get('UserID'),'Voucher','Create');  
      if($allow[0]->Allow=='N')
      {
      return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
      }
      ////////////////////////////END SCRIPT ////////////////////////////////////////////////
        


        if($vouchertype=='BR')
        {

$chartofaccount1 = DB::table('chartofaccount')->where('Level',3)
                ->whereIn('Category',['BANK','CARD'])->get();  
        
        }elseif ($vouchertype=='BP') {
          $chartofaccount1 = DB::table('chartofaccount')->where('Level',3)
                ->whereIn('Category',['BANK','CARD'])->get();  
        
        }elseif ($vouchertype=='CR') {
          $chartofaccount1 = DB::table('chartofaccount')->where('Level',3)
                ->whereIn('Category',['CASH'])->get();  
        
        }elseif($vouchertype=='CP'){
 $chartofaccount1 = DB::table('chartofaccount')->where('Level',3)
               ->whereIn('Category',['CASH'])->get();  
        }


           session::put('menu','Vouchers');     
           $pagetitle='Vouchers';


           $voucher_type = DB::table('voucher_type')->where('VoucherCode',$vouchertype)->get();  
           
           $supplier = DB::table('supplier')->get();  
           $party = DB::table('v_party')->get();  
           $vhno = DB::table('invoice_master')->select(DB::raw('max(InvoiceMasterID)+1 as VHNO'))->get();  
 
 $chartofaccount = DB::table('chartofaccount')->where('Level',3)
               ->get();  
 
    return view ('voucher.voucher_create',compact('voucher_type','chartofaccount','chartofaccount1','supplier','vhno','pagetitle','party'))->with('error', 'Logout Successfully.')->with('class','success');
    }



public function VoucherSave(request $request )
{
   
   ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
      $allow= check_role(session::get('UserID'),'Voucher','Create');  
      if($allow[0]->Allow=='N')
      {
      return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
      }
      ////////////////////////////END SCRIPT ////////////////////////////////////////////////


      // Validate the form input
$validator = Validator::make($request->all(), [
 
    'Narration_mst' => 'required', // Validate each Passport
    'Narration.*' => 'required', // Validate each Passport
    'VHDate' => 'required',
    'ChOfAcc.*' => 'required',
    // 'PartyID.*' => 'required',
    
    'Debit.*' => 'required', // Validate each Passport
    

],
[
  'Narration_mst.required' =>'Main Narration is required',
]);
             
                      
    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => $validator->errors()->first()
        ]);
    }
 


    try {
            DB::beginTransaction();
             // your alll  queries here -->

   
   

            $result = explode('-', $request->InvoiceType1);

 
     // $data = DB::table('voucher_master')
     //        ->select( DB::raw('LPAD(IFNULL(MAX(SUBSTR(Voucher,7)),0)+1,4,0) as vhno'))
     //        ->where ('VoucherCodeID',$result[0])
     //         ->get();  



             


                $data = DB::table('voucher_master')
    ->select(DB::raw('COALESCE(MAX(CAST(SUBSTRING_INDEX(Voucher, "-", -1) AS UNSIGNED)), 0) + 1 AS vhno'))
    ->where ('VoucherCodeID',$result[0])
    ->get();  




$date = $request->VHDate;
$dateObject = new DateTime($date);
$formattedDate = $dateObject->format('ym');


// $vhno=$result[1].$formattedDate.$data[0]->vhno; // long vhno
$vhno=$result[1].'-'.$data[0]->vhno;  // short vhno

 


   // dd($request->all());
    $voucher_mst = array(
      'VoucherCodeID' => $request->input('VoucherType'),
      'Voucher' => $vhno,
      'Narration' => $request->input('Narration_mst'),
      'Date' => $request->input('VHDate'),

    );
    
      
       $VoucherMstID= DB::table('voucher_master')->insertGetId($voucher_mst);


        // log input
    $logdata = array(
      'UserName' => session::get('FullName'), 
      'Amount' => 0,
      'Date' => date('Y-m-d H:i:s'), 
      'Section' => 'Voucher Created', 
      'VHNO' => $vhno, 
      'Narration' => $request->input('Narration_mst'), 
      'Trace' => 301,
      'UserID' => session::get('UserID'),
    );

    $log= DB::table('log')->insertGetId($logdata);

    // log input 


    


if( (substr($request->Voucher,0,2)=='BP') || ((substr($request->Voucher,0,2)=='CP')))
 

// start for loop
  for ($i = 0; $i < count($request->ChOfAcc); $i++) {


      $voucher_det_dr = array (
        'VoucherMstID' => $VoucherMstID, 
        'Voucher' => $vhno, 
         'Date' =>  $request->input('VHDate'), 
        'ChOfAcc' => $request->ChOfAcc[$i],
         'PartyID' => $request->PartyID[$i],
        'Narration' => $request->Narration[$i],
        'InvoiceNo' => $request->Invoice[$i],
        'RefNo' => $request->RefNo[$i],
        'Debit' => $request->Debit[$i],
 
               
        
    );


$id1= DB::table('voucher_detail')->insert($voucher_det_dr);

 

 $voucher_det_cr = array (
        'VoucherMstID' => $VoucherMstID, 
        'Voucher' => $vhno, 
         'Date' =>  $request->input('VHDate'), 
        'ChOfAcc' => $request->ChartOfAccount1,
         'PartyID' => $request->PartyID[$i],
        'Narration' => $request->Narration[$i],
        'InvoiceNo' => $request->Invoice[$i],
        'RefNo' => $request->RefNo[$i],
        'Credit' => $request->Debit[$i],
 
               
        
    );


$id2= DB::table('voucher_detail')->insert($voucher_det_cr);



      }
      // end for each
else
{


// start for loop
  for ($i = 0; $i < count($request->ChOfAcc); $i++) {



 $voucher_det_dr = array (
        'VoucherMstID' => $VoucherMstID, 
        'Voucher' => $vhno, 
         'Date' =>  $request->input('VHDate'), 
        'ChOfAcc' => $request->ChartOfAccount1,
         'PartyID' => $request->PartyID[$i],
        'Narration' => $request->Narration[$i],
        'InvoiceNo' => $request->Invoice[$i],
        'RefNo' => $request->RefNo[$i],
        'Debit' => $request->Debit[$i],
 
               
        
    );


$id2= DB::table('voucher_detail')->insert($voucher_det_dr);



      $voucher_det_cr = array (
        'VoucherMstID' => $VoucherMstID, 
        'Voucher' => $vhno, 
         'Date' =>  $request->input('VHDate'), 
        'ChOfAcc' => $request->ChOfAcc[$i],
         'PartyID' => $request->PartyID[$i],
        'Narration' => $request->Narration[$i],
        'InvoiceNo' => $request->Invoice[$i],
        'RefNo' => $request->RefNo[$i],
        'Credit' => $request->Debit[$i],
 
               
        
    );


$id1= DB::table('voucher_detail')->insert($voucher_det_cr);







      }
      // end for each

}
 
 
     // queries end here  -->
    DB::commit();

    // return redirect('Invoice')
    //   ->with('error', 'Invoice Saved')
    //   ->with('class', 'success')
    //   ->with('invoiceMasterID', $InvoiceMasterID);


    session()->flash('VoucherMstID', $VoucherMstID);


         return response()->json([
            'success' => true,
            'message' => 'Voucher No : '.$VoucherMstID.' <br>Saved successfully',
            
            'VoucherMstID' => $VoucherMstID,
            'VoucherNo' => $vhno
        ]);

       
            } catch (\Exception $e) {
                DB::rollBack();

                 return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);

                // return back()->with('error', $e->getMessage())->with('class', 'danger');
            }

             
    
    return redirect('Voucher')->with('error','Record Saved')->with('class','success');



}


public  function VoucherEdit($id)
    {



   ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
      $allow= check_role(session::get('UserID'),'Voucher','Update');  
      if($allow[0]->Allow=='N')
      {
      return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
      }
      ////////////////////////////END SCRIPT ////////////////////////////////////////////////
           session::put('menu','Vouchers');     
           $pagetitle='Vouchers';
           $voucher_type = DB::table('voucher_type')->get();  
           $chartofaccount = DB::table('chartofaccount')->where('L3','!=','L2')->where('L1','!=','L2')->get();  
           $supplier = DB::table('supplier')->get();  
           $party = DB::table('party')->get();  
           $voucher_master = DB::table('voucher_master')->where('VoucherMstID',$id)->get();  
           $voucher_detail = DB::table('voucher_detail')->where('VoucherMstID',$id)->get();  
 
 
 
    return view ('voucher.voucher_edit',compact('voucher_type','chartofaccount','supplier','pagetitle','voucher_master','voucher_detail','party'));
    }

 
 public  function VoucherUpdate(request $request)
    {


    ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
      $allow= check_role(session::get('UserID'),'Voucher','Update');  
      if($allow[0]->Allow=='N')
      {
      return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
      }
      ////////////////////////////END SCRIPT ////////////////////////////////////////////////

 
   // dd($request->all());
        $voucher_mst = array(
               'VoucherCodeID' => $request->input('VoucherType'), 
               'Voucher' => $request->input('Voucher'), 
               'Narration' => $request->input('Narration_mst'), 
               'Date' => $request->input('VHDate'), 
               

      );

       // dd($invoice_mst);

      // $id= DB::table('')->insertGetId($data);
      
       $id= DB::table('voucher_master')->where('VoucherMstID',$request->input('VoucherMstID'))->update($voucher_mst);


            // log input
    $logdata = array(
      'UserName' => session::get('FullName'), 
      'Amount' => null,
      'Date' =>date('Y-m-d H:i:s'), 
      'Section' => 'Voucher Updated', 
      'VHNO' => $request->input('Voucher'), 
      'Narration' => $request->input('Narration_mst'), 
      'Trace' => 202,
      'UserID' => session::get('UserID'),
    );
 
    $log= DB::table('log')->insertGetId($logdata);

    // log input 



$idd = DB::table('voucher_detail')->where('VoucherMstID',$request->input('VoucherMstID'))->delete();
$idd = DB::table('journal')->where('VoucherMstID',$request->input('VoucherMstID'))->delete();



  for ($i = 0; $i < count($request->ChOfAcc); $i++) {
      $invoice_det = array (
        'VoucherMstID' => $request->input('VoucherMstID'), 
        'Voucher' => $request->input('Voucher'), 
         'Date' =>  $request->input('VHDate'), 
        'ChOfAcc' => $request->ChOfAcc[$i],
        'SupplierID' => $request->SupplierID[$i],
        'PartyID' => $request->PartyID[$i],
        'Narration' => $request->Narration[$i],
        'InvoiceNo' => $request->Invoice[$i],
        'RefNo' => $request->RefNo[$i],
        'Debit' => $request->Debit[$i],
        'Credit' => $request->Credit[$i],

      
         
        
    );


 // dd($invoice_det);  


       // log input
    $logdata = array(
      'UserName' => session::get('FullName'), 
      'Amount' => ($request->Debit[$i]) ? $request->Debit[$i] : $request->Credit[$i],
      'Date' => date('Y-m-d H:i:s'), 
      'Section' => 'Voucher Updated', 
      'VHNO' => $request->input('Voucher'), 
      'Narration' => $request->input('Narration_mst') . 'Invoice# ' . $request->Invoice[$i] . $request->RefNo[$i]. ' amount '. ($request->Debit[$i]) ? $request->Debit[$i] : $request->Credit[$i], 
      'Trace' => 203,
      'UserID' => session::get('UserID'),
    );

 
    $log= DB::table('log')->insertGetId($logdata);

    // log input 




$iddd= DB::table('voucher_detail')->insert($invoice_det);


      }

 
  
                
    
    return redirect('Voucher')->with('error','Record Updated')->with('class','success');
    
    }





public function VoucherView($id)
 {   

     ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
      $allow= check_role(session::get('UserID'),'Voucher','View');  
      if($allow[0]->Allow=='N')
      {
      return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
      }
      ////////////////////////////END SCRIPT ////////////////////////////////////////////////



    session::put('menu','VoucherReport');     
       $pagetitle='Voucher Report';

  // dd($request->all());
       // dd($request->VoucherTypeID);
      

        
// dd(  $voucher_type);

$voucher_master = DB::table('v_voucher_master')
            // ->whereBetween('Date',array($request->StartDate,$request->EndDate))
             ->where('VoucherMstID',$id)

            ->get();

 

 
        return view ('voucher.voucher_view',compact('pagetitle','voucher_master')); 
 }


  public  function VoucherDelete($id)
  {

      /////////////////////// USER RIGHT & CONTROL ///////////////////////////////////////////
 
try {
    $allow = check_role(session::get('UserID'), 'Voucher', 'Delete');
    if ($allow[0]->Allow == 'N') {
        return redirect()->back()->with('error', 'Your access is limited')->with('class', 'danger');
    }

    //////////////////////////// END SCRIPT ////////////////////////////////////////////////

    session::put('menu', 'VoucherReport');
    $pagetitle = 'Voucher';

    // Begin transaction
    DB::beginTransaction();

    // Fetch the voucher details
    $voucher_master = DB::table('voucher_master')->where('VoucherMstID', $id)->first();
    if (!$voucher_master) {
        DB::rollBack(); // Rollback if the voucher doesn't exist
        return redirect()->back()->with('error', 'Voucher not found')->with('class', 'danger');
    }

    // Log input
    $logdata = array(
        'UserName' => session::get('FullName'),
        'Amount' => null,
        'Date' => date('Y-m-d H:i:s'),
        'Section' => 'Voucher Deleted',
        'VHNO' => $voucher_master->Voucher,
        'Narration' => 'Voucher Deleted from journal too',
        'Trace' => 401,
        'UserID' => session::get('UserID'),
    );

    $log = DB::table('log')->insertGetId($logdata);

    // Perform deletion
    DB::table('voucher_master')->where('VoucherMstID', $id)->delete();
    DB::table('voucher_detail')->where('VoucherMstID', $id)->delete();
    DB::table('journal')->where('VoucherMstID', $id)->delete();

    // Commit transaction
    DB::commit();

    // Return success response
    return redirect('Voucher')->with('error', 'Record Deleted')->with('class', 'success');
} catch (\Exception $e) {
    // Rollback transaction on error
    DB::rollBack();
    // Handle the exception
 
   return redirect('Voucher')->with('error', 'An error occurred: ' . $e->getMessage())->with('class', 'danger');

}
}
  
      public  function Invoice()

        {


          session::put('menu','Invoice');     
           $pagetitle='Invoice';

      ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
      $allow= check_role(session::get('UserID'),'Invoice','List');  
      if($allow[0]->Allow=='N')
      {
      return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
      }
      ////////////////////////////END SCRIPT ////////////////////////////////////////////////      
    $voucher_type = DB::table('v_invoice_master')->get();  


 
                    
        return view ('invoice.invoice',compact('pagetitle'));
        }





    public function ajax_invoice(Request $request)
  {
    session::put('menu', 'Invoice');
    $pagetitle = 'Invoice';
    if ($request->ajax()) {
      $query = DB::table('v_invoice_detail');
       // Apply filters if they are present in the request
      // if ($request->has('item_name') && !empty($request->item_name)) {
      //     $query->where('ItemName', 'like', '%' . $request->item_name . '%');
      // }

      if ($request->has('party_name') && !empty($request->party_name)) {
        $query->where('PartyName', 'like', '%' . $request->party_name . '%');
      }
      if ($request->has('Phone') && !empty($request->Phone)) {
        $query->where('Phone', 'like', '%' . $request->Phone . '%');
      }

      if ($request->has('startdate') && !empty($request->startdate)) {
        $query->whereDate('Date', '>=', $request->startdate);
      }
      if ($request->has('enddate') && !empty($request->enddate)) {
        $query->whereDate('Date', '<=', $request->enddate);
      }

      if ($request->has('UserID') && !empty($request->UserID)) {
        $query->where('UserID', $request->UserID);
      }

      if ($request->has('ItemID') && !empty($request->ItemID)) {
        $query->where('ItemID', $request->ItemID);
      }

      $data = $query->orderBy('InvoiceMasterID')->get();
      $PaymentMode = DB::table('chartofaccount')->distinct()->pluck('category');

      return Datatables::of($data)
        ->addIndexColumn()
        ->addColumn('action', function ($row) {

         $btn = ' 
 
                       



                       <div class="d-flex align-items-center col-actions">
                     
 
<a href="'.URL('/InvoiceView/'.$row->InvoiceMasterID).'"><i class="font-size-18 mdi mdi-eye-outline align-middle me-1 text-secondary"></i></a> 
<a href="'.URL('/InvoiceEdit/'.$row->InvoiceMasterID).'"><i class="font-size-18 bx bx-pencil align-middle me-1 text-secondary"></i></a> 

<a href="javascript:void(0)" onclick="delete_invoice('.$row->InvoiceMasterID.')" ><i class="font-size-18 bx bx-trash align-middle me-1 text-secondary"></i></a>

  
<a href="'.URL('/InvoicePDF/'.$row->InvoiceMasterID).'"><i class="font-size-18 me-1 mdi mdi-file-pdf-outline align-middle me-1 text-secondary"></i></a> 
                        

                          

  

                      

                       </div>


                       ';
          return $btn;
        })
        ->rawColumns(['action'])
        ->with('paymentModes', $PaymentMode)
        ->make(true);
    }

    return view('invoice.invoice', compact('pagetitle'));
  }


  public function ajax_party_ledger($partyid)
  {

   
    session::put('menu', 'PartyLedger');
    $pagetitle = 'Party Ledger';
 
    $sevenDaysAgo = Carbon::now()->subDays(7)->format('Y-m-d');

    $sql = DB::table('journal')
      ->select(DB::raw('sum(if(ISNULL(Dr),0,Dr)-if(ISNULL(Cr),0,Cr)) as Balance'))
       ->where('PartyID',$partyid)
      ->whereIn('ChartOfAccountID',[110400,210100])
      ->where('Date', '<', $sevenDaysAgo)
      // ->whereBetween('date',array($request->StartDate,$request->EndDate))

      ->get();

    // dd($sql[0]->Balance);
    // $sql= DB::select( DB::raw( 'SET @total := '.$sql[0]->Balance.''));
    // $sql= DB::select( DB::raw( 'select @total as t'));

    $sql[0]->Balance = ($sql[0]->Balance == null) ? '0' :  $sql[0]->Balance;

    // $a = DB::select(DB::raw('select * from v_journal where PartyID = @total'));
    // $journal = DB::select(DB::raw('SELECT a.JournalID, a.ChartOfAccountID, a.*, IF(ISNULL(a.Dr),0,a.Dr) as Dr, a.Cr,sum(if(ISNULL(b.Dr),0,b.Dr)-if(ISNULL(b.Cr),0,b.Cr))+'.$sql[0]->Balance.' as Balance FROM   v_journal a,  v_journal b WHERE b.JournalID <= a.JournalID and a.PartyID='.$request->PartyID.' and b.PartyID='.$request->PartyID.' and a.ChartOfAccountID=110400 and b.ChartOfAccountID=110400 GROUP BY a.JournalID, a.ChartOfAccountID, a.Dr, a.Cr ORDER BY a.JournalID'));
    // $a = DB::table('v_journal')->where('PartyID',DB::raw( '@total'))->get();

    $party = DB::table('party')->where('PartyID', $partyid)->get();

    

    $journal = DB::table('v_journal')->where('PartyID', $partyid)
          ->whereBetween('Date', [$sevenDaysAgo, date('Y-m-d')])
          ->whereIn('ChartOfAccountID', [110400, 210100])
          // ->orderBy('VHNO', 'asc')
          ->orderBy('Date', 'asc') // Sort by Date in ascending order
          ->orderBy('JournalID', 'asc')   // Sort by ID in ascending order
          ->get();

    //          $pdf = PDF::loadView ('party_ledger1pdf',compact('journal','pagetitle','sql' ,'party')); 
    // //return $pdf->download('pdfview.pdf');
    //    $pdf->setpaper('A4', 'portiate');
    //       return $pdf->stream();

    // $journal = DB::table('v_journal')->where('PartyID',1002)->where('ChartOfAccountID',110400)->get();
    return view('blank_party_ledger1', compact('journal', 'pagetitle', 'sql', 'party'));
  }




public  function InvoiceEmail(request $request)
    {


///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
          $allow= check_role(session::get('UserID'),'Invoice','PDF');
          if($allow[0]->Allow=='N')
          {
            return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
          }
          ////////////////////////////END SCRIPT ////////////////////////////////////////////////


           session::put('menu','Invoice');     
           $invoice_type = DB::table('invoice_type')->get();  

           $items = DB::table('item')->get();  
           $supplier = DB::table('supplier')->get();  
 
           $vhno = DB::table('invoice_master')->select(DB::raw('max(InvoiceMasterID)+1 as VHNO'))->get();  
 
 $invoice_mst = DB::table('v_invoice_master')->where('InvoiceMasterID',$request->InvoiceMasterID)->get();
 $invoice_det = DB::table('v_invoice_detail')->where('InvoiceMasterID',$request->InvoiceMasterID)->get();

   // return View ('invoice_pdf',compact('invoice_type','items','supplier','vhno','invoice_mst','invoice_det'));

 $filename = $invoice_mst[0]->InvoiceCode.'-'.$invoice_mst[0]->Date.'-PartyCode-'.$invoice_mst[0]->PartyID.'.pdf';

      $pdf = PDF::loadView ('invoice_pdf',compact('invoice_type','items','supplier','vhno','invoice_mst','invoice_det'));
   $pdf->setpaper('A4', 'portiate');
       $pdf->save('pdf/' . $filename);

  // return $pdf->download($filename.'.pdf');
       // return $pdf->stream();



       // send email

       $data["email"] = $request->Email;
        $data["title"] = "Invoice No : ". $invoice_mst[0]->InvoiceCode;
        $data["body"] = "Invoice in PDF ";
        $data["InvoiceMasterID"] = $request->InvoiceMasterID;
        
        $files = [
            public_path('pdf/' . $filename),
            // public_path('pdf/1599882252.png'),
        ];
  
        Mail::send('email', $data, function($message)use($data, $files) {
            $message->to($data["email"], $data["email"])
                    ->subject($data["title"]);
 
            foreach ($files as $file){
                $message->attach($file);
            }
            
        });
 
        

return redirect('Invoice')->with('error','Mail Sent Successfully')->with('class','success');



    }




// search in detail table
     public function ajax_invoice2(Request $request)
 
    {
       session::put('menu','Invoice');     
           $pagetitle='Invoice';
        if ($request->ajax()) {
            $data = DB::table('v_invoice_detail')->orderBy('InvoiceMasterID')->get();
            return Datatables::of($data)
                    ->addIndexColumn()

                    ->addColumn('action', function($row){
 // if you want to use direct link instead of dropdown use this line below
// <a href="javascript:void(0)"  onclick="edit_data('.$row->customer_id.')" >Edit</a> | <a href="javascript:void(0)"  onclick="del_data('.$row->customer_id.')"  >Delete</a>
 


                           $btn = ' 
 
                       



                       <div class="d-flex align-items-center col-actions">
                     
 
<a target="_blank"  href="'.URL('/InvoiceView/'.$row->InvoiceMasterID).'"><i class="font-size-18 mdi mdi-eye-outline align-middle me-1 text-secondary"></i></a> 



<a href="'.URL('/InvoiceEdit/'.$row->InvoiceMasterID).'"><i class="font-size-18 bx bx-pencil align-middle me-1 text-secondary"></i></a> 


<a href="'.URL('/InvoicePDF/'.$row->InvoiceMasterID).'"><i class="font-size-18 mdi mdi-file-pdf-outline align-middle me-1 text-secondary"></i></a> 


  
<a href="#" id="'.$row->InvoiceMasterID.'" onclick="openModal('.$row->InvoiceMasterID.')"><i class="font-size-18 me-1 bx bx bx-envelope  align-middle me-1 text-secondary"></i></a> 


                        
 
                          

<a href="javascript:void(0)" onclick="delete_invoice('.$row->InvoiceMasterID.')" ><i class="font-size-18 bx bx-trash align-middle me-1 text-secondary"></i></a>
  

                      

                       </div>


                       ';
     
//class="edit btn btn-primary btn-sm"
     // <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-eye"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                            return $btn;
                    })
                    ->rawColumns(['action'])
                    ->make(true);


        }
      
        return view('invoice','pagetitle');
    }


    public  function InvoiceCreate()
    {

        ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
          $allow= check_role(session::get('UserID'),'Invoice','Create');
          if($allow[0]->Allow=='N')
          {
            return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
          }
          ////////////////////////////END SCRIPT ////////////////////////////////////////////////

    
            session::put('menu','Invoice');     
           $invoice_type = DB::table('invoice_type')->get();  

           $items = DB::table('item')->get();  
           $party = DB::table('v_party')->where('PartyCategoryID',2)->get();  
           $customer = DB::table('v_party')->get();  

           $saleman = DB::table('saleman')->get(); 
           $chartofaccount = DB::table('chartofaccount')->whereIn('Category',['CASH','BANK','CARD'])->get(); 
 
           $vhno = DB::table('invoice_master')->select(DB::raw('IFNULL(max(InvoiceMasterID)+1,1) as VHNO'))->get();  
 
 
 
    return view ('invoice.invoice_create',compact('invoice_type','items','vhno','party','saleman','customer','chartofaccount'))->with('error', 'Logout Successfully.')->with('class','success');
    }





  public  function Ajax_Balance(request $request)
    {
        

        //110400 -> A/C RECEIVABLE. 

 

      $party = DB::table('party')->where('PartyID',$request->PartyID)->get();
 
    
                  $supplier = DB::table('v_journal')
                    ->select(DB::raw('sum(if(ISNULL(Dr),0,Dr)-if(ISNULL(Cr),0,Cr)) as Balance'))
                    ->where('PartyID',$request->PartyID)
                    ->whereIn('ChartOfAccountID',[210100,110400]) //A/C PAYABLE , A/C RECEIVABLE.  
                    ->get();
 

 
         return view('ajax_balance',compact('supplier'));            
    
    }



    public  function Ajax_Ticket(request $request)
    {
        
       $ticket = DB::table('invoice_detail')
                    
                    ->where('TicketNo',$request->TicketNo)->whereNotNull('TicketNo')
                     ->first();

        return ($ticket); 


     
    }


      public  function Ajax_Ticket_Check(request $request)
    {
        
       $ticket = DB::table('invoice_detail')
                    
                    ->where('TicketNo',$request->TicketNo)->whereNotNull('TicketNo')
                     ->first();
        $html = view('ajax_ticket_check', compact('ticket'))->render();

       return response()->json([
            'success' => true,
            'html' => $html,
        ]);   




     
    }

  public  function InvoiceSave(request $request)
    {
 
           ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
          $allow= check_role(session::get('UserID'),'Invoice','Create');
          if($allow[0]->Allow=='N')
          {
            return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
          }
          ////////////////////////////END SCRIPT ////////////////////////////////////////////////
 

       
      
        $PaymentMode = $request->input('PaymentMode');

   $invoice_type = DB::table('invoice_type')->where('InvoiceTypeID',$request->input('InvoiceTypeID'))->get();  


    $rules = [
        'Date' => 'required',
        'PartyID.*' => 'required',
        'ItemID.*' => 'required',
        'SupplierID.*' => 'required',
        'Fare.*' => 'required',
        'ItemTotal.*' => 'required',
    ];

// Add additional validation for TicketNo only if InvoiceTypeID is not 2
// if ($request->input('InvoiceTypeID') != 2) {
//     $rules['TicketNo.*'] = 'nullable|distinct|unique:invoice_detail,TicketNo';
// }

// Create a validator instance using the defined rules
$validator = Validator::make($request->all(), $rules);
             
                      
    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => $validator->errors()->first()
        ]);
    }
 



 try {
                DB::beginTransaction();
                 // your alll  queries here -->
    


 
// dd($request->all());
      $invoice_mst = array(
              
              'InvoiceTypeID' => $request->input('InvoiceTypeID'), 
              'Date' => $request->input('Date'), 
              'PartyID' => $request->input('PartyID'), 
              'DueDate' => $request->input('DueDate'), 
              'PaymentMode' => $request->input('PaymentMode'), 
              'Total' => $request->input('Total'), 
              
              'UserID' => $request->input('SalemanID'), 
              'Note' => $request->input('Note'), 

      );

      // $id= DB::table('')->insertGetId($data);
      
      $invoice_master_id= DB::table('invoice_master')->insertGetId($invoice_mst);

            // log input
    $logdata = array(
      'UserName' => session::get('FullName'), 
      'Amount' => $request->input('Total'),
      'Date' =>date('Y-m-d H:i:s'), 
      'Section' => 'Invoice Create', 
      'VHNO' => $invoice_master_id, 
      'Narration' => 'Invoice Created', 
      'Trace' => 101,
      'UserID' => session::get('UserID'),
    );

    // $log= DB::table('log')->insertGetId($logdata);

    // log input 





  //  start for item array from invoice
  for ($i = 0; $i < count($request->ItemID); $i++) {
 
    $TicketNo = isset($request->TicketNo[$i]) && strlen($request->TicketNo[$i]) > 0 
    ? $request->TicketNo[$i] 
    : $invoice_master_id.'-'.$i;



        $invoice_det = array (
        'InvoiceMasterID' => $invoice_master_id, 
        'ItemID' => $request->ItemID[$i],
        'SupplierID' => $request->SupplierID[$i],
        'I_D' => $request->I_D[$i],
        'SR' => $request->SR[$i],
        'PaxName' => $request->PaxName[$i],
         'PNR' => $request->PNR[$i],
        'Sector' => $request->Sector[$i],
        'Fare' => $request->Fare[$i],
        'TicketNo' => $TicketNo,
        'TaxPercentage' => $request->TaxPer[$i],
        'TaxAmount' => $request->TaxAmount[$i],
        'YQ' => $request->YQ[$i],
        'OtherTax' => $request->OtherTax[$i],
        'EMD' => $request->EMD[$i],
        'Service' => $request->Service[$i],
        'CommissionPercentage' => $request->CommissionPercentage[$i],
        'CommissionAmount' => $request->CommissionAmount[$i],
        'ReportDate' => $request->ReportDate[$i],
        'ItemTotal' => $request->ItemTotal[$i],
        'CancellationDate' => $request->CancellationDate[$i],
        'CancellationCharges' => $request->CancellationCharges[$i],
 
 
        
    );


$idd= DB::table('invoice_detail')->insertGetId($invoice_det);



$Fare = $request->Fare[$i] ?? 0;
$TaxAmount = $request->TaxAmount[$i] ?? 0;
$YQ = $request->YQ[$i] ?? 0;
$OtherTax = $request->OtherTax[$i] ?? 0;
$EMD = $request->EMD[$i] ?? 0;
$CancellationCharges = $request->CancellationCharges[$i] ?? 0;


$TotalFare = $Fare+$TaxAmount+$YQ+$OtherTax+$EMD;

 
// journal entry start from here when full payment is made part 1
if($request->input('InvoiceTypeID')==1) 
{

  // A/R
  $loop_AR = array(
    'VHNO' => $invoice_type[0]->InvoiceTypeCode.$invoice_master_id, 
    'JournalType' => $invoice_type[0]->InvoiceTypeCode, 
    'ChartOfAccountID' => '110400',  // A/R
    // 'SupplierID' => $request->SupplierID[$i], 
    'PartyID' => $request->PartyID, 
    'InvoiceMasterID' => $invoice_master_id, 
    'Date' => $request->input('Date'),
    'Dr' => $request->ItemTotal[$i], 
    'PaxName' => $request->PaxName[$i], 
    'PNR' => $request->TicketNo[$i].'-'.$request->PNR[$i], 
    'Sector' => $request->Sector[$i],
    'TicketNo' => $request->TicketNo[$i], 
    'Trace' => 105
  );
$id= DB::table('journal')->insertGetId($loop_AR);



   $loop_purchase_cr = array(
    'VHNO' => $invoice_type[0]->InvoiceTypeCode.$invoice_master_id, 
    'JournalType' => $invoice_type[0]->InvoiceTypeCode, 
    'ChartOfAccountID' => '510103',  // PURCHASE OF TICKET
    // 'SupplierID' => $request->SupplierID[$i], 
    'PartyID' => $request->SupplierID[$i], 
    'InvoiceMasterID' => $invoice_master_id, 
    'Date' => $request->input('Date'),
    // 'Cr' => $request->Fare[$i], 
    'Cr' => $TotalFare, 
    'PaxName' => $request->PaxName[$i], 
    'PNR' => $request->TicketNo[$i].'-'.$request->PNR[$i], 
    'Sector' => $request->Sector[$i],
    'TicketNo' => $request->TicketNo[$i], 
    'Trace' => 106
  );
$id= DB::table('journal')->insertGetId($loop_purchase_cr);


 // Services Charges
  // if($request->Service[$i] >0){

  $comission = array(
    'VHNO' => $invoice_type[0]->InvoiceTypeCode.$invoice_master_id, 
    'JournalType' => $invoice_type[0]->InvoiceTypeCode, 
    'ChartOfAccountID' =>'410101', // COMISSION 
    // 'SupplierID' => $request->SupplierID[$i], 
    'PartyID' => $request->SupplierID[$i], 
    'InvoiceMasterID' => $invoice_master_id, 
    'Date' => $request->input('Date'),
    'Cr' => $request->Service[$i], 
    'PaxName' => $request->PaxName[$i], 
    'PNR' => $request->TicketNo[$i].'-'.$request->PNR[$i], 
    'Sector' => $request->Sector[$i],
    'TicketNo' => $request->TicketNo[$i], 
    'Trace' => 107
  );
 

 $id= DB::table('journal')->insertGetId($comission);
// AR
  // }
  ///////////////////udpatejune
 //  else
 //  {
 //    $comission = array(
 //    'VHNO' => $invoice_type[0]->InvoiceTypeCode.$invoice_master_id, 
 //    'JournalType' => $invoice_type[0]->InvoiceTypeCode, 
 //    'ChartOfAccountID' =>'410101', // COMISSION 
 //    // 'SupplierID' => $request->SupplierID[$i], 
 //    'PartyID' => $request->SupplierID[$i], 
 //    'InvoiceMasterID' => $invoice_master_id, 
 //    'Date' => $request->input('Date'),
 //    'Dr' => abs($request->Service[$i]), 
 //    'Trace' => 108
 //  );

 // $id= DB::table('journal')->insertGetId($comission);
 //  }


// Purchase of Ticket - > PIA
  $loop_purchase_dr = array(
    'VHNO' => $invoice_type[0]->InvoiceTypeCode.$invoice_master_id, 
    'JournalType' => $invoice_type[0]->InvoiceTypeCode, 
    'ChartOfAccountID' => '510103',  // PURCHASE OF TICKET
    // 'SupplierID' => $request->SupplierID[$i], 
    'PartyID' => $request->SupplierID[$i], 
    'InvoiceMasterID' => $invoice_master_id, 
    'Date' => $request->input('Date'),
    // 'Dr' => $request->Fare[$i], 
    'Dr' => $TotalFare, 
    'PaxName' => $request->PaxName[$i], 
    'PNR' => $request->TicketNo[$i].'-'.$request->PNR[$i], 
    'Sector' => $request->Sector[$i],
    'TicketNo' => $request->TicketNo[$i], 
    'Trace' => 109
  );

$id= DB::table('journal')->insertGetId($loop_purchase_dr);



// A/P - > PIA
  $loop_ap = array(
    'VHNO' => $invoice_type[0]->InvoiceTypeCode.$invoice_master_id, 
    'JournalType' => $invoice_type[0]->InvoiceTypeCode, 
    'ChartOfAccountID' => '210100',  // A/P - > PIA
    // 'SupplierID' => $request->SupplierID[$i], 
    'PartyID' => $request->SupplierID[$i], 
    'InvoiceMasterID' => $invoice_master_id, 
    'Date' => $request->input('Date'),
    // 'Cr' => $request->Fare[$i], 
    'PaxName' => $request->PaxName[$i], 
    'PNR' => $request->TicketNo[$i].'-'.$request->PNR[$i], 
    'Sector' => $request->Sector[$i],
    'TicketNo' => $request->TicketNo[$i], 
    'Cr' => $TotalFare, 
    'Trace' => 110
  );

$id= DB::table('journal')->insertGetId($loop_ap);

}
 
// journal entry end here part 1


// SALE RETURN FOR EACH ROW

// journal entry start from here when full payment is made part 2
if($request->input('InvoiceTypeID')==2) 
{


  // A/R
  $loop_AR = array(
    'VHNO' => $invoice_type[0]->InvoiceTypeCode.$invoice_master_id, 
    'JournalType' => $invoice_type[0]->InvoiceTypeCode, 
    'ChartOfAccountID' => '110400',  // A/R
    // 'SupplierID' => $request->SupplierID[$i], 
    'PartyID' => $request->PartyID, 
    'InvoiceMasterID' => $invoice_master_id, 
    'Date' => $request->input('Date'),
    'Cr' => $request->ItemTotal[$i], 
    'PaxName' => $request->PaxName[$i], 
    'PNR' => $request->TicketNo[$i].'-'.$request->PNR[$i], 
    'Sector' => $request->Sector[$i],
    'TicketNo' => $request->TicketNo[$i], 
    'Trace' => 201
  );

$id= DB::table('journal')->insertGetId($loop_AR);
 
// Services Charges
  // if($request->Service[$i] >0){

  $comission = array(
    'VHNO' => $invoice_type[0]->InvoiceTypeCode.$invoice_master_id, 
    'JournalType' => $invoice_type[0]->InvoiceTypeCode, 
    'ChartOfAccountID' =>'410101', // COMISSION 
    // 'SupplierID' => $request->SupplierID[$i], 
    'PartyID' => $request->SupplierID[$i], 
    'InvoiceMasterID' => $invoice_master_id, 
    'Date' => $request->input('Date'),
    'Cr' => $request->Service[$i],
    'PaxName' => $request->PaxName[$i], 
    'PNR' => $request->TicketNo[$i].'-'.$request->PNR[$i], 
    'Sector' => $request->Sector[$i],
    'TicketNo' => $request->TicketNo[$i], 
    'Trace' => 202 
  );

 $id= DB::table('journal')->insertGetId($comission);


 

// Purchase of Ticket - > PIA - DEBIT
  $loop_purchase_dr = array(
    'VHNO' => $invoice_type[0]->InvoiceTypeCode.$invoice_master_id, 
    'JournalType' => $invoice_type[0]->InvoiceTypeCode, 
    'ChartOfAccountID' => '510103',  // PURCHASE OF TICKET
    // 'SupplierID' => $request->SupplierID[$i], 
    'PartyID' => $request->SupplierID[$i], 
    'InvoiceMasterID' => $invoice_master_id, 
    'Date' => $request->input('Date'),
    'Dr' => $TotalFare , 
    'PaxName' => $request->PaxName[$i], 
    'PNR' => $request->TicketNo[$i].'-'.$request->PNR[$i], 
    'Sector' => $request->Sector[$i],
    'TicketNo' => $request->TicketNo[$i], 
    'Trace' => 204
  );

$id= DB::table('journal')->insertGetId($loop_purchase_dr);


// Purchase of Ticket - > PIA - CREDIT
$loop_purchase_cr = array(
    'VHNO' => $invoice_type[0]->InvoiceTypeCode.$invoice_master_id, 
    'JournalType' => $invoice_type[0]->InvoiceTypeCode, 
    'ChartOfAccountID' => '510103',  // PURCHASE OF TICKET
    // 'SupplierID' => $request->SupplierID[$i], 
    'PartyID' => $request->SupplierID[$i], 
    'InvoiceMasterID' => $invoice_master_id, 
    'Date' => $request->input('Date'),
    'Cr' => ($TotalFare - $CancellationCharges ), 
    'PaxName' => $request->PaxName[$i], 
    'PNR' => $request->TicketNo[$i].'-'.$request->PNR[$i], 
    'Sector' => $request->Sector[$i],
    'TicketNo' => $request->TicketNo[$i], 
    'Trace' => 205
  );
$id= DB::table('journal')->insertGetId($loop_purchase_cr);



// A/P - > PIA
  $loop_ap = array(
    'VHNO' => $invoice_type[0]->InvoiceTypeCode.$invoice_master_id, 
    'JournalType' => $invoice_type[0]->InvoiceTypeCode, 
    'ChartOfAccountID' => '210100',  // A/P - > PIA
    // 'SupplierID' => $request->SupplierID[$i], 
    'PartyID' => $request->SupplierID[$i], 
    'InvoiceMasterID' => $invoice_master_id, 
    'Date' => $request->input('Date'),
    'Dr' => ($TotalFare - $CancellationCharges ), 
    'PaxName' => $request->PaxName[$i], 
    'PNR' => $request->TicketNo[$i].'-'.$request->PNR[$i], 
    'Sector' => $request->Sector[$i],
    'TicketNo' => $request->TicketNo[$i], 
    'Trace' => 206
  );

$id= DB::table('journal')->insertGetId($loop_ap);

 

  
}
// journal entry end here part 1

// END SALE RETURN FOR EACH ROW



 





}

 
// end foreach




     // queries end here  -->
    DB::commit();

    // return redirect('Invoice')
    //   ->with('error', 'Invoice Saved')
    //   ->with('class', 'success')
    //   ->with('invoiceMasterID', $InvoiceMasterID);


    session()->flash('invoiceMasterID', $invoice_master_id);


         return response()->json([
            'success' => true,
            'message' => 'Invoice No : '.$invoice_master_id.' <br>Saved successfully',
            
            'InvoiceMasterID' => $invoice_master_id
        ]);

       
            } catch (\Exception $e) {
                DB::rollBack();

                 return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);

                // return back()->with('error', $e->getMessage())->with('class', 'danger');
            }





 



                
    
     
    }


public  function InvoiceEdit($id)
    {

           ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
          $allow= check_role(session::get('UserID'),'Invoice','Update');
          if($allow[0]->Allow=='N')
          {
            return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
          }
          ////////////////////////////END SCRIPT ////////////////////////////////////////////////

           session::put('menu','Invoice');     
           $invoice_type = DB::table('invoice_type')->get();  

           $items = DB::table('item')->get();  
           $supplier = DB::table('supplier')->get();  

           $company = DB::table('company')->get();
             $party = DB::table('v_party')->where('PartyCategoryID',2)->get();  
           $customer = DB::table('v_party')->get();  

$chartofaccount = DB::table('chartofaccount')->whereIn('Category',['CASH','BANK','CARD'])->get(); 

           
             $saleman = DB::table('saleman')->get();  
           $vhno = DB::table('invoice_master')->select(DB::raw('max(InvoiceMasterID)+1 as VHNO'))->get();  
 
 $invoice_master = DB::table('invoice_master')->where('InvoiceMasterID',$id)->get();
 $invoice_detail = DB::table('invoice_detail')->where('InvoiceMasterID',$id)->get();

 
    return view ('invoice.invoice_edit',compact('invoice_type','items','supplier','vhno','invoice_master','invoice_detail','party','saleman','customer','chartofaccount','company'))->with('error', 'Logout Successfully.')->with('class','success');
    }


public  function InvoiceUpdate(request $request)
    {

         ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
          $allow= check_role(session::get('UserID'),'Invoice','Update');
          if($allow[0]->Allow=='N')
          {
            return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
          }
          ////////////////////////////END SCRIPT ////////////////////////////////////////////////


 

      
      
    


 

 
    

          // Validate the form input
      $validator = Validator::make($request->all(), [
       
          'Date' => 'required',
          'PartyID.*' => 'required',
          'ItemID.*' => 'required',
          'SupplierID.*' => 'required',
          'Fare.*' => 'required', // Validate each Passport
          'ItemTotal.*' => 'required', // Validate each Passport
          

      ]);
             
                      
          if ($validator->fails()) {
              return response()->json([
                  'success' => false,
                  'message' => $validator->errors()->first()
              ]);
          }
       



       try {
                  DB::beginTransaction();
                 // your alll  queries here -->
    
    $PaymentMode = $request->input('PaymentMode');

   $invoice_type = DB::table('invoice_type')->where('InvoiceTypeID',$request->input('InvoiceTypeID'))->get();  


 
// dd($request->all());
      $invoice_mst = array(
              
              'InvoiceTypeID' => $request->input('InvoiceTypeID'), 
              'Date' => $request->input('Date'), 
              'PartyID' => $request->input('PartyID'), 
              'DueDate' => $request->input('DueDate'), 
              'PaymentMode' => $request->input('PaymentMode'), 
              'Total' => $request->input('Total'), 
              
              'UserID' => $request->input('SalemanID'), 
              'Note' => $request->input('Note'), 

      );

      // $id= DB::table('')->insertGetId($data);
      $invoice_master_id = $request->InvoiceMasterID;
   DB::table('invoice_master')->where('InvoiceMasterID',$request->InvoiceMasterID)->update($invoice_mst);

   DB::table('invoice_detail')->where('InvoiceMasterID',$request->InvoiceMasterID)->delete();
   DB::table('journal')->where('InvoiceMasterID',$request->InvoiceMasterID)->delete();
 
 
//  start for item array from invoice
  for ($i = 0; $i < count($request->ItemID); $i++) {

    $TicketNo = isset($request->TicketNo[$i]) && strlen($request->TicketNo[$i]) > 0 
    ? $request->TicketNo[$i] 
    : $invoice_master_id.'-'.$i++;

      $invoice_det = array (
        'InvoiceMasterID' => $invoice_master_id, 
        'ItemID' => $request->ItemID[$i],
        'SupplierID' => $request->SupplierID[$i],
        'I_D' => $request->I_D[$i],
        'SR' => $request->SR[$i],
        'PaxName' => $request->PaxName[$i],
        'TicketNo' => $TicketNo,
        'PNR' => $request->PNR[$i],
        'Sector' => $request->Sector[$i],
        'Fare' => $request->Fare[$i],
        'TaxPercentage' => $request->TaxPer[$i],
        'TaxAmount' => $request->TaxAmount[$i],
        'YQ' => $request->YQ[$i],
        'OtherTax' => $request->OtherTax[$i],
        'EMD' => $request->EMD[$i],
        'Service' => $request->Service[$i],
        'CommissionPercentage' => $request->CommissionPercentage[$i],
        'CommissionAmount' => $request->CommissionAmount[$i],
        'ReportDate' => $request->ReportDate[$i],
        'ItemTotal' => $request->ItemTotal[$i],
        'CancellationDate' => $request->CancellationDate[$i],
        'CancellationCharges' => $request->CancellationCharges[$i],
  
        
    );


 

$idd= DB::table('invoice_detail')->insertGetId($invoice_det);


$Fare = $request->Fare[$i] ?? 0;
$TaxAmount = $request->TaxAmount[$i] ?? 0;
$YQ = $request->YQ[$i] ?? 0;
$OtherTax = $request->OtherTax[$i] ?? 0;
$EMD = $request->EMD[$i] ?? 0;
$CancellationCharges = $request->CancellationCharges[$i] ?? 0;


$TotalFare = $Fare+$TaxAmount+$YQ+$OtherTax+$EMD;

// journal entry start from here when full payment is made part 1
if($request->input('InvoiceTypeID')==1) 
{

  // A/R
  $loop_AR = array(
    'VHNO' => $invoice_type[0]->InvoiceTypeCode.$invoice_master_id, 
    'JournalType' => $invoice_type[0]->InvoiceTypeCode, 
    'ChartOfAccountID' => '110400',  // A/R
    // 'SupplierID' => $request->SupplierID[$i], 
    'PartyID' => $request->PartyID, 
    'InvoiceMasterID' => $invoice_master_id, 
    'Date' => $request->input('Date'),
    'Dr' => $request->ItemTotal[$i], 
    'PaxName' => $request->PaxName[$i], 
    'PNR' => $request->TicketNo[$i].'-'.$request->PNR[$i], 
    'Sector' => $request->Sector[$i],
    'TicketNo' => $request->TicketNo[$i],
    'Trace' => 105
  );
$id= DB::table('journal')->insertGetId($loop_AR);



   $loop_purchase_cr = array(
    'VHNO' => $invoice_type[0]->InvoiceTypeCode.$invoice_master_id, 
    'JournalType' => $invoice_type[0]->InvoiceTypeCode, 
    'ChartOfAccountID' => '510103',  // PURCHASE OF TICKET
    // 'SupplierID' => $request->SupplierID[$i], 
    'PartyID' => $request->SupplierID[$i], 
    'InvoiceMasterID' => $invoice_master_id, 
    'Date' => $request->input('Date'),
    'PaxName' => $request->PaxName[$i], 
    'PNR' => $request->TicketNo[$i].'-'.$request->PNR[$i], 
    'Sector' => $request->Sector[$i],
    'TicketNo' => $request->TicketNo[$i],
    // 'Cr' => $request->Fare[$i], 
    'Cr' => $TotalFare, 
    'Trace' => 106
  );
$id= DB::table('journal')->insertGetId($loop_purchase_cr);


 // Services Charges
  // if($request->Service[$i] >0){

  $comission = array(
    'VHNO' => $invoice_type[0]->InvoiceTypeCode.$invoice_master_id, 
    'JournalType' => $invoice_type[0]->InvoiceTypeCode, 
    'ChartOfAccountID' =>'410101', // COMISSION 
    // 'SupplierID' => $request->SupplierID[$i], 
    'PartyID' => $request->SupplierID[$i], 
    'InvoiceMasterID' => $invoice_master_id, 
    'Date' => $request->input('Date'),
    'Cr' => $request->Service[$i], 
    'PaxName' => $request->PaxName[$i], 
    'PNR' => $request->TicketNo[$i].'-'.$request->PNR[$i], 
    'Sector' => $request->Sector[$i],
    'TicketNo' => $request->TicketNo[$i],
    'Trace' => 107
  );
 

 $id= DB::table('journal')->insertGetId($comission);
// AR
  // }
  ///////////////////udpatejune
 //  else
 //  {
 //    $comission = array(
 //    'VHNO' => $invoice_type[0]->InvoiceTypeCode.$invoice_master_id, 
 //    'JournalType' => $invoice_type[0]->InvoiceTypeCode, 
 //    'ChartOfAccountID' =>'410101', // COMISSION 
 //    // 'SupplierID' => $request->SupplierID[$i], 
 //    'PartyID' => $request->SupplierID[$i], 
 //    'InvoiceMasterID' => $invoice_master_id, 
 //    'Date' => $request->input('Date'),
 //    'Dr' => abs($request->Service[$i]), 
 //    'Trace' => 108
 //  );

 // $id= DB::table('journal')->insertGetId($comission);
 //  }


// Purchase of Ticket - > PIA
  $loop_purchase_dr = array(
    'VHNO' => $invoice_type[0]->InvoiceTypeCode.$invoice_master_id, 
    'JournalType' => $invoice_type[0]->InvoiceTypeCode, 
    'ChartOfAccountID' => '510103',  // PURCHASE OF TICKET
    // 'SupplierID' => $request->SupplierID[$i], 
    'PartyID' => $request->SupplierID[$i], 
    'InvoiceMasterID' => $invoice_master_id, 
    'Date' => $request->input('Date'),
    // 'Dr' => $request->Fare[$i], 
    'Dr' => $TotalFare, 
    'PaxName' => $request->PaxName[$i], 
    'PNR' => $request->TicketNo[$i].'-'.$request->PNR[$i], 
    'Sector' => $request->Sector[$i],
    'TicketNo' => $request->TicketNo[$i],
    'Trace' => 109
  );

$id= DB::table('journal')->insertGetId($loop_purchase_dr);



// A/P - > PIA
  $loop_ap = array(
    'VHNO' => $invoice_type[0]->InvoiceTypeCode.$invoice_master_id, 
    'JournalType' => $invoice_type[0]->InvoiceTypeCode, 
    'ChartOfAccountID' => '210100',  // A/P - > PIA
    // 'SupplierID' => $request->SupplierID[$i], 
    'PartyID' => $request->SupplierID[$i], 
    'InvoiceMasterID' => $invoice_master_id, 
    'Date' => $request->input('Date'),
    // 'Cr' => $request->Fare[$i], 
    'Cr' => $TotalFare, 
    'PaxName' => $request->PaxName[$i], 
    'PNR' => $request->TicketNo[$i].'-'.$request->PNR[$i], 
    'Sector' => $request->Sector[$i],
    'TicketNo' => $request->TicketNo[$i],
    'Trace' => 110
  );

$id= DB::table('journal')->insertGetId($loop_ap);

}
 
// journal entry end here part 1


// SALE RETURN FOR EACH ROW

// journal entry start from here when full payment is made part 2
// journal entry start from here when full payment is made part 2
if($request->input('InvoiceTypeID')==2) 
{


  // A/R
  $loop_AR = array(
    'VHNO' => $invoice_type[0]->InvoiceTypeCode.$invoice_master_id, 
    'JournalType' => $invoice_type[0]->InvoiceTypeCode, 
    'ChartOfAccountID' => '110400',  // A/R
    // 'SupplierID' => $request->SupplierID[$i], 
    'PartyID' => $request->PartyID, 
    'InvoiceMasterID' => $invoice_master_id, 
    'Date' => $request->input('Date'),
    'Cr' => $request->ItemTotal[$i], 
    'PaxName' => $request->PaxName[$i], 
    'PNR' => $request->TicketNo[$i].'-'.$request->PNR[$i], 
    'Sector' => $request->Sector[$i],
     'TicketNo' => $request->TicketNo[$i],
    'Trace' => 201
  );

$id= DB::table('journal')->insertGetId($loop_AR);
 
// Services Charges
  // if($request->Service[$i] >0){

  $comission = array(
    'VHNO' => $invoice_type[0]->InvoiceTypeCode.$invoice_master_id, 
    'JournalType' => $invoice_type[0]->InvoiceTypeCode, 
    'ChartOfAccountID' =>'410101', // COMISSION 
    // 'SupplierID' => $request->SupplierID[$i], 
    'PartyID' => $request->SupplierID[$i], 
    'InvoiceMasterID' => $invoice_master_id, 
    'Date' => $request->input('Date'),
    'Cr' => $request->Service[$i],
    'PaxName' => $request->PaxName[$i], 
    'PNR' => $request->TicketNo[$i].'-'.$request->PNR[$i], 
    'Sector' => $request->Sector[$i],
     'TicketNo' => $request->TicketNo[$i],
    'Trace' => 202 
  );

 $id= DB::table('journal')->insertGetId($comission);


 

// Purchase of Ticket - > PIA - DEBIT
  $loop_purchase_dr = array(
    'VHNO' => $invoice_type[0]->InvoiceTypeCode.$invoice_master_id, 
    'JournalType' => $invoice_type[0]->InvoiceTypeCode, 
    'ChartOfAccountID' => '510103',  // PURCHASE OF TICKET
    // 'SupplierID' => $request->SupplierID[$i], 
    'PartyID' => $request->SupplierID[$i], 
    'InvoiceMasterID' => $invoice_master_id, 
    'Date' => $request->input('Date'),
    'Dr' => $TotalFare , 
    'PaxName' => $request->PaxName[$i], 
    'PNR' => $request->TicketNo[$i].'-'.$request->PNR[$i], 
    'Sector' => $request->Sector[$i],
     'TicketNo' => $request->TicketNo[$i],
    'Trace' => 204
  );

$id= DB::table('journal')->insertGetId($loop_purchase_dr);


// Purchase of Ticket - > PIA - CREDIT
$loop_purchase_cr = array(
    'VHNO' => $invoice_type[0]->InvoiceTypeCode.$invoice_master_id, 
    'JournalType' => $invoice_type[0]->InvoiceTypeCode, 
    'ChartOfAccountID' => '510103',  // PURCHASE OF TICKET
    // 'SupplierID' => $request->SupplierID[$i], 
    'PartyID' => $request->SupplierID[$i], 
    'InvoiceMasterID' => $invoice_master_id, 
    'Date' => $request->input('Date'),
    'Cr' => ($TotalFare - $CancellationCharges ), 
    'PaxName' => $request->PaxName[$i], 
    'PNR' => $request->TicketNo[$i].'-'.$request->PNR[$i], 
    'Sector' => $request->Sector[$i],
     'TicketNo' => $request->TicketNo[$i],
    'Trace' => 205
  );
$id= DB::table('journal')->insertGetId($loop_purchase_cr);



// A/P - > PIA
  $loop_ap = array(
    'VHNO' => $invoice_type[0]->InvoiceTypeCode.$invoice_master_id, 
    'JournalType' => $invoice_type[0]->InvoiceTypeCode, 
    'ChartOfAccountID' => '210100',  // A/P - > PIA
    // 'SupplierID' => $request->SupplierID[$i], 
    'PartyID' => $request->SupplierID[$i], 
    'InvoiceMasterID' => $invoice_master_id, 
    'Date' => $request->input('Date'),
    'Dr' => ($TotalFare - $CancellationCharges ), 
    'PaxName' => $request->PaxName[$i], 
    'PNR' => $request->TicketNo[$i].'-'.$request->PNR[$i], 
    'Sector' => $request->Sector[$i],
     'TicketNo' => $request->TicketNo[$i],
    'Trace' => 206
  );

$id= DB::table('journal')->insertGetId($loop_ap);

 

  
}
// journal entry end here part 1

// END SALE RETURN FOR EACH ROW



 





}

 
// end foreach




     // queries end here  -->
    DB::commit();

    // return redirect('Invoice')
    //   ->with('error', 'Invoice Saved')
    //   ->with('class', 'success')
    //   ->with('invoiceMasterID', $InvoiceMasterID);


    session()->flash('invoiceMasterID', $invoice_master_id);


         return response()->json([
            'success' => true,
            'message' => 'Invoice No : '.$invoice_master_id.' <br>updated successfully',
            
            'InvoiceMasterID' => $invoice_master_id,
            'redirect_url' => URL('/Invoice')


        ]);

       
            } catch (\Exception $e) {
                DB::rollBack();

                 return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ]);

                // return back()->with('error', $e->getMessage())->with('class', 'danger');
            }





 
    
    }



  
   public  function InvoiceDelete($id)
        {
                    
///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
$allow= check_role(session::get('UserID'),'Invoice','Delete');
if(!$allow->isEmpty())
{
    if($allow[0]->Allow=='N')
    {
    return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
    }
 }
 else

 {
return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 } 
////////////////////////////END SCRIPT ////////////////////////////////////////////////

 
                    



    DB::table('journal')->where('InvoiceMasterID',$id)->delete();

    DB::table('invoice_detail')->where('InvoiceMasterID',$id)->delete();

        $data = DB::table('invoice_master')->where('InvoiceMasterID', $id)->first();


    $logdata = array(
      'UserName' => session::get('FullName'), 
      'Amount' => $data->Total,
      'Date' =>date('Y-m-d H:i:s'), 
      'Section' => 'Invoice Deleted', 
      'VHNO' => $id, 
      'Narration' =>  'Invoice Deleted total amount-> '. $data->Total. ' customer id '. $data->PartyID, 
      'Trace' => 401,
      'UserID' => session::get('UserID'),
    );

    $log= DB::table('log')->insertGetId($logdata);

    // log input




    DB::table('invoice_master')->where('InvoiceMasterID',$id)->delete();

   
  
 
  
    
        



    return redirect('Invoice')->with('error','Invoice Deleted')->with('class','success');
        }   



public  function InvoiceView($id)
    {


///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
$allow= check_role(session::get('UserID'),'Invoice','View');
if(!$allow->isEmpty())
{
    if($allow[0]->Allow=='N')
    {
    return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
    }
 }
 else

 {
return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 } 
////////////////////////////END SCRIPT ////////////////////////////////////////////////


           session::put('menu','Invoice');     
           $invoice_type = DB::table('invoice_type')->get();  

           $items = DB::table('item')->get();  
           $supplier = DB::table('supplier')->get();  
 
           $vhno = DB::table('invoice_master')->select(DB::raw('max(InvoiceMasterID)+1 as VHNO'))->get();  
 
 $invoice_mst = DB::table('v_invoice_master')->where('InvoiceMasterID',$id)->get();
 $invoice_det = DB::table('v_invoice_detail')->where('InvoiceMasterID',$id)->get();
$company = DB::table('company')->where('CompanyID',1)->first();
   return View ('invoice.invoice_view',compact('invoice_type','items','supplier','vhno','invoice_mst','invoice_det','company'));

 // $filename = $invoice_mst[0]->InvoiceCode.'-'.$invoice_mst[0]->Date.'-PartyCode-'.$invoice_mst[0]->PartyID;

      // $pdf = PDF::loadView ('invoice_pdf',compact('invoice_type','items','supplier','vhno','invoice_mst','invoice_det'));
   // $pdf->setpaper('A4', 'portiate');
 // return $pdf->download($filename.'.pdf');
      // return $pdf->stream();

    }

public  function InvoicePDF($id)
    {


///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
          $allow= check_role(session::get('UserID'),'Invoice','PDF');
          if($allow[0]->Allow=='N')
          {
            return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
          }
          ////////////////////////////END SCRIPT ////////////////////////////////////////////////


           session::put('menu','Invoice');     
           $invoice_type = DB::table('invoice_type')->get();  

           $items = DB::table('item')->get();  
           $supplier = DB::table('supplier')->get();  
 
 $vhno = DB::table('invoice_master')->select(DB::raw('max(InvoiceMasterID)+1 as VHNO'))->get();  
 $company = DB::table('company')->where('CompanyID',1)->first();
 $invoice_mst = DB::table('v_invoice_master')->where('InvoiceMasterID',$id)->get();
 $invoice_det = DB::table('v_invoice_detail')->where('InvoiceMasterID',$id)->get();


 

   // return View ('invoice_pdf',compact('invoice_type','items','supplier','vhno','invoice_mst','invoice_det'));

 $filename = $invoice_mst[0]->InvoiceCode.'-'.$invoice_mst[0]->Date.'-PartyCode-'.$invoice_mst[0]->PartyID;

      $pdf = PDF::loadView ('invoice.invoice_pdf',compact('invoice_type','items','supplier','vhno','invoice_mst','invoice_det','company'));
   $pdf->setpaper('A4', 'portiate');
 // return $pdf->download($filename.'.pdf');
       return $pdf->stream();

    }



public  function Ajax_VHNO(request $request)
    {
        
 
  $d = array (


     'VocherTypeID' => $request->VocherTypeID,
    'VocherCode' => $request->VocherCode,
    'VHDate' => $request->VHDate
  );  

 
     $data = DB::table('voucher_master')
            ->select( DB::raw('LPAD(IFNULL(MAX(SUBSTR(Voucher,7)),0)+1,4,0) as vhno'))
            ->where ('VoucherCodeID',$request->VocherTypeID)
             ->get();

  // $data = DB::table('voucher_master')
  //           ->select( DB::raw('LPAD(IFNULL(MAX(SUBSTR(Voucher,7)),0)+1,4,0) as vhno'))
  //           ->where ('VoucherCodeID',$request->VocherTypeID)->where(DB::raw('DATE_FORMAT(Date,"%Y%m")'),$request->VHDate)
  //            ->get();
  

         return view('ajax_vhno',compact('data','d'));           
    
    }


    public  function Ajax_PVHNO(request $request)
    {
        
  $d = array (


     
    'VocherCode' => 'PC',
    'VHDate' => $request->VHDate
  );  

 
     $data = DB::table('pettycash_master')
            ->select( DB::raw('LPAD(IFNULL(MAX(SUBSTR(PettyVoucher,7)),0)+1,4,0) as vhno'))
            // ->where(DB::raw('DATE_FORMAT(Date,"%Y%m")'),$request->VHDate)
             ->get();

 
 

         return view('ajax_pvhno',compact('data','d'));           
    
    }

  

public function SalemanDashboard()
{

  $pagetitle='Saleman Dashboard';

  $party = DB::table('party')->get();
  return view ('saleman_dashboard',compact('pagetitle','party'));

}


    public function Dashboard()
  {


 
    session::put('menu', 'Dashboard');
    // $encrypted = Crypt::encryptString('Hello DevDojo');
    // print_r($encrypted);

    //     echo "<br>";

    // $encrypted = crypt::decryptString($encrypted);
    // print_r($encrypted);

    //     die;

    // if(session::get('UserType')=='OM')
    //              {

    //                return redirect('Login')->with('error','Access Denied!')->with('class','success');

    //              }

    $start_date = date('Y-01-01');
    $end_date = date('Y-m-t');



    $pagetitle = 'Dashboard';

    $invoice_master = DB::table('invoice_master')
      ->select(DB::raw('ifnull(sum(IFNULL(Paid,0)),0) as Paid'))->where('Date', date('Y-m-d'))->get();

    $v_cashflow = DB::table('v_cashflow')->where('Year', date('Y'))->orderBy('mMonthName')->get();

    $data = array();

    foreach ($v_cashflow as $key => $value) {

      $cashflow_chart[] = $value->Balance;
    }

    // todays income
    $expense = DB::table('v_journal')
      ->select(DB::raw('sum(if(ISNULL(Cr),0,Cr))-sum(if(ISNULL(Dr),0,Dr)) as Balance'))
      ->where('CODE', 'R')
      ->where(DB::raw('DATE_FORMAT(Date,"%Y-%m-%d")'), date('Y-m-d'))
      ->get();

    $revenue = DB::table('v_journal')
      ->select(DB::raw('sum(if(ISNULL(Cr),0,Cr))-sum(if(ISNULL(Dr),0,Dr)) as Balance'))
      ->where('CODE', 'R')
      ->where(DB::raw('DATE_FORMAT(Date,"%Y-%m")'), date('Y-m'))
      ->get();

    $r = DB::table('v_journal')
      ->select(DB::raw('sum(if(ISNULL(Cr),0,Cr))-sum(if(ISNULL(Dr),0,Dr)) as Balance'))
      ->whereBetween('Date', array($start_date, $end_date))
      ->where('CODE', 'R')
      ->get();

    $e = DB::table('v_journal')
      ->select(DB::raw('sum(if(ISNULL(Dr),0,Dr))-sum(if(ISNULL(Cr),0,Cr)) as Balance'))
      ->whereBetween('Date', array($start_date, $end_date))
      ->where('CODE', 'E')
      ->get();

    $r = ($r[0]->Balance == null) ? '0' :  $r[0]->Balance;
    $e = ($e[0]->Balance == null) ? '0' :  $e[0]->Balance;

    $profit_loss = abs($r) - abs($e);

    $cash = DB::table('v_journal')
      ->select('ChartOfAccountName','ChartOfAccountID',  DB::raw('sum(if(ISNULL(Dr),0,Dr)) - sum(if(ISNULL(Cr),0,Cr)) as Balance'))
      ->whereIn('Category', ['CASH','BANK','CARD'])
      // ->where('ChartOfAccountID',$request->ChartOfAccountID)
      ->groupBy('ChartOfAccountName','ChartOfAccountID')
      ->get();

    $cash1 = DB::table('v_income_expense')->where('yDate', date('Y'))->orderby('mDate')->get();
    $exp_chart = DB::table('v_expense_chart')->where('MonthName', date('F-Y'))->get();
 
    // $party_balance = DB::table('v_journal')
    //            ->select('ChartOfAccountName',  DB::raw('sum(if(ISNULL(Dr),0,Dr)) - sum(if(ISNULL(Cr),0,Cr)) as Balance'))
    //            ->whereIn('ChartOfAccountID',[110400])

    //         // ->where('ChartOfAccountID',$request->ChartOfAccountID)
    //            ->groupBy('ChartOfAccountName')
    //                  ->get(); 

    //110400

    $party_balance = DB::table('v_party_bal')
      ->select(DB::raw('sum(if(ISNULL(Balance),0,Balance)) as Balance'))
      ->get();

    $ticket_register = DB::table('v_invoice_detail')
      ->select('SalemanName', DB::raw('count(*) as TotalInvoices'), DB::raw('sum(Fare) as Fare'), DB::raw('ROUND(sum(Service), 2) as Service'), DB::raw('sum(ItemTotal) as Total'), DB::raw('sum(TaxAmount) as Taxable'), DB::raw('sum(0) as Discount'))
      ->whereBetween('Date', array(date('Y-m-1'), date('Y-m-d')))
      ->groupBy('SalemanName')
      // ->orderBy('Date')
      ->get();
    

    $invoice_summary = DB::table('v_invoice_detail')
      ->select(
        DB::raw('count(*) as TotalInvoices'), 
        DB::raw('sum(Fare) as Fare'), 
        DB::raw('sum(Service) as Service'), 
        DB::raw('sum(ItemTotal) as Total'), 
        DB::raw('sum(TaxAmount) as Taxable'),
        DB::raw('sum(0) as Discount'))
      ->whereBetween('Date', array(date('Y-m-1'), date('Y-m-d')))
      // ->orderBy('Date')
      ->get();
    
$date1 = date_create(date('Y-m-1'));   // First day of the month
$date2 = date_create(date('Y-m-d'));   // Current date

$interval = $date1->diff($date2);
$diff = ($interval->days == 0) ? 1 : $interval->days + 1;  // Adding 1 to include today's date

$avg = ($invoice_summary[0]->Service / $diff);  // Average based on total days including today
echo $diff;
    // $invoice_summary = DB::table('v_invoice_detail1')
    //                  ->select (DB::raw('count(*) as TotalInvoices'),DB::raw('sum(Fare) as Fare'), DB::raw('sum(Service) as Service'),DB::raw('sum(Total) as Total'),DB::raw('sum(Taxable) as Taxable'),DB::raw('sum(Discount) as Discount'))
    //                     ->whereBetween('Date',array($request->StartDate,$request->EndDate))
    //                     // ->orderBy('Date')
    //                     ->get();

    // echo json_encode($ticket_register->pluck('SalemanName')); 
    // echo "<br>";

    // echo json_encode($ticket_register->pluck('TotalInvoices')); 

    //  echo "<br>";

    // echo json_encode($ticket_register->pluck('Service')); 
    // die;


   

     $sale_report = DB::table('v_invoice_detail')
    ->select('ItemName', DB::raw('count(InvoiceMasterID) as Total'))
    ->whereBetween('date', array(date('Y-m-1'), date('Y-m-d')))
    ->groupBy('ItemName')
    ->get();


 
 
 
     return view('dashboard', compact('pagetitle', 'v_cashflow', 'invoice_master', 'expense', 'revenue', 'profit_loss', 'cash', 'cash1', 'exp_chart', 'party_balance', 'ticket_register', 'avg','sale_report'));
  }



  public  function Item()
    {

///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
$allow= check_role(session::get('UserID'),'Item/Inventory','List / Create');
if(!$allow->isEmpty())
{
    if($allow[0]->Allow=='N')
    {
    return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
    }
 }
 else

 {
return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 } 
////////////////////////////END SCRIPT ////////////////////////////////////////////////

     session::put('menu','Item');     
   $pagetitle='Item';

   $item = DB::table('item')->get();
    return view ('item',compact('pagetitle','item'));
    }


 public  function ItemSave(request $request)
  {
    ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
$allow= check_role(session::get('UserID'),'Item/Inventory','List / Create');
if(!$allow->isEmpty())
{
    if($allow[0]->Allow=='N')
    {
    return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
    }
 }
 else

 {
return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 } 
////////////////////////////END SCRIPT ////////////////////////////////////////////////



    $this->validate($request,[

                   'ItemCode'=>'required',
                  
                   'ItemName'=>'required',
                  
                  
                      
                   
                   
                ],
              [
                'ItemCode.required' => 'Item Code is required',
                'ItemName.required' => 'Item Name is required',
                
                  
                     
              ]);


            $data = array(
                                   'ItemCode' => $request->input('ItemCode'), 
                                  'ItemName' => $request->input('ItemName'), 
                                  'Taxable' => $request->input('Taxable'), 
                                  'Percentage' => $request->input('Percentage'), 
                                  
                          );
          
 

         

         $id= DB::table('item')->insertGetId($data);
                             
        return redirect ('Item')->with('error', 'Save Successfully.')->with('class','success');
   }


public  function ItemEdit($id)
    {


      ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
$allow= check_role(session::get('UserID'),'Item/Inventory','Update');
if(!$allow->isEmpty())
{
    if($allow[0]->Allow=='N')
    {
    return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
    }
 }
 else

 {
return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 } 
////////////////////////////END SCRIPT ////////////////////////////////////////////////



    session::put('menu','Item');     
   $pagetitle='Item';

 

    $item = DB::table('item')->where('ItemID',$id)->get();


    return view ('item_edit',compact('pagetitle','item'));
    }



public  function ItemUpdate(request $request)
        {

      ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
$allow= check_role(session::get('UserID'),'Item/Inventory','Update');
if(!$allow->isEmpty())
{
    if($allow[0]->Allow=='N')
    {
    return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
    }
 }
 else

 {
return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 } 
////////////////////////////END SCRIPT ////////////////////////////////////////////////

              $this->validate($request,[

                   'ItemCode'=>'required',
                  
                   'ItemName'=>'required',
                  
                 
                      
                   
                   
                ],
              [
                'ItemCode.required' => 'Item Code is required',
                'ItemName.required' => 'Item Name is required',
                
                  
                     
              ]);


 

             $data = array(
                                   'ItemCode' => $request->input('ItemCode'), 
                                  'ItemName' => $request->input('ItemName'), 
                                  'Taxable' => $request->input('Taxable'), 
                                  'Percentage' => $request->input('Percentage'), 
                                  
                          );
 


 


            $id= DB::table('item')->where('ItemID',$request->input('ItemID'))->update($data);
            
            
          
                    
        return redirect ('Item')->with('error', 'Updated Successfully.')->with('class','success');
        }


          public  function ItemDelete($id)
            {
                        
       ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
$allow= check_role(session::get('UserID'),'Item/Inventory','Delete');
if(!$allow->isEmpty())
{
    if($allow[0]->Allow=='N')
    {
    return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
    }
 }
 else

 {
return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 } 
////////////////////////////END SCRIPT ////////////////////////////////////////////////           
            
            $id = DB::table('item')->where('ItemID',$id)->delete();

            return redirect('Item')->with('error','Deleted Successfully')->with('class','success');
            
            
            }



 public  function Supplier()
    {

///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
$allow= check_role(session::get('UserID'),'Supplier','List / Create');
if(!$allow->isEmpty())
{
    if($allow[0]->Allow=='N')
    {
    return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
    }
 }
 else

 {
return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 } 
////////////////////////////END SCRIPT ////////////////////////////////////////////////

    session::put('menu','Supplier');     
   $pagetitle='Supplier';

 

   $supplier = DB::table('v_supplier')->get();
   $supplier_category = DB::table('supplier_category')->get();
    return view ('supplier',compact('pagetitle','supplier','supplier_category'));
    }



      public  function SaveSupplier(request $request)
        {



///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
$allow= check_role(session::get('UserID'),'Supplier','List / Create');
if(!$allow->isEmpty())
{
    if($allow[0]->Allow=='N')
    {
    return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
    }
 }
 else

 {
return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 } 
////////////////////////////END SCRIPT ////////////////////////////////////////////////



          $this->validate($request,[
                  
                   'SupplierName'=>'required',
                  
                   
                ],
              [
                'SupplierCatID.required' => 'Suppier Type  is required',
                'SupplierName.required' => 'Supplier Name is required',
                
                  
                     
              ]);




            $data = array(
                                  
                                  'SupplierCatID' => $request->input('SupplierCatID'), 
                                  'SupplierName' => $request->input('SupplierName'), 
                                  'Address' => $request->input('Address'), 
                                  'Phone' => $request->input('Phone'), 
                                  'Email' => $request->input('Email'), 
                                  'Active' => $request->input('Active'), 
                                  'InvoiceDueDays' => $request->input('InvoiceDueDays'), 
                                  
                                  
                                  
                          );
          


            $id= DB::table('supplier')->insertGetId($data);
            
            
          
                    
        return redirect ('Supplier')->with('error', 'Save Successfully.')->with('class','success');
        }



public  function SupplierEdit($id)
    {



///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
$allow= check_role(session::get('UserID'),'Supplier','Update');
if(!$allow->isEmpty())
{
    if($allow[0]->Allow=='N')
    {
    return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
    }
 }
 else

 {
return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 } 
////////////////////////////END SCRIPT ////////////////////////////////////////////////


    session::put('menu','Supplier');     
   $pagetitle='Supplier';

 

   $supplier = DB::table('v_supplier')->where('SupplierID',$id)->get();
   $supplier_category = DB::table('supplier_category')->get();
    return view ('supplier_edit',compact('pagetitle','supplier','supplier_category'));
    }



public  function SupplierUpdate(request $request)
        {

///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
$allow= check_role(session::get('UserID'),'Supplier','Update');
if(!$allow->isEmpty())
{
    if($allow[0]->Allow=='N')
    {
    return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
    }
 }
 else

 {
return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 } 
////////////////////////////END SCRIPT ////////////////////////////////////////////////
          $this->validate($request,[
                   
                   'SupplierName'=>'required',
                  
                  
                ],
              [
                'SupplierCatID.required' => 'Suppier Type  is required',
                'SupplierName.required' => 'Supplier Name is required',
                
                  
                     
              ]);




            $data = array(
                                  
                                  'SupplierCatID' => $request->input('SupplierCatID'), 
                                  'SupplierName' => $request->input('SupplierName'), 
                                  'Address' => $request->input('Address'), 
                                  'Phone' => $request->input('Phone'), 
                                  'Email' => $request->input('Email'), 
                                  'Active' => $request->input('Active'), 
                                  'InvoiceDueDays' => $request->input('InvoiceDueDays'), 
                                  
                                  
                                  
                          );
 





            $id= DB::table('supplier')->where('SupplierID',$request->input('SupplierID'))->update($data);
            
            
          
                    
        return redirect ('Supplier')->with('error', 'Updated Successfully.')->with('class','success');
        }
  public  function SupplierDelete($id)
   {


    ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
$allow= check_role(session::get('UserID'),'Supplier','Delete');
if(!$allow->isEmpty())
{
    if($allow[0]->Allow=='N')
    {
    return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
    }
 }
 else

 {
return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 } 
////////////////////////////END SCRIPT ////////////////////////////////////////////////


                        
    $id = DB::table('supplier')->where('SupplierID',$id)->delete();

    return redirect('Supplier')->with('error','Deleted Successfully')->with('class','success');
            
            
    }

// parties 

public  function Parties()
    {



  
    ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
$allow= check_role(session::get('UserID'),'Party / Customers','List / Create');
if(!$allow->isEmpty())
{
    if($allow[0]->Allow=='N')
    {
    return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
    }
 }
 else

 {
return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 } 
////////////////////////////END SCRIPT ////////////////////////////////////////////////


    session::put('menu','Party');     
   $pagetitle='Parties';

$party_category = DB::table('party_category')->get();
 

   $party = DB::table('v_party')->get();
     return view ('party',compact('pagetitle','party','party_category'));
    }



      public  function SaveParties(request $request)
        {
 ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
$allow= check_role(session::get('UserID'),'Party / Customers','List / Create');
if(!$allow->isEmpty())
{
    if($allow[0]->Allow=='N')
    {
    return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
    }
 }
 else

 {
return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 } 
////////////////////////////END SCRIPT ////////////////////////////////////////////////

          $this->validate($request,[
                    'PartyName'=>'required',
                    'Mobile'=>'required|unique:party,Mobile',
                  
                   'Active'=>'required',
                  
                   
                ],
              [
                 'PartyName.required' => 'Party / Cusomter Name is required',
                
                  
                     
              ]);




            $data = array(
                                  
                             'PartyCategoryID' => $request->input('PartyCategoryID'), 
                                   'PartyName' => $request->input('PartyName'), 
                                  'Address' => $request->input('Address'), 
                                  'Phone' => $request->input('Phone'), 
                                  'Mobile' => $request->input('Mobile'), 
                                  'Email' => $request->input('Email'), 
                                  'Website' => $request->input('Website'), 
                                  'Active' => $request->input('Active'), 
                                  'Password' => $request->input('Password'), 
                                  'InvoiceDueDays' => $request->input('InvoiceDueDays'), 
                                  
                                  
                                  
                          );
          


            $id= DB::table('party')->insertGetId($data);
            
            
          
                    
        return redirect ('Parties')->with('error', 'Save Successfully.')->with('class','success');
        }



public  function PartiesEdit($id)
    {

       ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
$allow= check_role(session::get('UserID'),'Party / Customers','Update');
if(!$allow->isEmpty())
{
    if($allow[0]->Allow=='N')
    {
    return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
    }
 }
 else

 {
return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 } 
////////////////////////////END SCRIPT ////////////////////////////////////////////////


    session::put('menu','Party');     
   $pagetitle='Party';

 

   $party = DB::table('party')->where('PartyID',$id)->get();
   $party_category = DB::table('party_category')->get();

   

    return view ('party_edit',compact('pagetitle','party','party_category'));
    }



public  function PartiesUpdate(request $request)
        {



     ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
$allow= check_role(session::get('UserID'),'Party / Customers','Update');
if(!$allow->isEmpty())
{
    if($allow[0]->Allow=='N')
    {
    return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
    }
 }
 else

 {
return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 } 
////////////////////////////END SCRIPT ////////////////////////////////////////////////


   $this->validate($request, [
    'PartyName' => 'required',
    'Mobile' => 'required|unique:party,Mobile,' . $request->PartyID . ',PartyID', // Use PartyID here
    'Active' => 'required',
], [
    'PartyName.required' => 'Party / Customer Name is required',
    'Mobile.unique' => 'This Mobile number is already taken.',
]);



            $data = array(
                                  
                                   'PartyCategoryID' => $request->input('PartyCategoryID'), 
                                   'PartyName' => $request->input('PartyName'), 
                                  'Address' => $request->input('Address'), 
                                  'Phone' => $request->input('Phone'), 
                                  'Mobile' => $request->input('Mobile'), 
                                  'Email' => $request->input('Email'), 
                                  'Website' => $request->input('Website'), 
                                  'Active' => $request->input('Active'), 
                                  'Password' => $request->input('Password'), 
                                  'InvoiceDueDays' => $request->input('InvoiceDueDays'), 
                                  
                                  
                                  
                          );
 





            $id= DB::table('party')->where('PartyID',$request->input('PartyID'))->update($data);
            
            
          
                    
        return redirect ('Parties')->with('error', 'Updated Successfully.')->with('class','success');
        }
  public  function PartiesDelete($id)
   {


      ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
$allow= check_role(session::get('UserID'),'Party / Customers','Delete');
if(!$allow->isEmpty())
{
    if($allow[0]->Allow=='N')
    {
    return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
    }
 }
 else

 {
return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 } 
////////////////////////////END SCRIPT ////////////////////////////////////////////////

   
                        
    $id = DB::table('party')->where('PartyID',$id)->delete();

    return redirect('Parties')->with('error','Deleted Successfully')->with('class','success');
            
            
    }

  public  function ChartOfAcc()
    {


///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
$allow= check_role(session::get('UserID'),'Chart of Account','List / Create');
if(!$allow->isEmpty())
{
    if($allow[0]->Allow=='N')
    {
    return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
    }
 }
 else

 {
return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 } 
////////////////////////////END SCRIPT ////////////////////////////////////////////////


     
         session::put('menu','ChartOfAcc');     
   $pagetitle='ChartOfAcc';    
$chartofaccount = DB::table('chartofaccount')->get();
$chart = DB::table('chartofaccount')->get();
 
    return view ('chart_of_account',compact('pagetitle','chartofaccount','chart'));
    }

 
 





  

       
      

              

public function UserProfile()
     {

         $v_users= DB::table('user')->where('UserID',session::get('UserID'))->get();



        return  view ('user_profile',compact('v_users'));
     }

     public function ChangePassword()
     {

         $v_users= DB::table('user')->where('UserID',session::get('UserID'))->get();

        return  view ('change_password',compact('v_users'));
     }

public function UpdatePassword(request $request)
     {

                  $user= DB::table('user')->where('UserID',session::get('UserID'))->get();

                  if($user[0]->Password!=$request->input('old_password'))
                  {
                    
                   
                     return redirect('ChangePassword')->with('error','Old password doesnot matched')->with('class','danger');
          }
                   

                                      
 


         $this->validate($request,[
          
         'old_password'=>'required',         
         'new_password'=>'required|min:6',
         'new_confirm_passowrd' => 'required_with:new_password|same:new_password|min:6'
      ]);
    // ,[
    //   'old_password.required' => 'Old Password is required',
    //        'new_password.required' => 'New Password is required ',
    //        'new_confirm_passowrd.required' => 'Confirm Password is required '
           
    // ]);

        $data = array 
        (
                'Password' => $request->input('new_password')
                
                
        );


        $id= DB::table('users')->where('UserID',session::get('UserID'))->update($data);
        return redirect('Dashboard')->with('error','Password updated Successfully')->with('class','success');
     }


 


 

public function Role($UserID)
  {


  ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
$allow= check_role(session::get('UserID'),'User Rights','Assign');
if(!$allow->isEmpty())
{
    if($allow[0]->Allow=='N')
    {
    return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
    }
 }
 else

 {
return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 } 
////////////////////////////END SCRIPT ////////////////////////////////////////////////
   

     $pagetitle='User Rights & Control';
    $users = DB::table('user')->where('UserID',$UserID)->get();

 
    $role = DB::table('role')->select('Table')->distinct()->get();

   
    return view ('role',compact('pagetitle','role','users'));

  }


  public function RoleView($UserID)
  {



// $check = DB::table('user_role')->where('UserID',session::get('UserID'))
//                     ->where('Table','User Rights')
//                     ->where('Action','Assign')
//                     ->get();



 ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
$allow= check_role(session::get('UserID'),'User Rights','Assign');


if(!$allow->isEmpty())
{
    if($allow[0]->Allow=='N')
    {
    return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
    }
 }
 else

 {
return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 }   
////////////////////////////END SCRIPT ////////////////////////////////////////////////
   

    $pagetitle='User Rights & Control';
    $users = DB::table('user')->where('UserID',$UserID)->get();
 
    $role = DB::table('role')->select('Table')->distinct()->get();



   
    return view ('view_role',compact('pagetitle','role','users'));

  }


public function RoleSave(request $request)
{
   
  ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
$allow= check_role(session::get('UserID'),'User Rights','Assign');
if(!$allow->isEmpty())
{
    if($allow[0]->Allow=='N')
    {
    return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
    }
 }
 else

 {
return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 } 
////////////////////////////END SCRIPT ////////////////////////////////////////////////


 
$TableName=$request->TableName;
$Action=$request->Action;
$Allow=$request->Allow;

$tot=count($request->TableName);
// echo count($box); // count how many values in array
for($i=0; $i<$tot; $i++)
{
// echo $TableName[$i] .'-' . $Action[$i] .'-'.  $Allow[$i] . "<BR>";

 $data = array(

 'UserID' =>$request->UserID,
'Table' =>$TableName[$i],
'Action' =>$Action[$i],
'Allow' =>$Allow[$i],


              );


  
  $id= DB::table('user_role')->insertGetId($data);

  

}


return redirect('User')->with('error','User perission saved Successfully')->with('class','success');



}


public function RoleUpdate(request $request)
{
   
  ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
$allow= check_role(session::get('UserID'),'User Rights','Assign');
if(!$allow->isEmpty())
{
    if($allow[0]->Allow=='N')
    {
    return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
    }
 }
 else

 {
return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 } 
////////////////////////////END SCRIPT ////////////////////////////////////////////////



$id = DB::table('user_role')->where('UserID',$request->UserID)->delete();

 
$TableName=$request->TableName;
$Action=$request->Action;
$Allow=$request->Allow;

$tot=count($request->TableName);
// echo count($box); // count how many values in array
for($i=0; $i<$tot; $i++)
{
// echo $TableName[$i] .'-' . $Action[$i] .'-'.  $Allow[$i] . "<BR>";

 $data = array(

 'UserID' =>$request->UserID,
'Table' =>$TableName[$i],
'Action' =>$Action[$i],
'Allow' =>$Allow[$i],


              );


  
  $id= DB::table('user_role')->insertGetId($data);

  

}

return redirect('User')->with('error','User perission saved Successfully')->with('class','success');


}



public function SendEMail(request $request)
{

   $email=$request->input('Email');
  // $email = ['kashif@inu.edu.pk', 'kashif_mushtaq2008@htomail.com','kashif.mushtaq2050@gmail.com'];

 
   $data = array (

                 'Name' => $request->input('Name'),
                 'Email' => $request->input('Email'),
                 'Subject' => $request->input('Subject'),
                 'Message' => $request->input('Message'),
              
         
                  
        );
   Mail::to($email) ->send(new SendMail($data));
   return redirect($request->input('PageLink'))->with('error','Email sent!')->with('class','success');

}
 


 public function ComposeEmail($EmployeeID)
 {
  $pagetitle = 'Compose Email';

$employee =  DB::table('v_employee')->where('EmployeeID',$EmployeeID)->get();
return view ('compose_email',compact('employee','pagetitle'));

  }

public function ForgotPassword()
{
  return view ('forgot_password');
}

public function SendForgotEmail(request $request)
{   
      


      if($request->StaffType=='Management')
        {

         $username = $request->input('Email');
  

        $user=DB::table('users')->where('Email', '=', $username )
                                ->get(); 

             
                           if(count($user)>0)
                            {   
                      
                           $email=$user[0]->Email;
                 
                 
                   // $data = array (

                   //               'Name' => $request->input('Name'),
                   //               'Email' => $request->input('Email'),
                   //               'Subject' => $request->input('Subject'),
                   //               'Message' => $request->input('Message'),
                        
                   //      );
                   //Mail::to($email) ->send(new SendMail($data));
                                   return redirect ('EmailPin')->with('error','Enter Code')->with('class','success');
                 
                     
                            }
                            else
                            {   

                                return redirect('ForgotPassword')->with('error','Invalid Email')->with('class','success');


                                 }  

        }

          else

          {

        $username = $request->input('Email');
  

        $data=DB::table('employee')->where('Email', '=', $username )
                                 // ->where('Active', '=', 'Y' )
                                ->get(); 


                     if(count($data)>0)
                      {   
                   
                    $data[0]->Email;
                     
           return redirect('EmailPin')->with('error','Enter Code')->with('class','success');
           
                          }
                         else

                         {   
                          //session::flash('error', 'Invalid username or Password. Try again'); 

                          return redirect ('ForgotPassword')->withinput($request->all())->with('error', 'Invalid Email. Try again');
                         }
          }
          // for staff login
}


public function EmailPin()
{   
      return view ('email_pin'); 
}

 
  
  public function NewPassword(request $request)
  {   
      $employee = DB::table('employee')->get();
       
  }

  public function UpdateNewPassword(request $request)
  {   
      $employee = DB::table('employee')->get();
      
  }


  public function DepositExport($type) {

        // $employees = DB::table('v_property')->get();

        

         

        $fcb = DB::table('v_fcb')->get();

 

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'S.NO');
        $sheet->setCellValue('B1', 'ID');
        $sheet->setCellValue('C1', 'Agent');
        $sheet->setCellValue('D1', 'FTD Amount');
        $sheet->setCellValue('E1', 'Date');
        $sheet->setCellValue('F1', 'Compliant');
        $sheet->setCellValue('G1', 'KYC Sent');
        $sheet->setCellValue('H1', 'Dialer');
        
        $rows = 2;
        foreach($fcb as $key => $value){
            
        $sheet->setCellValue('A' . $rows, ++$key);
        $sheet->setCellValue('B' . $rows, $value->ID);
        $sheet->setCellValue('C' . $rows, $value->FirstName);
        $sheet->setCellValue('D' . $rows, $value->FTDAmount);
        $sheet->setCellValue('E' . $rows, $value->Date);
        $sheet->setCellValue('F' . $rows, $value->Compliant);
        $sheet->setCellValue('G' . $rows, $value->KYCSent);
        $sheet->setCellValue('H' . $rows, $value->Dialer);
        
        $rows++;
        }


       $fileName = "Deposit.".$type;
if($type == 'xlsx') {
$writer = new Xlsx($spreadsheet);
} else if($type == 'xls') {
$writer = new Xls($spreadsheet);
}
$writer->save($fileName);
header("Content-Type: application/vnd.ms-excel");
return redirect(url('/')."/".$fileName);

        }

 

 public function PartyLedger()
 {   

///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
$allow= check_role(session::get('UserID'),'Party Ledger','View');
if(!$allow->isEmpty())
{
    if($allow[0]->Allow=='N')
    {
    return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
    }
 }
 else

 {
return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 } 
////////////////////////////END SCRIPT ////////////////////////////////////////////////

    session::put('menu','PartyLedger');     
       $pagetitle='Party Ledger';
$party = DB::table('v_party')->get();
$voucher_type = DB::table('voucher_type')->get();
       $chartofaccount = DB::table('chartofaccount')
        ->where('ChartOfAccountID',110400)->get();
      return view ('party_ledger',compact('pagetitle','party','voucher_type','chartofaccount')); 
 }


 public function PartyLedger1(request $request)
 {   

 ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
$allow= check_role(session::get('UserID'),'Party Ledger','View');
if(!$allow->isEmpty())
{
    if($allow[0]->Allow=='N')
    {
    return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
    }
 }
 else

 {
return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 } 
////////////////////////////END SCRIPT ////////////////////////////////////////////////
 




    session::put('menu','PartyLedger');     
       $pagetitle='Party Ledger';

 
       session::put('StartDate',$request->StartDate);
       session::put('EndDate',$request->EndDate);
      


$vouchertype = DB::table('voucher_type')->where('VoucherTypeID',$request->VoucherTypeID)->get();

$where = array();
 
if($request->VoucherTypeID>0) 
{

 $where = Arr::add( $where, 'JournalType', $vouchertype[0]->VoucherCode);

}

 
if($request->PartyID>0) 
{

$where = Arr::add( $where, 'PartyID', $request->PartyID);

}


$party = DB::table('v_party')->where('PartyID',$request->PartyID)->get(); 


if($party[0]->PartyCategoryID==2)
{
 


 $sql = DB::table('journal')
            ->select( DB::raw('sum(if(ISNULL(Dr),0,Dr)-if(ISNULL(Cr),0,Cr)) as Balance'))
            // ->where('PartyID',$request->PartyID)
            ->where($where)
            ->whereIn('ChartOfAccountID',[210100,110400]) //  A/C PAYABLE ,  A/C RECEIVABLE. 
              ->where('Date','<',$request->StartDate)
              ->get();

            // ->whereBetween('date',array($request->StartDate,$request->EndDate))

  $journal = DB::table('v_journal')->where('PartyID',$request->PartyID)
        ->whereBetween('Date',array($request->StartDate,$request->EndDate))
        ->where($where)
            ->whereIn('ChartOfAccountID',[210100,110400]) //  A/C PAYABLE ,  A/C RECEIVABLE. 
        ->orderBy('Date', 'asc')
        ->get();
     
}
else
{


 $sql = DB::table('journal')
            ->select( DB::raw('sum(if(ISNULL(Dr),0,Dr)-if(ISNULL(Cr),0,Cr)) as Balance'))
            // ->where('PartyID',$request->PartyID)
            ->where($where)
            ->whereIn('ChartOfAccountID',[110400]) // A/C RECEIVABLE. 
              ->where('Date','<',$request->StartDate)->get();
            // ->whereBetween('date',array($request->StartDate,$request->EndDate))


$journal = DB::table('v_journal')->where('PartyID',$request->PartyID)
        ->whereBetween('Date',array($request->StartDate,$request->EndDate))
        ->where($where)
            ->whereIn('ChartOfAccountID',[110400])  // A/C RECEIVABLE.  
        ->orderBy('Date', 'asc')
        ->get();

}
 
 
 
 
// dd($sql[0]->Balance);
// $sql= DB::select( DB::raw( 'SET @total := '.$sql[0]->Balance.''));
// $sql= DB::select( DB::raw( 'select @total as t'));

        $sql[0]->Balance = ($sql[0]->Balance ==null) ? '0' :  $sql[0]->Balance;

         // $a = DB::select(DB::raw('select * from v_journal where PartyID = @total'));
         // $journal = DB::select(DB::raw('SELECT a.JournalID, a.ChartOfAccountID, a.*, IF(ISNULL(a.Dr),0,a.Dr) as Dr, a.Cr,sum(if(ISNULL(b.Dr),0,b.Dr)-if(ISNULL(b.Cr),0,b.Cr))+'.$sql[0]->Balance.' as Balance FROM   v_journal a,  v_journal b WHERE b.JournalID <= a.JournalID and a.PartyID='.$request->PartyID.' and b.PartyID='.$request->PartyID.' and a.ChartOfAccountID=110400 and b.ChartOfAccountID=110400 GROUP BY a.JournalID, a.ChartOfAccountID, a.Dr, a.Cr ORDER BY a.JournalID'));
        // $a = DB::table('v_journal')->where('PartyID',DB::raw( '@total'))->get();


       $party = DB::table('party')->where('PartyID',$request->PartyID)->get();


  

//          $pdf = PDF::loadView ('party_ledger1pdf',compact('journal','pagetitle','sql' ,'party')); 
// //return $pdf->download('pdfview.pdf');
//    $pdf->setpaper('A4', 'portiate');
//       return $pdf->stream();
      
      // dd($journal->toSql());
// $sql_with_bindings = str_replace_array('?', $journal->getBindings(), $journal->toSql());

// dd($sql_with_bindings);

     // $journal = DB::table('v_journal')->where('PartyID',1002)->where('ChartOfAccountID',110400)->get();
       return view ('party_ledger1',compact('journal','pagetitle','sql' ,'party')); 
 }






 public function PartyLedger1PDF(request $request)
 {   
 
///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
 
////////////////////////////END SCRIPT ////////////////////////////////////////////////
 
session::put('menu','PartyLedger');     
$pagetitle='Party Ledger';

 
session::put('StartDate',$request->StartDate);
session::put('EndDate',$request->EndDate);
      

$vouchertype = DB::table('voucher_type')->where('VoucherTypeID',$request->VoucherTypeID)->get();

$where = array();


 
if($request->VoucherTypeID>0) 
{
 $where = Arr::add( $where, 'JournalType', $vouchertype[0]->VoucherCode);
}
 
if($request->PartyID>0) 
{
$where = Arr::add( $where, 'PartyID', $request->PartyID);
}

$party = DB::table('v_party')->where('PartyID',$request->PartyID)->get(); 

// Set ChartOfAccountIDs based on PartyCategoryID condition
$chartOfAccountIDs = [110400]; // Default to A/C RECEIVABLE
if ($party[0]->PartyCategoryID == 2) {
    $chartOfAccountIDs = [110400, 210100]; // Include A/C PAYABLE if PartyCategoryID is 2
}

// Optimized balance query using COALESCE to handle null values
$sql = DB::table('journal')
    ->selectRaw('sum(COALESCE(Dr, 0) - COALESCE(Cr, 0)) as Balance')
    ->where($where)
    ->whereIn('ChartOfAccountID', $chartOfAccountIDs)
    ->where('Date', '<', $request->StartDate)->get();

// Execute balance query
$balance = $sql[0]->Balance; // Fetch balance directly

// Optimized journal query by combining the where conditions
$journal = DB::table('journal')
    ->where('PartyID', $request->PartyID)
    ->whereBetween('Date', [$request->StartDate, $request->EndDate])
    ->where($where)
    ->whereIn('ChartOfAccountID', $chartOfAccountIDs)
    ->orderBy('Date', 'asc')
     ->get();

// $sql[0]->Balance = ($sql[0]->Balance ==null) ? '0' :  $sql[0]->Balance;

$party = DB::table('party')->where('PartyID',$request->PartyID)->get();

$pdf = PDF::loadView ('party_ledger1pdf',compact('journal','pagetitle','sql' ,'party')); 
//return $pdf->download('pdfview.pdf');
$pdf->setpaper('A4', 'portiate');
$pdf->set_option('isPhpEnabled',true);
return $pdf->stream();
       
 }



 public function PartyLedger11PDF($PartyID,$StartDate,$EndDate)
 {  
     
     
     
 
///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
 
////////////////////////////END SCRIPT ////////////////////////////////////////////////
 
session::put('menu','PartyLedger');     
$pagetitle='Party Ledger';

 
session::put('StartDate',$StartDate);
session::put('EndDate',$EndDate);
      

 
$where = array();


 

$party = DB::table('v_party')->where('PartyID',$PartyID)->get(); 

// Set ChartOfAccountIDs based on PartyCategoryID condition
$chartOfAccountIDs = [110400, 210100]; // Default to A/C RECEIVABLE
if ($party[0]->PartyCategoryID == 2) {
    $chartOfAccountIDs = [110400, 210100]; // Include A/C PAYABLE if PartyCategoryID is 2
}

// Optimized balance query using COALESCE to handle null values
$sql = DB::table('journal')
    ->selectRaw('sum(COALESCE(Dr, 0) - COALESCE(Cr, 0)) as Balance')
    ->where('PartyID',$PartyID)
    ->whereIn('ChartOfAccountID', [110400, 210100])
    ->whereDate('Date', '<', $StartDate)
    ->get();

// Execute balance query
$balance = $sql[0]->Balance; // Fetch balance directly

 
// Optimized journal query by combining the where conditions
$journal = DB::table('journal')
    ->where('PartyID', $PartyID)
    ->whereBetween('Date', [$StartDate, $EndDate])
    ->where($where)
    ->whereIn('ChartOfAccountID', [110400, 210100])
    ->orderBy('Date', 'asc')
     ->get();

// $sql[0]->Balance = ($sql[0]->Balance ==null) ? '0' :  $sql[0]->Balance;

$party = DB::table('party')->where('PartyID',$PartyID)->get();

$pdf = PDF::loadView ('party_ledger1pdf',compact('journal','pagetitle','sql' ,'party')); 
$pdf->setpaper('A4', 'portiate');
$pdf->set_option('isPhpEnabled',true);
// return $pdf->stream();
return $pdf->download($party[0]->PartyName.'.pdf');
       
 }





 

 public  function AdjustmentBalance()
    {

///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
$allow= check_role(session::get('UserID'),'Adjustment Balance','Create');
if(!$allow->isEmpty())
{
    if($allow[0]->Allow=='N')
    {
    return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
    }
 }
 else

 {
return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 } 
////////////////////////////END SCRIPT ////////////////////////////////////////////////
   $pagetitle='AdjustmentBalance';

           session::put('menu','AdjustmentBalance');     
           $voucher_type = DB::table('voucher_type')->where('VoucherTypeID',7)->get();  
            $party = DB::table('party')->get();  
  
 
 
    return view ('adjust_balance',compact('voucher_type','pagetitle','party'));
    }



public function AdjustmentBalanceSave(request $request)
{   

   ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
$allow= check_role(session::get('UserID'),'Adjustment Balance','Create');
if(!$allow->isEmpty())
{
    if($allow[0]->Allow=='N')
    {
    return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
    }
 }
 else

 {
return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 } 
////////////////////////////END SCRIPT ////////////////////////////////////////////////
        
           session::put('menu','AdjustmentBalance');     
           $pagetitle='AdjustmentBalance';
 list($InvoiceTypeID, $InvoiceTypeCode) = explode("-", $request->InvoiceType1);

   
  // dd($request->all());
      $voucher_mst = array(
               'VoucherCodeID' => $InvoiceTypeID, 
               'Voucher' => $request->input('Voucher'), 
               'Narration' => $request->input('Narration'), 
               'Date' => $request->input('VHDate'), 
               

      );

       // dd($invoice_mst);

      // $id= DB::table('')->insertGetId($data);
      
     $id= DB::table('voucher_master')->insertGetId($voucher_mst);


 
  if($request->CustomType==1) //discount allowed
  {
      $DISCOUNT_ALLOWED = array (
        'VoucherMstID' => $id, 
        'Voucher' => $request->input('Voucher'), 
         'Date' =>  $request->input('VHDate'), 
        'ChOfAcc' => 510104, // discount allowed
         'PartyID' => $request->PartyID,
        'Narration' => 'Discount allowed',
        'InvoiceNo' => null,
        'RefNo' => null,
        'Debit' => $request->Amount,   
        
    );

        $AR = array (
        'VoucherMstID' => $id, 
        'Voucher' => $request->input('Voucher'), 
         'Date' =>  $request->input('VHDate'), 
        'ChOfAcc' => 110400, //A/R
        'PartyID' => $request->PartyID,
        'Narration' => 'Discount allowed',
        'InvoiceNo' => null,
        'RefNo' => null,
        'Credit' => $request->Amount,   
        
    );

        

$id2= DB::table('voucher_detail')->insert($DISCOUNT_ALLOWED);
$id1= DB::table('voucher_detail')->insert($AR);


  }elseif ($request->CustomType==2) { //discount received

 $AR = array (
        'VoucherMstID' => $id, 
        'Voucher' => $request->input('Voucher'), 
         'Date' =>  $request->input('VHDate'), 
        'ChOfAcc' => 110400,
        'PartyID' => $request->PartyID,
        'Narration' => 'Discount received',
        'InvoiceNo' => null,
        'RefNo' => null,
        'Debit' => $request->Amount,   
        
    );


        $DISCOUNT_REC = array (
        'VoucherMstID' => $id, 
        'Voucher' => $request->input('Voucher'), 
         'Date' =>  $request->input('VHDate'), 
        'ChOfAcc' => 410152,
         'PartyID' => $request->PartyID,
        'Narration' => 'Discount received',
        'InvoiceNo' => null,
        'RefNo' => null,
        'Credit' => $request->Amount,   
        
    );

$id1= DB::table('voucher_detail')->insert($AR);
$id2= DB::table('voucher_detail')->insert($DISCOUNT_REC);

  }elseif ($request->CustomType==3) { //Increase receivable

    
     $AR = array (
        'VoucherMstID' => $id, 
        'Voucher' => $request->input('Voucher'), 
         'Date' =>  $request->input('VHDate'), 
        'ChOfAcc' => 110400, //A/R
        'PartyID' => $request->PartyID,
        'Narration' => 'Increase receivable',
        'InvoiceNo' => null,
        'RefNo' => null,
        'Debit' => $request->Amount,   
        
    );


        $INCREASE_REC = array (
        'VoucherMstID' => $id, 
        'Voucher' => $request->input('Voucher'), 
         'Date' =>  $request->input('VHDate'), 
        'ChOfAcc' => 210103, //Balance adjustment
         'PartyID' => $request->PartyID,
        'Narration' => 'Increase receivable',
        'InvoiceNo' => null,
        'RefNo' => null,
        'Credit' => $request->Amount,   
        
    );

$id1= DB::table('voucher_detail')->insert($AR);
$id2= DB::table('voucher_detail')->insert($INCREASE_REC);

  }elseif ($request->CustomType==4) { //Decrease receivable

   $DECREASE_REC = array (
        'VoucherMstID' => $id, 
        'Voucher' => $request->input('Voucher'), 
         'Date' =>  $request->input('VHDate'), 
        'ChOfAcc' => 210103, //Balance adjustment
         'PartyID' => $request->PartyID,
        'Narration' => 'Decrease receivable',
        'InvoiceNo' => null,
        'RefNo' => null,
        'Debit' => $request->Amount,   
        
    );


 $AR = array (
        'VoucherMstID' => $id, 
        'Voucher' => $request->input('Voucher'), 
         'Date' =>  $request->input('VHDate'), 
        'ChOfAcc' => 110400, //A/R
        'PartyID' => $request->PartyID,
        'Narration' => 'Decrease receivable',
        'InvoiceNo' => null,
        'RefNo' => null,
        'Credit' => $request->Amount,   
        
    );


     

$id2= DB::table('voucher_detail')->insert($DECREASE_REC);
$id1= DB::table('voucher_detail')->insert($AR);
    
  }elseif ($request->CustomType==5) { //Increased payable
    
        $BALANCE_ADJ = array (
        'VoucherMstID' => $id, 
        'Voucher' => $request->input('Voucher'), 
         'Date' =>  $request->input('VHDate'), 
        'ChOfAcc' => 210103, //Balance adjustment
         'SupplierID' => $request->SupplierID,
        'Narration' => 'Increased payable',
        'InvoiceNo' => null,
        'RefNo' => null,
        'Debit' => $request->Amount,   
        
    );

    $AP = array (
        'VoucherMstID' => $id, 
        'Voucher' => $request->input('Voucher'), 
         'Date' =>  $request->input('VHDate'), 
        'ChOfAcc' => 210100,  // A/P
        'SupplierID' => $request->SupplierID,
        'Narration' => 'Increased payable',
        'InvoiceNo' => null,
        'RefNo' => null,
        'Credit' => $request->Amount,   
        
    );    

$id1= DB::table('voucher_detail')->insert($AP);
$id2= DB::table('voucher_detail')->insert($BALANCE_ADJ);

  }elseif ($request->CustomType==6) { // Decrease payable
    


    $AP = array (
        'VoucherMstID' => $id, 
        'Voucher' => $request->input('Voucher'), 
         'Date' =>  $request->input('VHDate'), 
        'ChOfAcc' => 110400, // A/P
        'SupplierID' => $request->SupplierID,
        'Narration' => 'Decrease payable',
        'InvoiceNo' => null,
        'RefNo' => null,
        'Debit' => $request->Amount,   
        
    ); 

     $BALANCE_ADJ = array (
        'VoucherMstID' => $id, 
        'Voucher' => $request->input('Voucher'), 
         'Date' =>  $request->input('VHDate'), 
        'ChOfAcc' => 210103, //Balance adjustment
         'SupplierID' => $request->SupplierID,
        'Narration' => 'Decrease payable',
        'InvoiceNo' => null,
        'RefNo' => null,
        'Credit' => $request->Amount,   
        
    );



$id1= DB::table('voucher_detail')->insert($AP);
$id2= DB::table('voucher_detail')->insert($BALANCE_ADJ);

  }elseif ($request->CustomType==7) { // Fee charged / billed increased
    
      $AR = array (
        'VoucherMstID' => $id, 
        'Voucher' => $request->input('Voucher'), 
         'Date' =>  $request->input('VHDate'), 
        'ChOfAcc' => 110400, //A/R
        'PartyID' => $request->PartyID,
        'Narration' => 'Fee charged / billed increased',
        'InvoiceNo' => null,
        'RefNo' => null,
        'Debit' => $request->Amount,   
        
    ); 

     $FEE_CHARGED = array (
        'VoucherMstID' => $id, 
        'Voucher' => $request->input('Voucher'), 
         'Date' =>  $request->input('VHDate'), 
        'ChOfAcc' => 560111, //Fee charged
         'PartyID' => $request->PartyID,
        'Narration' => 'Fee charged / billed increased',
        'InvoiceNo' => null,
        'RefNo' => null,
        'Credit' => $request->Amount,   
        
    );



$id1= DB::table('voucher_detail')->insert($AR);
$id2= DB::table('voucher_detail')->insert($FEE_CHARGED);

  }elseif ($request->CustomType==8) { // Fee charged / billed decreased
    
    

     $FEE_CHARGED = array (
        'VoucherMstID' => $id, 
        'Voucher' => $request->input('Voucher'), 
         'Date' =>  $request->input('VHDate'), 
        'ChOfAcc' => 560111, //Fee charged
         'PartyID' => $request->PartyID,
        'Narration' => 'Fee charged / billed increased',
        'InvoiceNo' => null,
        'RefNo' => null,
        'Debit' => $request->Amount,   
        
    );
 $AR = array (
        'VoucherMstID' => $id, 
        'Voucher' => $request->input('Voucher'), 
         'Date' =>  $request->input('VHDate'), 
        'ChOfAcc' => 110400, //AR
        'PartyID' => $request->PartyID,
        'Narration' => 'Fee charged / billed increased',
        'InvoiceNo' => null,
        'RefNo' => null,
        'Credit' => $request->Amount,   
        
    );


$id2= DB::table('voucher_detail')->insert($FEE_CHARGED);
$id1= DB::table('voucher_detail')->insert($AR);


  }
  elseif ($request->CustomType==9) { //Fee bill / paid increase


  $FEE_CHARGED = array (
        'VoucherMstID' => $id, 
        'Voucher' => $request->input('Voucher'), 
         'Date' =>  $request->input('VHDate'), 
        'ChOfAcc' => 560111, //Fee charged
         'SupplierID' => $request->SupplierID,
        'Narration' => 'Fee bill / paid increase',
        'InvoiceNo' => null,
        'RefNo' => null,
        'Debit' => $request->Amount,   
        
    );


     $AP = array (
        'VoucherMstID' => $id, 
        'Voucher' => $request->input('Voucher'), 
        'Date' =>  $request->input('VHDate'), 
        'ChOfAcc' => 210100, //AP
        'SupplierID' => $request->SupplierID,
        'Narration' => 'Fee bill / paid increase',
        'InvoiceNo' => null,
        'RefNo' => null,
        'Credit' => $request->Amount,   
        
    );

   
 


$id2= DB::table('voucher_detail')->insert($FEE_CHARGED);
$id1= DB::table('voucher_detail')->insert($AP);
  }
  else  //Fee bill / paid decrease  (10)
  {

 $AP = array (
        'VoucherMstID' => $id, 
        'Voucher' => $request->input('Voucher'), 
        'Date' =>  $request->input('VHDate'), 
        'ChOfAcc' => 210100, //AP
        'SupplierID' => $request->SupplierID,
        'Narration' => 'Fee bill / paid decreased',
        'InvoiceNo' => null,
        'RefNo' => null,
        'Debit' => $request->Amount,   
        
    );


$FEE_CHARGED = array (
        'VoucherMstID' => $id, 
        'Voucher' => $request->input('Voucher'), 
         'Date' =>  $request->input('VHDate'), 
        'ChOfAcc' => 560111, //Fee charged
         'SupplierID' => $request->SupplierID,
        'Narration' => 'Fee bill / paid decreased',
        'InvoiceNo' => null,
        'RefNo' => null,
        'Credit' => $request->Amount,   
        
    );

  
    
   
 


$id1= DB::table('voucher_detail')->insert($AP);
$id2= DB::table('voucher_detail')->insert($FEE_CHARGED);

  }

 


 



 
 
 // echo "<pre>";
 // print_r($voucher_det);  

// $idd= DB::table('voucher_detail')->insert($voucher_det);


   

 
  
             
    
    return redirect('Voucher')->with('error','Saved Successfully')->with('class','success');


}


   public function SupplierBalance()
 {   

 
    session::put('menu','SupplierBalance');     
       $pagetitle='SupplierBalance';
         return view ('supplier_balance',compact('pagetitle')); 
 }

  public  function SupplierBalance1(request $request)
    {



 ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
  $allow= check_role(session::get('UserID'),'Supplier Balance','View');
  if($allow[0]->Allow=='N')
  {
  return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
  }
  ////////////////////////////END SCRIPT ////////////////////////////////////////////////



      session::put('menu','SupplierBalance');     
      $pagetitle='Supplier Balance';

      $supplier = DB::table('supplier')->get();
                 
    return view ('supplier_balance1',compact('supplier','pagetitle'));
    }

 public  function SupplierBalance1PDF(request $request)
    {


 ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
  $allow= check_role(session::get('UserID'),'Supplier Balance','PDF');
  if($allow[0]->Allow=='N')
  {
  return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
  }
  ////////////////////////////END SCRIPT ////////////////////////////////////////////////
      session::put('menu','SupplierBalance');     
      $pagetitle='SupplierBalance';

      $supplier = DB::table('supplier')->get();
             
      $pdf = PDF::loadView ('supplier_balance1pdf',compact('supplier'));
//return $pdf->download('pdfview.pdf');
  $pdf->setpaper('A4', 'landscape');
      return $pdf->stream();

    return view ('supplier_balance1pdf',compact('supplier'));
    }

    


    public function PartyList()
    {


///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
  $allow= check_role(session::get('UserID'),'Party List','View');
  if($allow[0]->Allow=='N')
  {
  return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
  }
  ////////////////////////////END SCRIPT ////////////////////////////////////////////////



       $pagetitle='Party List';
      $party = DB::table('party')->get();

       


      return view ('party_list',compact('party','pagetitle'));

    }

 public function PartyListPDF()
    {

      ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
  $allow= check_role(session::get('UserID'),'Party List','PDF');
  if($allow[0]->Allow=='N')
  {
  return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
  }
  ////////////////////////////END SCRIPT ////////////////////////////////////////////////

 $pagetitle='Party List';
       $party = DB::table('party')->get();
      $party = DB::table('party')->get();

      $pdf = PDF::loadView ('party_listPDF',compact('party','pagetitle'));
//return $pdf->download('pdfview.pdf');
  // $pdf->setpaper('A4', 'portiate');
      return $pdf->stream();


      return view ('party_list',cocompact('party','pagetitle'));

    }




    public function OutStandingInvoice()
    {   
      $pagetitle='Out Standing Invoice';
       session::put('menu','OutStandingInvoice');     
        $party = DB::table('party')->get();
         return view ('outstanding_invoice',compact('party','pagetitle')); 
    }
    



    public function OutStandingInvoice1(request $request)
    {

      ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
  $allow= check_role(session::get('UserID'),'Outstanding Invoices','View');
  if($allow[0]->Allow=='N')
  {
  return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
  }
  ////////////////////////////END SCRIPT ////////////////////////////////////////////////



 $pagetitle='Out Standing Invoice';
      if($request->PartyID>0){
$invoice = DB::table('v_invoice_master')->where('PartyID',$request->PartyID)->where('Balance','>',0)->get();
      }
      else
      {

      $invoice = DB::table('v_invoice_master')->where('Balance','>',0)->get();
      }

      // $pdf = PDF::loadView ('outstanding_invoice1',compact('invoice'));
//return $pdf->download('pdfview.pdf');
  // $pdf->setpaper('A4', 'portiate');
      // return $pdf->stream();


      return view ('outstanding_invoice1',compact('invoice','pagetitle'));
    }


public function OutStandingInvoice1PDF(request $request)
    {


        ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
  $allow= check_role(session::get('UserID'),'Outstanding Invoices','PDF');
  if($allow[0]->Allow=='N')
  {
  return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
  }
  ////////////////////////////END SCRIPT ////////////////////////////////////////////////



 $pagetitle='Out Standing Invoice';
      if($request->PartyID>0){
$invoice = DB::table('v_invoice_master')->where('PartyID',$request->PartyID)->where('Balance','>',0)->get();
      }
      else
      {

      $invoice = DB::table('v_invoice_master')->where('Balance','>',0)->get();
      }

       $pdf = PDF::loadView ('outstanding_invoice1PDF',compact('invoice','pagetitle'));
//return $pdf->download('pdfview.pdf');
  // $pdf->setpaper('A4', 'portiate');
       return $pdf->stream();


      return view ('outstanding_invoice1',compact('invoice','pagetitle'));
    }




     public function PartyWiseSale()
 {   


    session::put('menu','PartyLedger');     
       $pagetitle='Party Ledger';
$invoice_type = DB::table('invoice_type')->get();
$party = DB::table('party')->get();
       
      return view ('partywise_sale',compact('pagetitle','invoice_type','party')); 
 }


    public function PartyWiseSale1(request $request)
    {

        ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
  $allow= check_role(session::get('UserID'),'Party Wise Sale','View');
  if($allow[0]->Allow=='N')
  {
  return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
  }
  ////////////////////////////END SCRIPT ////////////////////////////////////////////////



  $pagetitle='Party wise sale';
 
      if( ($request->PartyID>0) && ($request->InvoiceTypeID=='both'))
      {
     
      $party_wise = DB::table('v_partywise_sale')->where('PartyID',$request->PartyID)->get();

      }
      elseif (($request->PartyID>0) && ($request->InvoiceTypeID==1))  
      {
        
      $party_wise = DB::table('v_partywise_sale')->where('PartyID',$request->PartyID)->where('InvoiceTypeID',1)->get();


      }elseif (($request->PartyID>0) && ($request->InvoiceTypeID==2)) {
        

      $party_wise = DB::table('v_partywise_sale')->where('PartyID',$request->PartyID)->where('InvoiceTypeID',2)->get();
         
      }elseif (($request->PartyID==0) && ($request->InvoiceTypeID=='both')) {
        
        
      $party_wise = DB::table('v_partywise_sale')->get();

      }elseif (($request->PartyID==0) && ($request->InvoiceTypeID==1)) {
        

        
      $party_wise = DB::table('v_partywise_sale')->where('InvoiceTypeID',1)->get();

      }elseif (($request->PartyID==0) && ($request->InvoiceTypeID==2)) {
       

      $party_wise = DB::table('v_partywise_sale')->where('InvoiceTypeID',2)->get();
        
      }  
       

//       $pdf = PDF::loadView ('partywise_sale1',compact('party_wise'));
// //return $pdf->download('pdfview.pdf');
//   // $pdf->setpaper('A4', 'portiate');
//       return $pdf->stream();


      return View ('partywise_sale1',compact('party_wise','pagetitle'));
    }



 public function PartyWiseSale1PDF(request $request)
    {
 

         ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
  $allow= check_role(session::get('UserID'),'Party Wise Sale','PDF');
  if($allow[0]->Allow=='N')
  {
  return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
  }
  ////////////////////////////END SCRIPT ////////////////////////////////////////////////


  $pagetitle='Party wise sale';
      if( ($request->PartyID>0) && ($request->InvoiceTypeID=='both'))
      {
     
      $party_wise = DB::table('v_partywise_sale')->where('PartyID',$request->PartyID)->get();

      }
      elseif (($request->PartyID>0) && ($request->InvoiceTypeID==1))  
      {
        
      $party_wise = DB::table('v_partywise_sale')->where('PartyID',$request->PartyID)->where('InvoiceTypeID',1)->get();


      }elseif (($request->PartyID>0) && ($request->InvoiceTypeID==2)) {
        

      $party_wise = DB::table('v_partywise_sale')->where('PartyID',$request->PartyID)->where('InvoiceTypeID',2)->get();
         
      }elseif (($request->PartyID==0) && ($request->InvoiceTypeID=='both')) {
        
        
      $party_wise = DB::table('v_partywise_sale')->get();

      }elseif (($request->PartyID==0) && ($request->InvoiceTypeID==1)) {
        

        
      $party_wise = DB::table('v_partywise_sale')->where('InvoiceTypeID',1)->get();

      }elseif (($request->PartyID==0) && ($request->InvoiceTypeID==2)) {
       

      $party_wise = DB::table('v_partywise_sale')->where('InvoiceTypeID',2)->get();
        
      }  
       
 

      $pdf = PDF::loadView ('partywise_sale1PDF',compact('party_wise','pagetitle'));
// //return $pdf->download('pdfview.pdf');
//   // $pdf->setpaper('A4', 'portiate');
       return $pdf->stream();


      return View ('partywise_sale1',compact('party_wise'));
    }



  public function PartyBalance()
 {   

    session::put('menu','PartyLedger');     
       $pagetitle='Party Balance';

$party = DB::table('party')->orderby('PartyName')->get();
$party_category = DB::table('party_category')->get();
       
      return view ('party_balance',compact('pagetitle','party','party_category')); 
 }

 public function PartyBalance1(request $request)
    {
 
   ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
  $allow= check_role(session::get('UserID'),'Party Balance','View');
  if($allow[0]->Allow=='N')
  {
  return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
  }
  ////////////////////////////END SCRIPT ////////////////////////////////////////////////


 $pagetitle='Party Balance';

 







$where = array();

$where = [];

if ($request->PartyCategoryID > 0) {
    $where['PartyCategoryID'] = $request->PartyCategoryID;
}

if ($request->PartyID > 0) {
    $where['journal.PartyID'] = $request->PartyID;
}
 
 
if ($request->ReportType == 'D' || $request->ReportType == 'C') {
 
   $party = DB::table('journal')
    ->select('party.PartyID', 'party.PartyName', DB::raw('SUM(IFNULL(Dr, 0))  as Dr'),  DB::raw(' SUM(IFNULL(Cr, 0)) as Cr'), DB::raw('SUM(IFNULL(Dr, 0)) - SUM(IFNULL(Cr, 0)) as balance'))
    ->join('party', 'journal.PartyID', '=', 'party.PartyID')
    ->whereBetween('journal.date', [$request->StartDate, $request->EndDate])
    ->whereIn('ChartOfAccountID', [110400,210100])

    ->where($where)
    ->orderby('party.PartyName')
    ->groupBy('party.PartyID', 'party.PartyName')
     ->having(DB::raw('sum(if(ISNULL(Dr),0,Dr)) - sum(if(ISNULL(Cr),0,Cr))'), ($request->ReportType == 'C') ? '<' : '>', 0)
     ->get();

}

else
{


     $party = DB::table('journal')
    ->select('party.PartyID', 'party.PartyName', DB::raw('SUM(IFNULL(Dr, 0))  as Dr'),  DB::raw(' SUM(IFNULL(Cr, 0)) as Cr'), DB::raw('SUM(IFNULL(Dr, 0)) - SUM(IFNULL(Cr, 0)) as balance'))
    ->join('party', 'journal.PartyID', '=', 'party.PartyID')
    ->whereBetween('journal.date', [$request->StartDate, $request->EndDate])
          ->whereIn('ChartOfAccountID', [110400,210100])

    ->where($where)
    ->orderby('party.PartyName')
    ->groupBy('party.PartyID', 'party.PartyName')
     // ->having(DB::raw('sum(if(ISNULL(Dr),0,Dr)) - sum(if(ISNULL(Cr),0,Cr))'), ($request->ReportType == 'C') ? '<' : '>', 0)
     ->get();

} 




// cash & Banks




$customOrder = ['110101', '110203', '110201','110204','110207', '110205','110206','110202','110208', '110209' ];

$assets = DB::table('v_journal')
    ->select(
        'ChartOfAccountID',
        'ChartOfAccountName',
        DB::raw('SUM(IFNULL(Dr, 0)) as Dr'),
        DB::raw('SUM(IFNULL(Cr, 0)) as Cr'),
        DB::raw('SUM(IFNULL(Dr, 0)) - SUM(IFNULL(Cr, 0)) as balance')
    )
    ->whereBetween('Date', [$request->StartDate, $request->EndDate])
    ->whereIn('Category', ['BANK', 'CASH'])
    ->orderByRaw(
        'FIELD(ChartOfAccountID, ' . implode(',', array_map(fn($id) => "'$id'", $customOrder)) . ')'
    )
    ->groupBy('ChartOfAccountName', 'ChartOfAccountID')
    ->get();




 
      return  View ('party_balance1',compact('party','pagetitle','assets'));
    }


public function PartyBalance1PDF(request $request)
    {
 

   ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
  $allow= check_role(session::get('UserID'),'Party Balance','PDF');
  if($allow[0]->Allow=='N')
  {
  return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
  }
  ////////////////////////////END SCRIPT ////////////////////////////////////////////////




 $pagetitle='Party Balance';




$where = array();

$where = [];

if ($request->PartyCategoryID > 0) {
    $where['PartyCategoryID'] = $request->PartyCategoryID;
}

if ($request->PartyID > 0) {
    $where['journal.PartyID'] = $request->PartyID;
}
 
 
if ($request->ReportType == 'D' || $request->ReportType == 'C') {
 
   $party = DB::table('journal')
    ->select('party.PartyID', 'party.PartyName', DB::raw('SUM(IFNULL(Dr, 0))  as Dr'),  DB::raw(' SUM(IFNULL(Cr, 0)) as Cr'), DB::raw('SUM(IFNULL(Dr, 0)) - SUM(IFNULL(Cr, 0)) as balance'))
    ->join('party', 'journal.PartyID', '=', 'party.PartyID')
    ->whereBetween('journal.date', [$request->StartDate, $request->EndDate])
    ->whereIn('ChartOfAccountID', [110400,210100])

    ->where($where)
    ->orderby('party.PartyName')
    ->groupBy('party.PartyID', 'party.PartyName')
     ->having(DB::raw('sum(if(ISNULL(Dr),0,Dr)) - sum(if(ISNULL(Cr),0,Cr))'), ($request->ReportType == 'C') ? '<' : '>', 0)
     ->having(DB::raw('ROUND(SUM(IFNULL(Dr, 0)) - SUM(IFNULL(Cr, 0)), 2)'), '<>', 0) // Exclude rows with balance rounded to 2 decimals

     ->get();

}

else
{


     $party = DB::table('journal')
    ->select('party.PartyID', 'party.PartyName', DB::raw('SUM(IFNULL(Dr, 0))  as Dr'),  DB::raw(' SUM(IFNULL(Cr, 0)) as Cr'), DB::raw('SUM(IFNULL(Dr, 0)) - SUM(IFNULL(Cr, 0)) as balance'))
    ->join('party', 'journal.PartyID', '=', 'party.PartyID')
    ->whereBetween('journal.date', [$request->StartDate, $request->EndDate])
          ->whereIn('ChartOfAccountID', [110400,210100])

    ->where($where)
    ->orderby('party.PartyName')
    ->groupBy('party.PartyID', 'party.PartyName')
     // ->having(DB::raw('sum(if(ISNULL(Dr),0,Dr)) - sum(if(ISNULL(Cr),0,Cr))'), ($request->ReportType == 'C') ? '<' : '>', 0)
    ->having(DB::raw('ROUND(SUM(IFNULL(Dr, 0)) - SUM(IFNULL(Cr, 0)), 2)'), '<>', 0) // Exclude rows with balance rounded to 2 decimals
     ->get();

} 




// cash & Banks




$customOrder = ['110101', '110203', '110201','110204','110207', '110205','110206','110202','110208', '110209' ];

$assets = DB::table('v_journal')
    ->select(
        'ChartOfAccountID',
        'ChartOfAccountName',
        DB::raw('SUM(IFNULL(Dr, 0)) as Dr'),
        DB::raw('SUM(IFNULL(Cr, 0)) as Cr'),
        DB::raw('SUM(IFNULL(Dr, 0)) - SUM(IFNULL(Cr, 0)) as balance')
    )
    ->whereBetween('Date', [$request->StartDate, $request->EndDate])
    ->whereIn('Category', ['BANK', 'CASH'])
    ->orderByRaw(
        'FIELD(ChartOfAccountID, ' . implode(',', array_map(fn($id) => "'$id'", $customOrder)) . ')'
    )
    ->groupBy('ChartOfAccountName', 'ChartOfAccountID')
    ->get();

       // $pdf = PDF::loadView ('party_balance1PDF',compact('party','assets'));
//return $pdf->download('pdfview.pdf');
  // $pdf->setpaper('A4', 'portiate');
      // return $pdf->stream();

      return  View ('party_balance1PDF',compact('party','pagetitle','assets'));
    }


    

      public function PartyYearlyBalance()
 {   
    session::put('menu','SupplierBalance');     
       $pagetitle='SupplierBalance';

       $party_category = DB::table('party_category')->get();
         return view ('party_yearly_balance',compact('pagetitle','party_category')); 
 }

  public  function PartyYearlyBalance1(request $request)
    {


 ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
  $allow= check_role(session::get('UserID'),'Yearly Report','View');
  if($allow[0]->Allow=='N')
  {
  return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
  }
  ////////////////////////////END SCRIPT ////////////////////////////////////////////////


      session::put('menu','SupplierBalance');     
      $pagetitle='SupplierBalance';

      $party = DB::table('v_party')->where('PartyCategoryID',$request->PartyCategoryID)->get();
            



    return view ('party_yearly_balance1',compact('party'));
    }


public  function PartyYearlyBalance1PDF(request $request)
    {


 ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
  $allow= check_role(session::get('UserID'),'Yearly Report','PDF');
  if($allow[0]->Allow=='N')
  {
  return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
  }
  ////////////////////////////END SCRIPT ////////////////////////////////////////////////


      session::put('menu','SupplierBalance');     
      $pagetitle='SupplierBalance';

      $party = DB::table('v_party')->where('PartyCategoryID',$request->PartyCategoryID)->get();
          $pdf = PDF::loadView ('party_yearly_balance1PDF',compact('party'));
//return $pdf->download('pdfview.pdf');
   $pdf->setpaper('A4', 'landscape');
      return $pdf->stream();       
                 
    return view ('party_yearly_balance1PDF',compact('party'));
    }




 


    // SUPPLIER REPORTS

    public function SupplierLedger()
 {   


 

    session::put('menu','SupplierLedger');     
       $pagetitle='Supplier Ledger';

$supplier = DB::table('supplier')->get();

$voucher_type = DB::table('voucher_type')->get();

$chartofaccount = DB::table('chartofaccount')->where('ChartOfAccountID',210100)->get();
      return view ('supplier_ledger',compact('pagetitle','supplier','voucher_type','chartofaccount')); 
 }


 public function SupplierLedger1(request $request)
 {   


 ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
  $allow= check_role(session::get('UserID'),'Supplier Ledger','View');
  if($allow[0]->Allow=='N')
  {
  return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
  }
  ////////////////////////////END SCRIPT ////////////////////////////////////////////////


// dd($request->all());
 
    session::put('menu','SupplierLedger');     
       $pagetitle='Supplier Ledger';

 
       

 $sql = DB::table('journal')
            ->select( DB::raw('sum(if(ISNULL(Dr),0,Dr)-if(ISNULL(Cr),0,Cr)) as Balance'))
            ->where('SupplierID',$request->SupplierID)
            ->where('ChartOfAccountID',$request->ChartOfAccountID)
              ->where('Date','<',$request->StartDate)
            // ->whereBetween('date',array($request->StartDate,$request->EndDate))

               ->get();


// dd($sql[0]->Balance);
// $sql= DB::select( DB::raw( 'SET @total := '.$sql[0]->Balance.''));
// $sql= DB::select( DB::raw( 'select @total as t'));

        $sql[0]->Balance = ($sql[0]->Balance ==null) ? '0' :  $sql[0]->Balance;

         // $a = DB::select(DB::raw('select * from v_journal where PartyID = @total'));
         // $journal = DB::select(DB::raw('SELECT a.JournalID, a.ChartOfAccountID, a.*, IF(ISNULL(a.Dr),0,a.Dr) as Dr, a.Cr,sum(if(ISNULL(b.Dr),0,b.Dr)-if(ISNULL(b.Cr),0,b.Cr))+'.$sql[0]->Balance.' as Balance FROM   v_journal a,  v_journal b WHERE b.JournalID <= a.JournalID and a.PartyID='.$request->PartyID.' and b.PartyID='.$request->PartyID.' and a.ChartOfAccountID=110400 and b.ChartOfAccountID=110400 GROUP BY a.JournalID, a.ChartOfAccountID, a.Dr, a.Cr ORDER BY a.JournalID'));
        // $a = DB::table('v_journal')->where('PartyID',DB::raw( '@total'))->get();


       $supplier = DB::table('supplier')->where('SupplierID',$request->SupplierID)->get();


        $journal = DB::table('v_journal')->where('SupplierID',$request->SupplierID)
        ->whereBetween('Date',array($request->StartDate,$request->EndDate))
        ->where('ChartOfAccountID',$request->ChartOfAccountID)
        ->orderBy('Date', 'asc')
        ->get();

//          $pdf = PDF::loadView ('party_ledger1pdf',compact('journal','pagetitle','sql' ,'party')); 
// //return $pdf->download('pdfview.pdf');
//    $pdf->setpaper('A4', 'portiate');
//       return $pdf->stream();
        

     // $journal = DB::table('v_journal')->where('PartyID',1002)->where('ChartOfAccountID',110400)->get();
       return view ('supplier_ledger1',compact('journal','pagetitle','sql' ,'supplier')); 
 }



public function SupplierLedger1PDF(request $request)
 {   


///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
  $allow= check_role(session::get('UserID'),'Supplier Ledger','PDF');
  if($allow[0]->Allow=='N')
  {
  return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
  }
  ////////////////////////////END SCRIPT ////////////////////////////////////////////////


// dd($request->all());
 
    session::put('menu','SupplierLedger');     
       $pagetitle='Supplier Ledger';

 
       

 $sql = DB::table('journal')
            ->select( DB::raw('sum(if(ISNULL(Dr),0,Dr)-if(ISNULL(Cr),0,Cr)) as Balance'))
            ->where('SupplierID',$request->SupplierID)
            ->where('ChartOfAccountID',$request->ChartOfAccountID)
              ->where('Date','<',$request->StartDate)
            // ->whereBetween('date',array($request->StartDate,$request->EndDate))

               ->get();


// dd($sql[0]->Balance);
// $sql= DB::select( DB::raw( 'SET @total := '.$sql[0]->Balance.''));
// $sql= DB::select( DB::raw( 'select @total as t'));

        $sql[0]->Balance = ($sql[0]->Balance ==null) ? '0' :  $sql[0]->Balance;

         // $a = DB::select(DB::raw('select * from v_journal where PartyID = @total'));
         // $journal = DB::select(DB::raw('SELECT a.JournalID, a.ChartOfAccountID, a.*, IF(ISNULL(a.Dr),0,a.Dr) as Dr, a.Cr,sum(if(ISNULL(b.Dr),0,b.Dr)-if(ISNULL(b.Cr),0,b.Cr))+'.$sql[0]->Balance.' as Balance FROM   v_journal a,  v_journal b WHERE b.JournalID <= a.JournalID and a.PartyID='.$request->PartyID.' and b.PartyID='.$request->PartyID.' and a.ChartOfAccountID=110400 and b.ChartOfAccountID=110400 GROUP BY a.JournalID, a.ChartOfAccountID, a.Dr, a.Cr ORDER BY a.JournalID'));
        // $a = DB::table('v_journal')->where('PartyID',DB::raw( '@total'))->get();


       $supplier = DB::table('supplier')->where('SupplierID',$request->SupplierID)->get();


        $journal = DB::table('v_journal')->where('SupplierID',$request->SupplierID)
        ->whereBetween('Date',array($request->StartDate,$request->EndDate))
        ->where('ChartOfAccountID',$request->ChartOfAccountID)
        ->orderBy('Date', 'asc')
        ->get();

         $pdf = PDF::loadView ('supplier_ledger1pdf',compact('journal','pagetitle','sql' ,'supplier')); 
// //return $pdf->download('pdfview.pdf');
//    $pdf->setpaper('A4', 'portiate');
      return $pdf->stream();
        

     // $journal = DB::table('v_journal')->where('PartyID',1002)->where('ChartOfAccountID',110400)->get();
       return view ('supplier_ledger1',compact('journal','pagetitle','sql' ,'supplier')); 
 }



 public function SupplierWiseSale()
 {   
    session::put('menu','SupplierLedger');     
       $pagetitle='Supplier Ledger';
$invoice_type = DB::table('invoice_type')->get();
$party = DB::table('v_party')->where('PartyCategoryID',2)->get();
       
      return view ('supplierwise_sale',compact('pagetitle','invoice_type','party')); 
 }


    public function SupplierWiseSale1(request $request)
    {
 

 ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
  $allow= check_role(session::get('UserID'),'Sales Report','View');
  if($allow[0]->Allow=='N')
  {
  return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
  }
  ////////////////////////////END SCRIPT ////////////////////////////////////////////////



    $pagetitle='Supplier wise sale';
 
    // Build the base query
    $query = DB::table('v_invoice_detail')
               ->select(
                   'PartyID', 'InvoiceTypeCode', 'PartyName',
                   DB::raw('sum(Fare) as VHNO'),
                   DB::raw('sum(TaxAmount) as TaxAmount'),
                   DB::raw('sum(Service) as Service'),
                   DB::raw('sum(Fare) as Fare'),
                    DB::raw('sum(Total) as Total')
               )
               ->whereBetween('Date', [$request->StartDate, $request->EndDate])
               ->groupBy('PartyID', 'InvoiceTypeCode', 'PartyName');

    // Add PartyID condition if greater than 0
    if ($request->PartyID > 0) {
        $query->where('PartyID', $request->PartyID);
    }

    // Add InvoiceTypeID condition if it's not 'both'
    if ($request->InvoiceTypeID != 'both') {
        $query->where('InvoiceTypeID', $request->InvoiceTypeID);
    }

    // Execute the query and get the results
    $Party = $query->get();

       

      // $pdf = PDF::loadView ('supplierwise_sale1',compact('supplier'));
      //return $pdf->download('pdfview.pdf');
      // $pdf->setpaper('A4', 'portiate');
      // return $pdf->stream();

      return View ('supplierwise_sale1',compact('Party','pagetitle'));


     }


public function SupplierWiseSale1PDF(request $request)
    {
 
 ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
  $allow= check_role(session::get('UserID'),'Sales Report','PDF');
  if($allow[0]->Allow=='N')
  {
  return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
  }
  ////////////////////////////END SCRIPT ////////////////////////////////////////////////
  $pagetitle='Supplier wise sale';

       // Build the base query
    $query = DB::table('v_invoice_detail')
               ->select(
                   'PartyID', 'InvoiceTypeCode', 'PartyName',
                   DB::raw('sum(Fare) as VHNO'),
                   DB::raw('sum(TaxAmount) as TaxAmount'),
                   DB::raw('sum(Service) as Service'),
                   DB::raw('sum(Fare) as Fare'),
                    DB::raw('sum(Total) as Total')
               )
               ->whereBetween('Date', [$request->StartDate, $request->EndDate])
               ->groupBy('PartyID', 'InvoiceTypeCode', 'PartyName');

    // Add PartyID condition if greater than 0
    if ($request->PartyID > 0) {
        $query->where('PartyID', $request->PartyID);
    }

    // Add InvoiceTypeID condition if it's not 'both'
    if ($request->InvoiceTypeID != 'both') {
        $query->where('InvoiceTypeID', $request->InvoiceTypeID);
    }

    // Execute the query and get the results
    $Party = $query->get();

      $pdf = PDF::loadView ('supplierwise_sale1pdf',compact('Party','pagetitle'));
//return $pdf->download('pdfview.pdf');
  // $pdf->setpaper('A4', 'portiate');
      return $pdf->stream();

      return View ('supplierwise_sale1',compact('Party'));


     }


public function TaxReport()
 {   


 
    session::put('menu','TaxReport');     
       $pagetitle='Tax Report';
$invoice_type = DB::table('invoice_type')->get();
$item = DB::table('item')->get();
       
      return view ('tax_report',compact('pagetitle','invoice_type','item')); 
 }


 public function TaxReport1(request $request)
    {

       ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
  $allow= check_role(session::get('UserID'),'Tax Report','View');
  if($allow[0]->Allow=='N')
  {
  return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
  }
  ////////////////////////////END SCRIPT ////////////////////////////////////////////////



  $pagetitle='Tax Report';
  
     // Build the base query
      $query = DB::table('v_invoice_detail')
           ->whereBetween('Date', [$request->StartDate, $request->EndDate])
           ->orderBy('InvoiceMasterID')
           ->orderBy('Date');

        // Add ItemID condition if greater than 0
        if ($request->ItemID > 0) {
            $query->where('ItemID', $request->ItemID);
        }

        // Add InvoiceTypeID condition if it is not 'both'
        if ($request->InvoiceTypeID != 'both') {
            $query->where('InvoiceTypeID', $request->InvoiceTypeID);
        }

        // Execute the query and get the results
        $invoice_detail = $query->get();

       

      return View ('tax_report1',compact('invoice_detail','pagetitle'));
      //return $pdf->download('pdfview.pdf');
        // $pdf->setpaper('A4', 'portiate');
            


     }



public function TaxReport1PDF(request $request)
    {


       ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
  $allow= check_role(session::get('UserID'),'Tax Report','PDF');
  if($allow[0]->Allow=='N')
  {
  return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
  }
  ////////////////////////////END SCRIPT ////////////////////////////////////////////////



  $pagetitle='Tax Report';
  
      if( ($request->ItemID>0) && ($request->InvoiceTypeID=='both'))
      {
     
    
      $invoice_detail = DB::table('v_invoice_detail')
                    ->where('ItemID',$request->ItemID)
                    ->whereBetween('Date',array($request->StartDate,$request->EndDate))
                     ->orderBy('InvoiceMasterID')
                    ->orderBy('Date')
                     ->get();


                   

      }
      elseif (($request->ItemID>0) && ($request->InvoiceTypeID==1))  
      {
        
      
    

          $invoice_detail = DB::table('v_invoice_detail')
                    ->where('ItemID',$request->ItemID)
                    ->whereBetween('Date',array($request->StartDate,$request->EndDate))
                     ->where('InvoiceTypeID',$request->InvoiceTypeID)
                     ->orderBy('InvoiceMasterID')
                    ->orderBy('Date')
                     ->get();
                                  

      }elseif (($request->ItemID>0) && ($request->InvoiceTypeID==2)) {
        

     $invoice_detail = DB::table('v_invoice_detail')
                    ->where('ItemID',$request->ItemID)
                    ->whereBetween('Date',array($request->StartDate,$request->EndDate))
                     ->where('InvoiceTypeID',$request->InvoiceTypeID)
                     ->orderBy('InvoiceMasterID')
                    ->orderBy('Date')
                     ->get();

         
      }elseif (($request->ItemID==0) && ($request->InvoiceTypeID=='both')) {
        
        
      
      $invoice_detail = DB::table('v_invoice_detail')
                    // ->where('ItemID',$request->ItemID)
                    ->whereBetween('Date',array($request->StartDate,$request->EndDate))
                     // ->where('InvoiceTypeID',$request->InvoiceTypeID)
                    ->orderBy('InvoiceMasterID')
                    ->orderBy('Date')
                     ->get();

      }elseif (($request->ItemID==0) && ($request->InvoiceTypeID==1)) {
        

        
     $invoice_detail = DB::table('v_invoice_detail')
                    // ->where('ItemID',$request->ItemID)
                    ->whereBetween('Date',array($request->StartDate,$request->EndDate))
                     ->where('InvoiceTypeID',$request->InvoiceTypeID)
                     ->orderBy('InvoiceMasterID')
                    ->orderBy('Date')
                     ->get();

      }elseif (($request->ItemID==0) && ($request->InvoiceTypeID==2)) {
       

     $invoice_detail = DB::table('v_invoice_detail')
                    // ->where('ItemID',$request->ItemID)
                    ->whereBetween('Date',array($request->StartDate,$request->EndDate))
                     ->where('InvoiceTypeID',$request->InvoiceTypeID)
                     ->orderBy('InvoiceMasterID')
                    ->orderBy('Date')
                     ->get();
      }  
       

      $pdf = PDF::loadView ('tax_report1pdf',compact('invoice_detail','pagetitle'));
//return $pdf->download('pdfview.pdf');
  // $pdf->setpaper('A4', 'portiate');
      return $pdf->stream();


     }



     public function SalemanReport()
 {   



    session::put('menu','SalemanReport');     
    $pagetitle='Saleman Report';
    $invoice_type = DB::table('invoice_type')->get();
    $item = DB::table('item')->get();
    $saleman = DB::table('saleman')->get();
          
          return view ('saleman_report',compact('pagetitle','invoice_type','saleman','item')); 
     }


public function SalemanReport1(request $request)
    {


      ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
      $allow= check_role(session::get('UserID'),'Sale Man Report','View');
      if($allow[0]->Allow=='N')
      {
      return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
      }
      ////////////////////////////END SCRIPT ////////////////////////////////////////////////
      $pagetitle='Saleman Report';
  
      $query = DB::table('v_invoice_detail')
           ->orderBy('InvoiceMasterID')
           ->orderBy('Date');

      // Set up the conditions array
      $conditions = [];

      // Add conditions to the query based on the request parameters
      if ($request->has('UserID') && $request->UserID > 0) {
          $conditions['UserID'] = $request->UserID;
      }

      if ($request->has('InvoiceTypeID')) {
          if ($request->InvoiceTypeID != 'both') {
              $conditions['InvoiceTypeID'] = $request->InvoiceTypeID;
          }
      }

      // Apply the date range condition if StartDate and EndDate exist
      if ($request->has('StartDate') && $request->has('EndDate')) {
          $query->whereBetween('Date', [$request->StartDate, $request->EndDate]);
      }

      // Apply the conditions array to the query
      $invoice_detail = $query->where($conditions)->get();

       

      //       $pdf = PDF::loadView ('saleman_report1',compact('invoice_detail','pagetitle'));
      // //return $pdf->download('pdfview.pdf');
      //   // $pdf->setpaper('A4', 'portiate');
      //       return $pdf->stream();


        return View ('saleman_report1',compact('invoice_detail','pagetitle'));

     }

public function SalemanReport1PDF(request $request)
    {


       ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
      $allow= check_role(session::get('UserID'),'Sale Man Report','PDF');
      if($allow[0]->Allow=='N')
      {
      return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
      }
      ////////////////////////////END SCRIPT ////////////////////////////////////////////////
 


       $pagetitle = 'Salesman Report';

      // Build the base query
      $query = DB::table('v_invoice_detail')
                 ->whereBetween('Date', [$request->StartDate, $request->EndDate])
                 ->orderBy('InvoiceMasterID')
                 ->orderBy('Date');

      // Add UserID condition if greater than 0
      if ($request->UserID > 0) {
          $query->where('UserID', $request->UserID);
      }

      // Add InvoiceTypeID condition if it is not 'both'
      if ($request->InvoiceTypeID != 'both') {
          $query->where('InvoiceTypeID', $request->InvoiceTypeID);
      }

      // Execute the query and get the results
      $invoice_detail = $query->get();


      $pdf = PDF::loadView ('saleman_report1pdf',compact('invoice_detail'));
      //return $pdf->download('pdfview.pdf');
      $pdf->setpaper('A4', 'portiate');
      return $pdf->stream();


     }

     public function AirlineSummary()
     {   

      session::put('menu','AirlineSummary');     
      $pagetitle='Airline Summary';
       $company = DB::table('company')->first();
      $invoice_type = DB::table('invoice_type')->get();
      $party = DB::table('v_party')->where('PartyCategoryID',2)->get();
      return view ('airline_summary',compact('pagetitle','invoice_type','party','company')); 
      }


    public function AirlineSummary1(request $request)
    {
 

     ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
     $allow= check_role(session::get('UserID'),'Airline Summary','View');
     if($allow[0]->Allow=='N')
     {
     return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
     }
     ////////////////////////////END SCRIPT ////////////////////////////////////////////////
     $pagetitle='Airline Summary';
 
       $where = [];

      if ($request->InvoiceTypeID > 0) {
          $where['InvoiceTypeID'] = $request->InvoiceTypeID;
      }

      if ($request->SupplierID > 0) {
          $where['SupplierID'] = $request->SupplierID;
      }

   
     
 
      $supplier = DB::table('v_invoice_detail')
                    ->select('PartyID','InvoiceTypeCode','PartyName',DB::raw('sum(Fare) as VHNO'),DB::raw('sum(TaxAmount) as Taxable'),DB::raw('sum(Service) as Service'),DB::raw('sum(Fare) as Fare'),DB::raw('sum(0) as Discount'),DB::raw('sum(Total) as Total') )
                    ->where($where)
                    ->whereBetween('Date',array($request->StartDate,$request->EndDate))
                    ->groupBy('PartyID','InvoiceTypeCode','PartyName')
                    ->get();


                   

   
      
       

      // $pdf = PDF::loadView ('airline_summary1',compact('supplier'));
//return $pdf->download('pdfview.pdf');
  // $pdf->setpaper('A4', 'portiate');
      // return $pdf->stream();

      return View ('airline_summary1',compact('supplier','pagetitle'));

     }



public function AirlineSummary1PDF(request $request)
    {
 

 ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
 $allow= check_role(session::get('UserID'),'Airline Summary','PDF');
 if($allow[0]->Allow=='N')
 {
 return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 }
 ////////////////////////////END SCRIPT ////////////////////////////////////////////////



 $pagetitle='Airline Summary';
 
         $where = [];

   if ($request->InvoiceTypeID > 0) {
          $where['InvoiceTypeID'] = $request->InvoiceTypeID;
      }

      if ($request->SupplierID > 0) {
          $where['SupplierID'] = $request->SupplierID;
      }

   
     
 
      $supplier = DB::table('v_invoice_detail')
                    ->select('PartyID','InvoiceTypeCode','PartyName',DB::raw('sum(Fare) as VHNO'),DB::raw('sum(TaxAmount) as Taxable'),DB::raw('sum(Service) as Service'),DB::raw('sum(Fare) as Fare'),DB::raw('sum(0) as OPVAT'),DB::raw('sum(0) as IPVAT'),DB::raw('sum(0) as Discount'),DB::raw('sum(Total) as Total') )
                    ->where($where)
                    ->whereBetween('Date',array($request->StartDate,$request->EndDate))
                    ->groupBy('PartyID','InvoiceTypeCode','PartyName')
                    ->get();

       

      $pdf = PDF::loadView ('airline_summary1pdf',compact('supplier','pagetitle'));
//return $pdf->download('pdfview.pdf');
  // $pdf->setpaper('A4', 'portiate');
      return $pdf->stream();

      return View ('airline_summary1pdf',compact('supplier','pagetitle'));

     }





 public function VoucherReport()
 {   
    session::put('menu','VoucherReport');     
       $pagetitle='Voucher Report';
 $voucher_type = DB::table('voucher_type')->get();
       return view ('voucher_report',compact('pagetitle','voucher_type')); 
 }


 public function VoucherReport1(request $request)
 {   

  ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
 $allow= check_role(session::get('UserID'),'Voucher Report','View');
 if($allow[0]->Allow=='N')
 {
 return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 }
 ////////////////////////////END SCRIPT ////////////////////////////////////////////////

  
    session::put('menu','VoucherReport');     
       $pagetitle='Voucher Report';

    // dd($request->all());
       // dd($request->VoucherTypeID);
      

if($request->VoucherTypeID==0){

      session::put('menu','VoucherReport');     
       $pagetitle='Voucher Report';
  

  return redirect ('VoucherReport')->with('error','Please select voucher type')->with('class','danger');
}


        $voucher_type = DB::table('voucher_type')
                       ->where('VoucherTypeID',$request->VoucherTypeID)
                      ->get();

 

$voucher_master = DB::table('voucher_master')
            ->whereBetween('Date',array($request->StartDate,$request->EndDate))
             ->where('VoucherCodeID',$request->VoucherTypeID)

            ->get();
 
 
        return view ('voucher_report1',compact('pagetitle','voucher_type','voucher_master','pagetitle')); 
 }


public function VoucherReport1PDF(request $request)
 {   

    ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
 $allow= check_role(session::get('UserID'),'Voucher Report','PDF');
 if($allow[0]->Allow=='N')
 {
 return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 }
 ////////////////////////////END SCRIPT ////////////////////////////////////////////////
    session::put('menu','VoucherReport');     
       $pagetitle='Voucher Report';

   // dd($request->all());
       // dd($request->VoucherTypeID);
      

        $voucher_type = DB::table('voucher_type')
                       ->where('VoucherTypeID',$request->VoucherTypeID)
                      ->get();

// dd(  $voucher_type);

$voucher_master = DB::table('voucher_master')
            ->whereBetween('Date',array($request->StartDate,$request->EndDate))
             ->where('VoucherCodeID',$request->VoucherTypeID)

            ->get();

 // dd($voucher_master);

 

 $pdf = PDF::loadView ('voucher_report1pdf',compact('pagetitle','voucher_type','voucher_master')); 
//return $pdf->download('pdfview.pdf');
  // $pdf->setpaper('A4', 'portiate');
      return $pdf->stream();



        return view ('voucher_report1pdf',compact('pagetitle','voucher_type','voucher_master')); 
 }



public function CashbookReport()
 {   

   


    session::put('menu','CashbookReport');     
       $pagetitle='Cashbook Report';
 $chartofaccount = DB::table('chartofaccount')
                  ->whereIn('Category',['CASH','BANK','CARD'])
                   ->get();

      return view ('cashbook_report',compact('pagetitle','chartofaccount')); 
 }

 public function CashbookReport1(request $request)
 {   


 ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
 $allow= check_role(session::get('UserID'),'Cash Book','View');
 if($allow[0]->Allow=='N')
 {
 return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 }
 ////////////////////////////END SCRIPT ////////////////////////////////////////////////


// dd($request->all());
 
    session::put('menu','CashbookReport');     
       $pagetitle='Cashbook Report';

 
       
if($request->ChartOfAccountID>0)
{

 $sql = DB::table('journal')
            ->select( DB::raw('sum(if(ISNULL(Dr),0,Dr)-if(ISNULL(Cr),0,Cr)) as Balance'))
            // ->where('SupplierID',$request->SupplierID)
            ->where('ChartOfAccountID',$request->ChartOfAccountID)
              ->where('Date','<',$request->StartDate)
            // ->whereBetween('date',array($request->StartDate,$request->EndDate))

               ->get();

 $journal = DB::table('v_journal')
        // ->where('SupplierID',$request->SupplierID)
        ->whereBetween('Date',array($request->StartDate,$request->EndDate))
        ->where('ChartOfAccountID',$request->ChartOfAccountID)
        ->orderBy('Date', 'asc')
        ->get();

}
else
{

 $sql = DB::table('v_journal')
            ->select( DB::raw('sum(if(ISNULL(Dr),0,Dr)-if(ISNULL(Cr),0,Cr)) as Balance'))
            // ->where('SupplierID',$request->SupplierID)
                  ->whereIn('Category',['CASH','BANK','CARD'])
              ->where('Date','<',$request->StartDate)
            // ->whereBetween('date',array($request->StartDate,$request->EndDate))

               ->get();

  $journal = DB::table('v_journal')
        // ->where('SupplierID',$request->SupplierID)
        ->whereBetween('Date',array($request->StartDate,$request->EndDate))
                  ->whereIn('Category',['CASH','BANK','CARD'])
        ->orderBy('Date', 'asc')
        ->get();              


}


// dd($sql[0]->Balance);
// $sql= DB::select( DB::raw( 'SET @total := '.$sql[0]->Balance.''));
// $sql= DB::select( DB::raw( 'select @total as t'));

        $sql[0]->Balance = ($sql[0]->Balance ==null) ? '0' :  $sql[0]->Balance;

         // $a = DB::select(DB::raw('select * from v_journal where PartyID = @total'));
         // $journal = DB::select(DB::raw('SELECT a.JournalID, a.ChartOfAccountID, a.*, IF(ISNULL(a.Dr),0,a.Dr) as Dr, a.Cr,sum(if(ISNULL(b.Dr),0,b.Dr)-if(ISNULL(b.Cr),0,b.Cr))+'.$sql[0]->Balance.' as Balance FROM   v_journal a,  v_journal b WHERE b.JournalID <= a.JournalID and a.PartyID='.$request->PartyID.' and b.PartyID='.$request->PartyID.' and a.ChartOfAccountID=110400 and b.ChartOfAccountID=110400 GROUP BY a.JournalID, a.ChartOfAccountID, a.Dr, a.Cr ORDER BY a.JournalID'));
        // $a = DB::table('v_journal')->where('PartyID',DB::raw( '@total'))->get();


       // $supplier = DB::table('supplier')->where('SupplierID',$request->SupplierID)->get();


       

//          $pdf = PDF::loadView ('party_ledger1pdf',compact('journal','pagetitle','sql' ,'party')); 
// //return $pdf->download('pdfview.pdf');
//    $pdf->setpaper('A4', 'portiate');
//       return $pdf->stream();
        

     // $journal = DB::table('v_journal')->where('PartyID',1002)->where('ChartOfAccountID',110400)->get();
       return view ('cashbook_report1',compact('journal','pagetitle','sql' )); 
 }


public function CashbookReport1PDF(request $request)
 {   


 ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
 $allow= check_role(session::get('UserID'),'Cash Book','PDF');
 if($allow[0]->Allow=='N')
 {
 return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 }
 ////////////////////////////END SCRIPT ////////////////////////////////////////////////
// dd($request->all());
 
    session::put('menu','CashbookReport');     
       $pagetitle='Cashbook Report';

 
       
if($request->ChartOfAccountID>0)
{

 $sql = DB::table('journal')
            ->select( DB::raw('sum(if(ISNULL(Dr),0,Dr)-if(ISNULL(Cr),0,Cr)) as Balance'))
            // ->where('SupplierID',$request->SupplierID)
            ->where('ChartOfAccountID',$request->ChartOfAccountID)
              ->where('Date','<',$request->StartDate)
            // ->whereBetween('date',array($request->StartDate,$request->EndDate))

               ->get();

 $journal = DB::table('v_journal')
        // ->where('SupplierID',$request->SupplierID)
        ->whereBetween('Date',array($request->StartDate,$request->EndDate))
        ->where('ChartOfAccountID',$request->ChartOfAccountID)
        ->orderBy('Date', 'asc')
        ->get();

}
else
{

 $sql = DB::table('v_journal')
            ->select( DB::raw('sum(if(ISNULL(Dr),0,Dr)-if(ISNULL(Cr),0,Cr)) as Balance'))
            // ->where('SupplierID',$request->SupplierID)
                  ->whereIn('Category',['CASH','BANK','CARD'])
              ->where('Date','<',$request->StartDate)
            // ->whereBetween('date',array($request->StartDate,$request->EndDate))

               ->get();

  $journal = DB::table('v_journal')
        // ->where('SupplierID',$request->SupplierID)
        ->whereBetween('Date',array($request->StartDate,$request->EndDate))
                  ->whereIn('Category',['CASH','BANK','CARD'])
        ->orderBy('Date', 'asc')
        ->get();              


}


// dd($sql[0]->Balance);
// $sql= DB::select( DB::raw( 'SET @total := '.$sql[0]->Balance.''));
// $sql= DB::select( DB::raw( 'select @total as t'));

        $sql[0]->Balance = ($sql[0]->Balance ==null) ? '0' :  $sql[0]->Balance;

         // $a = DB::select(DB::raw('select * from v_journal where PartyID = @total'));
         // $journal = DB::select(DB::raw('SELECT a.JournalID, a.ChartOfAccountID, a.*, IF(ISNULL(a.Dr),0,a.Dr) as Dr, a.Cr,sum(if(ISNULL(b.Dr),0,b.Dr)-if(ISNULL(b.Cr),0,b.Cr))+'.$sql[0]->Balance.' as Balance FROM   v_journal a,  v_journal b WHERE b.JournalID <= a.JournalID and a.PartyID='.$request->PartyID.' and b.PartyID='.$request->PartyID.' and a.ChartOfAccountID=110400 and b.ChartOfAccountID=110400 GROUP BY a.JournalID, a.ChartOfAccountID, a.Dr, a.Cr ORDER BY a.JournalID'));
        // $a = DB::table('v_journal')->where('PartyID',DB::raw( '@total'))->get();


       // $supplier = DB::table('supplier')->where('SupplierID',$request->SupplierID)->get();


       

         $pdf = PDF::loadView ('cashbook_report1pdf',compact('journal','pagetitle','sql' ));  
//return $pdf->download('pdfview.pdf');
            $pdf->set_option('isPhpEnabled',true);

       return $pdf->stream();
        

     // $journal = DB::table('v_journal')->where('PartyID',1002)->where('ChartOfAccountID',110400)->get();
       return view ('cashbook_report1pdf',compact('journal','pagetitle','sql' )); 
 }



public function DaybookReport()
 {   
    session::put('menu','CashbookReport');     
       $pagetitle='Cashbook Report';
 $chartofaccount = DB::table('chartofaccount')
                  ->whereIn('Category',['CASH','BANK','CARD'])
                   ->get();

      return view ('daybook_report',compact('pagetitle','chartofaccount')); 
 }


public function DaybookReport1(request $request)
 {   

   ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
 $allow= check_role(session::get('UserID'),'Day Book','View');
 if($allow[0]->Allow=='N')
 {
 return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 }
 ////////////////////////////END SCRIPT ////////////////////////////////////////////////



// dd($request->all());
 
    session::put('menu','CashbookReport');     
       $pagetitle='Cashbook Report';

 

$invoice_detail = DB::table('v_invoice_detail')
                  ->whereBetween('date',array($request->StartDate,$request->EndDate))
                  ->get();


$invoice_detail_summary = DB::table('v_invoice_detail')
            ->select( DB::raw('sum(if(ISNULL(Total),0,Total)) as Total'), DB::raw('sum(if(ISNULL(Fare),0,Fare)) as Fare'),DB::raw('sum(if(ISNULL(Service),0,Service)) as Service') )
            ->whereBetween('Date',array($request->StartDate,$request->EndDate))
                  ->get(); 

        
if($request->ChartOfAccountID>0)
{

 $sql = DB::table('journal')
            ->select( DB::raw('sum(if(ISNULL(Dr),0,Dr)-if(ISNULL(Cr),0,Cr)) as Balance'))
            // ->where('SupplierID',$request->SupplierID)
            ->where('ChartOfAccountID',$request->ChartOfAccountID)
              ->where('Date','<',$request->StartDate)
            // ->whereBetween('date',array($request->StartDate,$request->EndDate))

               ->get();

 $journal = DB::table('v_journal')
        // ->where('SupplierID',$request->SupplierID)
        ->whereBetween('Date',array($request->StartDate,$request->EndDate))
        ->where('ChartOfAccountID',$request->ChartOfAccountID)
        ->orderBy('Date', 'asc')
        ->get();



$journal_summary = DB::table('journal')
            ->select( DB::raw('sum(if(ISNULL(Dr),0,Dr)) as Dr'), DB::raw('sum(if(ISNULL(Cr),0,Cr)) as Cr') )
            ->whereBetween('Date',array($request->StartDate,$request->EndDate))
            ->where('ChartOfAccountID',$request->ChartOfAccountID)
                  ->get(); 



}
else
{

 $sql = DB::table('journal')
            ->select( DB::raw('sum(if(ISNULL(Dr),0,Dr)-if(ISNULL(Cr),0,Cr)) as Balance'))
            // ->where('SupplierID',$request->SupplierID)
            ->whereIn('ChartOfAccountID',[110101,110250,110201,110101])
              ->where('Date','<',$request->StartDate)
            // ->whereBetween('date',array($request->StartDate,$request->EndDate))

               ->get();

  $journal = DB::table('v_journal')
        // ->where('SupplierID',$request->SupplierID)
        ->whereBetween('Date',array($request->StartDate,$request->EndDate))
        ->whereIn('ChartOfAccountID',[110101,110250,110201,110101])
        ->orderBy('Date', 'asc')
        ->get();   

$journal_summary = DB::table('journal')
            ->select( DB::raw('sum(if(ISNULL(Dr),0,Dr)) as Dr'), DB::raw('sum(if(ISNULL(Cr),0,Cr)) as Cr') )
            ->whereBetween('Date',array($request->StartDate,$request->EndDate))
        ->whereIn('ChartOfAccountID',[110101,110250,110201,110101])
                  ->get();                    


}


// dd($sql[0]->Balance);
// $sql= DB::select( DB::raw( 'SET @total := '.$sql[0]->Balance.''));
// $sql= DB::select( DB::raw( 'select @total as t'));

        $sql[0]->Balance = ($sql[0]->Balance ==null) ? '0' :  $sql[0]->Balance;

         // $a = DB::select(DB::raw('select * from v_journal where PartyID = @total'));
         // $journal = DB::select(DB::raw('SELECT a.JournalID, a.ChartOfAccountID, a.*, IF(ISNULL(a.Dr),0,a.Dr) as Dr, a.Cr,sum(if(ISNULL(b.Dr),0,b.Dr)-if(ISNULL(b.Cr),0,b.Cr))+'.$sql[0]->Balance.' as Balance FROM   v_journal a,  v_journal b WHERE b.JournalID <= a.JournalID and a.PartyID='.$request->PartyID.' and b.PartyID='.$request->PartyID.' and a.ChartOfAccountID=110400 and b.ChartOfAccountID=110400 GROUP BY a.JournalID, a.ChartOfAccountID, a.Dr, a.Cr ORDER BY a.JournalID'));
        // $a = DB::table('v_journal')->where('PartyID',DB::raw( '@total'))->get();


       // $supplier = DB::table('supplier')->where('SupplierID',$request->SupplierID)->get();


       

//          $pdf = PDF::loadView ('party_ledger1pdf',compact('journal','pagetitle','sql' ,'party')); 
// //return $pdf->download('pdfview.pdf');
//    $pdf->setpaper('A4', 'portiate');
//       return $pdf->stream();
        // dd(count($invoice).'-'.count($journal));

     // $journal = DB::table('v_journal')->where('PartyID',1002)->where('ChartOfAccountID',110400)->get();


    if(count($invoice_detail) > count($journal) )
    {
$row = count($invoice_detail);
    }
    else
    {
$row = count($journal);

    }



       return view ('daybook_report1',compact('journal','pagetitle','sql' ,'invoice_detail','row','invoice_detail_summary','journal_summary')); 
 }




public function DaybookReport1PDF(request $request)
 {   


   ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
 $allow= check_role(session::get('UserID'),'Day Book','PDF');
 if($allow[0]->Allow=='N')
 {
 return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 }
 ////////////////////////////END SCRIPT ////////////////////////////////////////////////



// dd($request->all());
 
    session::put('menu','CashbookReport');     
       $pagetitle='Cashbook Report';

 

$invoice_detail = DB::table('v_invoice_detail')
                  ->whereBetween('date',array($request->StartDate,$request->EndDate))
                  ->get();


$invoice_detail_summary = DB::table('v_invoice_detail')
            ->select( DB::raw('sum(if(ISNULL(Total),0,Total)) as Total'), DB::raw('sum(if(ISNULL(Fare),0,Fare)) as Fare'),DB::raw('sum(if(ISNULL(Service),0,Service)) as Service') )
            ->whereBetween('Date',array($request->StartDate,$request->EndDate))
                  ->get(); 

        
if($request->ChartOfAccountID>0)
{

 $sql = DB::table('journal')
            ->select( DB::raw('sum(if(ISNULL(Dr),0,Dr)-if(ISNULL(Cr),0,Cr)) as Balance'))
            // ->where('SupplierID',$request->SupplierID)
            ->where('ChartOfAccountID',$request->ChartOfAccountID)
              ->where('Date','<',$request->StartDate)
            // ->whereBetween('date',array($request->StartDate,$request->EndDate))

               ->get();

 $journal = DB::table('v_journal')
        // ->where('SupplierID',$request->SupplierID)
        ->whereBetween('Date',array($request->StartDate,$request->EndDate))
        ->where('ChartOfAccountID',$request->ChartOfAccountID)
        ->orderBy('Date', 'asc')
        ->get();



$journal_summary = DB::table('journal')
            ->select( DB::raw('sum(if(ISNULL(Dr),0,Dr)) as Dr'), DB::raw('sum(if(ISNULL(Cr),0,Cr)) as Cr') )
            ->whereBetween('Date',array($request->StartDate,$request->EndDate))
            ->where('ChartOfAccountID',$request->ChartOfAccountID)
                  ->get(); 



}
else
{

 $sql = DB::table('journal')
            ->select( DB::raw('sum(if(ISNULL(Dr),0,Dr)-if(ISNULL(Cr),0,Cr)) as Balance'))
            // ->where('SupplierID',$request->SupplierID)
            ->whereIn('ChartOfAccountID',[110101,110250,110201,110101])
              ->where('Date','<',$request->StartDate)
            // ->whereBetween('date',array($request->StartDate,$request->EndDate))

               ->get();

  $journal = DB::table('v_journal')
        // ->where('SupplierID',$request->SupplierID)
        ->whereBetween('Date',array($request->StartDate,$request->EndDate))
        ->whereIn('ChartOfAccountID',[110101,110250,110201,110101])
        ->orderBy('Date', 'asc')
        ->get();   

$journal_summary = DB::table('journal')
            ->select( DB::raw('sum(if(ISNULL(Dr),0,Dr)) as Dr'), DB::raw('sum(if(ISNULL(Cr),0,Cr)) as Cr') )
            ->whereBetween('Date',array($request->StartDate,$request->EndDate))
        ->whereIn('ChartOfAccountID',[110101,110250,110201,110101])
                  ->get();                    


}


// dd($sql[0]->Balance);
// $sql= DB::select( DB::raw( 'SET @total := '.$sql[0]->Balance.''));
// $sql= DB::select( DB::raw( 'select @total as t'));

        $sql[0]->Balance = ($sql[0]->Balance ==null) ? '0' :  $sql[0]->Balance;

         // $a = DB::select(DB::raw('select * from v_journal where PartyID = @total'));
         // $journal = DB::select(DB::raw('SELECT a.JournalID, a.ChartOfAccountID, a.*, IF(ISNULL(a.Dr),0,a.Dr) as Dr, a.Cr,sum(if(ISNULL(b.Dr),0,b.Dr)-if(ISNULL(b.Cr),0,b.Cr))+'.$sql[0]->Balance.' as Balance FROM   v_journal a,  v_journal b WHERE b.JournalID <= a.JournalID and a.PartyID='.$request->PartyID.' and b.PartyID='.$request->PartyID.' and a.ChartOfAccountID=110400 and b.ChartOfAccountID=110400 GROUP BY a.JournalID, a.ChartOfAccountID, a.Dr, a.Cr ORDER BY a.JournalID'));
        // $a = DB::table('v_journal')->where('PartyID',DB::raw( '@total'))->get();


       // $supplier = DB::table('supplier')->where('SupplierID',$request->SupplierID)->get();

    if(count($invoice_detail) > count($journal) )
    {
$row = count($invoice_detail);
    }
    else
    {
$row = count($journal);

    }
       

         $pdf = PDF::loadView ('daybook_report1pdf',compact('journal','pagetitle','sql' ,'invoice_detail','row','invoice_detail_summary','journal_summary')); 
// //return $pdf->download('pdfview.pdf');
   $pdf->setpaper('A4', 'landscape');
      return $pdf->stream();
        // dd(count($invoice).'-'.count($journal));

     // $journal = DB::table('v_journal')->where('PartyID',1002)->where('ChartOfAccountID',110400)->get();






       return view ('daybook_report1',compact('journal','pagetitle','sql' ,'invoice_detail','row','invoice_detail_summary','journal_summary')); 
 }




public function GeneralLedger()
 {   


    session::put('menu','GeneralLedger');     
       $pagetitle='General Ledger';
 $chartofaccount = DB::table('chartofaccount')
                  ->whereIn('Category',['CASH','BANK','CARD'])
                   ->get();

      return view ('general_ledger',compact('pagetitle','chartofaccount')); 
 }





public function GeneralLedger1(request $request)
 {   


///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
$allow= check_role(session::get('UserID'),'General Ledger','View');
if(!$allow->isEmpty())
{
    if($allow[0]->Allow=='N')
    {
    return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
    }
 }
 else

 {
return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 } 
////////////////////////////END SCRIPT ////////////////////////////////////////////////


// dd($request->all());
 
 session::put('menu','GeneralLedger');     
 $pagetitle='General Ledger';
 

if($request->ChartOfAccountID>0)
{

$sql = DB::table('journal')
            ->select( DB::raw('sum(if(ISNULL(Dr),0,Dr)-if(ISNULL(Cr),0,Cr)) as Balance'))
            // ->where('SupplierID',$request->SupplierID)
            ->whereIn('ChartOfAccountID',array($request->ChartOfAccountID,$request->ChartOfAccountID1))
              ->where('Date','<',$request->StartDate)
            // ->whereBetween('date',array($request->StartDate,$request->EndDate))
               ->get();

$journal = DB::table('v_journal')
        // ->where('SupplierID',$request->SupplierID)
        ->whereBetween('Date',array($request->StartDate,$request->EndDate))
            ->whereIn('ChartOfAccountID',array($request->ChartOfAccountID,$request->ChartOfAccountID1))
        ->orderBy('Date', 'asc')
        ->get();

$journal_summary = DB::table('journal')
            ->select( DB::raw('sum(if(ISNULL(Dr),0,Dr)) as Dr'), DB::raw('sum(if(ISNULL(Cr),0,Cr)) as Cr') )
            ->whereBetween('Date',array($request->StartDate,$request->EndDate))
            ->whereIn('ChartOfAccountID',array($request->ChartOfAccountID,$request->ChartOfAccountID1))
                  ->get(); 
}
else
{

 $sql = DB::table('journal')
            ->select( DB::raw('sum(if(ISNULL(Dr),0,Dr)-if(ISNULL(Cr),0,Cr)) as Balance'))
            // ->where('SupplierID',$request->SupplierID)
            // ->whereIn('ChartOfAccountID',[110101,110250,110201,110101])
              ->where('Date','<',$request->StartDate)
            // ->whereBetween('date',array($request->StartDate,$request->EndDate))
            ->get();

$journal = DB::table('v_journal')
        // ->where('SupplierID',$request->SupplierID)
        ->whereBetween('Date',array($request->StartDate,$request->EndDate))
        // ->whereIn('ChartOfAccountID',[110101,110250,110201,110101])
        ->orderBy('Date', 'asc')
        ->get();   

$journal_summary = DB::table('journal')
            ->select( DB::raw('sum(if(ISNULL(Dr),0,Dr)) as Dr'), DB::raw('sum(if(ISNULL(Cr),0,Cr)) as Cr') )
            ->whereBetween('Date',array($request->StartDate,$request->EndDate))
        // ->whereIn('ChartOfAccountID',[110101,110250,110201,110101])
             ->get();                    


}

 

        $sql[0]->Balance = ($sql[0]->Balance ==null) ? '0' :  $sql[0]->Balance;

  
 


       return view ('general_ledger1',compact('journal','pagetitle','sql' ,'journal_summary')); 
 }



public function GeneralLedger1PDF(request $request)
 {   

  ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
$allow= check_role(session::get('UserID'),'General Ledger','PDF');
if(!$allow->isEmpty())
{
    if($allow[0]->Allow=='N')
    {
    return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
    }
 }
 else

 {
return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 } 
////////////////////////////END SCRIPT ////////////////////////////////////////////////



// dd($request->all());
 
        session::put('menu','GeneralLedger');     
       $pagetitle='General Ledger';
 

 if($request->ChartOfAccountID>0)
{

 $sql = DB::table('journal')
            ->select( DB::raw('sum(if(ISNULL(Dr),0,Dr)-if(ISNULL(Cr),0,Cr)) as Balance'))
            // ->where('SupplierID',$request->SupplierID)
            ->whereIn('ChartOfAccountID',array($request->ChartOfAccountID,$request->ChartOfAccountID1))
              ->where('Date','<',$request->StartDate)
            // ->whereBetween('date',array($request->StartDate,$request->EndDate))

               ->get();

 $journal = DB::table('v_journal')
        // ->where('SupplierID',$request->SupplierID)
        ->whereBetween('Date',array($request->StartDate,$request->EndDate))
            ->whereIn('ChartOfAccountID',array($request->ChartOfAccountID,$request->ChartOfAccountID1))
        ->orderBy('Date', 'asc')
        ->get();



$journal_summary = DB::table('journal')
            ->select( DB::raw('sum(if(ISNULL(Dr),0,Dr)) as Dr'), DB::raw('sum(if(ISNULL(Cr),0,Cr)) as Cr') )
            ->whereBetween('Date',array($request->StartDate,$request->EndDate))
            ->whereIn('ChartOfAccountID',array($request->ChartOfAccountID,$request->ChartOfAccountID1))
                  ->get(); 



}
else
{

 $sql = DB::table('journal')
            ->select( DB::raw('sum(if(ISNULL(Dr),0,Dr)-if(ISNULL(Cr),0,Cr)) as Balance'))
            // ->where('SupplierID',$request->SupplierID)
            // ->whereIn('ChartOfAccountID',[110101,110250,110201,110101])
              ->where('Date','<',$request->StartDate)
            // ->whereBetween('date',array($request->StartDate,$request->EndDate))

               ->get();



  $journal = DB::table('v_journal')
        // ->where('SupplierID',$request->SupplierID)
        ->whereBetween('Date',array($request->StartDate,$request->EndDate))
        // ->whereIn('ChartOfAccountID',[110101,110250,110201,110101])
        ->orderBy('Date', 'asc')
        ->get();   

$journal_summary = DB::table('journal')
            ->select( DB::raw('sum(if(ISNULL(Dr),0,Dr)) as Dr'), DB::raw('sum(if(ISNULL(Cr),0,Cr)) as Cr') )
            ->whereBetween('Date',array($request->StartDate,$request->EndDate))
        // ->whereIn('ChartOfAccountID',[110101,110250,110201,110101])
                  ->get();                    


}

 

        $sql[0]->Balance = ($sql[0]->Balance ==null) ? '0' :  $sql[0]->Balance;

  
$pdf = PDF::loadView ('general_ledger1pdf',compact('journal','pagetitle','sql' ,'journal_summary')); 
   $pdf->set_option('isPhpEnabled',true);
//return $pdf->download('pdfview.pdf');
  // $pdf->setpaper('A4', 'portiate');
      return $pdf->stream();

       return view ('general_ledger1pdf',compact('journal','pagetitle','sql' ,'journal_summary')); 
 }




public function TrialBalance()
 {   
    session::put('menu','GeneralLedger');     
       $pagetitle='General Ledger';
 $chartofaccount = DB::table('v_chartofaccount')
                  
                   ->get();


 


 
      return view ('trial_balance',compact('pagetitle','chartofaccount')); 
 }


public function TrialBalance1(request $request)
{


///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
$allow= check_role(session::get('UserID'),'Trial Balance','View');
if(!$allow->isEmpty())
{
    if($allow[0]->Allow=='N')
    {
    return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
    }
 }
 else

 {
return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 } 
////////////////////////////END SCRIPT ////////////////////////////////////////////////

// dd($request->all());
session::put('menu','GeneralLedger');     
       $pagetitle='Trial Balance';


    if($request->ChartOfAccountID>0)
{


   
  $trial = DB::table('v_journal')
            ->select('ChartOfAccountID','ChartOfAccountName',  DB::raw('sum(if(ISNULL(Dr),0,Dr)) - sum(if(ISNULL(Cr),0,Cr)) as Balance'), DB::raw('if(sum(if(ISNULL(Dr),0,Dr)) - sum(if(ISNULL(Cr),0,Cr))>=0,sum(if(ISNULL(Dr),0,Dr)) - sum(if(ISNULL(Cr),0,Cr)),0) as Debit'),DB::raw('if(sum(if(ISNULL(Dr),0,Dr)) - sum(if(ISNULL(Cr),0,Cr))<0,sum(if(ISNULL(Dr),0,Dr)) - sum(if(ISNULL(Cr),0,Cr)),0) as Credit'))
            ->whereBetween('Date',array($request->StartDate,$request->EndDate))
         
         ->where('ChartOfAccountID','LIKE',substr($request->ChartOfAccountID,0,1).'%')
            ->groupBy('ChartOfAccountID','ChartOfAccountName')
        ->get();                  

              // dd(substr($request->ChartOfAccountID,0,1));
 
}
else
{
$trial = DB::table('v_journal')
            ->select('ChartOfAccountID','ChartOfAccountName',  DB::raw('sum(if(ISNULL(Dr),0,Dr)) - sum(if(ISNULL(Cr),0,Cr)) as Balance'), DB::raw('if(sum(if(ISNULL(Dr),0,Dr)) - sum(if(ISNULL(Cr),0,Cr))>=0,sum(if(ISNULL(Dr),0,Dr)) - sum(if(ISNULL(Cr),0,Cr)),0) as Debit'),DB::raw('if(sum(if(ISNULL(Dr),0,Dr)) - sum(if(ISNULL(Cr),0,Cr))<0,sum(if(ISNULL(Dr),0,Dr)) - sum(if(ISNULL(Cr),0,Cr)),0) as Credit'))
            ->whereBetween('Date',array($request->StartDate,$request->EndDate))
         // ->where('ChartOfAccountID',$request->ChartOfAccountID)
            ->groupBy('ChartOfAccountID','ChartOfAccountName')
                  ->get(); 
}

 return view ('trial_balance1',compact('trial','pagetitle'));


}


 public function TrialBalance1PDF(request $request)
{

///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
$allow= check_role(session::get('UserID'),'Trial Balance','PDF');
if(!$allow->isEmpty())
{
    if($allow[0]->Allow=='N')
    {
    return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
    }
 }
 else

 {
return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 } 
////////////////////////////END SCRIPT ////////////////////////////////////////////////



// dd($request->all());
session::put('menu','GeneralLedger');     
       $pagetitle='Trial Balance';


    if($request->ChartOfAccountID>0)
{


   
  $trial = DB::table('v_journal')
            ->select('ChartOfAccountID','ChartOfAccountName',  DB::raw('sum(if(ISNULL(Dr),0,Dr)) - sum(if(ISNULL(Cr),0,Cr)) as Balance'), DB::raw('if(sum(if(ISNULL(Dr),0,Dr)) - sum(if(ISNULL(Cr),0,Cr))>=0,sum(if(ISNULL(Dr),0,Dr)) - sum(if(ISNULL(Cr),0,Cr)),0) as Debit'),DB::raw('if(sum(if(ISNULL(Dr),0,Dr)) - sum(if(ISNULL(Cr),0,Cr))<0,sum(if(ISNULL(Dr),0,Dr)) - sum(if(ISNULL(Cr),0,Cr)),0) as Credit'))
            ->whereBetween('Date',array($request->StartDate,$request->EndDate))
         
         ->where('ChartOfAccountID','LIKE',substr($request->ChartOfAccountID,0,1).'%')
            ->groupBy('ChartOfAccountID','ChartOfAccountName')
        ->get();                  

              // dd(substr($request->ChartOfAccountID,0,1));
 
}
else
{
$trial = DB::table('v_journal')
            ->select('ChartOfAccountID','ChartOfAccountName',  DB::raw('sum(if(ISNULL(Dr),0,Dr)) - sum(if(ISNULL(Cr),0,Cr)) as Balance'), DB::raw('if(sum(if(ISNULL(Dr),0,Dr)) - sum(if(ISNULL(Cr),0,Cr))>=0,sum(if(ISNULL(Dr),0,Dr)) - sum(if(ISNULL(Cr),0,Cr)),0) as Debit'),DB::raw('if(sum(if(ISNULL(Dr),0,Dr)) - sum(if(ISNULL(Cr),0,Cr))<0,sum(if(ISNULL(Dr),0,Dr)) - sum(if(ISNULL(Cr),0,Cr)),0) as Credit'))
            ->whereBetween('Date',array($request->StartDate,$request->EndDate))
         // ->where('ChartOfAccountID',$request->ChartOfAccountID)
            ->groupBy('ChartOfAccountID','ChartOfAccountName')
                  ->get(); 
}


 $pdf = PDF::loadView ('trial_balance1pdf',compact('trial','pagetitle'));

//return $pdf->download('pdfview.pdf');
  // $pdf->setpaper('A4', 'portiate');
    return $pdf->stream();

 return view ('trial_balance1pdf',compact('trial','pagetitle'));


}



   public function TicketRegister()
 {   

      session::put('menu','AirlineSummary');     
      $pagetitle='Airline Summary';
      $invoice_type = DB::table('invoice_type')->get();
      $item = DB::table('item')->get();
      $saleman = DB::table('saleman')->get();
      $party = DB::table('v_party')->where('PartyCategoryID',2)->get();
        
      return view ('ticket_register',compact('pagetitle','invoice_type','party','item','saleman')); 
 }



public function TicketRegister1(request $request)
    {

///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
$allow= check_role(session::get('UserID'),'Ticket Register','View');
if(!$allow->isEmpty())
{
    if($allow[0]->Allow=='N')
    {
    return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
    }
 }
 else

 {
return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 } 
////////////////////////////END SCRIPT ////////////////////////////////////////////////

 
$pagetitle='Ticket Register';
$where = array();

$where = [];

if ($request->InvoiceTypeID > 0) {
    $where['InvoiceTypeID'] = $request->InvoiceTypeID;
}

if ($request->PartyID > 0) {
    $where['PartyID'] = $request->PartyID;
}

if ($request->ItemID > 0) {
    $where['ItemID'] = $request->ItemID;
}

if ($request->UserID > 0) {
    $where['UserID'] = $request->UserID;
}

  
 

 $invoice_detail = DB::table('v_invoice_detail')
                   ->where($where)
                    ->whereBetween('Date',array($request->StartDate,$request->EndDate))
                    ->orderBy('InvoiceMasterID')
                    ->orderBy('Date')
                     ->get();


 $invoice_summary = DB::table('v_invoice_detail')
                  ->select (DB::raw('sum(Fare) as Fare'), DB::raw('sum(Service) as Service'),DB::raw('sum(Total) as Total'),DB::raw('sum(TaxAmount) as TaxAmount'),DB::raw('sum(0) as Discount'))
                   ->where($where)
                    ->whereBetween('Date',array($request->StartDate,$request->EndDate))
                    ->orderBy('InvoiceMasterID')
                    ->orderBy('Date')
                     ->get();

      
 


      // $pdf = PDF::loadView ('airline_summary1',compact('supplier'));
//return $pdf->download('pdfview.pdf');
  // $pdf->setpaper('A4', 'portiate');
      // return $pdf->stream();

      return View ('ticket_register1',compact('invoice_detail','invoice_summary','pagetitle'));

     }

public function TicketRegister1PDF(request $request)
    {
   ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
$allow= check_role(session::get('UserID'),'Ticket Register','PDF');
if(!$allow->isEmpty())
{
    if($allow[0]->Allow=='N')
    {
    return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
    }
 }
 else

 {
return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 } 
////////////////////////////END SCRIPT ////////////////////////////////////////////////
 
$where = array();

if($request->InvoiceTypeID>0) 
{

$where = array('InvoiceTypeID' => $request->InvoiceTypeID);

}

if($request->PartyID>0) 
{

$where = Arr::add( $where, 'SupplierID', $request->PartyID);

}

if($request->ItemID>0) 
{

$where = Arr::add( $where, 'ItemID' , $request->ItemID);

}


if($request->UserID>0) 
{

$where = Arr::add( $where, 'UserID' , $request->UserID);

}
 
 

 $invoice_detail = DB::table('v_invoice_detail')
                   ->where($where)
                    ->whereBetween('Date',array($request->StartDate,$request->EndDate))
                    ->orderBy('InvoiceMasterID')
                    ->orderBy('Date')
                     ->get();


 $invoice_summary = DB::table('v_invoice_detail')
                  ->select (DB::raw('sum(Fare) as Fare'), DB::raw('sum(Service) as Service'),DB::raw('sum(Total) as Total'),DB::raw('sum(TaxAmount) as TaxAmount'),DB::raw('sum(0) as Discount'))
                   ->where($where)
                    ->whereBetween('Date',array($request->StartDate,$request->EndDate))
                    ->orderBy('InvoiceMasterID')
                    ->orderBy('Date')
                     ->get();

      



      $pdf = PDF::loadView ('ticket_register1pdf',compact('invoice_detail','invoice_summary'));
//return $pdf->download('pdfview.pdf');
  $pdf->setpaper('A4', 'landscape');
  $pdf->set_option('isPhpEnabled',true);
      return $pdf->stream();

      return View ('ticket_register1pdf',compact('invoice_detail','invoice_summary'));

     }

 





  
public function TrialBalanceActivity()
 {   
    session::put('menu','GeneralLedger');     
       $pagetitle='General Ledger';
 $chartofaccount = DB::table('v_chartofaccount')
                  
                   ->get();


 


 
      return view ('trial_balance_activity',compact('pagetitle','chartofaccount')); 
 }


public function TrialBalanceActivity1(request $request)
{


///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
$allow= check_role(session::get('UserID'),'Trial with Activity','View');
if(!$allow->isEmpty())
{
    if($allow[0]->Allow=='N')
    {
    return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
    }
 }
 else

 {
return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 } 
////////////////////////////END SCRIPT ////////////////////////////////////////////////

// dd($request->all());
session::put('menu','GeneralLedger');     
       $pagetitle='Trial Balance';


   $chartofaccount = DB::select('SELECT ChartOfAccountID,ChartOfAccountName from chartofaccount where ChartOfAccountID in (select ChartOfAccountID from journal where Date between "'.$request->StartDate.'" and "'.$request->EndDate.'") union SELECT ChartOfAccountID,ChartOfAccountName from chartofaccount where ChartOfAccountID in (select ChartOfAccountID from journal where Date < "'.$request->StartDate.'"   )' );

 
 
 return view ('trial_balance_activity1',compact('chartofaccount','pagetitle'));


}


public function TrialBalanceActivity1PDF(request $request)
{


///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
$allow= check_role(session::get('UserID'),'Trial with Activity','PDF');
if(!$allow->isEmpty())
{
    if($allow[0]->Allow=='N')
    {
    return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
    }
 }
 else

 {
return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
 } 
////////////////////////////END SCRIPT ////////////////////////////////////////////////

// dd($request->all());
session::put('menu','GeneralLedger');     
       $pagetitle='Trial Balance';


   $chartofaccount = DB::select('SELECT ChartOfAccountID,ChartOfAccountName from chartofaccount where ChartOfAccountID in (select ChartOfAccountID from journal where Date between "'.$request->StartDate.'" and "'.$request->EndDate.'") union SELECT ChartOfAccountID,ChartOfAccountName from chartofaccount where ChartOfAccountID in (select ChartOfAccountID from journal where Date < "'.$request->StartDate.'"   )' );

  $pdf = PDF::loadView ('trial_balance_activity1pdf',compact('chartofaccount','pagetitle'));
 //return $pdf->download('pdfview.pdf');
   // $pdf->setpaper('A4', 'portiate');
     return $pdf->stream();
 
 return view ('trial_balance_activity1pdf',compact('chartofaccount','pagetitle'));


}


public function InvoiceSummary()
 {   

      session::put('menu','AirlineSummary');     
      $pagetitle='Airline Summary';
      $invoice_type = DB::table('invoice_type')->get();
       $user = DB::table('user')->get();
       $party = DB::table('v_party')->where('PartyCategoryID',2)->get();

       
         
      return view ('invoice_summary',compact('pagetitle','invoice_type','user','party')); 
 }



public function InvoiceSummary1(request $request)
    {


      ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
      $allow= check_role(session::get('UserID'),'Invoice Summary','View');
      if($allow[0]->Allow=='N')
      {
      return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
      }
      ////////////////////////////END SCRIPT ////////////////////////////////////////////////


 

 $pagetitle='Invoice Summary';

$where = array();

if ($request->has('InvoiceTypeID') && $request->InvoiceTypeID > 0) {
    $where['InvoiceTypeID'] = $request->InvoiceTypeID;
}

if ($request->has('UserID') && $request->UserID > 0) {
    $where['UserID'] = $request->UserID;
}

if ($request->has('I_D') && $request->I_D > 0) {
    $where['I_D'] = $request->I_D;
}

if ($request->has('SupplierID') && $request->SupplierID > 0) {
    $where['SupplierID'] = $request->SupplierID;
}

 

 
 


 $invoice_summary = DB::table('v_invoice_detail')
                   ->where($where)
                    ->whereBetween('Date',array($request->StartDate,$request->EndDate))
                     ->orderBy('Date')
                     ->get();

      
 
 


      // $pdf = PDF::loadView ('airline_summary1',compact('supplier'));
//return $pdf->download('pdfview.pdf');
  // $pdf->setpaper('A4', 'portiate');
      // return $pdf->stream();

      return View ('invoice_summary1',compact('invoice_summary','pagetitle'));

     }



     public function InvoiceSummary1PDF(request $request)
    {

           ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
      $allow= check_role(session::get('UserID'),'Invoice Summary','PDF');
      if($allow[0]->Allow=='N')
      {
      return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
      }
      ////////////////////////////END SCRIPT ////////////////////////////////////////////////



 $pagetitle='Invoice Summary';
$where = array();

if ($request->has('InvoiceTypeID') && $request->InvoiceTypeID > 0) {
    $where['InvoiceTypeID'] = $request->InvoiceTypeID;
}

if ($request->has('UserID') && $request->UserID > 0) {
    $where['UserID'] = $request->UserID;
}

if ($request->has('I_D') && $request->I_D > 0) {
    $where['I_D'] = $request->I_D;
}

if ($request->has('SupplierID') && $request->SupplierID > 0) {
    $where['SupplierID'] = $request->SupplierID;
}

 

 
 


 $invoice_summary = DB::table('v_invoice_detail')
                   ->where($where)
                    ->whereBetween('Date',array($request->StartDate,$request->EndDate))
                     ->orderBy('Date')
                     ->get();




       $pdf = PDF::loadView ('invoice_summary1pdf',compact('invoice_summary','pagetitle'));
      //return $pdf->download('pdfview.pdf');
        $pdf->setpaper('A4', 'landscape');
          return $pdf->stream();

      return View ('invoice_summary1',compact('invoice_summary','invoice_total','pagetitle'));

     }




     public function SaleSummary1PDF(request $request)
    {

           ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
      $allow= check_role(session::get('UserID'),'Invoice Summary','PDF');
      if($allow[0]->Allow=='N')
      {
      return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
      }
      ////////////////////////////END SCRIPT ////////////////////////////////////////////////



 $pagetitle='Invoice Summary';
$where = array();

if ($request->has('InvoiceTypeID') && $request->InvoiceTypeID > 0) {
    $where['InvoiceTypeID'] = $request->InvoiceTypeID;
}

if ($request->has('UserID') && $request->UserID > 0) {
    $where['UserID'] = $request->UserID;
}

if ($request->has('I_D') && $request->I_D > 0) {
    $where['I_D'] = $request->I_D;
}

if ($request->has('SupplierID') && $request->SupplierID > 0) {
    $where['SupplierID'] = $request->SupplierID;
}


// pnr and ticknet
if ($request->has('PNR') && ($request->PNR!=null)) {
    $where['PNR'] = $request->PNR;
}

if ($request->has('PaxName') && ($request->PaxName!=null)) {
    $where[] = ['PaxName', 'LIKE', '%' . $request->PaxName . '%'];
}
 

 
 $supplier = DB::table('supplier')->where('SupplierID',$request->SupplierID)->first();


 $invoice_summary_si = DB::table('v_invoice_detail')
                   ->where($where)
                    ->whereBetween('Date',array($request->StartDate,$request->EndDate))
                    ->where('InvoiceTypeID',1)
                     ->orderBy('InvoiceTypeID')
                     ->orderBy('InvoiceDetailID')
                     ->get();


 $invoice_summary_sr = DB::table('v_invoice_detail')
                   ->where($where)
                    ->whereBetween('Date',array($request->StartDate,$request->EndDate))
                    ->where('InvoiceTypeID',2)
                     ->orderBy('InvoiceTypeID')
                     ->orderBy('InvoiceDetailID')
                     ->get();


 
       $pdf = PDF::loadView ('sale_summary1_pdf',compact('invoice_summary_si','invoice_summary_sr','pagetitle','supplier'));
      //return $pdf->download('pdfview.pdf');
        $pdf->setpaper('A4', 'landscape');


$pdf->set_option('isPhpEnabled',true);

          return $pdf->stream();

      return View ('invoice_summary1',compact('invoice_summary','invoice_total','pagetitle'));

     }  


        public function TaxSummary1PDF(request $request)
    {


            ///////////////////////USER RIGHT & CONTROL ///////////////////////////////////////////    
      $allow= check_role(session::get('UserID'),'Invoice Summary','PDF');
      if($allow[0]->Allow=='N')
      {
      return redirect()->back()->with('error', 'You access is limited')->with('class','danger');
      }
      ////////////////////////////END SCRIPT ////////////////////////////////////////////////



 $pagetitle='Invoice Summary';
$where = array();

if ($request->has('InvoiceTypeID') && $request->InvoiceTypeID > 0) {
    $where['InvoiceTypeID'] = $request->InvoiceTypeID;
}

if ($request->has('UserID') && $request->UserID > 0) {
    $where['UserID'] = $request->UserID;
}

if ($request->has('I_D') && $request->I_D != -1) {
    $where['I_D'] = $request->I_D;
}

if ($request->has('SupplierID') && $request->SupplierID > 0) {
    $where['SupplierID'] = $request->SupplierID;
}

 

 
 $supplier = DB::table('supplier')->where('SupplierID',$request->SupplierID)->first();


 



$invoice_summary_si = DB::table('v_invoice_detail')
    ->select(
        DB::raw('SUM(IFNULL(Fare, 0)) as Fare'),
        DB::raw('SUM(IFNULL(TaxAmount, 0)) as Tax'),
        DB::raw('SUM(IFNULL(SR, 0)) as SR'),
        DB::raw('SUM(IFNULL(YQ, 0)) as YQ'),
        DB::raw('SUM(IFNULL(OtherTax, 0)) as OtherTax'),
        DB::raw('SUM(IFNULL(Service, 0)) as Service'),
        DB::raw('SUM(IFNULL(EMD, 0)) as EMD'),
        'InvoiceTypeID'
    )
    ->whereBetween('Date', [$request->StartDate, $request->EndDate])
    ->where($where)
    ->where('InvoiceTypeID',1)
    ->groupBy('InvoiceTypeID')
    ->first();


$invoice_summary_si = $invoice_summary_si ?? (object) [
    'Fare' => 0,
    'Tax' => 0,
    'SR' => 0,
    'YQ' => 0,
    'OtherTax' => 0,
    'Service' => 0,
    'EMD' => 0,
    'CancellationCharges' => 0,
    'InvoiceTypeID' => 1, // Optional if you need it
];





$invoice_summary_sr = DB::table('v_invoice_detail')
    ->select(
        DB::raw('SUM(IFNULL(Fare, 0)) as Fare'),
        DB::raw('SUM(IFNULL(TaxAmount, 0)) as Tax'),
        DB::raw('SUM(IFNULL(SR, 0)) as SR'),
        DB::raw('SUM(IFNULL(YQ, 0)) as YQ'),
        DB::raw('SUM(IFNULL(OtherTax, 0)) as OtherTax'),
        DB::raw('SUM(IFNULL(Service, 0)) as Service'),
        DB::raw('SUM(IFNULL(EMD, 0)) as EMD'),
        DB::raw('SUM(IFNULL(CancellationCharges, 0)) as CancellationCharges'),
        'InvoiceTypeID'
    )
    ->whereBetween('Date', [$request->StartDate, $request->EndDate])
    ->where($where)
    ->where('InvoiceTypeID',2)
    ->groupBy('InvoiceTypeID')
    ->first();

 


$invoice_summary_sr = $invoice_summary_sr ?? (object) [
    'Fare' => 0,
    'Tax' => 0,
    'SR' => 0,
    'YQ' => 0,
    'OtherTax' => 0,
    'Service' => 0,
    'EMD' => 0,
    'CancellationCharges' => 0,
    'InvoiceTypeID' => 2, // Optional if you need it
];



       $pdf = PDF::loadView ('tax_summary1_pdf',compact('invoice_summary_si','invoice_summary_sr','pagetitle','supplier'));
      //return $pdf->download('pdfview.pdf');
        $pdf->setpaper('A4', 'portiate');


$pdf->set_option('isPhpEnabled',true);

          return $pdf->stream();

      

     }






 
  

  public  function ProfitAndLoss()
    {



 $pagetitle='Proft & Loss';

 

  
    return view ('profit_loss',compact('pagetitle'));
    }

    public  function ProfitAndLoss1(request $request)
    {



 $pagetitle='Proft & Loss';

 

 $chartofaccountr = DB::select('SELECT CODE,ChartOfAccountID,ChartOfAccountName from chartofaccount where  CODE = "R"  and left(ChartOfAccountID,3)!=000   and ChartOfAccountID in (select ChartOfAccountID from journal)'  );

 

  $chartofaccounte = DB::select('SELECT CODE,ChartOfAccountID,ChartOfAccountName from chartofaccount where  CODE = "E"  and left(ChartOfAccountID,3)!=000 and ChartOfAccountID in (select ChartOfAccountID from journal)'   );
         
 
                //where Date between "'.$request->StartDate.'" and "'.$request->EndDate.'"
    return view ('profit_loss1',compact('chartofaccountr','chartofaccounte','pagetitle'));
    }



public  function BalanceSheet()
    {



 $pagetitle='Proft & Loss';

 

  
    return view ('balance_sheet',compact('pagetitle'));
    }



 public  function BalanceSheet1(request $request)
    {
 $pagetitle='Proft & Loss';

 
 //profit and loss total willb e used in balance sheet

    $activityr = DB::table('v_journal')
            ->select(DB::raw('sum(if(ISNULL(Cr),0,Cr))-sum(if(ISNULL(Dr),0,Dr)) as Balance') )
             ->whereBetween('Date',array(request()->StartDate,request()->EndDate))
            ->where('CODE','R')
             ->get(); 


 $activitye = DB::table('v_journal')
            ->select(DB::raw('sum(if(ISNULL(Dr),0,Dr))-sum(if(ISNULL(Cr),0,Cr)) as Balance') )
             ->whereBetween('Date',array(request()->StartDate,request()->EndDate))
            ->where('CODE','E')
             ->get(); 


$profit_loss=$activityr[0]->Balance-$activitye[0]->Balance;

  // end of profit of loss balance

 $chartofaccounta = DB::select('SELECT CODE,ChartOfAccountID,ChartOfAccountName from chartofaccount where  CODE = "A"  and right(ChartOfAccountID,4)=0000'   );

 

  $chartofaccountl = DB::select('SELECT CODE,ChartOfAccountID,ChartOfAccountName from chartofaccount where  CODE = "L"  and right(ChartOfAccountID,4)=0000'   );

  $chartofaccountc = DB::select('SELECT CODE,ChartOfAccountID,ChartOfAccountName from chartofaccount where  CODE = "C"  and right(ChartOfAccountID,4)=0000'   );

  $chartofaccounts = DB::select('SELECT CODE,ChartOfAccountID,ChartOfAccountName from chartofaccount where  CODE = "S"  and right(ChartOfAccountID,4)=0000'   );
         
 
                //where Date between "'.$request->StartDate.'" and "'.$request->EndDate.'"
    return view ('balance_sheet1',compact('chartofaccounta','chartofaccountl','chartofaccountc','chartofaccounts','pagetitle','profit_loss'));
    }




public function checkUserRole($UserID)
{

    $role = DB::table('user_role')->where('UserID',$UserID)->get();

     if(count($role)>0)
    {
     
   
     return redirect('RoleView/'.$UserID)->with('error','$2 updated Successfully')->with('class','success');
     
    }
    else
    {

   
     return redirect('Role/'.$UserID)->with('error','$2 updated Successfully')->with('class','success');
      
        
    }



}

public  function Logout()
             {
                 Session::flush(); // removes all session data
                 return redirect ('/')->with('error', 'Logout Successfully.')->with('class','success');
             }


  
public function Salesman()
{

  $pagetitle='Salesman';

  $salesman = DB::table('saleman')->get();


 

  return view ('salesman.salesman',compact('salesman','pagetitle'));

}




public function SalesmanSave(request $request)
{   
    
       
      
       $data = array(
                              
              'SalemanName' => $request->SalemanName,
              'Mobile' => $request->Mobile,
              'Address' => $request->Address,
                                                 
                              
                      );
      
     

      $id= DB::table('saleman')->insertGetId($data);

       return redirect('Salesman')->with('error','DATA SAVED')->with('class','success');


}



public function SalesmanEdit($id)
{

  $pagetitle='Salesman';

  $salesman = DB::table('saleman')->where('SalemanID',$id)->get();


 

  return view ('salesman.salesman_edit',compact('salesman','pagetitle'));

} 



public function SalesmanUpdate(request $request)
{   
    
       
      
       $data = array(
                              
              'SalemanName' => $request->SalemanName,
              'Mobile' => $request->Mobile,
              'Address' => $request->Address,
                                                 
                              
                      );
      
     

      
      
      $id= DB::table('saleman')->where('SalemanID' , '=' , $request->SalemanID)->update($data);
      

       return redirect('Salesman')->with('error','DATA UPDATED')->with('class','success');


}





  public  function SalesmanDelete($id)
    {


      
      $id = DB::table('saleman')->where('SalemanID',$id)->delete();
      
                
    return redirect ('Salesman')->with('error', 'Deleted Successfully.')->with('class','success');
    }


public  function JournalEntries($ChartOfAccountID,$StartDate,$EndDate)
{
     
$pagetitle = 'Journal Detail';            
$company = DB::table('company')->get();
$journal = DB::table('v_journal')
      ->where('ChartOfAccountID',$ChartOfAccountID)
       ->whereBetween('Date',array($StartDate,$EndDate))
      ->get();



return view ('balancesheet_detail',compact('company','journal','pagetitle','StartDate','EndDate'));


}


public  function Expense()
  {
    session::put('menu', 'Expense');
    $pagetitle = 'Expenses';

    return view('expense.expense', compact('pagetitle'));
  }

  public function ajax_Expense(Request $request)

  {
    session::put('menu', 'Expense');
    $pagetitle = 'Expense';
    if ($request->ajax()) {
 
       $query = DB::table('v_expense_detail');

      // Apply filters if they are present in the request
      // if ($request->has('item_name') && !empty($request->item_name)) {
      //     $query->where('ItemName', 'like', '%' . $request->item_name . '%');
      // }

      if ($request->has('ReferenceNo') && !empty($request->ReferenceNo)) {
        $query->where('ReferenceNo', 'like', '%' . $request->ReferenceNo . '%');
      }
      if ($request->has('ChartOfAccountID') && !empty($request->ChartOfAccountID)) {
        $query->where('ChartOfAccountID', 'like', '%' . $request->ChartOfAccountID . '%');
      }

      if ($request->has('startdate') && !empty($request->startdate)) {
        $query->whereDate('Date', '>=', $request->startdate);
      }
      if ($request->has('enddate') && !empty($request->enddate)) {
        $query->whereDate('Date', '<=', $request->enddate);
      }

      $data = $query->orderBy('Date','desc')->get();

        

      return Datatables::of($data)
        ->addIndexColumn()
        ->addColumn('action', function ($row) {
          // if you want to use direct link instead of dropdown use this line below
          // <a href="javascript:void(0)"  onclick="edit_data('.$row->customer_id.')" >Edit</a> | <a href="javascript:void(0)"  onclick="del_data('.$row->customer_id.')"  >Delete</a>

          $btn = '

            <div class="d-flex align-items-center col-actions">

            
            <a href="' . URL('/ExpenseViewPDF/' . $row->ExpenseMasterID) . '" target="_blank"><i class="font-size-18 me-1 mdi mdi-file-pdf-outline align-middle me-1 text-secondary"></i></a>
            <a href="' . URL('/ExpenseEdit/' . $row->ExpenseMasterID) . '"><i class="font-size-18 bx bx-pencil align-middle me-1 text-secondary"></i></a>

            <a href="javascript:void(0)" onclick="delete_invoice(' . $row->ExpenseMasterID . ')" ><i class="font-size-18 bx bx-trash align-middle me-1 text-secondary"></i></a>

            </div>
            ';

          //class="edit btn btn-primary btn-sm"
          // <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-eye"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
          return $btn;
        })
        ->rawColumns(['action'])
        ->make(true);
    }

    return view('expense.expense', 'pagetitle');
  }

// ===============Expense Section function==================
  public  function ExpenseCreate()
  {
    $pagetitle = 'Expense';

    session::put('menu', 'Expense');
    $chartofaccont = DB::table('chartofaccount')->get();
    $items = DB::table('chartofaccount')->where('Level', '3')->get();
    // $items = DB::table('chartofaccount')->where(DB::raw('right(L3,3)'),'<>',000)->get();

    $item = json_encode($items);
    // dd($item);
    $supplier = DB::table('supplier')->get();
    $tax = DB::table('tax')->get();

    // $tax = DB::table('tax')->get();
    $user = DB::table('user')->get();
    $invoice_type = DB::table('invoice_type')->get();

    $vhno = DB::table('expense_master')
      ->select(DB::raw('LPAD(IFNULL(MAX(right(ExpenseNo,5)),0)+1,5,0) as VHNO '))->whereIn(DB::raw('left(ExpenseNo,3)'), ['EXP'])->get();

    session::put('VHNO', 'EXP-' . $vhno[0]->VHNO);

    return view('expense.expensecreate', compact('invoice_type', 'chartofaccont', 'tax', 'items', 'vhno', 'supplier', 'pagetitle', 'item', 'user'));
  }

  public function ExpenseSave(Request $request)

  {

    session::put('menu', 'Expense');
    $pagetitle = 'Invoice';

    $expense_mst = array(
      'ExpenseNo' => $request->ExpenseNo,
      'Date' => $request->Date,
      'ChartOfAccountID' => $request->ChartOfAccountID_From,
      'SupplierID' => $request->SupplierID,
      'ReferenceNo' => $request->ReferenceNo,
      'Tax' => $request->grandtotaltax,
      'GrantTotal' => $request->Grandtotal,
      'SubTotal' => $request->SubTotal,

      'Paid' => $request->amountPaid,
    );
    // dd($challan_mst);
    // $id= DB::table('')->insertGetId($data);

    $ExpenseMasterID = DB::table('expense_master')->insertGetId($expense_mst);
    // dd($ExpenseMasterID);

    // JOURNAL ENTRY 
    //bank debit
    $bank_cash = array(
      'VHNO' => $request->ExpenseNo,
      'ChartOfAccountID' => $request->ChartOfAccountID_From,   // Cash / bank / credit card
      'SupplierID' => $request->input('SupplierID'),
      'ExpenseMasterID' => $ExpenseMasterID,

      'Date' => $request->input('Date'),

      'Cr' => $request->Grandtotal,
      'Narration' => $request->ReferenceNo,
      'Trace' => 614
    );
    $journal_entry = DB::table('journal')->insertGetId($bank_cash);

    //  start for item array from invoice
    for ($i = 0; $i < count($request->ItemID0); $i++) {
      $expense_detail = array(
        'ExpenseMasterID' =>  $ExpenseMasterID,
        'ChartOfAccountID' => $request->ChartOfAccountID[$i],
        'Notes' => $request->Description[$i],
        'TaxPer' => $request->Tax[$i],
        'Tax' => $request->TaxVal[$i],
        'Amount' => $request->Amount[$i],
        'AmountAfterTax' => $request->AmountAfterTax[$i],

      );

      $id = DB::table('expense_detail')->insertGetId($expense_detail);

      if ($request->Tax[$i] > 0) {

        // A/P debit
        $ar_payment = array(
          'VHNO' => $request->ExpenseNo,
          'ChartOfAccountID' => $request->ChartOfAccountID[$i],  // chart of account direct debit
          'SupplierID' => $request->input('SupplierID'),
          'ExpenseMasterID' => $request->ExpenseMasterID,
          'Date' => $request->input('Date'),
          'Dr' => $request->Amount[$i],
          'Narration' => $request->Description[$i],
          'Trace' => 615
        );

        $journal_entry1 = DB::table('journal')->insertGetId($ar_payment);

        //tax grandtotaltax

        // Tax Payable debit
        $ar_payment = array(
          'VHNO' => $request->ExpenseNo,
          'ChartOfAccountID' => 110606,  // VAT 
          'SupplierID' => $request->input('SupplierID'),
          'ExpenseMasterID' => $request->ExpenseMasterID,
          'Date' => $request->input('Date'),
          'Dr' => $request->TaxVal[$i],
          'Narration' => $request->Description[$i],
          'Trace' => 617
        );

        $journal_entry11 = DB::table('journal')->insertGetId($ar_payment);
      } else {

        // debit entry
        $ar_payment = array(
          'VHNO' => $request->ExpenseNo,
          'ChartOfAccountID' => $request->ChartOfAccountID[$i],
          'SupplierID' => $request->input('SupplierID'),
          'ExpenseMasterID' => $ExpenseMasterID,
          'Date' => $request->input('Date'),
          'Dr' => $request->AmountAfterTax[$i],
          'Narration' => $request->Description[$i],
          'Trace' => 615
        );

        $journal_entry1 = DB::table('journal')->insertGetId($ar_payment);
      }
    }

    // end payment received

    // END OF JOURNAL ENTRY

    return view('expense.expense', compact('pagetitle'));
  }

public function  ExpenseEdit($id)
  {

    $pagetitle = 'Expense';

    session::put('menu', 'Expense');

    $chartofaccount = DB::table('chartofaccount')->get();
    // $chartofaccount = DB::table('chartofaccount')->where(DB::raw('right(L3,3)'),'<>',000)->get();

    $supplier = DB::table('supplier')->get();
    $tax = DB::table('tax')->get();

    // $tax = DB::table('tax')->get();
    $user = DB::table('user')->get();

    $items = DB::table('chartofaccount')->where('Level', '3')->get();

    $expense_master = DB::table('expense_master')->where('ExpenseMasterID', $id)->get();

    session::put('VHNO', $expense_master[0]->ExpenseNo);

    $expense_detail = DB::table('expense_detail')->where('ExpenseMasterID', $id)->get();

    return view('expense.expense_edit', compact('tax', 'supplier', 'pagetitle', 'expense_master', 'chartofaccount', 'expense_detail', 'items'));
  }

  public function ExpenseUpdate(request $request)
  {

    session::put('menu', 'Expense');
    $pagetitle = 'Invoice';

    $expense_mst = array(
      'ExpenseNo' => $request->ExpenseNo,
      'Date' => $request->Date,
      'ChartOfAccountID' => $request->ChartOfAccountID_From,
      'SupplierID' => $request->SupplierID,
      'ReferenceNo' => $request->ReferenceNo,
      'Tax' => $request->grandtotaltax,
      'SubTotal' => $request->SubTotal,
      'GrantTotal' => $request->Grandtotal,
      'Paid' => $request->amountPaid,
    );
    // dd($challan_mst);
    // $id= DB::table('')->insertGetId($data);

    $ExpenseMasterID = DB::table('expense_master')->where('ExpenseMasterID', $request->ExpenseMasterID)->update($expense_mst);
    // dd($InvoiceMasterID);

    $idd = DB::table('expense_detail')->where('ExpenseMasterID', $request->ExpenseMasterID)->delete();

    $id2 = DB::table('journal')->where('ExpenseMasterID', $request->ExpenseMasterID)->delete();

    // JOURNAL ENTRY 
    //bank debit
    $bank_cash = array(
      'VHNO' => $request->ExpenseNo,
      'ChartOfAccountID' => $request->ChartOfAccountID_From,   // Cash / bank / credit card
      'SupplierID' => $request->input('SupplierID'),
      'ExpenseMasterID' => $request->ExpenseMasterID,

      'Date' => $request->input('Date'),

      'Cr' => $request->Grandtotal,
      'Narration' => $request->ReferenceNo,
      'Trace' => 614
    );
    $journal_entry = DB::table('journal')->insertGetId($bank_cash);

    //  start for item array from invoice
    for ($i = 0; $i < count($request->ItemID0); $i++) {
      $expense_detail = array(
        'ExpenseMasterID' =>  $request->ExpenseMasterID,
        'ChartOfAccountID' => $request->ChartOfAccountID[$i],
        'Notes' => $request->Description[$i],
        'TaxPer' => $request->Tax[$i],
        'Tax' => $request->TaxVal[$i],
        'Amount' => $request->Amount[$i],
        'AmountAfterTax' => $request->AmountAfterTax[$i],

      );

      $id = DB::table('expense_detail')->insertGetId($expense_detail);

      if ($request->Tax[$i] > 0) {

        // A/P debit
        $ar_payment = array(
          'VHNO' => $request->ExpenseNo,
          'ChartOfAccountID' => $request->ChartOfAccountID[$i],  // chart of account direct debit
          'SupplierID' => $request->input('SupplierID'),
          'ExpenseMasterID' => $request->ExpenseMasterID,
          'Date' => $request->input('Date'),
          'Dr' => $request->Amount[$i],
          'Narration' => $request->Description[$i],
          'Trace' => 615
        );

        $journal_entry1 = DB::table('journal')->insertGetId($ar_payment);

        //tax grandtotaltax

        // Tax Payable debit
        $ar_payment = array(
          'VHNO' => $request->ExpenseNo,
          'ChartOfAccountID' => 110606,  // VAT 
          'SupplierID' => $request->input('SupplierID'),
          'ExpenseMasterID' => $request->ExpenseMasterID,
          'Date' => $request->input('Date'),
          'Dr' => $request->TaxVal[$i],
          'Narration' => $request->Description[$i],
          'Trace' => 617
        );

        $journal_entry11 = DB::table('journal')->insertGetId($ar_payment);
      } else {

        // debit entry
        $ar_payment = array(
          'VHNO' => $request->ExpenseNo,
          'ChartOfAccountID' => $request->ChartOfAccountID[$i],
          'SupplierID' => $request->input('SupplierID'),
          'ExpenseMasterID' => $request->ExpenseMasterID,
          'Date' => $request->input('Date'),
          'Dr' => $request->AmountAfterTax[$i],
          'Narration' => $request->Description[$i],
          'Trace' => 615
        );

        $journal_entry1 = DB::table('journal')->insertGetId($ar_payment);
      }
    }

    // end payment received

    // END OF JOURNAL ENTRY

    return view('expense.expense', compact('pagetitle'));
  }

  public function ExpenseView($id)
  {

    $pagetitle = 'Expense View ';
    $company = DB::table('company')->get();
    $expense_master = DB::table('v_expense')->where('ExpenseMasterID', $id)->get();
    $expense_detail = DB::table('v_expense_detail')->where('ExpenseMasterID', $id)->get();
    $journal = DB::table('journal')->where('ExpenseMasterID', $id)->get();

    $pdf = PDF::loadView('expense.expense_view_pdf', compact('expense_master', 'expense_detail', 'pagetitle', 'company'));
    $pdf->set_option('isPhpEnabled', true);
    //return $pdf->download('pdfview.pdf');
    // $pdf->setpaper('A4', 'portiate');
    return $pdf->stream();
  }

  public function ExpenseViewPDF($id)
  {

    $pagetitle = 'Expense View ';
    $company = DB::table('company')->get();
    $expense_master = DB::table('v_expense')->where('ExpenseMasterID', $id)->get();
    $expense_detail = DB::table('v_expense_detail')->where('ExpenseMasterID', $id)->get();
    $journal = DB::table('journal')->where('ExpenseMasterID', $id)->get();

    $pdf = PDF::loadView('expense.expense_view_pdf', compact('expense_master', 'expense_detail', 'pagetitle', 'company'));
    $pdf->set_option('isPhpEnabled', true);
    //return $pdf->download('pdfview.pdf');
    // $pdf->setpaper('A4', 'portiate');
    return $pdf->stream();
  }

  public function ExpenseDelete($id)
  {

    $id = DB::table('expense_master')->where('ExpenseMasterID', $id)->delete();
    $id2 = DB::table('expense_detail')->where('ExpenseMasterID', $id)->delete();
    $id3 = DB::table('journal')->where('ExpenseMasterID', $id)->delete();

    return redirect('Expense')->with('error', 'Deleted Successfully')->with('class', 'success');
  }

  public function PartySalesLedger3($PartyID,$StartDate,$EndDate)
  {

    $pagetitle = 'Party Sale Ledger';

    $sql = DB::table('journal')
      ->select(DB::raw('sum(if(ISNULL(Dr),0,Dr)-if(ISNULL(Cr),0,Cr)) as Balance'))
      ->where('PartyID', $PartyID)
      ->whereIn('ChartOfAccountID', [110400,210100])
      ->where('Date', '<', '2022-01-01')
      ->whereBetween('date', array($StartDate, $EndDate))
      ->get();

    $journal = DB::table('journal')
      ->where('PartyID', $PartyID)
      ->whereBetween('Date', array($StartDate, $EndDate))
      ->whereIn('ChartOfAccountID', [110400,210100])
      ->orderBy('JournalID', 'asc')
      ->orderBy('Date')
      ->get();

 
    $company = DB::table('company')->get();

    $party = DB::table('party')->where('PartyID', $PartyID)->get();

    $sql[0]->Balance = ($sql[0]->Balance == null) ? '0' :  $sql[0]->Balance;

    return View('party_sales_ledger2pdf', compact('journal', 'pagetitle', 'sql', 'party', 'company'));

    //   $pdf->setpaper('A4', 'portiate');
    // return $pdf->stream();

  }


}
