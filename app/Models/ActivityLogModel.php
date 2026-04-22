<?php

namespace App\Models;

use CodeIgniter\Model;

class ActivityLogModel extends Model
{
    protected $table = 'activity_logs';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = ['user_id', 'action', 'description', 'ip_address', 'created_at'];

    // Dates
    protected $useTimestamps = false; // We manage created_at manually or via default current_timestamp
}
