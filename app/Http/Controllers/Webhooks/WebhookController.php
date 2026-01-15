<?php

namespace App\Http\Controllers\Webhooks;

use Carbon\Carbon;
use App\Models\Webhook;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class WebhookController extends Controller
{
    public function index($provider, $menu)
    {
        // Define the path to the log file
        $filePath = storage_path('logs/mdi/webhook_log.txt');

        // Breadcrumbs for navigation
        $breadCrumbItems = [
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'Webhooks'],
        ];

        // Page attributes
        $pageAttributes = [
            'title' => 'Webhooks'
        ];

        $webhooks = Webhook::where('provider', $provider)
        ->where('name', $menu)
        ->orderByDesc('created_at')
        ->get();
        $logs = [];

        foreach ($webhooks as $webhook) {
            // Extract the date part from the created_at column
            $date = Carbon::parse($webhook->created_at)->format('Y-m-d');

            // Convert the 'data' field to an array (assuming it's stored as JSON or similar)
            $webhookData = $webhook->metadata['data'];

            // Initialize the array for the name if not already set
            if (!isset($logs[$webhook->name])) {
                $logs[$webhook->name] = [
                    'columns' => array_keys($webhookData), // Add the columns from the 'data' field
                    'data' => []
                ];
            }

            // Initialize the array for the date if not already set
            if (!isset($logs[$webhook->name]['data'][$date])) {
                $logs[$webhook->name]['data'][$date] = [];
            }

            // Group by name and date
            $logs[$webhook->name]['data'][$date][] = $webhookData;
        }

        // Return the view with the required data
        return view('webhooks.mdi.index', compact('breadCrumbItems', 'pageAttributes', 'webhooks', 'logs'));
    }
}
