<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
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
            'title' => lang('App.projects'),
            'projects' => $this->projectModel->orderBy('created_at', 'DESC')->findAll(),
        ];

        return view('admin/projects/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => lang('App.create_new') . ' ' . lang('App.project'),
        ];

        return view('admin/projects/create', $data);
    }

    public function store()
    {
        $rules = [
            'title' => 'required|min_length[3]|max_length[255]',
            'content' => 'required',
            'status' => 'required|in_list[published,draft]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'title' => $this->request->getPost('title'),
            'slug' => $this->request->getPost('slug') ?: null,
            'content' => $this->request->getPost('content'),
            'status' => $this->request->getPost('status'),
            'seo_title' => $this->request->getPost('seo_title'),
            'seo_desc' => $this->request->getPost('seo_desc'),
        ];

        // Handle Image Upload
        $image = $this->request->getFile('image');
        if ($image->isValid() && !$image->hasMoved()) {
            $newName = $image->getRandomName();
            $image->move(FCPATH . 'uploads/projects', $newName);
            $data['image'] = 'uploads/projects/' . $newName;

            // Pre-generate optimized WebP/AVIF versions
            $optimizer = new \App\Libraries\ImageOptimizer();
            $optimizer->optimize($data['image']);
        }

        if ($this->projectModel->insert($data)) {
            \Config\Services::cache()->delete('footer_projects');
            log_activity('Create Project', 'Created a new project: ' . $data['title']);
            if ($data['status'] === 'published') {
                command('content:generate');
            }
            return redirect()->to('admin/projects')->with('message', lang('App.saved_successfully'));
        }

        return redirect()->back()->withInput()->with('error', lang('App.action_failed'));
    }

    public function edit($id = null)
    {
        $project = $this->projectModel->find($id);

        if (!$project) {
            return redirect()->to('admin/projects')->with('error', lang('App.project_not_found'));
        }

        $data = [
            'title' => lang('App.update_project'),
            'project' => $project,
        ];

        return view('admin/projects/edit', $data);
    }

    public function update($id = null)
    {
        $project = $this->projectModel->find($id);
        if (!$project) {
            return redirect()->to('admin/projects')->with('error', lang('App.project_not_found'));
        }

        $rules = [
            'title' => 'required|min_length[3]|max_length[255]',
            'content' => 'required',
            'status' => 'required|in_list[published,draft]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'id' => $id,
            'title' => $this->request->getPost('title'),
            'slug' => $this->request->getPost('slug') ?: null,
            'content' => $this->request->getPost('content'),
            'status' => $this->request->getPost('status'),
            'seo_title' => $this->request->getPost('seo_title'),
            'seo_desc' => $this->request->getPost('seo_desc'),
        ];

        // Handle Image Upload
        $image = $this->request->getFile('image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $newName = $image->getRandomName();
            $image->move(FCPATH . 'uploads/projects', $newName);
            $data['image'] = 'uploads/projects/' . $newName;

            // Pre-generate optimized WebP/AVIF versions
            $optimizer = new \App\Libraries\ImageOptimizer();
            $optimizer->optimize($data['image']);
        }

        if ($this->projectModel->save($data)) {
            \Config\Services::cache()->delete('footer_projects');
            log_activity('Update Project', 'Updated project: ' . $data['title']);
            if ($data['status'] === 'published') {
                command('content:generate');
            }
            return redirect()->to('admin/projects')->with('message', lang('App.saved_successfully'));
        }

        return redirect()->back()->withInput()->with('error', lang('App.action_failed'));
    }

    public function delete($id = null)
    {
        $project = $this->projectModel->find($id);
        if ($this->projectModel->delete($id)) {
            \Config\Services::cache()->delete('footer_projects');
            log_activity('Delete Project', 'Deleted project: ' . ($project['title'] ?? $id));
            command('content:generate');
            return redirect()->to('admin/projects')->with('message', lang('App.deleted_successfully'));
        }

        return redirect()->to('admin/projects')->with('error', lang('App.action_failed'));
    }
}
