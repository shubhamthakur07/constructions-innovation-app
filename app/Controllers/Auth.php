<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Libraries\Turnstile;
use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/admin/dashboard');
        }
        $turnstile = new Turnstile();
        return view('auth/login', [
            'turnstileSiteKey' => $turnstile->isConfigured() ? $turnstile->getSiteKey() : null,
        ]);
    }

    public function attemptLogin()
    {
        // --- Cloudflare Turnstile verification ---
        $turnstile = new Turnstile();
        if ($turnstile->isConfigured()) {
            $token = $this->request->getPost('cf-turnstile-response') ?? '';
            $ip    = $this->request->getIPAddress();
            if (! $turnstile->verify($token, $ip)) {
                return redirect()->back()->withInput()->with('error', lang('App.turnstile_failed'));
            }
        }

        $rules = [
            'email' => 'required|valid_email',
            'password' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $userModel = new UserModel();
        $user = $userModel->where('email', $email)->first();

        if ($user) {
            if (password_verify($password, $user['password_hash'])) {

                // Set temporary session for 2FA or Login
                $sessionData = [
                    'auth_user_id' => $user['id'],
                    'auth_username' => $user['username'],
                    'auth_email' => $user['email'],
                    'auth_user_image' => $user['profile_image'],
                    'is_2fa_pending' => $user['is_2fa_enabled'] ? true : false,
                    'isLoggedIn' => $user['is_2fa_enabled'] ? false : true
                ];

                session()->set($sessionData);

                if ($user['is_2fa_enabled']) {
                    // Check 2FA Type
                    if ($user['two_fa_type'] === 'email') {
                        // Generate Code
                        $code = (string) random_int(100000, 999999);
                        $userModel->save([
                            'id' => $user['id'],
                            'two_fa_code' => $code,
                            'two_fa_expiry' => date('Y-m-d H:i:s', strtotime('+10 minutes'))
                        ]);

                        // Send Email
                        $emailService = \Config\Services::email();
                        $settingsModel = new \App\Models\SettingsModel();
                        $emailService->setTo($user['email']);
                        $emailService->setSubject(lang('App.otp_email_subject'));
                        $emailService->setMessage(view('emails/otp_email', [
                            'code' => $code,
                            'siteLogo' => !empty($settingsModel->getValue('site_logo')) ? base_url($settingsModel->getValue('site_logo')) : null,
                        ]));
                        $emailService->send();
                    }

                    return redirect()->to('/auth/verify-2fa');
                }
                return redirect()->to('/admin/dashboard');
            } else {
                return redirect()->back()->withInput()->with('error', 'Invalid login credentials');
            }
        }

        return redirect()->back()->withInput()->with('error', 'Invalid login credentials');
    }

    public function verify2fa()
    {
        if (!session()->get('is_2fa_pending')) {
            return redirect()->to('/auth/login');
        }
        $userModel = new UserModel();
        $user = $userModel->find(session()->get('auth_user_id'));
        return view('auth/verify_2fa', ['two_fa_type' => $user['two_fa_type']]);
    }

    public function process2fa()
    {
        if (!session()->get('is_2fa_pending')) {
            return redirect()->to('/auth/login');
        }

        $code = $this->request->getPost('code');
        $userId = session()->get('auth_user_id');

        $userModel = new UserModel();
        $user = $userModel->find($userId);

        if (!$user) {
            return redirect()->to('/auth/login')->with('error', 'User validation failed');
        }

        $isValid = false;

        if ($user['two_fa_type'] === 'email') {
            if ($user['two_fa_code'] === $code && $user['two_fa_expiry'] > date('Y-m-d H:i:s')) {
                $isValid = true;
                // Clear code
                $userModel->save([
                    'id' => $user['id'],
                    'two_fa_code' => null,
                    'two_fa_expiry' => null
                ]);
            }
        } else {
            // App Type
            if (!empty($user['two_fa_secret'])) {
                $otp = \OTPHP\TOTP::create($user['two_fa_secret']);
                // Verify with window of 2 (allows +/- 60 seconds drift)
                if ($otp->verify($code, null, 2)) {
                    $isValid = true;
                }
            }
        }

        if ($isValid) {
            session()->set('isLoggedIn', true);
            session()->remove(['is_2fa_pending']);
            return redirect()->to('/admin/dashboard');
        }

        return redirect()->back()->with('error', 'Invalid verification code');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/auth/login');
    }
}
