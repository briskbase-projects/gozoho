<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Setting;
use App\Models\Subaccount;
use App\Services\GHLService;
use App\Services\ZohoService;
use Illuminate\Http\Request;
use Asciisd\Zoho\ZohoManager;
use Illuminate\Support\Facades\Cache;

class SubaccountController extends Controller
{
    public function index()
    {
        $subaccounts = Subaccount::all();
        return view('subaccounts.index', compact('subaccounts'));
    }

    public function create(ZohoService $zoho_service)
    {
        $zohoUsers = $zoho_service->getUsers();
        $zohoRoles = $zoho_service->getRoles();
        return view('subaccounts.create', compact('zohoUsers', 'zohoRoles'));
    }

    public function store(Request $request, GHLService $ghl_service)
    {
        $request->validate([
            'subaccount_id' => 'required|unique:subaccounts',
            'zoho_id' => 'required|unique:subaccounts',
            'zoho_role_id' => 'required',
            'integration_enabled' => 'required|boolean',
        ]);
        try {
            $response = $ghl_service->getGhlLocation($request->subaccount_id);
        } catch (Exception $error) {
            return redirect()->back()->with('error', 'Sub-Account id is not valid.');
        }

        $location = $response['location'];

        Subaccount::create([
            'subaccount_id' => $location['id'],
            'zoho_id' => $request->zoho_id,
            'zoho_role_id' => $request->zoho_role_id,
            'name' => $location['business']['name'],
            'companyId' => $location['companyId'],
            'address' => $location['business']['address'],
            'city' => $location['business']['city'],
            'state' => $location['business']['state'],
            'country' => $location['business']['country'],
            'postalCode' => $location['business']['postalCode'],
            'firstName' => $location['firstName'],
            'lastName' => $location['lastName'],
            'email' => $location['email'],
            'phone' => $location['phone'],
            'domain' => $location['domain'],
            'integration_enabled' => $request->integration_enabled, // Make sure to include any fields from the form request
        ]);

        return redirect()->route('subaccounts.index')->with('success', 'Subaccount created successfully.');
    }

    public function edit(Subaccount $subaccount, ZohoService $zoho_service)
    {
        $zohoUsers = $zoho_service->getUsers();
        $zohoRoles = $zoho_service->getRoles();
        return view('subaccounts.edit', compact('subaccount', 'zohoUsers', 'zohoRoles'));
    }

    public function update(Request $request, Subaccount $subaccount, GHLService $ghl_service)
    {
        $request->validate([
            'subaccount_id' => 'required|unique:subaccounts,subaccount_id,' . $subaccount->id,
            'zoho_id' => 'required|unique:subaccounts,zoho_id,' . $subaccount->id,
            'integration_enabled' => 'required|boolean',
        ]);

        if ($subaccount->subaccount_id !== $request->subaccount_id) {
            try {
                $response = $ghl_service->getGhlLocation($request->subaccount_id);
            } catch (Exception $error) {
                return redirect()->back()->with('error', 'Sub-Account id is not valid.');
            }

            $location = $response['location'];

            $subaccount->update([
                'subaccount_id' => $location['id'],
                'zoho_id' => $request->zoho_id,
                'zoho_role_id' => $request->zoho_role_id,
                'name' => $location['business']['name'],
                'companyId' => $location['companyId'],
                'address' => $location['business']['address'],
                'city' => $location['business']['city'],
                'state' => $location['business']['state'],
                'country' => $location['business']['country'],
                'postalCode' => $location['business']['postalCode'],
                'firstName' => $location['firstName'],
                'lastName' => $location['lastName'],
                'email' => $location['email'],
                'phone' => $location['phone'],
                'domain' => $location['domain'],
                'integration_enabled' => $request->integration_enabled
            ]);
        } else {
            $subaccount->update([
                'zoho_id' => $request->zoho_id,
                'zoho_role_id' => $request->zoho_role_id,
                'integration_enabled' => $request->integration_enabled
            ]);
        }

        return redirect()->route('subaccounts.index')->with('success', 'Subaccount updated successfully.');
    }

    public function destroy(Subaccount $subaccount)
    {
        $subaccount->delete();

        return redirect()->route('subaccounts.index')->with('success', 'Subaccount deleted successfully.');
    }
}
