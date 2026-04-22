<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SettingsModel;

class Settings extends BaseController
{
    protected $settingsModel;

    public function __construct()
    {
        $this->settingsModel = new SettingsModel();
    }

    public function index()
    {
        $settings = $this->settingsModel->findAll();
        $settingsMap = [];
        foreach ($settings as $setting) {
            $settingsMap[$setting['key']] = $setting['value'];
        }

        $data = [
            'title' => lang('App.website_settings'),
            'settings' => $settingsMap,
            'mapboxAccessToken' => getenv('MAPBOX_ACCESS_TOKEN'),
        ];

        return view('admin/settings/index', $data);
    }

    public function update()
    {
        // General text settings
        // General & SEO & PWA text settings
        $textFields = [
            'site_name',
            'site_email',
            'site_phone',
            'site_address',
            'facebook_url',
            'twitter_url',
            'instagram_url',
            'linkedin_url',
            'footer_text',
            'google_analytics',
            'header_scripts',
            'footer_scripts',
            // SEO
            'meta_description',
            'meta_keywords',
            'org_name',
            'org_contact',
            // PWA
            'app_name',
            'app_short_name',
            'theme_color',
            'background_color',
            'display_mode'
        ];

        foreach ($textFields as $field) {
            $val = $this->request->getPost($field);
            if ($val !== null) {
                $this->settingsModel->setValue($field, $val);
            }
        }

        // Mapbox Coordinates
        $this->settingsModel->setValue('map_lat', $this->request->getPost('map_lat'));
        $this->settingsModel->setValue('map_lng', $this->request->getPost('map_lng'));

        // Process Custom Social Links
        $customPlatforms = $this->request->getPost('custom_social_platform');
        $customUrls = $this->request->getPost('custom_social_url');
        $customIcons = $this->request->getPost('custom_social_icon');

        $customLinks = [];
        if (is_array($customPlatforms)) {
            for ($i = 0; $i < count($customPlatforms); $i++) {
                // Only save if platform and URL are provided
                if (!empty($customPlatforms[$i]) || !empty($customUrls[$i]) || !empty($customIcons[$i])) {
                    if (!empty($customUrls[$i])) {
                        $customLinks[] = [
                            'platform' => $customPlatforms[$i] ?? '',
                            'url' => $customUrls[$i] ?? '',
                            'icon' => $customIcons[$i] ?? ''
                        ];
                    }
                }
            }
        }
        $this->settingsModel->setValue('custom_social_links', json_encode($customLinks));

        // File Uploads
        $fileFields = ['site_logo', 'site_favicon', 'og_image', 'org_logo', 'pwa_icon_192', 'pwa_icon_512'];

        foreach ($fileFields as $field) {
            $file = $this->request->getFile($field);
            if ($file && $file->isValid() && !$file->hasMoved()) {
                $newName = $file->getRandomName();
                $file->move(FCPATH . 'uploads/settings', $newName);
                $relativePath = 'uploads/settings/' . $newName;
                $this->settingsModel->setValue($field, $relativePath);

                // Pre-generate optimized WebP/AVIF versions
                $optimizer = new \App\Libraries\ImageOptimizer();
                $optimizer->optimize($relativePath);
            }
        }

        // Hero Sliders
        $sliderInterval = $this->request->getPost('slider_interval');
        if ($sliderInterval !== null) {
            $interval = max(2000, min(30000, (int) $sliderInterval));
            $this->settingsModel->setValue('slider_interval', (string) $interval);
        }

        $slideTitles = $this->request->getPost('slide_title') ?? [];
        $slideDescriptions = $this->request->getPost('slide_description') ?? [];
        $slideButtonTexts = $this->request->getPost('slide_button_text') ?? [];
        $slideButtonUrls = $this->request->getPost('slide_button_url') ?? [];
        $slideExistingImages = $this->request->getPost('slide_existing_image') ?? [];

        $slides = [];
        if (is_array($slideTitles)) {
            for ($i = 0; $i < count($slideTitles); $i++) {
                $slideImage = $slideExistingImages[$i] ?? '';

                // Check if a new image was uploaded for this slide
                $uploadedFile = $this->request->getFile('slide_image_' . $i);
                if ($uploadedFile && $uploadedFile->isValid() && !$uploadedFile->hasMoved()) {
                    $newName = $uploadedFile->getRandomName();
                    $uploadedFile->move(FCPATH . 'uploads/settings', $newName);
                    $slideImage = 'uploads/settings/' . $newName;

                    // Pre-generate optimized WebP/AVIF versions
                    $optimizer = new \App\Libraries\ImageOptimizer();
                    $optimizer->optimize($slideImage);
                }

                $buttonUrl = $slideButtonUrls[$i] ?? '';
                if (!empty($buttonUrl) && !filter_var($buttonUrl, FILTER_VALIDATE_URL)) {
                    // Allow relative URLs by prefixing with base_url if not starting with http
                    if (strpos($buttonUrl, 'http') !== 0 && strpos($buttonUrl, '/') !== 0) {
                        $buttonUrl = '/' . $buttonUrl;
                    }
                }

                $slides[] = [
                    'title'       => $slideTitles[$i] ?? '',
                    'description' => $slideDescriptions[$i] ?? '',
                    'button_text' => $slideButtonTexts[$i] ?? '',
                    'button_url'  => $buttonUrl,
                    'image'       => $slideImage,
                ];
            }
        }
        $this->settingsModel->setValue('hero_sliders', json_encode($slides));

        // Bust the cached settings so changes take effect immediately
        \Config\Services::cache()->delete('global_settings');

        log_activity('Update Settings', 'Updated website settings.');
        return redirect()->to('admin/settings')->with('message', lang('App.saved_successfully'));
    }

    public function regenerateContent()
    {
        try {
            command('content:generate');
            log_activity('Regenerate Content', lang('App.manually_regenerated_content'));
            return redirect()->back()->with('message', lang('App.content_regenerated_success'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', lang('App.content_regeneration_failed') . $e->getMessage());
        }
    }

    /**
     * AJAX: Scan uploads directory and return list of optimizable images.
     */
    public function optimizeImagesScan()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Forbidden']);
        }

        if (!\App\Libraries\ImageOptimizer::isAvailable()) {
            return $this->response->setJSON([
                'success' => false,
                'error'   => lang('App.imagick_not_available'),
            ]);
        }

        $uploadsDir = FCPATH . 'uploads';
        if (!is_dir($uploadsDir)) {
            return $this->response->setJSON([
                'success' => false,
                'error'   => lang('App.uploads_dir_not_found'),
            ]);
        }

        $extensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'tiff', 'tif'];
        $files = [];

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($uploadsDir, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if (!$file->isFile()) {
                continue;
            }
            $ext = strtolower($file->getExtension());
            if (in_array($ext, $extensions)) {
                $files[] = str_replace(rtrim(FCPATH, '/') . '/', '', $file->getPathname());
            }
        }

        sort($files);

        $optimizer = new \App\Libraries\ImageOptimizer();

        return $this->response->setJSON([
            'success'  => true,
            'total'    => count($files),
            'files'    => $files,
            'formats'  => $optimizer->supportedFormats(),
        ]);
    }

    /**
     * AJAX: Optimize a batch of images. Expects JSON body with 'files' array.
     */
    public function optimizeImagesBatch()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Forbidden']);
        }

        $input = $this->request->getJSON(true);
        $files = $input['files'] ?? [];

        if (empty($files) || !is_array($files)) {
            return $this->response->setJSON([
                'success' => false,
                'error'   => 'No files provided.',
            ]);
        }

        $optimizer = new \App\Libraries\ImageOptimizer();
        $results   = [];

        foreach ($files as $relativePath) {
            try {
                $result = $optimizer->optimize($relativePath);
                $results[] = [
                    'file'   => $relativePath,
                    'result' => $result,
                    'status' => ($result !== $relativePath) ? 'optimized' : 'skipped',
                ];
            } catch (\Exception $e) {
                $results[] = [
                    'file'   => $relativePath,
                    'result' => null,
                    'status' => 'failed',
                    'error'  => $e->getMessage(),
                ];
            }
        }

        return $this->response->setJSON([
            'success' => true,
            'results' => $results,
        ]);
    }

    // ----------------------------------------------------------------
    // Asset Minification
    // ----------------------------------------------------------------

    /**
     * AJAX: Scan asset directories and return list of minifiable CSS/JS files.
     */
    public function minifyAssetsScan()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Forbidden']);
        }

        $minifier = new \App\Libraries\AssetMinifier();
        $result   = $minifier->scan();

        return $this->response->setJSON($result);
    }

    /**
     * AJAX: Minify a batch of asset files. Expects JSON body with 'files' array of relative paths.
     */
    public function minifyAssetsBatch()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Forbidden']);
        }

        $input = $this->request->getJSON(true);
        $files = $input['files'] ?? [];

        if (empty($files) || !is_array($files)) {
            return $this->response->setJSON([
                'success' => false,
                'error'   => 'No files provided.',
            ]);
        }

        $minifier = new \App\Libraries\AssetMinifier();
        $results  = [];

        foreach ($files as $relativePath) {
            try {
                $results[] = $minifier->minify($relativePath);
            } catch (\Exception $e) {
                $results[] = [
                    'file'   => $relativePath,
                    'status' => 'failed',
                    'error'  => $e->getMessage(),
                ];
            }
        }

        return $this->response->setJSON([
            'success' => true,
            'results' => $results,
        ]);
    }

    /**
     * AJAX: Toggle minified asset loading on/off.
     */
    public function minifyAssetsToggle()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Forbidden']);
        }

        $input   = $this->request->getJSON(true);
        $enabled = !empty($input['enabled']) ? '1' : '0';

        $this->settingsModel->setValue('minify_assets', $enabled);

        $action = $enabled === '1' ? 'Enabled' : 'Disabled';
        log_activity('Minify Assets', $action . ' minified asset loading.');

        return $this->response->setJSON([
            'success' => true,
            'enabled' => $enabled === '1',
        ]);
    }

    /**
     * AJAX: Remove all generated .min.css and .min.js files.
     */
    public function minifyAssetsPurge()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Forbidden']);
        }

        $minifier = new \App\Libraries\AssetMinifier();
        $result   = $minifier->purge();

        // Also disable minification when purging
        $this->settingsModel->setValue('minify_assets', '0');

        log_activity('Purge Minified Assets', 'Removed ' . $result['removed'] . ' minified files and disabled minification.');

        return $this->response->setJSON($result);
    }

    // ----------------------------------------------------------------
    // CSS/JS Chunking
    // ----------------------------------------------------------------

    /**
     * AJAX: Generate chunked + minified files for assets that have @chunk markers.
     * Scans all asset dirs, finds files with markers, and splits them into chunk files.
     */
    public function generateChunks()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Forbidden']);
        }

        $minifier = new \App\Libraries\AssetMinifier();
        $scan     = $minifier->scan();
        $results  = [];
        $totalChunks = 0;

        foreach ($scan['files'] as $file) {
            if (!empty($file['has_chunks'])) {
                $result = $minifier->generateChunks($file['path']);
                $results[] = $result;
                if ($result['status'] === 'chunked') {
                    $totalChunks += $result['chunk_count'];
                }
            }
        }

        log_activity('Generate Chunks', 'Generated ' . $totalChunks . ' CSS/JS chunks from ' . count($results) . ' files.');

        return $this->response->setJSON([
            'success'      => true,
            'files_chunked' => count($results),
            'total_chunks' => $totalChunks,
            'results'      => $results,
        ]);
    }

    /**
     * AJAX: Remove only chunk files (.chunk.*.min.css / .chunk.*.min.js).
     */
    public function purgeChunks()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Forbidden']);
        }

        $minifier = new \App\Libraries\AssetMinifier();
        $result   = $minifier->purgeChunks();

        log_activity('Purge Chunks', 'Removed ' . $result['removed'] . ' chunk files.');

        return $this->response->setJSON($result);
    }

    // ----------------------------------------------------------------
    // Cache Management
    // ----------------------------------------------------------------

    /**
     * AJAX: Clear all CodeIgniter caches (file cache, page cache).
     */
    public function clearCache()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Forbidden']);
        }

        $cache = \Config\Services::cache();

        // Clear the file-based cache (includes page cache and app caches)
        $cache->clean();

        // Also clear config/locator cache files if they exist
        $cacheDir = WRITEPATH . 'cache/';
        $configCaches = glob($cacheDir . '*.php');
        $removedConfigs = 0;
        if ($configCaches) {
            foreach ($configCaches as $file) {
                if (is_file($file) && @unlink($file)) {
                    $removedConfigs++;
                }
            }
        }

        log_activity('Clear Cache', 'Cleared all application caches.');

        return $this->response->setJSON([
            'success' => true,
            'message' => lang('App.cache_cleared_success'),
        ]);
    }

    /**
     * AJAX: Toggle HTML minification on/off.
     */
    public function htmlMinifyToggle()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Forbidden']);
        }

        $input   = $this->request->getJSON(true);
        $enabled = !empty($input['enabled']) ? '1' : '0';

        $this->settingsModel->setValue('minify_html', $enabled);

        // Clear page cache so new pages get minified/unminified output
        \Config\Services::cache()->clean();

        $action = $enabled === '1' ? 'Enabled' : 'Disabled';
        log_activity('HTML Minification', $action . ' HTML output minification.');

        return $this->response->setJSON([
            'success' => true,
            'enabled' => $enabled === '1',
        ]);
    }
}
