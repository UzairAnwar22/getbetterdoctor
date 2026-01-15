@extends('layouts.master')
@section('title', $pageAttributes['title'])

@section('css')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css" rel="stylesheet" type="text/css" />
@endsection

@section('content')

    @if (session()->has('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="flex justify-between items-center mb-3">
        <div>
            <h4 class="text-2xl font-semibold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
                {{ $pageAttributes['title'] }}</h4>
        </div>
        <div class="flex justify-center items-center gap-x-2">
            <div class="flex justify-center items-center gap-x-2">
                <a href="{{ route('web.treatments') }}" class="btn btn-primary">All Treatments</a>
            </div>
            <div>
                <div class="relative">
                    <div class="absolute inset-y-0 start-0 flex items-center ps-2 pointer-events-none">
                        <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                        </svg>
                    </div>
                    <input type="text" id="table-search" class="block w-full form-field" placeholder="Search" required
                        style="padding-left:35px !important" />
                </div>
            </div>
        </div>
    </div>

    <!-- Cancel Order Modal -->
    <div class="modal fade" id="cancelOrderModal" tabindex="-1" role="dialog" aria-labelledby="cancelOrderModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="cancelOrderModalLabel">Change Order Status</h5>
                    <button type="button" class="close fs-20" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p id="modalMessage">Are you sure you want to cancel this order?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="confirmToggleOrderCancelStatusBtn">Confirm</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Update Order Shipment Date Modal -->
    <div class="modal fade" id="updateOrderShipmentDateModal" tabindex="-1" role="dialog" aria-labelledby="updateOrderShipmentDateModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="updateOrderShipmentDateModalLabel">Update Shipment Date</h5>
                    <button type="button" class="close fs-20" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p id="modalMessage">Are you sure you want to update this order?</p>
                    <div class="form-group">
                        <label for="shipment_date">Select Desired Next Shipment Date</label>
                        <input type="text" class="form-control datepicker" id="shipment_date" name="shipment_date" placeholder="Select Desired Next Shipment Date">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="confirmUpdateOrderShipmentDateBtn">Confirm</button>
                </div>
            </div>
        </div>
    </div>

    <div class="relative w-full" id="table">
        <x-pagination.card :orders="$orders" tab="orders" />
    </div>

    <div class="w-full flex justify-between items-center my-2">
        <div class="flex gap-x-2 items-center w-1/2" id="filters">
            <x-pagination.filters :filters="$filters" :totalRecords="$totalRecords" />
        </div>
        <div class="flex gap-x-2 items-center w-1/2 justify-end" id="links">
            <x-pagination.links :links="$orders" />
        </div>
    </div>


@endsection
@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>

    <script>
        $(document).ready(function() {
            // Event delegation for page limit selector change event
            $(document).on('change', '#page-limit', function(event) {
                fetchData();
            });

            let click_column = '';
            $(document).on('click', '.order_by', function(e) {
                e.preventDefault();
                click_column = $(this).data('column');
                fetchData();

            })

            let typingTimer;
            $('#table-search').on('input', function() {
                clearTimeout(typingTimer);
                typingTimer = setTimeout(function() {
                    fetchData();
                }, 150);
            });

            // Event delegation for pagination links click event
            $(document).on('click', '.pagination-links li a', function(event) {
                event.preventDefault();
                fetchData();
            });

        });

        // Function to construct URL with updated page limit or clicked pagination link
        function constructUrl() {
            // Get the current URL and replace the page limit query parameter
            const currentUrl = '{{ route('order') }}';
            const pageLimit = $('#page-limit').val();
            const search = $('#table-search').val();
            // let orderBy = [];
            // $('.order_by').each(function(item){
            //     let column = $(this).data('column');
            //     let direction = $(this).data('direction');
            //     if(click_column==column){
            //         direction = direction == 'asc' ? 'desc' : 'asc';
            //     }
            //     orderBy.push(column+':'+direction)
            // })
            const url = new URL(currentUrl);
            url.searchParams.set('limit', pageLimit);
            url.searchParams.set('search', search);
            // url.searchParams.set('orderby', orderBy.join(','));
            return url.toString();
        }

        // Function to fetch data using AJAX
        function fetchData() {
            $.ajax({
                url: constructUrl(),
                method: 'GET',
                success: function(response) {
                    // Handle the response data, update the content on the page, etc.
                    if (response.status) {
                        // console.log(response.results.json);
                        if (response.results.json?.table) {
                            $('#table').html(response.results.json.table);
                        }
                        if (response.results.json?.filters) {
                            $('#filters').html(response.results.json.filters);
                        }
                        if (response.results.json?.links) {
                            $('#links').html(response.results.json.links);
                        }
                    }
                },
                error: function(error) {
                    console.error('Error fetching data:', error);
                }
            });
        }



        function handleCaptureOrder(obj) {
            // Prevent the default form submission behavior
            event.preventDefault();

            const url = '{{ route('checkout.payment.capture') }}';
            const form = $(obj);
            const btn = form.find('[type="submit"]');
            const btnText = btn.text();

            btn.prop('disabled', true);
            btn.text('Please wait...');

            let formData = {};
            form.serializeArray().forEach(function(item) {
                formData[item.name] = item.value
            });

            $.ajax({
                url: url,
                method: 'POST',
                data: JSON.stringify(formData),
                contentType: 'application/json',
                success: function(res) {
                    if (res.status) {
                        fetchData();
                        toast.show('success', res.message)
                    } else {
                        toast.show('error', res.message)
                    }
                },
                complete: function() {
                    btn.prop('disabled', false);
                    btn.text(btnText);
                },
                error: function(xhr, status, error){
                    console.error(xhr, status, error);
                    toast.show('error', xhr.responseJSON?.message || 'Something went wrong please try again or contact support');
                }
            })

            console.log('here');

        }

        // Ensure CSRF token is sent with every AJAX request
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Open Cancel Order Modal
        $(document).on('click', '#toggleOrderCancelStatusBtn', function() {
            const orderId = $(this).data('order-id');
            const newStatus = $(this).data('status');  // "cacnelled"

            // Store the order ID and new status in the modal's confirm button
            $('#confirmToggleOrderCancelStatusBtn').data('order-id', orderId);
            $('#confirmToggleOrderCancelStatusBtn').data('status', newStatus);

            // Show the modal
            $('#cancelOrderModal').modal('show');
        });

        // Confirm the order cancel status
        $('#confirmToggleOrderCancelStatusBtn').on('click', function() {
            const orderId = $(this).data('order-id');
            const newStatus = $(this).data('status');  // "cancelled"

            // Update button text and disable it during the request
            $(this).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...').prop('disabled', true);

            // Send AJAX request to update the order status
            $.ajax({
                url: "{{ route('order.toggle-cancel-status') }}",  // Update this URL to match your route
                method: 'POST',
                data: { order_id: orderId, status: newStatus },
                success: function(response) {
                    if (response.success) {
                        toast.show('success', 'Order cancelled successfully.');

                        $('#cancelOrderModal').modal('hide');
                        
                        location.reload();  // Reload the page to reflect changes
                    } else {
                        toast.error('Failed to cancel the order.');
                    }
                },
                error: function(error) {
                    console.error(error);
                    toast.error('Error updating cancel order.');
                },
                complete: function() {
                    $('#confirmToggleOrderStatusBtn').html('Confirm').prop('disabled', false);  // Reset button state
                }
            });
        });

        $('#shipment_date').datepicker({
            startDate: new Date(),
            autoclose: true
        });

        // Open Update Order Shipment Date Modal
        $(document).on('click', '#updateNextShipmentDate', function() {
            const orderId = $(this).data('order-id');
            const newStatus = $(this).data('status');  // "cacnelled"

            // Store the order ID in the modal's confirm button
            $('#confirmUpdateOrderShipmentDateBtn').data('order-id', orderId);

            // Show the modal
            $('#updateOrderShipmentDateModal').modal('show');
        });

        // Confirm the update order shipment date
        $('#confirmUpdateOrderShipmentDateBtn').on('click', function() {
            const orderId = $(this).data('order-id');
            const updatedShipmentDate = $('#shipment_date').val();

            // Update button text and disable it during the request
            $(this).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...').prop('disabled', true);

            // Send AJAX request to update the order status
            $.ajax({
                url: "{{ route('order.update.shipment-date') }}",  // Update this URL to match your route
                method: 'POST',
                data: { order_id: orderId, shipment_date: updatedShipmentDate },
                success: function(response) {
                    if (response.success) {
                        toast.show('success', 'Order shipment date updated successfully.');

                        $('#updateOrderShipmentDateModal').modal('hide');
                        
                        location.reload();  // Reload the page to reflect changes
                    } else {
                        toast.error('Failed to update the order shipment date.');
                    }
                },
                error: function(error) {
                    console.error(error);
                    toast.error('Error updating order shipment date.');
                },
                complete: function() {
                    $('#confirmUpdateOrderShipmentDateBtn').html('Confirm').prop('disabled', false);  // Reset button state
                }
            });
        });
    </script>
@endsection
