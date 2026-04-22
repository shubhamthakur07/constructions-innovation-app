<?php

namespace App\Libraries;

use MatthiasMullie\Minify\CSS as CSSMinifier;
use MatthiasMullie\Minify\JS as JSMinifier;

/**
 * AssetMinifier
 *
 * Minifies CSS and JS files using matthiasmullie/minify and writes
 * optimized .min.css / .min.js versions alongside the originals.
 *
 * Supports chunk-based splitting via `/* @chunk: name * /` markers in CSS/JS
 * files. When chunks are generated, each section between markers becomes a
 * separate minified file that can be loaded with different priorities
 * (eager vs deferred) to improve LCP and reduce render-blocking CSS.
 */
class AssetMinifier
{
    /** Chunk marker regex: matches `/* @chunk: name * /` */
    protected const CHUNK_MARKER = '/^\/\*\s*@chunk:\s*([a-z0-9_-]+)\s*\*\/$/im';

    /**
     * Directories containing custom assets to minify.
     */
    protected array $assetDirs = [
        'assets/website/css',
        'assets/website/js',
        'assets/admin/css',
        'assets/admin/js',
    ];

    // ----------------------------------------------------------------
    // Scanning
    // ----------------------------------------------------------------

    /**
     * Scan all asset directories and return a list of minifiable files.
     */
    public function scan(): array
    {
        $files = [];

        foreach ($this->assetDirs as $dir) {
            $fullDir = FCPATH . $dir;
            if (!is_dir($fullDir)) {
                continue;
            }

            $iterator = new \DirectoryIterator($fullDir);
            foreach ($iterator as $file) {
                if ($file->isDot() || !$file->isFile()) {
                    continue;
                }

                $filename = $file->getFilename();
                $ext = strtolower($file->getExtension());

                if (!in_array($ext, ['css', 'js'], true)) {
                    continue;
                }
                // Skip already-minified and chunk files
                if (preg_match('/\.(min|chunk\.[a-z0-9_-]+\.min)\.(css|js)$/i', $filename)) {
                    continue;
                }

                $relativePath = $dir . '/' . $filename;
                $minPath = $this->getMinifiedPath($relativePath);

                $files[] = [
                    'path'      => $relativePath,
                    'type'      => $ext,
                    'size'      => $file->getSize(),
                    'has_min'   => file_exists(FCPATH . $minPath),
                    'has_chunks' => $this->hasChunkMarkers(FCPATH . $relativePath),
                ];
            }
        }

        usort($files, fn($a, $b) => strcmp($a['path'], $b['path']));

        return [
            'success' => true,
            'total'   => count($files),
            'files'   => $files,
        ];
    }

    // ----------------------------------------------------------------
    // Single-file minification
    // ----------------------------------------------------------------

    /**
     * Minify a single file and write the .min version.
     */
    public function minify(string $relativePath): array
    {
        $fullPath = FCPATH . $relativePath;

        if (!is_file($fullPath)) {
            return [
                'file'   => $relativePath,
                'status' => 'failed',
                'error'  => 'File not found.',
            ];
        }

        $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
        $originalSize = filesize($fullPath);

        try {
            if ($ext === 'css') {
                $minifier = new CSSMinifier($fullPath);
            } elseif ($ext === 'js') {
                $minifier = new JSMinifier($fullPath);
            } else {
                return [
                    'file'   => $relativePath,
                    'status' => 'skipped',
                    'error'  => 'Unsupported file type.',
                ];
            }

            $minPath = FCPATH . $this->getMinifiedPath($relativePath);

            $dir = dirname($minPath);
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }

            $minifier->minify($minPath);

            $minifiedSize = filesize($minPath);
            $savings = $originalSize > 0
                ? round((1 - $minifiedSize / $originalSize) * 100, 1)
                : 0;

            return [
                'file'          => $relativePath,
                'min_file'      => $this->getMinifiedPath($relativePath),
                'status'        => 'minified',
                'original_size' => $originalSize,
                'minified_size' => $minifiedSize,
                'savings'       => $savings . '%',
            ];
        } catch (\Exception $e) {
            return [
                'file'   => $relativePath,
                'status' => 'failed',
                'error'  => $e->getMessage(),
            ];
        }
    }

    // ----------------------------------------------------------------
    // Chunk-based splitting
    // ----------------------------------------------------------------

    /**
     * Check whether a file contains @chunk markers.
     */
    public function hasChunkMarkers(string $fullPath): bool
    {
        if (!is_file($fullPath)) {
            return false;
        }

        $content = file_get_contents($fullPath);
        return (bool) preg_match(self::CHUNK_MARKER, $content);
    }

    /**
     * Parse a file and return an ordered map of chunk names to their CSS/JS content.
     *
     * @return array<string, string>  ['core' => '...css...', 'interactive' => '...css...', ...]
     */
    public function parseChunks(string $fullPath): array
    {
        if (!is_file($fullPath)) {
            return [];
        }

        $content = file_get_contents($fullPath);
        $lines   = explode("\n", $content);
        $chunks  = [];
        $currentChunk = null;
        $buffer  = [];

        foreach ($lines as $line) {
            if (preg_match(self::CHUNK_MARKER, trim($line), $m)) {
                // Save previous chunk
                if ($currentChunk !== null && !empty($buffer)) {
                    $chunks[$currentChunk] = ($chunks[$currentChunk] ?? '') . implode("\n", $buffer) . "\n";
                }
                $currentChunk = $m[1];
                $buffer = [];
            } else {
                $buffer[] = $line;
            }
        }

        // Save last chunk
        if ($currentChunk !== null && !empty($buffer)) {
            $chunks[$currentChunk] = ($chunks[$currentChunk] ?? '') . implode("\n", $buffer) . "\n";
        }

        return $chunks;
    }

    /**
     * Generate chunked + minified files from a source file containing @chunk markers.
     *
     * For "assets/website/css/style.css" with chunks "core" and "hero", produces:
     *   - assets/website/css/style.chunk.core.min.css
     *   - assets/website/css/style.chunk.hero.min.css
     *
     * @param string $relativePath  e.g. "assets/website/css/style.css"
     * @return array  Result with status per chunk
     */
    public function generateChunks(string $relativePath): array
    {
        $fullPath = FCPATH . $relativePath;

        if (!is_file($fullPath)) {
            return [
                'file'   => $relativePath,
                'status' => 'failed',
                'error'  => 'File not found.',
            ];
        }

        $ext    = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
        $chunks = $this->parseChunks($fullPath);

        if (empty($chunks)) {
            return [
                'file'   => $relativePath,
                'status' => 'skipped',
                'error'  => 'No @chunk markers found.',
            ];
        }

        $originalSize = filesize($fullPath);
        $results      = [];
        $totalMinified = 0;

        foreach ($chunks as $name => $content) {
            $chunkPath = $this->getChunkPath($relativePath, $name);
            $chunkFull = FCPATH . $chunkPath;

            $dir = dirname($chunkFull);
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }

            try {
                // Write raw chunk to a temp file, then minify from it
                $tmpFile = $chunkFull . '.tmp';
                file_put_contents($tmpFile, $content);

                if ($ext === 'css') {
                    $minifier = new CSSMinifier($tmpFile);
                } elseif ($ext === 'js') {
                    $minifier = new JSMinifier($tmpFile);
                } else {
                    @unlink($tmpFile);
                    continue;
                }

                $minifier->minify($chunkFull);
                @unlink($tmpFile);

                $chunkSize = filesize($chunkFull);
                $totalMinified += $chunkSize;

                $results[] = [
                    'chunk'    => $name,
                    'file'     => $chunkPath,
                    'status'   => 'generated',
                    'raw_size' => strlen($content),
                    'min_size' => $chunkSize,
                ];
            } catch (\Exception $e) {
                @unlink($tmpFile ?? '');
                $results[] = [
                    'chunk'  => $name,
                    'file'   => $chunkPath,
                    'status' => 'failed',
                    'error'  => $e->getMessage(),
                ];
            }
        }

        $savings = $originalSize > 0
            ? round((1 - $totalMinified / $originalSize) * 100, 1)
            : 0;

        return [
            'file'           => $relativePath,
            'status'         => 'chunked',
            'chunk_count'    => count($chunks),
            'original_size'  => $originalSize,
            'total_minified' => $totalMinified,
            'savings'        => $savings . '%',
            'chunks'         => $results,
        ];
    }

    /**
     * List available chunk files for a given source asset.
     *
     * @return string[]  Ordered array of relative chunk paths
     */
    public function getChunks(string $relativePath): array
    {
        $fullPath = FCPATH . $relativePath;

        if (!is_file($fullPath)) {
            return [];
        }

        // Parse the source to get ordered chunk names
        $parsed = $this->parseChunks($fullPath);
        $chunks = [];

        foreach (array_keys($parsed) as $name) {
            $chunkPath = $this->getChunkPath($relativePath, $name);
            if (is_file(FCPATH . $chunkPath)) {
                $chunks[] = $chunkPath;
            }
        }

        return $chunks;
    }

    // ----------------------------------------------------------------
    // Purge
    // ----------------------------------------------------------------

    /**
     * Remove all generated .min.css / .min.js files.
     */
    public function purge(): array
    {
        $removed = 0;

        foreach ($this->assetDirs as $dir) {
            $fullDir = FCPATH . $dir;
            if (!is_dir($fullDir)) {
                continue;
            }

            $iterator = new \DirectoryIterator($fullDir);
            foreach ($iterator as $file) {
                if ($file->isDot() || !$file->isFile()) {
                    continue;
                }
                if (preg_match('/\.min\.(css|js)$/i', $file->getFilename())) {
                    if (unlink($file->getPathname())) {
                        $removed++;
                    }
                }
            }
        }

        return [
            'success' => true,
            'removed' => $removed,
        ];
    }

    /**
     * Remove only chunk files (.chunk.*.min.css / .chunk.*.min.js).
     */
    public function purgeChunks(): array
    {
        $removed = 0;

        foreach ($this->assetDirs as $dir) {
            $fullDir = FCPATH . $dir;
            if (!is_dir($fullDir)) {
                continue;
            }

            $iterator = new \DirectoryIterator($fullDir);
            foreach ($iterator as $file) {
                if ($file->isDot() || !$file->isFile()) {
                    continue;
                }
                if (preg_match('/\.chunk\.[a-z0-9_-]+\.min\.(css|js)$/i', $file->getFilename())) {
                    if (unlink($file->getPathname())) {
                        $removed++;
                    }
                }
            }
        }

        return [
            'success' => true,
            'removed' => $removed,
        ];
    }

    // ----------------------------------------------------------------
    // Path helpers
    // ----------------------------------------------------------------

    /**
     * Get the minified file path for a given asset path.
     * e.g. "assets/website/css/style.css" -> "assets/website/css/style.min.css"
     */
    public function getMinifiedPath(string $path): string
    {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        return preg_replace('/\.' . preg_quote($ext, '/') . '$/', '.min.' . $ext, $path);
    }

    /**
     * Get the chunk file path for a given asset path and chunk name.
     * e.g. ("assets/website/css/style.css", "core") -> "assets/website/css/style.chunk.core.min.css"
     */
    public function getChunkPath(string $path, string $chunkName): string
    {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $safeName = preg_replace('/[^a-z0-9_-]/', '', strtolower($chunkName));
        return preg_replace(
            '/\.' . preg_quote($ext, '/') . '$/',
            '.chunk.' . $safeName . '.min.' . $ext,
            $path
        );
    }
}