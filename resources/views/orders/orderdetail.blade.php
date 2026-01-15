@extends('layouts.master')
@section('title', $pageAttributes['title'])
@section('css')

@endsection
@section('content')  




    <div class="flex justify-between items-center mb-3">
        <div>
            <h4 class="text-2xl font-semibold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">{{$pageAttributes['title']}}</h4>
        </div>
        <div class="flex justify-center items-center gap-x-2">
            <div>
                <div class="relative">
                    <div class="absolute inset-y-0 start-0 flex items-center ps-2 pointer-events-none">
                        <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                        </svg>
                    </div>
                    <input type="text" id="table-search" class="block w-full form-field" placeholder="Search" required style="padding-left:35px !important"/>
                </div>
            </div>
            {{-- <div class="flex justify-center items-center gap-x-2">
                <a href="{{ route('order.create') }}" class="btn btn-primary">
                    <i class="ri-add-line"></i>
                    Create Order
                </a>
            </div> --}}
        </div>
    </div>

    <!-- models  -->
   <!-- Change Address Modal -->
    
    
    <div class="relative w-full" id="card-view">
    <div class="container">
        <div class="row">
            
                <div class="col-md-4 p-4">
                    <!-- Card for each order -->
                    <div class="card p-3">
                        <div class="card-header d-flex">
                            <div class="justify-content-end">
                                <span>Order Id #{{ $order['order_no'] }}</span>
                            </div>
                        </div>
                        <div class="card-body mb-0">
                            <div class="px-2 mb-3">
                                <!-- Render the product image -->
                                <img src="{{ $product['image'] }}" class="card-img-top" alt="Product Image" width="40" height="30">
                            </div>
                            <!-- Product name -->
                            <h5 class="card-title mb-2"><strong>{{ $product['name'] ?? '' }}</strong></h5>

                            <!-- Rating stars, if available -->
                            <!-- <div class="rating">
                                <span><i class="ri-star-fill"></i></span>
                                <span><i class="ri-star-fill"></i></span>
                                <span><i class="ri-star-fill"></i></span>
                                <span><i class="ri-star-fill"></i></span>
                                <span><i class="ri-star-half-fill"></i></span>
                            </div> -->

                            <!-- Total amount and other details -->
                            <div class="d-flex justify-content-between">
                                <span>Amount:<strong> {{ $order['total_amount'] }}</strong> </span>
                            </div>

                            <!-- payment status -->
                            <div class="d-flex justify-content-between">
                                <span>Payment Status: {!! $order['payment_status'] !!}</span>
                            </div>

                            <div class="d-flex justify-content-between">
                                <span>Order Status: {!! $order['order_status'] !!}</span>
                            </div>

                            <!-- tracking no  -->
                            <div class="d-flex justify-content-between">
                                <span>Tracking No: {{$order['tracking_number'] }}</span>
                            </div>


                            <!-- shipping address -->
                            <div class="d-flex justify-content-between">
                                <span>
                                    <strong>Address:</strong> 
                                
                                    {{ $order['address'] }},
                                    {{ $order['city'] }},
                                    {{ $order['state'] }},
                                    {{ $order['country'] }},
                                    {{ $order['zip_code'] }}
                                
                                </span>
                            </div>
                            

                        </div>
                    </div>
                </div>
        </div>
    </div>
    </div>


@endsection
@section('script')
   
@endsection
