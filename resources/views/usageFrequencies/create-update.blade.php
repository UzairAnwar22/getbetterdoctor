@extends('layouts.master')

@section('title', $pageAttributes['title'])

@section('content')
  @if (session()->has('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  @if (session()->has('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="flex justify-between items-center mb-3">
    <div>
      <h4 class="text-2xl font-semibold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">{{ $pageAttributes['title'] }}</h4>
    </div>
  </div>

  <div class="w-75 mx-auto bg-white p-4 rounded-lg shadow my-5">
    <form action="{{ isset($useageFrequency) ? route('usageFrequencies.update', $useageFrequency->id) : route('usageFrequencies.store') }}" method="post">
      @csrf
        <!-- update -->
        @if(isset($useageFrequency))
          <div id="doses-usage-frequencies-{{ $useageFrequency->id }}">
            <div class="mb-3">
              <label for="medication" class="form-label">Medication<sup class="text-danger">*</sup></label>
              <select name="medication" id="medication" class="form-field" required>
                <option value=""> -- Select medication -- </option>
                @foreach($medications as $medication)
                  <option value="{{ $medication->id }}" {{ old('medication', $useageFrequency->dose->medication_id ?? NULL) == $medication->id ? 'selected' : '' }}>{{ $medication->name }}</option>
                @endforeach
              </select>
              @error('medication')
                <div id="medication-error" class="text-red-500 mt-1">{{ $message }}</div>
              @enderror
            </div>
            <div class="mb-3">
            <label for="dose" class="form-label">Dose<sup class="text-danger">*</sup></label>
              <select name="dose" id="dose" class="form-field" required>
                <option value=""> -- Select dose -- </option>
                @foreach($doses as $dose)
                  <option value="{{ $dose->id }}" {{ old('dose', $useageFrequency->dose_id ?? NULL) == $dose->id ? 'selected' : '' }}>{{ $dose->dose_title }}</option>
                @endforeach
              </select>
              @error('dose')
                <div id="dose-error" class="text-red-500 mt-1">{{ $message }}</div>
              @enderror
            </div>
            <div class="mb-3">
              <label for="frequency" class="form-label">Frequency<sup class="text-danger">*</sup></label>
              <select name="frequency" id="frequency" class="form-field" required>
                <option value=""> -- Select frequency -- </option>
                <option value="month" {{ old('frequency', $useageFrequency->frequency ?? NULL) == 'month' ? 'selected' : '' }}>Month</option>
              </select>
              @error('frequency')
                <div id="frequency-error" class="text-red-500 mt-1">{{ $message }}</div>
              @enderror
            </div>
            <div class="mb-3">
              <label for="frequency_times" class="form-label">Frequency Times<sup class="text-danger">*</sup></label>
              <input type="number" class="form-field" id="frequency_times-0" name="frequency_times" value="{{ $useageFrequency->frequency_times }}" required>
              @error('frequency_times')
                <div id="frequency_times-error" class="text-red-500 mt-1">{{ $message }}</div>
              @enderror
            </div>
            <div class="mb-3">
              <label for="type" class="form-label">Type<sup class="text-danger">*</sup></label>
              <select name="type" id="type" class="form-field" required>
                <option value=""> -- Select type -- </option>
                <option value="Medication" {{ old('type', $useageFrequency->type ?? NULL) == 'Medication' ? 'selected' : '' }}>Medication</option>
                <option value="Compounds" {{ old('type', $useageFrequency->type ?? NULL) == 'Compounds' ? 'selected' : '' }}>Compounds</option>
              </select>
              @error('type')
                <div id="type-error" class="text-red-500 mt-1">{{ $message }}</div>
              @enderror
            </div>
            <div class="mb-3">
              <label for="refill" class="form-label">Refill<sup class="text-danger">*</sup></label>
              <input type="number" class="form-field" id="refill-0" name="refill" value="{{ old('refill', $useageFrequency->refill) }}" required>
              @error('refill')
                <div id="refill-error" class="text-red-500 mt-1">{{ $message }}</div>
              @enderror
            </div>
            <div class="mb-3">
              <label for="quantity" class="form-label">Quantity<sup class="text-danger">*</sup></label>
              <input type="number" class="form-field" id="quantity-0" name="quantity" value="{{ old('quantity', $useageFrequency->quantity) }}" required>
              @error('quantity')
                <div id="quantity-error" class="text-red-500 mt-1">{{ $message }}</div>
              @enderror
            </div>
            <div class="mb-3">
              <label for="direction" class="form-label">Direction<sup class="text-danger">*</sup></label>
              <input type="text" class="form-field" id="direction-0" name="direction" value="{{ old('direction', $useageFrequency->direction) }}" required>
              @error('direction')
                <div id="direction-error" class="text-red-500 mt-1">{{ $message }}</div>
              @enderror
            </div>
            <div class="mb-3">
              <input type="hidden" name="is_popular" value="0">
              Is Popular? <input type="checkbox" value="1" name="is_popular" id="is_popular" {{ old('is_popular', $useageFrequency->is_most_popular) == 1 ? 'checked': '' }}/>
              @error('is_popular')
                <div id="is_popular-error" class="text-red-500 mt-1">{{ $message }}</div>
              @enderror
              <br/>
              <input type="hidden" name="is_default" value="0">
              Is Default? <input type="checkbox" value="1" name="is_default" id="is_default" {{ old('is_default', $useageFrequency->is_default) == 1 ? 'checked': '' }}/>
              @error('is_default')
                <div id="is_default-error" class="text-red-500 mt-1">{{ $message }}</div>
              @enderror
              <br/>
              <input type="hidden" name="is_active" value="0">
              Is Active? <input type="checkbox" value="1" name="is_active" id="is_active" {{ old('is_active', $useageFrequency->status) == 1 ? 'checked': '' }}/>
              @error('is_active')
                <div id="is_active-error" class="text-red-500 mt-1">{{ $message }}</div>
              @enderror
            </div>
          </div>
        @endif

        <!-- Create Fresh form -->
        @if(!old('dose') && !isset($useageFrequency))
          <div id="doses-usage-frequencies-0">
            <div class="mb-3">
              <label for="medication" class="form-label">Medication<sup class="text-danger">*</sup></label>
              <select name="medication" id="medication" class="form-field" required>
                <option value=""> -- Select medication -- </option>
                @foreach($medications as $medication)
                  <option value="{{ $medication->id }}">{{ $medication->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="mb-3">
            <label for="dose" class="form-label">Dose<sup class="text-danger">*</sup></label>
              <select name="dose" id="dose" class="form-field" required>
                <option value=""> -- Select medication first -- </option>
              </select>
            </div>
            <div class="mb-3">
              <label for="frequency" class="form-label">Frequency<sup class="text-danger">*</sup></label>
              <select name="frequency[]" id="frequency-0" class="form-field" required>
                <option value=""> -- Select frequency -- </option>
                <option value="month">Month</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="frequency_times" class="form-label">Frequency Times<sup class="text-danger">*</sup></label>
              <input type="number" class="form-field" id="frequency_times-0" name="frequency_times[]" value="" required>
            </div>
            <div class="mb-3">
              <label for="type" class="form-label">Type<sup class="text-danger">*</sup></label>
              <select name="type[]" id="type-0" class="form-field" required>
                <option value=""> -- Select type -- </option>
                <option value="Medication">Medication</option>
                <option value="Compounds">Compounds</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="refill" class="form-label">Refill<sup class="text-danger">*</sup></label>
              <input type="number" class="form-field" id="refill-0" name="refill[]" value="" required>
            </div>
            <div class="mb-3">
              <label for="quantity" class="form-label">Quantity<sup class="text-danger">*</sup></label>
              <input type="number" class="form-field" id="quantity-0" name="quantity[]" value="" required>
            </div>
            <div class="mb-3">
              <label for="direction" class="form-label">Direction<sup class="text-danger">*</sup></label>
              <input type="text" class="form-field" id="direction-0" name="direction[]" value="" required>
            </div>
            <div class="mb-3">
              <input type="hidden" name="is_popular[0]" value="0">
              Is Popular? <input type="checkbox" value="1" name="is_popular[0]" id="is_popular"/>
              <br/>
              <input type="hidden" name="is_default[0]" value="0">
              Is Default? <input type="checkbox" value="1" name="is_default[0]" id="is_default"/>
              <br/>
              <input type="hidden" name="is_active[0]" value="0">
              Is Active? <input type="checkbox" value="1" name="is_active[0]" id="is_active"/>
            </div>
          </div>
          <div id="addMoreDoseUsageFrequenciesDiv"></div>
          <button type="button" id="addMoreDoseUsageFrequencies" class="btn btn-primary">Add More Usage Frequency</button>
        @endif

        <!-- Create with old data -->
        @if(old('dose') && !isset($useageFrequency))
          @php
            $frequencies = old('frequency');

            foreach ($frequencies as $index => $frequency) {
              $transformedFrequencies[] = [
                'frequency' => $frequency,
                'frequency_times' => old('frequency_times')[$index] ?? '',
                'type' => old('type')[$index] ?? '',
                'compound_id' => old('compound_id')[$index] ?? '',
                'refill' => old('refill')[$index] ?? '',
                'quantity' => old('quantity')[$index] ?? '',
                'direction' => old('direction')[$index] ?? '',
                'is_popular' => old('is_popular')[$index] ?? '',
                'is_default' => old('is_default')[$index] ?? '',
                'is_active' => old('is_active')[$index] ?? ''
              ];
            }
          @endphp

          <div class="mb-3">
            <label for="medication" class="form-label">Medication<sup class="text-danger">*</sup></label>
            <select name="medication" id="medication" class="form-field" required>
              <option value=""> -- Select medication -- </option>
              @foreach($medications as $medication)
                <option value="{{ $medication->id }}">{{ $medication->name }}</option>
              @endforeach
            </select>
            @error("medication")
              <div id="medication-error" class="text-red-500 mt-1">{{ $message }}</div>
            @enderror
          </div>
          <div class="mb-3">
          <label for="dose" class="form-label">Dose<sup class="text-danger">*</sup></label>
            <select name="dose" id="dose" class="form-field" required>
              <option value=""> -- Select medication first -- </option>
            </select>
            @error("dose")
              <div id="dose-error" class="text-red-500 mt-1">{{ $message }}</div>
            @enderror
          </div>

          @foreach ($transformedFrequencies as $index => $frequency)
            <div id="doses-usage-frequencies-{{ $index }}">
              <div class="mb-3">
                <label for="frequency" class="form-label">Frequency<sup class="text-danger">*</sup></label>
                <select name="frequency[]" id="frequency-{{ $index }}" class="form-field" required>
                  <option value=""> -- Select frequency -- </option>
                  <option value="month" selected>Month</option>
                </select>
                @error("frequency.$index")
                  <div id="frequency-error" class="text-red-500 mt-1">{{ $message }}</div>
                @enderror
              </div>
              <div class="mb-3">
                <label for="frequency_times" class="form-label">Frequency Times<sup class="text-danger">*</sup></label>
                <input type="number" class="form-field" id="frequency_times-{{ $index }}" name="frequency_times[]" value="{{ $frequency['frequency_times'] }}" required>
                @error("frequency_times.$index")
                  <div id="frequency_times-error" class="text-red-500 mt-1">{{ $message }}</div>
                @enderror
              </div>
              <div class="mb-3">
                <label for="type" class="form-label">Type<sup class="text-danger">*</sup></label>
                <select name="type[]" id="type-{{ $index }}" class="form-field" required>
                  <option value=""> -- Select type -- </option>
                  <option value="Medication" {{ $frequency['type'] == 'Medication' ? 'selected' : '' }}>Medication</option>
                  <option value="Compounds" {{ $frequency['type'] == 'Compounds' ? 'selected' : '' }}>Compounds</option>
                </select>
                @error("type.$index")
                  <div id="type-error" class="text-red-500 mt-1">{{ $message }}</div>
                @enderror
              </div>
              <div class="mb-3">
                <label for="refill" class="form-label">Refill<sup class="text-danger">*</sup></label>
                <input type="number" class="form-field" id="refill-{{ $index }}" name="refill[]" value="{{ $frequency['refill'] }}" required>
                @error("refill.$index")
                  <div id="refill-error" class="text-red-500 mt-1">{{ $message }}</div>
                @enderror
              </div>
              <div class="mb-3">
                <label for="quantity" class="form-label">Quantity<sup class="text-danger">*</sup></label>
                <input type="number" class="form-field" id="quantity-{{ $index }}" name="quantity[]" value="{{ $frequency['quantity'] }}" required>
                @error("quantity.$index")
                  <div id="quantity-error" class="text-red-500 mt-1">{{ $message }}</div>
                @enderror
              </div>
              <div class="mb-3">
                <label for="direction" class="form-label">Direction<sup class="text-danger">*</sup></label>
                <input type="text" class="form-field" id="direction-{{ $index }}" name="direction[]" value="{{ $frequency['direction'] }}" required>
                @error("direction.$index")
                  <div id="direction-error" class="text-red-500 mt-1">{{ $message }}</div>
                @enderror
              </div>
              <div class="mb-3">
                <input type="hidden" name="is_popular[{{ $index }}]" value="0">
                Is Popular? <input type="checkbox" value="1" name="is_popular[{{ $index }}]" id="is_popular-{{ $index }}" {{ $frequency['is_popular'] ? 'checked' : '' }}/>
                @error("is_popular.$index")
                  <div id="is_popular-error" class="text-red-500 mt-1">{{ $message }}</div>
                @enderror
                <br/>
                <input type="hidden" name="is_default[{{ $index }}]" value="0">
                Is Default? <input type="checkbox" value="1" name="is_default[{{ $index }}]" id="is_default-{{ $index }}" {{ $frequency['is_default'] ? 'checked' : '' }}/>
                @error("is_default.$index")
                  <div id="is_default-error" class="text-red-500 mt-1">{{ $message }}</div>
                @enderror
                <br/>
                <input type="hidden" name="is_active[{{ $index }}]" value="0">
                Is Active? <input type="checkbox" value="1" name="is_active[{{ $index }}]" id="is_active-{{ $index }}" {{ $frequency['is_active'] ? 'checked' : '' }}/>
                @error("is_active.$index")
                  <div id="is_active-error" class="text-red-500 mt-1">{{ $message }}</div>
                @enderror
              </div>
              <div class="mb-3" style="flex justify-end items-center gap-x-2;">
                <button type="button" class="btn btn-danger" onclick="removeMoreDoseUsageFrequency({{ $index }})">Remove Usage Frequency</button>
              </div>
            </div>
          @endforeach
          <div id="addMoreDoseUsageFrequenciesDiv"></div>
          <button type="button" id="addMoreDoseUsageFrequencies" class="btn btn-primary">Add More Usage Frequency</button>
        @endif
        
        <div class="flex justify-end items-center gap-x-2">
          <button type="submit" class="btn btn-primary"><i class="ri-save-line"></i> Save</button>
        </div>
      </div>
    </form>
  </div>
@endsection

@section('script')
  <script>
    @if (!isset($useageFrequency))
      let addMoreDoseUsageFrequenciesCount = 0;

      document.getElementById('addMoreDoseUsageFrequencies').addEventListener('click', () => {
        addMoreDoseUsageFrequenciesCount++;
        
        const UsageFrequencyHtml = `
          <div id="doses-usage-frequencies-${addMoreDoseUsageFrequenciesCount}">
            <div class="mb-3">
              <label for="frequency" class="form-label">Frequency<sup class="text-danger">*</sup></label>
              <select name="frequency[]" id="frequency-${addMoreDoseUsageFrequenciesCount}" class="form-field" required>
                <option value=""> -- Select frequency -- </option>
                <option value="month">Month</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="frequency_times" class="form-label">Frequency Times<sup class="text-danger">*</sup></label>
              <input type="number" class="form-field" id="frequency_times-${addMoreDoseUsageFrequenciesCount}" name="frequency_times[]" value="" required>
            </div>
            <div class="mb-3">
              <label for="type" class="form-label">Type<sup class="text-danger">*</sup></label>
              <select name="type[]" id="type-${addMoreDoseUsageFrequenciesCount}" class="form-field" required>
                <option value=""> -- Select type -- </option>
                <option value="Medication">Medication</option>
                <option value="Compounds">Compounds</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="refill" class="form-label">Refill<sup class="text-danger">*</sup></label>
              <input type="number" class="form-field" id="refill-${addMoreDoseUsageFrequenciesCount}" name="refill[]" value="" required>
            </div>
            <div class="mb-3">
              <label for="quantity" class="form-label">Quantity<sup class="text-danger">*</sup></label>
              <input type="number" class="form-field" id="quantity-${addMoreDoseUsageFrequenciesCount}" name="quantity[]" value="" required>
            </div>
            <div class="mb-3">
              <label for="direction" class="form-label">Direction<sup class="text-danger">*</sup></label>
              <input type="text" class="form-field" id="direction-${addMoreDoseUsageFrequenciesCount}" name="direction[]" value="" required>
            </div>
            <div class="mb-3">
              <input type="hidden" name="is_popular[${addMoreDoseUsageFrequenciesCount}]" value="0">
              Is Popular? <input type="checkbox" value="1" name="is_popular[${addMoreDoseUsageFrequenciesCount}]" id="is_popular"/>
              <br/>
              <input type="hidden" name="is_default[${addMoreDoseUsageFrequenciesCount}]" value="0">
              Is Default? <input type="checkbox" value="1" name="is_default[${addMoreDoseUsageFrequenciesCount}]" id="is_default"/>
              <br/>
              <input type="hidden" name="is_active[${addMoreDoseUsageFrequenciesCount}]" value="0">
              Is Active? <input type="checkbox" value="1" name="is_active[${addMoreDoseUsageFrequenciesCount}]" id="is_active"/>
            </div>
            <div class="mb-3" style="flex justify-end items-center gap-x-2;">
              <button type="button" class="btn btn-danger" onclick="removeMoreDoseUsageFrequency('${addMoreDoseUsageFrequenciesCount}')">Remove Usage Frequency</button>
            </div>
          </div>
        `;

        document.getElementById('addMoreDoseUsageFrequenciesDiv').insertAdjacentHTML('beforeend', UsageFrequencyHtml);
      });

      const removeMoreDoseUsageFrequency = (doseId) => {
        const doseElement = document.getElementById(`doses-usage-frequencies-${doseId}`).remove();
      }
    @endif

    $.ajaxSetup({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
    });

    document.getElementById('medication').addEventListener('change', function() {
      const getDosesURL = `{{ route('doses.getDropDownValues', ':id') }}`.replace(':id', this.value);

      $.ajax({
        url: getDosesURL,
        method: 'GET',
        success: function(response) {
          if (response.status) {
            if (response.results.json?.dropdown) {
              $('#dose').html(response.results.json.dropdown);
            }
          }
        },
        error: function(error) {
          console.error('Error fetching data:', error);
        }
      });
    });
  </script>
@endSection