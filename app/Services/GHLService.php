<?php

namespace App\Services;

use Exception;
use Carbon\Carbon;
use App\Models\Setting;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class GHLService
{

    protected $ghlIntegration;

    public function __construct()
    {
        $ghlIntegration = Setting::where('name', 'ghl_integration')->first();
        $this->ghlIntegration = $ghlIntegration;

        if ($this->isAccessTokenExpired()) {
            $this->refreshAccessToken();
        }
    }

    protected function isAccessTokenExpired()
    {
        $expiresIn = $this->ghlIntegration['meta_data']['expires_at'] ?? null;

        if (!$expiresIn) {
            return true;
        }
        $expiresAt = Carbon::parse($expiresIn);
        return $expiresAt->isPast();
    }

    protected function refreshAccessToken()
    {
        $refreshToken = $this->ghlIntegration['meta_data']['refresh_token'];

        $response = Http::asForm()->post('https://services.leadconnectorhq.com/oauth/token', [
            'client_id' => env('GO_HIGH_LEVEL_CLIENT_ID'),
            'client_secret' => env('GO_HIGH_LEVEL_SECRET'),
            'grant_type' => 'refresh_token',
            'refresh_token' => $refreshToken,
        ]);

        if ($response->successful()) {
            $data = $response->json();

            Setting::updateOrCreate(
                ['name' => 'ghl_integration'],
                [
                    'value' => $data['access_token'],
                    'meta_data' => array_merge($data, ['expires_at' => now()->addSeconds($data['expires_in'])->toDateTimeString()]),
                ]
            );
            $ghlIntegration = Setting::where('name', 'ghl_integration')->first();
            $this->ghlIntegration = $ghlIntegration;
        } else {
            Log::error('Error refreshing GHL access token: ' . $response->body());
            throw new \Exception("Error refreshing the GHL access token.");
        }
    }


    public function getUserWithTypeAndRole($email, $type, $role)
    {
        $companyId = $this->ghlIntegration['meta_data']['companyId'];
        $response = Http::withHeaders([
            'Content-type' => 'application/json',
            'Authorization' => 'Bearer ' . $this->ghlIntegration['value'],
            'Version' => config('services.ghl.api_version'),
        ])->get(config('services.ghl.api_url') . "users/search?companyId={$companyId}&role={$role}&type={$type}&query={$email}");
        return $response->json();
    }


    public function getGhlLocation($location_id)
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->ghlIntegration['value'],
            'Version' => config('services.ghl.api_version'),
        ])->get(config('services.ghl.api_url') . "locations/{$location_id}");

        if ($response->successful()) {
            return $response->json();
        } else {
            Log::info('==== GHL SERVICE - getGhlLocation() =====');
            Log::info(json_encode($response->json()));
            return null;
        }
    }


    public function updateUser($user_id, $body)
    {
        $body['companyId'] = $this->ghlIntegration['meta_data']['companyId'];
        $response = Http::withHeaders([
            'Content-type' => 'application/json',
            'Authorization' => 'Bearer ' . $this->ghlIntegration['value'],
            'Version' => config('services.ghl.api_version'),
        ])->put(config('services.ghl.api_url') . "users/{$user_id}", $body);

        if ($response->successful()) {
            return $response->json();
        } else {
            Log::info('==== GHL SERVICE - updateUser() =====');
            Log::info(json_encode($response->json()));
            return null;
        }
    }

    public function getUserById($userId)
    {
        $companyId = $this->ghlIntegration['meta_data']['companyId'];
        $response = Http::withHeaders([
            'Content-type' => 'application/json',
            'Authorization' => 'Bearer ' . $this->ghlIntegration['value'],
            'Version' => config('services.ghl.api_version'),
        ])->get(config('services.ghl.api_url') . "users/" . $userId);
        return $response->json();
    }

    public function createContact($data)
    {
        $locationObj = $this->generateLocationLevelKey($data['locationId']);
        $response = Http::withHeaders([
            'Content-type' => 'application/json',
            'Authorization' => 'Bearer ' . $locationObj['access_token'],
            'Version' => config('services.ghl.api_version'),
        ])->post(config('services.ghl.api_url') . 'contacts/', $data);

        if ($response->successful()) {
            return $response->json();
        } else {
            Log::info('==== GHL SERVICE - createContact() =====');
            Log::info($response->body());
            return null;
        }
    }

    public function upsertContact($data)
    {
        $locationObj = $this->generateLocationLevelKey($data['locationId']);
        $response = Http::withHeaders([
            'Content-type' => 'application/json',
            'Authorization' => 'Bearer ' . $locationObj['access_token'],
            'Version' => config('services.ghl.api_version'),
        ])->post(config('services.ghl.api_url') . 'contacts/upsert', $data);
        if ($response->successful()) {
            return $response->json();
        } else {
            Log::info('==== GHL SERVICE - createContact() =====');
            Log::info($response->body());
            return null;
        }
    }


    public function updateContact($id, $data)
    {

        try {
            $locationObj = $this->generateLocationLevelKey($data['locationId']);
            unset($data['locationId']);
            $response = Http::withHeaders([
                'Content-type' => 'application/json',
                'Authorization' => 'Bearer ' . $locationObj['access_token'],
                'Version' => config('services.ghl.api_version'),
            ])->put(config('services.ghl.api_url') . "contacts/$id", $data);

            if ($response->successful()) {
                return $response->json();
            } else {
                Log::info('==== GHL SERVICE - updateContact() =====');
                Log::info(json_encode($response->json()));
                return null;
            }
        } catch (Exception $error) {
            return $response->throw();
        }
    }

    public function generateLocationLevelKey($location_id)
    {
        $tokenObj = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->ghlIntegration['value'],
            'Version' => '2021-07-28'
        ])->asForm()->post('https://services.leadconnectorhq.com/oauth/locationToken', [
            'companyId' => $this->ghlIntegration['meta_data']['companyId'],
            'locationId' => $location_id,
        ]);

        if ($tokenObj->failed()) {
            $tokenObj->throw();
        }

        return $tokenObj->json();
    }

    public function getContactById($id, $locationId)
    {
        $locationObj = $this->generateLocationLevelKey($locationId);
        $response = Http::withHeaders([
            'Content-type' => 'application/json',
            'Authorization' => 'Bearer ' . $locationObj['access_token'],
            'Version' => config('services.ghl.api_version'),
        ])->get(config('services.ghl.api_url') . 'contacts/' . $id);

        if ($response->successful()) {
            return $response->json();
        } else {
            Log::info('==== GHL SERVICE - Error getContactById() =====');
            Log::info($response->body());
            return null;
        }
    }

    public function getContactsByLocation($locationId)
    {
        $locationObj = $this->generateLocationLevelKey($locationId);
        $response = Http::withHeaders([
            'Content-type' => 'application/json',
            'Authorization' => 'Bearer ' . $locationObj['access_token'],
            'Version' => config('services.ghl.api_version'),
        ])->get(config('services.ghl.api_url') . 'contacts/?locationId=' . $locationId);
        if ($response->successful()) {
            return $response->json();
        } else {
            Log::info('==== GHL SERVICE - Error getContactsByLocation() =====');
            Log::info($response->body());
            return $response->body();
        }
    }

    public function getContactsByName($locationId, $name)
    {
        $locationObj = $this->generateLocationLevelKey($locationId);
        $response = Http::withHeaders([
            'Content-type' => 'application/json',
            'Authorization' => 'Bearer ' . $locationObj['access_token'],
            'Version' => config('services.ghl.api_version'),
        ])->get(config('services.ghl.api_url') . 'contacts/?locationId=' . $locationId . '&query=' . $name);
        if ($response->successful()) {
            return $response->json();
        } else {
            Log::info('==== GHL SERVICE - Error getContactsByLocation() =====');
            Log::info($response->body());
            return $response->body();
        }
    }
}
