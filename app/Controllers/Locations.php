<?php

namespace App\Controllers;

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
}