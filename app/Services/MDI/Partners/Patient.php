<?php

namespace App\Services\MDI\Partners;

use Carbon\Carbon;
use App\Services\MDI\MDI;
use GuzzleHttp\Exception\RequestException;

class Patient extends MDI
{
    /**
     * Create a new patient.
     *
     * @param array $data Data for creating the patient.
     * @return array|false Returns response data as array or false on failure.
     */
    public function create(array $data = [])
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

            // API endpoint for creating a patient
            $endpoint = '/v1/partner/patients';

            // Prepare JSON payload for creating a patient
            $payload = [
                'json' => [
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'gender' => (int) $data['gender'],
                    'date_of_birth' => Carbon::parse($data['date_of_birth'])->format('Y-m-d'),
                    'phone_number' => $data['phone_number'],
                    'phone_type' => (int) $data['phone_type'],
                    'email' => $data['email'],
                    'address' => [
                        'address' => $data['address']['address'],
                        'address2' => $data['address']['address2'],
                        'zip_code' => $data['address']['zip_code'],
                        'city_name' => $data['address']['city'],
                        'state_name' => $data['address']['state'],
                        'country' => $data['address']['country'],
                    ],
                    'weight' => $data['weight'],
                    'height' => $data['height'],
                ],
                'headers' => [
                    'Authorization' => 'Bearer ' . $accessToken,
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ],
            ];

            // Make POST request to create the patient
            $response = $this->httpClient->post($endpoint, $payload);

            // Decode and return response data as array
            return [
                'success' => true,
                'data' => json_decode($response->getBody()->getContents(), true),
                'message' => 'Patient created successfully'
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
