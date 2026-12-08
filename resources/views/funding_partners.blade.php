@extends('layouts.app')

@section('title', 'Our Partners | Global One Health Confluence 2026')

@section('content')

    @include('sections.topbar')
    @include('sections.navbar')

    <!-- Page Banner -->
    <div class="page-banner" style="background: linear-gradient(135deg, #0a192f 0%, #0f172a 50%, #112240 100%); padding: 65px 20px 60px; text-align: center; color: #fff; position: relative;">
        <div class="page-banner-content" style="max-width: 900px; margin: 0 auto; position: relative; z-index: 5;">
            <h1 style="text-transform: uppercase; font-size: 2.2rem; font-weight: 800; letter-spacing: 1.5px; color: #ffffff !important; margin: 0 0 10px 0; text-shadow: 0 2px 10px rgba(0,0,0,0.5);">
                {{ $settings['funding_page_title'] ?? 'OUR PARTNERS' }}
            </h1>
            <p style="color: #cbd5e1; font-size: 1.05rem; margin: 0; font-weight: 400;">
                {{ $settings['funding_page_sub'] ?? 'Global One Health Confluence 2026 | Madras Christian College' }}
            </p>
        </div>
    </div>

    @php
        $partnerLogos = collect();
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('partner_logos')) {
                $partnerLogos = \App\Models\PartnerLogo::where('is_active', true)
                    ->whereNotIn('name', ['---', '77', 'test', 'Test'])
                    ->orderBy('sort_order')
                    ->get();
            }
        } catch (\Exception $e) {
            $partnerLogos = collect();
        }
    @endphp

    <section style="background: #f8fafc; padding: 60px 20px 80px; font-family: 'Poppins', sans-serif;">
        <div style="max-width: 1140px; margin: 0 auto;">

            <!-- Funding Partners -->
            <div style="background: #ffffff; border-radius: 18px; border: 1px solid #e2e8f0; box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05); padding: 40px 32px; margin-bottom: 40px;">
                <div style="text-align: center; margin-bottom: 32px;">
                    <span style="background: #e6f7f5; color: #00A896; font-size: 0.8rem; font-weight: 800; padding: 5px 16px; border-radius: 20px; text-transform: uppercase; letter-spacing: 1px; display: inline-block; margin-bottom: 10px;">
                        {{ $settings['funding_sec_badge'] ?? 'Sponsored By' }}
                    </span>
                    <h2 style="font-size: 1.85rem; font-weight: 800; color: #0f172a; margin: 0;">
                        {{ $settings['funding_sec_title'] ?? 'Funding Partners' }}
                    </h2>
                    <div style="width: 55px; height: 3.5px; background: #00A896; margin: 12px auto 0; border-radius: 2px;"></div>
                </div>

                @php
                    $fundingPartners = !empty($settings['funding_partners_json'])
                        ? (json_decode($settings['funding_partners_json'], true) ?: [])
                        : [
                            [
                                'name' => $settings['funding_partner_1_name'] ?? 'Anusandhan National Research Foundation (ANRF)',
                                'logo' => $settings['funding_partner_1_logo'] ?? 'images/anrf-logo.jpg',
                            ],
                            [
                                'name' => $settings['funding_partner_2_name'] ?? 'Council of Scientific & Industrial Research (CSIR - India)',
                                'logo' => $settings['funding_partner_2_logo'] ?? 'images/csir-logo.jpg',
                            ],
                        ];
                @endphp
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px; max-width: 960px; margin: 0 auto;">
                    @forelse($fundingPartners as $fp)
                        <div style="background: #f8fbfa; border: 1.5px solid #e2e8f0; border-radius: 14px; padding: 28px 22px; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 14px;">
                            @if(!empty($fp['logo']))
                                <img src="{{ asset($fp['logo']) }}" alt="{{ $fp['name'] ?? 'Funding Partner' }}" style="max-height: 95px; width: auto; object-fit: contain; mix-blend-mode: multiply;">
                            @endif
                            <h3 style="margin: 0; font-size: 1.02rem; font-weight: 700; color: #112340; line-height: 1.4;">
                                {{ $fp['name'] ?? '' }}
                            </h3>
                        </div>
                    @empty
                        <p style="text-align: center; color: #64748b; margin: 0; grid-column: 1 / -1;">Funding partners will be updated soon.</p>
                    @endforelse
                </div>
            </div>

            <!-- Knowledge & Institutional Partners -->
            <div style="background: #ffffff; border-radius: 18px; border: 1px solid #e2e8f0; box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05); padding: 40px 32px; margin-bottom: 40px;">
                <div style="text-align: center; margin-bottom: 32px;">
                    <span style="background: #e6f7f5; color: #00A896; font-size: 0.8rem; font-weight: 800; padding: 5px 16px; border-radius: 20px; text-transform: uppercase; letter-spacing: 1px; display: inline-block; margin-bottom: 10px;">
                        {{ $settings['knowledge_sec_badge'] ?? 'Collaborating Institutions' }}
                    </span>
                    <h2 style="font-size: 1.85rem; font-weight: 800; color: #0f172a; margin: 0;">
                        {{ $settings['knowledge_sec_title'] ?? 'Knowledge Partners' }}
                    </h2>
                    <div style="width: 55px; height: 3.5px; background: #00A896; margin: 12px auto 0; border-radius: 2px;"></div>
                </div>

                @if($partnerLogos->isNotEmpty())
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 22px;">
                        @foreach($partnerLogos as $partner)
                            @php
                                $logoSrc = str_starts_with($partner->logo_path, 'http') ? $partner->logo_path : asset(ltrim($partner->logo_path, '/'));
                                $hasLink = !empty($partner->link_url) && $partner->link_url !== '#';
                            @endphp
                            @if($hasLink)
                                <a href="{{ $partner->link_url }}" target="_blank" rel="noopener noreferrer" style="background: #f8fbfa; border: 1.5px solid #e2e8f0; border-radius: 14px; padding: 24px 18px; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 12px; text-decoration: none; transition: all 0.25s ease;" onmouseover="this.style.borderColor='#00A896'; this.style.transform='translateY(-4px)';" onmouseout="this.style.borderColor='#e2e8f0'; this.style.transform='none';">
                                    <img src="{{ $logoSrc }}" alt="{{ $partner->name }}" style="max-height: 85px; max-width: 100%; object-fit: contain;">
                                    <div style="font-size: 0.92rem; font-weight: 700; color: #112340; line-height: 1.35;">{{ $partner->name }}</div>
                                </a>
                            @else
                                <div style="background: #f8fbfa; border: 1.5px solid #e2e8f0; border-radius: 14px; padding: 24px 18px; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 12px;">
                                    <img src="{{ $logoSrc }}" alt="{{ $partner->name }}" style="max-height: 85px; max-width: 100%; object-fit: contain;">
                                    <div style="font-size: 0.92rem; font-weight: 700; color: #112340; line-height: 1.35;">{{ $partner->name }}</div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @else
                    <p style="text-align: center; color: #64748b; margin: 0;">{{ $settings['partner_empty_text'] ?? 'Partner details will be updated soon.' }}</p>
                @endif
            </div>

            @php
                $extraPartnerSections = [
                    [
                        'badge' => $settings['events_partner_sec_badge'] ?? 'Event Collaborators',
                        'title' => $settings['events_partner_sec_title'] ?? 'Events Partner',
                        'items' => !empty($settings['events_partners_json']) ? (json_decode($settings['events_partners_json'], true) ?: []) : [],
                    ],
                    [
                        'badge' => $settings['tech_partner_sec_badge'] ?? 'Technology Collaborators',
                        'title' => $settings['tech_partner_sec_title'] ?? 'Tech Partner',
                        'items' => !empty($settings['tech_partners_json']) ? (json_decode($settings['tech_partners_json'], true) ?: []) : [],
                    ],
                    [
                        'badge' => $settings['media_partner_sec_badge'] ?? 'Media & Outreach',
                        'title' => $settings['media_partner_sec_title'] ?? 'Media Partner',
                        'items' => !empty($settings['media_partners_json']) ? (json_decode($settings['media_partners_json'], true) ?: []) : [],
                    ],
                ];
            @endphp

            @foreach($extraPartnerSections as $secIdx => $sec)
                <div style="background: #ffffff; border-radius: 18px; border: 1px solid #e2e8f0; box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05); padding: 40px 32px; {{ $secIdx < count($extraPartnerSections) - 1 ? 'margin-bottom: 40px;' : '' }}">
                    <div style="text-align: center; margin-bottom: 32px;">
                        <span style="background: #e6f7f5; color: #00A896; font-size: 0.8rem; font-weight: 800; padding: 5px 16px; border-radius: 20px; text-transform: uppercase; letter-spacing: 1px; display: inline-block; margin-bottom: 10px;">
                            {{ $sec['badge'] }}
                        </span>
                        <h2 style="font-size: 1.85rem; font-weight: 800; color: #0f172a; margin: 0;">
                            {{ $sec['title'] }}
                        </h2>
                        <div style="width: 55px; height: 3.5px; background: #00A896; margin: 12px auto 0; border-radius: 2px;"></div>
                    </div>

                    @if(!empty($sec['items']))
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 22px; max-width: 960px; margin: 0 auto;">
                            @foreach($sec['items'] as $ep)
                                @php
                                    $epLink = trim((string)($ep['link'] ?? ''));
                                    $hasEpLink = $epLink !== '' && $epLink !== '#';
                                @endphp
                                @if($hasEpLink)
                                    <a href="{{ $epLink }}" target="_blank" rel="noopener noreferrer" style="background: #f8fbfa; border: 1.5px solid #e2e8f0; border-radius: 14px; padding: 24px 18px; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 12px; text-decoration: none; transition: all 0.25s ease;" onmouseover="this.style.borderColor='#00A896'; this.style.transform='translateY(-4px)';" onmouseout="this.style.borderColor='#e2e8f0'; this.style.transform='none';">
                                        @if(!empty($ep['logo']))
                                            <img src="{{ asset($ep['logo']) }}" alt="{{ $ep['name'] ?? $sec['title'] }}" style="max-height: 85px; max-width: 100%; object-fit: contain; mix-blend-mode: multiply;">
                                        @endif
                                        <div style="font-size: 0.96rem; font-weight: 700; color: #112340; line-height: 1.35;">{{ $ep['name'] ?? '' }}</div>
                                    </a>
                                @else
                                    <div style="background: #f8fbfa; border: 1.5px solid #e2e8f0; border-radius: 14px; padding: 24px 18px; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 12px;">
                                        @if(!empty($ep['logo']))
                                            <img src="{{ asset($ep['logo']) }}" alt="{{ $ep['name'] ?? $sec['title'] }}" style="max-height: 85px; max-width: 100%; object-fit: contain; mix-blend-mode: multiply;">
                                        @endif
                                        <div style="font-size: 0.96rem; font-weight: 700; color: #112340; line-height: 1.35;">{{ $ep['name'] ?? '' }}</div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @else
                        <p style="text-align: center; color: #64748b; margin: 0;">{{ $settings['partner_empty_text'] ?? 'Partner details will be updated soon.' }}</p>
                    @endif
                </div>
            @endforeach

        </div>
    </section>

    @include('sections.footer')

@endsection
