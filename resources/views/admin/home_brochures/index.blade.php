@extends('layouts.admin_cms')

@section('header_title', 'Home: Notification CMS')

@section('content')
<style>
    .hb-admin-wrap {
        display: flex;
        flex-direction: column;
        gap: 28px;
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
        box-sizing: border-box;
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
    }
    .btn-add-item:hover {
        background: #e6f7f5;
        color: #00A896;
        border-color: #00A896;
    }
</style>

@php
    $homeBrochures = is_array($homeBrochures ?? null) ? $homeBrochures : [];
    $isSectionVisible = ($settings['stall_home_show'] ?? '1') == '1';
    $sectionHeading = $settings['stall_home_title'] ?? 'Notification';
@endphp

<div class="hb-admin-wrap">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
        <div>
            <h2 style="font-size: 1.7rem; font-weight: 800; color: #0a192f; margin: 0 0 4px 0;">
                <i class="fa-solid fa-bell" style="color: #00A896; margin-right: 8px;"></i> Home: Notification Showcase
            </h2>
            <p style="color: #64748b; font-size: 0.95rem; margin: 0;">Control the Notification slider section displayed directly on the Home page.</p>
        </div>
        <a href="{{ url('/') }}#conference-brochures" target="_blank" style="background: #ffffff; color: #0f172a; border: 1.5px solid #cbd5e1; padding: 11px 20px; border-radius: 10px; font-weight: 700; font-size: 0.92rem; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-arrow-up-right-from-square"></i> View on Home Page
        </a>
    </div>

    @if(session('success'))
        <div style="background-color: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; border-radius: 12px; padding: 16px 20px; display: flex; align-items: center; gap: 10px; font-weight: 600;">
            <i class="fa-solid fa-circle-check" style="font-size: 1.3rem;"></i> {{ session('success') }}
        </div>
    @endif

    <!-- Live Preview -->
    <div style="background: #ffffff; border-radius: 18px; border: 2px solid #e2e8f0; padding: 28px; position: relative;">
        <div style="position: absolute; top: 15px; right: 20px; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1.2px; color: #00A896; background: #f0fdfa; padding: 5px 14px; border-radius: 20px; border: 1px solid #b2dfdb;">
            <i class="fa-solid fa-eye"></i> Home Section Preview ({{ $isSectionVisible ? 'Visible' : 'Hidden' }})
        </div>
        <h3 style="text-align: center; font-size: 1.5rem; font-weight: 800; color: #0f172a; margin: 8px 0 20px;">{!! $sectionHeading !!}</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px;">
            @forelse($homeBrochures as $hb)
                @if(!empty($hb['image']))
                    <div style="border: 1px solid #e2e8f0; border-radius: 12px; padding: 10px; background: #f8fafc; text-align: center;">
                        <img src="{{ asset($hb['image']) }}" alt="{{ $hb['title'] ?? 'Brochure' }}" style="height: 140px; width: 100%; object-fit: contain; border-radius: 8px; background: #fff;">
                        <div style="margin-top: 8px; font-size: 0.85rem; font-weight: 700; color: #0f172a;">{{ $hb['title'] ?? 'Conference Brochure' }}</div>
                    </div>
                @endif
            @empty
                <div style="grid-column: 1 / -1; text-align: center; color: #94a3b8; padding: 20px;">No brochure cards added yet.</div>
            @endforelse
        </div>
    </div>

    <!-- Edit Form -->
    <form method="POST" action="{{ route('admin.home_brochures.update') }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="home_brochures_submitted" value="1">

        <div class="admin-card-section">
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label class="form-label">Section Heading (HTML Supported)</label>
                    <input type="text" name="stall_home_title" value="{{ $sectionHeading }}" class="form-input" required>
                    <small style="color: #64748b; font-size: 0.78rem;">Default: <code>Notification</code></small>
                </div>
                <div>
                    <label class="form-label">Section Visibility on Home</label>
                    <select name="stall_home_show" class="form-input">
                        <option value="1" {{ ($settings['stall_home_show'] ?? '1') == '1' ? 'selected' : '' }}>Visible (Show on Home Page)</option>
                        <option value="0" {{ ($settings['stall_home_show'] ?? '1') == '0' ? 'selected' : '' }}>Hidden (Hide from Home Page)</option>
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 2fr 1.5fr 1fr; gap: 20px; margin-bottom: 24px;">
                <div>
                    <label class="form-label">Bottom Button Text</label>
                    <input type="text" name="stall_home_btn_label" value="{{ $settings['stall_home_btn_label'] ?? 'Explore Notification &rarr;' }}" class="form-input">
                </div>
                <div>
                    <label class="form-label">Bottom Button Target URL</label>
                    <input type="text" name="stall_home_btn_url" value="{{ $settings['stall_home_btn_url'] ?? '/page/stall-booking-details' }}" class="form-input">
                </div>
                <div>
                    <label class="form-label">Show Button</label>
                    <select name="stall_home_btn_show" class="form-input">
                        <option value="1" {{ ($settings['stall_home_btn_show'] ?? '1') == '1' ? 'selected' : '' }}>Show Button</option>
                        <option value="0" {{ ($settings['stall_home_btn_show'] ?? '1') == '0' ? 'selected' : '' }}>Hide Button</option>
                    </select>
                </div>
            </div>

            <h4 style="font-size: 1.1rem; font-weight: 800; color: #0f172a; margin: 15px 0 14px;">
                <i class="fa-solid fa-images" style="color: #00A896;"></i> Home Screen Brochure Image Cards
            </h4>

            <div id="home-brochures-container">
                @forelse($homeBrochures as $idx => $hb)
                    <div class="item-card home-brochure-row">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                            <span style="font-weight: 800; color: #0f172a; font-size: 0.95rem;">
                                <i class="fa-solid fa-file-image" style="color: #00A896;"></i> Home Brochure Card #<span class="home-brochure-number">{{ $idx + 1 }}</span>
                            </span>
                            <button type="button" onclick="this.closest('.home-brochure-row').remove(); updateHomeBrochureNumbers();" style="background: #fee2e2; color: #dc2626; border: none; padding: 5px 12px; border-radius: 6px; font-size: 0.82rem; font-weight: 700; cursor: pointer;">
                                <i class="fa-solid fa-trash"></i> Remove Card
                            </button>
                        </div>

                        <div style="display: grid; grid-template-columns: 1.5fr 1.5fr 1fr 2fr; gap: 15px; align-items: center;">
                            <div>
                                <label class="form-label">Card Title / Alt Text</label>
                                <input type="text" name="home_brochure_titles[]" value="{{ $hb['title'] ?? '' }}" class="form-input" required>
                            </div>
                            <div>
                                <label class="form-label">Target Link URL</label>
                                <input type="text" name="home_brochure_urls[]" value="{{ $hb['url'] ?? '/page/stall-booking-details' }}" class="form-input">
                            </div>
                            <div>
                                <label class="form-label">Current Preview (HD)</label>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    @if(!empty($hb['image']))
                                        <a href="{{ asset($hb['image']) }}" target="_blank" title="View full resolution image">
                                            <img src="{{ asset($hb['image']) }}" alt="{{ $hb['title'] ?? 'Brochure' }}" id="home_brochure_preview_img_{{ $idx }}" style="height: 70px; width: auto; max-width: 100px; object-fit: contain; border-radius: 8px; border: 1.5px solid #cbd5e1; background: #fff; padding: 2px;">
                                        </a>
                                    @else
                                        <img src="" alt="Preview" id="home_brochure_preview_img_{{ $idx }}" style="display: none; height: 70px; width: auto; max-width: 100px; object-fit: contain; border-radius: 8px; border: 1.5px solid #cbd5e1; background: #fff; padding: 2px;">
                                        <span class="no-preview-placeholder" style="color: #64748b; font-size: 0.82rem;">No image</span>
                                    @endif
                                    <input type="hidden" name="home_brochure_existing_images[]" value="{{ $hb['image'] ?? '' }}">
                                </div>
                            </div>
                            <div>
                                <label class="form-label">Upload New / Replace Image</label>
                                <input type="file" name="home_brochure_files[]" class="form-input" accept="image/*" onchange="previewHomeBrochureLocal(this, 'home_brochure_preview_img_{{ $idx }}')">
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty-home-brochures-hint" style="padding: 18px; border: 1.5px dashed #cbd5e1; border-radius: 10px; text-align: center; color: #64748b; margin-bottom: 14px; font-size: 0.9rem;">
                        No Home Brochure cards added yet. Click below to add one.
                    </div>
                @endforelse
            </div>

            <button type="button" class="btn-add-item" onclick="addHomeBrochureRow()" style="margin-top: 10px;">
                <i class="fa-solid fa-plus"></i> Add Another Home Brochure Card
            </button>
        </div>

        <div style="position: sticky; bottom: 20px; background: #ffffff; padding: 18px 25px; border-radius: 14px; border: 1.5px solid #cbd5e1; box-shadow: 0 10px 30px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; margin-top: 24px; z-index: 50;">
            <span style="color: #64748b; font-size: 0.95rem; font-weight: 600;">
                <i class="fa-solid fa-circle-info" style="color: #00A896;"></i> Changes reflect immediately on the Home page slider.
            </span>
            <button type="submit" style="background: linear-gradient(135deg, #00A896, #028090); color: #ffffff; padding: 13px 32px; border-radius: 10px; font-weight: 800; font-size: 1rem; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 10px;">
                <i class="fa-solid fa-floppy-disk"></i> Save Notification
            </button>
        </div>
    </form>
</div>

<script>
function updateHomeBrochureNumbers() {
    document.querySelectorAll('.home-brochure-row').forEach((row, idx) => {
        const numEl = row.querySelector('.home-brochure-number');
        if (numEl) numEl.textContent = idx + 1;
    });
}

function previewHomeBrochureLocal(input, targetId) {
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
            }
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function addHomeBrochureRow() {
    const container = document.getElementById('home-brochures-container');
    const emptyHint = container.querySelector('.empty-home-brochures-hint');
    if (emptyHint) emptyHint.remove();
    const count = container.querySelectorAll('.home-brochure-row').length + 1;
    const newImgId = 'new_home_brochure_img_' + Date.now();
    const row = document.createElement('div');
    row.className = 'item-card home-brochure-row';
    row.innerHTML = `
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
            <span style="font-weight: 800; color: #0f172a; font-size: 0.95rem;">
                <i class="fa-solid fa-file-image" style="color: #00A896;"></i> Home Brochure Card #<span class="home-brochure-number">${count}</span> (New)
            </span>
            <button type="button" onclick="this.closest('.home-brochure-row').remove(); updateHomeBrochureNumbers();" style="background: #fee2e2; color: #dc2626; border: none; padding: 5px 12px; border-radius: 6px; font-size: 0.82rem; font-weight: 700; cursor: pointer;">
                <i class="fa-solid fa-trash"></i> Remove Card
            </button>
        </div>
        <div style="display: grid; grid-template-columns: 1.5fr 1.5fr 1fr 2fr; gap: 15px; align-items: center;">
            <div>
                <label class="form-label">Card Title / Alt Text</label>
                <input type="text" name="home_brochure_titles[]" placeholder="e.g. Conference Brochure" class="form-input" required>
            </div>
            <div>
                <label class="form-label">Target Link URL</label>
                <input type="text" name="home_brochure_urls[]" value="/page/stall-booking-details" class="form-input">
            </div>
            <div>
                <label class="form-label">Instant HD Preview</label>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <img id="${newImgId}" src="" alt="Preview" style="display: none; height: 70px; width: auto; max-width: 100px; object-fit: contain; border-radius: 8px; border: 1.5px solid #cbd5e1; background: #fff; padding: 2px;">
                    <span class="no-preview-placeholder" style="color: #64748b; font-size: 0.82rem;">Select image</span>
                    <input type="hidden" name="home_brochure_existing_images[]" value="">
                </div>
            </div>
            <div>
                <label class="form-label">Upload New Image</label>
                <input type="file" name="home_brochure_files[]" class="form-input" accept="image/*" required onchange="previewHomeBrochureLocal(this, '${newImgId}')">
            </div>
        </div>
    `;
    container.appendChild(row);
    updateHomeBrochureNumbers();
}
</script>
@endsection
