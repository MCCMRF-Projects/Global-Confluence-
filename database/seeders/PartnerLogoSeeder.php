<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PartnerLogo;

class PartnerLogoSeeder extends Seeder
{
    public function run(): void
    {
        // Remove old invalid test entries
        PartnerLogo::whereIn('name', ['---', '77', 'test', 'Test'])->delete();

        // Only populate initial partner logos if none exist yet (never overwrite dynamic admin uploads)
        if (PartnerLogo::count() > 0) {
            return;
        }

        $defaultLogos = [
            [
                'name' => 'Microbiologists Society, India',
                'logo_path' => 'images/microbiologists_society.png',
                'link_url' => 'https://microbiosoc.org',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'MCC - MRF Innovation Park',
                'logo_path' => 'images/1791374861_ChatGPT_Image_Oct_5__2026__05_34_56_PM.png',
                'link_url' => 'https://mcc.edu.in',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Mazumdar Shaw Medical Foundation (MSMF)',
                'logo_path' => 'images/msmf_logo2.png',
                'link_url' => 'https://msmf.org',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Madras Christian College (MCC)',
                'logo_path' => 'images/MMC-LOGO-2.jpg',
                'link_url' => 'https://mcc.edu.in',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'National Institute of Siddha (NIS)',
                'logo_path' => 'images/nis-logo-transparent.png',
                'link_url' => 'https://nischennai.org',
                'sort_order' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($defaultLogos as $logo) {
            PartnerLogo::updateOrCreate(
                ['name' => $logo['name']],
                $logo
            );
        }
    }
}
