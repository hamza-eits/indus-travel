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
use Session;
use DB;
use URL;
use Image;
use Excel;
use File;
use PDF;
use DateTime;

class AgentController extends Controller
{
    //







     public function AgentLogin()
    {



		$company = DB::table('company')->get();

        return view ('agent.login',compact('company'));
    }

   public function AgentVerify(request $request)
  {
    //

 

     $request->validate([
            'email' => 'required',
            'password' => 'required|min:2'
        ]);



    $input = $request->only(['email', 'password']);



    $username = $input['email'];
    $password =  $input['password'];

    $data = DB::table('party')->where('PartyID', '=', $username)
      ->where('Password', '=', $password)
      // ->where('Active', '=', 'Yes')
      ->get();



        
     
    if (count($data) > 0) {
      Session::put('PartyName', $data[0]->PartyName);
      Session::put('PartyID', $data[0]->PartyID);
      Session::put('Email', $data[0]->PartyID);
      
      Session::put('Type', 'Agent');
    
           return response()->json([
                'success' => true,
                'message' => 'Welcome to Agent Panel'
            ]);


    } else {

      

           return response()->json([
                'success' => false,
                'message' => 'Party Code or Password is invalid'
            ]);
    }

    // for staff login


  




  }




  public function AgentDashboard()
  {
  	$pagetitle='dashboard';

  $party = DB::table('party')->where('PartyID',session::get('PartyID'))->first(); 

  if($party->DefaultPassword=='Yes')
  {

    return redirect('AgentChangePassword')->with('error','Please change your password as you are using default password')->with('class','danger');;
    
  }






   	return view('agent.dashboard',compact('pagetitle'));
  }




public function AgentPartyLedger1PDF(request $request)
 {   

 
 
   session::put('menu','PartyLedger');     
       $pagetitle='Party Ledger';

 

 
      


 
$where = array();

$party = DB::table('v_party')->where('PartyID',session::get('PartyID'))->get(); 


 
if($party[0]->PartyCategoryID==2)
{
 


 $sql = DB::table('journal')
            ->select( DB::raw('sum(if(ISNULL(Dr),0,Dr)-if(ISNULL(Cr),0,Cr)) as Balance'))
            // ->where('PartyID',$request->PartyID)
            ->where('PartyID',session::get('PartyID'))
            ->whereIn('ChartOfAccountID',[210100,110400]) //  A/C PAYABLE ,  A/C RECEIVABLE. 
              ->where('Date','<',$request->StartDate)->get();
            // ->whereBetween('date',array($request->StartDate,$request->EndDate))

  $journal = DB::table('journal')->where('PartyID',session::get('PartyID'))
        ->whereBetween('Date',[$request->StartDate,$request->EndDate])
             ->whereIn('ChartOfAccountID',[210100,110400]) //  A/C PAYABLE ,  A/C RECEIVABLE. 
        ->orderBy('Date', 'asc')
        ->get();

      
}
else
{


 $sql = DB::table('journal')
            ->select( DB::raw('sum(if(ISNULL(Dr),0,Dr)-if(ISNULL(Cr),0,Cr)) as Balance'))
            // ->where('PartyID',session::get('PartyID'))
            ->where($where)
            ->whereIn('ChartOfAccountID',[110400]) // A/C RECEIVABLE. 
              ->where('Date','<',$request->StartDate)->get();
            // ->whereBetween('date',array($request->StartDate,$request->EndDate))


$journal = DB::table('journal')->where('PartyID',session::get('PartyID'))
        ->whereBetween('Date',array($request->StartDate,$request->EndDate))
        ->where($where)
            ->whereIn('ChartOfAccountID',[110400])  // A/C RECEIVABLE.  
        ->orderBy('Date', 'asc')
        ->get();

}
 
 
$sql = $sql ?? (object) [
    'Balance' => 0,
    
];

  
 
 
// dd($sql[0]->Balance);
// $sql= DB::select( DB::raw( 'SET @total := '.$sql[0]->Balance.''));
// $sql= DB::select( DB::raw( 'select @total as t'));

        $sql[0]->Balance = ($sql[0]->Balance ==null) ? '0' :  $sql[0]->Balance;

         // $a = DB::select(DB::raw('select * from v_journal where PartyID = @total'));
         // $journal = DB::select(DB::raw('SELECT a.JournalID, a.ChartOfAccountID, a.*, IF(ISNULL(a.Dr),0,a.Dr) as Dr, a.Cr,sum(if(ISNULL(b.Dr),0,b.Dr)-if(ISNULL(b.Cr),0,b.Cr))+'.$sql[0]->Balance.' as Balance FROM   v_journal a,  v_journal b WHERE b.JournalID <= a.JournalID and a.PartyID='.$request->PartyID.' and b.PartyID='.$request->PartyID.' and a.ChartOfAccountID=110400 and b.ChartOfAccountID=110400 GROUP BY a.JournalID, a.ChartOfAccountID, a.Dr, a.Cr ORDER BY a.JournalID'));
        // $a = DB::table('v_journal')->where('PartyID',DB::raw( '@total'))->get();


       

 

//          $pdf = PDF::loadView ('party_ledger1pdf',compact('journal','pagetitle','sql' ,'party')); 
// //return $pdf->download('pdfview.pdf');
//    $pdf->setpaper('A4', 'portiate');
//       return $pdf->stream();
        
         $pdf = PDF::loadView ('party_ledger1pdf',compact('journal','pagetitle','sql' ,'party')); 
//return $pdf->download('pdfview.pdf');
   $pdf->setpaper('A4', 'landscape');
$pdf->set_option('isPhpEnabled',true);
      return $pdf->stream();
        



     // $journal = DB::table('v_journal')->where('PartyID',1002)->where('ChartOfAccountID',110400)->get();
      // return view ('party_ledger1pdf',compact('journal','pagetitle','sql' ,'party')); 
 }



 public function AgentChangePassword()
     {

         $v_users= DB::table('party')->where('PartyID',session::get('PartyID'))->get();

        return  view ('agent.change_password',compact('v_users'));
     }

public function AgentUpdatePassword(request $request)
     {

    $user= DB::table('party')->where('PartyID',session::get('PartyID'))->get();

    if($user[0]->Password!=$request->input('old_password'))
    {
      
     
       return redirect('AgentChangePassword')->with('error','Old password doesnot matched')->with('class','danger');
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
  'Password' => $request->input('new_password'),
  'DefaultPassword' => 'No',
  
  
);


$id= DB::table('party')->where('PartyID',session::get('PartyID'))->update($data);
return redirect('AgentDashboard')->with('error','Password updated Successfully')->with('class','success');
}



public  function AgentLogout()
{
 Session::flush(); // removes all session data
 return redirect ('/AgentLogin')->with('error', 'Logout Successfully.')->with('class','success');
}
}