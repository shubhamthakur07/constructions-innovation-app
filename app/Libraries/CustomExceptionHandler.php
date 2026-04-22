<?php

namespace App\Libraries;

use CodeIgniter\Debug\ExceptionHandlerInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Throwable;

/**
 * Custom Exception Handler
 *
 * Implements ExceptionHandlerInterface to render error pages using
 * the public layout with site settings and navigation.
 */
class CustomExceptionHandler implements ExceptionHandlerInterface
{
    /**
     * HTTP error codes mapped to their view names.
     */
    private array $errorViews = [
        400 => 'errors/html/error_400',
        401 => 'errors/html/error_401',
        403 => 'errors/html/error_403',
        404 => 'errors/html/error_404',
        405 => 'errors/html/error_405',
        408 => 'errors/html/error_408',
        429 => 'errors/html/error_429',
        500 => 'errors/html/error_500',
        503 => 'errors/html/error_503',
    ];

    /**
     * Determines the view to display based on the status code,
     * injecting site settings and menu data for the public layout.
     */
    public function handle(
        Throwable $exception,
        RequestInterface $request,
        ResponseInterface $response,
        int $statusCode,
        int $exitCode,
    ): void {
        // CLI requests: simple text output
        if (is_cli()) {
            $this->renderCli($exception, $statusCode, $exitCode);
            return;
        }

        // Load global data for the public layout
        $viewData = $this->getLayoutData();
        $viewData['title']      = $statusCode . ' Error';
        $viewData['message']    = $exception->getMessage();
        $viewData['statusCode'] = $statusCode;

        // Determine which view to render
        $viewFile = $this->errorViews[$statusCode] ?? 'errors/html/error_generic';

        try {
            $response->setStatusCode($statusCode);
            $response->setBody(view($viewFile, $viewData));
            $response->send();
        } catch (Throwable $e) {
            // Fallback: minimal HTML if the custom view itself fails
            $this->renderFallback($statusCode, $exception, $e);
        }
    }

    /**
     * Load site settings, menu, footer projects, and all data required by layouts/public.
     */
    private function getLayoutData(): array
    {
        $data = [];

        try {
            helper(['activity', 'text', 'image', 'asset']);

            $cache = \Config\Services::cache();

            // Load settings (use cache when available)
            $globalSettings = $cache->get('global_settings');
            if ($globalSettings === null) {
                $settingsModel = new \App\Models\SettingsModel();
                $settings = $settingsModel->findAll();
                $globalSettings = [];
                foreach ($settings as $s) {
                    $globalSettings[$s['key']] = $s['value'];
                }
                $cache->save('global_settings', $globalSettings, 300);
            }

            // Load menu (use cache when available)
            $menuItems = $cache->get('global_menu');
            if ($menuItems === null) {
                $menuModel = new \App\Models\MenuModel();
                $menuItems = $menuModel->getMenuTree();
                $cache->save('global_menu', $menuItems, 300);
            }

            // Load footer projects (use cache when available)
            $footerProjects = $cache->get('footer_projects');
            if ($footerProjects === null) {
                $projectModel = new \App\Models\ProjectModel();
                $footerProjects = $projectModel->where('status', 'published')
                    ->orderBy('views', 'DESC')
                    ->findAll(4);
                $cache->save('footer_projects', $footerProjects, 600);
            }

            $data['siteSettings']      = $globalSettings;
            $data['headerMenu']        = $menuItems;
            $data['footerProjects']    = $footerProjects;
            $data['currentLocale']     = service('request')->getLocale();
            $data['mapboxAccessToken'] = getenv('MAPBOX_ACCESS_TOKEN');
            $data['turnstileSiteKey']  = env('TURNSTILE_SITE_KEY', '') ?: null;
        } catch (Throwable $e) {
            // If DB is down, use sensible defaults so the layout still renders
            $data['siteSettings']      = [];
            $data['headerMenu']        = [];
            $data['footerProjects']    = [];
            $data['currentLocale']     = 'en';
            $data['mapboxAccessToken'] = null;
            $data['turnstileSiteKey']  = null;
        }

        return $data;
    }

    /**
     * Render a simple CLI error message.
     */
    private function renderCli(Throwable $exception, int $statusCode, int $exitCode): void
    {
        $message = $exception->getMessage();
        fwrite(STDERR, "ERROR [{$statusCode}]: {$message}\n");
        fwrite(STDERR, $exception->getFile() . ':' . $exception->getLine() . "\n");
        exit($exitCode);
    }

    /**
     * Minimal HTML fallback when the view itself fails to render.
     */
    private function renderFallback(int $statusCode, Throwable $original, Throwable $viewError): void
    {
        http_response_code($statusCode);
        echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Error ' . $statusCode . '</title>';
        echo '<style>body{font-family:sans-serif;text-align:center;padding:60px 20px;background:#f8f9fa;color:#333}';
        echo 'h1{font-size:4rem;margin-bottom:10px}p{color:#666;max-width:500px;margin:10px auto}';
        echo 'a{color:#ff6600;text-decoration:none;font-weight:600}</style></head>';
        echo '<body><h1>' . $statusCode . '</h1>';
        echo '<p>An error occurred. Please try again later.</p>';
        echo '<p><a href="/">Back to Home</a></p>';
        if (ENVIRONMENT !== 'production') {
            echo '<hr><p style="color:#c00;font-size:0.85rem">' . esc($viewError->getMessage()) . '</p>';
        }
        echo '</body></html>';
    }
}
