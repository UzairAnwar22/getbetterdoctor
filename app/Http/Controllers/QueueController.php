<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;


class QueueController extends Controller
{

    public function index() {
        return view('email-service-handling.email-service');
    }



    
    public function checkQueueStatus()
    {
        $output = [];
        $returnVar = null;

        // Check for the queue:listen process
        exec("ps aux | grep 'queue:listen' | grep -v grep", $output, $returnVar);

        $isRunning = !empty($output);


        return response()->json([
            'status' => $isRunning ? 'true' : 'false',
            'message' => $isRunning ? 'Queue is running.' : 'Queue is not running.'
        ]);
    }



    public function controlQueue(Request $request)
    {
        $action = $request->input('action'); // 'start' or 'stop'

        if ($action === 'start') {
            // Start the queue:listen process
            $process = new Process(['php', base_path('artisan'), 'queue:listen']);
            $process->start();

            return response()->json(['message' => 'Queue process started successfully.']);
        } elseif ($action === 'stop') {
            // Stop the queue:listen process
            exec("pkill -f 'queue:listen'");

            return response()->json(['message' => 'Queue process stopped successfully.']);
        }

        return response()->json(['message' => 'Invalid action.'], 400);
    }
}
