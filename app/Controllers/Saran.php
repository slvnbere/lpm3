<?php

namespace App\Controllers;

class Saran extends BaseController
{
    public function kirim()
    {
        // Cek login pengguna
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('login'))
                ->with('error', 'Silakan masuk terlebih dahulu.');
        }

        // Ambil data dari formulir
        $username = session()->get('username');

        $nama   = trim($this->request->getPost('nama_pengirim') ?? '');
        $email  = trim($this->request->getPost('email_pengirim') ?? '');
        $subjek = trim($this->request->getPost('subjek') ?? '');
        $isi    = trim($this->request->getPost('isi_saran') ?? '');

        // Validasi input kosong
        if ($nama === '' || $email === '' || $subjek === '' || $isi === '') {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Semua kolom wajib diisi.');
        }

        // Validasi email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Format email tidak valid.');
        }

        // Validasi panjang input
        if (mb_strlen($nama) > 100 || mb_strlen($email) > 100 || mb_strlen($subjek) > 200) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Ada data yang melebihi batas karakter.');
        }

        $db = \Config\Database::connect();

        // Cari ID pengguna yang sedang login
        $user = $db->table('users')
            ->where('username', $username)
            ->get()
            ->getRowArray();

        if (!$user) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Data akun pengguna tidak ditemukan.');
        }

        // Simpan data ke tabel saran
        $simpan = $db->table('saran')->insert([
            'user_id'        => $user['id'],
            'nama_pengirim'  => $nama,
            'email_pengirim' => $email,
            'subjek'         => $subjek,
            'isi_saran'      => $isi,
            'status'         => 'menunggu'
        ]);

        if (!$simpan) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Saran gagal disimpan. Silakan coba kembali.');
        }

        return redirect()->back()
            ->with('success', 'Saran atau laporan berhasil dikirim!');
    }
}