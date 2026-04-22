<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Full-Page HTML Cache Filter
 *
 * Caches the final rendered HTML (post-minification) and serves it
 * on subsequent requests with near-zero TTFB. This runs before any
 * controller logic, bypassing DB queries and view rendering entirely.
 *
 * Only caches GET requests to public (non-admin, non-auth) pages.
 */
class FullPageCacheFilter implements FilterInterface
{
    /** Cache TTL in seconds (default 10 minutes) */
    private const TTL = 600;

    /** Cache key prefix */
    private const PREFIX = 'fpc_';

    public function before(RequestInterface $request, $arguments = null)
    {
        // Only cache GET requests
        if ($request->getMethod() !== 'get') {
            return;
        }

        // Skip admin, auth, AJAX, and POST-like routes
        $path = trim($request->getUri()->getPath(), '/');
        if ($this->shouldSkip($path, $request)) {
            return;
        }

        $key = $this->cacheKey($request);
        $cached = cache($key);

        if ($cached !== null) {
            $response = service('response');
            $response->setBody($cached['body']);
            $response->setStatusCode(200);
            $response->setHeader('Content-Type', 'text/html; charset=UTF-8');
            $response->setHeader('X-FPC', 'HIT');

            // Restore original cache headers
            if (!empty($cached['headers'])) {
                foreach ($cached['headers'] as $name => $value) {
                    $response->setHeader($name, $value);
                }
            }

            return $response;
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Only cache successful GET HTML responses
        if ($request->getMethod() !== 'get') {
            return;
        }

        $contentType = $response->getHeaderLine('Content-Type');
        if (strpos($contentType, 'text/html') === false) {
            return;
        }

        if ($response->getStatusCode() !== 200) {
            return;
        }

        $path = trim($request->getUri()->getPath(), '/');
        if ($this->shouldSkip($path, $request)) {
            return;
        }

        $body = $response->getBody();
        if (empty($body)) {
            return;
        }

        $key = $this->cacheKey($request);

        $cacheData = [
            'body'    => $body,
            'headers' => [
                'Cache-Control' => $response->getHeaderLine('Cache-Control') ?: 'public, max-age=300',
            ],
        ];

        cache()->save($key, $cacheData, self::TTL);
        $response->setHeader('X-FPC', 'MISS');
    }

    /**
     * Determine whether to skip caching for this path.
     */
    private function shouldSkip(string $path, RequestInterface $request): bool
    {
        // Skip admin and auth routes
        if (preg_match('#^(admin|auth)(/|$)#', $path)) {
            return true;
        }

        // Skip AJAX
        if ($request->isAJAX()) {
            return true;
        }

        // Skip routes that handle form submissions
        if (in_array($path, ['contact/send', 'newsletter/subscribe', 'paypal/create-order', 'paypal/capture-order'])) {
            return true;
        }

        // Skip newsletter tracking
        if (str_starts_with($path, 'newsletter/track')) {
            return true;
        }

        return false;
    }

    /**
     * Generate a unique cache key for this request.
     */
    private function cacheKey(RequestInterface $request): string
    {
        $uri = $request->getUri();
        $path = trim($uri->getPath(), '/');
        $query = $uri->getQuery();

        $raw = $path;
        if (!empty($query)) {
            $raw .= '?' . $query;
        }

        return self::PREFIX . md5($raw);
    }
}
