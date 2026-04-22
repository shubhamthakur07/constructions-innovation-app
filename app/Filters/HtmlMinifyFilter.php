<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class HtmlMinifyFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        $contentType = $response->getHeaderLine('Content-Type');
        if (strpos($contentType, 'text/html') === false) {
            return;
        }

        $uri = $request->getUri()->getPath();
        if (preg_match('#^/(admin|auth)(/|$)#', $uri)) {
            return;
        }

        if ($request->isAJAX()) {
            return;
        }

        if (!$this->isEnabled()) {
            return;
        }

        $html = $response->getBody();
        if (empty($html)) {
            return;
        }

        $response->setBody($this->minify($html));
    }

    private function isEnabled(): bool
    {
        static $enabled = null;

        if ($enabled === null) {
            $cached = cache('html_minify_enabled');
            if ($cached !== null) {
                $enabled = (bool) $cached;
            } else {
                $settingsModel = new \App\Models\SettingsModel();
                $value = $settingsModel->getValue('minify_html');
                $enabled = ($value === '1');
                cache()->save('html_minify_enabled', $enabled ? '1' : '0', 300);
            }
        }

        return $enabled;
    }

    private function minify(string $html): string
    {
        $preservedBlocks = [];
        $blockIndex = 0;
        $prefix = 'MINIFY_PRESERVED_';

        // Preserve pre, textarea, code, script, style blocks
        $preserveTags = ['pre', 'textarea', 'code', 'script', 'style'];
        foreach ($preserveTags as $tag) {
            $pattern = '#(<' . $tag . '\b[^>]*>)(.*?)(</' . $tag . '>)#si';
            $html = preg_replace_callback(
                $pattern,
                function ($matches) use (&$preservedBlocks, &$blockIndex, $prefix) {
                    $token = '<!--' . $prefix . $blockIndex . '-->';
                    $preservedBlocks[$blockIndex] = $matches[0];
                    $blockIndex++;
                    return $token;
                },
                $html
            );
        }

        // Remove HTML comments (keep IE conditionals and preserved placeholders)
        $html = preg_replace('/<!--(?!' . $prefix . '|\[if\s).*?-->/s', '', $html);

        // Remove whitespace between HTML tags
        $html = preg_replace('/>\s+</', '> <', $html);

        // Remove leading/trailing whitespace per line
        $html = preg_replace('/^\s+/m', '', $html);
        $html = preg_replace('/\s+$/m', '', $html);

        // Collapse multiple spaces into one
        $html = preg_replace('/\s{2,}/', ' ', $html);

        // Remove spaces around block-level element tags
        $blockEls = 'html|head|body|meta|link|header|footer|nav|main|section';
        $blockEls .= '|article|aside|div|p|ul|ol|li|table|thead|tbody|tfoot|tr|th|td';
        $blockEls .= '|h[1-6]|form|fieldset|legend|details|summary|figure|figcaption|picture|source';
        $html = preg_replace('/\s*(<\/?(?:' . $blockEls . ')(?:\s[^>]*)?>)\s*/i', '$1', $html);

        // Remove unnecessary whitespace in tag attributes
        $html = preg_replace('/(<[a-z][a-z0-9]*)\s{2,}/i', '$1 ', $html);

        // Remove type="text/javascript" from script tags (HTML5 default)
        $html = preg_replace('/<script([^>]*)\s+type=["\']text\/javascript["\']([^>]*)>/i', '<script$1$2>', $html);

        // Remove type="text/css" from style tags (HTML5 default)
        $html = preg_replace('/<style([^>]*)\s+type=["\']text\/css["\']([^>]*)>/i', '<style$1$2>', $html);

        // Restore preserved blocks
        foreach ($preservedBlocks as $index => $block) {
            $token = '<!--' . $prefix . $index . '-->';
            $html = str_replace($token, $block, $html);
        }

        return $html;
    }
}
