@php
    $treatments = \App\Models\Treatment::select('name', 'slug')
        ->where('status', 1)
        ->where('is_show_menu', 1)
        ->orderBy('id', 'desc')
        ->get();

    $appSettings = \App\Models\AppSettings::first();
@endphp
<section class="footer-1">
    <div class="top-footer">
        <div class="div-block-15">
            <img src="https://cdn.prod.website-files.com/6606ce35128db37846d663ab/660e62531b5a01dce71794d8_Group%201321314726.svg" loading="lazy" alt="">
            <div class="text-block-5">Medicine Prescribed &dash; Online Delivered to your Door.</div>
            <div class="text-block-5">No Hassle. No Waiting Rooms. No Appointments.</div>
            <div>
                <div id="legitScript" style="float:left; width: 85px">
                    <a href="https://www.legitscript.com/websites/?checker_keywords=getbetterdoctor.com" target="_blank" title="Verify LegitScript Approval">
                        <img src="https://static.legitscript.com/seals/10869709.png" alt="LegitScript approved" width="140" border="0">
                    </a>
                </div>
                <div id="hipaa-compliant" style="float:left; width: 90px; margin-left:20px;">
                    <img src="{{ URL::asset('images/web/HIPAA-Compliant.png') }}" alt="HIPAA Compliant" width="120" border="0" />
                </div>
            </div>    
        </div>
        <div class="div-block-16">
            <div class="footer-menu">
                <h4 class="heading-11">Company</h4>
                <a href="/" aria-current="page" class="footer-menu-link w--current">Home</a>
                <a href="/about-us" class="footer-menu-link">About</a>
                <a href="{{ route('web.treatments') }}" class="footer-menu-link">Treatments</a>
                <a href="/faq" class="footer-menu-link">FAQ</a>
                <a href="/contact-us" class="footer-menu-link">Contact us</a>
            </div>
            <div class="footer-menu">
                <h4 class="heading-11">Treatments</h4>
                    @foreach($treatments as $treatment)
                        <a href="{{ route('web.treatments.by-slug', $treatment->slug) }}" class="footer-menu-link">{{ $treatment->name }}</a>
                    @endforeach
            </div>
            <div class="footer-menu footer-menu-large">
                <h4 class="heading-11">Contact</h4>
                <a href="https://goo.gl/maps/3k8pkxtZJVqkdCE59" class="footer-menu-link">724 Deroo Loop Highwood, IL 60040</a>
                <div class="div-block-17">
                    <a href="mailto:support@getbetterdoctor.com" class="footer-menu-link small-size">support@getbetterdoctor.com</a>
                    <a href="tel:+18882868124" class="footer-menu-link small-size">(888)-286-8124</a>
                </div>
                <div class="collection-list-wrapper-3 w-dyn-list">
                    <div role="list" class="footer-social w-dyn-items">
                        @if ($appSettings->is_tiktok_url_enabled)
                            <div role="listitem" class="w-dyn-item">
                                <div class="footer-social-item">
                                    <a href="{{ $appSettings->tiktok_url }}" class="footer-social-link">
                                        <img src="https://cdn.prod.website-files.com/66139031565b0c68e64a128d/6634a19ed6f3bf3aaf51eb4f_tiktok-white.svg" loading="lazy" alt="" class="footer-social-image">
                                    </a>
                                </div>
                            </div>
                        @endif
                        
                        @if ($appSettings->is_x_url_enabled)
                            <div role="listitem" class="w-dyn-item">
                                <div class="footer-social-item">
                                    <a href="{{ $appSettings->x_url }}" class="footer-social-link">
                                        <img src="https://cdn.prod.website-files.com/66139031565b0c68e64a128d/6634a1ef78e1057faafae3d5_x-white.svg" loading="lazy" alt="" class="footer-social-image">
                                    </a>
                                </div>
                            </div>
                        @endif
                        
                        @if ($appSettings->is_pinterest_url_enabled)
                            <div role="listitem" class="w-dyn-item">
                                <div class="footer-social-item">
                                    <a href="{{ $appSettings->pinterest_url }}" class="footer-social-link">
                                        <img src="https://cdn.prod.website-files.com/66139031565b0c68e64a128d/6634a2664df88a18fe4375ac_pinterest-white.svg" loading="lazy" alt="" class="footer-social-image">
                                    </a>
                                </div>
                            </div>
                        @endif
                        
                        @if ($appSettings->is_youtube_url_enabled)
                            <div role="listitem" class="w-dyn-item">
                                <div class="footer-social-item">
                                    <a href="{{ $appSettings->youtube_url }}" class="footer-social-link">
                                        <img src="https://cdn.prod.website-files.com/66139031565b0c68e64a128d/6634a2d2d5b9c0106e1f5018_youtube-white.svg" loading="lazy" alt="" class="footer-social-image">
                                    </a>
                                </div>
                            </div>
                        @endif
                        
                        @if ($appSettings->is_fb_url_enabled)
                            <div role="listitem" class="w-dyn-item">
                                <div class="footer-social-item">
                                    <a href="{{ $appSettings->fb_url }}"
                                        class="footer-social-link">
                                        <img src="https://cdn.prod.website-files.com/66139031565b0c68e64a128d/6634a30f920f64291bbc8c43_facebook-white.svg" loading="lazy" alt="" class="footer-social-image">
                                    </a>
                                </div>
                            </div>
                        @endif
                        
                        @if ($appSettings->is_insta_url_enabled)
                        <div role="listitem" class="w-dyn-item">
                            <div class="footer-social-item">
                                <a href="{{ $appSettings->insta_url }}" class="footer-social-link">
                                    <img src="https://cdn.prod.website-files.com/66139031565b0c68e64a128d/6634a34daf8145939900de12_instagram-white.svg" loading="lazy" alt="" class="footer-social-image">
                                </a>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="copyright">
        <div>
            <div class="text-block-6">&copy; <?php echo date('Y'); ?> Better Doctor LLC. All right reserved</div>
        </div>
        <div class="div-block-18">
            <a href="{{ route('web.telehealth-consent') }}" class="footer-bottom-link">Telehealth</a>
            <a href="{{ route('web.disclamer') }}" class="footer-bottom-link">Disclaimer</a>
            <a href="{{ route('web.terms-and-conditions') }}" class="footer-bottom-link">Terms & Conditions</a>
            <a href="{{ route('web.privacy-policy') }}" class="footer-bottom-link">Privacy Policy</a>
            {{-- <a href="javascript:void(0)" class="footer-bottom-link">Cookies</a> --}}
        </div>
    </div>
</section>