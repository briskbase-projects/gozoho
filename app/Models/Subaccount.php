<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subaccount extends Model
{
    protected $fillable = [
        'subaccount_id',
        'zoho_id',
        'zoho_role_id',
        'name',
        'integration_enabled',
        'companyId',
        'address',
        'city',
        'state',
        'country',
        'postalCode',
        'firstName',
        'lastName',
        'email',
        'phone',
        'domain',
    ];
}
