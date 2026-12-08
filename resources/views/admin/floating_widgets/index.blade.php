@extends('layouts.admin_cms')

@section('header_title', 'Floating Side Widgets CMS')

@section('content')
@php
    $defaultJournals = [
        ['name' => 'Current Drug Discovery', 'url' => 'https://www.benthamscience.com/public/journals/current-drug-discovery-technologies'],
        ['name' => 'Current Pharmaceutical Biotechnology', 'url' => 'https://www.benthamscience.com/public/journals/current-pharmaceutical-biotechnology'],
        ['name' => 'Royal Society of Chemistry', 'url' => 'https://www.rsc.org/'],
        ['name' => 'Health Policy and Planning', 'url' => 'https://academic.oup.com/heapol'],
        ['name' => 'International Journal of Phytomedicines and Related Industries', 'url' => 'https://indianjournals.com/journals/mpijpri'],
        ['name' => 'Current Green Chemistry', 'url' => 'https://www.benthamscience.com/journals/current-green-chemistry'],
    ];
    $pubItems = !empty($settings['floating_pub_items_json']) ? json_decode($settings['floating_pub_items_json'], true) : $defaultJournals;
    if (!is_array($pubItems) || empty($pubItems)) {
        $pubItems = $defaultJournals;
    }

    $qrCards = isset($settings['floating_ipa_qr_cards_json'])
        ? (json_decode($settings['floating_ipa_qr_cards_json'], true) ?: [])
        : [[
            'title' => $settings['floating_ipa_qr_title'] ?? 'Scan Here for Innovation Pitch & Hackathon',
            'image' => $settings['floating_ipa_qr_image'] ?? 'images/ipa-hack-qr.png',
            'btn_label' => $settings['floating_ipa_qr_btn_label'] ?? 'Apply Online',
            'btn_url' => $settings['floating_ipa_qr_btn_url'] ?? '/events/hackathon',
        ]];

    $edgeTabs = isset($settings['floating_edge_tabs_json'])
        ? (json_decode($settings['floating_edge_tabs_json'], true) ?: [])
        : [[
            'label' => $settings['floating_notif_label'] ?? 'Notification',
            'url' => $settings['floating_notif_url'] ?? '/#conference-brochures',
            'icon' => $settings['floating_notif_icon'] ?? 'fa-solid fa-bell',
        ]];
@endphp

<!-- LIVE VISUAL PREVIEW -->
<div style="background: #f8fafc; border-radius: 16px; border: 2px solid #e2e8f0; padding: 20px 24px; margin-bottom: 24px; position: relative;">
    <div style="font-size: 0.72rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1.4px; color: #00A896; margin-bottom: 12px;">
        <i class="fa-solid fa-eye"></i> Live Visual Preview — Right Edge Floating Tabs &amp; QR Cards
    </div>
    <div style="display: flex; gap: 18px; flex-wrap: wrap; align-items: stretch;">
        <!-- Edge Tabs Strip Preview -->
        <div style="background: linear-gradient(135deg, #0a192f, #112240); border-radius: 12px; padding: 14px 16px; display: flex; align-items: center; gap: 10px; flex-wrap: wrap; flex: 1; min-width: 260px;">
            @if(($settings['floating_ipa_qr_show'] ?? '1') == '1')
                <span style="background: linear-gradient(90deg, #028090, #00A896); color: #fff; border: 1.5px solid #fff; border-radius: 10px; padding: 7px 14px; font-size: 0.8rem; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="{{ $settings['floating_ipa_qr_icon'] ?? 'fa-solid fa-qrcode' }}"></i> {{ $settings['floating_ipa_qr_tab_label'] ?? 'Innovation Pitch and Hackathon' }}
                </span>
            @endif
            @if(($settings['floating_notif_show'] ?? '1') == '1')
                @foreach($edgeTabs as $etPrev)
                    <span style="background: linear-gradient(90deg, #028090, #00A896); color: #fff; border: 1.5px solid #fff; border-radius: 10px; padding: 7px 14px; font-size: 0.8rem; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="{{ $etPrev['icon'] ?? 'fa-solid fa-bell' }}"></i> {{ $etPrev['label'] }}
                    </span>
                @endforeach
            @endif
            @if(($settings['floating_pub_show'] ?? '1') == '1')
                <span style="background: linear-gradient(90deg, #028090, #00A896); color: #fff; border: 1.5px solid #fff; border-radius: 10px; padding: 7px 14px; font-size: 0.8rem; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fa-solid fa-book-open"></i> {{ $settings['floating_pub_badge'] ?? 'Publication' }}
                </span>
            @endif
        </div>
        <!-- Active QR Cards Mini Preview -->
        @if(count($qrCards) > 0)
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                @foreach($qrCards as $qPrev)
                    <div style="background: #fff; border: 1.5px solid #d1fae5; border-radius: 12px; padding: 10px 12px; text-align: center; width: 150px;">
                        @if(!empty($qPrev['image']))
                            <img src="{{ asset($qPrev['image']) }}" alt="QR" style="max-height: 68px; border-radius: 6px; margin-bottom: 6px;">
                        @else
                            <div style="height: 68px; display: flex; align-items: center; justify-content: center; background: #f1f5f9; border-radius: 6px; color: #94a3b8; font-size: 0.72rem; margin-bottom: 6px;">No Image</div>
                        @endif
                        <div style="font-size: 0.72rem; font-weight: 700; color: #0f172a; line-height: 1.3;">{{ $qPrev['title'] ?? '' }}</div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid var(--admin-border); padding-bottom: 15px; flex-wrap: wrap; gap: 12px;">
        <div>
            <h3 style="color: var(--admin-sidebar); margin-bottom: 5px;">Floating Side Widgets Management</h3>
            <p style="font-size: 0.9rem; color: #64748b; margin: 0;">Customize all right-edge floating widgets (Innovation Pitch &amp; Hackathon QR Scanner, Notification Shortcut, and Publication List).</p>
        </div>
        <button type="submit" form="floatingWidgetsForm" class="btn" style="background-color: var(--admin-primary); padding: 10px 24px; font-size: 0.95rem;">
            <i class="fa-solid fa-floppy-disk" style="margin-right: 6px;"></i> Save All Changes
        </button>
    </div>

    @if(session('success'))
        <div style="background: #d1fae5; color: #065f46; padding: 15px; border-radius: 8px; margin-bottom: 25px; border-left: 4px solid #10b981; font-weight: 500;">
            <i class="fa-solid fa-circle-check" style="margin-right: 8px;"></i> {{ session('success') }}
        </div>
    @endif

    <form id="floatingWidgetsForm" action="{{ route('admin.floating_widgets.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- 1. QR Scanner Floating Widget (Top Right Edge Tab - Dynamic QR Cards CRUD) -->
        <div style="background: #f8fafc; border: 1px solid var(--admin-border); border-left: 4px solid #00A896; border-radius: 12px; padding: 22px; margin-bottom: 24px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 10px;">
                <h4 style="margin: 0; color: #0f172a; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-qrcode" style="color: #00A896;"></i> 1. QR Scanner Floating Widget (Top Right Edge Tab)
                </h4>
                <button type="button" onclick="addQrCardRow()" style="background: #e6f7f5; color: #00796b; border: 1px solid #99f6e4; padding: 8px 14px; border-radius: 8px; font-weight: 700; font-size: 0.85rem; cursor: pointer;">
                    <i class="fa-solid fa-plus"></i> Add QR Card / Image
                </button>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 18px;">
                <div>
                    <label style="display:block; font-size:0.85rem; font-weight:600; color:#475569; margin-bottom:6px;">Status</label>
                    <select name="floating_ipa_qr_show" style="width:100%; padding:10px 12px; border:1px solid #cbd5e1; border-radius:8px; background:#fff;">
                        <option value="1" {{ ($settings['floating_ipa_qr_show'] ?? '1') == '1' ? 'selected' : '' }}>Visible</option>
                        <option value="0" {{ ($settings['floating_ipa_qr_show'] ?? '1') == '0' ? 'selected' : '' }}>Hidden</option>
                    </select>
                </div>
                <div>
                    <label style="display:block; font-size:0.85rem; font-weight:600; color:#475569; margin-bottom:6px;">Vertical Edge Tab Label</label>
                    <input type="text" name="floating_ipa_qr_tab_label" value="{{ $settings['floating_ipa_qr_tab_label'] ?? 'Innovation Pitch and Hackathon' }}" style="width:100%; padding:10px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;" required>
                </div>
                <div>
                    <label style="display:block; font-size:0.85rem; font-weight:600; color:#475569; margin-bottom:6px;">Edge Tab Icon Class</label>
                    <input type="text" name="floating_ipa_qr_icon" value="{{ $settings['floating_ipa_qr_icon'] ?? 'fa-solid fa-qrcode' }}" style="width:100%; padding:10px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;">
                </div>
            </div>

            <input type="hidden" name="floating_qr_cards_submitted" value="1">
            <div id="qr-cards-container" style="display: flex; flex-direction: column; gap: 14px;">
                @foreach($qrCards as $qIdx => $qCard)
                    <div class="qr-card-crud-row" style="background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 12px; padding: 16px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                            <span style="background: #00A896; color: #fff; font-weight: 800; font-size: 0.78rem; padding: 4px 11px; border-radius: 999px;">
                                <i class="fa-solid fa-qrcode"></i> QR Card #{{ $qIdx + 1 }}
                            </span>
                            <button type="button" onclick="this.closest('.qr-card-crud-row').remove()" style="background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; padding: 6px 12px; border-radius: 6px; font-weight: 700; font-size: 0.8rem; cursor: pointer;">
                                <i class="fa-solid fa-trash-can"></i> Delete Card
                            </button>
                        </div>

                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px; align-items: start;">
                            <div>
                                <label style="display:block; font-size:0.78rem; font-weight:700; color:#475569; margin-bottom:5px;">Card Title (Below QR)</label>
                                <input type="text" name="qr_card_titles[{{ $qIdx }}]" value="{{ $qCard['title'] ?? '' }}" style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;" required>
                            </div>
                            <div>
                                <label style="display:block; font-size:0.78rem; font-weight:700; color:#475569; margin-bottom:5px;">CTA Button Label</label>
                                <input type="text" name="qr_card_btn_labels[{{ $qIdx }}]" value="{{ $qCard['btn_label'] ?? 'Apply Online' }}" style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;">
                            </div>
                            <div>
                                <label style="display:block; font-size:0.78rem; font-weight:700; color:#475569; margin-bottom:5px;">CTA Target URL</label>
                                <input type="text" name="qr_card_btn_urls[{{ $qIdx }}]" value="{{ $qCard['btn_url'] ?? '/events/hackathon' }}" style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;">
                            </div>
                            <div>
                                <label style="display:block; font-size:0.78rem; font-weight:700; color:#475569; margin-bottom:5px;">QR Code Image</label>
                                <input type="hidden" name="qr_card_existing_images[{{ $qIdx }}]" class="qr-existing-img-val" value="{{ $qCard['image'] ?? '' }}">
                                <input type="file" name="qr_card_files[{{ $qIdx }}]" accept="image/*" onchange="previewQrCardImg(this)" style="width:100%; padding:7px; border:1px solid #cbd5e1; border-radius:8px; background:#fff; box-sizing:border-box; font-size:0.82rem;">
                                <div class="qr-img-preview-wrap" style="margin-top: 8px; display: {{ !empty($qCard['image']) ? 'flex' : 'none' }}; align-items: center; gap: 10px;">
                                    <img class="qr-img-preview" src="{{ !empty($qCard['image']) ? asset($qCard['image']) : '' }}" alt="QR" style="max-height: 68px; border-radius: 6px; border: 1px solid #cbd5e1; padding: 3px; background: #fff;">
                                    <button type="button" onclick="clearQrCardImage(this)" style="background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; padding: 5px 10px; border-radius: 6px; font-weight: 700; font-size: 0.75rem; cursor: pointer;">
                                        <i class="fa-solid fa-trash-can"></i> Delete Image
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- 2. Right-Edge Shortcut Tabs (Notification & Custom Tabs - Add / Edit / Delete CRUD) -->
        <div style="background: #f8fafc; border: 1px solid var(--admin-border); border-left: 4px solid #10b981; border-radius: 12px; padding: 22px; margin-bottom: 24px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 10px;">
                <h4 style="margin: 0; color: #0f172a; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-bell" style="color: #10b981;"></i> 2. Notification &amp; Middle Edge Tabs (Add / Edit / Delete)
                </h4>
                <button type="button" onclick="addEdgeTabRow()" style="background: #e6f7f5; color: #00796b; border: 1px solid #99f6e4; padding: 8px 14px; border-radius: 8px; font-weight: 700; font-size: 0.85rem; cursor: pointer;">
                    <i class="fa-solid fa-plus"></i> Add Edge Button
                </button>
            </div>

            <div style="max-width: 260px; margin-bottom: 16px;">
                <label style="display:block; font-size:0.85rem; font-weight:600; color:#475569; margin-bottom:6px;">Section Status</label>
                <select name="floating_notif_show" style="width:100%; padding:10px 12px; border:1px solid #cbd5e1; border-radius:8px; background:#fff;">
                    <option value="1" {{ ($settings['floating_notif_show'] ?? '1') == '1' ? 'selected' : '' }}>Visible</option>
                    <option value="0" {{ ($settings['floating_notif_show'] ?? '1') == '0' ? 'selected' : '' }}>Hidden</option>
                </select>
            </div>

            <input type="hidden" name="floating_edge_tabs_submitted" value="1">
            <div id="edge-tabs-container" style="display: flex; flex-direction: column; gap: 10px;">
                @foreach($edgeTabs as $etIdx => $et)
                    <div class="edge-tab-row" style="display: grid; grid-template-columns: auto 1fr 1.2fr 1fr 42px; gap: 10px; align-items: center; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px;">
                        <span style="background: #10b981; color: #fff; font-weight: 800; font-size: 0.75rem; padding: 4px 10px; border-radius: 999px;">#{{ $etIdx + 1 }}</span>
                        <input type="text" name="edge_tab_labels[]" value="{{ $et['label'] ?? '' }}" placeholder="Button Label (e.g. Notification)" style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;" required>
                        <input type="text" name="edge_tab_urls[]" value="{{ $et['url'] ?? '/#conference-brochures' }}" placeholder="Target URL (e.g. /#conference-brochures)" style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;" required>
                        <input type="text" name="edge_tab_icons[]" value="{{ $et['icon'] ?? 'fa-solid fa-bell' }}" placeholder="fa-solid fa-bell" style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;">
                        <button type="button" onclick="this.closest('.edge-tab-row').remove()" style="background:#fee2e2; color:#dc2626; border:1px solid #fecaca; width:38px; height:38px; border-radius:8px; cursor:pointer;" title="Delete Button">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- 3. Publication Floating Widget -->
        <div style="background: #f8fafc; border: 1px solid var(--admin-border); border-left: 4px solid #028090; border-radius: 12px; padding: 22px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 10px;">
                <h4 style="margin: 0; color: #0f172a; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-book-open" style="color: #028090;"></i> 3. Publication Floating Widget (Bottom Right Edge Tab)
                </h4>
                <button type="button" onclick="addPubItemRow()" style="background: #e6f7f5; color: #00796b; border: 1px solid #99f6e4; padding: 8px 14px; border-radius: 8px; font-weight: 700; font-size: 0.85rem; cursor: pointer;">
                    <i class="fa-solid fa-plus"></i> Add Journal Link
                </button>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 20px;">
                <div>
                    <label style="display:block; font-size:0.85rem; font-weight:600; color:#475569; margin-bottom:6px;">Status</label>
                    <select name="floating_pub_show" style="width:100%; padding:10px 12px; border:1px solid #cbd5e1; border-radius:8px; background:#fff;">
                        <option value="1" {{ ($settings['floating_pub_show'] ?? '1') == '1' ? 'selected' : '' }}>Visible</option>
                        <option value="0" {{ ($settings['floating_pub_show'] ?? '1') == '0' ? 'selected' : '' }}>Hidden</option>
                    </select>
                </div>
                <div>
                    <label style="display:block; font-size:0.85rem; font-weight:600; color:#475569; margin-bottom:6px;">Badge &amp; Edge Tab Label</label>
                    <input type="text" name="floating_pub_badge" value="{{ $settings['floating_pub_badge'] ?? 'Publication' }}" style="width:100%; padding:10px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;" required>
                </div>
                <div>
                    <label style="display:block; font-size:0.85rem; font-weight:600; color:#475569; margin-bottom:6px;">Card Heading</label>
                    <input type="text" name="floating_pub_title" value="{{ $settings['floating_pub_title'] ?? 'Indexed & Partnered Publications' }}" style="width:100%; padding:10px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;" required>
                </div>
                <div>
                    <label style="display:block; font-size:0.85rem; font-weight:600; color:#475569; margin-bottom:6px;">Bottom CTA Label</label>
                    <input type="text" name="floating_pub_cta_label" value="{{ $settings['floating_pub_cta_label'] ?? 'View Publications' }}" style="width:100%; padding:10px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;" required>
                </div>
                <div>
                    <label style="display:block; font-size:0.85rem; font-weight:600; color:#475569; margin-bottom:6px;">Bottom CTA URL</label>
                    <input type="text" name="floating_pub_cta_url" value="{{ $settings['floating_pub_cta_url'] ?? '/publications' }}" style="width:100%; padding:10px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;" required>
                </div>
            </div>

            <div id="pub-items-container" style="display: flex; flex-direction: column; gap: 10px;">
                @foreach($pubItems as $item)
                    <div class="pub-item-row" style="display: grid; grid-template-columns: 1fr 1.2fr 42px; gap: 12px; align-items: center; background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px;">
                        <input type="text" name="pub_names[]" value="{{ $item['name'] ?? '' }}" placeholder="Journal Name" style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;" required>
                        <input type="text" name="pub_urls[]" value="{{ $item['url'] ?? '' }}" placeholder="https://..." style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;" required>
                        <button type="button" onclick="this.closest('.pub-item-row').remove()" style="background:#fee2e2; color:#dc2626; border:1px solid #fecaca; width:38px; height:38px; border-radius:8px; cursor:pointer;" title="Remove">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </div>
                @endforeach
            </div>
        </div>

        <div style="margin-top: 25px; text-align: right;">
            <button type="submit" class="btn" style="padding: 12px 30px; font-size: 1rem;">
                <i class="fa-solid fa-floppy-disk" style="margin-right: 8px;"></i> Save Floating Widgets
            </button>
        </div>
    </form>
</div>

<script>
    let qrCardNextIdx = {{ max(count($qrCards), 1) }};

    function addQrCardRow() {
        const container = document.getElementById('qr-cards-container');
        const idx = qrCardNextIdx++;
        const card = document.createElement('div');
        card.className = 'qr-card-crud-row';
        card.style.cssText = 'background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 12px; padding: 16px;';
        card.innerHTML = `
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                <span style="background: #00A896; color: #fff; font-weight: 800; font-size: 0.78rem; padding: 4px 11px; border-radius: 999px;">
                    <i class="fa-solid fa-qrcode"></i> QR Card #${idx + 1} (New)
                </span>
                <button type="button" onclick="this.closest('.qr-card-crud-row').remove()" style="background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; padding: 6px 12px; border-radius: 6px; font-weight: 700; font-size: 0.8rem; cursor: pointer;">
                    <i class="fa-solid fa-trash-can"></i> Delete Card
                </button>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px; align-items: start;">
                <div>
                    <label style="display:block; font-size:0.78rem; font-weight:700; color:#475569; margin-bottom:5px;">Card Title (Below QR)</label>
                    <input type="text" name="qr_card_titles[${idx}]" value="" placeholder="Scan Here..." style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;" required>
                </div>
                <div>
                    <label style="display:block; font-size:0.78rem; font-weight:700; color:#475569; margin-bottom:5px;">CTA Button Label</label>
                    <input type="text" name="qr_card_btn_labels[${idx}]" value="Apply Online" style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;">
                </div>
                <div>
                    <label style="display:block; font-size:0.78rem; font-weight:700; color:#475569; margin-bottom:5px;">CTA Target URL</label>
                    <input type="text" name="qr_card_btn_urls[${idx}]" value="/events/hackathon" style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;">
                </div>
                <div>
                    <label style="display:block; font-size:0.78rem; font-weight:700; color:#475569; margin-bottom:5px;">QR Code Image</label>
                    <input type="hidden" name="qr_card_existing_images[${idx}]" class="qr-existing-img-val" value="">
                    <input type="file" name="qr_card_files[${idx}]" accept="image/*" onchange="previewQrCardImg(this)" style="width:100%; padding:7px; border:1px solid #cbd5e1; border-radius:8px; background:#fff; box-sizing:border-box; font-size:0.82rem;">
                    <div class="qr-img-preview-wrap" style="margin-top: 8px; display: none; align-items: center; gap: 10px;">
                        <img class="qr-img-preview" src="" alt="QR" style="max-height: 68px; border-radius: 6px; border: 1px solid #cbd5e1; padding: 3px; background: #fff;">
                        <button type="button" onclick="clearQrCardImage(this)" style="background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; padding: 5px 10px; border-radius: 6px; font-weight: 700; font-size: 0.75rem; cursor: pointer;">
                            <i class="fa-solid fa-trash-can"></i> Delete Image
                        </button>
                    </div>
                </div>
            </div>
        `;
        container.appendChild(card);
        card.querySelector('input[type="text"]').focus();
    }

    function clearQrCardImage(btn) {
        const row = btn.closest('.qr-card-crud-row');
        if (!row) return;
        const hiddenVal = row.querySelector('.qr-existing-img-val');
        const fileIn = row.querySelector('input[type="file"]');
        const wrap = row.querySelector('.qr-img-preview-wrap');
        const img = row.querySelector('.qr-img-preview');
        if (hiddenVal) hiddenVal.value = '';
        if (fileIn) fileIn.value = '';
        if (img) img.src = '';
        if (wrap) wrap.style.display = 'none';
    }

    function previewQrCardImg(input) {
        const row = input.closest('.qr-card-crud-row');
        const wrap = row.querySelector('.qr-img-preview-wrap');
        const img = row.querySelector('.qr-img-preview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                img.src = e.target.result;
                wrap.style.display = 'flex';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function addEdgeTabRow() {
        const c = document.getElementById('edge-tabs-container');
        const num = c.querySelectorAll('.edge-tab-row').length + 1;
        const div = document.createElement('div');
        div.className = 'edge-tab-row';
        div.style.cssText = 'display: grid; grid-template-columns: auto 1fr 1.2fr 1fr 42px; gap: 10px; align-items: center; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px;';
        div.innerHTML = `
            <span style="background: #10b981; color: #fff; font-weight: 800; font-size: 0.75rem; padding: 4px 10px; border-radius: 999px;">#${num}</span>
            <input type="text" name="edge_tab_labels[]" value="" placeholder="Button Label (e.g. Notification)" style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;" required>
            <input type="text" name="edge_tab_urls[]" value="/#conference-brochures" placeholder="Target URL" style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;" required>
            <input type="text" name="edge_tab_icons[]" value="fa-solid fa-bell" placeholder="fa-solid fa-bell" style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;">
            <button type="button" onclick="this.closest('.edge-tab-row').remove()" style="background:#fee2e2; color:#dc2626; border:1px solid #fecaca; width:38px; height:38px; border-radius:8px; cursor:pointer;" title="Delete Button">
                <i class="fa-solid fa-trash-can"></i>
            </button>
        `;
        c.appendChild(div);
        div.querySelector('input[type="text"]').focus();
    }

    function addPubItemRow() {
        const c = document.getElementById('pub-items-container');
        const div = document.createElement('div');
        div.className = 'pub-item-row';
        div.style.cssText = 'display: grid; grid-template-columns: 1fr 1.2fr 42px; gap: 12px; align-items: center; background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px;';
        div.innerHTML = `
            <input type="text" name="pub_names[]" value="" placeholder="Journal Name" style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;" required>
            <input type="text" name="pub_urls[]" value="" placeholder="https://..." style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;" required>
            <button type="button" onclick="this.closest('.pub-item-row').remove()" style="background:#fee2e2; color:#dc2626; border:1px solid #fecaca; width:38px; height:38px; border-radius:8px; cursor:pointer;" title="Remove">
                <i class="fa-solid fa-trash-can"></i>
            </button>
        `;
        c.appendChild(div);
    }
</script>
@endsection
