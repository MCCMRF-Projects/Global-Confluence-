@extends('layouts.admin_cms')

@section('header_title', 'Stall Booking & Merchandise CMS')

@section('content')
<style>
    .details-admin-wrap {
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
    $detailsBadge = $settings['stall_details_badge'] ?? 'Conference Opportunities & Brochures';
    $detailsTitle = $settings['stall_details_title'] ?? 'Stall Booking & Merchandise';
    $detailsSubtitle = $settings['stall_details_subtitle'] ?? 'Partnership Avenues, Tariff Details & Sponsorship Opportunities | Global One Health Confluence 2026';
    $detailsEmptyText = $settings['stall_details_empty_text'] ?? 'Conference brochures will be updated soon.';
@endphp

<div class="details-admin-wrap">

    <!-- Top Action Bar -->
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
        <div>
            <h2 style="font-size: 1.7rem; font-weight: 800; color: #0a192f; margin: 0 0 4px 0;">
                <i class="fa-solid fa-file-lines" style="color: #00A896; margin-right: 8px;"></i> Stall Booking &amp; Merchandise CMS
            </h2>
            <p style="color: #64748b; font-size: 0.95rem; margin: 0;">Customize the Stall Booking &amp; Merchandise page banner and flyer(s) shown live on /stall-booking-details.</p>
        </div>
        <div style="display: flex; gap: 12px; align-items: center;">
            <a href="/stall-booking-details" target="_blank" style="background: #ffffff; color: #0f172a; border: 1.5px solid #cbd5e1; padding: 11px 20px; border-radius: 10px; font-weight: 700; font-size: 0.92rem; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> View Live Page
            </a>
        </div>
    </div>

    @if(session('success'))
        <div style="background-color: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; border-radius: 12px; padding: 16px 20px; display: flex; align-items: center; gap: 10px; font-weight: 600;">
            <i class="fa-solid fa-circle-check" style="font-size: 1.3rem;"></i> {{ session('success') }}
        </div>
    @endif

    <!-- 1. LIVE VISUAL PREVIEW (Matches /stall-booking-details) -->
    <div style="background: #f8fafc; border-radius: 20px; border: 2px solid #e2e8f0; overflow: hidden; box-shadow: 0 10px 35px rgba(15, 23, 42, 0.05); position: relative;">
        <div style="position: absolute; top: 15px; right: 20px; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1.5px; color: #00A896; background: rgba(255,255,255,0.92); padding: 5px 14px; border-radius: 20px; border: 1px solid #b2dfdb; z-index: 10;">
            <i class="fa-solid fa-eye"></i> Live Visual Preview
        </div>

        <div style="background: linear-gradient(135deg, #0a192f 0%, #0f172a 50%, #112240 100%); padding: 48px 20px 44px; text-align: center; color: #ffffff;">
            @if(!empty($detailsBadge))
                <span style="display: inline-block; padding: 4px 14px; background: rgba(0, 168, 150, 0.2); color: #2dd4bf; border: 1px solid rgba(45, 212, 191, 0.35); border-radius: 30px; font-weight: 700; font-size: 0.75rem; letter-spacing: 1.2px; text-transform: uppercase; margin-bottom: 10px;">
                    {{ $detailsBadge }}
                </span>
            @endif
            <h1 style="text-transform: uppercase; font-size: 1.85rem; font-weight: 800; letter-spacing: 1.2px; color: #ffffff; margin: 0 0 8px 0;">
                {{ $detailsTitle }}
            </h1>
            <p style="color: #cbd5e1; font-size: 0.92rem; margin: 0;">{{ $detailsSubtitle }}</p>
        </div>

        <div style="padding: 32px 25px; max-width: 720px; margin: 0 auto;">
            @forelse(($detailsFlyers ?? []) as $df)
                @if(!empty($df['image']))
                    <div style="background: #ffffff; border-radius: 14px; border: 1px solid #e2e8f0; padding: 18px; margin-bottom: 18px; text-align: center;">
                        <a href="{{ asset($df['image']) }}" target="_blank">
                            <img src="{{ asset($df['image']) }}" alt="{{ $df['title'] ?? 'Stall Booking Flyer' }}" style="width: 100%; max-height: 440px; object-fit: contain; border-radius: 10px; border: 1px solid #f1f5f9;">
                        </a>
                        @if(!empty($df['title']))
                            <div style="margin-top: 10px; font-size: 0.9rem; font-weight: 700; color: #0f172a;">{{ $df['title'] }}</div>
                        @endif
                    </div>
                @endif
            @empty
                <div style="background: #ffffff; border-radius: 14px; border: 1px solid #e2e8f0; padding: 28px; text-align: center; color: #64748b; font-size: 0.92rem;">
                    {{ $detailsEmptyText }}
                </div>
            @endforelse
        </div>
    </div>

    <!-- 2. EDIT FORM -->
    <form method="POST" action="{{ route('admin.stall_booking_details.update') }}" enctype="multipart/form-data">
        @csrf

        <!-- A. Page Banner & Header Settings -->
        <div class="admin-card-section">
            <div class="section-title">
                <i class="fa-solid fa-heading" style="color: #00A896;"></i> 1. Details Page Banner &amp; Header
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label class="form-label">Top Badge Label</label>
                    <input type="text" name="stall_details_badge" value="{{ $settings['stall_details_badge'] ?? 'Conference Opportunities & Brochures' }}" class="form-input">
                </div>
                <div>
                    <label class="form-label">Banner Title</label>
                    <input type="text" name="stall_details_title" value="{{ $settings['stall_details_title'] ?? 'Stall Booking & Merchandise' }}" class="form-input" required>
                </div>
            </div>

            <div style="margin-bottom: 18px;">
                <label class="form-label">Banner Subtitle</label>
                <input type="text" name="stall_details_subtitle" value="{{ $detailsSubtitle }}" class="form-input">
            </div>

            <div>
                <label class="form-label">Empty Notice Text (when no flyer added)</label>
                <input type="text" name="stall_details_empty_text" value="{{ $detailsEmptyText }}" class="form-input">
            </div>
        </div>

        <!-- A2. Stall Booking & Merchandise Flyers (Shown on /stall-booking-details) -->
        <div class="admin-card-section">
            <div class="section-title">
                <i class="fa-solid fa-file-image" style="color: #00A896;"></i> 2. Stall Booking &amp; Merchandise Flyers (CRUD)
            </div>
            <p style="color: #64748b; font-size: 0.9rem; margin-top: -10px; margin-bottom: 18px;">
                Upload the flyer(s) shown directly on <strong>/stall-booking-details</strong> with HD Zoom &amp; Download.
            </p>
            <input type="hidden" name="details_flyers_submitted" value="1">
            <div id="details-flyers-container">
                @forelse(($detailsFlyers ?? []) as $idx => $df)
                    <div class="item-card details-flyer-row">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                            <span style="font-weight: 800; color: #0f172a; font-size: 0.95rem;">
                                <i class="fa-solid fa-image" style="color: #00A896;"></i> Details Flyer #{{ $idx + 1 }}
                            </span>
                            <button type="button" onclick="this.closest('.details-flyer-row').remove()" style="background: #fee2e2; color: #dc2626; border: none; padding: 5px 12px; border-radius: 6px; font-size: 0.82rem; font-weight: 700; cursor: pointer;">
                                <i class="fa-solid fa-trash"></i> Remove
                            </button>
                        </div>
                        <div style="display: grid; grid-template-columns: 2fr 1fr 2fr; gap: 15px; align-items: center;">
                            <div>
                                <label class="form-label">Flyer Title</label>
                                <input type="text" name="details_flyer_titles[]" value="{{ $df['title'] ?? '' }}" class="form-input" required>
                            </div>
                            <div>
                                <label class="form-label">Current Preview</label>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    @if(!empty($df['image']))
                                        <a href="{{ asset($df['image']) }}" target="_blank">
                                            <img src="{{ asset($df['image']) }}" id="details_flyer_preview_{{ $idx }}" style="height: 70px; max-width: 110px; object-fit: contain; border-radius: 8px; border: 1.5px solid #cbd5e1; background: #fff; padding: 2px;">
                                        </a>
                                    @else
                                        <img src="" id="details_flyer_preview_{{ $idx }}" style="display: none; height: 70px; max-width: 110px; object-fit: contain; border-radius: 8px; border: 1.5px solid #cbd5e1;">
                                    @endif
                                    <input type="hidden" name="details_flyer_existing_images[]" value="{{ $df['image'] ?? '' }}">
                                </div>
                            </div>
                            <div>
                                <label class="form-label">Upload New / Replace Flyer</label>
                                <input type="file" name="details_flyer_files[]" class="form-input" accept="image/*" onchange="previewBrochureLocal(this, 'details_flyer_preview_{{ $idx }}')">
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty-details-flyer-hint" style="padding: 16px; border: 1.5px dashed #cbd5e1; border-radius: 10px; text-align: center; color: #64748b; margin-bottom: 12px;">
                        No details flyers added yet. Click below to upload one.
                    </div>
                @endforelse
            </div>
            <button type="button" class="btn-add-item" onclick="addDetailsFlyerRow()" style="margin-top: 8px;">
                <i class="fa-solid fa-plus"></i> Add Stall Booking Details Flyer
            </button>
        </div>

        <!-- Sticky Save Button Bar -->
        <div style="position: sticky; bottom: 20px; background: #ffffff; padding: 18px 25px; border-radius: 14px; border: 1.5px solid #cbd5e1; box-shadow: 0 10px 30px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; z-index: 50;">
            <span style="color: #64748b; font-size: 0.95rem; font-weight: 600;">
                <i class="fa-solid fa-circle-info" style="color: #00A896;"></i> Changes apply immediately to the Stall Booking &amp; Merchandise page.
            </span>
            <button type="submit" style="background: linear-gradient(135deg, #00A896, #028090); color: #ffffff; padding: 13px 36px; border-radius: 10px; font-weight: 800; font-size: 1.05rem; border: none; cursor: pointer; box-shadow: 0 4px 15px rgba(0, 168, 150, 0.35); display: inline-flex; align-items: center; gap: 10px;">
                <i class="fa-solid fa-floppy-disk"></i> Save Stall Booking &amp; Merchandise
            </button>
        </div>

    </form>

</div>

<script>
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

    function addDetailsFlyerRow() {
        const container = document.getElementById('details-flyers-container');
        const emptyHint = container.querySelector('.empty-details-flyer-hint');
        if (emptyHint) emptyHint.remove();
        const imgId = 'new_details_flyer_' + Date.now();
        const row = document.createElement('div');
        row.className = 'item-card details-flyer-row';
        row.innerHTML = `
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                <span style="font-weight: 800; color: #0f172a; font-size: 0.95rem;">
                    <i class="fa-solid fa-image" style="color: #00A896;"></i> New Details Flyer
                </span>
                <button type="button" onclick="this.closest('.details-flyer-row').remove()" style="background: #fee2e2; color: #dc2626; border: none; padding: 5px 12px; border-radius: 6px; font-size: 0.82rem; font-weight: 700; cursor: pointer;">
                    <i class="fa-solid fa-trash"></i> Remove
                </button>
            </div>
            <div style="display: grid; grid-template-columns: 2fr 1fr 2fr; gap: 15px; align-items: center;">
                <div>
                    <label class="form-label">Flyer Title</label>
                    <input type="text" name="details_flyer_titles[]" placeholder="e.g. Stall Bookings Open" class="form-input" required>
                </div>
                <div>
                    <label class="form-label">Preview</label>
                    <img id="${imgId}" src="" style="display: none; height: 70px; max-width: 110px; object-fit: contain; border-radius: 8px; border: 1.5px solid #cbd5e1; background: #fff; padding: 2px;">
                    <input type="hidden" name="details_flyer_existing_images[]" value="">
                </div>
                <div>
                    <label class="form-label">Upload Flyer Image</label>
                    <input type="file" name="details_flyer_files[]" class="form-input" accept="image/*" required onchange="previewBrochureLocal(this, '${imgId}')">
                </div>
            </div>
        `;
        container.appendChild(row);
    }
</script>
@endsection
