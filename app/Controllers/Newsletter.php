<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Libraries\Turnstile;
use CodeIgniter\HTTP\ResponseInterface;

class Newsletter extends BaseController
{
    public function subscribe()
    {
        $isAjax = $this->request->isAJAX();

        // --- Cloudflare Turnstile verification ---
        $turnstile = new Turnstile();
        if ($turnstile->isConfigured()) {
            $token = $this->request->getPost('cf-turnstile-response') ?? '';
            $ip    = $this->request->getIPAddress();
            if (! $turnstile->verify($token, $ip)) {
                $msg = lang('App.turnstile_failed');
                if ($isAjax) {
                    return $this->response->setJSON(['status' => 'error', 'message' => $msg]);
                }
                return redirect()->back()->with('error', $msg);
            }
        }

        $email = $this->request->getPost('email');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            if ($isAjax) {
                return $this->response->setJSON(['status' => 'error', 'message' => lang('App.invalid_email')]);
            }
            return redirect()->back()->with('error', lang('App.invalid_email'));
        }

        $model = new \App\Models\NewsletterSubscriberModel();
        $existing = $model->where('email', $email)->first();

        if ($existing) {
            if ($existing['is_verified']) {
                if ($isAjax) {
                    return $this->response->setJSON(['status' => 'info', 'message' => lang('App.already_subscribed')]);
                }
                return redirect()->back()->with('message', lang('App.already_subscribed'));
            }
            if ($isAjax) {
                return $this->response->setJSON(['status' => 'info', 'message' => lang('App.subscription_pending_verify')]);
            }
            return redirect()->back()->with('message', lang('App.subscription_pending_verify'));
        }

        $token = bin2hex(random_bytes(16));
        $model->insert([
            'email' => $email,
            'verification_token' => $token,
            'is_verified' => 0
        ]);

        // Send Verification Email
        $mail = \Config\Services::email();
        $settingsModel = new \App\Models\SettingsModel();
        $siteName = $settingsModel->getValue('site_name') ?? 'Constructions Innovation';
        $siteEmail = $settingsModel->getValue('site_email') ?? 'noreply@example.com';

        $mail->setFrom($siteEmail, $siteName);
        $mail->setTo($email);
        $mail->setSubject(lang('App.newsletter_verification_subject'));

        $verifyUrl = base_url("newsletter/verify/$token");
        $message = view('emails/newsletter_verification', [
            'link' => $verifyUrl,
            'siteName' => $siteName,
            'siteLogo' => !empty($settingsModel->getValue('site_logo')) ? base_url($settingsModel->getValue('site_logo')) : null
        ]);

        $mail->setMessage($message);
        $mail->send();

        if ($isAjax) {
            return $this->response->setJSON(['status' => 'success', 'message' => lang('App.subscription_success_check_email')]);
        }
        return redirect()->back()->with('message', lang('App.subscription_success_check_email'));
    }

    public function verify($token)
    {
        $model = new \App\Models\NewsletterSubscriberModel();
        $subscriber = $model->where('verification_token', $token)->first();

        if ($subscriber) {
            $model->update($subscriber['id'], [
                'is_verified' => 1,
                'verification_token' => null // Invalidate token
            ]);

            return view('newsletter_confirmed', [
                'title' => lang('App.newsletter_confirmed_title'),
                'subscriberEmail' => $subscriber['email'],
            ]);
        }

        return redirect()->to('/')->with('error', lang('App.newsletter_verify_invalid'));
    }

    public function unsubscribe($id)
    {
        $model = new \App\Models\NewsletterSubscriberModel();

        // Security: Ideally verify this action, but for now just using ID
        if ($model->delete($id)) {
            return redirect()->to('/')->with('message', 'Vous avez été désabonné de la newsletter.');
        }

        return redirect()->to('/')->with('error', 'Impossible de vous désabonner ou utilisateur introuvable.');
    }

    public function track($broadcastId, $subscriberId, $hash)
    {
        // Simple security check
        $secret = getenv('encryption.key') ?: 'ci4-secret-key';
        $verifyHash = md5($broadcastId . $subscriberId . $secret);

        if ($hash === $verifyHash) {
            $logModel = new \App\Models\NewsletterLogModel();

            // Check if already logged to avoid duplicate opens per user if desired, 
            // or just log every open. Let's log unique opens per broadcast.
            $exists = $logModel->where('broadcast_id', $broadcastId)
                ->where('subscriber_id', $subscriberId)
                ->first();

            if (!$exists) {
                $logModel->insert([
                    'broadcast_id' => $broadcastId,
                    'subscriber_id' => $subscriberId,
                    'opened_at' => date('Y-m-d H:i:s')
                ]);
            }
        }

        // Return a 1x1 transparent GIF
        $image = base64_decode("R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7");
        return $this->response
            ->setHeader('Content-Type', 'image/gif')
            ->setBody($image);
    }
}
