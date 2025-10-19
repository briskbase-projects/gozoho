<?php

namespace App\Services;

use Exception;
use App\Models\Setting;
use App\Models\Subaccount;
use App\Enums\TicketStatus;
use Asciisd\Zoho\ZohoManager;
use com\zoho\crm\api\record\Record;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class ZohoService
{
    public function __construct() {}

    public function getAllModules()
    {
        $cacheKey = 'zoho_modules';
        $cacheDuration = now()->addDays(7);

        $data = Cache::remember($cacheKey, $cacheDuration, function () {
            $response = ZohoManager::make();
            $modules  = $response->getAllModules();
            return $modules;
        });

        return $data;
    }

    function getAccounts()
    {
        return ZohoManager::make('Accounts')->getRecords(['id', 'Account_Name', 'Account_Owner', 'Billing_Street']);
    }

    function getRecordOwner($locationId)
    {
        return Subaccount::where("subaccount_id", $locationId)->where("integration_enabled", 1)->first();
    }

    function getUsers()
    {
        return (new ZohoManager)->getAllUsers();
    }

    function getRoles()
    {
        return (new ZohoManager)->getAllRoles();
    }

    // function addUser(array $data) {
    //     return (new ZohoManager)->createUser($data);
    // }

    function getRoleIdByName($name)
    {
        return (new ZohoManager)->searchRoleByName($name);
    }

    function getProfileIdByName($name)
    {
        return (new ZohoManager)->searchProfileByName($name);
    }

    function searchLeadsByPhone($phone)
    {
        $leads = ZohoManager::make('Leads');

        $response = $leads->searchRecordsByPhone($phone);

        return $response;
    }

    function searchContactByPhone($phone)
    {
        $contact = ZohoManager::make('Contacts');

        $response = $contact->searchRecordsByPhone($phone);

        return $response;
    }

    function searchContactByEmail($email)
    {
        $contact = ZohoManager::make('Contacts');

        $response = $contact->searchRecordsByEmail($email);

        return $response;
    }

    function createLead($data)
    {
        try {
            // Make the API call to create a lead
            $leads = ZohoManager::make('Leads');
            $response = $leads->create($data);

            // Check if the response is an array and not empty
            if (is_array($response) && !empty($response)) {
                // The response should be a SuccessResponse object in the array
                $zohoResponse = $response[0]; // First response object

                // Check if it's an instance of SuccessResponse
                if ($zohoResponse instanceof \com\zoho\crm\api\record\SuccessResponse) {
                    $details = $zohoResponse->getDetails();

                    // Check if 'id' is available in the response details
                    if (isset($details['id'])) {
                        return $details['id']; // Return the lead ID
                    } else {
                        // If 'id' is not present, throw an exception
                        throw new Exception('ID not found in Zoho response details.');
                    }
                }
            }

            // If the response is empty or not a SuccessResponse, return null
            throw new Exception('No valid response received or invalid response format.');
        } catch (\Exception $e) {
            // Log the exception for debugging purposes
            \Log::error('Zoho Lead Creation Error: ' . $e->getMessage());
            return null; // Return null or handle the exception as needed
        }
    }

    function UpdateLead($leadId, $data)
    {
        $lead = ZohoManager::make('Leads');
        $record = new Record();
        $record->setId($leadId);
        foreach ($data as $name => $value) {
            $record->addKeyValue($name, $value);
        }
        $response = $lead->update($record);
        return $response;
    }

    function createContact($data)
    {
        try {
            // Make the API call to create a contact
            $contact = ZohoManager::make('Contacts');
            $response = $contact->create($data);

            // Check if the response is an array and not empty
            if (is_array($response) && !empty($response)) {
                // The response should be a SuccessResponse object in the array
                $zohoResponse = $response[0]; // First response object

                // Check if it's an instance of SuccessResponse
                if ($zohoResponse instanceof \com\zoho\crm\api\record\SuccessResponse) {
                    $details = $zohoResponse->getDetails();

                    // Check if 'id' is available in the response details
                    if (isset($details['id'])) {
                        return $details['id']; // Return the contact ID
                    } else {
                        // If 'id' is not present, throw an exception
                        throw new Exception('ID not found in Zoho response details.');
                    }
                }
            }

            // If the response is empty or not a SuccessResponse, return null
            throw new Exception('No valid response received or invalid response format.');
        } catch (\Exception $e) {
            // Log the exception for debugging purposes
            \Log::error('Zoho Contact Creation Error: ' . $e->getMessage());
            return null; // Return null or handle the exception as needed
        }
    }

    function updateContact($contactId, $data)
    {
        $contact = ZohoManager::make('Contacts');
        $record = new Record();
        $record->setId($contactId);
        foreach ($data as $name => $value) {
            $record->addKeyValue($name, $value);
        }
        $response = $contact->update($record);
        return $response;
    }

    function createLeadNote($data)
    {
        $note = ZohoManager::make("Notes");
        $response = $note->create($data);

        return $response;
    }

    // function getRelatedRecords($leadId, $moduleAPIName, $relatedListAPIName, $fields) {
    //     return (new ZohoManager())->getRelatedRecords($leadId, $moduleAPIName, $relatedListAPIName, $fields);
    // }
}
