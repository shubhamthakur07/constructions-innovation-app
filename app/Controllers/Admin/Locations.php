<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LocationModel;

class Locations extends BaseController
{
    protected $locationModel;

    public function __construct()
    {
        $this->locationModel = new LocationModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Locations',
            'locations' => $this->locationModel->orderBy('created_at', 'DESC')->findAll(),
        ];

        return view('admin/locations/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Create New Location',
        ];

        return view('admin/locations/create', $data);
    }

    public function store()
    {
        $rules = [
            'name' => 'required|min_length[2]|max_length[255]',
            'status' => 'required|in_list[published,draft]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $slug = $this->request->getPost('slug') ?: url_title($this->request->getPost('name'), '-', true);

        $data = [
            'name' => $this->request->getPost('name'),
            'slug' => $slug,
            'content' => $this->request->getPost('content'),
            'meta_title' => $this->request->getPost('meta_title'),
            'meta_description' => $this->request->getPost('meta_description'),
            'status' => $this->request->getPost('status'),
        ];

        $this->locationModel->insert($data);

        return redirect()->to('admin/locations')->with('success', 'Location created successfully');
    }

    public function edit($id)
    {
        $location = $this->locationModel->find($id);

        if (!$location) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title' => 'Edit Location',
            'location' => $location,
        ];

        return view('admin/locations/edit', $data);
    }

    public function update($id)
    {
        $location = $this->locationModel->find($id);

        if (!$location) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $rules = [
            'name' => 'required|min_length[2]|max_length[255]',
            'status' => 'required|in_list[published,draft]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $slug = $this->request->getPost('slug') ?: url_title($this->request->getPost('name'), '-', true);

        $data = [
            'name' => $this->request->getPost('name'),
            'slug' => $slug,
            'content' => $this->request->getPost('content'),
            'meta_title' => $this->request->getPost('meta_title'),
            'meta_description' => $this->request->getPost('meta_description'),
            'status' => $this->request->getPost('status'),
        ];

        $this->locationModel->update($id, $data);

        return redirect()->to('admin/locations')->with('success', 'Location updated successfully');
    }

    public function delete($id)
    {
        $location = $this->locationModel->find($id);

        if (!$location) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $this->locationModel->delete($id);

        return redirect()->to('admin/locations')->with('success', 'Location deleted successfully');
    }
}