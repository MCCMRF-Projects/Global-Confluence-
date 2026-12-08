@extends('layouts.admin_cms')

@section('header_title', 'About Us Section Configuration')

@section('content')
<style>
    .page-title {
        color: #1a237e;
        font-size: 1.8rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }
    .page-title::before {
        content: '';
        display: block;
        width: 6px;
        height: 28px;
        background: linear-gradient(180deg, #2563eb 0%, #1d4ed8 100%);
        border-radius: 10px;
    }

    .success-alert {
        background-color: #e8f5e9;
        color: #2e7d32;
        border: 1px solid #c8e6c9;
        border-radius: 8px;
        padding: 15px 20px;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 500;
    }

    .config-card {
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        border: 1px solid #f1f5f9;
        padding: 30px;
        margin-bottom: 30px;
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 15px;
    }

    .card-title {
        color: #1e293b;
        font-size: 1.25rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .card-title i {
        color: #2563eb;
    }

    .form-group {
        margin-bottom: 20px;
    }
    .form-label {
        display: block;
        font-weight: 600;
        color: #475569;
        margin-bottom: 8px;
        font-size: 0.9rem;
    }
    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-family: inherit;
        font-size: 0.95rem;
        color: #334155;
        transition: all 0.3s;
        box-sizing: border-box;
    }
    .form-control:focus {
        border-color: #2563eb;
        outline: none;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .btn-save {
        background: #2563eb;
        color: #ffffff;
        border: none;
        padding: 12px 32px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1.05rem;
        cursor: pointer;
        transition: background 0.3s, transform 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-save:hover {
        background: #1d4ed8;
        transform: translateY(-1px);
    }

    .grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .grid-3 {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .stat-card-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 18px;
    }
    .stat-card-title {
        font-weight: 700;
        color: #2563eb;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    @media (max-width: 768px) {
        .grid-2, .grid-3 {
            grid-template-columns: 1fr;
        }
    }
</style>

<div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 20px;">
    <div class="page-title" style="margin-bottom: 0;">About Conference Settings</div>
    <a href="{{ route('about-conference') }}" target="_blank" style="background: #ffffff; color: #0f172a; border: 1.5px solid #cbd5e1; padding: 10px 18px; border-radius: 10px; font-weight: 700; font-size: 0.9rem; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
        <i class="fa-solid fa-arrow-up-right-from-square"></i> View Live Page
    </a>
</div>

@if(session('success'))
    <div class="success-alert">
        <i class="fa-solid fa-circle-check" style="font-size: 1.2rem;"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif

<form method="POST" action="{{ route('admin.about.update') }}">
    @csrf

    <!-- Card 0: Page Banner & Section Headings -->
    <div class="config-card">
        <div class="card-header">
            <div class="card-title">
                <i class="fa-solid fa-heading"></i>
                1. Page Banner &amp; Countdown Settings
            </div>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Banner Title</label>
                <input type="text" name="about_banner_title" class="form-control" value="{{ $settings['about_banner_title'] ?? 'ABOUT THE CONFERENCE' }}">
            </div>
            <div class="form-group">
                <label class="form-label">Banner Subtitle</label>
                <input type="text" name="about_banner_subtitle" class="form-control" value="{{ $settings['about_banner_subtitle'] ?? 'Global One Health Confluence 2026 | Madras Christian College' }}">
            </div>
        </div>

        <div class="grid-3">
            <div class="form-group">
                <label class="form-label">Main Section Title</label>
                <input type="text" name="about_section_title" class="form-control" value="{{ $settings['about_section_title'] ?? 'About the Conference' }}">
            </div>
            <div class="form-group">
                <label class="form-label">Countdown Heading</label>
                <input type="text" name="about_countdown_title" class="form-control" value="{{ $settings['about_countdown_title'] ?? 'Conference Starts In' }}">
            </div>
            <div class="form-group">
                <label class="form-label">Countdown Target Date &amp; Time</label>
                <input type="text" name="about_countdown_date" class="form-control" value="{{ $settings['about_countdown_date'] ?? 'Dec 21, 2026 09:00:00' }}" placeholder="Dec 21, 2026 09:00:00">
            </div>
        </div>
    </div>

    <!-- Card 1: Conference Overview & Statements -->
    <div class="config-card">
        <div class="card-header">
            <div class="card-title">
                <i class="fa-solid fa-bullseye"></i>
                2. Conference Overview, Mission &amp; Vision
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">About Conference Description</label>
            <textarea name="about_conference" class="form-control" rows="6">{{ $settings['about_conference'] ?? '' }}</textarea>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Mission Title</label>
                <input type="text" name="about_mission_title" class="form-control" value="{{ $settings['about_mission_title'] ?? 'Our Mission' }}" style="margin-bottom: 12px;">
                <label class="form-label">Our Mission</label>
                <textarea name="about_mission" class="form-control" rows="3">{{ $settings['about_mission'] ?? '' }}</textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Vision Title</label>
                <input type="text" name="about_vision_title" class="form-control" value="{{ $settings['about_vision_title'] ?? 'Our Vision' }}" style="margin-bottom: 12px;">
                <label class="form-label">Our Vision</label>
                <textarea name="about_vision" class="form-control" rows="3">{{ $settings['about_vision'] ?? '' }}</textarea>
            </div>
        </div>
    </div>





    <!-- Sticky Save Button -->
    <div style="position: sticky; bottom: 20px; z-index: 100; text-align: right; background: rgba(255,255,255,0.9); padding: 15px; border-radius: 12px; box-shadow: 0 5px 25px rgba(0,0,0,0.1); backdrop-filter: blur(8px); border: 1px solid #e2e8f0;">
        <button type="submit" class="btn-save">
            <i class="fa-solid fa-floppy-disk"></i> Save All Changes
        </button>
    </div>
</form>
@endsection
