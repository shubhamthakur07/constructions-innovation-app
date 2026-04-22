<?php

namespace App\Controllers;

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
            'title' => lang('App.blog_news'),
            'posts' => $this->postModel->where('status', 'published')->orderBy('created_at', 'DESC')->paginate(9),
            'pager' => $this->postModel->pager,
            'breadcrumbProvided' => true,
        ];
        $this->response->removeHeader('Cache-Control');
        $this->response->removeHeader('Pragma');
        $this->response->setHeader('Cache-Control', 'public, max-age=300, s-maxage=3600');

        return view('posts/index', $data);
    }

    public function show($slug)
    {
        $post = $this->postModel->where('slug', $slug)->where('status', 'published')->first();

        if (!$post) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Increment Views
        $this->postModel->update($post['id'], ['views' => $post['views'] + 1]);

        $data = [
            'title' => $post['seo_title'] ?: $post['title'],
            'post' => $post,
            'breadcrumbProvided' => true,
        ];
        $this->response->removeHeader('Cache-Control');
        $this->response->removeHeader('Pragma');
        $this->response->setHeader('Cache-Control', 'public, max-age=300, s-maxage=3600');

        return view('posts/show', $data);
    }
}