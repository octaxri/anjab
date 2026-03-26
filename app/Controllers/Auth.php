<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    protected $userModel;
    protected $session;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->session = \Config\Services::session();
    }

    /**
     * Show login form
     */
    public function login()
    {
        // If already logged in, redirect to dashboard
        if ($this->session->has('user_id')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login');
    }

    /**
     * Process login
     */
    public function processLogin()
    {
        // Validate input
        $rules = [
            'username' => 'required',
            'password' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Username dan password wajib diisi');
        }

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Find user
        $user = $this->userModel->findByUsername($username);

        if (!$user) {
            return redirect()->back()->withInput()->with('error', 'Username tidak ditemukan');
        }

        // Check if user is active
        if (!$user['is_active']) {
            return redirect()->back()->withInput()->with('error', 'Akun Anda tidak aktif. Hubungi administrator.');
        }

        // Verify password
        if (!password_verify($password, $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Password salah');
        }

        // Get user role details
        $userDetails = $this->userModel->getUserWithDetails($user['id']);

        // Set session data
        $sessionData = [
            'user_id' => $user['id'],
            'username' => $user['username'],
            'nama_lengkap' => $user['nama_lengkap'],
            'gelar_depan' => $user['gelar_depan'] ?? '',
            'gelar_belakang' => $user['gelar_belakang'] ?? '',
            'nip' => $user['nip'] ?? '',
            'jabatan_struktural' => $user['jabatan_struktural'] ?? '',
            'role_id' => $user['role_id'],
            'role_name' => $userDetails['role_name'],
            'role_level' => $userDetails['role_level'],
            'perangkat_daerah_id' => $user['perangkat_daerah_id'] ?? null,
            'nama_perangkat_daerah' => $userDetails['nama_perangkat_daerah'] ?? '',
            'email' => $user['email'] ?? '',
            'logged_in' => true
        ];

        $this->session->set($sessionData);

        // Update last login
        $this->userModel->updateLastLogin($user['id']);

        // Log activity (optional)
        log_message('info', "User {$username} logged in successfully");

        return redirect()->to('/dashboard')->with('success', 'Selamat datang, ' . $user['nama_lengkap'] . '!');
    }

    /**
     * Logout
     */
    public function logout()
    {
        $userId = $this->session->get('user_id');
        $username = $this->session->get('username');

        // Log activity
        log_message('info', "User {$username} logged out");

        // Destroy session
        $this->session->destroy();

        return redirect()->to('/auth/login')->with('success', 'Anda telah berhasil logout');
    }

    /**
     * Change password form
     */
    public function changePassword()
    {
        if (!$this->session->has('user_id')) {
            return redirect()->to('/auth/login');
        }

        return view('auth/change_password');
    }

    /**
     * Process change password
     */
    public function processChangePassword()
    {
        if (!$this->session->has('user_id')) {
            return redirect()->to('/auth/login');
        }

        $userId = $this->session->get('user_id');
        
        $rules = [
            'current_password' => 'required',
            'new_password' => 'required|min_length[6]',
            'confirm_password' => 'required|matches[new_password]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi password gagal');
        }

        $user = $this->userModel->find($userId);
        
        // Verify current password
        if (!password_verify($this->request->getPost('current_password'), $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Password saat ini salah');
        }

        // Update password
        $newPassword = password_hash($this->request->getPost('new_password'), PASSWORD_DEFAULT);
        $this->userModel->update($userId, ['password_hash' => $newPassword]);

        return redirect()->to('/dashboard')->with('success', 'Password berhasil diubah');
    }
}
