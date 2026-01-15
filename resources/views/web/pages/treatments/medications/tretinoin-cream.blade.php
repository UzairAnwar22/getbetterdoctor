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
                    <h1 class="heading-h2">{{ $medication->name }}</h1>
                    <div id="product-hero-text" class="rich-text-block-2 w-richtext">
                        <ul role="list" class="hero-list">
                            <li class="hero-list-item"><img
                                    src="{{URL::asset('images/web/vector-check.svg')}}"
                                    loading="lazy" alt="">
                                <div class="text-block-30">The gold standard for acne treatment</div>
                            </li>
                            <li class="hero-list-item"><img
                                    src="{{URL::asset('images/web/vector-check.svg')}}"
                                    loading="lazy" alt="">
                                <div class="text-block-30">Reduce wrinkles and dark spots</div>
                            </li>
                            <li class="hero-list-item"><img
                                    src="{{URL::asset('images/web/vector-check.svg')}}"
                                    loading="lazy" alt="">
                                <div class="text-block-30">100% online, discreet free delivery</div>
                            </li>
                            <li class="hero-list-item"><img
                                    src="{{URL::asset('images/web/vector-check.svg')}}"
                                    loading="lazy" alt="">
                                <div class="text-block-30">Multiple prescription strengths available</div>
                            </li>
                            <li class="hero-list-item"><img
                                    src="{{URL::asset('images/web/vector-check.svg')}}"
                                    loading="lazy" alt="">
                                <div class="text-block-30">Easy refills</div>
                            </li>
                        </ul>
                        <p><strong>Clinically proven, conveniently delivered</strong></p>
                    </div>
                </div>
            </div>
            <div class="product-hero-block">
                <img src="{{ URL::asset('images/web/treatments/skin-care.jpg') }}" class="image-48">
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

    <section class="standart-sectioon bg-light-blue">
        <div class="standart-container padding-100">
            <ul role="list" class="list-3">
                <li class="list-item-3"><img src="https://cdn.prod.website-files.com/6606ce35128db37846d663ab/660fff93c0f99998544597ec_Vector%20(13).svg" loading="lazy" alt="" class="image-47">
                    <div class="body-regular"><strong>Double-Duty Defense:</strong> According to the Journal of the American Academy of Dermatology multiple studies have shown tretinoin can <strong>reduce inflammatory acne lesions by 50-60%</strong> and <strong>non-inflammatory lesions by 25-30%</strong> within 12 weeks.</div>
                </li>
                <li class="list-item-3"><img src="https://cdn.prod.website-files.com/6606ce35128db37846d663ab/660fff93c0f99998544597ec_Vector%20(13).svg" loading="lazy" alt="" class="image-47">
                    <div class="body-regular"><strong>Collagen Boost:</strong> According to the Journal of Drugs in Dermatology, research suggests tretinoin can <strong>increase collagen production by up to 500%</strong>. Collagen is a key protein for plump, youthful skin.</div>
                </li>
            </ul>
        </div>
    </section>

    <section id="product-about-more" class="standart-sectioon mb-5">
        <div class="standart-container pt-100">
            <div class="rich-text-block w-richtext">
                <p>Tretinoin is a prescription medication applied topically (to the skin) that treats two main concerns: acne and damaged skin.</p>
                <ul role="list" class="list-3">
                <li class="list-item-3">
                    <div class="body-regular"><strong>Acne:</strong>Tretinoin is a retinoid that helps to unclog pores, reduce inflammation, and prevent new acne from forming. It can also help fade acne scars and hyperpigmentation.</div>
                </li>
                <li class="list-item-3">
                    <div class="body-regular"><strong>Anti-aging:</strong>Tretinoin is also used to treat signs of aging, such as fine lines, wrinkles, and sun damage. It works by increasing cell turnover and stimulating collagen production, resulting in smoother, firmer skin.</div>
                </li>
            </ul>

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
                            <div class="accordeon-title"><strong>What is Tretinoin?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer">Tretinoin is a topical medication derived from vitamin A. It is commonly used to treat various skin conditions, such as acne, fine lines, and wrinkles..</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>How does Tretinoin work?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer">Tretinoin works by increasing the turnover of skin cells, promoting the shedding of old, damaged skin cells and the growth of new, healthier cells. It also helps to unclog pores and reduce inflammation.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>What conditions can Tretinoin treat?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer">Tretinoin is primarily used to treat acne but is also prescribed for skin conditions like sun-damaged skin, fine lines and wrinkles, and certain types of hyperpigmentation.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>How do I use Tretinoin?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer">Follow your healthcare provider's instructions carefully. Usually, you apply a thin layer of Tretinoin cream or gel to the affected area before bedtime. Start with a lower concentration to minimize potential side effects.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>How long does it take to see results with Tretinoin?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer">It can take several weeks to months to see noticeable improvements in your skin when using Tretinoin. Consistency is key, and results may vary depending on the skin condition being treated.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Are there side effects associated with Tretinoin?</strong>
                            </div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer">Common side effects include skin dryness, redness, peeling, and increased sensitivity to the sun. These side effects often improve as your skin adjusts to the medication. It's essential to use sunscreen during treatment.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Can I use Tretinoin if I have sensitive skin?</strong>
                            </div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer">Tretinoin can be harsh on sensitive skin, but some individuals can use it with caution. Starting with a lower concentration and using it less frequently may help reduce skin irritation.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Is Tretinoin safe during pregnancy and breastfeeding?</strong>
                            </div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer">Tretinoin should generally be avoided during pregnancy and breastfeeding due to potential risks. Consult with a healthcare provider for safer alternatives.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Can I use Tretinoin with other skincare products?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer">Tretinoin can interact with certain skincare products, such as products containing alpha hydroxy acids (AHAs) or beta hydroxy acids (BHAs). Consult with a dermatologist to develop a compatible skincare routine.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Is Tretinoin the same as Retinol?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer">Tretinoin is a prescription medication and is more potent than over-the-counter retinol. While both are forms of vitamin A, Tretinoin is typically more effective for treating specific skin conditions.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>How should I store Tretinoin?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer">Store Tretinoin at room temperature, away from moisture and sunlight. Keep it out of the reach of children.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Can I discontinue Tretinoin once my skin improves?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer">You should consult with your healthcare provider before discontinuing Tretinoin. They may recommend a maintenance plan to keep your skin in good condition.</p>
                        </nav>
                    </div>
                    <div class="faq_dropdown w-faq-dropdown">
                        <div class="faq_dropdown_toggle w-faq-dropdown-toggle">
                            <div class="accordeon-title"><strong>Is Tretinoin suitable for all skin types?</strong></div>
                            <div class="w-faq-icon-dropdown-toggle"><i class="ri-arrow-down-s-line"></i></div>
                        </div>
                        <nav class="faq-dropdown-list w-faq-dropdown-list" style="display: none"
                        >
                            <p class="accordeon-answer">Tretinoin may not be suitable for everyone, especially those with very sensitive or severely dry skin. A dermatologist can help determine if it's appropriate for your skin type.</p>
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
            <p  class="body-regular pt-20 mb-10">Tretinoin is a topical medication derived from vitamin A that is used for various dermatological purposes, including the treatment of acne and the reduction of signs of aging. It can be effective, but it may also cause side effects, particularly when you first start using it. Common side effects of tretinoin may include:</p>

                <ul role="list" class="list-6">
                    <li class="list-item-3">
                        <div class="body-regular"><strong>Skin Irritation: </strong>Tretinoin often causes redness, dryness, and peeling of the skin, especially in the first few weeks of use. This is a common side effect and is often referred to as the "tretinoin purge." It's usually temporary and can be managed by using a gentle cleanser and moisturizer and reducing the frequency of tretinoin application.</div>
                    </li>
                    <li class="list-item-3">
                        <div class="body-regular"><strong>Sensitivity to Sun: </strong>Tretinoin can make your skin more sensitive to the sun, increasing the risk of sunburn. It's crucial to use sunscreen and avoid prolonged sun exposure while using tretinoin.</div>
                    </li>
                    <li class="list-item-3">
                        <div class="body-regular"><strong>Burning or Stinging: </strong>Some individuals may experience a burning or stinging sensation on the skin when applying tretinoin.</div>
                    </li>
                    <li class="list-item-3">
                        <div class="body-regular"><strong>Itchiness</strong>Tretinoin can cause itchiness in some cases.</div>
                    </li>
                    <li class="list-item-3">
                        <div class="body-regular"><strong>Peeling and Flaking: </strong>As part of the skin irritation, peeling and flaking can occur, particularly in the areas where you apply tretinoin.</div>
                    </li>
                    <li class="list-item-3">
                        <div class="body-regular"><strong>Increased Acne or Breakouts:</strong>During the initial stages of treatment, you may experience an increase in acne lesions before you see improvement. This is part of the skin purging process, and it can be frustrating but is typically temporary.</div>
                    </li>
                    <li class="list-item-3">
                        <div class="body-regular"><strong>Dryness:</strong>Tretinoin can dry out the skin, which is why using a good moisturizer is recommended.</div>
                    </li>
                    <li class="list-item-3">
                        <div class="body-regular"><strong>Redness:</strong>Skin redness or erythema is a common side effect, especially during the initial weeks of treatment.</div>
                    </li>
                </ul>
                <p class="body-regular pt-20 mb-10">
                    It's important to note that these side effects are often temporary and tend to improve as your skin adjusts to the medication. To minimize discomfort and manage side effects while using tretinoin, you can:
                </p>
                <ul role="list" class="list-6">
                    <li class="list-item-3">
                        <div class="body-regular">Start with a lower strength tretinoin and gradually increase it if needed.</div>
                    </li>
                    <li class="list-item-3">
                        <div class="body-regular">Use a gentle, non-abrasive cleanser and a moisturizer suitable for your skin type.</div>
                    </li>
                    <li class="list-item-3">
                        <div class="body-regular">Apply tretinoin at night to reduce sun sensitivity.</div>
                    </li>
                    <li class="list-item-3">
                        <div class="body-regular">Apply tretinoin at nUse sunscreen with at least SPF 30 daily.ight to reduce sun sensitivity.</div>
                    </li>
                    <li class="list-item-3">
                        <div class="body-regular">Avoid using harsh or abrasive skincare products while using tretinoin.</div>
                    </li>

                </ul>

                <p class="body-regular pt-20 mb-10">If you experience severe or persistent side effects, or if you have concerns about using tretinoin, it's essential to consult with a dermatologist or healthcare provider. They can provide guidance on managing side effects, adjusting your treatment, or exploring alternative skincare options.</p>

                <p class="body-regular pt-20 mb-10">You are encouraged to report negative side effects of prescription products to the FDA. Visit <a class="btn-link text-primary underline"
                        href="http://www.fda.gov/medwatch">www.fda.gov/medwatch</a> or call
                    1-800-FDA-1088.</p>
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
