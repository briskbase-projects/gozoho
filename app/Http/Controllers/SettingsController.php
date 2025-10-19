<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class SettingsController extends Controller
{
    public function index()
    {
        // Read current environment variables
        $settings = [
            "HEADING" => "GHL Settings",
            'GO_HIGH_LEVEL_API_URL' => env('GO_HIGH_LEVEL_API_URL'),
            'GO_HIGH_LEVEL_API_VERSION' => env('GO_HIGH_LEVEL_API_VERSION'),
            'GO_HIGH_LEVEL_REDIRECT' => env('GO_HIGH_LEVEL_REDIRECT'),
            'GO_HIGH_LEVEL_CLIENT_ID' => env('GO_HIGH_LEVEL_CLIENT_ID'),
            'GO_HIGH_LEVEL_SECRET' => env('GO_HIGH_LEVEL_SECRET'),
            
            "ZOHO_HEADING" => "ZOHO Settings",
            'ZOHO_AUTH_FLOW_TYPE' => env('ZOHO_AUTH_FLOW_TYPE'),
            'ZOHO_CLIENT_ID' => env('ZOHO_CLIENT_ID'),
            'ZOHO_CLIENT_SECRET' => env('ZOHO_CLIENT_SECRET'),
            'ZOHO_REDIRECT_URI' => env('ZOHO_REDIRECT_URI'),
            'ZOHO_CURRENT_USER_EMAIL' => env('ZOHO_CURRENT_USER_EMAIL'),
            'ZOHO_TOKEN' => env('ZOHO_TOKEN'),
            'ZOHO_DATACENTER' => env('ZOHO_DATACENTER'),
            'ZOHO_SANDBOX' => env('ZOHO_SANDBOX'),
        ];

        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        // Validate input
        $request->validate([
            'GO_HIGH_LEVEL_API_URL' => 'required|string',
            'GO_HIGH_LEVEL_API_VERSION' => 'required|string',
            'GO_HIGH_LEVEL_REDIRECT' => 'required|string',
            'GO_HIGH_LEVEL_CLIENT_ID' => 'required|string',
            'GO_HIGH_LEVEL_SECRET' => 'required|string',

            'ZOHO_AUTH_FLOW_TYPE' => 'required|string',
            'ZOHO_CLIENT_ID' => 'required|string',
            'ZOHO_CLIENT_SECRET' => 'required|string',
            'ZOHO_REDIRECT_URI' => 'required|url',
            'ZOHO_CURRENT_USER_EMAIL' => 'required|email',
            'ZOHO_TOKEN' => 'required|string',
            'ZOHO_DATACENTER' => 'required|string',
            'ZOHO_SANDBOX' => 'required|boolean',
        ]);

        // Update .env file
        $envPath = base_path('.env');
        $envContent = File::get($envPath);

        foreach ($request->all() as $key => $value) {
            // Handle checkboxes
            if ($key === 'ZOHO_SANDBOX') {
                $envContent = preg_replace(
                    "/^{$key}=.*$/m",
                    "{$key}=" . ($value ? 'true' : 'false'),
                    $envContent
                );
            } else {
                // Properly format the value
                $formattedValue = strpos($value, ' ') !== false ? "\"{$value}\"" : $value;
                $envContent = preg_replace(
                    "/^{$key}=.*$/m",
                    "{$key}={$formattedValue}",
                    $envContent
                );
            }
        }

        File::put($envPath, $envContent);

        // Clear cached config
        \Artisan::call('config:clear');

        return redirect()->back()->with('success', 'Settings updated successfully.');
    }
}
