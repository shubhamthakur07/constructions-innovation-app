<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PageModel;

class Pages extends BaseController
{
    protected $pageModel;

    public function __construct()
    {
        $this->pageModel = new PageModel();
    }

    public function index()
    {
        $data = [
            'title' => lang('App.custom_pages'),
            'pages' => $this->pageModel->orderBy('created_at', 'DESC')->findAll(),
        ];

        return view('admin/pages/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => lang('App.create_new_page'),
        ];

        return view('admin/pages/create', $data);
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
            'content' => $this->request->getPost('content'), // CKEditor content
            'status' => $this->request->getPost('status'),
            'seo_title' => $this->request->getPost('seo_title'),
            'seo_desc' => $this->request->getPost('seo_desc'),
        ];

        if ($this->pageModel->insert($data)) {
            log_activity('Create Page', 'Created a new page: ' . $data['title']);
            if ($data['status'] === 'published') {
                command('content:generate');
            }
            return redirect()->to('admin/pages')->with('message', lang('App.saved_successfully'));
        }

        return redirect()->back()->withInput()->with('error', lang('App.action_failed'));
    }

    public function edit($id = null)
    {
        $page = $this->pageModel->find($id);

        if (!$page) {
            return redirect()->to('admin/pages')->with('error', lang('App.page_not_found'));
        }

        $data = [
            'title' => lang('App.update_page'),
            'page' => $page,
        ];

        return view('admin/pages/edit', $data);
    }

    public function update($id = null)
    {
        $page = $this->pageModel->find($id);
        if (!$page) {
            return redirect()->to('admin/pages')->with('error', lang('App.page_not_found'));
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

        if ($this->pageModel->save($data)) {
            log_activity('Update Page', 'Updated page: ' . $data['title']);
            if ($data['status'] === 'published') {
                command('content:generate');
            }
            return redirect()->to('admin/pages')->with('message', lang('App.saved_successfully'));
        }

        return redirect()->back()->withInput()->with('error', lang('App.action_failed'));
    }

    public function delete($id = null)
    {
        $page = $this->pageModel->find($id);
        if ($this->pageModel->delete($id)) {
            log_activity('Delete Page', 'Deleted page: ' . ($page['title'] ?? $id));
            command('content:generate');
            return redirect()->to('admin/pages')->with('message', lang('App.deleted_successfully'));
        }

        return redirect()->to('admin/pages')->with('error', lang('App.action_failed'));
    }
}
