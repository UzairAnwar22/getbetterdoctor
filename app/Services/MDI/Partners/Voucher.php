<?php

namespace App\Services\MDI\Partners;

use App\Services\MDI\MDI;
use GuzzleHttp\Exception\RequestException;

class Voucher extends MDI {

    /**
     * Create a new voucher.
     *
     * @param array $data Data for creating the voucher.
     * @return array|false Returns response data as array or false on failure.
     */
    public function create(array $data = []) {
        // Request access token
        $accessToken = $this->requestAccessToken();

        // Check if access token was retrieved successfully
        if (!$accessToken) {
            return [
                'success' => false,
                'message' => 'Access token invalid',
            ];
        }

        $prescription = [];
        if(strtolower($data['prescription']['type']) == 'medication'){
            $prescription[] = ['partner_medication_id' => $data['prescription']['compound_id']];
        } elseif(strtolower($data['prescription']['type']) == 'compounds'){
            $prescription[] = ['partner_compound_id' => $data['prescription']['compound_id']];
        }

        try {
            $response = $this->httpClient->post('/v1/partner/vouchers', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $accessToken,
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'questionnaire_id' => $data['ques_id'],
                    // 'environment_id' => $data['env_id'] ?? env('MDI_ENVIRONMENT_ID'), // optional param
                    'patient_id' => $data['patient_id'],
                    'hold_status' => $data['hold_status'] ?? false,
                    'case_prescriptions' => $prescription
                ]
            ]);

            return [
                'success' => true,
                'data' => json_decode($response->getBody()->getContents(), true),
                'message' => 'Voucher created successfully'
            ];

        } catch (RequestException $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
                'exception' => $e
            ];
        }
    }

    /**
     * Get a Voucher by its ID.
     *
     * @param string $voucher_id The case ID.
     * @return array Returns response data as array or false on failure.
     */
    public function get(string $voucher_id)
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

            // API endpoint for getting a voucher
            $endpoint = sprintf('/v1/partner/vouchers/%s', $voucher_id);

            // Prepare headers for the request
            $headers = [
                'Authorization' => 'Bearer ' . $accessToken,
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ];

            // Make GET request to retrieve the voucher
            $response = $this->httpClient->get($endpoint, ['headers' => $headers]);

            // Decode and return response data as array
            return [
                'success' => true,
                'data' => json_decode($response->getBody()->getContents(), true),
                'message' => 'Voucher retrieved successfully'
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
