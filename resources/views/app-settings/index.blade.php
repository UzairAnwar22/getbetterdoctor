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
    <form action="{{ route('appSettings.update') }}" method="post">
      @csrf
      <div class="mb-3">
        <label for="tiktok_url" class="form-label">Tiktok URL</label>
        <input type="text" class="form-field" id="tiktok_url" name="tiktok_url" value="{{ old('tiktok_url', $appSettings->tiktok_url ?? '') }}" required>
        @error('tiktok_url')
          <div id="tiktok_url-error" class="text-red-500 mt-1">{{ $message }}</div>
        @enderror
      </div>
      <div class="mb-3">
        Is Enabled? <input type="checkbox" value="1" name="is_tiktok_url_enabled" id="is_tiktok_url_enabled" {{ old('is_tiktok_url_enabled', $appSettings->is_tiktok_url_enabled ?? 1) == '1' ? 'checked' : '' }}/>
        @error('is_tiktok_url_enabled')
        <div id="is_tiktok_url_enabled-error" class="text-red-500 mt-1">{{ $message }}</div>
        @enderror
      </div>
      <div class="mb-3">
        <label for="x_url" class="form-label">X URL</label>
        <input type="text" class="form-field" id="x_url" name="x_url" value="{{ old('x_url', $appSettings->x_url ?? '') }}" required>
        @error('x_url')
          <div id="x_url-error" class="text-red-500 mt-1">{{ $message }}</div>
        @enderror
      </div>
      <div class="mb-3">
        Is Enabled? <input type="checkbox" value="1" name="is_x_url_enabled" id="is_x_url_enabled" {{ old('is_x_url_enabled', $appSettings->is_x_url_enabled ?? 1) == '1' ? 'checked' : '' }}/>
        @error('is_x_url_enabled')
        <div id="is_x_url_enabled-error" class="text-red-500 mt-1">{{ $message }}</div>
        @enderror
      </div>
      <div class="mb-3">
        <label for="pinterest_url" class="form-label">Pinterest URL</label>
        <input type="text" class="form-field" id="pinterest_url" name="pinterest_url" value="{{ old('pinterest_url', $appSettings->pinterest_url ?? '') }}" required>
        @error('pinterest_url')
          <div id="pinterest_url-error" class="text-red-500 mt-1">{{ $message }}</div>
        @enderror
      </div>
      <div class="mb-3">
        Is Enabled? <input type="checkbox" value="1" name="is_pinterest_url_enabled" id="is_pinterest_url_enabled" {{ old('is_pinterest_url_enabled', $appSettings->is_pinterest_url_enabled ?? 1) == '1' ? 'checked' : '' }}/>
        @error('is_pinterest_url_enabled')
        <div id="is_pinterest_url_enabled-error" class="text-red-500 mt-1">{{ $message }}</div>
        @enderror
      </div>
      <div class="mb-3">
        <label for="youtube_url" class="form-label">Youtube URL</label>
        <input type="text" class="form-field" id="youtube_url" name="youtube_url" value="{{ old('youtube_url', $appSettings->youtube_url ?? '') }}" required>
        @error('youtube_url')
          <div id="youtube_url-error" class="text-red-500 mt-1">{{ $message }}</div>
        @enderror
      </div>
      <div class="mb-3">
        Is Enabled? <input type="checkbox" value="1" name="is_youtube_url_enabled" id="is_youtube_url_enabled" {{ old('is_youtube_url_enabled', $appSettings->is_youtube_url_enabled ?? 1) == '1' ? 'checked' : '' }}/>
        @error('is_youtube_url_enabled')
        <div id="is_youtube_url_enabled-error" class="text-red-500 mt-1">{{ $message }}</div>
        @enderror
      </div>
      <div class="mb-3">
        <label for="fb_url" class="form-label">FB URL</label>
        <input type="text" class="form-field" id="fb_url" name="fb_url" value="{{ old('fb_url', $appSettings->fb_url ?? '') }}" required>
        @error('fb_url')
          <div id="fb_url-error" class="text-red-500 mt-1">{{ $message }}</div>
        @enderror
      </div>
      <div class="mb-3">
        Is Enabled? <input type="checkbox" value="1" name="is_fb_url_enabled" id="is_fb_url_enabled" {{ old('is_fb_url_enabled', $appSettings->is_fb_url_enabled ?? 1) == '1' ? 'checked' : '' }}/>
        @error('is_fb_url_enabled')
        <div id="is_fb_url_enabled-error" class="text-red-500 mt-1">{{ $message }}</div>
        @enderror
      </div>
      <div class="mb-3">
        <label for="insta_url" class="form-label">Instagram URL</label>
        <input type="text" class="form-field" id="insta_url" name="insta_url" value="{{ old('insta_url', $appSettings->insta_url ?? '') }}" required>
        @error('insta_url')
          <div id="insta_url-error" class="text-red-500 mt-1">{{ $message }}</div>
        @enderror
      </div>
      <div class="mb-3">
        Is Enabled? <input type="checkbox" value="1" name="is_insta_url_enabled" id="is_insta_url_enabled" {{ old('is_insta_url_enabled', $appSettings->is_insta_url_enabled ?? 1) == '1' ? 'checked' : '' }}/>
        @error('is_insta_url_enabled')
        <div id="is_insta_url_enabled-error" class="text-red-500 mt-1">{{ $message }}</div>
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