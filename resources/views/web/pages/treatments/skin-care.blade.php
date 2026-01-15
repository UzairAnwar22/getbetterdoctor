@extends('web.layout.master')
@section('title', 'Personalized Skin Care: Acne, Anti-Aging | Better Doctor')
@section('css')
    <meta charset="UTF-8">
    <meta name="keywords" content="Skin care treatments, Better Doctor skin care, personalized skin solutions, skin health, acne treatment, anti-aging solutions, telemedicine skin care" />
    <meta name="description" content="Personalized skin treatments for acne, fine lines, and aging. Consult certified doctors online and get Tretinoin delivered to your door." />

    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta property="og:title" content="Skin Care Treatments | Personalized Solutions for Healthy Skin | Get Better Doctor" />
    <meta property="og:image" content="https://getbetterdoctor.com/public/build/images/gbd_Logo.svg" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://getbetterdoctor.com/treatments/skin-care" />
    <meta property="og:site_name" content="GetBetterDoctor.com" />
    <meta property="og:description" content="Discover personalized skin care treatments with Better Doctor. From acne to anti-aging, we provide effective solutions backed by certified professionals via telemedicine." />
    <meta itemprop="image" content="https://getbetterdoctor.com/public/build/images/gbd_Logo.svg" />
    <link rel="canonical" href="https://getbetterdoctor.com/treatments/skin-care" />
@endsection
@section('content')


    <section class="product-hero bg-light-blue">
        <div class="product-hero-wrapper">
            <div class="product-hero-block">
                <div class="product-hero-title-wrapper full-w">
                    <h1 class="heading-h2">Looking for youthful skin again?</h1>
                    <p class="body-regular">Better Doctor has the champagne of skin creams. Clear acne in teens and adults.
                        Reduces fines lines and wrinkles. Lightens dark spots. Treats sun damage that causes rough skin.
                    </p>
                    {{-- <p class="body-regular">Customized treatments tailored to your skin type</p>
                    <ul role="list" class="list-3 gap-20 w-list-unstyled">
                        <li class="list-item-3">
                            <img src="{{ URL::asset('images/web/treatments/check-blue.svg') }}" class="image-47">
                            <div class="body-regular">
                                Fast-acting serums for immediate results
                            </div>
                        </li>
                        <li class="list-item-3">
                            <img src="{{ URL::asset('images/web/treatments/check-blue.svg') }}" class="image-47">
                            <div class="body-regular">
                                Daily moisturizers for ongoing care
                            </div>
                        </li>
                        <li class="list-item-3">
                            <img src="{{ URL::asset('images/web/treatments/check-blue.svg') }}" class="image-47">
                            <div class="body-regular">
                                Night creams for overnight rejuvenation
                            </div>
                        </li>
                    </ul> --}}
                </div>
            </div>
            <div class="product-hero-block">
                <img src="{{ URL::asset('images/web/treatments/skin-care-cover.jpg') }}" class="image-48">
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
                            @include('web.pages.treatments.partials.medication-content', [
                                'medication' => $medication,
                            ])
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
                            @include('web.pages.treatments.partials.medication-content', [
                                'medication' => $medication,
                            ])
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </section>


    <section class="standart-sectioon bg-light-blue">
        <div class="standart-container padding-100">
            <div class="div-block-134">
                <div id="w-node-cb344df3-fdca-1126-ad74-77aebd9a6364-4f9bf857" class="div-block-135">
                    <div class="heading-h3"><strong>Double-Duty Defense</strong></div>
                    <div class="w-richtext">
                        <p class="body-regular"><strong>According to the Journal of the American Academy of Dermatology
                                multiple studies have shown tretinoin can reduce inflammatory acne lesions by 50-60% and
                                non-inflammatory lesions by 25-30% within 12 weeks.</strong></p>
                    </div>
                </div>
                <div id="w-node-_97422fa1-5c5f-bbe9-3ffb-1cccde5b30c4-4f9bf857" class="div-block-135">
                    <div class="heading-h3"><strong>Collagen Boost</strong></div>
                    <div class="w-richtext">
                        <p class="body-regular"><strong>According to the Journal of Drugs in Dermatology, research suggests
                                tretinoin can increase collagen production by up to 500%. Collagen is a key protein for
                                plump, youthful skin.</strong></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="standart-sectioon padding-100">
        <div class="standart-container flex-column gap-20">
            <h2 class="heading-h2">What can I expect when using Tretinoin?</h2>
            <div class="heading-h3">How it works</div>
            <p class="body-regular">It lightens the skin, replacing older skin with newer skin. It slows the way the body
                removes skin cells that may be harmed by the sun.</p>
            <div class="heading-h3">Acne</div>
            <p class="body-regular">Tretinoin is the gold standard for treating acne, effective for both youth acne and
                adult. Tretinoin can reduce the number of and severity of acne break outs. Can be used long term
                effectively.</p>
            <p class="body-regular">How to best use. Apply at night so the medication can absorb fully. Use on cleansed
                skin. Do not apply make-up right after application. Avoid direct sunlight while using. Do not apply it
                around the nose, mouth or under the eyes. During the first 2-4 weeks you may notice increased drying of the
                skin and some irritation, this should resolve within 4 weeks. Do not use drying products such as alcohol or
                harsh soaps on your skin while using Tretinoin.</p>
            <div class="heading-h3">Don’t worry about the purge.</div>
            <p class="body-regular">This has to happen when treating acne. We understand that the first few weeks can be
                frustrating when treating acne, hang in there it is a necessary part of the process. You will notice your
                acne getting worse at first, but this will calm down and reverse.</p>
            <p class="body-regular">Why the purge; Tretinoin increased skin turnover and cell production. New skin cells
                travel from the inner layers of the epidermis up to the surface. In the long run this will give you a
                fresher appearance. In the short run this can lead to increased acne blemishes, increased dryness, skin
                peeling, redness among other things. This does not effect everyone. The purge usually resolves itself within
                few weeks then you have improving skin to look forward to.</p>
            <div class="heading-h3">I thought Tretinoin was for more than just Acne</div>
            <p class="body-regular">You're right, Tretinoin can be a powerful tool for addressing both skin damage and
                wrinkles. Here's a breakdown of its benefits</p>
            <p class="body-regular">Benefits for Skin Damage and Wrinkles:</p>
            <p class="body-regular"><strong>Cell Turnover Boost: </strong>Tretinoin excels at accelerating skin cell
                turnover. This process sheds damaged outer layers and promotes fresher, healthier cells underneath. This
                translates to:</p>
            <ul role="list" class="list-3 w-list-unstyled">
                <li class="list-item-3"><img
                        src="{{URL::asset('images/web/vector-check.svg')}}"
                        loading="lazy" alt="" class="image-47">
                    <div class="body-regular"><strong>Reduced Wrinkles: </strong>As new collagen plumps the skin, fine lines
                        and wrinkles become less noticeable.<br></div>
                </li>
                <li class="list-item-3"><img
                        src="{{URL::asset('images/web/vector-check.svg')}}"
                        loading="lazy" alt="" class="image-47">
                    <div class="body-regular"><strong>Faded Dark Spots:</strong> Increased cell turnover helps remove
                        sun-damaged pigmented cells, fading dark spots caused by sun exposure.</div>
                </li>
            </ul>
        </div>
    </section>


    <section class="standart-sectioon stretch">
        <div class="div-block-97">
            <div class="div-block-99">
                <div class="heading-h3 t-white"><strong>How it works?</strong></div>
                <p class="body-regular t-white">Complete an online visit providing your symptoms, health history, and goals.
                    A US-licensed healthcare professional will review the information provided and recommend a personalized
                    course of treatment. If prescribed, Better Doctor will ship your treatment for free in discreet
                    packaging, right to your door!</p>
            </div>
        </div>
        <div class="div-block-98"><img src="{{ URL::asset('images/web/doc-rectangle-6245.jpg') }}" alt=""
                class="image-45"></div>
    </section>

    <section class="section-10">
        <div class="div-block-38">
            <div class="div-block-39">
                <h1 class="heading-h3">Why Better Doctor?</h1>
                <p class="body-regular">We deliver a BETTER tomorrow through our innovative 24/7 telemedicine platform
                    enabled by cutting edge certified pharmacies, certified medical professionals and lab partners.</p>
            </div>
        </div>
        <div class="div-block-7">
            <div class="frame-1000002885">
                <div class="frame-1321314818"><img src="{{ URL::asset('images/web/section-2/empathize-line.svg') }}"
                        loading="lazy" alt="">
                    <div class="heading">US Based Licensed Medical Professionals</div>
                    <div class="body-small"></div>
                </div>
            </div>
            <div class="frame-1000002885">
                <div class="frame-1321314818"><img src="{{ URL::asset('images/web/section-2/search-line.svg') }}"
                        loading="lazy" alt="">
                    <div class="heading">Easy to Use Online Visit</div>
                    <div class="body-small"></div>
                </div>
            </div>
            <div class="frame-1000002885">
                <div class="frame-1321314818"><img src="{{ URL::asset('images/web/section-2/24-hours-line.svg') }}"
                        loading="lazy" alt="">
                    <div class="heading">24/7 Access</div>
                    <div class="body-small"></div>
                </div>
            </div>
            <div class="frame-1000002885">
                <div class="frame-1321314818"><img src="{{ URL::asset('images/web/section-2/hearts-line.svg') }}"
                        loading="lazy" alt="">
                    <div class="heading">Control Your Well Being</div>
                    <div class="body-small"></div>
                </div>
            </div>
            <div class="frame-1000002885">
                <div class="frame-1321314818"><img src="{{ URL::asset('images/web/section-2/capsule-fill.svg') }}"
                        loading="lazy" alt="">
                    <div class="heading">Personalized Treatments</div>
                    <div class="body-small"></div>
                </div>
            </div>
            <div class="frame-1000002885">
                <div class="frame-1321314818"><img src="{{ URL::asset('images/web/section-2/award-line.svg') }}"
                        loading="lazy" alt="">
                    <div class="heading">Secure and Confidential HIPAA Compliant</div>
                    <div class="body-small"></div>
                </div>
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
