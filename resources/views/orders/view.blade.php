@extends('layouts.master')
@section('title', $pageAttributes['title'])
@section('css')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css" rel="stylesheet" type="text/css" />
    
    <style>
        .rating {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 2px; /* space between stars */
            font-size: 18px; /* Adjust size of the stars */
            color: #ffc107; /* Set the color of the stars to a golden yellow */
        }

        /* Optional: Hover effect on stars */
        .rating span i {
            transition: color 0.3s ease-in-out;
        }

        /* Change color on hover */
        .rating span i:hover {
            color: #ff9800;
        }

        /* Half-filled star style */
        .rating span.half i {
            position: relative;
        }

        /* Half-filled star overlay */
        .rating span.half i::before {
            content: '\f005'; /* Unicode for star */
            position: absolute;
            left: 0;
            top: 0;
            width: 50%; /* Half the width */
            overflow: hidden;
            color: #ffc107; /* Same color as full stars */
        }
    </style>
@endsection

@section('content')
    <div class="flex justify-between items-center mb-3">
        <div>
            <h4 class="text-2xl font-semibold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">{{$pageAttributes['title']}}</h4>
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

    <div class="modal fade" id="changeAddressModal" tabindex="-1" role="dialog" aria-labelledby="changeAddressModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="changeAddressModalLabel">Change Address</h5>
                <button type="button" class="close fs-20" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="changeAddressForm" action="javascript:void(0)" method="POST">
                    <input type="hidden" id="order_id" name="order_id">
                    <div class="form-group">
                        <div class="mb-2">
                            <label for="address">Address<sup class="text-danger">*</sup></label>
                            <input type="text" class="form-field" id="address" name="address" placeholder="address" required>
                        </div>

                        <!-- address 2 -->
                        <div class="mb-2">
                            <label for="address2">Address 2</label>
                            <input type="text" class="form-field" id="address2" name="address2" placeholder="address 2">
                        </div>

                        <!-- city -->
                        <div class="mb-2">
                            <label for="city">City<sup class="text-danger">*</sup></label>
                            <input type="text" class="form-field" id="city" name="city" placeholder="city" required>
                        </div>
                        <!-- state -->
                        <div class="mb-2">
                            <label for="state">State<sup class="text-danger">*</sup></label>
                            <select class="form-select-field" id="state" name="state" required>
                                <option value="">Select State</option></select>
                        </div>

                        <div class="mb-2">
                            <label for="zipcode">Zip Code<sup class="text-danger">*</sup></label>
                            <input type="text" class="form-field" id="zipcode"
                             name="zipcode" placeholder="zip code" required>
                             <small class="text-muted d-block">
                                US zip code - 5 or 9 digit format
                            </small>
                        </div>

                        <!-- country -->
                        <div class="mb-2">
                            <label for="country">Country<sup class="text-danger">*</sup></label>
                            <input type="text" class="form-field" id="country" name="country" placeholder="Country" required>
                            <small class="text-muted d-block">
                                Please use a 2-letter country code (e.g., US, EG, GB). You can find the full list of
                                country codes
                                <a href="https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2#Officially_assigned_code_elements"
                                    target="_blank">here</a>.
                            </small>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="saveAddressBtn">Save changes</button>
            </div>
            </div>
        </div>
    </div>

    <!-- Hold Order Modal -->
    <div class="modal fade" id="holdOrderModal" tabindex="-1" role="dialog" aria-labelledby="holdOrderModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="holdOrderModalLabel">Change Order Status</h5>
                    <button type="button" class="close fs-20" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p id="modalMessage">Are you sure you want to hold this order?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="confirmToggleOrderStatusBtn">Confirm</button>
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
        <x-pagination.card :orders="$orders" tab="active-orders"/>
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
        const states = [
            { value: "AL", name: "Alabama" },
            { value: "AK", name: "Alaska" },
            { value: "AZ", name: "Arizona" },
            { value: "AR", name: "Arkansas" },
            { value: "CA", name: "California" },
            { value: "CO", name: "Colorado" },
            { value: "CT", name: "Connecticut" },
            { value: "DE", name: "Delaware" },
            { value: "DC", name: "District Of Columbia" },
            { value: "FL", name: "Florida" },
            { value: "GA", name: "Georgia" },
            { value: "HI", name: "Hawaii" },
            { value: "ID", name: "Idaho" },
            { value: "IL", name: "Illinois" },
            { value: "IN", name: "Indiana" },
            { value: "IA", name: "Iowa" },
            { value: "KS", name: "Kansas" },
            { value: "KY", name: "Kentucky" },
            { value: "LA", name: "Louisiana" },
            { value: "ME", name: "Maine" },
            { value: "MD", name: "Maryland" },
            { value: "MA", name: "Massachusetts" },
            { value: "MI", name: "Michigan" },
            { value: "MN", name: "Minnesota" },
            { value: "MS", name: "Mississippi" },
            { value: "MO", name: "Missouri" },
            { value: "MT", name: "Montana" },
            { value: "NE", name: "Nebraska" },
            { value: "NV", name: "Nevada" },
            { value: "NH", name: "New Hampshire" },
            { value: "NJ", name: "New Jersey" },
            { value: "NM", name: "New Mexico" },
            { value: "NY", name: "New York" },
            { value: "NC", name: "North Carolina" },
            { value: "ND", name: "North Dakota" },
            { value: "OH", name: "Ohio" },
            { value: "OK", name: "Oklahoma" },
            { value: "OR", name: "Oregon" },
            { value: "PA", name: "Pennsylvania" },
            { value: "RI", name: "Rhode Island" },
            { value: "SC", name: "South Carolina" },
            { value: "SD", name: "South Dakota" },
            { value: "TN", name: "Tennessee" },
            { value: "TX", name: "Texas" },
            { value: "UT", name: "Utah" },
            { value: "VT", name: "Vermont" },
            { value: "VA", name: "Virginia" },
            { value: "WA", name: "Washington" },
            { value: "WV", name: "West Virginia" },
            { value: "WI", name: "Wisconsin" },
            { value: "WY", name: "Wyoming" }
        ]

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

            // Function to construct URL with updated page limit or clicked pagination link
            function constructUrl() {
                // Get the current URL and replace the page limit query parameter
                const currentUrl = '{{ route('active.order') }}';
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

                            initComponents()
                        }
                    },
                    error: function(error) {
                        console.error('Error fetching data:', error);
                    }
                });
            }

            let options = '';
            states.forEach(state => {
                options += `<option value="${state.value}">${state.name}</option>`
            })
            $('#state').append(options)

            // Ensure CSRF token is sent with every AJAX request
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // jQuery Validation rules and messages for the address form
            $('#changeAddressForm').validate({
                rules: {
                    address: {
                        required: true
                    },
                    city: {
                        required: true
                    },
                    state: {
                        required: true
                    },
                    zipcode: {
                        required: true,
                        zipCodeFormat: true // Custom method for zip code format validation
                    },
                    country: {
                        required: true,
                        countryCodeFormat: true // Custom method for country code format validation
                    },
                },
                messages: {
                    address: {
                        required: 'address is required'
                    },
                    city: {
                        required: 'City is required'
                    },
                    state: {
                        required: 'State is required'
                    },
                    zipcode: {
                        required: 'Zip/Postal Code is required',
                        zipCodeFormat: 'Invalid zip/postal code format.'
                    },
                    country: {
                        required: 'Country is required',
                        countryCodeFormat: 'Invalid country code format. Use 2-letter codes like "US", "EG", "GB".'
                    },
                }
            });

            // Custom method for zip code format validation
            $.validator.addMethod("zipCodeFormat", function(value, element) {
                // Regex pattern to match US (12345 or 12345-6789) and CA (A1A 1A1) zip/postal codes
                const usOrCaZipRegex = /^\d{5}(-\d{4})?$|^[A-Za-z]\d[A-Za-z] \d[A-Za-z]\d$/;
                return this.optional(element) || usOrCaZipRegex.test(value.trim());
            }, "Please enter a valid zip/postal code format.");

            // Custom method for country code format validation
            $.validator.addMethod("countryCodeFormat", function(value, element) {
                // Regex pattern for 2-letter country code (ISO 3166-1 alpha-2)
                const countryCodeRegex = /^[A-Z]{2}$/;
                return this.optional(element) || countryCodeRegex.test(value.trim());
            }, "Please enter a valid 2-letter country code.");

            // zipcode validation
            $('#ZipCode').on('input', function() {
                validateZipCode(this.value)
            })

            function validateZipCode(zipCode) {
                // Regex pattern to match US (12345 or 12345-6789) and CA (A1A 1A1) zip/postal codes
                const usOrCaZipRegex = /^\d{5}(-\d{4})?$|^[A-Za-z]\d[A-Za-z] \d[A-Za-z]\d$/;

                // Remove leading and trailing whitespace from zipCode
                zipCode = zipCode.trim();

                // Test the zipCode against the regex pattern
                return usOrCaZipRegex.test(zipCode);
            }

            // Open Change Address Modal and set order ID
            $(document).on('click', '#changeAddressBtn', function() {
                // get data from this order

                const address = $(this).data('content');
                const orderId = $(this).data('order-id');
                // Set the order details in the form fields

                $('#address').val(address.address);
                $('#address2').val(address.address2);
                $('#city').val(address.city);
                $('#state').val(address.state);
                $('#country').val(address.country);
                $('#zipcode').val(address.zipcode);
                $('#order_id').val(orderId); // Set order ID in hidden input

                $('#changeAddressModal').modal('show'); // Open modal
            });

            // Submit new address via AJAX with validation
            $('#saveAddressBtn').on('click', function() {
                if ($('#changeAddressForm').valid()) { // Check if form is valid
                    $(this).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...').prop('disabled', true);

                    let formData = $('#changeAddressForm').serialize(); // Serialize form data

                    $.ajax({
                        url: "{{ route('order.update-address') }}",  // Update this URL to match your route
                        method: 'POST',
                        data: formData,
                        success: function(response) {
                            if (response.success) {
                                toast.show('success', 'Address updated successfully.');
                                $('#changeAddressModal').modal('hide');
                                location.reload();  // Optionally reload the page to reflect changes
                            } else {
                                toast.error('Failed to update address.');
                            }
                        },
                        error: function(error) {
                            console.error(error);
                            toast.error('Error occurred while updating address.');
                        },
                        complete: function() {
                            $('#saveAddressBtn').html('Save changes').prop('disabled', false); // Reset button state
                        }
                    });
                }
            });

            // Open Hold Order Modal
            $(document).on('click', '#toggleOrderStatusBtn', function() {
                let orderId = $(this).data('order-id');
                let newStatus = $(this).data('status');  // "hold" or "active"

                // Update modal message based on the action
                let actionMessage = newStatus === 'hold' ? 'Are you sure you want to hold this order?' : 'Are you sure you want to activate this order?';
                $('#modalMessage').text(actionMessage);

                // Store the order ID and new status in the modal's confirm button
                $('#confirmToggleOrderStatusBtn').data('order-id', orderId);
                $('#confirmToggleOrderStatusBtn').data('status', newStatus);

                // Show the modal
                $('#holdOrderModal').modal('show');
            });

            // Confirm the status change
            $('#confirmToggleOrderStatusBtn').on('click', function() {
                let orderId = $(this).data('order-id');
                let newStatus = $(this).data('status');  // "hold" or "active"

                // Update button text and disable it during the request
                $(this).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...').prop('disabled', true);

                // Send AJAX request to update the order status
                $.ajax({
                    url: "{{ route('order.toggle-status') }}",  // Update this URL to match your route
                    method: 'POST',
                    data: { order_id: orderId, status: newStatus },
                    success: function(response) {
                        if (response.success) {
                            toast.show('success', 'Order status updated successfully.');
                            $('#holdOrderModal').modal('hide');
                            location.reload();  // Reload the page to reflect changes
                        } else {
                            toast.error('Failed to update order status.');
                        }
                    },
                    error: function(error) {
                        console.error(error);
                        toast.error('Error updating order status.');
                    },
                    complete: function() {
                        $('#confirmToggleOrderStatusBtn').html('Confirm').prop('disabled', false);  // Reset button state
                    }
                });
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

            // Reset Save Button when modal is closed
            $('#changeAddressModal').on('hidden.bs.modal', function () {
                $('#saveAddressBtn').html('Save changes').prop('disabled', false);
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
        });
    </script>
@endsection