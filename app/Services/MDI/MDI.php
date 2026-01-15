<?php

namespace App\Services\MDI;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Storage;
use GuzzleHttp\Exception\RequestException;

class MDI {

    protected $httpClient;

    public function __construct() {
        // Initialize GuzzleHttp Client
        $this->httpClient = new Client([
            'base_uri' => env('MDI_BASE_URL'),
            'verify' => false
        ]);
    }

    /**
     * Request access token from MDI API.
     *
     * @return string|false Returns access token string or false on failure.
     */
    public function requestAccessToken() {
        try {
            // // Attempt to get access token from file
            // $accessToken = $this->getAccessTokenResponse();

            // // If access token exists and is valid, return it
            // if ($accessToken && $this->isValidAccessToken($accessToken)) {
            //     return $accessToken['access_token'];
            // }

            // Request new access token from MDI API
            $response = $this->httpClient->post('/v1/partner/auth/token', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'grant_type' => 'client_credentials',
                    'client_id' => env('MDI_CLIENT_ID'),
                    'client_secret' => env('MDI_CLIENT_SECRET'),
                    'scope' => '*', // Adjust scope as needed
                ]
            ]);

            $responseData = json_decode($response->getBody()->getContents(), true);

            // // Save access token response to file
            // if (isset($responseData['access_token'])) {
            //     $this->saveAccessTokenResponse($responseData);
            // }

            return $responseData['access_token'] ?? false;

        } catch (RequestException $e) {
            // Log and handle request exception
            return false;
        }
    }

    /**
     * Get authenticated partner information from MDI API.
     *
     * @param string $accessToken Access token received from MDI API.
     * @return array|false Returns partner information as array or false on failure.
     */
    public function getAuthenticatedPartner($accessToken) {
        try {
            $response = $this->httpClient->get('/partner', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $accessToken,
                    'Accept' => 'application/json',
                ]
            ]);

            return json_decode($response->getBody()->getContents(), true);
        } catch (RequestException $e) {
            // Log and handle request exception
            return false;
        }
    }

    /**
     * Save access token response to a JSON file in storage.
     *
     * @param array $accessTokenResponse Access token response data to save.
     * @return void
     */
    protected function saveAccessTokenResponse($accessTokenResponse) {
        $filePath = storage_path('app/mdi_access_token_response.json');

        try {
            // Convert array to JSON format
            $jsonContent = json_encode($accessTokenResponse, JSON_PRETTY_PRINT);

            // Save JSON content to file
            file_put_contents($filePath, $jsonContent);
        } catch (\Exception $e) {
            // Handle file write error
            // error_log('Failed to save access token response: ' . $e->getMessage());
        }
    }

    /**
     * Retrieve access token response from storage file.
     *
     * @return array|false Returns access token response data as array or false if file doesn't exist.
     */
    protected function getAccessTokenResponse() {
        $filePath = storage_path('app/mdi_access_token_response.json');

        try {
            if (file_exists($filePath)) {
                // Read JSON content from file and decode into array
                $jsonContent = file_get_contents($filePath);
                return json_decode($jsonContent, true);
            }
            return false;
        } catch (\Exception $e) {
            // Handle file read error
            // error_log('Failed to read access token response: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Validate if the access token is still valid.
     *
     * @param string|array $accessToken Access token or access token response data to validate.
     * @return bool Returns true if the access token is valid, false otherwise.
     */
    protected function isValidAccessToken($accessToken) {
        // Check if $accessToken is an array (typically the access token response)
        if (is_array($accessToken) && isset($accessToken['expires_in'])) {
            // Extract expiration time from the access token response
            $expiresIn = $accessToken['expires_in'];

            // Calculate the expiry timestamp based on current time + expires_in seconds
            $expiryTimestamp = time() + $expiresIn;

            // Compare current timestamp with the calculated expiry timestamp
            return $expiryTimestamp > time();
        }

        // For other cases (e.g., if $accessToken is a simple string), assume it's valid
        return true;
    }
}
