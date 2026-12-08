@extends('layouts.admin_cms')

@section('header_title', 'Our Participants Settings')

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
        background: linear-gradient(180deg, #009688 0%, #00796b 100%);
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
        color: #009688;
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
        border-color: #009688;
        outline: none;
        box-shadow: 0 0 0 3px rgba(0, 150, 136, 0.1);
    }

    .btn-save {
        background: #009688;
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
        background: #00796b;
        transform: translateY(-1px);
    }

    .btn-add {
        background: #f1f5f9;
        color: #0f172a;
        border: 1px dashed #cbd5e1;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-add:hover {
        background: #e2e8f0;
        border-color: #009688;
        color: #009688;
    }

    .btn-delete-item {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.2);
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
    }
    .btn-delete-item:hover {
        background: #ef4444;
        color: #ffffff;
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

    .card-box-item {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
        position: relative;
    }
    .badge-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #009688;
        color: #ffffff;
        font-weight: 800;
        font-size: 0.85rem;
        padding: 4px 12px;
        border-radius: 20px;
        margin-bottom: 15px;
    }

    @media (max-width: 768px) {
        .grid-2, .grid-3 { grid-template-columns: 1fr; }
    }
</style>

<div class="page-title">Our Participants (Who Can Attend)</div>

@if(session('success'))
    <div class="success-alert">
        <i class="fa-solid fa-circle-check" style="font-size: 1.2rem;"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif

@php
    $partTag = $settings['part_tag'] ?? 'WHO CAN ATTEND';
    $partTitle = $settings['part_title'] ?? 'Our Participants';
    $partSub = $settings['part_sub'] ?? 'Join the confluence to bridge microbes, molecules & mankind for a sustainable future.';
    $partPreviewItems = [];
    for ($pi = 1; $pi <= 20; $pi++) {
        if (!empty($settings['part_' . $pi . '_label'])) {
            $partPreviewItems[] = [
                'label' => $settings['part_' . $pi . '_label'],
                'icon' => $settings['part_' . $pi . '_icon'] ?? 'fa-solid fa-user',
            ];
        }
    }
@endphp

<!-- Live Visual Preview -->
<div style="background: #ffffff; border: 2px solid #e2e8f0; border-radius: 16px; padding: 30px 24px; margin-bottom: 26px; position: relative; box-shadow: 0 8px 24px rgba(15,23,42,0.04);">
    <div style="position: absolute; top: 14px; right: 18px; font-size: 0.72rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; color: #009688; background: #e6f7f5; padding: 4px 12px; border-radius: 20px; border: 1px solid #b2dfdb;">
        <i class="fa-solid fa-eye"></i> Live Visual Preview
    </div>
    <div style="text-align: center; max-width: 700px; margin: 0 auto 26px;">
        <div id="previewPartTag" style="font-size: 0.78rem; font-weight: 800; color: #009688; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 6px;">{{ $partTag }}</div>
        <h3 id="previewPartTitle" style="font-size: 1.75rem; font-weight: 900; color: #112340; margin: 0 0 8px 0;">{{ $partTitle }}</h3>
        <div style="width: 45px; height: 3.5px; background: #009688; margin: 0 auto 12px; border-radius: 2px;"></div>
        <p id="previewPartSub" style="font-size: 0.92rem; color: #64748b; margin: 0;">{{ $partSub }}</p>
    </div>
    <div id="previewParticipantsGrid" style="display: flex; gap: 14px; flex-wrap: wrap; justify-content: center;">
        @foreach($partPreviewItems as $pItem)
            <div style="flex: 1; min-width: 155px; max-width: 210px; background: #ffffff; padding: 24px 14px; border-radius: 14px; text-align: center; border: 1px solid #e2e8f0; box-shadow: 0 6px 18px rgba(0,0,0,0.03); display: flex; flex-direction: column; align-items: center;">
                <div style="width: 54px; height: 54px; border-radius: 50%; background: rgba(0,150,136,0.12); display: flex; justify-content: center; align-items: center; margin-bottom: 14px;">
                    <i class="{{ $pItem['icon'] }}" style="font-size: 1.3rem; color: #009688;"></i>
                </div>
                <div style="font-size: 0.9rem; color: #112340; line-height: 1.4; font-weight: 700;">{!! nl2br(e($pItem['label'])) !!}</div>
            </div>
        @endforeach
    </div>
</div>

<form method="POST" action="{{ route('admin.objectives.update') }}">
    @csrf

    <!-- WHO CAN ATTEND (PARTICIPANTS) -->
    <div class="config-card">
        <div class="card-header">
            <div class="card-title">
                <i class="fa-solid fa-users"></i>
                Who Can Attend (Our Participants)
            </div>
            <button type="button" class="btn-add" onclick="addParticipantItem()">
                <i class="fa-solid fa-plus"></i> Add Category Card
            </button>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Tagline (Top Text)</label>
                <input type="text" name="part_tag" class="form-control" value="{{ $partTag }}" oninput="document.getElementById('previewPartTag').textContent = this.value">
            </div>
            <div class="form-group">
                <label class="form-label">Main Heading Title</label>
                <input type="text" name="part_title" class="form-control" value="{{ $partTitle }}" oninput="document.getElementById('previewPartTitle').textContent = this.value">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Section Subtitle / Description</label>
            <input type="text" name="part_sub" class="form-control" value="{{ $partSub }}" oninput="document.getElementById('previewPartSub').textContent = this.value">
        </div>

        <div id="participants-wrapper">
            @for($i = 1; $i <= 20; $i++)
                @if(isset($settings['part_' . $i . '_label']))
                <div class="card-box-item participant-item">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                        <div class="badge-item"><i class="fa-solid fa-user"></i> Participant Category #{{ $i }}</div>
                        <button type="button" class="btn-delete-item" onclick="this.closest('.card-box-item').remove(); syncParticipantsPreview();"><i class="fa-solid fa-trash"></i> Delete</button>
                    </div>
                    <div class="grid-2">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label">Category Name / Label (line breaks supported)</label>
                            <textarea name="part_labels[]" rows="2" class="form-control" oninput="syncParticipantsPreview()" style="resize: vertical;">{{ $settings['part_' . $i . '_label'] }}</textarea>
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label">FontAwesome Icon Class</label>
                            <input type="text" name="part_icons[]" class="form-control" value="{{ $settings['part_' . $i . '_icon'] ?? 'fa-solid fa-user' }}" oninput="syncParticipantsPreview()">
                        </div>
                    </div>
                </div>
                @endif
            @endfor
        </div>
    </div>

    <!-- Sticky Save Button -->
    <div style="position: sticky; bottom: 20px; z-index: 100; text-align: right; background: rgba(255,255,255,0.9); padding: 15px; border-radius: 12px; box-shadow: 0 5px 25px rgba(0,0,0,0.1); backdrop-filter: blur(8px); border: 1px solid #e2e8f0;">
        <button type="submit" class="btn-save">
            <i class="fa-solid fa-floppy-disk"></i> Save All Changes
        </button>
    </div>
</form>

<script>
function syncParticipantsPreview() {
    const grid = document.getElementById('previewParticipantsGrid');
    if (!grid) return;
    const rows = document.querySelectorAll('#participants-wrapper .participant-item');
    grid.innerHTML = Array.from(rows).map(row => {
        const label = (row.querySelector('[name="part_labels[]"]')?.value || '').trim();
        const icon = (row.querySelector('[name="part_icons[]"]')?.value || 'fa-solid fa-user').trim();
        if (!label) return '';
        const escaped = label.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/\r?\n/g,'<br>');
        const safeIcon = icon.replace(/"/g, '&quot;');
        return `<div style="flex:1;min-width:155px;max-width:210px;background:#ffffff;padding:24px 14px;border-radius:14px;text-align:center;border:1px solid #e2e8f0;box-shadow:0 6px 18px rgba(0,0,0,0.03);display:flex;flex-direction:column;align-items:center;">
            <div style="width:54px;height:54px;border-radius:50%;background:rgba(0,150,136,0.12);display:flex;justify-content:center;align-items:center;margin-bottom:14px;">
                <i class="${safeIcon}" style="font-size:1.3rem;color:#009688;"></i>
            </div>
            <div style="font-size:0.9rem;color:#112340;line-height:1.4;font-weight:700;">${escaped}</div>
        </div>`;
    }).join('');
}

function addParticipantItem() {
    const html = `
    <div class="card-box-item participant-item">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <div class="badge-item"><i class="fa-solid fa-user"></i> New Participant Category</div>
            <button type="button" class="btn-delete-item" onclick="this.closest('.card-box-item').remove(); syncParticipantsPreview();"><i class="fa-solid fa-trash"></i> Delete</button>
        </div>
        <div class="grid-2">
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Category Name / Label (line breaks supported)</label>
                <textarea name="part_labels[]" rows="2" class="form-control" placeholder="Category Name" oninput="syncParticipantsPreview()" style="resize: vertical;"></textarea>
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">FontAwesome Icon Class</label>
                <input type="text" name="part_icons[]" class="form-control" value="fa-solid fa-user" placeholder="fa-solid fa-graduation-cap" oninput="syncParticipantsPreview()">
            </div>
        </div>
    </div>`;
    document.getElementById('participants-wrapper').insertAdjacentHTML('beforeend', html);
}
</script>
@endsection
