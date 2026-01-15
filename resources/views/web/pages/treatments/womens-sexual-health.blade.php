@extends('web.layout.master')
@section('title', 'Confidential Womens Sexual Health Treatment | Better Doctor')
@section('css')
    <meta charset="UTF-8">
    <meta name="keywords" content="Women's sexual health, Better Doctor women's health, female health treatments, sexual wellness care, telemedicine women's care, personalized health solutions" />
    <meta name="description" content="Find confidential women's sexual health solutions from Better Doctor. Get treatments, including Scream Cream, prescribed online and delivered to your door." />

    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta property="og:title" content="Women's Sexual Health | Expert Care for Your Wellness | Get Better Doctor" />
    <meta property="og:image" content="https://getbetterdoctor.com/public/build/images/gbd_Logo.svg" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://getbetterdoctor.com/treatments/womens-sexual-health" />
    <meta property="og:site_name" content="GetBetterDoctor.com" />
    <meta property="og:description" content="Better Doctor specializes in women's sexual health, offering expert care and personalized treatments. Access our telemedicine platform for safe and effective wellness solutions." />
    <meta itemprop="image" content="https://getbetterdoctor.com/public/build/images/gbd_Logo.svg" />
    <link rel="canonical" href="https://getbetterdoctor.com/treatments/womens-sexual-health" />
@endsection
@section('content')
    <section class="product-hero bg-light-blue">
        <div class="product-hero-wrapper">
            <div class="product-hero-block">
                <div class="product-hero-title-wrapper full-w">
                    <h1 class="heading-h2">Looking to enhance your intimate well-being and sexual health? </h1>
                    <p class="body-regular">Discover a range of products designed specifically for women's sexual health. Explore how our solutions can help you achieve a more fulfilling intimate life.</p>
                    <!-- <p class="body-regular">Customized treatments tailored to your unique needs</p> -->
                    <!-- <ul role="list" class="list-3 gap-20 w-list-unstyled">
                        <li class="list-item-3">
                            <img src="{{ URL::asset('images/web/treatments/check-blue.svg') }}" class="image-47">
                            <div class="body-regular">
                                Hormone replacement therapies
                            </div>
                        </li>
                        <li class="list-item-3">
                            <img src="{{ URL::asset('images/web/treatments/check-blue.svg') }}" class="image-47">
                            <div class="body-regular">
                                Libido-enhancing supplements
                            </div>
                        </li>
                        <li class="list-item-3">
                            <img src="{{ URL::asset('images/web/treatments/check-blue.svg') }}" class="image-47">
                            <div class="body-regular">
                                Vaginal health solutions
                            </div>
                        </li>
                    </ul> -->
                </div>
            </div>
            <div class="product-hero-block">
                <img src="{{ URL::asset('images/web/treatments/womens-sexual-health-cover-2.jpeg') }}" class="image-48 mt-0">
            </div>
        </div>
    </section>
    {{-- section --}}
    <section class="standart-section">
        @foreach ($medications as $index => $medication)
            <div class="div-block-107">
                <div class="standart-container flex-row gap-130 pr-card">
                    @if ($index % 2 == 1)
                        <div class="container-50 flex-column gap-24">
                            @include('web.pages.treatments.partials.medication-content', ['medication' => $medication])
                        </div>
                        <div class="container-50">
                            <div class="div-block-83">
                                <img src="{{ $medication->image }}" class="image-40">
                            </div>
                        </div>
                    @else
                        <div class="container-50">
                            <div class="div-block-83">
                                <img src="{{ $medication->image }}" class="image-40">
                            </div>
                        </div>
                        <div class="container-50 flex-column gap-24">
                            @include('web.pages.treatments.partials.medication-content', ['medication' => $medication])
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </section>
    {{-- modal section --}}
    <div class="modal fade" tabindex="-1" id="custom-modal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header"></div>
                <div class="modal-body"></div>
                <div class="modal-footer"></div>
            </div>
        </div>
    </div>

@endsection
@section('script')
    @include('web.pages.treatments.script')
@endsection

