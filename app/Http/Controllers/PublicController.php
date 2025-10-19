<?php

namespace App\Http\Controllers;

use App\Enums\Settings;
use App\Models\Setting;
use App\Enums\Enums\GHLEnum;
use App\Services\GHLService;
use Illuminate\Http\Request;
use App\Services\ZohoService;
use com\zoho\crm\api\record\Record;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use com\zoho\crm\api\users\MinifiedUser;
use App\Services\DataMappers\ZohoLeadDataMapper;
use App\Services\DataMappers\ZohoContactDataMapper;

class PublicController extends Controller
{

    // businesses.readonly businesses.write companies.readonly conversations.write conversations/message.readonly conversations/message.write contacts.write contacts.readonly locations.write locations.readonly locations/tasks.write locations/tags.readonly locations/tags.write locations/templates.readonly users.readonly users.write
    public function redirectToGHL()
    {
        $url = 'https://marketplace.gohighlevel.com/oauth/chooselocation?response_type=code&redirect_uri='
            . env('GO_HIGH_LEVEL_REDIRECT') .
            '&client_id=' . env('GO_HIGH_LEVEL_CLIENT_ID') .
            '&scope=businesses.readonly businesses.write companies.readonly conversations.write conversations/message.readonly conversations/message.write contacts.write contacts.readonly locations.write locations.readonly locations/tasks.write locations/tags.readonly locations/tags.write locations/templates.readonly users.readonly users.write';
        return redirect()->away($url);
    }

    public function storeGHL(Request $request)
    {

        $code = $request->code;

        $response = Http::asForm()->post('https://services.leadconnectorhq.com/oauth/token', [
            'client_id' => env('GO_HIGH_LEVEL_CLIENT_ID'),
            'client_secret' => env('GO_HIGH_LEVEL_SECRET'),
            'grant_type' => 'authorization_code',
            'code' => $code,
            'redirect_uri' => env('GO_HIGH_LEVEL_REDIRECT'),
            'user_type' => 'Company'
        ]);

        if ($response->successful()) {
            $data = $response->json();
            Setting::updateOrCreate(
                [
                    'name' => Settings::GHL_INTEGRATION
                ],
                [
                    'name' => Settings::GHL_INTEGRATION,
                    'value' => $data['access_token'],
                    'meta_data' => $data
                ]
            );
            return redirect()->to('dashboard');
        } else {
            Log::info("==== Error in getting the Go High Level response=====");
            Log::info($response->json());
        }
    }

    public function handleWebhook(Request $request, GHLService $ghl_service, ZohoService $zoho_service)
    {
        $payload = $request->all();
        $owner = $zoho_service->getRecordOwner($payload['locationId']);
        if (is_null($owner)) {
            Log::info('Integration not enabled for this partner.');
            Log::info('GoHighLevel Webhook Payload:', $payload);

            return response()->json(['message' => 'Integration not enabled for this partner.'], 200);
        }

        if (isset($payload['type'])) {
            switch ($payload['type']) {
                case 'ContactCreate':
                case 'ContactUpdate':
                    Log::info('Zoho contact created:', $payload);
                    $zoho_lead = $zoho_service->searchLeadsByPhone($payload['phone']);
                    $zoho_contact = $zoho_service->searchContactByPhone($payload['phone']);
                    $contact = $ghl_service->getContactById($payload['id'], $payload['locationId']);

                    $zohoLeadData = ZohoLeadDataMapper::map($contact, $payload, $owner);

                    if ($contact['contact']['type'] == "lead") {
                        if (count($zoho_lead) == 0) {
                            $zohoResponse = $zoho_service->createLead($zohoLeadData);
                        } else {
                            $zohoResponse = $zoho_service->updateLead($zoho_lead[0]->getId(), $zohoLeadData);
                        }

                        Log::info('Zoho leads created:', $zohoResponse);
                    } else {
                        $zohoContactData = ZohoContactDataMapper::map($contact, $payload, $owner);
                        if (count($zoho_contact) == 0) {
                            $zohoResponse = $zoho_service->createContact($zohoContactData);
                        } else {
                            $zohoResponse = $zoho_service->updateContact($zoho_lead[0]->getId(), $zohoContactData);
                        }
                    }

                    Log::info('Zoho contact created:', $zohoResponse);

                    break;
                case 'OutboundMessage':
                    // Log::info('Zoho contact created:', $payload);
                    // User jisko message send kia gya
                    $contact = $ghl_service->getContactById($payload['contactId'], $payload['locationId']);
                    $zoho_lead = $zoho_service->searchLeadsByPhone($contact['contact']['phone']);
                    // dd($contact);
                    // check kia ager contact ni pehly se to new bna lo 
                    $zohoContactData = ZohoLeadDataMapper::map($contact, $payload, $owner);
                    if (count($zoho_lead) == 0) {
                        $zohoLeadId = $zoho_service->createLead($zohoContactData);
                    } else {
                        $zohoLeadId = $zoho_lead[0]->getId();
                    }
                    switch ($payload['messageType']) {
                        case GHLEnum::MESSAGE_TYPE_EMAIL:
                            // yaha pr main jis ne message send kia hai usko check krne lga hun
                            $user = $ghl_service->getUserById($payload['userId']);
                            $contact['contact'] = $user;
                            $zoho_contact = $zoho_service->searchContactByEmail($user['email']);

                            // check kia ager contact ni pehly se to new bna lo 
                            $zohoContactData = ZohoContactDataMapper::map($contact, [], $owner);

                            if (count($zoho_contact) == 0) {
                                $zohoContactId = $zoho_service->createContact($zohoContactData);
                            } else {
                                $zohoContactId = $zoho_contact[0]->getId();
                            }

                            $record = new Record();
                            $record->addKeyValue("module", [
                                "api_name" => "Leads"
                            ]);
                            $record->addKeyValue('id', $zohoLeadId);

                            $ownerObj = new MinifiedUser();
                            $ownerObj->setId($zohoContactId);

                            $zoho_service->createLeadNote([
                                "Parent_Id" => $record,
                                "Note_Content" => "From: " . $payload['from'] . '
' . "To: " . $payload['to'] . '
' . "Body: " . extractBodyText($payload['body']),
                                "Note_Title" => $payload['messageType'] . ": " . $payload['subject'],
                                "Created_By" => $ownerObj
                            ]);
                            break;
                    }
                case 'InboundMessage':
                    // Log::info('Zoho contact created:', $payload);
                    // User jisko message send kia gya
                    $contact = $ghl_service->getContactById($payload['contactId'], $payload['locationId']);
                    // dd($contact);
                    $zoho_lead = $zoho_service->searchLeadsByPhone($contact['contact']['phone']);
                    // dd($contact);
                    // check kia ager contact ni pehly se to new bna lo 
                    $zohoContactData = ZohoLeadDataMapper::map($contact, $payload, $owner);
                    if (count($zoho_lead) == 0) {
                        $zohoLeadId = $zoho_service->createLead($zohoContactData);
                    } else {
                        $zohoLeadId = $zoho_lead[0]->getId();
                    }

                    switch ($payload['messageType']) {
                        case GHLEnum::MESSAGE_TYPE_EMAIL:
                            $record = new Record();
                            $record->addKeyValue("module", [
                                "api_name" => "Leads"
                            ]);
                            $record->addKeyValue('id', $zohoLeadId);

                            // $ownerObj = new MinifiedUser();
                            // $ownerObj->setId($zohoContactId);

                            $zoho_service->createLeadNote([
                                "Parent_Id" => $record,
                                "Note_Content" => "From: " . $payload['from'] . '
' . "To: " . $payload['to'] . '
' . "Body: " . extractBodyText($payload['body']),
                                "Note_Title" => $payload['messageType'] . ": " . $payload['subject'],
                                // "Created_By" => $ownerObj
                            ]);
                            break;
                        case GHLEnum::MESSAGE_TYPE_SMS:
                            $record = new Record();
                            $record->addKeyValue("module", [
                                "api_name" => "Leads"
                            ]);
                            $record->addKeyValue('id', $zohoLeadId);

                            // $ownerObj = new MinifiedUser();
                            // $ownerObj->setId($zohoContactId);

                            $zoho_service->createLeadNote([
                                "Parent_Id" => $record,
                                "Note_Content" => $payload['body'],
                                "Note_Title" => $payload['messageType'] . ": " . $payload['status'],
                                // "Created_By" => $ownerObj
                            ]);
                            break;
                    }

                    break;
                default:
                    Log::warning('Unhandled webhook type:', ['type' => $payload['type']]);
                    break;
            }
        } else {
            Log::error('Missing type in webhook payload.');
        }

        Log::info('GoHighLevel Webhook Payload:', $payload);

        // Respond with a success message
        return response()->json(['message' => 'Webhook received successfully'], 200);
    }

    public function disconnectGHL()
    {
        Setting::where("name", Settings::GHL_INTEGRATION)->delete();

        return redirect()->back()->with("success", "GHL account disconnected successfully");
    }
}
