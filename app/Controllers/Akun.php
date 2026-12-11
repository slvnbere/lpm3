<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Akun extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    /**
     * Memastikan yang mengakses adalah user yang sudah login.
     */
    private function cekLogin()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('login'))
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        if (session()->get('is_admin')) {
            return redirect()->to(base_url('admin/dashboard'));
        }

        if (!session()->get('user_id')) {
            return redirect()->to(base_url('login'))
                ->with('error', 'Data akun tidak ditemukan. Silakan login kembali.');
        }

        return null;
    }

    /**
     * Halaman utama Akun Saya.
     */
    public function index()
    {
        $redirect = $this->cekLogin();

        if ($redirect !== null) {
            return $redirect;
        }

        $userId = session()->get('user_id');

        $jumlahSaran = $this->db->table('saran')
            ->where('user_id', $userId)
            ->countAllResults();

        $jumlahMenunggu = $this->db->table('saran')
            ->where('user_id', $userId)
            ->where('status', 'menunggu')
            ->countAllResults();

        $jumlahDiproses = $this->db->table('saran')
            ->where('user_id', $userId)
            ->where('status', 'sedang_diproses')
            ->countAllResults();

        $jumlahSelesai = $this->db->table('saran')
            ->where('user_id', $userId)
            ->where('status', 'selesai')
            ->countAllResults();

        $data = [
            'title'           => 'Akun Saya',
            'username'        => session()->get('username'),
            'jumlahSaran'     => $jumlahSaran,
            'jumlahMenunggu'  => $jumlahMenunggu,
            'jumlahDiproses'  => $jumlahDiproses,
            'jumlahSelesai'   => $jumlahSelesai,
        ];

        return view('akun/index', $data);
    }

    /**
     * Menampilkan riwayat saran milik user yang sedang login.
     */
    public function riwayatSaran()
    {
        $redirect = $this->cekLogin();

        if ($redirect !== null) {
            return $redirect;
        }

        $userId = session()->get('user_id');

        $riwayat = $this->db->table('saran')
            ->where('user_id', $userId)
            ->orderBy('tanggal_kirim', 'DESC')
            ->get()
            ->getResultArray();

        $data = [
            'title'   => 'Riwayat Saran',
            'riwayat' => $riwayat,
        ];

        return view('akun/riwayat_saran', $data);
    }

    /**
     * Menampilkan detail saran dan balasan admin.
     */
    public function detailSaran($id)
    {
        $redirect = $this->cekLogin();

        if ($redirect !== null) {
            return $redirect;
        }

        $userId = session()->get('user_id');

        // Pastikan saran benar-benar milik user yang sedang login.
        $saran = $this->db->table('saran')
            ->where('id', $id)
            ->where('user_id', $userId)
            ->get()
            ->getRowArray();

        if (!$saran) {
            return redirect()->to(base_url('akun-saya/riwayat-saran'))
                ->with('error', 'Data saran tidak ditemukan.');
        }

        // Ambil balasan email yang berhasil dikirim oleh admin.
        $balasan = $this->db->table('balasan_saran')
            ->where('saran_id', $id)
            ->where('status_email', 'terkirim')
            ->orderBy('tanggal_balasan', 'DESC')
            ->get()
            ->getRowArray();

        $data = [
            'title'   => 'Detail Saran',
            'saran'   => $saran,
            'balasan' => $balasan,
        ];

        return view('akun/detail_saran', $data);
    }
}