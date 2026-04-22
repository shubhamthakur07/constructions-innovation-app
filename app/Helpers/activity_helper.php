<?php

use App\Models\ActivityLogModel;

if (!function_exists('log_activity')) {
    function log_activity($action, $description = null)
    {
        $session = session();
        $model = new ActivityLogModel();

        $data = [
            'user_id' => $session->get('auth_user_id') ?? null, // Could be null if system action or logout
            'action' => $action,
            'description' => $description,
            'ip_address' => service('request')->getIPAddress(),
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $model->save($data);
    }
}
