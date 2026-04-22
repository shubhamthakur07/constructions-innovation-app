<?php

/**
 * Asset Helper
 *
 * Provides helper functions that resolve asset URLs,
 * automatically swapping to minified versions when minification is enabled.
 */

if (!function_exists('is_minify_enabled')) {
    /**
     * Check whether asset minification is enabled (cached per request).
     */
    function is_minify_enabled(): bool
    {
        static $enabled = null;

        if ($enabled === null) {
            $settingsModel = new \App\Models\SettingsModel();
            $val = $settingsModel->getValue('minify_assets');
            $enabled = ($val === '1');
        }

        return $enabled;
    }
}

if (!function_exists('asset_url')) {
    /**
     * Return the full URL for a local asset file.
     * When the 'minify_assets' setting is enabled and a .min.css/.min.js version exists,
     * it will return the minified path instead.
     *
     * @param string $path Relative path e.g. "assets/website/css/style.css"
     * @return string Full URL with cache-busting version
     */
    function asset_url(string $path): string
    {
        if (is_minify_enabled()) {
            $ext = pathinfo($path, PATHINFO_EXTENSION);
            if (in_array(strtolower($ext), ['css', 'js'], true)) {
                // Don't double-minify already .min files
                if (!preg_match('/\.min\.(css|js)$/i', $path)) {
                    $minPath = preg_replace('/\.' . preg_quote($ext, '/') . '$/', '.min.' . $ext, $path);
                    if (is_file(FCPATH . $minPath)) {
                        $path = $minPath;
                    }
                }
            }
        }

        return base_url($path) . '?v=' . ASSET_VERSION;
    }
}

if (!function_exists('has_chunks')) {
    /**
     * Check whether chunk files exist on disk for a given source asset.
     * Cached per request to avoid repeated filesystem checks.
     *
     * @param string $path Relative path e.g. "assets/website/css/style.css"
     */
    function has_chunks(string $path): bool
    {
        static $cache = [];

        if (!isset($cache[$path])) {
            $minifier = new \App\Libraries\AssetMinifier();
            $chunks = $minifier->getChunks($path);
            $cache[$path] = !empty($chunks);
        }

        return $cache[$path];
    }
}

if (!function_exists('chunk_urls')) {
    /**
     * Return an ordered array of chunk URLs for a given source asset.
     * Each entry contains the chunk name, URL, and suggested loading priority.
     *
     * Only returns results when minification is enabled AND chunk files exist.
     * Falls back to an empty array (caller should use asset_url() instead).
     *
     * @param string $path   Relative path e.g. "assets/website/css/style.css"
     * @param array  $eager  Chunk names to mark as eager (loaded immediately).
     *                       All others are marked as deferred.
     * @return array<int, array{name: string, url: string, eager: bool}>
     */
    function chunk_urls(string $path, array $eager = []): array
    {
        if (!is_minify_enabled()) {
            return [];
        }

        static $cache = [];
        $cacheKey = $path . '|' . implode(',', $eager);

        if (isset($cache[$cacheKey])) {
            return $cache[$cacheKey];
        }

        $minifier = new \App\Libraries\AssetMinifier();
        $chunkPaths = $minifier->getChunks($path);

        if (empty($chunkPaths)) {
            $cache[$cacheKey] = [];
            return [];
        }

        $eagerMap = array_flip($eager);
        $result = [];

        foreach ($chunkPaths as $chunkRelPath) {
            // Extract chunk name from path: style.chunk.core.min.css -> core
            if (preg_match('/\.chunk\.([a-z0-9_-]+)\.min\./i', $chunkRelPath, $m)) {
                $name = $m[1];
                $result[] = [
                    'name'  => $name,
                    'url'   => base_url($chunkRelPath) . '?v=' . ASSET_VERSION,
                    'eager' => isset($eagerMap[$name]),
                ];
            }
        }

        $cache[$cacheKey] = $result;
        return $result;
    }
}