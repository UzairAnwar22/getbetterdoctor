@extends('web.layout.master')
@section('title', 'Fast-Acting Sildenafil – Results in 15 Minutes | GetBetterDoctor')
@section('css')
@include('web.pages.treatments.css')
@endsection
@section('content')


    <section class="product-hero bg-light-blue">
        <div class="product-hero-wrapper">
            <div class="product-hero-block">
                <div class="product-hero-title-wrapper full-w">
                    <h1 class="heading-h2">{{ $medication->name }}</h1>
                    <div id="product-hero-text" class="rich-text-block-2 w-richtext">
                        <ul role="list" class="list-desc">
                            <li>No more waiting 60 minutes for results</li>
                            <li>Seize the moment-Be spontaneous.</li>
                            <li>FDA approved </li>
                            <li>Generic up to 95% cheaper than brand name</li>
                            <li>100% online, discreet free delivery</li>
                        </ul>
                        <p><strong>Clinically proven, conveniently delivered</strong></p>
                    </div>
                </div>
            </div>
            <div class="product-hero-block">
                <img src="{{ URL::asset('images/web/treatments/erectile-dysfunction.jpg') }}" class="image-48">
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
        <div class="standart-container flex-column gap-64">
            <div class="div-block-89">
                <h3 class="heading-h3">A common issue with a critical solution</h3>
            </div>
            <div class="div-block-90">
                <div class="div-block-91">
                    <div class="heading-h2">1 in 2</div>
                    <div class="body-regular">Men experience ED at some point in their lives</div>
                </div>
                <div class="div-block-91">
                    <div class="heading-h2">94%</div>
                    <div class="body-regular">of men are satisfied with Better Doctor’s treatment.</div>
                </div>
                <div class="div-block-91">
                    <div class="heading-h2">78%</div>
                    <div class="body-regular">of men will achieve lasting erections with treatment.</div>
                </div>
            </div>
        </div><img src="{{ URL::asset('images/web/Vector-3.svg') }}" loading="lazy" alt="" class="image-37">
    </section>

    <section id="product-about-more" class="standart-sectioon pb-100" style="background: #fff">
        <div class="standart-container pt-100">
            <div class="rich-text-block w-richtext">
                <p><strong>Why Troches?</strong></p>
                <p class="mb-3">Troches, also known as lozenges or buccal tablets, are a type of medicated dosage form that is designed to be dissolved or slowly absorbed in the mouth, typically between the cheek and gum (buccal cavity). They come in the form of flat, round or oval-shaped solid tablets that are intended to dissolve or disintegrate slowly, releasing the active medication. Troches are often flavored to make them more palatable.</p>
                <p><strong>More About Sildenafil</strong></p>
                <p class="mb-6">Sildenafil is a medication that is commonly known by its brand name Viagra. It belongs to a class of drugs called phosphodiesterase type 5 (PDE5) inhibitors. Sildenafil is primarily used to treat erectile dysfunction (ED), a condition in which a man has difficulty achieving or maintaining an erection sufficient for sexual activity.</p>
                <p><strong>Here's how Sildenafil works:</strong></p>
                <ol role="list">
                    <li>
                        <strong>Mechanism of Action:</strong>
                        Sildenafil works by inhibiting the enzyme phosphodiesterase type 5. This enzyme is responsible for breaking down a chemical called cyclic guanosine monophosphate (cGMP), which plays a crucial role in the relaxation of the smooth muscles in the penis. When cGMP is broken down, the blood vessels in the penis constrict, leading to difficulty in achieving and maintaining an erection. By inhibiting PDE5, Sildenafil increases the levels of cGMP, which in turn promotes relaxation of the blood vessels and allows for increased blood flow to the penis.
                    </li>
                    <li>
                        <strong>Erectile Dysfunction:</strong>
                        Sildenafil is prescribed to men with erectile dysfunction to help them achieve and maintain an erection when sexually aroused. It does not cause spontaneous erections; sexual stimulation is still necessary for the medication to be effective.
                    </li>

                </ol>
                <p>Sildenafil is a widely recognized and prescribed medication for the treatment of erectile dysfunction. It's available in various dosages, typically in the form of oral tablets, and it should be taken under the guidance of a healthcare professional. It has been shown to be effective for many men, but it can also have potential side effects and interactions with other medications, so it's important to consult with a healthcare provider before using Sildenafil.</p>
            </div>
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

    <section class="standart-sectioon bg-light-blue">
        <div class="div-block-101">
            <h1 class="heading-h3">Frequently asked questions</h1>
            <div>
                <div class="standart-container" style="width: 931px">
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>What is Sildenafil?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer">Sildenafil is a medication used to treat erectile dysfunction (ED) and pulmonary arterial hypertension (PAH). It's sold under the brand name Viagra among others</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>How does Sildenafil work?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer">Sildenafil works by relaxing the muscles in the blood vessel walls, which increases blood flow to certain areas of the body. This improved blood flow helps men with ED achieve and sustain an erection.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>How should I take Sildenafil?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer">Typically, it's taken as needed, about 30 minutes to 1 hour before sexual activity. Follow your doctor's instructions and don't exceed the recommended dose.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>What's the recommended dosage of Sildenafil?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer">The standard dose is 50 mg, but it can vary based on your needs and health. Your doctor will determine the appropriate dosage for you.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>How long does Sildenafil last?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer">Sildenafil's effects typically last for about 4 to 6 hours. It may last longer or shorter depending on various factors, including your metabolism.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>What are the common side effects of Sildenafil?</strong>
                            </div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer">Common side effects include headache, flushing, upset stomach, nasal congestion, and vision changes. If you experience severe side effects or lasting discomfort, seek medical attention.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Can I take Sildenafil with alcohol?</strong>
                            </div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer">While it's generally safe to have a small amount of alcohol with Sildenafil, excessive alcohol consumption can reduce its effectiveness and increase the risk of side effects. Moderation is key..</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Can I take Sildenafil with other medications?</strong>
                            </div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer">Some medications, particularly nitrates used for heart conditions, can interact dangerously with Sildenafil. Always inform your doctor about all the medications you're taking to avoid potential interactions..</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Is Sildenafil safe for everyone?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer">Sildenafil may not be safe for individuals with certain health conditions like heart disease, low blood pressure, or liver/kidney problems. Your doctor will assess your medical history to determine if it's safe for you.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Is Sildenafil addictive?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer">Sildenafil is not considered addictive. It doesn't lead to physical dependence, but it may be psychologically habit-forming for some users..</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>What should I do if Sildenafil doesn't work for me?    </strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer">If Sildenafil doesn't produce the desired results, consult your doctor. They may adjust your dosage or recommend alternative treatments for ED..</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Can I split Sildenafil tablets to lower the dosage?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer">It's important to follow your doctor's prescribed dosage. Splitting tablets can affect the efficacy and safety of the medication, so consult your healthcare provider before doing so.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Is there an age limit for using Sildenafil?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer">Sildenafil is generally safe for adult men, but its use in elderly individuals should be carefully monitored due to potential interactions with other medications and health conditions. healthcare provider before doing so.</p>
                        </nav>
                    </div>
                </div>
                <div class="standart-container" style="width: 931px">
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Why do I need to know my blood pressure to get an ED prescription?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer">Your blood pressure is an important part of determining whether it’s safe for you to take ED medication. It can be dangerous to take ED medication if your blood pressure is above or below a certain value.To complete a comprehensive medical history during your online visit, you need to enter your most recent blood pressure reading within the last 6 months. If you haven’t had your blood pressure taken within the last 6 months, you can get a free blood pressure reading at thousands of locations across the country. Enter your location into higi or Pursuant Health to find a place near you that offers free, clinically verified blood pressure readings.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>How do I take my blood pressure at home?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer">If you’re measuring your blood pressure at home, make sure the device has been “clinically validated.” You can purchase a device online or at your local pharmacy. We recommend an upper arm cuff over a wrist or finger blood pressure monitor.Before taking your blood pressure, it’s important to avoid the following factors that may cause your blood pressure to temporarily rise:
                                <br>
                                <ul role="list" class="list-6">
                                    <li>Cold temperatures</li>
                                    <li>Exercise</li>
                                    <li>Caffeine</li>
                                    <li>Stress</li>
                                    <li>Smoking</li>
                                    <li>Certain medications (check the label on your device)</li>
                                </ul>
                                When you’re ready, find a quiet place and sit for 5-10 minutes. Make sure you’re relaxed and have recently urinated (a full bladder can affect your reading). Roll up your sleeve so that your arm is bare. Apply the cuff on your upper arm and following the directions on the device. Please make sure to take at least two readings. Enter the higher of the two readings during your online dynamic visit.
                            </p>
                        </nav>
                    </div>
                    
                </div>
                
            </div>
        </div>
        <script>
            $('.faq_dropdown_toggle').on('click', function() {
                console.log('here');
                $(this).next('.faq-dropdown-list').slideToggle();
            })
        </script>
        <script></script>
    </section>


    <section id="drug-safety-facts" class="standart-sectioon margin-100">
        <div class="standart-container flex-column gap-64 justify-center">
            <h2 class="heading-h3 center">Drug safety facts</h2>
            <div class="div-block-140">
                <p class="body-regular">Sildenafil, commonly known by its brand name Viagra, is a medication used to treat erectile dysfunction (ED) and pulmonary arterial hypertension. Like any medication, it can potentially cause side effects in some individuals. Here are some common and less common side effects associated with sildenafil:Common Side Effects:</p>
                <ol role="list" class="list-5 px-5">
                    <li><strong>Headache</strong>: This is one of the most common side effects of sildenafil.</li>
                    <li><strong>Flushing (Redness)</strong>: Some people may experience facial flushing or redness.</li>
                    <li><strong>Indigestion</strong>: Sildenafil can cause gastrointestinal discomfort or upset stomach.</li>
                    <li><strong>Nasal Congestion</strong>: It may lead to a stuffy or runny nose.</li>
                    <li><strong>Dizziness</strong>: Sildenafil can cause a mild drop in blood pressure, leading to dizziness in some individuals.</li>
                    <li><strong>Visual Changes</strong>: Some people may experience changes in vision, such as blurred vision or color changes. Rarely, sildenafil has been associated with more serious visual disturbances.</li>
                    <li><strong>Muscle Aches</strong>: Muscle pain or back pain may occur in some users.</li>
                </ol>
                <p class="body-regular">
                    
                    Less Common Side Effects:
                    
                </p>
                <ol role="list" class="list-5 px-5">
                    <li><strong>Priapism</strong>: This is a rare but serious side effect in which an erection lasts for more than four hours. Priapism can be painful and requires immediate medical attention to prevent long-term damage.</li>
                    <li><strong>Sudden Hearing Loss</strong>: Sildenafil has been associated with sudden hearing loss in some cases, although this is rare.</li>
                    <li><strong>Allergic Reactions</strong>: Allergic reactions to sildenafil are rare but can occur. Symptoms may include rash, itching, swelling, severe dizziness, or difficulty breathing.</li>
                </ol>
                <p class="body-regular">It's essential to consult a healthcare provider before using sildenafil, especially if you have underlying health conditions or are taking other medications, as sildenafil can interact with certain drugs and medical conditions. Additionally, it should be taken as directed by a healthcare provider and should not be used without a prescription.If you experience severe or persistent side effects while using sildenafil, seek medical attention immediately. Remember that the side effects mentioned here are not an exhaustive list, and individual responses to the medication can vary. Always discuss any concerns or unusual symptoms with your healthcare provider.</p>
                <p class="body-regular">You are encouraged to report negative side effects of prescription products to the FDA. Visit <a href="http://www.fda.gov/medwatch" class="underline blue">www.fda.gov/medwatch</a> or call 1-800-FDA-1088.</p>
            </div>
        </div>
    </section>
    <script>
        $('.drug-safty-facts--dropdown-toggle').on('click', function() {
            $(this).next('.dropdown-list').slideToggle();
        })
    </script>
    <style>
        .div-block-105 {
            grid-column-gap: 16px;
            grid-row-gap: 16px;
            grid-template-rows: auto;
            grid-template-columns: 1fr 1fr 1fr;
            grid-auto-columns: 1fr;
            display: grid;
        }
    </style>

    <section class="standart-sectioon margin-100">
        <div class="standart-container flex-column gap-64">
            <h2 class="heading-h3 center">Related products</h2>
            <div class="div-block-105">
                <div id="" class="cart-2">
                    <div class="div-block-56">
                    <img src="{{ URL::asset('images/web/medicines/ed-sildenafil-as-needed-tablets.png') }}" loading="lazy" alt="" sizes="100vw" srcset="" class="image-28">
                    </div>
                    <div><a href="" class="cart-2-heading subtitle-1">Sildenafil Tables</a>
                        <div class="body-small">Sildenafil is a PDE5 Inhibitor that is FDA-approved for the treatment of erectile dysfunction (ED)</div>
                    </div>
                </div>
                <div id="w-node-_14920f2e-96f3-89b3-edf3-e9fb0c46ab96-0c46ab96" class="cart-2">
                    <div class="div-block-56">
                        <img src="{{ URL::asset('images/web/medicines/ed-tadalafil-as-needed-tablets.png') }}"
                         loading="lazy" alt="" sizes="100vw" srcset="" class="image-28">
                    </div>
                    <div><a href="" class="cart-2-heading subtitle-1">Tadalafil Tables</a>
                        <div class="body-small">Tadalafil is a PDE5 Inhibitor that is FDA-approved for the treatment of erectile dysfunction (ED). Once-daily Tadalafil dosing is also an option.</div>
                    </div>
                </div>
                <div id="w-node-_14920f2e-96f3-89b3-edf3-e9fb0c46ab96-0c46ab96" class="cart-2">
                    <div class="div-block-56">
                         <img src="{{ URL::asset('images/web/medicines/ed-sildenafil-troche.png') }}" loading="lazy" alt="" sizes="100vw" srcset="" class="image-28">
                    </div>
                    <div><a href="" class="cart-2-heading subtitle-1">Tadalafil Troches</a>
                        <div class="body-small">Tadalafil is a PDE5 Inhibitor that is FDA-approved for the treatment of erectile dysfunction (ED).  Troches work in as fast as 15 minutes and last 24 hours.  No more planning ahead.</div>
                    </div>
                </div>
            </div>
     
                                

            
            <div class="div-block-106">
                <a href="{{ route('web.treatments') }}" role="button" class="btn btn-primary">
                    See All treatments
                </a>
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
