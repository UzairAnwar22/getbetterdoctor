@extends('layouts.master')
@section('title', $pageAttributes['title'])
@section('css')
@endsection
@section('content')

    @if(session()->has('error'))
    <div class="alert alert-danger">{{session('error')}}</div>
    @endif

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
                <a href="{{ route('accounts.patient.create') }}" class="btn btn-primary">
                    <i class="ri-add-line"></i>
                    Create Patients
                </a>
            </div> --}}
        </div>
    </div>

    <div class="relative w-full" id="table">
        <x-pagination.table :tableColumns="$tableColumns" :tableData="$tableData" />
    </div>

    <div class="w-full flex justify-between items-center my-2">
        <div class="flex gap-x-2 items-center w-1/2" id="filters">
            <x-pagination.filters :filters="$filters" :totalRecords="$totalRecords" />
        </div>
        <div class="flex gap-x-2 items-center w-1/2 justify-end" id="links">
            <x-pagination.links :links="$users" />
        </div>
    </div>


@endsection
@section('script')
    <script>
        $(document).ready(function() {
            // Event delegation for page limit selector change event
            $(document).on('change', '#page-limit', function(event) {
                fetchData();
            });

            let click_column = '';
            $(document).on('click', '.order_by', function(e){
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
                const currentUrl = '{{ route("accounts.patient") }}';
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
        });

    </script>
@endsection
