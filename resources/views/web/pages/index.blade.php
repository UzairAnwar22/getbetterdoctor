@extends('web.layout.master')
@section('title', 'GetBetterDoctor Secure Telehealth And Online Medical Orders')
@section('css')
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="keywords" content="online medical orders, patient care portal, healthcare services, doctor appointments, prescription orders, MDIntegration, HIPAA-compliant healthcare solutions" />
    <meta name="description" content="GetBetterDoctor offers fast online medical orders, HIPAA-compliant telehealth services, and secure patient case management for reliable digital care." />
    <meta property="og:title" content="Get Better Doctor | Online Medical Orders and Patient Care Portal" />
    <meta property="og:image" content="https://getbetterdoctor.com/public/build/images/gbd_Logo.svg" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://getbetterdoctor.com" />
    <meta property="og:site_name" content="GetBetterDoctor.com" />
    <meta property="og:description" content="Discover Get Better Doctor for secure, HIPAA-compliant online medical orders, consultations, and patient care solutions. Integrated with MDIntegration for reliable healthcare management." />
    <meta itemprop="image" content="https://getbetterdoctor.com/public/build/images/gbd_Logo.svg" />
    <link rel="canonical" href="https://getbetterdoctor.com" />

    <style>
        .swipper-image-treatments {
            width: 100% !important;
            height: 305px !important;
        }

        .footer-social-item {
            text-align: center;
        }
    </style>
@endsection
@section('content')
    {{-- hero section --}}

    <section class="hero">
        <div class="hero-info" style="background-color:transparent; padding:0px 30px;">
            <div class="w-layout-blockcontainer container-3 w-container">
                <h1 class="heading-h2 mb-2" style="color:#005595;">Better Doctor</h1>
                <h3 class="heading-h3 t-dark" style="font-size: 30px; color:black">Your trusted gateway to personalized, doctor-approved online treatments</h3>
                <p class="body-regular" style="font-size: 25px;margin-top:20px; line-height:30px;">We provide Safe and effective telehealth treatment online, offering discreet sexual health treatment, online hair loss treatment, prescription skincare online, and more all through virtual medical care from home.</p>
                <!-- <p class="body-regular t-white">We connect you with licensed professionals who prescribe the meds you need,
                    based on a quick, secure consultation. Take charge of your health, simply and safely, with real doctors,
                    online at last. Start your journey today!</p>
                <a role="button" href="{{ route('web.treatments') }}" class="btn btn-primary">Get Started</a> -->
            </div>
        </div>
        <div class="div-block-128">
            <img src="{{ URL::asset('images/web/hero-section/hero-1.webp') }}" alt="" class="rectangle-6245" fetchpriority="high">
            <!-- <img src="{{ URL::asset('images/web/hero-section/better-circle-2.svg') }}" alt="" class="image-10"> -->
        </div>
        <img src="{{ URL::asset('images/web/hero-section/hero-3.svg') }}" alt="" class="image-11" style="bottom:-75px; max-height:80%">
    </section>
    {{-- hero section --}}
    {{-- section2 --}}
    <section class="section-2">
        <div class="frame-1000002891" style="">
            <div class="frame-1000002832" style="">
                <div class="heading-3">Why Better Doctor?</div>
                <div class="supporting-text-2">Experience fast, reliable care through our 24/7 telemedicine services, supported by licensed medical professionals, certified online pharmacies, and trusted lab partners all protected by HIPAA-compliant online forms and a secure healthcare platform.</div>
                <a href="{{ route('web.treatments') }}" class="btn btn-primary" role="button">Explore Treatments</a>
            </div>
        </div>
        <div class="div-block-7">
            <div class="frame-1000002885">
                <div class="frame-1321314818">
                    <img src="{{ URL::asset('images/web/section-2/empathize-line.svg') }}">
                    <div class="heading">US Based Licensed Medical Professionals</div>
                    <div class="body-small"></div>
                </div>
            </div>
            <div class="frame-1000002885">
                <div class="frame-1321314818"><img src="{{ URL::asset('images/web/section-2/search-line.svg') }}">
                    <div class="heading">Easy to Use Online Visit</div>
                    <div class="body-small"></div>
                </div>
            </div>
            <div class="frame-1000002885">
                <div class="frame-1321314818"><img src="{{ URL::asset('images/web/section-2/24-hours-line.svg') }}">
                    <div class="heading">24/7 Access</div>
                    <div class="body-small"></div>
                </div>
            </div>
            <div class="frame-1000002885">
                <div class="frame-1321314818"><img src="{{ URL::asset('images/web/section-2/hearts-line.svg') }}">
                    <div class="heading">Control Your Well Being</div>
                    <div class="body-small"></div>
                </div>
            </div>
            <div class="frame-1000002885">
                <div class="frame-1321314818"><img src="{{ URL::asset('images/web/section-2/capsule-fill.svg') }}">
                    <div class="heading">Personalized Treatments</div>
                    <div class="body-small"></div>
                </div>
            </div>
            <div class="frame-1000002885">
                <div class="frame-1321314818"><img src="{{ URL::asset('images/web/section-2/award-line.svg') }}">
                    <div class="heading">Secure and Confidential HIPAA Compliant</div>
                    <div class="body-small"></div>
                </div>
            </div>
        </div>
    </section>
    {{-- section2 --}}
    {{-- section3 --}}
    <section class="section-3">
        <div class="heading-and-supporting-text">
            <div class="heading-and-badge">
                <div class="div-block-137">
                    <div class="heading-h3">Start your</div><img src="{{ URL::asset('build/images/gbd_Logo.svg') }}"
                        loading="lazy" alt="" class="image-51">
                    <div class="heading-h3">life</div>
                </div>
                <div class="body-regular">Learn how modern telehealth treatments and personalized healthcare services powered by science-based, doctor-approved care can help you level up your health.</div>
                <div class="w-layout-blockcontainer container-7 w-container">
                    <a href="{{ route('web.treatments') }}" class="btn btn-primary" type="button">See All Treatments</a>
                </div>
            </div>
            <div class="slider-arrows">
                <img src="{{ URL::asset('images/web/section-3/arrow-drop-left-line.svg') }}"
                    class="swiper-prev-btn swiper-button">
                <img src="{{ URL::asset('images/web/section-3/arrow-drop-right-line.svg') }}"
                    class="swiper-next-btn swiper-button">
            </div>
        </div>
        <div class="div-block-119">
            <div class="swiper">
                <div class="swiper-wrapper">
                    @foreach ($treatments as $treatment)
                        <a href="{{ route('web.treatments.by-slug', $treatment->slug) }}" class="swiper-slide">
                            <div class="swipper-image swipper-image-treatments" data-label="{{ $treatment->name }}">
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
        </div>
    </section>
    {{-- section3 --}}

    <section class="how-it-works">
        <div class="w-layout-blockcontainer container-10 w-container p-0">
            <div class="w-layout-blockcontainer container-12 w-container p-0">
                <div class="frame-1000002823">
                    <div class="heading-and-badge">
                        <div class="heading-h3 t-white">How it works</div>
                    </div>
                    <div class="body-regular t-white">Complete an online medical consultation by providing your symptoms, health history, and treatment goals on our secure telemedicine platform. A US-licensed healthcare professional will review your details and recommend a personalized treatment plan based on your needs. If a prescription is approved, Better Doctor will ship your FDA-approved hair loss treatment for free in discreet home delivery, right to your door through our certified online pharmacy partners</div>
                </div>
            </div>
        </div>
        <div class="w-layout-blockcontainer container-11 w-container p-0"><img
                src="{{ URL::asset('images/web/doctor-image-website-p-800.webp') }}" class="image-12"></div>
    </section>

    <section class="section-3">
        <div class="heading-and-supporting-text">
            <div class="heading-and-badge">
                <h2 class="heading-h3"><span class="color-blue">Success stories</span> from our patients</h2>
            </div>
            <div class="slider-arrows">
                <img src="{{ URL::asset('images/web/section-3/arrow-drop-left-line.svg') }}"
                    class="swiper-prev-btn swiper-button">
                <img src="{{ URL::asset('images/web/section-3/arrow-drop-right-line.svg') }}"
                    class="swiper-next-btn swiper-button">
            </div>
        </div>
        <div class="div-block-119">
            <div class="swiper">
                <div class="swiper-wrapper" style="height: 606px;">
                    <div class="swiper-slide">
                        <div class="frame-1000002870" style="height: 100%">
                            <div class="frame-1000002871">
                                <div class="frame-1000002850">
                                    <div class="suc_st-title subtitle-1">Discreet and Effective
                                    </div>
                                    <div class="suc_st-story hero-body">"After struggling in the
                                        bedroom for months, I was hesitant to talk to my doctor, and I definitely did not
                                        want
                                        to go to the pharmacy. I found Better Doctor online. Ordering was discreet and easy,
                                        and
                                        the medication arrived quickly in plain packaging. The meds worked, my confidence is
                                        back, and things are definitely more enjoyable for both me and my partner."</div>
                                </div>
                                <div class="frame-1000002818">
                                    <div class="suc_st-name subtitle-2">Connor D Allen, TX</div>
                                </div><img src="{{ URL::asset('images/web/icons/quotes.svg') }}" loading="lazy"
                                    alt="" class="image-13">
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="frame-1000002870" style="height: 100%">
                            <div class="frame-1000002871">
                                <div class="frame-1000002850">
                                    <div class="suc_st-title subtitle-1">Convenient, Great
                                        Experience</div>
                                    <div class="suc_st-story hero-body">"I had a great first
                                        experience. I love how convenient Better Doctor make women’s healthcare. I ordered
                                        the
                                        Scream Cream. It definitely enhances the sexual experience with increased
                                        sensitivity.&nbsp;&nbsp;The process was super easy and my package arrived just a
                                        couple
                                        of days later.&nbsp;&nbsp;I was worried about what the package would look like which
                                        turned out to be silly."</div>
                                </div>
                                <div class="frame-1000002818">
                                    <div class="suc_st-name subtitle-2">Janice S Chicago, IL</div>
                                </div><img src="{{ URL::asset('images/web/icons/quotes.svg') }}" loading="lazy"
                                    alt="" class="image-13">
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="frame-1000002870" style="height: 100%">
                            <div class="frame-1000002871">
                                <div class="frame-1000002850">
                                    <div class="suc_st-title subtitle-1">3-1 droplets working</div>
                                    <div class="suc_st-story hero-body">"I’ve been using the 3-1
                                        droplets for a little over 3 months, and I'm really happy with the results. My
                                        thinning
                                        has slowed down significantly and I'm starting to see some new growth!&nbsp;&nbsp;If
                                        you're looking to do something about your hair loss, I highly recommend the 3-1
                                        droplets
                                        Better Doctor is offering. They have a legitimate solution with great customer
                                        service"
                                    </div>
                                </div>
                                <div class="frame-1000002818">
                                    <div class="suc_st-name subtitle-2">Brent B, Las Vegas, NV</div>
                                </div><img src="{{ URL::asset('images/web/icons/quotes.svg') }}" loading="lazy"
                                    alt="" class="image-13">
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="frame-1000002870" style="height: 100%">
                            <div class="frame-1000002871">
                                <div class="frame-1000002850">
                                    <div class="suc_st-title subtitle-1">Discreet and Effective
                                    </div>
                                    <div class="suc_st-story hero-body">"After struggling in the
                                        bedroom for months, I was hesitant to talk to my doctor, and I definitely did not
                                        want
                                        to go to the pharmacy. I found Better Doctor online. Ordering was discreet and easy,
                                        and
                                        the medication arrived quickly in plain packaging. The meds worked, my confidence is
                                        back, and things are definitely more enjoyable for both me and my partner."
                                    </div>
                                </div>
                                <div class="frame-1000002818">
                                    <div class="suc_st-name subtitle-2">Connor D Allen, TX</div>
                                </div><img src="{{ URL::asset('images/web/icons/quotes.svg') }}" loading="lazy"
                                    alt="" class="image-13">
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="frame-1000002870" style="height: 100%">
                            <div class="frame-1000002871">
                                <div class="frame-1000002850">
                                    <div class="suc_st-title subtitle-1">Convenient, Great
                                        Experience</div>
                                    <div class="suc_st-story hero-body">"I had a great first
                                        experience. I love how convenient Better Doctor make women’s healthcare. I ordered
                                        the
                                        Scream Cream. It definitely enhances the sexual experience with increased
                                        sensitivity.&nbsp;&nbsp;The process was super easy and my package arrived just a
                                        couple
                                        of days later.&nbsp;&nbsp;I was worried about what the package would look like which
                                        turned out to be silly."</div>
                                </div>
                                <div class="frame-1000002818">
                                    <div class="suc_st-name subtitle-2">Janice S Chicago, IL</div>
                                </div><img src="{{ URL::asset('images/web/icons/quotes.svg') }}" loading="lazy"
                                    alt="" class="image-13">
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="frame-1000002870" style="height: 100%">
                            <div class="frame-1000002871">
                                <div class="frame-1000002850">
                                    <div class="suc_st-title subtitle-1">3-1 Droplets working</div>
                                    <div class="suc_st-story hero-body">"I’ve been using the 3-1
                                        droplets for a little over 3 months, and I'm really happy with the results. My
                                        thinning
                                        has slowed down significantly and I'm starting to see some new growth!&nbsp;&nbsp;If
                                        you're looking to do something about your hair loss, I highly recommend the 3-1
                                        droplets
                                        Better Doctor is offering. They have a legitimate solution with great customer
                                        service"
                                    </div>
                                </div>
                                <div class="frame-1000002818">
                                    <div class="suc_st-name subtitle-2">Brent B, Las Vegas, NV</div>
                                </div><img src="{{ URL::asset('images/web/icons/quotes.svg') }}" loading="lazy"
                                    alt="" class="image-13">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="how-it-works-2">
        <div class="frame-1321314849">
            <div class="heading-and-badge-2">
                <div class="heading-h3">Wellness for everyone</div>
            </div>
            <div class="supporting-text-5">Discover in greater detail how Better Doctor provides online wellness services and personalized digital healthcare designed to support individuals of all genders and age groups through our inclusive telehealth platform.</div>
        </div>
        <div class="div-block-5">
            <div class="cart-image">
                <img src="{{URL::asset('images/web/categories/for-men.webp')}}" alt="" class="cart-image-image">
                <h3 class="heading-h3 t-white relative">Better For Him</h3>
                <div class="div-block-6">
                    <a href="{{route('web.for-men')}}" role="button" class="btn btn-primary" type="button">Explore Treatments</a>
                </div>
            </div>
            <div class="cart-image">
                <img src="{{URL::asset('images/web/categories/for-women.webp')}}" alt="" class="cart-image-image">
                <h3 class="heading-h3 t-white relative">Better For Her</h3>
                <div class="div-block-6">
                    <div class="button-white">
                        <a href="{{route('web.for-women')}}" role="button" class="btn btn-light" type="button">Explore Treatments</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="redy-to-start">
		<div class="div-block-9">
			<div class="div-block-10">
				<h2 class="heading-h2 t-white">Ready to start <br>your BETTER tomorrow?</h2>
				<div class="body-regular t-white">Better Doctor gives you everything you need to begin your wellness journey, offering personalized treatment, expert guidance, and modern digital healthcare designed to support a healthier, better tomorrow.</div>
				<a href="{{ route('web.treatments') }}" role="button" class="btn btn-primary button-dark" style="width: fit-content">Get Started</a>
			</div>
			<div class="div-block-11"><img src="{{URL::asset('images/web/footerimage.webp')}}" loading="lazy" alt=""></div>
		</div>
	</section>

@endsection
@section('script')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "MedicalOrganization",
      "@id": "https://getbetterdoctor.com/#organization",
      "name": "GetBetterDoctor",
      "alternateName": "BetterDoctor",
      "url": "https://getbetterdoctor.com/",
      "logo": {
        "@type": "ImageObject",
        "url": "https://getbetterdoctor.com/public/build/images/gbd_Logo.svg",
        "width": "190",
        "height": "60"
      },
      "image": "https://getbetterdoctor.com/public/build/images/gbd_Logo.svg",
      "description": "GetBetterDoctor is a premium health and wellness platform specializing in natural remedies, holistic health advice, disease awareness, and professional medical insights for a healthier lifestyle.",
      "email": "support@getbetterdoctor.com",
      "telephone": "+1-888-286-8124",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "724 Deroo Loop",
        "addressLocality": "Highwood",
        "addressRegion": "IL",
        "postalCode": "60040",
        "addressCountry": "US"
      },
      "foundingDate": "2023",
      "knowsAbout": ["Natural Remedies", "Disease Prevention", "Holistic Health", "Medical Advice", "Healthy Lifestyle"],
      "contactPoint": {
        "@type": "ContactPoint",
        "telephone": "+1-888-286-8124",
        "contactType": "customer support",
        "email": "support@getbetterdoctor.com",
        "availableLanguage": "English"
      },
      "sameAs": [
        "https://www.facebook.com/getbetterdoctor1/",
        "https://www.instagram.com/get_better_doctor",
        "https://x.com/BetterDoctor",
        "https://www.tiktok.com/@betterdoctor",
        "https://www.youtube.com/@BetterDoctor",
        "https://www.pinterest.com/getbetterdoctor/",
        "https://github.com/getbetterdoctor1"
      ]
    },
    {
      "@type": "WebSite",
      "@id": "https://getbetterdoctor.com/#website",
      "url": "https://getbetterdoctor.com/",
      "name": "GetBetterDoctor",
      "description": "Your Trusted Source for Natural Healing and Professional Medical Insights.",
      "publisher": {
        "@id": "https://getbetterdoctor.com/#organization"
      },
      "inLanguage": "en-US",
      "potentialAction": {
        "@type": "SearchAction",
        "target": "https://getbetterdoctor.com/search?q={search_term_string}",
        "query-input": "required name=search_term_string"
      }
    },
    {
      "@type": "WebPage",
      "@id": "https://getbetterdoctor.com/#webpage",
      "url": "https://getbetterdoctor.com/",
      "name": "GetBetterDoctor | Expert Health Advice & Natural Remedies",
      "isPartOf": { "@id": "https://getbetterdoctor.com/#website" },
      "about": { "@id": "https://getbetterdoctor.com/#organization" },
      "description": "Explore expert-backed health tips, natural remedies, and wellness guides at GetBetterDoctor. We empower you with knowledge for a better, healthier life.",
      "breadcrumb": { "@id": "https://getbetterdoctor.com/#breadcrumb" }
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://getbetterdoctor.com/#breadcrumb",
      "itemListElement": [
        {
          "@type": "ListItem",
          "position": 1,
          "name": "Home",
          "item": "https://getbetterdoctor.com/"
        }
      ]
    }
  ]
}
</script>


    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var swiper = new Swiper('.swiper', {
                loop: true,
                navigation: {
                    nextEl: '.swiper-next-btn',
                    prevEl: '.swiper-prev-btn',
                },
                slidesPerView: 3,
                spaceBetween: 20,
                breakpoints: {
                    // when window width is >= 1200px
                    1200: {
                        slidesPerView: 3,
                        spaceBetween: 30,
                    },
                    // when window width is >= 991px
                    991: {
                        slidesPerView: 3,
                        spaceBetween: 20,
                    },
                    // when window width is >= 767px
                    767: {
                        slidesPerView: 2,
                        spaceBetween: 20,
                    },
                    // when window width is >= 660px
                    660: {
                        slidesPerView: 1,
                        spaceBetween: 20,
                    },
                    // when window width is >= 400px
                    400: {
                        slidesPerView: 1,
                        spaceBetween: 20,
                    },
                    // when window width is < 400px
                    0: {
                        slidesPerView: 1,
                        spaceBetween: 10,
                    }
                }
            });
        });
    </script>
@endsection
