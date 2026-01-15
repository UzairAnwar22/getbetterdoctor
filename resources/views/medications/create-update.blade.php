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
    <form action="{{ isset($medication) ? route('medications.update', $medication->id) : route('medications.store') }}" method="post" enctype="multipart/form-data">
      @csrf
        <div class="mb-3">
          <label for="treatment" class="form-label">Treatment<sup class="text-danger">*</sup></label>
          <select name="treatment" id="treatment" class="form-field" required>
            <option value=""> -- Select treatment -- </option>
            @foreach($treatments as $treatment)
              <option value="{{ $treatment->id }}" {{ old('treatment', $medication->treatment_id ?? NULL) == $treatment->id ? 'selected' : '' }}>{{ $treatment->name }}</option>
            @endforeach
          </select>
          @error('treatment')
            <div id="treatment-error" class="text-red-500 mt-1">{{ $message }}</div>
          @enderror
        </div>
        <div class="mb-3">
          <label for="md_id" class="form-label">MDI Intake ID<sup class="text-danger">*</sup></label>
          <input type="text" class="form-field" id="md_id" name="md_id" value="{{ old('md_id', $medication->md_ques_id ?? '') }}" required>
          @error('md_id')
            <div id="md_id-error" class="text-red-500 mt-1">{{ $message }}</div>
          @enderror
        </div>
        <div class="mb-3">
          <label for="name" class="form-label">Name<sup class="text-danger">*</sup></label>
          <input type="text" class="form-field" id="name" name="name" value="{{ old('name', $medication->name ?? '') }}" required>
          @error('name')
            <div id="name-error" class="text-red-500 mt-1">{{ $message }}</div>
          @enderror
        </div>
        <div class="mb-3">
          <label for="slug" class="form-label">Slug</label>
          <input type="text" class="form-field" id="slug" name="slug" value="{{ old('slug', $medication->slug ?? '') }}">
          @error('slug')
          <div id="slug-error" class="text-red-500 mt-1">{{ $message }}</div>
          @enderror
        </div>
        <div class="mb-3 row">
          <div class="col-md-3">
            <label for="image" class="form-label">Image{!! isset($medication->id) ? '' : '<sup class="text-danger">*</sup>' !!}</label>
            <input type="file" class="preview-uploader" data-preview="#imagePreview" id="image" name="image" value="{{ old('image', $medication->image ?? '') }}" {{ isset($medication->id) ? '' : 'required' }}/>
            @error('image')
            <div id="image-error" class="text-red-500 mt-1">{{ $message }}</div>
            @enderror
          </div>
          <div class="col-md-7"></div>
          <div class="col-md-2">
            <img id="imagePreview" src="{{ $medication->image ?? asset('images/web/default.png') }}" height="150" width="150"/>
          </div>
        </div>
        <div class="mb-3 row">
          <div class="col-md-3">
            <label for="banner_image" class="form-label">Banner Image{!! isset($medication->id) ? '' : '<sup class="text-danger">*</sup>' !!}</label>
            <input type="file" class="preview-uploader" data-preview="#bannerImagePreview" id="banner_image" name="banner_image" value="{{ old('banner_image', $medication->banner_image ?? '') }}" {{ isset($medication->id) ? '' : 'required' }}/>
            @error('banner_image')
            <div id="banner_image-error" class="text-red-500 mt-1">{{ $message }}</div>
            @enderror
          </div>
          <div class="col-md-7"></div>
          <div class="col-md-2">
            <img id="bannerImagePreview" src="{{ $medication->banner_image ?? asset('images/web/default.png') }}" height="150" width="150"/>
          </div>
        </div>
        <div class="mb-3">
          <label for="short_description" class="form-label">Short Description<sup class="text-danger">*</sup></label>
          <input type="text" class="form-field" id="short_description" name="short_description" value="{{ old('short_description', $medication->short_desc ?? '') }}" required>
          @error('short_description')
          <div id="short_description-error" class="text-red-500 mt-1">{{ $message }}</div>
          @enderror
        </div>
        <div class="mb-3">
          <label for="description" class="form-label">Description<sup class="text-danger">*</sup></label>
          <textarea id="description" name="description" class="form-control" placeholder="Short Description*">{{ old('description', $medication->description ?? '') }}</textarea>
          @error('description')
          <div id="description-error" class="text-red-500 mt-1">{{ $message }}</div>
          @enderror
        </div>
        <div class="mb-3">
          <label for="generic_name" class="form-label">Generic Name<sup class="text-danger">*</sup></label>
          <input type="text" class="form-field" id="generic_name" name="generic_name" value="{{ old('generic_name', $medication->generic_name ?? '') }}" required>
          @error('generic_name')
          <div id="generic_name-error" class="text-red-500 mt-1">{{ $message }}</div>
          @enderror
        </div>
        <div class="mb-3">
          <label for="generic_form" class="form-label">Generic Form<sup class="text-danger">*</sup></label>
          <input type="text" class="form-field" id="generic_form" name="generic_form" value="{{ old('generic_form', $medication->generic_form ?? '') }}" required>
          @error('generic_form')
          <div id="generic_form-error" class="text-red-500 mt-1">{{ $message }}</div>
          @enderror
        </div>
        <div class="mb-3">
          <label for="title" class="form-label">Title<sup class="text-danger">*</sup></label>
          <input type="text" class="form-field" id="title" name="title" value="{{ old('title', $medication->title ?? '') }}" required>
          @error('title')
            <div id="title-error" class="text-red-500 mt-1">{{ $message }}</div>
          @enderror
        </div>
        <div class="mb-3">
          <label for="short_info" class="form-label">Short Info<sup class="text-danger">*</sup></label>
          <textarea id="short_info" name="short_info" class="form-control cl-editor" placeholder="Short Info*">{{ old('short_info', $medication->short_description ?? '') }}</textarea>
          @error('short_info')
          <div id="short_info-error" class="text-red-500 mt-1">{{ $message }}</div>
          @enderror
        </div>
        <div class="mb-3">
          <label for="stats" class="form-label">Stats<sup class="text-danger">*</sup></label>
          <textarea id="stats" name="stats" class="form-control cl-editor" placeholder="Stats*">{{ old('stats', $medication->stats ?? '') }}</textarea>
          @error('stats')
          <div id="stats-error" class="text-red-500 mt-1">{{ $message }}</div>
          @enderror
        </div>
        <div class="mb-3">
          <label for="full_description" class="form-label">Full Description<sup class="text-danger">*</sup></label>
          <textarea id="full_description" name="full_description" class="form-control cl-editor" placeholder="Full Description*">{{ old('full_description', $medication->full_description ?? '') }}</textarea>
          @error('full_description')
          <div id="full_description-error" class="text-red-500 mt-1">{{ $message }}</div>
          @enderror
        </div>
        <div class="mb-3">
          <label for="drug_safety_info" class="form-label">Drug Safety Facts<sup class="text-danger">*</sup></label>
          <textarea id="drug_safety_info" name="drug_safety_info" class="form-control cl-editor" placeholder="Drug Safety Facts*">{{ old('drug_safety_info', $medication->drug_safety_info ?? '') }}</textarea>
          @error('drug_safety_info')
          <div id="drug_safety_info-error" class="text-red-500 mt-1">{{ $message }}</div>
          @enderror
        </div>
        <div class="mb-3" id="faq-section">
          <label class="form-label">FAQs</label>
          <div id="faq-fields">
            @if(!old('faqs') && !empty($medication->faqs))
              @foreach($medication->faqs as $faq)
                <div class="faq-group mb-3">
                  <div class="flex gap-x-2">
                    <input type="text" class="form-field" name="faqs[title][]" placeholder="FAQ Title" value="{{ $faq['title'] }}" required>
                    <textarea class="form-field" name="faqs[details][]" placeholder="FAQ Details" required>{{ $faq['details'] }}</textarea>
                    <button type="button" class="remove-faq btn btn-danger">Remove</button>
                  </div>
                </div>
              @endforeach
            @endif

            @if(old('faqs'))
              @php
                $titles = old('faqs.title', []);
                $details = old('faqs.details', []);
                $transformedFAQS = [];

                foreach ($titles as $index => $title) {
                  $transformedFAQS[] = [
                    'title' => $title,
                    'details' => $details[$index] ?? ''
                  ];
                }
              @endphp
              
              @foreach($transformedFAQS as $faq)
                <div class="faq-group mb-3">
                  <div class="flex gap-x-2">
                    <input type="text" class="form-field" name="faqs[title][]" placeholder="FAQ Title" value="{{ $faq['title'] }}" required>
                    <textarea class="form-field" name="faqs[details][]" placeholder="FAQ Details" required>{{ $faq['details'] }}</textarea>
                    <button type="button" class="remove-faq btn btn-danger">Remove</button>
                  </div>
                </div>
              @endforeach
            @endif

            @if(empty($medication->faqs) && !isset($transformedFAQS))
              <div class="faq-group mb-3">
                <div class="flex gap-x-2">
                  <input type="text" class="form-field" name="faqs[title][]" placeholder="FAQ Title" required>
                  <textarea class="form-field" name="faqs[details][]" placeholder="FAQ Details" required></textarea>
                </div>
              </div>
            @endif
          </div>
          <button type="button" id="add-faq" class="btn btn-primary">Add More FAQ</button>
        </div>
        <div class="mb-3">
          <label for="sort" class="form-label">Sort<sup class="text-danger">*</sup></label>
          <input type="number" class="form-field" id="sort" name="sort" value="{{ old('sort', $medication->sort ?? '') }}" required>
          @error('sort')
            <div id="sort-error" class="text-red-500 mt-1">{{ $message }}</div>
          @enderror
        </div>
        <div class="mb-3">
          Is Active? <input type="checkbox" value="1" name="is_active" id="is_active" {{ old('is_active', $medication->status ?? 1) == '1' ? 'checked' : '' }}/>
          @error('is_active')
          <div id="is_active-error" class="text-red-500 mt-1">{{ $message }}</div>
          @enderror
        </div>
        <div class="flex justify-end items-center gap-x-2">
          <button type="submit" class="btn btn-primary"><i class="ri-save-line"></i> Save</button>
        </div>
      </div>
    </form>
  </div>
@endsection

@section('script')
  <script>
    CKEDITOR.disableAutoInline = true;

    document.querySelectorAll('.cl-editor').forEach(editor => {
      CKEDITOR.replace(editor, {
        allowedContent: true,
        extraAllowedContent: '*(*);*{*}',
        autoParagraph: false,
        forcePasteAsPlainText: false,
        pasteFilter: null,
        pasteFromWordRemoveFontStyles: false,
        pasteFromWordRemoveStyles: false
      });
    });

    CKEDITOR.on('instanceReady', function (ev) {
      ev.editor.dataProcessor.writer.selfClosingEnd = '>';
      ev.editor.dataProcessor.htmlFilter.addRules({
        elements: {
          div: function (el) {
            el.isEmpty = false;
            return el;
          }
        }
      });
    });

    document.getElementById('add-faq').addEventListener('click', function() {
      const faqFields = document.getElementById('faq-fields');

      const faqGroup = document.createElement('div');
      
      faqGroup.classList.add('faq-group', 'mb-3');
      
      faqGroup.innerHTML = `
        <div class="flex gap-x-2">
          <input type="text" class="form-field" name="faqs[title][]" placeholder="FAQ Title" required>
          <textarea class="form-field" name="faqs[details][]" placeholder="FAQ Details" required></textarea>
          <button type="button" class="remove-faq btn btn-danger">Remove</button>
        </div>
      `;
      faqFields.appendChild(faqGroup);
    });

    document.getElementById('faq-section').addEventListener('click', function(event) {
      if (event.target && event.target.classList.contains('remove-faq')) {
        const faqGroup = event.target.closest('.faq-group');
      
        faqGroup.remove();
      }
    });
  </script>
@endSection