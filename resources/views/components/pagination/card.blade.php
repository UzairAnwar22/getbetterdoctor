@props(['orders', 'tab'])

<div class="container">
    <div class="row">

        @forelse ($orders as $order)
            <div class="col-md-4 p-4">
                <!-- Card for each order -->
                <div class="card p-3">
                    <div class="card-header d-flex">
                        <div class="justify-content-end">
                            <span>Order Id #{{ $order->order_no }}</span>
                        </div>
                    </div>
                    <div class="card-body mb-0">
                        <div class="px-2 mb-3">
                            <!-- Render the product image -->
                            <img src="{{ $order->supply_option[0]->usageFrequency->dose->medication->image }}" class="card-img-top" alt="Product Image" width="40" height="30" style="height: 200px !important;">
                        </div>
                        <!-- Product name -->
                        <ul class="list-group m-0 p-0">
                            <li class="list-group-item p-0 border-0">
                                <strong>Customer Name:</strong> {{ $order->user->name ?? '' }}
                            </li>
                            <li class="list-group-item p-0 border-0">
                                <strong>Customer Email:</strong> {{ $order->user->email ?? '' }}
                            </li>
                            <li class="list-group-item p-0 border-0">
                                <strong>Medication:</strong> {{ $order->supply_option[0]->usageFrequency->dose->medication->name ?? '' }}
                            </li>
                            <li class="list-group-item p-0 border-0">
                                <strong>Dose:</strong> {{ $order->supply_option[0]->usageFrequency->dose->dose_title ?? '' }}
                            </li>
                            <li class="list-group-item p-0 border-0">
                                <b>Monthly Quantity:</b> {{ $order->orderDetails[0]->frequency }}
                            </li>
                            <li class="list-group-item p-0 border-0">
                                <strong>Supply Option:</strong> {{ $order->supply_option[0]->shipping_frequency ?? '' }}
                            </li>
                            <li class="list-group-item p-0 border-0">
                                <strong>Amount:</strong> {{ number_format($order->total_amount, 2) }}
                            </li>
                            <li class="list-group-item p-0 border-0">
                                @php
                                    $payment_status = [
                                        '0' => [
                                            'label' => 'Declined',
                                            'class' => 'bg-soft-danger text-danger',
                                        ],
                                        '1' => [
                                            'label' => 'Paid',
                                            'class' => 'bg-soft-success text-success',
                                        ],
                                        '2' => [
                                            'label' => 'Pre Auth',
                                            'class' => 'bg-soft-info text-info',
                                        ],
                                    ];
                                @endphp
                                <strong>Payment Status:</strong> <span
                                    class="badge {{ $payment_status[$order->payment_status]['class'] ?? '' }}">{{ $payment_status[$order->payment_status]['label'] ?? '' }}</span>
                            </li>
                            <li class="list-group-item p-0 border-0">
                                @php
                                    $order_status = [
                                        'pending' => [
                                            'label' => 'Pending',
                                            'class' => 'bg-soft-danger text-danger',
                                        ],
                                        'inactive' => [
                                            'label' => 'Inactive',
                                            'class' => 'bg-soft-danger text-danger',
                                        ],
                                        'active' => [
                                            'label' => 'Active',
                                            'class' => 'bg-soft-success text-success',
                                        ],
                                        'hold' => [
                                            'label' => 'Hold',
                                            'class' => 'bg-soft-info text-info',
                                        ],
                                        'cancelled' => [
                                            'label' => 'Cancelled',
                                            'class' => 'bg-soft-danger text-danger',
                                        ]
                                    ];
                                @endphp
                                <strong>Order Status:</strong> <span
                                    class="badge {{ $order_status[strtolower($order->order_status)]['class'] ?? '' }}">{{ $order_status[strtolower($order->order_status)]['label'] ?? '' }}</span>
                            </li>
                            <li class="list-group-item p-0 border-0">
                                <strong>Tracking No:</strong> {{ $order->tracking_number }}
                            </li>
                            <li class="list-group-item p-0 border-0">
                                <strong>Address:</strong>
                                {{ $order->address }},
                                {{ $order->city }},
                                {{ $order->state }},
                                {{ $order->country }},
                                {{ $order->zipcode }}

                                @php
                                    $address = [
                                        'address' => $order->address,
                                        'address2' => $order->address2,
                                        'city' => $order->city,
                                        'state' => $order->state,
                                        'country' => $order->country,
                                        'zipcode' => $order->zipcode,
                                    ];
                                @endphp
                                @if ($tab == 'active-orders' && auth()->user()->role->key == 'patient')
                                    <a data-content='@json($address)' href="javascript:void(0)"
                                        class="btn btn-link p-2 py-0" data-order-id="{{ $order->id }}"
                                        id="changeAddressBtn"
                                        style="font-size: 13px; color: rgb(44, 142, 206); text-decoration: underline; padding: 0;">
                                        Change
                                    </a>
                                @endif

                            </li>
                            <li class="list-group-item p-0 border-0">
                                <b>Order Date:</b> {{ date('m-d-Y', strtotime($order->created_at)) }}
                            </li>
                            <li class="list-group-item p-0 border-0">
                                <b>Ship Frequency:</b> {{ $order->orderDetails[0]->shipping_frequency }}
                            </li>
                            <li class="list-group-item p-0 border-0">
                                <b>Next Scheduled Ship Date:</b> {{ $order->shipment_date ? date('m-d-Y', strtotime($order->shipment_date)) : 'N/A' }}
                            </li>
                            <li class="list-group-item p-0 border-0">
                                @if ($tab == 'active-orders' && auth()->user()->role->key == 'patient')
                                   
                                        @if (strtolower($order->order_status) == 'hold')
                                            <!-- <a href="javascript:void(0)" class="btn btn-primary btn-link"
                                                data-order-id="{{ $order->id }}" data-status="active"
                                                id="toggleOrderStatusBtn">Active</a> -->
                                        @else
                                            <!-- <a href="javascript:void(0)" class="btn btn-primary btn-link"
                                                data-order-id="{{ $order->id }}" data-status="hold"
                                                id="toggleOrderStatusBtn">Hold</a> -->
                                        @endif

                                        @if (strtolower($order->order_status) == 'hold' || strtolower($order->order_status) == 'active')
                                        <br/>
                                        <div class="d-flex justify-content-between mt-3">
                                            <a href="javascript:void(0)" class="btn btn-primary btn-link" data-order-id="{{ $order->id }}" id="updateNextShipmentDate">Update</a>
                                            <a href="javascript:void(0)" class="btn btn-danger btn-link cancelBtn" data-order-id="{{ $order->id }}" data-status="cancelled" id="toggleOrderCancelStatusBtn">Cancel</a>
                                        </div>
                                        @endif
                                @elseif($tab == 'orders' && auth()->user()->role->key == 'admin' && $order->transaction->is_captured === 0)
                                    <form action="javascript:void(0)" method="post" class="mt-3"
                                        id="captureOrder{{ $order->id }}" onsubmit="handleCaptureOrder(this)">
                                        @csrf
                                        <input type="hidden" name="order_id" value="{{ $order->id }}">
                                        <button type="submit" class="btn btn-primary block w-100">
                                            Authorize & Activate this order
                                        </button>
                                    </form>
                                    <br/>
                                    <a href="javascript:void(0)" class="btn btn-primary block w-100" data-order-id="{{ $order->id }}" id="updateNextShipmentDate">Update Shipment Date</a>
                                    <br/>
                                    <a href="javascript:void(0)" class="btn btn-danger block w-100 cancelBtn" data-order-id="{{ $order->id }}" data-status="cancelled" id="toggleOrderCancelStatusBtn">Cancel</a>
                                @else
                                    @if (strtolower($order->order_status) == 'active')
                                        <div class="d-flex align-items-center justify-content-center flex-warp gap-2">
                                            <form action="">
                                                <input type="hidden" name="order_id" value="{{ $order->id }}">
                                                <button type="submit" class="btn btn-primary mt-2 btn-sm p-2" style="font-size: 0.8rem">
                                                    Ship
                                                </button>
                                            </form>
                                            <!-- <form action="">
                                                <input type="hidden" name="order_id" value="{{ $order->id }}">
                                                <button type="submit" class="btn btn-info mt-2 btn-sm p-2" style="font-size: 0.8rem">
                                                    Hold this Order
                                                </button>
                                            </form> -->
                                            <form action="">
                                                <input type="hidden" name="order_id" value="{{ $order->id }}">
                                                <button type="submit" class="btn btn-success mt-2 btn-sm p-2" style="font-size: 0.8rem">
                                                    Complete
                                                </button>
                                            </form>
                                            <a href="javascript:void(0)" class="btn btn-primary  mt-2 btn-sm p-2" data-order-id="{{ $order->id }}" id="updateNextShipmentDate">Update</a>
                                            <a href="javascript:void(0)" class="btn btn-danger mt-2 btn-sm p-2 cancelBtn" data-order-id="{{ $order->id }}" data-status="cancelled" id="toggleOrderCancelStatusBtn">Cancel</a>
                                        </div>
                                    @endif

                                    @if (strtolower($order->order_status) !== 'cancelled' && auth()->user()->role->key != 'admin')
                                        <br/>
                                        <div class="d-flex justify-content-between mt-3">
                                            <a href="javascript:void(0)" class="btn btn-primary btn-link" data-order-id="{{ $order->id }}" id="updateNextShipmentDate">Update</a>
                                            <a href="javascript:void(0)" class="btn btn-danger btn-link cancelBtn" data-order-id="{{ $order->id }}" data-status="cancelled" id="toggleOrderCancelStatusBtn">Cancel</a>
                                        </div>
                                    @endif
                                @endif
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-md-12">
                <div class="alert alert-warning text-center" role="alert">
                    {{ __('No Records Found') }}
                </div>
            </div>
        @endforelse
    </div>
</div>
