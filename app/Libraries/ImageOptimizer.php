<?php

namespace App\Libraries;

/**
 * ImageOptimizer - Converts images to WebP/AVIF using Imagick.
 *
 * Usage:
 *   $optimizer = new ImageOptimizer();
 *   $webpPath  = $optimizer->toWebP('uploads/images/photo.jpg');
 *   $avifPath  = $optimizer->toAvif('uploads/images/photo.jpg');
 *   $bestPath  = $optimizer->optimize('uploads/images/photo.jpg');
 *
 * Or generate a <picture> tag:
 *   echo ImageOptimizer::picture('uploads/images/photo.jpg', 'Alt text', ['class' => 'img-fluid']);
 */
class ImageOptimizer
{
    /** @var int WebP quality (0-100) */
    protected int $webpQuality = 82;

    /** @var int AVIF quality (0-100) */
    protected int $avifQuality = 65;

    /** @var int Maximum width to resize to (0 = no resize) */
    protected int $maxWidth = 0;

    /** @var int Maximum height to resize to (0 = no resize) */
    protected int $maxHeight = 0;

    /** @var bool Strip metadata (EXIF, IPTC, etc.) */
    protected bool $stripMetadata = true;

    /** @var string Base path for files (public_html/) */
    protected string $basePath;

    /** @var array Supported input formats */
    protected const SUPPORTED_INPUTS = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'tiff', 'tif'];

    public function __construct(array $config = [])
    {
        $this->basePath = rtrim(FCPATH, '/') . '/';

        if (isset($config['webp_quality'])) {
            $this->webpQuality = (int) $config['webp_quality'];
        }
        if (isset($config['avif_quality'])) {
            $this->avifQuality = (int) $config['avif_quality'];
        }
        if (isset($config['max_width'])) {
            $this->maxWidth = (int) $config['max_width'];
        }
        if (isset($config['max_height'])) {
            $this->maxHeight = (int) $config['max_height'];
        }
        if (isset($config['strip_metadata'])) {
            $this->stripMetadata = (bool) $config['strip_metadata'];
        }
    }

    // ─── CONVERSION METHODS ──────────────────────────────────

    /**
     * Convert an image to WebP format.
     *
     * @param string $relativePath Path relative to public_html (e.g. 'uploads/images/photo.jpg')
     * @return string|null Relative path to the WebP file, or null on failure
     */
    public function toWebP(string $relativePath): ?string
    {
        return $this->convert($relativePath, 'webp');
    }

    /**
     * Convert an image to AVIF format.
     *
     * @param string $relativePath Path relative to public_html
     * @return string|null Relative path to the AVIF file, or null on failure
     */
    public function toAvif(string $relativePath): ?string
    {
        if (!$this->supportsAvif()) {
            log_message('warning', 'ImageOptimizer: AVIF not supported by this Imagick build.');
            return null;
        }
        return $this->convert($relativePath, 'avif');
    }

    /**
     * Optimize an image: try AVIF first, fall back to WebP.
     *
     * @param string $relativePath Path relative to public_html
     * @return string The best available optimized path (or original if conversion fails)
     */
    public function optimize(string $relativePath): string
    {
        // Already optimized format
        $ext = strtolower(pathinfo($relativePath, PATHINFO_EXTENSION));
        if (in_array($ext, ['webp', 'avif'])) {
            return $relativePath;
        }

        // Try AVIF first (better compression)
        $avif = $this->toAvif($relativePath);
        if ($avif !== null) {
            return $avif;
        }

        // Fall back to WebP
        $webp = $this->toWebP($relativePath);
        if ($webp !== null) {
            return $webp;
        }

        return $relativePath;
    }

    /**
     * Batch-optimize multiple images.
     *
     * @param array $paths Array of relative paths
     * @return array Associative [original => optimized]
     */
    public function batchOptimize(array $paths): array
    {
        $results = [];
        foreach ($paths as $path) {
            $results[$path] = $this->optimize($path);
        }
        return $results;
    }

    // ─── HTML HELPERS ────────────────────────────────────────

    /**
     * Generate an HTML <picture> element with AVIF/WebP sources and fallback <img>.
     * Now includes responsive srcset when the image is large enough.
     *
     * @param string $relativePath Original image path relative to public_html
     * @param string $alt          Alt text
     * @param array  $attrs        Additional img attributes (class, loading, width, height, etc.)
     * @return string HTML string
     */
    public static function picture(string $relativePath, string $alt = '', array $attrs = []): string
    {
        $instance = new static();
        $ext = strtolower(pathinfo($relativePath, PATHINFO_EXTENSION));

        // Generate optimized versions
        $avifPath = $instance->toAvif($relativePath);
        $webpPath = $instance->toWebP($relativePath);

        // Determine loading attribute
        $loading = $attrs['loading'] ?? 'lazy';
        $decoding = $attrs['decoding'] ?? 'async';

        // Determine display width from attrs for responsive sizes
        $displayWidth = isset($attrs['width']) ? (int) $attrs['width'] : 0;

        // Generate responsive width variants if source image is large enough
        $responsiveWidths = [400, 800, 1200, 1920];
        $avifSrcset = [];
        $webpSrcset = [];
        $origSrcset = [];

        $sourceFull = rtrim(FCPATH, '/') . '/' . ltrim($relativePath, '/');
        $sourceWidth = 0;

        if (is_file($sourceFull) && in_array($ext, self::SUPPORTED_INPUTS)) {
            try {
                $imageSize = @getimagesize($sourceFull);
                if ($imageSize !== false) {
                    $sourceWidth = $imageSize[0];
                }
            } catch (\Exception $e) {
                // Ignore – fall back to no srcset
            }
        }

        // Only generate srcset if source image is wider than the display size
        if ($sourceWidth > 0 && $displayWidth > 0 && $sourceWidth > $displayWidth) {
            foreach ($responsiveWidths as $w) {
                if ($w > $sourceWidth) {
                    break; // Don't upscale
                }

                $resizedPath = $instance->getResizedPath($relativePath, $w);
                if ($resizedPath !== null) {
                    // Generate AVIF/WebP versions of the resized image
                    $resizedAvif = $instance->toAvif($resizedPath);
                    $resizedWebp = $instance->toWebP($resizedPath);

                    if ($resizedAvif !== null) {
                        $avifSrcset[] = esc(base_url($resizedAvif)) . ' ' . $w . 'w';
                    }
                    if ($resizedWebp !== null) {
                        $webpSrcset[] = esc(base_url($resizedWebp)) . ' ' . $w . 'w';
                    }
                    $origSrcset[] = esc(base_url($resizedPath)) . ' ' . $w . 'w';
                }
            }
        }

        // Build sizes attribute based on display width
        $sizesAttr = '';
        if (!empty($avifSrcset) || !empty($webpSrcset) || !empty($origSrcset)) {
            if ($displayWidth > 0) {
                $sizesAttr = '(max-width: ' . $displayWidth . 'px) 100vw, ' . $displayWidth . 'px';
            }
        }

        // Build attributes string (excluding loading/decoding/sizes handled separately)
        $attrStr = '';
        foreach ($attrs as $key => $value) {
            if (in_array($key, ['loading', 'decoding'])) {
                continue;
            }
            $attrStr .= ' ' . esc($key) . '="' . esc((string) $value) . '"';
        }

        $html = '<picture>';

        if ($avifPath !== null) {
            $srcsetValue = !empty($avifSrcset) ? implode(', ', $avifSrcset) : esc(base_url($avifPath));
            $html .= '<source srcset="' . $srcsetValue . '" type="image/avif"';
            if ($sizesAttr && !empty($avifSrcset)) {
                $html .= ' sizes="' . $sizesAttr . '"';
            }
            $html .= '>';
        }

        if ($webpPath !== null) {
            $srcsetValue = !empty($webpSrcset) ? implode(', ', $webpSrcset) : esc(base_url($webpPath));
            $html .= '<source srcset="' . $srcsetValue . '" type="image/webp"';
            if ($sizesAttr && !empty($webpSrcset)) {
                $html .= ' sizes="' . $sizesAttr . '"';
            }
            $html .= '>';
        }

        // Build fallback img srcset
        $imgSrcset = !empty($origSrcset) ? ' srcset="' . implode(', ', $origSrcset) . '"' : '';
        $imgSizes = (!empty($origSrcset) && $sizesAttr) ? ' sizes="' . $sizesAttr . '"' : '';

        $html .= '<img src="' . esc(base_url($relativePath)) . '" alt="' . esc($alt) . '"';
        $html .= ' loading="' . esc($loading) . '" decoding="' . esc($decoding) . '"';
        $html .= $imgSrcset . $imgSizes;
        $html .= $attrStr;
        $html .= '>';
        $html .= '</picture>';

        return $html;
    }

    /**
     * Generate an optimized <img> tag that uses the best available format.
     *
     * @param string $relativePath Original image path
     * @param string $alt          Alt text
     * @param array  $attrs        Additional attributes
     * @return string HTML <img> tag
     */
    public static function img(string $relativePath, string $alt = '', array $attrs = []): string
    {
        $instance = new static();
        $optimized = $instance->optimize($relativePath);

        $loading = $attrs['loading'] ?? 'lazy';
        $decoding = $attrs['decoding'] ?? 'async';

        $attrStr = '';
        foreach ($attrs as $key => $value) {
            if (in_array($key, ['loading', 'decoding'])) {
                continue; // Already handled
            }
            $attrStr .= ' ' . esc($key) . '="' . esc((string) $value) . '"';
        }

        return '<img src="' . esc(base_url($optimized)) . '" alt="' . esc($alt) . '"'
            . ' loading="' . esc($loading) . '" decoding="' . esc($decoding) . '"'
            . $attrStr . '>';
    }

    /**
     * Get the URL of the optimized version (best available format).
     *
     * @param string $relativePath Original image path
     * @return string URL to best available format
     */
    public static function url(string $relativePath): string
    {
        $instance = new static();
        return base_url($instance->optimize($relativePath));
    }

    // ─── INTERNAL METHODS ────────────────────────────────────

    /**
     * Get or create a resized version of an image at the specified width.
     *
     * @param string $relativePath Relative path from public_html
     * @param int    $targetWidth  Desired width in pixels
     * @return string|null Relative path to the resized image, or null on failure
     */
    public function getResizedPath(string $relativePath, int $targetWidth): ?string
    {
        $sourceFull = $this->basePath . ltrim($relativePath, '/');

        if (!is_file($sourceFull)) {
            return null;
        }

        $ext = strtolower(pathinfo($relativePath, PATHINFO_EXTENSION));
        if (!in_array($ext, self::SUPPORTED_INPUTS) && !in_array($ext, ['webp', 'avif'])) {
            return null;
        }

        // Build output path: image-800w.jpg
        $pathInfo = pathinfo($relativePath);
        $resizedRelative = $pathInfo['dirname'] . '/' . $pathInfo['filename'] . '-' . $targetWidth . 'w.' . $ext;
        $resizedFull = $this->basePath . ltrim($resizedRelative, '/');

        // Skip if already exists and newer than source
        if (is_file($resizedFull) && filemtime($resizedFull) >= filemtime($sourceFull)) {
            return $resizedRelative;
        }

        // Ensure output directory exists
        $outputDir = dirname($resizedFull);
        if (!is_dir($outputDir)) {
            mkdir($outputDir, 0755, true);
        }

        try {
            $imagick = new \Imagick($sourceFull);
            $origW = $imagick->getImageWidth();

            // Don't upscale
            if ($targetWidth >= $origW) {
                $imagick->clear();
                $imagick->destroy();
                return $relativePath; // Return original if target is larger
            }

            // Auto-orient
            if (method_exists($imagick, 'autoOrientImage')) {
                $imagick->autoOrientImage();
            } elseif (method_exists($imagick, 'autoOrient')) {
                $imagick->autoOrient();
            }

            if ($this->stripMetadata) {
                $imagick->stripImage();
            }

            // Resize to target width, maintain aspect ratio
            $imagick->resizeImage($targetWidth, 0, \Imagick::FILTER_LANCZOS, 1);

            // Preserve format and quality
            $imagick->setImageCompressionQuality(85);
            $imagick->writeImage($resizedFull);
            $imagick->clear();
            $imagick->destroy();

            return $resizedRelative;
        } catch (\Exception $e) {
            log_message('error', "ImageOptimizer: Resize failed for {$relativePath} at {$targetWidth}w: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Core conversion logic.
     *
     * @param string $relativePath Relative path from public_html
     * @param string $format       Target format: 'webp' or 'avif'
     * @return string|null Relative path to converted file, or null on failure
     */
    protected function convert(string $relativePath, string $format): ?string
    {
        $sourceFull = $this->basePath . ltrim($relativePath, '/');

        // Validate source exists
        if (!is_file($sourceFull)) {
            log_message('warning', "ImageOptimizer: Source file not found: {$sourceFull}");
            return null;
        }

        // Check input format is supported
        $ext = strtolower(pathinfo($sourceFull, PATHINFO_EXTENSION));
        if (!in_array($ext, self::SUPPORTED_INPUTS)) {
            // Already in target format or unsupported
            if ($ext === $format) {
                return $relativePath;
            }
            return null;
        }

        // Build output path (same directory, same base name, new extension)
        $outputRelative = preg_replace('/\.[^.]+$/', '.' . $format, $relativePath);
        $outputFull = $this->basePath . ltrim($outputRelative, '/');

        // Skip if already converted and newer than source
        if (is_file($outputFull) && filemtime($outputFull) >= filemtime($sourceFull)) {
            return $outputRelative;
        }

        // Ensure output directory exists
        $outputDir = dirname($outputFull);
        if (!is_dir($outputDir)) {
            mkdir($outputDir, 0755, true);
        }

        try {
            $imagick = new \Imagick($sourceFull);

            // Auto-orient based on EXIF (handle different Imagick versions)
            if (method_exists($imagick, 'autoOrientImage')) {
                $imagick->autoOrientImage();
            } elseif (method_exists($imagick, 'autoOrient')) {
                $imagick->autoOrient();
            }

            // Strip metadata
            if ($this->stripMetadata) {
                $imagick->stripImage();
            }

            // Resize if max dimensions set
            if ($this->maxWidth > 0 || $this->maxHeight > 0) {
                $origW = $imagick->getImageWidth();
                $origH = $imagick->getImageHeight();
                $newW = $this->maxWidth > 0 ? min($origW, $this->maxWidth) : $origW;
                $newH = $this->maxHeight > 0 ? min($origH, $this->maxHeight) : $origH;

                if ($newW < $origW || $newH < $origH) {
                    $imagick->resizeImage($newW, $newH, \Imagick::FILTER_LANCZOS, 1, true);
                }
            }

            // Set format and quality
            if ($format === 'webp') {
                $imagick->setImageFormat('webp');
                $imagick->setImageCompressionQuality($this->webpQuality);
                // Enable WebP alpha channel support for PNGs
                if (in_array($ext, ['png', 'gif'])) {
                    $imagick->setOption('webp:lossless', 'false');
                    $imagick->setOption('webp:alpha-quality', '85');
                }
            } elseif ($format === 'avif') {
                $imagick->setImageFormat('avif');
                $imagick->setImageCompressionQuality($this->avifQuality);
            }

            $imagick->writeImage($outputFull);
            $imagick->clear();
            $imagick->destroy();

            // Verify the output is actually smaller, otherwise keep original
            $sourceSize = filesize($sourceFull);
            $outputSize = filesize($outputFull);
            if ($outputSize >= $sourceSize) {
                // Converted file is not smaller; still return it for format compatibility
                // but log a notice
                log_message('debug', "ImageOptimizer: {$format} is not smaller for {$relativePath} ({$outputSize} >= {$sourceSize})");
            }

            return $outputRelative;
        } catch (\ImagickException $e) {
            log_message('error', "ImageOptimizer: Conversion failed for {$relativePath}: " . $e->getMessage());
            return null;
        } catch (\Exception $e) {
            log_message('error', "ImageOptimizer: Unexpected error for {$relativePath}: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Check if Imagick supports AVIF encoding.
     */
    public function supportsAvif(): bool
    {
        if (!extension_loaded('imagick')) {
            return false;
        }
        $formats = \Imagick::queryFormats('AVIF');
        return !empty($formats);
    }

    /**
     * Check if Imagick supports WebP encoding.
     */
    public function supportsWebP(): bool
    {
        if (!extension_loaded('imagick')) {
            return false;
        }
        $formats = \Imagick::queryFormats('WEBP');
        return !empty($formats);
    }

    /**
     * Check if Imagick is available.
     */
    public static function isAvailable(): bool
    {
        return extension_loaded('imagick');
    }

    /**
     * Get supported output formats.
     *
     * @return array e.g. ['webp', 'avif']
     */
    public function supportedFormats(): array
    {
        $formats = [];
        if ($this->supportsWebP()) {
            $formats[] = 'webp';
        }
        if ($this->supportsAvif()) {
            $formats[] = 'avif';
        }
        return $formats;
    }
}