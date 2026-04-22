<?php

namespace App\Controllers;

use App\Models\PageModel;

class Pages extends BaseController
{
    protected $pageModel;

    public function __construct()
    {
        $this->pageModel = new PageModel();
    }

    public function show($slug)
    {
        $page = $this->pageModel->where('slug', $slug)->where('status', 'published')->first();

        // If the home page or specific preserved routes are requested via this controller, handle gracefully or rely on routing
        if (!$page) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Cache static pages for 10 minutes
        $this->cachePage(600);

        $data = [
            'title' => $page['seo_title'] ?: $page['title'],
            'page' => $page,
            'breadcrumbProvided' => true,
        ];
        $this->response->removeHeader('Cache-Control');
        $this->response->removeHeader('Pragma');
        $this->response->setHeader('Cache-Control', 'public, max-age=300, s-maxage=3600');

        return view('pages/show', $data);
    }
}
