@php
    $isStallBookingPage = request()->is('stall-booking*') ||
                          request()->is('page/stall-booking*') ||
                          request()->is('*stall-booking*') ||
                          (isset($slug) && in_array($slug, ['stall-booking-and-merchandise', 'stall-booking', 'stall-booking-merchandise']));

    $defaultJournals = [
        ['name' => 'Current Drug Discovery', 'url' => 'https://www.benthamscience.com/public/journals/current-drug-discovery-technologies'],
        ['name' => 'Current Pharmaceutical Biotechnology', 'url' => 'https://www.benthamscience.com/public/journals/current-pharmaceutical-biotechnology'],
        ['name' => 'Royal Society of Chemistry', 'url' => 'https://www.rsc.org/'],
        ['name' => 'Health Policy and Planning', 'url' => 'https://academic.oup.com/heapol'],
        ['name' => 'International Journal of Phytomedicines and Related Industries', 'url' => 'https://indianjournals.com/journals/mpijpri'],
        ['name' => 'Current Green Chemistry', 'url' => 'https://www.benthamscience.com/journals/current-green-chemistry'],
    ];
    $decodedJournals = !empty($settings['floating_pub_items_json']) ? json_decode($settings['floating_pub_items_json'], true) : null;
    $partnerJournals = (is_array($decodedJournals) && !empty($decodedJournals)) ? $decodedJournals : $defaultJournals;
@endphp

@if(!$isStallBookingPage && ($settings['floating_pub_show'] ?? '1') == '1')
<!-- Floating Publication Widget -->
<div id="floatingJournalsWidget" class="floating-journals-widget" role="dialog" aria-label="{{ $settings['floating_pub_badge'] ?? 'Publication' }}">
    <button type="button" class="floating-journals-close" aria-label="Minimize {{ $settings['floating_pub_badge'] ?? 'Publication' }}" onclick="toggleFloatingJournals(false)">
        <i class="fa-solid fa-xmark"></i>
    </button>

    <div class="floating-journals-header">
        <div class="floating-journals-badge">
            <i class="fa-solid fa-book-open"></i>
            <span>{{ $settings['floating_pub_badge'] ?? 'Publication' }}</span>
        </div>
        <h4 class="floating-journals-title">{{ $settings['floating_pub_title'] ?? 'Indexed & Partnered Publications' }}</h4>
    </div>

    <div class="floating-journals-list">
        @foreach($partnerJournals as $index => $journal)
            <a href="{{ $journal['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="floating-journal-item">
                <span class="journal-num">{{ $index + 1 }}</span>
                <span class="journal-name">{{ $journal['name'] ?? '' }}</span>
                <i class="fa-solid fa-arrow-up-right-from-square journal-ext-icon"></i>
            </a>
        @endforeach
    </div>

    <a href="{{ url($settings['floating_pub_cta_url'] ?? '/publications') }}" class="floating-journals-cta">
        <span>{{ $settings['floating_pub_cta_label'] ?? 'View Publications' }}</span>
        <i class="fa-solid fa-arrow-right"></i>
    </a>
</div>

<!-- Minimized Vertical Edge Tab -->
<button type="button" id="floatingJournalsLauncher" class="floating-journals-launcher" onclick="toggleFloatingJournals(true)" title="{{ $settings['floating_pub_badge'] ?? 'Publication' }}">
    <i class="fa-solid fa-book-open"></i>
    <span>{{ $settings['floating_pub_badge'] ?? 'Publication' }}</span>
</button>

<style>
    .floating-journals-widget {
        position: fixed;
        right: 54px;
        bottom: 24px;
        width: 310px;
        max-width: calc(100vw - 70px);
        background: #ffffff;
        border-radius: 22px;
        box-shadow: 0 18px 45px rgba(10, 25, 47, 0.2), 0 4px 16px rgba(0, 168, 150, 0.14);
        border: 1.5px solid #d1fae5;
        padding: 16px 15px 14px;
        z-index: 1015;
        overflow: visible;
        transition: all 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
        animation: floatJournalsIn 0.55s cubic-bezier(0.34, 1.56, 0.64, 1) both;
        font-family: 'Poppins', sans-serif;
    }

    .floating-journals-widget.is-hidden {
        transform: translateX(40px) scale(0.9);
        opacity: 0;
        pointer-events: none;
        display: none;
    }

    @keyframes floatJournalsIn {
        from { opacity: 0; transform: translateY(25px) scale(0.94); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .floating-journals-close {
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

    .floating-journals-close:hover {
        background: #00A896;
        transform: scale(1.12) rotate(90deg);
    }

    .floating-journals-header {
        text-align: center;
        margin-bottom: 10px;
    }

    .floating-journals-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(0, 168, 150, 0.1);
        color: #009688;
        border: 1px solid rgba(0, 168, 150, 0.25);
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        padding: 4px 12px;
        border-radius: 999px;
        margin-bottom: 6px;
    }

    .floating-journals-title {
        margin: 0;
        font-size: 0.94rem;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.3;
    }

    .floating-journals-list {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-bottom: 12px;
        max-height: 380px;
        overflow-y: auto;
        padding-right: 2px;
    }

    .floating-journal-item {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 7px 10px;
        background: #f8fbfa;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        text-decoration: none;
        color: #112340;
        font-size: 0.77rem;
        font-weight: 600;
        line-height: 1.3;
        transition: all 0.2s ease;
    }

    .floating-journal-item:hover {
        background: #ffffff;
        border-color: #00A896;
        color: #009688;
        transform: translateX(2px);
        box-shadow: 0 3px 10px rgba(0, 168, 150, 0.14);
    }

    .journal-num {
        flex-shrink: 0;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: linear-gradient(135deg, #0a192f 0%, #00A896 100%);
        color: #ffffff;
        font-size: 0.7rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .journal-name {
        flex: 1;
        text-align: left;
    }

    .journal-ext-icon {
        flex-shrink: 0;
        font-size: 0.68rem;
        color: #94a3b8;
        transition: color 0.2s ease;
    }

    .floating-journal-item:hover .journal-ext-icon {
        color: #00A896;
    }

    .floating-journals-cta {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 10px 16px;
        background: linear-gradient(135deg, #00A896 0%, #028090 100%);
        color: #ffffff !important;
        font-size: 0.86rem;
        font-weight: 700;
        border-radius: 999px;
        text-decoration: none;
        box-shadow: 0 6px 18px rgba(0, 168, 150, 0.3);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        box-sizing: border-box;
    }

    .floating-journals-cta:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(0, 168, 150, 0.42);
        color: #ffffff !important;
    }

    /* Vertical Edge Docked Tab (when minimized) */
    .floating-journals-launcher {
        position: fixed;
        right: 0;
        top: 78%;
        transform: translateY(-50%);
        background: linear-gradient(180deg, #0a192f 0%, #028090 55%, #00A896 100%);
        color: #ffffff;
        border: 2px solid #ffffff;
        border-right: none;
        border-radius: 14px 0 0 14px;
        padding: 14px 10px;
        display: none;
        flex-direction: column;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        box-shadow: -4px 6px 20px rgba(10, 25, 47, 0.28);
        z-index: 998;
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 0.85rem;
        letter-spacing: 0.4px;
        transition: padding-right 0.2s ease, box-shadow 0.2s ease;
    }

    .floating-journals-launcher.is-visible {
        display: flex;
    }

    .floating-journals-launcher:hover {
        padding-right: 14px;
        box-shadow: -6px 8px 24px rgba(0, 168, 150, 0.38);
    }

    .floating-journals-launcher i {
        font-size: 1rem;
    }

    .floating-journals-launcher span {
        writing-mode: vertical-rl;
        transform: rotate(180deg);
        white-space: nowrap;
    }

    @media (max-width: 640px) {
        .floating-journals-widget {
            right: 48px;
            bottom: 16px;
            width: 275px;
            max-width: calc(100vw - 64px);
            padding: 14px 12px 12px;
        }
        .floating-journals-launcher {
            padding: 12px 8px;
            font-size: 0.78rem;
        }
    }
</style>

<script>
    function toggleFloatingJournals(show) {
        var widget = document.getElementById('floatingJournalsWidget');
        var launcher = document.getElementById('floatingJournalsLauncher');
        if (!widget || !launcher) return;

        if (show) {
            if (typeof toggleFloatingIpaQr === 'function') {
                toggleFloatingIpaQr(false);
            }
            widget.classList.remove('is-hidden');
            launcher.classList.remove('is-visible');
            try { sessionStorage.setItem('biomed_journals_minimized', '0'); } catch (e) {}
        } else {
            widget.classList.add('is-hidden');
            launcher.classList.add('is-visible');
            try { sessionStorage.setItem('biomed_journals_minimized', '1'); } catch (e) {}
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        try {
            if (sessionStorage.getItem('biomed_journals_minimized') !== '0') {
                toggleFloatingJournals(false);
            }
        } catch (e) {}
    });
</script>
@endif
