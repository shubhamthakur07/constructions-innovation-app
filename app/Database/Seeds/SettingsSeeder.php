<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run()
    {
        $data = [
            // General
            ['key' => 'site_name', 'value' => 'Constructions Innovation'],
            ['key' => 'site_email', 'value' => 'info@constructions-innovation.com'],
            ['key' => 'site_phone', 'value' => '+1 (555) 123-4567'],
            ['key' => 'site_address', 'value' => '123 Innovation Blvd, Tech City, TC 90210'],
            ['key' => 'footer_text', 'value' => 'Building the future with innovation and excellence.'],

            // Social
            ['key' => 'facebook_url', 'value' => 'https://facebook.com'],
            ['key' => 'twitter_url', 'value' => 'https://twitter.com'],
            ['key' => 'instagram_url', 'value' => 'https://instagram.com'],
            ['key' => 'linkedin_url', 'value' => 'https://linkedin.com'],

            // SEO
            ['key' => 'meta_description', 'value' => 'Constructions Innovation delivers top-tier building solutions, combining modern design with sustainable practices.'],
            ['key' => 'meta_keywords', 'value' => 'construction, innovation, building, architecture, sustainable, modern'],
            ['key' => 'org_name', 'value' => 'Constructions Innovation Ltd.'],
            ['key' => 'org_contact', 'value' => '+1-800-555-0199'],

            // PWA
            ['key' => 'app_name', 'value' => 'Constructions Innovation App'],
            ['key' => 'app_short_name', 'value' => 'Constructions'],
            ['key' => 'theme_color', 'value' => '#ff6600'],
            ['key' => 'background_color', 'value' => '#ffffff'],
            ['key' => 'display_mode', 'value' => 'standalone'],
        ];

        $db = \Config\Database::connect();
        $builder = $db->table('settings');

        foreach ($data as $row) {
            $exists = $builder->where('key', $row['key'])->countAllResults();
            if (!$exists) {
                $builder->insert($row);
            }
        }
    }
}