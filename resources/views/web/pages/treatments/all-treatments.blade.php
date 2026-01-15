@extends('web.layout.master')
@section('title', 'Personalized Treatments | Sexual Health, Hair Loss And Skin Care')
@section('css')
    <meta charset="UTF-8">
    <meta name="keywords" content="Better Doctor treatments, personalized healthcare, sexual health solutions, hair loss treatments, skin care services, online treatments, effective healthcare solutions" />
    <meta name="description" content="Discover personalized treatments for sexual wellness, hair loss, and skin care. Safe, doctor-backed telehealth solutions designed for your needs." />

    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta property="og:title" content="Personalized Treatments | Sexual Health, Hair Loss, Skin Care | Get Better Doctor" />
    <meta property="og:image" content="https://getbetterdoctor.com/public/build/images/gbd_Logo.svg" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://getbetterdoctor.com/treatments" />
    <meta property="og:site_name" content="GetBetterDoctor.com" />
    <meta property="og:description" content="Explore Better Doctor's range of personalized treatments for sexual health, hair loss, skin care, and more. Backed by certified medical professionals and cutting-edge telemedicine, we ensure safe and effective solutions for your health." />
    <meta itemprop="image" content="https://getbetterdoctor.com/public/build/images/gbd_Logo.svg" />
    <link rel="canonical" href="https://getbetterdoctor.com/treatments" />

    <style>
        .swipper-image {
            width: 100% !important;
            height: 400px !important;
        }
    </style>
@endsection
@section('content')
    <section class="treatments-hero">
        <div class="div-block-40">
            <div class="div-block-41">
                <div class="div-block-43">
                    <h1 class="heading-h2">Explore your treatments</h1>
                    <div class="body-regular">Treatments tailored for you by a US based certified doctor</div>
                    <ul role="list" class="list">
                        <li class="list-item-2"><img
                                src="https://cdn.prod.website-files.com/6606ce35128db37846d663ab/660fff93c0f99998544597ec_Vector%20(13).svg"
                                loading="lazy" alt="" class="image-53">
                            <div class="text-block-15"><strong>No in person appointment necessary</strong></div>
                        </li>
                        <li class="list-item-2"><img
                                src="https://cdn.prod.website-files.com/6606ce35128db37846d663ab/660fff93c0f99998544597ec_Vector%20(13).svg"
                                loading="lazy" alt="" class="image-53">
                            <div class="text-block-15"><strong>U.S. based certified medical professionals</strong></div>
                        </li>
                        <li class="list-item-2"><img
                                src="https://cdn.prod.website-files.com/6606ce35128db37846d663ab/660fff93c0f99998544597ec_Vector%20(13).svg"
                                loading="lazy" alt="" class="image-53">
                            <div class="text-block-15"><strong>Easy online questionnaire</strong></div>
                        </li>
                        <li class="list-item-2"><img
                                src="https://cdn.prod.website-files.com/6606ce35128db37846d663ab/660fff93c0f99998544597ec_Vector%20(13).svg"
                                loading="lazy" alt="" class="image-53">
                            <div class="text-block-15"><strong>Fast, discreet shipping</strong></div>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="div-block-42">
                <div class="slider-42">
                    <div class="slide-wrapper">
                        <!-- Erectile Dysfunction -->
                        <div class="slide-42">
                            <img src="{{ URL::asset('images/web/treatments/treatment-slider/slide-3.png') }}"
                                class="image-31">
                            <div class="div-block-44">
                                <h4 class="heading-25">John</h4>
                                <div class="text-block-18">Better Doctor Patient</div>
                                <div class="div-block-45">
                                    <img src="{{ URL::asset('images/web/treatments/down-icon.svg') }}" loading="lazy"
                                        alt="">
                                    <div class="text-block-19">Improved performance immediately</div>
                                </div>
                            </div>
                        </div>

                        <div class="slide-42">
                            <img src="{{ URL::asset('images/web/treatments/treatment-slider/slide-4.png') }}"
                                class="image-31">
                            <div class="div-block-44">
                                <h4 class="heading-25">Emily</h4>
                                <div class="text-block-18">Better Doctor Patient</div>
                                <div class="div-block-45">
                                    <img src="{{ URL::asset('images/web/treatments/down-icon.svg') }}" loading="lazy"
                                        alt="">
                                    <div class="text-block-19">Enhanced intimacy immediately</div>
                                </div>
                            </div>
                        </div>
                        <!-- Hair Loss -->
                        <div class="slide-42">
                            <img src="{{ URL::asset('images/web/treatments/treatment-slider/slide-2.png') }}"
                                class="image-31">
                            <div class="div-block-44">
                                <h4 class="heading-25">Adam</h4>
                                <div class="text-block-18">Better Doctor Patient</div>
                                <div class="div-block-45">
                                    <img src="{{ URL::asset('images/web/treatments/down-icon.svg') }}" loading="lazy"
                                        alt="">
                                    <div class="text-block-19">Regained hair in 5 months</div>
                                </div>
                            </div>
                        </div>
                        <!-- Skin Care -->
                        <div class="slide-42">
                            <img src="{{ URL::asset('images/web/treatments/treatment-slider/slide-1.png') }}"
                                class="image-31">
                            <div class="div-block-44">
                                <h4 class="heading-25">Claire</h4>
                                <div class="text-block-18">Better Doctor Patient</div>
                                <div class="div-block-45">
                                    <img src="{{ URL::asset('images/web/treatments/down-icon.svg') }}" loading="lazy"
                                        alt="">
                                    <div class="text-block-19">Better skin in 3 months</div>
                                </div>
                            </div>
                        </div>
                        <!-- Hair Loss -->
                       
                        <!-- Women's Sexual Health -->
                        
                    </div>
                </div>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const slider = document.querySelector('.slide-wrapper');
                    const slides = document.querySelectorAll('.slide-42');
                    const totalSlides = slides.length;
                    let currentIndex = 0;

                    slider.style.width = `${totalSlides*100}%`;

                    // Function to update the slider position
                    function updateSliderPosition() {
                        const slideWidth = slides[0].clientWidth;
                        const offset = -currentIndex * slideWidth;
                        slider.style.transform = `translateX(${offset}px)`;
                    }

                    // Set the interval for sliding
                    setInterval(() => {
                        currentIndex++;
                        if (currentIndex >= totalSlides) {
                            currentIndex = 0;
                        }
                        updateSliderPosition();
                    }, 5000); // 5000ms = 5s

                    // Update the slider position on window resize
                    window.addEventListener('resize', updateSliderPosition);
                });
            </script>


        </div>
        </div>
        <img src="{{URL::asset('images/web/treatments/slider-layer.svg')}}"
            loading="lazy" alt="" class="image-24">
    </section>
    {{-- section3 --}}
    <section class="section-3">
        <div class="heading-and-supporting-text">
            <div class="heading-and-badge mx-auto">
                <div class="div-block-137 mx-auto">
                    <div class="heading-h3">All Treatments</div>
                </div>
                <div class="body-regular text-center">Learn more about how modern medicine, science, and a team of trusted
                    clinicians
                    can help you level up your health.</div>
                </div>
            </div>
            <div class="div-block-119 grid-119">
                @foreach ($treatments as $treatment)
                    <a href="{{ route('web.treatments.by-slug', $treatment->slug) }}" class="grid-item-119">
                        <div class="swipper-image" data-label="{{ $treatment->name }}">
                            <img src="{{ URL::asset($treatment->image) }}">
                        </div>
                        <div class="content">
                            <div class="title-description">
                                <div class="subtitle-1">{{ $treatment->name }}</div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    {{-- section3 --}}
@endsection
@section('script')
@endsection
