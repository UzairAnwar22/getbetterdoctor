@extends('layouts.master')
@section('title', $pageAttributes['title'])
@section('css')
@endsection
@section('content')

    @if (session()->has('error'))
        <div class="alert alert-danger bg-red-600 text-white p-4 rounded-lg shadow-lg mb-6">
            {{ session('error') }}
        </div>
    @endif

    @foreach($logs as $webHookName => $webHooks)
        <h2 class="text-md font-bold mt-8 mb-6 text-gray-800">{{ ucwords(str_replace('_', ' ', $webHookName)) }}</h2>
        @if (!empty($webHooks['data']))
            <div id="accordion-{{ $webHookName }}" class="accordion">
                @foreach($webHooks['data'] as $date => $webhookData)
                    <div class="accordion-item border border-gray-300 rounded-lg mb-2">
                        <h2 class="accordion-header" id="heading-{{ $date }}">
                            <button class="accordion-button flex items-center justify-between w-full p-2 text-gray-800 bg-gray-200 border-0 rounded-t-lg transition duration-300 ease-in-out focus:outline-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $webHookName . $date }}" aria-expanded="true" aria-controls="collapse-{{ $webHookName . $date }}">
                                <span class="flex-grow font-medium">Date: {{ $date }}</span>
                            </button>
                        </h2>
                        <div id="collapse-{{ $webHookName . $date }}" class="accordion-collapse collapse" aria-labelledby="heading-{{ $date }}" data-bs-parent="#accordion-{{ $webHookName }}">
                            <div class="accordion-body p-0 bg-white rounded-b-lg">
                                <div class="overflow-x-auto">
                                    <table class="min-w-full bg-white border border-gray-300 rounded-lg w-full">
                                        <thead class="bg-gray-100 border-b border-gray-300">
                                            <tr>
                                                @foreach($webHooks['columns'] as $column)
                                                    <th class="px-4 py-2 text-left text-gray-800 font-semibold">{{ ucwords(str_replace('_', ' ', $column)) }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($webhookData as $dataRow)
                                                <tr class="hover:bg-gray-50">
                                                    @foreach($webHooks['columns'] as $column)
                                                        @php
                                                        $value = $dataRow[$column] ?? 'N/A';

                                                        // Handle timestamps
                                                        if (strpos($column, 'timestamp') !== false && $value != 'N/A') {
                                                            $value = \Carbon\Carbon::parse($value)->format('Y-m-d H:i:s');
                                                        }

                                                        // Handle arrays
                                                        if (is_array($value)) {
                                                            $value = implode(', ', array_keys($value));
                                                        }
                                                    @endphp
                                                    <td class="px-4 py-2 border-t border-gray-300">{{ $value }}</td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="mt-4 text-gray-600 text-lg">No data available for this webhook name.</p>
        @endif
    @endforeach

@endsection
@section('script')
@endsection
