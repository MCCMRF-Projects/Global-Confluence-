@extends('layouts.admin_cms')

@section('header_title', 'Hero Banner Configuration')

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
            background: linear-gradient(180deg, #3b82f6 0%, #2563eb 100%);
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
            color: #3b82f6;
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
            border-color: #3b82f6;
            outline: none;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .btn-primary {
            background: #eef2ff;
            color: #4f46e5;
            border: 1px solid #e0e7ff;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-primary:hover {
            background: #e0e7ff;
        }

        .btn-save {
            background: #2563eb;
            color: #ffffff;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1.05rem;
            cursor: pointer;
            transition: background 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-save:hover {
            background: #1d4ed8;
        }

        .organizer-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .organizer-item {
            display: flex;
            align-items: center;
            gap: 15px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 12px;
            transition: all 0.2s;
        }
        .organizer-item:hover {
            border-color: #cbd5e1;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .drag-handle {
            cursor: grab;
            color: #94a3b8;
            padding: 0 10px;
        }
        .drag-handle:active {
            cursor: grabbing;
        }
        
        .btn-icon {
            background: none;
            border: none;
            cursor: pointer;
            color: #ef4444;
            padding: 8px;
            border-radius: 6px;
            transition: background 0.2s;
        }
        .btn-icon:hover {
            background: #fee2e2;
        }
        .btn-icon.edit { color: #3b82f6; }
        .btn-icon.edit:hover { background: #dbeafe; }

    </style>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div class="page-title" style="margin-bottom: 0;">
            Hero Banner Configuration
        </div>
        <a href="{{ route('admin.dashboard') }}" style="color: #64748b; font-size: 1.5rem; text-decoration: none; padding: 5px 10px; border-radius: 6px; transition: background 0.2s;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='transparent'" title="Close">
            <i class="fa-solid fa-xmark"></i>
        </a>
    </div>

    @if(session('success'))
        <div class="success-alert">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    <!-- Section Header Details -->
    <div class="config-card">
        <div class="card-header">
            <div class="card-title">
                <i class="fa-solid fa-user-group"></i> Section Header Details
            </div>
        </div>

        <form method="POST" action="{{ route('admin.hero.update') }}" enctype="multipart/form-data">
            @csrf
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px;">
                <div class="form-group">
                    <label class="form-label">Institution Name</label>
                    <input type="text" name="hero_institution" class="form-control" value="{{ $allSettings['hero_institution'] ?? 'Madras Christian College' }}">
                </div>

                <div class="form-group">
                    <label class="form-label">Institution Subtitle/Type (in brackets)</label>
                    <input type="text" name="hero_institution_type" class="form-control" value="{{ $allSettings['hero_institution_type'] ?? 'Autonomous' }}">
                </div>

                <div class="form-group" style="grid-column: 1 / -1;">
                    <label class="form-label">Institution Address</label>
                    <input type="text" name="hero_institution_address" class="form-control" value="{{ $allSettings['hero_institution_address'] ?? 'Tambaram East, Chennai – 600059, Tamil Nadu, India' }}">
                </div>

                <div class="form-group" style="grid-column: 1 / -1;">
                    <label class="form-label">Sponsors Text (above Sponsored badge)</label>
                    <textarea name="hero_sponsor_text" class="form-control" rows="2">{{ $allSettings['hero_sponsor_text'] ?? "Anusandhan National Research Foundation (ANRF) &\nCouncil of Scientific & Industrial Research (CSIR- INDIA)" }}</textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Pre-Title (e.g. Sponsored)</label>
                    <input type="text" name="hero_pre_title" class="form-control" value="{{ $allSettings['hero_pre_title'] ?? 'Sponsored' }}">
                </div>

                <div class="form-group">
                    <label class="form-label">Main Title (Part 1)</label>
                    <input type="text" name="hero_title_part1" class="form-control" placeholder="e.g. GLOBAL" value="{{ $allSettings['hero_title_part1'] ?? 'GLOBAL' }}">
                </div>

                <div class="form-group">
                    <label class="form-label">Main Title (Highlighted Part)</label>
                    <input type="text" name="hero_title_highlight" class="form-control" placeholder="e.g. ONE HEALTH" value="{{ $allSettings['hero_title_highlight'] ?? 'ONE HEALTH' }}">
                </div>

                <div class="form-group">
                    <label class="form-label">Main Title (Part 3)</label>
                    <input type="text" name="hero_title_part2" class="form-control" placeholder="e.g. CONFLUENCE 2026" value="{{ $allSettings['hero_title_part2'] ?? 'CONFLUENCE 2026' }}">
                </div>

                <div class="form-group" style="grid-column: 1 / -1;">
                    <label class="form-label">Subtitle (e.g. Bridging Microbes...)</label>
                    <input type="text" name="hero_subtitle" class="form-control" value="{{ $allSettings['hero_subtitle'] ?? 'Bridging Microbes, Molecules & Mankind for Sustainability' }}">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Dates</label>
                    <input type="text" name="hero_dates" class="form-control" value="{{ $allSettings['hero_dates'] ?? '21st and 22nd December 2026' }}">
                </div>

                <div class="form-group">
                    <label class="form-label">Mode (e.g. HYBRID MODE)</label>
                    <input type="text" name="hero_mode" class="form-control" value="{{ $allSettings['hero_mode'] ?? 'HYBRID MODE' }}">
                </div>

                <div class="form-group">
                    <label class="form-label">Organizers Prefix Label (e.g. BY)</label>
                    <input type="text" name="hero_by_label" class="form-control" value="{{ $allSettings['hero_by_label'] ?? 'BY' }}">
                </div>

                <!-- Dynamic Hero Action Buttons CRUD -->
                @php
                    $heroButtons = isset($allSettings['hero_buttons_json'])
                        ? (json_decode($allSettings['hero_buttons_json'], true) ?: [])
                        : [
                            [
                                'text' => !empty($allSettings['hero_btn1_text']) ? $allSettings['hero_btn1_text'] : 'REGISTER NOW',
                                'link' => !empty($allSettings['hero_btn1_link']) ? $allSettings['hero_btn1_link'] : '/registration',
                                'style' => 'navy',
                            ],
                            [
                                'text' => !empty($allSettings['hero_btn2_text']) ? $allSettings['hero_btn2_text'] : 'Innov Pitch/ Hackathon',
                                'link' => !empty($allSettings['hero_btn2_link']) ? $allSettings['hero_btn2_link'] : '/events/hackathon',
                                'style' => 'green',
                            ],
                        ];
                @endphp
                <div class="form-group" style="grid-column: 1 / -1; background: #f8fafc; padding: 20px; border-radius: 10px; border: 1px solid #e2e8f0;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; flex-wrap: wrap; gap: 10px;">
                        <label class="form-label" style="margin: 0; font-size: 1rem; color: #0f172a;">Hero CTA Action Buttons (CRUD)</label>
                        <button type="button" class="btn-primary" onclick="addHeroBtnRow()" style="padding: 7px 14px; font-size: 0.85rem;">
                            <i class="fa-solid fa-plus"></i> Add Button
                        </button>
                    </div>
                    <input type="hidden" name="hero_buttons_submitted" value="1">
                    <div id="hero-buttons-container" style="display: flex; flex-direction: column; gap: 10px;">
                        @foreach($heroButtons as $hb)
                            <div class="hero-btn-row" style="display: grid; grid-template-columns: 1.2fr 1.2fr 160px auto; gap: 10px; align-items: center; background: #fff; padding: 12px; border-radius: 8px; border: 1px solid #cbd5e1;">
                                <input type="text" name="hero_btn_texts[]" class="form-control" value="{{ $hb['text'] ?? '' }}" placeholder="Button Text (e.g. REGISTER NOW)" required>
                                <input type="text" name="hero_btn_links[]" class="form-control" value="{{ $hb['link'] ?? '' }}" placeholder="Link (e.g. /registration)" required>
                                <select name="hero_btn_styles[]" class="form-control">
                                    <option value="navy" {{ ($hb['style'] ?? 'navy') === 'navy' ? 'selected' : '' }}>Navy Style</option>
                                    <option value="green" {{ ($hb['style'] ?? '') === 'green' ? 'selected' : '' }}>Green / Teal Style</option>
                                </select>
                                <button type="button" onclick="this.closest('.hero-btn-row').remove()" class="btn-icon" title="Delete Button">
                                    <i class="fa-regular fa-trash-can"></i>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="form-group" style="grid-column: 1 / -1;">
                    <label class="form-label">Background Image</label>
                    <input type="file" name="hero_bg_image" class="form-control" accept="image/*">
                    @php $bg = $allSettings['hero_bg_image'] ?? ''; @endphp
                    @if($bg)
                        <div style="margin-top: 10px; display: flex; align-items: center; gap: 15px; flex-wrap: wrap;">
                            <img src="{{ asset($bg) }}" alt="Hero Background" style="max-height: 80px; border-radius: 8px; border: 1px solid #cbd5e1;">
                            <label style="display: inline-flex; align-items: center; gap: 6px; color: #dc2626; font-size: 0.85rem; font-weight: 600; cursor: pointer;">
                                <input type="checkbox" name="remove_hero_bg_image" value="1"> Remove Background Image
                            </label>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Header Brand & Sponsor Logos Configuration -->
            @php
                $navSponsorLogos = !empty($allSettings['nav_sponsor_logos_json'])
                    ? (json_decode($allSettings['nav_sponsor_logos_json'], true) ?: [])
                    : [
                        ['label' => 'Anusandhan National Research Foundation (ANRF)', 'image' => $allSettings['nav_sponsor_logo_1'] ?? 'images/anrf-logo.jpg'],
                        ['label' => 'Council of Scientific & Industrial Research (CSIR - India)', 'image' => $allSettings['nav_sponsor_logo_2'] ?? 'images/csir-logo.jpg'],
                    ];
            @endphp
            <div style="margin-top: 30px; padding-top: 25px; border-top: 2px dashed #e2e8f0;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; flex-wrap: wrap; gap: 10px;">
                    <h4 style="color: #1e293b; font-size: 1.1rem; font-weight: 700; margin: 0; display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-images" style="color: #009688;"></i> Header Logos (College &amp; Right-Side Sponsor Logos CRUD)
                    </h4>
                    <button type="button" class="btn-primary" onclick="addSponsorLogoRow()" style="padding: 8px 14px; font-size: 0.85rem;">
                        <i class="fa-solid fa-plus"></i> Add Sponsor Logo
                    </button>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Main Header Logo (Left)</label>
                        <input type="file" name="nav_logo_main" class="form-control" accept="image/*">
                        @php $mainLogo = $allSettings['nav_logo_main'] ?? 'images/MMC-LOGO-2.jpg'; @endphp
                        <div style="margin-top: 8px;">
                            <img src="{{ asset($mainLogo) }}" alt="Main Header Logo" style="max-height: 60px; border-radius: 6px; border: 1px solid #cbd5e1; padding: 4px; background: #fff;">
                        </div>
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Sponsor Logos Height (px)</label>
                        <input type="number" name="nav_sponsor_logo_height" class="form-control" min="35" max="120" value="{{ $allSettings['nav_sponsor_logo_height'] ?? '80' }}">
                    </div>
                </div>

                <input type="hidden" name="nav_sponsor_logos_submitted" value="1">
                <div id="sponsor-logos-container" style="display: flex; flex-direction: column; gap: 12px;">
                    @foreach($navSponsorLogos as $idx => $spLogo)
                        <div class="sponsor-logo-row" style="display: grid; grid-template-columns: 90px 1fr 1fr auto; gap: 14px; align-items: center; background: #f8fafc; padding: 12px 15px; border-radius: 10px; border: 1px solid #e2e8f0;">
                            <div style="text-align: center;">
                                <img src="{{ asset($spLogo['image'] ?? 'images/anrf-logo.jpg') }}" style="max-height: 55px; max-width: 80px; object-fit: contain; background: #fff; padding: 4px; border-radius: 6px; border: 1px solid #cbd5e1;">
                                <input type="hidden" name="sponsor_logo_existing[]" value="{{ $spLogo['image'] ?? '' }}">
                            </div>
                            <input type="text" name="sponsor_logo_labels[]" class="form-control" value="{{ $spLogo['label'] ?? '' }}" placeholder="Sponsor / Agency Name" required>
                            <input type="file" name="sponsor_logo_files[]" class="form-control" accept="image/*">
                            <button type="button" onclick="this.closest('.sponsor-logo-row').remove()" class="btn-icon" title="Delete Logo">
                                <i class="fa-regular fa-trash-can"></i>
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Topbar Announcement Ticker CRUD & WhatsApp Integration -->
            @php
                $tickerItems = [];
                foreach ($allSettings as $k => $v) {
                    if (str_starts_with($k, 'topbar_ticker_') && $k !== 'topbar_ticker_mode' && $k !== 'topbar_ticker_count' && !empty(trim($v))) {
                        $tIdx = (int)str_replace('topbar_ticker_', '', $k);
                        $tickerItems[$tIdx] = trim($v);
                    }
                }
                ksort($tickerItems);
                $tickerItems = array_values($tickerItems);
                if (empty($tickerItems)) {
                    $tickerItems = [
                        'All the Presentation will be published as a conference proceedings in ISBN indexed book',
                        'Quality presentation will be peer reviewed and considered for further publication in selected Scopus/ WoS indexed journals',
                    ];
                }
            @endphp
            <div style="margin-top: 30px; padding-top: 25px; border-top: 2px dashed #e2e8f0;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; flex-wrap: wrap; gap: 10px;">
                    <h4 style="color: #1e293b; font-size: 1.1rem; font-weight: 700; margin: 0; display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-bullhorn" style="color: #2563eb;"></i> Topbar Announcements (CRUD) &amp; WhatsApp Button
                    </h4>
                    <button type="button" class="btn-primary" onclick="addTickerRow()" style="padding: 8px 14px; font-size: 0.85rem;">
                        <i class="fa-solid fa-plus"></i> Add Announcement
                    </button>
                </div>

                <input type="hidden" name="topbar_tickers_submitted" value="1">
                <div id="topbar-tickers-container" style="display: flex; flex-direction: column; gap: 10px; margin-bottom: 18px;">
                    @foreach($tickerItems as $tItem)
                        <div class="ticker-item-row" style="display: flex; gap: 10px; align-items: center;">
                            <input type="text" name="custom_ticker_items[]" class="form-control" value="{{ $tItem }}" placeholder="Enter topbar marquee announcement..." required>
                            <button type="button" onclick="this.closest('.ticker-item-row').remove()" class="btn-icon" title="Delete Announcement">
                                <i class="fa-regular fa-trash-can"></i>
                            </button>
                        </div>
                    @endforeach
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Topbar Speed (sec)</label>
                        <input type="number" name="topbar_speed" class="form-control" min="15" max="150" value="{{ $allSettings['topbar_speed'] ?? '55' }}">
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Topbar Background</label>
                        <input type="color" name="topbar_bg_color" class="form-control" value="{{ $allSettings['topbar_bg_color'] ?? '#0f233a' }}" style="height: 44px; padding: 4px;">
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Topbar Text Color</label>
                        <input type="color" name="topbar_text_color" class="form-control" value="{{ $allSettings['topbar_text_color'] ?? '#ffffff' }}" style="height: 44px; padding: 4px;">
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">WhatsApp Direct Link</label>
                        <input type="text" name="contact_whatsapp_link" class="form-control" placeholder="e.g. https://wa.me/918148018894" value="{{ $allSettings['contact_whatsapp_link'] ?? 'https://wa.me/918148018894' }}">
                    </div>
                </div>
            </div>
            
            <div style="text-align: right; margin-top: 20px;">
                <button type="submit" class="btn-save">Save Details</button>
            </div>
        </form>
    </div>

    <!-- Organizers Directory -->
    <div class="config-card">
        <div class="card-header">
            <div class="card-title">
                <i class="fa-solid fa-address-book"></i> Organizers Directory
                <span style="font-size: 0.85rem; font-weight: 500; color: #64748b; margin-left: 12px;">
                    Drag rows to reorder listing order on the Hero banner
                </span>
            </div>
            <button class="btn-primary" onclick="openModal('addOrganizerModal')">
                <i class="fa-solid fa-plus"></i> Add New Organizer
            </button>
        </div>

        <ul class="organizer-list" id="sortable-organizers">
            @foreach($organizers as $org)
                <li class="organizer-item" data-id="{{ $org->id }}">
                    <div class="drag-handle"><i class="fa-solid fa-grip-vertical"></i></div>
                    
                    <div style="flex-grow: 1;">
                        <span style="font-size: 0.8rem; color: #64748b; font-weight: 600; display: block; margin-bottom: 4px;">ORGANIZER NAME</span>
                        <div style="font-weight: 500; color: #1e293b;">{{ $org->name }}</div>
                    </div>

                    <div style="display: flex; gap: 10px;">
                        <button class="btn-icon edit" onclick="openEditModal({{ $org->id }}, '{{ addslashes($org->name) }}')">
                            <i class="fa-solid fa-pen"></i>
                        </button>
                        <form action="{{ route('admin.hero.organizers.destroy', $org->id) }}" method="POST" onsubmit="return confirm('Delete this organizer?');" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-icon">
                                <i class="fa-regular fa-trash-can"></i>
                            </button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>


    <!-- Modals -->
    <style>
        .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.6); z-index: 1000; align-items: center; justify-content: center; backdrop-filter: blur(4px); }
        .modal-container { background: #fff; border-radius: 12px; width: 90%; max-width: 500px; box-shadow: 0 25px 50px rgba(0,0,0,0.15); overflow: hidden; }
        .modal-header { padding: 20px 25px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; background: #f8fafc; }
        .modal-body { padding: 30px 25px; }
        .modal-footer { padding: 15px 25px; border-top: 1px solid #f1f5f9; text-align: right; background: #f8fafc; }
    </style>

    <!-- Add Modal -->
    <div class="modal-overlay" id="addOrganizerModal">
        <div class="modal-container">
            <div class="modal-header">
                <h3 style="margin: 0; font-size: 1.2rem; color: #1e293b;">Add Organizer</h3>
                <button onclick="closeModal('addOrganizerModal')" style="background: none; border: none; font-size: 1.5rem; cursor: pointer; color: #94a3b8;"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <form method="POST" action="{{ route('admin.hero.organizers.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="form-group mb-0">
                        <label class="form-label">Organizer Name</label>
                        <input type="text" name="name" class="form-control" required placeholder="e.g. DEPARTMENT OF MICROBIOLOGY">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" style="background: none; border: none; font-weight: 600; color: #64748b; margin-right: 15px; cursor: pointer;" onclick="closeModal('addOrganizerModal')">Cancel</button>
                    <button type="submit" class="btn-primary" style="padding: 10px 20px;">Save</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal-overlay" id="editOrganizerModal">
        <div class="modal-container">
            <div class="modal-header">
                <h3 style="margin: 0; font-size: 1.2rem; color: #1e293b;">Edit Organizer</h3>
                <button onclick="closeModal('editOrganizerModal')" style="background: none; border: none; font-size: 1.5rem; cursor: pointer; color: #94a3b8;"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <form method="POST" id="editOrganizerForm">
                @csrf @method('PUT')
                <div class="modal-body">
                    <div class="form-group mb-0">
                        <label class="form-label">Organizer Name</label>
                        <input type="text" name="name" id="editOrgName" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" style="background: none; border: none; font-weight: 600; color: #64748b; margin-right: 15px; cursor: pointer;" onclick="closeModal('editOrganizerModal')">Cancel</button>
                    <button type="submit" class="btn-primary" style="padding: 10px 20px;">Update</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Include SortableJS -->
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
    <script>
        function openModal(id) { document.getElementById(id).style.display = 'flex'; }
        function closeModal(id) { document.getElementById(id).style.display = 'none'; }

        function addHeroBtnRow() {
            const container = document.getElementById('hero-buttons-container');
            const row = document.createElement('div');
            row.className = 'hero-btn-row';
            row.style.cssText = 'display: grid; grid-template-columns: 1.2fr 1.2fr 160px auto; gap: 10px; align-items: center; background: #fff; padding: 12px; border-radius: 8px; border: 1px solid #cbd5e1;';
            row.innerHTML = `
                <input type="text" name="hero_btn_texts[]" class="form-control" placeholder="Button Label" required>
                <input type="text" name="hero_btn_links[]" class="form-control" placeholder="/registration or https://..." required>
                <select name="hero_btn_styles[]" class="form-control">
                    <option value="navy">Navy Style</option>
                    <option value="green">Green / Teal Style</option>
                </select>
                <button type="button" onclick="this.closest('.hero-btn-row').remove()" class="btn-icon" title="Delete Button"><i class="fa-regular fa-trash-can"></i></button>
            `;
            container.appendChild(row);
        }

        function addSponsorLogoRow() {
            const container = document.getElementById('sponsor-logos-container');
            const row = document.createElement('div');
            row.className = 'sponsor-logo-row';
            row.style.cssText = 'display: grid; grid-template-columns: 90px 1fr 1fr auto; gap: 14px; align-items: center; background: #f8fafc; padding: 12px 15px; border-radius: 10px; border: 1px solid #e2e8f0;';
            row.innerHTML = `
                <div style="text-align: center; color: #94a3b8; font-size: 0.78rem; font-weight: 700;">NEW LOGO<input type="hidden" name="sponsor_logo_existing[]" value=""></div>
                <input type="text" name="sponsor_logo_labels[]" class="form-control" placeholder="Sponsor / Agency Name" required>
                <input type="file" name="sponsor_logo_files[]" class="form-control" accept="image/*" required>
                <button type="button" onclick="this.closest('.sponsor-logo-row').remove()" class="btn-icon" title="Delete Logo"><i class="fa-regular fa-trash-can"></i></button>
            `;
            container.appendChild(row);
        }

        function addTickerRow() {
            const container = document.getElementById('topbar-tickers-container');
            const row = document.createElement('div');
            row.className = 'ticker-item-row';
            row.style.cssText = 'display: flex; gap: 10px; align-items: center;';
            row.innerHTML = `
                <input type="text" name="custom_ticker_items[]" class="form-control" placeholder="Enter topbar marquee announcement..." required>
                <button type="button" onclick="this.closest('.ticker-item-row').remove()" class="btn-icon" title="Delete Announcement"><i class="fa-regular fa-trash-can"></i></button>
            `;
            container.appendChild(row);
        }
        
        function openEditModal(id, name) {
            document.getElementById('editOrganizerForm').action = '/admin/hero/organizers/' + id;
            document.getElementById('editOrgName').value = name;
            openModal('editOrganizerModal');
        }

        // Initialize drag and drop
        document.addEventListener('DOMContentLoaded', function() {
            var el = document.getElementById('sortable-organizers');
            var sortable = Sortable.create(el, {
                handle: '.drag-handle',
                animation: 150,
                onEnd: function () {
                    // Get new order
                    let order = [];
                    document.querySelectorAll('#sortable-organizers .organizer-item').forEach(function(item) {
                        order.push(item.getAttribute('data-id'));
                    });
                    
                    // Send ajax request to save order
                    fetch('{{ route('admin.hero.organizers.reorder') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ order: order })
                    }).then(response => response.json())
                      .then(data => {
                          if(!data.success) alert('Failed to save new order.');
                      });
                }
            });
        });
    </script>
@endsection
