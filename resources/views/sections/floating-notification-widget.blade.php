@php
    $notifShow = ($settings['floating_notif_show'] ?? '1') == '1';
    $edgeTabs = isset($settings['floating_edge_tabs_json'])
        ? (json_decode($settings['floating_edge_tabs_json'], true) ?: [])
        : [[
            'label' => $settings['floating_notif_label'] ?? 'Notification',
            'url' => $settings['floating_notif_url'] ?? '/#conference-brochures',
            'icon' => $settings['floating_notif_icon'] ?? 'fa-solid fa-bell',
        ]];
@endphp

@if($notifShow && count($edgeTabs) > 0)
<div id="floatingNotifLauncher" class="floating-notif-stack">
    @foreach($edgeTabs as $et)
        @php $etUrl = $et['url'] ?? '/#conference-brochures'; @endphp
        <a href="{{ str_starts_with($etUrl, 'http') ? $etUrl : url($etUrl) }}"
           class="floating-notif-launcher"
           title="{{ $et['label'] ?? 'Notification' }}"
           aria-label="{{ $et['label'] ?? 'Notification' }}">
            <i class="{{ $et['icon'] ?? 'fa-solid fa-bell' }}"></i>
            <span>{{ $et['label'] ?? 'Notification' }}</span>
        </a>
    @endforeach
</div>

<style>
    .floating-notif-stack {
        position: fixed;
        right: 0;
        top: 54%;
        transform: translateY(-50%);
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 10px;
        z-index: 998;
    }

    .floating-notif-launcher {
        background: linear-gradient(180deg, #0a192f 0%, #028090 55%, #00A896 100%);
        color: #ffffff !important;
        border: 2px solid #ffffff;
        border-right: none;
        border-radius: 14px 0 0 14px;
        padding: 13px 10px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 9px;
        cursor: pointer;
        text-decoration: none;
        box-shadow: -4px 6px 20px rgba(10, 25, 47, 0.28);
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 0.82rem;
        letter-spacing: 0.35px;
        transition: padding-right 0.2s ease, box-shadow 0.2s ease;
    }

    .floating-notif-launcher:hover {
        padding-right: 14px;
        box-shadow: -6px 8px 24px rgba(0, 168, 150, 0.4);
        color: #ffffff !important;
    }

    .floating-notif-launcher i {
        font-size: 1rem;
    }

    .floating-notif-launcher span {
        writing-mode: vertical-rl;
        transform: rotate(180deg);
        white-space: nowrap;
    }

    @media (max-width: 640px) {
        .floating-notif-stack {
            top: 52%;
        }
        .floating-notif-launcher {
            padding: 10px 7px;
            font-size: 0.75rem;
        }
    }
</style>
@endif
