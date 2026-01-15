<?php
namespace App\Services\MDI\Partners;
use Carbon\Carbon;
use App\Services\MDI\MDI;
use GuzzleHttp\Exception\RequestException;

class Messages extends MDI {
  /**
   * Get messages.
   *
   * @param string $patientId to fetch the messages of the patient.
   * @param number $page to select the specific page of the chat.
   * @param number $totalRecords to select the total number of messages needs to be return.
   * @param string $channel to select the messages either of doctor of patient.
   * @return array Returns response data as array.
   */
  public function getMessages(array $params = []) {
    try {
      // Request access token
      $accessToken = $this->requestAccessToken();

      if (!$accessToken) {
        return [
          'success' => false,
          'message' => 'Access token invalid'
        ];
      }

      $patientId = $params['patientId'];
      $page = 1;
      $totalRecords = 10;
      $channel = 'patient';

      if (isset($params['page'])) $page = $params['page'];
      
      if (isset($params['totalRecords'])) $totalRecords = $params['totalRecords'];

      if (isset($params['channel'])) $channel = $params['channel'];

      // API endpoint for fetching messages
      $endpoint = '/v1/partner/patients/' . $patientId . '/messages?page=' . $page . '&per_page=' . $totalRecords .  '&channel=' . $channel . '';

      // Prepare JSON payload for fetching messages
      $payload = [
        'headers' => [
          'Authorization' => 'Bearer ' . $accessToken,
          'Accept' => 'application/json',
          'Content-Type' => 'application/json'
        ]
      ];

      // Make GET request to fetch the messages
      $response = $this->httpClient->get($endpoint, $payload);

      // Decode and return response data as array
      return [
        'success' => true,
        'data' => json_decode($response->getBody()->getContents(), true),
        'message' => 'Messages fetched successfully'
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
   * Send message.
   * 
   * @param string $patientId to fetch the messages of the patient.
   * @param string $channel to select the messages either of doctor of patient.
   * @param string $message the a text message to send the doctor.
   * @param string $messageId to send a message to a same chat group.
   * @return array Returns response data as array.
   */
  public function sendMessage(array $params = []) {
    try {
      // Request access token
      $accessToken = $this->requestAccessToken();

      if (!$accessToken) {
        return [
          'success' => false,
          'message' => 'Access token invalid'
        ];
      }

      $patientId = $params['patientId'];
      $channel = 'patient';
      $message = $params['message'];
      $messageId = '';

      if (isset($params['messageId'])) $messageId = $params['messageId'];

      // API endpoint to create a message
      $endpoint = '/v1/partner/patients/' . $patientId . '/messages';

      // Prepare JSON payload to create a message
      $payload = [
        'json' => [
          'channel' => $channel,
          'text' => $message,
          'reference_message_id' => $messageId,
          'case_id' => '1cc5a8a5-1a99-4558-b745-b66166dc5dca'
        ],
        'headers' => [
          'Authorization' => 'Bearer ' . $accessToken,
          'Accept' => 'application/json',
          'Content-Type' => 'application/json'
        ]
      ];

      // Make POST request to create a message
      $response = $this->httpClient->post($endpoint, $payload);

      // Decode and return response data as array
      return [
        'success' => true,
        'data' => json_decode($response->getBody()->getContents(), true),
        'message' => 'Message sent successfully'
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
   * Get message.
   *
   * @param string $patientId to fetch the message of the patient.
   * @param string $messageId to select the message.
   * @return array Returns response data as array.
   */
  public function getMessage(array $params = []) {
    try {
      // Request access token
      $accessToken = $this->requestAccessToken();

      if (!$accessToken) {
        return [
          'success' => false,
          'message' => 'Access token invalid'
        ];
      }

      $patientId = $params['patientId'];
      $messageId = $params['messageId'];

      // API endpoint for fetching message
      $endpoint = '/v1/partner/patients/' . $patientId . '/messages/'. $messageId .'';

      // Prepare JSON payload for fetching message
      $payload = [
        'headers' => [
          'Authorization' => 'Bearer ' . $accessToken,
          'Accept' => 'application/json',
          'Content-Type' => 'application/json'
        ]
      ];

      // Make GET request to fetch the message
      $response = $this->httpClient->get($endpoint, $payload);

      // Decode and return response data as array
      return [
        'success' => true,
        'data' => json_decode($response->getBody()->getContents(), true),
        'message' => 'Message fetched successfully'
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