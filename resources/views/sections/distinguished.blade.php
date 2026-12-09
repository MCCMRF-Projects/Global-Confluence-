@php
    $distSectionHeading = $settings['distinguished_section_heading'] ?? 'Distinguished Speakers';
    $distSectionSubtitle = $settings['distinguished_section_subtitle'] ?? 'Global Thought Leaders & Research Pioneers';
    $distinguishedSpeakersList = $distinguished ?? \App\Models\Speaker::where('type', 'distinguished')->orderBy('sort_order')->get();
@endphp

<!-- Distinguished Speaker Section -->
<section class="distinguished-section" style="padding: 70px 0; background: #ffffff; font-family: 'Inter', system-ui, -apple-system, sans-serif;">
    <div class="container" style="max-width: 1140px; margin: 0 auto; padding: 0 20px;">
        
        <!-- Header -->
        <div style="text-align: center; margin-bottom: 50px;">
            <h2 style="font-size: 2.4rem; font-weight: 800; color: #0f172a; margin: 0 0 12px 0; text-transform: uppercase; letter-spacing: -0.5px;">
                {!! \App\Models\SiteSetting::formatSpeakerHeading($distSectionHeading, '#009688') !!}
            </h2>
            <div style="width: 70px; height: 4px; background: #84cc16; margin: 0 auto 16px auto; border-radius: 2px;"></div>
            <p style="font-size: 1.05rem; color: #64748b; max-width: 700px; margin: 0 auto; line-height: 1.6;">
                {{ $distSectionSubtitle }}
            </p>
        </div>

        <!-- Speakers Grid new design -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 40px; justify-content: center; align-items: start;">
            @forelse($distinguishedSpeakersList as $speaker)
            <div style="text-align: center;">
                <div style="width: 250px; height: 250px; margin: 0 auto 20px auto; border-radius: 50%; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
                    <img src="{{ asset($speaker->image_path ?? 'images/avatar.png') }}" alt="{{ $speaker->name }}" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.src='https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=400&h=400&fit=crop'">
                </div>
                <h3 style="font-size: 1.4rem; font-weight: 800; color: #0f172a; margin: 0 0 8px 0;">{!! nl2br(e($speaker->name)) !!}</h3>
                @if($speaker->title)
                <p style="font-size: 1rem; color: #334155; margin: 0 0 5px 0; line-height: 1.5;">{!! nl2br(e($speaker->title)) !!}</p>
                @endif
                @if(($speaker->university && $speaker->university !== '-') || ($speaker->country && $speaker->country !== '-'))
                <p style="font-size: 1rem; color: #334155; margin: 0; line-height: 1.5;">
                    {{ $speaker->university && $speaker->university !== '-' ? $speaker->university : '' }}{{ ($speaker->university && $speaker->university !== '-') && ($speaker->country && $speaker->country !== '-') ? ',' : '' }}
                    {{ $speaker->country && $speaker->country !== '-' ? $speaker->country : '' }}
                </p>
                @endif
            </div>
            @empty
            <div style="text-align: center; color: #64748b; font-style: italic; width: 100%;">
                Distinguished speakers will be announced soon.
            </div>
            @endforelse
        </div>

    </div>
</section>