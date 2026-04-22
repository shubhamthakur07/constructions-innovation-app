<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index()
    {
        $data = [
            'title' => lang('App.dashboard'),
        ];

        // Access the database
        $db = \Config\Database::connect();

        // Fetch counts securely
        // Using try-catch to handle potential errors if tables don't exist yet (though migrating first solves this)
        try {
            $data['users_count'] = $db->table('users')->countAll();
            $data['posts_count'] = $db->table('posts')->countAll();
            $data['projects_count'] = $db->table('projects')->countAll();
            $data['pages_count'] = $db->table('pages')->countAll();

            // Top 5 Projects by Views
            $data['top_projects'] = $db->table('projects')
                ->orderBy('views', 'DESC')
                ->limit(5)
                ->get()->getResultArray();

            // Top 5 Posts by Views
            $data['top_posts'] = $db->table('posts')
                ->orderBy('views', 'DESC')
                ->limit(5)
                ->get()->getResultArray();

            // Last 5 Contact Messages
            $data['recent_messages'] = $db->table('contact_messages')
                ->orderBy('created_at', 'DESC')
                ->limit(5)
                ->get()->getResultArray();

            // Last 10 Activity Logs
            $data['activity_logs'] = $db->table('activity_logs')
                ->select('activity_logs.*, users.username')
                ->join('users', 'users.id = activity_logs.user_id', 'left')
                ->orderBy('activity_logs.created_at', 'DESC')
                ->limit(10)
                ->get()->getResultArray();

        } catch (\Exception $e) {
            $data['users_count'] = 0;
            $data['posts_count'] = 0;
            $data['projects_count'] = 0;
            $data['pages_count'] = 0;
            $data['top_projects'] = [];
            $data['top_posts'] = [];
            $data['recent_messages'] = [];
            $data['activity_logs'] = [];
        }

        return view('admin/dashboard', $data);
    }

    public function setLanguage($locale)
    {
        if (in_array($locale, ['en', 'fr'])) {
            session()->set('admin_lang', $locale);
        }
        return redirect()->back();
    }
}
