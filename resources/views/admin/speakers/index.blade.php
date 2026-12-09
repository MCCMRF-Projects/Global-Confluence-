@extends('layouts.admin_cms')

@section('header_title', 'Manage Speakers')

@section('content')
<style>
    .speaker-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 20px;
        display: flex;
        gap: 20px;
        margin-bottom: 20px;
        align-items: center;
    }
    .speaker-img {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 8px;
        flex-shrink: 0;
    }
    .speaker-info {
        flex: 1;
    }
    .speaker-title {
        font-weight: 700;
        font-size: 1.1rem;
        color: var(--admin-sidebar);
        margin-bottom: 5px;
    }
    .speaker-meta {
        font-size: 0.85rem;
        color: #64748b;
        margin-bottom: 5px;
    }
    .speaker-topic {
        font-size: 0.9rem;
        color: var(--admin-primary);
        font-weight: 600;
    }
    .speaker-actions {
        display: flex;
        gap: 10px;
    }
    .btn-icon {
        width: 35px;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        border: none;
        color: white;
        cursor: pointer;
    }
    .btn-edit { background: var(--admin-primary); }
    .btn-delete { background: #ef4444; }
    
    .nav-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 20px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 10px;
    }
    .nav-tab {
        padding: 8px 16px;
        text-decoration: none;
        color: #64748b;
        font-weight: 600;
        border-radius: 6px;
    }
    .nav-tab.active {
        background: var(--admin-primary);
        color: white;
    }

    .responsive-grid {
        display: grid;
        grid-template-columns: 1fr 350px;
        gap: 30px;
    }

    @media (max-width: 900px) {
        .responsive-grid {
            grid-template-columns: minmax(0, 1fr);
        }
        .speaker-card {
            flex-direction: column;
            align-items: flex-start;
        }
        .speaker-img {
            width: 100%;
            height: auto;
            max-width: 200px;
        }
        .speaker-actions {
            margin-top: 10px;
        }
    }
</style>

@if(session('success'))
    <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 14px 18px; border-radius: 8px; margin-bottom: 20px; font-weight: 600;">
        <i class="fa-solid fa-circle-check" style="margin-right: 8px;"></i> {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 14px 18px; border-radius: 8px; margin-bottom: 20px;">
        <ul style="margin: 0; padding-left: 18px;">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

@php
    $speakerLabels = [
        'keynote' => [
            'title' => 'Keynote',
            'banner_default' => 'KEYNOTE SPEAKERS',
            'heading_key' => 'keynote_section_heading',
            'heading_default' => 'KEYNOTE SPEAKERS',
            'subtitle_key' => 'keynote_section_subtitle',
            'subtitle_default' => 'The Minds Behind the Momentum',
            'banner_key' => 'banner_keynote_speakers_title',
        ],
        'distinguished' => [
            'title' => 'Distinguished',
            'banner_default' => 'DISTINGUISHED SPEAKERS',
            'heading_key' => 'distinguished_section_heading',
            'heading_default' => 'Distinguished Speakers',
            'subtitle_key' => 'distinguished_section_subtitle',
            'subtitle_default' => 'Global Thought Leaders & Research Pioneers',
            'banner_key' => 'banner_distinguished_speakers_title',
        ],
        'pre_conference' => [
            'title' => 'Pre-Conference',
            'banner_default' => null,
            'heading_key' => 'pre_conference_section_heading',
            'heading_default' => 'Pre-Conference Speakers',
            'subtitle_key' => 'pre_conference_section_subtitle',
            'subtitle_default' => 'Invited subject matter experts and domain leaders',
            'banner_key' => null,
        ],
    ];
    $meta = $speakerLabels[$type] ?? $speakerLabels['keynote'];
@endphp

<div class="nav-tabs">
    <a href="{{ route('admin.experts', ['type' => 'keynote']) }}" class="nav-tab {{ $type == 'keynote' ? 'active' : '' }}">Keynote Speakers</a>
    <a href="{{ route('admin.experts', ['type' => 'distinguished']) }}" class="nav-tab {{ $type == 'distinguished' ? 'active' : '' }}">Distinguished Speakers</a>
    <a href="{{ route('admin.experts', ['type' => 'pre_conference']) }}" class="nav-tab {{ $type == 'pre_conference' ? 'active' : '' }}">Pre-Conference Speakers</a>
</div>

<div class="responsive-grid">
    
    <!-- Speakers List -->
    <div>
        <div class="card" style="margin-bottom: 24px;">
            <h3 style="font-size: 1.1rem; color: var(--admin-sidebar); margin: 0 0 15px 0;">
                <i class="fa-solid fa-heading" style="color: var(--admin-primary); margin-right: 6px;"></i>
                {{ $meta['title'] }} Speakers — Page Heading &amp; Subtitle
            </h3>
            <form action="{{ route('admin.speakers.settings.update') }}" method="POST">
                @csrf
                <input type="hidden" name="type" value="{{ $type }}">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px;">
                    @if($meta['banner_key'])
                    <div>
                        <label style="display: block; margin-bottom: 6px; font-weight: 600; color: var(--admin-sidebar); font-size: 0.85rem;">Page Banner Title</label>
                        <input type="text" name="banner_title" value="{{ $settings[$meta['banner_key']] ?? $meta['banner_default'] }}" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.92rem;">
                    </div>
                    @endif
                    <div>
                        <label style="display: block; margin-bottom: 6px; font-weight: 600; color: var(--admin-sidebar); font-size: 0.85rem;">Section Heading</label>
                        <input type="text" name="section_heading" value="{{ $settings[$meta['heading_key']] ?? $meta['heading_default'] }}" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.92rem;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 6px; font-weight: 600; color: var(--admin-sidebar); font-size: 0.85rem;">Section Subtitle</label>
                        <input type="text" name="section_subtitle" value="{{ $settings[$meta['subtitle_key']] ?? $meta['subtitle_default'] }}" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.92rem;">
                    </div>
                </div>
                <div style="margin-top: 14px; text-align: right;">
                    <button type="submit" style="background: var(--admin-primary); color: white; border: none; padding: 9px 18px; border-radius: 6px; font-weight: 700; cursor: pointer; font-size: 0.88rem;">Save Headings</button>
                </div>
            </form>
        </div>

        <div class="card" style="margin-bottom: 30px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3 style="font-size: 1.2rem; color: var(--admin-sidebar); margin: 0;">Current {{ $type == 'pre_conference' ? 'Pre-Conference' : ucfirst($type) }} Speakers</h3>
                <span style="background: rgba(0, 168, 150, 0.1); color: #009688; padding: 4px 12px; border-radius: 20px; font-weight: 700; font-size: 0.85rem;">Total: {{ count($speakers) }}</span>
            </div>
            
            @if(count($speakers) > 0)
                @foreach($speakers as $speaker)
                    <div class="speaker-card">
                        @if(!empty($speaker->image_path))
                            <img src="{{ asset($speaker->image_path) }}" class="speaker-img" alt="{{ $speaker->name }}" onerror="this.onerror=null; this.src=''; this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div class="speaker-img" style="background: #f1f5f9; display: none; align-items: center; justify-content: center; color: #94a3b8; font-size: 2rem; border: 1px dashed #cbd5e1;">
                                <i class="fa-solid fa-user"></i>
                            </div>
                        @else
                            <div class="speaker-img" style="background: #f1f5f9; display: flex; align-items: center; justify-content: center; color: #94a3b8; font-size: 2rem; border: 1px dashed #cbd5e1;">
                                <i class="fa-solid fa-user"></i>
                            </div>
                        @endif
                        <div class="speaker-info">
                            <div class="speaker-title">{{ $speaker->name }}</div>
                            <div class="speaker-meta">
                                @if($speaker->h_index)<strong>H-Index:</strong> {{ $speaker->h_index }} | @endif
                                <strong>{{ $speaker->type == 'pre_conference' ? 'Affiliation' : 'University' }}:</strong> {{ $speaker->university }} |
                                @if($speaker->type != 'pre_conference')
                                <strong>Country:</strong> {{ $speaker->country }} |
                                @endif
                                <strong>Order:</strong> {{ $speaker->sort_order }}
                            </div>
                            @if($speaker->field)
                            <div class="speaker-topic" style="color: #0284c7; margin-top: 4px;"><strong>Expertise:</strong> {{ $speaker->field }}</div>
                            @endif
                            @if($speaker->title)
                            <div class="speaker-topic" style="margin-top: 4px;"><strong>Title:</strong> {{ $speaker->title }}</div>
                            @endif
                        </div>
                        <div class="speaker-actions">
                            <button type="button" class="btn-icon btn-edit" title="Edit Speaker" onclick='editSpeaker(@json($speaker))'>
                                <i class="fa-solid fa-pencil"></i>
                            </button>
                            <form action="{{ route('admin.speakers.destroy', $speaker->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this speaker?');" style="margin:0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-icon btn-delete" title="Delete Speaker">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            @else
                <p style="color: #64748b;">No {{ $type == 'pre_conference' ? 'pre-conference' : $type }} speakers added yet.</p>
            @endif
        </div>
    </div>

    <!-- Add/Edit Form -->
    <div>
        <div class="card" style="position: sticky; top: 20px; max-height: calc(100vh - 40px); overflow-y: auto;">
            <h3 id="form-title" style="font-size: 1.2rem; color: var(--admin-sidebar); margin-bottom: 20px;">Add New {{ $type == 'pre_conference' ? 'Pre-Conference' : ucfirst($type) }} Speaker</h3>
            
            <form id="speaker-form" action="{{ route('admin.speakers.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div id="method-spoofing"></div>
                
                <div class="form-group" style="margin-bottom: 15px;">
                    <label class="form-label" style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--admin-sidebar); font-size: 0.9rem;">Speaker Type *</label>
                    <select name="type" id="type" required style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.95rem; font-family: inherit;" onchange="adjustFormFields(this.value)">
                        <option value="keynote" {{ $type == 'keynote' ? 'selected' : '' }}>Keynote Speaker</option>
                        <option value="distinguished" {{ $type == 'distinguished' ? 'selected' : '' }}>Distinguished Speaker</option>
                        <option value="pre_conference" {{ $type == 'pre_conference' ? 'selected' : '' }}>Pre-Conference Speaker</option>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--admin-sidebar); font-size: 0.9rem;">Display Order *</label>
                    <input type="number" name="sort_order" id="sort_order" min="1" required value="{{ count($speakers) + 1 }}" style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.95rem; font-family: inherit;">
                </div>

                <div class="form-group" style="margin-bottom: 15px;">
                    <label id="lbl-name" style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--admin-sidebar); font-size: 0.9rem;">Full Name / Title *</label>
                    <input type="text" name="name" id="name" required style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.95rem; font-family: inherit;">
                </div>

                <div class="form-group" id="group-affiliation" style="margin-bottom: 15px;">
                    <label id="lbl-university" style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--admin-sidebar); font-size: 0.9rem;">Affiliation / Organization *</label>
                    <textarea name="university" id="university" rows="3" style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.95rem; font-family: inherit;" placeholder="e.g. Professor & Head, Department of..."></textarea>
                </div>

                <div class="form-group" id="group-expertise" style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--admin-sidebar); font-size: 0.9rem;">Expertise / Domain</label>
                    <textarea name="field" id="field" rows="2" style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.95rem; font-family: inherit;" placeholder="e.g. One Health, AMR, Zoonotic disease..."></textarea>
                </div>

                <div class="form-group" id="group-hindex" style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--admin-sidebar); font-size: 0.9rem;">H-Index (Optional)</label>
                    <input type="text" name="h_index" id="h_index" style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.95rem; font-family: inherit;">
                </div>

                <div class="form-group" id="group-country" style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--admin-sidebar); font-size: 0.9rem;">Country</label>
                    <input type="text" name="country" id="country" value="India" style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.95rem; font-family: inherit;">
                </div>

                <div class="form-group" id="group-title" style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--admin-sidebar); font-size: 0.9rem;">Presentation Title / Talk Theme (Optional)</label>
                    <textarea name="title" id="title" rows="2" style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.95rem; font-family: inherit;"></textarea>
                </div>

                <div class="form-group" style="margin-bottom: 25px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--admin-sidebar); font-size: 0.9rem;">Speaker Photo (Optional)</label>
                    <input type="file" name="image" id="image" accept="image/*" style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.95rem; font-family: inherit;">
                    <small id="image-help" style="color: #64748b; display: block; margin-top: 5px;">Upload square photo (PNG/JPG).</small>
                </div>

                <button type="submit" id="submit-btn" class="btn btn-primary" style="width: 100%; background: var(--admin-primary); color: white; border: none; padding: 12px; border-radius: 6px; font-weight: 700; cursor: pointer;">Save Speaker</button>
                <button type="button" id="cancel-btn" style="display: none; width: 100%; background: #e2e8f0; color: #475569; border: none; padding: 12px; border-radius: 6px; font-weight: 700; cursor: pointer; margin-top: 10px;" onclick="window.location.reload();">Cancel Edit</button>
            </form>
        </div>
    </div>
</div>

<script>
    function adjustFormFields(typeVal) {
        const hindexGroup = document.getElementById('group-hindex');
        const countryGroup = document.getElementById('group-country');
        const expertiseGroup = document.getElementById('group-expertise');
        const lblUniv = document.getElementById('lbl-university');

        if (expertiseGroup) expertiseGroup.style.display = 'block';

        if (typeVal === 'pre_conference') {
            if (hindexGroup) hindexGroup.style.display = 'none';
            if (countryGroup) countryGroup.style.display = 'none';
            if (lblUniv) lblUniv.innerText = 'Affiliation / Organization *';
        } else {
            if (hindexGroup) hindexGroup.style.display = 'block';
            if (countryGroup) countryGroup.style.display = 'block';
            if (lblUniv) lblUniv.innerText = 'University / Institution *';
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        adjustFormFields(document.getElementById('type').value);
    });

    function editSpeaker(speaker) {
        document.getElementById('form-title').innerText = 'Edit Speaker';
        
        let form = document.getElementById('speaker-form');
        form.action = `/admin/experts/${speaker.id}`;
        
        document.getElementById('method-spoofing').innerHTML = '<input type="hidden" name="_method" value="PUT">';
        
        document.getElementById('name').value = speaker.name;
        document.getElementById('h_index').value = speaker.h_index || '';
        document.getElementById('university').value = speaker.university || '';
        document.getElementById('country').value = speaker.country || 'India';
        document.getElementById('title').value = speaker.title || '';
        if (document.getElementById('field')) {
            document.getElementById('field').value = speaker.field || '';
        }
        document.getElementById('sort_order').value = speaker.sort_order;
        document.getElementById('type').value = speaker.type;
        
        adjustFormFields(speaker.type);
        
        let imgInput = document.getElementById('image');
        imgInput.required = false;
        document.getElementById('image-help').innerText = 'Leave empty to keep current photo.';

        document.getElementById('submit-btn').innerText = 'Update Speaker';
        document.getElementById('cancel-btn').style.display = 'block';
        
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
</script>
@endsection
