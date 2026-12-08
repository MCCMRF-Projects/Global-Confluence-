@extends('layouts.admin_cms')

@section('header_title', 'Footer, Venue Address & Copyright CMS')

@section('content')
@php
    $flat = $allSettings ?? \App\Models\SiteSetting::pluck('value', 'key')->toArray();
    $footerLogo = $flat['footer_logo'] ?? 'images/MMC-LOGO-2.jpg';
    $footerBio = $flat['footer_bio'] ?? 'We bring together brilliant minds from around the world to create transformative platforms for knowledge exchange, collaboration, and innovation in One Health and biomedical frontiers.';
    $footerUsefulTitle = $flat['footer_useful_title'] ?? 'Useful <span style="color: #00A896;">Links</span>';
    $footerUsefulLinks = $flat['footer_useful_links'] ?? "Home | /\nAbout Conference | /about-conference\nCommittee | /committee\nScientific Tracks | /scientific-themes\nPublications | /publications\nDistinguished Prizes | /awards\nRegistration | /registration";
    $footerQuickTitle = $flat['footer_quick_title'] ?? 'Quick <span style="color: #00A896;">Links</span>';
    $footerQuickLinks = $flat['footer_quick_links'] ?? "Pre-Conference | /pre-conference\nOral Presentation | /events/oral-presentation\nPoster Presentation | /events/poster-presentation\nSponsors | /stall-booking\nStall Booking | /stall-booking-details\nContact Us | /contact";
    $footerVenueTitle = $flat['footer_venue_title'] ?? 'Conference <span style="color: #00A896;">Venue</span>';
    $footerVenueOrg = $flat['footer_venue_org'] ?? 'Madras Christian College (Autonomous)';
    $footerVenueAddress = $flat['footer_venue_address'] ?? 'Tambaram, Chennai - 600 059, Tamil Nadu, India.';
    $contactEmail = $flat['contact_email'] ?? 'gohc2026@mcc.edu.in';
    $footerWebsite = $flat['footer_website'] ?? 'www.mcc.edu.in';
    $footerWebsiteUrl = $flat['footer_website_url'] ?? 'https://mcc.edu.in';
    $footerCopyright = $flat['footer_copyright'] ?? '©2026 GLOBAL ONE HEALTH CONFLUENCE Design and Developed by MCC-MRF Innovation Park';
    $whatsappShow = $flat['contact_whatsapp_show'] ?? '1';
    $whatsappLink = $flat['contact_whatsapp_link'] ?? 'https://wa.me/918148018894';
    $whatsappTitle = $flat['contact_whatsapp_title'] ?? 'Chat with us on WhatsApp (+91 81480 18894)';
@endphp

<div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 24px;">
    <div>
        <h2 style="color: var(--admin-sidebar); font-size: 1.65rem; font-weight: 800; margin: 0 0 4px 0;">
            <i class="fa-solid fa-shoe-prints" style="color: #00A896; margin-right: 8px;"></i> Footer, Venue Contact &amp; WhatsApp CMS
        </h2>
        <p style="color: #64748b; font-size: 0.94rem; margin: 0;">Customize every column of the website footer, copyright bar, and floating WhatsApp button.</p>
    </div>
    <a href="{{ url('/') }}" target="_blank" style="background: #ffffff; color: #0f172a; border: 1.5px solid #cbd5e1; padding: 10px 18px; border-radius: 10px; font-weight: 700; font-size: 0.9rem; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
        <i class="fa-solid fa-arrow-up-right-from-square"></i> View Live Footer
    </a>
</div>

@if(session('success'))
    <div style="background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; padding: 15px 20px; margin-bottom: 24px; border-radius: 10px; font-weight: 600;">
        <i class="fa-solid fa-circle-check" style="margin-right: 6px;"></i> {{ session('success') }}
    </div>
@endif

<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
    @csrf
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 420px), 1fr)); gap: 24px;">
        <!-- Column 1: Brand, Logo & Copyright -->
        <div class="card" style="margin-bottom: 0;">
            <h3 style="color: var(--admin-sidebar); font-size: 1.15rem; margin-bottom: 18px; padding-bottom: 10px; border-bottom: 1px solid var(--admin-border);">
                <i class="fa-solid fa-image" style="color: #00A896; margin-right: 6px;"></i> 1. Brand Logo, Bio &amp; Copyright
            </h3>

            <div style="margin-bottom: 18px;">
                <label style="display: block; font-weight: 700; color: var(--admin-text); margin-bottom: 8px; font-size: 0.88rem;">Footer Logo</label>
                <div id="preview_footer_logo_container" style="margin-bottom: 10px; {{ $footerLogo ? '' : 'display:none;' }}">
                    <img id="preview_footer_logo" src="{{ $footerLogo ? asset($footerLogo) : '' }}" style="max-height: 85px; border-radius: 8px; border: 1px solid #cbd5e1; padding: 6px; background: #fff;">
                </div>
                <input type="file" name="footer_logo" accept="image/*" style="width: 100%; padding: 10px 12px; border: 1px solid var(--admin-border); border-radius: 8px;" onchange="previewFooterImg(this, 'preview_footer_logo_container', 'preview_footer_logo')">
            </div>

            <div style="margin-bottom: 18px;">
                <label style="display: block; font-weight: 700; color: var(--admin-text); margin-bottom: 8px; font-size: 0.88rem;">Footer About Bio</label>
                <textarea name="footer_bio" rows="4" style="width: 100%; padding: 11px 14px; border: 1px solid var(--admin-border); border-radius: 8px; font-family: inherit; box-sizing: border-box;">{{ $footerBio }}</textarea>
            </div>

            <div>
                <label style="display: block; font-weight: 700; color: var(--admin-text); margin-bottom: 8px; font-size: 0.88rem;">Bottom Copyright Bar Text</label>
                <input type="text" name="footer_copyright" value="{{ $footerCopyright }}" style="width: 100%; padding: 11px 14px; border: 1px solid var(--admin-border); border-radius: 8px; box-sizing: border-box;">
            </div>
        </div>

        <!-- Column 4: Conference Venue & WhatsApp Float -->
        <div class="card" style="margin-bottom: 0;">
            <h3 style="color: var(--admin-sidebar); font-size: 1.15rem; margin-bottom: 18px; padding-bottom: 10px; border-bottom: 1px solid var(--admin-border);">
                <i class="fa-solid fa-location-dot" style="color: #00A896; margin-right: 6px;"></i> 2. Conference Venue &amp; Floating WhatsApp
            </h3>

            <div style="margin-bottom: 14px;">
                <label style="display: block; font-weight: 700; color: var(--admin-text); margin-bottom: 6px; font-size: 0.88rem;">Venue Column Title (HTML Allowed)</label>
                <input type="text" name="footer_venue_title" value="{{ $footerVenueTitle }}" style="width: 100%; padding: 10px 12px; border: 1px solid var(--admin-border); border-radius: 8px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 14px;">
                <label style="display: block; font-weight: 700; color: var(--admin-text); margin-bottom: 6px; font-size: 0.88rem;">Institution / Venue Title</label>
                <input type="text" name="footer_venue_org" value="{{ $footerVenueOrg }}" style="width: 100%; padding: 10px 12px; border: 1px solid var(--admin-border); border-radius: 8px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 14px;">
                <label style="display: block; font-weight: 700; color: var(--admin-text); margin-bottom: 6px; font-size: 0.88rem;">Venue Address</label>
                <input type="text" name="footer_venue_address" value="{{ $footerVenueAddress }}" style="width: 100%; padding: 10px 12px; border: 1px solid var(--admin-border); border-radius: 8px; box-sizing: border-box;">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 14px;">
                <div>
                    <label style="display: block; font-weight: 700; color: var(--admin-text); margin-bottom: 6px; font-size: 0.88rem;">Footer Contact Email</label>
                    <input type="email" name="contact_email" value="{{ $contactEmail }}" style="width: 100%; padding: 10px 12px; border: 1px solid var(--admin-border); border-radius: 8px; box-sizing: border-box;">
                </div>
                <div>
                    <label style="display: block; font-weight: 700; color: var(--admin-text); margin-bottom: 6px; font-size: 0.88rem;">Website Label</label>
                    <input type="text" name="footer_website" value="{{ $footerWebsite }}" style="width: 100%; padding: 10px 12px; border: 1px solid var(--admin-border); border-radius: 8px; box-sizing: border-box;">
                </div>
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-weight: 700; color: var(--admin-text); margin-bottom: 6px; font-size: 0.88rem;">Website URL</label>
                <input type="text" name="footer_website_url" value="{{ $footerWebsiteUrl }}" style="width: 100%; padding: 10px 12px; border: 1px solid var(--admin-border); border-radius: 8px; box-sizing: border-box;">
            </div>

            <div style="padding-top: 14px; border-top: 1px dashed #cbd5e1; display: grid; grid-template-columns: 120px 1fr 1fr; gap: 10px;">
                <div>
                    <label style="display: block; font-weight: 700; color: var(--admin-text); margin-bottom: 6px; font-size: 0.82rem;">WhatsApp Float</label>
                    <select name="contact_whatsapp_show" style="width: 100%; padding: 9px 10px; border: 1px solid var(--admin-border); border-radius: 8px;">
                        <option value="1" {{ $whatsappShow == '1' ? 'selected' : '' }}>Visible</option>
                        <option value="0" {{ $whatsappShow == '0' ? 'selected' : '' }}>Hidden</option>
                    </select>
                </div>
                <div>
                    <label style="display: block; font-weight: 700; color: var(--admin-text); margin-bottom: 6px; font-size: 0.82rem;">WhatsApp Link</label>
                    <input type="text" name="contact_whatsapp_link" value="{{ $whatsappLink }}" style="width: 100%; padding: 9px 10px; border: 1px solid var(--admin-border); border-radius: 8px; box-sizing: border-box;">
                </div>
                <div>
                    <label style="display: block; font-weight: 700; color: var(--admin-text); margin-bottom: 6px; font-size: 0.82rem;">Tooltip Title</label>
                    <input type="text" name="contact_whatsapp_title" value="{{ $whatsappTitle }}" style="width: 100%; padding: 9px 10px; border: 1px solid var(--admin-border); border-radius: 8px; box-sizing: border-box;">
                </div>
            </div>
        </div>

        <!-- Column 2: Useful Links -->
        <div class="card" style="margin-bottom: 0;">
            <h3 style="color: var(--admin-sidebar); font-size: 1.15rem; margin-bottom: 16px; padding-bottom: 10px; border-bottom: 1px solid var(--admin-border);">
                <i class="fa-solid fa-link" style="color: #00A896; margin-right: 6px;"></i> 3. Useful Links Column
            </h3>
            <div style="margin-bottom: 14px;">
                <label style="display: block; font-weight: 700; color: var(--admin-text); margin-bottom: 6px; font-size: 0.88rem;">Column Title (HTML Allowed)</label>
                <input type="text" name="footer_useful_title" value="{{ $footerUsefulTitle }}" style="width: 100%; padding: 10px 12px; border: 1px solid var(--admin-border); border-radius: 8px; box-sizing: border-box;">
            </div>
            <div>
                <label style="display: block; font-weight: 700; color: var(--admin-text); margin-bottom: 6px; font-size: 0.88rem;">Links (Format: Label | /url, one per line)</label>
                <textarea name="footer_useful_links" rows="7" style="width: 100%; padding: 11px 14px; border: 1px solid var(--admin-border); border-radius: 8px; font-family: monospace; font-size: 0.9rem; box-sizing: border-box;">{{ $footerUsefulLinks }}</textarea>
            </div>
        </div>

        <!-- Column 3: Quick Links -->
        <div class="card" style="margin-bottom: 0;">
            <h3 style="color: var(--admin-sidebar); font-size: 1.15rem; margin-bottom: 16px; padding-bottom: 10px; border-bottom: 1px solid var(--admin-border);">
                <i class="fa-solid fa-bolt" style="color: #00A896; margin-right: 6px;"></i> 4. Quick Links Column
            </h3>
            <div style="margin-bottom: 14px;">
                <label style="display: block; font-weight: 700; color: var(--admin-text); margin-bottom: 6px; font-size: 0.88rem;">Column Title (HTML Allowed)</label>
                <input type="text" name="footer_quick_title" value="{{ $footerQuickTitle }}" style="width: 100%; padding: 10px 12px; border: 1px solid var(--admin-border); border-radius: 8px; box-sizing: border-box;">
            </div>
            <div>
                <label style="display: block; font-weight: 700; color: var(--admin-text); margin-bottom: 6px; font-size: 0.88rem;">Links (Format: Label | /url, one per line)</label>
                <textarea name="footer_quick_links" rows="7" style="width: 100%; padding: 11px 14px; border: 1px solid var(--admin-border); border-radius: 8px; font-family: monospace; font-size: 0.9rem; box-sizing: border-box;">{{ $footerQuickLinks }}</textarea>
            </div>
        </div>
    </div>

    <div style="position: sticky; bottom: 20px; margin-top: 24px; background: rgba(255,255,255,0.96); padding: 16px 24px; border-radius: 12px; border: 1.5px solid #cbd5e1; box-shadow: 0 8px 25px rgba(0,0,0,0.08); text-align: right; z-index: 40;">
        <button type="submit" class="btn" style="padding: 12px 30px; font-size: 1rem;">
            <i class="fa-solid fa-floppy-disk" style="margin-right: 6px;"></i> Save Footer &amp; WhatsApp Settings
        </button>
    </div>
</form>

<script>
function previewFooterImg(input, containerId, imgId) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById(imgId).src = e.target.result;
            document.getElementById(containerId).style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
