<?php

namespace App\Services\DataMappers;

use com\zoho\crm\api\users\MinifiedUser;

class ZohoLeadDataMapper
{
    public static function map(array $contact, array $payload, $owner): array
    {
        $ownerObj = new MinifiedUser();
        $ownerObj->setId($owner->zoho_id);

        // Ensure payload keys are normalized
        $normalizedPayload = self::normalizePayload($payload);

        return [
            'Owner' => $ownerObj,
            'Email' => $contact['contact']['email'] ?? $normalizedPayload['email'],
            'Secondary_Email' => $contact['contact']['additionalEmails'][0]['email'] ?? $normalizedPayload['secondary_email'],
            'First_Name' => $contact['contact']['firstName'] ?? $normalizedPayload['firstName'],
            'Last_Name' => $contact['contact']['lastName'] ?? $normalizedPayload['lastName'],
            'Phone' => $contact['contact']['phone'] ?? $normalizedPayload['phone'],
            'Mobile' => self::getPhoneByLabel($contact['contact']['additionalPhones'], 'Mobile') ?? $normalizedPayload['mobile'],
            'Country' => $contact['contact']['country'] ?? $normalizedPayload['country'],
            // Add 'Tag' if necessary and handle fallback
        ];
    }

    /**
     * Normalize payload keys to ensure consistent structure.
     *
     * @param array $payload
     * @return array
     */
    private static function normalizePayload(array $payload): array
    {
        return [
            'email' => $payload['email'] ?? "",
            'secondary_email' => $payload['secondary_email'] ?? "",
            'firstName' => $payload['firstName'] ?? "",
            'lastName' => $payload['lastName'] ?? "",
            'phone' => $payload['phone'] ?? "",
            'mobile' => $payload['mobile'] ?? "",
            'country' => $payload['country'] ?? "",
        ];
    }

    /**
     * Get phone by label from additional phones.
     *
     * @param array|null $additionalPhones
     * @param string $label
     * @return string|null
     */
    private static function getPhoneByLabel(?array $additionalPhones, string $label): ?string
    {
        if (is_array($additionalPhones)) {
            return current(array_filter($additionalPhones, fn($phone) => $phone['phoneLabel'] === $label))['phone'] ?? "";
        }

        return "";
    }
}
