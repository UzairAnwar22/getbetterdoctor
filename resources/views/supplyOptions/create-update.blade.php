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
    <form action="{{ isset($supplyOption) ? route('supplyOptions.update', $supplyOption->id) : route('supplyOptions.store') }}" method="post">
      @csrf
        <!-- update -->
        @if(isset($supplyOption))
          <div id="supply_options-{{ $supplyOption->id }}">
            <div class="mb-3">
              <label for="medication" class="form-label">Medication<sup class="text-danger">*</sup></label>
              <select name="medication" id="medication" class="form-field" required>
                <option value=""> -- Select medication -- </option>
                @foreach($medications as $medication)
                  <option value="{{ $medication->id }}" {{ old('medication', $supplyOption->usageFrequency->dose->medication_id ?? NULL) == $medication->id ? 'selected' : '' }}>{{ $medication->name }}</option>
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
                  <option value="{{ $dose->id }}" {{ old('dose', $supplyOption->usageFrequency->dose_id ?? NULL) == $dose->id ? 'selected' : '' }}>{{ $dose->dose_title }}</option>
                @endforeach
              </select>
              @error('dose')
                <div id="dose-error" class="text-red-500 mt-1">{{ $message }}</div>
              @enderror
            </div>
            <div class="mb-3">
              <label for="usage_frequency" class="form-label">Usage Frequency<sup class="text-danger">*</sup></label>
              <select name="usage_frequency" id="usage_frequency" class="form-field" required>
                <option value=""> -- Select usage frequency -- </option>
                @foreach($usageFrequencies as $usageFrequency)
                  <option value="{{ $usageFrequency->id }}" {{ old('usage_frequency', $supplyOption->usage_frequency_id ?? NULL) == $usageFrequency->id ? 'selected' : '' }}>{{ $usageFrequency->frequency_times . ' - ' . $usageFrequency->frequency }}</option>
                @endforeach
              </select>
              @error('usage_frequency')
                <div id="usage_frequency-error" class="text-red-500 mt-1">{{ $message }}</div>
              @enderror
            </div>
            <div class="mb-3">
              <label for="title" class="form-label">No Of Months<sup class="text-danger">*</sup></label>
              <select name="no_of_months" id="no_of_months" class="form-field" required>
                <option value=""> -- Select no of months -- </option>
                @for($i = 1; $i <= 12; $i++)
                  <option value="{{ $i }}" {{ old('no_of_months', $supplyOption->no_of_months ?? NULL) == $i ? 'selected' : '' }}>{{ $i }}</option>
                @endfor
              </select>
              @error('no_of_months')
                <div id="no_of_months-error" class="text-red-500 mt-1">{{ $message }}</div>
              @enderror
            </div>
            <div class="mb-3">
              <label for="title" class="form-label">Shipping Frequency<sup class="text-danger">*</sup></label>
              <select name="shipping_frequency" id="shipping_frequency" class="form-field" required>
                <option value=""> -- Select shipping frequency -- </option>
                <option value="monthly" {{ old('shipping_frequency', $supplyOption->shipping_frequency ?? NULL) == 'monthly' ? 'selected' : '' }}>monthly</option>
                <option value="quarterly" {{ old('shipping_frequency', $supplyOption->shipping_frequency ?? NULL) == 'quarterly' ? 'selected' : '' }}>quarterly</option>
              </select>
              @error('shipping_frequency')
                <div id="shipping_frequency-error" class="text-red-500 mt-1">{{ $message }}</div>
              @enderror
            </div>
            <div class="mb-3">
              <label for="title" class="form-label">MDI ID<sup class="text-danger">*</sup></label>
              <input type="text" class="form-field" id="mdi_id" name="mdi_id" value="{{ $supplyOption->mdi_id }}" required>
              @error('mdi_id')
                <div id="mdi_id-error" class="text-red-500 mt-1">{{ $message }}</div>
              @enderror
            </div>
            <div class="mb-3">
              <input type="hidden" name="doctor_visit_waived" value="0">
              Is Doctor Visit Waived? <input type="checkbox" value="1" name="doctor_visit_waived" id="doctor_visit_waived" {{ $supplyOption->doctor_visit_waived == 1 ? 'checked': '' }}/>
              @error('doctor_visit_waived')
                <div id="doctor_visit_waived-error" class="text-red-500 mt-1">{{ $message }}</div>
              @enderror
            </div>
            <div class="mb-3">
              <label for="doctor_visit_charges" class="form-label">Doctor Visit Charges<sup class="text-danger">*</sup></label>
              <input type="text" class="form-field" id="doctor_visit_charges" name="doctor_visit_charges" value="{{ $supplyOption->doctor_visit_charges }}" required>
              @error('doctor_visit_charges')
                <div id="doctor_visit_charges-error" class="text-red-500 mt-1">{{ $message }}</div>
              @enderror
            </div>
            <div class="mb-3">
              <input type="hidden" name="is_popular" value="0">
              Is Popular? <input type="checkbox" value="1" name="is_popular" id="is_popular" {{ old('is_popular', $supplyOption->is_most_popular) == 1 ? 'checked': '' }}/>
              @error('is_popular')
                <div id="is_popular-error" class="text-red-500 mt-1">{{ $message }}</div>
              @enderror
              <br/>
              <input type="hidden" name="is_default" value="0">
              Is Default? <input type="checkbox" value="1" name="is_default" id="is_default" {{ old('is_default', $supplyOption->is_default) == 1 ? 'checked': '' }}/>
              @error('is_default')
                <div id="is_default-error" class="text-red-500 mt-1">{{ $message }}</div>
              @enderror
              <br/>
              <input type="hidden" name="is_active" value="0">
              Is Active? <input type="checkbox" value="1" name="is_active" id="is_active" {{ old('is_active', $supplyOption->status) == 1 ? 'checked': '' }}/>
              @error('is_active')
                <div id="is_active-error" class="text-red-500 mt-1">{{ $message }}</div>
              @enderror
            </div>
          </div>
        @endif

        <!-- Create Fresh form -->
        @if(!old('usage_frequency') && !isset($supplyOption))
          <div id="supply_options-0">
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
              <label for="usage_frequency" class="form-label">Usage Frequency<sup class="text-danger">*</sup></label>
              <select name="usage_frequency" id="usage_frequency" class="form-field" required>
                <option value=""> -- Select dose first -- </option>
              </select>
            </div>
            <div class="mb-3">
              <label for="title" class="form-label">No Of Months<sup class="text-danger">*</sup></label>
              <select name="no_of_months[]" id="no_of_months-0" class="form-field" required>
                <option value=""> -- Select no of months -- </option>
                @for($i = 1; $i <= 12; $i++)
                  <option value="{{ $i }}">{{ $i }}</option>
                @endfor
              </select>
            </div>
            <div class="mb-3">
              <label for="title" class="form-label">Shipping Frequency<sup class="text-danger">*</sup></label>
              <select name="shipping_frequency[]" id="shipping_frequency-0" class="form-field" required>
                <option value=""> -- Select shipping frequency -- </option>
                <option value="monthly" {{ old('shipping_frequency', $supplyOption->shipping_frequency ?? NULL) == 'monthly' ? 'selected' : '' }}>monthly</option>
                <option value="quarterly" {{ old('shipping_frequency', $supplyOption->shipping_frequency ?? NULL) == 'quarterly' ? 'selected' : '' }}>quarterly</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="title" class="form-label">MDI ID<sup class="text-danger">*</sup></label>
              <input type="text" class="form-field" id="mdi_id-0" name="mdi_id[]" value="" required>
            </div>
            <div class="mb-3">
            <input type="hidden" name="doctor_visit_waived[0]" value="0">
              Is Doctor Visit Waived? <input type="checkbox" value="1" name="doctor_visit_waived[0]" id="doctor_visit_waived-0"/>
            </div>
            <div class="mb-3">
              <label for="doctor_visit_charges" class="form-label">Doctor Visit Charges<sup class="text-danger">*</sup></label>
              <input type="text" class="form-field" id="doctor_visit_charges-0" name="doctor_visit_charges[]" value="0" required>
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
          <div id="addMoreSupplyOptionsDiv"></div>
          <button type="button" id="addMoreSupplyOptions" class="btn btn-primary">Add More Supply Option</button>
        @endif

        <!-- Create with old data -->
        @if(old('usage_frequency') && !isset($supplyOption))
          @php
            $noOfMonths = old('no_of_months');

            foreach ($noOfMonths as $index => $noOfMonth) {
              $transformedSupplyOptions[] = [
                'no_of_months' => $noOfMonth,
                'shipping_frequency' => old('shipping_frequency')[$index] ?? '',
                'doctor_visit_waived' => old('doctor_visit_waived')[$index] ?? '',
                'doctor_visit_charges' => old('doctor_visit_charges')[$index] ?? '',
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
          </div>
          <div class="mb-3">
          <label for="dose" class="form-label">Dose<sup class="text-danger">*</sup></label>
            <select name="dose" id="dose" class="form-field" required>
              <option value=""> -- Select medication first -- </option>
            </select>
          </div>
          <div class="mb-3">
            <label for="usage_frequency" class="form-label">Usage Frequency<sup class="text-danger">*</sup></label>
            <select name="usage_frequency" id="usage_frequency" class="form-field" required>
              <option value=""> -- Select dose first -- </option>
            </select>
          </div>
          
          @foreach ($transformedSupplyOptions as $index => $supplyOption)
            <div id="supply_options-{{ $index }}">
              <div class="mb-3">
                <label for="title" class="form-label">No Of Months<sup class="text-danger">*</sup></label>
                <select name="no_of_months[]" id="no_of_months-{{ $index }}" class="form-field" required>
                  <option value=""> -- Select no of months -- </option>
                  @for($i = 1; $i <= 12; $i++)
                    <option value="{{ $i }}" {{ $supplyOption['no_of_months'] == $i ? 'selected' : '' }}>{{ $i }}</option>
                  @endfor
                </select>
                @error("no_of_months.$index")
                  <div id="no_of_months-error" class="text-red-500 mt-1">{{ $message }}</div>
                @enderror
              </div>
              <div class="mb-3">
                <label for="title" class="form-label">Shipping Frequency<sup class="text-danger">*</sup></label>
                <select name="shipping_frequency[]" id="shipping_frequency-{{ $index }}" class="form-field" required>
                  <option value=""> -- Select shipping frequency -- </option>
                  <option value="monthly" {{ $supplyOption['shipping_frequency'] == 'monthly' ? 'selected' : '' }}>monthly</option>
                  <option value="quarterly" {{ $supplyOption['shipping_frequency'] == 'quarterly' ? 'selected' : '' }}>quarterly</option>
                </select>
                @error("shipping_frequency.$index")
                  <div id="shipping_frequency-error" class="text-red-500 mt-1">{{ $message }}</div>
                @enderror
              </div>
              <div class="mb-3">
                <label for="title" class="form-label">MDI ID<sup class="text-danger">*</sup></label>
                <input type="text" class="form-field" id="mdi_id-{{ $index }}" name="mdi_id[]" value="{{ $supplyOption['mdi_id'] }}" required>
                @error("mdi_id.$index")
                  <div id="mdi_id-error" class="text-red-500 mt-1">{{ $message }}</div>
                @enderror
              </div>
              <div class="mb-3">
              <input type="hidden" name="doctor_visit_waived[{{ $index }}]" value="0">
                Is Doctor Visit Waived? <input type="checkbox" value="1" name="doctor_visit_waived[{{ $index }}]" id="doctor_visit_waived-{{ $index }}" {{ $supplyOption['doctor_visit_waived'] ? 'checked' : '' }}/>
                @error("doctor_visit_waived.$index")
                  <div id="doctor_visit_waived-error" class="text-red-500 mt-1">{{ $message }}</div>
                @enderror
              </div>
              <div class="mb-3">
                <label for="doctor_visit_charges" class="form-label">Doctor Visit Charges<sup class="text-danger">*</sup></label>
                <input type="text" class="form-field" id="doctor_visit_charges-{{ $index }}" name="doctor_visit_charges[]" value="{{ $supplyOption['doctor_visit_charges'] }}" required>
                @error("doctor_visit_charges.$index")
                  <div id="doctor_visit_charges-error" class="text-red-500 mt-1">{{ $message }}</div>
                @enderror
              </div>
              <div class="mb-3">
                <input type="hidden" name="is_popular[{{ $index }}]" value="0">
                Is Popular? <input type="checkbox" value="1" name="is_popular[{{ $index }}]" id="is_popular-{{ $index }}" {{ $supplyOption['is_popular'] ? 'checked' : '' }}/>
                @error("is_popular.$index")
                  <div id="is_popular-error" class="text-red-500 mt-1">{{ $message }}</div>
                @enderror
                <br/>
                <input type="hidden" name="is_default[{{ $index }}]" value="0">
                Is Default? <input type="checkbox" value="1" name="is_default[{{ $index }}]" id="is_default-{{ $index }}" {{ $supplyOption['is_default'] ? 'checked' : '' }}/>
                @error("is_default.$index")
                  <div id="is_default-error" class="text-red-500 mt-1">{{ $message }}</div>
                @enderror
                <br/>
                <input type="hidden" name="is_active[{{ $index }}]" value="0">
                Is Active? <input type="checkbox" value="1" name="is_active[{{ $index }}]" id="is_active-{{ $index }}" {{ $supplyOption['is_active'] ? 'checked' : '' }}/>
                @error("is_active.$index")
                  <div id="is_active-error" class="text-red-500 mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="mb-3" style="flex justify-end items-center gap-x-2;">
              <button type="button" class="btn btn-danger" onclick="removeMoreSupplyOption({{ $index }})">Remove Usage Frequency</button>
            </div>
          @endforeach

          <div id="addMoreSupplyOptionsDiv"></div>
          <button type="button" id="addMoreSupplyOptions" class="btn btn-primary">Add More Supply Option</button>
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
    @if (!isset($supplyOption))
      let addMoreSupplyOptionsCount = 0;

      let noOfMonths = '<option value=""> -- Select no of months -- </option>';

      for (let i = 1; i <= 12; i++) {
        noOfMonths += `<option value="${i}">${i}</option>`;
      }

      document.getElementById('addMoreSupplyOptions').addEventListener('click', () => {
        addMoreSupplyOptionsCount++;
        
        const medicationDosesHtml = `
          <div id="supply_options-${addMoreSupplyOptionsCount}">
            <div class="mb-3">
              <label for="title" class="form-label">No Of Months<sup class="text-danger">*</sup></label>
              <select name="no_of_months[]" id="no_of_months-${addMoreSupplyOptionsCount}" class="form-field" required>
                ${noOfMonths}
              </select>
            </div>
            <div class="mb-3">
              <label for="title" class="form-label">Shipping Frequency<sup class="text-danger">*</sup></label>
              <select name="shipping_frequency[]" id="shipping_frequency-${addMoreSupplyOptionsCount}" class="form-field" required>
                <option value=""> -- Select shipping frequency -- </option>
                <option value="monthly">monthly</option>
                <option value="quarterly">quarterly</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="title" class="form-label">MDI ID<sup class="text-danger">*</sup></label>
              <input type="text" class="form-field" id="mdi_id-${addMoreSupplyOptionsCount}" name="mdi_id[]" value="" required>
            </div>
            <div class="mb-3">
              <input type="hidden" name="doctor_visit_waived[${addMoreSupplyOptionsCount}]" value="0">
              Is Doctor Visit Waived? <input type="checkbox" value="1" name="doctor_visit_waived[${addMoreSupplyOptionsCount}]" id="doctor_visit_waived-${addMoreSupplyOptionsCount}"/>
            </div>
            <div class="mb-3">
              <label for="doctor_visit_charges" class="form-label">Doctor Visit Charges<sup class="text-danger">*</sup></label>
              <input type="text" class="form-field" id="doctor_visit_charges-${addMoreSupplyOptionsCount}" name="doctor_visit_charges[]" value="0" required>
            </div>
            <div class="mb-3">
              <input type="hidden" name="is_popular[${addMoreSupplyOptionsCount}]" value="0">
              Is Popular? <input type="checkbox" value="1" name="is_popular[${addMoreSupplyOptionsCount}]" id="is_popular-${addMoreSupplyOptionsCount}"/>
              <br/>
              <input type="hidden" name="is_default[${addMoreSupplyOptionsCount}]" value="0">
              Is Default? <input type="checkbox" value="1" name="is_default[${addMoreSupplyOptionsCount}]" id="is_default-${addMoreSupplyOptionsCount}"/>
              <br/>
              <input type="hidden" name="is_active[${addMoreSupplyOptionsCount}]" value="0">
              Is Active? <input type="checkbox" value="1" name="is_active[${addMoreSupplyOptionsCount}]" id="is_active-${addMoreSupplyOptionsCount}"/>
            </div>
            <div class="mb-3" style="flex justify-end items-center gap-x-2;">
              <button type="button" class="btn btn-danger" onclick="removeMoreSupplyOption('${addMoreSupplyOptionsCount}')">Remove Usage Frequency</button>
            </div>
          </div>
        `;

        document.getElementById('addMoreSupplyOptionsDiv').insertAdjacentHTML('beforeend', medicationDosesHtml);
      });

      const removeMoreSupplyOption = (doseId) => {
        const doseElement = document.getElementById(`supply_options-${doseId}`).remove();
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
              
              $('#usage_frequency').html('<option value="">-- Select dose first --</option>');
            }
          }
        },
        error: function(error) {
          console.error('Error fetching data:', error);
        }
      });
    });

    document.getElementById('dose').addEventListener('change', function() {
      const getUsageFrequenciesURL = `{{ route('usageFrequencies.getDropDownValues', ':id') }}`.replace(':id', this.value);

      $.ajax({
        url: getUsageFrequenciesURL,
        method: 'GET',
        success: function(response) {
          if (response.status) {
            if (response.results.json?.dropdown) {
              $('#usage_frequency').html(response.results.json.dropdown);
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