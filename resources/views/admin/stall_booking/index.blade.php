@extends('layouts.admin_cms')

@section('header_title', 'Sponsors Showcase CMS')

@section('content')
<style>
    .stall-admin-wrap {
        display: flex;
        flex-direction: column;
        gap: 30px;
    }

    .admin-card-section {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        padding: 30px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.03);
    }

    .form-label {
        display: block;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 8px;
        font-size: 0.92rem;
    }

    .form-input {
        width: 100%;
        padding: 11px 15px;
        border: 1.5px solid #cbd5e1;
        border-radius: 8px;
        font-size: 0.95rem;
        color: #0f172a;
        font-family: inherit;
        transition: border-color 0.2s;
    }

    .form-input:focus {
        border-color: #00A896;
        outline: none;
    }

    .item-card {
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 16px;
        transition: all 0.2s ease;
    }

    .item-card:hover {
        border-color: #cbd5e1;
        background: #ffffff;
    }

    .section-title {
        margin: 0 0 18px 0;
        font-size: 1.25rem;
        font-weight: 700;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 10px;
        border-bottom: 2px solid #f1f5f9;
        padding-bottom: 12px;
    }

    .btn-add-item {
        background: #f1f5f9;
        color: #0f172a;
        border: 1.5px dashed #94a3b8;
        padding: 12px 20px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.95rem;
        cursor: pointer;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.2s;
    }

    .btn-add-item:hover {
        background: #e6f7f5;
        color: #00A896;
        border-color: #00A896;
    }
</style>

@php
    $bannerTitle = $settings['stall_banner_title'] ?? 'OUR SPONSORS';
    $bannerSubtitle = $settings['stall_banner_subtitle'] ?? 'Our Sponsors & Industry Partners | Global One Health Confluence 2026';
    
    $brochureList = is_array($brochures ?? null) ? $brochures : [];
    $sponsorList = is_array($sponsors ?? null) ? $sponsors : [];
    $emptyText = $settings['stall_empty_text'] ?? 'Sponsor details will be updated soon.';

    $sponsorsBadge = $settings['stall_sponsors_badge'] ?? 'Sponsored By';
    $sponsorsTitle = $settings['stall_sponsors_title'] ?? 'Our Sponsors';
    $ctaText = $settings['stall_cta_text'] ?? 'Interested in partnering or booking an exhibition stall?';
    $ctaBtnLabel = $settings['stall_cta_btn_label'] ?? 'Contact Sponsorship Committee';
    $ctaBtnUrl = $settings['stall_cta_btn_url'] ?? '/contact';
@endphp

<div class="stall-admin-wrap">

    <!-- Top Action Bar -->
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
        <div>
            <h2 style="font-size: 1.7rem; font-weight: 800; color: #0a192f; margin: 0 0 4px 0;">
                <i class="fa-solid fa-handshake" style="color: #00A896; margin-right: 8px;"></i> Our Sponsors CMS
            </h2>
            <p style="color: #64748b; font-size: 0.95rem; margin: 0;">Customize the Our Sponsors page banner, empty notice, and sponsorship flyers in real time.</p>
        </div>
        <div style="display: flex; gap: 12px; align-items: center;">
            <a href="/stall-booking-and-merchandise" target="_blank" style="background: #ffffff; color: #0f172a; border: 1.5px solid #cbd5e1; padding: 11px 20px; border-radius: 10px; font-weight: 700; font-size: 0.92rem; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> View Live Page
            </a>
        </div>
    </div>

    @if(session('success'))
        <div style="background-color: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; border-radius: 12px; padding: 16px 20px; display: flex; align-items: center; gap: 10px; font-weight: 600;">
            <i class="fa-solid fa-circle-check" style="font-size: 1.3rem;"></i> {{ session('success') }}
        </div>
    @endif

    <!-- 1. LIVE VISUAL PREVIEW -->
    <div style="background: #f8fafc; border-radius: 20px; border: 2px solid #e2e8f0; overflow: hidden; box-shadow: 0 10px 35px rgba(15, 23, 42, 0.06); position: relative;">
        <div style="position: absolute; top: 15px; right: 20px; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1.5px; color: #00A896; background: rgba(255, 255, 255, 0.9); padding: 5px 14px; border-radius: 20px; border: 1px solid #b2dfdb; z-index: 10;">
            <i class="fa-solid fa-eye"></i> Live Visual Preview
        </div>

        <!-- Banner Preview -->
        <div style="background: linear-gradient(135deg, #0a192f 0%, #0f172a 50%, #112240 100%); padding: 50px 20px 45px; text-align: center; color: #ffffff;">
            <h1 style="text-transform: uppercase; font-size: 1.8rem; font-weight: 800; letter-spacing: 1px; color: #ffffff; margin: 0 0 8px 0;">
                {{ $bannerTitle }}
            </h1>
            <p style="color: #cbd5e1; font-size: 0.95rem; margin: 0; font-weight: 400;">
                {{ $bannerSubtitle }}
            </p>
        </div>

        <!-- Content Preview Container -->
        <div style="padding: 35px 25px; max-width: 900px; margin: 0 auto;">
            <div style="background: #ffffff; border-radius: 16px; border: 1px solid #e2e8f0; padding: 30px 24px;">
                <div style="text-align: center; margin-bottom: 24px;">
                    @if(!empty($sponsorsBadge))
                        <span style="background: #e6f7f5; color: #00A896; font-size: 0.72rem; font-weight: 800; padding: 4px 14px; border-radius: 20px; text-transform: uppercase; letter-spacing: 1px; display: inline-block; margin-bottom: 8px;">{{ $sponsorsBadge }}</span>
                    @endif
                    <h2 style="font-size: 1.45rem; font-weight: 800; color: #0f172a; margin: 0;">{{ $sponsorsTitle }}</h2>
                    <div style="width: 45px; height: 3px; background: #00A896; margin: 10px auto 0; border-radius: 2px;"></div>
                </div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 18px;">
                    @forelse($brochureList as $b)
                        @if(!empty($b['image']))
                            <div style="background: #f8fbfa; border-radius: 12px; border: 1.5px solid #e2e8f0; padding: 20px 16px; text-align: center; display: flex; align-items: center; justify-content: center;">
                                <img src="{{ asset($b['image']) }}" alt="{{ $b['title'] ?? 'Sponsor' }}" style="max-width: 100%; max-height: 75px; object-fit: contain; mix-blend-mode: multiply;">
                            </div>
                        @endif
                    @empty
                        <div style="grid-column: 1 / -1; text-align: center; color: #94a3b8; font-size: 0.9rem; padding: 14px;">
                            {{ $emptyText }}
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- 2. EDIT FORM -->
    <form method="POST" action="{{ route('admin.stall_booking.update') }}" enctype="multipart/form-data">
        @csrf

        <!-- Section 1: Hero Banner & Notice Settings -->
        <div class="admin-card-section">
            <div class="section-title">
                <i class="fa-solid fa-heading" style="color: #00A896;"></i> 1. Hero Banner &amp; Empty Notice Settings
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 18px;">
                <div>
                    <label class="form-label">Banner Title</label>
                    <input type="text" name="stall_banner_title" value="{{ $bannerTitle }}" class="form-input" required>
                </div>
                <div>
                    <label class="form-label">Banner Subtitle</label>
                    <input type="text" name="stall_banner_subtitle" value="{{ $bannerSubtitle }}" class="form-input" required>
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 18px;">
                <div>
                    <label class="form-label">Section Badge Pill (e.g. SPONSORED BY)</label>
                    <input type="text" name="stall_sponsors_badge" value="{{ $sponsorsBadge }}" class="form-input">
                </div>
                <div>
                    <label class="form-label">Section Heading Title</label>
                    <input type="text" name="stall_sponsors_title" value="{{ $sponsorsTitle }}" class="form-input">
                </div>
            </div>
            <div>
                <label class="form-label">Notice When No Sponsors Added</label>
                <input type="text" name="stall_empty_text" value="{{ $emptyText }}" class="form-input" required>
            </div>
        </div>

        <!-- Section 2: Our Sponsors Cards (CRUD) -->
        <div class="admin-card-section">
            <div class="section-title">
                <i class="fa-solid fa-handshake" style="color: #00A896;"></i> 2. Our Sponsors Cards (CRUD)
            </div>
            <p style="color: #64748b; font-size: 0.9rem; margin-top: -8px; margin-bottom: 20px;">
                Add sponsor logos and names displayed in the Our Sponsors card grid.
            </p>

            <div id="brochures-container">
                @forelse($brochureList as $idx => $brochure)
                    <div class="item-card brochure-row">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                            <span style="font-weight: 800; color: #0f172a; font-size: 0.95rem;">
                                <i class="fa-solid fa-image" style="color: #00A896;"></i> Sponsor #<span class="brochure-number">{{ $idx + 1 }}</span>
                            </span>
                            <button type="button" onclick="this.closest('.brochure-row').remove(); updateBrochureNumbers();" style="background: #fee2e2; color: #dc2626; border: none; padding: 5px 12px; border-radius: 6px; font-size: 0.82rem; font-weight: 700; cursor: pointer;">
                                <i class="fa-solid fa-trash"></i> Remove
                            </button>
                        </div>

                        <div style="display: grid; grid-template-columns: 2fr 1fr 2fr; gap: 15px; align-items: center;">
                            <div>
                                <label class="form-label">Sponsor Name / Alt Text (Hidden on UI)</label>
                                <input type="text" name="brochure_titles[]" value="{{ $brochure['title'] ?? '' }}" class="form-input">
                            </div>
                            <div>
                                <label class="form-label">Logo Preview</label>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    @if(!empty($brochure['image']))
                                        <a href="{{ asset($brochure['image']) }}" target="_blank" title="View HD image">
                                            <img src="{{ asset($brochure['image']) }}" id="brochure_preview_img_{{ $idx }}" style="height: 75px; max-width: 120px; object-fit: contain; border-radius: 8px; border: 1.5px solid #cbd5e1; background: #fff; padding: 2px;">
                                        </a>
                                    @else
                                        <img src="" id="brochure_preview_img_{{ $idx }}" style="display: none; height: 75px; max-width: 120px; object-fit: contain; border-radius: 8px; border: 1.5px solid #cbd5e1;">
                                        <span class="no-preview-placeholder" style="color: #64748b; font-size: 0.82rem;">No image</span>
                                    @endif
                                    <input type="hidden" name="brochure_existing_images[]" value="{{ $brochure['image'] ?? '' }}">
                                </div>
                            </div>
                            <div>
                                <label class="form-label">Upload New / Replace Logo</label>
                                <input type="file" name="brochure_files[]" class="form-input" accept="image/*" onchange="previewBrochureLocal(this, 'brochure_preview_img_{{ $idx }}')">
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty-brochures-hint" style="padding: 18px; border: 1.5px dashed #cbd5e1; border-radius: 10px; text-align: center; color: #64748b; margin-bottom: 14px; font-size: 0.9rem;">
                        No sponsors added yet. Click below to add one.
                    </div>
                @endforelse
            </div>

            <button type="button" class="btn-add-item" onclick="addBrochureRow()">
                <i class="fa-solid fa-plus"></i> Add Sponsor Card
            </button>
        </div>

        <!-- Save Button Bar -->
        <div style="position: sticky; bottom: 20px; background: #ffffff; padding: 18px 25px; border-radius: 14px; border: 1.5px solid #cbd5e1; box-shadow: 0 10px 30px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; z-index: 50;">
            <span style="color: #64748b; font-size: 0.95rem; font-weight: 600;">
                <i class="fa-solid fa-circle-info" style="color: #00A896;"></i> Remember to save your changes after uploading or updating rows.
            </span>
            <button type="submit" style="background: linear-gradient(135deg, #00A896, #028090); color: #ffffff; padding: 13px 36px; border-radius: 10px; font-weight: 800; font-size: 1.05rem; border: none; cursor: pointer; box-shadow: 0 4px 15px rgba(0, 168, 150, 0.35); display: inline-flex; align-items: center; gap: 10px;">
                <i class="fa-solid fa-floppy-disk"></i> Save Our Sponsors Settings
            </button>
        </div>

    </form>

</div>

<script>
    function updateBrochureNumbers() {
        document.querySelectorAll('.brochure-row').forEach((row, idx) => {
            const numEl = row.querySelector('.brochure-number');
            if (numEl) numEl.textContent = idx + 1;
        });
    }

    function previewBrochureLocal(input, targetId) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById(targetId);
                if (img) {
                    img.src = e.target.result;
                    img.style.display = 'block';
                    const wrap = img.closest('div');
                    if (wrap) {
                        const ph = wrap.querySelector('.no-preview-placeholder');
                        if (ph) ph.style.display = 'none';
                    }
                    if (img.parentElement && img.parentElement.tagName === 'A') {
                        img.parentElement.href = e.target.result;
                    }
                }
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function addBrochureRow() {
        const container = document.getElementById('brochures-container');
        const emptyHint = container.querySelector('.empty-brochures-hint');
        if (emptyHint) emptyHint.remove();
        const count = container.querySelectorAll('.brochure-row').length + 1;
        const newImgId = 'new_brochure_img_' + Date.now();
        const row = document.createElement('div');
        row.className = 'item-card brochure-row';
        row.innerHTML = `
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                <span style="font-weight: 800; color: #0f172a; font-size: 0.95rem;">
                    <i class="fa-solid fa-image" style="color: #00A896;"></i> Sponsor #<span class="brochure-number">${count}</span> (New)
                </span>
                <button type="button" onclick="this.closest('.brochure-row').remove(); updateBrochureNumbers();" style="background: #fee2e2; color: #dc2626; border: none; padding: 5px 12px; border-radius: 6px; font-size: 0.82rem; font-weight: 700; cursor: pointer;">
                    <i class="fa-solid fa-trash"></i> Remove
                </button>
            </div>
            <div style="display: grid; grid-template-columns: 2fr 1fr 2fr; gap: 15px; align-items: center;">
                <div>
                    <label class="form-label">Sponsor Name / Alt Text (Hidden on UI)</label>
                    <input type="text" name="brochure_titles[]" placeholder="e.g. Partner / Sponsor Name" class="form-input">
                </div>
                <div>
                    <label class="form-label">Instant HD Preview</label>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <img id="${newImgId}" src="" alt="Preview" style="display: none; height: 75px; width: auto; max-width: 120px; object-fit: contain; border-radius: 8px; border: 1.5px solid #cbd5e1; background: #f8fafc; padding: 2px; image-rendering: -webkit-optimize-contrast;">
                        <span class="no-preview-placeholder" style="color: #64748b; font-size: 0.82rem;">Select image</span>
                        <input type="hidden" name="brochure_existing_images[]" value="">
                    </div>
                </div>
                <div>
                    <label class="form-label">Upload Brochure Image</label>
                    <input type="file" name="brochure_files[]" class="form-input" accept="image/*" required onchange="previewBrochureLocal(this, '${newImgId}')">
                </div>
            </div>
        `;
        container.appendChild(row);
        updateBrochureNumbers();
    }

    function updateSponsorNumbers() {
        document.querySelectorAll('.sponsor-row').forEach((row, idx) => {
            const numEl = row.querySelector('.sponsor-number');
            if (numEl) numEl.textContent = idx + 1;
        });
    }

    function addSponsorRow() {
        const container = document.getElementById('sponsors-container');
        const emptyHint = container.querySelector('.empty-sponsors-hint');
        if (emptyHint) emptyHint.remove();
        const count = container.querySelectorAll('.sponsor-row').length + 1;
        const newLogoId = 'new_sponsor_logo_' + Date.now();
        const row = document.createElement('div');
        row.className = 'item-card sponsor-row';
        row.innerHTML = `
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                <span style="font-weight: 800; color: #0f172a; font-size: 0.95rem;">
                    <i class="fa-solid fa-building" style="color: #00A896;"></i> Sponsor #<span class="sponsor-number">${count}</span> (New)
                </span>
                <button type="button" onclick="this.closest('.sponsor-row').remove(); updateSponsorNumbers();" style="background: #fee2e2; color: #dc2626; border: none; padding: 5px 12px; border-radius: 6px; font-size: 0.82rem; font-weight: 700; cursor: pointer;">
                    <i class="fa-solid fa-trash"></i> Remove
                </button>
            </div>
            <div style="display: grid; grid-template-columns: 1.5fr 1.5fr 1fr 2fr; gap: 15px; align-items: center;">
                <div>
                    <label class="form-label">Sponsor / Company Name</label>
                    <input type="text" name="sponsor_names[]" placeholder="e.g. Anderson Diagnostics" class="form-input" required>
                </div>
                <div>
                    <label class="form-label">Website / Target URL</label>
                    <input type="text" name="sponsor_links[]" placeholder="https://..." value="#" class="form-input">
                </div>
                <div>
                    <label class="form-label">Logo Preview</label>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <img id="${newLogoId}" src="" alt="Preview" style="display: none; height: 45px; max-width: 80px; object-fit: contain; border-radius: 6px; border: 1px solid #cbd5e1; padding: 3px; background: #fff;">
                        <span class="no-preview-placeholder" style="color: #64748b; font-size: 0.82rem;">Select logo</span>
                        <input type="hidden" name="sponsor_existing_logos[]" value="">
                    </div>
                </div>
                <div>
                    <label class="form-label">Upload Sponsor Logo</label>
                    <input type="file" name="sponsor_files[]" class="form-input" accept="image/*" required onchange="previewBrochureLocal(this, '${newLogoId}')">
                </div>
            </div>
        `;
        container.appendChild(row);
        updateSponsorNumbers();
    }
</script>
@endsection
