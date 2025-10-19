<?php

namespace App\Http\Controllers;

use App\Enums\Settings;
use App\Models\Setting;
use App\Models\Subaccount;
use Illuminate\Http\Request;
use App\Services\ZohoService;
use com\zoho\crm\api\users\Role;
use com\zoho\crm\api\record\Record;
use com\zoho\crm\api\users\MinifiedUser;
use com\zoho\crm\api\users\Profile;

class DashboardController extends Controller
{
    public function index(Request $request, ZohoService $zoho_service)
    {

        $totalSubaccounts = Subaccount::count();
        $activeSubaccounts = Subaccount::where("integration_enabled", 1)->count();

        $modules = $zoho_service->getAllModules();
        $modulesCount = count($modules);



        $ghlSetting = Setting::where("name", Settings::GHL_INTEGRATION)->exists();
        $zohoSetting = false;
        return view('dashboard', compact('activeSubaccounts', 'totalSubaccounts', 'modules', 'zohoSetting', 'ghlSetting'));
    }

    public function test(ZohoService $zoho_service)
    {
        // $owner = new MinifiedUser();
        // $owner->setId('875786052');

        // dd($zoho_service->createLead([
        //     'Company' => 'Test Company',  // Lead's Company
        //     'Last_Name' => 'Doe',         // Lead's Last Name
        //     'First_Name' => 'John',       // Lead's First Name
        //     'Email' => 'johndoe@test.com', // Lead's Email
        //     'Phone' => '1234567890',      // Lead's Phone Number
        //     'Designation' => 'Web',       // Lead Source
        //     'Owner' => $owner             // Pass the MinifiedUser object here
        // ]));

        // $leadId = '4446535000000602001'; // Example Lead ID
        // $moduleAPIName = 'Leads'; // The module name (parent module)
        // $relatedListAPIName = 'Notes'; // The related list module name (e.g., Notes)
        // $fields = 'Parent_Id,Note_Title,Note_Content'; // Optional fields you want to fetch

        // dd($zoho_service->getRelatedRecords($leadId, $moduleAPIName, $relatedListAPIName, $fields));

        // $record = new Record();
        // $record->addKeyValue("module", [
        //     "api_name" => "Leads",
        //     "id" => "4446535000000002175"
        // ]);
        // $record->addKeyValue('id', '4446535000000602001');
        // dd($zoho_service->createLeadNote([
        //     "Parent_Id" => $record, 
        //     "Note_Content" => "Notes added by the api", 
        //     "Note_Title" => "Notes Title"
        // ]));

        // dd($zoho_service->getRoleIdByName("Manager"));
        // dd($zoho_service->getProfileIdByName("Standard"));
        // dd($zoho_service->getUsers());

        // $roleRecord = new Role();
        // $roleRecord->setId($zoho_service->getRoleIdByName("Manager"));

        // $profileRecord = new Profile();
        // $profileRecord->setId($zoho_service->getProfileIdByName("Standard"));

        // $userData = [
        //     'name' => 'John Doe',
        //     'firstName' => 'John',
        //     'lastName' => 'Doe',
        //     'email' => 'john.doe@example.com',
        //     'mobile' => '+123112341242',
        //     // 'website' => 'briskbase.com',
        //     'role' => $roleRecord,
        //     'profile' => $profileRecord,
        //     // 'status' => 'active',
        //     // 'confirm' => true
        // ];

        // dd($zoho_service->addUser($userData));
    }
}
