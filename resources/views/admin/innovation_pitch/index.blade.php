@extends('layouts.admin_cms')

@section('header_title', 'Innovation Pitch CMS')

@section('content')
<style>
    .event-admin-wrap { display: flex; flex-direction: column; gap: 28px; }
    .admin-card-section { background: #ffffff; border-radius: 16px; border: 1px solid #e2e8f0; padding: 28px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); }
    .form-label { display: block; font-weight: 700; color: #1e293b; margin-bottom: 6px; font-size: 0.88rem; }
    .form-input { width: 100%; padding: 10px 14px; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.92rem; color: #0f172a; font-family: inherit; transition: border-color 0.2s; box-sizing: border-box; }
    .form-input:focus { border-color: #00A896; outline: none; }
    .dynamic-item-row { display: flex; align-items: center; gap: 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 10px 14px; }
</style>

@php
    $bannerTitle = $settings['pitch_banner_title'] ?? 'INNOVATION PITCH';
    $sectionTitle = $settings['pitch_section_title'] ?? 'Innovator Pitch Guidelines';
    $inviteTitle = $settings['pitch_invite_title'] ?? 'Invitation to Student Innovators & Researchers';
    $inviteBody = $settings['pitch_invite_body'] ?? 'We are delighted to invite student innovators, researchers and academicians to participate in the Innovators Pitch at the "Global One Health Confluence 2026". The pitch provides a platform to showcase innovative ideas, technologies, products, solutions, and translational research addressing challenges within the broader theme of One Health. Participants are encouraged to present solutions that demonstrate novelty, relevance, feasibility, potential impact, and scalability. The Innovators Pitch is designed to facilitate interaction with experts, industry stakeholders and potential collaborators.';

    $defaultPresGuidelines = [
        '<strong>5-minute pitch + 5-minute panel Q&A:</strong> Presenters must strictly adhere to the time allocated by session chairs.',
        '<strong>Presentation Format:</strong> Presentation should be prepared in <strong>PowerPoint (.pptx)</strong> or <strong>PDF</strong> format.',
        '<strong>Slide Limit:</strong> Maximum <strong>8–10 slides</strong> for the 5-minute pitch to maintain conciseness.',
        '<strong>Demonstrations & Media:</strong> Live demonstrations or videos are permitted but must <strong>not exceed 2 minutes</strong> and will count towards the total presentation time.',
        '<strong>Focus Areas:</strong> Pitch presentation should focus on the <strong>problem, solution, novelty, evidence/validation, potential impact, and scalability</strong> of the proposed solution.',
        '<strong>Slide Design & Clarity:</strong> Presenters are advised to use clear visuals and concise content and avoid overcrowding slides with text.',
    ];
    $presItems = !empty($settings['pitch_pres_items']) ? json_decode($settings['pitch_pres_items'], true) : $defaultPresGuidelines;
    if (!is_array($presItems) || empty($presItems)) $presItems = $defaultPresGuidelines;
@endphp

<div class="event-admin-wrap">

    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
        <div>
            <h2 style="font-size: 1.7rem; font-weight: 800; color: #0a192f; margin: 0 0 4px 0;">
                <i class="fa-solid fa-lightbulb" style="color: #00A896; margin-right: 8px;"></i> Innovation Pitch CMS
            </h2>
            <p style="color: #64748b; font-size: 0.95rem; margin: 0;">Manage every section shown on the live Innovation Pitch page.</p>
        </div>
        <a href="{{ route('events.innovation_pitch') }}" target="_blank" style="background: #ffffff; color: #0f172a; border: 1.5px solid #cbd5e1; padding: 11px 20px; border-radius: 10px; font-weight: 700; font-size: 0.92rem; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-arrow-up-right-from-square"></i> View Live Page
        </a>
    </div>

    @if(session('success'))
        <div style="background-color: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; border-radius: 12px; padding: 16px 20px; display: flex; align-items: center; gap: 10px; font-weight: 600;">
            <i class="fa-solid fa-circle-check" style="font-size: 1.3rem;"></i> {{ session('success') }}
        </div>
    @endif

    <!-- LIVE VISUAL PREVIEW -->
    <div style="background: #f8fafc; border-radius: 20px; border: 2px solid #e2e8f0; overflow: hidden; box-shadow: 0 10px 35px rgba(15, 23, 42, 0.06); position: relative;">
        <div style="position: absolute; top: 15px; right: 20px; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1.5px; color: #00A896; background: rgba(255, 255, 255, 0.95); padding: 5px 14px; border-radius: 20px; border: 1px solid #b2dfdb; z-index: 10;">
            <i class="fa-solid fa-eye"></i> Live Visual Preview
        </div>

        <!-- Banner Preview -->
        <div style="background: linear-gradient(135deg, #0a192f 0%, #0d2744 100%); padding: 52px 20px 44px; text-align: center; color: #fff;">
            <h1 style="text-transform: uppercase; font-size: 1.95rem; font-weight: 800; letter-spacing: 1.5px; color: #ffffff; margin: 0;">
                {{ $bannerTitle }}
            </h1>
        </div>

        <div style="padding: 34px 26px; max-width: 980px; margin: 0 auto; font-family: 'Poppins', sans-serif;">
            <div style="background: #ffffff; border-radius: 16px; border: 1px solid #e2e8f0; padding: 32px 28px; box-shadow: 0 6px 20px rgba(0,0,0,0.03);">
                <h2 style="font-size: 1.45rem; font-weight: 800; color: #0f172a; margin: 0 0 18px 0; border-bottom: 3px solid #00a896; padding-bottom: 10px; display: inline-block;">
                    {{ $sectionTitle }}
                </h2>

                <!-- Invitation Box -->
                <div style="background: #f0fdfa; border-left: 5px solid #00a896; border-radius: 12px; padding: 20px 24px; margin-bottom: 24px; font-size: 0.92rem; line-height: 1.75; color: #1e293b;">
                    <h3 style="font-size: 1.08rem; font-weight: 800; color: #0f172a; margin: 0 0 8px 0; display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-lightbulb" style="color: #00a896;"></i> {{ $inviteTitle }}
                    </h3>
                    <p style="margin: 0;">{!! nl2br(e($inviteBody)) !!}</p>
                </div>

                <!-- Quick Spec Cards Preview -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 14px; margin-bottom: 24px;">
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-left: 4px solid #00a896; border-radius: 10px; padding: 14px;">
                        <div style="color: #0f172a; font-size: 0.88rem; font-weight: 700; margin-bottom: 4px;"><i class="fa-solid fa-users" style="color: #00a896; margin-right: 5px;"></i> {{ $settings['pitch_spec1_title'] ?? 'Target Audience' }}</div>
                        <div style="font-size: 0.82rem; color: #475569; font-weight: 600;">{{ $settings['pitch_spec1_val'] ?? 'Students, Innovators, Researchers & Academicians' }}</div>
                    </div>
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-left: 4px solid #00a896; border-radius: 10px; padding: 14px;">
                        <div style="color: #0f172a; font-size: 0.88rem; font-weight: 700; margin-bottom: 4px;"><i class="fa-solid fa-clock" style="color: #00a896; margin-right: 5px;"></i> {{ $settings['pitch_spec2_title'] ?? 'Pitch Duration' }}</div>
                        <div style="font-size: 0.82rem; color: #475569; font-weight: 600;">{{ $settings['pitch_spec2_val'] ?? '5-Min Pitch + 5-Min Panel Q&A' }}</div>
                    </div>
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-left: 4px solid #00a896; border-radius: 10px; padding: 14px;">
                        <div style="color: #0f172a; font-size: 0.88rem; font-weight: 700; margin-bottom: 4px;"><i class="fa-solid fa-file-powerpoint" style="color: #00a896; margin-right: 5px;"></i> {{ $settings['pitch_spec3_title'] ?? 'Presentation Format' }}</div>
                        <div style="font-size: 0.82rem; color: #475569; font-weight: 600;">{{ $settings['pitch_spec3_val'] ?? 'PowerPoint / PDF (Max 8–10 Slides)' }}</div>
                    </div>
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-left: 4px solid #00a896; border-radius: 10px; padding: 14px;">
                        <div style="color: #0f172a; font-size: 0.88rem; font-weight: 700; margin-bottom: 4px;"><i class="fa-solid fa-video" style="color: #00a896; margin-right: 5px;"></i> {{ $settings['pitch_spec4_title'] ?? 'Live Demos / Videos' }}</div>
                        <div style="font-size: 0.82rem; color: #475569; font-weight: 600;">{{ $settings['pitch_spec4_val'] ?? 'Permitted up to 2 Mins' }}</div>
                    </div>
                </div>

                <!-- Pitch Submission Guidelines & Template Preview -->
                <h4 style="font-size: 1.12rem; font-weight: 800; color: #0f172a; margin: 0 0 8px 0; border-bottom: 2px solid #e2e8f0; padding-bottom: 8px;">
                    <i class="fa-solid fa-file-lines" style="color: #00a896; margin-right: 6px;"></i> {{ $settings['pitch_sub_heading'] ?? 'Pitch Submission Guidelines' }}
                </h4>
                <p style="color: #475569; font-size: 0.88rem; margin: 0 0 14px 0;">{{ $settings['pitch_sub_intro'] ?? 'Innovators must structure their initial pitch proposal submission using the template specifications outlined below:' }}</p>

                <div style="background: #f8fafc; border: 1.5px solid #cbd5e1; border-radius: 12px; padding: 18px; margin-bottom: 18px;">
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 10px; margin-bottom: 10px;">
                        <div style="background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 12px; font-size: 0.82rem;">
                            <strong style="display: block; color: #0f172a; margin-bottom: 2px;">{{ $settings['pitch_tpl_title_label'] ?? 'Title' }}</strong>
                            <span style="color: #64748b;">{{ $settings['pitch_tpl_title_desc'] ?? 'Clear and descriptive title of the proposed innovation / solution.' }}</span>
                        </div>
                        <div style="background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 12px; font-size: 0.82rem;">
                            <strong style="display: block; color: #0f172a; margin-bottom: 2px;">{{ $settings['pitch_tpl_name_label'] ?? 'Name of the Innovator' }}</strong>
                            <span style="color: #64748b;">{{ $settings['pitch_tpl_name_desc'] ?? 'Primary presenting innovator / lead researcher.' }}</span>
                        </div>
                        <div style="background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 12px; font-size: 0.82rem;">
                            <strong style="display: block; color: #0f172a; margin-bottom: 2px;">{{ $settings['pitch_tpl_team_label'] ?? 'Team Members' }}</strong>
                            <span style="color: #64748b;">{{ $settings['pitch_tpl_team_desc'] ?? 'Names and roles of co-innovators / team collaborators.' }}</span>
                        </div>
                        <div style="background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 12px; font-size: 0.82rem;">
                            <strong style="display: block; color: #0f172a; margin-bottom: 2px;">{{ $settings['pitch_tpl_mentor_label'] ?? 'Faculty Mentor (If Any)' }}</strong>
                            <span style="color: #64748b;">{{ $settings['pitch_tpl_mentor_desc'] ?? 'Name and department of faculty / institutional mentor.' }}</span>
                        </div>
                    </div>

                    <div style="background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 12px; font-size: 0.82rem; margin-bottom: 10px;">
                        <strong style="display: block; color: #0f172a; margin-bottom: 2px;">{{ $settings['pitch_tpl_inst_label'] ?? 'Institution' }}</strong>
                        <span style="color: #64748b;">{{ $settings['pitch_tpl_inst_desc'] ?? 'Name of University, College, Research Institute, or Organization.' }}</span>
                    </div>

                    <div style="background: #fff; border: 1px solid #e2e8f0; border-left: 4px solid #00a896; border-radius: 8px; padding: 12px 14px; font-size: 0.82rem; margin-bottom: 10px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                            <strong style="color: #0f172a;">{{ $settings['pitch_tpl_summary_label'] ?? 'Summary of the Idea' }}</strong>
                            <span style="background: rgba(0, 168, 150, 0.1); color: #008f7f; padding: 2px 8px; border-radius: 10px; font-weight: 700; font-size: 0.75rem;">{{ $settings['pitch_tpl_summary_limit'] ?? 'Not more than 250 words' }}</span>
                        </div>
                        <div style="color: #64748b; margin-bottom: 6px;">{{ $settings['pitch_tpl_summary_intro'] ?? 'The summary should clearly describe the following core aspects:' }}</div>
                        <ul style="margin: 0; padding-left: 18px; color: #475569; line-height: 1.5;">
                            <li>{!! $settings['pitch_tpl_summary_b1'] ?? '<strong>Problem / Need:</strong> What problem or unmet need does the innovation address?' !!}</li>
                            <li>{!! $settings['pitch_tpl_summary_b2'] ?? '<strong>Innovation / Solution:</strong> What is the proposed solution?' !!}</li>
                            <li>{!! $settings['pitch_tpl_summary_b3'] ?? '<strong>Novelty:</strong> What makes the innovation unique or different from existing approaches?' !!}</li>
                        </ul>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                        <div style="background: #fff; border: 1px solid #e2e8f0; border-left: 4px solid #028090; border-radius: 8px; padding: 10px 12px; font-size: 0.82rem;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 3px;">
                                <strong style="color: #0f172a;">{{ $settings['pitch_tpl_unique_label'] ?? 'Uniqueness of the Idea' }}</strong>
                                <span style="background: rgba(2, 128, 144, 0.1); color: #028090; padding: 1px 7px; border-radius: 10px; font-weight: 700; font-size: 0.72rem;">{{ $settings['pitch_tpl_unique_limit'] ?? 'Max 50 words' }}</span>
                            </div>
                            <span style="color: #64748b;">{{ $settings['pitch_tpl_unique_desc'] ?? 'Highlight the core differentiator and proprietary novelty.' }}</span>
                        </div>
                        <div style="background: #fff; border: 1px solid #e2e8f0; border-left: 4px solid #10b981; border-radius: 8px; padding: 10px 12px; font-size: 0.82rem;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 3px;">
                                <strong style="color: #0f172a;">{{ $settings['pitch_tpl_impact_label'] ?? 'Potential Impact' }}</strong>
                                <span style="background: rgba(16, 185, 129, 0.1); color: #059669; padding: 1px 7px; border-radius: 10px; font-weight: 700; font-size: 0.72rem;">{{ $settings['pitch_tpl_impact_limit'] ?? 'Max 100 words' }}</span>
                            </div>
                            <span style="color: #64748b;">{{ $settings['pitch_tpl_impact_desc'] ?? 'Demonstrate scalability, clinical / commercial feasibility, and health impact.' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Shortlist Notice Banner -->
                <div style="background: rgba(0, 168, 150, 0.1); border: 1.5px dashed #00a896; border-radius: 10px; padding: 12px 16px; display: flex; align-items: center; gap: 10px; color: #006b5f; font-weight: 700; font-size: 0.88rem; margin-bottom: 20px;">
                    <i class="fa-solid fa-circle-check" style="font-size: 1.15rem; color: #00a896;"></i>
                    <span>{{ $settings['pitch_shortlist_note'] ?? 'Shortlisted innovators will be invited to pitch the idea during the conference.' }}</span>
                </div>

                <!-- Presentation Guidelines Preview -->
                <h4 style="font-size: 1.08rem; font-weight: 800; color: #0f172a; margin: 0 0 10px 0; border-bottom: 2px solid #e2e8f0; padding-bottom: 8px;">
                    <i class="fa-solid fa-chalkboard-user" style="color: #00a896; margin-right: 6px;"></i> {{ $settings['pitch_pres_heading'] ?? 'Pitch Presentation Guidelines' }}
                </h4>
                <ul style="list-style: none; padding: 0; margin: 0 0 22px 0; display: flex; flex-direction: column; gap: 8px;">
                    @foreach($presItems as $pItem)
                        <li style="display: flex; align-items: flex-start; gap: 8px; font-size: 0.86rem; color: #334155; line-height: 1.5;">
                            <i class="fa-solid fa-circle-check" style="color: #00a896; margin-top: 3px;"></i>
                            <span>{!! $pItem !!}</span>
                        </li>
                    @endforeach
                </ul>

                <!-- Bottom CTA Preview -->
                <div style="text-align: center; padding-top: 14px; border-top: 1px solid #e2e8f0;">
                    <span style="background: linear-gradient(135deg, #00a896, #028090); color: #ffffff; padding: 10px 24px; border-radius: 30px; font-weight: 700; font-size: 0.88rem; display: inline-flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-paper-plane"></i> {{ $settings['pitch_cta1_label'] ?? 'Register for Innovation Pitch' }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.innovation_pitch.update') }}" method="POST">
        @csrf

        <div style="display: flex; flex-direction: column; gap: 26px;">

            <!-- 1. Page Header & Invitation -->
            <div class="admin-card-section">
                <h3 style="margin: 0 0 18px 0; font-size: 1.2rem; font-weight: 700; color: #0f172a;">
                    <i class="fa-solid fa-pen-to-square" style="color: #00A896; margin-right: 8px;"></i> 1. Page Header &amp; Invitation
                </h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-bottom: 16px;">
                    <div>
                        <label class="form-label">Hero Banner Title</label>
                        <input type="text" name="pitch_banner_title" value="{{ $bannerTitle }}" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Main Section Heading</label>
                        <input type="text" name="pitch_section_title" value="{{ $sectionTitle }}" class="form-input" required>
                    </div>
                </div>
                <div style="margin-bottom: 16px;">
                    <label class="form-label">Invitation Box Heading</label>
                    <input type="text" name="pitch_invite_title" value="{{ $inviteTitle }}" class="form-input" required>
                </div>
                <div>
                    <label class="form-label">Invitation Paragraph</label>
                    <textarea name="pitch_invite_body" rows="4" class="form-input" required>{{ $inviteBody }}</textarea>
                </div>
            </div>

            <!-- 2. Quick Specs (4 Cards) -->
            <div class="admin-card-section">
                <h3 style="margin: 0 0 18px 0; font-size: 1.2rem; font-weight: 700; color: #0f172a;">
                    <i class="fa-solid fa-list-check" style="color: #00A896; margin-right: 8px;"></i> 2. Quick Spec Cards (4 Cards)
                </h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px;">
                    <div>
                        <label class="form-label">Card 1 Title &amp; Value</label>
                        <input type="text" name="pitch_spec1_title" value="{{ $settings['pitch_spec1_title'] ?? 'Target Audience' }}" class="form-input" style="margin-bottom: 8px;">
                        <input type="text" name="pitch_spec1_val" value="{{ $settings['pitch_spec1_val'] ?? 'Students, Innovators, Researchers & Academicians' }}" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Card 2 Title &amp; Value</label>
                        <input type="text" name="pitch_spec2_title" value="{{ $settings['pitch_spec2_title'] ?? 'Pitch Duration' }}" class="form-input" style="margin-bottom: 8px;">
                        <input type="text" name="pitch_spec2_val" value="{{ $settings['pitch_spec2_val'] ?? '5-Min Pitch + 5-Min Panel Q&A' }}" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Card 3 Title &amp; Value</label>
                        <input type="text" name="pitch_spec3_title" value="{{ $settings['pitch_spec3_title'] ?? 'Presentation Format' }}" class="form-input" style="margin-bottom: 8px;">
                        <input type="text" name="pitch_spec3_val" value="{{ $settings['pitch_spec3_val'] ?? 'PowerPoint / PDF (Max 8–10 Slides)' }}" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Card 4 Title &amp; Value</label>
                        <input type="text" name="pitch_spec4_title" value="{{ $settings['pitch_spec4_title'] ?? 'Live Demos / Videos' }}" class="form-input" style="margin-bottom: 8px;">
                        <input type="text" name="pitch_spec4_val" value="{{ $settings['pitch_spec4_val'] ?? 'Permitted up to 2 Mins' }}" class="form-input">
                    </div>
                </div>
            </div>

            <!-- 3. Pitch Submission Guidelines & Template -->
            <div class="admin-card-section">
                <h3 style="margin: 0 0 18px 0; font-size: 1.2rem; font-weight: 700; color: #0f172a;">
                    <i class="fa-solid fa-file-lines" style="color: #00A896; margin-right: 8px;"></i> 3. Pitch Submission Guidelines &amp; Proposal Template
                </h3>
                <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 16px; margin-bottom: 18px;">
                    <div>
                        <label class="form-label">Submission Section Heading</label>
                        <input type="text" name="pitch_sub_heading" value="{{ $settings['pitch_sub_heading'] ?? 'Pitch Submission Guidelines' }}" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Submission Intro Line</label>
                        <input type="text" name="pitch_sub_intro" value="{{ $settings['pitch_sub_intro'] ?? 'Innovators must structure their initial pitch proposal submission using the template specifications outlined below:' }}" class="form-input">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 14px; margin-bottom: 18px;">
                    <div>
                        <label class="form-label">Field 1 (Title)</label>
                        <input type="text" name="pitch_tpl_title_label" value="{{ $settings['pitch_tpl_title_label'] ?? 'Title' }}" class="form-input" style="margin-bottom: 6px;">
                        <input type="text" name="pitch_tpl_title_desc" value="{{ $settings['pitch_tpl_title_desc'] ?? 'Clear and descriptive title of the proposed innovation / solution.' }}" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Field 2 (Name of the Innovator)</label>
                        <input type="text" name="pitch_tpl_name_label" value="{{ $settings['pitch_tpl_name_label'] ?? 'Name of the Innovator' }}" class="form-input" style="margin-bottom: 6px;">
                        <input type="text" name="pitch_tpl_name_desc" value="{{ $settings['pitch_tpl_name_desc'] ?? 'Primary presenting innovator / lead researcher.' }}" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Field 3 (Team Members)</label>
                        <input type="text" name="pitch_tpl_team_label" value="{{ $settings['pitch_tpl_team_label'] ?? 'Team Members' }}" class="form-input" style="margin-bottom: 6px;">
                        <input type="text" name="pitch_tpl_team_desc" value="{{ $settings['pitch_tpl_team_desc'] ?? 'Names and roles of co-innovators / team collaborators.' }}" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Field 4 (Faculty Mentor)</label>
                        <input type="text" name="pitch_tpl_mentor_label" value="{{ $settings['pitch_tpl_mentor_label'] ?? 'Faculty Mentor (If Any)' }}" class="form-input" style="margin-bottom: 6px;">
                        <input type="text" name="pitch_tpl_mentor_desc" value="{{ $settings['pitch_tpl_mentor_desc'] ?? 'Name and department of faculty / institutional mentor.' }}" class="form-input">
                    </div>
                    <div style="grid-column: 1 / -1;">
                        <label class="form-label">Field 5 (Institution)</label>
                        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 12px;">
                            <input type="text" name="pitch_tpl_inst_label" value="{{ $settings['pitch_tpl_inst_label'] ?? 'Institution' }}" class="form-input">
                            <input type="text" name="pitch_tpl_inst_desc" value="{{ $settings['pitch_tpl_inst_desc'] ?? 'Name of University, College, Research Institute, or Organization.' }}" class="form-input">
                        </div>
                    </div>
                </div>

                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px; margin-bottom: 16px;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr 2fr; gap: 12px; margin-bottom: 10px;">
                        <div>
                            <label class="form-label">Summary Label</label>
                            <input type="text" name="pitch_tpl_summary_label" value="{{ $settings['pitch_tpl_summary_label'] ?? 'Summary of the Idea' }}" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Word Limit Badge</label>
                            <input type="text" name="pitch_tpl_summary_limit" value="{{ $settings['pitch_tpl_summary_limit'] ?? 'Not more than 250 words' }}" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Summary Intro</label>
                            <input type="text" name="pitch_tpl_summary_intro" value="{{ $settings['pitch_tpl_summary_intro'] ?? 'The summary should clearly describe the following core aspects:' }}" class="form-input">
                        </div>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 8px;">
                        <input type="text" name="pitch_tpl_summary_b1" value="{{ $settings['pitch_tpl_summary_b1'] ?? '<strong>Problem / Need:</strong> What problem or unmet need does the innovation address?' }}" class="form-input">
                        <input type="text" name="pitch_tpl_summary_b2" value="{{ $settings['pitch_tpl_summary_b2'] ?? '<strong>Innovation / Solution:</strong> What is the proposed solution?' }}" class="form-input">
                        <input type="text" name="pitch_tpl_summary_b3" value="{{ $settings['pitch_tpl_summary_b3'] ?? '<strong>Novelty:</strong> What makes the innovation unique or different from existing approaches?' }}" class="form-input">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 14px;">
                        <label class="form-label">Uniqueness Label, Limit &amp; Desc</label>
                        <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 8px; margin-bottom: 8px;">
                            <input type="text" name="pitch_tpl_unique_label" value="{{ $settings['pitch_tpl_unique_label'] ?? 'Uniqueness of the Idea' }}" class="form-input">
                            <input type="text" name="pitch_tpl_unique_limit" value="{{ $settings['pitch_tpl_unique_limit'] ?? 'Max 50 words' }}" class="form-input">
                        </div>
                        <input type="text" name="pitch_tpl_unique_desc" value="{{ $settings['pitch_tpl_unique_desc'] ?? 'Highlight the core differentiator and proprietary novelty.' }}" class="form-input">
                    </div>
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 14px;">
                        <label class="form-label">Potential Impact Label, Limit &amp; Desc</label>
                        <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 8px; margin-bottom: 8px;">
                            <input type="text" name="pitch_tpl_impact_label" value="{{ $settings['pitch_tpl_impact_label'] ?? 'Potential Impact' }}" class="form-input">
                            <input type="text" name="pitch_tpl_impact_limit" value="{{ $settings['pitch_tpl_impact_limit'] ?? 'Max 100 words' }}" class="form-input">
                        </div>
                        <input type="text" name="pitch_tpl_impact_desc" value="{{ $settings['pitch_tpl_impact_desc'] ?? 'Demonstrate scalability, clinical / commercial feasibility, and health impact.' }}" class="form-input">
                    </div>
                </div>

                <div>
                    <label class="form-label">Shortlist Notice Banner Text</label>
                    <input type="text" name="pitch_shortlist_note" value="{{ $settings['pitch_shortlist_note'] ?? 'Shortlisted innovators will be invited to pitch the idea during the conference.' }}" class="form-input">
                </div>
            </div>

            <!-- 4. Pitch Presentation Guidelines (Dynamic List) -->
            <div class="admin-card-section">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 10px;">
                    <h3 style="margin: 0; font-size: 1.2rem; font-weight: 700; color: #0f172a;">
                        <i class="fa-solid fa-chalkboard-user" style="color: #00A896; margin-right: 8px;"></i> 4. Pitch Presentation Guidelines
                    </h3>
                    <button type="button" onclick="addPitchPresRow()" style="background: #e6fffa; color: #0d9488; border: 1.5px solid #99f6e4; padding: 8px 16px; border-radius: 8px; font-weight: 700; font-size: 0.88rem; cursor: pointer;">
                        <i class="fa-solid fa-plus"></i> Add Guideline
                    </button>
                </div>
                <div style="margin-bottom: 14px;">
                    <label class="form-label">Section Heading</label>
                    <input type="text" name="pitch_pres_heading" value="{{ $settings['pitch_pres_heading'] ?? 'Pitch Presentation Guidelines' }}" class="form-input">
                </div>
                <input type="hidden" name="pitch_pres_submitted" value="1">
                <div id="pitch-pres-container" style="display: flex; flex-direction: column; gap: 10px;">
                    @foreach($presItems as $pItem)
                        <div class="dynamic-item-row">
                            <i class="fa-solid fa-circle-check" style="color: #00A896;"></i>
                            <textarea name="pitch_pres_items[]" rows="2" class="form-input" style="flex: 1; resize: vertical; line-height: 1.5;" required>{{ $pItem }}</textarea>
                            <button type="button" onclick="this.closest('.dynamic-item-row').remove()" style="background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; width: 38px; height: 38px; border-radius: 8px; cursor: pointer; flex-shrink: 0;">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- 5. Action CTA Button -->
            <div class="admin-card-section">
                <h3 style="margin: 0 0 16px 0; font-size: 1.2rem; font-weight: 700; color: #0f172a;">
                    <i class="fa-solid fa-paper-plane" style="color: #00A896; margin-right: 8px;"></i> 5. Bottom CTA Button
                </h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px;">
                    <div>
                        <label class="form-label">Button Label</label>
                        <input type="text" name="pitch_cta1_label" value="{{ $settings['pitch_cta1_label'] ?? 'Register for Innovation Pitch' }}" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Button Target URL</label>
                        <input type="text" name="pitch_cta1_url" value="{{ $settings['pitch_cta1_url'] ?? 'https://forms.gle/VQGMnYyDZHcUAJP16' }}" class="form-input">
                    </div>
                </div>

                <div style="text-align: right; margin-top: 24px;">
                    <button type="submit" class="btn" style="background: linear-gradient(135deg, #00A896, #028090); color: #ffffff; padding: 13px 34px; border-radius: 10px; font-weight: 800; font-size: 1rem; border: none; cursor: pointer; box-shadow: 0 4px 15px rgba(0, 168, 150, 0.35); display: inline-flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-floppy-disk"></i> Save Innovation Pitch Content
                    </button>
                </div>
            </div>

        </div>
    </form>

</div>

<script>
    function addPitchPresRow() {
        const container = document.getElementById('pitch-pres-container');
        const div = document.createElement('div');
        div.className = 'dynamic-item-row';
        div.innerHTML = `
            <i class="fa-solid fa-circle-check" style="color: #00A896;"></i>
            <textarea name="pitch_pres_items[]" rows="2" class="form-input" style="flex: 1; resize: vertical; line-height: 1.5;" required placeholder="Enter presentation guideline..."></textarea>
            <button type="button" onclick="this.closest('.dynamic-item-row').remove()" style="background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; width: 38px; height: 38px; border-radius: 8px; cursor: pointer; flex-shrink: 0;">
                <i class="fa-solid fa-trash-can"></i>
            </button>
        `;
        container.appendChild(div);
        div.querySelector('textarea').focus();
    }
</script>
@endsection
