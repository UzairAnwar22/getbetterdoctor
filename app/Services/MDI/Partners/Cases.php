<?php

namespace App\Services\MDI\Partners;

use App\Services\MDI\MDI;
use GuzzleHttp\Exception\RequestException;

class Cases extends MDI
{
    /**
     * Get a case by its ID.
     *
     * @param string $case_id The case ID.
     * @return array Returns response data as array or false on failure.
     */
    public function get(string $case_id)
    {
        try {
            // Request access token
            $accessToken = $this->requestAccessToken();

            if (!$accessToken) {
                return [
                    'success' => false,
                    'message' => 'Access token invalid',
                ];
            }

            // API endpoint for getting a case
            $endpoint = sprintf('/v1/partner/cases/%s', $case_id);

            // Prepare headers for the request
            $headers = [
                'Authorization' => 'Bearer ' . $accessToken,
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ];

            // Make GET request to retrieve the case
            $response = $this->httpClient->get($endpoint, ['headers' => $headers]);

            // Decode and return response data as array
            return [
                'success' => true,
                'data' => json_decode($response->getBody()->getContents(), true),
                'message' => 'Case retrieved successfully'
            ];

        } catch (RequestException $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
                'exception' => $e
            ];
        }
    }
}
