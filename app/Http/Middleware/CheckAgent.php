<?php

namespace App\Http\Middleware;

use Closure;
use Session;
 
use URL;
use DB;
class CheckAgent
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        

             if(session::get('PartyID')==null)
         {

          // session::flash('error', 'Invalid Rollno or Password. Try again');
        return redirect('/AgentLogin')->with('error', 'Session expired')->with('class','danger');
         }
         else
         {

            return $next($request);
         }



       
    }
}

 