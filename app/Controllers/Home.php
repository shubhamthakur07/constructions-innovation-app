<?php

namespace App\Controllers;

use App\Models\PostModel;
use App\Models\ProjectModel;

class Home extends BaseController
{
    public function index()
    {
        // Cache this page for 5 minutes (300 seconds)
        $this->cachePage(300);

        $postModel = new PostModel();
        $projectModel = new ProjectModel();

        $data = [
            'title' => lang('App.home'),
            'latest_posts' => $postModel->where('status', 'published')->orderBy('created_at', 'DESC')->findAll(3),
            'latest_projects' => $projectModel->where('status', 'published')->orderBy('created_at', 'DESC')->findAll(3),
            'skipGlobalOrgSchema' => true, // Homepage has HomeAndConstructionBusiness which is more specific
        ];

        $this->response->removeHeader('Cache-Control');
        $this->response->removeHeader('Pragma');
        $this->response->setHeader('Cache-Control', 'public, max-age=300, s-maxage=3600');

        return view('home', $data);
    }
}
