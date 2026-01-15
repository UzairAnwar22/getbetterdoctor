@extends('web.layout.master')
@section('title', 'Men Health: ED & Hair Loss Treatment')
@section('css')
<meta name="description" content="Get proven treatments for ED, hair loss, and skin care online. Discreet prescription and shipping available right to your door." />
<link rel="canonical" href="https://getbetterdoctor.com/for-men">
@endsection
@section('content')

    <section class="section-16">
        <div class="div-block-64">
            <div class="div-block-65">
                <div class="div-block-67">
                    <h1 class="heading-h2 t-white">Transforming men's health with innovation.</h1>
                    <div class="body-regular t-white">Access proven treatments online with our practitioners.</div>
                </div>
            </div>
            <div class="div-block-66"><img src="{{ URL::asset('images/web/for-men-hero.png') }}" alt=""
                    class="image-34"></div>
        </div><img src="{{ URL::asset('images/web/Vector-4.svg') }}" loading="lazy" alt="" class="image-33">
    </section>

    <section class="treatments-section mt-40">
        <div class="treatments-listing-wrapper">
            <div class="div-block-70">
                <h2 class="treatments-listing-title">Having trouble getting or maintaining an erection? Want to last longer
                    in bed?</h2>
                <div class="treatments-listing-subtitle">Better Doctor has multiple options to fit your lifestyle</div>
                <ul role="list" class="list-4 new w-list-unstyled">
                    <li class="list-item-4 new"><img src="{{ URL::asset('images/web/vector-check.svg') }}" loading="lazy"
                            alt="" class="image-50">
                        <div class="body-regular">Fast acting lozenges/troches- <strong>Be ready in &lt;15 minutes</strong>
                        </div>
                    </li>
                    <li class="list-item-4 new"><img src="{{ URL::asset('images/web/vector-check.svg') }}" loading="lazy"
                            alt="" class="image-50">
                        <div class="body-regular">As needed tablets- <strong>Be ready in 60 minutes</strong></div>
                    </li>
                    <li class="list-item-4 new"><img src="{{ URL::asset('images/web/vector-check.svg') }}" loading="lazy"
                            alt="" class="image-50">
                        <div class="body-regular">Daily tablets- <strong>Always ready</strong></div>
                    </li>
                </ul>
            </div>
        </div>
        <div class="treatments-listing-wrapper">
            <div class="w-dyn-list">
                <div fs-cmsload-mode="load-under" fs-cmsload-element="list" role="list"
                    class="collection-list w-dyn-items">
                    <div role="listitem" class="w-dyn-item">
                        <a href="{{route('web.treatments.medicine', 'tadalafil-troche')}}">
                            <div class="cart-2">
                                <div class="div-block-56">
                                    <img src="{{ URL::asset('images/web/663ccc8fe4829e230eeb4b2a_Troche-Full-Final.png') }}" alt="" class="image-28">
                                </div>
                                <div class="cart-2-heading subtitle-1 mt-2">Tadalafil Troches</div>
                                <div class="body-small">
                                    Tadalafil is a PDE5 Inhibitor that is FDA-approved for the treatment of erectile dysfunction (ED). Once-daily Tadalafil dosing is also an option.
                                </div>
                            </div>
                        </a>
                    </div>
                    <div role="listitem" class="w-dyn-item">
                        <a href="{{route('web.treatments.medicine', 'sildenafil-troche')}}">
                            <div class="cart-2">
                                <div class="div-block-56">
                                    <img src="{{ URL::asset('images/web/663ccc8fe4829e230eeb4b2a_Troche-Full-Final.png') }}" alt="" class="image-28">
                                </div>
                                <div class="cart-2-heading subtitle-1 mt-2">Sildenafil Troches</div>
                                <div class="body-small">
                                    Sildenafil is a PDE5 Inhibitor that is FDA-approved for the treatment of erectile dysfunction (ED).
                                </div>
                            </div>
                        </a>

                    </div>
                    <div role="listitem" class="w-dyn-item">
                        <a href="{{route('web.treatments.medicine', 'sildenafil-as-needed-tablets')}}">
                            <div class="cart-2">
                                <div class="div-block-56">
                                    <img src="{{ URL::asset('images/web/663ccba47fd7ab7330c7ca3c_SIldenafil-Tablets-Final.png') }}" alt="" class="image-28">
                                </div>
                                <div class="cart-2-heading subtitle-1 mt-2">Sildenafil Tablets</div>
                                <div class="body-small">
                                    Sildenafil is a PDE5 Inhibitor that is FDA-approved for the treatment of erectile dysfunction (ED).
                                </div>
                            </div>
                        </a>
                    </div>
                    <div role="listitem" class="w-dyn-item">
                        <a href="{{route('web.treatments.medicine', 'tadalafil-as-needed-tablets')}}">
                            <div class="cart-2">
                                <div class="div-block-56">
                                    <img src="{{ URL::asset('images/web/663cccdc5b37962df28ad043_Tadalifil-Tablets-Final.png') }}" alt="" class="image-28">
                                </div>
                                <div class="cart-2-heading subtitle-1 mt-2">Tadalafil Tablets</div>
                                <div class="body-small">
                                    Tadalafil is a PDE5 Inhibitor that is FDA-approved for the treatment of erectile dysfunction (ED). Once-daily Tadalafil dosing is also an option.
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="treatments-section">
        <div class="treatments-listing-wrapper">
            <div class="div-block-73">
                <h2 class="treatments-listing-title">Losing or thinning hair?</h2>
                <div class="treatments-listing-subtitle">Don’t delay. Start treating at the first sign of hair loss</div>
            </div>
        </div>
        <div class="treatments-listing-wrapper">
            <div class="w-dyn-list">
                <div role="list" class="collection-list w-dyn-items">
                    <div role="listitem" class="w-dyn-item">
                        <a href="{{route('web.treatments.medicine', 'finasteride-tablets')}}">
                            <div class="cart-2">
                                <div class="div-block-56">
                                    <img src="{{ URL::asset('images/web/663cd37ef43cb4ba28b9ccd0_Finasteride-Tablets-Final.png') }}" alt="" class="image-28">
                                </div>
                                <div class="cart-2-heading subtitle-1 mt-2">Finasteride</div>
                                <div class="body-small">
                                Finasteride is a 5-alpha reductase inhibitor that is FDA-approved
                                for the treatment of male pattern hair loss.
                                </div>
                            </div>
                        </a>
                    </div>
                    <div role="listitem" class="w-dyn-item">
                        <a href="{{route('web.treatments.medicine', 'hair-loss-droplets')}}">
                            <div class="cart-2">
                                <div class="div-block-56">
                                    <img src="{{ URL::asset('images/web/663ccdf2fe7edc2d48be72ec_3-1-Hair-Treatment-Droplet-FInal.png') }}" alt="" class="image-28">
                                </div>
                                <div class="cart-2-heading subtitle-1 mt-2">Finasteride 0.3% /Minoxidil 6%
                                /Tretinoin 0.025%</div>
                                <div class="body-small">
                                Our droplet formula goes directly on your scalp fast. See results
                                in 3 to 4 months with this topical formula with three prescription medications.
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="treatments-section">
        <div class="treatments-listing-wrapper">
            <div class="div-block-74">
                <h2 class="treatments-listing-title">Improve how your skin looks!</h2>
                <div class="treatments-listing-subtitle">Anti-aging, reduce dark spots and wrinkles and stop acne breakouts
                </div>
            </div>
        </div>
        <div class="treatments-listing-wrapper">
            <div class="w-dyn-list">
                <div role="list" class="collection-list w-dyn-items">
                    <div role="listitem" class="w-dyn-item">
                        <a href="{{route('web.treatments.medicine', 'tretinoin-cream')}}">
                            <div class="cart-2">
                                <div class="div-block-56">
                                    <img src="{{ URL::asset('images/web/663ccd96695dd63a55cf0502_Tretinoin-Final.png') }}" alt="" class="image-28">
                                </div>
                                <div class="cart-2-heading subtitle-1 mt-2">Tretinoin</div>
                                <div class="body-small">
                                Tretinoin is the active ingredient in Retin-A and arguably the #1
                                anti-aging prescription choice world-wide.
                                </div>
                            </div>
                        </a>
                    </div>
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
            <div class="div-block-11"><img
                    src="{{URL::asset('images/web/6613a367615c3fc358078b4c_Panel.png')}}"
                    loading="lazy" alt="">
            </div>
        </div>
    </section>

@endsection
@section('script')
@endsection
