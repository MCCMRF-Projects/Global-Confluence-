<!-- Hero Section -->
<section class="hero" style="padding-top: 30px; {{ !empty($settings['hero_bg_image']) ? "background-image: url('" . asset($settings['hero_bg_image']) . "');" : '' }}">
    <div class="hero-content" style="padding: 0 0 20px 0;">
        
        <!-- Collaboration Header -->
        <div class="hero-collab" style="margin-bottom: 16px;">
            <div style="font-family: 'Georgia', serif; font-size: clamp(1.8rem, 3.5vw, 2.4rem); font-weight: 800; color: var(--navy-dark); line-height: 1.1;">
                {{ $settings['hero_institution'] ?? 'Madras Christian College' }} <span style="font-size: 0.72em; font-weight: 700;">({{ $settings['hero_institution_type'] ?? 'Autonomous' }})</span>
            </div>
            <div style="font-size: 0.95rem; color: var(--text-body); margin-top: 4px;">
                {{ $settings['hero_institution_address'] ?? 'Tambaram East, Chennai – 600059, Tamil Nadu, India' }}
            </div>
        </div>

        <!-- Sponsor & Action Connector -->
        <div style="margin-bottom: 16px; line-height: 1.45;">
            <div style="font-size: 0.96rem; font-weight: 700; color: var(--navy-dark);">
                {!! nl2br(e($settings['hero_sponsor_text'] ?? "Anusandhan National Research Foundation (ANRF) &\nCouncil of Scientific & Industrial Research (CSIR- INDIA)")) !!}
            </div>
            <div style="margin-top: 6px; font-size: 0.9rem; font-weight: 700; color: var(--teal-accent); letter-spacing: 0.8px; display: flex; align-items: center; gap: 8px;">
                <span style="width: 24px; height: 2px; background: var(--teal-accent); display: inline-block;"></span>
                {{ $settings['hero_pre_title'] ?? 'Sponsored' }}
            </div>
        </div>

        <!-- Main Title -->
        <h1 class="hero-title" style="margin-bottom: 16px; text-transform: uppercase; font-weight: 800; line-height: 1.15; color: var(--navy-dark);">
            {{ $settings['hero_title_part1'] ?? 'GLOBAL' }} <span style="color: #009688;">{{ $settings['hero_title_highlight'] ?? 'ONE HEALTH' }}</span><br>
            {{ $settings['hero_title_part2'] ?? 'CONFLUENCE 2026' }}
        </h1>

        <!-- Subtitle / Tagline -->
        <div style="font-size: clamp(1.05rem, 1.8vw, 1.25rem); font-weight: 600; font-style: italic; color: #334155; margin-bottom: 22px; max-width: 680px; line-height: 1.45;">
            {{ $settings['hero_subtitle'] ?? 'Bridging Microbes, Molecules & Mankind for Sustainability' }}
        </div>

        <!-- Date & Hybrid Mode Badges -->
        <div style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center; margin-bottom: 24px;">
            <div style="font-size: 0.95rem; font-weight: 700; color: var(--navy-dark); background: #ffffff; padding: 7px 16px; border-radius: 4px; border: 1px solid var(--border-light); box-shadow: 0 1px 3px rgba(0,0,0,0.05); display: inline-flex; align-items: center;">
                {{ $settings['hero_dates'] ?? 'DECEMBER 21-22, 2026' }}
            </div>
            <div style="font-size: 0.88rem; font-weight: 700; color: #ffffff; background: var(--navy-dark); padding: 7px 16px; border-radius: 4px; display: inline-flex; align-items: center; letter-spacing: 0.5px;">
                {{ $settings['hero_mode'] ?? 'HYBRID MODE' }}
            </div>
        </div>

        <!-- Organizers (Departments) -->
        <div class="hero-organizers" style="margin-bottom: 28px; line-height: 1.5;">
            <div style="font-size: 0.8rem; font-weight: 800; color: #64748b; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 4px;">
                {{ $settings['hero_by_label'] ?? 'BY' }}
            </div>
            @if(isset($organizers) && count($organizers) > 0)
                @foreach($organizers as $org)
                <div style="font-size: 1.05rem; font-weight: 700; color: var(--navy-dark);">
                    {{ $org->name }}
                </div>
                @endforeach
            @else
                <div style="font-size: 1.05rem; font-weight: 700; color: var(--navy-dark);">
                    DEPARTMENT OF MICROBIOLOGY (SFS), MCC
                </div>
                <div style="font-size: 1.05rem; font-weight: 700; color: var(--navy-dark);">
                    DEPARTMENT OF CHEMISTRY (SFS), MCC
                </div>
            @endif
        </div>

        <!-- Call to Action -->
        @php
            $heroButtons = isset($settings['hero_buttons_json'])
                ? (json_decode($settings['hero_buttons_json'], true) ?: [])
                : null;
            if ($heroButtons === null) {
                $heroButtons = [];
                if (($settings['hero_btn1_show'] ?? '1') != '0') {
                    $heroButtons[] = [
                        'text' => !empty($settings['hero_btn1_text']) ? $settings['hero_btn1_text'] : 'REGISTER NOW',
                        'link' => !empty($settings['hero_btn1_link']) ? $settings['hero_btn1_link'] : '/registration',
                        'style' => 'navy',
                    ];
                }
                if (($settings['hero_btn2_show'] ?? '1') != '0') {
                    $heroButtons[] = [
                        'text' => !empty($settings['hero_btn2_text']) ? $settings['hero_btn2_text'] : 'Innov Pitch/ Hackathon',
                        'link' => !empty($settings['hero_btn2_link']) ? $settings['hero_btn2_link'] : '/events/hackathon',
                        'style' => 'green',
                    ];
                }
            }
        @endphp
        @if(!empty($heroButtons))
        <div class="hero-actions" style="display: flex; align-items: center; gap: 15px; flex-wrap: wrap;">
            @foreach($heroButtons as $hBtn)
                @php
                    $isGreen = ($hBtn['style'] ?? 'navy') === 'green';
                    $href = !empty($hBtn['link']) ? (str_starts_with($hBtn['link'], 'http') ? $hBtn['link'] : url($hBtn['link'])) : '#';
                @endphp
                <a href="{{ $href }}" class="btn {{ $isGreen ? 'btn-green' : 'btn-navy' }}" style="{{ $isGreen ? 'box-shadow: 0 4px 15px rgba(0, 168, 150, 0.3); display: inline-flex; align-items: center; gap: 8px;' : '' }}">
                    {{ $hBtn['text'] ?? 'Button' }} @if($isGreen)<i class="fa-solid fa-arrow-right"></i>@endif
                </a>
            @endforeach
        </div>
        @endif
</section>

<!-- Partner & Accreditation Logos Strip (Below Hero) -->
@include('sections.partner-strip')


