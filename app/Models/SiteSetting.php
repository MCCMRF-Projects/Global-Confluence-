<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $guarded = [];

    public function getValueAttribute($value)
    {
        if (!is_string($value) || !str_contains($value, 'storage-file')) {
            return $value;
        }

        return str_replace(
            ['storage-file\\/', 'storage-file/'],
            ['storage\\/', 'storage/'],
            $value
        );
    }

    /**
     * Build the default header navigation menu structure when nav_menu_items_json is not saved.
     */
    public static function defaultNavMenuItems(array $settings): array
    {
        return [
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
                'label' => $settings['nav_experts_label'] ?? 'Speakers',
                'url' => $settings['nav_experts_url'] ?? '#',
                'show' => ($settings['nav_experts_show'] ?? '1') == '1' ? '1' : '0',
                'children' => [
                    ['label' => $settings['nav_keynote_label'] ?? 'Keynote Speakers', 'url' => $settings['nav_keynote_url'] ?? '/keynote-speakers', 'show' => ($settings['nav_keynote_show'] ?? '1') == '1' ? '1' : '0', 'style' => 'normal'],
                    ['label' => $settings['nav_distinguished_label'] ?? 'Distinguished Speakers', 'url' => $settings['nav_distinguished_url'] ?? '/distinguished-speakers', 'show' => ($settings['nav_distinguished_show'] ?? '1') == '1' ? '1' : '0', 'style' => 'normal'],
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

    /**
     * Escape a speaker section heading and wrap the word "Speakers" in a highlight span.
     */
    public static function formatSpeakerHeading(string $heading, string $spanColor = ''): string
    {
        $escaped = e($heading);
        if (str_contains(strtoupper($heading), 'SPEAKERS')) {
            $openTag = $spanColor !== '' ? '<span style="color: ' . e($spanColor) . ';">' : '<span>';
            return (string) preg_replace('/(SPEAKERS)/i', $openTag . '$1</span>', $escaped, 1);
        }

        return $escaped;
    }
}
