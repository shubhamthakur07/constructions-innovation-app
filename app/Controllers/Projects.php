<?php

namespace App\Controllers;

use App\Models\ProjectModel;

class Projects extends BaseController
{
    protected $projectModel;

    public function __construct()
    {
        $this->projectModel = new ProjectModel();
    }

    public function index()
    {
        $data = [
            'title' => lang('App.our_projects'),
            'projects' => $this->projectModel->where('status', 'published')->orderBy('created_at', 'DESC')->paginate(9),
            'pager' => $this->projectModel->pager,
            'breadcrumbProvided' => true,
        ];
        $this->response->removeHeader('Cache-Control');
        $this->response->removeHeader('Pragma');
        $this->response->setHeader('Cache-Control', 'public, max-age=300, s-maxage=3600');

        return view('projects/index', $data);
    }

    public function show($slug)
    {
        $project = $this->projectModel->where('slug', $slug)->where('status', 'published')->first();

        if (!$project) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Increment Views
        $this->projectModel->update($project['id'], ['views' => $project['views'] + 1]);

        $data = [
            'title' => $project['seo_title'] ?: $project['title'],
            'project' => $project,
            'breadcrumbProvided' => true,
        ];
        $this->response->removeHeader('Cache-Control');
        $this->response->removeHeader('Pragma');
        $this->response->setHeader('Cache-Control', 'public, max-age=300, s-maxage=3600');

        return view('projects/show', $data);
    }
}