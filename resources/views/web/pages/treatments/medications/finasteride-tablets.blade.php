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
                    <h1 class="heading-h2">Finasteride Tablets</h1>
                    <div id="product-hero-text" class="rich-text-block-2 w-richtext">
                        <ul role="list" class="list-desc">
                            <li>Custom designed formula</li>
                            <li>Results in just 3 to 4 months</li>
                            <li>100% online, discreet free delivery</li>
                            <li>Great alternative to oral treatment</li>
                            <li>Prescription strength</li>
                        </ul>
                        <p><strong>Clinically proven, conveniently delivered</strong></p>
                    </div>
                </div>
            </div>
            <div class="product-hero-block">
                <img src="{{ URL::asset('images/web/treatments/finasterideguy-800.jpg') }}" class="image-48">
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
                <h3 class="heading-h3">The numbers will tell you that you are not alone</h3>
            </div>
            <div class="div-block-90">
                <div class="div-block-91">
                    <div class="heading-h2">35</div>
                    <div class="body-regular">By age 35, roughly two-thirds of American men will experience some noticeable
                        hair loss, and by 50, that number jumps to around 85% with significant thinning [WebMD]</div>
                </div>
                <div class="div-block-91">
                    <div class="heading-h2">53%</div>
                    <div class="body-regular">Age is a big factor. Studies show a clear increase in MPB with age. For
                        instance, one study found that moderate to extensive hair loss affected 16% of men aged 18-29, but
                        that number shot up to 53% for men between 40-49 [PubMed]</div>
                </div>
                <div class="div-block-91">
                    <div class="heading-h2">50%</div>
                    <div class="body-regular">It affects up to 50% of men by the age of 50</div>
                </div>
            </div>
        </div><img src="{{ URL::asset('images/web/Vector-3.svg') }}" loading="lazy" alt="" class="image-37">
    </section>

    <section id="product-about-more" class="standart-sectioon pb-100" style="background: #fff">
        <div class="standart-container pt-100">
            <div class="rich-text-block w-richtext">
                <p class="mb-3">Finasteride is a medication primarily used to treat male pattern baldness, also known as androgenetic alopecia. It is sold under various brand names, including Propecia and Proscar.</p>
                <p class="mb-6">Male pattern baldness is characterized by hair loss, especially at the crown and the front of the scalp. By reducing DHT levels, finasteride can slow down hair loss and, in some cases, promote hair regrowth.</p>
                <p class="mb-3">Some more facts about male pattern baldness:</p>
                <ol role="list">
                    <li>
                        <strong>Genetic Influence:</strong>
                        Male pattern baldness is largely influenced by genetics. It is inherited from one's parents and is more common in individuals with a family history of baldness.
                    </li>
                    <li>
                        <strong>Pattern of Hair Loss:</strong>
                        Male pattern baldness typically follows a specific pattern of hair loss, starting with a receding hairline and thinning at the crown of the head. Over time, the hairline may recede further, and bald patches may develop.
                    </li>
                    <li>
                        <strong>Age of Onset:</strong>
                        Male pattern baldness can begin as early as the late teenage years or early twenties, although it more commonly occurs later in life.
                    </li>
                    <li>
                        <strong>Psychological Impact:</strong>
                        Hair loss can have a significant psychological impact on men, leading to decreased self-esteem, body image issues, and even depression in some cases.
                    </li>
                    <li class="ms-5">
                        <strong>Lifestyle Factors:</strong>
                        Certain lifestyle factors, such as smoking, stress, and poor nutrition, can contribute to the progression of male pattern baldness. Maintaining a healthy lifestyle may help to mitigate some of these effects.
                    </li>
                </ol>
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
                            <div class="accordeon-title"><strong>What is Finasteride?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                            >
                            <p class="accordeon-answer"><em>Finasteride </em>is a medication used to treat
                                conditions related to the prostate gland, primarily benign prostatic hyperplasia (BPH) and
                                male pattern baldness (androgenetic alopecia).</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>How does Finasteride work?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                            >
                            <p class="accordeon-answer">Finasteride works by inhibiting the enzyme
                                5-alpha-reductase, which reduces the conversion of testosterone into dihydrotestosterone
                                (DHT). This is effective in shrinking an enlarged prostate and preventing further hair loss
                                in men.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Is Finasteride used for hair loss?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                            >
                            <p class="accordeon-answer">Yes, Finasteride is used to treat male pattern baldness
                                (androgenetic alopecia). It's marketed under the brand name Propecia for this purpose.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>How should I take Finasteride?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                            >
                            <p class="accordeon-answer">For BPH, it's usually taken as a 5 mg tablet once daily.
                                For hair loss, a 1 mg tablet (Propecia) is taken once daily. Follow your doctor's
                                instructions.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>How long does it take to see results with Finasteride for
                                    hair loss?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                            >
                            <p class="accordeon-answer">It may take several months of consistent use to see
                                noticeable improvements in hair growth. Results vary from person to person.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>What are the common side effects of Finasteride?</strong>
                            </div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                            >
                            <p class="accordeon-answer">Common side effects include decreased libido, erectile
                                dysfunction, and breast tenderness or enlargement. These side effects are generally
                                reversible upon discontinuing the medication.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Can I drink alcohol while taking Finasteride?</strong>
                            </div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                            >
                            <p class="accordeon-answer">There are no known interactions between alcohol and
                                Finasteride. However, it's essential to consume alcohol in moderation and consult with your
                                healthcare provider if you have concerns.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Can I take Finasteride with other medications?</strong>
                            </div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                            >
                            <p class="accordeon-answer">Inform your healthcare provider about all the medications
                                you are taking to ensure there are no adverse interactions, especially if you are on
                                medications for prostate or hair-related issues.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Is Finasteride safe for long-term use?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                            >
                            <p class="accordeon-answer">Finasteride can be used long-term to manage BPH and hair
                                loss, but it should be monitored by a healthcare professional for potential side effects and
                                effectiveness.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Does Finasteride cure hair loss or BPH?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                            >
                            <p class="accordeon-answer">Finasteride does not provide a permanent cure. It helps
                                manage symptoms and slow down the progression of BPH and hair loss. When you stop taking it,
                                the conditions may resume their natural course.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Can I split Finasteride tablets to lower the
                                    dosage?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                            >
                            <p class="accordeon-answer">It's generally not recommended to split tablets,
                                especially if they are coated, as this can affect the release of the active ingredient.
                                Consult with your doctor before attempting to split the tablets.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Can I use Finasteride if I have a history of prostate
                                    cancer?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                            >
                            <p class="accordeon-answer">If you have a history of prostate cancer or are concerned
                                about it, discuss the use of Finasteride with your doctor. It may affect certain prostate
                                cancer screenings.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Is Finasteride addictive?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                            >
                            <p class="accordeon-answer">No, Finasteride is not considered addictive. It does not
                                lead to physical or psychological dependence.</p>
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
            <div class="div-block-139">
                {{-- <p class="body-regular"><strong>Important safety information you should know about the active ingredients
                        in Better Doctor’s 3-1 Hair Droplets</strong></p> --}}
                <div class="dropdown faq_dropdown w-dropdown">
                    <div class="drug-safty-facts--dropdown-toggle faq_dropdown_toggle w-dropdown-toggle"
                        id="w-dropdown-toggle-180" aria-controls="w-dropdown-list-180">
                        <div class="accordeon-title"><strong>What is the FDA-approved use of finasteride?</strong></div>
                        <div class="drug-safty-facts-w-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                    </div>
                    <nav class="dropdown-list w-dropdown-list" style="display: none" id="w-dropdown-list-180">
                        <p class="accordeon-answer">Finasteride is a 5α-reductase inhibitor indicated for the treatment of male pattern hair loss (androgenetic alopecia) in men only. It is not for use in women.</p>
                    </nav>
                </div>
                <div class="dropdown faq_dropdown w-dropdown">
                    <div class="drug-safty-facts--dropdown-toggle faq_dropdown_toggle w-dropdown-toggle"
                        id="w-dropdown-toggle-181" aria-controls="w-dropdown-list-181">
                        <div class="accordeon-title"><strong>Who should not use finasteride?</strong></div>
                        <div class="drug-safty-facts-w-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                    </div>
                    <nav class="dropdown-list w-dropdown-list" style="display: none" id="w-dropdown-list-181">
                        <p class="accordeon-answer">Do not use finasteride if:</p>
                        <ul role="list" class="list-6">
                            <li>
                                <strong>You are a woman, you are pregnant, or you are trying to become pregnant.</strong>
                                Women should not take finasteride or handle crushed or broken finasteride tablets. In animal studies, finasteride caused abnormal development of genitalia in male fetuses.
                            </li>
                            <li>
                                <strong>You have a known allergic reaction to finasteride.</strong>
                            </li>
                        </ul>
                    </nav>
                </div>
                <div class="dropdown faq_dropdown w-dropdown">
                    <div class="drug-safty-facts--dropdown-toggle faq_dropdown_toggle w-dropdown-toggle"
                        id="w-dropdown-toggle-182" aria-controls="w-dropdown-list-182">
                        <div class="accordeon-title"><strong>How should I take finasteride?</strong></div>
                        <div class="drug-safty-facts-w-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                    </div>
                    <nav class="dropdown-list w-dropdown-list" style="display: none" id="w-dropdown-list-182">
                        <p class="accordeon-answer">You can take finasteride with or without food.</p>
                        <p class="accordeon-answer">In general, daily use for three months or more is necessary before improvement in hair loss is seen. If you’re not seeing a difference after three months, or you have any questions about changing or stopping the medication, reach out to your provider for guidance.</p>
                    </nav>
                </div>
                <div class="dropdown faq_dropdown w-dropdown">
                    <div class="drug-safty-facts--dropdown-toggle faq_dropdown_toggle w-dropdown-toggle"
                        id="w-dropdown-toggle-183" aria-controls="w-dropdown-list-183">
                        <div class="accordeon-title"><strong>What should I tell my provider before taking finasteride?</strong></div>
                        <div class="drug-safty-facts-w-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                    </div>
                    <nav class="dropdown-list w-dropdown-list" style="display: none" id="w-dropdown-list-183">
                        <p class="accordeon-answer"><strong><em>If you are experiencing a medical emergency, call
                                    911 or seek immediate medical attention.</em></strong></p>
                        <ul role="list" class="list-desc">
                            <li>It’s important to tell your provider all of the medications you are currently taking, including prescription, over-the-counter medications, vitamins, and herbal and dietary supplements.</li>
                            <li><strong>It’s important to share your entire medical history with your provider.</strong>In particular, tell your provider if you have a past history of:
                                <p>- Prostate cancer</p>
                                <p>- Depression</p>
                                <p>- Suicidal thoughts or behavior</p>
                            </li>
                        </ul>
                        <p class="accordeon-answer">Withholding or providing inaccurate information about your health and medical history in order to obtain treatment may result in harm, including, in some cases, death.</p>
                    </nav>
                </div>
                <div class="dropdown faq_dropdown w-dropdown">
                    <div class="drug-safty-facts--dropdown-toggle faq_dropdown_toggle w-dropdown-toggle"
                        id="w-dropdown-toggle-184" aria-controls="w-dropdown-list-184">
                        <div class="accordeon-title"><strong>What are the most serious side effects that I or a caregiver should monitor for when taking finasteride?</strong></div>
                        <div class="drug-safty-facts-w-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                    </div>
                    <nav class="dropdown-list w-dropdown-list" style="display: none" id="w-dropdown-list-184">
                        <p class="accordeon-answer"><strong>If you are experiencing a medical emergency, call 911 or seek immediate medical attention.</strong></p>
                        <ul role="list" class="list-6">
                            <li>
                                <strong>Effects on Prostate-Specific Antigen (PSA) levels:</strong>
                                Finasteride can decrease PSA levels. When checking PSA levels, let your provider know that you are taking finasteride for an accurate interpretation of the results. A PSA test is used as a screening tool for prostate cancer.
                            </li>
                            <li>
                                <strong>Increased Risk of High-Grade Prostate Cancer with 5α-Reductase Inhibitors:</strong>
                                In two studies studying 5α-reductase inhibitors for the prevention of prostate cancer, an increase in high-grade prostate cancer was found.
                            </li>
                        </ul>
                    </nav>
                </div>
                <div class="dropdown faq_dropdown w-dropdown">
                    <div class="drug-safty-facts--dropdown-toggle faq_dropdown_toggle w-dropdown-toggle"
                        id="w-dropdown-toggle-185" aria-controls="w-dropdown-list-185">
                        <div class="accordeon-title"><strong>What are the most common side effects of finasteride?</strong></div>
                        <div class="drug-safty-facts-w-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                    </div>
                    <nav class="dropdown-list w-dropdown-list" style="display: none" id="w-dropdown-list-185">
                        <p class="accordeon-answer"><strong>If you are experiencing a medical emergency, call 911 or seek immediate medical attention.</strong></p>
                        <ul role="list" class="list-6">
                            <li>
                                Decreased libido
                            </li>
                            <li>
                                Erectile dysfunction
                            </li>
                            <li>
                                Ejaculation disorder
                            </li>
                        </ul>
                    </nav>
                </div>
                <p class="body-regular pt-20 mb-10">You are encouraged to report negative side effects of prescription
                    products
                    to the FDA. Visit <a class="btn-link text-primary underline"
                        href="http://www.fda.gov/medwatch">www.fda.gov/medwatch</a> or call
                    1-800-FDA-1088.</p>
                {{-- <p class="body-regular"><strong>Important Safety Information for Topical Minoxidil</strong></p> --}}
                {{-- <div class="dropdown faq_dropdown w-dropdown">
                    <div class="drug-safty-facts--dropdown-toggle faq_dropdown_toggle w-dropdown-toggle"
                        id="w-dropdown-toggle-185" aria-controls="w-dropdown-list-185">
                        <div class="accordeon-title"><strong>What is topical minoxidil used for?</strong></div>
                        <div class="drug-safty-facts-w-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                    </div>
                    <nav class="dropdown-list w-dropdown-list" style="display: none" id="w-dropdown-list-185">
                        <p class="accordeon-answer">Your provider may recommend the use of topical minoxidil on the
                            scalp as a treatment for hair loss, in combination with topical finasteride and topical
                            tretinoin as a compounded product.</p>
                        <p class="accordeon-answer">The compounded treatment is for men only, and should not be
                            used or handled by women or children.</p>
                    </nav>
                </div>
                <div class="dropdown faq_dropdown w-dropdown">
                    <div class="drug-safty-facts--dropdown-toggle faq_dropdown_toggle w-dropdown-toggle"
                        id="w-dropdown-toggle-186" aria-controls="w-dropdown-list-186">
                        <div class="accordeon-title"><strong>Who should not use topical minoxidil?</strong></div>
                        <div class="drug-safty-facts-w-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                    </div>
                    <nav class="dropdown-list w-dropdown-list" style="display: none" id="w-dropdown-list-186">
                        <p class="accordeon-answer">Do not use topical minoxidil if:</p>
                        <ul role="list" class="list-6">
                            <li>You have a known allergic reaction to topical minoxidil.</li>
                            <li>Your scalp is red, inflamed, infected, irritated, or painful.</li>
                            <li>You are a woman. The compounded treatment is for men only, and should not be used or handled
                                by women.</li>
                        </ul>
                        <p class="accordeon-answer">Avoid getting the medication in your eyes. If this occurs,
                            rinse your eyes with large amounts of cool water. Wash your hands thoroughly after each use.</p>
                    </nav>
                </div>
                <div class="dropdown faq_dropdown w-dropdown">
                    <div class="drug-safty-facts--dropdown-toggle faq_dropdown_toggle w-dropdown-toggle"
                        id="w-dropdown-toggle-187" aria-controls="w-dropdown-list-187">
                        <div class="accordeon-title"><strong>Who should not What should I tell my provider before using
                                topical minoxidil?use topical minoxidil?</strong></div>
                        <div class="drug-safty-facts-w-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                    </div>
                    <nav class="dropdown-list w-dropdown-list" style="display: none" id="w-dropdown-list-187">
                        <ul role="list" class="list-6">
                            <li>It’s important to tell your provider all of the topical as well as oral medications you are
                                currently using, including prescription, over-the-counter medications, vitamins, and herbal
                                and dietary supplements, even if you think they are unrelated to the condition being
                                treated. Let your provider know if you are using or planning to use any other topical scalp
                                treatments.</li>
                            <li>It’s important to share your entire medical history with your provider. In particular, tell
                                your provider if you have a history of heart disease.</li>
                        </ul>
                    </nav>
                </div>
                <div class="dropdown faq_dropdown w-dropdown">
                    <div class="drug-safty-facts--dropdown-toggle faq_dropdown_toggle w-dropdown-toggle"
                        id="w-dropdown-toggle-188" aria-controls="w-dropdown-list-188">
                        <div class="accordeon-title"><strong>What are the most serious side effects that I should monitor
                                for when using topical minoxidil?</strong></div>
                        <div class="drug-safty-facts-w-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                    </div>
                    <nav class="dropdown-list w-dropdown-list" style="display: none" id="w-dropdown-list-188">
                        <p class="accordeon-answer"><strong><em>If you are experiencing a medical emergency, call
                                    911 or seek immediate medical attention.</em></strong></p>
                        <p class="accordeon-answer">These serious side effects are rare, but may occur with topical
                            minoxidil. Tell your provider if:</p>
                        <ul role="list" class="list-6">
                            <li>Chest pain, rapid heartbeat, faintness, or dizziness occurs</li>
                            <li>Sudden, unexplained weight gain occurs</li>
                            <li>Your hands or feet swell</li>
                            <li>Scalp irritation or redness occurs</li>
                            <li>Unwanted facial hair growth occurs</li>
                            <li>Inflammatory reaction with blistering occurs Withholding or providing inaccurate information
                                about your health and medical history in order to obtain treatment may result in harm,
                                including, in some cases, death.</li>
                        </ul>
                    </nav>
                </div>
                <div class="dropdown faq_dropdown w-dropdown">
                    <div class="drug-safty-facts--dropdown-toggle faq_dropdown_toggle w-dropdown-toggle"
                        id="w-dropdown-toggle-189" aria-controls="w-dropdown-list-189">
                        <div class="accordeon-title"><strong>What are the most common side effects of topical
                                minoxidil?</strong></div>
                        <div class="drug-safty-facts-w-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                    </div>
                    <nav class="dropdown-list w-dropdown-list" style="display: none" id="w-dropdown-list-189">
                        <p class="accordeon-answer">If you have any of the following symptoms on the scalp while
                            using your treatment, reach out to your provider for guidance.</p>
                        <ul role="list" class="list-6">
                            <li>Itching</li>
                            <li>Skin irritation</li>
                        </ul>
                    </nav>
                </div>
                <p class="body-regular pt-20 mb-10">You are encouraged to report negative side effects of prescription
                    products
                    to the FDA. Visit <a class="btn-link text-primary underline"
                        href="http://www.fda.gov/medwatch">www.fda.gov/medwatch</a> or call
                    1-800-FDA-1088.</p>
                <p class="body-regular"><strong>Important Safety Information for Tretinoin</strong></p>
                <div class="dropdown faq_dropdown w-dropdown">
                    <div class="drug-safty-facts--dropdown-toggle faq_dropdown_toggle w-dropdown-toggle"
                        id="w-dropdown-toggle-190" aria-controls="w-dropdown-list-190">
                        <div class="accordeon-title"><strong>What is tretinoin used for?</strong></div>
                        <div class="drug-safty-facts-w-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                    </div>
                    <nav class="dropdown-list w-dropdown-list" style="display: none" id="w-dropdown-list-190">
                        <p class="accordeon-answer">Tretinoin is a topical prescription medication that is
                            FDA-approved to treat acne and to reduce the appearance of fine lines and wrinkles and other
                            signs of photoaging on the face.</p>
                        <p class="accordeon-answer">Your provider may recommend the use of topical tretinoin on the
                            scalp as a treatment for hair loss, in combination with topical finasteride and topical
                            minoxidil as a compounded product.</p>
                        <p class="accordeon-answer">The compounded treatment is for men only, and should not be
                            used or handled by women or children.</p>
                    </nav>
                </div>
                <div class="dropdown faq_dropdown w-dropdown">
                    <div class="drug-safty-facts--dropdown-toggle faq_dropdown_toggle w-dropdown-toggle"
                        id="w-dropdown-toggle-191" aria-controls="w-dropdown-list-191">
                        <div class="accordeon-title"><strong>Who should not use tretinoin?</strong></div>
                        <div class="drug-safty-facts-w-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                    </div>
                    <nav class="dropdown-list w-dropdown-list" style="display: none" id="w-dropdown-list-191">
                        <p class="accordeon-answer">Do not use tretinoin if:</p>
                        <ul role="list" class="list-6">
                            <li>You have a known allergic reaction to tretinoin</li>
                            <li>Your scalp is red, inflamed, infected, irritated, or painful</li>
                            <li>You are a woman. The compounded treatment is for men only, and should not be used or handled
                                by women.</li>
                        </ul>
                        <p class="accordeon-answer">Avoid getting the medication in your eyes. If this occurs,
                            rinse your eyes with large amounts of cool water. Wash your hands thoroughly after each use.</p>
                    </nav>
                </div>
                <div class="dropdown faq_dropdown w-dropdown">
                    <div class="drug-safty-facts--dropdown-toggle faq_dropdown_toggle w-dropdown-toggle"
                        id="w-dropdown-toggle-192" aria-controls="w-dropdown-list-192">
                        <div class="accordeon-title"><strong>What should I tell my provider before using
                                tretinoin?</strong></div>
                        <div class="drug-safty-facts-w-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                    </div>
                    <nav class="dropdown-list w-dropdown-list" style="display: none" id="w-dropdown-list-192">
                        <ul role="list" class="list-6">
                            <li>It’s important to tell your provider all of the topical as well as oral medications you are
                                currently using, including prescription, over-the-counter medications, vitamins, and herbal
                                and dietary supplements. Tell your provider if you are using or planning to use any other
                                topical scalp treatments.</li>
                            <li>Tretinoin can make thTretinoin can make the skin on your scalp more sensitive to the sun and
                                can cause drying and peeling.e skin on your scalp more sensitive to the sun and can cause
                                drying and peeling.</li>
                            <li class="no-bullet">
                                <ul role="list" class="list-desc">
                                    <li>Using tretinoin with other topical drying agents can increase the drying effects of
                                        tretinoin.</li>
                                    <li>Some common oral medications that can make your skin more sensitive to the sun, such
                                        as certain antibiotics and blood pressure medications, might exacerbate any sun
                                        sensitivity resulting from tretinoin use.</li>
                                </ul>
                            </li>
                            <li>It’s important to share your entire medical history with your provider. In particular, tell
                                your provider if you have a history of:</li>
                            <li class="no-bullet">
                                <ul role="list" class="list-desc">
                                    <li>Eczema</li>
                                    <li>Sensitivity to the sun or are easily sunburned</li>
                                    <li>Conditions that may increase sensitivity to sunlight. These include systemic lupus
                                        erythematosus, cutaneous lupus erythematosus, albinism, and porphyria</li>
                                </ul>
                            </li>
                        </ul>
                        <p class="accordeon-answer">Withholding or providing inaccurate information about your
                            health and medical history in order to obtain treatment may result in harm, including, in some
                            cases, death.</p>
                    </nav>
                </div>
                <div class="dropdown faq_dropdown w-dropdown">
                    <div class="drug-safty-facts--dropdown-toggle faq_dropdown_toggle w-dropdown-toggle"
                        id="w-dropdown-toggle-193" aria-controls="w-dropdown-list-193">
                        <div class="accordeon-title"><strong>What are the most serious side effects that I should monitor
                                for when using tretinoin?</strong></div>
                        <div class="drug-safty-facts-w-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                    </div>
                    <nav class="dropdown-list w-dropdown-list" style="display: none" id="w-dropdown-list-193">
                        <p class="accordeon-answer"><strong><em>If you are experiencing a medical emergency, call
                                    911 or seek immediate medical attention.</em></strong></p>
                        <p class="accordeon-answer">These serious side effects are rare, but may occur with
                            tretinoin.</p>
                        <ul role="list" class="list-6">
                            <li>Skin discoloration</li>
                            <li>Inflammatory reaction with blistering</li>
                        </ul>
                    </nav>
                </div>
                <div class="dropdown faq_dropdown w-dropdown">
                    <div class="drug-safty-facts--dropdown-toggle faq_dropdown_toggle w-dropdown-toggle"
                        id="w-dropdown-toggle-194" aria-controls="w-dropdown-list-194">
                        <div class="accordeon-title"><strong>What are the most common side effects of tretinoin?</strong>
                        </div>
                        <div class="drug-safty-facts-w-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                    </div>
                    <nav class="dropdown-list w-dropdown-list" style="display: none" id="w-dropdown-list-194">
                        <p class="accordeon-answer">If you have any of the following symptoms on the scalp while
                            using your treatment, reach out to your provider for guidance. </p>
                        <ul role="list" class="list-6">
                            <li>Dryness</li>
                            <li>Itching</li>
                            <li>Burning</li>
                            <li>Redness</li>
                            <li>Peeling</li>
                        </ul>
                    </nav>
                </div>
                <p class="body-regular pt-20 mb-10">You are encouraged to report negative side effects of prescription
                    products
                    to the FDA. Visit <a class="btn-link text-primary underline"
                        href="http://www.fda.gov/medwatch">www.fda.gov/medwatch</a> or call
                    1-800-FDA-1088.</p> --}}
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
