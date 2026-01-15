<?php

namespace App\Services\PharmacyHub;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

class PharmacyHub {

    protected $httpClient;

    public function __construct() {
        // Initialize GuzzleHttp Client
        $this->httpClient = new Client([
            'base_uri' => env('PHARMACYHUB_BASE_URL'),
            'verify' => false
        ]);
    }


    public function authenticate(){

        try{
            $response = $this->httpClient->post('?n=API', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Basic ' . base64_encode(env('PHARMACYHUB_USERNAME').':'.env('PHARMACYHUB_PASSWORD'))
                ],
                'json' => [
                    'action' => 'authenticate'
                ]
            ]);

            $responseData = json_decode($response->getBody()->getContents(), true);

            return ($responseData['status'] ?? '') === 'ok';

        } catch (RequestException $e) {
            // Log and handle request exception
            return false;
        }

    }

    public function createOrder(array $order){

        try{


            $data = [
                'action' => 'order',
                'orderId' => $order['orderId'],
                'shipTo' => $order['shipTo'],
                'billTo' => $order['billTo'],
                'privacyConsent' => $order['privacyConsent'],
                'patient' => [
                    'id' => $order['patient']['id'],
                    'lastName' => $order['patient']['lastName'],
                    'firstName' => $order['patient']['firstName'],
                    'address' => $order['patient']['address'],
                    'address2' => $order['patient']['address2'],
                    'city' => $order['patient']['city'],
                    'region' => $order['patient']['region'],
                    'postalCode' => $order['patient']['postalCode'],
                    'countryCode' => $order['patient']['countryCode'],
                    'dob' => $order['patient']['dob'],
                    'gender' => $order['patient']['gender'],
                    'phone' => $order['patient']['phone'],
                    'patientIdType' => $order['patient']['patientIdType'],
                    'patientId' => $order['patient']['patientId'],
                    'patientIdJurisdiction' => $order['patient']['patientIdJurisdiction'],
                ],
                'customer' => [
                    'abbreviation' => $order['customer']['abbreviation'],
                    'name' => $order['customer']['name'],
                    'address' => $order['customer']['address'],
                    'address2' => $order['customer']['address2'],
                    'city' => $order['customer']['city'],
                    'region' => $order['customer']['region'],
                    'postalCode' => $order['customer']['postalCode'],
                    'countryCode' => $order['customer']['countryCode'],
                    'phone' => $order['customer']['phone'],
                ],
                'hasPrescription' => false,
                'products' => array_map(function($product){
                    return [
                        'sku' => $product['sku'],
                        'quantity' => $product['quantity'],
                        'description' => $product['description'],
                    ];
                },$order['products'])
            ];

            $response = $this->httpClient->post('?n=API', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Basic ' . base64_encode(env('PHARMACYHUB_USERNAME').':'.env('PHARMACYHUB_PASSWORD'))
                ],
                'json' => $data
            ]);
        
            //dd($response->getBody()->getContents());
            $responseData = json_decode($response->getBody()->getContents(), true);
            return $responseData;

        } catch (RequestException $e) {
            // Log and handle request exception
            return false;
        }

    }

    public function toggleHoldStatus(string $caseId, string $status) {
        try {
            $toggleHoldStatusAPI = $this->httpClient->patch("/partner/cases/{$caseId}/status", [
                'headers' => [
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Basic ' . base64_encode(env('PHARMACYHUB_USERNAME').':'.env('PHARMACYHUB_PASSWORD'))
                ],
                'json' => [
                    'hold_status' => $status
                ]
            ]);
    
            $toggleHoldStatusAPIRes = json_decode($toggleHoldStatusAPI->getBody()->getContents(), true);
    
            return $toggleHoldStatusAPIRes;
        } catch (RequestException $e) {
            // Log and handle request exception
            return false;
        }
    }

    public function toggleCancelStatus($order, $patient) {
        $toggleCancelStatusAPI = $this->httpClient->post('?n=API', [
            'headers' => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
                'Authorization' => 'Basic ' . base64_encode(env('PHARMACYHUB_USERNAME').':'.env('PHARMACYHUB_PASSWORD'))
            ],
            'json' => [
                'action' => 'void',
                'orderId' => $order['case_id'],
                'patient' => [
                    'id' => $patient['id'],
                    'lastName' => $patient['lastName'],
                    'dob' => $patient['dob']
                ],
                'rxs' => $order['rxs']
            ]
        ]);

        $toggleCancelStatusAPIRes = json_decode($toggleCancelStatusAPI->getBody()->getContents(), true);

        return $toggleCancelStatusAPIRes;
    }
}