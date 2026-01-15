@extends('web.layout.master')

@section('title', $medication->name)

@section('css')
    @include('web.pages.treatments.css')
@endsection

@section('content')
    <section class="product-hero bg-light-blue">
        <div class="product-hero-wrapper">
            <div class="product-hero-block">
                <div class="product-hero-title-wrapper full-w">
                    <h1 class="heading-h2">Having trouble getting or maintaining an erection? Want to last longer in bed?
                    </h1>
                    <div id="product-hero-text" class="rich-text-block-2 w-richtext">
                        <ul role="list" class="list-desc">
                            <li>FDA approved ED pills</li>
                            <li>Generic up to 95% cheaper than brand name</li>
                            <li>100% online, discreet free delivery</li>
                            <li>No waiting weeks for an appointment</li>
                        </ul>
                        <p><strong>Clinically proven, conveniently delivered</strong></p>
                    </div>
                </div>
            </div>
            <div class="product-hero-block">
                <img src="{{ URL::asset('images/web/treatments/tadalafilguy800.jpg') }}" class="image-48">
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
                <p><strong>More about Tadalafil</strong></p>
                <p>Tadalafil is a medication that is commonly known by its brand name Cialis. It belongs to the same class
                    of drugs as Sildenafil (Viagra), known as phosphodiesterase type 5 (PDE5) inhibitors. Tadalafil is
                    primarily used to treat erectile dysfunction (ED) and is also prescribed to treat another condition
                    called pulmonary arterial hypertension.</p>
                <p>Here's how Tadalafil works:</p>
                <ol role="list">
                    <li><strong>Mechanism of Action</strong>: Like sildenafil, Tadalafil works by inhibiting the enzyme
                        phosphodiesterase type 5 (PDE5). This enzyme is responsible for breaking down cyclic guanosine
                        monophosphate (cGMP), a chemical that promotes the relaxation of smooth muscles in the penis. By
                        inhibiting PDE5, tadalafil increases the levels of cGMP, leading to the relaxation of blood vessels
                        and increased blood flow to the penis, which helps men achieve and maintain an erection when
                        sexually aroused.</li>
                    <li><strong>Erectile Dysfunction</strong>: Tadalafil is prescribed to men with erectile dysfunction to
                        help them achieve and maintain an erection during sexual activity. It does not cause spontaneous
                        erections; sexual stimulation is still necessary for the medication to be effective.</li>
                </ol>
                <p>Tadalafil is available in various dosages, typically in the form of oral tablets. It has a longer
                    duration of action compared to Sildenafil, often referred to as the "weekend pill" because it can be
                    effective for up to 36 hours. As with any medication, it should be taken under the guidance of a
                    healthcare professional and may have potential side effects and interactions with other medications, so
                    it's important to consult with a healthcare provider before using Tadalafil.</p>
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
                            <div class="accordeon-title"><strong>What is Tadalafil?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none">
                            <p class="accordeon-answer">Sildenafil is a medication used to treat erectile dysfunction (ED)
                                and pulmonary arterial hypertension (PAH). It's sold under the brand name Viagra among
                                others.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>How does Tadalafil work?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none">
                            <p class="accordeon-answer">Tadalafil belongs to a class of drugs called phosphodiesterase type
                                5 (PDE5) inhibitors. It works by relaxing the muscles in the blood vessels and increasing
                                blood flow to specific areas of the body, particularly the penis, to facilitate an erection.
                            </p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>What is the recommended dosage of Tadalafil?</strong>
                            </div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none">
                            <p class="accordeon-answer">The recommended starting dose for most men with ED is 10 mg, taken
                                before sexual activity. However, dosages can vary, and your healthcare provider will
                                determine the best dose for your specific needs. For daily use to treat BPH, 5 mg is
                                typically recommended.
                            </p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>How long does Tadalafil last?</strong>
                            </div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none">
                            <p class="accordeon-answer">Tadalafil's effects can last up to 36 hours, earning it the
                                nickname "the weekend pill." This extended duration is one of its primary advantages over
                                other ED medications</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Is Tadalafil a cure for erectile dysfunction?</strong>
                            </div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none">
                            <p class="accordeon-answer">No, Tadalafil is not a cure for ED. It is a treatment that helps
                                manage the condition, allowing for improved sexual performance, but it does not address the
                                underlying causes of ED.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Are there any side effects associated with
                                    Tadalafil?</strong>
                            </div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none">
                            <p class="accordeon-answer">Yes, common side effects of Tadalafil may include headaches,
                                indigestion, muscle aches, back pain, and nasal congestion. In rare cases, it can cause more
                                serious side effects, so it's essential to consult with a healthcare professional.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Can I drink alcohol while taking Tadalafil?</strong>
                            </div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none">
                            <p class="accordeon-answer">Drinking alcohol in moderation while taking Tadalafil is generally
                                considered safe. However, excessive alcohol consumption can increase the risk of
                                experiencing side effects.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Can I take Tadalafil with other medications?</strong>
                            </div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none">
                            <p class="accordeon-answer">Tadalafil may interact with certain medications, including nitrates
                                and alpha-blockers. It's crucial to inform your healthcare provider of all the medications
                                you are taking to prevent potential interactions.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Is Tadalafil safe for everyone?</strong>
                            </div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none">
                            <p class="accordeon-answer">Tadalafil is generally safe for most men, but it may not be
                                suitable for individuals with certain medical conditions, such as heart problems. It's
                                important to consult with a healthcare professional to assess your eligibility for
                                Tadalafil.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>How do I take Tadalafil?</strong>
                            </div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none">
                            <p class="accordeon-answer">Tadalafil is typically taken orally as a tablet, with or without
                                food. Follow your healthcare provider's instructions on when and how to take it.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>How long does it take for Tadalafil to start
                                    working?</strong>
                            </div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none">
                            <p class="accordeon-answer">Tadalafil usually starts working within 30 minutes to 2 hours after
                                ingestion. However, the exact timing can vary between individuals.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Is a prescription required for Tadalafil?</strong>
                            </div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none">
                            <p class="accordeon-answer">Yes, in most countries, you need a prescription from a healthcare
                                provider to obtain Tadalafil.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Can I split Tadalafil tablets to adjust the
                                    dosage?</strong>
                            </div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none">
                            <p class="accordeon-answer">It's not recommended to split Tadalafil tablets unless your
                                healthcare provider specifically advises it. There are different dosages available, so it's
                                better to get the prescribed dose. medications and health conditions. healthcare provider
                                before doing so.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Why do I need to know my blood pressure to get an ED
                                    prescription?</strong>
                            </div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none">
                            <p class="accordeon-answer">Your blood pressure is an important part of determining whether
                                it’s safe for you to take ED medication. It can be dangerous to take ED medication if your
                                blood pressure is above or below a certain value.To complete a comprehensive medical history
                                during your online visit, you need to enter your most recent blood pressure reading within
                                the last 6 months. If you haven’t had your blood pressure taken within the last 6 months,
                                you can get a free blood pressure reading at thousands of locations across the country.
                                Enter your location into higi or Pursuant Health to find a place near you that offers free,
                                clinically verified blood pressure readings.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>How do I take my blood pressure at home?</strong>
                            </div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none">
                            <p class="accordeon-answer">If you’re measuring your blood pressure at home, make sure
                                the device has been “clinically validated.” You can purchase a device online or at your
                                local pharmacy. We recommend an upper arm cuff over a wrist or finger blood pressure
                                monitor.Before taking your blood pressure, it’s important to avoid the following factors
                                that may cause your blood pressure to temporarily rise:</p>
                            <ul role="list" class="ms-4 my-3">
                                <li>Cold temperatures</li>
                                <li>Exercise</li>
                                <li>Caffeine</li>
                                <li>Stress</li>
                                <li>Smoking</li>
                                <li>Certain medications (check the label on your device)</li>
                            </ul>
                            <p class="accordeon-answer">When you’re ready, find a quiet place and sit for 5-10
                                minutes. Make sure you’re relaxed and have recently urinated (a full bladder can affect your
                                reading). Roll up your sleeve so that your arm is bare. Apply the cuff on your upper arm and
                                following the directions on the device. Please make sure to take at least two readings.
                                Enter the higher of the two readings during your online dynamic visit.</p>
                        </nav>
                    </div>
                </div>
                {{-- <div class="standart-container" style="width: 931px">
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>What is Minoxidil and what is it used for?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer">Minoxidil is a topical medication used to treat hair loss
                                in men and women. It is available over-the-counter (OTC) and by prescription in various
                                strengths.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>How does Minoxidil work?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer">The exact way Minoxidil works to promote hair growth is
                                not fully understood. However, it is thought to stimulate blood flow to the scalp and
                                increase hair follicle size.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>How long does it take to see results with
                                    Minoxidil?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer">It can take <strong>3 months</strong> or more to see
                                visible hair growth with Minoxidil. You will need to use it consistently for at least
                                several months to see if it works for you.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>How is Minoxidil typically used?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer">Minoxidil comes in liquid or foam form and is applied
                                directly to the scalp. It is important to follow the instructions on the product label
                                carefully.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>What are the side effects of Minoxidil?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer">The most common side effects of Minoxidil are scalp
                                irritation, itching, and dryness. These side effects are usually mild and temporary. Less
                                common side effects include dizziness, lightheadedness, and unwanted hair growth on the
                                face.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Who should not use Minoxidil?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer">Minoxidil is not for everyone. You should not use it if
                                you are pregnant or breastfeeding, or if you have scalp sores or a heart condition. It is
                                important to talk to your doctor before using Minoxidil to make sure it is right for you.
                            </p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Does Minoxidil work for everyone?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer">Minoxidil is not a cure for hair loss, and it does not
                                work for everyone. It is most effective for people with mild to moderate hair loss.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Can I stop using Minoxidil once I see results?</strong>
                            </div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer">No, you will need to continue using Minoxidil to maintain
                                your hair growth. If you stop using it, you will likely start to lose hair again.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>What if I miss a dose of Minoxidil?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer">If you miss a dose of Minoxidil, just apply it as soon as
                                you remember. Don't use extra medicine to make up for the missed dose.</p>
                        </nav>
                    </div>
                </div>
                <div class="standart-container" style="width: 931px">
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle padding w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>What is Tretinoin?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer padding"><em>Tretinoin is a topical medication derived from vitamin
                                    A. It is commonly used to treat various skin conditions, such as acne, fine lines, and
                                    wrinkles.</em></p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle padding w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>How does Tretinoin work?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer padding">Tretinoin works by increasing the turnover of skin cells,
                                promoting the shedding of old, damaged skin cells and the growth of new, healthier cells. It
                                also helps to unclog pores and reduce inflammation.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle padding w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>What conditions can Tretinoin treat?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer padding">Tretinoin is primarily used to treat acne but is also
                                prescribed for skin conditions like sun-damaged skin, fine lines and wrinkles, and certain
                                types of hyperpigmentation.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle padding w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>How do I use Tretinoin?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer padding">Follow your healthcare provider's instructions carefully.
                                Usually, you apply a thin layer of Tretinoin cream or gel to the affected area before
                                bedtime. Start with a lower concentration to minimize potential side effects.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle padding w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>How long does it take to see results with
                                    Tretinoin?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer padding">It can take several weeks to months to see noticeable
                                improvements in your skin when using Tretinoin. Consistency is key, and results may vary
                                depending on the skin condition being treated.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle padding w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Are there side effects associated with Tretinoin?</strong>
                            </div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer padding">Common side effects include skin dryness, redness,
                                peeling, and increased sensitivity to the sun. These side effects often improve as your skin
                                adjusts to the medication. It's essential to use sunscreen during treatment.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle padding w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Can I use Tretinoin if I have sensitive skin?</strong>
                            </div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer padding">Tretinoin can be harsh on sensitive skin, but some
                                individuals can use it with caution. Starting with a lower concentration and using it less
                                frequently may help reduce skin irritation.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle padding w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Is Tretinoin safe during pregnancy and
                                    breastfeeding?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer padding">Tretinoin should generally be avoided during pregnancy and
                                breastfeeding due to potential risks. Consult with a healthcare provider for safer
                                alternatives.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle padding w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Can I use Tretinoin with other skincare products?</strong>
                            </div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer padding">Tretinoin can interact with certain skincare products,
                                such as products containing alpha hydroxy acids (AHAs) or beta hydroxy acids (BHAs). Consult
                                with a dermatologist to develop a compatible skincare routine.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle padding w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Is Tretinoin the same as Retinol?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer padding">Tretinoin is a prescription medication and is more potent
                                than over-the-counter retinol. While both are forms of vitamin A, Tretinoin is typically
                                more effective for treating specific skin conditions.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle padding w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Can Tretinoin be used for anti-aging purposes?</strong>
                            </div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer padding">Yes, Tretinoin is often prescribed for its anti-aging
                                properties, as it can improve the appearance of fine lines, wrinkles, and skin texture.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle padding w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>How should I store Tretinoin?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer padding">Store Tretinoin at room temperature, away from moisture
                                and sunlight. Keep it out of the reach of children.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle padding w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Can I discontinue Tretinoin once my skin
                                    improves?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer padding">You should consult with your healthcare provider before
                                discontinuing Tretinoin. They may recommend a maintenance plan to keep your skin in good
                                condition.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle padding w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Is Tretinoin suitable for all skin types?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer padding">Tretinoin may not be suitable for everyone, especially
                                those with very sensitive or severely dry skin. A dermatologist can help determine if it's
                                appropriate for your skin type.</p>
                        </nav>
                    </div>
                </div> --}}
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
                <p class="body-regular">Tadalafil, commonly known by its brand name Cialis, is a medication used to treat
                    erectile dysfunction (ED) and symptoms of benign prostatic hyperplasia (BPH). Like any medication,
                    tadalafil can potentially cause side effects in some individuals. Here are some common and less common
                    side effects associated with tadalafil:Common Side Effects:</p>
                <ul role="list" class="list-5">
                    <li><strong>Headache</strong>: This is a common side effect of tadalafil use.</li>
                    <li><strong>Indigestion</strong>: Some individuals may experience digestive issues like upset stomach,
                        acid reflux, or heartburn.</li>
                    <li><strong>Muscle Aches</strong>: Muscle pain or back pain can occur in some users.</li>
                    <li><strong>Facial Flushing</strong>: Tadalafil may lead to a flushed or red face.</li>
                    <li><strong>Nasal Congestion</strong>: It can cause a stuffy or runny nose.</li>
                    <li><strong>Dizziness</strong>: Tadalafil can cause a mild drop in blood pressure, leading to dizziness
                        in some individuals.</li>
                </ul>
                <p class="body-regular">Less Common Side Effects:</p>
                <ul role="list" class="list-5">
                    <li><strong>Vision Changes</strong>: Some people may experience changes in vision, such as blurred
                        vision or color changes. Rarely, tadalafil has been associated with more serious visual
                        disturbances.</li>
                    <li><strong>Priapism</strong>: This is a rare but serious side effect in which an erection lasts for
                        more than four hours. Priapism can be painful and requires immediate medical attention to prevent
                        long-term damage.</li>
                    <li><strong>Sudden Hearing Loss</strong>: Tadalafil has been associated with sudden hearing loss in some
                        cases, although this is rare.</li>
                    <li><strong>Allergic Reactions</strong>: Allergic reactions to tadalafil are rare but can occur.
                        Symptoms may include rash, itching, swelling, severe dizziness, or difficulty breathing.</li>
                    <li><strong>Low Blood Pressure</strong>: Tadalafil can cause a decrease in blood pressure, particularly
                        when used in combination with other medications that lower blood pressure or with alcohol.</li>
                </ul>
                <p class="body-regular">It's essential to consult a healthcare provider before using tadalafil, especially
                    if you have underlying health conditions or are taking other medications, as tadalafil can interact with
                    certain drugs and medical conditions. Additionally, it should be taken as directed by a healthcare
                    provider and should not be used without a prescription.If you experience severe or persistent side
                    effects while using tadalafil, seek medical attention immediately. Remember that the side effects
                    mentioned here are not an exhaustive list, and individual responses to the medication can vary. Always
                    discuss any concerns or unusual symptoms with your healthcare provider.</p>
                <p class="body-regular">You are encouraged to report negative side effects of prescription products to the
                    FDA. Visit <a href="http://www.fda.gov/medwatch">www.fda.gov/medwatch</a> or call 1-800-FDA-1088.</p>
            </div>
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