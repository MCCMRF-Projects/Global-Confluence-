@php
    $isStallBookingPage = request()->is('stall-booking*') ||
                          request()->is('page/stall-booking*') ||
                          request()->is('*stall-booking*') ||
                          (isset($slug) && in_array($slug, ['stall-booking-and-merchandise', 'stall-booking', 'stall-booking-merchandise']));

    $qrCards = isset($settings['floating_ipa_qr_cards_json'])
        ? (json_decode($settings['floating_ipa_qr_cards_json'], true) ?: [])
        : [[
            'title' => $settings['floating_ipa_qr_title'] ?? 'Scan Here for Innovation Pitch & Hackathon',
            'image' => $settings['floating_ipa_qr_image'] ?? 'images/ipa-hack-qr.png',
            'btn_label' => $settings['floating_ipa_qr_btn_label'] ?? 'Apply Online',
            'btn_url' => $settings['floating_ipa_qr_btn_url'] ?? '/events/hackathon',
        ]];
@endphp

@if(!$isStallBookingPage && ($settings['floating_ipa_qr_show'] ?? '1') == '1' && count($qrCards) > 0)
<!-- Floating IPA-Hack QR Scanner Widget -->
<div id="floatingIpaQrWidget" class="floating-ipa-qr-widget" role="dialog" aria-label="Hackathon QR Scanner">
    <button type="button" class="floating-ipa-qr-close" aria-label="Minimize QR Scanner" onclick="toggleFloatingIpaQr(false)">
        <i class="fa-solid fa-xmark"></i>
    </button>

    <div class="floating-ipa-qr-cards">
        @foreach($qrCards as $qCard)
            <div class="floating-ipa-qr-card-item {{ !$loop->first ? 'is-bordered' : '' }}">
                @if(!empty($qCard['image']))
                <div class="floating-ipa-qr-img-box">
                    <img src="{{ asset($qCard['image']) }}" alt="{{ $qCard['title'] ?? 'Scan QR Code' }}" class="floating-ipa-qr-img">
                </div>
                @endif

                <div class="floating-ipa-qr-title">{{ $qCard['title'] ?? '' }}</div>

                @if(!empty($qCard['btn_label']) || !empty($qCard['btn_url']))
                <a href="{{ str_starts_with($qCard['btn_url'] ?? '', 'http') ? $qCard['btn_url'] : url($qCard['btn_url'] ?? '/events/hackathon') }}" class="floating-ipa-qr-btn">
                    <span>{{ $qCard['btn_label'] ?? 'Apply Online' }}</span>
                </a>
                @endif
            </div>
        @endforeach
    </div>
</div>

<!-- Minimized Vertical Edge Tab (Right Side) -->
<button type="button" id="floatingIpaQrLauncher" class="floating-ipa-qr-launcher" onclick="toggleFloatingIpaQr(true)" title="{{ $settings['floating_ipa_qr_tab_label'] ?? 'Innovation Pitch and Hackathon' }}">
    <i class="{{ $settings['floating_ipa_qr_icon'] ?? 'fa-solid fa-qrcode' }}"></i>
    <span>{{ $settings['floating_ipa_qr_tab_label'] ?? 'Innovation Pitch and Hackathon' }}</span>
</button>

<style>
    .floating-ipa-qr-widget {
        position: fixed;
        right: 54px;
        bottom: 24px;
        width: 224px;
        max-width: calc(100vw - 70px);
        background: #ffffff;
        border-radius: 22px;
        box-shadow: 0 18px 45px rgba(10, 25, 47, 0.22), 0 4px 16px rgba(0, 168, 150, 0.14);
        border: 1.5px solid #d1fae5;
        padding: 16px 14px 15px;
        z-index: 1015;
        overflow: visible;
        text-align: center;
        transition: all 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
        animation: floatIpaQrIn 0.55s cubic-bezier(0.34, 1.56, 0.64, 1) both;
        font-family: 'Poppins', sans-serif;
    }

    .floating-ipa-qr-cards {
        display: flex;
        flex-direction: column;
        gap: 14px;
        max-height: 74vh;
        overflow-y: auto;
        overflow-x: hidden;
        scrollbar-width: thin;
        scrollbar-color: rgba(0, 168, 150, 0.35) transparent;
    }

    .floating-ipa-qr-cards::-webkit-scrollbar {
        width: 4px;
    }

    .floating-ipa-qr-cards::-webkit-scrollbar-thumb {
        background: rgba(0, 168, 150, 0.35);
        border-radius: 4px;
    }

    .floating-ipa-qr-card-item.is-bordered {
        border-top: 1px dashed #cbd5e1;
        padding-top: 14px;
    }

    .floating-ipa-qr-widget.is-hidden {
        transform: translateX(40px) scale(0.9);
        opacity: 0;
        pointer-events: none;
        display: none;
    }

    @keyframes floatIpaQrIn {
        from { opacity: 0; transform: translateY(25px) scale(0.94); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .floating-ipa-qr-close {
        position: absolute;
        top: -11px;
        right: -11px;
        width: 32px;
        height: 32px;
        background: #0a192f;
        color: #ffffff;
        border: 2.5px solid #ffffff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(10, 25, 47, 0.28);
        font-size: 14px;
        transition: transform 0.2s ease, background 0.2s ease;
        z-index: 10;
        padding: 0;
    }

    .floating-ipa-qr-close:hover {
        background: #00A896;
        transform: scale(1.12) rotate(90deg);
    }

    .floating-ipa-qr-img-box {
        background: #ffffff;
        border-radius: 12px;
        padding: 4px;
        margin-bottom: 10px;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .floating-ipa-qr-img {
        width: 100%;
        max-width: 165px;
        height: auto;
        display: block;
        border-radius: 8px;
    }

    .floating-ipa-qr-title {
        font-size: 0.92rem;
        font-weight: 700;
        color: #0a192f;
        line-height: 1.3;
        margin-bottom: 12px;
    }

    .floating-ipa-qr-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        padding: 10px 16px;
        background: linear-gradient(135deg, #0a192f 0%, #028090 55%, #00A896 100%);
        color: #ffffff !important;
        font-size: 0.88rem;
        font-weight: 700;
        border-radius: 999px;
        text-decoration: none;
        box-shadow: 0 6px 18px rgba(0, 168, 150, 0.3);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        box-sizing: border-box;
    }

    .floating-ipa-qr-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(0, 168, 150, 0.42);
        color: #ffffff !important;
    }

    /* Minimized Vertical Edge Tab (Right Edge, above Publication) */
    .floating-ipa-qr-launcher {
        position: fixed;
        right: 0;
        top: 24%;
        transform: translateY(-50%);
        background: linear-gradient(180deg, #0a192f 0%, #028090 55%, #00A896 100%);
        color: #ffffff;
        border: 2px solid #ffffff;
        border-right: none;
        border-radius: 14px 0 0 14px;
        padding: 12px 9px;
        display: none;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        box-shadow: -4px 6px 20px rgba(10, 25, 47, 0.28);
        z-index: 998;
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 0.76rem;
        letter-spacing: 0.3px;
        transition: padding-right 0.2s ease, box-shadow 0.2s ease;
    }

    .floating-ipa-qr-launcher.is-visible {
        display: flex;
    }

    .floating-ipa-qr-launcher:hover {
        padding-right: 14px;
        box-shadow: -6px 8px 24px rgba(0, 168, 150, 0.38);
    }

    .floating-ipa-qr-launcher i {
        font-size: 1rem;
    }

    .floating-ipa-qr-launcher span {
        writing-mode: vertical-rl;
        transform: rotate(180deg);
        white-space: nowrap;
    }

    @media (max-width: 640px) {
        .floating-ipa-qr-widget {
            right: 48px;
            bottom: 16px;
            width: 205px;
            max-width: calc(100vw - 64px);
            padding: 14px 12px 12px;
        }
        .floating-ipa-qr-launcher {
            padding: 12px 8px;
            font-size: 0.78rem;
        }
    }
</style>

<script>
    function toggleFloatingIpaQr(show) {
        var widget = document.getElementById('floatingIpaQrWidget');
        var launcher = document.getElementById('floatingIpaQrLauncher');
        if (!widget || !launcher) return;

        if (show) {
            if (typeof toggleFloatingJournals === 'function') {
                toggleFloatingJournals(false);
            }
            widget.classList.remove('is-hidden');
            launcher.classList.remove('is-visible');
            try { sessionStorage.setItem('biomed_ipa_qr_minimized', '0'); } catch (e) {}
        } else {
            widget.classList.add('is-hidden');
            launcher.classList.add('is-visible');
            try { sessionStorage.setItem('biomed_ipa_qr_minimized', '1'); } catch (e) {}
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        try {
            if (sessionStorage.getItem('biomed_ipa_qr_minimized') === '1') {
                toggleFloatingIpaQr(false);
            }
        } catch (e) {}
    });
</script>
@endif
