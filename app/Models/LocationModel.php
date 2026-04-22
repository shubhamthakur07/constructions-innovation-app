<?php

namespace App\Models;

use CodeIgniter\Model;

class LocationModel extends Model
{
    protected $table            = 'locations';
    protected $primaryKey      = 'id';
    protected $useAutoIncrement = true;
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields  = [
        'name',
        'slug',
        'content',
        'meta_title',
        'meta_description',
        'status',
        'created_at',
        'updated_at',
        'deleted_at'
    ];
    protected array $casts = [];
    protected $validationRules = [
        'name' => 'required|min_length[2]|max_length[255]',
        'slug' => 'required|min_length[2]|max_length[255]|is_unique[locations.slug,id,{id}]',
    ];

    public function getLocationBySlug($slug)
    {
        return $this->where('slug', $slug)
            ->where('status', 'published')
            ->first();
    }
}