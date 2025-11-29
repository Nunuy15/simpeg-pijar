<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;

class Auth extends BaseController
{
    protected $userModel;
    protected $session;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->session = \Config\Services::session();
        helper('auth');
    }

    public function login()
    {
        if (isLoggedIn()) {
            return redirect()->to('/dashboard');
        }

        if ($this->request->getMethod() === 'post') {
            $rules = [
                'username' => 'required',
                'password' => 'required',
            ];

            if (!$this->validate($rules)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            $username = $this->request->getPost('username');
            $password = $this->request->getPost('password');

            $user = $this->userModel->authenticate($username, $password);

            if ($user) {
                // Update last login
                $this->userModel->update($user['id'], ['last_login' => date('Y-m-d H:i:s')]);

                // Set session
                $sessionData = [
                    'user_id'    => $user['id'],
                    'username'   => $user['username'],
                    'email'      => $user['email'],
                    'role'       => $user['role'],
                    'employee_id' => $user['employee_id'],
                    'isLoggedIn' => true,
                ];
                $this->session->set($sessionData);

                return redirect()->to('/dashboard')->with('success', 'Login berhasil!');
            } else {
                return redirect()->back()->withInput()->with('error', 'Username atau password salah!');
            }
        }

        return view('auth/login');
    }

    public function logout()
    {
        $this->session->destroy();
        return redirect()->to('/auth/login')->with('success', 'Logout berhasil!');
    }

    public function profile()
    {
        if (!isLoggedIn()) {
            return redirect()->to('/auth/login');
        }

        $data['user'] = $this->userModel->find(userId());
        return view('auth/profile', $data);
    }

    public function changePassword()
    {
        if (!isLoggedIn()) {
            return redirect()->to('/auth/login');
        }

        if ($this->request->getMethod() === 'post') {
            $rules = [
                'current_password' => 'required',
                'new_password'     => 'required|min_length[6]',
                'confirm_password' => 'required|matches[new_password]',
            ];

            if (!$this->validate($rules)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            $user = $this->userModel->find(userId());
            $currentPassword = $this->request->getPost('current_password');
            $newPassword = $this->request->getPost('new_password');

            if (!password_verify($currentPassword, $user['password'])) {
                return redirect()->back()->with('error', 'Password saat ini salah!');
            }

            $this->userModel->update(userId(), ['password' => $newPassword]);

            return redirect()->back()->with('success', 'Password berhasil diubah!');
        }

        return view('auth/change_password');
    }
}
