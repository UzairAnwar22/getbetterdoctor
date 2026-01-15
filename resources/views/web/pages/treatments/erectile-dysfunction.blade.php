@extends('web.layout.master')
@section('title', 'Erectile Dysfunction Treatment | Personalized Men's Care')
dd('hello');
@section('css')
    <meta charset="UTF-8">
    <meta name="keywords" content="Erectile dysfunction treatment, ED solutions, Better Doctor ED care, sexual health treatment, telemedicine ED help, online ED consultation" />
    <meta name="description" content="Fast, private erectile dysfunction treatment with personalized plans for men's health. Expert guidance, safe options, and discreet telehealth support." />

    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta property="og:title" content="Erectile Dysfunction Treatment | Safe & Effective Solutions | Get Better Doctor" />
    <meta property="og:image" content="https://getbetterdoctor.com/public/build/images/gbd_Logo.svg" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://getbetterdoctor.com/treatments/erectile-dysfunction" />
    <meta property="og:site_name" content="GetBetterDoctor.com" />
    <meta property="og:description" content="Better Doctor offers safe and effective treatments for erectile dysfunction. Access personalized care from certified professionals through our innovative telemedicine platform." />
    <meta itemprop="image" content="https://getbetterdoctor.com/public/build/images/gbd_Logo.svg" />
    <link rel="canonical" href="https://getbetterdoctor.com/treatments/erectile-dysfunction" />
@endsection
@section('content')
    <section class="product-hero bg-light-blue">
        <div class="product-hero-wrapper">
            <div class="product-hero-block">
                <div class="product-hero-title-wrapper full-w">
                    <h1 class="heading-h2">Erectile Dysfunction Solved!</h1>
                    <p class="body-regular">Having trouble getting or maintaining an erection? Want to last longer
                        in bed?</p>
                    <p class="body-regular">Customized treatments based on your needs</p>
                    <ul role="list" class="list-3 gap-20 w-list-unstyled">
                        <li class="list-item-3">
                            <img src="{{ URL::asset('images/web/treatments/check-blue.svg') }}" class="image-47">
                            <div class="body-regular">
                            Fast Acting Dissolvables – Be ready in as little as 15 minutes
                            </div>
                        </li>
                        <li class="list-item-3">
                            <img src="{{ URL::asset('images/web/treatments/check-blue.svg') }}" class="image-47">
                            <div class="body-regular">
                                As needed tablets
                            </div>
                        </li>
                        <li class="list-item-3">
                            <img src="{{ URL::asset('images/web/treatments/check-blue.svg') }}" class="image-47">
                            <div class="body-regular">
                                Daily tablets
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="product-hero-block">
                <img src="{{ URL::asset('images/web/treatments/erectile-dysfunction-cover.jpg') }}" class="image-48">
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

