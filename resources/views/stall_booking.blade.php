@extends('layouts.app')

@section('title', 'Our Sponsors | Global One Health Confluence 2026')

@section('content')

@include('sections.topbar')
@include('sections.navbar')

@php
    $bannerTitle = $settings['stall_banner_title'] ?? 'OUR SPONSORS';
    $bannerSubtitle = $settings['stall_banner_subtitle'] ?? 'Our Sponsors & Industry Partners | Global One Health Confluence 2026';
    
    $brochureList = array_values(array_filter(is_array($brochures ?? null) ? $brochures : [], fn($b) => !empty($b['image'])));
    $sponsorList = array_values(array_filter(is_array($sponsors ?? null) ? $sponsors : [], fn($s) => !empty($s['logo'])));

    $sponsorsBadge = $settings['stall_sponsors_badge'] ?? 'Sponsored By';
    $sponsorsTitle = $settings['stall_sponsors_title'] ?? 'Our Sponsors';
    $emptyText = $settings['stall_empty_text'] ?? 'Sponsor details will be updated soon.';
@endphp

<!-- Page Banner -->
<div class="page-banner" style="background: linear-gradient(135deg, #0a192f 0%, #0f172a 50%, #112240 100%); padding: 65px 20px 60px; text-align: center; color: #fff; position: relative;">
    <div class="page-banner-content" style="max-width: 900px; margin: 0 auto; position: relative; z-index: 5;">
        <h1 style="text-transform: uppercase; font-size: 2.2rem; font-weight: 800; letter-spacing: 1.5px; color: #ffffff !important; margin: 0 0 10px 0; text-shadow: 0 2px 10px rgba(0,0,0,0.5);">
            {{ $bannerTitle }}
        </h1>
        @if(!empty($bannerSubtitle))
            <p style="color: #cbd5e1; font-size: 1.05rem; margin: 0; font-weight: 400;">
                {{ $bannerSubtitle }}
            </p>
        @endif
    </div>
</div>

<section id="sponsors-section" style="background: #f8fafc; padding: 60px 20px 80px; font-family: 'Poppins', sans-serif;">
    <div style="max-width: 1140px; margin: 0 auto;">
        <div style="background: #ffffff; border-radius: 18px; border: 1px solid #e2e8f0; box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05); padding: 40px 32px;">
            <div style="text-align: center; margin-bottom: 32px;">
                @if(!empty($sponsorsBadge))
                    <span style="background: #e6f7f5; color: #00A896; font-size: 0.8rem; font-weight: 800; padding: 5px 16px; border-radius: 20px; text-transform: uppercase; letter-spacing: 1px; display: inline-block; margin-bottom: 10px;">
                        {{ $sponsorsBadge }}
                    </span>
                @endif
                <h2 style="font-size: 1.85rem; font-weight: 800; color: #0f172a; margin: 0;">
                    {{ $sponsorsTitle }}
                </h2>
                <div style="width: 55px; height: 3.5px; background: #00A896; margin: 12px auto 0; border-radius: 2px;"></div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px; max-width: 960px; margin: 0 auto;">
                @forelse($brochureList as $index => $brochure)
                    @php
                        $rawImg = trim((string) ($brochure['image'] ?? ''));
                        if ($rawImg === '') continue;
                        $imgSrc = str_starts_with($rawImg, 'http') ? $rawImg : asset(ltrim($rawImg, '/'));
                        $bTitle = trim((string) ($brochure['title'] ?? ''));
                    @endphp
                    <div style="background: #f8fbfa; border: 1.5px solid #e2e8f0; border-radius: 14px; padding: 28px 22px; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: center; transition: all 0.25s ease;" onmouseover="this.style.borderColor='#00A896'; this.style.transform='translateY(-3px)';" onmouseout="this.style.borderColor='#e2e8f0'; this.style.transform='none';">
                        <img src="{{ $imgSrc }}" alt="{{ $bTitle ?: 'Sponsor ' . ($index + 1) }}" style="max-height: 95px; max-width: 100%; width: auto; object-fit: contain; mix-blend-mode: multiply;">
                    </div>
                @empty
                    <p style="text-align: center; color: #64748b; margin: 0; grid-column: 1 / -1;">
                        {{ $emptyText }}
                    </p>
                @endforelse
            </div>
        </div>
    </div>
</section>

@include('sections.footer')

@endsection
