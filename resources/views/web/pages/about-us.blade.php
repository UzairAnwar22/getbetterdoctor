@extends('web.layout.master')
@section('title', 'About Better Doctor | Trusted Telemedicine for Personalized Care')
@section('css')
    <meta charset="UTF-8">
    <meta name="keywords" content="About Better Doctor, telemedicine services, personalized healthcare, certified pharmacies, trusted medical professionals, about our team, innovative healthcare solutions, patient care portal, healthcare services, doctors' appointments, prescription orders, MDIntegration, HIPAA-compliant, healthcare solutions" />
    <meta name="description" content="Better Doctor: Your trusted 24/7 telemedicine platform for sexual health and skin care. Access personalized treatment from US-licensed doctors." />

    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta property="og:title" content="About Us | Get Better Doctor | Online Medical Orders and Patient Care Portal" />
    <meta property="og:image" content="https://getbetterdoctor.com/public/build/images/gbd_Logo.svg" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://getbetterdoctor.com/about-us" />
    <meta property="og:site_name" content="GetBetterDoctor.com" />
    <meta property="og:description" content="Better Doctor is your trusted gateway to personalized, doctor-approved care. Access safe and effective treatments for sexual health, hair loss, skin care, and more through our innovative 24/7 telemedicine platform." />
    <meta itemprop="image" content="https://getbetterdoctor.com/public/build/images/gbd_Logo.svg" />
    <link rel="canonical" href="https://getbetterdoctor.com/about-us" />
@endsection
@section('content')


    <section class="hero-about-us">
        <div class="div-block-23">
            <div class="div-block-25">
                <div>ABOUT US</div>
                <h1 class="heading-h2">Our goal is to constantly be on the cutting edge of personalized healthcare</h1>
            </div>
        </div>
        <div class="div-block-24"><img
                src="https://cdn.prod.website-files.com/6606ce35128db37846d663ab/660facac39b599e54164647c_Rectangle%206245.png"
                loading="lazy" sizes="(max-width: 479px) 100vw, 35vw"
                srcset="https://cdn.prod.website-files.com/6606ce35128db37846d663ab/660facac39b599e54164647c_Rectangle%206245-p-500.png 500w, https://cdn.prod.website-files.com/6606ce35128db37846d663ab/660facac39b599e54164647c_Rectangle%206245.png 596w"
                alt="" class="image-16"></div><img
            src="https://cdn.prod.website-files.com/6606ce35128db37846d663ab/6606df62b242c3477b5281d5_Frame%201321314846.svg"
            loading="lazy" alt="" class="image-17">
    </section>

    <section class="au-better-tomorrow">
        <div class="div-block-26">
            <div class="div-block-27"><img
                    src="https://cdn.prod.website-files.com/6606ce35128db37846d663ab/66507e5cf0e48c3ae6ad1c05_happyman%20(1).jpg"
                    loading="lazy" sizes="(max-width: 479px) 92vw, (max-width: 767px) 45vw, (max-width: 991px) 46vw, 35vw"
                    srcset="https://cdn.prod.website-files.com/6606ce35128db37846d663ab/66507e5cf0e48c3ae6ad1c05_happyman%20(1)-p-500.jpg 500w, https://cdn.prod.website-files.com/6606ce35128db37846d663ab/66507e5cf0e48c3ae6ad1c05_happyman%20(1)-p-800.jpg 800w, https://cdn.prod.website-files.com/6606ce35128db37846d663ab/66507e5cf0e48c3ae6ad1c05_happyman%20(1)-p-1080.jpg 1080w, https://cdn.prod.website-files.com/6606ce35128db37846d663ab/66507e5cf0e48c3ae6ad1c05_happyman%20(1)-p-1600.jpg 1600w, https://cdn.prod.website-files.com/6606ce35128db37846d663ab/66507e5cf0e48c3ae6ad1c05_happyman%20(1)-p-2000.jpg 2000w, https://cdn.prod.website-files.com/6606ce35128db37846d663ab/66507e5cf0e48c3ae6ad1c05_happyman%20(1).jpg 3000w"
                    alt="" class="image-19"></div>
            <div class="div-block-28">
                <h2 class="heading-h3">Building a better tomorrow</h2>
                <p class="body-regular">Forget waiting rooms and endless appointments. Better Doctor empowers you to take
                    control of your health with convenient, personalized care.</p>
                <p class="body-regular">Our platform connects you with US based licensed healthcare providers who prescribe
                    safe, effective treatments tailored to your specific needs. No more wondering if it's right for you –
                    every treatment is rigorously vetted and doctor-approved for complete peace of mind. Plus, enjoy
                    discreet delivery directly to your door, ensuring absolute privacy and comfort.</p>
                <ul role="list" class="au-better-tomorrow-list">
                    <li class="au-better-tomorrow-list-item"><img
                            src="https://cdn.prod.website-files.com/6606ce35128db37846d663ab/660fb1078f9e84ddfc44e0bc_checkbox-circle-fill.svg"
                            loading="lazy" width="Auto" alt="" class="image-18">
                        <div class="text-block-9">All US based healthcare providers</div>
                    </li>
                    <li class="au-better-tomorrow-list-item"><img
                            src="https://cdn.prod.website-files.com/6606ce35128db37846d663ab/660fb1078f9e84ddfc44e0bc_checkbox-circle-fill.svg"
                            loading="lazy" width="Auto" alt="" class="image-18">
                        <div class="text-block-9">Transparent Information</div>
                    </li>
                    <li class="au-better-tomorrow-list-item"><img
                            src="https://cdn.prod.website-files.com/6606ce35128db37846d663ab/660fb1078f9e84ddfc44e0bc_checkbox-circle-fill.svg"
                            loading="lazy" width="Auto" alt="" class="image-18">
                        <div class="text-block-9">Fast Delivery</div>
                    </li>
                    <li class="au-better-tomorrow-list-item"><img
                            src="https://cdn.prod.website-files.com/6606ce35128db37846d663ab/660fb1078f9e84ddfc44e0bc_checkbox-circle-fill.svg"
                            loading="lazy" width="Auto" alt="" class="image-18">
                        <div class="text-block-9">No Doctor Visits</div>
                    </li>
                </ul>
                <div>
                    <a href="{{ route('web.treatments') }}" type="button" class="btn btn-primary">Get Started</a>
                </div>
            </div>
        </div>
    </section>

    <section class="section-7">
        <div class="div-block-31">
            <h2 class="heading-h3 center"><span class="text-span">Better Doctor:</span> Your Gateway to Personalized,<br>
                Doctor - Approved Care</h2>
            <p class="body-regular center">Created out of a simple belief that everyone deserves access to safe, effective
                and convenient healthcare delivered with privacy and respect. That’s why we created Better Doctor, a
                revolutionary platform that bridges the gap between traditional healthcare and the modern world.</p>
        </div>
    </section>

    <section class="section-8">
        <div class="div-block-32">
            <div class="div-block-34">
                <h2 class="heading-h3">What makes us different?</h2>
                <div class="au-accordeon">
                    <div class="au-accordeon-item">
                        <div class="au-accordeon-item-toggle">
                            <div class="subtitle-1 sub-mob">Doctor-Approved Treatments</div>
                            <div class="accordeon-icon"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="au-accordeon-item-list">
                            <p class="body-regular">Every treatment offered through our platform is rigorously vetted and
                                approved by licensed, certified doctors. Your well-being is our top priority, so you can
                                feel confident knowing you're receiving the best possible care.</p>
                        </nav>
                    </div>
                    <div class="au-accordeon-item">
                        <div class="au-accordeon-item-toggle">
                            <div class="subtitle-1 sub-mob">Personalized Care</div>
                            <div class="accordeon-icon"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="au-accordeon-item-list">
                            <p class="body-regular">At Better Doctor, we believe healthcare should revolve around you.
                                That's why our telehealth platform goes beyond just connecting you with any doctor. Our
                                innovative matching system uses advanced algorithms to pair you with a healthcare provider
                                specifically suited to your needs and preferences. Personalization doesn't stop there. Your
                                secure Better Doctor account puts you in control. Track your health history, manage
                                prescriptions, and login to follow up – all in one place. It's a seamless and empowering
                                healthcare experience, designed for you.</p>
                            <p class="body-regular">Beyond appointments, our website offers a wealth of educational
                                resources tailored to your unique health profile. This empowers you to take an active role
                                in managing your well-being. Welcome to private, personalized healthcare, conveniently
                                delivered at your fingertips.</p>
                        </nav>
                    </div>
                    <div class="au-accordeon-item">
                        <div class="au-accordeon-item-toggle">
                            <div class="subtitle-1 sub-mob">Conveniency &amp; Privacy</div>
                            <div class="accordeon-icon"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="au-accordeon-item-list">
                            <p class="body-regular">At Better Doctor, we understand that your health and time are valuable.
                                That's why we've designed our service with ultimate convenience in mind. Skip the waiting
                                room! Access our secure platform from the comfort of your couch, office, or anywhere with an
                                internet connection. Login in seconds, 24/7, to fit your busy life. Whether you need a quick
                                refill or have a new issue we can help with, we're here for you, whenever you need us.</p>
                            <p class="body-regular">But convenience shouldn't come at the cost of privacy. We take your
                                health information seriously. Our platform is HIPAA compliant, employing industry-leading
                                security measures to keep your data safe. We utilize end-to-end encryption to ensure all
                                communication stays confidential. You can rest assured that your personal details are
                                protected, allowing you to openly discuss your health concerns with our qualified
                                professionals.</p>
                        </nav>
                    </div>
                    <div class="au-accordeon-item">
                        <div class="au-accordeon-item-toggle">
                            <div class="subtitle-1 sub-mob">Innovation &amp; Technology</div>
                            <div class="accordeon-icon"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="au-accordeon-item-list">
                            <p class="body-regular">Better Doctor is here to revolutionize the way you experience
                                healthcare. We're a comprehensive telehealth platform that leverages technology to bring
                                exceptional care directly to you. Forget the hassle of traditional appointments – with
                                Better Doctor, you can connect with qualified healthcare professionals from the comfort and
                                privacy of your own home, 24/7</p>
                            <p class="body-regular">Our user-friendly website puts you in control of your health journey.
                                Fill out targeted questionnaires in minutes, manage your account profile, and reorder
                                essential products – all within a secure and streamlined platform. Highly trained customer
                                support representatives are available to answer any questions and ensure a smooth resolution
                                to any concerns you may have. We believe in empowering you with the tools and resources to
                                take charge of your well-being. Better Doctor: Experience healthcare the way it should be –
                                convenient, accessible, and centered around you.</p>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <div class="div-block-33"><img
                src="https://cdn.prod.website-files.com/6606ce35128db37846d663ab/662675552052e80f2076ef45_Doctor%20image%20website%20.jpg"
                loading="lazy" sizes="(max-width: 991px) 100vw, 35vw"
                srcset="https://cdn.prod.website-files.com/6606ce35128db37846d663ab/662675552052e80f2076ef45_Doctor%20image%20website%20-p-500.jpg 500w, https://cdn.prod.website-files.com/6606ce35128db37846d663ab/662675552052e80f2076ef45_Doctor%20image%20website%20-p-800.jpg 800w, https://cdn.prod.website-files.com/6606ce35128db37846d663ab/662675552052e80f2076ef45_Doctor%20image%20website%20.jpg 1024w"
                alt="" class="image-21"></div>
    </section>

    <section class="section-9">
        <div class="div-block-35">
            <div class="div-block-36">
                <h2 class="heading-h3 t-white">Join the Better Doctor Movement:</h2>
                <p class="body-regular t-white">Whether you're looking for a specific treatment or simply exploring new
                    ways to improve your health, Better Doctor is here for you. Join other like-minded individuals who are
                    already experiencing the benefits of personalized, doctor-approved care.</p>
                <p class="body-regular t-white">Schedule a free consultation today and discover your path to a healthier,
                    happier you.</p>
                <a href="{{route('web.contactUS')}}" type="button" class="btn btn-primary" style="width: fit-content">Get Started</a>
            </div>
            <div class="div-block-37"><img
                    src="https://cdn.prod.website-files.com/6606ce35128db37846d663ab/660fe1fae3a5b783216650df_Group%201321314738.svg"
                    loading="lazy" alt="" class="image-22">
                <h2 class="heading-h3">Our Mission</h2>
                <p class="body-regular">Our mission is to empower individuals to take control of their health and
                    well-being by providing accessible, affordable, and convenient doctor-approved care. We believe that
                    everyone deserves to feel their best, and we're committed to making that a reality.</p><img
                    src="https://cdn.prod.website-files.com/6606ce35128db37846d663ab/660fe32bc0f090119c9d426e_Vector%20(12).svg"
                    loading="lazy" alt="" class="image-23">
            </div>
        </div>
    </section>

    <section class="section-10">
        <div class="div-block-38">
            <div class="div-block-39">
                <h2 class="heading-h3">Why Better Doctor?</h2>
                <p class="body-regular">We deliver a BETTER tomorrow through our innovative 24/7 telemedicine platform
                    enabled by cutting edge certified pharmacies, certified medical professionals and lab partners.</p>
            </div>
        </div>
        <div class="div-block-7">
            <div class="frame-1000002885">
                <div class="frame-1321314818"><img
                        src="{{URL::asset('images/web/section-2/empathize-line.svg')}}"
                        loading="lazy" alt="">
                    <div class="heading">US Based Licensed Medical Professionals</div>
                    <div class="body-small"></div>
                </div>
            </div>
            <div class="frame-1000002885">
                <div class="frame-1321314818"><img
                        src="{{URL::asset('images/web/section-2/search-line.svg')}}"
                        loading="lazy" alt="">
                    <div class="heading">Easy to Use Online Visit</div>
                    <div class="body-small"></div>
                </div>
            </div>
            <div class="frame-1000002885">
                <div class="frame-1321314818"><img
                        src="{{URL::asset('images/web/section-2/24-hours-line.svg')}}"
                        loading="lazy" alt="">
                    <div class="heading">24/7 Access</div>
                    <div class="body-small"></div>
                </div>
            </div>
            <div class="frame-1000002885">
                <div class="frame-1321314818"><img
                        src="{{URL::asset('images/web/section-2/hearts-line.svg')}}"
                        loading="lazy" alt="">
                    <div class="heading">Control Your Well Being</div>
                    <div class="body-small"></div>
                </div>
            </div>
            <div class="frame-1000002885">
                <div class="frame-1321314818"><img
                        src="{{URL::asset('images/web/section-2/capsule-fill.svg')}}"
                        loading="lazy" alt="">
                    <div class="heading">Personalized Treatments</div>
                    <div class="body-small"></div>
                </div>
            </div>
            <div class="frame-1000002885">
                <div class="frame-1321314818"><img
                        src="{{URL::asset('images/web/section-2/award-line.svg')}}"
                        loading="lazy" alt="">
                    <div class="heading">Secure and Confidential HIPAA Compliant</div>
                    <div class="body-small"></div>
                </div>
            </div>
        </div>
    </section>

    <section class="succes-stories">
        <div class="div-block-120">
            <div class="heading-and-supporting-text-2">
                <h2 class="heading-h3"><span class="color-blue">Success stories</span> from our patients</h2>
            </div>
            <div class="div-block-121">
                <img
                src="{{URL::asset('images/web/icons/arrow-drop-left-line.svg')}}" loading="lazy" alt="" class="swiper-prev-btn-ss" tabindex="0" role="button">
                <img
                src="{{URL::asset('images/web/icons/arrow-drop-right-line.svg')}}" loading="lazy" alt="" class="swiper-next-btn-ss" tabindex="0" role="button">
            </div>
        </div>
        <div class="div-block-122">
            <div class="swiper swiper-ss swiper-initialized swiper-horizontal swiper-backface-hidden">
                <div class="swiper-wrapper">
                    <div class="swiper-slide swiper-slide-active">
                        <div class="frame-1000002870">
                            <div class="frame-1000002871">
                                <div class="frame-1000002850">
                                    <div class="suc_st-title subtitle-1">Discreet and Effective
                                    </div>
                                    <div class="suc_st-story hero-body">"After struggling in the
                                        bedroom for months, I was hesitant to talk to my doctor, and I definitely did not
                                        want to go to the pharmacy. I found Better Doctor online. Ordering was discreet and
                                        easy, and the medication arrived quickly in plain packaging. The meds worked, my
                                        confidence is back, and things are definitely more enjoyable for both me and my
                                        partner."</div>
                                </div>
                                <div class="frame-1000002818">
                                    <div class="suc_st-name subtitle-2">Connor D Allen, TX</div>
                                </div><img
                                    src="{{URL::asset('images/web/icons/quotes.svg')}}"
                                    loading="lazy" alt="" class="image-13">
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide swiper-slide-next">
                        <div class="frame-1000002870">
                            <div class="frame-1000002871">
                                <div class="frame-1000002850">
                                    <div class="suc_st-title subtitle-1">Convenient, Great
                                        Experience</div>
                                    <div class="suc_st-story hero-body">"I had a great first
                                        experience. I love how convenient Better Doctor make women’s healthcare. I ordered
                                        the Scream Cream. It definitely enhances the sexual experience with increased
                                        sensitivity. The process was super easy and my package arrived just a couple of days
                                        later. I was worried about what the package would look like which turned out to be
                                        silly."</div>
                                </div>
                                <div class="frame-1000002818">
                                    <div class="suc_st-name subtitle-2">Janice S Chicago, IL
                                    </div>
                                </div><img
                                    src="{{URL::asset('images/web/icons/quotes.svg')}}"
                                    loading="lazy" alt="" class="image-13">
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="frame-1000002870">
                            <div class="frame-1000002871">
                                <div class="frame-1000002850">
                                    <div class="suc_st-title subtitle-1">3-1 droplets working
                                    </div>
                                    <div class="suc_st-story hero-body">"I’ve been using the 3-1
                                        droplets for a little over 3 months, and I'm really happy with the results. My
                                        thinning has slowed down significantly and I'm starting to see some new growth! If
                                        you're looking to do something about your hair loss, I highly recommend the 3-1
                                        droplets Better Doctor is offering. They have a legitimate solution with great
                                        customer service"</div>
                                </div>
                                <div class="frame-1000002818">
                                    <div class="suc_st-name subtitle-2">Brent B, Las Vegas, NV
                                    </div>
                                </div><img
                                    src="{{URL::asset('images/web/icons/quotes.svg')}}"
                                    loading="lazy" alt="" class="image-13">
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="frame-1000002870">
                            <div class="frame-1000002871">
                                <div class="frame-1000002850">
                                    <div class="suc_st-title subtitle-1">Discreet and Effective
                                    </div>
                                    <div class="suc_st-story hero-body">"After struggling in the
                                        bedroom for months, I was hesitant to talk to my doctor, and I definitely did not
                                        want to go to the pharmacy. I found Better Doctor online. Ordering was discreet and
                                        easy, and the medication arrived quickly in plain packaging. The meds worked, my
                                        confidence is back, and things are definitely more enjoyable for both me and my
                                        partner."</div>
                                </div>
                                <div class="frame-1000002818">
                                    <div class="suc_st-name subtitle-2">Connor D Allen, TX</div>
                                </div><img
                                    src="{{URL::asset('images/web/icons/quotes.svg')}}"
                                    loading="lazy" alt="" class="image-13">
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="frame-1000002870">
                            <div class="frame-1000002871">
                                <div class="frame-1000002850">
                                    <div class="suc_st-title subtitle-1">Convenient, Great
                                        Experience</div>
                                    <div class="suc_st-story hero-body">"I had a great first
                                        experience. I love how convenient Better Doctor make women’s healthcare. I ordered
                                        the Scream Cream. It definitely enhances the sexual experience with increased
                                        sensitivity. The process was super easy and my package arrived just a couple of days
                                        later. I was worried about what the package would look like which turned out to be
                                        silly."</div>
                                </div>
                                <div class="frame-1000002818">
                                    <div class="suc_st-name subtitle-2">Janice S Chicago, IL
                                    </div>
                                </div><img
                                    src="{{URL::asset('images/web/icons/quotes.svg')}}"
                                    loading="lazy" alt="" class="image-13">
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="frame-1000002870">
                            <div class="frame-1000002871">
                                <div class="frame-1000002850">
                                    <div class="suc_st-title subtitle-1">3-1 Droplets working
                                    </div>
                                    <div class="suc_st-story hero-body">"I’ve been using the 3-1
                                        droplets for a little over 3 months, and I'm really happy with the results. My
                                        thinning has slowed down significantly and I'm starting to see some new growth! If
                                        you're looking to do something about your hair loss, I highly recommend the 3-1
                                        droplets Better Doctor is offering. They have a legitimate solution with great
                                        customer service"</div>
                                </div>
                                <div class="frame-1000002818">
                                    <div class="suc_st-name subtitle-2">Brent B, Las Vegas, NV
                                    </div>
                                </div><img
                                    src="{{URL::asset('images/web/icons/quotes.svg')}}"
                                    loading="lazy" alt="" class="image-13">
                            </div>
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
<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <script>
        $(function() {

            $('.au-accordeon-item-toggle').on('click', function(e) {

                e.preventDefault();
                $(this).next('.au-accordeon-item-list').slideToggle();

            })

        })
    </script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var swiper = new Swiper('.swiper', {
                    loop: true,
                    navigation: {
                        nextEl: '.swiper-next-btn-ss',
                        prevEl: '.swiper-prev-btn-ss',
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
