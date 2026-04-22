<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MenuModel;

class Menus extends BaseController
{
    public function index()
    {
        $model = new MenuModel();

        $data = [
            'title' => lang('App.menu_management'),
            'menuItems' => $model->orderBy('position', 'ASC')->findAll(),
            'parentItems' => $model->where('parent_id IS NULL')->orderBy('position', 'ASC')->findAll(),
        ];

        return view('admin/menus/index', $data);
    }

    public function store()
    {
        $model = new MenuModel();

        $rules = [
            'title' => 'required|min_length[2]|max_length[255]',
            'url' => 'required|max_length[255]',
            'type' => 'required|in_list[link,button]',
            'target' => 'required|in_list[_self,_blank]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', lang('App.action_failed'));
        }

        $data = [
            'title' => $this->request->getPost('title'),
            'url' => $this->request->getPost('url'),
            'type' => $this->request->getPost('type'),
            'target' => $this->request->getPost('target'),
            'position' => $this->request->getPost('position') ?? 0,
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
            'parent_id' => $this->request->getPost('parent_id') ?: null,
        ];

        if ($model->insert($data)) {
            \Config\Services::cache()->delete('global_menu');
            return redirect()->back()->with('message', lang('App.saved_successfully'));
        }

        return redirect()->back()->with('error', lang('App.action_failed'));
    }

    public function update($id = null)
    {
        $model = new MenuModel();

        if (!$id) {
            return redirect()->back()->with('error', lang('App.action_failed'));
        }

        $rules = [
            'title' => 'required|min_length[2]|max_length[255]',
            'url' => 'required|max_length[255]',
            'type' => 'required|in_list[link,button]',
            'target' => 'required|in_list[_self,_blank]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', lang('App.action_failed'));
        }

        $data = [
            'title' => $this->request->getPost('title'),
            'url' => $this->request->getPost('url'),
            'type' => $this->request->getPost('type'),
            'target' => $this->request->getPost('target'),
            'position' => $this->request->getPost('position') ?? 0,
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
            'parent_id' => $this->request->getPost('parent_id') ?: null,
        ];

        if ($model->update($id, $data)) {
            \Config\Services::cache()->delete('global_menu');
            return redirect()->back()->with('message', lang('App.saved_successfully'));
        }

        return redirect()->back()->with('error', lang('App.action_failed'));
    }

    public function delete($id = null)
    {
        $model = new MenuModel();

        if ($model->delete($id)) {
            \Config\Services::cache()->delete('global_menu');
            return redirect()->back()->with('message', lang('App.deleted_successfully'));
        }

        return redirect()->back()->with('error', lang('App.action_failed'));
    }
}
