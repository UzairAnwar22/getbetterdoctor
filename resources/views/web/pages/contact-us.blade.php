@extends('web.layout.master')
@section('title', 'Contact Get Better Doctor | Speak to Healthcare Experts')
@section('css')
    <meta charset="UTF-8">
    <meta name="keywords" content="Contact Better Doctor, customer support, telemedicine assistance, healthcare queries, contact telemedicine platform, get in touch Better Doctor, personalized healthcare, certified pharmacies, trusted medical professionals, healthcare services, doctors' appointments, MDIntegration, HIPAA-compliant" />
    <meta name="description" content="Contact our US-licensed healthcare experts today for quick support with your treatment, prescriptions, or telemedicine questions." />

    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta property="og:title" content="Get in Touch with Our Healthcare Experts | Get Better Doctor" />
    <meta property="og:image" content="https://getbetterdoctor.com/public/build/images/gbd_Logo.svg" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://getbetterdoctor.com/contact-us" />
    <meta property="og:site_name" content="GetBetterDoctor.com" />
    <meta property="og:description" content="Have questions or need assistance? Contact Better Doctor to connect with our healthcare experts. We're here to provide support for all your telemedicine and treatment needs." />
    <meta itemprop="image" content="https://getbetterdoctor.com/public/build/images/gbd_Logo.svg" />
    <link rel="canonical" href="https://getbetterdoctor.com/contact-us" />
@endsection
@section('content')

    <section class="contact-us-form">
        <div class="div-block-22">
            <h1 class="heading-h2">Get In Touch</h1>
            <div class="body-regular">We’d love to hear from you. Please fill out this form.</div>
        </div>
        <div class="div-block-19">
            <div class="div-block-20">
                <div class="w-form">
                    <form id="wf-form-Contact-us" name="wf-form-Contact-us" data-name="Contact us" method="get"
                        class="contact-us-form-el" data-wf-page-id="660e823609f086d5be192676"
                        data-wf-element-id="051d9fa7-dc77-eecc-edbf-1edd6436b804" aria-label="Contact us">
                        <div class="form-wrapper-50">
                            <label for="First-name" class="form-label">First name</label>
                            <input class="form--input w-input" maxlength="256" name="First-name" data-name="First name"
                                placeholder="First name" type="text" id="First-name">
                        </div>
                        <div class="form-wrapper-50">
                            <label for="Last-name" class="form-label">Last name</label>
                            <input class="form--input w-input" maxlength="256" name="Last-name" data-name="Last name"
                                placeholder="Last name" type="text" id="Last-name">
                        </div>
                        <div class="form-wrapper-100">
                            <label for="email" class="form-label">Email</label>
                            <input class="form--input w-input" maxlength="256" name="email" data-name="Email"
                                placeholder="you@company.com" type="email" id="email" required="">
                        </div>
                        <div class="form-wrapper-100">
                            <label for="Phone" class="form-label">Phone number</label>
                            <input class="form--input w-input" maxlength="256" name="Phone" data-name="Phone"
                                placeholder="+1(555) 000-0000" type="email" id="Phone" required="">
                        </div>
                        <div class="form-wrapper-100">
                            <label for="Message" class="form-label">Message</label>
                            <textarea id="Message" name="Message" maxlength="5000" data-name="Message" placeholder="Leave us a message"
                                class="form--input w-input"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary mx-auto w-full">Send Message</button>
                    </form>
                </div>
            </div>
            <div class="div-block-126">
                <div class="div-block-21">
                    <h3 class="subtitle-1 t-white"><strong>In the meantime if you have more questions…</strong></h3>
                    <div class="body-regular t-white">Feel free to check out our FAQ and learn more</div>
                    <div><a href="/faq" class="btn btn-outline-white">Learn more</a></div>
                </div>
            </div>
        </div><img
            src="https://cdn.prod.website-files.com/6606ce35128db37846d663ab/660fa89fab60d220587a8a93_Vector%20(9).svg"
            loading="lazy" alt="" class="image-15">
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
