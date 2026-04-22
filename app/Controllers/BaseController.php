<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 *
 * Extend this class in any new controllers:
 * ```
 *     class Home extends BaseController
 * ```
 *
 * For security, be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */

    // protected $session;

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Load here all helpers you want to be available in your controllers that extend BaseController.
        // Caution: Do not put the this below the parent::initController() call below.
        // $this->helpers = ['form', 'url'];

        // Caution: Do not edit this line.
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.
        // $this->session = service('session');
        helper(['activity', 'text', 'image', 'asset']);

        $cache = \Config\Services::cache();

        // Global Settings Injection (cached for 5 minutes)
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

        // Global Menu Injection (cached for 5 minutes)
        $menuItems = $cache->get('global_menu');
        if ($menuItems === null) {
            $menuModel = new \App\Models\MenuModel();
            $menuItems = $menuModel->getMenuTree();
            $cache->save('global_menu', $menuItems, 300);
        }

        // ----------------------------------------------------------------
        // Admin Language Switcher Logic
        // ----------------------------------------------------------------
        $uri = service('uri');
        if ($uri->getSegment(1) === 'admin') {
            $session = service('session');
            $adminLang = $session->get('admin_lang');
            if ($adminLang && in_array($adminLang, ['en', 'fr'])) {
                /** @var \CodeIgniter\HTTP\IncomingRequest $request */
                $request->setLocale($adminLang);
            }
        }

        // Footer Projects (cached for 10 minutes)
        $footerProjects = $cache->get('footer_projects');
        if ($footerProjects === null) {
            $projectModel = new \App\Models\ProjectModel();
            $footerProjects = $projectModel->where('status', 'published')
                ->orderBy('views', 'DESC')
                ->findAll(4);
            $cache->save('footer_projects', $footerProjects, 600);
        }

        // Share with all views
        // Note: CodeIgniter 4 View Renderer service is singleton-like for the request
        $renderer = \Config\Services::renderer();
        $renderer->setData([
            'siteSettings'     => $globalSettings,
            'headerMenu'       => $menuItems,
            'footerProjects'   => $footerProjects,
            'currentLocale'    => $request->getLocale(),
            'mapboxAccessToken' => getenv('MAPBOX_ACCESS_TOKEN'),
            'turnstileSiteKey' => env('TURNSTILE_SITE_KEY', '') ?: null,
        ], 'raw');
    }
}
