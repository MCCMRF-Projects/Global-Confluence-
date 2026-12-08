@extends('layouts.admin_cms')

@section('header_title', 'Home Page Settings')

@section('content')
<div class="card">
    <h3 style="margin-bottom: 20px; color: var(--admin-sidebar);">Manage Home Page Sections</h3>
    <p style="margin-bottom: 20px;">Select a section below to edit its content.</p>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px;">
        <a href="{{ route('admin.hero') }}" class="btn" style="text-align: center; padding: 20px; font-size: 1.05rem; background: var(--admin-white); color: var(--admin-sidebar); border: 1px solid var(--admin-border);">
            <i class="fa-solid fa-image" style="font-size: 2rem; display: block; margin-bottom: 10px; color: var(--admin-primary);"></i> Hero &amp; Header Logos
        </a>
        <a href="{{ route('admin.partner_logos') }}" class="btn" style="text-align: center; padding: 20px; font-size: 1.05rem; background: var(--admin-white); color: var(--admin-sidebar); border: 1px solid var(--admin-border);">
            <i class="fa-solid fa-handshake" style="font-size: 2rem; display: block; margin-bottom: 10px; color: var(--admin-primary);"></i> Our Partners / Sponsors
        </a>
        <a href="{{ route('admin.about_organizer') }}" class="btn" style="text-align: center; padding: 20px; font-size: 1.05rem; background: var(--admin-white); color: var(--admin-sidebar); border: 1px solid var(--admin-border);">
            <i class="fa-solid fa-building-user" style="font-size: 2rem; display: block; margin-bottom: 10px; color: var(--admin-primary);"></i> Host Institution &amp; Dept
        </a>
        <a href="{{ route('admin.home_brochures') }}" class="btn" style="text-align: center; padding: 20px; font-size: 1.05rem; background: var(--admin-white); color: var(--admin-sidebar); border: 1px solid var(--admin-border);">
            <i class="fa-solid fa-bell" style="font-size: 2rem; display: block; margin-bottom: 10px; color: var(--admin-primary);"></i> Notification
        </a>
        <a href="{{ route('admin.deadlines') }}" class="btn" style="text-align: center; padding: 20px; font-size: 1.05rem; background: var(--admin-white); color: var(--admin-sidebar); border: 1px solid var(--admin-border);">
            <i class="fa-regular fa-clock" style="font-size: 2rem; display: block; margin-bottom: 10px; color: var(--admin-primary);"></i> Important Deadlines
        </a>
        <a href="{{ route('admin.highlights') }}" class="btn" style="text-align: center; padding: 20px; font-size: 1.05rem; background: var(--admin-white); color: var(--admin-sidebar); border: 1px solid var(--admin-border);">
            <i class="fa-solid fa-star" style="font-size: 2rem; display: block; margin-bottom: 10px; color: var(--admin-primary);"></i> Conference Highlights
        </a>
        <a href="{{ route('admin.objectives') }}" class="btn" style="text-align: center; padding: 20px; font-size: 1.05rem; background: var(--admin-white); color: var(--admin-sidebar); border: 1px solid var(--admin-border);">
            <i class="fa-solid fa-users" style="font-size: 2rem; display: block; margin-bottom: 10px; color: var(--admin-primary);"></i> Our Participants
        </a>
        <a href="{{ route('admin.schedule') }}" class="btn" style="text-align: center; padding: 20px; font-size: 1.05rem; background: var(--admin-white); color: var(--admin-sidebar); border: 1px solid var(--admin-border);">
            <i class="fa-solid fa-calendar-days" style="font-size: 2rem; display: block; margin-bottom: 10px; color: var(--admin-primary);"></i> Programme Schedule
        </a>
        <a href="{{ route('admin.home_venue') }}" class="btn" style="text-align: center; padding: 20px; font-size: 1.05rem; background: var(--admin-white); color: var(--admin-sidebar); border: 1px solid var(--admin-border);">
            <i class="fa-solid fa-map-location-dot" style="font-size: 2rem; display: block; margin-bottom: 10px; color: var(--admin-primary);"></i> Venue
        </a>
        <a href="{{ route('admin.floating_widgets') }}" class="btn" style="text-align: center; padding: 20px; font-size: 1.05rem; background: #f0fdf4; color: var(--admin-sidebar); border: 1.5px solid #00A896;">
            <i class="fa-solid fa-window-restore" style="font-size: 2rem; display: block; margin-bottom: 10px; color: var(--admin-primary);"></i> Floating Side Widgets
        </a>
    </div>
</div>
@endsection
