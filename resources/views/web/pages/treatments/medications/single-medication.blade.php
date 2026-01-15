@extends('web.layout.master')

@php
    // URL se slug nikalein: /treatments/{slug}
    $slug = request()->segment(2);

    // Define dynamic page title, description, and canonical URL based on the slug
    switch ($slug) {
        case 'sildenafil-as-needed-tablets':
            $pageTitle = "Best Sildenafil ED Treatment | As Needed Pills";
            $pageDescription = "Get Sildenafil ED treatment (as needed) online. These tablets are effective for 4–6 hours. Consultation and discreet shipping available.";
            $canonicalUrl = "sildenafil-as-needed-tablets";
            break;

            case 'tadalafil-daily-tablets':
            $pageTitle = "Tadalafil Daily Tablets Online 24/7 ED Treatment  Better Doctor";
            $pageDescription = "Buy Tadalafil daily tablets online for long-lasting ED support. Doctor-approved treatment, discreet delivery & easy online consultation at Better Doctor.";
            $canonicalUrl = "tadalafil-daily-tablets";
            break;

        case 'tadalafil-as-needed-tablets':
            $pageTitle = "Buy Tadalafil Online | 36-Hour ED Pills | GetBetterDoctor";
            $pageDescription = "Get Tadalafil ED pills online – effective up to 36 hours. Private doctor consultation & 100% discreet delivery. Start now with Better Doctor!";
            $canonicalUrl = "tadalafil-as-needed-tablets";
            break;

        case 'fast-acting-sildenafil':
            $pageTitle = "Fast-Acting Sildenafil – Results in 15 Minutes";
            $pageDescription = "Experience fast-acting sildenafil that starts working in as little as 15 minutes. Safe, discreet, and doctor-approved treatment delivered to your doorstep.";
            $canonicalUrl = "fast-acting-sildenafil";
            break;

        case 'sildenafil-troche':
            $pageTitle = "Fast Sildenafil Troche | Works Faster | Online ED Treatment";
            $pageDescription = "Sildenafil Troches dissolve for faster action than standard pills. Treat ED quickly! Discreet online prescription and shipping available.";
            $canonicalUrl = "sildenafil-troche";
            break;

        case 'tadalafil-troche':
            $pageTitle = "Tadalafil Troche – Fast-Acting ED Relief";
            $pageDescription = "Tadalafil Troches dissolve for fast ED relief. Stays effective for up to 36 hours! Discreet online prescription and shipping.";
            $canonicalUrl = "tadalafil-troche";
            break;

        case 'scream-cream':
            $pageTitle = "Scream Cream: Enhance Female Pleasure | Discreet Online Rx";
            $pageDescription = "Scream Cream: Compounded topical cream for female pleasure & libido. Get prescribed online today! Discreet shipping available.";
            $canonicalUrl = "scream-cream";
            break;

        case 'tretinoin-cream':
            $pageTitle = "Tretinoin Cream for Acne And Anti-Aging | GetBetterDoctor";
            $pageDescription = "Tretinoin – the gold-standard retinoid for acne, wrinkles & dark spots. Consult dermatologists online & get your prescription delivered fast!";
            $canonicalUrl = "tretinoin-cream";
            break;

        default:
            $pageTitle = "Treatments"; // fallback (optional)
            $pageDescription = "Find a range of effective medications for ED, skincare, and women's health. Discreet online consultations and shipping available.";
            $canonicalUrl = "treatments";
            break;
    }
@endphp

@section('title', $pageTitle)
@section('meta_description', $pageDescription)


@section('css')
<meta name="description" content="@yield('meta_description')" />
{{-- Canonical URL --}}
<link rel="canonical" href="https://getbetterdoctor.com/medicine/{{ $canonicalUrl }}">
  <style>
    .rich-text-block-2 ul {
      margin-left: 0 !important;
      padding: 0;
      margin-bottom: .5rem;
      list-style-type: none;
      position: relative;
      padding-left: 35px !important;
    }

    .rich-text-block-2 ul > li {
      font-weight: 700;
      position: relative;
      display: flex;
      justify-content: flex-start;
      align-items: center;
    }

    .rich-text-block-2 ul > li:before {
      content: "•";
      position: absolute;
      left: -20px;
      top: 13px;
      transform: translateY(-50%);
      color: #000;
      font-size: 25px;
    }


    .standart-container .heading-h3 {
      color: var(--primary-dark);
      margin-top: 0;
      margin-bottom: 0;
      font-family: Satoshi,sans-serif;
      font-size: 40px;
      font-weight: 700;
      line-height: 130%;
    }

    .standart-container .body-regular {
      color: var(--primary-dark);
      margin-top: 0;
      font-family: Satoshi,sans-serif;
      font-size: 18px;
      font-weight: 500;
      line-height: 160%
    }

    .standart-container .flex-column {
      flex-direction: column!important
    }

    .standart-container  strong {
      font-weight: 700
    }

    .standart-container  .heading-h3 {
      color: var(--primary-dark);
      margin-top: 0;
      margin-bottom: 0;
      font-family: Satoshi,sans-serif;
      font-size: 44px;
      font-weight: 700;
      line-height: 130%
    }

    .standart-container  .heading-h3.center {
      text-align: center
    }

    .standart-container  a {
      background-color: #0000
    }

    .standart-container {
      width: 100%;
      max-width: 1280px;
      padding-left: 20px;
      padding-right: 20px;
      display: block
    }

    .standart-container.flex-column {
      flex-flow: column;
      display: flex
    }

    .standart-container.flex-column.gap-64 {
      grid-column-gap: 64px;
      grid-row-gap: 64px
    }

    .standart-container.flex-column.gap-64.justify-center {
      justify-content: flex-start;
      align-items: center
    }

    .standart-container .div-block-139 {
      justify-content: center;
      align-items: center;
      max-width: 1062px;
      display: block
    }

    .standart-container ul {
      list-style-type: disc
    }

    .standart-container .div-block-140 {
      grid-column-gap: 16px;
      grid-row-gap: 16px;
      flex-flow: column;
      display: flex
    }

    .standart-container .list-5 {
      color: var(--primary-dark);
      font-family: Satoshi,sans-serif;
      font-size: 18px;
      font-weight: 500;
      line-height: 160%;
      list-style-type: decimal
    }

    .standart-container p {
      margin-top: 0;
      margin-bottom: 10px
    }

    @media (max-width: 767px) {
      .standart-container {
        flex-wrap: wrap!important;
        display: flex!important;
        width: 100%!important
      }

      .standart-container  .list-5 {
        padding: 20px!important
      }
    }
  </style>
@endsection

@include('web.pages.treatments.css')

@section('content')
  <section class="product-hero bg-light-blue">
    <div class="product-hero-wrapper">
      <div class="product-hero-block">
        <div class="product-hero-title-wrapper full-w">
          <h1 class="heading-h2">{{ $medication->title }}</h1>
          <div id="product-hero-text" class="rich-text-block-2 w-richtext">
            {!! $medication->short_description !!}
          </div>
        </div>
      </div>
      <div class="product-hero-block">
        <img src="{{ $medication->banner_image }}" class="image-48">
      </div>
    </div>
  </section>

  <section class="standart-section">
    <div class="div-block-107">
      <div class="standart-container flex-row gap-130 pr-card">
        <div class="container-50">
          <div class="div-block-83">
            <img src="{{ $medication->image }}" class="image-40">
          </div>
          <a href="#drug-safety-facts" class="link-block-7 flex mt-2">
            <div class="text-block-46">!</div>
            <div class="text-block-47">Product safety information</div>
          </a>
        </div>
        <div class="container-50 flex-column gap-24">
          @include('web.pages.treatments.partials.single-medication-content', [
            'medication' => $medication,
          ])
        </div>
      </div>
    </div>
  </section>

  <section class="standart-sectioon padding-100 bg-light-blue position-relative">
    {!! $medication->stats !!}
  </section>

  <section id="product-about-more" class="standart-sectioon pb-100" style="background: #fff">
    <div class="standart-container pt-100">
      <div class="rich-text-block w-richtext">
        {!! $medication->full_description !!}
      </div>
    </div>
  </section>

  <section class="standart-sectioon stretch">
    <div class="div-block-97">
      <div class="div-block-99">
        <div class="heading-h3 t-white"><strong>How it works?</strong></div>
        <p class="body-regular t-white">Complete an online visit providing your symptoms, health history, and goals. A US-licensed healthcare professional will review the information provided and recommend a personalized course of treatment. If prescribed, Better Doctor will ship your treatment for free in discreet packaging, right to your door!</p>
      </div>
    </div>
    <div class="div-block-98">
      <img src="{{ URL::asset('images/web/doc-rectangle-6245.jpg') }}" alt="" class="image-45">
    </div>
  </section>

  <section class="section-10">
    <div class="div-block-38">
      <div class="div-block-39">
        <h2 class="heading-h3">Why Better Doctor?</h2>
        <p class="body-regular">We deliver a BETTER tomorrow through our innovative 24/7 telemedicine platform enabled by cutting edge certified pharmacies, certified medical professionals and lab partners.</p>
      </div>
    </div>
    <div class="div-block-7">
      <div class="frame-1000002885">
        <div class="frame-1321314818">
          <img src="{{ URL::asset('images/web/section-2/empathize-line.svg') }}" loading="lazy" alt="">
          <div class="heading">US Based Licensed Medical Professionals</div>
          <div class="body-small"></div>
        </div>
      </div>
      <div class="frame-1000002885">
        <div class="frame-1321314818">
          <img src="{{ URL::asset('images/web/section-2/search-line.svg') }}" loading="lazy" alt="">
          <div class="heading">Easy to Use Online Visit</div>
          <div class="body-small"></div>
        </div>
      </div>
      <div class="frame-1000002885">
        <div class="frame-1321314818">
          <img src="{{ URL::asset('images/web/section-2/24-hours-line.svg') }}" loading="lazy" alt="">
          <div class="heading">24/7 Access</div>
          <div class="body-small"></div>
        </div>
      </div>
      <div class="frame-1000002885">
        <div class="frame-1321314818">
          <img src="{{ URL::asset('images/web/section-2/hearts-line.svg') }}" loading="lazy" alt="">
          <div class="heading">Control Your Well Being</div>
          <div class="body-small"></div>
        </div>
      </div>
      <div class="frame-1000002885">
        <div class="frame-1321314818">
          <img src="{{ URL::asset('images/web/section-2/capsule-fill.svg') }}" loading="lazy" alt="">
          <div class="heading">Personalized Treatments</div>
          <div class="body-small"></div>
        </div>
      </div>
      <div class="frame-1000002885">
        <div class="frame-1321314818">
          <img src="{{ URL::asset('images/web/section-2/award-line.svg') }}" loading="lazy" alt="">
          <div class="heading">Secure and Confidential HIPAA Compliant</div>
          <div class="body-small"></div>
        </div>
      </div>
    </div>
  </section>

  <section class="standart-sectioon bg-light-blue">
    <div class="div-block-101">
      <h2 class="heading-h3">Frequently asked questions</h2>
      <div>
        <div class="standart-container" style="width: 931px">
          @if(!empty($medication->faqs))
            @php
              $transformedFaqs = json_decode($medication->faqs, true);
            @endphp

            @foreach($transformedFaqs as $faq)
              <div class="faq_dropdown w-faq-dropdown">
                <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                  <div class="accordeon-title"><strong>{{ $faq['title'] }}</strong></div>
                  <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                </div>
                <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none">
                  <p class="accordeon-answer">{{ $faq['details'] }}</p>
                </nav>
              </div>
            @endforeach
          @endif
        </div>
      </div>
    </div>
    <script>
      $('.faq_dropdown_toggle').on('click', function() {
        $(this).next('.faq-dropdown-list').slideToggle();
      })
    </script>
    <script></script>
  </section>

  <section id="drug-safety-facts" class="standart-sectioon margin-100">
    <div class="standart-container flex-column gap-64 justify-center">
      {!! $medication->drug_safety_info !!}
    </div>
  </section>

  <script>
      $('.drug-safty-facts--dropdown-toggle').on('click', function() {
          $(this).next('.dropdown-list').slideToggle();
      })
  </script>

  <section class="standart-sectioon margin-100">
    <div class="standart-container flex-column gap-64">
      <h2 class="heading-h3 center">Related products</h2>
      <div class="div-block-106">
        <a href="{{ route('web.treatments') }}" role="button" class="btn btn-primary">See All treatments</a>
      </div>
    </div>
  </section>

  <section class="redy-to-start">
		<div class="div-block-9">
			<div class="div-block-10">
				<h2 class="heading-h2 t-white">Ready to start <br>your BETTER tomorrow?</h2>
				<div class="body-regular t-white">Better Doctor has you covered with personalized solutions</div>
				<a href="{{ route('web.treatments') }}" role="button" class="btn btn-primary button-dark" style="width: fit-content">Get Started</a>
			</div>
			<div class="div-block-11"><img src="{{URL::asset('images/web/footerimage.jpg')}}" loading="lazy" alt=""></div>
		</div>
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