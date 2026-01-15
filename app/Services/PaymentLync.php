<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use GuzzleHttp\Exception\GuzzleException;

class PaymentLync
{
    protected Client $client;
    protected string $apiUrl;

    public function __construct()
    {
        $this->client = new Client(['verify' => false]);
        $this->apiUrl = rtrim(env('PAYMENT_LYNC_API_URL'), '/'); // Ensure no trailing slash
    }

    /**
     * Send a POST request to the PaymentLync API.
     *
     * @param string $endpoint API endpoint (relative to the base URL).
     * @param array $payload Data to send in the request body.
     * @param array $additionalHeaders Optional additional headers.
     * @return array The API response as an associative array.
     * @throws GuzzleException If the request fails.
     */
    private function sendRequest(string $endpoint, array $payload, array $additionalHeaders = []): array
    {
        $headers = array_merge(
            [
                'Authorization' => env('PAYMENT_LYNC_AUTH_TOKEN', 'DefaultAuthToken'),
                'Content-Type' => 'application/json',
            ],
            $additionalHeaders
        );

        try {
            $response = $this->client->post("{$this->apiUrl}/$endpoint", [
                'headers' => $headers,
                'json' => $payload,
            ]);

            return json_decode($response->getBody()->getContents(), true);
        } catch (GuzzleException $e) {
            // Log the error for debugging purposes
            Log::channel('paymentlync_log')->error('PaymentLync API Request Failed', [
                'endpoint' => $endpoint,
                'payload' => $payload,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Process a sale transaction.
     */
    public function sale(array $payload): array
    {
        return $this->sendRequest('Transaction/Sale', $payload);
    }

    /**
     * Authorize a transaction.
     */
    public function authorize(array $payload): array
    {
        return $this->sendRequest('Transaction/Authorize', $payload);
    }

    /**
     * Capture a previously authorized transaction.
     */
    public function capture(array $payload): array
    {
        return $this->sendRequest('Transaction/Capture', $payload);
    }

    /**
     * Refund a transaction.
     */
    public function refund(array $payload): array
    {
        return $this->sendRequest('Transaction/Refund', $payload);
    }

    /**
     * Cancel a transaction.
     */
    public function cancel(array $payload): array
    {
        return $this->sendRequest('Transaction/CancelPayment', $payload);
    }

    /**
     * Void a transaction.
     */
    public function void(array $payload): array
    {
        return $this->sendRequest('Transaction/Void', $payload);
    }

    /**
     * Save a profile and process a sale.
     */
    public function saveProfile(array $payload): array
    {
        return $this->sendRequest('Transaction/Sale', $payload);
    }

    /**
     * Process a sale using a saved profile.
     */
    public function saleProfile(array $payload): array
    {
        return $this->sendRequest('Transaction/SaleProfile', $payload);
    }

    /**
     * Retrieve transactions within a specified date range.
     */
    public function getTransactions(array $payload): array
    {
        return $this->sendRequest('Transaction/GetTransactions', $payload);
    }

    /**
     * Authorize a transaction using a saved profile.
     */
    public function authProfileSale(array $payload): array
    {
        return $this->sendRequest('Transaction/AuthProfile', $payload);
    }

    /**
     * Pre-authorize a transaction and get a token.
     */
    public function preAuthToken(array $payload): array
    {
        return $this->sendRequest('Transaction/PreAuthToken', $payload);
    }

    /**
     * Add a transaction.
     */
    public function addTransaction(array $payload): array
    {
        return $this->sendRequest('Transaction/AddTransaction', $payload);
    }

    /**
     * Update transaction.
     */
    public function updateTransaction(array $payload): array
    {
        return $this->sendRequest('Transaction/AddTransaction', $payload);
    }

    /**
     * Validate the payload to ensure required fields are present.
     *
     * @param array $payload The data to validate.
     * @param array $requiredKeys Keys that must be present in the payload.
     * @throws \InvalidArgumentException If any required keys are missing.
     */
    private function validatePayload(array $payload, array $requiredKeys): void
    {
        $missingKeys = array_diff($requiredKeys, array_keys($payload));
        if (!empty($missingKeys)) {
            throw new \InvalidArgumentException('Missing required payload keys: ' . implode(', ', $missingKeys));
        }
    }
}
