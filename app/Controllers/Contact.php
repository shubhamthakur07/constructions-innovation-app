<?php

namespace App\Controllers;

use App\Libraries\PayPalClient;
use App\Libraries\Turnstile;

class Contact extends BaseController
{
    public function index()
    {
        $paypal    = new PayPalClient();
        $turnstile = new Turnstile();

        $data = [
            'title'            => lang('App.contact_us'),
            'paypalClientId'   => $paypal->isConfigured() ? $paypal->getClientId() : null,
            'paypalCurrency'   => $paypal->getCurrency(),
            'turnstileSiteKey' => $turnstile->isConfigured() ? $turnstile->getSiteKey() : null,
        ];

        return view('contact', $data);
    }

    public function send()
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
                return redirect()->back()->withInput()->with('error', $msg);
            }
        }

        $rules = [
            'nom' => 'required|min_length[2]|max_length[50]',
            'prenom' => 'required|min_length[2]|max_length[50]',
            'email' => 'required|valid_email',
            'message' => 'required|min_length[10]', // This is 'descriptif'
            // Optional fields
            'adresse' => 'permit_empty|max_length[255]',
            'cp' => 'permit_empty|max_length[10]',
            'ville' => 'permit_empty|max_length[100]',
            'telephone' => 'permit_empty|max_length[20]',
        ];

        if (!$this->validate($rules)) {
            if ($isAjax) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => implode('<br>', $this->validator->getErrors())
                ]);
            }
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email = \Config\Services::email();
        $settingsModel = new \App\Models\SettingsModel();
        $adminEmail = $settingsModel->getValue('site_email') ?? 'admin@example.com';

        // Retrieve POST data
        $nom = $this->request->getPost('nom');
        $prenom = $this->request->getPost('prenom');
        $senderEmail = $this->request->getPost('email');
        $descriptif = $this->request->getPost('message');

        $adresse = $this->request->getPost('adresse');
        $cp = $this->request->getPost('cp');
        $ville = $this->request->getPost('ville');
        $telephone = $this->request->getPost('telephone');
        $newsletter = $this->request->getPost('newsletter') ? 'Oui' : 'Non';

        // Format data for storage
        $fullName = trim("$prenom $nom");
        $subject = "Nouveau projet: " . (strlen($descriptif) > 50 ? substr($descriptif, 0, 47) . '...' : $descriptif);

        // Build the message body for storage and email
        $fullMessage = "Nom: $nom\n";
        $fullMessage .= "Prénom: $prenom\n";
        $fullMessage .= "Email: $senderEmail\n";
        $fullMessage .= "Téléphone: $telephone\n\n";
        $fullMessage .= "Adresse:\n$adresse\n$cp $ville\n\n";
        $fullMessage .= "Newsletter: " . ($newsletter === 'Oui' ? 'Oui' : 'Non') . "\n\n";
        $fullMessage .= "Descriptif du projet:\n$descriptif";

        // Save to Database
        $contactModel = new \App\Models\ContactMessageModel();
        $contactModel->save([
            'name' => $fullName,
            'email' => $senderEmail,
            'subject' => $subject,
            'message' => $fullMessage,
            'is_read' => 0,
        ]);

        // 1. Send Notification to Admin
        $email->setFrom($adminEmail, $fullName);
        $email->setReplyTo($senderEmail, $fullName);
        $email->setTo($adminEmail);
        $email->setSubject("Nouveau contact : $subject");
        $email->setMailType('html');

        // Retrieve settings for emails
        $siteName = $settingsModel->getValue('site_name') ?? 'Constructions Innovation';
        $siteLogo = $settingsModel->getValue('site_logo') ? base_url($settingsModel->getValue('site_logo')) : null;
        $sitePhone = $settingsModel->getValue('site_phone');
        $siteAddress = $settingsModel->getValue('site_address');

        // Reuse existing view or creating a dynamic string if view doesn't support extra fields
        // Since we packed everything into $fullMessage, we can pass it as 'message'
        $emailBody = view('emails/contact_notification', [
            'name' => $fullName,
            'email' => $senderEmail,
            'subject' => $subject,
            'message' => $fullMessage, // Fixed: Removing nl2br here, view handles it
            'siteName' => $siteName,
            'siteLogo' => $siteLogo,
            'sitePhone' => $sitePhone,
            'siteAddress' => $siteAddress
        ]);

        $email->setMessage($emailBody);

        // Send to Admin
        $adminSent = $email->send(false);

        // Send Auto-Reply to User
        $email->clear();
        $email->setFrom($adminEmail, $settingsModel->getValue('site_name') ?? 'Constructions Innovation');
        $email->setTo($senderEmail);
        $email->setSubject("Nous avons bien reçu votre demande");
        $email->setMailType('html');

        $autoReplyBody = view('emails/contact_autoreply', [
            'name' => $fullName,
            'subject' => $subject,
            'siteName' => $siteName,
            'siteLogo' => $siteLogo,
            'sitePhone' => $sitePhone,
            'siteAddress' => $siteAddress
        ]);

        $email->setMessage($autoReplyBody);
        $userSent = $email->send();

        // 3. Handle Newsletter Subscription
        if ($this->request->getPost('newsletter')) {
            $newsletterModel = new \App\Models\NewsletterSubscriberModel();
            $existing = $newsletterModel->where('email', $senderEmail)->first();

            // Only send if not exists OR exists but not verified
            if (!$existing || $existing['is_verified'] == 0) {
                $token = $existing ? $existing['verification_token'] : bin2hex(random_bytes(32));

                if (!$existing) {
                    $newsletterModel->save([
                        'email' => $senderEmail,
                        'verification_token' => $token,
                        'is_verified' => 0
                    ]);
                }

                // Send Verification Email
                $email->clear();
                $email->setFrom($adminEmail, $siteName);
                $email->setTo($senderEmail);
                $email->setSubject("Confirmez votre inscription à la newsletter");
                $email->setMailType('html');

                $verificationLink = base_url("newsletter/verify/$token");
                $verificationBody = view('emails/newsletter_verification', [
                    'link' => $verificationLink,
                    'siteName' => $siteName,
                    'siteLogo' => $siteLogo
                ]);

                $email->setMessage($verificationBody);
                $email->send();
            }
        }

        if ($adminSent) {
            if ($isAjax) {
                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'Merci ! Votre message a été envoyé avec succès.'
                ]);
            }
            return redirect()->to('contact')->with('message', 'Merci ! Votre message a été envoyé avec succès.');
        } else {
            if ($isAjax) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Échec de l\'envoi de l\'email. Veuillez réessayer plus tard.'
                ]);
            }
            return redirect()->back()->withInput()->with('error', 'Échec de l\'envoi de l\'email. Veuillez réessayer plus tard.');
        }
    }
}