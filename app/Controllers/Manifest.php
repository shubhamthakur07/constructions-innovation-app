<?php

namespace App\Controllers;

use App\Models\SettingsModel;

class Manifest extends BaseController
{
    public function index()
    {
        $settingsModel = new SettingsModel();
        $settings = [];
        foreach ($settingsModel->findAll() as $row) {
            $settings[$row['key']] = $row['value'];
        }

        $manifest = [
            'name' => $settings['app_name'] ?? $settings['site_name'] ?? 'Constructions Innovation',
            'short_name' => $settings['app_short_name'] ?? 'Constructions',
            'start_url' => base_url(),
            'display' => $settings['display_mode'] ?? 'standalone',
            'background_color' => $settings['background_color'] ?? '#ffffff',
            'theme_color' => $settings['theme_color'] ?? '#ff6600',
            'icons' => []
        ];

        if (!empty($settings['pwa_icon_192'])) {
            $manifest['icons'][] = [
                'src' => base_url($settings['pwa_icon_192']),
                'sizes' => '192x192',
                'type' => 'image/png'
            ];
        }

        if (!empty($settings['pwa_icon_512'])) {
            $manifest['icons'][] = [
                'src' => base_url($settings['pwa_icon_512']),
                'sizes' => '512x512',
                'type' => 'image/png'
            ];
        }

        // If no icons defined, provide at least one default if possible or leave empty
        // Chromium requires at least one icon for installability
        $this->response->removeHeader('Cache-Control');
        $this->response->removeHeader('Pragma');
        $this->response->setHeader('Cache-Control', 'public, max-age=300, s-maxage=3600');

        return $this->response->setJSON($manifest);
    }
}
