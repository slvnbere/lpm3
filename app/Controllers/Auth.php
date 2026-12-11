<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('logged_in')) {
            if (session()->get('is_admin')) {
                return redirect()->to('admin/dashboard');
            } else {
                return redirect()->to('beranda');
            }
        }

        return view('auth/login');
    }

    public function process()
    {
        $session  = session();
        $db       = \Config\Database::connect();
        
        $username = trim($this->request->getPost('username') ?? '');
        $password = trim($this->request->getPost('password') ?? '');
        $role     = trim((string) $this->request->getPost('role'));

        // 1. Logika Login Admin (Menggunakan Password)
        if ($password === 'admin123' || strtolower($username) === 'admin' || $role === 'admin' || $role === '1') {
            if ($password === 'admin123') {
                $session->set([
                    'username'  => $username ?: 'Administrator',
                    'logged_in' => true,
                    'is_admin'  => true
                ]);
                return redirect()->to('admin/dashboard');
            } else {
                return redirect()->back()->with('error', 'Password Admin salah!');
            }
        } 
        
        // 2. Logika Login User (Tanpa Password, Cukup Cek Username Unik di Database)
        if (empty($username)) {
            return redirect()->back()->with('error', 'Username tidak boleh kosong!');
        }

        $user = $db->table('users')->where('username', $username)->get()->getRowArray();

        if ($user) {
            $session->set([
                'user_id'   => $user['id'],
                'username'  => $user['username'],
                'logged_in' => true,
                'is_admin'  => false
            ]);
            return redirect()->to('beranda');
        } else {
            return redirect()->back()->with('error', 'Username tidak terdaftar! Silakan daftar terlebih dahulu.');
        }
    }

    // Menampilkan halaman form register user
    public function register()
    {
        return view('auth/register');
    }

    // Proses Pendaftaran Username Unik User (Tanpa Password)
    public function registerUser()
    {
        $db = \Config\Database::connect();
        
        $username = trim($this->request->getPost('username') ?? '');

        if (empty($username)) {
            return redirect()->back()->with('error', 'Username tidak boleh kosong!');
        }

        // Cek apakah username sudah ada (memastikan keunikan)
        $existingUser = $db->table('users')->where('username', $username)->get()->getRowArray();
        if ($existingUser) {
            return redirect()->back()->with('error', 'Username sudah digunakan, pilih username lain!');
        }

        // Simpan username ke database tabel users
        $db->table('users')->insert([
            'username' => $username
        ]);

        return redirect()->to('login')->with('success', 'Registrasi berhasil! Silakan login menggunakan username kamu.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('login')->with('success', 'Anda telah berhasil keluar.');
    }
}