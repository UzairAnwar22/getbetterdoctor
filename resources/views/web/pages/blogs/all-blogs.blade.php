@extends('web.layout.master')
@section('title', 'Blogs | Health Articles & Insights')
@section('css')
    <meta charset="UTF-8">
    <meta name="keywords" content="health blog, medical articles, health insights, wellness tips, Better Doctor blog, health information" />
    <meta name="description" content="Read our latest health articles, medical insights, and wellness tips from certified healthcare professionals at Better Doctor." />

    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta property="og:title" content="Blogs | Health Articles & Insights | Get Better Doctor" />
    <meta property="og:image" content="https://getbetterdoctor.com/public/build/images/gbd_Logo.svg" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://getbetterdoctor.com/blogs" />
    <meta property="og:site_name" content="GetBetterDoctor.com" />
    <meta property="og:description" content="Explore health articles, medical insights, and wellness tips from Better Doctor's certified healthcare professionals." />
    <meta itemprop="image" content="https://getbetterdoctor.com/public/build/images/gbd_Logo.svg" />
    <link rel="canonical" href="https://getbetterdoctor.com/blogs" />

    <style>
        .blog-image {
            width: 100% !important;
            height: 300px !important;
            object-fit: cover;
        }
        .blog-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .blog-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
    </style>
@endsection
@section('content')
    <section class="treatments-hero">
        <div class="div-block-40">
            <div class="div-block-41">
                <div class="div-block-43">
                    <h1 class="heading-h2">Health Articles & Insights</h1>
                    <div class="body-regular">Stay informed with the latest health articles, medical insights, and wellness tips from our certified healthcare professionals</div>
                </div>
            </div>
        </div>
        <img src="{{URL::asset('images/web/treatments/slider-layer.svg')}}"
            loading="lazy" alt="" class="image-24">
    </section>
    {{-- section3 --}}
    <section class="section-3">
        <div class="heading-and-supporting-text">
            
            <div class="div-block-119 grid-119">
                @forelse ($blogs as $blog)
                    <a href="{{ route('web.blogs.by-slug', $blog->slug) }}" class="grid-item-119 blog-card">
                        <div class="swipper-image" data-label="{{ $blog->title }}">
                            @if($blog->featured_image)
                                <img src="{{ $blog->featured_image }}" class="blog-image" alt="{{ $blog->title }}">
                            @else
                                <img src="{{ URL::asset('images/web/default.png') }}" class="blog-image" alt="{{ $blog->title }}">
                            @endif
                        </div>
                        <div class="content">
                            <div class="title-description">
                                <div class="subtitle-1">{{ $blog->title }}</div>
                                @if($blog->short_description)
                                    <p class="body-regular" style="margin-top: 10px; color: #666;">
                                        {{ \Illuminate\Support\Str::limit($blog->short_description, 150) }}
                                    </p>
                                @endif
                                @if($blog->published_at)
                                    <p class="body-small" style="margin-top: 10px; color: #999;">
                                        {{ $blog->published_at->format('M d, Y') }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-12 text-center" style="grid-column: 1 / -1; padding: 40px;">
                        <p class="body-regular">No blogs available at the moment. Please check back later.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
    {{-- section3 --}}
@endsection
@section('script')
@endsection

