@extends('layouts.admin_cms')

@section('header_title', 'Header Logos & Navigation Menu CMS')

@section('content')
<style>
    .nav-cms-wrap {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }
    .cms-section-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px 28px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
    }
    .cms-sec-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding-bottom: 14px;
        margin-bottom: 18px;
        border-bottom: 1.5px solid #f1f5f9;
    }
    .cms-sec-head h3 {
        margin: 0;
        font-size: 1.2rem;
        font-weight: 800;
        color: #0a192f;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .logo-crud-row {
        display: grid;
        grid-template-columns: 88px 1.2fr 1fr 1.2fr auto;
        gap: 12px;
        align-items: center;
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 14px;
    }
    .nav-menu-card {
        background: #f8fafc;
        border: 1.5px solid #cbd5e1;
        border-radius: 14px;
        padding: 18px 20px;
        margin-bottom: 16px;
    }
    .nav-parent-grid {
        display: grid;
        grid-template-columns: 1.3fr 1.3fr 125px;
        gap: 12px;
        align-items: end;
    }
    .nav-sub-list {
        margin-top: 14px;
        padding-left: 18px;
        border-left: 3px solid #00A896;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .nav-sub-row {
        display: grid;
        grid-template-columns: 1.2fr 1.2fr 125px 105px auto;
        gap: 10px;
        align-items: end;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 12px;
    }
    .f-label {
        display: block;
        font-size: 0.78rem;
        font-weight: 700;
        color: #475569;
        margin-bottom: 4px;
    }
    .f-input {
        width: 100%;
        padding: 9px 12px;
        border: 1.5px solid #cbd5e1;
        border-radius: 8px;
        background: #ffffff;
        font-size: 0.9rem;
        color: #0f172a;
        box-sizing: border-box;
    }
    .f-input:focus {
        border-color: #00A896;
        outline: none;
    }
    .btn-mini {
        padding: 8px 11px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #1e293b;
        font-size: 0.82rem;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .btn-mini:hover {
        background: #f1f5f9;
    }
    .btn-mini-danger {
        background: #fee2e2;
        color: #dc2626;
        border-color: #fecaca;
    }
    .btn-mini-danger:hover {
        background: #fecaca;
    }
    .btn-mini-teal {
        background: #e6f7f5;
        color: #007f71;
        border-color: #99f6e4;
    }
    .btn-mini-teal:hover {
        background: #ccfbf1;
    }
    @media (max-width: 950px) {
        .logo-crud-row, .nav-parent-grid, .nav-sub-row {
            grid-template-columns: 1fr;
        }
    }
</style>

@php
    $mainLogoHeight = (int)($settings['nav_main_logo_height'] ?? 82);
    $spLogoHeight = (int)($settings['nav_sponsor_logo_height'] ?? 80);
@endphp

<div class="nav-cms-wrap">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
        <div>
            <h2 style="font-size: 1.65rem; font-weight: 800; color: #0a192f; margin: 0 0 4px 0;">
                <i class="fa-solid fa-bars-staggered" style="color: #00A896; margin-right: 8px;"></i> Header Logos &amp; Navigation Menu (CRUD)
            </h2>
            <p style="color: #64748b; font-size: 0.94rem; margin: 0;">Add, edit, reorder, show/hide, or delete header logos, main menu links, and dropdown sub-menus.</p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="{{ url('/') }}" target="_blank" class="btn-mini" style="text-decoration: none; padding: 10px 16px;">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> View Live Header
            </a>
            <button type="submit" form="navSettingsForm" class="btn" style="background: linear-gradient(135deg, #00A896, #028090); color: #fff; padding: 10px 22px; font-size: 0.95rem; border: none; border-radius: 9px; font-weight: 700; cursor: pointer;">
                <i class="fa-solid fa-floppy-disk" style="margin-right: 6px;"></i> Save Header &amp; Menus
            </button>
        </div>
    </div>

    @if(session('success'))
        <div style="background: #d1fae5; color: #065f46; padding: 14px 18px; border-radius: 10px; border-left: 4px solid #10b981; font-weight: 600;">
            <i class="fa-solid fa-circle-check" style="margin-right: 8px;"></i> {{ session('success') }}
        </div>
    @endif

    <!-- LIVE HEADER PREVIEW -->
    <div style="background: #f8fafc; border: 2px solid #e2e8f0; border-radius: 16px; overflow: hidden;">
        <div style="background: #0f233a; color: #fff; padding: 6px 16px; font-size: 0.72rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; display: flex; justify-content: space-between; align-items: center;">
            <span><i class="fa-solid fa-eye" style="color: #2dd4bf;"></i> Live Header Bar Preview</span>
            <span style="color: #94a3b8;">Left Logos • Navigation Links • Right Logos</span>
        </div>
        <div id="liveHeaderPreview" style="background: #ffffff; padding: 12px 24px; display: flex; align-items: center; justify-content: space-between; gap: 20px; flex-wrap: wrap;">
            <div id="previewLeftLogos" style="display: flex; align-items: center; gap: 12px;">
                @foreach($leftLogos as $ll)
                    @if(!empty($ll['image']))
                        <img src="{{ asset($ll['image']) }}" alt="{{ $ll['label'] ?? 'Logo' }}" style="height: 54px; width: auto; object-fit: contain;">
                    @endif
                @endforeach
            </div>
            <div id="previewNavMenu" style="display: flex; align-items: center; gap: 18px; flex-wrap: wrap; font-weight: 700; color: #0f172a; font-size: 0.92rem;"></div>
            <div id="previewRightLogos" style="display: flex; align-items: center; gap: 12px;">
                @foreach($sponsorLogos as $sl)
                    @if(!empty($sl['image']))
                        <img src="{{ asset($sl['image']) }}" alt="{{ $sl['label'] ?? 'Partner' }}" style="height: 52px; width: auto; object-fit: contain;">
                    @endif
                @endforeach
            </div>
        </div>
    </div>

    <form id="navSettingsForm" action="{{ route('admin.navigation.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="nav_left_logos_submitted" value="1">
        <input type="hidden" name="nav_sponsor_logos_submitted" value="1">
        <input type="hidden" name="nav_menu_items_json" id="navMenuItemsJsonInput" value="">

        <!-- 1. HEADER LOGOS CRUD (LEFT + RIGHT) -->
        <div class="cms-section-card" style="margin-bottom: 24px;">
            <div class="cms-sec-head">
                <h3><i class="fa-solid fa-images" style="color: #00A896;"></i> 1. Header Logos Management (Left &amp; Right CRUD)</h3>
                <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
                    <label style="font-size: 0.82rem; font-weight: 700; color: #475569;">
                        Left Height (px):
                        <input type="number" name="nav_main_logo_height" min="35" max="130" value="{{ $mainLogoHeight }}" style="width: 70px; padding: 5px 8px; border: 1px solid #cbd5e1; border-radius: 6px; margin-left: 4px;">
                    </label>
                    <label style="font-size: 0.82rem; font-weight: 700; color: #475569;">
                        Right Height (px):
                        <input type="number" name="nav_sponsor_logo_height" min="35" max="130" value="{{ $spLogoHeight }}" style="width: 70px; padding: 5px 8px; border: 1px solid #cbd5e1; border-radius: 6px; margin-left: 4px;">
                    </label>
                </div>
            </div>

            <!-- Left Logos -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                <h4 style="margin: 0; font-size: 0.98rem; font-weight: 800; color: #1e293b;">Left Header Logo(s) (College / Main)</h4>
                <button type="button" class="btn-mini btn-mini-teal" onclick="addHeaderLogoRow('left')">
                    <i class="fa-solid fa-plus"></i> Add Left Logo
                </button>
            </div>
            <div id="left-logos-container" style="display: flex; flex-direction: column; gap: 10px; margin-bottom: 24px;">
                @foreach($leftLogos as $idx => $ll)
                    @php $lImgId = 'left_logo_prev_' . $idx; @endphp
                    <div class="logo-crud-row">
                        <div style="text-align: center;">
                            <img id="{{ $lImgId }}" src="{{ !empty($ll['image']) ? asset($ll['image']) : '' }}" alt="Logo" style="max-height: 54px; max-width: 76px; object-fit: contain; background: #fff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 3px; {{ empty($ll['image']) ? 'display:none;' : '' }}">
                            <input type="hidden" name="left_logo_existing[]" value="{{ $ll['image'] ?? '' }}">
                        </div>
                        <div>
                            <label class="f-label">Logo Name / Alt Text</label>
                            <input type="text" name="left_logo_labels[]" class="f-input" value="{{ $ll['label'] ?? 'MMC Logo' }}" required>
                        </div>
                        <div>
                            <label class="f-label">Click Target URL</label>
                            <input type="text" name="left_logo_urls[]" class="f-input" value="{{ $ll['url'] ?? '/' }}">
                        </div>
                        <div>
                            <label class="f-label">Upload New / Replace Logo</label>
                            <input type="file" name="left_logo_files[]" class="f-input" accept="image/*" onchange="previewHeaderLogo(this, '{{ $lImgId }}')">
                        </div>
                        <div style="padding-top: 18px;">
                            <button type="button" class="btn-mini btn-mini-danger" onclick="this.closest('.logo-crud-row').remove()" title="Delete Logo">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Right Logos -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; padding-top: 16px; border-top: 1px dashed #e2e8f0;">
                <h4 style="margin: 0; font-size: 0.98rem; font-weight: 800; color: #1e293b;">Right Header Logos (Sponsors / Agencies)</h4>
                <button type="button" class="btn-mini btn-mini-teal" onclick="addHeaderLogoRow('right')">
                    <i class="fa-solid fa-plus"></i> Add Right Logo
                </button>
            </div>
            <div id="right-logos-container" style="display: flex; flex-direction: column; gap: 10px;">
                @foreach($sponsorLogos as $idx => $sl)
                    @php $rImgId = 'right_logo_prev_' . $idx; @endphp
                    <div class="logo-crud-row">
                        <div style="text-align: center;">
                            <img id="{{ $rImgId }}" src="{{ !empty($sl['image']) ? asset($sl['image']) : '' }}" alt="Logo" style="max-height: 54px; max-width: 76px; object-fit: contain; background: #fff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 3px; {{ empty($sl['image']) ? 'display:none;' : '' }}">
                            <input type="hidden" name="sponsor_logo_existing[]" value="{{ $sl['image'] ?? '' }}">
                        </div>
                        <div>
                            <label class="f-label">Sponsor / Agency Name</label>
                            <input type="text" name="sponsor_logo_labels[]" class="f-input" value="{{ $sl['label'] ?? '' }}" required>
                        </div>
                        <div>
                            <label class="f-label">Link URL (Optional)</label>
                            <input type="text" name="sponsor_logo_urls[]" class="f-input" value="{{ $sl['url'] ?? '' }}" placeholder="https://... or leave blank">
                        </div>
                        <div>
                            <label class="f-label">Upload New / Replace Logo</label>
                            <input type="file" name="sponsor_logo_files[]" class="f-input" accept="image/*" onchange="previewHeaderLogo(this, '{{ $rImgId }}')">
                        </div>
                        <div style="padding-top: 18px;">
                            <button type="button" class="btn-mini btn-mini-danger" onclick="this.closest('.logo-crud-row').remove()" title="Delete Logo">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- 2. HEADER NAVIGATION MENUS CRUD -->
        <div class="cms-section-card">
            <div class="cms-sec-head">
                <h3><i class="fa-solid fa-list" style="color: #00A896;"></i> 2. Header Navigation Menu Items (Add, Edit, Reorder &amp; Delete)</h3>
                <button type="button" class="btn-mini btn-mini-teal" onclick="addParentMenuItem()" style="padding: 9px 16px; font-size: 0.88rem;">
                    <i class="fa-solid fa-plus"></i> Add Menu Item
                </button>
            </div>

            <div id="nav-menu-builder"></div>

            <button type="button" onclick="addParentMenuItem()" style="width: 100%; padding: 13px; border: 2px dashed #94a3b8; border-radius: 12px; background: #f8fafc; color: #0f172a; font-weight: 700; cursor: pointer; font-size: 0.94rem;">
                <i class="fa-solid fa-plus"></i> Add Another Header Menu Item
            </button>
        </div>

        <div style="position: sticky; bottom: 18px; margin-top: 22px; background: rgba(255,255,255,0.96); border: 1.5px solid #cbd5e1; border-radius: 14px; padding: 16px 24px; box-shadow: 0 10px 28px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; z-index: 60;">
            <span style="color: #64748b; font-size: 0.92rem; font-weight: 600;">
                <i class="fa-solid fa-circle-info" style="color: #00A896;"></i> Save to apply changes across all header menus and logos.
            </span>
            <button type="submit" style="background: linear-gradient(135deg, #00A896, #028090); color: #ffffff; border: none; padding: 12px 30px; border-radius: 10px; font-weight: 800; font-size: 1rem; cursor: pointer;">
                <i class="fa-solid fa-floppy-disk" style="margin-right: 6px;"></i> Save Header &amp; Navigation
            </button>
        </div>
    </form>
</div>

<script>
    let navMenuData = @json(array_values($menuItems));

    function escHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function previewHeaderLogo(input, imgId) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById(imgId);
                if (img) {
                    img.src = e.target.result;
                    img.style.display = 'inline-block';
                }
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function addHeaderLogoRow(side) {
        const isLeft = side === 'left';
        const container = document.getElementById(isLeft ? 'left-logos-container' : 'right-logos-container');
        const imgId = side + '_logo_new_' + Date.now() + '_' + Math.floor(Math.random() * 1000);
        const prefix = isLeft ? 'left_logo' : 'sponsor_logo';
        const urlVal = isLeft ? '/' : '';
        const urlPlaceholder = isLeft ? '/' : 'https://... or leave blank';

        const html = `
        <div class="logo-crud-row">
            <div style="text-align: center;">
                <img id="${imgId}" src="" alt="Logo" style="display:none; max-height: 54px; max-width: 76px; object-fit: contain; background: #fff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 3px;">
                <input type="hidden" name="${prefix}_existing[]" value="">
            </div>
            <div>
                <label class="f-label">${isLeft ? 'Logo Name / Alt Text' : 'Sponsor / Agency Name'}</label>
                <input type="text" name="${prefix}_labels[]" class="f-input" placeholder="Enter name" required>
            </div>
            <div>
                <label class="f-label">${isLeft ? 'Click Target URL' : 'Link URL (Optional)'}</label>
                <input type="text" name="${prefix}_urls[]" class="f-input" value="${urlVal}" placeholder="${urlPlaceholder}">
            </div>
            <div>
                <label class="f-label">Upload Logo Image</label>
                <input type="file" name="${prefix}_files[]" class="f-input" accept="image/*" required onchange="previewHeaderLogo(this, '${imgId}')">
            </div>
            <div style="padding-top: 18px;">
                <button type="button" class="btn-mini btn-mini-danger" onclick="this.closest('.logo-crud-row').remove()" title="Delete Logo">
                    <i class="fa-solid fa-trash"></i>
                </button>
            </div>
        </div>`;
        container.insertAdjacentHTML('beforeend', html);
    }

    function syncMenuJsonAndPreview() {
        document.getElementById('navMenuItemsJsonInput').value = JSON.stringify(navMenuData);
        const preview = document.getElementById('previewNavMenu');
        if (!preview) return;
        preview.innerHTML = navMenuData
            .filter(item => String(item.show ?? '1') === '1' && String(item.label ?? '').trim() !== '')
            .map(item => {
                const visibleKids = (item.children || []).filter(c => String(c.show ?? '1') === '1');
                const arrow = visibleKids.length > 0 ? ' <i class="fa-solid fa-chevron-down" style="font-size:0.7rem;color:#64748b;"></i>' : '';
                return `<span style="padding: 4px 6px;">${escHtml(item.label)}${arrow}</span>`;
            }).join('');
    }

    function renderNavMenuBuilder() {
        const wrap = document.getElementById('nav-menu-builder');
        if (!wrap) return;

        wrap.innerHTML = navMenuData.map((item, pIdx) => {
            const children = Array.isArray(item.children) ? item.children : [];
            const subHtml = children.map((ch, cIdx) => `
                <div class="nav-sub-row">
                    <div>
                        <label class="f-label">Dropdown Item Label</label>
                        <input type="text" class="f-input" value="${escHtml(ch.label)}" oninput="updateSubField(${pIdx}, ${cIdx}, 'label', this.value)" required>
                    </div>
                    <div>
                        <label class="f-label">Target URL / Path</label>
                        <input type="text" class="f-input" value="${escHtml(ch.url)}" oninput="updateSubField(${pIdx}, ${cIdx}, 'url', this.value)" required>
                    </div>
                    <div>
                        <label class="f-label">Style</label>
                        <select class="f-input" onchange="updateSubField(${pIdx}, ${cIdx}, 'style', this.value)">
                            <option value="normal" ${(ch.style || 'normal') === 'normal' ? 'selected' : ''}>Normal</option>
                            <option value="bold" ${ch.style === 'bold' ? 'selected' : ''}>Bold Heading</option>
                            <option value="indent" ${ch.style === 'indent' ? 'selected' : ''}>Indented Sub-Item</option>
                        </select>
                    </div>
                    <div>
                        <label class="f-label">Status</label>
                        <select class="f-input" onchange="updateSubField(${pIdx}, ${cIdx}, 'show', this.value)">
                            <option value="1" ${String(ch.show ?? '1') === '1' ? 'selected' : ''}>Visible</option>
                            <option value="0" ${String(ch.show ?? '1') === '0' ? 'selected' : ''}>Hidden</option>
                        </select>
                    </div>
                    <div style="display:flex; gap:4px; padding-top:18px;">
                        <button type="button" class="btn-mini" onclick="moveSubItem(${pIdx}, ${cIdx}, -1)" title="Move Up"><i class="fa-solid fa-arrow-up"></i></button>
                        <button type="button" class="btn-mini" onclick="moveSubItem(${pIdx}, ${cIdx}, 1)" title="Move Down"><i class="fa-solid fa-arrow-down"></i></button>
                        <button type="button" class="btn-mini btn-mini-danger" onclick="deleteSubItem(${pIdx}, ${cIdx})" title="Delete"><i class="fa-solid fa-trash"></i></button>
                    </div>
                </div>
            `).join('');

            return `
            <div class="nav-menu-card">
                <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; margin-bottom:12px;">
                    <span style="font-weight:800; color:#0f172a; font-size:0.96rem;">
                        #${pIdx + 1} ${escHtml(item.label || 'Menu Item')}
                        ${children.length > 0 ? '<span style="background:#e0f2fe;color:#0369a1;padding:2px 8px;border-radius:10px;font-size:0.75rem;margin-left:6px;">Dropdown (' + children.length + ')</span>' : ''}
                    </span>
                    <div style="display:flex; gap:6px; flex-wrap:wrap;">
                        <button type="button" class="btn-mini" onclick="moveParentItem(${pIdx}, -1)" title="Move Left / Up"><i class="fa-solid fa-arrow-up"></i></button>
                        <button type="button" class="btn-mini" onclick="moveParentItem(${pIdx}, 1)" title="Move Right / Down"><i class="fa-solid fa-arrow-down"></i></button>
                        <button type="button" class="btn-mini btn-mini-teal" onclick="addSubMenuItem(${pIdx})"><i class="fa-solid fa-plus"></i> Add Sub-Item</button>
                        <button type="button" class="btn-mini btn-mini-danger" onclick="deleteParentItem(${pIdx})"><i class="fa-solid fa-trash"></i> Delete</button>
                    </div>
                </div>
                <div class="nav-parent-grid">
                    <div>
                        <label class="f-label">Menu Label</label>
                        <input type="text" class="f-input" value="${escHtml(item.label)}" oninput="updateParentField(${pIdx}, 'label', this.value)" required>
                    </div>
                    <div>
                        <label class="f-label">Target URL / Path</label>
                        <input type="text" class="f-input" value="${escHtml(item.url)}" oninput="updateParentField(${pIdx}, 'url', this.value)" required>
                    </div>
                    <div>
                        <label class="f-label">Status</label>
                        <select class="f-input" onchange="updateParentField(${pIdx}, 'show', this.value)">
                            <option value="1" ${String(item.show ?? '1') === '1' ? 'selected' : ''}>Visible</option>
                            <option value="0" ${String(item.show ?? '1') === '0' ? 'selected' : ''}>Hidden</option>
                        </select>
                    </div>
                </div>
                ${children.length > 0 ? `<div class="nav-sub-list">${subHtml}</div>` : ''}
            </div>`;
        }).join('');

        syncMenuJsonAndPreview();
    }

    function updateParentField(pIdx, field, val) {
        if (!navMenuData[pIdx]) return;
        navMenuData[pIdx][field] = val;
        syncMenuJsonAndPreview();
    }

    function addParentMenuItem() {
        navMenuData.push({ label: 'New Menu', url: '/', show: '1', children: [] });
        renderNavMenuBuilder();
    }

    function deleteParentItem(pIdx) {
        navMenuData.splice(pIdx, 1);
        renderNavMenuBuilder();
    }

    function moveParentItem(pIdx, delta) {
        const target = pIdx + delta;
        if (target < 0 || target >= navMenuData.length) return;
        const [moved] = navMenuData.splice(pIdx, 1);
        navMenuData.splice(target, 0, moved);
        renderNavMenuBuilder();
    }

    function addSubMenuItem(pIdx) {
        if (!navMenuData[pIdx]) return;
        if (!Array.isArray(navMenuData[pIdx].children)) navMenuData[pIdx].children = [];
        navMenuData[pIdx].children.push({ label: 'New Sub-Item', url: '/', show: '1', style: 'normal' });
        renderNavMenuBuilder();
    }

    function updateSubField(pIdx, cIdx, field, val) {
        if (!navMenuData[pIdx] || !navMenuData[pIdx].children || !navMenuData[pIdx].children[cIdx]) return;
        navMenuData[pIdx].children[cIdx][field] = val;
        syncMenuJsonAndPreview();
    }

    function deleteSubItem(pIdx, cIdx) {
        if (!navMenuData[pIdx] || !navMenuData[pIdx].children) return;
        navMenuData[pIdx].children.splice(cIdx, 1);
        renderNavMenuBuilder();
    }

    function moveSubItem(pIdx, cIdx, delta) {
        const kids = navMenuData[pIdx] && navMenuData[pIdx].children;
        if (!kids) return;
        const target = cIdx + delta;
        if (target < 0 || target >= kids.length) return;
        const [moved] = kids.splice(cIdx, 1);
        kids.splice(target, 0, moved);
        renderNavMenuBuilder();
    }

    document.addEventListener('DOMContentLoaded', function() {
        renderNavMenuBuilder();
        const form = document.getElementById('navSettingsForm');
        if (form) {
            form.addEventListener('submit', syncMenuJsonAndPreview);
        }
    });
</script>
@endsection
