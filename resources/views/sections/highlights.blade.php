@php
    $highlightsSettings = \App\Models\SiteSetting::where('group', 'highlights')->pluck('value', 'key')->toArray();
    $dbHighlights = \App\Models\Highlight::orderBy('sort_order')->get()->groupBy('column_number');

    // Default highlights matching requested list
    $defaultCol1 = [
        ['title' => 'Plenary Sessions', 'icon' => 'fa-solid fa-users-viewfinder'],
        ['title' => 'Invited Talks', 'icon' => 'fa-solid fa-comments'],
        ['title' => 'Oral & Poster presentations', 'icon' => 'fa-solid fa-chalkboard-user'],
        ['title' => 'Separate tracks for Medical Practitioners & Industry', 'icon' => 'fa-solid fa-user-doctor'],
    ];

    $defaultCol2 = [
        ['title' => 'Hackathon', 'icon' => 'fa-solid fa-rocket'],
        ['title' => 'Innovator Pitch', 'icon' => 'fa-solid fa-lightbulb'],
        ['title' => 'Industry Connect', 'icon' => 'fa-solid fa-handshake'],
        ['title' => 'Pre-Conference Consultation', 'icon' => 'fa-solid fa-comments'],
    ];

    $defaultCol3 = [
        ['title' => 'Conference proceedings as Publications in Scopus / WoS Journals', 'icon' => 'fa-solid fa-book-journal-whills'],
        ['title' => 'Panel Discussions', 'icon' => 'fa-solid fa-users-rectangle'],
        ['title' => 'Policy Roundtable Discussions', 'icon' => 'fa-solid fa-people-group'],
        ['title' => 'Distinguished Prizes', 'icon' => 'fa-solid fa-award'],
    ];

    // Helper map for icons
    $iconMap = [
        'Plenary Sessions' => 'fa-solid fa-users-viewfinder',
        'Invited Talks' => 'fa-solid fa-comments',
        'Oral & Poster presentations' => 'fa-solid fa-chalkboard-user',
        'Separate tracks for Medical Practitioners & Industry' => 'fa-solid fa-user-doctor',
        'Hackathon' => 'fa-solid fa-rocket',
        'Innovator Pitch' => 'fa-solid fa-lightbulb',
        'Industry Connect' => 'fa-solid fa-handshake',
        'Pre-Conference Consultation' => 'fa-solid fa-comments',
        'Conference proceedings as Publications in Scopus / WoS Journals' => 'fa-solid fa-book-journal-whills',
        'Panel Discussions' => 'fa-solid fa-users-rectangle',
        'Policy Roundtable Discussions' => 'fa-solid fa-people-group',
        'Distinguished Prizes' => 'fa-solid fa-award',
    ];

    $col1 = (isset($dbHighlights[1]) && count($dbHighlights[1]) > 0) ? $dbHighlights[1]->map(fn($item) => ['title' => $item->title, 'icon' => $iconMap[$item->title] ?? 'fa-solid fa-circle-check'])->toArray() : $defaultCol1;
    $col2 = (isset($dbHighlights[2]) && count($dbHighlights[2]) > 0) ? $dbHighlights[2]->map(fn($item) => ['title' => $item->title, 'icon' => $iconMap[$item->title] ?? 'fa-solid fa-circle-check'])->toArray() : $defaultCol2;
    $col3 = (isset($dbHighlights[3]) && count($dbHighlights[3]) > 0) ? $dbHighlights[3]->map(fn($item) => ['title' => $item->title, 'icon' => $iconMap[$item->title] ?? 'fa-solid fa-circle-check'])->toArray() : $defaultCol3;

    $allCols = [1 => $col1, 2 => $col2, 3 => $col3];
@endphp

<!-- Key Highlights Section -->
<section class="highlights-section" style="background: linear-gradient(135deg, #f8fcfa 0%, #f0f7f6 100%); padding: 0px 0 60px 0; font-family: 'Inter', sans-serif; position: relative; overflow: hidden;">
    
    <!-- Decorative background elements -->
    <div style="position: absolute; top: -100px; left: -100px; width: 300px; height: 300px; background: radial-gradient(circle, rgba(0,150,136,0.05) 0%, rgba(255,255,255,0) 70%); border-radius: 50%; pointer-events: none;"></div>
    <div style="position: absolute; bottom: 50px; right: -50px; width: 400px; height: 400px; background: radial-gradient(circle, rgba(0,150,136,0.03) 0%, rgba(255,255,255,0) 70%); border-radius: 50%; pointer-events: none;"></div>

    <div style="max-width: 95%; margin: 0 auto; padding: 0 20px; position: relative; z-index: 1;">

        <!-- Header -->
        <div style="text-align: center; margin-bottom: 60px;">
            <span style="display: inline-block; padding: 6px 16px; background: rgba(0,150,136,0.1); color: #009688; border-radius: 30px; font-weight: 700; font-size: 0.85rem; letter-spacing: 1.2px; text-transform: uppercase; margin-bottom: 16px;">
                {{ $highlightsSettings['highlights_badge'] ?? 'Event Features' }}
            </span>
            @php
                $hlTitle = $highlightsSettings['highlights_title'] ?? 'Conference Highlights';
            @endphp
            <h2 style="font-size: clamp(2.5rem, 5vw, 3.5rem); font-weight: 800; color: #0f172a; margin: 0 0 20px 0; letter-spacing: -1px; line-height: 1.2;">
                @if(str_contains($hlTitle, 'Highlights'))
                    {!! str_replace('Highlights', '<span style="background: linear-gradient(120deg, #009688, #00c6b1); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Highlights</span>', e($hlTitle)) !!}
                @else
                    {{ $hlTitle }}
                @endif
            </h2>
            <p style="font-size: 1.15rem; color: #64748b; max-width: 750px; margin: 0 auto; line-height: 1.7; font-weight: 400;">
                {{ $highlightsSettings['highlights_subtitle'] ?? 'Key features and interactive forums scheduled for the Global One Health Confluence 2026' }}
            </p>
        </div>

        <!-- 3 Columns Layout -->
        <div style="display: flex; flex-wrap: wrap; gap: 30px; justify-content: center; align-items: stretch;">
            @foreach($allCols as $colIndex => $colItems)
            <div style="flex: 1; min-width: 300px; max-width: 420px; background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.8); border-radius: 24px; padding: 32px 28px; box-shadow: 0 20px 40px rgba(0,0,0,0.02), inset 0 0 0 1px rgba(255,255,255,0.5); display: flex; flex-direction: column; gap: 18px; transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1); transform: translateY(0);"
                 onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 30px 60px rgba(0,150,136,0.08), inset 0 0 0 1px rgba(255,255,255,1)';"
                 onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 20px 40px rgba(0,0,0,0.02), inset 0 0 0 1px rgba(255,255,255,0.5)';">

                @foreach($colItems as $item)
                <div style="display: flex; align-items: center; gap: 18px; padding: 16px 20px; border-radius: 16px; background: #ffffff; border: 1px solid #f1f5f9; box-shadow: 0 4px 6px rgba(0,0,0,0.01); transition: all 0.3s ease; cursor: default; position: relative; overflow: hidden;"
                     onmouseover="this.style.borderColor='#009688'; this.style.boxShadow='0 10px 20px rgba(0,150,136,0.08)'; this.style.transform='scale(1.02)';"
                     onmouseout="this.style.borderColor='#f1f5f9'; this.style.boxShadow='0 4px 6px rgba(0,0,0,0.01)'; this.style.transform='scale(1)';">
                    
                    <div style="position: absolute; left: 0; top: 0; bottom: 0; width: 4px; background: #009688; border-radius: 4px 0 0 4px; opacity: 0; transition: opacity 0.3s ease;" class="hover-indicator"></div>

                    <div style="width: 46px; height: 46px; border-radius: 14px; background: linear-gradient(135deg, rgba(0,150,136,0.1), rgba(0,150,136,0.05)); display: flex; align-items: center; justify-content: center; flex-shrink: 0; color: #009688; transition: all 0.3s ease;">
                        <i class="{{ $item['icon'] }}" style="font-size: 1.25rem;"></i>
                    </div>

                    <span style="font-size: 1.05rem; font-weight: 600; color: #1e293b; line-height: 1.4; transition: color 0.3s ease;">
                        {{ $item['title'] }}
                    </span>
                </div>
                @endforeach

            </div>
            @endforeach
        </div>

    </div>
</section>
