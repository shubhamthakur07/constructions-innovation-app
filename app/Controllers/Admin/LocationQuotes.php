<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LocationQuoteModel;

class LocationQuotes extends BaseController
{
    protected $quoteModel;

    public function __construct()
    {
        $this->quoteModel = new LocationQuoteModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Get a Quote Requests',
            'quotes' => $this->quoteModel->orderBy('created_at', 'DESC')->findAll(),
        ];

        return view('admin/location_quotes/index', $data);
    }

    public function updateStatus($id)
    {
        $quote = $this->quoteModel->find($id);

        if (!$quote) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $status = $this->request->getPost('status');
        
        if (in_array($status, ['new', 'contacted', 'completed', 'spam'])) {
            $this->quoteModel->update($id, ['status' => $status]);
            return redirect()->to('admin/location-quotes')->with('success', 'Status updated');
        }

        return redirect()->to('admin/location-quotes')->with('error', 'Invalid status');
    }

    public function delete($id)
    {
        $quote = $this->quoteModel->find($id);

        if (!$quote) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $this->quoteModel->delete($id);

        return redirect()->to('admin/location-quotes')->with('success', 'Quote deleted');
    }
}