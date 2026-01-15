@extends('layouts.master')
@section('title', 'Email Service Handling')
@section('css')
@endsection
@section('content')

        <div class="container-fluid">
            <div class="flex justify-between items-center mb-3">
                <div>
                    <h4 class="text-2xl font-semibold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
                        Email Service Handling
                    </h4>
                </div>
            </div>
        </div>

    


    


                </div>

    <div class="container mt-5">
       
        <div id="queue-status" class="alert alert-info text-center">
            Checking queue status...
        </div>

    
        <div class="d-flex justify-content-center mt-4">
            <button id="start-queue" class="btn btn-success mx-2">Start Queue</button>
            <button id="stop-queue" class="btn btn-danger mx-2">Stop Queue</button>
            <button id="refresh-status" class="btn btn-primary mx-2">Refresh Status</button>
        </div>
    </div>

    
    

    


@endsection
@section('script')

<script>
    
        function updateQueueStatus() {
            fetch("{{ route('queue.status') }}")
                .then(response => response.json())
                .then(data => {
                    const statusDiv = document.getElementById('queue-status');
                    if (data.status === 'true') {
                        statusDiv.className = 'alert alert-success text-center';
                        statusDiv.textContent = 'Queue is running.';
                    } else {
                        statusDiv.className = 'alert alert-danger text-center';
                        statusDiv.textContent = 'Queue is not running.';
                    }
                })
                .catch(() => {
                    const statusDiv = document.getElementById('queue-status');
                    statusDiv.className = 'alert alert-warning text-center';
                    statusDiv.textContent = 'Error checking queue status.';
                });
        }

        
        function controlQueue(action) {
            fetch("{{ route('queue.control') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ action })
            })
                .then(response => response.json())
                .then(data => {
                    alert(data.message);
                    updateQueueStatus();
                })
                .catch(() => {
                    alert('Error performing action.');
                });
        }

        document.getElementById('start-queue').addEventListener('click', () => controlQueue('start'));
        document.getElementById('stop-queue').addEventListener('click', () => controlQueue('stop'));
        document.getElementById('refresh-status').addEventListener('click', updateQueueStatus);

        
        document.addEventListener('DOMContentLoaded', updateQueueStatus);
    </script>
   
@endsection
