<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registration;
use App\Models\PaperSubmission;
use App\Models\RegistrationFee;
use App\Models\SiteSetting;
use App\Models\Deadline;
use App\Models\Addon;
use App\Models\Policy;
use App\Models\HeroOrganizer;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index()
    {
        $registrationCount = Registration::count();
        $submissionCount = PaperSubmission::count();
        
        // Calculate Revenue
        $totalRevenue = Registration::sum('total_amount');

        // Chart Data: Registrations by category
        $regByCategory = Registration::select('category_name', \DB::raw('count(*) as total'))
                            ->groupBy('category_name')
                            ->pluck('total', 'category_name')
                            ->toArray();

        // Recent Activity
        $recentRegistrations = Registration::orderBy('created_at', 'desc')->take(5)->get();
        $recentSubmissions = PaperSubmission::orderBy('created_at', 'desc')->take(5)->get();
        
        return view('admin.dashboard', compact(
            'registrationCount', 'submissionCount', 'totalRevenue', 
            'regByCategory', 'recentRegistrations', 'recentSubmissions'
        ));
    }

    public function registrations()
    {
        $registrations = Registration::orderBy('created_at', 'desc')->get();
        return view('admin.registrations', compact('registrations'));
    }

    public function deleteRegistration($id)
    {
        $reg = Registration::findOrFail($id);
        $fd = is_array($reg->form_data) ? $reg->form_data : (json_decode((string)$reg->form_data, true) ?: []);
        foreach (['id_card_file', 'abstract_file', 'prize_application_file', 'payment_receipt_file'] as $fileKey) {
            if (!empty($fd[$fileKey])) {
                $this->deleteStoredFile($fd[$fileKey]);
            }
        }
        if (!empty($fd['uploaded_docs']) && is_array($fd['uploaded_docs'])) {
            foreach ($fd['uploaded_docs'] as $doc) {
                if (!empty($doc['path'])) {
                    $this->deleteStoredFile($doc['path']);
                }
            }
        }
        $reg->delete();
        return back()->with('success', 'Registration deleted successfully.');
    }

    public function submissions()
    {
        $submissions = PaperSubmission::orderBy('created_at', 'desc')->get();
        return view('admin.submissions', compact('submissions'));
    }

    public function deleteSubmission($id)
    {
        $sub = PaperSubmission::findOrFail($id);
        if (!empty($sub->abstract_file_path)) {
            $this->deleteStoredFile($sub->abstract_file_path);
        }
        $sub->delete();
        return back()->with('success', 'Submission deleted successfully.');
    }

    public function awardApplications()
    {
        $applications = \App\Models\AwardApplication::orderBy('created_at', 'desc')->get();
        return view('admin.award_applications', compact('applications'));
    }

    public function deleteAwardApplication($id)
    {
        $application = \App\Models\AwardApplication::findOrFail($id);
        if ($application->file_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($application->file_path)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($application->file_path);
        }
        $application->delete();
        return back()->with('success', 'Prize application deleted successfully.');
    }

    // CMS: Registration Fees (Unified Registration CMS)
    public function fees()
    {
        $fees = RegistrationFee::orderBy('sort_order')->get();
        $addons = \App\Models\Addon::all();
        $registrationFields = \App\Models\RegistrationField::where('name', '!=', 'interested_in')->orderBy('sort_order')->get();
        return view('admin.fees.index', compact('fees', 'addons', 'registrationFields'));
    }

    public function storeFee(Request $request)
    {
        $data = $request->validate([
            'category_name' => 'required|string|max:255',
            'price_inr' => 'required|string|max:50',
            'price_online' => 'nullable|string|max:50',
            'price_usd' => 'nullable|string|max:50',
            'features' => 'required|string',
            'is_active' => 'boolean',
            'is_highlighted' => 'boolean',
            'sort_order' => 'integer'
        ]);

        $data['features'] = json_encode(array_map('trim', explode("\n", $data['features'])));
        $data['is_active'] = $request->has('is_active');
        $data['is_highlighted'] = $request->has('is_highlighted');

        RegistrationFee::create($data);
        return back()->with('success', 'Fee plan created successfully.');
    }

    public function updateFee(Request $request, $id)
    {
        $fee = RegistrationFee::findOrFail($id);
        
        $data = $request->validate([
            'category_name' => 'required|string|max:255',
            'price_inr' => 'required|string|max:50',
            'price_online' => 'nullable|string|max:50',
            'price_usd' => 'nullable|string|max:50',
            'features' => 'required|string',
            'sort_order' => 'integer'
        ]);

        $data['features'] = json_encode(array_map('trim', explode("\n", $data['features'])));
        $data['is_active'] = $request->has('is_active');
        $data['is_highlighted'] = $request->has('is_highlighted');

        $fee->update($data);
        return back()->with('success', 'Fee plan updated successfully.');
    }

    public function deleteFee($id)
    {
        RegistrationFee::findOrFail($id)->delete();
        return back()->with('success', 'Fee plan deleted.');
    }

    // CMS: Global Settings
    public function settings()
    {
        $settings = SiteSetting::all()->groupBy('group');
        $allSettings = SiteSetting::pluck('value', 'key')->toArray();
        return view('admin.settings.index', compact('settings', 'allSettings'));
    }

    // CMS: Hero Section Settings
    public function heroSettings()
    {
        $settings = SiteSetting::whereIn('group', ['hero', 'contact'])->get()->groupBy('group');
        $allSettings = SiteSetting::pluck('value', 'key')->toArray();
        $deadlines = Deadline::orderBy('sort_order')->get();
        $organizers = HeroOrganizer::orderBy('sort_order')->get();
        return view('admin.hero.index', compact('settings', 'allSettings', 'deadlines', 'organizers'));
    }

    public function updateHeroSettings(Request $request)
    {
        $scalarFields = [
            'hero_institution' => 'hero',
            'hero_institution_type' => 'hero',
            'hero_institution_address' => 'hero',
            'hero_sponsor_text' => 'hero',
            'hero_pre_title' => 'hero',
            'hero_title_part1' => 'hero',
            'hero_title_highlight' => 'hero',
            'hero_title_part2' => 'hero',
            'hero_subtitle' => 'hero',
            'hero_dates' => 'hero',
            'hero_mode' => 'hero',
            'hero_by_label' => 'hero',
            'nav_sponsor_logo_height' => 'navigation',
            'contact_whatsapp_link' => 'contact',
            'topbar_bg_color' => 'topbar',
            'topbar_text_color' => 'topbar',
            'topbar_speed' => 'topbar',
        ];

        foreach ($scalarFields as $key => $group) {
            if ($request->has($key)) {
                SiteSetting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $request->input($key), 'group' => $group]
                );
            }
        }

        // Handle Hero background & main left header logo uploads/removals
        if ($request->boolean('remove_hero_bg_image')) {
            $oldBg = SiteSetting::where('key', 'hero_bg_image')->value('value');
            if ($oldBg) {
                $this->deleteStoredFile($oldBg);
            }
            SiteSetting::updateOrCreate(['key' => 'hero_bg_image'], ['value' => '', 'group' => 'hero']);
        } elseif ($request->hasFile('hero_bg_image') && $request->file('hero_bg_image')->isValid()) {
            $oldBg = SiteSetting::where('key', 'hero_bg_image')->value('value');
            $newBg = $this->safeUploadImage($request->file('hero_bg_image'), 'settings');
            if ($oldBg && $oldBg !== $newBg) {
                $this->deleteStoredFile($oldBg);
            }
            SiteSetting::updateOrCreate(['key' => 'hero_bg_image'], ['value' => $newBg, 'group' => 'hero']);
        }

        if ($request->hasFile('nav_logo_main') && $request->file('nav_logo_main')->isValid()) {
            $oldMain = SiteSetting::where('key', 'nav_logo_main')->value('value');
            $newMain = $this->safeUploadImage($request->file('nav_logo_main'), 'settings');
            if ($oldMain && $oldMain !== $newMain) {
                $this->deleteStoredFile($oldMain);
            }
            SiteSetting::updateOrCreate(['key' => 'nav_logo_main'], ['value' => $newMain, 'group' => 'navigation']);
        }

        // Dynamic Hero CTA Buttons CRUD
        if ($request->has('hero_buttons_submitted')) {
            $texts = $request->input('hero_btn_texts', []);
            $links = $request->input('hero_btn_links', []);
            $styles = $request->input('hero_btn_styles', []);
            $buttons = [];
            foreach ($texts as $idx => $txt) {
                $cleanText = trim((string)$txt);
                if ($cleanText === '') continue;
                $buttons[] = [
                    'text' => $cleanText,
                    'link' => trim((string)($links[$idx] ?? '/registration')) ?: '#',
                    'style' => ($styles[$idx] ?? 'navy') === 'green' ? 'green' : 'navy',
                ];
            }
            SiteSetting::updateOrCreate(
                ['key' => 'hero_buttons_json'],
                ['value' => json_encode(array_values($buttons)), 'group' => 'hero']
            );
        }

        // Dynamic Header Right-Side Sponsor Logos CRUD
        if ($request->has('nav_sponsor_logos_submitted')) {
            $labels = $request->input('sponsor_logo_labels', []);
            $existing = $request->input('sponsor_logo_existing', []);
            $sponsorLogos = [];
            foreach ($labels as $idx => $lbl) {
                $imgPath = $this->normalizeMediaPath($existing[$idx] ?? '');
                $uploaded = $request->file("sponsor_logo_files.$idx");
                if ($uploaded && $uploaded->isValid()) {
                    $oldImg = $imgPath;
                    $imgPath = $this->safeUploadImage($uploaded, 'settings');
                    if ($oldImg && $oldImg !== $imgPath && str_contains($oldImg, 'storage/')) {
                        $this->deleteStoredFile($oldImg);
                    }
                }
                if ($imgPath === '') continue;
                $sponsorLogos[] = [
                    'label' => trim((string)$lbl) ?: 'Sponsor Logo',
                    'image' => $imgPath,
                ];
            }
            SiteSetting::updateOrCreate(
                ['key' => 'nav_sponsor_logos_json'],
                ['value' => json_encode(array_values($sponsorLogos)), 'group' => 'navigation']
            );
        }

        // Dynamic Topbar Ticker Announcements CRUD
        if ($request->has('topbar_tickers_submitted')) {
            SiteSetting::where('group', 'topbar')
                ->where('key', 'like', 'topbar\_ticker\_%')
                ->whereNotIn('key', ['topbar_ticker_mode', 'topbar_ticker_count'])
                ->delete();

            $items = $request->input('custom_ticker_items', []);
            $tCount = 0;
            if (is_array($items)) {
                foreach ($items as $item) {
                    $trimmed = trim((string)$item);
                    if ($trimmed !== '') {
                        $tCount++;
                        SiteSetting::updateOrCreate(['key' => "topbar_ticker_{$tCount}"], ['value' => $trimmed, 'group' => 'topbar']);
                    }
                }
            }
            SiteSetting::updateOrCreate(['key' => 'topbar_ticker_count'], ['value' => $tCount, 'group' => 'topbar']);
        }

        return back()->with('success', 'Hero Banner & Header Configuration saved successfully.');
    }

    public function storeHeroOrganizer(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $maxOrder = HeroOrganizer::max('sort_order') ?? 0;
        HeroOrganizer::create([
            'name' => $request->name,
            'sort_order' => $maxOrder + 1,
            'is_active' => true
        ]);
        return redirect()->route('admin.hero')->with('success', 'Organizer added successfully.');
    }

    public function updateHeroOrganizer(Request $request, $id)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $organizer = HeroOrganizer::findOrFail($id);
        $organizer->update(['name' => $request->name]);
        return redirect()->route('admin.hero')->with('success', 'Organizer updated successfully.');
    }

    public function destroyHeroOrganizer($id)
    {
        $organizer = HeroOrganizer::findOrFail($id);
        $organizer->delete();
        return redirect()->route('admin.hero')->with('success', 'Organizer deleted successfully.');
    }

    public function reorderHeroOrganizers(Request $request)
    {
        $request->validate(['order' => 'required|array']);
        foreach ($request->order as $index => $id) {
            HeroOrganizer::where('id', $id)->update(['sort_order' => $index]);
        }
        return response()->json(['success' => true]);
    }

    // CMS: About Section Settings
    public function aboutSettings()
    {
        $aboutKeys = [
            'about_banner_title', 'about_banner_subtitle', 'about_section_title',
            'about_conference', 'about_mission_title', 'about_mission',
            'about_vision_title', 'about_vision', 'about_countdown_title', 'about_countdown_date'
        ];
        $settings = SiteSetting::where('group', 'about')
            ->orWhereIn('key', $aboutKeys)
            ->pluck('value', 'key')
            ->all();
        return view('admin.about.index', compact('settings'));
    }

    public function updateAboutSettings(Request $request)
    {
        $data = $request->except('_token');
        foreach ($data as $key => $value) {
            SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'group' => 'about']
            );
        }
        return back()->with('success', 'About Conference settings updated successfully.');
    }

    // CMS: Conference Objectives & Framework Settings
    public function objectivesSettings()
    {
        $settings = SiteSetting::whereIn('group', ['objectives', 'participants', 'outcomes', 'journey'])->pluck('value', 'key')->all();
        return view('admin.objectives.index', compact('settings'));
    }

    public function updateObjectivesSettings(Request $request)
    {
        // 1. Objectives Section Title
        if ($request->has('objectives_section_title')) {
            SiteSetting::updateOrCreate(['key' => 'objectives_section_title'], ['value' => $request->objectives_section_title, 'group' => 'objectives']);
        }
        
        // Save Objective Cards
        if ($request->has('obj_titles')) {
            SiteSetting::where('group', 'objectives')->where(function($q) {
                $q->where('key', 'like', 'obj\_%\_title')->orWhere('key', 'like', 'obj\_%\_desc')->orWhere('key', 'like', 'obj\_%\_icon');
            })->delete();
            
            $titles = $request->input('obj_titles', []);
            $icons = $request->input('obj_icons', []);
            $descs = $request->input('obj_descs', []);
            
            $count = 0;
            foreach ($titles as $idx => $title) {
                if (!empty($title)) {
                    $count++;
                    SiteSetting::updateOrCreate(['key' => "obj_{$count}_title"], ['value' => $title, 'group' => 'objectives']);
                    SiteSetting::updateOrCreate(['key' => "obj_{$count}_icon"], ['value' => $icons[$idx] ?? 'fa-solid fa-check', 'group' => 'objectives']);
                    SiteSetting::updateOrCreate(['key' => "obj_{$count}_desc"], ['value' => $descs[$idx] ?? '', 'group' => 'objectives']);
                }
            }
            SiteSetting::updateOrCreate(['key' => 'objectives_count'], ['value' => $count, 'group' => 'objectives']);
        }

        // 2. Who Can Attend (Participants)
        if ($request->has('part_tag')) SiteSetting::updateOrCreate(['key' => 'part_tag'], ['value' => $request->part_tag, 'group' => 'participants']);
        if ($request->has('part_title')) SiteSetting::updateOrCreate(['key' => 'part_title'], ['value' => $request->part_title, 'group' => 'participants']);
        if ($request->has('part_sub')) SiteSetting::updateOrCreate(['key' => 'part_sub'], ['value' => $request->part_sub, 'group' => 'participants']);

        if ($request->has('part_labels')) {
            SiteSetting::where('group', 'participants')->where(function($q) {
                $q->where('key', 'like', 'part\_%\_label')->orWhere('key', 'like', 'part\_%\_icon');
            })->delete();
            $labels = $request->input('part_labels', []);
            $icons = $request->input('part_icons', []);
            $count = 0;
            foreach ($labels as $idx => $label) {
                if (!empty($label)) {
                    $count++;
                    SiteSetting::updateOrCreate(['key' => "part_{$count}_label"], ['value' => $label, 'group' => 'participants']);
                    SiteSetting::updateOrCreate(['key' => "part_{$count}_icon"], ['value' => $icons[$idx] ?? 'fa-solid fa-user', 'group' => 'participants']);
                }
            }
            SiteSetting::updateOrCreate(['key' => 'participants_count'], ['value' => $count, 'group' => 'participants']);
        }

        // 3. Key Expected Outcomes
        if ($request->has('outcomes_title')) SiteSetting::updateOrCreate(['key' => 'outcomes_title'], ['value' => $request->outcomes_title, 'group' => 'outcomes']);
        if ($request->has('outcomes_sub')) SiteSetting::updateOrCreate(['key' => 'outcomes_sub'], ['value' => $request->outcomes_sub, 'group' => 'outcomes']);

        if ($request->has('out_titles')) {
            SiteSetting::where('group', 'outcomes')->where(function($q) {
                $q->where('key', 'like', 'out\_%\_title')->orWhere('key', 'like', 'out\_%\_tag')->orWhere('key', 'like', 'out\_%\_icon');
            })->delete();
            $tags = $request->input('out_tags', []);
            $icons = $request->input('out_icons', []);
            $titles = $request->input('out_titles', []);
            $count = 0;
            foreach ($titles as $idx => $title) {
                if (!empty($title)) {
                    $count++;
                    SiteSetting::updateOrCreate(['key' => "out_{$count}_tag"], ['value' => $tags[$idx] ?? 'Outcome', 'group' => 'outcomes']);
                    SiteSetting::updateOrCreate(['key' => "out_{$count}_icon"], ['value' => $icons[$idx] ?? 'fa-solid fa-check', 'group' => 'outcomes']);
                    SiteSetting::updateOrCreate(['key' => "out_{$count}_title"], ['value' => $title, 'group' => 'outcomes']);
                }
            }
            SiteSetting::updateOrCreate(['key' => 'outcomes_count'], ['value' => $count, 'group' => 'outcomes']);
        }

        // 4. Our Journey to Impact
        if ($request->has('journey_title')) SiteSetting::updateOrCreate(['key' => 'journey_title'], ['value' => $request->journey_title, 'group' => 'journey']);
        if ($request->has('journey_sub')) SiteSetting::updateOrCreate(['key' => 'journey_sub'], ['value' => $request->journey_sub, 'group' => 'journey']);

        if ($request->has('journey_titles')) {
            SiteSetting::where('group', 'journey')->where(function($q) {
                $q->where('key', 'like', 'journey\_%\_title')->orWhere('key', 'like', 'journey\_%\_desc');
            })->delete();
            $titles = $request->input('journey_titles', []);
            $descs = $request->input('journey_descs', []);
            $count = 0;
            foreach ($titles as $idx => $title) {
                if (!empty($title)) {
                    $count++;
                    SiteSetting::updateOrCreate(['key' => "journey_{$count}_title"], ['value' => $title, 'group' => 'journey']);
                    SiteSetting::updateOrCreate(['key' => "journey_{$count}_desc"], ['value' => $descs[$idx] ?? '', 'group' => 'journey']);
                }
            }
            SiteSetting::updateOrCreate(['key' => 'journey_count'], ['value' => $count, 'group' => 'journey']);
        }

        return back()->with('success', 'Conference Objectives and Strategic Framework updated successfully.');
    }

    // CMS: Who Can Attend (Participants) Settings
    public function participantsSettings()
    {
        $settings = SiteSetting::where('group', 'participants')->pluck('value', 'key')->all();
        return view('admin.participants.index', compact('settings'));
    }

    // CMS: Key Expected Outcomes Settings
    public function outcomesSettings()
    {
        $settings = SiteSetting::where('group', 'outcomes')->pluck('value', 'key')->all();
        return view('admin.outcomes.index', compact('settings'));
    }

    // CMS: About Organizer Settings
    public function aboutOrganizerSettings()
    {
        $settings = SiteSetting::whereIn('group', ['about_organizer'])
            ->orWhereIn('key', ['organizers_badge', 'organizers_title', 'organizers_tabs_json'])
            ->pluck('value', 'key')
            ->all();
        return view('admin.about_organizer.index', compact('settings'));
    }

    public function updateAboutOrganizerSettings(Request $request)
    {
        foreach (['organizers_badge', 'organizers_title'] as $key) {
            if ($request->has($key)) {
                SiteSetting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $request->input($key), 'group' => 'about_organizer']
                );
            }
        }

        if ($request->has('org_tabs_submitted')) {
            $cats = $request->input('tab_categories', []);
            $titles = $request->input('tab_titles', []);
            $subs = $request->input('tab_subs', []);
            $taglines = $request->input('tab_taglines', []);
            $headings = $request->input('tab_headings', []);
            $bodies = $request->input('tab_bodies', []);

            $tabs = [];
            foreach ($titles as $idx => $title) {
                $cleanTitle = trim((string)$title);
                if ($cleanTitle === '') continue;
                $tabs[] = [
                    'category' => trim((string)($cats[$idx] ?? 'Institution')),
                    'tab_title' => $cleanTitle,
                    'tab_sub' => trim((string)($subs[$idx] ?? '')),
                    'tagline' => trim((string)($taglines[$idx] ?? '')),
                    'heading' => trim((string)($headings[$idx] ?? $cleanTitle)),
                    'body' => trim((string)($bodies[$idx] ?? '')),
                ];
            }

            SiteSetting::updateOrCreate(
                ['key' => 'organizers_tabs_json'],
                ['value' => json_encode(array_values($tabs)), 'group' => 'about_organizer']
            );
        }

        return back()->with('success', 'Host Institution & Departments updated successfully.');
    }

    // CMS: Guidelines Settings
    public function guidelinesSettings()
    {
        $settings = SiteSetting::where('group', 'guidelines')->pluck('value', 'key')->all();
        return view('admin.guidelines.index', compact('settings'));
    }

    public function updateGuidelinesSettings(Request $request)
    {
        // Section titles & static fields
        if ($request->has('banner_publications_title')) SiteSetting::updateOrCreate(['key' => 'banner_publications_title'], ['value' => $request->banner_publications_title, 'group' => 'guidelines']);
        if ($request->has('abstract_tag')) SiteSetting::updateOrCreate(['key' => 'abstract_tag'], ['value' => $request->abstract_tag, 'group' => 'guidelines']);
        if ($request->has('abstract_title')) SiteSetting::updateOrCreate(['key' => 'abstract_title'], ['value' => $request->abstract_title, 'group' => 'guidelines']);
        if ($request->has('oral_title')) SiteSetting::updateOrCreate(['key' => 'oral_title'], ['value' => $request->oral_title, 'group' => 'guidelines']);
        if ($request->has('poster_title')) SiteSetting::updateOrCreate(['key' => 'poster_title'], ['value' => $request->poster_title, 'group' => 'guidelines']);
        if ($request->has('poster_dim_label')) SiteSetting::updateOrCreate(['key' => 'poster_dim_label'], ['value' => $request->poster_dim_label, 'group' => 'guidelines']);
        if ($request->has('poster_dim_val')) SiteSetting::updateOrCreate(['key' => 'poster_dim_val'], ['value' => $request->poster_dim_val, 'group' => 'guidelines']);
        if ($request->has('pub_title')) SiteSetting::updateOrCreate(['key' => 'pub_title'], ['value' => $request->pub_title, 'group' => 'guidelines']);
        if ($request->has('pub_tag')) SiteSetting::updateOrCreate(['key' => 'pub_tag'], ['value' => $request->pub_tag, 'group' => 'guidelines']);
        if ($request->has('pub_announce_title')) SiteSetting::updateOrCreate(['key' => 'pub_announce_title'], ['value' => $request->pub_announce_title, 'group' => 'guidelines']);
        if ($request->has('pub_note')) SiteSetting::updateOrCreate(['key' => 'pub_note'], ['value' => $request->pub_note, 'group' => 'guidelines']);
        if ($request->has('pub_desc')) SiteSetting::updateOrCreate(['key' => 'pub_desc'], ['value' => $request->pub_desc, 'group' => 'guidelines']);

        // 1. Abstract Bullet Items
        if ($request->has('abstract_items')) {
            SiteSetting::where('group', 'guidelines')->where('key', 'like', 'abstract\_item\_%')->delete();
            $items = $request->input('abstract_items', []);
            $count = 0;
            foreach ($items as $item) {
                if (!empty($item)) {
                    $count++;
                    SiteSetting::updateOrCreate(['key' => "abstract_item_{$count}"], ['value' => $item, 'group' => 'guidelines']);
                }
            }
            SiteSetting::updateOrCreate(['key' => 'abstract_count'], ['value' => $count, 'group' => 'guidelines']);
        }

        // 2. Oral Bullet Items
        if ($request->has('oral_items')) {
            SiteSetting::where('group', 'guidelines')->where('key', 'like', 'oral\_item\_%')->delete();
            $items = $request->input('oral_items', []);
            $count = 0;
            foreach ($items as $item) {
                if (!empty($item)) {
                    $count++;
                    SiteSetting::updateOrCreate(['key' => "oral_item_{$count}"], ['value' => $item, 'group' => 'guidelines']);
                }
            }
            SiteSetting::updateOrCreate(['key' => 'oral_count'], ['value' => $count, 'group' => 'guidelines']);
        }

        // 3. Poster Bullet Items
        if ($request->has('poster_items')) {
            SiteSetting::where('group', 'guidelines')->where('key', 'like', 'poster\_item\_%')->delete();
            $items = $request->input('poster_items', []);
            $count = 0;
            foreach ($items as $item) {
                if (!empty($item)) {
                    $count++;
                    SiteSetting::updateOrCreate(['key' => "poster_item_{$count}"], ['value' => $item, 'group' => 'guidelines']);
                }
            }
            SiteSetting::updateOrCreate(['key' => 'poster_count'], ['value' => $count, 'group' => 'guidelines']);
        }

        // 4. Scientific Publication Bullet Items & Settings
        if ($request->has('pub_tag')) SiteSetting::updateOrCreate(['key' => 'pub_tag'], ['value' => $request->pub_tag, 'group' => 'guidelines']);
        if ($request->has('pub_note')) SiteSetting::updateOrCreate(['key' => 'pub_note'], ['value' => $request->pub_note, 'group' => 'guidelines']);

        if ($request->has('pub_items') || $request->has('pub_items_submitted')) {
            SiteSetting::where('group', 'guidelines')->where('key', 'like', 'pub\_item\_%')->delete();
            $items = $request->input('pub_items', []);
            $links = $request->input('pub_item_links', []);
            $count = 0;
            foreach ($items as $idx => $item) {
                $itemText = trim((string) $item);
                $itemLink = trim((string) ($links[$idx] ?? ''));
                if ($itemText !== '' || $itemLink !== '') {
                    $count++;
                    SiteSetting::updateOrCreate(['key' => "pub_item_{$count}"], ['value' => $itemText, 'group' => 'guidelines']);
                    if ($itemLink !== '') {
                        SiteSetting::updateOrCreate(['key' => "pub_item_{$count}_link"], ['value' => $itemLink, 'group' => 'guidelines']);
                    }
                }
            }
            SiteSetting::updateOrCreate(['key' => 'pub_count'], ['value' => $count, 'group' => 'guidelines']);
        }

        if ($request->has('pub_titles')) {
            SiteSetting::where('group', 'guidelines')->where(function($q) {
                $q->where('key', 'like', 'pub\_%\_title')->orWhere('key', 'like', 'pub\_%\_desc');
            })->delete();
            $titles = $request->input('pub_titles', []);
            $descs = $request->input('pub_descs', []);
            $count = 0;
            foreach ($titles as $idx => $title) {
                if (!empty($title)) {
                    $count++;
                    SiteSetting::updateOrCreate(['key' => "pub_{$count}_title"], ['value' => $title, 'group' => 'guidelines']);
                    SiteSetting::updateOrCreate(['key' => "pub_{$count}_desc"], ['value' => $descs[$idx] ?? '', 'group' => 'guidelines']);
                }
            }
            SiteSetting::updateOrCreate(['key' => 'pub_count'], ['value' => $count, 'group' => 'guidelines']);
        }

        return back()->with('success', 'Guidelines updated successfully.');
    }

    // CMS: Programme Schedule Settings
    public function scheduleSettings()
    {
        $settings = SiteSetting::where('group', 'schedule')->pluck('value', 'key')->all();
        return view('admin.schedule.index', compact('settings'));
    }

    public function updateScheduleSettings(Request $request)
    {
        if ($request->has('sched_title')) SiteSetting::updateOrCreate(['key' => 'sched_title'], ['value' => $request->sched_title, 'group' => 'schedule']);
        if ($request->has('sched_sub')) SiteSetting::updateOrCreate(['key' => 'sched_sub'], ['value' => $request->sched_sub, 'group' => 'schedule']);
        if ($request->has('sched_day1_title')) SiteSetting::updateOrCreate(['key' => 'sched_day1_title'], ['value' => $request->sched_day1_title, 'group' => 'schedule']);
        if ($request->has('sched_day1_time')) SiteSetting::updateOrCreate(['key' => 'sched_day1_time'], ['value' => $request->sched_day1_time, 'group' => 'schedule']);
        if ($request->has('sched_day2_title')) SiteSetting::updateOrCreate(['key' => 'sched_day2_title'], ['value' => $request->sched_day2_title, 'group' => 'schedule']);
        if ($request->has('sched_day2_time')) SiteSetting::updateOrCreate(['key' => 'sched_day2_time'], ['value' => $request->sched_day2_time, 'group' => 'schedule']);
        if ($request->has('sched_tracks_title')) SiteSetting::updateOrCreate(['key' => 'sched_tracks_title'], ['value' => $request->sched_tracks_title, 'group' => 'schedule']);
        if ($request->has('sched_tracks_sub')) SiteSetting::updateOrCreate(['key' => 'sched_tracks_sub'], ['value' => $request->sched_tracks_sub, 'group' => 'schedule']);

        // Day 1 Rows
        if ($request->has('day1_titles')) {
            SiteSetting::where('group', 'schedule')->where('key', 'like', 'day1\_%\_%')->delete();
            $times = $request->input('day1_times', []);
            $titles = $request->input('day1_titles', []);
            $badges = $request->input('day1_badges', []);
            $icons = $request->input('day1_icons', []);
            $count = 0;
            foreach ($titles as $idx => $title) {
                if (!empty($title)) {
                    $count++;
                    SiteSetting::updateOrCreate(['key' => "day1_{$count}_time"], ['value' => $times[$idx] ?? '', 'group' => 'schedule']);
                    SiteSetting::updateOrCreate(['key' => "day1_{$count}_title"], ['value' => $title, 'group' => 'schedule']);
                    SiteSetting::updateOrCreate(['key' => "day1_{$count}_badge"], ['value' => $badges[$idx] ?? '', 'group' => 'schedule']);
                    SiteSetting::updateOrCreate(['key' => "day1_{$count}_icon"], ['value' => $icons[$idx] ?? 'fa-clock', 'group' => 'schedule']);
                }
            }
            SiteSetting::updateOrCreate(['key' => 'day1_count'], ['value' => $count, 'group' => 'schedule']);
        }

        // Day 2 Rows
        if ($request->has('day2_titles')) {
            SiteSetting::where('group', 'schedule')->where('key', 'like', 'day2\_%\_%')->delete();
            $times = $request->input('day2_times', []);
            $titles = $request->input('day2_titles', []);
            $badges = $request->input('day2_badges', []);
            $icons = $request->input('day2_icons', []);
            $count = 0;
            foreach ($titles as $idx => $title) {
                if (!empty($title)) {
                    $count++;
                    SiteSetting::updateOrCreate(['key' => "day2_{$count}_time"], ['value' => $times[$idx] ?? '', 'group' => 'schedule']);
                    SiteSetting::updateOrCreate(['key' => "day2_{$count}_title"], ['value' => $title, 'group' => 'schedule']);
                    SiteSetting::updateOrCreate(['key' => "day2_{$count}_badge"], ['value' => $badges[$idx] ?? '', 'group' => 'schedule']);
                    SiteSetting::updateOrCreate(['key' => "day2_{$count}_icon"], ['value' => $icons[$idx] ?? 'fa-clock', 'group' => 'schedule']);
                }
            }
            SiteSetting::updateOrCreate(['key' => 'day2_count'], ['value' => $count, 'group' => 'schedule']);
        }

        // Tracks Rows
        if ($request->has('track_names')) {
            SiteSetting::where('group', 'schedule')->where('key', 'like', 'track\_%\_%')->delete();
            $names = $request->input('track_names', []);
            $topics = $request->input('track_topics', []);
            $colors = $request->input('track_colors', []);
            $adjudicators = $request->input('track_adjudicators', []);
            $staffs = $request->input('track_staffs', []);
            $count = 0;
            foreach ($names as $idx => $name) {
                if (!empty($name)) {
                    $count++;
                    SiteSetting::updateOrCreate(['key' => "track_{$count}_name"], ['value' => $name, 'group' => 'schedule']);
                    SiteSetting::updateOrCreate(['key' => "track_{$count}_topic"], ['value' => $topics[$idx] ?? '', 'group' => 'schedule']);
                    SiteSetting::updateOrCreate(['key' => "track_{$count}_color"], ['value' => $colors[$idx] ?? '#009688', 'group' => 'schedule']);
                    if (isset($adjudicators[$idx])) {
                        SiteSetting::updateOrCreate(['key' => "track_{$count}_adjudicator"], ['value' => $adjudicators[$idx], 'group' => 'schedule']);
                    }
                    if (isset($staffs[$idx])) {
                        SiteSetting::updateOrCreate(['key' => "track_{$count}_staff"], ['value' => $staffs[$idx], 'group' => 'schedule']);
                    }
                }
            }
            SiteSetting::updateOrCreate(['key' => 'track_count'], ['value' => $count, 'group' => 'schedule']);
        }

        return back()->with('success', 'Programme Schedule settings updated successfully.');
    }

    // CMS: Conference Section Settings
    public function conferenceSettings()
    {
        $settings = SiteSetting::whereIn('group', ['conference', 'objectives', 'participants'])->get()->groupBy('group');
        return view('admin.conference.index', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        $data = $request->except('_token');
        $groupMap = [
            'contact_email' => 'contact',
            'contact_whatsapp_link' => 'contact',
            'contact_whatsapp_title' => 'contact',
            'contact_whatsapp_show' => 'contact',
            'venue_high_title' => 'venue_highlights',
            'venue_high_img1' => 'venue_highlights',
            'venue_high_img2' => 'venue_highlights',
            'venue_high_img3' => 'venue_highlights',
            'venue_high_map' => 'venue_highlights',
            'venue_high_live_tracking' => 'venue_highlights',
        ];
        foreach ($data as $key => $value) {
            if ($request->hasFile($key)) {
                $oldVal = SiteSetting::where('key', $key)->value('value');
                $value = $this->safeUploadImage($request->file($key), 'settings');
                if ($oldVal && $oldVal !== $value) {
                    $this->deleteStoredFile($oldVal);
                }
            } elseif ($value === null && SiteSetting::where('key', $key)->value('type') === 'image') {
                continue;
            }
            $payload = ['value' => $value];
            if (isset($groupMap[$key])) {
                $payload['group'] = $groupMap[$key];
            } elseif (str_starts_with($key, 'footer_')) {
                $payload['group'] = 'footer';
            }
            SiteSetting::updateOrCreate(
                ['key' => $key],
                $payload
            );
        }
        return back()->with('success', 'Settings updated successfully.');
    }

    // CMS: Pillars Settings
    public function pillarsSettings()
    {
        $settings = SiteSetting::whereIn('group', ['pillars'])->get()->groupBy('group');
        return view('admin.pillars.index', compact('settings'));
    }

    // CMS: Registration Page Settings (Unified into Registration CMS)
    public function registrationSettings()
    {
        $fees = RegistrationFee::orderBy('sort_order')->get();
        $addons = \App\Models\Addon::all();
        $registrationFields = \App\Models\RegistrationField::where('name', '!=', 'interested_in')->orderBy('sort_order')->get();
        return view('admin.fees.index', compact('fees', 'addons', 'registrationFields'));
    }

    public function storeRegistrationField(Request $request)
    {
        $data = $request->validate([
            'label' => 'required|string|max:120',
            'name' => 'nullable|string|max:80',
            'type' => 'required|string|in:text,email,tel,number,select,textarea,date',
            'placeholder' => 'nullable|string|max:255',
            'grid_column' => 'required|string|max:30',
            'options_text' => 'nullable|string',
            'sort_order' => 'integer',
        ]);

        $rawName = trim((string) ($data['name'] ?? ''));
        $slug = \Illuminate\Support\Str::slug($rawName !== '' ? $rawName : $data['label'], '_');
        if ($slug === '' || $slug === 'interested_in') {
            $slug = 'custom_field_' . time();
        }
        $baseSlug = $slug;
        $counter = 2;
        while (\App\Models\RegistrationField::where('name', $slug)->exists()) {
            $slug = $baseSlug . '_' . $counter++;
        }

        $options = null;
        if ($data['type'] === 'select' && !empty($data['options_text'])) {
            $options = array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/', $data['options_text'])), 'strlen'));
        }

        \App\Models\RegistrationField::create([
            'name' => $slug,
            'label' => $data['label'],
            'type' => $data['type'],
            'placeholder' => $data['placeholder'] ?? $data['label'],
            'is_required' => $request->has('is_required'),
            'options' => $options,
            'grid_column' => $data['grid_column'],
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        return back()->with('success', 'Registration form field added successfully.');
    }

    public function updateRegistrationField(Request $request, $id)
    {
        $field = \App\Models\RegistrationField::findOrFail($id);
        $data = $request->validate([
            'label' => 'required|string|max:120',
            'type' => 'required|string|in:text,email,tel,number,select,textarea,date',
            'placeholder' => 'nullable|string|max:255',
            'grid_column' => 'required|string|max:30',
            'options_text' => 'nullable|string',
            'sort_order' => 'integer',
        ]);

        $options = null;
        if ($data['type'] === 'select' && !empty($data['options_text'])) {
            $options = array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/', $data['options_text'])), 'strlen'));
        }

        $field->update([
            'label' => $data['label'],
            'type' => $data['type'],
            'placeholder' => $data['placeholder'] ?? $data['label'],
            'is_required' => $request->has('is_required'),
            'options' => $options,
            'grid_column' => $data['grid_column'],
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        return back()->with('success', 'Registration form field updated successfully.');
    }

    public function deleteRegistrationField($id)
    {
        \App\Models\RegistrationField::findOrFail($id)->delete();
        return back()->with('success', 'Registration form field deleted.');
    }

    public function updateRegistrationSettings(Request $request)
    {
        $bannerFields = ['banner_registration_title'];
        foreach ($bannerFields as $bKey) {
            if ($request->has($bKey)) {
                SiteSetting::updateOrCreate(['key' => $bKey], ['value' => $request->input($bKey), 'group' => 'page_banners']);
            }
        }
        if ($request->boolean('remove_banner_registration_image')) {
            $oldBanner = SiteSetting::where('key', 'banner_registration_image')->value('value');
            if ($oldBanner) {
                $this->deleteStoredFile($oldBanner);
            }
            SiteSetting::where('key', 'banner_registration_image')->delete();
        }
        if ($request->hasFile('banner_registration_image')) {
            $oldBanner = SiteSetting::where('key', 'banner_registration_image')->value('value');
            $bannerPath = $this->safeUploadImage($request->file('banner_registration_image'), 'settings');
            SiteSetting::updateOrCreate(['key' => 'banner_registration_image'], ['value' => $bannerPath, 'group' => 'page_banners']);
            if ($oldBanner && $oldBanner !== $bannerPath) {
                $this->deleteStoredFile($oldBanner);
            }
        }

        if ($request->hasFile('reg_qr_image')) {
            $oldQr = SiteSetting::where('key', 'reg_qr_image')->value('value');
            $qrPath = $this->safeUploadImage($request->file('reg_qr_image'), 'settings');
            SiteSetting::updateOrCreate(['key' => 'reg_qr_image'], ['value' => $qrPath, 'group' => 'registration']);
            if ($oldQr && $oldQr !== $qrPath) {
                $this->deleteStoredFile($oldQr);
            }
        }

        $regScalarKeys = [
            'reg_section_title', 'reg_section_sub', 'reg_popular_badge', 'reg_tier_included_note',
            'reg_proc_title', 'reg_proc_sub', 'reg_proc_heading', 'reg_page_notice',
            'reg_type_label', 'reg_type_opt1_label', 'reg_type_opt2_label', 'reg_type_opt3_label',
            'reg_pres_type_label', 'reg_pres_track_label', 'reg_abstract_label', 'reg_abstract_btn_label', 'reg_abstract_hint', 'reg_prize_select_label',
            'reg_eligibility_label', 'reg_eligibility_sub', 'reg_eligibility_btn_text', 'reg_eligibility_hint',
            'reg_category_title', 'reg_category_subtitle',
            'reg_qr_heading', 'reg_qr_link_label', 'reg_qr_link_url',
            'reg_pay_verify_title', 'reg_pay_verify_sub', 'reg_txn_label', 'reg_txn_placeholder',
            'reg_receipt_label', 'reg_receipt_sub', 'reg_receipt_btn_text', 'reg_receipt_hint',
            'reg_consent_text', 'reg_submit_btn_text',
            'reg_notes_title', 'reg_notes_items',
        ];
        foreach ($regScalarKeys as $rKey) {
            if ($request->has($rKey)) {
                SiteSetting::updateOrCreate(['key' => $rKey], ['value' => $request->input($rKey), 'group' => 'registration']);
            }
        }

        if ($request->has('reg_tier_features') || $request->has('reg_tier_features_submitted')) {
            $featArr = array_values(array_filter(array_map('trim', $request->input('reg_tier_features', [])), 'strlen'));
            SiteSetting::updateOrCreate(
                ['key' => 'reg_tier_features_json'],
                ['value' => json_encode($featArr), 'group' => 'registration']
            );
            SiteSetting::updateOrCreate(
                ['key' => 'reg_tier_included_note'],
                ['value' => $featArr[0] ?? '', 'group' => 'registration']
            );
        }

        if ($request->has('reg_type_options_submitted')) {
            $labels = $request->input('reg_type_opt_labels', []);
            $flows = $request->input('reg_type_opt_flows', []);
            $values = $request->input('reg_type_opt_values', []);
            $typeOpts = [];
            foreach ($labels as $idx => $lbl) {
                $lblClean = trim((string) $lbl);
                if ($lblClean === '') continue;
                $flow = trim((string) ($flows[$idx] ?? 'none'));
                $val = trim((string) ($values[$idx] ?? ''));
                if ($val === '') {
                    $val = $flow === 'presentation' ? 'Presentation' : ($flow === 'prizes' ? 'Distinguished Prizes' : $lblClean);
                }
                $typeOpts[] = [
                    'label' => $lblClean,
                    'value' => $val,
                    'flow' => in_array($flow, ['none', 'presentation', 'prizes'], true) ? $flow : 'none',
                ];
            }
            SiteSetting::updateOrCreate(
                ['key' => 'reg_type_options_json'],
                ['value' => json_encode($typeOpts), 'group' => 'registration']
            );
        }

        if ($request->has('reg_upload_boxes_submitted')) {
            $uTitles = $request->input('reg_upload_titles', []);
            $uSubs = $request->input('reg_upload_subs', []);
            $uPrompts = $request->input('reg_upload_prompts', []);
            $uHints = $request->input('reg_upload_hints', []);
            $uKeys = $request->input('reg_upload_keys', []);
            $uReqs = $request->input('reg_upload_reqs', []);
            $uploadBoxes = [];
            foreach ($uTitles as $idx => $uTitle) {
                $tClean = trim((string) $uTitle);
                if ($tClean === '') continue;
                $uploadBoxes[] = [
                    'key' => trim((string) ($uKeys[$idx] ?? '')) ?: ('custom_upload_' . ($idx + 1)),
                    'title' => $tClean,
                    'sub' => trim((string) ($uSubs[$idx] ?? '')),
                    'prompt' => trim((string) ($uPrompts[$idx] ?? 'Click to Upload File')),
                    'hint' => trim((string) ($uHints[$idx] ?? 'Supported formats: JPG, PNG, PDF (Max size: 5MB)')),
                    'required' => ((string) ($uReqs[$idx] ?? '0')) === '1',
                ];
            }
            SiteSetting::updateOrCreate(
                ['key' => 'reg_upload_boxes_json'],
                ['value' => json_encode($uploadBoxes), 'group' => 'registration']
            );
        }

        if ($request->has('reg_notes_list') || $request->has('reg_notes_submitted')) {
            $notesArr = array_values(array_filter(array_map('trim', $request->input('reg_notes_list', [])), 'strlen'));
            SiteSetting::updateOrCreate(
                ['key' => 'reg_notes_items'],
                ['value' => implode("\n", $notesArr), 'group' => 'registration']
            );
        }

        if ($request->has('reg_steps') || $request->has('reg_steps_submitted')) {
            SiteSetting::where('group', 'registration')->where('key', 'like', 'reg\_step\_%')->delete();
            $steps = array_values(array_filter(array_map('trim', $request->input('reg_steps', [])), 'strlen'));
            $count = 0;
            foreach ($steps as $step) {
                $count++;
                SiteSetting::updateOrCreate(['key' => "reg_step_{$count}"], ['value' => $step, 'group' => 'registration']);
            }
            SiteSetting::updateOrCreate(['key' => 'reg_step_count'], ['value' => $count, 'group' => 'registration']);
        }

        return back()->with('success', 'Registration page settings updated successfully.');
    }

    // CMS: Interest Options
    public function storeInterestOption(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'sort_order' => 'integer'
        ]);
        \App\Models\InterestOption::create($data);
        return back()->with('success', 'Option created successfully.');
    }

    public function deleteInterestOption($id)
    {
        \App\Models\InterestOption::findOrFail($id)->delete();
        return back()->with('success', 'Option deleted successfully.');
    }

    // CMS: Programs & Themes (Scientific Tracks & Thrust Areas)
    public function programsSettings()
    {
        $settings = SiteSetting::whereIn('group', ['tracks_page', 'workshop', 'thrust_areas'])->pluck('value', 'key')->toArray();
        $tracks = \App\Models\Track::orderBy('sort_order')->get();
        $references = isset($settings['tracks_references_json']) ? json_decode($settings['tracks_references_json'], true) : [];
        return view('admin.programs.index', compact('settings', 'tracks', 'references'));
    }

    public function updateProgramsSettings(Request $request)
    {
        $keys = [
            'tracks_banner_title',
            'tracks_banner_subtitle',
            'tracks_section_badge',
            'tracks_section_title',
            'tracks_section_desc',
            'tracks_references_title'
        ];

        foreach ($keys as $key) {
            if ($request->has($key)) {
                SiteSetting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $request->input($key), 'group' => 'tracks_page']
                );
            }
        }

        // Handle dynamic references
        if ($request->has('references_list') || $request->has('references_submitted')) {
            $rawRefs = $request->input('references_list', []);
            $cleanRefs = array_values(array_filter(array_map('trim', (array)$rawRefs), fn($r) => !empty($r)));
            SiteSetting::updateOrCreate(
                ['key' => 'tracks_references_json'],
                ['value' => json_encode($cleanRefs), 'group' => 'tracks_page']
            );
        }

        return back()->with('success', 'Scientific Tracks & Themes content updated successfully.');
    }

    public function storeTrack(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'badge' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'sort_order' => 'integer',
            'bullet_points' => 'nullable|array'
        ]);

        // Filter out empty bullet points
        if (isset($data['bullet_points'])) {
            $data['bullet_points'] = array_filter($data['bullet_points'], fn($val) => !empty(trim($val)));
            $data['bullet_points'] = array_values($data['bullet_points']);
        } else {
            $data['bullet_points'] = [];
        }

        \App\Models\Track::create($data);
        return back()->with('success', 'Track created successfully.');
    }

    public function updateTrack(Request $request, $id)
    {
        $track = \App\Models\Track::findOrFail($id);
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'badge' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'sort_order' => 'integer',
            'bullet_points' => 'nullable|array'
        ]);

        if (isset($data['bullet_points'])) {
            $data['bullet_points'] = array_filter($data['bullet_points'], fn($val) => !empty(trim($val)));
            $data['bullet_points'] = array_values($data['bullet_points']);
        } else {
            $data['bullet_points'] = [];
        }

        $track->update($data);
        return back()->with('success', 'Track updated successfully.');
    }

    public function destroyTrack($id)
    {
        \App\Models\Track::findOrFail($id)->delete();
        return back()->with('success', 'Track deleted successfully.');
    }

    // CMS: Abstracts & Awards
    public function abstractsAwards()
    {
        $settings = SiteSetting::whereIn('group', ['abstract', 'awards'])->get()->groupBy('group');
        return view('admin.settings.abstracts_awards', compact('settings'));
    }

    public function updateAbstractsAwards(Request $request)
    {
        $data = $request->except('_token');
        foreach ($data as $key => $value) {
            // Handle image uploads if present
            if (str_ends_with($key, '_file')) {
                if ($request->hasFile($key)) {
                    $originalKey = str_replace('_file', '', $key);
                    $oldVal = SiteSetting::where('key', $originalKey)->value('value');
                    $path = $this->safeUploadImage($request->file($key), 'settings');
                    SiteSetting::where('key', $originalKey)->update(['value' => $path]);
                    if ($oldVal && $oldVal !== $path) {
                        $this->deleteStoredFile($oldVal);
                    }
                }
                continue;
            }
            SiteSetting::where('key', $key)->update(['value' => $value]);
        }
        return back()->with('success', 'Abstracts & Prizes settings updated successfully.');
    }

    // CMS: Venue Highlights
    public function venueHighlights()
    {
        $settings = SiteSetting::where('group', 'venue_highlights')->get()->groupBy('group');
        return view('admin.settings.venue_highlights', compact('settings'));
    }

    // CMS: Venue
    public function venueSettings()
    {
        $settings = SiteSetting::where('group', 'venue')->get()->groupBy('group');
        return view('admin.settings.venue', compact('settings'));
    }

    public function updateVenueSettings(Request $request)
    {
        $data = $request->except('_token');
        foreach ($data as $key => $value) {
            if (str_ends_with($key, '_file')) {
                if ($request->hasFile($key)) {
                    $originalKey = str_replace('_file', '', $key);
                    $oldVal = SiteSetting::where('key', $originalKey)->value('value');
                    $path = $this->safeUploadImage($request->file($key), 'venue');
                    SiteSetting::updateOrCreate(
                        ['key' => $originalKey, 'group' => 'venue'],
                        ['value' => $path]
                    );
                    if ($oldVal && $oldVal !== $path) {
                        $this->deleteStoredFile($oldVal);
                    }
                }
                continue;
            }
            SiteSetting::updateOrCreate(
                ['key' => $key, 'group' => 'venue'],
                ['value' => $value]
            );
        }
        return back()->with('success', 'Venue settings updated successfully.');
    }

    // CMS: Important Deadlines Management
    public function deadlines()
    {
        $settings = SiteSetting::where('group', 'deadlines')->pluck('value', 'key')->toArray();
        $deadlines = Deadline::orderBy('sort_order')->get();
        return view('admin.deadlines.index', compact('settings', 'deadlines'));
    }

    public function updateDeadlinesHeaderSettings(Request $request)
    {
        $keys = ['deadlines_badge', 'deadlines_title', 'deadlines_subtitle'];
        foreach ($keys as $key) {
            if ($request->has($key)) {
                SiteSetting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $request->input($key), 'group' => 'deadlines']
                );
            }
        }
        return back()->with('success', 'Deadlines header settings updated successfully.');
    }

    public function storeDeadline(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $maxOrder = Deadline::max('sort_order') ?? 0;
        
        Deadline::create([
            'phase' => $request->input('phase', 'PHASE ' . sprintf('%02d', $maxOrder + 1)),
            'title' => $request->input('title'),
            'date_text' => $request->input('date_text', 'TBA'),
            'deadline_date' => $request->input('deadline_date') ? $request->input('deadline_date') : null,
            'description' => $request->input('description'),
            'icon' => $request->input('icon', 'fa-solid fa-file-arrow-up'),
            'tag_label' => $request->input('tag_label'),
            'tag_icon' => $request->input('tag_icon', 'fa-solid fa-circle-dot'),
            'color_theme' => $request->input('color_theme', 'teal'),
            'sort_order' => $request->input('sort_order', $maxOrder + 1),
            'is_active' => $request->has('is_active') ? (bool)$request->is_active : true,
        ]);

        return back()->with('success', 'Deadline card created successfully.');
    }

    public function updateDeadline(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $deadline = Deadline::findOrFail($id);

        $deadline->update([
            'phase' => $request->input('phase', $deadline->phase),
            'title' => $request->input('title'),
            'date_text' => $request->input('date_text', $deadline->date_text),
            'deadline_date' => $request->input('deadline_date') ? $request->input('deadline_date') : $deadline->deadline_date,
            'description' => $request->input('description'),
            'icon' => $request->input('icon', $deadline->icon),
            'tag_label' => $request->input('tag_label'),
            'tag_icon' => $request->input('tag_icon', $deadline->tag_icon),
            'color_theme' => $request->input('color_theme', $deadline->color_theme),
            'sort_order' => $request->input('sort_order', $deadline->sort_order),
            'is_active' => $request->has('is_active') ? (bool)$request->is_active : false,
        ]);

        return back()->with('success', 'Deadline card updated successfully.');
    }

    public function deleteDeadline($id)
    {
        Deadline::findOrFail($id)->delete();
        return back()->with('success', 'Deadline card deleted successfully.');
    }

    public function reorderDeadlines(Request $request)
    {
        $request->validate(['order' => 'required|array']);
        foreach ($request->order as $index => $id) {
            Deadline::where('id', $id)->update(['sort_order' => $index + 1]);
        }
        return response()->json(['success' => true]);
    }

    // CMS: Addons
    public function addons()
    {
        $addons = Addon::all();
        return view('admin.addons.index', compact('addons'));
    }

    public function storeAddon(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'badge_text' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'boolean'
        ]);
        $data['is_active'] = $request->has('is_active');
        Addon::create($data);
        return back()->with('success', 'Add-on created successfully.');
    }

    public function updateAddon(Request $request, $id)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'badge_text' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'boolean'
        ]);
        $data['is_active'] = $request->has('is_active');
        Addon::findOrFail($id)->update($data);
        return back()->with('success', 'Add-on updated successfully.');
    }

    public function deleteAddon($id)
    {
        Addon::findOrFail($id)->delete();
        return back()->with('success', 'Add-on deleted successfully.');
    }

    // CMS: Policies
    public function policies()
    {
        $policies = Policy::orderBy('sort_order')->get();
        return view('admin.policies.index', compact('policies'));
    }

    public function storePolicy(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content_html' => 'required|string',
            'sort_order' => 'integer',
            'is_active' => 'boolean'
        ]);
        $data['is_active'] = $request->has('is_active');
        Policy::create($data);
        return back()->with('success', 'Policy created successfully.');
    }

    public function updatePolicy(Request $request, $id)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content_html' => 'required|string',
            'sort_order' => 'integer',
            'is_active' => 'boolean'
        ]);
        $data['is_active'] = $request->has('is_active');
        Policy::findOrFail($id)->update($data);
        return back()->with('success', 'Policy updated successfully.');
    }

    public function deletePolicy($id)
    {
        Policy::findOrFail($id)->delete();
        return back()->with('success', 'Policy deleted successfully.');
    }

    public function submitPaperSettings()
    {
        $settings = SiteSetting::where('group', 'submit_paper')->get();
        return view('admin.settings.submit_paper', compact('settings'));
    }

    public function updateSubmitPaperSettings(Request $request)
    {
        $settings = $request->except(['_token']);
        foreach ($settings as $key => $value) {
            if ($request->hasFile($key)) {
                $oldVal = SiteSetting::where('key', $key)->value('value');
                $value = $this->safeUploadImage($request->file($key), 'settings');
                if ($oldVal && $oldVal !== $value) {
                    $this->deleteStoredFile($oldVal);
                }
            } elseif ($value === null && SiteSetting::where('key', $key)->value('type') === 'image') {
                continue;
            } elseif ($value === null && SiteSetting::where('key', $key)->value('type') === 'file') {
                continue;
            }
            SiteSetting::where('key', $key)->update(['value' => $value]);
        }
        return back()->with('success', 'Submit Paper settings updated successfully.');
    }

    // CMS: Page Banners
    public function pageBanners()
    {
        $settings = \App\Models\SiteSetting::where('group', 'page_banners')->get();
        // Group by page prefix, e.g., 'banner_registration_title' -> 'registration'
        $groupedSettings = [];
        foreach ($settings as $setting) {
            $parts = explode('_', $setting->key);
            if (count($parts) >= 3) {
                // banner_{page}_type
                $type = array_pop($parts); // title or image
                array_shift($parts); // remove 'banner'
                $page = implode('_', $parts); // e.g., registration, plenary_speakers
                $groupedSettings[$page][$type] = $setting;
            }
        }
        return view('admin.settings.page_banners', compact('groupedSettings'));
    }

    public function updatePageBanners(Request $request)
    {
        $settings = $request->except(['_token']);
        foreach ($settings as $key => $value) {
            if ($request->hasFile($key)) {
                $oldVal = SiteSetting::where('key', $key)->value('value');
                $value = $this->safeUploadImage($request->file($key), 'settings');
                if ($oldVal && $oldVal !== $value) {
                    $this->deleteStoredFile($oldVal);
                }
            } elseif ($value === null && SiteSetting::where('key', $key)->value('type') === 'image') {
                continue;
            }
            SiteSetting::where('key', $key)->update(['value' => $value]);
        }
        return back()->with('success', 'Page Banners updated successfully.');
    }

    // --- Submit Paper Form Builder ---
    public function submitPaperFormFields()
    {
        $fields = \App\Models\SubmitPaperField::orderBy('sort_order')->get();
        return view('admin.submit_paper_fields.index', compact('fields'));
    }

    public function storeSubmitPaperFormField(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:submit_paper_fields,name',
            'label' => 'required|string|max:255',
            'type' => 'required|string',
            'placeholder' => 'nullable|string',
            'grid_column' => 'required|string',
            'sort_order' => 'integer',
            'options' => 'nullable|string', 
        ]);
        
        $data['is_required'] = $request->has('is_required');
        
        if (!empty($data['options'])) {
            $data['options'] = array_map('trim', explode(',', $data['options']));
        } else {
            $data['options'] = null;
        }

        \App\Models\SubmitPaperField::create($data);
        return back()->with('success', 'Field added successfully.');
    }

    public function updateSubmitPaperFormField(Request $request, $id)
    {
        $field = \App\Models\SubmitPaperField::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:submit_paper_fields,name,' . $id,
            'label' => 'required|string|max:255',
            'type' => 'required|string',
            'placeholder' => 'nullable|string',
            'grid_column' => 'required|string',
            'sort_order' => 'integer',
            'options' => 'nullable|string',
        ]);
        
        $data['is_required'] = $request->has('is_required');

        if (!empty($data['options'])) {
            $data['options'] = array_map('trim', explode(',', $data['options']));
        } else {
            $data['options'] = null;
        }

        $field->update($data);
        return back()->with('success', 'Field updated successfully.');
    }

    public function destroySubmitPaperFormField($id)
    {
        \App\Models\SubmitPaperField::findOrFail($id)->delete();
        return back()->with('success', 'Field deleted successfully.');
    }

    // --- Speakers CMS ---

    public function speakers(Request $request)
    {
        $type = $request->query('type', 'keynote'); // Default to keynote
        $speakers = \App\Models\Speaker::where('type', $type)->orderBy('sort_order')->get();
        return view('admin.speakers.index', compact('speakers', 'type'));
    }

    public function storeSpeaker(Request $request)
    {
        $data = $request->validate([
            'type' => 'required|string|in:keynote,distinguished,pre_conference',
            'name' => 'required|string|max:255',
            'h_index' => 'nullable|string|max:50',
            'university' => 'nullable|string',
            'country' => 'nullable|string|max:255',
            'title' => 'nullable|string',
            'field' => 'nullable|string',
            'sort_order' => 'required|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        if (empty($data['country'])) {
            $data['country'] = 'India';
        }
        if (empty($data['university'])) {
            $data['university'] = '-';
        }

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->safeUploadImage($request->file('image'), 'speakers');
        } else {
            $data['image_path'] = null;
        }

        \App\Models\Speaker::create($data);
        return back()->with('success', 'Speaker added successfully.');
    }

    public function updateSpeaker(Request $request, $id)
    {
        $speaker = \App\Models\Speaker::findOrFail($id);
        
        $data = $request->validate([
            'type' => 'required|string|in:keynote,distinguished,pre_conference',
            'name' => 'required|string|max:255',
            'h_index' => 'nullable|string|max:50',
            'university' => 'nullable|string',
            'country' => 'nullable|string|max:255',
            'title' => 'nullable|string',
            'field' => 'nullable|string',
            'sort_order' => 'required|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        if (empty($data['country'])) {
            $data['country'] = 'India';
        }
        if (empty($data['university'])) {
            $data['university'] = '-';
        }

        if ($request->hasFile('image')) {
            $oldImage = $speaker->image_path;
            $data['image_path'] = $this->safeUploadImage($request->file('image'), 'speakers');
            if ($oldImage && $oldImage !== $data['image_path']) {
                $this->deleteStoredFile($oldImage);
            }
        }

        $speaker->update($data);
        return back()->with('success', 'Speaker updated successfully.');
    }

    public function destroySpeaker($id)
    {
        $speaker = \App\Models\Speaker::findOrFail($id);
        $this->deleteStoredFile($speaker->image_path);
        $speaker->delete();
        return back()->with('success', 'Speaker deleted successfully.');
    }

    // --- Topics CMS ---

    public function topics(Request $request)
    {
        $column = $request->query('column', 1);
        $topics = \App\Models\Topic::where('column_number', $column)->orderBy('sort_order')->get();
        $settings = \App\Models\SiteSetting::where('group', 'topics')->get()->groupBy('group');
        return view('admin.topics.index', compact('topics', 'column', 'settings'));
    }

    public function updateTopicsSettings(Request $request)
    {
        $data = $request->except('_token');
        foreach ($data as $key => $value) {
            if (str_ends_with($key, '_file')) {
                if ($request->hasFile($key)) {
                    $originalKey = str_replace('_file', '', $key);
                    $oldVal = \App\Models\SiteSetting::where('key', $originalKey)->value('value');
                    $path = $this->safeUploadImage($request->file($key), 'settings');
                    \App\Models\SiteSetting::updateOrCreate(['key' => $originalKey, 'group' => 'topics'], ['value' => $path]);
                    if ($oldVal && $oldVal !== $path) {
                        $this->deleteStoredFile($oldVal);
                    }
                }
                continue;
            }
            \App\Models\SiteSetting::updateOrCreate(['key' => $key, 'group' => 'topics'], ['value' => $value]);
        }
        return back()->with('success', 'Topic settings updated successfully.');
    }

    public function storeTopic(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'column_number' => 'required|integer|in:1,2,3',
            'sort_order' => 'required|integer',
        ]);

        \App\Models\Topic::create($data);
        return back()->with('success', 'Topic added successfully.');
    }

    public function updateTopic(Request $request, $id)
    {
        $topic = \App\Models\Topic::findOrFail($id);
        
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'column_number' => 'required|integer|in:1,2,3',
            'sort_order' => 'required|integer',
        ]);

        $topic->update($data);
        return back()->with('success', 'Topic updated successfully.');
    }

    public function destroyTopic($id)
    {
        $topic = \App\Models\Topic::findOrFail($id);
        $topic->delete();
        return back()->with('success', 'Topic deleted successfully.');
    }

    // --- Highlights CMS ---

    public function highlights(Request $request)
    {
        $column = $request->query('column', 1);
        $highlights = \App\Models\Highlight::where('column_number', $column)->orderBy('sort_order')->get();
        $settings = \App\Models\SiteSetting::where('group', 'highlights')->pluck('value', 'key')->all();
        return view('admin.highlights.index', compact('highlights', 'column', 'settings'));
    }

    public function updateHighlightsSettings(Request $request)
    {
        $data = $request->except('_token');
        foreach ($data as $key => $value) {
            if (str_ends_with($key, '_file')) {
                if ($request->hasFile($key)) {
                    $originalKey = str_replace('_file', '', $key);
                    $oldVal = \App\Models\SiteSetting::where('key', $originalKey)->value('value');
                    $path = $this->safeUploadImage($request->file($key), 'settings');
                    \App\Models\SiteSetting::updateOrCreate(['key' => $originalKey], ['value' => $path, 'group' => 'highlights']);
                    if ($oldVal && $oldVal !== $path) {
                        $this->deleteStoredFile($oldVal);
                    }
                }
                continue;
            }
            \App\Models\SiteSetting::updateOrCreate(['key' => $key], ['value' => $value, 'group' => 'highlights']);
        }
        return back()->with('success', 'Highlight settings updated successfully.');
    }

    public function storeHighlight(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'column_number' => 'required|integer|in:1,2,3',
            'sort_order' => 'required|integer',
        ]);

        \App\Models\Highlight::create($data);
        return back()->with('success', 'Highlight added successfully.');
    }

    public function updateHighlight(Request $request, $id)
    {
        $topic = \App\Models\Highlight::findOrFail($id);
        
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'column_number' => 'required|integer|in:1,2,3',
            'sort_order' => 'required|integer',
        ]);

        $topic->update($data);
        return back()->with('success', 'Highlight updated successfully.');
    }

    public function destroyHighlight($id)
    {
        $topic = \App\Models\Highlight::findOrFail($id);
        $topic->delete();
        return back()->with('success', 'Highlight deleted successfully.');
    }

    // --- Committee CMS ---

    public function committee(Request $request)
    {
        $currentTab = $request->query('tab', 'all');
        $category = $request->query('category', 'leadership');

        $leadership = \App\Models\CommitteeMember::where('category', 'leadership')->orderBy('sort_order')->get()->groupBy('subcategory');
        $organizing = \App\Models\CommitteeMember::where('category', 'organizing_committee')->orderBy('sort_order')->get();
        $advisory = \App\Models\CommitteeMember::where('category', 'advisory_committee')->orderBy('sort_order')->get();
        $allMembers = \App\Models\CommitteeMember::orderBy('category')->orderBy('sort_order')->get();

        $settings = \App\Models\SiteSetting::where('group', 'committee_page')->pluck('value', 'key')->toArray();
        $bannerSettings = \App\Models\SiteSetting::where('group', 'page_banners')->pluck('value', 'key')->toArray();
        $trackSettings = \App\Models\SiteSetting::where('group', 'schedule')->pluck('value', 'key')->toArray();

        return view('admin.committee.index', compact(
            'leadership', 'organizing', 'advisory', 'allMembers',
            'settings', 'bannerSettings', 'trackSettings',
            'currentTab', 'category'
        ));
    }

    public function updateCommitteeSettings(Request $request)
    {
        $settings = $request->except(['_token', 'track_names', 'track_colors', 'track_topics', 'track_adjudicators', 'track_staffs', 'sched_tracks_title', 'sched_tracks_sub']);
        foreach ($settings as $key => $value) {
            \App\Models\SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'group' => 'committee_page']
            );
        }

        // Handle Track-Wise Incharge Title & Subtitle
        if ($request->has('sched_tracks_title')) {
            \App\Models\SiteSetting::updateOrCreate(
                ['key' => 'sched_tracks_title'],
                ['value' => $request->sched_tracks_title, 'group' => 'schedule']
            );
        }
        if ($request->has('sched_tracks_sub')) {
            \App\Models\SiteSetting::updateOrCreate(
                ['key' => 'sched_tracks_sub'],
                ['value' => $request->sched_tracks_sub, 'group' => 'schedule']
            );
        }

        // Handle Track-Wise Incharges array
        if ($request->has('track_names')) {
            \App\Models\SiteSetting::where('group', 'schedule')->where('key', 'like', 'track\_%\_%')->delete();
            $names = $request->track_names;
            $colors = $request->track_colors ?? [];
            $topics = $request->track_topics ?? [];
            $adjudicators = $request->track_adjudicators ?? [];
            $staffs = $request->track_staffs ?? [];

            $count = 0;
            foreach ($names as $idx => $name) {
                if (!empty(trim($name))) {
                    $count++;
                    \App\Models\SiteSetting::updateOrCreate(['key' => "track_{$count}_name"], ['value' => $name, 'group' => 'schedule']);
                    \App\Models\SiteSetting::updateOrCreate(['key' => "track_{$count}_topic"], ['value' => $topics[$idx] ?? '', 'group' => 'schedule']);
                    \App\Models\SiteSetting::updateOrCreate(['key' => "track_{$count}_color"], ['value' => $colors[$idx] ?? '#009688', 'group' => 'schedule']);
                    if (isset($adjudicators[$idx])) {
                        \App\Models\SiteSetting::updateOrCreate(['key' => "track_{$count}_adjudicator"], ['value' => $adjudicators[$idx], 'group' => 'schedule']);
                    }
                    if (isset($staffs[$idx])) {
                        \App\Models\SiteSetting::updateOrCreate(['key' => "track_{$count}_staff"], ['value' => $staffs[$idx], 'group' => 'schedule']);
                    }
                }
            }
            \App\Models\SiteSetting::updateOrCreate(['key' => 'track_count'], ['value' => $count, 'group' => 'schedule']);
        }

        return back()->with('success', 'Committee and Track Incharge settings updated successfully.');
    }

    public function storeCommitteeMember(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'category' => 'required|string|in:leadership,organizing_committee,advisory_committee',
            'subcategory' => 'nullable|string|in:chief_patron,patrons,convenor,co_convenors,organizing_secretaries,national,international,other',
            'icon' => 'nullable|string|max:255',
            'sort_order' => 'required|integer',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->has('is_active');

        \App\Models\CommitteeMember::create($data);
        return back()->with('success', 'Committee member added successfully.');
    }

    public function updateCommitteeMember(Request $request, $id)
    {
        $member = \App\Models\CommitteeMember::findOrFail($id);
        
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'category' => 'required|string|in:leadership,organizing_committee,advisory_committee',
            'subcategory' => 'nullable|string|in:chief_patron,patrons,convenor,co_convenors,organizing_secretaries,national,international,other',
            'icon' => 'nullable|string|max:255',
            'sort_order' => 'required|integer',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->has('is_active');

        $member->update($data);
        return back()->with('success', 'Committee member updated successfully.');
    }

    public function destroyCommitteeMember($id)
    {
        $member = \App\Models\CommitteeMember::findOrFail($id);
        $member->delete();
        return back()->with('success', 'Committee member deleted successfully.');
    }
    // --- Sponsors CMS ---

    public function sponsors()
    {
        $settings = \App\Models\SiteSetting::where('group', 'sponsors')->get()->groupBy('group');
        $tiers = \App\Models\SponsorPackage::where('type', 'tier')->orderBy('sort_order')->get();
        $additional = \App\Models\SponsorPackage::where('type', 'additional')->orderBy('sort_order')->get();
        return view('admin.sponsors.index', compact('settings', 'tiers', 'additional'));
    }

    public function updateSponsorSettings(Request $request)
    {
        $data = $request->except('_token');
        foreach ($data as $key => $value) {
            \App\Models\SiteSetting::updateOrCreate(['key' => $key, 'group' => 'sponsors'], ['value' => $value]);
        }
        return back()->with('success', 'Sponsor settings updated successfully.');
    }

    public function storeSponsorPackage(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|string|max:255',
            'features' => 'nullable|string',
            'ribbon_color' => 'nullable|string|max:255',
            'type' => 'required|string|in:tier,additional',
            'sort_order' => 'required|integer',
        ]);

        if (!empty($data['features'])) {
            $data['features'] = array_map('trim', explode("\n", $data['features']));
        } else {
            $data['features'] = null;
        }

        \App\Models\SponsorPackage::create($data);
        return back()->with('success', 'Sponsor package added successfully.');
    }

    public function updateSponsorPackage(Request $request, $id)
    {
        $package = \App\Models\SponsorPackage::findOrFail($id);
        
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|string|max:255',
            'features' => 'nullable|string',
            'ribbon_color' => 'nullable|string|max:255',
            'type' => 'required|string|in:tier,additional',
            'sort_order' => 'required|integer',
        ]);

        if (!empty($data['features'])) {
            $data['features'] = array_map('trim', explode("\n", $data['features']));
        } else {
            $data['features'] = null;
        }

        $package->update($data);
        return back()->with('success', 'Sponsor package updated successfully.');
    }

    public function destroySponsorPackage($id)
    {
        $package = \App\Models\SponsorPackage::findOrFail($id);
        $package->delete();
        return back()->with('success', 'Sponsor package deleted successfully.');
    }

    // --- Awards CMS ---
    public function awards()
    {
        $settings = \App\Models\SiteSetting::whereIn('group', ['awards_page', 'awards', 'page_banners'])->pluck('value', 'key')->all();
        $awards = \App\Models\Award::orderBy('sort_order')->get();
        return view('admin.awards.index', compact('settings', 'awards'));
    }

    public function updateAwardsSettings(Request $request)
    {
        if ($request->has('awards_banner_title')) {
            \App\Models\SiteSetting::updateOrCreate(['key' => 'banner_awards_title'], ['value' => $request->awards_banner_title, 'group' => 'page_banners']);
            \App\Models\SiteSetting::updateOrCreate(['key' => 'awards_banner_title'], ['value' => $request->awards_banner_title, 'group' => 'awards_page']);
        }
        if ($request->has('awards_section_title')) \App\Models\SiteSetting::updateOrCreate(['key' => 'awards_section_title'], ['value' => $request->awards_section_title, 'group' => 'awards_page']);
        if ($request->has('awards_section_sub')) \App\Models\SiteSetting::updateOrCreate(['key' => 'awards_section_sub'], ['value' => $request->awards_section_sub, 'group' => 'awards_page']);
        if ($request->has('awards_footer_icon')) \App\Models\SiteSetting::updateOrCreate(['key' => 'awards_footer_icon'], ['value' => $request->awards_footer_icon, 'group' => 'awards_page']);
        if ($request->has('awards_footer_note')) \App\Models\SiteSetting::updateOrCreate(['key' => 'awards_footer_note'], ['value' => $request->awards_footer_note, 'group' => 'awards_page']);

        $stepKeys = [
            'awards_apply_btn_label',
            'awards_step1_title',
            'awards_step1_btn_label',
            'awards_step2_title',
            'awards_step2_label',
            'awards_step2_cancel_label',
            'awards_step2_submit_label',
        ];
        foreach ($stepKeys as $sKey) {
            if ($request->has($sKey)) {
                \App\Models\SiteSetting::updateOrCreate(['key' => $sKey], ['value' => $request->input($sKey), 'group' => 'awards_page']);
            }
        }

        if ($request->has('award_titles')) {
            \App\Models\SiteSetting::whereIn('group', ['awards', 'awards_page'])->where(function($q) {
                $q->where('key', 'like', 'award\_%\_title')
                  ->orWhere('key', 'like', 'award\_%\_amount')
                  ->orWhere('key', 'like', 'award\_%\_icon')
                  ->orWhere('key', 'like', 'award\_%\_proforma')
                  ->orWhere('key', 'like', 'award\_%\_proforma\_file');
            })->delete();

            $titles = $request->input('award_titles', []);
            $amounts = $request->input('award_amounts', []);
            $icons = $request->input('award_icons', []);
            $proformas = $request->input('award_proformas', []);
            $existingFiles = $request->input('award_proforma_existing_files', []);
            $uploadedFiles = $request->file('award_proforma_files', []);

            $count = 0;
            foreach ($titles as $idx => $title) {
                if (!empty(trim($title))) {
                    $count++;
                    \App\Models\SiteSetting::updateOrCreate(['key' => "award_{$count}_title"], ['value' => trim($title), 'group' => 'awards_page']);
                    \App\Models\SiteSetting::updateOrCreate(['key' => "award_{$count}_amount"], ['value' => trim($amounts[$idx] ?? ''), 'group' => 'awards_page']);
                    \App\Models\SiteSetting::updateOrCreate(['key' => "award_{$count}_icon"], ['value' => trim($icons[$idx] ?? 'fa-solid fa-award'), 'group' => 'awards_page']);
                    if (isset($proformas[$idx])) {
                        \App\Models\SiteSetting::updateOrCreate(['key' => "award_{$count}_proforma"], ['value' => trim($proformas[$idx]), 'group' => 'awards_page']);
                    }

                    $proformaFilePath = trim((string) ($existingFiles[$idx] ?? ''));
                    if (isset($uploadedFiles[$idx]) && $uploadedFiles[$idx] && $uploadedFiles[$idx]->isValid()) {
                        $file = $uploadedFiles[$idx];
                        $dir = storage_path('app/public/proformas');
                        if (!is_dir($dir)) {
                            @mkdir($dir, 0755, true);
                        }
                        $ext = $file->getClientOriginalExtension() ?: 'doc';
                        $fname = time() . '_award_' . $count . '.' . $ext;
                        $file->storeAs('proformas', $fname, 'public');
                        $proformaFilePath = 'storage/proformas/' . $fname;
                    }
                    if ($proformaFilePath !== '') {
                        \App\Models\SiteSetting::updateOrCreate(['key' => "award_{$count}_proforma_file"], ['value' => $proformaFilePath, 'group' => 'awards_page']);
                    }
                }
            }
            \App\Models\SiteSetting::updateOrCreate(['key' => 'awards_count'], ['value' => $count, 'group' => 'awards_page']);
        }

        return back()->with('success', 'Distinguished Prizes settings updated successfully.');
    }

    public function storeAward(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:255',
            'icon_color' => 'nullable|string|max:255',
            'short_description' => 'nullable|string',
            'benefits' => 'nullable|string',
            'eligibility' => 'nullable|string',
            'guidelines' => 'nullable|string',
            'sort_order' => 'required|integer',
        ]);
        
        \App\Models\Award::create($data);
        return back()->with('success', 'Prize created successfully.');
    }

    public function updateAward(Request $request, $id)
    {
        $award = \App\Models\Award::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:255',
            'icon_color' => 'nullable|string|max:255',
            'short_description' => 'nullable|string',
            'benefits' => 'nullable|string',
            'eligibility' => 'nullable|string',
            'guidelines' => 'nullable|string',
            'sort_order' => 'required|integer',
        ]);

        $award->update($data);
        return back()->with('success', 'Prize updated successfully.');
    }

    public function destroyAward($id)
    {
        \App\Models\Award::findOrFail($id)->delete();
        return back()->with('success', 'Prize deleted successfully.');
    }



    // CMS: Event Details (Schedule, Deadlines, Venue)
    public function eventDetails()
    {
        $groupedSettings = \App\Models\SiteSetting::whereIn('group', ['venue', 'deadlines'])->get()->groupBy('group');
        $settings = \App\Models\SiteSetting::whereIn('group', ['venue', 'schedule', 'deadlines'])->pluck('value', 'key');
        
        // Inject the grouped collections so views expecting them (venue, deadlines) don't break
        $settings['venue'] = $groupedSettings->get('venue', collect([]));
        $settings['deadlines'] = $groupedSettings->get('deadlines', collect([]));

        $deadlines = \App\Models\Deadline::orderBy('sort_order')->get();
        return view('admin.event_details.index', compact('settings', 'deadlines'));
    }

    public function updateEventDetails(Request $request)
    {
        $data = $request->except('_token');
        foreach ($data as $key => $value) {
            if (str_ends_with($key, '_file')) {
                if ($request->hasFile($key)) {
                    $originalKey = str_replace('_file', '', $key);
                    $oldVal = \App\Models\SiteSetting::where('key', $originalKey)->value('value');
                    $path = $this->safeUploadImage($request->file($key), 'event');
                    \App\Models\SiteSetting::updateOrCreate(
                        ['key' => $originalKey],
                        ['value' => $path, 'group' => 'venue']
                    );
                    if ($oldVal && $oldVal !== $path) {
                        $this->deleteStoredFile($oldVal);
                    }
                }
                continue;
            }
            
            // Assume schedule settings starts with sched_ or day1_ or day2_
            $group = (str_starts_with($key, 'sched_') || str_starts_with($key, 'day1_') || str_starts_with($key, 'day2_')) ? 'schedule' : 'venue';
            \App\Models\SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => is_array($value) ? json_encode($value) : $value, 'group' => $group]
            );
        }
        return back()->with('success', 'Event Details updated successfully.');
    }

    public function homeSettings()
    {
        return redirect()->route('admin.hero');
    }

    public function updateHomeSettings(Request $request)
    {
        return back()->with('success', 'Home Settings updated successfully.');
    }

    public function preConferenceSettings()
    {
        $settings = \App\Models\SiteSetting::where('group', 'pre_conference')->pluck('value', 'key')->all();
        return view('admin.pre_conference.index', compact('settings'));
    }

    public function updatePreConferenceSettings(Request $request)
    {
        $fields = [
            'pre_conf_hero_title',
            'pre_conf_hero_sub1',
            'pre_conf_hero_sub2',
            'pre_conf_hero_sub3',
            'pre_conf_preamble_title',
            'pre_conf_preamble_icon',
            'pre_conf_preamble',
            'pre_conf_obj_title',
            'pre_conf_obj_icon',
            'amr_banner_title',
            'amr_banner_sub1',
            'amr_banner_sub2',
            'amr_banner_sub3',
            'amr_section_show',
            'amr_card_icon',
            'amr_card_title',
            'amr_card_body',
        ];

        foreach ($fields as $field) {
            if ($request->has($field)) {
                \App\Models\SiteSetting::updateOrCreate(
                    ['key' => $field],
                    ['value' => $request->input($field), 'group' => 'pre_conference']
                );
            }
        }

        // Save AMR Gallery Images (existing kept + newly uploaded)
        if ($request->has('amr_gallery_submitted')) {
            $kept = array_values(array_filter(array_map('trim', (array) $request->input('amr_gallery_existing', []))));
            if ($request->hasFile('amr_gallery_uploads')) {
                foreach ($request->file('amr_gallery_uploads') as $file) {
                    if ($file && $file->isValid()) {
                        $kept[] = $this->safeUploadImage($file, 'pre_conference');
                    }
                }
            }
            \App\Models\SiteSetting::updateOrCreate(
                ['key' => 'amr_gallery_json'],
                ['value' => json_encode($kept), 'group' => 'pre_conference']
            );
        }

        // Save Objectives List
        if ($request->has('pre_conf_obj')) {
            \App\Models\SiteSetting::where('group', 'pre_conference')->where('key', 'like', 'pre_conf_obj_%')->delete();
            $objs = $request->input('pre_conf_obj', []);
            $count = 0;
            foreach ($objs as $obj) {
                if (!empty(trim($obj))) {
                    $count++;
                    \App\Models\SiteSetting::create([
                        'key' => "pre_conf_obj_{$count}",
                        'value' => trim($obj),
                        'group' => 'pre_conference'
                    ]);
                }
            }
            \App\Models\SiteSetting::updateOrCreate(
                ['key' => 'pre_conf_obj_count', 'group' => 'pre_conference'],
                ['value' => $count]
            );
        }

        return back()->with('success', 'Pre-Conference Workshop settings updated successfully.');
    }

    public function mccMemorialSettings()
    {
        $settings = \App\Models\SiteSetting::where('group', 'mcc_memorial')->get();
        $images = [];
        $seen = [];
        $sources = [
            ['glob' => storage_path('app/public/mcc_memorial/mcc_memorial_*.*'), 'prefix' => 'storage/mcc_memorial/'],
            ['glob' => storage_path('app/public/images/mcc_memorial_*.*'), 'prefix' => 'storage/images/'],
            ['glob' => base_path('public/images/mcc_memorial_*.*'), 'prefix' => 'images/'],
            ['glob' => public_path('images/mcc_memorial_*.*'), 'prefix' => 'images/'],
        ];
        foreach ($sources as $src) {
            $found = @glob($src['glob']) ?: [];
            foreach ($found as $file) {
                $base = basename($file);
                if (!isset($seen[$base])) {
                    $seen[$base] = true;
                    $images[] = [
                        'name' => $base,
                        'url' => asset($src['prefix'] . $base),
                        'path' => $file,
                    ];
                }
            }
        }
        usort($images, function($a, $b) {
            preg_match('/mcc_memorial_(\d+)/', $a['name'], $matchA);
            preg_match('/mcc_memorial_(\d+)/', $b['name'], $matchB);
            $numA = (int)($matchA[1] ?? 0);
            $numB = (int)($matchB[1] ?? 0);
            return $numA <=> $numB;
        });

        return view('admin.mcc_memorial.index', compact('settings', 'images'));
    }

    public function updateMccMemorialSettings(Request $request)
    {
        $settings = $request->except(['_token']);
        foreach ($settings as $key => $value) {
            if ($request->hasFile($key)) {
                $oldVal = \App\Models\SiteSetting::where('key', $key)->value('value');
                $value = $this->safeUploadImage($request->file($key), 'mcc_memorial');
                if ($oldVal && $oldVal !== $value) {
                    $this->deleteStoredFile($oldVal);
                }
            }
            \App\Models\SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => is_array($value) ? json_encode($value) : $value, 'group' => 'mcc_memorial']
            );
        }
        return back()->with('success', 'MCC Memorial Settings updated successfully.');
    }

    public function uploadMccMemorialImages(Request $request)
    {
        $request->validate([
            'gallery_images' => 'required|array',
            'gallery_images.*' => 'image|mimes:jpeg,png,jpg,webp,gif|max:10240'
        ]);

        $files = array_merge(
            @glob(storage_path('app/public/mcc_memorial/mcc_memorial_*.*')) ?: [],
            @glob(storage_path('app/public/images/mcc_memorial_*.*')) ?: [],
            @glob(public_path('images/mcc_memorial_*.*')) ?: []
        );
        $maxNum = 0;
        foreach ($files as $f) {
            if (preg_match('/mcc_memorial_(\d+)/', basename($f), $m)) {
                $num = (int)$m[1];
                if ($num > $maxNum) $maxNum = $num;
            }
        }

        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $file) {
                $maxNum++;
                $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
                $filename = 'mcc_memorial_' . $maxNum . '.' . $ext;
                $this->safeUploadImage($file, 'mcc_memorial', $filename);
            }
        }

        return back()->with('success', 'MCC Memorial gallery image(s) uploaded successfully.');
    }

    public function deleteMccMemorialImage(Request $request)
    {
        $filename = basename((string) $request->input('filename'));
        if (!empty($filename) && str_starts_with($filename, 'mcc_memorial_')) {
            $candidates = [
                storage_path('app/public/mcc_memorial/' . $filename),
                storage_path('app/public/images/' . $filename),
                public_path('images/' . $filename),
            ];
            foreach ($candidates as $cand) {
                if (@is_file($cand)) {
                    @unlink($cand);
                }
            }
        }

        // Also check if setting key matches
        if ($request->has('setting_key')) {
            \App\Models\SiteSetting::where('key', $request->input('setting_key'))->delete();
        }

        return back()->with('success', 'Image deleted successfully.');
    }

    public function themeSettings()
    {
        $settings = \App\Models\SiteSetting::where('group', 'theme')->get();
        return view('admin.theme_settings.index', compact('settings'));
    }

    public function updateThemeSettings(Request $request)
    {
        $settings = $request->except(['_token']);
        foreach ($settings as $key => $value) {
            if ($request->hasFile($key)) {
                $oldVal = \App\Models\SiteSetting::where('key', $key)->value('value');
                $value = $this->safeUploadImage($request->file($key), 'settings');
                if ($oldVal && $oldVal !== $value) {
                    $this->deleteStoredFile($oldVal);
                }
            }
            \App\Models\SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => is_array($value) ? json_encode($value) : $value, 'group' => 'theme']
            );
        }
        return back()->with('success', 'Theme Settings updated successfully.');
    }

    public function contactSettings()
    {
        $settings = \App\Models\SiteSetting::where('group', 'contact')->pluck('value', 'key')->toArray();
        return view('admin.contact.index', compact('settings'));
    }

    public function updateContactSettings(Request $request)
    {
        $keys = [
            'contact_hero_title',
            'contact_page_title',
            'contact_website',
            'contact_email',
            'contact_foreign_title',
            'contact_foreign_note',
            'contact_foreign_email',
            'contact_accom_title',
            'contact_accom_note',
        ];
        foreach ($keys as $key) {
            if ($request->has($key)) {
                \App\Models\SiteSetting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $request->input($key), 'group' => 'contact']
                );
            }
        }

        if ($request->has('person_titles') || $request->has('contact_persons_submitted')) {
            \App\Models\SiteSetting::where('group', 'contact')->where('key', 'like', 'contact_person_%')->delete();
            $titles = $request->input('person_titles', []);
            $phones = $request->input('person_phones', []);
            $count = 0;
            foreach ($titles as $idx => $title) {
                if (!empty(trim($title))) {
                    $count++;
                    \App\Models\SiteSetting::create([
                        'key' => "contact_person_{$count}_title",
                        'value' => trim($title),
                        'group' => 'contact'
                    ]);
                    \App\Models\SiteSetting::create([
                        'key' => "contact_person_{$count}_phone",
                        'value' => trim($phones[$idx] ?? ''),
                        'group' => 'contact'
                    ]);
                }
            }
        }

        return back()->with('success', 'Contact settings updated successfully.');
    }

    public function navigationSettings()
    {
        $settings = \App\Models\SiteSetting::pluck('value', 'key')->toArray();

        $leftLogos = !empty($settings['nav_left_logos_json'])
            ? (json_decode($settings['nav_left_logos_json'], true) ?: [])
            : [];
        if (empty($leftLogos)) {
            $leftLogos = [
                [
                    'label' => 'MMC Logo',
                    'url' => '/',
                    'image' => $settings['nav_logo_main'] ?? 'images/MMC-LOGO-2.jpg',
                ]
            ];
        }

        $sponsorLogos = !empty($settings['nav_sponsor_logos_json'])
            ? (json_decode($settings['nav_sponsor_logos_json'], true) ?: [])
            : [
                ['label' => 'Anusandhan National Research Foundation (ANRF)', 'url' => '', 'image' => $settings['nav_sponsor_logo_1'] ?? 'images/anrf-logo.jpg'],
                ['label' => 'Council of Scientific & Industrial Research (CSIR - India)', 'url' => '', 'image' => $settings['nav_sponsor_logo_2'] ?? 'images/csir-logo.jpg'],
            ];

        $menuItems = !empty($settings['nav_menu_items_json'])
            ? (json_decode($settings['nav_menu_items_json'], true) ?: [])
            : [];

        if (empty($menuItems)) {
            $menuItems = [
                [
                    'label' => $settings['nav_v2_home_label'] ?? 'Home',
                    'url' => $settings['nav_v2_home_url'] ?? '/',
                    'show' => ($settings['nav_v2_home_show'] ?? '1') == '1' ? '1' : '0',
                    'children' => [],
                ],
                [
                    'label' => $settings['nav_v2_about_label'] ?? 'About',
                    'url' => $settings['nav_v2_about_url'] ?? '/about-conference',
                    'show' => ($settings['nav_v2_about_show'] ?? '1') == '1' ? '1' : '0',
                    'children' => [
                        ['label' => $settings['nav_v2_about_conf_label'] ?? 'About Conference', 'url' => $settings['nav_v2_about_conf_url'] ?? '/about-conference', 'show' => ($settings['nav_v2_about_conf_show'] ?? '1') == '1' ? '1' : '0', 'style' => 'normal'],
                        ['label' => $settings['nav_v2_committee_label'] ?? 'Committee', 'url' => $settings['nav_v2_committee_url'] ?? '/committee', 'show' => ($settings['nav_v2_committee_show'] ?? '1') == '1' ? '1' : '0', 'style' => 'normal'],
                        ['label' => $settings['nav_v2_preconf_label'] ?? 'Pre Conference', 'url' => $settings['nav_v2_preconf_url'] ?? '/pre-conference', 'show' => ($settings['nav_v2_preconf_show'] ?? '1') == '1' ? '1' : '0', 'style' => 'normal'],
                        ['label' => $settings['nav_v2_mcc_gallery_label'] ?? 'MCC Gallery', 'url' => $settings['nav_v2_mcc_gallery_url'] ?? '/mcc-memorial', 'show' => ($settings['nav_v2_mcc_gallery_show'] ?? '1') == '1' ? '1' : '0', 'style' => 'normal'],
                        ['label' => $settings['nav_v2_places_label'] ?? 'Places to Visit', 'url' => $settings['nav_v2_places_url'] ?? '/venue', 'show' => ($settings['nav_v2_places_show'] ?? '1') == '1' ? '1' : '0', 'style' => 'normal'],
                    ],
                ],
                [
                    'label' => $settings['nav_v2_event_reg_label'] ?? 'Event Registration',
                    'url' => $settings['nav_v2_event_reg_url'] ?? '/registration',
                    'show' => ($settings['nav_v2_event_reg_show'] ?? '1') == '1' ? '1' : '0',
                    'children' => [
                        ['label' => $settings['nav_v2_tracks_label'] ?? 'Tracks', 'url' => $settings['nav_v2_tracks_url'] ?? '/scientific-themes', 'show' => ($settings['nav_v2_tracks_show'] ?? '1') == '1' ? '1' : '0', 'style' => 'bold'],
                        ['label' => $settings['nav_v2_oral_label'] ?? 'Oral Presentation', 'url' => $settings['nav_v2_oral_url'] ?? '/events/oral-presentation', 'show' => ($settings['nav_v2_oral_show'] ?? '1') == '1' ? '1' : '0', 'style' => 'indent'],
                        ['label' => $settings['nav_v2_poster_label'] ?? 'Poster Presentation', 'url' => $settings['nav_v2_poster_url'] ?? '/events/poster-presentation', 'show' => ($settings['nav_v2_poster_show'] ?? '1') == '1' ? '1' : '0', 'style' => 'indent'],
                        ['label' => $settings['nav_v2_innovation_label'] ?? 'Innovation Pitch', 'url' => $settings['nav_v2_innovation_url'] ?? '/events/innovation-pitch', 'show' => ($settings['nav_v2_innovation_show'] ?? '1') == '1' ? '1' : '0', 'style' => 'indent'],
                        ['label' => $settings['nav_v2_hackathon_label'] ?? 'Hackathon', 'url' => $settings['nav_v2_hackathon_url'] ?? '/events/hackathon', 'show' => ($settings['nav_v2_hackathon_show'] ?? '1') == '1' ? '1' : '0', 'style' => 'indent'],
                        ['label' => $settings['nav_v2_publications_label'] ?? 'Publications', 'url' => $settings['nav_v2_publications_url'] ?? '/publications', 'show' => ($settings['nav_v2_publications_show'] ?? '1') == '1' ? '1' : '0', 'style' => 'normal'],
                        ['label' => $settings['nav_v2_prizes_label'] ?? 'Distinguished Prizes', 'url' => $settings['nav_v2_prizes_url'] ?? '/awards', 'show' => ($settings['nav_v2_prizes_show'] ?? '1') == '1' ? '1' : '0', 'style' => 'normal'],
                        ['label' => $settings['nav_v2_registration_label'] ?? 'Registration', 'url' => $settings['nav_v2_registration_url'] ?? '/registration', 'show' => ($settings['nav_v2_registration_show'] ?? '1') == '1' ? '1' : '0', 'style' => 'normal'],
                    ],
                ],
                [
                    'label' => $settings['nav_v2_sponsors_label'] ?? 'Sponsors',
                    'url' => $settings['nav_v2_sponsors_url'] ?? '/stall-booking',
                    'show' => ($settings['nav_v2_sponsors_show'] ?? '1') == '1' ? '1' : '0',
                    'children' => [
                        ['label' => $settings['nav_v2_sponsors_sub_label'] ?? 'Sponsors', 'url' => $settings['nav_v2_sponsors_sub_url'] ?? '/stall-booking', 'show' => ($settings['nav_v2_sponsors_sub_show'] ?? '1') == '1' ? '1' : '0', 'style' => 'normal'],
                        ['label' => $settings['nav_v2_funding_partners_label'] ?? 'Funding and Knowledge partners', 'url' => $settings['nav_v2_funding_partners_url'] ?? '/funding-and-knowledge-partners', 'show' => ($settings['nav_v2_funding_partners_show'] ?? '1') == '1' ? '1' : '0', 'style' => 'normal'],
                        ['label' => $settings['nav_v2_stall_merch_label'] ?? 'Stall Booking and Merchandise', 'url' => $settings['nav_v2_stall_merch_url'] ?? '/stall-booking-details', 'show' => ($settings['nav_v2_stall_merch_show'] ?? '1') == '1' ? '1' : '0', 'style' => 'normal'],
                    ],
                ],
                [
                    'label' => $settings['nav_v2_contact_label'] ?? 'Contact Us',
                    'url' => $settings['nav_v2_contact_url'] ?? '/contact',
                    'show' => ($settings['nav_v2_contact_show'] ?? '1') == '1' ? '1' : '0',
                    'children' => [],
                ],
            ];
        }

        return view('admin.navigation.index', compact('settings', 'leftLogos', 'sponsorLogos', 'menuItems'));
    }

    public function floatingWidgetsSettings()
    {
        $settings = \App\Models\SiteSetting::pluck('value', 'key')->toArray();
        return view('admin.floating_widgets.index', compact('settings'));
    }

    public function updateFloatingWidgetsSettings(Request $request)
    {
        $keys = [
            'floating_ipa_qr_show',
            'floating_ipa_qr_tab_label',
            'floating_ipa_qr_icon',
            'floating_ipa_qr_title',
            'floating_ipa_qr_btn_label',
            'floating_ipa_qr_btn_url',
            'floating_notif_show',
            'floating_notif_label',
            'floating_notif_url',
            'floating_notif_icon',
            'floating_pub_show',
            'floating_pub_badge',
            'floating_pub_title',
            'floating_pub_cta_label',
            'floating_pub_cta_url',
        ];

        foreach ($keys as $key) {
            if ($request->has($key)) {
                \App\Models\SiteSetting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $request->input($key), 'group' => 'floating_widgets']
                );
            }
        }

        // Dynamic QR Cards CRUD (1 or multiple QR cards with Add / Delete)
        if ($request->has('floating_qr_cards_submitted')) {
            $oldJson = \App\Models\SiteSetting::where('key', 'floating_ipa_qr_cards_json')->value('value');
            $oldCards = $oldJson ? (json_decode($oldJson, true) ?: []) : [];
            $oldImages = array_values(array_filter(array_map(fn($c) => $c['image'] ?? '', $oldCards)));

            $titles = $request->input('qr_card_titles', []);
            $btnLabels = $request->input('qr_card_btn_labels', []);
            $btnUrls = $request->input('qr_card_btn_urls', []);
            $existingImgs = $request->input('qr_card_existing_images', []);
            $uploadedFiles = $request->file('qr_card_files', []);

            $cards = [];
            $keptImages = [];
            foreach ($titles as $idx => $title) {
                $cleanTitle = trim((string) $title);
                $imgPath = trim((string) ($existingImgs[$idx] ?? ''));
                if (isset($uploadedFiles[$idx]) && $uploadedFiles[$idx] && $uploadedFiles[$idx]->isValid()) {
                    $newPath = $this->safeUploadImage($uploadedFiles[$idx], 'settings');
                    if ($imgPath && $imgPath !== $newPath) {
                        $this->deleteStoredFile($imgPath);
                    }
                    $imgPath = $newPath;
                }
                if ($cleanTitle === '' && $imgPath === '') {
                    continue;
                }
                if ($imgPath !== '') {
                    $keptImages[] = $imgPath;
                }
                $cards[] = [
                    'title' => $cleanTitle !== '' ? $cleanTitle : 'Scan QR Code',
                    'image' => $imgPath,
                    'btn_label' => trim((string) ($btnLabels[$idx] ?? 'Apply Online')) ?: 'Apply Online',
                    'btn_url' => trim((string) ($btnUrls[$idx] ?? '/events/hackathon')) ?: '/events/hackathon',
                ];
            }

            foreach ($oldImages as $oldImg) {
                if (!in_array($oldImg, $keptImages, true)) {
                    $this->deleteStoredFile($oldImg);
                }
            }

            \App\Models\SiteSetting::updateOrCreate(
                ['key' => 'floating_ipa_qr_cards_json'],
                ['value' => json_encode(array_values($cards)), 'group' => 'floating_widgets']
            );

            // Sync primary single keys for backward compatibility
            \App\Models\SiteSetting::updateOrCreate(
                ['key' => 'floating_ipa_qr_image'],
                ['value' => $cards[0]['image'] ?? '', 'group' => 'floating_widgets']
            );
            \App\Models\SiteSetting::updateOrCreate(
                ['key' => 'floating_ipa_qr_title'],
                ['value' => $cards[0]['title'] ?? '', 'group' => 'floating_widgets']
            );
            \App\Models\SiteSetting::updateOrCreate(
                ['key' => 'floating_ipa_qr_btn_label'],
                ['value' => $cards[0]['btn_label'] ?? 'Apply Online', 'group' => 'floating_widgets']
            );
            \App\Models\SiteSetting::updateOrCreate(
                ['key' => 'floating_ipa_qr_btn_url'],
                ['value' => $cards[0]['btn_url'] ?? '/events/hackathon', 'group' => 'floating_widgets']
            );
        } elseif ($request->hasFile('floating_ipa_qr_image')) {
            $oldVal = \App\Models\SiteSetting::where('key', 'floating_ipa_qr_image')->value('value');
            $path = $this->safeUploadImage($request->file('floating_ipa_qr_image'), 'settings');
            if ($oldVal && $oldVal !== $path) {
                $this->deleteStoredFile($oldVal);
            }
            \App\Models\SiteSetting::updateOrCreate(
                ['key' => 'floating_ipa_qr_image'],
                ['value' => $path, 'group' => 'floating_widgets']
            );
        }

        // Dynamic Right-Edge Shortcut Tabs CRUD (Notification & Custom Tabs)
        if ($request->has('floating_edge_tabs_submitted')) {
            $tabLabels = $request->input('edge_tab_labels', []);
            $tabUrls = $request->input('edge_tab_urls', []);
            $tabIcons = $request->input('edge_tab_icons', []);
            $edgeTabs = [];
            foreach ($tabLabels as $idx => $lbl) {
                $cleanLbl = trim((string) $lbl);
                if ($cleanLbl === '') continue;
                $edgeTabs[] = [
                    'label' => $cleanLbl,
                    'url' => trim((string) ($tabUrls[$idx] ?? '/#conference-brochures')) ?: '/#conference-brochures',
                    'icon' => trim((string) ($tabIcons[$idx] ?? 'fa-solid fa-bell')) ?: 'fa-solid fa-bell',
                ];
            }
            \App\Models\SiteSetting::updateOrCreate(
                ['key' => 'floating_edge_tabs_json'],
                ['value' => json_encode($edgeTabs), 'group' => 'floating_widgets']
            );
            if (!empty($edgeTabs[0])) {
                \App\Models\SiteSetting::updateOrCreate(['key' => 'floating_notif_label'], ['value' => $edgeTabs[0]['label'], 'group' => 'floating_widgets']);
                \App\Models\SiteSetting::updateOrCreate(['key' => 'floating_notif_url'], ['value' => $edgeTabs[0]['url'], 'group' => 'floating_widgets']);
                \App\Models\SiteSetting::updateOrCreate(['key' => 'floating_notif_icon'], ['value' => $edgeTabs[0]['icon'], 'group' => 'floating_widgets']);
            }
        }

        $names = $request->input('pub_names', []);
        $urls = $request->input('pub_urls', []);
        $items = [];
        foreach ($names as $idx => $name) {
            $cleanName = trim((string) $name);
            $cleanUrl = trim((string) ($urls[$idx] ?? ''));
            if ($cleanName !== '') {
                $items[] = [
                    'name' => $cleanName,
                    'url' => $cleanUrl !== '' ? $cleanUrl : '#',
                ];
            }
        }
        \App\Models\SiteSetting::updateOrCreate(
            ['key' => 'floating_pub_items_json'],
            ['value' => json_encode($items), 'group' => 'floating_widgets']
        );

        return back()->with('success', 'Floating side widgets settings updated successfully.');
    }

    public function updateNavigationSettings(Request $request)
    {
        foreach (['nav_main_logo_height', 'nav_sponsor_logo_height'] as $scalarKey) {
            if ($request->has($scalarKey)) {
                \App\Models\SiteSetting::updateOrCreate(
                    ['key' => $scalarKey],
                    ['value' => (string) $request->input($scalarKey), 'group' => 'navigation']
                );
            }
        }

        // 1. Dynamic Header Left Logos CRUD
        if ($request->has('nav_left_logos_submitted')) {
            $labels = $request->input('left_logo_labels', []);
            $urls = $request->input('left_logo_urls', []);
            $existing = $request->input('left_logo_existing', []);
            $oldJson = \App\Models\SiteSetting::where('key', 'nav_left_logos_json')->value('value');
            $oldList = $oldJson ? (json_decode((string)$oldJson, true) ?: []) : [];
            $oldPaths = array_filter(array_map(fn($x) => $x['image'] ?? '', $oldList));

            $leftLogos = [];
            $totalLeft = max(count($labels), count($existing));
            for ($idx = 0; $idx < $totalLeft; $idx++) {
                $imgPath = $this->normalizeMediaPath($existing[$idx] ?? '');
                $uploaded = $request->file("left_logo_files.$idx");
                if ($uploaded && $uploaded->isValid()) {
                    $imgPath = $this->safeUploadImage($uploaded, 'settings');
                }
                if ($imgPath === '') {
                    continue;
                }
                $leftLogos[] = [
                    'label' => trim((string)($labels[$idx] ?? '')) ?: 'Header Logo',
                    'url' => trim((string)($urls[$idx] ?? '/')) ?: '/',
                    'image' => $imgPath,
                ];
            }

            $kept = array_flip(array_map(fn($x) => $x['image'], $leftLogos));
            foreach ($oldPaths as $op) {
                if (!isset($kept[$op]) && str_contains($op, 'storage/')) {
                    $this->deleteStoredFile($op);
                }
            }

            \App\Models\SiteSetting::updateOrCreate(
                ['key' => 'nav_left_logos_json'],
                ['value' => json_encode(array_values($leftLogos)), 'group' => 'navigation']
            );

            if (!empty($leftLogos[0]['image'])) {
                \App\Models\SiteSetting::updateOrCreate(
                    ['key' => 'nav_logo_main'],
                    ['value' => $leftLogos[0]['image'], 'group' => 'navigation']
                );
            }
        }

        // 2. Dynamic Header Right-Side Sponsor Logos CRUD
        if ($request->has('nav_sponsor_logos_submitted')) {
            $labels = $request->input('sponsor_logo_labels', []);
            $urls = $request->input('sponsor_logo_urls', []);
            $existing = $request->input('sponsor_logo_existing', []);
            $oldJson = \App\Models\SiteSetting::where('key', 'nav_sponsor_logos_json')->value('value');
            $oldList = $oldJson ? (json_decode((string)$oldJson, true) ?: []) : [];
            $oldPaths = array_filter(array_map(fn($x) => $x['image'] ?? '', $oldList));

            $sponsorLogos = [];
            $totalRight = max(count($labels), count($existing));
            for ($idx = 0; $idx < $totalRight; $idx++) {
                $imgPath = $this->normalizeMediaPath($existing[$idx] ?? '');
                $uploaded = $request->file("sponsor_logo_files.$idx");
                if ($uploaded && $uploaded->isValid()) {
                    $imgPath = $this->safeUploadImage($uploaded, 'settings');
                }
                if ($imgPath === '') {
                    continue;
                }
                $sponsorLogos[] = [
                    'label' => trim((string)($labels[$idx] ?? '')) ?: 'Sponsor Logo',
                    'url' => trim((string)($urls[$idx] ?? '')),
                    'image' => $imgPath,
                ];
            }

            $kept = array_flip(array_map(fn($x) => $x['image'], $sponsorLogos));
            foreach ($oldPaths as $op) {
                if (!isset($kept[$op]) && str_contains($op, 'storage/')) {
                    $this->deleteStoredFile($op);
                }
            }

            \App\Models\SiteSetting::updateOrCreate(
                ['key' => 'nav_sponsor_logos_json'],
                ['value' => json_encode(array_values($sponsorLogos)), 'group' => 'navigation']
            );
        }

        // 3. Dynamic Header Menu Items CRUD
        if ($request->filled('nav_menu_items_json')) {
            $decodedMenu = json_decode((string)$request->input('nav_menu_items_json'), true);
            if (is_array($decodedMenu)) {
                $cleanMenu = [];
                foreach ($decodedMenu as $item) {
                    $label = trim((string)($item['label'] ?? ''));
                    if ($label === '') continue;
                    $children = [];
                    if (!empty($item['children']) && is_array($item['children'])) {
                        foreach ($item['children'] as $child) {
                            $cLabel = trim((string)($child['label'] ?? ''));
                            if ($cLabel === '') continue;
                            $children[] = [
                                'label' => $cLabel,
                                'url' => trim((string)($child['url'] ?? '#')) ?: '#',
                                'show' => (($child['show'] ?? '1') == '1') ? '1' : '0',
                                'style' => in_array(($child['style'] ?? 'normal'), ['normal', 'bold', 'indent'], true) ? $child['style'] : 'normal',
                            ];
                        }
                    }
                    $cleanMenu[] = [
                        'label' => $label,
                        'url' => trim((string)($item['url'] ?? '#')) ?: '#',
                        'show' => (($item['show'] ?? '1') == '1') ? '1' : '0',
                        'children' => $children,
                    ];
                }
                \App\Models\SiteSetting::updateOrCreate(
                    ['key' => 'nav_menu_items_json'],
                    ['value' => json_encode($cleanMenu), 'group' => 'navigation']
                );
            }
        }

        // Preserve compatibility for any scalar nav_v2_* fields if submitted
        foreach ($request->except([
            '_token',
            'nav_left_logos_submitted', 'left_logo_labels', 'left_logo_urls', 'left_logo_existing', 'left_logo_files',
            'nav_sponsor_logos_submitted', 'sponsor_logo_labels', 'sponsor_logo_urls', 'sponsor_logo_existing', 'sponsor_logo_files',
            'nav_menu_items_json', 'nav_main_logo_height', 'nav_sponsor_logo_height',
        ]) as $key => $value) {
            \App\Models\SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => is_array($value) ? json_encode($value) : $value, 'group' => 'navigation']
            );
        }

        return back()->with('success', 'Header logos & navigation menu updated successfully.');
    }

    public function topbarSettings()
    {
        $settings = \App\Models\SiteSetting::whereIn('group', ['topbar', 'contact'])->pluck('value', 'key')->toArray();
        
        $customTickerItems = [];
        foreach ($settings as $k => $v) {
            if (preg_match('/^topbar_ticker_(\d+)$/', $k, $m)) {
                $customTickerItems[(int)$m[1]] = $v;
            }
        }
        ksort($customTickerItems);
        $customTickerItems = array_values($customTickerItems);

        return view('admin.topbar.index', compact('settings', 'customTickerItems'));
    }

    public function updateTopbarSettings(Request $request)
    {
        // Save phone numbers
        if ($request->has('contact_phone')) {
            \App\Models\SiteSetting::updateOrCreate(['key' => 'contact_phone'], ['value' => $request->contact_phone, 'group' => 'contact']);
        }
        if ($request->has('contact_phone_2')) {
            \App\Models\SiteSetting::updateOrCreate(['key' => 'contact_phone_2'], ['value' => $request->contact_phone_2, 'group' => 'contact']);
        }
        if ($request->has('contact_phone_3')) {
            \App\Models\SiteSetting::updateOrCreate(['key' => 'contact_phone_3'], ['value' => $request->contact_phone_3, 'group' => 'contact']);
        }

        // Additional phone array if submitted
        \App\Models\SiteSetting::where('group', 'contact')->where('key', 'like', 'contact_phone_%')->whereNotIn('key', ['contact_phone_2', 'contact_phone_3'])->delete();
        $phones = $request->input('additional_phones', []);
        $count = 3;
        if (is_array($phones)) {
            foreach ($phones as $ph) {
                if (!empty(trim($ph))) {
                    $count++;
                    \App\Models\SiteSetting::updateOrCreate(['key' => "contact_phone_{$count}"], ['value' => trim($ph), 'group' => 'contact']);
                }
            }
        }

        // Topbar general settings
        $topbarKeys = ['topbar_enabled', 'topbar_bg_color', 'topbar_text_color', 'topbar_speed', 'topbar_format'];
        foreach ($topbarKeys as $tKey) {
            if ($request->has($tKey)) {
                \App\Models\SiteSetting::updateOrCreate(['key' => $tKey], ['value' => $request->input($tKey), 'group' => 'topbar']);
            }
        }

        // Custom Ticker Items
        \App\Models\SiteSetting::where('group', 'topbar')->where('key', 'like', 'topbar_ticker_%')->delete();
        $items = $request->input('custom_ticker_items', []);
        $tCount = 0;
        if (is_array($items)) {
            foreach ($items as $item) {
                if (!empty(trim($item))) {
                    $tCount++;
                    \App\Models\SiteSetting::updateOrCreate(['key' => "topbar_ticker_{$tCount}"], ['value' => trim($item), 'group' => 'topbar']);
                }
            }
        }
        \App\Models\SiteSetting::updateOrCreate(['key' => 'topbar_ticker_count'], ['value' => $tCount, 'group' => 'topbar']);

        return back()->with('success', 'Header Topbar and Announcement Ticker settings updated successfully.');
    }

    public function posterPresentationSettings()
    {
        $settings = \App\Models\SiteSetting::where('group', 'poster_presentation')->pluck('value', 'key')->toArray();
        $guidelines = [];
        if (!empty($settings['poster_guidelines_json'])) {
            $guidelines = json_decode($settings['poster_guidelines_json'], true) ?: [];
        }
        return view('admin.poster_presentation.index', compact('settings', 'guidelines'));
    }

    public function updatePosterPresentationSettings(Request $request)
    {
        $settings = $request->except(['_token', 'poster_guideline_items', 'poster_guidelines_submitted']);
        foreach ($settings as $key => $value) {
            \App\Models\SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => is_array($value) ? json_encode($value) : $value, 'group' => 'poster_presentation']
            );
        }

        if ($request->has('poster_guideline_items') || $request->has('poster_guidelines_submitted')) {
            $items = array_values(array_filter(array_map('trim', $request->input('poster_guideline_items', [])), 'strlen'));
            \App\Models\SiteSetting::updateOrCreate(
                ['key' => 'poster_guidelines_json'],
                ['value' => json_encode($items), 'group' => 'poster_presentation']
            );
        }

        return back()->with('success', 'Poster Presentation content updated successfully.');
    }

    public function oralPresentationSettings()
    {
        $settings = \App\Models\SiteSetting::where('group', 'oral_presentation')->pluck('value', 'key')->toArray();
        $guidelines = [];
        if (!empty($settings['oral_guidelines_json'])) {
            $guidelines = json_decode($settings['oral_guidelines_json'], true) ?: [];
        }
        return view('admin.oral_presentation.index', compact('settings', 'guidelines'));
    }

    public function updateOralPresentationSettings(Request $request)
    {
        $settings = $request->except([
            '_token',
            'oral_guideline_items',
            'oral_guidelines_submitted',
            'oral_delivery_items',
            'oral_delivery_submitted',
            'oral_conduct_items',
            'oral_conduct_submitted',
        ]);
        foreach ($settings as $key => $value) {
            \App\Models\SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => is_array($value) ? json_encode($value) : $value, 'group' => 'oral_presentation']
            );
        }

        if ($request->has('oral_guideline_items') || $request->has('oral_guidelines_submitted')) {
            $items = array_values(array_filter(array_map('trim', $request->input('oral_guideline_items', [])), 'strlen'));
            \App\Models\SiteSetting::updateOrCreate(
                ['key' => 'oral_guidelines_json'],
                ['value' => json_encode($items), 'group' => 'oral_presentation']
            );
        }

        if ($request->has('oral_delivery_items') || $request->has('oral_delivery_submitted')) {
            $delivery = array_values(array_filter(array_map('trim', $request->input('oral_delivery_items', [])), 'strlen'));
            \App\Models\SiteSetting::updateOrCreate(
                ['key' => 'oral_delivery_items'],
                ['value' => json_encode($delivery), 'group' => 'oral_presentation']
            );
        }

        if ($request->has('oral_conduct_items') || $request->has('oral_conduct_submitted')) {
            $conduct = array_values(array_filter(array_map('trim', $request->input('oral_conduct_items', [])), 'strlen'));
            \App\Models\SiteSetting::updateOrCreate(
                ['key' => 'oral_conduct_items'],
                ['value' => json_encode($conduct), 'group' => 'oral_presentation']
            );
        }

        return back()->with('success', 'Oral Presentation content updated successfully.');
    }

    public function innovationPitchSettings()
    {
        $settings = \App\Models\SiteSetting::where('group', 'innovation_pitch')->pluck('value', 'key')->toArray();
        $guidelines = [];
        if (!empty($settings['pitch_guidelines_json'])) {
            $guidelines = json_decode($settings['pitch_guidelines_json'], true) ?: [];
        }
        return view('admin.innovation_pitch.index', compact('settings', 'guidelines'));
    }

    public function updateInnovationPitchSettings(Request $request)
    {
        $settings = $request->except(['_token', 'pitch_guideline_items', 'pitch_pres_items', 'pitch_pres_submitted']);
        foreach ($settings as $key => $value) {
            \App\Models\SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => is_array($value) ? json_encode($value) : $value, 'group' => 'innovation_pitch']
            );
        }

        if ($request->has('pitch_pres_items') || $request->has('pitch_pres_submitted')) {
            $pres = array_values(array_filter(array_map('trim', $request->input('pitch_pres_items', [])), 'strlen'));
            \App\Models\SiteSetting::updateOrCreate(
                ['key' => 'pitch_pres_items'],
                ['value' => json_encode($pres), 'group' => 'innovation_pitch']
            );
        }

        if ($request->has('pitch_guideline_items')) {
            $items = array_values(array_filter(array_map('trim', $request->input('pitch_guideline_items', [])), 'strlen'));
            \App\Models\SiteSetting::updateOrCreate(
                ['key' => 'pitch_guidelines_json'],
                ['value' => json_encode($items), 'group' => 'innovation_pitch']
            );
        }

        return back()->with('success', 'Innovation Pitch content updated successfully.');
    }

    public function hackathonSettings()
    {
        $settings = \App\Models\SiteSetting::where('group', 'hackathon')->pluck('value', 'key')->toArray();
        $guidelines = [];
        if (!empty($settings['hackathon_guidelines_json'])) {
            $guidelines = json_decode($settings['hackathon_guidelines_json'], true) ?: [];
        }
        return view('admin.hackathon.index', compact('settings', 'guidelines'));
    }

    public function updateHackathonSettings(Request $request)
    {
        $settings = $request->except([
            '_token',
            'hackathon_guideline_items',
            'hackathon_flyer_image',
            'hackathon_flyer_uploads',
            'existing_flyer_images',
            'hackathon_flyers_submitted',
        ]);
        foreach ($settings as $key => $value) {
            \App\Models\SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => is_array($value) ? json_encode($value) : $value, 'group' => 'hackathon']
            );
        }

        // Handle multi-image flyer CRUD (keep remaining existing + upload newly added + delete removed files)
        $existingJson = \App\Models\SiteSetting::where('key', 'hackathon_flyer_images')->value('value');
        $prevSingle = \App\Models\SiteSetting::where('key', 'hackathon_flyer_image')->value('value');
        $prevFlyers = $existingJson !== null
            ? (json_decode($existingJson, true) ?: [])
            : (!empty($prevSingle) ? [$prevSingle] : []);

        $keptFlyers = $request->has('hackathon_flyers_submitted')
            ? array_values(array_filter(array_map('trim', $request->input('existing_flyer_images', [])), 'strlen'))
            : $prevFlyers;

        foreach ($prevFlyers as $oldPath) {
            if (!in_array($oldPath, $keptFlyers, true)) {
                $this->deleteStoredFile($oldPath);
            }
        }

        if ($request->hasFile('hackathon_flyer_uploads')) {
            foreach ($request->file('hackathon_flyer_uploads') as $file) {
                if ($file && $file->isValid()) {
                    $keptFlyers[] = $this->safeUploadImage($file, 'event');
                }
            }
        }
        if ($request->hasFile('hackathon_flyer_image')) {
            $keptFlyers[] = $this->safeUploadImage($request->file('hackathon_flyer_image'), 'event');
        }

        $keptFlyers = array_values(array_unique(array_filter($keptFlyers)));

        \App\Models\SiteSetting::updateOrCreate(
            ['key' => 'hackathon_flyer_images'],
            ['value' => json_encode($keptFlyers), 'group' => 'hackathon']
        );
        \App\Models\SiteSetting::updateOrCreate(
            ['key' => 'hackathon_flyer_image'],
            ['value' => $keptFlyers[0] ?? '', 'group' => 'hackathon']
        );

        if ($request->has('hackathon_guideline_items')) {
            $items = array_values(array_filter(array_map('trim', $request->input('hackathon_guideline_items', [])), 'strlen'));
            \App\Models\SiteSetting::updateOrCreate(
                ['key' => 'hackathon_guidelines_json'],
                ['value' => json_encode($items), 'group' => 'hackathon']
            );
        }

        return back()->with('success', 'Hackathon content & posters updated successfully.');
    }

    // CMS: Partner Logos
    public function partnerLogosSettings()
    {
        $logos = \App\Models\PartnerLogo::orderBy('sort_order')->get();
        return view('admin.partner_logos.index', compact('logos'));
    }

    public function updatePartnerPageSettings(Request $request)
    {
        $scalarKeys = [
            'partner_strip_logo_height' => 'partner_strip',
            'partner_strip_speed' => 'partner_strip',
            'partner_strip_badge_text' => 'partner_strip',
            'funding_page_title' => 'partner_strip',
            'funding_page_sub' => 'partner_strip',
            'funding_sec_badge' => 'partner_strip',
            'funding_sec_title' => 'partner_strip',
            'knowledge_sec_badge' => 'partner_strip',
            'knowledge_sec_title' => 'partner_strip',
            'events_partner_sec_badge' => 'partner_strip',
            'events_partner_sec_title' => 'partner_strip',
            'tech_partner_sec_badge' => 'partner_strip',
            'tech_partner_sec_title' => 'partner_strip',
            'media_partner_sec_badge' => 'partner_strip',
            'media_partner_sec_title' => 'partner_strip',
            'partner_empty_text' => 'partner_strip',
        ];
        foreach ($scalarKeys as $key => $group) {
            if ($request->has($key)) {
                SiteSetting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $request->input($key), 'group' => $group]
                );
            }
        }

        $partnerGroups = [
            'funding_partner' => ['jsonKey' => 'funding_partners_json', 'submittedKey' => 'funding_partners_submitted', 'fallbackName' => 'Funding Partner'],
            'events_partner' => ['jsonKey' => 'events_partners_json', 'submittedKey' => 'events_partner_submitted', 'fallbackName' => 'Events Partner'],
            'tech_partner' => ['jsonKey' => 'tech_partners_json', 'submittedKey' => 'tech_partner_submitted', 'fallbackName' => 'Tech Partner'],
            'media_partner' => ['jsonKey' => 'media_partners_json', 'submittedKey' => 'media_partner_submitted', 'fallbackName' => 'Media Partner'],
        ];

        foreach ($partnerGroups as $prefix => $cfg) {
            if (!$request->has($cfg['submittedKey'])) {
                continue;
            }
            $names = $request->input("{$prefix}_names", []);
            $links = $request->input("{$prefix}_links", []);
            $existing = $request->input("{$prefix}_existing", []);
            $items = [];
            foreach ($names as $idx => $name) {
                $cleanName = trim((string)$name);
                $logoPath = $this->normalizeMediaPath($existing[$idx] ?? '');
                $uploaded = $request->file("{$prefix}_files.$idx");
                if ($uploaded && $uploaded->isValid()) {
                    $oldLogo = $logoPath;
                    $logoPath = $this->safeUploadImage($uploaded, 'partner_logos');
                    if ($oldLogo && $oldLogo !== $logoPath && str_contains($oldLogo, 'storage/')) {
                        $this->deleteStoredFile($oldLogo);
                    }
                }
                if ($cleanName === '' && $logoPath === '') {
                    continue;
                }
                $entry = [
                    'name' => $cleanName ?: $cfg['fallbackName'],
                    'logo' => $logoPath,
                ];
                $linkVal = trim((string)($links[$idx] ?? ''));
                if ($linkVal !== '') {
                    $entry['link'] = $linkVal;
                }
                $items[] = $entry;
            }
            SiteSetting::updateOrCreate(
                ['key' => $cfg['jsonKey']],
                ['value' => json_encode(array_values($items)), 'group' => 'partner_strip']
            );
        }

        return back()->with('success', 'Partner Strip & Partner Directory settings saved successfully.');
    }

    public function storePartnerLogo(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'link_url' => 'nullable|string',
        ]);

        $logoPath = '';
        if ($request->hasFile('logo')) {
            $logoPath = $this->safeUploadImage($request->file('logo'), 'partner_logos');
        }

        $maxSort = \App\Models\PartnerLogo::max('sort_order') ?? 0;

        \App\Models\PartnerLogo::create([
            'name' => $request->name,
            'logo_path' => $logoPath,
            'link_url' => $request->link_url ?? '/',
            'sort_order' => $maxSort + 1,
            'is_active' => true,
        ]);

        return back()->with('success', 'Partner logo added successfully.');
    }

    public function updatePartnerLogo(Request $request, $id)
    {
        $logo = \App\Models\PartnerLogo::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'link_url' => 'nullable|string',
        ]);

        $data = [
            'name' => $request->name,
            'link_url' => $request->link_url ?? '/',
            'is_active' => $request->has('is_active') ? true : false,
        ];

        if ($request->hasFile('logo')) {
            $oldLogo = $logo->logo_path;
            $data['logo_path'] = $this->safeUploadImage($request->file('logo'), 'partner_logos');
            if ($oldLogo && $oldLogo !== $data['logo_path']) {
                $this->deleteStoredFile($oldLogo);
            }
        }

        $logo->update($data);

        return back()->with('success', 'Partner logo updated successfully.');
    }

    public function destroyPartnerLogo($id)
    {
        $logo = \App\Models\PartnerLogo::findOrFail($id);
        $this->deleteStoredFile($logo->logo_path);
        $logo->delete();
        return back()->with('success', 'Partner logo deleted successfully.');
    }

    public function reorderPartnerLogos(Request $request)
    {
        $order = $request->input('order', []);
        foreach ($order as $index => $id) {
            \App\Models\PartnerLogo::where('id', $id)->update(['sort_order' => $index + 1]);
        }
        return response()->json(['status' => 'success']);
    }

    private function normalizeMediaPath(?string $path): string
    {
        $clean = trim(str_replace('\\', '/', (string) $path));
        if ($clean === '') {
            return '';
        }

        return preg_replace('#^/?storage-file/#', 'storage/', $clean);
    }

    private function safeUploadImage($file, $subfolder = 'uploads', $customFilename = null)
    {
        $cleanSub = trim(str_replace('\\', '/', (string) $subfolder), '/');
        $cleanSub = preg_replace('#^(public/|storage/|storage-file/|images/)+#', '', $cleanSub);
        if ($cleanSub === '' || $cleanSub === 'images') {
            $cleanSub = 'uploads';
        }

        if ($customFilename) {
            $filename = preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($customFilename));
        } else {
            $origName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $ext = strtolower((string) $file->getClientOriginalExtension());
            if ($ext === '') {
                try {
                    $ext = strtolower((string) $file->guessExtension());
                } catch (\Throwable $e) {
                    $ext = '';
                }
            }
            if ($ext === '') {
                $ext = 'png';
            }
            $cleanBase = preg_replace('/[^a-zA-Z0-9_-]/', '_', $origName);
            $cleanBase = trim(preg_replace('/_+/', '_', $cleanBase), '_') ?: 'image';
            $filename = time() . '_' . mt_rand(1000, 9999) . '_' . substr($cleanBase, 0, 80) . '.' . $ext;
        }

        $storageDir = storage_path('app/public/' . $cleanSub);
        if (!is_dir($storageDir)) {
            @mkdir($storageDir, 0755, true);
        }

        $storedPath = $cleanSub . '/' . $filename;
        try {
            $stored = $file->storeAs($cleanSub, $filename, 'public');
            if ($stored) {
                $storedPath = ltrim(str_replace('\\', '/', $stored), '/');
            }
        } catch (\Throwable $e) {
            try {
                $file->move($storageDir, $filename);
            } catch (\Throwable $moveEx) {
                \Illuminate\Support\Facades\Log::error('safeUploadImage failed: ' . $moveEx->getMessage());
                throw $moveEx;
            }
        }

        $fullPath = storage_path('app/public/' . $storedPath);
        if (@is_file($fullPath)) {
            @chmod($fullPath, 0644);
        }

        return 'storage/' . $storedPath;
    }

    private function deleteStoredFile(?string $path): void
    {
        if (empty($path) || !is_string($path)) {
            return;
        }
        $clean = ltrim(str_replace('\\', '/', trim($path)), '/');
        if (!str_starts_with($clean, 'storage/') && !str_starts_with($clean, 'storage-file/')) {
            return;
        }
        $diskRel = preg_replace('#^(storage-file/|storage/|public/)+#', '', $clean);
        if ($diskRel === '' || str_contains($diskRel, '..')) {
            return;
        }
        try {
            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($diskRel)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($diskRel);
            }
        } catch (\Throwable $e) {
            // Ignore cleanup errors
        }
    }

    private function cleanupUnreferencedStallMedia(array $candidateOldPaths): void
    {
        $candidateOldPaths = array_values(array_unique(array_filter(array_map(
            fn ($p) => $this->normalizeMediaPath($p),
            $candidateOldPaths
        ))));
        if (empty($candidateOldPaths)) {
            return;
        }

        $stillReferenced = [];
        $jsonRows = \App\Models\SiteSetting::whereIn('key', [
            'stall_home_brochures_json',
            'stall_brochures_json',
            'stall_sponsors_json',
            'stall_details_flyers_json',
        ])->pluck('value');

        foreach ($jsonRows as $raw) {
            $items = json_decode((string) $raw, true);
            if (is_array($items)) {
                foreach ($items as $item) {
                    if (!empty($item['image'])) {
                        $stillReferenced[$this->normalizeMediaPath($item['image'])] = true;
                    }
                    if (!empty($item['logo'])) {
                        $stillReferenced[$this->normalizeMediaPath($item['logo'])] = true;
                    }
                }
            }
        }

        foreach ($candidateOldPaths as $oldPath) {
            if (!isset($stillReferenced[$oldPath])) {
                $this->deleteStoredFile($oldPath);
            }
        }
    }

    public function homeBrochuresSettings()
    {
        $settings = \App\Models\SiteSetting::where('group', 'stall_booking')->pluck('value', 'key')->toArray();
        $homeBrochures = !empty($settings['stall_home_brochures_json']) ? (json_decode($settings['stall_home_brochures_json'], true) ?: []) : [];

        return view('admin.home_brochures.index', compact('settings', 'homeBrochures'));
    }

    public function updateHomeBrochuresSettings(Request $request)
    {
        $keys = [
            'stall_home_show',
            'stall_home_title',
            'stall_home_btn_label',
            'stall_home_btn_url',
            'stall_home_btn_show',
        ];
        foreach ($keys as $key) {
            if ($request->has($key)) {
                \App\Models\SiteSetting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $request->input($key), 'group' => 'stall_booking']
                );
            }
        }

        // Guard brochure card array so partial scalar updates don't wipe existing brochure images
        if ($request->has('home_brochures_submitted') || $request->has('home_brochure_titles') || $request->has('home_brochure_existing_images') || $request->hasFile('home_brochure_files')) {
            $oldPaths = [];
            $rawOld = \App\Models\SiteSetting::where('key', 'stall_home_brochures_json')->value('value');
            $decodedOld = json_decode((string) $rawOld, true);
            if (is_array($decodedOld)) {
                foreach ($decodedOld as $entry) {
                    if (!empty($entry['image'])) {
                        $oldPaths[] = $entry['image'];
                    }
                }
            }

            $hbTitles = $request->input('home_brochure_titles', []);
            $hbUrls = $request->input('home_brochure_urls', []);
            $hbExistingImages = $request->input('home_brochure_existing_images', []);
            $hbUploadedFiles = $request->file('home_brochure_files', []);

            $homeBrochures = [];
            $hbCount = max(count($hbTitles), count($hbExistingImages), is_array($hbUploadedFiles) ? count($hbUploadedFiles) : 0);
            for ($idx = 0; $idx < $hbCount; $idx++) {
                $title = trim((string) ($hbTitles[$idx] ?? ''));
                $imgPath = $this->normalizeMediaPath($hbExistingImages[$idx] ?? '');
                $uploaded = $request->file("home_brochure_files.$idx");

                if ($uploaded && $uploaded->isValid()) {
                    $imgPath = $this->safeUploadImage($uploaded, 'stall_booking');
                }

                if ($imgPath === '') {
                    continue;
                }

                $homeBrochures[] = [
                    'title' => $title !== '' ? $title : 'Notification',
                    'url' => trim((string) ($hbUrls[$idx] ?? '/page/stall-booking-details')) ?: '/page/stall-booking-details',
                    'image' => $imgPath,
                ];
            }

            \App\Models\SiteSetting::updateOrCreate(
                ['key' => 'stall_home_brochures_json'],
                ['value' => json_encode(array_values($homeBrochures)), 'group' => 'stall_booking']
            );

            $this->cleanupUnreferencedStallMedia($oldPaths);
        }

        return back()->with('success', 'Home Notification updated successfully.');
    }

    public function stallBookingSettings()
    {
        $settings = \App\Models\SiteSetting::where('group', 'stall_booking')->pluck('value', 'key')->toArray();
        $brochures = !empty($settings['stall_brochures_json']) ? (json_decode($settings['stall_brochures_json'], true) ?: []) : [];
        $sponsors = !empty($settings['stall_sponsors_json']) ? (json_decode($settings['stall_sponsors_json'], true) ?: []) : [];
        $homeBrochures = !empty($settings['stall_home_brochures_json']) ? (json_decode($settings['stall_home_brochures_json'], true) ?: []) : [];

        return view('admin.stall_booking.index', compact('settings', 'brochures', 'sponsors', 'homeBrochures'));
    }

    public function updateStallBookingSettings(Request $request)
    {
        $keys = [
            'stall_banner_title',
            'stall_banner_subtitle',
            'stall_empty_text',
            'stall_sponsors_badge',
            'stall_sponsors_title',
            'stall_cta_text',
            'stall_cta_btn_label',
            'stall_cta_btn_url',
        ];
        foreach ($keys as $key) {
            if ($request->has($key)) {
                \App\Models\SiteSetting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $request->input($key), 'group' => 'stall_booking']
                );
            }
        }

        // Collect previously stored paths so replaced/removed uploads can be cleaned up
        $oldPaths = [];
        $existingSettings = \App\Models\SiteSetting::whereIn('key', [
            'stall_brochures_json',
            'stall_sponsors_json',
        ])->pluck('value');
        foreach ($existingSettings as $rawJson) {
            $decoded = json_decode((string) $rawJson, true);
            if (is_array($decoded)) {
                foreach ($decoded as $entry) {
                    if (!empty($entry['image'])) {
                        $oldPaths[] = $entry['image'];
                    }
                    if (!empty($entry['logo'])) {
                        $oldPaths[] = $entry['logo'];
                    }
                }
            }
        }

        // Process Our Sponsors / Stall Flyers (CRUD)
        $bTitles = $request->input('brochure_titles', []);
        $bExistingImages = $request->input('brochure_existing_images', []);
        $bUploadedFiles = $request->file('brochure_files', []);

        $brochures = [];
        $bCount = max(count($bTitles), count($bExistingImages), is_array($bUploadedFiles) ? count($bUploadedFiles) : 0);
        for ($idx = 0; $idx < $bCount; $idx++) {
            $title = trim((string) ($bTitles[$idx] ?? ''));
            $imgPath = $this->normalizeMediaPath($bExistingImages[$idx] ?? '');
            $uploaded = $request->file("brochure_files.$idx");

            if ($uploaded && $uploaded->isValid()) {
                $imgPath = $this->safeUploadImage($uploaded, 'stall_booking');
            }

            if ($imgPath === '') {
                continue;
            }

            $brochures[] = [
                'title' => $title !== '' ? $title : 'Conference Brochure',
                'image' => $imgPath,
            ];
        }

        if ($request->hasFile('new_brochure_file') && $request->file('new_brochure_file')->isValid()) {
            $imgPath = $this->safeUploadImage($request->file('new_brochure_file'), 'stall_booking');
            $newTitle = trim((string) $request->input('new_brochure_title', ''));
            $brochures[] = [
                'title' => $newTitle !== '' ? $newTitle : 'Conference Brochure',
                'image' => $imgPath,
            ];
        }

        \App\Models\SiteSetting::updateOrCreate(
            ['key' => 'stall_brochures_json'],
            ['value' => json_encode(array_values($brochures)), 'group' => 'stall_booking']
        );

        // Process Sponsors Partner Logos only when submitted
        if ($request->has('sponsors_submitted') || $request->has('sponsor_names')) {
            $sNames = $request->input('sponsor_names', []);
            $sLinks = $request->input('sponsor_links', []);
            $sExistingLogos = $request->input('sponsor_existing_logos', []);
            $sUploadedFiles = $request->file('sponsor_files', []);

            $sponsors = [];
            $sCount = max(count($sNames), count($sExistingLogos), is_array($sUploadedFiles) ? count($sUploadedFiles) : 0);
            for ($idx = 0; $idx < $sCount; $idx++) {
                $name = trim((string) ($sNames[$idx] ?? ''));
                $logoPath = $this->normalizeMediaPath($sExistingLogos[$idx] ?? '');
                $uploaded = $request->file("sponsor_files.$idx");

                if ($uploaded && $uploaded->isValid()) {
                    $logoPath = $this->safeUploadImage($uploaded, 'sponsors');
                }

                if ($logoPath === '') {
                    continue;
                }

                $sponsors[] = [
                    'name' => $name !== '' ? $name : 'Sponsor Partner',
                    'link' => trim((string) ($sLinks[$idx] ?? '#')) ?: '#',
                    'logo' => $logoPath,
                ];
            }

            if ($request->hasFile('new_sponsor_file') && $request->file('new_sponsor_file')->isValid()) {
                $logoPath = $this->safeUploadImage($request->file('new_sponsor_file'), 'sponsors');
                $newName = trim((string) $request->input('new_sponsor_name', ''));
                $sponsors[] = [
                    'name' => $newName !== '' ? $newName : 'Sponsor Partner',
                    'link' => trim((string) $request->input('new_sponsor_link', '#')) ?: '#',
                    'logo' => $logoPath,
                ];
            }

            \App\Models\SiteSetting::updateOrCreate(
                ['key' => 'stall_sponsors_json'],
                ['value' => json_encode(array_values($sponsors)), 'group' => 'stall_booking']
            );
        }

        $this->cleanupUnreferencedStallMedia($oldPaths);

        return back()->with('success', 'Our Sponsors settings updated successfully.');
    }

    public function conferenceBrochuresSettings()
    {
        return redirect()->route('admin.stall_booking_details');
    }

    public function updateConferenceBrochuresSettings(Request $request)
    {
        return $this->updateStallBookingDetailsSettings($request);
    }

    public function stallBookingDetailsSettings()
    {
        $detailsSettings = \App\Models\SiteSetting::where('group', 'stall_booking_details')->pluck('value', 'key')->toArray();
        $stallSettings = \App\Models\SiteSetting::where('group', 'stall_booking')->pluck('value', 'key')->toArray();
        $settings = array_merge($stallSettings, $detailsSettings);

        $homeBrochures = !empty($stallSettings['stall_home_brochures_json']) ? (json_decode($stallSettings['stall_home_brochures_json'], true) ?: []) : [];
        $detailsFlyers = !empty($detailsSettings['stall_details_flyers_json'])
            ? (json_decode($detailsSettings['stall_details_flyers_json'], true) ?: [])
            : $homeBrochures;

        return view('admin.stall_booking.details', compact('settings', 'homeBrochures', 'detailsFlyers'));
    }

    public function updateStallBookingDetailsSettings(Request $request)
    {
        // 1. Details Page Banner & Content settings
        $detailsKeys = [
            'stall_details_badge',
            'stall_details_title',
            'stall_details_subtitle',
            'stall_details_empty_text',
            'stall_details_heading',
            'stall_details_content',
        ];
        foreach ($detailsKeys as $key) {
            if ($request->has($key)) {
                \App\Models\SiteSetting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $request->input($key), 'group' => 'stall_booking_details']
                );
            }
        }

        // Collect previously stored paths for cleanup
        $oldPaths = [];
        $oldDetailsRaw = \App\Models\SiteSetting::where('key', 'stall_details_flyers_json')->value('value');
        $oldDetailsDecoded = $oldDetailsRaw ? json_decode((string) $oldDetailsRaw, true) : [];
        if (is_array($oldDetailsDecoded)) {
            foreach ($oldDetailsDecoded as $entry) {
                if (!empty($entry['image'])) {
                    $oldPaths[] = $entry['image'];
                }
            }
        }

        // 2. Home Section Controls & Brochures (only update if submitted)
        if ($request->has('home_brochures_submitted') || $request->has('home_brochure_titles') || $request->has('stall_home_title')) {
            $stallKeys = [
                'stall_home_show',
                'stall_home_title',
                'stall_home_btn_label',
                'stall_home_btn_url',
                'stall_home_btn_show',
            ];
            foreach ($stallKeys as $key) {
                if ($request->has($key)) {
                    \App\Models\SiteSetting::updateOrCreate(
                        ['key' => $key],
                        ['value' => $request->input($key), 'group' => 'stall_booking']
                    );
                }
            }

            $oldHomeRaw = \App\Models\SiteSetting::where('key', 'stall_home_brochures_json')->value('value');
            $oldHomeDecoded = $oldHomeRaw ? json_decode((string) $oldHomeRaw, true) : [];
            if (is_array($oldHomeDecoded)) {
                foreach ($oldHomeDecoded as $entry) {
                    if (!empty($entry['image'])) {
                        $oldPaths[] = $entry['image'];
                    }
                }
            }

            if ($request->has('home_brochure_titles') || $request->has('home_brochure_existing_images') || $request->hasFile('home_brochure_files')) {
                $hbTitles = $request->input('home_brochure_titles', []);
                $hbUrls = $request->input('home_brochure_urls', []);
                $hbExistingImages = $request->input('home_brochure_existing_images', []);
                $hbUploadedFiles = $request->file('home_brochure_files', []);

                $homeBrochures = [];
                $hbCount = max(count($hbTitles), count($hbExistingImages), is_array($hbUploadedFiles) ? count($hbUploadedFiles) : 0);
                for ($idx = 0; $idx < $hbCount; $idx++) {
                    $title = trim((string) ($hbTitles[$idx] ?? ''));
                    $imgPath = $this->normalizeMediaPath($hbExistingImages[$idx] ?? '');
                    $uploaded = $request->file("home_brochure_files.$idx");

                    if ($uploaded && $uploaded->isValid()) {
                        $imgPath = $this->safeUploadImage($uploaded, 'stall_booking');
                    }

                    if ($imgPath === '') {
                        continue;
                    }

                    $homeBrochures[] = [
                        'title' => $title !== '' ? $title : 'Conference Brochure',
                        'url' => trim((string) ($hbUrls[$idx] ?? '/page/stall-booking-details')) ?: '/page/stall-booking-details',
                        'image' => $imgPath,
                    ];
                }

                \App\Models\SiteSetting::updateOrCreate(
                    ['key' => 'stall_home_brochures_json'],
                    ['value' => json_encode(array_values($homeBrochures)), 'group' => 'stall_booking']
                );
            }
        }

        // 4. Stall Booking Details Page Flyers (CRUD)
        if ($request->has('details_flyers_submitted')) {
            $dfTitles = $request->input('details_flyer_titles', []);
            $dfExisting = $request->input('details_flyer_existing_images', []);
            $detailsFlyers = [];
            $dfCount = max(count($dfTitles), count($dfExisting));
            for ($idx = 0; $idx < $dfCount; $idx++) {
                $dfTitle = trim((string)($dfTitles[$idx] ?? ''));
                $dfImg = $this->normalizeMediaPath($dfExisting[$idx] ?? '');
                $dfFile = $request->file("details_flyer_files.$idx");
                if ($dfFile && $dfFile->isValid()) {
                    $dfImg = $this->safeUploadImage($dfFile, 'stall_booking');
                }
                if ($dfImg === '') continue;
                $detailsFlyers[] = [
                    'title' => $dfTitle !== '' ? $dfTitle : 'Stall Booking & Merchandise Flyer',
                    'image' => $dfImg,
                ];
            }
            \App\Models\SiteSetting::updateOrCreate(
                ['key' => 'stall_details_flyers_json'],
                ['value' => json_encode(array_values($detailsFlyers)), 'group' => 'stall_booking_details']
            );
        }

        $this->cleanupUnreferencedStallMedia($oldPaths);

        return back()->with('success', 'Stall Booking & Merchandise settings updated successfully.');
    }

    public function visitSettings()
    {
        $settings = \App\Models\SiteSetting::where('group', 'visit')->pluck('value', 'key')->toArray();
        
        if (array_key_exists('visit_places_json', $settings)) {
            $places = json_decode((string) $settings['visit_places_json'], true) ?: [];
        } else {
            $places = [
                ['title' => 'Marina Beach', 'image' => 'images/marina_beach.jpg', 'desc' => 'One of India’s longest urban beaches and an iconic landmark of Chennai.'],
                ['title' => 'Kapaleeshwarar Temple, Mylapore', 'image' => 'images/kapaleeshwarar_temple.jpg', 'desc' => 'A historic temple showcasing traditional Dravidian architecture.'],
                ['title' => 'Santhome Basilica', 'image' => 'images/santhome_basilica.jpg', 'desc' => 'A significant Christian heritage site built over the traditional tomb of St. Thomas the Apostle.'],
                ['title' => 'Fort St. George', 'image' => 'images/fort_st_george.jpg', 'desc' => 'A historic colonial landmark and an important part of Chennai’s history.'],
                ['title' => 'Government Museum, Egmore', 'image' => 'images/government_museum.jpg', 'desc' => 'Home to an extensive collection of archaeology, art and bronze sculptures.'],
                ['title' => 'Elliot’s Beach, Besant Nagar', 'image' => 'images/elliots_beach.jpg', 'desc' => 'A popular destination for a relaxing evening by the sea.'],
                ['title' => 'Guindy National Park', 'image' => 'images/guindy_national_park.jpg', 'desc' => 'A unique urban national park known for its native flora and fauna.'],
                ['title' => 'Chennai Rail Museum', 'image' => 'images/chennai_rail_museum.jpg', 'desc' => 'Showcasing India’s railway heritage through vintage locomotives and exhibits.'],
                ['title' => 'DakshinaChitra', 'image' => 'images/dakshinachitra.jpg', 'desc' => 'A cultural museum showcasing the traditional architecture, crafts and lifestyles of South India.'],
                ['title' => 'Birla Planetarium', 'image' => 'images/birla_planetarium.jpg', 'desc' => 'A popular destination for astronomy and science enthusiasts.'],
                ['title' => 'Arignar Anna Zoological Park (Vandalur)', 'image' => 'images/arignar_anna_zoological_park.jpg', 'desc' => 'One of India’s largest zoological parks, home to diverse wildlife and natural habitats.'],
                ['title' => 'Cholamandal Artists’ Village', 'image' => 'images/cholamandal_artists_village.jpg', 'desc' => 'A renowned artists’ community showcasing contemporary Indian art, sculptures and creative works.'],
                ['title' => 'Theosophical Society, Adyar', 'image' => 'images/theosophical_society.jpg', 'desc' => 'A peaceful heritage space known for its lush greenery, gardens and serene surroundings.'],
                ['title' => 'Semmozhi Poonga', 'image' => 'images/semmozhi_poonga.jpg', 'desc' => 'A vibrant botanical garden in the heart of Chennai with a wide collection of exotic plants.']
            ];
        }

        return view('admin.visit.index', compact('settings', 'places'));
    }

    public function updateVisitSettings(Request $request)
    {
        $keys = ['visit_hero_title', 'visit_section_title', 'visit_section_subtitle', 'visit_quote_text'];
        foreach ($keys as $key) {
            if ($request->has($key)) {
                \App\Models\SiteSetting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $request->input($key), 'group' => 'visit']
                );
            }
        }

        // Process places list
        $titles = $request->input('place_titles', []);
        $descs = $request->input('place_descs', []);
        $existingImages = $request->input('place_existing_images', []);
        $uploadedImages = $request->file('place_new_images', []);

        $places = [];
        foreach ($titles as $idx => $title) {
            if (empty(trim($title))) continue;

            $imgPath = $this->normalizeMediaPath($existingImages[$idx] ?? '');
            $uploaded = $request->file("place_new_images.$idx");
            if ($uploaded && $uploaded->isValid()) {
                $oldImg = $imgPath;
                $imgPath = $this->safeUploadImage($uploaded, 'visit');
                if ($oldImg && $oldImg !== $imgPath) {
                    $this->deleteStoredFile($oldImg);
                }
            }

            if ($imgPath === '') {
                $imgPath = 'images/marina_beach.jpg';
            }

            $places[] = [
                'title' => trim($title),
                'desc' => trim($descs[$idx] ?? ''),
                'image' => $imgPath
            ];
        }

        // Check if adding new place item
        if ($request->filled('new_place_title')) {
            $newImgPath = 'images/marina_beach.jpg';
            if ($request->hasFile('new_place_image') && $request->file('new_place_image')->isValid()) {
                $newImgPath = $this->safeUploadImage($request->file('new_place_image'), 'visit');
            }
            $places[] = [
                'title' => trim($request->input('new_place_title')),
                'desc' => trim($request->input('new_place_desc', '')),
                'image' => $newImgPath
            ];
        }

        \App\Models\SiteSetting::updateOrCreate(
            ['key' => 'visit_places_json'],
            ['value' => json_encode(array_values($places)), 'group' => 'visit']
        );

        return back()->with('success', 'Visit and Places of Interest settings updated successfully.');
    }

    // CMS: Admin Account, Change Password & Login Portal Branding
    public function accountSettings()
    {
        $user = Auth::user();
        $admins = User::where('is_admin', true)->orderBy('id')->get();
        $settings = SiteSetting::pluck('value', 'key')->toArray();
        return view('admin.account.index', compact('user', 'admins', 'settings'));
    }

    public function updateOwnAccount(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'current_password' => ['nullable', 'required_with:new_password', 'string'],
            'new_password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        if ($request->filled('new_password')) {
            if (!Hash::check($request->input('current_password'), $user->password)) {
                return back()->withErrors(['current_password' => 'Your current password is incorrect.'])->withInput();
            }
            $user->password = $request->input('new_password');
        }

        $user->name = trim($request->input('name'));
        $user->email = trim($request->input('email'));
        $user->save();

        return back()->with('success', 'Your admin profile' . ($request->filled('new_password') ? ' and password' : '') . ' updated successfully.');
    }

    public function updateLoginPortalSettings(Request $request)
    {
        $keys = [
            'login_page_title',
            'login_heading',
            'login_subtitle',
            'login_email_label',
            'login_password_label',
            'login_btn_text',
            'login_back_text',
        ];
        foreach ($keys as $key) {
            if ($request->has($key)) {
                SiteSetting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $request->input($key), 'group' => 'admin_portal']
                );
            }
        }

        if ($request->boolean('remove_login_logo')) {
            $oldLogo = SiteSetting::where('key', 'login_logo')->value('value');
            if ($oldLogo) {
                $this->deleteStoredFile($oldLogo);
            }
            SiteSetting::updateOrCreate(['key' => 'login_logo'], ['value' => '', 'group' => 'admin_portal']);
        } elseif ($request->hasFile('login_logo') && $request->file('login_logo')->isValid()) {
            $oldLogo = SiteSetting::where('key', 'login_logo')->value('value');
            $logoPath = $this->safeUploadImage($request->file('login_logo'), 'settings');
            if ($oldLogo && $oldLogo !== $logoPath) {
                $this->deleteStoredFile($oldLogo);
            }
            SiteSetting::updateOrCreate(['key' => 'login_logo'], ['value' => $logoPath, 'group' => 'admin_portal']);
        }

        return back()->with('success', 'Admin Login Portal branding saved successfully.');
    }

    public function storeAdminUser(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $admin = new User([
            'name' => trim($request->input('name')),
            'email' => trim($request->input('email')),
            'password' => $request->input('password'),
        ]);
        $admin->is_admin = true;
        $admin->save();

        return back()->with('success', 'New admin user created successfully.');
    }

    public function updateAdminUser(Request $request, $id)
    {
        $target = User::findOrFail($id);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $target->id],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $target->name = trim($request->input('name'));
        $target->email = trim($request->input('email'));
        if ($request->filled('password')) {
            $target->password = $request->input('password');
        }
        $target->save();

        return back()->with('success', 'Admin account "' . $target->name . '" updated successfully.');
    }

    public function destroyAdminUser($id)
    {
        $target = User::findOrFail($id);
        if ((int)$target->id === (int)Auth::id()) {
            return back()->withErrors(['admin_delete' => 'You cannot delete the currently signed-in admin account.']);
        }
        if (User::where('is_admin', true)->count() <= 1) {
            return back()->withErrors(['admin_delete' => 'At least one admin account must remain active.']);
        }

        $target->delete();
        return back()->with('success', 'Admin user deleted successfully.');
    }
}




