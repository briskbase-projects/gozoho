<?php

namespace App\Services\DataMappers;

use com\zoho\crm\api\users\MinifiedUser;

class ZohoContactDataMapper
{
    public static function map(array $contact, array $payload, $owner)
    {
        $ownerObj = new MinifiedUser();
        $ownerObj->setId($owner->zoho_id);

        // Ensure payload keys are normalized and provide default values
        $normalizedPayload = self::normalizePayload($payload);

        return [
            'First_Name' => $contact['contact']['firstName'] ?? $normalizedPayload['firstName'],
            'Last_Name' => $contact['contact']['lastName'] ?? $normalizedPayload['lastName'],
            'Email' => $contact['contact']['email'] ?? $normalizedPayload['email'],
            'Secondary_Email' => $contact['contact']['additionalEmails'][0]['email'] ?? $normalizedPayload['secondary_email'],
            'Phone' => $contact['contact']['phone'] ?? $normalizedPayload['phone'],
            'Other_Phone' => self::getPhoneByLabel($contact['contact']['additionalPhones'] ?? [], 'Phone') ?? $normalizedPayload['other_phone'],
            'Home_Phone' => self::getPhoneByLabel($contact['contact']['additionalPhones'] ?? [], 'Home') ?? $normalizedPayload['home_phone'],
            'Mobile' => self::getPhoneByLabel($contact['contact']['additionalPhones'] ?? [], 'Mobile') ?? $normalizedPayload['mobile'],
            'Country' => $contact['contact']['country'] ?? $normalizedPayload['country'],
            'Owner' => $ownerObj,
        ];
    }

    private static function normalizePayload(array $payload): array
    {
        return [
            'firstName' => $payload['firstName'] ?? "",
            'lastName' => $payload['lastName'] ?? "",
            'email' => $payload['email'] ?? "",
            'secondary_email' => $payload['secondary_email'] ?? "",
            'phone' => $payload['phone'] ?? "",
            'other_phone' => $payload['other_phone'] ?? "",
            'home_phone' => $payload['home_phone'] ?? "",
            'mobile' => $payload['mobile'] ?? "",
            'country' => $payload['country'] ?? "",
        ];
    }

    private static function getPhoneByLabel(array $additionalPhones, string $label): ?string
    {
        return current(array_filter($additionalPhones, fn($phone) => $phone['phoneLabel'] === $label))['phone'] ?? "";
    }
}
