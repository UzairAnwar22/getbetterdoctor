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
    <form action="{{ isset($dose) ? route('doses.update', $dose->id) : route('doses.store') }}" method="post">
      @csrf
        <!-- update -->
        @if(isset($dose))
          <div id="medication_doses-{{ $dose->id }}">
            <div class="mb-3">
              <label for="medication" class="form-label">Medication<sup class="text-danger">*</sup></label>
              <select name="medication" id="medication" class="form-field" required>
                <option value=""> -- Select medication -- </option>
                @foreach($medications as $medication)
                  <option value="{{ $medication->id }}" {{ old('medication', $dose->medication_id ?? NULL) == $medication->id ? 'selected' : '' }}>{{ $medication->name }}</option>
                @endforeach
              </select>
              @error('medication')
                <div id="medication-error" class="text-red-500 mt-1">{{ $message }}</div>
              @enderror
            </div>
            <div class="mb-3">
              <label for="title" class="form-label">Dose Title<sup class="text-danger">*</sup></label>
              <input type="text" class="form-field" id="title" name="title" value="{{ old('title', $dose->dose_title ?? '') }}" required>
              @error('title')
                <div id="title-error" class="text-red-500 mt-1">{{ $message }}</div>
              @enderror
            </div>
            <div class="mb-3">
              <label for="price" class="form-label">Dose Price<sup class="text-danger">*</sup></label>
              <input type="text" class="form-field" id="price" name="price" value="{{ old('title', $dose->price_per_dose ?? '') }}" required>
              @error('price')
                <div id="price-error" class="text-red-500 mt-1">{{ $message }}</div>
              @enderror
            </div>
            <div class="mb-3">
              <input type="hidden" name="is_popular" value="0">
              Is Popular? <input type="checkbox" value="1" name="is_popular" id="is_popular" {{ old('is_popular', $dose->is_most_popular ?? 0) == '1' ? 'checked' : '' }}/>
              @error('is_popular')
                <div id="is_popular-error" class="text-red-500 mt-1">{{ $message }}</div>
              @enderror
              <br/>
              <input type="hidden" name="is_default" value="0">
              Is Default? <input type="checkbox" value="1" name="is_default" id="is_default" {{ old('is_default', $dose->is_default ?? 0) == '1' ? 'checked' : '' }}/>
              @error('is_default')
                <div id="is_default-error" class="text-red-500 mt-1">{{ $message }}</div>
              @enderror
              <br/>
              <input type="hidden" name="is_active" value="0">
              Is Active? <input type="checkbox" value="1" name="is_active" id="is_active" {{ old('is_active', $dose->status ?? 0) == '1' ? 'checked' : '' }}/>
              @error('is_active')
                <div id="is_active-error" class="text-red-500 mt-1">{{ $message }}</div>
              @enderror
            </div>
          </div>
        @endif

        <!-- Create Fresh form -->
        @if(!old('medication') && !isset($dose))
          <div id="medication_doses-0">
            <div class="mb-3">
              <label for="medication" class="form-label">Medication<sup class="text-danger">*</sup></label>
              <select name="medication" id="medication" class="form-field" required>
                <option value=""> -- Select medication -- </option>
                @foreach($medications as $medication)
                  <option value="{{ $medication->id }}" {{ old('medication', $dose->medication_id ?? NULL) == $medication->id ? 'selected' : '' }}>{{ $medication->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="mb-3">
              <label for="title" class="form-label">Dose Title<sup class="text-danger">*</sup></label>
              <input type="text" class="form-field" id="title-0" name="title[]" value="" required>
            </div>
            <div class="mb-3">
              <label for="price" class="form-label">Dose Price<sup class="text-danger">*</sup></label>
              <input type="text" class="form-field" id="price-0" name="price[]" value="" required>
            </div>
            <div class="mb-3">
              <input type="hidden" name="is_popular[0]" value="0">
              Is Popular? <input type="checkbox" value="1" name="is_popular[0]" id="is_popular-0"/>
              <br/>
              <input type="hidden" name="is_default[0]" value="0">
              Is Default? <input type="checkbox" value="1" name="is_default[0]" id="is_default-0"/>
              <br/>
              <input type="hidden" name="is_active[0]" value="0">
              Is Active? <input type="checkbox" value="1" name="is_active[0]" id="is_active-0"/>
            </div>
          </div>
          <div id="addMoreMedicationDosesDiv"></div>
          <button type="button" id="addMoreMedicationDoses" class="btn btn-primary">Add More Dose</button>
        @endif

        <!-- Create with old data -->
        @if(old('medication') && !isset($dose))
          @php
            $titles = old('title');

            foreach ($titles as $index => $title) {
              $transformedDoses[] = [
                'title' => $title,
                'price' => old('price')[$index] ?? '',
                'is_popular' => old('is_popular')[$index] ?? '',
                'is_default' => old('is_default')[$index] ?? '',
                'is_active' => old('is_active')[$index] ?? ''
              ];
            }
          @endphp
          
          @foreach ($transformedDoses as $index => $dose)
            <div id="medication_doses-{{ $index }}">
              <div class="mb-3">
                <label for="medication" class="form-label">Medication<sup class="text-danger">*</sup></label>
                <select name="medication" id="medication" class="form-field" required>
                  <option value=""> -- Select medication -- </option>
                  @foreach($medications as $medication)
                    <option value="{{ $medication->id }}" {{ old('medication', $dose->medication_id ?? NULL) == $medication->id ? 'selected' : '' }}>{{ $medication->name }}</option>
                  @endforeach
                </select>
                @error('medication')
                  <div id="medication-error" class="text-red-500 mt-1">{{ $message }}</div>
                @enderror
              </div>
              <div class="mb-3">
                <label for="title" class="form-label">Dose Title<sup class="text-danger">*</sup></label>
                <input type="text" class="form-field" id="title-{{ $index }}" name="title[]" value="{{ $dose['title'] }}" required>
                @error("title.$index")
                  <div id="title-error" class="text-red-500 mt-1">{{ $message }}</div>
                @enderror
              </div>
              <div class="mb-3">
                <label for="price" class="form-label">Dose Price<sup class="text-danger">*</sup></label>
                <input type="text" class="form-field" id="price-{{ $index }}" name="price[]" value="{{ $dose['price'] }}" required>
                @error("price.$index")
                  <div id="price-error" class="text-red-500 mt-1">{{ $message }}</div>
                @enderror
              </div>
              <div class="mb-3">
                <input type="hidden" name="is_popular[{{ $index }}]" value="0">
                Is Popular? <input type="checkbox" value="1" name="is_popular[{{ $index }}]" id="is_popular-{{ $index }}" {{ $dose['is_popular'] ? 'checked' : '' }}/>
                @error("is_popular.$index")
                  <div id="is_popular-error" class="text-red-500 mt-1">{{ $message }}</div>
                @enderror
                <br/>
                <input type="hidden" name="is_default[{{ $index }}]" value="0">
                Is Default? <input type="checkbox" value="1" name="is_default[{{ $index }}]" id="is_default-{{ $index }}" {{ $dose['is_default'] ? 'checked' : '' }}/>
                @error("is_default.$index")
                  <div id="is_default-error" class="text-red-500 mt-1">{{ $message }}</div>
                @enderror
                <br/>
                <input type="hidden" name="is_active[{{ $index }}]" value="0">
                Is Active? <input type="checkbox" value="1" name="is_active[{{ $index }}]" id="is_active-{{ $index }}" {{ $dose['is_active'] ? 'checked' : '' }}/>
                @error("is_active.$index")
                  <div id="is_active-error" class="text-red-500 mt-1">{{ $message }}</div>
                @enderror
              </div>
              <div class="mb-3" style="flex justify-end items-center gap-x-2;">
                <button type="button" class="btn btn-danger" onclick="removeMoreMedicationDose({{ $index }})">Remove Dose</button>
              </div>
            </div>
          @endforeach
          <div id="addMoreMedicationDosesDiv"></div>
          <button type="button" id="addMoreMedicationDoses" class="btn btn-primary">Add More Dose</button>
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
    let addMoreMedicationDosesCount = 0;

    document.getElementById('addMoreMedicationDoses').addEventListener('click', () => {
      addMoreMedicationDosesCount++;
      
      const medicationDosesHtml = `
        <div id="medication_doses-${addMoreMedicationDosesCount}">
          <div class="mb-3">
            <label for="title" class="form-label">Dose Title<sup class="text-danger">*</sup></label>
            <input type="text" class="form-field" id="title-${addMoreMedicationDosesCount}" name="title[]" value="" required>
          </div>
          <div class="mb-3">
            <label for="title" class="form-label">Dose Price<sup class="text-danger">*</sup></label>
            <input type="text" class="form-field" id="price-${addMoreMedicationDosesCount}" name="price[]" value="" required>
          </div>
          <div class="mb-3">
            <input type="hidden" name="is_popular[${addMoreMedicationDosesCount}]" value="0">
            Is Popular? <input type="checkbox" value="1" name="is_popular[${addMoreMedicationDosesCount}]" id="is_popular-${addMoreMedicationDosesCount}"/>
            <br/>
            <input type="hidden" name="is_default[${addMoreMedicationDosesCount}]" value="0">
            Is Default? <input type="checkbox" value="1" name="is_default[${addMoreMedicationDosesCount}]" id="is_default-${addMoreMedicationDosesCount}"/>
            <br/>
            <input type="hidden" name="is_active[${addMoreMedicationDosesCount}]" value="0">
            Is Active? <input type="checkbox" value="1" name="is_active[${addMoreMedicationDosesCount}]" id="is_active-${addMoreMedicationDosesCount}"/>
          </div>
          <div class="mb-3" style="flex justify-end items-center gap-x-2;">
            <button type="button" class="btn btn-danger" onclick="removeMoreMedicationDose('${addMoreMedicationDosesCount}')">Remove Dose</button>
          </div>
        </div>
      `;

      document.getElementById('addMoreMedicationDosesDiv').insertAdjacentHTML('beforeend', medicationDosesHtml);
    });

    const removeMoreMedicationDose = (doseId) => {
      const doseElement = document.getElementById(`medication_doses-${doseId}`).remove();
    }
  </script>
@endSection