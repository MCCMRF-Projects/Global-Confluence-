@extends('layouts.admin_cms')

@section('header_title', 'Oral Presentation CMS')

@section('content')
<style>
    .event-admin-wrap {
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

    .dynamic-item-row {
        display: flex;
        align-items: center;
        gap: 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 16px;
        margin-bottom: 10px;
        transition: all 0.2s ease;
    }

    .dynamic-item-row:hover {
        border-color: #00A896;
        background: #ffffff;
    }
</style>

<div class="event-admin-wrap">

    <!-- Top Action Bar -->
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
        <div>
            <h2 style="font-size: 1.7rem; font-weight: 800; color: #0a192f; margin: 0 0 4px 0;">
                <i class="fa-solid fa-microphone-lines" style="color: #00A896; margin-right: 8px;"></i> Oral Presentation CMS
            </h2>
            <p style="color: #64748b; font-size: 0.95rem; margin: 0;">Customize presentation rules, slide format specifications, abstract guidelines, and announcements with full Add/Edit/Delete.</p>
        </div>
        <div style="display: flex; gap: 12px; align-items: center;">
            <a href="/events/oral-presentation" target="_blank" style="background: #ffffff; color: #0f172a; border: 1.5px solid #cbd5e1; padding: 11px 20px; border-radius: 10px; font-weight: 700; font-size: 0.92rem; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> View Live Page
            </a>
        </div>
    </div>

    @if(session('success'))
        <div style="background-color: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; border-radius: 12px; padding: 16px 20px; display: flex; align-items: center; gap: 10px; font-weight: 600;">
            <i class="fa-solid fa-circle-check" style="font-size: 1.3rem;"></i> {{ session('success') }}
        </div>
    @endif

    @php
        $bannerTitle = $settings['oral_banner_title'] ?? 'ORAL PRESENTATION';
        $sectionTitle = $settings['oral_section_title'] ?? 'Abstract Submission & Oral Presentation Guidelines';
        $announcementTitle = $settings['oral_announcement_title'] ?? 'Abstract Submission Call';
        $announcement = $settings['oral_announcement'] ?? 'We are delighted to announce the "International Conference on..." and invite abstract submissions from scientists, academicians, industry professionals, research scholars, and students working in the broader theme of One Health. This global gathering strives to provide a platform for dissemination of innovative research, and exchange of ideas and scientific discussions. Participants are encouraged to share their work through oral or poster presentations.';
        $submissionHeading = $settings['oral_submission_heading'] ?? 'Submission Guidelines';

        $defaultGuidelines = [
            'Submit the abstract in MS-Word format. The abstract should be 250–300 words in length.',
            'Author names with institutional affiliations are to be provided immediately below the title.',
            'Provide the email ID of the corresponding author.',
            'Presenting author is to be marked with # and corresponding author with *',
            'Include 5 to 6 keywords at the end of the abstract.',
            'Upload the Abstract using the designated Google Form submission portal.',
            'Abstracts will be considered only after receipt of registration fee.'
        ];

        $guidelineList = !empty($guidelines) ? $guidelines : $defaultGuidelines;

        $defaultDelivery = [
            'Do not read directly from slides or a script.',
            'Speak clearly at a steady pace and rehearse beforehand.',
            'Session chairs will signal at 2 mins remaining; presentations exceeding time limits will be stopped.',
            'No promotional material unrelated to the topic.',
        ];
        $deliveryItems = !empty($settings['oral_delivery_items']) ? json_decode($settings['oral_delivery_items'], true) : $defaultDelivery;
        if (!is_array($deliveryItems)) $deliveryItems = $defaultDelivery;

        $defaultConduct = [
            'Presentations must be delivered in English.',
            'Include title, author name, affiliation & conflict-of-interest disclosure on slides 1 & 2.',
            'Add a final "Key Takeaways" slide with contact details.',
            'Be respectful in Q&A and acknowledge funding sources & co-authors.',
        ];
        $conductItems = !empty($settings['oral_conduct_items']) ? json_decode($settings['oral_conduct_items'], true) : $defaultConduct;
        if (!is_array($conductItems)) $conductItems = $defaultConduct;
    @endphp

    <!-- 1. LIVE VISUAL PREVIEW -->
    <div style="background: #f8fafc; border-radius: 20px; border: 2px solid #e2e8f0; overflow: hidden; box-shadow: 0 10px 35px rgba(15, 23, 42, 0.06); position: relative;">
        <div style="position: absolute; top: 15px; right: 20px; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1.5px; color: #00A896; background: rgba(255, 255, 255, 0.95); padding: 5px 14px; border-radius: 20px; border: 1px solid #b2dfdb; z-index: 10;">
            <i class="fa-solid fa-eye"></i> Live Visual Preview
        </div>

        <!-- Banner Preview -->
        <div style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); padding: 55px 20px 45px; text-align: center; color: #fff;">
            <h1 style="text-transform: uppercase; font-size: 2rem; font-weight: 800; letter-spacing: 1.5px; color: #ffffff; margin: 0;">
                {{ $bannerTitle }}
            </h1>
        </div>

        <div style="padding: 35px 28px; max-width: 980px; margin: 0 auto; font-family: 'Poppins', sans-serif;">
            <div style="background: #ffffff; border-radius: 16px; border: 1px solid #e2e8f0; padding: 32px 28px; box-shadow: 0 6px 20px rgba(0,0,0,0.03);">
                <h2 style="font-size: 1.45rem; font-weight: 800; color: #0f172a; margin: 0 0 16px 0; border-bottom: 3px solid #00A896; padding-bottom: 10px; display: inline-block;">
                    {{ $sectionTitle }}
                </h2>

                <div style="background: #f0fdf4; border-left: 4px solid #10b981; border-radius: 10px; padding: 18px 22px; margin-bottom: 24px; color: #334155; line-height: 1.7; font-size: 0.93rem;">
                    <div style="font-weight: 700; color: #0f172a; margin-bottom: 6px; display: flex; align-items: center; gap: 7px;">
                        <i class="fa-solid fa-bullhorn" style="color: #10b981;"></i> {{ $announcementTitle }}
                    </div>
                    {{ $announcement }}
                </div>

                <!-- Guidelines Preview -->
                <h4 style="color: #0f172a; font-size: 1.05rem; font-weight: 700; margin: 0 0 12px 0; border-bottom: 1.5px solid #e2e8f0; padding-bottom: 8px;">
                    <i class="fa-solid fa-file-word" style="color: #00A896;"></i> {{ $submissionHeading }}
                </h4>
                <ul style="list-style: none; padding: 0; margin: 0 0 22px 0; display: flex; flex-direction: column; gap: 9px;">
                    @foreach($guidelineList as $g)
                        <li style="display: flex; align-items: flex-start; gap: 10px; color: #334155; font-size: 0.9rem; line-height: 1.55;">
                            <i class="fa-solid fa-circle-check" style="color: #00A896; margin-top: 3px;"></i>
                            <span>{{ strip_tags($g) }}</span>
                        </li>
                    @endforeach
                </ul>

                <!-- Document Formatting Preview -->
                <div style="background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 12px; padding: 18px; margin-bottom: 22px;">
                    <div style="font-weight: 700; color: #0f172a; font-size: 0.96rem; margin-bottom: 12px;">
                        <i class="fa-solid fa-sliders" style="color: #00A896; margin-right: 6px;"></i> {{ $settings['oral_fmt_heading'] ?? 'Document Formatting Specifications' }}
                    </div>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 10px;">
                        <div style="background: #fff; padding: 10px 12px; border-radius: 8px; border: 1px solid #e2e8f0; font-size: 0.82rem;">
                            <strong style="display: block; color: #0f172a; text-transform: uppercase; font-size: 0.72rem; margin-bottom: 3px;">{{ $settings['oral_fmt_title_label'] ?? 'Title Format' }}</strong>
                            {{ $settings['oral_fmt_title_val'] ?? 'Times New Roman, 14 pt, Bold, Centered' }}
                        </div>
                        <div style="background: #fff; padding: 10px 12px; border-radius: 8px; border: 1px solid #e2e8f0; font-size: 0.82rem;">
                            <strong style="display: block; color: #0f172a; text-transform: uppercase; font-size: 0.72rem; margin-bottom: 3px;">{{ $settings['oral_fmt_authors_label'] ?? 'Authors & Affiliations' }}</strong>
                            {{ $settings['oral_fmt_authors_val'] ?? 'Times New Roman, 12 pt, Italic, Centered' }}
                        </div>
                        <div style="background: #fff; padding: 10px 12px; border-radius: 8px; border: 1px solid #e2e8f0; font-size: 0.82rem;">
                            <strong style="display: block; color: #0f172a; text-transform: uppercase; font-size: 0.72rem; margin-bottom: 3px;">{{ $settings['oral_fmt_body_label'] ?? 'Body Text' }}</strong>
                            {{ $settings['oral_fmt_body_val'] ?? 'Times New Roman, 12 pt, Justified' }}
                        </div>
                        <div style="background: #fff; padding: 10px 12px; border-radius: 8px; border: 1px solid #e2e8f0; font-size: 0.82rem;">
                            <strong style="display: block; color: #0f172a; text-transform: uppercase; font-size: 0.72rem; margin-bottom: 3px;">{{ $settings['oral_fmt_spacing_label'] ?? 'Line Spacing' }}</strong>
                            {{ $settings['oral_fmt_spacing_val'] ?? '1.5 Line Spacing' }}
                        </div>
                    </div>
                </div>

                <!-- Oral Presentation Guidelines & Spec Cards Preview -->
                <h4 style="color: #0f172a; font-size: 1.05rem; font-weight: 700; margin: 0 0 12px 0; border-bottom: 1.5px solid #e2e8f0; padding-bottom: 8px;">
                    <i class="fa-solid fa-microphone" style="color: #00A896;"></i> {{ $settings['oral_guide_heading'] ?? 'Oral Presentation Guidelines' }}
                </h4>
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-bottom: 18px;">
                    <div style="background: #f8fafc; border-left: 4px solid #00A896; border-radius: 10px; padding: 14px;">
                        <div style="font-weight: 700; font-size: 0.88rem; color: #0f172a; margin-bottom: 4px;">{{ $settings['oral_slot_title'] ?? 'Time & Presentation Slot' }}</div>
                        <div style="font-size: 0.8rem; color: #475569;">{!! nl2br(e($settings['oral_slot_desc'] ?? "10 minutes presentation + 5 minutes Q&A.\nArrive 15 mins early to load slides with tech team.")) !!}</div>
                    </div>
                    <div style="background: #f8fafc; border-left: 4px solid #00A896; border-radius: 10px; padding: 14px;">
                        <div style="font-weight: 700; font-size: 0.88rem; color: #0f172a; margin-bottom: 4px;">{{ $settings['oral_slide_title'] ?? 'Slide Format & Length' }}</div>
                        <div style="font-size: 0.8rem; color: #475569;">{!! nl2br(e($settings['oral_slide_desc'] ?? 'PowerPoint or PDF (16:9 ratio). Max 10–12 slides for a 10-minute talk (1 slide/min).')) !!}</div>
                    </div>
                    <div style="background: #f8fafc; border-left: 4px solid #00A896; border-radius: 10px; padding: 14px;">
                        <div style="font-weight: 700; font-size: 0.88rem; color: #0f172a; margin-bottom: 4px;">{{ $settings['oral_design_title'] ?? 'Slide Design' }}</div>
                        <div style="font-size: 0.8rem; color: #475569;">{!! nl2br(e($settings['oral_design_desc'] ?? 'Minimum 24 pt font. One key message per slide. Use high-contrast colors & clear charts.')) !!}</div>
                    </div>
                </div>

                <!-- Delivery & Conduct Preview -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                    <div style="background: #f8fafc; padding: 14px; border-radius: 10px; border: 1px solid #e2e8f0;">
                        <div style="font-weight: 700; font-size: 0.9rem; color: #0f172a; margin-bottom: 8px;"><i class="fa-solid fa-comments" style="color: #00A896;"></i> {{ $settings['oral_delivery_title'] ?? 'Presentation Delivery' }}</div>
                        <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 5px;">
                            @foreach($deliveryItems as $dItem)
                                <li style="font-size: 0.8rem; color: #475569; display: flex; gap: 6px;"><i class="fa-solid fa-check" style="color: #00A896; margin-top: 3px;"></i> <span>{{ $dItem }}</span></li>
                            @endforeach
                        </ul>
                    </div>
                    <div style="background: #f8fafc; padding: 14px; border-radius: 10px; border: 1px solid #e2e8f0;">
                        <div style="font-weight: 700; font-size: 0.9rem; color: #0f172a; margin-bottom: 8px;"><i class="fa-solid fa-earth-americas" style="color: #00A896;"></i> {{ $settings['oral_conduct_title'] ?? 'Language & Conduct' }}</div>
                        <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 5px;">
                            @foreach($conductItems as $cItem)
                                <li style="font-size: 0.8rem; color: #475569; display: flex; gap: 6px;"><i class="fa-solid fa-check" style="color: #00A896; margin-top: 3px;"></i> <span>{{ $cItem }}</span></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. EDIT FORM -->
    <form action="{{ route('admin.oral_presentation.update') }}" method="POST">
        @csrf

        <div style="display: flex; flex-direction: column; gap: 30px;">
            
            <div class="admin-card-section">
                <h3 style="margin: 0 0 18px 0; font-size: 1.25rem; font-weight: 700; color: #0f172a; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-pen-to-square" style="color: #00A896;"></i> 1. Page Header & Announcements
                </h3>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div>
                        <label class="form-label">Hero Banner Title</label>
                        <input type="text" name="oral_banner_title" value="{{ $bannerTitle }}" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Main Section Heading</label>
                        <input type="text" name="oral_section_title" value="{{ $sectionTitle }}" class="form-input" required>
                    </div>
                </div>

                <div style="margin-bottom: 16px;">
                    <label class="form-label">Announcement Call Heading</label>
                    <input type="text" name="oral_announcement_title" value="{{ $announcementTitle }}" class="form-input" required>
                </div>

                <div style="margin-bottom: 20px;">
                    <label class="form-label">Announcement / Intro Paragraph</label>
                    <textarea name="oral_announcement" rows="4" class="form-input" style="line-height: 1.6;" required>{{ $announcement }}</textarea>
                </div>
            </div>

            <!-- Dynamic Guidelines Items (Add / Edit / Delete) -->
            <div class="admin-card-section">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; flex-wrap: wrap; gap: 10px;">
                    <div>
                        <h3 style="margin: 0 0 4px 0; font-size: 1.25rem; font-weight: 700; color: #0f172a; display: flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-list-ol" style="color: #00A896;"></i> 2. Dynamic Submission Guidelines
                        </h3>
                        <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Add new guidelines, edit existing points cleanly without horizontal truncation, or delete obsolete instructions.</p>
                    </div>
                    <button type="button" onclick="addGuidelineRow()" style="background: #e6fffa; color: #0d9488; border: 1.5px solid #99f6e4; padding: 9px 18px; border-radius: 8px; font-weight: 700; font-size: 0.88rem; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-plus"></i> Add Guideline
                    </button>
                </div>

                <div style="margin-bottom: 16px;">
                    <label class="form-label">Submission Guidelines Heading</label>
                    <input type="text" name="oral_submission_heading" value="{{ $submissionHeading }}" class="form-input" required>
                </div>
                <input type="hidden" name="oral_guidelines_submitted" value="1">

                <div id="guidelines-container" style="display: flex; flex-direction: column; gap: 10px;">
                    @foreach($guidelineList as $idx => $item)
                        <div class="dynamic-item-row">
                            <i class="fa-solid fa-circle-check" style="color: #00A896; font-size: 1.15rem;"></i>
                            <textarea name="oral_guideline_items[]" rows="2" class="form-input" style="flex: 1; padding: 10px 14px; resize: vertical; line-height: 1.5;" required placeholder="Enter guideline instruction...">{{ $item }}</textarea>
                            <button type="button" onclick="this.closest('.dynamic-item-row').remove()" style="background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; width: 38px; height: 38px; border-radius: 8px; cursor: pointer; display: flex; align-items: center; justify-content: center; flex-shrink: 0;" title="Delete item">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- 3. Document Formatting Specifications -->
            <div class="admin-card-section">
                <h3 style="margin: 0 0 18px 0; font-size: 1.25rem; font-weight: 700; color: #0f172a; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-sliders" style="color: #00A896;"></i> 3. Document Formatting Specifications
                </h3>
                <div style="margin-bottom: 16px;">
                    <label class="form-label">Section Heading</label>
                    <input type="text" name="oral_fmt_heading" value="{{ $settings['oral_fmt_heading'] ?? 'Document Formatting Specifications' }}" class="form-input" required>
                </div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px;">
                    <div>
                        <label class="form-label">Title Format Label</label>
                        <input type="text" name="oral_fmt_title_label" value="{{ $settings['oral_fmt_title_label'] ?? 'Title Format' }}" class="form-input" style="margin-bottom: 8px;">
                        <input type="text" name="oral_fmt_title_val" value="{{ $settings['oral_fmt_title_val'] ?? 'Times New Roman, 14 pt, Bold, Centered' }}" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Authors &amp; Affiliations Label</label>
                        <input type="text" name="oral_fmt_authors_label" value="{{ $settings['oral_fmt_authors_label'] ?? 'Authors & Affiliations' }}" class="form-input" style="margin-bottom: 8px;">
                        <input type="text" name="oral_fmt_authors_val" value="{{ $settings['oral_fmt_authors_val'] ?? 'Times New Roman, 12 pt, Italic, Centered' }}" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Body Text Label</label>
                        <input type="text" name="oral_fmt_body_label" value="{{ $settings['oral_fmt_body_label'] ?? 'Body Text' }}" class="form-input" style="margin-bottom: 8px;">
                        <input type="text" name="oral_fmt_body_val" value="{{ $settings['oral_fmt_body_val'] ?? 'Times New Roman, 12 pt, Justified' }}" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Line Spacing Label</label>
                        <input type="text" name="oral_fmt_spacing_label" value="{{ $settings['oral_fmt_spacing_label'] ?? 'Line Spacing' }}" class="form-input" style="margin-bottom: 8px;">
                        <input type="text" name="oral_fmt_spacing_val" value="{{ $settings['oral_fmt_spacing_val'] ?? '1.5 Line Spacing' }}" class="form-input">
                    </div>
                </div>
            </div>

            <!-- 4. Oral Presentation Guidelines & Spec Cards -->
            <div class="admin-card-section">
                <h3 style="margin: 0 0 18px 0; font-size: 1.25rem; font-weight: 700; color: #0f172a; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-microphone" style="color: #00A896;"></i> 4. Oral Presentation Guidelines &amp; Spec Cards
                </h3>
                <div style="margin-bottom: 18px;">
                    <label class="form-label">Section Heading</label>
                    <input type="text" name="oral_guide_heading" value="{{ $settings['oral_guide_heading'] ?? 'Oral Presentation Guidelines' }}" class="form-input" required>
                </div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px;">
                    <div>
                        <label class="form-label">Card 1 Title</label>
                        <input type="text" name="oral_slot_title" value="{{ $settings['oral_slot_title'] ?? 'Time & Presentation Slot' }}" class="form-input" style="margin-bottom: 8px;">
                        <textarea name="oral_slot_desc" rows="3" class="form-input">{{ $settings['oral_slot_desc'] ?? "10 minutes presentation + 5 minutes Q&A.\nArrive 15 mins early to load slides with tech team." }}</textarea>
                    </div>
                    <div>
                        <label class="form-label">Card 2 Title</label>
                        <input type="text" name="oral_slide_title" value="{{ $settings['oral_slide_title'] ?? 'Slide Format & Length' }}" class="form-input" style="margin-bottom: 8px;">
                        <textarea name="oral_slide_desc" rows="3" class="form-input">{{ $settings['oral_slide_desc'] ?? 'PowerPoint or PDF (16:9 ratio). Max 10–12 slides for a 10-minute talk (1 slide/min).' }}</textarea>
                    </div>
                    <div>
                        <label class="form-label">Card 3 Title</label>
                        <input type="text" name="oral_design_title" value="{{ $settings['oral_design_title'] ?? 'Slide Design' }}" class="form-input" style="margin-bottom: 8px;">
                        <textarea name="oral_design_desc" rows="3" class="form-input">{{ $settings['oral_design_desc'] ?? 'Minimum 24 pt font. One key message per slide. Use high-contrast colors & clear charts.' }}</textarea>
                    </div>
                </div>
            </div>

            <!-- 5. Presentation Delivery & Language & Conduct -->
            <div class="admin-card-section">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 24px;">
                    <div>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                            <h4 style="margin: 0; font-size: 1.1rem; font-weight: 700; color: #0f172a;"><i class="fa-solid fa-comments" style="color: #00A896;"></i> 5a. Presentation Delivery</h4>
                            <button type="button" onclick="addOralSubRow('delivery-container', 'oral_delivery_items[]')" style="background: #e6fffa; color: #0d9488; border: 1px solid #99f6e4; padding: 6px 12px; border-radius: 6px; font-weight: 700; font-size: 0.82rem; cursor: pointer;">+ Add</button>
                        </div>
                        <input type="text" name="oral_delivery_title" value="{{ $settings['oral_delivery_title'] ?? 'Presentation Delivery' }}" class="form-input" style="margin-bottom: 12px;">
                        <input type="hidden" name="oral_delivery_submitted" value="1">
                        <div id="delivery-container" style="display: flex; flex-direction: column; gap: 8px;">
                            @foreach($deliveryItems as $dItem)
                                <div class="dynamic-item-row">
                                    <textarea name="oral_delivery_items[]" rows="2" class="form-input" style="flex:1; padding:8px 12px; resize: vertical; line-height: 1.45;" required>{{ $dItem }}</textarea>
                                    <button type="button" onclick="this.closest('.dynamic-item-row').remove()" style="background:#fee2e2; color:#dc2626; border:1px solid #fecaca; width:34px; height:34px; border-radius:6px; cursor:pointer; flex-shrink:0;"><i class="fa-solid fa-trash-can"></i></button>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                            <h4 style="margin: 0; font-size: 1.1rem; font-weight: 700; color: #0f172a;"><i class="fa-solid fa-earth-americas" style="color: #00A896;"></i> 5b. Language &amp; Conduct</h4>
                            <button type="button" onclick="addOralSubRow('conduct-container', 'oral_conduct_items[]')" style="background: #e6fffa; color: #0d9488; border: 1px solid #99f6e4; padding: 6px 12px; border-radius: 6px; font-weight: 700; font-size: 0.82rem; cursor: pointer;">+ Add</button>
                        </div>
                        <input type="text" name="oral_conduct_title" value="{{ $settings['oral_conduct_title'] ?? 'Language & Conduct' }}" class="form-input" style="margin-bottom: 12px;">
                        <input type="hidden" name="oral_conduct_submitted" value="1">
                        <div id="conduct-container" style="display: flex; flex-direction: column; gap: 8px;">
                            @foreach($conductItems as $cItem)
                                <div class="dynamic-item-row">
                                    <textarea name="oral_conduct_items[]" rows="2" class="form-input" style="flex:1; padding:8px 12px; resize: vertical; line-height: 1.45;" required>{{ $cItem }}</textarea>
                                    <button type="button" onclick="this.closest('.dynamic-item-row').remove()" style="background:#fee2e2; color:#dc2626; border:1px solid #fecaca; width:34px; height:34px; border-radius:6px; cursor:pointer; flex-shrink:0;"><i class="fa-solid fa-trash-can"></i></button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div style="text-align: right; margin-top: 25px;">
                    <button type="submit" class="btn" style="background: linear-gradient(135deg, #00A896, #028090); color: #ffffff; padding: 13px 34px; border-radius: 10px; font-weight: 800; font-size: 1rem; border: none; cursor: pointer; box-shadow: 0 4px 15px rgba(0, 168, 150, 0.35); display: inline-flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-floppy-disk"></i> Save Oral Presentation Content
                    </button>
                </div>
            </div>

        </div>
    </form>

</div>

<script>
    function addOralSubRow(containerId, inputName) {
        const container = document.getElementById(containerId);
        const div = document.createElement('div');
        div.className = 'dynamic-item-row';
        div.innerHTML = `
            <textarea name="${inputName}" rows="2" class="form-input" style="flex:1; padding:8px 12px; resize: vertical; line-height: 1.45;" required placeholder="Enter item..."></textarea>
            <button type="button" onclick="this.closest('.dynamic-item-row').remove()" style="background:#fee2e2; color:#dc2626; border:1px solid #fecaca; width:34px; height:34px; border-radius:6px; cursor:pointer; flex-shrink:0;"><i class="fa-solid fa-trash-can"></i></button>
        `;
        container.appendChild(div);
        div.querySelector('textarea').focus();
    }

    function addGuidelineRow() {
        const container = document.getElementById('guidelines-container');
        const div = document.createElement('div');
        div.className = 'dynamic-item-row';
        div.innerHTML = `
            <i class="fa-solid fa-circle-check" style="color: #00A896; font-size: 1.15rem;"></i>
            <textarea name="oral_guideline_items[]" rows="2" class="form-input" style="flex: 1; padding: 10px 14px; resize: vertical; line-height: 1.5;" required placeholder="Enter new guideline instruction..."></textarea>
            <button type="button" onclick="this.closest('.dynamic-item-row').remove()" style="background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; width: 38px; height: 38px; border-radius: 8px; cursor: pointer; display: flex; align-items: center; justify-content: center; flex-shrink: 0;" title="Delete item">
                <i class="fa-solid fa-trash-can"></i>
            </button>
        `;
        container.appendChild(div);
        div.querySelector('textarea').focus();
    }
</script>
@endsection
