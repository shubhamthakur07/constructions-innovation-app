<?php

/**
 * Image Optimization Helper
 *
 * Provides convenient functions for image optimization in views.
 * Uses the ImageOptimizer library under the hood.
 */

if (!function_exists('optimized_img')) {
    /**
     * Generate an optimized <img> tag using the best available format.
     *
     * @param string $path  Image path relative to public_html
     * @param string $alt   Alt text
     * @param array  $attrs Additional HTML attributes
     * @return string HTML <img> tag
     */
    function optimized_img(string $path, string $alt = '', array $attrs = []): string
    {
        return \App\Libraries\ImageOptimizer::img($path, $alt, $attrs);
    }
}

if (!function_exists('picture_tag')) {
    /**
     * Generate a <picture> element with AVIF/WebP sources and fallback <img>.
     *
     * @param string $path  Image path relative to public_html
     * @param string $alt   Alt text
     * @param array  $attrs Additional HTML attributes
     * @return string HTML <picture> tag
     */
    function picture_tag(string $path, string $alt = '', array $attrs = []): string
    {
        return \App\Libraries\ImageOptimizer::picture($path, $alt, $attrs);
    }
}

if (!function_exists('optimized_url')) {
    /**
     * Get the URL to the best available optimized version of an image.
     *
     * @param string $path Image path relative to public_html
     * @return string URL
     */
    function optimized_url(string $path): string
    {
        return \App\Libraries\ImageOptimizer::url($path);
    }
}

if (!function_exists('optimized_bg')) {
    /**
     * Get the optimized image URL for CSS background-image usage.
     *
     * @param string $path Image path relative to public_html
     * @return string URL suitable for background-image
     */
    function optimized_bg(string $path): string
    {
        return \App\Libraries\ImageOptimizer::url($path);
    }
}
