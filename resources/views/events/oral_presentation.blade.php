@extends('layouts.app')

@section('content')

@include('sections.topbar')
@include('sections.navbar')

@php
    $oralSettings = \App\Models\SiteSetting::where('group', 'oral_presentation')->pluck('value', 'key')->toArray();
@endphp

<!-- Page Banner -->
<div class="page-banner" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); padding: 65px 20px; text-align: center; color: #fff; position: relative;">
    <div class="page-banner-content">
        <h1 style="text-transform: uppercase; font-size: 2.4rem; font-weight: 800; letter-spacing: 1.5px; color: #ffffff; margin: 0;">
            {{ $oralSettings['oral_banner_title'] ?? 'ORAL PRESENTATION' }}
        </h1>
    </div>
</div>

<style>
    .event-page-container {
        padding: 60px 20px;
        max-width: 1100px;
        margin: 0 auto;
        font-family: 'Poppins', 'Inter', system-ui, sans-serif;
        color: #334155;
    }
    .event-page-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 15px 35px rgba(15, 23, 42, 0.05);
        padding: 45px;
        margin-bottom: 30px;
    }
    .announcement-box {
        background: #f0fdf4;
        border-left: 4px solid #10b981;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 35px;
        font-size: 1.05rem;
        line-height: 1.8;
        color: #334155;
    }
    .spec-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin: 30px 0;
    }
    .spec-card {
        background: #f8fafc;
        border-left: 4px solid #00A896;
        border-radius: 12px;
        padding: 20px;
    }
    .spec-card h4 {
        color: #0f172a;
        font-size: 1.05rem;
        font-weight: 700;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .spec-card p {
        font-size: 0.95rem;
        color: #475569;
        margin: 0;
        line-height: 1.6;
    }
    .section-title {
        font-size: 1.5rem;
        font-weight: 800;
        color: #0f172a;
        margin-top: 35px;
        margin-bottom: 20px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .guideline-list {
        list-style: none;
        padding: 0;
        margin: 20px 0;
    }
    .guideline-list li {
        position: relative;
        padding-left: 32px;
        margin-bottom: 14px;
        font-size: 1rem;
        line-height: 1.7;
        color: #334155;
    }
    .guideline-list li i {
        position: absolute;
        left: 0;
        top: 4px;
        color: #00A896;
        font-size: 1.1rem;
    }
    .formatting-card {
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        padding: 25px;
        margin: 25px 0;
    }
    .formatting-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 15px;
        margin-top: 15px;
    }
    .fmt-item {
        background: #ffffff;
        padding: 12px 16px;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        font-size: 0.92rem;
    }
    .fmt-item strong {
        color: #0f172a;
        display: block;
        font-size: 0.82rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 4px;
    }
</style>

<div class="event-page-container">
    <div class="event-page-card">
        <h2 style="font-size: 1.9rem; font-weight: 800; color: #0f172a; margin-bottom: 16px; border-bottom: 3px solid #00A896; padding-bottom: 12px; display: inline-block;">
            {{ $oralSettings['oral_section_title'] ?? 'Abstract Submission & Oral Presentation Guidelines' }}
        </h2>

        <!-- Quick Jump Navigation -->
        <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 24px;">
            <a href="#oral-guidelines" style="display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; border-radius: 999px; background: #f1f5f9; color: #0f172a; font-size: 0.85rem; font-weight: 600; text-decoration: none; border: 1px solid #e2e8f0;">
                <i class="fa-solid fa-file-word" style="color: #00A896;"></i> {{ $oralSettings['oral_submission_heading'] ?? 'Submission Guidelines' }}
            </a>
            <a href="#oral-formatting" style="display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; border-radius: 999px; background: #f1f5f9; color: #0f172a; font-size: 0.85rem; font-weight: 600; text-decoration: none; border: 1px solid #e2e8f0;">
                <i class="fa-solid fa-sliders" style="color: #00A896;"></i> {{ $oralSettings['oral_fmt_heading'] ?? 'Document Formatting Specifications' }}
            </a>
            <a href="#oral-specs" style="display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; border-radius: 999px; background: #f1f5f9; color: #0f172a; font-size: 0.85rem; font-weight: 600; text-decoration: none; border: 1px solid #e2e8f0;">
                <i class="fa-solid fa-microphone" style="color: #00A896;"></i> {{ $oralSettings['oral_guide_heading'] ?? 'Oral Presentation Guidelines' }}
            </a>
            <a href="#oral-conduct" style="display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; border-radius: 999px; background: #f1f5f9; color: #0f172a; font-size: 0.85rem; font-weight: 600; text-decoration: none; border: 1px solid #e2e8f0;">
                <i class="fa-solid fa-comments" style="color: #00A896;"></i> Delivery &amp; Conduct
            </a>
        </div>

        <!-- Abstract Submission Announcement -->
        <div class="announcement-box">
            <h3 style="font-size: 1.25rem; font-weight: 700; color: #0f172a; margin-bottom: 10px; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-bullhorn" style="color: #10b981;"></i> {{ $oralSettings['oral_announcement_title'] ?? 'Abstract Submission Call' }}
            </h3>
            <p style="margin: 0;">
                {{ $oralSettings['oral_announcement'] ?? 'We are delighted to announce the "International Conference on..." and invite abstract submissions from scientists, academicians, industry professionals, research scholars, and students working in the broader theme of One Health. This global gathering strives to provide a platform for dissemination of innovative research, and exchange of ideas and scientific discussions. Participants are encouraged to share their work through oral or poster presentations.' }}
            </p>
        </div>

        <!-- Submission Guidelines -->
        <div id="oral-guidelines" class="section-title">
            <i class="fa-solid fa-file-word" style="color: #00A896;"></i> {{ $oralSettings['oral_submission_heading'] ?? 'Submission Guidelines' }}
        </div>

        @php
            $oralItems = !empty($oralSettings['oral_guidelines_json']) ? json_decode($oralSettings['oral_guidelines_json'], true) : null;
        @endphp

        <ul class="guideline-list">
            @if(!empty($oralItems) && is_array($oralItems))
                @foreach($oralItems as $item)
                    @php
                        $formattedItem = preg_replace(
                            '/\b(Track\s*1\s*\(Medical\s+Practitioners\))/i',
                            '<span style="display:inline-flex;align-items:center;gap:5px;background:#dcfce7;color:#166534;border:1px solid #86efac;border-radius:999px;padding:1px 10px;font-size:0.86rem;font-weight:700;margin:0 2px;">$1</span>',
                            $item
                        );
                        $formattedItem = preg_replace(
                            '/\b(Track\s*6\s*\(Industry\))/i',
                            '<span style="display:inline-flex;align-items:center;gap:5px;background:#fef3c7;color:#92400e;border:1px solid #fcd34d;border-radius:999px;padding:1px 10px;font-size:0.86rem;font-weight:700;margin:0 2px;">$1</span>',
                            $formattedItem
                        );
                    @endphp
                    <li><i class="fa-solid fa-circle-check"></i> {!! $formattedItem !!}</li>
                @endforeach
            @else
                <li><i class="fa-solid fa-circle-check"></i> Submit the abstract in MS-Word format. The abstract should be <strong>250–300 words</strong> in length.</li>
                <li><i class="fa-solid fa-circle-check"></i> Author names with institutional affiliations are to be provided immediately below the title.</li>
                <li><i class="fa-solid fa-circle-check"></i> Provide the email ID of the corresponding author.</li>
                <li><i class="fa-solid fa-circle-check"></i> Presenting author is to be marked with <strong>#</strong> and corresponding author with <strong>*</strong></li>
                <li><i class="fa-solid fa-circle-check"></i> Include <strong>5 to 6 keywords</strong> at the end of the abstract.</li>
                <li><i class="fa-solid fa-circle-check"></i> Upload the Abstract using the designated Google Form submission portal.</li>
                <li><i class="fa-solid fa-circle-check"></i> Abstracts will be considered only after receipt of registration fee.</li>
            @endif
        </ul>

        <!-- Formatting Card -->
        <div id="oral-formatting" class="formatting-card">
            <h4 style="margin: 0 0 10px; font-weight: 700; color: #0f172a; font-size: 1.05rem;">
                <i class="fa-solid fa-sliders" style="color: #00A896; margin-right: 6px;"></i> {{ $oralSettings['oral_fmt_heading'] ?? 'Document Formatting Specifications' }}
            </h4>
            <div class="formatting-grid">
                <div class="fmt-item">
                    <strong>{{ $oralSettings['oral_fmt_title_label'] ?? 'Title Format' }}</strong>
                    {{ $oralSettings['oral_fmt_title_val'] ?? 'Times New Roman, 14 pt, Bold, Centered' }}
                </div>
                <div class="fmt-item">
                    <strong>{{ $oralSettings['oral_fmt_authors_label'] ?? 'Authors & Affiliations' }}</strong>
                    {{ $oralSettings['oral_fmt_authors_val'] ?? 'Times New Roman, 12 pt, Italic, Centered' }}
                </div>
                <div class="fmt-item">
                    <strong>{{ $oralSettings['oral_fmt_body_label'] ?? 'Body Text' }}</strong>
                    {{ $oralSettings['oral_fmt_body_val'] ?? 'Times New Roman, 12 pt, Justified' }}
                </div>
                <div class="fmt-item">
                    <strong>{{ $oralSettings['oral_fmt_spacing_label'] ?? 'Line Spacing' }}</strong>
                    {{ $oralSettings['oral_fmt_spacing_val'] ?? '1.5 Line Spacing' }}
                </div>
            </div>
        </div>

        <!-- Oral Presentation Guidelines -->
        <div id="oral-specs" class="section-title">
            <i class="fa-solid fa-microphone" style="color: #00A896;"></i> {{ $oralSettings['oral_guide_heading'] ?? 'Oral Presentation Guidelines' }}
        </div>

        <!-- Quick Specs Cards -->
        <div class="spec-grid">
            <div class="spec-card">
                <h4><i class="fa-solid fa-clock" style="color: #00A896;"></i> {{ $oralSettings['oral_slot_title'] ?? 'Time & Presentation Slot' }}</h4>
                <p>{!! nl2br(e($oralSettings['oral_slot_desc'] ?? "10 minutes presentation + 5 minutes Q&A.\nArrive 15 mins early to load slides with tech team.")) !!}</p>
            </div>
            <div class="spec-card">
                <h4><i class="fa-solid fa-file-powerpoint" style="color: #00A896;"></i> {{ $oralSettings['oral_slide_title'] ?? 'Slide Format & Length' }}</h4>
                <p>{!! nl2br(e($oralSettings['oral_slide_desc'] ?? 'PowerPoint or PDF (16:9 ratio). Max 10–12 slides for a 10-minute talk (1 slide/min).')) !!}</p>
            </div>
            <div class="spec-card">
                <h4><i class="fa-solid fa-font" style="color: #00A896;"></i> {{ $oralSettings['oral_design_title'] ?? 'Slide Design' }}</h4>
                <p>{!! nl2br(e($oralSettings['oral_design_desc'] ?? 'Minimum 24 pt font. One key message per slide. Use high-contrast colors & clear charts.')) !!}</p>
            </div>
        </div>

        @php
            $defaultDelivery = [
                'Do not read directly from slides or a script.',
                'Speak clearly at a steady pace and rehearse beforehand.',
                'Session chairs will signal at 2 mins remaining; presentations exceeding time limits will be stopped.',
                'No promotional material unrelated to the topic.',
            ];
            $deliveryItems = !empty($oralSettings['oral_delivery_items']) ? json_decode($oralSettings['oral_delivery_items'], true) : $defaultDelivery;
            if (!is_array($deliveryItems) || empty($deliveryItems)) $deliveryItems = $defaultDelivery;

            $defaultConduct = [
                'Presentations must be delivered in English.',
                'Include title, author name, affiliation & conflict-of-interest disclosure on slides 1 & 2.',
                'Add a final "Key Takeaways" slide with contact details.',
                'Be respectful in Q&A and acknowledge funding sources & co-authors.',
            ];
            $conductItems = !empty($oralSettings['oral_conduct_items']) ? json_decode($oralSettings['oral_conduct_items'], true) : $defaultConduct;
            if (!is_array($conductItems) || empty($conductItems)) $conductItems = $defaultConduct;
        @endphp

        <!-- Delivery & Conduct Rules -->
        <div id="oral-conduct" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 25px; margin-top: 25px;">
            <div style="background: #f8fafc; padding: 25px; border-radius: 12px; border: 1px solid #e2e8f0;">
                <h4 style="color: #0f172a; font-weight: 700; margin-bottom: 12px; font-size: 1.1rem; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-comments" style="color: #00A896;"></i> {{ $oralSettings['oral_delivery_title'] ?? 'Presentation Delivery' }}
                </h4>
                <ul class="guideline-list" style="margin: 0;">
                    @foreach($deliveryItems as $dItem)
                        <li><i class="fa-solid fa-check" style="font-size: 0.9rem;"></i> {{ $dItem }}</li>
                    @endforeach
                </ul>
            </div>

            <div style="background: #f8fafc; padding: 25px; border-radius: 12px; border: 1px solid #e2e8f0;">
                <h4 style="color: #0f172a; font-weight: 700; margin-bottom: 12px; font-size: 1.1rem; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-earth-americas" style="color: #00A896;"></i> {{ $oralSettings['oral_conduct_title'] ?? 'Language & Conduct' }}
                </h4>
                <ul class="guideline-list" style="margin: 0;">
                    @foreach($conductItems as $cItem)
                        <li><i class="fa-solid fa-check" style="font-size: 0.9rem;"></i> {{ $cItem }}</li>
                    @endforeach
                </ul>
            </div>
        </div>

    </div>
</div>

@include('sections.footer')

@endsection
