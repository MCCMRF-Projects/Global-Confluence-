@extends('layouts.admin_cms')

@section('header_title', 'About the Organizers Configuration')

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

    .grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .highlight-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 18px;
        margin-bottom: 15px;
    }
    .highlight-box-title {
        font-weight: 700;
        color: #009688;
        font-size: 0.9rem;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
</style>

<div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 20px;">
    <div class="page-title" style="margin-bottom: 0;">Host Institution &amp; Departments (CRUD)</div>
    <a href="/#about-organizers" target="_blank" style="background: #ffffff; color: #0f172a; border: 1.5px solid #cbd5e1; padding: 10px 18px; border-radius: 10px; font-weight: 700; font-size: 0.9rem; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
        <i class="fa-solid fa-arrow-up-right-from-square"></i> View Live Home Section
    </a>
</div>

@if(session('success'))
    <div class="success-alert">
        <i class="fa-solid fa-circle-check" style="font-size: 1.2rem;"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif

@php
    $orgBadge = $settings['organizers_badge'] ?? ($settings['org_section_subtitle'] ?? 'ABOUT THE ORGANIZERS');
    $orgTitle = $settings['organizers_title'] ?? ($settings['org_section_title'] ?? 'Host Institution & Departments');
    $defaultTabs = [
        [
            'category' => 'Institution',
            'tab_title' => $settings['mcc_tab_title'] ?? 'Madras Christian College',
            'tab_sub' => $settings['mcc_tab_sub'] ?? 'MCC • Chennai',
            'tagline' => $settings['mcc_tag'] ?? 'Madras Christian College',
            'heading' => $settings['mcc_title'] ?? 'A Legacy of Academic Excellence',
            'body' => "Madras Christian College (MCC), established in 1837, stands as a premier institution of higher learning with a distinguished legacy of 189 years of academic excellence, character formation, and nation-building.\n\nAccredited with an 'A' Grade by NAAC, MCC is globally recognized for quality and institutional excellence. As an autonomous institution affiliated to the University of Madras, MCC offers a vibrant environment for holistic education, nurturing intellect, character, and leadership across diverse disciplines.\n\nThe college actively fosters research & innovation, encouraging faculty and students to undertake impactful, interdisciplinary research for a better world."
        ],
        [
            'category' => 'Departments (MCC)',
            'tab_title' => $settings['micro_tab_title'] ?? 'Dept. of Microbiology (SFS)',
            'tab_sub' => $settings['micro_tab_sub'] ?? 'Est. 2002 • Research Unit',
            'tagline' => $settings['micro_tag'] ?? 'Madras Christian College',
            'heading' => $settings['micro_title'] ?? 'Department of Microbiology (SFS)',
            'body' => !empty($settings['about_dept']) ? $settings['about_dept'] : "The Department of Microbiology (Self-Financed Stream) at Madras Christian College was established in 2002 and is committed to excellence in microbiology education, scientific inquiry, and research.\n\nSince 2018, the department has been a full-fledged research unit offering a Ph.D. programme recognised by the University of Madras for doctoral research. It is a research-driven department with a strong focus on applied, clinical, food, and industrial microbiology.\n\nThe department features well-equipped laboratories supported by sophisticated instrumentation and modern research facilities. With a strong emphasis on student-centred learning, hands-on training, project work, innovation, and scientific skill development, it prepares graduates for leading roles in academia and industry."
        ],
        [
            'category' => 'Departments (MCC)',
            'tab_title' => $settings['chem_tab_title'] ?? 'Dept. of Chemistry (SFS)',
            'tab_sub' => $settings['chem_tab_sub'] ?? 'Est. 2003 • M.Sc. Program',
            'tagline' => $settings['chem_tag'] ?? 'Madras Christian College',
            'heading' => $settings['chem_title'] ?? 'Department of Chemistry (SFS)',
            'body' => !empty($settings['about_chemistry']) ? $settings['about_chemistry'] : "The Department of Chemistry (Self-Financed Stream) at Madras Christian College was established in 2003, offering high-quality postgraduate education in Chemical Sciences.\n\nThe department provides interdisciplinary chemical sciences expertise spanning organic, inorganic, physical, analytical, environmental, and medicinal chemistry. It offers strong laboratory training emphasizing practical skills, experimentation, and scientific methodology.\n\nThrough its career-oriented education, the department prepares students for higher studies, competitive examinations, teaching, and successful professional careers across chemical and scientific domains."
        ],
    ];
    $orgTabs = !empty($settings['organizers_tabs_json'])
        ? (json_decode($settings['organizers_tabs_json'], true) ?: $defaultTabs)
        : $defaultTabs;
@endphp

<form method="POST" action="{{ route('admin.about_organizer.update') }}">
    @csrf

    <!-- Header Settings Card -->
    <div class="config-card">
        <div class="card-header">
            <div class="card-title">
                <i class="fa-solid fa-heading"></i>
                1. Section Header Information
            </div>
        </div>
        <div class="grid-2">
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Section Subtitle / Badge</label>
                <input type="text" name="organizers_badge" class="form-control" value="{{ $orgBadge }}" required>
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Section Main Title</label>
                <input type="text" name="organizers_title" class="form-control" value="{{ $orgTitle }}" required>
            </div>
        </div>
    </div>

    <!-- Dynamic Host Institutions & Departments Tabs (Add / Edit / Delete) -->
    <div class="config-card">
        <div class="card-header">
            <div class="card-title">
                <i class="fa-solid fa-building-user"></i>
                2. Host Institution &amp; Department Tabs (Dynamic CRUD)
            </div>
            <button type="button" onclick="addOrgTabRow()" style="background: #e6f7f5; color: #00796b; border: 1.5px solid #99f6e4; padding: 9px 18px; border-radius: 8px; font-weight: 700; font-size: 0.88rem; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                <i class="fa-solid fa-plus"></i> Add Tab
            </button>
        </div>

        <input type="hidden" name="org_tabs_submitted" value="1">
        <div id="org-tabs-container" style="display: flex; flex-direction: column; gap: 18px;">
            @foreach($orgTabs as $idx => $tab)
                <div class="highlight-box org-tab-item">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px;">
                        <div class="highlight-box-title" style="margin-bottom: 0;">
                            <i class="fa-solid fa-layer-group"></i> Tab #{{ $idx + 1 }} — {{ $tab['tab_title'] ?? '' }}
                        </div>
                        <button type="button" onclick="this.closest('.org-tab-item').remove()" style="background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; padding: 6px 12px; border-radius: 6px; font-size: 0.82rem; font-weight: 700; cursor: pointer;">
                            <i class="fa-solid fa-trash-can"></i> Delete
                        </button>
                    </div>

                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Sidebar Group Label (e.g. Institution / Departments (MCC))</label>
                            <input type="text" name="tab_categories[]" class="form-control" value="{{ $tab['category'] ?? 'Institution' }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Sidebar Tab Title</label>
                            <input type="text" name="tab_titles[]" class="form-control" value="{{ $tab['tab_title'] ?? '' }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Sidebar Tab Subtitle</label>
                            <input type="text" name="tab_subs[]" class="form-control" value="{{ $tab['tab_sub'] ?? '' }}" placeholder="e.g. Est. 2002 • Research Unit">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Content Top Tagline</label>
                            <input type="text" name="tab_taglines[]" class="form-control" value="{{ $tab['tagline'] ?? 'Madras Christian College' }}">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Content Main Heading</label>
                        <input type="text" name="tab_headings[]" class="form-control" value="{{ $tab['heading'] ?? '' }}" required>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Body Paragraphs (Separate paragraphs with a blank line)</label>
                        <textarea name="tab_bodies[]" class="form-control" rows="5" required>{{ $tab['body'] ?? '' }}</textarea>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Submit Button -->
    <div style="position: sticky; bottom: 20px; z-index: 100; text-align: right; background: rgba(255,255,255,0.9); padding: 15px; border-radius: 12px; box-shadow: 0 5px 25px rgba(0,0,0,0.1); backdrop-filter: blur(8px); border: 1px solid #e2e8f0;">
        <button type="submit" class="btn-save">
            <i class="fa-solid fa-floppy-disk"></i> Save All Changes
        </button>
    </div>
</form>

<script>
function addOrgTabRow() {
    const container = document.getElementById('org-tabs-container');
    const count = container.querySelectorAll('.org-tab-item').length + 1;
    const html = `
        <div class="highlight-box org-tab-item">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px;">
                <div class="highlight-box-title" style="margin-bottom: 0;">
                    <i class="fa-solid fa-layer-group"></i> New Tab #${count}
                </div>
                <button type="button" onclick="this.closest('.org-tab-item').remove()" style="background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; padding: 6px 12px; border-radius: 6px; font-size: 0.82rem; font-weight: 700; cursor: pointer;">
                    <i class="fa-solid fa-trash-can"></i> Delete
                </button>
            </div>
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Sidebar Group Label</label>
                    <input type="text" name="tab_categories[]" class="form-control" value="Departments (MCC)" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Sidebar Tab Title</label>
                    <input type="text" name="tab_titles[]" class="form-control" placeholder="e.g. Dept. of Biotechnology" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Sidebar Tab Subtitle</label>
                    <input type="text" name="tab_subs[]" class="form-control" placeholder="e.g. Research Department">
                </div>
                <div class="form-group">
                    <label class="form-label">Content Top Tagline</label>
                    <input type="text" name="tab_taglines[]" class="form-control" value="Madras Christian College">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Content Main Heading</label>
                <input type="text" name="tab_headings[]" class="form-control" placeholder="Main Heading..." required>
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Body Paragraphs (Separate paragraphs with a blank line)</label>
                <textarea name="tab_bodies[]" class="form-control" rows="4" placeholder="Enter department/institution description..." required></textarea>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', html);
}
</script>
@endsection
