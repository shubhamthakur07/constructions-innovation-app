<?php

namespace App\Controllers;

use App\Models\LocationModel;
use App\Models\LocationQuoteModel;

class Locations extends BaseController
{
    protected $locationModel;
    protected $quoteModel;

    public function __construct()
    {
        $this->locationModel = new LocationModel();
        $this->quoteModel = new LocationQuoteModel();
    }

    public function index()
    {
        $locations = $this->locationModel->where('status', 'published')->findAll();

        $data = [
            'title'              => 'Locations',
            'breadcrumbProvided' => true,
            'locations'          => $locations,
        ];

        return view('locations/index', $data);
    }

    public function show($slug)
    {
        $location = $this->locationModel->getLocationBySlug($slug);

        if (!$location) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title'         => $location['meta_title'] ?? "Solar in " . $location['name'],
            'location'      => $location,
            'slug'          => $slug,
            'locationName'  => $location['name'],
            'content'       => $location['content'] ?? '',
        ];

        return view('locations/show', $data);
    }

    public function submitQuote()
    {
        $rules = [
            'first_name' => 'required|min_length[1]|max_length[100]',
            'last_name'  => 'required|min_length[1]|max_length[100]',
            'email'      => 'required|valid_email',
            'postcode'   => 'required|min_length[1]|max_length[20]',
            'mobile'     => 'required|min_length[1]|max_length[50]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'location_slug' => $this->request->getPost('location_slug'),
            'first_name'    => $this->request->getPost('first_name'),
            'last_name'     => $this->request->getPost('last_name'),
            'email'         => $this->request->getPost('email'),
            'postcode'      => $this->request->getPost('postcode'),
            'mobile'        => $this->request->getPost('mobile'),
            'status'        => 'new',
        ];

        $this->quoteModel->insert($data);

        return redirect()->back()->with('success', 'Thank you! Your quote request has been submitted. We will contact you soon.');
    }
}