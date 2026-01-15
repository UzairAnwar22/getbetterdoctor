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
    <form action="{{ isset($treatment) ? route('treatments.update', $treatment->id) : route('treatments.store') }}" method="post" enctype="multipart/form-data">
      @csrf
      <div class="mb-3">
        <label for="name" class="form-label">Name<sup class="text-danger">*</sup></label>
        <input type="text" class="form-field" id="name" name="name" value="{{ old('name', $treatment->name ?? '') }}" required>
        @error('name')
          <div id="name-error" class="text-red-500 mt-1">{{ $message }}</div>
        @enderror
      </div>
      <div class="mb-3">
        <label for="slug" class="form-label">Slug</label>
        <input type="text" class="form-field" id="slug" name="slug" value="{{ old('slug', $treatment->slug ?? '') }}">
        @error('slug')
        <div id="slug-error" class="text-red-500 mt-1">{{ $message }}</div>
        @enderror
      </div>
      <div class="mb-3">
        <label for="title" class="form-label">Title</label>
        <input type="text" class="form-field" id="title" name="title" value="{{ old('title', $treatment->title ?? '') }}">
        @error('title')
        <div id="title-error" class="text-red-500 mt-1">{{ $message }}</div>
        @enderror
      </div>
      <div class="mb-3 row">
        <div class="col-md-3">
          <label for="image" class="form-label">Image{!! isset($treatment->id) ? '' : '<sup class="text-danger">*</sup>' !!}</label>
          <input type="file" class="preview-uploader" data-preview="#imagePreview" id="image" name="image" value="{{ old('image', $treatment->image ?? '') }}" {{ isset($treatment->id) ? '' : 'required' }}/>
          @error('image')
          <div id="image-error" class="text-red-500 mt-1">{{ $message }}</div>
          @enderror
        </div>
        <div class="col-md-7"></div>
        <div class="col-md-2">
          <img id="imagePreview" src="{{ $treatment->image ?? asset('images/web/default.png') }}" height="150" width="150"/>
        </div>
      </div>
      <div class="mb-3">
        <label for="description" class="form-label">Description<sup class="text-danger">*</sup></label>
        <textarea id="description" name="description" class="form-control" placeholder="Description*">{{ old('description', $treatment->description ?? '') }}</textarea>
        @error('description')
        <div id="description-error" class="text-red-500 mt-1">{{ $message }}</div>
        @enderror
      </div>
      <div class="mb-3">
        Is Show Menu? <input type="checkbox" value="1" name="is_show_menu" id="is_show_menu" {{ old('is_show_menu', $treatment->is_show_menu ?? 1) == '1' ? 'checked' : '' }}/>
        @error('is_show_menu')
        <div id="is_show_menu-error" class="text-red-500 mt-1">{{ $message }}</div>
        @enderror
        <br/>
        Is Active? <input type="checkbox" value="1" name="is_active" id="is_active" {{ old('is_active', $treatment->status ?? 1) == '1' ? 'checked' : '' }}/>
        @error('is_active')
        <div id="is_active-error" class="text-red-500 mt-1">{{ $message }}</div>
        @enderror
      </div>
      <div class="flex justify-end items-center gap-x-2">
        <button type="submit" class="btn btn-primary"><i class="ri-save-line"></i> Save</button>
      </div>
    </form>
  </div>
@endsection

@section('script')
  <script>
    CKEDITOR.disableAutoInline = true;
    
    CKEDITOR.replace(document.querySelector('#description'), {
      allowedContent: true,
      extraAllowedContent: '*(*);*{*}',
      autoParagraph: false,
      forcePasteAsPlainText: false,
      pasteFilter: null,
      pasteFromWordRemoveFontStyles: false,
      pasteFromWordRemoveStyles: false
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
  </script>
@endSection