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
    <div class="flex justify-end items-center gap-x-2">
      <a href="{{ route('blogs.index') }}" class="btn btn-secondary">
        <i class="ri-arrow-left-line"></i>
        Back
      </a>
    </div>
  </div>

  <div class="w-75 mx-auto bg-white p-4 rounded-lg shadow my-5">
    <form action="{{ isset($blog) ? route('blogs.update', $blog->id) : route('blogs.store') }}" method="post" enctype="multipart/form-data">
      @csrf
      <div class="mb-3">
        <label for="title" class="form-label">Title<sup class="text-danger">*</sup></label>
        <input type="text" class="form-field" id="title" name="title" value="{{ old('title', isset($blog) ? $blog->title : '') }}" required>
        @error('title')
          <div id="title-error" class="text-red-500 mt-1">{{ $message }}</div>
        @enderror
      </div>
      <div class="mb-3">
        <label for="slug" class="form-label">Slug</label>
        <input type="text" class="form-field" id="slug" name="slug" value="{{ old('slug', isset($blog) ? $blog->slug : '') }}">
        @error('slug')
        <div id="slug-error" class="text-red-500 mt-1">{{ $message }}</div>
        @enderror
      </div>
      <div class="mb-3">
        <label for="short_description" class="form-label">Short Description</label>
        <textarea class="form-field" id="short_description" name="short_description" rows="3">{{ old('short_description', isset($blog) ? $blog->short_description : '') }}</textarea>
        @error('short_description')
        <div id="short_description-error" class="text-red-500 mt-1">{{ $message }}</div>
        @enderror
      </div>
      <div class="mb-3 row">
        <div class="col-md-3">
          <label for="featured_image" class="form-label">Featured Image{!! isset($blog) && isset($blog->id) ? '' : '' !!}</label>
          <input type="file" class="preview-uploader" data-preview="#featuredImagePreview" id="featured_image" name="featured_image" value="{{ old('featured_image', isset($blog) ? $blog->featured_image : '') }}"/>
          @error('featured_image')
          <div id="featured_image-error" class="text-red-500 mt-1">{{ $message }}</div>
          @enderror
        </div>
        <div class="col-md-7"></div>
        <div class="col-md-2">
          <img id="featuredImagePreview" src="{{ isset($blog) && $blog->featured_image ? $blog->featured_image : asset('images/web/default.png') }}" height="150" width="150"/>
        </div>
      </div>
      <div class="mb-3">
        <label for="content" class="form-label">Content<sup class="text-danger">*</sup></label>
        <textarea id="content" name="content" class="form-control" placeholder="Content*">{{ old('content', isset($blog) ? $blog->content : '') }}</textarea>
        @error('content')
        <div id="content-error" class="text-red-500 mt-1">{{ $message }}</div>
        @enderror
      </div>
      <div class="mb-3">
        <label for="meta_title" class="form-label">Meta Title</label>
        <input type="text" class="form-field" id="meta_title" name="meta_title" value="{{ old('meta_title', isset($blog) ? $blog->meta_title : '') }}">
        @error('meta_title')
        <div id="meta_title-error" class="text-red-500 mt-1">{{ $message }}</div>
        @enderror
      </div>
      <div class="mb-3">
        <label for="meta_description" class="form-label">Meta Description</label>
        <textarea class="form-field" id="meta_description" name="meta_description" rows="3">{{ old('meta_description', isset($blog) ? $blog->meta_description : '') }}</textarea>
        @error('meta_description')
        <div id="meta_description-error" class="text-red-500 mt-1">{{ $message }}</div>
        @enderror
      </div>
      <div class="mb-3">
        <label for="meta_keywords" class="form-label">Meta Keywords</label>
        <input type="text" class="form-field" id="meta_keywords" name="meta_keywords" value="{{ old('meta_keywords', isset($blog) ? $blog->meta_keywords : '') }}" placeholder="keyword1, keyword2, keyword3">
        @error('meta_keywords')
        <div id="meta_keywords-error" class="text-red-500 mt-1">{{ $message }}</div>
        @enderror
      </div>
      <div class="mb-3">
        <label for="published_at" class="form-label">Published At</label>
        <input type="datetime-local" class="form-field" id="published_at" name="published_at" value="{{ old('published_at', isset($blog) && $blog->published_at ? $blog->published_at->format('Y-m-d\TH:i') : '') }}">
        @error('published_at')
        <div id="published_at-error" class="text-red-500 mt-1">{{ $message }}</div>
        @enderror
      </div>
      <div class="mb-3">
        Is Featured? <input type="checkbox" value="1" name="is_featured" id="is_featured" {{ (old('is_featured', isset($blog) ? $blog->is_featured : 0) == 1 || old('is_featured', isset($blog) ? $blog->is_featured : 0) == '1') ? 'checked' : '' }}/>
        @error('is_featured')
        <div id="is_featured-error" class="text-red-500 mt-1">{{ $message }}</div>
        @enderror
        <br/>
        Is Active? <input type="checkbox" value="1" name="status" id="blog_status" {{ (old('status', isset($blog) ? $blog->status : 1) == 1 || old('status', isset($blog) ? $blog->status : 1) == '1') ? 'checked' : '' }}/>
        @error('blog_status')
        <div id="status-error" class="text-red-500 mt-1">{{ $message }}</div>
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
    
    CKEDITOR.replace(document.querySelector('#content'), {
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

