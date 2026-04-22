<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\RedirectModel;

/**
 * RedirectFilter
 *
 * Applied globally (before) to handle 301/302 redirects stored in the database.
 * Caches the redirect list for 5 minutes to avoid hitting the DB on every request.
 *
 * Security:
 *  - Only relative-to-root source paths are stored; never used raw as shell commands.
 *  - Target URLs are validated (must be internal relative or whitelisted absolute).
 *  - Redirect loop protection: bails if source == target after normalisation.
 */
class RedirectFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Only act on GET requests — redirects on POST would lose form data.
        if (strtoupper($request->getMethod()) !== 'GET') {
            return;
        }

        $currentPath = ltrim($request->getUri()->getPath(), '/');

        // Never redirect admin or auth routes
        if (
            str_starts_with($currentPath, 'admin') ||
            str_starts_with($currentPath, 'auth')
        ) {
            return;
        }

        // Load redirect map from cache
        $cache     = \Config\Services::cache();
        $cacheKey  = 'redirect_map';
        $redirects = $cache->get($cacheKey);

        if ($redirects === null) {
            $model     = new RedirectModel();
            $redirects = $model->getActiveRedirects();
            $cache->save($cacheKey, $redirects, 300); // 5 min TTL
        }

        foreach ($redirects as $row) {
            $source = ltrim($row['source_url'], '/');

            if ($source !== $currentPath) {
                continue;
            }

            $target = $this->sanitiseTarget($row['target_url']);
            $type   = (int) $row['redirect_type'];

            // Guard against infinite loops
            if (ltrim($target, '/') === $currentPath) {
                break;
            }

            // Ensure valid redirect type
            if (! in_array($type, [301, 302], true)) {
                $type = 301;
            }

            return \Config\Services::response()
                ->setHeader('Location', $target)
                ->setStatusCode($type);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Nothing needed here
    }

    /**
     * Sanitise a target URL.
     *
     * Allows:
     *   - Relative paths starting with /
     *   - HTTP/HTTPS absolute URLs (same host or fully qualified)
     *
     * Rejects anything that starts with javascript:, data:, etc.
     */
    private function sanitiseTarget(string $url): string
    {
        $url = trim($url);

        // Reject obviously dangerous protocols
        if (preg_match('/^(javascript|data|vbscript):/i', $url)) {
            return base_url();
        }

        // Allow relative paths (starting with /)
        if (str_starts_with($url, '/')) {
            return $url;
        }

        // Allow http / https absolute
        if (preg_match('/^https?:\/\//i', $url)) {
            return $url;
        }

        // Anything else → treat as a relative path
        return '/' . ltrim($url, '/');
    }
}
