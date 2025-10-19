<?php

namespace App\Models\Zoho;

use Asciisd\Zoho\ZohoManager;
use Asciisd\Zoho\Models\Zohoable;

class Accounts extends Zohoable
{
    // this is your Zoho module API Name
    protected $zoho_module_name = 'Accounts';

    public function searchCriteria(){
        // you should return string of criteria that you want to find current record in crm with.
        //EX:
        return ZohoManager::make('Accounts')
                            ->where('PaymentID', $this->payment_id)
                            ->andWhere('Order_ID', $this->order_id)
                            ->getCriteria();
    }

    public function zohoMandatoryFields() {
        // you should return array of mandatory fields to create module from this model
        // EX:
        return ['Base_Currency' => $this->currency];
    }
}
}
