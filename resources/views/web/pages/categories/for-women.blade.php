@extends('web.layout.master')
@section('title', 'Womens Health: Sexual Wellness & Skin Care')
@section('css')
<meta name="description" content="Get confidential women's health care online. Treatments like Scream Cream and Tretinoin prescribed and shipped discreetly." />
<link rel="canonical" href="https://getbetterdoctor.com/for-women">
@endsection
@section('content')

    <section class="section-20">
        <div class="div-block-77">
            <div class="div-block-75">
                <div class="div-block-78">
                    <h1 class="heading-h2">Women's health and personal care</h1>
                    <div class="body-regular">Access proven treatments online with our practitioners.</div>
                </div>
            </div>
            <div class="div-block-76"><img src="{{ URL::asset('images/web/6613c39ee97c793a8e456019_Rectangle-6245.png') }}"
                    alt="" class="image-35"></div>
        </div><img src="{{ URL::asset('images/web/Vector-5.svg') }}" loading="lazy" alt="" class="image-36">
    </section>

    <section class="treatments-section mt-40">
        <div class="treatments-listing-wrapper">
            <div class="div-block-82">
                <h2 class="treatments-listing-title">Have a more youthful, even complexion!</h2>
                <div class="treatments-listing-subtitle">#1 anti-aging prescription for skin worldwide. Reduce dark spots
                    and wrinkles and stop acne breakouts</div>
            </div>
        </div>
        <div class="treatments-listing-wrapper">
            <div class="w-dyn-list">
                <div role="list" class="collection-list w-dyn-items">
                    <div role="listitem" class="w-dyn-item">
                        <a href="{{route('web.treatments.medicine', 'tretinoin-cream')}}" class="cart-2">
                            <div class="cart-2">
                                <div class="div-block-56"><img
                                        src="{{ URL::asset('images/web/medicines/skin-care-tretinoin.png') }}" loading="lazy"
                                        alt="" class="image-28"></div>
                                <div><a href="{{route('web.treatments.medicine', 'tretinoin-cream')}}" class="cart-2-heading subtitle-1">Tretinoin</a>
                                    <div class="body-small">Tretinoin is the active ingredient in Retin-A and arguably the #1
                                        anti-aging prescription choice world-wide.</div>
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
            <div class="div-block-82">
                <h2 class="treatments-listing-title">Enjoy your sex life!</h2>
                <div class="treatments-listing-subtitle">Improve your intimacy with more enjoyment!</div>
            </div>
        </div>
        <div class="treatments-listing-wrapper">
            <div class="w-dyn-list">
                <div role="list" class="collection-list w-dyn-items">
                    <div role="listitem" class="w-dyn-item">
                        <a href="{{route('web.treatments.medicine', 'scream-cream')}}">
                            <div class="cart-2">
                                <div class="div-block-56"><img
                                        src="{{URL::asset('images/web/scream-cream.png')}}"
                                        loading="lazy" alt="" class="image-28"></div>
                                <div><a href="{{route('web.treatments.medicine', 'scream-cream')}}" class="cart-2-heading subtitle-1">Scream Cream</a>
                                    <div class="body-small">Scream Cream enhances female sexual satisfaction by improving ease
                                        of stimulation and increasing the intensity of orgasms.</div>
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
			<div class="div-block-11"><img src="{{URL::asset('images/web/footerimage.jpg')}}" loading="lazy" alt=""></div>
		</div>
	</section>

@endsection
@section('script')
@endsection
