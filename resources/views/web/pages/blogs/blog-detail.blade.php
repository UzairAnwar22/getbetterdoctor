@extends('web.layout.master')

@php
    $pageTitle = $blog->meta_title ?? $blog->title . ' | Better Doctor';
    $pageDescription = $blog->meta_description ?? $blog->short_description ?? 'Read this article from Better Doctor';
    $canonicalUrl = url('blogs/' . $blog->slug);
@endphp

@section('title', $pageTitle)
@section('meta_description', $pageDescription)

@section('css')
  <meta charset="UTF-8">
  <meta name="keywords" content="{{ $blog->meta_keywords ?? 'health, wellness, medical, Better Doctor' }}" />
  <meta name="description" content="{{ $pageDescription }}" />
  <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta property="og:title" content="{{ $pageTitle }}" />
  <meta property="og:image" content="{{ $blog->featured_image ? url($blog->featured_image) : url('public/build/images/gbd_Logo.svg') }}" />
  <meta property="og:type" content="article" />
  <meta property="og:url" content="{{ $canonicalUrl }}" />
  <meta property="og:site_name" content="GetBetterDoctor.com" />
  <meta property="og:description" content="{{ $pageDescription }}" />
  <meta itemprop="image" content="{{ $blog->featured_image ? url($blog->featured_image) : url('public/build/images/gbd_Logo.svg') }}" />
  <link rel="canonical" href="{{ $canonicalUrl }}" />

  <style>
    .blog-detail-hero {
      padding: 60px 0;
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
      width: 100%;
    }
    .blog-detail-image {
      width: 100%;
      max-width: 100%;
      height: auto;
      max-height: 500px;
      object-fit: cover;
      border-radius: 8px;
      margin-bottom: 30px;
      display: block;
    }
    .blog-detail-wrapper {
      display: flex;
      gap: 40px;
      align-items: flex-start;
      max-width: 1200px;
      margin: 0 auto;
      padding: 40px 20px;
      width: 100%;
      box-sizing: border-box;
    }
    .blog-content {
      flex: 1;
      min-width: 0;
      padding: 0;
    }
    .blog-sidebar {
      width: 350px;
      flex-shrink: 0;
    }
    .latest-blogs-widget {
      
      border-radius: 8px;
      padding: 25px;
     
      margin-bottom: 30px;
    }
    .latest-blogs-title {
      font-size: 1.5rem;
      font-weight: 600;
      color: #1a1a1a;
      margin-bottom: 20px;
      padding-bottom: 15px;
      border-bottom: 2px solid #007bff;
    }
    .latest-blog-item {
      display: flex;
      gap: 15px;
      padding: 15px 0;
      border-bottom: 1px solid #f0f0f0;
      text-decoration: none;
      color: inherit;
      transition: all 0.3s ease;
    }
    .latest-blog-item:last-child {
      border-bottom: none;
    }
    .latest-blog-item:hover {
      background: #f8f9fa;
      margin: 0 -15px;
      padding: 15px;
      border-radius: 8px;
    }
    .latest-blog-image {
      width: 100px;
      height: 80px;
      object-fit: cover;
      border-radius: 6px;
      flex-shrink: 0;
    }
    .latest-blog-content {
      flex: 1;
      min-width: 0;
    }
    .latest-blog-title {
      font-size: 0.95rem;
      font-weight: 600;
      color: #1a1a1a;
      margin-bottom: 8px;
      line-height: 1.4;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }
    .latest-blog-date {
      font-size: 0.85rem;
      color: #666;
      display: flex;
      align-items: center;
      gap: 5px;
    }
    .blog-content h1 {
      font-size: 2.5rem;
      margin-bottom: 20px;
      color: #1a1a1a;
    }
    .blog-content h2 {
      font-size: 2rem;
      margin-top: 30px;
      margin-bottom: 15px;
      color: #2a2a2a;
    }
    .blog-content h3 {
      font-size: 1.5rem;
      margin-top: 25px;
      margin-bottom: 12px;
      color: #3a3a3a;
    }
    .blog-content p {
      font-size: 1.1rem;
      line-height: 1.8;
      margin-bottom: 20px;
      color: #4a4a4a;
    }
    .blog-content ul, .blog-content ol {
      margin-bottom: 20px;
      padding-left: 30px;
    }
    .blog-content li {
      font-size: 1.1rem;
      line-height: 1.8;
      margin-bottom: 10px;
      color: #4a4a4a;
    }
    .blog-meta {
      display: flex;
      align-items: center;
      gap: 20px;
      margin-bottom: 30px;
      padding-bottom: 20px;
      border-bottom: 1px solid #e0e0e0;
    }
    .blog-meta-item {
      display: flex;
      align-items: center;
      gap: 8px;
      color: #666;
      font-size: 0.9rem;
    }
    .blog-short-description {
      font-size: 1.2rem;
      color: #555;
      font-style: italic;
      margin-bottom: 30px;
      padding: 20px;
      background: #f8f9fa;
      border-left: 4px solid #007bff;
    }
    .blog-content-body {
      font-size: 1.1rem;
      line-height: 1.8;
      color: #4a4a4a;
    }
    .blog-content-body img {
      max-width: 100%;
      width: 100%;
      height: auto;
      border-radius: 8px;
      margin: 20px 0;
      display: block;
    }
    .blog-content-body iframe,
    .blog-content-body video {
      max-width: 100%;
      width: 100%;
      height: auto;
    }
    .blog-content-body a {
      color: #007bff;
      text-decoration: underline;
    }
    .blog-content-body a:hover {
      color: #0056b3;
    }
    .blog-content-body blockquote {
      border-left: 4px solid #007bff;
      padding-left: 20px;
      margin: 20px 0;
      font-style: italic;
      color: #666;
    }
    .blog-content-body table {
      width: 100%;
      max-width: 100%;
      border-collapse: collapse;
      margin: 20px 0;
      display: block;
      overflow-x: auto;
    }
    .blog-content-body table th,
    .blog-content-body table td {
      border: 1px solid #ddd;
      padding: 12px;
      text-align: left;
    }
    .blog-content-body table th {
      background-color: #f8f9fa;
      font-weight: bold;
    }

    /* Responsive Styles */
    @media (max-width: 991px) {
      .blog-detail-hero {
        padding: 40px 0;
      }
      .blog-detail-wrapper {
        flex-direction: column;
        gap: 30px;
        padding: 30px 15px;
      }
      .blog-sidebar {
        width: 100%;
      }
      .blog-content {
        padding: 0;
        width: 100%;
      }
      .blog-detail-image {
        max-height: 400px;
        width: 100%;
      }
      .blog-content h1 {
        font-size: 2rem;
      }
      .blog-content h2 {
        font-size: 1.75rem;
      }
      .blog-content h3 {
        font-size: 1.35rem;
      }
      .blog-content-body img {
        width: 100%;
        max-width: 100%;
      }
      .standart-container {
        padding-left: 15px;
        padding-right: 15px;
        width: 100%;
        max-width: 100%;
      }
    }

    @media (max-width: 767px) {
      .blog-detail-hero {
        padding: 30px 0;
      }
      .blog-detail-wrapper {
        padding: 20px 15px;
        gap: 25px;
      }
      .blog-content {
        padding: 0;
        width: 100%;
      }
      .standart-container {
        padding-left: 15px;
        padding-right: 15px;
        width: 100%;
        max-width: 100%;
      }
      .latest-blogs-widget {
        padding: 20px;
      }
      .latest-blog-item {
        flex-direction: column;
        gap: 10px;
      }
      .latest-blog-image {
        width: 100%;
        height: 150px;
      }
      .blog-content h1 {
        font-size: 1.75rem;
        line-height: 1.3;
        word-wrap: break-word;
      }
      .blog-content h2 {
        font-size: 1.5rem;
        margin-top: 25px;
        word-wrap: break-word;
      }
      .blog-content h3 {
        font-size: 1.25rem;
        margin-top: 20px;
        word-wrap: break-word;
      }
      .blog-content p {
        font-size: 1rem;
        line-height: 1.7;
        word-wrap: break-word;
        overflow-wrap: break-word;
      }
      .blog-content ul, .blog-content ol {
        padding-left: 20px;
      }
      .blog-content li {
        font-size: 1rem;
        word-wrap: break-word;
      }
      .blog-meta {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
      }
      .blog-short-description {
        font-size: 1.1rem;
        padding: 15px;
        word-wrap: break-word;
      }
      .blog-content-body {
        font-size: 1rem;
        width: 100%;
        overflow-x: hidden;
      }
      .blog-detail-image {
        max-height: 300px;
        margin-bottom: 20px;
        width: 100%;
        max-width: 100%;
      }
      .blog-content-body img {
        width: 100% !important;
        max-width: 100% !important;
        height: auto !important;
        margin: 15px 0;
      }
      .blog-content-body iframe,
      .blog-content-body video {
        width: 100%;
        max-width: 100%;
        height: auto;
      }
      .blog-content-body table {
        display: block;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        width: 100%;
        max-width: 100%;
      }
      .blog-content-body table th,
      .blog-content-body table td {
        padding: 8px;
        font-size: 0.9rem;
        white-space: nowrap;
      }
    }

    @media (max-width: 480px) {
      .blog-detail-wrapper {
        padding: 15px 10px;
      }
      .blog-content h1 {
        font-size: 1.5rem;
        line-height: 1.2;
      }
      .blog-content h2 {
        font-size: 1.35rem;
      }
      .blog-content h3 {
        font-size: 1.15rem;
      }
      .blog-short-description {
        font-size: 1rem;
        padding: 12px;
      }
      .blog-meta-item {
        font-size: 0.85rem;
      }
      .blog-detail-image {
        max-height: 250px;
        margin-bottom: 15px;
      }
      .blog-content-body {
        font-size: 0.95rem;
      }
      .blog-content-body img {
        margin: 10px 0;
      }
      .latest-blogs-widget {
        padding: 15px;
      }
      .latest-blogs-title {
        font-size: 1.25rem;
      }
    }
  </style>
@endsection

@section('content')
  <section class="blog-detail-hero">
    <div class="standart-container m-auto">
      <div class="blog-detail-wrapper">
        <div class="blog-content">
          <h1>{{ $blog->title }}</h1>
          
          <div class="blog-meta">
            @if($blog->published_at)
              <div class="blog-meta-item">
                <i class="fa fa-calendar"></i>
                <span>{{ $blog->published_at->format('F d, Y') }}</span>
              </div>
            @endif
            <div class="blog-meta-item">
              <i class="fa fa-clock-o"></i>
              <span>{{ $blog->published_at ? $blog->published_at->diffForHumans() : 'Recently' }}</span>
            </div>
          </div>

          @if($blog->short_description)
            <div class="blog-short-description">
              {{ $blog->short_description }}
            </div>
          @endif

          @if($blog->featured_image)
            <img src="{{ $blog->featured_image }}" alt="{{ $blog->title }}" class="blog-detail-image">
          @endif

          <div class="blog-content-body">
            {!! $blog->content !!}
          </div>
        </div>

        <div class="blog-sidebar">
          @if($latestBlogs && $latestBlogs->count() > 0)
            <div class="latest-blogs-widget">
              <h3 class="latest-blogs-title">Latest Blogs</h3>
              @foreach($latestBlogs as $latestBlog)
                <a href="{{ route('web.blogs.by-slug', $latestBlog->slug) }}" class="latest-blog-item">
                  @if($latestBlog->featured_image)
                    <img src="{{ $latestBlog->featured_image }}" alt="{{ $latestBlog->title }}" class="latest-blog-image">
                  @else
                    <img src="{{ URL::asset('images/web/default.png') }}" alt="{{ $latestBlog->title }}" class="latest-blog-image">
                  @endif
                  <div class="latest-blog-content">
                    <div class="latest-blog-title">{{ $latestBlog->title }}</div>
                    @if($latestBlog->published_at)
                      <div class="latest-blog-date">
                        <i class="fa fa-calendar"></i>
                        <span>{{ $latestBlog->published_at->format('M d, Y') }}</span>
                      </div>
                    @endif
                  </div>
                </a>
              @endforeach
            </div>
          @endif
        </div>
      </div>
    </div>
  </section>

  
@endsection

@section('script')
@endsection

