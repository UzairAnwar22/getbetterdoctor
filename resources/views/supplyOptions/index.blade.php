@extends('layouts.master')

@section('title', $pageAttributes['title'])

@section('content')
  @if (session()->has('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  @if (session()->has('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div>
    <h4 class="text-2xl font-semibold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">{{ $pageAttributes['title'] }}</h4>
  </div>
  <br/>
  <div class="row">
    <div class="col-md-1">
      <a href="{{ route('supplyOptions.create') }}" class="btn btn-primary">Add</a>
    </div>
    <div class="col-md-1">
      <a href="{{ route('supplyOptions.export') }}" class="btn btn-primary">Export</a>
    </div>
    <div class="col-md-2">
      <div class="relative">
        <div class="absolute inset-y-0 start-0 flex items-center ps-2 pointer-events-none">
          <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true"
            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
          </svg>
        </div>
        <input type="text" id="table-search" class="block w-full form-field" placeholder="Search"
          style="padding-left:35px !important" />
      </div>
    </div>
    <div class="col-md-2">
      <select name="medication" id="medication" class="block w-full form-field">
        <option value=""> -- Select medication -- </option>
        @foreach($medications as $medication)
          <option value="{{ $medication->id }}" {{ old('medication', request()->input('medication') ?? NULL) == $medication->id ? 'selected' : '' }}>{{ $medication->name }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-md-2">
      <select name="dose" id="dose" class="block w-full form-field">
        <option value=""> -- Select dose -- </option>
        @foreach($doses as $dose)
          <option value="{{ $dose->id }}" {{ old('dose', request()->input('dose') ?? NULL) == $dose->id ? 'selected' : '' }}>{{ $dose->dose_title }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-md-2">
      <select name="usage_frequency" id="usage_frequency" class="block w-full form-field">
        <option value=""> -- Select usage frequency -- </option>
        @foreach($usageFrequencies as $usageFrequency)
          <option value="{{ $usageFrequency->id }}" {{ old('usage_frequency', request()->input('usage_frequency') ?? NULL) == $usageFrequency->id ? 'selected' : '' }}>{{ $usageFrequency->frequency_times . ' - ' . $usageFrequency->frequency }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-md-2">
      <select name="is_active" id="is_active" class="block w-full form-field">
        <option value=""> -- Select status -- </option>
        <option value="1" {{ old('status', request()->input('status') ?? NULL) == '1' ? 'selected' : '' }}>Active</option>
        <option value="0" {{ old('status', request()->input('status') ?? NULL) == '0' ? 'selected' : '' }}>InActive</option>
      </select>
    </div>
  </div>
  <div class="row">
    <div class="col-md-10"></div>
    <div class="col-md-2">
      <button type="button" class="btn btn-primary" onclick="filterSupplyOptions()">Search</button>
    </div>
  </div>
  <br/>

  <div class="relative w-full" id="table"></div>

  <div class="w-full flex justify-between items-center my-2">
    <div class="flex gap-x-2 items-center w-1/2" id="filters"></div>

    <div class="flex gap-x-2 items-center w-1/2 justify-end" id="links"></div>
  </div>
@endsection

@section('script')
  <script>
    // Ensure CSRF token is sent with every AJAX request
    $.ajaxSetup({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
    });

    $(document).ready(function() {
      fetchData();
    });

    // Event delegation for page limit selector change event
    $(document).on('change', '#page-limit', function(event) {
      fetchData();
    });

    let typingTimer;
    
    $('#table-search').on('input', function() {
      clearTimeout(typingTimer);
      
      typingTimer = setTimeout(function() {
        fetchData();
      }, 150);
    });

    let nextPage = 1;

    // Event delegation for pagination links click event
    $(document).on('click', '.pagination-links li a', function(event) {
      event.preventDefault();

      nextPage = this.text;
      
      fetchData();
    });
    
    // Function to construct URL with updated page limit or clicked pagination link
    function constructUrl() {
      const currentUrl = '{{ route('supplyOptions.index') }}';
      const pageLimit = $('#page-limit').val() || 10;
      const search = $('#table-search').val();
      const medication = $('#medication').val();
      const dose = $('#dose').val();
      const usageFrequency = $('#usage_frequency').val();
      const status = $('#is_active').val();

      const url = new URL(currentUrl);
      url.searchParams.set('limit', pageLimit);
      url.searchParams.set('page', nextPage);
      url.searchParams.set('search', search);
      url.searchParams.set('medication', medication);
      url.searchParams.set('dose', dose);
      url.searchParams.set('usage_frequency', usageFrequency);
      url.searchParams.set('status', status);
      
      return url.toString();
    }
    
    // Function to fetch data using AJAX
    function fetchData() {
      $.ajax({
        url: constructUrl(),
        method: 'GET',
        success: function(response) {
          if (response.status) {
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

    const filterSupplyOptions = () => {
      fetchData();
    }
  </script>
@endsection