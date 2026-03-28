<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Party;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Hash;

use Laravel\Sanctum\HasApiTokens;
use Laravel\Sanctum\PersonalAccessToken;
use Carbon\Carbon;


class AuthController extends Controller
{
    /**
     * Handle login request.
     */
     
     
    public function partylogin(Request $request)
    {
        
     // Step 1: Validate the input
    $request->validate([
        'email' => 'required',
        'password' => 'required|min:2',
    ]);

    // Step 2: Get the input values
    $input = $request->only(['email', 'password']);
    $username = $input['email'];
    $password = $input['password'];

    // Step 3: Retrieve the user from the database
    $user = DB::table('party')
        ->where('PartyID', '=', $username)
        ->first();

 
     // Step 4: Validate the user and password
    if (!$user ) {
        return response()->json(['message' => 'Invalid credentials'], 401);
    }

    // Step 5: Generate the token (ensure your Party model uses Sanctum)
    $partyModel = \App\Models\Party::find($user->PartyID);
    $token = $partyModel->createToken('API Token')->plainTextToken;

    // Step 6: Return the token in the response
    return response()->json([
        'message' => 'Login successful',
        'token' => $token,
        'user' => [
            'PartyID' => $user->PartyID,
            'PartyName' => $user->PartyName,
        ],
    ]);
}


    /**
     * Fetch journal data after authentication.
     */
    public function getJournalData(Request $request)
    {

 
         // Assuming you have a Journal model
        
    	 // Dump the entire request headers
     
    // Alternatively, get and dump the bearer token
    $token = $request->bearerToken();
 
    if (!$token) {
        return response()->json(['message' => 'Token is missing'], 401);
    }	




 
     // Step 2: Decode the token to get the user (Assuming you're using Sanctum)
    $tokenData = PersonalAccessToken::findToken($token);
 

    if (!$tokenData) {
        return response()->json(['message' => 'Invalid token'], 401);
    }

    // Step 3: Get the PartyID from the token data
    $partyID = $tokenData->tokenable_id; 


 // // Calculate today's date and the date 3 months ago
 //  $endDate = Carbon::today()->format('Y-m-d'); // Today, formatted as 'Y-m-d'
 //    $startDate = Carbon::today()->subMonths(3)->format('Y-m-d'); //nths ago from today


     $sql = DB::table('journal')
            ->select( DB::raw('sum(if(ISNULL(Dr),0,Dr)-if(ISNULL(Cr),0,Cr)) as Balance'))
            
            ->where('PartyID',$partyID)
            ->whereIn('ChartOfAccountID',[210100,110400]) //  A/C PAYABLE ,  A/C RECEIVABLE. 
              ->where('Date','<',$request->startDate)
              ->get();

            // ->whereBetween('date',array($request->StartDate,$request->EndDate))

  $journal = DB::table('journal')
  ->where('PartyID',$partyID)
        ->whereBetween('Date',array($request->startDate,$request->endDate))
            ->whereIn('ChartOfAccountID',[210100,110400]) //  A/C PAYABLE ,  A/C RECEIVABLE. 
        ->orderBy('Date', 'asc')
        ->get();    



        return response()->json([
            'message' => 'Token is valid',
            'PartyID' => $partyID,
            'startDate' => $request->startDate,
            'endDate' => $request->endDate,
            'opening_balance' => $sql[0]->Balance,
            'journal' => $journal,
        ]);
    }
    
    
    function testapi()
    {
     return response()->json(['mesage' => '1234']);
    }
}
