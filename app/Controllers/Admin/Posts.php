<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PostModel;

class Posts extends BaseController
{
    protected $postModel;

    public function __construct()
    {
        $this->postModel = new PostModel();
    }

    public function index()
    {
        $data = [
            'title' => lang('App.blog_posts'),
            'posts' => $this->postModel->orderBy('created_at', 'DESC')->findAll(),
        ];

        return view('admin/posts/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => lang('App.create_new_post'),
        ];

        return view('admin/posts/create', $data);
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
            $image->move(FCPATH . 'uploads/posts', $newName);
            $data['image'] = 'uploads/posts/' . $newName;

            // Pre-generate optimized WebP/AVIF versions
            $optimizer = new \App\Libraries\ImageOptimizer();
            $optimizer->optimize($data['image']);
        }

        if ($this->postModel->insert($data)) {
            log_activity('Create Post', 'Created a new blog post: ' . $data['title']);
            if ($data['status'] === 'published') {
                command('content:generate');
            }
            return redirect()->to('admin/posts')->with('message', lang('App.saved_successfully'));
        }

        return redirect()->back()->withInput()->with('error', lang('App.action_failed'));
    }

    public function edit($id = null)
    {
        $post = $this->postModel->find($id);

        if (!$post) {
            return redirect()->to('admin/posts')->with('error', lang('App.post_not_found'));
        }

        $data = [
            'title' => lang('App.update_post'),
            'post' => $post,
        ];

        return view('admin/posts/edit', $data);
    }

    public function update($id = null)
    {
        $post = $this->postModel->find($id);
        if (!$post) {
            return redirect()->to('admin/posts')->with('error', lang('App.post_not_found'));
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
            $image->move(FCPATH . 'uploads/posts', $newName);
            $data['image'] = 'uploads/posts/' . $newName;

            // Pre-generate optimized WebP/AVIF versions
            $optimizer = new \App\Libraries\ImageOptimizer();
            $optimizer->optimize($data['image']);
        }

        if ($this->postModel->save($data)) {
            log_activity('Update Post', 'Updated blog post: ' . $data['title']);
            if ($data['status'] === 'published') {
                command('content:generate');
            }
            return redirect()->to('admin/posts')->with('message', lang('App.saved_successfully'));
        }

        return redirect()->back()->withInput()->with('error', lang('App.action_failed'));
    }

    public function delete($id = null)
    {
        $post = $this->postModel->find($id);
        if ($this->postModel->delete($id)) {
            log_activity('Delete Post', 'Deleted blog post: ' . ($post['title'] ?? $id));
            command('content:generate');
            return redirect()->to('admin/posts')->with('message', lang('App.deleted_successfully'));
        }

        return redirect()->to('admin/posts')->with('error', lang('App.action_failed'));
    }
}
