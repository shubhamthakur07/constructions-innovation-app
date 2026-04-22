<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Admins extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $data = [
            'title' => lang('App.manage_admins'),
            'admins' => $this->userModel->findAll(),
        ];

        return view('admin/admins/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => lang('App.register_new_admin'),
        ];

        return view('admin/admins/create', $data);
    }

    public function store()
    {
        $rules = [
            'username' => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'confirm_password' => 'matches[password]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'password_hash' => $this->request->getPost('password'), // Model handles hashing
            'is_2fa_enabled' => $this->request->getPost('is_2fa_enabled') ? 1 : 0,
        ];

        if ($this->userModel->save($data)) {
            return redirect()->to('admin/admins')->with('message', lang('App.saved_successfully'));
        }

        return redirect()->back()->withInput()->with('error', lang('App.action_failed'));
    }

    public function edit($id = null)
    {

        $admin = $this->userModel->find($id);

        if (!$admin) {
            return redirect()->to('admin/admins')->with('error', lang('App.admin_not_found'));
        }

        $data = [
            'title' => lang('App.update_admin'),
            'admin' => $admin,
        ];

        return view('admin/admins/edit', $data);
    }

    public function update($id = null)
    {
        $admin = $this->userModel->find($id);
        if (!$admin) {
            return redirect()->to('admin/admins')->with('error', lang('App.admin_not_found'));
        }

        $rules = [
            'username' => 'required|min_length[3]|max_length[100]',
            'email' => "required|valid_email|is_unique[users.email,id,$id]",
        ];

        if ($this->request->getPost('password')) {
            $rules['password'] = 'min_length[6]';
            $rules['confirm_password'] = 'matches[password]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'id' => $id,
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'is_2fa_enabled' => $this->request->getPost('is_2fa_enabled') ? 1 : 0,
        ];

        if ($this->request->getPost('password')) {
            $data['password_hash'] = $this->request->getPost('password');
        }

        if ($this->userModel->save($data)) {
            log_activity('Update Admin', 'Updated admin user: ' . ($data['username'] ?? "ID $id"));
            return redirect()->to('admin/admins')->with('message', lang('App.saved_successfully'));
        }

        return redirect()->back()->withInput()->with('error', lang('App.action_failed'));
    }

    public function delete($id = null)
    {
        if ($id == session('auth_user_id')) {
            return redirect()->to('admin/admins')->with('error', lang('App.cannot_delete_self'));
        }

        $admin = $this->userModel->find($id);
        if ($this->userModel->delete($id)) {
            log_activity('Delete Admin', 'Deleted admin user: ' . ($admin['username'] ?? $id));
            return redirect()->to('admin/admins')->with('message', lang('App.deleted_successfully'));
        }

        return redirect()->to('admin/admins')->with('error', lang('App.action_failed'));
    }

    public function profile()
    {
        $user = $this->userModel->find(session('auth_user_id'));

        if (!$user) {
            return redirect()->to('auth/logout')->with('error', lang('App.user_not_found'));
        }

        $qrCodeUrl = '';
        $secret = $user['two_fa_secret'];

        if (!$user['is_2fa_enabled']) {
            if (empty($secret)) {
                $otp = \OTPHP\TOTP::create();
                $secret = $otp->getSecret();
            } else {
                $otp = \OTPHP\TOTP::create($secret);
            }

            $otp->setLabel($user['email']);
            $otp->setIssuer('ConstructionsInnovation');

            // Generate QR Code
            $renderer = new \BaconQrCode\Renderer\ImageRenderer(
                new \BaconQrCode\Renderer\RendererStyle\RendererStyle(400),
                new \BaconQrCode\Renderer\Image\SvgImageBackEnd()
            );
            $writer = new \BaconQrCode\Writer($renderer);
            $qrCodeUrl = 'data:image/svg+xml;base64,' . base64_encode($writer->writeString($otp->getProvisioningUri()));
        }

        $data = [
            'title' => lang('App.my_profile'),
            'user' => $user,
            'secret' => $secret,
            'qrCodeUrl' => $qrCodeUrl
        ];
        return view('admin/admins/profile', $data);
    }

    public function updateProfile()
    {
        $id = session('auth_user_id');
        $rules = [
            'username' => 'required|min_length[3]|max_length[100]',
            'email' => "required|valid_email|is_unique[users.email,id,$id]",
        ];

        if ($this->request->getPost('password')) {
            $rules['password'] = 'min_length[6]';
            $rules['confirm_password'] = 'matches[password]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'id' => $id,
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
        ];

        if ($this->request->getPost('password')) {
            $data['password_hash'] = $this->request->getPost('password');
        }

        // Handle Profile Image
        $image = $this->request->getFile('profile_image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $newName = $image->getRandomName();
            $image->move(FCPATH . 'uploads/users', $newName);
            $data['profile_image'] = 'uploads/users/' . $newName;
        }

        if ($this->userModel->save($data)) {
            // Update session data if needed
            session()->set('auth_username', $data['username']);
            session()->set('auth_email', $data['email']);
            if (isset($data['profile_image'])) {
                session()->set('auth_user_image', $data['profile_image']);
            }

            log_activity('Update Profile', 'Updated own profile details');

            return redirect()->to('admin/profile')->with('message', lang('App.saved_successfully'));
        }

        return redirect()->back()->withInput()->with('error', lang('App.action_failed'));
    }
    public function enable2fa()
    {
        $user = $this->userModel->find(session('auth_user_id'));
        $secret = $this->request->getPost('secret');
        $code = $this->request->getPost('code');
        $type = $this->request->getPost('two_fa_type');

        if (!$code) {
            return redirect()->back()->with('error', lang('App.missing_2fa_data'));
        }

        if ($type === 'email') {
            // Verify DB Access Code
            if ($user['two_fa_code'] === $code && $user['two_fa_expiry'] > date('Y-m-d H:i:s')) {
                // Success
                $this->userModel->save([
                    'id' => $user['id'],
                    'two_fa_type' => 'email',
                    'is_2fa_enabled' => 1,
                    'two_fa_code' => null, // Clear used code
                    'two_fa_expiry' => null
                ]);
                log_activity('Enable 2FA', 'Enabled Email 2FA.');
                return redirect()->to('admin/profile')->with('message', lang('App.2fa_enabled_success'));
            }
            return redirect()->back()->with('error', lang('App.invalid_verification_code'));
        } else {
            // App (TOTP)
            if (!$secret) {
                return redirect()->back()->with('error', lang('App.missing_2fa_data'));
            }

            $otp = \OTPHP\TOTP::create($secret);

            if ($otp->verify($code, null, 2)) {
                $this->userModel->save([
                    'id' => $user['id'],
                    'two_fa_secret' => $secret,
                    'two_fa_type' => 'app',
                    'is_2fa_enabled' => 1
                ]);
                log_activity('Enable 2FA', 'Enabled TOTP 2FA.');
                return redirect()->to('admin/profile')->with('message', lang('App.2fa_enabled_success'));
            }
        }

        return redirect()->back()->with('error', lang('App.invalid_verification_code'));
    }

    public function sendProfileOtp()
    {
        $user = $this->userModel->find(session('auth_user_id'));
        $code = (string) random_int(100000, 999999);

        // Save to DB
        $this->userModel->save([
            'id' => $user['id'],
            'two_fa_code' => $code,
            'two_fa_expiry' => date('Y-m-d H:i:s', strtotime('+10 minutes'))
        ]);

        // Send Email
        $email = \Config\Services::email();
        $settingsModel = new \App\Models\SettingsModel();
        $email->setTo($user['email']);
        $email->setSubject(lang('App.otp_email_subject'));
        $email->setMessage(view('emails/otp_email', [
            'code' => $code,
            'siteLogo' => !empty($settingsModel->getValue('site_logo')) ? base_url($settingsModel->getValue('site_logo')) : null,
        ]));

        if ($email->send()) {
            return $this->response->setJSON(['status' => 'success', 'message' => lang('App.otp_sent_to_email')]);
        }

        return $this->response->setJSON(['status' => 'error', 'message' => lang('App.action_failed')]);
    }

    public function disable2fa()
    {
        $this->userModel->save([
            'id' => session('auth_user_id'),
            'is_2fa_enabled' => 0,
            'two_fa_secret' => null
        ]);
        log_activity('Disable 2FA', 'Disabled TOTP 2FA.');
        return redirect()->to('admin/profile')->with('message', lang('App.2fa_disabled_success'));
    }
}
