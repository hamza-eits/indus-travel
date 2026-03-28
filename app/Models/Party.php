<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Party extends Authenticatable
{
    use HasApiTokens;

    protected $table = 'party';
    protected $primaryKey = 'PartyID';
    public $timestamps = false;

    protected $fillable = [
        'PartyCategoryID',
        'PartyName',
        'Email',
        'Password',
        'Address',
        'Phone',
        'Mobile',
        'TRN',
        'Website',
        'Active',
        'InvoiceDueDays',
        'eDate',
        'DefaultPassword',
    ];

    protected $hidden = [
        'Password', // Hides the password in arrays and JSON outputs
    ];

    /**
     * Get the password for authentication.
     *
     * Laravel expects 'password' to be the column name. If your database column is 'Password',
     * you need to override the method to point to the correct attribute.
     */
    public function getAuthPassword()
    {
        return $this->Password;
    }
}
