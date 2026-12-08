@extends('layouts.app')

@section('title', 'About Conference | Global One Health Confluence 2026')

@section('content')

    @include('sections.topbar')
    @include('sections.navbar')

    <!-- Page Banner -->
    <div class="page-banner" style="background: linear-gradient(135deg, #0a192f 0%, #0f172a 50%, #112240 100%); padding: 65px 20px 60px; text-align: center; color: #fff; position: relative;">
        <div class="page-banner-content" style="max-width: 900px; margin: 0 auto; position: relative; z-index: 5;">
            <h1 style="text-transform: uppercase; font-size: 2.2rem; font-weight: 800; letter-spacing: 1.5px; color: #ffffff !important; margin: 0 0 10px 0; text-shadow: 0 2px 10px rgba(0,0,0,0.5);">
                {{ $settings['about_banner_title'] ?? 'ABOUT THE CONFERENCE' }}
            </h1>
            <p style="color: #cbd5e1; font-size: 1.05rem; margin: 0; font-weight: 400;">
                {{ $settings['about_banner_subtitle'] ?? 'Global One Health Confluence 2026 | Madras Christian College' }}
            </p>
        </div>
    </div>

    @include('sections.about')

    @include('sections.footer')

@endsection
