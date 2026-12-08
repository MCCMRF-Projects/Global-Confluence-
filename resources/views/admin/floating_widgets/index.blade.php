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
@endphp

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid var(--admin-border); padding-bottom: 15px; flex-wrap: wrap; gap: 12px;">
        <div>
            <h3 style="color: var(--admin-sidebar); margin-bottom: 5px;">Floating Side Widgets Management</h3>
            <p style="font-size: 0.9rem; color: #64748b; margin: 0;">Customize both right-edge floating widgets (Innovation Pitch &amp; Hackathon QR Scanner and Publication List).</p>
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

        <!-- 1. QR Scanner Widget (Innovation Pitch & Hackathon) -->
        <div style="background: #f8fafc; border: 1px solid var(--admin-border); border-left: 4px solid #00A896; border-radius: 12px; padding: 22px; margin-bottom: 24px;">
            <h4 style="margin: 0 0 16px 0; color: #0f172a; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-qrcode" style="color: #00A896;"></i> 1. QR Scanner Floating Widget (Top Right Edge Tab)
            </h4>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px;">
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
                    <label style="display:block; font-size:0.85rem; font-weight:600; color:#475569; margin-bottom:6px;">Card Title (Below QR)</label>
                    <input type="text" name="floating_ipa_qr_title" value="{{ $settings['floating_ipa_qr_title'] ?? 'Scan Here for Innovation Pitch & Hackathon' }}" style="width:100%; padding:10px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;" required>
                </div>
                <div>
                    <label style="display:block; font-size:0.85rem; font-weight:600; color:#475569; margin-bottom:6px;">CTA Button Label</label>
                    <input type="text" name="floating_ipa_qr_btn_label" value="{{ $settings['floating_ipa_qr_btn_label'] ?? 'Apply Online' }}" style="width:100%; padding:10px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;" required>
                </div>
                <div>
                    <label style="display:block; font-size:0.85rem; font-weight:600; color:#475569; margin-bottom:6px;">CTA Button Target URL</label>
                    <input type="text" name="floating_ipa_qr_btn_url" value="{{ $settings['floating_ipa_qr_btn_url'] ?? '/events/hackathon' }}" style="width:100%; padding:10px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;" required>
                </div>
                <div>
                    <label style="display:block; font-size:0.85rem; font-weight:600; color:#475569; margin-bottom:6px;">QR Code Image</label>
                    <input type="file" name="floating_ipa_qr_image" accept="image/*" style="width:100%; padding:8px; border:1px solid #cbd5e1; border-radius:8px; background:#fff; box-sizing:border-box;">
                    <div style="margin-top:8px;">
                        <img src="{{ asset($settings['floating_ipa_qr_image'] ?? 'images/ipa-hack-qr.png') }}" alt="QR Preview" style="max-height:75px; border-radius:6px; border:1px solid #cbd5e1; padding:3px; background:#fff;">
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Publication Floating Widget -->
        <div style="background: #f8fafc; border: 1px solid var(--admin-border); border-left: 4px solid #028090; border-radius: 12px; padding: 22px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 10px;">
                <h4 style="margin: 0; color: #0f172a; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-book-open" style="color: #028090;"></i> 2. Publication Floating Widget (Bottom Right Edge Tab)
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
