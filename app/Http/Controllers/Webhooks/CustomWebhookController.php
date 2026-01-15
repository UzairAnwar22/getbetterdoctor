<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use App\Models\Webhook;
use App\Models\Cases;
use App\Models\Order;
use App\Services\PharmacyHub\PharmacyHub;
use Illuminate\Support\Facades\DB;
use App\Notifications\PackageDeliveredNotification;
use Exception;
use Illuminate\Support\Str;

class CustomWebhookController extends Controller
{
    public function handle(Request $request)
    { //die("IN");
        try {

            $requestData = $request->input();
            $data = [
                'event_type' => $requestData['action'],
            ];

            foreach($requestData as $key => $value){
                if(!in_array($key, [
                    'apiKey',
                    'action',
                ]))

                $data[$key] = is_array($value) ? json_encode($value) : $value;
            }

            $this->logWebhookData($data);

            $eventType = $data['event_type'] ?? 'unknown_event';


            // // Validate the incoming request
            // if ($this->isInvalidRequest($data)) {
            //     $this->logFileError('Invalid request payload', $eventType, $data);
            //     return response()->json(['message' => 'Invalid request'], 400);
            // }

            // Process the event generically
            $this->processGenericEvent($eventType, $data);

            return response()->json(['message' => 'Webhook processed successfully']);
        } catch (\Exception $e) {
            $this->logFileError('Internal Server Error: ' . $e->getMessage(), 'exception', $e);
            return response()->json(['message' => 'Internal Server Error'], 500);
        }
    }

    private function logWebhookData(array $data): void
    {
        //$this->logToDatabase('custom_webhook', 'Webhook received', $data['event_type'] ?? 'unknown', $data);
        $this->logToDatabase('pharmacy_hub', 'Webhook received', $data['event_type'] ?? 'unknown', $data);
        $this->logToFile('webhook_log.txt', 'Webhook received:', $data);

        $this->updateOrderStatus($data);
    }

    private function logToDatabase(string $provider, string $message, string $eventType, $eventData): void
    {
        Webhook::create([
            'provider' => $provider,
            'name' => $eventType,
            'metadata' => [
                'message' => $message,
                'data' => $eventData,
                'timestamp' => now(),
            ],
        ]);
    }

    private function isInvalidRequest($eventData): bool
    {
        // Implement your own validation logic
        return empty($eventData);
    }

    private function processGenericEvent($eventType, $eventData): void
    {
        // Define a generic file name based on the event type
        $fileName = $this->getLogFileName($eventType);
        $this->logToFile($fileName, "Event Type: $eventType", $eventData);
    }

    private function getLogFileName($eventType): string
    {
        // Normalize event type to create a valid filename
        return strtolower(str_replace('_', '-', $eventType)) . '.log';
    }

    private function logToFile(string $fileName, string $message, array $data = []): void
    {
        $filePath = storage_path('logs/webhooks/' . $fileName);

        if (!File::exists($filePath)) {
            File::makeDirectory(dirname($filePath), 0755, true, true);
            File::put($filePath, '');
        }

        $logData = "\n" . $message . ' at ' . date('M d, Y H:i:s') . "\n" . print_r($data, true);
        File::append($filePath, $logData);
    }

    private function logFileError(string $message, string $eventType, $eventData): void
    {
        $errorData = ['event_type' => $eventType, 'event_data' => $eventData];
        $this->logToFile('webhook_error_log.txt', $message, $errorData);
    }

    private function updateOrderStatus($eventData) {
        $order = $eventData['orders'][0] ?? null;

        if (!isset($order['externalOrderId']) || !isset($eventData['patient']['email']) || !isset($order['shipStatus'])) {
            return false;
        }
        
        $orderId = $order['externalOrderId'];
        
        $patientEmail = $eventData['patient']['email'];
    
        $orderStatus = Str::lower(Str::replace([' '], ['_'], $order['shipStatus']));

        $case = Cases::where('case_id', $orderId)
            ->first();

        if (!$case) {
            return false;
        }
    
        $order = Order::with('user')
            ->where('case_id', $orderId)
            ->first();

        if (!$order || !$order->user) {
            return false;
        }
    
        $user = $order->user;

        $updateOrder = $order->update([
            'order_status' => $orderStatus
        ]);

        if ($order && isset($order['shipStatus']) != 'Delivered') return false;
    
        if ($orderStatus === 'delivered') {
            $user->notify(new PackageDeliveredNotification($user, $order));
        }

        return true;
    }
}
