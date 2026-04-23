<?php

namespace App\Models;

use CodeIgniter\Model;

class LocationQuoteModel extends Model
{
    protected $table            = 'location_quotes';
    protected $primaryKey      = 'id';
    protected $useAutoIncrement = true;
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields  = [
        'location_slug',
        'first_name',
        'last_name',
        'email',
        'postcode',
        'mobile',
        'status',
        'created_at',
        'updated_at',
        'deleted_at'
    ];
    protected array $casts = [];
    protected $validationRules = [
        'first_name' => 'required|min_length[1]|max_length[100]',
        'last_name'  => 'required|min_length[1]|max_length[100]',
        'email'      => 'required|valid_email',
        'postcode'   => 'required|min_length[1]|max_length[20]',
        'mobile'     => 'required|min_length[1]|max_length[50]',
    ];
}