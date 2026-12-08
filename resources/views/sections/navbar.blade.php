@php
    $mainLogoHeight = (int)($settings['nav_main_logo_height'] ?? 82);
    $leftLogos = !empty($settings['nav_left_logos_json'])
        ? (json_decode($settings['nav_left_logos_json'], true) ?: [])
        : [];
    if (empty($leftLogos)) {
        $leftLogos = [
            [
                'label' => 'MMC Logo',
                'url' => '/',
                'image' => $settings['nav_logo_main'] ?? 'images/MMC-LOGO-2.jpg',
            ]
        ];
    }

    $navMenuItems = !empty($settings['nav_menu_items_json'])
        ? (json_decode($settings['nav_menu_items_json'], true) ?: [])
        : [];

    if (empty($navMenuItems)) {
        $navMenuItems = [
            [
                'label' => $settings['nav_v2_home_label'] ?? 'Home',
                'url' => $settings['nav_v2_home_url'] ?? '/',
                'show' => ($settings['nav_v2_home_show'] ?? '1') == '1' ? '1' : '0',
                'children' => [],
            ],
            [
                'label' => $settings['nav_v2_about_label'] ?? 'About',
                'url' => $settings['nav_v2_about_url'] ?? '/about-conference',
                'show' => ($settings['nav_v2_about_show'] ?? '1') == '1' ? '1' : '0',
                'children' => [
                    ['label' => $settings['nav_v2_about_conf_label'] ?? 'About Conference', 'url' => $settings['nav_v2_about_conf_url'] ?? '/about-conference', 'show' => ($settings['nav_v2_about_conf_show'] ?? '1') == '1' ? '1' : '0', 'style' => 'normal'],
                    ['label' => $settings['nav_v2_committee_label'] ?? 'Committee', 'url' => $settings['nav_v2_committee_url'] ?? '/committee', 'show' => ($settings['nav_v2_committee_show'] ?? '1') == '1' ? '1' : '0', 'style' => 'normal'],
                    ['label' => $settings['nav_v2_preconf_label'] ?? 'Pre Conference', 'url' => $settings['nav_v2_preconf_url'] ?? '/pre-conference', 'show' => ($settings['nav_v2_preconf_show'] ?? '1') == '1' ? '1' : '0', 'style' => 'normal'],
                    ['label' => $settings['nav_v2_mcc_gallery_label'] ?? 'MCC Gallery', 'url' => $settings['nav_v2_mcc_gallery_url'] ?? '/mcc-memorial', 'show' => ($settings['nav_v2_mcc_gallery_show'] ?? '1') == '1' ? '1' : '0', 'style' => 'normal'],
                    ['label' => $settings['nav_v2_places_label'] ?? 'Places to Visit', 'url' => $settings['nav_v2_places_url'] ?? '/venue', 'show' => ($settings['nav_v2_places_show'] ?? '1') == '1' ? '1' : '0', 'style' => 'normal'],
                ],
            ],
            [
                'label' => $settings['nav_v2_event_reg_label'] ?? 'Event Registration',
                'url' => $settings['nav_v2_event_reg_url'] ?? '/registration',
                'show' => ($settings['nav_v2_event_reg_show'] ?? '1') == '1' ? '1' : '0',
                'children' => [
                    ['label' => $settings['nav_v2_tracks_label'] ?? 'Tracks', 'url' => $settings['nav_v2_tracks_url'] ?? '/scientific-themes', 'show' => ($settings['nav_v2_tracks_show'] ?? '1') == '1' ? '1' : '0', 'style' => 'bold'],
                    ['label' => $settings['nav_v2_oral_label'] ?? 'Oral Presentation', 'url' => $settings['nav_v2_oral_url'] ?? '/events/oral-presentation', 'show' => ($settings['nav_v2_oral_show'] ?? '1') == '1' ? '1' : '0', 'style' => 'indent'],
                    ['label' => $settings['nav_v2_poster_label'] ?? 'Poster Presentation', 'url' => $settings['nav_v2_poster_url'] ?? '/events/poster-presentation', 'show' => ($settings['nav_v2_poster_show'] ?? '1') == '1' ? '1' : '0', 'style' => 'indent'],
                    ['label' => $settings['nav_v2_innovation_label'] ?? 'Innovation Pitch', 'url' => $settings['nav_v2_innovation_url'] ?? '/events/innovation-pitch', 'show' => ($settings['nav_v2_innovation_show'] ?? '1') == '1' ? '1' : '0', 'style' => 'indent'],
                    ['label' => $settings['nav_v2_hackathon_label'] ?? 'Hackathon', 'url' => $settings['nav_v2_hackathon_url'] ?? '/events/hackathon', 'show' => ($settings['nav_v2_hackathon_show'] ?? '1') == '1' ? '1' : '0', 'style' => 'indent'],
                    ['label' => $settings['nav_v2_publications_label'] ?? 'Publications', 'url' => $settings['nav_v2_publications_url'] ?? '/publications', 'show' => ($settings['nav_v2_publications_show'] ?? '1') == '1' ? '1' : '0', 'style' => 'normal'],
                    ['label' => $settings['nav_v2_prizes_label'] ?? 'Distinguished Prizes', 'url' => $settings['nav_v2_prizes_url'] ?? '/awards', 'show' => ($settings['nav_v2_prizes_show'] ?? '1') == '1' ? '1' : '0', 'style' => 'normal'],
                    ['label' => $settings['nav_v2_registration_label'] ?? 'Registration', 'url' => $settings['nav_v2_registration_url'] ?? '/registration', 'show' => ($settings['nav_v2_registration_show'] ?? '1') == '1' ? '1' : '0', 'style' => 'normal'],
                ],
            ],
            [
                'label' => $settings['nav_v2_sponsors_label'] ?? 'Sponsors',
                'url' => $settings['nav_v2_sponsors_url'] ?? '/stall-booking',
                'show' => ($settings['nav_v2_sponsors_show'] ?? '1') == '1' ? '1' : '0',
                'children' => [
                    ['label' => $settings['nav_v2_sponsors_sub_label'] ?? 'Sponsors', 'url' => $settings['nav_v2_sponsors_sub_url'] ?? '/stall-booking', 'show' => ($settings['nav_v2_sponsors_sub_show'] ?? '1') == '1' ? '1' : '0', 'style' => 'normal'],
                    ['label' => $settings['nav_v2_funding_partners_label'] ?? 'Funding and Knowledge partners', 'url' => $settings['nav_v2_funding_partners_url'] ?? '/funding-and-knowledge-partners', 'show' => ($settings['nav_v2_funding_partners_show'] ?? '1') == '1' ? '1' : '0', 'style' => 'normal'],
                    ['label' => $settings['nav_v2_stall_merch_label'] ?? 'Stall Booking and Merchandise', 'url' => $settings['nav_v2_stall_merch_url'] ?? '/stall-booking-details', 'show' => ($settings['nav_v2_stall_merch_show'] ?? '1') == '1' ? '1' : '0', 'style' => 'normal'],
                ],
            ],
            [
                'label' => $settings['nav_v2_contact_label'] ?? 'Contact Us',
                'url' => $settings['nav_v2_contact_url'] ?? '/contact',
                'show' => ($settings['nav_v2_contact_show'] ?? '1') == '1' ? '1' : '0',
                'children' => [],
            ],
        ];
    }

    $spLogoHeight = (int)($settings['nav_sponsor_logo_height'] ?? 80);
    $navSponsorLogos = !empty($settings['nav_sponsor_logos_json'])
        ? (json_decode($settings['nav_sponsor_logos_json'], true) ?: [])
        : [
            ['label' => 'Anusandhan National Research Foundation (ANRF)', 'image' => $settings['nav_sponsor_logo_1'] ?? 'images/anrf-logo.jpg'],
            ['label' => 'Council of Scientific & Industrial Research (CSIR - India)', 'image' => $settings['nav_sponsor_logo_2'] ?? 'images/csir-logo.jpg'],
        ];
@endphp

<!-- Navbar -->
<nav class="navbar" style="padding-top: 6px; padding-bottom: 6px; min-height: auto;">
    <div style="display: flex; align-items: center; gap: 14px; flex-shrink: 0;">
        @foreach($leftLogos as $lLogo)
            @if(!empty($lLogo['image']))
                <a href="{{ !empty($lLogo['url']) ? url($lLogo['url']) : url('/') }}" class="logo" style="display: flex; align-items: center;">
                    <img src="{{ asset($lLogo['image']) }}" alt="{{ $lLogo['label'] ?? 'Logo' }}" style="height: {{ $mainLogoHeight }}px; width: auto; mix-blend-mode: multiply;">
                </a>
            @endif
        @endforeach
    </div>
    
    <button class="mobile-toggle" id="mobileToggle" aria-label="Toggle Navigation">
        <i class="fa-solid fa-bars"></i>
    </button>
    
    <div class="nav-links" id="navLinks">
        @foreach($navMenuItems as $menuItem)
            @if(($menuItem['show'] ?? '1') != '1')
                @continue
            @endif
            @php
                $rawUrl = trim((string)($menuItem['url'] ?? '/'));
                $menuHref = ($rawUrl === '' || $rawUrl === '#') ? '#' : (str_starts_with($rawUrl, 'http') ? $rawUrl : url($rawUrl));
                $visibleChildren = array_values(array_filter(is_array($menuItem['children'] ?? null) ? $menuItem['children'] : [], fn($c) => ($c['show'] ?? '1') == '1'));
            @endphp

            @if(!empty($visibleChildren))
                <div class="nav-dropdown">
                    <a href="{{ $menuHref }}" style="display: flex; align-items: center;">
                        {{ $menuItem['label'] ?? '' }}
                        <i class="fa-solid fa-chevron-down nav-arrow" style="font-size: 0.75rem; margin-left: 4px; transition: transform 0.2s;"></i>
                    </a>
                    <div class="nav-dropdown-content" style="min-width: 245px;">
                        @php $inIndentGroup = false; @endphp
                        @foreach($visibleChildren as $child)
                            @php
                                $cRawUrl = trim((string)($child['url'] ?? '#'));
                                $cHref = ($cRawUrl === '' || $cRawUrl === '#') ? '#' : (str_starts_with($cRawUrl, 'http') ? $cRawUrl : url($cRawUrl));
                                $cStyle = $child['style'] ?? 'normal';
                            @endphp

                            @if($cStyle === 'indent' && !$inIndentGroup)
                                <div style="background-color: #f8fafc; border-bottom: 1px solid var(--border-light); padding: 4px 0;">
                                @php $inIndentGroup = true; @endphp
                            @elseif($cStyle !== 'indent' && $inIndentGroup)
                                </div>
                                @php $inIndentGroup = false; @endphp
                            @endif

                            @if($cStyle === 'indent')
                                <a href="{{ $cHref }}" style="padding: 8px 20px 8px 30px; font-size: 0.94rem; color: #334155; text-align: left; font-weight: 600;">{{ $child['label'] ?? '' }}</a>
                            @elseif($cStyle === 'bold')
                                <a href="{{ $cHref }}" style="font-weight: 700; color: #0f172a;">{{ $child['label'] ?? '' }}</a>
                            @else
                                <a href="{{ $cHref }}">{{ $child['label'] ?? '' }}</a>
                            @endif
                        @endforeach
                        @if($inIndentGroup)
                            </div>
                        @endif
                    </div>
                </div>
            @else
                <a href="{{ $menuHref }}">{{ $menuItem['label'] ?? '' }}</a>
            @endif
        @endforeach
    </div>

    <div class="navbar-sponsor-logos" style="display: flex; align-items: center; gap: 16px; flex-shrink: 0;">
        @foreach($navSponsorLogos as $spLogo)
            @if(!empty($spLogo['image']))
                @php $spLink = trim((string)($spLogo['url'] ?? '')); @endphp
                @if($spLink !== '' && $spLink !== '#')
                    <a href="{{ str_starts_with($spLink, 'http') ? $spLink : url($spLink) }}" target="_blank" rel="noopener noreferrer" style="display: inline-flex; align-items: center;">
                        <img src="{{ asset($spLogo['image']) }}" alt="{{ $spLogo['label'] ?? 'Sponsor Logo' }}" style="height: {{ $spLogoHeight }}px; width: auto; object-fit: contain; mix-blend-mode: multiply;">
                    </a>
                @else
                    <img src="{{ asset($spLogo['image']) }}" alt="{{ $spLogo['label'] ?? 'Sponsor Logo' }}" style="height: {{ $spLogoHeight }}px; width: auto; object-fit: contain; mix-blend-mode: multiply;">
                @endif
            @endif
        @endforeach
    </div>
</nav>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Mobile nav toggle
        var mobileToggle = document.getElementById('mobileToggle');
        var navLinks = document.getElementById('navLinks');
        if (mobileToggle && navLinks) {
            mobileToggle.addEventListener('click', function() {
                navLinks.classList.toggle('active');
            });
        }
    });
</script>
