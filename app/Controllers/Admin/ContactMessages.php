<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ContactMessageModel;

class ContactMessages extends BaseController
{
    public function index()
    {
        $model = new ContactMessageModel();
        $data = [
            'title' => lang('App.contact_messages'),
            'messages' => $model->orderBy('created_at', 'DESC')->findAll(),
        ];

        return view('admin/contact_messages/index', $data);
    }

    public function delete($id = null)
    {
        $model = new ContactMessageModel();
        if ($model->delete($id)) {
            return redirect()->to('admin/contact-messages')->with('message', lang('App.deleted_successfully'));
        }
        return redirect()->to('admin/contact-messages')->with('error', lang('App.action_failed'));
    }
}
