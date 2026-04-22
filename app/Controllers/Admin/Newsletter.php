<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Newsletter extends BaseController
{
    public function index()
    {
        $model = new \App\Models\NewsletterSubscriberModel();
        $data = [
            'title' => lang('App.newsletter_subscribers'),
            'subscribers' => $model->orderBy('created_at', 'DESC')->findAll(),
            'total' => $model->countAll(),
            'verified' => $model->where('is_verified', 1)->countAllResults(),
        ];
        return view('admin/newsletter/index', $data);
    }

    public function broadcast()
    {
        return view('admin/newsletter/broadcast', ['title' => lang('App.send_broadcast')]);
    }

    public function sendBroadcast()
    {
        $subject = $this->request->getPost('subject');
        $body = $this->request->getPost('body');

        if (empty($subject) || empty($body)) {
            return redirect()->back()->withInput()->with('error', lang('App.subject_body_required'));
        }

        $subscriberModel = new \App\Models\NewsletterSubscriberModel();
        $broadcastModel = new \App\Models\NewsletterBroadcastModel();

        // Get verified subscribers
        $subscribers = $subscriberModel->where('is_verified', 1)->findAll();

        if (empty($subscribers)) {
            return redirect()->back()->with('error', lang('App.no_verified_subscribers'));
        }

        // Create broadcast record
        $broadcastId = $broadcastModel->insert([
            'subject' => $subject,
            'body' => $body,
            'sent_at' => date('Y-m-d H:i:s'),
            'created_at' => date('Y-m-d H:i:s')
        ]);

        $email = \Config\Services::email();
        $settingsModel = new \App\Models\SettingsModel();
        $fromEmail = $settingsModel->getValue('site_email') ?? 'admin@example.com';
        $fromName = $settingsModel->getValue('site_name') ?? 'Constructions Innovation';
        $secret = getenv('encryption.key') ?: 'ci4-secret-key';

        $sentCount = 0;
        foreach ($subscribers as $sub) {
            $email->clear();
            $email->setFrom($fromEmail, $fromName);
            $email->setTo($sub['email']);
            $email->setSubject($subject);
            $email->setMailType('html');

            // Generate tracking pixel URL
            $hash = md5($broadcastId . $sub['id'] . $secret);
            $trackUrl = base_url("newsletter/track/$broadcastId/{$sub['id']}/$hash");
            $tracker = '<img src="' . $trackUrl . '" width="1" height="1" style="display:none;" />';

            // Wrap body
            $fullBody = view('emails/newsletter_broadcast', [
                'body' => $body,
                'tracker' => $tracker,
                'subject' => $subject,
                'siteName' => $fromName,
                'siteLogo' => !empty($settingsModel->getValue('site_logo')) ? base_url($settingsModel->getValue('site_logo')) : null,
                'unsubscribeLink' => base_url('newsletter/unsubscribe/' . $sub['id'])
            ]);

            $email->setMessage($fullBody);

            if ($email->send()) {
                $sentCount++;
            }
        }

        return redirect()->to('admin/newsletter/history')->with('message', lang('App.broadcast_sent_count', [$sentCount]));
    }

    public function history()
    {
        $broadcastModel = new \App\Models\NewsletterBroadcastModel();
        $logModel = new \App\Models\NewsletterLogModel();

        $broadcasts = $broadcastModel->orderBy('sent_at', 'DESC')->findAll();

        // Attach stats
        foreach ($broadcasts as &$b) {
            $b['opens'] = $logModel->where('broadcast_id', $b['id'])->countAllResults();
            // Unique opens? LogModel currently logs unique per broadcast/user so countAllResults is fine.
        }

        return view('admin/newsletter/history', [
            'title' => lang('App.broadcast_history'),
            'broadcasts' => $broadcasts
        ]);
    }

    public function deleteSubscriber($id)
    {
        $model = new \App\Models\NewsletterSubscriberModel();
        $model->delete($id);
        return redirect()->back()->with('message', lang('App.subscriber_deleted'));
    }
}
